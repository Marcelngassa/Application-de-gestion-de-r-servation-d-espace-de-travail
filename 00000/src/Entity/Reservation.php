<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity(repositoryClass=ReservationRepository::class)
 */
class Reservation
{
    


    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $dateDebut_reservation;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $datefin_reservation;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $heureDebut_reservation;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $heureFin_reservation;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $statut_reservation;

    //relation entre l'entite visiteur et reservation
    /**
     * un visiteur peut faire une reservation
     * @ORM\ManyToOne(targetEntity="App\Entity\Visiteur", inversedBy="Reservation",cascade={"persist"}))
     * @ORM\JoinColumn(nullable=false)
     */
    private $visiteur;
       
    //relation entre l'entite espace et reservation
    /**
     * Les reservations  sont liées à un espace
     * @ORM\ManyToOne(targetEntity="App\Entity\Espace", inversedBy="Reservation",cascade={"persist"}))
     * @ORM\JoinColumn(nullable=false)
     */
    private $espace;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateDebutReservation(): ?\DateTimeInterface
    {
        return $this->dateDebut_reservation;
    }

    public function setDateDebutReservation(?\DateTimeInterface $dateDebut_reservation): self
    {
        $this->dateDebut_reservation = $dateDebut_reservation;

        return $this;
    }

    public function getDatefinReservation(): ?\DateTimeInterface
    {
        return $this->datefin_reservation;
    }

    public function setDatefinReservation(?\DateTimeInterface $datefin_reservation): self
    {
        $this->datefin_reservation = $datefin_reservation;

        return $this;
    }

    public function getHeureDebutReservation(): ?int
    {
        return $this->heureDebut_reservation;
    }

    public function setHeureDebutReservation(?int $heureDebut_reservation): self
    {
        $this->heureDebut_reservation = $heureDebut_reservation;

        return $this;
    }

    public function getHeureFinReservation(): ?int
    {
        return $this->heureFin_reservation;
    }

    public function setHeureFinReservation(?int $heureFin_reservation): self
    {
        $this->heureFin_reservation = $heureFin_reservation;

        return $this;
    }

    public function getStatutReservation(): ?bool
    {
        return $this->statut_reservation;
    }

    public function setStatutReservation(?bool $statut_reservation): self
    {
        $this->statut_reservation = $statut_reservation;

        return $this;
    }

    public function getVisiteur(): ?Visiteur
    {
        return $this->visiteur;
    }

    public function setVisiteur(?Visiteur $visiteur): self
    {
        $this->visiteur = $visiteur;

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
   
}
