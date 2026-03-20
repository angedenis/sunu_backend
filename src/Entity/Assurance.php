<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\AssuranceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AssuranceRepository::class)]
#[ApiResource]
class Assurance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['sinistre:read', 'assurance:read'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $assurancedescription = null;

    #[ORM\Column(nullable: true)]
    private ?bool $assuranceenable = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read', 'assurance:read'])]
    private ?string $assurancelibelle = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $assurancedatecreation = null;

    #[ORM\OneToMany(targetEntity: Sinistre::class, mappedBy: 'assurance')]
    private Collection $sinistres;

    public function __construct()
    {
        $this->assurancedatecreation = new \DateTimeImmutable('now', new \DateTimeZone('Africa/Abidjan'));
        $this->sinistres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAssurancedescription(): ?string
    {
        return $this->assurancedescription;
    }

    public function setAssurancedescription(string $assurancedescription): static
    {
        $this->assurancedescription = $assurancedescription;

        return $this;
    }

    public function isAssuranceenable(): ?bool
    {
        return $this->assuranceenable;
    }

    public function setAssuranceenable(?bool $assuranceenable): static
    {
        $this->assuranceenable = $assuranceenable;

        return $this;
    }

    public function getAssurancelibelle(): ?string
    {
        return $this->assurancelibelle;
    }

    public function setAssurancelibelle(string $assurancelibelle): static
    {
        $this->assurancelibelle = $assurancelibelle;

        return $this;
    }

    public function getAssurancedatecreation(): ?\DateTimeImmutable
    {
        return $this->assurancedatecreation;
    }

    public function setAssurancedatecreation(\DateTimeImmutable $assurancedatecreation): static
    {
        $this->assurancedatecreation = $assurancedatecreation;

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
            $sinistre->setAssurance($this);
        }

        return $this;
    }

    public function removeSinistre(Sinistre $sinistre): static
    {
        if ($this->sinistres->removeElement($sinistre)) {
            // set the owning side to null (unless already changed)
            if ($sinistre->getAssurance() === $this) {
                $sinistre->setAssurance(null);
            }
        }

        return $this;
    }
}
