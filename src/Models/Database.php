<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $host = 'localhost';
            $dbname = 'ficheetudiant';
            $user = 'root';
            $pass = 'root';
            $charset = 'utf8mb4';
            $port = 3306;

            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset;port=$port";
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$instance;
    }
}
