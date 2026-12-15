<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add_member_permission_model extends CI_Model {

    private $table = 'add_member_permission';

    public function __construct() {
        parent::__construct();
    }

    // Insert data
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }
    function add_member_permission($params){
        $this->db->insert('add_member_permission',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    // Update data by ID
    public function get_member_by_contact_no($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    function get_permission_by_contact_no($contact_no){
		$this->db->where('add_member_permission.contact_no',$contact_no);			
	    $result = $this->db->from("add_member_permission")->count_all_results();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
    
    function get_member_permission_byid($id){
		$this->db->select('
            add_member_permission.*,
            branch.name AS branch_name,
            permission_user.email AS permission_by_name,
            added_user.email AS added_by_name
        ');
		$this->db->join('branch', 'branch.id = add_member_permission.branch_id', 'left');
        $this->db->join('users AS permission_user', 'permission_user.id = add_member_permission.permission_by', 'left');
        $this->db->join('users AS added_user', 'added_user.id = add_member_permission.added_by', 'left');
		$this->db->where('add_member_permission.id',$id);			
	    $result = $this->db->get('add_member_permission')->row_array();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}

    // Get all records
    public function get_all()
    {
        $this->db->select('
            add_member_permission.*,
            branch.name AS branch_name,
            permission_user.email AS permission_by_name,
            added_user.email AS added_by_name
        ');
        $this->db->from('add_member_permission');
        $this->db->join('branch', 'branch.id = add_member_permission.branch_id', 'left');
        $this->db->join('users AS permission_user', 'permission_user.id = add_member_permission.permission_by', 'left');
        $this->db->join('users AS added_user', 'added_user.id = add_member_permission.added_by', 'left');
        $this->db->order_by('add_member_permission.id', 'desc');

        return $this->db->get()->result_array();
    }

    // Delete record by ID
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function get_today_permission($contact_no, $branch_id) {
    $this->db->select('*');
    $this->db->from('add_member_permission');
    $this->db->where('contact_no', $contact_no);
    $this->db->where('branch_id', $branch_id);
    $this->db->where('DATE(created_at)', date('Y-m-d'));
    $query = $this->db->get();

    return ($query->num_rows() > 0) ? $query->row_array() : null;
    }
}
