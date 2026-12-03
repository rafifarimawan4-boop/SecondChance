<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProdukModel;
use App\Models\OrderModel;
use App\Models\NotifikasiModel;

class Seller extends BaseSellerController
{
    // ── Cek apakah sudah login sebagai seller
    private function cekSeller()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/seller/login');
        }
        if (session()->get('user_role') !== 'penjual') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Kamu bukan seller.');
        }
        return null; // null = lolos
    }

    // ── Dashboard seller
    public function index()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $produkModel = new ProdukModel();

        // Data seller
        $seller = $userModel->find($userId);

        // Statistik produk
        $stats = [
            'active_listings' => $produkModel
                ->where('user_id', $userId)
                ->where('status', 'tersedia')
                ->countAllResults(),

            'pending_approval' => $produkModel
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->countAllResults(),

            'ready_to_ship' => 0, // nanti dari tabel orders
        ];

        $orders = [];

        $db = \Config\Database::connect();
        $orders = $db->table('orders o')
            ->select('o.*, p.nama_produk, p.foto_utama as foto_produk, u.nama as nama_pembeli')
            ->join('produk p', 'p.id = o.produk_id')
            ->join('users u', 'u.id = o.pembeli_id')
            ->where('o.penjual_id', $userId)
            ->whereIn('o.status', ['menunggu', 'verifikasi'])
            ->orderBy('o.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $stats['ready_to_ship'] = $db->table('orders')
            ->where('penjual_id', $userId)
            ->where('status', 'dikirim')
            ->countAllResults();

        $data = array_merge($this->sellerNotifData, [
            'seller' => $seller,
            'stats' => $stats,
            'orders' => $orders,
        ]);
        return view('seller/dashboard', $data);
    }

    // ── My Listings
    public function listings()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $produkModel = new ProdukModel();

        $produk = $produkModel
            ->where('user_id', $userId)
            ->where('status !=', 'dihapus') // produk yang dihapus admin tidak ditampilkan
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = array_merge($this->sellerNotifData, [
            'produk' => $produk
        ]);

        $data = array_merge($this->sellerNotifData, [
            'produk' => $produk
        ]);

        return view('seller/listings', $data);
    }

    // ── Tambah produk (form)
    public function tambahProduk()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        return view('seller/tambah-produk', $this->sellerNotifData);
    }

    // ── Proses simpan produk baru
    public function simpanProduk()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');

        // Upload foto produk
        $foto = $this->request->getFile('foto_utama');
        $namaFoto = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'assets/img/produk/', $namaFoto);
        }

        // Keunggulan
        $keunggulan = array_filter(
            $this->request->getPost('keunggulan') ?? []
        );

        // Diskon
        $diskon = (int) ($this->request->getPost('diskon') ?? 0);

        $produkModel = new ProdukModel();

        $produkModel->insert([
            'user_id' => $userId,
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori' => $this->request->getPost('kategori'),
            'kondisi' => $this->request->getPost('kondisi'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'alasan_jual' => $this->request->getPost('alasan_jual'),
            'lokasi_cod' => $this->request->getPost('lokasi_cod'),
            'keunggulan' => json_encode(array_values($keunggulan)),
            'foto_utama' => $namaFoto,
            'status' => 'tersedia',

            // Diskon
            'diskon' => $diskon,
            'label_diskon' => $diskon > 0
                ? $this->request->getPost('label_diskon')
                : null,
        ]);

        return redirect()->to('/seller/listings')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // ── Form edit produk
    // GET: /seller/produk/edit/{id}
    public function editProduk($id)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);

        // Pastikan produk milik seller ini
        if (!$produk || $produk['user_id'] !== session()->get('user_id') || $produk['status'] === 'dihapus') {
            return redirect()->to('/seller/listings')
                ->with('error', 'Produk tidak ditemukan.');
        }

        $data = array_merge($this->sellerNotifData, [
            'produk' => $produk,
        ]);

        return view('seller/edit-produk', $data);
    }

    // ── Proses update produk
    // POST: /seller/produk/update/{id}
    public function updateProduk($id)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);

        // Pastikan produk milik seller ini
        if (!$produk || $produk['user_id'] !== session()->get('user_id') || $produk['status'] === 'dihapus') {
            return redirect()->to('/seller/listings')
                ->with('error', 'Produk tidak ditemukan.');
        }

        // Data yang akan diupdate
        $updateData = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori' => $this->request->getPost('kategori'),
            'kondisi' => $this->request->getPost('kondisi'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'alasan_jual' => $this->request->getPost('alasan_jual'),
            'lokasi_cod' => $this->request->getPost('lokasi_cod'),
            'keunggulan' => json_encode(
                array_values(
                    array_filter($this->request->getPost('keunggulan') ?? [])
                )
            ),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Upload foto baru jika ada
        $foto = $this->request->getFile('foto_utama');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama
            if (!empty($produk['foto_utama'])) {
                $fotoLama = FCPATH . 'assets/img/produk/' . $produk['foto_utama'];
                if (file_exists($fotoLama)) {
                    unlink($fotoLama);
                }
            }
            // Simpan foto baru
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'assets/img/produk/', $namaFoto);
            $updateData['foto_utama'] = $namaFoto;
        }

        $produkModel->update($id, $updateData);

        return redirect()->to('/seller/listings')
            ->with('success', 'Produk "' . $updateData['nama_produk'] . '" berhasil diperbarui!');
    }

    public function hapusProduk($id)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);

        // Pastikan produk milik seller ini
        if (!$produk || $produk['user_id'] !== session()->get('user_id') || $produk['status'] === 'dihapus') {
            return redirect()->to('/seller/listings')->with('error', 'Produk tidak ditemukan.');
        }

        $produkModel->delete($id);
        return redirect()->to('/seller/listings')->with('success', 'Produk berhasil dihapus.');
    }

    public function tandaiTerjual($id)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);

        if (!$produk || $produk['user_id'] !== session()->get('user_id') || $produk['status'] === 'dihapus') {
            return redirect()->to('/seller/listings')->with('error', 'Produk tidak ditemukan.');
        }

        $produkModel->update($id, ['status' => 'terjual']);
        return redirect()->to('/seller/listings')->with('success', 'Produk ditandai sebagai terjual.');
    }

    public function orders()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $orders = $db->table('orders o')
            ->select('o.*, p.nama_produk, p.foto_utama as foto_produk, u.nama as nama_pembeli')
            ->join('produk p', 'p.id = o.produk_id')
            ->join('users u', 'u.id = o.pembeli_id')
            ->where('o.penjual_id', $userId)
            ->orderBy('o.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $data = array_merge($this->sellerNotifData, [
            'orders' => $orders
        ]);

        return view('seller/orders', $data);
    }

    public function verifyPayment($orderId)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $db = \Config\Database::connect();

        $order = $db->table('orders o')
            ->select('o.*, p.nama_produk, p.foto_utama, u.nama as nama_pembeli')
            ->join('produk p', 'p.id = o.produk_id')
            ->join('users u', 'u.id = o.pembeli_id')
            ->where('o.id', $orderId)
            ->where('o.penjual_id', session()->get('user_id'))
            ->get()->getRowArray();

        if (!$order) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan.']);
        }

        return $this->response->setJSON([
            'success' => true,
            'nama_produk' => $order['nama_produk'],
            'nama_pembeli' => $order['nama_pembeli'],
            'metode_bayar' => strtoupper($order['metode_bayar']),
            'harga' => 'Rp ' . number_format($order['harga'], 0, ',', '.'),
            'bukti_bayar' => $order['bukti_bayar']
                ? base_url('assets/img/bukti_bayar/' . $order['bukti_bayar'])
                : null,
            'status_bayar' => $order['status_bayar'],
        ]);
    }

    // GET: tampilkan detail untuk verify (dari dashboard)
    public function verifyDetail($orderId)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        // Redirect ke orders page dengan modal terbuka
        return redirect()->to('/seller/orders?verify=' . $orderId);
    }

    // POST: proses verifikasi pembayaran
    public function konfirmasiVerify($orderId)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        $order = $db->table('orders')
            ->where('id', $orderId)
            ->where('penjual_id', $userId)
            ->get()->getRowArray();

        if (!$order) {
            return $this->response->setJSON(['success' => false, 'message' => 'Order tidak ditemukan.']);
        }

        // Order QRIS Midtrans diverifikasi otomatis, seller tidak boleh mengubahnya manual
        if (!empty($order['midtrans_order_id'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pembayaran QRIS diverifikasi otomatis oleh Midtrans.']);
        }

        // Verifikasi manual hanya untuk order lama yang memang menunggu verifikasi
        if ($order['status'] !== 'verifikasi') {
            return $this->response->setJSON(['success' => false, 'message' => 'Order ini tidak sedang menunggu verifikasi.']);
        }

        // Update status
        $db->table('orders')->where('id', $orderId)->update([
            'status' => 'dikirim',
            'status_bayar' => 'lunas',
        ]);

        // Notifikasi ke pembeli
        try {
            $notifModel = new NotifikasiModel();
            $notifModel->insert([
                'user_id' => $order['pembeli_id'],
                'judul' => 'Pembayaran Terverifikasi!',
                'pesan' => 'Seller telah memverifikasi pembayaranmu untuk Order #' . $order['kode_order'] . '. Silakan tunggu barang dikirim.',
                'tipe' => 'pembayaran',
                'is_read' => 0,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Notif verify gagal: ' . $e->getMessage());
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Pembayaran berhasil diverifikasi!']);
    }

    public function getPaymentDetail($orderId)
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $db = \Config\Database::connect();

        $order = $db->table('orders o')
            ->select('o.*, p.nama_produk, u.nama as nama_pembeli, o.bukti_bayar')
            ->join('produk p', 'p.id = o.produk_id')
            ->join('users u', 'u.id = o.pembeli_id')
            ->where('o.id', $orderId)
            ->where('o.penjual_id', session()->get('user_id'))
            ->get()->getRowArray();

        if (!$order) {
            return $this->response->setJSON(['success' => false]);
        }

        return $this->response->setJSON([
            'success' => true,
            'nama_produk' => $order['nama_produk'],
            'nama_pembeli' => $order['nama_pembeli'],
            'metode_bayar' => strtoupper($order['metode_bayar']),
            'harga' => 'Rp ' . number_format($order['harga'], 0, ',', '.'),
            'bukti_bayar' => $order['bukti_bayar']
                ? base_url('assets/img/bukti_bayar/' . $order['bukti_bayar'])
                : null,
            'status_bayar' => $order['status_bayar'],
        ]);
    }

    public function reviews()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        // Ambil semua review untuk seller ini
        $reviews = $db->table('reviews r')
            ->select('r.*, u.nama as nama_pembeli, p.nama_produk')
            ->join('users u', 'u.id = r.pembeli_id')
            ->join('produk p', 'p.id = r.produk_id')
            ->where('r.penjual_id', $userId)
            ->orderBy('r.created_at', 'DESC')
            ->get()->getResultArray();

        // Statistik
        $totalReview = count($reviews);
        $avgRating = $totalReview > 0
            ? round(array_sum(array_column($reviews, 'rating')) / $totalReview, 1)
            : 0;

        // Hitung items sold
        $itemsSold = $db->table('orders')
            ->where('penjual_id', $userId)
            ->where('status', 'selesai')
            ->countAllResults();

        $data = array_merge($this->sellerNotifData, [
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'totalReview' => $totalReview,
            'itemsSold' => $itemsSold,
            'activeMenu' => 'reviews',
        ]);

        return view('seller/reviews', $data);
    }

    public function profile()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $db = \Config\Database::connect();

        $seller = $userModel->find($userId);

        $itemsSold = $db->table('orders')
            ->where('penjual_id', $userId)
            ->where('status', 'selesai')
            ->countAllResults();

        $activeListings = (new ProdukModel())
            ->where('user_id', $userId)
            ->where('status', 'tersedia')
            ->countAllResults();

        $data = array_merge($this->sellerNotifData, [
            'seller' => $seller,
            'itemsSold' => $itemsSold,
            'activeListings' => $activeListings,
            'activeMenu' => 'profile',
        ]);

        return view('seller/profile', $data);
    }

    public function updateProfile()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $userModel = new UserModel();

        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $pwBaru = $this->request->getPost('password_baru');
        $pwKonfirmasi = $this->request->getPost('password_konfirmasi');

        if (!str_ends_with($email, '@polimedia.ac.id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email tidak valid.']);
        }

        $data = ['nama' => $nama, 'email' => $email];

        if (!empty($pwBaru)) {
            if ($pwBaru !== $pwKonfirmasi) {
                return $this->response->setJSON(['success' => false, 'message' => 'Password tidak cocok.']);
            }
            $data['password'] = password_hash($pwBaru, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $data);

        // Update session nama
        session()->set('nama', $nama);

        return $this->response->setJSON(['success' => true, 'nama' => $nama]);
    }

    public function uploadFotoSeller()
    {
        $redirect = $this->cekSeller();
        if ($redirect)
            return $redirect;

        $userId = session()->get('user_id');
        $userModel = new UserModel();

        $foto = $this->request->getFile('foto');

        if (!$foto || !$foto->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'File tidak valid.']);
        }
        if ($foto->getSizeByMetricUnit(\CodeIgniter\Files\FileSizeUnit::MB) > 2) {
            return $this->response->setJSON(['success' => false, 'message' => 'Ukuran foto maksimal 2MB.']);
        }

        $namaFile = $foto->getRandomName();
        $foto->move(FCPATH . 'assets/img/profil/', $namaFile);

        $userModel->update($userId, ['foto_profil' => $namaFile]);
        session()->set('foto_profil', $namaFile);

        return $this->response->setJSON([
            'success' => true,
            'url' => base_url('assets/img/profil/' . $namaFile),
        ]);
    }

    // ── Logout seller
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/seller/login');
    }
}