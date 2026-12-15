<?php
class Lab_tests extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('Whatsappmessages');
		$this->load->library('Wp_CampaginMessage');
		$this->load->helper(array('cookie', 'url', 'datatable_helper'));
		$this->load->database();
        $this->load->model('Lab_test_model');
         if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}

    }

    // Show all tests
    public function index() {
        $data['tests'] = $this->Lab_test_model->get_all_tests();
        $data['_view'] = 'admin/lab_tests/index';
        $this->load->view('layouts/admin/body',$data);
    }


     function save($id=-1){   
		$params = array(
			'test_name' => $this->input->post('test_name'),
            'test_description' => $this->input->post('test_description'),
            'test_fee' => $this->input->post('test_fee')
		 );											    
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['test'] = $this->Lab_test_model->get_labtest($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Lab_test_model->update_test($id, $params);
                redirect('admin/lab_tests/index');
            }else{
                $data['_view'] = 'admin/lab_tests/lab_form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                  $this->Lab_test_model->insert_test($params);
                  redirect('admin/lab_tests/index');
            }else{  
			      $data['therapy'] = $this->Lab_test_model->get_labtest(0);
                  $data['_view'] = 'admin/lab_tests/lab_form';
                  $this->load->view('layouts/admin/body',$data);
            }
		}
        
    }
    // Add new test
    public function save_545() {
        if ($this->input->post()) {
            $data = [
                'test_name' => $this->input->post('test_name'),
                'test_description' => $this->input->post('test_description'),
                'test_fee' => $this->input->post('test_fee')
            ];
            $this->Lab_test_model->insert_test($data);
            redirect('lab_tests');
        }
        $data['_view'] = 'admin/lab_tests/lab_form';
        $this->load->view('layouts/admin/body',$data);
    }
    // Delete test
    public function delete($id) {
        $this->Lab_test_model->delete_test($id);
        redirect('lab_tests');
    }

    // Assign test to patient
    public function assign($patient_id) {
        if ($this->input->post()) {
            $data = [
                'patient_id' => $patient_id,
                'test_id' => $this->input->post('test_id'),
                'status' => 'pending'
            ];
            $this->Lab_test_model->assign_test_to_patient($data);
            redirect('lab_tests/patient/'.$patient_id);
        }
        $data['tests'] = $this->Lab_test_model->get_all_tests();
        $data['_view'] = 'admin/lab_tests/assign';
        $this->load->view('layouts/admin/body',$data);
    }

    // Show all tests for a patient
    public function patient($patient_id) {
        $data['patient_tests'] = $this->Lab_test_model->get_patient_tests($patient_id);
        $data['_view'] = 'admin/lab_tests/patient_tests';
        $this->load->view('layouts/admin/body',$data);
    }
}
