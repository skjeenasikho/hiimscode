<?php

/**
 * Author: Amirul Momenin
 * Desc:therapy Model
 */
class Therapy_model extends CI_Model
{
	protected $therapy = 'therapy';

    function __construct(){
        parent::__construct();
    }

    /** Get therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_therapy($id){
        $result = $this->db->get_where('therapy',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all therapy
	 *
     */
    function get_all_therapy(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('therapy')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit therapy
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_therapy(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('therapy')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Count therapy rows
	 *
     */
	function get_count_therapy(){
	   $branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
       $result = $this->db->from("therapy")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new therapy
	 *@param $params - data set to add record
	 *
     */
    function add_therapy($params){
        $this->db->insert('therapy',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_therapy($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('therapy',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	 /** function to get patient extra therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_extra_therapy($id){
        $this->db->select('count(*) as total, patient_therapy.*');
		//$this->db->select(*);
		$this->db->where('patient_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', NULL);
		$this->db->group_by('therapy_id');
        $result = $this->db->get('patient_therapy')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_therapy_byid($id){
	    $result = $this->db->get_where('patient_therapy',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit medicine
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_dashboard_patient_therapy(){
		$branchId=$this->session->userdata('login_branch');
		$loginId=$this->session->userdata('id');
		$this->db->select('patient_services.*, appointment.patient_id as apt_id,appointment.branch_id as apt_branch,patient.patient_id as pt_id,patient.branch_id as pt_branch');
		$this->db->join('appointment', 'appointment.id=patient_services.patient_id', 'left');
		$this->db->join('patient', 'patient.id=patient_services.patient_id', 'left');
		$this->db->where('patient_services.status', 'pending');
		$this->db->where('patient_services.therapist_id', $loginId);
		$this->db->where('patient_services.created_at <=', date('Y-m-d').' 23:59:59');
		$this->db->group_start();
        $this->db->where('appointment.status', 'active');
		$this->db->or_where('patient.status', 'active');
		$this->db->group_end();
		if($branchId>0){
		  $this->db->group_start();
		  $this->db->where('appointment.branch_id', $branchId);
          $this->db->or_where('patient.branch_id', $branchId);
          $this->db->group_end();
		}
		$this->db->order_by('patient_services.created_at', 'DESC');
        $this->db->group_by('patient_services.patient_id');
		$result = $this->db->get('patient_services')->result_array();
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
    }

	    /** function to delete patient therapy
	 *@param $id - primary key to delete record
	 *
     */
    function patient_therapy_delete($id){
        $status = $this->db->delete('patient_therapy',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	  /** function to add new naturopathy staff sheet
	 *@param $params - data set to add record
	 *
     */
    function add_patient_naturopathy_staff_sheet($params){
        $this->db->insert('naturopathy_staff_sheet',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }


	 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_naturopathy_therapy_detail($id){
		$this->db->select('patient_therapy.*, registration.uhid,registration.patient as patient_name,beds.bed_number,staffSheet.id as sheet_id,staffSheet.weight_before,staffSheet.bp_before,staffSheet.pulse_before,staffSheet.weight_after,staffSheet.bp_after,staffSheet.pulse_after,staffSheet.swelling,staffSheet.water_intake,staffSheet.urine_output,staffSheet.therapy_timing,staffSheet.total_hour_minute,staffSheet.remark ');
		$this->db->join('patient', 'patient.id=patient_therapy.patient_id', 'left');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->join('patient_room', 'patient_room.patient_id=patient_therapy.patient_id', 'left');
		$this->db->join('beds', 'beds.id=patient_room.bed_number', 'left');
		$this->db->join('naturopathy_staff_sheet as staffSheet', 'staffSheet.patient_therapy_id=patient_therapy.id', 'left');
		$this->db->where('patient_therapy.id', $id);
		$this->db->order_by('patient_therapy.id', 'desc');
	    $result = $this->db->get('patient_therapy')->row_array();
		//print_r($result);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function count_naturopathy($id){
		$this->db->where('patient_therapy_id', $id);
	    $result = $this->db->from('naturopathy_staff_sheet')->count_all_results();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	    /** function to update naturopathy staff sheet
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_naturopathy_staff_sheet($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('naturopathy_staff_sheet',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_all_naturopathy_staff_sheet($patient_id){
		$this->db->select('registration.uhid,registration.patient as patient_name,naturopathy_staff_sheet.therapy_name,naturopathy_staff_sheet.bed_number,naturopathy_staff_sheet.swelling,naturopathy_staff_sheet.weight_before,naturopathy_staff_sheet.weight_after,naturopathy_staff_sheet.bp_before,naturopathy_staff_sheet.bp_after,naturopathy_staff_sheet.pulse_before,naturopathy_staff_sheet.pulse_after,naturopathy_staff_sheet.water_intake,naturopathy_staff_sheet.urine_output,naturopathy_staff_sheet.therapy_timing,naturopathy_staff_sheet.total_hour_minute,naturopathy_staff_sheet.remark,naturopathy_staff_sheet.created_at');
		$this->db->join('patient', 'patient.id=naturopathy_staff_sheet.patient_id', 'left');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->where('naturopathy_staff_sheet.patient_id', $patient_id);
		$this->db->order_by('naturopathy_staff_sheet.id', 'desc');
	    $result = $this->db->get('naturopathy_staff_sheet')->result_array();
		//print_r($result);
		//die();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

  function get_pateint_therapy_for_feedback($patient_id,$therapy_id){
	    $this->db->select('patient_therapy.id,patient_therapy.therapy_name,registration.uhid,registration.patient as patient_name, registration.contact_number');
		$this->db->join('patient', 'patient.id=patient_therapy.patient_id', 'left');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->where('patient_therapy.id', $therapy_id);
		$this->db->where('patient_therapy.patient_id', $patient_id);
		$this->db->order_by('patient_therapy.id', 'desc');
	    $result = $this->db->get('patient_therapy')->row_array();
		//print_r($result);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	  function get_opd_pateint_therapy_for_feedback($patient_id,$therapy_id){
	    $this->db->select('patient_therapy.id,patient_therapy.therapy_name,registration.uhid,registration.patient as patient_name, registration.contact_number');
		$this->db->join('appointment', 'appointment.id=patient_therapy.patient_id', 'left');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		$this->db->where('patient_therapy.id', $therapy_id);
		$this->db->where('patient_therapy.patient_id', $patient_id);
		$this->db->order_by('patient_therapy.id', 'desc');
	    $result = $this->db->get('patient_therapy')->row_array();
		//print_r($result);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_opd_patient_therapy($id){
        $this->db->select('count(*) as total, patient_therapy.*');
		$this->db->where('patient_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('patient_type', 'opd');
		$this->db->where('invoice_id', NULL);
		$this->db->group_by('therapy_id');
        $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

			 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_opd_patient_total_therapy($id){
        $this->db->select('id,patient_id');
		$this->db->where('patient_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('patient_type', 'opd');
		$this->db->where('invoice_id', NULL);
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** function to get opd patient therapy invoice update
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
	function update_opd_patient_threrapy_invoice($therapyUpdate){
		 $this->db->where('id',$therapyUpdate['pt_id']);
		 $this->db->where('patient_id',$therapyUpdate['patient_id']);
		 $this->db->where('patient_type','opd');
		 $params=array('invoice_id'=>$therapyUpdate['invoice_id']);
		 $status = $this->db->update('patient_therapy',$params);
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	    /** function to update patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_therapy($id,$params){
        $this->db->where('id',$id);
		$status = $this->db->update('patient_therapy',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

			 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_therapy_by_invoice_id($id){
        $this->db->select('count(*) as total, patient_therapy.*,patient_invoices.created as invoice_date,patient_invoices.serial_no');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_therapy.invoice_id', 'left');
		$this->db->where('patient_therapy.invoice_id', $id);
	    $this->db->where('patient_therapy.therapy_type', 'paid');
		$this->db->where('patient_therapy.status', 'completed');
		$this->db->group_by('patient_therapy.therapy_id');
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

					 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_service_by_invoice_id($id){
        $this->db->select('count(*) as total, patient_services.*,service_id as therapy_id, service_name as therapy_name, service_price as therapy_price, service_date as therapy_date,patient_invoices.created as invoice_date,patient_invoices.serial_no');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_services.invoice_id', 'left');
		$this->db->where('patient_services.invoice_id', $id);
	 	$this->db->where('patient_services.status', 'completed');
		$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_therapy_list_by_invoice_id($id){
        $this->db->where('invoice_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

			/** function to get patient service list by invoice id
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_service_list_by_invoice_id($id){
		$this->db->select('*, service_id as therapy_id, service_name as therapy_name, service_price as therapy_price, service_date as therapy_date');
        $this->db->where('invoice_id', $id);
	    $this->db->where('status', 'completed');
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** function to get patient extra therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_extra_therapy_list($id){
        $this->db->select('id');
		//$this->db->select(*);
		$this->db->where('patient_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', NULL);
	    $result = $this->db->get('patient_therapy')->result_array();
        //echo $this->db->last_query();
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
    function get_today_therapy_list($getSelectedDate,$getBranch){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();

		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_therapy.*,patient_therapy.patient_type as patient_services_patient_type,doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	    $this->db->join('doctor', 'doctor.id=patient_therapy.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_therapy.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_therapy.branch_id', 'LEFT');
		if(!empty($getBranch)) {
			$this->db->where_in('patient_therapy.branch_id',$getBranch);
		} else {
			$this->db->where_in('patient_therapy.branch_id',$branchIds);
		}
        $this->db->where('patient_therapy.patient_type !=','ipd');
		$this->db->where('registration.patient_type !=','NORMAL');
        if($getSelectedDate != "") {
					$this->db->where('patient_therapy.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_therapy.created_at <=', $getSelectedDate." 23:59:59");
		} else {
					$this->db->where('patient_therapy.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_therapy.created_at <=', date('Y-m-d')." 23:59:59");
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

	/** function to get patient current day therapy list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_today_service_therapy_list($getSelectedDate,$getBranch){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_services.*,patient_services.patient_type as patient_services_patient_type, patient_services.service_name as therapy_name, patient_services.service_subcategory as therapy_category,patient_services.service_date as therapy_date, doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	    $this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_services.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'LEFT');
		if(!empty($getBranch)) {
			$this->db->where_in('patient_services.branch_id',$getBranch);
		} else {
			$this->db->where_in('patient_services.branch_id',$branchIds);
		}
		// $this->db->where_in('registration.branch_id',$branchIds);
		$this->db->where('patient_services.patient_type !=','ipd');
		$this->db->where('patient_services.service_category','SERVICE');
		$this->db->where('registration.patient_type !=','NORMAL');
		if($getSelectedDate != "") {
			$this->db->where('patient_services.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_services.created_at <=', $getSelectedDate." 23:59:59");
		} else {
			$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
		}

		//$this->db->group_by('patient_services.service_name, patient_services.uhid');
	    $result = $this->db->get('patient_services')->result_array();
			// return print_r($this->db->last_query());
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get service by id
	 *@param $id - primary key to get record
	 *
     */
    function get_service($id){
        $result = $this->db->get_where('services',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	  function get_pateint_service_for_feedback($patient_id,$service_id){
	    $this->db->select('patient_services.id,patient_services.service_name,registration.uhid,registration.patient as patient_name, registration.contact_number');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'left');
		$this->db->where('patient_services.id', $service_id);
		$this->db->where('patient_services.patient_id', $patient_id);
		$this->db->order_by('patient_services.id', 'desc');
	    $result = $this->db->get('patient_services')->row_array();
		//print_r($result);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

			 /** Get patient services by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_service_byid($id){
	    $result = $this->db->get_where('patient_services',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get all therapy Services
	 *
     */
    function get_all_therapy_services(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->where('category !=', 'CONSULTANCY');
		$this->db->where('is_active', 'Y');
		$this->db->where('is_product_mapped', 'Y');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get all therapy Services
	 *
     */
    function get_all_consultancy_services(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->where('branch_id', $branchId);
		$this->db->where('category', 'CONSULTANCY');
		$this->db->where_in('price', [300,500]);
		$this->db->where('is_active', 'Y');
		$this->db->where('is_product_mapped', 'Y');
		$this->db->where('is_billing', 'N');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		    /** Get all therapy Services
	 *
     */
    function get_all_services_list(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->where('branch_id', $branchId);
		// therapy_billing
		// $this->db->where('custom_pricing', 0);
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		    /** function to delete patient therapy
	 *@param $id - primary key to delete record
	 *
     */
    function patient_service_delete($id){
        $status = $this->db->delete('patient_services',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

			 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_opd_patient_service_list($id){
        $this->db->select('count(*) as total, patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** function to update patient service
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patietn_service_order($params){
        $this->db->where('patient_id',$params['patient_id']);
		$this->db->where('product_id',$params['product_id']);
		$this->db->where('status','completed');
		$this->db->where('invoice_id', NULL);
		$this->db->where('order_id', NULL);
		$updParams=array("invoice_id" => $params['invoice_id'],"order_id" => $params['order_id']);
        $status = $this->db->update('patient_services',$updParams);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function update_patient_service_therapy(array $params) {
		$this->db->where('patient_id', $params['patient_id']);
		$this->db->where('track', 1);
		$this->db->where('added_to_bill', 1);
		$this->db->where('is_deleted', 0);
		$this->db->where('status' ,'completed');
		$this->db->where('invoice_id', NULL);
		$this->db->where('order_id', NULL);

		$updParams = array("invoice_id" => $params['invoice_id'], "order_id" => $params['order_id']);
        $status = $this->db->update('patient_services',$updParams);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function get_service_category_list($branch_id){
		$this->db->select('category,sub_category');
		$this->db->where('branch_id', $branch_id);
		$this->db->group_by('category');
	    $result = $this->db->get('services')->result_array();
	 	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	 /** function to get opd patient Service single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_opd_patient_service_single_list($id){
        $this->db->select('patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
        $this->db->group_start();
	    $this->db->where('patient_services.status', 'completed');
		$this->db->or_where('patient_services.status', 'pending');
		$this->db->group_end();
		$this->db->where('patient_services.patient_type', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 /** function to get opd patient Service single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_service_single_list($id){
        $this->db->select('patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
	     $this->db->group_start();
	    $this->db->where('patient_services.status', 'completed');
		$this->db->or_where('patient_services.status', 'pending');
		$this->db->group_end();
		// if(in_array(getBranch(), THERAPY_BRANCH)) {
		// if(!in_array(getBranch(), [254])) {

			// therapy_billing
			$this->db->where('patient_services.track', 0);
			// $this->db->group_start();
	
			// 	// Daycare: both track 0 and 1
			// 	$this->db->where('patient_services.patient_type', 'day_care');
	
			// 	// OR IPD: only track 0
			// 	$this->db->or_group_start();
			// 		$this->db->where('patient_services.patient_type', 'ipd');
			// 		$this->db->where('patient_services.track', 0);
			// 	$this->db->group_end();
	
			// $this->db->group_end();
		// }
		
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_patient_service_track_list($id) {
        $this->db->select('ps.id, ps.service_name, ps.service_subcategory, ps.service_price, ps.status, ps.created_at, users.name as therapist_name, ps.added_to_bill');
		$this->db->join('services', 'services.id = ps.service_id', 'left');
		$this->db->join('users', 'users.id = ps.therapist_id', 'left');
		$this->db->where('ps.patient_id', $id);
	     $this->db->group_start();
	    $this->db->where('ps.status', 'completed');
		$this->db->or_where('ps.status', 'pending');
		$this->db->group_end();
		// therapy_billing
		$this->db->where('ps.track', 1);
		$this->db->where('ps.is_deleted', 0);

		$this->db->group_start();
		$this->db->where('ps.patient_type', 'ipd');
		$this->db->or_where('ps.patient_type', 'day_care');
		$this->db->group_end();
		$this->db->where('ps.invoice_id', NULL);
	    $result = $this->db->get('patient_services ps')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


				 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_service_list_23_01_2026($id){
        $this->db->select('count(*) as total, patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_patient_service_list($id)
	{
		$this->db->select('COUNT(patient_services.id) AS total,patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id = patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
		$this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id IS NULL', null, false);
		// if(in_array(getBranch(), THERAPY_BRANCH)) {

			// therapy_billing
			$this->db->where('patient_services.track', 0);
			// $this->db->group_start();
	
			// 	// Daycare: both track 0 and 1
			// 	$this->db->where('patient_services.patient_type', 'day_care');
	
			// 	// OR IPD: only track 0
			// 	$this->db->or_group_start();
			// 		$this->db->where('patient_services.patient_type', 'ipd');
			// 		$this->db->where('patient_services.track', 0);
			// 	$this->db->group_end();
	
			// $this->db->group_end();
		// }

		$this->db->group_by([
			'patient_services.service_id',
			'patient_services.service_price'
		]);

		$result =  $this->db->get('patient_services')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** Get all therapy branch wise
	 *
     */
    function get_all_branch_therapy($branchId){
		$this->db->where('branch_id', $branchId);
		$this->db->where('status', 'active');
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('therapy')->result_array();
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
	function get_today_therapy_list_for_reception($getSelectedDate){
		$UserID=$this->session->userdata('id');
		$branchId=$this->session->userdata('login_branch');
		// $this->db->where('user_id',$UserID);
	  //   $getUserBranch = $this->db->get('user_branch_access')->row_array();
		// $branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_therapy.*,patient_therapy.patient_type as patient_services_patient_type, doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
		$this->db->join('doctor', 'doctor.id=patient_therapy.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_therapy.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'LEFT');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->where('registration.branch_id',$branchId);
		if($getSelectedDate != "") {
					$this->db->where('patient_therapy.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_therapy.created_at <=', $getSelectedDate." 23:59:59");
		} else {
					$this->db->where('patient_therapy.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_therapy.created_at <=', date('Y-m-d')." 23:59:59");
		}

		$result = $this->db->get('patient_therapy')->result_array();
			//print_r($this->db->last_query());
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

 /** function to get patient current day therapy list for reception
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	function get_today_service_therapy_list_for_reception($getSelectedDate){
		$UserID=$this->session->userdata('id');
		$branchId=$this->session->userdata('login_branch');
		// $this->db->where('user_id',$UserID);
	  // $getUserBranch = $this->db->get('user_branch_access')->row_array();
		// $branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_services.*,patient_services.patient_type as patient_services_patient_type, patient_services.service_name as therapy_name, patient_services.service_subcategory as therapy_category,patient_services.service_date as therapy_date, doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
		$this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_services.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
		$this->db->where('registration.branch_id',$branchId);
		if($getSelectedDate != "") {
					$this->db->where('patient_services.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_services.created_at <=', $getSelectedDate." 23:59:59");
		} else {
					$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
		}

		//$this->db->group_by('patient_services.service_name, patient_services.uhid');
		$result = $this->db->get('patient_services')->result_array();
			 //print_r($this->db->last_query());
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


		/** Get dashboard patient therapy notification
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
		 */
		function get_dashboard_patient_therapy_notification(){
			$branchId=$this->session->userdata('login_branch');
			$loginId=$this->session->userdata('id');
			$this->db->select('patient_services.*, appointment.patient_id as apt_id,appointment.branch_id as apt_branch,patient.patient_id as pt_id,patient.branch_id as pt_branch');
			$this->db->join('appointment', 'appointment.id=patient_services.patient_id', 'left');
			$this->db->join('patient', 'patient.id=patient_services.patient_id', 'left');
			$this->db->where('patient_services.status', 'pending');
			$this->db->where('patient_services.therapist_id', $loginId);
			// $this->db->where('patient_services.created_at <=', date('Y-m-d').' 23:59:59');
			$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
			$this->db->group_start();
					$this->db->where('appointment.status', 'active');
			$this->db->or_where('patient.status', 'active');
			$this->db->group_end();
			if($branchId>0){
					$this->db->group_start();
					$this->db->where('appointment.branch_id', $branchId);
					$this->db->or_where('patient.branch_id', $branchId);
					$this->db->group_end();
			}
			$this->db->order_by('patient_services.created_at', 'DESC');
					$this->db->group_by('patient_services.patient_id');
			$result = $this->db->get('patient_services')->result_array();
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
		}


	/** Add patient therapy prescribed
	 *@param $id - primary key to get record
	 *
     */
   function add_therapy_prescribed($params){
	   $this->db->insert('patient_therapy_prescription',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }


	 /** Add patient therapy prescribed
	 *@param $id - primary key to get record
	 *
     */
   function add_therapy_prescribed_details($params){
	   $this->db->insert('therapy_prescription_detail',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	 /** get patient therapy prescribed
	 *@param $id - primary key to get record
	 *
     */
   function get_therapy_prescribed($id,$uhid){
	  $result = $this->db->get_where('patient_therapy_prescription',array('patient_id'=>$id,'uhid'=>$uhid))->row_array();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

    }
		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_therapy_prescription_detail($id,$uhid){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('therapy_prescription_detail',array('patient_id'=>$id,'uhid'=>$uhid))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_therapy_prescription_detail_byid($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('therapy_prescription_detail',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function delete_therapy_prescription_detail_byid($id){
		$status = $this->db->delete('therapy_prescription_detail',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function delete_prescribed_patient_therapy($patientID,$therapyID){
		$status = $this->db->delete('patient_therapy',array('patient_id'=>$patientID,'therapy_id'=>$therapyID));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_therapy_prescription_byid($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_therapy_prescription',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }



   function update_therapy_prescription_byid($id,$params){
	 $this->db->where('id',$id);
        $status = $this->db->update('patient_therapy_prescription',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
   }

   /** Add patient therapy prescribed
	 *@param $id - primary key to get record
	 *
     */
   function add_therapy_to_planner($params){
	   $this->db->insert('patient_therapy_planner',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_therapy_planner_detail($id,$uhid,$day){
		$this->db->order_by('id', 'asc');
        $result = $this->db->get_where('patient_therapy_planner',array('patient_id'=>$id,'uhid'=>$uhid,'day_number'=>$day))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function update_therapy_to_planner($palnnerID,$plannerParams){
		$this->db->where('id',$palnnerID);
        $status = $this->db->update('patient_therapy_planner',$plannerParams);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	/** Get patient therapy planner details by uhid
	 *@param $id - primary key to get record
	 *
     */
    	function get_patient_therapy_planner_detail($uhid){
		$this->db->select('patient_therapy_prescription.prescribed_days,patient_therapy_planner.*');
		$this->db->join('patient_therapy_planner', 'patient_therapy_planner.uhid=patient_therapy_prescription.uhid', 'LEFT');
		$this->db->where('patient_therapy_prescription.uhid',$uhid);
		$this->db->order_by('patient_therapy_prescription.id', 'DESC');
		 $this->db->limit(1);
        $result = $this->db->get('patient_therapy_prescription')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_patient_draft_service_list($id){
        $this->db->select('count(*) as total, patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.state as patient_state,registration.contact_number,registration.pin_code as patient_pin_code');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->join('patient', 'patient.id=patient_services.patient_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->row_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_patient_service_list_draft($id){
        $this->db->select(' patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		//$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_patient_draft_medicine_list($id){
			$this->db->select('count(*) as total, patient_medicine.*,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.state as patient_state,registration.contact_number,registration.pin_code as patient_pin_code,patient_medicine.dosage,patient_medicine.frequency,patient_medicine.days');
			$this->db->join('patient', 'patient.id=patient_medicine.patient_id', 'LEFT');
			$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
			$this->db->join('registration', 'registration.uhid=patient.uhid', 'LEFT');
			$this->db->where('patient_medicine.patient_id', $id);
				$this->db->where('patient_medicine.status', 'completed');
			$this->db->where('patient_medicine.patient_type !=', 'opd');
			$this->db->where('patient_medicine.invoice_id', NULL);
			$this->db->group_by('patient_medicine.medicine_id');
					$result = $this->db->get('patient_medicine')->row_array();
			//echo $this->db->last_query();
				$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
    }

    function get_patient_medicine_list_draft($id){
        $this->db->select('patient_medicine.*');
		$this->db->where('patient_id', $id);
	    $this->db->where('status', 'completed');
		$this->db->where('patient_type !=', 'opd');
		$this->db->where('invoice_id', NULL);
		//$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_medicine')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /* for Opd draft */
    function get_opd_draft_service_list($id){
        $this->db->select('count(*) as total, patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.state as patient_state,registration.contact_number,registration.pin_code as patient_pin_code');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->join('appointment', 'appointment.id=patient_services.patient_id', 'LEFT');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->row_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_opd_service_list_draft($id){
        $this->db->select(' patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		//$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_opd_draft_medicine_list($id){
			$this->db->select('count(*) as total, patient_medicine.*,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.state as patient_state,registration.contact_number,registration.pin_code as patient_pin_code,registration.patient,appointment.patient_id,registration.gender,registration.contact_number,registration.email_address,registration.address,patient_medicine.remark,doctor.name,doctor.address as doctor_address,doctor.email,doctor.phone,appointment.uhid,registration.age');
	$this->db->join('appointment', 'appointment.id=patient_medicine.patient_id', 'LEFT');
	$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
	$this->db->join('registration', 'registration.uhid=appointment.uhid', 'LEFT');
	$this->db->join('doctor', 'doctor.id=patient_medicine.doctor_id', 'LEFT');
	$this->db->where('patient_medicine.patient_id', $id);
		$this->db->where('patient_medicine.status', 'completed');
	$this->db->where('patient_medicine.patient_type', 'opd');
	$this->db->where('patient_medicine.invoice_id', NULL);
	$this->db->group_by('patient_medicine.medicine_id');
			$result = $this->db->get('patient_medicine')->row_array();
	// echo $this->db->last_query();
		$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
    }

    function get_opd_medicine_list_draft($id){
        $this->db->select('patient_medicine.*');
		$this->db->where('patient_id', $id);
	    $this->db->where('status', 'completed');
		$this->db->where('patient_type', 'opd');
		$this->db->where('invoice_id', NULL);
        $result = $this->db->get('patient_medicine')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_all_therapyssss($branch_id,$getSelectedDate){
	    $UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_services.*,patient_services.patient_type as patient_services_patient_type, patient_services.service_name as therapy_name, patient_services.service_subcategory as therapy_category,patient_services.service_date as therapy_date, doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	    $this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_services.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'LEFT');
        if($branch_id){
    		$this->db->where('patient_services.branch_id',$branch_id);
        }
		$this->db->where('patient_services.service_category','SERVICE');
		$this->db->group_start();
		$this->db->where('patient_services.service_subcategory','SERVICE');
		$this->db->or_where('patient_services.service_subcategory','Panchakarma');
		$this->db->group_end();
		$this->db->where('patient_services.status','pending'); 
		if($getSelectedDate != "") {
			$this->db->where('patient_services.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_services.created_at <=', $getSelectedDate." 23:59:59");
		} else {
			$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
		}
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	  function updateRow($where,$table,$set){
	   $this->db->where($where)->update($table,$set);
	   $afftectedRows = $this->db->affected_rows();  
	   $db_error = $this->db->error();
	   if (!empty($db_error['code'])){
		   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		   exit;
	   }
	   return $afftectedRows;
  }
  
     /* get patient therapy list of pending billing */
      function get_today_bill_pending_therapy_list($getSelectedDate){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_therapy.*,patient_therapy.patient_type as patient_services_patient_type,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	 	$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_therapy.branch_id', 'LEFT');
        $this->db->where('invoice_id', null);
		$this->db->where_in('patient_therapy.branch_id',$branchIds);
		$this->db->where('patient_therapy.patient_type !=','ipd');
		$this->db->where('registration.patient_type !=','NORMAL');
        if($getSelectedDate != "") {
		  $this->db->where('patient_therapy.created_at >=', $getSelectedDate." 00:00:00");
		  $this->db->where('patient_therapy.created_at <=', $getSelectedDate." 23:59:59");
		} else {
		  $this->db->where('patient_therapy.created_at >=', date('Y-m-d')." 00:00:00");
		  $this->db->where('patient_therapy.created_at <=', date('Y-m-d')." 23:59:59");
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

	/** function to get patient current day therapy list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_today_service_bill_pending_therapy_list($getSelectedDate){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_services.*,patient_services.patient_type as patient_services_patient_type, patient_services.service_name as therapy_name, patient_services.service_subcategory as therapy_category,patient_services.service_date as therapy_date, registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	 	$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'LEFT');
        $this->db->where('order_id', null);
		$this->db->where_in('patient_services.branch_id',$branchIds);
		$this->db->where('patient_services.patient_type !=','ipd');
		$this->db->where('patient_services.service_category','SERVICE');
		$this->db->where('registration.patient_type !=','NORMAL');
		if($getSelectedDate != "") {
			$this->db->where('patient_services.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_services.created_at <=', $getSelectedDate." 23:59:59");
		} else {
			$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
		}
	    $result = $this->db->get('patient_services')->result_array();
			// return print_r($this->db->last_query());
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
	/** function to get patient current IPD therapy list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_today_ipd_therapy_list($getSelectedDate,$getBranch){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();

		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_therapy.*,patient_therapy.patient_type as patient_services_patient_type,doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	    $this->db->join('doctor', 'doctor.id=patient_therapy.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_therapy.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_therapy.branch_id', 'LEFT');
		if(!empty($getBranch)) {
			$this->db->where_in('patient_therapy.branch_id',$getBranch);
		} else {
			$this->db->where_in('patient_therapy.branch_id',$branchIds);
		}
        $this->db->where('patient_therapy.patient_type','ipd');
		$this->db->where('registration.patient_type !=','NORMAL');
        if($getSelectedDate != "") {
					$this->db->where('patient_therapy.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_therapy.created_at <=', $getSelectedDate." 23:59:59");
		} else {
					$this->db->where('patient_therapy.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_therapy.created_at <=', date('Y-m-d')." 23:59:59");
		}
	    $result = $this->db->get('patient_therapy')->result_array();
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
    function get_today_ipd_service_therapy_list($getSelectedDate,$getBranch){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_services.*,patient_services.patient_type as patient_services_patient_type, patient_services.service_name as therapy_name, patient_services.service_subcategory as therapy_category,patient_services.service_date as therapy_date, doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name');
	    $this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_services.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'LEFT');
		if(!empty($getBranch)) {
			$this->db->where_in('patient_services.branch_id',$getBranch);
		} else {
			$this->db->where_in('patient_services.branch_id',$branchIds);
		}
		$this->db->where('patient_services.patient_type','ipd');
		$this->db->where('patient_services.service_category','SERVICE');
		$this->db->where('registration.patient_type !=','NORMAL');
		if($getSelectedDate != "") {
			$this->db->where('patient_services.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_services.created_at <=', $getSelectedDate." 23:59:59");
		} else {
			$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
		}

		//$this->db->group_by('patient_services.service_name, patient_services.uhid');
	    $result = $this->db->get('patient_services')->result_array();
			// return print_r($this->db->last_query());
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		function get_today_therapy_list_merge($getSelectedDate,$getBranch){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();

		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_therapy.*,patient_therapy.patient_type as patient_services_patient_type,doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name, photo, is_aws');
	    $this->db->join('doctor', 'doctor.id=patient_therapy.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_therapy.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_therapy.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_therapy.branch_id', 'LEFT');
		$this->db->join("(SELECT patient_id, created_at, photo, is_aws FROM patient_photo ORDER BY id DESC) as patient_photo", "patient_photo.patient_id = patient_therapy.patient_id", 'left' );
		if(!empty($getBranch)) {
			$this->db->where_in('patient_therapy.branch_id',$getBranch);
		} else {
			$this->db->where_in('patient_therapy.branch_id',$branchIds);
		}
        //$this->db->where('patient_therapy.patient_type !=','ipd');
		$this->db->where('registration.patient_type !=','NORMAL');
        if($getSelectedDate != "") {
					$this->db->where('patient_therapy.therapy_date >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_therapy.therapy_date <=', $getSelectedDate." 23:59:59");
		} else {
					$this->db->where('patient_therapy.therapy_date >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_therapy.therapy_date <=', date('Y-m-d')." 23:59:59");
		}
	    $result = $this->db->get('patient_therapy')->result_array();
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
    function get_today_service_therapy_list_merge($getSelectedDate,$getBranch){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $getUserBranch = $this->db->get('user_branch_access')->row_array();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->select('patient_services.*,patient_services.patient_type as patient_services_patient_type, patient_services.service_name as therapy_name, patient_services.service_subcategory as therapy_category,patient_services.service_date as therapy_date, doctor.name as doctor_name,users.name as therapist_name,registration.uhid,registration.patient,registration.contact_number,registration.patient_type,branch.id as branch_id,branch.name as branch_name, photo, is_aws');
	    $this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'LEFT');
		$this->db->join('users', 'users.id=patient_services.therapist_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_services.uhid', 'LEFT');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'LEFT');
		$this->db->join("(SELECT patient_id, created_at, photo, is_aws FROM patient_photo ORDER BY id DESC) as patient_photo", "patient_photo.patient_id = patient_services.patient_id", 'left' );
		if(!empty($getBranch)) {
			$this->db->where_in('patient_services.branch_id',$getBranch);
		} else {
			$this->db->where_in('patient_services.branch_id',$branchIds);
		}
		// $this->db->where_in('registration.branch_id',$branchIds);
		//$this->db->where('patient_services.patient_type !=','ipd');
		$this->db->where('patient_services.service_category','SERVICE');
		$this->db->where('registration.patient_type !=','NORMAL');
		if($getSelectedDate != "") {
			$this->db->where('patient_services.created_at >=', $getSelectedDate." 00:00:00");
			$this->db->where('patient_services.created_at <=', $getSelectedDate." 23:59:59");
		} else {
			$this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
			$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
		}

		//$this->db->group_by('patient_services.service_name, patient_services.uhid');
	    $result = $this->db->get('patient_services')->result_array();
			// return print_r($this->db->last_query());
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function draftBilling($where){
		$where = $where + ['order_id' => 0];
		$result = $this->db->where($where)->get('draft_billing')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	    	/** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_billing_service_list($id){
        $branchId=$this->session->userdata('login_branch');
        $this->db->select('count(*) as total, patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		if (in_array($branchId, ServiceBillingBranches)){ 
         $this->db->where('is_billing', 'Y');
        }else{
         $this->db->where('is_billing', 'N');
        }
		$this->db->group_by('patient_services.service_id');
        $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	    		 /** function to get opd patient Service single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_billing_service_single_list($id){
		$branchId=$this->session->userdata('login_branch');
        $this->db->select('patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		if (in_array($branchId, ServiceBillingBranches)){ 
         $this->db->where('is_billing', 'Y');
        }else{
         $this->db->where('is_billing', 'N');
        }
		$this->db->where('patient_services.patient_id', $id);
	     $this->db->group_start();
	    $this->db->where('patient_services.status', 'completed');
		$this->db->or_where('patient_services.status', 'pending');
		$this->db->group_end();
		$this->db->where('patient_services.patient_type !=', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_limit_tpa_therapy() {
		$branchId = $this->session->userdata('login_branch');

		$this->db->select('tpa_therapy.*, therapy.medicine_name as medicine_name_therapy,therapy.product_code as product_code_therapy,therapy.hsn_code as hsn_code_therapy'); // Select required fields, adjust therapy name field if needed
		$this->db->from('tpa_therapy');
		$this->db->join('therapy', 'therapy.id = tpa_therapy.therapy_id', 'left');

		// If branch_id is a field in therapy table
		if ($branchId > 0) {
		//	$this->db->where('therapy.branch_id', $branchId);
		}

		$this->db->order_by('tpa_therapy.id', 'desc');
		$result = $this->db->get()->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	}
	function get_service_tpa_category_list($branch_id){
		$this->db->select('category,medicine_name');
		//$this->db->where('branch_id', $branch_id);
		$this->db->group_by('category');
	    $result = $this->db->get('therapy')->result_array();
	 	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;


	}
				 /** function to get patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_tpa_patient_service_list($id){
        $this->db->select('count(*) as total, patient_therapy.*');
		$this->db->join('therapy', 'therapy.id=patient_therapy.therapy_id', 'left');
		$this->db->where('patient_therapy.patient_id', $id);
	    $this->db->where('patient_therapy.status', 'completed');
		$this->db->where('patient_therapy.patient_type !=', 'opd');
		$this->db->where('patient_therapy.invoice_id', NULL);
		$this->db->group_by('patient_therapy.therapy_id');
        $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_therapy_category_list($branch_id){
		$this->db->select('category');
		$this->db->where('branch_id', $branch_id);
		$this->db->group_by('category');
	    $result = $this->db->get('therapy')->result_array();
	 	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}
				 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_therapy_list($id){
        $this->db->select('count(*) as total, patient_therapy.*');
		$this->db->join('therapy', 'therapy.id=patient_therapy.therapy_id', 'left');
		$this->db->where('patient_therapy.patient_id', $id);
	    $this->db->where('patient_therapy.status', 'completed');
		$this->db->where('patient_therapy.patient_type !=', 'opd');
		$this->db->where('patient_therapy.invoice_id', NULL);
		$this->db->group_by('patient_therapy.therapy_id');
        $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
		 /** function to get patient Therapy single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_therapy_single_list($id){
        $this->db->select('patient_therapy.*');
		$this->db->join('therapy', 'therapy.id=patient_therapy.therapy_id', 'left');
		$this->db->where('patient_therapy.patient_id', $id);
	     $this->db->group_start();
	    $this->db->where('patient_therapy.status', 'completed');
		$this->db->or_where('patient_therapy.status', 'pending');
		$this->db->group_end();
		$this->db->where('patient_therapy.patient_type !=', 'opd');
		$this->db->where('patient_therapy.invoice_id', NULL);
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** Get all therapy
	 *
     */
    function get_all_tpa_therapy(){
		//$branchId=3;
		$this->db->select('id,therapy_id,medicine_name,price,product_code,hsn_code,category,status');
		//$this->db->where('branch_id', $branchId);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('tpa_therapy')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** function to update tpa_therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_tpa_therapy($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('tpa_therapy',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	/** function to add new tpa_therapy
	 *@param $params - data set to add record
	 *
     */
    function add_tpa_therapy($params){
        $this->db->insert('tpa_therapy',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	function get_tpa_therapy($therapy_id) {
		$this->db->select('tpa_therapy.*, therapy.medicine_name as medicine_name_therapy, therapy.product_code as product_code_therapy, therapy.hsn_code as hsn_code_therapy'); // Adjust therapy name field if needed
		$this->db->from('tpa_therapy');
		$this->db->join('therapy', 'therapy.id = tpa_therapy.therapy_id', 'left');
		$this->db->where('tpa_therapy.id', $therapy_id);
		
		$result = $this->db->get()->row_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	}
	/** Get therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_tpa_therapy_id($id){
        $result = $this->db->get_where('tpa_therapy',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function get_tpa_by_product_code($product_code) {
    	return $this->db->get_where('tpa_therapy', ['product_code' => $product_code])
                ->row_array();
	}
	public function is_product_code_unique($product_code, $exclude_id = null) {
		if ($product_code === '' || $product_code === null) return true;
		$this->db->from('tpa_therapy'); // change if your table name differs
		$this->db->where('product_code', $product_code);
		if ($exclude_id) {
			$this->db->where('id !=', (int)$exclude_id);
		}
		return $this->db->count_all_results() === 0;
	}
		 /** function to get patient Therapy single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_attendant_patient_therapy_single_list($id){
        $this->db->select('patient_therapy.*');
		$this->db->join('therapy', 'therapy.id=patient_therapy.therapy_id', 'left');
		$this->db->join('patient_room', 'patient_room.patient_id=patient_therapy.patient_id', 'inner');
		$this->db->where('patient_therapy.patient_id', $id);
	     $this->db->group_start();
	    $this->db->where('patient_therapy.status', 'completed');
		$this->db->or_where('patient_therapy.status', 'pending');
		$this->db->group_end();
		$this->db->where('patient_room.room_attendant_id', NULL);
		$this->db->where('patient_room.status', 'active');
		$this->db->where('patient_therapy.patient_type', 'tpa');
		$this->db->where('patient_therapy.invoice_id', NULL);
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
		 /** function to get patient Therapy single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_attendant_patient_service_single_list($id){
        $this->db->select('patient_attendant_services.*');
		$this->db->join('therapy', 'therapy.id=patient_attendant_services.service_id', 'left');
		$this->db->join('patient_room', 'patient_room.patient_id=patient_attendant_services.patient_id', 'inner');
		$this->db->where('patient_attendant_services.patient_id', $id);
	    $this->db->group_start();
	    $this->db->where('patient_attendant_services.status', 'completed');
		$this->db->or_where('patient_attendant_services.status', 'pending');
		$this->db->group_end();
		//$this->db->where('patient_room.room_attendant_id', NULL);
		//$this->db->where('patient_room.status', 'active');
		$this->db->where('patient_attendant_services.patient_type', 'ipd');
		$this->db->where('patient_attendant_services.invoice_id', NULL);
		$this->db->group_by('patient_attendant_services.id');
		$result = $this->db->get('patient_attendant_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	    /** function to delete patient attendant service
	 *@param $id - primary key to delete record
	 *
     */
    function attendant_patient_service_delete($id){
        $status = $this->db->delete('patient_attendant_services',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_attendant_patient_service_byid($id){
	    $result = $this->db->get_where('patient_attendant_services',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** function to get attendant service
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_attendant_patient_service($id){
        $this->db->select('count(*) as total, patient_attendant_services.*');
		//$this->db->select(*);
		$this->db->where('patient_id', $id);
	    $this->db->where('service_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', NULL);
		$this->db->group_by('service_id');
        $result = $this->db->get('patient_attendant_services')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_attendant_service_by_invoice_id($id){
        $this->db->select('count(*) as total, patient_attendant_services.*,patient_invoices.created as invoice_date,patient_invoices.serial_no');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_attendant_services.invoice_id', 'left');
		$this->db->where('patient_attendant_services.invoice_id', $id);
	    $this->db->where('patient_attendant_services.service_type', 'paid');
		$this->db->where('patient_attendant_services.status', 'completed');
		$this->db->group_by('patient_attendant_services.service_id');
        $result = $this->db->get('patient_attendant_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	   /** function to update patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_attendant_patient_service($id,$params){
        $this->db->where('id',$id);
		$status = $this->db->update('patient_attendant_services',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	/** function to get patient invoice extra therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_invoice_extra_therapy($id){
        $this->db->select('count(*) as total, patient_therapy.*');
		$this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', $id);
		$this->db->group_by('therapy_id');
        $result = $this->db->get('patient_therapy')->result_array();
        $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
			 /** function to get patient Therapy single qty list
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_invoice_therapy_single_list($id){
        $this->db->select('patient_therapy.*');
		$this->db->join('therapy', 'therapy.id=patient_therapy.therapy_id', 'left');
		$this->db->group_start();
	    $this->db->where('patient_therapy.status', 'completed');
		$this->db->or_where('patient_therapy.status', 'pending');
		$this->db->group_end();
		$this->db->where('patient_therapy.patient_type !=', 'opd');
		$this->db->where('patient_therapy.invoice_id', $id);
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** function to get patient extra therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_invoice_extra_therapy_list($id){
        $this->db->select('id');
		//$this->db->select(*);
		$this->db->where('invoice_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$result = $this->db->get('patient_therapy')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function delete_softdeleted_therapy($invoice_id)
	{
		if (!$invoice_id) {
			return false;
		}
		$this->db->where('invoice_id', $invoice_id);
		$this->db->where('status', 'softdelete');
		$result = $this->db->delete('patient_therapy');
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_tpa_edit_patient_extra_therapy($id){
        $this->db->select('count(*) as total, patient_therapy.*');
		//$this->db->select(*);
		//$this->db->where('patient_id', $id);
	    $this->db->where('therapy_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', $id);
		$this->db->group_by('therapy_id');
        $result = $this->db->get('patient_therapy')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_edit_attendant_patient_service($id){
        $this->db->select('count(*) as total, patient_attendant_services.*');
		//$this->db->select(*);
		$this->db->where('invoice_id', $id);
	    $this->db->where('service_type', 'paid');
		$this->db->where('status', 'completed');
		$this->db->group_by('service_id');
        $result = $this->db->get('patient_attendant_services')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_attendant_patient_therapy_list_by_invoice_id($id){
        $this->db->where('invoice_id', $id);
	    $this->db->where('service_type', 'paid');
		$this->db->where('status', 'completed');
	    $result = $this->db->get('patient_attendant_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_attendant_patient_invoice_therapy_single_list($id){
        $this->db->select('patient_attendant_services.*');
		$this->db->join('tpa_therapy', 'tpa_therapy.id=patient_attendant_services.service_id', 'left');
		$this->db->group_start();
	    $this->db->where('patient_attendant_services.status', 'completed');
		$this->db->or_where('patient_attendant_services.status', 'pending');
		$this->db->group_end();
		$this->db->where('patient_attendant_services.patient_type !=', 'opd');
		$this->db->where('patient_attendant_services.invoice_id', $id);
	    $result = $this->db->get('patient_attendant_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** Get therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_therapy_id($id){
        $result = $this->db->get_where('therapy',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

				 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_breakup_bill_by_invoice_id($id){
        $this->db->select('1 as total, patient_therapy.*,patient_invoices.created as invoice_date,patient_invoices.serial_no');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_therapy.invoice_id', 'left');
		$this->db->where('patient_therapy.invoice_id', $id);
	    $this->db->where('patient_therapy.therapy_type', 'paid');
		$this->db->where('patient_therapy.status', 'completed');
		$this->db->order_by('patient_therapy.therapy_date', 'asc');
        $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	public function check_non_deleted_therapy($id, $completed = true)
	{
		$this->db->select('patient_id, branch_id, uhid, doctor_id, patient_type', false)
			->where('patient_id', $id)
			->where('track', 1);

		if ($completed) {
			$this->db->where('status', 'completed');
		}

		$this->db->group_start()
			->where('patient_type', 'ipd')
			->or_where('patient_type', 'day_care')
			->group_end()
			->where('added_to_bill', 0)
			->where('is_deleted', 0)
			->where('invoice_id', NULL)
			->where('order_id', NULL);

		return $this->db->get('patient_services')->row_array();
	}

	/* public function add_therapy_to_bill(array $data) {

		$res = $this->db->select('GROUP_CONCAT(id) AS id, SUM(service_price) AS price')
			->where('patient_id', $data['patient_id'])
			->where('track', 1)
			->group_start()
			->where('patient_type', 'ipd')
			->or_where('patient_type', 'day_care')
			->group_end()
			->where('is_deleted', 0)
			->where('invoice_id', NULL)
			->where('order_id', NULL)
			->get('patient_services')->row_array();

		$ids = $res['id'];
		$price = $res['price'];

		// SELECT * FROM `services` WHERE `branch_id` = 1 AND `name` LIKE '%Panchkarma%';
		$service = $this->db->select('id, product_id, name, price, prodcode, hsn_code, category')
						->where('branch_id', $data['branch_id'])
						->where('price', $price)
						->like('name', 'Panchkarma Services')
						// ->where('custom_pricing', 1)
						->get('services')
						->row_array();
		
		if(empty($service)) {
			return false;
		}

		// $patient_service = $this->db->select('id')->where('service_id', $service['id'])->get('patient_services')->row_array(); // custom_pricing
		$this->db->where(['track' => 0, 'added_to_bill' => 1,])
			->where('patient_id', $data['patient_id'])
			->where('invoice_id', NULL)
			->where('order_id', NULL)
			->delete('patient_services');

		// if(!empty($patient_service)) {
		// 	// update already added service price
		// 	$this->db->set('service_price', $price)->where(['id' => $patient_service['id']])->update('patient_services');
		// } else {
			// create new service
			$ins = [
				'patient_id' => $data['patient_id'],
				'uhid' => $data['uhid'],
				'branch_id' => $data['branch_id'],
				'doctor_id' => $data['doctor_id'],
				'therapist_id' => 0,
				'service_id' => $service['id'],
				'product_id' => $service['product_id'],
				'service_name' => $service['name'],
				// 'service_price' => $price, // selected therapies prices
				'service_price' => $service['price'], // selected therapies prices
				'prodcode' => $service['prodcode'],
				'hsn_code' => $service['hsn_code'],
				'service_category' => 'SERVICE',
				'service_subcategory' => $service['category'],
				'patient_type' => 'ipd',
				'status' => 'completed',
				'track' => 0,
				'added_to_bill' => 1, // 1 to created by group
				'included_services' => $ids,
				'added_by' => _allSession('id'),
				'group_id' => _allSession('group_id'),
			];
			$this->db->insert('patient_services', $ins);
		// }

		$this->db->where("id IN ($ids)", null, false)->update('patient_services', ['added_to_bill' => 1]);
		return true;
	} */

	// public function add_therapy_to_bill(array $data)
	// {
	// 	$this->db->trans_begin();

	// 	$fail = function () {
	// 		$this->db->trans_rollback();
	// 		return false;
	// 	};

	// 	$therapies = $this->db
	// 		->select('id, service_price')
	// 		->where('patient_id', $data['patient_id'])
	// 		->where('track', 1)
	// 		->where_in('patient_type', ['ipd', 'day_care'])
	// 		->where('is_deleted', 0)
	// 		->where('invoice_id', null)
	// 		->where('order_id', null)
	// 		->get('patient_services')
	// 		->result_array();

	// 	if (empty($therapies)) {
	// 		return $fail();
	// 	}

	// 	$ids = [];
	// 	$totalAmount = 0;

	// 	foreach ($therapies as $therapy) {
	// 		$ids[] = (int) $therapy['id'];

	// 		// Calculate in paise to avoid floating-point comparisons.
	// 		$totalAmount += (int) round(
	// 			(float) $therapy['service_price'] * 100
	// 		);
	// 	}

	// 	if ($totalAmount <= 0) {
	// 		return $fail();
	// 	}

	// 	$services = $this->db
	// 		->select('id, product_id, name, price, prodcode, hsn_code, category')
	// 		->where('branch_id', $data['branch_id'])
	// 		->where('price >', 0)
	// 		->where('price <=', 20000)
	// 		->like('name', 'Panchkarma Services')
	// 		->order_by('price', 'DESC')
	// 		->order_by('id', 'ASC')
	// 		->get('services')
	// 		->result_array();

	// 	// Keep one service per available price.
	// 	$servicesByAmount = [];

	// 	foreach ($services as $service) {
	// 		$amount = (int) round((float) $service['price'] * 100);

	// 		if (
	// 			$amount > 0 &&
	// 			$amount <= $totalAmount &&
	// 			!isset($servicesByAmount[$amount])
	// 		) {
	// 			$servicesByAmount[$amount] = $service;
	// 		}
	// 	}

	// 	if (empty($servicesByAmount)) {
	// 		return $fail();
	// 	}

	// 	// Reduce the calculation size using the common price divisor.
	// 	$gcd = static function ($a, $b) {
	// 		while ($b !== 0) {
	// 			$remainder = $a % $b;
	// 			$a = $b;
	// 			$b = $remainder;
	// 		}

	// 		return $a;
	// 	};

	// 	$divisor = 0;

	// 	foreach (array_keys($servicesByAmount) as $amount) {
	// 		$divisor = $gcd($divisor, $amount);
	// 	}

	// 	if ($totalAmount % $divisor !== 0) {
	// 		return $fail();
	// 	}

	// 	$target = intdiv($totalAmount, $divisor);
	// 	$prices = [];

	// 	foreach (array_keys($servicesByAmount) as $amount) {
	// 		$prices[intdiv($amount, $divisor)] = $amount;
	// 	}

	// 	// Find an exact combination using the fewest services.
	// 	$minimumEntries = [0 => 0];
	// 	$previousPrice = [];

	// 	for ($amount = 1; $amount <= $target; $amount++) {
	// 		foreach ($prices as $units => $originalAmount) {
	// 			if (
	// 				$units > $amount ||
	// 				!isset($minimumEntries[$amount - $units])
	// 			) {
	// 				continue;
	// 			}

	// 			$entryCount = $minimumEntries[$amount - $units] + 1;

	// 			if (
	// 				!isset($minimumEntries[$amount]) ||
	// 				$entryCount < $minimumEntries[$amount]
	// 			) {
	// 				$minimumEntries[$amount] = $entryCount;
	// 				$previousPrice[$amount] = $units;
	// 			}
	// 		}
	// 	}

	// 	if (!isset($minimumEntries[$target])) {
	// 		return $fail();
	// 	}

	// 	$selectedServices = [];
	// 	$remaining = $target;

	// 	while ($remaining > 0) {
	// 		$units = $previousPrice[$remaining];
	// 		$originalAmount = $prices[$units];

	// 		$selectedServices[] = $servicesByAmount[$originalAmount];
	// 		$remaining -= $units;
	// 	}

	// 	// Replace previous unbilled grouped therapy entries.
	// 	$this->db
	// 		->where('patient_id', $data['patient_id'])
	// 		->where_in('patient_type', ['ipd', 'day_care'])
	// 		->where('track', 0)
	// 		->where('added_to_bill', 1)
	// 		->where('invoice_id', null)
	// 		->where('order_id', null)
	// 		->delete('patient_services');

	// 	$includedServices = implode(',', $ids);

	// 	customLogFile("-------------Check bill Service code--1 {$includedServices} ");
	// 	customLogFile($selectedServices);
	// 	customLogFile("-------------Check bill Service code--1 {$includedServices}");

	// 	if($selectedServices){
	// 		foreach ($selectedServices as $service) {
	// 			$ins = [
	// 				'patient_id'        => $data['patient_id'],
	// 				'uhid'              => $data['uhid'],
	// 				'branch_id'         => $data['branch_id'],
	// 				'doctor_id'         => $data['doctor_id'],
	// 				'therapist_id'      => 0,
	// 				'service_id'        => $service['id'],
	// 				'product_id'        => $service['product_id'],
	// 				'service_name'      => $service['name'],
	// 				'service_price'     => $service['price'],
	// 				'prodcode'          => $service['prodcode'],
	// 				'hsn_code'          => $service['hsn_code'],
	// 				'service_category'  => 'SERVICE',
	// 				'service_subcategory' => $service['category'],
	// 				'patient_type'      => $data['patient_type'],
	// 				'status'            => 'completed',
	// 				'track'             => 0,
	// 				'added_to_bill'     => 1,
	// 				'included_services' => $includedServices,
	// 				'added_by'          => _allSession('id'),
	// 				'group_id'          => _allSession('group_id'),
	// 			];
	
	// 			if(!empty($service['id']) && $service['id'] > 0 && !empty($ins['service_price']) && $ins['service_price'] > 0){
	// 				if($this->db->insert('patient_services', $ins)){
	// 					$last = $this->db->insert_id();
	// 					customLogFile("-------------Check bill Service code loop --2 inset id {$last}");	
	// 					customLogFile($ins);
	// 					customLogFile("-------------Check bill Service code loop --2 insert id {$last}");	
	// 				}else{
	// 					customLogFile("-------------Check bill Service code loop --2 inset false  {$data['patient_id']}");	
	// 					customLogFile($ins);
	// 					customLogFile("-------------Check bill Service code loop --2 insert false {$data['patient_id']}" );	
	// 					return $fail();
	// 				}
	// 			}else{
	// 				customLogFile("-------------Check bill Service code loop --2 {$data['patient_id']}");	
	// 				customLogFile($ins);
	// 				customLogFile("-------------Check bill Service code loop --2 {$data['patient_id']}");		
	// 				return $fail();
	// 			}
				
	// 		}
	// 		$this->db
	// 			->where_in('id', $ids)
	// 			->update('patient_services', ['added_to_bill' => 1]);
	
	// 		if ($this->db->trans_status() === false) {
	// 			return $fail();
	// 		}
	// 		$this->db->trans_commit();
	// 		return true;
	// 	}

	// }

	// public function add_therapy_to_bill(array $data)
	// {
	// 	// Get selected therapy total
	// 	$res = $this->db->select('GROUP_CONCAT(id) AS id, SUM(service_price) AS price')
	// 		->where('patient_id', $data['patient_id'])
	// 		->where('track', 1)
	// 		->group_start()
	// 			->where('patient_type', 'ipd')
	// 			->or_where('patient_type', 'day_care')
	// 		->group_end()
	// 		->where('is_deleted', 0)
	// 		->where('invoice_id', NULL)
	// 		->where('order_id', NULL)
	// 		->get('patient_services')
	// 		->row_array();

	// 	if (empty($res['id']) || $res['price'] <= 0) {
	// 		return false;
	// 	}

	// 	$ids = $res['id'];
	// 	$price = (int) $res['price'];

	// 	// Service price limits
	// 	$min_price = 1000;
	// 	$max_price = 20000;
	// 	$step = 100;

	// 	// Validate total
	// 	if ($price < $min_price) {
	// 		return false;
	// 	}

	// 	// Split total into service prices
	// 	$splits = [];
	// 	$remaining = $price;

	// 	while ($remaining > $max_price) {
	// 		$splits[] = $max_price;
	// 		$remaining -= $max_price;
	// 	}

	// 	if ($remaining > 0) {
	// 		// If remaining is below minimum, adjust previous split
	// 		if ($remaining < $min_price) {

	// 			if (empty($splits)) {
	// 				return false;
	// 			}

	// 			$last_index = count($splits) - 1;

	// 			$adjustment = $min_price - $remaining;

	// 			$splits[$last_index] -= $adjustment;
	// 			$remaining = $min_price;
	// 		}

	// 		$splits[] = $remaining;
	// 	}

	// 	// Validate increments and limits
	// 	foreach ($splits as $split) {
	// 		if (
	// 			$split < $min_price ||
	// 			$split > $max_price ||
	// 			$split % $step !== 0
	// 		) {
	// 			return false;
	// 		}
	// 	}

	// 	// Find matching services
	// 	$services = [];

	// 	foreach ($splits as $split) {

	// 		$service = $this->db->select('id, product_id, name, price, prodcode, hsn_code, category')
	// 			->where('branch_id', $data['branch_id'])
	// 			->where('price', $split)
	// 			->like('name', 'Panchkarma Services')
	// 			->get('services')
	// 			->row_array();

	// 		if (empty($service)) {
	// 			return false;
	// 		}

	// 		$services[] = $service;
	// 	}

	// 	// Delete previously generated billing rows
	// 	$this->db->where([
	// 		'track' => 0,
	// 		'added_to_bill' => 1
	// 	])
	// 		->where('patient_id', $data['patient_id'])
	// 		->where('invoice_id', NULL)
	// 		->where('order_id', NULL)
	// 		->delete('patient_services');

	// 	// Insert split services
	// 	$this->db->trans_start();

	// 	foreach ($services as $service) {

	// 		$ins = [
	// 			'patient_id' => $data['patient_id'],
	// 			'uhid' => $data['uhid'],
	// 			'branch_id' => $data['branch_id'],
	// 			'doctor_id' => $data['doctor_id'],
	// 			'therapist_id' => 0,

	// 			'service_id' => $service['id'],
	// 			'product_id' => $service['product_id'],
	// 			'service_name' => $service['name'],
	// 			'service_price' => $service['price'],

	// 			'prodcode' => $service['prodcode'],
	// 			'hsn_code' => $service['hsn_code'],
	// 			'service_category' => 'SERVICE',
	// 			'service_subcategory' => $service['category'],

	// 			'patient_type' => $data['patient_type'],
	// 			'status' => 'completed',
	// 			'track' => 0,
	// 			'added_to_bill' => 1,

	// 			'included_services' => $ids,

	// 			'added_by' => _allSession('id'),
	// 			'group_id' => _allSession('group_id'),
	// 		];

	// 		$this->db->insert('patient_services', $ins);
	// 	}

	// 	// Mark original therapy records as added
	// 	$this->db->where("id IN ($ids)", null, false)
	// 		->update('patient_services', ['added_to_bill' => 1]);

	// 	$this->db->trans_complete();

	// 	return $this->db->trans_status();
	// }

	function addTherapyByBill($id){
		$therapies = $this->db->select('*')
						->where(['patient_id' =>  $id, 'invoice_id IS NULL' => null, 'order_id IS NULL' => null ])
						->where(['track' => 1, 'is_deleted' => 0])
						->get('patient_services')->result();
		$panchkarma = array_column($therapies, 'service_price', 'id');
		$amount = array_sum($panchkarma);
		$max = 20000;
		$min = 500;
		$gap = 100;
		$result = [];
		// If amount ends in 50, allocate 250 first
		if ($amount % $gap == 50) {
			$result[] = 250;
			$amount -= 250;
		}

		while ($amount > 0) {
			$split = min($amount, $max);
			$remaining = $amount - $split;
			if ($remaining > 0 && $remaining < $min) {
				$split -= ($min - $remaining);
				$remaining = $min;
			}
			$result[] = $split;
			$amount = $remaining;
		}
		if(!$result) _setAlert('error_flash', 'Failed to add therapies to bill', 1);
		$ins = $service = [];
		foreach($result as $key => $value){
			$service[] = $this->db->select('id, product_id, name, price, prodcode, hsn_code, category')
					->where('branch_id', getBranch())
					->where('price', $value)
					->like('name', 'Panchkarma Services')
					->get('services')
					->row_array();
		}

		$invalidPrices = array_filter($service, function ($item) {
			return !isset($item['id']) || empty((int)$item['id']) || (int)$item['id'] == 0;
		});

		if (!empty($invalidPrices)) {
			_setAlert('error_flash', 'Invalid request Please try again.', 1);
		}

		if(count($service) !== count($result) || !$service ){
			_setAlert('error_flash', 'Failed to add therapies to bill', 1);
		}

		$this->db->trans_begin();
		$this->db->where([ 'track' => 0, 'added_to_bill' => 1])
				->where('patient_id', $id)
				->where('invoice_id', NULL)
				->where('order_id', NULL)
				->delete('patient_services');
		foreach($service as $key => $value ){
			$ins[] = [
				'patient_id' => $therapies[0]->patient_id,
				'uhid' => $therapies[0]->uhid,
				'branch_id' => $therapies[0]->branch_id,
				'doctor_id' => $therapies[0]->doctor_id??0,
				'therapist_id' => 0,
				'service_id' => (int)$value['id'],
				'product_id' => $value['product_id'],
				'service_name' => $value['name'],
				'service_price' => (int)$value['price'],
				'prodcode' => $value['prodcode'],
				'hsn_code' => $value['hsn_code'],
				'service_category' => 'SERVICE',
				'service_subcategory' => $value['category'],
				'patient_type' => $therapies[0]->patient_type,
				'status' => 'completed',
				'track' => 0,
				'added_to_bill' => 1,
				'included_services' => implode(',', array_keys($panchkarma)),
				'added_by' => _allSession('id'),
				'group_id' => _allSession('group_id'),
			];
		}

		if(!empty($ins)) {
			$this->db->insert_batch('patient_services', $ins);
			$this->db->where_in("id", array_keys($panchkarma))->update('patient_services', ['added_to_bill' => 1]);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				_setAlert('error_flash', 'Failed to add therapies to bill', 1);
			}
			
			$this->db->trans_commit();
			_setAlert('success_flash', 'Therapies added to bill', 1);
		} 

		_setAlert('error_flash', 'Failed to add therapies to bill', 1);

	}

	public function get_added_to_bill_price($id) {
		return $this->db->select('SUM(service_price) AS price', false)
			->where('patient_id', $id)
			->where('track', 1)
			->where('status', 'completed')
			->where('patient_type', 'ipd')
			->where('added_to_bill', 1)
			->where('is_deleted', 0)
			->where('invoice_id', NULL)
			->where('order_id', NULL)
			->get('patient_services')
			->row_array();
	}

}
