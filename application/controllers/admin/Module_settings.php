<?php

class Module_settings extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Module_model');
        $this->load->model('Branch_model');
        $this->load->model('Doctor_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
    } 
	
    
    public function index(){

        $data['modules']   = $this->Module_model->get_all_modules();
        $data['count']  = $this->Module_model->count_all_modules();

        $data['_view']  = 'admin/module_settings/index';
        $this->load->view('layouts/admin/body',$data);
    }

    public function create(){
        $data['_view']  = 'admin/module_settings/create';
        $this->load->view('layouts/admin/body',$data);
    }

    public function store(){

        if(isset($_POST) && count($_POST) > 0){
            $this->load->library('form_validation');
        
            $this->form_validation->set_rules('name', 'Module Name', 'required');
            $this->form_validation->set_rules('branch_id[]', 'Branch', 'required');
            $this->form_validation->set_rules('group_id', 'Group', 'required');
    
            if ($this->form_validation->run() == FALSE) {
                $data['_view'] = 'admin/module_settings/create';
                $data['validation_errors'] = validation_errors();
                $this->load->view('layouts/admin/body', $data); 
            } else {
                                
                $moduleName     = trim($this->security->xss_clean( $this->input->post('name') ));
                $moduleBranch   = $this->security->xss_clean( $this->input->post('branch_id') );
                $moduleBranch   = serialize($moduleBranch);
                $moduleGroupId  = $this->security->xss_clean( $this->input->post('group_id') );
                $moduleStatus   = $this->security->xss_clean( $this->input->post('status') );
                
                $params = array(
                    'name'  => $moduleName,
                    'module_branch' => $moduleBranch,
                    'group_id' => $moduleGroupId,
                    'status' => $moduleStatus
                );
                
                $result = $this->Module_model->insert_module($params);
                
                if ($result) {
                    $this->session->set_flashdata('success', 'Module added successfully.');
                    redirect('admin/module_settings/index');
                } else {
                    $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
                    redirect('admin/module_settings/index');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'Do not use this function directly. It is a POST-only function');
            redirect('admin/module_settings/index');
        }
    }


    public function edit($id){
        
        $data['modules']   = $this->Module_model->get_module($id);
        
        $data['_view']  = 'admin/module_settings/edit';
        $this->load->view('layouts/admin/body',$data);
    }

    public function update($id){

        if(isset($_POST) && count($_POST) > 0){
            $this->load->library('form_validation');
        
            $this->form_validation->set_rules('branch_id[]', 'Branch', 'required');
            $this->form_validation->set_rules('group_id', 'Group', 'required');
    
            if ($this->form_validation->run() == FALSE) {
                $data['_view'] = 'admin/module_settings/edit';
                $data['validation_errors'] = validation_errors();
                $this->load->view('layouts/admin/body', $data); 
            } else {

                $moduleBranch  = $this->security->xss_clean( $this->input->post('branch_id') );
                $moduleBranch = serialize($moduleBranch);
                $moduleGroupId  = $this->security->xss_clean( $this->input->post('group_id') );
                $moduleStatus  = $this->security->xss_clean( $this->input->post('status') );
                
                $params = array(
                    'module_branch' => $moduleBranch,
                    'group_id' => $moduleGroupId,
                    'status' => $moduleStatus
                );
                
                $result = $this->Module_model->update_module($params, $id);
                
                if ($result) {
                    $this->session->set_flashdata('success', 'Module Updated successfully.');
                    redirect('admin/module_settings/index');
                } else {
                    $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
                    redirect('admin/module_settings/index');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'Do not use this function directly. It is a POST-only function');
            redirect('admin/module_settings/index');
        }
    }


}

