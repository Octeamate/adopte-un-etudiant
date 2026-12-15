<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\DecouvrirController;
use App\Controllers\FicheController;
use App\Controllers\ProjetController;
use App\Controllers\RegisterController;
use App\Controllers\HomeController;
use App\Controllers\WizardController;
use function App\Helpers\render;

require __DIR__ . '/../vendor/autoload.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$url = $_SERVER['REQUEST_METHOD'] . ' ' . ($_GET['url'] ?? 'accueil');

$AuthController      = new AuthController();
$RegisterController  = new RegisterController();
$AccountController   = new AccountController();
$FicheController     = new FicheController();
$DecouvrirController = new DecouvrirController();
$ProjetController    = new ProjetController();
$HomeController      = new HomeController();
$WizardController    = new WizardController();

match ($url) {
    'GET accueil'   => $HomeController->accueil(),
    'GET galerie'   => $ProjetController->galerie(),

    'GET wizard'  => $WizardController->besoin(),
    'POST wizard' => $WizardController->besoin(),
    'POST wizard-disponibilite' => $WizardController->disponibilite(),
    'POST wizard-retour' => $WizardController->retour(),
    'POST wizard-retour-disponibilite' => $WizardController->retourDisponibilite(),

    'GET login'     => $AuthController->showLogin(),
    'POST login'    => $AuthController->login(),
    'POST logout'   => $AuthController->logout(),
    'GET register'  => $RegisterController->show(),
    'POST register' => $RegisterController->store(),
    'GET compte'            => $AccountController->compte(),
    'POST visibilite'       => $AccountController->toggleVisible(),
    'GET fiche'             => $AccountController->ficheForm(),
    'POST fiche'            => $AccountController->ficheSave(),
    'GET projets'           => $AccountController->projets(),
    'POST projets'          => $AccountController->projetAjouter(),
    'POST projet-supprimer' => $AccountController->projetSupprimer(),
    'GET etudiant'     => $FicheController->show(),
    'GET decouvrir'    => $DecouvrirController->show(),
    'POST decouvrir'   => $DecouvrirController->choisir(),
    'POST recommencer' => $DecouvrirController->recommencer(),
    'POST adopter'     => $DecouvrirController->adopterDepuisFiche(),
    'GET selection'    => $DecouvrirController->selection(),
    'POST retirer'     => $DecouvrirController->retirer(),

    default => render('errors/404', ['titre' => 'Page introuvable'], 404),
};
