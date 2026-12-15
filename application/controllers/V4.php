<?php
defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//this API devfeloped for tableau data analysis dashboard
class V4 extends REST_Controller
{
    public function __construct($config = "rest")
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding,Authorization");

        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->helper(['comman_helper', 'url']);
        $this->load->model('ApiV4_model');
        $this->load->model('Wallet_model');
    }


    public function retailSales_get()
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);
            //pre($responseData); die;
            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }
            if (isset($responseData) && !empty($responseData)) {
                if (empty($responseData['order_date'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Order Date are required',
                    ], REST_Controller::HTTP_OK);
                }

                $appData = $this->ApiV4_model->getRetailSalesOrder($responseData);
                if ($appData) {
                    return $this->response([
                        'status'       => true,
                        'message'      => 'Retail Sales Order List',
                        'data' => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function retailSales1_get()
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);
            //pre($responseData); die;
            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }
            if (isset($responseData) && !empty($responseData)) {
                if (empty($responseData['order_date'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Order Date are required',
                    ], REST_Controller::HTTP_OK);
                }

                $appData = $this->ApiV4_model->getRetailSalesOrder1($responseData);
                if ($appData) {
                    return $this->response([
                        'status'       => true,
                        'message'      => 'Retail Sales Order List',
                        'data' => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function patientVisitDetail_get()
    {
        $headers = $this->input->request_headers();
        $responseData = json_decode(file_get_contents('php://input'), true);
        $token = '';
        if (isset($headers['Authorization'])) {
            $authParts = explode(' ', $headers['Authorization']);
            if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                $token = trim($authParts[1]);
            }
        }

        if ($token !== V4APITOKEN) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Unauthorized Token']));
            return;
        }
        if (empty($responseData['visit_date'])) {
            $this->response([
                'status' => false,
                'message' => 'visit_date parameter is required',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $responseData['visit_date'])) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date format. Please use Y-m-d format',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        $date_obj = date_create($responseData['visit_date']);
        if (!$date_obj) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date. Please provide a valid date'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        $params = [
            'start_date' => $responseData['visit_date'],
            'end_date' => $responseData['visit_date']
        ];
        $result = $this->ApiV4_model->get_clinic_visit_patient_data($params);
        if (is_string($result) && strpos($result, 'Database error') !== false) {
            $this->response([
                'status' => false,
                'message' => strip_tags($result)
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }
        if (!empty($result)) {
            $this->response([
                'status' => true,
                'message' => 'Patient visit data listing',
                'report_date' => $visit_date,
                'total_records' => count($result),
                'data' => $result
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => true,
                'message' => 'No data found',
                'report_date' => $visit_date,
                'total_records' => 0,
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
    }

    public function patientVisitDetail1_get()
    {
        $headers = $this->input->request_headers();
        $responseData = json_decode(file_get_contents('php://input'), true);
        $token = '';

        if (isset($headers['Authorization'])) {
            $authParts = explode(' ', $headers['Authorization']);
            if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                $token = trim($authParts[1]);
            }
        }

        if ($token !== V4APITOKEN) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Unauthorized Token']));
            return;
        }

        if (empty($responseData['visit_date'])) {
            $this->response([
                'status' => false,
                'message' => 'visit_date parameter is required',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $responseData['visit_date'])) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date format. Please use Y-m-d format',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $date_obj = date_create($responseData['visit_date']);
        if (!$date_obj) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date. Please provide a valid date'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $params = [
            'start_date' => $responseData['visit_date'],
            'end_date' => $responseData['visit_date']
        ];

        $result = $this->ApiV4_model->get_clinic_visit_patient_data1($params);

        if (is_string($result) && strpos($result, 'Database error') !== false) {
            $this->response([
                'status' => false,
                'message' => strip_tags($result)
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }

        if (!empty($result)) {
            $this->response([
                'status' => true,
                'message' => 'Patient visit data listing',
                'report_date' => $responseData['visit_date'],
                'total_records' => count($result),
                'data' => $result
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => true,
                'message' => 'No data found',
                'report_date' => $responseData['visit_date'],
                'total_records' => 0,
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
    }

    public function patientDischargeDetail_get()
    {
        $headers = $this->input->request_headers();
        $responseData = json_decode(file_get_contents('php://input'), true);
        $token = '';
        if (isset($headers['Authorization'])) {
            $authParts = explode(' ', $headers['Authorization']);
            if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                $token = trim($authParts[1]);
            }
        }

        if ($token !== V4APITOKEN) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Unauthorized Token']));
            return;
        }
        if (empty($responseData['discharge_date'])) {
            $this->response([
                'status' => false,
                'message' => 'discharge_date parameter is required',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $responseData['discharge_date'])) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date format. Please use Y-m-d format',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        $date_obj = date_create($responseData['discharge_date']);
        if (!$date_obj) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date. Please provide a valid date'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        $params = [
            'start_date' => $responseData['discharge_date'],
            'end_date' => $responseData['discharge_date']
        ];
        $result = $this->ApiV4_model->get_patient_discharge_report_data($params);
        if (is_string($result) && strpos($result, 'Database error') !== false) {
            $this->response([
                'status' => false,
                'message' => strip_tags($result)
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }
        if (!empty($result)) {
            $this->response([
                'status' => true,
                'message' => 'Discharged pateint Data retrieved successfully',
                'report_date' => $discharge_date,
                'total_records' => count($result),
                'data' => $result
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => true,
                'message' => 'No data found',
                'report_date' => $discharge_date,
                'total_records' => 0,
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
    }

    public function jsHealthCardDetail_get()
    {
        $headers = $this->input->request_headers();
        $responseData = json_decode(file_get_contents('php://input'), true);
        $token = '';
        if (isset($headers['Authorization'])) {
            $authParts = explode(' ', $headers['Authorization']);
            if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                $token = trim($authParts[1]);
            }
        }

        if ($token !== V4APITOKEN) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Unauthorized Token']));
            return;
        }
        if (empty($responseData['issue_date'])) {
            $this->response([
                'status' => false,
                'message' => 'issue_date parameter is required',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $responseData['issue_date'])) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date format. Please use Y-m-d format',
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }
        $date_obj = date_create($responseData['issue_date']);
        if (!$date_obj) {
            $this->response([
                'status' => false,
                'message' => 'Invalid date. Please provide a valid date'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $params = [
            'start_date' => $responseData['issue_date'],
            'end_date' => $responseData['issue_date']
        ];
        $result = $this->ApiV4_model->get_js_health_card_issue_data($params);
        if (is_string($result) && strpos($result, 'Database error') !== false) {
            $this->response([
                'status' => false,
                'message' => strip_tags($result)
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }
        if (!empty($result)) {
            $this->response([
                'status' => true,
                'message' => 'Data retrieved successfully',
                'report_date' => $issue_date,
                'total_records' => count($result),
                'data' => $result
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => true,
                'message' => 'No data found',
                'report_date' => $issue_date,
                'total_records' => 0,
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
    }

    public function retailSalesOrder_get() // retail sales order report
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);

            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }

            if (isset($responseData) && !empty($responseData)) {
                if (empty($responseData['order_date'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Order Date are required',
                    ], REST_Controller::HTTP_OK);
                }

                $appData = $this->ApiV4_model->getRetailSalesOrderDetail($responseData);
                if ($appData) {
                    return $this->response([
                        'status'       => true,
                        'message'      => 'Retail Sales Order List',
                        'data' => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function doctorReferral_get()  // Doctor referral report
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);

            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }

            if (isset($responseData) && !empty($responseData)) {
                if (empty($responseData['referral_date'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Referral Date is required',
                    ], REST_Controller::HTTP_OK);
                }

                if (empty($responseData['confirmed_type']) || !in_array($responseData['confirmed_type'], ['confirmed', 'referral'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Confirmed Type is required',
                    ], REST_Controller::HTTP_OK);
                }

                $appData = $this->ApiV4_model->doctor_referral($responseData);
                if ($appData) {
                    return $this->response([
                        'status'       => true,
                        'message'      => 'Doctor Referral List',
                        'data' => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function chandanLabOrder_get()
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);
            //pre($responseData); die;
            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }
            if (isset($responseData) && !empty($responseData)) {
                if (empty($responseData['order_date'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Order Date are required',
                    ], REST_Controller::HTTP_OK);
                }

                $appData = $this->ApiV4_model->getChandanLabOrder($responseData);
                if ($appData) {
                    return $this->response([
                        'status'       => true,
                        'message'      => 'Chandan Lab Order List',
                        'data' => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function therapyTracker_get()  // Therapy Tracker report
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);

            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }

            if (isset($responseData) && !empty($responseData)) {
                if (empty($responseData['therapy_date'])) {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'Therapy Date is required',
                    ], REST_Controller::HTTP_OK);
                }

                $appData = $this->ApiV4_model->therapy_tracker($responseData);
                if ($appData) {
                    return $this->response([
                        'status'       => true,
                        'message'      => 'Therapy Tracker List',
                        'data' => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'       => false,
                        'message'      => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function feedback_get()  // Feedback
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);

            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }

            if (isset($responseData) && !empty($responseData)) {

                $req_type = $responseData['type'] ?? '';
                if (!in_array($req_type, ['therapy', 'discharge', 'opd'])) {
                    return $this->response([
                        'status'  => false,
                        'message' => 'Enter Valid Type.',
                    ], REST_Controller::HTTP_OK);
                }

                if (empty($responseData['date'])) {
                    return $this->response([
                        'status'  => false,
                        'message' => 'Date is required',
                    ], REST_Controller::HTTP_OK);
                }

                if ($req_type == 'therapy') {
                    $mess   = 'Therapy ';
                    $table  = 'therapy_feedback';
                    $select = [
                        "{$table}.id",
                        "{$table}.rating",
                        "{$table}.uhid",
                        "{$table}.question",
                        "{$table}.answer",
                        "{$table}.comment",
                        "{$table}.therapy",
                        "{$table}.therapy_date",
                        'users.name as therapistName',
                    ];
                } else if ($req_type == 'discharge') {
                    $mess   = 'Discharge ';
                    $table  = 'discharge_feedbacks';
                    $select = [
                        "{$table}.id",
                        "{$table}.rating",
                        "{$table}.uhid",
                        "{$table}.questionRating question",
                        "{$table}.answer",
                        "{$table}.remarks comment",
                        "{$table}.question questionType",
                    ];
                } else if ($req_type == 'opd') {
                    $mess   = 'OPD ';
                    $table  = 'opd_feedback';
                    $select = [
                        "{$table}.id",
                        "{$table}.rating",
                        "{$table}.uhid",
                        "{$table}.questionRating question",
                        "{$table}.answer",
                        "{$table}.remarks comment",
                        "{$table}.question questionType",
                    ];
                }

                $appData = $this->ApiV4_model->feedback($responseData, $table, $select);
                if ($appData) {
                    return $this->response([
                        'status'  => true,
                        'message' => $mess . 'Feedback List',
                        'data'    => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'  => false,
                        'message' => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    //For Stock.hiims.in active patient and beds
    public function get_patients_data_post()
	{
		$headerData = $this->input->request_headers();
     	// $headerData['X-Api-Key'] = "Bearer J0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9zRhNGJmOTBlOGB4";
		// Check Authorization Header
		if (!isset($headerData['X-Api-Key'])) {
			$this->response([
				'status'  => false,
				'message' => 'Authorization header missing'
			], REST_Controller::HTTP_UNAUTHORIZED);
			return;
		}
		// Get Bearer Token
		$apiToken = str_replace('Bearer ', '', $headerData['X-Api-Key']);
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
		if (empty($data['date'])) {
			$this->response([
				'status'  => false,
				'message' => 'date is required'
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		if (empty($data['branch_id'])) {
			$this->response([
				'status'  => false,
				'message' => 'branch id is required'
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		$branch = $this->db->select('id')->get_where('branch', ['branch_user' => $data['branch_id'], 'branch_status' => 'active'])->row_array();
		if(empty($branch)) {
			return $this->response([
				'status'  => false,
				'message' => 'branch not found'
			], REST_Controller::HTTP_BAD_REQUEST);
		}

		// Assign Variables
		$res['ipd_count'] = count(
									$this->db->select('id')
									->where('status', 'active')
									->where('type', 'ipd')->where('branch_id', $branch['id'])
									->where('DATE(created_at) >=', date('Y-m-d', strtotime($data['date'] . ' -30 days')))
									->where('DATE(created_at) <=', $data['date'])
									->get('patient')->result_array()
								);

		$res['day_care_count'] = count(
										$this->db->select('id')
										->where('status', 'active')
										->where('type', 'day_care')->where('branch_id', $branch['id'])
										->where('DATE(created_at) >=', date('Y-m-d', strtotime($data['date'] . ' -30 days')))
										->where('DATE(created_at) <=', $data['date'])
										->get('patient')->result_array()
									);

		$res['total_beds'] = count(
									$this->db->select('id')
									->where('status', 'active')
									->where('branch_id', $branch['id'])
									->get('beds')->result_array()
								);

		$res['occupied_beds'] = count(
										$this->db->select('p.id')
										->join('patient_room pr', 'pr.patient_id = p.id')
										->where('p.status', 'active')
										->where('p.type', 'ipd')->where('branch_id', $branch['id'])
										->where('DATE(p.created_at) >=', date('Y-m-d', strtotime($data['date'] . ' -30 days')))
										->where('DATE(p.created_at) <=', $data['date'])
										->get('patient p')->result_array()
									);

		// Success Response
		return $this->response([
			'status'  => true,
			'message' => 'Data Found',
			'data' 	  => $res,
		], REST_Controller::HTTP_OK);
		
	}


       public function patientFeedback_get()  // Feedback
    {
        try {
            $headers = $this->input->request_headers();
            $responseData = json_decode(file_get_contents('php://input'), true);

            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }

            if ($token !== V4APITOKEN) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }

            if (isset($responseData) && !empty($responseData)) {

                $req_type = $responseData['type'] ?? '';
                if (!in_array($req_type, ['opd','ipd','therapy', 'discharge'])) {
                    return $this->response([
                        'status'  => false,
                        'message' => 'Enter Valid Type.',
                    ], REST_Controller::HTTP_OK);
                }

                if (empty($responseData['date'])) {
                    return $this->response([
                        'status'  => false,
                        'message' => 'Date is required',
                    ], REST_Controller::HTTP_OK);
                }
                
                $appData = $this->ApiV4_model->getPatientFeedback($responseData);
                if ($appData) {
                    return $this->response([
                        'status'  => true,
                        'message' => $mess . 'Feedback List',
                        'data'    => $appData
                    ], REST_Controller::HTTP_OK);
                } else {
                    return $this->response([
                        'status'  => false,
                        'message' => 'No record Found',
                    ], REST_Controller::HTTP_OK);
                }
            } else {
                return  $this->response([
                    'status'       => false,
                    'message'      => 'Invalid input value',
                    'Transactions' => []
                ], REST_Controller::HTTP_OK);
            }
        } catch (Exception $e) {
            return  $this->response([
                'status'  => false,
                'message' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
