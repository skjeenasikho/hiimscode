<?php

 /**
 * Author: Harjinder Singh
 * Desc:Orders Controller
 *
 */
class Orders extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');

		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Logs_model');
		$this->load->model('Order_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('Medicine_model');
		$this->load->model('Therapy_model');
		$this->load->model('Branch_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Doctor_model');
		$this->load->model('Configuration_model');
		if(! $this->session->userdata('validated')){
				redirect('doctor/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		// $group=array(1,2,5,7,8);
    $group=array(3,10,12,19);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('doctorcontroller/');
		}

    }


    /**
       * Details doctor
     * @param $id - primary key to get record
     *
       */
    function details($id){
          $data['order'] = $this->Order_model->get_order($id);
          $data['id'] = $id;
          $data['_view'] = 'doctor/order/details';
          $this->load->view('layouts/doctor/body',$data);
    }
    
      /**
       * Details doctor
     * @param $id - primary key to get record
     *
       */
    function discount(){
    	if(isset($_POST) && count($_POST) > 0){
		 $params = array(
			 'from_date' => html_escape($this->input->post('from_date')),
			 'to_date' => html_escape($this->input->post('to_date'))
		  );
		}   
          $data['discount'] = $this->Doctor_model->get_doctor_discount();
          $data['id'] = $doctorID;
          $data['_view'] = 'doctor/order/discount';
          $this->load->view('layouts/doctor/body',$data); 
    }

  }
