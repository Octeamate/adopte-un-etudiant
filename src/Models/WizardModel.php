<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class WizardModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getNombreProfils(Wizard $wizard): int
    {

        $sql = "SELECT COUNT(*)
                FROM students
                WHERE visible = 1";

        $parametres = [];

        if($wizard->getBesoin() !== 'complet') {
            $sql .= " AND specialite = :specialite";
            $parametres['specialite'] = $wizard->getBesoin();
        }

        if ($wizard->getContrat() === 'stage') {
            $sql .= " AND contrat IN ('stage', 'stage et alternance')";
        } elseif ($wizard->getContrat() === 'alternance') {
            $sql .= " AND contrat IN ('alternance', 'stage et alternance')";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametres);

        return (int) $stmt->fetchColumn();
    }
}