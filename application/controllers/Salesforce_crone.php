<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Sandeep Kumar
 * Desc:Salesforce Crone Page
 */
class Salesforce_crone extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url');
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->helper(array('cookie', 'url', 'comman_helper'));
			 $this->load->database();
			 $this->load->model('Kansoft_api_model');
			 $this->load->model('Branch_model');
			 $this->load->model('Order_model');
			 $this->load->model('Wallet_model');
			 $this->load->model('Diagnosis_model');
			 $this->load->model('Import_model');
			 $this->load->model('Warehouse_model');
			 $this->load->model('Salesforce_to_hiims');
			 $this->load->model('Registration_model'); 
			 $this->load->model('Doctor_model');
			 	$this->load->model('Configuration_model');
		}
	/**
	 * Index Page for this controller.
	 *
	 */

     function createSalesForceMasterProduct(){  
          //$this->Kansoft_api_model->cron_logs("SalesForce Product Master");
          $method= "POST";
          $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
		  $apiUrl= $tokenResult['instance_url']."/services/apexrest/createproduct"; 
		  //print_r($tokenResult); die;
          $token= $tokenResult['access_token'];

		  if(!empty($token)){
          $masterProducts=$this->Salesforce_to_hiims->get_hiims_master_products();
	      foreach($masterProducts as $product){
			  $totalQty=$product['total'] ? $product["total"] : 0;
              $params=[
                "productName"=>$product['name'],
                "productCode"=> trim($product['sku']),
				"description" => $product['description'],
				"unitPrice"  => trim($product['cost']),
				"hsncode" => $product['product_tax_code'],
                "category"=>  $product['category'],
				"subcategory"=>  $product['category'],
				"remainingquantity"=>  trim($totalQty),
				"quantity"=>  trim($totalQty),
				"producttype"=>  "Medicine",
				"productid"=>  trim($product['product_id']),
				"cTax"=> 0,
				"cessTax"=> 0,
				"sTax"=>  0,
				"gstRate"=>  $product['tax_rule_name'],
				"isActive" => $product['is_active'] === "Y" ? true : false,
				"isProductMapped" => $product['is_active'] === "Y" ? true : false
			     ];
				 //pre(json_encode($params)); 
				 //die;
			    $response=SaleForceApiRequest([$params], $token, $apiUrl, $method);
				//pre($response); 
			    $this->Salesforce_to_hiims->updateCroneStatuscrmProduct($product['id']);
				sleep(1);
           }
         
        }else{ echo "No Toaken Found"; }
     }

	function createSalesForceOrder(){
		//$this->Kansoft_api_model->cron_logs("Create SalesForce Order Product");
		$method= "POST";
		$tokenResult = $this->Salesforce_to_hiims->get_latest_token();
		$token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/apexrest/createorder"; 
		if(!empty($token)){
		$configuration = $this->Configuration_model->get_configuration();
	   	$getOrders=$this->Salesforce_to_hiims->get_hiims_order($configuration['reg_crone']);
		//pre($getOrders);
	    if(!empty($getOrders)){
			$counter = 0;
			$salesforcersgistration = true;
		   foreach($getOrders as $order){ 
			if(empty($order['sf_order_id'])){
			   $productParams=[];	
			   $getOrderProducts=$this->Salesforce_to_hiims->get_hiims_order_product($order['id']);
			    foreach ($getOrderProducts as $orderProduct) {
                    $productCode = $orderProduct['prodcode'];
                    if (isset($productParams[$productCode])) {
                        $productParams[$productCode]['quantity'] += $orderProduct['quantity'];
                    } else {
                        $productParams[$productCode] = ['productCode'=>$productCode,'quantity'=>$orderProduct['quantity'],'unitPrice'=>0];
                    }
                }
                $productParams = array_values($productParams);
				if(!empty($order['patient_uhid'])){
					$exist = $this->check_uhid_salesforce($token, $order['patient_uhid']);
					$exist = json_decode($exist,true);
					if(isset($exist) && $exist['totalSize'] == 0){
						$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
                    	if (!empty($check_patient_uhid)) {
							$data =  $this->SaleforcePushRegisterationData($check_patient_uhid,$check_patient_uhid['id'],$order['patient_uhid']);
							if($data){
								$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);

								$saleforce_registrationid = $check_patient_uhid['saleforce_registrationid'];
								if(!empty($saleforce_registrationid)){
									$salesforcersgistration = true;
								}else{
									$salesforcersgistration = false;
								}
							}
						}
					}else{
						$salesforcersgistration = true;
	
					}

				}
				if(empty($order['patient_uhid'])){
					$noexitsUser = [
						'PatientName' => $order['customer_name'] ? $order['customer_name'] : 'dummyuser_'.time()
					];
					$salesforcersgistration = true;

				}
		     if($salesforcersgistration == true){
				if($order['patient_uhid']){
				$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
				$saleforceRegistrationid=$check_patient_uhid['saleforce_registrationid'];
				}else{
	               $saleforceRegistrationid="";
				}
				
			  $orderPrice=$order['order_price'];	
		 	  $params = [
				"patientuhId" => $order['patient_uhid'] ? $order['patient_uhid'] : 'JSDUMMY',
				"patientNumber" => $order['contact_no'],
				"discount" => 0,
				"discountAmount" => $order['discount'],
				"paymenttype" => 'Domestic',
				"warehouseId" => $order['warehouse_id'],
				"sellType" => $order['sell_type'],
				"paymentmethod" => 'Online',
				"orderType" => $order['order_type'],
				"status" => $order['order_type']=='retail' ? "New Order" : "New Order",
				"Billing_Address__c" => $order['address'],
				"Billing_Pincode" => $order['area_id'],
				"Shipping_Address__c" => $order['address'],
				"Shipping_Pincode" => $order['area_id'],
				"deliveryStatus" => $order['delivery_status'],
				"deliveryCharges" => $order['delivery_charges'],
				"deliveryRemark" => $order['delivery_remark'],
				"returnStatus" => $order['return_status'],
				"franchiseId" => $order['franchise_id'], 
				"paidamount" => $orderPrice,
				"areaId" => $order['area_id'],
				"OrderDate" => date('Y-m-d', strtotime($order['created_at'])),
				"HimsOrderID" => $order['id'],
				"products" => $productParams,
				"accountsfid" => $saleforceRegistrationid,
				"kansoft_id"=>$order['response_id'],
				"CHDId" => $order['branch_id'],
				"invoiceNumber" => stripslashes("JS/".$order['year']."/".$order['month']."/".$order['serial_no'])

			  ];

			  if(empty($order['patient_uhid'])){
			  	$Newparams = array_merge($params,$noexitsUser);
			  }else{
			  	$Newparams = $params;
			  }
     
				$response=SaleForceApiRequest($Newparams, $token, $apiUrl, $method);
				if ($response['http_code'] == 200 || $response['http_code'] == 201) {
					$data = json_decode($response['body'], true);
					$dataarr = [
						'order_id'   => $order['id'],
						'saleforce_order_id'    => $data['orderId'],
						'uhid' => $order['patient_uhid'],
						'contact_number' => $order['contact_no'],
						'payload_data'  => json_encode($Newparams),
						'message' => 'Order created successfully',
						'order_type' => $order['order_type'],
						'status' => 'success',
						'source' => 'H2S',
					];
					$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$ordParams=[
						'sf_order_id' => $data['orderId'],
						'saleforce_crone' => 'yes',
						'api_source' => 'H2S'
					];
					$this->Salesforce_to_hiims->update_hiims_order($order['id'],$ordParams);
					//$this->Kansoft_api_model->cron_logs("Create SalesForce Order =".$order['id']);
					if($lastID){
					$ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
					$logData = [
						'post_id'   =>  $lastID,
						'end_point' => 'create_order',
						'pay_load'  => json_encode($Newparams),
						'response'  => $response['body'],
						'ip_address'=> $ip_address,
						'source'    => 'H2S',
						'status'    => 'success',
						'error_code'=> $response['http_code']
					];
					checkSfApiLogs($logData);
					}
				}else{

					$orderDetail = $this->Salesforce_to_hiims->get_order($order['id']);
					if(empty($orderDetail['sf_order_id'])){
						$data = json_decode($result['body'], true);
						$dataarr = [
							'order_id'   => $order['id'],
							'saleforce_order_id'    => 0,
							'uhid' => $order['patient_uhid'],
							'contact_number' => $order['contact_no'],
							'payload_data'  => json_encode($Newparams),
							'message' => $response['body'],
							'order_type' => $order['order_type'],
							'status' => 'failed',
							'source' => 'H2S',
						];
						$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
						$ordParams=[
							'sf_order_id' => 0,
							'saleforce_crone' => 'failed',
							'api_source' => 'H2S'
						];
						$this->Salesforce_to_hiims->update_hiims_order($order['id'],$ordParams);
						if($lastID){
							$ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
							$logData = [
								'post_id'   => $lastID,
								'end_point' => 'create_order',
								'pay_load'  => json_encode($Newparams),
								'response'  => $response['body'],
								'ip_address'=> $ip_address,
								'source'    => 'H2S',
								'status'    => 'failed',
								'error_code'=> $response['http_code']
							];
							checkSfApiLogs($logData);
						}
					}
					
				}
				
		  	}
		}
		  	$counter++;
			if($counter % 5 === 0) {
			sleep(1);
			}
	     }
		
	    }else{ echo "No Order Found"; }
	  }else{ echo "No Toaken Found"; }
   }
   
   function createTodaySalesForceOrder(){
		//$this->Kansoft_api_model->cron_logs("Create SalesForce Today Order Product");
		$method= "POST";
		$tokenResult = $this->Salesforce_to_hiims->get_latest_token();
		$token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/apexrest/createorder"; 
		if(!empty($token)){
		$configuration = $this->Configuration_model->get_configuration();
	   	$getOrders=$this->Salesforce_to_hiims->get_hiims_today_order($configuration['sale_cron']);
		pre($getOrders);
	  	if(!empty($getOrders)){
			$salesforcersgistration = true;
			$counter = 0;

		   foreach($getOrders as $order){ 
			if(empty($order['sf_order_id'])){
			   $productParams=[];	
			   $getOrderProducts=$this->Salesforce_to_hiims->get_hiims_order_product($order['id']);
 			    foreach ($getOrderProducts as $orderProduct) {
                    $productCode = $orderProduct['prodcode'];
                    if (isset($productParams[$productCode])) {
                        $productParams[$productCode]['quantity'] += $orderProduct['quantity'];
                    } else {
                        $productParams[$productCode] = ['productCode'=>$productCode,'quantity'=>$orderProduct['quantity'],'unitPrice'=>0];
                    }
                }
                $productParams = array_values($productParams);
				if(!empty($order['patient_uhid'])){
					$exist = $this->check_uhid_salesforce($token, $order['patient_uhid']);
					$exist = json_decode($exist,true);
					if(isset($exist) && $exist['totalSize'] == 0){
						$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);

						if (!empty($check_patient_uhid)) {
							$data =  $this->SaleforcePushRegisterationData($check_patient_uhid,$check_patient_uhid['id'],$order['patient_uhid']);
							
							if($data){
								$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);

								$saleforce_registrationid = $check_patient_uhid['saleforce_registrationid'];
								if(!empty($saleforce_registrationid)){
									$salesforcersgistration = true;
								}else{
									$salesforcersgistration = false;
								}
							}
						}
					}else{
						$salesforcersgistration = true;
	
					}

				}
				if(empty($order['patient_uhid'])){
					$noexitsUser = [
						'PatientName' => $order['customer_name'] ? $order['customer_name'] : 'dummyuser_'.time()
					];
					$salesforcersgistration = true;

				}
				
             if($salesforcersgistration == true){
			 
			  if($order['patient_uhid']){
				$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
				 $saleforceRegistrationid=$check_patient_uhid['saleforce_registrationid'];
				}else{
	             $saleforceRegistrationid="";
				}
 				$orderPrice=$order['order_price'];

		 	  $params = [
				"patientuhId" => $order['patient_uhid'] ? $order['patient_uhid'] : 'JSDUMMY',
				"patientNumber" => $order['contact_no'],
				"discount" => 0,
				"discountAmount" => $order['discount'],
				"paymenttype" => 'Domestic',
				"warehouseId" => $order['warehouse_id'],
				"sellType" => $order['sell_type'],
				"paymentmethod" => 'Online',
				"orderType" => $order['order_type'],
				"status" => $order['order_type']=='retail' ? "New Order" : "New Order",
				"Billing_Address__c" => $order['address'],
				"Billing_Pincode" => $order['area_id'],
				"Shipping_Address__c" => $order['address'],
				"Shipping_Pincode" => $order['area_id'],
				"deliveryStatus" => $order['delivery_status'],
				"deliveryCharges" => $order['delivery_charges'],
				"deliveryRemark" => $order['delivery_remark'],
				"returnStatus" => $order['return_status'],
				"franchiseId" => $order['franchise_id'], 
				"paidamount" => $orderPrice,
				"areaId" => $order['area_id'],
				"OrderDate" => date('Y-m-d', strtotime($order['created_at'])),
				"HimsOrderID" => $order['id'],
				"products" => $productParams,
				"accountsfid" => $saleforceRegistrationid,
				"TreatmentID"=>$order['patient_id'],
				"TreatmentType"=>$order['patient_data'],
				"kansoft_id"=>$order['response_id'],
				"CHDId" => $order['branch_id'],
				"invoiceNumber" => stripslashes("JS/".$order['year']."/".$order['month']."/".$order['serial_no'])
			  ];

			  if(empty($order['patient_uhid'])){
			  $Newparams = array_merge($params,$noexitsUser);
			  }else{
			  $Newparams = $params;
			  }

				$response=SaleForceApiRequest($Newparams, $token, $apiUrl, $method);
			
				if ($response['http_code'] == 200 || $response['http_code'] == 201) {
					$data = json_decode($response['body'], true);
					$dataarr = [
						'order_id'   => $order['id'],
						'saleforce_order_id'    => $data['orderId'],
						'uhid' => $order['patient_uhid'],
						'contact_number' => $order['contact_no'],
						'payload_data'  => json_encode($Newparams),
						'message' => 'Order created successfully',
						'order_type' => $order['order_type'],
						'status' => 'success',
						'source' => 'H2S',
					];
					$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$ordParams=[
						'sf_order_id' => $data['orderId'],
						'saleforce_crone' => 'yes',
						'api_source' => 'H2S'
					];
					$this->Salesforce_to_hiims->update_hiims_order($order['id'],$ordParams);
					//$this->Kansoft_api_model->cron_logs("Create SalesForce Today Order = ".$order['id']);
					if($lastID){
					$ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
					$logData = [
						'post_id'   =>  $lastID,
						'end_point' => 'create_order',
						'pay_load'  => json_encode($Newparams),
						'response'  => $response['body'],
						'ip_address'=> $ip_address,
						'source'    => 'H2S',
						'status'    => 'success',
						'error_code'=> $response['http_code']
					];
					checkSfApiLogs($logData);
					}
				}else{

					$orderDetail = $this->Salesforce_to_hiims->get_order($order['id']);
					if(empty($orderDetail['sf_order_id'])){
						$data = json_decode($result['body'], true);
						$dataarr = [
							'order_id'   => $order['id'],
							'saleforce_order_id'    => 0,
							'uhid' => $order['patient_uhid'],
							'contact_number' => $order['contact_no'],
							'payload_data'  => json_encode($Newparams),
							'message' => $response['body'],
							'order_type' => $order['order_type'],
							'status' => 'failed',
							'source' => 'H2S',
						];
						$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
						$ordParams=[
							'sf_order_id' => 0,
							'saleforce_crone' => 'failed',
							'api_source' => 'H2S'
						];
						$this->Salesforce_to_hiims->update_hiims_order($order['id'],$ordParams);
						if($lastID){
							$ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
							$logData = [
								'post_id'   => $lastID,
								'end_point' => 'create_order',
								'pay_load'  => json_encode($Newparams),
								'response'  => $response['body'],
								'ip_address'=> $ip_address,
								'source'    => 'H2S',
								'status'    => 'failed',
								'error_code'=> $response['http_code']
							];
							checkSfApiLogs($logData);
						}
					}
				}
		  }
		}
		   $counter++;
			if($counter % 5 === 0) {
			sleep(1);
			}
	     }
	    }else{ echo "No Order Found"; }
	  }else{ echo "No Toaken Found"; }
   }
     
	 
	 public function sendbranchtosalesforce() {
		$tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
	
		if (!empty($tokenUrl['access_token'])) {
			$branches = $this->Branch_model->get_all_branch_sales_force();

			//pre($branches);die;
	
			if (!empty($branches)) {
				foreach ($branches as $params) {
					if (!empty($params['salesforce_id'])) {
						$formattedData = [
							"Name" => $params['name']?$params['name']:'',
							"Branch__c" => $params['state']?$params['state']:'',
							"Address__City__s" => $params['district']?$params['district']:'',
							//"Address__CountryCode__s" => "IN",
							"Address__PostalCode__s" => $params['pin_code']?$params['pin_code']:"",
							//"Address__StateCode__s" => "HR",
							"Address__Street__s" => ($params['address']?$params['address']:'') . ', ' . ($params['district']),
							"Type__c" => ucfirst($params['type']),
							"Clinic_Description__c" => $params['description']?$params['description']:"",
							"Clinic_No__c" => $params['phone_number']?$params['phone_number']:"",
							//"Consultation_Fee__c" => 500,
							"Contact_Email__c" => $params['email_address']?$params['email_address']:"",
							"Contact_Mobile__c" => $params['phone_number']?$params['phone_number']:"",
							"Landmark__c" => $params['address']?$params['address']:"",
							"Map_Link__c" => $params['maplink'] ? $params['maplink'] : "",
							"Status__c" => $params['branch_status'],
							"Branch_Name__c" => $params['branch_name'],
							"Branch_Code__c" => $params['branch_code_new'],
							//"Panchkarma__c" => "Active",
							//"Timing__c" => "9 AM to 6 PM"
						];


						$apiurl = SALESFORCE_API_URL . '/services/data/v62.0/sobjects/CHD__c/ClinicId__c/' . $params['id']; 
						$method = 'PATCH';
					} else {
						$formattedData = [
							"Name" => $params['name']?$params['name']:"",
							"Branch__c" => $params['state']?$params['state']:"",
							"Address__City__s" => $params['district']?$params['district']:"",
							//"Address__CountryCode__s" => "IN",
							"Address__PostalCode__s" => $params['pin_code'] ?? "",
							//"Address__StateCode__s" => "HR",
							"Address__Street__s" => ($params['address'] ?? '') . ', ' . ($params['district'] ?? ''),
							"Type__c" => ($params['type'] == 'hospital') ? 'Hospital' : 'Clinic',
							"Clinic_Description__c" => $params['description']?$params['description']:"",
							"Clinic_No__c" => $params['phone_number']?$params['phone_number']:"",
							"ClinicId__c" => $params['id']?$params['id']:"",
							//"Consultation_Fee__c" => 500,
							"Contact_Email__c" => $params['email_address']?$params['email_address']:"",
							"Contact_Mobile__c" => $params['phone_number']?$params['phone_number']:"",
							"Landmark__c" => $params['address']?$params['address']:"",
							"Map_Link__c" => $params['maplink'] ? $params['maplink'] : "",
							"Panchkarma__c" => "Active",
							"Status__c" => $params['branch_status'],
							//"Timing__c" => "9 AM to 6 PM"
						];
						$apiurl = SALESFORCE_API_URL . '/services/data/v62.0/sobjects/CHD__c'; 
						$method = 'POST';

					}
					$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '0.0.0.0';
		          try {
						$result = SaleForceApiRequest($formattedData, $tokenUrl['access_token'], $apiurl, $method);
					 
						$httpCode = $result['http_code'] ?? null;
						$responseBody = $result['body'] ?? 'No response';
						$decodedBody = json_decode($responseBody, true); // decode as associative array
						$id = $decodedBody['id'] ?? null;
					 
	                  if(in_array($httpCode, [400, 401, 403, 404, 408, 422, 429, 500, 502, 503, 504])){
						$logData = [
							'end_point'  => 'send_branch',
							'pay_load'   => json_encode($formattedData, true),
							'response'   => $responseBody,
							'ip_address' => $ip_address,
							'source'     => 'H2S',
							'status'     => 'failed',
	 						'error_code' => $httpCode
						];
	
						checkSfApiLogs($logData);
					}else{
						$logData = [
							'end_point'  => 'send_branch',
							'pay_load'   => json_encode($formattedData, true),
							'response'   => $responseBody,
							'ip_address' => $ip_address,
							'source'     => 'H2S',
							'status'     => 'success',
							'error_code' => $httpCode
						];
						$this->db->where('id', $params['id']);
						$this->db->update('branch', [
							'salesforce_id' => $id	 
						]);
	
						checkSfApiLogs($logData);

					}
					} catch (Exception $e) {
						$logData = [
							'end_point'  => 'send_branch',
							'pay_load'   => json_encode($formattedData, true),
							'response'   => $e->getMessage(),
							'ip_address' => $ip_address,
							'source'     => 'H2S',
							'status'     =>'failed',
							'error_code' => $result['http_code'] ?? null
						];
	
						checkSfApiLogs($logData);
					}
					sleep(1);
				}
			}
		} else {
			echo "No Token Found";
		}
	}


	public function sendDoctorToSalesforce(){
		$tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
		if (!empty($tokenUrl['access_token'])) {
			$Doctors = $this->Doctor_model->get_sf_active_doctor_list();
	    if(!empty($Doctors)){
		foreach($Doctors as $params){
			  //educations
			  $education = unserialize($params['education']);
			  $value1 = $education[0]['value1'];
			  $value2 = $education[0]['value3'];
			
			  //specializations
			  $specialize = unserialize($params['specialization']);
			  $specializationList = [];
			  foreach ($specialize as $item) {
				  if (!empty($item['value1'])) {
					  $specializationList[] = $item['value1'];
				  }
			  }
			  $specializationList = array_unique($specializationList);
			  $specializationString = implode(', ', $specializationList);

			//show education with implode
			  $education = unserialize($params['education']);
			  $value1Array = array_column($education, 'value1');
			  $educations = implode(', ', $value1Array);

			if(!empty($params['salesforce_id'])){
				
				$data = [
					"Accreditations__c" => $educations?$educations:"",
					"Any_Achievement__c" => "",
					"Available_for_Camps__c" => true,
					"Blood_Group__c" => "",
					"Clinic_Availability__c" => "Mon-Fri: 09am - 6pm",
					"Degrees__c" => $value1 ?? "",
					"Disease_Speciality__c" => $specializationString?$specializationString:"",
					"Disposition_Name__c" => "Active - Verified",
					"Doctor_Email_Id__c" => $params['email']?$params['email']:"",
					"Doctor_Mobile_Number__c" => $params['phone']?$params['phone']:"",
					"Name" => $params['name']?$params['name']:"",
					"Doctor_Picture__c" => "",
					//"Doctor_Id__c" => $params['id'] ?? "",
					"Gender__c" => "",
					"Jeena_Sikho_Employee_Id__c" => $params['emp_id']?$params['emp_id']:"",
					"NABH_Registered__c" => $params['emp_id'] === 'yes' ? true: false,
					"Pass_Out_Year__c" => $value2?$value2:"",
					"Specialisation__c" =>  $specializationString?$specializationString:"",
					"Specify__c" => "Fellowship in Diabetology",
					"Today_Availability__c" => "Available",
					"University_Name__c" =>$value1?$value1:"",
					"VOPD_Applicable__c" => true,
					"Clinic_Id__c" => $params['branch_id']?$params['branch_id']:"",
				];
				$apiurl = SALESFORCE_API_URL . '/services/data/v62.0/sobjects/Doctor__c/Doctor_Id__c/'.$params['id'];
				$method = 'PATCH';
	
			}else{
				
				$data = [
					"Accreditations__c" => $educations?$educations:"",
					"Any_Achievement__c" => "",
					"Available_for_Camps__c" => true,
					"Blood_Group__c" => "",
					"Clinic_Availability__c" => "Mon-Fri: 09am - 6pm",
					"Degrees__c" => $value1?$value1:"",
					"Disease_Speciality__c" => $specializationString?$specializationString:"",
					"Disposition_Name__c" => "Active - Verified",
					"Doctor_Email_Id__c" => $params['email']?$params['email']:"",
					"Doctor_Mobile_Number__c" => $params['phone']?trim($params['phone']):"",
					"Name" => $params['name']?$params['name']:"",
					"Doctor_Picture__c" => "",
					"Doctor_Id__c" => $params['id']?$params['id']:"",
					"Gender__c" => "",
					"Jeena_Sikho_Employee_Id__c" => $params['emp_id']?$params['emp_id']:"",
					"NABH_Registered__c" => $params['emp_id'] === 'yes' ? true: false,
					"Pass_Out_Year__c" => $value2?$value2:"",
					"Specialisation__c" =>  $specializationString?$specializationString:"",
					"Specify__c" => "Fellowship in Diabetology",
					"Today_Availability__c" => "Available",
					"University_Name__c" =>$value1?$value1:"",
					"VOPD_Applicable__c" => true,
					"Clinic_Id__c" => $params['branch_id']?$params['branch_id']:"",
				];
				$apiurl = SALESFORCE_API_URL . '/services/data/v62.0/sobjects/Doctor__c/';
				$method = 'POST';
				
			}
			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '0.0.0.0';
	
			try {
				$result = SaleForceApiRequest($data, $tokenUrl['access_token'], $apiurl, $method);
				$httpCode = $result['http_code'] ?? null;
				$responseBody = $result['body'] ?? 'No response';
				$decodedBody = json_decode($responseBody, true); // decode as associative array
				$id = $decodedBody['id'] ?? null;
				if (in_array($httpCode, [400, 401, 403, 404, 408, 422, 429, 500, 502, 503, 504])) {
				$logData = [
					'end_point'  => 'create_doctor',
					'pay_load'   => json_encode($data, true),
					'response'   => $responseBody,
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'    =>'failed',
					'error_code' => $httpCode
				];

				checkSfApiLogs($logData);
			}else{
				$logData = [
					'end_point'  => 'create_doctor',
					'pay_load'   => json_encode($data, true),
					'response'   => $responseBody,
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'    =>'success',
					'error_code' => $httpCode
				];

				checkSfApiLogs($logData);
                  
				$this->db->where('id', $params['id']);
						$this->db->update('doctor', [
							'salesforce_id' => $id	 
						]);
					 

			}
			} catch (Exception $e) {
				$logData = [
					'end_point'  => 'create_doctor',
					'pay_load'   => json_encode($data, true),
					'response'   => $e->getMessage(),
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'    => "failed",
					'error_code' => $result['http_code'] ?? null
				];

				checkSfApiLogs($logData);
			}
		}
	  }
	  }else{
		echo "No Token Found";
	  }

	}


	public function sendCampToSalesforce(){
	$tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
     if(!empty($tokenUrl['access_token'])){
		$camp = $this->Doctor_model->get_all_camp_list_sf();
		//pre($camp); die;
		if(!empty($camp)){
		 foreach($camp as $params){
			
			 if(!empty($params['salesforce_id'])){
				$data = [
					"Name"                      => $params['branch_name'],
					"Camp_Date__c"              => $params['camp_date'],
					"Description__c"            => $params['description'],
					"Discount_Code__c"          => $params['discount_code'],
					"Discount_Percentage__c"    =>$params['discount_percentage'],
					"Disease_Reversal_Camps__c" => $params['disease_reversal_camp'],
					//"CampId__c"                 => $params['id'],
					"Branch_Id__r" => array('ClinicId__c'=>$params['branch_id']),
					"Camp_Address__c" => $params['camp_address'],
					"Active__c"                 =>$params['status'],
					"Doctor_Id__r" => ['Doctor_Id__c' => $params['doctor_id'] ]
				 ];
					$apiurl = SALESFORCE_API_URL . '/services/data/v62.0/sobjects/Camp__c/CampId__c/'.$params['id'];
					$method = 'PATCH';
			 }else{
				$data = [
					"Name"                      => $params['branch_name'],
					"Camp_Date__c"              => $params['camp_date'],
					"Description__c"            => $params['description'],
					"Discount_Code__c"          => $params['discount_code'],
					"Discount_Percentage__c"    =>$params['discount_percentage'],
					"Disease_Reversal_Camps__c" => $params['disease_reversal_camp'],
					"CampId__c"                 => $params['id'],
					"Branch_Id__r" => array('ClinicId__c'=>$params['branch_id']),
					"Camp_Address__c" => $params['camp_address'],
					"Active__c"                 =>$params['status'],
					//"Doctor_Id__c" => $params['doctor_id']
					"Doctor_Id__r" => ['Doctor_Id__c' => $params['doctor_id'] ]
				 ];
				$apiurl = SALESFORCE_API_URL . '/services/data/v62.0/sobjects/Camp__c';
				$method = 'POST';
			 }

			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '0.0.0.0';
		
			try {
				$result = SaleForceApiRequest($data, $tokenUrl['access_token'], $apiurl, $method);
				$httpCode = $result['http_code'] ?? null;
				$responseBody = $result['body'] ?? 'No response';
				$decodedBody = json_decode($responseBody, true); // decode as associative array
				$id = $decodedBody['id'] ?? null;
             if(in_array($httpCode, [400, 401, 403, 404, 408, 422, 429, 500, 502, 503, 504])){
				$logData = [
					'end_point'  => 'camp_reation',
					'pay_load'   => json_encode($data, true),
					'response'   => $responseBody,
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'failed',
 					'error_code' => $httpCode
				];

				checkSfApiLogs($logData);
			}else{
				$logData = [
					'end_point'  => 'camp_reation',
					'pay_load'   => json_encode($data, true),
					'response'   => $responseBody,
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'success',
					'error_code' => $httpCode
				];

				checkSfApiLogs($logData);
				if(!empty($params['id'])){
					$this->db->where('id', $params['id']);
						$this->db->update('camp_doctors', [
							'salesforce_id' => $id	 
						]);
				}

			}
			} catch (Exception $e) {
				$logData = [
					'end_point'  => 'camp_creation',
					'pay_load'   => json_encode($data, true),
					'response'   => $e->getMessage(),
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'status'     => 'failed',
					'error_code' => $result['http_code'] ?? null
				];

				checkSfApiLogs($logData);
			}
			 
			
		 }
	   }
     }else{
	echo "No Token Found";
     }

	}


	public function check_uhid_salesforce($token, $uhid) {
		$uhid = urlencode($uhid);
		$soql = "SELECT FIELDS(ALL) FROM Account WHERE UH_Id__c = '$uhid' LIMIT 1";
		$query = urlencode($soql);
	
		 $url = SALESFORCE_API_URL . "/services/data/v57.0/query/?q=" . $query;
	
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'Authorization: Bearer ' . $token,
			),
		));
	
		$response = curl_exec($curl);
		curl_close($curl);
		return $response;
	}
	
	function SaleforcePushRegisterationData($params,$registration_id,$udih){
		       $tokenUrl 	= $this->Salesforce_to_hiims->get_latest_token();
				// $query 		= $this->db->get_where('area', ['id' => $params['area_id']]);
				// $row 		= $query->row();
				//pre($params['area_id']); die;
		
				$addictions 		= unserialize($params['addiction']);
				$addictionString 	= implode(', ', $addictions);
				$diagnosis 			= $this->Diagnosis_model->get_diagnosis($params['diagnosis']);
				$diagnosis_name 	= $diagnosis['name'];
				$diagnosis_code 	= $diagnosis['code'];
				$sub_diagnosis 		= $this->Diagnosis_model->get_diagnosis($params['sub_diagnosis']);
				$sub_diagnosis_name = $sub_diagnosis['name'];
				$WhatsAppNo = (isset($params['whatsapp_no']) && strlen($params['whatsapp_no']) == 10) ? $params['whatsapp_no'] : '';

				$params['height'] = html_entity_decode(
					$params['height'] ?? '',
					ENT_QUOTES | ENT_HTML5,
					'UTF-8'
				);

				$patientData = [
					"FirstName" => "",
					"MiddleName" => "",
					"LastName" =>$params['patient'], // Mandatory
					"Patient_Number__c" => $params['contact_number'], // Mandatory Unique
					"UH_Id__c" => $udih, // Mandatory Unique
					"WhatsApp_No__c" => $WhatsAppNo,
					"Gender__c" => $params['gender']?$params['gender']:'',
					//"Age__c" => $params['age']?substr(trim($params['age']), 0, 2):'',
					"Age__c" => (isset($params['age']) && (int)$params['age'] > 0) ? substr(trim($params['age']), 0, 2) : '',
					"Email__c" => (!empty($params['email_address']) && preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', trim($params['email_address'])) ? trim($params['email_address']) : ""),
					"Billing_Address__c" => $params['address'].','. $params['tehsil'].','.$params['city'].','.$params['country'].','.$params['state'],
					"Billing_Pincode__r" => [
						"Area_Id__c" => $params['area_id']
					],
					"Shipping_Address__c" => $params['address'].'.'. $params['tehsil'].','.$params['city'].','.$params['country'].','.$params['state'],
					"Shipping_Pincode__r" => [
						"Area_Id__c" => $params['area_id']
					],
					"Marital_Status__c" => $params['marital_status']?$params['marital_status']:'',
					"Occupation_Text__c" => $params['occupation']?$params['occupation']:'',
					"Heights__c" => $params['height'],
					"Weights__c" => $params['weight']?$params['weight']:'',
					"Blood_Group__c" => $params['blood_group']?$params['blood_group']:"",
					"Allergies__c" => $params['allergies']?$params['allergies']:'',
					"Surgeries__c" => $params['surgeries']?$params['surgeries']:'',
					"Diet_Type__c" => $params['diet_type']?$params['diet_type']:'',
					"Addictions__c" => $addictionString?$addictionString:"N/A",
					"Patient_Sub_Type__c" => $params['patient_sub_type']?$params['patient_sub_type']:'',
					"Benificiary_Id__c" => $params['benificiary_id']?$params['benificiary_id']:'',
					"Insurance_Company__c" => $params['insurance_company']?$params['insurance_company']:'',
					"Ayush_coverage__c" => !empty($params['ayush_covered']) ? true : false,
					"Remark__c" => $params['remark']?$params['remark']:"",
					"Status__c" => "Active",
					"Referral_Clinic__c" => "",
					"Religion__c" => $params['religion']?$params['religion']:'',
					"Landmark__c" => "",
					"Symptoms__c" => "",
					"Problems__c" => "",
					// "Diagnosis__c" => $diagnosis_name?$diagnosis_name:'',
					// "Sub_Diagnosis__c" => $params['sub_diagnosis']?$params['sub_diagnosis']:"",
					"Pulse__c" => $params['pulse']?$params['pulse']:"",
					"SPO2__c" => $params['spo2']?$params['spo2']:"",
					// "Scoring__c" => "",
					"AccountSource" => "HIIMS",
					"Is_Patient__c" => true,
					// "JS_Primary_Disease_Text__c"=>$diagnosis_name,
					// "JS_Secondary_Disease_Text__c"=>$sub_diagnosis_name?$sub_diagnosis_name:'',
					"Specify__c"=>$params['patient_type'],
					"Registration_Date__c"=>date('Y-m-d', strtotime($params['created_at'])),
					"Primary_Disease_Name__r" => [
						"code__c" => $diagnosis_code
					],
				];

		//$apiurl = SALESFORCE_API_URL.'/services/data/v62.0/sobjects/Account/';
		$apiurl = SALESFORCE_API_URL.'/services/apexrest/Account';
		
		$method = 'POST';
		try {
			$result = SaleForceApiRequest($patientData, $tokenUrl['access_token'], $apiurl, $method);
			//pre($result); die;
			//pre($result) ;die;
			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '0.0.0.0';

			if ($result['http_code'] != 200) {
				$dataarr = [
					'parent_uhid' 		=> $udih,
					'api_source' 		=> 'H2S',
					'payload_data'  	=> json_encode($patientData,true),
					'message' 			=> 'Salesforce registration failed for registration ID: ' . $registration_id,
					'registration_id'	=> $registration_id,
					'status'     		=> 'failed',
				];

				$lid = $this->Salesforce_to_hiims->add_registration_list($dataarr);

				$logData = [
					'end_point' => 'create-account',
					'post_id' 	=> $lid,
					'pay_load'  => json_encode($patientData,true),
					'response'  => $result['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'error_code'=> $result['http_code'],
					'status'=> 'failed'
				];
				checkSfApiLogs($logData);

			}
			else{
				$data = json_decode($result['body'], true);

				$this->db->where('id', $registration_id);
				$this->db->update('registration', [
					'saleforce_registrationid' => $data['accountId'],
					'api_source' => 'H2S'
				]);
	
				$dataarr = [
					'parent_uhid' 		=> $udih,
					'api_source' 		=> 'H2S',
					'payload_data'  	=> json_encode($patientData,true),
					'saleforce_id' 		=> $data['accountId'],
					'message' 			=> 'Salesforce registration successful for registration ID: ' . $registration_id,
					'registration_id'	=> $registration_id,
					'status'     		=> 'success',
				];
	
				$lid     = $this->Salesforce_to_hiims->add_registration_list($dataarr);
				$logData = [
					'end_point' => 'create-account',
					'post_id' 	=> $lid,
					'pay_load'  => json_encode($patientData,true),
					'response'  => $result['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'error_code'=> $result['http_code'],
					'status'=> 'success'
				];
				checkSfApiLogs($logData);
			}
			
		
		} catch (Exception $e) {
			$errorCode = isset($result['http_code']) ? $result['http_code'] : null;
			
			$dataarr = [
				'parent_uhid' 		=> $udih,
				'api_source' 		=> 'H2S',
				'payload_data'  	=> json_encode($patientData,true),
				'message' 			=> $e->getMessage(),
				'registration_id'	=> $registration_id,
				'status'     		=> 'failed',
			];
			$lid     =  $this->Salesforce_to_hiims->add_registration_list($dataarr);

			$logData = [
				'end_point' => 'create-account',
				'post_id' 	=> $lid,
				'pay_load'  => json_encode($patientData,true),
				'response'  => $e->getMessage(),
				'ip_address'=> $ip_address,
				'source'    => 'H2S',
				'error_code'=> $errorCode,
				'status'=> 'failed'
			];
			checkSfApiLogs($logData);
		}
		
	}

    function updateCrmProductCorneStatus(){
         $this->Salesforce_to_hiims->updateProductMasterCorneStatus();
    }
     
     
	function hiimsOldRegisterationData(){ 
	    //$this->Kansoft_api_model->cron_logs("Hiims old patient registration");
	    //$configuration = $this->Configuration_model->get_configuration();
	   	$tokenUrl 	= $this->Salesforce_to_hiims->get_latest_token();
		if(!empty($tokenUrl)){
		$getPaptient 	= $this->Salesforce_to_hiims->get_old_patient_registration(20);
		$counter = 0;
		foreach($getPaptient as $params){ 
				$addictions 		= unserialize($params['addiction']);
				$addictionString 	= implode(', ', $addictions);
				$diagnosis 			= $this->Diagnosis_model->get_diagnosis($params['diagnosis']);
				$diagnosis_name 	= $diagnosis['name'];
				$sub_diagnosis 		= $this->Diagnosis_model->get_diagnosis($params['sub_diagnosis']);
				$sub_diagnosis_name = $sub_diagnosis['name'];
				$udih = $params['uhid'];
				$registration_id=$params['id'];
				$WhatsAppNo = (isset($params['whatsapp_no']) && strlen($params['whatsapp_no']) == 10) ? $params['whatsapp_no'] : '';
				$patientData = [
					"FirstName" => "",
					"MiddleName" => "",
					"LastName" =>$params['patient'], // Mandatory
					"Patient_Number__c" => $params['contact_number'], // Mandatory Unique
					"UH_Id__c" => $udih, // Mandatory Unique
					"WhatsApp_No__c" => $WhatsAppNo ? $WhatsAppNo :$params['contact_number'] ,
					"Gender__c" => $params['gender'],
					"Age__c" => $params['age'],
					"Email__c" => $params['email_address']?$params['email_address']:'',
					"Billing_Address__c" => $params['address'].','. $params['tehsil'].','.$params['city'].','.$params['country'].','.$params['state'],
					"Billing_Pincode__r" => [
						"Area_Id__c" => $params['area_id']
					],
					"Shipping_Address__c" => $params['address'].'.'. $params['tehsil'].','.$params['city'].','.$params['country'].','.$params['state'],
					"Shipping_Pincode__r" => [
						"Area_Id__c" => $params['area_id']
					],
					"Marital_Status__c" => $params['marital_status']?$params['marital_status']:'',
					"Occupation_Text__c" => $params['occupation']?$params['occupation']:'',
					"Heights__c" => $params['height']?html_entity_decode($params['height']):'',
					"Weights__c" => $params['weight']?$params['weight']:'',
					"Blood_Group__c" => $params['blood_group']?$params['blood_group']:'',
					"Allergies__c" => $params['allergies']?$params['allergies']:'',
					"Surgeries__c" => $params['surgeries']?$params['surgeries']:'',
					"Diet_Type__c" => $params['diet_type']?$params['diet_type']:'',
					"Addictions__c" => $addictionString?$addictionString:'',
					"Patient_Sub_Type__c" => $params['patient_sub_type']?$params['patient_sub_type']:'',
					"Benificiary_Id__c" => $params['benificiary_id']?$params['benificiary_id']:'',
					"Insurance_Company__c" => $params['insurance_company']?$params['insurance_company']:'',
					"Ayush_coverage__c" => !empty($params['ayush_covered']) ? true : false,
					"Remark__c" => $params['remark']?$params['remark']:'',
					"Status__c" => "Active",
					"Referral_Clinic__c" => "",
					"Religion__c" => $params['religion']?$params['religion']:'',
					"Landmark__c" => "",
					"Symptoms__c" => "",
					"Problems__c" => "",
					"Diagnosis__c" => $diagnosis_name?$diagnosis_name:'',
					"Sub_Diagnosis__c" => $params['sub_diagnosis']?$params['sub_diagnosis']:'',
					"Pulse__c" => $params['pulse']?$params['pulse']:'',
					"SPO2__c" => $params['spo2']?$params['spo2']:'',
					// "Scoring__c" => "",
					"AccountSource" => "HIIMS",
					"Is_Patient__c" => true,
					"JS_Primary_Disease_Text__c"=>$diagnosis_name?$diagnosis_name:'',
					"JS_Secondary_Disease_Text__c"=>$sub_diagnosis_name?$sub_diagnosis_name:'',
					"Specify__c"=>$params['patient_type'],
					"Registration_Date__c"=>date('Y-m-d', strtotime($params['created_at']))
				];
        	
		  $apiurl = SALESFORCE_API_URL.'/services/data/v62.0/sobjects/Account/';
		  $method = 'POST';
		  try {
			$result 		= SaleForceApiRequest($patientData, $tokenUrl['access_token'], $apiurl, $method);
			$ip_address 	= $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '0.0.0.0';

			if ($result['http_code'] != 201 ) {
			    if(empty($params['saleforce_registrationid'])){
			    $this->db->where('id', $registration_id);
				$this->db->update('registration', ['api_source' =>'H2S','saleforce_crone'=>'failed']);
				$dataarr = [
					'parent_uhid' 		=> $udih,
					'api_source' 		=> 'H2S',
					'payload_data'  	=> json_encode($patientData,true),
					'message' 			=> 'Salesforce registration failed for registration ID: ' . $registration_id,
					'registration_id'	=> $registration_id,
					'status'     		=> 'failed',
				];

				$lid = $this->Salesforce_to_hiims->add_registration_list($dataarr);

				$logData = [
					'end_point' => 'create-account',
					'post_id' 	=> $lid,
					'pay_load'  => json_encode($patientData,true),
					'response'  => $result['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'error_code'=> $result['http_code'],
					'status'=> 'failed'
				];
				checkSfApiLogs($logData);
                }
			}
			else{
				$data = json_decode($result['body'], true);

				$this->db->where('id', $registration_id);
				$this->db->update('registration', [
					'saleforce_registrationid' => $data['id'],
					'api_source' => 'H2S','saleforce_crone'=>'yes'
				]);
	
				$dataarr = [
					'parent_uhid' 		=> $udih,
					'api_source' 		=> 'H2S',
					'payload_data'  	=> json_encode($patientData,true),
					'saleforce_id' 		=> $data['id'],
					'message' 			=> 'Salesforce registration successful for registration ID: ' . $registration_id,
					'registration_id'	=> $registration_id,
					'status'     		=> 'success',
				];
	
				$lid     = $this->Salesforce_to_hiims->add_registration_list($dataarr);
				//echo $this->db->last_query();die;
				$logData = [
					'end_point' => 'create-account',
					'post_id' 	=> $lid,
					'pay_load'  => json_encode($patientData,true),
					'response'  => $result['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'error_code'=> $result['http_code'],
					'status'=> 'success'
				];
				checkSfApiLogs($logData);
			}
			
		
		} catch (Exception $e) {
			$errorCode = isset($result['http_code']) ? $result['http_code'] : null;
			
				$this->db->where('id', $registration_id);
				$this->db->update('registration', ['api_source' =>'H2S','saleforce_crone'=>'failed']);
			
			$dataarr = [
				'parent_uhid' 		=> $udih,
				'api_source' 		=> 'H2S',
				'payload_data'  	=> json_encode($patientData,true),
				'message' 			=> $e->getMessage(),
				'registration_id'	=> $registration_id,
				'status'     		=> 'failed',
			];
			$lid     =  $this->Salesforce_to_hiims->add_registration_list($dataarr);

			$logData = [
				'end_point' => 'create-account',
				'post_id' 	=> $lid,
				'pay_load'  => json_encode($patientData,true),
				'response'  => $e->getMessage(),
				'ip_address'=> $ip_address,
				'source'    => 'H2S',
				'error_code'=> $errorCode,
				'status'=> 'failed'
			];
			checkSfApiLogs($logData);
		}
		 $counter++;
         if($counter % 10 === 0) {
           sleep(1);
         }
	  }

	}
   }
   
   function createHiimsOldServiceOrder(){
	   //$this->Kansoft_api_model->cron_logs("Create Hiims old order");
		$method= "POST";
		$tokenResult = $this->Salesforce_to_hiims->get_latest_token();
		$token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/apexrest/createorder"; 
		if(!empty($token)){
		$configuration = $this->Configuration_model->get_configuration();
	    //$getOrders=$this->Salesforce_to_hiims->get_hiims_old_service_order($configuration['reg_crone']);
		$getOrders=$this->Salesforce_to_hiims->get_hiims_old_service_order($configuration['reg_crone']);
		//echo $this->db->last_query();
		if(!empty($getOrders)){
			$salesforcersgistration = true;
		   foreach($getOrders as $order){
			  $productParams=[]; 
			//pre($exist['totalSize']); die;
				if(!empty($order['patient_uhid'])){
					$exist = $this->check_uhid_salesforce($token, $order['patient_uhid']);
					$exist = json_decode($exist,true);
					if(isset($exist) && $exist['totalSize'] == 0){
						$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
						
						if (!empty($check_patient_uhid)) {
							$data =  $this->SaleforcePushRegisterationData($check_patient_uhid,$check_patient_uhid['id'],$order['patient_uhid']);
							
							if($data){
								$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
								$saleforce_registrationid = $check_patient_uhid['saleforce_registrationid'];
								if(!empty($saleforce_registrationid)){
									$salesforcersgistration = true;
								}else{
									$salesforcersgistration = false;
								}
							}
						}
							//echo" dsfgdfsfg"; die;
					}else{
						$salesforcersgistration = true;
	
					}

				}
              if(empty($order['patient_uhid'])){
					$noexitsUser = ['PatientName' => $order['customer_name'] ? $order['customer_name'] : 'dummyuser_'.time()];
					$salesforcersgistration = true;
				}
	         if($salesforcersgistration == true){
			  $orderPrice=$order['order_price']+$order['discount']; 
			  	if($order['sell_type'] == 'service') {
				 if ($order['service_category'] == 'CONSULTANCY' || $order['service_category'] == '' || $order['service_sub_category'] == 'Consultancy') {
				     if($order['order_price']==500){
					  $productParams[]=array('productCode'=>'DC-12002-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				     }elseif($order['order_price']==300){
					  $productParams[]=array('productCode'=>'DC-12003-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				     }else{
			         $productParams[]=array('productCode'=>'PKS-10-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				    }
				 }else{
			        $productParams[]=array('productCode'=>'PKS-10-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				 }
			  }
		 	  $params = [
				"patientuhId" => $order['patient_uhid'] ? $order['patient_uhid'] : 'JSDUMMY',
				"patientNumber" => $order['contact_no'],
				"discount" => 0,
				"discountAmount" => $order['discount']?$order['discount']:0,
				"paymenttype" => 'Domestic',
				"warehouseId" => $order['warehouse_id'],
				"sellType" => $order['sell_type'],
				"paymentmethod" => $order['payment_mod'],
				"orderType" => $order['order_type'],
				"status" => $order['order_type']=='retail' ? "New Order" : "New Order",
				"Billing_Address__c" => $order['address'],
				"Billing_Pincode" => $order['area_id'],
				"Shipping_Address__c" => $order['address'],
				"Shipping_Pincode" => $order['area_id'],
				"deliveryStatus" => $order['delivery_status'],
				"deliveryCharges" => $order['delivery_charges'],
				"deliveryRemark" => $order['delivery_remark'],
				"returnStatus" => $order['return_status'],
				"franchiseId" => $order['franchise_id'], 
				"paidamount" => $order['order_price'],
				"areaId" => $order['area_id'],
				"OrderDate" => date('Y-m-d', strtotime($order['created_at'])),
				"HimsOrderID" => $order['id'],
				"products" => $productParams,
				"kansoft_id"=>$order['response_id'],
				"CHDId" => $order['branch_id'],
				"invoiceNumber" => stripslashes("JS/".$order['year']."/".$order['month']."/".$order['serial_no'])		
			  ];
			  if(empty($order['patient_uhid'])){
			  $Newparams = array_merge($params,$noexitsUser);
			  }else{
			  $Newparams = $params;
			  }
			 //pre(json_encode($Newparams)); 
			$response=SaleForceApiRequest($Newparams, $token, $apiUrl, $method);
			 //pre(json_encode($response)); 
			if ($response['http_code'] == 200 || $response['http_code'] == 201) {
				$data = json_decode($response['body'], true);
				$dataarr = [
					'order_id'   => $order['id'],
					'saleforce_order_id'    => $data['orderId'],
					'uhid' => $order['patient_uhid'],
					'contact_number' => $order['contact_no'],
					'payload_data'  => json_encode($Newparams),
					'message' => 'Order created successfully',
					'order_type' => 'service',
					'status' => 'success',
					'source' => 'H2S',
				];
				$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
				$ordParams=[
					'sf_order_id' => $data['orderId'],
					'saleforce_crone' => 'yes',
					'api_source' => 'H2S'
				];
				$this->Order_model->update_order($order['id'],$ordParams);
				 if($lastID){
				  $ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
				  $logData = [
					'post_id'   =>  $lastID,
					'end_point' => 'create_order',
					'pay_load'  => json_encode($Newparams),
					'response'  => $response['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'status'    => 'success',
					'error_code'=> $response['http_code']
				  ];
				  checkSfApiLogs($logData);
			     }
			  }else{

					$orderDetail = $this->Salesforce_to_hiims->get_order($order['id']);
					if(empty($orderDetail['sf_order_id'])){
				$data = json_decode($response['body'], true);
				$dataarr = [
					'order_id'   => $order['id'],
					'saleforce_order_id'    => 0,
					'uhid' => $order['patient_uhid'],
					'contact_number' => $order['contact_no'],
					'payload_data'  => json_encode($Newparams),
					'message' => $response['body'],
					'order_type' => 'service',
					'status' => 'failed',
					'source' => 'H2S',
				];
				$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
				$ordParams=[
					'sf_order_id' => 0,
					'saleforce_crone' => 'failed',
					'api_source' => 'H2S'
				];
				$this->Order_model->update_order($order['id'],$ordParams);
				if($lastID){
				 $ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
				 $logData = [
					'post_id'   => $lastID,
					'end_point' => 'create_order',
					'pay_load'  => json_encode($Newparams),
					'response'  => $response['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'status'    => 'failed',
					'error_code'=> $response['http_code']
				 ];
				checkSfApiLogs($logData);
			    }
			}
		}
		  }
	     }
	    }else{ echo "No Order Found"; }
	  }else{ echo "No Toaken Found"; }
   }

    function createHiimsTodayServiceOrder(){
	   //$this->Kansoft_api_model->cron_logs("Create Hiims old order");
		$method= "POST";
		$tokenResult = $this->Salesforce_to_hiims->get_latest_token();
		$token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/apexrest/createorder"; 
		if(!empty($token)){
		$configuration = $this->Configuration_model->get_configuration();
	    $getOrders=$this->Salesforce_to_hiims->get_hiims_today_service_order($configuration['sale_cron']);
		if(!empty($getOrders)){
			$salesforcersgistration = true;
		   foreach($getOrders as $order){
			  $productParams=[]; 
			//pre($exist['totalSize']); die;
				if(!empty($order['patient_uhid'])){
					$exist = $this->check_uhid_salesforce($token, $order['patient_uhid']);
					$exist = json_decode($exist,true);
					if(isset($exist) && $exist['totalSize'] == 0){
						$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
						if (!empty($check_patient_uhid)) {
							$data =  $this->SaleforcePushRegisterationData($check_patient_uhid,$check_patient_uhid['id'],$order['patient_uhid']);
							
							if($data){
								$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
								$saleforce_registrationid = $check_patient_uhid['saleforce_registrationid'];
								if(!empty($saleforce_registrationid)){
									$salesforcersgistration = true;
								}else{
									$salesforcersgistration = false;
								}
							}
						}
							//echo" dsfgdfsfg"; die;
					}else{
						$salesforcersgistration = true;
	
					}

				}
              if(empty($order['patient_uhid'])){
					$noexitsUser = ['PatientName' => $order['customer_name'] ? $order['customer_name'] : 'dummyuser_'.time()];
					$salesforcersgistration = true;
				}
	         if($salesforcersgistration == true){
							  $check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);

			  $orderPrice=$order['order_price']+$order['discount']; 
			  if($order['sell_type'] == 'service') {
				 if ($order['service_category'] == 'CONSULTANCY' || $order['service_category'] == '' || $order['service_sub_category'] == 'Consultancy') {
				     if($order['order_price']==500){
					$productParams[]=array('productCode'=>'DC-12002-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				     }else{
					 $productParams[]=array('productCode'=>'DC-12003-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				     }
				 }else{
			        $productParams[]=array('productCode'=>'PKS-10-00', 'quantity'=>1,'unitPrice'=>$orderPrice);
				 }
			  }
			  $params = [
				"patientuhId" => $order['patient_uhid'] ? $order['patient_uhid'] : 'JSDUMMY',
				"patientNumber" => $order['contact_no'],
				"discount" => 0,
				"discountAmount" => $order['discount']?$order['discount']:0,
				"paymenttype" => 'Domestic',
				"warehouseId" => $order['warehouse_id'],
				"sellType" => $order['sell_type'],
				"paymentmethod" => $order['payment_mod'],
				"orderType" => $order['order_type'],
				"status" => $order['order_type']=='retail' ? "New Order" : "New Order",
				"Billing_Address__c" => $order['address'],
				"Billing_Pincode" => $order['area_id'],
				"Shipping_Address__c" => $order['address'],
				"Shipping_Pincode" => $order['area_id'],
				"deliveryStatus" => $order['delivery_status'],
				"deliveryCharges" => $order['delivery_charges'],
				"deliveryRemark" => $order['delivery_remark'],
				"returnStatus" => $order['return_status'],
				"franchiseId" => $order['franchise_id'], 
				"paidamount" => $order['order_price'],
				"areaId" => $order['area_id'],
				"OrderDate" => date('Y-m-d', strtotime($order['created_at'])),
				"HimsOrderID" => $order['id'],
				"products" => $productParams,
				"accountsfid" => $check_patient_uhid['saleforce_registrationid'] ? $check_patient_uhid['saleforce_registrationid'] : '',
				"TreatmentID"=>$order['patient_id'],
				"TreatmentType"=>$order['patient_data'],
				"kansoft_id"=>$order['response_id'],
				"CHDId" => $order['branch_id'],
				"invoiceNumber" => stripslashes("JS/".$order['year']."/".$order['month']."/".$order['serial_no'])

			  ];
			  if(empty($order['patient_uhid'])){
			  $Newparams = array_merge($params,$noexitsUser);
			  }else{
			  $Newparams = $params;
			  }
			 //pre(json_encode($Newparams)); 
			$response=SaleForceApiRequest($Newparams, $token, $apiUrl, $method);
			 //pre(json_encode($response)); 
			if ($response['http_code'] == 200 || $response['http_code'] == 201) {
				$data = json_decode($response['body'], true);
				$dataarr = [
					'order_id'   => $order['id'],
					'saleforce_order_id'    => $data['orderId'],
					'uhid' => $order['patient_uhid'],
					'contact_number' => $order['contact_no'],
					'payload_data'  => json_encode($Newparams),
					'message' => 'Order created successfully',
					'order_type' => 'service',
					'status' => 'success',
					'source' => 'H2S',
				];
				$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
				$ordParams=[
					'sf_order_id' => $data['orderId'],
					'saleforce_crone' => 'yes',
					'api_source' => 'H2S'
				];
				$this->Order_model->update_order($order['id'],$ordParams);
				 if($lastID){
				  $ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
				  $logData = [
					'post_id'   =>  $lastID,
					'end_point' => 'create_order',
					'pay_load'  => json_encode($Newparams),
					'response'  => $response['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'status'    => 'success',
					'error_code'=> $response['http_code']
				  ];
				  checkSfApiLogs($logData);
			     }
			  }else{

				$orderDetail = $this->Salesforce_to_hiims->get_order($order['id']);
					if(empty($orderDetail['sf_order_id'])){
				$data = json_decode($result['body'], true);
				$dataarr = [
					'order_id'   => $order['id'],
					'saleforce_order_id'    => 0,
					'uhid' => $order['patient_uhid'],
					'contact_number' => $order['contact_no'],
					'payload_data'  => json_encode($Newparams),
					'message' => $response['body'],
					'order_type' => 'service',
					'status' => 'failed',
					'source' => 'H2S',
				];
				$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
				$ordParams=[
					'sf_order_id' => 0,
					'saleforce_crone' => 'failed',
					'api_source' => 'H2S'
				];
				$this->Order_model->update_order($order['id'],$ordParams);
				if($lastID){
				 $ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
				 $logData = [
					'post_id'   => $lastID,
					'end_point' => 'create_order',
					'pay_load'  => json_encode($Newparams),
					'response'  => $response['body'],
					'ip_address'=> $ip_address,
					'source'    => 'H2S',
					'status'    => 'failed',
					'error_code'=> $response['http_code']
				 ];
				checkSfApiLogs($logData);
			    }
			}
		}
		  }
	     }
	    }else{ echo "No Order Found"; }
	  }else{ echo "No Toaken Found"; }
   }

   function removedbqr(){
	    $upload_url = base_url() . '/uploads/dbqr';
		$upload_dir = FCPATH . 'uploads/dbqr'; // FCPATH is CodeIgniter's root path constant
		$images = glob($upload_dir . "/*.png");
		usort($images, "mtimecmp");
		$images = array_reverse($images);
		//print_r($images); die;
		$now = time();
		$day_ago = $now - (24 * 60 * 60); // 24 hours in seconds
		foreach ($images as $image) {
			$modified_time = filemtime($image);
			if ($day_ago >= $modified_time) {
				unlink($image); 
			}
			}
		}

	 /*function MigrateSaleforceID(){
		$this->db->select('saleforce_order_list.saleforce_order_id, orders.id AS local_order_id, orders.sf_order_id, orders.saleforce_crone');
		$this->db->from('orders');
		$this->db->join('saleforce_order_list', 'orders.id = saleforce_order_list.order_id', 'left');
		$this->db->where('saleforce_order_list.status', 'success');
		$this->db->where('saleforce_order_list.source', 'H2S');
		$this->db->where('orders.saleforce_crone', 'failed');
		//$this->db->limit(1);
		$query = $this->db->get();
		$results = $query->result();
		//pre($results);die;
		
		    foreach ($results as $order) {
				$this->db->where('id', $order->local_order_id);
				$this->db->update('orders', [
					'sf_order_id' => $order->saleforce_order_id,
					'saleforce_crone' => 'yes'
				]);
			}

		echo count($results) . " records updated.";
	 }*/
     

	 public function getOldRetailOrders(){
		$this->db->select('*');
		$this->db->from('saleforce_order_list');
		$this->db->where('order_type', 'service');
		$this->db->where('status', 'success');
		$this->db->where('source', 'H2S');
		//$this->db->limit(1);
		$query = $this->db->get();
		$result = $query->result();
		
		$updatedCount = 0;
		if (!empty($result)) {
			foreach ($result as $item) {
				$list_id = $item->id;
				$order_id = $item->order_id;
				$orderDetail = $this->Salesforce_to_hiims->get_order($order_id);
				if ($orderDetail) {
					$ordParams = [
						'api_source' => null,
						'sf_order_id' => null,
						'saleforce_crone' => 'no',
					];
					$orderUpdated = $this->Order_model->update_order($order_id, $ordParams);
					if ($orderUpdated) {
						$this->db->where('id', $list_id);
						$this->db->update('saleforce_order_list', ['status' => 'repush']);
						$updatedCount++;
					}
				}
			}
        echo 'Updated record count: ' . $updatedCount;
    } else {
        echo 'No records found.';
    }
}
	 

public function update_order_status_salesforce() {
	$this->db->where('saleforce_crone', 'yes');
	$this->db->where('api_source', 'S2H');
	$this->db->where_in('delivery_status', ['delivered', 'returned', 'cancelled']); // delivery_status filter
	$this->db->limit(60); // Limiting results to 1
	$this->db->order_by('id', 'DESC'); // Ordering by id in descending order
	$query = $this->db->get('orders'); // Get the result from orders table
	$result = $query->result_array(); 
	//echo $this->db->last_query();
	//echo "<pre>";
	 //print_r($result);
	//die;
	foreach($result as $order)
	{
		$this->SaleforceOrderStatusUpdate($order);
	
        //print_r($order['id'].'--sf--'.$order['sf_order_id'].'--status'.$order['delivery_status']).'<br/>';
	}
 }

	function SaleforceOrderStatusUpdate($orderDetail){
		$tokenUrl 	 = $this->Salesforce_to_hiims->get_latest_token();
		//pre($orderDetail);die;

		if(!empty($tokenUrl['access_token'])){
            if($orderDetail['order_type']=='cod'){
               $PaidAmount=$orderDetail['due_amount'];
			}elseif($orderDetail['order_type']=='prepaid'){
                $PaidAmount=$orderDetail['advance_amount'];
			}elseif($orderDetail['order_type']=='advance_amount'){
			  if($orderDetail['delivery_status']=='delivered'){
                 $PaidAmount=$orderDetail['advance_amount']+$orderDetail['due_amount']; 
			     }else{
                 $PaidAmount=$orderDetail['advance_amount']; 
			    }
			}

			$array = [
				"HimsOrderID__c" => $orderDetail['id']  ,
				"Courier_Status__c" => ucfirst($orderDetail['delivery_status']),
				"status" => ucfirst($orderDetail['delivery_status']),
				"Paid_Amount__c" => $PaidAmount,
				"Delivery_Status__c" => $orderDetail['delivery_status'],
			];
			//pre($array);
          $method = 'PATCH';
		  $url =  SALESFORCE_API_URL . '/services/data/v63.0/sobjects/Order/'. $orderDetail['sf_order_id'];
		 
		  

		  $result = SaleForceApiRequest($array, $tokenUrl['access_token'],  $url, $method);
		 
		  $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : '127.0.0.1';
		  //pre($ip_address); die;

		  if($result['http_code'] == 204){

			$this->db->where('id', $orderDetail['id']);
			$this->db->update('orders', ['saleforce_crone' => 'update']);
			$dataarr = [   
						'order_id' 	            => $orderDetail['id'],
						'uhid'                  => $orderDetail['patient_uhid'],
						'saleforce_order_id' 	=> $orderDetail['sf_order_id'],
						'contact_number'        => $orderDetail['contact_no'],
						'payload_data'          => json_encode($array, true), 
						'message'	            => 'order cancelled',
						'order_type'            => $orderDetail['order_type'],
						 'source'               => "S2H",
						'status	'     	        => 'success',
					];
					$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$logData = [
							'end_point'  => 'update_order_status', 
							'post_id'  => $lid, 
							'pay_load'  => json_encode($array, true),
							'response'   => 'order cancelled',
							'ip_address' => $ip_address,
							'source'     => 'S2H',  
							'status'     => 'success',  
							'error_code' => $result['http_code'] 
						]; 
					checkSfApiLogs($logData);

		  }else{
             
			$dataarr = [   
						'order_id' 	            => $orderDetail['id'],
						'uhid'                  => $orderDetail['patient_uhid'],
						'saleforce_order_id' 	=> $orderDetail['sf_order_id'],
						'contact_number'        => $orderDetail['contact_no'],
						'payload_data'          => json_encode($array, true), 
						'message'	            => $result['body'],
						'order_type'            => $orderDetail['order_type'],
						 'source'               => "S2H",
						'status	'     	        => 'success',
					];
					//pre($dataarr); die;
					$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$logData = [
							'end_point'  => 'update_order_status', 
							'post_id'  => $lid, 
							'pay_load'  => json_encode($array, true),
							'response'   => $result['body'],
							'ip_address' => $ip_address,
							'source'     => 'S2H',  
							'status'     => 'failed',  
							'error_code' => $result['http_code'] 
						]; 
						checkSfApiLogs($logData);

					$this->db->where('id', $orderDetail['id']);
			        $this->db->update('orders', ['saleforce_crone' => 'update']);

		  }

		}else{
			echo'No Token Found';
		}
		
	}


	public function delete_duplicate_registered_users() {
    $sql = "
        SELECT a.id 
        FROM saleforce_registration_list AS a 
        WHERE a.saleforce_id IS NULL 
          AND a.parent_uhid IN (
              SELECT parent_uhid 
              FROM saleforce_registration_list 
              GROUP BY parent_uhid 
              HAVING COUNT(*) > 1 
                 AND SUM(CASE WHEN saleforce_id IS NOT NULL THEN 1 ELSE 0 END) > 0
          )
    ";

    $query = $this->db->query($sql);

    if ($query->num_rows() > 0) {
        $rows = $query->result_array();

        // Collect IDs to delete
		
      $ids_to_delete = array_column($rows, 'id');

        // Delete from table using where_in
        $this->db->where_in('id', $ids_to_delete);
       $this->db->delete('saleforce_registration_list');

        return count($ids_to_delete) . " records deleted.";
    } else {
        return "No duplicate records found for deletion.";
    }
}


public function ResetFailedRegisterUser() {
	$sql = "SELECT 
            saleforce_registration_list.id AS srid, 
            registration.id AS reg_id, 
            registration.uhid 
        FROM saleforce_registration_list 
        LEFT JOIN registration ON saleforce_registration_list.registration_id = registration.id 
        WHERE saleforce_registration_list.api_source = 'H2S' 
          AND saleforce_registration_list.status = 'failed'";
    $query = $this->db->query($sql);

    if ($query && $query->num_rows() > 0) {
        $rows = $query->result_array();


        foreach ($rows as $item) {
            $register_id = $item['reg_id'];  // registration.id
            $srid = $item['srid'];           // saleforce_registration_list.id

            // Update registration table
            $this->db->where('id', $register_id);
            $this->db->update('registration', [
                'api_source' => null,
                'saleforce_crone' => 'no'
            ]);

            // Update saleforce_registration_list table
            $this->db->where('id', $srid);
            $this->db->update('saleforce_registration_list', [
                'status' => 'repush'
            ]);
        }

        echo "Updated " . count($rows) . " records successfully.";
    } else {
        echo "No failed records found to reset.";
    }
}



function testSalesForceOrder(){
		//$this->Kansoft_api_model->cron_logs("Create SalesForce Order Product");
		$method= "POST";
		$tokenResult = $this->Salesforce_to_hiims->get_latest_token();
		$token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/apexrest/createorder"; 
		if(!empty($token)){
		$configuration = $this->Configuration_model->get_configuration();
	   	$getOrders=$this->Salesforce_to_hiims->get_hiims_order_byid('2583731');
		if(!empty($getOrders)){
			$counter = 0;
			$salesforcersgistration = true;
		   foreach($getOrders as $order){ 
			if(empty($order['sf_order_id'])){
			   $productParams=[];	
			   $getOrderProducts=$this->Salesforce_to_hiims->get_hiims_order_product($order['id']);
 			    foreach($getOrderProducts as $orderProduct){
				 $productParams[]=array('productCode'=>$orderProduct['prodcode'], 'quantity'=>$orderProduct['quantity'],'unitPrice'=>0);
			    }
				if(!empty($order['patient_uhid'])){
					$exist = $this->check_uhid_salesforce($token, $order['patient_uhid']);
					$exist = json_decode($exist,true);
					if(isset($exist) && $exist['totalSize'] == 0){
						$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);
                         //pre($check_patient_uhid);
						if (!empty($check_patient_uhid)) {
							$data =  $this->SaleforcePushRegisterationData($check_patient_uhid,$check_patient_uhid['id'],$order['patient_uhid']);
							if($data){
								$check_patient_uhid = $this->Registration_model->get_patient_registration_by_uhid($order['patient_uhid']);

								$saleforce_registrationid = $check_patient_uhid['saleforce_registrationid'];
								if(!empty($saleforce_registrationid)){
									$salesforcersgistration = true;
								}else{
									$salesforcersgistration = false;
								}
							}
						}
					}else{
						$salesforcersgistration = true;
	
					}

				}
				if(empty($order['patient_uhid'])){
					$noexitsUser = [
						'PatientName' => $order['customer_name'] ? $order['customer_name'] : 'dummyuser_'.time()
					];
					$salesforcersgistration = true;

				}
				
             if($salesforcersgistration == true){
			  $orderPrice=$order['order_price'];	
		 	  $params = [
				"patientuhId" => $order['patient_uhid'] ? $order['patient_uhid'] : 'JSDUMMY',
				"patientNumber" => $order['contact_no'],
				"discount" => 0,
				"discountAmount" => $order['discount'],
				"paymenttype" => 'Domestic',
				"warehouseId" => $order['warehouse_id'],
				"sellType" => $order['sell_type'],
				"paymentmethod" => 'Online',
				"orderType" => $order['order_type'],
				"status" => $order['order_type']=='retail' ? "New Order" : "New Order",
				"Billing_Address__c" => $order['address'],
				"Billing_Pincode" => $order['area_id'],
				"Shipping_Address__c" => $order['address'],
				"Shipping_Pincode" => $order['area_id'],
				"deliveryStatus" => $order['delivery_status'],
				"deliveryCharges" => $order['delivery_charges'],
				"deliveryRemark" => $order['delivery_remark'],
				"returnStatus" => $order['return_status'],
				"franchiseId" => $order['franchise_id'], 
				"paidamount" => $orderPrice,
				"areaId" => $order['area_id'],
				"OrderDate" => date('Y-m-d', strtotime($order['created_at'])),
				"HimsOrderID" => $order['id'],
				"products" => $productParams
			  ];

			  if(empty($order['patient_uhid'])){
			  	$Newparams = array_merge($params,$noexitsUser);
			  }else{
			  	$Newparams = $params;
			  }

				$response=SaleForceApiRequest($Newparams, $token, $apiUrl, $method);
				if ($response['http_code'] == 200 || $response['http_code'] == 201) {
					$data = json_decode($response['body'], true);
					$dataarr = [
						'order_id'   => $order['id'],
						'saleforce_order_id'    => $data['orderId'],
						'uhid' => $order['patient_uhid'],
						'contact_number' => $order['contact_no'],
						'payload_data'  => json_encode($Newparams),
						'message' => 'Order created successfully',
						'order_type' => $order['order_type'],
						'status' => 'success',
						'source' => 'H2S',
					];
					$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$ordParams=[
						'sf_order_id' => $data['orderId'],
						'saleforce_crone' => 'yes',
						'api_source' => 'H2S'
					];
					$this->Order_model->update_order($order['id'],$ordParams);
					if($lastID){
					$ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
					$logData = [
						'post_id'   =>  $lastID,
						'end_point' => 'create_order',
						'pay_load'  => json_encode($Newparams),
						'response'  => $response['body'],
						'ip_address'=> $ip_address,
						'source'    => 'H2S',
						'status'    => 'success',
						'error_code'=> $response['http_code']
					];
					checkSfApiLogs($logData);
					}
				}else{

					$orderDetail = $this->Salesforce_to_hiims->get_order($order['id']);
					if(empty($orderDetail['sf_order_id'])){
						$data = json_decode($result['body'], true);
						$dataarr = [
							'order_id'   => $order['id'],
							'saleforce_order_id'    => 0,
							'uhid' => $order['patient_uhid'],
							'contact_number' => $order['contact_no'],
							'payload_data'  => json_encode($Newparams),
							'message' => $response['body'],
							'order_type' => $order['order_type'],
							'status' => 'failed',
							'source' => 'H2S',
						];
						$lastID=$this->Salesforce_to_hiims->add_saleforce_order($dataarr);
						$ordParams=[
							'sf_order_id' => 0,
							'saleforce_crone' => 'failed',
							'api_source' => 'H2S'
						];
						$this->Order_model->update_order($order['id'],$ordParams);
						if($lastID){
							$ip_address =  $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '127.0.0.1';
							$logData = [
								'post_id'   => $lastID,
								'end_point' => 'create_order',
								'pay_load'  => json_encode($Newparams),
								'response'  => $response['body'],
								'ip_address'=> $ip_address,
								'source'    => 'H2S',
								'status'    => 'failed',
								'error_code'=> $response['http_code']
							];
							checkSfApiLogs($logData);
						}
					}
					
				}
		  	}
		}
		  	$counter++;
			if($counter % 10 === 0) {
			sleep(1);
			}
	     }
		
	    }else{ echo "No Order Found"; }
	  }else{ echo "No Toaken Found"; }
   }

    function updateSalesOrderTreatmentType(){  
          //$this->Kansoft_api_model->cron_logs("SalesForce Product Master");
          $method= "PATCH";
          $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
          $apiUrl= $tokenResult['instance_url']."/services/data/v63.0/composite/sobjects"; 
	      $token= $tokenResult['access_token'];
	    if(!empty($token)){
		 $orders=$this->Salesforce_to_hiims->get_hiims_order_treatment_type();
          foreach($orders as $order){ 
			  $params = [];
              if(!empty($order['sf_order_id'])){
			  $params = [
						"allOrNone" => false,
						"records" => [
							[
								"attributes" => [
									"type" => "Order"
								],
								"id" => $order['sf_order_id'],
								"Treatment_Type__c" => $order['patient_type'] ? $order['patient_type'] : 'opd',
								"Treatment_ID__c" => $order['patient_id'] ? $order['patient_id'] : $order['app_patient_id']
							]
						]
					];

			   	$response=SaleForceApiRequest($params, $token, $apiUrl, $method);
			   	$updParams=array('order_id'=>$order['id'],'salesforce_id'=>$order['sf_order_id']);
			    $this->Salesforce_to_hiims->addOrderTratmentType($updParams);
				sleep(1);
              }
				
           }
           
         
        }else{ echo "No Token Found"; }
     }


	public function oldOrderUpdateSaleForceID(){
    $this->db->select('orders.id, saleforce_order_list.saleforce_order_id')
    ->from('orders')
    ->join('saleforce_order_list', 'saleforce_order_list.order_id = orders.id', 'left')
    ->where('orders.api_source', 'H2S')
    ->where('orders.saleforce_crone', 'failed')
    ->group_start()
        ->where('saleforce_order_list.status', 'success')
        ->where('saleforce_order_list.saleforce_order_id !=', '')
    ->group_end();
    //->limit(1);

        //->limit(50);

    $query = $this->db->get();
    $result = $query->result();

    foreach ($result as $row) {
        if (!empty($row->saleforce_order_id)) {
            $this->db->where('id', $row->id)
                ->update('orders', [
                    'sf_order_id'     => $row->saleforce_order_id,
                    'saleforce_crone' => 'yes',
                ]);

            echo "Updated Order ID {$row->id} with Salesforce Order ID {$row->saleforce_order_id}\n";
        } else {
            echo "No Salesforce order found for Order ID {$row->id}\n";
        }
    }
}


function pushPatientDischarge(){
      $method= "POST";
	  $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
	  $token= $tokenResult['access_token'];
	  $url= $tokenResult['instance_url']."/services/apexrest/discharge"; 
	   if(!empty($token)){
		$getDischarge=$this->Salesforce_to_hiims->get_hiims_patient_discharge_list();
		 pre($getDischarge);
        foreach($getDischarge as $c){
			
	     $array = [
				"patientSFId" => $c['saleforce_registrationid'],
				"dischargeDate" => date("Y-m-d", strtotime($c['created_at'])),
			];
           $response = SaleForceApiRequest($array, $token,  $url, $method);
		  
		   if($response['http_code'] == 200 || $response['http_code'] == 201 || $response['http_code'] == 500) {
					$this->Salesforce_to_hiims->update_discharge_crone($c['id']);
				}
				
           
		 }
		}
	}

	function getoldorderKansoftStatus(){
		$order_id 		 = '';
		$orders = $this->Salesforce_to_hiims->get_all_orders_status();

		//echo "Total Records: " . $orders['total'] . "<br>";

		if ($orders['total'] > 0) {
			foreach ($orders['data'] as $order) {

				//$kansoft_order  	= $this->Kansoft_api_model->getorderstatus($order['id']);
				//$salesForce_order 	= $this->get_salesforcesOrderStatus($order['sf_order_id']);

				//$old_saleforce_order_status = !empty($salesForce_order) ? $salesForce_order : null;
				/*$old_kansoft_order_status   = (isset($kansoft_order->data) && !empty($kansoft_order->data->orderStatus)) 
												? strtolower($kansoft_order->data->orderStatus) 
												: null; */
				$old_hiims_order_status     = $order['delivery_status'];
				$kansoft_id  				= $order['response_id'];
				$order_id    				= $order['id'];
				$match_pattern 				= "N";

				
				// Insert data
				$insertData = [
					'order_id'                 => $order_id,
					'kansoft_id'               => $kansoft_id,
					'match_pattern'            => $match_pattern,
					'old_hiims_order_status'   => $old_hiims_order_status,
				];

				
				//$this->db->insert('order_status_verify', $insertData);
			}
		}

	}

	function get_salesforcesOrderStatus($s_order_id) {
		$tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
		if (!empty($tokenUrl['access_token'])) {

			$s_order_id = urlencode($s_order_id);
			$query      = "SELECT Status FROM Order WHERE Id= '$s_order_id'";
			$query      = urlencode($query);
			$url        = SALESFORCE_API_URL . "/services/data/v62.0/query/?q=" . $query;

			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'GET',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Bearer ' . $tokenUrl['access_token'],
				),
			));

			$response = curl_exec($curl);
			curl_close($curl);

			$data = json_decode($response, true);

			if (!empty($data) 
				&& isset($data['records']) 
				&& !empty($data['records'][0]) 
				&& isset($data['records'][0]['Status'])) 
			{
				return strtolower($data['records'][0]['Status']);
			} else {
				return null; 
			}
		}

		return null;
	}


	function syncSaleforceOrderStatus(){
		$orders = $this->Salesforce_to_hiims->get_order_verify_data(50, 'salesforce');

		if (!empty($orders)) {
			foreach ($orders as $order) {
				$order_id = $order['order_id'];

				// Get order detail
				$orderDetail = $this->Salesforce_to_hiims->get_order($order_id);

				if (!empty($orderDetail) && !empty($orderDetail['sf_order_id'])) {
					$s_order_id = $orderDetail['sf_order_id'];

					// Get Salesforce status
					$SaleForceStatus = $this->get_salesforcesOrderStatus($s_order_id);

					// Fallback to NULL if empty
					$old_saleforce_order_status = !empty($SaleForceStatus) ? $SaleForceStatus : null;

					// Update record
					$this->db->where('order_id', $order_id);
					$update = $this->db->update('order_status_verify', [
						'old_saleforce_order_status' => $old_saleforce_order_status,
					]);

					if (!$update) {
						log_message('error', "Failed to update order_status_verify for order_id: {$order_id}");
					}
				} else {
					log_message('error', "No sf_order_id found for order_id: {$order_id}");
				}
			}
		}
	}

	function syncKansoftOrderStatus(){
		$orders = $this->Salesforce_to_hiims->get_order_verify_data(50, 'kansoft');

		if (!empty($orders)) {
			foreach ($orders as $order) {
				$order_id = $order['order_id'];

				// Get order detail
				$orderDetail = $this->Salesforce_to_hiims->get_order($order_id);

				if (!empty($orderDetail) && !empty($orderDetail['response_id'])) {
					$kansoft_id = $orderDetail['response_id'];

					// Get Kansoft status
					$kansoft_order  			= $this->Kansoft_api_model->getorderstatus($kansoft_id);

					// Fallback to NULL if empty
					$old_kansoft_order_status   = (isset($kansoft_order->data) && !empty($kansoft_order->data->orderStatus)) 
												? strtolower($kansoft_order->data->orderStatus) 
												: null;

					// Update record
					$this->db->where('order_id', $order_id);
					$update = $this->db->update('order_status_verify', [
						'old_kansoft_order_status' => $old_kansoft_order_status,
					]);

					if (!$update) {
						log_message('error', "Failed to update order_status_verify for order_id: {$order_id}");
					}
				} else {
					log_message('error', "No sf_order_id found for order_id: {$order_id}");
				}
			}
		}
	}

//hiims to SF OPD patient data update
function saleforceOPDAccountUpdate(){
    $tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
    if(!empty($tokenUrl['access_token'])) {
        $opdData=$this->Salesforce_to_hiims->get_today_opd_list();
	    foreach($opdData as $opd){
        $patientType = (strtotime(date('Y-m-d', strtotime($opd['registration_date']))) < strtotime(date('Y-m-d', strtotime($opd['created_at'])))) ? 'Old' : 'New';
        $healthData=array();
        $logsData=[
            'Swadeshi_Health_Card_No__c'=>$opd['jshealth_card_no']??'',
            'Branch__c'=>$opd['branch_name'],
            'OPD_Dr__c'=>$opd['doctor_name'],
            'OPD_Dr_Employee_Code__c'=>$opd['d_emp_id']??'',
            'Consultation_Fee__c'=>$opd['opd_orderPrice']?? 0,
            'Consultation_Fee_Date__c' => (!empty($opd['opd_order_date']) && date('Y-m-d', strtotime($opd['opd_order_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($opd['opd_order_date'])) : '',
            'Patient_Name__c'=>$opd['patient'],
            'Gender__c'=>$opd['gender']??"",
            'Age__c'=>$opd['age']?? 1,
            //'Shipping_Pincode__c'=>(int) $opd['pin_code'],
            'City__c'=>$opd['city'],
            'State__c'=>$opd['state'],
            'Country__c'=>$opd['country'],
            'Occupation__c'=>$opd['occupation'],
            'Govt_Panel__c'=>$opd['patient_panel'],
            'Diagnosis__c'=>$opd['diagnosis_name'],
			'VisitDate__c' => (!empty($opd['created_at']) && date('Y-m-d', strtotime($opd['created_at'])) != '1970-01-01') ? date('Y-m-d', strtotime($opd['created_at'])) : '',
            'Patient_Type_Old_New__c' => $patientType
            ]; 
            if($opd['jshealth_card_no']){
            $healthCardData=$this->Salesforce_to_hiims->patientHealthCardJourney($opd['uhid']);
            $healthData=[
            'Health_point_balance__c'=>$healthCardData['balance'],
            'Health_point_earn__c'=>$healthCardData['earn']??'',
            'Health_point_redeem__c'=>$healthCardData['redeem']??'',
            'Health_point_redeem_date__c'=>(!empty($healthCardData['redeem_last_date']) && date('Y-m-d', strtotime($healthCardData['redeem_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['redeem_last_date'])): '',
            'Health_point_earn_date__c' => (!empty($healthCardData['earn_last_date']) && date('Y-m-d', strtotime($healthCardData['earn_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['earn_last_date'])) : '',
            'Source_of_point_earn__c'=>$healthCardData['Source_of_point_earn'],
            'Source_of_point_redeem__c'=>$healthCardData['Source_of_point_redeem'],
            'Order_id_Against_point_redeem__c'=>$healthCardData['last_redeem_order_id'],
            'ExpireDate__c' => (!empty($healthCardData['expired_last_date']) && date('Y-m-d', strtotime($healthCardData['expired_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['expired_last_date'])) : '',
            'ChandanLab__c'=>$healthCardData['chandan_lab_coins']??'',
            'Patient_Name__c'=>$opd['patient'],
            //'Age_Gender__c'=>$opd['age'].'-'.$opd['gender'],
            //'VisitDate__c' => (!empty($opd['created_at']) && date('Y-m-d', strtotime($opd['created_at'])) != '1970-01-01') ? date('Y-m-d', strtotime($opd['created_at'])) : '',
            'ClientNameBranch__c'=>$opd['branch_name'],
            'DrNameHiims__c'=>$opd['doctor_name'],
            ];
            }
        
        //pre($healthCardData);
        $logsData = array_merge($logsData, $healthData);
        $method = 'PATCH';
		$url =  SALESFORCE_API_URL . '/services/data/v63.0/sobjects/Account/'. $opd['saleforce_registrationid'];
        $result = SaleForceApiRequest($logsData, $tokenUrl['access_token'],  $url, $method);
         if($result['http_code'] == 204){
			$responseArr = [   
						'uhid' 	        => $opd['uhid'],
						'section'       => 'opd',
						'payload'  => json_encode($logsData, true), 
						'response' 		=> json_encode($result, true),
						'status	'     	=> 'success',
						'created_date'  =>date('Y-m-d')
					];
		  }else{
				$responseArr = [   
						'uhid' 	        => $opd['uhid'],
						'section'       => 'opd',
						'payload'  => json_encode($logsData, true), 
						'response' 		=> json_encode($result, true),
						'status	'     	        => 'failed',
						'created_date'  =>date('Y-m-d')
					];
				
		  }
		  
        $this->Salesforce_to_hiims->addSFAccountLogs($responseArr);
        }
    }
}

//hiims to SF IPD patient data update
function saleforceIPDAccountUpdate(){
    $tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
    if(!empty($tokenUrl['access_token'])) {
        $ipdData=$this->Salesforce_to_hiims->get_active_ipd_daycare_list();
         foreach($ipdData as $data){
            $healthData = [];
            $sspData    = [];
            $mmbData    = [];
            $saleData   = [];
          $logsData=[
            'DoctorName__c'=>$data['doctor_name'],
            'Dr_Employee_Code__c'=>$data['d_emp_id']??'',
            'OPD_Id__c'=>$data['patient_opd_id']??'',
            //'OPD_Date__c' => (!empty($data['opd_date']) && date('Y-m-d', strtotime($data['opd_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($data['opd_date'])) : '',
            'IPD__c'=>$data['id']??'',
            'Admission_Date__c' => (!empty($data['created_at']) && date('Y-m-d', strtotime($data['created_at'])) != '1970-01-01') ? date('Y-m-d', strtotime($data['created_at'])) : '',
            'IPD_Dr__c'=>$data['doctor_name'],
            'IPD_Dr_Employee_Code__c'=>$data['d_emp_id']??'',
            'Stay_Count__c'=>$data['total_days']??'',
            'Room_Type__c'=>$data['room_type']??'',
            'Day_Care__c'=>($data['type'] == 'day_care') ? 'yes' : '',
            'Day_Care_Date__c' => (!empty($data['created_at']) && date('Y-m-d', strtotime($data['created_at'])) != '1970-01-01') ? date('Y-m-d', strtotime($data['created_at'])) : '',
            'Day_Care_Dr_Employee_Code__c'=>$data['d_emp_id']??''
            ]; 
            if($data['jshealth_card_no']){
            $healthCardData=$this->Salesforce_to_hiims->patientHealthCardJourney($data['uhid']);
            $healthData=[
            'Health_point_balance__c'=>$healthCardData['balance']??'',
            'Health_point_earn__c'=>$healthCardData['earn']??'',
            'Health_point_redeem__c'=>$healthCardData['redeem']??'',
            'Health_point_redeem_date__c'=>(!empty($healthCardData['redeem_last_date']) && date('Y-m-d', strtotime($healthCardData['redeem_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['redeem_last_date'])): '',
            'Health_point_earn_date__c' => (!empty($healthCardData['earn_last_date']) && date('Y-m-d', strtotime($healthCardData['earn_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['earn_last_date'])) : '',
            'Source_of_point_earn__c'=>$healthCardData['Source_of_point_earn']??'',
            'Source_of_point_redeem__c'=>$healthCardData['Source_of_point_redeem']??'',
            'Order_id_Against_point_redeem__c'=>$healthCardData['last_redeem_order_id']??'',
            'ExpireDate__c' => (!empty($healthCardData['expired_last_date']) && date('Y-m-d', strtotime($healthCardData['expired_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['expired_last_date'])) : '',
            'ChandanLab__c'=>$healthCardData['chandan_lab_coins']??'',
            'Patient_Name__c'=>$opd['patient'],
            'Age_Gender__c'=>$opd['age'].'-'.$opd['gender']??'',
            'VisitDate__c' => (!empty($opd['created_at']) && date('Y-m-d', strtotime($opd['created_at'])) != '1970-01-01') ? date('Y-m-d', strtotime($opd['created_at'])) : '',
            'ClientNameBranch__c'=>$opd['branch_name'],
            'DrNameHiims__c'=>$opd['doctor_name'],
            ];
            }
        
        $SSPackageData=$this->Salesforce_to_hiims->patientSSPackageDetail($data['uhid']);
        if(!empty($SSPackageData['Shuddhi_Sankalp__c'])){
            $sspData=[
            'Shuddhi_Sankalp__c' => $SSPackageData['Shuddhi_Sankalp__c'],
            'Package_Type__c' => $SSPackageData['Package_Type__c'],
            'Total_Amount__c' => $SSPackageData['Total_Amount__c'],
            'Pending_Amount__c' => $SSPackageData['Pending_Amount__c'],
            'Discount__c' => $SSPackageData['Discount__c'],
            'Payment_Method__c' => $SSPackageData['Payment_Method__c'],
            'Join_Date__c' => (!empty($SSPackageData['Join_Date__c']) && date('Y-m-d', strtotime($SSPackageData['Join_Date__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($SSPackageData['Join_Date__c'])) : '',
		    'ExpireDate__c' => (!empty($SSPackageData['ExpireDate__c']) && date('Y-m-d', strtotime($SSPackageData['ExpireDate__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($SSPackageData['ExpireDate__c'])) : '',
            //'Pending_Amount_Collection_Date__c' => $SSPackageData[''],
            'Status__c' => $SSPackageData['Status__c'],
            'Order_Id__c' => $SSPackageData['Order_Id__c'],
            'Is_Refund__c' => $SSPackageData['Is_Refund__c']??'',
            'Refund_Status__c' => $SSPackageData['Refund_Status__c']??'',
            'Refund_Reason__c' => $SSPackageData['Refund_Reason__c']??'',
            'Refund_Amount__c' => $SSPackageData['Refund_Amount__c']??'',
            'Staff_Name_Employee_Code__c' => $SSPackageData['Staff_Name_Employee_Code__c']??''
            ];
        }
        $MMBPackageData=$this->Salesforce_to_hiims->patientMMBPackageDetail($data['uhid']);
        if(!empty($MMBPackageData['CGM_Total_Amount__c'])){
            $mmbData=[
            'CGM_Total_Amount__c' => $MMBPackageData['CGM_Total_Amount__c'],
            'CGM_Amount_Paid__c' => $MMBPackageData['CGM_Amount_Paid__c'],
            'CGM_Service_Amount__c' => $MMBPackageData['CGM_Service_Amount__c'],
            'CGM_Pending_Amount__c' => $MMBPackageData['CGM_Pending_Amount__c'],
            'CGM_Discount__c' => $MMBPackageData['CGM_Discount__c'],
            'CGM_Payment_Method__c' => $MMBPackageData['CGM_Payment_Method__c'],
            'CGM_Join_Date__c' => (!empty($MMBPackageData['CGM_Join_Date__c']) && date('Y-m-d', strtotime($MMBPackageData['CGM_Join_Date__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($MMBPackageData['CGM_Join_Date__c'])) : '', 
			'CGM_Expiry_Date__c' => (!empty($MMBPackageData['CGM_Expiry_Date__c']) && date('Y-m-d', strtotime($MMBPackageData['CGM_Expiry_Date__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($MMBPackageData['CGM_Expiry_Date__c'])) : '',
            //'CGM_Total_Visit__c' => $MMBPackageData[''],
            //'CGM_Pending_Amount_Collection_Date__c' => $MMBPackageData[''],
            'CGM_Status__c' => $MMBPackageData['CGM_Status__c'],
            'CGM_Order_Id__c' => $MMBPackageData['CGM_Order_Id__c'],
            'CGM_Is_Refund__c' => $MMBPackageData['CGM_Is_Refund__c'],
            'CGM_Refund_Status__c' => $MMBPackageData['CGM_Refund_Status__c'],
            'CGM_Refund_Reason__c' => $MMBPackageData['CGM_Refund_Reason__c'],
            'CGM_Refund_Amount__c' => $MMBPackageData['CGM_Refund_Amount__c']
            ];
        }
        
        $SalesData=$this->Salesforce_to_hiims->get_patient_total_sales($data['uhid']);
        if(!empty($SalesData['service_amount']) OR !empty($SalesData['product_amount'])){
            $saleData=[
            'Service_Sale__c'=>$SalesData['service_amount'],
            'Total_Sale__c'=>$SalesData['service_amount']+$SalesData['product_amount'],
            'Sales_Discount__c'=>$SalesData['total_discount'],
            'Billing_Date__c' => (!empty($SalesData['bill_date']) && date('Y-m-d', strtotime($SalesData['bill_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($SalesData['bill_date'])) : '',
            'Advance_Amount__c'=>$SalesData['advance_amount'],
            'Payment_Mode__c'=>$SalesData['payment_mode'],
            'Payment_Method_Sales__c'=>$SalesData['payment_method'],
            'Transcation_Id__c'=>$SalesData['transactionid'],
            'Payment_Date__c' => (!empty($SalesData['payment_date']) && $SalesData['payment_date'] != '0000-00-00' && date('Y-m-d', strtotime($SalesData['payment_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($SalesData['payment_date'])) : '',
            'Order_No__c'=>$SalesData['order_id'],
            'Dr_Name_billing__c'=>$SalesData['doctor_name'],
            'Dr_Employee_Code__c'=>$SalesData['d_emp_id'],
            'Branch_Name__c'=>$SalesData['branch_name'],
            'Discount_Approved_By__c'=>$SalesData['discount_approved_by'],
            'Wallet_Balance__c'=>$SalesData['wallet_balance']
            ];
            }
        
        $finalData = array_merge($logsData,$healthData,$sspData,$mmbData,$saleData);
        $method = 'PATCH';
		$url =  SALESFORCE_API_URL . '/services/data/v63.0/sobjects/Account/'. $data['saleforce_registrationid'];
        $result = SaleForceApiRequest($logsData, $tokenUrl['access_token'],  $url, $method);
         if($result['http_code'] == 204){
			$responseArr = [   
						'uhid' 	        => $data['uhid'],
						'section'       => 'ipd',
						'payload'  => json_encode($finalData, true), 
						'response' 		=> json_encode($result, true),
						'status	'     	=> 'success',
						'created_date'  =>date('Y-m-d')
					];
		  }else{
				$responseArr = [   
						'uhid' 	        => $data['uhid'],
						'section'       => 'ipd',
						'payload'  => json_encode($finalData, true), 
						'response' 		=> json_encode($result, true),
						'status	'     	        => 'failed',
						'created_date'  =>date('Y-m-d')
					];
				
		  }
		  
        $this->Salesforce_to_hiims->addSFAccountLogs($responseArr);
        }
    }
}

//hiims to SF Discharge patient data update
function saleforceDischargeAccountUpdate(){
    $tokenUrl = $this->Salesforce_to_hiims->get_latest_token();
    if(!empty($tokenUrl['access_token'])) {
        $dischargeData=$this->Salesforce_to_hiims->get_discharge_patient_list();
		if(!empty($dischargeData)){
         foreach($dischargeData as $data){
			$dischargeData = [];
            $healthData = [];
            $sspData    = [];
            $mmbData    = [];
            $saleData   = [];
			$dischargeData=['Discharge_Date__c'=>(!empty($data['discharge_date']) && date('Y-m-d', strtotime($data['discharge_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($data['discharge_date'])) : ''];
            $healthCardData=$this->Salesforce_to_hiims->patientHealthCardJourney($data['uhid']);
            if($healthCardData['balance']){
            $healthData=[
            'Health_point_balance__c'=>$healthCardData['balance'],
            'Health_point_earn__c'=>$healthCardData['earn'],
            'Health_point_redeem__c'=>$healthCardData['redeem'],
            'Health_point_redeem_date__c'=>(!empty($healthCardData['redeem_last_date']) && date('Y-m-d', strtotime($healthCardData['redeem_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['redeem_last_date'])): '',
            'Health_point_earn_date__c' => (!empty($healthCardData['earn_last_date']) && date('Y-m-d', strtotime($healthCardData['earn_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['earn_last_date'])) : '',
            'Source_of_point_earn__c'=>$healthCardData['Source_of_point_earn'],
            'Source_of_point_redeem__c'=>$healthCardData['Source_of_point_redeem'],
            'Order_id_Against_point_redeem__c'=>$healthCardData['last_redeem_order_id'],
            'ExpireDate__c' => (!empty($healthCardData['expired_last_date']) && date('Y-m-d', strtotime($healthCardData['expired_last_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($healthCardData['expired_last_date'])) : '',
            'ChandanLab__c'=>$healthCardData['chandan_lab_coins'],
            'Patient_Name__c'=>$opd['patient'],
            'Age_Gender__c'=>$opd['age'].'-'.$opd['gender'],
            //'VisitDate__c' => (!empty($opd['created_at']) && date('Y-m-d', strtotime($opd['created_at'])) != '1970-01-01') ? date('Y-m-d', strtotime($opd['created_at'])) : '',
            'ClientNameBranch__c'=>$opd['branch_name'],
            'DrNameHiims__c'=>$opd['doctor_name'],
            ];
            }
        
        $SSPackageData=$this->Salesforce_to_hiims->patientSSPackageDetail($data['uhid']);
        if(!empty($SSPackageData['Shuddhi_Sankalp__c'])){
            $sspData=[
            'Shuddhi_Sankalp__c' => $SSPackageData['Shuddhi_Sankalp__c'],
            'Package_Type__c' => $SSPackageData['Package_Type__c'],
            'Total_Amount__c' => $SSPackageData['Total_Amount__c'],
            'Pending_Amount__c' => $SSPackageData['Pending_Amount__c'],
            'Discount__c' => $SSPackageData['Discount__c'],
            'Payment_Method__c' => $SSPackageData['Payment_Method__c'],
            'Join_Date__c' => (!empty($SSPackageData['Join_Date__c']) && date('Y-m-d', strtotime($SSPackageData['Join_Date__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($SSPackageData['Join_Date__c'])) : '',
		    'ExpireDate__c' => (!empty($SSPackageData['ExpireDate__c']) && date('Y-m-d', strtotime($SSPackageData['ExpireDate__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($SSPackageData['ExpireDate__c'])) : '',
            //'Pending_Amount_Collection_Date__c' => $SSPackageData[''],
            'Status__c' => $SSPackageData['Status__c'],
            'Order_Id__c' => $SSPackageData['Order_Id__c'],
            'Is_Refund__c' => $SSPackageData['Is_Refund__c'],
            'Refund_Status__c' => $SSPackageData['Refund_Status__c'],
            'Refund_Reason__c' => $SSPackageData['Refund_Reason__c'],
            'Refund_Amount__c' => $SSPackageData['Refund_Amount__c'],
            'Staff_Name_Employee_Code__c' => $SSPackageData['Staff_Name_Employee_Code__c']
            ];
        }
        $MMBPackageData=$this->Salesforce_to_hiims->patientMMBPackageDetail($data['uhid']);
        if(!empty($MMBPackageData['CGM_Total_Amount__c'])){
            $mmbData=[
            'CGM_Total_Amount__c' => $MMBPackageData['CGM_Total_Amount__c'],
            'CGM_Amount_Paid__c' => $MMBPackageData['CGM_Amount_Paid__c'],
            'CGM_Service_Amount__c' => $MMBPackageData['CGM_Service_Amount__c'],
            'CGM_Pending_Amount__c' => $MMBPackageData['CGM_Pending_Amount__c'],
            'CGM_Discount__c' => $MMBPackageData['CGM_Discount__c'],
            'CGM_Payment_Method__c' => $MMBPackageData['CGM_Payment_Method__c'],
            'CGM_Join_Date__c' => (!empty($MMBPackageData['CGM_Join_Date__c']) && date('Y-m-d', strtotime($MMBPackageData['CGM_Join_Date__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($MMBPackageData['CGM_Join_Date__c'])) : '', 
			'CGM_Expiry_Date__c' => (!empty($MMBPackageData['CGM_Expiry_Date__c']) && date('Y-m-d', strtotime($MMBPackageData['CGM_Expiry_Date__c'])) != '1970-01-01') ? date('Y-m-d', strtotime($MMBPackageData['CGM_Expiry_Date__c'])) : '',
            //'CGM_Total_Visit__c' => $MMBPackageData[''],
            //'CGM_Pending_Amount_Collection_Date__c' => $MMBPackageData[''],
            'CGM_Status__c' => $MMBPackageData['CGM_Status__c'],
            'CGM_Order_Id__c' => $MMBPackageData['CGM_Order_Id__c'],
            'CGM_Is_Refund__c' => $MMBPackageData['CGM_Is_Refund__c'],
            'CGM_Refund_Status__c' => $MMBPackageData['CGM_Refund_Status__c'],
            'CGM_Refund_Reason__c' => $MMBPackageData['CGM_Refund_Reason__c'],
            'CGM_Refund_Amount__c' => $MMBPackageData['CGM_Refund_Amount__c']
            ];
        }
        
        $SalesData=$this->Salesforce_to_hiims->get_patient_total_sales($data['uhid']);
        if(!empty($SalesData['service_amount']) OR !empty($SalesData['product_amount'])){
            $saleData=[
            'Service_Sale__c'=>$SalesData['service_amount'],
            'Total_Sale__c'=>$SalesData['service_amount']+$SalesData['product_amount'],
            'Sales_Discount__c'=>$SalesData['total_discount']??0,
            'Billing_Date__c' => (!empty($SalesData['bill_date']) && date('Y-m-d', strtotime($SalesData['bill_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($SalesData['bill_date'])) : '',
            'Advance_Amount__c'=>$SalesData['advance_amount'],
            'Payment_Mode__c'=>$SalesData['payment_mode'],
            'Payment_Method_Sales__c'=>$SalesData['payment_method'],
            'Transcation_Id__c'=>$SalesData['transactionid'],
            'Payment_Date__c' => (!empty($SalesData['payment_date']) && $SalesData['payment_date'] != '0000-00-00' && date('Y-m-d', strtotime($SalesData['payment_date'])) != '1970-01-01') ? date('Y-m-d', strtotime($SalesData['payment_date'])) : '',
            'Order_No__c'=>$SalesData['order_id'],
            'Dr_Name_billing__c'=>$SalesData['doctor_name'],
            'Dr_Employee_Code__c'=>$SalesData['d_emp_id'],
            'Branch_Name__c'=>$SalesData['branch_name'],
            'Discount_Approved_By__c'=>$SalesData['discount_approved_by']??'',
            'Wallet_Balance__c'=>$SalesData['wallet_balance']
            ];
            }
        
        $finalData = array_merge($dischargeData,$healthData,$sspData,$mmbData,$saleData);
		if(!empty($finalData)){
		$method = 'PATCH';
		$url =  SALESFORCE_API_URL . '/services/data/v63.0/sobjects/Account/'. $data['saleforce_registrationid'];
        $result = SaleForceApiRequest($finalData, $tokenUrl['access_token'],  $url, $method);
         if($result['http_code'] == 204){
			$responseArr = [   
						'uhid' 	        => $data['uhid'],
						'section'       => 'discharge',
						'payload'  => json_encode($finalData, true), 
						'response' 		=> json_encode($result, true),
						'status	'     	=> 'success',
						'created_date'  =>date('Y-m-d')
					];
		  }else{
				$responseArr = [   
						'uhid' 	        => $data['uhid'],
						'section'       => 'discharge',
						'payload'  => json_encode($finalData, true), 
						'response' 		=> json_encode($result, true),
						'status	'     	        => 'failed',
						'created_date'  =>date('Y-m-d')
					];
				
		  }
		 $this->Salesforce_to_hiims->addSFAccountLogs($responseArr);
		}
      }
    }
  }
}

}
