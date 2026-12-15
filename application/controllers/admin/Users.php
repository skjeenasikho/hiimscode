<?php

 /**
 * Author: Amirul Momenin
 * Desc:Users Controller
 *
 */
class Users extends CI_Controller{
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
		$this->load->model('Logs_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,17);
		$ids = [1970, 1971];
		if (!in_array($userGroupID, $group) && !in_array(_allSession('id'), $ids ) ) {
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
		
        $data['users'] = $this->Users_model->get_limit_users();		
        $data['_view'] = 'admin/users/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save users
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   	
		$params = array(
		    'branch_id' => html_escape($this->input->post('branch_id')),
   		    'name' => html_escape($this->input->post('full_name')),
			'email' => html_escape($this->input->post('email')),
			'emp_id' => html_escape($this->input->post('emp_id')),			
			'phone' => html_escape($this->input->post('phone')),
			'group_id' => html_escape($this->input->post('group_id')),
			'ip_address' => $this->input->ip_address(),
			'login_type' => html_escape($this->input->post('login_type')),
			'status' => html_escape($this->input->post('status')),
			);	 
		
		$data['id'] = $id;
		$password = html_escape($this->input->post('password'));
		//update		
        if(isset($id) && $id>0){
			$data['users'] = $this->Users_model->get_users($id);
		    if(isset($_POST) && count($_POST) > 0){   
                if(!empty($password)){
                 $params['password'] = md5($password);
				}					
                $this->Users_model->update_users($id,$params);
				//user logs
                 $todayDate=date('Y-m-d h:i:s');
                 $oldUserData=json_encode($data['users']);
                 $newUserData=json_encode($params);
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been updated user data:-{$oldUserData} and replace with:- {$newUserData} on Date:- {$todayDate}";
				 $logData=array('log_title'=>'user update','description'=>$notes);
				 if($id!=178)
				 $this->Logs_model->write_user_logs($logData);
				if($params['group_id']==10){
					$agentParams=array(
					'manager_id'=>html_escape($this->input->post('manager_id')),
					'agent_id'=>$id,
				);
				 if(empty($data['users']['manager_id']) && empty($data['users']['agent_id'])){
				  $id = $this->Users_model->add_manager_agents($agentParams);	
				 }else{ 
				  $id = $this->Users_model->update_manager_agents($agentParams);
				 }
				}
                redirect('admin/users/index');
            }else{
                $data['_view'] = 'admin/users/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
				$result = $this->db->get_where('users',array('emp_id'=>$params['emp_id']))->num_rows();
				if($result ==0){
                if(!empty($password)){
                 $params['password'] = md5($password);
				}	
                $users_id = $this->Users_model->add_users($params);
					//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been added new user with User ID:-{$users_id} and User name:- {$params['name']} on Date:- {$todayDate}";
				 $logData=array('log_title'=>'New user register','description'=>$notes);
				 $this->Logs_model->write_user_logs($logData);
				 //admin logs end
				if($params['group_id']==10){
					$agentParams=array(
					'manager_id'=>html_escape($this->input->post('manager_id')),
					'agent_id'=>$users_id,
				);
				$id = $this->Users_model->add_manager_agents($agentParams);
				}
                redirect('admin/users/index');
				}else{
					$this->session->set_flashdata('error', 'User Employee Id already exist');
					redirect('admin/users/save');
				}
            }else{  
			    $data['users'] = $this->Users_model->get_users(0);
                $data['_view'] = 'admin/users/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
	
	/**
     * Details users
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['users'] = $this->Users_model->get_users($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/users/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting users
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $users = $this->Users_model->get_users($id);

        // check if the users exists before trying to delete it
        if(isset($users['id'])){
            $this->Users_model->delete_users($id);
            redirect('admin/users/index');
        }
        else
            show_error('The users you are trying to delete does not exist.');
    }
	
	
    /**
     * Export users
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'users_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $usersData = $this->Users_model->get_all_users();
		   //print_r($usersData);
		   //die;
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Name","Username/Email","Emp ID","Phone","Group Id","Status","Created At","Last UPdate","Branch","Group","Created By"); 
		   fputcsv($file, $header);
		   foreach ($usersData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('status', 'active');
		    $this->db->order_by('id', 'desc');
		    $users = $this->db->get('users')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/users/print_template.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");					
			$mpdf=new mPDF('','A4'); 
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13); 
			//$mpdf->mirrorMargins = true;
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;	
	  }
	   
	}
	
	
	//search function
		function search(){
		if($this->input->post()){
			$branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
		}else{
			$key = $_SESSION['key'];
			$branch_id = $_SESSION['branch_id'];
		}

		if(!empty($branch_id)){
         $this->db->where('branch_id', $branch_id);
	     }

		$this->db->order_by('id', 'desc');
        $data['users'] = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/users/index';
        $this->load->view('layouts/admin/body',$data);
	}
	/**....................................
     *  field user champion/call center list 
	 *
     */
	function field_user_list(){ 
	    $data['field'] = $this->Userlead_model->get_field_user_list(); 
		$data['_view'] = 'admin/lead/field_user_list';
		$this->load->view('layouts/admin/body',$data);
	}
	
	/**
     * Save user field user 
	 *@param $id - primary key to update
	 *
     */
    function field_user_save($id=-1){   			
		$params = array(
				'name' => html_escape($this->input->post('name')),
				'gender' => html_escape($this->input->post('gender')),
				'email' => html_escape($this->input->post('email')),
				'phone_number' => html_escape($this->input->post('phone_number')),
				'username' => html_escape($this->input->post('username')),
				'manager_id' => html_escape($this->input->post('manager_id')),
				'group_id' => html_escape($this->input->post('group_id')),
				'status' => html_escape($this->input->post('status')),
			);
		 		 
			$data['id'] = $id;
			$password = html_escape($this->input->post('password'));
			//update		
			if(isset($id) && $id>0){
			$data['field'] = $this->Userlead_model->get_field_user_detail($id);
              if(isset($_POST) && count($_POST) > 0){ 
                $params['status'] = html_escape($this->input->post('status'));
			    if(!empty($password)){
                 $params['password'] = md5($password);
				}
		        $this->Userlead_model->update_field_user($id,$params);
				//userlogs start
				$todayDate=date('Y-m-d h:i:s');
                 $oldUserData=json_encode($data['field']);
                 $newUserData=json_encode($params);
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been updated field user data:-{$oldUserData} and replace with:- {$newUserData} on Date:- {$todayDate}";
				 $logData=array('log_title'=>'field user update','description'=>$notes);
				 $this->Logs_model->write_user_logs($logData);
				 //userlogs end
                redirect('admin/users/field_user_list');
              }else{
                $data['_view'] = 'admin/lead/field_user_form';
                $this->load->view('layouts/admin/body',$data);
               }
            }  //save
		  else{
			if(isset($_POST) && count($_POST) > 0){
			  $result = $this->db->get_where('field_users',array('username'=>$params['username']))->num_rows();
			  if($result==0){ 					  
				  if(!empty($password)){
				   $params['password'] = md5($password);
				  }			
				  $id = $this->Userlead_model->add_field_user($params);
                  //userlogs start
				  $todayDate=date('Y-m-d h:i:s');
				  $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been added new field user with User ID:-{$id} and User name:- {$params['name']} on Date:- {$todayDate}";
				  $logData=array('log_title'=>'New field user register','description'=>$notes);
				  $this->Logs_model->write_user_logs($logData);
                  //userlogs end  
				  redirect('admin/users/field_user_list');
			  }else{
			$this->session->set_flashdata('error', 'Username already exist');
			redirect('admin/users/field_user_list');
		   }	
			}else{  
			  $data['field'] = $this->Userlead_model->get_field_user_list(0);
			  $data['_view'] = 'admin/lead/field_user_form';
			  $this->load->view('layouts/admin/body',$data);
		   }
		  }
	}
	/**
     * Details field user
	 * @param $id - primary key to get record
	 *
     */
	function field_user_detail($id){
        $data['field'] = $this->Userlead_model->get_field_user_detail($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/lead/field_user_detail';
        $this->load->view('layouts/admin/body',$data);
	}
	
}
//End of Users controller