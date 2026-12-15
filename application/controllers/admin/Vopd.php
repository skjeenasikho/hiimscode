<?php

/**
 * Author: Avinash Kumar
 * Desc:Vopd Controller
 *
 */
class Vopd extends CI_Controller
{
	public $validExtension;
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('videosdklib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Patient_model');
		$this->load->model('Registration_model');
		$this->load->model('Appointment_model');
		$this->load->model('Video_model');
		$this->load->model('Package_model');
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');
		$this->load->model('Consultancy_fees_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Medicine_model');
		$this->load->model('Order_model');
		$this->load->model('Userlead_model');
		$this->load->model('Kansoft_api_model');


		if (!$this->session->userdata('validated')) {
			redirect('admin/login/index');
		}
		$userGroupID = $this->session->userdata('group_id');
		$group = array(1, 2, 15, 8, VIEWGROUP);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
			redirect('homecontroller/');
		}
	}

	/**
	 * pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */

	function index()
	{
		$request = $_POST;

		$data['prebooking'] = $this->Video_model->get_branch_prebooking_lead($request);


		$data['_view'] = 'admin/agent_lead/index';
		$this->load->view('layouts/admin/body', $data);
	}




	function details($id)
	{



			$data['prebooking'] = $this->Video_model->get_pre_single_registrationby_id_($id);


		// $data['prebooking'] = $this->Video_model->get_branch_prebooking_leadbyId($id);
		$data['_view'] = 'admin/agent_lead/details';
		$this->load->view('layouts/admin/body', $data);
	}


	function confirmed_leads()
	{

		$request = $_POST;

		$data['prebooking'] = $this->Video_model->get_confirmed_prebooking_lead($request);


		$data['_view'] = 'admin/agent_lead/confirmed_agent_lead';
		$this->load->view('layouts/admin/body', $data);
	}
	// function pre_booking_confirm($id)
	// {
	//
	// 	$agentRefer = $this->Video_model->get_agent_booking($id);
	// 	if ($agentRefer['type'] == 'Government OPD' || $agentRefer['type'] == 'Clinic OPD' || $agentRefer['type'] == 'Hiims OPD') {
	// 		$this->Video_model->update_refer_himms($agentRefer['refer_id'], ['status' => 'active']);
	// 		$this->Video_model->update_agent_booking($agentRefer['id'], ['status' => 'confirm']);
	// 		$this->session->set_flashdata('success', "Success! Patient Confirmed successfully");
	// 		redirect('admin/registration/index');
	// 	} elseif ($agentRefer['type'] == 'Himms@home') {
	// 		$paymentDetails = [
	// 			'refer_id' => $agentRefer['refer_id'],
	// 			'Price' => $_POST['appointment_price'],
	// 			'status' => $_POST['payment_status'],
	// 			'Price' => $_POST['appointment_price'],
	// 			'mode' => $_POST['payment_mode'],
	// 			'payment_method' => $_POST['payment_method'],
	// 			'transaction_id' => $_POST['transaction_id'],
	// 			'transaction_date' => $_POST['transation_date'],
	// 		];
	//
	// 		$this->Video_model->update_refer_himms($agentRefer['refer_id'], ['status' => 'active']);
	// 		$this->Video_model->update_refer_payment($agentRefer['refer_id'], $paymentDetails);
	// 		$this->Video_model->update_agent_booking($agentRefer['id'], ['status' => 'confirm']);
	// 		$this->session->set_flashdata('success', "Success! Patient Confirmed successfully");
	// 		redirect('admin/vopd/index');
	// 	} elseif ($agentRefer['type'] == 'IPD' || $agentRefer['type'] == 'Cure@72 HRS' || $agentRefer['type'] == 'Day Care') {
	// 		$paymentDetails = [
	// 			'patient_id' => $id,
	// 			'Price' => $_POST['appointment_price'],
	// 			'status' => $_POST['payment_status'],
	// 			'Price' => $_POST['appointment_price'],
	// 			'mode' => $_POST['payment_mode'],
	// 			'payment_method' => $_POST['payment_method'],
	// 			'transaction_id' => $_POST['transaction_id'],
	// 			'transaction_date' => $_POST['transation_date'],
	// 		];
	// 		$this->Video_model->update_patients_himms($agentRefer['refer_id'], ['status' => 'active']);
	//
	// 		$this->Video_model->update_patients_payment_himms($agentRefer['patient_id'], $paymentDetails);
	// 		if (isset($_POST['package_id']) && !empty($_POST['package_id'])  && $agentRefer['type'] == 'IPD') {
	// 			//add Patient Package
	// 			$pkgData = $this->Package_model->get_package($_POST['package_id']);
	// 			$regData = $this->Video_model->get_agent_registration($id);
	//
	// 			$dayDiff = strtotime($_POST['package_end_date']) - strtotime($_POST['package_start_date']);
	// 			$totalDays = abs(round($dayDiff / 86400) + 1);
	// 			$pkgArray = array('patient_id' => $agentRefer['refer_id'], 'doctor_id' => $regData['doctor_id'], 'package_id' => $_POST['package_id'], 'package_name' => $pkgData['package'], 'package_price' => $pkgData['price'], 'start_date' => $_POST['package_start_date'], 'end_date' => $_POST['package_end_date'], 'total_days' => $totalDays, 'remark' => 'Pre Booking', 'pre_booking' => 'yes', 'added_by' => $regData['added_by'], 'group_id' => 10);
	//
	// 			$this->Package_model->add_patient_package($pkgArray);
	// 		}
	// 		$this->Video_model->update_agent_booking($agentRefer['id'], ['status' => 'confirm']);
	// 		$this->session->set_flashdata('success', "Success! Patient Confirmed successfully");
	// 		redirect('admin/vopd/index');
	// 	}
	// }

	// function pre_registration_confirm($id) {
	// 	$data['id']=$id;
	// 	$data['_view'] = 'admin/agent_lead/pre_registration/';
	// 	$this->load->view('layouts/admin/body',$data);
	// }


	function pre_booking_confirm($id)
	{
		// echo "id is: ".$id."<br>";
		// echo $_POST['confirm_status']; die;
		// echo "price: ".$this->input->post('appointment_price'); die;
		// echo "advance_payment: ".$this->input->post('advance_payment'); die;
		$getPreRegistrationId = $id;
		$UserGroupID = $this->session->userdata('group_id');
		$getPrebookingPatient = $this->Video_model->get_pre_single_registrationby_id_($id);
		// print('<pre>');
		// print_r($getPrebookingPatient);
		// print('</pre>'); die;
		// echo "advance Payment: ".$getPrebookingPatient['Price']; die;
		$getFollowupChecked = html_escape($this->input->post('followup_checked'));
		if($_POST['confirm_status'] != 'pending') {
			if(isset($_POST) && count($_POST) > 0){
				if($getPrebookingPatient['lead_type'] != 'Enquiry' || $_POST['lead_type'] != 'Followup' || $getPrebookingPatient['lead_type'] != 'himmsHome' || $getPrebookingPatient['lead_type'] != 'vopd' || $getFollowupChecked != 'followup') {
					if($this->input->post('branch_id') == "") {
						$getBranchId = html_escape($this->input->post('clinic_branch'));
					} else {
						$getBranchId = html_escape($this->input->post('branch_id'));
					}
					$params = array(
				'branch_id' => $getBranchId,
				// 'clinic_branch_id'	=> html_escape($this->input->post('clinic_branch')),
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
	      'added_by'	=> html_escape($this->input->post('added_by')),
				'status' => 'active',
			    );

					$patientExistData = $this->Userlead_model->get_exist_lead_patient_registration($params['contact_number']);
					// print_r($patientExistData); die;
					if(!empty($patientExistData['patient_admit_type'])) {
							$adminType = "in ".$patientExistData['patient_admit_type'];
					} else {
							$adminType = "";
					}
					// $patientExistData = $this->Userlead_model->get_exist_lead_patient_registration_or_greater_than_60_days($params['contact_number']);
				 if(!empty($patientExistData)){
					 $this->session->set_flashdata('error', 'Patient! Already Active in '.$adminType);
					 redirect('admin/vopd/index');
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
							//redirect('admin/registration/index/');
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
					'referral_mobile'=>html_escape($this->input->post('referral_mobile')),
					'source' => html_escape($this->input->post('source')),
					);
					$source_selected1 = html_escape($this->input->post('source_selected1'));
						$source_selected2 = html_escape($this->input->post('source_selected2'));
						$source_selected3 = html_escape($this->input->post('source_selected3'));
						if (!empty($source_selected1)) {
							$referralParams['source_selected'] = $source_selected1;
						} elseif (!empty($source_selected2)) {
							$referralParams['source_selected'] = $source_selected2;
						} elseif (!empty($source_selected3)) {
							$referralParams['source_selected'] = $source_selected3;
						}
					$referral_id = $this->Registration_model->add_patient_referral($referralParams);
					}

					if($registration_id){
					 //Admin logs start
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$udih;
					 $patientName=$params['patient'];
					 $branchId=$params['branch_id'];
					 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been registred the patient with Patient UHID ID:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$patientId,'log_title'=>'Patient Registration','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					 //admin logs end
					}
				}

			// print('<pre>');
			// print_r($getPrebookingPatient);
			// print('</pre>');
			if($getPrebookingPatient['lead_type'] == 'himms') {
				//echo "Hiims Booking<br>";
				$regType = $getPrebookingPatient['booking_type'];

				if($regType == 'ipd' || $regType == 'day_care') {
					$patient = array(
						'branch_id' => html_escape($this->input->post('branch_id')),
						'patient_id' => $registration_id,
						'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
						'remark' => html_escape($this->input->post('remark')),
						'type' => html_escape($this->input->post('type')),
						'added_by'	=> html_escape($this->input->post('added_by')),
						'group_id' => $UserGroupID,
						'uhid' => $udih,
						'status'	=> 'active',
						'pre_booking'	=> 'yes',
					);
					$patientDiagnosis = html_escape($this->input->post('patient_diagnosis'));
					if ($patientDiagnosis == 'OTHERS') {
						$patient['diagnosis'] = html_escape($this->input->post('diagnosis_other'));
					} else {
						$patient['diagnosis'] = $patientDiagnosis;
					}
					if (empty($patient['remark'])) {
						$patient['remark'] = "Pre Booking";
					}

					$patient_id = $this->Patient_model->add_patient($patient);


					if ($patient_id) {
						if($regType == 'ipd') {
								$getType = 'ipd';
						} else if($regType == 'day_care') {
								$getType = 'day_care';
						} else {
								$getType = '';
						}
						$agentParam = array(
							'patient_id' => $registration_id,
							'type' => $getType,
							'refer_id' => $patient_id,
						);
						$this->Video_model->agent_lead_type($agentParam);

						if(!empty($this->input->post('advance_payment'))) {
							$encodePid=base64_encode($registration_id);
							$frontWebUrl = 'https://web.hiims.in';
							// $frontWebUrl = 'http://localhost/webhiims';
							$paymentLink=$frontWebUrl.'/patient/pre_registration/'.$encodePid;
							$shortLink=$this->shorturl->generateShortUrl($paymentLink);

							$shortLink = $shortLink ? $shortLink : '';
							$amtParams = array(
								'uhid' => $udih,
								'patient_id' => $registration_id,
								'title' => "Pre Booking Amount",
								'Price' => $_POST['appointment_price'],
								'mode'	=> $_POST['payment_mode'],
								'payment_method' => $_POST['payment_method'],
								'transaction_id' => $_POST['transaction_id'],
								'transaction_date' => $_POST['transation_date'],
								'status'	=> $_POST['payment_status'],
								'remark' => $_POST['payment_remark'],
								'patient_type' => $getType,
								'pre_booking_id' => $getPreRegistrationId,
								'pre_booking'	=> 'yes',
								// 'payment_url' => $shortLink,
								'added_by'	=> html_escape($this->input->post('added_by')),
								'group_id' => $UserGroupID,
								// 'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
							);
							$getPatientPayment = $this->Payment_model->get_patient_pre_booking_payment($getPreRegistrationId);
							if($getPatientPayment) {
								$patientPaymentID = $getPatientPayment['id'];
								$payment = $this->Payment_model->update_patient_payment($patientPaymentID,$amtParams);
								if ($payment) {
									$configArr = $this->Configuration_model->get_configuration();
									if ($configArr['sms'] == 'on') {
										$currency = 'INR';
										$totalAmount = $amtParams['price'];
										$message = 'Hi, Jeena Sikho has requested payment of ' . $currency . ' ' . $totalAmount . ' for Order #' . $registration_id . ' Please complete your payment using ' . $shortLink;
										$mobile = $params['contact_number'];
										$tempId = 1007505728327069837;
										$sender = 'SPATHY';
										$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
									}
								}
							}
						}

					}
					$preRegistrationStatus = [
						'status' => 'confirmed',
						'mode' => $this->input->post('payment_mode'),
						'payment_method' => $this->input->post('payment_method'),
						'transaction_id' => $this->input->post('transaction_id'),
						'transaction_date' => $this->input->post('transation_date'),
						'payment_status' => $this->input->post('payment_status'),
					];
					$this->Video_model->update_pre_registration_status($getPreRegistrationId, $preRegistrationStatus);
					if($regType == 'ipd') {
							$this->session->set_flashdata('success', 'OPD Patient shifted! please fill IPD Details');
						  redirect('admin/patient/ipd_shift_process/'.$patient_id);
					} else if($regType == 'day_care') {
							$this->session->set_flashdata('success', 'OPD Patient shifted! please fill Package Details');
							redirect('admin/patient/daycare_shift_process/'.$patient_id);
					}
				}

				// echo "aaaa"; die;
				// redirect('admin/agent_lead/pre_registration/' . $id);
			} else if($getPrebookingPatient['lead_type'] == 'clinic') {
					//echo "reffer to opd";
					$appointment = array(
							'branch_id' => html_escape($this->input->post('branch_id')),
							'patient_id' => $registration_id,
							'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
							'date_app' => html_escape($this->input->post('date_app')),
							'time_slot' => html_escape($this->input->post('time_slot')),
							'remark' => html_escape($this->input->post('remark')),
							'added_by'	=> html_escape($this->input->post('added_by')),
							'uhid' => $udih,
							'status'	=> 'active',
							'pre_booking'	=> 'yes',
						);

						$patientDiagnosis = html_escape($this->input->post('patient_diagnosis'));
						if ($patientDiagnosis == 'OTHERS') {
							$appointment['diagnosis'] = html_escape($this->input->post('diagnosis_other'));
						} else {
							$appointment['diagnosis'] = $patientDiagnosis;
						}
						if (empty($appointment['remark'])) {
							$appointment['remark'] = "Pre Booking";
						}
						$appointment_id = $this->Appointment_model->add_appointment($appointment);
						if ($appointment_id) {
							$agentParam = array(
								'patient_id' => $registration_id,
								'type' => 'OPD',
								'refer_id' => $appointment_id,
							);
							$this->Video_model->agent_lead_type($agentParam);
								// if ($payment) {
									$configArr = $this->Configuration_model->get_configuration();
									if ($configArr['sms'] == 'on') {
										$currency = 'INR';
										$totalAmount = $amtParams['price'];
										$message = 'Hi, Jeena Sikho has requested payment of ' . $currency . ' ' . $totalAmount . ' for Order #' . $registration_id . ' Please complete your payment using ' . $shortLink;
										$mobile = $params['contact_number'];
										$tempId = 1007505728327069837;
										$sender = 'SPATHY';
										$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
									}
								// }


							$preRegistrationStatus = [
								'status'     => 'confirmed',
							];
							$updatePrePegistration = $this->Video_model->update_pre_registration_status($getPreRegistrationId, $preRegistrationStatus);

							$confirmArray=array('status'=>'confirmed','confirm_branch_id'=>$params['branch_id'],'uhid'=>$udih,'confirm_date'=>date('Y-m-d'));
							$this->Userlead_model->update_user_leads($getPreRegistrationId,$confirmArray);
						    $this->session->set_flashdata('success', 'Your registration has been successfully created.');
								redirect('admin/registration/appointment/'.$appointment_id);
						}
					// if (isset($_POST['clinic_branch']) && !empty($_POST['clinic_branch'])) {
					// 	$branch = $this->Video_model->get_branch_byid($_POST['clinic_branch']);
					//
					//
					// 	if (isset($branch['sms_type']) && !empty($branch['sms_type'])) {
					// 		$template = $this->Video_model->get_template_byid($branch['sms_type']);
					//
					// 		$configArr = $this->Configuration_model->get_configuration();
					// 		$message = $template['content'];
					// 		$tempId = $branch['sms_type'];
					// 		$sender = 'SHUDHI';
					// 		$this->sendsmslib->sendSmsHiims($_POST['contact_number'], $message, $tempId, $sender);
					// 	}
					// }

			}
			// echo "aaaa"; die;
			// redirect('admin/vopd/pre_booking_confirm/' . $id);
		}
	}	//else if($_POST['confirm_status'] == 'pending') {
	// 		print('<pre>');
	// 		// print_r($_POST);
	// 		print_r($getPrebookingPatient);
	// 		print('</pre>');
	// 		die;
	// }
	else{
			// echo "jjjj"; die;
			// print('<pre>');
			// 	print_r($_POST);
			// 	print('</pre>');
		    $data['id']=$id;
				$data['pre_registration'] = $getPrebookingPatient;
		    $data['_view'] = 'admin/agent_lead/pre_registration';
			$this->load->view('layouts/admin/body',$data);
		}

	}
}
//End of history controller
