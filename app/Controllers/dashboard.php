<?php
namespace App\Controllers;
use App\Models\ProdukModel;
use App\Models\NotifikasiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $produkModel = new ProdukModel();
        $notifModel = new NotifikasiModel();

        $data['produk'] = $produkModel
            ->where('status', 'tersedia')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Ambil notifikasi user
        $data['notifikasi'] = $notifModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->findAll();

        $data['unread_count'] = $notifModel
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();

        return view('dashboard/index', $data);
    }
}