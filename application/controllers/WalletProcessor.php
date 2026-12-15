
<?php 

/**  

* @property My_Model $My_Model
* @property Session $session
* @property Input $input
* @property Wallet_model $Wallet_model

*/

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


class WalletProcessor extends CI_Controller{ 

    public $clinicGroup;
    public $teamGroup;
    public $bearer;
    public $cookie;
    public $refreshToken;
    public $smitFitEndpoint;
    public $apiKey;
    function __construct(){
        parent::__construct();
        $this->load->helper(['url', 'form', 'cookie', 'comman_helper']);
		$this->load->library(['session','sendsmslib','whatsappmessages','Shorturl', 'email']);
        $this->load->model(['Wallet_model']);
        $this->load->model(['My_Model', 'Patient_model']);
        $this->load->model(['Order_model']);
        $this->load->model(['Kansoft_api_model']);
        $this->load->model(['Therapy_model']);
        $this->load->model(['Discount_approval_model']);
        $this->load->model(['Payment_model']);
        $this->load->model(['Patient_invoices_model', 'Doctor_model', 'Registration_model', 'Branch_model','Warehouse_api_model']);
		$this->load->database();

        $apiUrl = ['/wallet/checkSmitfitApi', '/wallet/repushCreateByPostman', '/wallet/repushRenewByPostman'];
        if(!$this->session->userdata('validated') && !in_array($_SERVER['REQUEST_URI'], $apiUrl)  ){
			redirect('admin/login/index');
		}
        $this->clinicGroup = [14,16, 34];
		$this->teamGroup = [10, 11, VOPDGROUPID];
        $this->bearer = "eyJhbGciOiJQQkVTMi1IUzUxMitBMjU2S1ciLCJlbmMiOiJBMjU2Q0JDLUhTNTEyIiwiY3R5IjoiSldUIiwicDJjIjo4MTkyLCJwMnMiOiI2RnJwQzJtWU5CaUxlVFZyIn0.xzCfJ9Cw2Pkyw8b2429bW-ejPEX1NzdMEmcvaTrb2hj2gQYi1rVUe7s3XjSBOv3pRsx4afE7FaJHLl-XHsqKMHqor0yq-1Ap.XNsjKZk0dqWyHmrsgor-iA.kwusHgta_4NhL_FYf-S79vbMnTwAwCfGa_wQfrra-XFmXNTqhX-nxXsUtFjk1qlSMveiX9Vq926OIqpismnK49Kh81DUE1ijTAvvd4M7v4dLkVkMyoHxotGx6E0i-1fAzEFz2Qfrn6ft_KqSfMTuFsHZ9-cd2oAG2NXfLSlF2kS8C6zekv51fVwzOSa3acRcQY36kC5O7NOXfhuXX77w4JhPmqxsZ9iSkj9_xmb8tBY.XBoaoRr-ksco2FEjrzz0FWgAmvZj8yW9yQswOpXBF3k";
        $this->cookie = "JSESSIONID=491B19288D0CBD39F6B5B84C96FC974B";
        $this->refreshToken = '21792b07-dc16-4876-9629-844921f3033d';
        $this->smitFitEndpoint = "https://apiv6.smit.fit/";
        $this->smitFitEndpointOld = "https://apiv2.smit.fit/";
        $this->apiKey = '9xNfBbpWQhQuhWlcOfdnN5aIkIMaeJdq';


    }


    function checkPackageExist($POST){
        
        $isDiab = ['mmb', 'advance'];
        $POST['sanklp_type'] = isset($POST['sanklp_type'])? $POST['sanklp_type']: $POST['isDiabetesPack'];
        if( in_array($POST['sanklp_type'], $isDiab) ){
            $checkPackage = $this->Wallet_model->checkAllPackages($POST);
            if(!empty($checkPackage)){
                if( $POST['sanklp_type'] == 'advance' ){
                    // if( in_array('advance', array_column($checkPackage, 'sanklp_type')) ){
                    //     $this->session->set_flashdata('error_flash', "Jeena sikho wallet already added. Please add amount in exist wallet.");
                    //     redirect($_SERVER['HTTP_REFERER']);
                    // }
                }
                $sanklpValues = array_filter(array_map(function($value) {
                    return ($value['sanklp_type'] == 'mmb') ? $value : '';
                }, $checkPackage));
                
                if ($sanklpValues) {
                    $return = end($sanklpValues);
                    // if($return['remaning_amount'] > 2000 && $POST['sanklp_type'] == 'mmb' ){
                    //     $this->session->set_flashdata('error_flash', "MMB wallet amount is gratern than 2000. You can'nt add the another mmb package");
                    //     redirect($_SERVER['HTTP_REFERER']);
                    // }else
                    if($return['pending'] > 0 && $POST['sanklp_type'] == 'mmb' ){
                        $this->session->set_flashdata('error_flash', "Please deposit your pending payment.");
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                    return $return;
                }
            }
        }
        return false;
    }

    function checkPackPendingAmount($POST){
        $sanklp_type = ['mmb', 'advance'];
        if( !in_array($POST['sanklp_type'], $sanklp_type)  ){
            $result = $this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
                           ->where(['pending > ' => 0, 'patient_id' => $POST['patient_id'] ])
                           ->where_not_in('sanklp_type', $sanklp_type)
                           ->get('patient_wallet')->num_rows();
            if( $result ){
                $this->session->set_flashdata('error_flash', "Please clear your wallet pending amount.");
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
        
        
    }


    function smitfitRefreshToken(){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => $this->smitFitEndpoint . "external/sfapi/token/refresh",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(['refreshToken' => $this->refreshToken ]),
        CURLOPT_HTTPHEADER =>  [
                'User-Agent: Shudhhi',
                'apiKey: '.$this->apiKey,
                'Content-Type: application/json'
            ],
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response, true);
        if(!empty($response['accessToken'])){
            My_model::edit(['post_id' => 'smitfitAccessToken'], 'meta', ['meta_value' => $response['accessToken'] ]);
            return $response['accessToken'];
        }
        return false;
    }

    function accessSmitfitToken(){
        $tokenDetails = My_model::findWhere('meta', ['post_id' => 'smitfitAccessToken'], false, '*');
        return $tokenDetails->meta_value??'';
    }

    function shuddhiCareProgramCurl($package, $opdDetails, $patientDetails, $walletId, $POST, $retry = 0){
        
        $token = $this->accessSmitfitToken();
        $maxRetry = 1; 
        $age = $patientDetails['age'];
        $fullName = $patientDetails['patient'];
        $name_parts = array_values(array_filter(explode(" ", $fullName)));
        $nameTitles = ['Mr', 'Mrs', 'Ms', 'Master', 'Baby'];
        $firstName = in_array($name_parts[0], $nameTitles) ? ($name_parts[1] ?? '') : $name_parts[0];
        $lastName = $name_parts[count($name_parts) - 1] ?? '';

        $doctorSmitfitId = ( isset($POST['doctor_id']) &&  !empty($POST['doctor_id'])) ? 
                $this->db->select('smitfitId, name')->where('id', $POST['doctor_id'])->get('doctor')->row_array() : [];

        $emailByHost = ($_SERVER['HTTP_HOST'] == 'admin.hiims.in')?$patientDetails['uhid']."@sudhi.user":$patientDetails['uhid']."@sudhi-test.user";

        $jsonData = [
            "mobile" => $patientDetails['contact_number'],
            "email" => $emailByHost,
            "firstName" => $firstName,
            "middleName" => "",
            "lastName" => $lastName,
            "dob" => date('d-m-Y', strtotime("-$age years", strtotime(date('d-m-Y')))),
            "gender" => strtoupper($patientDetails['gender']),
            "source" => "SHUDDHI",
            "accountType" => "CLINIC",
            "doctorId" =>  ( isset($doctorSmitfitId['smitfitId']) && !empty($doctorSmitfitId['smitfitId']) )? $doctorSmitfitId['smitfitId']: null,
            "program" => ( isset($POST['cgm']) && $POST['cgm'] == 'At_Home' )? SSDP[$package]."-H": SSDP[$package] ,
            "partnerSystemPrimaryId" => $patientDetails['uhid'],
            "partnerShortCode" => "SHUDDHI",
            "isNfcEnabled" => true,
            "addressInfo" => [
                "address1" => $patientDetails['address'],
                "city" => $patientDetails['city'],
                "country" => "INDIA",
                "state" => $patientDetails['state'],
                "pincode" => $patientDetails['pin_code'],
                "addressType" => "Onboarding",
                "landmark" => $patientDetails['area'],
                "phoneNumber" => $patientDetails['address']
            ],
            "clinicInfo" => [
                "clinicName" => $patientDetails['branch_name'],
                "clinicAddress" => $patientDetails['branch_name'],
                "clinicId" => $patientDetails['branch_id'],
                "clinicType" => "basic",
                "billingCompleted" => true
            ]
        ];


        if(!empty($jsonData['program'])){
            $ch = curl_init($this->smitFitEndpoint . "external/sfapi/participant/create");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($jsonData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'User-Agent: Shudhhi',
                'apiKey: '.$this->apiKey,
                'Authorization: Bearer '. $token,
                'Cookie: '.$this->cookie
            ]);
            $response = curl_exec($ch);
            $httpCodeCreate = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $detailsResponse = json_decode($response, true);

            $sqlInsertOrUpdate = "INSERT INTO patient_wallet_smfit_response (uhid, wallet_id, status, response) 
                                    VALUES (?, ?, ?, ?) 
                                    ON DUPLICATE KEY UPDATE 
                                    uhid = VALUES(uhid),
                                    wallet_id = VALUES(wallet_id),
                                    status = VALUES(status),
                                    response = VALUES(response)";
            $this->db->query($sqlInsertOrUpdate, [
                'uhid'      => $patientDetails['uhid'],
                'wallet_id' => $walletId??0,
                'status'    => $detailsResponse['status']??'false',
                'response'  => json_encode($detailsResponse)
            ]);

            if($httpCodeCreate != 200 || !$detailsResponse || (isset($detailsResponse['error']) && $detailsResponse['error'] == 'Unauthorized') ){
                 if($retry < $maxRetry){
                    $this->smitfitRefreshToken();
                    return $this->shuddhiCareProgramCurl($package, $opdDetails, $patientDetails, $walletId, $POST, $retry + 1);
                } else {
                    $arrayJson = [
                        'body' => $jsonData,
                        'response' => json_decode($response)
                    ];
                    $this->db->insert('meta', ['post_id' => $walletId, 'meta_key' => 'mmb', 'meta_value' => json_encode($arrayJson) ]);
                    $this->db->query($sqlInsertOrUpdate, ['uhid' => $patientDetails['uhid'], 'wallet_id' => $walletId, 'status' => 'BAD_REQUEST', 'response' => json_encode($arrayJson) ]);
                    $dataPost  = $POST + ['doctorName' => $doctorSmitfitId['name']??'NULL' ];
                    $this->mailSend(['fromMail' => 'custcare@jeenasikho.com', 'fromName' => 'Customer', 
                                        'toMail' => 'mmb@jeenasikho.co.in', 
                                        'toName' => 'Jeena Sikho',
                                        'subject' => 'New MMB Enrollment', 'body' => 'wallet/mmbTemplate.php',
                                        'data' => array_merge(json_decode($jsonData, true) , $dataPost)
                                    ]);
                    return false;
                }

            }
            $smitFit =  json_decode($response);
            $chSmit = curl_init($this->smitFitEndpoint . "external/sfapi/getAppDynamicLinkV2?partnerSystemPrimaryId={$patientDetails['uhid']}&partnerShortCode=SHUDDHI");
            curl_setopt_array($chSmit, [
                CURLOPT_HTTPHEADER => [
                    'User-Agent: Shudhhi',
                    'apiKey: '.$this->apiKey,
                    'Authorization: Bearer '. $token,
                    'Cookie: '.$this->cookie
                ],
                CURLOPT_RETURNTRANSFER => true
            ]);
    
            $response = curl_exec($chSmit);
            curl_close($chSmit);
            $responseDeepLink = json_decode($response);
        }

        $edit = ['smit_status' => $smitFit->status, 'smit_payload' => json_encode($jsonData) ];
        if( isset($responseDeepLink) && $responseDeepLink->status == 'SUCCESS' ){
            $edit = $edit + ['shortDeepLink' => $responseDeepLink->shortLink];
            $this->whatsappmessages->SendWhatsAppMessage(
                [ "type" => "template","to" => [ "91{$patientDetails['contact_number']}" ],
                  "content" => [    "template_name" => "param2", "language" => "en", 
                                    "params" => [$responseDeepLink->shortLink],
                                    "tt1" => "PID"
                                ]
                ]
            );
            // $message = "Namaskar Ji, get started with your health journey today! Click on this link to download the SmitFit app- {$responseDeepLink->shortLink}";
            // $mobile = "91{$patientDetails['contact_number']}";
            // $tempId=  1007690286755125674;
            // $sender = 'SHUDHI';
            // $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
        }
        
        $dataPost  = $POST + ['doctorName' => $doctorSmitfitId['name']??'NULL' ];
        $this->mailSend(['fromMail' => 'custcare@jeenasikho.com', 'fromName' => 'Customer', 
                            'toMail' => 'mmb@jeenasikho.co.in', 
                            'toName' => 'Jeena Sikho',
                            'subject' => 'New MMB Enrollment', 'body' => 'wallet/mmbTemplate.php',
                            'data' => array_merge(json_decode($jsonData, true) , $dataPost)
                        ]);
        My_Model::edit(['id' => $walletId ],'patient_wallet', $edit);
        return $smitFit;
    }
    
    function shuddhiSmitFitRenew($oldPackage, $package, $POST, $walletId){

        $token = $this->accessSmitfitToken();
        $ch = curl_init($this->smitFitEndpoint.'external/sfapi/participant/addSubscription');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'User-Agent: Shudhhi',
            'apiKey: '.$this->apiKey,
            'Content-Type: application/json',
            'Authorization: Bearer '.$token
        ]);

        $oldPackageCreateDate = strtotime("{$oldPackage['created_at']} +4 months");
        $programStartDate = $currentDate = strtotime('now');

        if( $oldPackageCreateDate > $currentDate ){
            $programStartDate = $oldPackageCreateDate;
        }

        $jsonData = [
            'email' => $POST['patient_id']."@sudhi.user",
            'program' => ( isset($POST['cgm']) && $POST['cgm'] == 'At_Home' )? SSDP[$package]."-H": SSDP[$package],
            'partnerSystemPrimaryId' => $oldPackage['patient_id'],
            'partnerShortCode' => 'SHUDDHI',
            'programStartDate' => date('Y-m-d', strtotime("+1 day", $programStartDate))
 
        ];
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($jsonData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        $smitFit =  json_decode($response);
        $edit = ['smit_status' => $smitFit->status, 'smit_payload' => json_encode($jsonData), 'shortDeepLink' => $oldPackage['shortDeepLink']??'' ];
        $dataPost  = $POST + ['doctorName' => 'NULL' ];
        $this->mailSend(['fromMail' => 'custcare@jeenasikho.co.in', 'fromName' => 'Customer', 
                            'toMail' => 'mmb@jeenasikho.co.in', 
                            //'toMail' => 'pankaj.php@jeenasikho.co.in', 
                            'toName' => 'Jeena Sikho',
                            'subject' => 'Renew MMB Enrollment', 'body' => 'wallet/mmbTemplate.php',
                            'data' => array_merge(json_decode($jsonData, true) , $dataPost)
                        ]);
        My_Model::edit(['id' => $walletId ],'patient_wallet', $edit);
        return $smitFit;
    }

    function smitFitTryToPushDetails($GET){

        $token = $this->accessSmitfitToken();

        $jsonData =  My_Model::findWhere('patient_wallet', ['id' => $GET['wallet_id'] ], false, ['smit_payload', 'patient_id']);
        $ch = curl_init($this->smitFitEndpoint."external/sfapi/participant/create");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData->smit_payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'User-Agent: Shudhhi',
            'apiKey: '.$this->apiKey,
            'Content-Type: application/json',
            'Authorization: Bearer '. $token,
            'Cookie: '.$this->cookie
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $smitFit = json_decode($response);
        
        $chSmit = curl_init($this->smitFitEndpoint."external/sfapi/getAppDynamicLinkV2?
                            partnerSystemPrimaryId={$jsonData->patient_id}&partnerShortCode=SHUDDHI");
        curl_setopt($chSmit, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($chSmit, CURLOPT_HTTPHEADER, [
            'User-Agent: Shudhhi',
            'apiKey: '.$this->apiKey,
            'Content-Type: application/json',
            'Authorization: Bearer '. _allSession('smitFitToken'),
            'Cookie: '.$this->cookie
        ]);
        $responseDeepLink = curl_exec($chSmit);
        curl_close($chSmit);
        $edit = ['smit_status' => $smitFit->status, 'smit_payload' => $jsonData->smit_payload ];
        if( isset($responseDeepLink) && $responseDeepLink->status == 'SUCCESS' ){
            $edit = $edit + ['shortDeepLink' => $responseDeepLink->shortLink];
            $smitPay = json_encode($jsonData->smit_payload);
            $this->whatsappmessages->SendWhatsAppMessage(
                [ "type" => "template","to" => [$smitPay->contact_number],
                  "content" => [    "template_name" => "param2", "language" => "en", 
                                    "params" => [$responseDeepLink->shortLink],
                                    "tt1" => "PID"
                                ]
                ]
            );
            // $message = "Namaskar Ji, get started with your health journey today! Click on this link to download the SmitFit app- {$responseDeepLink->shortLink}";
            // $mobile = $smitPay->contact_number;
            // $tempId=  1007690286755125674;
            // $sender = 'SHUDHI';
            // $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

        }
        return My_Model::edit(['id' => $GET['wallet_id'] ],'patient_wallet', $edit);    
    }
    

    function getQty($selectedServices, $serviceId){
        $qty = 0;
        foreach($selectedServices as $value){
            if($value['prodcode'] == $serviceId){
                $qty = $value['qty'];
            }
        }
        return $qty;
    }

    function calculateMedicine($selectedMedicines, $POST){
        $package = $this->Wallet_model->getPackageByUhid(['patient_id' => $POST['patient_uhid'], 'patient_wallet.status' => 1, 'patient_wallet.id' => decrypt($POST['wallet_id'])  ],
                'patient_wallet.remaning_amount, patient_wallet.pending, patient_wallet_package.*');
        $ids = array_column($selectedMedicines, 'medicine_id');
        $medicine = My_Model::findWhereIn('crm_master_products','id',$ids );
        $idQuantityMap = array_column($selectedMedicines, 'quantity', 'medicine_id');
        $amount = 0;
        foreach($medicine as $items){
            $amount += ($items->cost * $idQuantityMap[$items->id]);
        }
        $discount = ($amount * $package->discount/100);
        $totalAmount = ($amount - $discount);
        if( $package->pending > 0 ){
            $amountHold = (( $package->amount * 20/100) * 20/100);
            if( ( $package->remaning_amount - $totalAmount) < $amountHold ){
                $upto = $package->remaning_amount - $amountHold;
                _setAlert('error_flash', "You have insufficient balance in your wallet for this order. Kindly deposit the remaining balance or you can take the medicine upto Rs.{$upto}", 1);
            }
        }elseif( $totalAmount > $package->remaning_amount ){
            $walletWithOutDis = ($package->remaning_amount/(1 - $package->discount/100));
            $discount = $walletWithOutDis - $package->remaning_amount;
            $totalAmount = $amount - $discount;
            //_setAlert('error_flash', "You can create order equal or less than Rs.{$package->remaning_amount}", 1);
        }
        
        $strtotime = time();

        $payment = [];
        if( isset($POST['payment']) && $POST['payment'] ){
            $payment[] = [ 'payment_mode' => 'wallet', 'payment_method' => 'wallet', 'transaction_id' => "wallet_{$strtotime}",'amount' => $package->remaning_amount, 'transaction_date' => date('Y-m-d H:i:s'), 'payment_remark' => '' ];
            $payment[] = [ 'payment_mode' => $POST['payment']['payment_mode'][0], 
                            'payment_method' => $POST['payment']['payment_method'][0], 
                            'transaction_id' => $POST['payment']['transaction_id'][0],
                            'amount' => $POST['payment']['amount'][0], 
                            'transaction_date' => $POST['payment']['transaction_date'][0], 
                            'payment_remark' => $POST['payment']['payment_remark'][0] ];
        }
        $return = [
            'discount' => $discount, 'delivery_charges' => $POST['delivery_charges'], 
            'transactionid' => "wallet_{$strtotime}", 'payment_mode' => 'wallet',
            'payment_method' => 'wallet', 'payment_date' => date('Y-m-d H:i:s'),
            'recieve_amount' => $totalAmount, 'due_amount' => 0, 'advance_amount' => $totalAmount,
            'order_price' => $totalAmount, 'discount_approved_by' => 'Wallet Discount', 'wallet_id' => decrypt($POST['wallet_id'])
        ] + ['payment' => json_encode($payment)];
        return $return;
    }

    function fetchAndCreateOptions($table, $column, $condition) {
        $data = My_Model::findWhere($table, [$column => $_GET['id']], true, '', ['name', 'ASC']);
        $this->createdOptions($data, $_GET['selected'], $condition);
    }

    function diabetesService($walletData, $opdDetails, $prodcode = 'MMB-01-00'){

        $walletData = (array) $walletData;

        $selectedServices = [ ['qty' => 1, 'prodcode' => $prodcode ] ];
        $madhuServices = $this->Wallet_model->getMadhuService($selectedServices);

        if( empty($madhuServices) ){
            _setAlert('error_flash', 'Service does not exist or inactive.');
        }
        
        $addServices = [];
        foreach($madhuServices as $value){
            $numberOfService = $this->getQty($selectedServices, $value->prodcode);
            if( $numberOfService > 0 ){
                for ($i=0; $i < $numberOfService; $i++) { 
                    $addServices[] = [
                        'doctor_id' => $walletData['doctor_id'], 'service_category' => 'SERVICE',
                        'service_subcategory' => 'Panchakarma', 'service_id' => $value->id,
                        'time_slot' => date('Y-m-d', strtotime('+3 day')), 'added_by' => $this->session->userdata('id'),
                        'group_id' => $this->session->userdata('group_id'), 'patient_id' => $opdDetails->id,
                        'uhid' => $walletData['patient_id'], 'branch_id' => $this->session->userdata('branch_id'),
                        'status' => 'completed', 'patient_type' => 'opd', 'product_id' => $value->product_id,
                        'service_name' => $value->name, 'service_price' => $value->price,
                        'prodcode' => $value->prodcode, 'hsn_code' => $value->hsn_code
                    ];        
                }
            }
        }
        if($addServices){
            My_Model::addInArray('patient_services', $addServices);
        }
    }

    function smitFitUploadDoc($data, $POST, $path){
        $token = $this->accessSmitfitToken();
        $session = $this->session->userdata();
        $timestamp = strtotime(date('Y-m-d H:i:s'));
        $isoDate = gmdate('Y-m-d\TH:i:s', $timestamp) . '.000Z';
        $reportSave = '{
            "reportSave": [
                    {
                        "description": "'.$POST['description'].'",
                        "fileType": ["'.$POST['fileType'].'"],
                        "fileName": "'.$data['file_name'].'",
                        "uploadedByName": "shuddhi admin",
                        "uploadedBy": "660e96e743bb7a0dd7d78305",
                        "uploadedAt": "'.$isoDate.'",
                        "updatedBy": "607e37315adde01b1ee8a942",
                        "updatedAt": "'.$isoDate.'",
                        "userAccess": false,
                        "fileDate": "'.$isoDate.'",
                        "accesses":[{
                        "":""
                        }]
                    }
                ]
            }';

        $curl = curl_init();
        
        curl_setopt_array($curl, array(
        CURLOPT_URL => $this->smitFitEndpoint."external/sfapi/report/save/v2/SHUDDHI/{$POST['uhid']}",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array('file'=> new CURLFILE(base_url("{$path}/{$data['file_name']}")),'data' => $reportSave  ),
        CURLOPT_HTTPHEADER => array(
            'User-Agent: Shudhhi',
            'apiKey: '.$this->apiKey,
            'Authorization: Bearer '. $token,
            'Cookie: '.$this->cookie
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        
        return [ "response" => $response, 
                 "reportSave" => $reportSave ];


    }

    function autoGenerateService($walletServiceData, $opdDetails, $patientDetails){
        $SESSION = $this->session->userdata();

        $payment_mode    = "wallet";
        $payment_method  = "wallet"; 
        $transaction_id  = "wallet_".time(); 
        $transation_date = date('Y-m-d h:i:s');
        $payment_remark  = "Paid by wallet"; 
        $order_date      = date('Y-m-d h:i:s');

        $patientDiscount = $this->Discount_approval_model->get_opd_patient_product_service_discount($opdDetails->id);
        $PatientServices = $this->Therapy_model->get_opd_patient_service_list($opdDetails->id);

        if(!empty($PatientServices)){
            $totalServicesPrice=0;
            $totalQty=0;
            $orderArr1=array();
            foreach($PatientServices as $Service){
                $serviceTotal=$Service['total']*$Service['service_price'];
                $totalServicesPrice = $totalServicesPrice + $serviceTotal;
                $totalQty += $Service['total'];
                $orderArr2 = [ 'producT_ID' => $Service['product_id'], 'quantity' => $Service['total'], 'barcode'=>'' ];
                $orderArray[]=array_merge($orderArr1, $orderArr2);
            }
            
            $totalDiscountPrice = $disPercentage=0;
            if(!empty($patientDiscount)){
                if($patientDiscount['discount_percentage']){
                    $disPercentage = $patientDiscount['discount_percentage'];
                    $totalDiscountPrice= $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
                }else{
                    $disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;
                    $totalDiscountPrice=$patientDiscount['discount_fixed'];
                }
            }

            $totalPayable = $totalServicesPrice-$totalDiscountPrice;
            $totalPayable = $this->Order_model->number_decimal_format($totalPayable);
            $lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
            $newSerialNo  = sprintf("%05d", $lastSerialNo['serial_no']+1);

            $invoice = [
                'patient_id' => $patientDetails['id'],
                'branch_id' => $patientDetails['branch_id'],
                'uhid' => $patientDetails['uhid'],
                'patient_name' => $patientDetails['patient'],
                'patient_location' => $patientDetails['state'],
                'patient_address' => $patientDetails['address'],
                'billing_location' => $patientDetails['address'],
                'company_initials' => 'JS',
                'year' => date('Y'),
                'month' => date('m'),
                'serial_no' => $newSerialNo,
                'payment_type' => 'service',
                'payment_status' => 'paid',
                'added_by' => $this->session->userdata('id'),
                'amount_with_tax' => $totalPayable,
                'amount_without_tax' => $totalPayable,
                'patient_type' => 'opd',
                'created' => $order_date . ' ' . date('H:i:s')
            ];

            $invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
            if($invoiceID){
                $pmParams = [ 'invoice_id' => $invoiceID ];
                if($totalDiscountPrice>0){
                    $this->Discount_approval_model->opd_service_discount_update($opdDetails->id,$pmParams);
                }else{
                    $discountNotApproved = $this->Discount_approval_model->get_patient_pending_discount($opdDetails->id,'service','opd');
                    if(!empty($discountNotApproved)){
                        $pmParams = $pmParams + [ 'status'=>'expired' ];
                        $this->Discount_approval_model->patient_pending_discount_update($opdDetails->id,'service','opd',$pmParams);
                    }
                }

                $kansoftBranchId=$patientDetails['api_branch_id'];
                
                $order = [
                    'branch_id' => $patientDetails['branch_id'],
                    'patient_uhid' => $patientDetails['uhid'],
                    'contact_no' => $patientDetails['contact_number'],
                    'customer_name' => $patientDetails['patient'],
                    'email_address' => $patientDetails['email_address'],
                    'address' => $patientDetails['address'],
                    'dob' => '',
                    'state' => $patientDetails['state'],
                    'district' => $patientDetails['city'],
                    'tehsil' => $patientDetails['tehsil'],
                    'area' => $patientDetails['area'],
                    'pin_code' => $patientDetails['pin_code'],
                    'area_id' => $patientDetails['area_id'],
                    'gender' => $patientDetails['gender'],
                    'age' => $patientDetails['age'],
                    'discount' => $totalDiscountPrice,
                    'quantity' => $totalQty,
                    'delivery_charges' => 0.0,
                    'order_price' => $totalPayable,
                    'recieved_amount' => $totalPayable,
                    'transactionid' => $transaction_id,
                    'payment_mode' => $payment_mode,
                    'payment_method' => $payment_method,
                    'payment_date' => $transation_date,
                    'warehouse_id' => $kansoftBranchId,
                    'order_scheme' => serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable))),
                    'order_detail' => serialize($orderArray),
                    'order_type' => 'retail',
                    'patient_type' => $patientDetails['patient_panel'],
                    'doctor_id' => $patientDetails['doctor_id'],
                    'added_by' => $SESSION['id'],
                    'group_id' => $SESSION['group_id'],
                    'created_at' => $order_date . ' ' . date('H:i:s'),
                    'patient_admit_type' => 'opd',
                    'sell_type' => 'service',
                    'crone' => 'no',
                    'payment' => json_encode([
                        'payment_mode'    => $payment_mode,
                        'payment_method'  => $payment_method,
                        'transaction_id'  => $transaction_id,
                        'transation_date' => $transation_date,
                        'payment_remark'  => $payment_remark,
                        'order_date'      => $order_date
                    ])
                ];

                $orderId = $this->Order_model->add_retail_order($order);
                if($orderId>0){
                    $OrderDate = $order_date.' '.date('H:m:s');
                    $invParams = ['order_id' => $orderId];
                    $this->Patient_invoices_model->update_invoice($invoiceID,$invParams);
                    
                    $orderProductArr = [];
                    foreach($PatientServices as $Service){
                        $ordParam=array('patient_id'=>$opdDetails->id,'product_id'=>$Service['product_id'],'invoice_id'=>$invoiceID,'order_id'=>$orderId);
                        $this->Therapy_model->update_patietn_service_order($ordParam);
                        for($i=1;$i<=$Service['total'];$i++){
                            $discount=($Service['service_price'] * $disPercentage) / 100;
                            $totalPrice=$Service['service_price'] - $discount;
                            $productDiscount=round($discount, 2);
                            $ProductPrice=round($totalPrice, 2);
                            $totalGST=0;

                            if($Service['gst_rate']){
                                $totalGST= number_format($Service['service_price']-($Service['service_price']*(100/(100+$Service['gst_rate']))),2);
                            }

                            $orderProductArr2 = [
                                'order_id' => $orderId,
                                'product_id' => $Service['product_id'],
                                'medicine_id' => $Service['id'],
                                'medicine_name' => $Service['service_name'],
                                'quantity' => 1,
                                'barcode' => '',
                                'unit_price' => $Service['service_price'],
                                'price' => $Service['service_price'],
                                'discount' => $productDiscount,
                                'final_price' => $ProductPrice,
                                'prodcode' => $Service['prodcode'],
                                'hsn_code' => $Service['hsn_code'],
                                'gst_rate' => $Service['gst_rate'],
                                's_tax' => $Service['s_tax'],
                                'c_tax' => $Service['c_tax'],
                                'gst_price' => $totalGST,
                                'created_at' => $OrderDate
                            ];
                            
                            $productArray[] = array_merge($orderProductArr, $orderProductArr2);
                        }
                    }

                    if(count($productArray)>0){
                        $this->Order_model->add_order_product($productArray);
                        $pushOrder = [
                            "SALE_ID" => $orderId,
                            "H_AGENT_ID" => "0",
                            "Contact_No" => $patientDetails['contact_number'],
                            "PatientId" => $patientDetails['uhid'],
                            "Customer_FName" => $patientDetails['patient'],
                            "Address" => $patientDetails['address'],
                            "AREA_ID" => $patientDetails['area_id'],
                            "Gender" => $patientDetails['gender']=="Male" ? 'M' : 'F',
                            "DISCOUNT" => $totalDiscountPrice,
                            "DELIVERY_CHARGES" => 0.0,
                            "ORDER_PRICE" => $totalPayable,
                            "ORDER_DATE" => $order_date,
                            "Warehouse_id" => $kansoftBranchId,
                            "patientType"=>'O',
                            "orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)),
                            "orderProducts" => $orderArray,
                        ];
                        //$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);
                        //$getRetail = $this->Warehouse_api_model->pushretailorder($pushOrder);
                        $pushOrderData=json_encode($pushOrder);
                        if(true){
                            $retailOrderStatus = [
                                'payload_data' => $pushOrderData,
                                'reponse_message' => "Successfully saved",
                                'response_id' => 0,
                                'status' => 1,
                                'delivery_status' => 'delivered'
                            ];
                            $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
                        }
                        return ['lastInvoiceId' => $invoiceID, 'lastOrderId' => $orderId, 'orderPrice' => $totalPayable];
                    }
                }
            }
        }
    }

    function sendBalanceToAnotherPack($GET){
        $walletId = decrypt($GET['id']);
        $from = My_model::findWhere('patient_wallet', ['id' => $walletId ], false);

        if( $from && $from->remaning_amount < 2000 || _allSession('id') == 509  ){
            $to = $this->db->select('patient_wallet.*, patient_wallet_package.type')
                    ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
                    ->where(['patient_id' => $from->patient_id, 'patient_wallet.id !=' => $from->id  ])
                    ->get('patient_wallet')->result();
            if( $to ){
                $list  = "<div class='container packageSelfList'>";
                    $list .= "<table class='table'>";
                    $list .= "<thead><th>Package</th><th>Amount</th><th>Add</th><th>Total</th></thead>";
                    foreach($to as $value){
                        $total = $from->remaning_amount + $value->remaning_amount;
                        $fromAmount = encrypt($from->remaning_amount);
                        $toAmount = encrypt($value->remaning_amount);
                        $list .= "<tr>
                                    <td>
                                        <div class='packageTransferName'>
                                            <input type='hidden' name='transfer_from' value='{$walletId}'>
                                            <input type='checkbox' name='transfer_to' id='{$value->id}' value='{$value->id}' class='mr-1 mt-1 packageSelfType'>
                                            <input type='hidden' name='from_amount' value='{$fromAmount}'>
                                            <input type='hidden' name='to_amount' value='{$toAmount}'>
                                            <input type='hidden' name='uhid' value='{$value->patient_id}'>
                                            <label for='{$value->id}'>{$value->type}</label>
                                        </div>
                                    </td>
                                    <td>{$value->remaning_amount}</td>
                                    <td>{$from->remaning_amount}</td>
                                    <td>{$total}</td>
                                </tr>";
                    }
                    $list .= "</table>";
                $list  .= "</div>";
                return ['html' => $list ];
            }

            $list = '<div class="alert alert-danger" role="alert">To contiune this you have to add another package</div>';
            return ['html' => $list ];
            
        }

        $list = '<div class="alert alert-danger" role="alert">You can not transfer this amount. Your limit must be less than 2000.</div>';
        return ['html' => $list ];
    }

    function addSelfTransferDetails($POST){
        try{
            if( !isset($POST['transfer_to']) || !isset($POST['transfer_from']) ){
                redirect($_SERVER['HTTP_REFERER']);
            }
            $session = $this->session->userdata();
            $this->db->trans_begin();
            My_model::edit(['id' => $POST['transfer_from'] ], 'patient_wallet', ['status' => 0, 'remaning_amount' => 0, 'pending' => 0]);
            My_model::edit(['id' => $POST['transfer_to'] ], 'patient_wallet', 
                            ['remaning_amount' => (decrypt($POST['to_amount']) + decrypt($POST['from_amount'])) ]);
            My_model::add('wallet_self_transfer', [
                'transfer_from' => 	$POST['transfer_from'],
                'transfer_to'	=> $POST['transfer_to'],
                'amount'		=> decrypt($POST['from_amount']),
                'uhid'	        => $POST['uhid'],
                'added_by'	    => $session['id']
            ]);
            My_model::add('patient_wallet_installment', [
                'branch_id' => 	getBranch(),
                'added_by '	=> $session['id'],
                'uhid'		=> $POST['uhid'],
                'wallet_id'	 => $POST['transfer_to'],
                'deposit'	    => decrypt($POST['from_amount']),
                'payment_method' => '',
                'remark'         => 'Self transfer wallet'
            ]);
            $this->db->trans_commit();
            $this->session->set_flashdata('success_flash', 'Amount added successfully');
            redirect($_SERVER['HTTP_REFERER']);
        }catch(Exception $e){
            $this->db->trans_rollback();
            $this->session->set_flashdata('error_flash', $e->getMessage());
            redirect($_SERVER['HTTP_REFERER']);
        }
        
    }
    


  function testmail(){
        $this->mailSend(['fromMail' => 'custcare@jeenasikho.com', 'fromName' => 'Customer',
            'toMail' => 'mmb@jeenasikho.co.in',
            //'toMail' => 'pankaj.php@jeenasikho.com',
            'toName' => 'Jeena Sikho',
            'subject' => 'New MMB Enrollment', 'body' => 'wallet/mmbTemplate.php',
            'data' => array_merge(json_decode($jsonData, true) , $dataPost)
        ]);
    }

    function mailSend($details){
        $this->load->library('PHPMailerLoad');
        extract($details);
        $mail = $this->phpmailerload->load();
        try {
            $body = $this->load->view($body, $data, TRUE);
            $mail->isSMTP();     
    		$mail->Host       = 'mail.jeenasikho.co.in';
    		$mail->SMTPAuth   = true;
    		$mail->AuthType = 'LOGIN'; 
    		$mail->Username   = 'hiims.reporting@jeenasikho.com';
    		$mail->Password   = 'H!!ms@8888';          
    		$mail->SMTPSecure = 'tls';
    		$mail->Port       = 587;   
    		$mail->SMTPOptions = array(
                 'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            $mail->setFrom($fromMail, $fromName);
            $mail->addAddress($toMail, $toName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            return $mail->send();
            
        }catch (Exception $e) {
            echo 'Message could not be sent. Mailer Error: ', $mail->ErrorInfo;
            //die;
        }
    }

    function validateIncrease(){
        if( $_SERVER['REQUEST_METHOD'] == 'POST' ){
            $POST = $_POST;
            $expire = date('Y-m-d', strtotime($_POST['validate']));
            My_model::edit(['id' => $POST['wallet_id']], 'patient_wallet', ['expire' => $expire, 'status' => 1 ]);
            _setAlert('success_flash', 'Expire Date update successfuly', 1);

        }else if( $_SERVER['REQUEST_METHOD'] == 'GET' ){
            $data['id'] = $_GET['id'];
            $this->load->view('wallet/modal/validateIncrease', $data);
        }
    }

    function packageList($GET){
        $back  = $GET['back'];
        $paramsArray = [];
        $decodedString = urldecode($back);
        $queryString = parse_url($decodedString, PHP_URL_PATH); 
        parse_str($queryString, $paramsArray);
        $uhid           = $paramsArray['uid'];

        $backUrl = urldecode($back);
        $path = parse_url($backUrl, PHP_URL_PATH);
        // /admin/patient/details/132397
        $segments = explode('/', trim($path, '/'));
        // ['admin', 'patient', 'details', '132397']
        $module = $segments[1] ?? '';
        $appointment_id = end($segments);
        $patient_type = ($module === 'patient') ? 'ipd' : 'opd';
        
        $result = $this->Wallet_model->getPatientPackageDatatable($GET);
        $data = [];
        $validateIncrease = [111, 509, 1086, 1094, 1092, 1106, 2017];
        if ($result) {
            $advanceWallet = array_values(array_filter($result['data'], function($items){
                return $items->sanklp_type == 'advance';
            }));
            if(count($advanceWallet) > 1){
                usort($advanceWallet, function($a, $b){
                    return $b->pwid <=> $a->pwid;
                });
            }
            
            foreach ($result['data'] as $value) {
                
                $totalAmount = ($value->min > 0)? $value->totalPackageAmount/(1-$value->discount / 100): $value->totalamount;
                $sendLink = base_url('wallet/resendDeepLink?wallet=').encrypt($value->id);
                $walletId = encrypt($value->id);
                $classStatus = alertColors($value, 'success', 'danger');
                $textStatus = alertColors($value, 'Active', 'Inactive');
                $discountAmount = ($value->pwrm * $value->discount / 100);

                $pushAgain = ( in_array($value->sanklp_type, ['mmb', 'mmb-non']))?"<a href='javscript:;' class='dropdown-item'>Push Again</a>":'';

                //$totalAmount = $value->totalamount?$value->totalamount:$value->offamt;
                $data[] = [
                    $value->status ? "<input type='checkbox' class='form-control walletPackageCheck' value='{$walletId}' style='cursor: pointer;' />" : '',
                    "#{$value->id}",
                    "<span class='badge border-less badge-{$classStatus}'>{$textStatus}</span>",
                    $value->type,
                    india_money_format($totalAmount),
                    ($value->benefit > 0)?$value->benefit:$value->discount,
                    india_money_format($value->totalPackageAmount),
                    // (!$value->pwrm || !$value->status) ? india_money_format(0) : 
                    //     ($value->pending > 0 ? india_money_format($discountAmount) : india_money_format($value->pwrm + $discountAmount)),
                    //india_money_format($value->pwrm/ (1-$value->discount/100)),
                    india_money_format($value->pwrm),
                    india_money_format($value->pending),
                    date('Y-m-d H:i', strtotime($value->pwcreatedat)),
                    //dateTimeFormat($value->pwcreatedat),
                    "{$value->userName} ({$value->branchName})",
                     ($value->pwp_id == 20) 
                        ? ((!$value->refundId) 
                            ? '<span class="badge border-less badge-success">Yes</span>' 
                            : '<span class="badge border-less badge-danger">No</span>') 
                        : '<span class="badge border-less badge-danger">No</span>',
                    "<div class='btn-group dropleft'>
                        <button class='btn btn-secondary walletActionellipsis ellipsisButton' type='button' id='dropdownMenuButton' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                            <i class='fa fa-ellipsis-v'></i>
                        </button>
                        <div class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
                            " . ($value->pending > 0 ? "
                            <a href='javascript:;' class='customPopup dropdown-item' data-url='wallet/depositView' data-id='{$value->id}' data-uhid='{$uhid}' data-appointment_id='{$appointment_id}' data-patient_type='{$patient_type}'>Installment</a>" : "") . "
                            <a href='javascript:;' data-id='{$value->id}' data-url='wallet/view' class='customPopup dropdown-item'>View</a>
                            " . ($value->campaign ? "
                            <a href='javascript:;' data-id='{$value->id}' data-url='wallet/edit' class='customPopup dropdown-item' title='view'>Campaign</a>" : "") 
                            . (($value->isDiabetesPack)? "<a href='{$sendLink}'  class='customPopup dropdown-item' title='view'>Send Link</a>" : "")
                            . 

                            (($value->sanklp_type == 'advance' && !$value->refundId )? "<a href='javascript:;' data-id='{$value->id}_{$appointment_id}' data-patient_type='{$patient_type}' data-url='wallet/AdvanceAmountView' class='customPopup dropdown-item' title='view'>Add Amount</a>": '')

                            // (($value->sanklp_type == 'advance' && !$value->refundId && (isset($advanceWallet[0]->pwid) && $advanceWallet[0]->pwid == $value->pwid ) )? "<a href='javascript:;' data-id='{$value->id}_{$appointment_id}' data-patient_type='{$patient_type}' data-url='wallet/AdvanceAmountView' class='customPopup dropdown-item' title='view'>Add Amount</a>" : "")
                            .

                            (!in_array($value->patient_type, ['NORMAL']) && ( in_array(_allSession('group_id'), [34]) || in_array(_allSession('id'), ['2130']) )? "<a href='javascript:;' data-id='{$value->id}' data-url='wallet/releasePanelAmount' class='customPopup dropdown-item' title='Release Amount'>Release Amount</a>" : "")

                            .
                            (( in_array(_allSession('id'), $validateIncrease ) && $value->pwrm > 0)? "<a href='javascript:;' data-id='{$value->id}' data-url='wallet/validateIncrease' class='customPopup dropdown-item' title='Validate Increase'>Validate</a>" : "").
                            
                            $pushAgain
                            .
                            "
                            <span>
                                <form action='" . base_url('wallet/ShuddhiSankalp') . "' method='get' target='_blank'>
                                    <input type='hidden' value='{$value->id}' name='id'>
                                    <a href='javascript:;' class='printPackageSlip dropdown-item'>Consolidated Receipt</a>
                                </form>
                            </span>
                        </div>
                    </div>",
                    $value->isReaderReturn
                ];
            }
        }

        $patient = new stdClass();
        $patient->patient = (isset($result['data'][0]->patient_name))? $result['data'][0]->patient_name: '';

        $result['name'] = $patient;
        $result['data'] = $data;
        return $result;

    }

    function refundList($GET){
        $result = $this->Wallet_model->getPatientRefundDatatable($GET);
        
        $data = [];
        if ($result) {
            foreach ($result['data'] as $value) {
                $status = $text = "";
                if( $value->status == 1 ){
                    $badgeStyle = "info";
                    $text = "Approved";
                }elseif($value->status == 2){
                    $badgeStyle = "success";
                    $text = "Refund";
                }elseif($value->status == 3){
                    $badgeStyle = "danger";
                    $text = "Cancel";
                }
                else{
                    $badgeStyle = "danger";
                    $text = "Processing";
                }
                
                $data[] = [
                    $value->patient_wallet_id,
                    $value->requestName,
                    $value->approvedName??'N/A',
                    "<span class='badge border-less badge-{$badgeStyle}'>{$text}</span>",
                    india_money_format($value->refund_amount),
                    ucfirst($value->reason),
                    ucfirst($value->payment_method),
                    ($value->bank_name)?ucfirst($value->bank_name):'N/A',
                    ($value->bank_account)?ucfirst($value->bank_account):'N/A',
                    ($value->bank_ifsc)?ucfirst($value->bank_ifsc):'N/A',
                    date('d M Y', strtotime($value->created_at))  
                ];
                
            }
        }

        $result['data'] = $data;
        return $result;

    }

    function orderList($GET){
        $result = $this->Wallet_model->getOrderListDatatable($GET);
        $data = [];
        if ($result['data']) {
            foreach ($result['data'] as $key => $parentValue) {
                $href = base_url("admin/orders/details/{$parentValue['parent']['order_id']}");
                $target = "_blank";
                if ( $GET['access'] ) {
                    $orderId = encrypt($parentValue['parent']['order_id']);
                    $back = urlencode($GET['back']);
                    $href = "wallet/orderView?order={$orderId}&back={$back}";
                    $target = "";
                }
                
                $countChild = count($parentValue['child']);
                
                $refundButton = "<a href='javascript:;' class='action-icon mr-1' title='Refund' count-child= '{$countChild}' ><i class='fa fa-first-order' aria-hidden='true'></i></a>";
                if( in_array(_allSession('id'), [1094, 509])){
                    $refundButton = "<a href='javascript:;' orderid='{$parentValue['parent']['order_id']}' class='action-icon returnByDeveloper mr-1' title='Refund' count-child= '{$countChild}' ><i class='fa fa-undo' aria-hidden='true'></i></a>";
                    
                }

                $data[] = [
                        $refundButton??'',
                        "<a target='{$target}' href='{$href}'> #{$parentValue['parent']['order_id']}</a>",
                        ucfirst($parentValue['parent']['sell_type']) ?? 'N/A',
                        "","","","","","","","","",""
                ];

                foreach($parentValue['child'] as $value){
                    $data[] = [
                                "","","",
                                "#{$value->patient_wallet_id}",
                                $value->full_deduction ? 'Full Deduction in wallet' : 'Some payment another method',
                                india_money_format($value->before_discount_ammount),
                                india_money_format($value->after_discount_amount),
                                india_money_format($value->before_discount_ammount - $value->after_discount_amount),
                                $value->outstandingMethod ?? 'N/A',
                                $value->outstandingAmount ?? '0',
                                date('d M Y', strtotime($value->created_at)),
                                $value->transaction? 'Credit (Refund)' : 'Debit',
                                date('d M', strtotime($value->created_at))
                                
                    ];
                }
            }
        }


        $result['data'] = $data;
        return $result;

    }

        // Extrnal Hit By Postman

    function repushCreateByPostman(){
        $token = $this->smitfitRefreshToken();
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);
        $ch = curl_init($this->smitFitEndpoint . "external/sfapi/participant/create");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'User-Agent: Shudhhi',
                'apiKey: '.$this->apiKey,
                'Authorization: Bearer '. $token,
                'Cookie: '.$this->cookie
            ]);
            $response = curl_exec($ch);
            $httpCodeCreate = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            pre($response);
            exit();
    }

    function repushRenewByPostman(){
        $token = $this->smitfitRefreshToken();
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);

        //example
        //{"email":"JSVC1322024@sudhi.user","program":"SHUDDHI-DC-NCGM","partnerSystemPrimaryId":"JSVC1322024","partnerShortCode":"SHUDDHI","programStartDate":"2025-12-30"}

        $ch = curl_init($this->smitFitEndpoint.'external/sfapi/participant/addSubscription');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'User-Agent: Shudhhi',
            'apiKey: '.$this->apiKey,
            'Content-Type: application/json',
            'Authorization: Bearer '.$this->bearer
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        pre($response);
        exit();
    }

    function releasePanelAmount(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $releaseAmount = (float) ($_POST['release_amount'] ?? 0);
            $wallet = $this->db->select('remaning_amount, patient_id')
                ->where('id', $_POST['id'])
                ->get('patient_wallet')->row();

            $remainingAmount = (float) ($wallet->remaning_amount ?? 0);

            if ($releaseAmount <= 0) {
                _setAlert('error_flash', 'Amount should be greater than zero.', 1);
            } elseif ($releaseAmount > $remainingAmount) {
                _setAlert('error_flash', 'Amount is greater than wallet remaining amount.', 1);
            }
            $this->db->insert('patient_wallet_panel', [
                'uhid'      => $wallet->patient_id,
                'wallet_id' => $_POST['id'],
                'branch_id' => getBranch(),
                'release_amount' => $releaseAmount,
                'added_by' => _allSession('id')
            ]);
            _setAlert('success_flash', 'Release Amount successfully added.', 1);
        
        }

        if (!empty($_GET['id'])) {
            $data['GET'] = $_GET;
            $data['wallet'] = $this->db->select('remaning_amount')
                ->where('id', $_GET['id'])
                ->get('patient_wallet')->row();

            $this->load->view('wallet/modal/releasePanelAmount', $data);
        }
    }
}