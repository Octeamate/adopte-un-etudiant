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

        // ---------- Découvrir ----------

    // Un profil visible au hasard, en excluant ceux déjà vus (et éventuellement filtré par spécialité)
    public function findNextVisible(array $exclus, ?string $specialite): ?Student
    {
        $sql    = 'SELECT * FROM students WHERE visible = 1';
        $params = [];

        if ($specialite !== null) {
            $sql     .= ' AND specialite = ?';
            $params[] = $specialite;
        }

        if ($exclus !== []) {
            // autant de ? que d'id exclus : NOT IN (?, ?, ?)
            $sql   .= ' AND id NOT IN (' . implode(',', array_fill(0, count($exclus), '?')) . ')';
            $params = array_merge($params, array_values($exclus));
        }

        $stmt = $this->db->prepare($sql . ' ORDER BY RAND() LIMIT 1');
        $stmt->execute($params);
        $ligne = $stmt->fetch();

        return $ligne ? hydrate(Student::class, $ligne) : null;
    }

    public function findRandomWithPhoto(): ?Student
    {
        $stmt  = $this->db->query('SELECT * FROM students WHERE visible = 1 AND photo IS NOT NULL ORDER BY RAND() LIMIT 1');
        $ligne = $stmt->fetch();

        return $ligne ? hydrate(Student::class, $ligne) : null;
    }

    public function findVisibleByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT * FROM students WHERE visible = 1 AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')'
        );
        $stmt->execute(array_values($ids));

        $students = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $students[] = hydrate(Student::class, $ligne);
        }

        return $students;
    }
}
