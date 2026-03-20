<?php

namespace App\Controller\Utilisateur;

use App\Controller\ApiController;
use App\Entity\Role;
use App\Entity\Utilisateur;
use App\Utils\Utils;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\BodyRendererInterface;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;

#[AsController]
class UtilisateurController extends ApiController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordEncoder,
        private readonly HttpClientInterface         $client,
        private readonly BodyRendererInterface       $bodyRenderer,
        private readonly Security                    $security
    )
    {
    }
    
    
    #[Route('user_connected', name: 'recuperer_l_utilisateur_connecte_avec_le_token', methods: ['GET'])]
    public function user(): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        // returns your Utilisateurs object, or null if the admin is not authenticated
        // use inline documentation to tell your editor your exact Admin class
        /** @var Utilisateurs $user */
        $user = $this->getUser();
        
       
        
        if ($user->isEstBloque()) {
            
            $rep = [
                'error' => true,
                'message' => "Votre compte est bloqué !"
            ];
            
            return $this->response($rep, 403);
        }
        
        $rep = [
            'error' => false,
            'data' => $user
        ];
        
        return $this->json($rep, 200, [], ['groups' => 'utilisateur:read']);
    }
    
    /**
     * @param Request $request
     * @param EntityManagerInterface $entityManager
     * @return JsonResponse
     *
     * Fonction permettant de creer un ADMINISTRATEUR (ROLE_ADMIN)
     */
    #[Route('/utilisateurs/ajout', name: 'creer_un_utilisateur', methods: ['POST'])]
    public function addUtilisateur(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {

        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $data = json_decode($request->getContent(), true);
        $errors = Utils::checkNotEmpty(
            $data,
            required_values: [
                "utilisateuremail",
                "utilisateurpassword",
                "role",
            ]
        );
        
        // Des données requises sont manquantes !
        if ($errors) {
            return $this->json($errors, 422);
        }
        
        // Vérifions que le profil existe
        $dataRole = $entityManager
            ->getRepository(Role::class)
            ->find((int)$data['role']);
        
        if (!$dataRole) {
            $rep = [
                'error' => true,
                'message' => "Ce profil n'existe pas !",
            ];
            
            return $this->response($rep, 404);
        }
        
        // Vérifions que l'e-mail est unique
        // $repository = $entityManager->getRepository(Utilisateur::class);
        // $utilsateurExist = $repository->findOneBy(
        //     [
        //         'utilisateuremail' => $data['email']
        //     ]
        // );
        
        // if (!empty($utilsateurExist)) {
            
        //     $rep = array(
        //         'error' => true,
        //         'message' => "Ce compte existe déjà !"
        //     );
            
        //     return $this->response($rep, 403);
        // }
        
        $utilisateur = new Utilisateur();
        $utilisateur->setUtilisateurnom($data['utilisateurnom']);
        $utilisateur->setUtilisateurprenoms($data['utilisateurprenoms']);
        $utilisateur->setUtilisateuremail($data['utilisateuremail']);
        $utilisateur->setUtilisateurcontact1($data['utilisateurcontact1']);
        $utilisateur->setRole($dataRole);
        $utilisateur->setRoles(['ROLE_ADMIN']);
        $utilisateur->setPassword($this->passwordEncoder->hashPassword($utilisateur, $data['utilisateurpassword']));
        $entityManager->persist($utilisateur);
        $entityManager->flush();
        
        $data = array(
            'error' => false,
            'message' => sprintf("L'utilisateur a été créé avec succès !")
        );
        
        return $this->response($data, 200);
    }
    
    /**
     * @return JsonResponse
     */
    #[Route('/utilisateur/getAll', name: 'recuperer_toutes_les_utilisateurs', methods: ['GET'])]
    public function getListesUtilisateurs(EntityManagerInterface $entityManager): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $types = $entityManager->getRepository(Utilisateur::class)
            ->findAll();
        
        $data = [
            "error" => false,
            "message" => "Liste des utilisateurs",
            "data" => $types
        ];
        
        return $this->json( $data, 200, [], ['groups'=>'utilisateur:read']);
    }
    
    
    
}
