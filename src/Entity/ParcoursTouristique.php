<?php
// src/Entity/ParcoursTouristique.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: ParcoursTouristiqueRepository::class)]
class ParcoursTouristique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nom = null;

    #[ORM\Column(type: "text")]
    private ?string $resume = null;

    #[ORM\Column(length: 255)]
    private ?string $image = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $duree = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $difficulte = null;


    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;
    
#[ORM\OneToMany(mappedBy: 'parcours', targetEntity: PointInteret::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
private Collection $points;

    public function __construct()
    {
        $this->points = new ArrayCollection();
    }

    /**
     * @return Collection|PointInteret[]
     */
    public function getPoints(): Collection
    {
        return $this->points;
    }

    public function addPoint(PointInteret $point): self
    {
        if (!$this->points->contains($point)) {
            $this->points[] = $point;
            $point->setParcours($this);
        }

        return $this;
    }

    public function removePoint(PointInteret $point): self
    {
        if ($this->points->removeElement($point)) {
            // set the owning side to null (unless already changed)
            if ($point->getParcours() === $this) {
                $point->setParcours(null);
            }
        }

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

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function setResume(string $resume): self
    {
        $this->resume = $resume;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): self
    {
        $this->image = $image;
        return $this;
    }

    public function getDuree(): ?string
    {
        return $this->duree;
    }

    public function setDuree(?string $duree): self
    {
        $this->duree = $duree;
        return $this;
    }

    public function getDifficulte(): ?string
    {
        return $this->difficulte;
    }

    public function setDifficulte(?string $difficulte): self
    {
        $this->difficulte = $difficulte;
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
}
