<?php

/**
 * Author: Amirul Momenin
 * Desc:Users Model
 */
class Logs_model extends CI_Model
{
	protected $adminlogs = 'adminlogs';
	
    function __construct(){
        parent::__construct();
    }
	
	    /** Get all branch
	 *
     */
    function get_all_logs(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('adminlogs')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit admin logs
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_Logs(){
        $branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('adminlogs')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count admin logs rows
	 *
     */
	 	function get_count_logs(){
	 	$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}    
       $result = $this->db->from("adminlogs")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 
    /** Get write Admin logs
	 *@param $id - primary key to get record
	 *
     */
    function write_logs($logData) {
		$userId = $this->session->userdata('id');
		$username = $this->session->userdata('name');
	    $notes = str_replace("{ADMIN_USER_NAME}", $username, $logData['notes']);
		$logData['admin_id'] = $userId;
		$logData['notes'] = $notes;
		$this->db->insert('adminlogs',$logData);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		}
		//return $result;
    }

	 /** function to get patient log history 
	 *@param $id - primary key to delete record
	 *
     */
	function get_patient_log_history($uhid){
	    $this->db->select('adminlogs.*,branch.name as branch_name,users.name as added_by');
		$this->db->join('branch', 'branch.id=adminlogs.branch_id', 'left');
		$this->db->join('users', 'users.id=adminlogs.admin_id', 'left');
		$this->db->where('adminlogs.uhid',$uhid);
		$this->db->order_by('adminlogs.created_at', 'desc');
	    $result = $this->db->get("adminlogs")->result_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
		
	}
	
		    /** Get write Admin logs
	 *@param $id - primary key to get record
	 *
     */
    function write_user_logs($logData){
		$userId = $this->session->userdata('id');
		$username = $this->session->userdata('name');
	    $notes=str_replace("{ADMIN_USER_NAME}",$username, $logData['description']);
		$userlogData['user_id']=$userId;
		$userlogData['log_title']=$logData['log_title'];
		$userlogData['description']=$notes;
		$userlogData['ip_address']=$_SERVER['REMOTE_ADDR'];
		$this->db->insert('userlogs',$userlogData);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		}
		//return $result;
    }
	
		/** Get limit user logs
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_user_Logs(){
        $listLimit=date('Y-m-d', strtotime('-120 days'));
        $this->db->select('userlogs.*,users.name as added_by');
        $this->db->join('users', 'users.id=userlogs.user_id', 'left');
        $this->db->where('userlogs.created_at >',$listLimit);
    	$this->db->order_by('userlogs.id', 'desc');
        $result = $this->db->get('userlogs')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
}
