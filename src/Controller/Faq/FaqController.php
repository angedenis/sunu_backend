<?php

namespace App\Controller\Faq;

use App\Controller\ApiController;
use App\Entity\Faq;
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
class FaqController extends ApiController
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
     * Fonction permettant d'ajouter une faq
     */
    #[Route('/faq/ajout', name: 'creer_une_faq', methods: ['POST'])]
    public function addFaq(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {

        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $data = json_decode($request->getContent(), true);
        $errors = Utils::checkNotEmpty(
            $data,
            required_values: [
                "faqquestion",
                "faqresponse",
            ]
        );
        // Des données requises sont manquantes !
        if ($errors) {
            return $this->json($errors, 422);
        }
        
        
        $faq = new Faq();
        $faq->setFaqquestion($data['faqquestion']);
        $faq->setFaqreponse($data['faqresponse']);
        $faq->setFaqenable(true);
        $this->em->persist($faq);
        $this->em->flush();
        
        $data = array(
            'error' => false,
            'message' => sprintf("La FAQ a été créé avec succès !")
        );
        
        return $this->response($data, 200);
    }
    

    /**
     * @return JsonResponse
     */
    #[Route('/faq/getall', name: 'recuperer_toutes_les_faqs', methods: ['GET'])]
    public function getFaqs(): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $assurances = $this->em->getRepository(Faq::class)
            ->findAll();
        
        $data = [
            "error" => false,
            "message" => "Liste des faqs",
            "data" => $assurances
        ];
        
        return $this->json( $data, 200, [], ['groups'=>'faq:read']);
    }
   
    
 
}
