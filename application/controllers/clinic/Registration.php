<?php

 /**
 * Developer: Sandeep Kumar
 * Desc:Registration Controller
 *
 */
require_once APPPATH . 'traits/ClinicRegistrationTrait.php';

class Registration extends CI_Controller{
	use ClinicRegistrationTrait;

    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Whatsappmessages');
		$this->load->library('Shorturl');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
        $this->load->model(['Branch_model', 'Razarpay_pos_machine_model']);
		$this->load->model('Appointment_model');
		$this->load->model('Patient_model');
		$this->load->model('Registration_model');
		$this->load->model('Payment_model');
		$this->load->model('Package_model');
		$this->load->model('Logs_model');
        $this->load->model('Patient_invoices_model');
        $this->load->model('Therapy_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Order_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('Warehouse_api_model');

		$this->load->model('Configuration_model');
		 $this->load->model('Salesforce_to_hiims');
        $this->load->model('Diagnosis_model');
		$this->load->model('Arogya_model');
		 
		$this->load->model('Patient_entry_model');
		$this->load->helper('opd');
		if(!$this->session->userdata('validated')){
				redirect('admin/login/index');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function index(){
		$loginUserID=$this->session->userdata('id');
		$UserGroupID=$this->session->userdata('group_id');
		@$regType=$_POST['type'];
		$addiction = $this->input->post('addiction');
		$addiction_other = $this->input->post('addiction_other');
		if (is_array($addiction) && in_array('Other', $addiction) && !empty($addiction_other)) {
			// Replace 'Other' with the actual input value
			$key = array_search('Other', $addiction);
			if ($key !== false) {
				$addiction[$key] = $addiction_other;
			}
		}
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient' => html_escape($this->input->post('patient')),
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
			'last_day_full_diet' => html_escape($this->input->post('day_diet')),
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
			//'addiction' => serialize($this->input->post('addiction')),
			'addiction' => serialize($addiction),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'scheme_type' => html_escape($this->input->post('scheme_type')),
			'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			'benificiary_id' => html_escape($this->input->post('benificiary_id')),
			'insurance_company' => html_escape($this->input->post('insurance_company')),
			'ayush_covered' => html_escape($this->input->post('ayush_covered')),
			'pulse' => html_escape($this->input->post('pulse')),
			'spo2' => html_escape($this->input->post('spo2')),
			'referral_clinic' => html_escape($this->input->post('referral_clinic')),
			'diagnosis' => html_escape($this->input->post('diagnosis')),
			'sub_diagnosis' => html_escape($this->input->post('sub_diagnosis')),
			'created_at' => date("Y-m-d H:i:s"),
			'added_by'	=>$loginUserID,
			'gst_number' => html_escape($this->input->post('gst_number')),
			'fileCharges' => $_POST['fileCharges']??'no'
		);

        if(isset($_POST) && count($_POST) > 0){


			healthCardRequired($_POST);
			$patientUhid = $this->Registration_model->check_patient_exist_by_contact_api($params['contact_number']);
               if(!empty($patientUhid)){
				   $this->session->set_flashdata('error', 'Patient! Already Exist with this mobile number');
				   redirect('clinic/registration/index');
				}

			$patientExistCount = $this->Registration_model->check_patient_by_nameAndContact($params['contact_number'],$params['patient']);
				 if($patientExistCount>0){
				   $this->session->set_flashdata('error', 'Patient! Already Exist, Kindly check in Appointment');
				   redirect('clinic/registration/index');
				  }

		    if(!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0){
				$attachment=array();
			    $fileCount = count($_FILES['attachment']['name']);
				for($i = 0; $i < $fileCount; $i++) {
					$_FILES['file']['name']     = time().'-doc'.$i.'-'.$_FILES['attachment']['name'][$i];
					$_FILES['file']['type']     = $_FILES['attachment']['type'][$i];
					$_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i];
					$_FILES['file']['error']     = $_FILES['attachment']['error'][$i];
					$_FILES['file']['size']     = $_FILES['attachment']['size'][$i];
					$config['upload_path']          = "./public/uploads/images/patient";
					$config['allowed_types']        = "jpg|jpeg|png|pdf";
					$config['max_size']             = 2048;
				  	$this->load->library('upload', $config);
					if (!$this->upload->do_upload('file')){
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
					}else{
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/patient/".$upload_data['file_name'];
						$attachment[] = $report_image;
					}
				}
			}

			if(!empty($attachment)){
			    $params['attachment']=serialize($attachment);
			}
			
			$lastUhid=$this->Registration_model->get_branch_last_uhid($params['branch_id']);
			$branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
			$uhidYear=substr($lastUhid, -4);
			if($uhidYear==date('Y')){
				$uhidNo=substr($lastUhid,4, -4)+1;
				$UHIDNo = sprintf("%02d", $uhidNo);
				$udih=$branchCode.$UHIDNo.date('Y');
			}else{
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
			// $dob = html_escape($this->input->post('patient_age'));
			// if($dob){
			// 	$diff = (date('Y') - date('Y',strtotime($dob)));
			// 	$params['age']=$diff;
			// }
		    $appointment_id=0;
			$params['created_at'] = date('Y-m-d H:i:s');
            $registration_id = $this->Registration_model->add_registration($params);

            
            /** Saleforce Send data */
				if($registration_id){
					if(!empty($_POST['jshealth_card_no']) && in_array($_POST['patient_type'],  assignByPanel()) ){
						addOrUpdate($this,  ['coins' => 0, 'patient' => ['uhid' => $udih, 'contact_number' => $params['contact_number']] ] );
						mapArogyCardWithPatient(['card_number' => $params['jshealth_card_no'] = $_POST['jshealth_card_no'], 'uhid' => $udih, 'phone' => $params['contact_number'], 'patient_id' => $registration_id  ]);
					}
					$this->SaleforcePushRegisterationData($params,$registration_id,$udih);
				}

				/** End  */
            
            
				if($this->input->post('source')){
					$referralParams = array('uhid'=>$udih,
						'doctor_id'=>html_escape($this->input->post('referral_doctor_id')),
						'referral_name'=>html_escape($this->input->post('referral_name')),
						'referral_mobile'=>html_escape($this->input->post('referral_mobile')),
						'source'=>html_escape($this->input->post('source')),
						'registration_id' => $registration_id,
						'referral_uhid'   => $_POST['referral_uhid']??''
					);
					$source_selected1=html_escape($this->input->post('source_selected1'));
					$source_selected2=html_escape($this->input->post('source_selected2'));
					$source_selected3=html_escape($this->input->post('source_selected3'));
					if(!empty($source_selected1)){
						$referralParams['source_selected']=$source_selected1;
					}elseif(!empty($source_selected2)){
						$referralParams['source_selected']=$source_selected2;
					}elseif(!empty($source_selected3)){
						$referralParams['source_selected']=$source_selected3;
					}
					$referral_id = $this->Registration_model->add_patient_referral($referralParams);

					if(isset($_POST['referral_uhid']) && $_POST['referral_uhid'] ){
						$TXN = [
							'order_id' => $registration_id,
							'slug_type' => 'consultant',
							'order_price' => 500,
							'sell_type'   => 'service',
							'registration_id' => $registration_id,
							'patient'     => [
								'uhid' => $udih,
								'contact_number' => $params['contact_number']
							]
						];
						arogyaPointTransaction($TXN);
					}

				}
				if($registration_id){
					$todayDate=date('Y-m-d h:i:s');
					$patientId=$udih;
					$patientName=$params['patient'];
					$branchId=$params['branch_id'];
					$notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been registered the patient with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
					$logData=array('branch_id'=>$branchId,'uhid'=>$patientId,'log_title'=>'Patient Registration','notes'=>$notes);
					$this->Logs_model->write_logs($logData);
		     		if($regType=='opd'){
			     		$appointment = array(
							'branch_id' => html_escape($this->input->post('branch_id')),
							'patient_id' => $registration_id,
							'doctor_id' => html_escape($this->input->post('doctor_id')),
							'date_app' => html_escape($this->input->post('date_app')),
							'time_slot' => html_escape($this->input->post('time_slot')),
							'blood_pressure' => html_escape($this->input->post('blood_pressure')),
							'sugar_level' => html_escape($this->input->post('sugar_level')),
							'temperature' => html_escape($this->input->post('temperature')),
							'remark' => html_escape($this->input->post('remarks')),
							'added_by'	=>$loginUserID,
							'uhid' => $udih,
							'patient_panel' => html_escape($this->input->post('patient_type')),
							'diagnosis' => html_escape($this->input->post('diagnosis')),
							'created_at' => date("Y-m-d H:i:s"),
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
							$appointment['token']=$paramsNewToken;
						}else{
							$appointment['token']=1;
						}
				 		// $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
						// if($patientDiagnosis=='OTHERS'){
						// 	$appointment['diagnosis']=html_escape($this->input->post('diagnosis_other'));
						// }else{
						// 	$appointment['diagnosis']=$patientDiagnosis;
						// }
                		$consultancy_id = html_escape($this->input->post('consultancy_id'));
               	 		if($consultancy_id>0){
							$loginUserID=$this->session->userdata('id');
							$UserGroupID=$this->session->userdata('group_id');
							$consultancy=$this->Therapy_model->get_service($consultancy_id);
				  			if($consultancy['price']>0){
								$appointment['doctor_fee']=$consultancy['price'];
								$consParams = array(
								'doctor_id' => $appointment['doctor_id'],
								'service_category' =>  $consultancy['category'],
								'service_subcategory' =>  $consultancy['sub_category'],
								'service_id' => $consultancy['id'],
								'uhid' => $udih,
								'branch_id' => $branchId,
								'product_id'=>$consultancy['product_id'],
								'service_name'=>$consultancy['name'],
								'service_price'=>$consultancy['price'],
								'prodcode'=>$consultancy['prodcode'],
								'hsn_code'=>$consultancy['hsn_code'],
								'status' =>'completed',
								'patient_type' => 'opd',
								'added_by' => $loginUserID,
								'group_id' => $UserGroupID
								);
				  			}else{
				  				$appointment['doctor_fee']=0;
							}
						}else{
							$appointment['doctor_fee']=html_escape($this->input->post('doctor_fee'));
						}
						$appointment['created_at'] = date('Y-m-d H:i:s');
						$appointment_id = $this->Appointment_model->add_appointment($appointment);
						if($appointment_id){

							$this->load->library('NetsuiteService');
							$this->netsuiteservice->customerCreation(array_merge($params, ['patient_id' => $appointment_id, 
													'consultancy_fee' => $consultancy['price']??0,
													'visit_date' =>  $appointment['date_app']?? date('Y-m-d', strtotime($params['created_at'])), 'slug' => 'registration', 'sync' => 1 ]));

							$payment_status_array = array(
								'uhid'=>$udih,
								'patient_id' => $appointment_id,
								'branch_id' => $params['branch_id'],
								'patient_type' => $regType,
								'added_by'	=> $loginUserID,
								'group_id'=>$UserGroupID
							);
				   			$this->Registration_model->add_registration_payment_status($payment_status_array);
				  			if($consultancy_id>0 && $appointment['doctor_fee']>0){
				   				$consParams['patient_id'] = $appointment_id;
				    			$serviceID=$this->Patient_model->add_patient_service($consParams);
				   			}
						    $configArr = $this->Configuration_model->get_configuration();
        		            if($configArr['sms']=='on'){
								$tokenNumber=$appointment['token'];
								$patientName=$params['patient'];
								//$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
								$message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					            $mobile = $params['contact_number'];
								$tempId=1777178713667400790;
								$sender = 'HIIMSH';
					 			@$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 			if(!empty($params['whatsapp_no'])){
									$whatsapp_no = "91".$params['whatsapp_no'];
									$whtParams=array("type" => "template","to" => array($whatsapp_no),"content" => array("template_name" => "patient_register", "language" => "en", "params" => array($patientName, $udih, $tokenNumber), "tt1" => "PID"));
									@$this->whatsappmessages->SendWhatsAppMessage($whtParams);
									$link='https://jsl1.in/yrgXn';
									$imgLink="https://admin.hiims.in/images/hiims.jpeg";
									$whtParamss=array("type" =>"template", "to"=>array($whatsapp_no), "content"=>array("template_name"=>"update_clinic_add_image", "language"=>"hi", "body_params" => array($link),"media"=>array("type"=>"image", "url"=>$imgLink), "tt1" =>"PID"));
			 	    			}
				  			}
							$todayDate=date('Y-m-d h:i:s');
							$patientId=$udih;
							$patientName=$params['patient'];
							$branchId=$params['branch_id'];
							$notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been created the pateint appointment with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
							$logData=array('branch_id'=>$branchId,'uhid'=>$patientId,'log_title'=>'Patient Appointment','notes'=>$notes);
							$this->Logs_model->write_logs($logData);
						}
              		}else{
						$UserGroupID=$this->session->userdata('group_id');
			    		$patient = array(
							'branch_id' => html_escape($this->input->post('branch_id')),
							'patient_id' => $registration_id,
							'doctor_id' => html_escape($this->input->post('doctor_id')),
							'remark' => html_escape($this->input->post('remarks')),
							'type' => html_escape($this->input->post('type')),
							'added_by'	=> $loginUserID,
							'group_id' => $UserGroupID,
							'uhid' => $udih,
							'diagnosis' => html_escape($this->input->post('diagnosis')),
							'patient_panel' => html_escape($this->input->post('patient_type')),
							'created_at' => html_escape($this->input->post('registration_date')).' '.html_escape($this->input->post('registration_time')),
						);
						// $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
					 	// if($patientDiagnosis=='OTHERS'){
					  	// 	$patient['diagnosis']=html_escape($this->input->post('diagnosis_other'));
						// }else{
						// 	$patient['diagnosis']=$patientDiagnosis;
						// }
					 	$consultancy_id = html_escape($this->input->post('consultancy_id'));
					  	if($consultancy_id>0){
							$loginUserID=$this->session->userdata('id');
							$UserGroupID=$this->session->userdata('group_id');
							$consultancy=$this->Therapy_model->get_service($consultancy_id);
					  		if($consultancy['price']>0){
					  			$patient['entry_fee']=$consultancy['price'];
								$consParams = array(
									'doctor_id' => $patient['doctor_id'],
									'service_category' => $consultancy['category'],
									'service_subcategory' => $consultancy['sub_category'],
									'service_id' => $consultancy['id'],
									'uhid' => $udih,
									'branch_id' => $branchId,
									'product_id'=>$consultancy['product_id'],
									'service_name'=>$consultancy['name'],
									'service_price'=>$consultancy['price'],
									'prodcode'=>$consultancy['prodcode'],
									'hsn_code'=>$consultancy['hsn_code'],
									'status' =>'completed',
									'patient_type' => $regType,
									'added_by' => $loginUserID,
									'group_id' => $UserGroupID
								);
					  		}else{
					  			$patient['entry_fee']=0;
					  		}
					 	}else{
					 		$patient['entry_fee']=html_escape($this->input->post('intry_fee'));
					 	}
                 		$patient_id = $this->Patient_model->add_patient($patient);
			     		if($patient_id){
							$payment_array = array(
								'uhid'=>$udih,
								'patient_id' => $patient_id,
								'branch_id' => $params['branch_id'],
								'patient_type' => $regType,
								'added_by'	=> $loginUserID,
								'group_id'=>$UserGroupID
							);
							$this->Registration_model->add_registration_payment_status($payment_array);
							if($consultancy_id>0 && $patient['entry_fee']>0){
								$consParams['patient_id'] = $patient_id;
								$serviceID=$this->Patient_model->add_patient_service($consParams);
							}
				  			$configArr = $this->Configuration_model->get_configuration();
                   			if($configArr['sms']=='on'){
								$patientID=base64_encode($patient_id);
								$consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patientID;
								$sender = 'HIIMSH';
								$shortLink=$this->shorturl->generateShortUrl($consentLink,$sender);
								$patientName=$params['patient'];
								$patientId=$udih;
								//$message="Dear $patientName your registration has been done, unique UHID number is $patientId. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
								$message="Welcome! Your registration completed and patient UHID is $patientId Confirm your consent: $shortLink Jeena Sikho HiiMS";
								$mobile = $params['contact_number'];
								$tempId=1777178652355315190;
								@$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					  			//End SMS for Consent Confirmation of patient
								if(!empty($params['whatsapp_no'])){
									$whatsapp_no = "91".$params['whatsapp_no'];
									$link='https://jsl1.in/yrgXn';
									$imgLink="https://admin.hiims.in/images/hiims.jpeg";
									$whtParamss=array("type" =>"template", "to"=>array($whatsapp_no), "content"=>array("template_name"=>"update_clinic_add_image", "language"=>"hi", "body_params" => array($link),"media"=>array("type"=>"image", "url"=>$imgLink), "tt1" =>"PID"));
									@$this->whatsappmessages->SendWhatsAppMessageWithImage($whtParamss);

								}
                   			}
							//Admin logs start
							$todayDate=date('Y-m-d h:i:s');
							$patientId=$udih;
							$patientName=$params['patient'];
							$patientType=$patient['type'];
							$branchId=$params['branch_id'];
							$notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been admit the pateint to {$patientType} with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
							$logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Added to IPD/Day Care','notes'=>$notes);
							$this->Logs_model->write_logs($logData);
				 			//admin logs end
						}
              		}
					$this->session->set_flashdata('success', 'Your registration has been successfully created.');
			  		if($appointment_id>0){
						$redirect = "clinic/registration/appointment/{$appointment_id}";
						if( $_POST['patient_type'] !== 'NORMAL' && $_POST['fileCharges'] == 'yes' ){
							$redirect = "$redirect?fileCharges={$_POST['patient_type']}";
						}
						redirect($redirect);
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
					redirect('clinic/registration/index');
				}
			}else{
				$data['_view'] = 'clinic/registration/index2';
				$this->load->view('layouts/clinic/body',$data);
			}
    }


function prebooking(){
          $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
 	     if(isset($_POST) && count($_POST) > 0){
		     $regType=$_POST['type'];
			 $addiction = $this->input->post('addiction');
			 $addiction_other = $this->input->post('addiction_other');
			 if (is_array($addiction) && in_array('Other', $addiction) && !empty($addiction_other)) {
					// Replace 'Other' with the actual input value
					$key = array_search('Other', $addiction);
					if ($key !== false) {
						$addiction[$key] = $addiction_other;
					}
			 }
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
			//'addiction' => serialize($this->input->post('addiction')),
			'addiction' => serialize($addiction),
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
			//   $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
            //   if($patientDiagnosis=='OTHERS'){
            //     $params['diagnosis']=html_escape($this->input->post('diagnosis_other'));
			//   }else{
            //     $params['diagnosis']=$patientDiagnosis;
			//   }
			  //echo "<pre>";
			  //print_r($params); die;
			 $registration_id = $this->Prebooking_model->add_prebooking($params);
		     if($registration_id){
				$amtParams = array(
				 'uhid' => 'PRE',
				 'pre_booking_id' => $registration_id,
				 'title' => "Pre Booking",
				 'price' => html_escape($this->input->post('price')),
				 'mode' => html_escape($this->input->post('payment_mode')),
				 'payment_method' => html_escape($this->input->post('payment_method')),
				 'transaction_id' => html_escape($this->input->post('transaction_id')),
				 'transaction_date' => date('Y-m-d'),
				 'status'	=> 'paid',
				 'remark' => 'Pre Booking Amount',
				 'patient_type' => $regType,
				 'pre_booking' => 'yes',
				 'added_by'	=> $loginUserID,
				 'group_id' => $UserGroupID,
			     );
				 $payment=$this->Payment_model->add_patient_payment($amtParams);

			 //Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$udih;
			 $patientName=$params['patient'];
			 $Pre_booking=$registration_id;
			 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the patient with Patient Pre Booking ID:-{$Pre_booking} and patient name:- {$patientName} on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Pre Booking','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			 //admin logs end

			  $this->session->set_flashdata('success', 'Patient Pre Booking Added Successfully');
              redirect('clinic/registration/prebooking');
			}

	 	 }else{
		   $data['_view'] = 'clinic/registration/prebooking';
		   $this->load->view('layouts/clinic/body',$data);
         }
	 }

	function appointment($id=-1){
		$data['appointment'] = $this->Appointment_model->get_appointment($id);
		
		$UserGroupID	=	$this->session->userdata('group_id');
		$branch_id		=	$this->session->userdata('login_branch');
		$user_id        =   $this->session->userdata('id');
		$payment_type   =   'consultancy_fee';
			$data['appointment'] 			= $this->Appointment_model->get_appointment($id);
			$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
			$data['machine_history'] 		= $this->Razarpay_pos_machine_model->getpayment_logs($id, $branch_id, $payment_type);
		if( $data['machine_history'] ){
			$p2pRequestId    				= $data['machine_history']->p2pRequestId;
			$data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);

		}

		//print_r($data['appointment']);
		$data['_view'] = 'clinic/registration/appointment_process';
		$this->load->view('layouts/clinic/body',$data);
	}

	function add_reciept_detail($id=-1) {

		try {

			$loginUserID=$this->session->userdata('id');
			$UserGroupID = $this->session->userdata('group_id');
			$appointment = $this->Appointment_model->get_appointment($id);
			$params = array(
				'uhid' => $appointment['uhid'],
				'patient_id' => $id,
				'title' => 'OPD Fee',
				'price' => $appointment['doctor_fee'],
				'mode' => html_escape($this->input->post('payment_mode')),
				'transaction_id' => html_escape($this->input->post('transaction_id')),
				'payment_method' => html_escape($this->input->post('payment_method')),
				'transaction_date' => date('Y-m-d'),
				'status' => 'paid',
				'remark' => html_escape($this->input->post('remark')),
				'patient_type' => 'opd',
				'added_by' =>  $loginUserID,
			);

			// print_r($params); die;
			$data['id'] = $id;
			if(isset($id) && $id > 0) {
				if(isset($_POST) && count($_POST) > 0) {

					unsetCustomCsrf($_POST);
					
					if(isset($_POST['voucherDetails']) && _allSession('voucherDetails') && _allSession('voucherDetails')['type'] == 'opd_consultation' ){
						__voucherUsage(array_merge($_POST, ['patient_uhid' => $appointment['uhid'], 'patient_id' => $id ]) );
						_setAlert('success_flash', 'Registration completed successfully.');
						redirect('clinic/registration/index');
					}

					$therapy = $this->db->get_where('therapy', ['branch_id' => getBranch(), 'product_code' => 'PPFC-001-00'])->row();
					if(isset($_POST['fileCharge']) && $_POST['fileCharge'] !== 'NORMAL' ){
						$patientDetails = $this->Registration_model->get_patient_registration($appointment['patient_id']);
						$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
						$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
						$invoice['patient_id']=$id;
						$invoice['branch_id']=$patientDetails['branch_id'];
						$invoice['uhid']=$patientDetails['uhid'];
						$invoice['patient_name']=$patientDetails['patient'];
						$invoice['patient_location']=$patientDetails['state'];
						$invoice['patient_address']=$patientDetails['address'];
						$invoice['billing_location']=$patientDetails['address'];
						$invoice['company_initials']='JS';
						$invoice['year']=date('Y');
						$invoice['month']=date('m');
						$invoice['serial_no']=$newSerialNo;
						$invoice['payment_type']='service';
						$invoice['payment_status']='paid';
						$invoice['added_by']=$this->session->userdata('id');
						$invoice['amount_with_tax'] = $therapy->price;
						$invoice['amount_without_tax'] = $therapy->price;
						$invoice['gst_amount']=0;
						$invoice['patient_type']='opd';
						$invoice['created']=$appointment['created_at'];
						$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
						if($invoiceID){
							$filePayment = $params + ['invoice_id' => $invoiceID ];
							$filePayment['title'] = $therapy->medicine_name;
							$filePayment['price'] = $therapy->price;
							$this->Payment_model->add_patient_payment($filePayment);
							$this->db->insert('patient_services', [
								'patient_id' => $id, 'uhid' => $patientDetails['uhid'],
								'branch_id' => getBranch(), 'doctor_id' => $appointment['doctor_id'],
								"therapist_id" => 0 , "service_id" => $therapy->id,
								"product_id" => $therapy->id, "service_name" => $therapy->medicine_name,
								"service_price" => $therapy->price, "time_slot" => date('h:i'),
								"prodcode" => $therapy->product_code, "hsn_code" => $therapy->hsn_code,
								"service_category" => 'SERVICE', "service_subcategory" => $therapy->category,
								"doctor_remark" => '', "therapist_remark" => '',
								"invoice_id" => $invoiceID, "order_id" => null,
								"patient_type" => 'opd', "status" => 'complete',
								"added_by" => _allSession('id'), "group_id" => _allSession('group_id'),
								"service_date" => date('Y-m-d'), "completed_by" => _allSession('id')
							]);
							$this->db->insert('patient_therapy', [
								'patient_id' => $id, 'uhid' => $patientDetails['uhid'],
								'branch_id' => getBranch(), 'doctor_id' => $appointment['doctor_id'],
								"therapist_id" => 0 , "therapy_id" => $therapy->id, 
								"therapy_name" => $therapy->medicine_name,
								"therapy_price" => $therapy->price,
								"prodcode" => $therapy->product_code, "hsn_code" => $therapy->hsn_code,
								"therapy_category" => 'panchkarma',
								"doctor_remark" => '', "therapist_remark" => '',
								'therapy_type' => 'paid',
								"invoice_id" => $invoiceID,
								"patient_type" => 'opd', "status" => 'completed',
								"added_by" => _allSession('id'), "group_id" => _allSession('group_id'),
								"therapy_date" => date('Y-m-d')
							]);
						}	
					}

					if($appointment['doctor_fee'] > 0) {
						if($appointment['patient_panel'] == 'NORMAL') {
							$orderArr1 = array();
							$patientDetails = $this->Registration_model->get_patient_registration($appointment['patient_id']);
							$getBranchData = $this->Branch_model->get_branch($appointment['branch_id']);
							$franchiseID = 0;
							if($getBranchData['is_franchise'] == 'yes') {
								$franchiseID = $getBranchData['id'];
								$branchData = $this->Branch_model->get_branch(FRANCHISE_CONSULTATION_BRANCH);
							} else {
								$branchData = $getBranchData;
							}

							$kansoftBranchId = $branchData['branch_id'];
							$PatientService = $this->Registration_model->get_opd_patient_service($id);
							if($PatientService) {
								$totalServicesPrice = $PatientService['service_price'];
								$payAmount = applyAndDiscountOnConsultant(['appointment' => $appointment, 'calculation' => true ]);
								if($payAmount > 0 ){
									$discount = $totalServicesPrice - $payAmount;
								}
								$orderArr2=array('producT_ID'=>$PatientService['product_id'],'quantity'=>1,'barcode'=>'');
								$orderArray[]=array_merge($orderArr1, $orderArr2);
								$order=array();
								$order['branch_id']=$branchData['id'];
								$order['patient_uhid']=$patientDetails['uhid'];
								$order['contact_no']=$patientDetails['contact_number'];
								$order['customer_name']=$patientDetails['patient'];
								$order['email_address']=$patientDetails['email_address'];
								$order['address']=$patientDetails['address'];
								$order['dob'] = $patientDetails['dob'];
								$order['state']=$patientDetails['state'];
								$order['district']=$patientDetails['city'];
								$order['tehsil']=$patientDetails['tehsil'];
								$order['area']=$patientDetails['area'];
								$order['pin_code']=$patientDetails['pin_code'];
								$order['area_id']=$patientDetails['area_id'];
								$order['gender']=$patientDetails['gender'];
								$order['age']=$patientDetails['age'];
								$order['discount'] = $discount??0;
								$order['quantity']=1;
								$order['delivery_charges']=0.0;
								$order['order_price']= (isset($discount))? $payAmount: $totalServicesPrice;
								$order['recieved_amount']=(isset($discount))? $payAmount: $totalServicesPrice;
								if($params['mode']){
									$order['payment_mode']=$params['mode'];
								}
								if($this->input->post('payment_payload')) {
									$order['razarpay_payment_payload'] = $this->input->post('payment_payload');
								}
								$icici_payment_payload = $this->input->post('icici_payment_payload');
								if(!empty($icici_payment_payload)) {
									$order['icici_payment_payload'] = $icici_payment_payload;
								}
								$order['payment'] = json_encode($this->input->post('payment'));
								if($params['transaction_id']){
									$order['transactionid']=$params['transaction_id'];
								}
								if($params['payment_method']){
									$order['payment_method']=$params['payment_method'];
								}
								if($params['transaction_date']){
									$order['payment_date']=$params['transaction_date'];
								}
								$order['warehouse_id']=$kansoftBranchId;
								$order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" =>1, "price" => $totalServicesPrice)));
								$order['order_detail']=serialize($orderArray);
								$order['order_type']='retail';
								$order['patient_type']='opd';
								$order['added_by'] = $loginUserID;
								$order['group_id'] = $UserGroupID;
								$order['franchise_id']=$franchiseID;
								$order['created_at']=$appointment['created_at'];
								$order['patient_admit_type']='opd';
								$order['doctor_id']=$patientDetails['doctor_id'];
								$order['sell_type']='service';

								$orderId = $this->Order_model->add_retail_order($order);

								if($orderId > 0){

									if (in_array('PayU', $_POST['payment']['payment_method'])) { // split
										$this->load->model('Invoice_payu_payment_logs_model');
										$this->Invoice_payu_payment_logs_model->attach_order_id(
											$patientDetails['uhid'],
											$_POST['reference_id'],
											$_POST['reference_type'],
											$orderId
										);
									}

									/**multiple */
									$payment_payload = $this->input->post('payment_payload');

									if(!empty($payment_payload)){

										$payloads = json_decode(
											$payment_payload,
											true
										);

										$this->Razarpay_pos_machine_model
											->updatemultiplepaymentorder(
												$payloads,
												$orderId
											);
									}
									/**multiple */
									if(!empty($icici_payment_payload)) {
						
										$payloads = json_decode(
											$icici_payment_payload,
											true
										);
										$this->load->model('ICICI_pos_model');
										$this->ICICI_pos_model
											->updatemultiplepaymentorder(
												$payloads,
												$orderId
											);
									}
									/** Normalize payment methods */
									$this->Razarpay_pos_machine_model->split_payment_methods($_POST['payment'], $orderId, 'order');

									$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
									$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
									$invoice['patient_id']=$id;
									$invoice['branch_id']=$branchData['id'];
									$invoice['uhid']=$patientDetails['uhid'];
									$invoice['patient_name']=$patientDetails['patient'];
									$invoice['patient_location']=$patientDetails['state'];
									$invoice['patient_address']=$patientDetails['address'];
									$invoice['billing_location']=$patientDetails['address'];
									$invoice['company_initials']='JS';
									$invoice['year']=date('Y');
									$invoice['month']=date('m');
									$invoice['serial_no']=$newSerialNo;
									$invoice['payment_type']='service';
									$invoice['payment_status']='paid';
									$invoice['added_by']=$this->session->userdata('id');
									$invoice['amount_with_tax']=(isset($discount))? $payAmount: $totalServicesPrice;
									$invoice['amount_without_tax']=(isset($discount))? $payAmount: $totalServicesPrice;
									$invoice['gst_amount']=0;
									$invoice['patient_type']='opd';
									$invoice['order_id']=$orderId;
									$invoice['franchise_id']=$franchiseID;
									$invoice['created']=$appointment['created_at'];
									$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
									if($invoiceID){
										$params['invoice_id']=$invoiceID;
										$params['order_id']=$orderId;
										$paymentID=$this->Payment_model->add_patient_payment($params);
										$ordParam=array('patient_id'=>$id,'product_id'=>$PatientService['product_id'],'invoice_id'=>$invoiceID,'order_id'=>$orderId);
										$this->Therapy_model->update_patietn_service_order($ordParam);

										$productArray=array('order_id'=>$orderId,'product_id'=>$PatientService['product_id'],'medicine_id'=>$PatientService['service_id'],'medicine_name'=>$PatientService['service_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$PatientService['service_price'],'price'=>$PatientService['service_price'],'discount'=>0,'final_price'=>$PatientService['service_price'],'prodcode'=>$PatientService['prodcode'],'hsn_code'=>$PatientService['hsn_code'],'gst_rate'=>$PatientService['gst_rate'],'s_tax'=>$PatientService['s_tax'],'c_tax'=>$PatientService['c_tax'],'gst_price'=>0);
										if(!empty($productArray)){
											$this->Registration_model->add_opd_order_product($productArray);
											$pushOrder = array(
												"SALE_ID" => $orderId,
												"H_AGENT_ID" => "0",
												"Contact_No" => $patientDetails['contact_number'],
												"PatientId" => $patientDetails['uhid'],
												"Customer_FName" => $patientDetails['patient'],
												"Address" => $patientDetails['address'],
												"AREA_ID" => $patientDetails['area_id'],
												"Gender" => $patientDetails['gender']=="Male" ? 'M' : 'F',
												"DISCOUNT" => 0,
												"DELIVERY_CHARGES" => 0.0,
												"ORDER_PRICE" => $totalServicesPrice,
												"ORDER_DATE" => date("Y-m-d", strtotime($patientDetails['created_at'])),
												"Warehouse_id" => $kansoftBranchId,
												"patientType"=>'O',
												"orderScheme" => array(array("schemE_ID" => 598, "quantity" =>1, "price" => $totalServicesPrice)),
												"orderProducts" => $orderArray,
											);
											//$getRetail = $this->Kansoft_api_model->pushfranchiseconsultationorder($pushOrder,$branchData['id']);
											$pushOrderData=json_encode($pushOrder);
											//if($getRetail->status==1){
												$retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>'Successfully saved','response_id'=>0,'status'=>1,'delivery_status'=>'delivered');
												$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
												
												$this->load->library('NetsuiteService');
												$this->netsuiteservice->invoiceCreation(['order' => array_merge($order, ['order_id' => $orderId ]), 'PatientService' => $productArray, 'invoice' => array_merge($invoice, ['invoice_id' => $invoiceID ]), 'slug' => 'services', 'sync' => 1 ]);
											//}else{
											//	$retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
											//	$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
											//}
											$this->session->set_flashdata('success', 'Payment detail updated successfully');
											redirect('clinic/registration/appointment/'.$id);
										}
									}
								}
							}else{
								$this->session->set_flashdata('error', 'No Pyament details fount');
								redirect('clinic/registration/appointment/'.$id);
							}

						}else{
							$paymentID=$this->Payment_model->add_patient_payment($params);
							if($paymentID){
								$patientDetails = $this->Registration_model->get_patient_registration($appointment['patient_id']);
								$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
								$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
								$invoice['patient_id']=$id;
								$invoice['branch_id']=$patientDetails['branch_id'];
								$invoice['uhid']=$patientDetails['uhid'];
								$invoice['patient_name']=$patientDetails['patient'];
								$invoice['patient_location']=$patientDetails['state'];
								$invoice['patient_address']=$patientDetails['address'];
								$invoice['billing_location']=$patientDetails['address'];
								$invoice['company_initials']='JS';
								$invoice['year']=date('Y');
								$invoice['month']=date('m');
								$invoice['serial_no']=$newSerialNo;
								$invoice['payment_type']='consultation';
								$invoice['payment_status']='paid';
								$invoice['added_by']=$this->session->userdata('id');
								$invoice['amount_with_tax']=$appointment['doctor_fee'];
								$invoice['amount_without_tax']=$appointment['doctor_fee'];
								$invoice['gst_amount']=0;
								$invoice['patient_type']='opd';
								$invoice['created']=$patientDetails['created_at'];
								$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
								if($invoiceID){
									$invParams=array('invoice_id'=>$invoiceID);
									$this->Payment_model->update_patient_payment($paymentID,$invParams);
									$this->session->set_flashdata('success', 'Payment detail updated successfully');
									redirect('clinic/registration/appointment/'.$id);
								}
							}
						}
					}
					redirect('clinic/registration/appointment/'.$id);
				}
			}

		} catch (\Throwable $th) {
			$this->db->trans_rollback();

			customLogFile([
				'function' => 'add_reciept_detail()',
				'error_' => $th->getMessage(),
				'payload' => $this->input->post()
			], 'logs/logs-split-payment');
			
			_setAlert('error_flash', 'Server Error! Failed to create order.', 1);
		}
	}

	function patient($pid=-1){
	     $data['patient'] = $this->Registration_model->get_exist_patient_by_id($pid);
		 $data['opdPatient'] = $this->Registration_model->get_appointment_by_uhid($data['patient']['uhid']);
		 $data['_view'] = 'clinic/registration/revisit';
		 $this->load->view('layouts/clinic/body',$data);
	}

function add_revisit_appointment($id=-1){
	 $loginUserID=$this->session->userdata('id');
	 $params = array(
			 'patient_id' => $id,
			 'branch_id' => html_escape($this->input->post('branch_id')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'date_app' => html_escape($this->input->post('date_app')),
			 'date_app' => html_escape($this->input->post('date_app')),
			 'time_slot' => html_escape($this->input->post('time_slot')),
			 'blood_pressure' => html_escape($this->input->post('blood_pressure')),
			 'sugar_level' => html_escape($this->input->post('sugar_level')),
			 'temperature' => html_escape($this->input->post('temperature')),
			 'remark' => html_escape($this->input->post('remark')),
			 'added_by'	=>$loginUserID,
		);
		$data['id'] = $id;
	    if(isset($id) && $id>0){
		   if(isset($_POST) && count($_POST) > 0){

			$branchId=html_escape($this->input->post('branch_id'));
			$patientDetails = $this->Registration_model->get_patient_registration($id);

			if($patientDetails['branch_id'] == 270){
				if(empty($_POST['patient_type'])){
					_setAlert('error_flash', 'Patient type is required.', 1);
				}
			}

			$healthcard = $_POST;
			$healthcard['patient_type'] = (isset($_POST['patient_type']) && $_POST['patient_type'] )? $_POST['patient_type']: $patientDetails['patient_type'];
			healthCardRequired($healthcard + ['uhid' => $patientDetails['uhid'], 'phone' => $patientDetails['contact_number'] ]);





			    if (
					!empty($patientDetails['saleforce_registrationid']) &&
					isset($patientDetails['api_source']) && $patientDetails['api_source'] === 'S2H' &&
					(empty($patientDetails['uhid']))
				) {
				 	  $lastUhid=$this->Registration_model->get_branch_last_uhid($params['branch_id']);
					   $branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
					   $uhidYear=substr($lastUhid, -4);
					   if($uhidYear==date('Y')){
					   //$branchCode=substr($lastUhid,0,4);
					   $uhidNo=substr($lastUhid,4, -4)+1;
					   $UHIDNo = sprintf("%02d", $uhidNo);
					   $udih=$branchCode.$UHIDNo.date('Y');
					   					  
					   }else{
					   //$branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
					   	$udih=$branchCode."01".date('Y');
					   }

						$this->Registration_model->update_registration($patientDetails['id'],['uhid'=>$udih,'branch_id'=>$params['branch_id']]);
						$this->SaleforceUpdateUhidOrder($patientDetails['id']);
						$params['uhid']=$udih;
						$salesForcePatient = true;

			   }else{
			    	$params['uhid']=$patientDetails['uhid'];
					
			   }
				$contactNo = $patientDetails['contact_number'];
				$name = $patientDetails['patient'];
				$gender = $patientDetails['gender'];
				 $appointment=$this->Appointment_model->get_branch_last_appoinment($branchId);
				 //$appDateOpd=$this->Patient_entry_model->get_pat_entry_opd_contact_exist($branchId, $contactNo);
				 $appDateOpd=$this->Patient_entry_model->get_pat_entry_opd_contact_exist_with_name_gender($branchId, $contactNo, $name, $gender);
				 $appDate=$appointment['date_app'];
				 $expAppDate=explode('-',$appDate);
				 $opdToken = (int) ($appDateOpd['opd_token'] ?? 0);	
				 if($opdToken > 0){
					$params['token']= $opdToken;		
				 }elseif($expAppDate['2'] == date('d')){
					$params_opd['branch_id'] = $branchId;
					$params_opd['type'] = 'opd_patient';
					$paramsNewToken = generate_opd_token($params_opd);
					$params['token']=$paramsNewToken;
				 }else{
			  	  $params['token']=1;
				 }
                 $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
                 if($patientDiagnosis=='OTHERS'){
                  $params['diagnosis']=html_escape($this->input->post('diagnosis_other'));
				 }else{
                 $params['diagnosis']=$patientDiagnosis;
				 }
				 $params['patient_panel']=$healthcard['patient_type'];
				   $consultancy_id = html_escape($this->input->post('consultancy_id'));
				 if($consultancy_id>0){
				  $UserGroupID=$this->session->userdata('group_id');
                  $consultancy=$this->Therapy_model->get_service($consultancy_id);
				  if($consultancy['price']>0){
				   $params['doctor_fee']=$consultancy['price'];
				  $consParams = array(
				  'doctor_id' => $params['doctor_id'],
				  'service_category' => 'SERVICE',
				  'service_subcategory' => 'Consultancy',
				  'service_id' => $consultancy['id'],
				  'uhid' => $patientDetails['uhid'],
				  'branch_id' => $branchId,
				  'product_id'=>$consultancy['product_id'],
				  'service_name'=>$consultancy['name'],
				  'service_price'=>$consultancy['price'],
				  'prodcode'=>$consultancy['prodcode'],
				  'hsn_code'=>$consultancy['hsn_code'],
				  'status' =>'completed',
				  'patient_type' => 'opd',
			      'added_by' => $loginUserID,
				  'group_id' => $UserGroupID
				  );
				  }else{
                   $params['doctor_fee']=0;
				  }
				 }else{
                 $params['doctor_fee']=html_escape($this->input->post('doctor_fee'));
				 }
				 $params['patient_panel'] = ($patientDetails['branch_id'] == 270) ? $_POST['patient_type'] : $patientDetails['patient_type'];
				 $params['patient_panel'] = ($params['patient_panel']) ? $params['patient_panel'] : 'NORMAL';

			    $appointment_id=$this->Appointment_model->add_appointment($params);
				 if($appointment_id){

					if( isset($_POST['jshealth_card_no']) && !empty($_POST['jshealth_card_no']) && in_array($params['patient_panel'], assignByPanel()) ){
						mapArogyCardWithPatient(['card_number' => $params['jshealth_card_no'] = $_POST['jshealth_card_no'], 'uhid' => $params['uhid'], 'phone' => $contactNo , 'patient_id' => $appointment_id ]);
						addOrUpdate($this,  ['coins' => 0, 'patient' => ['uhid' => $params['uhid'], 'contact_number' => $contactNo] ] );
					}

					$this->load->library('NetsuiteService');
					$this->netsuiteservice->customerCreation(array_merge($patientDetails, $params, ['patient_id' => $appointment_id, 
													'consultancy_fee' => $consultancy['price']??0,
													'visit_date' =>  $appointment['date_app']?? date('Y-m-d', strtotime($params['created_at'])), 'slug' => 'revisit', 'isSaleForce' => $salesForcePatient??false, 'sync' => 1 ]));

					 if($consultancy_id>0 && $params['doctor_fee']>0){
				     $consParams['patient_id'] = $appointment_id;
				     $serviceID=$this->Patient_model->add_patient_service($consParams);
				    }
					$inctiveParam=array('id'=>$appointment_id,'uhid'=> $params['uhid']);
					$patientInactive = $this->Registration_model->do_inactive_old_opd_patient($inctiveParam);
					$payment_status_array = array(
						'uhid'=>$params['uhid'],
						'patient_id' => $appointment_id,
						'branch_id' => $params['branch_id'],
						'patient_type' => 'opd',
						'added_by'	=> $loginUserID,
						'group_id'=>$UserGroupID
					);

					$this->Registration_model->add_registration_payment_status($payment_status_array);
					$configArr = $this->Configuration_model->get_configuration();
                    if($configArr['sms']=='on'){
					//SMS for registration of patient
					 $udih=$patientDetails['uhid'];
					 $tokenNumber=$params['token'];
					 $patientName=$patientDetails['patient'];
					 //$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					 $message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					 $mobile = $patientDetails['contact_number'];
					 $tempId=1777178713667400790;
					 $sender = 'HIIMSH';
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 //END SMS for registration

					 //if(!empty($patientDetails['whatsapp_no'])){
					 //Whatsapp for registration of patient
					 //$whatsapp_no = "91".$patientDetails['whatsapp_no'];
					 //$whtParams=array("type" => "template","to" => array($whatsapp_no),"content" => array("template_name" => "patient_register", "language" => "en", "params" => array($patientName,$udih,  $tokenNumber), "tt1" => "PID"));
					 //$this->whatsappmessages->SendWhatsAppMessage($whtParams);
					  //END Whatsapp for registration
					 //}
					}
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$appointment_id;
				 $uhid=$patientDetails['uhid'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been created appointment the pateint with patient id:-{$patientId} and on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Appointment','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				 $this->session->set_flashdata('success', 'Appointment Added to Patient successfully');
				 if($appointment_id>0){
				  redirect('clinic/registration/appointment/'.$appointment_id);
			     }else{
			      redirect('clinic/registration/index');
			    }
            }else{
				$this->session->set_flashdata('error', 'Error! please try again');
			    redirect('clinic/registration/index');
            }
        }

    }

   function add_revisit_patient($id=-1){
	    $loginUserID=$this->session->userdata('id');
	    $params = array(
			 'patient_id' => $id,
			 'branch_id' => html_escape($this->input->post('branch_id')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'type' => html_escape($this->input->post('patient_type')),
			 'remark' => html_escape($this->input->post('remark')),
			 'added_by'	=>$loginUserID,
		);
		 $data['id'] = $id;
	    if(isset($id) && $id>0){
		   if(isset($_POST) && count($_POST) > 0){
			   $patientDetails = $this->Registration_model->get_patient_registration($id);
			    $params['uhid']=$patientDetails['uhid'];
				$patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
                 if($patientDiagnosis=='OTHERS'){
                  $params['diagnosis']=html_escape($this->input->post('diagnosis_other'));
				 }else{
                 $params['diagnosis']=$patientDiagnosis;
				 }
				$params['patient_panel']=$patientDetails['patient_type'];
				 $consultancy_id = html_escape($this->input->post('consultancy_id'));
				 if($consultancy_id>0){
				  $UserGroupID=$this->session->userdata('group_id');
                  $consultancy=$this->Therapy_model->get_service($consultancy_id);
				  if($consultancy['price']>0){
				  $params['entry_fee']=$consultancy['price'];
			      $consParams = array(
				  'doctor_id' => $params['doctor_id'],
				  'service_category' => 'SERVICE',
				  'service_subcategory' => 'Consultancy',
				  'service_id' => $consultancy['id'],
				  'uhid' => $patientDetails['uhid'],
				  'branch_id' => $params['branch_id'],
				  'product_id'=>$consultancy['product_id'],
				  'service_name'=>$consultancy['name'],
				  'service_price'=>$consultancy['price'],
				  'prodcode'=>$consultancy['prodcode'],
				  'hsn_code'=>$consultancy['hsn_code'],
				  'status' =>'completed',
				  'patient_type' => $params['type'],
			      'added_by' => $loginUserID,
				  'group_id' => $UserGroupID
				  );
				  }else{
                   $params['entry_fee']=0;
				  }
				 }else{
                 $params['entry_fee']=html_escape($this->input->post('entry_fee'));
				 }
			    $patientId=$this->Patient_model->add_patient($params);
				if($patientId){
					if($consultancy_id>0 && $params['entry_fee']>0){
				     $consParams['patient_id'] = $patientId;
				     $serviceID=$this->Patient_model->add_patient_service($consParams);
				    }
					$payment_status_array = array(
					'uhid'=>$params['uhid'],
					'patient_id' => $patientId,
					'branch_id' => $params['branch_id'],
					'patient_type' => $params['type'],
					'added_by'	=> $loginUserID,
					'group_id'=>$UserGroupID
				);

				$p_status= $this->Registration_model->add_registration_payment_status($payment_status_array);
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientName=$patientDetails['patient'];
				 $patientType=$params['type'];
				 $branchId=$params['branch_id'];
				 $uhid=$params['uhid'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been admit the pateint to {$patientType} with patient id:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Registration','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
                if($params['type']=='ipd'){
				  //Start SMS for Consent Confirmation of patient
				   $configArr = $this->Configuration_model->get_configuration();
                   if($configArr['sms']=='on'){
					 $patientID=base64_encode($patientId);
					 $consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patientID;
					 $sender = 'HIIMSH';
					 $shortLink=$this->shorturl->generateShortUrl($consentLink,$sender);
					 $patientName=$params['patient'];
					 $uhid=$patientDetails['udih'];
					 //$message="Dear $patientName your registration has been done, unique UHID number is $uhid. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
					 $message="Welcome! Your registration completed and patient UHID is $uhid Confirm your consent: $shortLink Jeena Sikho HiiMS";
                     $mobile = $patientDetails['contact_number'];
					 $tempId=1777178652355315190;
					
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
				   }
				  //End SMS for Consent Confirmation of patient
				 $this->session->set_flashdata('success', 'OPD Patient shifted! please fill IPD Details');
				 redirect('clinic/patient/ipd_shift_process/'.$patientId);
				}else{
				 $this->session->set_flashdata('success', 'OPD Patient shifted! please fill Package Details');
                 redirect('clinic/patient/daycare_shift_process/'.$patientId);
				}
            }else{
				$this->session->set_flashdata('error', 'Error! please try again');
			    redirect('clinic/registration/index');
            }
        }
     }

     function revisit_update($id=-1){
		$addiction = $this->input->post('addiction');
		$addiction_other = $this->input->post('addiction_other');

		if (is_array($addiction) && in_array('Other', $addiction) && !empty($addiction_other)) {
			// Replace 'Other' with the actual input value
			$key = array_search('Other', $addiction);
			if ($key !== false) {
				$addiction[$key] = $addiction_other;
			}
		}
       $params = array(
			'patient' => html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('patient_age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'whatsapp_no' => html_escape($this->input->post('whatsapp_no')),
			'email_address' => html_escape($this->input->post('email_address')),
			'pin_code' => html_escape($this->input->post('pin_code')),
			'country' => html_escape($this->input->post('country')),
			'state' => html_escape($this->input->post('state')),
			'city' => html_escape($this->input->post('city')),
			'tehsil' => html_escape($this->input->post('tehsil')),
			'area_id' => html_escape($this->input->post('area_id')),
			'address' => html_escape($this->input->post('address')),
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
			'spouse_name' => html_escape($this->input->post('spouse_name')),
			'spouse_mobile' => html_escape($this->input->post('spouse_mobile')),
			'spouse_age' => html_escape($this->input->post('spouse_age')),
			'spouse_occupation' => html_escape($this->input->post('spouse_occupation')),
			'family_address' => html_escape($this->input->post('family_address')),
			'family_city' => html_escape($this->input->post('family_city')),
			'family_state' => html_escape($this->input->post('family_state')),
			//'addiction' => serialize($this->input->post('addiction')),
			'addiction' => serialize($addiction),
            'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			'benificiary_id' => html_escape($this->input->post('benificiary_id')),
            'scheme_type' => html_escape($this->input->post('scheme_type')),
            'gst_number' => html_escape($this->input->post('gst_number')),
			'pulse' => html_escape($this->input->post('pulse')),
			'spo2' => html_escape($this->input->post('spo2')),
		    );
			 //upload patient document start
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
			$data['id'] = $id;
           if(isset($id) && $id>0){
		     if(isset($_POST) && count($_POST) > 0){
				  $areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
					 if($areaName){
					  $params['area']=$areaName;
					 }
				//$patient_type = html_escape($this->input->post('patient_type'));
				//if(!empty($patient_type)){
				//$params['patient_type']=$patient_type;
				//}
			    $this->Registration_model->update_registration($id,$params);
				 $this->session->set_flashdata('success', 'Patient  Detail updated successfully');
                 redirect('clinic/registration/patient/'.$id);
            }else{
				$this->session->set_flashdata('error', 'Error! please try again');
			    redirect('clinic/registration/index');
                $this->load->view('layouts/clinic/body',$data);
            }
        }
	 }

    function add_member($pid=-1){
	        $loginUserID=$this->session->userdata('id');
 	        @$regType=$_POST['type'];
			$addiction = $this->input->post('addiction');
			$addiction_other = $this->input->post('addiction_other');
			if (is_array($addiction) && in_array('Other', $addiction) && !empty($addiction_other)) {
				// Replace 'Other' with the actual input value
				$key = array_search('Other', $addiction);
				if ($key !== false) {
					$addiction[$key] = $addiction_other;
				}
			}
		     $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient' => html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'age' => html_escape($this->input->post('patient_age')),
			'gender' => html_escape($this->input->post('gender')),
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
			'diagnosis' => html_escape($this->input->post('diagnosis')),
			'sub_diagnosis' => html_escape($this->input->post('sub_diagnosis')),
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
			//'addiction' => serialize($this->input->post('addiction')),
			'addiction' => serialize($addiction),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'scheme_type' => html_escape($this->input->post('scheme_type')),
			'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			'benificiary_id' => html_escape($this->input->post('benificiary_id')),
			'insurance_company' => html_escape($this->input->post('insurance_company')),
			'ayush_covered' => html_escape($this->input->post('ayush_covered')),
			'referral_clinic' => html_escape($this->input->post('referral_clinic')),
			//'created_at' => html_escape($this->input->post('registration_date')).' '.html_escape($this->input->post('registration_time')),
            'created_at' => date("Y-m-d H:i:s"),
			'added_by'	=>$loginUserID,
            'gst_number' => html_escape($this->input->post('gst_number')),
			'pulse' => html_escape($this->input->post('pulse')),
			'spo2' => html_escape($this->input->post('spo2')),
		    );

            //upload patient document start
          $data['patient']= $this->Registration_model->get_exist_patient_by_id($pid);
          if(isset($_POST) && count($_POST) > 0){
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
		        $branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
			    $uhidYear=substr($lastUhid, -4);
				 if($uhidYear==date('Y')){
				  //$branchCode=substr($lastUhid,0,4);
				  $uhidNo=substr($lastUhid,4, -4)+1;
                  $UHIDNo = sprintf("%02d", $uhidNo);
				  $udih=$branchCode.$UHIDNo.date('Y');
				 }else{
				  //$branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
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
				//  $dob = html_escape($this->input->post('patient_age'));
				//  if($dob){
				// 	$diff = (date('Y') - date('Y',strtotime($dob)));
				// 	$params['age']=$diff;
				//  }
		        $appointment_id=0;
                $registration_id = $this->Registration_model->add_registration($params);
				if($this->input->post('referral')=='yes'){
				$referralParams=array('uhid'=>$udih,
				'doctor_id'=>html_escape($this->input->post('referral_doctor_id')),
				'referral_name'=>html_escape($this->input->post('referral_name')),
				'referral_mobile'=>html_escape($this->input->post('referral_mobile')),
				'source'=>html_escape($this->input->post('source')),
				);
			     $source_selected1=html_escape($this->input->post('source_selected1'));
				 $source_selected2=html_escape($this->input->post('source_selected2'));
				 $source_selected3=html_escape($this->input->post('source_selected3'));
                if(!empty($source_selected1)){
					$referralParams['source_selected']=$source_selected1;
				}elseif(!empty($source_selected2)){
					$referralParams['source_selected']=$source_selected2;
				}elseif(!empty($source_selected3)){
					$referralParams['source_selected']=$source_selected3;
				}
				$referral_id = $this->Registration_model->add_patient_referral($referralParams);
				}
				if($registration_id){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$udih;
				 $patientName=$params['patient'];
				 $branchId=$params['branch_id'];
				 $uhid=$params['uhid'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been registered the patient with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Registration','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end

		     if($regType=='opd'){
			     $appointment = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => $registration_id,
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'date_app' => html_escape($this->input->post('date_app')),
					'time_slot' => html_escape($this->input->post('time_slot')),
					'blood_pressure' => html_escape($this->input->post('blood_pressure')),
					'sugar_level' => html_escape($this->input->post('sugar_level')),
					'temperature' => html_escape($this->input->post('temperature')),
					'remark' => html_escape($this->input->post('remarks')),
					'added_by'	=>$loginUserID,
                    'uhid' => $udih,
					'patient_panel' => $params['patient_type'],
					'diagnosis' => html_escape($this->input->post('diagnosis')),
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
					if( $opdToken > 0){
						$appointment['token']= $opdToken;		
					}elseif($expAppDate['2'] == date('d')){
						$params_opd['branch_id'] = $branchId;
						$params_opd['type'] = 'opd_patient';
						$paramsNewToken = generate_opd_token($params_opd);
						$newToken=$paramsNewToken;
						$appointment['token']=$newToken;
					}else{
						$appointment['token']=1;
					}
				//  $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
                //  if($patientDiagnosis=='OTHERS'){
                //   $appointment['diagnosis']=html_escape($this->input->post('diagnosis_other'));
				//  }else{
                //  $appointment['diagnosis']=$patientDiagnosis;
				//  }
                 $consultancy_id = html_escape($this->input->post('consultancy_id'));
               	 if($consultancy_id>0){
				  $loginUserID=$this->session->userdata('id');
				  $UserGroupID=$this->session->userdata('group_id');
                  $consultancy=$this->Therapy_model->get_service($consultancy_id);
				  if($consultancy['price']>0){
				  $appointment['doctor_fee']=$consultancy['price'];
				  $consParams = array(
				  'doctor_id' => $appointment['doctor_id'],
				  'service_category' =>  $consultancy['category'],
				  'service_subcategory' =>  $consultancy['sub_category'],
				  'service_id' => $consultancy['id'],
				  'uhid' => $udih,
				  'branch_id' => $branchId,
				  'product_id'=>$consultancy['product_id'],
				  'service_name'=>$consultancy['name'],
				  'service_price'=>$consultancy['price'],
				  'prodcode'=>$consultancy['prodcode'],
				  'hsn_code'=>$consultancy['hsn_code'],
				  'status' =>'completed',
				  'patient_type' => 'opd',
			      'added_by' => $loginUserID,
				  'group_id' => $UserGroupID
				  );
				  }else{
				  $appointment['doctor_fee']=0;
				  }
				 }else{
                 $appointment['doctor_fee']=html_escape($this->input->post('doctor_fee'));
				 }
			    $appointment_id = $this->Appointment_model->add_appointment($appointment);
				if($appointment_id){
				  if($consultancy_id>0 && $appointment['doctor_fee']>0){
				    $consParams['patient_id'] = $appointment_id;
				    $serviceID=$this->Patient_model->add_patient_service($consParams);
				   }
				  $payment_status_array = array(
						'uhid'=>$udih,
						'patient_id' => $appointment_id,
						'branch_id' => $params['branch_id'],
						'patient_type' => $regType,
						'added_by'	=> $loginUserID,
						'group_id'=>$UserGroupID
					);
				  $this->Registration_model->add_registration_payment_status($payment_status_array);
				  $configArr = $this->Configuration_model->get_configuration();
                  if($configArr['sms']=='on'){
				    //SMS for registration of patient
					 $tokenNumber=$appointment['token'];
					 $patientName=$params['patient'];
					 //$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					 $message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					 $mobile = $params['contact_number'];
					 $tempId=1777178713667400790;
					 $sender = 'HIIMSH';
					 @$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 if(!empty($params['whatsapp_no'])){
					 //Whatsapp for registration of patient
					 $whatsapp_no = "91".$params['whatsapp_no'];
					 $whtParams=array("type" => "template","to" => array($whatsapp_no),"content" => array("template_name" => "patient_register", "language" => "en", "params" => array($patientName, $udih, $tokenNumber), "tt1" => "PID"));
                     @$this->whatsappmessages->SendWhatsAppMessage($whtParams);


					 $link='https://jsl1.in/yrgXn';
					 $imgLink="https://admin.hiims.in/images/hiims.jpeg";
					 $whtParamss=array("type" =>"template", "to"=>array($whatsapp_no), "content"=>array("template_name"=>"update_clinic_add_image", "language"=>"hi", "body_params" => array($link),"media"=>array("type"=>"image", "url"=>$imgLink), "tt1" =>"PID"));
					 @$this->whatsappmessages->SendWhatsAppMessageWithImage($whtParamss);
			 	    }
				  }

				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$udih;
				 $patientName=$params['patient'];
				 $branchId=$params['branch_id'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been created the pateint appointment with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientId,'log_title'=>'Patient Appointment','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end

				}

              }else{
				$UserGroupID=$this->session->userdata('group_id');
			    $patient = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => $registration_id,
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'remark' => html_escape($this->input->post('remarks')),
					'type' => html_escape($this->input->post('type')),
					'added_by'	=> $loginUserID,
                    'group_id' => $UserGroupID,
                    'uhid' => $udih,
                    'patient_panel' => $params['patient_type'],
					'diagnosis' => html_escape($this->input->post('diagnosis')),
                    'created_at' => html_escape($this->input->post('registration_date')).' '.html_escape($this->input->post('registration_time')),
					);
                $patientDiagnosis=html_escape($this->input->post('patient_diagnosis'));
                 if($patientDiagnosis=='OTHERS'){
                  $patient['diagnosis']=html_escape($this->input->post('diagnosis_other'));
				 }else{
                 $patient['diagnosis']=$patientDiagnosis;
				 }
                 $consultancy_id = html_escape($this->input->post('consultancy_id'));
				 if($consultancy_id>0){
				  $loginUserID=$this->session->userdata('id');
				  $UserGroupID=$this->session->userdata('group_id');
                  $consultancy=$this->Therapy_model->get_service($consultancy_id);
				  if($consultancy['price']>0){
				  $patient['entry_fee']=$consultancy['price'];
				  $consParams = array(
				  'doctor_id' => $patient['doctor_id'],
				  'service_category' => $consultancy['category'],
				  'service_subcategory' => $consultancy['sub_category'],
				  'service_id' => $consultancy['id'],
				  'uhid' => $udih,
				  'branch_id' => $branchId,
				  'product_id'=>$consultancy['product_id'],
				  'service_name'=>$consultancy['name'],
				  'service_price'=>$consultancy['price'],
				  'prodcode'=>$consultancy['prodcode'],
				  'hsn_code'=>$consultancy['hsn_code'],
				  'status' =>'completed',
				  'patient_type' => $regType,
			      'added_by' => $loginUserID,
				  'group_id' => $UserGroupID
				  );
				  }else{
				  $patient['entry_fee']=0;
				  }
				 }else{
                 $patient['entry_fee']=html_escape($this->input->post('intry_fee'));
				 }
               $patient_id = $this->Patient_model->add_patient($patient);
			   if($patient_id){
				   if($consultancy_id>0 && $patient['entry_fee']>0){
				    $consParams['patient_id'] = $patient_id;
				    $serviceID=$this->Patient_model->add_patient_service($consParams);
				   }
				   $payment_array = array(
						'uhid'=>$udih,
						'patient_id' => $patient_id,
						'branch_id' => $params['branch_id'],
						'patient_type' => $regType,
						'added_by'	=> $loginUserID,
						'group_id'=>$UserGroupID
					);

					$this->Registration_model->add_registration_payment_status($payment_array);
				  $configArr = $this->Configuration_model->get_configuration();
                   if($configArr['sms']=='on'){
				     //Start SMS for Consent Confirmation of patient
					 $patientID=base64_encode($patient_id);
					 $consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patientID;
					 $sender = 'HIIMSH';
					 $shortLink=$this->shorturl->generateShortUrl($consentLink,$sender);
					 $patientName=$params['patient'];
					 $patientId=$udih;
					 //$message="Dear $patientName your registration has been done, unique UHID number is $patientId. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
					 $message="Welcome! Your registration completed and patient UHID is $patientId Confirm your consent: $shortLink Jeena Sikho HiiMS";
                     $mobile = $params['contact_number'];
					 $tempId=1777178652355315190;
					 
					 @$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					  //End SMS for Consent Confirmation of patient
					if(!empty($params['whatsapp_no'])){
					 $whatsapp_no = "91".$params['whatsapp_no'];
					 $link='https://jsl1.in/yrgXn';
					 $imgLink="https://admin.hiims.in/images/hiims.jpeg";
					 $whtParamss=array("type" =>"template", "to"=>array($whatsapp_no), "content"=>array("template_name"=>"update_clinic_add_image", "language"=>"hi", "body_params" => array($link),"media"=>array("type"=>"image", "url"=>$imgLink), "tt1" =>"PID"));
					 @$this->whatsappmessages->SendWhatsAppMessageWithImage($whtParamss);

				    }
                   }
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$udih;
				 $patientName=$params['patient'];
				 $patientType=$patient['type'];
				 $branchId=$params['branch_id'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been admit the pateint to {$patientType} with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Added to IPD/Day Care','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
              }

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
			  redirect('clinic/registration/add_member/'.$pid);
			 }
		}else{
			$data['_view'] = 'clinic/registration/add_member';
			$this->load->view('layouts/clinic/body',$data);
		}

    }
    
    function SaleforcePushRegisterationData($params,$registration_id,$udih){
		$tokenUrl 	= $this->Salesforce_to_hiims->get_latest_token();
		// $query 		= $this->db->get_where('area', ['id' => $params['area_id']]);
		// $row 		= $query->row();
		
				$addictions 		= unserialize($params['addiction']);
				$addictionString 	= implode(', ', $addictions);
				$diagnosis 			= $this->Diagnosis_model->get_diagnosis($params['diagnosis']);
				$diagnosis_name 	= $diagnosis['name'];
				$diagnosis_code 	= $diagnosis['code'];
				$sub_diagnosis 		= $this->Diagnosis_model->get_diagnosis($params['sub_diagnosis']);
				$sub_diagnosis_name = $sub_diagnosis['name'];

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
					"WhatsApp_No__c" => $params['whatsapp_no'],
					"Gender__c" => $params['gender'],
					"Age__c" => $params['age'],
					"Email__c" => $params['email_address'] ?? "",
					"Billing_Address__c" => $params['address'].','. $params['tehsil'].','.$params['city'].','.$params['country'].','.$params['state'],
					"Billing_Pincode__r" => [
						"Area_Id__c" => $params['area_id']
					],
					"Shipping_Address__c" => $params['address'].'.'. $params['tehsil'].','.$params['city'].','.$params['country'].','.$params['state'],
					"Shipping_Pincode__r" => [
						"Area_Id__c" => $params['area_id']
					],
					"Marital_Status__c" => $params['marital_status'],
					"Occupation__c" => $params['occupation'],
					"Heights__c" => $params['height'],
					"Weights__c" => $params['weight'],
					"Blood_Group__c" => $params['blood_group'] ?? "",
					"Allergies__c" => $params['allergies'],
					"Surgeries__c" => $params['surgeries'],
					"Diet_Type__c" => $params['diet_type'],
					"Addictions__c" => $addictionString ?? "N/A",
					"Patient_Sub_Type__c" => $params['patient_sub_type'],
					"Benificiary_Id__c" => $params['benificiary_id'],
					"Insurance_Company__c" => $params['insurance_company'],
					"Ayush_coverage__c" => !empty($params['ayush_covered']) ? true : false,
					"Remark__c" => $params['remarks'] ?? "",
					"Status__c" => "Active",
					"Referral_Clinic__c" => "",
					"Religion__c" => $params['religion'],
					"Landmark__c" => "",
					"Symptoms__c" => "",
					"Problems__c" => "",
					// "Diagnosis__c" => $diagnosis_name,
					// "Sub_Diagnosis__c" => $params['sub_diagnosis'] ?? "",
					"Pulse__c" => $params['pulse'] ?? "",
					"SPO2__c" => $params['spo2'] ?? "",
					// "Scoring__c" => "",
					"AccountSource" => "HIIMS",
					"Is_Patient__c" => true,
					// "JS_Primary_Disease_Text__c"=>$diagnosis_name,
					// "JS_Secondary_Disease_Text__c"=>$sub_diagnosis_name,
					"Specify__c"=>$params['patient_type'],
					"Registration_Date__c"=>date('Y-m-d'),
					"Primary_Disease_Name__r" => [
						"code__c" => $diagnosis_code
					],
				];


		//$apiurl = SALESFORCE_API_URL.'/services/data/v62.0/sobjects/Account/';
		$apiurl = SALESFORCE_API_URL.'/services/apexrest/Account';
		$method = 'POST';
		try {
			$result = SaleForceApiRequest($patientData, $tokenUrl['access_token'], $apiurl, $method);
			$ip_address = $this->input->ip_address() ?? '0.0.0.0';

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

	function SaleforceUpdateUhidOrder($registration_id){
		$tokenUrl 	  = $this->Salesforce_to_hiims->get_latest_token();
		$registration = $this->Registration_model->get_patient_registration($registration_id);
		//pre($orderDetail);die;

		if(!empty($tokenUrl['access_token'])){
      
			$array = [
				"UH_Id__c" => $registration['uhid'],
			];
		
          $method = 'PATCH';
		  $url =  SALESFORCE_API_URL . '/services/data/v63.0/sobjects/Account/'. $registration['saleforce_registrationid'];
		 
		  

		  $result = SaleForceApiRequest($array, $tokenUrl['access_token'],  $url, $method);
		  $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		  //pre($ip_address); die;

		  if($result['http_code'] == 204){
			$dataarr = [   
						'parent_uhid' 	        => $registration['uhid'],
						'saleforce_id' 			=> $registration['saleforce_registrationid'],
						'api_source'        	=> 'H2S',
						'payload_data'          => json_encode($array, true), 
						'message' 				=> 'UHID registration updated successfully.',
						'registration_id'       => $registration['id'],
						'status	'     	        => 'success',
					];
					$lid = $this->Salesforce_to_hiims->add_registration_list($dataarr);
					$logData = [
							'end_point'  	=> 'update_account_uhid', 
							'post_id'  		=> $lid, 
							'pay_load'  	=> json_encode($array, true),
							'response'   	=> 'UHID registration updated successfully.',
							'ip_address' 	=> $ip_address,
							'source'     	=> 'H2S',  
							'status'     	=> 'success',  
							'error_code' 	=> $result['http_code'] 
						]; 
					checkSfApiLogs($logData);

		  }else{
             
				$dataarr = [   
						'parent_uhid' 	        => $registration['uhid'],
						'saleforce_id' 			=> $registration['saleforce_registrationid'],
						'api_source'        	=> 'H2S',
						'payload_data'          => json_encode($array, true), 
						'message' 				=> 'UHID registration failed.',
						'registration_id'       => $registration['id'],
						'status	'     	        => 'failed',
					];
					//pre($dataarr); die;
					$lid = $this->Salesforce_to_hiims->add_registration_list($dataarr);
					$logData = [
							'end_point'  => 'update_account_uhid', 
							'post_id'  => $lid, 
							'pay_load'  => json_encode($array, true),
							'response'   => $result['body'],
							'ip_address' => $ip_address,
							'source'     => 'H2S',  
							'status'     => 'failed',  
							'error_code' => $result['http_code'] 
						]; 
						checkSfApiLogs($logData);

		  }

		}else{
			echo'No Token Found';
		}
		
	}
}
//End of Registration controller
