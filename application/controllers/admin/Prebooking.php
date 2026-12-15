<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Prebooking extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
		$this->load->model('Branch_model');	
        $this->load->model('Logs_model');		
        $this->load->model('Prebooking_model');
        $this->load->model('Payment_model');	
        $this->load->model('Package_model');
        $this->load->model('Registration_model');
        $this->load->model('Appointment_model');
        $this->load->model('Patient_model');
        $this->load->model('Patient_invoices_model');
        $this->load->model('Salesforce_to_hiims');
        $this->load->model('Configuration_model');		
		if(!$this->session->userdata('validated')){
				redirect('admin/login/index');
		}  		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
    function active(){  
	   // $data['prebooking'] = $this->Prebooking_model->get_branch_prebooking_list();
	   $data['branchs'] = $this->Branch_model->get_all_branch();
	    $data['_view'] = 'admin/prebooking/active_patient';
        $this->load->view('layouts/admin/body',$data);
    }
	function all_opd_prebooking_datatable(){
        $branch_id  =   $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"prebooking_id",
				2=>"patient",
				3=>"contact_number",
				4=>"branch_name",
				5=>"doctor_name",
				6=>"booking_type",
				7=>"price",
				8=>"payment_status",
				9=>"gender",
				10=>"city",
				11=>"state",
				12=>"created_at",
				13=>"action",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"prebooking_id",
							2=>"patient",
							3=>"contact_number",
							4=>"doctor_name",
							5=>"booking_type",
							6=>"price",
							7=>"payment_status",
							8=>"gender",
							9=>"city",
							10=>"state",
							11=>"created_at",
							12=>"action"
						  ];
			}
    
     $all_opd_prebooking 	=  $this->Prebooking_model->get_all_opd_prebooking_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_opd_prebooking['result'] ){

            foreach ($all_opd_prebooking['result'] as $key => $value) {
				$i++;
               
                $nestedData['id']               =   $i;
				if($branch_id == 0){
                	$nestedData['branch_name']       =   $value['branch_name'] ? $value['branch_name']:'';
				}
				$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$prebooking_id  				=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View">'.$value['id'].'</a>';
				
				$nestedData['prebooking_id']    =   $prebooking_id;
                $nestedData['patient']             =   $value['patient']?$value['patient']:'';

				$contact_number  = "XXXXX".substr($value['contact_number'], 5, 12);
                $nestedData['contact_number']    =   $contact_number;
                $nestedData['doctor_name']       =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['booking_type']      =   $value['booking_type']?$value['booking_type']:'';
                $nestedData['price']     		 =   $value['price']?$value['price']:'';
				$nestedData['payment_status']    =   $value['payment_status']?$value['payment_status']:'';
                $nestedData['gender']            =   $value['gender']?$value['gender']:'';
                $nestedData['city']       =   $value['city']?$value['city']:'';
				$nestedData['state']      =   $value['state']?$value['state']:'';
				$nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $nestedData['action']           =   $action_btn;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_opd_prebooking['totalRecord'],
            "recordsFiltered" => $all_opd_prebooking['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
		 /**
	 * IPD Active pre booking list to this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
	 function ipd_active(){  
	   // $data['prebooking'] = $this->Prebooking_model->get_branch_ipd_prebooking_list();
	   $data['branchs'] = $this->Branch_model->get_all_branch();
	    $data['_view'] = 'admin/prebooking/active_patient';
        $this->load->view('layouts/admin/body',$data);
    }
	
	function all_ipd_prebooking_datatable(){
        $branch_id  =   $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"prebooking_id",
				2=>"patient",
				3=>"contact_number",
				4=>"branch_name",
				5=>"doctor_name",
				6=>"booking_type",
				7=>"price",
				8=>"payment_status",
				9=>"gender",
				10=>"city",
				11=>"state",
				12=>"created_at",
				13=>"action",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"prebooking_id",
							2=>"patient",
							3=>"contact_number",
							4=>"doctor_name",
							5=>"booking_type",
							6=>"price",
							7=>"payment_status",
							8=>"gender",
							9=>"city",
							10=>"state",
							11=>"created_at",
							12=>"action"
						  ];
			}
    
     $all_opd_prebooking 	=  $this->Prebooking_model->get_all_ipd_prebooking_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_opd_prebooking['result'] ){

            foreach ($all_opd_prebooking['result'] as $key => $value) {
				$i++;
               
                $nestedData['id']               =   $i;
				if($branch_id == 0){
                	$nestedData['branch_name']       =   $value['branch_name'] ? $value['branch_name']:'';
				}
				$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$prebooking_id  				=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View">'.$value['id'].'</a>';
				
				$nestedData['prebooking_id']    =   $prebooking_id;
                $nestedData['patient']             =   $value['patient']?$value['patient']:'';

				$contact_number  = "XXXXX".substr($value['contact_number'], 5, 12);
                $nestedData['contact_number']    =   $contact_number;
                $nestedData['doctor_name']       =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['booking_type']      =   $value['booking_type']?$value['booking_type']:'';
                $nestedData['price']     		 =   $value['price']?$value['price']:'';
				$nestedData['payment_status']    =   $value['payment_status']?$value['payment_status']:'';
                $nestedData['gender']            =   $value['gender']?$value['gender']:'';
                $nestedData['city']       =   $value['city']?$value['city']:'';
				$nestedData['state']      =   $value['state']?$value['state']:'';
				$nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $nestedData['action']           =   $action_btn;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_opd_prebooking['totalRecord'],
            "recordsFiltered" => $all_opd_prebooking['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
	/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function active_detail($id){
        $data['prebooking'] = $this->Prebooking_model->get_prebooking_detail($id);
       	$data['booking_id'] = $id;
        $data['_view'] = 'admin/prebooking/active_patient_detail';
        $this->load->view('layouts/admin/body',$data);
	}
	

	/**
     * Search pre booking active patient 
	 * @param $start - Starting of appointment table's index to get query
     */
	function active_search(){		
		if($this->input->post()){
		
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('contact_number');
			
			$branch_id=$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
			
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');		
		}else{
			$branch_id = $_SESSION['branch_id'];
			$contact_number = $_SESSION['contact_number'];
		}		 
		$this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT'); 		
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT'); 
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT'); 
		$this->db->where('pre_booking.status', 'active');
		
		if(!empty($branch_id)){
          $this->db->where('pre_booking.branch_id',$branch_id);		
	    }	  
		if(!empty($contact_number)){
         $this->db->where('pre_booking.contact_number', $contact_number);
		}
		if(!empty($from_date)){
		 $this->db->where('pre_booking.appointment_date >=', $from_date);	
		}
		if(!empty($to_date)){
		 $this->db->where('pre_booking.appointment_date <=', $to_date);	
		}
	    $this->db->order_by('pre_booking.appointment_date', 'desc');    		 
			
        $data['prebooking'] = $this->db->get('pre_booking')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}		
		$data['branch_id'] = $branch_id;	
		$data['_view'] = 'admin/prebooking/active_patient';
        $this->load->view('layouts/admin/body',$data);
	}
	
	
	    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
    function confirmed(){  
	    $data['prebooking'] = $this->Prebooking_model->get_branch_confirmed_prebooking_list();
	    $data['_view'] = 'admin/prebooking/confirmed_patient';
        $this->load->view('layouts/admin/body',$data);
    }
	
		/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function confirmed_detail($id){
        $data['patient'] = $this->Prebooking_model->get_prebooking_detail($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/prebooking/confirm_detail';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Search pre booking confirmed patient
	 * @param $start - Starting of appointment table's index to get query
     */
	function confirmed_search(){		
		if($this->input->post()){
		
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('contact_number');
			
			$branch_id=$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
			
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');		
		}else{
			$branch_id = $_SESSION['branch_id'];
			$contact_number = $_SESSION['contact_number'];
		}		 
		$this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT'); 		
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT'); 
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT'); 
		$this->db->where('pre_booking.status', 'confirmed');
		
		if(!empty($branch_id)){
          $this->db->where('pre_booking.branch_id', $branch_id);		
	    }	  
		if(!empty($contact_number)){
         $this->db->where('pre_booking.contact_number', $contact_number);
		}
		if(!empty($from_date)){
		 $this->db->where('pre_booking.appointment_date >=', $from_date);	
		}
		if(!empty($to_date)){
		 $this->db->where('pre_booking.appointment_date <=', $to_date);	
		}
	    $this->db->order_by('pre_booking.appointment_date', 'desc');    		 
			
        $data['prebooking'] = $this->db->get('pre_booking')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}		
		$data['branch_id'] = $branch_id;	
		$data['_view'] = 'admin/prebooking/confirmed_patient';
        $this->load->view('layouts/admin/body',$data);
	}

	public function pre_booking_confirm($booking_id = '-1'){
		if ($booking_id === '-1') {	
			$this->session->set_flashdata('error', "Invalid booking ID, please try again");
			redirect('admin/prebooking/active');
		}
		
		if(isset($_POST) && count($_POST) > 0){
			if( isset($_POST['jshealth_card_no']) && !empty($_POST['jshealth_card_no'])){
				$this->load->model('Arogya_model');
				$response = $this->Arogya_model->checkHealthcardNumber(['healthcard' => $_POST['jshealth_card_no']]);
				if(!$response['success']){
					_setAlert('error_flash', $response['message'] , 1);
				}
			}

			$patientUHID =	$this->input->post('patient_uhid');	
			$bookingType =	'opd';
			$branch_id	 =	$this->session->userdata('login_branch');
			$bookingDetail = $this->Prebooking_model->get_prebooking_detail($booking_id);
			$POST = $_POST;
			$POST['patient_type'] = (isset($POST['patient_type']))? $POST['patient_type']: $bookingDetail['patient_type']??'';
			healthCardRequired($POST);

			$Is_Raferral = ( isset($POST['Is_Raferral']) && $POST['Is_Raferral'] == 'yes' 
										&& preg_match('/^[1-9][0-9]{9}$/', $POST['referral_mobile']) && $POST['referral_mobile'] && $POST['referral_uhid'] );

			$branchID  = ($branch_id > 0)? $branch_id: $bookingDetail['branch_id'];
			$doctor_id = ($branch_id > 0)? 0: $bookingDetail['doctor_id'];

		 	$params = [
				'branch_id' 	=> $branchID,
				'patient' 		=> $bookingDetail['patient'],
				'doctor_id' 	=> $doctor_id,
				'parent_name' 	=> $bookingDetail['parent_name'],
				'gender' 		=> $bookingDetail['gender'],
				'age' 			=> $bookingDetail['age'],
				'contact_number' => $bookingDetail['contact_number'],
				'email_address'  => $bookingDetail['email_address'],
				'pin_code' 		 => $bookingDetail['pin_code'],
				'address' 		 => $bookingDetail['address'],			
				'area_id' 		 => $bookingDetail['area_id'],
				'area' 			 => $bookingDetail['area'],
				'tehsil' 		 => $bookingDetail['tehsil'],
				'city' 			 => $bookingDetail['city'],			
				'state' 		 => $bookingDetail['state'],
				'country' 		 => $bookingDetail['country'],
				'marital_status' => $bookingDetail['marital_status'],
				'addiction'      => $bookingDetail['addiction'],
				'patient_type'   => $POST['patient_type'],
				'patient_sub_type' => $bookingDetail['patient_sub_type'],
				'benificiary_id'   => $bookingDetail['benificiary_id'],
				'attachment'       => $bookingDetail['attachment'],
				'ayush_covered'    => $bookingDetail['ayush_covered'],
				'remark'           => $bookingDetail['remark'],
				'added_by'         => $bookingDetail['added_by'],
		    ];
			
		  	if(empty($patientUHID)){
			 	$lastUhid	=	$this->Registration_model->get_branch_last_uhid($branchID);
			    $uhidYear	=	substr($lastUhid, -4);
				if($uhidYear==date('Y')){
				  $branchCode	=	substr($lastUhid,0,4);	 
				  $uhidNo		=	substr($lastUhid,4, -4)+1;
                  $UHIDNo 		= 	sprintf("%02d", $uhidNo);				  
				  $udih			=	$branchCode.$UHIDNo.date('Y');
				}else{
				  $branchCode	=	$this->Branch_model->get_branch_code($branchID); 
				  $udih			=	$branchCode."01".date('Y');
			    }
				$params['uhid'] = $udih;
				$registrationID = $this->Registration_model->add_registration($params);
				if($registrationID && isset($_POST['jshealth_card_no']) && !empty($_POST['jshealth_card_no']) ){
					
					mapArogyCardWithPatient(['card_number' => $_POST['jshealth_card_no']??'', 'uhid' => $params['uhid'], 'phone' => $bookingDetail['contact_number'], 'patient_id' => $registrationID  ]);
					addOrUpdate($this,  ['coins' => 0, 'patient' => ['uhid' => $params['uhid'], 'contact_number' => $bookingDetail['contact_number']] ] );

					$Is_Raferral = ( isset($POST['Is_Raferral']) && $POST['Is_Raferral'] == 'yes' 
										&& preg_match('/^[6-9][0-9]{9}$/', $POST['referral_mobile']) && $POST['referral_mobile'] && $POST['referral_uhid'] );

					$referralParams = ($Is_Raferral) ? [ 'uhid' => $udih, 'referral_name' => $POST['referral_name'],
														'referral_mobile' => $POST['referral_mobile'], 'source' => 'patient_referral', 
														'registration_id' => $registrationID, 'referral_uhid' => $POST['referral_uhid'] ] :
													[ 'uhid' => $udih, 'source'=>'VOPD Doctor/Call Center', 'registration_id' => $registrationID ];

					

					$referral_id = $this->Registration_model->add_patient_referral($referralParams);

					if($Is_Raferral){
						$TXN = [  'order_id'        => $registrationID, 'slug_type' => 'consultant',
								  'order_price'     => 500, 'sell_type' => 'service',
								  'registration_id' => $registrationID,
								  'patient'         => [ 'uhid' => $udih, 'contact_number' => $params['contact_number'] ] ];
						arogyaPointTransaction($TXN);
					}
				}

		   		$patientDetails = $this->Registration_model->get_patient_registration($registrationID);

			}else{
				$patientDetails = $this->Registration_model->get_patient_registration_by_uhid($patientUHID);
			}
		    
			//Booking type OPD
		    if($bookingType=='opd'){
				$appointmentDate =$this->input->post('appointment_date') ?: date("Y-m-d");
				$appointmentTime =$this->input->post('appointment_time');
		     	//$appointmentPrice =$this->input->post('appointment_price');
				$appointmentPrice  = 0;
				$appointmentDoctor_id = $this->input->post('doctor_id');
				if(empty($appointmentPrice)){
					$appointmentPrice = $bookingDetail['price'] ? $bookingDetail['price']: 0;			 
				}

			 	$consultancy_id = html_escape($this->input->post('consultancy_id'));
				if($consultancy_id > 0 ){
					$consultancy = callModel('Therapy_model', 'get_service', $consultancy_id );
					if($consultancy['price'] > 0 ){
						$consParams = [
						'doctor_id'           => $appointmentDoctor_id,
						'service_category'    => $consultancy['category'],
						'service_subcategory' => $consultancy['sub_category'],
						'service_id'          => $consultancy['id'],
						'uhid' 				  => $udih,
						'branch_id' 		  => getBranch(),
						'product_id'          => $consultancy['product_id'],
						'service_name'        => $consultancy['name'],
						'service_price'       => $consultancy['price'],
						'prodcode'            => $consultancy['prodcode'],
						'hsn_code'            => $consultancy['hsn_code'],
						'status'              => 'completed',
						'patient_type'        => $bookingType,
						'added_by'            => _allSession('id'),
						'group_id'            => _allSession('group_id')
						];
					}
				}

			 	$appDataArray = array('uhid'=>$patientDetails['uhid'],'branch_id'=>$branchID,'patient_id'=>$patientDetails['id'],'doctor_id'=>$appointmentDoctor_id,'doctor_fee'=>$appointmentPrice,'date_app'=>$appointmentDate,'time_slot'=>$appointmentTime,'diagnosis'=>$bookingDetail['diagnosis'],'remark'=>'Pre Booking','added_by' => $bookingDetail['added_by'],'pre_booking'=>'yes','pb_confirm_date'=>date('Y-m-d')); 

				if($consultancy_id > 0 ){
					$appDataArray['doctor_fee'] = $consultancy['price'];
				}
             	$patientID = $this->Appointment_model->add_appointment($appDataArray);  
				if($consultancy_id>0){
					$consParams['patient_id'] = $patientID;
					$serviceID = $this->Patient_model->add_patient_service($consParams);
				}
			 	if($patientID && $appointmentPrice>0 ){
			  		mapArogyCardWithPatient(['card_number' => $_POST['jshealth_card_no'], 'uhid' => $params['uhid'], 'phone' => $bookingDetail['contact_number'], 'patient_id' => $patientID  ]);
		      		$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
					$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
					$invoiceArray=array('patient_id'=>$patientDetails['id'],'branch_id'=>$branchID,'uhid'=>$patientDetails['uhid'],'amount_with_tax'=>$appointmentPrice,'amount_without_tax'=>$appointmentPrice,'company_initials'=>'JS','patient_name'=>$bookingDetail['patient'],'patient_location'=>$bookingDetail['state'],'patient_address'=>$bookingDetail['address'],'billing_location'=>$bookingDetail['address'],'year'=>date('Y'),'month'=>date('m'),'serial_no'=>$newSerialNo,'payment_type'=>'consultation','payment_status'=>'paid','patient_type'=>'opd','added_by'=>$bookingDetail['added_by']);
			  //$patientInvoiceID=$this->Patient_invoices_model->add_invoice($invoiceArray);
			  //inser patient payment
			  		$dataPayment = $this->Payment_model->get_patient_pre_booking_payment($booking_id); 	
			   		if(!empty($dataPayment)){
			    		if($dataPayment['status']=='unpaid'){ 
							$payment_mode =$this->input->post('payment_mode');
							$payment_method =$this->input->post('payment_method');
							$transaction_id =$this->input->post('transaction_id') ? $this->input->post('transaction_id') : '';
							$transation_date =$this->input->post('transation_date');	
							$paymentArr=array('title'=>'OPD Fee','patient_id'=>$patientID,'uhid'=>$patientDetails['uhid'],'Price'=>$appointmentPrice,'status'=>'paid','mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date);
							$this->Payment_model->update_patient_payment($dataPayment['id'],$paymentArr); 
						}else{
							$paymentArr=array('title'=>'OPD Fee','patient_id'=>$patientID,'uhid'=>$patientDetails['uhid']);
							$this->Payment_model->update_patient_payment($dataPayment['id'],$paymentArr); 
						}
					}else{
						$transation_date =date('Y-m-d');    
						$paymentArr=array('title'=>'OPD Fee','price'=>$appointmentPrice,'patient_id'=>$patientID,'uhid'=>$patientDetails['uhid'],'patient_type'=>'opd','status'=>'paid','transaction_date'=>$transation_date);
						$this->Payment_model->add_patient_payment($paymentArr);  
					}	
			    }
			  	//update bre booking status
				$bookParams=array('uhid'=>$patientDetails['uhid'],'status'=>'confirmed');
				$this->Prebooking_model->update_prebooking($booking_id,$bookParams);
			  	//redirect on detail page
			  
			  	if(!empty($bookingDetail['source_uuid'])){
                //$this->prebooking_conformation_status($booking_id);
					$opdPatient = $this->Prebooking_model->get_patient_opd($udih);
					$params = [
						"leadid" => $bookingDetail['source_uuid'],
						"phone" =>$bookingDetail['contact_number'],
						"uhid" => $udih,
						"opdid" =>$opdPatient['id'] ? $opdPatient['id'] : "",
						"ipdid" => "", // Lead will be converted to IPD Opportunity
						"clinicId" =>  $branchID,
						"DateOfVisit" => date('Y-m-d H:i:s'),
						"registrationID" => $patientDetails['id'],

					];
					$result = $this->sendDateToSalesforce([$params]);
				}

			    if(isset($serviceID) && $serviceID ){
					redirect('admin/registration/appointment/'.$patientID);
				}
			 	$this->session->set_flashdata('success', "Success! Patient Confirmed successfully");
			 	redirect('admin/prebooking/active_detail/'.$booking_id);
		   	}else{
			 //Booking type IPD  
			 $package_id =$this->input->post('package_id');
		     $package_start_date =$this->input->post('package_start_date');
			 $package_end_date =$this->input->post('package_end_date');
		     $appointmentPrice =$this->input->post('booking_price'); 
			 $appointmentDoctor_id =$this->input->post('doctor_id');
			 
			 if(empty($appointmentPrice)){
			 $appointmentPrice=$bookingDetail['price'];			 
			 }
			 	$dayDiff = strtotime($package_end_date) - strtotime($package_start_date);  
				  // 1 day = 24 hours
				  // 24 * 60 * 60 = 86400 seconds
				$totalDays=abs(round($dayDiff / 86400)+1);
				
			 $appDataArray=array('uhid'=>$patientDetails['uhid'],'branch_id'=>$branchID,'patient_id'=>$patientDetails['id'],'doctor_id'=>$appointmentDoctor_id,'entry_fee'=>$appointmentPrice,'diagnosis'=>$bookingDetail['diagnosis'],'remark'=>'Pre Booking','added_by' => $bookingDetail['added_by'],'group_id'=>10,'pre_booking'=>'yes','pb_confirm_date'=>date('Y-m-d')); 
             $patientID=$this->Patient_model->add_patient($appDataArray);  
			  if($patientID && $appointmentPrice>0){
				$dataPayment = $this->Payment_model->get_patient_pre_booking_payment($booking_id); 	
			    if(!empty($dataPayment)){
			    if($dataPayment['status']=='unpaid'){ 
				 $payment_mode =$this->input->post('payment_mode');
		          $payment_method =$this->input->post('payment_method');
		          $transaction_id =$this->input->post('transaction_id') ? $this->input->post('transaction_id') : '';
                  $transation_date =$this->input->post('transation_date');	
				  $payment_remark =html_escape($this->input->post('payment_remark'));
			      if(empty($payment_remark)){
			        $payment_remark ='Pre Booking';	
			      }
			
				 $paymentArr=array('patient_id'=>$patientID,'uhid'=>$patientDetails['uhid'],'Price'=>$appointmentPrice,'status'=>'paid','mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'remark'=>$payment_remark);
				 $this->Payment_model->update_patient_payment($dataPayment['id'],$paymentArr); 
			    }else{
			      $paymentArr=array('patient_id'=>$patientID,'uhid'=>$patientDetails['uhid']);
				  $this->Payment_model->update_patient_payment($dataPayment['id'],$paymentArr);
			    }
			    }else{
			    $transation_date =date('Y-m-d');    
                  $paymentArr=array('title'=>'Pre Booking Fee','price'=>$appointmentPrice,'patient_id'=>$patientID,'uhid'=>$patientDetails['uhid'],'patient_type'=>'opd','status'=>'paid','transaction_date'=>$transation_date);
				  $this->Payment_model->add_patient_payment($paymentArr);        
                }
			   //add Patient Package 
			   $pkgData=$this->Package_model->get_package($package_id);
			   $pkgArray=array('patient_id'=>$patientID,'doctor_id'=>$bookingDetail['doctor_id'],'package_id'=>$package_id,'package_name'=>$pkgData['package'],'package_price'=>$pkgData['price'],'start_date'=>$package_start_date,'end_date'=>$package_end_date,'total_days'=>$totalDays,'remark'=>'Pre Booking','pre_booking'=>'yes','invoice_id'=>$patientInvoiceID,'added_by'=>$bookingDetail['added_by'],'group_id'=>10);
			    $newPkgData=$this->Package_model->add_patient_package($pkgArray);
				
                 $configArr = $this->Configuration_model->get_configuration();
                   if($configArr['sms']=='on'){	
				     //Start SMS for Consent Confirmation of patient 
					 $patient_ID=base64_encode($patientID); 	
					 $consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patient_ID;
					 $shortLink=$this->shorturl->generateShortUrl($consentLink);	
					 $patientName=$$patientDetails['patient'];
					 $patientId=$patientDetails['uhid'];
					 $message="Dear $patientName your registration has been done, unique UHID number is $patientId. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
					 $mobile = $patientDetails['contact_number'];
					 $tempId=1007554335460818219;
					 $sender = 'HIIMSH';
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender); 
					 //End SMS for Consent Confirmation of patient 
                   }
				   
			 }
			 //update bre booking status
			 $bookParams=array('uhid'=>$patientDetails['uhid'],'status'=>'confirmed');
			 $this->Prebooking_model->update_prebooking($booking_id,$bookParams);
			  if(!empty($bookingDetail['source_uuid'])){
			  $ipdPatient = $this->Prebooking_model->get_patient_ipd($udih);
			   $params = [
				   "leadid" => $bookingDetail['source_uuid'],
				   "phone" =>$bookingDetail['contact_number'],
				   "uhid" => $udih,
				   "opdid" =>"",
				   "ipdid" => $ipdPatient['id'] ? $ipdPatient['id'] : "", 
				   "clinicId" =>  $branchID,
				  "DateOfVisit" => date('Y-m-d H:i:s'),
				 "registrationID" => $patientDetails['id'],


			   ];
               $result = $this->sendDateToSalesforce([$params]);
			   

			 
			 //redirect on detail page
			 
                //$this->prebooking_conformation_status($booking_id);
               }
			 $this->session->set_flashdata('success', "Success! Patient Confirmed successfully");
			 redirect('admin/prebooking/active_detail/'.$booking_id);   
			   
		   }
			
		}else{
			$appointmentDetail = $this->Prebooking_model->get_opd_patient_prebooking_details($booking_id); 
			$dataPayment = $this->Payment_model->get_patient_pre_booking_payment($booking_id,$appointmentDetail['uhid']);
			$data['booking_payment']=$dataPayment; 
			$data['appointment_detail']=$appointmentDetail;
			//for register prebooking in opd only
			$this->session->set_flashdata('success', "Success! Patient Confirmed successfully");
			$data['_view'] = 'admin/prebooking/active_detail';
            $this->load->view('layouts/admin/body',$data);		 
		}	
	}
	
		function prebooking_conformation_status($booking_id){
	    $bookingDetail = $this->Prebooking_model->get_prebooking_detail($booking_id);
    	$curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://bodyshudhi.com/admin/API/Consultations/prebookingConformationStatus',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 400,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => http_build_query(array('source_uuid'=>$bookingDetail['source_uuid'],'status'=>'confirm')),
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded'
          ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
	}
	
	function send_address_sms($id){
	    $bookingData = $this->Prebooking_model->get_prebooking_detail($id);
	    if(!empty($bookingData)){
    	    $branchData=$this->Branch_model->get_branch($bookingData['branch_id']); 
    	    if(!empty($branchData['shuddhi_uuid'])){
    	    $name=$bookingData['patient'];
    	    $contactNumber=$bookingData['contact_number'];
    	    $clinicID=$branchData['shuddhi_uuid'];
    	    $params=array('name'=>$name,'mobile_number'=>$contactNumber,'clinic_id'=>$clinicID);
    	    $response=$this->Prebooking_model->send_sms_prebooking_branch_address($params);
             if($response){
              $this->session->set_flashdata('success', $response);
             }else{
              $this->session->set_flashdata('error', "Error! please try again");   
             }
    		 redirect('admin/prebooking/active_detail/'.$id);
    	    }else{
    	    $this->session->set_flashdata('error', "Shuddhi ID not found! Please add"); 
	        redirect('admin/prebooking/active_detail/'.$id);    
    	    }	
	    }else{
	     $this->session->set_flashdata('error', "Pre Booking Details not found");  
	     redirect('admin/prebooking/active_detail/'.$id);
	    }
	}
	
	

	public function sendDateToSalesforce($params){
		$query 		= $this->db->get_where('branch', ['id' => $params[0]['clinicId']]);
		$row 		= $query->row();
		$tokenUrl 	= $this->Salesforce_to_hiims->get_latest_token();
		$apiurl 	= SALESFORCE_API_URL . '/services/apexrest/convertlead';
		$method 	= 'POST';
		$ip_address = $this->input->ip_address() ?? '0.0.0.0';
		//$result = SaleForceApiRequest($params, $tokenUrl['access_token'], $apiurl, $method);
		if(!empty($tokenUrl['access_token'])){
			try {
				$result 		= SaleForceApiRequest($params, $tokenUrl['access_token'], $apiurl, $method);
				$httpCode 		= $result['http_code'] ? $result['http_code'] : null;
				$responseBody 	= $result['body'] ? $result['body'] : 'No response';
				$json 			= json_decode($result['body'],true);
				$status 		= $json['results'][0]['status'];
				if ($json['results'][0]['status'] === 'Converted' && $json['results'][0]['errorMessage'] === null) {
					$Message = 'Lead Converted successfully';
				} else {
					$Message = isset($json['results'][0]['errorMessage']) ? $json['results'][0]['errorMessage'] : 'Unknown error occurred';
				}

				if ($result['http_code'] != 200) {
					$dataarr = [   
						'parent_uhid' 	=> $params[0]['uhid'],
						'branch_name'  	=> $row->name,
						'branch_id' 	=> $params[0]['clinicId'],
						'saleforce_id' 	=>  "",
						'api_source' 	=>  "H2S",
						'message'	    => $Message,
						'booking_id'    => $params[0]['leadid'],
						'payload_data'  => json_encode($params, true),
						'status'     	=> $status,
					];
					$lid =  $this->Salesforce_to_hiims->add_prebooking_list($dataarr);

					$logData = [
						'end_point'  => 'convert_lead',
						'post_id' 	=> $lid,
						'pay_load'   => json_encode($params, true),
						'response'   => $responseBody,
						'ip_address' => $ip_address,
						'source'     => 'H2S',
						'error_code' => $httpCode,
						'status'=> 'failed'
					];
					
					checkSfApiLogs($logData);
				}else{
					
					if($json['results'][0]['status']=='Converted'){
						$accountId=$json['results'][0]['accountId'];
						$registrationID=$params[0]['registrationID'];
						$dataarr = [   
							'saleforce_registrationid' => $accountId,
							'api_source'  	=> 'H2S',
							'saleforce_crone' 	=> 'yes',
						];
						$lid =  $this->Registration_model->update_registration($registrationID,$dataarr);
					}
					$dataarr = [   
						'parent_uhid' 	=> $params[0]['uhid'],
						'branch_name'  	=> $row->name,
						'branch_id' 	=> $params[0]['clinicId'],
						'saleforce_id' 	=>  "",
						'api_source' 	=>  "H2S",
						'message'	    => $Message,
						'booking_id'    => $params[0]['leadid'],
						'payload_data'  => json_encode($params[0], true),
						'status'     	=> $status
					];
	
					$lid =  $this->Salesforce_to_hiims->add_prebooking_list($dataarr);
					$logData = [
						'end_point'  => 'convert_lead',
						'post_id' 	=> $lid,
						'pay_load'   => json_encode($params, true),
						'response'   => $responseBody,
						'ip_address' => $ip_address,
						'source'     => 'H2S',
						'error_code' => $httpCode,
						'status'=> 'success'
					];
					
					checkSfApiLogs($logData);
				}
				


			} catch (Exception $e) {
				$dataarr = [   
					'parent_uhid' 	=> $params['uhid'],
					'branch_name'  	=> $row->name,
					'branch_id' 	=> $params['clinicId'],
					'saleforce_id' 	=>  "",
					'api_source' 	=>  "H2S",
					'message'	    => $Message,
					'booking_id'    => $params['leadid'],
					'payload_data'  => json_encode($params[0], true),
					'status	'     	=> $status,
				];
				$lid = $this->Salesforce_to_hiims->add_prebooking_list($dataarr);

				$logData = [
					'end_point'  => 'convert_lead',
					'post_id' 	=> $lid,
					'pay_load'   => json_encode($params, true),
					'response'   => $e->getMessage(),
					'ip_address' => $ip_address,
					'source'     => 'H2S',
					'error_code' => $result['http_code'] ?? null,
					'status'=> 'failed'
				];

				checkSfApiLogs($logData);
			}
		}else{
			echo "No Token Found";
		}
	}
	
	
}
//End of history controller