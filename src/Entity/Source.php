<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\SourceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: SourceRepository::class)]
#[ApiResource]
class Source
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['sinistre:read', 'source:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sinistre:read', 'source:read'])]
    private ?string $sourcelibelle = null;

    #[ORM\Column(nullable: true)]
    private ?bool $sourceenable = null;

    #[ORM\OneToMany(targetEntity: Sinistre::class, mappedBy: 'source')]
    private Collection $sinistres;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $sourcedatecreation = null;

    public function __construct()
    {
        $this->sourcedatecreation = new \DateTimeImmutable('now', new \DateTimeZone('Africa/Abidjan'));
        $this->sinistres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSourcelibelle(): ?string
    {
        return $this->sourcelibelle;
    }

    public function setSourcelibelle(string $sourcelibelle): static
    {
        $this->sourcelibelle = $sourcelibelle;

        return $this;
    }

    public function isSourceenable(): ?bool
    {
        return $this->sourceenable;
    }

    public function setSourceenable(?bool $sourceenable): static
    {
        $this->sourceenable = $sourceenable;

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
            $sinistre->setSource($this);
        }

        return $this;
    }

    public function removeSinistre(Sinistre $sinistre): static
    {
        if ($this->sinistres->removeElement($sinistre)) {
            // set the owning side to null (unless already changed)
            if ($sinistre->getSource() === $this) {
                $sinistre->setSource(null);
            }
        }

        return $this;
    }

    public function getSourcedatecreation(): ?\DateTimeImmutable
    {
        return $this->sourcedatecreation;
    }

    public function setSourcedatecreation(?\DateTimeImmutable $sourcedatecreation): static
    {
        $this->sourcedatecreation = $sourcedatecreation;

        return $this;
    }
}
