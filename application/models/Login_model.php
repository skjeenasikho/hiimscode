<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/* Author: Amirul Momenin
 * Description: Login model class
 */
class Login_model extends CI_Model{
    function __construct(){
        parent::__construct();
    }
    
    public function validate(){
        // grab user input
        $email = $this->security->xss_clean($this->input->post('email'));
        $password = $this->security->xss_clean(md5($this->input->post('password')));
        
        // Prep the query
		$this->db->where('status', 'active');
        $this->db->where('email', $email);
        $this->db->where('password', $password);       
        // Run the query
        $result = $this->db->get('users')->result_array();
        // Let's check if there are any results
        if(count($result) == 1){
            // If there is a user, then create session data
            $data = array(
                    'id' => $result[0]['id'],
					'login_branch' => $result[0]['branch_id'],
                    'email' => $result[0]['email'],
                    'name' => $result[0]['name'],
                    'group_id' => $result[0]['group_id'],
                    'password_expire' => $result[0]['password_expire'],
				    'validated' => true
                    );
            $this->session->set_userdata($data);
            return $result;
        }
        // If the previous process did not validate
        // then return false.
        return false;
    }
	
	 public function otp_validate(){
		 $userID=$this->session->userdata['id'];
		 $login_otp = html_escape($this->input->post('login_otp'));
		 $timeNow=date("Y-m-d H:i:s");
		 $this->db->where('id',  $userID);
         $this->db->where('otp', $login_otp);
         $this->db->where('otp_expire >', $timeNow);
         $this->db->where('status', 'active');		 
        // Run the query
         $result = $this->db->from("users")->count_all_results();
		 $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	 }
	 
	 public function get_branch_ip_network($branch_id){
		$this->db->select('networkips');
		$this->db->where('status', 'active');
        $this->db->where('branch_id', $branch_id);          
        // Run the query
        $result = $this->db->get('branch_ip')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result; 		 
	 }
	 
	 public function doctor_validate(){
        // grab user input
		
		$login_type = html_escape($this->input->post('login_type'));
        $email = $this->security->xss_clean($this->input->post('email'));
        $password = $this->security->xss_clean($this->input->post('password'));
        // Prep the query
        $this->db->where('email', $email);
        $this->db->where('password', md5($password));
         $this->db->where('status', 'active');
        // Run the query
		if($login_type=='doctor'){
        $result = $this->db->get('doctor')->result_array();
		}else{
		$result = $this->db->get('nurse')->result_array();	
		}
	    // Let's check if there are any results
        if(count($result) == 1){ 
            // If there is a user, then create session data
            $data = array(
                    'id' => $result[0]['id'],
					'name' => $result[0]['name'],
					'login_branch' => $result[0]['branch_id'],
                    'email' => $result[0]['email'],
					'group_id' => $result[0]['group_id'],
					'login_type' => $login_type,
                    'file_picture' => $result[0]['img_url'],
                    'password_expire' => $result[0]['password_expire'],
                    'validated' => true
                    );
            $this->session->set_userdata($data);
            return $result;
        }
	    // If the previous process did not validate
        // then return false.
        return false;
    }
	
	public function doctor_otp_validate(){
		 $userID=$this->session->userdata['id'];
		 $userLoginType=$this->session->userdata['login_type'];
		 $login_otp = html_escape($this->input->post('login_otp'));
		 $timeNow=date("Y-m-d H:i:s");
		 $this->db->where('id',  $userID);
         $this->db->where('otp', $login_otp);
         $this->db->where('otp_expire >', $timeNow);
         $this->db->where('status', 'active');		 
        // Run the query
         if($userLoginType=='doctor'){
		  $result = $this->db->from("doctor")->count_all_results();
		 }else{
		  $result = $this->db->from("nurse")->count_all_results();	 
		 }
		 $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	 }
	 
	public function team_validate(){
        // grab user input
        $email = $this->security->xss_clean($this->input->post('email'));
        $password = $this->security->xss_clean(md5($this->input->post('password')));
        
        // Prep the query
	    $this->db->where('email', $email);
        $this->db->where('password', $password);
         $this->db->where('status', 'active');	
        
        // Run the query
        $result = $this->db->get('users')->result_array();
        // Let's check if there are any results
        if(count($result) == 1){
            // If there is a user, then create session data
            $data = array(
                    'id' => $result[0]['id'],
					'login_branch' => $result[0]['branch_id'],
                    'email' => $result[0]['email'],
                    'name' => $result[0]['name'],
                    'group_id' => $result[0]['group_id'],
				    'validated' => true
                    );
            $this->session->set_userdata($data);
            return true;
        }
        // If the previous process did not validate
        // then return false.
        return false;
    }
	
	    public function field_user_validate(){
        // grab user input
        $username = $this->security->xss_clean($this->input->post('username'));
        $password = $this->security->xss_clean(md5($this->input->post('password')));
        
        // Prep the query
	    $this->db->where('username', $username);
        $this->db->where('password', $password);       
        $this->db->where('status', 'active');
        // Run the query
        $result = $this->db->get('field_users')->result_array();
	    // Let's check if there are any results
        if(count($result) == 1){
            // If there is a user, then create session data
            $data = array(
                    'id' => $result[0]['id'],
					'name' => $result[0]['name'],
                    'username' => $result[0]['username'],
					'user_type' => 'request',
					'group_id' => $result[0]['group_id'],
                    'validated' => true
                    );
            $this->session->set_userdata($data);
	        return $result;
        }
        // If the previous process did not validate
        // then return false.
        return false;
    }
    
	public function add_login_logs($userid,$userType,$loginType){
     //$myip=$_SERVER['REMOTE_ADDR'];
     $myip=$_SERVER['HTTP_X_FORWARDED_FOR']??0;
     $params=array(
            'login_user_id' => $userid,
			'user_type ' => $userType,
            'ip_address ' => $myip,
			'login_type ' => $loginType
            );
     $this->db->insert('login_logs',$params);        
    }
}
?>