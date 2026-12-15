<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProjetModel;
use App\Models\Student;
use App\Models\StudentModel;
use function App\Helpers\render;

class HomeController
{
    private StudentModel $studentModel;
    private ProjetModel $projetModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->projetModel  = new ProjetModel();
    }

    public function accueil(): void
    {
        $projets = [];
        foreach (Student::SPECIALITES as $cle => $label) {
            $liste = $this->projetModel->getProjetsFiltres($cle);
            $projets[$cle] = $liste[0] ?? null;
        }

        render('home/accueil', [
            'titre'       => 'Accueil',
            'student'     => $this->studentModel->findRandomWithPhoto(),
            'specialites' => Student::SPECIALITES,
            'projets'     => $projets,
        ]);
    }
}