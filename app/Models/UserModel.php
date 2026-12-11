<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $allowedFields    = ['nama_depan', 'nama_belakang', 'username', 'email', 'password', 'foto_profile', 'nomor_hp', 'alamat', 'bio'];
    protected $useTimestamps    = false;
}