<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProjetModel;
use App\Models\StudentModel;
use function App\Helpers\est_adopte;
use function App\Helpers\render;

class FicheController
{
    public function show(): void
    {
        $id      = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $student = $id ? (new StudentModel())->findById($id) : null;

        $proprietaire = $student !== null && student_id() === $student->getId();

        if ($student === null || (!$student->getVisible() && !$proprietaire)) {
            render('errors/404', ['titre' => 'Profil introuvable'], 404);
            return;
        }

        render('etudiant/show', [
            'titre'        => $student->getNomComplet(),
            'student'      => $student,
            'proprietaire' => $proprietaire,
            'projets'      => (new ProjetModel())->findByStudent($student->getId()),
            'adopte'       => est_adopte($student->getId()),
        ]);
    }
}