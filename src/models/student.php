<?php

class Student {

    private PDO $conn;

    public function __construct(PDO $conn) {

        $this->conn = $conn;
    }

    public function getAllStudents(): array {

        $sql = "SELECT * FROM Students";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(
        string $id,
        string $stdname,
        string $major,
        string $tel
    ): bool {

        $sql = "INSERT INTO Students
            (id, stdname, major, tel)
            VALUES (:id, :stdname, :major, :tel)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':stdname' => $stdname,
            ':major' => $major,
            ':tel' => $tel
        ]);
    }

    public function delete(string $id): bool {
        $sql = "DELETE FROM Students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}