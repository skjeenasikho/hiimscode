<?php

/**
 * Author: Sandeep Kumar
 * Desc:Users Model
 */
class Users_model extends CI_Model
{
	protected $users = 'users';

    function __construct(){
        parent::__construct();
    }

    /** Get users by id
	 *@param $id - primary key to get record
	 *
     */
    function get_users($id){
		$this->db->select('users.*,manager_agents.manager_id, manager_agents.agent_id');
		$this->db->join('manager_agents', 'manager_agents.agent_id=users.id', 'left');
		$this->db->where('users.id',$id);
		$result = $this->db->get('users')->row_array();
		//$result = $this->db->get_where('users',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all users
	 *
     */
    function get_all_users(){
        //$this->db->select('users.*,branch.name as branch_name,group.name as group_name');
        $this->db->select('users.name,users.email,users.emp_id,users.phone,users.group_id,users.status,users.created_at,users.updated_at,branch.name as branch_name,groups.name as group_name,users.added_by');
	    //$this->db->where('users.status', 'active');
        $this->db->join('branch', 'branch.id=users.branch_id', 'left');
        $this->db->join('groups', 'groups.id=users.group_id', 'left');
		$this->db->order_by('users.id', 'desc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit users
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_users(){
		//$this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Count users rows
	 *
     */
	function get_count_users(){
	   $this->db->order_by('status', 'active');
       $result = $this->db->from("users")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new users
	 *@param $params - data set to add record
	 *
     */
    function add_users($params){
		$result = $this->db->get_where('users',array('email'=>$params['email']))->num_rows();
		if($result==0){
        $this->db->insert('users',$params);
        $id = $this->db->insert_id();
		}else{
		 $this->session->set_flashdata('error', 'User Email already exist');
         redirect('admin/users/save');
		}
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update users
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_users($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('users',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete users
	 *@param $id - primary key to delete record
	 *
     */
    function delete_users($id){
        $status = $this->db->delete('users',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	   /** Get all users
	 *
     */
    function get_users_therapist(){
		$branchId=$this->session->userdata('login_branch');
		 if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('group_id', 9);
        $this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    	 /** Get all therapiest manager users
	 *
     */
	function get_users_therapist_manager(){
		$branchId=$this->session->userdata('login_branch');
		 if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('group_id', 20);
        $this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_user_by_groupid($groupid=-1){
	    $this->db->where('group_id', $groupid);
        $this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('users')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	   /** function to add new users
	 *@param $params - data set to add record
	 *
     */
    function add_manager_agents($params){
		$result = $this->db->get_where('manager_agents',array('manager_id'=>$params['manager_id'],'agent_id'=>$params['agent_id']))->num_rows();
		if($result==0){
        $this->db->insert('manager_agents',$params);
        $id = $this->db->insert_id();
		}else{
		 $id=0;
		}
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	function update_manager_agents($params){
		$agentParams=array('manager_id'=>$params['manager_id']);
		$this->db->where('agent_id',$params['agent_id']);
        $status = $this->db->update('manager_agents',$agentParams);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	/** function to discount requister for report download
	 *@param $params - data set to add record
	 *
     */
    function get_discount_requester(){
		$branchId=$this->session->userdata('login_branch');
		 if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where_in('group_id', [2,5,7,8]);
        $this->db->where('status', 'active');
		$this->db->order_by('id', 'ASC');
        $result = $this->db->get('users')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** function to discount requister for report download
	 *@param $params - data set to add record
	 *
     */
    function get_discount_approval_user(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('doctor.*');
		$this->db->join('doctor', 'doctor.email=configuration_discount_approval.discount_approval_username', 'left');
		 if($branchId>0){
		 $this->db->where('configuration_discount_approval.branch_id',$branchId);
		}
	    $this->db->order_by('configuration_discount_approval.id', 'ASC');
        $result = $this->db->get('configuration_discount_approval')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	    /** function to add new field_users
	 *@param $params - data set to add record
	 *
     */
    function add_field_users($params){
		$result = $this->db->get_where('field_users',array('username'=>$params['username']))->num_rows();
		if($result==0){
        $this->db->insert('field_users',$params);
        $id = $this->db->insert_id();
		}else{
		 $this->session->set_flashdata('error', 'User Email already exist');
         redirect('request/team/save');
		}
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	    /** Get field users by id
	 *@param $id - primary key to get record
	 *
     */
    function get_field_user($id){
		$this->db->select('field_users.*, field_user_group.name as group_name');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'LEFT');
		$this->db->where('field_users.id',$id);
		$result = $this->db->get('field_users')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get Field user/Champion list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_team_field_users($userID){
		$this->db->select('field_users.*, field_user_group.name as group_name');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'LEFT');
        if($userID>0){
        $this->db->where('field_users.manager_id',$userID);
		}
		$this->db->order_by('field_users.id', 'desc');
        $result = $this->db->get('field_users')->result_array();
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
    function update_field_users($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('field_users',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	/** Get user login branch
	 *
     */
    function get_users_branch(){
		$this->db->select('id,name');
		$branchId=$this->session->userdata('login_branch');
		$this->db->where('id',$branchId);
	    $result = $this->db->get('branch')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function week_product_wise($branchId){
		// $branchId=$this->session->userdata('login_branch');
		$monday = date( 'Y-m-d', strtotime( 'monday this week' ) );
		$sunday = date( 'Y-m-d', strtotime( 'sunday this week' ) );
		$this->db->select('order_price, SUM(order_price) as awt_total,sell_type ,created_at,DATE_FORMAT(created_at,"%D") as days,DATE_FORMAT(created_at,"%W") as week');
		$this->db->from('orders');

		if($branchId>0){
			$this->db->where('branch_id',$branchId);
		}
		$this->db->where('created_at >=',$monday);
		$this->db->where('created_at <=',$sunday);
		$this->db->where('sell_type', 'product');
		$this->db->where('delivery_status !=', 'cancelled');
		$this->db->group_by("days");
		$this->db->order_by("created_at", "asc");
		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function week_service_wise($branchId){
		// $branchId=$this->session->userdata('login_branch');
		$monday = date( 'Y-m-d', strtotime( 'monday this week' ) );
		$sunday = date( 'Y-m-d', strtotime( 'sunday this week' ) );
		$this->db->select('order_price, SUM(order_price) as ServiceSale,sell_type ,created_at,DATE_FORMAT(created_at,"%D") as days,DATE_FORMAT(created_at,"%W") as week');
		$this->db->from('orders');

		if($branchId>0){
			$this->db->where('branch_id',$branchId);
		}
		$this->db->where('created_at >=',$monday);
		$this->db->where('created_at <=',$sunday);
		$this->db->where('sell_type', 'service');
		$this->db->where('delivery_status !=', 'cancelled');
		$this->db->group_by("days");
		$this->db->order_by("created_at", "asc");
		 $result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

/* 1 month data get by order product and order service prices */

function dataGetByMonthProductWise($branchId){
	// $branchId=$this->session->userdata('login_branch');
	$this->db->select("order_price,sell_type,created_at ,SUM(order_price) as awt_total,DATE_FORMAT(created_at,'%M') as month,DATE_FORMAT(created_at,'%U') as weekldata,weekOfYear(created_at) as weeksData,WEEKDAY(concat(YEAR(created_at),'-',MONTH(created_at),'-01')) as first_day_of_month,
	FLOOR((DAYOFMONTH(created_at)-1 + WEEKDAY(concat(YEAR(created_at),'-',MONTH(created_at),'-01')))/7) + 1 as week_of_month,delivery_status");
	$this->db->from('orders');
	if($branchId>0){
		$this->db->where('branch_id',$branchId);
	}
	$this->db->where('created_at >', date('Y-m-01').' 00:00:00');
	$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
	$this->db->where('sell_type', 'product');
	$this->db->group_by("weeksData");
	$this->db->order_by("created_at", "ASC");
	$result = $this->db->get()->result_array();
	 //echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}
function dataGetByMonthServiceWise($branchId){
	//$branchId=$this->session->userdata('login_branch');
	$this->db->select("order_price,sell_type,created_at ,SUM(order_price) as ServiceSale,DATE_FORMAT(created_at,'%M') as month,DATE_FORMAT(created_at,'%U') as weekldata,weekOfYear(created_at) as weeksData,WEEKDAY(concat(YEAR(created_at),'-',MONTH(created_at),'-01')) as  first_day_of_month,FLOOR((DAYOFMONTH(created_at)-1 + WEEKDAY(concat(YEAR(created_at),'-',MONTH(created_at),'-01')))/7) + 1 as week_of_month,delivery_status");
	if($branchId>0){
		$this->db->where('branch_id',$branchId);
	}
	$this->db->where('created_at >', date('Y-m-01').' 00:00:00');
	$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
	$this->db->where('sell_type', 'service');
	$this->db->group_by("weeksData");
	$this->db->order_by("created_at", "ASC");
	$result = $this->db->get('orders')->result_array();
	 //echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}
/* END 1 month data get by order product and order service prices */
/* 1 Year data get by order product and order service prices */
function dataGetByYearProductWise($branchId){
	// $branchId=$this->session->userdata('login_branch');
	$this->db->select('order_price,sell_type ,created_at,SUM(order_price) as awt_total,DATE_FORMAT(created_at,"%Y") as year,DATE_FORMAT(created_at,"%M") as month');
	if($branchId>0){
		$this->db->where('branch_id',$branchId);
	}
	// $this->db->where('created_at > DATE_SUB(NOW(), INTERVAL 1 Year)');
	$this->db->where('YEAR(created_at)', date('Y'));
	$this->db->where('sell_type', 'product');
	$this->db->where('delivery_status !=', 'cancelled');
	$this->db->group_by("month");
	$this->db->order_by("created_at", "asc");
	   $result = $this->db->get('orders')->result_array();
	// echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}

function dataGetByYearserviceWise($branchId){
	// $branchId=$this->session->userdata('login_branch');
	$this->db->select('order_price,sell_type,created_at ,SUM(order_price) as ServiceSale,DATE_FORMAT(created_at,"%Y") as year,DATE_FORMAT(created_at,"%M") as month');
	if($branchId>0){
		$this->db->where('branch_id',$branchId);
	}
	$this->db->where('YEAR(created_at)', date('Y'));
	$this->db->where('sell_type', 'service');
	$this->db->where('delivery_status !=', 'cancelled');
	$this->db->group_by("month");
	$this->db->order_by("created_at", "asc");
	   $result = $this->db->get('orders')->result_array();
	// echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}

/* END 1 Year data get by order product and order service prices */

		/** Get Doctor Field user/Champion list
		*@param $limit - limit of query , $start - start of db table index to get query
		*
		 */
		function get_doctor_team_field_users($userID){
			$this->db->select('doctor.*', 'branch.name as branch_name');
			$this->db->join('branch', 'branch.id=doctor.branch_id', 'LEFT');
			if($userID>0){
				$this->db->where('doctor.manager_id',$userID);
			}
			$this->db->order_by('doctor.id', 'desc');
			$result = $this->db->get('doctor')->result_array();
			// echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


		function check_doctor_as_manager($userID){
			$doctorId=$this->session->userdata['id'];
			$this->db->select('doctor.*');
			$this->db->where('id', $doctorId);
			$this->db->where('manager_id', '0');
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('doctor')->result_array();
			//echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}
		
		function get_user_by_id($id)
		{
			$this->db->where('id', $id);
			$query = $this->db->get('users'); // Assuming your users table is named 'users'

			if ($query->num_rows() > 0) {
				return $query->row_array(); // Return as associative array
			} else {
				return false;
			}
		}

		function update_user($id, $data)
		{
			$this->db->where('id', $id);
			return $this->db->update('users', $data);
		}


		function voucherReddemListing($session, $request){

		//pre($request['columns'][6]['search']['value']);
		$this->db->select('branch.name as branchName, registration.patient as patientName, voucher_service_usage.*')
			->from('voucher_service_usage')
			->join('registration', 'registration.uhid=voucher_service_usage.uhid', 'LEFT')
			->join('branch', 'branch.id=voucher_service_usage.branch_id', 'LEFT');

		if( $session['login_branch']  >  0){
			$this->db->where('voucher_service_usage.branch_id', $session['login_branch']);
		}
		


		if( !empty($request['columns'][2]['search']['value'] ) ){
			$this->db->where('voucher_service_usage.uhid LIKE', "{$request['columns'][2]['search']['value']}%");
		}elseif(!empty($request['columns'][3]['search']['value'] )){
			$this->db->where('registration.patient LIKE', "%{$request['columns'][3]['search']['value']}%");
		}else{
			
			if( !empty($request['columns'][7]['search']['value'] ) ){
				$explodeDate = explode('__',$request['columns'][7]['search']['value']);
				$startDate = $explodeDate[0];
				$endDate = $explodeDate[1];
				$this->db->where('voucher_service_usage.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
								->where('voucher_service_usage.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
			}else{
				$this->db->where('voucher_service_usage.created_at >=', date('Y-m-d 00:00:00', strtotime('-7 days')))
								->where('voucher_service_usage.created_at <=', date('Y-m-d 23:59:59'));
			}
		}


		if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('voucher_service_usage.branch_id', $request['columns'][1]['search']['value']);
		}

	}

	function voucherCountRecord($session, $request){
		$this->voucherReddemListing($session, $request);
		return $this->db->count_all_results();
	}

	function voucherListing($session, $request){
		$this->voucherReddemListing($session, $request);
		return $this->db->order_by('voucher_service_usage.created_at', 'desc')
		->limit($request['length'], $request['start'])->get()->result_array();

	}
	   /** Get all users
	 *
     */
    function get_users_tpa_therapist($branchId){
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('group_id', 9);
        $this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

}
