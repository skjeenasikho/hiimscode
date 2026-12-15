<?php

/**
 * Author: Sandeep Kumar
 * Desc:Followup Model
 */
class Agent_followup_model extends CI_Model
{
	protected $followup_patient_list = 'followup_patient_list';
    function __construct(){
        parent::__construct();		
    }
	
	
	/** Get Agent followup patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_my_follow_up(){ 
	    $userId=$this->session->userdata('id');
		$today=date('Y-m-d');
		$this->db->select('followup_patient_list.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state, branch.name as branch_name');
		$this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
		$this->db->join('branch', 'branch.id=register.branch_id', 'left');
		//$this->db->join('patient_followup', "patient_followup.uhid=followup_patient_list.uhid");
	    $this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status !=', 'closed');
		//$this->db->where('patient_followup.followup_date <=', $today);
		//$this->db->where('patient_followup.status', 'open');
		$this->db->order_by('followup_patient_list.id', 'desc');
		
		$this->db->group_by('followup_patient_list.uhid');
        $result = $this->db->get('followup_patient_list')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function get_latest_followup($uhid=-1){
		$this->db->where('uhid', $uhid);
		$this->db->order_by('id', 'desc');
		$this->db->limit(1);  
		$result = $this->db->get('patient_followup')->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
		
	}
	
 	/** Get Agent followup patient closed lead list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_my_close_lead(){ 
	    $userId=$this->session->userdata('id');
		$this->db->select('followup_patient_list.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state, branch.name as branch_name');
		$this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
		$this->db->join('branch', 'branch.id=register.branch_id', 'left');
	    $this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status ', 'closed');
		$this->db->order_by('followup_patient_list.id', 'desc');
        $result = $this->db->get('followup_patient_list')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
 
 
	
    /** function to update appointment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_appointment($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('appointment',$params);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	
	
	function get_agent_by_managerid($managerID){	
	    $this->db->select('manager_agents.*,users.name');
        $this->db->join('users', 'users.id=manager_agents.agent_id', 'left'); 
		$this->db->where('manager_agents.manager_id',$managerID);	
		$this->db->order_by('manager_agents.id', 'desc');
        $result = $this->db->get('manager_agents')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
	function get_lead_detail($id=-1){
		$this->db->select('followup_patient_list.*,register.patient,register.gender,register.age,register.contact_number,register.email_address,register.pin_code,register.address,register.city,register.state, register.marital_status, register.aadhar_card_no, register.occupation, register.height, register.weight, register.blood_group, register.allergies, register.diet_type, register.surgeries, register.addiction, branch.name as branch_name');
		$this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
		$this->db->join('branch', 'branch.id=register.branch_id', 'left');
	    $this->db->where('followup_patient_list.id', $id);
		$this->db->order_by('followup_patient_list.id', 'desc');
	    $result = $this->db->get('followup_patient_list')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;		
	}
	
	function get_patient_appointment_detail($uhid){
		$this->db->where('uhid', $uhid);
		$this->db->order_by('id', 'desc');
		$this->db->limit(1);  
	    $result = $this->db->get('appointment')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
		function get_patient_detail($uhid){
		$this->db->where('uhid', $uhid);
		$this->db->order_by('id', 'desc');
		$this->db->limit(1);  
	    $result = $this->db->get('patient')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
	function get_patient_followup($followup_id){
	    $this->db->where('followup_id', $followup_id);
		$this->db->order_by('followup_date', 'desc');
	    $result = $this->db->get('patient_followup')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;		
		
	}
	
	    /** function to add new agent lead
	 *@param $params - data set to add record
	 *
     */
    function add_agent_lead($params){
        $this->db->insert('patient_followup',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	  /** function to update appointment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_agent_lead($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_followup',$params);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
		  /** function to update appointment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_followup($id,$params){
        $this->db->where('id',$id);
		//$this->db->set($params);
        $status = $this->db->update('followup_patient_list',$params);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	
	/** count today Agent followup patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_today_my_follow_up(){ 
	    $userId=$this->session->userdata('id');
		$today=date('Y-m-d');
		$this->db->join('patient_followup', "patient_followup.uhid=followup_patient_list.uhid", 'left');
	    $this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status !=', 'closed');
		$this->db->where('patient_followup.followup_date', $today);
	    //$result = $this->db->from('followup_patient_list')->count_all_results();
		$this->db->group_by('followup_patient_list.uhid');
		$query = $this->db->get('followup_patient_list');
        $result = $query->num_rows();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** count today Agent followup patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_total_open_follow_up(){ 
	    $userId=$this->session->userdata('id');
		$today=date('Y-m-d');
		$this->db->join('patient_followup', "patient_followup.uhid=followup_patient_list.uhid", 'left');
	    $this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status !=', 'closed');
		$this->db->where('patient_followup.followup_date <=', $today);
	    //$result = $this->db->from('followup_patient_list')->count_all_results();
		$this->db->group_by('followup_patient_list.uhid');
		$query = $this->db->get('followup_patient_list');
        $result = $query->num_rows();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** count today Agent followup patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_my_closed_follow_up(){ 
	    $userId=$this->session->userdata('id');
		$today=date('Y-m-d');
		$this->db->join('patient_followup', "patient_followup.uhid=followup_patient_list.uhid", 'left');
	    $this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status ', 'closed');
		$this->db->where('patient_followup.followup_date <=', $today);
	    //$result = $this->db->from('followup_patient_list')->count_all_results();
		$this->db->group_by('followup_patient_list.uhid');
		$query = $this->db->get('followup_patient_list');
        $result = $query->num_rows(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
}
