<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Api extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->model(['Api_model']); 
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
        $this->load->model('Logs_model');
        $this->load->model('Beds_model');
        $this->load->model('Room_model');
        $this->load->model('Building_model');
        $this->load->model('Branch_model');
    }
    
    function  validateBearerToken(){
		$headers = $this->input->request_headers();
		if( isset($headers['Authorization']) ){
			$token = str_replace('Bearer ', '', $headers['Authorization']);
			if( $token == $this->bearer ){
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
	{ echo "zzzzzzzzzzzzz"; die;
	$this->load->library('guzzle');	
	$client = new GuzzleHttp\Client(); 	

	$res = $client->request('POST', 'http://uatapi.jeenasikho.co.in/api/product/GetAllProduct', [
    'auth' => ['test.dealer', '123456'],
	'header' => ['Distributor_id' => 35, 'Content-Type' => 'application/json', 'Accept' => 'application/json'],
	'json' => ['Product' => 'product']
	 //'form_params' => ['Product' => 'product']
    ]);
	echo "<pre>";
	print_r($res); die;
	
	$res = $client->request('POST', 'http://uatapi.jeenasikho.co.in/api/product/GetAllProduct', [
    'auth' => ['test.dealer', '123456'],
	'header' => ['Distributor_id' => 35],
	 GuzzleHttp\RequestOptions::JSON => ['Product' => 'product']
	 //'form_params' => ['Product' => 'product']
    ]);
	echo "<pre>";
	print_r($res); die;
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
         print_r( $payload);
	}
	
	public function nurse_post()
	{
		 $payload = json_decode($this->input->raw_input_stream, true);
         print_r( $payload);
	}
	
	public function branch_get(){
		$branches =  $this->Api_model->get_all_branch();
		if($branches){
			$this->response([
				'status'  => true,
				'message' => 'Branch List',
				'data'	  => $branches
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No branch were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function branch_all_get(){
		$branches =  $this->Branch_model->get_all_branch();
		if($branches){
			$this->response([
				'status'  => true,
				'message' => 'Branch List',
				'data'	  => $branches
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No branch were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}


	public function country_get(){
		$country =  $this->Api_model->get_country();
		if($country){
			$this->response([
				'status'  => true,
				'message' => 'Country List',
				'data'	  => $country
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Country were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}


	public function state_get(){
		$country_id =  $this->input->get('country_id');
		$states 	=  $this->Api_model->get_state($country_id);
		if($states){
			$this->response([
				'status'  => true,
				'message' => 'State List',
				'data'	  => $states
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No State were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function city_get(){
		$state_id   =  $this->input->get('state_id');
		$cities 	=  $this->Api_model->get_city($state_id);
		if($cities){
			$this->response([
				'status'  => true,
				'message' => 'City List',
				'data'	  => $cities
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No City were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function tehsil_get(){
		$city_id    =  $this->input->get('city_id');
		$tehsils 	=  $this->Api_model->get_tehsil($city_id);
		if($tehsils){
			$this->response([
				'status'  => true,
				'message' => 'Tehsil List',
				'data'	  => $tehsils
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Tehsil were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}
	public function area_get(){
		$tehsil_id    =  $this->input->get('tehsil_id');
		$areas 		  =  $this->Api_model->get_area($tehsil_id);
		if($areas){
			$this->response([
				'status'  => true,
				'message' => 'Area List',
				'data'	  => $areas
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Area were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}


	public function detail_by_pincode_get(){
		$pincode    	  =  $this->input->get('pincode');
		$result 		  =  $this->Api_model->get_detail_by_pincode($pincode);
		if($result){
			$this->response([
				'status'  => true,
				'message' => 'Pincode Detail List',
				'data'	  => $result
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No record found this pincode '.$pincode
			], REST_Controller::HTTP_NOT_FOUND); 
		}
	}

	public function referral_doctor_get(){
		$is_referral    	  =  $this->input->get('is_referral');
		if($is_referral == 'yes'){
			$result 			  =  $this->Doctor_model->get_all_doctor_list();
			if($result){
				$this->response([
					'status'  => true,
					'message' => 'Referral Doctor Detail List',
					'data'	  => $result
				], REST_Controller::HTTP_OK); 

			}else{
				$this->response([
					'status' => FALSE,
					'message' => ''
				], REST_Controller::HTTP_NOT_FOUND); 
			}
		}else{	
			$this->response([
				'status' => FALSE,
				'message' => 'No record found this pincode '.$pincode
			], REST_Controller::HTTP_NOT_FOUND); 
		}
		
	}

	public function patient_type_get(){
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
			'data'	  => $patient_types
		], REST_Controller::HTTP_OK); 
	}

	public function patient_sub_type_get(){
		$type  =  $this->input->get('type');
		if(empty($type)){
			$this->response([
				'status' => FALSE,
				'message' => 'Type Field is required'
			], REST_Controller::HTTP_NOT_FOUND);
		}else{

			$Types = ['CGHS','DGHS','CAPF','RGHS','Punjab Govt Employees','Himachal Govt Employees','TPA','BIS','CWC','CBSE','Air India','MMTC','ECHS'];
			if(in_array($type,$Types)){
				$patient_sub_types = array(
					array('id' => 'IN Service', 'name' => 'IN Service'),
					array('id' => 'Pensioner', 'name' => 'Pensioner'),
					array('id' => 'Autonomous', 'name' => 'Autonomous'),
				);
			}else if($type == 'TPA'){
				$patient_sub_types = array(
					array('id' => 'Yes', 'name' => 'Yes'),
					array('id' => 'No', 'name' => 'No'),
				);
			}
			if(count($patient_sub_types) > 0){
				$this->response([
					'status'  => true,
					'message' => 'Patient Sub Type List',
					'data'	  => $patient_sub_types
				], REST_Controller::HTTP_OK); 
			}else{
				$this->response([
					'status' => FALSE,
					'message' => 'No record found this patient type '
				], REST_Controller::HTTP_NOT_FOUND);
			}
		}
		
		
	}


	public function diagnosis_get(){
		$diagnosis = $this->Diagnosis_model->get_parent_diagnosis_list();
		if($diagnosis){
			$this->response([
				'status'  => true,
				'message' => 'Diagnosis List',
				'data'	  => $diagnosis
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Diagnosis were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function diagnosis_subcategory_get(){
		$diagnose_category 	=  $this->input->get('diagnose_category');
		$result 			=  $this->Api_model->get_diagnosis_subcategory($diagnose_category);

		if($result){
			$this->response([
				'status'  => true,
				'message' => 'Diagnosis sub category List',
				'data'	  => $result
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Diagnosis sub category were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}
	
	 public function add_prebooking_post(){
	     //print_r($_POST);die;
		$loginUserID=775;
		$UserGroupID=26;
		if(isset($_POST) && count($_POST) > 0){

			$this->form_validation->set_rules('branch_id', 'Branch ID', 'trim|required|callback_check_branch_validation');
			$this->form_validation->set_rules('patient', 'Parent Name', 'trim|required');
			$this->form_validation->set_rules('gender', 'Gender', 'trim|required|callback_check_gender');
			$this->form_validation->set_rules('age', 'Age', 'trim|required|numeric');
			$this->form_validation->set_rules('contact_number', 'Contact Number', 'trim|required|regex_match[/^\d{10}$/]', array('regex_match' => 'The {field} field must be a valid 10-digit phone number.'));
			//$this->form_validation->set_rules('email_address', 'Email Address', 'trim|valid_email');
			$this->form_validation->set_rules('pin_code', 'Pincode', 'trim|required|exact_length[6]|numeric');
			$this->form_validation->set_rules('address', 'Address', 'trim|required');
			$this->form_validation->set_rules('area', 'Area', 'trim|required');
			$this->form_validation->set_rules('tehsil', 'Tehsil', 'trim|required');
			$this->form_validation->set_rules('city', 'City', 'trim|required');
			$this->form_validation->set_rules('state', 'State', 'trim|required');
			$this->form_validation->set_rules('country', 'Country', 'trim|required');
			// $this->form_validation->set_rules('marital_status', 'Marital Status', 'trim|required');
			$this->form_validation->set_rules('patient_type', 'Patient Type', 'trim|required');
			$this->form_validation->set_rules('diagnosis', 'Diagnosis', 'trim|required');
			// $this->form_validation->set_rules('sub_diagnosis', 'Sub Diagnosis', 'trim|required');
			$this->form_validation->set_rules('booking_type', 'Booking Type', 'trim|required|callback_check_type');

			// $this->form_validation->set_rules('appointment_date', 'appointment Date', 'trim|required');
			// $this->form_validation->set_rules('appointment_time', 'appointment Time', 'trim|required');
			$this->form_validation->set_rules('remark', 'Remark', 'trim|required');
			$this->form_validation->set_rules('source_uuid', 'Source uuid', 'trim|required');
			$this->form_validation->set_rules('source', 'Source', 'trim|required');

			if(!$this->form_validation->run()) {
				$error = $this->form_validation->error_array();
				$error = array_values($error);
				if(isset($error[0])){
					$error_message =  $error[0];
				}else{
					$error_message = 'Something went wrong.please try again';
				}

				$this->response([
					'status' => FALSE,
					'message' => $error_message,
				],  REST_Controller::HTTP_OK);
			}else{
				$regType= $this->input->post('booking_type');
				
			
				$params = array(
			   'branch_id' => html_escape($this->input->post('branch_id')),
			   'patient' => html_escape($this->input->post('prefix')).' '.html_escape($this->input->post('patient')),
			   'doctor_id' => 0,
			   'parent_name' => html_escape($this->input->post('parent_name')),
			   'gender' => html_escape($this->input->post('gender')),
			   'age' => html_escape($this->input->post('patient_age')),
			   'contact_number' => html_escape($this->input->post('contact_number')),
			   'email_address' => html_escape($this->input->post('email_address')),
			   'pin_code' => html_escape($this->input->post('pin_code')),
			   'address' => html_escape($this->input->post('address')),
			   'area_id' => html_escape($this->input->post('area_id')),
			   'tehsil' => html_escape($this->input->post('tehsil')),
			   'city' => html_escape($this->input->post('city')),
			   'state' => html_escape($this->input->post('state')),
			   'country' => html_escape($this->input->post('country')),
			   'marital_status' => html_escape($this->input->post('marital_status')),
			   'addiction' => serialize($this->input->post('addiction')),
			   'patient_type' => html_escape($this->input->post('patient_type')),
			   'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			   'benificiary_id' => html_escape($this->input->post('benificiary_id')),
			   'insurance_company' => html_escape($this->input->post('insurance_company')),
			   'ayush_covered' => html_escape($this->input->post('ayush_covered')),
			   'patient_ward_type' => html_escape($this->input->post('patient_ward_type')),
			   'diagnosis' => html_escape($this->input->post('diagnosis')),
			   'sub_diagnosis' => html_escape($this->input->post('sub_diagnosis')),
			   'booking_type'	=>$regType,
			   'appointment_date' => html_escape($this->input->post('appointment_date')),
			   'appointment_time' => html_escape($this->input->post('appointment_time')),
			   'package_id' => '',
			   'package_start_date' => '',
			   'package_end_date' => '',
			   'remark' => html_escape($this->input->post('remark')),
			   'added_by'	=>$loginUserID,
			   'source_uuid' => html_escape($this->input->post('source_uuid')),
				 'source' => html_escape($this->input->post('source')),
			   );

			   $areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
			   if($areaName){
				$params['area']=$areaName;
			   }
               

			   $check_pre_booking = $this->Api_model->exist_prebooking($params['source_uuid']);
			   if($check_pre_booking == 0){
				$registration_id = $this->Prebooking_model->add_prebooking($params);
				if($registration_id){
					$price= html_escape($this->input->post('advance_amount'));
					if($price>0){
					   $amtParams = array(
						 'uhid' => 'PRE',
						 'pre_booking_id' => $registration_id,
						 'title' => "Pre Booking",
						 'price' => html_escape($this->input->post('advance_amount')),
						 'mode' => html_escape($this->input->post('payment_mode')),
						 'payment_method' => html_escape($this->input->post('payment_method')),
						 'transaction_id' => html_escape($this->input->post('transaction_id')),
						 'transaction_date' => html_escape($this->input->post('transaction_date')),
						 'status'	=> 'paid',
						 'remark' => 'Pre Booking Amount',
						 'patient_type' => $regType,
						 'pre_booking' => 'yes',
						 'added_by'	=> $loginUserID,
						 'group_id' => $UserGroupID,

						 );
					  $payment=$this->Payment_model->add_patient_payment($amtParams);
					}
				}

				$this->response([
					'status'  => true,
					'message' => 'Pre-booking registration added successfully',
					'data'    => ''
				], REST_Controller::HTTP_OK);
			   }else{
				 $result = $this->Api_model->update_prebooking($params['source_uuid'],$params);
				if($result){

					$this->response([
						'status'  => true,
						'message' => 'Pre-booking registration updated successfully',
						'data'    => ''
					], REST_Controller::HTTP_OK);

				}


			   }



			}


		}
   }
   
   //pre-booking validation

   public function check_branch_validation($value) {
    if(!is_numeric($value)){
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


	public function check_type($value) {
		$allowed_types = array('opd', 'ipd', 'day_care');
		if (!in_array($value, $allowed_types)) {
			$this->form_validation->set_message('check_type', 'The {field} field must be one of: opd, ipd, day_care.');
			return FALSE;
		}
		return TRUE;
	}
	public function check_gender($value) {
		$allowed_gender = array('Male', 'Female',);
		if (!in_array($value, $allowed_gender)) {
			$this->form_validation->set_message('check_gender', 'The {field} field must be one of: Male, Female.');
			return FALSE;
		}
		return TRUE;
	}
	
	public function check_prebooking_post(){
		if(isset($_POST) && count($_POST) > 0){
		       $params = array( 'source_uuid' => html_escape($this->input->post('source_uuid')));
		     	$check_pre_booking = $this->Api_model->exist_prebooking($params['source_uuid']);
			   if($check_pre_booking == 0){
			       	$this->response([
					'status'  => false,
					'message' => 'Pre-booking registration not found',
					'data'    => 0
				], REST_Controller::HTTP_OK);
			   }else{
			       $this->response([
					'status'  => true,
					'message' => 'Pre-booking registration has been done',
					'data'    => 1
				], REST_Controller::HTTP_OK);
			   }
		}
    }
	
   	public function createEasyEcomOrder_post(){ 
   	 	    $headerData = $this->input->request_headers();
   	 	    //$headParams = array('payload_data' => json_encode($headerData));
   	 	    //$this->db->insert('crm_test',$headParams);
   	 	    if($headerData['Access-Token']=='JS14014'){
   	 	     $getJsonData = $this->security->xss_clean($this->input->raw_input_stream); 
   	 	     $bodyParams = array('payload_data' => $getJsonData);
   	 	     $this->db->insert('crm_test',$bodyParams);
   	 	     die;
   	 	     $request = json_decode(trim($getJsonData), TRUE);
   	 	     $ExistOrderID=$this->Api_model->getEasyEcomOrderExist($request['orders'][0]['order_id']);
   	 	     if(!empty($request) && empty($ExistOrderID)){
   	 	      $param='';
   	 	      $orderArr1=array();
   	 	      $orderProductArr=array();
   	 	      $order=$request['orders'][0];
   	 	      $customerName=$order['customer_name'] ? $order['customer_name'] : 'EasyEcome';
   	 	      $param=array('easyecom_order_id'=>$order['order_id'],'customer_name'=>$customerName,'email'=>$order['email'],'address_line_1'=>$order['address_line_1'],'address_line_2'=>$order['address_line_2'],'city'=>$order['city'],'state'=>$order['state'],'country'=>$order['country'],'pin_code'=>$order['pin_code'],'order_quantity'=>$order['order_quantity'],'total_amount'=>$order['total_amount'],'total_shipping_charge'=>$order['total_shipping_charge'],'total_discount'=>$order['total_discount'],'payment_mode'=>$order['payment_mode'],'order_date'=>$order['order_date'],'easyecom_payload'=>json_encode($order));
		      $orderID=$this->Api_model->CreateEasyEcomOrder($param);
		      foreach($order['suborders'] as $subOrder){ 
		            $productDetails=$this->Warehouse_model->get_crm_product_id_by_sku($subOrder['AccountingSku']);
		            //$productDetails['product_id'];
		            $medicineDetails=$this->Medicine_model->get_medicine_by_product_id($productDetails['product_id']);
		             //$orderArr2=array('producT_ID'=>$subOrder['product_id'],'quantity'=>$subOrder['item_quantity'],'barcode'=>'');
		           $orderArr2=array('producT_ID'=>$medicineDetails['product_id'],'quantity'=>$subOrder['item_quantity'],'barcode'=>'');
                   $orderArray[]=array_merge($orderArr1, $orderArr2);
                    for($i=1;$i<=$subOrder['item_quantity'];$i++){
                       $discount=$subOrder['mrp']-$subOrder['selling_price'];
				       $orderProduct=array('medicine_id'=>$medicineDetails['id'],'product_id'=>$medicineDetails['product_id'],'medicine_name'=>$medicineDetails['name'],'unit_price'=>$medicineDetails['price'],'price'=>$medicineDetails['price'],'quantity'=>1,'barcode'=>'','prodcode'=>$medicineDetails['prodcode'],'hsn_code'=>$medicineDetails['hsn_code'],'gst_rate'=>$medicineDetails['gst_rate'],'s_tax'=>$medicineDetails['s_tax'],'c_tax'=>$medicineDetails['c_tax'],'final_price'=>round($subOrder['selling_price'],2),'discount'=>round($discount,2),'gst_price'=>round($subOrder['tax'], 2));
				       $finalOrderProduct[]=array_merge($orderProductArr, $orderProduct);
				       $totalDiscount+=$discount;
				      }
			    }
			  if(!empty($finalOrderProduct)){  
		    //start Save to order table 
              $area=$this->Api_model->get_area_by_pincode($order['pin_code']);
              $lastContact=$this->Api_model->get_last_order_contact_bybranch(EASYECOM_BRANCH_ID);
              $orderType=$order['payment_mode']=='COD' ? 'cod' : 'prepaid';
              if($orderType=='prepaid'){ $advancAmount=$order['total_amount']; }else{ $advancAmount=0; } 
              $newContact="1010".substr($lastContact,4)+1;
              $newOrder=array();
			  $newOrder['branch_id']=EASYECOM_BRANCH_ID;
			  $newOrder['contact_no']=(string)$newContact;
			  $newOrder['patient_admit_type']='O';
			  $newOrder['doctor_name']='Easycome';
			  $newOrder['customer_name']=$customerName;
			  $newOrder['email_address']=$order['email'];
			  $newOrder['gender'] = '';
			  $newOrder['age'] = '';
			  $newOrder['dob'] = '';
			  $newOrder['address']=$order['address_line_1'].' '.$order['address_line_2'];
			  $newOrder['state']=$order['state'];
			  $newOrder['district']='';
			  $newOrder['tehsil']=$order['city'];
			  $newOrder['area']=$area['name'];
			  $newOrder['area_id']=216071;
			  $newOrder['pin_code']=$order['pin_code'];
			  $newOrder['landmark'] = '';
			  $newOrder['quantity'] =  $order['order_quantity'];
			  $newOrder['disposition_remark'] = '';
			  $newOrder['order_price']=round($order['total_amount'],2);
			  $newOrder['discount']=round($totalDiscount,2);
			  $newOrder['discount_approved_by']='509';
			  $newOrder['advance_amount']=$advancAmount;
			  $newOrder['recieved_amount']=$order['total_amount'];
			  $newOrder['payment_mode']=$order['payment_mode'];
			  $newOrder['payment_method']=$order['payment_mode'];
			  $newOrder['delivery_charges'] = $order['total_shipping_charge'];
			  $newOrder['created_at'] = $order['order_date'];
			  $newOrder['warehouse_id']=849;
			  $newOrder['order_type']=$orderType;
			  $newOrder['remark'] = $order['marketplace'];
			  $orderId = $this->Order_model->add_retail_order($newOrder);
			  //echo $this->db->last_query();
			  //die;
			   if($orderId){
				$totalTax=0;
				 foreach($finalOrderProduct as $key=>$orderProduct){
                 $finalOrderProduct[$key]['order_id']=$orderId;
				 $totalTax+=$totalGST;
				}
				if($finalOrderProduct){
				  $this->Order_model->add_order_product($finalOrderProduct);
				}
				
				$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['order_id']=$orderId;
				$invoice['branch_id']=EASYECOM_BRANCH_ID;
				$invoice['patient_name']=$customerName;
				$invoice['patient_location']=$order['state'];
				$invoice['patient_address']=$order['address_line_1'].' '.$order['address_line_2'];
				$invoice['billing_location']=$order['address_line_1'].' '.$order['address_line_2'];
				$invoice['company_initials']='JS';
				$invoice['year']=date('Y');
				$invoice['month']=date('m');
				$invoice['serial_no']=$newSerialNo;
				$invoice['payment_type']='product';
				$invoice['payment_status']='paid';
				$invoice['added_by']='';
				$invoiceID="JS/".date('Y').'/'.date('m').'/'.$newSerialNo;
				$invoice['amount_with_tax']=round($order['total_amount'],2);
				$invoice['amount_without_tax']=$order['total_amount']-$order['total_tax'];
				$invoice['gst_amount']=round($order['total_tax'],2);
				$invoice['patient_type']='Easyecom';
				$invoice['created']=$order['order_date'];
				
				$newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
				if($newInvoiceID>0){
				$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => (string)$newContact,
				"Customer_FName" => $customerName,
				"Address" => $order['address_line_1'].' '.$order['address_line_2'],
				"Gender" => "M",
				"Age" => "",
				"AREA_ID" => 216071,
				"Landmark" => '',
				"Disposition_Remark" => $order['marketplace'],
				"ORDER_PRICE" => round($order['total_amount'],2),
				"DISCOUNT" => round($totalDiscount,2),
                "DELIVERY_CHARGES" => $order['total_shipping_charge'],
				"AdvanceAmount" => $advancAmount,
				"ORDER_DATE" => date("Y-m-d", strtotime($order['order_date'])),
				"Warehouse_id" => 849,
				"patientType"=>'O',
				"orderProducts" => $orderArray
				);
				
				$getRetail = $this->Kansoft_api_model->pushEasyecomrOrder($orderType,$pushOrder);
				 $pushOrderData=json_encode($pushOrder);
				 if($getRetail->status==1){
				   $delivery_status='new'; 
				   $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status);
				   $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				  }else{
                  $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				  $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				 }
				}
              //End Save to order table 
              //log_message('info', 'SKB'.$param);
              $updparam=array();
               $updparam['order_id']=$orderId;
               $updparam['kansoft_order_id']=$getRetail->data->id;
               $updparam['contact_num']=$newContact;
               $orderID=$this->Api_model->UpdateEasyEcomOrder($order['order_id'],$updparam);
               $orderID=0;
              if($orderID > 0){
			       	$this->response([
					'status'  => true,
					'message' => 'Order created successfully',
					'data'    => 1
				], REST_Controller::HTTP_OK);
			   }else{
			       $this->response([
					'status'  => false,
					'message' => 'Order can not create',
					'data'    => 0
				], REST_Controller::HTTP_OK);
			   }
              
			  }
			  
   	 	     }
               
   	 	    }
   	 	}else{
   	 	     $this->response([
					'status'  => false,
					'message' => 'Access-Token Error',
					'data'    => 0
				], REST_Controller::HTTP_OK);
   	 	    
   	 	}
 	}


	public function bed_get(){
		$beds =  $this->Beds_model->get_all_bed();
		if($beds){
			$this->response([
				'status'  => true,
				'message' => 'Bed List',
				'data'	  => $beds
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Bed were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function floor_get(){
		$floors =  $this->Room_model->get_all_floor();
		if($floors){
			$this->response([
				'status'  => true,
				'message' => 'Floor List',
				'data'	  => $floors
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Floor were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function room_get(){
		$rooms =  $this->Room_model->get_rooms();
		if($rooms){
			$this->response([
				'status'  => true,
				'message' => 'Room List',
				'data'	  => $rooms
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Room were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function building_get(){
		$building =  $this->Building_model->get_all_building();
		if($building){
			$this->response([
				'status'  => true,
				'message' => 'Building List',
				'data'	  => $building
			], REST_Controller::HTTP_OK); 

		}else{
			$this->response([
				'status' => FALSE,
				'message' => 'No Building were found'
			], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
		}
	}

	public function productlist_get(){
		$query = $this->db->select('product_id')
                       ->from('medicine')
                       ->group_by('product_id')
                       ->get();
		$results = $query->result();
		if($results){
			$product_id = [];
			foreach ($results as $key => $product) {
				$product_id[] = $product->product_id;
			}
		}
		asort($product_id);
		$product_ids = array_values($product_id);
		$final_results = [];
		foreach ($product_ids as $productid) {
		$row = $this->db->select("medicine.*,
                             CASE
                                 WHEN services.product_id IS NOT NULL THEN 'service'
                                 ELSE 'product'
                             END AS p_type")
                    ->from('medicine')
                    ->join('services', 'services.product_id = medicine.product_id', 'left')
                    ->where('medicine.product_id', $productid)
                    ->get()
                    ->row_array();
			if ($row) {
				$final_results[] = $row;
			}
		}
		
		$this->response([
			'status'  => true,
			'message' => 'Product id',
			'data'    => $final_results
		], REST_Controller::HTTP_OK);
	}
	
	
	public function serviceslist_get(){
		$query = $this->db->select('product_id')
                       ->from('services')
                       ->group_by('product_id')
                       ->get();
		$results = $query->result();
		if($results){
			$product_id = [];
			foreach ($results as $key => $product) {
				$product_id[] = $product->product_id;
			}
		}
		asort($product_id);
		$product_ids = array_values($product_id);
		$final_results = [];
		foreach ($product_ids as $productid) {
			$row = $this->db->select('*')
							->from('services')
							->where('product_id', $productid)
							->get()
							->row_array();
			if ($row) {
				$final_results[] = $row;
			}
		}
		
		$this->response([
			'status'  => true,
			'message' => 'Product id',
			'data'    => $final_results
		], REST_Controller::HTTP_OK);
	}
	
	public function branch_product_get() {
		// Get branch_id from query string
		$branch_id = $this->input->get('branch_id'); // ?branch_id=225

		if (!$branch_id) {
			$this->response([
				'status'  => false,
				'message' => 'Branch ID is required',
				'data'    => []
			], REST_Controller::HTTP_BAD_REQUEST);
			return;
		}

		$this->db->select('m.branch_id, m.product_id, m.quantity, m.price, m.is_active')
				->from('medicine m')
				
				->where('m.branch_id', $branch_id)
				->where('m.name IS NOT NULL')
				->where('m.prodcode IS NOT NULL')
				->where('m.price IS NOT NULL')
				->where('m.hsn_code IS NOT NULL');
        
			$query = $this->db->get();
			$barcode   = $this->db->select('m.branch_id, m.product_id, m.barcode')->from('medicine_barcode_detail m')->where('m.status', 'active')->where('m.branch_id', $branch_id)->get();
			$barcode_result = $barcode->result();
			$results = $query->result();
			$count   = $query->num_rows();
			$brcount   = $barcode->num_rows();
			$this->response([
				'status'     => true,
				'message'    => 'Branch Product List',
				'data'       => $results,
				'barcode'       => $barcode_result,
				'brcount'      => $brcount,
				'count'      => $count,
			], REST_Controller::HTTP_OK);
	}


	public function branch_list_get(){
		$query = $this->db->select('*')
                   ->from('branch')
                   ->order_by('id', 'ASC')
                   ->get();
		$results = $query->result();
		$this->response([
			'status'  => true,
			'message' => 'Branch List',
			'data'    => $results
		], REST_Controller::HTTP_OK);
	}

	public function test_post(){
		$headerData = $this->input->request_headers();  
        $authHeader = $headers['Authorization'];
        
        pre($headerData);die;
	}
 	
 	
 	  
  
}
