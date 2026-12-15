<?php
/**
 * Author: Amirul Momenin
 * Desc:Login Controller
 *
 */
class Login extends CI_Controller{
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
    } 
    /*
     * Login view of Login
     */
    function index($msg=''){ 
		$data['msg'] = $msg; 
		$data['email'] = ""; 
		$data['password'] = "";
		$data['clientIP'] = $this->customlib->get_client_ip();
        $data['_view'] = 'admin/login/index';
        $this->load->view('layouts/admin/login_body',$data);
    }
	/*
     * login_process of Login
     */
   function login_process(){ 
	  $user_cookie = get_cookie('user_id_store');
      if(html_escape($this->input->post('otp_submit'))=='otpSubmit' && count($_POST) > 0){  
			$otpValidate=$this->Login_model->otp_validate();
			if($otpValidate>0){
			  if($this->session->userdata['group_id']){
			       $loginType=$this->db->select('login_type')->where('id',$this->session->userdata['id'])->get('users')->row_array();
			      if($loginType){
			         $this->Login_model->add_login_logs($this->session->userdata['id'],'user',$loginType['login_type']);
			      }
				 $this->session->set_userdata('validated', true); 
			     $this->last_login($this->session->userdata['id']);
				  if($this->session->userdata['group_id']=='14'){
					redirect('clinicmain'); 
				   }else{
				    redirect('homecontroller');
				   }
			     }else{
			     $this->session->unset_userdata('validated');    
				  $this->session->set_flashdata('error', 'Invalid OTP OR time out.');
                  redirect('admin/login/otp');
			     }
			}else{
			    $this->session->unset_userdata('validated');
				$this->session->set_flashdata('error', 'Invalid OTP OR time out.');
                redirect('admin/login/otp');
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
                 redirect('admin/login/otp');            			 
			    }
				//Check ip network before Login 
				if($result[0]['login_type']=='ip'){
			    $branchIps = $this->Login_model->get_branch_ip_network($result[0]['branch_id']); 
				if(!empty($branchIps)){
              	 //$myip=$_SERVER['HTTP_X_FORWARDED_FOR'];
				 $myip=$this->customlib->get_client_ip();
				 $checkNetwork=$this->search_network_ip('networkips', $myip, $branchIps);		
				   if($checkNetwork==1){ 
				     if($this->session->userdata['group_id']){
				         $this->Login_model->add_login_logs($this->session->userdata['id'],'user','ip');
						 $this->last_login($this->session->userdata['id']);
						  if($this->session->userdata['group_id']=='14'){
							redirect('clinicmain'); 
						   }else{
							if($user_cookie){
								redirect($user_cookie);

							}else{
								redirect('homecontroller');
							}
							
						   }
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
				//$myip=$_SERVER['HTTP_X_FORWARDED_FOR'];
				$myip=$this->customlib->get_client_ip();
				$checkNetwork=$this->search_network_ip('networkips', $myip, $branchIps);		
				 if($checkNetwork==1){ 	  
					 $otp = mt_rand(1000, 9999);
					 $expTime=date("Y-m-d H:i:s", strtotime("+10 minutes"));
					 $params=array('otp'=>$otp,'otp_expire'=>$expTime);		  
					 $this->Users_model->update_users($result[0]['id'],$params);
					 //SMS for registration of patient 
					//  $message="Hi your OTP for Login is only valid for 10 minutes $otp. TEAM SHUDDHI";
					//  $mobile = $result[0]['phone'];
					//  $tempId="1707172967245948300";
					 $message="$otp is your login OTP. Valid for 10 minutes only. Please do not share it with anyone. - Jeena Sikho HiiMS";
				     $mobile = $result[0]['phone'];
				     $tempId="1777178653118819978";
					 $sender = "SHUDHI";
					 $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
					 $this->session->unset_userdata('validated');
					 $this->session->set_flashdata('success', 'OTP sent to registered mobile no.');
					 redirect('admin/login/otp'); 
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
				  $this->Login_model->add_login_logs($this->session->userdata['id'],'user','no-auth');    
				  $this->last_login($this->session->userdata['id']);
				   if($this->session->userdata['group_id']=='14'){
					redirect('clinicmain'); 
				   }else{
					if($user_cookie){
						redirect($user_cookie);

					}else{
						redirect('homecontroller');
					}
				   }
				}else{
				  $this->do_logout();
				}
			}
			}else{
			     if($this->session->userdata['group_id']){
				  $this->last_login($this->session->userdata['id']);
				  $this->Login_model->add_login_logs($this->session->userdata['id'],'user','no-auth');
				   if($this->session->userdata['group_id']=='14'){
					redirect('clinicmain'); 
				   }else{
				    if($user_cookie){
						redirect($user_cookie);

					}else{
						redirect('homecontroller');
					}
				   }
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
	
	 function otp(){
		$data['msg'] = "";
        $data['_view'] = 'admin/login/otp';
        $this->load->view('layouts/admin/login_body',$data); 
		 
	 }
	
	function register(){   
	    $data['msg'] = "";
        $data['_view'] = 'admin/login/register';
        $this->load->view('layouts/admin/login_body',$data);
    }
	
	function register_process(){
        $msg = "";
		$result = $this->db->get_where('users',array('email'=>$this->input->post('email')))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		if($result['email'] == $this->input->post('email')){
		  $msg = '<font color=red>This email already has been used to register.</font><br />';
		}else{
			$params = array(
							'email' =>$this->input->post('email'),
							'password' =>$this->input->post('password'),
							'first_name' =>$this->input->post('first_name'),
							'last_name' =>$this->input->post('last_name'),
				      );
			$users_id = $this->Users_model->add_users($params);
			if($users_id){
				$msg = '<font color=green>Registration has been completed sucessfully.</font><br />';
			}
		}
		$data['msg'] = $msg; 
		$data['_view'] = 'admin/login/register';
        $this->load->view('layouts/admin/login_body',$data);
    }
	
	
	function forget_password(){
		$data['msg'] = ''; 
        $data['_view'] = 'admin/login/forget-password';
        $this->load->view('layouts/admin/login_body',$data);
    }
	
	function forget_password_process(){
		$msg = "";
		$result = $this->db->get_where('users',array('email'=>$this->input->post('email')))->row_array();		
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		if($result['email'] != $this->input->post('email')){
		  $msg = '<font color=red>This email is not registered.</font><br />';
		}else{
			$rand = rand(0000,9999);
			$params = array(
							'password' =>$rand,
				      );
			$users_id = $this->Users_model->update_users($result['id'],$params);
			if($users_id){
				$this->load->library('email');
				$this->email->from('your@example.com', 'Your Name');
				$this->email->to($result['email']);
				//$this->email->cc('another@another-example.com');
				//$this->email->bcc('them@their-example.com');
								
				$this->email->subject('Reset Password');
				$this->email->message('Your New Password is '.$rand);
				
				$this->email->send();
				$msg = '<font color=green>An email has been sent with new password.Login and change your password.</font><br />';
			}
		}
		$data['msg'] = $msg; 
        $data['_view'] = 'admin/login/forget-password';
        $this->load->view('layouts/admin/login_body',$data);
    }
	
	public function do_logout(){
        $this->session->sess_destroy();
        redirect('admin/login/index');
    }
	
}
