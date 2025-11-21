<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private $host = 'db'; // Nome do serviço no docker-compose
    private $db_name = 'poetry_db';
    private $username = 'user';
    private $password = 'userpass';
    private $conn;

    public function connect()
    {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";

            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Erro na conexão: " . $e->getMessage();
            exit;
        }

        return $this->conn;
    }
}
