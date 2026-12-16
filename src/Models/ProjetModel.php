<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class ProjetModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByStudent(int $studentId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM projets WHERE student_id = ? ORDER BY id DESC');
        $stmt->execute([$studentId]);

        $projets = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $projets[] = hydrate(Projet::class, $ligne);
        }

        return $projets;
    }

    public function findOne(int $id, int $studentId): ?Projet
    {
        $stmt = $this->db->prepare('SELECT * FROM projets WHERE id = ? AND student_id = ?');
        $stmt->execute([$id, $studentId]);
        $ligne = $stmt->fetch();

        return $ligne ? hydrate(Projet::class, $ligne) : null;
    }

    public function create(Projet $projet): void
    {
        $stmt = $this->db->prepare('INSERT INTO projets (student_id, titre, image) VALUES (?, ?, ?)');
        $stmt->execute([
            $projet->getStudentId(),
            $projet->getTitre(),
            $projet->getImage(),
        ]);
    }

    public function delete(Projet $projet): void
    {
        $stmt = $this->db->prepare('DELETE FROM projets WHERE id = ?');
        $stmt->execute([$projet->getId()]);
    }

    public function getProjetsFiltres(?string $specialite = null, ?string $contrat = null, ?string $niveau = null): array
    {
        $sql = "SELECT projets.*, students.prenom, students.nom, students.specialite
                FROM projets
                INNER JOIN students ON projets.student_id = students.id";

        $conditions = ['students.visible = 1'];
        $parametres = [];

        if ($specialite !== null) {
            $conditions[] = 'students.specialite = :specialite';
            $parametres['specialite'] = $specialite;
        }

        if ($contrat !== null) {
            $conditions[] = "students.contrat IN (:contrat, 'stage et alternance')";
            $parametres['contrat'] = $contrat;
        }

        if ($niveau !== null) {
            $conditions[] = 'students.niveau = :niveau';
            $parametres['niveau'] = $niveau;
        }

        if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY RAND()';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametres);

        $projets = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $projets[] = hydrate(Projet::class, $ligne);
        }

        return $projets;
    }
}