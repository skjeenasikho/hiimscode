<?php

/**
 * Author: Sandeep Kumar
 * Desc: Development
 */
class Report_model extends CI_Model
{
	protected $department = 'department';

    function __construct(){
        parent::__construct();
		$this->db = $this->load->database('slave', TRUE);

    }

    /** Get OPD patient date wise report
	 *@param $id - primary key to get recordF
	 *
     */
    function get_opd_patient_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,appointment.uhid,registration.age,registration.gender,registration.contact_number,appointment.diagnosis,doctor.name as doctor_name,appointment.date_app,appointment.remark,appointment.pre_booking,appointment.pre_booking_status, branch.name as branch_name');
         $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
         $this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		if($params['report_date']=='today'){
		 $this->db->where('appointment.date_app', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('appointment.date_app', date('Y-m-d', strtotime("yesterday")));
		}else{
		 $this->db->where('appointment.date_app >=', $params['start_date']);
		 $this->db->where('appointment.date_app <=', $params['end_date']);
		}
		 if($branchId>0 && $this->session->userdata('id') != 395){
		 $this->db->where('appointment.branch_id',$branchId);
		}
		$this->db->where('appointment.status','active');
		$this->db->order_by('appointment.id', 'desc');
		$this->db->group_by('appointment.id');
	    $result = $this->db->get('appointment')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_opd_detail_patient_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,appointment.uhid,registration.age,registration.parent_name as parent_name,registration.gender,registration.contact_number,registration.pin_code as pincode,
		,registration.address as address,
		,registration.area as area,
		,registration.tehsil as tehsil,
		,registration.city as city,
		,registration.state as state,
		,registration.country as country,
		,registration.marital_status as marital_status,
		,registration.aadhar_card_no as aadhar_card_no,
		,registration.occupation as occupation,
		,registration.height as height,
		,registration.weight as weight,
		,registration.blood_group as blood_group,
		,registration.allergies as allergies,
		,registration.surgeries as surgeries,
		,registration.diet_type as diet_type,
		,registration.guardian_name as guardian_name,
		,registration.guardian_mobile as guardian_mobile,
		,registration.guardian_age as guardian_age,
		,registration.guardian_occupation as guardian_occupation,
		,registration.addiction as addiction,
		,registration.patient_type as patient_type,
		,registration.patient_sub_type as patient_sub_type,
		,registration.benificiary_id as benificiary_id,
		,registration.scheme_type as scheme_type,
		,registration.insurance_company as insurance_company,
		,registration.ayush_covered as ayush_covered,
		,registration.remark as remark,
		,registration.referral_clinic as referral_clinic,
		,registration.religion as religion,
		,registration.landmark as landmark,
		,registration.symptoms as symptoms,
		,registration.problems as problems,
		,registration.pulse as pulse,
		,registration.spo2 as spo2,
		,registration.created_at as created_at,
		appointment.diagnosis,doctor.name as doctor_name,appointment.date_app,appointment.remark,appointment.pre_booking,appointment.pre_booking_status, branch.name as branch_name,d1.name as diagnosis_name,
    	d2.name as sub_diagnosis_name,users.name as addedName');
         $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
         $this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		 $this->db->join('diagnosis as d1', 'd1.id = registration.diagnosis', 'LEFT');
		 $this->db->join('diagnosis as d2', 'd2.id = registration.sub_diagnosis', 'LEFT');
		 $this->db->join('users', 'users.id=registration.added_by', 'LEFT');
		if($params['report_date']=='today'){
		 $this->db->where('appointment.date_app', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('appointment.date_app', date('Y-m-d', strtotime("yesterday")));
		}else{
		 $this->db->where('appointment.date_app >=', $params['start_date']);
		 $this->db->where('appointment.date_app <=', $params['end_date']);
		}
		 if($branchId>0 && $this->session->userdata('id') != 395){
		 $this->db->where('appointment.branch_id',$branchId);
		}
		$this->db->where('registration.status','active');
		$this->db->where('appointment.status','active');
		$this->db->order_by('appointment.id', 'desc');
		$this->db->group_by('appointment.id');
	    $result = $this->db->get('appointment')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    /** Get IPD patient date wise report
	 *@param $id - primary key to get record
	 *
     */
	function get_ipd_patient_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		 $this->db->select('registration.patient as patient_name,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,appointment.diagnosis,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,patient_discharge.created_at as discharge_date,appointment.diagnosis as apointment_diagnosis,appointment.doctor_fee,room.room_type, branch.name as branch_name');
			$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
			$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
			$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
			$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
			$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
			$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
			$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'LEFT');
		   $this->db->join('patient_discharge', 'patient_discharge.uhid=registration.uhid', 'LEFT');
		   $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		  $this->db->where('patient.status','active');
		  if($branchId>0 && $this->session->userdata('id') != 395){
		  $this->db->where('patient.branch_id',$branchId);
		 }
		 $this->db->where('patient.type','ipd');

		if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->group_by('patient.id');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $result = $this->db->get('patient')->result_array();
        //echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_ipd_detail_patient_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
			$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,
		,registration.pin_code as pincode,
		,registration.address as address,
		,registration.area as area,
		,registration.tehsil as tehsil,
		,registration.city as city,
		,registration.state as state,
		,registration.country as country,
		,registration.marital_status as marital_status,
		,registration.aadhar_card_no as aadhar_card_no,
		,registration.occupation as occupation,
		,registration.height as height,
		,registration.weight as weight,
		,registration.blood_group as blood_group,
		,registration.allergies as allergies,
		,registration.surgeries as surgeries,
		,registration.diet_type as diet_type,
		,registration.guardian_name as guardian_name,
		,registration.guardian_mobile as guardian_mobile,
		,registration.guardian_age as guardian_age,
		,registration.guardian_occupation as guardian_occupation,
		,registration.addiction as addiction,
		,registration.patient_type as patient_type,
		,registration.patient_sub_type as patient_sub_type,
		,registration.benificiary_id as benificiary_id,
		,registration.scheme_type as scheme_type,
		,registration.insurance_company as insurance_company,
		,registration.ayush_covered as ayush_covered,
		,registration.remark as remark,
		,registration.referral_clinic as referral_clinic,
		,registration.religion as religion,
		,registration.landmark as landmark,
		,registration.symptoms as symptoms,
		,registration.problems as problems,
		,registration.pulse as pulse,
		,registration.spo2 as spo2,
		,registration.created_at as registration_at,
		appointment.diagnosis,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,patient_discharge.created_at as discharge_date,appointment.diagnosis as apointment_diagnosis,appointment.doctor_fee,room.room_type, branch.name as branch_name');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
		$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
		$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'LEFT');
		$this->db->join('patient_discharge', 'patient_discharge.uhid=registration.uhid', 'LEFT');
		$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		$this->db->where('patient.status','active');
		if($branchId>0 && $this->session->userdata('id') != 395){
			$this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.type','ipd');

		if($params['report_date']=='today'){
			$this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->group_by('patient.id');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $result = $this->db->get('patient')->result_array();
        //echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	    /** Get Day care patient date wise report
	 *@param $id - primary key to get record
	 *
     */
	function get_daycare_patient_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		 $this->db->select('registration.patient as patient_name,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,appointment.diagnosis,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,patient_discharge.created_at as discharge_date,appointment.diagnosis as apointment_diagnosis,appointment.doctor_fee,room.room_type, branch.name as branch_name');
			$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
			$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
			$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
			$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
			$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
			$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
			$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'LEFT');
		   $this->db->join('patient_discharge', 'patient_discharge.uhid=registration.uhid', 'LEFT');
		   $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		   //$this->db->where('patient.status','active');

		if($branchId>0 && $this->session->userdata('id') != 395){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.type','day_care');
		if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_daycare_detail_patient_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
			$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,
		,registration.pin_code as pincode,
		,registration.address as address,
		,registration.area as area,
		,registration.tehsil as tehsil,
		,registration.city as city,
		,registration.state as state,
		,registration.country as country,
		,registration.marital_status as marital_status,
		,registration.aadhar_card_no as aadhar_card_no,
		,registration.occupation as occupation,
		,registration.height as height,
		,registration.weight as weight,
		,registration.blood_group as blood_group,
		,registration.allergies as allergies,
		,registration.surgeries as surgeries,
		,registration.diet_type as diet_type,
		,registration.guardian_name as guardian_name,
		,registration.guardian_mobile as guardian_mobile,
		,registration.guardian_age as guardian_age,
		,registration.guardian_occupation as guardian_occupation,
		,registration.addiction as addiction,
		,registration.patient_type as patient_type,
		,registration.patient_sub_type as patient_sub_type,
		,registration.benificiary_id as benificiary_id,
		,registration.scheme_type as scheme_type,
		,registration.insurance_company as insurance_company,
		,registration.ayush_covered as ayush_covered,
		,registration.remark as remark,
		,registration.referral_clinic as referral_clinic,
		,registration.religion as religion,
		,registration.landmark as landmark,
		,registration.symptoms as symptoms,
		,registration.problems as problems,
		,registration.pulse as pulse,
		,registration.spo2 as spo2,
		,registration.created_at as registration_at,
		appointment.diagnosis,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,patient_discharge.created_at as discharge_date,appointment.diagnosis as apointment_diagnosis,appointment.doctor_fee,room.room_type, branch.name as branch_name');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
		$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
		$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'LEFT');
		$this->db->join('patient_discharge', 'patient_discharge.uhid=registration.uhid', 'LEFT');
		$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		//$this->db->where('patient.status','active');

		if($branchId>0 && $this->session->userdata('id') != 395){
			 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.type','day_care');
		if($params['report_date']=='today'){
			$this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	/** Get diagnosis and date wise OPD patient filter report
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_diagnosis_patient_filter_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,appointment.uhid,registration.age,registration.gender,registration.contact_number,appointment.diagnosis,doctor.name as doctor_name,appointment.date_app,appointment.remark');
         $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		if($params['report_date']=='today'){
		 $this->db->where('appointment.date_app', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('appointment.date_app', date('Y-m-d', strtotime("yesterday")));
		}else{
		 $this->db->where('appointment.date_app >=', $params['start_date']);
		 $this->db->where('appointment.date_app <=', $params['end_date']);
		}
		 if($branchId>0){
		 $this->db->where('appointment.branch_id',$branchId);
		}
		$this->db->where('appointment.diagnosis',$params['diagnosis']);
		$this->db->where('appointment.status','active');
		$this->db->order_by('appointment.id', 'desc');
	    $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    /** Get diagnosis and date wise IPD patient filter report
	 *@param $id - primary key to get record
	 *
     */
    function get_ipd_diagnosis_patient_filter_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,patient.diagnosis,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.remark');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		 $this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
		if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		 if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.diagnosis',$params['diagnosis']);
		$this->db->where('patient.type','ipd');
		$this->db->order_by('patient.id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get diagnosis and date wise Day care patient filter report
	 *@param $id - primary key to get record
	 *
     */
    function get_daycare_diagnosis_patient_filter_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.patient as patient_name,patient.uhid,registration.age,registration.gender,registration.contact_number,patient.diagnosis,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.remark');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
    	 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
		if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.diagnosis',$params['diagnosis']);
		$this->db->where('patient.type','day_care');
		$this->db->order_by('patient.id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get get date wise naturopathy staff sheet report
	 *@param $id - primary key to get record
	 *
     */
	function get_naturopathy_staff_sheet_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.uhid,registration.patient as patient_name,naturopathy_staff_sheet.therapy_name,naturopathy_staff_sheet.bed_number,naturopathy_staff_sheet.weight_before,naturopathy_staff_sheet.bp_before,naturopathy_staff_sheet.pulse_before,naturopathy_staff_sheet.weight_after,naturopathy_staff_sheet.bp_after,naturopathy_staff_sheet.pulse_after,naturopathy_staff_sheet.swelling,naturopathy_staff_sheet.water_intake,naturopathy_staff_sheet.urine_output,naturopathy_staff_sheet.therapy_timing,naturopathy_staff_sheet.total_hour_minute,naturopathy_staff_sheet.remark,naturopathy_staff_sheet.created_at');
		$this->db->join('patient', 'patient.id=naturopathy_staff_sheet.patient_id', 'left');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');

		if($params['report_date']=='today'){
		 $this->db->where('naturopathy_staff_sheet.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('naturopathy_staff_sheet.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('naturopathy_staff_sheet.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('naturopathy_staff_sheet.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('naturopathy_staff_sheet.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('naturopathy_staff_sheet.created_at <=', $params['end_date']." 23:59:59");
		}
		 if($branchId>0){
		 $this->db->where('registration.branch_id',$branchId);
		}
		$this->db->order_by('naturopathy_staff_sheet.id', 'desc');
        $result = $this->db->get('naturopathy_staff_sheet')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

		}

   /** Get get date wise naturopathy staff sheet report
	 *@param $id - primary key to get record
	 *
    */
       function bed_status_sheet_export($param){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		if($param['bedStatus']=='all'){
         $this->db->select('floor.floor, room.room_number, beds.bed_number, patient.uhid, registration.patient as patient_name, branch.name as branch_name');
		 $this->db->join('room', 'room.id=beds.room_id','left');
		 $this->db->join('floor', 'floor.id=beds.floor_id','left');
		 $this->db->join('patient_room', 'patient_room.bed_number=beds.id AND patient_room.status="active"','left');
		 $this->db->join('patient', 'patient.id=patient_room.patient_id','left');
		 $this->db->join('registration', 'registration.id=patient.patient_id','left');
		 $this->db->join('branch', 'branch.id=beds.branch_id','left');
       }
		if($param['bedStatus']=='occupied'){
		 $this->db->select('floor.floor, room.room_number, beds.bed_number, patient.uhid, registration.patient as patient_name, branch.name as branch_name');
		 $this->db->join('floor', 'floor.id=beds.floor_id','left');
		 $this->db->join('room', 'room.id=beds.room_id','left');
		 $this->db->join('patient_room', 'patient_room.bed_number=beds.id AND patient_room.status="active"','left');
		 $this->db->join('patient', 'patient.id=patient_room.patient_id','left');
		 $this->db->join('registration', 'registration.id=patient.patient_id','left');
		 $this->db->join('branch', 'branch.id=beds.branch_id','left');
		 $this->db->where('beds.available','no');
   	    }
		if($param['bedStatus']=='readyToMove'){
		 $this->db->select('floor.floor,room.room_number, beds.bed_number, branch.name as branch_name');
		 $this->db->join('room', 'room.id=beds.room_id','left');
		 $this->db->join('floor', 'floor.id=beds.floor_id','left');
		 $this->db->join('branch', 'branch.id=beds.branch_id','left');
		 $this->db->where('beds.available','yes');
		}
		if($param['bedStatus']=='cleaning'){
		 $this->db->select('floor.floor,room.room_number, beds.bed_number, branch.name as branch_name');
		 $this->db->join('room', 'room.id=beds.room_id','left');
		 $this->db->join('floor', 'floor.id=beds.floor_id','left');
		 $this->db->join('branch', 'branch.id=beds.branch_id','left');
		 $this->db->where('beds.available','cleaning');
		}
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);
		}
		 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
		 $this->db->order_by('beds.bed_number', 'ASC');
         $result = $this->db->get('beds')->result_array();
		 //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** room availability sheet export of current date
	 *@param $id - primary key to get record
	 *
    */
function room_availability_sheet_export($params){
        $branchId=$this->session->userdata('login_branch');
        if($branchId ==0){
            $branchId=$params['branch_id'];
        }
        //$result=$this->db->query("SELECT (SELECT floor.floor FROM floor WHERE room.floor_id=floor.id) as floor, room.room_number, room.room_type, room.bed_capacity, (SELECT COUNT(*) FROM patient_room WHERE patient_room.room_id=room.id and patient_room.status='active') as occupied FROM room where room.branch_id=$branchId AND room.status='active' ORDER BY floor ASC, room_number ASC")->result_array();
        $this->db->select('
            floor.floor,
            room.room_number,
            room.room_type,
            room.bed_capacity,
            COUNT(patient_room.id) as occupied
        ');
        $this->db->from('room');
        $this->db->join('floor', 'floor.id = room.floor_id', 'LEFT');
        $this->db->join('patient_room', 'patient_room.room_id = room.id AND patient_room.status="active"', 'LEFT');
        if($branchId > 0){
            $this->db->where('room.branch_id', $branchId);
        }
        $this->db->where('room.status', 'active');
        $this->db->group_by('room.id');
        $this->db->order_by('floor.floor ASC, room.room_number ASC');
        $result = $this->db->get()->result_array();
        //echo $this->db->last_query();die;
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

  /** Get financial report date wise
	 *@param $id - primary key to get record
	 *
     */
    function get_financial_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('patient_invoices.id,CONCAT(company_initials, year, month, serial_no) as invoice_id,patient_invoices.amount_with_tax,patient_discount.discount_percentage,patient_discount.discount_fixed,patient_invoices.payment_type,patient_invoices.uhid,patient_invoices.patient_name,registration.age,registration.gender,registration.contact_number,patient_invoices.patient_location,patient_invoices.patient_address,doctor.name as doctor_name,patient.diagnosis,registration.patient_type,patient_invoices.created');
        $this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'LEFT');
		$this->db->join('patient_discount', 'patient_discount.patient_id=patient_invoices.patient_id', 'LEFT');
		if($params['type']=='OPD'){
          $this->db->join('appointment as patient', 'patient.uhid=registration.uhid', 'LEFT');
		  }else{
          $this->db->join('patient', 'patient.uhid=registration.uhid', 'LEFT');
		  }
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');

		if($params['uhid']){
           $this->db->where('patient_invoices.uhid',$params['uhid']);
		}
        if($params['contact_no']){
           $this->db->where('registration.contact_number',$params['contact_no']);
		}
        if($params['patient_type']){
           $this->db->where('registration.patient_type',$params['patient_type']);
		}
		if($params['diagnosis']){
		   $this->db->where('patient.diagnosis',$params['diagnosis']);
		}
		if($params['doctor']){
           $this->db->where('patient.doctor_id',$params['doctor']);
		}

		if($params['report_date']=='today'){
		 $this->db->where('patient_invoices.created >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_invoices.created <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient_invoices.created >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient_invoices.created <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient_invoices.created >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_invoices.created <=', $params['end_date']." 23:59:59");
		}
		 if($branchId>0){
		 $this->db->where('patient_invoices.branch_id',$branchId);
		}
		$this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get financial discount approval financial report
	 *@param $id - primary key to get record
	 *
     */

	 function get_discount_approval_financial_report($POST, $count = false){
		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59',strtotime($POST['end_date']));
        if( $POST['report_date'] == 'today' ){
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        }elseif($POST['report_date'] == 'yesterday'){
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
        }

		$this->db->select('patient_discount.discount_type, patient_discount.total_amount, patient_discount.discount_percentage, patient_discount.discount_fixed, branch.name as branchName, patient_discount.invoice_id, registration.uhid, registration.patient as name, registration.gender, registration.patient_type as patientCat, users.name as addedBy, approvedByUser.name as approvedUserName, approvedByDoc.name as approvedDocName, patient_discount.created_at, patient_discount.patient_type as type')
				->join('patient_invoices', 'patient_invoices.id=patient_discount.invoice_id', 'inner')
				->join('branch', 'branch.id=patient_discount.branch_id', 'inner')
				->join('registration', 'registration.uhid=patient_invoices.uhid', 'inner')
				->join('users', 'users.id=patient_discount.added_by', 'left')
				->join('users as approvedByUser', 'approvedByUser.id=patient_discount.approved_by AND patient_discount.approved_group_id != 3', 'left')
				->join('doctor as approvedByDoc', 'approvedByDoc.id=patient_discount.approved_by AND patient_discount.approved_group_id = 3', 'left');


		if( !in_array($POST['role_id'], [1, 7, 17]) ){
            $this->db->where('branch.id', $POST['branch_id']);
        }

		$this->db->group_start()
			->where('patient_discount.created_at >=', $startDate)
			->where('patient_discount.created_at <=', $endDate)
		->group_end();

		if($params['discount_requester']){
           $this->db->where('patient_discount.added_by',$params['discount_requester']);
		}
		if($params['discount_approval']){
           $this->db->where('patient_discount.approved_by',$params['discount_approval']);
		}
		if($params['uhid']){
           $this->db->where('patient_invoices.uhid',$params['uhid']);
		}
        if($params['contact_no']){
           $this->db->where('registration.contact_number',$params['contact_no']);
		}
        if($params['patient_type']){
           $this->db->where('registration.patient_type',$params['patient_type']);
		}


		$result = $this->db->where('patient_discount.status','approved')
			->order_by('patient_discount.id', 'desc')
			->get('patient_discount');
		if($count){
			$result = $result->count_all_result();
		}else{
			$result = $result->result_array();
		}
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	 } 

    function get_discount_approval_financial_report_old($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('patient_discount.discount_type,patient_discount.total_amount,patient_discount.discount_percentage,patient_discount.discount_fixed,patient_invoices.id as invoice_id,patient_invoices.uhid,patient_invoices.patient_name,registration.age,registration.gender,registration.contact_number,patient_invoices.patient_location,patient_invoices.patient_address,doctor.name as doctor_name,patient.diagnosis,registration.patient_type,user1.name as added_by,appdoctor.name as approved_by, DATE_FORMAT(patient_discount.created_at ,"%d-%m-%Y") as date');
        $this->db->join('patient_invoices', 'patient_invoices.patient_id=patient_discount.patient_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'LEFT');
		if($params['type']=='OPD'){
          $this->db->join('appointment as patient', 'patient.uhid=registration.uhid', 'LEFT');
		}else{
          $this->db->join('patient', 'patient.uhid=registration.uhid', 'LEFT');
		}
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
        $this->db->join('doctor as appdoctor', 'appdoctor.id=patient_discount.approved_by', 'LEFT');
		$this->db->join('users as user1', 'user1.id=patient_discount.added_by', 'LEFT');
		if($params['discount_requester']){
           $this->db->where('patient_discount.added_by',$params['discount_requester']);
		}
		if($params['discount_approval']){
           $this->db->where('patient_discount.approved_by',$params['discount_approval']);
		}
		if($params['uhid']){
           $this->db->where('patient_invoices.uhid',$params['uhid']);
		}
        if($params['contact_no']){
           $this->db->where('registration.contact_number',$params['contact_no']);
		}
        if($params['patient_type']){
           $this->db->where('registration.patient_type',$params['patient_type']);
		}
		if($params['diagnosis']){
		   $this->db->where('patient.diagnosis',$params['diagnosis']);
		}
		if($params['doctor']){
           $this->db->where('patient.doctor_id',$params['doctor']);
		}

		if($params['report_date']=='today'){
		 $this->db->where('patient_discount.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_discount.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient_discount.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient_discount.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient_discount.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_discount.created_at <=', $params['end_date']." 23:59:59");
		}
		 if($branchId>0){
		 $this->db->where('patient_invoices.branch_id',$branchId);
		}
		$this->db->where('patient_discount.status','approved');
		$this->db->order_by('patient_discount.id', 'desc');
        $result = $this->db->get('patient_discount')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

/** Get diagnosis and date uhid,contact and doctor wise patient diagnosis filter report
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_diagnosis_filter_report($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.uhid,registration.patient as patient_name,registration.age,registration.gender,registration.contact_number,registration.patient_type,patient.diagnosis,doctor.name as doctor_name,diagnosis.name as diagnosis_name,patient.created_at');
         if($params['type']=='OPD'){
		  $table='appointment';
          $this->db->join('registration', 'registration.uhid=patient.uhid', 'LEFT');
		  }else{
		  $table='patient';
          $this->db->join('registration', 'registration.uhid=patient.uhid', 'LEFT');
          }
          $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
          $this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'LEFT');

		 if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		if($params['uhid']){
           $this->db->where('patient_invoices.uhid',$params['uhid']);
		}
        if($params['contact_no']){
           $this->db->where('registration.contact_number',$params['contact_no']);
		}
		if(!empty($params['patient_type'])){
		$this->db->where('registration.patient_type',$params['patient_type']);
		}
		if($params['doctor']){
           $this->db->where('patient.doctor_id',$params['doctor']);
		}
		if($params['diagnosis']){
		 $this->db->where('patient.diagnosis',$params['diagnosis']);
		}
		$this->db->order_by('patient.id', 'desc');
	    $result = $this->db->get("$table as patient")->result_array();
		//echo $this->db->last_query();
		//die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_patient_referral_report($params){
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('registration.uhid,registration.patient as patient_name,registration.age,registration.gender,registration.contact_number,registration.city,registration.state,registration.patient_type,patient.diagnosis,doctor.name as doctor_name,ref_doctor.name as ref_doctor,patient_referral.referral_name,patient_referral.referral_mobile,registration.created_at');
         if($params['type']=='OPD'){
			  $this->db->join('appointment as patient', 'patient.uhid=patient_referral.uhid', 'LEFT');
		  }else{
		  $this->db->join('patient', 'patient.uhid=patient_referral.uhid', 'LEFT');
          }
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('registration', 'registration.uhid=patient_referral.uhid', 'LEFT');
		 $this->db->join('doctor as ref_doctor', 'ref_doctor.id=patient_referral.doctor_id', 'LEFT');
		 if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}

		if(!empty($params['diagnosis'])){
		$this->db->where('patient.diagnosis',$params['diagnosis']);
		}
		if(!empty($params['patient_type'])){
		$this->db->where('registration.patient_type',$params['patient_type']);
		}
		if(!empty($params['doctor'])){
           $this->db->where('patient.doctor_id',$params['doctor']);
		}
		if($params['referral_doctor_id']>0){
		  $this->db->where('patient_referral.doctor_id',$params['doctor']);
		}
		if($params['referral_doctor_id']=='other'){
		  $this->db->where('patient_referral.doctor_id',0);
		}

		$this->db->order_by('patient_referral.id', 'desc');

	    $result = $this->db->get("patient_referral")->result_array();
		//echo "<pre>";
		//print_r($result); die;
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	function get_branch_expense_report_export($params){
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		$this->db->select('expense_category.category,expSubCat.category as sub_category,expense.title,expense.amount,expense.bill_number,branch.name as branch_name,expense.remark,DATE_FORMAT(expense.bill_date,"%d-%m-%Y") as bill_date ,DATE_FORMAT(expense.created_at,"%d-%m-%Y") as added_date');
         $this->db->join('expense_category', 'expense_category.id=expense.category', 'LEFT');
         $this->db->join('expense_category as expSubCat', 'expSubCat.id=expense.sub_category', 'LEFT');
         $this->db->join('branch', 'branch.id=expense.branch_id', 'LEFT');
		if(!empty($params['expense_category'])){
		$this->db->where('expense.category',$params['expense_category']);
		}
		if(!empty($params['expense_sub_category'])){
		$this->db->where('expense.sub_category',$params['expense_sub_category']);
		}
		if($params['report_date']=='today'){
		 $this->db->where('expense.bill_date', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('expense.bill_date', date('Y-m-d', strtotime("yesterday")));
		}else{
		 $this->db->where('expense.bill_date >=', $params['start_date']);
		 $this->db->where('expense.bill_date <=', $params['end_date']);
		}
		 if($branchId>0){
		 $this->db->where('expense.branch_id',$branchId);
		}
		$this->db->order_by('expense.id', 'desc');
	    $result = $this->db->get('expense')->result_array();
		//echo "<pre>";
		//print_r($result); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	function getRetailSalesOrderReportExport($POST){ 
		//pre($POST);

		// $startDate = date('Y-m-d 00:00:00', strtotime('2024-02-01'));
		// $endDate = date('Y-m-d 23:59:59',strtotime('2024-02-02'));

		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate = date('Y-m-d 23:59:59',strtotime($POST['end_date']));
		if( $POST['report_date'] == 'today' ){
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		}elseif($POST['report_date'] == 'yesterday'){
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}

		$this->db->select('orders.id, orders.patient_uhid, orders.customer_name, orders.sell_type, orders.response_id, orders.address, orders.state, orders.district, orders.area, orders.pin_code, orders.payment_method, orders.order_type, orders.resale_id, orders.last_contact, orders.created_at as order_date, branch.branch_user, branch.name, order_product.medicine_name, order_product.prodcode, order_product.hsn_code, order_product.quantity, order_product.status, order_product.price, order_product.discount, order_product.final_price, order_product.gst_rate, patient_payment.remark as payment_remark, orders.doctor_name, doctor.name as doctorName, patient_invoices.patient_id, patient_invoices.patient_type as patient_type_invoice, patient.patient_opd_id, opdoctor.name as opd_doctor, franchise.name as franchise_name');
		$this->db->from('orders');
		$this->db->join('branch', 'branch.id = orders.branch_id', 'left');
		$this->db->join('order_product', 'order_product.order_id = orders.id', 'left');
		$this->db->join('patient_payment', 'patient_payment.order_id = orders.id', 'left');
		$this->db->join('doctor', 'doctor.id = orders.doctor_id', 'left');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'left');
		$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'left');
		$this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'left');
		$this->db->join('doctor as opdoctor', 'opdoctor.id = appointment.doctor_id', 'left');
		$this->db->join('branch as franchise', 'franchise.id = orders.franchise_id', 'left');

		$this->db->where('orders.created_at >=', "{$startDate}");
		$this->db->where('orders.created_at <=', "{$endDate}");
		$this->db->where('orders.order_type', 'retail');
		$this->db->where_in('orders.delivery_status', ['delivered', 'pending', 'new']);

		if(!empty($POST['uhid'])){
			$this->db->where('orders.patient_uhid',$POST['uhid']);
		}

		if( isset($POST['allbranch']) ){
			$this->db->where_in('orders.branch_id', $POST['allbranch']);
		}elseif($POST['branch_id'] > 0){
			$this->db->where('orders.branch_id', $POST['branch_id']);
		}

		if(!empty($POST['contact_no'])){
			$this->db->where('orders.contact_no',$POST['contact_no']);
		}

		$this->db->order_by('orders.id', 'desc');

		$result = $this->db->get()->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	function get_retail_sales_order_report_export($params){
		
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
			$patient_type = $params['patient_type'];
			$payment_type = $params['payment_type'];
		}	
		$this->db->select('orders.id,DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name,orders.sell_type,orders.response_id,order_product.medicine_name,order_product.prodcode, order_product.hsn_code,order_product.quantity,orders.address,orders.state,orders.district,orders.tehsil,orders.area,orders.pin_code, order_product.price, order_product.discount, order_product.final_price,branch.branch_user as branch_user,branch.name as branch_name, order_product.status, order_product.gst_rate,orders.payment_method,orders.order_type,patient_payment.remark as payment_remark,orders.doctor_name,doctor.name as doctorName,registration.uhid as p_uhid,registration.patient_type,services.category as service_category,services.sub_category as service_sub_category,orders.resale_id,orders.last_contact,order_wallet.id as order_wallet_invoice_id, patient_invoices.patient_id,patient_invoices.patient_type as patient_type_invoice,patient_invoices.year,patient_invoices.month,patient_invoices.serial_no,patient.patient_opd_id,opdoctor.name as opd_doctor,franchise.name as franchise_name');
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
		$this->db->join('patient_payment', 'patient_payment.order_id=orders.id', 'LEFT');
		$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'LEFT');
		$this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
		$this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
		$this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id AND order_wallet.transaction = 1', 'LEFT');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
		$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
	    $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
	    $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
	    $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');
		//$this->db->where('order_product.status !=','returned');
        if(!empty($params['uhid'])){
			$this->db->where('orders.patient_uhid',$uhid);
		}
		// if( isset($params['allbranch']) ){
		// 	$this->db->where_in('orders.branch_id', $params['allbranch']);
		// }else
		if($branchId>0){
			$this->db->where('orders.branch_id', $branchId);
		}
		if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		if(!empty($params['patient_type'])){
		$this->db->where('patient.patient_panel',$params['patient_type']);
		}
		if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->group_by('order_product.id');
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
		// echo $this->db->last_query();
		// echo "<pre>";
		// print_r($result);
		// die;
		
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/* function get_retail_sales_report_export($params){
	    if($params){
		$branchId=$params['branch_id'];
		$uhid = $params['uhid'];
		$contact = $params['contact_no'];
		}
		$this->db->select('orders.id,DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name, orders.quantity, orders.order_price, orders.discount, orders.advance_amount,orders.recieved_amount,orders.due_amount,orders.payment_mode,orders.payment_method,orders.payment_date,orders.sell_type, orders.response_id, b.name as branch_name, b.branch_user, orders.order_type, orders.delivery_status, orders.remark, orders.delivery_status, orders.patient_type, pp.remark as payment_remark,orders.doctor_name,orders.patient_admit_type,orders.contact_no,r.uhid as p_uhid,orders.patient_type,doctor.name as curnt_doctor,order_wallet.id as wallet_invoice_id,order_wallet.outstandingAmount,orders.resale_id,orders.last_contact,patient_invoices.patient_id,patient_invoices.patient_type as patient_type_invoice,patient.patient_opd_id,opdoctor.name as opd_doctor,franchise.name as franchise_name,patient_discount.discount_remark as patient_discount_remark');
	    $this->db->join('branch as b', 'b.id=orders.branch_id', 'LEFT');
		$this->db->join('patient_payment as pp', 'pp.order_id = orders.id', 'LEFT');
		$this->db->join('registration as r', 'r.uhid = orders.patient_uhid', 'LEFT');
		$this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
		$this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id', 'LEFT');
		//$this->db->join('patient_wallet', 'patient_wallet.id = order_wallet.patient_wallet_id', 'LEFT');
		//$this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'LEFT');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
		$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
		//$this->db->join('patient_discount', 'patient_discount.patient_id = patient.id ', 'LEFT');
		$this->db->join('patient_discount', 'patient_discount.invoice_id = patient_invoices.id AND patient_discount.branch_id = patient_invoices.branch_id', 'LEFT');
	    $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
	    $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
	    $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');
		if(!empty($params['uhid'])){
		$this->db->where('orders.patient_uhid',$params['uhid']);
		}
		 if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		if(!empty($params['patient_type'])){
		$this->db->where('patient.patient_panel',$params['patient_type']);
		}
		 if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		if( isset($params['allbranch']) ){
			$this->db->where_in('orders.branch_id', $params['allbranch']);
		}elseif($branchId){
			$this->db->where('orders.branch_id', $branchId);
		}
		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
		customLogFile($this->db->last_query(), 'logs/zzzz-');
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	} */

	function get_retail_sales_report_export($params) {
	    $branchId = $params['branch_id'] ?? 0;
		
		$this->db->select([
			'orders.id',
			'DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date',
			'orders.patient_uhid',
			'orders.customer_name',
			'orders.quantity',
			'orders.order_price',
			'orders.discount',
			'orders.advance_amount',
			'orders.recieved_amount',
			'orders.due_amount',
			'orders.payment_mode',
			'orders.payment_method',
			'orders.payment_date',
			'orders.doctor_name',
			'orders.order_type',
			'orders.delivery_status',
			'orders.remark',
			'orders.sell_type',
			'orders.patient_admit_type',
			'orders.patient_type',
			// 'orders.response_id',
			'b.name as branch_name',
			'pp.remark as payment_remark',
			'doctor.name as curnt_doctor',
			'patient_invoices.patient_id',
			// 'orders.resale_id',
			// 'orders.last_contact',
			// 'orders.contact_no',
			// 'r.uhid as p_uhid',
			// 'order_wallet.id as wallet_invoice_id',
			// 'order_wallet.outstandingAmount',
			// 'patient_invoices.patient_type as patient_type_invoice',
			// 'patient.patient_opd_id',
			// 'opdoctor.name as opd_doctor',
			// 'franchise.name as franchise_name',
			// 'patient_discount.discount_remark as patient_discount_remark'
		]);
	    $this->db->join('branch as b', 'b.id=orders.branch_id', 'LEFT');
		$this->db->join('patient_payment as pp', 'pp.order_id = orders.id', 'LEFT');
		// $this->db->join('registration as r', 'r.uhid = orders.patient_uhid', 'LEFT');
		$this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
		// $this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id', 'LEFT');
		//$this->db->join('patient_wallet', 'patient_wallet.id = order_wallet.patient_wallet_id', 'LEFT');
		//$this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'LEFT');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
		// $this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
		//$this->db->join('patient_discount', 'patient_discount.patient_id = patient.id ', 'LEFT');
		// $this->db->join('patient_discount', 'patient_discount.invoice_id = patient_invoices.id AND patient_discount.branch_id = patient_invoices.branch_id', 'LEFT');
	    // $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
	    // $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
	    // $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');

		if (!empty($params['patient_type'])) {
			$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');

			$this->db->where('patient.patient_panel', $params['patient_type']);
		}
		
		if (!empty($params['uhid'])) {
			$this->db->where('orders.patient_uhid',$params['uhid']);
		}
		if (!empty($params['contact_no'])) {
			$this->db->where('orders.contact_no',$params['contact_no']);
		}
		// if (!empty($params['patient_type'])) {
		// 	$this->db->where('patient.patient_panel',$params['patient_type']);
		// }
		if ($params['report_date'] == 'today') {
			$this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		} elseif($params['report_date'] == 'yesterday') {
			$this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		} else {
			$this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		if (isset($params['allbranch'])) {
			$this->db->where_in('orders.branch_id', $params['allbranch']);
		} elseif ($branchId) {
			$this->db->where('orders.branch_id', $branchId);
		}
		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
		//customLogFile($this->db->last_query());
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/* get refund order export */

	function get_refund_product_report_export($params){
	    if($params){
		  $branchId=$params['branch_id'];
		  $orderId=$params['order_id'];
		}
		$this->db->select('refund_product.orders_id,od.patient_uhid,op.customer_name,p.medicine_name,od.order_type,op.refund_price,op.remarks,b.branch_user as branchName,DATE_FORMAT(od.created_at,"%d-%m-%Y") as order_date,DATE_FORMAT(od.created_at,"%d-%m-%Y") as orders_date,DATE_FORMAT(od.created_at,"%d-%m-%Y") as op_date,users.name as namesh,b.branch_user,od.order_price,DATE_FORMAT(refund_product.created_at,"%d-%m-%Y") as od_date,od.quantity,op.qty,od.resale_id,od.last_contact, patient_wallet_invoices.transaction, p.prodcode as productCode, p.gst_rate' );
		$this->db->from('refund_product');
		$this->db->join('orders as od', 'od.id = refund_product.orders_id', 'LEFT');
		$this->db->join('patient_wallet_invoices', 'od.id = patient_wallet_invoices.order_id AND transaction = 1', 'LEFT');
		$this->db->join('refund_order as op', 'op.order_id = refund_product.orders_id', 'LEFT');
		$this->db->join('users', 'users.id = od.added_by', 'LEFT');
		//$this->db->join('order_product as p', 'p.order_id = od.id', 'LEFT');
		$this->db->join('order_product as p', 'p.product_id = refund_product.products_id AND p.order_id =od.id', 'LEFT');
		$this->db->join('branch as b', 'b.id = od.branch_id', 'LEFT');
		$this->db->group_by('refund_product.id');
		$this->db->order_by('refund_product.orders_id', 'desc');
		if(!empty($orderId)){
			$this->db->where('refund_product.orders_id', $orderId);
			//$this->db->where('refund_product.orders_id',$params['order_id']);
		}
		if(!empty($branchId)){
			$this->db->where('od.branch_id', $branchId);
		}
		if($params['report_date']=='today'){
			$this->db->where('refund_product.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('refund_product.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('refund_product.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('refund_product.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('refund_product.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('refund_product.created_at <=', $params['end_date']." 23:59:59");
		}
		$result = $this->db->get()->result_array();
		// echo $this->db->last_query();
		// die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}


	/* get refund order export */

	function get_refund_order_report_export($params){
	    if($params){
		$branchId=$params['branch_id'];
		$orderId=$params['order_id'];
		}
		 $this->db->select('refund_order.order_id,od.patient_uhid,refund_order.customer_name,od.order_type,refund_order.refund_price,refund_order.remarks,b.branch_user as branchName,DATE_FORMAT(od.created_at,"%d-%m-%Y") as order_date,DATE_FORMAT(od.created_at,"%d-%m-%Y") as orders_date,DATE_FORMAT(od.created_at,"%d-%m-%Y") as op_date,users.name as namesh,b.branch_user,od.order_price,DATE_FORMAT(refund_order.created_at,"%d-%m-%Y") as od_date,od.quantity,refund_order.qty, patient_wallet_invoices.transaction');
		$this->db->from('refund_order');
		$this->db->join('orders as od', 'od.id = refund_order.order_id', 'LEFT');
		$this->db->join('patient_wallet_invoices', 'od.id = patient_wallet_invoices.order_id AND transaction = 1', 'LEFT');
		$this->db->join('refund_product as op', 'op.orders_id = refund_order.order_id', 'LEFT');
		$this->db->join('users', 'users.id = od.added_by', 'LEFT');
		$this->db->join('order_product as p', 'p.order_id = od.id', 'LEFT');
		$this->db->join('branch as b', 'b.id = od.branch_id', 'LEFT');
		$this->db->group_by('refund_order.id');
		$this->db->order_by('refund_order.order_id', 'desc');
		if(!empty($orderId)){
			$this->db->where('refund_order.order_id', $orderId);
			$this->db->where('refund_order.order_id',$params['order_id']);
		}
		if(!empty($branchId)){
			$this->db->where('od.branch_id', $branchId);
		}
		if($params['report_date']=='today'){
			$this->db->where('refund_order.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('refund_order.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('refund_order.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('refund_order.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('refund_order.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('refund_order.created_at <=', $params['end_date']." 23:59:59");
		}
		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		// die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}


	/* get patient report export */

	function get_patient_patient_open_free_medicine_export($params){
	    if($params){
		$branchId=$params['branch_id'];
		$patient_id=$params['patient_id'];
		}
		$this->db->select('`patient_open_free_medicine`.`patient_type`,`patient_open_free_medicine`.`patient_id`, `registration`.`patient`, `registration`.`uhid`, `patient_open_free_medicine`.`medicine_id`,`patient_open_free_medicine`.`medicine_name`, `patient_open_free_medicine`.`remark`, `patient_open_free_medicine`.`status`,`patient_open_free_medicine`.`qty`,`patient_open_free_medicine`.`created_at` ' );
		$this->db->from('patient_open_free_medicine');
		$this->db->join('patient as od', 'od.id = patient_open_free_medicine.patient_id', 'LEFT');
		$this->db->join('appointment as op', 'op.id = patient_open_free_medicine.patient_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid = od.uhid', 'LEFT');
		$this->db->where('patient_open_free_medicine.status' , 'completed');
		$this->db->order_by('patient_open_free_medicine.id', 'desc');
		if(!empty($patient_id)){
			$this->db->where('patient_open_free_medicine.patient_id', $patient_id);
			 $this->db->where('patient_open_free_medicine.patient_id',$params['patient_id']);
		}
		elseif($params['report_date']=='today'){
			$this->db->where('`patient_open_free_medicine`.`created_at` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`patient_open_free_medicine`.`created_at` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`patient_open_free_medicine`.`created_at` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`patient_open_free_medicine`.`created_at` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`patient_open_free_medicine`.`created_at` >=', $params['start_date']." 00:00:00");
			$this->db->where('`patient_open_free_medicine`.`created_at` <=', $params['end_date']." 23:59:59");
		}
        if(!empty($branchId)){
			$this->db->where('registration.branch_id', $branchId);
		}
		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		// die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

// get Therapy  and consultant by invoice id report
	public function get_patient_therapy_report_export($params){
		if($params){
			$branchId = $params['branch_id'];
			$patient_id = $params['patient_id'];
		}
		$this->db->select('p.invoice_id as invoice,patient_invoices.uhid,p.prodcode,`patient_invoices`.`amount_with_tax` as final_amount,p.therapy_name as serviceName,p.doctor_remark,p.therapist_remark,p.therapy_date,p.therapy_price as price,r.patient as patientName,r.contact_number,r.address,r.tehsil,r.city,r.state,r.pin_code,r.area,b.name as clinicName,`p`.`patient_type`,p.therapy_id,count(p.therapy_id) as quantity,d.name as doctor_name,u.name as the_therapist_name');
		$this->db->from('patient_invoices');
		$this->db->join('patient_therapy as p','p.invoice_id = patient_invoices.id');
		$this->db->join('registration as r', 'r.uhid = patient_invoices.uhid', 'LEFT');
		$this->db->join('branch as b','b.id = patient_invoices.branch_id ');
		$this->db->join('doctor as d','d.id = p.doctor_id ');
		$this->db->join('users as u','u.id = p.therapist_id ');
		$this->db->where('p.status','completed');
		$this->db->where('p.therapy_type', 'paid');
		if(!empty($patient_id)){
			$this->db->where('patient_invoices.id', $patient_id);
		}
		if(!empty($branchId)){
			$this->db->where('patient_invoices.branch_id', $branchId);
		}
		elseif($params['report_date']=='today'){
			$this->db->where('`patient_invoices`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`patient_invoices`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`patient_invoices`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', $params['end_date']." 23:59:59");
		}
		$this->db->group_by('patient_invoices.id');
		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $result;
	}




// get packge report by invoice id

	public function get_invoice_therapy_report_export($params){
		if($params){
			$branchId = $params['branch_id'];
			$patient_id = $params['patient_id'];
		}
		$this->db->select('patient_invoices.id as invoice,patient_invoices.uhid as uhid,`patient_invoices`.`amount_with_tax` as final_amount,patient_invoices`.`patient_name` as patientName,`patient_invoices`.`patient_address` as address,r.contact_number,r.tehsil,r.city,r.state,r.pin_code,r.area,pd.discount_fixed as discount,pc.package_name as serviceName, pc.total_days as quantity,pc.package_price as price,b.name as clinicName,d.name as doctor_name,patient_invoices`.`patient_type,`patient_invoices`.`payment_type`');
		$this->db->from('patient_invoices');
		$this->db->join('patient_discount as pd', 'pd.invoice_id = patient_invoices.id','LEFT');
		$this->db->join('patient_package as pc', 'pc.invoice_id = patient_invoices.id','LEFT');
		$this->db->join('patient', 'patient.patient_id = patient_invoices.patient_id', 'LEFT');
		$this->db->join('registration as r', 'r.uhid = patient_invoices.uhid', 'LEFT');
		$this->db->join('branch as b','b.id = patient_invoices.branch_id ');
		$this->db->join('doctor as d','d.id = pc.doctor_id ');
		//$this->db->where('pd.status','approved');
		if(!empty($patient_id)){
			$this->db->where('patient_invoices.id',$params['patient_id']);
		}elseif($params['report_date']=='today'){
			$this->db->where('`patient_invoices`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`patient_invoices`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`patient_invoices`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', $params['end_date']." 23:59:59");
		}
		if(!empty($branchId)){
			$this->db->where('patient_invoices.branch_id', $branchId);
		}
		$data = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}


	// Get consultation details
	public function get_invoice_consultation_report_export($params){
		if($params){
			$branchId = $params['branch_id'];
			$patient_id = $params['patient_id'];
		}
		$this->db->select('patient_invoices.id as invoice,patient_invoices.uhid as uhid,`patient_invoices`.`amount_with_tax` as final_amount,patient_invoices`.`patient_name` as patientName,`patient_invoices`.`patient_address` as address,r.contact_number,r.tehsil,r.city,r.state,r.pin_code,r.area, b.name as clinicName,d.name as doctor_name,patient_invoices`.`patient_type');
		$this->db->from('patient_invoices');
		//$this->db->join('appointment as a', '`a`.`uhid` = patient_invoices.uhid', 'LEFT');
		$this->db->join('registration as r', 'r.uhid = patient_invoices.uhid', 'LEFT');
		$this->db->join('branch as b','b.id = patient_invoices.branch_id ');
		$this->db->join('doctor as d','d.id = r.doctor_id ');

		$this->db->where('patient_invoices.payment_type','consultation');
		if(!empty($patient_id)){
			$this->db->where('patient_invoices.id',$params['patient_id']);
		}elseif($params['report_date']=='today'){
			$this->db->where('`patient_invoices`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`patient_invoices`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`patient_invoices`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`patient_invoices`.`created` <=', $params['end_date']." 23:59:59");
		}
		if(!empty($branchId)){
			$this->db->where('patient_invoices.branch_id', $branchId);
		}
		$data = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}



	// Get consultation details
	public function get_patient_wise_sale_summary_report($params){
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['patient_id'];
		}
		//$this->db->select('patient_invoices.*, r.patient,r.benificiary_id');

		$this->db->from('registration as r');
		$this->db->join('patient_payment as payment', 'payment.uhid = r.uhid');
		if(!empty($uhid)){
			$this->db->where('r.uhid',$params['patient_id']);
		}elseif($params['report_date']=='today'){
			$this->db->where('`r`.`created_at` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`r`.`created_at` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`r`.`created_at` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`r`.`created_at` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`r`.`created_at` >=', $params['start_date']." 00:00:00");
			$this->db->where('`r`.`created_at` <=', $params['end_date']." 23:59:59");
		}


		if(!empty($branchId)){
			$this->db->where('r.branch_id', $branchId);
		}
		$data = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}

	//invoice wise report
	public function get_invoice_wise_report($params){
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
			$patient_type = $params['patient_type'];
			$payment_type = $params['payment_type'];
		}
		$this->db->select('pn.created,pn.id as invoice,pn.patient_name,pn.branch_id,pn.patient_id,pn.amount_with_tax,pn.payment_type as pn_invoice_type,pn.order_id as pn_order_id,r.patient_type,r.scheme_type,branch.name as branch_name,doctor.name as doctor_name,pn.company_initials as js,pn.month as mnth,pn.year as yr,pn.serial_no as serialNo,pn.uhid,pn.payment_type');
		$this->db->from('patient_invoices as pn');
		$this->db->join('registration as r','r.uhid=pn.uhid','LEFT');
		$this->db->join('branch','branch.id=pn.branch_id','LEFT');
		$this->db->join('doctor ','doctor.id = r.doctor_id','LEFT');
		if( isset($params['allbranch']) ){
			$this->db->where_in('pn.branch_id', $params['allbranch']);
		}elseif($branchId){
			$this->db->where('pn.branch_id', $branchId);
		}
		if($patient_type){
			$this->db->where('r.patient_type',$patient_type);
		}
		if(!empty($params['uhid'])){
			$this->db->where('pn.uhid',$params['uhid']);
			}
		if(!empty($params['contact_no'])){
		  $this->db->where('r.contact_no',$params['contact_no']);
		}
		if($params['report_date']=='today'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`pn`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`pn`.`created` <=', $params['end_date']." 23:59:59");
		}

		if($params['payment_type'] == 'service'){
			$this->db->where('pn.payment_type','service');
		}elseif($params['payment_type'] == 'product'){
			$this->db->where('pn.payment_type','product');
		}elseif($params['payment_type'] == 'consultation'){
			$this->db->where('pn.payment_type','consultation');
		}
		$this->db->where('pn.status','active');
		$data = $this->db->get()->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}


//patient wise sale report
public function get_patient_wise_sale_report($params){
	if (!empty($params)) {
    $branchId = $params['branch_id'] ?? 0;
    $uhid = $params['uhid'] ?? '';
    $patient_type = $params['patient_type'] ?? '';
	}
	$this->db->select("
		p.uhid,
		p.patient_name,
		branch.name AS branch_name,
		reg.patient_type,
		SUM(o.recieved_amount) AS awt_total,
		DATE_FORMAT(p.created, '%M %Y') AS month_wise,
		reg.scheme_type,
		reg.contact_number,
		doc.name AS doc_name
	"); // SUM(p.amount_with_tax) AS awt_total,
	$this->db->from('patient_invoices AS p');
	$this->db->join('orders AS o', 'o.id = p.order_id', 'LEFT');
	$this->db->join('registration AS reg', 'reg.uhid = p.uhid', 'LEFT');
	$this->db->join('branch', 'branch.id = p.branch_id', 'LEFT');
	$this->db->join('doctor AS doc', 'doc.id = reg.doctor_id', 'LEFT');

	if (isset($params['allbranch'])) {
		$this->db->where_in('p.branch_id', $params['allbranch']);
	} elseif ($branchId > 0 && $branchId != 785) {
		$this->db->where('p.branch_id', $branchId);
	}

	if (!empty($patient_type)) {
		$this->db->where('reg.patient_type', $patient_type);
	}

	if (!empty($uhid)) {
		$this->db->where('p.uhid', $uhid);
	} else {
		$this->db->where('p.created >=', $params['start_date'] . ' 00:00:00');
		$this->db->where('p.created <=', $params['end_date'] . ' 23:59:59');
	}

	$this->db->where('p.status', 'active');
	$this->db->group_by('p.uhid');
	$this->db->group_by("DATE_FORMAT(p.created, '%Y-%m')");
	$this->db->order_by('p.created', 'ASC');
	$data = $this->db->get()->result_array();
	//echo $this->db->last_query(); die;
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
		exit;
	}
	return $data;
}


	public function patient_register($params){
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_number'];
			$patient_type = $params['patient_type'];
		}

		$this->db->select('count(pn.uhid) as count_no_of_therapy,pn.uhid as invoice_uhid,branch.name as branch_name,pn.id,pn.patient_name,SUM(pn.amount_with_tax) as total_payment,r.parent_name,r.city,r.benificiary_id,pn.created as start_date,pt_dis.created_at as end_date,r.patient_sub_type as type_of_patient,r.patient_type as panel,r.scheme_type as mode_of_payment,pt_dis.patient_id as discharge_patient_id,pn.patient_id as invoice_patient_id,pt_lama.patient_id as lama_patient_id,r.contact_number,doctor.name as doctor_name,pn.payment_type,pt_dis.discharge_date as pat_dis_date,pn.patient_id');
		$this->db->from('patient_invoices as pn');
		$this->db->join('registration as r','r.uhid=pn.uhid','LEFT');
		$this->db->join('branch','branch.id=pn.branch_id','LEFT');
		$this->db->join('patient_discharge as pt_dis','pt_dis.patient_id = pn.patient_id','LEFT');
		$this->db->join('patient_lama as pt_lama','pt_lama.patient_id = pn.patient_id','LEFT');
		$this->db->join('doctor ','doctor.id = r.doctor_id','LEFT');
		if( isset($params['allbranch']) ){
			$this->db->where_in('pn.branch_id', $params['allbranch']);
		}elseif($branchId>0){
			$this->db->where('pn.branch_id', $branchId);
		}
		if(!empty($params['uhid'])){
			$this->db->where('pn.uhid',$uhid);
		}
		 if(!empty($params['patient_type'])){
			$this->db->where('r.patient_type',$patient_type);
		}
		 if(!empty($params['contact_number'])){
			$this->db->where('r.contact_number',$contact);
		}
		 if($params['report_date']=='today'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d')." 23:59:59");
		}else if($params['report_date']=='yesterday'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`pn`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`pn`.`created` <=', $params['end_date']." 23:59:59");
		}
		if($params['payment_type'] == 'service'){
			$this->db->where('pn.payment_type','service');
		}elseif($params['payment_type'] == 'product'){
			$this->db->where('pn.payment_type','product');
		}elseif($params['payment_type'] == 'consultation'){
			$this->db->where('pn.payment_type','consultation');
		}
		if($params['discharge_status'] == 'discharge'){
			$this->db->where('pt_dis.patient_id !=', null);
		}elseif($params['discharge_status'] == 'continue'){
			$this->db->where('pt_dis.patient_id =', null);
     	 }
		$this->db->where('pn.status','active');
		$this->db->group_by("invoice_uhid");
		$data = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}

	public function patient_panel_register($params){
		if($params){
			$uhid = $params['uhid'];
		}
		$this->db->select('uhid,file_status,payment_status');
		$this->db->from('panel_patient_payment ');
		if(!empty($params['uhid'])){
			$this->db->where('uhid',$uhid);
		}
		$data = $this->db->get()->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}

	function get_manager_champ(){
		$loginId = $this->session->userdata('id');
		$this->db->from('field_users');
		$this->db->where('`manager_id`',$loginId);
		$data = $this->db->get()->result_array();
		// $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}

	function get_request_data($params){
		if($params){
			$added_by = $params['added_by'];
		}
		$loginId = $this->session->userdata('id');
		$this->db->select('user_leads.*,`field_users`.`name`,field_users.manager_id as field_manager_id,`branch`.`name` as clinicName,pi.amount_without_tax as total_price,pi.status,pi.created as start_date');
		$this->db->from('user_leads');
		$this->db->join('field_users','field_users.id = user_leads.added_by','LEFT');
		$this->db->join('branch','branch.id = user_leads.branch_id','LEFT');
		$this->db->join('patient_invoices as pi','pi.uhid = user_leads.uhid','LEFT');
		if($loginId){
			$this->db->where('user_leads.manager_id',$loginId);
		}
		if( $params['added_by']){
			$this->db->where('user_leads.added_by',$added_by);
			$this->db->where('user_leads.added_by',$params['added_by']);
		}
		if($params['report_date']=='today'){
			$this->db->where('`pi`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`pi`.`created` <=', date('Y-m-d')." 23:59:59");
		}else if($params['report_date']=='yesterday'){
			$this->db->where('`pi`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`pi`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`pi`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`pi`.`created` <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('pi.status','active');
		$this->db->where('user_leads.status','confirmed');
		$data = $this->db->get()->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;

	}

	function get_request_by_order_data($params){
		if($params){
			$added_by = $params['added_by'];
		}
		$loginId = $this->session->userdata('id');
		$this->db->select('user_leads.*,`field_users`.`name`,field_users.manager_id as field_manager_id,`branch`.`name` as clinicName,orders.order_price as total_price,orders.delivery_status,orders.created_at as start_date');
		$this->db->from('user_leads');
		$this->db->join('field_users','field_users.id = user_leads.added_by','LEFT');
		$this->db->join('branch','branch.id = user_leads.branch_id','LEFT');
		$this->db->join('orders','orders.contact_no = user_leads.contact_number','LEFT');
		if($loginId){
			$this->db->where('user_leads.manager_id',$loginId);
		}
		if( $params['added_by']){
			$this->db->where('user_leads.added_by',$added_by);
			$this->db->where('user_leads.added_by',$params['added_by']);
		}
		if($params['report_date']=='today'){
			$this->db->where('`orders`.`created_at` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`orders`.`created_at` <=', date('Y-m-d')." 23:59:59");
		}else if($params['report_date']=='yesterday'){
			$this->db->where('`orders`.`created_at` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`orders`.`created_at` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`orders`.`created_at` >=', $params['start_date']." 00:00:00");
			$this->db->where('`orders`.`created_at` <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('user_leads.uhid',null, false);
		$this->db->where('orders.delivery_status !=','cancelled');
		$this->db->where('user_leads.status','confirmed');
		$data = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;

	}

	function get_doctor_manager(){
		$loginId = $this->session->userdata('id');
		$this->db->from('doctor');
		if( !in_array(_allSession('id'), [1695, 509]) ){
			$this->db->where('manager_id', $loginId);
		}
		$data = $this->db->get()->result_array();
		// $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}


	function get_doctor_request_data($params){
		$loginId = $this->session->userdata('id');
		if($params){
			$added_by = $params['added_by'];
			$branch_id = $params['branch_id'];
		}
		//$branch_id = $this->session->userdata('login_branch');
		$loginId = $this->session->userdata('id');
		$userGroup=$this->session->userdata['group_id'];
		$this->db->select('user_leads.*,`doctor`.`name`,doctor.emp_id,doctor.phone as doctornumber,doctor.manager_id as field_manager_id,`branch`.`name` as clinicName, DATE_FORMAT(registration.created_at,"%Y-%m-%d") as registration_date,doctor.bank_name,doctor.account_number,doctor.ifsc_code,registration.contact_number as patient_contact_no,doctor_referral_amount_list.uhid as referral_uhid,doctor_referral_amount_list.patient_name as referral_patient_name,doctor_referral_amount_list.advance_amount,doctor_referral_amount_list.advance_amount_status,doctor_referral_amount_list.pending_amount,doctor_referral_amount_list.status as pending_amount_status,appointment.patient_id as appointment_patient_id,patient.patient_id as pt_patient_id,patient.type as pt_patient_type,confirm_branch.name as confirm_branch_name');
		$this->db->select('SUM(patient_payment.price) as total_amount,patient_payment.patient_type as payment_patient_type');
		$this->db->from('user_leads');
		$this->db->join('doctor','doctor.id = user_leads.added_by','LEFT');
		$this->db->join('registration','registration.uhid = user_leads.uhid','LEFT');
		$this->db->join('branch','`branch`.`id` = `user_leads`.`branch_id`','LEFT');
		$this->db->join('doctor_referral_amount_list','`doctor_referral_amount_list`.`uhid` = `registration`.`uhid`','LEFT');
        $this->db->join('patient_payment','patient_payment.uhid = user_leads.uhid','LEFT');
        $this->db->join('appointment','appointment.uhid = user_leads.uhid AND appointment.status = "active"','LEFT');
        $this->db->join('patient','patient.uhid = user_leads.uhid','LEFT');
        $this->db->join('branch as confirm_branch','confirm_branch.id = user_leads.confirm_branch_id','LEFT');
		$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
		if($branch_id){
			$this->db->where('branch.id',$branch_id);
		}

		if( $params['added_by']){
			//$this->db->where('user_leads.added_by',$added_by);
			$this->db->where('user_leads.added_by',$params['added_by']);
		}else if($params['report_date']=='today'){
			$this->db->where('`user_leads`.`created_at` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`user_leads`.`created_at` <=', date('Y-m-d')." 23:59:59");
		}else if($params['report_date']=='yesterday'){
			$this->db->where('`user_leads`.`created_at` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`user_leads`.`created_at` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`user_leads`.`created_at` >=', $params['start_date']." 00:00:00");
			$this->db->where('`user_leads`.`created_at` <=', $params['end_date']." 23:59:59");
		}
		if($userGroup == 3) {
				$this->db->where('user_leads.manager_id',$loginId);
		}

		$this->db->group_by('user_leads.id');
		$this->db->order_by("user_leads.created_at", "ASC");
		$data = $this->db->get()->result_array();
		 //echo $this->db->last_query();
		 //echo "<pre>";
		 //print_r($data);
		 //die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;

	}


	function get_doctor_confirmed_request_data($params){
		if($params){
			$added_by = $params['added_by'];
			$branch_id = $params['branch_id'];
		}
		//$branch_id = $this->session->userdata('login_branch');
		$loginId = $this->session->userdata('id');
		$userGroup=$this->session->userdata['group_id'];
		$this->db->select('user_leads.*,`doctor`.`name`,doctor.phone as doctornumber, doctor.emp_id, doctor.manager_id as field_manager_id,`branch`.`name` as clinicName, DATE_FORMAT(registration.created_at,"%Y-%m-%d") as registration_date,doctor.bank_name,doctor.account_number,doctor.ifsc_code,registration.contact_number as patient_contact_no,doctor_referral_amount_list.uhid as referral_uhid,doctor_referral_amount_list.patient_name as referral_patient_name,doctor_referral_amount_list.advance_amount,doctor_referral_amount_list.advance_amount_status,doctor_referral_amount_list.pending_amount,doctor_referral_amount_list.status as pending_amount_status,appointment.patient_id as appointment_patient_id,patient.patient_id as pt_patient_id,patient.type as pt_patient_type,confirm_branch.name as confirm_branch_name');
		$this->db->select('SUM(patient_payment.price) as total_amount,patient_payment.patient_type as payment_patient_type');
		$this->db->from('user_leads');
		$this->db->join('doctor','doctor.id = user_leads.added_by','LEFT');
		$this->db->join('registration','registration.uhid = user_leads.uhid','LEFT');
		$this->db->join('branch','`branch`.`id` = `registration`.`branch_id`','LEFT');
		$this->db->join('doctor_referral_amount_list','`doctor_referral_amount_list`.`uhid` = `registration`.`uhid`','LEFT');
        $this->db->join('patient_payment','patient_payment.uhid = user_leads.uhid','LEFT');
        $this->db->join('appointment','appointment.uhid = user_leads.uhid AND appointment.status = "active"','LEFT');
        $this->db->join('patient','patient.uhid = user_leads.uhid','LEFT');
        $this->db->join('branch as confirm_branch','confirm_branch.id = user_leads.confirm_branch_id','LEFT');
		$this->db->where('user_leads.added_by_doctor_or_champ','doctor');

		if($branch_id){
			$this->db->where('branch.id',$branch_id);
		}

		if( $params['added_by']){
			$this->db->where('user_leads.added_by',$added_by);
			$this->db->where('user_leads.added_by',$params['added_by']);
		}else if($params['report_date']=='today'){
			$this->db->where('`user_leads`.`created_at` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`user_leads`.`created_at` <=', date('Y-m-d')." 23:59:59");
		}else if($params['report_date']=='yesterday'){
			$this->db->where('`user_leads`.`created_at` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`user_leads`.`created_at` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`user_leads`.`created_at` >=', $params['start_date']." 00:00:00");
			$this->db->where('`user_leads`.`created_at` <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('user_leads.status','confirmed');
		$this->db->group_by('user_leads.uhid');
		$this->db->order_by("user_leads.created_at", "ASC");
		$data = $this->db->get()->result_array();
		 //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;

	}

	function branch_name_details($branch){
		$this->db->select('name');
		$this->db->where('branch.id',$branch);
		$data = $this->db->get('branch')->row_array();
		//echo $this->db->last_query();
		return $data;
	}

	function get_active_opd($uhid){
		$this->db->select('patient_id');
		$this->db->where('uhid',$uhid);
		$this->db->where('status','active');
		$this->db->order_by('id','DESC');
		$data = $this->db->get('appointment')->row_array();
		//echo $this->db->last_query();
		return $data;
	}

	function get_active_ipd($uhid){
		$this->db->select('type');
		$this->db->where('uhid',$uhid);
		$this->db->order_by('id','DESC');
		// $this->db->where('status','active');
		$data = $this->db->get('patient')->row_array();
		//echo $this->db->last_query();
		return $data;
	}
	function get_patient_payment_wise($uhid){
		$this->db->select('SUM(patient_payment.price) as total_amount,patient_payment.patient_type');
		$this->db->join('patient_discharge','patient_discharge.uhid = patient_payment.uhid','LEFT');
		$this->db->where('patient_payment.uhid',$uhid);
		$data = $this->db->get('patient_payment')->row_array();
		//echo $this->db->last_query();
		return $data;
	}


	function get_prices_by_uhid($uhid) {
    $this->db->select('SUM(CASE WHEN patient_invoices.payment_type = "service" THEN patient_invoices.amount_with_tax ELSE 0 END) as service_price,
                      SUM(CASE WHEN patient_invoices.payment_type = "product" THEN patient_invoices.amount_with_tax ELSE 0 END) as product_price,
                      SUM(CASE WHEN patient_invoices.payment_type = "consultation" THEN patient_invoices.amount_with_tax ELSE 0 END) as consultant_price,
                      branch.name as bname');
    $this->db->join('patient_discharge', 'patient_discharge.uhid = patient_invoices.uhid', 'LEFT');
    $this->db->join('branch', 'branch.id = patient_invoices.branch_id', 'LEFT');
    $this->db->where('patient_invoices.uhid', $uhid);
    $this->db->where('DATE_FORMAT(patient_invoices.created, "%Y-%m-%d") <=', 'DATE_FORMAT(patient_discharge.created_at, "%Y-%m-%d")');
    // $this->db->group_by('branch.name'); // Assuming each branch has separate pricing
		$this->db->order_by('patient_discharge.uhid','ASC');
    $data = $this->db->get('patient_invoices')->row_array();
    return $data;
	}


	function get_service_price_by_uhid($uhid){
		$this->db->select('SUM(patient_invoices.amount_with_tax) as pat_price, patient_invoices.payment_type,branch.name as bname');
		$this->db->join('patient_discharge','patient_discharge.uhid = patient_invoices.uhid','LEFT');
		$this->db->join('branch','branch.id = patient_invoices.branch_id','LEFT');
		$this->db->where('patient_invoices.uhid',$uhid);
		$this->db->where('DATE_FORMAT(`patient_invoices`.`created`,"%Y-%m-%d") <=', 'DATE_FORMAT(`patient_discharge`.`created_at`,"%Y-%m-%d")');
		$this->db->where('patient_invoices.payment_type','service');
		$this->db->order_by('patient_discharge.uhid','ASC');
		$data = $this->db->get('patient_invoices')->row_array();
		//echo $this->db->last_query();
		return $data;
	}

	function get_product_price_by_uhid($uhid){
		$this->db->select('SUM(patient_invoices.amount_with_tax) as pat_price, patient_invoices.payment_type,branch.name as bname');
		$this->db->join('patient_discharge','patient_discharge.uhid = patient_invoices.uhid','LEFT');
		$this->db->join('branch','branch.id = patient_invoices.branch_id','LEFT');
		$this->db->where('patient_invoices.uhid',$uhid);
		$this->db->where('DATE_FORMAT(`patient_invoices`.`created`,"%Y-%m-%d") <=', 'DATE_FORMAT(`patient_discharge`.`created_at`,"%Y-%m-%d")');
		$this->db->where('patient_invoices.payment_type','product');
		 $this->db->order_by('patient_discharge.uhid','ASC');
		$data = $this->db->get('patient_invoices')->row_array();
		//echo $this->db->last_query();
		return $data;
	}
	function get_consultant_price_by_uhid($uhid){
		$this->db->select('SUM(patient_invoices.amount_with_tax) as pat_price, patient_invoices.payment_type,branch.name as bname');
		$this->db->join('patient_discharge','patient_discharge.uhid = patient_invoices.uhid','LEFT');
		$this->db->join('branch','branch.id = patient_invoices.branch_id','LEFT');
		$this->db->where('patient_invoices.uhid',$uhid);
		$this->db->where('DATE_FORMAT(`patient_invoices`.`created`,"%Y-%m-%d") <=', 'DATE_FORMAT(`patient_discharge`.`created_at`,"%Y-%m-%d")');
		$this->db->where('patient_invoices.payment_type','consultation');
		 $this->db->order_by('patient_discharge.uhid','ASC');
		$data = $this->db->get('patient_invoices')->row_array();
		//echo $this->db->last_query();
		return $data;
	}

	function get_doctor_request_by_order_data($params){
		if($params){
			$added_by = $params['added_by'];
		}
		$loginId = $this->session->userdata('id');
		$userGroup=$this->session->userdata['group_id'];
		$this->db->select('user_leads.*,`doctor`.`name`,doctor.manager_id as field_manager_id,`branch`.`name` as clinicName,orders.order_price as total_price,orders.delivery_status,orders.created_at as start_date,registration.created_at as registration_date,patient_invoices.payment_type as pat_status,patient_invoices.amount_with_tax ');
		$this->db->from('user_leads');
		$this->db->join('doctor','doctor.id = user_leads.added_by','LEFT');
		$this->db->join('branch','branch.id = user_leads.branch_id','LEFT');
		$this->db->join('orders','orders.contact_no = user_leads.contact_number','LEFT');
		$this->db->join('registration','registration.uhid = user_leads.uhid','LEFT');
		$this->db->join('patient_invoices','patient_invoices.uhid = user_leads.uhid','LEFT');
		$this->db->where('user_leads.added_by_doctor_or_champ','doctor');

// 		if($loginId){
// 				$this->db->where('user_leads.manager_id',$loginId);
// 		}
		if($userGroup == 1) {
			$this->db->where('user_leads.manager_id !=',0);
			$this->db->where('user_leads.manager_id !=',null);
		} else if($loginId){
			$this->db->where('user_leads.manager_id',$loginId);
		}
		if( $params['added_by']){
				$this->db->where('user_leads.added_by',$added_by);
				$this->db->where('user_leads.added_by',$params['added_by']);
		}
		if($params['report_date']=='today'){
				$this->db->where('`orders`.`created_at` >=', date('Y-m-d')." 00:00:00");
				$this->db->where('`orders`.`created_at` <=', date('Y-m-d')." 23:59:59");
		}else if($params['report_date']=='yesterday'){
				$this->db->where('`orders`.`created_at` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
				$this->db->where('`orders`.`created_at` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
				$this->db->where('`orders`.`created_at` >=', $params['start_date']." 00:00:00");
				$this->db->where('`orders`.`created_at` <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('user_leads.uhid',null, false);
		$this->db->where('orders.delivery_status !=','cancelled');
		$this->db->where('user_leads.status','confirmed');
		$this->db->group_by('patient_invoices.uhid');
		$data = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
				echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
					exit;
		}
		return $data;

	}
	function get_cod_sales_order_report_export($params){
	    if($params){
		$branchId=$params['branch_id'];
		}
		$this->db->select('orders.id,orders.sf_order_id as salesforcesId, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name,orders.sell_type,orders.response_id,order_product.medicine_name,order_product.prodcode, order_product.hsn_code,order_product.quantity,orders.address,orders.state,orders.order_type,orders.district,orders.tehsil,orders.area,orders.pin_code, order_product.price, order_product.discount, order_product.final_price,branch.branch_user as branch_user, order_product.status, order_product.gst_rate,orders.payment_method,patient_payment.remark as payment_remark,orders.doctor_name,doctor.name as doctorName,orders.delivery_status');
        $this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
		$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'LEFT');
		$this->db->join('doctor', 'doctor.id = registration.doctor_id', 'LEFT');
		$this->db->join('patient_payment', 'patient_payment.order_id=orders.id', 'LEFT');
        if(!empty($params['uhid'])){
		$this->db->where('orders.patient_uhid',$params['uhid']);
		}
		if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		 if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		 if($branchId>0){
		 $this->db->where('orders.branch_id',$branchId);
		}
		$this->db->where('orders.order_type !=','retail');
		$this->db->where('orders.delivery_status !=', 'pending');
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			customLogFile($db_error['message']);
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

		//vopd report function
	function vopd_status_report($request, $limit = null, $start = null, $order = null, $dir = null, $search = null)
	{
		 // echo "<PRE>"; print_r($request);die;
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.doctor_id,pre_registration.parent_name,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.whatsapp_no,pre_registration.email_address,pre_registration.pin_code,pre_registration.address,pre_registration.area_id,pre_registration.area,pre_registration.tehsil,pre_registration.city,pre_registration.state,pre_registration.country,pre_registration.marital_status,pre_registration.height,pre_registration.weight,pre_registration.blood_group,pre_registration.allergies,pre_registration.surgeries,pre_registration.diet_type,pre_registration.addiction,pre_registration.patient_type,pre_registration.patient_sub_type,pre_registration.benificiary_id,pre_registration.remark,pre_registration.added_by,pre_registration.landmark,pre_registration.symptoms,pre_registration.problems,pre_registration.diagnosis,pre_registration.created_at, users.name as added_by_user ,video.patient_id,video.id as video_id , doctor.name as doctor_name, branch.name as branch_name, video_package.package_name,video_package.package_price,video_package.start_date, video_package.end_date, video_payment.status as payment_status, video_payment.created_at as payment_date,video_payment.Price,video.patient_report,  video_payment.transaction_id,video.diagnosis,video.date_app,video.time_slot,video.video_status,video.video_sub_status,video_payment.payment_url,video_payment.payment_method');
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
        $today         = $request['report_date'] ?? null;
        $report_status 	   = $request['report_status'] ?? null;
		if ($phone) {
			$this->db->like('pre_registration.contact_number', $phone, 'both');
		} else {
			if ($UserGroupID == 10) {
				$this->db->where('video.added_by', $loginUserID);
			}
		}

		if($today=='today'){
			 $this->db->where('pre_registration.created_at >=', date('Y-m-d')." 00:00:00");
			 $this->db->where('pre_registration.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($today=='yesterday'){
			 $this->db->where('pre_registration.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			 $this->db->where('pre_registration.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}

		if($report_status) {
			$this->db->where('video.video_status', $report_status);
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
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	public function getActivePatientsFromDate($params)
    {  $returnArray=array();
       $this->db->select('registration.created_at as reg_date,appointment.created_at as apn_date,appointment.uhid,registration.address,registration.patient,patient_services.service_name,patient_medicine.medicine_name,appointment.id as opdtype, doctor.name as doctor_name');
	   $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
       $this->db->join('registration','registration.uhid = appointment.uhid', 'LEFT');
       $this->db->join('patient_services','patient_services.uhid = appointment.uhid', 'LEFT');
       $this->db->join('patient_medicine','patient_medicine.patient_id = appointment.id', 'LEFT');
       //$this->db->where('appointment.status', 'active');
       if($params['branch_id']){
           $this->db->where('appointment.branch_id',$params['branch_id']);
       }
       if($params['report_date']=='today'){
    		 $this->db->where('appointment.created_at >=', date('Y-m-d')." 00:00:00");
    		 $this->db->where('appointment.created_at <=', date('Y-m-d')." 23:59:59");
       }elseif($params['report_date']=='yesterday'){
		     $this->db->where('appointment.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
    		 $this->db->where('appointment.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
	   }else{
    		 $this->db->where('appointment.created_at >=', $params['start_date']." 00:00:00");
    		 $this->db->where('appointment.created_at <=', $params['end_date']." 23:59:59");
	   }
	   $this->db->group_by('appointment.uhid');
	   $this->db->order_by('appointment.id','ASC');
	   $returnArray['opd_patients'] = $this->db->get('appointment')->result_array();


	   $this->db->select('registration.created_at as reg_date,patient.created_at as pat_date,patient.uhid,registration.address,registration.patient,patient_services.service_name,patient_medicine.medicine_name,patient.type, doctor.name as doctor_name');
	   $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
       $this->db->join('registration','registration.uhid = patient.uhid', 'LEFT');
       $this->db->join('patient_services','patient_services.uhid = patient.uhid', 'LEFT');
       $this->db->join('patient_medicine','patient_medicine.patient_id = patient.id', 'LEFT');
       //$this->db->where('patient.status','active');
       if($params['branch_id']){
           $this->db->where('patient.branch_id',$params['branch_id']);
       }
       if($params['report_date']=='today'){
    		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
    		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
       }elseif($params['report_date']=='yesterday'){
		     $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
    		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
	   }else{
    		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
    		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
	   }
	   $this->db->group_by('patient.uhid');
	   $this->db->order_by('patient.id','ASC');
       $returnArray['ipd_patients'] = $this->db->get('patient')->result_array();

       return $returnArray;
    }


		//patient wise product report
function get_patient_wise_product_report($params){
	$this->db->select("orders.id, orders.patient_uhid, orders.customer_name,orders.sell_type,branch.name as branch_name,patient_invoices.patient_id as opd_id,orders.response_id,order_product.medicine_name,order_product.quantity,order_product.price, order_product.discount, SUM(order_product.final_price) as awt_total, DATE_FORMAT(order_product.created_at,'%M %Y') as month_wise,branch.branch_user as branch_user, order_product.status, order_product.gst_rate,orders.doctor_name,doctor.name as doctorName,registration.patient_type");
	$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
	$this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
	$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'LEFT');
	$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
	$this->db->join('doctor', 'doctor.id = registration.doctor_id', 'LEFT');
	//$this->db->where('order_product.status !=','returned');
    if(!empty($params['uhid'])){
	$this->db->where('orders.patient_uhid',$params['uhid']);
	}
	 if($params['report_date']=='today'){
	 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
	 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
	}elseif($params['report_date']=='yesterday'){
	 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
	 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
	}else{
	 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
	 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
	}
	if( isset($params['allbranch']) ){
		$this->db->where_in('orders.branch_id', $params['allbranch']);
	}elseif($branchId>0){
		$this->db->where('orders.branch_id', $branchId);
	}
	$this->db->where('orders.sell_type','product');
	$this->db->group_start();
			$this->db->where('orders.delivery_status','delivered');
			$this->db->or_where('orders.delivery_status','pending');
			$this->db->or_where('orders.delivery_status','new');
			$this->db->group_end();
			$this->db->group_by("DATE_FORMAT(orders.created_at,'%M %Y'),orders.patient_uhid");
	$this->db->order_by('orders.id', 'desc');
		$result = $this->db->get('orders')->result_array();
		 // echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;

}

//patient wise service report
function get_patient_wise_service_report($params){
		if($params){
	$branchId=$params['branch_id'];
	}
	$this->db->select("orders.id, orders.patient_uhid, orders.customer_name,orders.sell_type,branch.name as branch_name,orders.response_id,patient_invoices.patient_id,order_product.medicine_name,order_product.quantity,order_product.price, order_product.discount, SUM(order_product.final_price) as awt_total, DATE_FORMAT(order_product.created_at,'%M %Y') as month_wise,branch.branch_user as branch_user, order_product.status, order_product.gst_rate,orders.doctor_name,doctor.name as doctorName,registration.patient_type");
			$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
			$this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
	$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'LEFT');
	$this->db->join('patient_invoices', 'patient_invoices.patient_id = orders.id', 'LEFT');
	$this->db->join('doctor', 'doctor.id = registration.doctor_id', 'LEFT');
	//$this->db->where('order_product.status !=','returned');

			if(!empty($params['uhid'])){
	$this->db->where('orders.patient_uhid',$params['uhid']);
	}
	 if($params['report_date']=='today'){
	 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
	 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
	}elseif($params['report_date']=='yesterday'){
	 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
	 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
	}else{
	 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
	 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
	}
	if( isset($params['allbranch']) ){
		$this->db->where_in('orders.branch_id', $params['allbranch']);
	}elseif($branchId>0){
		$this->db->where('orders.branch_id', $branchId);
	}
	$this->db->where('orders.sell_type','service');
	$this->db->group_start();
			$this->db->where('orders.delivery_status','delivered');
			$this->db->or_where('orders.delivery_status','pending');
			$this->db->or_where('orders.delivery_status','new');
			$this->db->group_end();
			$this->db->group_by("DATE_FORMAT(orders.created_at,'%M %Y'),orders.patient_uhid");
	$this->db->order_by('orders.id', 'desc');
		$result = $this->db->get('orders')->result_array();
		 // echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;

}

function get_all_patient_report($params){
	$branchId=$this->session->userdata('login_branch');
	if($branchId==0){
	$branchId=$params['branch_id'];
	}
	// $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id');
	 $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,room.room_type,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id,patient_room.status, patient.created_at as date_app,branch.name as branch_name');
	$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
	$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
	$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
	$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
	$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
	$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
	$this->db->join('patient_diet', 'patient_diet.patient_id=patient.id', 'LEFT');
	$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		//$this->db->where('patient.status','active');

		if($params['report_date']=='today'){
		  $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
	      $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		  $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		  $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		  $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		  $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}

	 if($branchId>0 && $this->session->userdata('id') != 395 ){
	 $this->db->where('patient.branch_id',$branchId);
	}
	$this->db->order_by('patient.id', 'desc');
	$this->db->group_by('patient.id');
	$result = $this->db->get('patient')->result_array();
	 //echo $this->db->last_query(); die;

	// $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,room.room_type,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id');
	// $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
	// $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
	// $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');

	// $this->db->where('patient.type','ipd');

	// $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient.type,patient.remark,patient_package.end_date,patient.pre_booking,patient.pre_booking_status,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id,patient_package.status as patient_package_status');
	// $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
	// $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
	// $this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
	// $this->db->join('patient_diet', 'patient_diet.patient_id=patient.id', 'LEFT');
	// $this->db->where('patient.status','active');
	// $this->db->group_start();
	// $this->db->where('patient.type','day_care');
	// $this->db->where('patient_package.status','active');
	// $this->db->group_end();
	// if($branchId>0 && $this->session->userdata('id') != 395){
	// 	$this->db->where('patient.branch_id',$branchId);
 	// }
 	// $this->db->order_by('patient.id', 'desc');
 	// $result2 = $this->db->get('patient')->result_array();

	 $this->db->select("registration.patient as patient_name,appointment.uhid,registration.age,registration.gender,registration.contact_number,appointment.diagnosis,doctor.name as doctor_name,appointment.date_app,appointment.created_at,appointment.remark,appointment.pre_booking,appointment.pre_booking_status, 'opd' as patientType, branch.name as branch_name");
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
			$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
	if($params['report_date']=='today'){
		$this->db->where('appointment.date_app', date('Y-m-d'));
	}elseif($params['report_date']=='yesterday'){
		$this->db->where('appointment.date_app', date('Y-m-d', strtotime("yesterday")));
	}else{
		$this->db->where('appointment.date_app >=', $params['start_date']);
		$this->db->where('appointment.date_app <=', $params['end_date']);
	}
	if($branchId>0 && $this->session->userdata('id') != 395){
		$this->db->where('appointment.branch_id',$branchId);
	}
	//$this->db->where('appointment.status','active');
	$this->db->order_by('appointment.id', 'desc');
	$this->db->group_by('appointment.id');
	$result2 = $this->db->get('appointment')->result_array();
	 // echo $this->db->last_query(); die;
	//  $db_error = $this->db->error();
	//  if (!empty($db_error['code'])){
	// 	 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	// 	 exit;
	//  }
	//  return $result;

	$mergeResult = array_merge($result, $result2);
	array_multisort($mergeResult,SORT_DESC,SORT_NUMERIC);
	 // echo $this->db->last_query(); die;
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $mergeResult;
}

function get_all_detail_patient_report($params){
	$branchId=$this->session->userdata('login_branch');
	if($branchId==0){
	$branchId=$params['branch_id'];
	}
	// $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id');
	 $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,
	 ,registration.pin_code as pincode,
		,registration.address as address,
		,registration.area as area,
		,registration.tehsil as tehsil,
		,registration.city as city,
		,registration.state as state,
		,registration.country as country,
		,registration.marital_status as marital_status,
		,registration.aadhar_card_no as aadhar_card_no,
		,registration.occupation as occupation,
		,registration.height as height,
		,registration.weight as weight,
		,registration.blood_group as blood_group,
		,registration.allergies as allergies,
		,registration.surgeries as surgeries,
		,registration.diet_type as diet_type,
		,registration.addiction as addiction,
		,registration.patient_type as patient_type,
		,registration.patient_sub_type as patient_sub_type,
		,registration.benificiary_id as benificiary_id,
		,registration.scheme_type as scheme_type,
		,registration.insurance_company as insurance_company,
		,registration.ayush_covered as ayush_covered,
		,registration.remark as remark,
		,registration.referral_clinic as referral_clinic,
		,registration.religion as religion,
		,registration.landmark as landmark,
		,registration.symptoms as symptoms,
		,registration.problems as problems,
		,registration.pulse as pulse,
		,registration.spo2 as spo2,
		,registration.created_at as registration_at,
	 doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,room.room_type,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id,patient_room.status, patient.created_at as date_app,branch.name as branch_name');
	$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
	$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
	$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
	$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
	$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
	$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
	$this->db->join('patient_diet', 'patient_diet.patient_id=patient.id', 'LEFT');
	$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		//$this->db->where('patient.status','active');

		if($params['report_date']=='today'){
		  $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
	      $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		  $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		  $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		  $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		  $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}

	 if($branchId>0 && $this->session->userdata('id') != 395 ){
	 $this->db->where('patient.branch_id',$branchId);
	}
	$this->db->order_by('patient.id', 'desc');
	$this->db->group_by('patient.id');
	$result = $this->db->get('patient')->result_array();
	 //echo $this->db->last_query(); die;

	// $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,room.room_type,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id');
	// $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
	// $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
	// $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');

	// $this->db->where('patient.type','ipd');

	// $this->db->select('registration.patient as patient_name,patient.id as patient_id,patient.uhid,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient.type,patient.remark,patient_package.end_date,patient.pre_booking,patient.pre_booking_status,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id,patient_package.status as patient_package_status');
	// $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
	// $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
	// $this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
	// $this->db->join('patient_diet', 'patient_diet.patient_id=patient.id', 'LEFT');
	// $this->db->where('patient.status','active');
	// $this->db->group_start();
	// $this->db->where('patient.type','day_care');
	// $this->db->where('patient_package.status','active');
	// $this->db->group_end();
	// if($branchId>0 && $this->session->userdata('id') != 395){
	// 	$this->db->where('patient.branch_id',$branchId);
 	// }
 	// $this->db->order_by('patient.id', 'desc');
 	// $result2 = $this->db->get('patient')->result_array();

	 $this->db->select("registration.patient as patient_name,appointment.uhid,registration.age,registration.gender,registration.contact_number,
	 ,registration.pin_code as pincode,
		,registration.address as address,
		,registration.area as area,
		,registration.tehsil as tehsil,
		,registration.city as city,
		,registration.state as state,
		,registration.country as country,
		,registration.marital_status as marital_status,
		,registration.aadhar_card_no as aadhar_card_no,
		,registration.occupation as occupation,
		,registration.height as height,
		,registration.weight as weight,
		,registration.blood_group as blood_group,
		,registration.allergies as allergies,
		,registration.surgeries as surgeries,
		,registration.diet_type as diet_type,
		,registration.addiction as addiction,
		,registration.patient_type as patient_type,
		,registration.patient_sub_type as patient_sub_type,
		,registration.benificiary_id as benificiary_id,
		,registration.scheme_type as scheme_type,
		,registration.insurance_company as insurance_company,
		,registration.ayush_covered as ayush_covered,
		,registration.remark as remark,
		,registration.referral_clinic as referral_clinic,
		,registration.religion as religion,
		,registration.landmark as landmark,
		,registration.symptoms as symptoms,
		,registration.problems as problems,
		,registration.pulse as pulse,
		,registration.spo2 as spo2,
		,registration.created_at as registration_at,
	 appointment.diagnosis,doctor.name as doctor_name,appointment.date_app,appointment.created_at,appointment.remark,appointment.pre_booking,appointment.pre_booking_status, 'opd' as patientType, branch.name as branch_name");
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
	if($params['report_date']=='today'){
		$this->db->where('appointment.date_app', date('Y-m-d'));
	}elseif($params['report_date']=='yesterday'){
		$this->db->where('appointment.date_app', date('Y-m-d', strtotime("yesterday")));
	}else{
		$this->db->where('appointment.date_app >=', $params['start_date']);
		$this->db->where('appointment.date_app <=', $params['end_date']);
	}
	if($branchId>0 && $this->session->userdata('id') != 395){
		$this->db->where('appointment.branch_id',$branchId);
	}
	//$this->db->where('appointment.status','active');
	$this->db->order_by('appointment.id', 'desc');
	$this->db->group_by('appointment.id');
	$result2 = $this->db->get('appointment')->result_array();
	 // echo $this->db->last_query(); die;
	//  $db_error = $this->db->error();
	//  if (!empty($db_error['code'])){
	// 	 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	// 	 exit;
	//  }
	//  return $result;

	$mergeResult = array_merge($result, $result2);
	array_multisort($mergeResult,SORT_DESC,SORT_NUMERIC);
	 // echo $this->db->last_query(); die;
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $mergeResult;
}
/** Count patient rows
 *
	 */
function count_total_patient($params){
	$branchId=$this->session->userdata('login_branch');
	if($branchId==0){
	$branchId=$params['branch_id'];
	}
	 $this->db->select('registration.patient as patient_name,patient.uhid,beds.bed_number,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_name,patient.created_at,patient_package.end_date,patient.type,patient.remark,patient.pre_booking,patient.pre_booking_status,room.room_type,patient.diagnosis as diagnosis_diet, patient_diet.diagnosis_id');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
		$this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'LEFT');
		$this->db->join('patient_diet', 'patient_diet.patient_id=patient.id', 'LEFT');
		$this->db->where('patient.status','active');
			$this->db->group_start();
			 $this->db->where('patient.type','ipd');
				$this->db->or_where('patient.type','day_care');
			$this->db->group_end();
	 if($branchId>0){
	 $this->db->where('patient.branch_id',$branchId);
	}
	$this->db->order_by('patient.id', 'desc');
		 $result = $this->db->from("patient")->count_all_results();
	 //echo $this->db->last_query();
	 $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
	}

	//patient gate entry repot
function get_patient_entry_report($params){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('patient_entry.*');
		$this->db->where('patient_entry.status', 'active');
		if($params['report_date']=='today'){
		  $this->db->where('patient_entry.created_at >=', date('Y-m-d')." 00:00:00");
	      $this->db->where('patient_entry.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		  $this->db->where('patient_entry.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		  $this->db->where('patient_entry.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		  $this->db->where('patient_entry.created_at >=', $params['start_date']." 00:00:00");
		  $this->db->where('patient_entry.created_at <=', $params['end_date']." 23:59:59");
		}
		if($branchId){
		 $this->db->where('patient_entry.branch_id',$branchId);
		}
		$this->db->order_by('patient_entry.id', 'desc');
	    $result = $this->db->get('patient_entry')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    //patient wise service report
function get_service_report($params){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('patient_therapy.*');
		$this->db->select('patient_therapy.*,registration.uhid,registration.patient as patient_name,branch.name as branch_name,appointment.id as opd_id,registration.patient_type,registration.benificiary_id');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'left');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'left');
		$this->db->join('appointment', 'appointment.uhid=patient_therapy.uhid', 'left');
        $this->db->where('patient_therapy.status','completed');
        if($params['therapy_id']){
		 $this->db->where('patient_therapy.therapy_id', $params['therapy_id']);
		}
		if($params['report_date']=='today'){
		 $this->db->where('patient_therapy.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_therapy.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient_therapy.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient_therapy.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient_therapy.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_therapy.created_at <=', $params['end_date']." 23:59:59");
		}
		if( isset($params['allbranch']) ){
			$this->db->where_in('patient_therapy.branch_id', $params['allbranch']);
		}elseif($branchId>0){
			$this->db->where('patient_therapy.branch_id', $branchId);
		}
		$this->db->order_by('patient_therapy.id', 'desc');
        $result = $this->db->get('patient_therapy')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

		}


		//patient Diet report


		public function get_patient_diet_report($params){
			if($params){
				$branchId = $params['branch_id'];
			}
			$this->db->select('patient_diet.id,patient_diet.uhid,r.patient,patient_diet.instruction,patient.room_service,patient_room.floor_id,patient_room.room_id,patient_room.bed_number,patient.diagnosis,room.room_type,patient_diet.instruction,patient_diet.diagnosis_id,patient_diet.diet_schedule,patient_diet.diet_date,patient_diet.diet_detail');
			// $this->db->from('patient_diet');
			// $this->db->select('patient_diet.*');
			$this->db->join('registration as r','r.uhid=patient_diet.uhid','LEFT');
			$this->db->join('patient','patient.uhid=patient_diet.uhid','LEFT');
			$this->db->join('patient_room','patient_room.patient_id=patient_diet.patient_id','LEFT');
			$this->db->join('room','room.id=patient_room.room_id','LEFT');
			$this->db->join('beds','beds.id=patient_room.bed_number','LEFT');

			if($params['report_date']=='today'){
			 $this->db->where('patient_diet.diet_date >=', date('Y-m-d'));
			 $this->db->where('patient_diet.diet_date <=', date('Y-m-d'));
			}elseif($params['report_date']=='yesterday'){
			 $this->db->where('patient_diet.diet_date >=', date('Y-m-d', strtotime("yesterday")));
			 $this->db->where('patient_diet.diet_date <=', date('Y-m-d', strtotime("yesterday")));
			}else{
			 $this->db->where('patient_diet.diet_date >=', $params['start_date']);
			 $this->db->where('patient_diet.diet_date <=', $params['end_date']);
			}
			if($branchId>0){
			  $this->db->where('r.branch_id',$params['branch_id']);
			}
			if(!empty($params['uhid'])){
				$this->db->where('patient_diet.uhid',$params['uhid']);
				}
			$data = $this->db->get('patient_diet')->result_array();
			  // echo $this->db->last_query($data);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
				exit;
			}
			return $data;
		}


		function get_patient_opd_sla_report($params){
			$branchId=$this->session->userdata('login_branch');
			if($branchId==0){
			$branchId=$params['branch_id'];
			}
			$this->db->select('registration.*,appointment.doctor_checked,appointment.date_app,appointment.doctor_id as apn_id,patient_entry.created_at as gate_entery_time,appointment.doctor_confirm_time,appointment.patient_ipd_id,patient.type,appointment.opd_room,`patient`.`doctor_id` as pat_id');
			$this->db->join('appointment', 'appointment.uhid=registration.uhid', 'LEFT');
			$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'LEFT');
			$this->db->join('patient', 'patient.uhid=registration.uhid', 'LEFT');
			$this->db->join('patient_entry', 'patient_entry.contact_no=registration.contact_number', 'LEFT');
			if($params['doctor']){
			   $this->db->where('patient.doctor_id',$params['doctor']);
			}

			if($params['report_date']=='today'){
			 $this->db->where('registration.created_at >=', date('Y-m-d')." 00:00:00");
			 $this->db->where('registration.created_at <=', date('Y-m-d')." 23:59:59");
			}elseif($params['report_date']=='yesterday'){
			 $this->db->where('registration.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			 $this->db->where('registration.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
			}else{
			 $this->db->where('registration.created_at >=', $params['start_date']." 00:00:00");
			 $this->db->where('registration.created_at <=', $params['end_date']." 23:59:59");
			}
			 if($branchId>0){
			 $this->db->where('registration.branch_id',$branchId);
			}
			$this->db->order_by('registration.id', 'desc');
			$result = $this->db->get('registration')->result_array();
			//echo $this->db->last_query(); die;
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


		function getAdvanceAmount($uhid) {
			// $query = "SELECT * FROM `patient_payment` WHERE `uhid`='JSDB44782023' AND (`title`='Pre Booking Amount' OR `title`='Admission Amount')";
			$this->db->select('patient_payment.id, SUM(patient_payment.Price) as total_price, COUNT(*) totalCount, patient_payment.title, patient_payment.patient_id, patient_payment.status, patient_payment.remark, patient_payment.patient_type, patient_payment.added_by, patient_payment.invoice_id, patient_payment.order_id, patient_payment.discharge');
			$this->db->where('uhid', $uhid);
			$this->db->group_start();
			$this->db->where('title', 'Pre Booking Amount');
			$this->db->or_where('title', 'Admission Amount');
			$this->db->group_end();
			$result = $this->db->get('patient_payment')->row_array();
			// echo $this->db->last_query(); die;
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}

		function get_patient_order_sale_report($params){
			  if($params){
			    $branchId=$params['branch_id'];
			    $ignorePrice = array(300, 500);
			    $this->db->select('orders.patient_admit_type as patient_type,registration.patient as patient_name,registration.uhid,registration.age,registration.gender,registration.contact_number,branch.name as branch_name,doctor.name as doctor_name,orders.created_at,appointment.created_at as app_doa,patient.type as pt_type,patient.created_at as pt_doa,patient_discharge.created_at as end_date');
				$this->db->select('SUM(CASE WHEN orders.sell_type = "service" THEN orders.order_price ELSE 0 END) AS TotalServiceOrder');
				$this->db->select('SUM(CASE WHEN orders.sell_type = "product" THEN orders.order_price ELSE 0 END) AS TotalProductOrder');
				$this->db->join('registration', 'registration.uhid=orders.patient_uhid', 'LEFT');
				$this->db->join('doctor', 'doctor.id=orders.doctor_id', 'LEFT');
				$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
				$this->db->join('patient', 'patient.id = patient_invoices.patient_id AND patient_invoices.patient_type = "non_opd"', 'LEFT');
				$this->db->join('appointment', 'appointment.id=patient_invoices.patient_id AND patient_invoices.patient_type="opd"', 'LEFT');
				$this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id', 'LEFT');
				$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
				$this->db->where_not_in('orders.order_price', $ignorePrice);
				if($branchId>0){
				  $this->db->where('orders.branch_id',$branchId);
				}
				if($params['report_date']=='today'){
					$this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
					$this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
				}elseif($params['report_date']=='yesterday'){
					$this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
					$this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
				}else{
					$this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
					$this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
				}
				$this->db->group_start();
				 $this->db->where('orders.delivery_status','delivered');
				 $this->db->or_where('orders.delivery_status','pending');
				 $this->db->or_where('orders.delivery_status','new');
				 $this->db->group_end();

				$this->db->group_by('orders.patient_uhid');
				$this->db->order_by('orders.id', 'desc');
				$result = $this->db->get('orders')->result_array();
                //echo $this->db->last_query();
               //echo "<pre>";
               //print_r($result);
               //die;

			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		  }else{
		      return false;
		  }
		}



 function get_patient_total_order_price($uhid,$patientType){
	if($patientType=='all'){
      $query = $this->db->query("SELECT Sum(Case When sell_type = 'service' Then order_price Else 0 End) TotalServiceOrder, Sum(Case When sell_type = 'product' Then order_price Else 0 End) TotalProductOrder FROM orders Where patient_uhid='".$uhid."'");
	}else{
	  $query = $this->db->query("SELECT Sum(Case When sell_type = 'service' Then order_price Else 0 End) TotalServiceOrder, Sum(Case When sell_type = 'product' Then order_price Else 0 End) TotalProductOrder FROM orders Where patient_admit_type='".$patientType."' AND patient_uhid='".$uhid."'");
	}
    $result=$query->row_array();
    return $result;
  }

  	function get_consultancy_order_report_export($params){
		  $this->db->select('orders.id, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.branch_id, orders.patient_uhid, orders.customer_name,orders.response_id,order_product.prodcode, orders.payment_method, order_product.hsn_code, order_product.price, branch.branch_user as branch_user, order_product.product_id, services.sub_category, count(app.id) as app_total');
          $this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
          $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
		  $this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
          $this->db->join('appointment app', 'app.uhid = orders.patient_uhid','left');
		 if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}

		if($params['branch_id']>0){
		 $this->db->where('orders.branch_id',$params['branch_id']);
		 }

		$this->db->where('orders.sell_type','service');
		$this->db->where('orders.patient_admit_type','opd');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
        $this->db->group_start();
        $this->db->where('services.sub_category','Consultancy');
        $this->db->or_where('services.sub_category','CONSULTANCY-1');
        $this->db->group_end();

      	$this->db->group_by('orders.id');
      	$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();


	  	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}


	function get_order_summary_export($params){
		 $branchId=$this->session->userdata('login_branch');
		 if($branchId==0){
		 $branchId=$params['branch_id'];
		 }
	 $this->db->select('orders.*,registration.patient as patient_name,patient.uhid,registration.age,registration.gender,registration.contact_number,doctor.name as doctor_doctor_name,patient.created_at,branch.name as branch_name,patient.type as get_patient_type,patient_medicine.days,patient_medicine.created_at as patient_medicine_created_at');
			 $this->db->join('registration', 'registration.uhid=patient.uhid', 'LEFT');
			$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
			$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
			$this->db->join('orders', 'orders.patient_uhid=patient.uhid', 'LEFT');
			$this->db->join('patient_medicine', 'patient_medicine.patient_id=patient.id', 'LEFT');
		if($params['report_date']=='today'){
			$this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		 }elseif($params['report_date']=='yesterday'){
			$this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		 }else{
			$this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		 }
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		 }
		 $this->db->where('patient.type','ipd');
		 $this->db->group_start();
			 $this->db->where('patient_medicine.patient_type','ipd');
			 $this->db->where('patient_medicine.status','completed');
		 $this->db->group_end();
		 $this->db->order_by('orders.id','DESC');
		 $this->db->group_by('orders.patient_uhid');

		 $result = $this->db->get('patient')->result_array();
		 //echo $this->db->last_query(); die;
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
		 return $result;
	 }


	 public function countPatientBYUHID($uhid) {
		 $result = $this->db->where(['uhid'=>$uhid])->from("patient")->count_all_results();
		 return $result;
	 }


	 function get_advance_amount_report($params){
		$paramsExist = !empty($params);
		if ($paramsExist) {
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
		}

		$reportDate = $params['report_date'];
		$dateRange = [
			'start' => date('Y-m-d') . " 00:00:00",
			'end' => date('Y-m-d') . " 23:59:59"
		];
		if ($reportDate === 'yesterday') {
			$dateRange['start'] = date('Y-m-d', strtotime('yesterday')) . " 00:00:00";
			$dateRange['end'] = date('Y-m-d', strtotime('yesterday')) . " 23:59:59";
		} elseif ($reportDate !== 'today') {
			$dateRange['start'] = $params['start_date'] . " 00:00:00";
			$dateRange['end'] = $params['end_date'] . " 23:59:59";
		}
		
		$this->db->select('
			patient_payment.patient_id,
			patient_payment.uhid, 
			sum(patient_payment.Price) AS patient_advance_amount, 
			patient_payment.patient_type, 
			patient.doctor_id,
			patient.branch_id,
			b.name AS branch_name,
			r.patient AS patient_name,
			patient_invoices.totalPrice,
			patient_payment.created_at AS patient_payment_created_at,
			
		')
		->select('patient_package.patientpackage,
		patient_package.start_date,
		patient_package.end_date')
		;
		$this->db->from('patient_payment')
				 ->join('patient', 'patient.id = patient_payment.patient_id', 'LEFT')
				 ->join('branch AS b', 'b.id = patient.branch_id', 'LEFT')
				 ->join('registration AS r', 'r.uhid = patient.uhid', 'LEFT')
				//  ->join("(SELECT *, sum(order_price) as orderPrice from orders where (created_at >= '{$dateRange['start']}' AND created_at <= '{$dateRange['end']}') AND delivery_status != 'cancelled' AND sell_type = 'service' AND patient_admit_type = 'ipd'  GROUP BY patient_uhid) as orders", 'orders.patient_uhid = patient_payment.uhid', 'LEFT');
				//
				->join('(SELECT *, package_price as patientpackage FROM patient_package GROUP BY patient_package.patient_id) as patient_package', 'patient_package.patient_id = patient_payment.patient_id','LEFT')  
				->join("(SELECT order_id, created_at, patient_invoices.payment_type, patient_invoices.patient_type, patient_invoices.patient_id, sum(amount_with_tax) as totalPrice from patient_invoices INNER JOIN orders ON orders.id = patient_invoices.order_id AND delivery_status != 'cancelled'  where (created_at >= '{$dateRange['start']}' AND created_at <= '{$dateRange['end']}') AND patient_invoices.payment_type = 'service' AND patient_invoices.patient_type = 'non_opd' GROUP BY patient_id) as patient_invoices", 'patient_invoices.patient_id = patient_payment.patient_id', 'LEFT');
	
		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}
		if (!empty($uhid)) {
			$this->db->where('patient_payment.uhid', $uhid);
		}
		if (!empty($contact)) {
			$this->db->where('orders.contact_no', $contact);
		}
		
		
		$this->db->where('patient_payment.created_at >=', $dateRange['start'])
				 ->where('patient_payment.created_at <=', $dateRange['end']);
		
		$this->db->where('patient_payment.patient_type !=', 'opd')
		         ->where('patient_payment.uhid !=', 'PRE')
		         //->where('orders.sell_type', 'service')
				 //->where('patient_payment.uhid', 'JSMF2902024')
				 ->order_by('patient_payment.id', 'desc')
				 ->group_by('patient_payment.uhid');
		$result = $this->db->get()->result_array();
		return $result;
		// echo $this->db->last_query();
		// pre($result);die;
		
		$dbError = $this->db->error();
		if (!empty($dbError['code'])) {
			echo "Database error! Error Code [{$dbError['code']}] Error: {$dbError['message']}";
			exit;
		}
	 }


	 function get_advance_amount_report_old($params){
		$paramsExist = !empty($params);
		if ($paramsExist) {
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
		}

		$reportDate = $params['report_date'];
		$dateRange = [
			'start' => date('Y-m-d') . " 00:00:00",
			'end' => date('Y-m-d') . " 23:59:59"
		];
		if ($reportDate === 'yesterday') {
			$dateRange['start'] = date('Y-m-d', strtotime('yesterday')) . " 00:00:00";
			$dateRange['end'] = date('Y-m-d', strtotime('yesterday')) . " 23:59:59";
		} elseif ($reportDate !== 'today') {
			$dateRange['start'] = $params['start_date'] . " 00:00:00";
			$dateRange['end'] = $params['end_date'] . " 23:59:59";
		}
		
		$this->db->select('
			patient_payment.*, 
			patient_payment.Price AS patient_advance_amount, 
			patient_payment.patient_type, 
			patient.doctor_id,
			patient.branch_id,
			b.name AS branch_name,
			r.patient AS patient_name,
			orders.order_price, 
			orders.discount, 
			orders.recieved_amount,
			orders.sell_type, 
			patient_payment.id AS ppid, 
			orders.id AS ordersId,
			orders.created_at AS order_date,
			patient_payment.created_at AS patient_payment_created_at
		');
		$this->db->from('patient_payment')
				 ->join('patient', 'patient.id = patient_payment.patient_id', 'LEFT')
				 ->join('branch AS b', 'b.id = patient.branch_id', 'LEFT')
				 ->join('registration AS r', 'r.uhid = patient.uhid', 'LEFT')
				 ->join('orders', 'orders.patient_uhid = patient_payment.uhid AND orders.delivery_status != "cancelled" AND sell_type = "service"', 'LEFT');
				//  
		
		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}
		if (!empty($uhid)) {
			$this->db->where('patient_payment.uhid', $uhid);
		}
		if (!empty($contact)) {
			$this->db->where('orders.contact_no', $contact);
		}
		
		
		$this->db->where('patient_payment.created_at >=', $dateRange['start'])
				 ->where('patient_payment.created_at <=', $dateRange['end']);
		
		$this->db->where('patient_payment.patient_type !=', 'opd')
		         ->where('patient_payment.uhid !=', 'PRE')
		         //->where('orders.sell_type', 'service')
				 //->where('patient_payment.uhid', 'JSMF2902024')
				 ->order_by('patient_payment.id', 'desc');
		$result = $this->db->get()->result_array();


		
		$dbError = $this->db->error();
		if (!empty($dbError['code'])) {
			echo "Database error! Error Code [{$dbError['code']}] Error: {$dbError['message']}";
			exit;
		}
		
		$this->db->select('
			pw.*, 
			pw.patient_id as uhid, 
			p.type as patient_type, 
			COALESCE(r_patient.patient, r_appointment.patient) as patient_name, 
			COALESCE(b_patient.name, b_appointment.name) as branch_name, 
			pw.remaning_amount as patient_wallet_remaning_amount, 
			pw.created_at as patient_payment_created_at
		');

		$this->db->from('patient_wallet pw');
		$this->db->join('patient p', 'p.uhid = pw.patient_id', 'LEFT');
		$this->db->join('appointment a', 'a.uhid = pw.patient_id', 'LEFT');
		$this->db->join('branch b_patient', 'b_patient.id = p.branch_id', 'LEFT');
		$this->db->join('branch b_appointment', 'b_appointment.id = a.branch_id', 'LEFT');
		$this->db->join('registration r_patient', 'r_patient.uhid = p.uhid', 'LEFT');
		$this->db->join('registration r_appointment', 'r_appointment.uhid = a.uhid', 'LEFT');
		if ($branchId > 0) {
			$this->db->group_start();
				$this->db->where('p.branch_id', $branchId);
				$this->db->or_where('a.branch_id', $branchId);
			$this->db->group_end();
		}
		if (!empty($params['uhid'])) {
			$this->db->group_start();
				$this->db->where('p.uhid', $params['uhid']);
				$this->db->or_where('a.uhid', $params['uhid']);
			$this->db->group_end();
		}
		if ($params['report_date'] == 'today') {
			$this->db->where('pw.created_at >=', date('Y-m-d') . " 00:00:00");
			$this->db->where('pw.created_at <=', date('Y-m-d') . " 23:59:59");
		} elseif ($params['report_date'] == 'yesterday') {
			$this->db->where('pw.created_at >=', date('Y-m-d', strtotime("yesterday")) . " 00:00:00");
			$this->db->where('pw.created_at <=', date('Y-m-d', strtotime("yesterday")) . " 23:59:59");
		} else {
			$this->db->where('pw.created_at >=', $params['start_date'] . " 00:00:00");
			$this->db->where('pw.created_at <=', $params['end_date'] . " 23:59:59");
		}

		// Order by patient_wallet ID in descending order
		$this->db->order_by('pw.id', 'desc');

		// Execute the query
		$result1 = $this->db->get()->result_array();



		
		$dbError = $this->db->error();
		if (!empty($dbError['code'])) {
			echo "Database error! Error Code [{$dbError['code']}] Error: {$dbError['message']}";
			exit;
		}
		
		$result = array_merge($result, $result1);

		// pre($result);
		// die;

		$newArray = [];
		foreach($result as $key => $value){
			// $newArray[$value['uhid']] = $value;
			// $setOrderDate = date('Y-m-d', strtotime($result['order_date']));
			// if($result['order_date'] >= $params['start_date']." 00:00:00" && $result['order_date'] <= $params['end_date']." 23:59:59") {
				$newArray[$value['uhid']][$value['ppid']."-ppid"] = $value;
		    if( $value['ordersId'] ){
		        $newArray[$value['uhid']][$value['ordersId']."-orderId"] = $value;
		    }
			// }

		}

			$newArray2 = [];
			$dates = array();
			foreach($newArray as $key => $value ){
			    $patient_advance_amount = 0;
			    $recieved_amount = 0;
			    foreach( $value as $childkey => $childvalue ){
						// if($childvalue['order_date'] >= $params['start_date']." 00:00:00" && $childvalue['order_date'] <= $params['end_date']." 23:59:59") {
			        $explode = explode('-',$childkey);
			        if( isset($explode[1])){
			            if( $explode[1] == 'ppid' ){
			                $patient_advance_amount += $childvalue['patient_advance_amount'];
			            }
			            if( $explode[1] == 'orderId' ){
										// if($childvalue['order_date'] >= $params['start_date']." 00:00:00" && $childvalue['order_date'] <= $params['end_date']." 23:59:59") {
			              //   $recieved_amount += $childvalue['recieved_amount'];
										// }
										if($params['report_date']=='today'){
										  if($childvalue['order_date'] >= date('Y-m-d')." 00:00:00" && $childvalue['order_date'] <= date('Y-m-d')." 23:59:59") {
										    $recieved_amount += $childvalue['recieved_amount'];
										  }

										} else if ($params['report_date']=='yesterday'){
										  if($childvalue['order_date'] >= date('Y-m-d', strtotime("yesterday"))." 00:00:00" && $childvalue['order_date'] <= date('Y-m-d', strtotime("yesterday"))." 23:59:59") {
										    $recieved_amount += $childvalue['recieved_amount'];
										  }
										} else {
										  if($childvalue['order_date'] >= $params['start_date']." 00:00:00" && $childvalue['order_date'] <= $params['end_date']." 23:59:59") {
										    $recieved_amount += $childvalue['recieved_amount'];
										  }
										}
			            }
			        }
			        $newArray2[$childvalue['uhid']]['id'] = $childvalue['id'];
							$newArray2[$childvalue['uhid']]['uhid'] = $childvalue['uhid'];
							$newArray2[$childvalue['uhid']]['patient_id'] = $childvalue['patient_id'];
							$newArray2[$childvalue['uhid']]['patient_type'] = $childvalue['patient_type'];
							if($childvalue['branch_name']) {
								$newArray2[$childvalue['uhid']]['branch_name'] = $childvalue['branch_name'];
							} else {
								$newArray2[$childvalue['uhid']]['branch_name'] = "";
							}

							if($childvalue['mode']) {
								$newArray2[$childvalue['uhid']]['mode'] = $childvalue['mode'];
							}
							if($childvalue['payment_method']) {
								$newArray2[$childvalue['uhid']]['payment_method'] = $childvalue['payment_method'];
							}
							if($childvalue['transaction_date']) {
								$newArray2[$childvalue['uhid']]['transaction_date'] = $childvalue['transaction_date'];
							}
							if($childvalue['status']) {
								$newArray2[$childvalue['uhid']]['status'] = $childvalue['status'];
							}

							$newArray2[$childvalue['uhid']]['patient_type'] = $childvalue['patient_type'];
							if($childvalue['sell_type']) {
								$newArray2[$childvalue['uhid']]['sell_type'] = $childvalue['sell_type'];
							}

							$newArray2[$childvalue['uhid']]['created_at'] = $childvalue['created_at'];
							if($childvalue['order_price']) {
								$newArray2[$childvalue['uhid']]['order_price'] = $childvalue['order_price'];
							}
							if($childvalue['discount']) {
								$newArray2[$childvalue['uhid']]['discount'] = $childvalue['discount'];
							}
							if($childvalue['recieved_amount']) {
								$newArray2[$childvalue['uhid']]['recieved_amount'] = $childvalue['recieved_amount'];
							}

							if($childvalue['ordersId']) {
									$newArray2[$childvalue['uhid']]['ordersId'] = $childvalue['ordersId'];
							}
							if($childvalue['patient_payment_created_at']) {
								$newArray2[$childvalue['uhid']]['patient_payment_created_at'] = $childvalue['patient_payment_created_at'];
							}
							if($childvalue['patient_name']) {
								$newArray2[$childvalue['uhid']]['patient_name'] = $childvalue['patient_name'];
							}

			        $newArray2[$childvalue['uhid']]['total_patient_advance_amount'] = $patient_advance_amount??$childvalue['patient_advance_amount'];
			        $newArray2[$childvalue['uhid']]['total_recieved_amount'] = $recieved_amount??$childvalue['recieved_amount'];
							$newArray2[$childvalue['uhid']]['patient_wallet_remaning_amount'] = $childvalue['patient_wallet_remaning_amount'];

							$dates[$childvalue['uhid']]['patient_payment_created_at'] = strtotime($childvalue['patient_payment_created_at']);
			    // }
				}
			}
			array_multisort($dates, SORT_ASC, $newArray2);

			//pre($newArray2);die;
		 return $newArray2;
		
	 }

	 	//patient patient_discharge_report
 function patient_discharge_report($params){
		if($params){
		$branchId=$params['branch_id'];
		}
		$this->db->select('patient_discharge.*,registration.patient,registration.gender,registration.address,registration.city,registration.state');
		   $this->db->join('registration', 'registration.uhid=patient_discharge.uhid', 'LEFT');
		if($params['report_date']=='today'){
		  $this->db->where('patient_discharge.created_at >=', date('Y-m-d')." 00:00:00");
	      $this->db->where('patient_discharge.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		  $this->db->where('patient_discharge.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		  $this->db->where('patient_discharge.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		  $this->db->where('patient_discharge.created_at >=', $params['start_date']." 00:00:00");
		  $this->db->where('patient_discharge.created_at <=', $params['end_date']." 23:59:59");
		}
	    if($branchId>0){
		 $this->db->where('patient_discharge.branch_id',$branchId);
		 }
		$this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function patientRegisterReport($POST){

		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate = date('Y-m-d 23:59:59',strtotime($POST['end_date']));
		if( $POST['report_date'] == 'today' ){
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		}elseif($POST['report_date'] == 'yesterday'){
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
		}


		if( in_array($_POST['patient_type'],['alldata','IPD','daycare'])   ){
			$patientQuery = "SELECT
					registration.patient as patient_name,
					patient.uhid,
					registration.age,
					registration.gender,
					registration.contact_number,
					diagnosis.name as diagnosis,
					doctor.name as doctorName,
					patient.created_at,
					patient.remark,
					patient.type as type,
					CASE
						WHEN patient.count > 1 THEN 'Revisit'
						ELSE 'Fresh'
					END AS appointment_type,
					beds.bed_number,
					patient_package.end_date,
					patient.branch_count,
					b.name as previewBranchName,
					currentBranch.name as currentBranchName
				FROM (
					SELECT
						patient.id,
						patient.uhid,
						MAX(patient.doctor_id) as doctor_id,
						MAX(patient.created_at) as created_at,
						MAX(patient.remark) as remark,
						MAX(patient.type) as type,
						COUNT(*) AS count,
						COUNT(patient.branch_id) AS branch_count,
						MIN(patient.branch_id) AS preview_branch,
						MAX(patient.branch_id) AS current_branch
					FROM
						patient
					WHERE
						patient.created_at >= '{$startDate}'
						AND patient.created_at <= '{$endDate}'
					GROUP BY
						patient.uhid
				) patient
				LEFT JOIN branch b ON b.id = patient.preview_branch
				LEFT JOIN branch as currentBranch ON currentBranch.id = patient.current_branch
				INNER JOIN registration ON registration.uhid = patient.uhid
				LEFT JOIN diagnosis ON diagnosis.id = registration.diagnosis
				LEFT JOIN doctor on doctor.id = patient.doctor_id
				LEFT JOIN beds on beds.id = (SELECT MAX(bed_number) AS bedNumberId
												FROM patient_room
												WHERE patient_id = patient.id
												GROUP BY patient_id)
				LEFT JOIN (SELECT Max(end_date) as end_date, patient_id FROM patient_package GROUP BY patient_id ) as patient_package on patient_package.patient_id = patient.id
				";

				if( $POST['patient_type'] == 'IPD' ){
					$patientQuery .= " WHERE patient.type = 'ipd'";
				}elseif( $POST['patient_type'] == 'daycare' ){
					$patientQuery .= " WHERE patient.type = 'day_care'";
				}
				$result =  $patientRegister = $this->db->query($patientQuery)
													->result_array();
		}

		if( in_array($_POST['patient_type'],['alldata','OPD'])   ){
				$appointmentQuery = "SELECT
						registration.patient as patient_name,
						appointment.uhid,
						registration.age,
						registration.gender,
						registration.contact_number,
						diagnosis.name as diagnosis,
						doctor.name as doctorName,
						appointment.created_at,
						appointment.remark,
						'OPD' as type,
						CASE
							WHEN appointment.count > 1 THEN 'Revisit'
							ELSE 'Fresh'
						END AS appointment_type,
						appointment.branch_count,
						b.name as previewBranchName,
						currentBranch.name as currentBranchName
					FROM (
						SELECT
							appointment.id,
							appointment.uhid,
							appointment.doctor_id,
							appointment.created_at,
							appointment.remark,
							COUNT(*) AS count,
							COUNT(appointment.branch_id) AS branch_count,
							MIN(appointment.branch_id) AS preview_branch,
							MAX(appointment.branch_id) AS current_branch
						FROM
							appointment
						JOIN
							registration ON registration.uhid = appointment.uhid
						WHERE
							NOT EXISTS (
							SELECT 1
							FROM patient
							WHERE patient.patient_opd_id = appointment.id
							) AND
							appointment.created_at >= '{$startDate}'
							AND appointment.created_at <= '{$endDate}'
						GROUP BY
							appointment.uhid
					) appointment
					LEFT JOIN branch b ON b.id = appointment.preview_branch
					LEFT JOIN branch as currentBranch ON currentBranch.id = appointment.current_branch
					INNER JOIN registration ON registration.uhid = appointment.uhid
					LEFT JOIN diagnosis ON diagnosis.id = registration.diagnosis
					LEFT JOIN doctor on doctor.id = appointment.doctor_id
					ORDER BY created_at DESC";

					$result =  $appointmentRegister = $this->db->query($appointmentQuery)
					->result_array();
		}

		if( isset($patientRegister) && isset($appointmentRegister) ){
			$result = array_merge($patientRegister,$appointmentRegister );
			usort($result, function($a, $b){
				return strtotime($b['created_at']) - strtotime($a['created_at']);
			});
		}

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

  function get_patient_other_diagnosis($POST){

	$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate = date('Y-m-d 23:59:59',strtotime($POST['end_date']));
		if( $POST['report_date'] == 'today' ){
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		}elseif($POST['report_date'] == 'yesterday'){
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
		}

		$result = $this->db->select('registration.patient as patient_name, appointment.uhid, registration.age, registration.gender, registration.contact_number, diagnosis.name as diagnosisName, doctor.name as doctor_name, appointment.date_app, appointment.remark, patient_invoices.id as invoiceId, branch.name as branch_name, MAX(appointment.branch_id) as currentBranch, secondBranch.lastSecondBranchName as lastSecondBranch')
		->from('appointment')
		->join('registration', 'registration.id=appointment.patient_id', 'LEFT')
		->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT')
		->join('patient_invoices', 'patient_invoices.uhid=appointment.uhid', 'LEFT')
		->join('orders', 'orders.patient_uhid=appointment.uhid', 'LEFT')
		->join('branch', 'branch.id=appointment.branch_id', 'LEFT')
		->join('diagnosis', 'diagnosis.id = appointment.diagnosis', 'left')
		->join(
			"(SELECT a.branch_id as maxBranch, a.uhid, branch.name as lastSecondBranchName FROM
			(SELECT branch_id, uhid, ROW_NUMBER() OVER (PARTITION BY uhid ORDER BY date_app DESC) as row_num
			FROM appointment WHERE status = 'inactive'
			) a INNER JOIN branch ON branch.id = a.branch_id WHERE a.row_num <= 2 GROUP BY a.uhid ORDER BY MAX(a.row_num) DESC ) AS secondBranch",
			'secondBranch.uhid = appointment.uhid',
			'LEFT'
		)

		->group_start()
			->where('appointment.date_app >=', $startDate)
			->where('appointment.date_app <=', $endDate)
		->group_end();

		if ($POST['branch_id'] > 0) {
			$result = $result->where('appointment.branch_id', $POST['branch_id']);
		}


		if( $POST['patient_disease'] == 'all' ){
			$result = $result->where_not_in('appointment.diagnosis', [534, 13]);
		}elseif( $POST['patient_disease'] == 'ckd' ){
			$result = $result->where_in('appointment.diagnosis', [534]);
		}elseif( $POST['patient_disease'] == 'cancer' ){
			$result = $result->where_in('appointment.diagnosis', [13]);
		}

		$result = $result->where('appointment.status', 'active')
						->order_by('appointment.id', 'ase')
						->group_by('appointment.uhid')->get()->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	}

function get_doctor_visit_report($params){

		$this->db->select('doctor_visit.*, registration.patient, registration.uhid,  registration.branch_id, patient_room.room_id, patient_room.bed_number, room.room_number, doctor.name as DotrorName, branch.name as BranchName ');
        $this->db->join('registration', 'registration.id=doctor_visit.patient_id', 'LEFT');
        $this->db->join('patient_room', 'patient_room.patient_id=doctor_visit.patient_id', 'LEFT');
        $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=doctor_visit.doctor_id', 'LEFT');
        $this->db->join('branch', 'branch.id=doctor.branch_id', 'LEFT');
		if($params['report_date']=='today'){
		 $this->db->where('doctor_visit.created_at', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('doctor_visit.created_at', date('Y-m-d', strtotime("yesterday")));
		}else{
		 $this->db->where('doctor_visit.created_at >=', $params['start_date']);
		 $this->db->where('doctor_visit.created_at <=', $params['end_date']);
		}
		if($params['branch_id']){
           $this->db->where('doctor.branch_id',$params['branch_id']);
		}
		if($params['doctor']){
           $this->db->where('doctor_visit.doctor_id',$params['doctor']);
		}
		if($params['uhid']){
           $this->db->where('registration.uhid',$params['uhid']);
		}
		$this->db->order_by('doctor_visit.id', 'desc');
			$this->db->group_by('doctor_visit.patient_id');
	    $result = $this->db->get('doctor_visit')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_clinic_patient_data($params){
		if($params['report_date'] == 'today') {
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		}elseif($params['report_date'] == 'yesterday') {
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}else{
			$startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
			$endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
		}
		$this->db->select('appointment.id as opdId, appointment.branch_id, appointment.uhid, appointment.created_at, registration.patient, registration.gender, registration.age, registration.patient_type as reg_patient_panel,registration.pin_code, branch.name as branch_name, patient_invoices.order_price, patient.type, patient_invoices_patient.order_price as servicesOrderPrice, doctor.name as opdDoc, ipdDoc.name as ipdDoc, diagnosis.name as diagnosis_name, ipdUhidCount, opdUhidCount')
		->join("(SELECT SUM(patient_invoices.amount_with_tax) as order_price, patient_id, patient_type FROM patient_invoices where ( created >= '{$startDate}' AND created <= '{$endDate}' ) AND patient_type = 'opd' GROUP BY patient_id) as patient_invoices", 'patient_invoices.patient_id = appointment.id', 'left')
		->join('branch', 'branch.id = appointment.branch_id', 'left')
		->join('registration', 'registration.uhid = appointment.uhid', 'left')
		->join("(SELECT patient_opd_id , branch_id, id, type, doctor_id FROM patient GROUP BY patient_opd_id) as patient", 'patient.patient_opd_id = appointment.id', 'left')
		->join("(SELECT count(uhid) as ipdUhidCount, uhid FROM patient GROUP BY uhid) as ipdPatientCount", 'ipdPatientCount.uhid = appointment.uhid', 'left')
		->join("(SELECT count(uhid) as opdUhidCount, uhid FROM appointment GROUP BY uhid) as opdPatientCount", 'opdPatientCount.uhid = appointment.uhid', 'left')
		->join("(SELECT branch_id, SUM(patient_invoices.amount_with_tax) as order_price, patient_id, patient_type FROM patient_invoices where patient_type = 'non_opd' AND ( created >= '{$startDate}' AND created <= '{$endDate}' ) GROUP BY patient_id) as patient_invoices_patient", 'patient_invoices_patient.patient_id = patient.id AND patient_invoices_patient.branch_id = patient.branch_id', 'left')
		->join('doctor', 'appointment.doctor_id = doctor.id', 'left')
		->join('doctor as ipdDoc', 'patient.doctor_id = ipdDoc.id', 'left')
		->join('diagnosis', 'diagnosis.id=appointment.diagnosis', 'LEFT');
		
		if($params['branch_id'] != 0) {
			$this->db->where('appointment.branch_id', $params['branch_id']);
		}
		$this->db->where("appointment.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
		//$this->db->group_by('appointment.uhid');
		$result = $this->db->get('appointment');
		$result = $result->result_array(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
    
public function get_clinic_patient_data_olds($params) {
   			$this->db->select('appointment.branch_id, appointment.uhid, appointment.created_at, appointment.id as opd_id,registration.patient, registration.gender, registration.age, SUM(patient_invoices.amount_with_tax) as order_price,branch.name as branch_name');
			$this->db->join('patient_invoices', 'patient_invoices.patient_id = appointment.id AND patient_invoices.patient_type = "opd"', 'left');
			$this->db->join('branch', 'branch.id = appointment.branch_id', 'left');
            $this->db->join('registration', 'registration.uhid = appointment.uhid', 'left');
			if($params['report_date'] == 'today') {
				$startDate = date('Y-m-d 00:00:00');
				$endDate = date('Y-m-d 23:59:59');
			}elseif ($params['report_date'] == 'yesterday') {
				$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
				$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
			}else {
				$startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
				$endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
			}
			if($params['branch_id'] != 0) {
				$this->db->where('appointment.branch_id', $params['branch_id']);
			}
			$this->db->where("appointment.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
			$this->db->group_by('appointment.uhid');
			$opdResult=$this->db->get('appointment')->result_array(); 
		    $uhids = array_map(function ($opdResult) {return $opdResult['uhid'];}, $opdResult);
		    //ipd patient list start here
			$this->db->select('patient.branch_id, patient.uhid, patient.type, patient.created_at, registration.patient, registration.gender, registration.age, SUM(patient_invoices.amount_with_tax) as order_price,branch.name as branch_name');
			$this->db->join('patient_invoices', 'patient_invoices.patient_id = patient.id AND patient_invoices.patient_type = "ipd"', 'left');
			$this->db->join('branch', 'branch.id = patient.branch_id', 'left');
            $this->db->join('registration', 'registration.uhid = patient.uhid', 'left');
			$this->db->where_not_in('patient.uhid', $uhids);
			$this->db->where_not_in('patient.type', 'ipd');
			if($params['branch_id'] != 0) {
				$this->db->where('patient.branch_id', $params['branch_id']);
			}
			$this->db->where("patient.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
			$this->db->group_by('patient.uhid');
			$ipdResult=$this->db->get('patient')->result_array(); 
		    $opdIpdData = array_merge($opdResult, $ipdResult);
			$uhids2 = array_map(function ($opdIpdData) {return $opdIpdData['uhid'];}, $opdIpdData);
			//day care patient start here
			$this->db->select('patient.branch_id, patient.uhid, patient.type, patient.created_at, registration.patient, registration.gender, registration.age, SUM(patient_invoices.amount_with_tax) as order_price,branch.name as branch_name');
			$this->db->join('patient_invoices', 'patient_invoices.patient_id = patient.id AND patient_invoices.patient_type = "day_care"', 'left');
			$this->db->join('branch', 'branch.id = patient.branch_id', 'left');
            $this->db->join('registration', 'registration.uhid = patient.uhid', 'left');
		    $this->db->where_not_in('patient.uhid', $uhids2);
			$this->db->where_not_in('patient.type', 'day_care');
			if($params['branch_id'] != 0) {
				$this->db->where('patient.branch_id', $params['branch_id']);
			}
			$this->db->where("patient.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
			$this->db->group_by('patient.uhid');
			$dayCareResult=$this->db->get('patient')->result_array(); 
		    $finalData = array_merge($opdIpdData, $dayCareResult);
            array_multisort(array_column($finalData, 'branch_id'), SORT_ASC, $finalData);
            //echo "<pre>";
            //print_r($finalData);
            //die;
            return $finalData;
            
	    }
	    
	   function franchiseSalesOrderReportExport($params){
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
			$patient_type = $params['patient_type'];
			$payment_type = $params['payment_type'];
		}
		
		$this->db->select('orders.id, orders.payment, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name,orders.sell_type,orders.response_id,order_product.medicine_name,order_product.prodcode, order_product.hsn_code,order_product.quantity,orders.address,orders.state,orders.district,orders.tehsil,orders.area,orders.pin_code, order_product.price, order_product.discount, order_product.final_price,branch.branch_user as branch_user,branch.name as branch_name, order_product.status, order_product.gst_rate,orders.payment_method,orders.order_type,patient_payment.remark as payment_remark,orders.doctor_name,doctor.name as doctorName,registration.uhid as p_uhid,services.category as service_category,services.sub_category as service_sub_category,orders.resale_id,orders.last_contact,order_wallet.id as order_wallet_invoice_id, patient_invoices.patient_id,patient_invoices.patient_type as patient_type_invoice,patient.patient_opd_id,opdoctor.name as opd_doctor,franchise.name as franchise_name');

		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
		$this->db->join('patient_payment', 'patient_payment.order_id=orders.id', 'LEFT');
		$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'LEFT');
		$this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
		$this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
		$this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id AND order_wallet.transaction = 1', 'LEFT');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
		$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
	    $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
	    $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
	    $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');

		//$this->db->where('order_product.status !=','returned');
        if(!empty($params['uhid'])){
			$this->db->where('orders.patient_uhid',$uhid);
		}
		if( isset($params['allbranch']) ){
			$this->db->where_in('orders.branch_id', $params['allbranch']);
		}elseif($branchId>0){
			$this->db->where('orders.branch_id', $branchId);
		}
		if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		if($params['date_range']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['date_range']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('orders.franchise_id !=',0);
		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
	    //echo $this->db->last_query();
		//echo "<pre>";
		//print_r($result);
		//die;
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	

	    function agent_sankalp_sale_report($params){ 
	        $loginUserID = $this->session->userdata('id');
	        $agentIDs=$this->get_agent_list_by_manager_id($loginUserID);
	        array_push($agentIDs,$loginUserID);
	        if(!empty($agentIDs)){
	        $result =$this->db->select('pw.*,pwp.type as pkg_name,branch.name as bName,branch.branch_user, users.name as created_by,registration.patient as patient_name');
            $result = $result->join('patient_wallet_package as pwp','pwp.id = pw.package_id','inner')
                    ->join('registration','registration.uhid = pw.patient_id','inner')
                    ->join('users','pw.user_id = users.id','inner')
                    ->join('branch','branch.id = users.branch_id','inner')
                    ->join('patient_wallet_transactions as pwt','pwt.patient_id = pw.package_id','left');
            if( $params['patient_wallet_type'] != 'all' ){ 
                $result = $result->where('pw.patient_id',$params['uhid']);
            }else{
                if( $params['report_date'] == 'today' ){
                    $startDate = date('Y-m-d 00:00:00');
                    $endDate   = date('Y-m-d 23:59:59');
                }elseif( $params['report_date'] == 'yesterday'  ){
                    $startDate = date('Y-m-d 00:00:00',strtotime('-1 days'));
                    $endDate   = date('Y-m-d 23:59:59', strtotime('-1 days'));
                }else{
                    $startDate = date('Y-m-d 00:00:00',strtotime($params['start_date']));
                    $endDate   = date('Y-m-d 23:59:59', strtotime($params['end_date']));
                }
            }
            if( $params['branch_id'] != 0 ){
                $result = $result->where('registration.branch_id',$params['branch_id']);    
            }
             $result = $result->where_in('pw.user_id',$agentIDs); 
             $result = $result->where_in('pw.status',1); 
             $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
                        ->order_by('pw.id','desc')
                        ->get('patient_wallet as pw')->result_array();
             echo $this->db->last_query(); die;
            $db_error = $this->db->error();
    		if (!empty($db_error['code'])){
    			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
    			exit;
    		}
    		return $result;
	        }else{
	        return false;
	        }
        }
	
	 function get_agent_list_by_manager_id($loginUserID){
	   	$this->db->select('agent_id');
        $this->db->where('manager_id',$loginUserID);
		$this->db->order_by('id', 'ASC');
		$this->db->group_by('agent_id');
	    $result = $this->db->get('manager_agents')->result_array();
	    if(!empty($result)){
	     $agentArray = array();
          $i = 0;
          foreach ($result as $key => $val) {
            $agentArray[$i] = $val['agent_id'];
            $i++;
           }
	      return $agentArray;
	    }else{
	      return false;
	    }    
	 }
	 
	  function get_retail_sales_order_report_by_other_export($start_date,$end_date){
	
		$this->db->select('orders.id, orders.payment, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid,orders.contact_no, orders.customer_name,orders.sell_type,orders.response_id,order_product.medicine_name,order_product.prodcode, order_product.hsn_code,order_product.quantity,orders.state,orders.district, order_product.price, order_product.discount, order_product.final_price,branch.branch_user as branch_user,branch.name as branch_name, order_product.status, order_product.gst_rate,orders.order_type,registration.uhid as p_uhid,registration.contact_number as patient_phone,orders.resale_id,orders.last_contact');
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
		$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'LEFT');
		 $this->db->where('orders.created_at >=', $start_date." 00:00:00");
		 $this->db->where('orders.created_at <=', $end_date." 23:59:59");
		
		$this->db->where('orders.order_type','retail');
        $this->db->where('orders.delivery_status','delivered');
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_patient_advance_amount_report($params){
	    if($params){
		 $branchId=$params['branch_id'];
		 $UHId=$params['patient_uhid'];
		}
		$this->db->select('patient.*,registration.patient,registration.gender,registration.address,registration.city,registration.state');
		$this->db->select('package.package_name, package.package_price, package.start_date, package.end_date');
		$this->db->join('registration', 'registration.uhid=patient.uhid', 'LEFT');
		$this->db->join('patient_package as package', 'package.patient_id=patient.id', 'LEFT');
	    if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		 }
		 if(!empty($UHId)){
		 $this->db->where('patient.uhid',$UHId);    
		 }
		$this->db->where('patient.status','active');
		$this->db->order_by('patient.id', 'desc');
	    $result = $this->db->get('patient')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	function get_patient_deposit_amount($patient_id,$uhid){
	    $this->db->select('SUM(Price) as deposit_amount');
	    if($patient_id>0){
		 $this->db->where('patient_id',$patient_id);
		 }
		 if(!empty($UHId)){
		 $this->db->where('uhid',$UHId);    
		 }
	    $result = $this->db->get('patient_payment')->row_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['deposit_amount'];
	}
    
   
   	function get_retail_sales_order_report_export_new($params){
		$branchId=0;
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
			$patient_type = $params['patient_type'];
			$payment_type = $params['payment_type'];
		}
		$this->db->select('orders.id, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name,orders.sell_type,orders.transactionid,orders.payment_mode,orders.payment_method,orders.payment_date,orders.response_id,order_product.medicine_name, order_product.hsn_code,order_product.prodcode,order_product.quantity, order_product.price, order_product.discount, order_product.final_price, order_product.gst_rate,branch.branch_user as branch_user,branch.name as branch_name,services.category as service_category,services.sub_category as service_sub_category');
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
        $this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
	    $this->db->where('order_product.status !=','returned');
	    if(!empty($params['uhid'])){
			$this->db->where('orders.patient_uhid',$uhid);
		}
		if($branchId>0){
			$this->db->where('orders.branch_id', $branchId);
		}
		if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->group_by('order_product.id');
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	function get_retail_sales_order_report_export_new190425($params){
		$branchId=0;
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
			$contact = $params['contact_no'];
			$patient_type = $params['patient_type'];
			$payment_type = $params['payment_type'];
		}
		$this->db->select('orders.id, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name,orders.sell_type,orders.transactionid,orders.payment_mode,orders.payment_method,orders.payment_date,orders.response_id,order_product.medicine_name, order_product.hsn_code,order_product.prodcode,order_product.quantity, order_product.price, order_product.discount, order_product.final_price, order_product.gst_rate,branch.branch_user as branch_user,branch.name as branch_name,services.category as service_category,services.sub_category as service_sub_category, orders.remark,patient_discount.discount_remark as patient_discount_remark, (SELECT GROUP_CONCAT(DISTINCT patient_wallet_package.type SEPARATOR ", ")
         FROM patient_wallet_invoices AS pwi
         JOIN patient_wallet ON patient_wallet.id = pwi.patient_wallet_id
         JOIN patient_wallet_package ON patient_wallet_package.id = patient_wallet.package_id
         WHERE pwi.order_id = orders.id
        ) as package_name
    ', false);
		//
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
        $this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 
		'LEFT');
		//$this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id AND order_wallet.transaction = 1', 'LEFT');
		
		// $this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id', 'LEFT');
		// $this->db->join('patient_wallet', 'patient_wallet.id = order_wallet.patient_wallet_id', 'LEFT');
		// $this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'LEFT');

		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
		$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
		$this->db->join('patient_discount', 'patient_discount.invoice_id = patient_invoices.id', 'LEFT');
		
        $this->db->where('order_product.status !=','returned');
	    if(!empty($params['uhid'])){
			$this->db->where('orders.patient_uhid',$uhid);
		}
		if($branchId>0){
			$this->db->where('orders.branch_id', $branchId);
		}
		if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
	    //echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	/** function to get patient current day therapy list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_ipd_patient_completed_therapy_list($params){
        $getBranch=$params['branch_id'];
    	$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_therapy.*,patient_therapy.patient_type as patient_services_patient_type,doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name,patient_invoices.status as invoice_status');
	    $this->db->join('doctor', 'doctor.id=patient_therapy.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_therapy.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_therapy.branch_id', 'LEFT');
        $this->db->join('patient_invoices', 'patient_invoices.id=patient_therapy.invoice_id', 'LEFT');
        
        //$this->db->where('patient_invoices.status !=', 'cancelled');
        if(!empty($params['patient_uhid'])) {
		 $this->db->where_in('patient_therapy.uhid',$params['patient_uhid']);
		} 
		if(!empty($getBranch)) {
		 $this->db->where('patient_therapy.branch_id',$getBranch);
		} else {
		 $this->db->where_in('patient_therapy.branch_id',$branchIds);
		}
		$this->db->where('patient_therapy.status','completed');
        $this->db->where('patient_therapy.patient_type !=','opd');
		$this->db->where('registration.patient_type !=','NORMAL');
		if($params['report_date']=='today'){
		 $this->db->where('patient_therapy.therapy_date >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_therapy.therapy_date <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient_therapy.therapy_date >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient_therapy.therapy_date <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient_therapy.therapy_date >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_therapy.therapy_date <=', $params['end_date']." 23:59:59");
		}
	
	    $result = $this->db->get('patient_therapy')->result_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
      //panel patient service sales report
function get_panel_patient_service_report($params){
		$this->db->select('patient_therapy.*');
		$this->db->select('patient_therapy.*,registration.uhid,registration.patient as patient_name,registration.patient_type as patient_panel,registration.contact_number,branch.name as branch_name,patient_invoices.created as invoice_date');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_therapy.invoice_id', 'left');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'left');
		$this->db->join('branch', 'branch.id=patient_therapy.branch_id', 'left');
		
		$this->db->where('patient_therapy.status','completed');
        $this->db->where('patient_therapy.invoice_id !=', null);
        
         if(!empty($params['panel_branch']) ){
		  $this->db->where_in('patient_therapy.branch_id', $params['panel_branch']);
		}
        if(!empty($params['branch_id']) ){
		  $this->db->where('patient_therapy.branch_id', $params['branch_id']);
		}
		 if(!empty($params['patient_id']) ){
		  $this->db->where('registration.uhid', $params['patient_id']);
		}
		if($params['report_date']=='today'){
		 $this->db->where('patient_invoices.created >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_invoices.created <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient_invoices.created >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient_invoices.created <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient_invoices.created >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_invoices.created <=', $params['end_date']." 23:59:59");
		}
		$this->db->where('patient_invoices.status','active');
		$this->db->order_by('patient_therapy.id', 'desc');
        $result = $this->db->get('patient_therapy')->result_array();
		 //echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

		}  
		
		
   //panel patient OPD list report
function get_opd_panel_patient_list_report($params){
		$this->db->select('appointment.*');
		$this->db->select('appointment.*,registration.uhid,registration.patient as patient_name,registration.gender,registration.age,registration.contact_number,branch.name as branch_name, doctor.name as doctor_name');
		$this->db->join('registration', 'registration.uhid=appointment.uhid', 'left');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'left');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
	    $this->db->where('registration.patient_type !=','NORMAL');
         if(!empty($params['allbranch']) ){
		  $this->db->where_in('appointment.branch_id', $params['allbranch']);
		}
        if(!empty($params['branch_id']) ){
		  $this->db->where('appointment.branch_id', $params['branch_id']);
		}
		 
		if($params['report_date']=='today'){
		 $this->db->where('appointment.date_app', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('appointment.date_app', date('Y-m-d', strtotime("yesterday")));
		}else{
		 $this->db->where('appointment.date_app >=', $params['start_date']);
		 $this->db->where('appointment.date_app <=', $params['end_date']);
		}
		
		$this->db->order_by('appointment.id', 'desc');
        $result = $this->db->get('appointment')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

		} 
		
	function get_champion_data_report($params){
        $getBranch=$params['branch_id'];
    	$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();

		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('user_leads.*,branch.name as branch_name,confirm_branch.name as confirm_branch_name');
	    $this->db->join('branch', 'branch.id=user_leads.branch_id', 'LEFT');
	    $this->db->join('branch as confirm_branch', 'confirm_branch.id=user_leads.confirm_branch_id', 'LEFT');
    	if(!empty($getBranch)) {
		 $this->db->where_in('user_leads.branch_id',$getBranch);
		} else {
		 $this->db->where_in('user_leads.branch_id',$branchIds);
		}
		if($params['report_date']=='today'){
		 $this->db->where('user_leads.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('user_leads.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('user_leads.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('user_leads.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('user_leads.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('user_leads.created_at <=', $params['end_date']." 23:59:59");
		}
	
	    $result = $this->db->get('user_leads')->result_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    	function get_patient_allinone_detail_report($params){
   			$this->db->select('appointment.branch_id, appointment.uhid, appointment.patient_panel, appointment.created_at, appointment.id as opd_id,appointment.patient_ipd_id,registration.patient,registration.contact_number,registration.gender, registration.age,branch.name as branch_name,opd_doctor.name as opd_doctor, patient.id as ipd_id,patient.type as patient_type,ipd_doctor.name as ipd_doctor,diagnosis.name as diagnosis_name,SUM(patient_invoices.amount_with_tax) as order_price, SUM(ipdpinv.amount_with_tax) as ipd_order_price');
			$this->db->join('patient_invoices', 'patient_invoices.patient_id = appointment.id AND patient_invoices.patient_type = "opd"', 'LEFT');
			$this->db->join('branch', 'branch.id = appointment.branch_id', 'LEFT');
            $this->db->join('registration', 'registration.uhid = appointment.uhid', 'LEFT');
            $this->db->join('doctor as opd_doctor', 'opd_doctor.id=appointment.doctor_id', 'LEFT');
            $this->db->join('diagnosis', 'diagnosis.id=appointment.diagnosis', 'LEFT');
            $this->db->join('patient', 'patient.id=appointment.patient_ipd_id', 'LEFT');
            $this->db->join('doctor as ipd_doctor', 'ipd_doctor.id=patient.doctor_id', 'LEFT');
            $this->db->join('patient_invoices as ipdpinv', 'ipdpinv.patient_id=patient.id AND ipdpinv.patient_type = "non_opd"', 'LEFT');
     	   	 
			if($params['report_date'] == 'today') {
				$startDate = date('Y-m-d 00:00:00');
				$endDate = date('Y-m-d 23:59:59');
			}elseif ($params['report_date'] == 'yesterday') {
				$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
				$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
			}else {
				$startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
				$endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
			}
			if($params['branch_id'] != 0) {
				$this->db->where('appointment.branch_id', $params['branch_id']);
			}
			$this->db->where("appointment.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
			$this->db->group_by('appointment.uhid');
			$opdResult=$this->db->get('appointment')->result_array(); 
			//echo $this->db->last_query(); 
		    $ipdIds = array_map(function ($opdResult) {return $opdResult['patient_ipd_id'];}, $opdResult);
		    $ipdIdsArray = array_filter($ipdIds);
		    //print_r($ipdIdsArray);
		    //ipd patient list start here
			$this->db->select('patient.id as ipd_id,patient.branch_id, patient.uhid, patient.type,patient.patient_panel, patient.created_at, registration.patient,registration.contact_number,patient.type as patient_type, registration.gender, registration.age,branch.name as branch_name, doctor.name as ipd_doctor,diagnosis.name as diagnosis_name, SUM(patient_invoices.amount_with_tax) as order_price');
			$this->db->join('patient_invoices', 'patient_invoices.patient_id = patient.id AND patient_invoices.patient_type = "non_opd"', 'left');
			$this->db->join('branch', 'branch.id = patient.branch_id', 'left');
            $this->db->join('registration', 'registration.uhid = patient.uhid', 'left');
            $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
			$this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'LEFT');
			if(count($ipdIdsArray) > 0){
			$this->db->where_not_in('patient.id', $ipdIdsArray);
			}
			if($params['branch_id'] != 0) {
				$this->db->where('patient.branch_id', $params['branch_id']);
			}
			$this->db->where("patient.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
			$this->db->group_by('patient.uhid');
			$ipdResult=$this->db->get('patient')->result_array(); 
			//echo $this->db->last_query(); 
		    $opdIpdData = array_merge($opdResult, $ipdResult);
		    array_multisort(array_column($opdIpdData, 'created_at'),SORT_DESC, $opdIpdData);
	        return $opdIpdData;
	    }
	    
	    public function get_oldnew_patient($uhid){
	       	$this->db->select('COUNT(*) as opd_total,patient_ipd_id');
			$this->db->where('appointment.uhid', $uhid);
			$opdResult=$this->db->get('appointment')->result_array();
			 $ipdIds = array_map(function ($opdResult) {return $opdResult['patient_ipd_id'];}, $opdResult);
			 $this->db->select('COUNT(*) as ipd_total');
			$this->db->where('patient.uhid', $uhid);
			$this->db->where_not_in('patient.id', $ipdIdsArray);
			$ipdResult=$this->db->get('patient')->result_array();
			return ($opdResult[0]['opd_total']+$ipdResult[0]['ipd_total']);
	    }
	    
	 /** Get IPD/Daycare patient count report
	 *@param $id - primary key to get record
	 *
     */
	function get_ipd_daycare_count_report($params){
		 $this->db->select('registration.patient as patient_name,patient.uhid,registration.gender,DATE_FORMAT(patient.created_at,"%Y-%m-%d") as created_at,patient.type,DATE_FORMAT(patient_discharge.created_at,"%Y-%m-%d") as discharge_date, branch.name as branch_name');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		 $this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id AND patient_discharge.created_at>=patient.created_at', 'LEFT');
		 
		 if($params['branch_id']>0){
		  $this->db->where('patient.branch_id',$params['branch_id']);
		 }
		 $this->db->where('patient_discharge.created_at is NOT NULL', NULL, FALSE);
		if($params['report_date']=='today'){
		 $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		}
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $result = $this->db->get('patient')->result_array();
        //echo $this->db->last_query(); 
        //print_r($result); die;
      	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function patientDischargeReport($POST){

		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate = date('Y-m-d 23:59:59',strtotime($POST['end_date']));
		if( $POST['date_range'] == 'today' ){
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		}elseif($POST['date_range'] == 'yesterday'){
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
		}

		// $appointMent = $this->db->select('appointment.uhid as uhid, appointment.date_app as admissionDate, registration.patient as patientName, patient_discharge.discharge_date, "opd" as type, registration.contact_number as phoneNumber, branch.name as branchName')
		// ->from('appointment')
		// ->join('patient_discharge', 'patient_discharge.patient_id = appointment.patient_id', 'left')
		// ->join('branch', 'branch.id = appointment.branch_id', 'left')
		// ->join('registration', 'registration.uhid = appointment.uhid', 'inner')
		// ->where("NOT EXISTS (
		// 				SELECT 1 
		// 				FROM patient 
		// 				WHERE patient.patient_opd_id = appointment.id
		// 			)")
		// ->where("appointment.date_app BETWEEN '{$startDate}' AND '{$endDate}'")
		// ->get()
		// ->result_array();

		$patient = $this->db->select('patient.uhid as uhid, DATE_FORMAT(patient.created_at, "%Y-%m-%d") as admissionDate, registration.patient as patientName, patient_discharge.discharge_date, patient.type, registration.contact_number as phoneNumber, branch.name as branchName')
		->from('patient')
		->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left')
		->join('branch', 'branch.id = patient.branch_id', 'left')
		->join('registration', 'registration.uhid = patient.uhid', 'inner')
		->where("patient.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
		->order_by("patient.created_at","DESC")
		->get()
		->result_array();

		//$mergeArray = array_merge($appointMent, $patient);

		// usort($mergeArray, function($a, $b) {
		// 	return strtotime($a['admissionDate']) - strtotime($b['admissionDate']);
		// });

		return $patient;

	}
	function patientTodayDischargeReport($POST){

		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate = date('Y-m-d 23:59:59',strtotime($POST['start_date']));
		if( $POST['date_range'] == 'today' ){
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		}elseif($POST['date_range'] == 'yesterday'){
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59',strtotime('-1 days'));
		}

		$branchId= $POST['branch_id'];
		$this->db->select('
    patient.uhid as uhid,
    DATE_FORMAT(patient.created_at, "%Y-%m-%d") as admissionDate,
    registration.patient as patientName,
    pp.packageStart,
    pp.packageEnd,
    DATE_FORMAT(CASE 
        WHEN patient_discharge.discharge_date IS NOT NULL AND patient_discharge.discharge_date != "" 
        THEN patient_discharge.discharge_date 
        ELSE patient_discharge.created_at 
    END, "%Y-%m-%d") as discharge_date,
    patient.type,
    registration.contact_number as phoneNumber,
    branch.name as branchName
');

$this->db->from('patient');

$this->db->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left');

$this->db->join('(
    SELECT patient_id, MIN(start_date) as packageStart, MAX(end_date) as packageEnd
    FROM patient_package
    GROUP BY patient_id
) as pp', 'pp.patient_id = patient.id', 'left');

$this->db->join('branch', 'branch.id = patient.branch_id', 'left');
$this->db->join('registration', 'registration.uhid = patient.uhid', 'inner');

// Branch filter
if (!empty($branchId) && $branchId > 0) {
    $this->db->where('patient.branch_id', $branchId);
}

// Date range filter using raw SQL with CASE for fallback
$this->db->group_start();

// CASE expression to compare fallback date with range
$this->db->where("(
    CASE 
        WHEN patient_discharge.discharge_date IS NOT NULL AND patient_discharge.discharge_date != '' 
        THEN patient_discharge.discharge_date 
        ELSE patient_discharge.created_at 
    END
) >=", $startDate);

$this->db->where("(
    CASE 
        WHEN patient_discharge.discharge_date IS NOT NULL AND patient_discharge.discharge_date != '' 
        THEN patient_discharge.discharge_date 
        ELSE patient_discharge.created_at 
    END
) <=", $endDate);

// OR check on packageEnd
$this->db->or_group_start()
    ->where("pp.packageEnd >=", $startDate)
    ->where("pp.packageEnd <=", $endDate);
$this->db->group_end();

$this->db->group_end();

// Order and execute
$this->db->order_by("patient.created_at", "DESC");

$patient = $this->db->get()->result_array();
return $patient;
	}
		 /** Get occupied bed date wise report
	 *@param $id - primary key to get record
	 *
     */
	function bed_occupied_report_export($params){
		$branchId=$this->session->userdata('login_branch');
		if($branchId==0){
		$branchId=$params['branch_id'];
		}
		 $this->db->select('branch.name as branch_name,registration.patient as patient_name,patient.status as patient_status,patient_discharge.status as discharge,patient.uhid,room.room_type,beds.bed_number,patient.created_at,patient_discharge.created_at as discharge_date,doctor.name as ipd_doctor');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
		 $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		 $this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id', 'LEFT');
		 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		 //$this->db->where('patient.status','active');
		 if($branchId>0){
		  $this->db->where('patient.branch_id',$branchId);
		 }
		 $this->db->where('patient.type','ipd');
         $this->db->where('beds.bed_number IS NOT NULL');
		 //$this->db->where('patient.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient.created_at <=', $params['end_date']." 23:59:59");
		 $this->db->group_start(); 
         $this->db->where('patient_discharge.created_at IS NULL');
         $this->db->or_where('patient_discharge.created_at >=',  $params['start_date']." 00:00:00");
         $this->db->group_end();  
    	$this->db->group_by('patient.id');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $result = $this->db->get('patient')->result_array();
        //echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
   //panel patient paymeny recieved list report
function get_panel_patient_payment_recieved_report($params){
		//added scheme type for column in report
        $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date, patient_payment.upload_date, patient_payment.upload_amount, patient_payment.recieve_date, patient_payment.recieve_amount, patient_payment.tds_amount, patient_payment.utr_number, patient_payment.remark,branch.name as branch_name');
		$this->db->select("SUM(patient_invoices.amount_with_tax) as bill_amount, registration.scheme_type as scheme_type, registration.patient as patient_name,patient.patient_panel");
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment_detail as patient_payment', 'patient_payment.uhid= patient_discharge.uhid AND patient_payment.patient_id=patient_discharge.patient_id', 'LEFT');
		$this->db->join('patient_invoices as patient_invoices', 'patient_invoices.uhid= patient_discharge.uhid AND patient_invoices.patient_id=patient_discharge.patient_id AND patient_invoices.payment_type="service" AND patient_invoices.patient_type="non_opd"', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_discharge.uhid', 'left');
		$this->db->join('branch', 'branch.id=patient_discharge.branch_id', 'left');
		$this->db->where_not_in('patient.patient_panel',['NORMAL','TPA']);
		$this->db->where('patient_invoices.status !=','cancelled');
		if($params['branch_id']>0){
		 $this->db->where('patient_discharge.branch_id',$params['branch_id']);
		}
		if(!empty($params['uhid'])){
		 $this->db->where('patient_discharge.uhid',$params['uhid']);  
		}
		if(!empty($params['patient_id'])){
		 $this->db->where('patient_discharge.patient_id',$params['patient_id']);  
		}
		if($params['report_date']=='today'){
		 $this->db->where('patient_discharge.discharge_date >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_discharge.discharge_date <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('patient_discharge.discharge_date >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('patient_discharge.discharge_date <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('patient_discharge.discharge_date >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_discharge.discharge_date <=', $params['end_date']." 23:59:59");
		}
		$this->db->group_by('patient_discharge.id', 'desc');
		$this->db->order_by('patient_discharge.discharge_date', 'desc');
	    $result = $this->db->get('patient_discharge')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

 	 }
	 
	  function get_medicine_not_taken_report_export($params){
	    if($params){
		$branchId=$params['branch_id'];
		$uhid = $params['uhid'];
		$contact = $params['contact_no'];
		}

		$this->db->select('orders.id,DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name, orders.quantity, orders.order_price, orders.discount, orders.advance_amount,orders.recieved_amount,orders.due_amount,orders.payment_mode,orders.payment_method,orders.payment_date,orders.sell_type, orders.response_id, b.name as branch_name, b.branch_user, orders.order_type, orders.delivery_status, orders.remark, orders.delivery_status, orders.patient_type, pp.remark as payment_remark,orders.doctor_name,orders.patient_admit_type as patient_type,orders.contact_no,r.uhid as p_uhid,orders.patient_admit_type,doctor.name as curnt_doctor,order_wallet.id as wallet_invoice_id,order_wallet.outstandingAmount,orders.resale_id,orders.last_contact,patient_invoices.patient_id,patient_invoices.patient_type as patient_type_invoice,patient.patient_opd_id,opdoctor.name as opd_doctor,franchise.name as franchise_name,patient_discount.discount_remark as patient_discount_remark,patient_wallet_package.type as package_name');
        $this->db->join('branch as b', 'b.id=orders.branch_id', 'LEFT');
		$this->db->join('patient_payment as pp', 'pp.order_id = orders.id', 'LEFT');
		$this->db->join('registration as r', 'r.uhid = orders.patient_uhid', 'LEFT');
		$this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
		$this->db->join('patient_wallet_invoices as order_wallet', 'order_wallet.order_id = orders.id', 'LEFT');
		$this->db->join('patient_wallet', 'patient_wallet.id = order_wallet.patient_wallet_id', 'LEFT');
		$this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'LEFT');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
		$this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
		$this->db->join('patient_medicine', 'patient_medicine.invoice_id = patient_invoices.id', 'LEFT');
	    $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
	    $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
	    $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');

		if( isset($params['allbranch']) ){
			$this->db->where_in('orders.branch_id', $params['allbranch']);
		}elseif($branchId){
			$this->db->where('orders.branch_id', $branchId);
		}

		if(!empty($params['uhid'])){
		$this->db->where('orders.patient_uhid',$params['uhid']);
		}
		 if(!empty($params['contact_no'])){
		$this->db->where('orders.contact_no',$params['contact_no']);
		}
		 if($params['report_date']=='today'){
		 $this->db->where('orders.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
		 $this->db->where('orders.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
		 $this->db->where('orders.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
		 $this->db->where('orders.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('orders.created_at <=', $params['end_date']." 23:59:59");
		}

		$this->db->where('orders.order_type','retail');
		$this->db->group_start();
        $this->db->where('orders.delivery_status','delivered');
        $this->db->or_where('orders.delivery_status','pending');
        $this->db->or_where('orders.delivery_status','new');
        $this->db->group_end();
		$this->db->order_by('orders.id', 'desc');
	    $result = $this->db->get('orders')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	function getDoctorRequestDetails($params, $confirmed_type = '') {
		$loginId   = $this->session->userdata('id');
		$userGroup = $this->session->userdata('group_id');
		$added_by  = $params['added_by'] ?? '';
		$branch_id = $params['branch_id'] ?? '';

		$this->db->select('
			user_leads.*, doctor.name, doctor.emp_id, doctor.phone as doctornumber,
			doctor.manager_id as field_manager_id, branch.name as clinicName,
			DATE_FORMAT(registration.created_at,"%Y-%m-%d") as registration_date,
			doctor.bank_name, doctor.account_number, doctor.ifsc_code,
			registration.contact_number as patient_contact_no,
			doctor_referral_amount_list.uhid as referral_uhid,
			doctor_referral_amount_list.patient_name as referral_patient_name,
			doctor_referral_amount_list.advance_amount,
			doctor_referral_amount_list.advance_amount_status,
			doctor_referral_amount_list.pending_amount,
			doctor_referral_amount_list.status as pending_amount_status,
			appointment.patient_id as appointment_patient_id,
			patient.patient_id as pt_patient_id,
			patient.type as pt_patient_type,
			confirm_branch.name as confirm_branch_name,
			SUM(patient_payment.price) as total_amount,
			patient_payment.patient_type as payment_patient_type
		');

		$this->db->from('user_leads');
		$this->db->join('doctor','doctor.id = user_leads.added_by','LEFT');
		$this->db->join('registration','registration.uhid = user_leads.uhid','LEFT');
		if ($confirmed_type === 'confirmed') {
			$this->db->join('branch','branch.id = registration.branch_id','LEFT');
		} else {
			$this->db->join('branch','branch.id = user_leads.branch_id','LEFT');
		}

		$this->db->join('doctor_referral_amount_list','doctor_referral_amount_list.uhid = registration.uhid','LEFT');
		$this->db->join('patient_payment','patient_payment.uhid = user_leads.uhid','LEFT');
		$this->db->join('appointment','appointment.uhid = user_leads.uhid AND appointment.status = "active"','LEFT');
		$this->db->join('patient','patient.uhid = user_leads.uhid','LEFT');
		$this->db->join('branch as confirm_branch','confirm_branch.id = user_leads.confirm_branch_id','LEFT');

		$this->db->where('user_leads.added_by_doctor_or_champ','doctor');

		if ($branch_id) {
			$this->db->where('branch.id', $branch_id);
		}

		if ($added_by) {
			$this->db->where('user_leads.added_by', $added_by);
		} else if ($params['report_date'] == 'today') {
			$this->db->where('user_leads.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('user_leads.created_at <=', date('Y-m-d')." 23:59:59");
		} else if ($params['report_date'] == 'yesterday') {
			$this->db->where('user_leads.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('user_leads.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		} else {
			$this->db->where('user_leads.created_at >=', $params['start_date']." 00:00:00");
			$this->db->where('user_leads.created_at <=', $params['end_date']." 23:59:59");
		}

		if ($userGroup == 3) {
			$this->db->where('user_leads.manager_id', $loginId);
		}

		if ($confirmed_type === 'confirmed') {
			$this->db->where('user_leads.status', 'confirmed');
			$this->db->group_by('user_leads.uhid');
		} else {
			$this->db->group_by('user_leads.id');
		}

		$this->db->order_by('user_leads.created_at', 'ASC');
		$data = $this->db->get()->result_array();
		pre($data);die;

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code ['.$db_error['code'].'] Error: '.$db_error['message'];
			exit;
		}

		return $data;
	}
	//invoice based report
	public function get_tpa_invoice_based_report($params){
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
		}
		$this->db->select('pn.created,pn.id as invoice,pn.patient_name,pn.branch_id,pn.patient_id,pn.amount_with_tax,pn.payment_type as pn_invoice_type,pn.order_id as pn_order_id,r.patient_type,r.scheme_type,branch.name as branch_name,doctor.name as doctor_name,pn.company_initials as js,pn.month as mnth,pn.year as yr,pn.serial_no as serialNo,pn.uhid,pn.payment_type');
		$this->db->from('patient_invoices as pn');
		$this->db->join('registration as r','r.uhid=pn.uhid','LEFT');
		$this->db->join('branch','branch.id=pn.branch_id','LEFT');
		$this->db->join('doctor ','doctor.id = r.doctor_id','LEFT');
		if( isset($params['allbranch']) ){
			$this->db->where_in('pn.branch_id', $params['allbranch']);
		}elseif($branchId){
			$this->db->where('pn.branch_id', $branchId);
		}
		$this->db->where('pn.order_id IS NULL', null, false);
		$this->db->where_in('r.patient_type', ['TPA (Private Insurance)', 'TPA']);
		if(!empty($params['uhid'])){
			$this->db->where('pn.uhid',$params['uhid']);
			}
		if($params['report_date']=='today'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d')." 23:59:59");
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		}else{
			$this->db->where('`pn`.`created` >=', $params['start_date']." 00:00:00");
			$this->db->where('`pn`.`created` <=', $params['end_date']." 23:59:59");
		}

		$this->db->where('pn.status','active');
		$data = $this->db->get()->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}
	//product wise invoice report
    public function get_tpa_product_wise_invoice_report($params)
	{
		$branchId = $params['branch_id'] ?? null;
		$uhid = $params['uhid'] ?? null;

		// avoid truncated GROUP_CONCAT results
		$this->db->query("SET SESSION group_concat_max_len = 1000000");

		$select = "pn.created,
				pn.id as invoice,
				pn.patient_name,
				pn.branch_id,
				pn.patient_id,
				pn.amount_with_tax,
				pn.payment_type as pn_invoice_type,
				pn.order_id as pn_order_id,
				r.patient_type,
				r.scheme_type,
				branch.name as branch_name,
				doctor.name as doctor_name,
				pn.company_initials as js,
				pn.month as mnth,
				pn.year as yr,
				pn.serial_no as serialNo,
				pn.uhid,
				/* medicines as concatenated triples: name::qty::price */
				GROUP_CONCAT(DISTINCT CONCAT_WS('::', tmd.medicine_name, tmd.quantity, tmd.final_price) ORDER BY tmd.id SEPARATOR '||#||') AS medicines,
				/* lab tests as name::fee */
				GROUP_CONCAT(DISTINCT CONCAT_WS('::', lt.test_name, lt.test_fee) ORDER BY lt.id SEPARATOR '||#||') AS lab_tests,
				/* therapies as name::price::prodcode::category */
				GROUP_CONCAT(DISTINCT CONCAT_WS('::', pt.therapy_name, pt.therapy_price, pt.prodcode, pt.therapy_category) ORDER BY pt.id SEPARATOR '||#||') AS therapies";

		$this->db->select($select, false);
		$this->db->from('patient_invoices as pn');
		$this->db->join('registration as r','r.uhid=pn.uhid','LEFT');
		$this->db->join('branch','branch.id=pn.branch_id','LEFT');
		$this->db->join('doctor','doctor.id = r.doctor_id','LEFT');
		$this->db->join('tpa_invoice_medicine as tmd','tmd.invoice_id = pn.id','LEFT');
		$this->db->join('patient_lab_tests as plt','plt.invoice_id = pn.id','LEFT');
		$this->db->join('lab_tests as lt','lt.id = plt.test_id','LEFT');
		$this->db->join('patient_therapy pt','pt.invoice_id = pn.id','LEFT');

		if (isset($params['allbranch'])) {
			$this->db->where_in('pn.branch_id', $params['allbranch']);
		} elseif (!empty($branchId)) {
			$this->db->where('pn.branch_id', $branchId);
		}

		$this->db->where('pn.order_id IS NULL', null, false);
		$this->db->where_in('r.patient_type', ['TPA (Private Insurance)', 'TPA']);

		if(!empty($uhid)){
			$this->db->where('pn.uhid', $uhid);
		}

		// date filters (keep your existing logic)
		if(!empty($params['report_date']) && $params['report_date'] == 'today'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d')." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d')." 23:59:59");
		} elseif(!empty($params['report_date']) && $params['report_date'] == 'yesterday'){
			$this->db->where('`pn`.`created` >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
			$this->db->where('`pn`.`created` <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
		} else {
			if (!empty($params['start_date'])) {
				$this->db->where('`pn`.`created` >=', $params['start_date']." 00:00:00");
			}
			if (!empty($params['end_date'])) {
				$this->db->where('`pn`.`created` <=', $params['end_date']." 23:59:59");
			}
		}

		$this->db->where('pn.status','active');
		// group by invoice to aggregate medicines/tests/therapies
		$this->db->group_by('pn.id');

		$data = $this->db->get()->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}
		//invoice based report
	public function get_tpa_opd_patient_report($params){
		if($params){
			$branchId = $params['branch_id'];
			$uhid = $params['uhid'];
		}
		$this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status,patient.id as patientIpd,patient_discharge.id as discharged');
		//$this->db->from('appointment');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT'); 	
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT'); 
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT'); 	
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=appointment.id', 'LEFT');	
		$this->db->join('patient', 'patient.patient_id=appointment.patient_id', 'LEFT');
		$this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id', 'left');


		if( isset($params['allbranch']) ){
			$this->db->where_in('appointment.branch_id', $params['allbranch']);
		}elseif($branchId){
			$this->db->where('appointment.branch_id', $branchId);
		}
		$this->db->where_in('appointment.patient_panel', ['TPA (Private Insurance)', 'TPA']);
		$this->db->where_in('registration.patient_type',['TPA','TPA (Private Insurance)']);
		if(!empty($params['uhid'])){
			$this->db->where('appointment.uhid',$params['uhid']);
			}
		if($params['report_date']=='today'){
			$this->db->where('appointment.date_app >=', date('Y-m-d'));
			$this->db->where('appointment.date_app <=', date('Y-m-d'));
		}elseif($params['report_date']=='yesterday'){
			$this->db->where('appointment.date_app >=', date('Y-m-d', strtotime("yesterday")));
			$this->db->where('appointment.date_app <=', date('Y-m-d', strtotime("yesterday")));
		}else{
			$this->db->where('appointment.date_app >=', $params['start_date']);
			$this->db->where('appointment.date_app <=', $params['end_date']);
		}

		$data = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code ['.$db_error['code'] .'] Error: '.$db_error['message'];
			exit;
		}
		return $data;
	}

    

}
