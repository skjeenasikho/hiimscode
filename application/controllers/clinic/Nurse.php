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
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  
		$userGroupID=$this->session->userdata('group_id');
		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of nurse table's index to get query
	 *
	 */
    function index(){
		
        $data['nurse'] = $this->Nurse_model->get_limit_nurse();		
        $data['_view'] = 'clinic/nurse/index';
        $this->load->view('layouts/clinic/body',$data);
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
								redirect('clinic/nurse/save');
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
					redirect('clinic/nurse/index');
				}else{
					$data['_view'] = 'clinic/nurse/form';
					$this->load->view('layouts/clinic/body',$data);
				}
			} //save
			else{
				if(isset($_POST) && count($_POST) > 0){ 
				     $result = $this->db->get_where('nurse',array('email'=>$params['email']))->num_rows();
		            if($result==0){
					 if(!empty($password)){
					  $params['password'] = md5($password);
					 }			
					  $nurse_id = $this->Nurse_model->add_nurse($params);
					  redirect('clinic/nurse/index');
					}else{
				    $this->session->set_flashdata('error', 'User Email already exist');
				    redirect('clinic/nurse/save');
				  }	
				}else{  
					$data['nurse'] = $this->Nurse_model->get_nurse(0);
					$data['_view'] = 'clinic/nurse/form';
					$this->load->view('layouts/clinic/body',$data);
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
        $data['_view'] = 'clinic/nurse/details';
        $this->load->view('layouts/clinic/body',$data);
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
            redirect('clinic/nurse/index');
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
			include(APPPATH.'views/clinic/nurse/print_template.php');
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
			   redirect('clinic/nurse/index');
			}else{
			$this->session->set_flashdata('error', 'Error! Password not update! Please try again');	
			// redirect('clinic/doctor/index');
			redirect($_SERVER['HTTP_REFERER']);
			}
		  }else{
		   $data['nurse'] = $this->Nurse_model->get_nurse($id);
		  $data['id'] = $id; 
          $data['_view'] = 'clinic/nurse/password';
          $this->load->view('layouts/clinic/body',$data);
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
		$data['_view'] = 'clinic/nurse/index';
        $this->load->view('layouts/clinic/body',$data);
	}
}
//End of Nurse controller