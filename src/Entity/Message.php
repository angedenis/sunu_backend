<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\MessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MessageRepository::class)]
#[ApiResource]
class Message
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $messagesendercontact = null;

    #[ORM\Column(nullable: true)]
    private ?bool $messageenable = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $messagetext = null;

    #[ORM\Column(length: 255)]
    private ?string $messagesenderemail = null;

    #[ORM\Column(nullable: true)]
    private ?bool $messageisread = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $messagedatecreation = null;

    public function __construct()
    {
        $this->messagedatecreation = new \DateTimeImmutable('now', new \DateTimeZone('Africa/Abidjan'));
        
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMessagesendercontact(): ?string
    {
        return $this->messagesendercontact;
    }

    public function setMessagesendercontact(string $messagesendercontact): static
    {
        $this->messagesendercontact = $messagesendercontact;

        return $this;
    }

    public function isMessageenable(): ?bool
    {
        return $this->messageenable;
    }

    public function setMessageenable(?bool $messageenable): static
    {
        $this->messageenable = $messageenable;

        return $this;
    }

    public function getMessagetext(): ?string
    {
        return $this->messagetext;
    }

    public function setMessagetext(string $messagetext): static
    {
        $this->messagetext = $messagetext;

        return $this;
    }

    public function getMessagesenderemail(): ?string
    {
        return $this->messagesenderemail;
    }

    public function setMessagesenderemail(string $messagesenderemail): static
    {
        $this->messagesenderemail = $messagesenderemail;

        return $this;
    }

    public function isMessageisread(): ?bool
    {
        return $this->messageisread;
    }

    public function setMessageisread(?bool $messageisread): static
    {
        $this->messageisread = $messageisread;

        return $this;
    }

    public function getMessagedatecreation(): ?\DateTimeImmutable
    {
        return $this->messagedatecreation;
    }

    public function setMessagedatecreation(?\DateTimeImmutable $messagedatecreation): static
    {
        $this->messagedatecreation = $messagedatecreation;

        return $this;
    }
}
