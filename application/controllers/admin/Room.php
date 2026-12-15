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
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		if(!$this->session->userdata('validated')){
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
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function index(){
        $data['room'] = $this->Room_model->get_limit_room();		
        $data['_view'] = 'admin/room/index';
        $this->load->view('layouts/admin/body',$data);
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
				$bedCapacity = html_escape($this->input->post('bed_capacity'));
		         $totalBeds=$this->Room_model->count_room_bed_capacity($data['room']['branch_id'], $data['room']['floor_id'], $data['room']['id']);
		         if($bedCapacity < $totalBeds){
		           $this->session->set_flashdata('error', 'Room capacity can not change less then available bed');
                   redirect('admin/room/save/'.$data['room']['id']);
		         }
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
						redirect('admin/room/save');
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
				if(!empty($this->input->post('building_id'))){
				$params['building_id'] = html_escape($this->input->post('building_id'));
				}
				if(!empty($this->input->post('room_type'))){
				$params['room_type'] = html_escape($this->input->post('room_type'));
				}
				if(!empty($this->input->post('floor_id'))){
				$params['floor_id'] = html_escape($this->input->post('floor_id'));
				}
				if(!empty($this->input->post('status'))){
				   if(html_escape($this->input->post('status'))=='inactive'){
				     $activeRoom=$this->Room_model->count_room_active_beds($data['room']['id']);   
				     if($activeRoom>0){
				         $this->session->set_flashdata('warning', 'Active beds available in this room ! Please inactive first');
				         redirect('admin/room/index');
				     }else{
				     $params['status'] = html_escape($this->input->post('status'));
				     }
				    }else{
				     $params['status'] = html_escape($this->input->post('status'));
				    }
				}	
                $this->Room_model->update_room($id,$params);
				 //user logs data start
                 $todayDate=date('Y-m-d h:i:s');
                 $oldRoomData=json_encode($data['room']);
                 $newRoomData=json_encode($params);
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been updated old room detail:-{$oldRoomData} and replace with:- {$newRoomData} on Date:- {$todayDate}";
				 $logData=array('log_title'=>'update room detail','description'=>$notes);
				 $this->Logs_model->write_user_logs($logData);
				 //user logs data end
                redirect('admin/room/index');
            }else{
                $data['_view'] = 'admin/room/form';
                $this->load->view('layouts/admin/body',$data);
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
						redirect('admin/room/save');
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
				$params['building_id'] = html_escape($this->input->post('building_id'));
			    $id=$this->Room_model->add_room($params);
				 //user logs start
    				 $todayDate=date('Y-m-d h:i:s');
    				 $roomParam=json_encode($params);
    				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been added new room with ID:-{$id} and room details:- {$roomParam} on Date:- {$todayDate}";
    				 $logData=array('log_title'=>'Add new room','description'=>$notes);
    				 $this->Logs_model->write_user_logs($logData);
    				 //user logs end
                redirect('admin/room/index');
            }else{  
			    $data['room'] = $this->Room_model->get_room(0);
                $data['_view'] = 'admin/room/form';
                $this->load->view('layouts/admin/body',$data);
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
        $data['_view'] = 'admin/room/details';
        $this->load->view('layouts/admin/body',$data);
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
            redirect('admin/room/index');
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
			include(APPPATH.'views/admin/room/print_template.php');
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
	
		function opd_room(){
	  $data['room'] = $this->Room_model->get_opd_room_list();		
        $data['_view'] = 'admin/room/opd_room';
        $this->load->view('layouts/admin/body',$data);	
		
	}
	
	 /**
     * Save room
	 *@param $id - primary key to update
	 *
     */
    function opd_save($id=-1){  
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['opd_room'] = $this->Room_model->get_opd_room($id);
		    if(isset($_POST) && count($_POST) > 0){ 
			   $params['branch_id'] = html_escape($this->input->post('branch_id'));
				$params['room_no'] = html_escape($this->input->post('room_no'));
				$params['status'] = html_escape($this->input->post('status'));
			    $this->Room_model->update_opd_room($id,$params);
				$this->session->set_flashdata('success', 'OPD Room updated successfully');
                redirect('admin/room/opd_room');
            }else{
                $data['_view'] = 'admin/room/opd_form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
			    $params['branch_id'] = html_escape($this->input->post('branch_id'));
			    $params['room_no'] = html_escape($this->input->post('room_no'));
				$params['status'] = html_escape($this->input->post('status'));
				
				$getOpdRoom = $this->Room_model->check_opd_room($params['room_no'],$params['branch_id']);
			    if(empty($getOpdRoom)){
				 $disease_id = $this->Room_model->add_opd_room($params);
				 $this->session->set_flashdata('success', 'OPD Room Added successfully');
                 redirect('admin/room/opd_room');
				}else{
				 $this->session->set_flashdata('error', 'OPD Room already Added');
                 redirect('admin/room/opd_room');	
				}
            }else{  
			    $data['room'] = $this->Room_model->get_opd_room(0);
                $data['_view'] = 'admin/room/opd_form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    }
	function total_list(){
		$branch_id = (int) $this->uri->segment(4);
		$data['room'] = $this->Room_model->get_limit_room($branch_id);
        $data['branchs']  = $this->Branch_model->get_all_branch();
		$data['floor']    = $this->Room_model->get_all_floor();		
        $data['_view'] = 'admin/room/total_list';
		$data['branchId'] = $branch_id;
        $this->load->view('layouts/admin/body',$data);
    } 
	
	function all_total_room_status_datatable(){
        $branchId = $this->uri->segment(4);
		$branch_id = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"room",
				2=>"floor",
				3=>"building",
				4=>"branch_name",
				5=>"room_type",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"room",
							2=>"floor",
							3=>"building",
							4=>"branch_name",
							5=>"room_type",
						  ];
			}
    
     $all_total_room 	=  $this->Room_model->get_all_total_room_status_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_total_room['result'] ){
			foreach ($all_total_room['result'] as $key => $value) {
				$i++;
                $nestedData['id']               =   $i;
				//$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$nestedData['room']             =   $value['room_number']?$value['room_number']:'';
                $nestedData['floor']     		=   $value['floor_name']?$value['floor_name']:'';
				$nestedData['building']     	=   $value['building_name']?$value['building_name']:'';
				//if($branch_id == 0){
                $nestedData['branch_name']      =   $value['branch_name'] ? $value['branch_name']:'';
				//}
                $nestedData['room_type']        =   $value['room_type']?$value['room_type']:'';
                //$nestedData['action']         =   $action_btn;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_total_room['totalRecord'],
            "recordsFiltered" => $all_total_room['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
	public function export_total_room_excel() {
		$all_total_room = $this->Room_model->get_total_rooms_status();

		$this->load->library('excel'); // or wherever PHPExcel is loaded
		$objPHPExcel = new PHPExcel();
		$sheet = $objPHPExcel->getActiveSheet();

		// Set headers
		$headers = [
			'ID', 'Branch', 'Building', 'Floor', 'Room Type', 'Room'
		];

		$col = 0;
		foreach ($headers as $header) {
			$sheet->setCellValueByColumnAndRow($col, 1, $header); // Row 1 = headers
			$col++;
		}

		// Fill data
		if (!empty($all_total_room['result'])) {
			$rowNum = 2; // start from row 2
			foreach ($all_total_room['result'] as $key => $value) {
				$col = 0;
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $key + 1); // ID
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, isset($branch_id) && $branch_id == 0 ? ($value['branch_name'] ?? '') : '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['building_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['floor_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['room_type'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['room_number'] ?? '');
				
				$rowNum++;
			}
		}

		// Set headers for download
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="total_rooms.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}


}
//End of Room controller