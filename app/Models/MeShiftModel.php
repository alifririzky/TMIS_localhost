<?php

namespace App\Models;

use CodeIgniter\Model;

class MeShiftModel extends Model
{
    protected $table = 'me_shift';
    protected $primaryKey = 'id_shift';
    protected $allowedFields = [
        'id_shift', 'nama_shift'
    ];
}
