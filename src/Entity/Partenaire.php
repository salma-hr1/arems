<?php
// src/Entity/Partenaire.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Partenaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $logo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $siteWeb = null;

public function getId(): ?int
{
    return $this->id;
}

public function getNom(): ?string
{
    return $this->nom;
}

public function setNom(string $nom): self
{
    $this->nom = $nom;
    return $this;
}

public function getLogo(): ?string
{
    return $this->logo;
}

public function setLogo(string $logo): self
{
    $this->logo = $logo;
    return $this;
}

public function getSiteWeb(): ?string
{
    return $this->siteWeb;
}

public function setSiteWeb(?string $siteWeb): self
{
    $this->siteWeb = $siteWeb;
    return $this;
}
}
