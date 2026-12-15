<?php

/**
 * Developer: Sandeep Kumar
 * Desc:Configuration Model
 */
class Configuration_model extends CI_Model
{
	protected $configuration = 'configuration';	
	
    function __construct(){
        parent::__construct();
    }
	
	 /** Get configurations 
	 *@param $id - primary key to get record
	 *
     */
    function get_configuration(){
		$this->db->order_by('id', 'desc');
     	$result = $this->db->get('configuration')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to update configuration
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_configuration($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('configuration',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	
    /** Get configurations by id
	 *@param $id - primary key to get record
	 *
     */
    function get_configuration_approval($id){
		$this->db->order_by('id', 'desc');
     	$result = $this->db->get_where('configuration_discount_approval',array('id'=>$id))->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get configurations by id
	 *@param $id - primary key to get record
	 *
     */
    function get_configuration_approval_list(){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('configuration_discount_approval')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 

    /** function to add new configuration
	 *@param $params - data set to add record
	 *
     */
    function add_configuration_approval($params){
        $this->db->insert('configuration_discount_approval',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update configuration_discount_approval
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_configuration_approval($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('configuration_discount_approval',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
 /** Get branch configurations setting by id
	 *@param $id - primary key to get record
	 *
     */
    function check_configuration_approval_exist($username){
	 	$result = $this->db->get_where('configuration_discount_approval',array('discount_approval_username'=>$username))->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
	  /** Get configurations by id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_configuration_approval($branchID){
		$this->db->order_by('id', 'desc');
		$this->db->where('branch_id', $branchID);
        $result = $this->db->get('configuration_discount_approval')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	  function get_access_network(){
	    $this->db->select('networkips, network_bypass');
		$this->db->order_by('id', 'desc');
     	$result = $this->db->get('configuration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function getClientIp(){
		$ip_address	 = '';
		if (!empty($_SERVER['HTTP_CLIENT_IP']))   
		  {
			$ip_address = $_SERVER['HTTP_CLIENT_IP'];
		  }
		//whether ip is from proxy
		elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))  
		  {
			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
		  }
		//whether ip is from remote address
		else
		  {
			$ip_address = $_SERVER['REMOTE_ADDR'];
		  }
		return str_replace(".","",$ip_address);
     }
      
     function get_user_previous_entry_permission(){
		$userId=$this->session->userdata['id'];
		$this->db->select('previous_entry_permission');
		$this->db->where('id',$userId);
		$result = $this->db->get('users')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['previous_entry_permission'];
    }
	
}
