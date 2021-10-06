<?php

namespace App\Entity;

use App\Repository\VisiteurRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;


/**
 * @ORM\Entity(repositoryClass=VisiteurRepository::class)
 */
class Visiteur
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
    private $nomComplet_visiteur;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $adresse_visiteur;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $email_visiteur;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $telephone_visiteur;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $secteurActivite_visiteur;
  
    //relation entre visiteur et reservation  
    /**
     * une reservation est faite par un visiteur 
     * @ORM\OneToMany(targetEntity="App\Entity\Reservation", mappedBy="Visiteur", cascade={"persist", "remove"})
     * @ORM\JoinColumn(nullable=false)
     */
    private $reservation;
    
    public function __toString() {
        return $this->nomComplet_visiteur;
    }

    public function __construct()
    {
        $this->reservation = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAdresseVisiteur(): ?string
    {
        return $this->adresse_visiteur;
    }

    public function setAdresseVisiteur(?string $adresse_visiteur): self
    {
        $this->adresse_visiteur = $adresse_visiteur;

        return $this;
    }

    public function getEmailVisiteur(): ?string
    {
        return $this->email_visiteur;
    }

    public function setEmailVisiteur(?string $email_visiteur): self
    {
        $this->email_visiteur = $email_visiteur;

        return $this;
    }

    public function getTelephoneVisiteur(): ?int
    {
        return $this->telephone_visiteur;
    }

    public function setTelephoneVisiteur(?int $telephone_visiteur): self
    {
        $this->telephone_visiteur = $telephone_visiteur;

        return $this;
    }

    public function getSecteurActiviteVisiteur(): ?string
    {
        return $this->secteurActivite_visiteur;
    }

    public function setSecteurActiviteVisiteur(?string $secteurActivite_visiteur): self
    {
        $this->secteurActivite_visiteur = $secteurActivite_visiteur;

        return $this;
    }

    public function getNomCompletVisiteur(): ?string
    {
        return $this->nomComplet_visiteur;
    }

    public function setNomCompletVisiteur(?string $nomComplet_visiteur): self
    {
        $this->nomComplet_visiteur = $nomComplet_visiteur;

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
            $reservation->setVisiteur($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): self
    {
        if ($this->reservation->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getVisiteur() === $this) {
                $reservation->setVisiteur(null);
            }
        }

        return $this;
    }

}
