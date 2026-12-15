<?php

defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class V1 extends REST_Controller
{
	public function __construct($config = "rest")
	{
		header("Access-Control-Allow-Origin: *");
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding,Authorization");

		parent::__construct();
		$this->load->database();
		$this->load->library('Authorization_Token');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->model(['Api_model']);
		$this->load->model(['ApiV1_model']);
		$this->load->helper(['comman_helper', 'url']);
		$this->load->model('Doctor_model');
		$this->load->model('Diagnosis_model');
		$this->load->model('Registration_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Payment_model');
		$this->load->model('Medicine_model');
		$this->load->model('Warehouse_model');
		$this->load->model('Order_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('Warehouse_api_model');
		$this->load->model('Logs_model');
		$this->load->model('Branch_model');
		$this->load->model('Doctor_model');
		$this->load->model('Salesforce_to_hiims');
		$this->load->library('Shorturl');
	}


	// public function token_get() {
	// 	try {
	// 		$headers  = $this->input->request_headers();
	// 		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

	// 		$rawData = file_get_contents('php://input');

	// 		$data = json_decode($rawData, true);
	// 		if (json_last_error() !== JSON_ERROR_NONE) {
	// 			$logData = [
	// 				'end_point' => 'token',
	// 				'pay_load'  => $rawData,
	// 				'response'  => 'Invalid JSON format',
	// 				'ip_address'=> $ip_address,
	// 				'source'    => 'S2H',
	// 				'status'    => 'failed',
	// 				'error_code'=> REST_Controller::HTTP_BAD_REQUEST
	// 			];
	// 			checkSfApiLogs($logData);
	// 			$this->response([
	// 				'status' => false,
	// 				'message' => 'Invalid JSON format'
	// 			], REST_Controller::HTTP_UNAUTHORIZED);
	// 			exit();
	// 		}

	// 		if (empty($data['client_id']) || empty($data['client_secret'])) {
	// 			$logData = [
	// 				'end_point' => 'token',
	// 				'pay_load'  => $rawData,
	// 				'response'  => 'Client id and Client Secret are required',
	// 				'ip_address'=> $ip_address,
	// 				'source'    => 'S2H',
	// 				'status'    => 'failed',
	// 				'error_code'=> REST_Controller::HTTP_BAD_REQUEST
	// 			];
	// 			checkSfApiLogs($logData);

	// 			$this->response([
	// 				'status' => false,
	// 				'message' => 'Client id and Client Secret are required'
	// 			], REST_Controller::HTTP_UNAUTHORIZED);
	// 			exit();
	// 		}

	// 		$count = $this->ApiV1_model->count_token_auth($data['client_id'], $data['client_secret']);

	// 		if ($count == 0) {
	// 			$logData = [
	// 				'end_point' => 'token',
	// 				'pay_load'  => $rawData,
	// 				'response'  => 'Client id and Client Secret are not valid',
	// 				'ip_address'=> $ip_address,
	// 				'source'    => 'S2H',
	// 				'status'   => 'failed',
	// 				'error_code'=> REST_Controller::HTTP_BAD_REQUEST
	// 			];
	// 			checkSfApiLogs($logData);

	// 			$this->response([
	// 				'status' => false,
	// 				'message' => 'Client id and Client Secret are not valid'
	// 			], REST_Controller::HTTP_UNAUTHORIZED);
	// 			exit();
	// 		}

	// 		// Generate token
	// 		$tokenData = [
	// 			'client_id' => $data['client_id'],
	// 			'client_secret' => $data['client_secret']
	// 		];
	// 		$tokenData = $this->authorization_token->generateToken($tokenData);

	// 		// Update token in DB
	// 		$this->ApiV1_model->UpdateToken($data['client_id'], $data['client_secret'], ['token' => $tokenData]);

	// 		// Send success response
	// 		$this->response([
	// 			'status' => true,
	// 			'token'  => $tokenData
	// 		], REST_Controller::HTTP_OK);

	// 		// Run this after response is sent
	// 		$logData = [
	// 			'end_point'  => 'token',
	// 			'pay_load'   => $tokenData,
	// 			'response'   => 'true',
	// 			'ip_address' => $ip_address,
	// 			'source'     => 'S2H',
	// 			'status'    => 'success', 
	// 			'error_code' => REST_Controller::HTTP_OK
	// 		];

	// 		checkSfApiLogs($logData);
	// 	} catch (Exception $e) {
	// 		// Catch and handle errors
	// 		$logData = [
	// 			'end_point' => 'token',
	// 			'response'  => $e->getMessage(),
	// 			'ip_address'=> $ip_address,
	// 			'source'    => 'S2H',
	//             'status'   => 'failed',
	// 			'error_code'=> $e->getCode() ?: REST_Controller::HTTP_INTERNAL_SERVER_ERROR
	// 		];
	// 		checkSfApiLogs($logData);

	// 		$this->response([
	// 			'status'  => false,
	// 			'message' => $e->getMessage()
	// 		], $e->getCode() ?: REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
	// 	}
	// }

	public function token_get()
	{
		$client_id = $this->input->get('client_id'); // e.g., ?name=John
		$client_secret = $this->input->get('client_secret');
		$headers = $this->input->request_headers();

		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		if (empty($client_id)) {
			$this->response([
				'status'  => false,
				'message' => 'Client id is required',
			], REST_Controller::HTTP_BAD_REQUEST);
			$logData = [
				'end_point' => 'token',
				'response'  => 'Client id is required',
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
		if (empty($client_secret)) {
			$this->response([
				'status'  => false,
				'message' => 'Client id is required',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			$logData = [
				'end_point' => 'token',
				'response'  => 'Client id is required',
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
		if (json_last_error() !== JSON_ERROR_NONE) {
			$this->response([
				'status'  => false,
				'message' => 'Invalid JSON format',
				'data'    => ''
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			return;
		}
		if (empty($client_id) || empty($client_secret)) {
			$this->response([
				'status'  => false,
				'message' => 'Client id and Client Secret are required',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			return;
		}
		$count =  $this->ApiV1_model->count_token_auth($client_id, $client_secret);
		if ($count == 0) {
			$this->response([
				'status'  => false,
				'message' => 'Client id and Client Secret are not valid',
			], REST_Controller::HTTP_OK); // 400 Bad Request
			return;
		} else {
			$tokenData = array();
			$tokenData['client_id']      = $client_id;
			$tokenData['client_secret'] = $client_secret;
			$tokenData = $this->authorization_token->generateToken($tokenData);
			$para['token'] = $tokenData;
			$this->ApiV1_model->UpdateToken($client_id, $client_secret, $para);
			$this->response([
				'status'  => true,
				'token'	  => $tokenData
			], REST_Controller::HTTP_OK);
			$logData = [
				'end_point' => 'token',
				'response'  => 'success',
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'success',
				'error_code' =>  REST_Controller::HTTP_OK
			];
			checkSfApiLogs($logData);
			//$this->set_response($tokenData, REST_Controller::HTTP_OK); // 200 OK
		}
	}

	public function generateToken_post()
	{
		$rawBody = file_get_contents('php://input');

		$data = json_decode($rawBody, true);

		$client_id = $data['client_id'] ?? '';
		$client_secret = $data['client_secret'] ?? '';

		$headers = $this->input->request_headers();

		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		if (empty($client_id)) {
			$this->response([
				'status'  => false,
				'message' => 'Client id is required',
			], REST_Controller::HTTP_BAD_REQUEST);
			$logData = [
				'end_point' => 'token',
				'response'  => 'Client id is required',
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
		if (empty($client_secret)) {
			$this->response([
				'status'  => false,
				'message' => 'Client secret is required',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			$logData = [
				'end_point' => 'token',
				'response'  => 'Client secret is required',
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
		if (json_last_error() !== JSON_ERROR_NONE) {
			$this->response([
				'status'  => false,
				'message' => 'Invalid JSON format',
				'data'    => ''
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			return;
		}
		if (empty($client_id) || empty($client_secret)) {
			$this->response([
				'status'  => false,
				'message' => 'Client id and Client Secret are required',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			return;
		}
		$count =  $this->ApiV1_model->count_token_auth($client_id, $client_secret);
		if ($count == 0) {
			$this->response([
				'status'  => false,
				'message' => 'Client id and Client Secret are not valid',
			], REST_Controller::HTTP_OK); // 400 Bad Request
			return;
		} else {
			$tokenData = array();
			$tokenData['client_id']      = $client_id;
			$tokenData['client_secret'] = $client_secret;
			$tokenData = $this->authorization_token->generateToken($tokenData);
			$para['token'] = $tokenData;
			$this->ApiV1_model->UpdateToken($client_id, $client_secret, $para);
			$this->response([
				'status'  => true,
				'token'	  => $tokenData
			], REST_Controller::HTTP_OK);
			$logData = [
				'end_point' => 'token',
				'response'  => 'success',
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'success',
				'error_code' =>  REST_Controller::HTTP_OK
			];
			checkSfApiLogs($logData);
			//$this->set_response($tokenData, REST_Controller::HTTP_OK); // 200 OK
		}
	}

	function  validateBearerToken()
	{
		$headers = $this->input->request_headers();

		if (isset($headers['Authorization'])) {
			$token = str_replace('Bearer ', '', $headers['Authorization']);
			if ($token == $this->bearer) {
				return true;
			}
			$this->response([
				'status' => false,
				'message' => "Unauthorized"
			], REST_Controller::HTTP_UNAUTHORIZED);
			exit();
		}

		$this->response([
			'status' => false,
			'message' => 'Unauthorized: No token provided'
		], REST_Controller::HTTP_UNAUTHORIZED);
		exit();
	}

	public function product_get()
	{
		$this->load->library('guzzle');
		$client = new GuzzleHttp\Client();

		$res = $client->request('POST', 'http://uatapi.jeenasikho.co.in/api/product/GetAllProduct', [
			'auth' => ['test.dealer', '123456'],
			'header' => ['Distributor_id' => 35, 'Content-Type' => 'application/json', 'Accept' => 'application/json'],
			'json' => ['Product' => 'product']
			//'form_params' => ['Product' => 'product']
		]);


		$res = $client->request('POST', 'http://uatapi.jeenasikho.co.in/api/product/GetAllProduct', [
			'auth' => ['test.dealer', '123456'],
			'header' => ['Distributor_id' => 35],
			GuzzleHttp\RequestOptions::JSON => ['Product' => 'product']
			//'form_params' => ['Product' => 'product']
		]);
		echo "<pre>";
		print_r($res);
		die;
		echo $res->getStatusCode();
		// "200"
		echo $res->getHeader('content-type')[0];
		// 'application/json; charset=utf8'
		echo $res->getBody();




		//$doctor = $this->Api_model->get_doctor();
		//print_r($doctor);
	}

	public function doctor_post()
	{
		$headerData = $this->input->request_headers();
		$headerResponse = $this->validateHeader($headerData);

		$payload = json_decode($this->input->raw_input_stream, true);
		print_r($payload);
	}

	public function nurse_post()
	{
		$payload = json_decode($this->input->raw_input_stream, true);
		print_r($payload);
	}

	public function branch_get()
	{
		try {
			$headers = $this->input->request_headers();

			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}
			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);

			if (!$decodedToken['status']) {
				$logData = [
					'end_point' => 'branch',
					'response'  => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'    => 'failed',
					'error_code' =>  REST_Controller::HTTP_INTERNAL_SERVER_ERROR
				];
				checkSfApiLogs($logData);
				$this->response([
					'status' => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);
				exit();
			}
			$branches = $this->Api_model->get_all_branch();
			if ($branches) {
				$this->response([
					'status'  => true,
					'message' => 'Branch List',
					'data'    => $branches
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point' => 'branch',
					'pay_load'   => json_encode($branches, true),
					'response'  => 'OK',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'   => 'success',
					'error_code' =>  REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point' => 'branch',

					'response'  => 'No branches were found',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'   => 'failed',
					'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				throw new Exception('No branches were found', REST_Controller::HTTP_BAD_REQUEST);
			}
		} catch (Exception $e) {

			$logData = [
				'end_point' => 'branch',
				'response'  => $e->getMessage(),
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' => $e->getCode() ?: REST_Controller::HTTP_INTERNAL_SERVER_ERROR
			];

			checkSfApiLogs($logData);
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function country_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';

			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point' => 'county',
					'response'  => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'   => 'failed',
					'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status' => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);
				exit();
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$country = $this->Api_model->get_country();
			if ($country) {
				$this->response([
					'status'  => true,
					'message' => 'Country List',
					'data'    => $country
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point' => 'county',
					'pay_load'   => json_encode($country, true),
					'response'  => 'OK',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'    => 'success',
					'error_code' =>  REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point' => 'country',
					'response'  => 'No branches were found',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'    => 'failed',
					'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				throw new Exception('No Country were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$logData = [
				'end_point' => 'country',
				'response'  => $e->getMessage(),
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' => $e->getCode() ?: REST_Controller::HTTP_INTERNAL_SERVER_ERROR
			];
			checkSfApiLogs($logData);
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function state_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';

			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'state',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
			}
			$country_id = $this->input->get('country_id');

			if (empty($country_id)) {
				$logData = [
					'end_point'  => 'state',
					'response'   => 'Country ID is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Country ID is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Country ID is required', REST_Controller::HTTP_BAD_REQUEST);
			}

			if (!is_numeric($country_id)) {
				$logData = [
					'end_point'  => 'state',
					'response'   => 'Country ID must be a numeric value',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Country ID must be a numeric value',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;

				//throw new Exception('Country ID must be a numeric value', REST_Controller::HTTP_BAD_REQUEST);
			}

			$states = $this->Api_model->get_state($country_id);
			if ($states) {
				$this->response([
					'status'  => true,
					'message' => 'State List',
					'data'    => $states
				], REST_Controller::HTTP_OK);;
				$logData = [
					'end_point' => 'state',
					'pay_load'   => json_encode($states, true),
					'response'  => 'OK',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'   => 'success',
					'error_code' =>  REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point' => 'state',
					'response'  => 'No State were found',
					'ip_address' => $ip_address,
					'source'    => 'S2H',
					'status'    => 'failed',
					'error_code' =>  REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No State were found',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;

				//throw new Exception('No State were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$logData = [
				'end_point' => 'state',
				'response'  => $e->getMessage(),
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => 'failed',
				'error_code' => $e->getCode() ?: REST_Controller::HTTP_INTERNAL_SERVER_ERROR
			];
			checkSfApiLogs($logData);
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function city_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';

			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'city',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$state_id = $this->input->get('state_id');
			if (empty($state_id)) {
				$logData = [
					'end_point'  => 'city',
					'response'   => 'State ID is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'State ID is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('State ID is required', REST_Controller::HTTP_BAD_REQUEST);
			}
			if (!is_numeric($state_id)) {
				$logData = [
					'end_point'  => 'city',
					'response'   => 'State ID must be a numeric value',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'State ID must be a numeric value',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('State ID must be a numeric value', REST_Controller::HTTP_BAD_REQUEST);
			}

			$cities = $this->Api_model->get_city($state_id);
			if ($cities) {
				$this->response([
					'status'  => true,
					'message' => 'City List',
					'data'    => $cities
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'city',
					'pay_load'   => json_encode($cities, true),
					'response'   => 'ok',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'city',
					'response'   => 'No City were found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => "failed",
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No City were found',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('No City were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$logData = [
				'end_point' => 'city',
				'response'  => $e->getMessage(),
				'ip_address' => $ip_address,
				'source'    => 'S2H',
				'status'    => "failed",
				'error_code' => $e->getCode() ?: REST_Controller::HTTP_INTERNAL_SERVER_ERROR
			];
			//pre($logData); die;
			checkSfApiLogs($logData);
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function tehsil_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';

			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			//pre($ip_address); die;	
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'tehsil',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'tehsil',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$city_id = $this->input->get('city_id');
			if (empty($city_id)) {
				$logData = [
					'end_point'  => 'tehsil',
					'response'   => 'City ID is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'City ID is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('City ID is required', REST_Controller::HTTP_BAD_REQUEST);
			}
			if (!is_numeric($city_id)) {
				$logData = [
					'end_point'  => 'tehsil',
					'response'   => 'City ID must be a numeric value',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'City ID must be a numeric value',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('City ID must be a numeric value', REST_Controller::HTTP_BAD_REQUEST);
			}

			$tehsils = $this->Api_model->get_tehsil($city_id);
			if ($tehsils) {
				$this->response([
					'status'  => true,
					'message' => 'Tehsil List',
					'data'    => $tehsils
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'tehsil',
					'pay_load'   => json_encode($tehsils, true),
					'response'   => 'OK',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];

				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'tehsil',
					'response'   => 'No Tehsil were found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No Tehsil were found',
				], REST_Controller::HTTP_OK);

				return;
				//throw new Exception('No Tehsil were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function area_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'area',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'area',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$tehsil_id = $this->input->get('tehsil_id');
			if (empty($tehsil_id)) {
				$logData = [
					'end_point'  => 'area',
					'response'   => 'Tehsil ID is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Tehsil ID is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Tehsil ID is required', REST_Controller::HTTP_BAD_REQUEST);
			}

			if (!is_numeric($tehsil_id)) {
				$logData = [
					'end_point'  => 'area',
					'response'   => 'Tehsil ID must be a numeric value',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Tehsil ID must be a numeric value',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;

				//throw new Exception('Tehsil ID must be a numeric value', REST_Controller::HTTP_BAD_REQUEST);
			}

			$areas = $this->Api_model->get_area($tehsil_id);
			if ($areas) {
				$this->response([
					'status'  => true,
					'message' => 'Area List',
					'data'    => $areas
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'area',
					'pay_load'  => json_encode($areas, true),
					'response'   => 'OK',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'area',
					'response'   => 'No Area were found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No Area were found',
				], REST_Controller::HTTP_OK);
				return;

				//throw new Exception('No Area were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function detail_by_pincode_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$pincode = $this->input->get('pincode');

			if (empty($pincode)) {
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'response'   => 'Pincode is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Pincode is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Pincode is required', REST_Controller::HTTP_OK);
			}

			if (!is_numeric($pincode)) {
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'response'   => 'Pincode must be a numeric value',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Pincode must be a numeric value',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Pincode must be a numeric value', REST_Controller::HTTP_OK);
			}

			if (strlen($pincode) != 6) {
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'response'   => 'Pincode must be exactly 6 digits long',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'   => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Pincode must be exactly 6 digits long',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Pincode must be exactly 6 digits long', REST_Controller::HTTP_OK);
			}

			$result = $this->Api_model->get_detail_by_pincode($pincode);

			if ($result) {
				$this->response([
					'status'  => true,
					'message' => 'Pincode Detail List',
					'data'    => $result
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'pay_load'  => json_encode($result, true),
					'response'   => 'OK',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'detail_by_pincode',
					'response'   => 'OK',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No record found for this pincode',
				], REST_Controller::HTTP_OK);
				//throw new Exception('No record found for this pincode ' . $pincode, REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function referral_doctor_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'referral_doctor',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'referral_doctor',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$is_referral = $this->input->get('is_referral');
			if (empty($is_referral)) {
				$logData = [
					'end_point'  => 'referral_doctor',
					'response'   => 'is_referral is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'is_referral is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('is_referral is required', REST_Controller::HTTP_OK);
			}

			if (!in_array($is_referral, ['yes', 'no'])) {
				$logData = [
					'end_point'  => 'referral_doctor',
					'response'   => 'is_referral must be yes or no',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'      => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'is_referral must be yes or no',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;

				//throw new Exception('is_referral must be yes or no', REST_Controller::HTTP_OK);
			}

			if ($is_referral == 'yes') {
				$result = $this->Doctor_model->get_all_doctor_list();
				if ($result) {
					$this->response([
						'status'  => true,
						'message' => 'Referral Doctor Detail List',
						'data'    => $result
					], REST_Controller::HTTP_OK);
					$logData = [
						'end_point'  => 'referral_doctor',
						'pay_load'  => json_encode($result, true),
						'response'   => 'ok',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'success',
						'error_code' => REST_Controller::HTTP_OK
					];
					checkSfApiLogs($logData);
				} else {
					$logData = [
						'end_point'  => 'referral_doctor',
						'response'   => 'No referral doctor records found',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_OK
					];
					checkSfApiLogs($logData);
					$this->response([
						'status'  => false,
						'message' => 'No referral doctor records found',
					], REST_Controller::HTTP_OK);

					return;
					//throw new Exception('No referral doctor records found', REST_Controller::HTTP_OK);
				}
			} else {
				$logData = [
					'end_point'  => 'referral_doctor',
					'response'   => 'No record found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No record found',
				], REST_Controller::HTTP_OK);

				return;
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage(),
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function patient_type_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'patient_type',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'patient_type',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$patient_types = array(
				array('id' => 'NORMAL', 'name' => 'NORMAL'),
				array('id' => 'CGHS', 'name' => 'CGHS'),
				array('id' => 'DGHS', 'name' => 'DGHS'),
				array('id' => 'CAPF', 'name' => 'CAPF'),
				array('id' => 'RGHS', 'name' => 'RGHS'),
				array('id' => 'Punjab Govt Employees', 'name' => 'Punjab Govt Employees'),
				array('id' => 'Himachal Govt Employees', 'name' => 'Himachal Govt Employees'),
				array('id' => 'TPA', 'name' => 'TPA'),
				array('id' => 'BIS', 'name' => 'BIS'),
				array('id' => 'CWC', 'name' => 'CWC'),
				array('id' => 'CBSE', 'name' => 'CBSE'),
				array('id' => 'Air India', 'name' => 'Air India'),
				array('id' => 'MMTC', 'name' => 'MMTC'),
				array('id' => 'ECHS', 'name' => 'ECHS')
			);

			$this->response([
				'status'  => true,
				'message' => 'Patient Types List',
				'data'    => $patient_types
			], REST_Controller::HTTP_OK);
			$logData = [
				'end_point'  => 'patient_type',
				'response'   => 'ok',
				'pay_load'   => json_encode($patient_types, true),
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'success',
				'error_code' => REST_Controller::HTTP_OK
			];
			checkSfApiLogs($logData);
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage(),
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function patient_sub_type_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'patient_sub_type',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'patient_sub_type',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//  throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$type = $this->input->get('type');

			if (empty($type)) {
				$logData = [
					'end_point'  => 'patient_sub_type',
					'response'   => 'Type is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Type is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				// throw new Exception('Type is required', REST_Controller::HTTP_OK);
			}

			$validTypes = ['CGHS', 'DGHS', 'CAPF', 'RGHS', 'Punjab Govt Employees', 'Himachal Govt Employees', 'TPA', 'BIS', 'CWC', 'CBSE', 'Air India', 'MMTC', 'ECHS'];

			if (!in_array($type, $validTypes)) {
				$validTypeList = implode(', ', $validTypes);

				$logData = [
					'end_point'  => 'patient_sub_type',
					'response'   => 'Invalid Type. Valid types are: ' . $validTypeList,
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);

				$this->response([
					'status'  => false,
					'message' => 'Invalid Type. Valid types are: ' . $validTypeList,
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
			}

			if ($type == 'TPA') {
				$patient_sub_types = array(
					array('id' => 'Yes', 'name' => 'Yes'),
					array('id' => 'No', 'name' => 'No'),
				);
			} else {
				$patient_sub_types = array(
					array('id' => 'IN Service', 'name' => 'IN Service'),
					array('id' => 'Pensioner', 'name' => 'Pensioner'),
					array('id' => 'Autonomous', 'name' => 'Autonomous'),
				);
			}

			if (!empty($patient_sub_types)) {
				$this->response([
					'status'  => true,
					'message' => 'Patient Sub Type List',
					'data'    => $patient_sub_types
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'patient_sub_type',
					'pay_load'   => json_encode($patient_sub_types, true),
					'response'   => 'ok',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'patient_sub_type',
					'response'   => 'No record found for this patient type',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);

				$this->response([
					'status'  => false,
					'message' => 'No record found for this patient type',
				], REST_Controller::OK);

				return;
				//throw new Exception('No record found for this patient type', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {


			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function diagnosis_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'diagnosis',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => "failed",
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'diagnosis',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				// throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$diagnosis = $this->Diagnosis_model->get_parent_diagnosis_list();
			if ($diagnosis) {
				$this->response([
					'status'  => true,
					'message' => 'Diagnosis List',
					'data'    => $diagnosis
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'diagnosis',
					'pay_load'  => json_encode($diagnosis, true),
					'response'   => 'Done',
					'status'   => 'success',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'diagnosis',
					'pay_load'  => json_encode($diagnosis, true),
					'response'   => 'No Diagnosis were found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No Diagnosis were found',
				], REST_Controller::HTTP_OK);

				return;
				//throw new Exception('No Diagnosis were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {

			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			],  $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function diagnosis_subcategory_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'diagnosis_subcategory',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2h',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'diagnosis_subcategory',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Invalid Token', REST_Controller::HTTP_BAD_REQUEST);
			}

			$diagnose_category = $this->input->get('diagnose_category');

			if (empty($diagnose_category)) {
				$logData = [
					'end_point'  => 'diagnosis_subcategory',
					'response'   => 'Diagnose category is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Diagnose category is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Diagnose category is required', REST_Controller::HTTP_OK);
			}

			if (!is_numeric($diagnose_category)) {
				$logData = [
					'end_point'  => 'diagnosis_subcategory',
					'response'   => 'Diagnose category must be a numeric value',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Diagnose category must be a numeric value',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				//throw new Exception('Diagnose category must be a numeric value', REST_Controller::HTTP_OK);
			}

			$result = $this->Api_model->get_diagnosis_subcategory($diagnose_category);

			if ($result) {

				$logData = [
					'end_point'  => 'diagnosis_subcategory',
					'response'   => 'ok',
					'pay_load'   => json_encode($result, true),
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => true,
					'message' => 'ok',
					'data'    => $result
				], REST_Controller::HTTP_OK);
			} else {
				$logData = [
					'end_point'  => 'diagnosis_subcategory',
					'response'   => 'No Diagnosis sub category were found',
					'pay_load'   => json_encode($result, true),
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No Diagnosis sub category were found',
				], REST_Controller::HTTP_OK);

				return;
				//throw new Exception('No Diagnosis sub category were found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function add_prebooking_post()
	{

		$headers = $this->input->request_headers();
		$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

		if (isset($headers['Authorization']) && !empty($headers['Authorization'])) {
			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if ($decodedToken['status']) {

				$rawData 		 = json_decode(file_get_contents('php://input'), true);

				$loginUserID 	 = 775;
				$UserGroupID	 = 26;
				$doctor_id       = $rawData['doctor_id'];
				if (isset($rawData) && count($rawData) > 0) {
					if (!empty($doctor_id) && isset($rawData['doctor_id'])) {
						$validationRules['doctor_id'] = [
							'numeric' 	=> 'Doctor ID must be a number',
							'exists' 	=> ['table' => 'doctor', 'column' => 'id', 'message' => 'Doctor does not exist']
						];
					}
					$validationRules = [
						'branch_id' => [
							'required' 	=> 'Branch Id is required',
							'numeric' 	=> 'Branch ID must be a number',
							'exists' 	=> ['table' => 'branch', 'column' => 'id', 'message' => 'Branch does not exist']
						],


						'patient' => [
							'required' => 'Parent Name is required',
						],

						'gender' => [
							'required' => 'Gender is required',
							'in_list' => [
								'values' => ["Male", "Female", "Other"],
								'message' => 'Gender must be one of: Male, Female'
							]
						],

						'age' => [
							'required' 	=> 'Age is required',
							'numeric' 	=> 'Age must be a number',
						],
						'contact_number' => [
							'required' 	 => 'Phone Number is required',
							'numeric' 	 => 'Phone Number must be a number',
							'min_length' => ['value' => 10, 'message' => 'Phone number must be at least 10 digits'],
							'max_length' => ['value' => 10, 'message' => 'Phone number cannot exceed 10 digits']
						],
						'email_address' => [
							'email'	   => 'Email address is not valid',
						],
						'pin_code' => [
							'required' 	=> 'Pincode is required',
							'numeric' 	=> 'Pincode must be a number',
							'exists' 	=> ['table' => 'area', 'column' => 'pincode', 'message' => 'Pincode does not exist']
						],
						'address' => [
							'required' 	=> 'Address is required',
						],
						'area_id' => [
							'required' 	=> 'Area Id is required',
							'numeric' 	=> 'Area Id must be a number',
							'exists' 	=> ['table' => 'area', 'column' => 'id', 'message' => 'Area Id does not exist']
						],
						'area' => [
							'required' 	=> 'Area is required',
						],
						'state' => [
							'required' 	=> 'State is required',
						],
						'tehsil' => [
							'required' 	=> 'Tehsil is required',
						],
						'country' => [
							'required' => 'Country is required',
							'in_list'  => [
								'values' => ['Nepal', 'India', 'Out of India', 'Pakistan'],
								'message' => 'Country must be one of: Nepal, India, Out of India,Pakistan'
							]
						],

						'marital_status' => [
							'required' => 'Marital Status is required',
							'in_list' => [
								'values' => ["Single", "Married", "Unmarried", "Widowed", "Divorced", "Other"],
								'message' => 'Marital Status must be one of: Single, Married'
							]

						],
						// 'addiction' => [
						// 	'in_list' => [
						// 		'values' => ["Alcohol","Smoking","Tobacco","Drugs","Other"],
						// 		'message' => 'Addiction must be one of: Alcohol, Smoking,Tobacco,Drugs,Other'
						// 	]	
						// ],

						'patient_type' => [
							'required' => 'Patient Type is required',
							'in_list' => [
								'values' => ["NORMAL", "CGHS", "DGHS", "CAPF", "RGHS", "Punjab Govt Employees", "Himachal Govt Employees", "TPA"],
								'message' => 'Patient Type must be one of: NORMAL, CGHS,DGHS,CAPF,RGHS,Punjab Govt Employees,Himachal Govt Employees,TPA'
							]
						],
						// 'diagnosis' => [
						// 	'required' 			=> 'Diagnosis is required',
						// 	'diagnosis_exists' 	=> ['table' => 'diagnosis', 'column' => 'code', 'message' => 'Diagnosis code does not exist']
						// ],

						'booking_type' => [
							'required' => 'Booking Type is required',
							'in_list' => [
								'values' => ["opd", "ipd"],
								'message' => 'Booking Type must be one of: opd, ipd'
							]
						],
						'appointment_date' => [
							'required' => 'Appointment Date is required',
							'date' => [
								'format' => 'Y-m-d',
								'message' => 'Appointment Date must be a valid date (YYYY-MM-DD)',
							],
						],
						'appointment_time' => [
							'required' 			=> 'Appointment Time is required',
							'appointment_time' 	=> 'Appointment Time must be a valid time in HH:MM:SS format'
						],
						'source_uuid' => [
							'required' 	=> 'Source uuid is required',
						],
						'source' => [
							'required' 	=> 'Source is required',
						],

					];



					// Run Validation
					$this->load->library('ApiValidation');

					$this->apivalidation = new ApiValidation($this->db);
					$this->apivalidation->validate($validationRules);

					$dia = $this->db->select('id')->where('code', $rawData['diagnosis'])->get('diagnosis')->row_array();
					if (empty($dia)) {
						$this->response([
							'status' => false,
							'errors' => [
								"diagnosis" => "Diagnosis code does not exist"
							]
						]);
						return;
					}


					$regType = $rawData['booking_type'];

					/*$params = array(
						'branch_id' => html_escape($rawData['branch_id']),
						'patient' =>  html_escape($rawData['patient']),
						'doctor_id' => 0,
						'parent_name' => html_escape($rawData['parent_name']),
						'gender' => html_escape($rawData['gender']),
						'age' => html_escape($rawData['patient_age']),
						'contact_number' => html_escape($rawData['contact_number']),
						'email_address' => html_escape($rawData['email_address']),
						'pin_code' => html_escape($rawData['pin_code']),
						'address' => html_escape($rawData['address']),
						'area_id' => html_escape($rawData['area_id']),
						'tehsil' => html_escape($rawData['tehsil']),
						'city' => html_escape($rawData['city']),
						'state' => html_escape($rawData['state']),
						'country' => html_escape($rawData['country']),
						'marital_status' => html_escape($rawData['marital_status']),
						'addiction' => serialize($rawData['addiction']),
						'patient_type' => html_escape($rawData['patient_type']),
						'patient_sub_type' => html_escape($rawData['patient_sub_type']),
						'benificiary_id' => html_escape($rawData['benificiary_id']),
						'insurance_company' => html_escape($rawData['insurance_company']),
						'ayush_covered' => html_escape($rawData['ayush_covered']),
						'patient_ward_type' => html_escape($rawData['patient_ward_type']),
						'diagnosis' => html_escape($rawData['diagnosis']),
						'sub_diagnosis' => html_escape($rawData['sub_diagnosis']),
						'booking_type' => $regType,
						'appointment_date' => html_escape($rawData['appointment_date']),
						'appointment_time' => html_escape($rawData['appointment_time']),
						'remark' => html_escape($rawData['remark']),
						'source_uuid' => html_escape($rawData['source_uuid']),
						'source' => html_escape($rawData['source']),
						'added_by' => $loginUserID,
					);*/

					$params = array(
						'branch_id' => html_escape($rawData['branch_id']),
						'patient' =>  html_escape($rawData['patient']),
						'doctor_id' => 0,
						'parent_name' => html_escape($rawData['parent_name']),
						'gender' => html_escape($rawData['gender']),
						'age' => html_escape($rawData['patient_age']),
						'contact_number' => html_escape($rawData['contact_number']),
						'email_address' => html_escape($rawData['email_address']),
						'pin_code' => html_escape($rawData['pin_code']),
						'address' => html_escape($rawData['address']),
						'area_id' => html_escape($rawData['area_id']),
						'tehsil' => html_escape($rawData['tehsil']),
						'city' => html_escape($rawData['city']),
						'state' => html_escape($rawData['state']),
						'country' => html_escape($rawData['country']),
						'marital_status' => html_escape($rawData['marital_status']),
						'addiction' => serialize($rawData['addiction']),
						'patient_type' => html_escape($rawData['patient_type'] ?? 'NORMAL'),
						'patient_sub_type' => html_escape($rawData['patient_sub_type']),
						'benificiary_id' => html_escape($rawData['benificiary_id']),
						'insurance_company' => html_escape($rawData['insurance_company']),
						'ayush_covered' => html_escape($rawData['ayush_covered']),
						'patient_ward_type' => html_escape($rawData['patient_ward_type']),
						'diagnosis' => $dia['id'] ?? '',
						'sub_diagnosis' => html_escape($rawData['sub_diagnosis']),
						'booking_type' => $regType,
						'appointment_date' => html_escape($rawData['appointment_date']),
						'appointment_time' => html_escape($rawData['appointment_time']),
						'remark' => html_escape($rawData['remark']),
						'source_uuid' => html_escape($rawData['source_uuid']),
						'source' => html_escape($rawData['source']),
						'added_by' => $loginUserID,
						'dialysis_history' => html_escape($rawData['dialysis_history']),
						'frequency_duration' => html_escape($rawData['frequency_duration']),
						'allergies_info' => html_escape($rawData['allergies_info']),
						'family_history' => html_escape($rawData['family_history']),
						'surgical_history' => html_escape($rawData['surgical_history']),
						'current_treatment_details' => html_escape($rawData['current_treatment_details']),
						'patient_appetite' => html_escape($rawData['patient_appetite']),
						'diet_type' => html_escape($rawData['diet_type']),
						'bowel_movements' => html_escape($rawData['bowel_movements']),
						'urination' => html_escape($rawData['urination']),
						'sleep' => html_escape($rawData['sleep']),
						'chief_complaints' => html_escape($rawData['chief_complaints']),
						'history_present_illness' => html_escape($rawData['history_present_illness']),
						'other_medical_history' => html_escape($rawData['other_medical_history']),
						'weight' => html_escape($rawData['weight']),
						'height' => html_escape($rawData['height']),
						'blood_group' => html_escape($rawData['blood_group']),
						'surgeries' => html_escape($rawData['surgeries']),
						'health_insurance' => html_escape($rawData['health_insurance']),
						'insurance_policy_number' => html_escape($rawData['insurance_policy_number']),
						'insurance_validity_end_date' => html_escape($rawData['insurance_validity_end_date']),
						'allergies' => html_escape($rawData['allergies']),
						'patient_treatment_history' => html_escape($rawData['patient_treatment_history']),
						'occupation' => html_escape($rawData['occupation']),
						'admission_amount' => html_escape($rawData['admission_amount']),
						'consultation_fee' => html_escape($rawData['consultation_fee']),
						'patient_status' => html_escape($rawData['patient_status']),
						'required_investigation' => html_escape($rawData['required_investigation']),
						'cardiac_history' => html_escape($rawData['cardiac_history']),
						'history_pleural_pericardial_effusion' => html_escape($rawData['history_pleural_pericardial_effusion']),
						'treatment_guided_by_doctor' => html_escape($rawData['treatment_guided_by_doctor']),
						'treatment_date_time_doctor' => html_escape($rawData['treatment_date_time_doctor']),
						'treatment_guided_by_agent' => html_escape($rawData['treatment_guided_by_agent']),
						'treatment_date_time_agent' => html_escape($rawData['treatment_date_time_agent']),
						'emergency_hospitalization' => html_escape($rawData['emergency_hospitalization']),
						'transaction_id' => html_escape($rawData['transaction_id']),
						'transaction_date' => html_escape($rawData['transaction_date']),
						'payment_method' => html_escape($rawData['payment_method']),
						'help_emergency_hospitalization' => html_escape($rawData['help_emergency_hospitalization']),
						'recommended_consultancy_fees' => html_escape($rawData['recommended_consultancy_fees']),
					);


					$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
					if ($areaName) {
						$params['area'] = $areaName;
					}


					$check_pre_booking = $this->Api_model->exist_prebooking($params['source_uuid']);
					if ($check_pre_booking == 0) {
						$query 		= $this->db->get_where('branch', ['id' =>  $params['branch_id']]);
						$row 		= $query->row();
						$registration_id = $this->Prebooking_model->add_prebooking($params);
						//$this->load->library('NetsuiteService');
						// $this->netsuiteservice->customerCreation(array_merge($params, ['patient_id' => $registration_id,
						// 					'visit_date' => $param['created_at'] ]));
						$this->response([
							'status'  => true,
							'message' => 'Pre-booking registration added successfully',
							'data'    => ''
						], REST_Controller::HTTP_OK);
						$dataarr = [
							'branch_id'     => $params['branch_id'],
							"saleforce_id"  => $params['source_uuid'],
							'payload_data'  => json_encode($params, true),
							'branch_name'   => $row->name,
							'api_source' 	=> "S2H",
							'booking_id'    => $registration_id,
							'message'	    => 'Pre-booking registration added successfully',
							'status	'     	=> 'success',
						];
						$lid = $this->Salesforce_to_hiims->add_prebooking_list($dataarr);
						$logData = [
							'end_point'  => 'add_prebooking',
							'post_id'     => $lid,
							'pay_load'   => json_encode($params, true),
							'response'   => 'OK',
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'success',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
					} else {
						$result = $this->Api_model->update_prebooking($params['source_uuid'], $params);
						if ($result) {
							$this->response([
								'status'  => true,
								'message' => 'Pre-booking registration updated successfully',
								'data'    => ''
							], REST_Controller::HTTP_OK);
							$dataarr = [
								'branch_id'    => $params['branch_id'],
								"saleforce_id" => $params['source_uuid'],
								'payload_data'  => json_encode($params, true),
								'branch_name'  => $row->name,
								'api_source' 	=> "S2H",
								'booking_id'    => $registration_id,
								'message'	    => 'Pre-booking registration updated successfully',
								'status	'     	=> 'success',
							];
							$lid = $this->Salesforce_to_hiims->add_prebooking_list($dataarr);
							$logData = [
								'end_point'  => 'add_prebooking',
								'post_id'    => $lid,
								'pay_load'   => json_encode($params, true),
								'response'   => 'OK',
								'ip_address' => $ip_address,
								'source'     => 'S2H',
								'status'     => 'success',
								'error_code' => REST_Controller::HTTP_OK
							];
							checkSfApiLogs($logData);
						}
					}
				}
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
				$logData = [
					'end_point'  => 'add_prebooking',
					'pay_load'   => json_encode($params, true),
					'status'     => 'failed',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				return;
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			$logData = [
				'end_point'  => 'add_prebooking',
				'pay_load'   => json_encode($params, true),
				'response'   => 'Unauthorized: No token provided',
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
	}

	public function add_registration_post()
	{
		$headers = $this->input->request_headers();
		$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		if (isset($headers['Authorization']) && !empty($headers['Authorization'])) {
			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if ($decodedToken['status']) {

				$rawData 		 = json_decode(file_get_contents('php://input'), true);
				$loginUserID 	 = 775;
				$UserGroupID	 = 26;
				$doctor_id       = $rawData['doctor_id'];
				$pinCode = $rawData['pin_code'];
				if (isset($rawData) && count($rawData) > 0) {
					if (!empty($doctor_id) && isset($rawData['doctor_id'])) {
						$validationRules['doctor_id'] = [
							'numeric' 	=> 'Doctor ID must be a number',
							'exists' 	=> ['table' => 'doctor', 'column' => 'id', 'message' => 'Doctor does not exist']
						];
					}
					$validationRules = [
						'branch_id' => [
							'required' 	=> 'Branch Id is required',
							'numeric' 	=> 'Branch ID must be a number',
							'exists' 	=> ['table' => 'branch', 'column' => 'id', 'message' => 'Branch does not exist']
						],


						'patient' => [
							'required' => 'Parent Name is required',
						],
						// 'father_name' => [
						// 	'required' => 'Father Name is required',
						// ],
						'aadhar_card_no' => [
							'numeric' 	=> 'Aadhar Card No must be a number',
							'min_length' => ['value' => 16, 'message' => 'Aadhar Card No must be at least 16 digits'],
							'max_length' => ['value' => 16, 'message' => 'Aadhar Card No cannot exceed 16 digits']
						],

						'gender' => [
							'required' => 'Gender is required',
							'in_list' => [
								'values' => ["Male", "Female"],
								'message' => 'Gender must be one of: Male, Female'
							]
						],

						// 		'age' => [
						// 			'required' 	=> 'Age is required',
						// 			'numeric' 	=> 'Age must be a number',
						// 		],
						'contact_number' => [
							'required' 	 => 'Phone Number is required',
							'numeric' 	 => 'Phone Number must be a number',
							//'duplicate_exists' => ['table' => 'registration', 'column' => 'contact_number', 'message' => 'Patient! Already Exist with given mobile number'],
							'min_length' => ['value' => 10, 'message' => 'Phone number must be at least 10 digits'],
							'max_length' => ['value' => ($pinCode == 777777) ? 12 : 10, 'message' => 'Phone number cannot exceed 10 digits']
						],
						'whatsapp_no' => [
							'numeric' 	 => 'Whatsapp Number must be a number',
							'min_length' => ['value' => 10, 'message' => 'Whatsapp number must be at least 10 digits'],
							'max_length' => ['value' => ($pinCode == 777777) ? 12 : 10, 'message' => 'Whatsapp number cannot exceed 10 digits']
						],

						'email_address' => [
							'email'	   => 'Email address is not valid',
						],
						'pin_code' => [
							'required' 	=> 'Pincode is required',
							'numeric' 	=> 'Pincode must be a number',
							'exists' 	=> ['table' => 'area', 'column' => 'pincode', 'message' => 'Pincode does not exist']
						],
						'address' => [
							'required' 	=> 'Address is required',
						],
						'area_id' => [
							'required' 	=> 'Area Id is required',
							'numeric' 	=> 'Area Id must be a number',
							'exists' 	=> ['table' => 'area', 'column' => 'id', 'message' => 'Area Id does not exist']
						],
						// 'occupation'=>[
						// 	'required' 	=> 'Occupation is required',
						// ],
						'area' => [
							'required' 	=> 'Area is required',
						],
						'state' => [
							'required' 	=> 'State is required',
						],
						'tehsil' => [
							'required' 	=> 'Tehsil is required',
						],
						'country' => [
							'required' => 'Country is required',
							'in_list'  => [
								'values' => ['Nepal', 'India', 'Out of India', 'Pakistan', 'Ooi', 'OOI'],
								'message' => 'Country must be one of: Nepal, India, Out of India,Pakistan'
							]
						],

						'marital_status' => [
							'required' => 'Marital Status is required',
							'in_list' => [
								'values' => ["Single", "Married", "Other"],
								'message' => 'Marital Status must be one of: Single, Married, Other'
							]

						],
						// 		'addiction' => [
						// 			'in_list' => [
						// 				'values' => ["Alcohol","Smoking","Tobacco","Drugs","Other"],
						// 				'message' => 'Addiction must be one of: Alcohol, Smoking,Tobacco,Drugs,Other'
						// 			]	
						// 		],

						'patient_type' => [
							'required' => 'Patient Type is required',
							// 			'in_list' => [
							// 				'values' => ["NORMAL","CGHS","DGHS","CAPF","RGHS","Punjab Govt Employees","Himachal Govt Employees","TPA"],
							// 				'message' => 'Patient Type must be one of: NORMAL, CGHS,DGHS,CAPF,RGHS,Punjab Govt Employees,Himachal Govt Employees,TPA'
							// 			]
						],
						// 'diagnosis' => [
						// 	'required' 			=> 'Diagnosis is required',
						// 	'diagnosis_exists' 	=> ['table' => 'diagnosis', 'column' => 'code', 'message' => 'Diagnosis code does not exist']
						// ],

						// 'height' => [
						// 	'required' => 'Height is required',
						// ],
						// 'weight' => [
						// 	'required' => 'Weight is required',
						// ],
						// 		'bloodgroup' => [
						// 			'required' => 'Blood Group Type is required',
						// 			'in_list' => [
						// 				'values' => ["A+","A-","B+","B-","O+","O-","AB+","AB-"],
						// 				'message' => 'Blood Group Type must be one of: A+, A-,B-,O+,O-,AB+,AB-'
						// 			]
						// 		],
						'allergies' => [
							'required' => 'Allergies is required',
							// 'in_list' => [
							// 	'values' => ["yes","no"],
							// 	'message' => 'Allergies must be one of: yes,no'
							// ]
						],
						'surgeries' => [
							'required' => 'Surgeries is required',
							// 'in_list' => [
							// 	'values' => ["yes","no"],
							// 	'message' => 'Surgeries must be one of: yes,no'
							// ]
						],
						'diet_type' => [
							'required' => 'Diet Type is required',
							// 'in_list' => [
							// 	'values' => ["Veg","Non-Veg"],
							// 	'message' => 'Diet Type must be one of: Veg,Non-Veg'
							// ]
						],
						'appointment_date' => [
							'required' => 'Appointment Date is required',
							'date' => [
								'format' => 'Y-m-d',
								'message' => 'Appointment Date must be a valid date (YYYY-MM-DD)',
							],
						],
						'appointment_time' => [
							'required' 			=> 'Appointment Time is required',
							'appointment_time' 	=> 'Appointment Time must be a valid time in HH:MM:SS format'
						],
						'source_uuid' => [
							'required' 	=> 'Source uuid is required',
						],
						'source' => [
							'required' 	=> 'Source is required',
						],

						'agent_id' => [
							'required' 	=> 'Agent id is required',
						],

					];



					// Run Validation
					$this->load->library('ApiValidation');

					$this->apivalidation = new ApiValidation($this->db);
					$this->apivalidation->validate($validationRules);

					$dia = $this->db->select('id')->where('code', $rawData['diagnosis'])->get('diagnosis')->row_array();
					if (empty($dia)) {
						$this->response([
							'status' => false,
							'errors' => [
								"diagnosis" => "Diagnosis code does not exist"
							]
						]);
						return;
					}

					$params = array(
						'branch_id' => 270,
						'patient' => $rawData['patient'],
						'doctor_id' => $rawData['doctor_id'],
						'parent_name' => $rawData['father_name'] ? $rawData['father_name'] : null,
						'gender' => $rawData['gender'],
						'age' => $rawData['patient_age'],
						'contact_number' => $rawData['contact_number'],
						'whatsapp_no' => $rawData['whatsapp_no'],
						'email_address' => $rawData['email_address'],
						'pin_code' => $rawData['pin_code'],
						'address' => $rawData['address'],
						'area_id' => $rawData['area_id'],
						'tehsil' => $rawData['tehsil'],
						'city' => $rawData['city'],
						'state' => $rawData['state'],
						'country' => $rawData['country'],
						'marital_status' => $rawData['marital_status'],
						'aadhar_card_no' => $rawData['aadhar_card_no'],
						'occupation' => $rawData['occupation'] ? $rawData['occupation'] : null,
						'height' => $rawData['height'],
						'weight' => $rawData['weight'],
						'blood_group' => $rawData['bloodgroup'],
						'allergies' => $rawData['allergies'],
						'surgeries' => $rawData['surgeries'],
						'diet_type' => $rawData['diet_type'],
						'addiction' => serialize($rawData['addiction']),
						'patient_type' => html_escape($rawData['patient_type'] ?? 'NORMAL'),
						'diagnosis' => $dia['id'] ?? '',
						'added_by' => $loginUserID,
						'saleforce_registrationid' => $rawData['source_uuid'],
						'api_source' => "S2H",
						'saleforce_crone' => 'yes',
						'agent_id' => $rawData['agent_id'],
						'jshealth_card_no' => $rawData['Virtual_Swadeshi_Health_Card_No__c'] ?? null,
						'created_at' => $rawData['reg_date'] ? $rawData['reg_date'] :  date('Y-m-d H:i:s'),
					);
					$patientExist = $this->Registration_model->check_patient_exist_by_contact_api($rawData['contact_number']);
					if (
						(isset($patientExist['s_uhid']) && !empty($patientExist['s_uhid']))
						||
						($rawData['contact_number'] == $patientExist['contact_number'])
					) {
						$this->response([
							'status'  => true,
							'message' => 'Patient! Already Exist with given mobile number',
							'uhid'    => $patientExist['s_uhid']
						], REST_Controller::HTTP_OK);
						$logData = [
							'end_point'  => 'add_registration',
							'response'   => 'Patient! Already Exist with given mobile number',
							'pay_load'   => json_encode($params, true),
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'failed',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
						return;
					} else if (isset($patientExist['uhid']) && !empty($patientExist['uhid'])) {
						$this->response([
							'status'  => true,
							'message' => 'Patient! Already Exist with given mobile number',
							'uhid'    => $patientExist['uhid']
						], REST_Controller::HTTP_OK);
						$logData = [
							'end_point'  => 'add_registration',
							'response'   => 'Patient! Already Exist with given mobile number',
							'pay_load'   => json_encode($params, true),
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'failed',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
						return;
					}




					$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
					if ($areaName) {
						$params['area'] = $areaName;
					}

					$lastUhid = trim((string) $this->Registration_model->get_salesforcebranch_last_uhid($params['branch_id']));
					$branchCode = trim((string) $this->Branch_model->get_branch_code($params['branch_id']));

					$currentYear = date('Y');
					$lastYear = substr($lastUhid, -4);
					$uhidNo = 1;

					if ($lastUhid !== '' && $lastYear === $currentYear) {
						// Extract the sequence using the actual branch-code length.
						$lastSequence = substr($lastUhid, strlen($branchCode), -4);

						$uhidNo = (int) $lastSequence + 1;
					}
					$udih = $branchCode . sprintf('%02d', $uhidNo) . $currentYear;
					
					$check_pre_booking = $this->Api_model->get_exist_registration($params['saleforce_registrationid']);
					$query 		= $this->db->get_where('branch', ['id' => $params['branch_id']]);
					$row 		= $query->row();
					if ($check_pre_booking == 0) {
						$params['s_uhid'] = $udih;

						$registration_id = $this->Registration_model->add_registration($params);

						if($registration_id && isset($rawData['Virtual_Swadeshi_Health_Card_No__c']) && $rawData['Virtual_Swadeshi_Health_Card_No__c']){
							if($rawData['Virtual_Swadeshi_Health_Card_No__c']){
								$this->db->insert('arogya_card_assign_by_sf', [
									'card'        => $rawData['Virtual_Swadeshi_Health_Card_No__c']??'-',
									'sfuhid'      => $params['s_uhid']??'-',
									'phone'       => $rawData['contact_number']??'-',
									'assign_date' => $params['created_at']??'-'
								]);
								$sql = "INSERT INTO arogya_health_card_number (card_number) SELECT ? 
									WHERE NOT EXISTS (SELECT 1 FROM arogya_health_card_number where card_number = ?)";
								$this->db->query($sql, [$rawData['Virtual_Swadeshi_Health_Card_No__c'], $rawData['Virtual_Swadeshi_Health_Card_No__c'] ]);
							}
						}

						//$this->load->library('NetsuiteService');
						// $this->netsuiteservice->customerCreation(array_merge($params, ['patient_id' => $registration_id,
						// 					'visit_date' => $param['created_at'] ]));
						$this->response([
							'status'  => true,
							'message' => 'Registration successfully',
							'udih'    => $udih
						], REST_Controller::HTTP_OK);
						$dataarr = [
							'parent_uhid' 	=> $udih,
							'saleforce_id' 	=> $params['saleforce_registrationid'],
							'api_source' 	=> "S2H",
							'registration_id' => $registration_id,
							'message'	    => 'Registration successfully',
							'payload_data'  => json_encode($rawData, true),
							'status	'     	=> 'success',
						];
						$lid = $this->Salesforce_to_hiims->add_registration_list($dataarr);

						$logData = [
							'end_point'  => 'add_registration',
							'post_id'    => $lid,
							'response'   => 'Registration successfully',
							'pay_load'   => json_encode($rawData, true),
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'success',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
					} else {
						$registration = $this->Api_model->get_exist_registration($params['saleforce_registrationid']);
						$this->response([
							'status'  => true,
							'message' => 'Registration already exists',
							'udih'    => $registration->s_uhid
						], REST_Controller::HTTP_OK);
						$logData = [
							'end_point'  => 'add_registration',
							'pay_load'   => json_encode($rawData, true),
							'response'   => 'Registration already exists',
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'failed',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
					}
				}
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);
				$logData = [
					'end_point'  => 'add_registration',
					'response'   => 'Invalid Token',
					'pay_load'   => json_encode($rawData, true),
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				return;
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided',
			], REST_Controller::HTTP_BAD_REQUEST);
			$logData = [
				'end_point'  => 'add_registration',
				'response'   => 'Unauthorized: No token provided',
				'pay_load'   => json_encode($rawData, true),
				'ip_address' => $ip_address,
				'status'     => 'failed',
				'source'     => 'S2H',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
	}

	//pre-booking validation
	public function check_branch_validation($value)
	{
		if (!is_numeric($value)) {
			$this->form_validation->set_message('check_branch_validation', 'The {field} field must be a valid branch ID.');
			return FALSE;
		}
		$this->db->where('id', $value);
		$this->db->where('branch_status', 'active');
		$query = $this->db->get('branch');
		$count = $query->num_rows();

		if ($count == 0) {
			$this->form_validation->set_message('check_branch_validation', 'The {field} field must be valid.');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	public function check_type($value)
	{
		$allowed_types = array('opd', 'ipd', 'day_care');
		if (!in_array($value, $allowed_types)) {
			$this->form_validation->set_message('check_type', 'The {field} field must be one of: opd, ipd, day_care.');
			return FALSE;
		}
		return TRUE;
	}

	public function check_gender($value)
	{
		$allowed_gender = array('Male', 'Female',);
		if (!in_array($value, $allowed_gender)) {
			$this->form_validation->set_message('check_gender', 'The {field} field must be one of: Male, Female.');
			return FALSE;
		}
		return TRUE;
	}

	public function check_prebooking_post()
	{
		$headers = $this->input->request_headers();
		$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		if (isset($headers['Authorization']) && !empty($headers['Authorization'])) {
			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if ($decodedToken['status']) {

				if (isset($_POST) && count($_POST) > 0) {
					$params = array('source_uuid' => html_escape($this->input->post('source_uuid')));
					$check_pre_booking = $this->Api_model->exist_prebooking($params['source_uuid']);
					if ($check_pre_booking == 0) {
						$this->response([
							'status'  => false,
							'message' => 'Pre-booking registration not found',
							'data'    => 0
						], REST_Controller::HTTP_OK);
						$logData = [
							'end_point'  => 'check_prebooking',
							'response'   => 'Pre-booking registration not found',
							'pay_load'   => json_encode($params, true),
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'failed',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
					} else {
						$this->response([
							'status'  => true,
							'message' => 'Pre-booking registration has been done',
							'data'    => 1
						], REST_Controller::HTTP_OK);
						$logData = [
							'end_point'  => 'check_prebooking',
							'response'   => 'Pre-booking registration has been done',
							'pay_load'   => json_encode($params, true),
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'success',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
					}
				}
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);
				$logData = [
					'end_point'  => 'check_prebooking',

					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				return;
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided',
			], REST_Controller::HTTP_BAD_REQUEST);
			$logData = [
				'end_point'  => 'check_prebooking',
				'response'   => 'Unauthorized: No token provided',
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'    => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
	}

	public function createEasyEcomOrder_post()
	{
		$headerData = $this->input->request_headers();
		//$headParams = array('payload_data' => json_encode($headerData));
		//$this->db->insert('crm_test',$headParams);
		if ($headerData['Access-Token'] == 'JS14014') {
			$getJsonData = $this->security->xss_clean($this->input->raw_input_stream);
			$bodyParams = array('payload_data' => $getJsonData);
			$this->db->insert('crm_test', $bodyParams);
			//die;
			$request = json_decode(trim($getJsonData), TRUE);
			$ExistOrderID = $this->Api_model->getEasyEcomOrderExist($request['orders'][0]['order_id']);
			if (!empty($request) && empty($ExistOrderID)) {
				$param = '';
				$orderArr1 = array();
				$orderProductArr = array();
				$order = $request['orders'][0];
				$customerName = $order['customer_name'] ? $order['customer_name'] : 'EasyEcome';
				$param = array('easyecom_order_id' => $order['order_id'], 'customer_name' => $customerName, 'email' => $order['email'], 'address_line_1' => $order['address_line_1'], 'address_line_2' => $order['address_line_2'], 'city' => $order['city'], 'state' => $order['state'], 'country' => $order['country'], 'pin_code' => $order['pin_code'], 'order_quantity' => $order['order_quantity'], 'total_amount' => $order['total_amount'], 'total_shipping_charge' => $order['total_shipping_charge'], 'total_discount' => $order['total_discount'], 'payment_mode' => $order['payment_mode'], 'order_date' => $order['order_date'], 'easyecom_payload' => json_encode($order));
				$orderID = $this->Api_model->CreateEasyEcomOrder($param);
				foreach ($order['suborders'] as $subOrder) {
					$productDetails = $this->Warehouse_model->get_crm_product_id_by_sku($subOrder['AccountingSku']);
					//$productDetails['product_id'];
					$medicineDetails = $this->Medicine_model->get_medicine_by_product_id($productDetails['product_id']);
					//$orderArr2=array('producT_ID'=>$subOrder['product_id'],'quantity'=>$subOrder['item_quantity'],'barcode'=>'');
					$orderArr2 = array('producT_ID' => $medicineDetails['product_id'], 'quantity' => $subOrder['item_quantity'], 'barcode' => '');
					$orderArray[] = array_merge($orderArr1, $orderArr2);
					for ($i = 1; $i <= $subOrder['item_quantity']; $i++) {
						$discount = $subOrder['mrp'] - $subOrder['selling_price'];
						$orderProduct = array('medicine_id' => $medicineDetails['id'], 'product_id' => $medicineDetails['product_id'], 'medicine_name' => $medicineDetails['name'], 'unit_price' => $medicineDetails['price'], 'price' => $medicineDetails['price'], 'quantity' => 1, 'barcode' => '', 'prodcode' => $medicineDetails['prodcode'], 'hsn_code' => $medicineDetails['hsn_code'], 'gst_rate' => $medicineDetails['gst_rate'], 's_tax' => $medicineDetails['s_tax'], 'c_tax' => $medicineDetails['c_tax'], 'final_price' => round($subOrder['selling_price'], 2), 'discount' => round($discount, 2), 'gst_price' => round($subOrder['tax'], 2));
						$finalOrderProduct[] = array_merge($orderProductArr, $orderProduct);
						$totalDiscount += $discount;
					}
				}
				//start Save to order table 
				$area = $this->Api_model->get_area_by_pincode($order['pin_code']);
				$lastContact = $this->Api_model->get_last_order_contact_bybranch(EASYECOM_BRANCH_ID);
				$orderType = $order['payment_mode'] == 'COD' ? 'cod' : 'prepaid';
				if ($orderType == 'prepaid') {
					$advancAmount = $order['total_amount'];
				} else {
					$advancAmount = 0;
				}
				$newContact = "1010" . substr($lastContact, 4) + 1;
				$newOrder = array();
				$newOrder['branch_id'] = EASYECOM_BRANCH_ID;
				$newOrder['contact_no'] = $newContact;
				$newOrder['patient_admit_type'] = 'O';
				$newOrder['doctor_name'] = 'Easycome';
				$newOrder['customer_name'] = $customerName;
				$newOrder['email_address'] = $order['email'];
				$newOrder['gender'] = '';
				$newOrder['age'] = '';
				$newOrder['dob'] = '';
				$newOrder['address'] = $order['address_line_1'] . ' ' . $order['address_line_2'];
				$newOrder['state'] = $order['state'];
				$newOrder['district'] = '';
				$newOrder['tehsil'] = $order['city'];
				$newOrder['area'] = $area['name'];
				$newOrder['area_id'] = 216071;
				$newOrder['pin_code'] = $order['pin_code'];
				$newOrder['landmark'] = '';
				$newOrder['quantity'] =  $order['order_quantity'];
				$newOrder['disposition_remark'] = '';
				$newOrder['order_price'] = round($order['total_amount'], 2);
				$newOrder['discount'] = round($totalDiscount, 2);
				$newOrder['discount_approved_by'] = '509';
				$newOrder['advance_amount'] = $advancAmount;
				$newOrder['recieved_amount'] = $order['total_amount'];
				$newOrder['payment_mode'] = $order['payment_mode'];
				$newOrder['payment_method'] = $order['payment_mode'];
				$newOrder['delivery_charges'] = $order['total_shipping_charge'];
				$newOrder['created_at'] = $order['order_date'];
				$newOrder['warehouse_id'] = 849;
				$newOrder['order_type'] = $orderType;
				$newOrder['remark'] = $order['marketplace'];
				$orderId = $this->Order_model->add_retail_order($newOrder);
				//echo $this->db->last_query();
				//die;
				if ($orderId) {

					$totalTax = 0;
					foreach ($finalOrderProduct as $key => $orderProduct) {
						$finalOrderProduct[$key]['order_id'] = $orderId;
						$totalTax += $totalGST;
					}
					if ($finalOrderProduct) {
						$this->Order_model->add_order_product($finalOrderProduct);
					}

					$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
					$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no'] + 1);
					$invoice['order_id'] = $orderId;
					$invoice['branch_id'] = EASYECOM_BRANCH_ID;
					$invoice['patient_name'] = $customerName;
					$invoice['patient_location'] = $order['state'];
					$invoice['patient_address'] = $order['address_line_1'] . ' ' . $order['address_line_2'];
					$invoice['billing_location'] = $order['address_line_1'] . ' ' . $order['address_line_2'];
					$invoice['company_initials'] = 'JS';
					$invoice['year'] = date('Y');
					$invoice['month'] = date('m');
					$invoice['serial_no'] = $newSerialNo;
					$invoice['payment_type'] = 'product';
					$invoice['payment_status'] = 'paid';
					$invoice['added_by'] = '';
					$invoiceID = "JS/" . date('Y') . '/' . date('m') . '/' . $newSerialNo;
					$invoice['amount_with_tax'] = round($order['total_amount'], 2);
					$invoice['amount_without_tax'] = $order['total_amount'] - $order['total_tax'];
					$invoice['gst_amount'] = round($order['total_tax'], 2);
					$invoice['patient_type'] = 'Easyecom';
					$invoice['created'] = $order['order_date'];

					$newInvoiceID = $this->Patient_invoices_model->add_invoice($invoice);
					if ($newInvoiceID > 0) {
						$pushOrder = array(
							"SALE_ID" => $orderId,
							"H_AGENT_ID" => "0",
							"Contact_No" => $newContact,
							"Customer_FName" => $customerName,
							"Address" => $order['address_line_1'] . ' ' . $order['address_line_2'],
							"Gender" => "M",
							"Age" => "",
							"AREA_ID" => 216071,
							"Landmark" => '',
							"Disposition_Remark" => $order['marketplace'],
							"ORDER_PRICE" => round($order['total_amount'], 2),
							"DISCOUNT" => round($totalDiscount, 2),
							"DELIVERY_CHARGES" => $order['total_shipping_charge'],
							"AdvanceAmount" => $advancAmount,
							"ORDER_DATE" => date("Y-m-d", strtotime($order['order_date'])),
							"Warehouse_id" => 849,
							"patientType" => 'O',
							"orderProducts" => $orderArray
						);

						$getRetail = $this->Kansoft_api_model->pushEasyecomrOrder($orderType, $pushOrder);
						$pushOrderData = json_encode($pushOrder);
						if ($getRetail->status == 1) {
							$delivery_status = 'new';
							$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'response_id' => $getRetail->data->id, 'status' => $getRetail->status, 'delivery_status' => $delivery_status);
							$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
						} else {
							$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'status' => 0, 'delivery_status' => 'pending');
							$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
						}
					}
					//End Save to order table 
					//log_message('info', 'SKB'.$param);
					$updparam = array();
					$updparam['order_id'] = $orderId;
					$updparam['kansoft_order_id'] = $getRetail->data->id;
					$updparam['contact_num'] = $newContact;
					$orderID = $this->Api_model->UpdateEasyEcomOrder($order['order_id'], $updparam);
					$orderID = 0;
					if ($orderID > 0) {
						$this->response([
							'status'  => true,
							'message' => 'Order created successfully',
							'data'    => 1
						], REST_Controller::HTTP_OK);
					} else {
						$this->response([
							'status'  => false,
							'message' => 'Order can not create',
							'data'    => 0
						], REST_Controller::HTTP_OK);
					}
				}
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Access-Token Error',
				'data'    => 0
			], REST_Controller::HTTP_OK);
		}
	}

	public function camp_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'camp',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'camp',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
			}

			$start_date = $this->input->get('start_date');
			$end_date   = $this->input->get('end_date');

			if (!empty($start_date) && empty($end_date)) {
				$logData = [
					'end_point'  => 'camp',
					'response'   => 'End date is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'End date is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				// throw new Exception('End date is required', REST_Controller::HTTP_OK);
			}

			if (!empty($end_date) && empty($start_date)) {
				$logData = [
					'end_point'  => 'camp',
					'response'   => 'Start date is required',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Start date is required',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
				// throw new Exception('Start date is required', REST_Controller::HTTP_OK);
			}

			if (!empty($start_date) && !empty($end_date)) {
				if (strtotime($end_date) < strtotime($start_date)) {
					$logData = [
						'end_point'  => 'camp',
						'response'   => 'End date cannot be smaller than start date',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					$this->response([
						'status'  => false,
						'message' => 'End date cannot be smaller than start date',
					], REST_Controller::HTTP_BAD_REQUEST);

					return;
					//throw new Exception('End date cannot be smaller than start date', REST_Controller::HTTP_OK);
				}

				$startDate = new DateTime($start_date);
				$endDate   = new DateTime($end_date);
				$diff      = $startDate->diff($endDate);

				if ($diff->m > 6 || $diff->y > 0) {
					$logData = [
						'end_point'  => 'camp',
						'response'   => 'The difference between start date and end date cannot be more than 6 months',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'    => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					$this->response([
						'status'  => false,
						'message' => 'The difference between start date and end date cannot be more than 6 months',
					], REST_Controller::HTTP_BAD_REQUEST);

					return;
					//throw new Exception('The difference between start date and end date cannot be more than 6 months', REST_Controller::HTTP_OK);
				}
			}

			$camps = $this->ApiV1_model->getDoctorCamps($start_date, $end_date);

			if ($camps) {
				$this->response([
					'status'  => true,
					'message' => 'Camp List',
					'data'    => $camps
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'camp',
					'response'   => 'OK',
					'pay_load'   => json_encode($camps, true),
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'camp',
					'response'   => 'No camp found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No camp found',
				], REST_Controller::HTTP_OK);

				return;

				// throw new Exception('No camp found', REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function doctors_get()
	{
		try {
			$headers = $this->input->request_headers();
			$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
			if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
				$logData = [
					'end_point'  => 'doctor',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
			}

			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'doctor',
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST);

				return;
			}

			$doctors = $this->ApiV1_model->getDoctors();

			if ($doctors) {
				$this->response([
					'status'  => true,
					'message' => 'Doctor List',
					'data'    => $doctors
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'doctor',
					'response'   => 'OK',
					'pay_load'   => json_encode($doctors, true),
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$logData = [
					'end_point'  => 'doctor',
					'response'   => 'No doctor found',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
				$this->response([
					'status'  => false,
					'message' => 'No doctor found',
				], REST_Controller::HTTP_OK);

				return;
			}
		} catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function create_order_post()
	{
		$headers 					= $this->input->request_headers();
		$headers['Authorization'] 	= 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';

		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		// Check for Authorization Token
		if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided'
			], REST_Controller::HTTP_BAD_REQUEST);
			$logData = [
				'end_point'  => 'create_order',
				'response'   => 'Unauthorized: No token provided',
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}

		// Validate JWT Token
		$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
		if (!$decodedToken['status']) {
			$this->response([
				'status'  => false,
				'message' => 'Invalid Token'
			], REST_Controller::HTTP_BAD_REQUEST);
			$logData = [
				'end_point'  => 'create_order',
				'response'   => 'Invalid Token',
				'pay_load'   => json_encode($order, true),
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}


		// Decode JSON Input
		$rawData 		 = json_decode(file_get_contents('php://input'), true);
		$country 		 = $rawData['country'];
		$alternate_phone = $rawData['alternate_phone'];
		$patient_uhid 	 = $rawData['patient_uhid'];
		$order_type 	 = $rawData['order_type'];
		$replacement_type = $rawData['replacement_type'];
		// Validation Rules
		$validationRules = [
			// 'branch_id' => [
			// 	'numeric' 	=> 'Branch ID must be a number',
			// 	'exists' 	=> ['table' => 'branch', 'column' => 'id', 'message' => 'Branch does not exist']
			// ],


			'order_type' => [
				'required' => 'Order Type is required',
				'in_list'  => [
					'values' => ['cod', 'prepaid', 'advance_amount'],
					'message' => 'Order Type must be one of: cod, prepaid, advance_amount'
				]
			],
			'doctor_id' => [
				'required' 	=> 'Doctor Id is required',
				'numeric' 	=> 'Doctor ID must be a number',
				'exists' 	=> ['table' => 'doctor', 'column' => 'id', 'message' => 'Doctor does not exist']
			],

			'last_name' => [
				'required' => 'Last Name is required',
			],
			'email' => [
				'email'	   => 'Email address is not valid',
			],
			'gender' => [
				'required' => 'Gender is required',
				'in_list' => [
					'values' => ['M', 'F'],
					'message' => 'Gender must be one of: M, F'
				]
			],
			// 			'dob' => [
			// 				'dob' => 'Date of birth must be a valid date and cannot be in the future', 
			// 			],
			'age' => [
				'numeric' 	=> 'Age must be a number',
			],
			// 			'country' => [
			// 				'required' => 'Country is required',
			// 				'in_list'  => [
			// 					'values' => ['Nepal', 'India', 'Out of India','Pakistan'],
			// 					'message' => 'Country must be one of: Nepal, India, Out of India,Pakistan'
			// 				]
			// 			],

			'pin_code' => [
				'required' 	=> 'Pincode is required',
				'numeric' 	=> 'Pincode must be a number',
				'exists' 	=> ['table' => 'area', 'column' => 'pincode', 'message' => 'Pincode does not exist']
			],
			'state' => [
				'required' 	=> 'State is required',
			],
			'district' => [
				'required' 	=> 'District is required',
			],
			'tehsil' => [
				'required' 	=> 'Tehsil is required',
			],
			'area_id' => [
				'required' 	=> 'Area Id is required',
				'numeric' 	=> 'Area Id must be a number',
				'exists' 	=> ['table' => 'area', 'column' => 'id', 'message' => 'Area Id does not exist']
			],
			'address' => [
				'required' 	=> 'Address is required',
			],
			'order_date' => [
				'required' => 'Order Date is required',
				'date' => [
					'format' => 'Y-m-d',
					'message' => 'Order Date must be a valid date (YYYY-MM-DD)',
				],
			],
			'order_time' => [
				'required' 	=> 'Order Time is required',
				'time' 		=> 'Order Time must be a valid time in HH:MM:SS format'
			],

			'selected_medicine_id' => [
				'required' => 'At least one medicine must be selected',
				'selected_medicine' => true
			],
			'order_total' => [
				'required' 	=> 'Order total is required',
				'numeric' 	=> 'Order total must be a numeric',
			],

			'discount' => [
				'numeric' 	=> 'Order total must be a numeric',
			],
			'advance_amount' => [
				'is_advance' => 'Advance amount must be a numeric'
			],
			'payable_amount' => [
				'required' 	=> 'Payable amount is required',
				'numeric' 	=> 'Payable amount must be a numeric',
			],
			// 'recieved_amount' => [
			// 	'required' 	=> 'Recieved amount is required',
			// 	'numeric' 	=> 'Recieved amount must be a numeric',
			// ],
			'due_amount' => [
				'is_advance' => 'Advance amount must be a numeric'
			],
			// 'sf_order_id' => [
			// 	'required' 	=> 'salesforce order id is required',
			// 	'exists' 	=> ['table' => 'orders', 'column' => 'sf_order_id', 'message' => 'salesforce order id already exist']
			// ],

			// 			'payment' => [
			// 				'required' => 'Payment information is required.',
			// 				'payment'  => true  
			// 			]
		];

		if (!isset($rawData['repush'])) {
			$validationRules['sf_order_id'] =
			 [
				'required' 	=> 'salesforce order id is required',
				'exists' 	=> ['table' => 'orders', 'column' => 'sf_order_id', 'message' => 'salesforce order id already exist']
			];

		}
		if (!empty($patient_uhid)) {
			$validationRules['patient_uhid'] = [
				'reg_exists' 	=> ['table' => 'registration', 'column' => 'uhid|s_uhid', 'message' => 'Uhid does not exist']
			];
		}
		if ((!empty($order_type) && $order_type !== 'cod') || ($order_type === 'prepaid' && empty($replacement_type))) {
			$validationRules['payment'] = [
				'required' => 'Payment information is required.',
				'payment'  => true
			];
		}

		if ($order_type == 'cod'  && !empty($replacement_type)) {
			$validationRules['replacement_type'] = [
				'required' => 'Replacement type orders could not push under COD',
				'payment'  => true
			];
		}
		if ($order_type == 'advance_amount') {
			$validationRules['due_amount'] = [
				'rules'  => 'required|greater_than[0]',
				'errors' => [
					'required'      => 'Due amount is required.',
					'greater_than'  => 'Due amount should be greater than 0.'
				]
			];
		}

		if (!empty($alternate_phone) && $country === "India") {
			$validationRules['alternate_phone'] = [
				'required' 	 => 'Alternate Phone Number is required',
				'numeric' 	 => 'Alternate Phone Number must be a number',
				'min_length' => ['value' => 10, 'message' => 'Alternate Phone number must be at least 10 digits'],
				'max_length' => ['value' => 10, 'message' => 'Alternate Phone number cannot exceed 10 digits']
			];
		}
		if (!empty($alternate_phone) && $country != "India") {
			$validationRules['alternate_phone'] = [
				'required' => 'Alternate Phone Number is required',
				'numeric'  => 'Alternate Phone Number must be a number',
			];
		}

		if ($country === "India") {

			if ($rawData['phone'] != $rawData['shippingphone']) {
				$validationRules['shippingphone'] = [
					'required' 	 => 'Phone Number is required',
					'numeric' 	 => 'Phone Number must be a number',
					'min_length' => ['value' => 10, 'message' => 'Phone number must be at least 10 digits'],
					'max_length' => ['value' => 10, 'message' => 'Phone number cannot exceed 10 digits']
				];
			} else {
				$validationRules['phone'] = [
					'required' 	 => 'Phone Number is required',
					'numeric' 	 => 'Phone Number must be a number',
					'min_length' => ['value' => 10, 'message' => 'Phone number must be at least 10 digits'],
					'max_length' => ['value' => 10, 'message' => 'Phone number cannot exceed 10 digits']
				];
			}
		} else {

			$validationRules['phone'] = [
				'required' => 'Phone Number is required',
				'numeric'  => 'Phone Number must be a number',
			];
		}

		// Run Validation
		$this->load->library('ApiValidation');

		$this->apivalidation = new ApiValidation($this->db);
		$this->apivalidation->validate($validationRules);

		$sf_order_id_count 		=  $this->ApiV1_model->CheckSaleforceOrder(trim($rawData['sf_order_id']));

		if (isset($rawData['repush']) && !empty($rawData['repush'])) {
			$repush 				= 1;
		} else {
			$repush					= 0;
		}

		if ($sf_order_id_count == 0) {

			//$branchId			=	$rawData['branch_id'];
			$branchId           =  1;
			$doctor_id			=	$rawData['doctor_id'];
			$branchDeatil		=	$this->Branch_model->get_branch($branchId);

			$doctorDetail		=	$this->Doctor_model->get_doctor($doctor_id);
			$selectedMedicineID	=	$rawData['selected_medicine_id'];
			if (is_array($selectedMedicineID) && isset($selectedMedicineID)) {
				$orderArr1	=	array();
				$orderProductArr = array();

				$totalQty = $totalPrice = $totalPrice = $productPrice = 0;
				foreach ($selectedMedicineID as $key => $item) {
					$medicineDetails = $this->Warehouse_model->get_crm_master_product($key);
					$medicineDetails = $medicineDetails[0];
					$totalQty += $item['qty'];
					$totalPrice += $item['qty'] * $medicineDetails['cost'];
					$productPrice += $item['qty'] * $medicineDetails['cost'];

					$orderArr2		=	array('producT_ID' => $medicineDetails['product_id'], 'quantity' => $item['qty'], 'barcode' => '');
					$orderArray[]	=	array_merge($orderArr1, $orderArr2);

					for ($i = 1; $i <= $item['qty']; $i++) {
						$orderProduct = array('medicine_id' => $medicineDetails['id'], 'product_id' => $medicineDetails['product_id'], 'medicine_name' => $medicineDetails['name'], 'unit_price' => $medicineDetails['cost'], 'price' => $medicineDetails['cost'], 'quantity' => 1, 'barcode' => "", 'prodcode' => $medicineDetails['sku'], 'hsn_code' => $medicineDetails['product_tax_code'], 'gst_rate' => $medicineDetails['tax_rule_name'], 's_tax' => 0, 'c_tax' => 0);
						$finalOrderProduct[] = array_merge($orderProductArr, $orderProduct);
					}
				}
			}
			if ($rawData['phone'] != $rawData['shippingphone']) {
				$rawData['phone'] = $rawData['shippingphone'];
			}
			$branchId                      = 270;
			$order 						   = array();
			$order['branch_id']            = $branchId;
			$order['patient_uhid']         = $rawData['patient_uhid'] ? $rawData['patient_uhid'] : null;
			$order['patient_admit_type']   = "opd";
			$order['doctor_name']          = $doctorDetail ? $doctorDetail['name'] : '';
			$order['contact_no']           = $rawData['phone'];
			$order['alternate_no']         = $rawData['alternate_phone'];
			$order['customer_name']        = $rawData['first_name'] . ' ' . $rawData['last_name'];
			$order['email_address']        = $rawData['email'];
			$order['address']              = $rawData['address'];
			$order['state']                = $rawData['state'];
			$order['district']             = $rawData['district'];
			$order['tehsil']               = $rawData['tehsil'];
			$order['area']                 = $rawData['area'];
			$order['area_id']              = $rawData['area_id'];
			$order['pin_code']             = $rawData['pin_code'];
			$order['gender']               = $rawData['gender'];
			$order['dob']                  = $rawData['dob'];
			$order['order_price']          = $rawData['order_total'];
			$order['age']                  = $rawData['age'];
			$order['landmark']             = $rawData['landmark'];
			$order['remark']               = $rawData['remark'];
			$order['disposition_remark']   = $rawData['disposition_remark'];
			$order['symptoms']             = $rawData['symptoms'];
			$order['problem']              = $rawData['problems'];
			$order['discount']             = isset($rawData['discount']) ? $rawData['discount'] : 0;
			$order['discount_approved_by'] = '509';
			$order['delivery_charges']     = isset($rawData['delivery_charge']) ? $rawData['delivery_charge'] : 0;
			$order['warehouse_id']         = $branchDeatil['branch_id'];
			$order['order_detail']         = serialize($orderArray);
			$order['order_type']           = $rawData['order_type'];
			$order['created_at']           = $rawData['order_date'] . ' ' . $rawData['order_time'];
			$order['recieved_amount']      = $rawData['recieved_amount'] ? $rawData['recieved_amount'] : 0;
			$order['due_amount']           = $rawData['due_amount'];
			//$order['country']              = $rawData['country'];
			$order['api_source']           = 'S2H';
			$order['saleforce_crone']      = 'yes';
			$order['sf_order_id']          = $rawData['sf_order_id'];
			$order['sf_agent_id ']         = $rawData['agent_id'];
			if (!empty($rawData['advance_amount'])) {
				$order['advance_amount'] = $rawData['advance_amount'];
			}
			if ($rawData['order_type'] == 'prepaid') {
				$order['advance_amount'] = $rawData['recieved_amount'];
			}

			$areaName	=	$this->Order_model->get_area_name_by_areaid($order['area_id']);
			if ($areaName) {
				$order['area'] = $areaName;
			}

			$order['transactionid']		=  $rawData['payment']['transaction_id'] ?? '';
			$order['payment_mode']		=  $rawData['payment']['payment_mode'] ?? '';
			$order['payment_method']	=  $rawData['payment']['payment_method'] ?? '';
			$order['payment_date']		=  (isset($rawData['payment']['transaction_date'])) ? date('Y-m-d', strtotime($rawData['payment']['transaction_date'])) : '';
			$order['payment'] 			=  ($rawData['payment']) ? json_encode($rawData['payment']) : '';
			$order['replacement_type']	=  $rawData['replacement_type'] ?? '';
			$order['sf_order_number']	=  $rawData['order_number'] ?? '';

			$orderId = $this->Order_model->add_retail_order($order);

			/**New Code */

			if ($orderId) {
				$totalTax = 0;
				$disPercentage = 0;
				if (!empty($order['discount'])) {
					$disPercentage = ($order['discount'] * 100) / $totalPrice;
					$productPrice  = $productPrice - $order['discount'];
				}

				foreach ($finalOrderProduct as $key => $orderProduct) {
					$finalOrderProduct[$key]['order_id'] = $orderId;
					$discount = ($orderProduct['price'] * $disPercentage) / 100;
					$finalOrderProduct[$key]['discount'] = round($discount, 2);
					$finalPrice = $orderProduct['price'] - round($discount, 2);
					$finalOrderProduct[$key]['final_price'] = round($finalPrice, 2);
					$totalGST = number_format($finalPrice - ($finalPrice * (100 / (100 + $orderProduct['gst_rate']))), 2);
					$finalOrderProduct[$key]['gst_price'] = round($totalGST, 2);
					$totalTax += $totalGST;
				}

				if ($finalOrderProduct) {
					$this->Order_model->add_order_product($finalOrderProduct);
				}

				//add order invoice start here
				$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no'] + 1);
				$invoice['order_id'] = $orderId;
				$invoice['branch_id'] = $order['branch_id'];
				$invoice['patient_name'] = $order['customer_name'];
				$invoice['patient_location'] = $order['state'];
				$invoice['patient_address'] = $order['address'];
				$invoice['billing_location'] = $order['address'];
				$invoice['company_initials'] = 'JS';
				$invoice['year'] = date('Y');
				$invoice['month'] = date('m');
				$invoice['serial_no'] = $newSerialNo;
				$invoice['payment_type'] = 'product';
				$invoice['payment_status'] = 'paid';
				$invoice['added_by'] = 509;
				$invoiceID = "JS/" . date('Y') . '/' . date('m') . '/' . $newSerialNo;
				$invoice['amount_with_tax'] = $totalPrice;
				$invoice['amount_without_tax'] = $totalPrice - $totalTax;
				$invoice['gst_amount'] = $totalTax;
				$invoice['patient_type'] = 'free_medicine';
				$newInvoiceID = $this->Patient_invoices_model->add_invoice($invoice);
				//add order invoice end here

				$kansoftBranchId = $order['warehouse_id'];

				if ($rawData['order_type'] == 'prepaid') {
					$AdvanceAmount =  $productPrice;
				} else if ($rawData['order_type'] == 'advance_amount') {
					$AdvanceAmount =  $rawData['recieved_amount'];
				} else {
					$AdvanceAmount = 0;
				}
				$pushOrder = array(
					"SALE_ID" => $orderId,
					"H_AGENT_ID" => "0",
					"Contact_No" => $order['contact_no'],
					"Customer_FName" => $order['customer_name'],
					"Address" => $order['address'],
					"Gender" => $order['gender'],
					"Age" => $order['age'],
					"AREA_ID" => $order['area_id'],
					"Landmark" => $order['landmark'],
					"Disposition_Remark" => $order['disposition_remark'],
					"ORDER_PRICE" => $productPrice,
					"DISCOUNT" => $order['discount'] ? $order['discount'] : 0,
					"DELIVERY_CHARGES" => $order['delivery_charges'] ? $order['delivery_charges'] : 0,
					"AdvanceAmount" => $AdvanceAmount ? $AdvanceAmount : 0,
					"ORDER_DATE" => $rawData['order_date'],
					"Warehouse_id" => $kansoftBranchId,
					"patientType" => 'O',
					"international" => $rawData['international'],
					"replacement_type" => $replacement_type ?? '',
					"patient_phone" => $rawData['patient_phone'],
					"whatsapp_phone" => $rawData['whatsapp_phone'],
					"Alternate_Number" => $rawData['alternate_phone'],
					"caller_phone" => $rawData['caller_phone'],
					"order_number" => $rawData['order_number'],
					"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
					"orderProducts" => $orderArray,
				);

				$branchId = 0;
				$getRetail = $this->Warehouse_api_model->pushsaleforceOrderApi($rawData['order_type'], $pushOrder, $branchId);
				$pushOrderData = json_encode($pushOrder);
				if ($getRetail->status == 1) {
					$delivery_status = 'new order';
					$kansoft_id = $getRetail->data->id;
					$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'response_id' => $getRetail->data->id, 'status' => $getRetail->status, 'delivery_status' => $delivery_status);
					$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
				} else {
					$kansoft_id = isset($getRetail->data->id) ? $getRetail->data->id : "0";
					$delivery_status = 'pending';

					$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'status' => 0, 'delivery_status' => 'pending');
					$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
				}

				if ($getRetail && isset($getRetail->status) && $getRetail->status == 1) {
					$kensoft_status = 'success';
					$status 		= true;
				} else {
					$kensoft_status = 'failed';
					$status 		= false;
				}

				if ($delivery_status == 'pending') {
					$message = $getRetail->message;
				} else {
					$message = 'Order created successfully';
				}
				$dataarr = [
					'order_id' 	            => $orderId,
					'uhid'                  => $order['patient_uhid'],
					'saleforce_order_id' 	=> $order['sf_order_id'],
					'contact_number'        => $order['contact_no'],
					'payload_data'          => json_encode($order, true),
					'message'	            => $message,
					'order_type'            => $order['order_type'],
					'source'               => "S2H",
					'status	'     	        => $kensoft_status,
				];
				//pre($dataarr); die;
				$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);

				if ($orderId) {
					$logData = [
						'end_point'  => 'create_order',
						'post_id'  => $lid,
						'pay_load'  => json_encode($order, true),
						'response'   => $message,
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => $kensoft_status,
						'error_code' => REST_Controller::HTTP_OK
					];
					checkSfApiLogs($logData);
				}

				$this->response([
					'status'  => $status,
					'message' => $getRetail->message,
					'order_status' => $delivery_status,
					'orderId'	  => (int) $orderId,
					'kansoft_id' => $kansoft_id
				], REST_Controller::HTTP_OK);
			}

			/**New Code */
		} else if ($repush == 1 && $sf_order_id_count > 0) {
			$selectedMedicineID	=	$rawData['selected_medicine_id'];
			if (is_array($selectedMedicineID) && isset($selectedMedicineID)) {
				$orderArr1			=	array();
				$orderProductArr	=	array();

				$totalQty = $totalPrice = $totalPrice = $productPrice = 0;
				foreach ($selectedMedicineID as $key => $item) {
					$medicineDetails = $this->Warehouse_model->get_crm_master_product($key);
					$medicineDetails = $medicineDetails[0];
					$totalQty += $item['qty'];
					$totalPrice += $item['qty'] * $medicineDetails['cost'];
					$productPrice += $item['qty'] * $medicineDetails['cost'];

					$orderArr2		=	array('producT_ID' => $medicineDetails['product_id'], 'quantity' => $item['qty'], 'barcode' => '');
					$orderArray[]	=	array_merge($orderArr1, $orderArr2);

					for ($i = 1; $i <= $item['qty']; $i++) {
						$orderProduct = array('medicine_id' => $medicineDetails['id'], 'product_id' => $medicineDetails['product_id'], 'medicine_name' => $medicineDetails['name'], 'unit_price' => $medicineDetails['cost'], 'price' => $medicineDetails['cost'], 'quantity' => 1, 'barcode' => "", 'prodcode' => $medicineDetails['sku'], 'hsn_code' => $medicineDetails['product_tax_code'], 'gst_rate' => $medicineDetails['tax_rule_name'], 's_tax' => 0, 'c_tax' => 0);
						$finalOrderProduct[] = array_merge($orderProductArr, $orderProduct);
					}
				}
			}

			$orderDetail 		=  $this->Salesforce_to_hiims->get_order_detail($rawData['sf_order_id']);
			$orderId 			=  $orderDetail['id'];
			$kansoftBranchId    =  $orderDetail['warehouse_id'];

			if (!empty($orderDetail['discount'])) {
				$disPercentage = ($orderDetail['discount'] * 100) / $totalPrice;
				$productPrice  = $productPrice - $orderDetail['discount'];
			}

			if ($rawData['order_type'] == 'prepaid') {
				$AdvanceAmount =  $productPrice;
			} else if ($rawData['order_type'] == 'advance_amount') {
				$AdvanceAmount =  $orderDetail['recieved_amount'];
			} else {
				$AdvanceAmount = 0;
			}

			$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $rawData['phone'],
				"Customer_FName" => $orderDetail['customer_name'],
				"Address" => $orderDetail['address'],
				"Gender" => $orderDetail['gender'],
				"Age" => (isset($rawData['age']) && $rawData['age']) ? $rawData['age'] : $orderDetail['age'],
				"AREA_ID" => $orderDetail['area_id'],
				"Landmark" => $orderDetail['landmark'],
				"Disposition_Remark" => $orderDetail['disposition_remark'],
				"ORDER_PRICE" => $productPrice,
				"DISCOUNT" => $orderDetail['discount'] ? $orderDetail['discount'] : 0,
				"DELIVERY_CHARGES" => $orderDetail['delivery_charges'] ? $orderDetail['delivery_charges'] : 0,
				"AdvanceAmount" => $AdvanceAmount ? $AdvanceAmount : 0,
				"ORDER_DATE" => $rawData['order_date'],
				"Warehouse_id" => $kansoftBranchId,
				"patientType" => 'O',
				"international" => $rawData['international'],
				"replacement_type" => $replacement_type ?? '',
				"patient_phone" => $rawData['patient_phone'],
				"whatsapp_phone" => $rawData['whatsapp_phone'],
				"Alternate_Number" => $rawData['alternate_phone'],
				"caller_phone" => $rawData['caller_phone'],
				"order_number" => $rawData['order_number'],

				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
				"orderProducts" => $orderArray,
			);


			$branchId = 0;
			$getRetail = $this->Warehouse_api_model->pushsaleforceOrderApi($rawData['order_type'], $pushOrder, $branchId);
			$pushOrderData = json_encode($pushOrder);

			if ($getRetail->status == 1) {
				$delivery_status = 'new order';
				$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'response_id' => $getRetail->data->id, 'status' => $getRetail->status, 'delivery_status' => $delivery_status);
				$kansoft_id = $getRetail->data->id;
				$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
			} else {
				$delivery_status = 'pending';
				$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message);
				//$retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				$kansoft_id = "0";
				$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
			}
			//$this->db->where('sf_order_id', $rawData['sf_order_id']); 
			//$this->db->update('orders',['payload_data'=>json_encode($rawData,true)]);

			if ($getRetail && isset($getRetail->status) && $getRetail->status == 1) {
				$kensoft_status = 'success';
				$status 		= true;
			} else {
				$kensoft_status = 'failed';
				$status 		= false;
			}

			if ($delivery_status == 'pending') {
				$message = $getRetail->message;
			} else {
				$message = 'Salesforce Order repush successfully';
			}

			$dataarr = [
				'order_id' 	            => $orderId,
				'uhid'                  => $orderDetail['patient_uhid'],
				'saleforce_order_id' 	=> $orderDetail['sf_order_id'],
				'contact_number'        => $orderDetail['contact_no'],
				'payload_data'          => json_encode($orderDetail, true),
				'message'	            => $message,
				'order_type'            => $orderDetail['order_type'],
				'source'               => "S2H",
				'status	'     	        => $kensoft_status,
			];
			//pre($dataarr); die;
			$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);

			if ($orderId) {
				$logData = [
					'end_point'  => 'create_order',
					'post_id'  => $lid,
					'pay_load'  => json_encode($orderDetail, true),
					'response'   => $message,
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => $kensoft_status,
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			}

			$this->response([
				'status'  => $status,
				'message' => $getRetail->message,
				'order_status' => $delivery_status,
				'orderId'	  => (int) $orderId,
				'kansoft_id' => $kansoft_id
			], REST_Controller::HTTP_OK);
		} else {
			$logData = [
				'end_point'  => 'create_order',
				'response'   => 'Salesforce order already exists',
				'pay_load'  => json_encode($order, true),
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			//pre($logData);die;
			checkSfApiLogs($logData);

			$this->response([
				'status'  => false,
				'message' => 'Salesforce order already exists'
			], REST_Controller::HTTP_OK);
			return;
		}
	}

	function GetCurrentStock_get()
	{
		try {
			$curl = curl_init();
			if (!$curl) {
				throw new Exception("cURL initialization failed.");
			}

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'http://api.jeenasikho.co.in/api/product/GetCurrentStock',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode(["productId" => 0]), // Proper JSON encoding
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Basic QlJBTkNILkZBUklEQUJBRDoxMjM0NTY='
				),
			));

			$response = curl_exec($curl);

			// Check for cURL errors
			if (curl_errno($curl)) {
				throw new Exception("cURL Error: " . curl_error($curl));
			}

			$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
			curl_close($curl);

			// Check HTTP response code
			if ($httpCode !== 200) {
				throw new Exception("API returned HTTP code " . $httpCode);
			}

			echo $response;
		} catch (Exception $e) {
			echo "Error: " . $e->getMessage();
		}
	}

	public function generatelink_post()
	{
		$headers = $this->input->request_headers();
		$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		if (isset($headers['Authorization']) && !empty($headers['Authorization'])) {
			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if ($decodedToken['status']) {

				$rawData 		 = json_decode(file_get_contents('php://input'), true);

				$url            = $rawData['url'];
				$sender            = $rawData['sender'];
				if (empty($url)) {
					$this->response([
						'status'  => false,
						'message' => 'URL is required',
					], REST_Controller::HTTP_BAD_REQUEST);
					$logData = [
						'end_point'  => 'generatelink',
						'pay_load'   => json_encode($rawData, true),
						'response'   => 'URL is required',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					return;
				}

				if (!filter_var($url, FILTER_VALIDATE_URL)) {
					$this->response([
						'status'  => false,
						'message' => 'Invalid URL format',
					], REST_Controller::HTTP_BAD_REQUEST);
					$logData = [
						'end_point'  => 'generatelink',
						'pay_load'   => json_encode($rawData, true),
						'response'   =>  'Invalid URL format',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					return;
				}
				if (empty($sender)) {
					$this->response([
						'status'  => false,
						'message' => 'Sender name is required',
					], REST_Controller::HTTP_BAD_REQUEST);
					$logData = [
						'end_point'  => 'generatelink',
						'pay_load'   => json_encode($rawData, true),
						'response'   => 'Sender name is required',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					return;
				}
				if ($sender !== "SHUDHI") {
					$this->response([
						'status'  => false,
						'message' => 'Sender name is incorrect',
					], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
					$logData = [
						'end_point'  => 'generatelink',
						'pay_load'   => json_encode($rawData, true),
						'response'   => 'Sender name is incorrect',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					return;
				}
				$shortLink = $this->shorturl->generateShortUrl($url, $sender);

				$parsed = parse_url($shortLink);
				$path = isset($parsed['path']) ? trim($parsed['path'], '/') : '';
				$segments = explode('/', $path);

				if (!in_array('SHUDHI', $segments)) {
					$lastSegment = array_pop($segments);
					$segments[] = 'SHUDHI';
					$segments[] = $lastSegment;
				}

				$newPath = implode('/', $segments);
				$shortLink = $parsed['scheme'] . '://' . $parsed['host'] . '/' . $newPath;
				$this->response([
					'status'  => true,
					'message' => 'Short url is successfully generated',
					'shortLink' => $shortLink,
				], REST_Controller::HTTP_OK);
				$logData = [
					'end_point'  => 'generatelink',
					'pay_load'   => json_encode($rawData, true),
					'response'   =>  $shortLink,
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'success',
					'error_code' => REST_Controller::HTTP_OK
				];
				checkSfApiLogs($logData);
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
				return;
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			$logData = [
				'end_point'  => 'generatelink',
				'pay_load'   => json_encode($rawData, true),
				'response'   => 'Unauthorized: No token provided',
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
	}

	public function updatesalesforceid_post()
	{
		$headers = $this->input->request_headers();
		$headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		if (isset($headers['Authorization']) && !empty($headers['Authorization'])) {
			$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
			if ($decodedToken['status']) {
				$rawData 		 = json_decode(file_get_contents('php://input'), true);


				if (isset($rawData) && count($rawData) > 0) {

					$validationRules = [
						'uhid' => [
							'required' 	=> 'uhid is required',
							'reg_exists' => ['table' => 'registration', 'column' => 'uhid|s_uhid', 'message' => 'Uhid does not exist']
						],

						'source_uuid' => [
							'required' 	=> 'Source uuid is required',
						],

					];

					// Run Validation
					$this->load->library('ApiValidation');

					$this->apivalidation = new ApiValidation($this->db);
					$this->apivalidation->validate($validationRules);

					$uhid  = $rawData['uhid'];
					$sf_id = $rawData['source_uuid'];
					if (!empty($uhid) && !empty($sf_id)) {
						$this->db->where('uhid', $uhid);
						$this->db->update('registration', [
							'saleforce_registrationid' => $sf_id,
							'api_source' => 'H2S'
						]);
						$this->response([
							'status'  => true,
							'message' => 'Update Successfully',
							'uhid'   => $uhid,
							'source_uuid' => $sf_id
						], REST_Controller::HTTP_OK);
						$logData = [
							'end_point'  => 'updatesalesforceid',
							'pay_load'   => json_encode($rawData, true),
							'response'   => 'Update Successfully',
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'success',
							'error_code' => REST_Controller::HTTP_OK
						];
						checkSfApiLogs($logData);
					} else {
						$this->response([
							'status'  => false,
							'message' => 'Something went wrong update process is not complete',
						], REST_Controller::HTTP_BAD_REQUEST);
						$logData = [
							'end_point'  => 'updatesalesforceid',
							'pay_load'   => json_encode($rawData, true),
							'response'   => 'Something went wrong update process is not complete',
							'ip_address' => $ip_address,
							'source'     => 'S2H',
							'status'     => 'failed',
							'error_code' => REST_Controller::HTTP_BAD_REQUEST
						];
						checkSfApiLogs($logData);
						return;
					}
				} else {
					$this->response([
						'status'  => false,
						'message' => 'Send data in body',
					], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
					$logData = [
						'end_point'  => 'updatesalesforceid',
						'pay_load'   => json_encode($rawData, true),
						'response'   => 'Send data in body',
						'ip_address' => $ip_address,
						'source'     => 'S2H',
						'status'     => 'failed',
						'error_code' => REST_Controller::HTTP_BAD_REQUEST
					];
					checkSfApiLogs($logData);
					return;
				}
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid Token',
				], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
				$logData = [
					'end_point'  => 'updatesalesforceid',
					'pay_load'   => json_encode($rawData, true),
					'response'   => 'Invalid Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);
				return;
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided',
			], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
			$logData = [
				'end_point'  => 'updatesalesforceid',
				'pay_load'   => json_encode($rawData, true),
				'response'   => 'Unauthorized: No token provided',
				'ip_address' => $ip_address,
				'source'     => 'S2H',
				'status'     => 'failed',
				'error_code' => REST_Controller::HTTP_BAD_REQUEST
			];
			checkSfApiLogs($logData);
			return;
		}
	}

	public function generate_qr_sf_get()
	{

		$rawData  = json_decode(file_get_contents('php://input'), true);
		if (empty($rawData['qrString'])) {
			$this->response([
				'status'  => false,
				'message' => 'Fill the QR String ',
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		if ($rawData) {

			if (isset($rawData['qrString'])) {
				$base64_code = $rawData['qrString'];

				// Generate filename and path
				$fileName = "PAYMENT" . rand(1000, 99999) . time();
				$uploadPath = FCPATH . 'uploads/dbqr/';
				$relativePath = 'uploads/dbqr/' . $fileName . '.png';
				$uploadFile = $uploadPath . $fileName . '.png';

				// Ensure upload directory exists
				if (!file_exists($uploadPath)) {
					mkdir($uploadPath, 0755, true);
				}

				// Clean base64 prefix if present
				$base64_code = preg_replace('#^data:image/\w+;base64,#i', '', $base64_code);
				$imageData = base64_decode($base64_code);
				$sourceImage = imagecreatefromstring($imageData);

				if ($sourceImage !== false) {
					$width = imagesx($sourceImage);
					$height = imagesy($sourceImage);

					// Resize to 400x400
					$targetWidth = 400;
					$targetHeight = 400;
					$resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);

					imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

					// Save resized image
					if (imagepng($resizedImage, $uploadFile)) {
						$img_url = base_url($relativePath);
						//echo  $img_url;
						$this->response([
							'status'  => true,
							'url'     =>  $img_url,
							'message' => 'QR image generate successfully',
						], REST_Controller::HTTP_OK);
					} else {

						$this->response([
							'status'  => false,
							'message' => 'Failed to save image.',
						], REST_Controller::HTTP_BAD_REQUEST);
						return;
					}

					// Free memory
					imagedestroy($sourceImage);
					imagedestroy($resizedImage);
				} else {

					$this->response([
						'status'  => false,
						'message' => 'Invalid base64 image data.',
					], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
					return;
				}
			} else {

				$this->response([
					'status'  => false,
					'message' => 'QR string not found in response.',
				], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
				return;
			}
		} else {

			$this->response([
				'status'  => false,
				'message' => 'Some went wrong server is not respond try again',
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}
	}

	public function createdbqrpayu_post()
	{
		$rawData = json_decode(file_get_contents('php://input'), true);
		if (!empty($rawData)) {
			$validationRules = [
				'uuid' => [
					'required' 	=> 'uuid Id is required',
				],
				'amount' => [
					'required' 	=> 'amount uuid is required',
				],
				'name' => [
					'required' 	=> 'Nmae is required',
				],

				'phone' => [
					'numeric' 	 => 'Phone Number must be a number',
					'min_length' => ['value' => 10, 'message' => 'Phone number must be at least 10 digits'],
					'max_length' => ['value' => 10, 'message' => 'Phone number cannot exceed 10 digits']
				],

			];

			// Run Validation
			$this->load->library('ApiValidation');

			$this->apivalidation = new ApiValidation($this->db);
			$this->apivalidation->validate($validationRules);

			$uuid = $rawData['uuid'];
			$amount = $rawData['amount'];
			$name = $rawData['name'];
			$phone = $rawData['phone'];
			$gateway = $rawData['gateway'];
			if($gateway=='Razorpay'){
			    $razorpayData=['uuid'=>$uuid,'name'=>$name,'amount'=>$amount,'phone'=>$phone];
			    $this->getRazorpayQRCode($razorpayData);
			}else{
			$url = 'https://info.payu.in/merchant/postservice.php';
			$key = "GkvTXccH";
			$salt = "BsaYwV1QIT";
			if (!empty($rawData['transactionId'])) {
				$transaction = $rawData['transactionId'];
			} else {
				$transaction = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyz"), 0, 8);
			}
			$var1 = json_encode([
				'transactionId' => $transaction,
				'transactionAmount' => $amount,
				'expiryTime' => '86400',
				'qrName' => 'PayU',
				'firstname' => $name,
				'phone' => $phone,
				'udf3' => $uuid,
				'udf4' => 'bookvopd',
				'udf5' => $name . '_' . $phone,
				'outputType' => 'base64'
			]);
			// Generate hash
			$hash_string = $key . '|' . 'generate_dynamic_bharat_qr' . '|' . $var1 . '|' . $salt;
			$hash_creation = strtolower(hash('sha512', $hash_string));
			$datas = [
				'command' => 'generate_dynamic_bharat_qr',
				'key' => $key,
				'hash' => $hash_creation,
				'var1' => $var1
			];
			$postFields = http_build_query($datas);

			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/x-www-form-urlencoded'
			]);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
			$response = curl_exec($ch);
			$error = curl_error($ch);
			curl_close($ch);

			$response = json_decode($response, true);
			$base64_code = $response['qrString'];
			$base64_code = preg_replace('#^data:image/\w+;base64,#i', '', $base64_code);
			$imageData = base64_decode($base64_code);
			$sourceImage = imagecreatefromstring($imageData);
			// Generate filename and path
			$fileName = "PAYMENT" . rand(1000, 99999) . time();
			$uploadPath = FCPATH . 'uploads/dbqr/';
			$relativePath = 'uploads/dbqr/' . $fileName . '.png';
			$uploadFile = $uploadPath . $fileName . '.png';
			if ($sourceImage !== false) {
				$width = imagesx($sourceImage);
				$height = imagesy($sourceImage);

				// Resize to 400x400
				$targetWidth = 400;
				$targetHeight = 400;
				$resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);

				imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

				// Save resized image
				if (imagepng($resizedImage, $uploadFile)) {
					$img_url = base_url($relativePath);
					$this->response([
						'status'  => true,
						'url'     =>  $img_url,
						'transaction_id' => $transaction,
						'message' => 'QR image generate successfully',
					], REST_Controller::HTTP_OK);

					$params = [
						'uhid'  => $uuid,
						'phone' => $phone,
						'image' => $fileName . '.png'
					];

					$save =  $this->Salesforce_to_hiims->save_qr($params);
					return;
				} else {

					$this->response([
						'status'  => false,
						'message' => 'Failed to save image.',
					], REST_Controller::HTTP_BAD_REQUEST);
					return;
				}
				// Free memory
				imagedestroy($sourceImage);
				imagedestroy($resizedImage);
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid base64 image data.',
				], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
				return;
			}
		 }
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Some went wrong server is not respond try again',
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}
	}

	function getRazorpayQRCode($razorpayData){
	       $url = 'https://api.razorpay.com/v1/payments/qr_codes';
            $keyId     = trim('rzp_live_U2LHdmrTNgrLPR');
            $keySecret = trim('VC4rrONQA4SzWOwQMB5f6Xzf');
            $data = [
                "type" => "upi_qr",
                "name" => $razorpayData['name'],
                "usage" => "single_use",
                "fixed_amount" => true,
                "payment_amount" => $razorpayData['amount']*100,
                "description" => $razorpayData['uuid'].'_'.$razorpayData['phone'],
                //"customer_id" => "JS_R5se84c5LTOD",
                "close_by" => time() + 3600,
                "notes" => [
                    "purpose" => "jeenasikho payment QR image"
                ]
            ];
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_USERPWD => $keyId . ':' . $keySecret,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        //echo "HTTP Code: " . $httpCode . "<br>";
        
        if ($curlError) {
            echo "cURL Error: " . $curlError;
        } else {
            $responseData=json_decode($response, true);
            
          	$this->response([
				'status'  => true,
				'url'     =>  $responseData['image_url'],
				'transaction_id' => $responseData['id'],
				'message' => 'QR image generate successfully',
			], REST_Controller::HTTP_OK);

			$params = [
				'uhid'  => $razorpayData['uuid'],
				'phone' => $razorpayData['phone'],
				'image' => $responseData['image_url'],
				'gateway' => 'razorpay'
			];

			$save =  $this->Salesforce_to_hiims->save_qr($params);
			return;
					
        }
	}

	function qr_code_payment_sync_status_post()
	{
		$method			= "POST";
		$tokenResult 	= $this->Salesforce_to_hiims->get_latest_token();
		$token			= $tokenResult['access_token'];
		$apiUrl			= $tokenResult['instance_url'] . "/services/apexrest/payuqrsuccess";

		$Newparams      =  file_get_contents('php://input');

		$this->db->insert('payu_payment_logs', [
			'payu_payload' => $rawData, // or $decodedData if decoding
			'created_at'   => date('Y-m-d H:i:s') // optional timestamp
		]);
		$response		=  SaleForceApiRequest($Newparams, $token, $apiUrl, $method);
		$this->response([
			'status'  => true,
			'data' => $response,
		], REST_Controller::HTTP_OK);
	}

	public function shopifyproduct_get()
	{
		$storeUrl = 'https://store-shuddhi.myshopify.com/admin/api/2025-10/graphql.json';
		//
		$apiAccessToken = '';

		$requestMethod = $_SERVER['REQUEST_METHOD'];
		$ctmError = false;

		if ($requestMethod === 'GET') {
			if (!isset($_GET['id']) || empty($_GET['id'])) {
				$ctmError = true;
			} else {
				$productId = trim($_GET['id']);
			}
		} elseif ($requestMethod === 'POST') {
			$postRequestInput = file_get_contents('php://input');
			$postRequestData = json_decode($postRequestInput, true);
			$productId = $postRequestData['id'] ?? null;
			if (empty($productId)) {
				$ctmError = true;
			}
		}

		if ($ctmError) {
			http_response_code(400);
			echo json_encode(['error' => 'Missing required parameter (shopify product id): id']);
			exit;
		}

		// if (!$productId) {
		//   $postRequestInput = file_get_contents('php://input');
		//   $postRequestData = json_decode($postRequestInput, true);
		//   $productId = $postRequestData['id'] ?? null;
		// }


		// echo $productId;
		// exit;

		$productGid = "gid://shopify/Product/$productId";


		// $inputJSON = file_get_contents('php://input');
		// $input = json_decode($inputJSON, true);
		// $productId = $_GET['id'] ?? $input['id'] ?? null;

		// $productId = trim($_GET['id']);
		// $productGid = "gid://shopify/Product/$productId";

		$apiQuery = <<<GQL
			query getProduct(\$id: ID!) {
			product(id: \$id) {
				id
				title
				description
				vendor
				tags
				featuredMedia {
				id
				mediaContentType
				alt
				preview {
					image {
					url
					altText
					}
				}
				... on MediaImage {
					image {
					url
					width
					height
					altText
					}
				}
				}
			variants(first: 50) {
				edges {
					node {
					id
					title
					sku
					price
					compareAtPrice
					image {
						src
					}
					}
				}
				}
				short_description: metafield(namespace: "custom", key: "product_sub_description") { value }
				
				ing_1_name: metafield(namespace: "custom", key: "ing_1_name") { value }
				ing_1_img: metafield(namespace: "custom", key: "ing_1_img") { reference { ... on MediaImage { image { url } } } }
				ing_1_qty: metafield(namespace: "custom", key: "ing_1_qty") { value }
				ing_2_name: metafield(namespace: "custom", key: "ing_2_name") { value }
				ing_2_img: metafield(namespace: "custom", key: "ing_2_img") { reference { ... on MediaImage { image { url } } } }
				ing_2_qty: metafield(namespace: "custom", key: "ing_2_qty") { value }
				ing_3_name: metafield(namespace: "custom", key: "ing_3_name") { value }
				ing_3_img: metafield(namespace: "custom", key: "ing_3_img") { reference { ... on MediaImage { image { url } } } }
				ing_3_qty: metafield(namespace: "custom", key: "ing_3_qty") { value }
				ing_4_name: metafield(namespace: "custom", key: "ing_4_name") { value }
				ing_4_img: metafield(namespace: "custom", key: "ing_4_img") { reference { ... on MediaImage { image { url } } } }
				ing_4_qty: metafield(namespace: "custom", key: "ing_4_qty") { value }
				ing_5_name: metafield(namespace: "custom", key: "ing_5_name") { value }
				ing_5_img: metafield(namespace: "custom", key: "ing_5_img") { reference { ... on MediaImage { image { url } } } }
				ing_5_qty: metafield(namespace: "custom", key: "ing_5_qty") { value }
				ing_6_name: metafield(namespace: "custom", key: "ing_6_name") { value }
				ing_6_img: metafield(namespace: "custom", key: "ing_6_img") { reference { ... on MediaImage { image { url } } } }
				ing_6_qty: metafield(namespace: "custom", key: "ing_6_qty") { value }
				benefit_1_icon: metafield(namespace: "custom", key: "benefit_1_icon") { reference { ... on MediaImage { image { url } } } }
				benefit_1_title: metafield(namespace: "custom", key: "benefit_1_title") { value }
				benefit_1_text: metafield(namespace: "custom", key: "benefit_1_text") { value }
				benefit_2_icon: metafield(namespace: "custom", key: "benefit_2_icon") { reference { ... on MediaImage { image { url } } } }
				benefit_2_title: metafield(namespace: "custom", key: "benefit_2_title") { value }
				benefit_2_text: metafield(namespace: "custom", key: "benefit_2_text") { value }
				benefit_3_icon: metafield(namespace: "custom", key: "benefit_3_icon") { reference { ... on MediaImage { image { url } } } }
				benefit_3_title: metafield(namespace: "custom", key: "benefit_3_title") { value }
				benefit_3_text: metafield(namespace: "custom", key: "benefit_3_text") { value }
				benefit_4_icon: metafield(namespace: "custom", key: "benefit_4_icon") { reference { ... on MediaImage { image { url } } } }
				benefit_4_title: metafield(namespace: "custom", key: "benefit_4_title") { value }
				benefit_4_text: metafield(namespace: "custom", key: "benefit_4_text") { value }
				benefit_5_icon: metafield(namespace: "custom", key: "benefit_5_icon") { reference { ... on MediaImage { image { url } } } }
				benefit_5_title: metafield(namespace: "custom", key: "benefit_5_title") { value }
				benefit_5_text: metafield(namespace: "custom", key: "benefit_5_text") { value }
				benefit_6_icon: metafield(namespace: "custom", key: "benefit_6_icon") { reference { ... on MediaImage { image { url } } } }
				benefit_6_title: metafield(namespace: "custom", key: "benefit_6_title") { value }
				benefit_6_text: metafield(namespace: "custom", key: "benefit_6_text") { value }
				how_to_use_text: metafield(namespace: "custom", key: "how_to_use") { value }
				how_img: metafield(namespace: "custom", key: "how_img") {
				reference { ... on MediaImage { image { url } } }
				}
				ingredients_img1: metafield(namespace: "custom", key: "ingredients_img1") { reference { ... on MediaImage { image { url } } } }
				ingredients_title1: metafield(namespace: "custom", key: "ingredients_title1") { value }
				ingredients_description1: metafield(namespace: "custom", key: "ingredients_description1") { value }
				ingredients_img2: metafield(namespace: "custom", key: "ingredients_img2") { reference { ... on MediaImage { image { url } } } }
				ingredients_title2: metafield(namespace: "custom", key: "ingredients_title2") { value }
				ingredients_description2: metafield(namespace: "custom", key: "ingredients_description2") { value }
				ingredients_img3: metafield(namespace: "custom", key: "ingredients_img3") { reference { ... on MediaImage { image { url } } } }
				ingredients_title3: metafield(namespace: "custom", key: "ingredients_title3") { value }
				ingredients_description3: metafield(namespace: "custom", key: "ingredients_description3") { value }
				ingredients_img4: metafield(namespace: "custom", key: "ingredients_img4") { reference { ... on MediaImage { image { url } } } }
				ingredients_title4: metafield(namespace: "custom", key: "ingredients_title4") { value }
				ingredients_description4: metafield(namespace: "custom", key: "ingredients_description4") { value }
				ingredients_img5: metafield(namespace: "custom", key: "ingredients_img5") { reference { ... on MediaImage { image { url } } } }
				ingredients_title5: metafield(namespace: "custom", key: "ingredients_title5") { value }
				ingredients_description5: metafield(namespace: "custom", key: "ingredients_description5") { value }
				ingredients_img6: metafield(namespace: "custom", key: "ingredients_img6") { reference { ... on MediaImage { image { url } } } }
				ingredients_title6: metafield(namespace: "custom", key: "ingredients_title6") { value }
				ingredients_description6: metafield(namespace: "custom", key: "ingredients_description6") { value }
			}
			}
		GQL;

		$data = json_encode([
			'query' => $apiQuery,
			'variables' => ['id' => $productGid]
		]);

		$curl_r = curl_init($storeUrl);
		curl_setopt_array($curl_r, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $data,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				"X-Shopify-Access-Token: $apiAccessToken"
			],
		]);
		$apiResponse = curl_exec($curl_r);

		if (curl_errno($curl_r)) {
			echo 'Request Error: ' . curl_error($curl_r);
			exit;
		}
		curl_close($curl_r);

		$apiResponseData = json_decode($apiResponse, true);

		// echo "<pre>";
		// print_r($apiResponseData);
		// echo "<br>";
		// echo "<br>";
		// echo "<br>";
		// echo "<br>";
		// echo "<br>";

		$apiProductData = $apiResponseData['data']['product'] ?? null;

		if (!$apiProductData) {
			http_response_code(404);
			echo json_encode([
				'error' => 'Product not found. Please check the product ID and try again.',
				'requested_id' => $productId
			], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
			exit;
		}

		// echo json_encode($apiProductData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
		// exit;
		// if (!$product) {
		//     echo json_encode(["error" => "Invalid response structure"]);
		//     exit;
		// }

		$fomatedProductData = [];
		$fomatedProductData['product'] = [
			// "id" => $apiProductData['id'],
			"id" => preg_replace('/\D/', '', $apiProductData['id']),
			"gid" => $apiProductData['id'],
			"title" => $apiProductData['title'],
			"description" => $apiProductData['description'],
			"featured_image" => $apiProductData['featuredMedia']['image']['url'] ?? null,
			"short_description" => $apiProductData['short_description']['value'] ?? null,
			"vendor" => $apiProductData['vendor'],
			"tags" => $apiProductData['tags'] ?? [],
		];

		$productVariants = [];
		if (!empty($apiProductData['variants']['edges'])) {
			$variantEdges = $apiProductData['variants']['edges'] ?? [];

			foreach ($variantEdges as $variantEdge) {
				$variant = $variantEdge['node'];

				if (!empty($variant['image']['src'])) {
					$image = $variant['image']['src'];
				} else {
					$image = $apiProductData['featuredMedia']['image']['url'] ?? null;
				}

				$productVariants[] = [
					// "id" => $variant['id'],
					"id" => preg_replace('/\D/', '', $variant['id']),
					"gid" => $variant['id'],
					"title" => $variant['title'],
					"sku" => $variant['sku'],
					"price" => $variant['price'],
					"compare_at_price" => $variant['compareAtPrice'],
					'image' => $image
				];
			}
		}
		$fomatedProductData['product']['variants'] = $productVariants;

		$productIngredients = [];
		for ($i = 1; $i <= 6; $i++) {
			$name = $apiProductData["ing_{$i}_name"]['value'] ?? null;
			$image = $apiProductData["ing_{$i}_img"]['reference']['image']['url'] ?? null;
			$desc = $apiProductData["ing_{$i}_qty"]['value'] ?? null;

			if (!$name && !$image && !$desc) {
				$name = $apiProductData["ingredients_title{$i}"]['value'] ?? null;
				$image = $apiProductData["ingredients_img{$i}"]['reference']['image']['url'] ?? null;
				$desc = $apiProductData["ingredients_description{$i}"]['value'] ?? null;
				// $image = $apiProductData["ingredients_img{$i}"] ?? $image;
				// $desc = $apiProductData["ingredients_description{$i}"] ?? $desc;
			}

			if ($name || $image || $desc) {
				$productIngredients[] = [
					"name" => $name,
					"image" => $image,
					"description" => $desc
				];
			}
		}
		$fomatedProductData['product']['ingredients'] = $productIngredients;

		$productBenefits = [];
		for ($i = 1; $i <= 6; $i++) {
			$icon = $apiProductData["benefit_{$i}_icon"]['reference']['image']['url'] ?? null;
			$title = $apiProductData["benefit_{$i}_title"]['value'] ?? null;
			$text = $apiProductData["benefit_{$i}_text"]['value'] ?? null;
			// if ($icon || $title || $text) {
			//   $productBenefits[] = [
			//     "icon" => $icon,
			//     "title" => $title,
			//     "text" => $text
			//   ];
			// }
			if (!empty($icon) || !empty($title) || !empty($text)) {
				$productBenefits[] = [
					"icon" => $icon,
					"title" => $title,
					"text" => $text
				];
			}
		}

		$fomatedProductData['product']['benefits'] = $productBenefits;

		$fomatedProductData['product']['how_to_use'] = [
			"image" => $apiProductData['how_img']['reference']['image']['url'] ?? null,
			"text" => $apiProductData['how_to_use_text']['value'] ?? null
		];

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($fomatedProductData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
	}

	private function salesforcetoken_get()
	{

		$tokenResult 	= $this->Salesforce_to_hiims->get_latest_token();
		return $this->response([
			'status'  => true,
			'data' => $tokenResult,
		], REST_Controller::HTTP_OK);
	}

	public function shopifyabandonedcheckout_get()
	{
		$storeUrl = 'https://store-shuddhi.myshopify.com/admin/api/2025-10/graphql.json';
		//
		$apiAccessToken = '';
		$requestMethod = $_SERVER['REQUEST_METHOD'];


		$api_request_timestampsFile = __DIR__ . "/api_hit_timestamps.json";
		//$allCheckoutsDataFile = __DIR__ . '/checkouts_data.json';

		date_default_timezone_set("Asia/Kolkata");
		// $timestamp = date("Y-m-d H:i:s");
		$timestamp = new DateTime("now", new DateTimeZone("Asia/Kolkata"));
		$current_timestamp = $timestamp->format("Y-m-d\TH:i:sP");

		// echo "timestamp :- {$current_timestamp}";

		if (!file_exists($api_request_timestampsFile)) {
			file_put_contents($api_request_timestampsFile, json_encode([], JSON_PRETTY_PRINT));
		}


		$getAvailedStamps = file_get_contents($api_request_timestampsFile);
		$alreadyAvailStamps = json_decode($getAvailedStamps, true);
		if (!is_array($alreadyAvailStamps)) {
			$alreadyAvailStamps = [];
		}



		$previous_timestamp = null;
		if (!empty($alreadyAvailStamps)) {
			$previous_timestamp = end($alreadyAvailStamps);
		}

		$alreadyAvailStamps[] = $current_timestamp;
		file_put_contents($api_request_timestampsFile, json_encode($alreadyAvailStamps, JSON_PRETTY_PRINT));
		echo json_encode([
			"previous_timestamp" => $previous_timestamp,
			"current_timestamp"  => $current_timestamp
		]);
		//exit;



		//   $lastApiHitTimeStampFilter = "created_at:>'{$createdAfter}'";
		$lastApiHitTimeStampFilter = "created_at:>'{$previous_timestamp}'";

		$apiQuery = <<<GQL
			query AbandonedCheckouts(\$first: Int!, \$after: String) {
			abandonedCheckouts( first: \$first, after: \$after, query: "$lastApiHitTimeStampFilter", sortKey: CREATED_AT, reverse: true ) {
				nodes {
				id
				name
				abandonedCheckoutUrl
				completedAt
				createdAt
				updatedAt
				customAttributes {
					key
					value
				}
				totalDiscountSet {
					presentmentMoney {
					amount
					currencyCode
					}
					shopMoney {
					amount
					currencyCode
					}
				}
				discountCodes
				subtotalPriceSet {
					presentmentMoney {
					amount
					currencyCode
					}
					shopMoney {
					amount
					currencyCode
					}
				}
					
				billingAddress {
					firstName
					lastName
					company
					address1
					address2
					city
					province
					country
					zip
					phone
					name
					provinceCode
					countryCodeV2
				}
				shippingAddress {
					firstName
					lastName
					company
					address1
					address2
					city
					province
					country
					zip
					phone
					name
					provinceCode
					countryCodeV2
				}
				customer {
					createdAt
					updatedAt
					firstName
					lastName
					numberOfOrders
					lastOrder {
					id
					name
					}
					email
					phone
					defaultPhoneNumber {
					phoneNumber
					}
					addresses (first: 10) {
					firstName
					lastName
					company
					address1
					address2
					city
					province
					country
					zip
					phone
					name
					provinceCode
					countryCodeV2
					}
					defaultAddress {
					firstName
					lastName
					company
					address1
					address2
					city
					province
					country
					zip
					phone
					name
					provinceCode
					countryCodeV2
					}
				}
				lineItems(first: 50) {
					edges {
					node {
						id
						title
						image {
						url
						altText
						}
						quantity
						variant {
						id
						product {
							id
							title
							vendor
						}
						compareAtPrice
						price
						title
						sku
						taxable
						unitPrice {
							amount
							currencyCode
						}
						}
					}
					}
				}
				}
				pageInfo {
				startCursor
				hasPreviousPage
				hasNextPage
				endCursor
				}
			}
			}
		GQL;

		$afterCursor = null;
		$allCheckouts = [];
		// $allCheckouts = 0;


		do {
			// $allCheckouts += 1;

			$variables = [
				// "first" => 250,
				// "first" => 20,
				"first" => 20,
				// "first" => 1,
				"after" => $afterCursor
				// "first" => 1,
				// "createdAfter" => $createdAfter
			];
			$apiQueryData = json_encode([
				'query' => $apiQuery,
				'variables' =>  $variables
			]);


			$shopifyAbandonedResponse = $this->shopifyabandonedApiRequest($storeUrl, $apiAccessToken, $apiQueryData, "POST");
			$abandonedPaginate = $shopifyAbandonedResponse["data"]["abandonedCheckouts"]["pageInfo"];
			$abandonedAllNodes = $shopifyAbandonedResponse["data"]["abandonedCheckouts"]["nodes"];
			//print_r($shopifyAbandonedResponse);die;



			$abandonedcheckoutDataRaw = [];
			// $totalLineItemsCount;

			foreach ($abandonedAllNodes as $node) {
				$breezeAbandonedUrl = null;
				if (!empty($node["customAttributes"])) {
					foreach ($node["customAttributes"] as $attr) {
						if ($attr["key"] === "breeze_abandoned_checkout_url") {
							$breezeAbandonedUrl = $attr["value"];
							break;
						}
					}
				}

				$cleanLineItems = [];
				foreach ($node["lineItems"]["edges"] as $edge) {
					$lineItem = $edge["node"];
					// $totalLineItemsCount = count($lineItem);
					// echo json_encode($lineItem, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
					$variantId     = preg_replace('/\D/', '', $lineItem["variant"]["id"]);
					$productId     = preg_replace('/\D/', '', $lineItem["variant"]["product"]["id"]);
					// $lineItemId    = preg_replace('/\D/', '', $lineItem["id"]); 
					$lineItemId    = $lineItem["id"];
					$cleanLineItems[] = [
						"vendor"      => $lineItem["variant"]["product"]["vendor"],
						"variant_id"  => $variantId,
						// "title"       => $lineItem["title"],
						"title"       => $lineItem["variant"]["product"]["title"],
						"sku"         => $lineItem["variant"]["sku"],
						"quantity"    => $lineItem["quantity"],
						"product_id"  => $productId,
						"price"       => $lineItem["variant"]["price"],
						"name"        => $lineItem["title"] . " - " . $lineItem["variant"]["title"],
						// "id"          => $lineItemId
					];
				}



				$json = json_encode($node);
				$json = str_replace('"firstName":', '"first_name":', $json);
				$json = str_replace('"lastName":', '"last_name":', $json);
				$node = json_decode($json, true);

				$singleCheckout = [
					// $cleanItem[] = [
					// "gid" => $node["id"],
					"id" => preg_replace('/\D/', '', $node['id']),
					"admin_graphql_api_id" => $node["id"],
					"name" => $node["name"],
					"createdAt" => $node["createdAt"],
					"updatedAt" => $node["updatedAt"],
					"breeze_abandoned_checkout_url" => $breezeAbandonedUrl,
					"subtotalPriceSet" => $node["subtotalPriceSet"],
					"discountCodes" => $node["discountCodes"],
					"billingAddress" => $node["billingAddress"],
					"shippingAddress" => $node["shippingAddress"],
					"customer" => $node["customer"],
					"line_items" => $cleanLineItems,

				];

				// $abandonedcheckoutDataRaw[] = $singleCheckout;
				$allCheckouts[] = $singleCheckout;

				// $salesforceTokenAPI = $this->shopifyabandonedApiRequest("https://admin.hiims.in/v1/salesforcetoken", "", [], "GET");
				$salesforceTokenAPI["data"] = $this->Salesforce_to_hiims->get_latest_token();
				
				$salesforceToken = $salesforceTokenAPI["data"]["access_token"];
				$salesforceInstance_url = $salesforceTokenAPI["data"]["instance_url"];
				$salesforceApiUrl = $salesforceInstance_url . "/services/apexrest/getshopifydata/";

				$salesforceResponse = $this->shopifyabandonedApiRequest("$salesforceApiUrl", "", $singleCheckout, "POST", $salesforceToken);
			}

			$afterCursor = $abandonedPaginate["hasNextPage"] ? $abandonedPaginate["endCursor"] : null;
			// $afterCursor = null;
		} while ($afterCursor != null);

		/*$this->response([
					'status'  => true,
				], REST_Controller::HTTP_OK); */



		echo json_encode($allCheckouts, JSON_PRETTY_PRINT);
	}

	function shopifyabandonedApiRequest($url, $apiAccessToken, $data = [], $method = "GET", $isSalesforceRequest = "")
	{
		$method = strtoupper($method);
		$curl = curl_init();
		if ($method === "GET") {
			if (!empty($data)) {
				$queryString = http_build_query($data);
				$url .= (strpos($url, '?') !== false ? '&' : '?') . $queryString;
			}
			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_HTTPGET, true);
		} elseif ($method === "POST") {
			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_POST, true);
			if (is_array($data)) {
				$data = json_encode($data);
			}
			curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
		} else {
			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
			if (!empty($data)) {
				if (is_array($data)) {
					$data = json_encode($data);
				}
				curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
			}
		}
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$headers = [
			"Accept: application/json"
		];
		if ($method != "GET") {
			$headers[] = "Content-Type: application/json";
		}
		if (!empty($apiAccessToken) && empty($isSalesforceRequest)) {
			$headers[] = "X-Shopify-Access-Token: $apiAccessToken";
		} else if (!empty($isSalesforceRequest)) {
			$headers[] =  "Authorization: Bearer {$isSalesforceRequest}";
		}

		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
		$response = curl_exec($curl);

		if (curl_errno($curl)) {
			$errorMsg = curl_error($curl);
			curl_close($curl);
			return [
				"error" => true,
				"message" => $errorMsg
			];
		}
		curl_close($curl);

		$decodedResponse = json_decode($response, true);
		return $decodedResponse !== null ? $decodedResponse : $response;
	}

	public function UpdateWarehouseOrderStatus_post()
	{
		$payload        = json_decode($this->input->raw_input_stream, true);
		$headerData     = $this->input->request_headers();
		$payload        = json_decode($this->input->raw_input_stream, true);
		$branchUser     = null;
		$password       = null;

		if (!empty($headerData['Authorization'])) {
			$authHeader = $headerData['Authorization'];
			if (strpos($authHeader, 'Basic ') === 0) {
				$decoded = base64_decode(substr($authHeader, 6));
				if (strpos($decoded, ':') !== false) {
					list($branchUser, $password) = explode(':', $decoded, 2);
				}
			}
		}
		$branchData = $this->Branch_model->validate_branch_user($branchUser, $password);
		if (!empty($branchData)) {
			$OrderStatus = $this->Api_model->update_order_delivery_status($payload);
			if ($OrderStatus) {

				$output['errorCode'] = "200";
				$output['response'] = $OrderStatus['message'];
				$output['order']['number'] = $OrderStatus['order']['number'];
				$output['status'] = $OrderStatus['status'];
				$insert = [
					'response' => json_encode($payload),
					'is_enter' => 000
				];
				//$this->passToSalesforce2($payload);
			}
			//else {
			//$this->passToBodyShuddhi($payload);
			//$this->passToSalesforce2($payload);
			//}
		} else {
			$output['errorCode'] = "201";
			$output['message'] = "Branch must be active";
			$output['response'] = "Branch Username/Password not match";
			$output['status'] = false;
		}

		$this->response($output, REST_Controller::HTTP_OK);
	}

	function passToSalesforce($payload)
	{
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

		$orderId = $payload['order_number'] ?? '';
		$sf_id = $this->Order_model->get_sf_order($orderId);

		// pre($sf_id); die;
		$token = $this->Salesforce_to_hiims->get_latest_token();


		$accessToken = $token['access_token'];
		$accessUrl = $token['instance_url'];


		$sf_order_id = $sf_id['sf_order_id'];
		$status = $payload['status'];
		$warehouseID = $payload['order_id'];

		$payload = [
			"HimsOrderID__c" => $orderId,
			"Courier_Status__c" => $status,
			"kansoft_Id__c" => $warehouseID,
			"status" => $status
		];

		if (!empty($sf_order_id)) {

			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => $accessUrl . '/services/data/v63.0/sobjects/Order/' . $sf_order_id,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0, //
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'PATCH',
				CURLOPT_POSTFIELDS => json_encode($payload),
				CURLOPT_HTTPHEADER => array(
					'Authorization: Bearer ' . $accessToken,
					'Content-Type: application/json',
					'Cookie: BrowserId=gyBb3xQ6EfCxGzUkOequSQ; CookieConsentPolicy=0:1; LSKey-c$CookieConsentPolicy=0:1'
				),
			));

			$response = curl_exec($curl);
			$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
			curl_close($curl);

			if ($httpCode == '204') {


				$dataarr = [
					'order_id' 	            => $orderId,
					'uhid'                  => $sf_id['patient_uhid'] ? $sf_id['patient_uhid'] : "",
					'saleforce_order_id' 	=> $sf_order_id,
					'contact_number'        => $sf_id['contact_no'],
					'payload_data'          => json_encode($payload, true),
					'message'	            => 'update successfullt',
					'order_type'            =>  $sf_id['order_type'],
					'source'               => "H2S",
					'status'     	        => 'success',
				];

				$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);

				$logData = [
					'end_point'  => 'order_status_update',
					'post_id'  =>	$lid,
					'pay_load'  => json_encode($payload, true),
					'response'   => 'failed to update',
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'success',
					'error_code' => '200'
				];

				checkSfApiLogs($logData);
			} else {
				$dataarr = [
					'order_id' 	            => $orderId,
					'uhid'                  => $sf_id['patient_uhid'] ? $sf_id['patient_uhid'] : "",
					'saleforce_order_id' 	=> $sf_order_id,
					'contact_number'        => $sf_id['contact_no'],
					'payload_data'          => json_encode($payload, true),
					'message'	            => "failed to update",
					'order_type'            => $sf_id['order_type'],
					'source'               => "H2S",
					'status'     	        => 'success',
				];

				$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);

				$logData = [
					'end_point'  => 'order_status_update',
					'post_id'  => $lid,
					'pay_load'  => json_encode($payload, true),
					'response'   => 'failed to update',
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'success',
					'error_code' => '400'
				];

				checkSfApiLogs($logData);
			}
		}
	}

	function newShopifyProduct_get()
	{
		header('Access-Control-Allow-Origin: *'); // for CORS
		header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
		header('Content-Type: application/json; charset=utf-8');

		$storeUrl = 'https://store-shuddhi.myshopify.com/admin/api/2025-10/graphql.json';
		$apiAccessToken = '';
		$requestMethod = $_SERVER['REQUEST_METHOD'];
		$ctmError = false;

		if ($requestMethod === 'GET') {
			if (!isset($_GET['id']) || empty($_GET['id'])) {
				$ctmError = true;
			} else {
				$productId = trim($_GET['id']);
			}
		} elseif ($requestMethod === 'POST') {
			$postRequestInput = file_get_contents('php://input');
			$postRequestData = json_decode($postRequestInput, true);
			$productId = $postRequestData['id'] ?? null;
			if (empty($productId)) {
				$ctmError = true;
			}
		}

		if ($ctmError) {
			http_response_code(400);
			echo json_encode(['error' => 'Missing required parameter (shopify product id): id']);
			exit;
		}

		// if (!$productId) {
		//   $postRequestInput = file_get_contents('php://input');
		//   $postRequestData = json_decode($postRequestInput, true);
		//   $productId = $postRequestData['id'] ?? null;
		// }


		// echo $productId;
		// exit;

		$productGid = "gid://shopify/Product/$productId";


		// $inputJSON = file_get_contents('php://input');
		// $input = json_decode($inputJSON, true);
		// $productId = $_GET['id'] ?? $input['id'] ?? null;

		// $productId = trim($_GET['id']);
		// $productGid = "gid://shopify/Product/$productId";

		$apiQuery = <<<GQL
				query getProduct(\$id: ID!) {
				product(id: \$id) {
					id
					title
					description
					vendor
					tags
					featuredMedia {
					id
					mediaContentType
					alt
					preview {
						image {
						url
						altText
						}
					}
					... on MediaImage {
						image {
						url
						width
						height
						altText
						}
					}
					}
					variants(first: 50) {
					edges {
						node {
						id
						title
						sku
						price
						compareAtPrice
						image {
							src
						}
						}
					}
					}
					short_description: metafield(namespace: "custom", key: "product_sub_description") { id, value }
					
					ing_1_name: metafield(namespace: "custom", key: "ing_1_name") { id, value }
					ing_1_img: metafield(namespace: "custom", key: "ing_1_img") { reference { ... on MediaImage { image { id url } } } }
					ing_1_qty: metafield(namespace: "custom", key: "ing_1_qty") { id, value }
					ing_2_name: metafield(namespace: "custom", key: "ing_2_name") { id, value }
					ing_2_img: metafield(namespace: "custom", key: "ing_2_img") { reference { ... on MediaImage { image { id url } } } }
					ing_2_qty: metafield(namespace: "custom", key: "ing_2_qty") { id, value }
					ing_3_name: metafield(namespace: "custom", key: "ing_3_name") { id, value }
					ing_3_img: metafield(namespace: "custom", key: "ing_3_img") { reference { ... on MediaImage { image { id url } } } }
					ing_3_qty: metafield(namespace: "custom", key: "ing_3_qty") { id, value }
					ing_4_name: metafield(namespace: "custom", key: "ing_4_name") { id, value }
					ing_4_img: metafield(namespace: "custom", key: "ing_4_img") { reference { ... on MediaImage { image { id url } } } }
					ing_4_qty: metafield(namespace: "custom", key: "ing_4_qty") { id, value }
					ing_5_name: metafield(namespace: "custom", key: "ing_5_name") { id, value }
					ing_5_img: metafield(namespace: "custom", key: "ing_5_img") { reference { ... on MediaImage { image { id url } } } }
					ing_5_qty: metafield(namespace: "custom", key: "ing_5_qty") { id, value }
					ing_6_name: metafield(namespace: "custom", key: "ing_6_name") { id, value }
					ing_6_img: metafield(namespace: "custom", key: "ing_6_img") { reference { ... on MediaImage { image { id url } } } }
					ing_6_qty: metafield(namespace: "custom", key: "ing_6_qty") { id, value }
					benefit_1_icon: metafield(namespace: "custom", key: "benefit_1_icon") { reference { ... on MediaImage { image { id url } } } }
					benefit_1_title: metafield(namespace: "custom", key: "benefit_1_title") { id, value }
					benefit_1_text: metafield(namespace: "custom", key: "benefit_1_text") { id, value }
					benefit_2_icon: metafield(namespace: "custom", key: "benefit_2_icon") { reference { ... on MediaImage { image { id url } } } }
					benefit_2_title: metafield(namespace: "custom", key: "benefit_2_title") { id, value }
					benefit_2_text: metafield(namespace: "custom", key: "benefit_2_text") { id, value }
					benefit_3_icon: metafield(namespace: "custom", key: "benefit_3_icon") { reference { ... on MediaImage { image { id url } } } }
					benefit_3_title: metafield(namespace: "custom", key: "benefit_3_title") { id, value }
					benefit_3_text: metafield(namespace: "custom", key: "benefit_3_text") { id, value }
					benefit_4_icon: metafield(namespace: "custom", key: "benefit_4_icon") { reference { ... on MediaImage { image { id url } } } }
					benefit_4_title: metafield(namespace: "custom", key: "benefit_4_title") { id, value }
					benefit_4_text: metafield(namespace: "custom", key: "benefit_4_text") { id, value }
					benefit_5_icon: metafield(namespace: "custom", key: "benefit_5_icon") { reference { ... on MediaImage { image { id url } } } }
					benefit_5_title: metafield(namespace: "custom", key: "benefit_5_title") { id, value }
					benefit_5_text: metafield(namespace: "custom", key: "benefit_5_text") { id, value }
					benefit_6_icon: metafield(namespace: "custom", key: "benefit_6_icon") { reference { ... on MediaImage { image { id url } } } }
					benefit_6_title: metafield(namespace: "custom", key: "benefit_6_title") { id, value }
					benefit_6_text: metafield(namespace: "custom", key: "benefit_6_text") { id, value }
					how_to_use_text: metafield(namespace: "custom", key: "how_to_use") { id, value }
					how_img: metafield(namespace: "custom", key: "how_img") {
					reference { ... on MediaImage { image { id url } } }
					}
					ingredients_img1: metafield(namespace: "custom", key: "ingredients_img1") { reference { ... on MediaImage { image { id url } } } }
					ingredients_title1: metafield(namespace: "custom", key: "ingredients_title1") { id, value }
					ingredients_description1: metafield(namespace: "custom", key: "ingredients_description1") { id, value }
					ingredients_img2: metafield(namespace: "custom", key: "ingredients_img2") { reference { ... on MediaImage { image { id url } } } }
					ingredients_title2: metafield(namespace: "custom", key: "ingredients_title2") { id, value }
					ingredients_description2: metafield(namespace: "custom", key: "ingredients_description2") { id, value }
					ingredients_img3: metafield(namespace: "custom", key: "ingredients_img3") { reference { ... on MediaImage { image { id url } } } }
					ingredients_title3: metafield(namespace: "custom", key: "ingredients_title3") { id, value }
					ingredients_description3: metafield(namespace: "custom", key: "ingredients_description3") { id, value }
					ingredients_img4: metafield(namespace: "custom", key: "ingredients_img4") { reference { ... on MediaImage { image { id url } } } }
					ingredients_title4: metafield(namespace: "custom", key: "ingredients_title4") { id, value }
					ingredients_description4: metafield(namespace: "custom", key: "ingredients_description4") { id, value }
					ingredients_img5: metafield(namespace: "custom", key: "ingredients_img5") { reference { ... on MediaImage { image { id url } } } }
					ingredients_title5: metafield(namespace: "custom", key: "ingredients_title5") { id, value }
					ingredients_description5: metafield(namespace: "custom", key: "ingredients_description5") { id, value }
					ingredients_img6: metafield(namespace: "custom", key: "ingredients_img6") { reference { ... on MediaImage { image { id url } } } }
					ingredients_title6: metafield(namespace: "custom", key: "ingredients_title6") { id, value }
					ingredients_description6: metafield(namespace: "custom", key: "ingredients_description6") { id, value }
				}
				}
			GQL;

		$data = json_encode([
			'query' => $apiQuery,
			'variables' => ['id' => $productGid]
		]);

		$curl_r = curl_init($storeUrl);
		curl_setopt_array($curl_r, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $data,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				"X-Shopify-Access-Token: $apiAccessToken"
			],
		]);
		$apiResponse = curl_exec($curl_r);

		if (curl_errno($curl_r)) {
			echo 'Request Error: ' . curl_error($curl_r);
			exit;
		}
		curl_close($curl_r);

		$apiResponseData = json_decode($apiResponse, true);

		// echo "<pre>";
		// print_r($apiResponseData);
		// echo "<br>";
		// echo "<br>";
		// echo "<br>";
		// echo "<br>";
		// echo "<br>";

		$apiProductData = $apiResponseData['data']['product'] ?? null;

		// echo json_encode($apiProductData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
		// exit;

		if (!$apiProductData) {
			http_response_code(404);
			echo json_encode([
				'error' => 'Product not found. Please check the product ID and try again.',
				'requested_id' => $productId
			], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
			exit;
		}

		// echo json_encode($apiProductData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
		// exit;
		// if (!$product) {
		//     echo json_encode(["error" => "Invalid response structure"]);
		//     exit;
		// }

		$fomatedProductData = [];
		$fomatedProductData['product'] = [
			// "id" => $apiProductData['id'],
			"id" => preg_replace('/\D/', '', $apiProductData['id']),
			"gid" => $apiProductData['id'],
			"title" => $apiProductData['title'],
			"description" => $apiProductData['description'],
			"featured_image" => $apiProductData['featuredMedia']['image']['url'] ?? null,
			"short_description" => $apiProductData['short_description']['value'] ?? null,
			"vendor" => $apiProductData['vendor'],
			"tags" => $apiProductData['tags'] ?? [],
		];


		$productVariants = [];
		if (!empty($apiProductData['variants']['edges'])) {
			$variantEdges = $apiProductData['variants']['edges'] ?? [];

			foreach ($variantEdges as $variantEdge) {
				$variant = $variantEdge['node'];

				if (!empty($variant['image']['src'])) {
					$image = $variant['image']['src'];
				} else {
					$image = $apiProductData['featuredMedia']['image']['url'] ?? null;
				}

				$productVariants[] = [
					// "id" => $variant['id'],
					"id" => preg_replace('/\D/', '', $variant['id']),
					"gid" => $variant['id'],
					"title" => $variant['title'],
					"sku" => $variant['sku'],
					"price" => $variant['price'],
					"compare_at_price" => $variant['compareAtPrice'],
					'image' => $image
				];
			}
		}
		$fomatedProductData['product']['variants'] = $productVariants;

		$productIngredients = [];
		for ($i = 1; $i <= 6; $i++) {
			$name = $apiProductData["ing_{$i}_name"]['value'] ?? null;
			$name_id = $apiProductData["ing_{$i}_name"]['id'] ?? null;
			$image = $apiProductData["ing_{$i}_img"]['reference']['image']['url'] ?? null;
			$image_id = $apiProductData["ing_{$i}_img"]['reference']['image']['id'] ?? null;
			$desc = $apiProductData["ing_{$i}_qty"]['value'] ?? null;
			$desc_id = $apiProductData["ing_{$i}_qty"]['id'] ?? null;

			if (!$name && !$image && !$desc) {
				$name = $apiProductData["ingredients_title{$i}"]['value'] ?? null;
				$name_id = $apiProductData["ingredients_title{$i}"]['id'] ?? null;
				$image = $apiProductData["ingredients_img{$i}"]['reference']['image']['url'] ?? null;
				$image_id = $apiProductData["ingredients_img{$i}"]['reference']['image']['id'] ?? null;
				$desc = $apiProductData["ingredients_description{$i}"]['value'] ?? null;
				$desc_id = $apiProductData["ingredients_description{$i}"]['id'] ?? null;
				// $image = $apiProductData["ingredients_img{$i}"] ?? $image;
				// $desc = $apiProductData["ingredients_description{$i}"] ?? $desc;
			}

			if ($name || $image || $desc) {
				$productIngredients[] = [
					"name" => $name,
					"name_id" => $name_id,
					"image" => $image,
					"image_id" => $image_id,
					"description" => $desc,
					"desc_id" => $desc_id
				];
			}
		}
		$fomatedProductData['product']['ingredients'] = $productIngredients;

		$productBenefits = [];
		for ($i = 1; $i <= 6; $i++) {
			$icon = $apiProductData["benefit_{$i}_icon"]['reference']['image']['url'] ?? null;
			$icon_id = $apiProductData["benefit_{$i}_icon"]['reference']['image']['id'] ?? null;
			$title = $apiProductData["benefit_{$i}_title"]['value'] ?? null;
			$title_id = $apiProductData["benefit_{$i}_title"]['id'] ?? null;
			$text = $apiProductData["benefit_{$i}_text"]['value'] ?? null;
			$text_id = $apiProductData["benefit_{$i}_text"]['id'] ?? null;
			// if ($icon || $title || $text) {
			//   $productBenefits[] = [
			//     "icon" => $icon,
			//     "title" => $title,
			//     "text" => $text
			//   ];
			// }
			if (!empty($icon) || !empty($title) || !empty($text)) {
				$productBenefits[] = [
					"icon" => $icon,
					"icon_id" => $icon_id,
					"title" => $title,
					"title_id" => $title_id,
					"text" => $text,
					"text_id" => $text_id
				];
			}
		}

		$fomatedProductData['product']['benefits'] = $productBenefits;

		$fomatedProductData['product']['how_to_use'] = [
			"image" => $apiProductData['how_img']['reference']['image']['url'] ?? null,
			"image_id" => $apiProductData['how_img']['reference']['image']['id'] ?? null,
			"text" => $apiProductData['how_to_use_text']['value'] ?? null,
			"text_id" => $apiProductData['how_to_use_text']['id'] ?? null
		];

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($fomatedProductData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
	}

	public function UpdateParkingOrder_post()
	{
		$payload        = json_decode($this->input->raw_input_stream, true);
		$headerData     = $this->input->request_headers();
		$payload        = json_decode($this->input->raw_input_stream, true);
		$branchUser     = null;
		$password       = null;

		if (!empty($headerData['Authorization'])) {
			$authHeader = $headerData['Authorization'];
			if (strpos($authHeader, 'Basic ') === 0) {
				$decoded = base64_decode(substr($authHeader, 6));
				if (strpos($decoded, ':') !== false) {
					list($branchUser, $password) = explode(':', $decoded, 2);
				}
			}
		}
		$branchData = $this->Branch_model->validate_branch_user($branchUser, $password);

		if (!empty($branchData)) {

			$OrderStatus = $this->Api_model->update_parking_order($payload);
			if ($OrderStatus) {
				$this->db->where('id', $payload['sale_id']);
				//$this->db->where('api_source','S2H');
				$checkResult = $this->db->get('orders')->row_array();
				if (!empty($checkResult)) {
					$payload['order_number'] = $payload['sale_id'];
                    $payload['status'] = 'Activated';
					$this->passToSalesforce($payload);
				}
				$output['errorCode'] = "200";
				$output['response'] = $OrderStatus['message'];
				$output['order']['number'] = $OrderStatus['order']['number'];
				$output['status'] = $OrderStatus['status'];
				$insert = [
					'response' => json_encode($payload),
					'is_enter' => 000
				];
			} else {
				//$this->passToBodyShuddhi($payload);
				$payload['status'] = 'Activated';
				$this->passToSalesforce($payload);
			}
		} else {
			$output['errorCode'] = "201";
			$output['message'] = "Branch must be active";
			$output['response'] = "Branch Username/Password not match";
			$output['status'] = false;
		}

		$this->response($output, REST_Controller::HTTP_OK);
	}

	public function payu_qr_payment_status_post_old()
	{
		// // Test -- Bypassed
		// echo json_encode([
		// 	'status' => true,
		// 	'payment_status' => 'SUCCESS',
		// 	'transaction_id' => 'PAYU_TXN_ID_1234567890',
		// 	'bank_ref_num' => 'PAYU_TXN_BANK_REF_1234567890',
		// 	'message' => 'Payment verified successfully (bypassed for testing)'
		// ]);exit;

		// Get raw input
		$rawData = json_decode($this->input->raw_input_stream, true);

		// Validate transaction ID
		if (empty($rawData['transactionId'])) {
			return $this->response([
				'status'  => false,
				'message' => 'Transaction ID is required'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		$txnid = $rawData['transactionId'];
		$reference_id = $rawData['referenceId'];
		$reference_type = $rawData['referenceType'];
		$uhid = $rawData['uuid'];
		$bank_ref_num = '';
		// PayU Credentials
		$key  = "GkvTXccH";
		$salt = "BsaYwV1QIT";

		// PayU Status API
		$command = "verify_payment";
		$var1    = $txnid;

		// Generate Hash: key|command|var1|salt
		$hash_string = $key . '|' . $command . '|' . $var1 . '|' . $salt;
		$hash = strtolower(hash('sha512', $hash_string));

		// Build POST data
		$postData = http_build_query([
			'key'     => $key,
			'command' => $command,
			'hash'    => $hash,
			'var1'    => $var1
		]);

		// FIXED: Added ?form=2 parameter (REQUIRED by PayU)
		$ch = curl_init('https://info.payu.in/merchant/postservice.php?form=2');
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $postData,
			CURLOPT_HTTPHEADER     => [
				'Content-Type: application/x-www-form-urlencoded'
			],
			CURLOPT_SSL_VERIFYPEER => true,  // Enable SSL verification
			CURLOPT_TIMEOUT        => 30,     // Set timeout
			CURLOPT_FOLLOWLOCATION => false   // Don't follow redirects
		]);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);

		// Enhanced error logging
		if ($response === false || empty($response)) {
			// Log cURL error
			// Check if a failed record already exists for this transaction
			$exists = $this->db
				->where('reference_id', $reference_id)
				->where('reference_type', $reference_type)
				->where('uhid', $uhid)
				->where('payment_status', 'failed')
				->where('order_id IS NULL', null, false) // important
				->limit(1)
				->get('invoice_payu_payment_logs')
				->row();

			if (!$exists) {
				// Insert only once
				$this->db->insert('invoice_payu_payment_logs', [
					'reference_id'   => $reference_id,
					'reference_type' => $reference_type,
					'uhid'           => $uhid,
					'payment_status' => 'failed',
					'transaction_id' => $txnid,
					'payu_payload'   => json_encode([
						'error'      => 'cURL failed',
						'curl_error' => $curlError,
						'http_code'  => $httpCode
					]),
					'created_at'     => date('Y-m-d H:i:s')
				]);
			}

			return $this->response([
				'status'         => false,
				'payment_status' => 'PENDING',
				'transaction_id' => $txnid,
				'message'        => 'Unable to verify payment. cURL error: ' . $curlError
			], REST_Controller::HTTP_OK);
		}

		// Decode PayU response
		$payuResponse = json_decode($response, true);



		// Check if response is valid
		if (json_last_error() !== JSON_ERROR_NONE) {
			return $this->response([
				'status'         => false,
				'payment_status' => 'ERROR',
				'transaction_id' => $txnid,
				'bank_ref_num'   => $bank_ref_num,
				'message'        => 'Invalid JSON response from PayU',
				'raw_response'   => $response
			], REST_Controller::HTTP_OK);
		}

		// Initialize payment status
		$paymentStatus = 'PENDING';
		$transactionDetails = null;

		// FIXED: PayU returns transaction_details as object, not array with txnid as key
		// Check for transaction_details in response
		if (!empty($payuResponse['status']) && $payuResponse['status'] == 1) {
			// Success response from PayU
			if (!empty($payuResponse['transaction_details'])) {
				$txnDetails = $payuResponse['transaction_details'];

				// PayU can return single object or array of objects
				// Handle both cases
				if (isset($txnDetails['txnid'])) {
					// Single transaction object
					$transactionDetails = $txnDetails;
				} elseif (isset($txnDetails[$txnid])) {
					// Array with txnid as key
					$transactionDetails = $txnDetails[$txnid];
				}

				// Check payment status
				if ($transactionDetails && isset($transactionDetails['status'])) {
					$status = strtolower($transactionDetails['status']);

					$bank_ref_num = strtolower($transactionDetails['bank_ref_num']);
					// Check if transaction already exists
					$existing = $this->db
						->where('reference_id', $reference_id)
						->where('reference_type', $reference_type)
						->where('order_id IS NULL', null, false) // important
						->where('uhid', $uhid)
						->where('payment_status', 'initiated')
						->order_by('id', 'DESC')
						->limit(1)
						->get('invoice_payu_payment_logs')
						->row();
					if ($status === 'success') {
						// Log full response for debugging
						if ($existing) {
							// Update existing record
							$this->db->where('id', $existing->id)->update(
								'invoice_payu_payment_logs',
								[
									'transaction_id' => $txnid,
									'payment_status' => 'success',
									'payu_payload'   => $response,
									'http_code'      => $httpCode,
									'updated_at'     => date('Y-m-d H:i:s')
								]
							);
						} else {
							// Insert new record
							$this->db->insert('invoice_payu_payment_logs', [
								'transaction_id' => $txnid,
								'reference_id'   => $reference_id,
								'reference_type' => $reference_type,
								'uhid'           => $uhid,
								'payment_status' => 'success',
								'payu_payload'   => $response,
								'http_code'      => $httpCode,
								'created_at'     => date('Y-m-d H:i:s')
							]);
						}

						$paymentStatus = 'SUCCESS';
					} elseif (in_array($status, ['failure', 'failed'])) {
						// Log full response for debugging
						if ($existing) {
							// Update existing record
							$this->db->where('id', $existing->id)->update(
								'invoice_payu_payment_logs',
								[
									'transaction_id' => $txnid,
									'payment_status' => 'failed',
									'payu_payload'   => $response,
									'http_code'      => $httpCode,
									'updated_at'     => date('Y-m-d H:i:s')
								]
							);
						} else {
							// Insert new record
							$this->db->insert('invoice_payu_payment_logs', [
								'transaction_id' => $txnid,
								'reference_id'   => $reference_id,
								'reference_type' => $reference_type,
								'uhid'           => $uhid,
								'payment_status' => 'failed',
								'payu_payload'   => $response,
								'http_code'      => $httpCode,
								'created_at'     => date('Y-m-d H:i:s')
							]);
						}

						$paymentStatus = 'FAILED';
					} elseif ($status === 'pending') {
						$paymentStatus = 'PENDING';
					} else {
						$paymentStatus = strtoupper($status);
					}
				}
			}
		} elseif (!empty($payuResponse['status']) && $payuResponse['status'] == 0) {
			// Transaction not found or error
			$paymentStatus = 'NOT_FOUND';
		}

		return $this->response([
			'status'              => true,
			'payment_status'      => $paymentStatus,
			'transaction_id'      => $txnid,
			'transaction_details' => $transactionDetails,
			'bank_ref_num'        => $bank_ref_num,
			'payu_response'       => $payuResponse
		], REST_Controller::HTTP_OK);
	}

	public function verifyPayuTransaction($txnid)
	{
		// PayU Credentials
		$key  = "GkvTXccH";
		$salt = "BsaYwV1QIT";

		// PayU Status API
		$command = "verify_payment";
		$var1    = $txnid;

		// Generate Hash: key|command|var1|salt
		$hash_string = $key . '|' . $command . '|' . $var1 . '|' . $salt;
		$hash = strtolower(hash('sha512', $hash_string));

		// Build POST data
		$postData = http_build_query([
			'key'     => $key,
			'command' => $command,
			'hash'    => $hash,
			'var1'    => $var1
		]);

		$ch = curl_init('https://info.payu.in/merchant/postservice.php?form=2');
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $postData,
			CURLOPT_HTTPHEADER     => [
				'Content-Type: application/x-www-form-urlencoded'
			],
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_FOLLOWLOCATION => false
		]);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);

		return [
			'response'   => $response,
			'http_code'  => $httpCode,
			'curl_error' => $curlError
		];
	}

	public function send_payu_whatsapp_link_post_old()
	{
		// // Test -- Bypassed
		// echo json_encode([
		// 	'status' => true,
		// 	'payment_status' => 'SUCCESS',
		// 	'transaction_id' => 'PAYU_TXN_ID_1234567890',
		// 	'bank_ref_num' => 'PAYU_TXN_BANK_REF_1234567890',
		// 	'message' => 'Payment verified successfully (bypassed for testing)'
		// ]);exit;

		// Get JSON input
		$input = json_decode(file_get_contents('php://input'), true);

		$phone = $input['phone'] ?? '';
		$uuid = $input['uuid'] ?? '';
		$amount = $input['amount'] ?? 0;
		$name = $input['name'] ?? '';
		$branch = $input['branch'] ?? '';
		$payment = $input['payment'] ?? '';
		$walletName = $input['walletName'] ?? '';
		$referenceId = $input['referenceId'] ?? '';
		$referenceType = $input['referenceType'] ?? '';
		//	$walletName =  'test';
		$this->output->set_content_type('application/json');
		// Validate required inputs
		if (empty($phone) || empty($uuid) || $amount <= 0) {
			$this->output->set_output(json_encode([
				'status'  => false,
				'message' => 'Invalid input parameters'
			]));
			return;
		}

		// Validate phone number (Indian format)
		if (!preg_match('/^[0-9]{10}$/', $phone)) {
			$this->output->set_output(json_encode([
				'status'  => false,
				'message' => 'Invalid phone number format'
			]));
			return;
		}
		// Validate inputs
		/*if (empty($phone) || empty($uuid) || $amount <= 0) {
			echo json_encode([
				'status' => false,
				'message' => 'Invalid input parameters'
			]);
			return;
		}
		
		// Validate phone number
		if (!preg_match('/^[0-9]{10}$/', $phone)) {
			echo json_encode([
				'status' => false,
				'message' => 'Invalid phone number format'
			]);
			return;
		}*/

		try {
			// Load libraries
			$this->load->library('Shorturl');
			$this->load->library('Whatsappmessages');

			// Create PayU QR code
			$responseDeepLink = $this->create_payu_deep_link($uuid, $amount, $name, $phone, $branch, $payment);



			if (isset($responseDeepLink) && $responseDeepLink->status == 'SUCCESS') {

				// Get QR code image URL
				$qrImageUrl = $responseDeepLink->qrImageUrl;
				$transactionId = $responseDeepLink->transactionId;

				// $exists = $this->db
				// ->where('reference_id', $referenceId)
				// ->where('reference_type', $referenceType)
				// // ->where('uhid', $uuid)
				// // ->where('payment_status', 'failed')
				// ->where('order_id IS NULL', null, false) // important
				// ->limit(1)
				// ->get('invoice_payu_payment_logs')
				// ->row();

				// if (!$exists) {
				// Insert only once
				$this->db->insert('invoice_payu_payment_logs', [
					'reference_id'   => $referenceId,
					'reference_type' => $referenceType,
					'uhid'           => $uuid,
					'payment_status' => 'initiated',
					'transaction_id' => $transactionId,
					'amount'         => $amount,
					'payu_payload'   => json_encode([
						'type' => 'WHATSAPP_QR_CREATED',
						'response' => $responseDeepLink
					]),
					'created_at'     => date('Y-m-d H:i:s')
				]);
				// }else{

				// 	$this->db->where('id', $exists->id)->update(
				// 					'invoice_payu_payment_logs',
				// 					[	
				// 						'transaction_id' => $transactionId,
				// 						'updated_at'     => date('Y-m-d H:i:s')
				// 					]
				// 				);

				// }
				// Format phone number (add 91 prefix if not present)
				$formattedPhone = $phone;
				if (strlen($phone) == 10) {
					$formattedPhone = '91' . $phone;
				}

				// Create payment page link (optional - for backup)
				//$paymentPageLink = base_url('payment/qr/' . $transactionId);
				//dd($paymentPageLink);
				//$shortLink = @$this->shorturl->create($paymentPageLink);
				//$shortLink = 'https://jsl1.in/yrgXn';
				//$shortLink = $this->shorturl->create($qrImageUrl);
				$sender = 'SHUDHI';
				$shortLink = $this->shorturl->generateShortUrl($qrImageUrl, $sender);
				// Prepare WhatsApp parameters with QR image
				$paymentCampaignMap = [
					'consultancy_fee'    => 'consul5',
					'medicine_order_fee' => 'mediii',
					'service_order_fee'  => 'serviii5',
					'wallet_fee'         => 'common12nav',
				];

				$campaignName = $paymentCampaignMap[$payment] ?? null;
				$sendAmount = (string) $amount;
				if ($payment == 'wallet_fee') {
					$templateParams = [
						$name,
						$sendAmount,
						$walletName,
						$shortLink

					];
				} else {
					$templateParams = [
						$name,
						$sendAmount,
						$shortLink
					];
				}
				$whtParams = [
					'campaignName' => $campaignName,
					'destination'  => ltrim($formattedPhone, '+'), // no +
					'userName'     => 'Jeena Sikho Lifecare Ltd',
					'templateParams' => $templateParams,
					'source' => 'payu',
					'media' => [
						'url'      => $qrImageUrl,
						'filename' => 'payment_qr'
					],
					'buttons' => [],
					'carouselCards' => [],
					'location' => [],
					'attributes' => [],
					'paramsFallbackValue' => [
						'FirstName' => $name ?? 'User'
					]
				];

				// Send WhatsApp message with QR image
				$whatsappResult = $this->whatsappmessages->SendWhatsAppMessageWithImagePayu($whtParams);
				$this->load->model('Payu_whatsapp_qr_payment_model', 'payuQr');
				$previousQRs = $this->payuQr->get_active_qr_codes($uuid, $payment, $referenceId);
				// ✅ STEP 2: Expire them on PayU side
				if (!empty($previousQRs)) {
					foreach ($previousQRs as $qr) {
						$this->expire_payu_qr($qr['transaction_id']);
					}
				}
				$this->payuQr->deactivate_previous_qr_codes($uuid, $payment, $referenceId);
				$this->payuQr->save_qr_whatsapp_log(array(
					'uhid'           => $uuid,
					'phone'          => $phone,
					'transaction_id' => $transactionId,
					'qr_image'       => $qrImageUrl,
					'amount'         => $amount,
					'payment_type'   => $payment,
					'branch'         => $branch,
					'reference_id'   => $referenceId,
					'reference_type' => $referenceType,
					'status'         => 'SENT'
				));
				// Save QR details to database (optional)
				/*$this->save_qr_whatsapp_log([
					'uhid' => $uuid,
					'phone' => $phone,
					'transaction_id' => $transactionId,
					'qr_image' => $qrImageUrl,
					'amount' => $amount,
					'payment_type' => $payment,
					'branch' => $branch,
					'status' => 'SENT',
					'created_at' => date('Y-m-d H:i:s')
				]);*/

				$this->output
					->set_content_type('application/json')
					->set_output(json_encode([
						'status'          => true,
						'message'         => 'Payment QR code sent successfully via WhatsApp',
						'transaction_id'  => $transactionId,
						'qr_image_url'    => $qrImageUrl,
						'payment_link'    => $shortLink
					]));

				return;
			} else {
				// echo json_encode([
				// 	'status' => false,
				// 	'message' => $responseDeepLink->message ?? 'Failed to generate QR code'
				// ]);
				$this->output
					->set_content_type('application/json')
					->set_output(json_encode([
						'status'  => false,
						'message' => isset($responseDeepLink->message)
							? $responseDeepLink->message
							: 'Failed to generate QR code'
					]));

				return;
			}
		} catch (Exception $e) {
			log_message('error', 'WhatsApp PayU QR Error: ' . $e->getMessage());
			// echo json_encode([
			// 	'status' => false,
			// 	'message' => 'An error occurred while sending payment QR code'
			// ]);
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status'  => false,
					'message' => 'An error occurred while sending payment QR code'
				]));

			return;
		}
	}

	private function expire_payu_qr($transaction_id)
	{
		try {
			$url = 'https://info.payu.in/merchant/postservice.php';
			$key = "GkvTXccH";
			$salt = "BsaYwV1QIT";

			// ✅ CORRECT: var1 first, then hash
			$var1 = json_encode([
				'transactionId' => (string) $transaction_id,
				'product_type'  => 'DBQR' // Dynamic Bharat QR
			]);

			// ✅ Hash generation (same pattern as your create function)
			$hash_string = $key . '|' . 'cancel_qr_payment' . '|' . $var1 . '|' . $salt;
			$hash = strtolower(hash('sha512', $hash_string));

			// ✅ CORRECT ORDER: command, key, hash, var1
			$postData = [
				'command' => 'cancel_qr_payment',
				'key'     => $key,
				'hash'    => $hash,
				'var1'    => $var1
			];

			// Make cURL request
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/x-www-form-urlencoded'
			]);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Add if needed

			$response = curl_exec($ch);
			$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			$error = curl_error($ch);
			curl_close($ch);

			if ($error) {
				log_message('error', 'PayU QR Cancellation cURL Error: ' . $error);
				return false;
			}

			$result = json_decode($response, true);

			// Log the response for debugging
			log_message('info', 'PayU Cancel QR Response for ' . $transaction_id . ': ' . json_encode($result));

			// Check success
			if (isset($result['status']) && $result['status'] == 1) {
				return true;
			}

			log_message('error', 'PayU QR Cancellation Failed: ' . json_encode($result));
			return false;
		} catch (Exception $e) {
			log_message('error', 'PayU QR Cancellation Exception: ' . $e->getMessage());
			return false;
		}
	}

	private function create_payu_deep_link($uuid, $amount, $name, $phone, $branch, $payment)
	{
		try {
			$url = 'https://info.payu.in/merchant/postservice.php';
			$key = "GkvTXccH"; // Your PayU merchant key
			$salt = "BsaYwV1QIT"; // Your PayU salt

			// Generate unique transaction ID
			// $transaction = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyz"), 0, 8);
			$transaction = strtoupper(
				substr(
					md5(
						uniqid(
							mt_rand(),
							true
						)
					),
					0,
					12
				)
			);

			// Prepare QR code parameters (NOT payment link)
			$var1 = json_encode([
				'transactionId'     => (string) $transaction,
				'transactionAmount' => (string) $amount,
				'expiryTime'        => '86400',          // 24 hours
				'qrName'            => 'PayU',           // Required for QR

				// These are sent but ignored by PayU QR API
				'firstname'         => (string) $name,
				'phone'             => (string) $phone,

				// USE ONLY udf2–udf5 FOR YOUR CUSTOM DATA
				'udf2'              => (string) $uuid,                      // Your reference ID
				'udf3'              => $name . '_' . $phone . '_' . $uuid, // Customer info
				'udf4'              => (string) $branch,                    // Branch name
				'udf5'              => 'QR_PAYMENT_' . $payment,           // Payment type

				'outputType'        => 'base64'          // Required for QR image
			]);

			// Generate hash for QR code generation
			$hash_string = $key . '|' . 'generate_dynamic_bharat_qr' . '|' . $var1 . '|' . $salt;
			$hash = strtolower(hash('sha512', $hash_string));

			// Prepare request data
			$postData = [
				'command' => 'generate_dynamic_bharat_qr',  // ✅ CHANGED FROM create_payment_link
				'key'     => $key,
				'hash'    => $hash,
				'var1'    => $var1
			];

			// Make cURL request
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/x-www-form-urlencoded'
			]);
			curl_setopt($ch, CURLOPT_TIMEOUT, 45);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));

			$response = curl_exec($ch);
			$error = curl_error($ch);
			curl_close($ch);

			if ($error) {
				log_message('error', 'PayU API Error: ' . $error);
				return (object)[
					'status' => 'FAILED',
					'message' => 'Connection error'
				];
			}

			$result = json_decode($response, true);

			// Check if QR code was generated successfully
			if (isset($result['qrString'])) {
				// Process base64 image
				$base64_code = $result['qrString'];
				$base64_code = preg_replace('#^data:image/\w+;base64,#i', '', $base64_code);
				$imageData = base64_decode($base64_code);
				$sourceImage = imagecreatefromstring($imageData);

				if ($sourceImage !== false) {
					// Generate filename and path
					$fileName = "PAYMENT" . rand(1000, 99999) . time();
					$uploadPath = FCPATH . 'uploads/dbqr/';
					$relativePath = 'uploads/dbqr/' . $fileName . '.png';
					$uploadFile = $uploadPath . $fileName . '.png';

					// Create directory if it doesn't exist
					if (!is_dir($uploadPath)) {
						mkdir($uploadPath, 0755, true);
					}

					// Resize to 400x400
					$width = imagesx($sourceImage);
					$height = imagesy($sourceImage);
					$targetWidth = 400;
					$targetHeight = 400;
					$resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);

					imagecopyresampled(
						$resizedImage,
						$sourceImage,
						0,
						0,
						0,
						0,
						$targetWidth,
						$targetHeight,
						$width,
						$height
					);

					// Save resized image
					if (imagepng($resizedImage, $uploadFile)) {
						$img_url = base_url($relativePath);

						// Free memory
						imagedestroy($sourceImage);
						imagedestroy($resizedImage);

						return (object)[
							'status'        => 'SUCCESS',
							'qrImageUrl'    => $img_url,           // ✅ Returns image URL
							'fileName'      => $fileName . '.png',
							'transactionId' => $transaction,
							'message'       => 'QR code generated successfully'
						];
					} else {
						imagedestroy($sourceImage);
						imagedestroy($resizedImage);
						return (object)[
							'status'  => 'FAILED',
							'message' => 'Failed to save QR image'
						];
					}
				} else {
					return (object)[
						'status'  => 'FAILED',
						'message' => 'Invalid base64 image data'
					];
				}
			} else {
				log_message('error', 'PayU QR Generation Failed: ' . json_encode($result));
				return (object)[
					'status'  => 'FAILED',
					'message' => $result['message'] ?? 'Failed to generate QR code'
				];
			}
		} catch (Exception $e) {
			log_message('error', 'PayU QR Code Exception: ' . $e->getMessage());
			return (object)[
				'status'  => 'FAILED',
				'message' => 'Exception occurred'
			];
		}
	}

	public function createdbqrpayupayment_post_old()
	{
		// // Test -- Bypassed
		// echo json_encode([
		// 	'status'  => true,
		// 	'url'     =>  'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAOEAAADhCAMAAAAJbSJIAAAAe1BMVEX///8DBAUAAABhYWENDhDh4eEZGxygoKAmJifKysqmpqf29vZ4eHiys7NISEnq6urX19cgISNgYGBZWVkTFRfGxsZpaWp/f38JCw5QUFCSkpKenp7e3t7T09OMjI27u7s/Pz8tLi9zc3Px8fE3ODmsrKxERER8fHyFhYZnTmnzAAAKuUlEQVR4nO2d60LqOhCFbSxUUSwXQaAoinLw/Z/w7MwEutIktMUgsPesX72l6QfNbTKT3tyIRCKRSCQSiUQikUgkEolEIpFIJBKJRCKRaKdidNtUozUnmeud8YS2V2M6sdTbD9m4vHaaQyYTOjHnnXWLHIsIhCPVXDNOwjs9/oFou3tPhGu8uAOZ9PgQ78xa5DiKQHirkqZSXUNIO0yY6R11x4SP5b1UahPSMd7ptsjxVgiFcE9YWyAsQtKmfHZDeLMNE0I57LbIMRqhuqup1O4UEFJdejvN/qjHybsveqd4ChGusC7ttsgxHmHdnW6RkJWWP3WCv7uP0FK3RY5nJTxcnIRQCC+O0K0FL5PwoePqAa4yhEt9PLcIh3elmMAQ5nyXEGFdjrEJO8NZams27LiEik5hxTnM7kt9I+Gtvjj5CBHW5Rid0O0Uz3yElZZh3+KzekjIHfvnIGFNjtEJ02rtUf4VSOhUK2HCUAFumKMQCmFswgctM9xIB7Qzxj731RM+bNaPj4/bOV2bTB9JPdLfQrh2O+OZm+M1Ez66Z4RQCM9JiP2QIVoxrA74FROqjyfQov9HG65Fh3Tka0Y765U+s7pKwuIz3+seTBpq3dGHVnfwhw6vkhDbuE4KzcQjDX/ukfAq+zRVwjKJRciHhPD3CNuMDz2EfMLzll7O+LDFGN/YvPOJHtb3iVBRajWiQ9mwPHQ5Y/w2dprlJ233Um2aGfL/tSCrzOKZDvE795ZflJ2m7qqueyLDzja/uD08VNPi//S5mujHhFBJ7AjhkBD+8LmaSAjxqiChqei5et206Hn/9Lma6Nj5w/GqJNzNH055YrHQOy8MwoTnnz88Zg7YneW+eeQWn7a5xTeE558DbqZm8/hWn2ZPSEmQsFmOQiiEWm18okwHOlQObcIhXcWEGyR8bpFjDJ+o9azbVM9fhlDvqP5hwtevZ51kuun1epspEtKJZpqtIxD+UEFCo9uyYkxU4B6XrXpCKFVnesafSQiF8PJlCF9pZ+sSjs5f08xDTdFH7l7FO7zNDsrW2IK3mXDCR76Xg8Fg+WYQISFr6cl4CTnOIxCG+jTqKa9eFezT2AmDfRpzPmSGNKdPY00UQiG8aMKxVcqR8NMi1EoNISkDQk9N04ww99Q0OeQ4jkA46ZVazMonUQn2uakD3Vun1B1+09vZsiRU3W86ND88erIIN9R/v/vuVfV9BzlOIhCicssdD2UZI5aQxLJibFsQsinZcjVi/UlY5hhbbqnYPZU1kB0ECOtGwBVC+GkqhGVCIRRChzDQgSuNEU45dCNKdoRd6KJ5CDkkbOghxIQxtNL224JNEvltIHButNZG3owtvqPvbC9PRIkhHEz1vcb9EGGfjMQjSpjhb2YljKFxo3Zn5LaH2IJ62kNLde3hJhqOR0fMWxy2BrYipJKvVLw/LPjsQvgvEGrtLMIeLFCYkM9bhOyL8QuE4xycBHLHeSAf6ZCR4c4i7BJCRMlwPYB7IaHigJMF3HjCSTLXUyE2YUKOHh/ccG9VxQMkVS8UK/IaIKxGlIDTiEX4SjcBB5PZHSVcvSeOt0lkQvP+7LsmgRb/JkRY8dXXmh2Iki3FCfMnODQ7DSE+aK0jbC1hUg5kvYTVhHkw+FQIhbAk5CKQ0pB6vzRCeeJPP/hhr4YRJR3rEIn2bMKJPtR5hww5FGWfWSRC9U42gw0/1STT22udo5ot6IQJDyFtQ4RWRIkhLPgQ3f6bk6OnZjrSh6Yvvf0s4z4URWsdYwwVbPH7RJiiXQg72z7CNf4VTDiGrsLSTW+OcIu/saxapBiWqDpCsO0FdWBNBezuDULja+WOscyZk/pECeHVEAZHwBahZTfePVcpK6LEEO4KcEm4rCHMVDWXKISZruzWbBX5BMOsqUuxSrTqUjXfQp0HFmHz1KYSfueKlerStxrCCWby0WjM00TY7lRm8+Bls5ooJszg4CBYS1pWDj9gOT7ETEbRCFHheRJLTHh4gqWNvOPDeDMzQvhXEmJl1orQqQsPlEDMxE+oFcOvjeUGhqQcXZf276t6DREqKzqEr4J72YBJedWOsDOBTOb6AjWNRugJDCm4MsU1PYyChAuw8PQ5ZoYiSvKFS8iWoQna2jYpLB/C98r9j3uEPIEhfeW+ee5VFiEeCs7MGEKI7Cr7NKDYMzOeoIJ+sP06HSGcF0IhdAmh8uaZoFWw2+UWlDxIuHNLQDhoB3IktHre8QjfaMpwRNN4b9xCvNM04XgBgSG3PZo/5F+A5g8LngnmacBxEiLke73jv0NL2WW8xicl3BG+FuXEZMaP9RaBkGcG+Z3JseFmfxrPX2HNARf457uEnhbfvCLw1py4xQ/FARufKF9QgTOP7yuaGAfsK8CQ8MS9NiG8fsIRvO+dBArVvhyWNZvpdNiEIJyOry+Hv0VIESUp93A7HxTswVX/R+F4mbFfm6lp+mzFhfCQdNorfdHMn5+yX5xVl0KQiSFcO95txvwRe/RkZC1RghbhFK9SUAkb8bTcGj2Ggu2hz+JhKTkdYZ1R0MgNBW3mE9VGQiiE/y7hFAs8Rj+YKc7XgY6hoPpRzZe08wAJpzXxFp4KBSufX6hpauV5nqC3ck3MjBlbcFz4htsXrr2np2wt6uQO9jxuokY1cU/u+DC+r/4REkKUEF4ooaM0WNPUxAH7CGPXNEfEchduPxkttz1VDUXxxHLv+vquJcqknkUePTXTc/3tbryGXU88/ihEaM1onGlNhVpCSBJaU6HOmmiSC6EQloS1RfBYQssMyefTcDl0FM+a2GqNIdYmK0NRPslgXLy6hJYpmRNSxIix9VqEq3E12ygW4aPXieIfmR1xllhxWi8bvAK17eGJdDShu8CjZ60vu1S59xXCGBJCvMoitLomHBjiIbywcthw7UvWl/Zh6O5Mydq7IIWPXO0Au+VnSxLlhqoYT4WiU7ol8EMsMZI8HmHD9UtZFB5yzxb+B9qedFzCl/KzJYkTqGL7pKgtm7A+9J41BxKRsNkatDUK9mmCfh3VxWvLlic6YbN1hI8mPCyfGVIIz0UIChPiW3pphLwOO1eyD7jjIVzolds/C5fQLoh0BBdz54R5jBr1CEJaUf+drbj9d70zxknT5aa/12pMi+x/uOOi/2jB/QJX4rAW5OdMvs9DqKB5D4bV729ffRnNjT05Wn9r7NHT0WuyB5dGwNt7FMzRd5UQCuGRhOBSUUvo1JuVHN3zCQ6wz0TI7hnTEGFngxElFH1iWfitYRdFp2zneP5pe4rovGO+M5MECCf42ZIuBYu8Bgi1I84+NHN33sR0npMQrwouM2POu5Fdv+hfKoR/GWHDb5QgHClMyOef2xBilz06YcNvlMCDJrD4gyXPN0qaEZqvnJ5mjN/QToMPagJD3LATzzdKGhGqdHJCO03dVR7C4Out3OLUkPAkKw78mLBmGTQhFMLzE1phDJZwYbmBO7YNe33FJmw1f4iEnNBElEyzqgo0bwxMl70aUZKo/8q4E5XALGK8+cOW3yjB1xDP17RhA3vYhVWuu43/dAzCRqpbzawhYWh5Xt8dz/kFDyG8HMI2PlEzQxhSLSFcVQTvErscFoEFPT0amS+GzAPnx6vDWeUcycdefq7jhS/HeKuYikQikUgkEolEIpFIJBKJRCKRSCQSiUQi0fXrf2QL6ARilttoAAAAAElFTkSuQmCC', 
		// 	'transaction_id'=>'PAYU_TXN_ID_1234567890',
		// 	'message' => 'QR image generate successfully',
		// ]);
		// exit;

		$rawData = json_decode(file_get_contents('php://input'), true);
		if (!empty($rawData)) {
			$validationRules = [
				'uuid' => [
					'required' 	=> 'uuid Id is required',
				],
				'amount' => [
					'required' 	=> 'amount uuid is required',
				],
				'name' => [
					'required' 	=> 'Nmae is required',
				],

				'phone' => [
					'numeric' 	 => 'Phone Number must be a number',
					'min_length' => ['value' => 10, 'message' => 'Phone number must be at least 10 digits'],
					'max_length' => ['value' => 10, 'message' => 'Phone number cannot exceed 10 digits']
				],

			];

			// Run Validation
			$this->load->library('ApiValidation');

			$this->apivalidation = new ApiValidation($this->db);
			$this->apivalidation->validate($validationRules);

			$uuid = $rawData['uuid'];
			$amount = $rawData['amount'];
			$name = $rawData['name'];
			$phone = $rawData['phone'];
			$branch = $rawData['branch'];
			$payment_type = $rawData['payment'];
			$reference_id = $rawData['referenceId'];
			$reference_type = $rawData['referenceType'];

			$url = 'https://info.payu.in/merchant/postservice.php';
			$key = "GkvTXccH";
			$salt = "BsaYwV1QIT";
			if (!empty($rawData['transactionId'])) {
				$transaction = $rawData['transactionId'];
			} else {
				$transaction = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyz"), 0, 8);
			}
			$var1 = json_encode([
				'transactionId'     => (string) $transaction,
				'transactionAmount' => (string) $amount,
				'expiryTime'        => '86400',          // WILL GO TO UDF1 (PayU internal)
				'qrName'            => 'PayU',

				// These two are ignored by PayU QR (still safe to send)
				'firstname'         => (string) $name,
				'phone'             => (string) $phone,

				// USE ONLY udf2–udf5 FOR REAL DATA
				'udf2'              => (string) $uuid,                // your actual reference
				'udf3'              => $name . '_' . $phone . '_' . $uuid,           // customer info
				'udf4'              => (string) $branch,               // branch
				'udf5'              => 'QR_PAYMENT' . '_' . $payment_type,

				'outputType'        => 'base64'
			]);

			// Generate hash
			$hash_string = $key . '|' . 'generate_dynamic_bharat_qr' . '|' . $var1 . '|' . $salt;
			$hash_creation = strtolower(hash('sha512', $hash_string));
			$datas = [
				'command' => 'generate_dynamic_bharat_qr',
				'key' => $key,
				'hash' => $hash_creation,
				'var1' => $var1
			];
			$postFields = http_build_query($datas);

			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/x-www-form-urlencoded'
			]);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
			$response = curl_exec($ch);
			$error = curl_error($ch);
			curl_close($ch);
			$response = json_decode($response, true);

			if (
				empty($response)
				|| !isset($response['qrString'])
				|| empty($response['qrString'])
			) {
				return $this->response([
					'status' => false,
					'message' => 'PayU QR generation failed',
					'payu_response' => $response
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			// $exists = $this->db
			// 		->where('transaction_id',$transaction)
			// 		->where('reference_id', $reference_id)
			// 		->where('reference_type', $reference_type)
			// 		// ->where('uhid', $uuid)
			// 		// ->where('payment_status', 'failed')
			// 		->where('order_id IS NULL', null, false) // important
			// 		->limit(1)
			// 		->get('invoice_payu_payment_logs')
			// 		->row();

			$data = [
				'transaction_id' => $transaction,
				'reference_id'   => $reference_id,
				'reference_type' => $reference_type,
				'uhid'           => $uuid,
				'payment_status' => 'initiated',
				'payu_payload'   => json_encode($response),
				'amount'         => $amount,
				'updated_at'     => date('Y-m-d H:i:s')
			];

			// if ($exists) {

			// 	// Update transaction_id if record exists
			// 	$this->db->where('id', $exists->id);
			// 	$this->db->update('invoice_payu_payment_logs', $data);

			// } else {
			// Insert only once
			$data['created_at'] = date('Y-m-d H:i:s');

			$this->db->insert(
				'invoice_payu_payment_logs',
				$data
			);
			// }		

			$base64_code = $response['qrString'];
			$base64_code = preg_replace('#^data:image/\w+;base64,#i', '', $base64_code);
			$imageData = base64_decode($base64_code);
			$sourceImage = imagecreatefromstring($imageData);
			// Generate filename and path
			$fileName = "PAYMENT" . rand(1000, 99999) . time();
			$uploadPath = FCPATH . 'uploads/dbqr/';
			$relativePath = 'uploads/dbqr/' . $fileName . '.png';
			$uploadFile = $uploadPath . $fileName . '.png';
			if ($sourceImage !== false) {
				$width = imagesx($sourceImage);
				$height = imagesy($sourceImage);

				// Resize to 400x400
				$targetWidth = 400;
				$targetHeight = 400;
				$resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);

				imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

				// Save resized image
				if (imagepng($resizedImage, $uploadFile)) {
					$img_url = base_url($relativePath);
					$this->response([
						'status'  => true,
						'url'     =>  $img_url,
						'transaction_id' => $transaction,
						'message' => 'QR image generate successfully',
					], REST_Controller::HTTP_OK);

					$params = [
						'uhid'  => $uuid,
						'phone' => $phone,
						'image' => $fileName . '.png'
					];

					$save =  $this->Salesforce_to_hiims->save_qr($params);
					return;
				} else {

					$this->response([
						'status'  => false,
						'message' => 'Failed to save image.',
					], REST_Controller::HTTP_BAD_REQUEST);
					return;
				}
				// Free memory
				imagedestroy($sourceImage);
				imagedestroy($resizedImage);
			} else {
				$this->response([
					'status'  => false,
					'message' => 'Invalid base64 image data.',
				], REST_Controller::HTTP_BAD_REQUEST); // 400 Bad Request
				return;
			}
		} else {
			$this->response([
				'status'  => false,
				'message' => 'Some went wrong server is not respond try again',
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}
	}

	public function checkPayuPayment_post()
	{
		$reference_id   = $this->input->post('reference_id');
		$reference_type = $this->input->post('reference_type');
		$uhid           = $this->input->post('uhid');

		$row = $this->db
			->where('reference_id', $reference_id)
			->where('reference_type', $reference_type)
			->where('uhid', $uhid)
			->where('payment_status', 'success')
			->where('order_id IS NULL', null, false) // important
			//->where('DATE(created_at) = CURDATE()', null, false)
			->where('created_at >=', date('Y-m-d 00:00:00'))
			->where('created_at <',  date('Y-m-d 23:59:59'))
			->order_by('id', 'DESC')
			->limit(1)
			->get('invoice_payu_payment_logs')
			->row();
		if ($row) {
			echo json_encode([
				'status'         => true,
				'payment_status' => 'success',
				'transaction_id' => $row->transaction_id
			]);
		} else {
			echo json_encode([
				'status' => false
			]);
		}
	}

	// -------------------------------- NEW FUNCTIONS ------------------------------------
	public function createdbqrpayupayment_post()
	{
		// // Test -- Bypassed
		// echo json_encode([
		// 	'status'  => true,
		// 	'url'     =>  'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAOEAAADhCAMAAAAJbSJIAAAAe1BMVEX///8DBAUAAABhYWENDhDh4eEZGxygoKAmJifKysqmpqf29vZ4eHiys7NISEnq6urX19cgISNgYGBZWVkTFRfGxsZpaWp/f38JCw5QUFCSkpKenp7e3t7T09OMjI27u7s/Pz8tLi9zc3Px8fE3ODmsrKxERER8fHyFhYZnTmnzAAAKuUlEQVR4nO2d60LqOhCFbSxUUSwXQaAoinLw/Z/w7MwEutIktMUgsPesX72l6QfNbTKT3tyIRCKRSCQSiUQikUgkEolEIpFIJBKJRCKRaKdidNtUozUnmeud8YS2V2M6sdTbD9m4vHaaQyYTOjHnnXWLHIsIhCPVXDNOwjs9/oFou3tPhGu8uAOZ9PgQ78xa5DiKQHirkqZSXUNIO0yY6R11x4SP5b1UahPSMd7ptsjxVgiFcE9YWyAsQtKmfHZDeLMNE0I57LbIMRqhuqup1O4UEFJdejvN/qjHybsveqd4ChGusC7ttsgxHmHdnW6RkJWWP3WCv7uP0FK3RY5nJTxcnIRQCC+O0K0FL5PwoePqAa4yhEt9PLcIh3elmMAQ5nyXEGFdjrEJO8NZams27LiEik5hxTnM7kt9I+Gtvjj5CBHW5Rid0O0Uz3yElZZh3+KzekjIHfvnIGFNjtEJ02rtUf4VSOhUK2HCUAFumKMQCmFswgctM9xIB7Qzxj731RM+bNaPj4/bOV2bTB9JPdLfQrh2O+OZm+M1Ez66Z4RQCM9JiP2QIVoxrA74FROqjyfQov9HG65Fh3Tka0Y765U+s7pKwuIz3+seTBpq3dGHVnfwhw6vkhDbuE4KzcQjDX/ukfAq+zRVwjKJRciHhPD3CNuMDz2EfMLzll7O+LDFGN/YvPOJHtb3iVBRajWiQ9mwPHQ5Y/w2dprlJ233Um2aGfL/tSCrzOKZDvE795ZflJ2m7qqueyLDzja/uD08VNPi//S5mujHhFBJ7AjhkBD+8LmaSAjxqiChqei5et206Hn/9Lma6Nj5w/GqJNzNH055YrHQOy8MwoTnnz88Zg7YneW+eeQWn7a5xTeE558DbqZm8/hWn2ZPSEmQsFmOQiiEWm18okwHOlQObcIhXcWEGyR8bpFjDJ+o9azbVM9fhlDvqP5hwtevZ51kuun1epspEtKJZpqtIxD+UEFCo9uyYkxU4B6XrXpCKFVnesafSQiF8PJlCF9pZ+sSjs5f08xDTdFH7l7FO7zNDsrW2IK3mXDCR76Xg8Fg+WYQISFr6cl4CTnOIxCG+jTqKa9eFezT2AmDfRpzPmSGNKdPY00UQiG8aMKxVcqR8NMi1EoNISkDQk9N04ww99Q0OeQ4jkA46ZVazMonUQn2uakD3Vun1B1+09vZsiRU3W86ND88erIIN9R/v/vuVfV9BzlOIhCicssdD2UZI5aQxLJibFsQsinZcjVi/UlY5hhbbqnYPZU1kB0ECOtGwBVC+GkqhGVCIRRChzDQgSuNEU45dCNKdoRd6KJ5CDkkbOghxIQxtNL224JNEvltIHButNZG3owtvqPvbC9PRIkhHEz1vcb9EGGfjMQjSpjhb2YljKFxo3Zn5LaH2IJ62kNLde3hJhqOR0fMWxy2BrYipJKvVLw/LPjsQvgvEGrtLMIeLFCYkM9bhOyL8QuE4xycBHLHeSAf6ZCR4c4i7BJCRMlwPYB7IaHigJMF3HjCSTLXUyE2YUKOHh/ccG9VxQMkVS8UK/IaIKxGlIDTiEX4SjcBB5PZHSVcvSeOt0lkQvP+7LsmgRb/JkRY8dXXmh2Iki3FCfMnODQ7DSE+aK0jbC1hUg5kvYTVhHkw+FQIhbAk5CKQ0pB6vzRCeeJPP/hhr4YRJR3rEIn2bMKJPtR5hww5FGWfWSRC9U42gw0/1STT22udo5ot6IQJDyFtQ4RWRIkhLPgQ3f6bk6OnZjrSh6Yvvf0s4z4URWsdYwwVbPH7RJiiXQg72z7CNf4VTDiGrsLSTW+OcIu/saxapBiWqDpCsO0FdWBNBezuDULja+WOscyZk/pECeHVEAZHwBahZTfePVcpK6LEEO4KcEm4rCHMVDWXKISZruzWbBX5BMOsqUuxSrTqUjXfQp0HFmHz1KYSfueKlerStxrCCWby0WjM00TY7lRm8+Bls5ooJszg4CBYS1pWDj9gOT7ETEbRCFHheRJLTHh4gqWNvOPDeDMzQvhXEmJl1orQqQsPlEDMxE+oFcOvjeUGhqQcXZf276t6DREqKzqEr4J72YBJedWOsDOBTOb6AjWNRugJDCm4MsU1PYyChAuw8PQ5ZoYiSvKFS8iWoQna2jYpLB/C98r9j3uEPIEhfeW+ee5VFiEeCs7MGEKI7Cr7NKDYMzOeoIJ+sP06HSGcF0IhdAmh8uaZoFWw2+UWlDxIuHNLQDhoB3IktHre8QjfaMpwRNN4b9xCvNM04XgBgSG3PZo/5F+A5g8LngnmacBxEiLke73jv0NL2WW8xicl3BG+FuXEZMaP9RaBkGcG+Z3JseFmfxrPX2HNARf457uEnhbfvCLw1py4xQ/FARufKF9QgTOP7yuaGAfsK8CQ8MS9NiG8fsIRvO+dBArVvhyWNZvpdNiEIJyOry+Hv0VIESUp93A7HxTswVX/R+F4mbFfm6lp+mzFhfCQdNorfdHMn5+yX5xVl0KQiSFcO95txvwRe/RkZC1RghbhFK9SUAkb8bTcGj2Ggu2hz+JhKTkdYZ1R0MgNBW3mE9VGQiiE/y7hFAs8Rj+YKc7XgY6hoPpRzZe08wAJpzXxFp4KBSufX6hpauV5nqC3ck3MjBlbcFz4htsXrr2np2wt6uQO9jxuokY1cU/u+DC+r/4REkKUEF4ooaM0WNPUxAH7CGPXNEfEchduPxkttz1VDUXxxHLv+vquJcqknkUePTXTc/3tbryGXU88/ihEaM1onGlNhVpCSBJaU6HOmmiSC6EQloS1RfBYQssMyefTcDl0FM+a2GqNIdYmK0NRPslgXLy6hJYpmRNSxIix9VqEq3E12ygW4aPXieIfmR1xllhxWi8bvAK17eGJdDShu8CjZ60vu1S59xXCGBJCvMoitLomHBjiIbywcthw7UvWl/Zh6O5Mydq7IIWPXO0Au+VnSxLlhqoYT4WiU7ol8EMsMZI8HmHD9UtZFB5yzxb+B9qedFzCl/KzJYkTqGL7pKgtm7A+9J41BxKRsNkatDUK9mmCfh3VxWvLlic6YbN1hI8mPCyfGVIIz0UIChPiW3pphLwOO1eyD7jjIVzolds/C5fQLoh0BBdz54R5jBr1CEJaUf+drbj9d70zxknT5aa/12pMi+x/uOOi/2jB/QJX4rAW5OdMvs9DqKB5D4bV729ffRnNjT05Wn9r7NHT0WuyB5dGwNt7FMzRd5UQCuGRhOBSUUvo1JuVHN3zCQ6wz0TI7hnTEGFngxElFH1iWfitYRdFp2zneP5pe4rovGO+M5MECCf42ZIuBYu8Bgi1I84+NHN33sR0npMQrwouM2POu5Fdv+hfKoR/GWHDb5QgHClMyOef2xBilz06YcNvlMCDJrD4gyXPN0qaEZqvnJ5mjN/QToMPagJD3LATzzdKGhGqdHJCO03dVR7C4Out3OLUkPAkKw78mLBmGTQhFMLzE1phDJZwYbmBO7YNe33FJmw1f4iEnNBElEyzqgo0bwxMl70aUZKo/8q4E5XALGK8+cOW3yjB1xDP17RhA3vYhVWuu43/dAzCRqpbzawhYWh5Xt8dz/kFDyG8HMI2PlEzQxhSLSFcVQTvErscFoEFPT0amS+GzAPnx6vDWeUcycdefq7jhS/HeKuYikQikUgkEolEIpFIJBKJRCKRSCQSiUQi0fXrf2QL6ARilttoAAAAAElFTkSuQmCC', 
		// 	'transaction_id'=>'PAYU_TXN_ID_1234567890',
		// 	'message' => 'QR image generate successfully',
		// ]);
		// exit;
		session_write_close();

		$rawData = json_decode($this->input->raw_input_stream, true);

		if (empty($rawData)) {
			return $this->response([
				'status'  => false,
				'message' => 'Invalid request payload'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		/* ---------------- VALIDATION ---------------- */

		$required = [
			'uuid',
			'amount',
			'name',
			'referenceId',
			'referenceType'
		];

		foreach ($required as $field) {

			if (!isset($rawData[$field]) || trim($rawData[$field]) === '') {

				return $this->response([
					'status'  => false,
					'message' => "{$field} is required"
				], REST_Controller::HTTP_BAD_REQUEST);
			}
		}

		if (!empty($rawData['phone']) && (!is_numeric($rawData['phone']) || strlen($rawData['phone']) != 10)) {

			return $this->response([
				'status'  => false,
				'message' => 'Phone must be 10 digits'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		/* ---------------- REQUEST DATA ---------------- */

		$uuid           = trim($rawData['uuid']);
		$amount         = trim($rawData['amount']);
		$name           = trim($rawData['name']);
		$phone          = trim($rawData['phone'] ?? '');
		$branch         = trim($rawData['branch'] ?? '');
		$payment_type   = trim($rawData['payment'] ?? '');
		$reference_id   = trim($rawData['referenceId']);
		$reference_type = trim($rawData['referenceType']);

		/* ALWAYS NEW TRANSACTION FOR SPLIT PAYMENTS */

		$transaction = !empty($rawData['transactionId'])
			? trim($rawData['transactionId'])
			: strtoupper(
				substr(
					md5(
						uniqid(
							mt_rand(),
							true
						)
					),
					0,
					12
				)
			);

		/* ---------------- PAYU CONFIG ---------------- */

		$url  = 'https://info.payu.in/merchant/postservice.php';
		$key  = "GkvTXccH";
		$salt = "BsaYwV1QIT";

		/* ---------------- PAYU CONFIG ---------------- */

		// $url  = 'https://info.payu.in/merchant/postservice.php';
		// $payuData = $this->Branch_model->get_branch_payu_data(getBranch());
		// if(!empty($payuData)){
		// 	$key = trim($payuData['payu_key']);
		// 	$salt = trim($payuData['payu_salt']);
		// }else{
		// 	$key  = "GkvTXccH";
		// 	$salt = "BsaYwV1QIT";
		// }

		/* ---------------- BUILD VAR1 ---------------- */

		$var1 = json_encode([

			'transactionId'     => (string)$transaction,
			'transactionAmount' => (string)$amount,
			'expiryTime'        => '86400',
			'qrName'            => 'PayU',

			'firstname'         => (string)$name,
			'phone'             => (string)$phone,

			'udf2'              => (string)$uuid,
			'udf3'              => $name . '_' . $phone . '_' . $uuid,
			'udf4'              => (string)$branch,
			'udf5'              => 'QR_PAYMENT_' . $payment_type,

			'outputType'        => 'base64'
		]);

		/* ---------------- HASH ---------------- */

		$hash_string = $key .
			'|generate_dynamic_bharat_qr|' .
			$var1 .
			'|' .
			$salt;

		$hash = strtolower(
			hash(
				'sha512',
				$hash_string
			)
		);

		$postFields = http_build_query([

			'command' => 'generate_dynamic_bharat_qr',
			'key'     => $key,
			'hash'    => $hash,
			'var1'    => $var1

		]);

		/* ---------------- CURL ---------------- */

		$ch = curl_init($url);

		curl_setopt_array($ch, [

			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $postFields,
			CURLOPT_HTTPHEADER     => [
				'Content-Type: application/x-www-form-urlencoded'
			],
			CURLOPT_TIMEOUT        => 45,
			CURLOPT_SSL_VERIFYPEER => true
		]);

		$response   = curl_exec($ch);
		$curl_error = curl_error($ch);
		$httpCode   = curl_getinfo(
			$ch,
			CURLINFO_HTTP_CODE
		);

		curl_close($ch);

		if ($response === false || !empty($curl_error)) {

			return $this->response([
				'status'  => false,
				'message' => 'PayU request failed',
				'error'   => $curl_error
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		$responseData = json_decode(
			$response,
			true
		);

		if (
			empty($responseData) ||
			empty($responseData['qrString'])
		) {

			return $this->response([
				'status'   => false,
				'message'  => 'PayU QR generation failed',
				'response' => $responseData
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		/* ---------------- INSERT INITIATED LOG ---------------- */

		$dbData = [

			'transaction_id' => $transaction,
			'reference_id'   => $reference_id,
			'reference_type' => $reference_type,
			'uhid'           => $uuid,
			'payment_status' => 'initiated',
			'payu_payload'   => json_encode($responseData),
			'amount'         => $amount,
			'http_code'      => $httpCode,
			'created_at'     => date('Y-m-d H:i:s'),
			'updated_at'     => date('Y-m-d H:i:s')

		];

		if (!empty($rawData['formData'])) {

			$formData_array = [];

			parse_str($rawData['formData'], $formData_array);

			if (!empty($formData_array)) {
				$dbData['wallet_formdata'] = json_encode($formData_array);
			}
		}

		$this->db->insert(
			'invoice_payu_payment_logs',
			$dbData
		);

		/* ---------------- QR IMAGE ---------------- */

		$base64_code = $responseData['qrString'];

		$base64_code = preg_replace(
			'#^data:image/\w+;base64,#i',
			'',
			$base64_code
		);

		$imageData = base64_decode(
			$base64_code
		);

		if ($imageData === false) {

			return $this->response([
				'status'  => false,
				'message' => 'QR decode failed'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		$sourceImage = imagecreatefromstring(
			$imageData
		);

		if ($sourceImage === false) {

			return $this->response([
				'status'  => false,
				'message' => 'PayU QR generation failed'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		$fileName = 'PAYMENT' .
			rand(1000, 99999) .
			time();

		$uploadPath   = FCPATH . 'uploads/dbqr/';
		$relativePath = 'uploads/dbqr/' .
			$fileName .
			'.png';

		$uploadFile = $uploadPath .
			$fileName .
			'.png';

		$width  = imagesx($sourceImage);
		$height = imagesy($sourceImage);

		$targetWidth  = 400;
		$targetHeight = 400;

		$resizedImage = imagecreatetruecolor(
			$targetWidth,
			$targetHeight
		);

		imagecopyresampled(

			$resizedImage,
			$sourceImage,

			0,
			0,
			0,
			0,

			$targetWidth,
			$targetHeight,

			$width,
			$height
		);

		$saved = imagepng(
			$resizedImage,
			$uploadFile
		);

		imagedestroy($sourceImage);
		imagedestroy($resizedImage);

		if (!$saved) {

			return $this->response([
				'status'  => false,
				'message' => 'Failed to save QR image'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		/* ---------------- SALESFORCE SAVE ---------------- */

		try {

			$params = [

				'uhid'  => $uuid,
				'phone' => $phone,
				'image' => $fileName . '.png'
			];

			$this->Salesforce_to_hiims
				->save_qr($params);
		} catch (Exception $e) {
		}

		/* ---------------- RESPONSE ---------------- */

		return $this->response([

			'status'         => true,
			'url'            => base_url($relativePath),
			'transaction_id' => $transaction,
			'message'        => 'QR image generated successfully'

		], REST_Controller::HTTP_OK);
	}

	public function send_payu_whatsapp_link_post()
	{
		try {

			session_write_close();

			$rawData = json_decode(file_get_contents('php://input'), true);

			if (empty($rawData)) {
				return $this->response([
					'status'  => false,
					'message' => 'Invalid request payload'
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			/*
			|--------------------------------------------------------------------------
			| Validation
			|--------------------------------------------------------------------------
			*/

			$phone         = trim($rawData['phone'] ?? '');
			$uuid          = trim($rawData['uuid'] ?? '');
			$amount        = (float)($rawData['amount'] ?? 0);
			$name          = trim($rawData['name'] ?? '');
			$branch        = trim($rawData['branch'] ?? '');
			$payment       = trim($rawData['payment'] ?? '');
			$walletName    = trim($rawData['walletName'] ?? '');
			$referenceId   = trim($rawData['referenceId'] ?? '');
			$referenceType = trim($rawData['referenceType'] ?? '');

			if (
				empty($phone) ||
				empty($uuid) ||
				empty($amount) ||
				empty($name) ||
				empty($referenceId) ||
				empty($referenceType)
			) {
				return $this->response([
					'status'  => false,
					'message' => 'Required fields missing'
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			if (!preg_match('/^[0-9]{10}$/', $phone)) {
				return $this->response([
					'status'  => false,
					'message' => 'Invalid phone number'
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			if ($amount <= 0) {
				return $this->response([
					'status'  => false,
					'message' => 'Invalid amount'
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			/*
			|--------------------------------------------------------------------------
			| Libraries
			|--------------------------------------------------------------------------
			*/

			$this->load->library('Shorturl');
			$this->load->library('Whatsappmessages');
			$this->load->model('Payu_whatsapp_qr_payment_model', 'payuQr');

			/*
			|--------------------------------------------------------------------------
			| Generate PayU QR (KEEPING YOUR OLD METHOD)
			|--------------------------------------------------------------------------
			*/

			$responseDeepLink = $this->create_payu_deep_link(
				$uuid,
				$amount,
				$name,
				$phone,
				$branch,
				$payment
			);

			if (
				empty($responseDeepLink) ||
				!isset($responseDeepLink->status) ||
				$responseDeepLink->status !== 'SUCCESS'
			) {

				return $this->response([
					'status'  => false,
					'message' => $responseDeepLink->message ?? 'QR generation failed'
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			$qrImageUrl   = $responseDeepLink->qrImageUrl;
			$transactionId = $responseDeepLink->transactionId;

			/* ---------------- INSERT INITIATED LOG ---------------- */

			$dbData = [

				'transaction_id' => $transactionId,
				'reference_id'   => $referenceId,
				'reference_type' => $referenceType,
				'uhid'           => $uuid,
				'payment_status' => 'initiated',
				'payu_payload'   => json_encode([
					'type'     => 'WHATSAPP_QR_CREATED',
					'response' => $responseDeepLink,
					'whatsapp' => $whatsappResult ?? null
				]),
				'amount'         => $amount,
				'created_at'     => date('Y-m-d H:i:s'),
				'updated_at'     => date('Y-m-d H:i:s')

			];

			if (!empty($rawData['formData'])) {

				$formData_array = [];

				parse_str($rawData['formData'], $formData_array);

				if (!empty($formData_array)) {
					$dbData['wallet_formdata'] = json_encode($formData_array);
				}
			}

			$this->db->insert(
				'invoice_payu_payment_logs',
				$dbData
			);

			/*
			|--------------------------------------------------------------------------
			| Short URL
			|--------------------------------------------------------------------------
			*/

			$sender    = 'SHUDHI';
			$shortLink = $this->shorturl->generateShortUrl(
				$qrImageUrl,
				$sender
			);

			/*
			|--------------------------------------------------------------------------
			| WhatsApp Payload
			|--------------------------------------------------------------------------
			*/

			$formattedPhone = strlen($phone) == 10
				? '91' . $phone
				: $phone;

			$paymentCampaignMap = [
				'consultancy_fee'    => 'consul5',
				'medicine_order_fee' => 'mediii',
				'service_order_fee'  => 'serviii5',
				'wallet_fee'         => 'common12nav'
			];

			$campaignName = $paymentCampaignMap[$payment] ?? null;

			$sendAmount = (string)$amount;

			if ($payment === 'wallet_fee') {

				$templateParams = [
					$name,
					$sendAmount,
					$walletName,
					$shortLink
				];
			} else {

				$templateParams = [
					$name,
					$sendAmount,
					$shortLink
				];
			}

			$whtParams = [
				'campaignName' => $campaignName,
				'destination'  => ltrim($formattedPhone, '+'),
				'userName'     => 'Jeena Sikho Lifecare Ltd',
				'templateParams' => $templateParams,
				'source'       => 'payu',

				'media' => [
					'url'      => $qrImageUrl,
					'filename' => 'payment_qr'
				],

				'buttons'      => [],
				'carouselCards' => [],
				'location'     => [],
				'attributes'   => [],

				'paramsFallbackValue' => [
					'FirstName' => $name ?: 'User'
				]
			];

			/*
			|--------------------------------------------------------------------------
			| Send WhatsApp
			|--------------------------------------------------------------------------
			*/

			$whatsappResult =
				$this->whatsappmessages
				->SendWhatsAppMessageWithImagePayu($whtParams);

			/*
			|--------------------------------------------------------------------------
			| Expire old QR + save log
			|--------------------------------------------------------------------------
			*/

			$previousQRs =
				$this->payuQr->get_active_qr_codes(
					$uuid,
					$payment,
					$referenceId
				);

			if (!empty($previousQRs)) {

				foreach ($previousQRs as $qr) {

					if (
						!empty($qr['transaction_id']) &&
						$qr['transaction_id'] != $transactionId
					) {
						$this->expire_payu_qr(
							$qr['transaction_id']
						);
					}
				}
			}

			$this->payuQr->deactivate_previous_qr_codes(
				$uuid,
				$payment,
				$referenceId
			);

			$this->payuQr->save_qr_whatsapp_log([
				'uhid'           => $uuid,
				'phone'          => $phone,
				'transaction_id' => $transactionId,
				'qr_image'       => $qrImageUrl,
				'amount'         => $amount,
				'payment_type'   => $payment,
				'branch'         => $branch,
				'reference_id'   => $referenceId,
				'reference_type' => $referenceType,
				'status'         => 'SENT'
			]);

			/*
			|--------------------------------------------------------------------------
			| Success Response
			|--------------------------------------------------------------------------
			*/

			return $this->response([
				'status'         => true,
				'message'        => 'Payment QR sent successfully',
				'transaction_id' => $transactionId,
				'qr_image_url'   => $qrImageUrl,
				'payment_link'   => $shortLink,
				'whatsapp_sent'  => true
			], REST_Controller::HTTP_OK);
		} catch (Exception $e) {

			log_message(
				'error',
				'send_payu_whatsapp_link_post :: ' .
					$e->getMessage()
			);

			return $this->response([
				'status'  => false,
				'message' => 'Internal server error'
			], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public function payu_qr_payment_status_post()
	{
		// // Test -- Bypassed
		// echo json_encode([
		// 	'status' => true,
		// 	'payment_status' => 'SUCCESS',
		// 	'transaction_id' => 'PAYU_TXN_ID_1234567890',
		// 	'bank_ref_num' => 'PAYU_TXN_BANK_REF_1234567890',
		// 	'message' => 'Payment verified successfully (bypassed for testing)'
		// ]);exit;
		session_write_close();

		$rawData = json_decode(
			$this->input->raw_input_stream,
			true
		);

		if (empty($rawData)) {

			return $this->response([
				'status'  => false,
				'message' => 'Invalid request payload'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		if (empty($rawData['transactionId'])) {

			return $this->response([
				'status'  => false,
				'message' => 'Transaction ID is required'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		$txnid          = trim($rawData['transactionId']);
		$reference_id   = trim($rawData['referenceId'] ?? '');
		$reference_type = trim($rawData['referenceType'] ?? '');
		$uhid           = trim($rawData['uuid'] ?? '');

		$bank_ref_num = '';
		$transactionDetails = null;

		/* ---------- PAYU CONFIG ---------- */

		$key  = "GkvTXccH";
		$salt = "BsaYwV1QIT";

		$command = "verify_payment";
		$var1    = $txnid;

		$hash_string =
			$key .
			'|' .
			$command .
			'|' .
			$var1 .
			'|' .
			$salt;

		$hash = strtolower(
			hash(
				'sha512',
				$hash_string
			)
		);

		$postData = http_build_query([

			'key'     => $key,
			'command' => $command,
			'hash'    => $hash,
			'var1'    => $var1

		]);

		/* ---------- CURL ---------- */

		$ch = curl_init(
			'https://info.payu.in/merchant/postservice.php?form=2'
		);

		curl_setopt_array($ch, [

			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $postData,

			CURLOPT_HTTPHEADER => [
				'Content-Type: application/x-www-form-urlencoded'
			],

			CURLOPT_TIMEOUT        => 45,
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_FOLLOWLOCATION => false

		]);

		$response   = curl_exec($ch);

		$httpCode   = curl_getinfo(
			$ch,
			CURLINFO_HTTP_CODE
		);

		$curlError = curl_error($ch);

		curl_close($ch);

		/* ---------- CURL FAILURE ---------- */

		if (
			$response === false ||
			!empty($curlError)
		) {

			return $this->response([

				'status'         => false,
				'payment_status' => 'PENDING',
				'transaction_id' => $txnid,
				'bank_ref_num'   => '',
				'message'        => 'Unable to verify payment'

			], REST_Controller::HTTP_OK);
		}

		/* ---------- JSON DECODE ---------- */

		$payuResponse = json_decode(
			$response,
			true
		);

		if (
			json_last_error() !== JSON_ERROR_NONE
		) {

			return $this->response([

				'status'         => false,
				'payment_status' => 'PENDING',
				'transaction_id' => $txnid,
				'bank_ref_num'   => '',
				'message'        => 'Invalid PayU response'

			], REST_Controller::HTTP_OK);
		}

		/* ---------- FIND EXISTING RECORD ---------- */

		$existing = $this->db
			->where(
				'transaction_id',
				$txnid
			)
			->limit(1)
			->get(
				'invoice_payu_payment_logs'
			)
			->row();

		/* ---------- DEFAULT ---------- */

		$dbStatus        = 'pending';
		$frontendStatus  = 'PENDING';

		/* ---------- PAYU SUCCESS RESPONSE ---------- */

		if (
			!empty($payuResponse['status']) &&
			$payuResponse['status'] == 1
		) {

			if (
				!empty($payuResponse['transaction_details'])
			) {

				$txnDetails =
					$payuResponse['transaction_details'];

				if (
					isset(
						$txnDetails['txnid']
					)
				) {

					$transactionDetails =
						$txnDetails;
				} elseif (
					isset(
						$txnDetails[$txnid]
					)
				) {

					$transactionDetails =
						$txnDetails[$txnid];
				}

				if (
					!empty($transactionDetails)
				) {

					$status = strtolower(
						$transactionDetails['status'] ?? 'pending'
					);

					$bank_ref_num =
						$transactionDetails['bank_ref_num'] ?? '';

					/* ---------- MAP STATUS ---------- */

					switch ($status) {

						case 'success':

							$dbStatus       = 'success';
							$frontendStatus = 'SUCCESS';

							break;

						case 'failure':
						case 'failed':

							$dbStatus       = 'failed';
							$frontendStatus = 'FAILED';

							break;

						case 'pending':

							$dbStatus       = 'pending';
							$frontendStatus = 'PENDING';

							break;

						default:

							$dbStatus       = 'pending';
							$frontendStatus = strtoupper(
								$status
							);
					}
				}
			}
		} elseif (
			isset($payuResponse['status']) &&
			$payuResponse['status'] == 0
		) {

			$dbStatus       = 'not_found';
			$frontendStatus = 'NOT_FOUND';
		}

		/* ---------- DB UPDATE OPTIMIZED ---------- */

		if ($existing) {

			/*
				avoid repeated success updates
			*/

			if (
				$existing->payment_status
				!==
				$dbStatus
			) {

				$updateData = [

					'payment_status' =>
					$dbStatus,

					'payu_payload' =>
					$response,

					'http_code' =>
					$httpCode,

					'updated_at' =>
					date(
						'Y-m-d H:i:s'
					)
				];

				$this->db
					->where(
						'id',
						$existing->id
					)
					->update(
						'invoice_payu_payment_logs',
						$updateData
					);
			}
		} else {

			/*
				record missing
				insert fresh
			*/

			$this->db->insert(
				'invoice_payu_payment_logs',
				[

					'transaction_id' =>
					$txnid,

					'reference_id' =>
					$reference_id,

					'reference_type' =>
					$reference_type,

					'uhid' =>
					$uhid,

					'payment_status' =>
					$dbStatus,

					'payu_payload' =>
					$response,

					'http_code' =>
					$httpCode,

					'created_at' =>
					date(
						'Y-m-d H:i:s'
					),

					'updated_at' =>
					date(
						'Y-m-d H:i:s'
					)
				]
			);
		}

		/* ---------- RESPONSE ---------- */

		return $this->response([

			'status'              => true,

			'payment_status'      =>
			$frontendStatus,

			'transaction_id'      =>
			$txnid,

			'bank_ref_num'        =>
			$bank_ref_num,

			'transaction_details' =>
			$transactionDetails,

			'payu_response'       =>
			$payuResponse

		], REST_Controller::HTTP_OK);
	}

	//warehouse product on update is_active and is_mapped to Hiims to SalesForce
	public function updateProductStatus_post()
	{
		$headerData = $this->input->request_headers();
		// Check Authorization Header
		if (!isset($headerData['Authorization'])) {
			$this->response([
				'status'  => false,
				'message' => 'Authorization header missing'
			], REST_Controller::HTTP_UNAUTHORIZED);
			return;
		}
		// Get Bearer Token
		$apiToken = str_replace('Bearer ', '', $headerData['Authorization']);
		// Static Token
		$token = 'J0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9zRhNGJmOTBlOGB4';
		// Validate Token
		if ($apiToken != $token) {
			$this->response([
				'status'  => false,
				'message' => 'Invalid Token Key'
			], REST_Controller::HTTP_UNAUTHORIZED);
			return;
		}

		// Get Raw JSON Data
		$rawData = $this->input->raw_input_stream;
		// Decode JSON
		$data = json_decode($rawData, true);
		// Check JSON Error
		if (json_last_error() !== JSON_ERROR_NONE) {
			$this->response([
				'status'  => false,
				'message' => 'Invalid JSON: ' . json_last_error_msg()
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		// Validate Required Fields
		if (empty($data['product_id'])) {
			$this->response([
				'status'  => false,
				'message' => 'product_id is required'
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		if (empty($data['status'])) {
			$this->response([
				'status'  => false,
				'message' => 'status is required'
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		// Assign Variables
		$product_id = (int)$data['product_id'];
		$sku    = trim($data['sku']);
		$status = trim($data['status']);
		$isMapped = trim($data['is_mapped']);
		$medicineDetails = $this->Warehouse_model->get_crm_master_product($product_id);
		$crMedicineDetail = $medicineDetails[0];
		if ($crMedicineDetail['sku']) {
			$updparams = ['is_active' => $status];
			$result = $this->Warehouse_model->update_crm_product($crMedicineDetail['sku'], $updparams);
			if ($result) {
				$updResult = $this->Warehouse_model->update_branch_product($product_id, $updparams);
				$method = "POST";
				$tokenResult = $this->Salesforce_to_hiims->get_latest_token();
				$apiUrl = $tokenResult['instance_url'] . "/services/apexrest/createproduct";
				$token = $tokenResult['access_token'];
				$params = [
					"productid" =>  $product_id,
					"productName" => $crMedicineDetail['name'],
					"unitPrice"  => $crMedicineDetail['cost'],
					"isActive" => $status === "Y" ? true : false,
					"isProductMapped" => $isMapped === "Y" ? true : false
				];
				$response = SaleForceApiRequest([$params], $token, $apiUrl, $method);
				// Success Response
				$this->response([
					'status'     => true,
					'message'    => 'Status updated successfully',
					'product_id' => $product_id,
					'status_val' => $status
				], REST_Controller::HTTP_OK);
			}
		} else {
			$this->response([
				'status'     => true,
				'message'    => 'No product found',
				'product_id' => $product_id,
				'status_val' => $status
			], REST_Controller::HTTP_OK);
		}
	}

	public function diseaseMaster_get()  // disease master report for warehouse & salesforce
	{
		try {
			$headers = $this->input->request_headers();

			$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

			$token = $headers['Authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
			if (empty($token)) {
				$logData = [
					'end_point'  => 'diseaseMaster',
					'response'   => 'No token provided',
					'ip_address' => $ip_address,
					'source'     => 'S2H || W2H',
					'status'     => 'failed',
					'error_code' => REST_Controller::HTTP_BAD_REQUEST
				];
				checkSfApiLogs($logData);

				return $this->response([
					'status'  => false,
					'message' => 'No token provided',
				], REST_Controller::HTTP_BAD_REQUEST);
			}

			$decodedToken = $this->authorization_token->validateJWTToken($token);

			if (!$decodedToken['status']) {
				$logData = [
					'end_point'  => 'diseaseMaster',
					'response'   => 'Unauthorized Token',
					'ip_address' => $ip_address,
					'source'     => 'S2H',
					'status'    => 'failed',
					'error_code' => REST_Controller::HTTP_UNAUTHORIZED
				];
				checkSfApiLogs($logData);

				return $this->response([
					'status'  => false,
					'message' => 'Unauthorized Token',
				], REST_Controller::HTTP_UNAUTHORIZED);
			}

			$this->load->model('My_Model');

			$appData = $this->My_Model->findWhere('diagnosis', ['status' => 'active'], true, ['id', 'name', 'code']);
			if ($appData) {
				return $this->response([
					'status'       => true,
					'message'      => 'Diseases List',
					'data'         => $appData
				], REST_Controller::HTTP_OK);
			} else {
				return $this->response([
					'status'       => false,
					'message'      => 'No record Found',
				], REST_Controller::HTTP_OK);
			}
		} catch (Exception $e) {
			return  $this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	// function test_get() {
	// 	$payload = [
	// 		'order_number' => 80406257,
	// 		'sales_id' => 4212124,
	// 		'status' => 'delivered',
	// 		'remark' => '<br/><b>logistics-backend</b>: STOCK ISSUE<br/><b>logistics-backend</b>: STOCK ISSUE<br/><b>logistics-backend</b>: : STOCK ISSUE'
	// 	];
	// 	$this->passToSalesforce2($payload);
	// }
	function passToSalesforce2($payload)
	{
		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();

		$orderId = $payload['sales_id'] ?? '';
		$sf_id = $this->Order_model->get_sf_order($orderId);

		$token = $this->Salesforce_to_hiims->get_latest_token();


		$accessToken = $token['access_token'];
		$accessUrl = $token['instance_url'];


		$sf_order_id = $sf_id['sf_order_id'];
		$status = $payload['status'];
		$warehouseID = $payload['order_id'];

		$payload = [
			"HimsOrderID__c" => $orderId,
			"Courier_Status__c" => $status,
			"kansoft_Id__c" => $warehouseID,
			"status" => $status
		];

		if (!empty($sf_order_id)) {

			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => $accessUrl . '/services/data/v63.0/sobjects/Order/' . $sf_order_id,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0, //
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'PATCH',
				CURLOPT_POSTFIELDS => json_encode($payload),
				CURLOPT_HTTPHEADER => array(
					'Authorization: Bearer ' . $accessToken,
					'Content-Type: application/json',
					'Cookie: BrowserId=gyBb3xQ6EfCxGzUkOequSQ; CookieConsentPolicy=0:1; LSKey-c$CookieConsentPolicy=0:1'
				),
			));

			$response = curl_exec($curl);
			$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
			curl_close($curl);
			if ($httpCode == '204') {


				$dataarr = [
					'order_id' 	            => $orderId,
					'uhid'                  => $sf_id['patient_uhid'] ? $sf_id['patient_uhid'] : "",
					'saleforce_order_id' 	=> $sf_order_id,
					'contact_number'        => $sf_id['contact_no'],
					'payload_data'          => json_encode($payload, true),
					'message'	            => 'update successfullt',
					'order_type'            =>  $sf_id['order_type'],
					'source'               => "H2S",
					'status'     	        => 'success',
				];

				$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);

				$logData = [
					'end_point'  => 'order_status_update',
					'post_id'  =>	$lid,
					'pay_load'  => json_encode($payload, true),
					'response'   => 'failed to update',
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'success',
					'error_code' => '200'
				];

				checkSfApiLogs($logData);
			} else {
				$dataarr = [
					'order_id' 	            => $orderId,
					'uhid'                  => $sf_id['patient_uhid'] ? $sf_id['patient_uhid'] : "",
					'saleforce_order_id' 	=> $sf_order_id,
					'contact_number'        => $sf_id['contact_no'],
					'payload_data'          => json_encode($payload, true),
					'message'	            => "failed to update",
					'order_type'            => $sf_id['order_type'],
					'source'               => "H2S",
					'status'     	        => 'success',
				];

				$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);

				$logData = [
					'end_point'  => 'order_status_update',
					'post_id'  => $lid,
					'pay_load'  => json_encode($payload, true),
					'response'   => 'failed to update',
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'success',
					'error_code' => '400'
				];

				checkSfApiLogs($logData);
			}
		}
	}

	public function get_hiims_order_post()
	{
		$headers 					= $this->input->request_headers();
		$headers['Authorization'] 	= 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';

		$ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		// Check for Authorization Token
		if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
			$this->response([
				'status'  => false,
				'message' => 'Unauthorized: No token provided'
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		// Validate JWT Token
		$decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
		if (!$decodedToken['status']) {
			$this->response([
				'status'  => false,
				'message' => 'Invalid Token'
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}
		// Decode JSON Input
		$rawData 		 = json_decode(file_get_contents('php://input'), true);
			// Run Validation
		$this->load->library('ApiValidation');
		$this->apivalidation = new ApiValidation($this->db);
		$this->apivalidation->validate($validationRules);
		if (isset($rawData) && count($rawData) > 0) {
            	if (empty($rawData['order_id'])) {
                        $this->response([
                            'status'  => false,
                            'message' => 'Order ID is required'
                        ], REST_Controller::HTTP_BAD_REQUEST);
                        return;
                    }
					//customLogFile($rawData, 'logs/zzz-');
                	$orderNumber = trim($rawData['order_id']);
					if ($orderNumber) {
					    $order = $this->db->select('id as hiims_order_id, response_id as warehouse_order_id')->where('sf_order_id', $orderNumber)->get('orders')->row();
    					if(!empty($order)){
							$this->response([
								'status'  => true,
								'data'    => $order
							], REST_Controller::HTTP_OK);
						}else{
							$this->response([
								'status'  => false
							], REST_Controller::HTTP_OK);	
						}
					}   
			
		}
	}
}
