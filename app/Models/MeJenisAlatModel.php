<?php

namespace App\Models;

use CodeIgniter\Model;

class MeJenisAlatModel extends Model
{
    protected $table = 'me_jenisalat';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_jenisalat'];
}
