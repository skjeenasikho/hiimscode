<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class HelpdeskApi extends REST_Controller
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
        $this->load->helper(['comman_helper', 'url']);
        $this->load->model('Branch_model');
        $this->load->model('Beds_model');
        $this->load->model('Building_model');
        $this->load->model('Room_model');
        $this->load->model('Patient_model');
        $this->load->model('Api_model');
		$this->load->library('Shorturl');
    }

    /**
     *   Get All Brnaches
    */
    public function getAllBranches_get(){

        try {
            $headers = $this->input->request_headers();
                
            $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
            $headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYzMzMzMTd9.fLiBmkVWzr5YXcTucpqZkshCvrZQ7Rt9usfBAEzqiR4';
            if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
                throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
            }
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
                
            if ($decodedToken['status']) {

                $all_branches = $this->Api_model->get_all_branchs();
                if ($all_branches) {
                    $this->response([
                        'status'  => true,
                        'message' => 'Branch List',
                        'data'    => $all_branches
                    ], REST_Controller::HTTP_OK);
                } else {
                    throw new Exception('No branches were found', REST_Controller::HTTP_BAD_REQUEST);
                }

            }else{
                $this->response([
                    'status' => false,
                    'message' => 'Invalid Token',
                ], REST_Controller::HTTP_BAD_REQUEST);
                exit();
            }

        } catch (Exception $e) {
		 
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}

    }

    /**
     *  Get All Beds
    */
    public function getAllBeds_get(){
        try {
            $headers = $this->input->request_headers();
                
            $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
            $headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
            if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
                throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
            }
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            
            if ($decodedToken['status']) {

                $all_beds = $this->Api_model->get_all_beds();
                
                if ($all_beds) {
                    $this->response([
                        'status'  => true,
                        'message' => 'Bed List',
                        'data'    => $all_beds
                    ], REST_Controller::HTTP_OK);
                } else {
                    throw new Exception('No beds were found', REST_Controller::HTTP_BAD_REQUEST);
                }

            }else{
                $this->response([
                    'status' => false,
                    'message' => 'Invalid Token',
                ], REST_Controller::HTTP_BAD_REQUEST);
                exit();
            }

        } catch (Exception $e) {

			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}

    }


    /**
     *  Get All Buildings
    */
    public function getAllBuildings_get(){

        try {
            $headers = $this->input->request_headers();
                
            $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
            $headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
            if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
                throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
            }
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            
            if ($decodedToken['status']) {

                $all_buildings = $this->Api_model->get_all_buildings();
                
                if ($all_buildings) {
                    $this->response([
                        'status'  => true,
                        'message' => 'Building List',
                        'data'    => $all_buildings
                    ], REST_Controller::HTTP_OK);
                } else {
                    throw new Exception('No building were found', REST_Controller::HTTP_BAD_REQUEST);
                }

            }else{
                $this->response([
                    'status' => false,
                    'message' => 'Invalid Token',
                ], REST_Controller::HTTP_BAD_REQUEST);
                exit();
            }

        } catch (Exception $e) {
		 
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}

    }


    /**
     *  Get All Rooms
    */
    public function getAllRooms_get(){

        try {
            $headers = $this->input->request_headers();
                
            $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
            $headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
            if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
                throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
            }
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            
            if ($decodedToken['status']) {

                $all_rooms = $this->Api_model->get_rooms_detail();
                
                if ($all_rooms) {
                    $this->response([
                        'status'  => true,
                        'message' => 'Room List',
                        'data'    => $all_rooms
                    ], REST_Controller::HTTP_OK);
                } else {
                    throw new Exception('No rooms were found', REST_Controller::HTTP_BAD_REQUEST);
                }

            }else{
                $this->response([
                    'status' => false,
                    'message' => 'Invalid Token',
                ], REST_Controller::HTTP_BAD_REQUEST);
                exit();
            }

        } catch (Exception $e) {
		 
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}

    }


    /**
     *  Get All Patients
    */
    public function getAllPatients_get(){

        try {
            $headers = $this->input->request_headers();
                
            $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
            $headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
            if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
                throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
            }
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            
            if ($decodedToken['status']) {

                $all_patients = $this->Api_model->getAllHiimsPatients();
                
                if ($all_patients) {
                    $this->response([
                        'status'  => true,
                        'message' => 'Patients List',
                        'data'    => $all_patients
                    ], REST_Controller::HTTP_OK);
                } else {
                    throw new Exception('No patients were found', REST_Controller::HTTP_BAD_REQUEST);
                }

            }else{
                $this->response([
                    'status' => false,
                    'message' => 'Invalid Token',
                ], REST_Controller::HTTP_BAD_REQUEST);
                exit();
            }

        } catch (Exception $e) {
		 
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}

    }


    /**
     *  Get All Patient Rooms
    */
    public function getAllPatientRooms_get(){

        try {
            $headers = $this->input->request_headers();
                
            $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
            $headers['Authorization'] = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJjbGllbnRfaWQiOiIyYWM4NDA1YzRhNGJmOTBlOGYxZDExNWVhNGJjMGIzYiIsImNsaWVudF9zZWNyZXQiOiIzZDJkMDg1YmY3ZDBkYmRjNmQzNGQ0MzRiMzlmODBmODUwMDNkNDc5YTM3MzYxNWU1MGNmZmZhNDg2MmNlYTVhIiwiQVBJX1RJTUUiOjE3NDYyNzgwMjZ9.HRiXE2P0CY2vX2kMgYYHZiQndAHRqCcFl2cLA19SaB4';
            if (!isset($headers['Authorization']) || empty($headers['Authorization'])) {
                throw new Exception('Unauthorized: No token provided', REST_Controller::HTTP_BAD_REQUEST);
            }
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            
            if ($decodedToken['status']) {

                $all_patient_rooms = $this->Api_model->getAllHiimsPatientRooms();
                
                if ($all_patient_rooms) {
                    $this->response([
                        'status'  => true,
                        'message' => 'Patient Rooms List',
                        'data'    => $all_patient_rooms
                    ], REST_Controller::HTTP_OK);
                } else {
                    throw new Exception('No patient rooms were found', REST_Controller::HTTP_BAD_REQUEST);
                }

            }else{
                $this->response([
                    'status' => false,
                    'message' => 'Invalid Token',
                ], REST_Controller::HTTP_BAD_REQUEST);
                exit();
            }

        } catch (Exception $e) {
		 
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}

    }


}