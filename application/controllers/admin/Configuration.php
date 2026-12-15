<?php

/**
 * Developer: Sandeep Kumar
 * Desc:configuration Controller
 *
 */
class Configuration extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Configuration_model');
		if (!$this->session->userdata('validated')) {
			redirect('admin/login/index');
		}
		$userGroupID = $this->session->userdata('group_id');
		// 1 Admin 2 Branch Admin 
		$group = array(1, 2);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
			redirect('homecontroller/');
		}
	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of configuration table's index to get query
	 *
	 */
	function index()
	{
		$data['configuration'] = $this->Configuration_model->get_configuration();
		$data['_view'] = 'admin/configuration/index';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * Save configurations function
	 *@param $id - primary key to update
	 *
	 */
	function save($id = -1)
	{
		//$branchId=$this->session->userdata('login_branch');		
		$params = array(
			'invoice_locked_days' => html_escape($this->input->post('invoice_lock_days')),
			'sms' => html_escape($this->input->post('sms')),
			'reg_crone' => html_escape($this->input->post('reg_crone')),
			'sale_cron' => html_escape($this->input->post('sale_cron'))
		);

		//update		
		if (isset($id) && $id > 0) {
			$data['configuration'] = $this->Configuration_model->get_configuration();
			if (isset($_POST) && count($_POST) > 0) {
				$con_id = $data['configuration']['id'];
				$this->Configuration_model->update_configuration($con_id, $params);
				redirect('admin/configuration/index');
			} else {
				$data['_view'] = 'admin/configuration/form';
				$this->load->view('layouts/admin/body', $data);
			}
		} //save


	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of configuration table's index to get query
	 *
	 */
	function approval()
	{
		$data['configuration'] = $this->Configuration_model->get_configuration_approval_list();
		$data['_view'] = 'admin/configuration/approval';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * Save configurations function
	 *@param $id - primary key to update
	 *
	 */
	function approval_save($id = -1)
	{
		//$branchId=$this->session->userdata('login_branch');		
		$params = array(
			'discount_approval_username' => html_escape($this->input->post('discount_approval_username')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'status' => html_escape($this->input->post('status')),
		);

		$data['id'] = $id;
		//update		
		if (isset($id) && $id > 0) {
			$data['configuration'] = $this->Configuration_model->get_configuration_approval($id);
			if (isset($_POST) && count($_POST) > 0) {
				$this->Configuration_model->update_configuration_approval($id, $params);
				redirect('admin/configuration/approval');
			} else {
				$data['_view'] = 'admin/configuration/approval_form';
				$this->load->view('layouts/admin/body', $data);
			}
		} //save
		else {
			if (isset($_POST) && count($_POST) > 0) {
				$getBranchConfig = $this->Configuration_model->check_configuration_approval_exist($params['discount_approval_username']);
				if (empty($getBranchConfig)) {
					$company_id = $this->Configuration_model->add_configuration_approval($params);
					$this->session->set_flashdata('success', 'Approval User added successfully');
				} else {
					$this->session->set_flashdata('error', 'Approval User already added. please go to edit');
				}
				redirect('admin/configuration/approval');
			} else {
				$data['configuration'] = $this->Configuration_model->get_configuration_approval(0);
				$data['_view'] = 'admin/configuration/approval_form';
				$this->load->view('layouts/admin/body', $data);
			}
		}
	}

	function report()
	{
		$data['configuration'] = $this->Configuration_model->get_configuration();
		$data['_view'] = 'admin/configuration/report_permission';
		$this->load->view('layouts/admin/body', $data);
	}

	function report_update($id = -1)
	{
		//$branchId=$this->session->userdata('login_branch');		
		$params = array('report' => html_escape($this->input->post('report')));

		//update		
		if (isset($id) && $id > 0) {
			if (isset($_POST) && count($_POST) > 0) {
				$con_id = $id;
				$this->Configuration_model->update_configuration($con_id, $params);
				$this->session->set_flashdata('success', 'Report setting updated successfully');
				redirect('admin/configuration/report');
			} else {
				$data['_view'] = 'admin/configuration/report';
				$this->session->set_flashdata('error', 'Error! Please try again');
				$this->load->view('layouts/admin/body', $data);
			}
		} //save

	}

	// JATAYU Confguration
	public function jatayu_config(string $view = 'index', int $id = 0)
	{
		if(!in_array($view, ['view', 'form'])) {
			show_error('Invalid Page');
		}

		if($view == 'index') {
			$data['users'] = $this->Users_model->get_limit_users();
		} else if($view == '') {
			$data['doctor'] = $this->db->select('d.id, d.name, b.name as branch_name, b.id as branch_id')
				->join('branch b', 'b.id = d.branch_id')
				->where(['status' => 'active'])->get('doctor d')->result_array();
		}

		$data['_view'] = "admin/doctor/jatayu/{$view}";
		$this->load->view('layouts/admin/body', $data);
	}

	public function encryptPassword($pas) {
		$this->load->model('Clinical_assessment_model');
		pre($this->Clinical_assessment_model->test($pas));
	}
}
//End of configuration controller