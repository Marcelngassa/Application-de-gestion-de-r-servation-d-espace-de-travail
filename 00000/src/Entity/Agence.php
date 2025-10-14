<?php

namespace App\Entity;

use App\Repository\AgenceRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity(repositoryClass=AgenceRepository::class)
 */
class Agence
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
    private $nom_agence;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $ville_agence;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $quartier_agence;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $BP__agence;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $telephone1_agence;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $telephone2_agence;


    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $adresse_mail_agence;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $superficie_agence;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $description_agence;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $image_agence;
    
    public function __toString(){
        return $this->nom_agence;
    }
    
    public function __construct() {
        $this->espaces = new ArrayCollection();
    }

    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomAgence(): ?string
    {
        return $this->nom_agence;
    }

    public function setNomAgence(?string $nom_agence): self
    {
        $this->nom_agence = $nom_agence;

        return $this;
    }

    public function getImageAgence()
    {
        return $this->image_agence;
    }

    public function setImageAgence($image_agence): self
    {
        $this->image_agence = $image_agence;

        return $this;
    }

    public function addEspace(Espace $espace): self
    {
        if (!$this->espace->contains($espace)) {
            $this->espace[] = $espace;
            $espace->setAgence($this);
        }

        return $this;
    }

    public function removeEspace(Espace $espace): self
    {
        if ($this->espace->removeElement($espace)) {
            // set the owning side to null (unless already changed)
            if ($espace->getAgence() === $this) {
                $espace->setAgence(null);
            }
        }

        return $this;
    }

    public function getVilleAgence(): ?string
    {
        return $this->ville_agence;
    }

    public function setVilleAgence(?string $ville_agence): self
    {
        $this->ville_agence = $ville_agence;

        return $this;
    }

    public function getQuartierAgence(): ?string
    {
        return $this->quartier_agence;
    }

    public function setQuartierAgence(?string $quartier_agence): self
    {
        $this->quartier_agence = $quartier_agence;

        return $this;
    }

    public function getBPAgence(): ?string
    {
        return $this->BP__agence;
    }

    public function setBPAgence(?string $BP__agence): self
    {
        $this->BP__agence = $BP__agence;

        return $this;
    }

    public function getTelephone1Agence(): ?string
    {
        return $this->telephone1_agence;
    }

    public function setTelephone1Agence(?string $telephone1_agence): self
    {
        $this->telephone1_agence = $telephone1_agence;

        return $this;
    }

    public function getTelephone2Agence(): ?string
    {
        return $this->telephone2_agence;
    }

    public function setTelephone2Agence(?string $telephone2_agence): self
    {
        $this->telephone2_agence = $telephone2_agence;

        return $this;
    }

    public function getAdresseMailAgence(): ?string
    {
        return $this->adresse_mail_agence;
    }

    public function setAdresseMailAgence(?string $adresse_mail_agence): self
    {
        $this->adresse_mail_agence = $adresse_mail_agence;

        return $this;
    }

    public function getSuperficieAgence(): ?int
    {
        return $this->superficie_agence;
    }

    public function setSuperficieAgence(?int $superficie_agence): self
    {
        $this->superficie_agence = $superficie_agence;

        return $this;
    }

    public function getDescriptionAgence(): ?string
    {
        return $this->description_agence;
    }

    public function setDescriptionAgence(?string $description_agence): self
    {
        $this->description_agence = $description_agence;

        return $this;
    }

}
