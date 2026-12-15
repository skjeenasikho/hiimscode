<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Doctor Controller
 *
 */
class Doctor extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Doctor_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
    function index(){
        $data['doctor'] = $this->Doctor_model->get_limit_doctor();	
        $data['_view'] = 'clinic/doctor/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save doctor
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
		'department' => html_escape($this->input->post('department')),
		'opd_fee' => html_escape($this->input->post('opd_fee')),
		'login_type' => html_escape($this->input->post('login_type')),
		);
		
		if(isset($_POST) && count($_POST) > 0)     
			{  
			  if(strlen($_FILES['img_url']['name'])>0 && $_FILES['img_url']['size']>0)
				{
				 $image = time().'-doc-'.$_FILES["img_url"]['name'];
		         $config['upload_path']          = "./public/uploads/images/doctor";
				 $config['allowed_types']        = "gif|jpg|png";
				 $config['max_size']             = 1000;
				 $config['max_width']            = 2000;
				 $config['max_height']           = 1600;
				 $config['file_name'] = $image; 
				 $this->load->library('upload', $config);				 
					if (!$this->upload->do_upload('img_url'))
					{
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						redirect('clinic/doctor/save');
					}
					else
					{   
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/doctor/".$upload_data['file_name'];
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
			$data['doctor'] = $this->Doctor_model->get_doctor($id);
              if(isset($_POST) && count($_POST) > 0){ 
               $params['status'] = html_escape($this->input->post('status'));
			    if(!empty($password)){
                 $params['password'] = md5($password);
				}
		        $this->Doctor_model->update_doctor($id,$params);
                redirect('clinic/doctor/index');
              }else{
                $data['_view'] = 'clinic/doctor/form';
                $this->load->view('layouts/clinic/body',$data);
               }
            } //save
		   else{
			  if(isset($_POST) && count($_POST) > 0){
                $result = $this->db->get_where('doctor',array('email'=>$params['email']))->num_rows();
		        if($result==0){ 					  
					if(!empty($password)){
					 $params['password'] = md5($password);
					}			
					$doctor_id = $this->Doctor_model->add_doctor($params);
					redirect('clinic/doctor/index');
				}else{
			  $this->session->set_flashdata('error', 'User Email already exist');
			  redirect('clinic/doctor/save');
			 }	
              }else{  
			    $data['doctor'] = $this->Doctor_model->get_doctor(0);
                $data['_view'] = 'clinic/doctor/form';
                $this->load->view('layouts/clinic/body',$data);
             }
		    }
		
        
    } 
	
	/**
     * Details doctor
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['doctor'] = $this->Doctor_model->get_doctor($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/doctor/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Deleting doctor
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $doctor = $this->Doctor_model->get_doctor($id);

        // check if the doctor exists before trying to delete it
        if(isset($doctor['id'])){
            $this->Doctor_model->delete_doctor($id);
            redirect('clinic/doctor/index');
        }
        else
            show_error('The doctor you are trying to delete does not exist.');
    }
	
	
    /**
     * Export doctor
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
	     // file name 
		   $filename = 'doctor_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $doctorData = $this->Doctor_model->get_csv_export_doctor();	
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Branch","Name","Email","Address","Phone","Department"); 
		   fputcsv($file, $header);
		   foreach ($doctorData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $doctor = $this->db->get('doctor')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/doctor/print_template.php');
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
     * Password change doctor
	 * @param $id - primary key to delete record
	 *
     */
    function password($id){
		if(isset($_POST) && count($_POST) > 0){ 
		$password=$this->security->xss_clean($this->input->post('password'));
		$confirm_password=$this->security->xss_clean($this->input->post('confirm_password'));
			if($password == $confirm_password){
			$params = array('password' => md5($password));
			  $this->Doctor_model->update_doctor($id,$params);
			  $this->session->set_flashdata('success', 'Password has been updated successfully');
			   redirect('clinic/doctor/index');
			}else{
			$this->session->set_flashdata('error', 'Error! Password not update! Please try again');	
			// redirect('clinic/doctor/index');
			redirect($_SERVER['HTTP_REFERER']);
			}
		  }else{
		   $data['doctor'] = $this->Doctor_model->get_doctor($id);
		  $data['id'] = $id; 
          $data['_view'] = 'clinic/doctor/password';
          $this->load->view('layouts/clinic/body',$data);
		  }
     }
	
		/**
     * Search doctor
	 * @param $start - Starting of doctor table's index to get query
     */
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
        $data['doctor'] = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		
		$data['branch_id'] = $branch_id;
		$data['_view'] = 'clinic/doctor/index';
        $this->load->view('layouts/clinic/body',$data);
	}
}
//End of Doctor controller