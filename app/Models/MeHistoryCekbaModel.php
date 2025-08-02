<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistoryCekbaModel extends Model
{
    protected $table = 'me_historycekba';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id', 'id_user', 'cekba_pilihanperangkat', 
        'cekba_tanggalperiksa', 'cekba_item', 'cekba_kondisi', 
        'cekba_checker', 'cekba_koordinator', 'cekba_keterangan', 'cekba_tanggal'
    ];
}
