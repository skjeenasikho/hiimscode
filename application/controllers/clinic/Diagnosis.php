<?php

 /**
 * Author: Sandeep Kumar
 * Desc:diagnosis Controller
 *
 */
class Diagnosis extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Diagnosis_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of diagnosis table's index to get query
	 *
	 */
    function index(){
		$data['diagnosis'] = $this->Diagnosis_model->get_diagnosis_list();
		$data['_view'] = 'clinic/diagnosis/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save diagnosis
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		$params = array('name' => html_escape($this->input->post('name')));
		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['diagnosis'] = $this->Diagnosis_model->get_diagnosis($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Diagnosis_model->update_diagnosis($id,$params);
				$this->session->set_flashdata('success', 'Diagnosis updated successfully');
                redirect('clinic/diagnosis/index');
            }else{
                $data['_view'] = 'clinic/diagnosis/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $diagnosis_id = $this->Diagnosis_model->add_diagnosis($params);
				$this->session->set_flashdata('success', 'Diagnosis added successfully');
                redirect('clinic/diagnosis/index');
            }else{  
			    $data['diagnosis'] = $this->Diagnosis_model->get_diagnosis(0);
                $data['_view'] = 'clinic/diagnosis/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	
    /**
     * Deleting diagnosis
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $diagnosis = $this->Diagnosis_model->get_diagnosis($id);

        // check if the diagnosis exists before trying to delete it
        if(isset($diagnosis['id'])){
            $this->Diagnosis_model->delete_diagnosis($id);
            redirect('clinic/diagnosis/index');
        }
        else
            show_error('The diagnosis you are trying to delete does not exist.');
    }
	
}
//End of diagnosis controller