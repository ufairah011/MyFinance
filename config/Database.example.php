<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'myfinance_baru';
    private $username = 'root';
    private $password = '';

    public function connect()
    {
        $conn = null;

        try {
            $conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conn->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $conn->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

        } catch (PDOException $e) {
            error_log($e->getMessage());
            die('Koneksi database gagal. Periksa konfigurasi database.');
        }

        return $conn;
    }
}
