<?php

namespace App\Models;

use CodeIgniter\Model;

class CeklisModel extends Model
{
    protected $table = 'oto_ceklist';
    protected $primaryKey = 'id';
    protected $allowedFields = ['cek_nama'];
}
