<?php

/**
 * Author: Amirul Momenin
 * Desc:Doctor Model
 */
class Doctor_model extends CI_Model
{
	protected $doctor = 'doctor';

    function __construct(){
        parent::__construct();
    }

    /** Get doctor by id
	 *@param $id - primary key to get record
	 *
     */
    function get_doctor($id){
        $result = $this->db->get_where('doctor',array('id'=>$id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all doctor
	 *
     */
    function get_all_doctor(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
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

	/** Get limit doctor
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_doctor($branchId = null){
	    $branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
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

    /** Count doctor rows
	 *
     */
	function get_count_doctor(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
       $result = $this->db->from("doctor")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new doctor
	 *@param $params - data set to add record
	 *
     */
    function add_doctor($params){
	    $this->db->insert('doctor',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update doctor
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_doctor($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('doctor',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete doctor
	 *@param $id - primary key to delete record
	 *
     */
    function delete_doctor($id){
        $status = $this->db->delete('doctor',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function get_branch_doctors($branchid){
	     $this->db->where('branch_id',$branchid);
		 $this->db->where('status','active');
         $this->db->order_by('id', 'desc');
         $result1 = $this->db->get('doctor')->result_array();
         // Step 1: Get doctors visiting other branches today
		$this->db->select('doctor_id');
		$this->db->where('branch_id', $branchid); // original branch
		$this->db->where('visit_branch_id !=', $branchid); // visiting a different branch
		$this->db->where('visit_date', date('Y-m-d'));
		$doctorsOtherBranch = $this->db->get('branch_visiting_doctor')->result_array();

		$excludedDoctorIds = array_column($doctorsOtherBranch, 'doctor_id');

		// Step 2: Filter out those doctors from result1
		if (!empty($excludedDoctorIds)) {
			$result1 = array_filter($result1, function ($doctor) use ($excludedDoctorIds) {
				return !in_array($doctor['id'], $excludedDoctorIds);
			});
			$result1 = array_values($result1); // reindex
		}
         $this->db->select('doctor_id as id, doctor_name as name,emp_id');
         $this->db->where('branch_id',$branchid);
		 $this->db->where('camp_date', date('Y-m-d'));
	     $campResult = $this->db->get('camp_doctors')->result_array();

		 $this->db->select('doctor_id as id, doctor.name as name, doctor.emp_id as emp_id');
		$this->db->join('doctor', 'doctor.id = branch_visiting_doctor.doctor_id', 'left');
		$this->db->where('visit_branch_id', $branchid);
		$this->db->where('visit_date', date('Y-m-d'));
		$visitingDoctors = $this->db->get('branch_visiting_doctor')->result_array();
         
	     if(!empty($campResult)){ 
	        $resultFinal=array_merge($result1,$campResult);    
	     }else{
	       $resultFinal=$result1; 
	     }
		if(!empty($visitingDoctors)){
			$resultFinal=array_merge($resultFinal,$visitingDoctors);    
		 } 
	    $result=array_values( array_intersect_key( $resultFinal, array_unique( array_column( $resultFinal, 'id'))));
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		 return $result;
	}

	


	    /** function to add new doctor visit
	 *@param $params - data set to add record
	 *
     */
    function add_doctor_visit($params){
        $this->db->insert('doctor_visit',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	 /** function to update doctor visit
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_doctor_visit($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('doctor_visit',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	 /** Get patient doctor visti by id
	 *@param $id - primary key to get record
	 *
     */
    function get_doctor_visit($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('doctor_visit',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		 /** Get patient doctor visti list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_doctor_visit($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('doctor_visit',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get all doctor
	 *
     */
    function get_all_doctor_list(){
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    	function get_all_camp_list_sf(){
		$today = date('Y-m-d');
		$this->db->where('camp_date >=', $today);
		$this->db->order_by('camp_date', 'desc');
	    $result = $this->db->get('camp_doctors')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 /** Get all doctor
	 *
     */
    function get_active_doctor_list(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->where('status','active');
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** chcek daily doctor visit to IPD patient
	 *@param $id - primary key to get record
	 *
     */
    function chcek_daily_doctor_visit($id){
		$this->db->select("id, CAST(created_at AS DATE) as created_at");
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('doctor_visit',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		/** Get all doctor for Team
		*
		 */
		function get_all_doctor_for_team(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
			$this->db->where('branch_id', $branchId);
		}
			$this->db->where('manager_id', 0);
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


		/** Get Team Manager for Team
		*
		 */
		function get_team_manager($managerID){
		$branchId=$this->session->userdata('login_branch');
			$this->db->where('id', $managerID);
			$result = $this->db->get('doctor')->result_array();
			//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		}


		/** Get Branch By ID for Team
		*
		 */
		function get_branch_by_id($branchID){
			$this->db->where('id', $branchID);
			$result = $this->db->get('branch')->result_array();
			//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		}
		
			/** Get Camp doctor
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_camp_doctor(){
       	$this->db->where('camp_date >=', date('Y-m-01'));
		$this->db->where('camp_date <=', date('Y-m-t'));
		$this->db->order_by('camp_date', 'desc');
	    $result = $this->db->get('camp_doctors')->result_array();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    
    /** function to add new doctor
	 *@param $params - data set to add record
	 *
     */
    function add_camp_doctor($params){
	    $this->db->insert('camp_doctors',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
    /** Get Camp Detail By ID 
	*
	*/
	function get_camp_detail($id){
		$this->db->where('id', $id);
		$result = $this->db->get('camp_doctors')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	/** function to update camp details 
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_camp_doctor($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('camp_doctors',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
     /** Get doctor by id
	 *@param $id - primary key to get record
	 *
     */
    function get_doctor_by_empid($id){
        $result = $this->db->get_where('doctor',array('emp_id'=>$id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
         /** Get doctor discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_doctor_discount(){
        $branchId=$this->session->userdata('login_branch');
        $doctorID=$this->session->userdata('id');
        $this->db->select("patient_discount.*, branch.name as branch_name,users.name as added_users,patient_invoices.uhid,patient_invoices.patient_name,patient_invoices.order_status,aprovUser.name as aprov_user,doctor.name as doctor_name,orders.doctor_name as order_doctor_name");
        $this->db->join('branch', 'branch.id=patient_discount.branch_id', 'left');
        $this->db->join('users', 'users.id=patient_discount.added_by', 'left');
        $this->db->join('users as aprovUser', 'aprovUser.id=patient_discount.added_by', 'left');
        $this->db->join('patient_invoices', 'patient_invoices.id=patient_discount.invoice_id', 'left');
        $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'left');
        $this->db->join('doctor', 'doctor.id=orders.doctor_id', 'left');
        $this->db->where('patient_discount.branch_id', $branchId);
        $this->db->where('patient_discount.status', 'approved');
        if($params['from_date'] && $params['to_date']){
         $this->db->where('patient_discount.created_at >=', $params['start_date']." 00:00:00");
		 $this->db->where('patient_discount.created_at <=', $params['end_date']." 23:59:59");
        }else{
	   	 $this->db->where('patient_discount.created_at >=', date('Y-m-d')." 00:00:00");
		 $this->db->where('patient_discount.created_at <=', date('Y-m-d')." 23:59:59");
		}
	    $result = $this->db->get('patient_discount')->result_array();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
        function get_sf_active_doctor_list(){
		$this->db->where('status','active');
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** function to add doctor visit to branch
	 *@param $params - data set to add record
	 *
     */
    function add_doctor_visit_branch($params){
        $this->db->insert('branch_visiting_doctor',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	function get_all_branch_doctor_visit_datatable($doctor_id, $request, $columns){
		$requestData = $request;
		//$this->db = $this->load->database('slave', TRUE);
	    $branchId=$this->session->userdata('login_branch');
		$doctorId=$this->session->userdata('id');
		$login_type=$this->session->userdata('login_type');
		$listLimit=date('Y-m-d', strtotime('-45 days'));
		$this->db->select('branch_visiting_doctor.*,doctor.name as doctor_name,b1.name as visit_branch_name,b2.name as doctor_branch_name');
		$this->db->join('doctor', 'doctor.id=branch_visiting_doctor.doctor_id', 'left');
		$this->db->join('branch as b1', 'b1.id=branch_visiting_doctor.visit_branch_id', 'left');
		$this->db->join('branch as b2', 'b2.id=branch_visiting_doctor.branch_id', 'left');
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		
		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_patient_uhid) || !empty($filter_customer_name)|| !empty($filter_mobile_number)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('branch_visiting_doctor.visit_date >=', $startDate)->where('branch_visiting_doctor.visit_date <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('branch_visiting_doctor.visit_branch_id', $filter_branch_id);
			}
			
			
			
			// if($branch_id>0){
			//     $this->db->where('branch_visiting_doctor.branch_id', $branch_id);
			// }
		}
	   if($doctorId>0 && $login_type=='doctor'){
		 $this->db->where('branch_visiting_doctor.doctor_id',$doctorId);
		}
		$this->db->where('branch_visiting_doctor.visit_date >',$listLimit);
		$this->db->order_by('branch_visiting_doctor.visit_date', 'desc');
        $totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('branch_visiting_doctor')->num_rows();

		$branch_visiting_doctor = $this->db->order_by($columns[$request['branch_visiting_doctor'][0]['column']], $request['branch_visiting_doctor'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('branch_visiting_doctor')
			->result_array();
		//echo $this->db->last_query();die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $branch_visiting_doctor,
			'totalRecord' => $totalRecord
		];
	}
	function get_doctor_visit_branch($id) {
		return $this->db->get_where('branch_visiting_doctor', array('id' => $id))->row_array();
	}

	function update_doctor_visit_branch($id, $params) {
		$this->db->where('id', $id);
		return $this->db->update('branch_visiting_doctor', $params);
	}

	/** Get limit doctor
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_therapist($branchId = null){
	    $branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');	
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->where('group_id',9);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get all doctor
	 *
     */
    function get_csv_export_therapist(){
		$this->db->select('users.id, branch.name as branch_name, users.name,users.emp_id, users.email,  users.phone');
		$this->db->join('branch', 'branch.id=users.branch_id', 'left');
		//$this->db->where('users.status','active');
		$this->db->where('users.group_id',9);
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit doctor
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_active_doctor($branchId = null){
	     $branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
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
	 /** Get all doctor
	 *
     */
    function get_csv_active_export_doctor(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('doctor.id, branch.name as branch_name, doctor.name,doctor.emp_id, doctor.email, doctor.address, doctor.phone, dept.name as department_name');
		$this->db->join('department dept', 'dept.id=doctor.department', 'left');
		$this->db->join('branch', 'branch.id=doctor.branch_id', 'left');
		$this->db->where('doctor.status','active');
		if($branchId>0){
		  $this->db->where('doctor.branch_id', $branchId);
		}
        $this->db->order_by('doctor.id', 'asc');
        $result = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_patient_detail_doctor_visit($id){
		$this->db->select('doctor_visit.*, doctor.name as doctor_name, nurse.name as nurse_name');
		$this->db->join('doctor', 'doctor.id=doctor_visit.doctor_id', 'left');
		$this->db->join('nurse', 'nurse.id=doctor_visit.room_attendant_id', 'left');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('doctor_visit',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

}
