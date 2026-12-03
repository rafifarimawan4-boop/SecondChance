<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return null;
    }

    public function index()
    {
        $redirect = $this->cekLogin();
        if ($redirect) return $redirect;

        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $db = \Config\Database::connect();
        $totalTerjual = $db->table('produk')
            ->where('user_id', $userId)
            ->where('status', 'terjual')
            ->countAllResults();

        $totalAktif = $db->table('produk')
            ->where('user_id', $userId)
            ->where('status', 'tersedia')
            ->countAllResults();

        return view('profile/index', [
            'user'         => $user,
            'totalTerjual' => $totalTerjual,
            'totalAktif'   => $totalAktif,
        ]);
    }

    // ── Upload foto profil
    public function uploadFoto()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false]);
        }

        $foto = $this->request->getFile('foto');

        if (!$foto || !$foto->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File tidak valid.'
            ]);
        }

        // Validasi tipe file
        if (!in_array($foto->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format harus JPG, PNG, atau WEBP.'
            ]);
        }

        // Validasi ukuran (2MB)
        if ($foto->getSize() > 2 * 1024 * 1024) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ukuran foto maksimal 2MB.'
            ]);
        }

        // Buat folder kalau belum ada
        $uploadPath = FCPATH . 'assets/img/profil/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $namaFile = $foto->getRandomName();
        $foto->move($uploadPath, $namaFile);

        // Update database
        $userId = session()->get('user_id');
        $userModel = new UserModel();

        // Hapus foto lama kalau ada
        $user = $userModel->find($userId);
        if (!empty($user['foto_profil'])) {
            $fotoLama = $uploadPath . $user['foto_profil'];
            if (file_exists($fotoLama)) unlink($fotoLama);
        }

        $userModel->update($userId, ['foto_profil' => $namaFile]);

        return $this->response->setJSON([
            'success' => true,
            'url'     => base_url('assets/img/profil/' . $namaFile),
        ]);
    }

    // ── Update profil (nama, email, password)
    public function update()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false]);
        }

        $userId    = session()->get('user_id');
        $nama      = trim($this->request->getPost('nama'));
        $email     = trim($this->request->getPost('email'));
        $pwBaru    = $this->request->getPost('password_baru');
        $pwKonfirm = $this->request->getPost('password_konfirmasi');

        // Validasi email
        if (!str_ends_with(strtolower($email), '@polimedia.ac.id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hanya email @polimedia.ac.id yang diterima.'
            ]);
        }

        $updateData = ['nama' => $nama, 'email' => $email];

        // Update password kalau diisi
        if (!empty($pwBaru)) {
            if ($pwBaru !== $pwKonfirm) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Konfirmasi password tidak cocok.'
                ]);
            }
            if (strlen($pwBaru) < 8) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Password minimal 8 karakter.'
                ]);
            }
            $updateData['password'] = password_hash($pwBaru, PASSWORD_DEFAULT);
        }

        $userModel = new UserModel();
        $userModel->update($userId, $updateData);

        // Update session nama
        session()->set('user_nama', $nama);

        return $this->response->setJSON([
            'success' => true,
            'nama'    => $nama,
        ]);
    }

    // ── Toggle mode seller
    public function toggleSeller()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false]);
        }

        if (session()->get('user_role') === 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Akun admin tidak bisa diubah ke mode seller.']);
        }

        $aktif    = $this->request->getPost('aktif') === '1';
        $userId   = session()->get('user_id');
        $userModel = new UserModel();

        $userModel->update($userId, [
            'is_verified_seller' => $aktif ? 1 : 0,
            'role'               => $aktif ? 'penjual' : 'pembeli',
        ]);

        session()->set('user_role', $aktif ? 'penjual' : 'pembeli');

        return $this->response->setJSON([
            'success'  => true,
            'redirect' => $aktif ? base_url('seller') : null,
        ]);
    }
}