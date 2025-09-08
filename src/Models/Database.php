<?php

namespace App\Models;

class Database {


    public static function connection()
    {
        $pdo = new \Pdo('pgsql:host=localhost,port=5432,dbname=postgres','postgres','@postgres');
        
        return $pdo;
    }
}