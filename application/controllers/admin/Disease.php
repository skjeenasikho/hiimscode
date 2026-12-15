<?php

 /**
 * Author: Amirul Momenin
 * Desc:Disease Controller
 *
 */
class Disease extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Disease_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
		// 1 Admin 2 Branch Admin 8 Receptionist
		$group=array(1,2,8, VIEWGROUP);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function index(){
        $data['disease'] = $this->Disease_model->get_limit_disease();		
        $data['_view'] = 'admin/disease/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save disease
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		 
		
		
		$params = array(
				'name' => html_escape($this->input->post('name')),
				'description' => html_escape($this->input->post('description')),
				'x' => html_escape($this->input->post('x')),
				'y' => html_escape($this->input->post('y')),

				);
		 
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['disease'] = $this->Disease_model->get_disease($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Disease_model->update_disease($id,$params);
                redirect('admin/disease/index');
            }else{
                $data['_view'] = 'admin/disease/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $disease_id = $this->Disease_model->add_disease($params);
                redirect('admin/disease/index');
            }else{  
			    $data['disease'] = $this->Disease_model->get_disease(0);
                $data['_view'] = 'admin/disease/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
	/**
     * Details disease
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['disease'] = $this->Disease_model->get_disease($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/disease/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting disease
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $disease = $this->Disease_model->get_disease($id);

        // check if the disease exists before trying to delete it
        if(isset($disease['id'])){
            $this->Disease_model->delete_disease($id);
            redirect('admin/disease/index');
        }
        else
            show_error('The disease you are trying to delete does not exist.');
    }
	

}
//End of Disease controller