<?php

namespace App\Models;

use CodeIgniter\Model;

class MePeralatanModel extends Model
{
    protected $table = 'me_alatmesin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_alat', 'merk_alat', 'spesifikasi_alat', 'spare_alat', 'terpasang_alat', 'lokasi_alat', 'tanggal'];
}
