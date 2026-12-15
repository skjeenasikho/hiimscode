<?php

/**
 * Author: Sandeep Kumar
 * Desc:Diet Model
 */
class Diet_model extends CI_Model
{
	protected $diet = 'diet_master';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get diet by id
	 *@param $id - primary key to get record
	 *
     */
    function get_diet($id){
        $result = $this->db->get_where('diet_master',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all diet
	 *
     */
    function get_all_diet(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('diet_master')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit diet
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_diet(){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('diet_master')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count diet rows
	 *
     */
	function get_count_diet(){
       $result = $this->db->from("diet_master")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** function to add new diet
	 *@param $params - data set to add record
	 *
     */
    function add_diet($params){
        $this->db->insert('diet_master',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update diet
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_diet($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('diet_master',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
    /** function to delete diet
	 *@param $id - primary key to delete record
	 *
     */
    function delete_diet($id){
        $status = $this->db->delete('diet',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	
	   /** function to add patient diet
	 *@param $params - data set to add record
	 *
     */
    function add_patient_diet($params){
        $this->db->insert('patient_diet',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	
	 /** Get patient diet
	 *
     */
    function get_patient_diet($patient_id){
		$this->db->where('patient_id', $patient_id);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_diet')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		   /** Get branch diet
	 *
     */
    function get_branch_diet($branch_id){
		$this->db->where('branch_id', $branch_id);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('diet')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    		/** Get diet category list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_diet_category_list(){
		$this->db->where('parent_id', 0);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('diet_master')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function get_diagnosis_diet_list(){
 	   $this->db->order_by('id', 'ASC');
       $result = $this->db->get('diagnosis_diet')->result_array();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
		/** Get limit diet
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_diet_by_parent_id($parentID){
		$this->db->where('parent_id',$parentID);
		$this->db->order_by('id', 'ASC');
        $result = $this->db->get('diet_master')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		   /** function to add diagnosis diet
	 *@param $params - data set to add record
	 *
     */
    function add_diagnosis_diet($params){
        $this->db->insert('diagnosis_diet',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	   /** function to update diagnosis diet
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_diagnosis_diet($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('diagnosis_diet',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	   /** Get diet by id
	 *@param $id - primary key to get record
	 *
     */
    function get_diagnosis_diet($id){
        $result = $this->db->get_where('diagnosis_diet',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	   /** Get diet by id
	 *@param $id - primary key to get record
	 *
     */
    function get_diagnosis_diet_diag_id($id){
        $result = $this->db->get_where('diagnosis_diet',array('diagnosis_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 

	 /** Get patient diet schedule detail by id 
	 *
     */
    function get_patient_diet_schedule_byid($id){
		$this->db->where('id', $id);
		$this->db->order_by('id', 'ASC');
        $result = $this->db->get('patient_diet')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	   /** function to update diagnosis diet
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_diet_byid($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_diet',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function get_diet_by_parent_id_name($parentID){
		$this->db->where('parent_id',$parentID);
		$this->db->group_by('id');
        $result = $this->db->get('diet_master')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** Get patient diet
	 *
     */
    function get_patient_detail_diet($patient_id){
		$this->db->select('patient_diet.*');
		//$this->db->join('doctor', 'doctor.id = patient_diet.doctor_id', 'left');
		$this->db->where('patient_id', $patient_id);
		$this->db->order_by('patient_diet.id', 'desc');
		$result = $this->db->get('patient_diet')->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		// Process each record to fetch diet details
		foreach ($result as &$row) {
			$diet_ids = explode(',', $row['diet_detail']);
			$diet_ids = array_map('trim', $diet_ids); // Clean whitespace

			if (!empty($diet_ids)) {
				$this->db->select('id, diet'); // Adjust columns as per your diet_master schema
				$this->db->where_in('id', $diet_ids);
				$diet_details = $this->db->get('diet_master')->result_array();
				$row['diet_detail_info'] = $diet_details;
			} else {
				$row['diet_detail_info'] = [];
			}
		}

		return $result;
	}
}
