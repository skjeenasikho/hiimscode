<?php

 /**
 * Author: Amirul Momenin
 * Desc:Disease Controller
 *
 */
class Beds extends CI_Controller{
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
		$this->load->model('Beds_model');
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
		// 1 Admin 2 Branch Admin 8 Receptionist
		$group=array(1,2,8,15,32);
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
        $data['beds'] = $this->Beds_model->get_limit_bed();		
        $data['_view'] = 'admin/beds/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save room
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   		 	
		$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'floor_id' => html_escape($this->input->post('floor_id')),
		 'room_id' => html_escape($this->input->post('room_id')),
		 'bed_number' => html_escape($this->input->post('bed_number')),
		 'status' => html_escape($this->input->post('status'))
		 );
		 
		$data['id'] = $id;
		$loginUserID=$this->session->userdata('id');
		//update		
        if(isset($id) && $id>0){
			$data['bed'] = $this->Beds_model->get_bed($id);
		    if(isset($_POST) && count($_POST) > 0){  
                $this->Beds_model->update_bed($id,$params);
				 $roomData['old']=$data['bed'];
                 $roomData['new']=$params;
                 $bedData = array('log_title'=>'update bed','description'=>json_encode($roomData),'added_by'=>$loginUserID);
				 $this->Beds_model->add_bed_logs($bedData);
				 //userlogs start 
				 $todayDate=date('Y-m-d h:i:s');
                 $oldBedData=json_encode($data['bed']);
                 $newBedData=json_encode($params);
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been updated old bed detail:-{$oldBedData} and replace with:- {$newBedData} on Date:- {$todayDate}";
				 $logData=array('log_title'=>'update bed detail','description'=>$notes);
				 $this->Logs_model->write_user_logs($logData);
				 //userlogs end 
				$this->session->set_flashdata('success', 'Bed Updated successfully');
                redirect('admin/beds/save/'.$id);
            }else{
                $data['_view'] = 'admin/beds/update_form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
			    $bedDetails = $this->Beds_model->check_room_bed_exist($params['room_id'],$params['bed_number']);
				if(empty($bedDetails)){
					$roomDetails = $this->Room_model->get_room($params['room_id']);
					$bedCapacity=$roomDetails['bed_capacity'];
					$roomCount = $this->Beds_model->room_beds_count($params['room_id']);
					$totalAddedBeds=$roomCount['booked'] + $roomCount['available'];
					if($totalAddedBeds < $bedCapacity){
					 $bed_id = $this->Beds_model->add_bed($params);
					 $bedData = array('log_title'=>'add new bed','description'=>json_encode($params),'added_by'=>$loginUserID);
				     $this->Beds_model->add_bed_logs($bedData);
					 //Admin logs start
    				 $todayDate=date('Y-m-d h:i:s');
    				 $bedParam=json_encode($params);
    				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been added new Bed with ID:-{$bed_id} and bed details:- {$bedParam} on Date:- {$todayDate}";
    				 $logData=array('log_title'=>'Add new Bed','description'=>$notes);
    				 $this->Logs_model->write_user_logs($logData);
    				 //admin logs end
					 $this->session->set_flashdata('success', 'Bed Added successfully');
					 redirect('admin/beds/save');					
					}else{
					 $this->session->set_flashdata('error', 'Error! No space available for new Bed in this room ');
					 redirect('admin/beds/save');	
					}
				}else{
					$bedNumber=$bedDetails['bed_number'];
                    $this->session->set_flashdata('error', "Error! Bed Number $bedNumber already added in this room");
					 redirect('admin/beds/save');
				}					
			    
            }else{  
			    $data['_view'] = 'admin/beds/form';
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
     * Search room
	 * @param $start - Starting of room table's index to get query
     */
	function search(){
		if($this->input->post()){		
			$this->session->unset_userdata('room_id');		
			 $room_id =$this->input->post('room_id');
			$_SESSION['room_id'] = $room_id;
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			 $floor_id =$this->input->post('floor_id');
			$_SESSION['floor_id'] = $floor_id;
		}else{		
			$room_id = $_SESSION['room_id'];
			$branch_id = $_SESSION['branch_id'];
			$floor_id = $_SESSION['floor_id'];
		}		
		$this->db->select('beds.*, branch.name as branch_name,room.room_number');
		$this->db->join('branch', 'branch.id=beds.branch_id', 'left');
		$this->db->join('room', 'room.id=beds.room_id', 'left');
		if(!empty($room_id))
	    $this->db->where('beds.room_id', $room_id);
	    if(!empty($key)){
     	$this->db->or_like('beds.bed_number', $key, 'both');
	    }
		$this->db->order_by('beds.id', 'desc');		      
        $data['beds'] = $this->db->get('beds')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
		$data['room_id'] = $room_id;
		$data['branch_id'] = $branch_id;
		$data['floor_id'] = $floor_id;
		$data['_view'] = 'admin/beds/index';
        $this->load->view('layouts/admin/body',$data);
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
	
	    /**
	 * bed status as per filter.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function status($param){ 
	    $branchId=$this->uri->segment('5');
		$branchId = (!empty($branchId) && $branchId > 0) 
                ? $branchId 
                : $this->session->userdata('login_branch');
		$data['branchId'] = (int) $branchId; 
		$data['branchs']  = $this->Branch_model->get_all_branch();
		if($param != 'reserved'){
			$data['beds']     = $this->Beds_model->get_bed_status($param,$branchId);
		}
		$data['floor']    = $this->Room_model->get_all_floor();
		$data['building'] = $this->Room_model->get_branch_building();
		if($param=='occupied'){
	     $data['_view'] = 'admin/beds/beds_occupied_new';
		}elseif($param=='ready'){
		 $data['_view'] = 'admin/beds/beds_ready_new';
        }elseif($param=='cleaning'){
		 $data['_view'] = 'admin/beds/beds_cleaning_new';
        }elseif($param=='reserved'){
		 $data['_view'] = 'admin/beds/beds_reserved';
		}
		$this->load->view('layouts/admin/body',$data);
    }
	
	 /**
	 * bed under cleaning.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function cleaning(){ 
	    $data['beds'] = $this->Beds_model->get_under_cleaning_beds();
		//print_r($data['beds']); die;
		$data['_view'] = 'admin/beds/under_cleaning_beds';
    	$this->load->view('layouts/admin/body',$data);
    }
	
	/**
	 * bed under cleaning to available change.
	 *
	 */
	function cleaning_beds_update(){
	  $bed_cleaning_id =html_escape($this->input->post('bed_cleaning_id'));
	  $beds_arry = explode (",", $bed_cleaning_id);	  
	  foreach($beds_arry as $bedID){
	   $params = array(
		 'available' => 'yes',
	   );
	   $this->Beds_model->cleaning_beds_update($bedID,$params);
	  }  
     $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}	 
	 $this->session->set_flashdata('success', 'Beds Status Updated successfully');
	 redirect('admin/beds/cleaning/');
	}

	function all_bed_occupied_status_datatable(){
       $branchId = $this->uri->segment(4);
		$branch_id = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"room",
				2=>"bed",
				3=>"floor",
				4=>"building",
				5=>"uhid",
				6=>"branch_name",
				7=>"patient_name",
				8=>"age",
				9=>"gender",
				10=>"disease",
				11=>"ipd_doctor",
				12=>"patient_type",
				13=>"admission_date",
				14=>"room_type",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"room",
							2=>"bed",
							3=>"floor",
							4=>"building",
							5=>"uhid",
							6=>"branch_name",
							7=>"patient_name",
							8=>"age",
							9=>"gender",
							10=>"disease",
							11=>"ipd_doctor",
							12=>"patient_type",
							13=>"admission_date",
							14=>"room_type",
						  ];
			}
    
     $all_bed_occupied 	=  $this->Beds_model->get_all_bed_occupied_status_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_bed_occupied['result'] ){
			foreach ($all_bed_occupied['result'] as $key => $value) {
				$i++;
                $nestedData['id']               =   $i;
				//$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$nestedData['room']    =   $value['room_number']?$value['room_number']:'';
                $nestedData['bed']     =   $value['bed_number']?$value['bed_number']:'';
				$nestedData['floor']     =   $value['floor_name']?$value['floor_name']:'';
				$nestedData['building']     =   $value['building_name']?$value['building_name']:'';
				
				$nestedData['uhid']    =   $value['uhid']?$value['uhid']:'';
				//if($branch_id == 0){
                	$nestedData['branch_name']    =   $value['branch_name'] ? $value['branch_name']:'';
				//}
                $nestedData['patient_name']       =   $value['patient_name']?$value['patient_name']:'';
                $nestedData['age']                =   $value['age']?$value['age']:'';
                $nestedData['gender']     		  =   $value['gender']?$value['gender']:'';
				$nestedData['disease']            =   $value['disease']?$value['disease']:'';
                $nestedData['ipd_doctor']         =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['patient_type']       =   $value['patient_type']?$value['patient_type']:'';
				$nestedData['admission_date']     =   date("d-m-Y h:i A", strtotime($value['admission_date']))?date("d-m-Y h:i A", strtotime($value['admission_date'])):'';
				$nestedData['room_type']          =   $value['room_type']?$value['room_type']:'';
                //$nestedData['action']             =   $action_btn;
                $data[]                           =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_bed_occupied['totalRecord'],
            "recordsFiltered" => $all_bed_occupied['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
	function all_bed_ready_status_datatable(){
        //$branch_id  =   $this->session->userdata('login_branch');
		$branchId = $this->uri->segment(4);
		$branch_id = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"room",
				2=>"bed",
				3=>"floor",
				4=>"building",
				5=>"branch_name",
				6=>"room_type",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"room",
							2=>"bed",
							3=>"floor",
							4=>"building",
							5=>"branch_name",
							6=>"room_type",
						  ];
			}
    
     $all_bed_ready 	=  $this->Beds_model->get_all_bed_ready_status_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_bed_ready['result'] ){
			foreach ($all_bed_ready['result'] as $key => $value) {
				$i++;
                $nestedData['id']               =   $i;
				//$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$nestedData['room']             =   $value['room_number']?$value['room_number']:'';
                $nestedData['bed']    			=   $value['bed_number']?$value['bed_number']:'';
				$nestedData['floor']     		=   $value['floor_name']?$value['floor_name']:'';
				$nestedData['building']     	=   $value['building_name']?$value['building_name']:'';
				//if($branch_id == 0){
                	$nestedData['branch_name']  =   $value['branch_name'] ? $value['branch_name']:'';
				//}
                $nestedData['room_type']        =   $value['room_type']?$value['room_type']:'';
                //$nestedData['action']         =   $action_btn;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_bed_ready['totalRecord'],
            "recordsFiltered" => $all_bed_ready['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
	
	function all_bed_cleaning_status_datatable(){
        $branchId = $this->uri->segment(4);
		$branch_id = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"room",
				2=>"bed",
				3=>"floor",
				4=>"building",
				5=>"branch_name",
				6=>"room_type",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"room",
							2=>"bed",
							3=>"floor",
							4=>"building",
							5=>"branch_name",
							6=>"room_type",
						  ];
			}
    
     $all_bed_cleaning 	=  $this->Beds_model->get_all_bed_cleaning_status_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_bed_cleaning['result'] ){
			foreach ($all_bed_cleaning['result'] as $key => $value) {
				$i++;
                $nestedData['id']               =   $i;
				//$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$nestedData['room']             =   $value['room_number']?$value['room_number']:'';
                $nestedData['bed']    			=   $value['bed_number']?$value['bed_number']:'';
				$nestedData['floor']     		=   $value['floor_name']?$value['floor_name']:'';
				$nestedData['building']     	=   $value['building_name']?$value['building_name']:'';
				//if($branch_id == 0){
                	$nestedData['branch_name']  =   $value['branch_name'] ? $value['branch_name']:'';
				//}
                $nestedData['room_type']        =   $value['room_type']?$value['room_type']:'';
                //$nestedData['action']         =   $action_btn;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_bed_cleaning['totalRecord'],
            "recordsFiltered" => $all_bed_cleaning['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
	public function export_bed_occupied_excel() {
		$all_bed_occupied = $this->Beds_model->get_all_bed_occupied_status();

		$this->load->library('excel'); // or wherever PHPExcel is loaded
		$objPHPExcel = new PHPExcel();
		$sheet = $objPHPExcel->getActiveSheet();

		// Set headers
		$headers = [
			'ID', 'Room', 'Bed', 'Floor', 'Building', 'UHID', 'Branch', 
			'Patient Name', 'Age', 'Gender', 'Disease', 'IPD Doctor', 
			'Patient Type', 'Admission Date', 'Room Type'
		];

		$col = 0;
		foreach ($headers as $header) {
			$sheet->setCellValueByColumnAndRow($col, 1, $header); // Row 1 = headers
			$col++;
		}

		// Fill data
		if (!empty($all_bed_occupied['result'])) {
			$rowNum = 2; // start from row 2
			foreach ($all_bed_occupied['result'] as $key => $value) {
				$col = 0;
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $key + 1); // ID
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['room_number'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['bed_number'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['floor_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['building_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['uhid'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, isset($branch_id) && $branch_id == 0 ? ($value['branch_name'] ?? '') : '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['patient_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['age'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['gender'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['disease'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['doctor_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['patient_type'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, !empty($value['admission_date']) ? date("d-m-Y h:i A", strtotime($value['admission_date'])) : '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['room_type'] ?? '');
				$rowNum++;
			}
		}

		// Set headers for download
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="bed_occupied.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}
	public function export_bed_ready_excel() {
		$all_bed_ready = $this->Beds_model->get_all_bed_ready_status();

		$this->load->library('excel'); // or wherever PHPExcel is loaded
		$objPHPExcel = new PHPExcel();
		$sheet = $objPHPExcel->getActiveSheet();

		// Set headers
		$headers = [
			'ID', 'Room', 'Bed', 'Floor', 'Building', 'Branch', 
			'Room Type'
		];

		$col = 0;
		foreach ($headers as $header) {
			$sheet->setCellValueByColumnAndRow($col, 1, $header); // Row 1 = headers
			$col++;
		}

		// Fill data
		if (!empty($all_bed_ready['result'])) {
			$rowNum = 2; // start from row 2
			foreach ($all_bed_ready['result'] as $key => $value) {
				$col = 0;
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $key + 1); // ID
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['room_number'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['bed_number'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['floor_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['building_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['branch_name'] ?? '');
				$sheet->setCellValueByColumnAndRow($col++, $rowNum, $value['room_type'] ?? '');
				$rowNum++;
			}
		}

		// Set headers for download
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="bed_ready.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}
	public function export_bed_dashboard_excel() {
		$all_bed_ready = $this->Beds_model->get_all_bed_dashboard_status();

		$this->load->library('excel'); // PHPExcel
		$objPHPExcel = new PHPExcel();
		$sheet = $objPHPExcel->getActiveSheet();

		// Define headers
		$headers = [
			'ID', 'Branch', 'Total Beds', 'Total Occupied', 'Private', 'Private Share', 'Semi-Private', 'General Ward', 
			'General Ward2', 'VIP', 'Emergency', 'Staff', 'Medical', 'Cottage', 'Hall', 'Total Available'
		];

		// Set headers row
		$col = 0;
		foreach ($headers as $header) {
			$sheet->setCellValueByColumnAndRow($col, 1, $header);
			$sheet->getStyleByColumnAndRow($col, 1)->getFont()->setBold(true); // bold headers
			$col++;
		}

		// Fill data rows
		if (!empty($all_bed_ready['result'])) {
			$rowNum = 2; // start from row 2
			foreach ($all_bed_ready['result'] as $key => $value) {
				$col = 0;

				// Adjust this mapping according to your model's result structure
				//$value['panchakarma'] ?? 0,
				$rowData = [
					$key + 1,
					$value['branch_name'] ?? '',
					$value['total_beds'] ?? 0,
					$value['total_occupied'] ?? 0,
					$value['private'] ?? 0,
					$value['private_share'] ?? 0,
					$value['semi_private'] ?? 0,
					$value['general_ward'] ?? 0,
					$value['general_ward2'] ?? 0,
					$value['vip'] ?? 0,
					$value['emergency'] ?? 0,
					$value['staff'] ?? 0,
					$value['medical'] ?? 0,
					$value['cottage'] ?? 0,
					$value['hall'] ?? 0,
					$value['total_available'] ?? 0,
				];

				foreach ($rowData as $cellValue) {
					$sheet->setCellValueByColumnAndRow($col++, $rowNum, $cellValue);
				}
				$rowNum++;
			}
		}

		// Auto-size columns for readability
		foreach (range('A', $sheet->getHighestColumn()) as $columnID) {
			$sheet->getColumnDimension($columnID)->setAutoSize(true);
		}

		// Set headers for download
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="bed_dashboard.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}
	function all_bed_reserved_status_datatable(){
        //$branch_id  =   $this->session->userdata('login_branch');
		$branchId = $this->uri->segment(4);
		$branch_id = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
				0=>"id",
				1=>"room",
				2=>"bed",
				3=>"floor",
				4=>"building",
				5=>"branch_name",
				6=>"room_type",
			];
		}else{
			$columns    = [
							0=>"id",
							1=>"room",
							2=>"bed",
							3=>"floor",
							4=>"building",
							5=>"branch_name",
							6=>"room_type",
						  ];
			}
    
     $all_bed_reserved 	=  $this->Beds_model->get_all_bed_reserved_status_datatable($branch_id, $_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_bed_reserved['result'] ){
			foreach ($all_bed_reserved['result'] as $key => $value) {
				$i++;
                $nestedData['id']               =   $i;
				//$action_btn  					=  '<a href='.site_url('admin/prebooking/active_detail/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				$nestedData['room']             =   $value['room_number']?$value['room_number']:'';
                $nestedData['bed']    			=   $value['bed_number']?$value['bed_number']:'';
				$nestedData['floor']     		=   $value['floor_name']?$value['floor_name']:'';
				$nestedData['building']     	=   $value['building_name']?$value['building_name']:'';
				//if($branch_id == 0){
                	$nestedData['branch_name']  =   $value['branch_name'] ? $value['branch_name']:'';
				//}
                $nestedData['room_type']        =   $value['room_type']?$value['room_type']:'';
                //$nestedData['action']         =   $action_btn;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_bed_reserved['totalRecord'],
            "recordsFiltered" => $all_bed_reserved['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }

	function bed_extend_list(){
		$this->load->view('admin/beds/menu');
	}


		
	
}
//End of Room controller