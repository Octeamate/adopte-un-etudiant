<?php

declare(strict_types=1);

namespace App\Models;

class Student
{

    public const SPECIALITES = [
        'creation'  => 'Création & Design',
        'dev'       => 'Développement web',
        'marketing' => 'Marketing digital',
    ];
    public const CONTRATS = [
        'stage'      => 'Stage',
        'alternance' => 'Alternance',
        'stage et alternance' => 'Stage ou alternance',
    ];
    public const NIVEAUX = [
        'B1' => 'B1',
        'B2' => 'B2',
    ];

    public int $id = 0;
    public string $email = '';
    public string $password = '';
    public string $prenom = '';
    public string $nom = '';
    public ?string $photo = null;
    public ?string $specialite = null;
    public ?string $contrat = null;
    public ?string $portfolio = null;
    public ?string $cv = null;
    public ?string $niveau = null;
    public ?string $ville = null;
    public ?string $description = null;
    public ?string $competences = null;
    public ?string $outils = null;
    public bool $visible = true;

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of email
     */ 
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of email
     *
     * @return  self
     */ 
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of password
     */ 
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Set the value of password
     *
     * @return  self
     */ 
    public function setPassword($password)
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get the value of prenom
     */ 
    public function getPrenom()
    {
        return $this->prenom;
    }

    /**
     * Set the value of prenom
     *
     * @return  self
     */ 
    public function setPrenom($prenom)
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * Get the value of nom
     */ 
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     *
     * @return  self
     */ 
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get the value of photo
     */ 
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * Set the value of photo
     *
     * @return  self
     */ 
    public function setPhoto($photo)
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * Get the value of specialite
     */ 
    public function getSpecialite()
    {
        return $this->specialite;
    }

    /**
     * Set the value of specialite
     *
     * @return  self
     */ 
    public function setSpecialite($specialite)
    {
        $this->specialite = $specialite;

        return $this;
    }

    /**
     * Get the value of contrat
     */ 
    public function getContrat()
    {
        return $this->contrat;
    }

    /**
     * Set the value of contrat
     *
     * @return  self
     */ 
    public function setContrat($contrat)
    {
        $this->contrat = $contrat;

        return $this;
    }

    /**
     * Get the value of portfolio
     */ 
    public function getPortfolio()
    {
        return $this->portfolio;
    }

    /**
     * Set the value of portfolio
     *
     * @return  self
     */ 
    public function setPortfolio($portfolio)
    {
        $this->portfolio = $portfolio;

        return $this;
    }

    /**
     * Get the value of niveau
     */ 
    public function getNiveau()
    {
        return $this->niveau;
    }

    /**
     * Set the value of niveau
     *
     * @return  self
     */ 
    public function setNiveau($niveau)
    {
        $this->niveau = $niveau;

        return $this;
    }

    /**
     * Get the value of ville
     */ 
    public function getVille()
    {
        return $this->ville;
    }

    /**
     * Set the value of ville
     *
     * @return  self
     */ 
    public function setVille($ville)
    {
        $this->ville = $ville;

        return $this;
    }

    /**
     * Get the value of description
     */ 
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set the value of description
     *
     * @return  self
     */ 
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get the value of competences
     */ 
    public function getCompetences()
    {
        return $this->competences;
    }

    /**
     * Set the value of competences
     *
     * @return  self
     */ 
    public function setCompetences($competences)
    {
        $this->competences = $competences;

        return $this;
    }

    /**
     * Get the value of outils
     */ 
    public function getOutils()
    {
        return $this->outils;
    }

    /**
     * Set the value of outils
     *
     * @return  self
     */ 
    public function setOutils($outils)
    {
        $this->outils = $outils;

        return $this;
    }

    /**
     * Get the value of visible
     */ 
    public function getVisible()
    {
        return $this->visible;
    }

    /**
     * Set the value of visible
     *
     * @return  self
     */ 
    public function setVisible($visible)
    {
        $this->visible = (bool) $visible;

        return $this;
    }

    /**
     * Get the value of cv
     */ 
    public function getCv()
    {
        return $this->cv;
    }

    /**
     * Set the value of cv
     *
     * @return  self
     */ 
    public function setCv($cv)
    {
        $this->cv = $cv;

        return $this;
    }

    public function getNomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getSpecialiteLabel(): string
    {
        return self::SPECIALITES[$this->specialite] ?? '';
    }

    public function getContratLabel(): string
    {
        return self::CONTRATS[$this->contrat] ?? '';
    }

    public function getSpecialites(): array
    {
        return self::SPECIALITES;
    }

    public function getContrats(): array
    {
        return self::CONTRATS;
    }

    public function getNiveaux(): array
    {
        return self::NIVEAUX;
    }
}