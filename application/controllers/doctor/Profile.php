<?php

 /**
 * Author: Amirul Momenin
 * Desc:Users Controller
 *
 */
class Profile extends CI_Controller{
    function __construct()
    {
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
		$this->load->model('Logs_model');
		if(! $this->session->userdata('validated')){
				redirect('doctor/login/index');
			}  
    } 

    /**
	 * Index Page for this controller.
	 *
	 */
    function index()
    {
		$limit = 10;
        $data['users'] = $this->Doctor_model->get_doctor($this->session->userdata['id']);
	    $data['_view'] = 'doctor/profile/index';
        $this->load->view('layouts/doctor/body',$data);
    }
	
	   function reset_password(){
	    $userID=$this->session->userdata('id');
	    $data['user'] = $this->Doctor_model->get_doctor($userID);
	    $data['id'] = $userID;
        $data['_view'] = 'doctor/profile/reset_password';
        $this->load->view('layouts/doctor/body',$data);
	}
	
	function reset_password_process(){
		 $userId= $this->input->post('userId');
		 $password = html_escape($this->input->post('password'));
		 $confirmPassword = html_escape($this->input->post('confirm_password'));
		 $result = $this->Doctor_model->get_doctor($userId);
		 $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		if(md5($password) == $result['password']) {	
		   $this->session->set_flashdata('error', 'You cannot set your last used password again.');
           redirect('doctor/profile/reset_password');  
        }elseif($password != $confirmPassword){
         $this->session->set_flashdata('error', 'Password and confirm password do not match');
           redirect('doctor/profile/reset_password');   
        }else{
        $passwordExpire= date('Y-m-d', strtotime('+45 days'));
		$params=array('password'=>MD5($password),'password_expire'=>$passwordExpire);		  
    	$this->Doctor_model->update_doctor($result['id'],$params);
    	 $todayDate=date('Y-m-d h:i:s');
         $notes="User<b> {{ADMIN_USER_NAME}} </b>has been updated the password on Date:- {$todayDate}";
		 $logData=array('log_title'=>'reset doctor password','description'=>$notes);
		 $this->Logs_model->write_user_logs($logData);
	    $this->session->set_flashdata('success', 'Password updated successfully! Please use your new password for future logins.');
        $this->session->set_userdata(['password_expire' => $passwordExpire]);
	    redirect('doctor/profile/reset_password');
      }
    }
    
}
