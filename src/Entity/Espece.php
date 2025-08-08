<?php

namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\CategorieEspece;
use App\Repository\EspeceRepository;
use Doctrine\ORM\Mapping\ManyToOne;
use Doctrine\ORM\Mapping\JoinColumn;


#[ORM\Entity(repositoryClass: EspeceRepository::class)]
class Espece
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $habitat = null;

    #[ORM\Column(length: 255)]
    private ?string $image = null;

#[ORM\ManyToOne(inversedBy: 'especes')]
#[ORM\JoinColumn(name: 'categorie_id', referencedColumnName: 'id', nullable: false)]
private ?CategorieEspece $categorie = null;


#[ORM\Column(type: 'string', length: 255, nullable: true)]
private ?string $son = null;
#[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;
 #[ORM\Column(length: 255, nullable: true)]
private ?string $famille = null;

#[ORM\Column(length: 255, nullable: true)]
private ?string $ordre = null;

#[ORM\Column(length: 255, nullable: true)]
private ?string $importanceEcologique = null;

#[ORM\Column(length: 255, nullable: true)]
private ?string $conservationStatus = null;
#[ORM\Column(length: 255)]
private ?string $nomScientifique = null;

public function getNomScientifique(): ?string
{
    return $this->nomScientifique;
}

public function setNomScientifique(string $nomScientifique): static
{
    $this->nomScientifique = $nomScientifique;
    return $this;
}

// getters & setters

public function getFamille(): ?string
{
    return $this->famille;
}

public function setFamille(?string $famille): static
{
    $this->famille = $famille;
    return $this;
}

public function getOrdre(): ?string
{
    return $this->ordre;
}

public function setOrdre(?string $ordre): static
{
    $this->ordre = $ordre;
    return $this;
}

public function getImportanceEcologique(): ?string
{
    return $this->importanceEcologique;
}

public function setImportanceEcologique(?string $importanceEcologique): static
{
    $this->importanceEcologique = $importanceEcologique;
    return $this;
}

public function getConservationStatus(): ?string
{
    return $this->conservationStatus;
}

public function setConservationStatus(?string $conservationStatus): static
{
    $this->conservationStatus = $conservationStatus;
    return $this;
}



    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

public function getCategorie(): ?CategorieEspece
{
    return $this->categorie;
}

public function setCategorie(?CategorieEspece $categorie): static
{
    $this->categorie = $categorie;
    return $this;
}

public function getSon(): ?string
{
    return $this->son;
}

public function setSon(?string $son): static
{
    $this->son = $son;
    return $this;
}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getHabitat(): ?string
    {
        return $this->habitat;
    }

    public function setHabitat(string $habitat): static
    {
        $this->habitat = $habitat;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }
}
