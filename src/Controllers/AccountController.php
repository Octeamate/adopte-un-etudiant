<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Student;
use App\Models\Projet;
use App\Models\ProjetModel;
use App\Models\StudentModel;
use function App\Helpers\delete_upload;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\upload_image;
use function App\Helpers\upload_pdf;

class AccountController
{
    private StudentModel $model;

    public function __construct()
    {
        $this->model = new StudentModel();
    }

    private function moi(): Student
    {
        $student = $this->model->findById(require_login());

        if ($student === null) {
            logout_student();
            redirect('?url=login');
        }

        return $student;
    }

    public function compte(): void
    {
        render('compte/index', [
            'titre'   => 'Mon compte',
            'student' => $this->moi(),
        ]);
    }

    public function toggleVisible(): void
    {
        $student = $this->moi();
        $this->model->setVisible($student->getId(), !$student->getVisible());

        redirect('?url=compte');
    }

    public function ficheForm(): void
    {
        render('compte/fiche', [
            'titre'   => 'Ma fiche',
            'student' => $this->moi(),
            'erreurs' => [],
            'ok'      => isset($_GET['ok']),
        ]);
    }

    public function ficheSave(): void
    {
        $student       = $this->moi();
        $anciennePhoto = $student->getPhoto();
        $ancienCv      = $student->getCv();

        $texte = fn(string $champ) => trim((string) ($_POST[$champ] ?? ''));

        $student->setPrenom($texte('prenom'));
        $student->setNom($texte('nom'));
        $student->setSpecialite($texte('specialite'));
        $student->setContrat($texte('contrat'));
        $student->setNiveau($texte('niveau') ?: null);
        $student->setVille($texte('ville') ?: null);
        $student->setDescription($texte('description') ?: null);
        $student->setCompetences($texte('competences') ?: null);
        $student->setOutils($texte('outils') ?: null);
        $student->setPortfolio($texte('portfolio') ?: null);

        $erreurs = [];

        if ($student->getPrenom() === '' || $student->getNom() === '') {
            $erreurs[] = 'Le prénom et le nom sont obligatoires.';
        }
        if (!isset(Student::SPECIALITES[$student->getSpecialite()])) {
            $erreurs[] = 'Spécialité invalide.';
        }
        if (!isset(Student::CONTRATS[$student->getContrat()])) {
            $erreurs[] = 'Type de contrat invalide.';
        }
        if ($student->getNiveau() !== null && !isset(Student::NIVEAUX[$student->getNiveau()])) {
            $erreurs[] = 'Niveau invalide.';
        }
        if ($student->getDescription() !== null && mb_strlen($student->getDescription()) > 255) {
            $erreurs[] = 'La description fait 255 caractères maximum.';
        }
        if ($student->getPortfolio() !== null && !preg_match('#^https?://#i', $student->getPortfolio())) {
            $erreurs[] = 'Le lien du portfolio doit commencer par http:// ou https://';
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

            if ($erreurs !== []) {
                delete_upload(is_string($photo) ? $photo : null);
                delete_upload(is_string($cv) ? $cv : null);
            } else {
                if ($photo !== null) {
                    $student->setPhoto($photo);
                    delete_upload($anciennePhoto);
                }
                if ($cv !== null) {
                    $student->setCv($cv);
                    delete_upload($ancienCv);
                }
            }
        }

        if ($erreurs !== []) {
            render('compte/fiche', [
                'titre'   => 'Ma fiche',
                'student' => $student,
                'erreurs' => $erreurs,
                'ok'      => false,
            ], 422);
            return;
        }

        $this->model->update($student);
        redirect('?url=fiche&ok=1');
    }

    public function projets(): void
    {
        $student = $this->moi();

        render('compte/projets', [
            'titre'   => 'Mes projets',
            'projets' => (new ProjetModel())->findByStudent($student->getId()),
            'projet'  => new Projet(),
            'erreurs' => [],
        ]);
    }

    public function projetAjouter(): void
    {
        $student = $this->moi();
        $model   = new ProjetModel();

        $projet = new Projet();
        $projet->setStudentId($student->getId());
        $projet->setTitre(trim((string) ($_POST['titre'] ?? '')));

        $erreurs = [];

        if ($projet->getTitre() === '' || mb_strlen($projet->getTitre()) > 150) {
            $erreurs[] = 'Le titre est obligatoire (150 caractères maximum).';
        }

        if ($erreurs === []) {
            $image = upload_image('image');
            if (!is_string($image)) {
                $erreurs[] = 'Image obligatoire : JPG, PNG ou WebP, 2 Mo maximum.';
            } else {
                $projet->setImage($image);
            }
        }

        if ($erreurs !== []) {
            render('compte/projets', [
                'titre'   => 'Mes projets',
                'projets' => $model->findByStudent($student->getId()),
                'projet'  => $projet,
                'erreurs' => $erreurs,
            ], 422);
            return;
        }

        $model->create($projet);
        redirect('?url=projets');
    }

    public function projetSupprimer(): void
    {
        $student = $this->moi();
        $model   = new ProjetModel();
        $id      = filter_input(INPUT_POST, 'projet_id', FILTER_VALIDATE_INT);

        $projet = $id ? $model->findOne($id, $student->getId()) : null;

        if ($projet !== null) {
            $model->delete($projet);
            delete_upload($projet->getImage());
        }

        redirect('?url=projets');
    }
}
