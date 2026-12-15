<?php

/**
 * Desc:AjaxData Controller
 *
 */
class Ajaxdata extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->model('Patient_model');
		$this->load->model('Room_model');
		$this->load->model('Branch_model');
		$this->load->model('Razarpay_pos_machine_model');
		$this->load->model('Appointment_model');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
	}

	/**
	 * get branch doctor
	 */

	public function get_branch_doctors()
	{
		$branchid = $this->input->get('branch_id');
		$this->db->where('branch_id', $branchid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('doctor')->result_array();
		echo json_encode($result);
	}

	/**
	 * get payment type price by category id
	 */

	public function get_payment_category_price()
	{
		$catid = $this->input->get('payment_category_id');
		$this->db->where('id', $catid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('payment_category')->row_array();
		echo json_encode($result);
	}

	/**
	 * get payment sub category by parent category id
	 */

	public function get_payment_sub_category_by_parent()
	{
		$catid = $this->input->get('payment_cat_id');
		$this->db->where('parent_id', $catid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('payment_category')->result_array();
		echo json_encode($result);
	}

	/**
	 * get room by branch and floor
	 */

	public function get_room_by_brancfloor()
	{
		$branch_id = $this->input->get('branch_id');
		$floor_id = $this->input->get('floor_id');
		$this->db->where('branch_id', $branch_id);
		$this->db->where('floor_id', $floor_id);
		$this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('room')->result_array();
		echo json_encode($result);
	}

	/**
	 * get bed list by room id
	 */

	public function get_available_beds_by_room()
	{
		$room_id = $this->input->get('room_id');
		$this->db->where('room_id', $room_id);
		$this->db->where('available', 'yes');
		$this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('beds')->result_array();
		echo json_encode($result);
	}

	/**
	 * check register patient already exist or not
	 */

	public function check_register_patient_exist()
	{
		$branchId = $this->session->userdata('login_branch');
		$contact_number = $this->input->get('contact_number');
		$this->db->select('registration.id as pid, registration.uhid, registration.patient, registration.contact_number, DATE_FORMAT(registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->where('contact_number', $contact_number);
		//$this->db->where('branch_id',$branchId);
		$result = $this->db->get('registration')->result_array();
		if (empty($result)) {
			$this->db->select('id');
			$this->db->where('contact_number', $contact_number);
			$this->db->where('status', 'active');
			$result = $this->db->get('user_leads')->row_array();
			if (empty($result)) {
				$this->db->select('id as pre_booking_id');
				$this->db->where('contact_number', $contact_number);
				//$this->db->where('branch_id',$branchId);
				$this->db->where('status', 'active');
				$result = $this->db->get('pre_booking')->row_array();
			}
			if (empty($result)) {
				$this->db->select('name, age, gender, patient_state, patient_address,opd_token');
				$this->db->where('contact_no', $contact_number);
				$this->db->where('DATE(created_at)', date('Y-m-d')); // filter by today
				$this->db->where('type', 'opd_patient'); // case-insensitive match
				$this->db->order_by('id', 'desc');
				$this->db->limit(1);
				$result = $this->db->get('patient_entry')->row_array();
			}
		}

		if ($result && isset($result[0]['uhid'])) {
			foreach ($result as $key => $value) {
				$appointment = $this->db->select('date_app, created_at, id, "appointment" as visit')
					->where(['uhid' => $value['uhid'], 'branch_id' => $branchId, 'status' => 'active'])
					->order_by('created_at', 'desc')
					->get('appointment')
					->row();
				if(!$appointment){
					$appointment = $this->db->select('DATE(created_at) as date_app, DATE(created_at) as created_at, id, "patient" as visit')
					->where(['uhid' => $value['uhid'], 'branch_id' => $branchId, 'status' => 'active'])
					->order_by('created_at', 'desc')
					->get('patient')
					->row();
				}

				if ($appointment) {
					$result[$key]['date_app'] = ($appointment->date_app && $appointment->date_app != '0000-00-00')
						? $appointment->date_app
						: $appointment->created_at;

					$result[$key]['appointment_id'] = $appointment->id;
					$result[$key]['visit'] = $appointment->visit;
					$result[$key]['todayAlreadyRevisit'] = ($result[$key]['date_app'] == date('Y-m-d')) ? 1 : 0;
				}
			}
		}
		echo json_encode($result);
	}

	/**
	 * check pre register patient already exist or not
	 */

	public function check_pre_register_patient_exist()
	{
		$branchId = $this->session->userdata('login_branch');
		$contact_number = $this->input->get('contact_number');
		$this->db->select('pre_registration.id as pid, pre_registration.uhid, pre_registration.patient, pre_registration.contact_number, pre_registration.booking_type, pre_registration.lead_type, DATE_FORMAT(pre_registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		// $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
		$this->db->group_start();
		$this->db->where('pre_registration.contact_number', $contact_number);
		$this->db->or_where('pre_registration.alternate_number', $contact_number);
		$this->db->group_end();
		// $this->db->where('pre_registration.himms_booking_followup_checked =', null);
		//$this->db->where('branch_id',$branchId);
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		if (empty($result)) {
			$this->db->select('id');
			$this->db->where('contact_number', $contact_number);
			$this->db->where('status', 'active');
			$result = $this->db->get('user_leads')->row_array();
		}
		// echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * check pre register patient already exist or not
	 */

	public function check_pre_register_patient_exist_without_followup()
	{
		$branchId = $this->session->userdata('login_branch');
		$contact_number = $this->input->get('contact_number');
		$leadType = array('vopd', 'himms', 'clinic');
		$this->db->select('pre_registration.id as pid, pre_registration.uhid, pre_registration.patient, pre_registration.contact_number, pre_registration.booking_type, pre_registration.lead_type, pre_registration.himms_booking_followup_checked, DATE_FORMAT(pre_registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		// $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
		$this->db->where('pre_registration.contact_number', $contact_number);
		$this->db->where_in('pre_registration.lead_type', $leadType);
		$this->db->group_start();
		$this->db->or_where('pre_registration.himms_booking_followup_checked =', null);
		// $this->db->where('pre_registration.lead_type !=', 'Enquiry');
		// $this->db->where('pre_registration.lead_type !=', 'Followup');
		$this->db->or_where('pre_registration.booking_type !=', 'clinic_address_given');
		$this->db->group_end();
		// //$this->db->where('branch_id',$branchId);
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		if (empty($result)) {
			$this->db->select('id');
			$this->db->where('contact_number', $contact_number);
			$this->db->where('status', 'active');
			$result = $this->db->get('user_leads')->row_array();
		}
		// echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * check register patient already exist or not
	 */

	public function check_register_patient_exist_by_adhar()
	{
		$branchId = $this->session->userdata('login_branch');
		$adhar_number = $this->input->get('adhar_number');
		$this->db->where('aadhar_card_no', $adhar_number);
		//$this->db->where('branch_id',$branchId);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('registration')->row_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * get doctor fee by id
	 */

	public function get_doctor_opd_fee()
	{
		$doctor_id = $this->input->get('doctor_id');
		$this->db->select('opd_fee');
		$this->db->order_by('id', 'desc');
		$this->db->where('id', $doctor_id);
		$result = $this->db->get('doctor')->row_array();
		echo json_encode($result);
	}

	/**
	 * get therapy fee by category
	 */

	public function get_service_by_category()
	{
		$patient_type = $this->input->get('patient_type');
		$category = $this->input->get('category');
		$branch_id = $this->input->get('branch_id');
		$this->db->where('category', $category);
		$this->db->where('branch_id', $branch_id);
		$this->db->where('is_active', 'Y');
		$this->db->where('is_product_mapped', 'Y');
		// therapy_billing
		if(($patient_type == 'ipd' || $patient_type == 'day_care')) { //  && in_array($branch_id, THERAPY_BRANCH)
			$this->db->group_start();
				$this->db->where('main_category !=', 'Panchakarma'); // does not include therapies
				$this->db->or_where('main_category IS NULL', null, false);
				$this->db->or_where('main_category', '');
			$this->db->group_end();
		}
		// $this->db->where('custom_pricing', 0);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('services')->result_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	public function get_detail_by_pincode()
	{
		$pinCode = $this->input->get('pinCode');
		$this->db->select('area.*, tehsil.name as tehsil_name,districts.id as district_id,districts.name as districts_name,states.id as state_id,states.name as state_name');
		$this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->where('area.pincode', $pinCode);
		$this->db->order_by('id', 'asc');
		$pinCodeArr = $this->db->get('area')->result_array();
		//$pinCodeArr = file_get_contents("http://postalpincode.in/api/pincode/$pinCode");
		//$State=$decoded_json->PostOffice[0]->State;
		//$circle=$decoded_json->PostOffice[0]->Circle;
		if (!empty($pinCodeArr)) {
			$finalArray = array();
			$finalArray['area'] = $pinCodeArr;
			$districtsArry = $this->get_districts_by_state_id($pinCodeArr[0]['state_id']);
			$tehsilArry = $this->get_tehsil_by_district_id($pinCodeArr[0]['district_id']);
			$finalArray['districts'] = $districtsArry;
			$finalArray['tehsil'] = $tehsilArry;
			echo json_encode($finalArray);
		} else {
			return false;
		}
	}

	public function get_districts_by_state_id($state_id)
	{
		$this->db->select('districts.*');
		$this->db->where('state_id', $state_id);
		$this->db->order_by('id', 'asc');
		$pinCodeArr = $this->db->get('districts')->result_array();
		return $pinCodeArr;
	}

	public function get_tehsil_by_district_id($district_id)
	{
		$this->db->select('tehsil.*');
		$this->db->where('district_id', $district_id);
		$this->db->order_by('id', 'asc');
		$pinCodeArr = $this->db->get('tehsil')->result_array();
		return $pinCodeArr;
	}

	public function get_state_by_country()
	{
		$country_id = $this->input->get('country_id');
		$this->db->select('states.*');
		$this->db->where('country_id', $country_id);
		$this->db->order_by('id', 'asc');
		$stateArr = $this->db->get('states')->result_array();
		//echo $this->db->last_query();
		echo json_encode($stateArr);
	}

	public function get_districts_by_state()
	{
		$state_id = $this->input->get('state_id');
		$this->db->select('districts.*');
		$this->db->where('state_id', $state_id);
		$this->db->order_by('id', 'asc');
		$distArr = $this->db->get('districts')->result_array();
		//echo $this->db->last_query();
		echo json_encode($distArr);
	}

	public function get_tehsil_by_district()
	{
		$city_id = $this->input->get('city_id');
		$this->db->select('tehsil.*');
		$this->db->where('district_id', $city_id);
		$this->db->order_by('id', 'asc');
		$tehsilArr = $this->db->get('tehsil')->result_array();
		//echo $this->db->last_query();
		echo json_encode($tehsilArr);
	}

	public function get_area_by_tehsil()
	{
		$tehsil_id = $this->input->get('tehsil_id');
		$this->db->select('area.*');
		$this->db->where('tehsil_id', $tehsil_id);
		$this->db->order_by('id', 'asc');
		$areaArr = $this->db->get('area')->result_array();
		//echo $this->db->last_query();
		echo json_encode($areaArr);
	}

	public function delete_room_image()
	{
		$room_id = $this->input->get('room_id');
		$image_path = $this->input->get('image_path');
		$roomData = $this->Room_model->get_room($room_id);
		$roomImages = unserialize($roomData['room_images']);
		if (($key = array_search($image_path, $roomImages)) !== false) {
			unset($roomImages[$key]);
		}
		$params = array('room_images' => serialize($roomImages));
		$result = $this->Room_model->update_room($room_id, $params);
		if ($result) {
			echo true;
		} else {
			return false;
		}
	}

	public function get_expense_subcategory()
	{
		$expenseCategory = $this->input->get('expense_category');
		$this->db->where('parent_category', $expenseCategory);
		$this->db->order_by('id', 'ASC');
		$result = $this->db->get('expense_category')->result_array();
		echo json_encode($result);
	}

	public function get_diagnosis_subcategory()
	{
		$diagnosisCategory = $this->input->get('diagnose_category');
		$this->db->where('parent_id', $diagnosisCategory);
		$this->db->order_by('id', 'ASC');
		$result = $this->db->get('diagnosis')->result_array();
		echo json_encode($result);
	}

	/**
	 * get branch doctor
	 */

	public function search_patient_uhid()
	{
		$uhid = $this->input->get('uhid');
		$this->db->where('uhid', $uhid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('registration')->result_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * check barcode by available or not
	 */

	public function get_medicine_barcode()
	{
		$branch_id = $this->input->get('branch_id');
		$product_id = $this->input->get('product_id');
		$barcode = $this->input->get('barcode');
		$this->db->where('branch_id', $branch_id);
		$this->db->where('product_id', $product_id);
		$this->db->where('barcode', $barcode);
		$this->db->where('status', 'active');
		$result = $this->db->from('medicine_barcode_detail')->count_all_results();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * get medicine by medicine id
	 */

	public function get_medicine_byid()
	{
		$medicine_id = $this->input->get('medicine_id');
		$this->db->where('id', $medicine_id);
		$result = $this->db->get('medicine')->row_array();
		echo json_encode($result);
	}

	/**
	 * get branch doctor
	 */

	public function get_service_byid()
	{
		$service_id = $this->input->get('service_id');
		$this->db->where('id', $service_id);
		$result = $this->db->get('services')->row_array();
		echo json_encode($result);
	}

	/**
	 * get branch category medicine
	 */

	public function get_category_medicine()
	{
		$branchid = $this->input->get('branch_id');
		$medicineCategory = $this->input->get('medicine_category');
		$this->db->where('branch_id', $branchid);
		$this->db->where('category', $medicineCategory);
		$this->db->where('quantity >', 0);
		$this->db->where('remaining_quantity >', 0);
		$this->db->where('is_active', 'Y');
		$this->db->where('is_product_mapped', 'Y');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('medicine')->result_array();
		echo json_encode($result);
	}

	function check_customer_order_exist()
	{
		$branchId = $this->session->userdata('login_branch');
		$contact_number = $this->input->get('contact_number');
		$this->db->order_by('id', 'desc');
		$this->db->where('contact_no', $contact_number);
		$this->db->where('branch_id', $branchId);
		$result = $this->db->from('orders')->count_all_results();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * get branch doctor
	 */

	public function get_branch_package()
	{
		$branchid = $this->input->get('branch_id');
		$this->db->where('branch_id', $branchid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('package')->result_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	/**
	 * Details package
	 * @param $id - primary key to get record
	 *
	 */
	function get_package_details()
	{
		$packageid = $this->input->get('package_id');
		$this->db->where('id', $packageid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('package')->row_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	function get_beds_details()
	{
		$branch_id = $this->input->get('branch_id');
		$avb_status = $this->input->get('available_status');
		if ($branch_id > 0) {
			$this->db->where('branch_id', $branch_id);
		}
		$this->db->where('status', 'active');
		$this->db->where('available', $avb_status);
		$result = $this->db->from("beds")->count_all_results();
		// $result = $this->db->get('beds')->row_array();
		// echo $this->db->last_query();
		echo json_encode(array('total_beds' => $result));
	}

	public function get_medicine_quantity_byid()
	{
		$medicine_id = $this->input->get('medicine_id');
		$this->db->select('remaining_quantity');
		$this->db->where('id', $medicine_id);
		$result = $this->db->get('medicine')->row_array();
		echo json_encode($result);
	}

	/**
	 * Doctor profile document ajax delete
	 * @param $id - primary key to get record
	 *
	 */
	public function remove_doctor_attachment_byid()
	{
		$getKeyID = $this->input->get('key_id');
		$getDoctorID = $this->input->get('doctor_id');
		$image_path = $this->input->get('image_path');
		$this->db->select('attachment');
		$this->db->where('id', $getDoctorID);
		$result = $this->db->get('doctor')->row_array();
		$attachments = unserialize($result['attachment']);
		unset($attachments[$getKeyID]);
		unlink(FCPATH . 'public/' . $image_path);
		$params = array('attachment' => serialize($attachments));
		$this->db->where('id', $getDoctorID);
		$status = $this->db->update('doctor', $params);
		if ($status) {
			$response = 'true';
		} else {
			$response = 'false';
		}
		echo $response;
	}

	public function get_diet_plan_by_id_ajax()
	{
		$getDietPlan = $this->input->get('diet_plan_id');
		$getAppointmentId = $this->input->get('appointment_id');
		// echo json_encode(array('diat_plan'=>$getDietPlan, 'appointment_id'=>$getAppointmentId)); die;
		$this->db->select('registration.*,registration.patient,registration.age,registration.weight,registration.height,appointment.diagnosis,doctor.name,branch.name as branch_name,diet_plan.id as diet_plan_id, diet_plan.decoction,diet_plan.dinner_time,diet_plan.sleeping_time,diet_plan.wakeup_time,diet_plan.little_millet,diet_plan.barnyard_millet,diet_plan.kodo_millet,diet_plan.foxtail_millet,diet_plan.browntop_millets');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		$this->db->join('diet_plan', 'diet_plan.patient_id=appointment.id', 'left');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		$this->db->where('appointment.id', $getAppointmentId);
		$this->db->where('diet_plan.id', $getDietPlan);
		$result = $this->db->get('appointment')->row_array();
		$result['action'] = 'get_by_ajax';
		$result['decoction_parsed'] = unserialize(stripslashes($result['decoction']));

		// $result = $this->db->get_where('diet_plan',array('id'=>$id))->row_array();
		echo json_encode($result);
	}

	public function remove_patient_payment_receipt_byid()
	{
		$getPatientID = $this->input->get('patient_id');
		$getVideoID = $this->input->get('video_id');
		$image_path = $this->input->get('image_path');
		$this->db->select('id,video_id,receipt_url');
		$this->db->where('video_id', $getVideoID);
		$result = $this->db->get('video_payment')->row_array();
		if ($result) {
			$videoPaymentId = $result['id']; //die;
			unlink(FCPATH . 'public/' . $image_path);
			$params = array('receipt_url' => null);
			$this->db->where('id', $videoPaymentId);
			$status = $this->db->update('video_payment', $params);
			if ($status) {
				$response = 'true';
			} else {
				$response = 'false';
			}
		}
		// $attachments=unserialize($result['attachment']);
		// unset($attachments[$getKeyID]);

		echo $response;
	}

	public function remove_patient_report_byid()
	{
		$getVideoID = $this->input->get('video_id');
		$image_path = $this->input->get('image_path');
		$this->db->select('id,patient_report');
		$this->db->where('id', $getVideoID);
		$result = $this->db->get('video')->row_array();
		// echo $this->db->last_query();
		if ($result) {
			$videoPaymentId = $result['id']; //die;
			$patient_report = $result['patient_report'];
			//unlink(FCPATH .'public/'.$image_path);
			// $patient_report = implode("",$result['patient_report']);
			$patient_report = explode(",", $patient_report);
			// print_r($patient_report); die;
			// echo $image_path; die;
			$key = array_search($image_path, $patient_report, true);
			if ($key !== false) {
				unset($patient_report[$key]);
			}
			// print_r($patient_report); die;
			$params = array('patient_report' => json_decode($patient_report));
			$this->db->where('id', $videoPaymentId);
			$status = $this->db->update('video', $params);
			if ($status) {
				$response = 'true';
			} else {
				$response = 'false';
			}
		}
		// $attachments=unserialize($result['attachment']);
		// unset($attachments[$getKeyID]);

		echo $response;
	}

	function add_duty_admin_group()
	{
		$employeeID = $this->input->get('employee_id');
		$adminEmpID = $this->input->get('admin_emp_id');
		$adminGroupID = $this->input->get('admin_group_id');
		$params = array('duty_admin_emp' => $adminEmpID);
		$this->db->where('emp_id', $employeeID);
		if ($adminGroupID == 3) {
			$status = $this->db->update('doctor', $params);
		} elseif ($adminGroupID == 4) {
			$status = $this->db->update('nurse', $params);
		} else {
			$status = $this->db->update('users', $params);
		}
		//echo $this->db->last_query();
		if ($status) {
			$response = 'true';
		} else {
			$response = 'false';
		}
		echo $response;
	}

	function pay_doctor_referrals_ajax()
	{
		$getRefferalID = trim($this->input->post('referral_id'));
		$getUhid = trim($this->input->post('uhid'));
		// echo $getRefferalID."uhid: ".$getUhid;
		$referralId = explode(",", $getRefferalID);
		foreach ($referralId as $key => $val) {
			$refID = $val;

			$this->db->select('id,advance_amount_status');
			$this->db->where('id', $refID);
			$this->db->where('advance_amount_status =', 'unpaid');
			$result = $this->db->get('doctor_referral_amount_list')->row_array();
			if ($result['advance_amount_status'] == "unpaid") {
				// echo $refID;
				$params = array(
					'advance_amount_status' => 'paid',
				);

				$this->db->where('id', $refID);
				$status = $this->db->update('doctor_referral_amount_list', $params);
				$db_error = $this->db->error();
				if (!empty($db_error['code'])) {
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				// $status = array(array('id' => $refID, 'advance_amount_status' => 'paid'));
				// echo json_encode($status);
				echo $refID;
			}
		}
		// $this->db->select('orders.*');
		// $this->db->where_in('patient_uhid',[$getUhid]);
		// $this->db->where('status !=', '2');
		// $this->db->where('delivery_status !=', 'cancelled');
		// $this->db->where('patient_admit_type =', 'ipd');
		// $result = $this->db->get('orders')->row_array();
		// echo $this->db->last_query();
	}

	function pay_doctor_referrals_pending_amount_ajax()
	{
		$getRefferalID = trim($this->input->post('referral_id'));
		$getUhid = trim($this->input->post('uhid'));
		// echo $getRefferalID."uhid: ".$getUhid;
		$referralId = explode(",", $getRefferalID);
		foreach ($referralId as $key => $val) {
			$refID = $val;

			$this->db->select('id,status');
			$this->db->where('id', $refID);
			$this->db->where('status =', 'unpaid');
			$result = $this->db->get('doctor_referral_amount_list')->row_array();
			if ($result['status'] == "unpaid") {
				// echo $refID;
				$params = array(
					'status' => 'paid',
				);

				$this->db->where('id', $refID);
				$status = $this->db->update('doctor_referral_amount_list', $params);
				$db_error = $this->db->error();
				if (!empty($db_error['code'])) {
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				echo $refID;
			}
		}
	}

	public function update_total_amount()
	{
		$getUhid = trim($this->input->post('setUhid'));
		$getReferralId = trim($this->input->post('referral_id'));
		$this->db->select('orders.*');
		$this->db->where('patient_uhid', $getUhid);
		$result = $this->db->get('orders')->row_array();
		// print_r($result); die;
		if ($result) {
			$getBranch = $this->Branch_model->get_branch($result['branch_id']);
			$getAdvanceAmount = $getBranch['advanced_referral_amount'];
			$commissionInPercent = $getBranch['referral_amount_in_percent'];
			$totalOrderAmount = $result['order_price'];
			$calculateCommissionInPercent = ($commissionInPercent / 100) * $totalOrderAmount;
			$pendingAmount = $getAdvanceAmount - $calculateCommissionInPercent;

			$params = array(
				'total_order_amount' => $totalOrderAmount,
				'commission_amount' => $calculateCommissionInPercent,
				'pending_amount' => $pendingAmount,
				'status' => 'unpaid',
			);
			// echo "total: ".$totalOrderAmount." percent: ".$calculateCommissionInPercent." pending: ".$pendingAmount;
			$this->db->where('id', $getReferralId);
			$status = $this->db->update('doctor_referral_amount_list', $params);
		} else {
			echo "sorry no data found";
		}
	}

	public function add_pharmacist_medicine()
	{
		$medicine_id = $this->input->get('medicine_id');
		$doctor_id = $this->input->get('doctor_id');
		$this->db->select('id,product_id,name,price');
		$this->db->where('id', $medicine_id);
		$result = $this->db->get('medicine')->row_array();
		if ($result) {
			$data['medicine'] = $result;
			$result2 = $this->db->select('id,name')->from('doctor')->where('id', $doctor_id)->get()->row_array();
			$data['doctor'] = $result2;
			echo json_encode($data);
		}
	}

	/**
	 * check pre booking register patient already exist or not
	 */

	public function check_pre_bboking_patient_exist()
	{
		$branchId = $this->session->userdata('login_branch');
		$contact_number = $this->input->get('contact_number');
		$this->db->select('pre_booking.id as pid, pre_booking.patient, pre_booking.contact_number, DATE_FORMAT(pre_booking.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$this->db->where('pre_booking.contact_number', $contact_number);
		$this->db->where('pre_booking.status', 'active');
		$this->db->order_by('pre_booking.id', 'desc');
		$result = $this->db->get('pre_booking')->row_array();
		if (empty($result)) {
			$this->db->select('user_leads.id, user_leads.patient_name as patient,user_leads.contact_number, DATE_FORMAT(user_leads.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
			$this->db->join('branch', 'branch.id=user_leads.branch_id', 'LEFT');
			$this->db->where('user_leads.contact_number', $contact_number);
			$this->db->where('user_leads.status', 'active');
			$this->db->order_by('user_leads.id', 'desc');
			$result = $this->db->get('user_leads')->row_array();
		}
		echo json_encode($result);
	}

	function update_user_previous_entry_permission()
	{
		$user_id = $this->input->get('user_id');
		$is_checked = $this->input->get('is_checked');
		if ($is_checked == 'true') {
			$permission_date = date('Y-m-d');
			$params = array('previous_entry_permission' => $is_checked, 'permission_date' => $permission_date);
		} else {
			$params = array('previous_entry_permission' => $is_checked, 'permission_date' => '');
		}
		$this->db->where('id', $user_id);
		$status = $this->db->update('users', $params);
		//echo $this->db->last_query();	
		if ($status) {
			$response = 'true';
		} else {
			$response = 'false';
		}
		echo $response;
	}

	public function get_camp_doctor_bydate()
	{
		$campDate = $this->input->get('camp_date');
		$this->db->where('camp_date', date("Y-m-d", strtotime($campDate)));
		$this->db->group_by('doctor_id');
		$result = $this->db->get('camp_doctors')->result_array();
		echo json_encode($result);
	}

	function generate_pos_manchine_service_request()
	{
		$payment_method  		 = $this->input->post('payment_method');
		$amount          		 = $this->input->post('amount');
		$branch_id       		 = $this->input->post('branch_id');
		$uhid       	 		 = $this->input->post('uhid');
		$contact_number       	 = $this->input->post('contact_number');
		$user_id                 = $this->session->userdata('id');
		$group_id   			 = $this->session->userdata('group_id');
		$patient_type   		 = $this->input->post('patient_type');
		$formData 				 = $this->input->post('formData');
		$appointment_id 		 = $this->input->post('appointment_id');
		$payment_type 		     = $this->input->post('payment_type');

		$formData_array = [];

		if (!empty($formData)) {
			parse_str($formData, $formData_array);
		}

		// // Test -- Bypassed
		// echo json_encode([
		// 	// 'error'   => 'error',
		// 	'success' => 'success',
		// 	'message' => 'Payment request generated successfully',
		// 	'p2pRequestId' => 'TEST1234567890',
		// 	'bill_no' => 'SB1234567890',
		// ]);exit;

		session_write_close();

		if ($payment_method === 'razarpay_pos_mancine'  && !empty($amount)) {
			header("Content-Type: application/json");
			header("Pragma: no-cache");
			header("Cache-Control: no-cache");
			header("Expires: 0");

			$this->db->select('razarpay_pos_machine.*');
			$this->db->join('razarpay_pos_machine_users b', 'b.machine_id = razarpay_pos_machine.id AND b.user_id = ' . (int)$user_id, 'inner');

			$this->db->where('branch_id', $branch_id);

			$this->db->where('status', 'active');
			$this->db->order_by('razarpay_pos_machine.id', 'desc');
			$query = $this->db->get('razarpay_pos_machine');
			$result = $query->result_array();
			if ($query->num_rows() > 0) {
				try {
					$razarpayTid = $this->Razarpay_pos_machine_model->stringDecrypt($result[0]['razarpayTid'], 'hiims_tid_2025@');
					$deviceId 	 = $this->Razarpay_pos_machine_model->stringDecrypt($result[0]['deviceId'], 'hiims_deviceId_2025@');

					$deviceId	 = $deviceId . "|ezetap_android";
					/** Live machine test for set amount 1 rs */
					if (defined('RAZARPAY_TEST_AMOUNT') && !empty(RAZARPAY_TEST_AMOUNT)) {
						$amount = RAZARPAY_TEST_AMOUNT;
					}

					if($result[0]['id'] > 61) {
						$APP_KEY = RAZARPAY_POS_MACHINE_API_KEY_1;
					} else {
						$APP_KEY = RAZARPAY_POS_MACHINE_API_KEY;
					}

					$payload = [
						"appKey"              		=> $APP_KEY,
						"username"              	=> $razarpayTid,
						"customerMobileNumber"   	=> $contact_number,
						"externalRefNumber" 		=> substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyz"), 0, 8) . time(),
						"externalRefNumber2"		=> $branch_id,
						"externalRefNumber3"		=> $uhid,
						"externalRefNumber4"		=> $user_id,
						"amount"     				=> $amount,
						"accountLabel"		    	=> '',
						"description"		    	=> 'Consultancy Fee',
						"pushTo"   					=> ["deviceId" => $deviceId],
						"mode"   					=> 'ALL',
					];

					$ch = curl_init(RAZARPAY_POS_MACHINE_API_URL);
					curl_setopt($ch, CURLOPT_POST, 1);
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
					curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
					curl_setopt($ch, CURLOPT_TIMEOUT, 90);
					curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
					$response  = curl_exec($ch);
					$curlError = curl_error($ch);
					$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);

					curl_close($ch);

					if ($response === false) {
						throw new Exception(
							'CURL Error: ' . $curlError
						);
					}

					if ($httpCode != 200) {

						throw new Exception(
							'API HTTP ' . $httpCode .
								': ' . substr(strip_tags($response), 0, 300)
						);
					}

					$jsonResponse = json_decode($response, true);
					if (json_last_error() !== JSON_ERROR_NONE) {

						throw new Exception(
							'Invalid API response: ' . substr(strip_tags($response), 0, 300)
						);
					}

					if (isset($jsonResponse['success'])) {

						// Save immediately after service request. -- browser_crash/internet_issue/window_tab_accedential_crash
						if (!empty($jsonResponse['p2pRequestId'])) {
							$params = [];

							$params['patient_uhid']   = $uhid;
							$params['appointment_id'] = $appointment_id;
							$params['p2pRequestId']   = $jsonResponse['p2pRequestId'];
							$params['amount']         = $amount;
							$params['branch_id']      = $branch_id;
							$params['user_id']        = $user_id;
							$params['group_id'] 	  = $group_id;
							$params['payment_type']   = $payment_type;
							$params['payment_status'] = 'INITIATED';
							$params['payload']		  = $response;
							$params['patient_type']   = $patient_type ? $patient_type : 'opd';
							if (isset($formData_array) && !empty($formData_array)) {
								$params['wallet_formdata'] 	= json_encode($formData_array);
							}

							$this->Razarpay_pos_machine_model
								->savePaymentLog(
									$jsonResponse['p2pRequestId'],
									$params
								);
						}

						echo json_encode($jsonResponse);
					} else {
						throw new Exception('Unexpected response format');
					}
				} catch (Exception $e) {
					echo json_encode(['error' => $e->getMessage()]);
				}
			} else {
				echo json_encode(['error' => 'No active Razarpay POS machine found for the given branch']);
			}
		} elseif ($payment_method === 'icici_pos_machine'  && !empty($amount)) {
			header("Content-Type: application/json");
			header("Pragma: no-cache");
			header("Cache-Control: no-cache");
			header("Expires: 0");

			$this->load->model('ICICI_pos_model');
			$check = $this->ICICI_pos_model->check_icici_pos_machine($branch_id, $user_id);
			if (empty($check)) {
				echo json_encode(['error' => 'No active ICICI POS machine found for the given branch']);
				return;
			}

			try {
				$iciciMid = $check['mid'];
				$iciciTid = $check['tid'];

				// $billNo = $appointment_id . '_' . time();
				$billNo = $appointment_id . '_' . time() . '_' . bin2hex(random_bytes(4));

				$res = $this->ICICI_pos_model->pushTxnV2WithToken($iciciMid, $iciciTid, $amount, $billNo);

				if ($res['RspCode'] === '00') {
					// Success
					if (!empty($res['erp_tran_id'])) {
						$params = [
							'patient_uhid'   		=> $uhid,
							'appointment_id' 		=> $appointment_id,
							'billNo'		 		=> $billNo,
							'requestId'      		=> $res['erp_tran_id'],
							'amount'         		=> $amount,
							'branch_id'      		=> $branch_id,
							'user_id'        		=> $user_id,
							'group_id' 	     		=> $group_id,
							'payment_type'   		=> $payment_type,
							'payment_status' 		=> 'Initiated',
							'abstractPaymentStatus' => 'INITIATED',
							'payload'		 		=> json_encode($res),
							'patient_type'   		=> $patient_type ? $patient_type : 'opd',
						];
						if (isset($formData_array) && !empty($formData_array)) {
							$params['wallet_formdata'] 	= json_encode($formData_array);
						}

						$this->ICICI_pos_model->savePaymentLog($res['erp_tran_id'], $params);
					}

					echo json_encode([
						'success' => 'success',
						'message' => 'Payment request generated successfully',
						'p2pRequestId' => $res['erp_tran_id'],
						'billNo' => $res['bill_no'],
					]);
					exit;
				}

				echo json_encode([
					'status' => false,
					'message' => $res['RspDesc']
				]);
				exit;
			} catch (Exception $e) {
				echo json_encode(['error' => $e->getMessage()]);
			}
		} else {
			echo json_encode(['error' => 'Invalid request parameters']);
		}
	}

	function generate_pos_manchine_payment_status()
	{
		$payment_method  	= $this->input->post('payment_method');
		$amount          	= $this->input->post('amount');
		$branch_id       	= $this->input->post('branch_id');
		$origP2pRequestId   = $this->input->post('origP2pRequestId');
		$appointment_id   	= $this->input->post('appointment_id');
		$payment_type   	= $this->input->post('payment_type');
		$group_id   		= $this->session->userdata('group_id');
		$user_id     		= $this->session->userdata('id');
		$patient_type   	= $this->input->post('patient_type');
		$formData 			= $this->input->post('formData');

		$formData_array = [];

		if (!empty($formData)) {
			parse_str($formData, $formData_array);
		}

		// // Test -- Bypassed
		// echo json_encode([
		// 		'txnId' => 'RZP_TXN_ID_1234567890',
		// 		'abstractPaymentStatus' => 'SUCCESS',
		// 		'rrNumber' => 'RRN1234567890'
		// ]);exit;

		// echo json_encode([
		// 	'RspCode' => '00',
		// 	'TranId' => 'ICICI_TXN_ID_1234567890',
		// 	'RRN' => '123456789012',
		// 	'CrdType' => 'RUPAY',
		// 	'TxnStatus' => 'SUCCESS',
		// 	'paymentMode' => 'SALE',
		// ]);exit;

		session_write_close();

		if ($payment_method === 'razarpay_pos_mancine'  && !empty($amount)) {

			$this->db->select('id, branch_id, group_id, razarpayTid, deviceId,status');
			$this->db->where('branch_id', $branch_id);
			$this->db->where('status', 'active');
			$query 		= $this->db->get('razarpay_pos_machine');
			$result 	= $query->result_array();
			$count 		= $query->num_rows();

			// Return the data as a JSON response
			if ($count > 0) {
				try {
					$razarpayTid = $this->Razarpay_pos_machine_model->stringDecrypt($result[0]['razarpayTid'], 'hiims_tid_2025@');

					if($result[0]['id'] > 61) {
						$APP_KEY = RAZARPAY_POS_MACHINE_API_KEY_1;
					} else {
						$APP_KEY = RAZARPAY_POS_MACHINE_API_KEY;
					}

					$payload = [
						"appKey"              		=> $APP_KEY,
						"username"              	=> $razarpayTid,
						"origP2pRequestId"			=> $origP2pRequestId
					];


					$url = RAZARPAY_POS_MACHINE_STATUS_API;

					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_POST, 1);
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
					curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
					curl_setopt($ch, CURLOPT_TIMEOUT, 90);
					curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);

					// curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_0);

					$response = curl_exec($ch);
					$curlError = curl_error($ch);
					$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

					curl_close($ch);

					if ($response === false) {
						throw new Exception('CURL Error: ' . $curlError);
					}

					if ($httpCode != 200) {
						throw new Exception(
							'API HTTP ' . $httpCode .
								': ' . substr(strip_tags($response), 0, 300)
						);
					}

					$jsonResponse 			= json_decode($response, true);
					if (json_last_error() !== JSON_ERROR_NONE) {

						throw new Exception(
							'Invalid API response: ' . substr(strip_tags($response), 0, 300)
						);
					}

					// $appointment  		          = $this->Appointment_model->get_appointment($appointment_id);
					$params 	  			      = array();
					// $params['patient_uhid'] 	  = $appointment['uhid'];
					// $params['appointment_id'] 	  = $appointment_id;
					$params['p2pRequestId'] 	  = $origP2pRequestId;
					$params['amount'] 			  = $amount;
					$params['txnId'] 			  = isset($jsonResponse['txnId']) ? $jsonResponse['txnId'] : '';
					$params['rrNumber'] 		  = isset($jsonResponse['rrNumber']) && !empty($jsonResponse['rrNumber']) ? $jsonResponse['rrNumber'] : '';
					$params['paymentCardBrand ']  = isset($jsonResponse['paymentCardBrand']) && !empty($jsonResponse['paymentCardBrand']) ? $jsonResponse['paymentCardBrand'] : '';
					$params['paymentCardType'] 	  = isset($jsonResponse['paymentCardType']) && !empty($jsonResponse['paymentCardType']) ? $jsonResponse['paymentCardType'] : '';
					$params['paymentMode'] 		  = isset($jsonResponse['paymentMode']) && !empty($jsonResponse['paymentMode']) ? $jsonResponse['paymentMode'] : '';
					$params['branch_id'] 		  = $branch_id;
					$params['user_id'] 			  = $user_id;
					$params['group_id'] 		  = $group_id;
					$params['payment_type'] 	  = $payment_type;
					$params['payment_status'] 	  = isset($jsonResponse['abstractPaymentStatus']) ? $jsonResponse['abstractPaymentStatus'] : '';
					$params['payload'] 			  = $response ? $response : '';
					// $params['patient_type'] 	  = $patient_type ? $patient_type : 'opd';
					if (isset($formData_array) && !empty($formData_array)) {
						$params['wallet_formdata'] 	= json_encode($formData_array);
					}
					$this->Razarpay_pos_machine_model->savePaymentLog($origP2pRequestId, $params);

					if (isset($jsonResponse['success'])) {

						echo json_encode($jsonResponse);
					} else {
						throw new Exception('Unexpected response format');
					}
				} catch (Exception $e) {
					echo json_encode(['error' => $e->getMessage()]);
				}
			} else {
				echo json_encode(['error' => 'No active Razorpay POS machine found for the given user']);
			}
		} else {
			echo json_encode(['error' => 'Invalid request parameters']);
		}
	}

	public function getPaymentHistory()
	{
		$branch_id       	= $this->input->post('branch_id');
		$origP2pRequestId   = $this->input->post('origP2pRequestId');
		if (!empty($branch_id) && !empty($origP2pRequestId)) {
			$this->db->select('id, branch_id, group_id, razarpayTid, deviceId,status');
			$this->db->where('branch_id', $branch_id);
			$this->db->where('status', 'active');
			$query 		= $this->db->get('razarpay_pos_machine');
			$result 	= $query->result_array();
			$count 		= $query->num_rows();

			// Return the data as a JSON response
			if ($count > 0) {
				try {
					$razarpayTid = $this->Razarpay_pos_machine_model->stringDecrypt($result[0]['razarpayTid'], 'hiims_tid_2025@');
					$payload = [
						"appKey"              		=> RAZARPAY_POS_MACHINE_API_KEY,
						"username"              	=> $razarpayTid,
						"origP2pRequestId"			=> $origP2pRequestId
					];


					$url = RAZARPAY_POS_MACHINE_STATUS_API;

					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_POST, 1);
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
					curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

					// curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_0);

					$response = curl_exec($ch);
					if ($response === false) {
						throw new Exception('CURL Error: ' . curl_error($ch));
					}
					$jsonResponse 			= json_decode($response, true);

					if (isset($jsonResponse['success'])) {

						echo json_encode($jsonResponse);
					} else {
						throw new Exception('Unexpected response format');
					}
				} catch (Exception $e) {
					echo json_encode(['error' => $e->getMessage()]);
				}
			} else {
				echo json_encode(['error' => 'No active Paytm POS machine found for the given transactionId']);
			}
		} else {
			echo json_encode(['error' => 'Invalid request parameters']);
		}
	}

	public function get_user_by_branch()
	{
		$branch_id = $this->input->get('branch_id');
		$group_id = $this->input->get('group_id');
		$this->db->select('id, name');
		$this->db->where('branch_id', $branch_id);
		$this->db->where('group_id', $group_id);
		$this->db->where('status', 'active');
		$this->db->order_by('name', 'asc');
		$result = $this->db->get('users')->result_array();
		if ($result) {
			$response = [
				'count' => count($result),
				'data' => $result
			];
		} else {
			$response = [
				'count' => 0,
				'data' => []
			];
		}
		// Send the JSON response
		echo json_encode($response);
		die;
	}

	public function get_user_last_queue_report()
	{
		$userID = $this->input->get('user_id');
		$this->db->select('id,queue_end_time');
		$this->db->where('user_id', $userID);
		$this->db->where('DATE(create_at)', date('Y-m-d'));
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('report_queue')->row_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	public function get_queue_report_status()
	{
		$userID = $this->input->get('user_id');
		$this->db->select('id,file_url');
		$this->db->where('user_id', $userID);
		$this->db->where('is_download', 2);
		$this->db->where('DATE(queue_end_time)', date('Y-m-d'));
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('report_queue')->row_array();
		echo json_encode($result);
	}

	public function update_permission_date()
	{
		$user_id = $this->input->post('user_id');
		$permission_date = $this->input->post('permission_date');

		if ($user_id && $permission_date) {
			$this->load->model('Users_model');
			$updateData = ['permission_date' => $permission_date];
			
			$this->Users_model->update_user($user_id, $updateData);
			
			customLogFile(array_merge(['permission_by' => _allSession('id'), 'user_id' => $user_id], $updateData), 'logs/order-date-permission-');

			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Missing data']);
		}
	}

	public function confirm_appointment()
	{
		$appointment_id = $this->input->post('appointment_id');

		if ($appointment_id) {
			$this->db->where('id', $appointment_id);
			$updated = $this->db->update('appointment', [
				'doctor_checked' => 'yes',
				'doctor_confirm_time' => date('h:i A')
			]);

			if ($updated) {
				echo json_encode(['status' => 'success']);
			} else {
				http_response_code(500);
				echo json_encode(['status' => 'fail']);
			}
		} else {
			http_response_code(400);
			echo json_encode(['status' => 'invalid']);
		}
	}

	/**
	 * get branch building
	 */

	public function get_branch_building()
	{
		$branchid = $this->input->get('branch_id');
		$this->db->where('branch_id', $branchid);
		$result = $this->db->get('building')->result_array();
		echo json_encode($result);
	}
	public function check_member_permission()
	{
		$registration_id = $this->input->post('registration_id');
		$branchId = $this->session->userdata('login_branch');
		$this->load->database();

		// Get contact_no from registration table
		$this->db->select('contact_number');
		$this->db->where('id', $registration_id);
		$query = $this->db->get('registration');
		$row = $query->row();
		//echo $this->db->last_query(); 
		if (!$row) {
			echo json_encode(['allowed' => false]);
			return;
		}

		$contact_no = $row->contact_number;
		$today = date('Y-m-d');

		// Check add_member_permission table
		$this->db->from('add_member_permission');
		$this->db->where('contact_no', $contact_no);
		$this->db->where('branch_id', $branchId);
		$this->db->where('DATE(created_at)', $today);
		$exists = $this->db->count_all_results();

		echo json_encode(['allowed' => ($exists > 0)]);
	}
	public function get_doctor_by_branch_id()
	{
		$branchId = $this->input->get('branch_id', true); // secure input
		$this->db->select('id, name');
		$this->db->from('doctor');
		$this->db->where('branch_id', $branchId);
		$this->db->where('status', 'active');
		$this->db->order_by('id', 'asc');

		$doctors = $this->db->get()->result_array();

		echo json_encode(['doctor' => $doctors]);
	}
	public function get_pending_discharge_count()
	{
		$UserGroupID = $this->session->userdata('group_id');

		// Allow only specific roles
		if (!in_array($UserGroupID, [1, 8, 7])) {
			echo json_encode(['count' => 0]);
			return;
		}

		$session = $this->session->userdata();
		$PendingDischargeCount = $this->Patient_model->getPatientPendingDischargeCount($session);

		echo json_encode(['count' => $PendingDischargeCount]);
	}

	public function get_building_by_branchid()
	{
		$branch_id = $this->input->get('branch_id');
		//get building
		$this->db->where('branch_id', $branch_id);
		$this->db->order_by('id', 'ASC');
		$result['building'] = $this->db->get('building')->result_array();

		//get floor
		$this->db->select('floor.id, floor.floor');
		$this->db->from('room');
		$this->db->join('floor', 'floor.id = room.floor_id', 'left');
		$this->db->where('room.branch_id', $branch_id);
		$this->db->group_by(['floor.id', 'floor.floor']);
		$this->db->order_by('floor.id', 'ASC');
		$result['floor'] = $this->db->get()->result_array();
		echo json_encode($result);
	}

	public function get_room_type_by_floor_id()
	{
		$branch_id = $this->input->get('branch_id');
		$floor_id = $this->input->get('floor_id');

		//get roomtype
		$this->db->select('room.room_type');
		$this->db->from('room');
		$this->db->where('room.branch_id', $branch_id);
		$this->db->where('room.floor_id', $floor_id);
		$this->db->where('room.status', 'active');
		$this->db->group_by('room.room_type');
		$this->db->order_by('room.id', 'ASC');
		$result['room'] = $this->db->get()->result_array();
		echo json_encode($result);
	}

	/**
	 * get room list with number of available beds
	 */

	public function get_rooms_with_bedsCount()
	{
		$branch_id = $this->input->get('branch_id');
		$floor_id  = $this->input->get('floor_id');
		$this->db->select('room.id, room.room_type, room.room_number as room_number, COUNT(beds.id) as total_beds');
		$this->db->from('room');
		$this->db->join('beds', 'beds.room_id = room.id AND beds.status = "active" AND beds.available = "yes"', 'left');
		$this->db->where('room.branch_id', $branch_id);
		$this->db->where('room.floor_id', $floor_id);
		$this->db->where('room.status', 'active');
		$this->db->group_by('room.id');
		$this->db->order_by('room.id', 'ASC');
		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		echo json_encode($result);
	}

	// get dashboard monthly sales
	public function get_dashboard_monthly_sales()
	{
		$branch_id = $this->input->get('branch_id');
		$sel_month = $this->input->get('sel_month');
		$sel_year = $this->input->get('sel_year');
		$last_day = date('t', strtotime("$sel_year-$sel_month-01"));

		// $this->db->select('DISTINCT orders.id, orders.order_price', false);
		// $this->db->from('order_product');
		// $this->db->join(
		//     'orders',
		//     "orders.id = order_product.order_id
		//     AND orders.sell_type = 'service'
		//     AND orders.delivery_status != 'cancelled'",
		//     'inner'
		// );

		// $this->db->join(
		//     'services',
		//     "services.product_id = order_product.product_id
		//     AND (
		//         services.category = 'CONSULTANCY'
		//         OR services.sub_category = 'CONSULTANCY-1'
		//     )",
		//     'inner'
		// );

		// $this->db->where_in('orders.order_price', [300, 500]);
		// $this->db->where('orders.created_at >',"$sel_year-$sel_month-01 00:00:00");
		// $this->db->where('orders.created_at <',"$sel_year-$sel_month-$last_day 23:59:59"
		// );

		// /* Branch Filter */
		// if ($branch_id > 0) {
		//     $this->db->where('orders.branch_id', $branch_id);
		// }
		// $subQuery = $this->db->get_compiled_select();
		// $query = $this->db->query("SELECT SUM(t.order_price) AS consultancy_total FROM ($subQuery) AS t");
		// $resultCon = $query->row();
		// $consultancyTotal=$resultCon->consultancy_total;

		$this->db->select("SUM(CASE 
                                WHEN sell_type='service' 
                                AND delivery_status!='cancelled'
                                THEN order_price 
                                ELSE 0 
                            END
                        ) as service_total,
                    
                        SUM(
                            CASE 
                                WHEN sell_type='product' 
                                AND delivery_status!='cancelled'
                                THEN order_price 
                                ELSE 0 
                            END
                        ) as product_total
                    ");

		if ($branch_id > 0) {
			$this->db->where('branch_id', $branch_id);
		}
		$this->db->where('orders.order_type','retail');
		$this->db->where('orders.created_at >', date("$sel_year-$sel_month-01").' 00:00:00');
		$this->db->where('orders.created_at <', date("$sel_year-$sel_month-$last_day").' 23:59:59');
		$result['order_total'] = $this->db->get('orders')->row_array();
		//$result['order_total']['consultancy_total']=$consultancyTotal;
		//$result['order_total'];
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		echo json_encode($result);
	}

	public function getDonePaymentStatus()
	{
		$id           = $this->input->post('id');
		$payment_type = $this->input->post('payment_type');
		$branch_id    = $this->input->post('branch_id');
		$patient_type = $this->input->post('patient_type');

		/** Razorpay */
		$this->load->model('Razarpay_pos_machine_model');

		$initiated_payments = $this->Razarpay_pos_machine_model->getDonePayments($id, $payment_type, 'INITIATED', 'PROCESSING', $patient_type);

		if (!empty($initiated_payments)) {

			$this->Razarpay_pos_machine_model->check_initiated_payment_status($initiated_payments, $branch_id);
		}

		$success_payments = $this->Razarpay_pos_machine_model->getDonePayments($id, $payment_type, 'SUCCESS', '', $patient_type);

		/** PayU */

		$this->load->model('Payu_whatsapp_qr_payment_model');

		$initiated_payu_payments = $this->Payu_whatsapp_qr_payment_model->getDonePayments($id, $payment_type, 'initiated', 'pending');

		if (!empty($initiated_payu_payments)) {

			$this->Payu_whatsapp_qr_payment_model->checkPayUPendingStatus($initiated_payu_payments);
		}

		$success_payu_payments = $this->Payu_whatsapp_qr_payment_model->getDonePayments($id, $payment_type, 'success');

		/** ICICI */

		$this->load->model('ICICI_pos_model');

		$initiated_icici_payments = $this->ICICI_pos_model->getDonePayments($id, $payment_type, 'INITIATED', 'PROCESSING');

		if (!empty($initiated_icici_payments)) {

			$this->ICICI_pos_model->check_initiated_payment_status($initiated_icici_payments, $branch_id);
		}

		$success_icici_payments = $this->ICICI_pos_model->getDonePayments($id, $payment_type, 'SUCCESS');

		$walletFormData = [];
		$walletRaw = '';

		if (isset($success_payments[0]['wallet_formdata']) && !empty($success_payments[0]['wallet_formdata'])) {
			$walletRaw = $success_payments[0]['wallet_formdata'];
		} elseif (isset($success_payu_payments[0]['wallet_formdata']) && !empty($success_payu_payments[0]['wallet_formdata'])) {
			$walletRaw = $success_payu_payments[0]['wallet_formdata'];
		} elseif (isset($success_icici_payments[0]['wallet_formdata']) && !empty($success_icici_payments[0]['wallet_formdata'])) {
			$walletRaw = $success_icici_payments[0]['wallet_formdata'];
		}

		if (!empty($walletRaw)) {
			// Try JSON first
			$json = json_decode($walletRaw, true);

			if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
				$walletFormData = $json;
			} else {
				// fallback to old serialize format
				$unserialized = @unserialize($walletRaw);

				if ($unserialized !== false) {
					parse_str($unserialized, $walletFormData);
				}
			}
		}

		echo json_encode([

			'status' => true,

			'razorpay' => $success_payments,

			'payu' => $success_payu_payments,

			'icici' => $success_icici_payments,

			'wallet_formdata' => $walletFormData

		]);
	}

	public function icici_callback()
	{
		$rawInput = file_get_contents('php://input');
		$data = json_decode($rawInput, true);

		customLogFile([
			'method'    => $this->input->method(),
			'headers'   => function_exists('getallheaders') ? getallheaders() : [],
			'payload'   => $this->input->post(),
			'raw_input' => $rawInput,
			'time'      => date('Y-m-d H:i:s'),
			'ip'        => $this->input->ip_address(),
		], 'logs/logs-icici-callback');

		if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {

			return $this->output
				->set_status_header(200)
				->set_content_type('application/json')
				->set_output(json_encode([
					'success' => false,
					'message' => 'Invalid callback payload'
				]));
		}

		$this->load->model('ICICI_pos_model');

		$tranTypes = [
			'UNKNOWN', 'SALE', 'VOID', 'REVERSAL', 'REFUND',
			'PREAUTH', 'AUTHCOMPLETION', 'CASH', 'RKI', 'SETTLEMENT',
			'ADD_MONEY', 'BALANCE_UPDATE', 'BALANCE_ENQUIRY', 'EMI_SALE',
			'EMI_VOID', 'OFFLINE_SALE', 'UPI_SALE', 'UPI_SQR',
			'UPI_DQR_CANCEL', 'BRANDEMI_SALE', 'BRANDEMI_VOID', 'DQR_ON_BILL'
		];

		$params = [
			'amount'            => $data['SaleAmt'] ?? 0,
			'txnId'             => $data['TranId'] ?? '',
			'rrNumber'          => $data['RRN'] ?? '',
			'paymentCardBrand'  => $data['CrdType'] ?? '',
			// 'paymentMode'       => $tranTypes[$rspData['TranType'] ?? 0] ?? '',
			'paymentMode'       => $data['TranType'] ?? 'UNKNOWN',
			'payment_status'    => $data['TxnStatus'] ?? '',
			'payload'           => $rawInput,
		];

		// ErpTranId is the same value sent as erp_tran_id during PushTxnV2
		if (!empty($data['ErpTranId'])) {

			$status = strtolower(trim($params['payment_status'] ?? ''));

            if (
                strpos($status, 'cancel') !== false ||
                strpos($status, 'timeout') !== false ||
                strpos($status, 'declin') !== false ||
                strpos($status, 'fail') !== false ||
				strpos($status, 'another card') !== false ||
				strpos($status, 'reversed') !== false
            ) {
                $params['abstractPaymentStatus'] = 'FAILED';
            }
            elseif (
                strpos($status, 'approved') !== false ||
                strpos($status, 'complete') !== false ||
                strpos($status, 'success') !== false
            ) {
                $params['abstractPaymentStatus'] = 'SUCCESS';
            }
            else {
                $params['abstractPaymentStatus'] = 'PROCESSING';
            }

			$this->ICICI_pos_model->savePaymentLog($data['ErpTranId'], $params);
		}

		return $this->output
			->set_status_header(200)
			->set_content_type('application/json')
			->set_output(json_encode([
				'success' => true,
				'message' => 'Callback received'
			]));
	}

	public function check_icic_payment_status() {
		$branch_id 		 = $this->input->post('branch_id');
		$requestId 		 = $this->input->post('requestId');
		$appointment_id  = $this->input->post('appointment_id');
		$payment_type 	 = $this->input->post('payment_type');
		$patient_type 	 = $this->input->post('patient_type') ?: 'opd';
		$billNo 		 = $this->input->post('billNo');
		$user_id     	 = $this->session->userdata('id');

		$this->load->model('ICICI_pos_model');

		$data = $this->ICICI_pos_model->check_payment_status($requestId, $appointment_id, $payment_type, $patient_type);

		if(empty($data)) {
			echo json_encode([
				'abstractPaymentStatus' => 'FAILED'
			]);exit;
		}

		$seconds = time() - strtotime($data['created_at']);

		if (!in_array($data['abstractPaymentStatus'], ['SUCCESS', 'FAILED']) && $seconds >= 30) {

			// call API
			$status = $this->ICICI_pos_model->refreshTxnStatus(
				$branch_id,
				$user_id,
				$requestId,
				$billNo
			);

			echo json_encode($status);
			exit;
		}

		echo json_encode($data);
		
	} 

	public function checkMedicineStock()
	{
		$appointmentId = (int) $this->input->post('appointment_id');
		$stockDataJson = $this->input->post('stock_data');

		if (!$appointmentId || empty($stockDataJson)) {

			echo json_encode([
				'status' => false,
				'items'  => []
			]);
			return;
		}

		$stockData = json_decode($stockDataJson, true);

		if (!is_array($stockData)) {

			echo json_encode([
				'status' => false,
				'items'  => []
			]);
			return;
		}

		$result = $this->Patient_model->checkMedicineStock(
			$appointmentId,
			$stockData
		);

		echo json_encode($result);
	}

	public function getBranchCampDoctors()
    {
        $id = $this->input->get('id') ?: 0;
        if ($id <= 0) {
            echo "";
        }

		$this->load->model('Doctor_model');
        $data = $this->Doctor_model->get_branch_doctors($id);
        $html = '';
        foreach ($data as $d) {
            $html .= "<option value='{$d['id']}'>{$d['name']}</option>";
        }

        echo $html;
    }

	public function check_register_patient_exist2()
	{
		$branchId = $this->session->userdata('login_branch');
		$contact_number = $this->input->get('contact_number');
		$this->db->select('reg.id as pid, reg.uhid, reg.patient,
			reg.contact_number, DATE_FORMAT(reg.created_at, "%d-%m-%Y") as created_at,
			branch.name as branch_name, reg.aadhar_card_no, card.card,
			reg.parent_name, reg.gender, reg.age, reg.pin_code, reg.address,
			reg.country, reg.state, reg.city, reg.tehsil, reg.area,
			reg.email_address, reg.marital_status, reg.occupation, reg.whatsapp_no,
			reg.religion, reg.patient_type, reg.patient_sub_type, reg.scheme_type,
			reg.benificiary_id, reg.gst_number, reg.insurance_company, reg.ayush_covered');
		$this->db->join('branch', 'branch.id = reg.branch_id', 'LEFT');
		$this->db->join('arogya_card_assign card', 'card.uhid = reg.uhid', 'LEFT');
		$this->db->where('contact_number', $contact_number);
		//$this->db->where('branch_id',$branchId);
		$result = $this->db->get('registration reg')->result_array();
		if (empty($result)) {
			$this->db->select('id');
			$this->db->where('contact_number', $contact_number);
			$this->db->where('status', 'active');
			$result = $this->db->get('user_leads')->row_array();
			if (empty($result)) {
				$this->db->select('id as pre_booking_id');
				$this->db->where('contact_number', $contact_number);
				//$this->db->where('branch_id',$branchId);
				$this->db->where('status', 'active');
				$result = $this->db->get('pre_booking')->row_array();
			}
			if (empty($result)) {
				$this->db->select('name, age, gender, patient_state, patient_address,opd_token');
				$this->db->where('contact_no', $contact_number);
				$this->db->where('DATE(created_at)', date('Y-m-d')); // filter by today
				$this->db->where('type', 'opd_patient'); // case-insensitive match
				$this->db->order_by('id', 'desc');
				$this->db->limit(1);
				$result = $this->db->get('patient_entry')->row_array();
			}
		}
		if ($result && isset($result[0]['uhid'])) {
			foreach ($result as $key => $value) {
				$appointment = $this->db->select('date_app, created_at, id, "appointment" as visit')
					->where(['uhid' => $value['uhid'], 'branch_id' => $branchId, 'status' => 'active'])
					->order_by('created_at', 'desc')
					->get('appointment')
					->row();
				if (!$appointment) {
					$appointment = $this->db->select('DATE(created_at) as date_app, DATE(created_at) as created_at, id, "patient" as visit')
						->where(['uhid' => $value['uhid'], 'branch_id' => $branchId, 'status' => 'active'])
						->order_by('created_at', 'desc')
						->get('patient')
						->row();
				}

				if ($appointment) {
					$result[$key]['date_app'] = ($appointment->date_app && $appointment->date_app != '0000-00-00')
						? $appointment->date_app
						: $appointment->created_at;

					$result[$key]['appointment_id'] = $appointment->id;
					$result[$key]['visit'] = $appointment->visit;
					$result[$key]['todayAlreadyRevisit'] = ($result[$key]['date_app'] == date('Y-m-d')) ? 1 : 0;
				}
			}
		}
		echo json_encode($result);
	}

}



//End of Branch controller
