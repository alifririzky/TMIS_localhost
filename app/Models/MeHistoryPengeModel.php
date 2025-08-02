<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistoryPengeModel extends Model
{
    protected $table = 'me_historypenge';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id', 'id_user', 'id_lokasi', 'penge_tanggalpemeriksaan', 
        'penge_bersihkan', 'penge_cek', 'penge_ukur', 
        'penge_freon', 'penge_ganticp', 'penge_tanggal'
    ];
}
