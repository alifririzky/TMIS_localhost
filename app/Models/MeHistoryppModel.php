<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistoryppModel extends Model
{
    protected $table = 'me_historypp';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id', 'id_user', 'id_lokasi', 'id_alatmesin', 'id_jenisalat', 'pp_unitaplikasi', 'pp_area', 'pp_jenisrusak', 'pp_perbaiki', 'pp_targetwaktu', 'pp_pilihperbaikan', 'pp_tanggal'];
}
