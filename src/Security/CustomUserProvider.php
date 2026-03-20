<?php

// src/Security/CustomUserProvider.php

namespace App\Security;

use App\Entity\Utilisateurs;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use function get_class;

readonly class CustomUserProvider implements UserProviderInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }
    
    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $user = $this->entityManager->getRepository(Utilisateurs::class)->findOneBy(['email' => $identifier]);
        
        if (!$user) {
            $user = $this->entityManager->getRepository(Utilisateurs::class)->findOneBy(['numero_tel' => $identifier]);
        }
        
        if (!$user) {
            throw new UnsupportedUserException(sprintf('Username "%s" does not exist.', $identifier));
        }
        
        return $user;
    }
    
    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof Utilisateurs) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', get_class($user)));
        }
        
        return $this->loadUserByIdentifier($user->getUserIdentifier());
    }
    
    public function supportsClass($class): bool
    {
        return Utilisateurs::class === $class;
    }
    
}
