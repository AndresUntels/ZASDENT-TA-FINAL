<?php

class Database {
    private $host = "localhost";
    private $db = "androlag_albumclinica--nuevo";
    private $user = "root";
    private $pass = "";
    private $charset = "utf8";

    public function getConnection() {
        $dsn = "mysql:host=$this->host;dbname=$this->db;charset=$this->charset";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        try {
            $pdo = new PDO($dsn, $this->user, $this->pass, $options);
            return $pdo;
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }
}
