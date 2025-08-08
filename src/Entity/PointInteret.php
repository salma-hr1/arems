<?php
// src/Entity/PointInteret.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class PointInteret
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

#[ORM\ManyToOne(targetEntity: ParcoursTouristique::class, inversedBy: 'points')]
#[ORM\JoinColumn(nullable: false)]
private ?ParcoursTouristique $parcours = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $image = null;

    // getters et setters...
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParcours(): ?ParcoursTouristique
    {
        return $this->parcours;
    }

    public function setParcours(?ParcoursTouristique $parcours): self
    {
        $this->parcours = $parcours;
        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): self
    {
        $this->titre = $titre;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;
        return $this;
    }
}
