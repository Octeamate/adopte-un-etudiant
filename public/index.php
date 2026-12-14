<?php

declare(strict_types=1);

use function App\Helpers\render;
use App\Controllers\AuthController;
use App\Controllers\RegisterController;
use App\Controllers\ProjetController;

require __DIR__ . '/../vendor/autoload.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$route = $_SERVER['REQUEST_METHOD'] . ' ' . ($_GET['page'] ?? 'accueil');

$AuthController = new AuthController();
$RegisterController = new RegisterController();
$ProjetController = new ProjetController();
match ($route) {
    'GET accueil' => render('home/accueil', ['titre' => 'Accueil']),
    'GET galerie' => $ProjetController->galerie(),
    'GET login'   => $AuthController->showLogin(),
    'POST login'  => $AuthController->login(),
    'POST logout' => $AuthController->logout(),
    'GET register'  => $RegisterController->show(),
    'POST register' => $RegisterController->store(),

    default       => render('errors/404', ['titre' => 'Page introuvable'], 404),
};
