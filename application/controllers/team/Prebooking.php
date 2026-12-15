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
		$this->load->model('Registration_model');
        $this->load->model('Appointment_model'); 
		$this->load->model('Patient_model'); 
		$this->load->model('Package_model'); 
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');			
		if(!$this->session->userdata('validated')){
				redirect('team/login/index');
		} 
 
		$userGroupID=$this->session->userdata('group_id');
		$group=array(10,11,12);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('teamcontroller/');	
		}
				
    } 
	
	 /**
	 * pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
	function index(){  
         $loginUserID=$this->session->userdata('id');
		 $UserGroupID=$this->session->userdata('group_id');
 	     if(isset($_POST) && count($_POST) > 0){ 
		    $regType=$_POST['type'];
		     $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient' => html_escape($this->input->post('prefix')).' '.html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('patient_age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'email_address' => html_escape($this->input->post('email_address')),
			'pin_code' => html_escape($this->input->post('pin_code')),
			'address' => html_escape($this->input->post('address')),
			'area_id' => html_escape($this->input->post('area')),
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
            'diagnosis' => html_escape($this->input->post('diagnosis')),
			'sub_diagnosis' => html_escape($this->input->post('sub_diagnosis')),
			'booking_type'	=>$regType,
			'appointment_date' => html_escape($this->input->post('date_app')),
			'appointment_time' => html_escape($this->input->post('time_slot')),
			'package_id' => html_escape($this->input->post('package_id')),
			'package_start_date' => html_escape($this->input->post('start_date')),
			'package_end_date' => html_escape($this->input->post('end_date')),
			'remark' => html_escape($this->input->post('remarks')),
            'added_by'	=>$loginUserID,
		    );
			$areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
			 if($areaName){
			  $params['area']=$areaName;
			 }
		
			  //echo "<pre>";
			  //print_r($params); die;
			 $registration_id = $this->Prebooking_model->add_prebooking($params);
			if($registration_id){
			    $branchData=$this->Branch_model->get_branch($params['branch_id']); 
			   $clinicID=$branchData['shuddhi_uuid'];
			   if(!empty($clinicID)){
			    $params=array('name'=>$params['patient'],'mobile_number'=>$params['contact_number'],'clinic_id'=>$clinicID);     
			    $this->Prebooking_model->send_sms_prebooking_branch_address($params); 
			   }
			   $price= html_escape($this->input->post('price'));
				if($price>0){
				$encodePid=base64_encode($registration_id); 	
				$paymentLink=FRONT_WEB_URL.'/patient/prebooking/'.$encodePid;
				$shortLink=$this->shorturl->generateShortUrl($paymentLink,'SPATHY');
				$amtParams = array(
				 'uhid' => 'PRE',
				 'pre_booking_id' => $registration_id,
				 'title' => "Pre Booking Amount",
				 'price' => html_escape($this->input->post('price')),
				 'status'	=> 'unpaid',
				 'mode'	=> 'online',
				 'payment_method' => 'Payumoney',
				 'remark' => 'Pre Booking',
				 'patient_type' => $regType,
				 'pre_booking' => 'yes',
				 'payment_url' => $shortLink,
				 'added_by'	=> $loginUserID,
				 'group_id' => $UserGroupID,
				 'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
		         );
				 $payment=$this->Payment_model->add_patient_payment($amtParams);
				 if($payment){
				   $configArr = $this->Configuration_model->get_configuration();
                    if($configArr['sms']=='on'){	 
					 $totalAmount='INR'.$amtParams['price'];
					 //$message = 'Hi, Jeena Sikho has requested payment of '.$currency.' '.$totalAmount.' for Order #'.$udih.' Please complete your payment using '.$shortLink;
					 $message=" Payment details are ready. Please complete your payment of $totalAmount for $udih using this link: $shortLink Jeena Sikho HiiMS";
					 $mobile = $params['contact_number'];
					 $tempId=1777178653348200397;
					 $sender = 'SPATHY';
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);	
					}
				  }	
				}
				  //Admin logs start
				  $todayDate=date('Y-m-d h:i:s');
				  $patientName=$params['patient'];
				  $branchId=$params['branch_id'];
				  $uhid=$params['uhid'];
				  $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the patient with Patient Pre Booking ID:-{$registration_id} and patient name:- {$patientName} on Date:- {$todayDate}";
				  $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Pre Booking','notes'=>$notes);
				  $this->Logs_model->write_logs($logData);
				  //admin logs end	
				  $this->session->set_flashdata('success', 'Patient Pre Booking Added Successfully');
                  redirect('team/prebooking');
							
			 }
			
	 	 }else{  
		   $data['_view'] = 'team/prebooking/index';
		   $this->load->view('layouts/team/body',$data);
         }
	 }	
	 
	 
	 	function lead(){ 
		 if(isset($_POST) && count($_POST) > 0){
             $loginUserID=$this->session->userdata('id');	
             $UserGroupID=$this->session->userdata('group_id');			 
		     $regType=$_POST['type']; 
			 $patient_id=html_escape($this->input->post('patient_id'));
			 $uhid=html_escape($this->input->post('uhid'));
		     $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient' => html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('patient_age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'email_address' => html_escape($this->input->post('email_address')),
			'pin_code' => html_escape($this->input->post('pin_code')),
			'address' => html_escape($this->input->post('address')),			
			'area_id' => html_escape($this->input->post('area')),
			'tehsil' => html_escape($this->input->post('tehsil')),
			'city' => html_escape($this->input->post('city')),			
			'state' => html_escape($this->input->post('state')),
			'country' => html_escape($this->input->post('country')),
			'marital_status' => html_escape($this->input->post('marital_status')),
			'addiction' => serialize($this->input->post('addiction')),
			'ayush_covered' => html_escape($this->input->post('ayush_covered')),
            'added_by'	=>$loginUserID,		
		    );
			$updPatient=$this->Registration_model->update_registration($patient_id,$params);		
			if($updPatient){  
			$params['uhid']	=$uhid;
			$params['booking_type']	=$regType;
			$params['appointment_date'] = html_escape($this->input->post('date_app'));
			$params['appointment_time'] = html_escape($this->input->post('time_slot'));
			$params['package_id'] = html_escape($this->input->post('package_id'));
			$params['package_start_date'] = html_escape($this->input->post('start_date'));
			$params['package_end_date'] = html_escape($this->input->post('end_date'));
			$params['remark'] = html_escape($this->input->post('remarks'));
		    $registration_id = $this->Prebooking_model->add_prebooking($params);
			if($registration_id){
				$encodePid=base64_encode($registration_id); 	
				$paymentLink=FRONT_WEB_URL.'/patient/prebooking/'.$encodePid;
				$shortLink=$this->shorturl->generateShortUrl($paymentLink);
				$amtParams = array(
				 'uhid' => $uhid,
				 'pre_booking_id' => $registration_id,
				 'title' => "Pre Booking Amount",
				 'price' => html_escape($this->input->post('price')),
				 'status'	=> 'unpaid',
				 'mode'	=> 'online',
				 'payment_method' => 'Payumoney',
				 'remark' => 'Pre Booking',
				 'patient_type' => $regType,
				 'pre_booking' => 'yes',
				 'payment_url' => $shortLink,
				 'added_by'	=> $loginUserID,
				 'group_id' => $UserGroupID,
				 'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
		         );
				 $payment=$this->Payment_model->add_patient_payment($amtParams);
				 if($payment){
				   $configArr = $this->Configuration_model->get_configuration();
                    if($configArr['sms']=='on'){	 
					 $totalAmount='INR'.$amtParams['price'];
					 //$message = 'Hi, Jeena Sikho has requested payment of '.$currency.' '.$totalAmount.' for Order #'.$udih.' Please complete your payment using '.$shortLink;
					 $message=" Payment details are ready. Please complete your payment of $totalAmount for $udih using this link: $shortLink Jeena Sikho HiiMS";
					 $mobile = $params['contact_number'];
					 $tempId=1777178653348200397;
					 $sender = 'SPATHY';
					 //$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);	
					}
				  //Admin logs start
				  $todayDate=date('Y-m-d h:i:s');
				  $patientName=$params['patient'];
				  $branchId=$params['branch_id'];
				  $uhid=$params['uhid'];
				  $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the patient with Patient Pre Booking ID:-{$registration_id} and patient name:- {$patientName} on Date:- {$todayDate}";
				  $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Pre Booking','notes'=>$notes);
				  $this->Logs_model->write_logs($logData);
				  //admin logs end	
				  $this->session->set_flashdata('success', 'Patient Pre Booking Added Successfully');
                  redirect('team/prebooking');
				 }			
			 }
				  			  
			}
			
		 }else{ 			
	      $contactNumber=$this->uri->segment('4'); 
	      $data['leadData'] = $this->Prebooking_model->check_existing_patient($contactNumber);
		  $data['_view'] = 'team/prebooking/lead';
		  $this->load->view('layouts/team/body',$data);
		 }
	}
	
    /**
	 * OPD for pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
    function active(){  
	    $data['prebooking'] = $this->Prebooking_model->get_agent_active_prebooking();
	    $data['_view'] = 'team/prebooking/active_patient';
        $this->load->view('layouts/team/body',$data);
    }
	
	
	/**
     * Details appointment
	 * @param $booking_id - primary key to get record
	 *
     */
	function active_detail($booking_id){
        $data['prebooking'] = $this->Prebooking_model->get_prebooking_detail($booking_id);
		$data['_view'] = 'team/prebooking/active_patient_detail';
        $this->load->view('layouts/team/body',$data);
	}
	
	function active_edit($booking_id=-1){
		 if(isset($_POST) && count($_POST) > 0){
			 $contact_number=html_escape($this->input->post('contact_number'));
			 $payment_id=html_escape($this->input->post('payment_id'));
			 $payment_url=html_escape($this->input->post('payment_url'));
			 $bookingType=html_escape($this->input->post('booking_type'));
			 if($bookingType=='opd'){
			  $ptParams=array(
			 'appointment_date' => html_escape($this->input->post('date_app')),
			 'appointment_time' => html_escape($this->input->post('date_time')),
			 );
			 }else{
			 $ptParams=array(
			 'package_id' => html_escape($this->input->post('package_id')),
			 'package_start_date' => html_escape($this->input->post('start_date')),
             'package_end_date' => html_escape($this->input->post('end_date'))
			 );			 
			 }
			$updStatus=$this->Prebooking_model->update_prebooking($booking_id,$ptParams);
			 if($updStatus){
			  $newPrice=html_escape($this->input->post('price'));
               if(!empty($newPrice)){ 		
			    $amtParams = array(
			   'price' => $newPrice,
			   'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
		       );
			   $paymentStatus=html_escape($this->input->post('payment_status'));
				 if(!empty($paymentStatus)){
				  $amtParams['status'] = $paymentStatus;
				 }
			    if(!empty($_FILES['payment_reciept']['name']))
				{
				  $_FILES['file']['name']     = time().'-payment_reciept-'.$_FILES['payment_reciept']['name']; 	
				  $_FILES['file']['type']     = $_FILES['payment_reciept']['type']; 
                  $_FILES['file']['tmp_name'] = $_FILES['payment_reciept']['tmp_name']; 
                  $_FILES['file']['error']     = $_FILES['payment_reciept']['error']; 
                  $_FILES['file']['size']     = $_FILES['payment_reciept']['size']; 
			
			      $config['upload_path']          = "./public/uploads/images/payment_reciept";
				  $config['allowed_types']        = "jpg|jpeg|png|pdf";
				  $config['max_size']             = 2048;
				 
				  $this->load->library('upload', $config);				 
					if($this->upload->do_upload('file'))
					 {   
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/payment_reciept/".$upload_data['file_name'];
						$amtParams['receipt_url'] = $report_image;
					 }
				  
				}
			  $updPytStatus=$this->Payment_model->update_patient_payment($payment_id,$amtParams);
			  if($updPytStatus){
				  $configArr = $this->Configuration_model->get_configuration();
                      if($configArr['sms']=='on'){
						 $currency='INR';
						 $shortLink=$payment_url;
						 $totalAmount=html_escape($this->input->post('price'));
						 //$message = 'Hi, Jeena Sikho has requested payment of '.$currency.' '.$totalAmount.' for Order #'.$uhid.' Please complete your payment using '.$shortLink;
						 $message=" Payment details are ready. Please complete your payment of $totalAmount for $udih using this link: $shortLink Jeena Sikho HiiMS";
					     $mobile = $contact_number;
						 $tempId=1777178653348200397;
						 $sender = 'SPATHY';
						 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender); 
						 $this->session->set_flashdata('success', "Success! Payment link sent to $mobile successfully");
					  }				
				redirect('team/prebooking/active_detail/'.$booking_id);	
			   }
			  }
			 $this->session->set_flashdata('success', "Success! Patient Package updated  successfully");
			 redirect('team/prebooking/active_edit/'.$booking_id);	
			}
		 }else{
		   $data['prebooking'] = $this->Prebooking_model->get_prebooking_detail($booking_id);
		   $data['_view'] = 'team/prebooking/active_patient_edit';
           $this->load->view('layouts/team/body',$data); 
		 }
		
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
		$data['_view'] = 'team/prebooking/active_patient';
        $this->load->view('layouts/team/body',$data);
	}
	
	    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
    function confirmed(){  
	    $data['prebooking'] = $this->Prebooking_model->get_agent_confirm_prebooking();
	    $data['_view'] = 'team/prebooking/confirmed_patient';
        $this->load->view('layouts/team/body',$data);
    }
	
		/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function confirmed_detail($id){
        $data['patient'] = $this->Prebooking_model->get_prebooking_detail($id);
		//$data['patient_id'] = $id;
        $data['_view'] = 'team/prebooking/confirm_detail';
        $this->load->view('layouts/team/body',$data);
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
		$data['_view'] = 'team/prebooking/confirmed_patient';
        $this->load->view('layouts/team/body',$data);
	}
	
	function prebooking_send_payment_link($preBookingID=-1){
		$paymentDetail=$this->Payment_model->get_patient_pre_booking_payment($preBookingID);
		if(!empty($paymentDetail)){ 
			$patientDetail=$this->Prebooking_model->get_prebooking_detail($preBookingID);
			 $DateNow=date("Y-m-d H:i:s"); 
			 if($DateNow<$paymentDetail['expire_date'])
			 {   $configArr = $this->Configuration_model->get_configuration();
	               if($configArr['sms']=='on'){
					 $currency='INR';
					 $totalAmount='INR'.$paymentDetail['Price'];
					 $shortLink=$paymentDetail['payment_url'];
					 //$message = 'Hi, Jeena Sikho has requested payment of '.$currency.' '.$totalAmount.' for Order #'.$preBookingID.' Please complete your payment using '.$shortLink;
					 $message=" Payment details are ready. Please complete your payment of $totalAmount for $preBookingID using this link: $shortLink Jeena Sikho HiiMS";
					 $mobile = $patientDetail['contact_number'];
					 $tempId=1777178653348200397;
					 $sender = 'SPATHY';
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 //redirect to detail page
					 $this->session->set_flashdata('success', "Success! Payment link sent to $mobile successfully");
					 redirect('team/prebooking/active_detail/'.$patientDetail['id']);
					}else{
					  $this->session->set_flashdata('warning', "Warning! SMS is not Activate from Admin");	
			          redirect('team/prebooking/active_detail/'.$patientDetail['id']);
                    }    				 
			 }else{
			   $this->session->set_flashdata('error', 'Error! Please check Payment Expire Date');	 
			   redirect('team/prebooking/active_detail/'.$patientDetail['id']);	 
			 }
		}
		
	}

    /**
	 * IPD Active pre booking list to this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
	 function ipd_active(){  
	    $data['prebooking'] = $this->Prebooking_model->get_agent_ipd_active_prebooking();
	    $data['_view'] = 'team/prebooking/active_patient';
        $this->load->view('layouts/team/body',$data);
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
    		 redirect('team/prebooking/active_detail/'.$id);
    	    }else{
    	    $this->session->set_flashdata('error', "Shuddhi UUID not found! Please add"); 
	        redirect('team/prebooking/active_detail/'.$id);    
    	    }	
	    }else{
	     $this->session->set_flashdata('error', "Pre Booking Details not found");  
	     redirect('team/prebooking/active_detail/'.$id);
	    }
	}
    
	
}
//End of history controller