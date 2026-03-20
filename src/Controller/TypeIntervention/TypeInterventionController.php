<?php

namespace App\Controller\TypeIntervention;

use App\Controller\ApiController;
use App\Entity\Assurance;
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
class TypeInterventionController extends ApiController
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
    #[Route('/typeintervention', name: 'recuperer_toutes_les_types_interventions', methods: ['GET'])]
    public function getTypeintervention(): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $types = $this->em->getRepository(Typeintervention::class)
            ->findAll();
        
        $data = [
            "error" => false,
            "message" => "Liste des types d'interventions",
            "data" => $types
        ];
        
        return $this->json( $data, 200, [], ['groups'=>'typeintervention:read']);
    }
   
    
 
}
