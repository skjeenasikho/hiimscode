<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Token_counter_model extends CI_Model {

    protected $token_counters = 'token_counters';

    public function __construct() {
        parent::__construct();
    }

    public function insert_token_counter($data) {
        return $this->db->insert('token_counters', $data);
    }

}