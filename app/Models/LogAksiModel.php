<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAksiModel extends Model
{
    protected $table = 'log_aksikey';
    protected $primaryKey = 'aksi_key';
    protected $allowedFields = ['aksi_nama'];
}
