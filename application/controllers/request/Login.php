<?php
/**
 * Author: Sandeep Kumar
 * Desc:Login Controller
 *
 */
class Login extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('Sendsmslib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		//$this->load->model('Users_model');	
        $this->load->model('Login_model');    
    } 
    /*
     * Login view of Login
     */
    function index($msg=''){
		$data['msg'] = $msg; 
		$data['email'] = ""; 
		$data['password'] = "";
        $data['_view'] = 'request/login/index';
        $this->load->view('layouts/request/login_body',$data);		
    }
	/*
     * login_process of User Login
     */
    function login_process(){ 
        // Validate the user can login
        $result = $this->Login_model->field_user_validate();
	    // Now we verify the result
        if(!$result){
            // If user did not validate, then show them login page again
			$msg = '<font color=red>Invalid username and/or password.</font><br />';
            $this->index($msg);
        }else{			
			if($this->session->userdata('username')){
			 redirect('request');
			}else{
			 $this->do_logout();
			}				
        }
	}
	
	public function do_logout(){
        $this->session->sess_destroy();
        redirect('request/login/index');
    }
}
