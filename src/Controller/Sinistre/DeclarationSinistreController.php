<?php

namespace App\Controller\Sinistre;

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
use App\Service\GenratePdf;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\BodyRendererInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Dompdf\Dompdf;

#[AsController]
class DeclarationSinistreController extends ApiController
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
     * @param FileUploader $fileUploader
     * Fonction permettant d'ajouter une demande de sinistre
     * @return JsonResponse
     * @throws Exception
     */
    #[Route('/ajout/sinistre', name: 'ajouter_un_sinistre', methods: ['POST'])]
    public function addSinistre(Request $request): JsonResponse
    {
        
        // On récupère les informations passées en paramètres
        $data = json_decode($request->getContent(), true);
        
        $errors = Utils::checkNotEmpty(
            $data,
            required_values: [
                "sinistrecontact1",
                "sinistrelieu",
                "sinistrenumeropolice",
            ]
        );
        
        // Des données requises sont manquantes !
        if ($errors) {
            return $this->json($errors, 422);
        }

        // ASSURANCE
        $assurance = $this->em->getRepository(Assurance::class)
        ->find($data["assurance"]["id"]);
    
        if (!$assurance) {
            $rep = [
                'error' => true,
                'message' => "Assurance introuvable !",
            ];
            
            
            return $this->response($rep, 403);
        }
        
        // TYPE INTERVENTION

        $typeintervention = $this->em->getRepository(Typeintervention::class)
        ->find($data["typeintervention"]["id"]);

        if (!$typeintervention) {
            $rep = [
                'error' => true,
                'message' => "Type d'intervention introuvable !",
            ];
            
            
            return $this->response($rep, 403);
        }

        

        
        
        
        // Enregistrer le sinistre
        $sinistre = new Sinistre();
        $source_data = empty($data["source"]["sourceid"]) ? $data["source"]["id"] : $data["source"]["sourceid"];
        if($source_data){
            $source = $this->em->getRepository(Source::class)
            ->find($source_data);
            $sinistre->setSource($source);
        }
        $sinistre->setSinistrecontact1($data['sinistrecontact1']);
        $sinistre->setSinistrecontact2($data['sinistrecontact2']);
        if(isset($data['sinistredate']))$sinistre->setSinistredate(new DateTimeImmutable($data['sinistredate'], new DateTimeZone('Africa/Abidjan')));
        else $sinistre->setSinistredate(new DateTimeImmutable('now', new DateTimeZone('Africa/Abidjan')));
        $sinistre->setSinistredetails($data['sinistredetails']);
        $sinistre->setSinistrenumeropolice($data['sinistrenumeropolice']);
        $sinistre->setSinistreemail($data['sinistreemail']);
        $sinistre->setSinistrenomprenoms($data['sinistrenomprenoms']);
        $sinistre->setSinistrelieu($data['sinistrelieu']);
        $sinistre->setAssurance($assurance);
        $sinistre->setSinistrestatus("en cours");
        $sinistre->setTypeintervention($typeintervention);
        $this->em->persist($sinistre);
        $this->em->flush();
        
        
        // setlocale(LC_TIME, 'fr_FR');
        $date_full = new \DateTime();
        // $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::FULL, \IntlDateFormatter::FULL, 'Africa/Abidjan');
        // $date_envoi = $formatter->format($date_full);
        // Parametres d'envoi du mail
        $password = urlencode('aU2*aVpd@YkQc_$');
        $username = urlencode("support@monartisans.com");
        $transport = Transport::fromDsn("smtp://$username:$password@mail71.lwspanel.com:587?encryption=ssl&auth_mode=login");
        $adresses = [new Address('kevinsesse@monartisan.ci'), new Address('monartisansas@gmail.com'), 'operations@monartisan.ci', 'contact@monartisan.ci'];
        $mailer = new Mailer($transport);
        $data["sinistreassurance"]= $assurance->getAssurancelibelle();
        $data["sinistrtypeintervention"] = $typeintervention->getTypeinterventionlibelle();
        $email = (new TemplatedEmail())
            ->from('support@monartisans.com')
            ->to(...$adresses)
            ->subject('Enregistrement sinistre')
            ->context([
                'data' => $data,
                'date_envoi' => date("Y-m-d")
            ])
            ->htmlTemplate('email/email_enregistrement_sinistre.html.twig');
        
        $this->bodyRenderer->render($email);
        try {
            $mailer->send($email);
        } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $e) {
            return $this->response((array)$e, 200);
        }
        
        
        $data = array(
            'error' => false,
            'message' => "Votre déclaration d'incident a été ajouté avec succès!",
            
        );
        
        return $this->response($data, 200);
    }



    /**
     * @param Request $request
     * @param FileUploader $fileUploader
     * Fonction permettant de modifier une demande de sinistre
     * @return JsonResponse
     * @throws Exception
     */
    #[Route('/modifier/sinistre', name: 'modifier_un_sinistre', methods: ['PUT'])]
    public function updateSinistre(Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // On récupère les informations passées en paramètres
        $data = json_decode($request->getContent(), true);
        
        
        $sinistreExiste = $this->em->getRepository(Sinistre::class)
        ->find($data["id"]);

        if (!$sinistreExiste) {
            $rep = [
                'error' => true,
                'message' => "le sinistre que vous tentez de modifier n'existe pas !",
            ];
            
            
            return $this->response($rep, 403);
        }

        // ASSURANCE
        $assurance = $this->em->getRepository(Assurance::class)
        ->find($data["assurance"]["id"]);
    
        if (!$assurance) {
            $rep = [
                'error' => true,
                'message' => "Assurance introuvable !",
            ];
            
            
            return $this->response($rep, 403);
        }
        
        // TYPE INTERVENTION

        $typeintervention = $this->em->getRepository(Typeintervention::class)
        ->find($data["typeintervention"]["id"]);

        if (!$typeintervention) {
            $rep = [
                'error' => true,
                'message' => "Type d'intervention introuvable !",
            ];
            
            
            return $this->response($rep, 403);
        }

        
        
        
        // Modifier le sinistre
        
        $sinistreExiste->setSinistrecontact1($data['sinistrecontact1']);
        $sinistreExiste->setSinistrecontact2($data['sinistrecontact2']);
        if(isset($data['sinistredate']))$sinistreExiste->setSinistredate(new DateTimeImmutable($data['sinistredate'], new DateTimeZone('Africa/Abidjan')));
        else $sinistreExiste->setSinistredate(new DateTimeImmutable('now', new DateTimeZone('Africa/Abidjan')));
        $sinistreExiste->setSinistredetails($data['sinistredetails']);
        $sinistreExiste->setSinistrenumeropolice($data['sinistrenumeropolice']);
        $sinistreExiste->setSinistreemail($data['sinistreemail']);
        $sinistreExiste->setSinistrenomprenoms($data['sinistrenomprenoms']);
        $sinistreExiste->setSinistrelieu($data['sinistrelieu']);
        $sinistreExiste->setAssurance($assurance);
        // $sinistreExiste->setSinistrestatus("en cours");
        $sinistreExiste->setTypeintervention($typeintervention);
        // $this->em->persist($sinistre);
        $this->em->flush();
        
        
       
        
        
        $data = array(
            'error' => false,
            'message' => "Votre déclaration d'incident a été modifié avec succès!",
            
        );
        
        return $this->response($data, 200);
    }
    

    /**
     * @return JsonResponse
     */
    #[Route('/sinistres', name: 'recuperer_toutes_les_sinitres', methods: ['GET'])]
    public function getSinistre(Request $request): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $params = $request->query->all();
        
        if(!empty($params)){
            $sinistres = $this->em->getRepository(Sinistre::class)->findBy([$params], [],["id"=>"DESC"]);
        } else {
            $sinistres = $this->em->getRepository(Sinistre::class)
            ->findAll([],[],["id"=>"DESC"]);
        }
        
        
        $data = [
            "error" => false,
            "message" => "Liste des sinistres",
            "data" => $sinistres
        ];
        
        return $this->json( $data, 200, [], ['groups'=>'sinistre:read']);
    }


   

    /**
     * @param Request $request
     * @param FileUploader $fileUploader
     * Fonction permettant d'ajouter une demande de sinistre
     * @return JsonResponse
     * @throws Exception
     */
    #[Route('/generate/rapport/sinistre', name: 'rapport_un_sinistre', methods: ['POST'])]
    public function rapportSinistre(Request $request,Environment $twig): JsonResponse
    {
        
        // On récupère les informations passées en paramètres
        $data = json_decode($request->getContent(), true);
        
        // Enregistrer le sinistre
        $sinistre = $this->em->getRepository(Sinistre::class)
        ->find($data['id']);
        if (!$sinistre) {
            $rep = [
                'error' => true,
                'message' => "Assurance introuvable !",
            ];
            
            
            return $this->response($rep, 403);
        }
        $sinistre->setSinistreinterventiondiagnostic($data['sinistreinterventiondiagnostic']);
        $sinistre->setSinistreinterventionsolution($data['sinistreinterventionsolution']);
        $sinistre->setSinistreinterventiontravailfait($data['sinistreinterventiontravailfait']);
        $sinistre->setSinistreinterventiontravailrestant($data['sinistreinterventiontravailrestant']);
        
        $this->em->flush();
        
        // $genratePdf->generate();
        
        
        
        $html = $twig->render('pdf/rapport_sinitres-pdf.html.twig', [
            'sinitre' => [
                "nom" => $sinistre->getSinistrenomprenoms(),
                "prenoms"=>$sinistre->getSinistrenomprenoms(),
                "assurance"=>$sinistre->getAssurance()->getAssurancelibelle(),
                "diagnostic"=>$sinistre->getSinistreinterventiondiagnostic(),
                "solution"=>$sinistre->getSinistreinterventionsolution(),
                "travail_fait"=>$sinistre->getSinistreinterventiontravailfait(),
                "travail_restant"=>$sinistre->getSinistreinterventiontravailrestant()
            ],
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();

        $data = [
            "error" => false,
            "message" => "Le rapport de sinistres a été ajouté avec succès",
            
        ];
    
        return $this->json( $data, 200);
       
    }

    /**
     * @param Request $request
     * @param Environment $twig
     * @param Integer $id
     * Fonction permettant de generer un rapport de sinistre
     * @return JsonResponse
     */
    #[Route('/rapport/sinistre/{id}', name: 'generer_rapport_sinitre', methods: ['GET'])]
    public function getRapportSinistre(Request $request, Environment $twig, $id): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $sinistre = $this->em->getRepository(Sinistre::class)
        ->find($id);
        
        $html = $twig->render('pdf/rapport_sinitres-pdf.html.twig', [
            'sinitre' => [
                "nom" => $sinistre->getSinistrenomprenoms(),
                "prenoms"=>$sinistre->getSinistrenomprenoms(),
                "assurance"=>$sinistre->getAssurance()->getAssurancelibelle(),
                "assurance"=>$sinistre->getAssurance()->getAssurancelibelle(),
                "diagnostic"=>$sinistre->getSinistreinterventiondiagnostic(),
                "solution"=>$sinistre->getSinistreinterventionsolution(),
                "travail_fait"=>$sinistre->getSinistreinterventiontravailfait(),
                "travail_restant"=>$sinistre->getSinistreinterventiontravailrestant()
            ],
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();

        
        
       return  $this->response([$dompdf->stream()], 200, ['Content-Type' => 'application/pdf']);
        
    }



    /**
     * @param EntityManagerInterface $entityManager
     * @param Request $request
     * @return JsonResponse
     *  Modifier statut d'une reservation
     * @throws TransportExceptionInterface
     */
    #[Route('/sinistre/status/done/{id}', name: 'terminer_statut_sinistre', methods: ['PUT'])]
    public function statusDone(EntityManagerInterface $entityManager, Request $request,$id): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        // $data = json_decode($request->getContent(), true);
        
        
        
        
        
        
        $sinistre = $entityManager
            ->getRepository(Sinistre::class)
            ->find($id);
        
        // La demande de réservation n'existe pas
        
        
        $sinistre->setSinistrestatus("Terminé");
        
        
        $entityManager->flush();
        
        // setlocale(LC_TIME, 'fr_FR');
        // $date_full = new \DateTime();
        // $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::FULL, \IntlDateFormatter::FULL, 'Africa/Abidjan');
        // $date_envoi = $formatter->format($date_full);
        // // Parametres d'envoi du mail
        // $password = urlencode('xN5$2q_uyz_ruNa');
        // $username = urlencode("support@monartisans.com");
        // $transport = Transport::fromDsn("smtp://$username:$password@mail71.lwspanel.com:587?encryption=ssl&auth_mode=login");
        
        // $mailer = new Mailer($transport);
        // $email = (new TemplatedEmail())
        //     ->from('support@monartisans.com')
        //     ->to(new Address($reservation->getUtilisateur()->getEmail()))
        //     ->subject('🧑🏾‍🔧 Statut Demande de reservation')
        //     ->context([
        //         'data' => $reservation,
        //         'date_envoi' => $date_envoi
        //     ])
        //     ->htmlTemplate('emails/statut_demande_devis.html.twig');
        
        // $this->bodyRenderer->render($email);
        // try {
        //     $mailer->send($email);
        // } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $e) {
        //     return $this->response((array)$e, 200);
        // }
        
        $data = array(
            'error' => false,
            'message' => "Le statut du sinistre a été modifié avec succès"
        );
        
        return $this->response($data, 200);
    }

    /**
     * @param EntityManagerInterface $entityManager
     * @param Request $request
     * @return JsonResponse
     *  Modifier statut d'une reservation
     * @throws TransportExceptionInterface
     */
    #[Route('/sinistre/status/cancel/{id}', name: 'annuler_statut_sinistre', methods: ['PUT'])]
    public function statusCancel(EntityManagerInterface $entityManager, Request $request,$id): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        // $data = json_decode($request->getContent(), true);
        
        
        $sinistre = $entityManager
            ->getRepository(Sinistre::class)
            ->find($id);
        
        // La demande de réservation n'existe pas
       
        
        $sinistre->setSinistrestatus("Annulé");
        
        
        $entityManager->flush();
        
        // setlocale(LC_TIME, 'fr_FR');
        // $date_full = new \DateTime();
        // $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::FULL, \IntlDateFormatter::FULL, 'Africa/Abidjan');
        // $date_envoi = $formatter->format($date_full);
        // // Parametres d'envoi du mail
        // $password = urlencode('xN5$2q_uyz_ruNa');
        // $username = urlencode("support@monartisans.com");
        // $transport = Transport::fromDsn("smtp://$username:$password@mail71.lwspanel.com:587?encryption=ssl&auth_mode=login");
        
        // $mailer = new Mailer($transport);
        // $email = (new TemplatedEmail())
        //     ->from('support@monartisans.com')
        //     ->to(new Address($reservation->getUtilisateur()->getEmail()))
        //     ->subject('🧑🏾‍🔧 Statut Demande de reservation')
        //     ->context([
        //         'data' => $reservation,
        //         'date_envoi' => $date_envoi
        //     ])
        //     ->htmlTemplate('emails/statut_demande_devis.html.twig');
        
        // $this->bodyRenderer->render($email);
        // try {
        //     $mailer->send($email);
        // } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $e) {
        //     return $this->response((array)$e, 200);
        // }
        
        $data = array(
            'error' => false,
            'message' => "Le statut du sinistre a été modifié avec succès"
        );
        
        return $this->response($data, 200);
    }

    /**
     * @param EntityManagerInterface $entityManager
     * @param Request $request
     * @return JsonResponse
     *  Modifier statut d'une reservation
     * @throws TransportExceptionInterface
     */
    #[Route('/sinistre/status/attente/{id}', name: 'en_attente_statut_sinistre', methods: ['PUT'])]
    public function statusOnGoing(EntityManagerInterface $entityManager, Request $request,$id): JsonResponse
    {
        // $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        // $data = json_decode($request->getContent(), true);
        
        
        // Des données requises sont manquantes !
        
        
        
        
        $sinistre = $entityManager
            ->getRepository(Sinistre::class)
            ->find($id);
        
        
        
        $sinistre->setSinistrestatus("En cours");
        
        
        $entityManager->flush();
        
        // setlocale(LC_TIME, 'fr_FR');
        // $date_full = new \DateTime();
        // $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::FULL, \IntlDateFormatter::FULL, 'Africa/Abidjan');
        // $date_envoi = $formatter->format($date_full);
        // // Parametres d'envoi du mail
        // $password = urlencode('xN5$2q_uyz_ruNa');
        // $username = urlencode("support@monartisans.com");
        // $transport = Transport::fromDsn("smtp://$username:$password@mail71.lwspanel.com:587?encryption=ssl&auth_mode=login");
        
        // $mailer = new Mailer($transport);
        // $email = (new TemplatedEmail())
        //     ->from('support@monartisans.com')
        //     ->to(new Address($reservation->getUtilisateur()->getEmail()))
        //     ->subject('🧑🏾‍🔧 Statut Demande de reservation')
        //     ->context([
        //         'data' => $reservation,
        //         'date_envoi' => $date_envoi
        //     ])
        //     ->htmlTemplate('emails/statut_demande_devis.html.twig');
        
        // $this->bodyRenderer->render($email);
        // try {
        //     $mailer->send($email);
        // } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $e) {
        //     return $this->response((array)$e, 200);
        // }
        
        $data = array(
            'error' => false,
            'message' => "Le statut du sinistre a été modifié avec succès"
        );
        
        return $this->response($data, 200);
    }
    


 
}
