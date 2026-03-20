<?php

namespace App\Controller\Assurance;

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
class AssuranceController extends ApiController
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
     * @param Request $request
     * @return JsonResponse
     *
     * Fonction permettant d'ajouter une assurance
     */
    #[Route('/assurance/ajout', name: 'ajout_assurance', methods: ['POST'])]
    public function addFaq(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {

        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $data = json_decode($request->getContent(), true);
        $errors = Utils::checkNotEmpty(
            $data,
            required_values: [
                "assurancelibelle",
            ]
        );
        // Des données requises sont manquantes !
        if ($errors) {
            return $this->json($errors, 422);
        }
        
        $assuraceExiste = $this->em->getRepository(Assurance::class)->findOneBy(["assurancelibelle"=>$data["assurancelibelle"]]);

        if($assuraceExiste){
            $data = [
                "error" => true,
                "message" => "L'assurance que vous tentez d'ajouter existe déjà !",
            ];
            
            return $this->response($data, 403);
        }
        
        $assurance = new Assurance();
        $assurance->setAssurancelibelle($data['assurancelibelle']);
        if(!empty($data["assurancedescription"]))$assurance->setAssurancedescription($data['assurancedescription']);
        $assurance->setAssurancedescription("");
        $this->em->persist($assurance);
        $this->em->flush();
        
        $data = array(
            'error' => false,
            'message' => sprintf("L'assurance a été ajouté avec succès !")
        );

        return $this->response($data, 200);
    }
    
   
    

    /**
     * @return JsonResponse
     */
    #[Route('/assurance', name: 'recuperer_toutes_les_assurances', methods: ['GET'])]
    public function getAssurance(): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $assurances = $this->em->getRepository(Assurance::class)
            ->findAll();
        
        $data = [
            "error" => false,
            "message" => "Liste des assurances",
            "data" => $assurances
        ];
        
        return $this->json( $data, 200, [], ['groups'=>'assurance:read']);
    }
   

    
 
}
