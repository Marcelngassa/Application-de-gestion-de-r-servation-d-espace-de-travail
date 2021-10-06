<?php

namespace App\Entity;

use App\Repository\EspaceRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @ORM\Entity(repositoryClass=EspaceRepository::class)
 */
class Espace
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
    private $etiquette_espace;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */

    private $type_espace;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $dimension_espace;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $image_espace;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $statut_espace;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $description_espace;
       
    //relation entre espace et agence
    /**
     * Les espaces sont liées à une agence
     * @ORM\ManyToOne(targetEntity="App\Entity\Agence")
     * @ORM\JoinColumn(nullable=false)
     */
    private $agence;
      
    //relation entre espace et reservation 
    /**
     * une reservation est faite par un visiteur 
     * @ORM\OneToMany(targetEntity="App\Entity\Reservation", mappedBy="Espace")
     * @ORM\JoinColumn(nullable=false)
     */
    private $reservation;
     
    public function __toString(){
        return $this->etiquette_espace;
        //return $this->formule;
    }

    //relation entre l'entite espace et abonnement  
    /**
     * un espace possede plusieurs abonnement 
     * @ORM\OneToMany(targetEntity="App\Entity\Abonnement", mappedBy="Espace", cascade={"persist", "remove"})
     * @ORM\JoinColumn(nullable=false)
     */
    private $abonnement;

    
    public function __construct()
    {
        $this->reservation = new ArrayCollection();
        $this->abonnement = new ArrayCollection();
    }
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEtiquetteEspace(): ?string
    {
        return $this->etiquette_espace;
    }

    public function setEtiquetteEspace(?string $etiquette_espace): self
    {
        $this->etiquette_espace = $etiquette_espace;

        return $this;
    }

    public function getDimensionEspace(): ?int
    {
        return $this->dimension_espace;
    }

    public function setDimensionEspace(?int $dimension_espace): self
    {
        $this->dimension_espace = $dimension_espace;

        return $this;
    }

    public function getStatutEspace(): ?bool
    {
        return $this->statut_espace;
    }

    public function setStatutEspace(?bool $statut_espace): self
    {
        $this->statut_espace = $statut_espace;

        return $this;
    }

    public function getAgence(): ?Agence
    {
        return $this->agence;
    }

    public function setAgence(?Agence $agence): self
    {
        $this->agence = $agence;

        return $this;
    }

    /**
     * @return Collection|Reservation[]
     */
    public function getReservation(): Collection
    {
        return $this->reservation;
    }

    public function addReservation(Reservation $reservation): self
    {
        if (!$this->reservation->contains($reservation)) {
            $this->reservation[] = $reservation;
            $reservation->setEspace($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): self
    {
        if ($this->reservation->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getEspace() === $this) {
                $reservation->setEspace(null);
            }
        }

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
            $abonnement->setEspace($this);
        }

        return $this;
    }

    public function removeAbonnement(Abonnement $abonnement): self
    {
        if ($this->abonnement->removeElement($abonnement)) {
            // set the owning side to null (unless already changed)
            if ($abonnement->getEspace() === $this) {
                $abonnement->setEspace(null);
            }
        }

        return $this;
    }

    public function getTypeEspace(): ?string
    {
        return $this->type_espace;
    }

    public function setTypeEspace(?string $type_espace): self
    {
        $this->type_espace = $type_espace;

        return $this;
    }

    public function getDescriptionEspace(): ?string
    {
        return $this->description_espace;
    }

    public function setDescriptionEspace(?string $description_espace): self
    {
        $this->description_espace = $description_espace;

        return $this;
    }

    public function getImageEspace()
    {
        return $this->image_espace;
    }

    public function setImageEspace($image_espace): self
    {
        $this->image_espace = $image_espace;

        return $this;
    }
}
