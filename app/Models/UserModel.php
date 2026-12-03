<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'nim',
        'nama',
        'email',
        'password',
        'role',
        'is_verified_seller',
        'foto_profil',
        'rating',
        'jumlah_review',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}