<?php

/**
 * Author: Sandeep Kumar
 * Desc:Appointment Model
 */
class Userlead_model extends CI_Model
{
	protected $appointment = 'user_leads';
    function __construct(){
        parent::__construct();
    }

	    /** function to add new pre_booking
	 *@param $params - data set to add record
	 *
     */
    function add_user_leads($params){
        $this->db->insert('user_leads',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

		    /** function to add new pre_booking
	 *@param $params - data set to add record
	 *
     */
    function get_leads($id){
		$this->db->select('user_leads.*,branch.name as branch_name, field_users.name as field_user_name, field_user_group.name as user_group_name, doctor.name as doctor_name, doctor.emp_id as doctor_emp_id');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
    	$this->db->where('user_leads.id',$id);
	    $result = $this->db->get('user_leads')->row_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_count_lead($params){
		$loginUserID=$this->session->userdata('id');
		if($this->session->userdata('group_id')==1){
		$this->db->where('manager_id',$loginUserID);
		}else{
		$this->db->where('added_by',$loginUserID);
		}
		if($params=='today'){
		$this->db->where('created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		}
		if($params=='monthly'){
		$this->db->where('created_at >', date('Y-m-1').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		}
		if($params=='all'){
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		}
		if($params=='confirmed'){
		$this->db->where('status','confirmed');
		}

	    $result = $this->db->from('user_leads')->count_all_results();
		//echo $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

function get_today_leads(){
		$loginUserID=$this->session->userdata('id');
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		if($this->session->userdata('group_id')==1){
		$this->db->where('user_leads.manager_id',$loginUserID);
		}else{
		$this->db->where('user_leads.added_by',$loginUserID);
		}
		$this->db->where('user_leads.created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('user_leads.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->order_by('user_leads.id', 'desc');
	    $result = $this->db->get('user_leads')->result_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

function get_monthly_leads(){
		$loginUserID=$this->session->userdata('id');
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
        if($this->session->userdata('group_id')==1){
		$this->db->where('user_leads.manager_id',$loginUserID);
		}else{
		$this->db->where('user_leads.added_by',$loginUserID);
		}
		$this->db->where('user_leads.created_at >', date('Y-m-1').' 00:00:00');
		$this->db->where('user_leads.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->order_by('user_leads.id', 'desc');
	    $result = $this->db->get('user_leads')->result_array();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

function get_confirmed_leads($limit, $start){
		$loginUserID=$this->session->userdata('id');
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		if($this->session->userdata('group_id')==1){
		$this->db->where('user_leads.manager_id',$loginUserID);
		}else{
		$this->db->where('user_leads.added_by',$loginUserID);
		}
	    $this->db->where('user_leads.status','confirmed');
		$this->db->order_by('user_leads.confirm_date', 'desc');
		$this->db->limit($limit, $start);
        $result = $this->db->get('user_leads')->result_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

function get_all_leads(){
		$loginUserID=$this->session->userdata('id');
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
        if($this->session->userdata('group_id')==1){
		$this->db->where('user_leads.manager_id',$loginUserID);
		}else{
		$this->db->where('user_leads.added_by',$loginUserID);
		}
		$listLimit=date('Y-m-d', strtotime('-1 month'));
		$this->db->where('user_leads.created_at >',$listLimit);
		$this->db->order_by('user_leads.id', 'desc');
	    $result = $this->db->get('user_leads')->result_array();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	    /** Count appointment rows
	 *
     */
	function get_count_confirmed_leads(){
		$loginUserID=$this->session->userdata('id');
		if($this->session->userdata('group_id')==1){
		$this->db->where('manager_id',$loginUserID);
		}else{
		$this->db->where('added_by',$loginUserID);
		}
	    $this->db->where('status','confirmed');
		$result = $this->db->from("user_leads")->count_all_results();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get field users active leads by branch id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_active_leads($branch_id){
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name, doctor.name as doctor_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
		if($branch_id != 0) {
			$this->db->where('user_leads.branch_id',$branch_id);
		}
		$this->db->where('user_leads.status','active');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('user_leads')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

        function getBranchActiveLeadsServerSide($branch_id, $request, $columns){


		$query = $this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name, doctor.name as doctor_name')
			->join('branch', 'branch.id=user_leads.branch_id', 'left')
			->join('field_users', 'field_users.id=user_leads.added_by', 'left')
			->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left')
			->join('doctor', 'doctor.id=user_leads.added_by', 'left');
		if($branch_id != 0) {
			$query = $query->where('user_leads.branch_id',$branch_id);
		}
		$query = $query->where('user_leads.status','active');

		if( !empty($request['search']['value']) ){
			$query = $query->group_start()
						->where('user_leads.patient_name LIKE', "{$request['search']['value']}%")
						->or_where('user_leads.id LIKE', "{$request['search']['value']}%")
						->or_where('branch.name LIKE', "{$request['search']['value']}%")
						->group_end();
		}

		$totalRecordQuery = clone $query;
		$totalRecord = $totalRecordQuery->count_all('user_leads');


		$result = $query->order_by($columns[$request['order'][0]['column']], $request['order'][0]['dir'])
				->limit($request['length'], $request['start'])
				->get('user_leads')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $result,
			'totalRecord' => $totalRecord
		];
    }

	/** Get field users active leads by branch id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_confirmed_leads($branch_id){
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name, doctor.name as doctor_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
		if($branch_id != 0) {
			$this->db->where('user_leads.branch_id',$branch_id);
		}
		$this->db->where('user_leads.status','confirmed');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('user_leads')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function getBranchConfirmedLeadsServerSide($branch_id, $request, $columns){
		$query = $this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name, doctor.name as doctor_name')
			->join('branch', 'branch.id=user_leads.branch_id', 'left')
			->join('field_users', 'field_users.id=user_leads.added_by', 'left')
			->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left')
			->join('doctor', 'doctor.id=user_leads.added_by', 'left');
		if($branch_id != 0) {
			$query = $query->where('user_leads.branch_id',$branch_id);
		}
		$query = $query->where('user_leads.status','confirmed');

		if( !empty($request['search']['value']) ){
			$query = $query->group_start()
						->where('user_leads.patient_name LIKE', "{$request['search']['value']}%")
						->or_where('user_leads.id LIKE', "{$request['search']['value']}%")
						->or_where('branch.name LIKE', "{$request['search']['value']}%")
						->group_end();
		}

		$totalRecordQuery = clone $query;
		$totalRecord = $totalRecordQuery->count_all('user_leads');


		$result = $query->order_by($columns[$request['order'][0]['column']], $request['order'][0]['dir'])
				->limit($request['length'], $request['start'])
				->get('user_leads')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $result,
			'totalRecord' => $totalRecord
		];
    }


		/** Get field users active leads by branch id
		 *@param $id - primary key to get record
		 *
			 */
			function get_branch_shifted_leads($branch_id){
			$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name, doctor.name as doctor_name');
			$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
			$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
			$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
			$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
			if($branch_id != 0) {
				$this->db->where('user_leads.branch_id',$branch_id);
			}
			$this->db->where('user_leads.status','shifted');
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('user_leads')->result_array();
			// echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
			}


	 /** function to update field/champion users
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_user_leads($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('user_leads',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	/** function to get pre_booking leads by uhid
	 *@param $params - data set to add record
	 *
     */
    function get_lead_by_uhid($uhid){
		$this->db->where('uhid',$uhid);
	    $result = $this->db->get('user_leads')->row_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function check_exist_user_by_health_card_number($healthCardNumber){
		$this->db->where('benificiary_id',$healthCardNumber);
        $result = $this->db->get('user_leads')->row_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_count_treatment_start_lead(){
		$loginUserID=$this->session->userdata('id');
		if($this->session->userdata('group_id')==1){
		$this->db->where('manager_id',$loginUserID);
		}else{
		$this->db->where('added_by',$loginUserID);
		}
		$this->db->where('status','confirmed');
		$this->db->where('treatment_start','1');
		$result = $this->db->from('user_leads')->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	function get_treatment_start_lead($limit,$start){
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'LEFT');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'LEFT');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'LEFT');
		$loginUserID=$this->session->userdata('id');
		if($this->session->userdata('group_id')==1){
		$this->db->where('user_leads.manager_id',$loginUserID);
		}else{
		$this->db->where('user_leads.added_by',$loginUserID);
		}
		$this->db->where('user_leads.status','confirmed');
		$this->db->where('user_leads.treatment_start','1');
		$this->db->order_by('user_leads.id', 'desc');
		$result = $this->db->get('user_leads')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

	 /** function to field users
	 *get fielduser List
	 *
     */
	function get_field_user_list(){
		$this->db->select('field_users.*,field_user_group.name as group_name');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
	    $result = $this->db->get('field_users')->result_array();
 	    $db_error = $this->db->error();
	    if (!empty($db_error['code'])){
		 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		 exit;
	    }
	 return $result;
}
/** function to add new field user
	 *@param $params - data set to add record
	 *
     */
    function add_field_user($params){
        $this->db->insert('field_users',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	 /** function to update field
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_field_user($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('field_users',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	  /** Get all country
	 *
     */
    function get_all_field_user_group(){
        $this->db->order_by('id');
        $result = $this->db->get('field_user_group')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	 /** Get field by id
	 *@param $id - primary key to get record
	 *
     */
    function get_field_user_detail($id){
		$this->db->select('field_users.*,field_user_group.name as group_name');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		$this->db->where('field_users.id',$id);
        $result = $this->db->get('field_users')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_manager_field_user_list(){
		$this->db->where('group_id',1);
	    $result = $this->db->get('field_users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function check_exist_user_by_contact_number($contactNumber){
		$this->db->where('contact_number',$contactNumber);
        $result = $this->db->get('user_leads')->row_array();
        //echo $this->db->last_query();
				if(empty($result)){
            $this->db->order_by('id', 'desc');
            $this->db->where('contact_number',$contactNumber);
            // $this->db->where('status','active');
            $result = $this->db->get('registration')->row_array();
            // $result = $this->db->from('user_leads')->count_all_results();
    		}
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

		 /** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
     */
    function get_exist_lead_patient_registration($contactNumber){
		$this->db->select('registration.*, patient.id as patient_id, patient.status as patient_status, patient.type as patient_admit_type');
		$this->db->join('patient', 'patient.uhid=registration.uhid', 'left');
		$this->db->where('registration.contact_number',$contactNumber);
		$result = $this->db->get('registration')->row_array();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		/** Get field users active leads notification by branch id
 *@param $id - primary key to get record
 *
	 */
	function get_branch_active_leads_notifications($branch_id){
	$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name, field_user_group.name as user_group_name');
	$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
	$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
	$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
	$this->db->where('user_leads.branch_id',$branch_id);
	$this->db->where('user_leads.status','active');
	$this->db->where('user_leads.created_at >=', date('Y-m-d')." 00:00:00");
	$this->db->where('user_leads.created_at <=', date('Y-m-d')." 23:59:59");
	$this->db->order_by('id', 'desc');
	$result = $this->db->get('user_leads')->result_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
	}


	function get_count_doctor_lead($params){
		$loginUserID=$this->session->userdata('id');
		$this->db->select('doctor.*');
		$this->db->where('id',$loginUserID);
		$this->db->where('manager_id',0);
		$getManager = $this->db->get('doctor')->row_array();

		if($this->session->userdata('group_id')==1){
				$this->db->where('manager_id',$loginUserID);
		} else if($loginUserID == $getManager['id']) {
				$this->db->where('added_by',$loginUserID);
		} else{
				$this->db->where('added_by',$loginUserID);
		}
		if($params=='today'){
		$this->db->where('created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		}
		if($params=='monthly'){
		$this->db->where('created_at >', date('Y-m-1').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		}
		if($params=='all'){
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		}
		if($params=='confirmed'){
		$this->db->where('status','confirmed');
		}
			$this->db->where('added_by_doctor_or_champ', 'doctor');

			$result = $this->db->from('user_leads')->count_all_results();
			// echo $this->db->last_query(); //die;
			$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	function get_today_doctor_leads(){
			$loginUserID=$this->session->userdata('id');
			$this->db->select('doctor.*');
			$this->db->where('id',$loginUserID);
			$this->db->where('manager_id',0);
			$getManager = $this->db->get('doctor')->row_array();

			$this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
			$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
			$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
			// $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
			if($this->session->userdata('group_id')==1){
					$this->db->where('user_leads.manager_id',$loginUserID);
			} else if($loginUserID == $getManager['id']) {
					$this->db->where('user_leads.added_by',$loginUserID);
			} else {
					$this->db->where('user_leads.added_by',$loginUserID);
			}
			$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
			$this->db->where('user_leads.created_at >', date('Y-m-d').' 00:00:00');
			$this->db->where('user_leads.created_at <', date('Y-m-d').' 23:59:59');
			$this->db->order_by('user_leads.id', 'desc');
				$result = $this->db->get('user_leads')->result_array();
				// echo $this->db->last_query();
				$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


		function get_doctor_monthly_leads(){
				$loginUserID=$this->session->userdata('id');
				$this->db->select('doctor.*');
				$this->db->where('id',$loginUserID);
				$this->db->where('manager_id',0);
				$getManager = $this->db->get('doctor')->row_array();

				$this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
				$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
				$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
				// $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
				if($this->session->userdata('group_id')==1){
						$this->db->where('user_leads.manager_id',$loginUserID);
				} else if($loginUserID == $getManager['id']) {
						$this->db->where('user_leads.manager_id',$loginUserID);
				} else{
						$this->db->where('user_leads.added_by',$loginUserID);
				}
				$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
				$this->db->where('user_leads.created_at >', date('Y-m-1').' 00:00:00');
				$this->db->where('user_leads.created_at <', date('Y-m-d').' 23:59:59');
				$this->db->order_by('user_leads.id', 'desc');
					$result = $this->db->get('user_leads')->result_array();
				// echo $this->db->last_query();
					$db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}


			function get_confirmed_doctor_leads($limit, $start){
					$loginUserID=$this->session->userdata('id');
					$this->db->select('doctor.*');
					$this->db->where('id',$loginUserID);
					$this->db->where('manager_id',0);
					$getManager = $this->db->get('doctor')->row_array();

					$this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
					$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
					$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
					// $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
					if($this->session->userdata('group_id')==1){
					$this->db->where('user_leads.manager_id',$loginUserID);
					} else if($loginUserID == $getManager['id']) {
							$this->db->where('user_leads.manager_id',$loginUserID);
					} else{
					$this->db->where('user_leads.added_by',$loginUserID);
					}
					$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
					$this->db->where('user_leads.status','confirmed');
					$this->db->order_by('user_leads.id', 'desc');
					$this->db->limit($limit, $start);
							$result = $this->db->get('user_leads')->result_array();
						$db_error = $this->db->error();
					if (!empty($db_error['code'])){
						echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
						exit;
					}
					return $result;
				}


				/** Count doctor Confirmed leads rows
		 *
			 */
		function get_count_confirmed_doctor_leads(){
			$loginUserID=$this->session->userdata('id');
			$this->db->select('doctor.*');
			$this->db->where('id',$loginUserID);
			$this->db->where('manager_id',0);
			$getManager = $this->db->get('doctor')->row_array();

			if($this->session->userdata('group_id')==1){
					$this->db->where('manager_id',$loginUserID);
			} else if($loginUserID == $getManager['id']) {
					$this->db->where('user_leads.manager_id',$loginUserID);
			} else{
					$this->db->where('added_by',$loginUserID);
			}
			$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
				$this->db->where('status','confirmed');
			$result = $this->db->from("user_leads")->count_all_results();
			//echo $this->db->last_query();
				$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
			}


		function get_doctor_count_treatment_start_lead(){
			$loginUserID=$this->session->userdata('id');
			if($this->session->userdata('group_id')==1){
			$this->db->where('manager_id',$loginUserID);
			}else{
			$this->db->where('added_by',$loginUserID);
			}
			$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
			$this->db->where('status','confirmed');
			$this->db->where('treatment_start','1');
			$result = $this->db->from('user_leads')->count_all_results();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;

		}


		function get_doctor_treatment_start_lead($limit,$start){
			$loginUserID=$this->session->userdata('id');
			$this->db->select('doctor.*');
			$this->db->where('id',$loginUserID);
			$this->db->where('manager_id',0);
			$getManager = $this->db->get('doctor')->row_array();

			$this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
			$this->db->join('branch', 'branch.id=user_leads.branch_id', 'LEFT');
			$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'LEFT');
			// $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'LEFT');

			if($this->session->userdata('group_id')==1){
					$this->db->where('user_leads.manager_id',$loginUserID);
			} else if($loginUserID == $getManager['id']) {
					$this->db->where('user_leads.manager_id',$loginUserID);
			} else {
					$this->db->where('user_leads.added_by',$loginUserID);
			}
			$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
			$this->db->where('user_leads.status','confirmed');
			$this->db->where('user_leads.treatment_start','1');
			$this->db->order_by('user_leads.id', 'desc');
			$result = $this->db->get('user_leads')->result_array();
			//echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;

		}


		function get_count_doctor_treatment_start_lead(){
			$loginUserID=$this->session->userdata('id');
			$this->db->select('doctor.*');
			$this->db->where('id',$loginUserID);
			$this->db->where('manager_id',0);
			$getManager = $this->db->get('doctor')->row_array();

			if($this->session->userdata('group_id')==1){
					$this->db->where('manager_id',$loginUserID);
			} else if($loginUserID == $getManager['id']) {
					$this->db->where('user_leads.manager_id',$loginUserID);
			} else {
					$this->db->where('added_by',$loginUserID);
			}
			$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
			$this->db->where('status','confirmed');
			$this->db->where('treatment_start','1');
			$result = $this->db->from('user_leads')->count_all_results();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;

		}


		function get_doctor_all_leads(){
				$loginUserID=$this->session->userdata('id');
				$this->db->select('doctor.*');
				$this->db->where('id',$loginUserID);
				$this->db->where('manager_id',0);
				$getManager = $this->db->get('doctor')->row_array();

				$this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
				$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
				$this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
				// $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
				if($this->session->userdata('group_id')==1){
						$this->db->where('user_leads.manager_id',$loginUserID);
				} else if($loginUserID == $getManager['id']) {
						$this->db->where('user_leads.manager_id',$loginUserID);
				} else{
						$this->db->where('user_leads.added_by',$loginUserID);
				}
				$this->db->where('user_leads.added_by_doctor_or_champ','doctor');
				$listLimit=date('Y-m-d', strtotime('-1 month'));
				$this->db->where('user_leads.created_at >',$listLimit);
				$this->db->order_by('user_leads.id', 'desc');
					$result = $this->db->get('user_leads')->result_array();
				//echo $this->db->last_query();
					$db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}



			function add_doctor_referral_amount($params){
				$this->db->insert('doctor_referral_amount_list',$params);
				$id = $this->db->insert_id();
				$db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
				}
				return $id;
			}



			function get_order_patient_uhid($uhid){
				$this->db->where('patient_uhid', $uhid);
				$this->db->where('status !=', '2');
				$this->db->where('delivery_status !=', 'cancelled');
				$this->db->where('patient_admit_type =', 'ipd');
				$this->db->order_by('id', 'desc');
				$result = $this->db->get('orders')->row_array();
				$db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}

			function get_unpaid_referral_users() {
				$this->db->select('doctor_referral_amount_list.*,patient.id as p_id,patient.created_at as patient_created_at, patient.status as patient_status, registration.patient as reg_patient_name, doctor.name as get_doctor_name,branch.name as branch_name,branch.advanced_referral_amount,branch.referral_amount_in_percent,orders.order_price,orders.created_at as order_created_at');
				$this->db->join('branch', 'branch.id=doctor_referral_amount_list.branch_id', 'left');
				$this->db->join('patient', 'patient.id=doctor_referral_amount_list.patient_id', 'left');
				$this->db->join('doctor', 'doctor.id=doctor_referral_amount_list.doctor_id', 'left');
				$this->db->join('orders', 'orders.patient_uhid=doctor_referral_amount_list.uhid AND orders.delivery_status!="cancelled" AND orders.patient_admit_type="ipd"', 'left');
				$this->db->join('registration', 'registration.uhid=doctor_referral_amount_list.uhid', 'left');
				// $this->db->join('orders', 'orders.patient_uhid=doctor_referral_amount_list.uhid', 'left');
				$this->db->group_start();
				$this->db->where('doctor_referral_amount_list.advance_amount_status','unpaid');
				$this->db->or_where('doctor_referral_amount_list.status','unpaid');
				$this->db->group_end();

				// $this->db->group_start();
				// $this->db->where('branch.advanced_referral_amount is NOT NULL', NULL, FALSE);
				// $this->db->where('branch.referral_amount_in_percent is NOT NULL', NULL, FALSE);
				// $this->db->group_end();

				$this->db->where('MONTH(doctor_referral_amount_list.created_at)', date('m'));
	      $this->db->where('YEAR(doctor_referral_amount_list.created_at)', date('Y'));
				$this->db->group_by('doctor_referral_amount_list.uhid');
				$this->db->order_by('doctor_referral_amount_list.id', 'desc');
				$result = $this->db->get('doctor_referral_amount_list')->result_array();
				// echo $this->db->last_query();
				$db_error = $this->db->error();
				if(!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}


			function search_unpaid_referral_users($from_date,$to_date,$patient_uhid) {
				$this->db->select('doctor_referral_amount_list.*,patient.id as p_id,patient.created_at as patient_created_at, patient.status as patient_status, registration.patient as reg_patient_name, doctor.name as get_doctor_name,branch.name as branch_name,branch.advanced_referral_amount,branch.referral_amount_in_percent,orders.order_price,orders.created_at as order_created_at');
				$this->db->join('branch', 'branch.id=doctor_referral_amount_list.branch_id', 'left');
				$this->db->join('patient', 'patient.id=doctor_referral_amount_list.patient_id', 'left');
				$this->db->join('doctor', 'doctor.id=doctor_referral_amount_list.doctor_id', 'left');
				$this->db->join('orders', 'orders.patient_uhid=doctor_referral_amount_list.uhid AND orders.delivery_status!="cancelled" AND orders.patient_admit_type="ipd"', 'left');
				$this->db->join('registration', 'registration.uhid=doctor_referral_amount_list.uhid', 'left');
				// $this->db->join('orders', 'orders.patient_uhid=doctor_referral_amount_list.uhid', 'left');
				$this->db->group_start();
				$this->db->where('doctor_referral_amount_list.advance_amount_status','unpaid');
				$this->db->or_where('doctor_referral_amount_list.status','unpaid');
				$this->db->group_end();

				if(!empty($patient_uhid)){
		 			$this->db->where('doctor_referral_amount_list.uhid',$patient_uhid);
		 	  }

				if(!empty($from_date) && !empty($to_date)){
					$this->db->where('doctor_referral_amount_list.created_at >=', $from_date." 00:00:00");
					$this->db->where('doctor_referral_amount_list.created_at <=', $to_date." 23:59:59");
				}

				$this->db->group_by('doctor_referral_amount_list.uhid');
				$this->db->order_by('doctor_referral_amount_list.id', 'desc');
				$result = $this->db->get('doctor_referral_amount_list')->result_array();
				// echo $this->db->last_query();
				$db_error = $this->db->error();
				if(!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}


			function get_paid_referral_users() {
				$this->db->select('doctor_referral_amount_list.*');
				$this->db->group_start();
				$this->db->where('advance_amount_status','paid');
				$this->db->where('status','paid');
				$this->db->group_end();
				$this->db->order_by('id', 'desc');
				$result = $this->db->get('doctor_referral_amount_list')->result_array();
				//echo $this->db->last_query();
					$db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}

			public function get_userlead_by_number($contactNo) {
				$this->db->select('user_leads.*');
		    	$this->db->where('user_leads.contact_number',$contactNo);
			    $result = $this->db->get('user_leads')->row_array();
			    $db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}


			public function get_appointment_by_patient_id($patient_id) {
				$result = $this->db->get_where('appointment',array('patient_id'=>$patient_id))->row_array();
				$db_error = $this->db->error();
				if (!empty($db_error['code'])){
					echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
					exit;
				}
				return $result;
			}

}
