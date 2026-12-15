<?php

 /**
 * Author: Amirul Momenin
 * Desc:Disease Controller
 *
 */
class Room extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Room_model');
		if(!$this->session->userdata('validated')){
				redirect('admin/login/index');
		} 		
		
		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function index(){
        $data['room'] = $this->Room_model->get_limit_room();		
        $data['_view'] = 'clinic/room/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save room
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){  
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['room'] = $this->Room_model->get_room($id);
		    if(isset($_POST) && count($_POST) > 0){ 
                 if(!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0)
				{
				$attachment=array();
		        $fileCount = count($_FILES['attachment']['name']);
				for ($i = 0; $i < $fileCount; $i++) {
				  $_FILES['file']['name']     = time().'-img'.$i.'-'.$_FILES['attachment']['name'][$i]; 	
				  $_FILES['file']['type']     = $_FILES['attachment']['type'][$i]; 
                  $_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i]; 
                  $_FILES['file']['error']     = $_FILES['attachment']['error'][$i]; 
                  $_FILES['file']['size']     = $_FILES['attachment']['size'][$i]; 
			
			      $config['upload_path']          = "./public/uploads/images/room";
				  $config['allowed_types']        = "jpg|jpeg|png";
				  $config['max_size']             = 2048;
				 
				  $this->load->library('upload', $config);				 
					if (!$this->upload->do_upload('file'))
					 {  
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						redirect('clinic/room/save');
					 }
					else
					 {   
						$upload_data = $this->upload->data();
						$room_image = "uploads/images/room/".$upload_data['file_name'];
						$attachment[] = $room_image;
					 }
				  }
				}
				
				if(!empty($attachment)){  
				 $arrayFirst=unserialize($data['room']['room_images']);
				  if(!empty( $arrayFirst)){
				   $finalAttach = array_merge($arrayFirst, $attachment);
			       $params['room_images']=serialize($finalAttach); 
				  }else{
				   $params['room_images']=serialize($attachment); 
				  }
				}
			    $params['bed_capacity'] = html_escape($this->input->post('bed_capacity'));
				$params['room_number'] = html_escape($this->input->post('room_number'));
				$params['room_toilet'] = html_escape($this->input->post('room_toilet'));
					
                $this->Room_model->update_room($id,$params);
                redirect('clinic/room/index');
            }else{
                $data['_view'] = 'clinic/room/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
			
			    if(!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0)
				{
				$attachment=array();
		       
			    $fileCount = count($_FILES['attachment']['name']);
				for ($i = 0; $i < $fileCount; $i++) {
				  $_FILES['file']['name']     = time().'-img'.$i.'-'.$_FILES['attachment']['name'][$i]; 	
				  $_FILES['file']['type']     = $_FILES['attachment']['type'][$i]; 
                  $_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i]; 
                  $_FILES['file']['error']     = $_FILES['attachment']['error'][$i]; 
                  $_FILES['file']['size']     = $_FILES['attachment']['size'][$i]; 
			
			      $config['upload_path']          = "./public/uploads/images/room";
				  $config['allowed_types']        = "jpg|jpeg|png";
				  $config['max_size']             = 2048;
				 
				  $this->load->library('upload', $config);				 
					if (!$this->upload->do_upload('file'))
					 {  
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						redirect('clinic/room/save');
					 }
					else
					 {   
						$upload_data = $this->upload->data();
						$room_image = "uploads/images/room/".$upload_data['file_name'];
						$attachment[] = $room_image;
					 }
				  }
				}
				
				if(!empty($attachment)){
			     $params['room_images']=serialize($attachment); 
				}
				
			    $params['branch_id'] = html_escape($this->input->post('branch_id'));
			    $params['room_type'] = html_escape($this->input->post('room_type'));
				$params['bed_capacity'] = html_escape($this->input->post('bed_capacity'));
				$params['floor_id'] = html_escape($this->input->post('floor_id'));
				$params['room_number'] = html_escape($this->input->post('room_number'));
				$params['room_toilet'] = html_escape($this->input->post('room_toilet'));
			    $disease_id = $this->Room_model->add_room($params);
                redirect('clinic/room/index');
            }else{  
			    $data['room'] = $this->Room_model->get_room(0);
                $data['_view'] = 'clinic/room/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details room
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['room'] = $this->Room_model->get_room($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/room/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Deleting room
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $room = $this->Room_model->get_room($id);

        // check if the room exists before trying to delete it
        if(isset($room['id'])){
            $this->Room_model->delete_room($id);
            redirect('clinic/room/index');
        }
        else
            show_error('The room you are trying to delete does not exist.');
    }
	
    /**
     * Export room
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'disease_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $diseaseData = $this->Room_model->get_all_room();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Name","Description","X","Y"); 
		   fputcsv($file, $header);
		   foreach ($diseaseData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $room = $this->db->get('room')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/room/print_template.php');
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
//End of Room controller