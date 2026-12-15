<?php
 defined('BASEPATH') OR exit('No direct script access allowed');
class Whatsappmessages {
	private $CI;

   function __construct() {
       $this->CI =& get_instance();      
   }

  public function SendWhatsAppMessage($params = null)
    {	
    $WhatsappApiToken = WHATSAPP_API_TOKEN; 
	$WhatsappApiUrl = WHATSAPP_API_URL;	
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => $WhatsappApiUrl,
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'POST',
	CURLOPT_POSTFIELDS =>json_encode($params),
	CURLOPT_HTTPHEADER => array(
	'Authorization: Bearer '.$WhatsappApiToken,
	'Content-Type: application/json'
	),
	));
	$response = curl_exec($curl);
	curl_close($curl);
	//echo $response; 
    }
	
	 //WhatsApp Message send With Image and text
 public function SendWhatsAppMessageWithImage($params = null)
    {	
      $WhatsappApiToken = WHATSAPP_API_TOKEN; 
	  $WhatsappApiUrl = WHATSAPP_API_URL;
	  $curl = curl_init();
	  curl_setopt_array($curl, array(
	  CURLOPT_URL => $WhatsappApiUrl,
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS =>json_encode($params),
	  CURLOPT_HTTPHEADER => array(
		'content-type: application/json',
		'Authorization: Bearer '.$WhatsappApiToken
	  ),
    ));

  $response = curl_exec($curl);
  curl_close($curl);
  //echo $response; 
 }
 
 public  function SendWhatsAppInvoiceMessage($phone, $campaignname, $params)
 {
	  $url = WHATSAPP_NEW_API_URL;
	  $apiKey = WHATSAPP_NEW_API_TOKEN;
	  $userName = "Jeena Sikho Lifecare Ltd";
	  $campaignName = $campaignname;
	  $source = 'new-landing-page form';
	 
		$templateParams =$params;
	  
		$postfields = [
		  "apiKey" => $apiKey,
		  "campaignName" => $campaignName,
		  "destination" => $phone,
		  "userName" => $userName,
		  "templateParams" => $templateParams
	  ];
		/*Log::info($postfields);*/
	  $curl = curl_init();
	  
		  curl_setopt_array($curl, array(
		  CURLOPT_URL => $url,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS => json_encode($postfields),
		  CURLOPT_HTTPHEADER => array(
			  'Content-Type: application/json'
		  ),
	  ));
	  $response = curl_exec($curl);
	  
	  curl_close($curl);
 }
 public function SendWhatsAppMessageWithImagePayu($params)
{
    // Inject apiKey into body (MANDATORY)
    $params['apiKey'] = WHATSAPP_NEW_API_TOKEN;

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => WHATSAPP_NEW_API_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($params),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        echo json_encode([
            'status' => false,
            'message' => curl_error($curl)
        ]);
        curl_close($curl);
        return;
    }

    curl_close($curl);

   // echo $response;
   // die;
}

}
?>