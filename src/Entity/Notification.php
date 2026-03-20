<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\NotificationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationRepository::class)]
#[ApiResource]
class Notification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $notificationtext = null;

    #[ORM\Column]
    private ?bool $notificationsread = null;

    #[ORM\Column]
    private ?bool $notificationenable = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $notificationdatecreation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNotificationtext(): ?string
    {
        return $this->notificationtext;
    }

    public function setNotificationtext(string $notificationtext): static
    {
        $this->notificationtext = $notificationtext;

        return $this;
    }

    public function isNotificationsread(): ?bool
    {
        return $this->notificationsread;
    }

    public function setNotificationsread(bool $notificationsread): static
    {
        $this->notificationsread = $notificationsread;

        return $this;
    }

    public function isNotificationenable(): ?bool
    {
        return $this->notificationenable;
    }

    public function setNotificationenable(bool $notificationenable): static
    {
        $this->notificationenable = $notificationenable;

        return $this;
    }

    public function getNotificationdatecreation(): ?\DateTimeImmutable
    {
        return $this->notificationdatecreation;
    }

    public function setNotificationdatecreation(\DateTimeImmutable $notificationdatecreation): static
    {
        $this->notificationdatecreation = $notificationdatecreation;

        return $this;
    }
}
