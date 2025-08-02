<?php

namespace App\Models;

use CodeIgniter\Model;

class MeLokasiModel extends Model
{
    protected $table = 'me_lokasi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_lokasi'];
}
