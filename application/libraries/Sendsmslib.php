<?php
 defined('BASEPATH') OR exit('No direct script access allowed');
class Sendsmslib {
	private $CI;

   function __construct() {
       $this->CI =& get_instance();
       $this->CI->load->database();	
   }
/*
 public function sendSmsHiims($mobile = null , $message = null, $tempId = null, $sender = null)
    {	
        $SMS_URL = SMS_LIVE_URL;
		$SMS_USERNAME = SMS_USERNAME_LIVE;
		$SMS_PASSWORD = SMS_PASSWORD_LIVE;
		$SMS_TYPE = SMS_TYPE_LIVE;
		//$SMS_SENDER = SMS_SENDER_LIVE;					
		$peId=1001523970180458628;			
		$post = ['username'=>$SMS_USERNAME,'password'=>$SMS_PASSWORD,'type'=>'UNICODE','sender'=>$sender,'mobile'=>$mobile,'message'=>$message,'peId'=>$peId,'tempId'=>$tempId];		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$SMS_URL);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
		$response = curl_exec($ch);
		$result = json_decode($response);
		 curl_close($ch);  // Close the connection 											
		 return $result; 
    }
 */   
    public function sendSmsHiims($mobile = null , $message = null, $tempId = null, $sender = null)
    {	
          $SMSURL = SMARTPING_SMS_URL;
	      $post = [
               'unicode' => true,
               'dltContentId' => $tempId,
               'from' => $sender,
               'to' => $mobile,
               'text' => $message,
             ];
            $ch = curl_init();
            // Set cURL options
            curl_setopt($ch, CURLOPT_URL, $SMSURL);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            //Check for cURL errors
            curl_close($ch);
            return $response;  
    }


}
?>