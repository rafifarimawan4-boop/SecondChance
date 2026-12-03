<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // ─── Tampilkan halaman login (default tab: login)
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        // Simpan URL asal sebelum login (kalau ada dari query string)
        if ($this->request->getGet('redirect')) {
            session()->set('redirect_url', $this->request->getGet('redirect'));
        }
        return view('auth/login');
    }

    public function doLogin()
    {
        $nim = $this->request->getPost('nim');
        $password = $this->request->getPost('password');

        if (!$nim || !$password) {
            return redirect()->back()->with('error', 'NIM dan password wajib diisi.');
        }

        $model = new UserModel();
        $user = $model->where('nim', $nim)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'NIM atau password salah.')->withInput();
        }

        if (!empty($user['is_banned'])) {
            return redirect()->back()
                ->with('error', 'Akun kamu diblokir.' . (!empty($user['ban_reason']) ? ' Alasan: ' . $user['ban_reason'] : ''))
                ->withInput();
        }

        session()->set([
            'user_id' => $user['id'],
            'user_nama' => $user['nama'],
            'user_nim' => $user['nim'],
            'user_role' => $user['role'],
            'logged_in' => true,
        ]);

        // Balik ke halaman yang dituju sebelum login
        $redirectUrl = session()->get('redirect_url') ?? ($user['role'] === 'admin' ? '/admin' : '/dashboard');
        session()->remove('redirect_url');
        return redirect()->to($redirectUrl)->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }
    // ─── Tampilkan halaman register (tab daftar aktif)

    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login');
        }
        return null;
    }
    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login'); // satu view, JS yang atur tab-nya
    }

    // ─── Proses register
    public function doRegister()
    {
        $nama = trim($this->request->getPost('nama'));
        $nim = trim($this->request->getPost('nim'));
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        // Validasi semua field diisi
        if (!$nama || !$nim || !$email || !$password) {
            return redirect()->to('/register?tab=daftar')
                ->with('error', 'Semua field wajib diisi.')
                ->withInput();
        }

        // Validasi email harus @polimedia.ac.id
        if (!str_ends_with(strtolower($email), '@polimedia.ac.id')) {
            return redirect()->to('/register?tab=daftar')
                ->with('error', 'Hanya email @polimedia.ac.id yang bisa mendaftar.')
                ->withInput();
        }

        // Validasi panjang password
        if (strlen($password) < 8) {
            return redirect()->to('/register?tab=daftar')
                ->with('error', 'Password minimal 8 karakter.')
                ->withInput();
        }

        $model = new UserModel();

        // Cek NIM sudah terdaftar
        if ($model->where('nim', $nim)->first()) {
            return redirect()->to('/register?tab=daftar')
                ->with('error', 'NIM ini sudah terdaftar.')
                ->withInput();
        }

        // Cek email sudah terdaftar
        if ($model->where('email', $email)->first()) {
            return redirect()->to('/register?tab=daftar')
                ->with('error', 'Email ini sudah digunakan.')
                ->withInput();
        }

        // Simpan user baru
        $model->insert([
            'nama' => $nama,
            'nim' => $nim,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'pembeli',
        ]);

        return redirect()->to('/login')
            ->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // ─── Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Kamu berhasil keluar.');
    }
}