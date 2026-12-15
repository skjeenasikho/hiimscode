<?php

/**
 * Author: 
 * Desc:Sms Model
 */
class Sms_model extends CI_Model
{
	protected $sms = 'sms';
	
    function __construct(){
        parent::__construct();
    }
       /** Get all sms
	 *
     */
    function get_all_sms(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('sms')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
     /** Get sms by id
	 *@param $id - primary key to get record
	 *
     */
    function get_sms($id){
        $result = $this->db->get_where('sms',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 

      /** function to add new sms
	 *@param $params - data set to add record
	 *
     */
    function add_sms($params){
        $this->db->insert('sms',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
    /** function to update sms
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_sms($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('sms',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
}
?>