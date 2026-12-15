<?php

/**
 * Author: Amirul Momenin
 * Desc:Payment Model
 */
class Payment_model extends CI_Model
{
	protected $payment = 'payment';

    function __construct(){
        parent::__construct();
    }

    /** Get payment by id
	 *@param $id - primary key to get record
	 *
     */
    function get_payment($id){
        $result = $this->db->get_where('payment',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all payment
	 *
     */
    function get_all_payment(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('payment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit payment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_payment(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('payment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Count payment rows
	 *
     */
	function get_count_payment(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
       $result = $this->db->from("payment")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new payment
	 *@param $params - data set to add record
	 *
     */
    function add_payment($params){
        $this->db->insert('payment',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update payment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_payment($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('payment',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete payment
	 *@param $id - primary key to delete record
	 *
     */
    function delete_payment($id){
        $status = $this->db->delete('payment',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	/** Get patient payment  list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_payment($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_payment',array('patient_id'=>$id, 'patient_type !=' => 'opd' ))->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get OPD patient payment  list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_payment($id){
		$this->db->select('patient_payment.*, orders.delivery_status, orders.payment');
		$this->db->where('patient_payment.patient_type', 'opd');
		$this->db->join('orders', "orders.id = patient_payment.order_id", 'left');
		$this->db->order_by('patient_payment.id', 'desc');
        $result = $this->db->get_where('patient_payment',array('patient_payment.patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 // function to add patient payment
	    function add_patient_payment($params){
        $this->db->insert('patient_payment',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }



	 /** Get patient today appointment payment
	 *@param $id - primary key to get record
	 *
     */
    function get_today_appointment_payment($id){
		$this->db->select('pp.*, orders.payment');
		$this->db->join('orders', 'orders.id = pp.order_id');
		$this->db->where('pp.patient_id', $id);
		$this->db->where('pp.title', 'OPD Fee');
		$this->db->group_start();
        $this->db->where('pp.transaction_date',date('Y-m-d'));
		$this->db->or_where('pp.pre_booking', 'yes');
		$this->db->group_end();
		$this->db->where('pp.status', 'paid');
	    $result = $this->db->get('patient_payment pp')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get patient today appointment payment
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_appointment_payment($id,$appDate){
		$this->db->where('patient_id', $id);
		$this->db->where('title', 'OPD Fee');
		$this->db->where('transaction_date',$appDate);
		$this->db->where('status', 'paid');
	    $result = $this->db->get('patient_payment')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	 /** Get patient payment by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_payment_byid($id){
        $result = $this->db->get_where('patient_payment',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_patient_payment_details($id){
		 $this->db->select('patient.*, 
		  registration.patient,registration.parent_name,registration.gender,registration.age, registration.contact_number,registration.email_address, registration.address, registration.tehsil,registration.city, registration.state,registration.area,registration.area_id, registration.pin_code,
		  branch.id as branch_id,branch.name as branch_name,branch.bank_name,branch.acc_no,branch.ifsc_code,branch.branch_id as api_branch_id,branch.branch_user,branch.user_password,branch.status as branch_status,branch.sms as branch_sms');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		  $this->db->join('branch', 'branch.id=patient.branch_id', 'left');
		 $this->db->where('patient.id',$id);
		 //$this->db->where('patient.status','active');
         $this->db->order_by('patient.id', 'desc');
	    $result = $this->db->get('patient')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		function get_opd_patient_payment_details($id){
		 $this->db->select('appointment.*, 
		  registration.patient,registration.parent_name,registration.gender,registration.age, registration.contact_number,registration.email_address, registration.address, registration.tehsil,registration.city, registration.state,registration.area,registration.area_id, registration.pin_code,
		  branch.id as branch_id,branch.name as branch_name,branch.bank_name,branch.acc_no,branch.ifsc_code,branch.branch_id as api_branch_id,branch.branch_user,branch.user_password,branch.status as branch_status,branch.sms as branch_sms');
		 $this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		 $this->db->join('branch', 'branch.id=appointment.branch_id', 'left');
		 $this->db->where('appointment.id',$id);
		 //$this->db->where('appointment.status','active');
         $this->db->order_by('appointment.id', 'desc');
	    $result = $this->db->get('appointment')->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** function to update patient payment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_payment($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_payment',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }



	function get_patient_pre_booking_payment($preBookingID){
		$this->db->where('pre_booking_id', $preBookingID);
		$this->db->where('pre_booking', 'yes');
	    $result = $this->db->get('patient_payment')->row_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** function to update patient payment on discharge
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_discharge_patient_payment($uhid){
		$params=array('discharge'=>'yes');
        $this->db->where('uhid',$uhid);
        $status = $this->db->update('patient_payment',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }


		/** function to update patient payment
 *@param $id - primary key to update record,$params - data set to add record
 *
	 */
	function update_patient_payment_by_pre_booking_id($id,$params){
			$this->db->where('pre_booking_id',$id);
			$status = $this->db->update('patient_payment',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	/** function to add new payment of tpa patient 
	 *@param $params - data set to add record
	 *
     */
    function add_tpa_patient_payment($params){
        $this->db->insert('tpa_patient_payment',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
}
