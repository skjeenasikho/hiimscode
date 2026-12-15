<?php

 /**
 * Author: Harjinder Singh
 * Desc:Team Controller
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
        $this->load->model('Doctor_model');
        $this->load->model('Configuration_model');
        if(!$this->session->userdata('validated')){
            redirect('doctor/login/index');
        }
        $userID=$this->session->userdata('id');
        $checkIsManager = $this->Users_model->check_doctor_as_manager($userID);
        $countIsManager = count($checkIsManager);
        $userGroupID=$this->session->userdata('group_id');
        if ($countIsManager==0) {
            $this->session->set_flashdata('warning', 'No Permission to access this page');
            redirect('doctor/');
        }
    }


    /**
    * Team Page for this controller.
    *@param $start - Starting of Prebooking table's index to get query
    *
    */
   function index(){
          $userID=$this->session->userdata('id');
          $data['users'] = $this->Users_model->get_doctor_team_field_users($userID);
          $data['_view'] = 'doctor/team/index';
        $this->load->view('layouts/doctor/body',$data);

    }


    /**
       * Details doctor
  	 * @param $id - primary key to get record
  	 *
       */
  	function details($id){
          //return $this->Doctor_model->get_doctor($id);
          $data['doctor'] = $this->Doctor_model->get_doctor($id);
  		    $data['id'] = $id;
          $data['_view'] = 'doctor/team/details';
          $this->load->view('layouts/doctor/body',$data);
  	}

}
