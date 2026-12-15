<?php

 /**
 * Author: Amirul Momenin
 * Desc:package Controller
 *
 */
class Therapy extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Therapy_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        	
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Therapy table's index to get query
	 *
	 */
    function index(){
        $data['therapy'] = $this->Therapy_model->get_limit_therapy();		
        $data['_view'] = 'clinic/therapy/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save Therapy
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'medicine_name' => html_escape($this->input->post('medicine_name')),
			'price' => html_escape($this->input->post('price')),
			'product_code' => html_escape($this->input->post('product_code')),
			'hsn_code' => html_escape($this->input->post('hsn_code')),
			'category' => html_escape($this->input->post('category')),
			'status' => html_escape($this->input->post('status'))
		 );											    
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['therapy'] = $this->Therapy_model->get_therapy($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Therapy_model->update_therapy($id,$params);
                redirect('clinic/therapy/index');
            }else{
                $data['_view'] = 'clinic/therapy/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $company_id = $this->Therapy_model->add_therapy($params);
                redirect('clinic/therapy/index');
            }else{  
			    $data['therapy'] = $this->Therapy_model->get_therapy(0);
                $data['_view'] = 'clinic/therapy/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details Therapy
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['therapy'] = $this->Therapy_model->get_therapy($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/therapy/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
	/**
     * Search Therapy
	 * @param $start - Starting of Therapy table's index to get query
     */
	function search(){
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
		}else{
			$branch_id = $_SESSION['branch_id'];
		}
			
        if(!empty($branch_id))
        $this->db->where('branch_id', $branch_id);
	    $this->db->order_by('id', 'desc');
		
        $data['therapy'] = $this->db->get('therapy')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['_view'] = 'clinic/therapy/index';
        $this->load->view('layouts/clinic/body',$data);
	}
	
		/**
	 * Therapy Dashboard for patient therapy controller.
	 *@param $start - Starting of medicine table's index to get query
	 *
	 */
    function dashboard(){
		$userGroup=$this->session->userdata['group_id'];		
	    $data['patient'] = $this->Therapy_model->get_dashboard_patient_therapy();	
	    $data['_view'] = 'clinic/therapy/dashboard';
        $this->load->view('layouts/clinic/body',$data);
		
    }
	
}
//End of therapy controller