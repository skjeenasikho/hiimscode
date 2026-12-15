<?php

/**
 * Author: Sandeep Kumar
 * Desc:Department Model
 */
class Diagnosis_model extends CI_Model
{
	protected $department = 'diagnosis';

    function __construct(){
        parent::__construct();
    }

    /** Get diagnosis by id
	 *@param $id - primary key to get record
	 *
     */
    function get_diagnosis($id){
        $result = $this->db->get_where('diagnosis',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all department
	 *
     */
   function get_diagnosis_list($status = ''){
		return $this->get_parent_diagnosis_list();
        $this->db->where('parent_id', 0);
        if(empty($status)){
            $this->db->where('status', 'active');
        }else{
           $this->db->where('status', $status);
        }
        $this->db->order_by('name', 'ASC');
        $result = $this->db->get('diagnosis')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new diagnosis
	 *@param $params - data set to add record
	 *
     */
    function add_diagnosis($params){
        $this->db->insert('diagnosis',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update diagnosis
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_diagnosis($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('diagnosis',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete diagnosis
	 *@param $id - primary key to delete record
	 *
     */
    function delete_diagnosis($id){
        $status = $this->db->delete('diagnosis',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		    /** Get all medical report category list
	 *
     */
    function get_medical_report_category_list(){
		$this->db->where('status','active');
        $this->db->order_by('id', 'ASC');
        $result = $this->db->get('medical_report_category')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		    /** Get medical report category by id
	 *
     */
    function get_medical_report_category_byid($catid){
		$this->db->where('id',$catid);
	    $this->db->order_by('id', 'ASC');
        $result = $this->db->get('medical_report_category')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

   // ......................Medical Category Report.......................

 /** Get Report category by id
	 *@param $id - primary key to get record
	 *
     */
    function get_medical_report_category($id){
        $result = $this->db->get_where('medical_report_category',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** Get all Report category
	 *
     */
    function admin_get_medical_report_category_list(){
        $this->db->order_by('id', 'ASC');
        $result = $this->db->get('medical_report_category')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

/** function to add new Report category
	 *@param $params - data set to add record
	 *
     */
    function add_medical_report_category($params){
        $this->db->insert('medical_report_category',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update Report category
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_medical_report_category($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('medical_report_category',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }


		/** Get get_parent_diagnosis_list
	*
		*/
	 function get_parent_diagnosis_list(){
        //$this->db->order_by('name', 'ASC');
        $this->db->where('parent_id !=', 0);
        $this->db->where('status', 'active');
		// $this->db->where('type', 'agent');
		$this->db->order_by('sort', 'ASC');
		 $result = $this->db->get('diagnosis')->result_array();
    	 $db_error = $this->db->error();
    	 if (!empty($db_error['code'])){
    		 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
    		 exit;
    	 }
        return $result;
	 }
}
