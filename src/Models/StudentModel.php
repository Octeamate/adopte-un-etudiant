<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

use function App\Helpers\hydrate;

class StudentModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email): ?Student
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE email = ?');
        $stmt->execute([$email]);
        $ligne = $stmt->fetch();

        return $ligne ? hydrate(Student::class, $ligne) : null;
    }

    public function create(Student $student): int
    {
        $stmt = $this->db->prepare('
            INSERT INTO students (email, password, prenom, nom, photo, specialite, contrat, portfolio)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');

        $stmt->execute([
            $student->getEmail(),
            $student->getPassword(),
            $student->getPrenom(),
            $student->getNom(),
            $student->getPhoto(),
            $student->getSpecialite(),
            $student->getContrat(),
            $student->getPortfolio(),
        ]);

        return (int) $this->db->lastInsertId();
    }
}