<?php

namespace App\Libraries;

use App\Models\NotifikasiModel;

/**
 * Menerapkan status transaksi Midtrans ke tabel orders.
 * Dipakai bersama oleh webhook dan polling status, jadi aman dipanggil berulang (idempotent).
 */
class QrisSettlement
{
    /**
     * @param array $order   baris dari tabel orders
     * @param array $payload notifikasi Midtrans ATAU respons GET /v2/{order_id}/status
     * @return string paid | cancelled | pending | amount_mismatch | paid_after_cancel | already_done
     */
    public function apply(array $order, array $payload): string
    {
        $status = $payload['transaction_status'] ?? '';
        $fraud  = $payload['fraud_status'] ?? 'accept';

        // Nominal dari Midtrans harus sama dengan tagihan di database
        $dibayar = (int) round((float) ($payload['gross_amount'] ?? 0));
        if ($dibayar !== (int) $order['total']) {
            log_message('critical', "QRIS {$order['kode_order']}: nominal tidak cocok (Midtrans {$dibayar}, order {$order['total']})");
            return 'amount_mismatch';
        }

        if ($status === 'settlement' && $fraud === 'accept') {
            return $this->markPaid($order, $payload);
        }

        if (in_array($status, ['expire', 'deny', 'cancel', 'failure'], true)) {
            return $this->markFailed($order, $status);
        }

        return 'pending';
    }

    private function markPaid(array $order, array $payload): string
    {
        $db = \Config\Database::connect();

        if ($order['status'] === 'dibatalkan') {
            // Uang masuk tapi order sudah dibatalkan: harus ditangani manual (refund)
            log_message('critical', "QRIS {$order['kode_order']} dibayar setelah order dibatalkan. Perlu refund manual.");
            return 'paid_after_cancel';
        }

        $db->table('orders')
            ->where('id', $order['id'])
            ->where('status', 'menunggu')
            ->where('status_bayar', 'menunggu')
            ->update([
                'status'                  => 'dikirim',
                'status_bayar'            => 'lunas',
                'paid_at'                 => date('Y-m-d H:i:s'),
                'midtrans_transaction_id' => $payload['transaction_id'] ?? $order['midtrans_transaction_id'],
                'updated_at'              => date('Y-m-d H:i:s'),
            ]);

        // Hanya request pertama yang mengubah baris; notifikasi/retry berikutnya tidak melakukan apa-apa
        if ($db->affectedRows() < 1) {
            return 'already_done';
        }

        $this->notify($order['pembeli_id'], 'Pembayaran Berhasil!',
            'Pembayaran QRIS untuk Order #' . $order['kode_order'] . ' sudah kami terima. Penjual akan segera memprosesnya.');
        $this->notify($order['penjual_id'], 'Pembayaran Masuk',
            'Pembeli sudah membayar Order #' . $order['kode_order'] . ' via QRIS. Silakan siapkan barangnya.');

        return 'paid';
    }

    private function markFailed(array $order, string $status): string
    {
        $db = \Config\Database::connect();

        $db->table('orders')
            ->where('id', $order['id'])
            ->where('status', 'menunggu')
            ->where('status_bayar', 'menunggu')
            ->update([
                'status'       => 'dibatalkan',
                'alasan_batal' => $status === 'expire' ? 'Waktu pembayaran habis.' : 'Pembayaran gagal atau ditolak.',
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);

        if ($db->affectedRows() < 1) {
            return 'already_done';
        }

        // Produk kembali tersedia
        $db->table('produk')
            ->where('id', $order['produk_id'])
            ->where('status', 'pending')
            ->update(['status' => 'tersedia']);

        $this->notify($order['pembeli_id'], 'Pembayaran Dibatalkan',
            'Order #' . $order['kode_order'] . ' dibatalkan karena pembayaran tidak selesai tepat waktu.');

        return 'cancelled';
    }

    private function notify($userId, string $judul, string $pesan): void
    {
        try {
            (new NotifikasiModel())->insert([
                'user_id'    => $userId,
                'judul'      => $judul,
                'pesan'      => $pesan,
                'tipe'       => 'pembayaran',
                'is_read'    => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Notifikasi QRIS gagal: ' . $e->getMessage());
        }
    }
}
