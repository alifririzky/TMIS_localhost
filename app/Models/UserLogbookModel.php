<?php

namespace App\Models;

use CodeIgniter\Model;

class UserLogbookModel extends Model
{
    protected $table = 'user_logbook';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id', 'user_id', 'fitur_key', 'aksi_key', 'tanggal'];
}
