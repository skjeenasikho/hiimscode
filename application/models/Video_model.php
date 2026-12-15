<?php

/**
 * Developer: Sandeep Kumar
 * Desc:Video Model
 */
class Video_model extends CI_Model
{
	protected $video = 'video';

	function __construct()
	{
		parent::__construct();
	}

	/** Get video by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_video($id)
	{
		$result = $this->db->get_where('video', array('id' => $id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/** function to add new registration
	 *@param $params - data set to add record
	 *
	 */
	function add_pre_registration($params)
	{
		$this->db->insert('pre_registration', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}
	function update_pre_registration($id, $param)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('pre_registration', $param);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_pre_registration_payment_status($id, $param)
	{
		$this->db->where('transaction_id', $id);
		$status = $this->db->update('pre_registration', $param);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}


	function update_patient_payment_status($id, $param)
	{
		$this->db->where('transaction_id', $id);
		$status = $this->db->update('patient_payment', $param);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}


	function update_patient_payment_txn_id($id, $param)
	{
		$this->db->where('pre_booking_id', $id);
		$status = $this->db->update('patient_payment', $param);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function get_pre_single_registration($request)
	{

		$this->db->select('pre_registration.*, users.name as added_by_user,doctor.name as added_by_doctor');
		$this->db->join('users', 'pre_registration.added_by=users.id', 'LEFT');
		$this->db->join('doctor', 'pre_registration.added_by=doctor.id', 'LEFT');
		$this->db->where('pre_registration.contact_number', $request['contact_number']);
		$this->db->or_where('pre_registration.alternate_number',$request['contact_number']);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('pre_registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_pre_registration_number($request)
	{
		$loginUserID = $this->session->userdata('id');
		$userGroupID = $this->session->userdata('group_id');

		// if($userGroupID == 3) {
			$this->db->select('pre_registration.*,users.name as added_by_user,doctor.name as added_by_doctor');
			$this->db->join('users', 'pre_registration.added_by=users.id', 'LEFT');
			$this->db->join('doctor', 'pre_registration.added_by=doctor.id', 'LEFT');
		// } else {
		// 	$this->db->select('pre_registration.*,users.name as added_by_user');
		// 	$this->db->join('users', 'pre_registration.added_by=users.id', 'LEFT');
		// }

		if($userGroupID == 3) {
			$this->db->where('pre_registration.doctor_id', $loginUserID);
		}
		$this->db->group_start();
			$this->db->where('pre_registration.contact_number', $request['contact_number']);
			$this->db->or_where('pre_registration.alternate_number',$request['contact_number']);
		$this->db->group_end();
		$this->db->where('pre_registration.lead_type !=', 'vopd');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_pre_single_registrationby_id_($id)
	{

		$this->db->select('pre_registration.*,branch.id as branch_id,branch.name as branch_name,branch.name as clinic_branch_name');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
		$this->db->where('pre_registration.id', $id);
		$result = $this->db->get('pre_registration')->row_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** function to add patient package
	 *@param $params - data set to add record
	 *
	 */
	function check_vopd_already_status($phone, $status)
	{


		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,pre_registration.himms_booking_followup_checked, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		}

		if ($status) {

			$this->db->where('video.video_status !=', 'closed');
		}
		// $this->db->where('pre_registration.himms_booking_followup_checked !=', 'followup');
		$result = $this->db->get('pre_registration')->row_array();
		//echo $this->db->last_query(); //die;

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function add_refer_package($params)
	{
		$this->db->insert('refer_package', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}

	/** Get all video
	 *
	 */
	function get_all_video()
	{
		$branchId = $this->session->userdata('login_branch');
		if ($branchId > 0) {
			$this->db->where('branch_id', $branchId);
		}
		$this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('video')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** Get limit video
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
	 */

	function check_existing_vopd_patient($contactNumber)
	{
		$this->db->select('registration.*, video.id as video_id, video.status as video_active_status, video.video_status');
		$this->db->join('video', 'video.uhid=registration.uhid', 'left');
		$this->db->where('registration.contact_number', $contactNumber);
		$this->db->order_by('registration.id', 'desc');
		$result = $this->db->get('registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_video_payment_byid($id)
	{
		$result = $this->db->get_where('video_payment', array('id' => $id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_vdc_patient_prebooking_details($id)
	{
		$this->db->select('video.*, pre_registration.patient, pre_registration.contact_number');
		$this->db->join('pre_registration', 'pre_registration.id=video.patient_id', 'left');
		$this->db->where('video.id', $id);
		$this->db->order_by('video.id', 'desc');
		$result = $this->db->get('video')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** function to update vopd
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	function update_video_appointment($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('video', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	/** function to update video payment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	function update_video_slip($id, $params)
	{
		$this->db->where('video_id', $id);
		$status = $this->db->update('video_payment', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function get_branch_list($request = null)
	{
		$this->db->select('branch.*');
		if ($request['pincode']) {

			$this->db->where('branch.pin_code', $request['pincode']);
		}
		$result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_show_to_agent_branch_list($request = null)
	{
		$this->db->select('branch.*');
		if ($request['pincode']) {

			$this->db->where('branch.pin_code', $request['pincode']);
		}
		$this->db->where('branch.show_to_agent', 'yes');
		$result = $this->db->get('branch')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_branch_byid($request)
	{
		$this->db->select('branch.*');
		$this->db->where('branch.id', $request);
		$result = $this->db->get('branch')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_branch_timing_byid($request)
	{
		$this->db->select('branch_timing.*');
		$this->db->where('branch_timing.branch_id', $request);
		$result = $this->db->get('branch_timing')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_template_byid($request)
	{
		$this->db->select('sms.*');
		$this->db->where('sms.template_id', $request);
		$result = $this->db->get('sms')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_branch_prebooking_lead($request)
	{
		$this->db->select('pre_registration.*,branch.id as branch_id,branch.name as branch_name,branch.name as clinic_branch_name,doctor.id as doctor_id,doctor.name as doctor_name');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('pre_registration.himms_booking_followup_checked =', null);
		$this->db->where('pre_registration.booking_type !=', null);
		$this->db->where('pre_registration.booking_type !=', 'clinic_address_given');
		$phone 	   = $request['contact_number'] ?? null;
		$start_date 	   = $request['from_date'] ?? null;
		$end_date 	   = $request['to_date'] ?? null;
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		}
		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}
		$this->db->order_by('pre_registration.created_at', 'desc');
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_branch_prebooking_leadbyId($id)
	{
		$this->db->select('registration.*, agent_booking.refer_id,agent_booking.type as lead_type , doctor.name as doctor_name, branch.name as branch_name');
		$this->db->join('agent_booking', 'agent_booking.patient_id=registration.id');
		$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->where('registration.status', 'active');
		$this->db->where('registration.id', $id);
		$result = $this->db->get('registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	public function get_branch_patient_detail($id)
	{
		$this->db->select('registration.*, agent_booking.refer_id,agent_booking.type as lead_type,patient_payment.status as payment_status , patient_payment.price , patient_payment.mode ,patient_payment.payment_method,patient_payment.transaction_id,patient_payment.transaction_date,patient_payment.remark as payment_remark , doctor.name as doctor_name, branch.name as branch_name');
		$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->join('patient_payment', 'patient_payment.patient_id=registration.id', 'LEFT');
		$this->db->join('agent_booking', 'agent_booking.patient_id=registration.id');
		$this->db->where('registration.status', 'active');
		$this->db->where('registration.id', $id);
		$result = $this->db->get('registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	public function get_branch_patient_refer_detail($id)
	{
		$this->db->select('registration.*, agent_booking.refer_id,agent_booking.type as lead_type,refer_payment.status as payment_status , refer_payment.price , refer_payment.mode ,refer_payment.payment_method,refer_payment.transaction_id,refer_payment.transaction_date,refer_payment.remark as payment_remark , doctor.name as doctor_name, branch.name as branch_name');
		$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->join('agent_booking', 'agent_booking.patient_id=registration.id');
		$this->db->join('refer_payment', 'refer_payment.refer_id=agent_booking.refer_id', 'LEFT');
		$this->db->where('registration.status', 'active');
		$this->db->where('registration.id', $id);
		$result = $this->db->get('registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	public function get_booking_type($id)
	{
		$this->db->select('*');
		$this->db->where('agent_booking.patient_id', $id);
		$result = $this->db->get('agent_booking')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function update_refer_himms($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('refers', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function update_refer_payment($id, $params)
	{
		$this->db->where('refer_id', $id);
		$status = $this->db->update('refer_payment', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_patients_himms($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('patient', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_patients_payment_himms($id, $params)
	{
		$this->db->where('patient_id', $id);
		$status = $this->db->update('patient_payment', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function get_agent_booking($id)
	{
		$this->db->select('agent_booking.*');
		$this->db->where('agent_booking.patient_id', $id);
		$result = $this->db->get('agent_booking')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function update_agent_booking($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('agent_booking', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function agent_lead_type($params)
	{
		$this->db->insert('agent_booking', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}

	function update_video_payment($id, $params)
	{
		$this->db->where('id', $id);
		$status   = $this->db->update('video_payment', $params);
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function get_limit_video()
	{
		$this->db->select('video.*, registration.video as video_name , registration.address,registration.contact_number,registration.video_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number');
		$this->db->join('registration', 'registration.id=video.video_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=video.doctor_id', 'LEFT');
		$this->db->join('video_room', 'video_room.video_id=video.id AND video_room.status="active"', 'LEFT');
		$this->db->join('room', 'room.id=video_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id=video_room.bed_number', 'LEFT');
		$branchId = $this->session->userdata('login_branch');
		if ($branchId > 0) {
			$this->db->where('video.branch_id', $branchId);
		}
		$this->db->where('video.created_at >', date('Y-m-d') . ' 00:00:00');
		$this->db->where('video.created_at <', date('Y-m-d') . ' 23:59:59');
		$this->db->where('video.status', 'active');
		$this->db->where('video.type', 'ipd');
		$this->db->order_by('video.id', 'desc');
		$result = $this->db->get('video')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/** function to add new video
	 *@param $params - data set to add record
	 *
	 */
	function add_video($params)
	{
		$this->db->insert('video', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}
	/** function to add new video
	 *@param $params - data set to add record
	 *
	 */
	function add_refer($params)
	{
		$this->db->insert('refers', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}
	/** function to add new video
	 *@param $params - data set to add record
	 *
	 */
	function add_refer_payment($params)
	{
		$this->db->insert('refer_payment', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}

	/** function to add new video
	 *@param $params - data set to add record
	 *
	 */
	function add_history($params)
	{
		$this->db->insert('video_history', $params);
		$id = $this->db->insert_id();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}
	function add_remarks_history($params)
	{
		$this->db->insert('video_remark', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}

	/** function to update video
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	function update_video($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('video', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	/** function to delete video
	 *@param $id - primary key to delete record
	 *
	 */
	function delete_video($id)
	{
		$status = $this->db->delete('video', array('id' => $id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	/** function to add video package
	 *@param $params - data set to add record
	 *
	 */
	function add_video_package($params)
	{
		$this->db->where('video_id', $params['video_id']);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('video_package')->row_array();
		if ($result) {
			$this->db->update('video_package', $params);
		} else {
			$this->db->insert('video_package', $params);
		}
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}
	/** Get agent pre booking video list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
	 */

	 function get_agent_prebooking_video($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
 	{
 		// echo "<PRE>"; print_r($request);die;
 		$loginUserID = $this->session->userdata('id');
 		$UserGroupID = $this->session->userdata('group_id');
 		$getLeadType = $request['lead_type'] ?? null;

 		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.lead_type,pre_registration.himms_booking_followup_checked,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,pre_registration.created_at, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status,video_payment.payment_url');
 		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
 		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
 		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
 		// $this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
 		$this->db->join('doctor', 'doctor.id=pre_registration.added_by', 'LEFT');
 		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
 		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
 		$this->db->where('pre_registration.status', 'active');
 		// $this->db->where('pre_registration.status', 'active');
 		if ($UserGroupID == 10) {
 			$this->db->group_start();
 			$this->db->where('pre_registration.lead_type =', 'vopd');
 			$this->db->or_where('pre_registration.himms_booking_followup_checked =', 'followup');
 			$this->db->where_not_in('pre_registration.lead_type',$getLeadType);
 			$this->db->group_end();
 		} else {
 			$this->db->where('video.pre_booking', 'yes');
 		}


 		if ($UserGroupID == 3 || $UserGroupID == 4) {
 			$this->db->where('video.doctor_id', $loginUserID);
 		}

 		if ($UserGroupID == 11) {
 			$this->db->where('video_payment.status', 'paid');
 		}


 		$status        = $request['status'] ?? null;
 		$paymentStatus = $request['payment_status'] ?? null;
 		$doctorAssign  = $request['doctor_assign'] ?? null;
 		$read_by_agent = $request['read_by_agent'] ?? null;
 		$phone 		   = $request['phone_no'] ?? null;
 		$getPhoneNo 		   = $_POST['phone_number'] ?? null;
 		$start_date    = $_POST['start_date'] ?? null;
 		$end_date 	   = $_POST['end_date'] ?? null;

 		if ($getPhoneNo) {
 			$this->db->like('pre_registration.contact_number', $getPhoneNo, 'both');
 		} else if($phone) {
			$this->db->group_start();
	 			$this->db->like('pre_registration.contact_number', $phone, 'both');
				$this->db->or_where('pre_registration.alternate_number',$phone);
			$this->db->group_end();
 		} else {
 			if ($UserGroupID == 10) {
 				$this->db->where('video.added_by', $loginUserID);
 			}
 		}

 		if ($status) {
 			if ($status == 'overdue') {
 				$currentDate = date('Y-m-d');
 				$this->db->where('video.date_app <', $currentDate);
 				// $this->db->where("(video.date_app <= now())");
 				$this->db->where('video.video_status !=', 'closed');
 				$this->db->where('video.doctor_id !=', 0);
 			} if($status == 'closed') {
 			 	$this->db->where('video.video_status =', 'closed');
 			} else if($status == 'open') {
 				$this->db->where('video.video_status =', 'open');
 			} else if($status == 'inprogress') {
 				$this->db->where('video.video_status =', 'inprogress');
 			} else if($status == 'assigned') {
 				$this->db->where('video.video_status =', 'assigned');
 			}
 			else {
 				// $this->db->where('video.video_status', $status);
 				// $this->db->where('video.video_status !=', 'closed');
 			}
 		}
 		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
 		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
 		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

 		if ($start_date && $end_date) {
 			$this->db->where('pre_registration.created_at >=', $start_date);
 			$this->db->where('pre_registration.created_at <=', $end_date);
 		} else {
 			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
 		}

 		if ($limit) {
 			$this->db->limit($limit, $start);
 		}

 		// if ($order && $dir) {
 		// 	$this->db->order_by($order, $dir);
 		// }

 		$this->db->order_by('id', 'desc');
 		$result = $this->db->get('pre_registration')->result_array();
 		// echo $this->db->last_query();
 		$db_error = $this->db->error();
 		if (!empty($db_error['code'])) {
 			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
 			exit;
 		}
 		return $result;
 	}


	/** Get agent pre booking video list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
	 */

	function get_agent_prebooking_video_status_unpaid($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		// echo "<PRE>"; print_r($request);die;
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,pre_registration.created_at, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status,video_payment.payment_url,video_payment.receipt_url');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}

		if ($UserGroupID == 19) {
			$this->db->where('video_payment.status', 'unpaid');
		}


		$status        = $request['status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone 		   = $request['phone_no'] ?? null;
		$getPhoneNo 		   = $_POST['phone_number'] ?? null;
		$start_date    = $_POST['start_date'] ?? null;
		$end_date 	   = $_POST['end_date'] ?? null;

		if ($getPhoneNo) {
			$this->db->like('pre_registration.contact_number', $getPhoneNo, 'both');
		} else if($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		if ($status) {
			if ($status == 'overdue') {
				$currentDate = date('Y-m-d');
				$this->db->where('video.date_app <', $currentDate);
				// $this->db->where("(video.date_app <= now())");
				$this->db->where('video.video_status !=', 'closed');
				$this->db->where('video.doctor_id !=', 0);
			} if($status == 'closed') {
				$this->db->where('video.video_status =', 'closed');
			} else if($status == 'open') {
				$this->db->where('video.video_status =', 'open');
			} else if($status == 'inprogress') {
				$this->db->where('video.video_status =', 'inprogress');
			} else if($status == 'assigned') {
				$this->db->where('video.video_status =', 'assigned');
			}
			else {
				// $this->db->where('video.video_status', $status);
				// $this->db->where('video.video_status !=', 'closed');
			}
		}
		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		// if ($order && $dir) {
		// 	$this->db->order_by($order, $dir);
		// }
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** Get agent pre booking video list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
	 */

	function get_agent_prebooking_video_status_paid($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		// echo "<PRE>"; print_r($request);die;
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,pre_registration.created_at, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status,video_payment.payment_url,video_payment.receipt_url');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}

		if ($UserGroupID == 19) {
			$this->db->where('video_payment.status', 'paid');
		}


		$status        = $request['status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone 		   = $request['phone_no'] ?? null;
		$getPhoneNo 		   = $_POST['phone_number'] ?? null;
		$start_date    = $_POST['start_date'] ?? null;
		$end_date 	   = $_POST['end_date'] ?? null;

		if ($getPhoneNo) {
			$this->db->like('pre_registration.contact_number', $getPhoneNo, 'both');
		} else if($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		if ($status) {
			if ($status == 'overdue') {
				$currentDate = date('Y-m-d');
				$this->db->where('video.date_app <', $currentDate);
				// $this->db->where("(video.date_app <= now())");
				$this->db->where('video.video_status !=', 'closed');
				$this->db->where('video.doctor_id !=', 0);
			} if($status == 'closed') {
				$this->db->where('video.video_status =', 'closed');
			} else if($status == 'open') {
				$this->db->where('video.video_status =', 'open');
			} else if($status == 'inprogress') {
				$this->db->where('video.video_status =', 'inprogress');
			} else if($status == 'assigned') {
				$this->db->where('video.video_status =', 'assigned');
			}
			else {
				// $this->db->where('video.video_status', $status);
				// $this->db->where('video.video_status !=', 'closed');
			}
		}
		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		// if ($order && $dir) {
		// 	$this->db->order_by($order, $dir);
		// }
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	function get_agent_single_prebooking_video($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		// echo "<PRE>"; print_r($request);die;
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('registration.*, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status');
		$this->db->join('video', 'video.patient_id=registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}


		$status        = $request['status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone 		   = $request['phone'] ?? null;
		$start_date    = $request['start_date'] ?? null;
		$end_date 	   = $request['end_date'] ?? null;

		if ($phone) {
			$this->db->like('registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		if ($status) {
			if ($status == 'overdue') {

				$this->db->where("(video.date_app <= now())");
				$this->db->where('video.video_status !=', 'closed');
				$this->db->where('video.doctor_id !=', 0);
			} else {
				$this->db->where('video.video_status', $status);
				$this->db->where('video.video_status !=', 'closed');
			}
		}
		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('registration.doctor_id', 0);

		if ($start_date && $end_date) {
			$this->db->where('registration.created_at >=', $start_date);
			$this->db->where('registration.created_at <=', $end_date);
		} else {
			$this->db->where('registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		if ($order && $dir) {
			$this->db->order_by($order, $dir);
		}

		$result = $this->db->get('registration')->row_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_agent_single_registration($no)
	{
		$this->db->select('registration.* ');


		$this->db->where('registration.contact_number', $no);


		$result = $this->db->order_by('id', 'desc')->get('registration')->row_array();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_agent_registration($id)
	{
		$this->db->select('registration.* ');


		$this->db->where('registration.id', $id);


		$result = $this->db->order_by('id', 'desc')->get('registration')->row_array();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** count today Agent followup patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
	 */
	/** Get meeting by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_meeting_detail($id)
	{
		$this->db->select('pre_registration.*, video.id as video_id,video.pre_booking_status,video.meeting_id ,doctor.name as doctor_name, branch.name as branch_name, video_package.id as video_package_id,video_package.package_id as package_id, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_package.total_days, video_payment.status as payment_status, video_payment.Price,video.time_slot,video.date_app, video.video_status, video.meeting_id ');
		$this->db->join('pre_registration', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');

		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');
		$this->db->where('video.meeting_id', $id);

		$result = $this->db->get('video')->row_array();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	public function get_address_detail_by_areaname($areaName)
	{

		$this->db->select('area.*, tehsil.name as tehsil_name,districts.id as district_id,districts.name as districts_name,states.id as state_id,states.name as state_name,country.country as country_name');
		$this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->join('country', 'country.id=states.country_id', 'left');
		$this->db->where('area.name', $areaName);
		$this->db->order_by('id', 'asc');
		$addressArr = $this->db->get('area')->row_array();
		$db_error = $this->db->error();

		if (!empty($addressArr)) {

			return $addressArr;
		} else {
			return false;
		}
	}


	function count_doctor_vopd($status)
	{
		$userId      = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');

		// if ($status == 'overdue') {
		//
		// 	$this->db->where("(video.date_app <= now())");
		// 	$this->db->where('video.video_status !=', 'closed');
		// 	$this->db->where('video.doctor_id !=', 0);
		// } else {
		// 	$this->db->where('video.video_status', $status);
		// }

		if ($status == 'overdue') {
			$currentDate = date('Y-m-d');
			$this->db->where('video.date_app <', $currentDate);
			$this->db->where('video.video_status !=', 'closed');
			$this->db->where('video.doctor_id !=', 0);
			$this->db->where('video.date_app !=', null);
		} if($status == 'closed') {
			$this->db->where('video.video_status =', 'closed');
		} else if($status == 'open') {
			$this->db->where('video.video_status', 'open');
		} else if($status == 'reopen') {
			$this->db->where_in('video.video_status', 'reopen');
		} else if($status == 'inprogress') {
			$this->db->where('video.video_status =', 'inprogress');
		} else if($status == 'assigned') {
			$this->db->where('video.video_status =', 'assigned');
		}
		else {
			// $this->db->where('video.video_status', $status);
			// $this->db->where('video.video_status !=', 'closed');
		}

		if ($UserGroupID == 3) {
			$this->db->where('video.doctor_id', $userId);
		}

		// if ($UserGroupID == 10) {
		// 	$this->db->where('video.added_by', $userId);
		// }
		//
		// if ($UserGroupID == 11) {
		// 	$this->db->where('video_payment.status', 'paid');
		// }

		$query    = $this->db->get('video');
		$result   = $query->num_rows();
		// echo $this->db->last_query();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	function count_vopd($status)
	{
		$userId      = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');

		// if ($status == 'overdue') {
		//
		// 	$this->db->where("(video.date_app <= now())");
		// 	$this->db->where('video.video_status !=', 'closed');
		// 	$this->db->where('video.doctor_id !=', 0);
		// } else {
		// 	$this->db->where('video.video_status', $status);
		// }

		if ($status == 'overdue') {
			$currentDate = date('Y-m-d');
			$this->db->where('video.date_app <', $currentDate);
			$this->db->where('video.video_status !=', 'closed');
			$this->db->where('video.doctor_id !=', 0);
			$this->db->where('video.date_app !=', null);
		} if($status == 'closed') {
			$this->db->where('video.video_status =', 'closed');
		} else if($status == 'open') {
			$getStatus = array('open');
			$this->db->where_in('video.video_status', $getStatus);
		}  else if($status == 'reopen') {
			$this->db->where('video.video_status', 'reopen');
		} else if($status == 'inprogress') {
			$this->db->where('video.video_status =', 'inprogress');
		} else if($status == 'assigned') {
			$this->db->where('video.video_status =', 'assigned');
		}
		else {
			// $this->db->where('video.video_status', $status);
			// $this->db->where('video.video_status !=', 'closed');
		}

		// if ($UserGroupID == 3) {
		// 	$this->db->where('video.added_by', $userId);
		// }

		if ($UserGroupID == 10) {
			$this->db->where('video.added_by', $userId);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}

		$query    = $this->db->get('video');
		$result   = $query->num_rows();
		//echo $this->db->last_query();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_doctors_prebooking_video($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.created_at,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}


		$status        = $request['status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone 		   = $request['phone_no'] ?? null;
		$getPhoneNo 		   = $_POST['phone_number'] ?? null;
		$start_date    = $request['start_date'] ?? null;
		$end_date 	   = $request['end_date'] ?? null;

		if ($getPhoneNo) {
			$this->db->like('pre_registration.contact_number', $getPhoneNo, 'both');
		} else if($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		// if ($status) {
		//
		// 	$this->db->where('video.video_status', $status);
		// }
		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		// if ($order && $dir) {
		// 	$this->db->order_by($order, $dir);
		// }
		if ($status) {
			if ($status == 'overdue') {
				$currentDate = date('Y-m-d');
		    $this->db->where('video.date_app <', $currentDate);
		    $this->db->where('video.video_status !=', 'closed');
		    $this->db->where('video.doctor_id !=', 0);
		    $this->db->where('video.date_app !=', null);
			} else if($status == 'open') {
		    $this->db->where_in('video.video_status', 'open');
			} else if($status == 'reopen') {
				$this->db->where_in('video.video_status', 'reopen');
			} else if($status == 'inprogress') {
				$this->db->where('video.video_status =', 'inprogress');
			} else if($status == 'assigned') {
				$this->db->where('video.video_status =', 'assigned');
			} if($status == 'closed') {
				$this->db->where('video.video_status =', 'closed');
			} else {
				// $this->db->where('video.video_status', $status);
				// $this->db->where('video.video_status !=', 'closed');
			}
		}

		if($status != 'closed') {
			$this->db->where('video.video_status !=', 'closed');
		}

		$this->db->order_by('id', 'asc');
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_doctors_confirmed_prebooking_video($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.created_at,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status,video.video_sub_status');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}


		// $status        = $request['status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone 		   = $request['phone_no'] ?? null;
		$start_date    = $request['start_date'] ?? null;
		$end_date 	   = $request['end_date'] ?? null;

		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		// if ($status) {

			$this->db->where('video.video_status', 'closed');
		// }
		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		if ($order && $dir) {
			$this->db->order_by($order, $dir);
		}

		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query(); //die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_doctor_prebooking_video($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}


		$status        = $request['status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone 		   = $request['phone'] ?? null;
		$start_date    = $request['start_date'] ?? null;
		$end_date 	   = $request['end_date'] ?? null;

		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		if ($status) {
			// if ($status == 'overdue') {
			//
			// 	$this->db->where("(video.date_app <= now())");
			// 	$this->db->where('video.video_status !=', 'closed');
			// } else {
			// 	$this->db->where('video.video_status', $status);
			// }
			if ($status == 'overdue') {
				$currentDate = date('Y-m-d');
				$this->db->where('video.date_app <', $currentDate);
				// $this->db->where("(video.date_app <= now())");
				$this->db->where('video.video_status !=', 'closed');
				$this->db->where('video.doctor_id !=', 0);
			} if($status == 'closed') {
			 	$this->db->where('video.video_status =', 'closed');
			} else if($status == 'open') {
				$this->db->where('video.video_status =', 'open');
			} else if($status == 'inprogress') {
				$this->db->where('video.video_status =', 'inprogress');
			} else if($status == 'assigned') {
				$this->db->where('video.video_status =', 'assigned');
			}
			else {
				// $this->db->where('video.video_status', $status);
				// $this->db->where('video.video_status !=', 'closed');
			}
		}
		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		if ($order && $dir) {
			$this->db->order_by($order, $dir);
		}

		$result = $this->db->get('pre_registration')->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function search_agent_prebooking_video($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');

		$this->db->select('video.*, video.id as video_id,users.name as added_by_user, pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis, , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video_payment.transaction_id');
		$this->db->join('pre_registration', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');



		if ($UserGroupID == 3 || $UserGroupID == 4) {
			$this->db->where('video.doctor_id', $loginUserID);
		}

		if ($UserGroupID == 11) {
			$this->db->where('video_payment.status', 'paid');
		}

		if ($search) {
			$this->db->like('pre_registration.patient', $search, 'both')
				->or_like('pre_registration.contact_number', $search, 'both')
				->or_like('pre_registration.gender', $search, 'both')
				->or_like('doctor.name', $search, 'both')
				->or_like('video_payment.status', $search, 'both')
				->or_like('video.video_status', $search, 'both')
				->or_like('video_payment.Price', $search, 'both')
				->or_like('users.name', $search, 'both');
			$this->db->where('video.pre_booking', 'yes');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		$status        = $request['status'] ?? null;
		$video_status        = $request['video_status'] ?? null;
		$paymentStatus = $request['payment_status'] ?? null;
		$doctorAssign  = $request['doctor_assign'] ?? null;
		$read_by_agent = $request['read_by_agent'] ?? null;
		$phone = $request['phone'] ?? null;

		if ($status) $this->db->where('video.video_status', $status);
		if ($phone) $this->db->or_like('pre_registration.contact_number', $phone, 'both');

		if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		if ($order && $dir) {
			$this->db->order_by($order, $dir);
		}

		$result = $this->db->get('video')->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** Get appointment by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_prebooking_video_detail($id)
	{
		$branchId = $this->session->userdata('login_branch');

		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.alternate_number,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis, doctor.name as doctor_name,video.id as video_id,video.doctor_remark,video.patient_url,video.read_by_agent ,video.pre_booking_status,video.meeting_id, video.diet_chart, video.patient_report ,doctor.name as doctor_name, branch.name as branch_name, video_package.id as video_package_id,video_package.package_id as package_id, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_package.total_days, video_payment.status as payment_status,video_payment.payment_url,video_payment.receipt_url,video_payment.receipt_url,video.patient_report, video_payment.Price,video.time_slot,video.date_app, video.video_status, video.address_verified,video.patient_reschdule ,video.doctor_reschdule,video.patient_report_required,video.call_status,video_payment.transaction_id,pre_registration.created_at,pre_registration.updated_at,video.created_at as video_created_at,video.updated_at as video_updated_at');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');

		// if ($branchId && $branchId > 0) {
		// 	$this->db->where('pre_registration.branch_id', $branchId);
		// }

		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');
		$this->db->where('pre_registration.id', $id);

		$result = $this->db->get('pre_registration')->row_array();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_last_payment_lead_appointment($id)
	{

		$this->db->select('registration.*,patient_payment.payment_url,patient_payment.Price,patient_payment.id as payment_id');
		$this->db->join('patient_payment', 'patient_payment.uhid=registration.uhid', 'LEFT');
		$this->db->where('patient_payment.patient_id', $id);
		$result = $this->db->get('registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_last_payment_lead_refer($id)
	{

		$this->db->select('registration.*,refer_payment.payment_url,refer_payment.Price,refer_payment.id as payment_id');
		$this->db->join('refer_payment', 'refer_payment.uhid=registration.uhid', 'LEFT');
		$this->db->where('refer_payment.refer_id', $id);
		$result = $this->db->get('registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** Get appointment by id
	 *@param $id - primary key to get record
	 *
	 */

	/** function to update vopd
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	function update_register_appointment($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('pre_registration', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function get_prebooking_video_history($id)
	{

		$this->db->select('video_history.*, users.name, doctor.name as doctor_name');
		$this->db->join('users', 'users.id=video_history.user_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=video_history.doctor_id', 'LEFT');
		$this->db->where('video_history.video_id', $id);
		$this->db->order_by('video_history.id', 'asc');

		$result = $this->db->get('video_history')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$finalResult = [];
		if (count($result) > 0) {
			foreach ($result as $key => $value) {
				$date = date('d-m-Y', strtotime($value['created_at']));
				if (array_key_exists($date, $finalResult)) {

					$v1['text'] = $value['text'];
					$v1['created_at'] = $value['created_at'];
					$v1['name'] = $value['name'];
					$v1['doctor_name'] = $value['doctor_name'];
					$finalResult[$date][$key] = $v1;
				} else {
					$v1['text'] = $value['text'];
					$v1['created_at'] = $value['created_at'];
					$v1['name'] = $value['name'];
					$v1['doctor_name'] = $value['doctor_name'];
					$finalResult[$date][$key] = $v1;
				}
			}
		}

		return array_reverse($finalResult);
	}
	/** Get appointment by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_prebooking_video_remarks($id)
	{

		$this->db->select('video_remark.*, users.name, doctor.name as doctor_name');
		$this->db->join('users', 'users.id=video_remark.user_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=video_remark.doctor_id', 'LEFT');
		$this->db->where('video_remark.video_id', $id);
		$this->db->order_by('video_remark.id', 'desc');

		$result = $this->db->get('video_remark')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_last_lead_appointment($request)
	{

		$this->db->select('registration.*,appointment.date_app,appointment.time_slot,appointment.blood_pressure,appointment.diagnosis,patient_payment.payment_url,patient_payment.status as payment_status');
		$this->db->join('appointment', 'appointment.patient_id=registration.id', 'LEFT');
		$this->db->join('patient_payment', 'patient_payment.uhid=registration.uhid', 'LEFT');
		$this->db->where('registration.contact_number', $request['phone']);
		$this->db->where('appointment.date_app !=',  NULL);
		$result = $this->db->get('registration')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_last_refer_to_appointment($request)
	{

		$this->db->select('registration.*,refers.lead_type,refers.enquiry_type,refer_payment.status as payment_status,refer_payment.payment_url');
		$this->db->join('refers', 'refers.patient_id=registration.id', 'LEFT');
		$this->db->join('refer_payment', 'refer_payment.refer_id=refers.id', 'LEFT');
		$this->db->where('registration.contact_number', $request['phone']);
		$this->db->where('refers.lead_type !=',  NULL);
		$result = $this->db->get('registration')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
	 */
	function get_patient_lead_visit_detail($request)
	{

		$this->db->select('registration.*,patient.diagnosis,patient.type,patient.pb_confirm_date,patient_payment.payment_url,patient_payment.status as payment_status');
		$this->db->join('patient', 'patient.patient_id=registration.id', 'LEFT');
		$this->db->join('patient_payment', 'patient_payment.uhid=registration.uhid', 'LEFT');
		$this->db->where('registration.contact_number', $request['phone']);
		$this->db->where('patient.type !=',  NULL);
		$result = $this->db->get('registration')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/** Get order by contact number and branch id
	 *@param $id - primary key to get record
	 *
	 */
	function get_order_by_contact($branchId, $contact)
	{
		$this->db->where('branch_id', $branchId);
		$this->db->where('contact_no', $contact);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** Get order by contact number and branch id
	 *@param $id - primary key to get record
	 *
	 */
	function get_order_history_by_contact($contact)
	{
		$userGroupID = $this->session->userdata('group_id');
		// if($userGroupID == 3) {
			$this->db->select('orders.*,users.name as added_by_user, doctor.name as added_by_doctor');
			$this->db->join('users', 'orders.added_by=users.id', 'LEFT');
			$this->db->join('doctor', 'orders.added_by=doctor.id', 'LEFT');
		// } else {
			// $this->db->select('orders.*,users.name as added_by_user');

		// }

		$this->db->group_start();
			$this->db->where('orders.contact_no', $contact);
			$this->db->or_where('orders.alternate_no',$contact);
		$this->db->group_end();
		$this->db->order_by('orders.id', 'desc');
		$result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	// function to add patient payment
	function add_video_payment($params)
	{
		$this->db->insert('video_payment', $params);
		$id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}


	function get_video_pre_booking_payment($patientID, $uhid)
	{
		$this->db->where('video_id', $patientID);
		$this->db->where('pre_booking', 'yes');
		$result = $this->db->get('video_payment')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function payu__refer_himmshome_payment_process($paymentDetail)
	{
		$MERCHANT_KEY = LIVE_PAYU_MERCHANT_KEY; //change  merchant with yours
		$SALT = LIVE_PAYU_SALT;  //change salt with yours
		$URL = LIVE_PAYU_URL;
		//$MERCHANT_KEY = TEST_PAYU_MERCHANT_KEY; //change  merchant with yours
		//$SALT = TEST_PAYU_SALT;  //change salt with yours
		//$URL = TEST_PAYU_URL;
		$product_name = $paymentDetail['product_name'];
		$amount = $paymentDetail['amount'];
		$customer_name = $paymentDetail['customer_name'];
		$customer_emial = $paymentDetail['customer_emial'];
		$customer_mobile = $paymentDetail['customer_mobile'];
		$customer_address = $paymentDetail['customer_address'];

		$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
		$transationArr = array('transaction_id' => $txnid);


		$this->update_patient_refer_himmshome_payment_transation_id($paymentDetail['patient_id'], $transationArr);
		$udf1 = '';
		$udf2 = '';
		$udf3 = '';
		$udf4 = '';
		$udf5 = '';

		$hashstring = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' . $product_name . '|' . $customer_name . '|' . $customer_emial . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $SALT;

		$hash = strtolower(hash('sha512', $hashstring));

		$success = $paymentDetail['success_url'];
		$fail = $paymentDetail['fail_url'];
		$cancel = $paymentDetail['cancel_url'];

		$data = array(
			'mkey' => $MERCHANT_KEY,
			'tid' => $txnid,
			'hash' => $hash,
			'amount' => $amount,
			'name' => $customer_name,
			'productinfo' => $product_name,
			'mailid' => $customer_emial,
			'phoneno' => $customer_mobile,
			'address' => $customer_address,
			'action' => $URL,
			'sucess' => $success,
			'failure' => $fail,
			'cancel' => $cancel
		);
		return $data;
	}
	function update_patient_refer_himmshome_payment_transation_id($booking_id, $transationArr)
	{
		$this->db->where('id', $booking_id);
		$status = $this->db->update('refer_payment', $transationArr);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_patient_refer_himmshome_result_payment_transation_id($booking_id, $transationArr)
	{
		$this->db->where('transaction_id', $booking_id);
		$status = $this->db->update('refer_payment', $transationArr);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function payu__video_payment_process($paymentDetail)
	{
		$MERCHANT_KEY = LIVE_PAYU_MERCHANT_KEY; //change  merchant with yours
		$SALT = LIVE_PAYU_SALT;  //change salt with yours
		$URL = LIVE_PAYU_URL;
		// $MERCHANT_KEY = TEST_PAYU_MERCHANT_KEY; //change  merchant with yours
		// $SALT = TEST_PAYU_SALT;  //change salt with yours
		// $URL = TEST_PAYU_URL;
		$product_name = $paymentDetail['product_name'];
		$amount = $paymentDetail['amount'];
		$customer_name = $paymentDetail['customer_name'];
		$customer_emial = $paymentDetail['customer_emial'];
		$customer_mobile = $paymentDetail['customer_mobile'];
		$customer_address = $paymentDetail['customer_address'];

		$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
		$transationArr = array('transaction_id' => $txnid);


		$this->update_patient_video_payment_transation_id($paymentDetail['video_id'], $transationArr);
		$udf1 = '';
		$udf2 = '';
		$udf3 = '';
		$udf4 = '';
		$udf5 = '';

		$hashstring = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' . $product_name . '|' . $customer_name . '|' . $customer_emial . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $SALT;

		$hash = strtolower(hash('sha512', $hashstring));

		$success = $paymentDetail['success_url'];
		$fail = $paymentDetail['fail_url'];
		$cancel = $paymentDetail['cancel_url'];

		$data = array(
			'mkey' => $MERCHANT_KEY,
			'tid' => $txnid,
			'hash' => $hash,
			'amount' => $amount,
			'name' => $customer_name,
			'productinfo' => $product_name,
			'mailid' => $customer_emial,
			'phoneno' => $customer_mobile,
			'address' => $customer_address,
			'action' => $URL,
			'sucess' => $success,
			'failure' => $fail,
			'cancel' => $cancel
		);
		return $data;
	}
	function update_patient_video_payment_transation_id($booking_id, $transationArr)
	{
		$this->db->where('video_id', $booking_id);
		$status = $this->db->update('video_payment', $transationArr);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_video_patient_payment_status($booking_id, $transationArr)
	{
		$this->db->where('transaction_id', $booking_id);
		$status = $this->db->update('video_payment', $transationArr);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function payu__refer_himms_payment_process($paymentDetail)
	{
		// print('<pre>');
		// print_r($paymentDetail);
		// print('</pre>'); die;
		$MERCHANT_KEY = LIVE_PAYU_MERCHANT_KEY; //change  merchant with yours
		$SALT = LIVE_PAYU_SALT;  //change salt with yours
		$URL = LIVE_PAYU_URL;
		//$MERCHANT_KEY = TEST_PAYU_MERCHANT_KEY; //change  merchant with yours
		//$SALT = TEST_PAYU_SALT;  //change salt with yours
		//$URL = TEST_PAYU_URL;
		$product_name = $paymentDetail['product_name'];
		$amount = $paymentDetail['amount'];
		$customer_name = $paymentDetail['customer_name'];
		$customer_emial = $paymentDetail['customer_emial'];
		$customer_mobile = $paymentDetail['customer_mobile'];
		$customer_address = $paymentDetail['customer_address'];

		$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
		$transationArr = array('transaction_id' => $txnid);


		$this->update_pre_registration($paymentDetail['booking_id'], $transationArr);
		$this->update_patient_payment_txn_id($paymentDetail['booking_id'], $transationArr);
		$udf1 = '';
		$udf2 = '';
		$udf3 = '';
		$udf4 = '';
		$udf5 = '';

		$hashstring = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' . $product_name . '|' . $customer_name . '|' . $customer_emial . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $SALT;

		$hash = strtolower(hash('sha512', $hashstring));

		$success = $paymentDetail['success_url'];
		$fail = $paymentDetail['fail_url'];
		$cancel = $paymentDetail['cancel_url'];

		$data = array(
			'mkey' => $MERCHANT_KEY,
			'tid' => $txnid,
			'hash' => $hash,
			'amount' => $amount,
			'name' => $customer_name,
			'productinfo' => $product_name,
			'mailid' => $customer_emial,
			'phoneno' => $customer_mobile,
			'address' => $customer_address,
			'action' => $URL,
			'sucess' => $success,
			'failure' => $fail,
			'cancel' => $cancel
		);
		return $data;
	}
	function update_patient_refer_himms_payment_transation_id($booking_id, $transationArr)
	{
		$this->db->where('id', $booking_id);
		$status = $this->db->update('patient_payment', $transationArr);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_refer_patient_payment_status($booking_id, $transationArr)
	{
		$this->db->where('transaction_id', $booking_id);
		$status = $this->db->update('patient_payment', $transationArr);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function verified_video_address($id, $params)
	{
		$this->db->where('patient_id', $id);
		$status = $this->db->update('video', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function get_branch_clinic_list($request = null)
	{
		$this->db->select('branch.*');
		if ($request['pincode']) {

			$this->db->where('branch.pin_code', $request['pincode']);
		}
		$this->db->where('branch.type', 'Clinic');
		$this->db->where('branch.branch_status', 'active');
		$result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/** function to add new video
	 *@param $params - data set to add record
	 *
	 */
	function add_followup($params)
	{
		$this->db->insert('agent_followup', $params);
		$id = $this->db->insert_id();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}

	/** function to add patient package
	 *@param $params - data set to add record
	 *
	 */
	// function check_opd_already_status($phone, $status)
	// {
	// 	$this->db->select('registration.*, appointment.patient_id as appointment_patient_id ,appointment.branch_id as appointment_branch_id,appointment.status as appointment_status ,refers.patient_id as refers_patient_id ,refers.clinic_branch_id as refers_branch_id,refers.status as refers_status');
	// 	$this->db->join('appointment', 'appointment.patient_id=registration.id', 'LEFT');
	// 	$this->db->join('refers', 'refers.patient_id=registration.id', 'LEFT');
	// 	$result = $this->db->get('registration')->result_array();
	// 	// echo $this->db->last_query();
	// 	$db_error = $this->db->error();
	// 	if (!empty($db_error['code'])) {
	// 		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	// 		exit;
	// 	}
	// 	return $result;
	// }

	function getAgentNameById($userId)
	{
		$this->db->where('id', $userId);
		$this->db->where('status', 'active');
		$result = $this->db->get('users')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	function update_pre_registration_status($id, $param)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('pre_registration', $param);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}


	function get_confirmed_prebooking_lead($request)
	{
		$this->db->select('pre_registration.*');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->where('pre_registration.booking_type !=', null);
		$phone 	   = $request['contact_number'] ?? null;
		$start_date 	   = $request['from_date'] ?? null;
		$end_date 	   = $request['to_date'] ?? null;
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		}
		if ($start_date && $end_date) {
			$this->db->where('pre_registration.created_at >=', $start_date);
			$this->db->where('pre_registration.created_at <=', $end_date);
		} else {
			$this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		}
		$this->db->where('pre_registration.status', 'confirmed');
		$result = $this->db->get('pre_registration')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** function to add patient package
	 *@param $params - data set to add record
	 *
	 */
	function check_patient_already_exist_status($phone, $patientType, $followup)
	{
		$this->db->select('pre_registration.*');
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		}
		if($patientType) {
			// $this->db->where('pre_registration.booking_type ==', $patientType);
			$this->db->where_in('pre_registration.booking_type', $patientType);

		}

		if($patientType && $followup) {
			$this->db->group_start();
			$this->db->where_in('pre_registration.booking_type', $patientType);
			$this->db->where('pre_registration.himms_booking_followup_checked !=', $followup);
			$this->db->group_end();
		}
		// $this->db->where('pre_registration.status', 'active');
		$this->db->group_start(); //this will start grouping
    $this->db->where('pre_registration.status', 'active');
    $this->db->or_where('pre_registration.status', 'confirmed');
    $this->db->group_end(); //this will end grouping
		$result = $this->db->get('pre_registration')->row_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_exist_lead_patient_registration_or_greater_than_60_days($contactNumber){
		$leadType = array('Followup','Enquiry','vopd');
		// $this->db->select('registration.*, pre_registration.contact_number as pre_contact_number,pre_registration.created_at as pre_registration_date,patient.id as patient_id, patient.status as patient_status, patient.type as patient_admit_type, patient.created_at as patient_registration_date, appointment.id as appointment_id, appointment.status as appointment_status, appointment.date_app as appointment_date');
		// $this->db->join('pre_registration', 'pre_registration.contact_number=registration.contact_number', 'left');
		// $this->db->join('patient', 'patient.uhid=registration.uhid', 'left');
		// $this->db->join('appointment', 'appointment.uhid=registration.uhid', 'left');
		// $this->db->where('registration.contact_number',$contactNumber);
		$this->db->select('pre_registration.*');
		$this->db->where('contact_number',$contactNumber);
		// $this->db->group_start();
		// $this->db->where('patient.status','active');
		// $this->db->or_where('appointment.status','active');
		// $this->db->group_end();
		$this->db->group_start();
		$this->db->where_not_in('pre_registration.lead_type', $leadType);
		$this->db->group_end();

		// $this->db->group_start();
		// $this->db->or_where('pre_registration.himms_booking_followup_checked !=', 'followup');
		// $this->db->or_where('pre_registration.reffer_to_opd_type !=', 'clinic_address_given');
		// $this->db->or_where('pre_registration.himms_booking_followup_checked =', null);
		// $this->db->or_where('pre_registration.reffer_to_opd_type =', null);
		// $this->db->group_end();
		// $this->db->order_by('id', 'desc');
		$result = $this->db->get('pre_registration')->row_array();
		// echo $this->db->last_query();
			$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	return $result;
	}


	function check_patient_already_status($phone, $patientType)
	{


		$this->db->select('registration.*,pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.email_address,pre_registration.patient_type,appointment.uhid,appointment.patient_id,patient.uhid as patient_uhid,patient.patient_id as patient_p_id,patient_discharge.patient_id as patient_discharge_id');
		$this->db->join('registration', 'registration.contact_number=pre_registration.contact_number', 'LEFT');
		$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'LEFT');
		$this->db->join('patient', 'patient.uhid=registration.uhid', 'LEFT');
		$this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id', 'left');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		}

		if($patientType) {
			// $this->db->where('pre_registration.booking_type ==', $patientType);
			$this->db->where_in('pre_registration.booking_type', $patientType);

		}

		// if ($status) {
		//
		// 	$this->db->where('video.video_status !=', 'closed');
		// }
		$result = $this->db->get('pre_registration')->row_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	function update_patient_report_required_status($id, $params)
	{
		$this->db->where('patient_id', $id);
		$status = $this->db->update('video', $params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}


	function get_video_payment_data($booking_id)
	{
		$this->db->select('video_payment.*');
		$this->db->where('transaction_id', '376f9ebf7a18582a84f9');
		$result = $this->db->get('video_payment')->row_array();
		$db_error = $this->db->error();
		echo $this->db->last_query();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/**
	 * get pre register patient data
	 */

	public function get_single_pre_register_patient_data($id){
		 $branchId=$this->session->userdata('login_branch');
		 $contact_number =$this->input->get('contact_number');
		 $this->db->select('pre_registration.*, branch.name as branch_name');
		 $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		 $this->db->where('pre_registration.id',$id);
		 //$this->db->where('branch_id',$branchId);
		 $result = $this->db->get('pre_registration')->row_array();
		// echo $this->db->last_query();
		// if(empty($result)){
		//  $this->db->select('id');
		//    $this->db->where('contact_number',$contact_number);
		//  $this->db->where('status','active');
		//    $result = $this->db->get('user_leads')->row_array();
		// }
		// echo $this->db->last_query();
		return $result;
	}

	function get_exist_lead_patient_registration($contactNumber,$preRegId,$getLeadType=null){
	$this->db->select('registration.*,pre_registration.id as pre_registration_id,pre_registration.status as pre_reg_status,pre_registration.contact_number as pre_reg_contact_number,patient.id as patient_id, patient.status as patient_status, patient.type as patient_admit_type, patient.created_at as patient_registration_date, appointment.id as appointment_id, appointment.status as appointment_status, appointment.date_app as appointment_date');
	$this->db->join('pre_registration', 'pre_registration.contact_number=registration.contact_number', 'left');
	$this->db->join('patient', 'patient.uhid=registration.uhid', 'left');
	$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'left');
	// if($getLeadType) {
	// 	$this->db->join('video', 'video.patient_id=pre_registration.id', 'left');
	// }
	$this->db->where('registration.contact_number',$contactNumber);
	$this->db->where('pre_registration.contact_number',$contactNumber);
	$this->db->where('pre_registration.id',$preRegId);
	// if($getLeadType) {
	// 	$this->db->where('pre_registration.lead_type','vopd');
	// 	$this->db->where('video.video_status =','closed');
	// } else {
	// 	$this->db->where('pre_registration.status','confirmed');
	// }
	$this->db->where('pre_registration.status','confirmed');
	// $this->db->where('pre_registration.himms_booking_followup_checked =', null);
	$this->db->group_start();
	$this->db->where('patient.status','active');
	$this->db->or_where('appointment.status','active');
	$this->db->group_end();
	$this->db->order_by('id', 'desc');
	$result = $this->db->get('registration')->row_array();
	// echo $this->db->last_query();
		$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
	}


	/** Get appointment by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_prebooking_confirmed_patient_detail($id)
	{
		$branchId = $this->session->userdata('login_branch');

		$this->db->select('pre_registration.*,pre_registration.payment_status as pre_registration_payment_status, doctor.name as doctor_name,video.id as video_id,video.doctor_remark,video.patient_url,video.read_by_agent ,video.pre_booking_status,video.meeting_id, video.diet_chart, video.patient_report ,doctor.name as doctor_name, branch.name as branch_name, video_package.id as video_package_id,video_package.package_id as package_id, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_package.total_days, video_payment.status as payment_status,video_payment.payment_url,video_payment.receipt_url,video_payment.receipt_url,video.patient_report, video_payment.Price,video.time_slot,video.date_app, video.video_status, video.address_verified,video.patient_reschdule ,video.doctor_reschdule,video.patient_report_required,video_payment.transaction_id,pre_registration.created_at,pre_registration.updated_at');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');

		// if ($branchId && $branchId > 0) {
		// 	$this->db->where('pre_registration.branch_id', $branchId);
		// }

		$this->db->where('pre_registration.status', 'confirmed');
		$this->db->where('pre_registration.id', $id);

		$result = $this->db->get('pre_registration')->row_array();
		 // echo $this->db->last_query();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/** Get appointment by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_prebooking_vopd_confirmed_patient_detail($id)
	{
		$branchId = $this->session->userdata('login_branch');

		$this->db->select('pre_registration.*,pre_registration.payment_status as pre_registration_payment_status, doctor.name as doctor_name,video.id as video_id,video.doctor_remark,video.patient_url,video.read_by_agent ,video.pre_booking_status,video.meeting_id, video.diet_chart, video.patient_report ,doctor.name as doctor_name, branch.name as branch_name, video_package.id as video_package_id,video_package.package_id as package_id, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_package.total_days, video_payment.payment_method, video_payment.status as payment_status,video_payment.payment_url,video_payment.receipt_url,video_payment.receipt_url,video.patient_report, video_payment.Price,video.time_slot,video.date_app, video.video_status, video.address_verified,video.patient_reschdule ,video.doctor_reschdule,video.patient_report_required,video_payment.transaction_id,pre_registration.created_at,pre_registration.updated_at');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');

		// if ($branchId && $branchId > 0) {
		// 	$this->db->where('pre_registration.branch_id', $branchId);
		// }

		// $this->db->where('video.video_status =', 'closed');
		$this->db->where('pre_registration.id', $id);

		$result = $this->db->get('pre_registration')->row_array();
		 // echo $this->db->last_query();
		$db_error = $this->db->error();

		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/**
   * check pre register patient already exist or not
   */

  public function check_all_pre_register_patient_exist_without_followup($contact_number){
     $branchId=$this->session->userdata('login_branch');
    $this->db->select('pre_registration.id as pid, pre_registration.uhid, pre_registration.patient, pre_registration.contact_number, pre_registration.booking_type, pre_registration.lead_type, pre_registration.himms_booking_followup_checked, DATE_FORMAT(pre_registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
    // $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
    $this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
    $this->db->where('pre_registration.contact_number',$contact_number);
    $this->db->where('pre_registration.himms_booking_followup_checked =', null);
    //$this->db->where('branch_id',$branchId);
    $result = $this->db->get('pre_registration')->result_array();
    // echo $this->db->last_query();
    if(empty($result)){
     $this->db->select('id');
       $this->db->where('contact_number',$contact_number);
     $this->db->where('status','active');
       $result = $this->db->get('user_leads')->row_array();
    }
    // echo $this->db->last_query();
    return $result;
  }


	/** function to add patient package
	 *@param $params - data set to add record
	 *
	 */
	function check_vopd_revisit_already_status($phone, $status, $preRegId)
	{


		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, pre_registration.lead_type, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.id as video_payment_id,video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('users', 'video.added_by=users.id', 'LEFT');
		$this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		$this->db->where('pre_registration.status', 'active');
		$this->db->where('video.pre_booking', 'yes');
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		}

		if ($status) {

			$this->db->where('video.video_status !=', 'closed');
		}
		$this->db->where('pre_registration.id',$preRegId);
		$result = $this->db->get('pre_registration')->row_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function check_if_video_uhid_exists(){
			 $this->db->select('uhid');
			 $this->db->order_by('id', 'desc');
			 $result = $this->db->get('video')->result_array();
		 //echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result['uhid'];

	 }

	 function get_followup($loginUserID,$userGroupID) {
		  $this->db->select('pre_registration.*');
			if($userGroupID == 10) {
				$this->db->where('pre_registration.added_by', $loginUserID);
			}
			$this->db->where('pre_registration.lead_type', 'followup');
			$this->db->or_where('pre_registration.himms_booking_followup_checked =', 'followup');
	 		$this->db->order_by('id', 'desc');
	 		$result = $this->db->get('pre_registration')->result_array();
			// echo $this->db->last_query();
	 		$db_error = $this->db->error();
	 		if (!empty($db_error['code'])) {
	 			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	 			exit;
	 		}
 		return $result;
	 }


	 function get_added_by($id)
	 {
		 $this->db->select('pre_registration.id,pre_registration.added_by, users.name as added_by_user');
		 $this->db->join('users', 'pre_registration.added_by=users.id', 'LEFT');
		 $this->db->like('pre_registration.id', $id);
		 $result = $this->db->get('pre_registration')->row_array();

		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])) {
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result;
	 }

	 function get_agent_data($id)
	 {
		 $this->db->select('users.*');
		 $this->db->where('group_id', 10);
		 $this->db->where('id', $id);
		 $result = $this->db->get('users')->row_array();

		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])) {
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result;
	 }

	 function get_branch_address_from_sms_tabel($branchID){
		 $result = $this->db->get_where('sms',array('branch_id'=>$branchID))->row_array();
 	 	 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
 	 	 return $result;
	 }


	 function get_followup_by_id($pre_reg_id) {
		 // echo "id is: ".$pre_reg_id; die;
			$this->db->select('pre_registration.*');
			$this->db->group_start();
				$this->db->where('pre_registration.lead_type', 'followup');
				$this->db->or_where('pre_registration.himms_booking_followup_checked =', 'followup');
			$this->db->group_end();
			$this->db->where('pre_registration.id', $pre_reg_id);
			$this->db->order_by('pre_registration.id', 'desc');
			$result = $this->db->get('pre_registration')->row_array();
			// echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
	 }

	 function get_hiimshome_by_id($pre_reg_id) {
		 // echo "id is: ".$pre_reg_id; die;
			$this->db->select('pre_registration.*');
			$this->db->group_start();
				$this->db->where('pre_registration.lead_type', 'himmsHome');
			$this->db->group_end();
			$this->db->where('pre_registration.id', $pre_reg_id);
			$this->db->order_by('pre_registration.id', 'desc');
			$result = $this->db->get('pre_registration')->row_array();
			// echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
	 }

	function get_video_last_uhid($branchId){
			 $this->db->select('uhid');
		 $this->db->where('branch_id',$branchId);
			 $this->db->order_by('id', 'desc');
		 $this->db->limit(1);
				 $result = $this->db->get('video')->row_array();
		 //echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result['uhid'];

	 }


	 function check_order_status_delivered($phone, $status)
	 {
		 $this->db->select('orders.*');
		 $this->db->where('orders.response_id !=', null);
		 if ($phone) {
			 $this->db->like('orders.contact_no', $phone, 'both');
		 }
		 if ($status) {
			 $this->db->where('orders.delivery_status !=', 'delivered');
		 }
		 $result = $this->db->get('orders')->row_array();
		 // echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])) {
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result;
	 }


	 /** function to add new video
		*@param $params - data set to add record
		*
		*/
	 function add_sms_history($params)
	 {
		 $this->db->insert('sms_history', $params);
		 $id = $this->db->insert_id();
		 // echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])) {
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $id;
	 }


	 function get_prebooking_sms_history($id)
	 {

		 $this->db->select('sms_history.*, users.name, doctor.name as doctor_name, pre_registration.patient as patient_name');
		 $this->db->join('pre_registration', 'pre_registration.id=sms_history.pre_registration_id', 'LEFT');
		 $this->db->join('users', 'users.id=sms_history.user_id', 'LEFT');
		 $this->db->join('doctor', 'doctor.id=sms_history.doctor_id', 'LEFT');
		 $this->db->join('video', 'video.id=sms_history.video_id', 'LEFT');
		 $this->db->where('sms_history.pre_registration_id', $id);
		 $this->db->order_by('sms_history.id', 'asc');

		 $result = $this->db->get('sms_history')->result_array();
		 // echo $this->db->last_query();
		 $db_error = $this->db->error();

		 if (!empty($db_error['code'])) {
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }

		 $finalResult = [];
		 if (count($result) > 0) {
			 foreach ($result as $key => $value) {
				 $date = date('d-m-Y', strtotime($value['created_at']));
				 if (array_key_exists($date, $finalResult)) {
					 $v1['id'] = $value['id'];
					 $v1['title'] = $value['title'];
					 $v1['text'] = $value['text'];
					 $v1['created_at'] = $value['created_at'];
					 $v1['name'] = $value['name'];
					 $v1['doctor_name'] = $value['doctor_name'];
					 $finalResult[$date][$key] = $v1;
				 } else {
					 $v1['id'] = $value['id'];
					 $v1['title'] = $value['title'];
					 $v1['text'] = $value['text'];
					 $v1['created_at'] = $value['created_at'];
					 $v1['name'] = $value['name'];
					 $v1['doctor_name'] = $value['doctor_name'];
					 $finalResult[$date][$key] = $v1;
				 }
			 }
		 }

		 return array_reverse($finalResult);
	 }


	 function get_dashboard_vopd_status($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	 {
		 // echo "<PRE>"; print_r($request);die;
		 $loginUserID = $this->session->userdata('id');
		 $UserGroupID = $this->session->userdata('group_id');
		 $getLeadType = $request['lead_type'] ?? null;

		 $this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.lead_type,pre_registration.himms_booking_followup_checked,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,pre_registration.created_at, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status,video_payment.payment_url');
		 $this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		 $this->db->join('users', 'video.added_by=users.id', 'LEFT');
		 $this->db->join('video_payment', 'video_payment.video_id=video.id', 'LEFT');
		 // $this->db->join('doctor', 'doctor.id=pre_registration.doctor_id', 'LEFT');
		 $this->db->join('doctor', 'doctor.id=pre_registration.added_by', 'LEFT');
		 $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		 $this->db->join('video_package', 'video_package.video_id=video.id', 'LEFT');
		 $this->db->where('pre_registration.status', 'active');
		 // $this->db->where('pre_registration.status', 'active');
		 if ($UserGroupID == 10) {
			 $this->db->group_start();
			 $this->db->where('pre_registration.lead_type =', 'vopd');
			 $this->db->or_where('pre_registration.himms_booking_followup_checked =', 'followup');
			 $this->db->where_not_in('pre_registration.lead_type',$getLeadType);
			 $this->db->group_end();
		 } else {
			 $this->db->where('video.pre_booking', 'yes');
		 }


		 if ($UserGroupID == 3 || $UserGroupID == 4) {
			 $this->db->where('video.doctor_id', $loginUserID);
		 }

		 if ($UserGroupID == 11) {
			 $this->db->where('video_payment.status', 'paid');
		 }

		 if ($UserGroupID == 10) {
			  $this->db->where('video.added_by', $loginUserID);
		 }


		 $status        = $request['status'] ?? null;
		 // $paymentStatus = $request['payment_status'] ?? null;
		 // $doctorAssign  = $request['doctor_assign'] ?? null;
		 // $read_by_agent = $request['read_by_agent'] ?? null;
		 // $phone 		   = $request['phone_no'] ?? null;
		 // $getPhoneNo 		   = $_POST['phone_number'] ?? null;
		 // $start_date    = $_POST['start_date'] ?? null;
		 // $end_date 	   = $_POST['end_date'] ?? null;

		 // if ($getPhoneNo) {
			//  $this->db->like('pre_registration.contact_number', $getPhoneNo, 'both');
		 // } else if($phone) {
			//  $this->db->like('pre_registration.contact_number', $phone, 'both');
		 // } else {
			//  if ($UserGroupID == 10) {
			// 	 $this->db->where('video.added_by', $loginUserID);
			//  }
		 // }

		 if ($status) {
			 if ($status == 'overdue') {
				 $currentDate = date('Y-m-d');
				 $this->db->where('video.date_app <', $currentDate);
				 // $this->db->where("(video.date_app <= now())");
				 $this->db->where('video.video_status !=', 'closed');
				 $this->db->where('video.doctor_id !=', 0);
			 } if($status == 'closed') {
				 $this->db->where('video.video_status =', 'closed');
			 } else if($status == 'open') {
				 $this->db->where('video.video_status =', 'open');
			 } else if($status == 'reopen') {
				 $this->db->where('video.video_status =', 'reopen');
			 } else if($status == 'inprogress') {
				 $this->db->where('video.video_status =', 'inprogress');
			 } else if($status == 'assigned') {
				 $this->db->where('video.video_status =', 'assigned');
			 }
			 else {
				 // $this->db->where('video.video_status', $status);
				 // $this->db->where('video.video_status !=', 'closed');
			 }
		 }
		 // if ($read_by_agent != null) $this->db->where('video.read_by_agent', $read_by_agent);
		 // if ($paymentStatus) $this->db->where('video_payment.status', $paymentStatus);
		 // if ($doctorAssign) $this->db->where('pre_registration.doctor_id', 0);

		 // if ($start_date && $end_date) {
			//  $this->db->where('pre_registration.created_at >=', $start_date);
			//  $this->db->where('pre_registration.created_at <=', $end_date);
		 // } else {
			//  $this->db->where('pre_registration.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
		 // }

		 if ($limit) {
			 $this->db->limit($limit, $start);
		 }

		 // if ($order && $dir) {
		 // 	$this->db->order_by($order, $dir);
		 // }

		 $this->db->order_by('id', 'desc');
		 $result = $this->db->get('pre_registration')->result_array();
		 // echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])) {
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result;
	 }


	 function get_hiimshome($loginUserID,$userGroupID) {
			$this->db->select('pre_registration.*');
			if($userGroupID == 10) {
				$this->db->where('pre_registration.added_by', $loginUserID);
			}
			$this->db->where('pre_registration.lead_type', 'himmsHome');
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('pre_registration')->result_array();
			// echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
	 }
}
