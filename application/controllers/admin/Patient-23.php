<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Patient Controller
 *
 */
class Patient extends CI_Controller{
  public $validExtension;
  public $clinicGroup;
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('Whatsappmessages');
		$this->load->library('Wp_CampaginMessage');
		$this->load->library('form_validation');
		$this->load->helper(array('cookie', 'url', 'datatable_helper', 'template_helper'));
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
		$this->load->model("Razarpay_pos_machine_model");
		$this->load->model('Invoice_payu_payment_logs_model');
        $this->load->model(['Wallet_model', 'My_Model', 'Services_model', 'users_model']);
        if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}

		$this->validExtension = ['application/pdf'];
		$this->clinicGroup = [13, 14, 16];
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){
		$branchId = $this->uri->segment(4);
        $data['patient'] = $this->Patient_model->get_limit_patient($branchId);
        $data['_view'] = 'admin/patient/index';
        $this->load->view('layouts/admin/body',$data);
    }

	function dischargeListDatatable(){

		$session = $this->session->userdata();
		$discharge = $this->Patient_model->dischargeListing($session, $_REQUEST);
		$data = [];
		if( $discharge ){
			foreach ($discharge as $key => $value) {

				$view = site_url("admin/patient/discharge_details/{$value->patient_ipd_id}");
				$print = site_url("admin/patient/discharge_summary/{$value->patient_ipd_id}");
				$iaf = site_url("doctor/appointment/patient_form/{$value->patient_ipd_id}")."?iaf=".encrypt($value->uhid);

				$action = "<a href='{$view}' target='_blank' class='action-icon' title='view'> <i class='zmdi zmdi-eye'></i></a>";
				$action .= "<a href='{$print}' target='_blank' class='action-icon' title='edit'> <i class='zmdi zmdi-print'></i></a>";
				$action .= "<a href='{$iaf}' target='_blank' class='action-icon' title='Patient form'> <i class='zmdi zmdi-download'></i></a>";

				$data[] = [
					($_REQUEST['start'] + 1 + $key),
					$value->uhid,
					$value->patient_ipd_id,
					$value->patient,
					$value->parent_name,
					"XXXXX".substr($value->contact_number, 5, 12),
					$value->dischargedOwner,
					($value->remark)?$value->remark:'N/A',
					date("d-m-Y h:i A", strtotime($value->created_at)),
					$action
				];
			}
		}
		
		$totalRecord = $this->Patient_model->dischargeCountRecord($session, $_REQUEST);

		$json_data = [
			"draw"            => intval( $_REQUEST['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data
		];
		echo json_encode($json_data);
	}
	function pendingDischargeListDatatable(){

		$session = $this->session->userdata();
		$pendingDischarge = $this->Patient_model->pendingDischargeListing($session, $_REQUEST);
		$data = [];
		if( $pendingDischarge ){
			foreach ($pendingDischarge as $key => $value) {

				$view = site_url("admin/patient/details/{$value->patientId}");
				//$view = site_url("admin/patient/opd_details/{$value->patient_id}");

				
				//$print = site_url("admin/patient/discharge_summary/{$value->patient_ipd_id}");
				//$iaf = site_url("doctor/appointment/patient_form/{$value->patient_ipd_id}")."?iaf=".encrypt($value->uhid);

				$action = "<a href='{$view}' target='_blank' class='action-icon' title='view'> <i class='zmdi zmdi-eye'></i></a>";
				//$action .= "<a href='{$print}' target='_blank' class='action-icon' title='edit'> <i class='zmdi zmdi-print'></i></a>";
				//$action .= "<a href='{$iaf}' target='_blank' class='action-icon' title='Patient form'> <i class='zmdi zmdi-download'></i></a>";

				$data[] = [
					($_REQUEST['start'] + 1 + $key),
					$value->branch_name,
					$value->uhid,
					$value->patient,
					$value->parent_name,
					//"XXXXX".substr($value->contact_number, 5, 12),
					$value->patient_status,
					$value->type,
					date("d-m-Y", strtotime($value->end_date)),
					$action
				];
			}
		}
		
		$totalRecord = $this->Patient_model->pendingDischargeCountRecord($session, $_REQUEST);

		$json_data = [
			"draw"            => intval( $_REQUEST['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data
		];
		echo json_encode($json_data);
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
			 'patient_type' => html_escape($this->input->post('patient_type')),
			 'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
			 'benificiary_id' => html_escape($this->input->post('benificiary_id')),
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

				$countServices = array_sum($_POST['total_service']) + $_POST['alreadyAddedServices'];

				if($countServices > MAX_ADDABLE_SERVICES){
					_setAlert('error_flash', 'You can only add up to 100 services.', 1);
				}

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
						//redirect('admin/registration/index/');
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
                redirect('admin/patient/save/'.$id);
            }else{
				if($data['patient']['type']=='ipd'){
                 $data['_view'] = 'admin/patient/form';
				}else{
				 $data['_view'] = 'admin/patient/daycare_form';
				}
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                $patient_id = $this->Patient_model->add_patient($params);
                redirect('admin/patient/index');
            }else{
			    $data['patient'] = $this->Patient_model->get_patient(0);
                $data['_view'] = 'admin/patient/form';
                $this->load->view('layouts/admin/body',$data);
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
			redirect('admin/patient/index');
		}
		$data['id'] = $id;
		$patientPackage=$this->Package_model->get_patient_package($id);
		$patientRoom=$this->Room_model->get_patient_room($id);
		if($data['patient']['type']=='ipd'){
           if(!empty($patientPackage) && !empty($patientRoom)){
             $data['_view'] = 'admin/patient/details';
		    }else{
		     $this->session->set_flashdata('warning', 'Please select Package and room to shift in IPD');
		     redirect('admin/patient/ipd_Shift_process/'.$id);
		    }
		}else{
		  if(!empty($patientPackage)){
		    $data['_view'] = 'admin/patient/daycare_details';
		    }else{
			$this->session->set_flashdata('warning', 'Please select Package to shift in IPD');
		    redirect('admin/patient/daycare_Shift_process/'.$id);
		   }
		}
        $this->load->view('layouts/admin/body',$data);
	}
	
		/**
     * patient history Details page 2
	 * @param $id - primary key to get record
	 *
     */
	function detail2($id){
        $data['patient'] = $this->Patient_model->get_patient($id);
		$data['id'] = $id;
	    $data['_view'] = 'admin/patient/detail2';
	    $this->load->view('layouts/admin/body',$data);
	}
	
	function inactive_details($id){
        $data['patient'] = $this->Patient_model->get_patient($id);
		$data['id'] = $id;
		$patientPackage=$this->Package_model->get_patient_package($id);
		$patientRoom=$this->Room_model->get_patient_room($id);
		if($data['patient']['type']=='ipd'){
           if(!empty($patientPackage) && !empty($patientRoom)){
             $data['_view'] = 'admin/patient/inactive_details';
		    }else{
		     $this->session->set_flashdata('warning', 'Please select Package and room to shift in IPD');
		     redirect('admin/patient/ipd_Shift_process/'.$id);
		    }
		}else{
		  if(!empty($patientPackage)){
		    $data['_view'] = 'admin/patient/inactive_daycare_details';
		    }else{
			$this->session->set_flashdata('warning', 'Please select Package to shift in IPD');
		    redirect('admin/patient/daycare_Shift_process/'.$id);
		   }
		}
        $this->load->view('layouts/admin/body',$data);
	}

	/**
     * Search patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search(){
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');

			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;

			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}else{

			$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
		}
		 $this->db->select('patient.*, registration.patient as patient_name, registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number,branch.name as branch_name,patient_package.end_date as package_end_date');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id AND patient_room.status = "active"', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id = patient_room.bed_number', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		 $this->db->join('patient_package', "patient_package.patient_id = patient.id AND patient_package.status = 'active'", 'LEFT');
        if(!empty($branch_id)){
         $this->db->where('patient.branch_id', $branch_id);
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
		$this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.id');
        $data['patient'] = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
        $data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'admin/patient/index';
        $this->load->view('layouts/admin/body',$data);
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
			include(APPPATH.'views/admin/patient/print_template.php');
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
					redirect('admin/patient/ipd_shift_process/'.$patientID);
					}else{
					$this->session->set_flashdata('error', 'Error! Please try again');
					 redirect('admin/appointment/index');
					}
				}else{
				  $this->session->set_flashdata('warning', 'Patient already Active in IPD');
				  redirect('admin/appointment/details/'.$appyID);
				 }

            }else{
				$this->session->set_flashdata('error', 'Error! Please try again');
                 redirect('admin/appointment/index');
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
					redirect('admin/patient/daycare_shift_process/'.$patientID);
					}else{
					$this->session->set_flashdata('error', 'Error! Please try again');
					 redirect('admin/appointment/index');
					}
				}else{
				  $this->session->set_flashdata('warning', 'Patient already Active in IPD');
				  redirect('admin/appointment/details/'.$appyID);
				 }
            }else{
				$this->session->set_flashdata('error', 'Error! Please try again');
                 redirect('admin/appointment/index');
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
			 'bed_number_attend' => html_escape($this->input->post('bed_number_attend')),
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
				if($patientRoom['bed_number_attend'] != $params['bed_number_attend']){
					$roomData=array('available'=>'no');
					$this->Beds_model->update_bed($params['bed_number_attend'],$roomData);
					if(!empty($patientRoom['bed_number_attend'])){
					   $roomData=array('available'=>'cleaning');
					   $this->Beds_model->update_bed($patientRoom['bed_number_attend'],$roomData);
					}
				}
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
                redirect('admin/patient/room/'.$id);
            }else{
                $data['_view'] = 'admin/patient/room';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

	/**
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
	 function medicine($id=-1){
    	$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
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
				  //$attendantID=$this->input->post('attendant_id');
				  $batchArray=array();
				    foreach($medicineData as $key=>$medicineID){
					    $medicine=$this->Medicine_model->get_medicine($medicineID);
					    $medAmount=$medicine['price']*$medicineQty[$medicineID];
						$medAmountGST=$medicine['price']*($medicine['gst_rate'] / 100);
						$GSTTotalPrice=$medAmount * ($medicine['gst_rate'] / 100);
						$params['medicine_id']=$medicineID;
			            $params['qty'] = $medicineQty[$medicineID];
			            $params['doctor_id'] = $doctorID[$medicineID];
						//$params['room_attendant_id'] = $attendantID[$medicineID]; 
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
						if($UserGroupID==5 && $medicine['barcode_applicable']=='N'){
				          $params['status'] = 'completed';
                          $dataStock=array("medicine_id"=>$medicineID,"qty"=>$medicineQty[$medicineID],'type'=>'booked');
	                      $this->Medicine_model->update_medicine_stock($dataStock);						  
				         }else{
							$params['status'] = 'pending';
						 }							
						 $batchArray[$key]=$params;
			    	  }
				    $this->db->insert_batch('patient_medicine', $batchArray); 
				    }else{
				    $this->session->set_flashdata('error', 'No Medicine Found');
                    redirect('admin/patient/medicine/'.$id);  
				  }
				
				 $this->session->set_flashdata('success', 'Medicine Added to patient successfully');
                redirect('admin/patient/medicine/'.$id);
            }else{
                    
                $data["walletPackage"] 		= $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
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


			    $data['_view'] = 'admin/patient/medicine';
                $this->load->view('layouts/admin/body',$data);
                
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
			 'days' => html_escape($this->input->post('days'))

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
					 $newMedicineID=$params['medicine_id'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Medicine with Medicine id:-<b>{$oldMedicineID}</b> new Medicine id:-<b>{$newMedicineID}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Medicine Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end

					}
				}
			 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
			 redirect('admin/patient/medicine/'.$data['medicine']['patient_id']);
		   }else{
             $data['_view'] = 'admin/patient/medicine_form';
             $this->load->view('layouts/admin/body',$data);
            }
		 }

	}

		 /**
     * Delete appointment
	 * @param $id - primary key to delete record
	 *
     */
    function remove_medicine($id){
         $medicine = $this->Medicine_model->get_patient_medicine_byid($id);
		 $last_url=base_url('admin/patient/medicine/'.$medicine['patient_id']);
		// check if the medicine exists before trying to delete it
        if(!empty($medicine)){
            $this->Medicine_model->remove_patient_medicine($id);
			$this->session->set_flashdata('success', 'Patient Medicine removed successfully');
            redirect($last_url);
        }
         else
        show_error('The medicine you are trying to delete does not exist.');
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
                redirect('admin/patient/doctor_visit/'.$id);
            }else{
			    $data['_view'] = 'admin/patient/doctor_visit';
                $this->load->view('layouts/admin/body',$data);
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
							redirect('admin/patient/report/'.$id);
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
                redirect('admin/patient/report/'.$id);
            }else{
			    $data['_view'] = 'admin/patient/report';
                $this->load->view('layouts/admin/body',$data);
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

				 $payment_payload = $this->input->post('payment_payload_1');
				if(!empty($payment_payload)){
					$params['response_data'] = $payment_payload;
				}
		
			     $this->Payment_model->add_patient_payment($params);
				 $this->session->set_flashdata('success', 'Payment Added to patient successfully');
                redirect('admin/patient/bill/'.$id);
            }else{
				

				$data["walletPackage"] 		= $this->Wallet_model->getOnlyPackages($data["patient"]['uhid']); 
				$UserGroupID				= $this->session->userdata('group_id');
				$branch_id					= $this->session->userdata('login_branch');
				$user_id        		    = $this->session->userdata('id');
				$data['patient'] 			= $this->Patient_model->get_patient_details($id);
				$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
				$data['patientArr'] 		= $this->Registration_model->get_patient_registration($data['patient']['patient_id']);
				$data['type']				= $data['patient']['type'];
				$data['payment_type']	   = "service_order_fee";
				$data['machine_history']   = $this->Razarpay_pos_machine_model->getpayment_logs($id, $branch_id, $data['payment_type']);


				if( $data['machine_history'] ){
					$p2pRequestId    				= $data['machine_history']->p2pRequestId;
					$data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
				}

				
			    $data['_view'] = 'admin/patient/bill';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

	function inactive_bill($id=-1){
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
				  redirect('admin/patient/inactive_bill/'.$id);
			  }else{
				  $data['_view'] = 'admin/patient/inactive_bill';
				  $this->load->view('layouts/admin/body',$data);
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
				 $uhid=$data['patient']['uhid'];
				 $package=$pkgid;
				  $pkgName=$pkgDetails['package'].'('.$pkgDetails['price'].')';
			     $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added the package with packahe id:-{$package} and package name:-<b>{$pkgName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Package added to patient successfully');
                redirect('admin/patient/package/'.$id);
            }else{
                $data['_view'] = 'admin/patient/package';
                $this->load->view('layouts/admin/body',$data);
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
                  redirect('admin/patient/package/'.$data['package']['patient_id']);
				}
			$data['_view'] = 'admin/patient/package_form';
            $this->load->view('layouts/admin/body',$data);
		  }


	}

			/**
     *  patient Diet
	 * @param $id - primary key to get record
	 *
     */
	 function diet($id=-1){
     	$data['id'] = $id;
		//print_r($params); die;
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
			//print_r($data['patient']);
		    if(isset($_POST) && count($_POST) > 0){
				$submitRoomService=html_escape($this->input->post('btnRoomService'));
				if($submitRoomService=='room_service'){
					$params=array('room_service'=>'yes');
					$this->Patient_model->update_patient($id,$params);
					$this->session->set_flashdata('success', 'Patient room service activated');
                    redirect('admin/patient/diet/'.$id);
				}
				$packageDetails=$this->Package_model->get_patient_package($id);
				//print_r($packageDetails);
				if(!empty($packageDetails)){
				 $patientDiet=$this->Diet_model->get_patient_diet($id);
				 if(empty($patientDiet)){
				 $loginUserID=$this->session->userdata('id');
		         $UserGroupID=$this->session->userdata('group_id');
				 $diagnosisID=html_escape($this->input->post('diagnosis'));
				 $diagnosisDiet=$this->Diet_model->get_diagnosis_diet_diag_id($diagnosisID);
				if(!empty($diagnosisDiet)){
				 $start = strtotime($packageDetails[0]['start_date']);
				 $end = strtotime($packageDetails[0]['end_date']);
				 for($i = $start; $i <= $end; $i += 86400){
				  $dietDate = date ("Y-m-d",$i);
				  foreach($diagnosisDiet as $diagDiet){
					$params=array(
					 'patient_id'=> $id,
					 'uhid'=>$data['patient']['uhid'],
					 'diagnosis_id'=>$diagnosisID,
					 'diet_schedule'=>$diagDiet['diet_schedule'],
					 'diet_detail'=>$diagDiet['diet_detail'],
					 'instruction'=>$diagDiet['instructions'],
					 'diet_date'=>$dietDate,
					 'added_by'=> $loginUserID,
					 'group_id'=>$UserGroupID
					);
					$diet_id=$this->Diet_model->add_patient_diet($params);
					}
				}
			     if($diet_id){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $dietName=$diagnosisDiet[0]['diagnosis_name'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added the Diet:-<b>{$dietName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				  $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Diet Added','notes'=>$notes);
                  $this->Logs_model->write_logs($logData);
				  //Admin logs end
				 }
				 $this->session->set_flashdata('success', 'Diet added to patient successfully');
                 redirect('admin/patient/diet/'.$id);
				 }else{
				  $this->session->set_flashdata('warning', 'Diet not added to this diagnosis');
                  redirect('admin/patient/diet/'.$id);
				 }
				 }else{
				$this->session->set_flashdata('success', 'Patient Diet already Updated');
                redirect('admin/patient/diet/'.$id);
				}
				}else{
				$this->session->set_flashdata('success', 'Please add Package before proceed Diet');
                redirect('admin/patient/diet/'.$id);
				}
            }else{
			    $data['_view'] = 'admin/patient/diet';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

	 /**
     * Save diagnosis diet
	 *@param $id - primary key to update
	 *
     */
    function diet_save($id=-1){
		$dietSave = explode('-',$id);
		$params = array(
			'diet_detail' => implode(', ', html_escape($this->input->post('dietDetail'))),
			'instruction' => html_escape($this->input->post('instruction'))
		 );
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['diagnosis'] = $this->Diet_model->get_patient_diet_schedule_byid($dietSave[1]);
	      if(isset($_POST) && count($_POST) > 0){
             $patientExtraDiet=html_escape($this->input->post('patient_extra_diet'));
             if($patientExtraDiet=='yes'){
				 $loginUserID=$this->session->userdata('id');
		         $UserGroupID=$this->session->userdata('group_id');
				 $diagnosisID=html_escape($this->input->post('diagnosis'));
				 $patientID=html_escape($this->input->post('patient_id'));
				 $newDietDate=html_escape($this->input->post('new_diet_date'));
				 $patientData = $this->Patient_model->get_patient_details($patientID);
				 $diagnosisDiet=$this->Diet_model->get_diagnosis_diet_diag_id($diagnosisID);
				 foreach($diagnosisDiet as $diagDiet){
					$params=array(
					 'patient_id'=> $patientID,
					 'uhid'=>$patientData['uhid'],
					 'diagnosis_id'=>$diagnosisID,
					 'diet_schedule'=>$diagDiet['diet_schedule'],
					 'diet_detail'=>$diagDiet['diet_detail'],
					 'instruction'=>$diagDiet['instructions'],
					 'diet_date'=>$newDietDate,
					 'added_by'=> $loginUserID,
					 'group_id'=>$UserGroupID
					);
					$diet_id=$this->Diet_model->add_patient_diet($params);
					}
				  if($diet_id){
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $dietName=$diagnosisDiet[0]['diagnosis_name'];
				 $patientId=$patientData['id'];
				 $patientName=$patientData['patient'];
				 $branchId=$patientData['branch_id'];
				 $uhid=$patientData['uhid'];
				  $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added the Diet:-<b>{$dietName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				  $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Diet Added','notes'=>$notes);
                  $this->Logs_model->write_logs($logData);
				  //Admin logs end
				 }
				 $this->session->set_flashdata('success', 'Diet added to patient successfully');
                 redirect('admin/patient/diet/'.$patientID);


			 }else{
			  $this->Diet_model->update_patient_diet_byid($dietSave[1],$params);
			  $this->session->set_flashdata('success', 'Patient Diet updated successfully');
              redirect('admin/patient/diet/'.$dietSave[0]);
			 }
            }else{
			    $data['_view'] = 'admin/patient/diet_edit_form';
                $this->load->view('layouts/admin/body',$data);
            }
        }else{
			echo "No Record Found";
		}
    }

	/**
     *  patient Therapy
	 * @param $id - primary key to get record
	 *
     */
	function therapy($id=-1){
		$totalTherapy = html_escape($this->input->post('total_therapy'));
		 $params_data = array(
				'doctor_id' => html_escape($this->input->post('doctor_id')),
				'time_slot' => $this->input->post('time_slot'),
				'service_category' => 'SERVICE',
				'service_id' => html_escape($this->input->post('therapy_id')),
				'therapist_id' => html_escape($this->input->post('therapist_id')),
				'doctor_remark' => html_escape($this->input->post('remark')),
		   );
		   $data['id'] = $id;

		   if(isset($id) && $id>0){

			   $patient_data = $this->Patient_model->get_patient_details($id);

			   if(isset($_POST) && count($_POST) > 0){
					$loginUserID=$this->session->userdata('id');
					$UserGroupID=$this->session->userdata('group_id');
				   	for($i=0;$i<count($params_data['doctor_id']);$i++){
					   $no_of_therapy = $_POST['total_therapy'][$i];
					   $params ['doctor_id'] = $params_data['doctor_id'][$i];
					   $params ['time_slot'] = $params_data['time_slot'][$i];
					   $params ['service_category'] = $params_data['service_category'];
					   $params ['service_id'] = $params_data['service_id'][$i];
					   $params ['therapist_id'] = $params_data['therapist_id'][$i];
					   $params ['doctor_remark'] = $params_data['doctor_remark'][$i];
					   $params ['added_by'] = $loginUserID;
					   $params ['group_id'] = $UserGroupID;
					   $params['patient_id'] = $patient_data['id'];
					   $params['uhid'] = $patient_data['uhid'];
					   $params['branch_id'] = $patient_data['branch_id'];
					   $params['status'] = 'pending';
					   $params['patient_type']=$patient_data['type'];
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
					   //   echo "<pre>";print_r($totalTherapy);
					   for($thrpy=0;$thrpy<$no_of_therapy;$thrpy++){
						   $therapyID=$this->Patient_model->add_patient_service($params);
							//  if($therapyID && $params['status']=='completed'){
							// 	 $configArr = $this->Configuration_model->get_configuration();
							// 	 if($configArr['sms']=='on'){
							// 		 $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($id,$therapyID);
							// 		 $thpID=base64_encode($therapyID);
							// 		 $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$thpID;
							// 		 $sender = 'HIIMSH';
							// 		 $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
							// 		 $patient_name=$getDetails['patient_name'];
							// 		 $therapy_name=$getDetails['service_name'];
							// 		 $message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
							// 		 $mobile = $getDetails['contact_number'];
							// 		 $tempId=1007493030384117193;
							// 		 //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							// 	  }
							//    }
					   }

				   }

				   if($therapyID){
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
				   $this->session->set_flashdata('success', 'therapy added to patient successfully');
				   redirect('admin/patient/therapy/'.$id);
			   }else{
				   $data['patient'] = $patient_data;
				   $data['_view'] = 'admin/patient/therapy';
				   $this->load->view('layouts/admin/body',$data);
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
			 'service_date' => html_escape($this->input->post('therapy_date')),
		);
		$patient_id=html_escape($this->input->post('patient_id'));
		$id=html_escape($this->input->post('cpmpleted_therapy_id'));

		if(isset($_POST) && count($_POST) > 0){
			  $updStatus=$this->Patient_model->update_patient_service($id,$params);
			//if($updStatus && $params['status']=='completed'){
			    //$configArr = $this->Configuration_model->get_configuration();
                //if($configArr['sms']=='on'){
				//   $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($patient_id,$id);
				//   $therapyID=base64_encode($id);
				//   $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				//   $sender = 'HIIMSH';
				//   $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
				//   $patient_name=$getDetails['patient_name'];
				//   $therapy_name=$getDetails['service_name'];
				//   $message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				//   $mobile = $getDetails['contact_number'];
				//   $tempId=1007493030384117193;
				//   $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				//}
		    //}
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('admin/patient/therapy/'.$patient_id);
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
			 'time_slot'=>html_escape($this->input->post('time_slot')),
			 'service_subcategory' => html_escape($this->input->post('therapy_category')),
			 'service_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),

		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['therapy']=$this->Therapy_model->get_patient_service_byid($id);
			$therapy=$this->Therapy_model->get_service($params['service_id']);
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
			 redirect('admin/patient/therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'admin/patient/therapy_form';
             $this->load->view('layouts/admin/body',$data);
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
		 $therapy = $this->Therapy_model->get_patient_service_byid($id);
		  if($therapy['id']>0){
		  $delTherapy = $this->Therapy_model->patient_service_delete($id);
		  //Admin logs start
		    $patient = $this->Patient_model->get_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $uhid=$patient['uhid'];
			 $therapyId=$therapy['service_id'];
			 $therapyName=$therapy['servioce_name'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient therapy deleted successfully');
          redirect('admin/patient/therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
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

                redirect('admin/patient/therapy/'.$params['patient_id']);
            }else{
                $data['_view'] = 'admin/patient/naturopathy_staff_sheet_form';
                $this->load->view('layouts/admin/body',$data);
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
            redirect('admin/patient/therapy/'.$patient_id);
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
             $data['_view'] = 'admin/patient/opd_details';
             $this->load->view('layouts/admin/body',$data);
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
			$data['_view'] = 'admin/patient/opd_medicine';
            $this->load->view('layouts/admin/body',$data);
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
			$data['_view'] = 'admin/patient/opd_report';
            $this->load->view('layouts/admin/body',$data);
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
			$data['_view'] = 'admin/patient/opd_bill';
            $this->load->view('layouts/admin/body',$data);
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
		$branchId = $this->uri->segment(4);	
	    $data['patient'] = $this->Patient_model->get_limit_daycare_patient($branchId);
        $data['_view'] = 'admin/patient/daycare';
        $this->load->view('layouts/admin/body',$data);
    }

	/**
     * Search daycare patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_daycare(){
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');

			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;

			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}else{

			$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
		}

        $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name');
        $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		if(!empty($branch_id)){
        $this->db->where('patient.branch_id', $branch_id);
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
        $this->db->where('patient.type','day_care');
		$this->db->where('patient.status','active');
		$this->db->order_by('patient.id', 'desc');
        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'admin/patient/daycare';
        $this->load->view('layouts/admin/body',$data);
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
			include(APPPATH.'views/admin/patient/print_template.php');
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
                redirect('admin/patient/revisit/'.$id);
            }else{
                $data['_view'] = 'admin/patient/revisit';
                $this->load->view('layouts/admin/body',$data);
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
			 'discharged_by' => $userId,
			 'group_id' => $group_id,
		);
		$checkPatientDischargeExist=$this->Patient_model->checkPatientDischargeExist($patient_id);
		if($checkPatientDischargeExist==0){
		 $this->Patient_model->add_patient_discharge($params);
		}
		 $disParams=array('status'=>'inactive');
		 $this->Patient_model->update_patient($patient_id,$disParams);
		 $this->Room_model->update_patient_room($patient_id,$disParams);
		 $patientRoom=$this->Room_model->get_patient_room($patient['id']);
		 if($patientRoom['bed_number_attend']){
			$bedParams=array('available'=>'cleaning');
		   $this->Beds_model->update_bed($patientRoom['bed_number_attend'],$bedParams);
		 }
		 $bedParams=array('available'=>'cleaning');
		 $this->Beds_model->update_bed($patientRoom['bed_number'],$bedParams);
		 $this->Payment_model->update_discharge_patient_payment($patient['uhid']);
		  $configArr = $this->Configuration_model->get_configuration();
			 if($configArr['sms']=='on'){
				$branch= $this->Branch_model->get_branch($patient['branch_id']);
			  //discharged SMS Start
			  $message="We are pleased to inform you that you have been discharged today. We wish you good health and a speedy recovery. For regular inquiries or support, feel free to call or WhatsApp us at 95839-95834. In case of any emergency, please reach out to us at 7526960101 for 24x7 health assistance. Our team will contact you soon to ensure your continued well-being. Team Shuddhi HiiMS";
		      $mobile = $registerPatient['contact_number'];
		      $tempId=1707175552641801229;
		      $sender ='SHUDHI';
		      @$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
		      //dischaged sms end
			 if($patient['type'] == 'ipd' ){
				 $ptuhid=base64_encode($patient_id);
				 $feedbackLink=FRONT_WEB_URL.'/feedback/discharge_feedback/'.$ptuhid;
				 $sender = 'SHUDHI';
				 $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
				 $patientName=$registerPatient['patient'];
				 $patientUHID=$registerPatient['udih'];
				 $branchName=$branch['name'];
				 //$message="Dear $patientName please click on the link $shortLink to provide us your valuable feedback about your treatment at Hiims and get a gift from reception desk. Team Hiims";
				 //$message="Dear $patientName please click on the link $shortLink to provide us your valuable feedback about your treatment at Hiims. Team Shuddhi";
				 $message="Hi, hope your treatment at $branchName was helpful. Kindly share feedback: $shortLink Thanks, Kirti HiiMS (Jeena Sikho)";
				 $mobile = $registerPatient['contact_number'];
				 //$tempId=1707175412893219238;
				 $tempId=1707175552641801229;
				 @$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				 //@$this->sendsmslib->sendSmsHiims(8528130680, $message, $tempId, $sender);
				 
				 @$this->sendsmslib->sendSmsHiims($mobile, "नमस्ते, उम्मीद है कि {$branchName} में आपका इलाज़ फायदेमंद रहा। कृपया अपना फीडबैक शेयर करें: {$shortLink} धन्यवाद, Kirti HiiMS (Jeena Sikho)", 1707175731857963093, $sender);

				 $feedbackLinkWhatsapp = $this->shorturl->generateShortUrl($feedbackLink."?channel=1",$sender);

				$response = Wp_CampaginMessage::sendMessage([   
					'campaignName' => 'discharge', 
					'destination' => trim($mobile), 
					'templateParams' =>  [ "Kirti", $branchName, $feedbackLinkWhatsapp ]  
				]);
			 }
			//Whatsapp for registration of patient
             //if(!empty($registerPatient['whatsapp_no'])){
			  //$patient_name=$registerPatient['patient'];
			  //$whatsapp_no = "91".$registerPatient['whatsapp_no'];
			  //$ptuhid=base64_encode($patient_id);
			  //$feedbackLink=FRONT_WEB_URL.'/feedback/discharge/'.$ptuhid;
			  //$shortLink=$this->shorturl->generateShortUrl($feedbackLink);
			  //$whtParams=array("type" => "template","to" => array($whatsapp_no),"content" => array("template_name" => "discharge_feedback", "language" => "en", "params" => array($patient_name, $shortLink), "tt1" => "PID"));
			  //$this->whatsappmessages->SendWhatsAppMessage($whtParams);
			  //}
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
		 	$this->session->set_flashdata('success', 'Patient discharged successfully');
			if($getPatient['type']=='ipd'){
				redirect('admin/patient/index');
			}else{
			    redirect('admin/patient/daycare');
			}
		 

	  }
	 }

	  /**
     * Search discharge patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_discharge(){
		  if(isset($_POST) && count($_POST) > 0){
			$this->session->unset_userdata('branch_id');
		    $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;

			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}else{
			$branch_id = $_SESSION['branch_id'];
		}

		$this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, patient.branch_id, patient.doctor_id,patient.patient_id,register.patient,register.gender,register.age,register.contact_number,register.city,register.state');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('registration register', 'register.id=patient.patient_id', 'left');
		if(!empty($branch_id))
        $this->db->where('patient.branch_id', $branch_id);
	    if(!empty($doctor_id))
        $this->db->where('patient.doctor_id', $doctor_id);
	    if(!empty($uhid))
        $this->db->where('patient.uhid', $uhid);

		if(!empty($from_date)){
		 $this->db->where('patient_discharge.created_at >=', $from_date." 00:00:00");
		}
		if(!empty($to_date)){
		 $this->db->where('patient_discharge.created_at <=', $to_date." 23:59:59");
		}
		//$this->db->order_by('patient_discharge.id', 'desc');

        $data['patient'] = $this->db->get('patient_discharge')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/patient/discharge_list';
        $this->load->view('layouts/admin/body',$data);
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
		redirect('admin/patient/index');
    }

		 /**
     *  patient  List
     */
	 function discharge_list(){
	     $userGroupID=$this->session->userdata('group_id');
	     if ($userGroupID==13) {
			$this->session->set_flashdata('error', 'You have no permission to access this page');
		    $data['_view'] = 'admin/access_denied';
			$this->load->view('layouts/admin/body',$data);
		 }else{
	   	    $data['patient']=$this->Patient_model->get_discharge_patient_list();
			$data['_view'] = 'admin/patient/discharge_list';
			$this->load->view('layouts/admin/body',$data);
		 }
		}
		 function pending_discharge_list(){
	     $userGroupID=$this->session->userdata('group_id');
	     if ($userGroupID==13) {
			$this->session->set_flashdata('error', 'You have no permission to access this page');
		    $data['_view'] = 'admin/access_denied';
			$this->load->view('layouts/admin/body',$data);
		 }else{
			if( $session['login_branch'] == 0 ){
				$data['allBranch'] = $this->Branch_model->get_all_branch();
			}
	   	   // $data['patient']=$this->Patient_model->get_pending_discharge_patient_list();
			$data['_view'] = 'admin/patient/pending_discharge_list';
			$this->load->view('layouts/admin/body',$data);
		 }
		}
			/**
     * Details of discharge details patient
	 * @param $id - primary key to get record
	 *
     */
	function discharge_details($id){
		$userGroupID=$this->session->userdata('group_id');
		 if($userGroupID==13) {
			$this->session->set_flashdata('error', 'You have no permission to access this page');
		    $data['_view'] = 'admin/access_denied';
			$this->load->view('layouts/admin/body',$data);
		 }else{
			$dischargeDetails=$this->Patient_model->get_discharge_patient_details($id);
			if(!empty($dischargeDetails)){
            $data['patient'] = $this->Patient_model->get_patient($id);
		    $data['id'] = $id;
	        $data['_view'] = 'admin/patient/discharge_details';
	        $this->load->view('layouts/admin/body',$data);
			}else{
			$this->session->set_flashdata('error', 'Discharge patient details not found');
		   redirect('admin/patient/discharge_list');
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
		      $data['_view'] = 'admin/patient/discharge_summary';
              $this->load->view('layouts/admin/body',$data);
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
			include(APPPATH.'views/admin/patient/print_summary.php');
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
	    $dataStock=array("medicine_id"=>$patientMedicineDetail['medicine_id'],"qty"=>$patientMedicineDetail['qty'],'type'=>'booked');
	    $this->Medicine_model->update_medicine_stock($dataStock);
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
		 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Updated medicine to patient uhid:-{$patientUHID} and patient name:- {$patientName} on Date:- {$todayDate}";
		 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHID,'log_title'=>'Patient Medicine updated','notes'=>$notes);
		 $this->Logs_model->write_logs($logData);
	 //admin logs end
	$this->session->set_flashdata('success', 'Patient Medicine Status Updated successfully');
	redirect('admin/patient/medicine/'.$patientMedicineDetail['patient_id']);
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
	    redirect('admin/patient/medicine/'.$patient_id);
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
	 redirect('admin/patient/medicine/'.$patient_id);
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
			  redirect('admin/patient/medicine/'.$patient_id);
			}else{
			  if(html_escape($this->input->get('discharge'))=='yes'){
				redirect('admin/patient/discharge_bill/'.$patient_id);
			  }else{
			    redirect('admin/patient/bill/'.$patient_id);
			  }
			}
		  }else{
		    $this->session->set_flashdata('error', 'Discount already added to patient');
			 if($discountFrom=='pharma'){
				 redirect('admin/patient/medicine/'.$patient_id);
			  }else{
			      if(html_escape($this->input->get('discharge'))=='yes'){
				   redirect('admin/patient/discharge_bill/'.$patient_id);
			     }else{
			       redirect('admin/patient/bill/'.$patient_id);
			     }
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
			if($PatientPayment['patient_type']=='opd'){
			$patientDetails=$this->Payment_model->get_opd_patient_payment_details($PatientPayment['patient_id']);
			}else{
			$patientDetails=$this->Payment_model->get_patient_payment_details($PatientPayment['patient_id']);
			}
			$branchDetail=$this->Branch_model->get_branch($patientDetails['branch_id']);
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/patient/print_patient_payment.php');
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

			/* check Wallet remaning from server */
			__checkWalletExist($_POST);
			__checkArogyaExist($_POST);

	        $branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
		    $UserGroupID=$this->session->userdata('group_id');
			

            $payment_mode    = $_POST['payment']['payment_mode'][0]??'';
			$payment_method  = $_POST['payment']['payment_method'][0]??''; 
			$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
			$transation_date = $_POST['payment']['transaction_date'][0]??'';
			$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
			$order_date      = $_POST['payment']['order_date'][0]??'';
			
			if(empty($order_date)){
				$order_date=date('Y-m-d H:i:s');
			}else{
				$order_date=date('Y-m-d', strtotime($order_date)). " " . date('h:i:s');
			}

			if( !empty($transation_date) ){
				$transation_date = date('Y-m-d', strtotime($transation_date)) . " " . date('h:i:s');
			}
			
			$recievedAmount =html_escape($this->input->post('recieved_amount'));
			$dueAmount =html_escape($this->input->post('due_amount'));
			$patientDiscount= $this->Discount_approval_model->get_patient_service_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			$PatientServices = $this->Therapy_model->get_patient_service_list($patient_id);
			if(!empty($PatientServices)){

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

			$totalDiscountPrice = trim($totalDiscountPrice);

			$voucherMedicine = medicineVoucher($_POST['voucherDetails'], $totalServicesPrice, $totalDiscountPrice, $PatientServices);
			if($voucherMedicine){
				extract($voucherMedicine);
				$totalDiscountPrice = $disAmount;
			}

			
			$walletDiscount = discountCalculation($_POST['walletHistory'], $totalServicesPrice, $totalDiscountPrice);
			if( $walletDiscount ){
				extract($walletDiscount);
				$totalDiscountPrice = $disAmount;
			}

			if($jsPoint = jsPointDiscount($_POST, $totalServicesPrice)){
				extract($jsPoint);
				$totalDiscountPrice = $disAmount;
			}



			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
            $totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		    $newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id']=$patientDetails['id'];
			$invoice['branch_id']=$patientDetails['branch_id'];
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
			$invoice['patient_type']='non_opd';
			$invoice['created']=$order_date;
			$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($invoiceID){
			 if($totalDiscountPrice>0){
			 $updInvoice=array('invoice_id'=>$invoiceID);
			 $this->Discount_approval_model->service_discount_update($patient_id,$updInvoice);
			}else{
			 $discountNotApproved = $this->Discount_approval_model->get_patient_pending_discount($patient_id,'service','ipd');
			  if(!empty($discountNotApproved)){
				$pmParams=array('invoice_id'=>$invoiceID,'status'=>'expired');
			  	$this->Discount_approval_model->patient_pending_discount_update($patient_id,'service','ipd',$pmParams);
			  }
			}
			//$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$kansoftBranchId=$patientDetails['api_branch_id'];
			$order=array();
			$order['branch_id']=$patientDetails['branch_id'];
			$order['patient_uhid']=$patientDetails['uhid'];
			$order['contact_no']=$patientDetails['contact_number'];
			$order['customer_name']=$patientDetails['patient'];
			$order['email_address']=$patientDetails['email_address'];
			$order['address']=$patientDetails['address'];
			$order['dob'] = '';
			$order['state']=$patientDetails['state'];
			$order['district']=$patientDetails['city'];
			$order['tehsil']=$patientDetails['tehsil'];
			$order['area']=$patientDetails['area'];
			$order['pin_code']=$patientDetails['pin_code'];
			$order['area_id']=$patientDetails['area_id'];
			$order['gender']=$patientDetails['gender'];
			$order['age']=$patientDetails['age'];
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
			$order['patient_type']=$patientDetails['patient_panel'];
			$order['doctor_id']=$patientDetails['doctor_id'];
			$order['added_by'] = $loginUserID;
			$order['group_id'] = $UserGroupID;
            $order['created_at']=$order_date.' '.date('H:m:s');
			$order['patient_admit_type']=$patientDetails['type'];
			$order['sell_type']='service';
			$order['crone']='no';
            $order['payment'] = json_encode($_POST['payment']);
            $order['doctorPitch'] = $_POST['doctorPitch']??'0';
			$order['remark'] = $payment_remark;
			$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;

			

			$payment_payload = $this->input->post('payment_payload');
			if(!empty($payment_payload)){
				$order['razarpay_payment_payload'] = $payment_payload;
			}

			if (!empty($_FILES['upload_receipt']['name'])) {
				$this->load->library('upload');

				// Define the upload path
				$upload_path = './public/uploads/razarpay_receipt/';
				
				if (!is_dir($upload_path)) {
					mkdir($upload_path, 0755, true);  // Create directory if it doesn't exist
				}
				
				$config['upload_path'] = $upload_path;
				$config['allowed_types'] = 'jpg|jpeg|png|gif';  // Allowed file types
				$config['max_size'] = 12288;  // Max file size (12MB)
				$config['file_name'] = 'uploaded_image_' . time();  // Set custom file name
		
				$this->upload->initialize($config);
		
				// Try uploading the file
				if ($this->upload->do_upload('upload_receipt')) {
					// Upload successful
					$upload_data = $this->upload->data();
					$file_name = $upload_data['file_name'];

					$order['razarpay_receipt'] = $file_name;

				} 

			}
           
           //print_r($order);
			$orderId = $this->Order_model->add_retail_order($order);
			if ($orderId && $payment_method == 'PayU' && !empty($transaction_id)) {
						$this->Invoice_payu_payment_logs_model->attach_order_id(
								$patientDetails['uhid'],				
								$patientDetails['id'],
								'patient',
								$orderId
							);
								// $this->db
								// 	->where('transaction_id', $transaction_id)
								// 	->where('payment_status', 'success')
								// 	->where('order_id IS NULL', null, false) // attach only unused payment
								// 	->order_by('id', 'DESC')
								// 	->limit(1)
								// 	->update('invoice_payu_payment_logs', [
								// 		'order_id' => $orderId
								// 	]);
							}
			__payByWallet(array_merge($_POST, [
					"order_id" => $orderId,
					"invoice_id" => $invoiceID,
					"patient_uhid" => $patientDetails["uhid"]
			]));

			if($orderId>0){
			     $OrderDate=$order_date.' '.date('H:m:s');
				 if(!empty($payment_payload)){
					$payload 		= json_decode($payment_payload,true);
					$p2pRequestId 	= $payload['p2pRequestId'];
					$this->Razarpay_pos_machine_model->updatepaymentorder($p2pRequestId,$orderId,$payment_payload);
				}
				//$PatientPayment=array('uhid'=>$patientDetails['uhid'],'patient_id'=>$patient_id,'title'=>'Service Bill Payment','price'=>$totalPayable,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>'opd','invoice_id'=>$invoiceID,'order_id'=>$orderId,'remark'=>$payment_remark);
				//$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
				$invParams=array('order_id'=>$orderId);
				$this->Patient_invoices_model->update_invoice($invoiceID,$invParams);
			$orderProductArr=array();
			//print_r($PatientServices);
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

					 $orderProductArr2=array('order_id'=>$orderId,'product_id'=>$Service['product_id'],'medicine_id'=>$Service['id'],'medicine_name'=>$Service['service_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$Service['service_price'],'price'=>$Service['service_price'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$Service['prodcode'],'hsn_code'=>$Service['hsn_code'],'gst_rate'=>$Service['gst_rate'],'s_tax'=>$Service['s_tax'],'c_tax'=>$Service['c_tax'],'gst_price'=> $totalGST,'created_at'=>$OrderDate);
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }
			 }

			 if(count($productArray)>0){
			    if($patientDetails['type']=='ipd'){ $patienType='I'; }else{ $patienType='D'; }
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
				$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $patientDetails['contact_number'],
				"PatientId" => $patientDetails['uhid'],
				"Customer_FName" => $patientDetails['patient'],
				"Address" => $patientDetails['address'],
				"AREA_ID" => $patientDetails['area_id'],
				"Gender" => $patientDetails['gender']=="Male" ? 'M' : 'F',
				"DISCOUNT" => (!empty($totalDiscountPrice))?$totalDiscountPrice : 0,
				"DELIVERY_CHARGES" => 0.0,
				"ORDER_PRICE" => $totalPayable,
				"ORDER_DATE" => $order_date,
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)),
				"orderProducts" => $orderArray,
				);

				

				__voucherUsage(array_merge($_POST, [
						"order_id" => $orderId,
						"invoice_id" => $invoiceID,
						"patient_uhid" => $patientDetails["uhid"],
						'patient_id' => $patientDetails['id']??0
				]));

				My_model::edit(['patient_id' => $patientDetails['id']], 'draft_billing', ['order_id' => $orderId ]);
				//$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);
                //print_r($getRetail);
                $pushOrderData=json_encode($pushOrder);
				//if($getRetail->status==1){
					//service bill not push to warehouse
				   //$this->Warehouse_api_model->pushretailorder($pushOrder);
				   $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>'Successfully saved','response_id'=>0,'status'=>1,'delivery_status'=>'delivered');
				   $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				//}else{
                 //  $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				 //  $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				//}

				if($_POST['arogyaToken']){
					__arogyaCoinsTxn(array_merge($_POST, [
						"order_id" => $orderId,
						"patient_uhid" => $patientDetails["uhid"],
						'slug_type'    => 'service'
					]));
				}
				    
				

				   if($patientDetails['branch_sms']!='off'){
				   //Patient invoice msm with pdf link Start
					if($patientDetails['patient_panel'] != 'TPA' && $patientDetails['patient_panel'] != 'TPA (Private Insurance)') {	 
					$orderid=base64_encode($orderId);
					$invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
					$sender = 'SHUDHI';
					$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
					//$message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS ";
					$message="Your invoice for treatment at Shuddhi HIIMS hospital is ready & the amount is $totalPayable. You can view it here $shortLink Thanks Team Shuddhi HIIMS";
					$mobile = $patientDetails['contact_number'];
					//$tempId=1007155792736449505;
					$tempId=1707176001178270558;
					@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					// Patient invoice sms end
				    }
				   }
			     redirect('admin/orders/invoice/'.$orderId);
			   }
      	      }
			 }
			}else{
             echo "No record found for invoice create";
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
            
			$recievedAmount =html_escape($this->input->post('recieved_amount'));
			$dueAmount =html_escape($this->input->post('due_amount'));
			$payment_mode    = $_POST['payment']['payment_mode'][0]??'';
			$payment_method  = $_POST['payment']['payment_method'][0]??''; 
			$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
			$transation_date = $_POST['payment']['transaction_date'][0]??'';
			$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
			$order_date      = $_POST['payment']['order_date'][0]??'';
			$expiry_date     = $_POST['expiry_date'];
			$batch_no        = $_POST['batch_no'];
			$_POST['isNonMedicine'] = $_POST['isNonMedicine']??0;

			if(empty($order_date)){
				$order_date=date('Y-m-d');
			}else{
				$order_date=date('Y-m-d', strtotime($order_date)). " " . date('h:i:s');
			}

			if( !empty($transation_date) ){
				$transation_date = date('Y-m-d', strtotime($transation_date)) . " " . date('h:i:s');
			}
			
			if(empty($payment_remark)){
			   $payment_remark ='Product/Medicine Bill Payment added by Pharmacist';
			}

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
		       redirect('admin/patient/bill/'.$patient_id);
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

			$disAmount = trim($disAmount);

			$voucherMedicine = medicineVoucher($_POST['voucherDetails'], $totalWithGST, $disAmount, $PatientMedicine);
			if($voucherMedicine){
				extract($voucherMedicine);
				$totalDiscountPrice = $disAmount;
			}
        	  
			  $walletDiscount = discountCalculation($_POST['walletHistory'], $totalWithGST, $disAmount);
			  if( $walletDiscount ){
				  extract($walletDiscount);
			  }

			if($jsPoint = jsPointDiscount($_POST, $totalWithGST)){
				extract($jsPoint);
				$totalDiscountPrice = $disAmount;
			}


            $totalWithGST = $this->Order_model->number_decimal_format($totalWithGST);
            $totalTax = $this->Order_model->number_decimal_format($totalTax);
			//echo "<pre>"; print_r($PatientMedicine); die;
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
			$invoice['gst_amount']=$totalTax;
			$invoice['patient_type']='non_opd';
			$invoice['created']=$order_date.' '.date('H:m:s');
			//echo "<pre>"; print_r($invoice); die;
			$invoiceID = $newInvoiceID = $this->Patient_invoices_model->add_invoice($invoice);
			if($newInvoiceID>0){
			  if($disAmount>0){
			   $pmParams=array('invoice_id'=>$newInvoiceID);
			   $this->Discount_approval_model->product_discount_update($patient_id,$pmParams);
			  }else{
			   $discountNotApproved = $this->Discount_approval_model->get_patient_pending_discount($patient_id,'product','ipd');
			    if(!empty($discountNotApproved)){
				 $pmParams=array('invoice_id'=>$newInvoiceID,'status'=>'expired');
			  	 $this->Discount_approval_model->patient_pending_discount_update($patient_id,'product','ipd',$pmParams);
			   }
			 }
			$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);

			$orderPrice=$totalWithGST-$disAmount;

			$kansoftBranchId=$branchDetail['branch_id'];
			$order=array();
			$order['branch_id']=$branchDetail['id'];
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
            $order['created_at']=$order_date.' '.date('H:m:s');
			$order['patient_admit_type']=$patientDetails['type'];
            $order['payment'] = json_encode($_POST['payment']);
            $order['doctorPitch'] = $_POST['doctorPitch']??'0';
			$order['remark'] = $payment_remark;
			$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;

			$payment_payload = $this->input->post('payment_payload');
		if(!empty($payment_payload)){
			$order['razarpay_payment_payload'] = $payment_payload;
		}

		if (!empty($_FILES['upload_receipt']['name'])) {
			$this->load->library('upload');

			// Define the upload path
			$upload_path = './public/uploads/razarpay_receipt/';
			
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0755, true);  // Create directory if it doesn't exist
			}
			
			$config['upload_path'] = $upload_path;
			$config['allowed_types'] = 'jpg|jpeg|png|gif';  // Allowed file types
			$config['max_size'] = 12288;  // Max file size (12MB)
			$config['file_name'] = 'uploaded_image_' . time();  // Set custom file name
	
			$this->upload->initialize($config);
	
			// Try uploading the file
			if ($this->upload->do_upload('upload_receipt')) {
				// Upload successful
				$upload_data = $this->upload->data();
				$file_name = $upload_data['file_name'];

				$order['razarpay_receipt'] = $file_name;

			} 

		}
           //print_r($order); die;
			$orderId = $this->Order_model->add_retail_order($order);
			if ($orderId && $payment_method == 'PayU' && !empty($transaction_id)) {
						$this->Invoice_payu_payment_logs_model->attach_order_id(
								$patientData['uhid'],				
								$patientData['id'],
								'patient',
								$orderId
							);
								// $this->db
								// 	->where('transaction_id', $transaction_id)
								// 	->where('payment_status', 'success')
								// 	->where('order_id IS NULL', null, false) // attach only unused payment
								// 	->order_by('id', 'DESC')
								// 	->limit(1)
								// 	->update('invoice_payu_payment_logs', [
								// 		'order_id' => $orderId
								// 	]);
							}	
			if($orderId>0){

				if(!empty($payment_payload)){
					$payload 		= json_decode($payment_payload,true);
					$p2pRequestId 	= $payload['p2pRequestId'];
					$this->Razarpay_pos_machine_model->updatepaymentorder($p2pRequestId,$orderId,$payment_payload);
				}
	
			    $OrderDate=$order_date.' '.date('H:m:s');
				//$PatientPayment=array('uhid'=>$patientData['uhid'],'patient_id'=>$patient_id,'title'=>'Product Bill Payment','price'=>$orderPrice,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>$patientDetails['type'],'invoice_id'=>$newInvoiceID,'order_id'=>$orderId,'remark'=>$payment_remark);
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
					 $orderProductArr2=array('order_id'=>$orderId,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>$barcode['barcode'],'unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=>$totalGST,'expiry_date'=>$expiry,'batch_no'=>$batch,'created_at'=>$OrderDate);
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
					 $orderProductArr2=array('order_id'=>$orderId,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=> $totalGST,'expiry_date'=>$expiry,'batch_no'=>$batch,'created_at'=>$OrderDate);
					 $productArray[]=array_merge($orderProductArr, $orderProductArr2);
					 }
				   }

				}
				if(count($productArray)>0){
				 $this->Order_model->add_order_product($productArray);
				 if($dueAmount>0){
					$dueParams=array(
					"UHID"=>$patientData['uhid'],
					"branch_id"=>$patientBranchID,
					"contact_number"=>$patientData['contact_number'],
					"patient_name"=>$patientData['patient'],
					"order_id"=>$orderId,
					"invoice_id"=>$newInvoiceID,
					"order_amount"=>$orderPrice,
					"recieved_amount"=>$recievedAmount,
					"due_amount"=>$dueAmount,
					"remark"=>"Order created by pharmacist",
					"added_by" => $loginUserID
					);
					$this->Order_model->add_patient_due_amount($dueParams);
				   }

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
				"DISCOUNT" => (!empty($disAmount))?$disAmount: 0,
				"DELIVERY_CHARGES" => 0.0,
				"ORDER_PRICE" => $orderPrice,
				"ORDER_DATE" => $order_date,
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $orderPrice)),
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
				 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>'delivered');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}else{
                 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}

				__payByWallet(array_merge($_POST, [
					"order_id" => $orderId,
					"invoice_id" => $newInvoiceID,
					"patient_uhid" => $patientDetails["uhid"]
				]));

				if($_POST['arogyaToken']){
					__arogyaCoinsTxn(array_merge($_POST, [
						"order_id" => $orderId,
						"patient_uhid" => $patientDetails["uhid"],
						'slug_type'    => 'product'
					]));
				}
				
                if($patientDetails['branch_sms']!='off'){
                //Patient invoice msm with pdf link Start	 
				if($patientDetails['patient_panel'] != 'TPA' && $patientDetails['patient_panel'] != 'TPA (Private Insurance)') {	
    			 $orderid=base64_encode($orderId);
    			 $invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
    			 $sender = 'SHUDHI';
    			 $shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
    			 $message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS ";
    			 $mobile = $patientData['contact_number'];
    			 $tempId=1007155792736449505;
    			 @$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
    			// Patient invoice sms end
				}
                }
                redirect('admin/orders/invoice/'.$orderId);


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
				"DISCOUNT" => (!empty($totalPrice))? $totalPrice: 0,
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
                redirect('admin/patient/medicine/'.$patient_id);
				//print_r($retailOrderStatus);
				//echo json_encode($pushOrder);
				//die;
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
			    $data['_view'] = 'admin/patient/discharge_bill';
                $this->load->view('layouts/admin/body',$data);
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
		$ShiftedID=$this->Patient_model->add_patient_shifted($params);
		if($ShiftedID>0){
		 //$Shtparams=array("type"=>$shifted_to);
		 $Shtparams=array("status"=>"inactive");
		 $this->Patient_model->update_patient($patient_id,$Shtparams);
		 $patient_shifted_id  = $this->Patient_model->shift_patient_with_type($patient_id,$shifted_to);
		 $this->session->set_flashdata('success', 'patient shifted successfully! Please fill Details');
         if($shifted_to=='ipd'){
		    redirect('admin/patient/ipd_shift_process/'.$patient_shifted_id);
          }else{
			$patientRoom=$this->Room_model->get_patient_room($patient_id);
             if(!empty($patientRoom)){
			 $StatsParams=array('status'=>'inactive');
			 $this->Room_model->update_patient_room($patient_id,$StatsParams);
             $roomData=array('available'=>'cleaning');
	         $this->Beds_model->update_bed($patientRoom['bed_number'],$roomData);
			}
		    redirect('admin/patient/daycare_shift_process/'.$patient_shifted_id);
		  }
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
		    $data['_view'] = 'admin/patient/nursing_note';
            $this->load->view('layouts/admin/body',$data);
        }

    }

    /**
	 * List Page for all Day care patirnt.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function all_daycare(){
		$branchId = $this->uri->segment(4);			
		$data['patient'] = $this->Patient_model->get_all_daycare_patient($branchId);
        $data['_view'] = 'admin/patient/all_daycare';
        $this->load->view('layouts/admin/body',$data);
    }

    /**
	 * List Page for patirnt according to filter.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function dashboard($param){
		$branchId = $this->uri->segment(5);
		$data['patient'] = $this->Patient_model->get_filter_patient($param,$branchId);
        $data['_view'] = 'admin/patient/dashboard_index';
        $this->load->view('layouts/admin/body',$data);
    }

    /**
	 * List Page for patirnt according to filter.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function today_discharge(){
	    $data['patient'] = $this->Patient_model->today_discharge_patient();
        $data['_view'] = 'admin/patient/today_discharge';
        $this->load->view('layouts/admin/body',$data);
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
				 'building_id' => html_escape($this->input->post('building_id')),
				 'floor_id' => html_escape($this->input->post('floor_id')),
				 'room_id' => html_escape($this->input->post('room_id')),
				 'bed_number' => html_escape($this->input->post('bed_number')),
				 'room_attendant_id' => html_escape($this->input->post('room_attendant_id')),
				 'bed_number_attend' => html_escape($this->input->post('bed_number_attend')),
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
				if($patientRoom['bed_number_attend']!=$params_room['bed_number_attend']){
					$roomData1=array('available'=>'no');
					$this->Beds_model->update_bed($params_room['bed_number_attend'],$roomData1);
					if(!empty($patientRoom['bed_number_attend'])){
					   $roomData1=array('available'=>'cleaning');
					   $this->Beds_model->update_bed($patientRoom['bed_number_attend'],$roomData1);
					   
					}
				}
			}
			My_Model::edit(['id' => $pid], 'patient', ['status' => 'active' ]);
			redirect('admin/patient/index');
		  }
	    $data['patient']=$this->Patient_model->get_patient($pid);
		$data['patientPkg']=$this->Package_model->get_patient_active_package($pid);
	    $data['_view'] = 'admin/patient/ipd_Shift_process';
        $this->load->view('layouts/admin/body',$data);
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
			}
			My_Model::edit(['id' => $pid], 'patient', ['status' => 'active' ]);
			redirect('admin/patient/daycare');
		  }
	    $data['patient']=$this->Patient_model->get_patient($pid);
		$data['patientPkg']=$this->Package_model->get_patient_active_package($pid);
        $data['_view'] = 'admin/patient/daycare_Shift_process';
        $this->load->view('layouts/admin/body',$data);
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
                redirect('admin/patient/bill/'.$pid);
            }else{
                $data['_view'] = 'admin/patient/edit_patient_payment';
                $this->load->view('layouts/admin/body',$data);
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
                redirect('admin/patient/index/');

		  }else{
            $data['_view'] = 'admin/patient/patient_lama';
            $this->load->view('layouts/admin/body',$data);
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
                  redirect('admin/patient/medicine/'.$id);
                  }else{
				  $this->session->set_flashdata('error', 'Open Medicine Failed Add to patient');
                  redirect('admin/patient/medicine/'.$id);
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
	  redirect('admin/patient/medicine/'.$patientMedicineDetail['patient_id']);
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
					 redirect('admin/patient/medicine/'.$getMedicine['patient_id']);
					}
				}

		   }else{
			 $data['medicine']=$getMedicine;
             $data['_view'] = 'admin/patient/open_medicine_form';
             $this->load->view('layouts/admin/body',$data);
            }
		 }

	}


	/**
     *  patient free Medicine update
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
			       redirect('admin/patient/medicine/'.$patient_id);
				   }
				}
		 }else{
          echo "Invalid Medicine";
		 }

	}

		/**
     *  IPD patient history function
	 * @param $id - primary key to get record
	 *
     */
	function history($id=-1){
      $params = array(
			 'chief_complaint' => html_escape($this->input->post('chief_complaint')),
			 'associated_complaint' => html_escape($this->input->post('associated_complaint')),
			 'general_ho' => html_escape($this->input->post('general_ho')),
			 'stress' => html_escape($this->input->post('stress')),
			 'bowel' => html_escape($this->input->post('bowel')),
			 'appetate' => html_escape($this->input->post('appetate')),
			 'micturition' => html_escape($this->input->post('micturition')),
			 'sleep' => html_escape($this->input->post('sleep')),
			 'medicine_history' => html_escape($this->input->post('medicine_history')),
             'diagnose' => html_escape($this->input->post('diagnose')),
			 'k_c_o' => html_escape($this->input->post('k_c_o')),
			 'gyne_obs' => html_escape($this->input->post('gyne_obs')),
		);

		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient($id);
			$patientRegArr = $this->Registration_model->get_patient_registration($data['patient']['patient_id']);
            $data['patient']['gender']=$patientRegArr['gender'];
		    //$this->session->set_userdata('previous_url', current_url());
		    if(isset($_POST) && count($_POST) > 0){
			    if(!empty($this->input->post('medicine_history'))){
				 $params['female_mc']=$this->input->post('female_mc');
			    }
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
                $params['uhid'] = $data['patient']['uhid'];
			    $historyID=$this->Appointment_model->add_patient_history($params);
				if($historyID){
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['patient']['uhid'];
				 $patientName=$patientRegArr['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $chiefComplaintName=$params['chief_complaint'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Added Patient history to patient uhid:-{$patientId} and patient name:- {$patientName} and added with chief complainet name:-{$chiefComplaintName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient History added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				 $this->session->set_flashdata('success', 'Patient History Added successfully');
                redirect('admin/patient/history/'.$id);
            }else{
			    $data['_view'] = 'admin/patient/history';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

	function service_list($patient_id){

		

		$totalService = html_escape($this->input->post('total_service'));
		$paramss = array(
		   'doctor_id' => html_escape($this->input->post('doctor_id')),
		   'service_category' => 'SERVICE',
		   'service_subcategory' => html_escape($this->input->post('service_subcategory')),
		   'service_id' => html_escape($this->input->post('service_id')),
		   'time_slot' => html_escape($this->input->post('time_slot')),
		   'doctor_remark' => html_escape($this->input->post('remark')),
		);

	   	if(isset($patient_id) && $patient_id>0){

			$data['patient'] = $this->Patient_model->get_patient_details($patient_id);
			$data['services'] = $this->Therapy_model->get_patient_service_list($patient_id);
			$loginUserID=$this->session->userdata('id');
			$UserGroupID=$this->session->userdata('group_id');
		  if(isset($_POST) && count($_POST) > 0){
			$countServices = array_sum($_POST['total_service']) + $_POST['alreadyAddedServices'];

			if($countServices > MAX_ADDABLE_SERVICES){
				_setAlert('error_flash', "You can only add up to ".MAX_ADDABLE_SERVICES. "services.", 1);
			}

			  $success=true;
			  for($i=0;$i<count($paramss['doctor_id']);$i++){
					$no_of_therapy = $_POST['total_service'][$i];
					$params['doctor_id'] = $this->input->post('doctor_id')[$i];
					$params['service_category'] ='SERVICE';
					$params['service_subcategory'] = $this->input->post('service_subcategory')[$i];
					$params['service_id'] = $this->input->post('service_id')[$i];
					$params['time_slot'] = $this->input->post('time_slot')[$i];
					$params['doctor_remark'] = $this->input->post('doctor_remark')[$i];
					$params['patient_id']= $data['patient']['id'];
					$params['added_by'] = $loginUserID;
					$params['group_id'] = $UserGroupID;
					$params['patient_id']= $data['patient']['id'];
					$params['uhid'] = $data['patient']['uhid'];
					$params['branch_id'] = $data['patient']['branch_id'];
					$params['status'] = 'completed';
					$params['patient_type'] = $data['patient']['type'];
				    $serviceData=$this->Therapy_model->get_service($params['service_id']);
					if(!empty($serviceData)){
							$params['product_id']=$serviceData['product_id'];
							$params['service_name']=$serviceData['name'];
							$params['service_price']=$serviceData['price'];
							$params['prodcode']=$serviceData['prodcode'];
							$params['hsn_code']=$serviceData['hsn_code'];
							$params['therapist_id'] = $this->input->post('therapist_id')[$i];
					}
					for($j=0;$j<$no_of_therapy;$j++){
						$serviceID=$this->Patient_model->add_patient_service($params);
					}
					if(!$serviceID){
						$success=false;
					}
			  }

			  if($success){
					$this->session->set_flashdata('success', 'Service added to patient successfully');
					redirect('admin/patient/service_list/'.$patient_id);
			  }else{
				  echo "no";
			  }

		  }else{
			$data['_view'] = 'admin/patient/service_list';
		   $this->load->view('layouts/admin/body',$data);
		  }
	   }
	 }
	   	    /**
     * Deleting Patient Services
	 * @param $id - primary key to delete record
	 *
     */
    function service_delete($id=-1){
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
			 $therapyName=$therapy['service_name'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the Service id:-<b>{$therapyId}</b> and Service name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Service deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient Service deleted successfully');
          redirect('admin/patient/service_list/'.$therapy['patient_id']);
         }
         else
         show_error('The Service you are trying to delete does not exist.');
		}
    }

		/**
     *  patient Service Edit and update
	 * @param $id - primary key to get record
	 *
     */
	function service_edit($id=-1){
	   $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'service_subcategory' => html_escape($this->input->post('service_subcategory')),
			 'service_id' => html_escape($this->input->post('service_id'))
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['therapy']=$this->Therapy_model->get_patient_service_byid($id);
		    if(isset($_POST) && count($_POST) > 0){
			 $therapy=$this->Therapy_model->get_service($params['service_id']);
			 $params['product_id']=$therapy['product_id'];
			 $params['service_name']=$therapy['name'];
             $params['service_price']=$therapy['price'];
             $params['prodcode']=$therapy['prodcode'];
             if(!empty(html_escape($this->input->post('status')))){
				$loginUserID=$this->session->userdata('id');
				$status=html_escape($this->input->post('status'));
				$params['status']=$status;
				$params['service_date']=date('Y-m-d');
				$params['completed_by']=$loginUserID;
			 }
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
					 $oldCatID=$data['therapy']['service_subcategory'];

					 $newTherapyID=$params['service_id'];
					 $newDocID=$params['doctor_id'];
					 $newCatID=$params['service_subcategory'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Service with Service id:-<b>{$oldTherapyID}</b> new Service id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Service Category id:-<b>{$oldCatID}</b> new Service Category id:-<b>{$newCatID}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Therapy Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end

					}
			 $this->session->set_flashdata('success', 'Patient Service updated successfully');
			 redirect('admin/patient/service_list/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'admin/patient/service_edit_form';
             $this->load->view('layouts/admin/body',$data);
            }
		 }

	}

	/**
     * Patient form download Details
	 *
     */
	function patient_form($id){
	    ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');
		// $patientcghs=$this->Patient_model->get_cghs_patient_details($id);
    	if( $_GET['type'] ){
			$patientcghs=$this->Patient_model->get_patientDayCare($id);
			$uhid = $patientcghs['uhid'];
		}else{
			$patientcghs=$this->Patient_model->get_patientcghs_details($id);
			$uhid = $patientcghs['uhid'];
		}
		$patientInitialAssessment = $this->db->where('uhid',$uhid)->get('patient_initial_assessment')->result();
	    // print_r($counttherapy);
	    // die;
		// get the HTML
		ob_start();
		include(APPPATH.'views/admin/patient/patient_form.php');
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
     *  patient scan form upload function by patient uhid
	 * @param $id - primary key to get record
	 *
     */
	function form($id=-1){
      $patient_form = "";
      $params = array(
			 'patient_form' => $patient_form,
			 'remark' => html_escape($this->input->post('remark')),
		);

			if(isset($_POST) && count($_POST) > 0)
				{
			   	  if(strlen($_FILES['patient_form']['name'])>0 && $_FILES['patient_form']['size']>0)
					{
						$image = time().'-'.$_FILES["patient_form"]['name'];
						$config['upload_path']    = "./public/uploads/images/patient_form";
						$config['allowed_types']  = "gif|jpg|jpeg|png|pdf";
						$config['max_size']       = 5242880; // 5mb
						$config['file_name'] = $image;
						$this->load->library('upload', $config);
						if(!$this->upload->do_upload('patient_form'))
						{
							$error = array('error' => $this->upload->display_errors());
							$this->session->set_flashdata('error', $error['error']);
							redirect('admin/patient/form/'.$id);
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
				$this->session->set_flashdata('success', 'patient Report Added successfully');
                redirect('admin/patient/form/'.$id);
			   }else{
				$this->session->set_flashdata('success', 'No record found');
                redirect('admin/patient/form/'.$id);
			   }
            }else{
			    $data['_view'] = 'admin/patient/scan_patient_form';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }
	/* Update User aprroval */
	public function attended_status_changed()
	{
	    //get hidden values in variables
		$id = $this->input->post('id');
		$bed_number_attend = $this->input->post('bed_number_attend');
		$patientRoom=$this->Room_model->get_patient_room($id);

		if($bed_number_attend){
			$user_status = $bed_number_attend;
		}else{
			$user_status = '';
		}

		$data = array('bed_number_attend' => $user_status );

		$this->db->where('patient_id',$id);
		$this->db->update('patient_room', $data); //Update status here
        if($patientRoom['bed_number_attend'] != $bed_number_attend){
		 $roomData=array('available'=>'no');
		 $this->Beds_model->update_bed($bed_number_attend,$roomData);
		 if(!empty($patientRoom['bed_number_attend'])){
			$roomData=array('available'=>'cleaning');
		    $this->Beds_model->update_bed($patientRoom['bed_number_attend'],$roomData);
		 }
		}
	    redirect('admin/patient/room/'.$id);;
	}

	function draft_invoice($patientId){
	    $patient_service = $this->Therapy_model->get_patient_draft_service_list($patientId);
	    $PatientServiceList = $this->Therapy_model->get_patient_service_list_draft($patientId);
	    $patientServiceDiscount = $this->Patient_model->get_discount_app($patientId);
	    $discount_ser_percentage= $patientServiceDiscount['discount_percentage'];
	    $discount_ser_fixed = $patientServiceDiscount['discount_fixed'];
	    ob_start();
		include(APPPATH.'views/admin/patient/draft_invoice.php');
	    $html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
		$mpdf->SetDisplayMode('fullpage');
		//==============================================================
		$mpdf->autoScriptToLang = true;
		$mpdf->baseScript = 1;
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filePath);
		$mpdf->Output();
		exit;
	}

	function draft_invoice_medicine($patientId){
	    $patient_medicine = $this->Therapy_model->get_patient_draft_medicine_list($patientId);
	    $PatientMedicineList = $this->Therapy_model->get_patient_medicine_list_draft($patientId);
	    $patientServiceDiscount = $this->Patient_model->get_discount_medicine_app($patientId);
	    $discount_ser_percentage = $patientServiceDiscount['discount_percentage'];
		$discount_ser_fixed = $patientServiceDiscount['discount_fixed'];
		$discount_ser_status = $patientServiceDiscount['status'];
	    ob_start();
		include(APPPATH.'views/admin/patient/draft_invoice_medicine.php');
	    $html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
		$mpdf->SetDisplayMode('fullpage');
		//==============================================================
		$mpdf->autoScriptToLang = true;
		$mpdf->baseScript = 1;
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filePath);
		$mpdf->Output();
		exit;
	}

		/**
     *  panel patient Therapy
	 * @param $id - primary key to get record
	 *
     */
	 function panel_therapy($id=-1){
	 $totalTherapy = html_escape($this->input->post('total_therapy'));
      $params = array(
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'therapy_category' => html_escape($this->input->post('therapy_category')),
			 'therapy_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
			 'doctor_remark' => html_escape($this->input->post('remark')),
			 'therapy_type' => html_escape($this->input->post('therapy_type')),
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
				$params['status'] = 'pending';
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
				 $therapyName=$therapy['medicine_name'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$therapyName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy Added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Therapy added to patient successfully');
				redirect('admin/patient/panel_therapy/'.$id);
			}else{
				$data['_view'] = 'admin/patient/panel_therapy';
				$this->load->view('layouts/admin/body',$data);
			}
        }

    }

	/**
     *  patient Therapy update
	 * @param $id - primary key to get record
	 *
     */
	function panel_therapy_update(){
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
				  $therapyID=base64_encode($id);
				  $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				  $sender = 'HIIMSH';
				  $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
				  $patient_name=$getDetails['patient_name'];
				  $therapy_name=$getDetails['therapy_name'];
				  $message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  $mobile = $getDetails['contact_number'];
				  $tempId=1007493030384117193;
				  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				}
		    }
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('admin/patient/panel_therapy/'.$patient_id);
		}

	}

	/**
     *  patient Therapy Edit and update
	 * @param $id - primary key to get record
	 *
     */
	function panel_therapy_edit($id=-1){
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
            if(isset($_POST) && count($_POST) > 0){
			 $therapy=$this->Therapy_model->get_therapy($params['therapy_id']);
			 $params['therapy_name']=$therapy['medicine_name'];
             $params['therapy_price']=$therapy['price'];
             $params['prodcode']=$therapy['product_code'];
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
			 redirect('admin/patient/panel_therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'admin/patient/panel_therapy_form';
             $this->load->view('layouts/admin/body',$data);
            }
		 }

	}

	    /**
     * Deleting therapy
	 * @param $id - primary key to delete record
	 *
     */
    function panel_therapy_delete($id=-1){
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
          redirect('admin/patient/panel_therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }

	 /**
     * print patient care bill
	 * @param $export_type - PDF type
     */
	function print_patient_panel_care_bill($patient_id=-1){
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
			if($patientBranchID!=$branchId){
			   $this->session->set_flashdata('error', 'Login Branch not match Patient Branch');
		       redirect('admin/patient/bill/'.$patient_id);
			}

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
			$invoice['patient_type']='non_opd';
			$invoice['added_by'] = $loginUserID;
			$invoice['created']=$invoice_date.' '.date('h:i:s');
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
			redirect('admin/invoice/service_export/'.$invoiceID);
			}
	}



  /**
     *  OPD patient patient_pdf_file Details
   * @param $id - primary key to get record
   *
     */
   function patient_pdf_file($id=-1){
      $data['id'] = $id;
      if(isset($id) && $id>0){
          $data['patient'] = $this->Patient_model->get_patient_details($id);
          $data['_view'] = 'admin/patient/patient_pdf_file';
          $this->load->view('layouts/admin/body',$data);
      } else {
        $this->session->set_flashdata('error', 'Invalid ID');
        $data['_view'] = 'admin/patient/patient_pdf_file';
        $this->load->view('layouts/admin/body',$data);
      }
    }


    function discharge_patient_pdf_file($id=-1){
       $data['id'] = $id;
       if(isset($id) && $id>0){
           $data['patient'] = $this->Patient_model->get_patient_details($id);
           $data['_view'] = 'admin/patient/discharge_patient_pdf_files';
           $this->load->view('layouts/admin/body',$data);
       } else {
         $this->session->set_flashdata('error', 'Invalid ID');
         $data['_view'] = 'admin/patient/discharge_patient_pdf_files';
         $this->load->view('layouts/admin/body',$data);
       }
     }


    function upload_patient_pdf_file($id=-1) {
      $loginUserID=$this->session->userdata('id');
      $UserGroupID=$this->session->userdata('group_id');
      $branchId=$this->session->userdata('login_branch');
      //echo $id;
      $getPatient = $this->Patient_model->get_patient_details($id);
      if($getPatient['uhid'] == $this->input->post('patient_uhid')) {
        // print('<pre>');
        // print_r($getPatient);
        // print_r($_POST);
        // print_r($_FILES);
        // print('</pre>');
        // echo "login user: ".$loginUserID." group id: ".$UserGroupID." branch id: ".$branchId;
        if($UserGroupID==7) {
          $add_by_group_name = 'accountant';
          $updated_by_group_name = 'accountant';
        } else if($UserGroupID==8) {
          $add_by_group_name = 'receptionist';
          $updated_by_group_name = 'receptionist';
        } else if($UserGroupID==3) {
          $add_by_group_name = 'doctor';
          $updated_by_group_name = 'doctor';
        } else {
          $add_by_group_name = '';
          $updated_by_group_name = '';
        }

        $params = array(
          'branch_id' => $branchId,
          'uhid' => html_escape($this->input->post('patient_uhid')),
          'pdf_title' => html_escape($this->input->post('pdf_title')),
          'patient_type' => html_escape($this->input->post('patient_type')),
          'added_by' => $loginUserID,
          'add_by_group_name' => $add_by_group_name
        );

        if (!empty($_FILES['pdf_file']['name'])) {
          $getUhid = html_escape($this->input->post('patient_uhid'));
          $getPdfTitle = html_escape($this->input->post('pdf_title'));
          // $_FILES['file']['name']      = time().'_'.$getUhid.'_'.$getPdfTitle;
          $_FILES['file']['name']      = time().'-pdf-file-'.$_FILES['pdf_file']['name'];
          $_FILES['file']['type']      = $_FILES['pdf_file']['type'];
          $_FILES['file']['tmp_name']  = $_FILES['pdf_file']['tmp_name'];
          $_FILES['file']['error']     = $_FILES['pdf_file']['error'];
          $_FILES['file']['size']      = $_FILES['pdf_file']['size'];

          if (!in_array($_FILES['file']['type'], $this->validExtension)) {
            $this->session->set_flashdata('error', 'Invalid file type. Please upload Valid PDF File');
            redirect('admin/patient/patient_pdf_file/'.$id);
          }

          $config['upload_path']       = "./public/uploads/images/patient_pdf_file";
          $config['allowed_types']     = "pdf";
          $config['max_size']          = 1024 * 35; // <= 35Mb; 9979480;
          $new_name = time().'_'.$getUhid.'_'.$getPdfTitle;
          $config['file_name'] = $new_name;

          $this->load->library('upload', $config);

          if ($this->upload->do_upload('file')) {
            $upload_data   		      = $this->upload->data();
            $patientPdfFile			  = "uploads/images/patient_pdf_file/" . $upload_data['file_name'];
            $params['pdf_file'] = $patientPdfFile;
            $addPatientPdfFile = $this->Patient_model->add_patient_pdf_file($params);
            $this->session->set_flashdata('success', 'Patient PDF File Added Successfully.');
            redirect('admin/patient/patient_pdf_file/'.$id);
          } else {
            $this->session->set_flashdata('error', 'File is too Large');
            redirect('admin/patient/patient_pdf_file/'.$id);
          }
        }
      }

    }


    function edit_patient_pdf_file($id=-1) {
      $data['id'] = $id;
      if(isset($id) && $id>0){
          $data['patient_pdf_file'] = $this->Patient_model->edit_patient_pdf_file($id);
          $data['_view'] = 'admin/patient/edit_patient_pdf_file';
          $this->load->view('layouts/admin/body',$data);
      }
    }


    function update_patient_pdf_file($id=-1) {
      $loginUserID=$this->session->userdata('id');
      $UserGroupID=$this->session->userdata('group_id');

      if($UserGroupID==7) {
        $add_by_group_name = 'accountant';
        $updated_by_group_name = 'accountant';
      } else if($UserGroupID==8) {
        $add_by_group_name = 'receptionist';
        $updated_by_group_name = 'receptionist';
      } else if($UserGroupID==3) {
        $add_by_group_name = 'doctor';
        $updated_by_group_name = 'doctor';
      } else {
        $add_by_group_name = '';
        $updated_by_group_name = '';
      }

      // echo $id;
      if(isset($id) && $id>0){
        $patient_pdf_file = $this->Patient_model->edit_patient_pdf_file($id);
        if($patient_pdf_file['id'] == $id) {
          $params = array(
                      'pdf_title' => html_escape($this->input->post('pdf_title')),
                      'patient_type' => html_escape($this->input->post('patient_type')),
                      'updated_by' => $loginUserID,
                      'updated_by_group_name' => $updated_by_group_name,
                    );

            if (!empty($_FILES['pdf_file']['name'])) {
              $getUhid = html_escape($this->input->post('patient_uhid'));
              $getPdfTitle = html_escape($this->input->post('pdf_title'));
              // $_FILES['file']['name']      = time().'_'.$getUhid.'_'.$getPdfTitle;
              $_FILES['file']['name']      = time().'-pdf-file-'.$_FILES['pdf_file']['name'];
              $_FILES['file']['type']      = $_FILES['pdf_file']['type'];
              $_FILES['file']['tmp_name']  = $_FILES['pdf_file']['tmp_name'];
              $_FILES['file']['error']     = $_FILES['pdf_file']['error'];
              $_FILES['file']['size']      = $_FILES['pdf_file']['size'];

              if (!in_array($_FILES['file']['type'], $this->validExtension)) {
                $this->session->set_flashdata('error', 'Invalid file type. Please upload Valid PDF File');
                redirect('admin/patient/edit_patient_pdf_file/'.$id);
              }

              $config['upload_path']       = "./public/uploads/images/patient_pdf_file";
              $config['allowed_types']     = "pdf";
              $config['max_size']          = 1024 * 35; // <= 35Mb; 9979480;
              $new_name = time().'_'.$getUhid.'_'.$getPdfTitle;
              $config['file_name'] = $new_name;

              $this->load->library('upload', $config);

              if ($this->upload->do_upload('file')) {
                $upload_data   		      = $this->upload->data();
                $patientPdfFile			  = "uploads/images/patient_pdf_file/" . $upload_data['file_name'];
                $params['pdf_file'] = $patientPdfFile;

              } else {
                $this->session->set_flashdata('error', 'File is too Large');
                redirect('admin/patient/edit_patient_pdf_file/'.$id);
              }
            }
            $addPatientPdfFile = $this->Patient_model->update_patient_pdf_file($id,$params);
            $oldFile = 'public/'.$patient_pdf_file['pdf_file'];
            unlink($oldFile);
            $this->session->set_flashdata('success', 'Patient PDF File Updated Successfully.');
            redirect('admin/patient/edit_patient_pdf_file/'.$id);
        }
      }
    }
    
    public function diagnosis_update($patientID){
		if(isset($_POST) && count($_POST) > 0){ 
		 $params = array('diagnosis' => html_escape($this->input->post('patient_diagnosis')));
		 $patientID = html_escape($this->input->post('patient_id'));
		 $patientUHID = html_escape($this->input->post('patient_uhid'));
		 $updateStatus=$this->Patient_model->update_patient($patientID,$params);
		  if($updateStatus){
			 $regParams = array('diagnosis' => html_escape($this->input->post('patient_diagnosis')),'sub_diagnosis' => html_escape($this->input->post('sub_diagnosis')));
			 $this->db->where('uhid',$patientUHID);
             $status = $this->db->update('registration',$regParams);
			  $this->session->set_flashdata('success', 'Patient diagnosis update successfully');
              redirect('admin/patient/diet/'.$patientID);
		  }else{
			 $this->session->set_flashdata('error', 'Error please try again ');
             redirect('admin/patient/diet/'.$patientID); 
		  }
		}
	}
	
    public function doctor_change(){
      if(isset($_POST) && count($_POST) > 0){ 
        $patientID = html_escape($this->input->post('patient_id'));
		$branchID = html_escape($this->input->post('branch_id'));
		$doctorID = html_escape($this->input->post('doctor_id'));
		$newDoctorID = html_escape($this->input->post('new_doctor_id'));
		$invoices = $this->db->get_where('patient_invoices',array('patient_id'=>$patientID,'branch_id'=>$branchID,'patient_type'=>'non_opd'))->result_array();
	    $params=array('doctor_id'=>$newDoctorID);
	    $status = $this->db->where('id',$patientID)->update('patient',$params);
	    foreach($invoices as $invoice){
	      $this->db->where('id',$invoice['order_id']);
		  $status = $this->db->where('id',$invoice['order_id'])->update('orders',$params);
	    }
		 redirect('admin/patient/discharge_details/'.$patientID); 
        }
     }
	function export_pending_discharge_double($export_type='CSV'){
	  if($export_type=='CSV'){
	     // file name
		   $filename = 'pending_discharge_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   $this->db->order_by('id', 'desc');
		   $pendingDischargeData = $this->Patient_model->get_csv_export_pending_discharge();
		   // file creation
		   $file = fopen('php://output', 'w');
		   //$header = array("Id","Branch","UHID","Patient", "Parent Name","Patient Status", "Patient Status", "Discharged Date");
		   $header = array("Branch","UHID","Patient", "Parent Name","Patient Status", "Patient Type", "Discharged Date");

		   fputcsv($file, $header);
		   foreach ($pendingDischargeData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
	  }
	}
 

	 /* THERAPY TRACKER START */

	 function therapy_tracker(){
		$GET = htmlEscape($_GET);
        $data['service'] = $this->Services_model->get_daily_services($GET);		
		$data['branch'] = [];
		if( !getBranch() ){
			$data['branch'] = $this->Branch_model->get_all_branch();
		}
		$layout = 'layouts/admin/body';
		if( in_array(_allSession('group_id'), $this->clinicGroup) ){
			$layout = 'layouts/clinic/body';
		}
        $data['_view'] = 'admin/patient/therapy_tracker';
        $this->load->view($layout, $data);
    }

	function addTherapyTraker(){

		if($_SERVER['REQUEST_METHOD'] == 'POST'){

			$rules = [
				[ 'field' => 'uhid', 'label' => 'Patient UHID', 'rules' => 'required' ],
				[ 'field' => 'therapy_id', 'label' => 'Therapy', 'rules' => 'required'],
				[ 'field' => 'therapist_id', 'label' => 'Therapiest', 'rules' => 'required'],
				[ 'field' => 'start_time', 'label' => 'Start Time', 'rules' => 'required'],
				[ 'field' => 'end_time', 'label' => 'End Time', 'rules' => 'required'],
				[ 'field' => 'room', 'label' => 'Therapy Room', 'rules' => 'required'],
			];

			$this->form_validation->set_rules($rules);
			if (!$this->form_validation->run()){
				if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
					echo json_encode([ 'status' => false, 'heading' => 'Error', 'icon' => 'error', 'message' => validation_errors() ]);
					exit;
				}else{
					_setAlert('error_flash', validation_errors(), 1);
				}
			}

			$param = htmlEscape($_POST);
			$totalTherapy = 1;
			$patient_data = $this->Patient_model->get_patient_details($param['patient_id']);
			$params['doctor_id']         = $param['doctor_id'];
			$params['time_slot']         = date('Y-m-d H:i:s', strtotime($param['start_time']));
			$params['service_category']  = 'SERVICE';
			$params['service_id'] 		 = $param['therapy_id'];
			$params['therapist_id']      = $param['therapist_id'];
			$params['doctor_remark'] 	 =     $param['remark'];
			$params['added_by'] 		 = _allSession('id');
			$params['group_id'] = _allSession('group_id');
			$params['patient_id']  = $patient_data['id'];
			$params['uhid'] = $patient_data['uhid'];
			$params['branch_id'] = $patient_data['branch_id'];
			$params['status'] = 'pending';
			$params['patient_type']=$patient_data['type'];
			$params['room']=$param['room'];
			$params['track']= 1;
			$therapy=$this->Therapy_model->get_service($params['service_id']);
			if(!empty($therapy)){
				$params['product_id']=$therapy['product_id'];
				$params['service_subcategory']=$therapy['sub_category'];
				$params['service_name']=$therapy['name'];
				$params['service_price']=$therapy['price'];
				$params['prodcode']=$therapy['prodcode'];
				$params['hsn_code']=$therapy['hsn_code'];
			}
			
			$params['end_time']  = date('Y-m-d H:i:s', strtotime($param['start_time'] . " +{$param['end_time']} minutes"));

			if(isset($param['id'])){
				$updated = [
					'service_id'    => $param['therapy_id'],
					'therapist_id'  => $param['therapist_id'],
					'doctor_remark' => $param['remark'],
					'time_slot'     => date('Y-m-d H:i:s', strtotime($param['start_time'])),
					'end_time'      => $params['end_time'],
					'status'        => $param['status']
				];
				$this->db->where('id', $param['id'])->update('patient_services', $updated);
				$message = 'Therapy successfully updated';
			}else{
				$therapyID=$this->Patient_model->add_patient_service($params);
				$message = 'Therapy successfully added';
			}
			if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
				echo json_encode(['status' => true, 'heading' => 'Success', 'icon' => 'success', 'message' => 'Therapy successfully added.']);
				exit;
			}else{
				_setAlert('success_flash', $message, 1);
			}
		}
		
		$data = [];
		if(!empty($_GET['id'])){
			$data['edit'] = $this->Services_model->get_daily_services($_GET);
			$data['room'] = $this->db->where_in('gender_category', ['both', strtolower($data['edit'][0]['gender'])])->where(['branch_id' => getBranch() ])->get('therapy_room')->result();
		}
		$data['therapy'] = $this->Services_model->getServiceTracker();
		$data['therapist'] = $this->users_model->get_users_therapist();
		$this->load->view('admin/patient/addTherapyTracker', $data);
	}

	function newPatientDetails(){
		//VSHU9922023
		//SLBL16742024
		$GET = htmlEscape($_GET);
		$this->db->select('patient.id, patient.doctor_id, registration.patient, registration.gender')
		->join('registration', 'registration.uhid = patient.uhid')
		->join('patient_package', 'patient_package.patient_id = patient.id');

		if(in_array(_allSession('group_id'), $this->clinicGroup) ){
			$this->db->where('patient.patient_panel', 'NORMAL');
		}

		$details = $this->db->where([
			'patient.uhid' => "{$GET['uhid']}",
			'patient.status' => 'active',
			'patient.branch_id'  => getBranch()
		])->order_by('id', 'asc')->get('patient')->row();
		//echo $this->db->last_query();
		//print_r($details);die;
		if($details){
			$room = $this->db->where_in('gender_category', ['both', $details->gender])
							->where('branch_id', getBranch())
							->get('therapy_room')->result();
		}

		echo json_encode(['patient_detail' => $details, 'room' => $room??[] ]);
	}

	function getPatientDetails(){
		//VSHU9922023
		//SLBL16742024
		$GET = htmlEscape($_GET);
		$this->db->select('patient.id, patient.doctor_id, registration.patient, registration.gender')
		->join('registration', 'registration.uhid = patient.uhid')
		->join('patient_package', 'patient_package.patient_id = patient.id', 'left');

		if(in_array(_allSession('group_id'), $this->clinicGroup) ){
			$this->db->where('patient.patient_panel', 'NORMAL');
		}

		$details = $this->db->where([
			'patient.uhid' => "{$GET['uhid']}",
			'patient.status' => 'active',
			'patient.branch_id'  => getBranch()
		])->order_by('id', 'asc')->get('patient')->row();
		if($details){
			$room = $this->db->where_in('gender_category', ['both', $details->gender])
							->where('branch_id', getBranch())
							->get('therapy_room')->result();
		}

		echo json_encode(['patient_detail' => $details, 'room' => $room??[], 'last_query' => $last ]);
	}

	function addTherapyTrakerExport(){
		$GET = htmlEscape($_GET);
		$data = $this->Services_model->get_daily_services($GET);
		$name = $GET['date'];
		if(!$name){
			$name = date('Y-m-d');
		}
		$filename = "therapy_export_{$name}.csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");
		$output = fopen("php://output", "w");
		$header = [
			'Branch',
			"Patient Name",
			"Patient UHID",
			"Gender",
			'Dr. Name',
			"Dr. JS ID",
			"Therapy",
			"Therapy Price",
			"Therapist",
			"Therapy Room",
			"Start Time",
			"End Time",
			"Status",
			"Added By",
			"Role",
			"Created Date"
		];
		fputcsv($output, $header);
		$startDate = date('Y-m-d');
		$endDate = date('Y-m-d');
		if(isset($GET['date'])){
			$dateSerach = explode('__', $GET['date']);
			$startDate = date('Y-m-d', strtotime($dateSerach[0]));
			$endDate = date('Y-m-d', strtotime($dateSerach[1]));
		}
		
		foreach ($data as $row) {
			if (empty($row['time_slot']) || $row['time_slot'] == '0000-00-00 00:00:00') {
                $row['time_slot'] = $row['created_at'];
			}
			fputcsv($output, [
				$row['branchName'],
				$row['patient'],
				$row['uhid'],
				$row['gender'],
				$row['doctorName'],
				$row['doctorJsId'],
				$row['service_name'],
				$row['service_price'],
				$row['therapist_name'],
				$row['room_number'],
				date('H:i', strtotime($row['time_slot'])),
				!empty($row['end_time'])? 
                            date('H:i', strtotime($row['end_time'])) 
                            : date('H:i', strtotime($row['time_slot'] . " +{$row['duration']} minutes")), 
				$row['status'],
				$row['addedByName'],
				$row['groupName'],
				date('Y-m-d', strtotime($row['created_at']))
			]);
		}
		fclose($output);
		exit;

	}
	function export_pending_discharge($export_type='CSV'){
	  if($export_type=='CSV'){
	     // file name
		   $filename = 'pending_discharge_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   $this->db->order_by('id', 'desc');
		   $pendingDischargeData = $this->Patient_model->get_csv_export_pending_discharge();
		   // file creation
		   $file = fopen('php://output', 'w');
		   //$header = array("Id","Branch","UHID","Patient", "Parent Name","Patient Status", "Patient Status", "Discharged Date");
		   $header = array("Branch","UHID","Patient", "Parent Name","Patient Status", "Patient Type", "Discharged Date");

		   fputcsv($file, $header);
		   foreach ($pendingDischargeData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
	  }
	}


}
//End of Patient controller
