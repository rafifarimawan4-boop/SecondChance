<?php
namespace App\Controllers;

class Help extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return view('help/index');
    }

    public function kirim()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false]);
        }

        $alasan   = $this->request->getPost('alasan');
        $kronologi = $this->request->getPost('kronologi');
        $userId   = session()->get('user_id');

        // Upload bukti
        $foto = $this->request->getFile('bukti');
        $namaFoto = null;
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'assets/img/laporan/', $namaFoto);
        }

        $db = \Config\Database::connect();
        $db->table('laporan')->insert([
            'user_id'   => $userId,
            'alasan'    => $alasan,
            'kronologi' => $kronologi,
            'bukti'     => $namaFoto,
            'status'    => 'pending',
            'created_at'=> date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON(['success' => true]);
    }
}