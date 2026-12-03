<?php

namespace App\Controllers;

use App\Models\UserModel;

class Chat extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return null;
    }

    // GET /chat — daftar semua conversation
    public function index()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        // Ambil semua conversation unik
        $conversations = $db->query("
            SELECT 
                u.id, u.nama, u.foto_profil,
                p.pesan as last_message,
                p.created_at as last_time,
                p.pengirim_id,
                SUM(CASE WHEN p2.is_read = 0 AND p2.penerima_id = ? THEN 1 ELSE 0 END) as unread
            FROM users u
            JOIN pesan p ON (
                (p.pengirim_id = u.id AND p.penerima_id = ?) OR
                (p.penerima_id = u.id AND p.pengirim_id = ?)
            )
            LEFT JOIN pesan p2 ON (
                p2.pengirim_id = u.id AND p2.penerima_id = ?
            )
            WHERE u.id != ?
            AND p.id = (
                SELECT MAX(id) FROM pesan 
                WHERE (pengirim_id = u.id AND penerima_id = ?)
                   OR (penerima_id = u.id AND pengirim_id = ?)
            )
            GROUP BY u.id
            ORDER BY p.created_at DESC
        ", [$userId, $userId, $userId, $userId, $userId, $userId, $userId])
            ->getResultArray();

        return view('chat/index', [
            'conversations' => $conversations,
            'activeChat' => null,
            'isSeller'   => session()->get('user_role') === 'penjual',
        ]);
    }

    // GET /chat/(:num) — buka chat dengan user tertentu
    public function dengan($targetId)
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();
        $userModel = new UserModel();

        $targetUser = $userModel->find($targetId);
        if (!$targetUser)
            return redirect()->to('/chat');

        // Tandai pesan sebagai sudah dibaca
        $db->table('pesan')
            ->where('pengirim_id', $targetId)
            ->where('penerima_id', $userId)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        // Ambil semua pesan
        $pesan = $db->query("
            SELECT p.*, u.nama, u.foto_profil
            FROM pesan p
            JOIN users u ON u.id = p.pengirim_id
            WHERE (p.pengirim_id = ? AND p.penerima_id = ?)
               OR (p.pengirim_id = ? AND p.penerima_id = ?)
            ORDER BY p.created_at ASC
        ", [$userId, $targetId, $targetId, $userId])
            ->getResultArray();

        // Ambil conversations untuk sidebar
        $conversations = $db->query("
            SELECT 
                u.id, u.nama, u.foto_profil,
                p.pesan as last_message,
                p.created_at as last_time,
                p.pengirim_id,
                SUM(CASE WHEN p2.is_read = 0 AND p2.penerima_id = ? THEN 1 ELSE 0 END) as unread
            FROM users u
            JOIN pesan p ON (
                (p.pengirim_id = u.id AND p.penerima_id = ?) OR
                (p.penerima_id = u.id AND p.pengirim_id = ?)
            )
            LEFT JOIN pesan p2 ON (
                p2.pengirim_id = u.id AND p2.penerima_id = ?
            )
            WHERE u.id != ?
            AND p.id = (
                SELECT MAX(id) FROM pesan 
                WHERE (pengirim_id = u.id AND penerima_id = ?)
                   OR (penerima_id = u.id AND pengirim_id = ?)
            )
            GROUP BY u.id
            ORDER BY p.created_at DESC
        ", [$userId, $userId, $userId, $userId, $userId, $userId, $userId])
            ->getResultArray();

        return view('chat/index', [
            'conversations' => $conversations,
            'activeChat' => $targetUser,
            'pesan' => $pesan,
            'targetId' => $targetId,
            'isSeller' => session()->get('user_role') === 'penjual',
        ]);
    }

    // POST /chat/kirim
    public function kirim()
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $penerimaId = $this->request->getPost('penerima_id');
        $teks = trim($this->request->getPost('pesan'));

        if (!$penerimaId || !$teks) {
            return $this->response->setJSON(['success' => false]);
        }

        $db = \Config\Database::connect();
        $db->table('pesan')->insert([
            'pengirim_id' => $userId,
            'penerima_id' => $penerimaId,
            'pesan' => $teks,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $insertId = $db->insertID();

        // Kirim notifikasi
        try {
            $userModel = new UserModel();
            $pengirim = $userModel->find($userId);
            $db->table('notifikasi')->insert([
                'user_id' => $penerimaId,
                'judul' => 'Pesan baru dari ' . $pengirim['nama'],
                'pesan' => strlen($teks) > 50 ? substr($teks, 0, 50) . '...' : $teks,
                'tipe' => 'pesan',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Notif chat gagal: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success' => true,
            'id' => $insertId,
            'pesan' => $teks,
            'created_at' => date('H:i'),
        ]);
    }

    private function timeAgo($datetime)
    {
        $now = new \DateTime();
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);

        if ($diff->i < 1 && $diff->h == 0 && $diff->d == 0)
            return 'Baru saja';
        if ($diff->h == 0 && $diff->d == 0)
            return $diff->i . 'm ago';
        if ($diff->d == 0)
            return $diff->h . 'h ago';
        if ($diff->d < 7)
            return $diff->d . 'd ago';
        return date('d/m', strtotime($datetime));
    }

    // GET /chat/polling/:targetId — ambil pesan baru
    public function polling($targetId)
    {
        $redirect = $this->cekLogin();
        if ($redirect)
            return $this->response->setJSON([]);

        $userId = session()->get('user_id');
        $lastId = $this->request->getGet('last_id') ?? 0;
        $db = \Config\Database::connect();

        // Tandai sebagai dibaca
        $db->table('pesan')
            ->where('pengirim_id', $targetId)
            ->where('penerima_id', $userId)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        // Ambil pesan baru setelah last_id
        $pesan = $db->query("
            SELECT p.*, u.nama, u.foto_profil
            FROM pesan p
            JOIN users u ON u.id = p.pengirim_id
            WHERE (
                (p.pengirim_id = ? AND p.penerima_id = ?) OR
                (p.pengirim_id = ? AND p.penerima_id = ?)
            )
            AND p.id > ?
            ORDER BY p.created_at ASC
        ", [$userId, $targetId, $targetId, $userId, $lastId])
            ->getResultArray();

        return $this->response->setJSON($pesan);
    }

    // GET /chat/unread — cek jumlah pesan belum dibaca
    public function unread()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['count' => 0]);
        }

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $count = $db->table('pesan')
            ->where('penerima_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();

        return $this->response->setJSON(['count' => $count]);
    }
}