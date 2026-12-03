<?php

namespace App\Controllers;

use App\Libraries\MidtransQris;
use App\Libraries\QrisSettlement;
use App\Models\OrderModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class Payment extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login');
        }
        return null;
    }

    private function ambilOrder(string $kodeOrder): ?array
    {
        return (new OrderModel())
            ->where('kode_order', $kodeOrder)
            ->where('pembeli_id', session()->get('user_id'))
            ->first();
    }

    // ── Halaman pembayaran QRIS
    // URL: /payment/SC-XXXXXX
    public function index($kodeOrder)
    {
        $redirect = $this->cekLogin();
        if ($redirect) return $redirect;

        $order = $this->ambilOrder($kodeOrder);

        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order tidak ditemukan.');
        }
        if ($order['metode_bayar'] !== 'qris') {
            return redirect()->to('/orders');
        }
        if ($order['status_bayar'] === 'lunas') {
            return redirect()->to('/order/sukses/' . $kodeOrder);
        }
        if ($order['status'] !== 'menunggu') {
            return redirect()->to('/orders')->with('info', 'Order ini tidak sedang menunggu pembayaran.');
        }

        if (empty($order['qr_url'])) {
            // Pertama kali dibuka: buat QR di Midtrans
            $order = $this->buatTagihan($order);
            if (!$order) {
                return redirect()->to('/orders')->with('error', 'Gagal membuat QR pembayaran. Coba lagi beberapa saat.');
            }
        } elseif (time() > strtotime($order['payment_expires_at'])) {
            // Sudah lewat batas waktu: tanya Midtrans, jangan membatalkan hanya berdasarkan jam kita
            $order = $this->sinkron($order);
            if ($order['status_bayar'] === 'lunas') {
                return redirect()->to('/order/sukses/' . $kodeOrder);
            }
            if ($order['status'] !== 'menunggu') {
                return redirect()->to('/orders')->with('error', 'Waktu pembayaran habis, order dibatalkan.');
            }
        }

        $produk = (new ProdukModel())->find($order['produk_id']);

        return view('Order/payment_qris', [
            'order'     => $order,
            'produk'    => $produk,
            'qrUrl'     => $order['qr_url'],
            'sisaDetik' => max(0, strtotime($order['payment_expires_at']) - time()),
        ]);
    }

    // ── Cek status pembayaran (dipanggil berkala oleh halaman pembayaran)
    // URL: /payment/status/SC-XXXXXX
    public function cekStatus($kodeOrder)
    {
        $ajax = $this->request->isAJAX();

        if (!session()->get('logged_in')) {
            return $ajax
                ? $this->response->setStatusCode(401)->setJSON(['success' => false])
                : redirect()->to('/login');
        }

        $order = $this->ambilOrder($kodeOrder);

        if (!$order) {
            return $ajax
                ? $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan.'])
                : redirect()->to('/orders');
        }

        // Webhook bisa saja belum sampai (mis. saat development di localhost),
        // jadi tanyakan langsung ke Midtrans, dibatasi sekali per 5 detik per order.
        if ($order['status'] === 'menunggu' && $order['status_bayar'] === 'menunggu' && !empty($order['midtrans_order_id'])) {
            $key = 'midtrans_sync_' . md5($order['midtrans_order_id']);
            if (!cache($key)) {
                cache()->save($key, 1, 5);
                $order = $this->sinkron($order);
            }
        }

        $lunas      = $order['status_bayar'] === 'lunas';
        $dibatalkan = $order['status'] === 'dibatalkan';

        if ($ajax) {
            return $this->response->setJSON([
                'success'      => true,
                'paid'         => $lunas,
                'cancelled'    => $dibatalkan,
                'status'       => $order['status'],
                'status_bayar' => $order['status_bayar'],
                'redirect'     => $lunas
                    ? base_url('order/sukses/' . $kodeOrder)
                    : ($dibatalkan ? base_url('orders') : null),
            ]);
        }

        return $lunas
            ? redirect()->to('/order/sukses/' . $kodeOrder)
            : redirect()->to('/payment/' . $kodeOrder);
    }

    // ── Buat transaksi QRIS di Midtrans lalu simpan QR-nya ke order
    private function buatTagihan(array $order): ?array
    {
        $produk = (new ProdukModel())->find($order['produk_id']);
        if (!$produk) {
            return null;
        }

        $harga = (int) $order['harga'];
        $biaya = (int) $order['biaya_admin'];
        $total = $harga + $biaya;

        $items = [[
            'id'       => 'P' . $produk['id'],
            'price'    => $harga,
            'quantity' => 1,
            'name'     => mb_substr($produk['nama_produk'], 0, 50),
        ]];
        if ($biaya > 0) {
            $items[] = ['id' => 'FEE', 'price' => $biaya, 'quantity' => 1, 'name' => 'Biaya Layanan'];
        }

        $pembeli  = (new UserModel())->find($order['pembeli_id']);
        $customer = array_filter([
            'first_name' => mb_substr($pembeli['nama'] ?? '', 0, 100),
            'email'      => $pembeli['email'] ?? '',
        ]);

        // Order ID Midtrans harus unik per transaksi, jadi kode order diberi sufiks acak
        $midtrans        = new MidtransQris();
        $midtransOrderId = $order['kode_order'] . '-' . strtoupper(bin2hex(random_bytes(2)));

        $res   = $midtrans->charge($midtransOrderId, $total, $items, $customer);
        $qrUrl = MidtransQris::qrUrl($res);

        if (!in_array($res['status_code'] ?? '', ['200', '201'], true) || !$qrUrl) {
            log_message('error', 'Charge QRIS gagal untuk ' . $order['kode_order'] . ': ' . json_encode($res));
            return null;
        }

        $db = \Config\Database::connect();
        $db->table('orders')
            ->where('id', $order['id'])
            ->where('midtrans_order_id', null) // hindari dobel QR kalau halaman dibuka di dua tab sekaligus
            ->update([
                'midtrans_order_id'       => $midtransOrderId,
                'midtrans_transaction_id' => $res['transaction_id'] ?? null,
                'qr_url'                  => $qrUrl,
                'qr_string'               => $res['qr_string'] ?? null,
                'payment_expires_at'      => date('Y-m-d H:i:s', time() + $midtrans->expiryMinutes() * 60),
                'total'                   => $total,
                'updated_at'              => date('Y-m-d H:i:s'),
            ]);

        if ($db->affectedRows() < 1) {
            $midtrans->expire($midtransOrderId); // request lain sudah menang, QR ini dibuang
        }

        return (new OrderModel())->find($order['id']);
    }

    // ── Samakan status order dengan status terbaru di Midtrans
    private function sinkron(array $order): array
    {
        if (empty($order['midtrans_order_id'])) {
            return $order;
        }

        $status = (new MidtransQris())->status($order['midtrans_order_id']);

        if (!empty($status['transaction_status'])) {
            (new QrisSettlement())->apply($order, $status);
            return (new OrderModel())->find($order['id']) ?? $order;
        }

        return $order;
    }
}
