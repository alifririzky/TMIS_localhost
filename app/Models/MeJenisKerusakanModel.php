<?php

namespace App\Models;

use CodeIgniter\Model;

class MeJenisKerusakanModel extends Model
{
    protected $table = 'me_jeniskerusakan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_jenisrusak'];
}
