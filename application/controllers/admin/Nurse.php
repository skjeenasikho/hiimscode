<?php

 /**
 * Author: Amirul Momenin
 * Desc:Nurse Controller
 *
 */
class Nurse extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Nurse_model');
		$this->load->model('Logs_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  
		$userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,8, VIEWGROUP);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of nurse table's index to get query
	 *
	 */
    function index(){
		$branch_id = $this->uri->segment(4);
        $data['nurse'] = $this->Nurse_model->get_limit_nurse($branch_id);		
        $data['_view'] = 'admin/nurse/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save nurse
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){ 
         $img_url = "";		
		  $params = array(
				'branch_id' => html_escape($this->input->post('branch_id')),
				'img_url' => $img_url,
				'name' => html_escape($this->input->post('name')),
				'email' => html_escape($this->input->post('email')),
				'address' => html_escape($this->input->post('address')),
				'phone' => html_escape($this->input->post('phone')),
				'emp_id' => html_escape($this->input->post('emp_id')),
				'login_type' => html_escape($this->input->post('login_type')),
				);
		
				if(isset($_POST) && count($_POST) > 0)     
					{  
					  if(strlen($_FILES['img_url']['name'])>0 && $_FILES['img_url']['size']>0)
						{
						 $image = time().'-nur-'.$_FILES["img_url"]['name'];
						 $config['upload_path']          = "./public/uploads/images/nurse";
						 $config['allowed_types']        = "gif|jpg|png";
						 $config['max_size']             = 1000;
						 $config['max_width']            = 2000;
						 $config['max_height']           = 1600;
						 $config['file_name'] = $image; 
						 $this->load->library('upload', $config);		
							if ( ! $this->upload->do_upload('img_url'))
							{
								$error = array('error' => $this->upload->display_errors());
								$this->session->set_flashdata('error', $error['error']);
								redirect('admin/nurse/save');
							}
							else
							{
								$upload_data = $this->upload->data();
								$report_image = "uploads/images/nurse/".$upload_data['file_name'];
								$params['img_url'] = $report_image;

							}
						}
						else
						{
							unset($params['img_url']);
						}
					}													    
		 
			$data['id'] = $id;
			$password = html_escape($this->input->post('password'));
			//update		
			if(isset($id) && $id>0){
				$data['nurse'] = $this->Nurse_model->get_nurse($id);
				$params['status'] = html_escape($this->input->post('status'));
				if(isset($_POST) && count($_POST) > 0){ 
					if(!empty($password)){
					 $params['password'] = md5($password);
					 }			
					$this->Nurse_model->update_nurse($id,$params);
					 $todayDate=date('Y-m-d h:i:s');
					$oldUserData=json_encode($data['nurse']);
					$newUserData=json_encode($params);
					$notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been updated nurse data:-{$oldUserData} and replace with:- {$newUserData} on Date:- {$todayDate}";
					$logData=array('log_title'=>'nurse update','description'=>$notes);
					$this->Logs_model->write_user_logs($logData);

					redirect('admin/nurse/index');
				}else{
					$data['_view'] = 'admin/nurse/form';
					$this->load->view('layouts/admin/body',$data);
				}
			} //save
			else{
				if(isset($_POST) && count($_POST) > 0){ 
				     $result = $this->db->get_where('nurse',array('email'=>$params['email']))->num_rows();
					 $employee_id = $this->db->get_where('nurse',array('emp_id'=>$params['emp_id']))->num_rows();
		            if($result==0){
						if($employee_id == 0){
							if(!empty($password)){
							$params['password'] = md5($password);
							}			
							$nurse_id = $this->Nurse_model->add_nurse($params);
							 $todayDate=date('Y-m-d h:i:s');
							$notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been added new nurse with ID:-{$nurse_id} and User name:- {$params['name']} on Date:- {$todayDate}";
							$logData=array('log_title'=>'New nurse register','description'=>$notes);
							$this->Logs_model->write_user_logs($logData);
							redirect('admin/nurse/index');
						}else{
							$this->session->set_flashdata('error', 'Employee Id already exist');
						    redirect('admin/nurse/save');
					    }
					}else{
						$this->session->set_flashdata('error', 'User Email already exist');
						redirect('admin/nurse/save');
					}	
				}else{  
					$data['nurse'] = $this->Nurse_model->get_nurse(0);
					$data['_view'] = 'admin/nurse/form';
					$this->load->view('layouts/admin/body',$data);
				}
			}
		
        
    } 
	
	/**
     * Details nurse
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['nurse'] = $this->Nurse_model->get_nurse($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/nurse/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting nurse
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $nurse = $this->Nurse_model->get_nurse($id);

        // check if the nurse exists before trying to delete it
        if(isset($nurse['id'])){
            $this->Nurse_model->delete_nurse($id);
            redirect('admin/nurse/index');
        }
        else
            show_error('The nurse you are trying to delete does not exist.');
    }
	
	
    /**
     * Export nurse
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'nurse_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $nurseData = $this->Nurse_model->get_all_nurse();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Branch Id","Img Url","Name","Email","Address","Phone","Status","Created At"); 
		   fputcsv($file, $header);
		   foreach ($nurseData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $nurse = $this->db->get('nurse')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/nurse/print_template.php');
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
	
		    /**
     * Password change Nurse
	 * @param $id - primary key to delete record
	 *
     */
    function password($id){
		if(isset($_POST) && count($_POST) > 0){ 
		$password=$this->security->xss_clean($this->input->post('password'));
		$confirm_password=$this->security->xss_clean($this->input->post('confirm_password'));
			if($password == $confirm_password){
			$params = array('password' => md5($password));
			  $this->Nurse_model->update_nurse($id,$params);
			  $this->session->set_flashdata('success', 'Password has been updated successfully');
			   redirect('admin/nurse/index');
			}else{
			$this->session->set_flashdata('error', 'Error! Password not update! Please try again');	
			// redirect('admin/doctor/index');
			redirect($_SERVER['HTTP_REFERER']);
			}
		  }else{
		   $data['nurse'] = $this->Nurse_model->get_nurse($id);
		  $data['id'] = $id; 
          $data['_view'] = 'admin/nurse/password';
          $this->load->view('layouts/admin/body',$data);
		  }
     }
	 
	/**
     * Search nurse
	 * @param $start - Starting of nurse table's index to get query
     */
	function search(){
		if($this->input->post()){			
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
		}else{			
			$branch_id = $_SESSION['branch_id'];
		}		
		if(!empty($branch_id)){
         $this->db->where('branch_id', $branch_id);
	    }
		$this->db->order_by('id', 'desc');
        $data['nurse'] = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}		
		$data['branch_id'] = $branch_id;	
		$data['_view'] = 'admin/nurse/index';
        $this->load->view('layouts/admin/body',$data);
	}
	/**
	 * Index Page for this controller.
	 *@param $start - Starting of nurse table's index to get query
	 *
	 */
    function nurse_list(){
		$branch_id = $this->uri->segment(4);
        $data['nurse'] = $this->Nurse_model->get_active_limit_nurse($branch_id);		
        $data['_view'] = 'admin/nurse/nurse_list';
        $this->load->view('layouts/admin/body',$data);
    }
	/**
     * Search nurse
	 * @param $start - Starting of nurse table's index to get query
     */
	function search_nurse(){
		if($this->input->post()){			
			 $branch_id =$this->input->post('branch_id');
			//$_SESSION['branch_id'] = $branch_id;
		}else{			
			//$branch_id = $_SESSION['branch_id'];
		}		
		if(!empty($branch_id)){
         $this->db->where('branch_id', $branch_id);
	    }
		$this->db->order_by('id', 'desc');
        $data['nurse'] = $this->db->get('nurse')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}		
		$data['branch_id'] = $branch_id;	
		$data['_view'] = 'admin/nurse/nurse_list';
        $this->load->view('layouts/admin/body',$data);
	}
	 /**
     * Export nurse
	 * @param $export_type - CSV or PDF type 
     */
	function export_nurse($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'nurse_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $nurseData = $this->Nurse_model->get_all_active_nurse();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Branch Id","Name","Email","Address","Phone"); 
		   fputcsv($file, $header);
		   foreach ($nurseData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
			$branch_id =$this->session->userdata('login_branch');
			if($branch_id > 0){
				$this->db->where('branch_id', $branch_id);
			}
			$this->db->where('status','active');
		    $this->db->order_by('id', 'desc');
		    $nurse = $this->db->get('nurse')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/nurse/print_template.php');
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
}
//End of Nurse controller