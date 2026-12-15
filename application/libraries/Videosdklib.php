<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Videosdklib
{
	private $CI;


	function __construct()
	{
		$this->CI = &get_instance();
		$this->CI->load->database();
		$this->CI->load->helper('jwt_helper');
	}

	public function sendSmsHiims($mobile = null, $message = null, $tempId = null, $sender = null)
	{
		$SMS_URL = SMS_LIVE_URL;
		$SMS_USERNAME = SMS_USERNAME_LIVE;
		$SMS_PASSWORD = SMS_PASSWORD_LIVE;
		$SMS_TYPE = SMS_TYPE_LIVE;
		//$SMS_SENDER = SMS_SENDER_LIVE;					
		$peId = 1001523970180458628;
		$post = ['username' => $SMS_USERNAME, 'password' => $SMS_PASSWORD, 'type' => 'TEXT', 'sender' => $sender, 'mobile' => $mobile, 'message' => $message, 'peId' => $peId, 'tempId' => $tempId];
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $SMS_URL);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
		$response = curl_exec($ch);
		$result = json_decode($response);
		curl_close($ch);  // Close the connection 											
		return $result;
	}

	function getToken()
	{

		header("Content-type: application/json; charset=utf-8");

		$issuedAt = new DateTimeImmutable();
		$expire   = $issuedAt->modify('+24 hours')->getTimestamp();
		$payload  = [
			'apikey'      => VIDEOSDK_API_KEY,
			'permissions' => ["allow_join", "allow_mod"],
			'iat'         => $issuedAt->getTimestamp(),
			'exp'         => $expire,
		];
		
		$jwt = JWT::encode($payload, VIDEOSDK_SECRET_KEY, 'HS256');
		return $jwt;
	}

	function create_meeting($request = [], $token = null)
	{

		header("Content-type: application/json; charset=utf-8");

		$data  = [];
		$curl  = curl_init();

		if (!$token) $token = $this->getToken();

		if (count($request)) {
			$data = [
				"customRoomId" => $request['room_id'],
			];
		}


		curl_setopt_array($curl, array(
			CURLOPT_URL            => VIDEOSDK_API_ENDPOINT . '/rooms',
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING       => '',
			CURLOPT_MAXREDIRS      => 10,
			CURLOPT_TIMEOUT        => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST  => 'POST',
			CURLOPT_HTTPHEADER     => [
				'Authorization: ' . $token,
				'Content-Type: application/json'
			],
			CURLOPT_POSTFIELDS => json_encode($data),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		return $response;
	}

	function deactivate_meeting($request = [], $token = null)
	{

		$curl = curl_init();

		if (!$token) $token = $this->getToken();

		$data = ["roomId" => $request['room_id']];

		curl_setopt_array($curl, array(
			CURLOPT_URL => VIDEOSDK_API_ENDPOINT . "/rooms/deactivate",
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_HTTPHEADER => array(
				'Authorization: ' . $token,
				'Content-Type: application/json'
			),
			CURLOPT_POSTFIELDS => json_encode($data),
		));
		$response = curl_exec($curl);
		curl_close($curl);
		return $response;
	}
}
