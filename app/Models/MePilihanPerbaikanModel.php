<?php

namespace App\Models;

use CodeIgniter\Model;

class MePilihanPerbaikanModel extends Model
{
    protected $table = 'me_pilihanperbaikan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_pilihperbaiki'];
}
