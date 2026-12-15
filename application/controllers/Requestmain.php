<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Sandeep Kumar
 * Desc:Request home Page
 */
class Requestmain extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url'); 
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->helper(array('cookie', 'url')); 	
			 $this->load->database();  
			 if(!$this->session->userdata('validated')){
				redirect('request/login/index');
			}  
		} 
	/**
	 * Index Page for this controller.
	 *
	 */
	public function index(){ 
		$data['_view'] = 'request/request_homepage';
		$this->load->view('layouts/request/body',$data);
	}
	
}
