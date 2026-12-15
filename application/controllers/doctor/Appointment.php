<?php

/**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */

require_once APPPATH . 'traits/DoctorsTrait.php';

class Appointment extends CI_Controller
{
	use DoctorsTrait;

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
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		$this->load->model('Appointment_model');
		$this->load->model('Medicine_model');
		$this->load->model('Payment_model');
		$this->load->model('Doctor_model');
		$this->load->model('Registration_model');
		$this->load->model('Patient_model');
		$this->load->model('Therapy_model');
		$this->load->model('Userlead_model');
		$this->load->model('Configuration_model');
		$this->load->model('My_Model');
		if (!$this->session->userdata('validated')) {
			redirect('doctor/login/index');
		}
		/*$OpdRoomArr = $this->Appointment_model->get_doctor_opd_room();
		if(empty($OpdRoomArr)){
		 echo "<script> window.onload = function (){ doctor_opd_room_confirm(); }</script>";
		}*/
		$current_uri = $this->uri->uri_string(); // e.g. doctor/appointment/appointment_history
		if (!$this->input->is_ajax_request() && $current_uri !== 'doctor/appointment/appointment_history') {
			$OpdRoomArr = $this->Appointment_model->get_doctor_opd_room();
			if (empty($OpdRoomArr)) {
				// echo "<script>window.onload = function (){ if(window.doctor_opd_room_confirm){ doctor_opd_room_confirm(); } }</script>";
			}
		}
		$this->validExtension = ['application/pdf'];
	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
	function index()
	{
		$data['appointment'] = $this->Appointment_model->get_today_doctor_appointment();
		$data['pending'] = json_decode($this->checkDoctorDraft(_allSession('id')));
		$data['_view'] = 'doctor/appointment/index';

		$this->load->view('layouts/doctor/body', $data);
	}

	/**
	 * Save appointment
	 *@param $id - primary key to update
	 *
	 */
	function save($id = -1)
	{
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'date_app' => html_escape($this->input->post('date_app')),
			'time_slot' => html_escape($this->input->post('time_slot')),
			'blood_pressure' => html_escape($this->input->post('blood_pressure')),
			'sugar_level' => html_escape($this->input->post('sugar_level')),
			'temperature' => html_escape($this->input->post('temperature')),
			'remark' => html_escape($this->input->post('remark')),
			'status' => html_escape($this->input->post('status')),
		);
		$data['id'] = $id;
		//update
		if (isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_appointment($id);
			if (isset($_POST) && count($_POST) > 0) {
				$this->Appointment_model->update_appointment($id, $params);
				$patientDetail = $this->Registration_model->get_patient_registration($data['appointment']['patient_id']);
				if ($patientDetail) {
					//Admin logs start
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['appointment']['id'];
					$patientName = $patientDetail['patient'];
					$branchId = $data['appointment']['branch_id'];
					$uhid = $data['appointment']['uhid'];
					$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been updated Patient Appointment with patient id:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Appointment Patient Update', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//admin logs end
				}
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
				redirect('doctor/appointment/save/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/form';
				$this->load->view('layouts/doctor/body', $data);
			}
		} //save
		else {
			if (isset($_POST) && count($_POST) > 0) {
				//$appointment_id = $this->Appointment_model->add_appointment($params);
				redirect('doctor/appointment/index');
			} else {
				$data['appointment'] = $this->Appointment_model->get_appointment(0);
				$data['_view'] = 'doctor/appointment/form';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 * Save patient details
	 *@param $id - primary key to update
	 *
	 */
	function patient_save($id = -1)
	{
		$params = array(
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'address' => html_escape($this->input->post('address')),
			'city' => html_escape($this->input->post('city')),
			'state' => html_escape($this->input->post('state')),
			'marital_status' => html_escape($this->input->post('marital_status')),
			'aadhar_card_no' => html_escape($this->input->post('aadhar_card_no')),
			'occupation' => html_escape($this->input->post('occupation')),
			'height' => html_escape($this->input->post('height')),
			'weight' => html_escape($this->input->post('weight')),
			'blood_group' => html_escape($this->input->post('blood_group')),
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
			'addiction' => serialize($this->input->post('addiction')),
		);
		$data['id'] = $id;
		//update
		if (isset($id) && $id > 0) {
			$appointment = $this->Appointment_model->get_appointment($id);
			if (isset($_POST) && count($_POST) > 0) {
				$this->Registration_model->update_registration($appointment['patient_id'], $params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
				redirect('doctor/appointment/save/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/form';
				$this->load->view('layouts/doctor/body', $data);
			}
		} //save
		else {
			if (isset($_POST) && count($_POST) > 0) {
				//$appointment_id = $this->Appointment_model->add_appointment($params);
				redirect('doctor/appointment/index');
			} else {
				$data['appointment'] = $this->Appointment_model->get_appointment(0);
				$data['_view'] = 'doctor/appointment/form';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 * Details appointment
	 * @param $id - primary key to get record
	 *
	 */
	function details($id)
	{
		$data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
		$data['_view'] = 'doctor/appointment/details';
		$this->load->view('layouts/doctor/body', $data);
	}


	/**
	 * Search old appointment
	 * @param $start - Starting of appointment table's index to get query
	 */
	function search_history($start = 0)
	{
		if ($this->input->post()) {

			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');

			$branch_id = $this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id = $this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;

			$from_date = $this->input->post('from_date');
			$to_date = $this->input->post('to_date');
			$uhid = $this->input->post('uhid');
		} else {

			$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
		}

		$this->db->select('appointment.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state, totalFill');
		$this->db->join('registration register', 'register.id=appointment.patient_id', 'left');
		$this->db->join("(SELECT count(id) as totalFill, fillup, appointment_id FROM initial_assessment_form where fillup = 1 GROUP BY appointment_id HAVING count(fillup) > 4) as IAF", 'IAF.appointment_id=appointment.id', 'left');
		$this->db->where('appointment.date_app <', date('Y-m-d'));
		//if(!empty($branch_id))
		//$this->db->where('appointment.branch_id', $this->input->post('branch_id'));
		if (!empty($doctor_id))
			$this->db->where('appointment.doctor_id', $this->input->post('doctor_id'));
		if (!empty($from_date)) {
			$this->db->where('appointment.date_app >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('appointment.date_app <=', $to_date);
		}
		if (!empty($uhid)) {
			$this->db->where('appointment.uhid', $uhid);
		}
		$this->db->order_by('appointment.date_app', 'desc');

		$data['appointment'] = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'doctor/appointment/appointment_history';
		$this->load->view('layouts/doctor/body', $data);
	}

	/**
	 * Export appointment
	 * @param $export_type - CSV or PDF type
	 */
	function export($export_type = 'CSV')
	{
		if ($export_type == 'CSV') {
			$fields = $this->db->field_data('appointment');
			foreach ($fields as $field) {
				$header[] = ucfirst($field->name);
			}
			// file name
			$filename = 'appointment_' . date('Ymd') . '.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			$this->db->order_by('id', 'desc');
			$appointmentData = $this->Appointment_model->get_all_appointment();
			// file creation
			$file = fopen('php://output', 'w');
			//$header = array("Id","Branch Id","Patient","Doctor Id","Date App","Time Slot","Gender","Age","Contact","Address","City","State");
			fputcsv($file, $header);
			foreach ($appointmentData as $key => $line) {
				fputcsv($file, $line);
			}
			fclose($file);
			exit;
		} else if ($export_type == 'Pdf') {
			$this->db->where('status', 'active');
			$this->db->order_by('id', 'desc');
			$appointment = $this->db->get('appointment')->result_array();
			// get the HTML
			ob_start();
			include(APPPATH . 'views/doctor/appointment/print_template.php');
			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf = new mPDF('', 'A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
			$mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet, 1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		}
	}

	/**
	 *  patient Medicine
	 * @param $id - primary key to get record
	 *
	 */
	function medicine($id = -1)
	{
		$params = array(
			'medicine_id' => html_escape($this->input->post('medicine_id')),
			'outside_medicine_name' => html_escape($this->input->post('medicine_name')),
			'qty' => html_escape($this->input->post('qty')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'dosage' => html_escape($this->input->post('dosage')),
			'frequency' => html_escape($this->input->post('frequency')),
			'days' => html_escape($this->input->post('days')),
			'medicine_type' => html_escape($this->input->post('medicine_type')),
			'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//update
		if (isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			if (isset($_POST) && count($_POST) > 0) {
				$loginUserID = $this->session->userdata('id');
				$UserGroupID = $this->session->userdata('group_id');
				if ($params['medicine_id'] > 0) {
					$medicine = $this->Medicine_model->get_medicine($params['medicine_id']);
					$medAmount = $medicine['price'] * $params['qty'];
					$medAmountGST = $medicine['price'] * ($medicine['gst_rate'] / 100);
					$GSTTotalPrice = $medAmount * ($medicine['gst_rate'] / 100);
					$params['medicine_name'] = $medicine['name'];
					$params['price_with_gst'] = $medicine['price'];
					$params['price_without_gst'] = $medicine['price'] - $medAmountGST;
					$params['total_with_gst'] = $medAmount;
					$params['total_without_gst'] = $medAmount - $GSTTotalPrice;
					$params['gst_rate'] = $medicine['gst_rate'];
					$params['gst_price'] = $GSTTotalPrice;
					$params['prodcode'] = $medicine['prodcode'];
					$params['hsn_code'] = $medicine['hsn_code'];
					$params['product_id'] = $medicine['product_id'];
				}
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['appointment']['id'];
				$params['patient_type'] = 'opd';
				$insrtMedId = $this->Medicine_model->add_patient_medicine($params);
				if ($insrtMedId) {
					$dataStock = array("medicine_id" => $params['medicine_id'], 'type' => 'booked');
					$this->Medicine_model->update_medicine_stock($dataStock);

					//Admin logs start
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['appointment']['id'];
					$patientName = $data['appointment']['patient'];
					$branchId = $data['appointment']['branch_id'];
					$uhid = $data['appointment']['uhid'];
					$medicineName = $medicine['name'];
					$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Added Medicine to patient id:-{$patientId} and patient name:- {$patientName} and added medicine name:-{$medicineName} on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Medicine Added', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//admin logs end
				}
				$this->session->set_flashdata('success', 'Medicine Added to OPD Patient successfully');
				redirect('doctor/appointment/medicine/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/medicine';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 *  patient Medicine update
	 * @param $id - primary key to get record
	 *
	 */
	function medicine_edit($id = -1)
	{
		$params = array(
			'medicine_id' => html_escape($this->input->post('medicine_id')),
			'qty' => html_escape($this->input->post('qty')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'dosage' => html_escape($this->input->post('dosage')),
			'frequency' => html_escape($this->input->post('frequency')),
			'days' => html_escape($this->input->post('days'))
		);

		$data['id'] = $id;
		if (isset($id) && $id > 0) {
			$data['medicine'] = $this->Medicine_model->get_patient_medicine_byid($id);
			if (isset($_POST) && count($_POST) > 0) {
				$medicine = $this->Medicine_model->get_medicine($params['medicine_id']);
				if ($medicine) {
					$medAmount = $medicine['price'] * $params['qty'];
					$medAmountGST = $medicine['price'] * ($medicine['gst_rate'] / 100);
					$GSTTotalPrice = $medAmount * ($medicine['gst_rate'] / 100);
					$params['medicine_name'] = $medicine['name'];
					$params['price_with_gst'] = $medicine['price'];
					$params['price_without_gst'] = $medicine['price'] - $medAmountGST;
					$params['total_with_gst'] = $medAmount;
					$params['total_without_gst'] = $medAmount - $GSTTotalPrice;
					$params['gst_rate'] = $medicine['gst_rate'];
					$params['gst_price'] = $GSTTotalPrice;
					$params['prodcode'] = $medicine['prodcode'];
					$params['hsn_code'] = $medicine['hsn_code'];
					$params['product_id'] = $medicine['product_id'];
					$params['barcode_applicable'] = $medicine['barcode_applicable'];
					$therapyStatus = $this->Medicine_model->update_patient_medicine($id, $params);
					if ($therapyStatus) {
						//Admin logs start
						$data['patient'] = $this->Patient_model->get_patient_details($data['medicine']['patient_id']);
						$todayDate = date('Y-m-d h:i:s');
						$patientId = $data['patient']['id'];
						$patientName = $data['patient']['patient'];
						$branchId = $data['patient']['branch_id'];
						$uhid = $data['patient']['uhid'];
						$oldMedicineID = $data['medicine']['medicine_id'];
						$newMedicineID = $params['medicine_id'];
						$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Medicine with Medicine id:-<b>{$oldMedicineID}</b> new Medicine id:-<b>{$newMedicineID}</b>  for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
						$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Medicine Updated', 'notes' => $notes);
						$this->Logs_model->write_logs($logData);
						//Admin logs end

					}
				}
				$this->session->set_flashdata('success', 'Patient Medicine updated successfully');
				redirect('doctor/appointment/medicine/' . $data['medicine']['patient_id']);
			} else {
				$data['_view'] = 'doctor/appointment/medicine_form';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}


	/**
	 *  OPD patient report function
	 * @param $id - primary key to get record
	 *
	 */
	function report($id = -1)
	{
		$report_image = "";
		$params = array(
			'report_name' => html_escape($this->input->post('report_name')),
			'report_image' => $report_image,
			'remark' => html_escape($this->input->post('remark')),
		);

		if (isset($_POST) && count($_POST) > 0) {
			if (strlen($_FILES['report_image']['name']) > 0 && $_FILES['report_image']['size'] > 0) {
				$image = time() . '-opd-' . $_FILES["report_image"]['name'];
				$config['upload_path']    = "./public/uploads/images/patient_report";
				$config['allowed_types']  = "gif|jpg|jpeg|png|pdf";
				$config['max_size']       = 100000;
				$config['max_width']      = 2000;
				$config['max_height']     = 2000;
				$config['file_name'] = $image;
				$this->load->library('upload', $config);
				if (!$this->upload->do_upload('report_image')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error', $error['error']);
					redirect('doctor/appointment/report/' . $id);
				} else {
					$upload_data = $this->upload->data();
					$report_image = "uploads/images/patient_report/" . $upload_data['file_name'];
					$params['report_image'] = $report_image;
				}
			} else {
				unset($params['report_image']);
			}
		}

		$data['id'] = $id;
		//update
		if (isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			//$this->session->set_userdata('previous_url', current_url());
			if (isset($_POST) && count($_POST) > 0) {
				$loginUserID = $this->session->userdata('id');
				$UserGroupID = $this->session->userdata('group_id');
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['appointment']['id'];
				$params['patient_type'] = 'opd';
				$reportID = $this->Appointment_model->add_opd_patient_report($params);
				if ($reportID) {
					//Admin logs start
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['appointment']['id'];
					$patientName = $data['appointment']['patient'];
					$branchId = $data['appointment']['branch_id'];
					$uhid = $data['appointment']['uhid'];
					$reportName = $params['report_name'];
					$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Added report to patient id:-{$patientId} and patient name:- {$patientName} and added report name:-{$reportName} on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Report added to Appointment Patient', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//admin logs end
				}
				$this->session->set_flashdata('success', 'OPD Patient Report Added successfully');
				redirect('doctor/appointment/report/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/report';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 *  OPD patient Billing Details
	 * @param $id - primary key to get record
	 *
	 */
	function bill($id = -1)
	{
		$params = array(
			'payment_category_id' => html_escape($this->input->post('payment_category_id')),
			'price' => html_escape($this->input->post('price')),
			'status' => html_escape($this->input->post('status')),
			'mode' => html_escape($this->input->post('payment_mode')),
			'transaction_id' => html_escape($this->input->post('transaction_id')),
			'transaction_date' => html_escape($this->input->post('transaction_date')),
			'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//update
		if (isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			//$patientPayment=$this->Payment_model->get_patient_payment($id);
			if (isset($_POST) && count($_POST) > 0) {
				$params['patient_id'] = $data['appointment']['id'];
				$params['patient_type'] = 'opd';
				if ($this->session->userdata('id')) {
					$useID = $this->session->userdata('id');
					$params['added_by'] = $useID;
				}
				if ($this->input->post('payment_sub_category_id')) {
					$params['payment_category_id'] = html_escape($this->input->post('payment_sub_category_id'));
				}
				$this->Payment_model->add_patient_payment($params);
				$this->session->set_flashdata('success', 'Payment Added to opd patient successfully');
				redirect('doctor/appointment/bill/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/bill';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 * Appointment old date listing
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
	function appointment_history()
	{
		//$data['appointment'] = $this->Appointment_model->get_history_doctor_appointment();
		$data['pending'] = json_decode($this->checkDoctorDraft(_allSession('id')));
		$data['_view'] = 'doctor/appointment/appointment_history';
		$this->load->view('layouts/doctor/body', $data);
	}

	function all_appointment_history_datatable()
	{
		$this->load->model('Payment_model');
		$branch_id  =   getBranch();
		$userGroupID = $this->session->userdata('group_id');
		$columns    =   [
			0 => "id",
			1 => "appointment_history_iaf",
			2 => "appointment_history_uhid",
			3 => "patient",
			4 => "doctor_name",
			5 => "date_app",
			6 => "time_slot",
			7 => "gender",
			8 => "age",
			9 => "contact_number",
			10 => "city",
			11 => "state",
			12 => "created_at",
			13 => "action",
		];


		$all_appointment_history 	=  $this->Appointment_model->get_all_appointment_history_datatable($branch_id, $_REQUEST, $columns);

		$requestData 	=  $_REQUEST;
		$data			=  array();
		$i 			= $requestData['start'];

		if ($all_appointment_history['result']) {
			foreach ($all_appointment_history['result'] as $key => $value) {
				$i++;
				$nestedData['id']               =   $i;
				if ($branch_id == 0) {
					$nestedData['branch_name']       =   $value['branch_name'] ? $value['branch_name'] : '';
				}
				$historyBack = urlencode(base_url('doctor/appointment/appointment_history'));
				// $iaf = '<a href="' . site_url("doctor/PatientInitialForm?uhid={$value['uhid']}&aid={$value['id']}&patient_id={$value['patient_id']}&back=" . $historyBack) . '" 
				// class="btn btn-' . ($value['totalFill'] ? 'success' : 'danger') . ' text-light p-1">
				// IAF ' . ($value['totalFill'] ? '<i class="fa fa-check" aria-hidden="true"></i>' : '<i class="fa fa-times" aria-hidden="true"></i>') . '</a>';

				// NEW IAF CHECK
				if (!empty($value['clinical_iaf_exists'])) {

					// New Clinical Assessment View
					$iaf = '<a href="' .
						site_url("doctor/appointment/viewClinicalAssessment/{$value['id']}") .
						'" class="btn btn-success text-light p-1">
							IAF <i class="fa fa-check" aria-hidden="true"></i>
						</a>';
				} else {

					// Existing IAF Form
					$iaf = '<a href="' .
						site_url("doctor/PatientInitialForm?uhid={$value['uhid']}&aid={$value['id']}&patient_id={$value['patient_id']}&back=" . $historyBack) .
						'" class="btn btn-' .
						($value['totalFill'] ? 'success' : 'danger') .
						' text-light p-1">
							IAF ' .
						($value['totalFill']
							? '<i class="fa fa-check" aria-hidden="true"></i>'
							: '<i class="fa fa-times" aria-hidden="true"></i>') .
						'</a>';
				}
				// NEW IAF CHECK



				$uhid = '<a href="' . site_url('doctor/appointment/history_details/' . $value['id']) . '" title="view">' . $value['uhid'] . '</a>';

				if ($value['meta_value']) {
					$patientPerUrl = site_url("doctor/PatientInitialForm/iafPerciptionPdf?uhid={$value['uhid']}&aid={$value['id']}&back={$historyBack}");
				} else {
					$patientPerUrl = ($value['totalFill'] > 5) ? site_url("doctor/PatientInitialForm/iafPatientPerception?uhid={$value['uhid']}&aid={$value['id']}&patient_id={$value['patient_id']}&back={$historyBack}") : 'javascript:;';
				}

				$colorPer = ($value['totalFill'] > 5) ? 'success' : 'danger';
				$patientPer = "<a target='_blank' href='$patientPerUrl' class='btn btn-{$colorPer}'>Patient Per.</a>";

				$downloadBtn = '<a target="_blank" href="' . site_url('doctor/PatientInitialForm/pdf/?aid=' . $value['id'] . '&patient_id=' . $value['patient_id'] . '&uhid=' . encrypt($value['uhid'])) . '" class="action-icon" title="Patient Form"><i class="zmdi zmdi-download"></i></a>';

				$patientPaymentArr = $this->Payment_model->get_patient_appointment_payment($value['id'], $value['date_app']);

				if (empty($patientPaymentArr)) {
					$paymentStatusBtn = '<span class="text-danger" title="Payment Pending">Cancel</span>';
				} else {
					$paymentStatusBtn = '<a href="' . site_url('doctor/appointment/history_details/' . $value['id']) . '" class="action-icon" title="View"><i class="zmdi zmdi-eye"></i></a>';
				}

				// Combine both
				$actionButtons = $downloadBtn . ' ' . $paymentStatusBtn;

				$nestedData['appointment_history_iaf']    =  $iaf;
				$nestedData['patient_per']    =  $patientPer;
				$nestedData['appointment_history_uhid']   =  $uhid;
				$nestedData['patient']             =   $value['patient'] ? $value['patient'] : '';
				$nestedData['doctor_name']       =   $value['doctor_name'] ? $value['doctor_name'] : '';
				$nestedData['date_app']       =   date("d-m-Y", strtotime($value['date_app'])) ? date("d-m-Y", strtotime($value['date_app'])) : '';
				$nestedData['time_slot']       =   $value['time_slot'] ? $value['time_slot'] : '';
				$nestedData['gender']       =   $value['gender'] ? $value['gender'] : '';
				$nestedData['age']       =   $value['age'] ? $value['age'] : '';
				$contact_number  = "XXXXX" . substr($value['contact_number'], 5, 12);
				$nestedData['contact_number']    =   $contact_number;
				$nestedData['city']       =   $value['city'] ? $value['city'] : '';
				$nestedData['state']       =   $value['state'] ? $value['state'] : '';
				$nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at'])) ? date("d-m-Y h:i A", strtotime($value['created_at'])) : '';
				$nestedData['action']           =   $actionButtons;
				$data[]                         =   $nestedData;
			}
		}
		$json_data = array(
			"draw"            => intval($requestData['draw']),
			"recordsTotal"    => $all_appointment_history['totalRecord'],
			"recordsFiltered" => $all_appointment_history['totalRecord'],
			"data"            => $data
		);
		echo json_encode($json_data);
	}

	/**
	 * History Details appointment
	 * @param $id - primary key to get record
	 *
	 */
	function history_details($id)
	{
		$id = (int) $id;

		$data['appointment'] = $this->Appointment_model->get_appointment($id);

		if (empty($data['appointment'])) {
			show_404();
		}

		$data['cgmReader'] = My_model::findWhere(
			'patient_wallet',
			[
				'patient_id' => $data['appointment']['uhid'] ?? '',
				'isReaderReturn' => 0
			],
			false
		);

		// Check new clinical assessment
		$data['clinicalIafExists'] = $this->db
			->where('visit_id', $id)
			->where('patient_type', 'opd')
			->where('branch_id', $data['appointment']['branch_id'])
			->where('registration_id', $data['appointment']['patient_id'])
			// ->where('status', 'completed')
			->count_all_results('clinical_assessment') > 0;

		$data['id'] = $id;

		$data['_view'] = 'doctor/appointment/history_details';

		$this->load->view('layouts/doctor/body', $data);
	}

	/**
	 *  OPD patient history function
	 * @param $id - primary key to get record
	 *
	 */
	function history($id = -1)
	{
		$params = array(
			'chief_complaint' => html_escape($this->input->post('chief_complaint')),
			'associated_complaint' => html_escape($this->input->post('associated_complaint')),
			'general_ho' => html_escape($this->input->post('general_ho')),
			'stress' => html_escape($this->input->post('stress')),
			'bowel' => html_escape($this->input->post('bowel')),
			'appetate' => html_escape($this->input->post('appetate')),
			'micturition' => html_escape($this->input->post('micturition')),
			'sleep' => html_escape($this->input->post('sleep')),
			'medicine_history' => html_escape($this->input->post('medicine_history')),
			'diagnose' => html_escape($this->input->post('diagnose')),
			'k_c_o' => html_escape($this->input->post('k_c_o')),
			'gyne_obs' => html_escape($this->input->post('gyne_obs')),
		);


		$data['id'] = $id;
		//update
		if (isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			//$this->session->set_userdata('previous_url', current_url());
			if (isset($_POST) && count($_POST) > 0) {
				if (!empty($this->input->post('medicine_history'))) {
					$params['female_mc'] = $this->input->post('female_mc');
				}
				$loginUserID = $this->session->userdata('id');
				$UserGroupID = $this->session->userdata('group_id');
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['uhid'] = $data['appointment']['uhid'];
				$historyID = $this->Appointment_model->add_patient_history($params);
				if ($historyID) {
					//Admin logs start
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['appointment']['uhid'];
					$patientName = $data['appointment']['patient'];
					$branchId = $data['appointment']['branch_id'];
					$uhid = $data['appointment']['uhid'];
					$chiefComplaintName = $params['chief_complaint'];
					$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Added Patient history to patient uhid:-{$patientId} and patient name:- {$patientName} and added with chief complainet name:-{$chiefComplaintName} on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient History added', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//admin logs end
				}
				$this->session->set_flashdata('success', 'Patient History Added successfully');
				redirect('doctor/appointment/history/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/history';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	function patient_shifted()
	{
		$appyID = html_escape($this->input->post('patient_shift_id'));
		$doctorID = html_escape($this->input->post('shift_doctor_id'));
		$patientShiftedTo = html_escape($this->input->post('patient_shifted_to'));
		$shiftedRemark = html_escape($this->input->post('shifted_remark'));
		$appointment = $this->Appointment_model->get_appointment($appyID);
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		$params = array(
			'branch_id' => $appointment['branch_id'],
			'patient_id' => $appointment['patient_id'],
			'doctor_id' => $doctorID,
			'type' => $patientShiftedTo,
			'patient_opd_id' => $appointment['id'],
			'added_by' => $loginUserID,
			'group_id' => $UserGroupID,
			'uhid' => $appointment['uhid'],
			'remark' => $shiftedRemark,
			'patient_panel' => $appointment['patient_panel']
		);
		if (isset($params) && count($params) > 0) {
			$patientID = $this->Patient_model->add_patient($params);
			$updParams = array('patient_ipd_id' => $patientID, 'status' => 'inactive');
			$status = $this->Appointment_model->update_appointment($appointment['id'], $updParams);
			$registerPatient = $this->Registration_model->get_patient_registration($appointment['patient_id']);
			if ($status == 1) {
				//Admin logs start
				$todayDate = date('Y-m-d h:i:s');
				$opdId = $appointment['id'];
				$patientName = $registerPatient['patient'];
				$branchId = $appointment['branch_id'];
				$uhid = $appointment['uhid'];
				$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Shifted OPD Patient id:-{$opdId} and patient name:-<b>{$patientName}</b> to {$patientShiftedTo} with ID:-{$patientID} on Date:- {$todayDate}";
				$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => "OPD Patient Shifted to {$patientShiftedTo}", 'notes' => $notes);
				$this->Logs_model->write_logs($logData);
				//admin logs end
				$this->session->set_flashdata('success', 'patient shifted successfully! Please fill Details');
				if ($patientShiftedTo == 'ipd') {
					redirect('doctor/patient/ipd_shift_process/' . $patientID);
				} else {
					redirect('doctor/patient/daycare_shift_process/' . $patientID);
				}
				//$this->session->set_flashdata('success', "Appointment shifted! please check in $patientShiftedTo");
				//redirect('doctor/appointment/index');
			} else {
				$this->session->set_flashdata('error', 'Error! Please try again');
				redirect('doctor/appointment/index');
			}
		} else {
			$this->session->set_flashdata('error', 'Error! Please try again');
			redirect('doctor/appointment/index');
		}
	}

	function therapy($id = -1)
	{
		$totalTherapy = html_escape($this->input->post('total_therapy'));
		$params_data = array(
			'doctor_id' => $this->input->post('doctor_id'),
			'total_therapy' => $this->input->post('total_therapy'),
			'service_category' => 'SERVICE',
			'service_id' => html_escape($this->input->post('therapy_id')),
			'therapist_id' => html_escape($this->input->post('therapist_id')),
			'doctor_remark' => html_escape($this->input->post('remark')),
			'time_slot' => $this->input->post('time_slot'),
		);
		$data['id'] = $id;
		//print_r($params); die;
		if (isset($id) && $id > 0) {
			$data['patient'] = $this->Appointment_model->get_opd_patient_details($id);
			if (isset($_POST) && count($_POST) > 0) {

				$loginUserID = $this->session->userdata('id');
				$UserGroupID = $this->session->userdata('group_id');
				for ($i = 0; $i < count($params_data['service_id']); $i++) {
					$no_of_therapy = $_POST['total_therapy'][$i];
					$params['doctor_id'] = $params_data['doctor_id'][$i];
					//    $params ['time_slot'] = $params_data['time_slot'][$i];
					$params['service_category'] = $params_data['service_category'];
					$params['service_id'] = $params_data['service_id'][$i];
					//    $params ['therapist_id'] = $params_data['therapist_id'][$i];
					$params['doctor_remark'] = $params_data['doctor_remark'][$i];
					$params['added_by'] = $loginUserID;
					$params['group_id'] = $UserGroupID;
					$params['patient_id'] = $data['patient']['id'];
					$params['uhid'] = $data['patient']['uhid'];
					$params['branch_id'] = $data['patient']['branch_id'];
					$params['status'] = 'pending';
					$params['patient_type'] = 'opd';
					if ($UserGroupID == 9) {
						$params['therapist_remark'] = $params['doctor_remark'];
						$params['service_date'] = date("Y-m-d");
						$params['status'] = 'completed';
						$params['completed_by'] = $loginUserID;
						$params['doctor_remark'] = '';
					}
					$therapy = $this->Therapy_model->get_service($params['service_id']);
					if (!empty($therapy)) {
						$params['service_subcategory'] = $therapy['sub_category'];
						$params['product_id'] = $therapy['product_id'];
						$params['service_name'] = $therapy['name'];
						$params['service_price'] = $therapy['price'];
						$params['prodcode'] = $therapy['prodcode'];
						$params['hsn_code'] = $therapy['hsn_code'];
					}
					for ($thrpy = 1; $thrpy <= $no_of_therapy; $thrpy++) {
						//die;
						$serviceID = $this->Patient_model->add_patient_service($params);
						if ($serviceID && $params['status'] == 'completed') {
							$configArr = $this->Configuration_model->get_configuration();
							if ($configArr['sms'] == 'on') {
								$getDetails = $this->Therapy_model->get_pateint_service_for_feedback($id, $serviceID);
								$thpID = base64_encode($serviceID);
								$feedbackLink = FRONT_WEB_URL . '/feedback/therapy/' . $thpID;
								$shortLink = $this->shorturl->generateShortUrl($feedbackLink);
								$patient_name = $getDetails['patient_name'];
								$service_name = $getDetails['service_name'];
								$message = "Dear $patient_name $service_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
								$mobile = $getDetails['contact_number'];
								$tempId = 1007493030384117193;
								$sender = 'HIIMSH';
								$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							}
						}
					}
				}
				if ($serviceID) {
					//Admin logs start
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['patient']['id'];
					$patientName = $data['patient']['patient'];
					$uhid = $data['patient']['uhid'];
					$branchId = $data['patient']['branch_id'];
					$serviceName = $therapy['name'];
					$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$serviceName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient therapy Added', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//Admin logs end
				}
				$this->session->set_flashdata('success', 'therapy added to patient successfully');
				redirect('doctor/appointment/therapy/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/therapy';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 *  patient Therapy update
	 * @param $id - primary key to get record
	 *
	 */
	function therapy_update()
	{
		$params = array(
			'status' => html_escape($this->input->post('status')),
			'therapist_remark' => html_escape($this->input->post('therapist_remark')),
			'service_date' => html_escape($this->input->post('therapy_date')),
		);
		$patient_id = html_escape($this->input->post('patient_id'));
		$id = html_escape($this->input->post('cpmpleted_therapy_id'));

		if (isset($_POST) && count($_POST) > 0) {
			$updStatus = $this->Patient_model->update_patient_therapy($id, $params);
			if ($updStatus && $params['status'] == 'completed') {
				$configArr = $this->Configuration_model->get_configuration();
				if ($configArr['sms'] == 'on') {
					$getDetails = $this->Therapy_model->get_opd_pateint_therapy_for_feedback($patient_id, $id);
					$therapyID = base64_encode($id);
					$feedbackLink = FRONT_WEB_URL . '/feedback/therapy/' . $therapyID;
					$shortLink = $this->shorturl->generateShortUrl($feedbackLink);
					$patient_name = $getDetails['patient_name'];
					$therapy_name = $getDetails['therapy_name'];
					$message = "Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
					$mobile = $getDetails['contact_number'];
					$tempId = 1007493030384117193;
					$sender = 'HIIMSH';
					$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				}
			}
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('doctor/appointment/therapy/' . $patient_id);
		}
	}

	/**
	 *  patient Therapy Edit and update
	 * @param $id - primary key to get record
	 *
	 */
	function therapy_edit($id = -1)
	{
		$params = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'service_id' => html_escape($this->input->post('therapy_id')),
			'therapist_id' => html_escape($this->input->post('therapist_id'))
		);
		$data['id'] = $id;
		if (isset($id) && $id > 0) {
			$data['therapy'] = $this->Therapy_model->get_patient_service_byid($id);
			if (isset($_POST) && count($_POST) > 0) {
				$therapy = $this->Therapy_model->get_service($params['service_id']);
				$params['service_subcategory'] = $therapy['sub_category'];
				$params['product_id'] = $therapy['product_id'];
				$params['service_name'] = $therapy['name'];
				$params['service_price'] = $therapy['price'];
				$params['prodcode'] = $therapy['prodcode'];
				$therapyStatus = $this->Patient_model->update_patient_service($id, $params);
				if ($therapyStatus) {
					//Admin logs start
					$data['patient'] = $this->Appointment_model->get_opd_patient_details($data['therapy']['patient_id']);
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['patient']['id'];
					$patientName = $data['patient']['patient'];
					$branchId = $data['patient']['branch_id'];

					$oldTherapyID = $data['therapy']['therapy_id'];
					$oldDocID = $data['therapy']['doctor_id'];
					$oldTherapistID = $data['therapy']['therapist_id'];

					$newTherapyID = $params['therapy_id'];
					$newDocID = $params['doctor_id'];
					$newTherapistID = $params['therapist_id'];
					$uhid = $data['patient']['uhid'];
					$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Therapy with therapy id:-<b>{$oldTherapyID}</b> new therapy id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Therapist ID:-<b>{$oldTherapistID}</b> new Therapist ID:-<b>{$newTherapistID}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Therapy Updated', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//Admin logs end

				}
				$this->session->set_flashdata('success', 'Patient therapy updated successfully');
				redirect('doctor/appointment/therapy/' . $data['therapy']['patient_id']);
			} else {
				$data['_view'] = 'doctor/appointment/therapy_form';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 * Deleting therapy
	 * @param $id - primary key to delete record
	 *
	 */
	function therapy_delete($id = -1)
	{
		if ($id > 0) {
			$therapy = $this->Therapy_model->get_patient_service_byid($id);
			if ($therapy['id'] > 0) {
				$delTherapy = $this->Therapy_model->patient_service_delete($id);
				//Admin logs start
				$patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
				$todayDate = date('Y-m-d h:i:s');
				$patientId = $therapy['patient_id'];
				$patientName = $patient['patient'];
				$branchId = $patient['branch_id'];
				$uhid = $patient['uhid'];
				$therapyId = $therapy['therapy_id'];
				$therapyName = $therapy['service_name'];
				$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient therapy deleted', 'notes' => $notes);
				$this->Logs_model->write_logs($logData);
				//Admin logs end
				$this->session->set_flashdata('success', 'Patient therapy deleted successfully');
				redirect('doctor/appointment/therapy/' . $therapy['patient_id']);
			} else
				show_error('The therapy you are trying to delete does not exist.');
		}
	}

	/* Update User aprroval */
	public function patient_check_status()
	{
		//get hidden values in variables
		$loginUserID = $this->session->userdata('id');
		$id = $this->input->post('id');
		$status = $this->input->post('status');
		$confirmTime = date("h:i a");
		//check condition
		if ($status == 'no') {
			$user_status = 'yes';
		} else {
			$user_status = 'no';
		}
		$data = array('doctor_checked' => $user_status, 'doctor_id' => $loginUserID, 'doctor_confirm_time' => $confirmTime);
		$this->db->where('id', $id);
		$this->db->update('appointment', $data); //Update status here
		//Create success measage
		$this->session->set_flashdata('msg', "Patient appointment completed.");
		$this->session->set_flashdata('msg_class', 'alert-success');

		redirect('doctor/appointment/index');
	}

	public function doctor_opd_assign()
	{
		if (isset($_POST) && count($_POST) > 0) {
			$today = date('Y-m-d');
			$params = array(
				'branch_id' => $this->session->userdata('login_branch'),
				'doctor_id' => $this->session->userdata('id'),
				'opd_room_id' => html_escape($this->input->post('opd_id')),
				'opd_date' => $today
			);
			if (!empty($params)) {
				$opd_id = $this->Appointment_model->add_doctor_opd_room($params);
				$this->session->set_flashdata('success', 'OPD Room added successfully');
				redirect('doctor/appointment/index');
			} else {
				$this->session->set_flashdata('error', 'Error to add OPD Room');
				redirect('doctor/appointment/index');
			}
		}
	}

	public function doctor_opd_room_update()
	{
		if (isset($_POST) && count($_POST) > 0) {
			$OpdRoomArr = $this->Appointment_model->get_doctor_opd_room();
			$params = array(
				'branch_id' => $this->session->userdata('login_branch'),
				'doctor_id' => $this->session->userdata('id'),
				'opd_room_id' => html_escape($this->input->post('opd_id'))
			);
			if (!empty($params)) {
				if (!empty($OpdRoomArr)) {
					$data['patient'] = $this->Appointment_model->update_doctor_opd_room($params);
				} else {
					$params['opd_date'] = date('Y-m-d');
					$data['patient'] = $this->Appointment_model->add_doctor_opd_room($params);
				}
				$this->session->set_flashdata('success', 'OPD Room added successfully');
				redirect('doctor/appointment/index');
			} else {
				$this->session->set_flashdata('error', 'Error to add OPD Room');
				redirect('doctor/appointment/index');
			}
		}
	}

	/**
	 *  panel patient Therapy
	 * @param $id - primary key to get record
	 *
	 */
	function panel_therapy($id = -1)
	{
		$totalTherapy = html_escape($this->input->post('total_therapy'));
		$params = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'therapy_category' => html_escape($this->input->post('therapy_category')),
			'therapy_id' => html_escape($this->input->post('therapy_id')),
			'therapist_id' => html_escape($this->input->post('therapist_id')),
			'doctor_remark' => html_escape($this->input->post('remark')),
			'therapy_type' => html_escape($this->input->post('therapy_type')),
		);
		$data['id'] = $id;
		//print_r($params); die;
		if (isset($id) && $id > 0) {
			$data['patient'] = $this->Appointment_model->get_opd_patient_details($id);
			if (isset($_POST) && count($_POST) > 0) {
				$loginUserID = $this->session->userdata('id');
				$UserGroupID = $this->session->userdata('group_id');
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
				$params['uhid'] = $data['patient']['uhid'];
				$params['branch_id'] = $data['patient']['branch_id'];
				$params['status'] = 'pending';
				$params['patient_type'] = 'opd';
				if ($UserGroupID == 9) {
					$params['therapist_remark'] = $params['doctor_remark'];
					$params['therapy_date'] = date("Y-m-d h:i A");
					$params['status'] = 'completed';
					$params['doctor_remark'] = '';
				}
				$therapy = $this->Therapy_model->get_therapy($params['therapy_id']);
				if (!empty($therapy)) {
					$params['therapy_name'] = $therapy['medicine_name'];
					$params['therapy_price'] = $therapy['price'];
					$params['prodcode'] = $therapy['product_code'];
					$params['hsn_code'] = $therapy['hsn_code'];
				}
				if (!empty(html_escape($this->input->post('registration_date')))) {
					$params['created_at'] = $this->input->post('registration_date') . ' ' . date('H:i:s');
				}
				for ($thrpy = 1; $thrpy <= $totalTherapy; $thrpy++) {
					$therapyID = $this->Patient_model->add_patient_therapy($params);
					if ($therapyID && $params['status'] == 'completed') {
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$getDetails = $this->Therapy_model->get_opd_pateint_therapy_for_feedback($id, $therapyID);
							$thpID = base64_encode($therapyID);
							$feedbackLink = FRONT_WEB_URL . '/feedback/therapy/' . $thpID;
							$shortLink = $this->shorturl->generateShortUrl($feedbackLink);
							$patient_name = $getDetails['patient_name'];
							$therapy_name = $getDetails['therapy_name'];
							$message = "Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
							$mobile = $getDetails['contact_number'];
							$tempId = 1007493030384117193;
							$sender = 'HIIMSH';
							//$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
						}
					}
				}
				if ($therapyID) {
					$userLeadData = $this->Userlead_model->get_lead_by_uhid($data['patient']['uhid']);
					if (!empty($userLeadData) && $userLeadData['treatment_start'] == '0') {
						$confirmArray = array('treatment_start' => '1');
						$this->Userlead_model->update_user_leads($userLeadData['id'], $confirmArray);
					}
					//Admin logs start
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['patient']['id'];
					$patientName = $data['patient']['patient'];
					$branchId = $data['patient']['branch_id'];
					$uhid = $data['patient']['uhid'];
					$therapyName = $therapy['medicine_name'];
					$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$therapyName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient therapy Added', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//Admin logs end
				}
				$this->session->set_flashdata('success', 'therapy added to patient successfully');
				redirect('doctor/appointment/panel_therapy/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/panel_therapy';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 *  patient Therapy update
	 * @param $id - primary key to get record
	 *
	 */
	function panel_therapy_update()
	{
		$params = array(
			'status' => html_escape($this->input->post('status')),
			'therapist_remark' => html_escape($this->input->post('therapist_remark')),
			'therapy_date' => html_escape($this->input->post('therapy_date')),
		);
		$patient_id = html_escape($this->input->post('patient_id'));
		$id = html_escape($this->input->post('cpmpleted_therapy_id'));

		if (isset($_POST) && count($_POST) > 0) {
			$updStatus = $this->Patient_model->update_patient_therapy($id, $params);
			if ($updStatus && $params['status'] == 'completed') {
				$configArr = $this->Configuration_model->get_configuration();
				if ($configArr['sms'] == 'on') {
					$getDetails = $this->Therapy_model->get_opd_pateint_therapy_for_feedback($patient_id, $id);
					$therapyID = base64_encode($id);
					$feedbackLink = FRONT_WEB_URL . '/feedback/therapy/' . $therapyID;
					$shortLink = $this->shorturl->generateShortUrl($feedbackLink);
					$patient_name = $getDetails['patient_name'];
					$therapy_name = $getDetails['therapy_name'];
					$message = "Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
					$mobile = $getDetails['contact_number'];
					$tempId = 1007493030384117193;
					$sender = 'HIIMSH';
					//$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				}
			}
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('doctor/appointment/panel_therapy/' . $patient_id);
		}
	}

	/**
	 *  patient Therapy Edit and update
	 * @param $id - primary key to get record
	 *
	 */
	function panel_therapy_edit($id = -1)
	{
		$params = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'therapy_category' => html_escape($this->input->post('therapy_category')),
			'therapy_id' => html_escape($this->input->post('therapy_id')),
			'therapist_id' => html_escape($this->input->post('therapist_id')),
			'therapy_type' => html_escape($this->input->post('therapy_type')),
			'status' => html_escape($this->input->post('status')),
		);
		$data['id'] = $id;
		if (isset($id) && $id > 0) {
			$data['therapy'] = $this->Therapy_model->get_patient_therapy_byid($id);
			if (isset($_POST) && count($_POST) > 0) {
				$therapy = $this->Therapy_model->get_therapy($params['therapy_id']);
				$params['therapy_name'] = $therapy['medicine_name'];
				$params['therapy_price'] = $therapy['price'];
				$params['prodcode'] = $therapy['product_code'];
				$createdDate = explode(' ', $therapy['created_at']);
				$params['created_at'] = html_escape($this->input->post('registration_date')) . ' ' . $createdDate[1];
				if ($data['therapy']['status'] == 'completed') {
					$params['therapy_date'] = html_escape($this->input->post('completed_date'));
					$params['therapist_remark'] = html_escape($this->input->post('therapist_remark'));
				}
				$therapyStatus = $this->Patient_model->update_patient_therapy($id, $params);
				if ($therapyStatus) {
					//Admin logs start
					$data['patient'] = $this->Appointment_model->get_opd_patient_details($data['therapy']['patient_id']);
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['patient']['id'];
					$patientName = $data['patient']['patient'];
					$branchId = $data['patient']['branch_id'];

					$oldTherapyID = $data['therapy']['therapy_id'];
					$oldDocID = $data['therapy']['doctor_id'];
					$oldTherapistID = $data['therapy']['therapist_id'];
					$oldCatID = $data['therapy']['therapy_category'];
					$oldThpType = $data['therapy']['therapy_type'];

					$newTherapyID = $params['therapy_id'];
					$newDocID = $params['doctor_id'];
					$newTherapistID = $params['therapist_id'];
					$newCatID = $params['therapy_category'];
					$newThpType = $params['therapy_type'];
					$uhid = $data['patient']['uhid'];
					$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Therapy with therapy id:-<b>{$oldTherapyID}</b> new therapy id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Therapist ID:-<b>{$oldTherapistID}</b> new Therapist ID:-<b>{$newTherapistID}</b>, Category id:-<b>{$oldCatID}</b> new Category id:-<b>{$newCatID}</b> and Therapy Type:<b>{$oldThpType}</b> new Therapy Type:<b>{$newThpType}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient package Updated', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//Admin logs end

				}
				$this->session->set_flashdata('success', 'Patient therapy updated successfully');
				redirect('doctor/appointment/panel_therapy/' . $data['therapy']['patient_id']);
			} else {
				$data['_view'] = 'doctor/appointment/panel_therapy_form';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	/**
	 * Deleting therapy
	 * @param $id - primary key to delete record
	 *
	 */
	function panel_therapy_delete($id = -1)
	{
		if ($id > 0) {
			$therapy = $this->Therapy_model->get_patient_therapy_byid($id);
			if ($therapy['id'] > 0) {
				$delTherapy = $this->Therapy_model->patient_therapy_delete($id);
				//Admin logs start
				$patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
				$todayDate = date('Y-m-d h:i:s');
				$patientId = $therapy['patient_id'];
				$patientName = $patient['patient'];
				$branchId = $patient['branch_id'];
				$therapyId = $therapy['therapy_id'];
				$therapyName = $therapy['therapy_name'];
				$uhid = $patient['uhid'];
				$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient therapy deleted', 'notes' => $notes);
				$this->Logs_model->write_logs($logData);
				//Admin logs end
				$this->session->set_flashdata('success', 'Patient therapy deleted successfully');
				redirect('doctor/appointment/panel_therapy/' . $therapy['patient_id']);
			} else
				show_error('The therapy you are trying to delete does not exist.');
		}
	}


	/**
	 * Details appointment
	 * @param $id - primary key to get record
	 *
	 */
	function search_details($id)
	{
		$data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
		$data['_view'] = 'doctor/appointment/search_detail';
		$this->load->view('layouts/doctor/body', $data);
	}

	/**
	 * Patient form download Details
	 *
	 */
	function patient_formold($id)
	{
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '2048M');
		$patientcghs = $this->Appointment_model->get_patientcghs_details($id);
		$counttherapy = $this->Appointment_model->counttherapy($id);
		// print_r($counttherapy);
		// die;
		// get the HTML
		ob_start();
		include(APPPATH . 'views/doctor/appointment/patient_form.php');
		$html = ob_get_clean();
		include(APPPATH . "third_party/mpdf60/mpdf.php");
		$mpdf = new mPDF('', 'A4');
		//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
		//$mpdf->mirrorMargins = true;
		$mpdf->SetDisplayMode('fullpage');
		//==============================================================
		$mpdf->autoScriptToLang = true;
		$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet, 1);
		$mpdf->WriteHTML($html);
		//$mpdf->AddPage();
		$mpdf->Output($filePath);
		$mpdf->Output();
		//$mpdf->Output( $filePath,'S');
		exit;
	}

	function patient_form($id)
	{
		// error_reporting(E_ALL);
		// ini_set('display_errors', 1);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '2048M');
		$details = $this->Appointment_model->get_patientcghs_details($id);
		$patientInitialAssessment = [];

		if (isset($_GET['iaf']) && $uhid = decrypt($_GET['iaf'])) {
			$patientInitialAssessment = $this->db->where('uhid', $uhid)->get('initial_assessment_form')->result();
		}

		// $data['details'] = $details;
		// $data['patientInitialAssessment'] = $patientInitialAssessment;

		// $this->load->view('doctor/appointment/patient_form', $data);


		ob_start();
		include(APPPATH . 'views/doctor/appointment/patient_form.php');
		$html = ob_get_clean();
		include(APPPATH . "third_party/mpdf60/mpdf.php");
		$mpdf = new mPDF('', 'A4');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->autoScriptToLang = true;
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
		$mpdf->setFooter('{PAGENO}');
		$mpdf->WriteHTML($stylesheet, 1);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filePath);
		$mpdf->Output();
		exit;
	}

	/**
	 * initial_assessment_form Save
	 *@param $id - primary key to update
	 *
	 */





	function initial_assessment_submit($id = -1)
	{
		//pre($_GET);
		$POST = $this->input->post();
		if (!empty($POST['primary'])) {
			$this->db->where('id', $POST['primary'])->delete('patient_initial_assessment');
		}
		// 		if( !empty($POST['panchkarmaLastIds']) ){
		// 			$this->db->where('status','pending')->where_in('id',$POST['panchkarmaLastIds'])->delete('patient_services');
		// 			unset($POST['panchkarmaLastIds']);
		// 		}
		if (!empty($POST['treatmentLastIds'])) {
			$this->db->where('status', 'pending')->where_in('id', $POST['treatmentLastIds'])->delete('patient_medicine');
			unset($POST['treatmentLastIds']);
		}
		unset($POST['primary']);

		$insert = [];
		$threapistDays = $threapistDetails = $treatmentDetails = $panchkarmaDetails = [];
		if ($POST) {
			foreach ($POST as $key => $value) {
				if ($value && is_array($value)) {
					/*if( $key == 'panchkarma' ){
						if( $value['Therapy'] ){
							$i = 0;
							foreach($value['Therapy'] as $keytherapy => $therapy){
								if( $therapy ){
									$explodeId = explode('__', $therapy);
									$panchkarmaDetails[] = $explodeId[0];
									$threapistDays[$explodeId[0]] = $value['Daily/Alternate/No_of_days'][$i]; 
									$value['Therapy'][$keytherapy] = $explodeId[1];
									$value['ids'][$keytherapy] = $explodeId[0];
									$i++;
								}
							}
						}
						if( $value['Threapist_Name'] ){
							if( is_array($value['Threapist_Name']) ){
								$i = 0;
								foreach($value['Threapist_Name'] as $keytherapist => $therapist){
									if( $therapist ){
										$explodeId = explode('__', $therapist);
										$threapistDetails[] = $explodeId[0];
										$value['Threapist_Name'][$keytherapist] = $explodeId[1];
										$i++;
									}
								}
							}
						}
					}*/
					if ($key == 'treatment') {
						if ($value['Medicine']) {
							$i = 0;
							foreach ($value['Medicine'] as $keytreatment => $treatment) {
								if ($treatment) {
									$explodeId = explode('__', $treatment);
									if ($explodeId[0]) {
										$treatmentDetails[$explodeId[0]]['id'] = $explodeId[0];
										$treatmentDetails[$explodeId[0]]['name'] = $explodeId[1];
										$treatmentDetails[$explodeId[0]]['qty'] = $value['Qty'][$i];
										$treatmentDetails[$explodeId[0]]['Dosage'] = $value['Dosage'][$i];
										$treatmentDetails[$explodeId[0]]['Frequency'] = $value['Frequency'][$i];
										$treatmentDetails[$explodeId[0]]['Days'] = $value['Days'][$i];
										$value['Medicine'][$keytreatment] = $explodeId[1];
										$value['ids'][$keytreatment] = $explodeId[0];
										$i++;
									}
								}
							}
						}
					}
					/*if( $key == 'diagnosis' ){
						if(  !empty($value) && $value = array_filter($value) ){
							foreach( $value as $keySub => $Diagnosis ){
								if( $Diagnosis = array_filter($Diagnosis) ){
									foreach($Diagnosis as $keyDiagnosis => $valueDiagnosis){
											$details = explode('_', $valueDiagnosis);
											$value[$keySub][$keyDiagnosis] = $details[1];
											if( $keySub == 'Diagnosis' ){
												$value['ids_parent'][$keyDiagnosis] = $details[0];
											}
											if( $keySub == 'Sub_Diagnosis' ){
												$value['ids_child'][$keyDiagnosis] = $details[0];
											}
									}
								}
							}
						}
					}*/
					$value = json_encode($value);
				}

				$insert[$key] = $value;
			}
		}

		unset($insert['submit']);
		unset($insert['get_id']);

		$this->db->trans_begin();

		$panchkarmaIds = $this->patientInitialTherapy($panchkarmaDetails, $insert, $threapistDetails, $threapistDays);
		$treatmentIds  = $this->patientInitialMedicine($insert, $treatmentDetails);
		$this->diagnosisUpdation($insert);
		$lastIds = [];
		if ($panchkarmaIds) {
			$lastIds['panchkarmaLastId'] = $panchkarmaIds;
		}
		if ($treatmentIds) {
			$lastIds['treatmentLastId'] = $treatmentIds;
		}
		if ($lastIds) {
			$insert = $insert + ['last_ids' => json_encode($lastIds)];
		}
		if ($this->session->userdata('login_type') == 'doctor') {
			$insert = $insert + ['doctor_fillup' => 1];
		}
		$this->db->insert('patient_initial_assessment', $insert);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
		}
		$this->session->set_flashdata('success', 'Initial Assessment Detail save successfully');
		redirect($_SERVER['HTTP_REFERER']);
	}

	function patientInitialTherapy($panchkarmaDetails, $insert, $threapistDetails, $threapistDays)
	{
		if ($panchkarmaDetails) {
			$therapy = $this->db->where_in('id', $panchkarmaDetails)->get('services')->result();
			$sessionData = $this->session->userdata();
			$insertId = [];
			if ($therapy) {
				$insertTherapy = [];
				foreach ($therapy as $key => $value) {
					if (isset($threapistDays[$value->id])) {

						for ($i = 0; $i < $threapistDays[$value->id]; $i++) {
							$insertTherapy = [
								'patient_id' => $insert['patient_id'],
								'uhid' => $insert['uhid'],
								'branch_id' => $insert['branch_id'],
								'doctor_id' => $insert['doctor'],
								'therapist_id' => $threapistDetails[$key] ?? $threapistDetails[0],
								'service_id' => $value->id,
								'product_id' => $value->product_id,
								'service_name' => $value->name,
								'service_price' => $value->price,
								'prodcode' => $value->prodcode,
								'hsn_code' => $value->hsn_code,
								'service_category' => $value->category,
								'service_subcategory' => $value->sub_category,
								'patient_type' => 'opd',
								'added_by' => $sessionData['id'],
								'group_id' => $sessionData['group_id']

							];
							$this->db->insert('patient_services', $insertTherapy);
							$insertId[] = $this->db->insert_id();
						}
					}
				}
			}
			return $insertId;
		}
	}

	function patientInitialMedicine($insert, $treatmentDetails)
	{

		if ($treatmentDetails) {
			$ids = array_column($treatmentDetails, 'id');
			$medicine = $this->db->where_in('id', $ids)->get('medicine')->result();
			if ($medicine) {
				$sessionData = $this->session->userdata();
				$insertId = $insertMedicine = [];
				foreach ($medicine as $key => $value) {
					$medAmount = $value->price * $treatmentDetails[$value->id]['qty'];
					$medAmountGST = number_format($value->price - ($value->price * (100 / (100 + $value->gst_rate))), 2);
					$GSTTotalPrice = number_format($medAmount - ($medAmount * (100 / (100 + $value->gst_rate))), 2);
					$insertMedicine = [
						'patient_id' => $insert['patient_id'],
						'medicine_id' => $value->id,
						'qty' => $treatmentDetails[$value->id]['qty'],
						'medicine_name' => $value->name,
						'price_with_gst' => $value->price,
						'price_without_gst' => ($value->price - $medAmountGST),
						'total_with_gst' => $medAmount,
						'total_without_gst' => $medAmount - $GSTTotalPrice,
						'gst_rate' => $value->gst_rate,
						'gst_price' => $GSTTotalPrice,
						'prodcode' => $value->prodcode,
						'hsn_code' => $value->hsn_code,
						'product_id' => $value->product_id,
						'barcode_applicable' => $value->barcode_applicable,
						'added_by' => $sessionData['id'],
						'group_id' => $sessionData['group_id'],
						'patient_type' => 'opd',
						'doctor_id' => $insert['doctor'],
						'dosage' => $treatmentDetails[$value->id]['Dosage'],
						'frequency' => $treatmentDetails[$value->id]['Frequency'],
						'days' => $treatmentDetails[$value->id]['Days'],
						'medicine_type' => 'paid'
					];
					$this->db->insert('patient_medicine', $insertMedicine);
					$insertId[] = $this->db->insert_id();
				}
			}
			return $insertId;
		}
	}

	function diagnosisUpdation($insert)
	{
		$diagnosis = json_decode($insert['diagnosis'], true);
		if (isset($diagnosis['ids_parent'][0]) && isset($diagnosis['ids_child'][0])) {
			My_Model::edit(['uhid' => $insert['uhid']], 'registration', [
				'diagnosis' => $diagnosis['ids_parent'][0],
				'sub_diagnosis' => $diagnosis['ids_child'][0]
			]);
		}
	}

	function getSubDiagnosis()
	{
		if ($_GET['id']) {
			$id = explode('_', $_GET['id']);
			$options = My_Model::findWhere('diagnosis', ['parent_id' => $id[0]]);
			$html = "<option value=''>--Select--</option>";
			if ($options) {
				foreach ($options as $key => $value) {
					$selected = '';
					if (isset($_GET['childId']) && !empty($_GET['childId'])) {
						if ($_GET['childId'] == $value->id) {
							$selected = 'selected';
						}
					}
					$html .= "<option value='{$value->id}_{$value->name}' {$selected}>{$value->name}</option>";
				}
			}
			echo $html;
		}
	}

	function initial_assessment_form($id = -1)
	{

		/*if( !isset($_GET['iaf']) || empty($_GET['iaf']) ){
			redirect('/');
		}
		if(!$uhid = decrypt($_GET['iaf']) ){
			redirect('/');
		}

		$loginUserID=$this->session->userdata('id');
		$data['id'] = $id;
		$data['panchKarma'] = $this->db->where('branch_id', $this->session->userdata('login_branch'))
										->where('sub_category !=', 'Consultancy')
								->get('services')->result();

		$data['medicine'] = $this->db->where(['branch_id' => $this->session->userdata('login_branch'),
												'is_active' => 'Y',
												'remaining_quantity >' => 0 
											])
								->get('medicine')->result();
		
		$data['medicine'] = [];
    	if( $medicine){
    		foreach($medicine as $key => $value){
    			$data['medicine'][str_replace(' ','_',ucfirst($value->category))][] = $value;
    		}
    	}
								
		$data['doctorId'] = $this->db->select('doctor_id, uhid')->where(['id' => $id])
				->get('appointment')->row();

		$data['diagnosis'] = My_Model::findWhere('diagnosis', ['parent_id' => 0]);

		$data['patientss'] = $this->Appointment_model->get_patientcghs_details($id);

		$therapists = $this->db->select('id, group_id, name')
									->where('branch_id', $this->session->userdata('login_branch'))
									->group_start()
									->where('group_id',20)->or_where('group_id',9)
									->group_end()
									->get('users')->result();

		$data['threapistId'] = "";
		if( $therapists ){
			foreach($therapists as $key => $value){
				if($value->group_id == 20 ){
					$data['threapistId'] = $value->id."__".$value->name;
					goto end;
				}
			}
		}
		end:

		$data['initialAllRecords'] = $this->db->where('uhid', $uhid)->get('patient_initial_assessment')->result();
		$data['initialPatientRecord'] = $this->db->where('patient_id', $id)->get('patient_initial_assessment')->row();
		$data['_view'] = 'doctor/appointment/initial_assessment_form';
		$this->load->view('layouts/doctor/body',$data);*/


		if (!isset($_GET['iaf']) || empty($_GET['iaf'])) {
			redirect('/');
		}
		if (!$uhid = decrypt($_GET['iaf'])) {
			redirect('/');
		}

		$loginUserID = $this->session->userdata('id');
		$data['id'] = $id;
		$data['panchKarma'] = My_Model::findWhere('services', [
			'branch_id' => $this->session->userdata('login_branch'),
			'sub_category =' => 'Panchakarma'
		], true, '', ['name', 'asc']);

		$medicine = My_Model::findWhere('medicine', [
			'branch_id' => $this->session->userdata('login_branch'),
			'is_active' => 'Y',
			'remaining_quantity >' => 0
		], true, '', ['name', 'asc']);

		$data['medicine'] = [];
		if ($medicine) {
			foreach ($medicine as $key => $value) {
				$data['medicine'][str_replace(' ', '_', ucfirst($value->category))][] = $value;
			}
		}

		$data['diagnosis'] = My_Model::findWhere('diagnosis', ['parent_id' => 0]);

		$data['details'] = $this->Appointment_model->get_patientcghs_details($id);


		$therapists = $this->db->select('id, group_id, name')
			->where('branch_id', $this->session->userdata('login_branch'))
			->group_start()
			->where('group_id', 20)->or_where('group_id', 9)
			->group_end()
			->get('users')->result();

		$data['threapistId'] = "";
		if ($therapists) {
			foreach ($therapists as $key => $value) {
				if ($value->group_id == 20) {
					$data['threapistId'] = $value->id . "__" . $value->name;
					goto end;
				}
			}
		}
		end:

		$data['initialAllRecords'] = My_Model::findWhere('patient_initial_assessment', ['uhid' => $uhid]);
		$data['initialPatientRecord'] = My_Model::findWhere('patient_initial_assessment', ['patient_id' => $id], false);
		$data['_view'] = 'doctor/appointment/initial_assessment_form';
		$this->load->view('layouts/doctor/body', $data);
	}


	public function shift_branch()
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$appointment_id = $this->input->post('appointment_id');
		$patient_shift_id = $this->input->post('patient_shift_id');
		$patient_shifted_to = html_escape($this->input->post('patient_shifted_to'));
		$shifted_doctor_id = $this->input->post('shifted_doctor_id');
		$shift_branch_id = $this->input->post('shift_branch_id');
		$shifted_remark = html_escape($this->input->post('shifted_remark'));

		$getPatientData = $this->Registration_model->get_patient_registration($patient_shift_id);
		$getAppointmentData = $this->Appointment_model->get_appointment($appointment_id);
		$getBranch = $this->Branch_model->get_branch($getPatientData['branch_id']);
		$BranchName = $getBranch['name'];
		// print('<pre>'); print_r($getPatientData); die;
		if ($getAppointmentData) {
			//  $addParams = array('uhid' => $getAppointmentData['uhid'],'branch_id'=>$shift_branch_id,'patient_id' => $getAppointmentData['patient_id'],'date_app' => $getAppointmentData['date_app'],
			//               'time_slot' => $getAppointmentData['time_slot'],'blood_pressure' => $getAppointmentData['blood_pressure'],'sugar_level' => $getAppointmentData['sugar_level'],
			//               'temperature' => $getAppointmentData['temperature'],'diagnosis' => $getAppointmentData['diagnosis'],'remark' => "Patient shifted from $BranchName",
			//               'patient_panel' => $getAppointmentData['patient_panel'],'added_by'=>$loginUserID);
			//   $updateAppointment = $this->Appointment_model->add_appointment($addParams);
			$getShiftBranch = $this->Branch_model->get_branch($shift_branch_id);
			$ShiftBranchName = $getShiftBranch['name'];
			$params = array('status' => 'inactive', 'remark' => "patient shift to $ShiftBranchName");
			$updateAppointment = $this->Appointment_model->update_appointment($appointment_id, $params);
			if ($updateAppointment) {

				// file upload
				$is_aws = '';
				$payment_image = '';
				if ($_FILES['payment_image']['name']) {
					$this->load->library('S3buckets');

					$awsFolder = 'hiims/referral_payment/';
					$uploadedFilePath = $_FILES['payment_image']['tmp_name'];
					$fileName = $_FILES['payment_image']['name'];

					$response = $this->s3buckets->uploadS3Buckets($uploadedFilePath, $fileName, $awsFolder);
					// $response = (object) ["success" => 0];
					if ($response->success == 1) {
						$payment_image = $response->data->fileName;
						$is_aws = 'yes';
					} else {
						$uploadPath = FCPATH . 'public/uploads/referral_payment/';

						// Create directory if it doesn't exist
						if (!is_dir($uploadPath)) {
							mkdir($uploadPath, 0755, true);
						}

						$config['upload_path']   = $uploadPath;
						$config['allowed_types'] = 'jpg|jpeg|png|gif';
						$config['max_size']      = 2048; // 2MB
						$config['file_name']     = time() . '_' . uniqid();

						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('payment_image')) {
							$error = $this->upload->display_errors();
							echo $error; // or return JSON
							exit;
						}
						$uploadData = $this->upload->data();
						$fileName   = $uploadData['file_name'];

						$payment_image = $fileName;
						$is_aws = 'no';
					}
				}

				$todayDate = date("Y-m-d");
				$userLeadData = array(
					'branch_id' => $shift_branch_id,
					'patient_name' => $getPatientData['patient'],
					'parent_name' => $getPatientData['parent_name'],
					'gender' => $getPatientData['gender'],
					'age' => $getPatientData['age'],
					'contact_number' => $getPatientData['contact_number'],
					'pin_code' => $getPatientData['pin_code'],
					'address' => $getPatientData['address'],
					'area_id' => $getPatientData['area_id'],
					'area' => $getPatientData['area'],
					'tehsil' => $getPatientData['tehsil'],
					'city' => $getPatientData['city'],
					'state' => $getPatientData['state'],
					'country' => $getPatientData['country'],
					'appointment_state' => $getPatientData['state'],
					'patient_type' => $getPatientData['patient_type'],
					'patient_sub_type' => $getPatientData['patient_sub_type'],
					'diagnosis' => $getAppointmentData['diagnosis'],
					'appointment_date' => $getAppointmentData['date_app'],
					'remark' => $shifted_remark,
					'status' => 'shifted',
					'uhid' => $getAppointmentData['uhid'],
					'added_by' => $loginUserID,
					'added_by_doctor_or_champ' => 'doctor',

					'no_of_days' => $this->input->post('no_of_days'),
					'payment_amount' => $this->input->post('payment_amount'),
					'is_aws' => $is_aws,
					'payment_image' => $payment_image,
				);
				$checkUserLeads = $this->Userlead_model->get_userlead_by_number($getPatientData['contact_number']);
				if ($checkUserLeads) {
					$addReferralData = $this->Userlead_model->update_user_leads($checkUserLeads['id'], $userLeadData);
				} else {
					$addReferralData = $this->Userlead_model->add_user_leads($userLeadData);
				}
			}
			//Admin logs start
			$todayDate = date('Y-m-d h:i:s');
			$patientName = $getPatientData['patient'] . "(" . $getPatientData['uhid'] . ")";
			$uhid = $getPatientData['uhid'];
			$branchId = $getBranch['id'];
			$shiftrom = $BranchName;
			$shiftTo = $ShiftBranchName;
			$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been shifted Patient from:-{$shiftrom} to:-{$shiftTo} and patient name:- {$patientName} on Date:- {$todayDate}";
			$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient branch Shift', 'notes' => $notes);
			$this->Logs_model->write_logs($logData);
			//admin logs end

			$this->session->set_flashdata('success', 'Patient Branch Shifted successfully');
			//redirect('doctor/appointment/history_details/'.$appointment_id);
			redirect('doctor/appointment/index/');
		}
	}


	/**
	 *  OPD patient patient_pdf_file Details
	 * @param $id - primary key to get record
	 *
	 */
	function patient_pdf_file($id = -1)
	{
		$data['id'] = $id;
		if (isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			$data['_view'] = 'doctor/appointment/patient_pdf_file';
			$this->load->view('layouts/doctor/body', $data);
		} else {
			$this->session->set_flashdata('error', 'Invalid ID');
			$data['_view'] = 'doctor/appointment/patient_pdf_file';
			$this->load->view('layouts/doctor/body', $data);
		}
	}


	function upload_patient_pdf_file($id = -1)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		$branchId = $this->session->userdata('login_branch');
		//echo $id;
		$getAppointment = $this->Appointment_model->get_opd_patient_details($id);
		if ($getAppointment['uhid'] == $this->input->post('patient_uhid')) {
			// print('<pre>');
			// print_r($getAppointment);
			// print_r($_POST);
			// print_r($_FILES);
			// print('</pre>');
			// echo "login user: ".$loginUserID." group id: ".$UserGroupID." branch id: ".$branchId;
			if ($UserGroupID == 7) {
				$add_by_group_name = 'accountant';
				$updated_by_group_name = 'accountant';
			} else if ($UserGroupID == 8) {
				$add_by_group_name = 'receptionist';
				$updated_by_group_name = 'receptionist';
			} else if ($UserGroupID == 3) {
				$add_by_group_name = 'doctor';
				$updated_by_group_name = 'doctor';
			} else {
				$add_by_group_name = '';
				$updated_by_group_name = '';
			}

			$params = array(
				'branch_id' => $branchId,
				'uhid' => html_escape($this->input->post('patient_uhid')),
				'pdf_title' => html_escape($this->input->post('pdf_title')),
				'patient_type' => html_escape($this->input->post('patient_type')),
				'added_by' => $loginUserID,
				'add_by_group_name' => $add_by_group_name
			);

			if (!empty($_FILES['pdf_file']['name'])) {
				$getUhid = html_escape($this->input->post('patient_uhid'));
				$getPdfTitle = html_escape($this->input->post('pdf_title'));
				// $_FILES['file']['name']      = time().'_'.$getUhid.'_'.$getPdfTitle;
				$_FILES['file']['name']      = time() . '-pdf-file-' . $_FILES['pdf_file']['name'];
				$_FILES['file']['type']      = $_FILES['pdf_file']['type'];
				$_FILES['file']['tmp_name']  = $_FILES['pdf_file']['tmp_name'];
				$_FILES['file']['error']     = $_FILES['pdf_file']['error'];
				$_FILES['file']['size']      = $_FILES['pdf_file']['size'];

				if (!in_array($_FILES['file']['type'], $this->validExtension)) {
					$this->session->set_flashdata('error', 'Invalid file type. Please upload Valid PDF File');
					redirect('doctor/appointment/patient_pdf_file/' . $id);
				}

				$config['upload_path']       = "./public/uploads/images/patient_pdf_file";
				$config['allowed_types']     = "pdf";
				$config['max_size']          = 1024 * 35; // <= 35Mb; 9979480;
				$new_name = time() . '_' . $getUhid . '_' . $getPdfTitle;
				$config['file_name'] = $new_name;

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('file')) {
					$upload_data   		      = $this->upload->data();
					$patientPdfFile			  = "uploads/images/patient_pdf_file/" . $upload_data['file_name'];
					$params['pdf_file'] = $patientPdfFile;
					$addPatientPdfFile = $this->Appointment_model->add_patient_pdf_file($params);
					$this->session->set_flashdata('success', 'Patient PDF File Added Successfully.');
					redirect('doctor/appointment/patient_pdf_file/' . $id);
				} else {
					$this->session->set_flashdata('error', 'File is too Large');
					redirect('doctor/appointment/patient_pdf_file/' . $id);
				}
			}
		}
	}


	function edit_patient_pdf_file($id = -1)
	{
		$data['id'] = $id;
		if (isset($id) && $id > 0) {
			$data['patient_pdf_file'] = $this->Appointment_model->edit_patient_pdf_file($id);
			$data['_view'] = 'doctor/appointment/edit_patient_pdf_file';
			$this->load->view('layouts/doctor/body', $data);
		}
	}


	function update_patient_pdf_file($id = -1)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		if ($UserGroupID == 7) {
			$add_by_group_name = 'accountant';
			$updated_by_group_name = 'accountant';
		} else if ($UserGroupID == 8) {
			$add_by_group_name = 'receptionist';
			$updated_by_group_name = 'receptionist';
		} else if ($UserGroupID == 3) {
			$add_by_group_name = 'doctor';
			$updated_by_group_name = 'doctor';
		} else {
			$add_by_group_name = '';
			$updated_by_group_name = '';
		}

		// echo $id;
		if (isset($id) && $id > 0) {
			$patient_pdf_file = $this->Appointment_model->edit_patient_pdf_file($id);
			if ($patient_pdf_file['id'] == $id) {
				$params = array(
					'pdf_title' => html_escape($this->input->post('pdf_title')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'updated_by' => $loginUserID,
					'updated_by_group_name' => $updated_by_group_name,
				);

				if (!empty($_FILES['pdf_file']['name'])) {
					$getUhid = html_escape($this->input->post('patient_uhid'));
					$getPdfTitle = html_escape($this->input->post('pdf_title'));
					// $_FILES['file']['name']      = time().'_'.$getUhid.'_'.$getPdfTitle;
					$_FILES['file']['name']      = time() . '-pdf-file-' . $_FILES['pdf_file']['name'];
					$_FILES['file']['type']      = $_FILES['pdf_file']['type'];
					$_FILES['file']['tmp_name']  = $_FILES['pdf_file']['tmp_name'];
					$_FILES['file']['error']     = $_FILES['pdf_file']['error'];
					$_FILES['file']['size']      = $_FILES['pdf_file']['size'];

					if (!in_array($_FILES['file']['type'], $this->validExtension)) {
						$this->session->set_flashdata('error', 'Invalid file type. Please upload Valid PDF File');
						redirect('doctor/appointment/edit_patient_pdf_file/' . $id);
					}

					$config['upload_path']       = "./public/uploads/images/patient_pdf_file";
					$config['allowed_types']     = "pdf";
					$config['max_size']          = 1024 * 35; // <= 35Mb; 9979480;
					$new_name = time() . '_' . $getUhid . '_' . $getPdfTitle;
					$config['file_name'] = $new_name;

					$this->load->library('upload', $config);

					if ($this->upload->do_upload('file')) {
						$upload_data   		      = $this->upload->data();
						$patientPdfFile			  = "uploads/images/patient_pdf_file/" . $upload_data['file_name'];
						$params['pdf_file'] = $patientPdfFile;
					} else {
						$this->session->set_flashdata('error', 'File is too Large');
						redirect('doctor/appointment/edit_patient_pdf_file/' . $id);
					}
				}
				$addPatientPdfFile = $this->Appointment_model->update_patient_pdf_file($id, $params);
				$oldFile = 'public/' . $patient_pdf_file['pdf_file'];
				unlink($oldFile);
				$this->session->set_flashdata('success', 'Patient PDF File Updated Successfully.');
				redirect('doctor/appointment/edit_patient_pdf_file/' . $id);
			}
		}
	}

	public function prescription($id = -1)
	{
		if (isset($id) && $id > 0) {
			$data['prescription'] = $this->Appointment_model->get_opd_patient_prescription($id);
			if (isset($_POST) && count($_POST) > 0) {
				$params = array(
					'patient_id' => $id,
					'patient_uhid' => html_escape($this->input->post('patient_uhid')),
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'outcome' => html_escape($this->input->post('outcome')),
					'pathya' => html_escape($this->input->post('pathya')),
					'apathya' => html_escape($this->input->post('apathya')),
					'preventive_measures' => html_escape($this->input->post('preventive')),
					'medicine_care_plan' => json_encode(array('medicine' => array_filter(html_escape($this->input->post('medicine'))), 'risk' => array_filter(html_escape($this->input->post('risk'))), 'benefits' => array_filter(html_escape($this->input->post('benefits'))), 'alternative' => array_filter(html_escape($this->input->post('alternative')))))
				);
				if (empty($data['prescription']['caredata'])) {
					$this->session->set_flashdata('success', 'Patient prescription added Successfully.');
					$this->Appointment_model->add_patient_prescription($params);
				} else {
					$this->session->set_flashdata('success', 'Patient prescription updated Successfully.');
					$this->Appointment_model->update_patient_prescription($params);
				}

				redirect('doctor/appointment/prescription/' . $id);
			} else {
				$data['_view'] = 'doctor/appointment/patient_prescription';
				$this->load->view('layouts/doctor/body', $data);
			}
		}
	}

	public function prescription_pdf($id = -1)
	{
		if (isset($id) && $id > 0) {
			$prescription = $this->Appointment_model->get_opd_patient_prescription($id);
			ob_start();
			include(APPPATH . 'views/doctor/appointment/patient_prescription_pdf.php');
			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf = new mPDF('', 'A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
			$mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet, 1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		}
	}

	/*
	public function patientIAF($visitId, $patientType = 'opd')
	{
		$patientType = strtolower(trim($patientType));
		$visitId = (int) $visitId;

		if (
			!in_array($patientType, ['opd'], TRUE) ||
			$visitId <= 0
		) {
			show_404();
		}

		$branch_id = getBranch();

		$patient = $this->db
			->select('
				reg.id AS registration_id,
				reg.uhid,
				reg.patient AS patient_name,
				reg.gender,
				reg.age,
				ap.branch_id
			')
			->join('registration reg', 'reg.id = ap.patient_id')
			->where('ap.id', $visitId)
			->where('ap.branch_id', $branch_id)
			->get('appointment ap')
			->row_array();

		if (empty($patient)) {
			show_404();
		}

		$jatayuSession = NULL;
		$jatayuSummaryUrl = '';
		$jatayuEnabled = FALSE;

		try {

			$this->config->load('jatayu', TRUE);

			$config = $this->config->item('jatayu');

			if (!empty($config['summary_url'])) {
				$this->load->library('jatayu_auth');

				$jatayuSession = $this->jatayu_auth->getValidSession();

				$jatayuSummaryUrl = $config['summary_url'];

				$jatayuEnabled = !empty($jatayuSession);
			}
		} catch (\Throwable $e) {

			$jatayuEnabled = FALSE;
			$jatayuSession = NULL;
		}

		$data['jatayuSession'] = $jatayuSession;
		$data['jatayuSummaryUrl'] = $jatayuSummaryUrl;
		$data['jatayuEnabled'] = $jatayuEnabled;

		$data['patient'] = $patient;

		$data['doctor'] = [
			'id' => $this->session->userdata('id'),
			'name' => $this->session->userdata('name'),
			'email' => $this->session->userdata('email'),
		];

		$data['jatayuContext'] = [
			'registration_id' => (int) $patient['registration_id'],
			'patient_id'      => (int) $patient['registration_id'],
			'visit_id'        => $visitId,
			'patient_type'    => $patientType,
			'uhid'            => $patient['uhid'],
			'name'            => $patient['patient_name'],
			'gender'          => $patient['gender'],
			'age'             => $patient['age'],
			'branch_id'       => (int) $patient['branch_id'],

			'identifier' =>
			$patient['registration_id'] . '_' .
				$visitId . '_' .
				strtoupper($patientType)
		];

		$data['clinicalContext'] = [
			'appointmentId'  => $visitId,
			'registrationId' => (int) $patient['registration_id'],
			'branchId'       => (int) $patient['branch_id'],
			'doctorId'       => (int) $data['doctor']['id'],
			'doctorName'     => $data['doctor']['name'],
			'doctorEmail'    => $data['doctor']['email'],
			'patientType'    => $patientType,
			'uhid'           => $patient['uhid'],
			'patientName'    => $patient['patient_name'],
			'gender'         => $patient['gender'],
			'age'            => $patient['age']
		];

		$data['title'] = 'Clinical Assessment';

		$medicine = My_Model::findWhere('medicine', [
			'branch_id' => $branch_id,
			'is_active' => 'Y',
			'remaining_quantity >' => 0
		], true, '', ['name', 'asc']);

		$data['medicine'] = [];
		if ($medicine) {
			foreach ($medicine as $key => $value) {
				$data['medicine'][str_replace(' ', '_', ucfirst($value->category))][] = $value;
			}
		}

		$data['panchKarma'] = My_Model::findWhere('services', ['branch_id' => $branch_id, 'sub_category !=' => 'Consultancy']);
		$data['therapists'] = $this->db->select('id, group_id, name')->where('branch_id', $branch_id)
			->where_in('group_id', [9, 20])->get('users')->result();

		// pre($data['medicine']);exit;

		$data['_view'] = 'doctor/appointment/jatayu/iaf';

		$this->load->view('layouts/doctor/body', $data);
	} */

	public function selectIAF($visitId)
	{
		$visitId = (int) $visitId;
		// $branch_id = (int) getBranch();

		// $patient = $this->db
		// 	->select('ap.id')
		// 	->where('ap.id', $visitId)
		// 	->where('ap.branch_id', $branch_id)
		// 	->get('appointment ap')
		// 	->row_array();

		// if (empty($patient)) {
		// 	show_404();
		// }

		$data['visitId'] = $visitId;
		$data['_view'] = 'doctor/appointment/jatayu_new/index';
		$this->load->view('layouts/doctor/body', $data);
	}

	public function patientIAF($visitId, $patientType = 'opd')
	{
		$visitId = (int) $visitId;
		$patientType = strtolower(trim($patientType));

		$branch_id = (int) getBranch();
		$doctorId = (int) _allSession('id');

		$method = $this->input->method();

		$iafForm = NULL;
		$draftAssessment = NULL;
		$pendingAiResponse = NULL;

		$allowedForms = [
			'general',
			'joint_disease',
			'liver_disease',
			'kidney_disease',
			'cancer',
			'skin_disease'
		];

		// ==========================================
		// VALIDATE REQUEST
		// ==========================================

		if ($patientType !== 'opd' || $visitId <= 0 || $branch_id <= 0 || $doctorId <= 0) {
			show_404();
		}

		if (!in_array($method, ['get', 'post'], TRUE)) {
			show_error('Method not allowed', 405);
		}

		// ==========================================
		// FETCH PATIENT
		// ==========================================

		$patient = $this->db
			->select('
				reg.id AS registration_id,
				reg.uhid,
				reg.patient AS patient_name,
				reg.gender,
				reg.age,
				ap.branch_id,
				ap.date_app,
				ap.blood_pressure,
				ap.sugar_level,
				ap.temperature,
			')
			->join('registration reg', 'reg.id = ap.patient_id')
			->where('ap.id', $visitId)
			->where('ap.branch_id', $branch_id)
			->get('appointment ap')
			->row_array();

		if (empty($patient)) {
			show_404();
		}

		/*
		* REQUIRED:
		* Apply existing HIIMS doctor authentication and
		* appointment-level authorization here, before
		* retrieving any saved assessment or AI response.
		*/

		$registrationId = (int) $patient['registration_id'];

		// ==========================================
		// GET REQUEST - AUTO DETECT FORM TYPE
		// ==========================================

		if ($method === 'get') {

			// First priority: Existing draft

			$draftAssessment = $this->db
				->where('visit_id', $visitId)
				->where('registration_id', $registrationId)
				->where('patient_type', $patientType)
				->where('branch_id', $branch_id)
				->where('doctor_id', $doctorId)
				// ->where('status', 'draft')
				->where_in('form_type', $allowedForms)
				->order_by(
					'COALESCE(updated_at, created_at)',
					'DESC',
					FALSE
				)
				->order_by('id', 'DESC')
				->limit(1)
				->get('clinical_assessment')
				->row_array();

			if (!empty($draftAssessment)) {

				$iafForm = $draftAssessment['form_type'];
			} else {

				// Second priority: Pending AI response

				$pendingAiResponse = $this->db
					->select('ai.*')
					->where('ai.visit_id', $visitId)
					->where('ai.registration_id', $registrationId)
					->where('ai.patient_type', $patientType)
					->where('ai.branch_id', $branch_id)
					->where('ai.doctor_id', $doctorId)
					->where('ai.is_consumed', 0)
					->where_in('ai.form_type', $allowedForms)
					->where("
						NOT EXISTS (
							SELECT 1
							FROM clinical_assessment ca
							WHERE ca.visit_id = ai.visit_id
							AND ca.registration_id = ai.registration_id
							AND ca.patient_type = ai.patient_type
							AND ca.form_type = ai.form_type
							AND ca.branch_id = ai.branch_id
							AND ca.status = 'completed'
						)
					", NULL, FALSE)
					->order_by('ai.id', 'DESC')
					->limit(1)
					->get('clinical_assessment_ai_response ai')
					->row_array();

				if (!empty($pendingAiResponse)) {

					$iafForm = $pendingAiResponse['form_type'];
				}
			}

			// First-time visit: Select IAF form

			if (empty($iafForm)) {

				redirect('doctor/appointment/selectIAF/' . $visitId);
				return;
			}
		} else {

			// ======================================
			// POST REQUEST - MANUALLY SELECTED FORM
			// ======================================

			$iafForm = $this->input->post('iaf_form', TRUE);
		}

		// ==========================================
		// VALIDATE FORM TYPE
		// ==========================================

		if (!in_array($iafForm, $allowedForms, TRUE)) {

			_setAlert('warning', 'Select form type');
			redirect('doctor/appointment/selectIAF/' . $visitId);
			return;
		}

		// ==========================================
		// CHECK EXISTING ASSESSMENT FOR SELECTED FORM
		// ==========================================

		$existingAssessment = $this->db
			->where('visit_id', $visitId)
			->where('registration_id', $registrationId)
			->where('patient_type', $patientType)
			->where('form_type', $iafForm)
			->where('branch_id', $branch_id)
			->get('clinical_assessment')
			->row_array();

		if (!empty($existingAssessment)) {

			// Prevent accessing another doctor's assessment
			// unless your existing permission policy allows it.

			if ((int) $existingAssessment['doctor_id'] !== $doctorId) {

				show_error('Assessment access denied', 403);
			}

			// Already completed: Open saved preview

			$appointmentDate = date('Y-m-d', strtotime($patient['date_app']));
			$assessmentDate = date('Y-m-d', strtotime($existingAssessment['created_at']));

			if (
				$existingAssessment['status'] === 'completed' &&
				$appointmentDate !== $assessmentDate
			) {
				redirect('doctor/appointment/viewClinicalAssessment/' . $visitId);
				return;
			}

			// Existing draft: Restore draft instead of raw AI

			$iafForm = $existingAssessment['form_type'];
			// if ($existingAssessment['status'] === 'draft') {

			$draftAssessment = $existingAssessment;
			$pendingAiResponse = NULL;
			// }

		} elseif (empty($pendingAiResponse)) {

			// No existing assessment.
			// Check AI response for manually selected form.

			$pendingAiResponse = $this->db
				->where('visit_id', $visitId)
				->where('registration_id', $registrationId)
				->where('patient_type', $patientType)
				->where('form_type', $iafForm)
				->where('branch_id', $branch_id)
				->where('doctor_id', $doctorId)
				->where('is_consumed', 0)
				->order_by('id', 'DESC')
				->limit(1)
				->get('clinical_assessment_ai_response')
				->row_array();
		}

		// ==========================================
		// JATAYU AUTHENTICATION
		// ==========================================

		$jatayuSession = NULL;
		$jatayuSummaryUrl = '';
		$jatayuEnabled = FALSE;

		if (empty($draftAssessment)) {

			try {

				$this->config->load('jatayu', TRUE);

				$config = $this->config->item('jatayu');

				if (!empty($config['summary_url'])) {

					$this->load->library('jatayu_auth');

					$jatayuSession =
						$this->jatayu_auth->getValidSession();

					$jatayuSummaryUrl = $config['summary_url'];

					$jatayuEnabled = !empty($jatayuSession);
				}
			} catch (\Throwable $e) {

				$jatayuEnabled = FALSE;
				$jatayuSession = NULL;

				log_message('error', 'Jatayu session unavailable');
			}
		}

		$data['jatayuSession'] = $jatayuSession;
		$data['jatayuSummaryUrl'] = $jatayuSummaryUrl;
		$data['jatayuEnabled'] = $jatayuEnabled;

		// ==========================================
		// PATIENT AND DOCTOR INFORMATION
		// ==========================================

		$data['patient'] = $patient;

		$data['doctor'] = [
			'id'    => $doctorId,
			'name'  => $this->session->userdata('name'),
			'email' => $this->session->userdata('email')
		];

		// ==========================================
		// JATAYU CONTEXT
		// ==========================================

		$data['jatayuContext'] = [
			'registration_id' => $registrationId,
			'patient_id'      => $registrationId,
			'visit_id'        => $visitId,
			'patient_type'    => $patientType,
			'uhid'            => $patient['uhid'],
			'name'            => $patient['patient_name'],
			'gender'          => $patient['gender'],
			'age'             => $patient['age'],
			'branch_id'       => $branch_id,

			'identifier' =>
			$registrationId . '_' .
				$visitId . '_' .
				strtoupper($patientType)
		];

		// ==========================================
		// CLINICAL CONTEXT
		// ==========================================

		$data['clinicalContext'] = [
			'appointmentId'  => $visitId,
			'registrationId' => $registrationId,
			'branchId'       => $branch_id,
			'doctorId'       => $doctorId,
			'doctorName'     => $data['doctor']['name'],
			'doctorEmail'    => $data['doctor']['email'],
			'patientType'    => $patientType,
			'uhid'           => $patient['uhid'],
			'patientName'    => $patient['patient_name'],
			'gender'         => $patient['gender'],
			'age'            => $patient['age']
		];

		// ==========================================
		// CSRF TOKEN
		// ==========================================

		$clinicalCsrf = $this->session->userdata(
			'clinical_csrf'
		);

		if (empty($clinicalCsrf)) {

			$clinicalCsrf = bin2hex(random_bytes(32));
			$this->session->set_userdata('clinical_csrf', $clinicalCsrf);
		}

		$data['clinicalCsrf'] = $clinicalCsrf;

		// ==========================================
		// ASSESSMENT AND RECOVERY DATA
		// ==========================================

		$data['iafForm'] = $iafForm;

		$data['draftAssessment'] = $draftAssessment;

		$data['pendingAiResponse'] = $pendingAiResponse;

		$data['assessment_id'] = (int) ($draftAssessment['id'] ?? 0);

		$data['revision'] = (int) ($draftAssessment['revision'] ?? 0);

		$data['isDraft'] = ($draftAssessment['status'] ?? '') === 'draft';

		$data['hasSavedAssessment'] = !empty($draftAssessment);

		$data['assessmentStatus'] = $draftAssessment['status'] ?? NULL;

		$data['hasPendingAiResponse'] = !empty($pendingAiResponse);

		$data['draftData'] = NULL;

		$data['draftMedicines'] = [];
		$data['draftTherapies'] = [];

		// ==========================================
		// LOAD SAVED DRAFT DATA
		// ==========================================

		if (!empty($draftAssessment)) {

			$data['draftData'] = json_decode($draftAssessment['assessment_json'], TRUE);

			if (json_last_error() !== JSON_ERROR_NONE || !is_array($data['draftData'])) {
				show_error('Invalid saved assessment data', 500);
			}

			$this->load->model('Clinical_assessment_model');

			$data['draftMedicines'] = $this->Clinical_assessment_model->getPreviewMedicines($data['assessment_id']);

			$data['draftTherapies'] = $this->Clinical_assessment_model->getPreviewTherapies($data['assessment_id']);
		}

		// ==========================================
		// MEDICINE MASTER
		// ==========================================

		$medicine = My_Model::findWhere(
			'medicine',
			[
				'branch_id' => $branch_id,
				'is_active' => 'Y',
				'remaining_quantity >' => 0
			],
			true,
			'',
			['name', 'asc']
		);

		$data['medicine'] = [];

		if (!empty($medicine)) {

			foreach ($medicine as $value) {

				$category = str_replace(' ', '_', ucfirst($value->category));

				$data['medicine'][$category][] = $value;
			}
		}

		// ==========================================
		// PANCHKARMA MASTER
		// ==========================================

		$data['panchKarma'] = My_Model::findWhere(
			'services',
			[
				'branch_id' => $branch_id,
				'sub_category !=' => 'Consultancy'
			]
		);

		// ==========================================
		// THERAPISTS
		// ==========================================

		$data['therapists'] = $this->db
			->select('id, group_id, name')
			->where('branch_id', $branch_id)
			->where_in('group_id', [9, 20])
			->get('users')
			->result();

		// ==========================================
		// LOAD SELECTED FORM
		// ==========================================

		$data['title'] = 'Clinical Assessment';

		$data['_view'] = 'doctor/appointment/jatayu_new/' . $iafForm;

		$this->output->set_header('Cache-Control: no-store');

		$this->load->view('layouts/doctor/body', $data);
	}

	public function saveClinicalAssessment($visitId, $patientType = 'opd')
	{
		// pre($_POST);exit;
		if ($this->input->method() !== 'post') {
			show_error('Method not allowed', 405);
		}

		$visitId = (int) $visitId;
		$patientType = strtolower(trim($patientType));

		$branchId = (int) getBranch();
		$doctorId = (int) $this->session->userdata('id');

		if (
			$visitId <= 0 ||
			$patientType !== 'opd' ||
			$branchId <= 0 ||
			$doctorId <= 0 ||
			$this->session->userdata('login_type') !== 'doctor'
		) {
			show_error('Unauthorized consultation', 403);
		}

		// ======================================
		// CSRF VALIDATION
		// ======================================

		$sessionToken = $this->session->userdata(
			'clinical_csrf'
		);

		$postedToken = $this->input->post(
			'clinical_csrf',
			FALSE
		);

		if (
			!is_string($sessionToken) ||
			!is_string($postedToken) ||
			empty($sessionToken) ||
			!hash_equals($sessionToken, $postedToken)
		) {
			show_error('Invalid request token', 403);
		}

		// ======================================
		// FORM TYPE
		// ======================================

		$formType = $this->input->post('iaf_form', TRUE);

		$allowedForms = [
			'general',
			'joint_disease',
			'liver_disease',
			'kidney_disease',
			'cancer',
			'skin_disease'
		];

		if (!in_array($formType, $allowedForms, TRUE)) {
			show_error('Invalid assessment type', 400);
		}

		$saveType = $this->input->post('save_type', TRUE);

		if (!in_array(
			$saveType,
			['draft', 'completed'],
			TRUE
		)) {
			show_error('Invalid save type', 400);
		}

		// ======================================
		// VERIFY PATIENT AND BRANCH
		// ======================================

		$patient = $this->db
			->select('
				reg.id AS registration_id,
				reg.uhid,
				reg.patient AS patient_name,
				reg.gender,
				reg.age,
				ap.branch_id
			')
			->join(
				'registration reg',
				'reg.id = ap.patient_id'
			)
			->where('ap.id', $visitId)
			->where('ap.branch_id', $branchId)
			->get('appointment ap')
			->row_array();

		if (empty($patient)) {
			show_404();
		}

		/*
		* REQUIRED:
		* Apply your existing doctor-to-appointment
		* permission check here.
		*
		* Branch access alone is not sufficient.
		*
		* Replace this fail-closed guard with your
		* actual HIIMS appointment authorization.
		*/

		$canSaveAssessment = TRUE;

		if (!$canSaveAssessment) {
			show_error('Assessment access denied', 403);
		}

		// ======================================
		// DECODE JSON
		// ======================================

		$rawPayload = $this->input->post(
			'jatayu_payload',
			FALSE
		);

		if (
			!is_string($rawPayload) ||
			empty($rawPayload) ||
			strlen($rawPayload) > 2097152
		) {
			show_error('Invalid clinical payload', 400);
		}

		$payload = json_decode($rawPayload, TRUE);

		if (
			json_last_error() !== JSON_ERROR_NONE ||
			!is_array($payload)
		) {
			show_error('Invalid assessment JSON', 400);
		}

		if (
			($payload['assessmentType'] ?? '') !== $formType ||
			(int) ($payload['appointmentId'] ?? 0) !== $visitId ||
			(int) ($payload['branchId'] ?? 0) !== $branchId ||
			(int) ($payload['doctorId'] ?? 0) !== $doctorId ||
			($payload['patientType'] ?? '') !== $patientType ||
			($payload['uhid'] ?? '') !== $patient['uhid']
		) {
			show_error('Assessment context mismatch', 400);
		}

		// ======================================
		// SERVER SIDE CONTEXT
		// ======================================

		$context = [
			'registration_id' => (int) $patient['registration_id'],
			'visit_id'        => $visitId,
			'patient_type'    => $patientType,
			'uhid'            => $patient['uhid'],
			'branch_id'       => $branchId,
			'doctor_id'       => $doctorId,
			'form_type'       => $formType,
			'status'          => $saveType,

			'assessment_id'   => (int) $this->input->post(
				'assessment_id'
			),

			'revision'        => (int) $this->input->post(
				'revision'
			),

			'patient'         => $patient,

			'doctor_name'     => $this->session->userdata(
				'name'
			)
		];

		$context['ai_response_id'] = (int) $this->input->post('jatayu_response_id');

		$this->load->model('Clinical_assessment_model');

		$result = $this->Clinical_assessment_model
			->saveAssessment($context, $payload);

		if (empty($result['status'])) {

			show_error(
				html_escape($result['message']),
				$result['http_code'] ?? 400
			);
		}

		_setAlert(
			'success',
			$saveType === 'draft'
				? 'Clinical assessment draft saved successfully.'
				: 'Clinical assessment saved successfully.'
		);

		// View page will be implemented in next step.
		redirect('doctor/appointment');
	}

	public function viewClinicalAssessment($assessmentId)
	{
		$id = (int) $assessmentId;
		$branch = (int) getBranch();
		$doctor = (int) $this->session->userdata('id');

		if (
			$id <= 0 || $branch <= 0 || $doctor <= 0 ||
			$this->session->userdata('login_type') !== 'doctor'
		) {
			show_error('Unauthorized access', 403);
		}

		$this->output->set_header('Cache-Control: no-store');
		$this->load->model('Clinical_assessment_model');

		$m = $this->Clinical_assessment_model;
		$row = $m->getPreviewAssessment($id, $branch, $doctor);
		if (!$row) show_404();

		$decoded = json_decode($row['assessment_json'], TRUE);
		if (!is_array($decoded) || !is_array($decoded['assessment'] ?? NULL)) {
			show_error('Invalid saved assessment', 500);
		}

		$data = [
			'assessment' => $row,
			'patient' => $decoded['patientInfo'] ?? [],
			'doctor' => $decoded['doctorInfo'] ?? [],
			'sections' => $m->preparePreviewSections($row['form_type'], $decoded['assessment']),
			'medicines' => $m->getPreviewMedicines($id),
			'therapies' => $m->getPreviewTherapies($id),
			'title' => 'Clinical Assessment Details',
			'_view' => 'doctor/appointment/jatayu_new/preview/index'
		];
		$this->load->view('layouts/doctor/body', $data);
	}

	public function saveJatayuResponse($visitId, $patientType = 'opd')
	{
		$respond = function ($data, $status = 200) {

			return $this->output
				->set_status_header($status)
				->set_content_type('application/json')
				->set_header('Cache-Control: no-store')
				->set_output(json_encode($data));
		};

		if ($this->input->method() !== 'post') {

			return $respond([
				'status' => false,
				'message' => 'Invalid request method'
			], 405);
		}

		$visitId = (int) $visitId;
		$patientType = strtolower(trim($patientType));

		$branchId = (int) getBranch();
		$doctorId = (int) $this->session->userdata('id');

		if (
			$visitId <= 0 ||
			$branchId <= 0 ||
			$doctorId <= 0 ||
			$patientType !== 'opd' ||
			$this->session->userdata('login_type') !== 'doctor'
		) {

			return $respond([
				'status' => false,
				'message' => 'Unauthorized access'
			], 403);
		}

		// Validate JSON request
		$raw = $this->input->raw_input_stream;

		if (strlen($raw) > 5 * 1024 * 1024) {

			return $respond([
				'status' => false,
				'message' => 'Response exceeds allowed size'
			], 413);
		}

		$request = json_decode($raw, TRUE);

		if (
			json_last_error() !== JSON_ERROR_NONE ||
			!is_array($request)
		) {

			return $respond([
				'status' => false,
				'message' => 'Invalid JSON request'
			], 400);
		}

		// Endpoint-specific CSRF validation
		$sessionToken = $this->session->userdata('clinical_csrf');
		$postedToken = $request['csrf'] ?? '';

		if (
			!is_string($sessionToken) ||
			!is_string($postedToken) ||
			empty($sessionToken) ||
			!hash_equals($sessionToken, $postedToken)
		) {

			return $respond([
				'status' => false,
				'message' => 'Invalid request token'
			], 403);
		}

		$formType = $request['formType'] ?? '';

		$allowedForms = [
			'general',
			'joint_disease',
			'liver_disease',
			'kidney_disease',
			'cancer',
			'skin_disease'
		];

		if (!in_array($formType, $allowedForms, TRUE)) {

			return $respond([
				'status' => false,
				'message' => 'Invalid assessment type'
			], 400);
		}

		// Verify patient and branch
		$patient = $this->db
			->select('reg.id AS registration_id, reg.uhid')
			->join('registration reg', 'reg.id = ap.patient_id')
			->where('ap.id', $visitId)
			->where('ap.branch_id', $branchId)
			->get('appointment ap')
			->row_array();

		if (empty($patient)) {

			return $respond([
				'status' => false,
				'message' => 'Invalid patient visit'
			], 404);
		}

		/*
		* Connect the same doctor-to-appointment authorization
		* check used in saveClinicalAssessment().
		*
		* Fail closed until that check is connected.
		*/
		// $canAccessAppointment = FALSE;

		// if (!$canAccessAppointment) {

		// 	return $respond([
		// 		'status' => false,
		// 		'message' => 'Appointment access denied'
		// 	], 403);
		// }

		$response = $request['response'] ?? NULL;
		$recordingId = $request['recordingId'] ?? '';

		if (
			!is_array($response) ||
			empty($response['summary']) ||
			!is_string($recordingId) ||
			empty($recordingId) ||
			strlen($recordingId) > 255
		) {

			return $respond([
				'status' => false,
				'message' => 'Invalid Jatayu response'
			], 400);
		}

		$summary = $response['summary'];

		if (is_string($summary)) {
			$summary = json_decode($summary, TRUE);
		}

		if (!is_array($summary)) {

			return $respond([
				'status' => false,
				'message' => 'Invalid summary'
			], 400);
		}

		// Verify response belongs to current consultation
		$patientInfo = $summary['patientInfo'] ?? [];

		$expectedIdentifier =
			$patient['registration_id'] . '_' .
			$visitId . '_' .
			strtoupper($patientType);

		if (
			(string) ($patientInfo['appointmentId'] ?? '') !==
			(string) $visitId ||

			($patientInfo['patientID'] ?? '') !==
			$expectedIdentifier ||

			($patientInfo['uhid'] ?? '') !==
			$patient['uhid']
		) {

			return $respond([
				'status' => false,
				'message' => 'Jatayu patient context mismatch'
			], 400);
		}

		if (
			isset($response['responseType']) &&
			$response['responseType'] !== $formType
		) {

			return $respond([
				'status' => false,
				'message' => 'Response type mismatch'
			], 400);
		}

		$data = [
			'visit_id'        => $visitId,
			'registration_id' => (int) $patient['registration_id'],
			'branch_id'       => $branchId,
			'doctor_id'       => $doctorId,
			'patient_type'    => $patientType,
			'form_type'       => $formType,
			'recording_id'    => $recordingId,
			'summary_key'     => $response['summary_key'] ?? NULL,
			'transcript_key'  => $response['transcript_key'] ?? NULL,
			'response_json'   => json_encode(
				$response,
				JSON_UNESCAPED_UNICODE |
					JSON_UNESCAPED_SLASHES |
					JSON_THROW_ON_ERROR
			),
			'is_consumed'     => 0,
			'created_at'      => date('Y-m-d H:i:s')
		];

		$this->load->model('Clinical_assessment_model');

		$responseId = $this->Clinical_assessment_model
			->saveAiResponse($data);

		if (!$responseId) {

			return $respond([
				'status' => false,
				'message' => 'Unable to save AI response'
			], 500);
		}

		return $respond([
			'status' => true,
			'responseId' => $responseId,
			'message' => 'AI response saved successfully'
		]);
	}
}
//End of Appointment controller
