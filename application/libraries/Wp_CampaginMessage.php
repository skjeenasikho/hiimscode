<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
/*

    Example How to use this library 
    $response = Wp_CampaginMessage::sendMessage([   
        'campaignName' => 'templateName', 
        'destination' => 'mobile', 
        'templateParams' =>  [ templateParams ]  
    ]);

*/
class Wp_CampaginMessage {

    private static $ApiKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjY2OTlmZGVjNjcwNTViMDZkYmI1MjRhNyIsIm5hbWUiOiJKZWVuYSBTaWtobyBMaWZlY2FyZSBMdGQiLCJhcHBOYW1lIjoiQWlTZW5zeSIsImNsaWVudElkIjoiNjY5OWZiZjIwODVhYmIwNmRkMjdmMDllIiwiYWN0aXZlUGxhbiI6IlBST19NT05USExZIiwiaWF0IjoxNzkxNzkyNjc1fQ.gCwYT-5cWuV2aSEa4X7xQFZcPGl87EKVC0JHNHQAlJ4';
    private static $ApiKey2 = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjY2Y2MxZDA1MjI3ODU5MGI3NmRkYTZmOSIsIm5hbWUiOiJIaWlNUyAtIDgyNzA0IiwiYXBwTmFtZSI6IkFpU2Vuc3kiLCJjbGllbnRJZCI6IjY2OTlmYmYyMDg1YWJiMDZkZDI3ZjA5ZSIsImFjdGl2ZVBsYW4iOiJQUk9fTU9OVEhMWSIsImlhdCI6MTc5MzE2NDg1MH0.8Ax4YchMjMCFKRfexHor-nzgeDIp2Teu2Qb0glBCv_Q';
    private static $ApiUrl = 'https://backend.api-wa.co/campaign/smartping/api/v2';

    private static function sendMessageCurl($params){

        extract($params);    
        $curl = curl_init();
        $POSTFIELDS = [
            "apiKey" => ($campaignType == "feedback") ? self::$ApiKey2 : self::$ApiKey,
            "campaignName" => $campaignName,
            "destination" => "{$destination}",
            "userName" => "Jeena Sikho Lifecare Ltd",
            "templateParams" => array_map('strval', $templateParams),
            "source" => "new-landing-page form",
            "media" => new stdClass(),      
            "buttons" => [],
            "carouselCards" => [],
            "location" => new stdClass(),   
            "paramsFallbackValue" => [
                "FirstName" => "user"
            ]
        ];
        if(isset($buttons)){
            $POSTFIELDS['buttons'] = [
                [
                    "type" => "button",
                    "sub_type" => "url",
                    "index" => 0,
                    "parameters" => [
                        [
                            "type" => "text",
                            "text" => "TESTCODE20"
                        ]
                    ]
                ]
            ];
        }
        curl_setopt_array($curl, array(
            CURLOPT_URL => self::$ApiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($POSTFIELDS),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        self::makePostmanCurl(self::$ApiUrl, $POSTFIELDS, $response);
        return $response;
    }

    private static function smsResponse($params){

        $response = self::sendMessageCurl($params);
        $response = json_decode($response);

        if ($response == NULL || (isset($response->errorCode)) ) {
            return [
                'status' => 0,
                'message' => 'Whatsapp message not sent. Please try again.',
                'error'   => $response
            ];
        }

        return [
            'status' => 1,
            'message' => 'Whatsapp message sent successfully.',
            'response' => $response
        ];
    }

    public static function sendMessage($params){
        return self::smsResponse($params);
    }

    public static function makePostmanCurl($url, $postData, $response){
        $CI = &get_instance();
        $CI->load->helper('comman_helper');
        $json = json_encode($postData, JSON_UNESCAPED_SLASHES);
        $curl  = "curl --location '{$url}' \\\n";
        $curl .= "--header 'Content-Type: application/json' \\\n";
        $curl .= "--data '" . $json . "'";
        customLogFile(['contact_number' => $postData['destination'], 'campaign' => $postData['campaignName'], 'postmanCurl' => $curl, 'response' => $response ], 'logs/whatsapp-');
    }
}
