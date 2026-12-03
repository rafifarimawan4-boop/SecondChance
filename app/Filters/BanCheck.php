<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Berjalan di setiap request. Kalau pengguna yang sedang login sudah diblokir,
 * sesinya langsung dicabut. Role di session juga disamakan dengan database.
 */
class BanCheck implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return;
        }

        $user = \Config\Database::connect()->table('users')
            ->select('role, is_banned, ban_reason')
            ->where('id', $userId)->get()->getRowArray();

        if (!$user || !empty($user['is_banned'])) {
            session()->remove(['user_id', 'user_nama', 'user_nim', 'user_role', 'nama', 'foto_profil', 'is_verified_seller', 'logged_in']);
            session()->setFlashdata('error', $user
                ? 'Akun kamu diblokir.' . (!empty($user['ban_reason']) ? ' Alasan: ' . $user['ban_reason'] : '')
                : 'Akun tidak ditemukan.');

            return redirect()->to('/login');
        }

        if (session()->get('user_role') !== $user['role']) {
            session()->set('user_role', $user['role']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
