<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class NotifikasiLama extends BaseSellerController
{
    public function index()
    {
        $userId = session()->get('user_id');

        $notifModel = new NotifikasiModel();

        $notifikasi = $notifModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = array_merge($this->sellerNotifData, [
            'notifikasi' => $notifikasi,
            'unread_count' => $notifModel->where('user_id', $userId)->where('is_read', 0)->countAllResults(),
            'total_sales' => 0 // sementara
        ]);

        return view('seller/notifikasi', $data);
    }
}