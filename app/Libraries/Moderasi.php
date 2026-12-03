<?php

namespace App\Libraries;

use App\Models\NotifikasiModel;

/**
 * Aksi moderasi admin: hapus produk, blokir dan buka blokir pengguna.
 * Semua aksi dicatat di tabel admin_log.
 */
class Moderasi
{
    public const ALASAN_BAN = 'Akun penjual diblokir';

    /**
     * Hapus produk (soft delete: status 'dihapus', data tetap ada untuk riwayat order dan bukti).
     * Order yang belum dibayar dibatalkan, tawaran yang berjalan ditolak.
     */
    public function hapusProduk(int $produkId, string $alasan, int $adminId, bool $dariBan = false): array
    {
        $db     = \Config\Database::connect();
        $produk = $db->table('produk')->where('id', $produkId)->get()->getRowArray();

        if (!$produk) {
            return $this->gagal('Produk tidak ditemukan.');
        }
        if ($produk['status'] === 'dihapus') {
            return $this->gagal('Produk sudah dihapus sebelumnya.');
        }

        // 1) Order yang belum dibayar dibatalkan
        $dibatalkan = 0;
        $gagal      = 0;
        $orders = $db->table('orders')
            ->where('produk_id', $produkId)->where('status', 'menunggu')
            ->get()->getResultArray();

        foreach ($orders as $order) {
            $hasil = $this->batalkanOrderBelumBayar($order, 'Produk dihapus admin karena melanggar aturan.');
            if ($hasil === 'dibatalkan') {
                $dibatalkan++;
            } elseif ($hasil === 'gagal') {
                $gagal++;
            }
        }

        // 2) Order yang sudah dibayar tidak bisa dibatalkan otomatis: admin harus menanganinya
        $perluRefund = $db->table('orders')
            ->where('produk_id', $produkId)->whereIn('status', ['verifikasi', 'dikirim'])
            ->countAllResults();

        // 3) Tawaran yang masih berjalan ditolak
        $sekarang = date('Y-m-d H:i:s');
        $db->table('negosiasi')
            ->where('produk_id', $produkId)->whereIn('status', ['pending', 'countered'])
            ->update(['status' => 'declined', 'updated_at' => $sekarang]);

        // 4) Tandai produk dihapus
        $db->table('produk')->where('id', $produkId)->update([
            'status'       => 'dihapus',
            'alasan_hapus' => mb_substr($alasan, 0, 255),
            'dihapus_at'   => $sekarang,
            'updated_at'   => $sekarang,
        ]);

        if (!$dariBan) {
            $this->notify($produk['user_id'], 'Produkmu Dihapus Admin',
                'Produk "' . $produk['nama_produk'] . '" dihapus karena melanggar aturan. Alasan: ' . $alasan);
            $this->catat($adminId, 'hapus_produk', 'produk', $produkId, $alasan);
        }

        $pesan = 'Produk "' . $produk['nama_produk'] . '" dihapus.';
        if ($dibatalkan > 0) {
            $pesan .= " {$dibatalkan} order yang belum dibayar dibatalkan.";
        }
        if ($perluRefund > 0) {
            $pesan .= " PERHATIAN: {$perluRefund} order sudah dibayar dan perlu ditangani manual (refund).";
        }
        if ($gagal > 0) {
            $pesan .= " PERHATIAN: {$gagal} order QRIS gagal dibatalkan otomatis (Midtrans tidak merespons), cek manual.";
        }

        return [
            'ok'           => true,
            'message'      => $pesan,
            'dibatalkan'   => $dibatalkan,
            'perlu_refund' => $perluRefund,
            'gagal'        => $gagal,
        ];
    }

    /** Blokir pengguna: tidak bisa login, produk aktif dihapus, order belum dibayar dibatalkan. */
    public function banUser(int $userId, string $alasan, int $adminId): array
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('id', $userId)->get()->getRowArray();

        if (!$user) {
            return $this->gagal('Pengguna tidak ditemukan.');
        }
        if ($user['role'] === 'admin' || $userId === $adminId) {
            return $this->gagal('Akun admin tidak bisa diblokir.');
        }
        if (!empty($user['is_banned'])) {
            return $this->gagal('Pengguna sudah diblokir.');
        }

        $sekarang = date('Y-m-d H:i:s');
        $db->table('users')->where('id', $userId)->update([
            'is_banned'  => 1,
            'ban_reason' => mb_substr($alasan, 0, 255),
            'banned_at'  => $sekarang,
            'updated_at' => $sekarang,
        ]);

        // Produk aktif milik pengguna ikut dihapus
        $produk = $db->table('produk')->select('id')
            ->where('user_id', $userId)->whereIn('status', ['tersedia', 'pending'])
            ->get()->getResultArray();

        $jumlahProduk = 0;
        $perluRefund  = 0;
        foreach ($produk as $p) {
            $hasil = $this->hapusProduk((int) $p['id'], self::ALASAN_BAN, $adminId, true);
            if ($hasil['ok']) {
                $jumlahProduk++;
                $perluRefund += $hasil['perlu_refund'];
            }
        }

        // Order yang belum dibayar milik pengguna sebagai pembeli dibatalkan
        $orders = $db->table('orders')
            ->where('pembeli_id', $userId)->where('status', 'menunggu')
            ->get()->getResultArray();
        foreach ($orders as $order) {
            $this->batalkanOrderBelumBayar($order, 'Akun pembeli diblokir.');
        }

        $this->catat($adminId, 'ban_user', 'user', $userId, $alasan);

        $pesan = 'Pengguna ' . $user['nama'] . ' diblokir.';
        if ($jumlahProduk > 0) {
            $pesan .= " {$jumlahProduk} produk aktifnya dihapus.";
        }
        if ($perluRefund > 0) {
            $pesan .= " PERHATIAN: {$perluRefund} order sudah dibayar dan perlu ditangani manual (refund).";
        }

        return ['ok' => true, 'message' => $pesan];
    }

    /** Buka blokir dan kembalikan produk yang dulu ikut dihapus karena blokir. */
    public function unbanUser(int $userId, int $adminId): array
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('id', $userId)->get()->getRowArray();

        if (!$user) {
            return $this->gagal('Pengguna tidak ditemukan.');
        }
        if (empty($user['is_banned'])) {
            return $this->gagal('Pengguna tidak sedang diblokir.');
        }

        $sekarang = date('Y-m-d H:i:s');
        $db->table('users')->where('id', $userId)->update([
            'is_banned'  => 0,
            'ban_reason' => null,
            'banned_at'  => null,
            'updated_at' => $sekarang,
        ]);

        $aktif = "EXISTS (SELECT 1 FROM orders o WHERE o.produk_id = produk.id AND o.status IN ('menunggu','verifikasi','dikirim'))";
        $pulih = ['alasan_hapus' => null, 'dihapus_at' => null, 'updated_at' => $sekarang];

        // Produk yang masih punya order berjalan kembali ke 'pending', sisanya ke 'tersedia'
        $db->table('produk')
            ->where('user_id', $userId)->where('status', 'dihapus')->where('alasan_hapus', self::ALASAN_BAN)
            ->where($aktif, null, false)
            ->update($pulih + ['status' => 'pending']);

        $db->table('produk')
            ->where('user_id', $userId)->where('status', 'dihapus')->where('alasan_hapus', self::ALASAN_BAN)
            ->update($pulih + ['status' => 'tersedia']);
        $dipulihkan = $db->affectedRows();

        $this->catat($adminId, 'unban_user', 'user', $userId, null);

        $pesan = 'Blokir ' . $user['nama'] . ' dibuka.';
        if ($dipulihkan > 0) {
            $pesan .= " {$dipulihkan} produk dikembalikan.";
        }

        return ['ok' => true, 'message' => $pesan];
    }

    /** @return string dibatalkan | dibayar | gagal | lewati */
    private function batalkanOrderBelumBayar(array $order, string $alasan): string
    {
        // Order QRIS: matikan QR dulu supaya tidak bisa dibayar setelah dibatalkan
        if (!empty($order['midtrans_order_id'])) {
            $midtrans = new MidtransQris();
            $midtrans->expire($order['midtrans_order_id']);
            $tx       = $midtrans->status($order['midtrans_order_id']);
            $txStatus = $tx['transaction_status'] ?? '';

            if ($txStatus === 'settlement') {
                (new QrisSettlement())->apply($order, $tx); // ternyata sudah dibayar
                return 'dibayar';
            }
            if (!in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
                return 'gagal';
            }
        }

        $db = \Config\Database::connect();
        $db->table('orders')
            ->where('id', $order['id'])->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan', 'alasan_batal' => $alasan, 'updated_at' => date('Y-m-d H:i:s')]);

        if ($db->affectedRows() < 1) {
            return 'lewati';
        }

        $this->notify($order['pembeli_id'], 'Pesanan Dibatalkan',
            'Order #' . $order['kode_order'] . ' dibatalkan: ' . $alasan, 'pembayaran');

        return 'dibatalkan';
    }

    public function catat(int $adminId, string $aksi, string $tipe, int $targetId, ?string $alasan): void
    {
        try {
            \Config\Database::connect()->table('admin_log')->insert([
                'admin_id'    => $adminId,
                'aksi'        => $aksi,
                'target_tipe' => $tipe,
                'target_id'   => $targetId,
                'alasan'      => $alasan !== null ? mb_substr($alasan, 0, 255) : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Catat admin_log gagal: ' . $e->getMessage());
        }
    }

    private function notify($userId, string $judul, string $pesan, string $tipe = 'moderasi'): void
    {
        try {
            (new NotifikasiModel())->insert([
                'user_id'    => $userId,
                'judul'      => $judul,
                'pesan'      => $pesan,
                'tipe'       => $tipe,
                'is_read'    => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Notifikasi moderasi gagal: ' . $e->getMessage());
        }
    }

    private function gagal(string $pesan): array
    {
        return ['ok' => false, 'message' => $pesan];
    }
}
