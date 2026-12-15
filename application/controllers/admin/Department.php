<?php

 /**
 * Author: Amirul Momenin
 * Desc:Department Controller
 *
 */

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
class Department extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Department_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
		$userGroupID=$this->session->userdata('group_id');
		// 1 Admin 2 Branch Admin
		$group=array(1,2, VIEWGROUP);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of department table's index to get query
	 *
	 */
    function index(){
        
        $data['department'] = $this->Department_model->get_limit_department();		
        $data['_view'] = 'admin/department/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save department
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   			
		$params = array(
				'name' => html_escape($this->input->post('name')),
				'description' => html_escape($this->input->post('description')),
			);
		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['department'] = $this->Department_model->get_department($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Department_model->update_department($id,$params);
                redirect('admin/department/index');
            }else{
                $data['_view'] = 'admin/department/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $department_id = $this->Department_model->add_department($params);
                redirect('admin/department/index');
            }else{  
			    $data['department'] = $this->Department_model->get_department(0);
                $data['_view'] = 'admin/department/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
	/**
     * Details department
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['department'] = $this->Department_model->get_department($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/department/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting department
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $department = $this->Department_model->get_department($id);

        // check if the department exists before trying to delete it
        if(isset($department['id'])){
            $this->Department_model->delete_department($id);
            redirect('admin/department/index');
        }
        else
            show_error('The department you are trying to delete does not exist.');
    }
	
}
//End of Department controller