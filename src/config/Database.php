<?php

class Databases {

    private string $dbname = "studentdb";
    private string $username = "root";
    private string $password = "1234";

    public function connect(): PDO {
        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '3307';

        try {

            $conn = new PDO(
                "mysql:host={$host};port={$port};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conn;

        } catch (PDOException $e) {

            die("Database Connection Error: " . $e->getMessage());
        }
    }
}

?>
