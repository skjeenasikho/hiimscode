<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Amirul Momenin
 * Desc:Landing Page
 */
class doctorcontroller extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url'); 
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->helper(array('cookie', 'url')); 	
			 $this->load->database();  
			 if(! $this->session->userdata('validated')){
				redirect('doctor/login/index');
			}  
		} 
	/**
	 * Index Page for this controller.
	 *
	 */
	public function index(){ 
		$data['_view'] = 'doctor/doctor_homepage';
		$this->load->view('layouts/doctor/body',$data);
	}
	
}
