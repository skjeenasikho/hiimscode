<?php

/**
 * Author: Amirul Momenin
 * Desc:Room Model
 */
class Beds_model extends CI_Model
{
	protected $room = 'beds';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get beds by id
	 *@param $id - primary key to get record
	 *
     */
    function get_bed($id){
        $result = $this->db->get_where('beds',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all beds
	 *
     */
    function get_all_bed(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('beds')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit beds
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_bed(){
		$branchId=$this->session->userdata('login_branch'); 
		 $this->db->select('beds.*, branch.name as branch_name, room.room_number as room_number');
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}else{
		$this->db->limit(100);
		}
		$this->db->order_by('beds.id', 'desc');
        $result = $this->db->get('beds')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count beds rows
	 *
     */
	function get_count_bed(){
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
       $result = $this->db->from("beds")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** function to add new beds
	 *@param $params - data set to add record
	 *
     */
    function add_bed($params){
        $this->db->insert('beds',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update beds
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_bed($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('beds',$params);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
    /** function to delete beds
	 *@param $id - primary key to delete record
	 *
     */
    function delete_bed($id){
        $status = $this->db->delete('beds',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	 /** function to count room wise beds 
	 *@param $id - primary key to delete record
	 *
     */
	function room_beds_count($roomID){ 
			$availableRooms=$this->db->where(['room_id'=>$roomID,'available'=>'yes'])->from("beds")->count_all_results();
			$bookedRooms=$this->db->where(['room_id'=>$roomID,'available'=>'no'])->from("beds")->count_all_results();
			return array('booked'=>$bookedRooms,'available'=>$availableRooms);
	 }
	 
	 function check_room_bed_exist($room_id,$bed_number){
		 $this->db->where('room_id', $room_id);
		 $this->db->where('bed_number', $bed_number);
         $result = $this->db->get('beds')->row_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		 return $result; 	 
	 }
	 
	 
	 	/** Get limit beds
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_bed_status($param,$branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');	
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}elseif($selBranch>0){
		 $this->db->where('beds.branch_id',$selBranch);
		}
		if($param=='occupied'){
		 $this->db->select('beds.*,room.room_type,room.room_number,patient_room.patient_id,patient_room.floor_id,patient.uhid, patient.doctor_id, patient.patient_id as reg_id, patient.created_at as admission_date, registration.patient as patient_name, registration.age, registration.gender, registration.patient_type, doctor.name as doctor_name,diagnosis.name as disease');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('patient_room', 'patient_room.bed_number=beds.id', 'left');
		 $this->db->join('patient', 'patient.id=patient_room.patient_id', 'left');
		 $this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'left');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');	
		 $this->db->where('beds.available','no');
         $this->db->where('patient.status','active');
         $this->db->where('patient_room.status','active');
		}
		if($param=='ready'){
		 $this->db->select('beds.*,room.room_type,room.room_number');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->where('beds.available','yes');	
		}
		if($param=='cleaning'){
		 $this->db->select('beds.*,room.room_type,room.room_number');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');	
		 $this->db->select('beds.*');
		 $this->db->where('beds.available','cleaning');	
		}
		 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
         $result = $this->db->get('beds')->result_array();
		 //echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		return $result;
    }
	
	/** Get under cleaning beds
	 *
     */
	function get_under_cleaning_beds(){
	   $branchId=$this->session->userdata('login_branch'); 
		$this->db->select('beds.*,room.room_type,room.room_number, branch.name as branch_name');
		$this->db->join('room', 'room.id=beds.room_id', 'left');
		$this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}
		$this->db->where('beds.available','cleaning');	
		$this->db->where('beds.status','active');
		$this->db->order_by('beds.id', 'desc');
        $result = $this->db->get('beds')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;		
	}
	
	    /** function to update beds status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function cleaning_beds_update($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('beds',$params);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	function get_all_bed_occupied_status_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}
		
		 $this->db->select('beds.*,room.room_type,room.room_number,patient_room.patient_id,patient_room.floor_id,patient.uhid, patient.doctor_id, patient.patient_id as reg_id, patient.created_at as admission_date, registration.patient as patient_name, registration.age, registration.gender, registration.patient_type, doctor.name as doctor_name,diagnosis.name as disease, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('patient_room', 'patient_room.bed_number=beds.id', 'left');
		 $this->db->join('patient', 'patient.id=patient_room.patient_id', 'left');
		 $this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'left');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');	
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->where('beds.available','no');
         $this->db->where('patient.status','active');
         $this->db->where('patient_room.status','active');
		
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_customer_name  	    = $request['columns'][2]['search']['value'];  
		$filter_uhid  	    		= $request['columns'][3]['search']['value'];
		$filter_branch_id   		= $request['columns'][4]['search']['value'];
		$filter_floor_id   		    = $request['columns'][5]['search']['value'];
		$filter_room_type   		= $request['columns'][6]['search']['value'];
		$filter_building_id   		= $request['columns'][7]['search']['value'];
		$filter_room_no   		    = $request['columns'][8]['search']['value'];
		$filter_bed_no   		    = $request['columns'][9]['search']['value'];
		
		

		if(!empty($date_range) || !empty($filter_room_type) || !empty($filter_branch_id) || !empty($filter_floor_id) || !empty($filter_customer_name) || !empty($filter_uhid) || !empty($filter_building_id) || !empty($filter_room_no) || !empty($filter_bed_no)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('patient.created_at >=', $startDate)->where('patient.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('beds.branch_id', $filter_branch_id);
			}
			if(!empty($filter_floor_id)){
				$this->db->where('room.floor_id', $filter_floor_id);
			}
			if(!empty($filter_building_id)){
				$this->db->where('room.building_id', $filter_building_id);
			}
			if(!empty($filter_room_type)){
				$this->db->where('room.room_type', $filter_room_type);
			}
			if(!empty($filter_room_no)){
				$this->db->where('room.room_number', $filter_room_no);
			}
			if(!empty($filter_bed_no)){
				$this->db->like('beds.bed_number', $filter_bed_no);
			}
			if(!empty($filter_uhid)){
				$this->db->like('patient.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
			if($branch_id>0){
			    $this->db->where('beds.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				//$this->db->where('pre_booking.created_at >',$listLimit.' 23:59:59');
		   }
		   /*else{
				$adminLimite = date('Y-m-d',strtotime('-1 days'));
				$this->db->where('pre_booking.created_at >',$adminLimite.' 23:59:59');
			}*/
		}
	   	 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        
       
	   
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('beds')->num_rows();

		$bed_occupied = $this->db->order_by($columns[$request['beds'][0]['column']], $request['beds'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('beds')
			->result_array();

		//echo $this->db->last_query();die;

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $bed_occupied,
			'totalRecord' => $totalRecord
		];
	}
	function get_all_bed_ready_status_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}elseif($selBranch>0){
		 $this->db->where('beds.branch_id',$selBranch);
		}
		
		 $this->db->select('beds.*,room.room_type,room.room_number, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->where('beds.available','yes');
        
		$filter_branch_id   		= $request['columns'][1]['search']['value'];
		$filter_floor_id   		    = $request['columns'][2]['search']['value'];
		$filter_room_type   		= $request['columns'][3]['search']['value'];
		$filter_building_id   		= $request['columns'][4]['search']['value'];
		$filter_room_no   		    = $request['columns'][5]['search']['value'];
		$filter_bed_no   		    = $request['columns'][6]['search']['value'];
		
		if(!empty($filter_room_type) || !empty($filter_branch_id) || !empty($filter_floor_id) || !empty($filter_building_id) || !empty($filter_room_no) || !empty($filter_bed_no)){
			
			if(!empty($filter_branch_id)){
				$this->db->where('beds.branch_id', $filter_branch_id);
			}
			if(!empty($filter_floor_id)){
				$this->db->where('room.floor_id', $filter_floor_id);
			}
			if(!empty($filter_building_id)){
				$this->db->where('room.building_id', $filter_building_id);
			}
			if(!empty($filter_room_type)){
				$this->db->where('room.room_type', $filter_room_type);
			}
			if(!empty($filter_room_no)){
				$this->db->where('room.room_number', $filter_room_no);
			}
			if(!empty($filter_bed_no)){
				$this->db->like('beds.bed_number', $filter_bed_no);
			}
			if($branch_id>0){
			    $this->db->where('beds.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		}
	   	 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('beds')->num_rows();

		$bed_occupied = $this->db->order_by($columns[$request['beds'][0]['column']], $request['beds'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('beds')
			->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $bed_occupied,
			'totalRecord' => $totalRecord
		];
	}

	function get_all_bed_cleaning_status_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}elseif($selBranch>0){
		 $this->db->where('beds.branch_id',$selBranch);
		}
		
		 $this->db->select('beds.*,room.room_type,room.room_number, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->where('beds.available','cleaning');
        
		$filter_branch_id   		= $request['columns'][1]['search']['value'];
		$filter_floor_id   		    = $request['columns'][2]['search']['value'];
		$filter_room_type   		= $request['columns'][3]['search']['value'];
		$filter_building_id   		= $request['columns'][4]['search']['value'];
		$filter_room_no   		    = $request['columns'][5]['search']['value'];
		$filter_bed_no   		    = $request['columns'][6]['search']['value'];
		
		if(!empty($filter_room_type) || !empty($filter_branch_id) || !empty($filter_floor_id) || !empty($filter_building_id) || !empty($filter_room_no) || !empty($filter_bed_no)){
			
			if(!empty($filter_branch_id)){
				$this->db->where('beds.branch_id', $filter_branch_id);
			}
			if(!empty($filter_floor_id)){
				$this->db->where('room.floor_id', $filter_floor_id);
			}
			if(!empty($filter_building_id)){
				$this->db->where('room.building_id', $filter_building_id);
			}
			if(!empty($filter_room_type)){
				$this->db->where('room.room_type', $filter_room_type);
			}
			if(!empty($filter_room_no)){
				$this->db->where('room.room_number', $filter_room_no);
			}
			if(!empty($filter_bed_no)){
				$this->db->like('beds.bed_number', $filter_bed_no);
			}
			if($branch_id>0){
			    $this->db->where('beds.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		}
	   	 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('beds')->num_rows();

		$bed_occupied = $this->db->order_by($columns[$request['beds'][0]['column']], $request['beds'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('beds')
			->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $bed_occupied,
			'totalRecord' => $totalRecord
		];
	}

	function get_all_bed_occupied_status(){
		
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}
		
		 $this->db->select('beds.*,room.room_type,room.room_number,patient_room.patient_id,patient_room.floor_id,patient.uhid, patient.doctor_id, patient.patient_id as reg_id, patient.created_at as admission_date, registration.patient as patient_name, registration.age, registration.gender, registration.patient_type, doctor.name as doctor_name,diagnosis.name as disease, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('patient_room', 'patient_room.bed_number=beds.id', 'left');
		 $this->db->join('patient', 'patient.id=patient_room.patient_id', 'left');
		 $this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'left');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');	
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->where('beds.available','no');
         $this->db->where('patient.status','active');
         $this->db->where('patient_room.status','active');
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        $totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('beds')->num_rows();

		$bed_occupied = $this->db->get('beds')
			->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $bed_occupied,
			'totalRecord' => $totalRecord
		];
	}

	function get_all_bed_ready_status(){
		
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}
		
		 $this->db->select('beds.*,room.room_type,room.room_number, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->where('beds.available','yes');
         	if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        $totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('beds')->num_rows();

		$bed_occupied = $this->db->get('beds')
			->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $bed_occupied,
			'totalRecord' => $totalRecord
		];
	}
	public function get_all_bed_dashboard_status_new()
	{
		$branchId = $this->session->userdata('login_branch');

		$this->db->select("
			branch.name AS branch_name,

			-- Bed counts by room type (only available beds)
			SUM(CASE WHEN room.room_type = 'private' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS private,
			SUM(CASE WHEN room.room_type = 'private-share'  AND beds.available = 'yes' THEN 1 ELSE 0 END) AS private_share,
			SUM(CASE WHEN room.room_type = 'semi-private'  AND beds.available = 'yes' THEN 1 ELSE 0 END) AS semi_private,
			SUM(CASE WHEN room.room_type = 'general-ward' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS general_ward,
			SUM(CASE WHEN room.room_type = 'general-ward2' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS general_ward2,
			SUM(CASE WHEN room.room_type = 'vip' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS vip,
			SUM(CASE WHEN room.room_type = 'emergency' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS emergency,
			SUM(CASE WHEN room.room_type = 'staff' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS staff,
			SUM(CASE WHEN room.room_type = 'medical' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS medical,
			SUM(CASE WHEN room.room_type = 'cottage' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS cottage,
			SUM(CASE WHEN room.room_type = 'hall' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS hall,

			-- Totals
			SUM(CASE WHEN  beds.available = 'yes' AND room.room_type <> 'panchakarma' THEN 1 ELSE 0 END) AS total_available,
			SUM(CASE WHEN  room.room_type <> 'panchakarma' THEN 1 ELSE 0 END) AS total_beds,
			SUM(CASE WHEN  room.room_type <> 'panchakarma' AND beds.available = 'cleaning' THEN 1 ELSE 0 END) AS total_cleaning_beds,

			-- Occupied beds (joined with patient_room + patient)
			SUM(
				CASE 
					WHEN beds.available = 'no'
					AND room.room_type <> 'panchakarma'
					AND EXISTS (
						SELECT 1 
						FROM patient_room pr 
						JOIN patient p ON p.id = pr.patient_id AND p.status = 'active'
						WHERE pr.bed_number = beds.id 
						AND pr.status = 'active'
					) 
					THEN 1 ELSE 0 
				END
			) AS total_occupied
		", false);

		$this->db->from('beds');
		$this->db->join('room', 'room.id = beds.room_id', 'left');
		$this->db->join('floor', 'floor.id = room.floor_id', 'left');
		$this->db->join('building', 'building.id = room.building_id', 'left');
		$this->db->join('branch', 'branch.id = beds.branch_id', 'left');

		// Only active beds
		$this->db->where('beds.status', 'active');
		$this->db->where('room.status', 'active');

		if ($branchId > 0) {
			$this->db->where('beds.branch_id', $branchId);
		}
		$this->db->group_by('beds.branch_id');
		//$this->db->group_by('room.room_type');

		$query = $this->db->get();
		$result = $query->result_array();

		return [
			'result' => $result,
			'totalRecord' => count($result)
		];
	}	
	public function get_all_bed_dashboard_status()
	{
		$branchId = $this->session->userdata('login_branch');

		$this->db->select("
			branch.name AS branch_name,

			-- Bed counts by room type
			SUM(CASE WHEN room.room_type = 'private' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS private,
			SUM(CASE WHEN room.room_type = 'private-share'  AND beds.available = 'yes' THEN 1 ELSE 0 END) AS private_share,
			SUM(CASE WHEN room.room_type = 'semi-private'  AND beds.available = 'yes' THEN 1 ELSE 0 END) AS semi_private,
			SUM(CASE WHEN room.room_type = 'general-ward' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS general_ward,
			SUM(CASE WHEN room.room_type = 'general-ward2' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS general_ward2,
			SUM(CASE WHEN room.room_type = 'vip' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS vip,
			SUM(CASE WHEN room.room_type = 'emergency' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS emergency,
			SUM(CASE WHEN room.room_type = 'staff' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS staff,
			SUM(CASE WHEN room.room_type = 'medical' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS medical,
			SUM(CASE WHEN room.room_type = 'cottage' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS cottage,
			--	SUM(CASE WHEN room.room_type = 'panchakarma' THEN 1 ELSE 0 END) AS panchakarma,
			SUM(CASE WHEN room.room_type = 'hall' AND beds.available = 'yes' THEN 1 ELSE 0 END) AS hall,

			-- Totals
			SUM(CASE WHEN beds.available = 'yes' AND room.room_type <> 'panchakarma' THEN 1 ELSE 0 END) AS total_available,
			SUM(CASE WHEN beds.status = 'active' AND room.room_type <> 'panchakarma' THEN 1 ELSE 0 END) AS total_beds,

		(
			SELECT COUNT(b2.id)
			FROM beds b2
			JOIN patient_room pr ON pr.bed_number = b2.id AND pr.status = 'active'
			JOIN patient p ON p.id = pr.patient_id AND p.status = 'active'
			JOIN room r2 ON r2.id = b2.room_id
			WHERE b2.branch_id = beds.branch_id
			AND b2.status = 'active'
			AND b2.available = 'no'
			AND r2.room_type <> 'panchakarma'
		) AS total_occupied
	", false);

		$this->db->from('beds');
		$this->db->join('room', 'room.id = beds.room_id', 'left');
		$this->db->join('floor', 'floor.id = room.floor_id', 'left');
		$this->db->join('building', 'building.id = room.building_id', 'left');
		$this->db->join('branch', 'branch.id = beds.branch_id', 'left');

		$branchIds = [50,242];
		$this->db->where_not_in('branch.id', $branchIds);

		// Only active beds
		$this->db->where('beds.status', 'active');
		$this->db->where('branch.branch_status', 'active');


		if ($branchId > 0) {
			$this->db->where('beds.branch_id', $branchId);
		}

		$this->db->group_by('beds.branch_id');

		$query = $this->db->get();
		$result = $query->result_array();

		return [
			'result' => $result,
			'totalRecord' => count($result)
		];
	}
	function get_all_bed_reserved_status_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}elseif($selBranch>0){
		 $this->db->where('beds.branch_id',$selBranch);
		}
		
		 $this->db->select('beds.*,room.room_type,room.room_number, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('room', 'room.id=beds.room_id', 'left');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		 $this->db->where('beds.reserved','yes');
        
		$filter_branch_id   		= $request['columns'][1]['search']['value'];
		$filter_floor_id   		    = $request['columns'][2]['search']['value'];
		$filter_room_type   		= $request['columns'][3]['search']['value'];
		$filter_building_id   		= $request['columns'][4]['search']['value'];
		$filter_room_no   		    = $request['columns'][5]['search']['value'];
		$filter_bed_no   		    = $request['columns'][6]['search']['value'];
		
		if(!empty($filter_room_type) || !empty($filter_branch_id) || !empty($filter_floor_id) || !empty($filter_building_id) || !empty($filter_room_no) || !empty($filter_bed_no)){
			
			if(!empty($filter_branch_id)){
				$this->db->where('beds.branch_id', $filter_branch_id);
			}
			if(!empty($filter_floor_id)){
				$this->db->where('room.floor_id', $filter_floor_id);
			}
			if(!empty($filter_building_id)){
				$this->db->where('room.building_id', $filter_building_id);
			}
			if(!empty($filter_room_type)){
				$this->db->where('room.room_type', $filter_room_type);
			}
			if(!empty($filter_room_no)){
				$this->db->where('room.room_number', $filter_room_no);
			}
			if(!empty($filter_bed_no)){
				$this->db->like('beds.bed_number', $filter_bed_no);
			}
			if($branch_id>0){
			    $this->db->where('beds.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		}
	   	 $this->db->where('beds.status','active');
		 $this->db->order_by('beds.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('beds')->num_rows();

		$bed_reserved = $this->db->order_by($columns[$request['beds'][0]['column']], $request['beds'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('beds')
			->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $bed_reserved,
			'totalRecord' => $totalRecord
		];
	}

	   function add_bed_logs($params){
         $this->db->insert('bed_logs',$params);
         $id = $this->db->insert_id();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		return $id;
    }  

	
}
