<?php

namespace App\Models;

use CodeIgniter\Model;

class MeBoilerModel extends Model
{
    protected $table = 'me_boiler';
    protected $primaryKey = 'id_boiler';
    protected $allowedFields = [
        'id_boiler', 'nama_boiler', 'kapasitas_boiler'
    ];
}
