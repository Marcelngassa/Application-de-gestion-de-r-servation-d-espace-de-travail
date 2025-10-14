<?php

namespace App\Entity;

use App\Repository\AbonnementRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;


/**
 * @ORM\Entity(repositoryClass=AbonnementRepository::class)
 */
class Abonnement
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $date_abonnement;

    //relation entre l'entite abonnement et formule
    /**
     * les abonnements ont une formule
     * @ORM\ManyToOne(targetEntity="App\Entity\Formule", inversedBy="Abonnement")
     * @ORM\JoinColumn(nullable=false)
     */
    private $formule;

    //relation entre l'entite abonnement et espace
    /**
     * les abonnements ont une formule
     * @ORM\ManyToOne(targetEntity="App\Entity\Espace", inversedBy="Abonnement")
     * @ORM\JoinColumn(nullable=false)
     */
    private $espace;

    //relation entre l'entite abonnement et activite 
    /**
     * un abonnement concerne plusieurs activites 
     * @ORM\OneToMany(targetEntity="App\Entity\Activite", mappedBy="Abonnement", cascade={"persist", "remove"})
     * @ORM\JoinColumn(nullable=false)
     */
    private $activite;
     
    public function __toString(){
        return $this->id_activite;
    }
    
    public function __construct()
    {
        $this->activite = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateAbonnement(): ?int
    {
        return $this->date_abonnement;
    }

    public function setDateAbonnement(?int $date_abonnement): self
    {
        $this->date_abonnement = $date_abonnement;

        return $this;
    }

    public function getFormule(): ?Formule
    {
        return $this->formule;
    }

    public function setFormule(?Formule $formule): self
    {
        $this->formule = $formule;

        return $this;
    }

    public function getEspace(): ?Espace
    {
        return $this->espace;
    }

    public function setEspace(?Espace $espace): self
    {
        $this->espace = $espace;

        return $this;
    }

    /**
     * @return Collection|Activite[]
     */
    public function getActivite(): Collection
    {
        return $this->activite;
    }

    public function addActivite(Activite $activite): self
    {
        if (!$this->activite->contains($activite)) {
            $this->activite[] = $activite;
            $activite->setAbonnement($this);
        }

        return $this;
    }

    public function removeActivite(Activite $activite): self
    {
        if ($this->activite->removeElement($activite)) {
            // set the owning side to null (unless already changed)
            if ($activite->getAbonnement() === $this) {
                $activite->setAbonnement(null);
            }
        }

        return $this;
    }
}
