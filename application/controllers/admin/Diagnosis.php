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
		$userGroupID=$this->session->userdata('group_id');
		// 1 Admin 2 Branch Admin 8 Receptionist 
		$group=array(1,2,22);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of diagnosis table's index to get query
	 *
	 */
   function index($status =''){
        $last_segment = $this->uri->segment($this->uri->total_segments());

		$limit = 10;
        $data['diagnosis'] = $this->Diagnosis_model->get_diagnosis_list($status);
        $data['status'] = $last_segment;
		
        $data['_view'] = 'admin/diagnosis/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save diagnosis
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
	$params = array(
		    'name' => html_escape($this->input->post('name')),
		    'status'=>$this->input->post('status'),
		    'type'=>$this->input->post('type')
		    );		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['diagnosis'] = $this->Diagnosis_model->get_diagnosis($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Diagnosis_model->update_diagnosis($id,$params);
				$this->session->set_flashdata('success', 'Diagnosis updated successfully');
                redirect('admin/diagnosis/index');
            }else{
                $data['_view'] = 'admin/diagnosis/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $diagnosis_id = $this->Diagnosis_model->add_diagnosis($params);
				$this->session->set_flashdata('success', 'Diagnosis added successfully');
                redirect('admin/diagnosis/index');
            }else{  
			    $data['diagnosis'] = $this->Diagnosis_model->get_diagnosis(0);
                $data['_view'] = 'admin/diagnosis/form';
                $this->load->view('layouts/admin/body',$data);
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
            redirect('admin/diagnosis/index');
        }
        else
            show_error('The diagnosis you are trying to delete does not exist.');
    }
	
	/**
	 * Index Page for this medical report.
	 *
	 */
 function report_category(){  
 	    $data['medical_report'] = $this->Diagnosis_model->admin_get_medical_report_category_list(); 
		$data['_view'] = 'admin/medical_report_category/report_category';
		$this->load->view('layouts/admin/body',$data);
	}
 

  /**
     * Save Report category
	 *@param $id - primary key to update
	 *
     */
    function report_category_save($id=-1){   			
		$params = array(
				'category' => html_escape($this->input->post('category')),
				'description' => html_escape($this->input->post('description')),
				'status' => html_escape($this->input->post('status'))
			);
		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['medical_report'] = $this->Diagnosis_model->get_medical_report_category($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Diagnosis_model->update_medical_report_category($id,$params);
                $this->session->set_flashdata('success', 'updated successfully');
                redirect('admin/diagnosis/report_category');
            }else{
                $data['_view'] = 'admin/medical_report_category/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $medrepcat_id = $this->Diagnosis_model->add_medical_report_category($params);
                $this->session->set_flashdata('success', 'added successfully');
                redirect('admin/diagnosis/report_category');
            }else{  
			    $data['medical_report'] = $this->Diagnosis_model->get_medical_report_category(0);
                $data['_view'] = 'admin/medical_report_category/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
  
  /**
     * Details Report category
	 * @param $id - primary key to get record
	 *
     */
	function detail($id){
        $data['medical_report'] = $this->Diagnosis_model->get_medical_report_category($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/medical_report_category/detail';
        $this->load->view('layouts/admin/body',$data);
	}
	
}
//End of diagnosis controller