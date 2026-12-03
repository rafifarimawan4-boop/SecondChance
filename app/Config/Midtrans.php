<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi Midtrans. Nilai diisi dari file .env:
 *   midtrans.serverKey     = SB-Mid-server-xxxx
 *   midtrans.isProduction  = false
 *   midtrans.expiryMinutes = 60
 */
class Midtrans extends BaseConfig
{
    public string $serverKey = '';
    public bool $isProduction = false;

    /** Batas waktu bayar QRIS (menit). Midtrans tidak menyarankan di bawah 15. */
    public int $expiryMinutes = 60;
}
