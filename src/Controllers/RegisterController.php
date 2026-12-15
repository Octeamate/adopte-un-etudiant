<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Student;
use App\Models\StudentModel;

use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\upload_image;
use function App\Helpers\delete_upload;
use function App\Helpers\upload_pdf;

class RegisterController
{
    public function show(): void
    {
        if (student_id()) {
            redirect('?url=accueil');
        }

        render('auth/register', [
            'titre'   => 'Crée ton profil',
            'student' => new Student(),
            'erreurs' => [],
        ]);
    }

    public function store(): void
    {
        $model = new StudentModel();

        $student = new Student();
        $student->setPrenom(trim((string) ($_POST['prenom'] ?? '')));
        $student->setNom(trim((string) ($_POST['nom'] ?? '')));
        $student->setEmail(trim((string) ($_POST['email'] ?? '')));
        $student->setPortfolio(trim((string) ($_POST['portfolio'] ?? '')) ?: null);
        $student->setSpecialite((string) ($_POST['specialite'] ?? ''));
        $student->setContrat((string) ($_POST['contrat'] ?? ''));

        $password = (string) ($_POST['password'] ?? '');

        $erreurs = [];

        if ($student->getPrenom() === '' || $student->getNom() === '') {
            $erreurs[] = 'Le prénom et le nom sont obligatoires.';
        }
        if (!filter_var($student->getEmail(), FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Adresse mail invalide.';
        } elseif ($model->findByEmail($student->getEmail())) {
            $erreurs[] = 'Un compte existe déjà avec cette adresse mail.';
        }
        if (mb_strlen($password) < 8) {
            $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
        }
        if ($student->getPortfolio() !== null && !preg_match('#^https?://#i', $student->getPortfolio())) {
            $erreurs[] = 'Le lien du portfolio doit commencer par http:// ou https://';
        }
        if (!isset(Student::SPECIALITES[$student->getSpecialite()])) {
            $erreurs[] = 'Choisis ta spécialité.';
        }
        if (!isset(Student::CONTRATS[$student->getContrat()])) {
            $erreurs[] = 'Choisis stage ou alternance.';
        }

        if ($erreurs === []) {
            $photo = upload_image('photo');
            $cv    = upload_pdf('cv');

            if ($photo === false) {
                $erreurs[] = 'Photo : JPG, PNG ou WebP, 2 Mo maximum.';
            }
            if ($cv === false) {
                $erreurs[] = 'CV : fichier PDF, 5 Mo maximum.';
            }

            if ($erreurs === []) {
                $student->setPhoto($photo);
                $student->setCv($cv);
            } else {
                delete_upload(is_string($photo) ? $photo : null);
                delete_upload(is_string($cv) ? $cv : null);
            }
        }

        if ($erreurs !== []) {
            render('auth/register', [
                'titre'   => 'Crée ton profil',
                'student' => $student,
                'erreurs' => $erreurs,
            ], 422);
            return;
        }

        $student->setPassword(password_hash($password, PASSWORD_DEFAULT));

        $id = $model->create($student);
        login_student($id);
        redirect('?url=accueil');
}
}