<?php

 /**
 * Author: Harjinder SIngh
 * Desc:Search Controller
 *
 */
class Search extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Patient_model');
		$this->load->model('Appointment_model');
	    $this->load->model('Configuration_model');
        if(!$this->session->userdata('validated')){
			redirect('doctor/login/index');
		}
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){
      $UserGroupID = $this->session->userdata('group_id');
      $groupIds = array(3,10,12,19);
          if(isset($_POST) && count($_POST) > 0){
		    $select_option = html_escape($this->input->post('select_option'));
			if($select_option=='order_number'){
			 $search = html_escape($this->input->post('search'));
			 $branchId=$this->session->userdata('login_branch');
             $this->db->select('orders.*,branch.name as branch_name');
			 $this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
       if(in_array($UserGroupID, $groupIds)) {

       } else {
         if($branchId>0){
  		        $this->db->where('orders.branch_id', $branch_id);
  	         }
       }

			 $this->db->where('orders.id', $search);
			 $this->db->order_by('orders.id', 'desc');
			 $data['order'] = $this->db->get('orders')->result_array();
			 $data['_view'] = 'doctor/search/order';
			 $this->load->view('layouts/doctor/body',$data);

			}else{
		    $search = html_escape($this->input->post('search'));
			$branchId=$this->session->userdata('login_branch');
			$this->db->select('registration.id,registration.uhid,registration.patient,registration.gender,registration.age,registration.contact_number,registration.pin_code,registration.address,registration.tehsil,registration.city,registration.state');
			$this->db->join('appointment', 'appointment.patient_id=registration.id', 'LEFT');
			$this->db->join('patient', 'patient.patient_id=registration.id', 'LEFT');
      if(in_array($UserGroupID, $groupIds)) {

      } else {
        if($branchId>0){
    			$this->db->group_start();
    			$this->db->where('appointment.branch_id', $branchId);
    			$this->db->or_where('patient.branch_id', $branchId);
    			$this->db->group_end();
  		  }
      }

			if($select_option=='uhid'){
			 $this->db->where('registration.uhid', $search);
			}
			if($select_option=='phone'){
			 $this->db->where('registration.contact_number', $search);
			}
		   if($select_option=='patient_name'){
			 $this->db->where('registration.patient', $search);
			}
			$this->db->group_by('registration.uhid');
			$this->db->limit(100);
			$data['patientDetail'] = $this->db->get('registration')->result_array();
      // echo $this->db->last_query();
			$data['_view'] = 'doctor/search/index';
			$this->load->view('layouts/doctor/body',$data);
			}
			}else{
			$data['_view'] = 'doctor/search/index';
			$this->load->view('layouts/doctor/body',$data);
			}

	}


}
//End of Patient controller
