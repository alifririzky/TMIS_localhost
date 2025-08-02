<?php

namespace App\Models;

use CodeIgniter\Model;

class MeBoilclaveModel extends Model
{
    protected $table = 'me_boilclave';
    protected $primaryKey = 'id_boilclave';
    protected $allowedFields = [
        'id_boilclave', 'nama_boilclave'
    ];
}
