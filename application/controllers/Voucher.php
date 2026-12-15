<?php 

/**  

* @property My_Model $My_Model
* @property Session $session
* @property Input $input

*/

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


class Voucher extends CI_Controller{ 

    function __construct(){
        parent::__construct();
        $this->load->helper(['url', 'form', 'cookie', 'comman_helper', 'datatable_helper']);
		$this->load->library(['session', 'form_validation']);
        $this->load->model(['My_Model', 'Kansoft_api_model', 'Branch_model', 'Users_model','Warehouse_api_model']);
		$this->load->database();
        if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}
        $this->clinicGroup = [14, 16, 11, 13];


    }
    function index(){
        $data['list'] = My_model::fetchAll('voucher_services', ['active' => 1]);
        $data['_view'] = 'voucher/index';
        $layout = 'admin';
        if(in_array(_allSession('group_id'), $this->clinicGroup)){
            $layout = 'clinic';
        }
        $this->redeemAplyVoucher($_GET);
        $this->load->view("layouts/{$layout}/body",$data);   
    }
    
    function getServicesByVoucher(){
        $data = json_decode(file_get_contents("php://input"), true);
        if($data){
            $bundle_id = array_column($data, 'bundle_id');
            $isExist = $this->db->where('contact_number', $data[0]['phone'])->get('registration')->row();
            $list = $this->db->where_in('bundle_id', $bundle_id)->get('voucher_services')->result_array();
            $coupon_code = array_column($data, 'coupon_code');
            $voucherUsage = $this->db->where_in('voucher', $coupon_code)->get('voucher_service_usage')->result_array();

            $userDetails = (array_keys($data) !== range(0, count($data) - 1))? $data: reset($data);
            $patient = $services = $userVouchers = [];
            $isPatient = 0;
            if($isExist){
                $patient = $this->db->select('id')->where(['uhid' => $isExist->uhid, 'status' => 'active', 'branch_id' => getBranch() ])->order_by('created_at', 'desc')->get('appointment')->row();
                if(!$patient){
                    $patient = $this->db->select('id')->where(['uhid' => $isExist->uhid, 'branch_id' => getBranch() ])->order_by('created_at', 'desc')->get('patient')->row();
                    $isPatient = 1;
                }

                
                if(!$patient){
                    $isExist = 0;
                }
            }

            $i = 0;
            foreach($list as $key => $value){
                $services[$value['bundle_id']][$i] = $value;
                $services[$value['bundle_id']][$i]['isRedeem'] = 0;
                if (strpos($value['action'], 'appointment') !== false && $isPatient ) {
                    $value['action'] = str_replace('appointment', 'patient', $value['action']);
                }
                $services[$value['bundle_id']][$i]['action'] = ('opd_consultation' != $value['type'])?"{$value['action']}{$patient->id}":$value['action'];
                $i++;
            }

            foreach($data as $key => $value){
                $userVouchers['userdetail'] = [
                    'name' => $userDetails['name'],
                    'phone' => $userDetails['phone'],
                    'email' => $userDetails['email'],
                    'pincode' => $userDetails['pincode'],
                    'patientId' => $patient->id   
                ];
                $userVouchers['services'][$value['coupon_code']] = $services[$value['bundle_id']] ?? [];
            }
            $userVouchers['isExist'] =  ($isExist)?1:0;

            if($voucherUsage){
                foreach($voucherUsage as $key => $value){
                    foreach($userVouchers['services'] as $serviceKey => $serviceValue ){
                        foreach($serviceValue as $childKey => $childValue){
                            if($serviceKey == $value['voucher'] &&  $value['voucher_type'] == $childValue['type'] ){
                                $userVouchers['services'][$serviceKey][$childKey]['isRedeem'] = 1;
                            }
                        }
                    }
                }
            }
            
            echo json_encode($userVouchers);
            exit();
        }
    }

    function rediretToPage(){
        if(isset($_GET['page']) && $_GET['page'] ){
            $urlArray = parse_url($_GET['page']);
            $queryArray = [];
            if (isset($urlArray['query'])) {
                parse_str($urlArray['query'], $queryArray);
                if(!$queryArray['isExist'] && $queryArray['type'] !== 'opd_consultation' ){
                    _setAlert('error_flash', 'Please register or revisit first to use the voucher.', 1);
                }
                $this->session->set_userdata("voucherDetails", $queryArray);
                if(  isset($queryArray['HTTP_REFERER']) && $queryArray['HTTP_REFERER'] && $queryArray['type'] == 'opd_consultation' ){
                    redirect($queryArray['HTTP_REFERER']);
                }else{
                    if(in_array(_allSession('group_id'), $this->clinicGroup)){
                        $_GET['page'] = preg_replace("#^({$urlArray['scheme']}?://[^/]+)/admin/#", '$1/clinic/', $_GET['page']);
                    }
                    redirect($_GET['page']);
                }
            }
        }

    }

    function remove(){
        $this->session->unset_userdata('voucherDetails');
        _setAlert('success_flash', 'Remove voucher successfully', 1);
    }

    function redeemAplyVoucher($GET){
        if(isset($GET['redeemvoucher']) && $redeem = isJson($GET['redeemvoucher']) ){
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://app.bodyshudhi.com/api/v1/expireVoucher',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($redeem),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ],
            ]);

            $response = curl_exec($curl);
            curl_close($curl);
            //redirect('/voucher');
            //echo $response;

        }
        
    }

    function history(){
        $data['_view'] = 'voucher/voucherHistory';
        $layout = 'admin';
        $session = _allSession();
        if( $session['login_branch'] == 0 ){
			$data['allBranch'] = $this->Branch_model->get_all_branch();
        }

        if(in_array(_allSession('group_id'), $this->clinicGroup)){
            $layout = 'clinic';
        }
        $this->load->view("layouts/{$layout}/body",$data);   
    }

    function dtHistory(){
        $session = $this->session->userdata();
        $list = $this->Users_model->voucherListing($session, $_GET);
        
        $data = $result = [];
        foreach($list ?? [] as $key => $value){
            $result[$value['uhid']][] = $value;
        }

        $i = 1;
        foreach($result ?? [] as $key => $value){
            foreach($value as $childKey => $childValue){
                $data[] = [
                    $i,
                    $childValue['branchName'],
                    $childValue['uhid'],
                    $childValue['patientName'],
                    $childValue['voucher'],
                    $childValue['voucher_type'],
                    $childValue['benefit_message'],
                    $childValue['order_id'],
                    $childValue['invoice_id'],
                    date('Y-m-d H:i', strtotime($childValue['created_at'])),
                ];
                $i++;
            }
        }

        $totalRecord = $this->Users_model->voucherCountRecord($session, $_GET);
		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data
		];
		echo json_encode($json_data);
    }

    function createOrder(){
        if(!$_GET['product']){
            $GET['redeemvoucher'] = json_encode([ 'voucherId' => $_GET['voucher'], 'patientId' => '123456', 'password' => 'password' ]);
            $this->redeemAplyVoucher($GET);
            _setAlert('success_flash', 'Voucher code successfuly redeem.', 1);
        }
        
        $data['_view'] = 'voucher/createOrder';
        $layout = 'admin';
        $data['medicine'] = My_model::fetchOne('medicine', ['product_id' => $_GET['product'], 'branch_id' => getBranch(), 'is_active' => 'Y']);

        $data['patientDetail'] = $this->db->select('registration.uhid, registration.patient, registration.gender, registration.age, registration.pin_code, registration.address, registration.tehsil, registration.city, registration.state, appointment.date_app as appointDate, appointment.patient_id as appointPatientId, patient.created_at pdate, patient.patient_id as patientPatientId')
        ->from('registration')
        ->where('registration.contact_number', trim('8132030027'))
        ->join('appointment', 'appointment.patient_id = registration.id', 'left')
        ->join('patient', 'patient.patient_id = registration.id', 'left')
        ->group_by('registration.uhid')->get()->result_array();
        $this->load->view("layouts/{$layout}/body",$data);   
    }



    function confirm_order(){

        $branch = My_Model::findWhere('branch',['id' => getBranch() ], false );
        $POST = $this->input->post();

        $card = [
            'branch_id' => getBranch(),
            'patient_uhid' => $POST['uhid'],
            'contact_no' => $POST['phone'],
            'customer_fname' => $POST['first_name'],
            'customer_lname' => $POST['last_name'],
            'email_address' => $POST['email'],
            'address' => $POST['address'],
            'state' => $POST['state'],
            'district' => $POST['district'],
            'tehsil' => $POST['tehsil'],
            'area_id' => $POST['area_id'],
            'pin_code' => $POST['pin_code'],
            'gender' => $POST['gender'],
            'age' => $POST['age'],
            'dob' => $POST['dob'],
            'remark' => 'Voucher free medicine',
            'discount' => 0,
            'order_price' => 0,
            'advance_amount' => 0,
            'due_amount' => 0,
            'recieve_amount' => 0
        ];
        

        $medicine_id = array_filter($POST['medicine_id']);
        $quantity    = array_filter($POST['qty']);
        $medicines = [];
        foreach($medicine_id as $key => $value){
            $medicines[] = ['medicine_id' => $value, 'quantity' => $quantity[$key] ];
        }

        $areaName = My_Model::findWhere('area',['id' => $card['area_id']], false);
        $card += ['warehouse_id' => $branch->branch_id, 'order_detail' => serialize($medicines), 'area' => $areaName->name];
        unset($card['medicine_id'],  $card['qty'], $card['price'], $card['total_price'], $card['country']);
        
        $this->db->trans_begin();
        $insertId = My_Model::add('cart_orders', $card);
        $this->db->trans_commit();
        if( $insertId ){
            $insertId = encrypt($insertId);
            _setAlert('success_flash', 'Product Added successfully| Please Review and Confirm the order');
            $back = urlencode($_SERVER['HTTP_REFERER']);
            $redeemvoucher = json_encode(['voucherId' => $POST['voucher'], 'password' => 'password' ]);            
            redirect("wallet/confirmOrder?lastInserted=$insertId&back={$back}&redeemvoucher={$redeemvoucher}");
        }
	}

    function reviewGift(){
        
        $data['products'] = $this->db->select('medicine.*')
                            ->join('medicine', 'medicine.product_id = review_gifts.product_id')
                            ->where(['review_gifts.status' => 1, 'medicine.quantity >' => 0, 'branch_id' => getBranch() ])
                            ->get('review_gifts')->result();
        $data['branch'] =  $this->db->select('is_franchise')->where(['id' => getBranch() ])->get('branch')->row();

        $data['_view'] = 'voucher/reviewGift';
        $layout = 'admin';
        if(in_array(getBranch(), $this->clinicGroup)){
            $layout = 'clinic';
        }
        $this->load->view("layouts/{$layout}/body",$data);
    }

    function productByPatientType(){
        $POST = _htmlSpecial($_POST);
        $patient = $this->db->select("type as patient_type, patient.id as patientId, patient.branch_id as lastBranchId, registration.patient as patientName, registration.contact_number, registration.uhid, , CONCAT(registration.address, ', ', registration.area, ', ', registration.city, ', ', registration.state) as patientAddress, patient.status as patientStatus, patient.created_at, patient.branch_id")
                            ->join('registration', 'registration.uhid = patient.uhid', 'inner')
                            ->group_start()
                            ->where(['registration.uhid' => $POST['searchField']])
                            ->or_where(['registration.contact_number LIKE' => "{$POST['searchField']}%" ])
                            ->group_end()
                            ->limit(1)
                            ->order_by('patient.id', 'desc')->get('patient')->row();
        
        $appointment = $this->db->select("'opd' as patient_type, appointment.id as patientId, appointment.branch_id as lastBranchId, registration.patient as patientName, registration.contact_number, registration.uhid, CONCAT(registration.address, ', ', registration.area, ', ', registration.city, ', ', registration.state) as patientAddress, appointment.created_at, appointment.branch_id")
                    ->join('registration', 'registration.uhid = appointment.uhid', 'inner')
                    ->where(['registration.uhid' => $POST['searchField']])
                    ->or_where(['registration.contact_number LIKE' => "{$POST['searchField']}%" ])
                    ->order_by('appointment.id', 'desc')
                    ->limit(1)
                    ->get('appointment')->row();

        if($appointment->created_at > $patient->created_at){
            $patient = $appointment;
        }

        $products = [];
        $message = 'An error occurred. Please try again.';
        $status = false;
        if(isset($patient->patient_type) && $patient->patient_type ){
            if($patient->lastBranchId == getBranch()){
                $products = $this->db->select('medicine.name, medicine.id')
                                    ->join('medicine', 'medicine.product_id = review_gifts.product_id')
                                    ->where(['review_gifts.status' => 1, 'medicine.quantity >' => 0, 'branch_id' => getBranch(), 'review_gifts.patient_type' => $patient->patient_type, 'is_active' => 'Y' ])
                                    ->get('review_gifts')->result();
                $status = true;
            }else{
                $message = 'This patient does not belong to this branch.';
            }
        }else{
            $message = '404, patient not found.';
        }

        echo json_encode([ 'message' => $message, 'status' => $status, 'product' => $products, 'patient_type' => $patient->patient_type, 'patient_id' => $patient->patientId, 'patientDetail' => $patient ]);
    }

    public function no_special_chars($str) {
        if ($str !== strip_tags($str)) {
            $this->form_validation->set_message('no_special_chars', 'The {field} field must not contain HTML tags.');
            return FALSE;
        }
        if (!preg_match('/^[A-Za-z0-9\s\-_.@]+$/', $str)) {
            $this->form_validation->set_message('no_special_chars', 'The {field} field contains invalid special characters.');
            return FALSE;
        }
        return TRUE;
    }

    public function alpha_space_only($str) {
        if (!preg_match('/^[A-Za-z\s]+$/', $str)) {
            $this->form_validation->set_message('alpha_space_only', 'The {field} field may only contain letters and spaces.');
            return FALSE;
        }
        return TRUE;
    }

    function assignGiftToUser(){
        try{

            $POST = _htmlSpecial($_POST);
            //unsetCustomCsrf($POST);
            $fieldsRules = [
                [ 'field' => 'uhid',    'label' => 'UHID', 'rules' => 'required' ],
                [ 'field' => 'contact_number', 'label' => 'Contact Number', 'rules' => 'required|numeric' ],
                [ 'field' => 'medicine_id', 'label' => 'Product', 'rules' => 'required' ],
                [ 'field' => 'staff_name', 'label' => 'Staff Name', 'rules' => 'required|callback_no_special_chars|callback_alpha_space_only' ],
                [ 'field' => 'staff_emp_code', 'label' => 'Staff Emp Code Or Number', 'rules' => 'required|callback_no_special_chars' ],
            ];
        
            $this->form_validation->set_rules($fieldsRules);
            if(!$this->form_validation->run()){
                _setAlert('error_flash', validation_errors(), 1);
            }
    
            $config['upload_path'] = 'public/uploads/images/review_screenshot';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 8000;
            $config['encrypt_name'] = TRUE;
    
            $this->load->library('upload', $config);
            if ( ! $this->upload->do_upload('screen_shot')) {
                _setAlert('error_flash', $this->upload->display_errors(), 1);
            }
            unset($POST['customCsrfToken']);
            $POST = $POST + ['branch_id' => getBranch(), 'added_by' => _allSession('id'), 'screen_shot' => $config['upload_path'] .'/'. $this->upload->data()['file_name'] ];
    
            $this->db->trans_begin();
            $order = $this->createGiftProduct($POST);
            $POST['order_id'] = $order['order_id'];
            My_model::add('review_gift_records', $POST);
            $this->db->trans_commit();
            redirect("admin/orders/invoice/{$order['order_id']}");

        }catch(Exception $e){
            $this->db->trans_commit();
            _setAlert('error_flash', $e->getMessage(), 1);
        }

    }

    function createGiftProduct($POST){

        try{
            if(true){
                $ids = $POST['medicine_id'];
                $medicine = My_Model::findWhereIn('medicine','id', $ids);
                $orderDetails = $finalOrderProduct = [];
                $discountInPercent = 99.99;
                $discount = $totalPrice = 0;
                if( $medicine ){
                    foreach($medicine as $value){
                            $orderProducts[] = [ 'producT_ID' => $value->product_id, 'quantity'=> 1,
                                            'barcode'=> ""];          
                            for($i = 0; $i < 1; $i++){
                                $discountInPercent = (1 - (0.01 / $value->price)) * 100;
                                $discount +=  $value->price * ($discountInPercent/100);
                                $totalPrice += $value->price;
                                $finalOrderProduct[] = [
                                    'medicine_id'=> $value->id, 'product_id'=> $value->product_id,
                                    'medicine_name'=> $value->name,'unit_price'=> $value->price,'price'=> $value->price, 
                                    'quantity'=> 1, 'prodcode'=>  $value->prodcode,
                                    'hsn_code'=> $value->hsn_code??'', 'gst_rate'=>$value->gst_rate??'',
                                    's_tax'=> $value->s_tax??'', 'c_tax' => $value->c_tax??'' ,
                                    'discount' => $value->price * ($discountInPercent/100)
                                ];
                                $orderDetails[] = ['producT_ID'=>  $value->product_id,'quantity'=> ($i + 1),'barcode'=>''];
                            }                
                    }

                    $this->db->select('registration.*, branchId, branch.branch_id as warehouse_id, patientAppoint.patientId');
                    if($POST['patient_type'] == 'ipd'){
                        $this->db->join('(SELECT id as patientId, uhid, branch_id as branchId FROM patient ORDER BY id) as patientAppoint', 'patientAppoint.uhid=registration.uhid');
                    }else{
                        $this->db->join('(SELECT id as patientId, uhid, branch_id as branchId FROM appointment ORDER BY id) as patientAppoint', 'patientAppoint.uhid=registration.uhid');
                    }
                    $this->db->join('branch', 'branch.id = patientAppoint.branchId');
                    $patientDetails = $this->db->where(['registration.uhid' => $POST['uhid']])->get('registration')->row_array();
                    $order = [
                        'branch_id' => getBranch(), 'patient_uhid' => $POST['uhid'],
                        'contact_no' => $patientDetails['contact_number'], 'customer_name' => $patientDetails['patient'],
                        'email_address' => $patientDetails['email_address'], 'address' => $patientDetails['address'],
                        'dob' => '', 'state' => $patientDetails['state'], 'district' => $patientDetails['city'], 
                        'tehsil' => $patientDetails['tehsil'], 'area' => $patientDetails['area'], 
                        'pin_code' => $patientDetails['pin_code'], 'area_id' => $patientDetails['area_id'],
                        'gender' => $patientDetails['gender'], 'age' => $patientDetails['age'],
                        'discount' => $discount, 'quantity' => 1, 'delivery_charges' => 0.0,
                        'order_price' => 0.01, 'recieved_amount' => 0.01,
                        'transactionid' => '', 'payment_mode' => 'offline',
                        'payment_method' => 'offline', 'payment_date' => date('Y-m-d'),
                        'warehouse_id' => $patientDetails['warehouse_id'],
                        'order_scheme' => serialize([["schemE_ID" => 598, "quantity" => 1, "price" => $totalPrice]]),
                        'order_detail' => serialize($orderDetails), 'order_type' => 'retail',
                        'patient_type' => $POST['patient_type'], 'doctor_id' => $patientDetails['doctor_id'],
                        'added_by' => _allSession('id'), 'group_id' => _allSession('group_id'),
                        'created_at' =>  date('Y-m-d H:i:s'), 'patient_admit_type' => $POST['patient_type'],
                        'crone' => 'no', 'payment' => '', 'doctorPitch' => 0,
                        'remark' => 'this is free gift for review'
                    ];
                 
                    $this->db->trans_begin();
                    $lastOrderId = My_Model::add('orders', $order);
                    if( $lastOrderId ){
                        $totalTax=0;
                        $totalPrice = $value->price;
                        $disPercentage = 100;
                    }

                    foreach($finalOrderProduct as $key => $value){
                        $finalOrderProduct[$key]['order_id'] = $lastOrderId;
                        $finalOrderProduct[$key]['discount'] = number_format($value['discount'], 2, '.', '');
                        $finalPrice = $value['price'] - $finalOrderProduct[$key]['discount'];
                        $finalOrderProduct[$key]['final_price'] = number_format($finalPrice, 2, '.', '');
                        $totalGST = number_format( $finalPrice - ( $finalPrice*( 100/(100+$value['gst_rate']) ) ), 2, '.','');
                        $finalOrderProduct[$key]['gst_price'] = $totalGST;
                        $totalTax+=$totalGST;
                    }

                    if($finalOrderProduct){
                        My_Model::addInArray('order_product', $finalOrderProduct);
                    }

                    $lastSrNo = invoiceLastNo();
                    $latestSrNo = sprintf("%05d", $lastSrNo->serial_no + 1 );
                    $cartCreatedAt = date('Y-m-d H:i:s');
                    $invoice = [
                        'patient_id' => $POST['patient_id'],  'uhid' => $POST['uhid'],
                        'order_id' => $lastOrderId, 'branch_id' => getBranch(),
                        'patient_name' => $order['customer_name'],
                        'patient_type' => ($POST['patient_type'] == 'ipd')? 'non_opd': $POST['patient_type'],
                        'patient_location' => $order['state'], 'patient_address' => $order['address'],
                        'billing_location' => $order['address'], 'company_initials' => 'JS',
                        'year' => date('Y'), 'month' => date('m'), 'serial_no' => $latestSrNo,
                        'payment_type' => 'product', 'payment_status' => 'paid', 
                        'added_by' => _allSession('id'), 'amount_with_tax' => $totalPrice,
                        'amount_without_tax' => ($totalPrice - $totalTax), 'gst_amount' => $totalTax,
                        'created' => $cartCreatedAt
                    ];

                    $invoiceID="JS/".date('Y').'/'.date('m').'/'.$latestSrNo;

                    $lastInvoiceId = My_Model::add('patient_invoices', $invoice);

                    $pushOrder = [
                        "SALE_ID" => $lastOrderId,
                        "H_AGENT_ID" => "0",
                        "Contact_No" => $patientDetails['contact_number'],
                        "PatientId" => $patientDetails['uhid'],
                        "Customer_FName" => $order['customer_name'],
                        "Address" => $order['address'],
                        "AREA_ID" => $order['area_id'],
                        "Gender" => $order['gender']=="Male" ? 'M' : 'F',
                        "DISCOUNT" => $order['discount'],
                        "DELIVERY_CHARGES" => (float)0,
                        "ORDER_PRICE" => $order['order_price'],
                        "ORDER_DATE" => date("Y-m-d", strtotime($cartCreatedAt)),
                        "Warehouse_id" => $order['warehouse_id'],
                        "patientType"=>'O',
                        "orderScheme" => [ ["schemE_ID" => 598, "quantity" => 1, "price" => $order['order_price']] ],
                        "orderProducts" => $orderProducts

                    ];
                    if(WAREHOUSE==1){
                     $kanSoftInsert = $this->Kansoft_api_model->pushretailorder($pushOrder);
                    }else{
                     $kanSoftInsert = $this->Warehouse_api_model->pushretailorder($pushOrder);
                    }
                    $encodePushOrder = json_encode($pushOrder);
                    $kanSoftOrderParam = ['payload_data' => $encodePushOrder, 'reponse_message' => $kanSoftInsert->message];
                    if($kanSoftInsert->status == 1){ 
                        $kanSoftOrderParam += ['response_id'=>$kanSoftInsert->data->id, 'status'=>$kanSoftInsert->status, 
                        'delivery_status'=> 'delivered'];
                    }else{
                        $kanSoftOrderParam += ['status' => 0, 'delivery_status' => 'pending'];
                    }
                    My_Model::edit(['id' => $lastOrderId ], 'orders', $kanSoftOrderParam );
                    $this->db->trans_commit();
                    return ['order_id' => $lastOrderId, 'invoice_id' => $lastInvoiceId];
                    
                }

            }
        }catch(Exception $e){
            _setAlert('error_flash', $e->getMessage(), 1);
        }
    }

    function giftHistory(){
        if( getBranch() == 0 ){
			$data['allBranch'] = $this->Branch_model->get_all_branch();
		}
        $data['_view'] = 'voucher/giftHistory';
        $layout = 'admin';
        $this->load->view("layouts/{$layout}/body",$data); 
    }

    function gitHistoryList(){
        $list = $this->giftListing($_GET);
        $data = [];
		if( $list ){
			foreach ($list as $key => $value) {
                $screenShotUrl = base_url($value->screen_shot);
                $panel = 'admin';
                if(in_array(getBranch(), $this->clinicGroup) ){
                    $panel = 'clinic';
                }
                $orderView = base_url("{$panel}/orders/details/{$value->order_id}");
                $data[] = [
                    ($_GET['start'] + 1 + $key),
                    $value->branchName,
                    $value->patient,
                    $value->uhid,
                    $value->contact_number,
                    "<a target='_blank' href='{$orderView}' class='text-success'>{$value->order_id}</a>",
                    $value->name,
                    "<a class='text-success' target='_blank' href='{$screenShotUrl}'>View</a>",
                    $value->provideBy,
                    date('Y-m-d H:i A')
                ];
			}
		}

		$totalRecord = $this->giftCountRecord($_GET);
		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data
		];
		echo json_encode($json_data);
    }

    function giftGetListing($request){
		$this->db->select('review_gift_records.*, registration.patient, medicine.name, users.name as provideBy, branch.name as branchName')
                ->from('review_gift_records')
                ->join('registration', 'registration.uhid=review_gift_records.uhid', 'LEFT')
                ->join('medicine', 'medicine.id=review_gift_records.medicine_id', 'LEFT')
                ->join('users', 'users.id=review_gift_records.added_by', 'LEFT')
                ->join('branch', 'branch.id=review_gift_records.branch_id', 'LEFT');

		if( getBranch() >  0){
			$this->db->where('review_gift_records.branch_id', getBranch());
		}

		if( !empty($request['columns'][2]['search']['value'] ) ){
			$this->db->where('registration.patient LIKE', "{$request['columns'][2]['search']['value']}%");
		}
        if(!empty($request['columns'][3]['search']['value'] )){
			$this->db->where('review_gift_records.uhid LIKE', "%{$request['columns'][3]['search']['value']}%");
		}
        if(!empty($request['columns'][4]['search']['value'] )){
			$this->db->where('review_gift_records.contact_number LIKE', "%{$request['columns'][4]['search']['value']}%");
		}
        if( !empty($request['columns'][7]['search']['value'] ) ){
            $explodeDate = explode('__',$request['columns'][7]['search']['value']);
            $startDate = $explodeDate[0];
            $endDate = $explodeDate[1];
            $this->db->where('review_gift_records.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
                            ->where('review_gift_records.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
        }else{
            $this->db->where('review_gift_records.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
                            ->where('review_gift_records.created_at <=', date('Y-m-d 23:59:59'));
        }
		if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('review_gift_records.branch_id', $request['columns'][1]['search']['value']);
		}
	}

	function giftCountRecord($request){
		$this->giftGetListing($request);
		return $this->db->count_all_results();
	}

	function giftListing($request){
		$this->giftGetListing($request);
		return $this->db->order_by('review_gift_records.created_at', 'desc')
		->limit($request['length'], $request['start'])->get()->result();
	}
}