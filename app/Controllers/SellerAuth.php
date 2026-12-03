<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Portal seller. Satu NIM = satu akun yang bisa berperan sebagai pembeli DAN seller:
 *  - role 'pembeli'  : hanya marketplace
 *  - role 'penjual'  : marketplace + Seller Studio (dua dashboard, satu akun)
 * Pembeli yang daftar seller dengan NIM yang sama tidak membuat akun baru,
 * tapi mengaktifkan mode seller di akun yang sama setelah memasukkan password-nya.
 */
class SellerAuth extends BaseController
{
    public function login()
    {
        return view('seller/login');
    }

    public function register()
    {
        return view('seller/login'); // sama, pakai tab
    }

    public function doLogin()
    {
        $model = new UserModel();
        $user = $model->where('nim', trim((string) $this->request->getPost('nim')))->first();

        if (!$user || !password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return $this->kembaliLogin('Login gagal');
        }

        if (!empty($user['is_banned'])) {
            return $this->kembaliLogin('Akun kamu diblokir.' . (!empty($user['ban_reason']) ? ' Alasan: ' . $user['ban_reason'] : ''));
        }

        if ($user['role'] === 'admin') {
            return $this->kembaliLogin('Akun admin tidak bisa dipakai sebagai seller.');
        }

        // Akun pembeli belum aktif sebagai seller: arahkan ke pendaftaran dengan NIM yang sama
        if ($user['role'] !== 'penjual') {
            return $this->kembaliLogin('Akun ini belum aktif sebagai seller. Buka tab Sign up dan daftar dengan NIM yang sama untuk mengaktifkannya. Akun pembelimu tidak perlu dibuat ulang.');
        }

        session()->set([
            'user_id' => $user['id'],
            'user_nama' => $user['nama'],
            'user_nim' => $user['nim'],
            'nama' => $user['nama'],
            'foto_profil' => $user['foto_profil'] ?? null,
            'user_role' => $user['role'],
            'is_verified_seller' => $user['is_verified_seller'] ?? 0,
            'logged_in' => true
        ]);

        return redirect()->to('/seller');
    }

    public function doRegister()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $nim      = trim((string) $this->request->getPost('nim'));
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($nim === '' || $password === '') {
            return $this->kembaliDaftar('NIM dan password wajib diisi.');
        }

        $model = new UserModel();

        // NIM sudah terdaftar (mis. sebagai pembeli): aktifkan mode seller di akun yang sama
        $akun = $model->where('nim', $nim)->first();
        if ($akun) {
            return $this->aktifkanSeller($model, $akun, $password);
        }

        // NIM baru: daftar akun seller seperti biasa
        if ($nama === '' || $email === '') {
            return $this->kembaliDaftar('Semua field wajib diisi.');
        }
        if (!str_ends_with(strtolower($email), '@polimedia.ac.id')) {
            return $this->kembaliDaftar('Hanya email @polimedia.ac.id yang bisa mendaftar.');
        }
        if (strlen($password) < 8) {
            return $this->kembaliDaftar('Password minimal 8 karakter.');
        }
        if ($model->where('email', $email)->first()) {
            return $this->kembaliDaftar('Email ini sudah digunakan.');
        }

        try {
            $model->insert([
                'nama'     => $nama,
                'nim'      => $nim,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role'     => 'penjual',
                'is_verified_seller' => 0
            ]);
        } catch (\Throwable $e) {
            // mis. dua pendaftaran bersamaan dengan NIM yang sama
            log_message('error', 'Register seller gagal: ' . $e->getMessage());
            return $this->kembaliDaftar('Pendaftaran gagal. NIM atau email mungkin sudah terdaftar.');
        }

        return redirect()->to('/seller/login')->with('success', 'Berhasil daftar seller! Silakan login.');
    }

    /** Pembeli yang sudah punya akun menjadi seller juga, tanpa akun baru. Wajib password akun itu. */
    private function aktifkanSeller(UserModel $model, array $akun, string $password)
    {
        if (!password_verify($password, $akun['password'])) {
            return $this->kembaliDaftar('NIM ini sudah terdaftar. Untuk mengaktifkan mode seller di akun yang sama, isi password akun tersebut.');
        }
        if (!empty($akun['is_banned'])) {
            return $this->kembaliDaftar('Akun kamu diblokir.' . (!empty($akun['ban_reason']) ? ' Alasan: ' . $akun['ban_reason'] : ''));
        }
        if ($akun['role'] === 'admin') {
            return $this->kembaliDaftar('Akun admin tidak bisa dijadikan seller.');
        }
        if ($akun['role'] === 'penjual') {
            return redirect()->to('/seller/login')->with('success', 'Akun ini sudah terdaftar sebagai seller. Silakan login.');
        }

        $model->update($akun['id'], ['role' => 'penjual']);

        // Kalau sedang login di akun ini, Seller Studio langsung bisa dibuka tanpa login ulang
        if ((int) session()->get('user_id') === (int) $akun['id']) {
            session()->set('user_role', 'penjual');
        }

        return redirect()->to('/seller/login')->with('success', 'Akun pembelimu sekarang juga aktif sebagai seller. Login dengan NIM dan password yang sama.');
    }

    private function kembaliLogin(string $pesan)
    {
        return redirect()->to('/seller/login')->with('error', $pesan);
    }

    private function kembaliDaftar(string $pesan)
    {
        return redirect()->to('/seller/register')->with('error', $pesan)->withInput();
    }
}
