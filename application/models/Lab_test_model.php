<?php
class Lab_test_model extends CI_Model {
    protected $patient = 'lab_tests';

    function __construct(){
        parent::__construct();
    }
    public function get_all_tests() {
        return $this->db->get('lab_tests')->result();
    }

    public function insert_test($data) {
        return $this->db->insert('lab_tests', $data);
    }

    public function update_test($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('lab_tests', $data);
    }

    public function delete_test($id) {
        $this->db->where('id', $id);
        return $this->db->delete('lab_tests');
    }

    public function get_patient_tests($patient_id) {
        $this->db->select('patient_lab_tests.*, lab_tests.test_name, lab_tests.test_fee');
        $this->db->from('patient_lab_tests');
        $this->db->join('lab_tests', 'lab_tests.id = patient_lab_tests.test_id');
        $this->db->where('patient_lab_tests.patient_id', $patient_id);
        return $this->db->get()->result();
    }

    public function assign_test_to_patient($data) {
        return $this->db->insert('patient_lab_tests', $data);
    }

    /** Get lab test by id
	 *@param $id - primary key to get record
	 *
     */
    function get_labtest($id){
        $result = $this->db->get_where('lab_tests',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    public function get_patient_lab_tests($patient_id) {
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.patient_id', $patient_id);
        return $this->db->get()->result();
    }

    public function get_patient_lab_tests_id($id){
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.patient_id', $id);
        $this->db->where('pt.invoice_id', NULL);
        return $this->db->get()->result_array();
        //return $this->db->get()->result();
    }
     public function update_patient_test($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('patient_lab_tests', $data);
    }

    public function get_patient_labtest_by_invoice_id($id){
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->join('lab_tests lt', 'lt.id = pt.test_id', 'left');
        $this->db->where('pt.invoice_id', $id);
        $this->db->where('pt.status','completed');
        $result = $this->db->get('patient_lab_tests pt')->result_array();

        // DB error check (as you had)
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        // add total count if you still want it in the returned array
        $total = count($result);
        // return both if needed: ['total' => $total, 'rows' => $result]
        return ['total' => $total, 'rows' => $result];
    }
    public function get_tpa_bill_patient_lab_tests($patient_id) {
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.patient_id', $patient_id);
        $this->db->where('pt.status','completed');
        //$this->db->where('pt.invoice_id', null);
         $this->db->where('pt.invoice_id IS NULL', null, false);
        return $this->db->get()->result();
    }

    public function get_tpa_bill_listing_patient_lab_tests($patient_id) {
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.patient_id', $patient_id);
        //$this->db->where('pt.invoice_id', null);
         $this->db->where('pt.invoice_id IS NULL', null, false);
        return $this->db->get()->result();
    }

     public function get_lab_test_by_id($id) {
        return $this->db
            ->select('pt.*')
            ->from('patient_lab_tests' . ' pt')
            ->where('pt.id', $id)
            ->get()
            ->row_array(); // or ->row() if you prefer object
    }

    public function update_lab_test($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('patient_lab_tests', $data);
    }
    public function delete_lab_test($id) {
        return $this->db->where('id', $id)->delete('patient_lab_tests');
    }

    public function get_tpa_bill_invoice_patient_lab_tests($invoice_id) {
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.invoice_id', $invoice_id);
        $this->db->where('pt.status','completed');
        return $this->db->get()->result();
    }

    public function get_edit_tpa_bill_listing_patient_lab_tests($invoice_id) {
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.invoice_id', $invoice_id);
        return $this->db->get()->result();
    }

    public function get_invoice_patient_lab_tests_id($id){
        $this->db->select('pt.*, lt.test_name, lt.test_fee');
        $this->db->from('patient_lab_tests' . ' pt');
        $this->db->join('lab_tests'. ' lt', 'lt.id = pt.test_id');
        $this->db->where('pt.invoice_id', $id);
        return $this->db->get()->result_array();
    }
    public function delete_softdeleted_lab_test($invoice_id)
	{
		if (!$invoice_id) {
			return false;
		}
		$this->db->where('invoice_id', $invoice_id);
		$this->db->where('status', 'softdelete');
		$result = $this->db->delete('patient_lab_tests');
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
    
}
