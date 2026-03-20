<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use App\Repository\FaqRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: FaqRepository::class)]
#[ApiResource]
class Faq
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['faq:read', 'faq:read'])]
    private ?int $id = null; 

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['faq:read', 'faq:read'])]
    private ?string $faqquestion = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['faq:read', 'faq:read'])]
    private ?string $faqreponse = null;

    #[ORM\Column(nullable: true)]
    private ?bool $faqenable = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $faqdatecreation = null;
    public function __construct(){
        $this->faqdatecreation = new \DateTimeImmutable('now', new \DateTimeZone('Africa/Abidjan'));

    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFaqquestion(): ?string
    {
        return $this->faqquestion;
    }

    public function setFaqquestion(string $faqquestion): static
    {
        $this->faqquestion = $faqquestion;

        return $this;
    }

    public function getFaqreponse(): ?string
    {
        return $this->faqreponse;
    }

    public function setFaqreponse(string $faqreponse): static
    {
        $this->faqreponse = $faqreponse;

        return $this;
    }

    public function isFaqenable(): ?bool
    {
        return $this->faqenable;
    }

    public function setFaqenable(bool $faqenable): static
    {
        $this->faqenable = $faqenable;

        return $this;
    }

    public function getFaqdatecreation(): ?\DateTimeImmutable
    {
        return $this->faqdatecreation;
    }

    public function setFaqdatecreation(\DateTimeImmutable $faqdatecreation): static
    {
        $this->faqdatecreation = $faqdatecreation;

        return $this;
    }
}
