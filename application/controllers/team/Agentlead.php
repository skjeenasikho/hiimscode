<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Agentlead extends CI_Controller{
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
		$this->load->model('Agent_followup_model');
		$this->load->model('Patient_model');		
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
        $data['lead'] = $this->Agent_followup_model->get_my_follow_up();	
        $data['_view'] = 'team/agentlead/index';
        $this->load->view('layouts/team/body',$data);
    }
	
	  /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function close(){ 
        $data['lead'] = $this->Agent_followup_model->get_my_close_lead();	
        $data['_view'] = 'team/agentlead/close_lead';
        $this->load->view('layouts/team/body',$data);
    }
	
	/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['lead'] = $this->Agent_followup_model->get_lead_detail($id);	
		$data['id'] = $id;
		if($data['lead']['status']=='closed'){
		$data['_view'] = 'team/agentlead/close_details';	
		}else{
        $data['_view'] = 'team/agentlead/details';
		}
        $this->load->view('layouts/team/body',$data);
	}
	
	
	
	/**
     * Search appointment follow up
	 * @param $start - Starting of appointment table's index to get query
     */
	function search(){		
		if($this->input->post()){
		$from_date =$this->input->post('from_date');
		$to_date =$this->input->post('to_date');			 		
	    $userId=$this->session->userdata('id');
		$this->db->select('followup_patient_list.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state, branch.name as branch_name');
		$this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
		$this->db->join('branch', 'branch.id=register.branch_id', 'left');
		$this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status !=', 'closed');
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
		$data['_view'] = 'team/agentlead/index';
        $this->load->view('layouts/team/body',$data);
		}
	}
	
	/**
     * Search appointment follow up
	 * @param $start - Starting of appointment table's index to get query
     */
	function close_search(){		
		if($this->input->post()){
		$from_date =$this->input->post('from_date');
		$to_date =$this->input->post('to_date');			 		
	    $userId=$this->session->userdata('id');
		$this->db->select('followup_patient_list.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state, branch.name as branch_name');
		$this->db->join('registration as register', 'register.uhid=followup_patient_list.uhid', 'left');
		$this->db->join('branch', 'branch.id=register.branch_id', 'left');
		$this->db->where('followup_patient_list.assign_user_id', $userId);
		$this->db->where('followup_patient_list.status ', 'closed');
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
		$data['_view'] = 'team/agentlead/index';
        $this->load->view('layouts/team/body',$data);
		}
	}

	function agent_followup_process(){
      if($this->input->post()){
		 $next_followup_date =$this->input->post('next_followup_date');
		 $id =$this->input->post('followup_id');
		 $getFollow=$this->db->get_where('patient_followup',array('id'=>$id))->row_array();
		 $param=array(  
		 'remark' => $this->input->post('followup_remark'),
		 'completed_date' => date('Y-m-d'),
		 'status'=>'closed',
	    );
		 $this->db->set($param);
		 $status=$this->Agent_followup_model->update_agent_lead($id,$param);
		 if($status!='' && $next_followup_date!=''){
		  
		  $leadParams=array(	 
		   'followup_id'=>$getFollow['followup_id'],
		   'uhid'=>$getFollow['uhid'],
		   'followup_date'=>$next_followup_date,
		  );
		 $result=$this->Agent_followup_model->add_agent_lead($leadParams);
		 }
		 $this->session->set_flashdata('success', 'Followup updated successfully');
		 redirect('team/agentlead/details/'.$getFollow['followup_id']);	  
	    
      }
	}
	
	function add_agent_followup(){
      if($this->input->post()){
		 $followup_id = $this->input->post('followup_id');
		 $next_followup_date =$this->input->post('next_followup_date');
		 $param=array(  
		 'followup_id' => $followup_id,
		 'uhid' => $this->input->post('followup_uhid'),
		 'followup_date' => date('Y-m-d'),
		 'remark' => $this->input->post('followup_remark'),
		 'completed_date' => date('Y-m-d'),
		 'status'=>'closed',
	    );
		 $result=$this->Agent_followup_model->add_agent_lead($param);
		 if($result!='' && $next_followup_date!=''){
		  $leadParams=array(	 
		   'followup_id'=>$followup_id,
		   'uhid'=>$this->input->post('followup_uhid'),
		   'followup_date'=>$next_followup_date,
		  );
		 $result=$this->Agent_followup_model->add_agent_lead($leadParams);
	    }
	     $this->session->set_flashdata('success', 'Followup added successfully');
		 redirect('team/agentlead/details/'.$followup_id);	
      }
	}
	
	 function close_agent_followup(){
	 if($this->input->post()){
		 $id =$this->input->post('followup_id');
		 $param=array(
		  'remark'=>$this->input->post('lead_remark'),
		  'status'=>'closed',
		  );
		$this->db->set($param);
        $status=$this->Agent_followup_model->update_patient_followup($id,$param);
		 $this->session->set_flashdata('success', 'Followup closed successfully');
		 redirect('team/agentlead/index');	
	 }		 
		
	} 
	
}
//End of Appointment Follo Up controller