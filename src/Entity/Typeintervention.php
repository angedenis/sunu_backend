<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\TypeinterventionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TypeinterventionRepository::class)]
#[ApiResource]
class Typeintervention
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['sinistre:read', 'typeintervention:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read', 'typeintervention:read'])]
    private ?string $typeinterventionlibelle = null;

    #[ORM\Column(nullable: true)]
    private ?bool $typeinterventionenable = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $typeinterventiondatecreation = null;

    #[ORM\OneToMany(targetEntity: Sinistre::class, mappedBy: 'typeintervention')]
    private Collection $sinistres;

    public function __construct()
    {
        $this->sinistres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeinterventionlibelle(): ?string
    {
        return $this->typeinterventionlibelle;
    }

    public function setTypeinterventionlibelle(string $typeinterventionlibelle): static
    {
        $this->typeinterventionlibelle = $typeinterventionlibelle;

        return $this;
    }

    public function isTypeinterventionenable(): ?bool
    {
        return $this->typeinterventionenable;
    }

    public function setTypeinterventionenable(?bool $typeinterventionenable): static
    {
        $this->typeinterventionenable = $typeinterventionenable;

        return $this;
    }

    public function getTypeinterventiondatecreation(): ?\DateTimeImmutable
    {
        return $this->typeinterventiondatecreation;
    }

    public function setTypeinterventiondatecreation(?\DateTimeImmutable $typeinterventiondatecreation): static
    {
        $this->typeinterventiondatecreation = $typeinterventiondatecreation;

        return $this;
    }

    /**
     * @return Collection<int, Sinistre>
     */
    public function getSinistres(): Collection
    {
        return $this->sinistres;
    }

    public function addSinistre(Sinistre $sinistre): static
    {
        if (!$this->sinistres->contains($sinistre)) {
            $this->sinistres->add($sinistre);
            $sinistre->setTypeintervention($this);
        }

        return $this;
    }

    public function removeSinistre(Sinistre $sinistre): static
    {
        if ($this->sinistres->removeElement($sinistre)) {
            // set the owning side to null (unless already changed)
            if ($sinistre->getTypeintervention() === $this) {
                $sinistre->setTypeintervention(null);
            }
        }

        return $this;
    }
}
