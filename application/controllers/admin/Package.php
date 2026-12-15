<?php

 /**
 * Author: Amirul Momenin
 * Desc:package Controller
 *
 */
class Package extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Package_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,8);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of package table's index to get query
	 *
	 */
    function index(){
        $data['package'] = $this->Package_model->get_limit_package();		
        $data['_view'] = 'admin/package/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save package
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		$params = array(
			 'branch_id' => html_escape($this->input->post('branch_id')),
			'package' => html_escape($this->input->post('package')),
			'price' => html_escape($this->input->post('price')),
			'day' => html_escape($this->input->post('day')),
            'status' => html_escape($this->input->post('status')),
			'remark' => html_escape($this->input->post('remark')),
		 );											    
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['package'] = $this->Package_model->get_package($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Package_model->update_package($id,$params);
                redirect('admin/package/index');
            }else{
                $data['_view'] = 'admin/package/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $company_id = $this->Package_model->add_package($params);
                redirect('admin/package/index');
            }else{  
			    $data['package'] = $this->Package_model->get_package(0);
                $data['_view'] = 'admin/package/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
	/**
     * Details package
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['package'] = $this->Package_model->get_package($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/package/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting package
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $package = $this->Package_model->get_package($id);

        // check if the package exists before trying to delete it
        if(isset($package['id'])){
            $this->Package_model->delete_package($id);
            redirect('admin/package/index');
        }
        else
            show_error('The package you are trying to delete does not exist.');
    }
	
	
}
//End of package controller