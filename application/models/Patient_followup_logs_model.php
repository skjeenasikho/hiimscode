<?php

/**
 * Author: Sandeep Kumar
 * Desc:Followup log Model
 */
class Patient_followup_logs_model extends CI_Model
{
	protected $patient_followup_log = 'patient_followup_logs';
    function __construct(){
        parent::__construct();		
        
    }
	
	function add_followup_log($params){		
	   $result = $this->db->insert('patient_followup_logs',$params);
       $id = $this->db->insert_id();	 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;	
	}
    
    function get_lead_logs($uhid, $UserloginID) {
        $this->db->select('patient_followup_logs.*, 
                           added_by_user.name as assignUserName, 
                           assign_to_user.name as assignToUserName,register.patient');
        $this->db->from('patient_followup_logs');
        $this->db->join('registration as register', 'register.uhid=patient_followup_logs.uhid', 'left');

        $this->db->join('users as added_by_user', 'added_by_user.id = patient_followup_logs.added_by', 'left');
        $this->db->join('users as assign_to_user', 'assign_to_user.id = patient_followup_logs.assign_to', 'left');
        $this->db->where('patient_followup_logs.uhid', $uhid);
        $this->db->where('patient_followup_logs.added_by', $UserloginID);
        $this->db->order_by('patient_followup_logs.created_at', 'desc');
        
        $result = $this->db->get()->result_array();
        
        // Debug: Uncomment the next line to see the generated SQL query
        // echo $this->db->last_query(); die;
        
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }
	
}
