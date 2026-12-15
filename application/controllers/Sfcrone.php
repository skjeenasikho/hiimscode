<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Sandeep Kumar
 * Desc:Landing Page
 */
class Sfcrone extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url');
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->helper(array('cookie', 'url', 'comman_helper'));
			 $this->load->database();
			 $this->load->model('Kansoft_api_model');
			 $this->load->model('Branch_model');
			 $this->load->model('Order_model');
			 $this->load->model('Wallet_model');
			 $this->load->model('Diagnosis_model');
			 $this->load->model('Import_model');
			 $this->load->model('Warehouse_model');
			 $this->load->model('Salesforce_to_hiims');
			 $this->load->model('Registration_model'); 
			 $this->load->model('Doctor_model');
				
		}
	/**
	 * Index Page for this controller.
	 *
	 */

     function createSalesForceMasterProduct(){
          $this->Kansoft_api_model->cron_logs("SS SalesForce Product Master");
          die;
       
     }



	 


	
	
}
