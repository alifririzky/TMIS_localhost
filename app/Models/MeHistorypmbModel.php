<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistorypmbModel extends Model
{
    protected $table = 'me_historypmb';
    protected $primaryKey = 'pmb_id';
    protected $allowedFields = ['pmb_id', 'pmb_user', 'pmb_lokasi', 'pmb_tanggal'];
}