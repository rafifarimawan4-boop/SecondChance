<?php
namespace App\Controllers;
use App\Models\UserModel;

class SellerProfile extends BaseSellerController
{
    private function cekSeller()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/seller/login');
        }
        if (session()->get('user_role') !== 'penjual') {
            return redirect()->to('/dashboard');
        }
        return null;
    }

    public function index()
    {
        $redirect = $this->cekSeller();
        if ($redirect) return $redirect;

        $userModel = new UserModel();
        $seller = $userModel->find(session()->get('user_id'));

        $data = array_merge($this->sellerNotifData, [
            'seller'     => $seller,
            'activeMenu' => 'profile',
        ]);

        return view('seller/profile', $data);
    }

    public function update()
    {
        $redirect = $this->cekSeller();
        if ($redirect) return $redirect;

        $userId = session()->get('user_id');
        $userModel = new UserModel();

        $updateData = [
            'nama' => $this->request->getPost('nama'),
        ];

        // Upload foto profil
        $foto = $this->request->getFile('foto_profil');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'assets/img/profil/', $namaFoto);
            $updateData['foto_profil'] = $namaFoto;

            // Update session nama juga
            session()->set('user_nama', $updateData['nama']);
        }

        $userModel->update($userId, $updateData);

        return redirect()->to('/seller/profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function tnc()
    {
        $redirect = $this->cekSeller();
        if ($redirect) return $redirect;

        $data = array_merge($this->sellerNotifData, [
            'activeMenu' => 'tnc',
        ]);

        return view('seller/tnc', $data);
    }
}