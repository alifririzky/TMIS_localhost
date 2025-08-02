<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistorypmbDetailModel extends Model
{
    protected $table = 'me_historypmbdetail';
    protected $primaryKey = 'pmb_id';
    protected $allowedFields = ['pmb_id', 'alat_id', 'pmb_detail'];
}