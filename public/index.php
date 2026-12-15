<?php

declare(strict_types=1);

use function App\Helpers\render;
use App\Controllers\AuthController;
use App\Controllers\RegisterController;
use App\Controllers\AccountController;
use App\Controllers\FicheController;

require __DIR__ . '/../vendor/autoload.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$url = $_SERVER['REQUEST_METHOD'] . ' ' . ($_GET['url'] ?? 'accueil');

$AuthController = new AuthController();
$RegisterController = new RegisterController();
$AccountController = new AccountController();
$FicheController = new FicheController();

match ($url) {
        'GET accueil' => render('home/accueil', ['titre' => 'Accueil']),
    'GET login'   => $AuthController->showLogin(),
    'POST login'  => $AuthController->login(),
    'POST logout' => $AuthController->logout(),
    'GET register'  => $RegisterController->show(),
    'POST register' => $RegisterController->store(),
    'GET compte'      => $AccountController->compte(),
    'POST visibilite' => $AccountController->toggleVisible(),
    'GET fiche'       => $AccountController->ficheForm(),
    'POST fiche'      => $AccountController->ficheSave(),
    'GET etudiant'    => $FicheController->show(),
    'GET projets'           => $AccountController->projets(),
    'POST projets'          => $AccountController->projetAjouter(),
    'POST projet-supprimer' => $AccountController->projetSupprimer(),

    default       => render('errors/404', ['titre' => 'Page introuvable'], 404),
};