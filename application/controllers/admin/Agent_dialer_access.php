<?php

 /**
 * Author: Harjinder Singh
 * Desc:AgentDialerAccess Controller
 *
 */
class Agent_dialer_access extends CI_Controller{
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
		$this->load->model('Userlead_model');
    $this->load->model('AgentDialerAccess_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
		}
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of users table's index to get query
	 *
	 */
    function index(){

        $data['users'] = $this->AgentDialerAccess_model->get_all_agents();
        $data['_view'] = 'admin/agent_dialer_access/index';
        $this->load->view('layouts/admin/body',$data);
    }


    /**
       * Details users
     * @param $id - primary key to get record
     *
       */
    function details($id){
          $data['users'] = $this->AgentDialerAccess_model->get_users($id);
          $data['id'] = $id;
          $data['_view'] = 'admin/agent_dialer_access/details';
          $this->load->view('layouts/admin/body',$data);
    }


    function edit($id) {
      $data['users'] = $this->AgentDialerAccess_model->get_users($id);
      $data['id'] = $id;
      $data['_view'] = 'admin/agent_dialer_access/form';
      $this->load->view('layouts/admin/body',$data);
    }

    function save($id) {
      $getDialer = $this->AgentDialerAccess_model->get_agent_access($id);
      // print_r($getDialer);
      if($getDialer) {
        $dialerAccessId = $getDialer['id'];
        $params = array(
            'user_id' => html_escape($this->input->post('user_id')),
            'server_local_ip_address' => html_escape($this->input->post('server_local_ip_address')),
       		  'server_ip_address' => html_escape($this->input->post('server_ip_address')),
      			'server_username' => html_escape($this->input->post('server_username')),
    			);

          $updateDialer = $this->AgentDialerAccess_model->update_dialer_access($dialerAccessId, $params);
          $this->session->set_flashdata('success', 'Agent Dialer Access updated Successfully');
          redirect('admin/agent_dialer_access/index');

      } else {
        $params = array(
            'user_id' => html_escape($this->input->post('user_id')),
            'server_local_ip_address' => html_escape($this->input->post('server_local_ip_address')),
       		  'server_ip_address' => html_escape($this->input->post('server_ip_address')),
      			'server_username' => html_escape($this->input->post('server_username')),
    			);
        $addDialer = $this->AgentDialerAccess_model->add_dialer_access($params);
        $this->session->set_flashdata('success', 'Agent Dialer Access Added Successfully');
        redirect('admin/agent_dialer_access/index');
      }
    }

  }
