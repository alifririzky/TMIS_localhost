<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistoryBoilModel extends Model
{
    protected $table = 'me_historyboil';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id', 'id_user', 'id_boiler', 'id_shift', 'bo_tanggaloperasi', 'bo_tanggal', 'bo_bahanbakar', 'bo_bottomash', 'bo_bottomashpercent',
        'bo_flowmeter', 'bo_steam', 'bo_chaingrate', 'bo_tekanan', 'bo_feedwater', 'bo_frekuensi', 'bo_setelanboiler',
        'bo_blowdown', 'bo_boilerstop', 'bo_softener', 'bo_airboiler', 'bo_pemakaian', 'bo_persediaan', 'bo_hourmeter', 'bo_lapmasalah'
    ];
}
