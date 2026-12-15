<?php

/**
 * Author: Sandeep Kumar
 * Desc:Appointment Model
 */
class Search_model extends CI_Model
{
    function __construct(){
        parent::__construct();
    }

   function get_patient_appointment_by_uhid($uhid){
	    $branchId=$this->session->userdata('login_branch');
	    $this->db->select('appointment.*,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
		$this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
        $this->db->where('appointment.uhid',$uhid);
		if($branchId>0){
		 $this->db->where('appointment.branch_id', $branchId);
		 }
     $result = $this->db->get('appointment')->result_array();
     //echo $this->db->last_query();die;
	   $db_error = $this->db->error();
    if(!empty($db_error['code'])){
	   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	   exit;
       }
    return $result;
   }

   function get_patient_by_uhid($uhid){
	    $branchId=$this->session->userdata('login_branch');
	    $this->db->select('patient.*,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('branch','branch.id=patient.branch_id','LEFT');
		$this->db->join('doctor','doctor.id=patient.doctor_id','LEFT');
        $this->db->where('patient.uhid',$uhid);
		if($branchId>0){
		 $this->db->where('patient.branch_id', $branchId);
		}
        $result = $this->db->get('patient')->result_array();
	   $db_error = $this->db->error();
    if(!empty($db_error['code'])){
	   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	   exit;
       }
    return $result;
   }

   function get_discharge_patient($pid){
	    $this->db->where('patient_id',$pid);
        $result = $this->db->get('patient_discharge')->result_array();
	   $db_error = $this->db->error();
    if(!empty($db_error['code'])){
	   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	   exit;
       }
    return $result;
   }


  function get_patient_appointment_by_uhid_for_agents($uhid){
    $UserGroupID = $this->session->userdata('group_id');
    $groupIds = array(3,10,12,19);
    $branchId=$this->session->userdata('login_branch');
    $this->db->select('appointment.*,branch.name as branch_name,doctor.name as doctor_name');
    $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
    $this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
    $this->db->where('appointment.uhid',$uhid);

    if(in_array($UserGroupID, $groupIds)) {

    } else {
      if($branchId>0){
        $this->db->where('appointment.branch_id', $branchId);
      }
    }

    $result = $this->db->get('appointment')->result_array();
    $db_error = $this->db->error();
    if(!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      exit;
    }
    return $result;
  }


  function get_patient_by_uhid_for_agents($uhid){
    $UserGroupID = $this->session->userdata('group_id');
    $groupIds = array(3,10,12,19);
    $branchId=$this->session->userdata('login_branch');
    $this->db->select('patient.*,branch.name as branch_name,doctor.name as doctor_name');
    $this->db->join('branch','branch.id=patient.branch_id','LEFT');
    $this->db->join('doctor','doctor.id=patient.doctor_id','LEFT');
    $this->db->where('patient.uhid',$uhid);
    if(in_array($UserGroupID, $groupIds)) {

    } else {
      if($branchId>0){
        $this->db->where('patient.branch_id', $branchId);
      }
    }

    $result = $this->db->get('patient')->result_array();
    $db_error = $this->db->error();
    if(!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
    exit;
    }
    return $result;
  }
  
  
  function get_patient_appointment_by_uhid_for_team_search($uhid){
    $UserGroupID = $this->session->userdata('group_id');
    $groupIds = array(3,10,12,19);
    $this->db->select('appointment.*,branch.name as branch_name,doctor.name as doctor_name');
    $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
    $this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
    $this->db->where('appointment.uhid',$uhid);
    $result = $this->db->get('appointment')->result_array();
    $db_error = $this->db->error();
    if(!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      exit;
    }
    return $result;
  }
  
    function get_patient_by_uhid_for_team_search($uhid){
    $UserGroupID = $this->session->userdata('group_id');
    $groupIds = array(3,10,12,19);
    $this->db->select('patient.*,branch.name as branch_name,doctor.name as doctor_name');
    $this->db->join('branch','branch.id=patient.branch_id','LEFT');
    $this->db->join('doctor','doctor.id=patient.doctor_id','LEFT');
    $this->db->where('patient.uhid',$uhid);
    $result = $this->db->get('patient')->result_array();
    $db_error = $this->db->error();
    if(!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
    exit;
    }
    return $result;
  }
  
  function get_patient_product_bill_count($patient_id,$patientType){
	    $this->db->where('patient_id',$patient_id);	
	    $this->db->where('patient_type',$patientType);
	    $this->db->where('payment_type','service');
        $this->db->where('status', 'active');
	    $result = $this->db->from('patient_invoices')->count_all_results();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	 	
	}
	
	function patient_panel_update($id,$uhid,$patientType,$patientPanel){ 
	    if($patientType=='app'){
	       $this->db->set('patient_panel', $patientPanel)->where('id', $id)->where('uhid', $uhid)->update('appointment');
           $result=$this->db->set('patient_type', $patientPanel)->where('uhid', $uhid)->update('registration');
           $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	    }else{
	      $this->db->set('patient_panel', $patientPanel)->where('id', $id)->where('uhid', $uhid)->update('patient');
          $result=$this->db->set('patient_type', $patientPanel)->where('uhid', $uhid)->update('registration'); 
          $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	    }
	}

}
