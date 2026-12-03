<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'user_id',        // siapa yang upload
        'nama_produk',
        'kategori',       // buku, baju, elektronik, hobi, olahraga
        'kondisi',        // like new, good, fair
        'harga',
        'deskripsi',
        'keunggulan',     // JSON array ["poin 1", "poin 2"]
        'alasan_jual',
        'foto_utama',     // nama file foto utama
        'foto_tambahan',  // JSON array nama file foto tambahan
        'status',         // tersedia, terjual
        'lokasi_cod',
        'diskon',
        'label_diskon', // untuk diskon 
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}