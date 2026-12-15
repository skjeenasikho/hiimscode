<?php
class Feedback extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Feedback_model');
		if(! $this->session->userdata('validated')){
				redirect('doctor/login/index');
		}  
    } 

	// therapy Feedback
    function therapy(){
		$data['therapy'] = $this->Feedback_model->get_therapy_feedback_list();		
        $data['_view'] = 'doctor/feedback/therapy';
        $this->load->view('layouts/doctor/body',$data);
    }

	 // get Detail
	 function therapy_details($id){
        $data['therapy'] = $this->Feedback_model->get_therapy_details($id);
        // print_r($data['therapy']);
		// die;
		$data['id'] = $id;
        $data['_view'] = 'doctor/feedback/therapy_details';
        $this->load->view('layouts/doctor/body',$data);
	}
	
//  save
    function save($id=-1){   	
		$params = array(
			 'status' => html_escape($this->input->post('status')),
			);					    
		 
		//update		
		if(isset($id) && $id>0){
			$data['therapy'] = $this->Feedback_model->get_therapy_details($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Feedback_model->update_therapy_feedback($id,$params);
				$this->session->set_flashdata('success', ' updated successfully');
                redirect('doctor/feedback/therapy');
            }
        }
    } 
	
	// Discharge Feedback
	function discharge(){
		$data['discharge'] = $this->Feedback_model->get_discharge_feedback_list();		
        $data['_view'] = 'doctor/feedback/discharge';
        $this->load->view('layouts/doctor/body',$data);
    }

	 // get Detail
	 function discharge_details($id){
        $data['discharge'] = $this->Feedback_model->get_discharge_details($id);
        // print_r($data['discharge']);
		// die;
		$data['id'] = $id;
        $data['_view'] = 'doctor/feedback/discharge_details';
        $this->load->view('layouts/doctor/body',$data);
	}

	//  Discharge save
function discharge_save($id=-1){   	
	 $params = array(
	   'status' => html_escape($this->input->post('status')),
	 );					    
	 
	//update		
	if(isset($id) && $id>0){
		$data['discharge'] = $this->Feedback_model->get_discharge_details($id);
		if(isset($_POST) && count($_POST) > 0){   
			$this->Feedback_model->update_discharge_feedback($id,$params);
			$this->session->set_flashdata('success', ' updated successfully');
			redirect('doctor/feedback/discharge');
		}
	}
} 
    
}