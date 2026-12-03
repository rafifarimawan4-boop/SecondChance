<?php

namespace App\Controllers;

class CustomerNotifikasi extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return null;
    }

    // ── Halaman notifikasi customer
    public function index()
    {
        $redirect = $this->cekLogin();
        if ($redirect) return $redirect;

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        // Ambil semua notifikasi user
        $notifikasi = $db->table('notifikasi')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Hitung yang belum dibaca
        $unread_count = $db->table('notifikasi')
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();

        return view('notifikasi/index', [
            'notifikasi'   => $notifikasi,
            'unread_count' => $unread_count,
        ]);
    }

    // ── Mark 1 notifikasi sebagai sudah dibaca
    public function markRead($id)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false]);
        }

        $db = \Config\Database::connect();
        $db->table('notifikasi')
            ->where('id', $id)
            ->where('user_id', session()->get('user_id'))
            ->update(['is_read' => 1]);

        return $this->response->setJSON(['success' => true]);
    }

    // ── Mark semua notifikasi sebagai sudah dibaca
    public function markAllRead()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false]);
        }

        $db = \Config\Database::connect();
        $db->table('notifikasi')
            ->where('user_id', session()->get('user_id'))
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        return $this->response->setJSON(['success' => true]);
    }
}