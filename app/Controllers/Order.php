<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\OrderModel;

class Order extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return null;
    }

    // ── Tampilkan halaman checkout
    public function checkout($produkId)
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($produkId);

        if (!$produk || $produk['status'] !== 'tersedia') {
            return redirect()->to('/dashboard')
                ->with('error', 'Produk tidak tersedia.');
        }

        // Pastikan pembeli bukan penjual produk itu sendiri
        if ((int) $produk['user_id'] === (int) session()->get('user_id')) {
            return redirect()->to('/produk/' . $produkId)
                ->with('error', 'Kamu tidak bisa membeli produkmu sendiri.');
        }

        // Harga yang ditagih = harga yang tampil di halaman produk (sudah dipotong diskon)
        $hargaFinal = $this->hargaFinal($produk);
        $produk['harga_asli'] = $produk['harga'];
        $produk['harga']      = $hargaFinal;

        $biayaLayanan = $this->hitungBiayaLayanan($hargaFinal);

        // Kode order dibuat di server dan disimpan di session, supaya yang tampil = yang tersimpan
        $kodeOrder = $this->buatKodeOrder();
        session()->set('kode_order_' . $produkId, $kodeOrder);

        return view('Order/checkout', [
            'produk' => $produk,
            'biayaLayanan' => $biayaLayanan,
            'kodeOrder' => $kodeOrder,
        ]);
    }

    // ── Proses konfirmasi order
    public function konfirmasi()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $userId = (int) session()->get('user_id');
        $produkId = $this->request->getPost('produk_id');
        $metodeBayar = $this->request->getPost('metode_bayar');

        if (!in_array($metodeBayar, ['qris', 'cod'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Metode pembayaran tidak valid.');
        }

        $orderModel = new OrderModel();

        // Klik ganda / kembali ke halaman ini: arahkan ke order yang sudah dibuat
        $existing = $orderModel->where('produk_id', $produkId)
            ->where('pembeli_id', $userId)
            ->where('status', 'menunggu')
            ->first();
        if ($existing) {
            return redirect()->to(
                $existing['metode_bayar'] === 'qris'
                ? '/payment/' . $existing['kode_order']
                : '/order/sukses/' . $existing['kode_order']
            );
        }

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($produkId);

        if (!$produk || $produk['status'] !== 'tersedia') {
            return redirect()->to('/dashboard')
                ->with('error', 'Produk sudah tidak tersedia.');
        }

        if ((int) $produk['user_id'] === $userId) {
            return redirect()->to('/produk/' . $produkId)
                ->with('error', 'Kamu tidak bisa membeli produkmu sendiri.');
        }

        $harga = $this->hargaFinal($produk);
        $biayaLayanan = $this->hitungBiayaLayanan($harga);
        $total = $harga + $biayaLayanan;

        // Kode order: pakai yang ditampilkan di checkout (kalau masih unik), bukan kiriman form
        $kodeOrder = session()->get('kode_order_' . $produkId);
        if (!$kodeOrder || $orderModel->where('kode_order', $kodeOrder)->first()) {
            $kodeOrder = $this->buatKodeOrder();
        }
        session()->remove('kode_order_' . $produkId);

        // Kunci produk dan buat order dalam satu transaksi,
        // supaya dua pembeli tidak bisa mengambil produk yang sama bersamaan.
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $db->table('produk')
                ->where('id', $produkId)
                ->where('status', 'tersedia')
                ->update(['status' => 'pending']);

            if ($db->affectedRows() !== 1) {
                throw new \RuntimeException('Produk sudah diambil pembeli lain.');
            }

            $orderModel->insert([
                'kode_order' => $kodeOrder,
                'produk_id' => $produkId,
                'pembeli_id' => $userId,
                'penjual_id' => $produk['user_id'],
                'harga' => $harga,
                'biaya_admin' => $biayaLayanan,
                'total' => $total,
                'metode_bayar' => $metodeBayar,
                'status' => 'menunggu',
                'status_bayar' => 'menunggu',
            ]);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Konfirmasi order gagal: ' . $e->getMessage());

            return redirect()->to('/dashboard')
                ->with('error', 'Produk sudah tidak tersedia.');
        }

        if ($metodeBayar === 'qris') {
            return redirect()->to('/payment/' . $kodeOrder);
        }
        return redirect()->to('/order/sukses/' . $kodeOrder);
    }

    // ── Halaman sukses
    public function sukses($kodeOrder)
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $orderModel = new OrderModel();
        $order = $orderModel->where('kode_order', $kodeOrder)
            ->where('pembeli_id', session()->get('user_id'))
            ->first();

        if (!$order) {
            return redirect()->to('/dashboard');
        }

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($order['produk_id']);

        return view('Order/sukses', [
            'order' => $order,
            'produk' => $produk,
        ]);
    }

    // ── Harga setelah diskon (sama dengan rumus di halaman produk dan dashboard)
    private function hargaFinal(array $produk): int
    {
        $harga = (float) $produk['harga'];
        $diskon = (float) ($produk['diskon'] ?? 0);

        return (int) round($diskon > 0 ? $harga * (1 - $diskon / 100) : $harga);
    }

    private function buatKodeOrder(): string
    {
        $orderModel = new OrderModel();

        do {
            $kode = 'SC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        } while ($orderModel->where('kode_order', $kode)->first());

        return $kode;
    }

    // ── Hitung biaya layanan
    private function hitungBiayaLayanan($harga)
    {
        if ($harga <= 100000)
            return 500;
        if ($harga <= 500000)
            return 1000;
        if ($harga <= 1000000)
            return 3000;
        if ($harga <= 5000000)
            return 5000;
        return 10000;
    }
}
