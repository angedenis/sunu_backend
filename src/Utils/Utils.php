<?php

namespace App\Utils;

use Symfony\Component\HttpFoundation\Response;
use DateTime;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use function PHPUnit\Framework\throwException;


class Utils
{
    const API_KEY = "DFVrvbqLdCZIO2jbG7bjXrWizZEGRuAqKaV";
    
    /**
     * @param HttpClientInterface $client
     * @param $message
     * @param $otp
     * @param $indicatif_tel
     * @param $numero_tel
     * @return void
     * @throws TransportExceptionInterface
     */
    public static function sendSMSTwilio(HttpClientInterface $client, $otp, $message, $indicatif_tel, $numero_tel): void
    {
        // Data to be sent in the POST request
        $postData = [
            'message' => !empty($message) ? $message : 'Le code pour confirmer votre numero de telephone est le ' . $otp . '. Il expire dans 15min',
            'recipient' => '+' . $indicatif_tel . $numero_tel,
            'sender_id' => 'WaSendy',
            'type' => 'plain'
        ];
        
        $response = $client->request(
            'POST',
            'https://backend.monartisan.ci/public/api/v1/user/sms/send',
            [
                'body' => $postData,
                'headers' => [
                    'Content-Type' => 'multipart/form-data',
                ],
            ]
        );
        
        try {
            $response->getContent();
        } catch (ClientExceptionInterface | RedirectionExceptionInterface | ServerExceptionInterface | TransportExceptionInterface $e) {
            throwException($e);
        }
    }
    
    
    /**
     * @param HttpClientInterface $client
     * @param $message
     * @param $otp
     * @param $indicatif_tel
     * @param $numero_tel
     * @return void
     * @throws TransportExceptionInterface
     */
    public static function sendSMSMTN(HttpClientInterface $client, $otp, $message, $indicatif_tel, $numero_tel): void
    {
        // Data to be sent in the POST request
        $postData = [
            'content' => !empty($message) ? $message : 'Le code pour confirmer votre numero de telephone est le ' . $otp . '. Il expire dans 15min',
            'recipients' => [$indicatif_tel . $numero_tel],
            'sender' => 'MON ARTISAN',
            'dlrUrl' => ''
        ];
        
        $response = $client->request(
            'POST', 'https://api.smscloud.ci/v1/campaigns',
            [
                'json' => $postData,
                'headers' => [
                    'Authorization: Bearer '.self::API_KEY,
                    'Accept' => 'application/json'
                ],
            ]
        );
        
        try {
            $response->getContent();
        } catch (ClientExceptionInterface | RedirectionExceptionInterface | ServerExceptionInterface | TransportExceptionInterface $e) {
            throwException($e);
        }
    }
    
    
    /**
     * @param string $otp
     * @param string $message
     * @param string $indicatif_tel
     * @param string $numero_tel
     */
    public static function sendSMSTwilioCurl(string $otp, string $message, string $indicatif_tel, string $numero_tel): void
    {
        $postData = [
            'message' => !empty($message) ? $message : 'Le code pour confirmer votre numero de telephone est le ' . $otp . '. Il expire dans 15min',
            'recipient' => '+' . $indicatif_tel . $numero_tel,
            'sender_id' => 'WaSendy',
            'type' => 'plain'
        ];
        
        $url = 'https://backend.monartisan.ci/public/api/v1/user/sms/send';
        $headers = ['Content-Type: multipart/form-data'];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        
        // Handle the response as needed
        // For example, log the response or check for errors
        curl_close($ch);
    }
    
    /**
     * @param string $otp
     * @param string $message
     * @param string $indicatif_tel
     * @param string $numero_tel
     */
    public static function sendSMSMTNCurl(string $otp, string $message, string $indicatif_tel, string $numero_tel): void
    {
        $postData = [
            'content' => !empty($message) ? $message : 'Le code pour confirmer votre numero de telephone est le ' . $otp . '. Il expire dans 15min',
            'recipients' => [$indicatif_tel . $numero_tel],
            'sender' => 'MON ARTISAN',
            'dlrUrl' => ''
        ];
        
        $url = 'https://api.smscloud.ci/v1/campaigns';
        $headers = [
            'Authorization: Bearer ' . self::API_KEY,
            'Content-Type: application/json',
            'cache-control: no-cache'
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        
        // Handle the response as needed
        // For example, log the response or check for errors
        curl_close($ch);
    }
    
    
    /**
     * @param array $elements
     * @param array $required_values
     * @return array|void
     */
    public static function checkNotEmpty(array $elements = [], array $required_values = [])
    {
        $all = [];
        
        if (count($required_values) >= 1) {
            
            foreach ($required_values as $value) {
                
                if (isset($elements[$value])) {
                    
                    if (empty($elements[$value])) {
                        $error = ['message' => sprintf('Champ requis non renseigné : %s ', $value), 'error' => true];
                        $all[] = $error;
                    }
                    
                } else {
                    
                    $error = ['message' => sprintf('Champ réquis manquant dans le payload  : %s ', $value), 'error' => true];
                    $all[] = $error;
                }
            }
            
        } else {
            
            foreach ($elements as $key => $element) {
                
                if (empty($element)) {
                    $error = ['message' => sprintf('Champ non renseigné : %s ', $key), 'error' => true];
                    $all[] = $error;
                }
            }
        }
        
        if (count($all) > 0) {
            return self::responseSuccess("Paramètre requis manquant", Response::HTTP_UNPROCESSABLE_ENTITY, errors: array_merge($all));
        }
    }
    
    
    /**
     * @param string $message
     * @param int $status
     * @param array $data
     * @param array $errors
     * @return array
     */
    public static function responseSuccess(string $message, int $status, array $data = [], array $errors = []): array
    {
        return [
            "message" => $message == "" ? Response::$statusTexts['200']  : $message,
            "status_code" => $status,
            "data" => $data,
            "errors" => $errors
        ];
    }
    
    
    /**
     * @param \Symfony\Component\HttpClient\Exception\TransportException|\Exception|\Throwable|TransportExceptionInterface $e
     * @return array
     */
    public static function handleException(\Symfony\Component\HttpClient\Exception\TransportException | \Exception | \Throwable | TransportExceptionInterface $e): array
    {
        if ($e->getCode() == 400) {
            return self::responseSuccess(message: "Rêquete invalide", status: $e->getCode(), errors: $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 401) {
            return self::responseSuccess(message: "Non autorisé", status: $e->getCode(), errors: $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 422) {
            return self::responseSuccess(message: "Entités non traitables", status: $e?->getCode(), errors: $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 403) {
            return self::responseSuccess(message: "Action proscrite", status: $e->getCode(), errors: $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 404) {
            return self::responseSuccess(message: "Introuvable", status: $e->getCode(), errors: $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 405) {
            return self::responseSuccess("Vérifier le Verbe HTTP", 405, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 406) {
            return self::responseSuccess("Pas acceptable", 406, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 409) {
            return self::responseSuccess("Erreur de concordance", 409, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 413) {
            return self::responseSuccess("L'entité demandée est trop grande", 413, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 415) {
            return self::responseSuccess("L'entité demandée est trop volumineuse", 415, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 429) {
            return self::responseSuccess("Limite du nombre de requêtes atteinte", 429, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 503) {
            return self::responseSuccess("Service indisponible", 503, $e->getMessage() ?? []);
        }
        
        if ($e->getCode() == 503) {
            return self::responseSuccess("Service Indisponible", 503, $e->getMessage() ?? []);
        }
        
        return self::responseSuccess(message: $e->getMessage(), status: $e?->getCode() ?? "");
    }
    
    
    /**
     * @param $response
     * @param $message
     * @param $options
     * @param $type
     * @param $need
     * @return array
     */
    public static function handleResponse($response, $message, $options = null, $type = null, $need = null): array
    {
        
        if ($response->getStatusCode() == Response::HTTP_OK || $response->getStatusCode() ==  Response::HTTP_CREATED) {
            
            $result = $type == "guzzle" ? json_decode($response->getBody()->getContents(), true) : json_decode($response->getContent(), true);
            $filesystem = new Filesystem();
            $date = (new DateTime())->format('Ymd-his');
            
            if (!empty($options)) {
                $filename = $date .'-'. $options ;
            } else {
                $filename =  $date;
            }
            
            // If result is list
            if (isset($result[0]) && (!empty($need))) {
                
                $array = [];
                foreach ($result as $resultItem) {
                    
                    if (is_array($need)) {
                        
                        foreach ($need as $item) {
                            $data[$item] = $resultItem[$item];
                        }
                        
                        $result = $data;
                        $array[] = $result;
                    } else {
                        
                        $result = $result[$need];
                    }
                }
                
                $result = $array;
                
            } else {
                
                // if is single
                if (!empty($need)) {
                    
                    if (is_array($need)) {
                        
                        foreach ($need as $item) {
                            $data[$item] = $result[$item];
                        }
                        
                        $result = $data;
                    } else {
                        
                        $result = $result[$need];
                    }
                }
            }
            
            $filesystem->dumpFile("result_files/$filename.txt", $type != "guzzle" ?  $response->getContent() : $response->getBody());
            
            return self::responseSuccess($message, 200, data: $result ?? []);
        }
        
        $errors = json_decode($response->getContent(false), true);
        
        if ($response->getStatusCode() == 401) {
            return self::responseSuccess("Non Autorisé", 401, errors: $errors ?? []);
        }
        
        if ($response->getStatusCode() == 400) {
            return self::responseSuccess("Rêquete invalide", 400, errors: $errors ?? []);
        }
        
        if ($response->getStatusCode() == 403) {
            return self::responseSuccess("Action proscrite", 403, errors: $errors ?? []);
        }
        
        if ($response->getStatusCode() == 404) {
            return self::responseSuccess("Introuvable", 404, errors: $errors ?? []);
        }
        
        if ($response->getStatusCode() == 500) {
            return self::responseSuccess("Erreur interne", 500, $errors ?? []);
        }
        
        if ($response->getStatusCode() == 405) {
            return self::responseSuccess("Vérifier le Verbe HTTP", 405, $errors ?? []);
        }
        
        if ($response->getStatusCode() == 409) {
            return self::responseSuccess("Erreur de concordance", 409, $errors ?? []);
        }
        
        if ($response->getStatusCode() == 429) {
            return self::responseSuccess("Limite du nombre de requêtes atteinte", 429, $errors ?? []);
        }
        
        if ($response->getCode() == 406) {
            return self::responseSuccess("Pas acceptable", 406, $errors ?? []);
        }
        
        if ($response->getCode() == 413) {
            return self::responseSuccess("L'entité demandée est trop grande", 413, $errors ?? []);
        }
        
        if ($response->getCode() == 503) {
            return self::responseSuccess("Service indisponible", 503, $errors ?? []);
        }
        
        if ($response->getCode() == 415) {
            return self::responseSuccess("L'entité demandée est trop volumineuse", 415, $errors ?? []);
        }
        
        if ($response->getCode() == 422) {
            return self::responseSuccess("Entités non traitables", 422, $errors ?? []);
        }
        
        if ($response->getCode() == 429) {
            return self::responseSuccess("Limite du nombre de requêtes atteinte", 429, $errors ?? []);
        }
        
        if ($response->getCode() == 503) {
            return self::responseSuccess("Service Indisponible", 503, $errors ?? []);
        }
        
        return self::responseSuccess("Erreur inconnue", $response->getStatusCode(), errors: $errors ?? []);
    }
    
    
    /**
     * @param $montant
     * @return float|int
     */
    public static function arrondirAuMultipleDe5($montant): float|int
    {
        // Arrondir le montant au multiple de 5 le plus proche
        return (int) round($montant / 5) * 5;
    }
    
    /**
     * @var array|string[]
     */
    public static array $cinetpay = [
        "initialize" => "/v2/payment",
        "login" => "/v1/auth/login",
        "status_transaction" => "/v2/payment/check",
        "balance" => "/v1/transfer/check/balance",
        "add_contact" => "/v1/transfer/contact",
        "transfer_contact" => "/v1/transfer/contact",
        "money_send_contact" => "/v1/transfer/money/send/contact",
        "check_money" => "/v1/transfer/check/money"
    ];
    
}
