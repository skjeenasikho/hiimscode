<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Lead extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
        $this->load->model('Logs_model');		
		$this->load->model('Followup_model');
		$this->load->model('Patient_model');		
		$this->load->model('Patient_followup_logs_model');		
		if(!$this->session->userdata('validated')){
				redirect('team/login/index');
		}  
		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function index(){ 
        $data['lead'] = $this->Followup_model->get_assign_lead();	
        $data['_view'] = 'team/lead/index';
        $this->load->view('layouts/team/body',$data);
    }	
	
		/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function detail($id){
	    $UserloginID        = $this->session->userdata('id');
        $data['lead']       = $this->Followup_model->get_lead_detail($id);
        $uhid               = $data['lead']['uhid'];
        $data['lead_logs']  = $this->Patient_followup_logs_model->get_lead_logs($uhid,$UserloginID);	
		$data['id']         = $id;
	    $data['_view'] = 'team/lead/details';
	    $this->load->view('layouts/team/body',$data);
	}	
	
	/**
     * Search manager lead follow up
	 * @param $start - Starting of appointment table's index to get query
     */
	function search(){		
		if($this->input->post()){
		  $from_date =$this->input->post('from_date');
		  $to_date =$this->input->post('to_date');			 		
		
		$userId=$this->session->userdata('id');
	    $this->db->select('followup_patient_list.*, register.patient,register.doctor_id,register.gender,register.age,register.contact_number,register.city,register.state, users.name as assignUserName, manager_agents.manager_id');
        $this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
        $this->db->join('users', 'users.id=followup_patient_list.assign_user_id', 'left');
		$this->db->join('manager_agents', 'manager_agents.agent_id=followup_patient_list.assign_user_id', 'left');
        $this->db->where('followup_patient_list.status !=','closed');
        $this->db->where('manager_agents.manager_id',$userId);		
	    if(!empty($from_date)){
		 $this->db->where('followup_patient_list.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('followup_patient_list.created_at <=', $to_date." 23:59:59");	
		}
		$this->db->order_by('followup_patient_list.id', 'desc');	
        $data['lead'] = $this->db->get('followup_patient_list')->result_array();
	  	 		 
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
		$data['_view'] = 'team/lead/index';
        $this->load->view('layouts/team/body',$data);
		}
	}
	
   /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function close(){ 
        $data['lead'] = $this->Followup_model->get_close_lead();	
        $data['_view'] = 'team/lead/close';
        $this->load->view('layouts/team/body',$data);
    }
	
		/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function close_detail($id){
        $data['lead'] = $this->Followup_model->get_lead_detail($id);	
		$data['id'] = $id;
	    $data['_view'] = 'team/lead/close_details';
	    $this->load->view('layouts/team/body',$data);
	}
	
		/**
     * Search manager lead follow up
	 * @param $start - Starting of appointment table's index to get query
     */
	function search_close(){		
		if($this->input->post()){
		  $from_date =$this->input->post('from_date');
		  $to_date =$this->input->post('to_date');			 		
		
		$userId=$this->session->userdata('id');
	    $this->db->select('followup_patient_list.*, register.patient,register.doctor_id,register.gender,register.age,register.contact_number,register.city,register.state, users.name as assignUserName, manager_agents.manager_id');
        $this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
        $this->db->join('users', 'users.id=followup_patient_list.assign_user_id', 'left');
		$this->db->join('manager_agents', 'manager_agents.agent_id=followup_patient_list.assign_user_id', 'left');
        $this->db->where('followup_patient_list.status','closed');
        $this->db->where('manager_agents.manager_id',$userId);		
	    if(!empty($from_date)){
		 $this->db->where('followup_patient_list.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('followup_patient_list.created_at <=', $to_date." 23:59:59");	
		}
		$this->db->order_by('followup_patient_list.id', 'desc');	
        $data['lead'] = $this->db->get('followup_patient_list')->result_array();
		
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
		$data['_view'] = 'team/lead/close';
        $this->load->view('layouts/team/body',$data);
		}
	}
	
	 function close_lead_followup(){
	 if($this->input->post()){
		 $id =$this->input->post('followup_id');
		 $param=array(
		  'remark'=>$this->input->post('lead_remark'),
		  'status'=>'closed',
		  );
		$this->db->set($param);
        $status=$this->Followup_model->update_patient_followup($id,$param);
		 $this->session->set_flashdata('success', 'Followup closed successfully');
		 redirect('team/lead/index');	
	 }		 
		
	}	
}
//End of Appointment Follo Up controller