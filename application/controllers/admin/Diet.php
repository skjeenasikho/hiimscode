<?php

 /**
 * Author: Sandeep Kumar
 * Desc:diet Controller
 *
 */
class Diet extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Diet_model');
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
	 *@param $start - Starting of diet table's index to get query
	 *
	 */
    function index(){
        $data['diet'] = $this->Diet_model->get_limit_diet();	
	    $data['_view'] = 'admin/diet/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save diet
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		$params = array(
			'parent_id' => html_escape($this->input->post('category')),
			'diet' => html_escape($this->input->post('diet')),
			'remark' => html_escape($this->input->post('remark')),
		 );											    
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['diet'] = $this->Diet_model->get_diet($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Diet_model->update_diet($id,$params);
                redirect('admin/diet/index');
            }else{
                $data['_view'] = 'admin/diet/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $company_id = $this->Diet_model->add_diet($params);
                redirect('admin/diet/index');
            }else{  
			    $data['diet'] = $this->Diet_model->get_diet(0);
                $data['_view'] = 'admin/diet/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
	/**
     * Details diet
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['diet'] = $this->Diet_model->get_diet($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/diet/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting diet
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $diet = $this->Diet_model->get_diet($id);

        // check if the diet exists before trying to delete it
        if(isset($diet['id'])){
            $this->Diet_model->delete_diet($id);
            redirect('admin/diet/index');
        }
        else
            show_error('The diet you are trying to delete does not exist.');
    }
	
	    /**
	 * Index Page for this controller.
	 *@param $start - Starting of diet table's index to get query
	 *
	 */
    function diagnosis(){
        $data['diet'] = $this->Diet_model->get_diagnosis_diet_list();	
	    $data['_view'] = 'admin/diet/diagnosis';
        $this->load->view('layouts/admin/body',$data);
    }
	
	
		 /**
     * Save diagnosis diet
	 *@param $id - primary key to update
	 *
     */
    function diagnosis_save($id=-1){   
		$params = array(
			'diagnosis_id' => html_escape($this->input->post('diet_diagnosis')),
			'diet_schedule' => html_escape($this->input->post('diet_schedule')),
			'diet_detail' => implode(', ', html_escape($this->input->post('dietDetail'))),
			'instructions' => html_escape($this->input->post('instructions'))
		 );											    
		 //print_r($params); 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['diagnosis'] = $this->Diet_model->get_diagnosis_diet($id); 
	        if(isset($_POST) && count($_POST) > 0){   
                $this->Diet_model->update_diagnosis_diet($id,$params);
                redirect('admin/diet/diagnosis');
            }else{
                $data['_view'] = 'admin/diet/diagnosis_form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
			    $diagnosisData = $this->Diagnosis_model->get_diagnosis($params['diagnosis_id']);
			    $params['diagnosis_name']=$diagnosisData['name'];
				$company_id = $this->Diet_model->add_diagnosis_diet($params);
                redirect('admin/diet/diagnosis');
            }else{  
			    $data['diet'] = $this->Diet_model->get_diagnosis_diet(0);
                $data['_view'] = 'admin/diet/diagnosis_form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
		    /**
	 * Index Page for this controller.
	 *@param $start - Starting of diet table's index to get query
	 *
	 */
    function diagnosis_search(){
        $diagnosis_id = html_escape($this->input->post('diet_diagnosis'));
		$this->db->where('diagnosis_id',$diagnosis_id);
		$this->db->order_by('id', 'ASC');
        $data['diet'] = $this->db->get('diagnosis_diet')->result_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	    $data['_view'] = 'admin/diet/diagnosis';
        $this->load->view('layouts/admin/body',$data);
    }
	
}
//End of diet controller