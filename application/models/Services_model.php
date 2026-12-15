<?php

/**
 * Author: 
 * Desc:services Model
 */
class Services_model extends CI_Model
{
    protected $services = 'services';

    function __construct(){
        parent::__construct();
    }

    /** Get branch services list by branch id
     *@param $id - primary key to get record
     *
     */
    function get_branch_all_services($branch_id){
        $this->db->where('branch_id', $branch_id);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    /** Get limit services
     *@param $limit - limit of query , $start - start of db table index to get query
     *
     */
    function get_limit_services(){
        $branchId=$this->session->userdata('login_branch');
        if($branchId>0){
          $this->db->where('branch_id', $branchId);
        }
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

      /** Get service by id
     *@param $id - primary key to get record
     *
     */
    function get_service($id){
        $result = $this->db->get_where('services',array('id'=>$id))->row_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

     /** Get all services
     *
     */
    function get_all_services(){
        $branchId=$this->session->userdata('login_branch');
        if($branchId>0){
          $this->db->where('branch_id', $branchId);
        }
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function get_daily_services($GET) {

        $this->db->select('patient_services.*,registration.patient,registration.gender,users.id as therapist_id, users.name as therapist_name, users.emp_id as therapist_emp_id, branch.name as branchName, services.duration, therapy_room.room_number, groups.name as groupName, addedBy.name as addedByName, doctor.name as doctorName,  doctor.emp_id as doctorJsId');
        $this->db->join('users', 'users.id=patient_services.therapist_id', 'left');
        $this->db->join('users as addedBy', 'addedBy.id=patient_services.added_by', 'left');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'left');
        $this->db->join('services', 'services.id=patient_services.service_id', 'left');
        $this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'left');
        $this->db->join('registration', 'registration.uhid=patient_services.uhid', 'left');
        $this->db->join('therapy_room', 'therapy_room.id=patient_services.room', 'left');
        $this->db->join('groups', 'groups.id=patient_services.group_id ', 'left');
		$this->db->where('services.main_category', 'Panchakarma');
        // therapy_billing
		$this->db->where('patient_services.is_deleted', 0);

        $startDate = date('Y-m-d 00:00:00');
        $endDate = date('Y-m-d 23:59:59');
        if(isset($GET['date']) && $GET['date'] ) {
            $date = explode('__', $GET['date']);
            $startDate = date('Y-m-d 00:00:00', strtotime($date[0]));
            $endDate = date('Y-m-d 23:59:59', strtotime($date[1]));
        }
        if(!isset($GET['id']) && empty($GET['id'])) {
            $this->db->where('patient_services.created_at >=', $startDate);
            $this->db->where('patient_services.created_at <=', $endDate);
        }
        if(isset($GET['id']) && !empty($GET['id'])) {
            $this->db->where('patient_services.id', $GET['id']);
        }

        if((isset($GET['branch_id']) && $GET['branch_id'])) {
            $this->db->where('patient_services.branch_id', $GET['branch_id']);
        } elseif(getBranch() > 0) {
            $this->db->where('patient_services.branch_id', getBranch());
        }
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('patient_services')->result_array();
        if(__superAdmin()){
            customLogFile($this->db->last_query(), 'logs/aaa');
        }
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
     /** Get limit services
     *@param $limit - limit of query , $start - start of db table index to get query
     *
     */
    function get_all_therapy_room($branchId=-1, $id = ''){
        $this->db->select('therapy_room.*,branch.name as branch_name');
        $this->db->join('branch', 'branch.id=therapy_room.branch_id', 'left');
        if($branchId>0){
          $this->db->where('therapy_room.branch_id', $branchId);
        }
        if($id){
            $this->db->where('therapy_room.id', $id);
        }
        $this->db->order_by('therapy_room.id', 'desc');
        $result = $this->db->get('therapy_room')->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getServiceTracker(){
        $branchId=$this->session->userdata('login_branch');
        if($branchId>0){
            $this->db->where('branch_id', $branchId);
        }
        $this->db->where('services.main_category', 'Panchakarma');
        $this->db->where('is_active', 'Y');
        $this->db->where('is_product_mapped', 'Y');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('services')->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getTodayTherapyPatientId(){
        $this->db->select('patient_services.patient_id,registration.contact_number,registration.uhid,branch.name as branch_name');
        $this->db->join('registration', 'registration.uhid=patient_services.uhid', 'left');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'left');
      	$this->db->where_not_in('patient_services.service_subcategory', ['Consultancy', 'CONSULTANCY-1', 'Therapy', 'VOPD']);
        $this->db->where('patient_services.created_at >=', date('Y-m-d')." 00:00:00");
		$this->db->where('patient_services.created_at <=', date('Y-m-d')." 23:59:59");
        $this->db->where('patient_services.track', 1);
        $this->db->where('patient_services.status', 'completed');
		$this->db->group_by('patient_services.patient_id');
		$result = $this->db->get('patient_services')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	 function getIPDPatientFeedbackList(){
       $this->db->select('patient.id,patient.uhid,registration.contact_number');
       $this->db->join('registration', 'registration.uhid=patient.uhid', 'left');
       $this->db->where('patient.status', 'active');
       $this->db->where('patient.created_at >=', date('Y-m-d 00:00:00', strtotime('-3 days')));
	   $this->db->where('patient.created_at <=', date('Y-m-d 23:59:59', strtotime('-3 days')));
       $result = $this->db->get('patient')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

}
