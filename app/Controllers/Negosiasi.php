<?php

namespace App\Controllers;

use App\Models\NegosiasiModel;
use App\Models\NotifikasiModel;

class Negosiasi extends BaseController
{
    protected $negosiasiModel;

    public function __construct()
    {
        $this->negosiasiModel = new NegosiasiModel();
    }

    // Customer kirim tawaran
    public function kirim()
    {
        $json = $this->request->getJSON();
        $pembeliId = session()->get('user_id');

        $data = [
            'produk_id' => $json->produk_id,
            'penjual_id' => $json->penjual_id,
            'pembeli_id' => $pembeliId,
            'harga_tawar' => $json->harga_tawar,
            'harga_asli' => $json->harga_asli,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->negosiasiModel->insert($data)) {

            // NOTIF MASUK
            $notifModel = new NotifikasiModel();

            $produk = (new \App\Models\ProdukModel())->find($json->produk_id);
            $namaProduk = $produk['nama_produk'] ?? 'produk';

            $pembeli = (new \App\Models\UserModel())->find($pembeliId);
            $namaPembeli = $pembeli['nama'] ?? 'Pembeli';

            $notifModel->insert([
                'user_id' => $json->penjual_id,
                'judul' => 'Tawaran Baru Masuk!',
                'pesan' => $namaPembeli . ' menawar "' . $namaProduk . '" seharga Rp '
                    . number_format($json->harga_tawar, 0, ',', '.')
                    . ' (harga asli Rp ' . number_format($json->harga_asli, 0, ',', '.') . ')',
                'tipe' => 'new_offer',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Tawaran berhasil dikirim! Penjual akan segera merespon.'
            ]);
        }
    }
    // Seller menerima tawaran
    public function terima($id)
    {
        $session = session();
        $penjualId = $session->get('user_id');

        $nego = $this->negosiasiModel
            ->select('negosiasi.*, produk.nama_produk')
            ->join('produk', 'produk.id = negosiasi.produk_id', 'left')
            ->where('negosiasi.id', $id)
            ->where('negosiasi.penjual_id', $penjualId)
            ->first();

        if (!$nego) {
            session()->setFlashdata('error', 'Negosiasi tidak ditemukan');
            return redirect()->to('/seller/negosiasi');
        }

        // Update status nego jadi accepted
        $this->negosiasiModel->update($id, [
            'status' => 'accepted',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ Update harga produk ke harga nego yang disepakati
        $produkModel = new \App\Models\ProdukModel();
        $produkModel->update($nego['produk_id'], [
            'harga' => $nego['harga_tawar'],
        ]);

        // Tolak semua nego lain untuk produk yang sama
        $this->negosiasiModel
            ->where('produk_id', $nego['produk_id'])
            ->where('id !=', $id)
            ->where('status', 'pending')
            ->set(['status' => 'declined'])
            ->update();

        // Kirim notifikasi ke pembeli
        $notifModel = new \App\Models\NotifikasiModel();
        $notifModel->insert([
            'user_id' => $nego['pembeli_id'],
            'judul' => 'Tawaran Diterima!',
            'pesan' => 'Tawaran kamu untuk "' . $nego['nama_produk'] . '" sebesar Rp '
                . number_format($nego['harga_tawar'], 0, ',', '.')
                . ' telah diterima. Segera checkout!',
            'tipe' => 'accepted',
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('success', 'Tawaran diterima! Harga produk diperbarui ke Rp ' . number_format($nego['harga_tawar'], 0, ',', '.'));
        return redirect()->to('/seller/negosiasi');
    }

    // Seller menolak tawaran
    public function tolak($id)
    {
        $session = session();
        $penjualId = $session->get('user_id');

        // ✅ FIX: pakai JOIN juga
        $nego = $this->negosiasiModel
            ->select('negosiasi.*, produk.nama_produk')
            ->join('produk', 'produk.id = negosiasi.produk_id', 'left')
            ->where('negosiasi.id', $id)
            ->where('negosiasi.penjual_id', $penjualId)
            ->first();

        if (!$nego) {
            session()->setFlashdata('error', 'Negosiasi tidak ditemukan');
            return redirect()->to('/seller/negosiasi');
        }

        $this->negosiasiModel->update($id, [
            'status' => 'declined',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ kirim notifikasi
        $notifModel = new NotifikasiModel();
        $notifModel->insert([
            'user_id' => $nego['pembeli_id'],
            'judul' => 'Tawaran Ditolak',
            'pesan' => 'Tawaran kamu untuk "' . $nego['nama_produk'] . '" sebesar Rp '
                . number_format($nego['harga_tawar'], 0, ',', '.')
                . ' ditolak oleh penjual.',
            'tipe' => 'declined',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('info', 'Tawaran ditolak');
        return redirect()->to('/seller/negosiasi');
    }

    // Seller melakukan counter offer
    public function counter()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        // Bisa terima JSON atau POST biasa
        $json = $this->request->getJSON();

        if ($json) {
            $id = $json->negosiasi_id;
            $hargaCounter = $json->harga_counter;
        } else {
            $id = $this->request->getPost('negosiasi_id');
            $hargaCounter = $this->request->getPost('harga_counter');
        }

        $session = session();
        $penjualId = $session->get('user_id');

        // Cek kepemilikan
        $nego = $this->negosiasiModel->where('id', $id)->where('penjual_id', $penjualId)->first();

        if (!$nego) {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
        }

        $this->negosiasiModel->update($id, [
            'harga_counter' => $hargaCounter,
            'status' => 'countered',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON(['success' => true]);
    }

    // Get negotiations for seller dashboard
    public function seller_dashboard()
    {
        $session = session();
        $penjualId = $session->get('user_id');

        if (!$penjualId) {
            return redirect()->to('/seller/login');
        }

        $negotiations = $this->negosiasiModel
            ->select('negosiasi.*, produk.nama_produk, produk.kategori, users.nama as pembeli_nama')
            ->join('produk', 'produk.id = negosiasi.produk_id', 'left')
            ->join('users', 'users.id = negosiasi.pembeli_id', 'left')
            ->where('negosiasi.penjual_id', $penjualId)
            ->orderBy('negosiasi.created_at', 'DESC')
            ->findAll();

        $potentialRevenue = $this->negosiasiModel
            ->selectSum('harga_tawar')
            ->where('penjual_id', $penjualId)
            ->where('status', 'pending')
            ->first()['harga_tawar'] ?? 0;

        $pendingCount = $this->negosiasiModel
            ->where('penjual_id', $penjualId)
            ->where('status', 'pending')
            ->countAllResults();

        $totalOffers = $this->negosiasiModel
            ->where('penjual_id', $penjualId)
            ->countAllResults();

        $acceptedOffers = $this->negosiasiModel
            ->where('penjual_id', $penjualId)
            ->where('status', 'accepted')
            ->countAllResults();

        $successRate = $totalOffers > 0 ? round(($acceptedOffers / $totalOffers) * 100) : 0;

        $data = [
            'negotiations' => $negotiations,
            'potentialRevenue' => $potentialRevenue,
            'pendingCount' => $pendingCount,
            'successRate' => $successRate
        ];

        return view('seller/negosiasi', $data);
    }
}