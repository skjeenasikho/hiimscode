<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Module_model extends CI_Model {

    protected $module_settings = 'module_settings';

    public function __construct() {
        parent::__construct();
    }

    public function insert_module($data) {
        return $this->db->insert('module_settings', $data);
    }

    public function get_all_modules()
    {
        $this->db->select('*');
        $this->db->from('module_settings');
        $this->db->order_by('id','desc');         
        $query = $this->db->get(); 
        if($query->num_rows() != 0)
        {
            return $query->result_array();
        }
        else
        {
            return false;
        }
    }
    
    public function count_all_modules(){
        $this->db->from('module_settings');
        $count = $this->db->count_all_results();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    
        return $count;
    }

    public function get_module($id){
        $result = $this->db->get_where('module_settings',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 

    public function get_module_branches($group_id){
        $result = $this->db->get_where('module_settings',array('group_id'=>$group_id, 'status' => '0'))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    public function update_module($params, $id) {
        $this->db->where('id', $id); 
        $this->db->update('module_settings', $params); 
    
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    
        return $this->db->affected_rows();
    }

}