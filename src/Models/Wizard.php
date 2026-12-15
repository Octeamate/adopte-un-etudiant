<?php

declare(strict_types=1);

namespace App\Models;

class Wizard
{
    private ?string $besoin = null;
    private ?string $demarrage = null;
    private ?string $contrat = null;


    public function getBesoin(): ?string
    {
        return $this->besoin;
    }


    public function setBesoin(?string $besoin): self
    {
        $this->besoin = $besoin;

        return $this;
    }

    public function getDemarrage(): ?string
    {
        return $this->demarrage;
    }

    public function setDemarrage(?string $demarrage): self
    {
        $this->demarrage = $demarrage;

        return $this;
    }

    public function getContrat(): ?string
    {
        return $this->contrat;
    }

    public function setContrat(?string $contrat): self
    {
        $this->contrat = $contrat;

        return $this;
    }
}
