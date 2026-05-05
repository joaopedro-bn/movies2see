<?php

namespace App\Database;
use PDO;

class Database {
    public static function getConn() {

            $host = 'localhost';
            $username = 'root';
            $pass = '';
            $db = 'mvc';

            $conn = new PDO ("mysql:host=$host;dbname=$db", $username, $pass);
            return $conn;
    }
}