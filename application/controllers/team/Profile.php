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
		$this->load->model('Doctor_model');
		if(! $this->session->userdata('validated')){
				redirect('team/login/index');
			}  
    } 

    /**
	 * Index Page for this controller.
	 *
	 */
    function index()
    {
		$limit = 10;
        $data['users'] = $this->Users_model->get_users($this->session->userdata['id']);
	    $data['_view'] = 'team/profile/index';
        $this->load->view('layouts/team/body',$data);
    }
	
    
}
