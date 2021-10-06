<?php

namespace App\Entity;

use App\Repository\FormuleRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;


/**
 * @ORM\Entity(repositoryClass=FormuleRepository::class)
 */
class Formule
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nom_formule;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $temps_formule;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $prix_formule;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $description_formule;

    //relation entre Formule et Abonnement
    /**
     * une formule possede plusieurs abonnements 
     * @ORM\OneToMany(targetEntity="App\Entity\Abonnement", mappedBy="Formule", cascade={"persist", "remove"})
     * @ORM\JoinColumn(nullable=false)
     */
    private $abonnement;
     
    public function __toString(){
        return $this->id_abonnement;
    }
    
    public function __construct()
    {
        $this->abonnement = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomFormule(): ?string
    {
        return $this->nom_formule;
    }

    public function setNomFormule(?string $nom_formule): self
    {
        $this->nom_formule = $nom_formule;

        return $this;
    }

    public function getTempsFormule(): ?int
    {
        return $this->temps_formule;
    }

    public function setTempsFormule(?int $temps_formule): self
    {
        $this->temps_formule = $temps_formule;

        return $this;
    }

    public function getPrixFormule(): ?int
    {
        return $this->prix_formule;
    }

    public function setPrixFormule(?int $prix_formule): self
    {
        $this->prix_formule = $prix_formule;

        return $this;
    }

    public function getDescriptionFormule(): ?string
    {
        return $this->description_formule;
    }

    public function setDescriptionFormule(?string $description_formule): self
    {
        $this->description_formule = $description_formule;

        return $this;
    }

    /**
     * @return Collection|Abonnement[]
     */
    public function getAbonnement(): Collection
    {
        return $this->abonnement;
    }

    public function addAbonnement(Abonnement $abonnement): self
    {
        if (!$this->abonnement->contains($abonnement)) {
            $this->abonnement[] = $abonnement;
            $abonnement->setFormule($this);
        }

        return $this;
    }

    public function removeAbonnement(Abonnement $abonnement): self
    {
        if ($this->abonnement->removeElement($abonnement)) {
            // set the owning side to null (unless already changed)
            if ($abonnement->getFormule() === $this) {
                $abonnement->setFormule(null);
            }
        }

        return $this;
    }
}
