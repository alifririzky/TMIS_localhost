<?php

namespace App\Models;

use CodeIgniter\Model;

class MeHistorylpModel extends Model
{
    protected $table = 'me_historylp';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id', 'id_historypp', 'lp_tipeperbaikan', 'lp_penggantiankomponen', 'lp_ampere', 'lp_suara', 'lp_bautpengikat', 'lp_target', 'lp_mulai', 'lp_jeda', 'lp_selesai', 'lp_penyebabjeda', 'lp_tanggal'];
}