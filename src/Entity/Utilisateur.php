<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ApiResource]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?string $utilisateuremail = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?string $utilisateurcontact1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $utilisateurcontact2 = null;

    #[ORM\Column(nullable: true)]
    private ?bool $utilisateurenable = null;

    #[ORM\Column(length: 255)]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?string $utilisateurnom = null;

    #[ORM\Column(length: 255)]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?string $utilisateurprenoms = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $utilisateurstatut = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['utilisateur:read'])]
    private ?\DateTimeImmutable $utilisateurdatecreation = null;

    #[ORM\ManyToOne(inversedBy: 'utilisateurs')]
    #[Groups(['utilisateur:read_one', 'utilisateur:read'])]
    private ?Role $role = null;

    #[ORM\OneToMany(targetEntity: Sinistre::class, mappedBy: 'utilisateur')]
    private Collection $sinistres;

    public function __construct()
    {
        $this->utilisateurdatecreation = new \DateTimeImmutable('now', new \DateTimeZone('Africa/Abidjan'));
        $this->sinistres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateuremail(): ?string
    {
        return $this->utilisateuremail;
    }

    public function setUtilisateuremail(string $utilisateuremail): static
    {
        $this->utilisateuremail = $utilisateuremail;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->utilisateuremail;
    }

    /**
     * @see UserInterface
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getUtilisateurcontact1(): ?string
    {
        return $this->utilisateurcontact1;
    }

    public function setUtilisateurcontact1(string $utilisateurcontact1): static
    {
        $this->utilisateurcontact1 = $utilisateurcontact1;

        return $this;
    }

    public function getUtilisateurcontact2(): ?string
    {
        return $this->utilisateurcontact2;
    }

    public function setUtilisateurcontact2(?string $utilisateurcontact2): static
    {
        $this->utilisateurcontact2 = $utilisateurcontact2;

        return $this;
    }

    public function isUtilisateurenable(): ?bool
    {
        return $this->utilisateurenable;
    }

    public function setUtilisateurenable(?bool $utilisateurenable): static
    {
        $this->utilisateurenable = $utilisateurenable;

        return $this;
    }

    public function getUtilisateurnom(): ?string
    {
        return $this->utilisateurnom;
    }

    public function setUtilisateurnom(string $utilisateurnom): static
    {
        $this->utilisateurnom = $utilisateurnom;

        return $this;
    }

    public function getUtilisateurprenoms(): ?string
    {
        return $this->utilisateurprenoms;
    }

    public function setUtilisateurprenoms(string $utilisateurprenoms): static
    {
        $this->utilisateurprenoms = $utilisateurprenoms;

        return $this;
    }

    public function getUtilisateurstatut(): ?string
    {
        return $this->utilisateurstatut;
    }

    public function setUtilisateurstatut(?string $utilisateurstatut): static
    {
        $this->utilisateurstatut = $utilisateurstatut;

        return $this;
    }

    public function getUtilisateurdatecreation(): ?\DateTimeImmutable
    {
        return $this->utilisateurdatecreation;
    }

    public function setUtilisateurdatecreation(?\DateTimeImmutable $utilisateurdatecreation): static
    {
        $this->utilisateurdatecreation = $utilisateurdatecreation;

        return $this;
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setRole(?Role $role): static
    {
        $this->role = $role;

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
            $sinistre->setUtilisateur($this);
        }

        return $this;
    }

    public function removeSinistre(Sinistre $sinistre): static
    {
        if ($this->sinistres->removeElement($sinistre)) {
            // set the owning side to null (unless already changed)
            if ($sinistre->getUtilisateur() === $this) {
                $sinistre->setUtilisateur(null);
            }
        }

        return $this;
    }
}
