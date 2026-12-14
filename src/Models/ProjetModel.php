<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class ProjetModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getProjetsFiltres(
        ?string $specialite = null,
        ?string $contrat = null,
        ?string $niveau = null
    ): array {

        $sql = "SELECT *
                FROM projets
                INNER JOIN students
                ON projets.student_id = students.id";

        $conditions = [];
        $parametres = [];

        if ($specialite !== null) {
            $conditions[] = "students.specialite = :specialite";
            $parametres['specialite'] = $specialite;
        }

        if($contrat !== null) {
            if ($contrat === 'stage') {
                $conditions[] = "students.contrat IN ('stage', 'les_deux')";
            } elseif ($contrat === 'alternance') {
                $conditions[] = "students.contrat IN ('alternance', 'les_deux')";
            }
        }

        if ($niveau !== null) {
            $conditions[] = "students.niveau = :niveau";
            $parametres['niveau'] = $niveau;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions); // permet de cumuler les filtres
        }

        $sql .= " ORDER BY RAND()";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametres);

        $lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $projets = [];

        foreach ($lignes as $ligne) {
            $projets[] = hydrate(Projet::class, $ligne);
        }

        return $projets;
    }
}
