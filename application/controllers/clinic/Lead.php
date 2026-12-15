<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Lead extends CI_Controller{
    function __construct(){
        parent::__construct();
	    $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('user_agent');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
		$this->load->model('Logs_model');
		$this->load->model('Appointment_model');
		$this->load->model('Patient_model');
		$this->load->model('Branch_model');
		$this->load->model('Registration_model');
	    $this->load->model('Userlead_model');	
		$this->load->model('Configuration_model');
		$this->load->model('Patient_entry_model');
		$this->load->helper('opd');			
		if(!$this->session->userdata('validated')){
				redirect('admin/login/index');
		}  				
    } 
	
	 /**
	 * active leads Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
  function active(){ 
	     $branchID=$this->session->userdata('login_branch');
	     $data['leads'] = $this->Userlead_model->get_branch_active_leads($branchID); 
		 $data['_view'] = 'clinic/lead/active_leads';
		 $this->load->view('layouts/clinic/body',$data);
    }	
	 
 	 /**
	 * active leads Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
  function confirmed(){ 
	     $branchID=$this->session->userdata('login_branch');
	     $data['leads'] = $this->Userlead_model->get_branch_confirmed_leads($branchID); 
		 $data['_view'] = 'clinic/lead/confirmed_leads';
		 $this->load->view('layouts/clinic/body',$data);
    }

  function detail($leadID){
		$data['previous_url']=$this->agent->referrer();
		$data['leads'] = $this->Userlead_model->get_leads($leadID);
		$data['_view'] = 'clinic/lead/details';
		$this->load->view('layouts/clinic/body',$data); 
 }	
	
	/**
	* Index Page for this controller.
	*@param $start - Starting of appointment table's index to get query
	*
	*/
  function registration($leadID){ 
            $loginUserID=$this->session->userdata('id');
			$leadDetails = $this->Userlead_model->get_leads($leadID);
		    @$regType=$_POST['type']; 		   		
		     $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient' => html_escape($this->input->post('prefix')).' '.html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('patient_age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'whatsapp_no' => html_escape($this->input->post('whatsapp_no')),
			'email_address' => html_escape($this->input->post('email_address')),
			'pin_code' => html_escape($this->input->post('pin_code')),
			'address' => html_escape($this->input->post('address')),			
			'area_id' => html_escape($this->input->post('area')),
			'tehsil' => html_escape($this->input->post('tehsil')),
			'city' => html_escape($this->input->post('city')),			
			'state' => html_escape($this->input->post('state')),
			'country' => html_escape($this->input->post('country')),
			'marital_status' => html_escape($this->input->post('marital_status')),
			'aadhar_card_no' => html_escape($this->input->post('aadhar_card_no')),
			'occupation' => html_escape($this->input->post('occupation')),
			'height' => html_escape($this->input->post('height')),
			'weight' => html_escape($this->input->post('weight')),
			'blood_group' => html_escape($this->input->post('bloodgroup')),
			'allergies' => html_escape($this->input->post('allergies')),
			'surgeries' => html_escape($this->input->post('surgeries')),		
			'diet_type' => html_escape($this->input->post('diet_type')),
			'guardian_name' => html_escape($this->input->post('guardian_name')),
			'guardian_mobile' => html_escape($this->input->post('guardian_mobile')),
			'guardian_age' => html_escape($this->input->post('guardian_age')),
			'guardian_occupation' => html_escape($this->input->post('guardian_occupation')),
			'guardian_medical_history' => html_escape($this->input->post('guardian_medical_history')),			
			'guardian_name2' => html_escape($this->input->post('guardian_name2')),
			'guardian_mobile2' => html_escape($this->input->post('guardian_mobile2')),
			'guardian_age2' => html_escape($this->input->post('guardian_age2')),
			'guardian_occupation2' => html_escape($this->input->post('guardian_occupation2')),
			'guardian_medical_history2' => html_escape($this->input->post('guardian_medical_history2')),			
			'spouse_name' => html_escape($this->input->post('spouse_name')),
			'spouse_mobile' => html_escape($this->input->post('spouse_mobile')),
			'spouse_age' => html_escape($this->input->post('spouse_age')),
			'spouse_occupation' => html_escape($this->input->post('spouse_occupation')),
			'spouse_medical_history' => html_escape($this->input->post('spouse_medical_history')),			
			'family_address' => html_escape($this->input->post('family_address')),
			'family_city' => html_escape($this->input->post('family_city')),
			'family_state' => html_escape($this->input->post('family_state')),
			'addiction' => serialize($this->input->post('addiction')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			'benificiary_id' => html_escape($this->input->post('benificiary_id')),
			'scheme_type' => html_escape($this->input->post('scheme_type')),
			'insurance_company' => html_escape($this->input->post('insurance_company')),
			'ayush_covered' => html_escape($this->input->post('ayush_covered')),
			'created_at' => html_escape($this->input->post('registration_date')).' '.html_escape($this->input->post('registration_time')),
            'added_by'	=>$loginUserID,		
		    ); 
		    //upload patient document start 				 
          if(isset($_POST) && count($_POST) > 0){ 
		        $patientExistData = $this->Userlead_model->get_exist_lead_patient_registration($params['contact_number']);
				if(!empty($patientExistData)){
				  $this->session->set_flashdata('error', 'Patient! Already Exist');
				  redirect('clinic/lead/registration/'.$leadID);	
				 }
		        if(!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0)
				{
				$attachment=array();
		       
			    $fileCount = count($_FILES['attachment']['name']);
				for ($i = 0; $i < $fileCount; $i++) {
				  $_FILES['file']['name']     = time().'-doc'.$i.'-'.$_FILES['attachment']['name'][$i]; 	
				  $_FILES['file']['type']     = $_FILES['attachment']['type'][$i]; 
                  $_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i]; 
                  $_FILES['file']['error']     = $_FILES['attachment']['error'][$i]; 
                  $_FILES['file']['size']     = $_FILES['attachment']['size'][$i]; 
			
			      $config['upload_path']          = "./public/uploads/images/patient";
				  $config['allowed_types']        = "jpg|jpeg|png|pdf";
				  $config['max_size']             = 2048;
				 
				  $this->load->library('upload', $config);				 
					if (!$this->upload->do_upload('file'))
					 {  
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						//redirect('clinic/registration/index/');
					 }
					else
					 {   
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/patient/".$upload_data['file_name'];
						$attachment[] = $report_image;
					 }
				  }
				}
				
				if(!empty($attachment)){
			     $params['attachment']=serialize($attachment); 
				}
				//upload patient document end
		        $lastUhid=$this->Registration_model->get_branch_last_uhid($params['branch_id']);
			    $uhidYear=substr($lastUhid, -4);
				 if($uhidYear==date('Y')){
				  $branchCode=substr($lastUhid,0,4);	 
				  $uhidNo=substr($lastUhid,4, -4)+1;
                  $UHIDNo = sprintf("%02d", $uhidNo);				  
				  $udih=$branchCode.$UHIDNo.date('Y');
				 }else{
				  $branchCode=$this->Branch_model->get_branch_code($params['branch_id']); 
				  $udih=$branchCode."01".date('Y');
			     }
				 $areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
				 if($areaName){
				  $params['area']=$areaName;
				 }
				 if($params['patient_type']=='TPA'){
				  $params['scheme_type'] = html_escape($this->input->post('scheme_type2'));	 
				 }
			     $params['uhid']=$udih;				
									
		        $appointment_id=0;   
                $registration_id = $this->Registration_model->add_registration($params);
				if($this->input->post('referral')=='yes'){
				$referralParams=array('uhid'=>$udih,
				'doctor_id'=>html_escape($this->input->post('referral_doctor_id')),
				'referral_name'=>html_escape($this->input->post('referral_name')),
				'referral_mobile'=>html_escape($this->input->post('referral_mobile'))
				);
				$referral_id = $this->Registration_model->add_patient_referral($referralParams);
				}
				if($registration_id){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$udih;
				 $patientName=$params['patient'];
				 $branchId=$params['branch_id'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been registred the patient with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$udih,'log_title'=>'Patient Registration','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}				 
		     if($regType=='opd'){
			     $appointment = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => $registration_id,
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'doctor_fee' => html_escape($this->input->post('doctor_fee')),
					'date_app' => html_escape($this->input->post('date_app')),
					'time_slot' => html_escape($this->input->post('time_slot')),
					'blood_pressure' => html_escape($this->input->post('blood_pressure')),
					'sugar_level' => html_escape($this->input->post('sugar_level')),
					'temperature' => html_escape($this->input->post('temperature')),
					'remark' => html_escape($this->input->post('remarks')),
					'patient_panel' => html_escape($this->input->post('patient_type')),
					'added_by'	=>$loginUserID,
                    'uhid' => $udih,
                    'created_at' => html_escape($this->input->post('registration_date')).' '.html_escape($this->input->post('registration_time')),					
					); 
					$contactNo = $params['contact_number'];
					$name = $params['patient'];
					$gender = $params['gender'];
					//$appDateOpd=$this->Patient_entry_model->get_pat_entry_opd_contact_exist($branchId, $contactNo);
					$appDateOpd=$this->Patient_entry_model->get_pat_entry_opd_contact_exist_with_name_gender($branchId, $contactNo, $name, $gender);			
                 $appData=$this->Appointment_model->get_branch_last_appoinment($branchId);
				 $appDate=$appData['date_app'];
				 $expAppDate=explode('-',$appDate);
				 $opdToken = (int) ($appDateOpd['opd_token'] ?? 0);	
				 if($opdToken > 0){
					$appointment['token']= $opdToken;	
					
				 }elseif($expAppDate['2'] == date('d')){
					//$newToken=$appData['token']+1;
					$params_opd['branch_id'] = $branchId;
					$params_opd['type'] = 'opd_patient';
					$paramsNewToken = generate_opd_token($params_opd);
					$newToken=$paramsNewToken;
					$appointment['token']=$newToken;
				 }else{
			  	    $appointment['token']=1;
				 }	
				 $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
                 if($patientDiagnosis=='OTHERS'){
                  $appointment['diagnosis']=html_escape($this->input->post('diagnosis_other')); 
				 }else{
                 $appointment['diagnosis']=$patientDiagnosis; 
				 }					 
			    $appointment_id = $this->Appointment_model->add_appointment($appointment);
				if($appointment_id){
				  $configArr = $this->Configuration_model->get_configuration();
                  if($configArr['sms']=='on'){	
				    //SMS for registration of patient 
					 $tokenNumber=$appointment['token'];
					 $patientName=$params['patient'];
					 $message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					 $mobile = $params['contact_number'];
					 $tempId=1007724471848437973;
					 $sender = 'HIIMSH';
					  $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 
					 if(!empty($params['whatsapp_no'])){
					 //Whatsapp for registration of patient 
					 $whatsapp_no = "91".$params['whatsapp_no'];
					 $whtParams=array("type" => "template","to" => array($whatsapp_no),"content" => array("template_name" => "patient_register", "language" => "en", "params" => array($patientName, $udih, $tokenNumber), "tt1" => "PID"));	 
				    //$this->whatsappmessages->SendWhatsAppMessage($whtParams);
				    }
				  }
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$udih;
				 $patientName=$params['patient'];
				 $branchId=$params['branch_id'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been created the pateint appointment with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$udih,'log_title'=>'Patient Appointment','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				 
				}	
				 
              }else{
				$UserGroupID=$this->session->userdata('group_id');	  
			    $patient = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => $registration_id,
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'entry_fee' => html_escape($this->input->post('intry_fee')),
					'remark' => html_escape($this->input->post('remarks')),
					'type' => html_escape($this->input->post('type')),
					'patient_panel' => html_escape($this->input->post('patient_type')),
					'added_by'	=> $loginUserID,
                    'group_id' => $UserGroupID,
                    'uhid' => $udih,	
                    'created_at' => html_escape($this->input->post('registration_date')).' '.html_escape($this->input->post('registration_time')),					
					);
                $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
                 if($patientDiagnosis=='OTHERS'){
                  $patient['diagnosis']=html_escape($this->input->post('diagnosis_other')); 
				 }else{
                 $patient['diagnosis']=$patientDiagnosis; 
				 }						
               $patient_id = $this->Patient_model->add_patient($patient);
			   if($patient_id){
				  $configArr = $this->Configuration_model->get_configuration();
                   if($configArr['sms']=='on'){	
				     //Start SMS for Consent Confirmation of patient 
					 $patientID=base64_encode($patient_id); 	
					 $consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patientID;
					 $shortLink=$this->shorturl->generateShortUrl($consentLink);	
					 $patientName=$params['patient'];
					 $patientId=$udih;
					 //$message="Dear $patientName your registration has been done, unique UHID number is $patientId. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
					 $message="Welcome! Your registration completed and patient UHID is $patientId Confirm your consent: $shortLink Jeena Sikho HiiMS";
					 $mobile = $params['contact_number'];
					 $tempId=1777178652355315190;
					 $sender = 'HIIMSH';
					 //$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender); 
					  //End SMS for Consent Confirmation of patient 
                   }				  
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$udih;
				 $patientName=$params['patient'];
				 $patientType=$patient['type'];
				 $branchId=$params['branch_id'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been confirmed User request pateint to {$patientType} with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$udih,'log_title'=>'Patient Added to IPD/Day Care','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
              }
			 if($registration_id){
				$confirmArray=array('status'=>'confirmed','confirm_branch_id'=>$params['branch_id'],'uhid'=>$udih,'confirm_date'=>date('Y-m-d'));
				$this->Userlead_model->update_user_leads($leadID,$confirmArray); 
			    $this->session->set_flashdata('success', 'Your registration has been successfully created.');
			  if($appointment_id>0){
				 redirect('clinic/registration/appointment/'.$appointment_id); 
			   }else{  
			     if($patient['type']=='ipd'){				
				 $this->session->set_flashdata('success', 'OPD Patient shifted! please fill IPD Details');
				 redirect('clinic/patient/ipd_shift_process/'.$patient_id);
				}else{
				 $this->session->set_flashdata('success', 'OPD Patient shifted! please fill Package Details');
                 redirect('clinic/patient/daycare_shift_process/'.$patient_id);	
				}
			   }
			 }else{
			  $this->session->set_flashdata('error', 'Error! Please try again');
			  redirect('clinic/lead/registration');
			 }
		}else{ 
		    $data['lead']=$leadDetails; 
		    $data['_view'] = 'clinic/lead/registration';
			$this->load->view('layouts/clinic/body',$data);
		}
	    
    }
	
	 	 /**
	 * active leads Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
  function user_list(){ 
	     $branchID=$this->session->userdata('login_branch');
	     $data['leads'] = $this->Userlead_model->get_branch_confirmed_leads($branchID); 
		 $data['_view'] = 'clinic/lead/confirmed_leads';
		 $this->load->view('layouts/clinic/body',$data);
    }
}

//End of history controller