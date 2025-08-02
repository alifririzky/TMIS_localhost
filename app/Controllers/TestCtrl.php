<?php namespace App\Controllers;

use CodeIgniter\Controller;

class TestCtrl extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function cobaDB()
    {
        $query = $this->db->query('SELECT * FROM user_account');
        $result = $query->getResult();
        dd($result);
    }
    public function helloTest()
    {
    echo "hello world, from home controller";
    }
}
