<?php

/**
 * Author: Amirul Momenin
 * Desc:Patient Controller
 *
 */
class Patient extends CI_Controller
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
		$this->load->library('videosdklib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Registration_model');
		$this->load->model('Video_model');
		$this->load->library('Shorturl');
		$this->load->model('Prebooking_model');
		$this->load->model('Patient_model');
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');
		$this->load->model('Kansoft_api_model');
		$this->validExtension = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpeg'];
	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
	function detail($id = -1)
	{
		$data['patient'] 		= $this->Video_model->get_prebooking_video_detail($id);
		$data['detail_expired'] = false;

		if (strtotime(date('Y-m-d')) >= strtotime($data['patient']['created_at'] . "+30 days")) {
			$data['detail_expired'] = true;
		}

		$data['_view'] = 'patient_detail';
		$this->load->view('layouts/meeting/body', $data);
	}

	function updateAddress($id = -1)
	{
		// echo "video id: ".$_POST['video_id']; die;
		$loginUserID = $this->session->userdata('id');
		$pinCode    = html_escape($this->input->post('pin_code'));
		$country    = html_escape($this->input->post('country'));
		$state      = html_escape($this->input->post('state'));
		$city       = html_escape($this->input->post('city'));
		$tehsil     = html_escape($this->input->post('tehsil'));
		$area       = html_escape($this->input->post('area'));
		$address    = html_escape($this->input->post('address'));
		$address_verified    = html_escape($this->input->post('button_type'));
		$getPatientUrl = html_escape($this->input->post('patient_url'));
		$getContactNumber = html_escape($this->input->post('contact_number'));

		if ($address_verified == 'verified') {
			$address_verified = [
				'address_verified' => $address_verified,
			];
			$history = [
				'user_id' => 0,
				'text' => 'Address verified by patient',
				'video_id' => $_POST['video_id'],
			];
			$this->Video_model->add_history($history);
			$addressVerified = $this->Video_model->verified_video_address($id, $address_verified);
			if($addressVerified) {
				$configArr = $this->Configuration_model->get_configuration();
				if ($configArr['sms'] == 'on') {
					$setDate = date("Y-m-d"); //echo $setDate; die;
					$message="Thanks to verify & update your address. Please make the payment via clicking the link $getPatientUrl to process further. Thanks Team Hiims";
					$mobile = $getContactNumber;
					$tempId=1007207159858993781;
					$sender = 'HIIMSH';
					$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

					$smsParams = [
						'title' => 'Address verified by patient',
						'user_id' => 0,
						'text' => $message,
						'video_id' => $_POST['video_id'],
						'pre_registration_id' => $id,
					];

					$this->Video_model->add_sms_history($smsParams);
				}
			}
			$this->session->set_flashdata('success', "Thanks for verify or updating your address, so please process the payment to schedule video consultation with Hiims experts.");
			redirect('patient/detail/' . $id);
		}
		if ($pinCode) {
			$addressArray = [
				'pin_code' => $pinCode,
				'country'  => $country,
				'state'    => $state,
				'city'     => $city,
				'tehsil'   => $tehsil,
				'area_id'  => $area,
				'address'  => $address,
			];
			$history = [
				'user_id' => 0,
				'text' => 'Address Changed by patient',
				'video_id' => $_POST['video_id'],
			];
			$this->Video_model->add_history($history);
			$areaName = $this->Registration_model->get_area_name_by_id($area);

			if ($areaName) {
				$addressArray['area'] = $areaName;
			}
			$this->Video_model->update_register_appointment($id, $addressArray);
			$this->session->set_flashdata('success', "Thanks for updating your address, so please verify your Address.");
		}
		redirect('patient/detail/' . $id);
	}

	function upload_report($id = -1)
	{
		$loginUserID = $this->session->userdata('id');
		$date_app     = html_escape($this->input->post('date_app'));
		$time_slot    = html_escape($this->input->post('time_slot'));
		$video_id     = html_escape($this->input->post('video_id'));
		$getContactNumber = html_escape($this->input->post('contact_number'));
		$videoDetail = $this->Video_model->get_prebooking_video_detail($id);
		if ($date_app) {
			$patient['date_app']  = $date_app;
		}
		if (empty($_FILES['patient_report']['name'])) {

			if (!empty($time_slot)  && !empty($date_app) && $videoDetail['meeting_id']) {
				if ($videoDetail['meeting_id']) {
					// $history = [
					// 	'user_id' => 0,
					// 	'text' => 'Patient reschedule the video',
					// 	'video_id' => $video_id,
					// ];
					// $this->Video_model->add_history($history);
					$patient['time_slot']  = $time_slot;
					$baseUrl        = $this->config->item('base_url');
					$history = [
						'user_id'  => 0,
						'text'     => 'Send Video Link To Customer',
						'video_id' => $video_id,
					];
					$this->Video_model->add_history($history);
					$configArr = $this->Configuration_model->get_configuration();
					$meetingLink = $videoDetail['meeting_id'] ? $baseUrl . '/meeting/meet?meeting_id=' . $videoDetail['meeting_id'] : '';

					$shortLink   = $this->shorturl->generateShortUrl($meetingLink);
					$shortLink   = $shortLink ? $shortLink : '';
					$udih        = $videoDetail['uhid'];

					if ($configArr['sms'] == 'on') {
						$message = 'Hi ' . $videoDetail['patient'] . ', You can start your online video consultation by clicking this link ' . $shortLink . ' at ' . $time_slot . '  . Team Shuddhi';
						$mobile  = $videoDetail['contact_number'];
						$tempId  = 1007454622353904192;
						$sender  = 'SHUDHI';
						$test = $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					}
				}

				if ($videoDetail['patient_reschdule'] < 3) {
					$patient['patient_reschdule']  = $videoDetail['patient_reschdule'] + 1;
				}
			} else {
				$this->session->set_flashdata('warning', "Please wait for doctor to create meeting after that you will able to change the appointment time");
				redirect('patient/detail/' . $id);
			}
		}

		$fileaLL = [];
		if (!empty($_FILES['patient_report']['name'])) {
			$history = [
				'user_id' => 0,
				'text' => 'Patient upload their reports',
				'video_id' => $video_id,
			];
			$this->Video_model->add_history($history);
			if (!empty($videoDetail['patient_report'])  && ($videoDetail['patient_report'] != 'null')) {
				$fileaLL = json_decode($videoDetail['patient_report']);
			}
			foreach ($_FILES['patient_report']['name'] as $key => $value) {
				$_FILES['file']['name']     = time() . '-payment_reciept-' . $value;
				$_FILES['file']['type']     = $_FILES['patient_report']['type'][$key];
				$_FILES['file']['tmp_name'] = $_FILES['patient_report']['tmp_name'][$key];
				$_FILES['file']['error']    = $_FILES['patient_report']['error'][$key];
				$_FILES['file']['size']     = $_FILES['patient_report']['size'][$key];
				$config['upload_path']      = "./public/uploads/images/patient_report";
				$config['allowed_types']    = "jpg|jpeg|png|pdf";
				$config['max_size']         = 20480000;



				$this->load->library('upload', $config);
				if ($this->upload->do_upload('file')) {
					$upload_data              = $this->upload->data();
					$report_image             = "uploads/images/patient_report/" . $upload_data['file_name'];
					array_push($fileaLL, $report_image);
				}
			}
			$patient['patient_report'] = json_encode($fileaLL);
		}
		// echo "<PRE>"; print_r([$patient]);die;

		$updatePatientReport = $this->Video_model->update_video_appointment($video_id, $patient);
		if($updatePatientReport) {
			$configArr = $this->Configuration_model->get_configuration();
			if ($configArr['sms'] == 'on') {
					$message="Thanks for uploading your report, HiiMS Expert will reach you through VOPD soon.";
					$mobile = $getContactNumber;
					$tempId=1007686926690603694;
					$sender = 'HIIMSH';
					$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

					$smsParams = [
					  'title' => 'Patient upload their reports',
					  'user_id' => 0,
					  'text' => $message,
					  'video_id' => $video_id,
					  'pre_registration_id' => $id,
					];

					$this->Video_model->add_sms_history($smsParams);
			}
		}
		$this->session->set_flashdata('success', "Thanks for uploading the report, now you can schedule the video consultation with senior expert.");
		redirect('patient/detail/' . $id);
	}

	function upload_slip($id = -1)
	{
		$loginUserID = $this->session->userdata('id');
		$video_id    = html_escape($this->input->post('video_id'));
		$contactNumber = html_escape($this->input->post('contact_number'));
		$patientUrl = html_escape($this->input->post('patient_url'));

		if (!empty($_FILES['receipt_url']['name'])) {
			$_FILES['file']['name']     = time() . '-payment_reciept-' . $_FILES['receipt_url']['name'];
			$_FILES['file']['type']     = $_FILES['receipt_url']['type'];
			$_FILES['file']['tmp_name'] = $_FILES['receipt_url']['tmp_name'];
			$_FILES['file']['error']    = $_FILES['receipt_url']['error'];
			$_FILES['file']['size']     = $_FILES['receipt_url']['size'];
			$config['upload_path']      = "./public/uploads/images/payment_reciept";
			$config['allowed_types']    = "jpg|jpeg|png|pdf";
			$config['max_size']         = 20480000;

			if (!in_array($_FILES['file']['type'], $this->validExtension)) {
				$this->session->set_flashdata('error', 'In Valid file type. Valid are PDF, JPEG, PNG');
				redirect('patient/detail/' . $id);
			}

			$patient = [];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('file')) {
				$upload_data              = $this->upload->data();
				$report_image             = "uploads/images/payment_reciept/" . $upload_data['file_name'];

				$patient['receipt_url'] = $report_image;
			}
			// echo $report_image; die;
			$history = [
				'user_id' => 0,
				'text' => 'Patient upload their payment slip',
				'video_id' => $video_id,
			];
			$this->Video_model->add_history($history);
			// echo "<pre>"; print_R($patient);die;
			if (count($patient)) {
				// echo "video id: ".$video_id."<pre>"; print_R($patient);die;
				$uploadPaymentReceipt = $this->Video_model->update_video_slip($video_id, $patient);
				// echo "<pre>".print_r($uploadPaymentReceipt);
				if($uploadPaymentReceipt) {
					$configArr = $this->Configuration_model->get_configuration();
					if ($configArr['sms'] == 'on') {
							$message="Thanks for updating your Payment receipt, HiiMS expert will reach you as soon as payment will confirm";
							$mobile = $contactNumber;
							$tempId=1007752903293172041;
							$sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
							  'title' => 'Patient upload their payment slip',
							  'user_id' => 0,
							  'text' => $message,
							  'video_id' => $video_id,
							  'pre_registration_id' => $id,
							];

							$this->Video_model->add_sms_history($smsParams);
					}
					// $this->session->set_flashdata('success', "Thanks for procced the payment, upload your medical report for procced the video consultation with expert.");
					$this->session->set_flashdata('success', "Thanks for upload payment receipt, Hiims expert will reach you as soon as payment will be confirm.");
				}

			} else {
				//echo "no"; die;
			}
		}

		redirect('patient/detail/' . $id);
	}
	/**
	 * Index Page for this controller.
	 */
	public function prebooking($bookingID = -1)
	{

		$booking_id = base64_decode($bookingID);
		$videoDetail = $this->Video_model->get_prebooking_video_detail($booking_id);
		// print('<pre>');
		// print_r($videoDetail);
		// print('</pre>'); die;
		$paymentDetail = array(
			'booking_id' => $booking_id,
			'video_id' => $videoDetail['video_id'],
			'product_name' => 'Video Booking',
			'amount' => $videoDetail['Price'],
			'customer_name' => $videoDetail['patient'],
			'customer_emial' => $videoDetail['email_address'],
			'customer_mobile' => $videoDetail['contact_number'],
			'customer_address' => $videoDetail['address'] . '(' . $videoDetail['pin_code'] . '), ' . $videoDetail['area'] . ', ' . $videoDetail['tehsil'] . ', ' . $videoDetail['city'] . ', ' . $videoDetail['state'],
			'success_url' => base_url() . "patient/status",
			'fail_url' => base_url() . "patient/status",
			'cancel_url' => base_url() . "patient/status"
		);

		$data = $this->Video_model->payu__video_payment_process($paymentDetail);
		$this->load->view('payment/confirmation', $data);
	}
	public function prehimmsbooking($bookingID = -1)
	{

		$booking_id = base64_decode($bookingID);


		$videoDetail = $this->Video_model->get_pre_single_registrationby_id_($booking_id);
		// echo "<PRE>";  print_r($videoDetail);die;
		$paymentDetail = array(
			'booking_id' => $booking_id,
			'patient_id' => $videoDetail['payment_id'],
			'product_name' => 'Refer to himms Booking',
			'amount' => $videoDetail['Price'],
			'customer_name' => $videoDetail['patient'],
			'customer_emial' => $videoDetail['email_address'],
			'customer_mobile' => $videoDetail['contact_number'],
			'customer_address' => $videoDetail['address'] . '(' . $videoDetail['pin_code'] . '), ' . $videoDetail['area'] . ', ' . $videoDetail['tehsil'] . ', ' . $videoDetail['city'] . ', ' . $videoDetail['state'],
			'success_url' => base_url() . "patient/himms_status",
			'fail_url' => base_url() . "patient/himms_status",
			'cancel_url' => base_url() . "patient/himms_status"
		);

		$data = $this->Video_model->payu__refer_himms_payment_process($paymentDetail);

		$this->load->view('payment/confirmation', $data);
	}
	public function prereferbooking($bookingID = -1)
	{

		$booking_id = base64_decode($bookingID);


		$videoDetail = $this->Video_model->get_last_payment_lead_refer($booking_id);

		$paymentDetail = array(
			'booking_id' => $booking_id,
			'patient_id' => $videoDetail['payment_id'],
			'product_name' => 'Refer to himms@home Booking',
			'amount' => $videoDetail['Price'],
			'customer_name' => $videoDetail['patient'],
			'customer_emial' => $videoDetail['email_address'],
			'customer_mobile' => $videoDetail['contact_number'],
			'customer_address' => $videoDetail['address'] . '(' . $videoDetail['pin_code'] . '), ' . $videoDetail['area'] . ', ' . $videoDetail['tehsil'] . ', ' . $videoDetail['city'] . ', ' . $videoDetail['state'],
			'success_url' => base_url() . "patient/refer_status",
			'fail_url' => base_url() . "patient/refer_status",
			'cancel_url' => base_url() . "patient/refer_status"
		);

		$data = $this->Video_model->payu__refer_himmshome_payment_process($paymentDetail);


		$this->load->view('payment/confirmation', $data);
	}

	public function status()
	{
		$status = $this->input->post('status');
		if (empty($status)) {
			redirect('patint/prebooking');
		}
		$responseData = $this->input->post();

		$firstname = $this->input->post('firstname');
		$amount = $this->input->post('amount');
		$txnid = $this->input->post('txnid');
		$posted_hash = $this->input->post('hash');
		$key = $this->input->post('key');
		$productinfo = $this->input->post('productinfo');
		$email = $this->input->post('email');

		$retHashSeq = $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;

		$data['hash'] = hash("sha512", $retHashSeq);
		$data['amount'] = $amount;
		$data['txnid'] = $txnid;
		$data['posted_hash'] = $posted_hash;
		$data['status'] = $status;

		if ($status == 'success') {
			$date = date('Y-m-d');
			$paymentResponse = array('status' => 'paid', 'transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_video_patient_payment_status($txnid, $paymentResponse);
			if($patientDetails) {
				$getDataForSms = $this->Video_model->get_video_payment_data($txnid);
				$configArr = $this->Configuration_model->get_configuration();
				if ($configArr['sms'] == 'on') {
						$phoneNumber =  $this->input->post('phoneno');
						$url = $getDataForSms['payment_url'];
						$message="Thanks for the Payment for VOPD, Now you can upload your existing reports and schedule VOPD with HiiMS Expert through the link $url .";
						$mobile = $phoneNumber;
						$tempId=1007586310196186833;
						$sender = 'HIIMSH';
						$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
						  'title' => 'Payment Confirmation Online',
						  'user_id' => 0,
						  'text' => $message,
						  'video_id' => $_POST['video_id'],
						  'pre_registration_id' => $id,
						];

						$this->Video_model->add_sms_history($smsParams);
				}
			}
			$this->load->view('payment/success', $data);
		} else {
			$date = date('Y-m-d');
			$paymentResponse = array('status' => 'failed','transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_video_patient_payment_status($txnid, $paymentResponse);
			$this->load->view('payment/failure', $data);
		}
	}
	public function himms_status()
	{

		$status = $this->input->post('status');
		if (empty($status)) {
			redirect('patint/prehimmsbooking');
		}
		$responseData = $this->input->post();

		$firstname = $this->input->post('firstname');
		$amount = $this->input->post('amount');
		$txnid = $this->input->post('txnid');
		$posted_hash = $this->input->post('hash');
		$key = $this->input->post('key');
		$productinfo = $this->input->post('productinfo');
		$email = $this->input->post('email');

		$retHashSeq = $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;

		$data['hash'] = hash("sha512", $retHashSeq);
		$data['amount'] = $amount;
		$data['txnid'] = $txnid;
		$data['posted_hash'] = $posted_hash;
		$data['status'] = $status;

		if ($status == 'success') {
			$date = date('Y-m-d');
			$paymentResponse = array('payment_status' => 'paid', 'transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_pre_registration_payment_status($txnid, $paymentResponse);
			$paymentPatient = array('status' => 'paid', 'transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date, 'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')));
			$patientDetails = $this->Video_model->update_patient_payment_status($txnid, $paymentPatient);
			$this->load->view('payment/success', $data);
		} else {
			$date = date('Y-m-d');
			$paymentResponse = array('transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_pre_registration_payment_status($txnid, $paymentResponse);
			$paymentPatient = array('transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_patient_payment_status($txnid, $paymentPatient);
			$this->load->view('payment/failure', $data);
		}
	}
	public function refer_status()
	{

		$status = $this->input->post('status');
		if (empty($status)) {
			redirect('patint/prereferbooking');
		}
		$responseData = $this->input->post();

		$firstname = $this->input->post('firstname');
		$amount = $this->input->post('amount');
		$txnid = $this->input->post('txnid');
		$posted_hash = $this->input->post('hash');
		$key = $this->input->post('key');
		$productinfo = $this->input->post('productinfo');
		$email = $this->input->post('email');

		$retHashSeq = $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;

		$data['hash'] = hash("sha512", $retHashSeq);
		$data['amount'] = $amount;
		$data['txnid'] = $txnid;
		$data['posted_hash'] = $posted_hash;
		$data['status'] = $status;

		if ($status == 'success') {
			$date = date('Y-m-d');
			$paymentResponse = array('status' => 'paid', 'transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_patient_refer_himmshome_result_payment_transation_id($txnid, $paymentResponse);
			$this->load->view('payment/success', $data);
		} else {
			$date = date('Y-m-d');
			$paymentResponse = array('transaction_id' => $txnid, 'response_data' => json_encode($responseData), 'transaction_date' => $date);
			$patientDetails = $this->Video_model->update_patient_refer_himmshome_result_payment_transation_id($txnid, $paymentResponse);
			$this->load->view('payment/failure', $data);
		}
	}
	
	   function testmail(){
        $this->mailSend(['fromMail' => 'custcare@jeenasikho.com', 'fromName' => 'Customer',
            //'toMail' => 'mmb@jeenasikho.co.in',
            'toMail' => 'pankaj.php@jeenasikho.com',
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
            $mail->Username   = 'hiims.reporting@jeenasikho.com';
            $mail->Password   = 'H!!ms@8888';
            $mail->SMTPSecure = false;
            $mail->Port       = 25;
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

}
//End of Follow up Patient controller
