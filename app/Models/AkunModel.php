<?php
namespace App\Models;
use CodeIgniter\Model;

class AkunModel extends Model
{
    protected $table = 'akun';
    protected $primaryKey = 'kode_akun'; // PENTING: Harus sama dengan DB
    protected $allowedFields = ['kode_akun', 'nama_akun', 'tipe_akun'];
    protected $useAutoIncrement = false; // Karena pakai kode_akun manual
}