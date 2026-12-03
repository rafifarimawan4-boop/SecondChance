<?php

namespace App\Models;

use CodeIgniter\Model;

class NegosiasiModel extends Model
{
    protected $table = 'negosiasi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'produk_id', 'pembeli_id', 'penjual_id', 
        'harga_asli', 'harga_tawar', 'harga_counter',
        'status', 'pesan', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}