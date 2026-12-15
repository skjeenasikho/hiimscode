<?php

 /**
 * Author: Amirul Momenin
 * Desc:Company Controller
 *
 */
class Discount_approval extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Discount_approval_model');
		$this->load->model('Configuration_model');
		if(!$this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
    }
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of Discount approval table's index to get query
	 *
	 */
    function index(){ 
	      $userName=$this->session->userdata('email');
		  $configuration = $this->Configuration_model->check_configuration_approval_exist($userName);
	    if(empty($configuration)){
           $this->session->set_flashdata('error', 'You have no permission to access this page');
           $data['discount']='';
		   $data['_view'] = 'clinic/access_denied';
           $this->load->view('layouts/clinic/body',$data);
		   $this->session->set_flashdata('error','');
        }else{			
        $data['discount_data'] = $this->Discount_approval_model->get_limit_discount_approval();	
        $data['_view'] = 'clinic/discount_approval/index';
        $this->load->view('layouts/clinic/body',$data);
	   }
    }
	
	
	
	
	/**
     * update discount aapoval
	 *@param $id - primary key to update
	 *
     */
    function save_approval(){ 
	   $userId=$this->session->userdata('id');
	   $groupID=$this->session->userdata('group_id');
       $discount_id = html_escape($this->input->post('app_discount_id'));
	   $params = array(
			'discount_percentage' => html_escape($this->input->post('app_discount_percentage')),
			'discount_fixed' => html_escape($this->input->post('app_discount_fixed')),
			'status' => html_escape($this->input->post('discount_status')),
			'approved_by' =>$userId,
			'approved_group_id' => $groupID,
			);		
			
        if(isset($discount_id) && $discount_id>0){
		    if(isset($_POST) && count($_POST) > 0){   
                $this->Discount_approval_model->update_discount_approval($discount_id,$params);
			    redirect('clinic/discount_approval');
            }else{
				 $data='';
                $data['_view'] = 'clinic/discount_approval';
                $this->load->view('layouts/clinic/body',$data);
            }
        }else{  
			    $data='';
                $data['_view'] = 'clinic/discount_approval';
                $this->load->view('layouts/clinic/body',$data);
            }
		
    } 
    
    function order(){ 
	      $userName=$this->session->userdata('email');
		  $configuration = $this->Configuration_model->check_configuration_approval_exist($userName);
	    if(empty($configuration)){
           $this->session->set_flashdata('error', 'You have no permission to access this page');
		   $data['discount']='';
	       $this->load->view('layouts/clinic/body',$data);
		   $this->session->set_flashdata('error','');
        }else{	
		$data['discount_data'] = $this->Discount_approval_model->get_discount_approval_order();
	    $data['_view'] = 'clinic/discount_approval/order';
        $this->load->view('layouts/clinic/body',$data);
	   }
    }
	
		/**
     * update discount aapoval
	 *@param $id - primary key to update
	 *
     */
    function save_order_approval(){ 
	     $userId=$this->session->userdata('id');
		 $approved_by=$this->session->userdata('name');
		 $groupID=$this->session->userdata('group_id');
         $order_id = html_escape($this->input->post('app_discount_id'));
		 $params = array(
				'discount' => html_escape($this->input->post('app_discount_fixed')),
				'discount_approved_by' =>$approved_by.'-'.$userId.'-'.$groupID
				);		
			
        if(isset($order_id) && $order_id>0){
		    if(isset($_POST) && count($_POST) > 0){   
                $status=$this->Discount_approval_model->update_order_discount_approval($order_id,$params);
			    if(!empty($status)){
				 $this->session->set_flashdata('success', "$groupID Order discount approved successfully");	
				 redirect('clinic/discount_approval/order');
				}
            }else{
				 $data='';
                $data['_view'] = 'clinic/discount_approval/order';
                $this->load->view('layouts/clinic/body',$data);
            }
        }else{  
			    $data='';
                $data['_view'] = 'admin/discount_approval/order';
                $this->load->view('layouts/admin/body',$data);
            }
		       
    } 
	
	
}
//End of Company controller