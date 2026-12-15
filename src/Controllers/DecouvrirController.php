<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Student;
use App\Models\StudentModel;
use function App\Helpers\adopter;
use function App\Helpers\adoptes;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\retirer_adopte;

class DecouvrirController
{
    private StudentModel $model;

    public function __construct()
    {
        $this->model = new StudentModel();
    }

    private function specialite(): ?string
    {
        $s = (string) ($_GET['specialite'] ?? '');
        return isset(Student::SPECIALITES[$s]) ? $s : null;
    }

    private function urlDecouvrir(?string $specialite): string
    {
        return '?url=decouvrir' . ($specialite ? '&specialite=' . $specialite : '');
    }

    public function show(): void
    {
        $specialite = $this->specialite();

        $exclus  = array_merge($_SESSION['passes'] ?? [], adoptes());
        $student = $this->model->findNextVisible($exclus, $specialite);

        render('swipe/index', [
            'titre'      => 'Découvrir',
            'student'    => $student,
            'onglets'    => Student::SPECIALITES,
            'specialite' => $specialite,
            'nbAdoptes'  => count($this->model->findVisibleByIds(adoptes())),
        ]);
    }

    public function choisir(): void
    {
        $id    = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
        $choix = (string) ($_POST['choix'] ?? '');

        $student = $id ? $this->model->findById($id) : null;

        if ($student !== null && $student->getVisible()) {
            if ($choix === 'adopter') {
                adopter($student->getId());
            } elseif ($choix === 'passer') {
                $_SESSION['passes'][] = $student->getId();
            }
        }

        redirect($this->urlDecouvrir($this->specialite()));
    }

    public function recommencer(): void
    {
        $_SESSION['passes'] = [];
        redirect($this->urlDecouvrir($this->specialite()));
    }

    public function adopterDepuisFiche(): void
    {
        $id      = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
        $student = $id ? $this->model->findById($id) : null;

        if ($student === null || !$student->getVisible()) {
            redirect('?url=decouvrir');
        }

        adopter($student->getId());
        redirect('?url=etudiant&id=' . $student->getId());
    }

    public function selection(): void
    {
        render('swipe/selection', [
            'titre'    => 'Ma sélection',
            'students' => $this->model->findVisibleByIds(adoptes()),
        ]);
    }

    public function retirer(): void
    {
        $id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);

        if ($id) {
            retirer_adopte($id);
        }

        redirect('?url=selection');
    }
}