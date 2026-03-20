<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\RoleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: RoleRepository::class)]
#[ApiResource]
class Role
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?string $rolelibelle = null;

    #[ORM\Column]
    private ?bool $roleenable = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $roledescription = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $roledatecreation = null;

    #[ORM\OneToMany(targetEntity: Utilisateur::class, mappedBy: 'role')]
    private Collection $utilisateurs;

    public function __construct()
    {
        $this->utilisateurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRolelibelle(): ?string
    {
        return $this->rolelibelle;
    }

    public function setRolelibelle(string $rolelibelle): static
    {
        $this->rolelibelle = $rolelibelle;

        return $this;
    }

    public function isRoleenable(): ?bool
    {
        return $this->roleenable;
    }

    public function setRoleenable(bool $roleenable): static
    {
        $this->roleenable = $roleenable;

        return $this;
    }

    public function getRoledescription(): ?string
    {
        return $this->roledescription;
    }

    public function setRoledescription(?string $roledescription): static
    {
        $this->roledescription = $roledescription;

        return $this;
    }

    public function getRoledatecreation(): ?\DateTimeImmutable
    {
        return $this->roledatecreation;
    }

    public function setRoledatecreation(?\DateTimeImmutable $roledatecreation): static
    {
        $this->roledatecreation = $roledatecreation;

        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getUtilisateurs(): Collection
    {
        return $this->utilisateurs;
    }

    public function addUtilisateur(Utilisateur $utilisateur): static
    {
        if (!$this->utilisateurs->contains($utilisateur)) {
            $this->utilisateurs->add($utilisateur);
            $utilisateur->setRole($this);
        }

        return $this;
    }

    public function removeUtilisateur(Utilisateur $utilisateur): static
    {
        if ($this->utilisateurs->removeElement($utilisateur)) {
            // set the owning side to null (unless already changed)
            if ($utilisateur->getRole() === $this) {
                $utilisateur->setRole(null);
            }
        }

        return $this;
    }
}
