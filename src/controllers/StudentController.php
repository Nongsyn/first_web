<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/student.php';

class StudentController {

    private Student $student;

    public function __construct() {

        $database = new Databases();
        $db = $database->connect();

        $this->student = new Student($db);
    }

    public function index(): void {

        $students = $this->student->getAllStudents();

        require __DIR__ . '/../views/Student/index.php';
    }

    public function create(): void {
        require __DIR__ . '/../views/Student/create.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $fields = ['id', 'stdname', 'major', 'tel'];
        $values = [];

        foreach ($fields as $field) {
            $value = $_POST[$field] ?? null;

            if (!is_string($value) || trim($value) === '') {
                http_response_code(400);
                exit('กรุณากรอกข้อมูลให้ครบถ้วน');
            }

            $values[$field] = trim($value);
        }

        $this->student->create(
            $values['id'],
            $values['stdname'],
            $values['major'],
            $values['tel']
        );

        header('Location: Index.php?page=student');
        exit;
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $id = $_POST['id'] ?? null;
        if (!is_string($id) || trim($id) === '') {
            http_response_code(400);
            exit('ไม่พบรหัสนักเรียนที่ต้องการลบ');
        }

        $this->student->delete($id);
        header('Location: Index.php?page=student');
        exit;
    }
}