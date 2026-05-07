<?php
namespace App\Classes;

class CertificateGenerator {
    private string $studentName;
    private string $courseName;
    private string $date;
    private string $university = "Universidad Autónoma de Bucaramanga";

    public function __construct(string $student, string $course) {
        $this->setStudentName($student);
        $this->setCourseName($course);
        $this->date = date('d/m/Y');
    }

    // Setters con validación
    public function setStudentName(string $name) {
        $this->studentName = strtoupper($name);
    }

    public function setCourseName(string $name) {
        $this->courseName = $name;
    }

    // Getters para la vista
    public function getStudentName(): string { return $this->studentName; }
    public function getCourseName(): string { return $this->courseName; }
    public function getDate(): string { return $this->date; }
    public function getUniversity(): string { return $this->university; }
}