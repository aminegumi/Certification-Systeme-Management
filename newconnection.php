<?php
class connection {
    public $conn;
    public function __construct() {
        $host = getenv('CERT_DB_HOST') ?: '127.0.0.1';
        $user = getenv('CERT_DB_USER');
        $password = getenv('CERT_DB_PASSWORD');
        if (!$user || $password === false || $password === '') {
            throw new RuntimeException('Local demo database configuration missing.');
        }
        try {
            $this->conn = new mysqli($host, $user, $password);
            $this->conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            throw new RuntimeException('Local demo database unavailable.');
        }
    }
    public function createDatabase($dbName) {
        if ($dbName !== 'courserax') throw new InvalidArgumentException('Unsupported database.');
        $this->conn->query('CREATE DATABASE IF NOT EXISTS courserax');
    }
    public function selectDatabase($dbName) {
        if ($dbName !== 'courserax') throw new InvalidArgumentException('Unsupported database.');
        $this->conn->select_db('courserax');
    }
    public function createTable($query) {
        $this->conn->query($query);
    }
}
