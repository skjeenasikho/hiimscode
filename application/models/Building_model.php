<?php
/**
 * Author: Sandeep Kumar
 * Desc: Building Model
 */
class Building_model extends CI_Model
{
    protected $building = 'building';
    
    function __construct(){
        parent::__construct();
    }
    
    /** Get building by id
     * @param $id - primary key to get record
     */
    function get_building($id){
        $result = $this->db->get_where($this->building, array('id' => $id))->row_array();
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
    function get_all_branch_building($branchId){
		$this->db->where('branch_id', $branchId);
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('building')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_all_building(){
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('building')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

}