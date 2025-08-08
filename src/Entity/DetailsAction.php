<?php
// src/Entity/DetailsAction.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\ActionEnvironnementale;

#[ORM\Entity(repositoryClass: "App\Repository\DetailsActionRepository")]
class DetailsAction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private ?int $id = null;
// Dans DetailsAction.php, remplacez par :
#[ORM\ManyToOne(targetEntity: ActionEnvironnementale::class)]
private $action;

    #[ORM\Column(type:"string", length:255)]
    private ?string $titre = null;

    #[ORM\Column(type:"text", nullable:true)]
    private ?string $contenu = null;

    #[ORM\Column(type:"string", length:1000, nullable:true)]
    private ?string $images = null; 

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAction(): ?ActionEnvironnementale
    {
        return $this->action;
    }

    public function setAction(?ActionEnvironnementale $action): self
    {
        $this->action = $action;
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

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(?string $contenu): self
    {
        $this->contenu = $contenu;
        return $this;
    }

    public function getImages(): ?string
    {
        return $this->images;
    }

    public function setImages(?string $images): self
    {
        $this->images = $images;
        return $this;
    }
}
