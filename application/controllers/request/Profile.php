<?php

 /**
 * Author: Amirul Momenin
 * Desc:Users Controller
 *
 */
class Profile extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Users_model');
		if(! $this->session->userdata('validated')){
				redirect('request/login/index');
			}  
    } 

    /**
	 * Index Page for this controller.
	 *
	 */
    function index()
    { 
	    $data['users'] = $this->Users_model->get_field_user($this->session->userdata['id']); 
	    $data['_view'] = 'request/profile/index';
        $this->load->view('layouts/request/body',$data);
    }
	
    
}
