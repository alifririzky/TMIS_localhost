<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryUnitModel extends Model
{
    protected $table = 'oto_historyunit';
    protected $primaryKey = 'id';
    //id tok
    //bikin query manual
    protected $allowedFields = ['id', 'id_kendaraan', 'hu_tanggal', 'hu_detail', 'hu_totaljam', 'hu_jamhari'];

    public function tambahCeklisKendaraan($data)
    {
        $this->insert($data);
        return $this->getInsertID();
    }
}
