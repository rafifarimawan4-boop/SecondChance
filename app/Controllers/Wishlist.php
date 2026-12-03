<?php

namespace App\Controllers;

class Wishlist extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login');
        }
        return null;
    }

    // GET: /wishlist
    public function index()
    {
        $redirect = $this->cekLogin();
        if ($redirect) return $redirect;

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $wishlist = $db->table('wishlist w')
            ->select('w.id, w.produk_id, p.nama_produk, p.harga, p.foto_utama, p.kategori, p.kondisi, p.lokasi_cod, p.status')
            ->join('produk p', 'p.id = w.produk_id', 'left')
            ->where('w.user_id', $userId)
            ->where('p.status', 'tersedia')
            ->orderBy('w.created_at', 'DESC')
            ->get()->getResultArray();

        return view('wishlist/index', [
            'wishlist' => $wishlist,
        ]);
    }

    // POST: /wishlist/toggle  (add atau remove)
    public function toggle()
    {
        $redirect = $this->cekLogin();
        if ($redirect) return $redirect;

        if (!$this->request->isAJAX()) {
            return redirect()->to('/wishlist');
        }

        $userId   = session()->get('user_id');
        $produkId = $this->request->getPost('produk_id');

        if (!$produkId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Produk tidak valid.']);
        }

        $db = \Config\Database::connect();

        // Cek tabel wishlist ada
        if (!$db->tableExists('wishlist')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Fitur wishlist belum tersedia.']);
        }

        // Cek sudah ada di wishlist belum
        $existing = $db->table('wishlist')
            ->where('user_id', $userId)
            ->where('produk_id', $produkId)
            ->get()->getRowArray();

        if ($existing) {
            // Sudah ada → hapus (toggle off)
            $db->table('wishlist')
               ->where('user_id', $userId)
               ->where('produk_id', $produkId)
               ->delete();

            return $this->response->setJSON([
                'success'  => true,
                'action'   => 'removed',
                'message'  => 'Dihapus dari wishlist.',
            ]);
        } else {
            // Belum ada → tambah (toggle on)
            $db->table('wishlist')->insert([
                'user_id'    => $userId,
                'produk_id'  => $produkId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'success' => true,
                'action'  => 'added',
                'message' => 'Ditambahkan ke wishlist!',
            ]);
        }
    }

    // GET: /wishlist/cek?produk_id=X  (cek status wishlist untuk halaman produk)
    public function cek()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['in_wishlist' => false]);
        }

        $userId   = session()->get('user_id');
        $produkId = $this->request->getGet('produk_id');

        $db = \Config\Database::connect();
        $existing = $db->table('wishlist')
            ->where('user_id', $userId)
            ->where('produk_id', $produkId)
            ->countAllResults();

        return $this->response->setJSON(['in_wishlist' => $existing > 0]);
    }
}