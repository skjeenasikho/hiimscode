<?php
/**
 * Author: Sandeep Kumar
 * Desc:Login Controller
 *
 */
class Login extends CI_Controller{
    
	private $dailerToken;
	private $dailerUserName;
	private $dailerLocationId;
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('Sendsmslib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Users_model');	
        $this->load->model('Login_model');
        
        $this->dailerToken      = "NmAD3VEkOg3VYdRrh1ZSHdJMZvouOXJRlRtWd0rYpFOGnEZ3R6";
		$this->dailerUserName   = "iframetest";
		$this->dailerLocationId = "c57413f1-3864-4fac-ad80-5109c5a415fe";
    
    } 
    /*
     * Login view of Login
     */
    function index($msg=''){
		$data['msg'] = $msg; 
		$data['email'] = ""; 
		$data['password'] = "";
        $data['_view'] = 'team/login/index';
        $this->load->view('layouts/team/login_body',$data);		
    }
	/*
     * login_process of Login
     */
    function login_process(){ 
      if(html_escape($this->input->post('otp_submit'))=='otpSubmit' && count($_POST) > 0){  
			$otpValidate=$this->Login_model->otp_validate();
			if($otpValidate>0){
			  if($this->session->userdata['group_id']){
			      $loginType=$this->db->select('login_type')->where('id',$this->session->userdata['id'])->get('users')->row_array();
			      if($loginType){
			       $this->Login_model->add_login_logs($this->session->userdata['id'],'team',$loginType['login_type']); 
			      }
				 $this->session->set_userdata('validated', true); 
			     $this->last_login($this->session->userdata['id']);
				 redirect('team');
			     }else{
			      $this->session->unset_userdata('validated');    
				  $this->session->set_flashdata('error', 'Invalid OTP OR time out.');
                  redirect('team/login/otp');
			     }
			}else{
			    $this->session->unset_userdata('validated');
				$this->session->set_flashdata('error', 'Invalid OTP OR time out.');
                redirect('team/login/otp');
			}
        }
		
	    // Validate the user can login
        $result = $this->Login_model->validate();		
        // Now we verify the result
        if(! $result){
            // If user did not validate, then show them login page again
			$msg = '<font color=red>Invalid username and/or password.</font><br />';
            $this->index($msg);
        }else{
			if($result[0]['branch_id']>0){	
			//Login with OTP
			if($result[0]['login_type']=='otp'){		  
			     $otp = mt_rand(1000, 9999);
			     $expTime=date("Y-m-d H:i:s", strtotime("+10 minutes"));
                 $params=array('otp'=>$otp,'otp_expire'=>$expTime);		  
			     $this->Users_model->update_users($result[0]['id'],$params);
			     //SMS for registration of patient 
				 //$message="Hi your OTP for Login is only valid for 10 minutes $otp. TEAM SHUDDHI";
				 $message="$otp is your login OTP. Valid for 10 minutes only. Please do not share it with anyone. - Jeena Sikho HiiMS";
				 $mobile = $result[0]['phone'];
				 $tempId="1777178653118819978";
				 $sender = "SHUDHI";
				 $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				 $this->session->unset_userdata('validated');
				 $this->session->set_flashdata('success', 'OTP sent to registered mobile no.');
                 redirect('team/login/otp');            			 
			    }
				//Check ip network before Login 
				if($result[0]['login_type']=='ip'){
			    $branchIps = $this->Login_model->get_branch_ip_network($result[0]['branch_id']); 
				if(!empty($branchIps)){
              	 $myip=$_SERVER['REMOTE_ADDR'];
				 $checkNetwork=$this->search_network_ip('networkips', $myip, $branchIps);		
				   if($checkNetwork==1){ 
				     if($this->session->userdata['group_id']){
				         $this->Login_model->add_login_logs($this->session->userdata['id'],'team','ip');
						 $this->last_login($this->session->userdata['id']);
						 redirect('team');
					   }
				     }else{ 
				        $this->session->unset_userdata('validated'); 
                        $msg = '<font color=red>Invalid IP Address! Please contact admin.</font><br />';
                        $this->index($msg);
				     }	
				 }else{ 
				     $this->session->unset_userdata('validated');
                     $msg = '<font color=red>No IP Network Added for this branch! Please contact  to Admin.</font><br />';
                     $this->index($msg);
				 }					
			           			 
			    }
				 //Check ip network and send to otp before Login 
				if($result[0]['login_type']=='ip-otp'){
			    $branchIps = $this->Login_model->get_branch_ip_network($result[0]['branch_id']);
				if(!empty($branchIps)){
				$myip=$_SERVER['REMOTE_ADDR'];
				$checkNetwork=$this->search_network_ip('networkips', $myip, $branchIps);		
				 if($checkNetwork==1){ 	  
					 $otp = mt_rand(1000, 9999);
					 $expTime=date("Y-m-d H:i:s", strtotime("+10 minutes"));
					 $params=array('otp'=>$otp,'otp_expire'=>$expTime);		  
					 $this->Users_model->update_users($result[0]['id'],$params);
					 //SMS for registration of patient 
					//  $message="Hi your OTP for Login is only valid for 10 minutes $otp. TEAM SHUDDHI";
					//  $mobile = $result[0]['phone'];
					//  $tempId="1007480164571803595";
					 $message="$otp is your login OTP. Valid for 10 minutes only. Please do not share it with anyone. - Jeena Sikho HiiMS";
				     $mobile = $result[0]['phone'];
				     $tempId="1777178653118819978";
					 $sender = "SHUDHI";
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 $this->session->unset_userdata('validated');
					 $this->session->set_flashdata('success', 'OTP sent to registered mobile no.');
					 redirect('team/login/otp'); 
				     }else{
				      $this->session->unset_userdata('validated');     
                      $msg = '<font color=red>Invalid IP Network! Please contact  to Admin.</font><br />';
                      $this->index($msg);
				     }
                  }else{
                    $this->session->unset_userdata('validated');  
                    $msg = '<font color=red>No IP Network Added for this branch! Please contact  to Admin.</font><br />';
                    $this->index($msg);
				  }					   
			    }
			
            // If user did validate, 
            // Send them to admin area
			if($result[0]['login_type']=='no-auth'){
				if($this->session->userdata['group_id']){ 
				  $this->Login_model->add_login_logs($this->session->userdata['id'],'team','no-auth');    
				  $this->last_login($this->session->userdata['id']);
				  $this->dialerLogin($result[0]['dialer_username']);
				  redirect('team');
				}else{
				  $this->do_logout();
				}
			}
			}else{
			     if($this->session->userdata['group_id']){
			       $this->Login_model->add_login_logs($this->session->userdata['id'],'team','no-auth');    
				  $this->last_login($this->session->userdata['id']);
				  $this->dialerLogin($result[0]['dialer_username']);
				  redirect('team');
				}else{
				  $this->do_logout();
				}	
			}
						
			
        }
	}
	
	// php function to search multi-dimensional array
  function search_network_ip($key, $st, $array) {
   foreach ($array as $k => $v) {
       if ($v[$key] === $st) {
           return true;
       }
   }
   return false;
 }
 
 
 	function dialerLogin($dailerUserName){
 	    
 	    //$user = My_model::fetchOne('users', ['id' => _allSession()['id'], 'dialer_username' ] );
		$ch = curl_init("https://jeenasikho.smartpingcc.io/cc/api/v1/agent/login");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Cookie: agent_domainHost=ayurveda.smartpingcc.io; agent_usage_type=Callcenter; agent_user_token=c59bd9c666649babb51b9a73f27566815f39be392fbfb93e; agent_domainHost=jeenasikho.smartpingcc.io; agent_usage_type=Callcenter; agent_user_token=bd4be325a7d9ee38cbb2be5174c55c618482ae0fc2d4511f; openpbx_cc_session=NDRKBQiGcIx5hVfYXAvsPuI1c8a7BbTB8gUzFL9P',
		]);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
			'token' => $this->dailerToken,
			'location_id' => $this->dailerLocationId,
			'username' => $dailerUserName??''
		]));

		$response = curl_exec($ch);
		$this->session->set_userdata('dailerLogin', $response);
		curl_close($ch);

// 		$ch = curl_init("https://jeenasikho.smartpingcc.io/cc/api/v1/agent/login");
// 		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// 		curl_setopt($ch, CURLOPT_HTTPHEADER, [
// 			'Content-Type: application/json',
// 			'Cookie: agent_domainHost=ayurveda.smartpingcc.io; agent_usage_type=Callcenter; agent_user_token=c59bd9c666649babb51b9a73f27566815f39be392fbfb93e; agent_domainHost=jeenasikho.smartpingcc.io; agent_usage_type=Callcenter; agent_user_token=bd4be325a7d9ee38cbb2be5174c55c618482ae0fc2d4511f; openpbx_cc_session=NDRKBQiGcIx5hVfYXAvsPuI1c8a7BbTB8gUzFL9P',
// 		]);
// 		curl_setopt($ch, CURLOPT_POST, true);
// 		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
// 			'token' => $this->dailerToken,
// 			'location_id' => $this->dailerLocationId,
// 			'username' => $dailerUserName
// 		]));

// 		$response = curl_exec($ch);
// 		$this->session->set_userdata('dailerLogin', $response);
// 		curl_close($ch);
	}

  function otp(){
		$data['msg'] = "";
        $data['_view'] = 'team/login/otp';
        $this->load->view('layouts/team/login_body',$data); 
		 
	 }
	
  function last_login($id){
	    $params=array('last_login'=>date('Y-m-d H:i:s'));
		$this->db->where('id',$id);
	    $status = $this->db->update('users',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;	
	}
	
	public function do_logout(){
        $this->session->sess_destroy();
        redirect('team/login/index');
    }
}
