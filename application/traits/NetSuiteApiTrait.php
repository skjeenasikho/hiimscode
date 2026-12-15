<?php

defined('BASEPATH') OR exit('No direct script access allowed');
trait NetSuiteApiTrait
{
    private $baseUrl        = 'https://12033902-sb2.restlets.api.netsuite.com'; 
    private $consumerKey    = 'b968cf4d36b4c62aad84a8331f4d09dbd46742dbd7e77c0dbbe2b92085a4ab8e'; 
    private $consumerSecret = '79b1dba364d2308939c49c5b17ec86a94c3691e859f190e05215e9b7cb2a56c8'; 
    private $token          = 'afc18b71b861701f5c61decafad21f0373db38717d44309cb58516f17f8ad276'; 
    private $tokenSecret    = '1e1583bc12f9558bad12d2cee80a872754dd1531096bf1909ac8b485d68e37bb'; 
    private $realm          = '12033902_SB2'; 

    public function callNetSuiteApi($script, $deploy, $data = [], $authorization = null){
        $baseUrl = $this->baseUrl;
        $url = "{$baseUrl}/app/site/hosting/restlet.nl";
        $query = http_build_query([
            'script' => $script,
            'deploy' => $deploy
        ]);
        $requestUrl = $url . "?{$query}";
        // Agar authorization pass nahi hua to auto generate karo
        if (!$authorization) {
            $authorization = $this->generateOAuthHeader($url, $script, $deploy);
        }
        $headers = [
            'Prefer' => 'transient',
            'Content-Type' => 'application/json',
            'Authorization' => $authorization
        ];
        return $this->sendRequest($requestUrl, $headers, $data);
    }

    private function generateOAuthHeader($url, $script, $deploy){
        $consumerKey    = $this->consumer_key;
        $consumerSecret = $this->consumer_secret;
        $token          = $this->token;
        $tokenSecret    = $this->token_secret;
        $realm          = $this->realm;

        $nonce = bin2hex(random_bytes(10));
        $timestamp = time();

        $params = [
            'oauth_consumer_key' => $consumerKey,
            'oauth_token' => $token,
            'oauth_signature_method' => 'HMAC-SHA256',
            'oauth_timestamp' => $timestamp,
            'oauth_nonce' => $nonce,
            'oauth_version' => '1.0',

            // IMPORTANT: Restlet params bhi include honge
            'script' => $script,
            'deploy' => $deploy
        ];

        ksort($params);

        $baseString = "POST&" . rawurlencode($url) . "&" .
            rawurlencode(http_build_query($params, '', '&', PHP_QUERY_RFC3986));

        $signingKey = rawurlencode($consumerSecret) . '&' . rawurlencode($tokenSecret);

        $signature = base64_encode(hash_hmac('sha256', $baseString, $signingKey, true));

        $oauth = [
            'realm' => $realm,
            'oauth_consumer_key' => $consumerKey,
            'oauth_token' => $token,
            'oauth_signature_method' => 'HMAC-SHA256',
            'oauth_timestamp' => $timestamp,
            'oauth_nonce' => $nonce,
            'oauth_version' => '1.0',
            'oauth_signature' => $signature
        ];

        $header = 'OAuth ';
        $values = [];

        foreach ($oauth as $key => $value) {
            $values[] = $key . '="' . rawurlencode($value) . '"';
        }

        return $header . implode(',', $values);
    }


    private function generateNonce($length = 20){
        return bin2hex(random_bytes($length / 2));
    }

    function sendRequest($requestUrl, $headers, $data){
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $requestUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 120);
            $formattedHeaders = [];
            foreach ($headers as $key => $value) {
                $formattedHeaders[] = $key . ': ' . $value;
            }
            curl_setopt($ch, CURLOPT_HTTPHEADER, $formattedHeaders);
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                throw new Exception(curl_error($ch));
            }
            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return [
                'status'   => $statusCode,
                'response' => json_decode($response, true),
                'raw'      => $response
            ];
        } catch (Exception $e) {
            return [
                'status'   => 500,
                'response' => null,
                'raw'      => $e->getMessage()
            ];
        }
    }
}