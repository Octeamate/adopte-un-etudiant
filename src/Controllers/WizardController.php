<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\Wizard;
use App\Models\WizardModel;
use function App\Helpers\render;

class WizardController
{
    private WizardModel $wizardModel;

    public function __construct()
    {
        $db = Database::getInstance();
        $this->wizardModel = new WizardModel($db);
    }

    public function besoin(): void
    {
        $besoinsAutorises = ['creation','dev', 'marketing', 'complet'];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $besoin = $_POST['besoin'] ?? null;

            if(in_array($besoin, $besoinsAutorises, true)) {
                $_SESSION['wizard']['besoin'] = $besoin;
                render('wizard/disponibilite');
                return;
            }
        }
        render('wizard/besoin');
    }

    public function disponibilite(): void
    {
        if (!isset($_SESSION['wizard']['besoin'])) {
            render('wizard/besoin');
            return;
        }

        $demarragesAutorises = ['des_que_possible', 'dans_un_mois', 'rentree'];
        $contratsAutorises = ['stage', 'alternance'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $demarrage = $_POST['demarrage'] ?? null;
            $contrat = $_POST['contrat'] ?? null;

            if (
                in_array($demarrage, $demarragesAutorises, true)
                && in_array($contrat, $contratsAutorises, true)
            ) {
                $_SESSION['wizard']['demarrage'] = $demarrage;
                $_SESSION['wizard']['contrat'] = $contrat;

                render('wizard/resultats', [
                    'titre'   => 'Wizard',
                    'profils' => $this->getProfils()
                ]);
                return;
            }
        }

        render('wizard/disponibilite', [
            'demarrage' => $_SESSION['wizard']['demarrage'] ?? 'des_que_possible',
            'contrat' => $_SESSION['wizard']['contrat'] ?? 'stage'
        ]);
    }

    private function getProfils(): array
    {
        $wizard = new Wizard();
        $wizard->setBesoin($_SESSION['wizard']['besoin']);
        $wizard->setDemarrage($_SESSION['wizard']['demarrage']);
        $wizard->setContrat($_SESSION['wizard']['contrat']);

        return $this->wizardModel->getProfils($wizard);
    }

    public function retour(): void
    {
        render('wizard/besoin');
    }

    public function retourDisponibilite(): void
    {
        render('wizard/disponibilite', [
            'demarrage' => $_SESSION['wizard']['demarrage'] ?? 'des_que_possible',
            'contrat' => $_SESSION['wizard']['contrat'] ?? 'stage'
        ]);
    }
}