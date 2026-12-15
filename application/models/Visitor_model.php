<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visitor_model extends CI_Model {

    protected $visitors = 'visitors';

    public function __construct() {
        parent::__construct();
    }

    public function insert_visitor($data) {
        return $this->db->insert('visitors', $data);
    }

    public function get_all_visitors() {
        $this->db->order_by('visit_date', 'DESC');
        return $this->db->get('visitors')->result_array();
    }

    public function get_visitor($id) {
        return $this->db->get_where('visitors', ['id' => $id])->row_array();
    }

    public function update_visitor($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('visitors', $data);
    }

    public function delete_visitor($id) {
        $this->db->where('id', $id);
        return $this->db->delete('visitors');
    }
}
