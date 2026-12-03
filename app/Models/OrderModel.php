<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_order',
        'produk_id',
        'pembeli_id',
        'penjual_id',
        'harga',
        'biaya_admin',
        'total',
        'metode_bayar',
        'status',
        'status_bayar',
        'bukti_bayar',
        'alasan_batal',
        // Midtrans QRIS
        'midtrans_order_id',
        'midtrans_transaction_id',
        'qr_url',
        'qr_string',
        'payment_expires_at',
        'paid_at',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
