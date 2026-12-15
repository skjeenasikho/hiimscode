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
		$this->load->model('Registration_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,7,8,9,20);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Therapy table's index to get query
	 *
	 */
    function index(){
        $data['therapy'] = $this->Therapy_model->get_limit_therapy();		
        $data['_view'] = 'admin/therapy/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save Therapy
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){ 
		if($this->session->userdata('id')!=509){ 
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}		  
		$params = array(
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
                redirect('admin/therapy/index');
            }else{
                $data['_view'] = 'admin/therapy/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $company_id = $this->Therapy_model->add_therapy($params);
                redirect('admin/therapy/index');
            }else{  
			    $data['therapy'] = $this->Therapy_model->get_therapy(0);
                $data['_view'] = 'admin/therapy/form';
                $this->load->view('layouts/admin/body',$data);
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
        $data['_view'] = 'admin/therapy/details';
        $this->load->view('layouts/admin/body',$data);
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
		$data['_view'] = 'admin/therapy/index';
        $this->load->view('layouts/admin/body',$data);
	}
	
		/**
	 * Therapy Dashboard for patient therapy controller.
	 *@param $start - Starting of medicine table's index to get query
	 *
	 */
    function dashboard(){
		$userGroup=$this->session->userdata['group_id'];		
	    if($userGroup==9){ 
	    $data['patient'] = $this->Therapy_model->get_dashboard_patient_therapy();	
	    $data['_view'] = 'admin/therapy/dashboard';
        $this->load->view('layouts/admin/body',$data);
		}else{
		$this->session->set_flashdata('warning', 'you can not access this page');	
		redirect('homecontroller');	
		}
    }
	
	function therapy_list(){
        $branch_id = $this->session->userdata('login_branch');
        $getSelectedDate = html_escape($this->input->post('selected_date'));
		$data['therapy'] = $this->Therapy_model->get_all_therapyssss($branch_id,$getSelectedDate);
        $data['_view'] = 'admin/therapy/therapy_list';
        $this->load->view('layouts/admin/body',$data);
	}
	
	function therapy_detail($UHID,$therapyID){
		$patientData=$this->Registration_model->get_patient_registration_by_uhid($UHID);
		//$this->session->set_userdata('login_branch', $patientData['branch_id']);
		if($patientData['patient_type']=='NORMAL'){
		    $therapyData = $this->Therapy_model->get_patient_service_byid($therapyID);	
    		if($therapyData['patient_type']=='opd'){
    		    redirect('admin/appointment/therapy/'.$therapyData['patient_id']);
    		}else{
    		    redirect('admin/patient/therapy/'.$therapyData['patient_id']);	
    		}
		}
		
		
	}
	function tpa_list(){
		//$branchId=$this->session->userdata('login_branch'); 
		$data['therapy'] = $this->Therapy_model->get_limit_tpa_therapy();
		$data['_view'] = 'admin/therapy/tpa_list';
        $this->load->view('layouts/admin/body',$data);
    }
	/**
     * Search TPA Therapy
	 * @param $start - Starting of TPA Therapy table's index to get query
     */
	function tpa_search(){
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
		$data['_view'] = 'admin/therapy/tpa_list';
        $this->load->view('layouts/admin/body',$data);
	}
	public function tpa_save($id = -1) {
		$this->load->model('Therapy_model');

		// If form posted, build $params (either from "other" inputs or from master therapy)
		if ($this->input->post()) {
			$therapy_id = html_escape($this->input->post('therapy_id'));
			$price      = html_escape($this->input->post('price'));
			$medicine_name      = html_escape($this->input->post('medicine_name'));
			$hsn_code      = html_escape($this->input->post('hsn_code'));
			$product_code      = html_escape($this->input->post('product_code'));
			$price      = html_escape($this->input->post('price'));
			$category   = html_escape($this->input->post('category'));
			$status     = html_escape($this->input->post('status'));

			// base params
			$params = [
				'therapy_id' => $therapy_id,
				'medicine_name' => $medicine_name,
				'hsn_code' => $hsn_code,
				'product_code' => $product_code,
				'price'      => $price,
				'category'   => $category,
				'status'     => $status,
			];

			if ($therapy_id === 'other') {
				// user entered custom therapy fields
				$params['medicine_name'] = html_escape($this->input->post('medicine_name'));
				$params['product_code']  = html_escape($this->input->post('product_code'));
				$params['hsn_code']      = html_escape($this->input->post('hsn_code'));
				$params['category']      = html_escape($this->input->post('category'));
				$params['status']     	 = html_escape($this->input->post('status'));
			} else {
				// selected from master therapy list — pull details from master table
				$therapy_row = $this->Therapy_model->get_tpa_therapy($therapy_id);
				//if ($therapy_row) {
					// copy master values into params (override any posted fields for safety)
					$params['medicine_name'] = html_escape($this->input->post('medicine_name'));
					$params['product_code']  = html_escape($this->input->post('product_code'));
					$params['hsn_code']      = html_escape($this->input->post('hsn_code'));
					$params['category']      = html_escape($this->input->post('category'));
					$params['status']     	 = html_escape($this->input->post('status'));
					// optionally override price from master if you want:
					// $params['price'] = isset($therapy_row['price']) ? $therapy_row['price'] : $params['price'];
				//} 
			}

			// --- PRODUCT CODE UNIQUENESS CHECK (single place, for both branches) ---
			$product_code = isset($params['product_code']) ? trim($params['product_code']) : '';

			if ($product_code !== '') {
				if($therapy_id === 'other'){
					$excludeId =  null;
				}else{
					$excludeId = ($therapy_id > 0) ? (int)$therapy_id : null;
				}
				// exclude current record id when checking uniqueness (allow same record to keep its code)
				if($id > 0){
					$excludeId = ($id > 0) ? (int)$id : null;
				}
				if (!$this->Therapy_model->is_product_code_unique($product_code, $excludeId)) {
					// duplicate found in another record -> block and show message
					$this->session->set_flashdata('error', 'Product Code already exists!');
					// keep posted values so form can repopulate
					$this->session->set_flashdata('old_post', $this->input->post());

					// redirect back to edit form if editing, or to create form if new
					if ($id > 0) {
						redirect('admin/therapy/tpa_save/' . $id);
					} else {
						redirect('admin/therapy/tpa_save/0');
					}
					return;
				}
			}
			// --- end uniqueness check ---

			// If we reach this point, $params is valid and product_code is unique (or empty)
			if ($id > 0) {
				// update existing record
				unset($params['therapy_id']);
				//dd($params);
				$this->Therapy_model->update_tpa_therapy($id, $params);
				$this->session->set_flashdata('success', 'TPA Therapy updated successfully.');
				redirect('admin/therapy/tpa_list');
				return;
			} else {
				
				if ($therapy_id === 'other') {
				$this->Therapy_model->add_tpa_therapy($params);
				}else{
					unset($params['therapy_id']);
				 $this->Therapy_model->update_tpa_therapy($therapy_id, $params);
				}
				// insert new record
				//$this->Therapy_model->add_tpa_therapy($params);
				$this->session->set_flashdata('success', 'TPA Therapy added successfully.');
				redirect('admin/therapy/tpa_list');
				return;
			}
		}

		// If not posted -> show form (edit or create)
		if ($id > 0) {
			$data['id'] = $id;
			$data['therapy'] = $this->Therapy_model->get_tpa_therapy($id);
		} else {
			$data['therapy'] = $this->Therapy_model->get_tpa_therapy(0);
		}

		// if we redirected earlier with old_post flash, merge it so the form repopulates
		$old = $this->session->flashdata('old_post');
		if ($old) {
			$data['therapy'] = array_merge((array)$data['therapy'], (array)$old);
		}

		$data['_view'] = 'admin/therapy/tpa_form';
		$this->load->view('layouts/admin/body', $data);
	}
	/**
     * Details TPA Therapy
	 * @param $id - primary key to get record
	 *
     */
	function tpa_details($id){
        $data['therapy'] = $this->Therapy_model->get_tpa_therapy($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/therapy/tpa_details';
		$this->load->view('layouts/admin/body',$data);
	} 
}
//End of therapy controller