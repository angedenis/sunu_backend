<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\SinistreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: SinistreRepository::class)]
#[ApiResource]
class Sinistre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['sinistre:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistrecontact1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistrecontact2 = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?\DateTimeImmutable $sinistredateintervention = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $datetime_immutable = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?\DateTimeImmutable $sinistreinterventiondaterappel = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistredetails = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistreemail = null;

    #[ORM\Column(nullable: true)]
    private ?bool $sinistreenable = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistrelieu = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistrenomprenoms = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistrenumeropolice = null;

    #[ORM\Column(length: 255,nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistrestatus = null;

    #[ORM\Column]
    #[Groups(['sinistre:read'])]
    private ?\DateTimeImmutable $sinistredate = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistreinterventiondiagnostic = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistreinterventionsolution = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistreinterventiontravailfait = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['sinistre:read'])]
    private ?string $sinistreinterventiontravailrestant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $sinistrerapportintervention = null;

    #[ORM\ManyToOne(inversedBy: 'sinistres')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['sinistre:read'])]
    private ?Assurance $assurance = null;

    #[ORM\ManyToOne(inversedBy: 'sinistres')]
    #[Groups(['sinistre:read'])]
    private ?Source $source = null;

    #[ORM\ManyToOne(inversedBy: 'sinistres')]
    #[Groups(['sinistre:read'])]
    private ?Typeintervention $typeintervention = null;

    #[ORM\ManyToOne(inversedBy: 'sinistres')]
    private ?Utilisateur $utilisateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSinistrecontact1(): ?string
    {
        return $this->sinistrecontact1;
    }

    public function setSinistrecontact1(string $sinistrecontact1): static
    {
        $this->sinistrecontact1 = $sinistrecontact1;

        return $this;
    }

    public function getSinistrecontact2(): ?string
    {
        return $this->sinistrecontact2;
    }

    public function setSinistrecontact2(?string $sinistrecontact2): static
    {
        $this->sinistrecontact2 = $sinistrecontact2;

        return $this;
    }

    public function getSinistredateintervention(): ?\DateTimeImmutable
    {
        return $this->sinistredateintervention;
    }

    public function setSinistredateintervention(\DateTimeImmutable $sinistredateintervention): static
    {
        $this->sinistredateintervention = $sinistredateintervention;

        return $this;
    }

    public function getDatetimeImmutable(): ?string
    {
        return $this->datetime_immutable;
    }

    public function setDatetimeImmutable(?string $datetime_immutable): static
    {
        $this->datetime_immutable = $datetime_immutable;

        return $this;
    }

    public function getSinistreinterventiondaterappel(): ?\DateTimeImmutable
    {
        return $this->sinistreinterventiondaterappel;
    }

    public function setSinistreinterventiondaterappel(?\DateTimeImmutable $sinistreinterventiondaterappel): static
    {
        $this->sinistreinterventiondaterappel = $sinistreinterventiondaterappel;

        return $this;
    }

    public function getSinistredetails(): ?string
    {
        return $this->sinistredetails;
    }

    public function setSinistredetails(string $sinistredetails): static
    {
        $this->sinistredetails = $sinistredetails;

        return $this;
    }

    public function getSinistreemail(): ?string
    {
        return $this->sinistreemail;
    }

    public function setSinistreemail(string $sinistreemail): static
    {
        $this->sinistreemail = $sinistreemail;

        return $this;
    }

    public function isSinistreenable(): ?bool
    {
        return $this->sinistreenable;
    }

    public function setSinistreenable(?bool $sinistreenable): static
    {
        $this->sinistreenable = $sinistreenable;

        return $this;
    }

    public function getSinistrelieu(): ?string
    {
        return $this->sinistrelieu;
    }

    public function setSinistrelieu(string $sinistrelieu): static
    {
        $this->sinistrelieu = $sinistrelieu;

        return $this;
    }

    public function getSinistrenomprenoms(): ?string
    {
        return $this->sinistrenomprenoms;
    }

    public function setSinistrenomprenoms(string $sinistrenomprenoms): static
    {
        $this->sinistrenomprenoms = $sinistrenomprenoms;

        return $this;
    }

    public function getSinistrenumeropolice(): ?string
    {
        return $this->sinistrenumeropolice;
    }

    public function setSinistrenumeropolice(?string $sinistrenumeropolice): static
    {
        $this->sinistrenumeropolice = $sinistrenumeropolice;

        return $this;
    }

    public function getSinistrestatus(): ?string
    {
        return $this->sinistrestatus;
    }

    public function setSinistrestatus(string $sinistrestatus): static
    {
        $this->sinistrestatus = $sinistrestatus;

        return $this;
    }

    public function getSinistredate(): ?\DateTimeImmutable
    {
        return $this->sinistredate;
    }

    public function setSinistredate(\DateTimeImmutable $sinistredate): static
    {
        $this->sinistredate = $sinistredate;

        return $this;
    }

    public function getSinistreinterventiondiagnostic(): ?string
    {
        return $this->sinistreinterventiondiagnostic;
    }

    public function setSinistreinterventiondiagnostic(?string $sinistreinterventiondiagnostic): static
    {
        $this->sinistreinterventiondiagnostic = $sinistreinterventiondiagnostic;

        return $this;
    }

    public function getSinistreinterventionsolution(): ?string
    {
        return $this->sinistreinterventionsolution;
    }

    public function setSinistreinterventionsolution(?string $sinistreinterventionsolution): static
    {
        $this->sinistreinterventionsolution = $sinistreinterventionsolution;

        return $this;
    }

    public function getSinistreinterventiontravailfait(): ?string
    {
        return $this->sinistreinterventiontravailfait;
    }

    public function setSinistreinterventiontravailfait(?string $sinistreinterventiontravailfait): static
    {
        $this->sinistreinterventiontravailfait = $sinistreinterventiontravailfait;

        return $this;
    }

    public function getSinistreinterventiontravailrestant(): ?string
    {
        return $this->sinistreinterventiontravailrestant;
    }

    public function setSinistreinterventiontravailrestant(?string $sinistreinterventiontravailrestant): static
    {
        $this->sinistreinterventiontravailrestant = $sinistreinterventiontravailrestant;

        return $this;
    }

    public function getSinistrerapportintervention(): ?string
    {
        return $this->sinistrerapportintervention;
    }

    public function setSinistrerapportintervention(?string $sinistrerapportintervention): static
    {
        $this->sinistrerapportintervention = $sinistrerapportintervention;

        return $this;
    }

    public function getAssurance(): ?Assurance
    {
        return $this->assurance;
    }

    public function setAssurance(?Assurance $assurance): static
    {
        $this->assurance = $assurance;

        return $this;
    }

    public function getSource(): ?Source
    {
        return $this->source;
    }

    public function setSource(?Source $source): static
    {
        $this->source = $source;

        return $this;
    }

    public function getTypeintervention(): ?Typeintervention
    {
        return $this->typeintervention;
    }

    public function setTypeintervention(?Typeintervention $typeintervention): static
    {
        $this->typeintervention = $typeintervention;

        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }
}
