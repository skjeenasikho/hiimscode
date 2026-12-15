<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patientops extends CI_Controller
{   
    function __construct(){
        parent::__construct();
        $this->load->helper(['url', 'form', 'cookie', 'comman_helper', 'datatable_helper']);
		$this->load->library(['session', 'form_validation']);
        $this->load->model(['My_Model', 'Patient_model']);
        $this->load->model(['Therapy_model']);
		$this->load->database();

        $apiUrl = [];
        if(!$this->session->userdata('validated') && !in_array($_SERVER['REQUEST_URI'], $apiUrl)){
			redirect('admin/login/index');
		}
        $this->clinicGroup = [14,16];
		$this->teamGroup = [10, 11, VOPDGROUPID];


    }
	public function tracker(){
        $action = segment(3);
        $file = APPPATH . 'views/patientops/therapy_tracker/Dispatcher.php';

        if (!file_exists($file)) {
            show_error('Controller file not found');
            return;
        }

        require_once $file;

        $controller = new Dispatcher($this);
        $controller->run($action);
    }
}
