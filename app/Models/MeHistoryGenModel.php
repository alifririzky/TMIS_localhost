<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistoryGenModel extends Model
{
    protected $table = 'me_historygen';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id', 'id_user', 'id_lokasi', 'gen_operasi', 'gen_tanggaloperasi', 'gen_jam', 
        'gen_pengukurwaktu', 'gen_rpm', 'gen_frekuensi', 
        'gen_tengangan', 'gen_tanggal'
    ];
}
