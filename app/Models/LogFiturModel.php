<?php

namespace App\Models;

use CodeIgniter\Model;

class LogFiturModel extends Model
{
    protected $table = 'log_fiturkey';
    protected $primaryKey = 'fitur_key';
    protected $allowedFields = ['fitur_nama'];
}
