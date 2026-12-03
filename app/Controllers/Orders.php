<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProdukModel;
use App\Models\NotifikasiModel;
use App\Libraries\MidtransQris;
use App\Libraries\QrisSettlement;

class Orders extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login');
        }
        return null;
    }

    // ── Halaman daftar order customer
    // GET: /orders
    public function index()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $filterStatus = $this->request->getGet('status') ?? '';

        $orderModel = new OrderModel();

        $builder = $orderModel->db->table('orders o')
            ->select('o.*, p.nama_produk, p.foto_utama, p.deskripsi, p.kondisi,
            p.id as produk_id_ref,
            o.bukti_bayar,
            o.penjual_id,
            IF(r.id IS NOT NULL, 1, 0) as sudah_review')
            ->join('produk p', 'p.id = o.produk_id', 'left')
            ->join('reviews r', 'r.order_id = o.id', 'left')
            ->where('o.pembeli_id', $userId)
            ->orderBy('o.created_at', 'DESC');

        if ($filterStatus) {
            if ($filterStatus === 'verifikasi') {
                $builder->groupStart()
                    ->where('o.status', 'menunggu')
                    ->orWhere('o.status', 'verifikasi')
                    ->groupEnd();
            } else {
                $builder->where('o.status', $filterStatus);
            }
        }

        $orders = $builder->get()->getResultArray();

        return view('order/orders', [
            'orders' => $orders,
            'filterStatus' => $filterStatus,
        ]);
    }

    // ── Batalkan order
    // POST: /orders/batalkan
    public function batalkan()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        if (!$this->request->isAJAX()) {
            return redirect()->to('/orders');
        }

        $orderId = $this->request->getPost('order_id');
        $userId = session()->get('user_id');

        $orderModel = new OrderModel();
        $order = $orderModel->where('id', $orderId)
            ->where('pembeli_id', $userId)
            ->first();

        if (!$order) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan.']);
        }

        // Hanya bisa batalkan jika status masih menunggu atau verifikasi
        if (!in_array($order['status'], ['menunggu', 'verifikasi'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order tidak bisa dibatalkan pada status ini.'
            ]);
        }

        // Order QRIS Midtrans: matikan QR dulu supaya tidak bisa dibayar setelah dibatalkan
        if (!empty($order['midtrans_order_id'])) {
            $midtrans = new MidtransQris();
            $midtrans->expire($order['midtrans_order_id']);
            $tx = $midtrans->status($order['midtrans_order_id']);
            $txStatus = $tx['transaction_status'] ?? '';

            if ($txStatus === 'settlement') {
                // Ternyata sudah dibayar: catat sebagai lunas, jangan dibatalkan
                (new QrisSettlement())->apply($order, $tx);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Pembayaran sudah masuk, order tidak bisa dibatalkan. Hubungi penjual.'
                ]);
            }

            if (!in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menonaktifkan QR pembayaran. Coba lagi sebentar.'
                ]);
            }
        }

        // Update status order
        $orderModel->update($orderId, [
            'status' => 'dibatalkan',
            'alasan_batal' => 'Dibatalkan oleh pembeli.',
        ]);

        // Kembalikan status produk ke tersedia
        $db = \Config\Database::connect();
        $db->table('produk')->where('id', $order['produk_id'])->update(['status' => 'tersedia']);

        // Notifikasi ke seller
        try {
            $notifModel = new NotifikasiModel();
            $notifModel->insert([
                'user_id' => $order['penjual_id'],
                'judul' => 'Pesanan Dibatalkan',
                'pesan' => 'Pembeli membatalkan pesanan untuk Order #' . $order['kode_order'] . '. Produk kembali tersedia.',
                'tipe' => 'pembayaran',
                'is_read' => 0,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Notifikasi batal gagal: ' . $e->getMessage());
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Pesanan berhasil dibatalkan.']);
    }

    // ── Konfirmasi terima barang
    // POST: /orders/terima
    public function terima()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        if (!$this->request->isAJAX()) {
            return redirect()->to('/orders');
        }

        $orderId = $this->request->getPost('order_id');
        $userId = session()->get('user_id');

        $orderModel = new OrderModel();
        $order = $orderModel->where('id', $orderId)
            ->where('pembeli_id', $userId)
            ->where('status', 'dikirim')
            ->first();

        if (!$order) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan atau belum dikirim.']);
        }

        $orderModel->update($orderId, [
            'status' => 'selesai',
            'status_bayar' => 'lunas',
        ]);

        // Update produk jadi terjual
        $db = \Config\Database::connect();
        $db->table('produk')->where('id', $order['produk_id'])->update(['status' => 'terjual']);

        // Notifikasi ke seller
        try {
            $notifModel = new NotifikasiModel();
            $notifModel->insert([
                'user_id' => $order['penjual_id'],
                'judul' => 'Barang Diterima Pembeli',
                'pesan' => 'Pembeli mengkonfirmasi barang untuk Order #' . $order['kode_order'] . ' sudah diterima. Transaksi selesai!',
                'tipe' => 'pembayaran',
                'is_read' => 0,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Notifikasi terima gagal: ' . $e->getMessage());
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Terima kasih! Transaksi selesai.']);
    }

    // GET: /orders/cek-status
    public function cekStatus()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['orders' => []]);
        }

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $orders = $db->table('orders')
            ->select('id, status, status_bayar')
            ->where('pembeli_id', $userId)
            ->get()->getResultArray();

        return $this->response->setJSON(['orders' => $orders]);
    }

    // ── Submit rating penjual
    // POST: /orders/rating
    public function rating()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        if (!$this->request->isAJAX()) {
            return redirect()->to('/orders');
        }

        $orderId = $this->request->getPost('order_id');
        $penjualId = $this->request->getPost('penjual_id');
        $rating = (int) $this->request->getPost('rating');
        $komentar = $this->request->getPost('review') ?? '';
        $userId = session()->get('user_id');

        if ($rating < 1 || $rating > 5) {
            return $this->response->setJSON(['success' => false, 'message' => 'Rating tidak valid.']);
        }

        $orderModel = new OrderModel();
        $order = $orderModel->where('id', $orderId)
            ->where('pembeli_id', $userId)
            ->where('status', 'selesai')
            ->first();

        if (!$order) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan.']);
        }

        $db = \Config\Database::connect();

        // Cek sudah pernah review belum
        $existing = $db->table('reviews')->where('order_id', $orderId)->get()->getRowArray();
        if ($existing) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kamu sudah memberi rating untuk order ini.']);
        }

        try {
            // Simpan review - pakai nama kolom yang sesuai tabel
            $db->table('reviews')->insert([
                'order_id' => $orderId,
                'produk_id' => $order['produk_id'],
                'pembeli_id' => $userId,
                'penjual_id' => $penjualId,
                'rating' => $rating,
                'komentar' => $komentar,  // <-- fix: pakai 'komentar' bukan 'review'
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $db->table('orders')->where('id', $orderId)->update(['sudah_review' => 1]);

            // Update avg rating di tabel users
            $avgResult = $db->query(
                'SELECT AVG(rating) as avg_rating, COUNT(*) as jumlah FROM reviews WHERE penjual_id = ?',
                [$penjualId]
            )->getRow();

            if ($avgResult) {
                $db->table('users')->where('id', $penjualId)->update([
                    'rating' => round($avgResult->avg_rating, 1),
                    'jumlah_review' => $avgResult->jumlah,
                ]);
            }

            // Notifikasi ke seller
            $notifModel = new NotifikasiModel();
            $notifModel->insert([
                'user_id' => $penjualId,
                'judul' => 'Review Baru! ' . str_repeat('⭐', $rating),
                'pesan' => 'Pembeli memberi rating ' . $rating . '/5 untuk Order #' . $order['kode_order'] . ($komentar ? ': "' . substr($komentar, 0, 60) . '"' : ''),
                'tipe' => 'review',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Rating gagal: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan rating.']);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Rating berhasil dikirim!']);
    }
}