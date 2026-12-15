<?php
 defined('BASEPATH') OR exit('No direct script access allowed');
class Shorturl {
	private $CI;
   function __construct() {
       $this->CI =& get_instance();
       $this->CI->load->database();	
   }

  public function generateShortUrl($link = null,$sender = null)
	{	
		$username = 'jspl';
		$password = 'admin@789#';
		$api_url =  'https://j1i.in/yourls-api.php';
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $api_url);
			curl_setopt($ch, CURLOPT_HEADER, 0);            // No header in the result
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return, do not echo result
			curl_setopt($ch, CURLOPT_POST, 1);              // This is a POST request
			curl_setopt($ch, CURLOPT_POSTFIELDS, array(     // Data to POST
			'url' => $link,
			'format'   => 'json',
			'action'   => 'shorturl',
			'username' => $username,
			'password' => $password,
			//'headersms' => $sender
			'headersms' => 'SHUDHI'
			));

			// Fetch and return content
			$data = curl_exec($ch);
			curl_close($ch);

			// Do something with the result. Here, we echo the long URL
			$data = json_decode( $data );
            $parts = explode('/', rtrim($data->shorturl, '/'));
			if (!in_array('SHUDHI', $parts, true)) {
				$lastPart = array_pop($parts);
				$parts[] = 'SHUDHI';
				$parts[] = $lastPart;
			}
			$newUrl = implode('/', $parts);
			return $newUrl;
    }

}
?>