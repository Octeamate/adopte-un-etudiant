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
            INSERT INTO students (email, password, prenom, nom, photo, specialite, contrat, portfolio, cv)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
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
            $student->getCv()
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?Student
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        $ligne = $stmt->fetch();

        return $ligne ? hydrate(Student::class, $ligne) : null;
    }

    public function update(Student $student): void
    {
        $stmt = $this->db->prepare('
            UPDATE students
            SET prenom = ?, nom = ?, photo = ?, specialite = ?, contrat = ?, portfolio = ?, cv = ?,
                niveau = ?, ville = ?, description = ?, competences = ?, outils = ?
            WHERE id = ?
        ');

        $stmt->execute([
            $student->getPrenom(),
            $student->getNom(),
            $student->getPhoto(),
            $student->getSpecialite(),
            $student->getContrat(),
            $student->getPortfolio(),
            $student->getCv(),
            $student->getNiveau(),
            $student->getVille(),
            $student->getDescription(),
            $student->getCompetences(),
            $student->getOutils(),
            $student->getId(),
        ]);
    }

    public function setVisible(int $id, bool $visible): void
    {
        $stmt = $this->db->prepare('UPDATE students SET visible = ? WHERE id = ?');
        $stmt->execute([(int) $visible, $id]);
    }
}
