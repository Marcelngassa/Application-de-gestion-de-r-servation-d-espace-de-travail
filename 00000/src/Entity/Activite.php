<?php

namespace App\Entity;

use App\Repository\ActiviteRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;


/**
 * @ORM\Entity(repositoryClass=ActiviteRepository::class)
 */
class Activite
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
    private $date_activite;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $tempsMis_activite;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $tempsRestant_activite;

    //relation entre l'entite activite et abonnement 
    /**
     * les activites conserne un abonnement
     * @ORM\ManyToOne(targetEntity="App\Entity\Abonnement", inversedBy="Activite")
     * @ORM\JoinColumn(nullable=false)
     */
    private $abonnement;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateActivite(): ?\DateTimeInterface
    {
        return $this->date_activite;
    }

    public function setDateActivite(?\DateTimeInterface $date_activite): self
    {
        $this->date_activite = $date_activite;

        return $this;
    }

    public function getTempsMisActivite(): ?int
    {
        return $this->tempsMis_activite;
    }

    public function setTempsMisActivite(?int $tempsMis_activite): self
    {
        $this->tempsMis_activite = $tempsMis_activite;

        return $this;
    }

    public function getTempsRestantActivite(): ?int
    {
        return $this->tempsRestant_activite;
    }

    public function setTempsRestantActivite(?int $tempsRestant_activite): self
    {
        $this->tempsRestant_activite = $tempsRestant_activite;

        return $this;
    }

    public function getAbonnement(): ?Abonnement
    {
        return $this->abonnement;
    }

    public function setAbonnement(?Abonnement $abonnement): self
    {
        $this->abonnement = $abonnement;

        return $this;
    }
}
