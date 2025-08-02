<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistoryKompModel extends Model
{
    protected $table = 'me_historykomp';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id', 'id_user', 'id_lokasi', 'komp_tanggalpemeriksaan', 
        'komp_pengukurwaktu', 'komp_bersihkan', 'komp_tambah', 
        'komp_ukur', 'komp_cek', 'komp_ganti', 'komp_tanggal'
    ];
}
