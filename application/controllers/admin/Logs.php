<?php

 /**
 * Author: Amirul Momenin
 * Desc:Users Controller
 *
 */
class Logs extends CI_Controller{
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
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of logs table's index to get query
	 *
	 */
    function index(){
        $data['logs'] = $this->Logs_model->get_limit_logs();
        $data['_view'] = 'admin/logs/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	
	/**
     * Search logs
	 * @param $start - Starting of logs table's index to get query
     */
	function search(){
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
		}else{
			$branch_id = $_SESSION['branch_id'];
		}
		
		if(!empty($branch_id))
        $this->db->where('branch_id', $branch_id);
	    $this->db->order_by('id', 'desc');
		$data['logs'] = $this->db->get('adminlogs')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		
		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/logs/index';
        $this->load->view('layouts/admin/body',$data);
	}
	
		 /** function to get patient log history 
	 *@param $id - primary key to delete record
	 *
     */
	function get_patient_log_history($uhid){
	    $this->db->select('adminlogs.*,branch.name as branch_name,users.name as added_by');
		$this->db->join('branch', 'branch.id=adminlogs.branch_id', 'left');
		$this->db->join('users', 'users.id=adminlogs.admin_id', 'left');
		$this->db->where('adminlogs.uhid',$uhid);
	    $result = $this->db->get("adminlogs")->result_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
		
	}
	
		    /** Get write user logs
	 *@param $id - primary key to get record
	 *
     */
    function write_user_logs($logData){
		$userId = $this->session->userdata('id');
		$username = $this->session->userdata('name');
	    $notes=str_replace("{ADMIN_USER_NAME}",$username, $logData['description']);
		$userlogData['user_id']=$userId;
		$userlogData['log_title']=$logData['log_title'];
		$userlogData['description']=$notes;
		$userlogData['ip_address']=$_SERVER['REMOTE_ADDR'];
		$this->db->insert('userlogs',$userlogData);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		}
		//return $result;
    }
	
	  function userlogs(){
        $data['userlogs'] = $this->Logs_model->get_user_logs();	
        //pre($data['userlogs']);
        $data['_view'] = 'admin/logs/userlogs';
        $this->load->view('layouts/admin/body',$data);
    }
	
}
//End of logs controller