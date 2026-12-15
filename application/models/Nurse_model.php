<?php

/**
 * Author: Amirul Momenin
 * Desc:Nurse Model
 */
class Nurse_model extends CI_Model
{
	protected $nurse = 'nurse';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get nurse by id
	 *@param $id - primary key to get record
	 *
     */
    function get_nurse($id){
        $result = $this->db->get_where('nurse',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all nurse
	 *
     */
    function get_all_nurse(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit nurse
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_nurse($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count nurse rows
	 *
     */
	function get_count_nurse(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
       $result = $this->db->from("nurse")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** function to add new nurse
	 *@param $params - data set to add record
	 *
     */
    function add_nurse($params){
        $this->db->insert('nurse',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update nurse
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_nurse($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('nurse',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
    /** function to delete nurse
	 *@param $id - primary key to delete record
	 *
     */
    function delete_nurse($id){
        $status = $this->db->delete('nurse',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	 // function to get branch nurse
	function get_branch_nurse($branchid){ 
	     $this->db->where('branch_id',$branchid);
		 $this->db->where('status','active');
         $this->db->order_by('id', 'desc');
         $result = $this->db->get('nurse')->result_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		 return $result;
	}
	
	 // function to get all nursing note of patient 
	function get_nursing_note($patinetID){ 
	     $this->db->where('patient_id',$patinetID);
	     $this->db->order_by('id', 'desc');
         $result = $this->db->get('nursing_note')->result_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		 return $result;
	}
	
	
	    /** function to add new nursing note
	 *@param $params - data set to add record
	 *
     */
    function add_nursing_note($params){
        $this->db->insert('nursing_note',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	   /** function to update nursing note
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_nursing_note($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('nursing_note',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	// function to get nursing note by note id
	function get_nursing_note_byid($noteID){ 
	     $this->db->where('id',$noteID);
         $result = $this->db->get('nursing_note')->row_array();
		 //echo $this->db->last_query(); die;
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		 return $result;
	}
	/** Get limit nurse
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_active_limit_nurse($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->where('status','active');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get all active nurse
	 *
     */
    function get_all_active_nurse(){
		$branchId=$this->session->userdata('login_branch');
 		$this->db->select('nurse.id,branch.name as branch_name,nurse.name,nurse.email,nurse.address,nurse.phone');
		$this->db->join('branch','branch.id=nurse.branch_id','left');
		if($branchId>0){
		  $this->db->where('nurse.branch_id', $branchId);	
		}
		$this->db->where('nurse.status','active');
        $this->db->order_by('nurse.id', 'desc');
        $result = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
}
