<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'NAMA_DATABASE_HOSTING';
    private $username = 'USERNAME_DATABASE_HOSTING';
    private $password = 'PASSWORD_DATABASE_HOSTING';

    public function connect()
    {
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

            return $conn;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            http_response_code(500);

            exit('Koneksi database gagal. Periksa konfigurasi database hosting.');
        }
    }
}
