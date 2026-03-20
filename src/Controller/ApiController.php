<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Service\Attribute\SubscribedService;

class ApiController extends AbstractController
{
    /**
     * @var integer HTTP code - 200 (OK) by default
     */
    protected int $statusCode = 200;
    
    /**
     * Vérifier le statut d'un utilisateur
     * @return array
     */
    public function checkStatusAdmin(): array
    {
        // returns your Utilisateurs object, or null if the admin is not authenticated
        // use inline documentation to tell your editor your exact Admin class
        /** @var \App\Entity\Utilisateurs $admin */
        $admin = $this->getUser();
        
        if (!$admin->isStatut()) {
            
            return array(
                'code' => 401,
                'message' => "Votre compte est inactif !"
            );
        }
        
        return array(
            'code' => 200,
            'message' => "Votre compte est actif !"
        );
    }
    
    
    /**
     * Gets the value of statusCode.
     *
     * @return integer
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
    
    /**
     * Sets the value of statusCode.
     *
     * @param integer $statusCode the code
     *
     * @return self
     */
    protected function setStatusCode($statusCode): static
    {
        $this->statusCode = $statusCode;
        
        return $this;
    }
    
    /**
     * Returns a JSON response
     *
     * @param array $data
     * @param $statusCode
     * @param array $headers
     *
     * @return JsonResponse
     */
    public function response(array $data, $statusCode, array $headers = []): JsonResponse
    {
        return new JsonResponse($data, $statusCode, $headers);
    }
    
    /**
     * Sets an error message and returns a JSON response
     *
     * @param string $message
     * @param array $headers
     * @return JsonResponse
     */
    public function respondWithErrors(string $message, array $headers = []): JsonResponse
    {
        $data = [
            'code' => $this->getStatusCode(),
            'message' => $message,
        ];
        
        return new JsonResponse($data, $this->getStatusCode(), $headers);
    }
    
    /**
     * Sets an error message and returns a JSON response
     *
     * @param string $message
     * @param array $headers
     * @return JsonResponse
     */
    public function respondWithSuccess(string $message, array $headers = []): JsonResponse
    {
        $data = [
            'code' => $this->getStatusCode(),
            'message' => $message,
        ];
        
        return new JsonResponse($data, $this->getStatusCode(), $headers);
    }
    
    /**
     * Returns a 401 Unauthorized http response
     *
     * @param string $message
     *
     * @return JsonResponse
     */
    public function respondUnauthorized(string $message = 'Not authorized!'): JsonResponse
    {
        return $this->setStatusCode(401)->respondWithErrors($message);
    }
    
    /**
     * Returns a 422 Unprocessable Entity
     *
     * @param string $message
     *
     * @return JsonResponse
     */
    public function respondValidationError(string $message = 'Validation message'): JsonResponse
    {
        return $this->setStatusCode(422)->respondWithErrors($message);
    }
    
    /**
     * Returns a 404 Not Found
     *
     * @param string $message
     *
     * @return JsonResponse
     */
    public function respondNotFound(string $message = 'Not found!'): JsonResponse
    {
        return $this->setStatusCode(404)->respondWithErrors($message);
    }
    
    /**
     * Returns a 201 Created
     *
     * @param array $data
     *
     * @return JsonResponse
     */
    public function respondCreated(array $data = []): JsonResponse
    {
        return $this->setStatusCode(201)->response($data, 201);
    }
    
    // this method allows us to accept JSON payloads in POST requests
    // since Symfony 4 doesn’t handle that automatically:
    protected function transformJsonBody(Request $request): Request
    {
        
        $data = json_decode($request->getContent(), true);
        
        if ($data === null) {
            return $request;
        }
        
        $request->request->replace($data);
        
        return $request;
    }
    
}
