<?php

namespace App\Controllers;

use App\Libraries\Moderasi;

/** Panel admin. Akses dijaga oleh filter 'admin' di Routes.php. */
class Admin extends BaseController
{
    private const PER_HALAMAN = 20;

    public function index()
    {
        $db = \Config\Database::connect();

        $stat = [
            'pengguna'       => $db->table('users')->where('role !=', 'admin')->countAllResults(),
            'penjual'        => $db->table('users')->where('role', 'penjual')->countAllResults(),
            'diblokir'       => $db->table('users')->where('is_banned', 1)->countAllResults(),
            'produk_aktif'   => $db->table('produk')->where('status', 'tersedia')->countAllResults(),
            'produk_dihapus' => $db->table('produk')->where('status', 'dihapus')->countAllResults(),
            'laporan'        => $db->table('laporan')->where('status', 'pending')->countAllResults(),
        ];

        $laporan = $db->table('laporan l')
            ->select('l.*, u.nama AS pelapor, u.nim AS pelapor_nim')
            ->join('users u', 'u.id = l.user_id', 'left')
            ->whereIn('l.status', ['pending', 'diproses'])
            ->orderBy('l.id', 'DESC')->limit(10)->get()->getResultArray();

        $log = $db->table('admin_log l')
            ->select('l.*, u.nama AS admin_nama')
            ->join('users u', 'u.id = l.admin_id', 'left')
            ->orderBy('l.id', 'DESC')->limit(10)->get()->getResultArray();

        return view('Admin/dashboard', [
            'menu' => 'dashboard', 'judul' => 'Dashboard',
            'stat' => $stat, 'laporan' => $laporan, 'log' => $log,
        ]);
    }

    // ── Daftar semua produk
    public function produk()
    {
        $db     = \Config\Database::connect();
        $q      = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        $page   = max(1, (int) $this->request->getGet('page'));

        $builder = $db->table('produk p')
            ->select('p.id, p.nama_produk, p.kategori, p.harga, p.diskon, p.status, p.foto_utama, p.created_at, p.alasan_hapus, p.user_id, u.nama AS penjual_nama, u.nim AS penjual_nim, u.is_banned')
            ->join('users u', 'u.id = p.user_id', 'left');

        if ($q !== '') {
            $builder->groupStart()
                ->like('p.nama_produk', $q)->orLike('u.nama', $q)->orLike('u.nim', $q)
                ->groupEnd();
        }
        if (in_array($status, ['tersedia', 'pending', 'terjual', 'dihapus'], true)) {
            $builder->where('p.status', $status);
        }

        $total  = $builder->countAllResults(false);
        $produk = $builder->orderBy('p.id', 'DESC')
            ->limit(self::PER_HALAMAN, ($page - 1) * self::PER_HALAMAN)
            ->get()->getResultArray();

        return view('Admin/produk', [
            'menu' => 'produk', 'judul' => 'Produk',
            'produk' => $produk, 'total' => $total, 'page' => $page,
            'totalHalaman' => max(1, (int) ceil($total / self::PER_HALAMAN)),
            'query' => array_filter(['q' => $q, 'status' => $status]),
        ]);
    }

    // ── POST: hapus produk
    public function hapusProduk($id)
    {
        $alasan = $this->ambilAlasan();
        if ($alasan === null) {
            return redirect()->back()->with('error', 'Alasan wajib diisi (minimal 5 karakter).');
        }

        $hasil = (new Moderasi())->hapusProduk((int) $id, $alasan, (int) session()->get('user_id'));

        return redirect()->back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
    }

    // ── Daftar pengguna
    public function users()
    {
        $db     = \Config\Database::connect();
        $q      = trim((string) $this->request->getGet('q'));
        $filter = (string) $this->request->getGet('filter');
        $page   = max(1, (int) $this->request->getGet('page'));

        $builder = $db->table('users u')
            ->select("u.id, u.nim, u.nama, u.email, u.role, u.is_banned, u.ban_reason, u.rating, u.jumlah_review, u.created_at,
                (SELECT COUNT(*) FROM produk p WHERE p.user_id = u.id AND p.status = 'tersedia') AS produk_aktif", false);

        if ($q !== '') {
            $builder->groupStart()
                ->like('u.nama', $q)->orLike('u.nim', $q)->orLike('u.email', $q)
                ->groupEnd();
        }
        if ($filter === 'diblokir') {
            $builder->where('u.is_banned', 1);
        } elseif (in_array($filter, ['pembeli', 'penjual', 'admin'], true)) {
            $builder->where('u.role', $filter);
        }

        $total = $builder->countAllResults(false);
        $users = $builder->orderBy('u.id', 'DESC')
            ->limit(self::PER_HALAMAN, ($page - 1) * self::PER_HALAMAN)
            ->get()->getResultArray();

        return view('Admin/users', [
            'menu' => 'users', 'judul' => 'Pengguna',
            'users' => $users, 'total' => $total, 'page' => $page,
            'totalHalaman' => max(1, (int) ceil($total / self::PER_HALAMAN)),
            'query' => array_filter(['q' => $q, 'filter' => $filter]),
        ]);
    }

    // ── POST: blokir pengguna
    public function ban($id)
    {
        $alasan = $this->ambilAlasan();
        if ($alasan === null) {
            return redirect()->back()->with('error', 'Alasan wajib diisi (minimal 5 karakter).');
        }

        $hasil = (new Moderasi())->banUser((int) $id, $alasan, (int) session()->get('user_id'));

        return redirect()->back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
    }

    // ── POST: buka blokir
    public function unban($id)
    {
        $hasil = (new Moderasi())->unbanUser((int) $id, (int) session()->get('user_id'));

        return redirect()->back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
    }

    // ── POST: tandai laporan selesai
    public function selesaiLaporan($id)
    {
        $db = \Config\Database::connect();
        $db->table('laporan')->where('id', (int) $id)->update(['status' => 'selesai']);

        if ($db->affectedRows() > 0) {
            (new Moderasi())->catat((int) session()->get('user_id'), 'selesai_laporan', 'laporan', (int) $id, null);
        }

        return redirect()->back()->with('success', 'Laporan ditandai selesai.');
    }

    private function ambilAlasan(): ?string
    {
        $alasan = trim((string) $this->request->getPost('alasan'));

        return mb_strlen($alasan) >= 5 ? mb_substr($alasan, 0, 250) : null;
    }
}
