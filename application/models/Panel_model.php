<?php

/**
 * Author:
 * Desc:Panel Model
 */
class Panel_model extends CI_Model
{
	protected $panel = 'panel';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get all panel
	 *
     */
    function get_all_panel(){
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('panel')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new panel
	 *@param $params - data set to add record
	 *
     */
    function add_panel($params){
        $this->db->insert('panel',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** Get panel by id
	 *@param $id - primary key to get record
	 *
     */
    function get_panel($id){
        $result = $this->db->get_where('panel',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to update panel
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_panel($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('panel',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	 

}
	 
	