<?php

/**
 * Author: Sandeep Kumar
 * Desc:Followup Model
 */
class Followup_model extends CI_Model
{
	protected $appointment = 'appointment';
    function __construct(){
        parent::__construct();		
    }
	
	
	/** Get limit appointment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_opd_follow_up(){ 
	    $LastDate = date('Y-m-d', strtotime('-1 month'));
	    $this->db->select('appointment.*, users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('followup_patient_list as followupList', 'followupList.uhid=appointment.uhid', 'left');
        //$this->db->join('manager_agents as managerAgents', 'managerAgents.agent_id=followupList.assign_user_id', 'left');
        $this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');		
	    $this->db->join('branch', 'branch.id=appointment.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
        $this->db->where('appointment.created_at >', $LastDate);		
		$this->db->where('appointment.date_app <', date('Y-m-d'));
		$this->db->where('appointment.patient_ipd_id', NULL);
		$this->db->where('followupList.uhid', NULL);
		$this->db->order_by('appointment.id', 'desc');
		$this->db->order_by('followupList.created_at', 'desc');	
		$this->db->limit(500);  
        $result = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_opd_follow_datatable($request, $columns){
		$LastDate = date('Y-m-d', strtotime('-3 month'));
		$requestData = $request;
		$this->db->select('appointment.*, users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name,registration.patient as patient_name,registration.gender,registration.age,registration.contact_number,registration.city,registration.state');
        $this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
        $this->db->join('followup_patient_list as followupList', 'followupList.uhid=appointment.uhid', 'left');
        $this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');		
	    $this->db->join('branch', 'branch.id=appointment.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
		
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_uhid   	    		= trim($request['columns'][3]['search']['value']);
		$filter_customer_name  	    = trim($request['columns'][4]['search']['value']);

		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('appointment.created_at >=', $startDate)->where('appointment.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('appointment.branch_id', $filter_branch_id);
				$this->db->where('appointment.created_at >', $LastDate);		
				$this->db->where('appointment.date_app <', date('Y-m-d'));
			}
			if(!empty($filter_uhid)){
				$this->db->where('appointment.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
		}else{
			$this->db->where('appointment.created_at >', $LastDate);		
			$this->db->where('appointment.date_app <', date('Y-m-d'));
		}



		
		$this->db->where('appointment.patient_ipd_id', NULL);
		$this->db->where('followupList.uhid', NULL);
		$this->db->order_by('appointment.id', 'desc');
		$this->db->order_by('followupList.created_at', 'desc');	
		
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('appointment')->num_rows();

		$appointments = $this->db->order_by('appointment.id', 'DESC')
			->order_by('followupList.created_at', 'DESC')
			->limit($request['length'], $request['start'])
			->get('appointment')
			->result_array();

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $appointments,
			'totalRecord' => $totalRecord
		];
	}
	
	 /** function to get lead detais
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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
	
	
		/** Get IPD patient followup
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_ipd_followup(){
		$LastDate = date('Y-m-d', strtotime('-1 month'));
		$this->db->select('patient.*,followupList.assign_user_id,followupList.patient_type,followupList.status,followupList.created_at as assign_date, users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('followup_patient_list as followupList', 'followupList.uhid=patient.uhid', 'left');
        $this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');	
        $this->db->join('branch', 'branch.id=patient.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');
        $this->db->where('patient.created_at >', $LastDate);		
		$this->db->where('patient.created_at <', date('Y-m-d'));
		$this->db->where('patient.type','ipd');
        $this->db->where('patient.status','inactive');		
		$this->db->where('followupList.uhid', NULL);
		$this->db->order_by('patient.id', 'desc');
		$this->db->limit(500); 
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_ipd_follow_up_datatable($request, $columns){
		$LastDate 		= date('Y-m-d', strtotime('-3 month'));
		$requestData 	= $request;
		
		$this->db->select('patient.*,followupList.assign_user_id,followupList.patient_type,followupList.status,followupList.created_at as assign_date, users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name,,registration.patient as patient_name,registration.gender,registration.age,registration.contact_number,registration.blood_group');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');

        $this->db->join('followup_patient_list as followupList', 'followupList.uhid=patient.uhid', 'left');
        $this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');	
        $this->db->join('branch', 'branch.id=patient.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');
		
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_uhid   	    		= trim($request['columns'][3]['search']['value']);
		$filter_customer_name  	    = trim($request['columns'][4]['search']['value']);

		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('patient.created_at >=', $startDate)->where('patient.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('patient.branch_id', $filter_branch_id);
				$this->db->where('patient.created_at >', $LastDate);		
				$this->db->where('patient.created_at <', date('Y-m-d'));
			}
			if(!empty($filter_uhid)){
				$this->db->where('patient.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
		}else{
			$this->db->where('patient.created_at >', $LastDate);		
			$this->db->where('patient.created_at <', date('Y-m-d'));
		}
		$this->db->where('patient.type','ipd');
        $this->db->where('patient.status','inactive');		
		$this->db->where('followupList.uhid', NULL);
		
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('patient')->num_rows();

		$patients = $this->db->order_by('patient.id', 'DESC')
			->limit($request['length'], $request['start'])
			->get('patient')
			->result_array();

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $patients,
			'totalRecord' => $totalRecord
		];
	}
	 
	/** Get daycare patient follow up
	*@param $limit - limit of query , $start - start of db table index to get query
	*
    */
    function get_daycare_followup(){
		$LastDate = date('Y-m-d', strtotime('-1 month'));
		$this->db->select('patient.*,followupList.assign_user_id,followupList.patient_type,followupList.status,followupList.created_at as assign_date, users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('followup_patient_list as followupList', 'followupList.uhid=patient.uhid', 'left'); 
		$this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');	
		$this->db->join('branch', 'branch.id=patient.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');
		$this->db->where('patient.created_at >', $LastDate);
		$this->db->where('patient.created_at <', date('Y-m-d'));
		$this->db->where('patient.type','day_care');
        $this->db->where('followupList.uhid', NULL);		
		$this->db->order_by('patient.id', 'desc');
		$this->db->limit(500); 
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_daycare_follow_up_datatable($request, $columns){
		$LastDate 		= date('Y-m-d', strtotime('-3 month'));
		$requestData 	= $request;
		
		$this->db->select('patient.*,followupList.assign_user_id,followupList.patient_type,followupList.status,followupList.created_at as assign_date, users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name,registration.patient as patient_name,registration.gender,registration.age,registration.contact_number,registration.blood_group');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');

        $this->db->join('followup_patient_list as followupList', 'followupList.uhid=patient.uhid', 'left'); 
		$this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');	
		$this->db->join('branch', 'branch.id=patient.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');
		
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_uhid   	    		= trim($request['columns'][3]['search']['value']);
		$filter_customer_name  	    = trim($request['columns'][4]['search']['value']);

		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('patient.created_at >=', $startDate)->where('patient.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('patient.branch_id', $filter_branch_id);
				$this->db->where('patient.created_at >', $LastDate);		
				$this->db->where('patient.created_at <', date('Y-m-d'));
			}
			if(!empty($filter_uhid)){
				$this->db->where('patient.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
		}else{
			$this->db->where('patient.created_at >', $LastDate);		
			$this->db->where('patient.created_at <', date('Y-m-d'));
		}
		$this->db->where('patient.type','day_care');
        $this->db->where('followupList.uhid', NULL);	
		
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('patient')->num_rows();

		$patients = $this->db->order_by('patient.id', 'DESC')
			->limit($request['length'], $request['start'])
			->get('patient')
			->result_array();

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $patients,
			'totalRecord' => $totalRecord
		];
	}
	
	/** Get medical report followup list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_medical_report_followup(){ 
	    $createdDate=date('Y-m-d', strtotime('-3 month'));
		$LastDate = date('Y-m-d', strtotime('-1 month'));
	    $this->db->select('patient_report.*');
		$this->db->group_start();
		$this->db->where('follow_up_date >', $LastDate);
		$this->db->where('follow_up_date <=', date('Y-m-d'));
		$this->db->group_end();	
		$this->db->or_where('created_at <=', $createdDate." 23:59:59");
		$this->db->order_by('id', 'desc');
	    $result = $this->db->get('patient_report')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function get_patient_report_detail($patient_id,$patient_type){
		if($patient_id>0){
		if($patient_type=='opd'){ $ptTable='appointment'; }else{ $ptTable='patient'; } 	
		$this->db->select("$ptTable.*, registration.patient,registration.address,registration.contact_number,registration.gender,registration.age,users.name as assignUserName,branch.name as branch_name,doctor.name as doctor_name");
		$this->db->join('registration', "registration.uhid=$ptTable.uhid", 'left');
        $this->db->join('followup_patient_list as followupList', "followupList.uhid=$ptTable.uhid", 'left');
        $this->db->join('users as users', 'users.id=followupList.assign_user_id', 'left');		
	    $this->db->join('branch', "branch.id=$ptTable.branch_id", 'left');
        $this->db->join('doctor', "doctor.id=$ptTable.doctor_id", 'left');		
		$this->db->where("$ptTable.id", $patient_id);
		$this->db->where('followupList.uhid', NULL);
	    $result = $this->db->get($ptTable)->row_array();
		}else{
		$result="No record found";
		}
		return $result;
		
	}
	
	function assign_follow_up_leads($params){		
	   $result = $this->db->insert('followup_patient_list',$params);
      $id = $this->db->insert_id();	 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;	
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
	
	
	/** Get assign to agent lead
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_assign_lead(){ 
	    $userId=$this->session->userdata('id');
	    $this->db->select('followup_patient_list.*, register.patient,register.doctor_id,register.branch_id,register.gender,register.age,register.contact_number,register.city,register.state, users.name as assignUserName, manager_agents.manager_id,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
        $this->db->join('users', 'users.id=followup_patient_list.assign_user_id', 'left');
		$this->db->join('manager_agents', 'manager_agents.agent_id=followup_patient_list.assign_user_id', 'left');
		$this->db->join('branch', 'branch.id=register.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=register.doctor_id', 'left');
        $this->db->where('followup_patient_list.status !=','closed');
        $this->db->where('manager_agents.manager_id',$userId);			
	    $this->db->order_by('followup_patient_list.id', 'desc');	
        $result = $this->db->get('followup_patient_list')->result_array();
		//print_r($result); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
			/** Get closed lead
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_close_lead(){ 
	    $userId=$this->session->userdata('id');
	    $this->db->select('followup_patient_list.*, register.patient,register.doctor_id,register.gender,register.age,register.contact_number,register.city,register.state, users.name as assignUserName, manager_agents.manager_id');
        $this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
        $this->db->join('users', 'users.id=followup_patient_list.assign_user_id', 'left');
		$this->db->join('manager_agents', 'manager_agents.agent_id=followup_patient_list.assign_user_id', 'left');
        $this->db->where('followup_patient_list.status','closed');
        $this->db->where('manager_agents.manager_id',$userId);		
	    $this->db->order_by('followup_patient_list.id', 'desc');	
        $result = $this->db->get('followup_patient_list')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	  /** function to update patient followup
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
	
	  /** function to patient single report by report id
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
	function get_patient_report_byid($reportID){
		$this->db->select('report_name,report_image');
        $this->db->where('id',$reportID);	
		$result = $this->db->get('patient_report')->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
}
