<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Amirul Momenin
 * Desc:Landing Page
 */
class Feedback extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url'); 
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->library('shorturl');
			 $this->load->helper(array('cookie', 'url')); 	
			 $this->load->database();  
			 
		} 
	/**
	 * Index Page for this controller.
	 *
	 */
	public function therapy($patient_id){
	  //$link='https://consultation.shuddhi.com';	
	  //$shortUrl=$this->shorturl->generateShortUrl($link);
	  //echo $shortUrl;	
	  //die;
	  
      //$patientId = base64_decode($patient_id);
	  $data['patient_id']=$patient_id;
	  $this->load->view('therapy_feedback',$data);
	}
	
}
