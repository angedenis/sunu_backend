<?php

namespace App\Controller\Message;

use App\Controller\ApiController;
use App\Entity\Message;
use App\Entity\Sinistre;
use App\Entity\Typeintervention;
use App\Entity\Source;
use App\Entity\Utilisateur;
use App\Utils\Utils;
use DateTimeImmutable;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\FileUploader;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\BodyRendererInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsController]
class MessageController extends ApiController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly BodyRendererInterface  $bodyRenderer,
        private readonly Security               $security,
        private readonly HttpClientInterface    $client
    )
    {
    }
    
   
    

    /**
     * @return JsonResponse
     */
    #[Route('/message/add', name: 'ajouter_message', methods: ['POST'])]
    public function addMessage(Request $request): JsonResponse
    {
        
        // On récupère les informations passées en paramètres
        $data = json_decode($request->getContent(), true);
        
        $errors = Utils::checkNotEmpty(
            $data,
            required_values: [
                "messagesendercontact",
                "messagesenderemail",
                "messagetext",
                
            ]
        );
        
        // Des données requises sont manquantes !
        if ($errors) {
            return $this->json($errors, 422);
        }

        

        
        
        
        // Enregistrer le sinistre
        $message = new Message();
        $message->setMessagesendercontact($data['messagesendercontact']);
        $message->setMessagetext($data['messagetext']);
        $message->setMessagesenderemail($data['messagesenderemail']);
        $message->setMessageisread(0);
        $this->em->persist($message);
        $this->em->flush();
        
        
        $data = array(
            'error' => false,
            'message' => "Votre MESSAGE a été enrégistré avec succès!",
            
        );
        
        return $this->response($data, 200);
    }
   
    
 
}
