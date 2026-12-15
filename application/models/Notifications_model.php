<?php

/**
 * Author: 
 * Desc:Notifications Model
 */
class Notifications_model extends CI_Model
{
	protected $notifications = 'notifications';
	
    function __construct(){
        parent::__construct();
    }
       /** Get all notifications
	 *
     */
    function get_all_notifications(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('notifications')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
     /** Get notifications by id
	 *@param $id - primary key to get record
	 *
     */
    function get_notifications($id){
        $result = $this->db->get_where('notifications',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 

      /** function to add new notifications
	 *@param $params - data set to add record
	 *
     */
    function add_notifications($params){
        $this->db->insert('notifications',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
    /** function to update notifications
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_notifications($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('notifications',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	public function get_latest()
	{
		$today = date('Y-m-d');

		$this->db->from('notifications');
		$this->db->where('status', 'active');
		$this->db->where('start_date <=', $today);
		$this->db->where('end_date >=', $today);
		$this->db->order_by('start_date', 'DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		return $query->row_array(); // return as associative array
	}
	public function get_today_notifications_by_role($groupId)
	{
		$today = date('Y-m-d');
		$this->db->where("FIND_IN_SET('$groupId', role_id) >", 0);
		$this->db->where('DATE(start_date) <=', $today);
		$this->db->where('DATE(end_date) >=', $today);
		$this->db->where('status', 'active');
		$this->db->order_by('created_at', 'DESC');
		$query = $this->db->get('notifications');

		return $query->row_array(); // return only the latest
	}

}
?>