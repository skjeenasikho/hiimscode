<?php

/**
 * Author: Amirul Momenin
 * Desc:Room Model
 */
class Room_model extends CI_Model
{
	protected $room = 'room';

    function __construct(){
        parent::__construct();
    }

    /** Get room by id
	 *@param $id - primary key to get record
	 *
     */
    function get_room($id){
        $result = $this->db->get_where('room',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all room
	 *
     */
    function get_all_room(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_rooms(){
		
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit room
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_room($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Count room rows
	 *
     */
	function get_count_room(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
       $result = $this->db->from("room")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new room
	 *@param $params - data set to add record
	 *
     */
    function add_room($params){
        $this->db->insert('room',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update room
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_room($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('room',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete room
	 *@param $id - primary key to delete record
	 *
     */
    function delete_room($id){
        $status = $this->db->delete('room',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	 // function to add patient room
	    function add_patient_room($params){
        $this->db->insert('patient_room',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	// Room availablity update
    function update_room_availablity($data){
		 if(!empty($data['old_room_id'])){
		  $old_room_id=$data['old_room_id'];
		  $details=$this->get_room($old_room_id);
		  $booked=$details['booked']-1;
		  $available=$details['available']+1;
	      $params=array('booked'=>$booked, 'available'=>$available);
		  $this->db->where('id',$old_room_id);
          $status = $this->db->update('room',$params);
		 }
		if(!empty($data['room_id'])){
		  $room_id=$data['room_id'];
		  $details=$this->get_room($room_id);
		  if($data['type']=='booked'){
		    $booked=$details['booked']+1;
		    $available=$details['available']-1;
		  }elseif($data['type']=='cancel'){
		    $booked=$details['booked']-1;
		    $available=$details['available']+1;
		 }
         $params=array('booked'=>$booked, 'available'=>$available);
		 $this->db->where('id',$room_id);
         $status = $this->db->update('room',$params);
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		  return $status;
	   }else{
		 echo 'Error! Error Code please check perameter';
			exit;
	   }
    }

	 /** Get patient room by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_room($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_room',array('patient_id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 /** Get patient room list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_room_list($id){
		//$this->db->order_by('id', 'desc');
	    //$result = $this->db->get_where('patient_room',array('patient_id'=>$id))->result_array();
		$this->db->select('patient_room.*, room.building_id AS building_id'); // Add other room columns if needed
		$this->db->from('patient_room');
		$this->db->join('room', 'room.id = patient_room.room_id', 'left');
		$this->db->where('patient_room.patient_id', $id);
		$this->db->order_by('patient_room.id', 'desc');
		$result = $this->db->get()->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	  // Get all floor
    function get_all_floor(){
        $this->db->order_by('sort', 'asc');
        $result = $this->db->get('floor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get floor by id
	 *@param $id - primary key to get record
	 *
     */
    function get_floor($id){
        $result = $this->db->get_where('floor',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	/** Get room by branch and floor by id
	 *@param $id - primary key to get record
	 *
     */
    function get_room_by_branch_floor($branch_id,$floor_id){
        $result = $this->db->get_where('room',array('branch_id'=>$branch_id,'floor_id'=>$floor_id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** function to update room
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_room($id,$params){
        $this->db->where('patient_id',$id);
        $status = $this->db->update('patient_room',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		    /** Get all OPD room
	 *
     */
    function get_opd_room_list(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('opd_room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get OPD room by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_room($id){
        $result = $this->db->get_where('opd_room',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	    /** function to add new opd room
	 *@param $params - data set to add record
	 *
     */
    function add_opd_room($params){
        $this->db->insert('opd_room',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update opd room
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_opd_room($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('opd_room',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function check_opd_room($room_no,$branch_id){
		$this->db->where('branch_id', $branchId);
		$this->db->where('room_no', $room_no);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('opd_room')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	 /** Get branch building
	 *
     */
    function get_branch_building(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('building')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_all_total_room_status_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('room.branch_id',$branchId);	
		}elseif($selBranch>0){
		 $this->db->where('room.branch_id',$selBranch);
		}
		
		 $this->db->select('room.*, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('branch', 'branch.id=room.branch_id', 'left');
		 
        
		$filter_branch_id   		= $request['columns'][1]['search']['value'];
		$filter_building_id   		= $request['columns'][2]['search']['value'];
		$filter_floor_id   		    = $request['columns'][3]['search']['value'];
		$filter_room_type   		= $request['columns'][4]['search']['value'];
		$filter_room_no   		    = $request['columns'][5]['search']['value'];
		
		
		if(!empty($filter_room_type) || !empty($filter_branch_id) || !empty($filter_floor_id) || !empty($filter_building_id) || !empty($filter_room_no) ){
			
			if(!empty($filter_branch_id)){
				$this->db->where('room.branch_id', $filter_branch_id);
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
			if($branch_id>0){
			    $this->db->where('room.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('room.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		}
	   	 $this->db->where('room.status','active');
		 $this->db->order_by('room.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('room')->num_rows();

		$total_room = $this->db->order_by($columns[$request['room'][0]['column']], $request['room'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('room')
			->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $total_room,
			'totalRecord' => $totalRecord
		];
	}
	function get_total_rooms_status(){
		
		$branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}
		
		 $this->db->select('room.*, branch.name as branch_name,floor.floor as floor_name,building.name as building_name');
		 $this->db->join('floor', 'floor.id=room.floor_id', 'left');
		 $this->db->join('building', 'building.id=room.building_id', 'left');
		 $this->db->join('branch', 'branch.id=room.branch_id', 'left');
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('beds.branch_id', $branch_id);
				$this->db->group_end();
				
		   }
		 $this->db->where('room.status','active');
		 $this->db->order_by('room.floor_id', 'ASC');
		 $this->db->order_by('room.room_number', 'ASC');
        $totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('room')->num_rows();

		$total_room = $this->db->get('room')
			->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $total_room,
			'totalRecord' => $totalRecord
		];
	}
	
   function count_room_bed_capacity($branch_id, $floor_id, $room_id){
		 $this->db->where('beds.branch_id',$branch_id);	
		 $this->db->where('beds.floor_id',$floor_id);	
		 $this->db->where('beds.room_id',$room_id);	
		 $this->db->where('beds.status','active');	
		 return $this->db->get('beds')->num_rows();
      }

	  	function count_room_active_beds($roomID){ 
			$activeRooms=$this->db->where(['room_id'=>$roomID,'status'=>'active'])->from("beds")->count_all_results();
			return $activeRooms;
	     }
	function get_patient_detail_room_list($id){
		//$this->db->order_by('id', 'desc');
	    //$result = $this->db->get_where('patient_room',array('patient_id'=>$id))->result_array();
		$this->db->select('patient_room.*, room.building_id AS building_id,room.room_type, room.room_number, nurse.name,beds.bed_number,floor.floor'); // Add other room columns if needed
		$this->db->from('patient_room');
		$this->db->join('room', 'room.id = patient_room.room_id', 'left');
		$this->db->join('nurse', 'nurse.id = patient_room.room_attendant_id', 'left');
		$this->db->join('beds', 'beds.id = patient_room.bed_number', 'left');
		$this->db->join('floor', 'floor.id = patient_room.floor_id', 'left');
		$this->db->where('patient_room.patient_id', $id);
		$this->db->order_by('patient_room.id', 'desc');
		$result = $this->db->get()->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

}
