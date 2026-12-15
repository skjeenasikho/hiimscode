<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Patient Controller
 *
 */
class Patient extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('Whatsappmessages');
		$this->load->library('S3buckets');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Logs_model');
		$this->load->model('Patient_model');
		$this->load->model('Appointment_model');
		$this->load->model('Room_model');
		$this->load->model('Medicine_model');
		$this->load->model('Doctor_model');
		$this->load->model('Payment_model');
		$this->load->model('Branch_model');	
		$this->load->model('Beds_model');	
		$this->load->model('Package_model');
        $this->load->model('Diet_model');	
        $this->load->model('Registration_model');
		$this->load->model('Therapy_model');
		$this->load->model('Discount_approval_model');	
		$this->load->model('Patient_invoices_model');
        $this->load->model('Kansoft_api_model');
		$this->load->model('Warehouse_api_model');
        $this->load->model('Order_model');
		$this->load->model('Userlead_model');
		$this->load->model('Diagnosis_model');
	    $this->load->model('Configuration_model');
		$this->load->model('Lab_test_model');
		$this->load->model('Patient_attendant_model');
		$this->load->model('Invoice_payu_payment_logs_model');
	    $this->load->model(['Wallet_model', 'My_Model', 'Razarpay_pos_machine_model' ]);
		$this->load->library('wifi_user_api');
        if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){		
        $data['patient'] = $this->Patient_model->get_panel_patient_list();	
        $data['_view'] = 'clinic/patient/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save patient
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   
		$params = array(
			 'patient' => html_escape($this->input->post('patient')),
			 'parent_name' => html_escape($this->input->post('parent_name')),
			 'gender' => html_escape($this->input->post('gender')),
			 'age' => html_escape($this->input->post('age')),
			 'contact_number' => html_escape($this->input->post('contact_number')),
			 'address' => html_escape($this->input->post('address')),
			 'city' => html_escape($this->input->post('city')),
			 'state' => html_escape($this->input->post('state')),
			 'marital_status' => html_escape($this->input->post('marital_status')),
			 'aadhar_card_no' => html_escape($this->input->post('aadhar_card_no')),			 
			 'occupation' => html_escape($this->input->post('occupation')),
			 'height' => html_escape($this->input->post('height')),
			 'weight' => html_escape($this->input->post('weight')),
			 'blood_group' => html_escape($this->input->post('blood_group')),
			 'allergies' => html_escape($this->input->post('allergies')),
			 'surgeries' => html_escape($this->input->post('surgeries')),
			 'diet_type' => html_escape($this->input->post('diet_type')),
			 'guardian_name' => html_escape($this->input->post('guardian_name')),
			 'guardian_mobile' => html_escape($this->input->post('guardian_mobile')),
			 'guardian_age' => html_escape($this->input->post('guardian_age')),
			 'guardian_occupation' => html_escape($this->input->post('guardian_occupation')),
			 'guardian_medical_history' => html_escape($this->input->post('guardian_medical_history')),			
			 'guardian_name2' => html_escape($this->input->post('guardian_name2')),
			 'guardian_mobile2' => html_escape($this->input->post('guardian_mobile2')),
			 'guardian_age2' => html_escape($this->input->post('guardian_age2')),
			 'guardian_occupation2' => html_escape($this->input->post('guardian_occupation2')),
			 'guardian_medical_history2' => html_escape($this->input->post('guardian_medical_history2')),
			 'spouse_name' => html_escape($this->input->post('spouse_name')),
			 'spouse_mobile' => html_escape($this->input->post('spouse_mobile')),
			 'spouse_age' => html_escape($this->input->post('spouse_age')),
			 'spouse_occupation' => html_escape($this->input->post('spouse_occupation')),
             'spouse_medical_history' => html_escape($this->input->post('spouse_medical_history')),			 
			 'family_address' => html_escape($this->input->post('family_address')),
			 'family_city' => html_escape($this->input->post('family_city')),
			 'family_state' => html_escape($this->input->post('family_state')),
			 'addiction' => serialize($this->input->post('addiction')),
			 //'patient_type' => html_escape($this->input->post('patient_type')),
			 'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			 'benificiary_id' => html_escape($this->input->post('benificiary_id')),
			 'scheme_type' => html_escape($this->input->post('scheme_type')),
			 'insurance_company' => html_escape($this->input->post('insurance_company')),
			 'ayush_covered' => html_escape($this->input->post('ayush_covered')),
			 			 
		);
		$paramsIpdDaycare = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'doctor_id' => html_escape($this->input->post('doctor_id')),
        'remark' => html_escape($this->input->post('remark')),	
        'status' => html_escape($this->input->post('status')),		
		 );
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient($id);
            if(isset($_POST) && count($_POST) > 0){ 
              //upload patient document start 			   
			   if(!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0)
				{
				$attachment=array();
		        $fileCount = count($_FILES['attachment']['name']);
				for ($i = 0; $i < $fileCount; $i++) {
				  $_FILES['file']['name']     = time().'-doc'.$i.'-'.$_FILES['attachment']['name'][$i]; 	
				  $_FILES['file']['type']     = $_FILES['attachment']['type'][$i]; 
                  $_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i]; 
                  $_FILES['file']['error']     = $_FILES['attachment']['error'][$i]; 
                  $_FILES['file']['size']     = $_FILES['attachment']['size'][$i]; 
			
			      $config['upload_path']          = "./public/uploads/images/patient";
				  $config['allowed_types']        = "jpg|jpeg|png|pdf";
				  $config['max_size']             = 2048;
				 
				  $this->load->library('upload', $config);				 
					if (!$this->upload->do_upload('file'))
					 {  
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						//redirect('clinic/registration/index/');
					 }
					else
					 {   
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/patient/".$upload_data['file_name'];
						$attachment[] = $report_image;
					 }
				  }
				}
				
				if(!empty($attachment)){
			     $params['attachment']=serialize($attachment); 
				}
				//upload patient document end
		        $this->Patient_model->update_patient($id,$paramsIpdDaycare);
				$this->Registration_model->update_registration($data['patient']['patient_id'],$params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
                redirect('clinic/patient/save/'.$id);
            }else{
				if($data['patient']['type']=='ipd'){
                 $data['_view'] = 'clinic/patient/form';	
				}else{
				 $data['_view'] = 'clinic/patient/daycare_form';	
				}
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $patient_id = $this->Patient_model->add_patient($params);
                redirect('clinic/patient/index');
            }else{  
			    $data['patient'] = $this->Patient_model->get_patient(0);
                $data['_view'] = 'clinic/patient/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details patient
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['patient'] = $this->Patient_model->get_patient($id);
		if(  _allSession('login_branch') != 0 && $data['patient']['branch_id'] !== getBranch()){
			_setAlert('error_flash', "You do not have permission to access this patient's details.");
			redirect('clinic/patient/index');
		}
		$data['id'] = $id;
		$patientPackage=$this->Package_model->get_patient_package($id);
		$patientRoom=$this->Room_model->get_patient_room($id);
		if($data['patient']['type']=='ipd'){
		//$patientPackage=$this->Package_model->get_patient_package($id);
		if(!empty($patientPackage)){	
        $data['_view'] = 'clinic/patient/details';
		}else{
		 $this->session->set_flashdata('warning', 'Please select Package to shift in IPD');	
		  redirect('clinic/patient/ipd_Shift_process/'.$id); 		
		}
		}else{
			if(!empty($patientPackage)){
				$data['_view'] = 'clinic/patient/daycare_details';	
			}else{
				$this->session->set_flashdata('warning', 'Please select Package to shift in IPD');
		    	redirect('clinic/patient/daycare_Shift_process/'.$id);
		   }
		}
        $this->load->view('layouts/clinic/body',$data);
	}
	
		/**
     * patient Details page 2
	 * @param $id - primary key to get record
	 *
     */
	function detail2($id){
        $data['patient'] = $this->Patient_model->get_patient($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/patient/detail2';
        $this->load->view('layouts/clinic/body',$data);
	}
	
	
	/**
     * Search patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search(){
		if($this->input->post()){			
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
			$getPanel = $_POST['panel_id'];
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}else{
			$doctor_id = $_SESSION['doctor_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
		}	
		
		$branchId=$this->session->userdata('login_branch');
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number,panel_patient_payment.file_status,panel_patient_payment.payment_status');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT'); 	
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT'); 
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');		 
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');	
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id', 'LEFT');
        if(!empty($branchId)){
         $this->db->where('patient.branch_id', $branchId);
		}
		if(in_array($branchId,PanelPatientFilter)){
         $this->db->where('patient.patient_panel !=','NORMAL');
		}
	    if(!empty($doctor_id)){
         $this->db->where('patient.doctor_id', $doctor_id);
		}
	    if(!empty($uhid)){
         $this->db->where('patient.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('registration.contact_number', $contact_number);
		}
	    if(!empty($from_date)){
		 $this->db->where('patient.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('patient.created_at <=', $to_date." 23:59:59");	
		} 
		if(!empty($getPanel)){
			$this->db->where('registration.patient_type', $getPanel);
		}
		 $this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.uhid');
        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
        $data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;			
		$data['branch_id'] = $branchId;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'clinic/patient/index';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Export patient
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
	       $fields = $this->db->field_data('patient');
			foreach($fields as $field){
			 $header[]=ucfirst($field->name);	
			}	
		   // file name 
		   $filename = 'patient_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->where('status','active');
		   $this->db->where('type','ipd');
		   $this->db->order_by('id', 'desc');
		   $patientData = $this->db->get('patient')->result_array();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   //$header = array("Id","Branch Id","Img Url","Name","Email","Doctor","Address","Phone","Sex","Birthdate","Age","Bloodgroup","Disease","Patient Id","Add Date"); 
		   fputcsv($file, $header);
		   foreach ($patientData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->where('status','active');
		    $this->db->where('type','ipd');
		    $this->db->order_by('id', 'desc');
		    $patient = $this->db->get('patient')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/patient/print_template.php');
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
	
	function shift_to_ipd($appyID=0){		
		$appointment = $this->Appointment_model->get_appointment($appyID);
		$loginUserID=$this->session->userdata('id');
		$UserGroupID=$this->session->userdata('group_id');
		$params = array(
			 'branch_id' => $appointment['branch_id'],
			 'patient_id' => $appointment['patient_id'],
			 'doctor_id' => $appointment['doctor_id'],
			 'type' => 'ipd',
			 'patient_opd_id' => $appointment['id'],
			 'added_by' => $loginUserID, 
			 'group_id' => $UserGroupID,
			 'uhid' => $appointment['uhid'],
             'diagnosis' =>	$appointment['diagnosis'],	
             'patient_panel' => $appointment['patient_panel']
		);
		 if(isset($params) && count($params) > 0){ 
		        $appResult=$this->Patient_model->get_patient_by_opdid($appyID);
				if($appResult==0){
					$patientID=$this->Patient_model->add_patient($params);
					$updParams = array('patient_ipd_id' => $patientID, 'status' => 'inactive');
					$status=$this->Appointment_model->update_appointment($appointment['id'],$updParams);
					$registerPatient=$this->Registration_model->get_patient_registration($appointment['patient_id']);
					if($status==1){
					 //Admin logs start
					 $todayDate=date('Y-m-d h:i:s');
					 $opdId=$appointment['id'];
					 $patientName=$registerPatient['patient'];
					 $branchId=$appointment['branch_id'];
					 $uhid=$appointment['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Shifted OPD Patient id:-{$opdId} and patient name:-<b>{$patientName}</b> to IPD with ID:-{$patientID} on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'OPD Patient Shifted to IPD','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					 //admin logs end
					 
					$this->session->set_flashdata('success', 'OPD Patient shifted! please fill IPD Details');
					redirect('clinic/patient/ipd_shift_process/'.$patientID);
					}else{
					$this->session->set_flashdata('error', 'Error! Please try again');	
					 redirect('clinic/appointment/index'); 
					}
				}else{
				  $this->session->set_flashdata('warning', 'Patient already Active in IPD');	
				  redirect('clinic/appointment/details/'.$appyID); 	
				 }
				
            }else{
				$this->session->set_flashdata('error', 'Error! Please try again');
                 redirect('clinic/appointment/index'); 
            }
	}
	
	function shift_to_daycare($appyID=0){
		$appointment = $this->Appointment_model->get_appointment($appyID);
		$loginUserID=$this->session->userdata('id');
		$UserGroupID=$this->session->userdata('group_id');	
		$params = array(
			 'branch_id' => $appointment['branch_id'],
			 'patient_id' => $appointment['patient_id'],
			 'doctor_id' => $appointment['doctor_id'],
			 'type' => 'day_care',
			 'patient_opd_id' => $appointment['id'],	
             'added_by' => $loginUserID, 
			 'group_id' => $UserGroupID,
             'uhid' => $appointment['uhid'],
             'diagnosis' =>	$appointment['diagnosis'],
             'patient_panel' => $appointment['patient_panel']
		);
		 if(isset($params) && count($params) > 0){
                $appResult=$this->Patient_model->get_patient_by_opdid($appyID);
				if($appResult==0){			 
		        $patientID=$this->Patient_model->add_patient($params);
				$updParams = array('patient_ipd_id' => $patientID, 'status' => 'inactive');
				$status=$this->Appointment_model->update_appointment($appointment['id'],$updParams);
				$registerPatient=$this->Registration_model->get_patient_registration($appointment['patient_id']);
					if($status==1){
					 //Admin logs start
					 $todayDate=date('Y-m-d h:i:s');
					 $opdId=$appointment['id'];
					 $patientName=$registerPatient['patient'];
					 $branchId=$appointment['branch_id'];
					 $uhid=$appointment['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Shifted OPD Patient id:-{$opdId} and patient name:-<b>{$patientName}</b>  to Day care with ID:-{$patientID} on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'OPD Patient Shifted to Day care','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					 //admin logs end
					$this->session->set_flashdata('success', 'OPD Patient shifted! please fill Package Details');
					redirect('clinic/patient/daycare_shift_process/'.$patientID);
					}else{
					$this->session->set_flashdata('error', 'Error! Please try again');	
					 redirect('clinic/appointment/index'); 
					}
				}else{
				  $this->session->set_flashdata('warning', 'Patient already Active in IPD');	
				  redirect('clinic/appointment/details/'.$appyID); 	
				 }
            }else{
				$this->session->set_flashdata('error', 'Error! Please try again');
                 redirect('clinic/appointment/index'); 
            }
	}
	/**
     *  patient room
	 * @param $id - primary key to get record
	 *
     */
	 function room($id=-1){   
      $params = array(
			 'floor_id' => html_escape($this->input->post('floor_id')),
			 'room_id' => html_escape($this->input->post('room_id')),
			 'bed_number' => html_escape($this->input->post('bed_number')),
			 'room_attendant_id' => html_escape($this->input->post('room_attendant_id')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
			$patientRoom=$this->Room_model->get_patient_room($id);
		    if(isset($_POST) && count($_POST) > 0){
				$roomData=array('status'=>'inactive');
				$this->Room_model->update_patient_room($id,$roomData);
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params ['patient_id'] = $data['patient']['id'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    $roomID=$this->Room_model->add_patient_room($params);
				if($patientRoom['bed_number']!=$params['bed_number']){
				 $roomData=array('available'=>'no');
				 $this->Beds_model->update_bed($params['bed_number'],$roomData);
				 if(!empty($patientRoom['bed_number'])){
					$roomData=array('available'=>'cleaning');
				    $this->Beds_model->update_bed($patientRoom['bed_number'],$roomData); 
				 }
				}
				if($roomID){
				 $roomDetails=$this->Room_model->get_room($params['room_id']);
				 $floorDetails=$this->Room_model->get_floor($params['floor_id']);
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $roomName=$roomDetails['room_type'];
				 $floorName=$floorDetails['floor'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
			     $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added  room:-<b>{$roomName}</b> on <b>{$floorName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Room and Bed Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Room & Bed allotted to patient successfully');
                redirect('clinic/patient/room/'.$id);
            }else{
                $data['_view'] = 'clinic/patient/room';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	/**
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
	function medicine($id = -1) {
    	$data['id'] = $id;
		//update
        if(isset($id) && $id > 0) {
			$data['patient'] = $this->Patient_model->get_patient_details($id);
			$data["walletPackage"] = $this->Wallet_model->getOnlyPackage($data["patient"]['uhid']);
		    if(isset($_POST) && count($_POST) > 0) {
				$UserGroupID = $this->session->userdata('group_id');
				$loginUserID = $this->session->userdata('id');
				$medicineData = $this->input->post('selected_medicine_id');
                if(!empty($medicineData)) {
					$medicineQty = $this->input->post('qty');
					$doctorID = $this->input->post('doctor_id');
					$dosage = $this->input->post('dosage');
					$frequency = $this->input->post('frequency');
					$days = $this->input->post('days');
					$remark = $this->input->post('remark');
					$attendantID = $this->input->post('attendant_id');
					$batchArray = array();
				    foreach($medicineData as $key => $medicineID) {
					    $medicine = $this->Medicine_model->get_medicine($medicineID);
					    $medAmount = $medicine['price'] * $medicineQty[$medicineID];
						$medAmountGST = $medicine['price'] * ($medicine['gst_rate'] / 100);
						$GSTTotalPrice = $medAmount * ($medicine['gst_rate'] / 100);
						$params['medicine_id'] = $medicineID;
			            $params['qty'] = $medicineQty[$medicineID];
			            $params['doctor_id'] = $doctorID[$medicineID];
						$params['room_attendant_id'] = $attendantID[$medicineID]; 
						$params['medicine_name'] = $medicine['name'];
						$params['price_with_gst'] = $medicine['price'];
						$params['price_without_gst'] = $medicine['price']-$medAmountGST;
						$params['total_with_gst'] = $medAmount;
						$params['total_without_gst'] = $medAmount-$GSTTotalPrice;
						$params['gst_rate'] = $medicine['gst_rate'];
						$params['gst_price'] = $GSTTotalPrice;
						$params['prodcode'] = $medicine['prodcode'];
						$params['hsn_code'] = $medicine['hsn_code'];
						$params['product_id'] = $medicine['product_id'];
						$params['barcode_applicable'] = $medicine['barcode_applicable'];
						$params['added_by'] = $loginUserID;
						$params['group_id'] = $UserGroupID;
						$params['patient_id'] = $data['patient']['id'];
						$params['dosage'] = $dosage[$medicineID];
						$params['frequency'] = $frequency[$medicineID];
						$params['days'] = $days[$medicineID];
						$params['medicine_type'] ='paid';
						$params['remark'] = $remark[$medicineID];
			 			$params['patient_type'] = 'opd';
						if($UserGroupID == 5 && $medicine['barcode_applicable'] == 'N') {
							$params['status'] = 'completed';
							$dataStock = array("medicine_id" => $medicineID, "qty" => $medicineQty[$medicineID], 'type' => 'booked');
							$this->Medicine_model->update_medicine_stock($dataStock);
						} else {
							$params['status'] = 'pending';
						}
						$batchArray[$key] = $params;
					}
				    $this->db->insert_batch('patient_medicine', $batchArray);

					// remove discount if any 
					$this->Discount_approval_model->remove_discount($id, 'ipd', 'product');
				} else {
				    $this->session->set_flashdata('error', 'No Medicine Found');
                    redirect('clinic/patient/medicine/' . $id);  
				}
				
				$this->session->set_flashdata('success', 'Medicine Added to patient successfully');
                redirect('clinic/patient/medicine/' . $id);
            } else {
                
				$data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
				
				$UserGroupID				= $this->session->userdata('group_id');
				$branch_id					= $this->session->userdata('login_branch');
				$user_id        		    = $this->session->userdata('id');
				$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
				$data['patientArr'] 		= $this->Registration_model->get_patient_registration($data['patient']['patient_id']);
				$data['type']				= $data['patient']['type'];
				$last_payment  				= $this->Razarpay_pos_machine_model->get_last_payment($id, $branch_id);
				
				$payment_type 				= isset($last_payment->payment_type) && $last_payment->payment_type ? $last_payment->payment_type : 'medicine_order_fee';
				
				$data['machine_history'] 	= $this->Razarpay_pos_machine_model->getpayment_logs($id, $branch_id, $payment_type);

				if( $data['machine_history'] ){
					$p2pRequestId    				= $data['machine_history']->p2pRequestId;
					$data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
				}
			    $data['_view'] = 'clinic/patient/medicine';
                $this->load->view('layouts/clinic/body',$data);
            }
        }
    }
	
	/**
     *  patient Medicine update
	 * @param $id - primary key to get record
	 *
     */
	function medicine_edit($id=-1){ 
	   $params = array(
			 'medicine_id' => html_escape($this->input->post('medicine_id')),
			 'qty' => html_escape($this->input->post('qty')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'room_attendant_id' => html_escape($this->input->post('room_attendant_id')),
			 'dosage' => html_escape($this->input->post('dosage')),
			 'frequency' => html_escape($this->input->post('frequency')),
			 'days' => html_escape($this->input->post('days')),
			 'medicine_type' => html_escape($this->input->post('medicine_type')),
			
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['medicine']=$this->Medicine_model->get_patient_medicine_byid($id); 
            if(isset($_POST) && count($_POST) > 0){
				$medicine=$this->Medicine_model->get_medicine($params['medicine_id']);
				if($medicine){
				$medAmount=$medicine['price']*$params['qty'];
				$medAmountGST=number_format($medicine['price']-($medicine['price']*(100/(100+$medicine['gst_rate']))),2);
				$GSTTotalPrice=number_format($medAmount-($medAmount*(100/(100+$medicine['gst_rate']))),2);
				$params['medicine_name'] = $medicine['name'];
				$params['price_with_gst'] = $medicine['price'];
				$params['price_without_gst'] = $medicine['price']-$medAmountGST;
				$params['total_with_gst'] = $medAmount;
				$params['total_without_gst'] = $medAmount-$GSTTotalPrice;
				$params['gst_rate'] = $medicine['gst_rate'];
				$params['gst_price'] = $GSTTotalPrice;
				$params['prodcode'] = $medicine['prodcode'];
				$params['hsn_code'] = $medicine['hsn_code'];
				$params['product_id'] = $medicine['product_id'];
				$params['barcode_applicable'] = $medicine['barcode_applicable'];
			    $therapyStatus=$this->Medicine_model->update_patient_medicine($id,$params);
			 if($therapyStatus){
					 //Admin logs start
					 $data['patient'] = $this->Patient_model->get_patient_details($data['medicine']['patient_id']);
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$data['patient']['id'];
					 $patientName=$data['patient']['patient'];
					 $branchId=$data['patient']['branch_id'];
					 $oldMedicineID=$data['medicine']['medicine_id'];
					 $oldMedicineType=$data['medicine']['medicine_type'];
					 $newMedicineID=$params['medicine_id'];
					 $newMedicineType=$params['medicine_type'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Medicine with Medicine id:-<b>{$oldMedicineID}</b> new Medicine id:-<b>{$newMedicineID}</b>, Medicine Type:-<b>{$oldMedicineType}</b> new Medicine Type:-<b>{$newMedicineType}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Medicine Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end
					 
					}
				}	
			 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
			 redirect('clinic/patient/medicine/'.$data['medicine']['patient_id']);
		   }else{
             $data['_view'] = 'clinic/patient/medicine_form';
             $this->load->view('layouts/clinic/body',$data);
            }
		 }			
        
	}
	
		 /**
     * Delete paptient medicine
	 * @param $id - primary key to delete record
	 *
     */
    function remove_medicine($id) {
         $medicine = $this->Medicine_model->get_patient_medicine_byid($id);
		 $last_url = base_url('clinic/patient/medicine/' . $medicine['patient_id']);
		// check if the medicine exists before trying to delete it
        if(!empty($medicine)) {
            $this->Medicine_model->remove_patient_medicine($id);
			// remove discount if any 
			$this->Discount_approval_model->remove_discount($medicine['patient_id'], 'ipd', 'product');

			$this->session->set_flashdata('success', 'Patient Medicine removed successfully');
            redirect($last_url);
        } else {
			show_error('The medicine you are trying to delete does not exist.');
		}
    }
	
	/**
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
	function doctor_visit($id=-1){ 	
	  $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'room_attendant_id' => html_escape($this->input->post('room_attendant_id')),			 
			 'bp' => html_escape($this->input->post('bp')),
			 'sugar' => html_escape($this->input->post('sugar')),
			 'pulse' => html_escape($this->input->post('pulse')),
			 'spo2' => html_escape($this->input->post('spo2')),
			 'temperature' => html_escape($this->input->post('temperature')),
			 'r_r' => html_escape($this->input->post('r_r')),
			 'abdominal_girth' => html_escape($this->input->post('abdominal_girth')),
			 'pain_scoring' => html_escape($this->input->post('pain_scoring')),
			 'motion_history' => html_escape($this->input->post('motion_history')),
			 'intake' => html_escape($this->input->post('intake')),
			 'output' => html_escape($this->input->post('output')),			 
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);		
		    if(isset($_POST) && count($_POST) > 0){  
			   $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    $params ['patient_id'] = $data['patient']['id'];
			    $drVisitID=$this->Doctor_model->add_doctor_visit($params);
				if($drVisitID){
				  $drDetails=$this->Doctor_model->get_doctor($params['doctor_id']);
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $drName=$drDetails['name'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
			     $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been added the doctor:-<b>{$drName}</b> visit for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Doctor Visit Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				 $this->session->set_flashdata('success', 'Doctor visit Added to patient successfully');
                redirect('clinic/patient/doctor_visit/'.$id);
            }else{
			    $data['_view'] = 'clinic/patient/doctor_visit';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
		/**
     *  patient report function
	 * @param $id - primary key to get record
	 *
     */
	function report($id=-1){ 
      $report_image = "";	
      $params = array(
			'report_category_id' => html_escape($this->input->post('report_id')),
			 'report_image' => $report_image,
			 'follow_up_date' => html_escape($this->input->post('follow_up_date')),
			 'remark' => html_escape($this->input->post('remark')),
		);
                       					
			if(isset($_POST) && count($_POST) > 0)     
				{  
				  if(strlen($_FILES['report_image']['name'])>0 && $_FILES['report_image']['size']>0)
					{  
						$image = time().'-'.$_FILES["report_image"]['name'];
						$config['upload_path']    = "./public/uploads/images/patient_report";
						$config['allowed_types']  = "gif|jpg|jpeg|png|pdf";
						$config['max_size']       = 100000;
						$config['file_name'] = $image; 
						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('report_image'))
						{   
							$error = array('error' => $this->upload->display_errors());
							$this->session->set_flashdata('error', $error['error']);
							redirect('clinic/patient/report/'.$id);
						}
						else
						{
							$upload_data = $this->upload->data();
							$report_image = "uploads/images/patient_report/".$upload_data['file_name'];
							$params['report_image'] = $report_image;
						}
					}
					else
					{
						unset($params['report_image']);
					}
				}
													
		 $data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);		
		    if(isset($_POST) && count($_POST) > 0){  
			$reportDetail=$this->Diagnosis_model->get_medical_report_category_byid($params['report_category_id']);
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params ['patient_uhid'] = $data['patient']['uhid'];
				$params ['report_name'] = $reportDetail['category'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			   $params['patient_id'] = $data['patient']['id'];
			   $params ['patient_type'] = $data['patient']['type'];
			    $reportID=$this->Patient_model->add_patient_report($params);
				if($reportID){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $reportName=$params['report_name'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been added report:-<b>{$reportName}</b> for patient id:-{$patientId} and Patinet Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Report Added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				$this->session->set_flashdata('success', 'patient Report Added successfully');
                redirect('clinic/patient/report/'.$id);
            }else{
			    $data['_view'] = 'clinic/patient/report';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	/**
     *  patient Billing Details
	 * @param $id - primary key to get record
	 *
     */
	 function bill($id=-1){   
      $params = array(
			 'title' => html_escape($this->input->post('title')),
			 'price' => html_escape($this->input->post('price')),
			 'mode' => html_escape($this->input->post('payment_mode')),
			 'payment_method' => html_escape($this->input->post('payment_method')),
			 'transaction_id' => html_escape($this->input->post('transaction_id')),
			 'transaction_date' => html_escape($this->input->post('transaction_date')),
			 'remark' => html_escape($this->input->post('remark')),		
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);	
			//$patientPayment=$this->Payment_model->get_patient_payment($id);
		    if(isset($_POST) && count($_POST) > 0){
				$params['uhid'] = $data['patient']['uhid'];
				$params['patient_id'] = $data['patient']['id'];
				$params ['patient_type'] = $data['patient']['type'];
				$params ['status'] = 'paid';
				 if($this->session->userdata('id')){
				  $useID=$this->session->userdata('id');
				  $params['added_by']=$useID;
				 }
				 //print_r($params); die;
			     $this->Payment_model->add_patient_payment($params);
				 $this->session->set_flashdata('success', 'Payment Added to patient successfully');
                redirect('clinic/patient/bill/'.$id);
            }else{ 
                $data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
			    $data['_view'] = 'clinic/patient/bill';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    }
	
		/**
     *  patient Package
	 * @param $id - primary key to get record
	 *
     */
	 function package($id=-1){   
      $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'package_id' => html_escape($this->input->post('package_id')),
			 'start_date' => html_escape($this->input->post('start_date')),
			 'end_date' => html_escape($this->input->post('end_date')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//print_r($params); die;	
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
		    if(isset($_POST) && count($_POST) > 0){
				//disable old package 
				$tomorrowDate = date("Y-m-d", strtotime('yesterday'));
				$disParams['status']='inactive';
				$disParams['end_date']=$tomorrowDate;
				$this->Package_model->disable_patient_package($id,$disParams);
				//Add new package start here
 				$diff = strtotime($params['end_date']) - strtotime($params['start_date']);  
				  // 1 day = 24 hours
				  // 24 * 60 * 60 = 86400 seconds
				$totalDays=abs(round($diff / 86400)+1);
				$params['total_days'] = $totalDays;
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
			   
			   $pkgDetails=$this->Package_model->get_package($params['package_id']);
			    if(!empty($pkgDetails)){
				 $params['package_name'] = $pkgName=$pkgDetails['package'];	
				 $params['package_price'] = $pkgDetails['price'];
				}
			   
			   $pkgid=$this->Package_model->add_patient_package($params);
				if($pkgid){					
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $package=$pkgid;
				  $pkgName=$pkgDetails['package'].'('.$pkgDetails['price'].')';
				  $uhid=$data['patient']['uhid'];
			     $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added the package with packahe id:-{$package} and package name:-<b>{$pkgName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Package added to patient successfully');
                redirect('clinic/patient/package/'.$id);
            }else{
                $data['_view'] = 'clinic/patient/package';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	function package_save($id=-1){
         $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'package_id' => html_escape($this->input->post('package_id')),
			 'start_date' => html_escape($this->input->post('start_date')),
			 'end_date' => html_escape($this->input->post('end_date')),		 
		 );	
         $data['id'] = $id;	
          if(isset($id) && $id>0){
			$data['package']=$this->Package_model->get_patient_package_byid($id);
			//print_r($data['package']); die;
		     if(isset($_POST) && count($_POST) > 0){
				  $diff = strtotime($params['end_date']) - strtotime($params['start_date']);  
				  // 1 day = 24 hours
				  // 24 * 60 * 60 = 86400 seconds
				 $totalDays=abs(round($diff / 86400)+1);
				 $params['total_days'] = $totalDays;
				 $pkgDetail = $this->Package_model->get_package($params['package_id']);
				 $params['package_name'] = $pkgDetail['package'];
				 $params['package_price'] = $pkgDetail['price'];
				 $pkgStatus=$this->Package_model->update_patient_package($id,$params);
					if($pkgStatus){
					 //Admin logs start
					 $data['patient'] = $this->Patient_model->get_patient_details($data['package']['patient_id']);
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$data['patient']['id'];
					 $patientName=$data['patient']['patient'];
					 $branchId=$data['patient']['branch_id'];
					 
					 $oldPackageID=$data['package']['package_id'];
					 $oldDocID=$data['package']['doctor_id'];
					 $oldStart=$data['package']['start_date'];
					 $oldEnd=$data['package']['end_date'];
					 
					 $newPackageID=$params['package_id'];
					 $newDocID=$params['doctor_id'];
					 $newStart=$params['start_date'];
					 $newEnd=$params['end_date'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the package with packahe id:-<b>{$oldPackageID}</b> new package id:-<b>{$newPackageID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Start date:-<b>{$oldStart}</b> new start date:-<b>{$newStart}</b>, end date id:-<b>{$oldEnd}</b> new End date id:-<b>{$newEnd}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end
					 
					}
				  $this->session->set_flashdata('success', 'Package added to patient successfully');
                  redirect('clinic/patient/package/'.$data['package']['patient_id']);	
				}		
			$data['_view'] = 'clinic/patient/package_form';
            $this->load->view('layouts/clinic/body',$data);		
		  }
		
	   
	}
	
			/**
     *  patient Diet
	 * @param $id - primary key to get record
	 *
     */
	 function diet($id=-1){   
      $params = array(
			 'diet_id' => html_escape($this->input->post('diet_id')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//print_r($params); die;	
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
				$params['patient_id'] = $id;
			    $diet_id=$this->Diet_model->add_patient_diet($params);
				if($diet_id){
				$dietDetails=$this->Diet_model->get_diet($params['diet_id']);
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $dietName=$dietDetails['diet'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added the Diet:-<b>{$dietName}</b>  and diet id:-{$diet_id} for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Diet added to patient successfully');
                redirect('clinic/patient/diet/'.$id);
            }else{
			    $data['_view'] = 'clinic/patient/diet';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	/**
     *  patient Therapy
	 * @param $id - primary key to get record
	 *
     */
	 function therapy($id=-1){   
	 $totalTherapy = html_escape($this->input->post('total_therapy'));
      $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'therapy_category' => html_escape($this->input->post('therapy_category')),
			 'therapy_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
			 'doctor_remark' => html_escape($this->input->post('remark')),
			 'therapy_type' => html_escape($this->input->post('therapy_type')),
			 'therapy_date' => html_escape($this->input->post('therapy_date')),
		);
		$data['id'] = $id;
		//print_r($params); die;
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
				$params['uhid'] = $data['patient']['uhid'];
				$params['branch_id'] = $data['patient']['branch_id'];
				$params['status'] = 'pending';
				$params['patient_type']=$data['patient']['type'];
				if($UserGroupID==9){
				 $params['therapist_remark'] = $params['doctor_remark'];
                 $params['therapy_date'] = $params['therapy_date'] . ' ' . date("h:i A");			 
                 $params['status'] = 'completed';
				 $params['doctor_remark']='';
				}
				$therapy=$this->Therapy_model->get_therapy($params['therapy_id']);
                if(!empty($therapy)){				
				$params['therapy_name']=$therapy['medicine_name'];
				$params['therapy_price']=$therapy['price'];
				$params['prodcode']=$therapy['product_code'];
				$params['hsn_code']=$therapy['hsn_code'];
				}
				if(!empty(html_escape($this->input->post('registration_date')))){
				 $params['created_at']=$this->input->post('registration_date').' '.date('H:i:s');	
				}
				for($thrpy=1;$thrpy<=$totalTherapy;$thrpy++){
			     $therapyID=$this->Patient_model->add_patient_therapy($params);
				}
				if($therapyID){	
				$userLeadData=$this->Userlead_model->get_lead_by_uhid($data['patient']['uhid']);
				if(!empty($userLeadData) && $userLeadData['treatment_start']=='0'){
				 $confirmArray=array('treatment_start'=>'1');
				 $this->Userlead_model->update_user_leads($userLeadData['id'],$confirmArray); 	
				}
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $therapyName=$therapy['medicine_name'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$therapyName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Therapy added to patient successfully');
                redirect('clinic/patient/therapy/'.$id);
            }else{
                $data['_view'] = 'clinic/patient/therapy';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	/**
     *  patient Therapy update
	 * @param $id - primary key to get record
	 *
     */
	function therapy_update(){ 
	   $params = array(
			 'status' => html_escape($this->input->post('status')),
			 'therapist_remark' => html_escape($this->input->post('therapist_remark')),
			 'therapy_date' => html_escape($this->input->post('therapy_date')),
		);
		$patient_id=html_escape($this->input->post('patient_id'));
		$id=html_escape($this->input->post('cpmpleted_therapy_id'));
			
		if(isset($_POST) && count($_POST) > 0){ 
			  $updStatus=$this->Patient_model->update_patient_therapy($id,$params);
			if($updStatus && $params['status']=='completed'){
			    $configArr = $this->Configuration_model->get_configuration();
                if($configArr['sms']=='on'){	
				  $getDetails=$this->Therapy_model->get_pateint_therapy_for_feedback($patient_id,$id);
				  //$therapyID=base64_encode($id); 	
				  //$feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				  // $sender = 'HIIMSH';
				  //$shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);	
				  //$patient_name=$getDetails['patient_name'];
				  //$therapy_name=$getDetails['therapy_name'];
				  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  //$mobile = $getDetails['contact_number'];
				  //$tempId=1007493030384117193;
				  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				}
		    }	 
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('clinic/patient/therapy/'.$patient_id);
		}
        
	}
	
	/**
     *  patient Therapy Edit and update
	 * @param $id - primary key to get record
	 *
     */
	function therapy_edit($id=-1){ 
	   $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'therapy_category' => html_escape($this->input->post('therapy_category')),
			 'therapy_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
			 'therapy_type' => html_escape($this->input->post('therapy_type')),
			 'status' => html_escape($this->input->post('status')),
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['therapy']=$this->Therapy_model->get_patient_therapy_byid($id);
			$data['therapy_service']=$this->Therapy_model->get_therapy($data['therapy']['therapy_id']);
            if(isset($_POST) && count($_POST) > 0){
			 $therapy=$this->Therapy_model->get_therapy($params['therapy_id']);
			 $params['therapy_name']=$therapy['medicine_name'];
             $params['therapy_price']=$therapy['price'];
             $params['prodcode']=$therapy['product_code'];
             $params['hsn_code']=$therapy['hsn_code'];
             $createdDate=explode(' ',$therapy['created_at']);			 
			 $params['created_at']=html_escape($this->input->post('registration_date')).' '.$createdDate[1];
             if($data['therapy']['status']=='completed'){
			    $params['therapy_date']=html_escape($this->input->post('completed_date')); 
				$params['therapist_remark'] = html_escape($this->input->post('therapist_remark'));
			 }
			 $therapyStatus=$this->Patient_model->update_patient_therapy($id,$params);
			 if($therapyStatus){
					 //Admin logs start
					 $data['patient'] = $this->Patient_model->get_patient_details($data['therapy']['patient_id']);
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$data['patient']['id'];
					 $patientName=$data['patient']['patient'];
					 $branchId=$data['patient']['branch_id'];
					 
					 $oldTherapyID=$data['therapy']['therapy_id'];
					 $oldDocID=$data['therapy']['doctor_id'];
					 $oldTherapistID=$data['therapy']['therapist_id'];
					 $oldCatID=$data['therapy']['therapy_category'];
					 $oldThpType=$data['therapy']['therapy_type'];
					 
					 $newTherapyID=$params['therapy_id'];
					 $newDocID=$params['doctor_id'];
					 $newTherapistID=$params['therapist_id'];
					 $newCatID=$params['therapy_category'];
					 $newThpType=$params['therapy_type'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Therapy with therapy id:-<b>{$oldTherapyID}</b> new therapy id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Therapist ID:-<b>{$oldTherapistID}</b> new Therapist ID:-<b>{$newTherapistID}</b>, Category id:-<b>{$oldCatID}</b> new Category id:-<b>{$newCatID}</b> and Therapy Type:<b>{$oldThpType}</b> new Therapy Type:<b>{$newThpType}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end
					 
					}
			 $this->session->set_flashdata('success', 'Patient therapy updated successfully');
			 redirect('clinic/patient/therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'clinic/patient/therapy_form';
             $this->load->view('layouts/clinic/body',$data);
            }
		 }			
        
	}

	    /**
     * Deleting therapy
	 * @param $id - primary key to delete record
	 *
     */
    function therapy_delete($id=-1){
		if($id>0){
		 $therapy = $this->Therapy_model->get_patient_therapy_byid($id);
		  if($therapy['id']>0){
		  $delTherapy = $this->Therapy_model->patient_therapy_delete($id);
		  //Admin logs start
		    $patient = $this->Patient_model->get_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $therapyId=$therapy['therapy_id'];
			 $therapyName=$therapy['therapy_name'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient therapy deleted successfully');
          redirect('clinic/patient/therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }
	
		    /**
       *  patient Therapy add bill
  	 * @param $id - primary key to get record
  	 *
       */
    function therapy_add_bill($id=-1) {
      $totalTherapy = html_escape($this->input->post('total_therapy'));
         $params = array(
   			 'doctor_id' => html_escape($this->input->post('doctor_id')),
   			 'therapy_category' => html_escape($this->input->post('therapy_category')),
   			 'therapy_id' => html_escape($this->input->post('therapy_id')),
   			 'therapist_id' => html_escape($this->input->post('therapist_id')),
   			 'doctor_remark' => html_escape($this->input->post('remark')),
   			 'therapy_type' => html_escape($this->input->post('therapy_type')),
   		);
      $getInvoiceID = html_escape($this->input->post('invoice_id'));
      $data['id'] = $getInvoiceID;
          if(isset($id) && $id>0){
  			$data['patient'] = $this->Patient_model->get_patient_details($id);      
  		    if(isset($_POST) && count($_POST) > 0){
  				$loginUserID=$this->session->userdata('id');
  		        $UserGroupID=$this->session->userdata('group_id');
  				$params ['added_by'] = $loginUserID;
  				$params ['group_id'] = $UserGroupID;
  				$params['patient_id'] = $data['patient']['id'];
  				$params['uhid'] = $data['patient']['uhid'];
  				$params['branch_id'] = $data['patient']['branch_id'];
  				$params['status'] = 'completed';
  				$params['patient_type']=$data['patient']['type'];
  				if($UserGroupID==9){
  				 $params['therapist_remark'] = $params['doctor_remark'];
                   $params['therapy_date'] = date("Y-m-d h:i A");
                   $params['status'] = 'completed';
  				 $params['doctor_remark']='';
  				}
  				$therapy=$this->Therapy_model->get_therapy($params['therapy_id']);
                  if(!empty($therapy)){
  				$params['therapy_name']=$therapy['medicine_name'];
  				$params['therapy_price']=$therapy['price'];
  				$params['prodcode']=$therapy['product_code'];
  				$params['hsn_code']=$therapy['hsn_code'];
  				}
  				if(!empty(html_escape($this->input->post('registration_date')))){
  				 $params['created_at']=$this->input->post('registration_date').' '.date('H:i:s');
           $params['therapy_date']=$this->input->post('registration_date');
  				}

          $getInvoice=$this->Patient_invoices_model->get_invoice($getInvoiceID);
          if(!empty($getInvoice)) {
            $amountWithTex = $getInvoice['amount_with_tax'];
            $finalAmount = $therapy['price']*$totalTherapy;
            $updatedInvoiceAmount = $amountWithTex+$finalAmount;
            $update_invoices['amount_with_tax'] = $updatedInvoiceAmount;
            $update_invoices['amount_without_tax'] = $updatedInvoiceAmount;
            $updateInvoice=$this->Patient_invoices_model->update_bill_patient_therapy($getInvoiceID,$update_invoices);

            if($updateInvoice) {
                $params['invoice_id'] = $getInvoiceID;
                for($thrpy=1;$thrpy<=$totalTherapy;$thrpy++){
                   $therapyID=$this->Patient_model->add_patient_therapy($params);
                }
            }

          }
			if($therapyID){
			//Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$data['patient']['id'];
			 $patientName=$data['patient']['patient'];
			 $branchId=$data['patient']['branch_id'];
			 $therapyName=$therapy['medicine_name'];
			 $getUhid = $data['patient']['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$therapyName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$getUhid,'log_title'=>'Patient therapy Added','notes'=>$notes);
			   $this->Logs_model->write_logs($logData);
			  //Admin logs end
			}
			$this->session->set_flashdata('success', 'Therapy added to patient bill successfully');
			  redirect('clinic/invoice/view/'.$getInvoiceID);
		  }else{
			  $data['_view'] = 'clinic/patient/therapy';
			  $this->load->view('layouts/clinic/body',$data);
		  }
       }
    }
	
	/**
     *  patient Therapy
	 * @param $id - primary key to get record
	 *
     */
	 function naturopathy_staff_sheet($id=-1){   
	  $params = array(
			 'swelling' => html_escape($this->input->post('swelling')),
			 'weight_before' => html_escape($this->input->post('weight_before')),
			 'weight_after' => html_escape($this->input->post('weight_after')),
			 'bp_before' => html_escape($this->input->post('bp_before')),
			 'bp_after' => html_escape($this->input->post('bp_after')),
			 'pulse_before' => html_escape($this->input->post('pulse_before')),
			 'pulse_after' => html_escape($this->input->post('pulse_after')),
			 'water_intake' => html_escape($this->input->post('water_intake')),
			 'urine_output' => html_escape($this->input->post('urine_output')),
			 'therapy_timing' => html_escape($this->input->post('therapy_timing')),
			 'total_hour_minute' => html_escape($this->input->post('total_hour_minute')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//print_r($params); die;	
        if(isset($id) && $id>0){
			$data['therapy'] = $this->Therapy_model->get_patient_naturopathy_therapy_detail($id);
		    if(isset($_POST) && count($_POST) > 0){
				$params['patient_therapy_id'] = $data['therapy']['id'];
				$params['patient_id'] = $data['therapy']['patient_id'];
				$params['therapy_name'] = $data['therapy']['therapy_name'];
				$params['bed_number'] = $data['therapy']['bed_number'];
				if($data['therapy']['sheet_id']>0){
				$therapyID=$this->Therapy_model->update_patient_naturopathy_staff_sheet($data['therapy']['sheet_id'],$params);	
				$this->session->set_flashdata('success', 'Naturopathy staff sheet updated successfully');
				}else{	
				$therapyID=$this->Therapy_model->add_patient_naturopathy_staff_sheet($params);
				$this->session->set_flashdata('success', 'Naturopathy staff sheet added successfully');
				}
				
                redirect('clinic/patient/therapy/'.$params['patient_id']);
            }else{
                $data['_view'] = 'clinic/patient/naturopathy_staff_sheet_form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
			    /**
     * print patient payment reciept
	 * @param $export_type - PDF type 
     */
	function download_patient_naturopathy_staff_sheet($patient_id=-1){ 
         	$staffSheet = $this->Therapy_model->get_patient_all_naturopathy_staff_sheet($patient_id);
			if(!empty($staffSheet)){
			   // file name 
			   $filename = 'naturopathy_staff_sheet'.date('Ymd').'.csv'; 
			   header("Content-Description: File Transfer"); 
			   header("Content-Disposition: attachment; filename=$filename"); 
			   header("Content-Type: application/csv; ");
			   // file creation 
			   $file = fopen('php://output', 'w');
			   $header = array("UHID","Patient","Therapy","Bed Number","Swelling","Weight Before","Weight After","BP Before","BP After","Pulse Before","Pulse After","Water Intake","Urine Output","Therapy Timing","Total Hour Minute Id","Remark","Date"); 
			   fputcsv($file, $header);
			   foreach ($staffSheet as $key=>$line){ 
				 fputcsv($file,$line); 
			   }
			   fclose($file); 
			   exit; 
			}else{
			$this->session->set_flashdata('error', 'Error! No record found');
            redirect('clinic/patient/therapy/'.$patient_id);			
			}
		  
	}
	
	/**
     * Details appointment OPD Patient
	 * @param $id - primary key to get record
	 *
     */	 
	 
	function opd_details($id){
        $data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
		 if(isset($id) && $id>0){
		    if(!empty($data['appointment'])){	 
             $data['_view'] = 'clinic/patient/opd_details';
             $this->load->view('layouts/clinic/body',$data);
		    }else{
			show_error('The patient you are trying to check opd Deatils does not exist.');	
		    }
		 }else{
	 	  show_error('The patient you are trying to check opd Deatils does not exist.');
		 }
	}

	/**
     *  patient OPD Medicine Details
	 * @param $id - primary key to get record
	 *
     */
	 function opd_medicine($id=-1){  
         $data['patient'] = $this->Appointment_model->get_appointment($id);	 
     	 $data['id'] = $id;
		//update		
         if(isset($id) && $id>0){
			$data['_view'] = 'clinic/patient/opd_medicine';
            $this->load->view('layouts/clinic/body',$data);
            }else{
			 show_error('The patient you are trying to check opd Deatils does not exist.');
			}
         } 
        
    /**
     *  patient OPD report Details
	 * @param $id - primary key to get record
	 *
     */
	 function opd_report($id=-1){   
	     $data['patient'] = $this->Appointment_model->get_appointment($id);	
     	 $data['id'] = $id;
		//update		
         if(isset($id) && $id>0){
			$data['_view'] = 'clinic/patient/opd_report';
            $this->load->view('layouts/clinic/body',$data);
            }else{
			show_error('The patient you are trying to check opd Deatils does not exist.');
			}
         } 

    /**
     *  patient OPD Billing Details
	 * @param $id - primary key to get record
	 *
     */
	 function opd_bill($id=-1){   
	     $data['patient'] = $this->Appointment_model->get_appointment($id);	
		 //print_r($data['patient']);
     	 $data['id'] = $id;
		//update		
         if(isset($id) && $id>0){
			$data['_view'] = 'clinic/patient/opd_bill';
            $this->load->view('layouts/clinic/body',$data);
            }else{
			show_error('The patient you are trying to check opd Deatils does not exist.');
			}
         }  



    /**
	 * List Page for Day care patirnt.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function daycare(){
		$branchID=$this->session->userdata('login_branch');
		if(isset($_POST) && count($_POST) > 0){
		$branchId = html_escape($this->input->post('branch_id'));
		$data['patient'] = $this->Patient_model->get_panel_daycare_patient_list();
		$data['branch_id'] = $branchId;
		}
	   $data['_view'] = 'clinic/patient/daycare';
	   $this->load->view('layouts/clinic/body',$data);
   }
	
	/**
     * Search daycare patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_daycare(){
		if($this->input->post()){
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
			$getPanel = $_POST['panel_id'];
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}else{
			$doctor_id = $_SESSION['doctor_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
		}		
	    $branchId=$this->session->userdata('login_branch');
        $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,panel_patient_payment.file_status,panel_patient_payment.payment_status');
        $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT'); 	
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT'); 
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id', 'LEFT');		
		if(!empty($branchId)){
        $this->db->where('patient.branch_id', $branchId);
		}
		if(in_array($branchId,PanelPatientFilter)){
        $this->db->where('patient.patient_panel !=', 'NORMAL');
		}
	    if(!empty($doctor_id)){
        $this->db->where('patient.doctor_id', $doctor_id);
		} if(!empty($uhid)){
         $this->db->where('patient.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('registration.contact_number', $contact_number);
		}
	    if(!empty($from_date)){
		 $this->db->where('patient.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('patient.created_at <=', $to_date." 23:59:59");	
		}
		if(!empty($getPanel)){
			$this->db->where('registration.patient_type', $getPanel);	
		}
        $this->db->where('patient.type','day_care');
		$this->db->where('patient.status','active');		    
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.uhid');
        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branchId;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'clinic/patient/daycare';
        $this->load->view('layouts/clinic/body',$data);
	}
	
	/**
     * Export day care patient
	 * @param $export_type - CSV or PDF type 
     */
	function export_daycare($export_type='CSV'){
	  if($export_type=='CSV'){	
	       $fields = $this->db->field_data('patient');
			foreach($fields as $field){
			 $header[]=ucfirst($field->name);	
			}	
		   // file name 
		   $filename = 'patient_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->where('status','active');
		   $this->db->where('type','day_care');
		   $this->db->order_by('id', 'desc');
		   $patientData = $this->db->get('patient')->result_array();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   //$header = array("Id","Branch Id","Img Url","Name","Email","Doctor","Address","Phone","Sex","Birthdate","Age","Bloodgroup","Disease","Patient Id","Add Date"); 
		   fputcsv($file, $header);
		   foreach ($patientData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->where('status','active');
		    $this->db->where('type','day_care');
		    $this->db->order_by('id', 'desc');
		    $patient = $this->db->get('patient')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/patient/print_template.php');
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
     *  patient revisit
	 * @param $id - primary key to get record
	 *
     */
	 function revisit($id=-1){   
      $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'revisit_date' => html_escape($this->input->post('revisit_date')),
			 'revisit_time' => html_escape($this->input->post('revisit_time')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
				$params['patient_id']=$data['patient']['id'];
			    $patientRevID=$this->Patient_model->add_patient_revisit($params);
				if($patientRevID){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $revDate=$params['revisit_date'];
				 $revTime=$params['revisit_time'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added revisit for patient id:-$patientId and Patinet name:-<b>{$patientName}</b> and revisit date:-<b>{$revDate}</b> and time:-<b>{$revTime}</b> created on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Revisit Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Revisit added to patient successfully');
                redirect('clinic/patient/revisit/'.$id);
            }else{
                $data['_view'] = 'clinic/patient/revisit';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	
	 /**
     *  patient discharge
	 * @param $id - primary key to get record
	 *
     */
	 function discharge(){  
	   if(isset($_POST) && count($_POST) > 0){
       $userId=$this->session->userdata('id');
       $group_id=$this->session->userdata('group_id');	
       $patient_id=html_escape($this->input->post('patient_id'));

       $patient=$this->Patient_model->get_patient($patient_id);
	   $registerPatient=$this->Registration_model->get_patient_registration($patient['patient_id']);   
	   $params = array(
			 'patient_id' => $patient_id,
			 'branch_id' => $patient['branch_id'],
			 'uhid'=> $patient['uhid'],
			 'remark' => html_escape($this->input->post('discharge_remark')),
			 'discharge_date' => date('Y-m-d'),
			 'discharged_by' => $userId,
			 'group_id' => $group_id,
		);
		 $this->Patient_model->add_patient_discharge($params);
		 $disParams=array('status'=>'inactive');
		 $this->Patient_model->update_patient($patient_id,$disParams);
		 $this->Room_model->update_patient_room($patient_id,$disParams);
		 $patientRoom=$this->Room_model->get_patient_room($patient['id']);
		  if($patientRoom['bed_number_attend']){
			$bedParams=array('available'=>'cleaning');
		   $this->Beds_model->update_bed($patientRoom['bed_number_attend'],$bedParams);
		 }
		//wifi deactivate
			$patient_wifi_data = $this->Patient_model->get_wifi_patient($patient_id);	
			 if(!empty($patient_wifi_data) && $patient_wifi_data['wifi_status'] == 'active'){
			      	$user_data = array(
						'username' => $patient_wifi_data['uhid'],
						'status' => 'DeActive'
					);
				// Create user in wifi system
				$api_response = $this->wifi_user_api->change_status($patient_id, $user_data);
					
			 }
			//wifi deactivate
		 $bedParams=array('available'=>'cleaning');
		 $this->Beds_model->update_bed($patientRoom['bed_number'],$bedParams);
		 $this->Payment_model->update_discharge_patient_payment($patient['uhid']);
		  $configArr = $this->Configuration_model->get_configuration();
			 if($configArr['sms']=='on'){
				//$branch= $this->Branch_model->get_branch($patient['branch_id']);
				if($patient['type'] == 'ipd' && $patient['patient_panel'] == 'NORMAL' ){
					$ptuhid=base64_encode($patient_id);
					$feedbackLink=FRONT_WEB_URL.'/feedback/discharge_feedback/'.$ptuhid;
					$sender = 'SHUDHI';
					$shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
					//$patientName=$registerPatient['patient'];
					//$patientUHID=$registerPatient['udih'];
					//$branchName=$branch['name'];
					//$message="Hi, hope your treatment at $branchName was helpful. Kindly share feedback: $shortLink Thanks, Kirti HiiMS (Jeena Sikho)";
					$message="Hi, we hope you're doing well and feeling better after discharge. Share feedback: $shortLink. Help: 9583995834 - Jeena Sikho HiiMS";
                 	$mobile = $registerPatient['contact_number'];
					//$tempId=1707175412893219238;
					$tempId=1777179482503394864;
					@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					
					//@$this->sendsmslib->sendSmsHiims($mobile, "नमस्ते, उम्मीद है कि {$branchName} में आपका इलाज़ फायदेमंद रहा। कृपया अपना फीडबैक शेयर करें: {$shortLink} धन्यवाद, Kirti HiiMS (Jeena Sikho)", 1707175731857963093, $sender);

					$feedbackLinkWhatsapp = $this->shorturl->generateShortUrl($feedbackLink."?channel=1",$sender);
					$response = Wp_CampaginMessage::sendMessage([   
							'campaignType' => 'feedback',  
					        'campaignName' => 'post_discharge_feedback1', 
							'destination' => trim($mobile), 
							'templateParams' =>  [$feedbackLinkWhatsapp, 9583995834]  
					]);
				   $feedbackParams=array('uhid'=>$patient['uhid'],'phone'=>$mobile,'template_id'=>$tempId,'sms_type'=>'discharge_feedback');
			       $this->Kansoft_api_model->feedback_sms_logs($feedbackParams);
			 	}

			}
		 
		
			//Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$patient_id;
			 $patientName=$registerPatient['patient'];
			 $branchId=$patient['branch_id'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> Login id:$userId and Group Id:$group_id has been Discharged patient with id:-$patientId and Patinet name:-{$patientName} on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient discharged','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			  //Admin logs end
			$getPatient=$this->Patient_model->get_patient($patient_id);
		 	$this->session->set_flashdata('success', 'Patient discharged successfully');			
			if($getPatient['type']=='ipd'){
				redirect('clinic/patient/index');
			}else{
			    redirect('clinic/patient/daycare');	
			}
					
	  }
	 }
	 
	  /**
     * Search discharge patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_discharge(){ 
		  if(isset($_POST) && count($_POST) > 0){		
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$patient_type =$this->input->post('panel_id');
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}
		$branchId=$this->session->userdata('login_branch');			
		$this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, register.patient_type,patient.branch_id, patient.doctor_id,patient.patient_id,register.patient,register.gender,register.age,register.contact_number,register.city,register.state,panel_patient_payment.file_status,panel_patient_payment.payment_status');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('registration register', 'register.id=patient.patient_id', 'left'); 
		$this->db->join('panel_patient_payment', 'panel_patient_payment.uhid= patient_discharge.uhid', 'LEFT');
		if(!empty($branchId))
        $this->db->where('patient.branch_id', $branchId);
        $this->db->where('panel_patient_payment.branch_id', $branchId);
	    if(!empty($doctor_id))
        $this->db->where('patient.doctor_id', $doctor_id);
	    if(!empty($uhid))
        $this->db->where('patient.uhid', $uhid);
	    if(in_array($branchId,PanelPatientFilter)){
	     $this->db->where('patient.patient_panel !=', 'NORMAL');   
	    }
		if(!empty($from_date)){
		 $this->db->where('patient_discharge.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('patient_discharge.created_at <=', $to_date." 23:59:59");	
		}	
		if(!empty($patient_type)){
			$this->db->where('register.patient_type', $patient_type);	
		   }   
		//$this->db->order_by('patient_discharge.id', 'desc');	    
		$this->db->group_by('patient_discharge.uhid');
        $data['patient'] = $this->db->get('patient_discharge')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
		
		$data['branch_id'] = $branchId;
		$data['_view'] = 'clinic/patient/discharge_list';
        $this->load->view('layouts/clinic/body',$data);
	}
	 
	 
	 /** function to update VIP Status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function change_patient_vip_status(){   
	    $patient_id =html_escape($this->input->post('vip_patient_id')); 
	    $patient = $this->Patient_model->get_patient($patient_id);
	    $status=$patient['vip'];
	    if($status=='yes'){
	      $newStatus='no';     
	    }else{
	     $newStatus='yes';   
	    }
		$params=array('vip'=>$newStatus);
        $this->db->where('id',$patient_id);
        $status = $this->db->update('patient',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$this->session->set_flashdata('success', 'Patient VIP Status Updated successfully');
		redirect('clinic/patient/index');
    }
	
		 /**
     *  patient  List
     */
	 function discharge_list(){ 
	     $userGroupID=$this->session->userdata('group_id');
	     $data['patient']=$this->Patient_model->get_discharge_patient_list();
		 $data['_view'] = 'clinic/patient/discharge_list';
		 $this->load->view('layouts/clinic/body',$data);
		}
	
			/**
     * Details of discharge details patient
	 * @param $id - primary key to get record
	 *
     */
	function discharge_details($id){
		$userGroupID=$this->session->userdata('group_id');
		 if($userGroupID==15) {
			$this->session->set_flashdata('error', 'You have no permission to access this page');
		    $data['_view'] = 'clinic/access_denied';
			$this->load->view('layouts/clinic/body',$data);
		 }else{
			$dischargeDetails=$this->Patient_model->get_discharge_patient_details($id);
			if(!empty($dischargeDetails)){
            $data['patient'] = $this->Patient_model->get_patient($id);
		    $data['id'] = $id;
	        $data['_view'] = 'clinic/patient/discharge_details';
	        $this->load->view('layouts/clinic/body',$data);
			}else{
			$this->session->set_flashdata('error', 'Discharge patient details not found');
		   redirect('clinic/patient/discharge_list');
			}
		 }
	}
	
	 /**
     *  discharge patient summary
     */
	 function discharge_summary($id=-1){ 
	   $data['id'] = $id;
		//update		
        if(isset($id) && $id>0){  
			$data['patient'] = $this->Patient_model->get_discharge_patient_details($id);
		      $data['_view'] = 'clinic/patient/discharge_summary';
              $this->load->view('layouts/clinic/body',$data);
      }	
	 } 
	  
	  function export_summary($id=-1){
		  $this->db->select('patient_discharge.*, patient.patient_id as registration_id,patient.doctor_id,patient.created_at as registration_date, registration.patient, registration.parent_name, registration.uhid, registration.gender, registration.age, registration.state, registration.city, registration.address, patient_room.floor_id, patient_room.room_id, patient_room.bed_number, registration.guardian_name, registration.guardian_medical_history ,registration.guardian_name2, registration.guardian_medical_history2, registration.spouse_name, registration.spouse_medical_history,patient_history.chief_complaint, patient_history.medicine_history');
		  $this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		  $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		  $this->db->join('patient_room', 'patient_room.patient_id=patient_discharge.patient_id', 'left');
		  $this->db->join('patient_history', 'patient_history.uhid=registration.uhid', 'left');
		  $this->db->where('patient_discharge.patient_id',$id);
	      $this->db->order_by('patient_discharge.id', 'desc');
	      $patient = $this->db->get('patient_discharge')->row_array();
		  //echo "<pre>";
		  //print_r($patient);
		  //die;		
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/patient/print_summary.php');
			//die;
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
	 
	function pharmacist_medicine_update(){
	  $patient_medicine_id =html_escape($this->input->post('patient_medicine_id'));
	  $patientMedicineDetail=$this->Patient_model->get_patient_medicine_detail($patient_medicine_id);	   
	  $params = array(
		 'status' => html_escape($this->input->post('status')),
	  );
	  $this->Patient_model->pharmacist_medicine_update($patient_medicine_id,$params);
	  if($params['status']=='completed' && $patientMedicineDetail['medicine_id']>0){
		 $UserGroupID=$this->session->userdata('group_id');
		if($UserGroupID != TPAGROUPID){   
	    	$dataStock=array("medicine_id"=>$patientMedicineDetail['medicine_id'],"qty"=>$patientMedicineDetail['qty'],'type'=>'booked');
	    	$this->Medicine_model->update_medicine_stock($dataStock);
		}
	  }	
	 $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	 //Admin logs start
	     $appointment = $this->Patient_model->get_patient_details($patientMedicineDetail['patient_id']);
		 $todayDate=date('Y-m-d h:i:s');
		 $patientUHID=$appointment['uhid'];
		 $patientName=$appointment['patient'];
		 $branchId=$appointment['branch_id'];
		 $uhid=$appointment['uhid'];
		 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Updated medicine to patient uhid:-{$patientUHID} and patient name:- {$patientName} on Date:- {$todayDate}";
		 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Medicine updated','notes'=>$notes);
		 $this->Logs_model->write_logs($logData);
	 	//admin logs end	
		$this->session->set_flashdata('success', 'Patient Medicine Status Updated successfully');
		//redirect('clinic/patient/medicine/'.$patientMedicineDetail['patient_id']);		
		if(empty($patientMedicineDetail['invoice_id'])){
			redirect('clinic/patient/medicine/'.$patientMedicineDetail['patient_id']);		
		}else{
			redirect('clinic/patient/tpa_invoice_medicine/'.$patientMedicineDetail['invoice_id']);	
		}
	}
	
 function pharmacist_medicine_barcode_update(){
		$branch_id = html_escape($this->input->post('branch_id'));
		$product_id = html_escape($this->input->post('product_id'));
		$qty = html_escape($this->input->post('qty'));
        $patient_id = html_escape($this->input->post('patient_id'));
        $patient_medicine_id = html_escape($this->input->post('patient_medicine_id'));
        $medicine_id = html_escape($this->input->post('medicine_id'));		
      		
		$barcodeStatus=array();
		for($i=1; $i<=$qty;$i++){
		 $barcode =strtoupper(html_escape($this->input->post('barcode_'.$i)));	
		 $status=$this->Patient_model->pharmacist_medicine_barcode_update($branch_id,$product_id,$barcode,$patient_medicine_id);
		  if($status=='wrong'){
		    $this->session->set_flashdata('error', "Wrong Barcode entered! please try again");
	        redirect('admin/patient/medicine/'.$patient_id); 
		 }
         $barcodeStatus[$barcode]=$status;
        }
		//print_r($barcodeStatus);
		if(!empty($barcodeStatus) && $medicine_id>0){
		   $params = array('status' => 'completed');	
		   $this->Patient_model->pharmacist_medicine_update($patient_medicine_id,$params);	
	       $dataStock=array("medicine_id"=>$medicine_id,"qty"=>$qty,'type'=>'booked');
	       $this->Medicine_model->update_medicine_stock($dataStock);
	     }	
		$this->session->set_flashdata('success', "Patient Medicine Barcode Status Updated successfully");
	    redirect('clinic/patient/medicine/'.$patient_id);		
	}
	
 function pharmacist_all_medicine_update(){
	   $patient_id =html_escape($this->input->post('patient_id'));
	   $patient_medicineID =html_escape($this->input->post('patient_all_medicine_id'));
	   $medicine_arry = explode (",", $patient_medicineID); 
	  //$patientMedicineDetail=$this->Appointment_model->get_patient_medicine_detail($patient_medicine_id);
	  foreach($medicine_arry as $medID){
	   $params = array(
		 'status' => 'completed',
	   );
	   $this->Patient_model->pharmacist_medicine_update($medID,$params);
	   if($params['status']=='completed' && $patientMedicineDetail['medicine_id']>0){
	   $dataStock=array("medicine_id"=>$patientMedicineDetail['medicine_id'],'type'=>'booked');
	   $this->Medicine_model->update_medicine_stock($dataStock);
	   }	
	  }  
     $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	 //Admin logs start
	     $appointment = $this->Patient_model->get_patient_details($patient_id);
		 $todayDate=date('Y-m-d h:i:s');
		 $patientUHID=$appointment['uhid'];
		 $patientName=$appointment['patient'];
		 $branchId=$appointment['branch_id'];
		 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Updated medicine to patient uhid:-{$patientUHID} and patient name:- {$patientName} on Date:- {$todayDate}";
		 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHID,'log_title'=>'Patient Medicine updated','notes'=>$notes);
		 $this->Logs_model->write_logs($logData);
	 //admin logs end		 
	
	 $this->session->set_flashdata('success', 'Patient Medicine Status Updated successfully');
	 redirect('clinic/patient/medicine/'.$patient_id);		
	}
	
	function add_patient_discount(){  
		  $patient_id = html_escape($this->input->post('patient_discount_id'));
		  $discountFrom = html_escape($this->input->post('discount_from'));
		  $params = array(
		  'patient_id' => html_escape($this->input->post('patient_discount_id')),
		  'discount_type' => html_escape($this->input->post('patient_discount_type')),
		  'total_amount' => html_escape($this->input->post('total_amount')),
		  'discount_percentage' => html_escape($this->input->post('discount_percentage')),
		  'discount_fixed' => html_escape($this->input->post('discount_fixed')),
		  'patient_type' => 'ipd',
		  'discount_remark' => html_escape($this->input->post('discount_remark'))
		);
		
		if(isset($_POST) && count($_POST) > 0){
			$discountData = $this->Patient_model->get_patient_discount($params);
			//print_r($discountData); die;
		    if(empty($discountData)){			
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');	
			$branchId=$this->session->userdata('login_branch');	
		    $params ['branch_id'] = $branchId;
			$params ['added_by'] = $loginUserID;
			$params ['group_id'] = $UserGroupID;
			
			$patientDiscountID=$this->Patient_model->add_patient_discount($params);
			if($patientDiscountID){
			    $patientDetail = $this->Patient_model->get_patient($patient_id);	
			 //Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$patient_id;
			 $discount_type=$params['discount_type'];
			 $discount=$params['discount_percentage'] ? $params['discount_percentage']."%" : "RS.".$params['discount_fixed'];
			 $branchId=$patientDetail['branch_id'];
			 $uhid=$patientDetail['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added discount for patient id:-$patientId and UHID:-<b>{$uhid}</b> and Discount on:-<b>{$discount_type}</b> and discount:-<b>{$discount}</b> created on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Discount Added','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			  //Admin logs end
			}
			$this->session->set_flashdata('success', 'Discount added to patient successfully! Please wait for Approval');
			if($discountFrom=='pharma'){
			  redirect('clinic/patient/medicine/'.$patient_id);
			}else{
			  redirect('clinic/patient/bill/'.$patient_id);
			}
		  }else{
		    $this->session->set_flashdata('error', 'Discount already added to patient');
			 if($discountFrom=='pharma'){
				 redirect('clinic/patient/medicine/'.$patient_id);
			  }else{
			    redirect('clinic/patient/bill/'.$patient_id);
			 }
				
		  }
		}
       	
	}
	
		    /**
     * print patient payment reciept
	 * @param $export_type - PDF type 
     */
	function print_patient_payment($payment_id=-1){ 
         	$PatientPayment = $this->Payment_model->get_patient_payment_byid($payment_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($PatientPayment['patient_id']);
			$branchDetail=$this->Branch_model->get_branch($patientDetails['branch_id']);
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/patient/print_patient_payment.php');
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
	
	 /**
     * print patient care bill
	 * @param $export_type - PDF type 
     */
	function print_patient_care_bill($patient_id=-1){ 
	        $branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
		    $UserGroupID=$this->session->userdata('group_id');
			$payment_mode =html_escape($this->input->post('payment_mode'));
			$payment_method =html_escape($this->input->post('payment_method'));
			$transaction_id =html_escape($this->input->post('transaction_id'));
			$transation_date =html_escape($this->input->post('transation_date'));
		    $payment_remark =html_escape($this->input->post('payment_remark'));
			$invoice_date =html_escape($this->input->post('invoice_date'));
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
		  
         	//$getPatientPackage = $this->Package_model->get_patient_package_with_detail($patient_id);
			$PatientServices = $this->Therapy_model->get_patient_extra_therapy($patient_id);
			
			if(!empty($PatientServices)){
			$patientDiscount=$this->Discount_approval_model->get_patient_service_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
			$totalServicesPrice=0; 
			$totalQty=0;
			$orderArr1=array();
			foreach($PatientServices as $Service){ 
	         $serviceTotal=$Service['total']*$Service['therapy_price']; 
			 $totalServicesPrice = $totalServicesPrice + $serviceTotal;
			 $totalQty+=$Service['total'];
			} 
			if(!empty($patientDiscount)){ 	 
			  if($patientDiscount['discount_percentage']){
			   $disPercentage = $patientDiscount['discount_percentage'];	  
			   $totalDiscountPrice= $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
			  }else{
			   $disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;	  
			   $totalDiscountPrice=$patientDiscount['discount_fixed']; 
			  }
			}else{ 
			 $disPercentage=0;
			 $totalDiscountPrice=0; 
			}
			
// 			$walletDiscount = walletCalculation(['totalWithGST' => $totalServicesPrice,'disAmount' => $totalDiscountPrice, 'disPercentage' => $disPercentage,'uhid' => $patientDetails["uhid"] ]);

// 			if( $walletDiscount ){
// 				extract($walletDiscount);
// 				$totalDiscountPrice = $disAmount;
// 			}
			
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			 $lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
			
			 if(empty($invoice_date)){
             $invoice_date= date('Y-m-d');
			 }				
		    $newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id']=$patientDetails['id'];
			$invoice['branch_id']=$branchDetail['id'];
			$invoice['uhid']=$patientDetails['uhid'];
			$invoice['patient_name']=$patientDetails['patient'];
			$invoice['patient_location']=$patientDetails['state'];
			$invoice['patient_address']=$patientDetails['address'];
			$invoice['billing_location']=$patientDetails['address'];
			$invoice['company_initials']='JS';
			$invoice['year']=date('Y');
			$invoice['month']=date('m');
			$invoice['serial_no']=$newSerialNo;
			$invoice['payment_type']='service';
			$invoice['payment_status']='paid';
			$invoice['amount_with_tax']=$totalPayable;
			$invoice['amount_without_tax']=$totalPayable;
			$invoice['discount']=$totalDiscountPrice;
			$invoice['patient_type']='non_opd';
			$invoice['added_by'] = $loginUserID;
			$invoice['created']=$invoice_date.' '.date('H:i:s');
			$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($invoiceID){
			 if(!empty($patientDiscount)){
			  $updInvoice=array('invoice_id'=>$invoiceID);
			  $this->Discount_approval_model->update_discount_approval($patientDiscount['id'],$updInvoice);
			 }
			 //$PatientPayment=array('uhid'=>$patientDetails['uhid'],'patient_id'=>$patient_id,'title'=>'Service Bill Payment','price'=>$totalPayable,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>$patientDetails['type'],'invoice_id'=>$invoiceID,'remark'=>$payment_remark,'added_by'=>$loginUserID,'group_id'=>$UserGroupID);
			 //$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
			
			$PatientServiceList = $this->Therapy_model->get_patient_extra_therapy_list($patient_id);
			 $thrInvoice=array('invoice_id'=>$invoiceID);
		     foreach($PatientServiceList as $Service){ 
		      $this->Therapy_model->update_patient_therapy($Service['id'],$thrInvoice);
		     }
				
			}
			$payWalletInputs = $this->input->post();
			if(isset($payWalletInputs["package_id"])) {    
				$payWalletInputs = $payWalletInputs + [
					"order_id" => $orderId,
					"invoice_id" => $invoiceID,
					"patient_uhid" => $patientDetails["uhid"]
				];
				$this->payByWallet($payWalletInputs);
			}
			redirect('clinic/invoice/service_export/'.$invoiceID);
			}	
			
	   
	}
	 
	 /**
     * print patient care bill
	 * @param $export_type - PDF type 
     */
	function print_patient_product_bill($patient_id=-1){

		/* check Wallet remaning from server */
		__checkWalletExist($_POST);
		__checkArogyaExist($_POST);
	    
		$payment_mode    = $_POST['payment']['payment_mode'][0]??'';
		$payment_method  = $_POST['payment']['payment_method'][0]??''; 
		$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
		$transation_date = $_POST['payment']['transaction_date'][0]??'';
		$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
		$order_date      = $_POST['payment']['order_date'][0]??'';
		$expiry_date     = $_POST['expiry_date'];
		$batch_no        = $_POST['batch_no'];
		$order_date = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('h:i:s');
		$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('h:i:s'):date('Y-m-d h:i:s');
		$_POST['isNonMedicine'] = $_POST['isNonMedicine']??0;
			
		$branchId=$this->session->userdata('login_branch');
		$loginUserID=$this->session->userdata('id');
		$UserGroupID=$this->session->userdata('group_id');
		$patientData = $this->Patient_model->get_patient($patient_id);
		$patientBranchID=$patientData['branch_id'];
		$doctorID=$patientData['doctor_id'];
	        //$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id);
	            
		$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id, $_POST['isNonMedicine']);
		
		if(empty($PatientMedicine)){
			die('invoice already added');	
		}
		$patientDiscount= $this->Discount_approval_model->get_patient_product_discount($patient_id);
		$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
		if(empty($patientDetails['address']) || empty($patientDetails['area_id'])){
			$this->session->set_flashdata('warning', 'Please Update Patient Address before create order');
			redirect('clinic/patient/bill/'.$patient_id);	
		}
			
		$PatientProduct['patientDetails']=$patientDetails;
		    
		$totalWithGST=0;
		$totalWithoutGST=0;
		$totalTax=0;
		$orderArr1=array();
		$totalQty=0;
		foreach($PatientMedicine as $PtMedicine){ 
			if($PtMedicine['barcode_applicable']=='Y'){
				$barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($PtMedicine['id']);
				foreach($barcodeDetail as $barcode){
					$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>1,'barcode'=>$barcode['barcode']);
					$orderArray[]=array_merge($orderArr1, $orderArr2);
				}				
			}else{
				$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>$PtMedicine['qty'],'barcode'=>''); 
				$orderArray[]=array_merge($orderArr1, $orderArr2);
			}
			   
			if($PtMedicine['medicine_type']=='free'){
				$withGSTotal=0;
				}else{
				$withGSTotal=$PtMedicine['total_with_gst']- $disAmount;
				}
				$totalWithGST+=$withGSTotal;
				$gstRate=$PtMedicine['gst_rate'];
				$totalGST= number_format($withGSTotal-($withGSTotal*(100/(100+$gstRate))),2);
				$totalTax+=$totalGST;
				$totalQty+=$PtMedicine['qty'];
				//medicine stock update	
		         $dataStock=array("medicine_id"=>$PtMedicine['medicine_id'],"qty"=>$PtMedicine['qty'],'type'=>'booked'); 
		         $this->Medicine_model->update_medicine_stock($dataStock);
		}
			  
			  	 
			 
		if($patientDiscount['discount_percentage']>0){
			$disPercentage = $patientDiscount['discount_percentage'];
			$disAmount = $totalWithGST * ($patientDiscount['discount_percentage'] / 100);
		}elseif($patientDiscount['discount_fixed']>0){
			$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalWithGST;
			$disAmount=$patientDiscount['discount_fixed'];
		}else{
			$disAmount=0; 
		}
        	

		$walletDiscount = discountCalculation($_POST['walletHistory'], $totalWithGST, $disAmount);
		if( $walletDiscount ){
			extract($walletDiscount);
		}

		if($jsPoint = jsPointDiscount($_POST, $totalWithGST, $patientDetails)){
			extract($jsPoint);
		}

				
		$totalWithGST = $this->Order_model->number_decimal_format($totalWithGST);
		$totalTax = $this->Order_model->number_decimal_format($totalTax);
			
		$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
		$invoice['patient_id']=$patientDetails['id'];
		$invoice['branch_id']=$patientBranchID;
		$invoice['uhid']=$patientDetails['uhid'];
		$invoice['patient_name']=$patientDetails['patient'];
		$invoice['patient_location']=$patientDetails['state'];
		$invoice['patient_address']=$patientDetails['address'];
		$invoice['billing_location']=$patientDetails['address'];
		$invoice['company_initials']='JS';
		$invoice['year']=date('Y');
		$invoice['month']=date('m');
		$invoice['serial_no']=$newSerialNo;
		$invoice['payment_type']='product';
		$invoice['payment_status']='paid';
		$invoice['added_by']=$this->session->userdata('id');
		$invoice['amount_with_tax']=$totalWithGST;
		$invoice['amount_without_tax']=$totalWithGST-$totalTax;
		$invoice['discount']=$disAmount;
		$invoice['gst_amount']=$totalTax;
		$invoice['patient_type']='non_opd';
		$invoice['created']=$order_date.' '.date('H:i:s');
			//echo "<pre>"; print_r($invoice); die;
			$invoiceID = $newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($newInvoiceID>0){
			$pmParams=array('invoice_id'=>$newInvoiceID);
			$this->Discount_approval_model->product_discount_update($patient_id,$pmParams);	
			
			$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
			$orderPrice=$totalWithGST-$disAmount;
			 
			$kansoftBranchId=$branchDetail['branch_id'];			
			$order=array();
			$order['branch_id']=$patientBranchID;
			$order['patient_uhid']=$patientData['uhid'];
			$order['contact_no']=$patientData['contact_number'];
			$order['customer_name']=$patientData['patient'];
			$order['email_address']=$patientData['email_address'];
			$order['address']=$patientData['address'];
			$order['dob'] = $patientData['dob'];
			$order['state']=$patientData['state'];
			$order['district']=$patientData['city'];
			$order['tehsil']=$patientData['tehsil'];
			$order['area']=$patientData['area'];
			$order['pin_code']=$patientData['pin_code'];	
			$order['area_id']=$patientData['area_id'];
			$order['gender']=$patientData['gender'];
			$order['age']=$patientData['age'];		
			$order['discount']=$disAmount;
			$order['quantity']=$totalQty;
			$order['delivery_charges']=0.0;
			$order['order_price']=$orderPrice;
			$order['recieved_amount']=$orderPrice;
			$order['transactionid']=$transaction_id;
			$order['payment_mode']=$payment_mode;
			$order['payment_method']=$payment_method;
			$order['payment_date']=$transation_date;
			$order['warehouse_id']=$kansoftBranchId;
			$order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $orderPrice)));
			$order['order_detail']=serialize($orderArray);
			$order['order_type']='retail';
			$order['patient_type']=$patientData['patient_type'];
			$order['doctor_id']=$doctorID;
			$order['added_by'] = $loginUserID;
			$order['group_id'] = $UserGroupID;
            $order['created_at']=$order_date.' '.date('H:i:s');
            $order['patient_admit_type']=$patientDetails['type']; 
			$order['remark'] = $payment_remark;
			$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;
			if(isset($_POST['payment'])) {
				$order['payment'] = json_encode($_POST['payment']);
			}
			//print_r($order); die;
			$orderParams = $order;
			$orderId = $this->Order_model->add_retail_order($order);
			if ($orderId && $payment_method == 'PayU' && !empty($transaction_id)) {
                
				$this->Invoice_payu_payment_logs_model->attach_order_id(
					$patientDetails['uhid'],				
					$patientDetails['id'],
					'patient',
					$orderId
				);
								
			}
			if($orderId>0){
				//$PatientPayment=array('uhid'=>$patientData['uhid'],'patient_id'=>$patient_id,'title'=>'Product Bill Payment','price'=>$orderPrice,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>$patientDetails['type'],'remark'=>$payment_remark);
				//$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
				
				$invParams=array('order_id'=>$orderId);
				$this->Patient_invoices_model->update_invoice($newInvoiceID,$invParams);
				$orderProductArr=array();
				foreach($PatientMedicine as $order){
				 $ordParam=array('patient_id'=>$patient_id,'product_id'=>$order['product_id'],'invoice_id'=>$newInvoiceID,'order_id'=>$orderId);
                 $this->Medicine_model->update_pateitn_medicine_order($ordParam);	
                
				   if($order['barcode_applicable']=='Y'){
					 $barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($order['id']);
					 foreach($barcodeDetail as $barcode){
					  $discount=($order['price_with_gst'] * $disPercentage) / 100;
				      $totalPrice=$order['price_with_gst'] - $discount;
				      if($order['medicine_type']=='free'){
 			           $productDiscount = $order['price_with_gst'];
					   $ProductPrice = 0;
					  }else{
					   $productDiscount= $discount;
					   $ProductPrice= $totalPrice;
					  }
				      $totalGST=  number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2); 
					  $medicineId = $order['medicine_id'];

					// Default values if not provided
					$expiry = isset($expiry_date[$medicineId][0]) ? $expiry_date[$medicineId][0] : '';
					$batch = isset($batch_no[$medicineId][0]) ? $batch_no[$medicineId][0] : '';
   
					 if (empty($expiry) || $expiry == '30-11--0001') {
						$expiry = null; // Save as NULL
					} 
					 $orderProductArr2=array('order_id'=>$orderId,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>$barcode['barcode'],'unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=>$totalGST,'expiry_date'=>$expiry,'batch_no'=>$batch);
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }				
				   }else{
					 for($i=1;$i<=$order['qty'];$i++){
                      $discount=($order['price_with_gst'] * $disPercentage) / 100;
				      $totalPrice=$order['price_with_gst'] - $discount;
				      if($order['medicine_type']=='free'){
 			           $productDiscount = $order['price_with_gst'];
					   $ProductPrice = 0;
					  }else{
					   $productDiscount=$discount;
					   $ProductPrice=$totalPrice;
					  }
					  $totalGST= number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2);
					  $medicineId = $order['medicine_id'];

						// Default values if not provided 
					  $expiry = isset($expiry_date[$medicineId][0]) ? $expiry_date[$medicineId][0] : '';
					  $batch = isset($batch_no[$medicineId][0]) ? $batch_no[$medicineId][0] : '';
					  if (empty($expiry) || $expiry == '30-11--0001') {
						$expiry = null; // Save as NULL
					  } 
					 $orderProductArr2=array('order_id'=>$orderId,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=> $totalGST,'expiry_date'=>$expiry,'batch_no'=>$batch); 
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }
				   }
			   
			
				}

				$this->load->library('NetsuiteService');
				$netsuiteLogId = $this->netsuiteservice->invoiceCreation(['order' => array_merge($orderParams, ['order_id' => $orderId ]), 
										'PatientService' => $productArray, 'invoice' => $invoice, 'slug' => 'product', 'sync' => 0 ] );

				if(count($productArray)>0){
				 $this->Order_model->add_order_product($productArray);
				}  
               if($patientDetails['type']=='ipd'){ $patienType='I'; }else{ $patienType='D'; }
				$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $patientData['contact_number'],		
				"PatientId" => $patientData['uhid'],
				"Customer_FName" => $patientData['patient'],
				"Address" => $patientData['address'],
				"AREA_ID" => $patientData['area_id'],
				"Gender" => $patientData['gender']=="Male" ? 'M' : 'F',			
				"DISCOUNT" => $disAmount,
				"DELIVERY_CHARGES" => 0.0,			
				"ORDER_PRICE" => $orderPrice,
				"ORDER_DATE" => $order_date,
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $orderPrice)),
				"orderProducts" => $orderArray,			   
				);		
				
				
				
				__payByWallet(array_merge($_POST, [
					"order_id" => $orderId,
					"invoice_id" => $newInvoiceID,
					"patient_uhid" => $patientDetails["uhid"]
				]));

				if($_POST['arogyaToken']){
					$slugType = 'product';
					if( in_array(_allSession('group_id'), [8, 13]) && in_array($_POST['recieved_amount'], [300, 500]) ){
						$slugType = "service";
					}
					__arogyaCoinsTxn(array_merge($_POST, [
						"order_id"     => $orderId,
						"patient_uhid" => $patientDetails["uhid"],
						'slug_type'    => 'product',
						'totalAmount' => $orderPrice
					]));
				}
				if(WAREHOUSE==1){
				$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);	
				}else{
                $getRetail = $this->Warehouse_api_model->pushretailorder($pushOrder);
				}
                //print_r($getRetail);
                $pushOrderData=json_encode($pushOrder);		
				if($getRetail->status==1){
					
				 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>'delivered');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);

				 $this->netsuiteservice->invoiceCreation(['order' => array_merge($orderParams, ['order_id' => $orderId ]), 
										'PatientService' => $productArray, 'invoice' => $invoice, 'slug' => 'products', 'sync' => 1, 'netsuiteLogId' => $netSuiteLogId ] );
				}else{
                 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus); 
				}	
				
				

				if($patientDetails['branch_sms']!='off'){
			    //Patient invoice msm with pdf link Start	
				 if($patientDetails['patient_panel'] != 'TPA' && $patientDetails['patient_panel'] != 'TPA (Private Insurance)') { 
					$orderid=base64_encode($orderId);
					$invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
					$sender = 'SHUDHI';
					$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
					//$message="Your invoice for treatment at Shuddhi HIIMS hospital is ready & the amount is $orderPrice. You can view it here $shortLink Thanks Team Shuddhi HIIMS";
					$message="Your treatment invoice has been generated. Amount payable: $orderPrice Access your invoice: $shortLink Jeena Sikho HiiMS";
                    $mobile = $patientData['contact_number'];
					//$tempId=1007155792736449505;
					$tempId=1777178652279759094;
					@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					// Patient invoice sms end
				 }
				}
			    redirect('clinic/orders/invoice/'.$orderId); 
				}	
			}	
	   
	}
	
		 /**
     * print patient free product bill
	 * @param $export_type - PDF type 
     */
	function print_patient_free_product_bill($patient_id=-1){ 
	        $branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
		    $UserGroupID=$this->session->userdata('group_id');
		    $patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
			$doctorID=$patientData['doctor_id'];
	        $PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id);
			if(empty($PatientMedicine)){
				die('invoice already added');	
			}
	     	
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);			
			 $orderArr1=array();
			 $totalQty='';
			 $totalPrice='';
			 foreach($PatientMedicine as $PtMedicine){ 
			  if($PtMedicine['barcode_applicable']=='Y'){
			    $barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($PtMedicine['id']);
			     foreach($barcodeDetail as $barcode){
				 $orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>1,'barcode'=>$barcode['barcode']);
				 $orderArray[]=array_merge($orderArr1, $orderArr2);
				 }				
			   }else{
				$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>$PtMedicine['qty'],'barcode'=>''); 
                $orderArray[]=array_merge($orderArr1, $orderArr2);
			   }
			  $totalQty+=$PtMedicine['qty'];
			  $totalPrice+=$PtMedicine['total_with_gst'];
			  $gstPrice+=$PtMedicine['gst_price'];
			  //medicine stock update	
		       $dataStock=array("medicine_id"=>$PtMedicine['medicine_id'],"qty"=>$PtMedicine['qty'],'type'=>'booked'); 
		       $this->Medicine_model->update_medicine_stock($dataStock);
		     }
			$totalPrice = $this->Order_model->number_decimal_format($totalPrice); 
			$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			$kansoftBranchId=$branchDetail['branch_id'];
			$order=array();
			$order['branch_id']=$branchDetail['id'];
			$order['patient_uhid']=$patientData['uhid'];
			$order['contact_no']=$patientData['contact_number'];
			$order['customer_name']=$patientData['patient'];
			$order['email_address']=$patientData['email_address'];
			$order['address']=$patientData['address'];
			$order['area_id']=$patientData['area_id'];
			$order['gender']=$patientData['gender'];
			$order['age']=$patientData['age'];		
			$order['discount']=$totalPrice;
			$order['delivery_charges']=0;
			$order['order_price']=0;
			$order['recieved_amount']=0;
			$order['warehouse_id']=$kansoftBranchId;
			$order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => 0)));
			$order['order_detail']=serialize($orderArray);
			$order['order_type']='retail';
			$order['patient_type']=$patientData['patient_type'];
			$order['doctor_id']=$doctorID;
			$order['added_by'] = $loginUserID;
			$order['group_id'] = $UserGroupID;	
			$orderId = $this->Order_model->add_retail_order($order);
			if($orderId>0){
				$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['patient_id']=$patientDetails['id'];
				$invoice['branch_id']=$branchDetail['id'];
				$invoice['uhid']=$patientDetails['uhid'];
				$invoice['order_id']=$orderId;
				$invoice['patient_name']=$patientDetails['patient'];
				$invoice['patient_location']=$patientDetails['state'];
				$invoice['patient_address']=$patientDetails['address'];
				$invoice['billing_location']=$patientDetails['address'];
				$invoice['company_initials']='JS';
				$invoice['year']=date('Y');
				$invoice['month']=date('m');
				$invoice['serial_no']=$newSerialNo;
				$invoice['payment_type']='product';
				$invoice['payment_status']='paid';
				$invoice['added_by']=$this->session->userdata('id');
				$invoice['amount_with_tax']=0;
				$invoice['amount_without_tax']=0;
				$invoice['gst_amount']=0;
				$invoice['patient_type']=$patientDetails['type'];
				$invoiceID = $newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			   if($newInvoiceID){
				foreach($PatientMedicine as $order){
				 $ordParam=array('patient_id'=>$patient_id,'product_id'=>$order['product_id'],'invoice_id'=>$newInvoiceID,'order_id'=>$orderId,'discount'=>$order['total_with_gst'],'final_price'=>0);
                  $this->Medicine_model->update_pateitn_medicine_order($ordParam);				 
				}
				if($patientDetails['type']=='ipd'){ $patienType='I'; }else{ $patienType='D'; }
				$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $patientData['contact_number'],		
				"PatientId" => $patientData['uhid'],
				"Customer_FName" => $patientData['patient'],
				"Address" => $patientData['address'],
				"AREA_ID" => $patientData['area_id'],
				"Gender" => $patientData['gender']=="Male" ? 'M' : 'F',			
				"DISCOUNT" => $totalPrice,
				"DELIVERY_CHARGES" => 0,			
				"ORDER_PRICE" => 0,
				"ORDER_DATE" => date('Y-m-d'),
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => 0)),
				"orderProducts" => $orderArray,			   
				);	
				if(WAREHOUSE==1){				
				$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);	
				}else{
				$getRetail = $this->Warehouse_api_model->pushretailorder($pushOrder);
				}
                //print_r($getRetail);		
                $pushOrderData=json_encode($pushOrder);				
				if($getRetail->status==1){
					
				 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status);
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}else{
                 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0);
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus); 
				}	
				$this->session->set_flashdata('success', 'Order generated successfully');
                redirect('clinic/patient/medicine/'.$patient_id); 				
			  }
			}	
	   
	}
	
	/**
     *  discharge patient Billing invoice Details
	 * @param $id - primary key to get record
	 *
     */
	 function discharge_bill($id=-1){   
     	//update		
        if(isset($id) && $id>0){
			$data['id'] = $id;
			$data['patient'] = $this->Patient_model->get_after_discharge_patient_detail($id);	
			    $data['_view'] = 'clinic/patient/discharge_bill';
                $this->load->view('layouts/clinic/body',$data);
        } 
        
    }
	
		  /**
     *   patient shifted function 
     */
	 function patient_shifted(){
	 if(isset($_POST) && count($_POST) > 0){ 
       $userId=$this->session->userdata('id');
       $group_id=$this->session->userdata('group_id');	
       $patient_id=html_escape($this->input->post('patient_shift_id'));
	   $shifted_to=html_escape($this->input->post('patient_shifted_to'));

       $params = array(
			 'uhid' => html_escape($this->input->post('patient_shift_uhid')),
			 'patient_id' => $patient_id,
			 'shifted_to' => $shifted_to,
			 'shifted_date	' => html_escape($this->input->post('shifted_date')),
			 'remark' => html_escape($this->input->post('shifted_remark')),
			 'shifted_by' => $userId,
			 'group_id' => $group_id,
		);
		$patient_discharge=$this->Patient_model->discharge_patient($_POST);
		if($patient_discharge){
		$ShiftedID=$this->Patient_model->add_patient_shifted($params);
		if($ShiftedID>0){
		 //$Shtparams=array("type"=>$shifted_to);
		 $Shtparams=array("status"=>"inactive");
		 $this->Patient_model->update_patient($patient_id,$Shtparams);
		 $patient_shifted_id  = $this->Patient_model->shift_patient_with_type($patient_id,$shifted_to);
		 $this->session->set_flashdata('success', 'patient shifted successfully! Please fill Details');
         if($shifted_to=='ipd'){
		    redirect('clinic/patient/ipd_shift_process/'.$patient_shifted_id);
          }else{
			$patientRoom=$this->Room_model->get_patient_room($patient_id); 
             if(!empty($patientRoom)){			
			 $StatsParams=array('status'=>'inactive');
			 $this->Room_model->update_patient_room($patient_id,$StatsParams);
             $roomData=array('available'=>'cleaning');
	         $this->Beds_model->update_bed($patientRoom['bed_number'],$roomData);	
			}			
		    redirect('clinic/patient/daycare_shift_process/'.$patient_shifted_id);
		  }
		 }
		 }else{
			$this->session->set_flashdata('error', 'Patient must be discharged before shifting to daycare');
			redirect('admin/patient/details/'.$patient_id);
		}
	  }		
		 
	 }
	 
		 /**
     *  patient nursing note 
	 * @param $id - primary key to get record
	 *
     */
	function nursing_note($id=-1){ 		 	
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);	
		       $data['_view'] = 'clinic/patient/nursing_note';
               $this->load->view('layouts/clinic/body',$data);
        } 
        
    } 

    /**
	 * List Page for all Day care patirnt.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function all_daycare(){
	    $data['patient'] = $this->Patient_model->get_all_daycare_patient();	
        $data['_view'] = 'clinic/patient/all_daycare';
        $this->load->view('layouts/clinic/body',$data);
    }

    /**
	 * List Page for patirnt according to filter.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function dashboard($param){
	    $data['patient'] = $this->Patient_model->get_filter_patient($param);	
        $data['_view'] = 'clinic/patient/dashboard_index';
        $this->load->view('layouts/clinic/body',$data);
    }

    /**
	 * List Page for patirnt according to filter.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function today_discharge(){
	    $data['patient'] = $this->Patient_model->today_discharge_patient();	
        $data['_view'] = 'clinic/patient/today_discharge';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	
	 /**
	 * List Page for patirnt according to filter.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function ipd_shift_process($pid=-1){
		if(isset($pid) && $pid>0){
		 if(isset($_POST) && count($_POST) > 0){
		   $userId=$this->session->userdata('id');
		   $group_id=$this->session->userdata('group_id');	
		   //add package to patient account 
		   $params_package = array(
		         'patient_id' => $pid,
				 'package_id' => html_escape($this->input->post('package_id')),
				 'doctor_id' => html_escape($this->input->post('doctor_id')),				
				 'start_date' => html_escape($this->input->post('start_date')),
				 'end_date' => html_escape($this->input->post('end_date')),
				 'remark'=> html_escape($this->input->post('pkg_remark')),
				 'added_by' => $userId,
				 'group_id' => $group_id
			);
			if(!empty($params_package)){
			  $tomorrowDate = date("Y-m-d", strtotime('yesterday'));
			  $disParams['status']='inactive';
			  $disParams['end_date']=$tomorrowDate;
			  $this->Package_model->disable_patient_package($pid,$disParams);
			 
			 $pkgDetails=$this->Package_model->get_package($params_package['package_id']);
			    if(!empty($pkgDetails)){
				 $params_package['package_name'] = $pkgName=$pkgDetails['package'];	
				 $params_package['package_price'] = $pkgDetails['price'];
				}
				$diff = strtotime($params_package['end_date']) - strtotime($params_package['start_date']);  
				  // 1 day = 24 hours
				  // 24 * 60 * 60 = 86400 seconds
				$totalDays=abs(round($diff / 86400)+1);
				$params_package['total_days'] = $totalDays;
				
			$pkgid=$this->Package_model->add_patient_package($params_package);
			}
			//add room and bed numer to patient account 
			$params_room = array(
			     'patient_id' => $pid,	
				 'floor_id' => html_escape($this->input->post('floor_id')),
				 'room_id' => html_escape($this->input->post('room_id')),				
				 'bed_number' => html_escape($this->input->post('bed_number')),
				 'room_attendant_id' => html_escape($this->input->post('room_attendant_id')),
				 'remark' => html_escape($this->input->post('room_remark')),
				 'added_by' => $userId,
				 'group_id' => $group_id,
			);
			if(!empty($params_room)){
				$patientRoom=$this->Room_model->get_patient_room($pid);
				if(!empty($patientRoom)){
				 $StatsParams=array('status'=>'inactive');
				 $this->Room_model->update_patient_room($pid,$StatsParams);
				}
			    $roomID=$this->Room_model->add_patient_room($params_room);
				if($patientRoom['bed_number']!=$params_room['bed_number']){
				 $roomData=array('available'=>'no');
				 $this->Beds_model->update_bed($params_room['bed_number'],$roomData);
				 if(!empty($patientRoom['bed_number'])){
					$roomData=array('available'=>'cleaning');
				    $this->Beds_model->update_bed($patientRoom['bed_number'],$roomData); 
				 }
				 
				}
			}
			My_Model::edit(['id' => $pid], 'patient', ['status' => 'active' ]);	
			$patient_wifi_data = $this->Patient_model->get_wifi_patient($pid);	
			if(!empty($patient_wifi_data) && $patient_wifi_data['wifi_status'] == 'active'){
			       if(strpos(strtolower($params_package['package_name']), "general") !== false) {
                        $packagename = 'HIIMS-General N';
                    }elseif (strpos(strtolower($params_package['package_name']), "semi") !== false){
                        $packagename = 'HIIMS-Standard N';
                    }else{
                        $packagename = 'HIIMS-Premium N';
                    }
			    
			       $password=substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789'), 0, 6);
					$user_data = array(
						'username' => $patient_wifi_data['uhid'],
						'packagename' => $packagename,
						'name' => $patient_wifi_data['patient'] ?? '',
						'password' => $password, // Consider generating secure password
						'email' => $patient_wifi_data['email'] ?? '',
						'address1' => $patient_wifi_data['address'] ?? '',
						'city' => $patient_wifi_data['city'] ?? '',
						'country' => $patient_wifi_data['country'] ?? '',
						'state' => $patient_wifi_data['state'] ?? '',
						'phone' => $patient_wifi_data['contact_number'] ?? '',
						'zip' => $patient_wifi_data['pin_code'] ?? '',
						'usertype' => 'user'
					);
					
					// Create user in wifi system
					$api_response = $this->wifi_user_api->create_user($pid, $user_data);
					
			   }
			redirect('clinic/patient/index');
		  }
	    $data['patient']=$this->Patient_model->get_patient($pid);
	    $data['_view'] = 'clinic/patient/ipd_Shift_process';
        $this->load->view('layouts/clinic/body',$data);
		}
    }
	
	 /**
	 * List Page for patirnt according to filter.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function daycare_shift_process($pid=-1){
		if(isset($pid) && $pid>0){
		if(isset($_POST) && count($_POST) > 0){
		   $userId=$this->session->userdata('id');
		   $group_id=$this->session->userdata('group_id');	
		   //old package deactivated from patient account 
		   $tomorrowDate = date("Y-m-d", strtotime('yesterday'));
			 $disParams['status']='inactive';
			 $disParams['end_date']=$tomorrowDate;
			 $this->Package_model->disable_patient_package($pid,$disParams);
		   //add package to patient account 
		   $params_package = array(
		         'patient_id' => $pid,
				 'package_id' => html_escape($this->input->post('package_id')),
				 'doctor_id' => html_escape($this->input->post('doctor_id')),				
				 'start_date' => html_escape($this->input->post('start_date')),
				 'end_date' => html_escape($this->input->post('end_date')),
				 'remark'=> html_escape($this->input->post('pkg_remark')),
				 'added_by' => $userId,
				 'group_id' => $group_id
			);
			if(!empty($params_package)){
			 $pkgDetails=$this->Package_model->get_package($params_package['package_id']);
			    if(!empty($pkgDetails)){
				 $params_package['package_name'] = $pkgName=$pkgDetails['package'];	
				 $params_package['package_price'] = $pkgDetails['price'];
				}
				$diff = strtotime($params_package['end_date']) - strtotime($params_package['start_date']);  
				  // 1 day = 24 hours
				  // 24 * 60 * 60 = 86400 seconds
				$totalDays=abs(round($diff / 86400)+1);
				$params_package['total_days'] = $totalDays;
				
			$pkgid=$this->Package_model->add_patient_package($params_package);
			My_Model::edit(['id' => $pid], 'patient', ['status' => 'active' ]);
			}
				
			  redirect('clinic/patient/daycare');
		  }	
	    $data['patient']=$this->Patient_model->get_patient($pid);
        $data['_view'] = 'clinic/patient/daycare_Shift_process';
        $this->load->view('layouts/clinic/body',$data);
		}
    }
	
		/**
     *  patient payment edit
	 * @param $id - primary key to get record
	 *
     */
	 function edit_patient_payment($pid=-1,$paymentID=-1){   
      $params = array(
			 'price' => html_escape($this->input->post('price')),
			 'mode' => html_escape($this->input->post('payment_mode')),
			 'payment_method' => html_escape($this->input->post('payment_method')),
			 'transaction_id' => html_escape($this->input->post('transaction_id')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['pid'] = $pid;
		//update		
        if(isset($pid) && $pid>0){
			$data['patient_payment'] = $this->Payment_model->get_patient_payment_byid($paymentID);
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
                $branchId=$this->session->userdata('login_branch');					
			    $updateStatus=$this->Payment_model->update_patient_payment($paymentID,$params);
				if($updateStatus){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $price=$params['price'];
				 $paymentMode=$params['mode'];
				 $paymentMethod=$params['payment_method'];
				 $transactionId=$params['transaction_id'];
				 $uhid=$data['patient_payment']['uhid'];	 
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been updated payment for patient id:-$pid and payment id:- </b>$paymentID</b> and price:-<b>{$price}</b> and payment mode:-<b>{$paymentMode}</b> and mathod:- <b>{$paymentMethod}</b> and transation id:- {$transactionId} and created on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient payment updated','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Patient payment changed successfully');
                redirect('clinic/patient/bill/'.$pid);
            }else{
                $data['_view'] = 'clinic/patient/edit_patient_payment';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	    /**
	 * LAMA patirnt page.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function lama($pid=-1){ 
		 $params = array(
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['patient']=$this->Patient_model->get_patient($pid);
		//update		
        if(isset($pid) && $pid>0){
		  if(isset($_POST) && count($_POST) > 0){ 
                $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
                $branchId=$this->session->userdata('branch_id');
				$params['patient_id'] = $pid;
				$params['uhid'] = $data['patient']['uhid'];
                $params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;	
				 
			    $lamaID=$this->Patient_model->add_patient_lama($params);
				if($lamaID){
				 $disParams = array(
						 'patient_id' => $pid,
						 'remark' => 'LAMA',
						 'discharged_by' => $loginUserID,
						 'group_id' => $UserGroupID,
						 'discharge_date' => date('Y-m-d'),
					);
		        $this->Patient_model->add_patient_discharge($disParams);
		 
				$paramsLama['status'] = 'inactive';
				$this->Patient_model->update_patient($pid,$paramsLama);
				$this->Room_model->update_patient_room($pid,$paramsLama);
				$this->Package_model->disable_patient_package($pid,$paramsLama);
				$patientRoom=$this->Room_model->get_patient_room($pid);
				if(!empty($patientRoom['bed_number'])){
				 $roomData=array('available'=>'cleaning');
				 $this->Beds_model->update_bed($patientRoom['bed_number'],$roomData);
				}
				//wifi deactivate
			   $patient_wifi_data = $this->Patient_model->get_wifi_patient($pid);	
			     if(!empty($patient_wifi_data) && $patient_wifi_data['wifi_status'] == 'active'){
			      	$user_data = array(
						'username' => $patient_wifi_data['uhid'],
						'status' => 'DeActive'
					);
				// Create user in wifi system
				$api_response = $this->wifi_user_api->change_status($pid, $user_data);
			    }
			//wifi deactivate
				$patientRegArr = $this->Registration_model->get_patient_registration($data['patient']['patient_id']);			
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientName=$patientRegArr['patient'];
				 $uhid=$patientRegArr['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been added LAMA for patient IPD ID:-$pid and patient name:- </b>$patientName and created on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient LAMA Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Added Patient Lama successfully');
                redirect('clinic/patient/index/'); 
				
		  }else{
            $data['_view'] = 'clinic/patient/patient_lama';
            $this->load->view('layouts/clinic/body',$data);
          }			
		}		  
    }
	
	
	/**
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
	 function add_open_medcine($id=-1){   
      $params = array(			
			 'medicine_id' => html_escape($this->input->post('open_medicine_id')),
			 'qty' => html_escape($this->input->post('open_medicine_qty')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'dosage' => html_escape($this->input->post('open_medicine_dosage')),
			 'frequency' => html_escape($this->input->post('open_medicine_frequency')),
			 'days' => html_escape($this->input->post('open_medicine_days')),
			 'remark' => html_escape($this->input->post('open_medicine_remark')),
		);
		$data['id'] = $id;
	  
		//update		
        if(isset($id) && $id>0){
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
                if($params['medicine_id']>0){
				$patient=$this->Patient_model->get_patient($id);
                $medicine=$this->Medicine_model->get_open_medicine_byid($params['medicine_id']);
				$params ['medicine_id'] = $medicine['medicine_id'];
				$params ['medicine_name'] = $medicine['name'];
				$params ['product_id'] = $medicine['product_id'];
				$params ['patient_id'] = $id;
				$params ['patient_type'] = $patient['type'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    }
				$medicineID=$this->Medicine_model->add_open_patient_medicine($params);
				if($medicineID){
				  $dataStock=array("open_medicine_id"=>$medicine['id'],"qty"=>$params['qty']);
				  $this->Medicine_model->update_opent_medicine_stock($dataStock);	
				  $this->session->set_flashdata('success', 'Open Medicine Added to patient successfully');
                  redirect('clinic/patient/medicine/'.$id);
                  }else{
				  $this->session->set_flashdata('error', 'Open Medicine Failed Add to patient');
                  redirect('clinic/patient/medicine/'.$id);
				 }
			}
        } 
        
    }

function pharmacist_open_medicine_update(){
	  $patient_oen_medicine_id =html_escape($this->input->post('patient_medicine_id'));
	 
	  $patientMedicineDetail=$this->Medicine_model->get_patient_open_medicine($patient_oen_medicine_id);
	  $params = array('status' => html_escape($this->input->post('medStatus')));
	  $this->Patient_model->pharmacist_open_medicine_update($patient_oen_medicine_id,$params);
	  $this->session->set_flashdata('success', 'Patient Open Free Medicine Status Updated successfully');
	  redirect('clinic/patient/medicine/'.$patientMedicineDetail['patient_id']);		
	}	
	
	
		/**
     *  patient Medicine update
	 * @param $id - primary key to get record
	 *
     */
	function open_free_medicine_edit($id=-1){ 
	   $params = array(
			 'medicine_id' => html_escape($this->input->post('open_medicine_id')),
			 'qty' => html_escape($this->input->post('qty')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'dosage' => html_escape($this->input->post('dosage')),
			 'frequency' => html_escape($this->input->post('frequency')),
			 'days' => html_escape($this->input->post('days')),
			
		);
		
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$getMedicine=$this->Medicine_model->get_patient_open_medicine($id);  
		    if(isset($_POST) && count($_POST) > 0){
				if($getMedicine['id']!=$params['medicine_id']){  
				   $revertStock=array("open_medicine_id"=>$getMedicine['medicine_id'],"qty"=>$getMedicine['qty']);
				   $status=$this->Medicine_model->revert_update_opent_medicine_stock($revertStock);
				   if($status){	
				   $dataStock=array("open_medicine_id"=>$params['medicine_id'],"qty"=>$params['qty']);
				   $this->Medicine_model->update_opent_medicine_stock($dataStock);
				   
				   $getNewMedicine=$this->Medicine_model->get_open_medicine($params['medicine_id']); 
				   $params['medicine_name']=$getNewMedicine['name'];
				   }
				}
				if($getMedicine['id']==$params['medicine_id'] && $getMedicine['quantity']!=$params['qty']){ 
				   $revertStock=array("open_medicine_id"=>$getMedicine['medicine_id'],"qty"=>$getMedicine['qty']);
				   $status=$this->Medicine_model->revert_update_opent_medicine_stock($revertStock);
				   if($status){	
				   $dataStock=array("open_medicine_id"=>$params['medicine_id'],"qty"=>$params['qty']);
				   $this->Medicine_model->update_opent_medicine_stock($dataStock);
				   }	
				}
				$medDetails=$this->Medicine_model->get_open_medicine_byid($params['medicine_id']);
				if($medDetails){
					$params['medicine_id']=$medDetails['medicine_id'];
					$params['product_id']=$medDetails['product_id'];
					$params['medicine_name']=$medDetails['name'];
				   $therapyStatus=$this->Medicine_model->update_patient_open_medicine($id,$params);
				 if($therapyStatus){
					 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
					 redirect('clinic/patient/medicine/'.$getMedicine['patient_id']);	 
					}
				}
			
		   }else{
			 $data['medicine']=$getMedicine;  
             $data['_view'] = 'clinic/patient/open_medicine_form';
             $this->load->view('layouts/clinic/body',$data);
            }
		 }			
        
	}
	
	
		/**
     *  patient Medicine update
	 * @param $id - primary key to get record
	 *
     */
	function open_free_medicine_delete($id=-1){ 
	  if(isset($id) && $id>0){
			$getMedicine=$this->Medicine_model->get_patient_open_medicine($id);  
		   	   if($getMedicine['qty']>0){ 
				   $this->session->set_userdata('patient_id', $getMedicine['patient_id']);
				   $revertStock=array("open_medicine_id"=>$getMedicine['medicine_id'],"qty"=>$getMedicine['qty']);
				   $status=$this->Medicine_model->revert_update_opent_medicine_stock($revertStock);
				   if($status){	
				   $this->Medicine_model->patient_opent_medicine_delete($id);
				   $patient_id = $this->session->userdata('patient_id');
				   $this->session->set_flashdata('success', 'Patient Medicine Removed successfully');
			       redirect('clinic/patient/medicine/'.$patient_id);
				   }	
				}
		 }else{
          echo "Invalid Medicine";
		 }			 
        
	}
	
			    /**
	 * Download Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function download($patientID){		
        $data['patient_id'] = $patientID;	
        $data['_view'] = 'clinic/patient/download';
        $this->load->view('layouts/clinic/body',$data);
    }
	
		/**
     * CGHS form 1 Details
	 *
     */
	function patientcghs($id){	
	    ini_set('max_execution_time', 0); 
        ini_set('memory_limit','2048M'); 
         $branchId=$this->session->userdata('login_branch'); 
        $getCurrentBranch=$this->Branch_model->get_branch($branchId);
		$patientcghs=$this->Patient_model->get_cghs_patient_details($id);
		$counttherapy = $this->Patient_model->count_patient_therapy($id);
		$d = $this->Diagnosis_model->get_diagnosis($patientcghs['diagnosis']);
		$therapyPlainer = $this->Therapy_model->get_therapy_prescription_detail($patientcghs['id'],$patientcghs['uhid']);
		// get the HTML
		ob_start();
		include(APPPATH.'views/clinic/patient/patientcghs1.php');	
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
	
		/**
     * CGHS form 2  Details
	 *
     */
	function patientcghs2($id){	
	    ini_set('max_execution_time', 0); 
        ini_set('memory_limit','2048M');  
         $branchId=$this->session->userdata('login_branch'); 
        $getCurrentBranch=$this->Branch_model->get_branch($branchId);
		$patientcghs=$this->Patient_model->get_cghs_patient_details($id);
		$counttherapy = $this->Patient_model->count_patient_therapy($id);
	// print_r($counttherapy);
	// die;
		// get the HTML
		ob_start();
		include(APPPATH.'views/clinic/patient/patientcghs2.php');	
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
	
	
	
		function patient_invoive_bill_summary($patient_id){
		     $branchId=$this->session->userdata('login_branch'); 
        $getCurrentBranch=$this->Branch_model->get_branch($branchId);
			 $appointment = $this->Patient_model->get_patient($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 $invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
			 if(!empty($invoiceArray)){
				 $billArry['patient_id']=$appointment['id'];
				 				 $billArry['type']=$appointment['type'];

				 $billArry['invoiceDetail']=$invoiceArray;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $invoiceSum = array_column($invoiceArray, 'amount_with_tax');
                 $invoiceTotalAmount=array_sum($invoiceSum);
				 $TotalAmountInWord=$this->Order_model->convert_number_to_word($invoiceTotalAmount);
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/patient/print_patient_bill_summary.php');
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
			 }else{
			echo "No Rrcord Found";	 
			 }
			 
	}
	
		function patient_invoice_report($patient_id){
		     $branchId=$this->session->userdata('login_branch'); 
             $getCurrentBranch=$this->Branch_model->get_branch($branchId);
			 $appointment = $this->Patient_model->get_patient($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 $invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
			 $billArry=array();
			 $therapyArry=array();
			 $productArray=array();
			 $invArry=array();
			 $finalServiceDiscount=0;
			 $finalProductDiscount=0;
			 foreach($invoiceArray as $invoice){
				 if($invoice['payment_type']=='product'){
					$productArray2=$this->Patient_invoices_model->get_invoice_with_product($invoice['id']);
					$productDiscount=$this->Discount_approval_model->get_patient_invoice_product_discount($invoice['id']);
					if($productDiscount['discount_percentage']!='' || $productDiscount['discount_fixed']!='') {
					   if($productDiscount['discount_percentage']!=''){
					    $totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
					    $finalProductDiscount+=round($totalDiscount, 2);
					  }
                       if($productDiscount['discount_fixed']!='') {  
					     $finalProductDiscount+=$productDiscount['discount_fixed'];
					   }
					 }else{
                     $finalProductDiscount=0;
					 }
					//$billArry['productDiscount']=$productDiscount;
					$productFinalArry[]=array_merge($productArray, $productArray2);
				 }
				  if($invoice['payment_type']=='service'){
					  if($patientDetail['patient_type']=='NORMAL'){
                        $therapyArry2=$this->Therapy_model->get_patient_service_by_invoice_id($invoice['id']); 
					  }else{						  
					   $therapyArry2=$this->Therapy_model->get_patient_therapy_by_invoice_id($invoice['id']);
					  }
					$serviceDiscount=$this->Discount_approval_model->get_patient_invoice_service_discount($invoice['id']);
					if($serviceDiscount['discount_percentage']!='' || $serviceDiscount['discount_fixed']!='') {
					   if($serviceDiscount['discount_percentage']!=''){
					    $totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
					    $finalServiceDiscount+=round($totalDiscount, 2);
					  }
                       if($serviceDiscount['discount_fixed']!='') {  
					     $finalServiceDiscount+=$serviceDiscount['discount_fixed'];
					   }
					 }else{
                     $finalServiceDiscount=0;
					 }
					//$billArry['serviceDiscount']=$serviceDiscount;
					$therapyFinalArry[]=array_merge($therapyArry, $therapyArry2);
					
				 }
				 if($invoice['payment_type']=='consultation'){
					$invoiceFinalArry[]=array_merge($invArry, $invoice);
				 }
			 }
			 if(!empty($invoiceArray)){
				 $billArry['patient_id']=$appointment['id'];
				 $billArry['type']=$appointment['type'];

				 $billArry['therapyDetail']=$therapyFinalArry;
				 $billArry['productDetail']=$productFinalArry;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $billArry['invoiceDetail']=$invoiceFinalArry;
				 $billArry['branchDetail']=$branchDetail;
				 $billArry['invoiceDetail']=$invoiceFinalArry;
				 $billArry['serviceDiscount']=$finalServiceDiscount;
				 $billArry['productDiscount']=$finalProductDiscount;
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/patient/print_patient_invoice_report.php');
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
			 }else{
			echo "No Rrcord Found";	 
			 }
			 
	}
	
	
	function daily_basis_summary_report($patient_id){
             $branchId=$this->session->userdata('login_branch'); 
             $getCurrentBranch=$this->Branch_model->get_branch($branchId);
			 $appointment = $this->Patient_model->get_patient($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 $invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
			 $billArry=array();
			 $therapyArry=array();
			 $productArray=array();
			 $invArry=array();
			 $finalServiceDiscount=0;
			 $finalProductDiscount=0;
			 foreach($invoiceArray as $key=>$invoice){
				 if($invoice['payment_type']=='product'){
					$productArray2=$this->Patient_invoices_model->get_invoice_with_product($invoice['id']);
					$productDiscount=$this->Discount_approval_model->get_patient_invoice_product_discount($invoice['id']);
					if($productDiscount['discount_percentage']!='' || $productDiscount['discount_fixed']!='') {
					   if($productDiscount['discount_percentage']!=''){
					    $totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
					    $finalProductDiscount+=round($totalDiscount, 2);
					  }
                       if($productDiscount['discount_fixed']!='') {  
					     $finalProductDiscount+=$productDiscount['discount_fixed'];
					   }
					 }else{
                     $finalProductDiscount=0;
					 }
					//$billArry['productDiscount']=$productDiscount;
					$productArray2[0]['invoice_date']=$invoice['created'];
					$productFinalArry[]=array_merge($productArray, $productArray2);
				 }
				  if($invoice['payment_type']=='service'){
					 if($patientDetail['patient_type']=='NORMAL'){
                        $therapyArry2=$this->Therapy_model->get_patient_service_by_invoice_id($invoice['id']); 
					  }else{						  
					   $therapyArry2=$this->Therapy_model->get_patient_therapy_by_invoice_id($invoice['id']);
					  }
					$serviceDiscount=$this->Discount_approval_model->get_patient_invoice_service_discount($invoice['id']);
					if($serviceDiscount['discount_percentage']!='' || $serviceDiscount['discount_fixed']!='') {
					   if($serviceDiscount['discount_percentage']!=''){
					    $totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
					    $finalServiceDiscount+=round($totalDiscount, 2);
					  }
                       if($serviceDiscount['discount_fixed']!='') {  
					     $finalServiceDiscount+=$serviceDiscount['discount_fixed'];
					   }
					 }else{
                     $finalServiceDiscount=0;
					 }
					//$billArry['serviceDiscount']=$serviceDiscount;
					//$therapyArry2[1]['invoice_date']=$invoice['created'];
					$therapyFinalArry[]=array_merge($therapyArry, $therapyArry2);
				 }
				  if($invoice['payment_type']=='consultation'){
					$invoiceFinalArry[]=array_merge($invArry, $invoice);
				 }
				 
			 }
			 if(!empty($invoiceArray)){
				 $billArry['patient_id']=$appointment['id'];
				 $billArry['type']=$appointment['type'];

				 $billArry['therapyDetail']=$therapyFinalArry;
				 $billArry['productDetail']=$productFinalArry;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $billArry['invoiceDetail']=$invoiceFinalArry;
				 $billArry['serviceDiscount']=$finalServiceDiscount;
				 $billArry['productDiscount']=$finalProductDiscount;
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/patient/daily_basis_summary_report.php');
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
			 }else{
			echo "No Rrcord Found";	 
			 }
			 
	}
	
	
	function patient_item_summary_report($patient_id){
	    $branchId=$this->session->userdata('login_branch'); 
        $getCurrentBranch=$this->Branch_model->get_branch($branchId);
			 $appointment = $this->Patient_model->get_patient($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 //$invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
			 if($appointment){
			  $type=$appointment['type'];
			  $billArry=array();
			  $finalServiceDiscount=0;
			  $finalProductDiscount=0;
			  if($appointment['patient_panel']=='NORMAL'){
				 $therapyFinalArry=$this->Patient_invoices_model->get_patient_service_bill_summary_list($patient_id,$type);
				  }else{						 
				 $therapyFinalArry=$this->Patient_invoices_model->get_patient_therapy_bill_summary_list($patient_id,$type);
				  }
				if(!empty($therapyFinalArry)){  
				 $getServiceDiscount=$this->Discount_approval_model->get_patient_service_approved_all_discount($patient_id,$type);
				 if(!empty($getServiceDiscount)){
                  foreach($getServiceDiscount as $serviceDiscount){                
				      if($serviceDiscount['discount_percentage']!=''){
					     $totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
					     $finalServiceDiscount+=round($totalDiscount, 2);
					    }
                       if($serviceDiscount['discount_fixed']!='') {  
					     $finalServiceDiscount+=$serviceDiscount['discount_fixed'];
					   }
					 
				  }
				 }
				}
				
				   $productFinalArry=$this->Patient_invoices_model->get_patient_bill_product_list($patient_id,$type);
				   if(!empty($productFinalArry)){
					$getProductDiscount=$this->Discount_approval_model->get_patient_product_approved_all_discount($patient_id,$type);
					if(!empty($getProductDiscount)){
					  foreach($getProductDiscount as $productDiscount){  
					    if($productDiscount['discount_percentage']!=''){
					     $totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
					     $finalProductDiscount+=round($totalDiscount, 2);
					     }
                        if($productDiscount['discount_fixed']!='') {  
					     $finalProductDiscount+=$productDiscount['discount_fixed'];
					    }
					   }
					 }
			      }
				if(!empty($therapyFinalArry) || !empty($productFinalArry)){	 
				 $invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
				 $dischargeArray=$this->Patient_model->getPatientDischargedetails($patient_id,$appointment['uhid']);
                 $billArry['discharge_date']=$dischargeArray['discharge_date'];
                 $billArry['total_inovice']=count($invoiceArray);
				 $billArry['patient_id']=$appointment['id'];
				 $billArry['type']=$appointment['type'];
                 $billArry['patient_panel']=$appointment['patient_panel'];
				 $billArry['therapyDetail']=$therapyFinalArry;
				 //$billArry['productDetail']=$productFinalArry;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $billArry['serviceDiscount']=$finalServiceDiscount;
				 $billArry['productDiscount']=$finalProductDiscount;
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/patient/print_patient_item-summary_report.php');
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
                 }else{
			    echo "No Rrcord Found";	 
			    }				
			 }else{
			  echo "No Rrcord Found";	 
			 }
			 
	}
	
	/**
     *  patient Service Therapy
	 * @param $id - primary key to get record
	 *
     */
	 function service_therapy($id=-1){   
	 $totalTherapy = html_escape($this->input->post('total_therapy'));
      $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'service_category' => 'SERVICE',
			 'service_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
			 'doctor_remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//print_r($params); die;	
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
				$params['uhid'] = $data['patient']['uhid'];
				$params['branch_id'] = $data['patient']['branch_id'];
				$params['status'] = 'pending';
				$params['patient_type']=$data['patient']['type'];
				if($UserGroupID==9){
				 $params['therapist_remark'] = $params['doctor_remark'];
                 $params['service_date'] = date("Y-m-d");				 
                 $params['status'] = 'completed';
				 $params['completed_by']=$loginUserID;
				 $params['doctor_remark']='';
				}
				$therapy=$this->Therapy_model->get_service($params['service_id']);
                if(!empty($therapy)){		
                $params['product_id']=$therapy['product_id'];
				$params['service_subcategory']=$therapy['sub_category'];				
				$params['service_name']=$therapy['name'];
				$params['service_price']=$therapy['price'];
				$params['prodcode']=$therapy['prodcode'];
				$params['hsn_code']=$therapy['hsn_code'];
				}
				for($thrpy=1;$thrpy<=$totalTherapy;$thrpy++){
			     $therapyID=$this->Patient_model->add_patient_service($params);
				  if($therapyID && $params['status']=='completed'){
					  $configArr = $this->Configuration_model->get_configuration();
                      if($configArr['sms']=='on'){
						  $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($id,$therapyID);
						  //$thpID=base64_encode($therapyID); 	
						  //$feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$thpID;
						  //$sender = 'HIIMSH';
						  //$shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);	
						  //$patient_name=$getDetails['patient_name'];
						  //$therapy_name=$getDetails['service_name'];
						  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
						  //$mobile = $getDetails['contact_number'];
						  //$tempId=1007493030384117193;
						  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender); 
					   }
				    }
				}
				if($therapyID){			 
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $therapyName=$therapy['medicine_name'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$therapyName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'therapy added to patient successfully');
                redirect('clinic/patient/service_therapy/'.$id);
            }else{
                $data['_view'] = 'clinic/patient/service_therapy';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	/**
     *  patient Therapy update
	 * @param $id - primary key to get record
	 *
     */
	function service_therapy_update(){ 
	   $params = array(
			 'status' => html_escape($this->input->post('status')),
			 'therapist_remark' => html_escape($this->input->post('therapist_remark')),
			 'service_date' => html_escape($this->input->post('therapy_date')),
		);
		$patient_id=html_escape($this->input->post('patient_id'));
		$id=html_escape($this->input->post('cpmpleted_therapy_id'));
			
		if(isset($_POST) && count($_POST) > 0){ 
			  $updStatus=$this->Patient_model->update_patient_service($id,$params);
			if($updStatus && $params['status']=='completed'){
			    $configArr = $this->Configuration_model->get_configuration();
                if($configArr['sms']=='on'){	
				  $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($patient_id,$id);
				  // $therapyID=base64_encode($id); 	
				  // $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				  // $sender = 'HIIMSH';
				  // $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);	
				  // $patient_name=$getDetails['patient_name'];
				  // $therapy_name=$getDetails['service_name'];
				  // $message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  // $mobile = $getDetails['contact_number'];
				  // $tempId=1007493030384117193;
				  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				}
		    }	 
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('clinic/patient/service_therapy/'.$patient_id);
		}
        
	}
	
	/**
     *  patient Therapy Edit and update
	 * @param $id - primary key to get record
	 *
     */
	function service_therapy_edit($id=-1){ 
	   $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'service_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
			
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['therapy']=$this->Therapy_model->get_patient_service_byid($id);
            if(isset($_POST) && count($_POST) > 0){
			 $params['product_id']=$therapy['product_id'];	
			 $params['service_name']=$therapy['name'];
             $params['service_price']=$therapy['price'];
             $params['prodcode']=$therapy['prodcode'];	
             $params['hsn_code']=$therapy['hsn_code']; 
			 $therapyStatus=$this->Patient_model->update_patient_service($id,$params);
			 if($therapyStatus){
					 //Admin logs start
					 $data['patient'] = $this->Patient_model->get_patient_details($data['therapy']['patient_id']);
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$data['patient']['id'];
					 $patientName=$data['patient']['patient'];
					 $branchId=$data['patient']['branch_id'];
					 
					 $oldTherapyID=$data['therapy']['service_id'];
					 $oldDocID=$data['therapy']['doctor_id'];
					 $oldTherapistID=$data['therapy']['therapist_id'];
					 $oldCatID=$data['therapy']['service_subcategory'];
					
					 
					 $newTherapyID=$params['service_id'];
					 $newDocID=$params['doctor_id'];
					 $newTherapistID=$params['therapist_id'];
					 $newCatID=$params['service_subcategory'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Therapy with therapy id:-<b>{$oldTherapyID}</b> new therapy id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Therapist ID:-<b>{$oldTherapistID}</b> new Therapist ID:-<b>{$newTherapistID}</b>, Category id:-<b>{$oldCatID}</b> new Category id:-<b>{$newCatID}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Therapy Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end
					 
					}
			 $this->session->set_flashdata('success', 'Patient therapy updated successfully');
			 redirect('clinic/patient/service_therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'clinic/patient/service_therapy_form';
             $this->load->view('layouts/clinic/body',$data);
            }
		 }			
        
	}

	    /**
     * Deleting therapy
	 * @param $id - primary key to delete record
	 *
     */
    function service_therapy_delete($id=-1){
		if($id>0){
		 $therapy = $this->Therapy_model->get_patient_service_byid($id);
		  if($therapy['id']>0){
		  $delTherapy = $this->Therapy_model->patient_service_delete($id);
		  //Admin logs start
		    $patient = $this->Patient_model->get_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $therapyId=$therapy['service_id'];
			 $therapyName=$therapy['servioce_name'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient therapy deleted successfully');
          redirect('clinic/patient/service_therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }
	
	function service_list($patient_id) {
		$totalService = html_escape($this->input->post('total_service'));
		$params = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'service_category' => 'SERVICE',
			'service_subcategory' => html_escape($this->input->post('service_subcategory')),
			'service_id' => html_escape($this->input->post('service_id')),
			'doctor_remark' => html_escape($this->input->post('remark')),
		);
		if(isset($patient_id) && $patient_id > 0) {
			$data['patient'] = $this->Patient_model->get_patient_details($patient_id);  
			$data['services'] = $this->Therapy_model->get_patient_service_list($patient_id);
			if(isset($_POST) && count($_POST) > 0) {
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
				$params['uhid'] = $data['patient']['uhid'];
				$params['branch_id'] = $data['patient']['branch_id'];
				$params['status'] = 'completed';
				$params['patient_type'] = $data['patient']['type'];
				$serviceData = $this->Therapy_model->get_service($params['service_id']);
                if(!empty($serviceData)) {
					$params['product_id'] = $serviceData['product_id'];
					$params['service_name'] = $serviceData['name'];
					$params['service_price'] = $serviceData['price'];
					$params['prodcode'] = $serviceData['prodcode'];
					$params['hsn_code'] = $serviceData['hsn_code'];
				}

				for($thrpy=1; $thrpy <= $totalService; $thrpy++) {
					$serviceID = $this->Patient_model->add_patient_service($params);
				}

				// remove discount if any 
				$this->Discount_approval_model->remove_discount($patient_id, 'ipd', 'service');

				$this->session->set_flashdata('success', 'Service added to patient successfully');
                redirect('clinic/patient/service_list/'.$patient_id);
			} else {
				$data['_view'] = 'clinic/patient/service_list';
				$this->load->view('layouts/clinic/body', $data);
			}				
		}
	}
	   
	/**
     * Deleting Patient Services
	 * @param $id - primary key to delete record
	 *
     */
    function service_delete($id = -1) {
		if($id > 0) {
		 	$therapy = $this->Therapy_model->get_patient_service_byid($id);
			if($therapy['id'] > 0) {
				$delTherapy = $this->Therapy_model->patient_service_delete($id);
				// remove discount if any 
				$this->Discount_approval_model->remove_discount($therapy['patient_id'], 'ipd', 'service');

				//Admin logs start
				$patient = $this->Patient_model->get_patient_details($therapy['patient_id']);
				$todayDate = date('Y-m-d h:i:s');
				$patientId = $therapy['patient_id'];
				$patientName = $patient['patient'];
				$uhid = $patient['uhid'];
				$branchId = $patient['branch_id'];
				$therapyId = $therapy['service_id'];
				$therapyName = $therapy['service_name'];
				$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the Service id:-<b>{$therapyId}</b> and Service name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Service deleted', 'notes' => $notes);
				$this->Logs_model->write_logs($logData);
				//Admin logs end

				$this->session->set_flashdata('success', 'Patient Service deleted successfully');
				redirect('clinic/patient/service_list/' . $therapy['patient_id']);
			} else {
				show_error('The Service you are trying to delete does not exist.');
			}
		}
    }
	
	/**
     *  patient Service Edit and update
	 * @param $id - primary key to get record
	 *
     */
	function service_edit($id = -1) {
	   	$params = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'service_subcategory' => html_escape($this->input->post('service_subcategory')),
			'service_id' => html_escape($this->input->post('service_id'))
		);
		$data['id'] = $id;
		if(isset($id) && $id > 0) {
			$data['therapy'] = $this->Therapy_model->get_patient_service_byid($id);
		    if(isset($_POST) && count($_POST) > 0) {
				$therapy = $this->Therapy_model->get_service($params['service_id']);
				$params['product_id'] = $therapy['product_id'];
				$params['service_name'] = $therapy['name'];
				$params['service_price'] = $therapy['price'];
				$params['prodcode'] = $therapy['prodcode'];	
				if(!empty(html_escape($this->input->post('status')))) {
					$loginUserID = $this->session->userdata('id');
					$status = html_escape($this->input->post('status'));
					$params['status'] = $status;
					$params['service_date'] = date('Y-m-d');	
					$params['completed_by'] = $loginUserID;
				}
				$therapyStatus = $this->Patient_model->update_patient_service($id, $params);
				if($therapyStatus) {
					// remove discount if any 
					$this->Discount_approval_model->remove_discount($data['therapy']['patient_id'], 'ipd', 'service');

					//Admin logs start
					$data['patient'] = $this->Patient_model->get_patient_details($data['therapy']['patient_id']);
					$todayDate = date('Y-m-d h:i:s');
					$patientId = $data['patient']['id'];
					$patientName = $data['patient']['patient'];
					$branchId = $data['patient']['branch_id'];
					
					$oldTherapyID = $data['therapy']['service_id'];
					$oldDocID = $data['therapy']['doctor_id'];
					$oldCatID = $data['therapy']['service_subcategory'];
					
					$newTherapyID = $params['service_id'];
					$newDocID = $params['doctor_id'];
					$newCatID = $params['service_subcategory'];
					$uhid = $data['patient']['uhid'];
					$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Service with Service id:-<b>{$oldTherapyID}</b> new Service id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Service Category id:-<b>{$oldCatID}</b> new Service Category id:-<b>{$newCatID}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Therapy Updated', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//Admin logs end
				}
				$this->session->set_flashdata('success', 'Patient Service updated successfully');
				redirect('clinic/patient/service_list/' . $data['therapy']['patient_id']);
		   	} else {
				$data['_view'] = 'clinic/patient/service_edit_form';
				$this->load->view('layouts/clinic/body', $data);
            }
		}
	}	
	/**
     * print patient care bill
	 * @param $export_type - PDF type 
     */
	function print_normal_patient_care_bill($patient_id=-1){ 

			/* check Wallet remaning from server */
			__checkWalletExist($_POST);
			__checkArogyaExist($_POST);

			$payment_mode    = $_POST['payment']['payment_mode'][0]??'';
			$payment_method  = $_POST['payment']['payment_method'][0]??''; 
			$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
			$transation_date = $_POST['payment']['transaction_date'][0]??'';
			$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
			$order_date      = $_POST['payment']['order_date'][0]??'';

			$order_date = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s'):date('Y-m-d H:i:s');

			$branchId= getBranch();
			$loginUserID= _allSession('id');
			$UserGroupID= _allSession('group_id');
			
			$recievedAmount =html_escape($this->input->post('recieved_amount'));
			$dueAmount =html_escape($this->input->post('due_amount'));
			$patientDiscount= $this->Discount_approval_model->get_patient_service_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);


			$PatientServices = $this->Therapy_model->get_patient_service_list($patient_id);
			if(!empty($PatientServices)){
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
			$doctorID=$patientData['doctor_id'];
			$branchData=$this->Branch_model->get_branch($patientBranchID);
			
			$totalServicesPrice=0; 
			$totalQty=0;
			$orderArr1=array();
			foreach($PatientServices as $Service){ 
	         $serviceTotal=$Service['total']*$Service['service_price']; 
			 $totalServicesPrice = $totalServicesPrice + $serviceTotal;
			 $totalQty+=$Service['total'];
			 $orderArr2=array('producT_ID'=>$Service['product_id'],'quantity'=>$Service['total'],'barcode'=>'');
			 $orderArray[]=array_merge($orderArr1, $orderArr2);
			} 
			 if(!empty($patientDiscount)){ 	 
			  if($patientDiscount['discount_percentage']){
			   $disPercentage = $patientDiscount['discount_percentage'];	  
			   $totalDiscountPrice= $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
			  }else{
			   $disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;	  
			   $totalDiscountPrice=$patientDiscount['discount_fixed']; 
			  }
			}else{ 
			 $disPercentage=0;
			 $totalDiscountPrice=0; 
			}

			if( $patientData['patient_type'] == 'NORMAL' ){
				$walletDiscount = discountCalculation($_POST['walletHistory'], $totalServicesPrice, $totalDiscountPrice);
				if( $walletDiscount ){
					extract($walletDiscount);
					$totalDiscountPrice=$disAmount??0;
				}

				$voucherMedicine = medicineVoucher($_POST['voucherDetails'], $totalServicesPrice, $totalDiscountPrice, $PatientServices);
				if($voucherMedicine){
					extract($voucherMedicine);
					$totalDiscountPrice = $disAmount;
				}

				if($jsPoint = jsPointDiscount($_POST, $totalServicesPrice, $patientDetails)){
					extract($jsPoint);
					$totalDiscountPrice = $disAmount;
				}
			}
			
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		    $newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id']=$patientDetails['id'];
			$invoice['branch_id']=$patientBranchID;
			$invoice['uhid']=$patientDetails['uhid'];
			$invoice['patient_name']=$patientDetails['patient'];
			$invoice['patient_location']=$patientDetails['state'];
			$invoice['patient_address']=$patientDetails['address'];
			$invoice['billing_location']=$patientDetails['address'];
			$invoice['company_initials']='JS';
			$invoice['year']=date('Y');
			$invoice['month']=date('m');
			$invoice['serial_no']=$newSerialNo;
			$invoice['payment_type']='service';
			$invoice['payment_status']='paid';
			$invoice['added_by']=$this->session->userdata('id');
			$invoice['amount_with_tax']=$totalPayable;
			$invoice['amount_without_tax']=$totalPayable;
			$invoice['discount']=$totalDiscountPrice;
			$invoice['patient_type']='non_opd';
			$invoice['created']=$order_date.' '.date('H:i:s');
			$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($invoiceID){
			$updInvoice=array('invoice_id'=>$invoiceID);
			$this->Discount_approval_model->service_discount_update($patient_id,$updInvoice);
			$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$kansoftBranchId=$branchData['branch_id'];			
			$order=array();
			$order['branch_id']=$patientBranchID;
			$order['patient_uhid']=$patientData['uhid'];
			$order['contact_no']=$patientData['contact_number'];
			$order['customer_name']=$patientData['patient'];
			$order['email_address']=$patientData['email_address'];
			$order['address']=$patientData['address'];
			$order['dob'] = $patientData['dob'];
			$order['state']=$patientData['state'];
			$order['district']=$patientData['city'];
			$order['tehsil']=$patientData['tehsil'];
			$order['area']=$patientData['area'];
			$order['pin_code']=$patientData['pin_code'];	
			$order['area_id']=$patientData['area_id'];
			$order['gender']=$patientData['gender'];
			$order['age']=$patientData['age'];		
			$order['discount']=$totalDiscountPrice;
			$order['quantity']=$totalQty;
			$order['delivery_charges']=0.0;
			$order['order_price']=$totalPayable;
			$order['recieved_amount']=$totalPayable;
			$order['transactionid']=$transaction_id;
			$order['payment_mode']=$payment_mode;
			$order['payment_method']=$payment_method;
			$order['payment_date']=$transation_date;
			$order['warehouse_id']=$kansoftBranchId;
			$order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)));
			$order['order_detail']=serialize($orderArray);
			$order['order_type']='retail';
			$order['patient_type']=$patientData['patient_type'];
			$order['doctor_id']=$doctorID;
			$order['added_by'] = $loginUserID;
			$order['group_id'] = $UserGroupID;	
            $order['created_at']=$order_date.' '.date('H:i:s');
			$order['patient_admit_type']=$patientDetails['type'];
			$order['sell_type']='service';
			$order['remark'] = $payment_remark;
			$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;
			if(isset($_POST['payment'])) {
				$order['payment'] = json_encode($_POST['payment']);
			}
           //print_r($order); 
			$orderId = $this->Order_model->add_retail_order($order);
			if($orderId>0){
				//$PatientPayment=array('uhid'=>$patientData['uhid'],'patient_id'=>$patient_id,'title'=>'Service Bill Payment','price'=>$totalPayable,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>'opd','invoice_id'=>$invoiceID,'order_id'=>$orderId,'remark'=>$payment_remark);
				//$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
				$invParams=array('order_id'=>$orderId);
				$this->Patient_invoices_model->update_invoice($invoiceID,$invParams);
		 	 $orderProductArr=array();	
			 foreach($PatientServices as $Service){ 
	          $ordParam=array('patient_id'=>$patient_id,'product_id'=>$Service['product_id'],'invoice_id'=>$invoiceID,'order_id'=>$orderId);
              $this->Therapy_model->update_patietn_service_order($ordParam);	
			   for($i=1;$i<=$Service['total'];$i++){
                      $discount=($Service['service_price'] * $disPercentage) / 100;
				      $totalPrice=$Service['service_price'] - $discount;
				      $productDiscount=round($discount, 2);
					  $ProductPrice=round($totalPrice, 2);
					  if($Service['gst_rate']){
					   $totalGST= number_format($Service['service_price']-($Service['service_price']*(100/(100+$Service['gst_rate']))),2);
					  }else{
					   $totalGST=0;	  
					  }
					   
					 $orderProductArr2=array('order_id'=>$orderId,'product_id'=>$Service['product_id'],'medicine_id'=>$Service['id'],'medicine_name'=>$Service['service_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$Service['service_price'],'price'=>$Service['service_price'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$Service['prodcode'],'hsn_code'=>$Service['hsn_code'],'gst_rate'=>$Service['gst_rate'],'s_tax'=>$Service['s_tax'],'c_tax'=>$Service['c_tax'],'gst_price'=> $totalGST); 
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }
			 }
			 
			 if(count($productArray)>0){
				$this->Order_model->add_order_product($productArray);
				if($dueAmount>0){
					$dueParams=array(
						"UHID"=>$patientDetails['uhid'],
						"patient_panel" => $patientDetails['patient_panel'],
						"branch_id"=>$patientDetails['branch_id'],
						"contact_number"=>$patientDetails['contact_number'],
						"patient_name"=>$patientDetails['patient'],
						"order_id"=>$orderId,
						"invoice_id"=>$invoiceID,
						"order_amount"=>$totalPayable,
						"recieved_amount"=>$recievedAmount,
						"due_amount"=>$dueAmount,
						"remark"=>"Order created by pharmacist",
						"added_by" => $loginUserID
					);
					$this->Order_model->add_patient_due_amount($dueParams);
				}
              if($patientData['type']=='ipd'){ $patienType='I'; }else{ $patienType='D'; }
				$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $patientData['contact_number'],		
				"PatientId" => $patientData['uhid'],
				"Customer_FName" => $patientData['patient'],
				"Address" => $patientData['address'],
				"AREA_ID" => $patientData['area_id'],
				"Gender" => $patientData['gender']=="Male" ? 'M' : 'F',			
				"DISCOUNT" => $totalDiscountPrice,
				"DELIVERY_CHARGES" => 0.0,			
				"ORDER_PRICE" => $totalPayable,
				"ORDER_DATE" => $order_date,
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)),
				"orderProducts" => $orderArray,			   
				);			
				
				if($patientData['patient_type'] == 'NORMAL' ){
					__payByWallet(array_merge($_POST, [
						"order_id" => $orderId,
						"invoice_id" => $invoiceID,
						"patient_uhid" => $patientDetails["uhid"]
					]));

					$fibroService = array_filter($PatientServices, function($value){
							return (in_array($value['prodcode'], ['CS-10-01', 'CS-10-00']) );
					});
					$removeFibroPrice = $order['order_price'];
					if($_POST['arogyaToken']){
						$totalFibro = 0;
						if($fibroService && $totalDiscountPrice == 0){
							$totalFibro = array_sum(array_column($fibroService, 'service_price'));						
							__arogyaCoinsTxn(array_merge($_POST, [
								"order_id" => $orderId,
								"patient_uhid" => $patientDetails["uhid"],
								'slug_type'    => 'fibro',
								'totalAmount'    => $totalFibro
							]));
							$removeFibroPrice = $order['order_price'] - $totalFibro;
						}
						if($removeFibroPrice > 0){
							__arogyaCoinsTxn(array_merge($_POST, [
								"order_id" => $orderId,
								"patient_uhid" => $patientDetails["uhid"],
								'slug_type'    => 'service',
								'totalAmount'    => $removeFibroPrice
							]));
						}
					}

					__voucherUsage(array_merge($_POST, [
						"order_id" => $orderId,
						"invoice_id" => $invoiceID,
						"patient_uhid" => $patientDetails["uhid"],
						'patient_id' => $patientDetails['id']??0
					]));
				}
				//$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);	
                //print_r($getRetail);
                $pushOrderData=json_encode($pushOrder);				
				//if($getRetail->status==1){
					//service order not need push to warehouse
					//$this->Warehouse_api_model->pushretailorder($pushOrder);	
				  $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>'Successfully saved','response_id'=>0,'status'=>1,'delivery_status'=>'delivered');
				  $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				//}else{
                //  $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				//  $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus); 
				//}

				

				if($patientDetails['branch_sms']!='off'){
				 //Patient invoice msm with pdf link Start	 
				  if($patientDetails['patient_panel'] != 'TPA' && $patientDetails['patient_panel'] != 'TPA (Private Insurance)') {
					$orderid=base64_encode($orderId);
					$invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
					$sender = 'SHUDHI';
					$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
					$message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS";
					$mobile = $patientData['contact_number'];
					$tempId=1007155792736449505;
					@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					// Patient invoice sms end
				  }
				 }
			     redirect('clinic/orders/invoice/'.$orderId); 
			   }
      	      }
			 }
			}else{
             echo "No record found for invoice create";
			}	
	   
	}
	
		function recall_discharge_patient($pid=-1){
		 if($pid>0){
		 $patient=$this->Patient_model->get_patient_details($pid);
		 $actParams=array('status'=>'active');
		 $this->Patient_model->update_patient($pid,$actParams);
		 $this->Patient_model->delete_recall_discharge_patient($pid);
		 $branch=$this->Branch_model->get_branch($patient['branch_id']);
		 $todayDate=date('Y-m-d h:i:s');
		 $branchName=$branch['name'];
		 $patientName=$patient['patient'];
		 $uhid=$patient['uhid'];
		 $branchId=$patient['branch_id'];
		 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been recall patient with uhid :-<b>{$uhid}</b> and Patient Name:-<b>{$patientName}</b> and Branch Name :- <b>{$branchName}</b> on Date:- {$todayDate}";
		 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Discharge Patient Recall','notes'=>$notes);
		 $this->Logs_model->write_logs($logData);
		 redirect('clinic/patient/details/'.$pid);
		 }
		
	}
	
		 /**
       *  patient Therapy add bill
  	 * @param $id - primary key to get record
  	 *
       */
    function locked_therapy_add_bill($id=-1) {
      $totalTherapy = html_escape($this->input->post('total_therapy'));
         $params = array(
   			 'doctor_id' => html_escape($this->input->post('doctor_id')),
   			 'therapy_category' => html_escape($this->input->post('therapy_category')),
   			 'therapy_id' => html_escape($this->input->post('therapy_id')),
   			 'therapist_id' => html_escape($this->input->post('therapist_id')),
   			 'doctor_remark' => html_escape($this->input->post('remark')),
   			 'therapy_type' => html_escape($this->input->post('therapy_type')),
   		);
      $getInvoiceID = html_escape($this->input->post('invoice_id'));
	  $data['id'] = $getInvoiceID;
          if(isset($id) && $id>0){
			$getInvoice=$this->Patient_invoices_model->get_locked_invoice($getInvoiceID);  
  			if($getInvoice['patient_type']=='non_opd'){
				$data['patient'] = $this->Patient_model->get_patient_details($id); 
                $params['patient_type']=$data['patient']['type'];				
            }else{
			  $data['patient'] = $this->Appointment_model->get_appointment($id);	
              $params['patient_type']='opd';
			}				
  			if(isset($_POST) && count($_POST) > 0){
  				$loginUserID=$this->session->userdata('id');
  		        $UserGroupID=$this->session->userdata('group_id');
  				$params ['added_by'] = $loginUserID;
  				$params ['group_id'] = $UserGroupID;
  				$params['patient_id'] = $data['patient']['id'];
  				$params['uhid'] = $data['patient']['uhid'];
  				
  				$params['therapist_remark'] = $params['doctor_remark'];
                $params['therapy_date'] = date("Y-m-d h:i A");
                $params['status'] = 'completed';
  				$params['doctor_remark']='';
  				
  				$therapy=$this->Therapy_model->get_therapy($params['therapy_id']);
                if(!empty($therapy)){
  				$params['therapy_name']=$therapy['medicine_name'];
  				$params['therapy_price']=$therapy['price'];
  				$params['prodcode']=$therapy['product_code'];
  				$params['hsn_code']=$therapy['hsn_code'];
  				}
  				if(!empty(html_escape($this->input->post('registration_date')))){
  				 $params['created_at']=$this->input->post('registration_date').' '.date('H:i:s');
                 $params['therapy_date']=$this->input->post('registration_date');
  				}
          
		  if(!empty($getInvoice)) {
            $amountWithTex = $getInvoice['amount_with_tax'];
            $finalAmount = $therapy['price']*$totalTherapy;
            $updatedInvoiceAmount = $amountWithTex+$finalAmount;
            $update_invoices['amount_with_tax'] = $updatedInvoiceAmount;
            $update_invoices['amount_without_tax'] = $updatedInvoiceAmount;
            $updateInvoice=$this->Patient_invoices_model->update_locked_invoice($getInvoiceID,$update_invoices);

            if($updateInvoice) {
                $params['invoice_id'] = $getInvoiceID;
                for($thrpy=1;$thrpy<=$totalTherapy;$thrpy++){ 
                   $therapyID=$this->Patient_invoices_model->add_patient_locked_therapy($params);
                }
            }

          }
  				if($therapyID){
  				//Admin logs start
  				 $todayDate=date('Y-m-d h:i:s');
  				 $patientId=$data['patient']['id'];
  				 $branchId=$data['patient']['branch_id'];
  				 $therapyName=$therapy['medicine_name'];
                 $getUhid = $data['patient']['uhid'];
  				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added after locked total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$therapyName}</b> to patient id:-{$patientId} and UHID:-<b>{$getUhid}</b> on Date:- {$todayDate}";
  				 $logData=array('branch_id'=>$branchId,'uhid'=>$getUhid,'log_title'=>'Patient after locked therapy Added','notes'=>$notes);
                   $this->Logs_model->write_logs($logData);
  				  //Admin logs end
  				}
  				$this->session->set_flashdata('success', 'Therapy added to patient bill successfully');
                  redirect('clinic/invoice/locked_invoice_view/'.$getInvoiceID);
              }else{
                  $data['_view'] = 'clinic/patient/therapy';
                  $this->load->view('layouts/clinic/body',$data);
              }
          }
    }
	
		/**
     *  patient Therapy planner 
	 * @param $id - primary key to get record
	 *
     */
	 function therapy_planner($id=-1){
		$data['id'] = $id;
		//print_r($params); die;	
        if(isset($id) && $id>0){
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');
			$data['patient'] = $this->Patient_model->get_patient_details($id); 
			if(isset($_POST) && count($_POST) > 0){
			//	dd($this->input->post('therapy_date'));
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$therapySubscribe=html_escape($this->input->post('therapy_subscribe'));
				//dd($therapySubscribe);
				if($therapySubscribe=='first'){
				$prescParams=array(
				 'patient_id'=>$id,
				 'uhid'=>$data['patient']['uhid'],
				 'branch_id'=>$data['patient']['branch_id'],
				 'start_date'=>html_escape($this->input->post('therapy_start_date')),
				// 'therapy_date'=>html_escape($this->input->post('therapy_date')),
		         'prescribed_days'=>html_escape($this->input->post('prescribed_day')),
				 'added_by' => $loginUserID,
				 'group_id' => $UserGroupID
				);
				$data['patient'] = $this->Therapy_model->add_therapy_prescribed($prescParams);
		   		$this->session->set_flashdata('success', 'Planner added to patient successfully');
                redirect('clinic/patient/therapy_planner/'.$id);
      		  }elseif($therapySubscribe=='second'){
				$therapyID=html_escape($this->input->post('therapy_id'));
				$tharapyData = $this->Therapy_model->get_therapy($therapyID);  
				$detailParams=array(
				 'patient_id'=>$id,
				 'uhid'=>$data['patient']['uhid'],
				 'therapy_id'=>$therapyID,
				 'therapy_name'=>$tharapyData['medicine_name'],
				 'therapy_price'=>$tharapyData['price'],
				// 'therapy_date'=>html_escape($this->input->post('therapy_date')),
				 'qty'=>html_escape($this->input->post('prescribed_day')),
		         'patient_type'=>$data['patient']['type'],
				 'added_by' => $loginUserID,
				 'group_id' => $UserGroupID
				);
				$this->Therapy_model->add_therapy_prescribed_details($detailParams);
				
				$thqty=html_escape($this->input->post('prescribed_day'));
				$therapyParams = array(
						    'patient_id'=>$id,
							'uhid'=>$data['patient']['uhid'],
							'branch_id' => $data['patient']['branch_id'],
							'therapist_id'=> 0,
							'doctor_id' => $data['patient']['doctor_id'],
						    'therapy_id' => $therapyID,
						    'therapy_name'=>$tharapyData['medicine_name'],
							'therapy_price'=>$tharapyData['price'],
							'prodcode'=>$tharapyData['product_code'],
							'hsn_code'=>$tharapyData['hsn_code'],
							'therapy_category'=>$tharapyData['category'],
						    'status' => 'pending',
						    'therapy_type' => 'paid',
							'patient_type' =>  $data['patient']['type'],
							'added_by' => $loginUserID,
							'group_id' => $UserGroupID,
							);
					$thDate = html_escape($this->input->post('prescribed_start_date'));
                    for ($th = 0; $th < $thqty; $th++) {
                    
                        // Add $th days to base date
                        $newDate = date('Y-m-d', strtotime($thDate . " +$th days"));
                    
                        $therapyParams['therapy_date'] = $newDate;
                    
                        $therapyID = $this->Patient_model->add_patient_therapy($therapyParams);
                    }
				
				
		   		$this->session->set_flashdata('success', 'Planner added to patient successfully');
                redirect('clinic/patient/therapy_planner/'.$id);	
				}elseif($therapySubscribe=='third'){
					$plannerParams=array(
							 'patient_id'=>$id,
							 'uhid'=>$data['patient']['uhid'],
							 'therapist_id'=> html_escape($this->input->post('therapist_id')),
							 'doctor_id' => html_escape($this->input->post('doctor_id')),
							 'day_number'=> html_escape($this->input->post('subscribed_day')),
							 'therapy_date' => html_escape($this->input->post('subscribed_date'))
							);
					$therapyIds=html_escape($this->input->post('therapy_id'));
					$therapyNumber = html_escape($this->input->post('therapy_number'));
					$tharapyPalnnerData = $this->Therapy_model->get_therapy_planner_detail($id,$plannerParams['uhid'],$plannerParams['day_number']);
					foreach($therapyIds as $key => $thrId){
						if($thrId!=''){	
						$tharapyData = $this->Therapy_model->get_therapy($thrId); 
					 	if($tharapyPalnnerData[$key]['therapy_id']!=$thrId){
						$plannerParams['therapy_id']=$thrId;
						$plannerParams['therapy_name']=$tharapyData['medicine_name'];
						$plannerParams['therapy_number']=$therapyNumber[$key];
						$plannerParams['status']='complete';
            			$plavverStatus=$this->Therapy_model->add_therapy_to_planner($plannerParams);
						}else{
						if($tharapyPalnnerData[$key]['therapy_id']!=$thrId){
						  $plannerUpdParams=array(	
							'therapist_id'=> html_escape($this->input->post('therapist_id')),
							'doctor_id' => html_escape($this->input->post('doctor_id')),
                            'therapy_id'=>$thrId,
						    'therapy_name'=>$tharapyData['medicine_name'],
						    'status'=>'complete',
                            'therapy_date' => html_escape($this->input->post('subscribed_date'))
                          );						 
						  $plavverStatus=$this->Therapy_model->update_therapy_to_planner($tharapyPalnnerData[$key]['id'],$plannerUpdParams);
						}else{
						 $plannerUpdParams=array('status'=>'complete','therapy_date' => html_escape($this->input->post('subscribed_date')));						 
						  $plavverStatus=$this->Therapy_model->update_therapy_to_planner($tharapyPalnnerData[$key]['id'],$plannerUpdParams);	
						}
						}
                        if($plavverStatus){						
						$params = array(
						    'patient_id'=>$id,
							'uhid'=>$data['patient']['uhid'],
							'branch_id' => $data['patient']['branch_id'],
							'therapist_id'=> html_escape($this->input->post('therapist_id')),
							'doctor_id' => html_escape($this->input->post('doctor_id')),
						    'therapy_id' => $thrId,
						    'therapy_name'=>$tharapyData['medicine_name'],
							'therapy_price'=>$tharapyData['price'],
							'prodcode'=>$tharapyData['product_code'],
							'hsn_code'=>$tharapyData['hsn_code'],
							'therapy_category'=>$tharapyData['category'],
						    'status' => 'pending',
						    'therapy_type' => 'paid',
							'patient_type' =>  $data['patient']['type'],
							'therapy_date' => html_escape($this->input->post('subscribed_date')),
							'created_at' => html_escape($this->input->post('subscribed_date')).' '.date('H:i:s'),
							'added_by' => $loginUserID,
							'group_id' => $UserGroupID,
							);
							$therapyID=$this->Patient_model->add_patient_therapy($params);
						
					  }
					}
					}
					$this->session->set_flashdata('success', 'Planner added to patient successfully');
                    redirect('clinic/patient/therapy_planner/'.$id);
					
				}
		 
		   }else{
                $data['_view'] = 'clinic/patient/therapy_planner';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    } 
	
	function therapy_prescribed_delete($priscID){
		$prescribData = $this->Therapy_model->get_therapy_prescription_detail_byid($priscID);
		if(!empty($prescribData)){
		$patientID=$prescribData['patient_id'];
		$therapyDelete = $this->Therapy_model->delete_prescribed_patient_therapy($patientID,$prescribData['therapy_id']);
	    $prescribDelete = $this->Therapy_model->delete_therapy_prescription_detail_byid($priscID);	
		if($prescribDelete){
			$this->session->set_flashdata('success', 'prescribed details deleted successfully');
			redirect('clinic/patient/therapy_planner/'.$patientID);
		}else{
			$this->session->set_flashdata('error', 'prescribed delete error');
			redirect('clinic/patient/therapy_planner/'.$patientID);
		}
		}else{
			$this->session->set_flashdata('error', 'prescribed not found');
			redirect($_SERVER['HTTP_REFERER']);
		}
	}
	
	function therapy_prescribed_edit($prsid){
		$params=array('start_date'=>html_escape($this->input->post('therapy_start_date')),
					  'prescribed_days'=>html_escape($this->input->post('prescribed_day'))
		            );
		$prescribData = $this->Therapy_model->get_therapy_prescription_byid($prsid);
		if(!empty($prescribData)){
		$patientID=$prescribData['patient_id'];
	    $prescribDelete = $this->Therapy_model->update_therapy_prescription_byid($prsid,$params);	
		if($prescribDelete){
			$this->session->set_flashdata('success', 'prescribed details updated successfully');
			redirect('clinic/patient/therapy_planner/'.$patientID);
		}else{
			$this->session->set_flashdata('error', 'prescribed update error');
			redirect('clinic/patient/therapy_planner/'.$patientID);
		}
		}else{
			$this->session->set_flashdata('error', 'prescribed not found');
			redirect($_SERVER['HTTP_REFERER']);
		}
		
	}
	
		public function therapy_attachment($id=-1){
	    	if(isset($_POST) && count($_POST) > 0){
				$uhid=html_escape($this->input->post('uhid'));
				$prescribedArr = $this->Therapy_model->get_therapy_prescribed($id,$uhid);
				if(!empty($_FILES['therapy_attachment']['name']))
				{
				  $_FILES['file']['name']     = time().'-attach-'.$_FILES['therapy_attachment']['name'];
				  $_FILES['file']['type']     = $_FILES['therapy_attachment']['type'];
                  $_FILES['file']['tmp_name'] = $_FILES['therapy_attachment']['tmp_name'];
                  $_FILES['file']['error']     = $_FILES['therapy_attachment']['error'];
                  $_FILES['file']['size']     = $_FILES['therapy_attachment']['size'];
			      $config['upload_path']          = "./public/uploads/images/patient";
				  $config['allowed_types']        = "jpg|jpeg|png|pdf";
				  $config['max_size']             = 2048;
            	  $this->load->library('upload', $config);
            	 	if (!$this->upload->do_upload('file'))
					 {
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						//redirect('admin/registration/index/');
					 }
					else
					 {
						$upload_data = $this->upload->data();
						$attachmentName = "uploads/images/patient/".$upload_data['file_name'];
					 }
					 
					 if(is_array(unserialize($prescribedArr['attachment']))){  
					     $attachment=unserialize($prescribedArr['attachment']);
					     array_push($attachment, $attachmentName);
					     $params=array('attachment'=>serialize($attachment));
					     $prescribDelete = $this->Therapy_model->update_therapy_prescription_byid($prescribedArr['id'],$params);
					 }else{
					     $params=array('attachment'=>serialize(array($attachmentName)));
					     $prescribDelete = $this->Therapy_model->update_therapy_prescription_byid($prescribedArr['id'],$params);
					 }
				
					  $this->session->set_flashdata('success', 'Attachment updated successfully');
			          redirect('clinic/patient/therapy_planner/'.$id); 
				  
				}
				
	    	}
	    
	}
	
	public function therapy_attachment_delete($id=-1){ 
	    if(isset($_POST) && count($_POST) > 0){ 
				$therapyAttachment=html_escape($this->input->post('therapy_attachment'));
				$prescribedArr = $this->Therapy_model->get_therapy_prescription_byid($id);
				if($prescribedArr){
				  $attachment = unserialize($prescribedArr['attachment']);
				  if(($key = array_search($therapyAttachment, $attachment)) !== false) {
                        unset($attachment[$key]);
                    }
                    $unlinkFilename = FCPATH.'public/'.$docAttachment; 
                    unlink($unlinkFilename);
                    $params=array('attachment'=>serialize($attachment));
                    $prescribDelete = $this->Therapy_model->update_therapy_prescription_byid($prescribedArr['id'],$params);
                    $this->session->set_flashdata('success', 'Attachment delete successfully');
			        redirect('clinic/patient/therapy_planner/'.$prescribedArr['patient_id']); 
				    }
	      }
	   }
	
	
		   /**
     *  patient scan form upload function by patient uhid
	 * @param $id - primary key to get record
	 *
     */
	function form($id=-1){ 
      $patient_form = "";	
      $params = array(
			 'patient_form' => $patient_form,
			 'document_type' => html_escape($this->input->post('document_type')),
			 'remark' => html_escape($this->input->post('remark')),
		);
                       					
			if(isset($_POST) && count($_POST) > 0)     
				{  
			   	  if(strlen($_FILES['patient_form']['name'])>0 && $_FILES['patient_form']['size']>0)
					{  
						$image = time().'-'.$_FILES["patient_form"]['name'];
						$config['upload_path']    = "./public/uploads/images/patient_form";
						$config['allowed_types']  = "gif|jpg|jpeg|png|pdf";
						$config['max_size']       = 20971520; // 20mb
						$config['file_name'] = $image; 
						$this->load->library('upload', $config);
						if(!$this->upload->do_upload('patient_form'))
						{   
							$error = array('error' => $this->upload->display_errors());
							$this->session->set_flashdata('error', $error['error']);
							redirect('clinic/patient/form/'.$id);
						}
						else
						{
							$upload_data = $this->upload->data();
							$patient_form = "uploads/images/patient_form/".$upload_data['file_name'];
							$params['patient_form'] = $patient_form;
						}
					}
					else
					{
						unset($params['patient_form']);
					}
				}
													
		 $data['id'] = $id;
		//update		
        if(isset($id) && $id!=''){ 
		    $data['patient']=$this->Patient_model->get_patient($id);
			$regData = $this->Registration_model->get_patient_registration_by_uhid($data['patient']['uhid']);
            $data['patient']['patient']=$regData['patient'];
			$data['patient']['contact_number']=$regData['contact_number'];
			//print_r($data['patient']); die;
			if(isset($_POST) && count($_POST) > 0){  
			    if(!empty($data['patient'])){
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params['uhid'] = $data['patient']['uhid'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    $formID=$this->Patient_model->add_patient_form($params);
				if($formID){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientName=$regData['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been added Patient Form:- Patinet Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Report Added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				$this->session->set_flashdata('success', 'patient form added successfully');
                redirect('clinic/patient/form/'.$id);
			   }else{
				$this->session->set_flashdata('success', 'No record found');
                redirect('clinic/patient/form/'.$id);   
			   }
            }else{
			    $data['_view'] = 'clinic/patient/scan_patient_form';
                $this->load->view('layouts/clinic/body',$data);
            }
        }     
    } 
    
    function document_del($docID){
       $getid = base64_decode(trim($docID));
       $expID=explode("_",$getid);
       $getDoc = $this->db->get_where('patient_form',array('id'=>$expID[1],'status'=>'active'))->row_array();
       if(!empty($getDoc)){
        $params=array('status'=>'inactive');
        $this->db->where('id',$expID[1]);
        $status = $this->db->update('patient_form',$params);
        $this->session->set_flashdata('success', 'Document deleted successfully');
        redirect('clinic/patient/form/'.$expID[0]);
       }else{
         $this->session->set_flashdata('error', 'Document not found');
         redirect('clinic/patient/form/'.$expID[0]);
       }
        
    }
    
    function add_document_remark($docID){
        $patientId=html_escape($this->input->post('patient_id'));
        $getDoc = $this->db->get_where('patient_form',array('id'=>$docID,'status'=>'active'))->row_array();
        if(!empty($getDoc)){
            $patientRemark=html_escape($this->input->post('document_remark'));
            $newRemark=$getDoc['remark'].'<br>'.$patientRemark;
            $params=array('remark'=>$newRemark);
            $this->db->where('id',$docID);
        $status = $this->db->update('patient_form',$params);
        $this->session->set_flashdata('success', 'Remark added successfully');
        redirect('clinic/patient/form/'.$patientId);
        }else{
         $this->session->set_flashdata('error', 'Document not found');
        redirect('clinic/patient/form/'.$patientId);
       }    
        
    }
    
    
	public function print_all_service_bill($patientID){
	   ini_set('max_execution_time', 0); 
       ini_set('memory_limit','2048M');  
	   $printInvoiceIDs=array_reverse(html_escape($this->input->post('printInvoiceID')));
	   if(!empty($printInvoiceIDs)){
	   $patientAllInvoice=array();
	   foreach($printInvoiceIDs as $invoiceID){	
	    $invoiceDetail=$this->Patient_invoices_model->get_invoice($invoiceID); 
	 	$patientDiscount= $this->Discount_approval_model->get_patient_invoice_service_discount($invoiceID);
		$branchDetail=$this->Branch_model->get_branch($invoiceDetail['branch_id']);
		$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($invoiceDetail['uhid']);
		if($patientDetail['patient_type']=='NORMAL'){
		$PatientTherapy = $this->Therapy_model->get_patient_service_by_invoice_id($invoiceID);	
		}else{
		$PatientTherapy = $this->Therapy_model->get_patient_therapy_by_invoice_id($invoiceID);
		}
		$PatientPackage['invoiceDetail']=$invoiceDetail;
		$PatientPackage['PatientTherapy']=$PatientTherapy;
		$PatientPackage['patientDiscount']=$patientDiscount;
		$PatientPackage['branchDetail']=$branchDetail;
		$PatientPackage['patientDetail']=$patientDetail;
		$PatientPackage['invoiceSrNumber']=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
		$allInvoiceArray[]=array_merge($patientAllInvoice, $PatientPackage);
		}
		//echo "<pre>"; print_r($orderArray);
		// die;
		// get the HTML
		ob_start();
		include(APPPATH.'views/clinic/invoices/patient_service_all_invoice.php');	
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
	   }else{ echo "No Record Found"; }
}


	/*------------- Show product report in clinic -------------*/
	function patient_item_summary_report_for_product($patient_id){
		$appointment = $this->Patient_model->get_patient($patient_id);
		$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
		$branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
		//$invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
		if($appointment){
		 $type=$appointment['type'];
		 $billArry=array();
		 $finalServiceDiscount=0;
		 $finalProductDiscount=0;
		 if($patientDetail['patient_type']=='NORMAL'){
			$therapyFinalArry=$this->Patient_invoices_model->get_patient_service_bill_summary_list_for_product($patient_id,$type);
			 }else{						 
			$therapyFinalArry=$this->Patient_invoices_model->get_patient_therapy_bill_summary_list_for_product($patient_id,$type);
			 }
		   if(!empty($therapyFinalArry)){  
			$getServiceDiscount=$this->Discount_approval_model->get_patient_service_approved_all_discount($patient_id,$type);
			if(!empty($getServiceDiscount)){
			 foreach($getServiceDiscount as $serviceDiscount){                
				 if($serviceDiscount['discount_percentage']!=''){
					$totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
					$finalServiceDiscount+=round($totalDiscount, 2);
				   }
				  if($serviceDiscount['discount_fixed']!='') {  
					$finalServiceDiscount+=$serviceDiscount['discount_fixed'];
				  }
				
			 }
			}
		   }
		   
			  $productFinalArry=$this->Patient_invoices_model->get_patient_bill_product_list($patient_id,$type);
			  if(!empty($productFinalArry)){
			   $getProductDiscount=$this->Discount_approval_model->get_patient_product_approved_all_discount($patient_id,$type);
			   if(!empty($getProductDiscount)){
				 foreach($getProductDiscount as $productDiscount){  
				   if($productDiscount['discount_percentage']!=''){
					$totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
					$finalProductDiscount+=round($totalDiscount, 2);
					}
				   if($productDiscount['discount_fixed']!='') {  
					$finalProductDiscount+=$productDiscount['discount_fixed'];
				   }
				  }
				}
			 }
		   if(!empty($therapyFinalArry) || !empty($productFinalArry)){	 
			$invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id_for_product($patient_id,$appointment['uhid']);
			$billArry['total_inovice']=count($invoiceArray);
			$billArry['patient_id']=$appointment['id'];
			$billArry['type']=$appointment['type'];
			$billArry['therapyDetail']=$therapyFinalArry;
			$billArry['productDetail']=$productFinalArry;
			$billArry['patientDetail']=$patientDetail;
			$billArry['branchDetail']=$branchDetail;
			$billArry['serviceDiscount']=$finalServiceDiscount;
			$billArry['productDiscount']=$finalProductDiscount;
			//echo "<pre>";
			//print_r($billArry); die;
		   ob_start();
		   include(APPPATH.'views/clinic/patient/print_patient_item-product_summary_report.php');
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
			}else{
		   echo "No Rrcord Found";	 
		   }				
		}else{
		 echo "No Rrcord Found";	 
		}
		
   }

function patient_invoice_report_for_product($patient_id){
	$appointment = $this->Patient_model->get_patient($patient_id);
	$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
	$branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
	$invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id_for_product($patient_id,$appointment['uhid']);
	$billArry=array();
	$therapyArry=array();
	$productArray=array();
	$invArry=array();
	$finalServiceDiscount=0;
	$finalProductDiscount=0;
	foreach($invoiceArray as $invoice){
		if($invoice['payment_type']=='product'){
		   $productArray2=$this->Patient_invoices_model->get_invoice_with_product($invoice['id']);
		   $productDiscount=$this->Discount_approval_model->get_patient_invoice_product_discount($invoice['id']);
		   if($productDiscount['discount_percentage']!='' || $productDiscount['discount_fixed']!='') {
			  if($productDiscount['discount_percentage']!=''){
			   $totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
			   $finalProductDiscount+=round($totalDiscount, 2);
			 }
			  if($productDiscount['discount_fixed']!='') {  
				$finalProductDiscount+=$productDiscount['discount_fixed'];
			  }
			}else{
			$finalProductDiscount=0;
			}
		   //$billArry['productDiscount']=$productDiscount;
		   $productFinalArry[]=array_merge($productArray, $productArray2);
		}
		 if($invoice['payment_type']=='product'){
			 if($patientDetail['patient_type']=='NORMAL'){
			   $therapyArry2=$this->Therapy_model->get_patient_service_by_invoice_id($invoice['id']); 
			 }else{						  
			  $therapyArry2=$this->Therapy_model->get_patient_therapy_by_invoice_id($invoice['id']);
			 }
		   $serviceDiscount=$this->Discount_approval_model->get_patient_invoice_service_discount($invoice['id']);
		   if($serviceDiscount['discount_percentage']!='' || $serviceDiscount['discount_fixed']!='') {
			  if($serviceDiscount['discount_percentage']!=''){
			   $totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
			   $finalServiceDiscount+=round($totalDiscount, 2);
			 }
			  if($serviceDiscount['discount_fixed']!='') {  
				$finalServiceDiscount+=$serviceDiscount['discount_fixed'];
			  }
			}else{
			$finalServiceDiscount=0;
			}
		   //$billArry['serviceDiscount']=$serviceDiscount;
		   $therapyFinalArry[]=array_merge($therapyArry, $therapyArry2);
		   
		}
		if($invoice['payment_type']=='consultation'){
		   $invoiceFinalArry[]=array_merge($invArry, $invoice);
		}
	}
	if(!empty($invoiceArray)){
		$billArry['patient_id']=$appointment['id'];
		$billArry['type']=$appointment['type'];

		$billArry['therapyDetail']=$therapyFinalArry;
		$billArry['productDetail']=$productFinalArry;
		$billArry['patientDetail']=$patientDetail;
		$billArry['branchDetail']=$branchDetail;
		$billArry['invoiceDetail']=$invoiceFinalArry;
		$billArry['branchDetail']=$branchDetail;
		$billArry['invoiceDetail']=$invoiceFinalArry;
		$billArry['serviceDiscount']=$finalServiceDiscount;
		$billArry['productDiscount']=$finalProductDiscount;
		//echo "<pre>";
		//print_r($billArry); die;
	   ob_start();
	   include(APPPATH.'views/clinic/patient/print_patient_product_invoice_report.php');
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
	}else{
   echo "No Rrcord Found";	 
	}
	
}

function patient_invoive_bill_summary_for_product($patient_id){
    
	$appointment = $this->Patient_model->get_patient($patient_id);
	$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
	$branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
	$invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id_for_product($patient_id,$appointment['uhid']);
	if(!empty($invoiceArray)){
		$billArry['patient_id']=$appointment['id'];
		$billArry['type']=$appointment['type'];

		$billArry['invoiceDetail']=$invoiceArray;
		$billArry['patientDetail']=$patientDetail;
		$billArry['branchDetail']=$branchDetail;
		$invoiceSum = array_column($invoiceArray, 'amount_with_tax');
		$invoiceTotalAmount=array_sum($invoiceSum);
		$TotalAmountInWord=$this->Order_model->convert_number_to_word($invoiceTotalAmount);
		//echo "<pre>";
		//print_r($billArry); die;
	   ob_start();
	   include(APPPATH.'views/clinic/patient/print_patient_product_bill_summary.php');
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
	}else{
   echo "No Rrcord Found";	 
	}
	
}

function therapy_prescribed_day_edit(){
		// pre($_POST);
		// die;
	    $update = $this->Therapy_model->updateRow(['id' => $_POST['id'] ], 'therapy_prescription_detail',['qty' => $_POST['qty'] ] );	
		if( $update ){
			$this->session->set_flashdata('success', 'prescribed details updated successfully');
		}
		redirect($_SERVER['HTTP_REFERER']);
	}



function daily_basis_summary_report_for_product($patient_id){
$appointment = $this->Patient_model->get_patient($patient_id);
$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
$branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
$invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id_for_product($patient_id,$appointment['uhid']);
$billArry=array();
$therapyArry=array();
$productArray=array();
$invArry=array();
$finalServiceDiscount=0;
$finalProductDiscount=0;
foreach($invoiceArray as $key=>$invoice){
	if($invoice['payment_type']=='product'){
	   $productArray2=$this->Patient_invoices_model->get_invoice_with_product($invoice['id']);
	   $productDiscount=$this->Discount_approval_model->get_patient_invoice_product_discount($invoice['id']);
	   if($productDiscount['discount_percentage']!='' || $productDiscount['discount_fixed']!='') {
		  if($productDiscount['discount_percentage']!=''){
		   $totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
		   $finalProductDiscount+=round($totalDiscount, 2);
		 }
		  if($productDiscount['discount_fixed']!='') {  
			$finalProductDiscount+=$productDiscount['discount_fixed'];
		  }
		}else{
		$finalProductDiscount=0;
		}
	   //$billArry['productDiscount']=$productDiscount;
	   $productArray2[0]['invoice_date']=$invoice['created'];
	   $productFinalArry[]=array_merge($productArray, $productArray2);
	}
	 if($invoice['payment_type']=='service'){
		if($patientDetail['patient_type']=='NORMAL'){
		   $therapyArry2=$this->Therapy_model->get_patient_service_by_invoice_id($invoice['id']); 
		 }else{						  
		  $therapyArry2=$this->Therapy_model->get_patient_therapy_by_invoice_id($invoice['id']);
		 }
	   $serviceDiscount=$this->Discount_approval_model->get_patient_invoice_service_discount($invoice['id']);
	   if($serviceDiscount['discount_percentage']!='' || $serviceDiscount['discount_fixed']!='') {
		  if($serviceDiscount['discount_percentage']!=''){
		   $totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
		   $finalServiceDiscount+=round($totalDiscount, 2);
		 }
		  if($serviceDiscount['discount_fixed']!='') {  
			$finalServiceDiscount+=$serviceDiscount['discount_fixed'];
		  }
		}else{
		$finalServiceDiscount=0;
		}
	   //$billArry['serviceDiscount']=$serviceDiscount;
	   //$therapyArry2[1]['invoice_date']=$invoice['created'];
	   $therapyFinalArry[]=array_merge($therapyArry, $therapyArry2);
	}
	 if($invoice['payment_type']=='consultation'){
	   $invoiceFinalArry[]=array_merge($invArry, $invoice);
	}
	
}
if(!empty($invoiceArray)){
	$billArry['patient_id']=$appointment['id'];
	$billArry['type']=$appointment['type'];

	$billArry['therapyDetail']=$therapyFinalArry;
	$billArry['productDetail']=$productFinalArry;
	$billArry['patientDetail']=$patientDetail;
	$billArry['branchDetail']=$branchDetail;
	$billArry['invoiceDetail']=$invoiceFinalArry;
	$billArry['serviceDiscount']=$finalServiceDiscount;
	$billArry['productDiscount']=$finalProductDiscount;
	//echo "<pre>";
	//print_r($billArry); die;
	
   ob_start();
   include(APPPATH.'views/clinic/patient/daily_basis_product_summary_report.php');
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
}else{
echo "No Rrcord Found";	 
}

}

function progressNote($id=-1) {
     $branchId=$this->session->userdata('login_branch');
    $authorized       = getPatientAuthorized($id,$branchId);
    $data['authorized'] = $authorized;
    $data['proNote'] = $this->Patient_model->getProgressNote($id);
    $data['firstNoteCount'] = $this->Patient_model->getProgressFirstNoteCount($id);
    $data['_view'] = 'clinic/patient/progressNote';
    $this->load->view('layouts/clinic/body', $data);
}

    
 function addProgressnote($id = -1) {
    $firstNoteCount = $this->Patient_model->getProgressFirstNoteCount($id);
    if($firstNoteCount > 0){
        redirect('clinic/patient/progressNote/'.$id);
        exit();
    }
    $progressNote = $this->Patient_model->get_patient($id);
    $firstInvoice = $this->Patient_model->get_first_invoice($id);

    if ($this->input->post()) {
        // Prepare data to save
        
        
        $params = array(
            'branch_id' => html_escape($this->input->post('branch_id')),
            'bp' => html_escape($this->input->post('bp')),
            'pulse' => html_escape($this->input->post('pulse')),
            'temprature' => html_escape($this->input->post('temprature')),
            'before_therapy_remark' => html_escape($this->input->post('before_therapy_remark')),
            'after_therapy_condition' => html_escape($this->input->post('after_therapy_condition')),
            'pain_scale' => html_escape($this->input->post('pain_scale')),
            'advice' => html_escape($this->input->post('advice')),
            'patient_id' => html_escape($id),
            'uhid' => html_escape($progressNote['uhid']),
            'type' => html_escape($progressNote['type']),
            'invoice_id'=> $firstInvoice ? $firstInvoice->id : null
        );
        
        if($this->input->post('after_therapy_condition') == 'Other'){
            $params['after_therapy_condition_other'] = html_escape($this->input->post('after_therapy_condition_other'));
        }else{
            $params['after_therapy_condition_other'] = null;
        }
        //print_r($params); die;
        // Save progress note data
        $result = $this->Patient_model->saveProgressNote($params);

        if ($result) {
            redirect('clinic/patient/progressNote/'.$id);
            //redirect('clinic/patient/addProgressnote/'.$id);
        } else {
            //redirect('clinic/patient/progressNote/'.$id);
        }
    } else {
    	$data['id'] = $id;
        $data['_view'] = 'clinic/patient/addProgressnote';
        $this->load->view('layouts/clinic/body', $data);
    }
}

function updateProgressnote($patientID, $id = -1) {
	//echo "patient id: ".$patientID." and id is: ".$id; die;
    $progressNote = $this->Patient_model->getProgressNoteById($patientID,$id);
    
    //print_r($progressNote);die;
    
	$patientData = $this->Patient_model->get_patient($patientID);
	//echo "patient id: ".$patientData['uhid']; die;
    if (isset($id) && $id > 0) {
        // Prepare the parameters for the update
        $params = array(
            'branch_id' => html_escape($this->input->post('branch_id')),
            'bp' => html_escape($this->input->post('bp')),
            'pulse' => html_escape($this->input->post('pulse')),
            'temprature' => html_escape($this->input->post('temprature')),
            'before_therapy_remark' => html_escape($this->input->post('before_therapy_remark')),
            'after_therapy_condition' => html_escape($this->input->post('after_therapy_condition')),
            'pain_scale' => html_escape($this->input->post('pain_scale')),
            'advice' => html_escape($this->input->post('advice')),
            'patient_id' => html_escape($patientID), // Using patient_id from the progress note data
            'uhid' => html_escape($patientData['uhid']),
            'type' => html_escape($progressNote->type),
        );
        
        if($this->input->post('after_therapy_condition') == 'Other'){
            $params['after_therapy_condition_other'] = html_escape($this->input->post('after_therapy_condition_other'));
        }else{
            $params['after_therapy_condition_other'] = null;
        }
        //print_r($params); die;
        // Check if POST data is submitted
        if ($this->input->post()) {
        	//echo "id is: ".$id; die;
            // Perform the update operation
            $this->Patient_model->updateProgressNote($id, $params);
            redirect('clinic/patient/progressNote/'.$patientID);
        } else {
            // If no POST data, load the form view
            $data['_view'] = 'clinic/patient/updateProgressnote';
            $data['id'] = $id;
            $data['progressNote'] = $progressNote;
            $this->load->view('layouts/clinic/body', $data);
        }
    } else {
        // If $id is not provided, not valid, or progress note not found, redirect to the index page
        redirect('clinic/patient/progressNote/'.$patientID);
    }
}


 // * print progress notes
	//  * @param $export_type - PDF type 
 //     */
	function printProgressNote($patientID,$id=-1){ 
	    
	         $branchId=$this->session->userdata('login_branch');
            $authorized       = getPatientAuthorized($patientID,$branchId);
            
            if($authorized == 0){
                redirect('clinic/patient/progressNote/'.$patientID);
                exit;
            }
         	$progressNoteprint = $this->Patient_model->getProgressNoteById($patientID,$id);
         	$branchDetail=$this->Branch_model->get_branch($progressNoteprint->branch_id);
         	$patientcghs=$this->Patient_model->get_cghs_patient_details($patientID);
         	
         	//print_r($patientcghs);die;
         	$invoice_detail= $this->Patient_model->get_invoice_detail($id);
        //  	echo "<pre>";
        //  	print_r($patientcghs);die;

		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/patient/printProgressNote.php');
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
	
	function AllprintProgressNote($id=-1){ 
	    
	    $branchId=$this->session->userdata('login_branch');
            $authorized       = getPatientAuthorized($id,$branchId);
            
            if($authorized == 0){
                redirect('clinic/patient/progressNote/'.$id);
                exit;
            }
        $patient_detail=$this->Patient_model->get_cghs_patient_details($id);

	    $all_notes = $this->Patient_model->getProgressNote($id);

	    
			ob_start();
			include(APPPATH.'views/clinic/patient/all_printProgressNote.php');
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
	
	function daycare_active_export(){
	    $DaycareData = $this->Patient_model->active_daycare_clinic_patient_export();
	    //print_r($DaycareData);
	   	if (!empty($DaycareData)) {
	   	     $this->load->library('excel');
			 $objPHPExcel = new PHPExcel();
			 $objPHPExcel->setActiveSheetIndex(0);
			 // set Header
			 $objPHPExcel->getActiveSheet()->setTitle("PATIENT DAYCARE LIST");
			 $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
			 $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'NAME');
			 $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'GENDER');
			 $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PANEL');
			 $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'BRANCH');
			 $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'SCHEME TYPE');
			 $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DATE');
			 $rowCount = 2;
		 foreach ($DaycareData as $element) { 
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount,  $element['patient_name']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount,$element['gender']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount,$element['patient_panel']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['branch_name']);
			 $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['scheme_type']);
    	     $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
    		 $rowCount++;
		    }
		  	$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		  	ob_end_clean();
		    header("Content-Type: application/vnd.ms-excel");
		    header('Content-Disposition: attachment; filename="active_daycare_patient_report.xlsx"');
		    $objWriter->save('php://output');
    	}else{
    		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		redirect('clinic/report/index');
    	}  
					
				
	}	
	
	function ipd_active_export(){
	    $DaycareData = $this->Patient_model->active_ipd_clinic_patient_export();
	    //print_r($DaycareData);
	   	if (!empty($DaycareData)) {
	   	     $this->load->library('excel');
			 $objPHPExcel = new PHPExcel();
			 $objPHPExcel->setActiveSheetIndex(0);
			 // set Header
			 $objPHPExcel->getActiveSheet()->setTitle("PATIENT DAYCARE LIST");
			 $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
			 $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'NAME');
			 $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'GENDER');
			 $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PANEL');
			 $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'BRANCH');
			 $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'SCHEME TYPE');
			 $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DATE');
			 $rowCount = 2;
		 foreach ($DaycareData as $element) { 
			/*$element['scheme_type'] = ($element['scheme_type'] === 'cash') 
    ? 'Reimbursement' 
    : 'Cashless';*/
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount,  $element['patient_name']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount,$element['gender']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount,$element['patient_panel']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['branch_name']);
			 $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['scheme_type']);
    	     $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
    		 $rowCount++;
		    }
		  	$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		  	ob_end_clean();
		    header("Content-Type: application/vnd.ms-excel");
		    header('Content-Disposition: attachment; filename="active_ipd_patient_report.xlsx"');
		    $objWriter->save('php://output');
    	}else{
    		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		redirect('clinic/report/index');
    	}  
					
				
	}
	
		 /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
        function photo($id=-1){	 
        if(isset($_POST) && count($_POST) > 0){
            $createdDate = html_escape($this->input->post('created_at'));
            $this->db->where('patient_id', $id);
            $this->db->where('DATE(created_at)', $createdDate);
            $getPhoto = $this->db->get('patient_photo')->row_array();
            if(empty($getPhoto)){
            $patient = $this->Patient_model->get_patient($id);
            if($_POST['image']){
            $imageData = $_POST['image'];
    	    $image_parts = explode(";base64,", $imageData);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $fileName = $patient['uhid'].'_'.uniqid().'.jpg';
            $file = './public/patientPhoto/' . $fileName;
            file_put_contents($file, $image_base64);
            $awsFolder='hiims/patient_photo/'; 
           $uploadedFilePath='https://admin.hiims.in/public/patientPhoto/'.$fileName;
            $response=$this->s3buckets->uploadUrlS3Buckets($uploadedFilePath,$awsFolder);
              if($response->success==1){
               $imageName = $response->data->fileName;
                 $params = array(
        		'patient_id' => $patient['id'],
        		'uhid' => $patient['uhid'],
        		'branch_id' => $patient['branch_id'],
        		'photo' => $imageName,
                'patient_type' => $patient['type'],
                'is_aws' => 'yes',
                'created_at' =>$createdDate.' '.date("H:i:s")
        		 );
        		 $patient_id = $this->Patient_model->add_patient_photo($params);
        		 unlink($file);
                 redirect('clinic/patient/photo/'.$id);   
    		    }else{
    		     $params = array(
        		'patient_id' => $patient['id'],
        		'uhid' => $patient['uhid'],
        		'branch_id' => $patient['branch_id'],
        		'photo' => $fileName,
                'patient_type' => $patient['type'],
                'is_aws' => 'no',
                'created_at' =>$createdDate.' '.date("H:i:s")
        		 );
        		 $patient_id = $this->Patient_model->add_patient_photo($params);
        		 redirect('clinic/patient/photo/'.$id);   
    		    }
        }elseif($_FILES['patientImage']['name']){
             $awsFolder='hiims/patient_photo/';    
             $uploadedFilePath = $_FILES['patientImage']['tmp_name']; 
             $fileName = $_FILES['patientImage']['name'];
             $response= $this->s3buckets->uploadS3Buckets($uploadedFilePath,$fileName,$awsFolder);
             if($response->success==1){
               $imageName = $response->data->fileName;
                 $params = array(
        		'patient_id' => $patient['id'],
        		'uhid' => $patient['uhid'],
        		'branch_id' => $patient['branch_id'],
        		'photo' => $imageName,
                'patient_type' => $patient['type'],
                'is_aws' => 'yes',
                'created_at' =>$createdDate.' '.date("H:i:s")
        		 );
        		 $patient_id = $this->Patient_model->add_patient_photo($params);
                  redirect('clinic/patient/photo/'.$id);   
    		    }
				else{
				 $config['upload_path']   = './public/patientPhoto/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 2048; // 2MB
                $config['file_name']     = $patient['uhid'] . '_' . uniqid();
                $this->load->library('upload', $config);
                if (!$this->upload->do_upload('patientImage')) {
                    $error = $this->upload->display_errors();
                    echo $error; // or return JSON
                } else {
                    $uploadData = $this->upload->data();
                    $fileName   = $uploadData['file_name'];
                  
                }
    		     $params = array(
        		'patient_id' => $patient['id'],
        		'uhid' => $patient['uhid'],
        		'branch_id' => $patient['branch_id'],
        		'photo' => $fileName,
                'patient_type' => $patient['type'],
                'is_aws' => 'no',
                'created_at' =>$createdDate.' '.date("H:i:s")
        		 );
				 $patient_id = $this->Patient_model->add_patient_photo($params);
                 redirect('clinic/patient/photo/'.$id); 
				}
            }else{  
    	       $this->session->set_flashdata('error', 'No image found'); 
    	       redirect('clinic/patient/photo/'.$id);
    	    }
    	    
            }else{  
		    $this->session->set_flashdata('error', 'Image already added'); 
	        redirect('clinic/patient/photo/'.$id); 
             }
            }else{  
    		    $data['patient'] = $this->Patient_model->get_patient($id);
    		    $data['patient_photo'] = $this->Patient_model->get_patient_photos($id);
                $data['_view'] = 'clinic/patient/pateint_photo';
                $this->load->view('layouts/clinic/body',$data);
            }
        
    }
    
    function photo_delete($id=-1){
        $getPhoto = $this->db->get_where('patient_photo',array('id'=>$id))->row_array();
         if(!empty($getPhoto)){
             //$filename = FCPATH.'public/patientPhoto/'.$getPhoto['photo']; 
             //if(file_exists($filename))
               // {
                 //unlink($filename);
                 $this->db->where('id', $id);
                 $this->db->delete('patient_photo');
                 $this->db->delete('patient_photo',array('id',$id));
                 //echo $this->db->last_query();
                 $this->session->set_flashdata('success', 'Image deleted successfully'); 
	             redirect('clinic/patient/photo/'.$getPhoto['patient_id']);
                //}else{
                // $this->session->set_flashdata('error', 'No image found'); 
	            // redirect('clinic/patient/photo/'.$getPhoto['patient_id']);  
                //}
         }else{
          $this->session->set_flashdata('error', 'No image found'); 
	      redirect('clinic/patient/photo/'.$getPhoto['patient_id']);  
         }
    }
    
     /**
	 * Index Page for this controller for panel patient photo download.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function photo_download($id=-1){	 
        $patientPhoto = $this->Patient_model->get_patient_photos($id);
        if($patientPhoto){
            $branchID=$patientPhoto[0]['branch_id'];
            $branchDetail=$this->Branch_model->get_branch($branchID);
            //echo "<pre>"; print_r($branchDetail); die;
            ob_start();
    		include(APPPATH.'views/clinic/patient/photo_download_report.php');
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
        }else{
            echo "No Record Found";
        }
    }

    	 /**
     *  panel patient payment recieved List
     */
	 function payment_detail(){ 
	     $userID=$this->session->userdata("id");
	      if(isset($_POST['patient_search'])=='search' && count($_POST) > 0){
	        $params = array(
                'uhid' => html_escape($this->input->post('uhid')),
                'from_date' => html_escape($this->input->post('from_date')),
                'to_date' => html_escape($this->input->post('to_date'))
                );
          $data['patient']=$this->Patient_model->get_panel_patient_paymeny_list($params);
	     }elseif(isset($_POST['patient_id'])>0 && count($_POST) > 0){     
	        $params = array(
                'patient_id' => html_escape($this->input->post('patient_id')),
                'patient_uhid' => html_escape($this->input->post('patient_uhid')),
                'pulse' => html_escape($this->input->post('pulse')),
                'upload_date' => html_escape($this->input->post('upload_date')),
                'upload_amount' => html_escape($this->input->post('upload_amount')),
                'recieve_date' => html_escape($this->input->post('recieve_date')),
                'recieve_amount' => html_escape($this->input->post('recieve_amount')),
                'tds_amount' => html_escape($this->input->post('tds_amount')),
                'utr_number' => html_escape($this->input->post('utr_number')),
				'discount'   => html_escape($this->input->post('discount') ?? null),
                'remark' => html_escape($this->input->post('remark'))
                );
        	 $patient_id = $this->Patient_model->update_panel_patient_payment($params);
    	    $this->session->set_flashdata('success', 'record updated successfully'); 
	        redirect('clinic/patient/payment_detail'); 
	     }else{ 
	      $params = array();      
	      $data['patient']=$this->Patient_model->get_panel_patient_paymeny_list($params);
	     }
	   	 $data['_view'] = 'clinic/patient/panel_payment_detail';
		 $this->load->view('layouts/clinic/body',$data);
	   
	}
	
		public function panel_payment_excel_upload(){
	      if(isset($_POST) && count($_POST) > 0){ 
    		$path = "./public/uploads/";
    		require_once APPPATH . "/third_party/PHPExcel.php";
    		$config['upload_path'] = $path;
    		$config['allowed_types'] = 'xlsx|xls|csv';
    		$config['remove_spaces'] = TRUE;
    		$this->load->library('upload', $config);
    		$this->upload->initialize($config);            
    		if (!$this->upload->do_upload('camp_file')) {
    		 $error = array('error' => $this->upload->display_errors());
    		}else{
    		 $data = array('upload_data' => $this->upload->data());
    		}
    		if(empty($error)){
    		if (!empty($data['upload_data']['file_name'])) {
    		 $import_xls_file = $data['upload_data']['file_name'];
    		} else {
    		 $import_xls_file = 0;
    		}
    		 $inputFileName = $path . $import_xls_file;
    		try {
    		 $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
    		 $objReader = PHPExcel_IOFactory::createReader($inputFileType);
    		 $objPHPExcel = $objReader->load($inputFileName);
    		 $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
    		 //print_r($allDataInSheet); die;
    		 $userID=$this->session->userdata("id");
    		 $flag = true;
            foreach ($allDataInSheet as $key=>$value){
    		  if($flag){
    		   $headArray=$value;
    		   $flag =false;
    		   continue;
    		  }
    		  if(!empty(trim($value['A'])) && !empty(trim($value['B']))){
    		      $resultExist = $this->db->get_where('panel_patient_payment_detail',array('patient_id'=>trim($value['A']),'uhid'=>trim($value['B'])))->row_array();
    		      if(empty($resultExist)){
    		          $params = array('patient_id' => trim($value['A']),'uhid' => trim($value['B']));
    		          $paymentDetail=$this->Patient_model->get_panel_patient_payment_detail($params);
    		          $date = DateTime::createFromFormat('d/m/Y', trim($value['F']));
                       $recieveDate = $date->format('Y-m-d');
    		           $newParams = array(
                        'patient_id' => $paymentDetail['patient_id'],
                        'branch_id' => $paymentDetail['branch_id'],
                        'uhid' => $paymentDetail['uhid'],
                        'panel' => $paymentDetail['patient_panel'],
                        'discharge_date' => $paymentDetail['discharge_date'],
                        'bill_amount' => $paymentDetail['bill_amount'],
                        'upload_date' => date('Y-m-d'),
                        'upload_amount' => $paymentDetail['bill_amount'],
                        'recieve_date' => $recieveDate,
                        'recieve_amount' => trim($value['C']),
                        'tds_amount' => trim($value['D']),
                        'utr_number' => trim($value['E']),
                        'remark' => 'Upload by excel',
                        'added_by' => $userID
                        );
    		           $result = $this->db->insert('panel_patient_payment_detail',$newParams);
    		      }else{
    		          $resultNotFound.=$value['A']. ','; 
    		      }
    		      
    		  }
    		  
             }
             if($resultNotFound){
              $resultNotFound = trim($resultNotFound, ',');    
              $this->session->set_flashdata('success', 'Record uploaded successfully <br> but Some of Patient id not uploaded <br>'.$resultNotFound); 
	          redirect('clinic/patient/payment_detail');
             }else{
              $this->session->set_flashdata('success', 'Record uploaded successfully'); 
	          redirect('clinic/patient/payment_detail');   
             }
    		}catch (Exception $e) {
    		 die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME).'": ' .$e->getMessage());
    		 }
    	  }
    	}
	  }

	  public function therapy_approval(){
	      $patient_id = html_escape($this->input->post('patient_id'));
	      if($patient_id){
	         $addedBy=$this->session->userdata('id');
	         $params=array('therapy_approval'=>'yes','therapy_approved_by'=>$addedBy);   
	         $this->db->where('id',$patient_id);
             $status = $this->db->update('patient ',$params);
             $this->session->set_flashdata('success', 'Therapy approval added successfully');
			 redirect('clinic/patient/details/'.$patient_id);
	      }
	  }

	         	 /**
     *  panel patient payment recieved List
     */
	 function panel_payment($id){ 
	     $userID=$this->session->userdata("id");
	     if(isset($_POST['patient_id'])>0 && count($_POST) > 0){
	        $params = array(
                'patient_id' => html_escape($this->input->post('patient_id')),
                'patient_uhid' => html_escape($this->input->post('patient_uhid')),
                'upload_date' => html_escape($this->input->post('upload_date')),
                'upload_amount' => html_escape($this->input->post('upload_amount')),
                'recieve_date' => html_escape($this->input->post('recieve_date')),
                'recieve_amount' => html_escape($this->input->post('recieve_amount')),
                'tds_amount' => html_escape($this->input->post('tds_amount')),
                'utr_number' => html_escape($this->input->post('utr_number')),
                'remark' => html_escape($this->input->post('remark'))
                );
        	$patient_id = $this->Patient_model->update_panel_patient_payment($params);
    	    $this->session->set_flashdata('success', 'record updated successfully'); 
	        redirect('clinic/patient/panel_payment/'.$params['patient_id']); 
	     }else{ 
	      $data['patient']=$this->Patient_model->get_panel_patient_payment($id);
	     }
	   	 $data['_view'] = 'clinic/patient/panel_payment';
		 $this->load->view('layouts/clinic/body',$data);
	   
	}
	  /**
     *  patient Billing Details
	 * @param $id - primary key to get record
	 *
     */
	 function bill_tpa($id=-1){   
      $params = array(
			 'title' => html_escape($this->input->post('title')),
			 'price' => html_escape($this->input->post('price')),
			 'mode' => html_escape($this->input->post('payment_mode')),
			 'payment_method' => html_escape($this->input->post('payment_method')),
			 'transaction_id' => html_escape($this->input->post('transaction_id')),
			 'transaction_date' => html_escape($this->input->post('transaction_date')),
			 'remark' => html_escape($this->input->post('remark')),		
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);	
			//$patientPayment=$this->Payment_model->get_patient_payment($id);
		    if(isset($_POST) && count($_POST) > 0){
				$params['uhid'] = $data['patient']['uhid'];
				$params['patient_id'] = $data['patient']['id'];
				$params ['patient_type'] = $data['patient']['type'];
				$params ['status'] = 'paid';
				 if($this->session->userdata('id')){
				  $useID=$this->session->userdata('id');
				  $params['added_by']=$useID;
				 }
				 //print_r($params); die;
			     $this->Payment_model->add_patient_payment($params);
				 $this->session->set_flashdata('success', 'Payment Added to patient successfully');
                redirect('clinic/patient/bill_tpa/'.$id);
            }else{ 
                $data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
			    $data['_view'] = 'clinic/patient/bill_tpa';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    }
	function service_tpa_list($patient_id){
		$totalService = html_escape($this->input->post('total_service'));
		$paramss = array(
		   'doctor_id' => html_escape($this->input->post('doctor_id')),
		   'service_category' => 'SERVICE',
		   'service_subcategory' => html_escape($this->input->post('service_subcategory')),
		   'service_id' => html_escape($this->input->post('service_id')),
		   'time_slot' => html_escape($this->input->post('time_slot')),
		   'therapist_remark' => html_escape($this->input->post('remark')),
		);

	   if(isset($patient_id) && $patient_id>0){

		  $data['patient'] = $this->Patient_model->get_patient_details($patient_id);
		  $data['services'] = $this->Therapy_model->get_patient_therapy_list($patient_id);
		  
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  if(isset($_POST) && count($_POST) > 0){
			
			$countServices = array_sum($_POST['total_service']) + $_POST['alreadyAddedServices'];
			// dd(MAX_ADDABLE_SERVICES);
			 if($countServices > MAX_ADDABLE_SERVICES){
				$MAX_ADDABLE_SERVICES = MAX_ADDABLE_SERVICES;
			 	_setAlert('error_flash', "You can only add up to {$MAX_ADDABLE_SERVICES} services.", 1);
			 }

			  $success=true;
			  for($i=0;$i<count($paramss['doctor_id']);$i++){
					$no_of_therapy 					= $_POST['total_service'][$i];
					$params['doctor_id'] 			= $this->input->post('doctor_id')[$i];
					$params['therapy_category'] 	= $this->input->post('service_subcategory')[$i];
					$params['therapy_id'] 			= $this->input->post('service_id')[$i];
					$params['therapy_date'] 		= $this->input->post('time_slot')[$i];
					$params['therapy_type'] 		= 'paid';
					$params['therapist_remark'] 	= $this->input->post('remark')[$i];
					$params['patient_id']			= $data['patient']['id'];
					$params['added_by'] 			= $loginUserID;
					$params['group_id'] 			= $UserGroupID;
					$params['uhid'] 				= $data['patient']['uhid'];
					$params['branch_id'] 			= $data['patient']['branch_id'];
					$params['status'] 				= 'completed';
					$params['patient_type'] 		= $data['patient']['type'];
					//$serviceData=$this->Therapy_model->get_tpa_therapy_id($params['therapy_id']);
					//dd($params);
					$serviceData=$this->Therapy_model->get_therapy_id($params['therapy_id']);
					//$serviceData=$this->Therapy_model->get_service($params['therapy_id']);
					
				   if(!empty($serviceData)){

				   //$params['therapy_name']=$serviceData['name'];

					$params['therapy_name']=$serviceData['medicine_name'];
					$params['prodcode']=$serviceData['product_code'];
					$params['hsn_code']=$serviceData['hsn_code'];
					if(!empty($this->input->post('tpa_therapy_price')[$i])){
					$params['therapy_price'] = $this->input->post('tpa_therapy_price')[$i];
					}else{
					$params['therapy_price']=$serviceData['price'];
					}
					//$params['therapy_price']=$serviceData['price'];
					//$params['prodcode']=$serviceData['prodcode'];
					//$params['hsn_code']=$serviceData['hsn_code'];

					
				   }

				   for($j=0;$j<$no_of_therapy;$j++){
					  $serviceID=$this->Patient_model->add_patient_therapy($params);
				   }

				  if(!$serviceID){
					  $success=false;
				  }
			  }

			  if($success){
					$this->session->set_flashdata('success', 'Service added to patient successfully');
					redirect('clinic/patient/service_tpa_list/'.$patient_id);
			  }else{
				  echo "no";
			  }

		  }else{
			$data['_view'] = 'clinic/patient/service_tpa_list';
             $this->load->view('layouts/clinic/body',$data);
		  }
	   }
	 }
	     /**
     * Deleting therapy
	 * @param $id - primary key to delete record
	 *
     */
    function therapy_tpa_delete($id=-1){
		if($id>0){
		 $therapy = $this->Therapy_model->get_patient_therapy_byid($id);
		  if($therapy['id']>0){
		  $delTherapy = $this->Therapy_model->patient_therapy_delete($id);
		  //Admin logs start
		    $patient = $this->Patient_model->get_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $therapyId=$therapy['therapy_id'];
			 $therapyName=$therapy['therapy_name'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_US
			 
			 
			 
			 
			 
			 ER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient tpa therapy deleted successfully');
          redirect('clinic/patient/service_tpa_list/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }
	function add_patient_tpa_discount(){  
		  $patient_id = html_escape($this->input->post('patient_discount_id'));
		  $discountFrom = html_escape($this->input->post('discount_from'));
		  $params = array(
		  'patient_id' => html_escape($this->input->post('patient_discount_id')),
		  'discount_type' => html_escape($this->input->post('patient_discount_type')),
		  'total_amount' => html_escape($this->input->post('total_amount')),
		  'discount_percentage' => html_escape($this->input->post('discount_percentage')),
		  'discount_fixed' => html_escape($this->input->post('discount_fixed')),
		  'patient_type' => 'ipd',
		  'discount_remark' => html_escape($this->input->post('discount_remark')),
		  'branch_id' => html_escape($this->input->post('patient_branch'))
		);
		
		if(isset($_POST) && count($_POST) > 0){
			$discountData = $this->Patient_model->get_patient_discount($params);
			//print_r($discountData); die;
		    if(empty($discountData)){			
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');	
			$branchId=$this->session->userdata('login_branch');	
		   // $params ['branch_id'] = $branchId;
			$params['added_by']     = $loginUserID;
			$params['approved_by']  = $loginUserID;
			$params['group_id']     = $UserGroupID;
			$params['status']       = 'approved';
			
			$patientDiscountID=$this->Patient_model->add_patient_discount($params);
			if($patientDiscountID){
			    $patientDetail = $this->Patient_model->get_patient($patient_id);	
			 //Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$patient_id;
			 $discount_type=$params['discount_type'];
			 $discount=$params['discount_percentage'] ? $params['discount_percentage']."%" : "RS.".$params['discount_fixed'];
			 $branchId=$patientDetail['branch_id'];
			 $uhid=$patientDetail['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added discount for patient id:-$patientId and UHID:-<b>{$uhid}</b> and Discount on:-<b>{$discount_type}</b> and discount:-<b>{$discount}</b> created on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Discount Added','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			  //Admin logs end
			}
			$this->session->set_flashdata('success', 'Discount added to patient successfully');
			redirect('clinic/patient/bill_tpa/'.$patient_id);
		  }else{
		    $this->session->set_flashdata('error', 'Discount already added to patient');
			redirect('clinic/patient/bill_tpa/'.$patient_id);
		  }
		}
       	
	}
	/**
     * print patient care bill
	 * @param $export_type - PDF type 
     */
	function print_patient_tpa_care_bill($patient_id=-1){ 
	        $branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
		    $UserGroupID=$this->session->userdata('group_id');
			
			$payment_mode =html_escape($this->input->post('payment_mode'));
			$payment_method =html_escape($this->input->post('payment_method'));
			$transaction_id =html_escape($this->input->post('transaction_id'));
			$transation_date =html_escape($this->input->post('transation_date'));
		    $payment_remark =html_escape($this->input->post('payment_remark'));
			$invoice_date =html_escape($this->input->post('invoice_date'));
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
		  
         	//$getPatientPackage = $this->Package_model->get_patient_package_with_detail($patient_id);
			$PatientServices = $this->Therapy_model->get_patient_extra_therapy($patient_id);
			
			if(!empty($PatientServices)){
			$patientDiscount=$this->Discount_approval_model->get_patient_service_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
			$totalServicesPrice=0; 
			$totalQty=0;
			$orderArr1=array();
			foreach($PatientServices as $Service){ 
	         $serviceTotal=$Service['total']*$Service['therapy_price']; 
			 $totalServicesPrice = $totalServicesPrice + $serviceTotal;
			 $totalQty+=$Service['total'];
			} 
			if(!empty($patientDiscount)){ 	 
			  if($patientDiscount['discount_percentage']){
			   $disPercentage = $patientDiscount['discount_percentage'];	  
			   $totalDiscountPrice= $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
			  }else{
			   $disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;	  
			   $totalDiscountPrice=$patientDiscount['discount_fixed']; 
			  }
			}else{ 
			 $disPercentage=0;
			 $totalDiscountPrice=0; 
			}
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
			
			 if(empty($invoice_date)){
             $invoice_date= date('Y-m-d');
			 }				
		    $newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id']=$patientDetails['id'];
			$invoice['branch_id']=$branchDetail['id'];
			$invoice['uhid']=$patientDetails['uhid'];
			$invoice['patient_name']=$patientDetails['patient'];
			$invoice['patient_location']=$patientDetails['state'];
			$invoice['patient_address']=$patientDetails['address'];
			$invoice['billing_location']=$patientDetails['address'];
			$invoice['company_initials']='JS';
			$invoice['year']=date('Y');
			$invoice['month']=date('m');
			$invoice['serial_no']=$newSerialNo;
			$invoice['payment_type']='service';
			$invoice['payment_status']='paid';
			$invoice['amount_with_tax']=$totalPayable;
			$invoice['amount_without_tax']=$totalPayable;
			$invoice['discount']=$totalDiscountPrice;
			$invoice['patient_type']='non_opd';
			$invoice['added_by'] = $loginUserID;
			$invoice['created']=$invoice_date.' '.date('H:i:s');
			$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($invoiceID){
			 if(!empty($patientDiscount)){
			  $updInvoice=array('invoice_id'=>$invoiceID);
			  $this->Discount_approval_model->update_discount_approval($patientDiscount['id'],$updInvoice);
			 }
			 //$PatientPayment=array('uhid'=>$patientDetails['uhid'],'patient_id'=>$patient_id,'title'=>'Service Bill Payment','price'=>$totalPayable,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>$patientDetails['type'],'invoice_id'=>$invoiceID,'remark'=>$payment_remark,'added_by'=>$loginUserID,'group_id'=>$UserGroupID);
			 //$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
			
			$PatientServiceList = $this->Therapy_model->get_patient_extra_therapy_list($patient_id);
			 $thrInvoice=array('invoice_id'=>$invoiceID);
		     foreach($PatientServiceList as $Service){ 
		      $this->Therapy_model->update_patient_therapy($Service['id'],$thrInvoice);
		     }
				
			}
			
			redirect('clinic/invoice/service_export/'.$invoiceID);
			}	
			
	   
	}
	/**
	 * List Page for TPA patient.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function tpa(){
	    $data['patient'] = $this->Patient_model->get_limit_tpa_patient();
		$layout = 'layouts/clinic/body';
		$data['_view'] = 'clinic/patient/tpa';
        $this->load->view($layout, $data);
        
    }
	/**
     * Search TPA patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_tpa(){
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');

			 $branch_id =$this->input->post('branch_id');
		//	$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;

			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}else{

		//	$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
		}

        $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name');
        $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
        $this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
        $this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'left');
		$this->db->join('patient_room', 'patient_room.patient_id=patient.id AND patient_room.status="active"', 'LEFT');
		if(!empty($this->input->post('branch_id'))){
         $this->db->where('patient.branch_id', $this->input->post('branch_id'));		
	    }
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		// if(!empty($branch_id)){
        // $this->db->where('patient.branch_id', $branch_id);
		// }
	    if(!empty($doctor_id)){
        $this->db->where('patient.doctor_id', $doctor_id);
		}
	    if(!empty($uhid)){
         $this->db->where('patient.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('registration.contact_number', $contact_number);
		}

		 if(!empty($from_date)){
		  $this->db->where('patient.created_at >=', $from_date." 00:00:00");
		 }
		 if(!empty($to_date)){
		  $this->db->where('patient.created_at <=', $to_date." 23:59:59");
		 }
        //$this->db->where('patient.patient_panel','TPA (Private Insurance)');
		$this->db->where_in('patient.patient_panel',['TPA (Private Insurance)', 'TPA']);
		$this->db->where_in('registration.patient_type',['TPA (Private Insurance)', 'TPA']);	
		$this->db->where('patient.status','active');
		$this->db->where('patient_package.status','active');
		$this->db->where('patient_room.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->order_by('patient.id', 'desc');
        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$layout = 'layouts/clinic/body';
		$data['_view'] = 'clinic/patient/tpa';
        $this->load->view($layout, $data);
	}
	function lab_tpa($patient_id){
		$userID = $this->session->userdata('id');
		$data['patient'] = $this->Patient_model->get_patient_details($patient_id);
		$this->load->model('Lab_test_model');
		$data['available_tests'] = $this->Lab_test_model->get_all_tests();
		$data['lab_tests_list'] = $this->Lab_test_model->get_tpa_bill_listing_patient_lab_tests($patient_id);
		
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
        
        $test_ids = $this->input->post('test_id');
        $statuses = $this->input->post('status');
        $test_results = $this->input->post('test_result');

        if (!empty($test_ids)) {
            foreach ($test_ids as $key => $test_id) {
                $insert_data = array(
                    'patient_id' => $patient_id,
                    'test_id' => $test_id,
                    'test_result' => isset($test_results[$key]) ? $test_results[$key] : '',
                    'status' => isset($statuses[$key]) ? $statuses[$key] : 'pending',
					'added_by' => isset($userID) ? $userID : null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                $this->db->insert('patient_lab_tests', $insert_data);
            }

            $this->session->set_flashdata('success', 'Lab tests added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please select at least one test.');
        }

        redirect('clinic/patient/lab_tpa/'.$patient_id);
    }
		$layout = 'layouts/clinic/body';
		$data['_view'] = 'clinic/patient/lab_test_list';
		$this->load->view($layout, $data);
	}
	public function lab_test_export($id = null) {
    
    $labTestDetail = $this->Lab_test_model->get_patient_lab_tests_id($id);
	$test_id    = $labTestDetail['test_id'];
	$patient_id = $labTestDetail['patient_id'];
	
	$patientDetail = $this->Patient_model->get_patient_details($patient_id);
	$branchDetail = $this->Branch_model->get_branch($patientDetail['branch_id']);
	// Get lab test details for the patient
    $labTests = $this->Lab_test_model->get_labtest($test_id); // create this method in model
	if (!$labTests) {
        show_error('Lab Test not found');
    }

    
    $data['labTestDetail'] = $labTestDetail;
    $data['labTests'] = $labTests;
    $data['branchDetail'] = $branchDetail;
    $data['patientDetail'] = $patientDetail;

    // Prepare invoice/reference number if needed
	$year = date('Y',strtotime($labTestDetail['created_at']));
	$month = date('m',strtotime($labTestDetail['created_at']));
    $invoiceSrNumber = $patientDetail['uhid'].'/'.$year.'/'.$month;
    $data['invoiceSrNumber'] = $invoiceSrNumber;

    // Generate the PDF
    ob_start();
    include(APPPATH.'views/clinic/patient/patient_lab_test_invoice.php');
    $html = ob_get_clean();

    include(APPPATH."third_party/mpdf60/mpdf.php");
    $mpdf = new mPDF('', 'A4');
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->autoScriptToLang = true;
    $mpdf->baseScript = 1;
    $mpdf->autoVietnamese = true;
    $mpdf->autoArabic = true;
    $mpdf->autoLangToFont = true;
    $mpdf->setAutoBottomMargin = 'stretch';

    $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html);

    // Output PDF to browser
    $mpdf->Output();
    exit;
	}
	/**
     * print tpa patient care bill
	 * @param $export_type - PDF type 
     */

		function print_tpa_patient_product_bill($patient_id=-1){
		

			__checkWalletExist($_POST);

			$order_date      = $_POST['invoice_date']??'';
			$order_date = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('h:i:s');
			$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('h:i:s'):date('Y-m-d h:i:s');
			$_POST['isNonMedicine'] = $_POST['isNonMedicine']??0;
			
			$branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
			$doctorID=$patientData['doctor_id'];
				//$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id);
			$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id, $_POST['isNonMedicine']);
			
			$patientDiscount= $this->Discount_approval_model->get_patient_product_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			// if(empty($patientDetails['address']) || empty($patientDetails['area_id'])){
			// 	$this->session->set_flashdata('warning', 'Please Update Patient Address before create order');
			// 	redirect('clinic/patient/bill_tpa/'.$patient_id);	
			// }
			
			$PatientProduct['patientDetails']=$patientDetails;
			$totalWithGST=0;
			$totalWithoutGST=0;
			$totalTax=0;
			$orderArr1=array();
			$totalQty=0;
			foreach($PatientMedicine as $PtMedicine){ 
				if($PtMedicine['barcode_applicable']=='Y'){
					$barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($PtMedicine['id']);
					foreach($barcodeDetail as $barcode){
						$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>1,'barcode'=>$barcode['barcode']);
						$orderArray[]=array_merge($orderArr1, $orderArr2);
					}				
				}else{
					$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>$PtMedicine['qty'],'barcode'=>''); 
					$orderArray[]=array_merge($orderArr1, $orderArr2);
				}
				
					if($PtMedicine['medicine_type']=='free'){
						$withGSTotal=0;
					}else{
						$withGSTotal=$PtMedicine['total_with_gst']- $disAmount;
					}
					$totalWithGST+=$withGSTotal;
					$gstRate=$PtMedicine['gst_rate'];
					$totalGST= number_format($withGSTotal-($withGSTotal*(100/(100+$gstRate))),2);
					$totalTax+=$totalGST;
					$totalQty+=$PtMedicine['qty'];
			}
			 
			if($patientDiscount['discount_percentage']>0){
				$disPercentage = $patientDiscount['discount_percentage'];
				$disAmount = $totalWithGST * ($patientDiscount['discount_percentage'] / 100);
			}elseif($patientDiscount['discount_fixed']>0){
				$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalWithGST;
				$disAmount=$patientDiscount['discount_fixed'];
			}else{
				$disAmount=0; 
			}
        	
			$totalWithGST = $this->Order_model->number_decimal_format($totalWithGST);
			$totalTax = $this->Order_model->number_decimal_format($totalTax);


			//add code for patient therapy
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
		  
         	//$getPatientPackage = $this->Package_model->get_patient_package_with_detail($patient_id);
			$PatientServices = $this->Therapy_model->get_patient_extra_therapy($patient_id);
			$totalPayable = 0;
			if(!empty($PatientServices)){
				$patientDiscountService=$this->Discount_approval_model->get_patient_service_discount($patient_id);
				$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
				$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
				$totalServicesPrice=0; 
				$totalQty=0;
				$orderArr1=array();
				foreach($PatientServices as $Service){ 
					$serviceTotal=$Service['total']*$Service['therapy_price']; 
					$totalServicesPrice = $totalServicesPrice + $serviceTotal;
					$totalQty+=$Service['total'];
				} 
			if(!empty($patientDiscountService)){ 	 
			  if($patientDiscountService['discount_percentage']){
			   		$disServicePercentage = $patientDiscountService['discount_percentage'];	  
			   		$totalDiscountPrice= $totalServicesPrice * ($patientDiscountService['discount_percentage'] / 100);
			  }else{
			   		$disServicePercentage = ($patientDiscountService['discount_fixed'] * 100) / $totalServicesPrice;	  
			  	 	$totalDiscountPrice=$patientDiscountService['discount_fixed']; 
			  }
			}else{ 
			 		$disServicePercentage=0;
			 		$totalDiscountPrice=0; 
			}
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			
		}
		$labfeeAmount = 0;
		$labTestDetail = $this->Lab_test_model->get_patient_lab_tests_id($patient_id);
		foreach($labTestDetail as $labValue ){ 
			 $labfeeAmount = $labfeeAmount + $labValue['test_fee'];
		}
		$totalWithGST = $totalPayable + $totalWithGST + $labfeeAmount;
		//$totalWithGST = $totalPayable + $totalWithGST;

		$walletDiscount = discountCalculation($_POST['walletHistory'], $totalWithGST, $disAmount);
		if( $walletDiscount ){
			extract($walletDiscount);
		}
			
		$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
		$invoice['patient_id']=$patientDetails['id'];
		$invoice['branch_id']=$patientBranchID;
		$invoice['uhid']=$patientDetails['uhid'];
		$invoice['patient_name']=$patientDetails['patient'];
		$invoice['patient_location']=$patientDetails['state'];
		$invoice['patient_address']=$patientDetails['address'];
		$invoice['billing_location']=$patientDetails['address'];
		$invoice['company_initials']='JS';
		$invoice['year']=date('Y');
		$invoice['month']=date('m');
		$invoice['serial_no']=$newSerialNo;
		$invoice['payment_type']='service';
		$invoice['payment_status']='paid';
		$invoice['added_by']=$this->session->userdata('id');
		$invoice['amount_with_tax']=$totalWithGST;
		$invoice['amount_without_tax']=$totalWithGST-$totalTax;
		$invoice['discount']=$totalDiscountPrice;
		$invoice['gst_amount']=$totalTax;
		$invoice['patient_type']='non_opd';
		$invoice['created']=$order_date.' '.date('H:m:s');
			
			$newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($newInvoiceID>0){
			__payByWallet(array_merge($_POST, [
				"order_id" => $newInvoiceID,
				"invoice_id" => $newInvoiceID,
				"patient_uhid" => $patientDetails["uhid"]
			]));

			$insurance_company = $this->input->post('insurance_company');
			if ($insurance_company === 'other') {
				$insurance_company = trim($this->input->post('insurance_company_other'));
			}
			$payment['patient_id']=$patientDetails['id'];
		    $payment['uhid']=$patientDetails['uhid'];
			$payment['order_amount']=$totalWithGST;
			$payment['discount']=$totalDiscountPrice;
			$payment['recieved_amount']=$totalWithGST - $totalDiscountPrice;
			$payment['insurance_company']=$insurance_company;
			$payment['discount_type']=$patientDiscountService['discount_remark'];
			$payment['remark ']=trim($this->input->post('remarks'));
			$payment['invoice_id']=$newInvoiceID;
			$this->Payment_model->add_tpa_patient_payment($payment);
			
			$pmParams=array('invoice_id'=>$newInvoiceID);
			if(!empty($patientDiscount)){
				$this->Discount_approval_model->product_discount_update($patient_id,$pmParams);
			}	
			
			if(!empty($patientDiscountService)){
			  $updInvoice=array('invoice_id'=>$newInvoiceID);
			  $this->Discount_approval_model->update_discount_approval($patientDiscountService['id'],$updInvoice);
			}

			$PatientServiceList = $this->Therapy_model->get_patient_extra_therapy_list($patient_id);
			$thrInvoice=array('invoice_id'=>$newInvoiceID);
		    foreach($PatientServiceList as $Service){ 
		      $this->Therapy_model->update_patient_therapy($Service['id'],$thrInvoice);
		    }

			$labTestDetail = $this->Lab_test_model->get_patient_lab_tests_id($patient_id);
			foreach($labTestDetail as $labValue ){ 
				$this->Lab_test_model->update_patient_test((int)$labValue['id'],$thrInvoice);
			}
			

			$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
			$orderPrice=$totalWithGST-$disAmount;
				$orderId = null;
				
				$orderProductArr=array();
				foreach($PatientMedicine as $order){
				 $ordParam=array('patient_id'=>$patient_id,'product_id'=>$order['product_id'],'invoice_id'=>$newInvoiceID,'order_id'=>$orderId);
                 $this->Medicine_model->update_pateitn_medicine_order($ordParam);	
                
				   if($order['barcode_applicable']=='Y'){
					 $barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($order['id']);
					 foreach($barcodeDetail as $barcode){
					   $discount=($order['price_with_gst'] * $disPercentage) / 100;
				       $totalPrice=$order['price_with_gst'] - $discount;
				      if($order['medicine_type']=='free'){
 			             $productDiscount = $order['price_with_gst'];
					     $ProductPrice = 0;
					  }else{
					     $productDiscount= $discount;
					     $ProductPrice= $totalPrice;
					  }
				      $totalGST=  number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2); 
					  $medicineId = $order['medicine_id'];

					// Default values if not provided
					 $orderProductArr2=array('invoice_id'=>$newInvoiceID,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>$barcode['barcode'],'unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=>$totalGST);
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }				
				   }else{
					 for($i=1;$i<=$order['qty'];$i++){
                      $discount=($order['price_with_gst'] * $disPercentage) / 100;
				      $totalPrice=$order['price_with_gst'] - $discount;
				      if($order['medicine_type']=='free'){
 			           $productDiscount = $order['price_with_gst'];
					   $ProductPrice = 0;
					  }else{
					   $productDiscount=$discount;
					   $ProductPrice=$totalPrice;
					  }
					  $totalGST= number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2);
					  $medicineId = $order['medicine_id'];

					 // Default values if not provided 
					 $orderProductArr2=array('invoice_id'=>$newInvoiceID,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=> $totalGST); 
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }
				   }
			   
				}
				if(count($productArray)>0){
				 $this->Order_model->add_tpa_invoice_medicine($productArray);
				}
				if($patientDetails['branch_sms']!='off'){
					//Patient invoice msm with pdf link Start	 
					$invoiceid=base64_encode($invoice_id);
					$invoiceLink=APIBASEPATH.'order/tpa_invoice/'.$invoiceid;
					$sender = 'SHUDHI';
					$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
					$message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS";
					$mobile = $patientData['contact_number'];
					$tempId=1007155792736449505;
					//@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					// Patient invoice sms end
				}
               	redirect('clinic/invoice/tpa_service_export/'.$newInvoiceID);

			    
			}	
	   
	}

	public function get_lab_test_json($id = null) {
		if (!$id) {
			echo json_encode([]);
			return;
		}
		$row = $this->Lab_test_model->get_lab_test_by_id($id);
		if ($row) {
			// ensure returned as plain array / object JSON
			echo json_encode($row);
		} else {
			echo json_encode([]);
		}
	}
	public function lab_test_update() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('id', 'ID', 'required|integer');
        //$this->form_validation->set_rules('test_id', 'Test', 'required|integer');
        $this->form_validation->set_rules('status', 'Status', 'required');
        // additional validation as needed
    
        $patient_id = $this->input->post('patient_id');
    
        if ($this->form_validation->run() === FALSE) {
            // validation failed — redirect back with flash or show errors
            $this->session->set_flashdata('error', validation_errors());
            redirect('clinic/patient/lab_tpa/' . $patient_id);
            return;
        }
    
       $id = $this->input->post('id');
       if($id > 0){
			$test_id = !empty($this->input->post('test_id'))?$this->input->post('test_id'):'';
			$status = !empty($this->input->post('status'))?$this->input->post('status'):'';


			$data = [
				'test_result' => $this->input->post('test_result'),
				'updated_at' => date('Y-m-d H:i:s') // if you use modified field
			];
			if(!empty($status) || !empty($test_id)){
				if(!empty($status)){
					$data['status'] = $status;
				}	
				if(!empty($test_id)){
					$data['test_id'] = $test_id;
				}	
				$updated = $this->Lab_test_model->update_lab_test($id, $data);
			}
		}
    	if ($updated) {
            $this->session->set_flashdata('success', 'Lab test updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Unable to update the lab test.');
        }
    	redirect('clinic/patient/lab_tpa/' . $patient_id);
    }
	public function delete_lab_test($id = null) {
		if (!$id) {
			echo json_encode(['success' => false, 'message' => 'Invalid request']);
			return;
		}
		$deleted = $this->Lab_test_model->delete_lab_test($id);
		if ($deleted) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Record not found or already deleted']);
		}
	}
	public function attendant_bill($patient_id){
               $userID = $this->session->userdata('id');
               $data['patient'] = $this->Patient_model->get_patient_details($patient_id);
               $layout = 'layouts/clinic/body';
               $data['_view'] = 'clinic/patient/attendant_tpa_list';
               $this->load->view($layout, $data);
    }
	/**
     * POST handler for form_open_multipart('clinic/patient/add_attendant/'.$patient['id'])
     * CodeIgniter 3.1.11 compatible.
     *
     * @param int $patient_id
     */
    public function add_attendant($patient_id = null)
    {
        // Basic sanity
        if (empty($patient_id) || !is_numeric($patient_id)) {
            $this->session->set_flashdata('error', 'Invalid patient id.');
            redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient'));
            return;
        }

        // permission check (optional) - adapt group ids as per your app
        $groupId = $this->session->userdata('group_id');
        // If you want to restrict who can add attendants, uncomment and adapt:
        // if (!in_array($groupId, [2,5,7,8,TPAGROUPID])) {
        //     $this->session->set_flashdata('error', 'You do not have permission to add attendant.');
        //     redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient'));
        //     return;
        // }

        // Validation rules
        $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('age', 'Age', 'trim|max_length[20]');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|max_length[20]');
        $this->form_validation->set_rules('address', 'Address', 'trim|max_length[255]');
        $this->form_validation->set_rules('uhid', 'UHID', 'trim|max_length[50]');
        $this->form_validation->set_rules('branch_id', 'Branch', 'trim|integer');
               $this->form_validation->set_rules('contact_number', 'Phone no', 'trim|max_length[20]');
        if ($this->form_validation->run() === FALSE) {
            // Validation failed: return with errors
            $this->session->set_flashdata('error', validation_errors('<div>', '</div>'));
            redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient/bill_tpa/' . $patient_id));
            return;
        }

        // Build data array - use XSS clean on inputs
        $post = $this->input->post(NULL, TRUE); // returns array of POST with XSS clean
               $userID = $this->session->userdata('id');
               $data = [
            'patient_id' => (int)$patient_id,
            'uhid'           => isset($post['uhid']) ? $post['uhid'] : null,
            'branch_id'      => isset($post['branch_id']) && $post['branch_id'] !== '' ? (int)$post['branch_id'] : null,
            'name'           => isset($post['name']) ? $post['name'] : null,
            'age'            => isset($post['age']) ? $post['age'] : null,
            'gender'         => isset($post['gender']) ? $post['gender'] : null,
            'address'        => isset($post['address']) ? $post['address'] : null,
            'relation'       => isset($post['relation']) ? $post['relation'] : null,
                       'contact_number' => isset($post['contact_number']) ? $post['contact_number'] : null,
                       'added_by'       => $userID ?? (isset($userID) ? (int)$userID : null),
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];
               // Insert via model
        $insert_id = $this->Patient_attendant_model->insert_attendant($data);

        if ($insert_id) {
            $this->session->set_flashdata('success', 'Attendant added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to add attendant. Please try again.');
        }

        // Redirect back to referring page when possible (keeps same UX as your form)
        if (!empty($_SERVER['HTTP_REFERER'])) {
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            // Fallback: send to bill page (change if you want discharge page instead)
            //redirect(site_url('clinic/patient/bill_tpa/' . $patient_id));
                       $layout = 'layouts/clinic/body';
                       $data['_view'] = 'clinic/patient/attendant_tpa_list';
                       $this->load->view($layout, $data);
        }
    }
	public function attendant_edit($id = null)
       {
               // Basic checks
               if (empty($id) || !is_numeric($id)) {
                       $this->session->set_flashdata('error', 'Invalid attendant id.');
                       redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient'));
                       return;
               }
               // Get attendant record
               $att = $this->Patient_attendant_model->get_by_id($id);
               if (empty($att)) {
                       $this->session->set_flashdata('error', 'Attendant not found.');
                       redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient'));
                       return;
               }
               // If POST, validate and update
               if ($this->input->server('REQUEST_METHOD') === 'POST') {
                       $this->load->library('form_validation');
                       $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[150]');
                       $this->form_validation->set_rules('age', 'Age', 'trim|max_length[20]');
                       $this->form_validation->set_rules('gender', 'Gender', 'trim|max_length[20]');
                       $this->form_validation->set_rules('address', 'Address', 'trim|max_length[255]');
                       $this->form_validation->set_rules('relation', 'Relation', 'trim|max_length[100]');
                       $this->form_validation->set_rules('contact_number', 'Contact Number', 'trim|max_length[20]');

                       if ($this->form_validation->run() === FALSE) {
                               $this->session->set_flashdata('error', validation_errors('<div>','</div>'));
                               redirect(current_url()); // reload form with errors
                               return;
                       }
                       $post = $this->input->post(NULL, TRUE); // XSS clean
                       $update = [
                               'name'            => $post['name'],
                               'age'             => $post['age'],
                               'gender'          => $post['gender'],
                               'address'         => $post['address'],
                               'relation'        => isset($post['relation']) ? $post['relation'] : null,
                               'contact_number'  => $post['contact_number'],
                               'updated_at'      => date('Y-m-d H:i:s'),
                       ];
                       $ok = $this->Patient_attendant_model->update_attendant($id, $update);
                       if ($ok) {
                               $this->session->set_flashdata('success', 'Attendant updated successfully.');
                       } else {
                               $this->session->set_flashdata('error', 'Failed to update attendant. Try again.');
                       }
                       // Redirect back to patient page (use referrer or patient bill)
                       $redirect = $_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient');
                       redirect(site_url('clinic/patient/attendant_bill/'.$att['patient_id']));
                       return;
               }

               // GET: show edit form view. Pass $att to view
               $data = [];
               $data['attendant'] = $att;

               // If you have patient id, can pass it too
               $data['patient_id'] = $att['patient_id'];
               // Load a view for the edit form (create view file: clinic/patient/attendant_edit.php)
               //$this->load->view('clinic/patient/attendant_edit', $data);

               $layout = 'layouts/clinic/body';
               $data['_view'] = 'clinic/patient/attendant_edit';
               $this->load->view($layout, $data);
       }
	    /**
    	 * Delete attendant (GET or POST). URL: clinic/patient/attendant_delete/{id}
    	 */
    	public function attendant_delete($id = null)
    	{
    		$this->load->model('Patient_attendant_model');
    
    		if (empty($id) || !is_numeric($id)) {
    			$this->session->set_flashdata('error', 'Invalid attendant id.');
    			redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient'));
    			return;
    		}
    
    		// Optional: permission check or CSRF check if using POST only
    		// If you want only POST deletions uncomment:
    		// if ($this->input->server('REQUEST_METHOD') !== 'POST') { ... }
    
    		$att = $this->Patient_attendant_model->get_by_id($id);
    		if (empty($att)) {
    			$this->session->set_flashdata('error', 'Attendant not found.');
    			redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient'));
    			return;
    		}
    
    		$ok = $this->Patient_attendant_model->delete_attendant($id);
    
    		if ($ok) {
    			$this->session->set_flashdata('success', 'Attendant deleted successfully.');
    		} else {
    			$this->session->set_flashdata('error', 'Failed to delete attendant. Try again.');
    		}
    
    		redirect($_SERVER['HTTP_REFERER'] ?? site_url('clinic/patient/attendant_bill/'.$att['patient_id']));
    	}
		function attendant_service_tpa_list($patient_id){

		$totalService = html_escape($this->input->post('total_service'));
		$paramss = array(
		  // 'doctor_id' => html_escape($this->input->post('doctor_id')),
		   'service_category' => 'SERVICE',
		   'service_subcategory' => html_escape($this->input->post('service_subcategory')),
		   'service_id' => html_escape($this->input->post('service_id')),
		   'time_slot' => html_escape($this->input->post('time_slot')),
		   'therapist_remark' => html_escape($this->input->post('remark')),
		);

	   if(isset($patient_id) && $patient_id>0){
		  $data['patient'] = $this->Patient_model->get_patient_details($patient_id);
		  $data['services'] = $this->Therapy_model->get_patient_therapy_list($patient_id);
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  if(isset($_POST) && count($_POST) > 0){
			$countServices = array_sum($_POST['total_service']) + $_POST['alreadyAddedServices'];
			// dd(MAX_ADDABLE_SERVICES);
			 if($countServices > MAX_ADDABLE_SERVICES){
			 	$MAX_ADDABLE_SERVICES = MAX_ADDABLE_SERVICES;
			 	_setAlert('error_flash', "You can only add up to {$MAX_ADDABLE_SERVICES} services.", 1);
			 }

			  $success=true;
			  for($i=0;$i<count($paramss['service_id']);$i++){
					$no_of_therapy 					= $_POST['total_service'][$i];
					$params['service_category'] 	= $this->input->post('service_subcategory')[$i];
					$params['service_id'] 			= $this->input->post('service_id')[$i];
					$params['service_date'] 		= $this->input->post('time_slot')[$i];
					$params['service_type'] 		= 'paid';
					$params['service_remark'] 	= $this->input->post('remark')[$i];
					$params['patient_id']			= $data['patient']['id'];
					$params['added_by'] 			= $loginUserID;
					$params['group_id'] 			= $UserGroupID;
					$params['uhid'] 				= $data['patient']['uhid'];
					$params['branch_id'] 			= $data['patient']['branch_id'];
					$params['status'] 				= 'completed';
					$params['patient_type'] 		= $data['patient']['type'];
					$serviceData=$this->Therapy_model->get_tpa_therapy_id($params['service_id']);
					
				   if(!empty($serviceData)){
					$params['service_name']=$serviceData['medicine_name'];
					$params['service_price']=$serviceData['price'];
					$params['prodcode']=$serviceData['product_code'];
					$params['hsn_code']=$serviceData['hsn_code'];
				   }

				   for($j=0;$j<$no_of_therapy;$j++){
					  $serviceID=$this->Patient_model->add_attendant_patient_service($params);
				   }

				  if(!$serviceID){
					  $success=false;
				  }
			  }

			  if($success){
					$this->session->set_flashdata('success', 'Service added to patient successfully');
					redirect('clinic/patient/attendant_bill/'.$patient_id);
			  }else{
				  echo "no";
			  }
		  }else{
			$data['patient'] = $this->Patient_model->get_patient_details($patient_id);
			$layout = 'layouts/clinic/body';
			$data['_view'] = 'clinic/patient/attendant_tpa_list';
			$this->load->view('layouts/clinic/body',$data);
		  }
	   }
	 }
	 /**
     * Deleting therapy
	 * @param $id - primary key to delete record
	 *
     */
    function attendant_service_tpa_delete($id=-1){
		if($id>0){
		 $therapy = $this->Therapy_model->get_attendant_patient_service_byid($id);
		  if($therapy['id']>0){
		  $delTherapy = $this->Therapy_model->attendant_patient_service_delete($id);
		  //Admin logs start
		    $patient = $this->Patient_model->get_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $therapyId=$therapy['therapy_id'];
			 $therapyName=$therapy['therapy_name'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient tpa therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient therapy deleted successfully');
          redirect('clinic/patient/service_tpa_list/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }
	/**
     * print tpa patient care bill
	 * @param $export_type - PDF type 
     */
	function print_tpa_attendant_patient_service_bill($patient_id=-1){
		
			$order_date      = $_POST['invoice_date']??'';
			$order_date = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s'):date('Y-m-d H:i:s');
			$_POST['isNonMedicine'] = $_POST['isNonMedicine']??0;
			
			$branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
			$doctorID=$patientData['doctor_id'];
				//$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id);
			$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id, $_POST['isNonMedicine']);
			
			$patientDiscount= $this->Discount_approval_model->get_patient_product_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			
			$PatientProduct['patientDetails']=$patientDetails;
			$totalWithGST=0;
			$totalWithoutGST=0;
			$totalTax=0;
			$orderArr1=array();
			$totalQty=0;
			
			//add code for patient therapy
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
		  
         	
			$PatientServices = $this->Therapy_model->get_attendant_patient_service($patient_id);
			$totalPayable = 0;
			if(!empty($PatientServices)){
				
				$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
				$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
				$totalServicesPrice=0; 
				$totalQty=0;
				$orderArr1=array();
				foreach($PatientServices as $Service){ 
					$serviceTotal=$Service['total']*$Service['service_price']; 
					$totalServicesPrice = $totalServicesPrice + $serviceTotal;
					$totalQty+=$Service['total'];
				} 
			// if(!empty($patientDiscountService)){ 	 
			//   if($patientDiscountService['discount_percentage']){
			//    		$disServicePercentage = $patientDiscountService['discount_percentage'];	  
			//    		$totalDiscountPrice= $totalServicesPrice * ($patientDiscountService['discount_percentage'] / 100);
			//   }else{
			//    		$disServicePercentage = ($patientDiscountService['discount_fixed'] * 100) / $totalServicesPrice;	  
			//   	 	$totalDiscountPrice=$patientDiscountService['discount_fixed']; 
			//   }
			// }else{ 
			 		$disServicePercentage=0;
			 		$totalDiscountPrice=0; 
			//}
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			
		}
		
		
		
		$totalWithGST = $totalPayable + $totalWithGST;
			
		$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
		$invoice['patient_id']=$patientDetails['id'];
		$invoice['branch_id']=$patientBranchID;
		$invoice['uhid']=$patientDetails['uhid'];
		$invoice['patient_name']=$patientDetails['patient'];
		$invoice['patient_location']=$patientDetails['state'];
		$invoice['patient_address']=$patientDetails['address'];
		$invoice['billing_location']=$patientDetails['address'];
		$invoice['company_initials']='JS';
		$invoice['year']=date('Y');
		$invoice['month']=date('m');
		$invoice['serial_no']=$newSerialNo;
		$invoice['payment_type']='service';
		$invoice['payment_status']='paid';
		$invoice['added_by']=$this->session->userdata('id');
		$invoice['amount_with_tax']=$totalWithGST;
		$invoice['amount_without_tax']=$totalWithGST-$totalTax;
		$invoice['discount']=$totalDiscountPrice;
		$invoice['gst_amount']=$totalTax;
		$invoice['patient_type']='tpa';
		$invoice['created']=$order_date.' '.date('H:i:s');
			
			$newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($newInvoiceID>0){
			
				$pmParams=array('invoice_id'=>$newInvoiceID);
				
				$PatientServiceList = $this->Therapy_model->get_attendant_patient_service($patient_id);
				$thrInvoice=array('invoice_id'=>$newInvoiceID);
				foreach($PatientServiceList as $Service){ 
				$this->Therapy_model->update_attendant_patient_service($Service['id'],$thrInvoice);
				}
				redirect('clinic/invoice/tpa_attendant_service_export/'.$newInvoiceID);
			}	
	   
	}
	/**
     * Save patient details
	 *@param $id - primary key to update
	 *
     */
    function edit_patient($id=-1){
		
		$addiction = $this->input->post('addiction');
		$addiction_other = $this->input->post('addiction_other');
		if (is_array($addiction) && in_array('Other', $addiction) && !empty($addiction_other)) {
			// Replace 'Other' with the actual input value
			$key = array_search('Other', $addiction);
			if ($key !== false) {
				$addiction[$key] = $addiction_other;
			}
		}
		$params = array(
			 'patient' => html_escape($this->input->post('patient')),
			 'parent_name' => html_escape($this->input->post('parent_name')),
			 'gender' => html_escape($this->input->post('gender')),
			 'age' => html_escape($this->input->post('age')),
			 'contact_number' => html_escape($this->input->post('contact_number')),
			 'address' => html_escape($this->input->post('address')),
			 'city' => html_escape($this->input->post('city')),
			 'state' => html_escape($this->input->post('state')),
			 'marital_status' => html_escape($this->input->post('marital_status')),
			 'aadhar_card_no' => html_escape($this->input->post('aadhar_card_no')),
			 'occupation' => html_escape($this->input->post('occupation')),
			 'height' => html_escape($this->input->post('height')),
			 'weight' => html_escape($this->input->post('weight')),
			 'blood_group' => html_escape($this->input->post('blood_group')),
			 'allergies' => html_escape($this->input->post('allergies')),
			 'surgeries' => html_escape($this->input->post('surgeries')),
			 'diet_type' => html_escape($this->input->post('diet_type')),
			 'guardian_name' => html_escape($this->input->post('guardian_name')),
			 'guardian_mobile' => html_escape($this->input->post('guardian_mobile')),
			 'guardian_age' => html_escape($this->input->post('guardian_age')),
			 'guardian_occupation' => html_escape($this->input->post('guardian_occupation')),
			 'guardian_medical_history' => html_escape($this->input->post('guardian_medical_history')),
			 'guardian_name2' => html_escape($this->input->post('guardian_name2')),
			 'guardian_mobile2' => html_escape($this->input->post('guardian_mobile2')),
			 'guardian_age2' => html_escape($this->input->post('guardian_age2')),
			 'guardian_occupation2' => html_escape($this->input->post('guardian_occupation2')),
			 'guardian_medical_history2' => html_escape($this->input->post('guardian_medical_history2')),
			 'spouse_name' => html_escape($this->input->post('spouse_name')),
			 'spouse_mobile' => html_escape($this->input->post('spouse_mobile')),
			 'spouse_age' => html_escape($this->input->post('spouse_age')),
			 'spouse_occupation' => html_escape($this->input->post('spouse_occupation')),
             'spouse_medical_history' => html_escape($this->input->post('spouse_medical_history')),
			 'family_address' => html_escape($this->input->post('family_address')),
			 'family_city' => html_escape($this->input->post('family_city')),
			 'family_state' => html_escape($this->input->post('family_state')),
			 'addiction' => serialize($addiction),
			 'patient_type' => html_escape($this->input->post('patient_type')),
			 'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			 'benificiary_id' => html_escape($this->input->post('benificiary_id')),
			 'insurance_company' => html_escape($this->input->post('insurance_company')),
			 'ayush_covered' => html_escape($this->input->post('ayush_covered')),
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$patient = $this->Patient_model->get_patient($id);
			if(isset($_POST) && count($_POST) > 0){
			   //upload patient document start
                if(!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0)
				{
				$attachment=array();
		        $fileCount = count($_FILES['attachment']['name']);
				for ($i = 0; $i < $fileCount; $i++) {
				  $_FILES['file']['name']     = time().'-doc'.$i.'-'.$_FILES['attachment']['name'][$i];
				  $_FILES['file']['type']     = $_FILES['attachment']['type'][$i];
                  $_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i];
                  $_FILES['file']['error']     = $_FILES['attachment']['error'][$i];
                  $_FILES['file']['size']     = $_FILES['attachment']['size'][$i];

			      $config['upload_path']          = "./public/uploads/images/patient";
				  $config['allowed_types']        = "jpg|jpeg|png|pdf";
				  $config['max_size']             = 2048;

				  $this->load->library('upload', $config);
					if (!$this->upload->do_upload('file'))
					 {
						$error = array('error' => $this->upload->display_errors());
						$this->session->set_flashdata('error', $error['error']);
						//redirect('admin/patient/index/');
					 }
					else
					 {
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/patient/".$upload_data['file_name'];
						$attachment[] = $report_image;
					 }
				  }
				}
				if(!empty($attachment)){
			     $params['attachment']=serialize($attachment);
				}
				//upload patient document end
			    $this->Registration_model->update_registration($patient['patient_id'],$params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
                redirect('clinic/patient/details/'.$id);
            }else{
				
				$data['patient'] = $patient;
                $data['_view'] = 'clinic/patient/edit_patient_form';
                $this->load->view('layouts/clinic/body',$data);
            }
        }else{
			if(isset($_POST) && count($_POST) > 0){
                redirect('clinic/patient/index');
            }else{
				$data['patient'] = $this->Patient_model->get_patient(0);
                $data['_view'] = 'clinic/patient/edit_patient_form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
    }
	public function tpa_payment_detail()
	{
		// make sure model & libraries are loaded
		$this->load->model('Patient_model');
		$this->load->library('form_validation');

		// only accept POST
		if ($this->input->server('REQUEST_METHOD') !== 'POST') {
			redirect('clinic/patient/tpa');
			return;
		}

		// validation rules (adjust rules as needed)
		$this->form_validation->set_rules('patient_id', 'Patient ID', 'required|integer');
		$this->form_validation->set_rules('patient_uhid', 'UHID', 'trim|required');
		$this->form_validation->set_rules('upload_date', 'Upload Date', 'trim');
		$this->form_validation->set_rules('upload_amount', 'Upload Amount', 'trim|numeric');
		$this->form_validation->set_rules('recieve_date', 'Receive Date', 'trim');
		$this->form_validation->set_rules('recieve_amount', 'Receive Amount', 'trim|numeric');
		$this->form_validation->set_rules('tds_amount', 'TDS Amount', 'trim|numeric');
		$this->form_validation->set_rules('discount', 'Discount', 'trim|numeric');
		$this->form_validation->set_rules('utr_number', 'UTR Number', 'trim');
		$this->form_validation->set_rules('remark', 'Remark', 'trim');

		if ($this->form_validation->run() === FALSE) {
			// validation failed: send errors to flash and redirect back
			$this->session->set_flashdata('error', validation_errors('<div>','</div>'));
			redirect('clinic/patient/tpa');
			return;
		}

		// collect sanitized input
		$params = [
			'patient_id'    => html_escape($this->input->post('patient_id')),
			'patient_uhid'  => html_escape($this->input->post('patient_uhid')),
			'pulse'         => html_escape($this->input->post('pulse')),
			'upload_date'   => html_escape($this->input->post('upload_date')),
			// cast numeric fields to float (or int) to ensure DB gets numeric type
			'upload_amount' => $this->input->post('upload_amount') !== null ? floatval($this->input->post('upload_amount')) : null,
			'recieve_date'  => html_escape($this->input->post('recieve_date')),
			'recieve_amount'=> $this->input->post('recieve_amount') !== null ? floatval($this->input->post('recieve_amount')) : null,
			'tds_amount'    => $this->input->post('tds_amount') !== null ? floatval($this->input->post('tds_amount')) : null,
			'discount'      => $this->input->post('discount') !== null ? floatval($this->input->post('discount')) : null,
			'utr_number'    => html_escape($this->input->post('utr_number')),
			'remark'        => html_escape($this->input->post('remark')),
		];
		//dd($params);
		// call model to update
		$updated = $this->Patient_model->update_panel_patient_payment($params);

		if ($updated) {
			$this->session->set_flashdata('success', 'Record updated successfully.');
		} else {
			$this->session->set_flashdata('error', 'Unable to update record. Please try again.');
		}

		redirect('clinic/patient/tpa');
	} 
			 /**
     *  patient  List
     */
	 function tpa_discharge_list(){ 
	     $userGroupID=$this->session->userdata('group_id');
	     $data['patient']=$this->Patient_model->get_discharge_tpa_patient_list();
		 $data['_view'] = 'clinic/patient/tpa_discharge_list';
		 $this->load->view('layouts/clinic/body',$data);
		}
	 /**
     * Search discharge patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_tpa_discharge(){ 
		  if(isset($_POST) && count($_POST) > 0){		
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}
		$this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, register.patient_type,patient.branch_id, patient.doctor_id,patient.patient_id,register.patient,register.gender,register.age,register.contact_number,register.city,register.state,panel_patient_payment.file_status,panel_patient_payment.payment_status');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('registration register', 'register.id=patient.patient_id', 'left'); 
		$this->db->join('panel_patient_payment', 'panel_patient_payment.uhid= patient_discharge.uhid', 'LEFT');
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		if(!empty($uhid))
        $this->db->where('patient.uhid', $uhid);
	    if(!empty($from_date)){
		 $this->db->where('patient_discharge.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('patient_discharge.created_at <=', $to_date." 23:59:59");	
		}	
		$this->db->where_in('patient.patient_panel', ['TPA (Private Insurance)', 'TPA']);      
		$this->db->group_by('patient_discharge.uhid');
        $data['patient'] = $this->db->get('patient_discharge')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
		
		$data['branch_id'] = $branchId;
		$data['_view'] = 'clinic/patient/tpa_discharge_list';
        $this->load->view('layouts/clinic/body',$data);
	}
	  /**
     *  patient Billing Details
	 * @param $id - primary key to get record
	 *
     */
	 function edit_bill_tpa($id=-1){   
	  $params = array(
			 'title' => html_escape($this->input->post('title')),
			 'price' => html_escape($this->input->post('price')),
			 'mode' => html_escape($this->input->post('payment_mode')),
			 'payment_method' => html_escape($this->input->post('payment_method')),
			 'transaction_id' => html_escape($this->input->post('transaction_id')),
			 'transaction_date' => html_escape($this->input->post('transaction_date')),
			 'remark' => html_escape($this->input->post('remark')),		
		);
	
		$data['id'] = $id;
		//update		
		if(isset($id) && $id>0){
            $data['patient_invoice'] = $this->Patient_invoices_model->get_invoice($id);
           
			//$patientPayment=$this->Payment_model->get_patient_payment($id);
		    if(isset($_POST) && count($_POST) > 0){
				$params['uhid'] = $data['patient']['uhid'];
				$params['patient_id'] = $data['patient']['id'];
				$params ['patient_type'] = $data['patient']['type'];
				$params ['status'] = 'paid';
				 if($this->session->userdata('id')){
				  $useID=$this->session->userdata('id');
				  $params['added_by']=$useID;
				 }
				 //print_r($params); die;
			     $this->Payment_model->add_patient_payment($params);
				 $this->session->set_flashdata('success', 'Payment Added to patient successfully');
                 redirect('clinic/patient/edit_bill_tpa/'.$id);
            }else{ 
                $data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
			    $data['_view'] = 'clinic/patient/edit_bill_tpa';
			    $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    }
	function edit_patient_tpa_discount($id = null){
		  $patient_id = html_escape($this->input->post('patient_discount_id'));
		  $discountFrom = html_escape($this->input->post('discount_from'));
		  $params = array(
		  'patient_id' => html_escape($this->input->post('patient_discount_id')),
		  'discount_type' => html_escape($this->input->post('patient_discount_type')),
		  'total_amount' => html_escape($this->input->post('total_amount')),
		  'discount_percentage' => html_escape($this->input->post('discount_percentage')),
		  'discount_fixed' => html_escape($this->input->post('discount_fixed')),
		  'patient_type' => 'ipd',
		  'discount_remark' => html_escape($this->input->post('discount_remark')),
		  'branch_id' => html_escape($this->input->post('patient_branch'))
		);
		if(isset($_POST) && count($_POST) > 0){
			$params['invoice_id']  = $id;	
			$discountData = $this->Patient_model->get_patient_tpa_discount($params);
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');	
			$branchId=$this->session->userdata('login_branch');	
		   // $params ['branch_id'] = $branchId;
			$params['added_by']     = $loginUserID;
			$params['approved_by']  = $loginUserID;
			$params['group_id']     = $UserGroupID;
			$params['status']       = 'approved';
			if(empty($discountData)){
			  $patientDiscountID = $this->Patient_model->add_patient_discount($params);
			}else{
			  $patient_discount_id	= $discountData['id'];
			  $patientDiscountID = $this->Patient_model->edit_patient_discount($patient_discount_id, $params);
			}
			if($patientDiscountID){
			    $patientDetail = $this->Patient_model->get_patient($patient_id);	
			 //Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$patient_id;
			 $discount_type=$params['discount_type'];
			 $discount=$params['discount_percentage'] ? $params['discount_percentage']."%" : "RS.".$params['discount_fixed'];
			 $branchId=$patientDetail['branch_id'];
			 $uhid=$patientDetail['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added discount for patient id:-$patientId and UHID:-<b>{$uhid}</b> and Discount on:-<b>{$discount_type}</b> and discount:-<b>{$discount}</b> created on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Discount Added','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			  //Admin logs end
			}
			$this->session->set_flashdata('success', 'Discount added to patient successfully');
			redirect('clinic/patient/edit_bill_tpa/'.$id);
		  }
		
       	
	}
	function edit_patient_tpa_medicine_discount($id = null){
		

		  $patient_id = html_escape($this->input->post('patient_discount_id'));
		  $discountFrom = html_escape($this->input->post('discount_from'));
		  $params = array(
		  'patient_id' => html_escape($this->input->post('patient_discount_id')),
		  'discount_type' => html_escape($this->input->post('patient_discount_type')),
		  'total_amount' => html_escape($this->input->post('total_amount')),
		  'discount_percentage' => html_escape($this->input->post('discount_percentage')),
		  'discount_fixed' => html_escape($this->input->post('discount_fixed')),
		  'patient_type' => 'ipd',
		  'discount_remark' => html_escape($this->input->post('discount_remark')),
		  'branch_id' => html_escape($this->input->post('patient_branch'))
		);
		if(isset($_POST) && count($_POST) > 0){
			$params['invoice_id']  = $id;	
			
			$discountData = $this->Patient_model->get_patient_tpa_discount($params);
			
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');	
			$branchId=$this->session->userdata('login_branch');	
		   // $params ['branch_id'] = $branchId;
			$params['added_by']     = $loginUserID;
			$params['approved_by']  = $loginUserID;
			$params['group_id']     = $UserGroupID;
			$params['status']       = 'approved';
			if(empty($discountData)){
			  $patientDiscountID=$this->Patient_model->add_patient_discount($params);
			}else{
			  $patient_discount_id	= $discountData['id'];
			  $patientDiscountID=$this->Patient_model->edit_patient_discount($patient_discount_id, $params);
			}
			if($patientDiscountID){
			    $patientDetail = $this->Patient_model->get_patient($patient_id);	
			 //Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$patient_id;
			 $discount_type=$params['discount_type'];
			 $discount=$params['discount_percentage'] ? $params['discount_percentage']."%" : "RS.".$params['discount_fixed'];
			 $branchId=$patientDetail['branch_id'];
			 $uhid=$patientDetail['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added discount for patient id:-$patientId and UHID:-<b>{$uhid}</b> and Discount on:-<b>{$discount_type}</b> and discount:-<b>{$discount}</b> created on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Discount Added','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			  //Admin logs end
			}
			$this->session->set_flashdata('success', 'Discount added to patient successfully');
			redirect('clinic/patient/edit_bill_tpa/'.$id);
		  }
		
       	
	}
	public function delete_tpa_extra_therapy() {
		$id = $this->input->post('id');
		if (!empty($id)) {
			$this->db->where('id', $id)->update('patient_therapy', ['status' => 'softdelete']);
			echo json_encode(['status' => 'success', 'message' => 'Therapy marked as deleted.']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid therapy ID']);
		}
	}
	public function delete_tpa_medicine() {
		$invoice_id = $this->input->post('invoice_id');
		$id = $this->input->post('id');
		if (!empty($id)) {
			$this->db->where('id', $id)->update('patient_medicine', ['status' => 'softdelete']);
			echo json_encode(['status' => 'success', 'message' => 'Medicine marked as deleted.']);    
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid medicine ID']);
		}
	}
	public function delete_tpa_lab_test() {
		$this->load->model('Lab_test_model');
		$invoice_id = $this->input->post('invoice_id');
		$id = $this->input->post('id');

		if (!empty($id)) {
			// update status instead of deleting
			$updated = $this->db->where('id', $id)->update('patient_lab_tests', ['status' => 'softdelete']);
			if ($updated) {
				echo json_encode(['status' => 'success', 'message' => 'Lab test marked as deleted.']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Failed to update lab test.']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid lab test ID']);
		}
	}
	function service_tpa_invoice_list($invoice_id){
		$totalService = html_escape($this->input->post('total_service'));
		$paramss = array(
		   'doctor_id' => html_escape($this->input->post('doctor_id')),
		   'service_category' => 'SERVICE',
		   'service_subcategory' => html_escape($this->input->post('service_subcategory')),
		   'service_id' => html_escape($this->input->post('service_id')),
		   'time_slot' => html_escape($this->input->post('time_slot')),
		   'therapist_remark' => html_escape($this->input->post('remark')),
		);

	   if(isset($invoice_id) && $invoice_id>0){
		  $data['invoice']  = $this->Patient_model->get_patient_invoice_detail($invoice_id);
		  $patient_id = $data['invoice']['patient_id'];
		  $data['patient'] = $this->Patient_model->get_patient_details($patient_id);
		  $data['services'] = $this->Therapy_model->get_patient_therapy_list_by_invoice_id($invoice_id);
		  
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  if(isset($_POST) && count($_POST) > 0){
			
			$countServices = array_sum($_POST['total_service']) + $_POST['alreadyAddedServices'];
			 if($countServices > MAX_ADDABLE_SERVICES){
			 	$MAX_ADDABLE_SERVICES = MAX_ADDABLE_SERVICES;
			 	_setAlert('error_flash', "You can only add up to {$MAX_ADDABLE_SERVICES} services.", 1);
			 }
			  $success=true;
			  for($i=0;$i<count($paramss['doctor_id']);$i++){
					$no_of_therapy 					= $_POST['total_service'][$i];
					$params['doctor_id'] 			= $this->input->post('doctor_id')[$i];
					$params['therapy_category'] 	= $this->input->post('service_subcategory')[$i];
					$params['therapy_id'] 			= $this->input->post('service_id')[$i];
					$params['therapy_date'] 		= $this->input->post('time_slot')[$i];
					$params['invoice_id'] 			= $invoice_id;
					$params['therapy_type'] 		= 'paid';
					$params['therapist_remark'] 	= $this->input->post('remark')[$i];
					$params['patient_id']			= $data['patient']['id'];
					$params['added_by'] 			= $loginUserID;
					$params['group_id'] 			= $UserGroupID;
					$params['uhid'] 				= $data['patient']['uhid'];
					$params['branch_id'] 			= $data['patient']['branch_id'];
					$params['status'] 				= 'completed';
					$params['patient_type'] 		= $data['patient']['type'];
					$serviceData=$this->Therapy_model->get_tpa_therapy_id($params['therapy_id']);
					
				   if(!empty($serviceData)){
					$params['therapy_name']=$serviceData['medicine_name'];
					$params['therapy_price']=$serviceData['price'];
					$params['prodcode']=$serviceData['product_code'];
					$params['hsn_code']=$serviceData['hsn_code'];
				   }

				   for($j=0;$j<$no_of_therapy;$j++){
					  $serviceID=$this->Patient_model->add_patient_therapy($params);
				   }

				  if(!$serviceID){
					  $success=false;
				  }
			  }

			  if($success){
					$this->session->set_flashdata('success', 'Service added to Invoice successfully');
					redirect('clinic/patient/service_tpa_invoice_list/'.$invoice_id);
			  }else{
				  echo "no";
			  }

		  }else{
			$data['_view'] = 'clinic/patient/service_tpa_invoice_list';
			$this->load->view('layouts/clinic/body',$data);
		  }
	   }
	 }
		/**
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
      function tpa_invoice_medicine($invoice_id=-1){
		$data['invoice']  = $this->Patient_model->get_patient_invoice_detail($invoice_id);
		$patient_id = $data['invoice']['patient_id'];
    	//$data['id'] = $id;
		//update
        if(isset($invoice_id) && $invoice_id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($patient_id);
			$data["walletPackage"] = $this->Wallet_model->getOnlyPackage($data["patient"]['uhid']);
		    if(isset($_POST) && count($_POST) > 0){
				$UserGroupID=$this->session->userdata('group_id');
				$loginUserID=$this->session->userdata('id');
				$medicineData=$this->input->post('selected_medicine_id');
                if(!empty($medicineData)){
				  $medicineQty=$this->input->post('qty');
				  $doctorID=$this->input->post('doctor_id');
				  $dosage=$this->input->post('dosage');
				  $frequency=$this->input->post('frequency');
				  $days=$this->input->post('days');
				  $remark=$this->input->post('remark');
				  $attendantID=$this->input->post('attendant_id');
				  $batchArray=array();
				    foreach($medicineData as $key=>$medicineID){
					    $medicine=$this->Medicine_model->get_medicine($medicineID);
					    $medAmount=$medicine['price']*$medicineQty[$medicineID];
						$medAmountGST=$medicine['price']*($medicine['gst_rate'] / 100);
						$GSTTotalPrice=$medAmount * ($medicine['gst_rate'] / 100);
						$params['medicine_id']=$medicineID;
			            $params['qty'] = $medicineQty[$medicineID];
			            $params['doctor_id'] = $doctorID[$medicineID];
						$params['room_attendant_id'] = $attendantID[$medicineID]; 
						$params['medicine_name'] = $medicine['name'];
						$params['price_with_gst'] = $medicine['price'];
						$params['price_without_gst'] = $medicine['price']-$medAmountGST;
						$params['total_with_gst'] = $medAmount;
						$params['total_without_gst'] = $medAmount-$GSTTotalPrice;
						$params['gst_rate'] = $medicine['gst_rate'];
						$params['gst_price'] = $GSTTotalPrice;
						$params['prodcode'] = $medicine['prodcode'];
						$params['hsn_code'] = $medicine['hsn_code'];
						$params['product_id'] = $medicine['product_id'];
						$params['barcode_applicable'] = $medicine['barcode_applicable'];
						$params['added_by'] = $loginUserID;
						$params['group_id'] = $UserGroupID;
						$params['patient_id'] = $data['patient']['id'];
						$params['dosage'] = $dosage[$medicineID];
						$params['frequency'] = $frequency[$medicineID];
						$params['days'] = $days[$medicineID];
						$params['medicine_type'] ='paid';
						$params['remark'] = $remark[$medicineID];
			 			$params['patient_type'] = 'opd';
						$params['invoice_id'] = $invoice_id;
						if($UserGroupID==5 && $medicine['barcode_applicable']=='N'){
				          $params['status'] = 'completed';
                          $dataStock=array("medicine_id"=>$medicineID,"qty"=>$medicineQty[$medicineID],'type'=>'booked');
	                      $this->Medicine_model->update_medicine_stock($dataStock);						  
				         }else{
							$params['status'] = 'pending';
						 }							
						 $batchArray[$key]=$params;
			    	  }
					//dd($batchArray);  
				    $this->db->insert_batch('patient_medicine', $batchArray); 
				    }else{
				    $this->session->set_flashdata('error', 'No Medicine Found');
                    redirect('clinic/patient/tpa_invoice_medicine/'.$invoice_id);  
				  }
				
				 $this->session->set_flashdata('success', 'Medicine Added to patient successfully');
                redirect('clinic/patient/tpa_invoice_medicine/'.$invoice_id);
            }else{
                
				$data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
			    $data['_view'] = 'clinic/patient/tpa_invoice_medicine';
                $this->load->view('layouts/clinic/body',$data);
            }
        }

    }
	function edit_lab_tpa($invoice_id){
		$userID = $this->session->userdata('id');
		$data['invoice']  = $this->Patient_model->get_patient_invoice_detail($invoice_id);
		$patient_id = $data['invoice']['patient_id'];
		$data['patient'] = $this->Patient_model->get_patient_details($patient_id);
		$this->load->model('Lab_test_model');
		$data['available_tests'] = $this->Lab_test_model->get_all_tests();
		$data['lab_tests_list'] = $this->Lab_test_model->get_edit_tpa_bill_listing_patient_lab_tests($invoice_id);
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
        
        $test_ids = $this->input->post('test_id');
        $statuses = $this->input->post('status');
        $test_results = $this->input->post('test_result');

        if (!empty($test_ids)) {
            foreach ($test_ids as $key => $test_id) {
                $insert_data = array(
                    'patient_id' => $patient_id,
                    'test_id' => $test_id,
                    'test_result' => isset($test_results[$key]) ? $test_results[$key] : '',
                    'status' => isset($statuses[$key]) ? $statuses[$key] : 'pending',
					'invoice_id' => isset($invoice_id) ? $invoice_id : null,
					'added_by' => isset($userID) ? $userID : null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                $this->db->insert('patient_lab_tests', $insert_data);
            }

            $this->session->set_flashdata('success', 'Lab tests added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please select at least one test.');
        }

        redirect('clinic/patient/edit_lab_tpa/'.$invoice_id);
    }
		$layout = 'layouts/clinic/body';
		$data['_view'] = 'clinic/patient/edit_lab_test_list';
		$this->load->view($layout, $data);
	}
	/**
     * edit print tpa patient care bill
	 * @param $export_type - PDF type 
     */
	function edit_print_tpa_patient_product_bill($invoice_id=-1){
		
			$order_date      = $_POST['invoice_date']??'';
			$order_date = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s'):date('Y-m-d H:i:s');
			$_POST['isNonMedicine'] = $_POST['isNonMedicine']??0;
			
			$branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');
			$data['invoice']  = $this->Patient_model->get_patient_invoice_detail($invoice_id);
			$patient_id = $data['invoice']['patient_id'];
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
			$doctorID=$patientData['doctor_id'];
			$PatientMedicineDelete = $this->Medicine_model->delete_softdeleted_medicine($invoice_id);
			$PatientMedicine = $this->Medicine_model->get_patient_detail_with_tpa_medicine_list($invoice_id, $_POST['isNonMedicine']);
			
			$patientDiscount= $this->Discount_approval_model->get_invoice_patient_product_discount($invoice_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			
			
			$PatientProduct['patientDetails']=$patientDetails;
			$totalWithGST=0;
			$totalWithoutGST=0;
			$totalTax=0;
			$orderArr1=array();
			$totalQty=0;
			foreach($PatientMedicine as $PtMedicine){ 
				if($PtMedicine['barcode_applicable']=='Y'){
					$barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($PtMedicine['id']);
					foreach($barcodeDetail as $barcode){
						$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>1,'barcode'=>$barcode['barcode']);
						$orderArray[]=array_merge($orderArr1, $orderArr2);
					}				
				}else{
					$orderArr2=array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>$PtMedicine['qty'],'barcode'=>''); 
					$orderArray[]=array_merge($orderArr1, $orderArr2);
				}
				
					if($PtMedicine['medicine_type']=='free'){
						$withGSTotal=0;
					}else{
						$withGSTotal=$PtMedicine['total_with_gst']- $disAmount;
					}
					$totalWithGST+=$withGSTotal;
					$gstRate=$PtMedicine['gst_rate'];
					$totalGST= number_format($withGSTotal-($withGSTotal*(100/(100+$gstRate))),2);
					$totalTax+=$totalGST;
					$totalQty+=$PtMedicine['qty'];
			}
			 
			if($patientDiscount['discount_percentage']>0){
				$disPercentage = $patientDiscount['discount_percentage'];
				$disAmount = $totalWithGST * ($patientDiscount['discount_percentage'] / 100);
			}elseif($patientDiscount['discount_fixed']>0){
				$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalWithGST;
				$disAmount=$patientDiscount['discount_fixed'];
			}else{
				$disAmount=0; 
			}
        	
			$totalWithGST = $this->Order_model->number_decimal_format($totalWithGST);
			$totalTax = $this->Order_model->number_decimal_format($totalTax);


			//add code for patient therapy
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
		  	$PatientServicesDelete = $this->Therapy_model->delete_softdeleted_therapy($invoice_id);
         	$PatientServices = $this->Therapy_model->get_tpa_edit_patient_extra_therapy($invoice_id);
			//dd($PatientServices);
			$totalPayable = 0;
			if(!empty($PatientServices)){
				$patientDiscountService=$this->Discount_approval_model->get_edit_patient_invoice_service_discount($invoice_id);
				$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
				$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
				$totalServicesPrice=0; 
				$totalQty=0;
				$orderArr1=array();
				foreach($PatientServices as $Service){ 
					$serviceTotal=$Service['total']*$Service['therapy_price']; 
					$totalServicesPrice = $totalServicesPrice + $serviceTotal;
					$totalQty+=$Service['total'];
				} 
			if(!empty($patientDiscountService)){ 	 
			  if($patientDiscountService['discount_percentage']){
			   		$disServicePercentage = $patientDiscountService['discount_percentage'];	  
			   		$totalDiscountPrice= $totalServicesPrice * ($patientDiscountService['discount_percentage'] / 100);
			  }else{
			   		$disServicePercentage = ($patientDiscountService['discount_fixed'] * 100) / $totalServicesPrice;	  
			  	 	$totalDiscountPrice=$patientDiscountService['discount_fixed']; 
			  }
			}else{ 
			 		$disServicePercentage=0;
			 		$totalDiscountPrice=0; 
			}
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			
		}
		$labfeeAmount = 0;
		$labTestDelete = $this->Lab_test_model->delete_softdeleted_lab_test($invoice_id);
		$labTestDetail = $this->Lab_test_model->get_invoice_patient_lab_tests_id($invoice_id);
		foreach($labTestDetail as $labValue ){ 
			 $labfeeAmount = $labfeeAmount + $labValue['test_fee'];
		}
		$totalWithGST = $totalPayable + $totalWithGST + $labfeeAmount;
			
		$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
		$invoice['patient_id']=$patientDetails['id'];
		$invoice['branch_id']=$patientBranchID;
		$invoice['year']=date('Y');
		$invoice['month']=date('m');
		$invoice['added_by']=$this->session->userdata('id');
		$invoice['amount_with_tax']=$totalWithGST;
		$invoice['amount_without_tax']=$totalWithGST-$totalTax;
		$invoice['gst_amount']=$totalTax;
		$invoice['patient_type']='non_opd';
		$invoice['created']=$order_date.' '.date('H:i:s');
		$newInvoiceID=$this->Patient_invoices_model->update_invoice($invoice_id,$invoice);
		if($newInvoiceID){
			
			$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			$orderPrice=$totalWithGST-$disAmount;
			$orderId = null;
				
				$orderProductArr=array();
				foreach($PatientMedicine as $order){
				 $ordParam=array('patient_id'=>$patient_id,'product_id'=>$order['product_id'],'invoice_id'=>$invoice_id,'order_id'=>$orderId);
                 $this->Medicine_model->update_pateitn_medicine_order($ordParam);	
                
				   if($order['barcode_applicable']=='Y'){
					 $barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($order['id']);
					 foreach($barcodeDetail as $barcode){
					   $discount=($order['price_with_gst'] * $disPercentage) / 100;
				       $totalPrice=$order['price_with_gst'] - $discount;
				      if($order['medicine_type']=='free'){
 			             $productDiscount = $order['price_with_gst'];
					     $ProductPrice = 0;
					  }else{
					     $productDiscount= $discount;
					     $ProductPrice= $totalPrice;
					  }
				      $totalGST=  number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2); 
					  $medicineId = $order['medicine_id'];

					// Default values if not provided
					 $orderProductArr2=array('invoice_id'=>$invoice_id,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>$barcode['barcode'],'unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=>$totalGST);
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }				
				   }else{
					 for($i=1;$i<=$order['qty'];$i++){
                      $discount=($order['price_with_gst'] * $disPercentage) / 100;
				      $totalPrice=$order['price_with_gst'] - $discount;
				      if($order['medicine_type']=='free'){
 			           $productDiscount = $order['price_with_gst'];
					   $ProductPrice = 0;
					  }else{
					   $productDiscount=$discount;
					   $ProductPrice=$totalPrice;
					  }
					  $totalGST= number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2);
					  $medicineId = $order['medicine_id'];

					 // Default values if not provided 
					 $orderProductArr2=array('invoice_id'=>$invoice_id,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=> $totalGST); 
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }
				   }
			   
				}
				if(count($productArray)>0){
				 $this->Order_model->delete_tpa_invoice_medicine($invoice_id);	
				 $this->Order_model->add_tpa_invoice_medicine($productArray);
				}
				if($patientDetails['branch_sms']!='off'){
					//Patient invoice msm with pdf link Start	 
					$invoiceid=base64_encode($invoice_id);
					$invoiceLink=APIBASEPATH.'order/tpa_invoice/'.$invoiceid;
					$sender = 'SHUDHI';
					$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
					$message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS";
					$mobile = $patientData['contact_number'];
					$tempId=1007155792736449505;
					@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					// Patient invoice sms end
				}
               	redirect('clinic/invoice/tpa_service_export/'.$invoice_id);

			    
			}	
	   
	}
	public function delete_invoice() {
		$invoice_id = $this->input->post('invoice_id');
		$result = $this->Patient_model->delete_tpa_invoice_data($invoice_id);
		echo $result ? "1" : "0"; // simple response for AJAX
	}
	function tpa_pharmacist_all_medicine_update(){
	   $patient_id =html_escape($this->input->post('patient_id'));
	   $invoice_id =html_escape($this->input->post('invoice_id'));
	   $patient_medicineID =html_escape($this->input->post('patient_all_medicine_id'));
	   $medicine_arry = explode (",", $patient_medicineID); 
	  foreach($medicine_arry as $medID){
	   $params = array(
		 'status' => 'completed',
	   );
	   $this->Patient_model->tpa_edit_pharmacist_medicine_update($medID,$params,$invoice_id);
	   if($params['status']=='completed' && $patientMedicineDetail['medicine_id']>0){
	   $dataStock=array("medicine_id"=>$patientMedicineDetail['medicine_id'],'type'=>'booked');
	   //$this->Medicine_model->update_medicine_stock($dataStock);
	   }	
	  }  
     $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	//Admin logs start
	$appointment = $this->Patient_model->get_patient_details($patient_id);
	$todayDate=date('Y-m-d h:i:s');
	$patientUHID=$appointment['uhid'];
	$patientName=$appointment['patient'];
	$branchId=$appointment['branch_id'];
	$notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Updated medicine to patient uhid:-{$patientUHID} and patient name:- {$patientName} on Date:- {$todayDate}";
	$logData=array('branch_id'=>$branchId,'uhid'=>$patientUHID,'log_title'=>'Patient Medicine updated','notes'=>$notes);
	$this->Logs_model->write_logs($logData);
	//admin logs end		 
	
	 $this->session->set_flashdata('success', 'Patient Medicine Status Updated successfully');
	 redirect('clinic/patient/tpa_invoice_medicine/'.$invoice_id);		
	}
	/**
     *  patient Billing Details
	 * @param $id - primary key to get record
	 *
     */
	 function edit_attendant_bill_tpa($id=-1){   
	  $params = array(
			 'title' => html_escape($this->input->post('title')),
			 'price' => html_escape($this->input->post('price')),
			 'mode' => html_escape($this->input->post('payment_mode')),
			 'payment_method' => html_escape($this->input->post('payment_method')),
			 'transaction_id' => html_escape($this->input->post('transaction_id')),
			 'transaction_date' => html_escape($this->input->post('transaction_date')),
			 'remark' => html_escape($this->input->post('remark')),		
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['patient_invoice'] = $this->Patient_invoices_model->get_invoice($id);	
			$data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']);
			$data['_view'] = 'clinic/patient/edit_attendant_bill_tpa';
            $this->load->view('layouts/clinic/body',$data);
        } 
    }
	function service_attendant_tpa_invoice_list($invoice_id){
		$totalService = html_escape($this->input->post('total_service'));
		$paramss = array(
		   'service_category' => 'SERVICE',
		   'service_subcategory' => html_escape($this->input->post('service_subcategory')),
		   'service_id' => html_escape($this->input->post('service_id')),
		   'time_slot' => html_escape($this->input->post('time_slot')),
		   'therapist_remark' => html_escape($this->input->post('remark')),
		);

	   if(isset($invoice_id) && $invoice_id>0){
		  $data['invoice']  = $this->Patient_model->get_patient_invoice_detail($invoice_id);
		  $patient_id = $data['invoice']['patient_id'];
		  $data['patient'] = $this->Patient_model->get_patient_details($patient_id);
		  $data['services'] = $this->Therapy_model->get_attendant_patient_therapy_list_by_invoice_id($invoice_id);
		  
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  if(isset($_POST) && count($_POST) > 0){
			
			$countServices = array_sum($_POST['total_service']) + $_POST['alreadyAddedServices'];
			 if($countServices > MAX_ADDABLE_SERVICES){
			 	$MAX_ADDABLE_SERVICES = MAX_ADDABLE_SERVICES;
			 	_setAlert('error_flash', "You can only add up to {$MAX_ADDABLE_SERVICES} services.", 1);
			 }
			  $success=true;
			  for($i=0;$i<count($paramss['service_id']);$i++){
					$no_of_therapy 					= $_POST['total_service'][$i];
					$params['service_category'] 	= $this->input->post('service_subcategory')[$i];
					$params['service_id'] 			= $this->input->post('service_id')[$i];
					$params['service_date'] 		= $this->input->post('time_slot')[$i];
					$params['service_type'] 		= 'paid';
					$params['service_remark'] 	= $this->input->post('remark')[$i];
					$params['patient_id']			= $data['patient']['id'];
					$params['added_by'] 			= $loginUserID;
					$params['group_id'] 			= $UserGroupID;
					$params['uhid'] 				= $data['patient']['uhid'];
					$params['branch_id'] 			= $data['patient']['branch_id'];
					$params['status'] 				= 'completed';
					$params['patient_type'] 		= $data['patient']['type'];
					$params['invoice_id'] 		= $invoice_id;
					$serviceData=$this->Therapy_model->get_tpa_therapy_id($params['service_id']);
					
				   if(!empty($serviceData)){
						$params['service_name']=$serviceData['medicine_name'];
						$params['service_price']=$serviceData['price'];
						$params['prodcode']=$serviceData['product_code'];
						$params['hsn_code']=$serviceData['hsn_code'];
				   }

				   for($j=0;$j<$no_of_therapy;$j++){
					  $serviceID=$this->Patient_model->add_attendant_patient_service($params);
				   }

				  if(!$serviceID){
					  $success=false;
				  }
			  }


			  if($success){
					$this->session->set_flashdata('success', 'Service added to Invoice successfully');
					redirect('clinic/patient/service_attendant_tpa_invoice_list/'.$invoice_id);
			  }else{
				  echo "no";
			  }

		  }else{
			$data['_view'] = 'clinic/patient/service_attendant_tpa_invoice_list';
			$this->load->view('layouts/clinic/body',$data);
		  }
	   }
	}
	public function delete_attendant_invoice() {
		$invoice_id = $this->input->post('invoice_id');
		$result = $this->Patient_model->delete_attendant_tpa_invoice_data($invoice_id);
		echo $result ? "1" : "0"; // simple response for AJAX
	}
	/**
     * print tpa patient care bill
	 * @param $export_type - PDF type 
     */
	function print_edit_tpa_attendant_patient_service_bill($invoice_id=-1){
		
			$order_date = $_POST['invoice_date']??'';
			$order_date = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s'):date('Y-m-d H:i:s');
			$data['invoice']  = $this->Patient_model->get_patient_invoice_detail($invoice_id);
			$patient_id = $data['invoice']['patient_id'];
			$branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
			$doctorID=$patientData['doctor_id'];
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			$PatientProduct['patientDetails']=$patientDetails;
			$totalWithGST=0;
			$totalWithoutGST=0;
			$totalTax=0;
			$totalQty=0;
			$PatientServices = $this->Therapy_model->get_attendant_service_by_invoice_id($invoice_id);
			$totalPayable = 0;
			if(!empty($PatientServices)){
				
				$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
				$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
				$totalServicesPrice=0; 
				$totalQty=0;
				foreach($PatientServices as $Service){ 
					$serviceTotal=$Service['total']*$Service['service_price']; 
					$totalServicesPrice = $totalServicesPrice + $serviceTotal;
					$totalQty+=$Service['total'];
				} 
		
		    $disServicePercentage=0;
		    $totalDiscountPrice=0; 
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			
		}
		
		$totalWithGST = $totalPayable + $totalWithGST;
		
		$invoice['patient_id']=$patientDetails['id'];
		$invoice['branch_id']=$patientBranchID;
		$invoice['uhid']=$patientDetails['uhid'];
		$invoice['patient_name']=$patientDetails['patient'];
		$invoice['patient_location']=$patientDetails['state'];
		$invoice['patient_address']=$patientDetails['address'];
		$invoice['billing_location']=$patientDetails['address'];
		$invoice['year']=date('Y');
		$invoice['month']=date('m');
		$invoice['payment_type']='service';
		$invoice['payment_status']='paid';
		$invoice['added_by']=$this->session->userdata('id');
		$invoice['amount_with_tax']=$totalWithGST;
		$invoice['amount_without_tax']=$totalWithGST-$totalTax;
		$invoice['gst_amount']=$totalTax;
		$invoice['patient_type']='tpa';
		$invoice['created']=$order_date.' '.date('H:i:s');
		$updatedInvoiceID=$this->Patient_invoices_model->update_invoice($invoice_id,$invoice);
		if($updatedInvoiceID>0){
				redirect('clinic/invoice/tpa_attendant_service_export/'.$invoice_id);
		}	
	   
	} 	

		function daily_basis_breakup_bill_report($patient_id){
             $branchId=$this->session->userdata('login_branch'); 
             $getCurrentBranch=$this->Branch_model->get_branch($branchId);
			 $appointment = $this->Patient_model->get_patient($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 $invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
			 $billArry=array();
			 $therapyArry=array();
			 $productArray=array();
			 $invArry=array();
			 $finalServiceDiscount=0;
			 $finalProductDiscount=0;
			 foreach($invoiceArray as $key=>$invoice){
				 if($invoice['payment_type']=='product'){
					$productArray2=$this->Patient_invoices_model->get_invoice_with_product($invoice['id']);
					$productDiscount=$this->Discount_approval_model->get_patient_invoice_product_discount($invoice['id']);
					if($productDiscount['discount_percentage']!='' || $productDiscount['discount_fixed']!='') {
					   if($productDiscount['discount_percentage']!=''){
					    $totalDiscount= $productDiscount['total_amount'] * ($productDiscount['discount_percentage'] / 100);
					    $finalProductDiscount+=round($totalDiscount, 2);
					  }
                       if($productDiscount['discount_fixed']!='') {  
					     $finalProductDiscount+=$productDiscount['discount_fixed'];
					   }
					 }else{
                     $finalProductDiscount=0;
					 }
					//$billArry['productDiscount']=$productDiscount;
					$productArray2[0]['invoice_date']=$invoice['created'];
					$productFinalArry[]=array_merge($productArray, $productArray2);
				 }
				  if($invoice['payment_type']=='service'){
					 if($patientDetail['patient_type']=='NORMAL'){
                        $therapyArry2=$this->Therapy_model->get_patient_service_by_invoice_id($invoice['id']); 
					  }else{						  
					   $therapyArry2=$this->Therapy_model->get_patient_breakup_bill_by_invoice_id($invoice['id']);
					  }
					$serviceDiscount=$this->Discount_approval_model->get_patient_invoice_service_discount($invoice['id']);
					if($serviceDiscount['discount_percentage']!='' || $serviceDiscount['discount_fixed']!='') {
					   if($serviceDiscount['discount_percentage']!=''){
					    $totalDiscount= $serviceDiscount['total_amount'] * ($serviceDiscount['discount_percentage'] / 100);
					    $finalServiceDiscount+=round($totalDiscount, 2);
					  }
                       if($serviceDiscount['discount_fixed']!='') {  
					     $finalServiceDiscount+=$serviceDiscount['discount_fixed'];
					   }
					 }else{
                     $finalServiceDiscount=0;
					 }
					//$billArry['serviceDiscount']=$serviceDiscount;
					//$therapyArry2[1]['invoice_date']=$invoice['created'];
					$therapyFinalArry[]=array_merge($therapyArry, $therapyArry2);
				 }
				  if($invoice['payment_type']=='consultation'){
					$invoiceFinalArry[]=array_merge($invArry, $invoice);
				 }
				 
			 }
			 if(!empty($invoiceArray)){
				 $billArry['patient_id']=$appointment['id'];
				 $billArry['type']=$appointment['type'];

				 $billArry['therapyDetail']=$therapyFinalArry;
				 $billArry['productDetail']=$productFinalArry;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $billArry['invoiceDetail']=$invoiceFinalArry;
				 $billArry['serviceDiscount']=$finalServiceDiscount;
				 $billArry['productDiscount']=$finalProductDiscount;
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/patient/daily_basis_breakup_bill_report.php');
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
			 }else{
			echo "No Rrcord Found";	 
			 }
			 
	}
	function softdischarge($id){
	    $patient = $this->Patient_model->getPatientSoftDischarge($id,'tpa_discharge');
		if($patient){
			 $this->session->set_flashdata('error', 'Patient already discharge');
			 redirect('clinic/patient/details/'.$id);	
			}
		$patient=$this->Patient_model->get_patient($id);
		if($patient){
    		$session = $this->session->userdata();
    		$params['patient_id'] = $id;
    		$params['branch_id'] = $session['login_branch'];
    		$params['uhid'] =  $patient['uhid'];
    		$params['discharged_by'] = $session['id'];
    		$params['group_id'] = $session['group_id'];	
    		$this->db->insert('meta', [ 'post_id' => $id, 'meta_key' => 'tpa_discharge', 'meta_value' => json_encode($params) ] );
    		$this->session->set_flashdata('success', 'Patient discharge successfully');	
    		redirect('clinic/patient/details/'.$id);
		}
	}

	function schemeUpdate($id){
        $patient=$this->Patient_model->get_patient($id);
		if($patient){
			$uhid = html_escape($this->input->post('uhid'));
		    $params = array('scheme_type' => html_escape($this->input->post('scheme_type')));
    		$status = $this->db->where('id', $patient['patient_id'])->where('uhid', $uhid)->update('registration', $params);
    		$this->session->set_flashdata('success', 'Patient Scheme type updated successfully');	
    		redirect('clinic/patient/details/'.$id);
		}else{
			$this->session->set_flashdata('success', 'Patient not found');	
    		redirect('clinic/patient/details/'.$id);
		}
	}

}
//End of Patient controller
