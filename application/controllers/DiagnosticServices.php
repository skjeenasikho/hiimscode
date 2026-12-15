<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class DiagnosticServices extends CI_Controller  {

    public $bearerToken;
    public $clinicGroup;
    public $teamGroup;
    public $chandanLabClientId;
    public $hiimsServices;
    public $filePath;
    public $testEgnore = [19755];
    function __construct(){
        parent::__construct();
        
        $this->load->helper(['url', 'form', 'cookie', 'datatable_helper', 'template_helper']);
		$this->load->library(['session','sendsmslib','whatsappmessages','Shorturl', 'email', 'form_validation']);
        $this->load->model(['My_Model', 'Branch_model','Invoice_payu_payment_logs_model', 'Arogya_model', 'DiagnosticServices_model' => 'dsModel']);
        
		$this->load->database();
        $this->chandanLabClientId = chandanLabClientId();

        $apiUrl = ['/diagnosticServices/chandanActivationList', '/diagnosticServices/accessToken', '/diagnosticServices/cityRateList', '/diagnosticServices/changedRateListByChandan', '/diagnosticServices/sendPatientReportViaChandan', '/diagnosticServices/requestPatientDetailsFromChandan', '/diagnosticServices/cancelReportFromChandan'];
        if((!$this->session->userdata('validated') && (!$this->chandanLabClientId) ) && !in_array(strtok($_SERVER['REQUEST_URI'], '?'), $apiUrl) ){
			redirect('admin/login/index');
		}
        
        $this->clinicGroup = [14,16];
		$this->teamGroup = [10, 11, VOPDGROUPID];
        $this->chandanApiURL = "https://chandan.online/JeenaSikhoApi/api/";
        $this->hiimsServices = ['JSFB800', 'JSFB1000'];
        $this->bearerToken  = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyAgImV4cCI6IDMxLTEyLTIwMjMsICAiaWF0IjogMzEtMTItMjAyMywgICJpc3MiOiAiYWRkbWluLmhpaW1zLmluIiwgICJwYXRuYXIiOiAiY2hhbmRhbiBsYWIifQ==';
        $this->filePath = 'logs/diagnosticServices-api';
        
    }

    function  validateBearerToken($bearer){

        if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
            $auth = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $auth = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        if (isset($auth) && $auth) {
            $token = preg_replace('/^Bearer\s+/i', '', $auth);
            if ($token === $bearer) return true;
            http_response_code(401);
            $encode = ['status' => false,'message' => "Unauthorized"];
            customLogFile($encode, $this->filePath); 
            echo json_encode($encode);
            exit();
        }
        http_response_code(401);
        $encode = ['status' => false,'message' => "HTTP_AUTHORIZATION or REDIRECT_HTTP_AUTHORIZATION is missing."];
        customLogFile($encode, $this->filePath); 
        echo json_encode($encode);
        exit();
	}

    function accessToken(){
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->chandanApiURL . 'Auth/Login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode(['emp_code' => 'JN-0001', 'password' => '3JlYXRpb25EYXR' ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response);
        if(!empty($response->response)){
            _setAlert('error_flash', 'Token not created. Please contact our support', 1);
        }
        My_model::edit(['post_id' => 'chandanApiToken'], 'meta', ['meta_value' => $response->token??'' ]);
        return $response->token;
    }

    function accessTokenByMeta(){
        $token = My_model::findWhere('meta', ['post_id' => 'chandanApiToken'], false, ['meta_value']);
        return $token->meta_value??'';
    }

    function chandanActivationList($token = "", $retry = 0){
        $maxRetry = 1;
        if(empty($token)){
            $token =  $this->accessTokenByMeta();
        }
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->chandanApiURL . 'JeenaSikho/JeenaSikhoClientList',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => [ 'Authorization: Bearer '. $token],
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $response =  json_decode($response, true);
        if(!isset($response['result']) || !$response['result'] ){
            if($maxRetry > $retry ){
                $token = $this->accessToken();
                $this->chandanActivationList($token, $retry += 1 );
            }
        }else{
            if(isset($response['ResultSet']['Table']) && $response['ResultSet']['Table'] ){
                $newData = [];
                foreach ($response['ResultSet']['Table'] as $row) {
                    $newRow = [];
                    foreach ($row as $key => $value) {
                        $newKey = lcfirst($key);
                        $newRow[$newKey] = $value;
                    }
                    $newData[] = $newRow;
                }
            }
            $response = My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_center', 
                            'insertColumn' => ['ClientId', 'ClientName', 'CityName', 'StateName', 'Address', 'isActive'],
                            'data' => $newData ]);
            echo json_encode($response);
            exit();    
        }
        echo json_encode($response);
        exit();
    }

    function cityRateList($token = "", $retry = 0){    
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST');
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        $GET = $data['clientId'];
        if(!$GET){
            echo json_encode(['status' => false]);
            exit();
        }
        if(empty($token)){
            $token =  $this->accessTokenByMeta();
        }
        $POST = json_encode(['clientId' => $GET ]);
        $maxRetry = 1;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->chandanApiURL . 'JeenaSikho/ClientRateListForJeenaSikho',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $POST,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '. $token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response, true);
        if(!isset($response['result']) || !$response['result'] ){
            if($maxRetry > $retry ){
                $token = $this->accessToken();
                $this->cityRateList($token, $retry += 1 );
            }
        }else{
            if(isset($response['ResultSet']['Table']) && $response['ResultSet']['Table'] ){
                $newData = [];
                foreach ($response['ResultSet']['Table'] as $row) {
                    $newRow = [];
                    foreach ($row as $key => $value) {
                        $newKey = lcfirst($key);
                        $newRow[$newKey] = $value;
                    }
                    
                    $newData[] = array_merge($newRow, ['clientId' => $GET ]);
                }
            }

            $response = My_model::insertOrUpdateBatch(['table' => 'diagnostic_services', 
                            'insertColumn' => ['grpName', 'subCategoryID', 'subCatName', 'itemId', 'itemName', 'rate', 'clientId'],
                            'data' => $newData ]);
            echo json_encode($response);
            exit();    
        }
        echo json_encode($response);
        exit();
    }



    function viewLayout(){
        $layout = 'admin';
        if( _allSession('login_type') == 'doctor' ){
            $layout = 'doctor';
        }elseif( in_array(_allSession('group_id'), $this->clinicGroup )  ){
            $layout = 'clinic';
	    }
        return $layout;
    }

    function addReport($patientId = 0){

        if(!isset($patientId) || !$patientId ) show_404();

        //pre(allCardType());die;

        $data['patient'] = $this->dsModel->patientDetals($patientId);
        //$data['listing'] = $this->dsModel->listing($this->chandanLabClientId->client_id??'');
        $data['listing'] = $this->dsModel->listing('');
        $data['patientReport'] = $this->dsModel->patientAddedReport($patientId);
        $data['reportInvoice'] = $this->dsModel->patientReportInvoice($data['patient']->uhid);
        $data['_view'] = 'diagnosticServices/addReport';
        
        $hiimsServices = $this->hiimsServices;
        $filterFabScan = array_filter($data['listing'], function($row) use($hiimsServices) {
            return isset($row->itemId) && in_array($row->itemId, $hiimsServices);
        });

        $data['hiimsServices'] = json_encode(!empty($filterFabScan)?array_column($filterFabScan, 'id' ): []);
        $layout = $this->viewLayout();
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function saveReport(){
        $POST = htmlEscape($_POST);
        $report = array_filter($POST['report']);
        if(!$report) _setAlert('error_flash', 'You must add at least one report.', 1);
        $service = $insert = [];

        if($POST['qty']){

            $report = array_values($report);
            $reportQtyCombine = array_combine($report, $POST['qty']);
            $itemDetails = $this->dsModel->itemByIds('id', $report);

            if($alredayItems = $this->dsModel->alreadySaveReport($POST)){
                $itemDetails = array_merge($itemDetails, $alredayItems);
            }
            $itemDetails = array_column($itemDetails, null, 'id');
            $hiimsServices = $this->hiimsServices;
            $itemIds       = array_column($itemDetails, 'itemId');
            $foundServices = array_intersect($itemIds, $hiimsServices);

            if(!empty($foundServices) && ( count($itemIds) > count($foundServices)) ){
                _setAlert('error_flash', 'Fibro Scan cannot be selected along with any other items.', 1);
            }

            foreach($reportQtyCombine as $key => $value){
                for($i=0; $i < $value; $i++){
                    $insert[]  = [
                        "branch_id"         => getBranch(),
                        "patient_id"        => $POST['patient_id'],
                        "uhid"              => $POST['uhid'],
                        "patient_admit"     => $POST['patient_admit'],
                        "diag_service_id"   => $key,
                        "diag_service_name" => $itemDetails[$key]['itemName'],
                        "rate"              => $itemDetails[$key]['rate'],
                        "added_by"          => _allSession('id')
                    ];   
                }
            }
            My_model::addInArray('diagnostic_services_patient', $insert);
            _setAlert('success_flash', 'Patient report added successfully', 1);
        }
    }

    function removeAddedReport(){
        $GET = $_GET;
        $id = base64_decode($GET['id']);
        $this->dsModel->deleteDspAdded([$id]);
        _setAlert('success_flash', 'Patient report has been removed successfully', 1);
    }

    function fibroScanReport($service, $POST){
        if($service){            
            $services = $this->dsModel->addedServicesInDiagnostic($service);
            if($services){
                $return = [];
                foreach($services as $key => $value){
                    $return[] = [
                        "branch_id"         => getBranch(),
                        "patient_id"        => $POST['patient_id'],
                        "uhid"              => $POST['uhid'],
                        "patient_admit"     => $POST['patient_admit'],
                        "diag_service_id"   => $value['id'],
                        "diag_service_name" => $value['itemName'],
                        "rate"              =>  $value['rate'],
                        "refference_table"  => 'services',
                        "added_by"          => _allSession('id')
                    ];
                }
                return $return;
            }
        }
        return false;
    }
    

    function createReportOrder(){
        try{
            $POST = $_POST;
            $list = $this->dsModel->patientAddedReport($POST['patient_id']);
            if($list){
                $totalAmount = array_sum(array_column($list, 'rate'));
                $quantity    = count($list);
                $patientAdmit = end($list);
                $insert = [
                    'branch_id'       => getBranch(),
                    'patient_id'      => $POST['patient_id'],
                    'uhid'            => $POST['uhid'],
                    'patient_admit'   => $patientAdmit->patientAdmit,
                    'quantity'        => $quantity,
                    'final_amount'    => $totalAmount,
                    'remark'          => $POST['payment']['payment_remark'][0]??'',
                    'added_by'        => _allSession('id'),
                    'group_id'        => _allSession('group_id'),
                ];
        
                $udatedIds = array_column($list, 'dspId');

                $this->db->trans_start();

                $orderId = My_model::add('diagnostic_service_orders', $insert);
                
                $payment_method = $POST['payment']['payment_method'][0]??'';
                $transaction_id = $POST['payment']['transaction_id'][0]??'';
                
                if ($orderId && $payment_method == 'PayU' && !empty($transaction_id)) {
					$this->Invoice_payu_payment_logs_model->attach_order_id(
						$patientDetails['uhid'],
						$patientDetails['id'],
						'labtest',
						$orderId
					);
                }	
                $this->dsModel->updatedOrderInPatient($udatedIds, $orderId);
                $patientDetails = $this->dsModel->jsCardWithRegistration($POST);
                
                $hiimsServices = $chandanReportList = [];
                foreach($list as $value){
                    (in_array($value->itemId, $this->hiimsServices ))
                        ? $hiimsServices[] = $value
                        : $chandanReportList[] = $value;
                }


                if($chandanReportList){
                    $totalAmountRadiology = array_sum( array_column($chandanReportList, 'rate'));
                    arogyaPointTransaction(
                        [	'order_id' => $orderId, 
                            'slug_type' => 'radiology', 
                            'order_price' => $totalAmountRadiology, 
                            'registration_id' => $POST['patient_id'],
                            'patient' => [  'uhid' => $POST['uhid'], 
                                            'contact_number' =>  $patientDetails->contact_number 
                                        ]
                        ]
                    );
                }

                if($hiimsServices){
                    $totalAmountFibroScan = array_sum(array_column($hiimsServices, 'rate' ));
                    arogyaPointTransaction(
                        [	'order_id' => $orderId, 
                            'slug_type' => 'fibroscan', 
                            'order_price' => $totalAmountFibroScan, 
                            'registration_id' => $POST['patient_id'],
                            'patient' => [  'uhid' => $POST['uhid'], 
                                            'contact_number' =>  $patientDetails->contact_number 
                                        ]
                        ]
                    );
                }

                $this->paymentHistory($POST, $orderId);
                $encodeInvoiceId = base64_encode($orderId);

                if($chandanReportList){
                    $fullName = $patientDetails->patient;
                    $name_parts = array_values(array_filter(explode(" ", $fullName)));
                    $nameTitles = ['Mr', 'Mrs', 'Ms', 'Master', 'Baby'];
                    $title      = in_array($name_parts[0], $nameTitles) ? ($name_parts[0] ?? '') : '';
                    $firstName  = in_array($name_parts[0], $nameTitles) ? ($name_parts[1] ?? '') : $name_parts[0];
                    $encode = [
                        "diagTestBooking" => [
                            "clientId"        => $this->chandanLabClientId->client_id??'',
                            "pairType"        => 'CREDIT',
                            "ipopType"        => $patientAdmit->patientAdmit,
                            "externalVisitNo" => "JS-Test-".$orderId,
                            "title"          => $title,
                            "uhid"           => $POST['uhid'],
                            "patient_name"   => removeTitles($patientDetails->patient),
                            "email"          => $patientDetails->email_address??'-',
                            "age"            => $patientDetails->age??'-',
                            "ageType"        => "Year",
                            "gender"         => $patientDetails->gender??'-',
                            "dob"            => ($patientDetails->age)?date('Y-m-d', strtotime("-{$patientDetails->age} years")):'',
                            "stateName"      => $patientDetails->state??'-',
                            "district"       => $patientDetails->city??'-',
                            "locality"       => $patientDetails->tehsil??'-',
                            "address"        => $patientDetails->address??'-',
                            "cardNo"         => $patientDetails->card??'-',
                            "mobile_no"      => $patientDetails->contact_number,
                            "refCode"        => "RJS00002",
                            "ref_name"       => "Jeena Sikho [Integrated]",
                            "login_id"       => _allSession('id'),
                            "patientRemark"  => "-"
                        ]
                    ];

                    $testBookingItems = [];
                    foreach($chandanReportList as $key => $value){
                        $testBookingItems[] = [              
                            "itemId_Chandan" => $value->itemId,
                            "itemId_JS" => $value->id,
                            "itemName_JS" => $value->itemName,
                            "rate" => 0,
                            "discount" => 0,
                            "net" => 0,
                            "isUrgent" => "N",
                            "remark" => "-"
                        ];
                    }

                    $encode['testBookingItems'] = $testBookingItems;
                    $apiArray = [
                        'order_id' => $orderId,
                        'uhid'     => $POST['uhid'],
                        'request_body' => json_encode($encode)
                    ];
                    $this->shareReportResponse($apiArray);
                }
                
                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    _setAlert('error_flash', 'Something want wrong. Please try again.', 1);           
                }
                $this->db->trans_commit();
                redirect("diagnosticServices/invoice/{$encodeInvoiceId}");
            }
            _setAlert('error_flash', 'Patient Report not found.', 1);   

        }catch(Exception $e){
            $this->db->trans_rollback();
            _setAlert('error_flash', $e->getMessage(), 1);   
        }
    }

    function paymentHistory($POST, $orderId){
        $payment = $POST['payment'];
        $paymentArray = [];
        $rows = max(array_map('count', $payment));

        

        for($i=0;$i < $rows; $i++ ){
            if($payment['payment_mode'][$i] == ''){
                continue;
            }
            if(!isset($payment['order_date'][$i]) || !$payment['order_date'][$i] ){
                $payment['order_date'][$i] =  $POST['created_at']??date('Y-m-d H:i:s');
            }
            $paymentArray[] = [
                'order_id'      => $orderId, 
                'mode'          => $payment['payment_mode'][$i]??'N/A',
                'method'        => $payment['payment_method'][$i]??'N/A', 
                'amount'        => $payment['amount'][$i]??0, 
                'transaction'   => $payment['transaction_id'][$i]??'-', 
                'date'          => (isset($payment['order_date'][$i]))?date('Y-m-d H:i:s', strtotime($payment['order_date'][$i])):date('Y-m-d H:i:s') 
            ];
        }
        $this->db->insert_batch('diagnostic_service_payments', $paymentArray);
    }

    function invoice(){
        $orderId = segment(3);
        $orderId = base64_decode($orderId);
        $orderDetails = $this->dsModel->orderDetails($orderId);
        ob_start();
        include APPPATH.'views/diagnosticServices/invoice.php';
        $html = ob_get_clean();
        require APPPATH.'third_party/mpdf60/mpdf.php';
        $mpdf = new mPDF('', 'A4');
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->autoScriptToLang  = true;
        $mpdf->autoVietnamese   = true;
        $mpdf->autoArabic       = true;
        $mpdf->autoLangToFont   = true;
        $mpdf->setAutoBottomMargin = 'stretch';
        $mpdf->WriteHTML(file_get_contents(APPPATH.'third_party/mpdf60/lang2fonts.css'),1);
        $mpdf->WriteHTML($html);
        $mpdf->Output($filePath);
        exit;
    }

    function shareReportResponse($data , $retry = 0, $token = ""){
        $maxRetry = 1;
        if(empty($token)){
            $token =  $this->accessTokenByMeta();
        }
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->chandanApiURL . 'JeenaSikho/Insert_DiagTestBooking',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data['request_body'],
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                "Authorization: Bearer {$token}"
            ],
        ));
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $response = json_decode($response);
        if($httpCode == 401 && $retry < $maxRetry ){
            $token = $this->accessToken();
            return $this->shareReportResponse($data, $retry + 1, $token);
        }
        $sql = "INSERT INTO diagnostic_service_api_logs 
                (order_id, uhid, status_code, request_body, response_body) VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                    status_code  = VALUES(status_code), 
                    request_body = VALUES(request_body), 
                    response_body = VALUES(response_body)";
        $this->db->query($sql,[ $data['order_id'],
                                $data['uhid'],
                                $httpCode,
                                $data['request_body'],
                                json_encode($response)]
                            );
        if(isset($response->reportUrl)){
            My_model::edit(['id' => $data['order_id'] ], 'diagnostic_service_orders', ['report_url' => $response->reportUrl ]);
        }
        return $response;
    }

    function repushTestToChandanLab($orderId){
        try{
            $orderId = base64_decode($orderId);
            $log = selectQuery(['table' => 'diagnostic_service_api_logs', 'where' => ['order_id' => $orderId, 'api' => 'insert' ] ]);
            $data = ['request_body' => $log->request_body, 'order_id' => $orderId, 'uhid' => $log->uhid ];
            $response = $this->shareReportResponse($data);
            if($response->status == 200 && isset($response->result) && $response->result == true){
                _setAlert('success_flash', $response->message, 1);
            }
            _setAlert('error_flash', $response->message??'Something want wrong. Contact our support.', 1);
        }catch(Exception $e){
            _setAlert('error_flash', $e->getMessage(), 1);
        }
    }
    

    function viewPatientReport(){
        $patient_id = segment(3);
        $order_id   = segment(4);
        $data['orderDetails'] = $this->dsModel->viewPatientReport($order_id);
        $data['_view'] = 'diagnosticServices/viewPatientReport';
        $layout = $this->viewLayout();
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function orders(){
        $data['allBranch'] = $this->Branch_model->get_all_branch();
        $data['_view'] = 'diagnosticServices/orders';
        $layout = $this->viewLayout();
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function getOrdersList(){
        $GET = $_GET;
        $session = _allSession();
        $orders = $this->dsModel->orderListing($session, $GET);
        $data = [];
		if( $orders ){
            
            $back = urlencode(base_url('diagnosticServices/orders'));
			foreach ($orders as $key => $value) {
                $action = "";
                $base64 = base64_encode($value['id']);

                $view = base_url("diagnosticServices/orderDetails/{$base64}?back={$back}");
                $pdf  = base_url("diagnosticServices/invoice/{$base64}");

                $action .= "<a href='{$view}' class='action-icon' title='view'> <i class='zmdi zmdi-eye'></i></a>";
                $action .= "<a target='_blank' href='{$pdf}' class='action-icon'><i class='fa fa-file-pdf-o'></i></a>";
                $data[] = [
                    ($key + 1 + $GET['start'] ),
                    $value['branchName'],
                    str_pad($value['id'], 6, 0, STR_PAD_LEFT),
                    $value['uhid'],
                    $value['patientName'],
                    //$value['dspmethod']??'N/A',
                    $value['final_amount'],
                    //'N/A',
                    $value['external_visit_no'],
                    date('Y-m-d h:i A', strtotime($value['created_at'])),
                    $action
                ];
			}
		}
		$totalRecord = $this->dsModel->orderCountRecord($session, $_GET);
		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data
		];
		echo json_encode($json_data);
    }

    function orderDetails($id = 0){
        if(!$id){
            show_404();
            exit();
        }
        $data['order'] = $this->dsModel->orderDetails(base64_decode($id));
        $data['_view'] = 'diagnosticServices/orderDetails';
        $layout = $this->viewLayout();
        $this->load->view("layouts/{$layout}/body",$data);

    }

    function chandanLabList(){
        $data['_view'] = 'diagnosticServices/chandanLabList';
        $layout = $this->viewLayout();
        $data['list'] = $this->dsModel->chandanMapedList();
        $data['branch'] = callModel('branch_model', 'get_api_active_branch');
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function mapChandanWithBranch(){
        $POST = $_POST;
        $response = My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_activation', 
                            'insertColumn' => ['branch_id', 'client_id', 'added_by'],
                            'data' => [[$POST['branch_id'], $POST['client_id'], _allSession('id')] ]]);
        echo $response;
    }

    function cancelReport(){
        if( isset($_GET['report']) && !empty($_GET['report'])){
            $GET = $_GET;
            $ids = explode('-', $_GET['report']);
            $orderID = base64_decode($_GET['order_id']);
            $report = $this->dsModel->reportByIds(['id' => $ids ]);   

            $hiimsServices = $chandanReportList = [];
            foreach($report as $value){
                (in_array($value->itemId, $this->hiimsServices ))
                    ? $hiimsServices[] = $value
                    : $chandanReportList[] = $value;
            }


            $arogyaPatientPoints = callModel('Arogya_model', 'pointListByUhid', ['uhid' => $report[0]->uhid, 'row' => true ]);

            if($hiimsServices){
                $this->cancelByJSLLReport([
                    'hiimsServices' => $hiimsServices, 'GET' => $GET, 
                    'arogyaPatientPoints' => $arogyaPatientPoints, 'orderID' => $orderID 
                ]);
            }

            if($chandanReportList){
                $cancelData = [
                    'ipCancelVisit' => [
                        'oldVisitNo' => "JS-TEST-{$orderID}",
                        'patientRemark' => $_GET['remark']??'-',
                        'loginId' => _allSession('id')
                    ]
                ];

                foreach($chandanReportList as $value){
                    $cancelData['testBookingItems'][] = [
                        'itemId_Chandan' => $value->itemId,
                        'itemId_JS' => $value->diag_service_id,
                        'itemName_JS' => $value->diag_service_name,
                        'rate' => 0,
                        'discount' => 0,
                        'net' => 0,
                        'isUrgent' => 'Y',
                        'remark' => $_GET['remark']??'-',
                    ];

                    $cancelReport[] = [
                        $chandanReportList[0]->order_id,
                        $value->id,
                        $value->rate,
                        $_GET['remark']??'-',
                        _allSession('id'),
                    ];

                }

                $response = $this->cancelByChandanLab($cancelData);
                $newCancelReport = array_map(function ($row) use($cancelData,$response) {
                    $row['request_body'] = json_encode($cancelData);
                    $row['response_body'] = json_encode($response);
                    return $row;
                }, $cancelReport);

                $apiLogs[] = [ $chandanReportList[0]->order_id, $chandanReportList[0]->uhid, 'cancel', $response['status_code'], 
                                    json_encode($cancelData), json_encode($response) ];

                My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_api_logs', 
                            'insertColumn' => ['order_id', 'uhid', 'api', 'status_code', 'request_body', 'response_body'],
                            'data' => $apiLogs ]);

                if($response['result'] == 1){
                    My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_cancel', 
                                'insertColumn' => ['order_id', 'patient_report_id', 'rate',  'remark', 'cancel_by', 'resuest_body', 'response_body'],
                                'data' => $newCancelReport ]);

                    if($arogyaPatientPoints){ 
                        $totalRefundAmount = array_sum(
                                                array_map(function ($row) {
                                                    return $row->rate;
                                                }, $chandanReportList)
                                            );      
                        $redeemRefundPoint = ($totalRefundAmount * 30/100);
                        $this->db->insert('arogya_point_transaction', [
                            'arogya_id' => $arogyaPatientPoints->id,
                            'branch_id' => getBranch(),
                            'uhid'      => $chandanReportList[0]->uhid,
                            'coins'     => $redeemRefundPoint, 
                            'entry'     => 'debit', 
                            'slug_type' => 'radiology_to',
                            'order_id'  => $orderID,
                            'refference_table' => 'diagnostic_service_orders',
                            'order_status'     => 1 
                         ]);
                        $remainingCoins = max(0, ($arogyaPatientPoints->coins - $redeemRefundPoint));
                        $this->db
                            ->where('id', $arogyaPatientPoints->id)
                            ->update('arogya_patient_points', [
                                'coins' => $remainingCoins
                            ]);
                    }
                    _setAlert('success_flash', 'Report cancel successfully.', 1 );
                }
                _setAlert('error_flash', 'Something went wrong. Report is not cancel', 1 );
            }
        }

        $order_id   = base64_decode(segment(3));
        $data['orderDetails'] = $this->dsModel->viewPatientReport($order_id);
        $data['cancelReport'] = $this->dsModel->cancelReportDetails(['order_id' => $order_id ]);
        $data['_view'] = 'diagnosticServices/cancelReport';
        $layout = $this->viewLayout();
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function cancelByJSLLReport($data){
        extract($data);
        if($hiimsServices){
            foreach($hiimsServices as $value){
                $cancelReport[] = [
                            $orderID,
                            $value->id,
                            $value->rate,
                            $GET['remark']??'-',
                            _allSession('id'),
                            json_encode(['status' => 200 ]),
                            json_encode(['status' => 200])
                        ];
            }
        }
        $apiLogs[] = [ $orderID, $hiimsServices[0]->uhid, 'cancel', 200, 
                                    json_encode(['status' => 200 ]), json_encode(['status' => 200 ]) ];            
        My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_api_logs', 
                            'insertColumn' => ['order_id', 'uhid', 'api', 'status_code', 'request_body', 'response_body'],
                            'data' => $apiLogs ]);
        My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_cancel', 
                        'insertColumn' => ['order_id', 'patient_report_id', 'rate',  'remark', 'cancel_by', 'resuest_body', 'response_body'],
                        'data' => $cancelReport ]);

        if($arogyaPatientPoints){ 
            $totalRefundAmount = array_sum(
                                    array_map(function ($row) {
                                        return $row->rate;
                                    }, $hiimsServices)
                                );       
            $redeemRefundPoint = ($totalRefundAmount * 100/100);
            $this->db->insert('arogya_point_transaction', [
                'arogya_id' => $arogyaPatientPoints->id,
                'branch_id' => getBranch(),
                'uhid'      => $hiimsServices[0]->uhid,
                'coins'     => $redeemRefundPoint, 
                'entry'     => 'debit', 
                'slug_type' => 'fibroscan_to',
                'order_id'  => $orderID,
                'refference_table' => 'diagnostic_service_orders',
                'order_status'     => 1 
            ]);
            $remainingCoins = max(0, ($arogyaPatientPoints->coins - $redeemRefundPoint));
            $this->db
                ->where('id', $arogyaPatientPoints->id)
                ->update('arogya_patient_points', [
                    'coins' => $remainingCoins
                ]);
        }
    }

    function cancelByChandanLab($data, $retry = 0, $token = ""){
        $maxRetry = 1;
        if(empty($token)){
            $token =  $this->accessTokenByMeta();
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->chandanApiURL . 'JeenaSikho/Cancel_DiagTestBooking',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                "Authorization: Bearer {$token}"
            ),
        ));
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $response = json_decode($response, true);
        if($httpCode == 401 && $retry < $maxRetry && (!isset($response['result']) || !$response['result']) ){
            $token = $this->accessToken();
            return $this->cancelByChandanLab($data, $retry + 1, $token);
        }
        $response['status_code'] = $httpCode;
        return $response;
    }

    function changedRateListByChandan($token = "", $retry = 0){ 
        if(empty($token)){
            $token =  $this->accessTokenByMeta();
        }
        $maxRetry = 1;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->chandanApiURL . 'JeenaSikho/ChangedRateList',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '. $token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response, true);
        if(!isset($response['result']) || !$response['result'] ){
            if($maxRetry > $retry ){
                $token = $this->accessToken();
                $this->changedRateListByChandan($token, $retry += 1 );
            }
        }else{
            if(isset($response['ResultSet']['Table']) && $response['ResultSet']['Table'] ){
                $newData = [];
                foreach ($response['ResultSet']['Table'] as $row) {
                    $newRow = [];
                    foreach ($row as $key => $value) {
                        $newKey = lcfirst($key);
                        $newRow[$newKey] = $value;
                    }
                }
            }

            // $response = My_model::insertOrUpdateBatch(['table' => 'diagnostic_services', 
            //                 'insertColumn' => ['grpName', 'subCategoryID', 'subCatName', 'itemId', 'itemName', 'rate', 'clientId'],
            //                 'data' => $newData ]);
            echo json_encode($response);
            exit();    
        }
        echo json_encode($response);
        exit();
    }

    function sendPatientReportViaChandanValid($POST, $filePath){
        
        $_POST = $POST;
        $config = [
            [ 'field' => 'uhid', 'label' => 'UHID', 'rules' => 'required' ],
            [ 'field' => 'contactNumber', 'label' => 'contact Number', 'rules' => 'required|numeric|min_length[8]|max_length[20]' ],
            [ 'field' => 'reportUrl', 'label' => 'Report Url', 'rules' => 'required|valid_url' ],
            [ 'field' => 'clientId', 'label' => 'Client ID', 'rules' => 'required' ],
            [ 'field' => 'externalVisitNo', 'label' => 'External Visit No', 
                'rules' => 'required|is_unique[diagnostic_service_orders.external_visit_no]',
                'errors' => [
                    'is_unique' => 'This Visit No already exists.'
                ] 
            ]
        ];
        $this->form_validation->set_rules($config);
        if(!empty($_POST['testBookingItems']) && is_array($_POST['testBookingItems']) ){
            foreach ($_POST['testBookingItems'] as $key => $value) {
                $this->form_validation->set_rules("testBookingItems[$key][itemId]", "Item ID ".($key + 1), "required");
            }
        }else{
            $this->form_validation->set_rules('testBookingItems', 'Test Booking Items', 'required');
        }

        if(empty($_POST['payment']) || !is_array($_POST['payment']) ){
            $this->form_validation->set_rules('payment', 'Payment', 'required');
        }

        if ($this->form_validation->run() == FALSE) {
            $error = $this->form_validation->error_array();
            http_response_code(422);
            $return = [ 'status' => false, 'httpCode' => 422, 'message' => "Required Fields", 'fields' => $error ];
            if(isset($error['externalVisitNo']) && $error['externalVisitNo'] == 'This Visit No already exists.'){
                $return = $return + ['dublicate' => true];
            }
            returnObjError(['return' => $return, 'filePath' => $filePath]);
            exit;
        }
    }

    function sendPatientReportViaChandan(){
        try{
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: POST');
            header('Content-Type: application/json');
            $raw = file_get_contents('php://input');
            $POST = json_decode($raw, true);
            $filePath = $this->filePath;
            customLogFile(json_encode($POST), $filePath);
            if($this->validateBearerToken($this->bearerToken)){
                $this->sendPatientReportViaChandanValid($POST, $filePath);
                $patient = $this->dsModel->patientActiveAdmit($POST);    
                if(!$patient){
                    http_response_code(404);
                    $return = [ 'status' => false, 'httpCode' => 404, 'message' => "{$POST['uhid']} does not exist in our system.", 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                    returnObjError(['return' => $return, 'filePath' => $filePath]);
                }
                if($patient->patient_type != 'NORMAL'){
                    http_response_code(422);
                    $return = [ 'status' => false, 'httpCode' => 422, 'message' => "Only Normal patient type is allowed for the Swadeshi Health Card program.", 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                    returnObjError(['return' => $return, 'filePath' => $filePath]);
                }
                $branch = $this->dsModel->existClientId($POST);
                if(!$branch){
                    http_response_code(404);
                    $return = [ 'status' => false, 'httpCode' => 404, 'message' => "{$POST['clientId']} clientId does not exist or active in our system.", 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                    returnObjError(['return' => $return, 'filePath' => $filePath]);
                }
                $items = $this->dsModel->itemListById($POST);
                if(!$items){
                    http_response_code(404);
                    $return = [ 'status' => false, 'httpCode' => 404, 'message' => "Items does not exist in our system.", 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                    returnObjError(['return' => $return, 'filePath' => $filePath]);
                }
                $testBooking = array_column($POST['testBookingItems'], null, 'itemId');

                $isExist = $exists = $this->db->select('1', false)->from('diagnostic_service_orders')->where('external_visit_no', trim($POST['externalVisitNo']))->limit(1)->get()->num_rows();

                if($isExist){
                    http_response_code(501);
                    $return = [ 'status' => false, 'httpCode' => 404, 'message' => "Booking already exist in our system.", 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                    returnObjError(['return' => $return, 'filePath' => $filePath]);
                }

                $orderInsert = [
                    'branch_id'       => $branch->branch_id,
                    'patient_id'      => $patient->id,
                    'uhid'            => $POST['uhid'],
                    'patient_admit'   => $patient->active,
                    'quantity'        => count($POST['testBookingItems']),
                    'final_amount'    => array_sum( array_column($testBooking, 'net_rate')),
                    'remark'          => $POST['remark']??'',
                    'payment_handler' => 0,
                    'added_by'        => 0,
                    'group_id'        => 0,
                    'report_url'      => $POST['reportUrl'],
                    'external_visit_no' => $POST['externalVisitNo'],
                    'created_at'        => (isset($POST['created_at']) && $POST['created_at'] )?date('Y-m-d H:i:s', strtotime($POST['created_at'])): date('Y-m-d H:i:s')
                ];
                $this->db->trans_begin();
                $orderId = My_model::add('diagnostic_service_orders', $orderInsert);
                if($orderId){
                    $singleReportInsert = [];
                    foreach($items as $item){
                        $singleReportInsert[] = [
                            "branch_id"         => $branch->branch_id,
                            "patient_id"        => $patient->id,
                            "uhid"              => $POST['uhid'],
                            "patient_admit"     => $patient->active,
                            "diag_service_id"   => $item->id,
                            "diag_service_name" => $item->itemName,
                            "rate"              => (isset($testBooking[$item->itemId]['net_rate']) && $testBooking[$item->itemId]['net_rate'] )? 
                                                        $testBooking[$item->itemId]['net_rate']: $item->rate,
                            "added_by"          => 0,
                            "order_id"          => $orderId??0,
                            "created_at"        => $orderInsert['created_at']??date('Y-m-d H:i:s')
                        ];
                    }
                    My_model::addInArray('diagnostic_services_patient', $singleReportInsert);
                    $this->paymentHistory($POST, $orderId??0);

                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        http_response_code(500);
                        $return = [ 'status' => false, 'httpCode' => 500, 'message' => "Order creation failed", 'apiEndPoint' => 'sendPatientReportViaChandan'];
                        returnObjError(['return' => $return, 'filePath' => $filePath]);
                    } else {
                        if($patient->patient_type == 'NORMAL'){

                            $testEgnore = $this->testEgnore;

                            $egnoreTestBookingItems = array_filter($POST['testBookingItems'], function($value) use($testEgnore){
                                    return in_array((int)$value['itemId'], $testEgnore);
                            });
                            
                            $totalSumOfEgnore = 0;
                            if($egnoreTestBookingItems){
                                $totalSumOfEgnore = array_sum(array_column($egnoreTestBookingItems, 'net_rate'));
                            }

                            arogyaPointTransaction(
                                [	'order_id' => $orderId, 
                                    'slug_type' => 'radiology', 
                                    'order_price' => ($orderInsert['final_amount'] - $totalSumOfEgnore),
                                    'registration_id' => $orderInsert['patient_id'],
                                    'patient' => [  'uhid' => $POST['uhid'], 
                                                    'contact_number' =>  $patient->contact_number 
                                                ],
                                    'source' => 'chandanLab',
                                    "created_at" => $orderInsert['created_at']??date('Y-m-d H:i:s')
                                ]
                            );
                        }
                        $this->db->trans_commit();
                        http_response_code(200);
                        $return = [ 'status' => true, 'httpCode' => 200, 'message' => "Order created successfully", 'order_id' => $orderId, 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                        returnObjError(['return' => $return, 'filePath' => $filePath]);
                    }
                }
                http_response_code(500);
                $return = [ 'status' => false, 'httpCode' => 500, 'message' => "Order not created yet. Please try after some time.", 'apiEndPoint' => 'sendPatientReportViaChandan' ];
                returnObjError(['return' => $return, 'filePath' => $filePath]);
    
            }   

        }catch (Exception $e) {
            returnObjError(['return' => $e->getMessage(), 'filePath' => $filePath]);
        }
    }

    function requestPatientDetailsFromChandan(){
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Content-Type: application/json');
        $GET = $_GET;
        if($this->validateBearerToken($this->bearerToken)){
            if(!isset($GET['token']) || !$GET['token'] ){
                http_response_code(404);
                $return = [ 'status' => false, 'httpCode' => 404, 'message' => "Token parameter is missing or empty" ];
                echo json_encode($return);
                exit;
            }

            if($GET['token'] && ( strlen($GET['token']) < 5 ||  strlen($GET['token']) > 15  )){
                http_response_code(500);
                $return = [ 'status' => false, 'httpCode' => 500, 'message' => "The provided token is not valid." ];
                echo json_encode($return);
                exit;
            }
            if(is_numeric($GET['token'])){
                $where     = ['contact_number' => $GET['token'] ];
                $tokenType = "Contact Number";
            }else{
                $where     = ['uhid' => $GET['token'] ];
                $tokenType = "UHID";
            }
            $data = $this->dsModel->patientDetails($where);
            if(!$data){
                http_response_code(404);
                $return = [ 'status' => false, 'httpCode' => 404, 'message' => "{$tokenType} not exist in our system." ];
                echo json_encode($return);
                exit;
            }
            http_response_code(200);
            $return = [ 'status' => true, 'httpCode' => 200, 'message' => "", 'result' => $data ];
            echo json_encode($return);
            exit;
        }
    }

    function cancelReportFromChandan(){
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST');
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $_POST =  $POST = json_decode($raw, true);
        customLogFile(json_encode(array_merge($POST, ['apiEndPoint' => 'cancelReportFromChandan' ])), $this->filePath);
        if($this->validateBearerToken($this->bearerToken)){

            $config = [
                [ 'field' => 'order_id', 'label' => 'Order ID', 'rules' => 'required' ],
                [ 'field' => 'cancelRemark', 'label' => 'Cancel remark', 'rules' => 'required' ]
            ];

            $this->form_validation->set_rules($config);
            if(!empty($_POST['testBookingItems']) && is_array($_POST['testBookingItems']) ){
                foreach ($_POST['testBookingItems'] as $key => $value) {
                    $this->form_validation->set_rules("testBookingItems[$key][itemId]", "Item ID ".($key + 1), "required");
                }
            }else{
                $this->form_validation->set_rules('testBookingItems', 'Test Booking Items ID', 'required');
            }

            if ($this->form_validation->run() == FALSE) {
                $error = $this->form_validation->error_array();
                http_response_code(422);
                $return = [ 'status' => false, 'httpCode' => 422, 'message' => "Required Fields", 'fields' => $error, 'apiEndPoint' => 'cancelReportFromChandan' ];
                returnObjError(['return' => $return, 'filePath' => $this->filePath]);
                exit;
            }

            $list = $this->dsModel->cancelItemByChandan($POST);
            if(!$list){
                http_response_code(404);
                $return = [ 'status' => false, 'httpCode' => 404, 'message' => "Item does not match or has already been canceled according to the order ID.", 'order_id' => $POST['order_id'], 'apiEndPoint' => 'cancelReportFromChandan' ];
                returnObjError(['return' => $return, 'filePath' => $this->filePath]);
                exit;
            }

            $arogyaPatientPoints = callModel('Arogya_model', 'pointListByUhid', ['uhid' => $list[0]->uhid, 'row' => true ]);

            $count = $this->db->where([ 'order_id' =>  $POST['order_id'], 'refference_table' => 'refference_table' ])->count_all_results('arogya_point_transaction');

            $cancelReport = [];
            foreach($list as $value){
                    $cancelReport[] = [
                        $value->order_id,
                        $value->id,
                        $value->rate,
                        $_GET['remark']??'-',
                        0,
                        json_encode(['patientRemark' => $_GET['remark']??'-' ]),
                        json_encode(['result' => true ]),
                        $POST['created_at']??date('Y-m-d H:i:s')
                    ];
            }
            My_model::insertOrUpdateBatch(['table' => 'diagnostic_service_cancel', 
                            'insertColumn' => ['order_id', 'patient_report_id', 'rate',  'remark', 'cancel_by', 'resuest_body', 'response_body', 'created_at'],
                            'data' => $cancelReport ]);
            if($arogyaPatientPoints && $count > 0 ){ 
                $totalRefundAmount = array_sum(
                                        array_map(function ($row) {
                                            return $row->rate;
                                        }, $list)
                                    );      
                $redeemRefundPoint = ($totalRefundAmount * 30/100);
                $this->db->insert('arogya_point_transaction', [
                    'arogya_id' => $arogyaPatientPoints->id,
                    'branch_id' => getBranch(),
                    'uhid'      => $list[0]->uhid,
                    'coins'     => $redeemRefundPoint, 
                    'entry'     => 'debit', 
                    'slug_type' => 'radiology_to',
                    'order_id'  =>  $value->order_id,
                    'refference_table' => 'diagnostic_service_orders',
                    'order_status'     => 1 ,
                    'created_at'       => $POST['created_at']??date('Y-m-d H:i:s')
                ]);
                $remainingCoins = max(0, ($arogyaPatientPoints->coins - $redeemRefundPoint));
                $this->db
                    ->where('id', $arogyaPatientPoints->id)
                    ->update('arogya_patient_points', [
                        'coins' => $remainingCoins
                    ]);
            }

            http_response_code(200);
            $return = [ 'status' => true, 'httpCode' => 200, 'message' => "Diagnostic service cancel successfully.", 'apiEndPoint' => 'cancelReportFromChandan' ];
            returnObjError(['return' => $return, 'filePath' => $this->filePath]);
            exit;
        }
    }

    function importExcelSheetForOrders(){

        try {
            ini_set('memory_limit', '1G');
            $this->db->db_debug = FALSE;
            set_error_handler(function ($severity, $message, $file, $line) {
                throw new ErrorException($message, 0, $severity, $file, $line);
            });
            

            $this->db->trans_begin();

            $data = $this->db->select('dse.*, dsa.branch_id, ds.id as dsId, ds.itemName as dsItemName, IF((patientOPD > patientIPD), patientOPDID, patientIPDID) as patient_id, IF((patientOPD > patientIPD), "appointment", "patient") as patient_admit, arogya_card_assign.phone')
                    ->from('excel_diagnostic_service as dse')
                    ->join('arogya_card_assign', 'arogya_card_assign.uhid = dse.uhid', 'inner')
                    ->join('diagnostic_service_orders as dso', 'dso.external_visit_no = dse.VisitNo', 'LEFT')
                    ->join('diagnostic_service_activation as dsa', 'dsa.client_id = dse.clientId', 'inner')

                    ->join("(SELECT uhid, created_at AS patientOPD, id AS patientOPDID, patient_panel
                            FROM (
                                SELECT 
                                    appointment.*,
                                    ROW_NUMBER() OVER (
                                        PARTITION BY appointment.uhid 
                                        ORDER BY appointment.created_at DESC, appointment.id DESC
                                    ) AS rn
                                FROM appointment
                                INNER JOIN excel_diagnostic_service 
                                    ON excel_diagnostic_service.uhid = appointment.uhid
                            ) AS ranked
                            WHERE rn = 1
                            ) AS appointment",
                            'appointment.uhid = dse.uhid',
                            'LEFT')
                    ->join("(SELECT uhid, created_at AS patientIPD, id AS patientIPDID, patient_panel
                            FROM (
                                SELECT 
                                    patient.*,
                                    ROW_NUMBER() OVER (
                                        PARTITION BY patient.uhid
                                        ORDER BY patient.created_at DESC, patient.id DESC
                                    ) AS rn
                                FROM patient
                                INNER JOIN excel_diagnostic_service
                                    ON excel_diagnostic_service.uhid = patient.uhid
                            ) AS ranked
                            WHERE rn = 1
                            ) AS patient",
                            'patient.uhid = dse.uhid',
                            'LEFT')

                    ->join('diagnostic_services as ds', 'dse.clientId = ds.clientId AND ds.itemId = dse.ItemId', 'inner')
                    ->where('dso.external_visit_no IS NULL', null, false)
                    ->group_start()
                        ->where('appointment.patient_panel', 'NORMAL')
                        ->or_where('patient.patient_panel', 'NORMAL')
                    ->group_end()
                    ->get()->result_array();
            
            $commonData = [];

            if(!$data){ 
                echo "<div class='alert alert-danger'>Record Not Found.</div>";
                die;
            }

            foreach($data as $key => $value ){

                if( in_array((int)$value['ItemId'],  $this->testEgnore) ){
                    continue;
                }
                $commonData[$value['VisitNo']]['branch_id'] = $value['branch_id'];
                $commonData[$value['VisitNo']]['patient_id'] = $value['patient_id']??01;
                $commonData[$value['VisitNo']]['contact_number'] = $value['phone'];
                $commonData[$value['VisitNo']]['uhid'] = $value['uhid'];
                
                $commonData[$value['VisitNo']]['report_url'] = "https://prolims.in/JsApp/B2B/Patient/dpr?VisitNo={$value['VisitNo']}";
                $commonData[$value['VisitNo']]['external_visit_no'] = $value['VisitNo'];
                $commonData[$value['VisitNo']]['created_at'] = date('Y-m-d 00:00:00', strtotime($value['visitdate']));

                $commonData[$value['VisitNo']]['added_by'] = 1;
                $commonData[$value['VisitNo']]['group_id'] = 2;

                $commonData[$value['VisitNo']]['singleReportInsert'][$value['ItemId']] = [
                    'branch_id'         =>  $value['branch_id'],
                    'patient_id'        => $value['patient_id']??01,
                    'patient_admit'     => $value['patient_admit'],
                    'diag_service_id'   => $value['dsId'],
                    'diag_service_name' => $value['dsItemName'],
                    'rate'              => $value['NetAmount'],
                    'created_at'        => $commonData[$value['VisitNo']]['created_at']
                ];
                $commonData[$value['VisitNo']]['quantity'] = count($commonData[$value['VisitNo']]['singleReportInsert']);
                $commonData[$value['VisitNo']]['final_amount'] = array_sum(array_column($commonData[$value['VisitNo']]['singleReportInsert'], 'rate'));
            }

            foreach($commonData as $key => $value){
                $patientOrder = $value['singleReportInsert'];
                $contact = $value['contact_number'];
                unset($value['singleReportInsert'], $value['contact_number']);
                $orderId = My_model::add('diagnostic_service_orders', $value);

                if($orderId && $patientOrder ){
                    foreach($patientOrder as $singleKey => $valueValue){
                        $patientOrder[$singleKey]['order_id'] = $orderId;
                    }
                    $patientOrder = array_values($patientOrder);
                }
                My_model::addInArray('diagnostic_services_patient', $patientOrder);

                $refferToCoins = (int)($value['final_amount'] * 30)/100;

                $sqlResult = addOrUpdate($this, ['coins' => $refferToCoins, 'patient' => ['uhid' => $value['uhid'], 'contact_number' => $contact ] ]);

                arogyaTransaction($this, ['arogya_id' => $sqlResult['insert'], 'branch_id' => $value['branch_id'], 
                                                'uhid' => $value['uhid'],
                                                   'coins'    =>  $refferToCoins, 'slug_type' => 'radiology_to', 
                                                   'entry' => 'credit', 'order_id' => $orderId, 'created_at' => $value['created_at']??date('Y-m-d H:i:s') ]);

            }
            if ($this->db->trans_status() === FALSE) {
                $error = $this->db->error();
                throw new Exception(
                    'Database Error: ' .
                    ($error['message'] ?? 'Unknown database error')
                );
            }
            $this->db->trans_commit();
            pre('Record successfully import.');
            restore_error_handler();

        } catch (Throwable $e) {

            restore_error_handler();

            $this->db->trans_rollback();

            customLogFile('Chandan Report Import = ' . $e->getMessage() .' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());

            pre($e->getMessage() .' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
            die;

        }       
    }

    function logs(){
        $date = segment(3);
        $uhid = segment(4);
        if($date){
            $file = FCPATH . "application/logs/diagnosticServices-api{$date}.txt";
            //pre($file);die;
            if (!file_exists($file)) {
                show_404();
            }

            $lines = file($file, FILE_IGNORE_NEW_LINES);
            $result = [];

            
            $nextLine = 0;
            foreach ($lines as $key => $line) {
                if (stripos($line, $uhid) !== false ) {
                    $nextLine = $key + 2;
                    $result[] = $line;
                }
                if($nextLine > 0 && $nextLine == $key ){
                    $result[] = "";
                    $result[] = $line;
                }
            }
            header('Content-Type: text/plain; charset=utf-8');
            echo implode("\n", $result);
            exit;
        }
        echo "Date is missing";
    }
}