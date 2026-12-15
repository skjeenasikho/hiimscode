<?php

 /**
 * Author: Amirul Momenin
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
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  
		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of diet table's index to get query
	 *
	 */
    function index(){
        $data['diet'] = $this->Diet_model->get_limit_diet();		
        $data['_view'] = 'clinic/diet/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save diet
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		$params = array(
			 'branch_id' => html_escape($this->input->post('branch_id')),
			'diet' => html_escape($this->input->post('diet')),
			'remark' => html_escape($this->input->post('remark')),
		 );											    
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['diet'] = $this->Diet_model->get_diet($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Diet_model->update_diet($id,$params);
                redirect('clinic/diet/index');
            }else{
                $data['_view'] = 'clinic/diet/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $company_id = $this->Diet_model->add_diet($params);
                redirect('clinic/diet/index');
            }else{  
			    $data['diet'] = $this->Diet_model->get_diet(0);
                $data['_view'] = 'clinic/diet/form';
                $this->load->view('layouts/clinic/body',$data);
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
        $data['_view'] = 'clinic/diet/details';
        $this->load->view('layouts/clinic/body',$data);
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
            redirect('clinic/diet/index');
        }
        else
            show_error('The diet you are trying to delete does not exist.');
    }
	
}
//End of diet controller