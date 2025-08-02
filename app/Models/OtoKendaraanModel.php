<?php

namespace App\Models;

use CodeIgniter\Model;

class OtoKendaraanModel extends Model
{
    protected $table = 'oto_kendaraan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_kendaraan', 'nama_kendaraan', 'kapasitas_kendaraan'];
}
