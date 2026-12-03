<?php
namespace App\Controllers;
use App\Models\UserModel;
use App\Models\ProdukModel;

class SellerPublicProfile extends BaseController
{
    public function index($sellerId)
    {
        $userModel  = new UserModel();
        $produkModel = new ProdukModel();

        $seller = $userModel->find($sellerId);
        if (!$seller || $seller['role'] !== 'penjual' || !empty($seller['is_banned'])) {
            return redirect()->to('/dashboard')->with('error', 'Profil tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        // Ambil semua review
        $reviews = $db->table('reviews r')
            ->select('r.*, u.nama as nama_pembeli, u.foto_profil as foto_pembeli, p.nama_produk')
            ->join('users u', 'u.id = r.pembeli_id', 'left')
            ->join('produk p', 'p.id = r.produk_id', 'left')
            ->where('r.penjual_id', $sellerId)
            ->orderBy('r.created_at', 'DESC')
            ->get()->getResultArray();

        // Hitung distribusi rating
        $ratingDist = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];
        foreach ($reviews as $r) {
            $ratingDist[(int)$r['rating']]++;
        }

        $totalReview = count($reviews);
        $avgRating   = $totalReview > 0
            ? round(array_sum(array_column($reviews, 'rating')) / $totalReview, 1)
            : 0;

        // Produk aktif seller
        $produkAktif = $produkModel
            ->where('user_id', $sellerId)
            ->where('status', 'tersedia')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Items sold
        $itemsSold = $db->table('orders')
            ->where('penjual_id', $sellerId)
            ->where('status', 'selesai')
            ->countAllResults();

        // Notifikasi customer (kalau login)
        $unreadNotif = 0;
        if (session()->get('logged_in')) {
            $unreadNotif = $db->table('notifikasi')
                ->where('user_id', session()->get('user_id'))
                ->where('is_read', 0)
                ->countAllResults();
        }

        return view('profile/seller', [
            'seller'      => $seller,
            'reviews'     => $reviews,
            'ratingDist'  => $ratingDist,
            'totalReview' => $totalReview,
            'avgRating'   => $avgRating,
            'produkAktif' => $produkAktif,
            'itemsSold'   => $itemsSold,
            'unreadNotif' => $unreadNotif,
        ]);
    }
}