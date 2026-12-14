<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\ProjetModel;
use function App\Helpers\render;
use function App\Helpers\filters;

class ProjetController
{
    private ProjetModel $projetModel;

    public function __construct()
    {
        $db = Database::getInstance();
        $this->projetModel = new ProjetModel($db);
    }

    public function galerie(): void
    {
        $specialite = $_GET['specialite'] ?? null;
        $contrat = $_GET['contrat'] ?? null;
        $niveau = $_GET['niveau'] ?? null;

        $specialitesAutorisees = ['creation', 'dev', 'marketing'];
        $contratsAutorises = ['stage', 'alternance'];
        $niveauxAutorises = ['B1', 'B2', 'B3'];

        if (!in_array($specialite, $specialitesAutorisees, true)) {
            $specialite = null;
        }

        if (!in_array($contrat, $contratsAutorises, true)) {
            $contrat = null;
        }

        if (!in_array($niveau, $niveauxAutorises, true)) {
            $niveau = null;
        }

        $projets = $this->projetModel->getProjetsFiltres($specialite, $contrat, $niveau);


        $optionsFilters = [
            'specialite' => [
                'tout' => null,
                'creation' => 'creation',
                'dev' => 'dev',
                'marketing' => 'marketing'

            ],
            'contrat' => [
                'tout' => null,
                'stage' => 'stage',
                'alternance' => 'alternance'
            ],
            'niveau' => [
                'tout' => null,
                'B1' => 'B1',
                'B2' => 'B2',
                'B3' => 'B3'
            ]
        ];

        $filtresActifs = [
            'specialite' => $specialite,
            'contrat' => $contrat,
            'niveau' => $niveau
        ];

        $filtres = [];

        foreach ($optionsFilters as $categorie => $options) {
            foreach ($options as $nom => $valeur) {
                $nouveauxFiltres = $filtresActifs;
                $nouveauxFiltres[$categorie] = $valeur;

                $filtres[$categorie][$nom] = filters($nouveauxFiltres);
            }
        }
        render('projet/galerie', [
            'projets' => $projets,
            'filtres' => $filtres,
            'filtresActifs' => $filtresActifs
        ]);
    }
}
