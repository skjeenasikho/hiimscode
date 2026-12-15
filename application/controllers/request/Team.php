<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Team extends CI_Controller{
    function __construct(){
        parent::__construct();
	    $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
	    $this->load->model('Users_model');	
		$this->load->model('Configuration_model');			
		if(!$this->session->userdata('validated')){
			redirect('request/login/index');
		} 
		$userGroupID=$this->session->userdata('group_id');
		if ($userGroupID!=1) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('request/');	
		}	
 				
    } 
	
	 /**
	 * pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
	function index(){ 
	       $userID=$this->session->userdata('id'); 
	       $data['users'] = $this->Users_model->get_team_field_users($userID);
	       $data['_view'] = 'request/team/index';
		   $this->load->view('layouts/request/body',$data);
         
	 }	
	 
	  /**
     * Save users
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){
     	$loginUserID=$this->session->userdata('id');		
		$params = array(
		    'name' => html_escape($this->input->post('name')),
			'username' => html_escape($this->input->post('username')),			
			'phone_number' => html_escape($this->input->post('phone_number')),
			'email' => html_escape($this->input->post('email')),
			'gender' => html_escape($this->input->post('gender')),
			'manager_id' => $loginUserID,
			'group_id' => html_escape($this->input->post('group_id')),
			'status' => html_escape($this->input->post('status')),
			);	 
		
		$data['id'] = $id;
		$password = html_escape($this->input->post('password'));
		//update		
        if(isset($id) && $id>0){
			$data['users'] = $this->Users_model->get_field_user($id);
		    if(isset($_POST) && count($_POST) > 0){   
                if(!empty($password)){
                 $params['password'] = md5($password);
				}					
                $this->Users_model->update_field_users($id,$params);
			    redirect('request/team/index');
            }else{
                $data['_view'] = 'request/team/form';
                $this->load->view('layouts/request/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
                if(!empty($password)){
                 $params['password'] = md5($password);
				}	
                $users_id = $this->Users_model->add_field_users($params);
				$this->session->set_flashdata('success', 'User added successfully');
			    redirect('request/team/index');
            }else{  
			    $data['users'] = $this->Users_model->get_field_user(0);
                $data['_view'] = 'request/team/form';
                $this->load->view('layouts/request/body',$data);
            }
		}
        
    } 
	
	/**
     * Details field/champion users
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['users'] = $this->Users_model->get_field_user($id);
		$data['id'] = $id;
        $data['_view'] = 'request/team/details';
        $this->load->view('layouts/request/body',$data);
	}
	
	
}
//End of history controller