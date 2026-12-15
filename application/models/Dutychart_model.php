<?php

/**
 * Author: Sandeep Kumar
 * Desc:Dutychart Model
 */
class Dutychart_model extends CI_Model
{
	function __construct(){
        parent::__construct();
    }
	
    /** Get active doctor list
	 *@param $id - primary key to get record
	 *
     */
	function get_active_doctor_list(){ 
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->where('emp_id !=', '');
		$this->db->where('status', 'active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('doctor')->result_array(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
	}
	/** Get doctor by id
	 *@param $id - primary key to get record
	 *
     */
    function get_doctor($id){
		$this->db->where('id', $id);	
	    $result = $this->db->get('doctor')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
     /** Get active nurse listing
	 *@param $id - primary key to get record
	 *
     */
	function get_active_nurse_list(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->where('name !=', 'Self');
		$this->db->where('emp_id !=', '');
		$this->db->where('status', 'active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
	}
	 /** Get nurse by id
	 *@param $id - primary key to get record
	 *
     */
    function get_nurse($id){
        $result = $this->db->get_where('nurse',array('id'=>$id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	     /** Get active user listing
	 *@param $id - primary key to get record
	 *
     */
	function get_active_user_list(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('users.*,groups.name as group_name');
		$this->db->join('groups', 'groups.id=users.group_id', 'LEFT');
		if($branchId>0){
		  $this->db->where('users.branch_id', $branchId);	
		}
		$this->db->where('users.emp_id !=', '');
		$this->db->where('users.status', 'active');
        $this->db->order_by('users.id', 'desc');
        $result = $this->db->get('users')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
	}
	 /** Get user by id
	 *@param $id - primary key to get record
	 *
     */
    function get_user($id){
        $result = $this->db->get_where('users',array('id'=>$id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** function to add duty chart
	 *@param $params - data set to add record
	 *
     */
    function add_duty_chart($params){
        $this->db->insert('duty_chart',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }
	
	/** function to update duty chart
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_duty_chart($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('duty_chart',$params);
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	/** function to update duty chart
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_user_monthly_duty_chart($id,$month,$userType){
        $this->db->where('user_id',$id);
		$this->db->where('shift_month',$month);
		$this->db->where('type',$userType);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('duty_chart')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** function to get month duty chart
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
  function get_all_dutychart_month(){
	    $this->db->select('shift_month');
		$this->db->group_by('shift_month');	
		$this->db->order_by('shift_month', 'desc');
	    $result = $this->db->get('duty_chart')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function import_duty_sheet($inserdata){ 
		if(!empty($inserdata)){
		 $branchId=$this->session->userdata('login_branch');
		 if($inserdata['type']=='DOCTOR'){ 
		  $userDB='doctor';
		 }elseif($inserdata['type']=='NURSE'){
		  $userDB='nurse';	
		 }else{
		  $userDB='users';	
		 }
		 $this->db->where('emp_id',$inserdata['emp_id']);
		 $this->db->where('status', 'active');
		 if($branchId>0){
		  $this->db->where('branch_id',$branchId);
		 }
		 $getResult = $this->db->get($userDB)->row_array();
		  if($getResult){
			  $user_id=$getResult['id'];
              $shiftMonth=date('m-Y');
              $userType=$inserdata['type'];
			  $getDutyChart=$this->check_user_monthly_duty_chart($user_id,$shiftMonth);
			  if(empty($getDutyChart)){
				 $inserdata['user_id']=$getResult['id'];
				 $inserdata['shift_month']=date('m-Y');
				 $this->db->insert('duty_chart',$inserdata);
				 $order_id = $this->db->insert_id();
				 $db_error = $this->db->error();
				  if(!empty($db_error['code'])){
				    echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				    exit;
				   }
				 return $order_id;
			  }
		  }
		}
		
	}

function check_user_monthly_duty_chart($user_id,$shiftMonth){
     $this->db->where('user_id',$id);
		$this->db->where('shift_month',$month);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('duty_chart')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    
}
     /** Get active doctor listing
	 *@param $id - primary key to get record
	 *
     */	
function get_admin_group_doctor_list(){  
        $loginType=$this->session->userdata('login_type');
     	if($loginType=='doctor'){
     	  $loginUser=$this->get_doctor($this->session->userdata('id'));  
     	}elseif($loginType=='nurse'){
     	  $loginUser=$this->get_nurse($this->session->userdata('id'));
     	}else{
     	  $loginUser=$this->get_user($this->session->userdata('id'));  
     	}
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		if(!empty($loginUser['emp_id'])){
		  $this->db->where('duty_admin_emp', $loginUser['emp_id']);	
		}
		$this->db->where('emp_id !=', '');
		$this->db->where('status', 'active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('doctor')->result_array(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
	}
	
	     /** Get active nurse listing
	 *@param $id - primary key to get record
	 *
     */
	function get_admin_group_nurse_list(){
		  $loginType=$this->session->userdata('login_type');
     	if($loginType=='doctor'){
     	  $loginUser=$this->get_doctor($this->session->userdata('id'));  
     	}elseif($loginType=='nurse'){
     	  $loginUser=$this->get_nurse($this->session->userdata('id'));
     	}else{
     	  $loginUser=$this->get_user($this->session->userdata('id'));  
     	}
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		if(!empty($loginUser['emp_id'])){
		  $this->db->where('duty_admin_emp', $loginUser['emp_id']);	
		}
		$this->db->where('emp_id !=', '');
		$this->db->where('name !=', 'Self');
		$this->db->where('status', 'active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
	}
	
	/** Get active user listing
	 *@param $id - primary key to get record
	 *
     */
	function get_admin_group_user_list(){
		  $loginType=$this->session->userdata('login_type');
     	if($loginType=='doctor'){
     	  $loginUser=$this->get_doctor($this->session->userdata('id'));  
     	}elseif($loginType=='nurse'){
     	  $loginUser=$this->get_nurse($this->session->userdata('id'));
     	}else{
     	  $loginUser=$this->get_user($this->session->userdata('id'));  
     	}
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('users.*,groups.name as group_name');
		$this->db->join('groups', 'groups.id=users.group_id', 'LEFT');
		if($branchId>0){
		  $this->db->where('users.branch_id', $branchId);	
		}
		if(!empty($loginUser['emp_id'])){
		  $this->db->where('duty_admin_emp', $loginUser['emp_id']);	
		}
		$this->db->where('users.emp_id !=', '');
		$this->db->where('users.status', 'active');
        $this->db->order_by('users.id', 'desc');
        $result = $this->db->get('users')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
	}
	
	public function get_duty_admin_list(){
		$branchId=$this->session->userdata('login_branch');
		
		$this->db->select("name,emp_id,group_id");
		$this->db->distinct('emp_id');
		 if($branchId>0){
		  $this->db->where('branch_id',$branchId);
		 }
		 $this->db->where("emp_id !=",'');
		$this->db->where("status",'active');
		$this->db->from("users");
		$query1=$this->db->get()->result();
	    $this->db->reset_query();
		
		$this->db->select("name,emp_id,group_id");
		$this->db->distinct('emp_id');
		 if($branchId>0){
		  $this->db->where('branch_id',$branchId);
		 }
		$this->db->where("emp_id !=",''); 
		$this->db->where("status",'active');
		$this->db->from("doctor");
		$query2 = $this->db->get()->result();
		$this->db->reset_query();
		
		$queryArray = array_merge($query1, $query2);
		$this->db->select("name,emp_id,group_id");
		$this->db->distinct('emp_id');
		 if($branchId>0){
		  $this->db->where('branch_id',$branchId);
		 }
		$this->db->where("status",'active');
		$this->db->where("emp_id !=",'');
		$this->db->from("nurse");
		$query3 =  $this->db->get()->result();
		$finalArray = array_merge($queryArray, $query3);
		return $finalArray;
	}

}
