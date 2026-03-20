<?php

namespace App\EventListener;

use App\Controller\ApiController;
use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\RequestStack;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;
use Symfony\Component\Security\Core\User\UserInterface;

class JWTCreatedListener extends ApiController
{
    /**
     * @var RequestStack
     */
    private $requestStack;
    
    /**
     * @param RequestStack $requestStack
     */
    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }
    
    /**
     * @param AuthenticationSuccessEvent $event
     */
    public function onAuthenticationSuccessResponse(AuthenticationSuccessEvent $event)
    {
        $data = $event->getData();
        $user = $event->getUser();

        $data["data"] = [
            "email" => $user->getUtilisateuremail(),
            "nom" => $user->getUtilisateurnom(),
            "prenoms" => $user->getUtilisateurprenoms(),
            "role" => $user->getRole()->getRolelibelle(),
        ];
        
        $data["message"] = "Authentification effectuée avec succès ! ";
        $event->setData($data);
    }

    
    
}
