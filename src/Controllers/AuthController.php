<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StudentModel;
use function App\Helpers\redirect;
use function App\Helpers\render;

class AuthController
{
    public function showLogin(): void
    {
        if (student_id()) {
            redirect('?page=accueil');
        }

        render('auth/login', ['titre' => 'Connexion', 'erreur' => null, 'email' => '']);
    }

    public function login(): void
    {
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $student = (new StudentModel())->findByEmail($email);

            if (!$student || !password_verify($password, $student->getPassword())) {
            render('auth/login', [
                'titre'  => 'Connexion',
                'erreur' => 'Email ou mot de passe incorrect.',
                'email'  => $email,
            ], 401);
            return;
        }

        login_student((int) $student->getId());
        redirect('?page=accueil');
    }

    public function logout(): void
    {
        logout_student();
        redirect('?page=login');
    }
}