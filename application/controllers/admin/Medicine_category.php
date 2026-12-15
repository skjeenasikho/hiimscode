<?php

 /**
 * Author: Amirul Momenin
 * Desc:Medicine_category Controller
 *
 */
class Medicine_category extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Medicine_category_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,5);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of medicine_category table's index to get query
	 *
	 */
    function index(){
		
        $data['medicine_category'] = $this->Medicine_category_model->get_limit_medicine_category();		
        $data['_view'] = 'admin/medicine_category/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save medicine_category
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		 
		
		
		$params = array(
			'category' => html_escape($this->input->post('category')),
            'description' => html_escape($this->input->post('description')),
			);		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['medicine_category'] = $this->Medicine_category_model->get_medicine_category($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Medicine_category_model->update_medicine_category($id,$params);
                redirect('admin/medicine_category/index');
            }else{
                $data['_view'] = 'admin/medicine_category/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $medicine_category_id = $this->Medicine_category_model->add_medicine_category($params);
                redirect('admin/medicine_category/index');
            }else{  
			    $data['medicine_category'] = $this->Medicine_category_model->get_medicine_category(0);
                $data['_view'] = 'admin/medicine_category/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
	/**
     * Details medicine_category
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['medicine_category'] = $this->Medicine_category_model->get_medicine_category($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/medicine_category/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting medicine_category
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $medicine_category = $this->Medicine_category_model->get_medicine_category($id);

        // check if the medicine_category exists before trying to delete it
        if(isset($medicine_category['id'])){
            $this->Medicine_category_model->delete_medicine_category($id);
            redirect('admin/medicine_category/index');
        }
        else
            show_error('The medicine_category you are trying to delete does not exist.');
    }
	
}
//End of Medicine_category controller