<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\UserModel;

class Produk extends BaseController
{
    // ── Halaman detail produk
    // URL: /produk/12  (12 = id produk)
    public function detail($id)
    {
        // Wajib login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $produkModel = new ProdukModel();
        $userModel   = new UserModel();

        // Ambil data produk berdasarkan ID
        $produk = $produkModel->find($id);

        // Kalau produk tidak ditemukan, lempar 404
        if (!$produk || $produk['status'] === 'dihapus') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        // Ambil data penjual (user yang posting produk ini)
        $penjual = $userModel->find($produk['user_id']);

        // Kirim data ke view
        return view('produk/detail', [
            'produk'  => $produk,
            'penjual' => $penjual,
        ]);
    }
}