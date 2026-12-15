<?php 

/**  

* @property My_Model $My_Model
* @property Session $session
* @property Input $input
* @property Wallet_model $Wallet_model

*/

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require APPPATH . "/controllers/WalletProcessor.php";
class Wallet extends WalletProcessor{ 

    public $jsonFile;
    function __construct(){
        parent::__construct();
        $this->load->helper('datatable_helper');
        $this->load->model('Arogya_model');
        $this->load->model('Warehouse_api_model');
        $this->jsonFile =  APPPATH . 'logs/';
    }

    function index(){
        
        if( empty($this->input->get('uid')) ){
            show_404();
        }

        if(!isset($_GET['aria-page']) || !$_GET['aria-page'] ){
            $_GET['aria-page'] = 'swdeshi-health-card'; 
        }


        if($_GET['aria-page'] == 'swdeshi-health-card' ){
            $this->swdeshiCard();
        }else{
            $this->walletAriaPage();
            
        }
    }

    function walletAriaPage(){
        
        $loginBranch = $this->session->userdata('login_branch');
        $data['requiredFields'] = [];
        $data['patientPackage']  = $this->Wallet_model->getPatientPackage($this->input->get('uid'));
        __checkAndUpdateWallet($data['patientPackage'], 'walletAmountUpdateByWalletView');

        $advanceTypes = array_filter($data['patientPackage'], function($item) {
                return $item->sanklp_type == 'advance' && !$item->isRefund;
        }); 

        

        $condition = ($advanceTypes)? true: false;

        $package = jsonCache($this->jsonFile."wallet_package_list.json", function() {
            return My_Model::fetchAll('patient_wallet_package', ['activeStatus' => 1], ["*"], ['sort', 'asc']);
        });

        $data['package'] = array_filter($package, function($row) use ($condition) {
            return !($condition && $row->sanklp_type == 'advance');
        });

        $packageList = $this->packageList(['uhid' => $this->input->get('uid'),  'back' => urlencode($_GET['back']), 'start' => 0, 'length' => 20, 'draw' => 0 ]);

        $refundList = $this->refundList(['uhid' => $this->input->get('uid'),  'back' => urlencode($_GET['back']), 'start' => 0, 'length' => 20, 'draw' => 0 ]);

        $data['packageList'] = $packageList['data'];
        $data['name'] = $this->My_Model->fetchOne('registration', ['uhid' => $this->input->get('uid')], 'patient, contact_number, patient_type');
        $data['refundList'] = $refundList['data'];

        
        $data['release'] = (!in_array($data['name']->patient_type, ['NORMAL']))? (($advanceTypes)? $this->Wallet_model->releaseAmountList(['wallet_id' => $advanceTypes[0]->pwid??0 ]): []) : [];
        
        $data['doctors'] = $this->Doctor_model->get_branch_doctors($loginBranch);
              
        $data['refundAccess'] = $this->Wallet_model->refundAccess($this->session->userdata('email'), $loginBranch);   
        $data['installment']  = $this->Wallet_model->getInstallment(trim($this->input->get('uid')));
        
        $data['refundPackage']   = (isset($data['patientPackage'][0]->pwrm))?$data['patientPackage'][0]->pwrm:0;
        $this->load->model('Razarpay_pos_machine_model');
        $this->load->model('ICICI_pos_model');
		$this->load->model('Appointment_model');
        $this->load->model('Patient_model');

        $UserGroupID	=	$this->session->userdata('group_id');
		$branch_id		=	$this->session->userdata('login_branch');
		$user_id        =   $this->session->userdata('id');
        $back           =   $this->input->get('back');
        $url_path       =   parse_url($back, PHP_URL_PATH);
        $segments       = explode('/', trim($url_path, '/'));
        $appointment_id = end($segments);

        $module = $segments[1];
        if($module == 'patient') {

            $data['appointment'] 		= $this->Patient_model->get_patient_details($appointment_id);
            $data['patient_type'] = 'ipd';
        } else {
            $data['appointment'] 		= $this->Appointment_model->get_appointment($appointment_id);
            $data['patient_type'] = 'opd';
        }

        $data['ipd_process'] = $this->input->get('ipd_process') ?: 0;

        $data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
        // ICICI 
        $data['ic_machine_count']   = $this->ICICI_pos_model->get_machine_count_by_branch($branch_id,$UserGroupID,$user_id);
        // $last_payment  				= $this->Razarpay_pos_machine_model->get_last_payment($appointment_id, $branch_id);
				
        // $payment_type 				= $last_payment->payment_type ? $last_payment->payment_type : 'wallet_fee';
        
        // $data['machine_history'] 	= $this->Razarpay_pos_machine_model->getpayment_logs($appointment_id, $branch_id, $payment_type);

        // if( $data['machine_history'] ){
        //     $p2pRequestId    				= $data['machine_history']->p2pRequestId;
        //     $data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
        // }

        /* change  */

        /* $data['arogya'] = $this->Arogya_model->swdeshiHealthCard(['uhid' => $this->input->get('uid') ]);

        $patient = new stdClass();
        $patient->patient =  $data['arogya'][0]->patient??'';
        $data['name'] = $patient;

        $data['arogyaTransaction'] = $this->Arogya_model->pointTransactionByUhid($this->input->get('uid')); */

        /* change   */

        $data['_view'] = 'wallet/index';
        $layout = 'admin';

        $data['access'] = ['add','doctor_assign'];
	    if( $this->session->userdata('login_type') == 'doctor' ){
            $layout = 'doctor';
        }elseif( in_array($this->session->userdata('group_id'), $this->clinicGroup )  ){
            $layout = 'clinic';
	    }elseif( in_array($this->session->userdata('group_id'), $this->teamGroup )  ){
            $data['access'] = ['add', 'doctor_assign'];
            if( count($data['patientPackage']) > 0 ){
                $data['access'] = array_merge($data['access'],['createOrder']);
            }
            $data['requiredFields'] = ['transaction','payment_image'];
            $layout = 'team';
            if( _allSession()['group_id'] == VOPDGROUPID ){
                $layout = 'admin';
            }
            
	    }
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function swdeshiCard(){
        $data['arogya'] = $this->Arogya_model->swdeshiHealthCard(['uhid' => $this->input->get('uid') ]);

        $patient = new stdClass();
        $patient->patient =  $data['arogya'][0]->patient??'';
        $data['name'] = $patient;

        $data['arogyaTransaction'] = $this->Arogya_model->pointTransactionByUhid($this->input->get('uid'));

        $data['_view'] = 'wallet/index';
        $layout = 'admin';

        $data['access'] = ['add','doctor_assign'];
	    if( $this->session->userdata('login_type') == 'doctor' ){
            $layout = 'doctor';
        }elseif( in_array($this->session->userdata('group_id'), $this->clinicGroup )  ){
            $layout = 'clinic';
	    }elseif( in_array($this->session->userdata('group_id'), $this->teamGroup )  ){
            $data['access'] = ['add', 'doctor_assign'];
            $data['requiredFields'] = ['transaction','payment_image'];
            $layout = 'team';
            if( _allSession()['group_id'] == VOPDGROUPID ){
                $layout = 'admin';
            }
	    }
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function table(){
        
        $result = [
            "draw" => 0,
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => 0
        ];

        if (method_exists($this, $_GET['callbackFunction'] )) {
            $result = call_user_func_array([$this, $_GET['callbackFunction']], [$_GET] );
        }
        
        echo json_encode($result);
    }

    function view(){
        $POST = $this->input->get();
        $data['view']  = $this->Wallet_model->viewPatientPackage($POST['id']);
        $this->load->view('wallet/view', $data);
    }

    function orderView(){
        if(!$orderId = decrypt($_GET['order'])){
            redirect(url('/'));
        }
        $data['order'] = $this->Wallet_model->patientOrderDetail($orderId);
        $data['orderProduct'] = My_Model::findWhere('order_product', ['order_id' => $orderId ]);
        $data['_view'] = 'wallet/agentOrder/orderView';
        $layout = 'team';
        if( _allSession()['group_id'] == VOPDGROUPID ){
            $layout = 'admin';    
        }
        
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function invoice($orderid=-1){
        if($orderid>0){
         $invoiceDetail  = $this->Order_model->get_order_invoice($orderid);
         $invoiceSrNumber = $invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
         $invoiceTotalinWord = $this->Order_model->convert_number_to_word($invoiceDetail['order_price']);
         ob_start();
         include(APPPATH.'views/admin/order/order_invoice.php');
         $html = ob_get_clean();
         include(APPPATH."third_party/mpdf60/mpdf.php");
         $mpdf=new mPDF('','A4');
         $mpdf->SetDisplayMode('fullpage');
         //==============================================================
         $mpdf->autoScriptToLang = true;
         $mpdf->baseScript = 1;
         $mpdf->autoVietnamese = true;
         $mpdf->autoArabic = true;
         $mpdf->autoLangToFont = true;
         $mpdf->setAutoBottomMargin = 'stretch';
         $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
         $mpdf->WriteHTML($stylesheet,1);
         $mpdf->WriteHTML($html);
         $mpdf->Output($filePath);
         $mpdf->Output();
         exit;
        }
    }
    
    function paymentDepositEdit(){
        $POST = $this->input->post();
        My_Model::edit(['id' => $POST['id'] ],'patient_wallet', ['campaign' => $POST['campaign']]);
        _setAlert('success_flash', 'Package capmaign change successfully.', 1);
    }

    function paymentDeposit() {
        try{
            // _error();
            $POST = $this->input->post();
            // pre($POST);exit;
            //unsetCustomCsrf($POST);
            $this->load->model('Razarpay_pos_machine_model');
            $this->load->model('Invoice_payu_payment_logs_model');
            $this->load->model('ICICI_pos_model');

            /**  */

            $this->db->where('payment_method', 'razarpay_pos_mancine');
            $this->db->where('transaction', ($POST['payment']['transaction_id'][0] ?? ''));
            $count = $this->db->count_all_results('patient_wallet');
            if($count > 0){
                _setAlert('error_flash', "The payment record already exists.", 1);
            }

            $this->checkPackPendingAmount($POST);
            $isMbbRenew = $this->checkPackageExist($POST);
            //$this->checkPackageExist($POST);

            if (!empty($_FILES['payment_image']['name'][0])) {
                $path = "public/uploads/images/payment_images";
                $config['upload_path'] = "./" . $path;
                $config['allowed_types'] = 'jpg|png|jpeg';
                $this->load->library('upload');
            
                $images = $_FILES['payment_image'];
                $uploadedFiles = [];
            
                foreach ($images['name'] as $key => $image) {
                    $_FILES['payment_image[]']['name'] = $images['name'][$key];
                    $_FILES['payment_image[]']['type'] = $images['type'][$key];
                    $_FILES['payment_image[]']['tmp_name'] = $images['tmp_name'][$key];
                    $_FILES['payment_image[]']['error'] = $images['error'][$key];
                    $_FILES['payment_image[]']['size'] = $images['size'][$key];
            
                    $config['file_name'] = time() . '_' . $key;
                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload('payment_image[]')) {
                        $error = $this->upload->display_errors();
                    } else {
                        $data = $this->upload->data();
                        $uploadedFiles[] = "{$path}/{$data['file_name']}";
                    }
                }
            
                if (!empty($uploadedFiles)) {
                    $uploadPathWithImage['payment_image'] = json_encode($uploadedFiles);
                }
            }
            
            $session = _allSession();

            $package = My_Model::fetchOne('patient_wallet_package',['id' => $POST['package_id'] ]);
            $expireDate = date('Y-m-d', strtotime("+{$package->months} months"));
            $payment_payload = '';
            if(isset($POST['payment_payload']) && !empty($POST['payment_payload'])){
                $payment_payload = $POST['payment_payload'];
            }

            $icici_payment_payload = $this->input->post('icici_payment_payload');

            $payment_method = get_payment_method($POST['payment']);

            $data = [
                'user_id'    => $session['id'], 'package_id' => $POST['package_id'],
                'patient_id' => $POST['patient_id'], 'payment_method' => $payment_method,
                'expire' => $expireDate, 'staff_name' => $POST['staff_name'], 'staff_code' => $POST['staff_code'],
                'status' => 1, 'doctor_id' => $POST['doctor_id']??0, 'transaction' => ($POST['payment']['transaction_id'][0] ?? ''),
                'campaign' => $POST['campaign']??0, 'deliveryCharge' => $POST['deliveryCharge']??'', 'remark' => $POST['remark']??'', 'patient_type' => $POST['patient_type'],
                'razarpay_payment_payload'=> $payment_payload, 'payment' => json_encode($POST['payment']),
                'icici_payment_payload' => $icici_payment_payload
            ];

            $deibites = 9000;
            if( $package->sanklp_type == 'mmb'  && $POST['amount'] < ((_allSession('group_id') == VOPDGROUPID) ? (MMBMinPrice - 1) : 14999) ){
                $min = 15000;
                if( _allSession('group_id') == VOPDGROUPID ){
                    $min = MMBMinPrice;
                }
                _setAlert('error_flash', "Minimum amount to be paid should be Rs.{$min} ", 1);
            }elseif( $package->sanklp_type == 'mmb-non'  && $POST['amount'] < 11999 ){
                $min = 12000;
                _setAlert('error_flash', "Minimum amount to be paid should be Rs.{$min} ", 1);
            }
            
            if( $POST['pending'] && $package->installment && !$package->min  ) {
                    $minimum = ($package->amount * 20) / 100;
                    if( $package->installment_number > 0 ){
                        $minimum = ($package->amount / $package->installment_number);
                    }
                if( $POST['amount'] < $minimum ){  
                    _setAlert('error_flash', "Minimum amount to be paid should be Rs.{$minimum} ", 1);
                }
                $pending = $package->amount - $POST['amount'];
                $data = array_merge($data,['pending' => $pending ]);
            } else if($package->min > 0 && !in_array($POST['sanklp_type'], ['mmb-non', 'mmb']) ) {
                if( !($POST['amount'] >= $package->min) ) {  
                    $errorMaxMsg = $package->max;
                    if(!$package->max) {
                        $errorMaxMsg = "{$package->min} + ";
                    }
                    _setAlert('error_flash', "This offer is valid only for payments between Rs.{$package->min} and Rs.{$errorMaxMsg}.", 1);
                } elseif( $package->max > 0 && $POST['amount'] > $package->max ) {
                    _setAlert('error_flash', "This offer is valid only for payments between Rs.{$package->min} and Rs.{$package->max}.", 1);
                }
            }

            if( isset($uploadPathWithImage) ) {
                $data += $uploadPathWithImage;
            }

            // $data = array_merge($data, [ 'remaning_amount' => 
            //             ($package->min > 0)?  ($POST['amount'] + ($POST['amount']*$package->benefit/100)):  $POST['amount']
            // ]);
            $data = array_merge($data, [ 'remaning_amount' => $POST['amount']]);
            //$data = array_merge($data, [ 'package_amount' => $POST['amount']]);
            //$data = array_merge($data, [ 'offer_amount' => ($POST['amount'] + ($POST['amount']*$package->discount/100))]);
            
            $rules = [
                ['package_id', 'Package Id', 'required'],
                ['patient_type', 'Patient Type', 'required'],
                ['patient_id', 'Patient Id', 'required'],
                // ['payment_method', 'payment method', 'required'],
                ['amount', 'Amount', 'required']
            ];
            $validate = _formValidation($rules);
            if (!$validate) {
                _setAlert('error_flash', validation_errors(), 1);
            }

            $this->db->trans_begin();
            
            $walletId = My_Model::add('patient_wallet', $data);
            if($walletId <= 0){
                $this->db->trans_rollback();
                _setAlert('error_flash', 'Something wrong try again.', 1);
            }

            // if(isset($POST['payment_payload']) && !empty($POST['payment_payload'])){
            //     $payment_payload    = $POST['payment_payload'];
            //     $payload 		    = json_decode($payment_payload,true);
            //     $p2pRequestId 	    = $payload['p2pRequestId'];
            //     $this->Razarpay_pos_machine_model->updatepaymentorder($p2pRequestId,$walletId,$payment_payload);
            // }
            /**multiple */
            $payment_payload = $this->input->post('payment_payload');

            if(!empty($payment_payload)) {

                $payloads = json_decode(
                    $payment_payload,
                    true
                );

                $this->Razarpay_pos_machine_model
                    ->updatemultiplepaymentorder(
                        $payloads,
                        $walletId
                    );
            }

            if (in_array('PayU', $POST['payment']['payment_method'])) { // split
                $this->Invoice_payu_payment_logs_model->attach_order_id(
                    $POST['patient_id'],				
                    $POST['reference_id'],
                    $POST['reference_type'],
                    $walletId
                );        
            }

            /**multiple */
            if(!empty($icici_payment_payload)) {

                $payloads = json_decode(
                    $icici_payment_payload,
                    true
                );

                $this->ICICI_pos_model
                    ->updatemultiplepaymentorder(
                        $payloads,
                        $walletId
                    );
            }
            
            if( in_array($package->sanklp_type, ['mmb', 'mmb-non']) ) {
                
                $opdDetails = My_Model::findWhere('appointment', ['uhid' => $data['patient_id'] ], false, ['id', 'branch_id', 'doctor_id'], ['id', 'desc']);
                $patientDetails=$this->Payment_model->get_opd_patient_payment_details($opdDetails->id);
                $proCode = ($package->sanklp_type == 'mmb-non')? 'MMBP-023-00' :'MMB-01-00';

                $this->diabetesService($data, $opdDetails, $proCode);
                $orderDetails = $this->autoGenerateService($data, $opdDetails, $patientDetails);
                
                if( empty($orderDetails) ){
                    $this->db->trans_rollback();
                    _setAlert('error_flash', "Order Details not missing.", 1);
                }

                if($package->sanklp_type == 'mmb-non'){
                    $deibites = 5000;
                }

                if( $POST['amount'] >= $deibites ){
                    $remaning = $POST['amount'] - $deibites;
                    My_Model::edit(['id' => $walletId ],'patient_wallet', ['remaning_amount' => $remaning]);

                    $ServiceHistory = [ 'user_id' => $session['id'], 'patient_id' => $data['patient_id'],
                    'patient_wallet_id' => $walletId, 'order_id' => $orderDetails['lastOrderId'],
                    'invoice_id' =>  $orderDetails['lastInvoiceId'], 'before_discount_ammount' => $deibites, 
                    'after_discount_amount' => $deibites ];
                    My_Model::add('patient_wallet_invoices', $ServiceHistory);
                }

                if( $isMbbRenew ){
                    $response = $this->shuddhiSmitFitRenew($isMbbRenew, $package->id, $POST, $walletId );
                }else{
                    $response = $this->shuddhiCareProgramCurl($package->id, $opdDetails, $patientDetails, $walletId, $POST);
                }
                
                if( !isset($walletId) || empty($walletId) ){
                    $this->db->trans_rollback();
                    _setAlert('error_flash', "Wallet not create. Please try again", 1);
                }
                
            }

            // if( $walletId > 0 && empty($data['pending']) ){   
            //     $this->db->trans_commit();
            // }

            // if( $walletId > 0 ) {

            $payment_payload = '';
            if(isset($POST['payment_payload']) && !empty($POST['payment_payload'])){
                $payment_payload = $POST['payment_payload'];
            }
            $installment = [
                'branch_id' => $session['login_branch'], 'added_by' => $session['id'] ,
                'uhid' => $POST['patient_id'], 'wallet_id' => $walletId, 'deposit' => $POST['amount'],
                'razarpay_payment_payload'=>$payment_payload, 'icici_payment_payload' => $icici_payment_payload,
                'transaction'=> ($_POST['payment']['transaction_id'][0] ?? ''), 'payment_method' => $payment_method,
                'payment' => json_encode($POST['payment'])
            ];
            
            $wallet_ins_id = My_Model::add('patient_wallet_installment',$installment);

            /** Normalize payment methods */
            $this->Razarpay_pos_machine_model->split_payment_methods($POST['payment'], $wallet_ins_id, 'wallet');
                
            // }

            if (($this->db->trans_status() === FALSE)) {

                $this->db->trans_rollback();
                _setAlert('error_flash', 'Server Error! Failed to create wallet.', 1);

            }

            $this->db->trans_commit();

            $this->load->library('NetsuiteService');
            $this->netsuiteservice->walletDepositeCreation(array_merge($installment, ['slug' => 'wallet-deposit']));
            
            if($POST['ipd_process'] == 1) {
                redirect('admin/patient/ipd_process_preview/' . $walletId);
            }
            _setAlert('success_flash', 'Patient package add successfully.', 1);

        }catch( \Throwable $th ){
            $this->db->trans_rollback();

            customLogFile([
				'function' => 'paymentDeposit()',
				'error_' => $th->getMessage(),
				'payload' => $this->input->post()
			], 'logs/logs-split-payment');

            _setAlert('error_flash', 'Server Error! Failed to create wallet.', 1);
        }
        
    }

    function smitFitTryToPush(){
        $this->smitFitTryToPushDetails($_GET);
        _setAlert('success_flash', 'Patient details push successfully', 1);
    }


    function sendWalletPaymentLink(){
        $POST = $this->input->post();
        
        $search = [' ','(','-',')'];
		$replace = ["","","",""];
		$mobile_number = str_replace( $search, $replace, $POST['mobile_number']);

        
        $token = bin2hex(random_bytes(16)); 
        $date = date('Y-m-d H:i:s', strtotime("+15 minutes"));
        $this->db->insert('patient_wallet_links',[
            'token' => $token,
            'user_id' => $this->session->userdata('id'),
            'package' => $POST['package'],
            'pateint_id' => $POST['patient_id'],
            'doctor_id' => $POST['doctor_id']??0,
            'mobile_number' => $mobile_number,
            'expire' => strtotime($date)
        ]);
        //$feedbackLink = "https://dev.hiims.in/web.hiims.in/ShuddhiSankalp/pay?token={$token}";
        $feedbackLink = "https://web.hiims.in/ShuddhiSankalp/pay?token={$token}";
        $shortLink    = $this->shorturl->generateShortUrl($feedbackLink);
        $message = 'Hi, Jeena Sikho has requested payment of  INR '.number_format(18000,2)." for Order #0011  Please complete your payment using {$shortLink}";
        $mobile = $mobile_number;
        $tempId=  1007505728327069837;
        $sender = 'SPATHY';
        $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
        _setAlert('success_flash', 'The link has been successfully sent to patient mobile.', 1);

    }

    function depositPendingAmount(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $POST = $this->input->post();
                unsetCustomCsrf($POST);
                $session = $this->session->userdata();
                $wallet = $this->Wallet_model->depositInstallment($POST['id']);
                $this->load->model('Razarpay_pos_machine_model');
                $this->load->model('Invoice_payu_payment_logs_model');
                $this->load->model('ICICI_pos_model');
                
                if( $wallet ) {
                    
                    if ($wallet->totalInstallment > 0) {
                        $minimumAmount = $wallet->amount / $wallet->totalInstallment;
                        if ( ($minimumAmount > $wallet->pending && $wallet->pending > $POST['depositAmount'] && !in_array($wallet->sanklp_type, ['mmb, mmb-non']) )  || ($wallet->pending != $POST['depositAmount'] &&  $wallet->totalInstalmentPaid == ($wallet->totalInstallment - 1) ) ) {
                            _setAlert('error_flash', 'Please make the whole pending payment.', 1);
                        } else if ( $minimumAmount < $wallet->pending && $minimumAmount > $POST['depositAmount'] &&  !in_array($wallet->sanklp_type, ['mmb', 'mmb-non'])  ) {
                            _setAlert('error_flash', "Kindly pay a minimum of Rs. {$minimumAmount}", 1);
                        }
                    }

                    $this->db->trans_begin();
                    if( isset($POST['installment']) ){
                        $update = ['pending' => $wallet->pending - $POST['paidAmount'], 
                        'remaning_amount' => $wallet->remaning_amount + $POST['paidAmount'], 
                        'installment_paid' => ($wallet->installment_paid + $POST['installment']) ];
                        $POST['depositAmount'] = $POST['paidAmount'];
                    }else{
                        $update = ['pending' => $wallet->pending - $POST['depositAmount'], 
                        'remaning_amount' => $wallet->remaning_amount + $POST['depositAmount']];
                    }
                    
                    if (!empty($_FILES['payment_image']['name'][0])) {
                        $path = "public/uploads/images/payment_images";
                        $config['upload_path'] = "./" . $path;
                        $config['allowed_types'] = 'jpg|png|jpeg';
                        $this->load->library('upload');
                    
                        $images = $_FILES['payment_image'];
                        $uploadedFiles = [];
                    
                        foreach ($images['name'] as $key => $image) {
                            $_FILES['payment_image[]']['name'] = $images['name'][$key];
                            $_FILES['payment_image[]']['type'] = $images['type'][$key];
                            $_FILES['payment_image[]']['tmp_name'] = $images['tmp_name'][$key];
                            $_FILES['payment_image[]']['error'] = $images['error'][$key];
                            $_FILES['payment_image[]']['size'] = $images['size'][$key];
                    
                            $config['file_name'] = time() . '_' . $key;
                            $this->upload->initialize($config);
                            if (!$this->upload->do_upload('payment_image[]')) {
                                $error = $this->upload->display_errors();
                            } else {
                                $data = $this->upload->data();
                                $uploadedFiles[] = "{$path}/{$data['file_name']}";
                            }
                        }
                    
                        if (!empty($uploadedFiles)) {
                            $payment_image = json_encode($uploadedFiles);
                        }
                    }

                    My_Model::edit(['id' => $POST['id'] ], 'patient_wallet', $update );

                    $payment_payload = '';
                    if(isset($POST['payment_payload']) && !empty($POST['payment_payload'])) {
                        $payment_payload = $POST['payment_payload'];
                    }

                    $icici_payment_payload = $this->input->post('icici_payment_payload');

                    $payment_method = get_payment_method($POST['payment']);

                    $installment = [
                        'branch_id' => $session['login_branch'], 'added_by' => $session['id'] ,
                        'uhid' => $wallet->patient_id, 'wallet_id' => $wallet->id, 'deposit' => $POST['depositAmount'],
                        'payment_method' => $payment_method, 'transaction' => ($POST['payment']['transaction_id'][0] ?? ''), 
                        'remark' => $POST['remark'], 'payment_image' => $payment_image??'',
                        'razarpay_payment_payload'=>$payment_payload, 'payment' => json_encode($POST['payment']),
                        'icici_payment_payload' => $icici_payment_payload
                    ];
                    
                    $wallet_ins_id = My_Model::add('patient_wallet_installment',$installment);
                    
                    // if(isset($POST['payment_payload']) && !empty($POST['payment_payload'])){
                    //     $payment_payload    = $POST['payment_payload'];
                    //     $payload 		    = json_decode($payment_payload,true);
                    //     $p2pRequestId 	    = $payload['p2pRequestId'];
                    //     $this->Razarpay_pos_machine_model->updatepaymentorder($p2pRequestId,$wallet->id,$payment_payload);
                    // }
                    /**multiple */
                    $payment_payload = $this->input->post('payment_payload');

                    if(!empty($payment_payload)) {

                        $payloads = json_decode(
                            $payment_payload,
                            true
                        );

                        $this->Razarpay_pos_machine_model
                            ->updatemultiplepaymentorder(
                                $payloads,
                                $wallet->id
                            );
                    }

                    if (in_array('PayU', $POST['payment']['payment_method'])) { // split
                        $this->Invoice_payu_payment_logs_model->attach_order_id(
                            $wallet->patient_id,				
                            $POST['reference_id'],
                            $POST['reference_type'],
                            $wallet->id
                        );        
                    }
                    /**multiple */
					if(!empty($icici_payment_payload)) {
		
						$payloads = json_decode(
							$icici_payment_payload,
							true
						);
		
						$this->ICICI_pos_model
							->updatemultiplepaymentorder(
								$payloads,
								$wallet->id
							);
					}
                    /** Normalize payment methods */
                    $this->Razarpay_pos_machine_model->split_payment_methods($POST['payment'], $wallet_ins_id, 'wallet');

                    if (($this->db->trans_status() === FALSE)) {

                        $this->db->trans_rollback();
                        _setAlert('error_flash', 'Server Error! Failed to add amount.', 1);

                    }

                    $this->db->trans_commit();
                    
                    $this->load->library('NetsuiteService');
                    $this->netsuiteservice->walletDepositeCreation(array_merge($installment, ['slug' => 'wallet-deposit']));
                
                    _setAlert('success_flash', 'Pending Amount has been successfully add.', 1);
                }

                _setAlert('error_flash', 'Wallet not found.', 1);

            } catch (\Throwable $th) {
                $this->db->trans_rollback();

                customLogFile([
                    'function' => 'depositPendingAmount()',
                    'error_' => $th->getMessage(),
                    'payload' => $this->input->post()
                ], 'logs/logs-split-payment');
                
			    _setAlert('error_flash', 'Server Error! Failed to add amount.', 1);
            }
        
        }
        
    }

    function depositAdvanceAmountAmount(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $POST = $this->input->post();

                $this->load->model('Razarpay_pos_machine_model');
                $this->load->model('Invoice_payu_payment_logs_model');
                $this->load->model('ICICI_pos_model');

                unsetCustomCsrf($POST);
                $session = $this->session->userdata();
                $wallet = $this->Wallet_model->depositInstallment($POST['id']);

                if( $wallet ) {

                    if (!is_numeric($POST['depositAdvanceAmount']) || (float) $POST['depositAdvanceAmount'] <= 0) {
                        _setAlert('error_flash', 'Deposit amount must be greater than 0.', 1);
                    }elseif($POST['depositAdvanceAmount'] > 10000000){
                        _setAlert('error_flash', 'Deposit amount must be less than 10000000.', 1);
                    }

                    $this->db->trans_begin();

                    if (!empty($_FILES['payment_image']['name'][0])) {
                        $path = "public/uploads/images/payment_images";
                        $config['upload_path'] = "./" . $path;
                        $config['allowed_types'] = 'jpg|png|jpeg';
                        $this->load->library('upload');
                    
                        $images = $_FILES['payment_image'];
                        $uploadedFiles = [];
                    
                        foreach ($images['name'] as $key => $image) {
                            $_FILES['payment_image[]']['name'] = $images['name'][$key];
                            $_FILES['payment_image[]']['type'] = $images['type'][$key];
                            $_FILES['payment_image[]']['tmp_name'] = $images['tmp_name'][$key];
                            $_FILES['payment_image[]']['error'] = $images['error'][$key];
                            $_FILES['payment_image[]']['size'] = $images['size'][$key];
                    
                            $config['file_name'] = time() . '_' . $key;
                            $this->upload->initialize($config);
                            if (!$this->upload->do_upload('payment_image[]')) {
                                $error = $this->upload->display_errors();
                            } else {
                                $data = $this->upload->data();
                                $uploadedFiles[] = "{$path}/{$data['file_name']}";
                            }
                        }
                    
                        if (!empty($uploadedFiles)) {
                            $payment_image = json_encode($uploadedFiles);
                        }
                    }

                    My_Model::edit(['id' => $POST['id'] ], 'patient_wallet',['remaning_amount' => ($wallet->remaning_amount + $POST['depositAdvanceAmount']), 'status' => 1, 'expire' =>  date('Y-m-d', strtotime($wallet->expire ." +3 month")) ]  );

                    $icici_payment_payload = $this->input->post('icici_payment_payload');

                    $payment_method = get_payment_method($POST['payment']);

                    $installment = [
                        'branch_id' => $session['login_branch'], 'added_by' => $session['id'] ,
                        'uhid' => $wallet->patient_id, 'wallet_id' => $wallet->id, 'deposit' => $POST['depositAdvanceAmount'],
                        'payment_method' => $payment_method, 'transaction' => ($POST['payment']['transaction_id'][0] ?? ''), 
                        'remark' => $POST['remark'], 'payment_image' => $payment_image??'',
                        'razarpay_payment_payload' => $POST['payment_payload'], 'payment' => json_encode($POST['payment']),
                        'icici_payment_payload' => $icici_payment_payload
                    ];
                        
                    $wallet_ins_id = My_Model::add('patient_wallet_installment', $installment);

                    $payment_payload = $this->input->post('payment_payload');

                    if(!empty($payment_payload)) {

                        $payloads = json_decode(
                            $payment_payload,
                            true
                        );

                        $this->Razarpay_pos_machine_model
                            ->updatemultiplepaymentorder(
                                $payloads,
                                $wallet->id
                            );
                    }

                    if (in_array('PayU', $POST['payment']['payment_method'])) { // split
                        $this->Invoice_payu_payment_logs_model->attach_order_id(
                            $wallet->patient_id,				
                            $POST['reference_id'],
                            $POST['reference_type'],
                            $wallet->id
                        );        
                    }
                    /**multiple */
					if(!empty($icici_payment_payload)) {
		
						$payloads = json_decode(
							$icici_payment_payload,
							true
						);
		
						$this->ICICI_pos_model
							->updatemultiplepaymentorder(
								$payloads,
								$wallet->id
							);
					}
                    /** Normalize payment methods */
                    $this->Razarpay_pos_machine_model->split_payment_methods($POST['payment'], $wallet_ins_id, 'wallet');

                    if (($this->db->trans_status() === FALSE)) {

                        $this->db->trans_rollback();
                        _setAlert('error_flash', 'Server Error! Failed to add amount.', 1);

                    }

                    $this->db->trans_commit();
                    
                    $this->load->library('NetsuiteService');
                    $this->netsuiteservice->walletDepositeCreation(array_merge($installment, ['slug' => 'wallet-deposit']));
                    
                    _setAlert('success_flash', 'Pending Amount has been successfully add.', 1);
                }

                _setAlert('error_flash', 'Wallet not found.', 1);

            } catch (\Throwable $th) {
                $this->db->trans_rollback();

                customLogFile([
                    'function' => 'depositAdvanceAmountAmount()',
                    'error_' => $th->getMessage(),
                    'payload' => $this->input->post()
                ], 'logs/logs-split-payment');
                
			    _setAlert('error_flash', 'Server Error! Failed to add amount.', 1);
            }
        }
    }

    function depositView(){
        $POST = $this->input->get();

        
        $data['pending'] = $this->Wallet_model->depositInstallment($POST['id']);

        $this->load->model('Razarpay_pos_machine_model');
        $this->load->model('ICICI_pos_model');
		$this->load->model('Appointment_model');
		$this->load->model('Registration_model');
        $this->load->model('Patient_model');

        $UserGroupID	=	$this->session->userdata('group_id');
		$branch_id		=	$this->session->userdata('login_branch');
		$user_id        =   $this->session->userdata('id');
        
        if($POST['patient_type'] == 'ipd'){
            $data['appointment']  = $this->Patient_model->get_patient_details($POST['appointment_id']);
            $data['patient_type'] = 'ipd';
        } else {
            $data['appointment']  = $this->Appointment_model->get_appointment($POST['appointment_id']);
            $data['patient_type'] = 'opd';
        }


	 	$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
        // ICICI 
        $data['ic_machine_count']   = $this->ICICI_pos_model->get_machine_count_by_branch($branch_id,$UserGroupID,$user_id);
        $last_payment  			    = $this->Razarpay_pos_machine_model->get_last_payment($POST['appointment_id'], $branch_id);
				
        $payment_type 				= $last_payment->payment_type ? $last_payment->payment_type : 'wallet_fee';
        // $data['machine_history'] 	= $this->Razarpay_pos_machine_model->getpayment_logs($POST['appointment_id'], $branch_id, $payment_type);

        //  if( $data['machine_history'] ){
        //      $p2pRequestId    				= $data['machine_history']->p2pRequestId;
        //      $data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
        //  }

         $data['uhid']          = $POST['uhid'];
         $data['registration']  = $this->Registration_model->get_patient_registration_by_uhid($POST['uhid']);
         
        
         
    
        $this->load->view('wallet/depositAmount', $data);
    }

    function AdvanceAmountView(){
        // error_reporting(E_ALL);
        // ini_set('display_errors', 1);
        $POST = $this->input->get();
        $id = explode('_', $POST['id']);
        $data['id'] = $id[0];
        
        $UserGroupID	=	$this->session->userdata('group_id');
		$branch_id		=	$this->session->userdata('login_branch');
		$user_id        =   $this->session->userdata('id');
        $appointment_id = $id[1];
        $this->load->model('Razarpay_pos_machine_model');
        $this->load->model('ICICI_pos_model');
		$this->load->model('Appointment_model');
        $this->load->model('Patient_model');

        if($POST['patient_type'] == 'ipd'){
            $data['appointment']  = $this->Patient_model->get_patient_details($appointment_id);
            $data['patient_type'] = 'ipd';
        } else {
            $data['appointment']  = $this->Appointment_model->get_appointment($appointment_id);
            $data['patient_type'] = 'opd';
        }

        $data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
        // ICICI 
        $data['ic_machine_count']   = $this->ICICI_pos_model->get_machine_count_by_branch($branch_id,$UserGroupID,$user_id);
        $last_payment  				= $this->Razarpay_pos_machine_model->get_last_payment($appointment_id, $branch_id);
				
        // $payment_type 				= (isset($last_payment->payment_type) && $last_payment->payment_type ) ? $last_payment->payment_type : 'wallet_advance_amount';
        
        // $data['machine_history'] 	= $this->Razarpay_pos_machine_model->getpayment_logs($appointment_id, $branch_id, $payment_type);

        // if( $data['machine_history'] ){
        //     $p2pRequestId    				= $data['machine_history']->p2pRequestId;
        //     $data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
        // }

        $this->load->view('wallet/advanceAmount', $data);
    }

    function refundAmountView(){
        $data['refund'] = $this->Wallet_model->getRefundDetails(decrypt($_GET['id']));
        $this->load->view('wallet/modal/refund', $data);

    }

    function refundToPatient(){
        
        if( isset($_POST['patient_wallet_id']) ){
            unsetCustomCsrf($_POST);          
            $insert = [
                'request' => $this->session->userdata('id'),
                'branch_id' => $this->session->userdata('login_branch'),
                'patient_id' => $_POST['uhid'],
                'patient_wallet_id' => $_POST['patient_wallet_id'],
                'refund_amount'   => $_POST['refund_amount'],
                'reason'   => $_POST['refund_reason'],
                'payment_method'   => $_POST['payment_method'],
                'bank_name'   => $_POST['bank_name'],
                'bank_account'   => $_POST['bank_account'],
                'bank_ifsc'   => $_POST['bank_ifsc'],
            ];
            $remainingAmount = ($_POST['remaning_amount']??0) - ($_POST['refund_amount']??0);
            $updateWallet = [ 'status' => ($remainingAmount > 0)? 1: 0, 'remaning_amount' => $remainingAmount ];
            $this->db->insert('patient_wallet_refund', $insert);
            $this->db->where('id', $_POST['patient_wallet_id'])->update('patient_wallet', $updateWallet);
            _setAlert('success_flash', 'Refund process start successfully.');
        }
        _goBack();
    }

    function refundapproval(){
        if( $this->session->userdata('group_id') != 1 ){
            show_404();
        }
        $this->load->model('Branch_model'); 
        $data['branch'] = $this->Branch_model->get_all_branch(); 
        $data['list'] = $this->Wallet_model->getPermissions();    
        $data['_view'] = 'wallet/refundApproveList';
        if( $this->session->userdata('login_type') == 'doctor' ){
	        $this->load->view('layouts/doctor/body',$data);
	    }else{
	        $this->load->view('layouts/admin/body',$data);    
	    }
    }

    function refundApprovedByName(){
        if( $this->session->userdata('group_id') != 1  ){
            show_404();
        }
        $POST = $this->input->post();
        if( !empty($POST['id']) ){
            $this->db->where('id',$POST['id'])
                 ->update('patient_wallet_refund_permissions',[
                    'branch_id' => $POST['branch_id'],
                    'username' => $POST['username']
            ]);
            $message = "Refund configuration update successfully.";
        }else{
            $this->db->insert('patient_wallet_refund_permissions',[
                'branch_id' => $POST['branch_id'],
                'username' => $POST['username']
            ]);
            $message = "Refund configuration add successfully.";
        }
        _setAlert('success_flash', $message, 1);
    }

    function refund_approved(){
        
        if(!$this->Wallet_model->refundPermissions() ){
                show_error('You do not have permission to access this page.', 401  ,'Permission Error' );
        }
    
       $data['list']  = $this->Wallet_model->approvalList($this->session->userdata('login_branch'));
       $data['_view'] = 'wallet/refundApproved';

       $layout = "admin";
        if( $this->session->userdata('login_type') == 'doctor' ){
            $layout = 'doctor';
        }elseif( in_array($this->session->userdata('group_id'), $this->clinicGroup )  ){
            $layout = 'clinic';
        }elseif( in_array($this->session->userdata('group_id'), $this->teamGroup )  ){
            $layout = 'team';
        }
        $this->load->view("layouts/{$layout}/body",$data);

    }

    function refundSingleDetails(){

        $result = $this->Wallet_model->approvalList($this->session->userdata('login_branch'),$_GET['id']);
        $date = date('d M Y', strtotime($result[0]->created_at));

        $appendHtml = "<div class='form-group'>
                            <label>Status</label>
                            <select class='form-control' name='status'>
                                <option value='1'>Approved</option>
                                <option value='3'>Cancel</option>
                            </select>
                        </div>";
         $_GET['account'] == 'yes';

        if( $this->session->userdata('group_id') == 7  &&  $result[0]->status == 'Approved' ){

            $appendHtml = "<div class='form-group'>
                                <label>Status</label>
                                <select class='form-control' name='status'>
                                    <option value='2'>Paid</option>
                                    <option value='3'>Cancel</option>
                                </select>
                            </div>
                            <div class='form-group'>
                                <label>Remark</label>
                                <textarea class='form-control' name='remark'></textarea>
                            </div>";

        }
        $html = "
             <div class='row'>
                <input type='hidden' name='id' value='{$result[0]->id}'>
                <div class='col-md-12'>
                    <table class='table'>
                        <tr>
                            <td>Patient name</td>
                            <td>{$result[0]->patient_name}</td>
                            <td>Patient UHID</td>
                            <td>{$result[0]->uhid}</td>
                        </tr>
                        <tr>
                            <td>Refund Amount</td>
                            <td>{$result[0]->refund_amount}</td>
                            <td>Reason</td>
                            <td>{$result[0]->reason}</td>
                            
                        </tr>
                        <tr>
                            <td>Request By</td>
                            <td>{$result[0]->requestBy}</td>
                            <td>Approved By</td>
                            <td>{$result[0]->approvedBy}</td>
                            
                        </tr>
                        <tr>
                            <td>Date</td>
                            <td>{$date}</td>
                            <td>Bank Name</td>
                            <td>{$result[0]->bank_name}</td>
                            
                        </tr>
                        <tr>
                            <td>Bank Account</td>
                            <td>{$result[0]->bank_account}</td>
                            <td>IFSC Code</td>
                            <td>{$result[0]->bank_ifsc}</td>
                            
                        </tr>
                    </table>
                </div>
                <div class='col-md-12'>
                    {$appendHtml}
                </div>
             </div>
        ";
        echo $html;
    }

    function refundStatus(){
        $this->Wallet_model->refundFromWallet($_POST['id'], $_POST['status']);
        if( $_POST['status'] == 1 ){
            $_POST['status'] = 'submited';
        }
        _setAlert('success_flash', "Refund Status is {$_POST['status']}", 1);
    }
    
    function ShuddhiSankalp(){
        $data = $this->Wallet_model->getWalletSlip($_GET['id']);
        ob_start();
        include(APPPATH.'views/wallet/packageSlip.php');
        $html = ob_get_clean();
        include(APPPATH."third_party/mpdf60/mpdf.php");
        $mpdf=new mPDF('','A4');
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->autoScriptToLang = true;
        $mpdf->baseScript = 1;
        $mpdf->autoVietnamese = true;
        $mpdf->autoArabic = true;
        $mpdf->autoLangToFont = true;
        $mpdf->setAutoBottomMargin = 'stretch';
        $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html);
        $mpdf->Output($filePath);
        $mpdf->Output();
        exit;        
        
        
        // $data = $this->Wallet_model->getWalletSlip($_GET['id']);

        // // Generate HTML from view
        // ob_start();
        // include(APPPATH . 'views/wallet/packageSlip.php');
        // $html = ob_get_clean();

        // // Load mPDF 8.x
        // require_once APPPATH . 'third_party/mpdfLatest/vendor/autoload.php';

        // // Create temp directory
        // $tempDir = APPPATH . 'cache/mpdf';

        // if (!is_dir($tempDir)) {
        //     mkdir($tempDir, 0775, true);
        // }

        // // Initialize mPDF
        // $mpdf = new \Mpdf\Mpdf([
        //     'mode' => 'utf-8',
        //     'format' => 'A4',
        //     'tempDir' => $tempDir
        // ]);

        // // Display settings
        // $mpdf->SetDisplayMode('fullpage');

        // // Language settings
        // $mpdf->autoScriptToLang = true;
        // $mpdf->autoLangToFont = true;
        // $mpdf->autoVietnamese = true;
        // $mpdf->autoArabic = true;

        // // Bottom margin
        // $mpdf->setAutoBottomMargin = 'stretch';

        // // Write HTML
        // $mpdf->WriteHTML($html);

        // // Output PDF in browser
        // $mpdf->Output('wallet-slip.pdf', \Mpdf\Output\Destination::INLINE);

        // exit;



    }

    function generateOrder(){
        if( !in_array($this->session->userdata('group_id'), $this->teamGroup )  ){
            show_404();
	    }
        $data['_view'] = 'wallet/agentOrder/generateOrder';
        $data['country'] = My_Model::findWhere('country',[], true, '',['country','ASC']);

        $data['isSelectedpack'] = false;
        $data['packages'] = $this->Wallet_model->getMultiplePack(decrypt($_GET['uhid']));
        if( count($data['packages']) == 1 ){
            $patientWalletId = $data['packages'][0]->id;
            $data['isSelectedpack'] = true;
        }else{
            if( isset($_GET['selectedPack']) && !empty($_GET['selectedPack']) ){
                $patientWalletId = decrypt($_GET['selectedPack']);
                $data['isSelectedpack'] = true;
            }
        }

        $data['patientDetail'] = $this->Wallet_model->patientDetailByAgent($patientWalletId);
        $data['patientWalletId'] = encrypt($patientWalletId);
        $medicineWhere = [
            'branch_id' => $data['patientDetail']->branch_id, 'is_active' => 'Y', 'is_product_mapped' => 'Y' ];
        //$data['medicine'] = My_Model::findWhere('medicine',$medicineWhere, true, '', ['name' , 'ASC']);
            
        $data['medicine'] = $this->db->select('cmp.id as id, cmp.cost as price, cmp.name, cpi.quantity as qty, cpi.warehouse_id')->from('crm_master_products as cmp')->join('crm_product_inventory as cpi','cpi.sku = cmp.sku and cpi.quantity > 4 and warehouse_id = "wh.zrk"', 'inner')->get()->result();
        
        // $data['medicine'] = $this->db->select('cmp.id as id, cmp.cost as price, cmp.name, cpi.quantity as cpiqty, cpiWh.quantity as whQty, cpi.warehouse_id, cpiWh.warehouse_id as cpiWh_warehouse_id, (IFNULL(cpi.quantity, 0) + IFNULL(cpiWh.quantity, 0) + IFNULL(cpiKpWh.quantity, 0) ) as qty')->from('crm_master_products as cmp')
        // ->join('crm_product_inventory as cpi','cpi.sku = cmp.sku and cpi.quantity > 1 and cpi.warehouse_id = "ZIRAKPUR.BASEMENT"', 'left')
        // ->join('crm_product_inventory as cpiWh','cpiWh.sku = cmp.sku and cpiWh.quantity > 1 and cpiWh.warehouse_id = "wh.zrk"', 'left')
        // ->join('crm_product_inventory as cpiKpWh','cpiKpWh.sku = cmp.sku and cpiKpWh.quantity > 1 and cpiKpWh.warehouse_id = "kapashera.wh"', 'left')
        // ->group_start()
        //     ->where('cpi.quantity >', 1)
        //     ->or_where('cpiWh.quantity >', 1)
        //     ->or_where('cpiKpWh.quantity >', 1)
        // ->group_end()
        // ->get()->result();
        
        $body = 'team';
        if( _allSession()['group_id'] == VOPDGROUPID ){
            $body = 'admin';
        }
        $this->load->view("layouts/{$body}/body",$data);
    
    }

    function createOrderByAgent(){

        try{

            $POST = $this->input->post();
            if( !decrypt($POST['wallet_id']) ){
                _setAlert('error_flash', "Medicine or Quantity should not empty.", 1);
            }

            $backToWallet = $POST['backToWallet'];
            unset($POST['backToWallet']);
            $branch = My_Model::findWhere('branch',['id' => $POST['branch_id'] ], false );
    
            $medicine_id = array_filter($POST['medicine_id']);
            $quantity    = array_filter($POST['qty']);
    
            if( empty($medicine_id) || empty($quantity) ){
                _setAlert('error_flash', "Medicine or Quantity should not empty.", 1);
            }
            $medicines = [];
            foreach($medicine_id as $key => $value){
                $medicines[] = ['medicine_id' => $value, 'quantity' => $quantity[$key] ];
            }

            $areaName = My_Model::findWhere('area',['id' => $POST['area_id']], false);
            $POST += ['warehouse_id' => $branch->branch_id, 'order_detail' => serialize($medicines), 'area' => $areaName->name];
            $POST = array_merge($POST,$this->calculateMedicine($medicines, $POST));
            unset($POST['medicine_id'], $POST['qty'], $POST['price'], $POST['total_price'], $POST['country']);
            
            $this->db->trans_begin();
            $insertId = My_Model::add('cart_orders', $POST);
            $this->db->trans_commit();
            if( $insertId ){
                $insertId = encrypt($insertId);
                $back = urlencode($backToWallet);
                _setAlert('success_flash', 'Product Added successfully| Please Review and Confirm the order');
                redirect("wallet/confirmOrder?lastInserted=$insertId&back={$back}");
            }
        
        }catch(Exception $e){
            $this->db->trans_rollback();
            _setAlert('error_flash', $e->getMessage(), 1);
        }

    }

    

    function confirmOrder(){
        $data['cart'] = My_Model::findWhere('cart_orders',['id' => decrypt($_GET['lastInserted'])],false );
        if(!$data['cart']){
            redirect(site_url(urldecode($_GET['back'])));
        }
        if( !empty($data['cart']->order_detail) ){
            $orderMedicine = unserialize($data['cart']->order_detail);
            $ids = array_column($orderMedicine, 'medicine_id');
                
            
            $medicine = My_Model::findWhereIn('crm_master_products','id', $ids);
            $idQuantityMap = array_column($orderMedicine, 'quantity', 'medicine_id');
            $medicineDetails = [];
            foreach($medicine as $items){
                $medicineDetails[] = [ 'name' => $items->name, 'qty' => $idQuantityMap[$items->id], 
                                        'perItem' =>  $items->cost,'totalPrice' => $items->cost * $idQuantityMap[$items->id]  ];
            }
            $data['medicine'] = $medicineDetails;
            
        }
        $data['_view'] = 'wallet/agentOrder/confirmOrder';
        $body = 'team';
        if( _allSession()['group_id'] == VOPDGROUPID ){
            $body = 'admin';
        }
        $this->load->view("layouts/{$body}/body",$data);
              
    }


    function orderSubmitedByAgent(){

        try{
            $id = decrypt($_GET['latestInsertId']);
            $session = $this->session->userdata();
            $cart = My_Model::findWhere('cart_orders',['id' => $id],false );
            
            
            $cart->added_by        = $session['id'];
            $cart->group_id        = $session['group_id'];
            $cart->delivery_status = 'new';
            $recieve_amount = $cart->recieve_amount;
            $cartCreatedAt  = $cart->created_at;
            $cartId = $cart->id;
            $customerFName = $cart->customer_fname;
            $customerLName = $cart->customer_lname;

            
            
            $patientWallet = My_Model::findWhere('patient_wallet',['id' => $cart->wallet_id, 'patient_id' => $cart->patient_uhid, 'status' => 1], false);

            unset($cart->customer_lname, $cart->customer_fname, $cart->sales_id, $cart->created_at, $cart->id, $cart->recieve_amount, $cart->wallet_id, $cart->disposition_id, $cart->disposition_remark);

            $orderMedicines = unserialize($cart->order_detail);
            if($orderMedicines){
                $ids = array_column($orderMedicines, 'medicine_id');
                $medicine = My_Model::findWhereIn('crm_master_products','id', $ids);
                $idQuantityMap = array_column($orderMedicines, 'quantity', 'medicine_id');
                $finalOrderProduct = $orderMedicineByAgent = [];
                if( $medicine ){
                    foreach($medicine as $value){
                        $orderMedicineByAgent[] = [
                            "branch_id"          => $cart->branch_id,
                            "medicine_id"        => $value->id,
                            "product_id"         => $value->product_id,
                            "name"               => $value->name,
                            "prodcode"           => $value->sku,
                            "quantity"           => $idQuantityMap[$value->id],
                            "remaining_quantity" => $idQuantityMap[$value->id] ];

                            $orderProducts[] = [ 'producT_ID' => $value->product_id, 'quantity'=> $idQuantityMap[$value->id],
                                            'barcode'=> ""];
                            
                            for($i = 0; $i < $idQuantityMap[$value->id]; $i++){
                                $finalOrderProduct[] = [
                                    'medicine_id'=> $value->id, 'product_id'=> $value->product_id,
                                    'medicine_name'=> $value->name,'unit_price'=> $value->cost,'price'=> $value->cost, 
                                    'quantity'=> 1, 'barcode'=> $value->barcode??'','prodcode'=>  $value->sku,
                                    'hsn_code'=> $value->product_tax_code??'', 'gst_rate'=>$value->gst_rate??'',
                                    's_tax'=> $value->s_tax??'', 'c_tax' => $value->c_tax??'' 
                                ];

                            }                
                    }

                    $orderInsertCart = $cart;
                    $orderInsertCart->quantity = array_sum($idQuantityMap);
                    $orderInsertCart->recieved_amount = $recieve_amount;
                    $orderInsertCart->order_price = $recieve_amount;
                    $orderInsertCart->customer_name = "{$customerFName} {$customerLName}";
                    $this->db->trans_begin();
                    $lastOrderId = My_Model::add('orders',$cart);
                    if( $lastOrderId ){
                        $totalTax=0;
                        $totalPrice = $recieve_amount + $cart->discount;
                        $disPercentage = ($cart->discount * 100) / $totalPrice;
                    }

                    foreach($finalOrderProduct as $key => $value){
                        $discount = ($value['price'] * $disPercentage) / 100;

                        $finalOrderProduct[$key]['order_id'] = $lastOrderId;
                        $finalOrderProduct[$key]['discount'] = number_format($discount, 2, '.', '');

                        $finalPrice = $value['price'] - $finalOrderProduct[$key]['discount'];

                        $finalOrderProduct[$key]['final_price'] = number_format($finalPrice, 2, '.', '');

                        $totalGST = number_format( $finalPrice -( $finalPrice*( 100/(100+$value['gst_rate']) ) ), 2, '.','');

                        $finalOrderProduct[$key]['gst_price'] = $totalGST;

                        $totalTax+=$totalGST;
                    }

                    if($finalOrderProduct){
                        My_Model::addInArray('order_product', $finalOrderProduct);
                    }

                    $lastSrNo = $this->Wallet_model->lastPaymentInvoice();
                    $latestSrNo = sprintf("%05d", $lastSrNo->serial_no + 1 );

                    $invoice = [
                        'uhid' => $cart->patient_uhid, 'order_id' => $lastOrderId, 'branch_id' => $cart->branch_id,
                        'patient_name' => "{$customerFName} {$customerLName}",
                        'patient_location' => $cart->state, 'patient_address' => $cart->address,
                        'billing_location' => $cart->address, 'company_initials' => 'JS',
                        'year' => date('Y'), 'month' => date('m'), 'serial_no' => $latestSrNo,
                        'payment_type' => 'product', 'payment_status' => 'paid', 
                        'added_by' => $session['id'], 'amount_with_tax' => $totalPrice,
                        'amount_without_tax' => ($totalPrice - $totalTax), 'gst_amount' => $totalTax,
                        'created' => $cartCreatedAt
                    ];

                    $invoiceID="JS/".date('Y').'/'.date('m').'/'.$latestSrNo;

                    $lastInvoiceId = My_Model::add('patient_invoices', $invoice);

                    $pushOrder = [
                        "SALE_ID" => $lastOrderId,
                        "H_AGENT_ID" => "0",
                        "Contact_No" => $cart->contact_no,
                        "PatientId" => $cart->patient_uhid,
                        "Customer_FName" => $customerFName.' '.$customerLName,
                        "Address" => $cart->address,
                        "AREA_ID" => $cart->area_id,
                        "Gender" => $cart->gender,
                        "Age" => $cart->age??35,
                        "DISCOUNT" => $cart->discount,
                        "DELIVERY_CHARGES" => (float)$cart->delivery_charges,
                        "ORDER_PRICE" => ((float)$recieve_amount),
                        "AdvanceAmount" => ((float)$recieve_amount),
                        "ORDER_DATE" => date("Y-m-d", strtotime($cartCreatedAt)),
                        "Warehouse_id" => $cart->warehouse_id,
                        "patientType" => "O",
                        "orderScheme" => [ ["schemE_ID" => 598, "quantity" => array_sum($idQuantityMap), "price" => $recieve_amount] ],
                        "orderProducts" => $orderProducts

                    ];
                    
                    $kanSoftInsert = $this->Warehouse_api_model->pushOnlyPrepaid($pushOrder);
                    $encodePushOrder = json_encode($pushOrder);

                    $kanSoftOrderParam = ['payload_data' => $encodePushOrder, 'reponse_message' => $kanSoftInsert->message, 
                                        ];

                    if($kanSoftInsert->status == 1){ 
                        $kanSoftOrderParam += ['response_id'=>$kanSoftInsert->data->id, 'status'=>$kanSoftInsert->status, 
                        'delivery_status'=> 'new'];
                    }else{
                        $kanSoftOrderParam += ['status' => 0, 'delivery_status' => 'pending'];
                    }
                    My_Model::edit(['id' => $lastOrderId ], 'orders', $kanSoftOrderParam );



                    $walletUpdate = [ 'remaning_amount' => ($patientWallet->remaning_amount - $recieve_amount ) ];

                    if($patientWallet->remaning_amount < $recieve_amount ){
                        $paymentDecode = json_decode($cart->payment);
                        $walletUpdate = [ 'remaning_amount' => ($patientWallet->remaning_amount - $paymentDecode[0]->amount ), 'status' => 0 ];
                    }

                    if(!$patientWallet->pending){
                        if( !($patientWallet->remaning_ammount - $recieve_amount) ){
                            $walletUpdate += ['status' => 0];
                        }
                    }
                    
                    if(My_Model::edit(['id' => $patientWallet->id ], 'patient_wallet', $walletUpdate )){
                        $medicineHistory = [ 'user_id' => $session['id'], 'patient_id' => $cart->patient_uhid,
                                            'patient_wallet_id' => $patientWallet->id, 'order_id' => $lastOrderId,
                                            'invoice_id' =>  $lastInvoiceId, 'before_discount_ammount' => $totalPrice, 
                                            'after_discount_amount' => $recieve_amount];

                        if($patientWallet->remaning_amount < $recieve_amount){
                            $medicineHistory['before_discount_ammount'] = $patientWallet->remaning_amount + $cart->discount;
                            $medicineHistory['after_discount_amount'] = $patientWallet->remaning_amount;
                            $medicineHistory['outstandingMethod'] = $paymentDecode[1]->payment_method;
                            $medicineHistory['outstandingAmount'] = $paymentDecode[1]->amount;
                        }

                        My_Model::add('patient_wallet_invoices', $medicineHistory);
                        My_Model::delete('id', [$cartId], 'cart_orders');
                    }
                    $this->db->trans_commit();
                    _setAlert('success_flash', 'Medicine order created successfully');
                    $redirect = site_url(urldecode($_GET['backToWallet']));
                    if( isset($_GET['redeemvoucher']) && !empty($_GET['redeemvoucher']) ){
                        $redeem = json_decode($_GET['redeemvoucher']);
                        $redeem->patientId = $cart->patient_uhid;
                        $redeem = urlencode(json_encode($redeem));
                        $redirect = "voucher?redeemvoucher={$redeem}";
                    }
                    redirect($redirect);
                }

            }
        }catch(Exception $e){
            _setAlert('error_flash', $e->getMessage(), 1);
        }
    }

    function stateByCountry() {
        $this->fetchAndCreateOptions('states', 'country_id', true);
    }
    
    function districtByState() {
        $this->fetchAndCreateOptions('districts', 'state_id', true);
    }
    
    function tehsilByDistrict() {
        $this->fetchAndCreateOptions('tehsil', 'district_id', true);
    }
    
    function areaByTehsil() {
        $this->fetchAndCreateOptions('area', 'tehsil_id', false);
    }
    
    function createdOptions($result, $selected, $id = true) {
        $options = "<option value=''>--Select--</option>";
        if ($result) {
            foreach ($result as $value) {
                if( $id ){
                    $select = ($selected == $value->name) ? 'selected' : '';
                    $options .= "<option value='{$value->name}' data-id='{$value->id}' {$select}>{$value->name}</option>";
                }else{
                    $select = ($selected == $value->id) ? 'selected' : '';
                    $options .= "<option value='{$value->id}' data-id='{$value->id}' {$select}>{$value->name}</option>";
                }
            }
        }
        echo $options;
    }


    function returnMedicine(){

        try{
            $POST = json_decode(file_get_contents("php://input"));
            if( empty($POST->remarks) ){
                echo json_encode(['status' => false, 'msg' => 'Remarks Field is required.', 'ok' => false ]);
                exit;
            }
            $this->db->trans_begin();
            
            
            $walletInvoice = My_Model::findWhere('patient_wallet_invoices', ['order_id' => $POST->orderId ], true);


            $returnArray = $walletInvoice;

            if(!$returnArray){
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'msg' => 'Something Wrong Please try again.', 'ok' => true ]);
                exit;
            }

            

            foreach($returnArray as $value){
                if(!$value->transaction){
                    unset($value->id, $value->created_at);
                    $value->transaction = 1;
                    $value->remark = $POST->remarks;
                    $value->user_id = $this->session->userdata('id');
                    My_Model::add('patient_wallet_invoices', $value );
                    $remainingAmount = $value->after_discount_amount - ($value->outstandingAmount?$value->outstandingAmount:0);
                    $this->db->query("UPDATE patient_wallet 
                                        SET remaning_amount = remaning_amount + {$remainingAmount}, status = 1
                                        WHERE id = {$value->patient_wallet_id}");
                }

            }

            if(!My_Model::edit(['id' => $POST->orderId ], 'orders', 
            ['delivery_status' => 'cancelled', 'delivery_remark' => $POST->remarks  ])){
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'msg' => 'Something Wrong Please try again.', 'ok' => true ]);
                exit;
            }
            if(!My_Model::edit(['order_id' => $POST->orderId ], 'patient_invoices', 
            ['order_status' => 'cancelled' ])){
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'msg' => 'Something Wrong Please try again.', 'ok' => true ]);
                exit;
            }
            
            $this->db->trans_commit();
            echo json_encode(['status' => true, 'msg' => 'Medicine return successfully.' ]);
            exit;
            
        }catch(Exception $e){
            echo json_encode(['status' => true, 'msg' => $e->getMessage() ]);
            exit;
        }

    }

    function patientUploadHistory(){
        $data['params'] = $_GET;
        $this->load->view('wallet/modal/patientHistory', $data);
    }

    function patientHistorySubmit(){
        if (empty($_FILES['file']['name'])) {
            $this->session->set_flashdata('error_flash', 'Required Patient History File.');
            redirect($_SERVER['HTTP_REFERER']);    
        }
        $path = "public/uploads/images/patient_report";
        $config['upload_path'] =  "./".$path;
        $config['allowed_types'] = '*';
        $config['file_name'] = $_POST['fileName'];
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('file')) {
            $this->session->set_flashdata('error_flash', $this->upload->display_errors());
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $data = $this->upload->data();
            
            if($this->Wallet_model->madhumehPackExist($_POST['uhid'])){
                $result = $this->smitFitUploadDoc($data, $_POST, $path);
                extract($result);    
            }
            
            My_Model::add('patient_files', [ 
                'uhid'	    => $_POST['uhid'],
                'fileName'	=> $_POST['fileName'],
                'path'	    => base_url("{$path}/{$data['file_name']}"), 
                'fileType'	=> $_POST['fileType'],
                'description' => $_POST['description'],
                'added_by' => $this->session->userdata('id'),
                'bodyResponse' => $reportSave??'',
                'bodyRequest' => $response??''
            ]);
            _setAlert('success_flash', 'Document upload successfully.', 1);
        }
    }

    function destoryPatientHistoryReport(){
        $id = $_GET['id'];
        My_Model::delete('id',[$id], 'patient_files');
    }

    function selfTransfer(){
        $data = $this->sendBalanceToAnotherPack($_GET);
        $this->load->view('wallet/modal/selfTransfer', $data);
    }

    function selfTransferSubmit(){
        $this->addSelfTransferDetails($_POST);
    }

    function patientFiles(){
		$data['_view'] = 'wallet/patientReport';
        $layout = 'admin';
		$data['patientDetails'] = My_model::findWhere('registration', ['uhid' => $_GET['uhid']], false);

        $data['reports'] = My_model::findWhere('patient_files', ['uhid' => $_GET['uhid']]);
	    if( in_array(_allSession('login_type'), ['doctor', 'nurse']) ){
            $layout = 'doctor';
        }elseif( in_array($this->session->userdata('group_id'), $this->clinicGroup )  ){
            $layout = 'clinic';
	    }
		$this->load->view("layouts/{$layout}/body",$data);
	}

    function list(){
        
        $layout = 'admin';
        $data['doctorList'] = [];
        $this->load->model(['Branch_model', 'Doctor_model']);
		if( getBranch() == 0 ){
			$data['allBranch'] = $this->Branch_model->get_all_branch();
		}

        $data['package'] = My_model::findWhere('patient_wallet_package', ['activeStatus' => 1],true, ['type as name','id' ], ['sort', 'asc']);
        
        if( $this->session->userdata('login_type') == 'doctor' ){
            $layout = 'doctor';
        }elseif( in_array($this->session->userdata('group_id'), $this->clinicGroup )  ){
            $layout = 'clinic';
	    }elseif( in_array($this->session->userdata('group_id'), $this->teamGroup )  ){
            $layout = 'team';
            if( _allSession()['group_id'] == VOPDGROUPID ){
                $layout = 'admin';
            }
            
	    }

        $data['_view'] = 'wallet/walletList';
        $this->load->view("layouts/{$layout}/body",$data);

        
        
    }

    function walletListingDatatable(){
        $list = $this->Wallet_model->walletListing(_allSession(), $_GET);
        $data = [];
        $totalRecord = $this->Wallet_model->walletCountRecord(_allSession(), $_GET);
        if( $list ){
            foreach($list as $key => $value){
                $back = urlencode(base_url('wallet/list'));
                $viewLink = base_url("wallet?uid={$value->patient_id}&back={$back}");
                $action = "<a href='{$viewLink}' class='action-icon' title='view'> <i class='zmdi zmdi-eye'></i></a>";
                $data[] = [
                    ($_GET['start'] + 1 + $key),
                    $value->branchName,
                    $value->patientName,
                    $value->patient_id,
                    $value->type,
                    $value->amount,
                    $value->remaning_amount,
                    "{$value->addedBy}",
                    date('d M Y', strtotime($value->expire)),
                    $value->status?'<span class="badge border-less badge-success">Active</span>'
                        :'<span class="badge border-less badge-danger">Inactive</span>',
                    $action
                ];   
            }
        }

        $json_data = [
            "draw"            => intval( $_GET['draw'] ),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
        ];
        echo json_encode($json_data);
    }
    
    function revisitByVopd(){
        
        try{
            $uhid = base64_decode($_GET['uhid']);
            $appointment = $this->db->where(['uhid' => $uhid])->order_by('id', 'DESC')->get('appointment')->row();
            if(!$appointment){
                $whereRegistar = ['uhid' => $uhid]; 
                if(substr($uhid,0, 4) == 'JSSF'){  
                    $whereRegistar = ['s_uhid' => $uhid]; 
                }
                $appointment = My_model::findWhere('registration', $whereRegistar, false, ['*']);
                $appointment = [
                    "uhid" => $appointment->uhid,
                    "branch_id" => getBranch(),
                    "patient_id" => $appointment->id,
                    "doctor_id" => $appointment->doctor_id,
                    "doctor_fee" => 0,
                    "entry_fee" => "",
                    "date_app" => date('Y-m-d'),
                    "time_slot" => date('h:i A'),
                    "diagnosis" => $appointment->diagnosis??"CKD PROBLEM",
                    "status" => "active",
                    "patient_panel" => "NORMAL",
                    "added_by" => _allSession()['id'],
                    "pre_booking" => "no",
                    "doctor_checked" => "no",
                    "remark" => 'VOPD Patient'
                ];

                if($appointment['uhid'] == null){
                    $lastUhid = $this->Registration_model->get_branch_last_uhid(getBranch());
                    $branchCode=$this->Branch_model->get_branch_code(getBranch());
                    $uhidYear=substr($lastUhid, -4);
                    if($uhidYear==date('Y')){
                        $uhidNo=substr($lastUhid,4, -4)+1;
                        $UHIDNo = sprintf("%02d", $uhidNo);
                        $uhid=$branchCode.$UHIDNo.date('Y');
                    }else{
                        $uhid=$branchCode."01".date('Y');
                    }
                    $appointment['uhid'] = $uhid;
                    $this->Registration_model->update_registration($appointment['patient_id'], ['uhid'=>$appointment['uhid'], 'branch_id' => getBranch() ] );
                }
                
            }else{
                $appointmentId = $appointment->id;
                unset($appointment->id, $appointment->created_at, $appointment->updated_at, $appointment->patient_ipd_id, $appointment->token, $appointment->opd_room);
                $appointment->branch_id = getBranch();
                $appointment->doctor_id = 0;
                $appointment->doctor_fee = 0;
                $appointment->date_app = date('Y-m-d');
                $appointment->time_slot = date('h:i A');
                $appointment->added_by = _allSession()['id'];
                $appointment->remark = 'VOPD Patient';
            }

            My_model::edit(['uhid' => $uhid], 'appointment', ['status' => 'inactive']);
            My_model::edit(['uhid' => $uhid], 'appointment', ['status' => 'inactive']);
            My_model::add('appointment', $appointment);
            
            _setAlert('success_flash', 'Patient revisit successfully.');
            $goto = "wallet?uid={$uhid}&back=".urlencode(base_url('admin/dashboard'));
            redirect($goto);
        }catch(Exception $e){
            pre($e->getMessage());
            $back = _goBack();
            pre("<a href='{$back}'>Back</a>");
        }
    }

    public function patientExist(){
         $contact_number =$this->input->get('contact_number');
         $this->db->select('registration.id as pid, registration.uhid, registration.patient, registration.contact_number, DATE_FORMAT(registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name, branch.id as branchId, registration.s_uhid, registratrionBranch.name as regsitartionBranchName, registratrionBranch.id as regsitartionBranchId');
         $this->db->join('(SELECT * from appointment ORDER BY id desc limit 1 ) as appointment', 'registration.uhid=appointment.uhid', 'LEFT');
         $this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
         $this->db->join('branch as registratrionBranch', 'registratrionBranch.id=registration.branch_id', 'LEFT');
         $this->db->where('contact_number',$contact_number);
         $result = $this->db->get('registration')->row();
         if($result->branch_name == null){
            $result->branch_name = $result->regsitartionBranchName;
         }
         if($result->uhid == null){
            $result->uhid = $result->s_uhid;
         }
         if($result->branchId == null){
            $result->branchId = $result->regsitartionBranchId;
         }
         if($result->uhid != null ){
            $result = $result;
         }else{
            $result = "";
         }
         echo json_encode($result);
    }

    function isReaderReturnStatus(){
        My_model::edit(['id' => $_POST['walletId'] ], 'patient_wallet', ['isReaderReturn' => $_POST['isReaderReturn'] ]);
        echo json_encode(['status' => true, 'isReaderReturn' => $_POST['isReaderReturn'], 'id' => $_POST['walletId'] ]);
    }
 

    function updatepayment(){
        $check = $this->db->select('order_id ,created_at')->where('created_at >=', '2025-08-31')
                ->where('created_at <=', '2025-11-05')
                ->where('transaction', 0)
                ->get('patient_wallet_invoices')->result();
        foreach($check as $key => $value){
            $this->db->where('id', $value->order_id)->update('orders', ['payment_mode' => 'wallet', 'payment_method' => 'wallet', 'payment_date' => date('Y-m-d', strtotime($value->created_at)) ]);
        }
    }

     function ShuddhiSankalpSinglePayment(){
        $data = $this->Wallet_model->getWalletSlipSinglePayment($_GET['id']);
        ob_start();
        include(APPPATH.'views/wallet/packageSlipSinglePayment.php');
        $html = ob_get_clean();
        include(APPPATH."third_party/mpdf60/mpdf.php");
        $mpdf=new mPDF('','A4');
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->autoScriptToLang = true;
        $mpdf->baseScript = 1;
        $mpdf->autoVietnamese = true;
        $mpdf->autoArabic = true;
        $mpdf->autoLangToFont = true;
        $mpdf->setAutoBottomMargin = 'stretch';
        $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html);
        $mpdf->Output($filePath);
        $mpdf->Output();
        exit;
    }

    function checkWallet(){
        $wallet = $this->db->select('patient_wallet.id, patient_wallet.patient_id, patient_wallet.remaning_amount, patient_wallet_invoices.walletAmount as totalInvoice, depositAmount, patient_wallet.created_at, branch.name as branchName, branch.id as branchId')
                        ->join("
                            (SELECT patient_wallet_id, 
                                COALESCE(
                                    SUM(
                                        CASE WHEN patient_wallet_invoices.transaction = 0 
                                            THEN (after_discount_amount)
                                            WHEN patient_wallet_invoices.transaction = 1
                                            THEN  -(after_discount_amount)
                                            END
                                    )
                                ) as walletAmount
                                FROM patient_wallet_invoices GROUP BY patient_wallet_id) as patient_wallet_invoices",
                                'patient_wallet_invoices.patient_wallet_id = patient_wallet.id','left')
                            ->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = patient_wallet.id', 'left')
                            ->join('users', 'users.id = patient_wallet.user_id', 'left')
                            ->join('branch', 'branch.id = users.branch_id', 'left')
                            //->where('patient_wallet.created_at >', '2025-01-01')
                            //->where('patient_wallet.package_id =', 20)
                        ->get('patient_wallet')
                        ->result();
        $uhid = [];
        foreach($wallet as $key => $value){
            if( $value->depositAmount && (int)$value->totalInvoice > (int)$value->depositAmount){
                $uhid[]   = $value;
            }
        }
        $filename = "uhid_export_" . date("Y-m-d_H-i-s") . ".csv";

        // download headers
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        // open output stream
        $output = fopen('php://output', 'w');

        // header row (columns)
        if (!empty($uhid)) {
            $header = array_keys(get_object_vars($uhid[0]));
            fputcsv($output, $header);

            // rows
            foreach ($uhid as $row) {
                fputcsv($output, get_object_vars($row));
            }
        }

        fclose($output);
        exit;
    }

    function addInstallMent(){

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $GET = $_POST;
            $details = $this->db->select('patient_wallet.*, users.branch_id as branchId')->join('users', "users.id = patient_wallet.user_id")->where('patient_wallet.id', $GET['id'])->get('patient_wallet')->row();
            $install = [
                "branch_id" => $details->branchId,
                "uhid"      => $details->patient_id,
                "added_by"  => $details->user_id,
                "wallet_id" => $details->id,
                "deposit"   => $GET['add'],
                "payment_method" => $details->payment_method,
                "created_at" => $details->created_at,
            ];
            $this->db->insert('patient_wallet_installment', $install);
            echo "SAVED";
            $baseUrl = base_url('wallet/addInstallMent');
            echo "<br />";
            echo "<br />";
            echo "<br />";
            echo "<br />";
            echo "<a href='{$baseUrl}' >Refresh</a>";
        }else{
            echo "<form method='POST'>
                <label>Wallet Id</label>
                <input name='id' />
                <br />
                <br />
                <br />
                <label>Amount</label>
                <input name='add' />
                <br />
                <br />
                <br />
                <input type='submit' />
            </form>";
        } 
    }

    function deductWallet(){

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $orderId = $_POST['id'];
            if ($orderId === null || $orderId === '') {
                show_error('Order ID is required.', 400, 'Bad Request');
            }
    
            $order = $this->db->select('orders.*, patient_invoices.id as invoice_id')
                               ->from('orders')
                               ->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'left')
                               ->where('orders.id', $orderId)
                               ->get()
                               ->row();
            if (!$order) {
                show_error('Order not found.', 404, 'Not Found');
            }
    
            $uhid = $order->uhid ?? $order->patient_uhid ?? null;
            if (empty($uhid)) {
                show_error('UHID not found for this order.', 422, 'Invalid Order');
            }
    
            $wallets = $this->db->where('patient_id', $uhid)
                                ->where('status', 1)
                                ->where('package_id', 20)
                                ->where('remaning_amount >', 0)
                                ->get('patient_wallet')
                                ->result();
    
            if (count($wallets) === 0) {
                show_error('Active wallet not found for this patient.', 404, 'Wallet Not Found');
            }
            if (count($wallets) > 1) {
                show_error('Multiple active wallets found for this patient.', 409, 'Ambiguous Wallet');
            }
            $wallet = $wallets[0];
            if ((float) $wallet->remaning_amount < (float) $order->order_price) {
                show_error('Insufficient wallet balance for this order.', 400, 'Insufficient Balance');
            }
    
            $insertInwallet = [
                'user_id'            => $order->added_by,
                'patient_id'         => $uhid,
                'patient_wallet_id'  => $wallet->id,
                'order_id'           => $order->id,
                'invoice_id'         => $order->invoice_id,
                'before_discount_ammount' => $order->order_price,
                'after_discount_amount'   => $order->order_price,
                'remark'                  => 'Add By admin',
                'created_at'              => date('Y-m-d H:i:s', strtotime($order->created_at))
            ];
    
            $existingWalletInvoice = $this->db->where('order_id', $order->id)
                                              ->get('patient_wallet_invoices')
                                              ->row();
            if ($existingWalletInvoice) {
                show_error('Wallet invoice already exists for this order.', 409, 'Duplicate Entry');
            }

            if (!$this->db->insert('patient_wallet_invoices', $insertInwallet)) {
                show_error('Could not insert patient wallet invoice.', 500, 'Database Error');
            }
    
            if (!$this->db->where('orders.id', $orderId)->update('orders', [
                'payment_mode' => 'wallet',
                'payment_method' => 'wallet'
            ])) {
                show_error('Could not update order payment details.', 500, 'Database Error');
            }

            echo "SAVED";
            $baseUrl = base_url('wallet/deductWallet');
            echo "<br />";
            echo "<br />";
            echo "<br />";
            echo "<br />";
            echo "<a href='{$baseUrl}' >Refresh</a>";
        }else{
            echo "<form method='POST'>
                <label>Order Id</label>
                <input name='id' />
                <input type='submit' />
            </form>";
        }

    }

}