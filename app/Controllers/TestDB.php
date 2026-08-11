<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class TestDB extends Controller
{
    public function index()
    {
        $db = Database::connect();
        $query = $db->query("SELECT * FROM kategori");
        $result = $query->getResult();
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    }
}
