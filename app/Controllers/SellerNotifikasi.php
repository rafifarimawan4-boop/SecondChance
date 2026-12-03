<?php
namespace App\Controllers;
use App\Models\NotifikasiModel;

class SellerNotifikasi extends BaseSellerController
{
    public function index()
    {
        $session = session();
        if (!$session->get('user_id')) {
            return redirect()->to('/seller/login');
        }

        $penjualId = $session->get('user_id');
        $notifModel = new NotifikasiModel();

        $data['notifikasi'] = $notifModel
            ->where('user_id', $penjualId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data['unread_count'] = $notifModel
            ->where('user_id', $penjualId)
            ->where('is_read', 0)
            ->countAllResults();

        $data['activeMenu'] = 'notifikasi';

        return view('seller/notifikasi', $data);
    }

    public function markRead($id)
    {
        $userId = session()->get('user_id');
        $model = new NotifikasiModel();
        $model->where('id', $id)->where('user_id', $userId)->set(['is_read' => 1])->update();
        return $this->response->setJSON(['success' => true]);
    }

    public function markAllRead()
    {
        $userId = session()->get('user_id');
        $model = new NotifikasiModel();
        $model->where('user_id', $userId)->set(['is_read' => 1])->update();
        return $this->response->setJSON(['success' => true]);
    }

    
    
}