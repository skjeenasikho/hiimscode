<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Appointment extends CI_Controller{
  public $validExtension;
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
		$this->load->helper(array('cookie', 'url', 'datatable_helper'));
		$this->load->database();
		$this->load->model('Branch_model');
        $this->load->model('Logs_model');
		$this->load->model('Appointment_model');
		$this->load->model('Medicine_model');
		$this->load->model('Payment_model');
		$this->load->model('Doctor_model');
		$this->load->model('Registration_model');
        $this->load->model('Patient_model');
        $this->load->model('Discount_approval_model');
		$this->load->model('Patient_invoices_model');
        $this->load->model('Kansoft_api_model');
		$this->load->model('Warehouse_api_model');
        $this->load->model('Order_model');
		$this->load->model('Therapy_model');
		$this->load->model('Diagnosis_model');
		$this->load->model('Userlead_model');
        $this->load->model('Configuration_model');
        $this->load->model("Wallet_model");
		$this->load->model("Razarpay_pos_machine_model");
        $this->load->model("My_Model");
		$this->load->model('Invoice_payu_payment_logs_model');
		$this->load->model('ICICI_pos_model');
		if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}

    $this->validExtension = ['application/pdf'];
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function index(){
	   // $data['appointment'] = $this->Appointment_model->get_limit_appointment();
	   // $data['_view'] = 'admin/appointment/index';
	        
	    //$data['appointment'] = $this->Appointment_model->get_limit_appointment();

		$session = $this->session->userdata();
		
		$data['doctorList'] = [];

		if( $session['login_branch'] == 0 ){
			$data['allBranch'] = $this->Branch_model->get_all_branch();
			$data['doctorList'] = $this->Doctor_model->get_all_doctor();
		}else{
			$data['doctorList'] = $this->Doctor_model->get_branch_doctors($session['login_branch']);
		}
		
		$data['_view'] = 'admin/appointment/index';
	    
        $this->load->view('layouts/admin/body',$data);
    }
    
    
	function opdListByDatatable(){
	    
		$session = $this->session->userdata();
		$startTime = microtime(true);
		$opd = $this->Appointment_model->opdListing($session, $_GET);
		$endTime = microtime(true);

		$data = [];
		if( $opd ){
			foreach ($opd as $key => $value) {

				$view = site_url("admin/appointment/details/{$value->id}");
				$edit = site_url("admin/appointment/save/{$value->id}");
				$iaf = site_url("doctor/PatientInitialForm/pdf/?aid={$value->id}&patient_id={$value->patient_id}&uhid=").encrypt($value->uhid);
				$printInvoice = site_url("admin/registration/appointment/{$value->id}");

				$action = "<a href='{$view}' target='_blank' class='action-icon' title='view'> <i class='zmdi zmdi-eye'></i></a>";

				if(date('d-m-Y') == date("d-m-Y", strtotime($value->created_at))){ 
					$action .= "<a href='{$edit}' target='_blank' class='action-icon' title='edit'> <i class='zmdi zmdi-edit'></i></a>";
				}

				$action .= "<a href='{$iaf}' target='_blank' class='action-icon' title='Patient form'> <i class='zmdi zmdi-download'></i></a>";

				if( $value->date_app == date('Y-m-d') ){ 
					$action .= "<a href='{$printInvoice}' target='_blank' class='action-icon' title='Print Invoice & Prescription Pad'> <i class='zmdi zmdi-file'></i></a>";
				}
				
    			if ($value->doctor_checked == 'no'  && isset($session['group_id']) && in_array($session['group_id'], [8, 13])){ 
						$action .= "<a href='javascript:void(0);' id='confirm-appointment' class='action-icon' title='OPD Confirm' data-appointment-id='".$value->id."'>
							<i class='zmdi zmdi-check-circle'></i>
						</a>";
				}	
				$action .= "<a href='javascript:;' title='Exchange' data-id='{$value->id}' data-url='admin/appointment/doctorExchange' class='action-icon customPopup' title='Patient form'><i class='fa fa-exchange' aria-hidden='true'></i></a>";
				
				$data[] = [
					($_GET['start'] + 1 + $key),
					$value->branch_name,
					"<a href = '{$view}' target='_blank' title='view' >{$value->uhid}</a>",
					$value->token,
					$value->id,
					$value->patient_name,
					$value->doctor_name,
					date("d-m-Y", strtotime($value->date_app)),
					$value->time_slot,
					$value->gender,
					$value->age,
					$value->patient_type,
					$value->city,
					$value->state,
					$value->country,
					date("d-m-Y h:i A", strtotime($value->created_at)),
					$action

				];
			}
		}
		
		$totalRecord = $this->Appointment_model->opdCountRecord($session, $_GET);
		


		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data,
			"timeTaken"       => $endTime - $startTime
		];
		echo json_encode($json_data);
	}
	
	function doctorExchange(){
		
		if( $this->input->method() == 'get' ){
			$data['current'] = $this->db->select('appointment.id, doctor.name as doctorName, doctor_id, uhid')
			->join('doctor', 'doctor.id = appointment.doctor_id', 'left')
			->where('appointment.id',$_GET['id'])
			->get('appointment')->row();
			$data['doctors'] = My_model::findWhere('doctor',['branch_id' => getBranch(), 'status' => 'active' ], true, ['id', 'name'] , ['name', 'asc']);
			$this->load->view('blocks/doctorExchange', $data);
		}

		if( $this->input->method() == 'post' ){
			$POST = $this->input->post();
			My_model::edit(['id' => $POST['appointment_id']], 'appointment', ['doctor_id' => $POST['new'] ]);
			My_model::edit(['uhid' => $POST['uhid']], 'registration', ['doctor_id' => $POST['new'] ]);
			_setAlert('success', 'Doctor changed successfully.', 1);
		}
        
	}

	 /**
     * Save appointment
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){
		$params = array(
			 'branch_id' => html_escape($this->input->post('branch_id')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'date_app' => html_escape($this->input->post('date_app')),
			 'time_slot' => html_escape($this->input->post('time_slot')),
			 'blood_pressure' => html_escape($this->input->post('blood_pressure')),
			 'sugar_level' => html_escape($this->input->post('sugar_level')),
			 'temperature' => html_escape($this->input->post('temperature')),
			 'remark' => html_escape($this->input->post('remark'))
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['appointment'] = $this->Appointment_model->get_appointment($id);
            if(isset($_POST) && count($_POST) > 0){
				$diagnosis = html_escape($this->input->post('diagnosis'));
                if($diagnosis>0){
				$params['diagnosis']=$diagnosis;	
				}
                //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['appointment']['patient_id'];
				 $patientName=$data['appointment']['patient'];
				 $branchId=$data['appointment']['branch_id'];
				 $uhid=$data['appointment']['uhid'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been updated Appointment Patient with id:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Appointment Patient Update','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
                $this->Appointment_model->update_appointment($id,$params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
                redirect('admin/appointment/save/'.$id);
            }else{
                $data['_view'] = 'admin/appointment/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                //$appointment_id = $this->Appointment_model->add_appointment($params);
                redirect('admin/appointment/index');
            }else{
			    $data['appointment'] = $this->Appointment_model->get_appointment(0);
                $data['_view'] = 'admin/appointment/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }

	 /**
     * Save patient details
	 *@param $id - primary key to update
	 *
     */
    function patient_save($id=-1){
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
			 'email_address' => html_escape($this->input->post('email_address')),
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
			 //'addiction' => serialize($this->input->post('addiction')),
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
			$appointment = $this->Appointment_model->get_appointment($id);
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
			    $this->Registration_model->update_registration($appointment['patient_id'],$params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
                redirect('admin/appointment/save/'.$id);
            }else{
                $data['_view'] = 'admin/appointment/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                //$appointment_id = $this->Appointment_model->add_appointment($params);
                redirect('admin/appointment/index');
            }else{
			    $data['appointment'] = $this->Appointment_model->get_appointment(0);
                $data['_view'] = 'admin/appointment/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}

    }

	/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/appointment/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
	/**
     * more Details appointment of patient
	 * @param $id - primary key to get record
	 *
     */
	function detail2($id){
        $data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/appointment/detail2';
        $this->load->view('layouts/admin/body',$data);
	}

	function inactive_opd_details($id){
        $data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/appointment/inactive_details';
        $this->load->view('layouts/admin/body',$data);
	}

	/**
     * Search appointment
	 * @param $start - Starting of appointment table's index to get query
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

		$this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status');
        $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		$this->db->join('panel_patient_payment','panel_patient_payment.patient_id=appointment.id','LEFT');
		$this->db->where('appointment.status', 'active');
		if(!empty($branch_id)){
         $this->db->where('appointment.branch_id', $branch_id);
	    }
		if(!empty($doctor_id)){
         $this->db->where('appointment.doctor_id', $doctor_id);
		}
		if(!empty($uhid)){
         $this->db->where('appointment.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('registration.contact_number', $contact_number);
		}
		if(!empty($from_date)){
		 $this->db->where('appointment.date_app >=', $from_date);
		}
		if(!empty($to_date)){
		 $this->db->where('appointment.date_app <=', $to_date);
		}
	    $this->db->order_by('appointment.date_app', 'desc');

        $data['appointment'] = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'admin/appointment/index';
        $this->load->view('layouts/admin/body',$data);
	}

    /**
     * Export appointment
	 * @param $export_type - CSV or PDF type
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){
	        $fields = $this->db->field_data('appointment');
			foreach($fields as $field){
			 $header[]=ucfirst($field->name);
			}
		   // file name
		   $filename = 'appointment_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   $this->db->order_by('id', 'desc');
		   $appointmentData = $this->Appointment_model->get_all_appointment();
		   // file creation
		   $file = fopen('php://output', 'w');
		   //$header = array("Id","Branch Id","Patient","Doctor Id","Date App","Time Slot","Gender","Age","Contact","Address","City","State");
		   fputcsv($file, $header);
		   foreach ($appointmentData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
	  }else if($export_type=='Pdf'){
		    $this->db->where('status','active');
		    $this->db->order_by('id', 'desc');
		    $appointment = $this->db->get('appointment')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/appointment/print_template.php');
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
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
     
	function medicine($id=-1){ 
		$data['id'] = $id;
		//update
        if(isset($id) && $id > 0) {
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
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
					$batchArray = array();
					foreach($medicineData as $key => $medicineID) {
					    $medicine = $this->Medicine_model->get_medicine($medicineID);
				        $medAmount = $medicine['price'] * $medicineQty[$medicineID];
						$medAmountGST = $medicine['price'] * ($medicine['gst_rate'] / 100);
						$GSTTotalPrice = $medAmount * ($medicine['gst_rate'] / 100);
						$params['medicine_id'] = $medicineID;
			            $params['qty'] = $medicineQty[$medicineID];
			            $params['doctor_id'] = $doctorID[$medicineID];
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
						$params['patient_id'] = $data['appointment']['id'];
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
					$this->Discount_approval_model->remove_discount($id, 'opd', 'product');
				} else {
					$this->session->set_flashdata('error', 'No Medicine Found');
					redirect('admin/appointment/medicine/'.$id); 
				}

				//admin logs end
				$this->session->set_flashdata('success', 'Medicine Added to OPD Patient successfully');
                redirect('admin/appointment/medicine/'.$id);
            } else {
				$data['patientArr'] = $this->Registration_model->get_patient_registration($data['appointment']['patient_id']);
				$data['doctorArr'] = $this->Doctor_model->get_branch_doctors($data['appointment']['branch_id']);
				$data['dataMedicine'] = $this->Medicine_model->get_opd_patient_medicine_list($data['appointment']['id']);
				$data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["appointment"]['uhid']); 
				
				$walletPackages = $data["walletPackage"];

				$filtered = array_filter($walletPackages, function ($item) {
					return isset($item->type) && $item->type === 'Jeena Sikho Wallet';
				});

				$wallet = reset($filtered);
				$data["wallet"] = $wallet;
				
				$data['medicine'] = $this->Medicine_model->get_branch_medicine($data['appointment']['branch_id']);

				$UserGroupID				= $this->session->userdata('group_id');
				$branch_id					= $this->session->userdata('login_branch');
				$user_id        		    = $this->session->userdata('id');
				$last_payment  				= $this->Razarpay_pos_machine_model->get_last_payment($id, $branch_id);
				$payment_type 				= $last_payment->payment_type ? $last_payment->payment_type : 'medicine_order_fee';
				$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
				$data['type']				= 'opd';
				// ICICI 
				$data['ic_machine_count']   = $this->ICICI_pos_model->get_machine_count_by_branch($branch_id,$UserGroupID,$user_id);

				// $data['machine_history']   = $this->Razarpay_pos_machine_model->getpayment_logs($id, $branch_id, $payment_type);
				// if( $data['machine_history'] ){
				// 	$p2pRequestId    				= $data['machine_history']->p2pRequestId;
				// 	$data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
				// }

				// /** Razorpay */
				// $initiated_payments = $this->Razarpay_pos_machine_model->getDonePayments($id, $payment_type, 'INITIATED', 'PROCESSING');
				// if(!empty($initiated_payments)) {
				// 	$this->Razarpay_pos_machine_model->check_initiated_payment_status($initiated_payments, $branch_id);
				// }
				// $data['success_payments'] = $this->Razarpay_pos_machine_model->getDonePayments($id, $payment_type, 'SUCCESS');

				// /** PayU */
				// $this->load->model('Payu_whatsapp_qr_payment_model');
				// $initiated_payu_payments = $this->Payu_whatsapp_qr_payment_model->getDonePayments($id, $payment_type, 'INITIATED', 'PENDING');
				// if(!empty($initiated_payu_payments)) {
				// 	$this->Payu_whatsapp_qr_payment_model->checkPayUPendingStatus($initiated_payu_payments);
				// }
				// $data['success_payu_payments'] = $this->Payu_whatsapp_qr_payment_model->getDonePayments($id, $payment_type, 'success');

				// pre($_SESSION);
				// pre($data['dataMedicine']);exit;

			    $data['_view'] = 'admin/appointment/medicine';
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
			   /*
			   if($therapyStatus){
					 //Admin logs start
					 $data['patient'] = $this->Appointment_model->get_appointment($data['medicine']['patient_id']);
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$data['patient']['id'];
					 $branchId=$data['patient']['branch_id'];
					 $uhid=$data['patient']['uhid'];
					 $oldMedicineID=$data['medicine']['medicine_id'];
					 $newMedicineID=$params['medicine_id'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Medicine with Medicine id:-<b>{$oldMedicineID}</b> new Medicine id:-<b>{$newMedicineID}</b> for patient id:-{$patientId} on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Medicine Updated','notes'=>$notes);
					 //$this->Logs_model->write_logs($logData);
					  //Admin logs end
					}
				*/	
				}
			 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
			 redirect('admin/appointment/medicine/'.$data['medicine']['patient_id']);
		   }else{
             $data['_view'] = 'admin/appointment/medicine_form';
             $this->load->view('layouts/admin/body',$data);
            }
		 }

	}

	 /**
     * Delete appointment
	 * @param $id - primary key to delete record
	 *
     */
    function remove_medicine($id) {
		$medicine = $this->Medicine_model->get_patient_medicine_byid($id);
		$last_url = base_url('admin/appointment/medicine/' . $medicine['patient_id']);
		// check if the medicine exists before trying to delete it
        if(!empty($medicine)) {
            $this->Medicine_model->remove_patient_medicine($id);
			// remove discount if any 
			$this->Discount_approval_model->remove_discount($medicine['patient_id'], 'opd', 'product');

			$this->session->set_flashdata('success', 'Patient Medicine removed successfully');
            redirect($last_url);
        } else {
			show_error('The medicine you are trying to delete does not exist.');
		}
    }

	/**
     *  OPD patient report function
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
						$image = time().'-opd-'.$_FILES["report_image"]['name'];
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
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
		    //$this->session->set_userdata('previous_url', current_url());
		    if(isset($_POST) && count($_POST) > 0){
				 $reportDetail=$this->Diagnosis_model->get_medical_report_category_byid($params['report_category_id']);
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['patient_uhid'] = $data['appointment']['uhid'];
				$params ['report_name'] = $reportDetail['category'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
                $params['patient_id'] = $id;
                $params['patient_type'] = 'opd';
			    $reportID=$this->Appointment_model->add_opd_patient_report($params);
				if($reportID){
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['appointment']['id'];
				 $patientName=$data['appointment']['patient'];
				 $branchId=$data['appointment']['branch_id'];
				 $uhid=$data['appointment']['uhid'];
				 $reportName=$params['report_name'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Added report to patient id:-{$patientId} and patient name:- {$patientName} and added report name:-{$reportName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Report added to Appointment Patient','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				 $this->session->set_flashdata('success', 'OPD Patient Report Added successfully');
                redirect('admin/appointment/report/'.$id);
            }else{
			    $data['_view'] = 'admin/appointment/report';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

 /**
     * Delete report
	 * @param $id - primary key to delete record
	 *
     */
    function remove_report($id){
         $report = $this->Appointment_model->get_opd_patient_report($id);
        // check if the medicine exists before trying to delete it
        if(isset($report['id'])){
            $this->Appointment_model->delete_opd_patient_report($id);
			$previous_url=$this->session->userdata('previous_url');
            redirect($previous_url);
        }
         else
            show_error('The report you are trying to delete does not exist.');
    }

	/**
     *  OPD patient Billing Details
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
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			//$patientPayment=$this->Payment_model->get_patient_payment($id);
		    if(isset($_POST) && count($_POST) > 0){
					$params['uhid'] = $data['appointment']['uhid'];
					$params['patient_id'] = $id;
					$params['patient_type'] = 'opd';
				if($this->session->userdata('id')){
					$useID=$this->session->userdata('id');
					$params['added_by']=$useID;
				}
				$this->Payment_model->add_patient_payment($params);
				$this->session->set_flashdata('success', 'Payment Added to opd patient successfully');
                redirect('admin/appointment/bill/'.$id);
            }else{
				$data["addedPackage"]  = $this->Wallet_model->patientAddedPackage($data["appointment"]['uhid']);
				$selectedPack = (count($data["addedPackage"]) == 1)? $data["addedPackage"][0]: $_GET['selectedPack'];
				$data["walletPackage"] = ($selectedPack)? $this->Wallet_model->getOnlyPackage($data["appointment"]['uhid'], $selectedPack):''; 

				$UserGroupID				= $this->session->userdata('group_id');
				$branch_id					= $this->session->userdata('login_branch');
				$user_id        		    = $this->session->userdata('id');
				$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
				$data['appointment'] 		= $this->Appointment_model->get_opd_patient_details($id);
				$data['payment_type']		= "service_order_fee";
				$data['patientArr'] 		= $this->Registration_model->get_patient_registration($data['appointment']['patient_id']);

				//echo "<pre>";print_r($data['patientArr']);die;
				$data['type']				= 'opd';
				// ICICI 
				$data['ic_machine_count']   = $this->ICICI_pos_model->get_machine_count_by_branch($branch_id,$UserGroupID,$user_id);

				// $data['machine_history']   = $this->Razarpay_pos_machine_model->getpayment_logs($id, $branch_id, $data['payment_type']);
				// if( $data['machine_history'] ){
				// 	$p2pRequestId    				= $data['machine_history']->p2pRequestId;
				// 	$data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
				// }

				// /** Razorpay */
				// $initiated_payments = $this->Razarpay_pos_machine_model->getDonePayments($id, $data['payment_type'], 'INITIATED', 'PROCESSING');
				// if(!empty($initiated_payments)) {
				// 	$this->Razarpay_pos_machine_model->check_initiated_payment_status($initiated_payments, $branch_id);
				// }
				// $data['success_payments'] = $this->Razarpay_pos_machine_model->getDonePayments($id, $data['payment_type'], 'SUCCESS');

				// /** PayU */
				// $this->load->model('Payu_whatsapp_qr_payment_model');
				// $initiated_payu_payments = $this->Payu_whatsapp_qr_payment_model->getDonePayments($id, $data['payment_type'], 'INITIATED', 'PENDING');
				// if(!empty($initiated_payu_payments)) {
				// 	$this->Payu_whatsapp_qr_payment_model->checkPayUPendingStatus($initiated_payu_payments);
				// }
				// $data['success_payu_payments'] = $this->Payu_whatsapp_qr_payment_model->getDonePayments($id, $data['payment_type'], 'success');


				$data['_view'] = 'admin/appointment/bill';
			
				$this->load->view('layouts/admin/body',$data);
            }
        }

    }

	function inactive_opd_bill($id=-1){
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
			  $data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
			  //$patientPayment=$this->Payment_model->get_patient_payment($id);
			  if(isset($_POST) && count($_POST) > 0){
					 $params['uhid'] = $data['appointment']['uhid'];
					 $params['patient_id'] = $id;
					 $params['patient_type'] = 'opd';
				   if($this->session->userdata('id')){
					$useID=$this->session->userdata('id');
					$params['added_by']=$useID;
				   }
				   $this->Payment_model->add_patient_payment($params);
				   $this->session->set_flashdata('success', 'Payment Added to opd patient successfully');
				  redirect('admin/appointment/inactive_opd_bill/'.$id);
			  }else{
				  $data['_view'] = 'admin/appointment/inactive_opd_bill';
				  $this->load->view('layouts/admin/body',$data);
			  }
		  }

	  }

	/**
     *  OPD patient history function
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
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
		    //$this->session->set_userdata('previous_url', current_url());
		    if(isset($_POST) && count($_POST) > 0){
			    if(!empty($this->input->post('medicine_history'))){
				 $params['female_mc']=$this->input->post('female_mc');
			    }
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
                $params['uhid'] = $data['appointment']['uhid'];
			    $historyID=$this->Appointment_model->add_patient_history($params);
				if($historyID){
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['appointment']['uhid'];
				 $patientName=$data['appointment']['patient'];
				 $branchId=$data['appointment']['branch_id'];
				 $uhid=$data['appointment']['uhid'];
				 $chiefComplaintName=$params['chief_complaint'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Added Patient history to patient uhid:-{$patientId} and patient name:- {$patientName} and added with chief complainet name:-{$chiefComplaintName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient History added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				 $this->session->set_flashdata('success', 'Patient History Added successfully');
                redirect('admin/appointment/history/'.$id);
            }else{
			    $data['_view'] = 'admin/appointment/history';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

	function pharmacist_medicine_update(){
	  $patient_medicine_id =html_escape($this->input->post('patient_medicine_id'));
	  $patientMedicineDetail=$this->Appointment_model->get_patient_medicine_detail($patient_medicine_id);
	  $params = array(
		 'status' => html_escape($this->input->post('status')),
	  );
	  $this->Appointment_model->pharmacist_medicine_update($patient_medicine_id,$params);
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
	     $appointment = $this->Appointment_model->get_opd_patient_details($patientMedicineDetail['patient_id']);
		 $todayDate=date('Y-m-d h:i:s');
		 $patientUHID=$appointment['uhid'];
		 $patientName=$appointment['patient'];
		 $branchId=$appointment['branch_id'];
		 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Updated medicine to patient uhid:-{$patientUHID} and patient name:- {$patientName} on Date:- {$todayDate}";
		 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHID,'log_title'=>'Patient Medicine updated','notes'=>$notes);
		 $this->Logs_model->write_logs($logData);
	 //admin logs end

	 $this->session->set_flashdata('success', 'Patient Medicine Status Updated successfully');
	 redirect('admin/appointment/medicine/'.$patientMedicineDetail['patient_id']);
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
		 $status=$this->Appointment_model->pharmacist_medicine_barcode_update($branch_id,$product_id,$barcode,$patient_medicine_id);
		 if($status=='wrong'){
		    $this->session->set_flashdata('error', "Wrong Barcode entered! please try again");
	        redirect('admin/patient/medicine/'.$patient_id); 
		 }
         $barcodeStatus[$barcode]=$status;
        }
		//print_r($barcodeStatus);
		if(!empty($barcodeStatus) && $medicine_id>0){
		   $params = array('status' => 'completed');
		   $this->Appointment_model->pharmacist_medicine_update($patient_medicine_id,$params);
	       $dataStock=array("medicine_id"=>$medicine_id,"qty"=>$qty,'type'=>'booked');
	       $this->Medicine_model->update_medicine_stock($dataStock);
	     }
		$this->session->set_flashdata('success', "Patient Medicine Barcode Status Updated successfully");
	    redirect('admin/appointment/medicine/'.$patient_id);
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
	   $this->Appointment_model->pharmacist_medicine_update($medID,$params);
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
	     $appointment = $this->Appointment_model->get_opd_patient_details($patient_id);
		 $todayDate=date('Y-m-d h:i:s');
		 $patientUHID=$appointment['uhid'];
		 $patientName=$appointment['patient'];
		 $branchId=$appointment['branch_id'];
		 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Updated medicine to patient uhid:-{$patientUHID} and patient name:- {$patientName} on Date:- {$todayDate}";
		 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHID,'log_title'=>'Patient Medicine updated','notes'=>$notes);
		 $this->Logs_model->write_logs($logData);
	 //admin logs end

	 $this->session->set_flashdata('success', 'Patient Medicine Status Updated successfully');
	 redirect('admin/appointment/medicine/'.$patient_id);
	}

	function add_patient_discount(){
	  $patient_id = html_escape($this->input->post('patient_discount_id'));
	  $pageType = html_escape($this->input->post('page_type'));
	  $params = array(
	  'patient_id' => html_escape($this->input->post('patient_discount_id')),
	  'discount_type' => html_escape($this->input->post('patient_discount_type')),
	  'total_amount' => html_escape($this->input->post('total_amount')),
	  'discount_percentage' => html_escape($this->input->post('discount_percentage')),
	  'discount_fixed' => html_escape($this->input->post('discount_fixed')),
	  'patient_type' => 'opd',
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
		   $patientDetail= $this->Appointment_model->get_appointment($patient_id);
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
		    if($pageType=='medicine')
		     redirect('admin/appointment/medicine/'.$patient_id);
		     else
		     redirect('admin/appointment/bill/'.$patient_id);
	  }else{
		$this->session->set_flashdata('error', 'Discount already added to patient');
		    if($pageType=='medicine')
		     redirect('admin/appointment/medicine/'.$patient_id);
		     else
		     redirect('admin/appointment/bill/'.$patient_id);
	  }
	}
   }

   	    /**
     * print patient payment reciept
	 * @param $export_type - PDF type
     */
	function print_patient_payment($payment_id=-1){
         	$PatientPayment = $this->Payment_model->get_patient_payment_byid($payment_id);
			$patientDetails=$this->Payment_model->get_opd_patient_payment_details($PatientPayment['patient_id']);
			$branchDetail=$this->Branch_model->get_branch($patientDetails['branch_id']);
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/appointment/print_patient_payment.php');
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
	function print_patient_product_bill($patient_id=-1) {

		try {
			// pre($_POST); die;
			
			$this->db->trans_begin();
			
			/* check Wallet remaning from server */
			__checkWalletExist($_POST);
			__checkArogyaExist($_POST);
		
			$recievedAmount  = html_escape($this->input->post('recieved_amount'));
			$dueAmount       = html_escape($this->input->post('due_amount'));
			$payment_mode    = $_POST['payment']['payment_mode'][0] ?? '';
			$payment_method  = get_payment_method($_POST['payment']);
			$transaction_id  = $_POST['payment']['transaction_id'][0] ?? ''; 
			$transation_date = $_POST['payment']['transaction_date'][0] ?? '';
			$payment_remark  = $_POST['payment']['payment_remark'][0] ?? ''; 
			$order_date      = $_POST['payment']['order_date'][0] ?? '';
			$expiry_date     = $_POST['expiry_date'];
			$batch_no        = $_POST['batch_no'];
			
			$order_date      = empty($order_date) ? date('Y-m-d') : date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			$transation_date = !empty($transation_date) ? date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s') : date('Y-m-d H:i:s');
			$payment_remark  = empty($payment_remark) ? 'Product/Medicine Bill Payment added by Pharmacist' : $payment_remark;
		
			$_POST['isNonMedicine'] = $_POST['isNonMedicine'] ?? 0;
		
			$branchId        = getBranch();
			$loginUserID	 = _allSession('id');
			$UserGroupID	 = _allSession('group_id');
			//$PatientMedicine = $this->Medicine_model->get_opd_patient_detail_with_medicine_list($patient_id, $_POST['isNonMedicine']);
			$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id, $_POST['isNonMedicine']);
				
			if(empty($PatientMedicine)) {
				$this->db->trans_rollback();
				_setAlert('error', 'No record found for invoice create.', 1);
				// die('invoice already added');
			}
		
			$patientDiscount = $this->Discount_approval_model->get_opd_patient_product_discount($patient_id);
			$patientDetails  = $this->Payment_model->get_opd_patient_payment_details($patient_id);
			
			if(empty($patientDetails['address']) || empty($patientDetails['area_id'])) {
				_setAlert('warning', 'Please Update Patient Address before create order');
				redirect('admin/appointment/bill/'.$patient_id);
			}
			
			if($patientDetails['branch_status']=='inactive' || empty($patientDetails['api_branch_id']) || empty($patientDetails['branch_user']) || empty($patientDetails['user_password'])) {
				_setAlert('error', 'User Branch API Details not added properly', 1);
			}
				
			$PatientProduct['PatientMedicine'] = $PatientMedicine;
			$PatientProduct['patientDetails']  = $patientDetails;
			$PatientProduct['patientDiscount'] = $patientDiscount;
		
			$totalQty = $totalTax = $totalWithoutGST = $totalWithGST=0;
			$orderArr1=array();
			foreach($PatientMedicine as $PtMedicine) {
				if($PtMedicine['barcode_applicable'] == 'Y') {
					$barcodeDetail = $this->Patient_model->get_barcode_detail_by_patient_med_id($PtMedicine['id']);
					foreach($barcodeDetail as $barcode){
						$orderArr2 = array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>1,'barcode'=>$barcode['barcode']);
						$orderArray[] = array_merge($orderArr1, $orderArr2);
					}
				} else {
					$orderArr2 = array('producT_ID'=>$PtMedicine['product_id'],'quantity'=>$PtMedicine['qty'],'barcode'=>'');
					$orderArray[] = array_merge($orderArr1, $orderArr2);
				}
		
				if($PtMedicine['medicine_type'] =='free') {
					$withGSTotal = 0;
				} else {
					$withGSTotal = $PtMedicine['total_with_gst'] - $disAmount;
				}
				$totalWithGST += $withGSTotal;
				$gstRate = $PtMedicine['gst_rate'];
				$totalGST = number_format($withGSTotal-($withGSTotal*(100/(100+$gstRate))),2);
				$totalTax += $totalGST;
				$totalQty += $PtMedicine['qty'];
				//medicine stock update	
				$dataStock = array("medicine_id" => $PtMedicine['medicine_id'], "qty" => $PtMedicine['qty'], 'type' => 'booked'); 
				$this->Medicine_model->update_medicine_stock($dataStock);
			}
				
			if($patientDiscount['discount_percentage'] > 0){
				$disPercentage = $patientDiscount['discount_percentage'];
				$disAmount = $totalWithGST * ($patientDiscount['discount_percentage'] / 100);
			}elseif($patientDiscount['discount_fixed'] > 0){
				$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalWithGST;
				$disAmount = $patientDiscount['discount_fixed'];
			}else{
				$disAmount = 0;
			}
		
			$disAmount = trim($disAmount);
		
			$voucherMedicine = medicineVoucher($_POST['voucherDetails'], $totalWithGST, $disAmount, $PatientMedicine);
			if($voucherMedicine) {
				extract($voucherMedicine);
			}
				
			if(!$_POST['isNonMedicine']) {
				$walletDiscount = discountCalculation($_POST['walletHistory'], $totalWithGST, $disAmount);
				if( $walletDiscount ){
					extract($walletDiscount);
				}
			}
		
			if($jsPoint = jsPointDiscount($_POST, $totalWithGST, $patientDetails)) {
				extract($jsPoint);
			}
				
			$totalWithGST = $this->Order_model->number_decimal_format($totalWithGST);
			$totalTax = $this->Order_model->number_decimal_format($totalTax);
			$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
			$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id'] = $patientDetails['id'];
			$invoice['branch_id'] = $patientDetails['branch_id'];
			$invoice['uhid'] = $patientDetails['uhid'];
			$invoice['patient_name'] = $patientDetails['patient'];
			$invoice['patient_location'] = $patientDetails['state'];
			$invoice['patient_address'] = $patientDetails['address'];
			$invoice['billing_location'] = $patientDetails['address'];
			$invoice['company_initials'] = 'JS';
			$invoice['year'] = date('Y');
			$invoice['month'] = date('m');
			$invoice['serial_no'] = $newSerialNo;
			$invoice['payment_type'] = 'product';
			$invoice['payment_status'] = 'paid';
			$invoice['added_by'] = $this->session->userdata('id');
			$invoice['amount_with_tax'] = $totalWithGST;
			$invoice['amount_without_tax'] = $totalWithGST-$totalTax;
			$invoice['discount'] = $disAmount;
			$invoice['gst_amount'] = $totalTax;
			$invoice['patient_type'] = 'opd';
			$invoice['created'] = $order_date.' '.date('H:i:s');
		
			$invoiceID = $newInvoiceID = $this->Patient_invoices_model->add_invoice($invoice);
			if($newInvoiceID > 0) {
				if($disAmount > 0) {
					$pmParams = array('invoice_id'=>$newInvoiceID);
					$this->Discount_approval_model->product_discount_update($patient_id,$pmParams);
				} else {
					$discountNotApproved = $this->Discount_approval_model->get_patient_pending_discount($patient_id,'product','opd');
					if(!empty($discountNotApproved)){
						$pmParams = array('invoice_id'=>$newInvoiceID,'status'=>'expired');
						$this->Discount_approval_model->patient_pending_discount_update($patient_id,'product','opd',$pmParams);
					}
				}
		
				$orderPrice = $totalWithGST-$disAmount;
				$orderPrice = $this->Order_model->number_decimal_format($orderPrice);
				$orderPrice = (float)$orderPrice;
				$kansoftBranchId = $patientDetails['api_branch_id'];
				$order = array();
				$order['branch_id'] = $patientDetails['branch_id'];
				$order['patient_uhid'] = $patientDetails['uhid'];
				$order['contact_no'] = $patientDetails['contact_number'];
				$order['customer_name'] = $patientDetails['patient'];
				$order['email_address'] = $patientDetails['email_address'];
				$order['address'] = $patientDetails['address'];
				$order['dob'] = '';
				$order['state'] = $patientDetails['state'];
				$order['district'] = $patientDetails['city'];
				$order['tehsil'] = $patientDetails['tehsil'];
				$order['area'] = $patientDetails['area'];
				$order['pin_code'] = $patientDetails['pin_code'];
				$order['area_id'] = $patientDetails['area_id'];
				$order['gender'] = $patientDetails['gender'];
				$order['age'] = $patientDetails['age'];
				$order['discount'] = $disAmount;
				$order['quantity'] = $totalQty;
				$order['delivery_charges'] = 0.0;
				$order['order_price'] = $orderPrice;
				$order['recieved_amount'] = $orderPrice;
				$order['transactionid'] = $transaction_id;
				$order['payment_mode'] = $payment_mode;
				$order['payment_method'] = $payment_method;
				$order['payment_date'] = $transation_date;
				$order['warehouse_id'] = $kansoftBranchId;
				$order['order_scheme'] = serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $orderPrice)));
				$order['order_detail'] = serialize($orderArray);
				$order['order_type'] = 'retail';
				$order['patient_type'] = $patientDetails['patient_panel'];
				$order['doctor_id'] = $patientDetails['doctor_id'];
				$order['added_by'] = $loginUserID;
				$order['group_id'] = $UserGroupID;
				$order['created_at'] = $order_date.' '.date('H:i:s');
				$order['patient_admit_type'] = 'opd';
				$order['crone'] = 'no';
				$order['payment'] = json_encode($_POST['payment']);
				$order['doctorPitch'] = $_POST['doctorPitch']??'0';
				$order['remark'] = $payment_remark;
				$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;
		
				$orderParams = $order;
				$payment_payload = $this->input->post('payment_payload');
				if(!empty($payment_payload)) {
					$order['razarpay_payment_payload'] = $payment_payload;
				}

				$icici_payment_payload = $this->input->post('icici_payment_payload');
				if(!empty($icici_payment_payload)) {
					$order['icici_payment_payload'] = $icici_payment_payload;
				}
		
				if (!empty($_FILES['upload_receipt']['name'])) {
					$this->load->library('upload');
					$upload_path = './public/uploads/razarpay_receipt/';
					
					if (!is_dir($upload_path)) {
						mkdir($upload_path, 0755, true);  // Create directory if it doesn't exist
					}
					
					$config['upload_path'] = $upload_path;
					$config['allowed_types'] = 'jpg|jpeg|png|gif';  // Allowed file types
					$config['max_size'] = 12288;  // Max file size (12MB)
					$config['file_name'] = 'uploaded_image_' . time();  // Set custom file name
			
					$this->upload->initialize($config);
					if ($this->upload->do_upload('upload_receipt')) {
						$upload_data = $this->upload->data();
						$file_name = $upload_data['file_name'];
						$order['razarpay_receipt'] = $file_name;
					} 
				}
		
				$orderId = $this->Order_model->add_retail_order($order);

				if($orderId > 0) {
				
					// if ($orderId && $payment_method == 'PayU' && !empty($transaction_id)) {
					if (in_array('PayU', $_POST['payment']['payment_method'])) { // split
						$this->Invoice_payu_payment_logs_model->attach_order_id(
							$patientDetails['uhid'],
							$patientDetails['id'],
							$_POST['reference_type'],
							$orderId
						);
					}

					// if(!empty($payment_payload)){
					// 	$payload 		= json_decode($payment_payload,true);
					// 	$p2pRequestId 	= $payload['p2pRequestId'];
					// 	$this->Razarpay_pos_machine_model->updatepaymentorder($p2pRequestId,$orderId,$payment_payload);
					// }
					/**multiple */
					if(!empty($payment_payload)) {
		
						$payloads = json_decode(
							$payment_payload,
							true
						);
		
						$this->Razarpay_pos_machine_model
							->updatemultiplepaymentorder(
								$payloads,
								$orderId
							);
					}
					/**multiple */
					if(!empty($icici_payment_payload)) {
		
						$payloads = json_decode(
							$icici_payment_payload,
							true
						);
		
						$this->ICICI_pos_model
							->updatemultiplepaymentorder(
								$payloads,
								$orderId
							);
					}
					/** Normalize payment methods */
					$this->Razarpay_pos_machine_model->split_payment_methods($_POST['payment'], $orderId, 'order');
		
					$OrderDate = $order_date.' '.date('H:i:s');
					$invParams = array('order_id' => $orderId);
					$this->Patient_invoices_model->update_invoice($newInvoiceID, $invParams);
		
					$orderProductArr = array();
					foreach($PatientMedicine as $order) {
						$ordParam=array('patient_id' => $patient_id, 'product_id' => $order['product_id'], 'invoice_id' => $newInvoiceID, 'order_id' => $orderId);
						$this->Medicine_model->update_pateitn_medicine_order($ordParam);
		
						if($order['barcode_applicable']=='Y') {
							$barcodeDetail = $this->Patient_model->get_barcode_detail_by_patient_med_id($order['id']);
							foreach($barcodeDetail as $barcode) {
								$discount = ($order['price_with_gst'] * $disPercentage) / 100;
								$totalPrice = $order['price_with_gst'] - $discount;
								if($order['medicine_type']=='free'){
									$productDiscount = $order['price_with_gst'];
									$ProductPrice = 0;
								}else{
									$productDiscount = $discount;
									$ProductPrice = $totalPrice;
								}
								$totalGST= number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2);
								$medicineId = $order['medicine_id'];
								// Default values if not provided
								$expiry = isset($expiry_date[$medicineId][0]) ? $expiry_date[$medicineId][0] : '';
								$batch = isset($batch_no[$medicineId][0]) ? $batch_no[$medicineId][0] : '';
								if (empty($expiry) || $expiry == '30-11--0001') {
									$expiry = null; // Save as NULL
								} 
								$orderProductArr2 = array('order_id'=>$orderId,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>$barcode['barcode'],'unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=>$totalGST,'expiry_date'=>$expiry,'batch_no'=>$batch,'created_at'=>$OrderDate);
								$productArray[] = array_merge($orderProductArr, $orderProductArr2);
							}
						}else{
							for($i=1; $i<=$order['qty']; $i++){
								$discount = ($order['price_with_gst'] * $disPercentage) / 100;
								$totalPrice = $order['price_with_gst'] - $discount;
								if($order['medicine_type'] =='free'){
									$productDiscount = $order['price_with_gst'];
									$ProductPrice = 0;
								}else{
									$productDiscount = $discount;
									$ProductPrice = $totalPrice;
								}
								$totalGST = number_format($order['price_with_gst']-($order['price_with_gst']*(100/(100+$order['gst_rate']))),2);
								$medicineId = $order['medicine_id'];
								$expiry = isset($expiry_date[$medicineId][0]) ? $expiry_date[$medicineId][0] : '';
								$batch = isset($batch_no[$medicineId][0]) ? $batch_no[$medicineId][0] : '';
								if(empty($expiry) || $expiry == '30-11--0001') {
									$expiry = null; // Save as NULL
								} 
								$orderProductArr2 = array('order_id'=>$orderId,'product_id'=>$order['product_id'],'medicine_id'=>$order['medicine_id'],'medicine_name'=>$order['medicine_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$order['price_with_gst'],'price'=>$order['price_with_gst'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$order['prodcode'],'hsn_code'=>$order['hsn_code'],'gst_rate'=>$order['gst_rate'],'s_tax'=>$order['gst_rate']/2,'c_tax'=>$order['gst_rate']/2,'gst_price'=> $totalGST,'expiry_date'=>$expiry,'batch_no'=>$batch,'created_at'=>$OrderDate);
								$productArray[] = array_merge($orderProductArr, $orderProductArr2);
							}
						}
					}
		
					if(count($productArray) > 0) {
						$this->Order_model->add_order_product($productArray);
		
						if($dueAmount > 0) {
							$dueParams=array(
								"UHID" => $patientDetails['uhid'],
								"branch_id" => $patientDetails['branch_id'],
								"contact_number" => $patientDetails['contact_number'],
								"patient_name" => $patientDetails['patient'],
								"order_id" => $orderId,
								"invoice_id" => $newInvoiceID,
								"order_amount" => $orderPrice,
								"recieved_amount" => $recievedAmount,
								"due_amount" => $dueAmount,
								"remark" => "Order created by pharmacist",
								"added_by"  => $loginUserID
							);
							$this->Order_model->add_patient_due_amount($dueParams);
						}
					}

					if ($this->db->trans_status() === FALSE) {
		
						$this->db->trans_rollback();
						_setAlert('error', 'Server Error! Failed to create order.', 1);
						return;
		
					}
		
					$this->db->trans_commit();

					$this->load->library('NetsuiteService');
					$netSuiteLogId = $this->netsuiteservice->invoiceCreation(['order' => array_merge($orderParams, ['order_id' => $orderId ]), 
											'PatientService' => $productArray, 'invoice' => $invoice, 'slug' => 'products', 'sync' => 0 ] );
		
					$pushOrder = array(
						"SALE_ID" => $orderId,
						"H_AGENT_ID" => "0",
						"Contact_No" => $patientDetails['contact_number'],
						"PatientId" => $patientDetails['uhid'],
						"Customer_FName" => $patientDetails['patient'],
						"Address" => $patientDetails['address'],
						"AREA_ID" => $patientDetails['area_id'],
						"Gender" => $patientDetails['gender']=="Male" ? 'M' : 'F',
						"DISCOUNT" => (!empty($disAmount)) ? number_format($disAmount, 2, '.', '') : 0,
						"DELIVERY_CHARGES" => 0.0,
						"ORDER_PRICE" => number_format($orderPrice, 2, '.', ''),
						"ORDER_DATE" => $order_date,
						"Warehouse_id" => $kansoftBranchId,
						"patientType"=>'O',
						"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => number_format($orderPrice, 2, '.', ''))),
						"orderProducts" => $orderArray,
					);
		
					if(WAREHOUSE == 1) {
						$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);
					} else {
						$getRetail = $this->Warehouse_api_model->pushretailorder($pushOrder);
					}
		
					//print_r($getRetail);
					$pushOrderData = json_encode($pushOrder);
					if($getRetail->status == 1) {
						$retailOrderStatus = array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>'delivered');
						
						$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);

						$this->netsuiteservice->invoiceCreation(['order' => array_merge($orderParams, ['order_id' => $orderId ]), 
											'PatientService' => $productArray, 'invoice' => $invoice, 'slug' => 'products', 'sync' => 1, 'netsuiteLogId' => $netSuiteLogId ] );
		
					} else {
						$retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
						$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
					}
					
					if(!$_POST['isNonMedicine']) {
						__payByWallet(array_merge($_POST, [
							"order_id" => $orderId,
							"invoice_id" => $newInvoiceID,
							"patient_uhid" => $patientDetails["uhid"]
						]));
					}
					
					__voucherUsage(array_merge($_POST, [
						"order_id" => $orderId,
						"invoice_id" => $newInvoiceID,
						"patient_uhid" => $patientDetails["uhid"]
					]));
		
					if($_POST['arogyaToken']) {
						__arogyaCoinsTxn(array_merge($_POST, [
							"order_id" => $orderId,
							"patient_uhid" => $patientDetails["uhid"],
							'slug_type'    => 'product', 
							'healthCardType' => $healthCardType??false,
							'totalAmount'    => $orderPrice
						]));
					}
		
					if($patientDetails['branch_sms'] != 'off') {
						//Patient invoice msm with pdf link Start	 
						$orderid=base64_encode($orderId);
						$invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
						$sender = 'SHUDHI';
						$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
						$ORDERPRICE = number_format($orderPrice, 2, '.', '');
						//old	$message="Your invoice for treatment at Shuddhi HIIMS hospital is ready & the amount is $ORDERPRICE. You can view it here $shortLink Thanks Team Shuddhi HIIMS";
						$message="Your treatment invoice has been generated. Amount payable: $ORDERPRICE Access your invoice: $shortLink Jeena Sikho HiiMS";
						$mobile = $patientDetails['contact_number'];
						//$tempId=1007155792736449505;
						$tempId=1777178652279759094;
						@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
						// Patient invoice sms end
					}
	
					redirect('admin/orders/invoice/'.$orderId);
		
				}
			}
		
			$this->db->trans_rollback();
			_setAlert('error', 'Server Error! Failed to create order.', 1);

		} catch (\Throwable $th) {
			$this->db->trans_rollback();

			customLogFile([
				'function' => 'print_patient_product_bill()',
				'error_' => $th->getMessage(),
				'payload' => $this->input->post()
			], 'logs/logs-split-payment');

			_setAlert('error', 'Server Error! Failed to create order.', 1);
		}

	}

	function billConfirm(){
		// error_reporting(E_ALL);
		// ini_set('display_errors', 1);
		$GET = json_decode(urldecode($_GET['id']), true);
		$data['GET'] = $GET;
		if($GET['layout_id'] == 'patientServices' || $GET['layout_id'] == 'serviceFormClinic' ){
			// $services = $this->db->where(['patient_id' => $GET['patient_id'], 'invoice_id' => null])->get('patient_services')->result();
			// $services = $this->db->where(['patient_id' => $GET['patient_id'], 'invoice_id' => null, 'status' => 'completed'])
			// 				->group_start()
			// 					->where('patient_type !=', 'ipd')
			// 					->or_where('track', 0)
			// 				->group_end()
			// 				->get('patient_services')->result();
			$this->db->where(['patient_id' => $GET['patient_id'], 'invoice_id' => null, 'status' => 'completed']);
			// if(in_array(getBranch(), THERAPY_BRANCH)) {

				$this->db->group_start()
					->where('patient_type !=', 'ipd')
					->where('patient_type !=', 'day_care')
					->or_where('track', 0)
				->group_end();
			// }
			$services = $this->db->get('patient_services')->result();

			$sDetails = [];
			if($services){
				foreach ($services as $value) {
					$key = $value->product_id;
					
					if (!isset($sDetails[$key])) {
						$sDetails[$key]['medicine_name']  = $value->service_name;
						$sDetails[$key]['hsn_code']       = $value->hsn_code;
						$sDetails[$key]['gst_rate']       = 0;
						$sDetails[$key]['qty']            = 1;
						$sDetails[$key]['price_with_gst'] = $value->service_price;
						$sDetails[$key]['total_with_gst'] = $value->service_price;
					} else {
						$sDetails[$key]['qty'] += 1;
						$sDetails[$key]['total_with_gst'] = $sDetails[$key]['price_with_gst'] * $sDetails[$key]['qty'];
					}

				}
				$data['medicine'] = $sDetails;
			}

			// $data['discount_approved'] = $this->db->select('status')
			// 	->where('invoice_id', null)
			// 	->group_start()
			// 	->where('patient_type', 'ipd')
			// 	->or_where('patient_type', 'daycare')
			// 	->group_end()
			// 	->get('patient_discount')->row_array()['status'] == 'approved';
		}else{
			if($GET['layout_id'] == 'patientDiagnostic'){
				$this->load->model(['DiagnosticServices_model' => 'dsModel']);
				$url = parse_url($GET['serveFrom'], PHP_URL_PATH);
				$url = rtrim($url, '/');
				$GET['patient_id'] = basename($url);
				$medicine = $this->dsModel->patientAddedReport($GET['patient_id'], true);
				$data['medicine'] = json_decode(json_encode($medicine), true);
			}else{
				$data['medicine'] = $this->db->where(['patient_id' => $GET['patient_id'], 'invoice_id' => null])->get('patient_medicine')->result_array();
			}
			// $data['discount_approved'] = $this->db->select('status')
			// 	->where('invoice_id', null)
			// 	->where('patient_type', 'opd')
			// 	->get('patient_discount')->row_array()['status'] == 'approved';
		}
		$this->load->view('blocks/billConfirm', $data);
	}


	 /**
     * print patient care free product bill
	 * @param $export_type - PDF type
     */
	function print_patient_free_product_bill($patient_id=-1){
	        $branchId=$this->session->userdata('login_branch');
			$loginUserID=$this->session->userdata('id');
		    $UserGroupID=$this->session->userdata('group_id');
	        $PatientMedicine = $this->Medicine_model->get_opd_patient_detail_with_medicine_list($patient_id);
			if(empty($PatientMedicine)){
				die('Order already added');
			}
	     	$appointmentData = $this->Appointment_model->get_appointment($patient_id);
			$patientBranchID=$appointmentData['branch_id'];
			$patientDetails=$this->Payment_model->get_opd_patient_payment_details($patient_id);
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
			$order['doctor_id']=$appointmentData['doctor_id'];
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
				$invoiceID = $newInvoiceID = $this->Patient_invoices_model->add_invoice($invoice);
			   if($newInvoiceID){
				foreach($PatientMedicine as $order){
				 $ordParam=array('patient_id'=>$patient_id,'product_id'=>$order['product_id'],'invoice_id'=>$newInvoiceID,'order_id'=>$orderId,'discount'=>$order['total_with_gst'],'final_price'=>0);
                  $this->Medicine_model->update_pateitn_medicine_order($ordParam);
				}
				$pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $patientData['contact_number'],
				"PatientId" => $patientData['uhid'],
				"Customer_FName" => $patientData['patient'],
				"Address" => $patientData['address'],
				"AREA_ID" => $patientData['area_id'],
				"Gender" => $patientData['gender']=="Male" ? 'M' : 'F',
				"DISCOUNT" => !empty($totalPrice)?$totalPrice:0,
				"DELIVERY_CHARGES" => 0,
				"ORDER_PRICE" => 0,
				"ORDER_DATE" => date('Y-m-d'),
				"Warehouse_id" => $kansoftBranchId,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => 0)),
				"orderProducts" => $orderArray,
				"patientType"=>'O',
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
                 redirect('admin/appointment/medicine/'.$patient_id);
				//print_r($retailOrderStatus);
				//echo json_encode($pushOrder);
				//die;

			}
		}

	}

	function patient_shifted() 
	{
        $appyID			  = html_escape($this->input->post('patient_shift_id'));
		$doctorID		  = html_escape($this->input->post('shift_doctor_id'));
		$patientShiftedTo = html_escape($this->input->post('patient_shifted_to'));
		$shiftedRemark	  = html_escape($this->input->post('shifted_remark'));
		$appointment 	  = $this->Appointment_model->get_appointment($appyID);
		$loginUserID	  = $this->session->userdata('id');
		$UserGroupID	  = $this->session->userdata('group_id');

		$params = array(
			'branch_id'		 => $appointment['branch_id'],
			'patient_id'	 => $appointment['patient_id'],
			'doctor_id'		 => $doctorID,
			'diagnosis'		 => $appointment['diagnosis'],
			'type'			 => $patientShiftedTo,
			'patient_opd_id' => $appointment['id'],
			'added_by'		 => $loginUserID,
			'group_id'		 => $UserGroupID,
			'uhid'			 => $appointment['uhid'],
			'remark'		 => $shiftedRemark,
			'patient_panel'	 => $appointment['patient_panel']
		);

		if(isset($params) && count($params) > 0) {

            $appResult = $this->Patient_model->get_patient_by_opdid($appyID);
			if($appResult == 0) {

			    $patientID 		 = $this->Patient_model->add_patient($params);
				$updParams 		 = array('patient_ipd_id' => $patientID, 'status' => 'inactive');
				$status    		 = $this->Appointment_model->update_appointment($appointment['id'], $updParams);
				$registerPatient = $this->Registration_model->get_patient_registration($appointment['patient_id']);
				if($status == 1) {
					/* if(!empty($registerPatient['whatsapp_no'])) {
					   $whatsapp_no = $registerPatient['whatsapp_no'];
					   $whtParamss  = array(
											"type" => "template",
											"to" => array($whatsapp_no),
											"content" => array(
												"template_name" => "shuddhi_hiims",
												"language" => "hi",
												"tt1" =>"PID"
											)
										);
	                   @$this->whatsappmessages->SendWhatsAppMessageWithImage($whtParamss);
					} */

					//Admin logs start
					$todayDate 	 = date('Y-m-d h:i:s');
					$opdId 		 = $appointment['id'];
					$patientName = $registerPatient['patient'];
					$branchId	 = $appointment['branch_id'];
					$uhid		 = $appointment['uhid'];
					$notes		 = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Shifted OPD Patient id:-{$opdId} and patient name:-<b>{$patientName}</b> to {$patientShiftedTo} with ID:-{$patientID} on Date:- {$todayDate}";
					$logData 	 = array(
										'branch_id' => $branchId,
										'uhid' => $uhid,
										'log_title' => "OPD Patient Shifted to {$patientShiftedTo}",
										'notes'=>$notes
									);
					$this->Logs_model->write_logs($logData);

					//admin logs end
					if($patientShiftedTo == 'ipd') {
						/* $configArr = $this->Configuration_model->get_configuration();
						if($configArr['sms']=='on') {
							$patient_ID=base64_encode($patientID);
							$consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patient_ID;
							$sender = 'HIIMSH';
							$shortLink=$this->shorturl->generateShortUrl($consentLink,$sender);
							$patientName=$registerPatient['patient'];
							$patientUHID=$registerPatient['uhid'];
							$message="Dear $patientName your registration has been done, unique UHID number is $patientUHID. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
							$mobile = $registerPatient['contact_number'];
							$tempId=1007554335460818219;
							$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
						} */

               			// Doctor Referral Amount
						if(($UserGroupID == 2) || ($UserGroupID == 15)) {
							$getAppointmentDetail = $this->Appointment_model->get_appointment($appyID);
							$getPatientData 	  = $this->Registration_model->get_patient_registration($getAppointmentDetail['patient_id']);
							$getReferralBranchId  = $getAppointmentDetail['branch_id'];
							$getBranchData 		  = $this->Branch_model->get_branch($getReferralBranchId);

							/* $getUser = ""; // Not Called Anywhere
							if($UserGroupID == 2) {
								$getUser = "Branch Admin";
							} else if($UserGroupID == 15) {
								$getUser = "Counselor";
							} */

                 			$todayDate 		= date("Y-m-d");
                			$checkUserLeads = $this->Userlead_model->get_lead_by_uhid($getAppointmentDetail['uhid']);
                			if(!empty($checkUserLeads['id'])) {
								$userLeadData = array(
									'pin_code'			=> $getPatientData['pin_code'],
									'address'			=> $getPatientData['address'],
									'area_id'			=> $getPatientData['area_id'],
									'area'			    => $getPatientData['area'],
									'tehsil'			=> $getPatientData['tehsil'],
									'city'			    => $getPatientData['city'],
									'state'			    => $getPatientData['state'],
									'country'			=> $getPatientData['country'],
									'appointment_state'	=> $getPatientData['state'],
									'patient_type'		=> $getPatientData['patient_type'],
									'patient_sub_type'	=> $getPatientData['patient_sub_type'],
									'diagnosis'			=> $getAppointmentDetail['diagnosis'],
									'appointment_date'	=> $getAppointmentDetail['date_app'],
									'remark'			=> $getAppointmentDetail['remark'],
									'status'			=> 'confirmed',
									'confirm_date'		=> $todayDate,
								);
                  				
								$this->Userlead_model->update_user_leads($checkUserLeads['id'],$userLeadData);
							}
							 /* else {
								$userLeadData = array(
									'branch_id'			=> $getAppointmentDetail['branch_id'],
									'patient_name'		=> $getPatientData['patient'],
									'parent_name'		=> $getPatientData['parent_name'],
									'gender'			=> $getPatientData['gender'],
									'age'				=> $getPatientData['age'],
									'contact_number'	=> $getPatientData['contact_number'],
									'pin_code'			=> $getPatientData['pin_code'],
									'address'			=> $getPatientData['address'],
									'area_id'			=> $getPatientData['area_id'],
									'area'				=> $getPatientData['area'],
									'tehsil'			=> $getPatientData['tehsil'],
									'city'				=> $getPatientData['city'],
									'state'				=> $getPatientData['state'],
									'country'			=> $getPatientData['country'],
									'appointment_state'	=> $getPatientData['state'],
									'patient_type'		=> $getPatientData['patient_type'],
									'patient_sub_type'	=> $getPatientData['patient_sub_type'],
									'diagnosis'			=> $getAppointmentDetail['diagnosis'],
									'appointment_date'	=> $getAppointmentDetail['date_app'],
									'remark'			=> $getAppointmentDetail['remark'],
									'status'			=> 'confirmed',
									'uhid'				=> $getAppointmentDetail['uhid'],
									'confirm_date'		=> $todayDate,
								);
								
								//$addReferralData = $this->Userlead_model->add_user_leads($userLeadData);
							} */

                 			$referralAmount = array(
								'branch_id'				=> $getAppointmentDetail['branch_id'],
								'uhid'					=> $getAppointmentDetail['uhid'],
								'user_leads_id'			=> $addReferralData ?? 0,
								'doctor_id'				=> $doctorID,
								'patient_id'			=> $patientID,
								'patient_name'			=> $getPatientData['patient'],
								'contact_number'		=> $getPatientData['contact_number'],
								'advance_amount'		=> $getBranchData['advanced_referral_amount'],
								'total_order_amount'	=> 0,
								'commission_in_percent' => $getBranchData['referral_amount_in_percent'],
								'pending_amount'		=> 0,
								'patient_opd_id'		=> $getAppointmentDetail['id'],
								'status'				=> 'unpaid',
                            );

                 			$this->Userlead_model->add_doctor_referral_amount($referralAmount);
               			}
                        
						$this->session->set_flashdata('success', "OPD Patient shifted! please fill IPD Details");
						redirect('admin/patient/ipd_Shift_process/'.$patientID);
					} else {
						$this->session->set_flashdata('success', "OPD Patient shifted! please fill Package Details");
						redirect('admin/patient/daycare_Shift_process/'.$patientID);
					}
				} else {
					$this->session->set_flashdata('error', 'Error! Please try again');
					redirect('admin/appointment/index');
				}
			} else {
				$this->session->set_flashdata('warning', 'Patient already Active in IPD');
				redirect('admin/appointment/details/'.$appyID);
			}
        } else {
			$this->session->set_flashdata('error', 'Error! Please try again');
			redirect('admin/appointment/index');
        }
	}

	 /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function dashboard($param){
		$branchId = $this->uri->segment(5);
	    $data['appointment'] = $this->Appointment_model->get_filter_appointment($param,$branchId);
	    $data['_view'] = 'admin/appointment/dashboard_index';
        $this->load->view('layouts/admin/body',$data);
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
		   //print_r($params); die;
		   if(isset($id) && $id>0){
			   $data['patient'] = $this->Appointment_model->get_opd_patient_details($id);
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
					   $params['patient_id'] = $data['patient']['id'];
					   $params['uhid'] = $data['patient']['uhid'];
					   $params['branch_id'] = $data['patient']['branch_id'];
					   $params['status'] = 'pending';
					   $params['patient_type'] = 'opd';
					   if($UserGroupID==9){
						$params['therapist_remark'] = $params['doctor_remark'];
						$params['service_date'] = date("Y-m-d");
						$params['status'] = 'completed';
						$params['completed_by']=$loginUserID;
						$params['doctor_remark']='';
					   }
					   $therapy=$this->Therapy_model->get_service($params['service_id']);
					   if(!empty($therapy)){
					   $params['service_subcategory']=$therapy['sub_category'];
					   $params['product_id']=$therapy['product_id'];
					   $params['service_name']=$therapy['name'];
					   $params['service_price']=$therapy['price'];
					   $params['prodcode']=$therapy['prodcode'];
					   $params['hsn_code']=$therapy['hsn_code'];
					   }
					   for($thrpy=1;$thrpy<=$no_of_therapy;$thrpy++){
						   //die;
						$serviceID=$this->Patient_model->add_patient_service($params);
						 if($serviceID && $params['status']=='completed'){
							 $configArr = $this->Configuration_model->get_configuration();
							   if($configArr['sms']=='on'){
								 $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($id,$serviceID);
								 $thpID=base64_encode($serviceID);
								 $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$thpID;
								 $sender = 'HIIMSH';
								 $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
								 $patient_name=$getDetails['patient_name'];
								 $service_name=$getDetails['service_name'];
								 //$message="Dear $patient_name $service_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
								 $message="Your $service_name therapy is completed. We value your feedback. Share: $shortLink Help: 9583995834 - Jeena Sikho HiiMS";
								 $mobile = $getDetails['contact_number'];
								 $tempId=1777178652905326620;
								 $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							   }
						   }
					   }
				   }
				   if($serviceID){
					//Admin logs start
					$todayDate=date('Y-m-d h:i:s');
					$patientId=$data['patient']['id'];
					$patientName=$data['patient']['patient'];
					$uhid=$data['patient']['uhid'];
					$branchId=$data['patient']['branch_id'];
					$serviceName=$therapy['name'];
					$notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$serviceName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy Added','notes'=>$notes);
					$this->Logs_model->write_logs($logData);
					 //Admin logs end
				   }
				   $this->session->set_flashdata('success', 'therapy added to patient successfully');
				   redirect('admin/appointment/therapy/'.$id);
			   }else{
				   $data['_view'] = 'admin/appointment/therapy';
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
			if($updStatus && $params['status']=='completed'){
				$configArr = $this->Configuration_model->get_configuration();
                  if($configArr['sms']=='on'){
				  $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($patient_id,$id);
				  $therapyID=base64_encode($id);
				  $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				  $sender = 'HIIMSH';
				  $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
				  $patient_name=$getDetails['patient_name'];
				  $therapy_name=$getDetails['service_name'];
				  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  $message="Your $service_name therapy is completed. We value your feedback. Share: $shortLink Help: 9583995834 - Jeena Sikho HiiMS";
				  $mobile = $getDetails['contact_number'];
				  $tempId=1777178652905326620;
				  $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				 }
		    }
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('admin/appointment/therapy/'.$patient_id);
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
			 'service_subcategory' => html_escape($this->input->post('therapy_category')),
			 'time_slot'=>html_escape($this->input->post('time_slot')),
			 'service_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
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
			 $therapyStatus=$this->Patient_model->update_patient_service($id,$params);
			 if($therapyStatus){
					 //Admin logs start
					 $data['patient'] = $this->Appointment_model->get_opd_patient_details($data['therapy']['patient_id']);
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
			 redirect('admin/appointment/therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'admin/appointment/therapy_form';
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
		    $patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $uhid=$patient['uhid'];
			 $therapyId=$therapy['service_id'];
			 $therapyName=$therapy['service_name'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient therapy deleted successfully');
          redirect('admin/appointment/therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }

		 /**
     * print patient care bill
	 * @param $export_type - PDF type
     */
	function print_opd_patient_care_bill($patient_id=-1) {

		try {
			$this->db->trans_begin();
		
			/* check Wallet remaning from server */
			__checkWalletExist($_POST);
			__checkArogyaExist($_POST);
			
	        $branchId   	 = $this->session->userdata('login_branch');
			$loginUserID 	 = $this->session->userdata('id');
		    $UserGroupID 	 = $this->session->userdata('group_id');
			
			$recievedAmount  = html_escape($this->input->post('recieved_amount'));
			$dueAmount       = html_escape($this->input->post('due_amount'));

            $payment_mode    = $_POST['payment']['payment_mode'][0]??'';
			$payment_method  = get_payment_method($_POST['payment']);
			$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
			$transation_date = $_POST['payment']['transaction_date'][0]??'';
			$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
			$order_date      = $_POST['payment']['order_date'][0]??'';
			
			if(empty($order_date)) {
			  	$order_date = date('Y-m-d');
			}else{
				$order_date = date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			}

			if( !empty($transation_date) ){
				$transation_date = date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s');
			}

         	$patientDiscount = $this->Discount_approval_model->get_opd_patient_product_service_discount($patient_id);
			$patientDetails  = $this->Payment_model->get_opd_patient_payment_details($patient_id);
			$PatientServices = $this->Therapy_model->get_opd_patient_service_list($patient_id);

			

			//$appointmentData = $this->Appointment_model->get_appointment($patient_id);
			//$patientBranchID=$appointmentData['branch_id'];
			if(!empty($PatientServices)) {
				//$branchData=$this->Branch_model->get_branch($patientBranchID);
				$totalServicesPrice = 0;
				$totalQty = 0;
				$orderArr1 = array();
				foreach($PatientServices as $Service){
					$serviceTotal = $Service['total'] * $Service['service_price'];
					$totalServicesPrice = $totalServicesPrice + $serviceTotal;
					$totalQty += $Service['total'];
					$orderArr2 = array('producT_ID' => $Service['product_id'], 'quantity' => $Service['total'], 'barcode' => '');
					$orderArray[] = array_merge($orderArr1, $orderArr2);
				}

				if(!empty($patientDiscount)){
					if($patientDiscount['discount_percentage']){
						$disPercentage = $patientDiscount['discount_percentage'];
						$totalDiscountPrice= $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
					}else{
						$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;
						$totalDiscountPrice = $patientDiscount['discount_fixed'];
					}
				}else{
					$disPercentage = 0;
					$totalDiscountPrice = 0;
				}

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

				if($jsPoint = jsPointDiscount($_POST, $totalServicesPrice, $patientDetails)) {
					extract($jsPoint);
					$totalDiscountPrice = $disAmount;
				}
				$totalPayable = $totalServicesPrice-$totalDiscountPrice;
				$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
				$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['patient_id'] = $patientDetails['id'];
				$invoice['branch_id'] = $patientDetails['branch_id'];
				$invoice['uhid'] = $patientDetails['uhid'];
				$invoice['patient_name'] = $patientDetails['patient'];
				$invoice['patient_location'] = $patientDetails['state'];
				$invoice['patient_address'] = $patientDetails['address'];
				$invoice['billing_location'] = $patientDetails['address'];
				$invoice['company_initials'] = 'JS';
				$invoice['year'] = date('Y');
				$invoice['month'] = date('m');
				$invoice['serial_no'] = $newSerialNo;
				$invoice['payment_type'] = 'service';
				$invoice['payment_status'] = 'paid';
				$invoice['added_by'] = $this->session->userdata('id');
				//$invoiceID="JS/".date('Y').'/'.date('m').'/'.$newSerialNo;
				$invoice['amount_with_tax'] = $totalPayable;
				$invoice['amount_without_tax'] = $totalPayable;
				$invoice['discount'] = $totalDiscountPrice;
				$invoice['patient_type'] = 'opd';
				$invoice['created'] = $order_date.' '.date('H:i:s');

				$invoiceID = $this->Patient_invoices_model->add_invoice($invoice);
				if($invoiceID > 0) {
					if($totalDiscountPrice > 0) {
						$pmParams = array('invoice_id' => $invoiceID);
						$this->Discount_approval_model->opd_service_discount_update($patient_id,$pmParams);
					}else {
						$discountNotApproved = $this->Discount_approval_model->get_patient_pending_discount($patient_id,'service','opd');
						if(!empty($discountNotApproved)){
							$pmParams = array('invoice_id' => $invoiceID, 'status' => 'expired');
							$this->Discount_approval_model->patient_pending_discount_update($patient_id,'service','opd',$pmParams);
						}
					}
					//$patientData=$this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);

					$kansoftBranchId = $patientDetails['api_branch_id'];
					$order = array();
					$order['branch_id'] = $patientDetails['branch_id'];
					$order['patient_uhid'] = $patientDetails['uhid'];
					$order['contact_no'] = $patientDetails['contact_number'];
					$order['customer_name'] = $patientDetails['patient'];
					$order['email_address'] = $patientDetails['email_address'];
					$order['address'] = $patientDetails['address'];
					$order['dob'] = '';
					$order['state'] = $patientDetails['state'];
					$order['district'] = $patientDetails['city'];
					$order['tehsil'] = $patientDetails['tehsil'];
					$order['area'] = $patientDetails['area'];
					$order['pin_code'] = $patientDetails['pin_code'];
					$order['area_id'] = $patientDetails['area_id'];
					$order['gender'] = $patientDetails['gender'];
					$order['age'] = $patientDetails['age'];
					$order['discount'] = $totalDiscountPrice;
					$order['quantity'] = $totalQty;
					$order['delivery_charges'] = 0.0;
					$order['order_price'] = $totalPayable;
					$order['recieved_amount'] = $totalPayable;
					$order['transactionid'] = $transaction_id;
					$order['payment_mode'] = $payment_mode;
					$order['payment_method'] = $payment_method;
					$order['payment_date'] = $transation_date;
					$order['warehouse_id'] = $kansoftBranchId;
					$order['order_scheme'] = serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)));
					$order['order_detail'] = serialize($orderArray);
					$order['order_type'] = 'retail';
					$order['patient_type'] = $patientDetails['patient_panel'];
					$order['doctor_id'] = $patientDetails['doctor_id'];
					$order['added_by'] = $loginUserID;
					$order['group_id'] = $UserGroupID;
					$order['created_at'] = $order_date.' '.date('H:i:s');
					$order['patient_admit_type'] = 'opd';
					$order['sell_type'] = 'service';
					$order['crone'] = 'no';
					
					$order['payment'] = json_encode($_POST['payment']);
					if($this->input->post('payment_payload')) {
						$order['razarpay_payment_payload'] = $this->input->post('payment_payload');
					}

					$icici_payment_payload = $this->input->post('icici_payment_payload');
					if(!empty($icici_payment_payload)) {
						$order['icici_payment_payload'] = $icici_payment_payload;
					}
				
					$order['doctorPitch'] = $_POST['doctorPitch']??'0';
					$order['remark'] = $payment_remark;
					$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;
					$orderParams = $order;
					$orderId = $this->Order_model->add_retail_order($order);
					
					if($orderId > 0) {

						// if ($orderId && $payment_method == 'PayU' && !empty($transaction_id)) {
						if (in_array('PayU', $_POST['payment']['payment_method'])) { // split
							$this->Invoice_payu_payment_logs_model->attach_order_id(
								$patientDetails['uhid'],
								$patientDetails['id'],
								$_POST['reference_type'],
								$orderId
							);
						}		
						/**multiple */
						$payment_payload = $this->input->post('payment_payload');

						if(!empty($payment_payload)){

							$payloads = json_decode(
								$payment_payload,
								true
							);

							$this->Razarpay_pos_machine_model
								->updatemultiplepaymentorder(
									$payloads,
									$orderId
								);
						}
						/**multiple */
						if(!empty($icici_payment_payload)) {
			
							$payloads = json_decode(
								$icici_payment_payload,
								true
							);
			
							$this->ICICI_pos_model
								->updatemultiplepaymentorder(
									$payloads,
									$orderId
								);
						}
						/** Normalize payment methods */
						$this->Razarpay_pos_machine_model->split_payment_methods($_POST['payment'], $orderId, 'order');

						$OrderDate = $order_date.' '.date('H:i:s');
						//$PatientPayment=array('uhid'=>$patientDetails['uhid'],'patient_id'=>$patient_id,'title'=>'Service Bill Payment','price'=>$totalPayable,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>'opd','invoice_id'=>$invoiceID,'order_id'=>$orderId,'remark'=>$payment_remark);
						//$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
						$invParams = array('order_id' => $orderId);
						$this->Patient_invoices_model->update_invoice($invoiceID, $invParams);
						$orderProductArr = array();
						//print_r($PatientServices);
						foreach($PatientServices as $Service) {
							$ordParam=array('patient_id' => $patient_id, 'product_id' => $Service['product_id'], 'invoice_id' => $invoiceID, 'order_id' => $orderId);
							$this->Therapy_model->update_patietn_service_order($ordParam);

							for($i = 1;$i <= $Service['total']; $i++){
								$discount = ($Service['service_price'] * $disPercentage) / 100;
								$totalPrice = $Service['service_price'] - $discount;
								$productDiscount = round($discount, 2);
								$ProductPrice = round($totalPrice, 2);
								if($Service['gst_rate']){
									$totalGST = number_format($Service['service_price']-($Service['service_price']*(100/(100+$Service['gst_rate']))),2);
								}else{
									$totalGST = 0;
								}

								$orderProductArr2 = array('order_id'=>$orderId,'product_id'=>$Service['product_id'],'medicine_id'=>$Service['id'],'medicine_name'=>$Service['service_name'],'quantity'=>1,'barcode'=>'','unit_price'=>$Service['service_price'],'price'=>$Service['service_price'],'discount'=>$productDiscount,'final_price'=>$ProductPrice,'prodcode'=>$Service['prodcode'],'hsn_code'=>$Service['hsn_code'],'gst_rate'=>$Service['gst_rate'],'s_tax'=>$Service['s_tax'],'c_tax'=>$Service['c_tax'],'gst_price'=> $totalGST,'created_at'=>$OrderDate);
								$productArray[] = array_merge($orderProductArr, $orderProductArr2);
							}
						}

						if(count($productArray) > 0) {
							$this->Order_model->add_order_product($productArray);

							if($dueAmount > 0) {
								$dueParams=array(
									"UHID" => $patientDetails['uhid'],
									"branch_id" => $patientDetails['branch_id'],
									"contact_number" => $patientDetails['contact_number'],
									"patient_name" => $patientDetails['patient'],
									"order_id" => $orderId,
									"invoice_id" => $invoiceID,
									"order_amount" => $totalPayable,
									"recieved_amount" => $recievedAmount,
									"due_amount" => $dueAmount,
									"remark" => "Order created by pharmacist",
									"added_by"  => $loginUserID
								);
								$this->Order_model->add_patient_due_amount($dueParams);
							}
						}

						if ($this->db->trans_status() === FALSE) {
			
							$this->db->trans_rollback();
							_setAlert('error', 'Server Error! Failed to create order.', 1);
							return;
			
						}
			
						$this->db->trans_commit();

						$this->load->library('NetsuiteService');
						$this->netsuiteservice->invoiceCreation(['order' => array_merge($orderParams, ['order_id' => $orderId ]), 
												'PatientService' => $productArray, 'invoice' => $invoice, 'slug' => 'services', 'sync' => 1 ] );

						$pushOrder = array(
							"SALE_ID" => $orderId,
							"H_AGENT_ID" => "0",
							"Contact_No" => $patientDetails['contact_number'],
							"PatientId" => $patientDetails['uhid'],
							"Customer_FName" => $patientDetails['patient'],
							"Address" => $patientDetails['address'],
							"AREA_ID" => $patientDetails['area_id'],
							"Gender" => $patientDetails['gender']=="Male" ? 'M' : 'F',
							"DISCOUNT" =>  (!empty($totalDiscountPrice)) ? $totalDiscountPrice : 0,
							"DELIVERY_CHARGES" => 0.0,
							"ORDER_PRICE" => $totalPayable,
							"ORDER_DATE" => $order_date,
							"Warehouse_id" => $kansoftBranchId,
							"patientType"=>'O',
							"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)),
							"orderProducts" => $orderArray,
						);
						//$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);
						//print_r($getRetail);
						$pushOrderData = json_encode($pushOrder);
						//if($getRetail->status==1){
							//service bill not need push to warehouse
							//$this->Warehouse_api_model->pushretailorder($pushOrder);
						$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => 'Successfully saved', 'response_id' => 0, 'status' => 1, 'delivery_status' => 'delivered');
						$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
						//}else{
						//  $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
						//  $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
						//}

						__payByWallet(array_merge($_POST, [
							"order_id" => $orderId,
							"invoice_id" => $invoiceID,
							"patient_uhid" => $patientDetails["uhid"]
						]));

						__voucherUsage(array_merge($_POST, [
							"order_id" => $orderId,
							"invoice_id" => $invoiceID,
							"patient_uhid" => $patientDetails["uhid"],
							'patient_id' => $patientDetails['id']??0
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
	
						if($patientDetails['branch_sms']!='off'){
							//Patient invoice msm with pdf link Start	 
							$orderid=base64_encode($orderId);
							$invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
							$sender = 'SHUDHI';
							$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
							//$message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS";
							$message="Your treatment invoice is ready. View it here: $shortLink. Wishing you good health and a healthy life ahead - Jeena Sikho HiiMS";
							$mobile = $patientDetails['contact_number'];
							$tempId=1777178653374912453;
							@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							// Patient invoice sms end
						}

						redirect('admin/orders/invoice/'.$orderId);
      	      		}
			 	}

				$this->db->trans_rollback();
				_setAlert('error', 'Server Error! Failed to create order.', 1);

			}else{
				$this->db->trans_rollback();
				_setAlert('error', 'No record found for invoice create.', 1);
			}
		} catch (\Throwable $th) {
			$this->db->trans_rollback();

			customLogFile([
				'function' => 'print_opd_patient_care_bill()',
				'error_' => $th->getMessage(),
				'payload' => $this->input->post()
			], 'logs/logs-split-payment');

			_setAlert('error', 'Server Error! Failed to create order.', 1);
		}
	}

	function service_list($patient_id) {
		$totalService = html_escape($this->input->post('total_service'));
		$paramss = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'service_category' => 'SERVICE',
			'service_subcategory' => html_escape($this->input->post('service_subcategory')),
			'time_slot' => html_escape($this->input->post('time_slot')),
			'service_id' => html_escape($this->input->post('service_id')),
			'doctor_remark' => html_escape($this->input->post('remark')),
		);

		if(isset($patient_id) && $patient_id > 0) {
			$data['patient'] = $this->Appointment_model->get_opd_patient_details($patient_id);
			$data['services'] = $this->Therapy_model->get_opd_patient_service_list($patient_id);
			if(isset($_POST) && count($_POST) > 0) {
			   	$success=true;
				for($i = 0;$i < count($paramss['doctor_id']); $i++) {
				  	$no_of_therapy = $_POST['total_service'][$i];
					$params['doctor_id'] = $this->input->post('doctor_id')[$i];
					$params['service_category'] ='SERVICE';
					$params['service_subcategory'] = $this->input->post('service_subcategory')[$i];
					$params['service_id'] = $this->input->post('service_id')[$i];
					$params['time_slot'] = $this->input->post('time_slot')[$i];
					$params['doctor_remark'] = $this->input->post('doctor_remark')[$i];
					$loginUserID = $this->session->userdata('id');
					$UserGroupID = $this->session->userdata('group_id');
					$params['added_by'] = $loginUserID;
					$params['group_id'] = $UserGroupID;
					$params['patient_id'] = $data['patient']['id'];
					$params['uhid'] = $data['patient']['uhid'];
					$params['branch_id'] = $data['patient']['branch_id'];
					$params['status'] = 'completed';
					$params['patient_type'] = 'opd';
					$serviceData = $this->Therapy_model->get_service($params['service_id']);
					if(!empty($serviceData)){
						$params['product_id'] = $serviceData['product_id'];
						$params['service_name'] = $serviceData['name'];
						$params['service_price'] = $serviceData['price'];
						$params['prodcode'] = $serviceData['prodcode'];
						$params['hsn_code'] = $serviceData['hsn_code'];
						$params['therapist_id'] = $this->input->post('therapist_id')[$i];
					}

				   	for($j=0; $j < $no_of_therapy; $j++) {
						$serviceID = $this->Patient_model->add_patient_service($params);
					}

					if(!$serviceID) {
						$success = false;
					}
				}

				// remove discount if any 
				$this->Discount_approval_model->remove_discount($patient_id, 'opd', 'service');

				if($success) {
					$this->session->set_flashdata('success', 'Service added to patient successfully');
					redirect('admin/appointment/service_list/'.$patient_id);
				} else {
					echo "no";
				}

			} else {
				$data['_view'] = 'admin/appointment/service_list';
				$this->load->view('layouts/admin/body',$data);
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
				$this->Discount_approval_model->remove_discount($therapy['patient_id'], 'opd', 'service');

				//Admin logs start
				$patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
				$todayDate = date('Y-m-d h:i:s');
				$patientId = $therapy['patient_id'];
				$patientName = $patient['patient'];
				$branchId = $patient['branch_id'];
				$uhid = $patient['uhid'];
				$therapyId = $therapy['service_id'];
				$therapyName = $therapy['service_name'];
				$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the Service id:-<b>{$therapyId}</b> and Service name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Service deleted', 'notes' => $notes);
				$this->Logs_model->write_logs($logData);
				//Admin logs end
				$this->session->set_flashdata('success', 'Patient Service deleted successfully');
				redirect('admin/appointment/service_list/'.$therapy['patient_id']);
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
			'service_category' => html_escape($this->input->post('service_category')),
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
					$this->Discount_approval_model->remove_discount($data['therapy']['patient_id'], 'opd', 'service');

					//Admin logs start
					$data['patient'] = $this->Appointment_model->get_opd_patient_details($data['therapy']['patient_id']);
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
				redirect('admin/appointment/service_list/' . $data['therapy']['patient_id']);
		    } else {
				$data['_view'] = 'admin/appointment/service_edit_form';
				$this->load->view('layouts/admin/body', $data);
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
		$patientcghs=$this->Appointment_model->get_patientcghs_details($id);
		$patientInitialAssessment = [];
		if( isset($_GET['iaf']) && $uhid = decrypt($_GET['iaf']) ){
		    $patientInitialAssessment = $this->db->where('uhid',$uhid)->get('patient_initial_assessment')->result();
		}
		

		// $data['patientcghs'] = $patientcghs;
		// $data['patientInitialAssessment'] = $patientInitialAssessment;

		// $this->load->view('admin/appointment/patient_form', $data);

		ob_start();
		include(APPPATH.'views/admin/appointment/patient_form.php');
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->autoScriptToLang = true;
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


  // *** diet_plan  ***
function diet_plan($id=-1) {
	 $data['appointment_id'] = $id;
     $data['_view'] = 'admin/appointment/diet_plan';
     $this->load->view('layouts/admin/body',$data);
  }


function insert_diet_plan($id)
  {
	$params = array(
		'patient_id' => html_escape($this->input->post('patient_id')),
		'dinner_time' => html_escape($this->input->post('dinner_time')),
		'sleeping_time' => html_escape($this->input->post('sleeping_time')),
		'wakeup_time' => html_escape($this->input->post('wakeup_time')),
		'little_millet' => html_escape($this->input->post('little_millet')),
		'barnyard_millet' => html_escape($this->input->post('barnyard_millet')),
		'kodo_millet' => html_escape($this->input->post('kodo_millet')),
		'foxtail_millet' => html_escape($this->input->post('foxtail_millet')),
		'browntop_millets' => html_escape($this->input->post('browntop_millets')),
		'decoction' => serialize($this->input->post('decoction')),
	   );
	   $data['id'] = $id;
     $dietPlanId = html_escape($this->input->post('diet_plan_id'));
	//update
	if(isset($dietPlanId) && $dietPlanId>0){
		$data['appointment'] = $this->Appointment_model->get_diet_plan_by_id($dietPlanId);
		if(isset($_POST) && count($_POST) > 0){
			if(empty($data['appointment']['diet_plan_url'])){
			 $diet_link=FRONT_WEB_URL."/diet/print_patient_diet/$id/$dietPlanId";
			 $shortLink=$this->shorturl->generateShortUrl($diet_link,'');
			 $params['diet_plan_url']=$shortLink;
			}
			$this->Appointment_model->update_diet_plan($dietPlanId,$params);
			redirect('admin/appointment/diet_plan/'.$id);
		}else{
		    $data['_view'] = 'admin/appointment/diet_plan/'.$id;
      $this->load->view('layouts/admin/body',$data);
		}
	} //save
	else{
		if(isset($_POST) && count($_POST) > 0){
			$dietID=$this->Appointment_model->add_diet_plan($params);
			$diet_link=FRONT_WEB_URL."/diet/print_patient_diet/$id/$dietPlanId";
			$shortLink=$this->shorturl->generateShortUrl($diet_link,'');
            $updParam=array('diet_plan_url'=>$shortLink);
			$this->Appointment_model->update_diet_plan($dietID,$updParam);
			redirect('admin/appointment/diet_plan/'.$id);
		}else{
			$data['appointment'] = $this->Appointment_model->get_diet_plan_by_id(0);
			$data['_view'] = 'admin/appointment/diet_plan/'.$id;
			$this->load->view('layouts/admin/body',$data);
		}
	}

  }

	 /**
     * print patient Diet Plan print
	 * @param $patient Diet Plan - PDF type
     */

	function print_patient_diet($appointment_id=-1,$diatPlanId=-1){
	    ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');
		$dietPlan=$this->Appointment_model->get_diet_plan_by_id_for_print($appointment_id,$diatPlanId);
		// get the HTML
		ob_start();
		include(APPPATH.'views/admin/appointment/print_patient_diet.php');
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
     *  patient form upload function by patient id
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
							redirect('admin/appointment/form/'.$id);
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
		    $data['patient']=$this->Appointment_model->get_appointment($id);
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
                redirect('admin/appointment/form/'.$id);
			   }else{
				$this->session->set_flashdata('success', 'No record found');
                redirect('admin/appointment/form/'.$id);
			   }
            }else{
			    $data['_view'] = 'admin/appointment/scan_patient_form';
                $this->load->view('layouts/admin/body',$data);
            }
        }

    }

	function draft_invoice($patientId){
	    $patient_service = $this->Therapy_model->get_opd_draft_service_list($patientId);

	    $PatientServiceList = $this->Therapy_model->get_opd_service_list_draft($patientId);

	    $patientServiceDiscount = $this->Patient_model->get_discount_app($patientId);
	   // echo "<pre>";
	   // print_r($patientServiceDiscount);
	   // die;
	    $discount_ser_percentage= $patientServiceDiscount['discount_percentage'];
	    $discount_ser_fixed = $patientServiceDiscount['discount_fixed'];
	    ob_start();
		include(APPPATH.'views/admin/appointment/draft_invoice.php');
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
	    $patient_medicine = $this->Therapy_model->get_opd_draft_medicine_list($patientId);
	    $PatientMedicineList = $this->Therapy_model->get_opd_medicine_list_draft($patientId);
	    $patientServiceDiscount = $this->Patient_model->get_discount_medicine_app($patientId);
	    $discount_ser_percentage = $patientServiceDiscount['discount_percentage'];
		$discount_ser_fixed = $patientServiceDiscount['discount_fixed'];
		$discount_ser_status = $patientServiceDiscount['status'];
	    ob_start();
		include(APPPATH.'views/admin/appointment/draft_invoice_medicine.php');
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


    
    function initial_assessment_submit($id=-1){
		$POST = $this->input->post();
		if( !empty($POST['primary']) ){
			$this->db->where('id',$POST['primary'])->delete('patient_initial_assessment');	
		}
		if( !empty($POST['panchkarmaLastIds']) ){
			$this->db->where('status','pending')->where_in('id',$POST['panchkarmaLastIds'])->delete('patient_services');
			unset($POST['panchkarmaLastIds']);
		}
		if( !empty($POST['treatmentLastIds']) ){
			$this->db->where('status','pending')->where_in('id',$POST['treatmentLastIds'])->delete('patient_medicine');
			unset($POST['treatmentLastIds']);	
		}
		unset($POST['primary']);
		
		$insert = [];
		$threapistDays = $threapistDetails = $treatmentDetails = $panchkarmaDetails = [];
		if( $POST){
			foreach( $POST as $key => $value ){
				if( $value && is_array($value) ){
					if( $key == 'panchkarma' ){
						if( $value['Therapy'] ){
							$i = 0;
							foreach($value['Therapy'] as $keytherapy => $therapy){
								if( $therapy ){
									$explodeId = explode('__', $therapy);
									$panchkarmaDetails[] = $explodeId[0];
									$threapistDays[$explodeId[0]] = $value['Daily/Alternate/No_of_days'][$i]; 
									$value['Therapy'][$keytherapy] = $explodeId[1];
									$value['ids'][$keytherapy] = $explodeId[0];
									$i++;
								}
							}
						}
						if( $value['Threapist_Name'] ){
							if( is_array($value['Threapist_Name']) ){
								$i = 0;
								foreach($value['Threapist_Name'] as $keytherapist => $therapist){
									if( $therapist ){
										$explodeId = explode('__', $therapist);
										$threapistDetails[] = $explodeId[0];
										$value['Threapist_Name'][$keytherapist] = $explodeId[1];
										$i++;
									}
								}
							}
						}
					}
					if( $key == 'treatment' ){
						if( $value['Medicine'] ){
							$i = 0;
							foreach($value['Medicine'] as $keytreatment => $treatment){
								if( $treatment ){
									$explodeId = explode('__', $treatment);
									if( $explodeId[0] ){
										$treatmentDetails[$explodeId[0]]['id'] = $explodeId[0];
										$treatmentDetails[$explodeId[0]]['name'] = $explodeId[1];
										$treatmentDetails[$explodeId[0]]['qty'] = $value['Qty'][$i];
										$treatmentDetails[$explodeId[0]]['Dosage'] = $value['Dosage'][$i];
										$treatmentDetails[$explodeId[0]]['Frequency'] = $value['Frequency'][$i];
										$treatmentDetails[$explodeId[0]]['Days'] = $value['Days'][$i];
										$value['Medicine'][$keytreatment] = $explodeId[1];
										$value['ids'][$keytreatment] = $explodeId[0];
										$i++;
									}
									
								}
							}
						}
					}
					if( $key == 'diagnosis' ){
						if(  !empty($value) && $value = array_filter($value) ){
							foreach( $value as $keySub => $Diagnosis ){
								if( $Diagnosis = array_filter($Diagnosis) ){
									foreach($Diagnosis as $keyDiagnosis => $valueDiagnosis){
											$details = explode('_', $valueDiagnosis);
											$value[$keySub][$keyDiagnosis] = $details[1];
											if( $keySub == 'Diagnosis' ){
												$value['ids_parent'][$keyDiagnosis] = $details[0];
											}
											if( $keySub == 'Sub_Diagnosis' ){
												$value['ids_child'][$keyDiagnosis] = $details[0];
											}
									}
								}
							}
						}
					}
					$value = json_encode($value);
				}
				
				$insert[$key] = $value;
			}
		}

		unset($insert['submit']);
		unset($insert['get_id']);

		$this->db->trans_begin();
		
		$panchkarmaIds = $this->patientInitialTherapy($panchkarmaDetails, $insert, $threapistDetails, $threapistDays);
		$treatmentIds  = $this->patientInitialMedicine($insert, $treatmentDetails);
		$this->diagnosisUpdation($insert);
		$lastIds = [];
		if( $panchkarmaIds ){
			$lastIds['panchkarmaLastId'] = $panchkarmaIds;
		}
		if( $treatmentIds ){
			$lastIds['treatmentLastId'] = $treatmentIds;
		}
		if( $lastIds ){
			$insert = $insert + ['last_ids' => json_encode($lastIds)];
		}
		if( $this->session->userdata('login_type') == 'doctor' ){
			$insert = $insert + ['doctor_fillup' => 1];
		}
		$this->db->insert('patient_initial_assessment', $insert);
		if ($this->db->trans_status() === FALSE){ 
			$this->db->trans_rollback(); 
		}else { $this->db->trans_commit(); }
		$this->session->set_flashdata('success', 'Initial Assessment Detail save successfully');
		redirect($_SERVER['HTTP_REFERER']);

	}

	function patientInitialTherapy($panchkarmaDetails, $insert, $threapistDetails, $threapistDays){
		if( $panchkarmaDetails ){
			$therapy = $this->db->where_in('id',$panchkarmaDetails)->get('services')->result();
			$sessionData =$this->session->userdata();
			$insertId = [];
			if( $therapy ){
				$insertTherapy = [];
				foreach($therapy as $key => $value){
					if( isset($threapistDays[$value->id]) ){
						
						for($i = 0; $i < $threapistDays[$value->id]; $i++ ){
							$insertTherapy = [
								'patient_id' => $insert['patient_id'], 'uhid' => $insert['uhid'],
								'branch_id' => $insert['branch_id'], 'doctor_id' => $insert['doctor'],
								'therapist_id' => $threapistDetails[$key]??$threapistDetails[0], 'service_id' => $value->id,
								'product_id' => $value->product_id, 'service_name' => $value->name,
								'service_price' => $value->price, 'prodcode' => $value->prodcode,
								'hsn_code' => $value->hsn_code, 'service_category' => $value->category,
								'service_subcategory' => $value->sub_category, 'patient_type' => 'opd',
								'added_by' => $sessionData['id'], 'group_id' => $sessionData['group_id']
								
							];
							$this->db->insert('patient_services', $insertTherapy);
							$insertId[] = $this->db->insert_id();
						}
					}
					
				}
			}
			return $insertId;
			
		}
	}

	function patientInitialMedicine($insert, $treatmentDetails){

		if( $treatmentDetails ){
			$ids = array_column($treatmentDetails, 'id');
			$medicine = $this->db->where_in('id', $ids)->get('medicine')->result();
			if( $medicine ){
				$sessionData =$this->session->userdata();
				$insertId = $insertMedicine = [];
				foreach($medicine as $key => $value){
					$medAmount = $value->price * $treatmentDetails[$value->id]['qty'];
					$medAmountGST=number_format($value->price-($value->price*(100/(100+$value->gst_rate))),2);
					$GSTTotalPrice=number_format($medAmount-($medAmount*(100/(100+$value->gst_rate))),2);
					$insertMedicine = [
						'patient_id' => $insert['patient_id'], 'medicine_id' => $value->id,'qty' => $treatmentDetails[$value->id]['qty'],
						'medicine_name' => $value->name, 'price_with_gst' => $value->price,
						'price_without_gst' => ($value->price - $medAmountGST),
						'total_with_gst' => $medAmount, 'total_without_gst' => $medAmount-$GSTTotalPrice,
						'gst_rate' => $value->gst_rate, 'gst_price' => $GSTTotalPrice, 'prodcode' => $value->prodcode,
						'hsn_code' => $value->hsn_code, 'product_id' => $value->product_id,
						'barcode_applicable' => $value->barcode_applicable , 'added_by' => $sessionData['id'],
						'group_id' => $sessionData['group_id'], 'patient_type' => 'opd',
						'doctor_id' => $insert['doctor'], 'dosage' => $treatmentDetails[$value->id]['Dosage'],
						'frequency' => $treatmentDetails[$value->id]['Frequency'], 'days' => $treatmentDetails[$value->id]['Days'], 
						'medicine_type' => 'paid'
					];
					$this->db->insert('patient_medicine', $insertMedicine);
					$insertId[] = $this->db->insert_id();
				}
			}
			return $insertId;
			
		}
	}

	function diagnosisUpdation($insert){
		$diagnosis = json_decode($insert['diagnosis'], true);
		if( isset($diagnosis['ids_parent'][0]) && isset($diagnosis['ids_child'][0]) ){
			My_Model::edit(['uhid' => $insert['uhid'] ], 'registration', ['diagnosis' => $diagnosis['ids_parent'][0], 
								'sub_diagnosis' => $diagnosis['ids_child'][0]  ]);
		}
	}

	function getSubDiagnosis(){
		if( $_GET['id'] ){
			$id = explode('_', $_GET['id']);
			$options = My_Model::findWhere('diagnosis', ['parent_id' => $id[0]]);
			$html = "<option value=''>--Select--</option>";
			if( $options ){
				foreach($options as $key => $value){
					$selected = '';
					if( isset($_GET['childId']) && !empty($_GET['childId']) ){
						if( $_GET['childId'] == $value->id ){
							$selected = 'selected';
						}
					}
					$html .= "<option value='{$value->id}_{$value->name}' {$selected}>{$value->name}</option>";
				}
			}
			echo $html;
		}
	}
    
    function initial_assessment_form($id=-1){

// 		error_reporting(E_ALL);
// ini_set('display_errors', 1);

		if( !isset($_GET['iaf']) || empty($_GET['iaf']) ){
			redirect('/');
		}
		if(!$uhid = decrypt($_GET['iaf']) ){
			redirect('/');
		}

		$loginUserID=$this->session->userdata('id');
		$data['id'] = $id;
		$data['panchKarma'] = $this->db->where('branch_id', $this->session->userdata('login_branch'))
								->where('sub_category !=', 'Consultancy')
								->get('services')->result();

		$data['medicine'] = $this->db->where(['branch_id' => $this->session->userdata('login_branch'),
												'is_active' => 'Y',
												'remaining_quantity >' => 0 
											])
								->get('medicine')->result();

		$data['doctorId'] = $this->db->select('doctor_id, uhid')->where(['id' => $id])
								->get('appointment')->row();

		$data['diagnosis'] = My_Model::findWhere('diagnosis', ['parent_id' => 0]);

		$therapists = $this->db->select('id, group_id, name')
									->where('branch_id', $this->session->userdata('login_branch'))
									->group_start()
									->where('group_id',20)->or_where('group_id',9)
									->group_end()
									->get('users')->result();

		$data['threapistId'] = "";
		if( $therapists ){
			foreach($therapists as $key => $value){
				if($value->group_id == 20 ){
					$data['threapistId'] = $value->id."__".$value->name;
					goto end;
				}
			}
		}
		end:

        $data['details'] = $this->Appointment_model->get_patientcghs_details($id);
		$data['initialAllRecords'] = $this->db->where('uhid', $uhid)->get('patient_initial_assessment')->result();
		$data['initialPatientRecord'] = $this->db->where('patient_id', $id)->get('patient_initial_assessment')->row();
		$data['_view'] = 'admin/appointment/initial_assessment_form';
		$this->load->view('layouts/admin/body',$data);

	}


   /**
   * update initial_assessment
 *
   */
  function update_initial_assessment_form($id=-1){
  $loginUserID=$this->session->userdata('id');
  $params = array(
    'patient_id' =>$id,
    'branch_id' => html_escape($this->input->post('branch_id')),
    'uhid' => html_escape($this->input->post('uhid')),
    'gastroenterology' => serialize($this->input->post('gastroenterology')),
    'pulmonary_system' => serialize($this->input->post('pulmonary_system')),
    'dermatological' => serialize($this->input->post('dermatological')),
    'nervous_system' => serialize($this->input->post('nervous_system')),
    'dharn' => html_escape($this->input->post('dharn')),
    'fever' => html_escape($this->input->post('fever')),
    'cough' => html_escape($this->input->post('cough')),
    'throat' => html_escape($this->input->post('throat')),
    'diarrhea' => html_escape($this->input->post('diarrhea')),
    'breathlessness' => html_escape($this->input->post('breathlessness')),
    'astha' => html_escape($this->input->post('astha')),
    'other' => html_escape($this->input->post('other')),
    'time_period' => html_escape($this->input->post('time_period')),
    'diagnosis_treatment' => html_escape($this->input->post('diagnosis_treatment')),
    'experience' => html_escape($this->input->post('experience')),
    'problem' => html_escape($this->input->post('problem')),
    'feel_during' => html_escape($this->input->post('feel_during')),
    'confidence' => html_escape($this->input->post('confidence')),
    'change_dep' => html_escape($this->input->post('change_dep')),
    'respect' => html_escape($this->input->post('respect')),
    'travel' => html_escape($this->input->post('travel')),
    'contact_history' => html_escape($this->input->post('contact_history')),
    'visit_perpose' => html_escape($this->input->post('visit_perpose')),
    'positive_patient' => html_escape($this->input->post('positive_patient')),
    'crowded_market' => html_escape($this->input->post('crowded_market')),
    'immunity' => html_escape($this->input->post('immunity')),
    'aarogya_setu' => html_escape($this->input->post('aarogya_setu')),
    '1diabetes' => html_escape($this->input->post('1diabetes')),
    'htn' => html_escape($this->input->post('htn')),
    'cad' => html_escape($this->input->post('cad')),
    'thyroid' => html_escape($this->input->post('thyroid')),
    'mentrual' => html_escape($this->input->post('mentrual')),
    'allergic' => html_escape($this->input->post('allergic')),
    'injuries' => html_escape($this->input->post('injuries')),
    'chronic_illnesses' => html_escape($this->input->post('chronic_illnesses')),
    'medications' => html_escape($this->input->post('medications')),
    'anxiety' => html_escape($this->input->post('anxiety')),
    'depression' => html_escape($this->input->post('depression')),
    'binge_eating' => html_escape($this->input->post('binge_eating')),
    'vitamins' => html_escape($this->input->post('vitamins')),
    'referring_clinician' => html_escape($this->input->post('referring_clinician')),
    'reason' => html_escape($this->input->post('reason')),
    'appetite' => html_escape($this->input->post('appetite')),
    'food_habits' => html_escape($this->input->post('food_habits')),
    'daily_working_hours' => html_escape($this->input->post('daily_working_hours')),
    'exercise' => html_escape($this->input->post('exercise')),
    'job_profile' => html_escape($this->input->post('job_profile')),
    'height' => html_escape($this->input->post('height')),
    'weight' => html_escape($this->input->post('weight')),
    'allergictext' => html_escape($this->input->post('allergictext')),
    'injuriestext' => html_escape($this->input->post('injuriestext')),
    'chronic_illnessestext' => html_escape($this->input->post('chronic_illnessestext')),
    'medicationstext' => html_escape($this->input->post('medicationstext')),
    'anxietytext' => html_escape($this->input->post('anxietytext')),
    'depressiontext' => html_escape($this->input->post('depressiontext')),
    'binge_eatingtext' => html_escape($this->input->post('binge_eatingtext')),
    'vitaminstext' => html_escape($this->input->post('vitaminstext')),
    'provisional_diagnisis' => html_escape($this->input->post('provisional_diagnisis')),
    'final_diagnisis' => html_escape($this->input->post('final_diagnisis')),
    'balance_sititing' => html_escape($this->input->post('balance_sititing')),
    'balance_standing' => html_escape($this->input->post('balance_standing')),
    'Goordinatien_comment' => html_escape($this->input->post('Goordinatien_comment')),
    'pain_scale' => serialize($this->input->post('pain_scale')),
    'left_upper_limbs' => html_escape($this->input->post('left_upper_limbs')),
    'right_upper_limbs' => html_escape($this->input->post('right_upper_limbs')),
    'left_lower_limbs' => html_escape($this->input->post('left_lower_limbs')),
    'right_lower_limbs' => html_escape($this->input->post('right_lower_limbs')),
    'line_treatment' => html_escape($this->input->post('line_treatment')),
          'added_by'	=>$loginUserID,
    );

  $data['id'] = $id;
  //update
      if(isset($id) && $id>0){
        $checkDuplicate = $this->Appointment_model->get_initial_assessment($id);
        // print_r($checkDuplicate); die;
              if(isset($_POST) && count($_POST) > 0){
                $onest=html_escape($this->input->post('1stm'));
          $twond=html_escape($this->input->post('2ndm'));
          $threerd=html_escape($this->input->post('3rdm'));
          $fourth=html_escape($this->input->post('4thm'));
          $fiveth=html_escape($this->input->post('5thm'));
          $sixth=html_escape($this->input->post('6thm'));

            $tonArray1=array();
            foreach($onest as $key=>$value){
            $value1=$twond[$key];
            $value2=$threerd[$key];
            $value3=$fourth[$key];
            $value4=$fiveth[$key];
            $value5=$sixth[$key];
            $Tongue=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5);
            if($Tongue){
              $TongueArr[]=array_merge($tonArray1,$Tongue);

            }
                   }
           $params['Tongue']=serialize($TongueArr);

          $onest2=html_escape($this->input->post('1stm2'));
          $twond2=html_escape($this->input->post('2ndm2'));
          $threerd2=html_escape($this->input->post('3rdm2'));
          $fourth2=html_escape($this->input->post('4thm2'));
          $fiveth2=html_escape($this->input->post('5thm2'));
          $sixth2=html_escape($this->input->post('6thm2'));

            $EyesArray1=array();
            foreach($onest2 as $key=>$value){
            $value1=$twond2[$key];
            $value2=$threerd2[$key];
            $value3=$fourth2[$key];
            $value4=$fiveth2[$key];
            $value5=$sixth2[$key];
            $Eyes=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5);
            if($Eyes){
              $EyesArr[]=array_merge($EyesArray1,$Eyes);
            }
                   }
           $params['Eyes']=serialize($EyesArr);

          $onest3=html_escape($this->input->post('1stm3'));
          $twond3=html_escape($this->input->post('2ndm3'));
          $threerd3=html_escape($this->input->post('3rdm3'));
          $fourth3=html_escape($this->input->post('4thm3'));
          $fiveth3=html_escape($this->input->post('5thm3'));
          $sixth3=html_escape($this->input->post('6thm3'));

            $NailArray1=array();
            foreach($onest3 as $key=>$value){
            $value1=$twond3[$key];
            $value2=$threerd3[$key];
            $value3=$fourth3[$key];
            $value4=$fiveth3[$key];
            $value5=$sixth3[$key];
            $Nail=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5);
          // 	print_r($Tongue);
          // die;
            if($Nail){
              $NailArray[]=array_merge($NailArray1,$Nail);
            }
                   }
           $params['Nail']=serialize($NailArray);

                  $onestV=html_escape($this->input->post('Date'));
          $twondV=html_escape($this->input->post('Investigation'));
          $threerdV=html_escape($this->input->post('1st_visit'));
          $fourthV=html_escape($this->input->post('2nd_visit'));
          $fivethV=html_escape($this->input->post('3rd_visit'));
          $sixthV=html_escape($this->input->post('4th_visit'));
          $seventhV=html_escape($this->input->post('5th_visit'));
            $InvestigationArray1=array();
            foreach($onestV as $key=>$value){
            $value1=$twondV[$key];
            $value2=$threerdV[$key];
            $value3=$fourthV[$key];
            $value4=$fivethV[$key];
            $value5=$sixthV[$key];
            $value6=$seventhV[$key];
            $Investigation=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5, 'value7'=>$value6);
          // 	print_r($Investigation);
          // die;
            if($Investigation){
              $InvestigationArray[]=array_merge($InvestigationArray1,$Investigation);
            }
                   }
           $params['Investigation']=serialize($InvestigationArray);

          $Churan1=html_escape($this->input->post('Churan'));
          $Tablets1=html_escape($this->input->post('Tablets'));
          $Liquid1=html_escape($this->input->post('Liquid'));

            $treatmentArray1=array();
            foreach($Churan1 as $key=>$value){
            $value1=$Tablets1[$key];
            $value2=$Liquid1[$key];
            $treatment=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2);
            if($treatment){
              $treatmentArr[]=array_merge($treatmentArray1,$treatment);

            }
                   }
           $params['treatment']=serialize($treatmentArr);

          $radiology1=html_escape($this->input->post('radiology'));
          $finding1=html_escape($this->input->post('finding'));

            $ragiArray1=array();
            foreach($radiology1 as $key=>$value){
            $value1=$finding1[$key];
            $ragiology_finding=array('value1'=>$value,'value2'=>$value1);
                         if($ragiology_finding){
              $ragiArray[]=array_merge($ragiArray1,$ragiology_finding);
            }
                   }


           $params['ragiology_finding']=serialize($ragiArray);

           $symptoms1=html_escape($this->input->post('symptoms'));
       $duration1=html_escape($this->input->post('duration'));
       $improvement1=html_escape($this->input->post('improvement'));

        $chiefArray1=array();
        foreach($symptoms1 as $key=>$value){
        $value1=$duration1[$key];
        $value2=$improvement1[$key];
        $chief_complaint=array('value1'=>$value,'value2'=>$value1,'value3'=>$value2);
                     if($chief_complaint){
          $chiefArray[]=array_merge($chiefArray1,$chief_complaint);
        }
               }
           $params['chief_complaint']=serialize($chiefArray);

            $disease1=html_escape($this->input->post('disease'));
          $duration1=html_escape($this->input->post('duration'));
          $treatment1=html_escape($this->input->post('treatment'));

            $histofillArray1=array();
            foreach($disease1 as $key=>$value){
            $value1=$duration1[$key];
            $value2=$treatment1[$key];
            $history_of_illness=array('value1'=>$value,'value2'=>$value1,'value3'=>$value2);
                         if($history_of_illness){
              $histofillArray[]=array_merge($histofillArray1,$history_of_illness);
            }
                   }

           $params['history_of_illness']=serialize($histofillArray);

           $day_medi1=html_escape($this->input->post('day_medi'));
          $benifits1=html_escape($this->input->post('benifits'));
          $nest_advice1=html_escape($this->input->post('nest_advice'));
          $follow_date1=html_escape($this->input->post('follow_date'));

            $pooravArray1=array();
            foreach($day_medi1 as $key=>$value){
            $value1=$benifits1[$key];
            $value2=$nest_advice1[$key];
            $value3=$follow_date1[$key];
            $poorav_karma=array('value1'=>$value,'value2'=>$value1,'value3'=>$value2,'value4'=>$value3);
                         if($poorav_karma){
              $pooravArray[]=array_merge($pooravArray1,$poorav_karma);
            }
                   }
           $params['poorav_karma']=serialize($pooravArray);

                  $day_medi11=html_escape($this->input->post('day_medi1'));
          $benifits11=html_escape($this->input->post('benifits1'));
          $nest_advice11=html_escape($this->input->post('nest_advice1'));
          $follow_date11=html_escape($this->input->post('follow_date1'));

            $pradhanArray1=array();
            foreach($day_medi11 as $key=>$value){
            $value1=$benifits11[$key];
            $value2=$nest_advice11[$key];
            $value3=$follow_date11[$key];
            $pradhan_karma=array('value1'=>$value,'value2'=>$value1,'value3'=>$value2,'value4'=>$value3);
                         if($pradhan_karma){
              $pradhanArray[]=array_merge($pradhanArray1,$pradhan_karma);
            }
                   }
           $params['pradhan_karma']=serialize($pradhanArray);

           $day_medi12=html_escape($this->input->post('day_medi2'));
          $benifits12=html_escape($this->input->post('benifits2'));

            $paschatArray1=array();
            foreach($day_medi12 as $key=>$value){
            $value1=$benifits12[$key];
            $paschat_karma=array('value1'=>$value,'value2'=>$value1);
                         if($paschat_karma){
              $paschatArray[]=array_merge($paschatArray1,$paschat_karma);
            }
                   }
           $params['paschat_karma']=serialize($paschatArray);

           $date1=html_escape($this->input->post('date'));
          $diet_detai1=html_escape($this->input->post('diet_detail'));

            $dietArray1=array();
            foreach($date1 as $key=>$value){
            $value1=$diet_detai1[$key];
            $diet_history=array('value1'=>$value,'value2'=>$value1);
                         if($diet_history){
              $dietArray[]=array_merge($dietArray1,$diet_history);
            }
                   }

                   // print_r($dietArray);
           //    die;
           $params['diet_history']=serialize($dietArray);

          $onest1=html_escape($this->input->post('1stm1'));
          $twond1=html_escape($this->input->post('2ndm1'));
          $threerd1=html_escape($this->input->post('3rdm1'));
          $fourth1=html_escape($this->input->post('4thm1'));
          $fiveth1=html_escape($this->input->post('5thm1'));
          $sixth1=html_escape($this->input->post('6thm1'));

            $vataArray1=array();
            foreach($onest1 as $key=>$value){
            $value1=$twond1[$key];
            $value2=$threerd1[$key];
            $value3=$fourth1[$key];
            $value4=$fiveth1[$key];
            $value5=$sixth1[$key];
            $vata=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5);
            if($vata){
              $vataArray[]=array_merge($vataArray1,$vata);
            }
                   }
           $params['vata']=serialize($vataArray);

          $onest10=html_escape($this->input->post('1stm10'));
          $twond10=html_escape($this->input->post('2ndm10'));
          $threerd10=html_escape($this->input->post('3rdm10'));
          $fourth10=html_escape($this->input->post('4thm10'));
          $fiveth10=html_escape($this->input->post('5thm10'));
          $sixth10=html_escape($this->input->post('6thm10'));

            $pittaArray1=array();
            foreach($onest10 as $key=>$value){
            $value1=$twond10[$key];
            $value2=$threerd10[$key];
            $value3=$fourth10[$key];
            $value4=$fiveth10[$key];
            $value5=$sixth10[$key];
            $pitta=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5);
            if($vata){
              $pittaArray[]=array_merge($pittaArray1,$pitta);
            }
                   }
           $params['pitta']=serialize($pittaArray);

                  $onest101=html_escape($this->input->post('1stm11'));
          $twond101=html_escape($this->input->post('2ndm11'));
          $threerd101=html_escape($this->input->post('3rdm11'));
          $fourth101=html_escape($this->input->post('4thm11'));
          $fiveth101=html_escape($this->input->post('5thm11'));
          $sixth101=html_escape($this->input->post('6thm11'));

            $kaphaArray1=array();
            foreach($onest101 as $key=>$value){
            $value1=$twond101[$key];
            $value2=$threerd101[$key];
            $value3=$fourth101[$key];
            $value4=$fiveth101[$key];
            $value5=$sixth101[$key];
            $kapha=array('value1'=>$value,'value2'=>$value1, 'value3'=>$value2, 'value4'=>$value3, 'value5'=>$value4, 'value6'=>$value5);
            if($kapha){
              $kaphaArray[]=array_merge($kaphaArray1,$kapha);
            }
                     }
             $params['kapha']=serialize($kaphaArray);

             $diabetes1text1=html_escape($this->input->post('diabetes1text'));
                 $diabetes1text2=html_escape($this->input->post('diabetes1text1'));

            $diabtArray1=array();
            foreach($diabetes1text1 as $key=>$value){
            $value1=$diabetes1text2[$key];
            $diabetes1text=array('value1'=>$value,'value2'=>$value1);
            if($diabetes1text){
            $diabtArray[]=array_merge($diabtArray1,$diabetes1text);
            }
            }
            $params['diabetes1text']=serialize($diabtArray);

            $htntext1=html_escape($this->input->post('htntext'));
            $htntext2=html_escape($this->input->post('htntext1'));

            $htnArray1=array();
            foreach($htntext1 as $key=>$value){
            $value1=$htntext2[$key];
            $htntext=array('value1'=>$value,'value2'=>$value1);
            if($htntext){
            $htnArray1[]=array_merge($htnArray1,$htntext);
            }
            }
            $params['htntext']=serialize($htnArray1);

            $cadtext1=html_escape($this->input->post('cadtext'));
                 $cadtext2=html_escape($this->input->post('cadtext1'));

            $cadArray1=array();
            foreach($diabetes1text1 as $key=>$value){
            $value1=$diabetes1text2[$key];
            $cadtext=array('value1'=>$value,'value2'=>$value1);
            if($cadtext){
            $cadArray[]=array_merge($cadArray1,$cadtext);
            }
            }
            $params['cadtext']=serialize($cadArray);


            $thyroidtext1=html_escape($this->input->post('thyroidtext'));
                $thyroidtext2=html_escape($this->input->post('thyroidtext1'));

            $thyroidArray1=array();
            foreach($thyroidtext1 as $key=>$value){
            $value1=$thyroidtext2[$key];
            $thyroidtext=array('value1'=>$value,'value2'=>$value1);
            if($thyroidtext){
            $thyroidArray[]=array_merge($thyroidArray1,$thyroidtext);
            }
            }
            $params['thyroidtext']=serialize($thyroidArray);

            $mentrualtext1=html_escape($this->input->post('mentrualtext'));
                $mentrualtext2=html_escape($this->input->post('mentrualtext1'));

            $mentrualArray1=array();
            foreach($mentrualtext1 as $key=>$value){
            $value1=$mentrualtext2[$key];
            $mentrualtext=array('value1'=>$value,'value2'=>$value1);
            if($mentrualtext){
            $mentrualArray[]=array_merge($mentrualArray1,$mentrualtext);
            }
            }
            $params['mentrualtext']=serialize($mentrualArray);

                $patientHistory=html_escape($this->input->post('patient_full_history'));
        $pathisArray1=array();
        foreach($patientHistory as $key=>$value){
         if(!empty($value)){
         $patient_full_history=array('value1'=>$value);
         $pathisArray[]=array_merge($pathisArray1,$patient_full_history);
         }
        }
        $params['patient_full_history']=serialize($pathisArray);

         $sergical=html_escape($this->input->post('sergical_procidure_history'));
          $segicalArray1=array();
        foreach($sergical as $key=>$value){
         if(!empty($value)){
         $sergical_procidure_history=array('value1'=>$value);
         $segicalArray[]=array_merge($segicalArray1,$sergical_procidure_history);
         }
        }
        $params['sergical_procidure_history']=serialize($segicalArray);

                $gyanaeHistory=html_escape($this->input->post('gyanae_history'));
        $gyanaeArray1=array();
        foreach($gyanaeHistory as $key=>$value){
         if(!empty($value)){
         $gyanae_history=array('value1'=>$value);
         $gyanaeArray[]=array_merge($gyanaeArray1,$gyanae_history);
         }
        }
        $params['gyanae_history']=serialize($gyanaeArray);


                 $update= $this->Appointment_model->update_patient_initial_assessment($id,$params);
                  $this->session->set_flashdata('success', 'Initial Assessment Detail updated successfully');
                  // print_r($update);
                  // die;
                  redirect('admin/appointment/history/'.$id);
              }else{
                  $data['_view'] = 'admin/appointment/initial_assessment_form';
                  $this->load->view('layouts/admin/body',$data);
              }
      }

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
			$data['patient'] = $this->Appointment_model->get_opd_patient_details($id);
			if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
				$params['uhid'] = $data['patient']['uhid'];
				$params['branch_id'] = $data['patient']['branch_id'];
				$params['status'] = 'pending';
				$params['patient_type'] = 'opd';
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
				  if($therapyID && $params['status']=='completed'){
					  $configArr = $this->Configuration_model->get_configuration();
                        if($configArr['sms']=='on'){
						  $getDetails=$this->Therapy_model->get_opd_pateint_therapy_for_feedback($id,$therapyID);
						  $thpID=base64_encode($therapyID);
						  $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$thpID;
						  $sender = 'HIIMSH';
						  $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
						  $patient_name=$getDetails['patient_name'];
						  $therapy_name=$getDetails['therapy_name'];
						  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
						  $message="Your $service_name therapy is completed. We value your feedback. Share: $shortLink Help: 9583995834 - Jeena Sikho HiiMS";
				          $mobile = $getDetails['contact_number'];
						  $tempId=1777178652905326620;
						 
						  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
						}
				    }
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
				$this->session->set_flashdata('success', 'therapy added to patient successfully');
                redirect('admin/appointment/panel_therapy/'.$id);
            }else{
                $data['_view'] = 'admin/appointment/panel_therapy';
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
				  $getDetails=$this->Therapy_model->get_opd_pateint_therapy_for_feedback($patient_id,$id);
				  $therapyID=base64_encode($id);
				  $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				  $sender = 'HIIMSH';
				  $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
				  $patient_name=$getDetails['patient_name'];
				  $therapy_name=$getDetails['therapy_name'];
				  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  $message="Your $service_name therapy is completed. We value your feedback. Share: $shortLink Help: 9583995834 - Jeena Sikho HiiMS";
				  $mobile = $getDetails['contact_number'];
				  $tempId=1777178652905326620;
				  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				 }
		    }
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('admin/appointment/panel_therapy/'.$patient_id);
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
					 $data['patient'] = $this->Appointment_model->get_opd_patient_details($data['therapy']['patient_id']);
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
			 redirect('admin/appointment/panel_therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'admin/appointment/panel_therapy_form';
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
		    $patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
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
          redirect('admin/appointment/panel_therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }


	  /**
     * print patient care bill
	 * @param $export_type - PDF type
     */
	function print_opd_patient_panel_care_bill($patient_id=-1){
	        $branchId=$this->session->userdata('login_branch');
         	$patientDiscount= $this->Discount_approval_model->get_opd_patient_product_service_discount($patient_id);
			$patientDetails=$this->Payment_model->get_opd_patient_payment_details($patient_id);
			$PatientTherapy = $this->Therapy_model->get_opd_patient_therapy($patient_id);
			$appointmentData = $this->Appointment_model->get_appointment($patient_id);
			$patientBranchID=$appointmentData['branch_id'];
			if(!empty($PatientTherapy)){
			 $invoice_date = html_escape($this->input->post('invoice_date'));
			 if(empty($invoice_date)){
             $invoice_date= date('Y-m-d');
			 }
            $totalServicesPrice=0;
			$totalQty=0;
			$orderArr1=array();
			foreach($PatientTherapy as $Service){
	         $serviceTotal=$Service['total']*$Service['therapy_price'];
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
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			$branchData=$this->Branch_model->get_branch($patientBranchID);
			$PatientPackage['PatientTherapy']=$PatientTherapy;
			$PatientPackage['patientDetails']=$patientDetails;
			$PatientPackage['patientDiscount']=$patientDiscount;
			$PatientPackage['branchData']=$branchData;
			$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();

		    $newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id']=$patientDetails['id'];
			$invoice['branch_id']=$branchData['id'];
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
			$invoiceID="JS/".date('Y').'/'.date('m').'/'.$newSerialNo;
			$invoice['created']=$invoice_date.' '.date('H:i:s');
		    $invoice['amount_with_tax']=$totalPayable;
			$invoice['amount_without_tax']=$totalPayable;
			$invoice['discount']=$totalDiscountPrice;
			$invoice['patient_type']='opd';
			$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($invoiceID){
		      if($totalDiscountPrice>0){
			    $pmParams=array('invoice_id'=>$invoiceID);
			    $this->Discount_approval_model->opd_service_discount_update($patient_id,$pmParams);
              }else{
			   $discountNotApproved = $this->Discount_approval_model->get_patient_pending_discount($patient_id,'service','opd');
			    if(!empty($discountNotApproved)){
			 	 $pmParams=array('invoice_id'=>$invoiceID,'status'=>'expired');
			  	 $this->Discount_approval_model->patient_pending_discount_update($patient_id,'service','opd',$pmParams);
			    }
			  }

			$PatientTotalTherapy = $this->Therapy_model->get_opd_patient_total_therapy($patient_id);
			  foreach($PatientTotalTherapy as $PTherapy){
				$therapyUpdate=array('pt_id'=>$PTherapy['id'],'patient_id'=>$PTherapy['patient_id'],'invoice_id'=>$invoiceID);
				$this->Therapy_model->update_opd_patient_threrapy_invoice($therapyUpdate);
			  }
			}
			redirect('admin/invoice/service_export/'.$invoiceID);
			}else{
            echo "No record found for invoice create";
			}

	}


  function medicine_precription_pad($patientId){
	    $patient_medicine = $this->Medicine_model->get_opd__medicine_list_patient_detail($patientId);
	    $PatientMedicineList = $this->Medicine_model->get_opd_patient_medicine_list($patientId);
	    ob_start();
		include(APPPATH.'views/admin/appointment/medicine_precription_pad.php');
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
   *  OPD patient patient_pdf_file Details
 * @param $id - primary key to get record
 *
   */
 function patient_pdf_file($id=-1){
    $data['id'] = $id;
    if(isset($id) && $id>0){
        $data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);
        $data['_view'] = 'admin/appointment/patient_pdf_file';
        $this->load->view('layouts/admin/body',$data);
    } else {
      $this->session->set_flashdata('error', 'Invalid ID');
      $data['_view'] = 'admin/appointment/patient_pdf_file';
      $this->load->view('layouts/admin/body',$data);
    }
  }


function upload_patient_pdf_file($id=-1) {
  $loginUserID=$this->session->userdata('id');
  $UserGroupID=$this->session->userdata('group_id');
  $branchId=$this->session->userdata('login_branch');
  //echo $id;
  $getAppointment = $this->Appointment_model->get_opd_patient_details($id);
  if($getAppointment['uhid'] == $this->input->post('patient_uhid')) {
    // print('<pre>');
    // print_r($getAppointment);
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
        $this->session->set_flashdata('error', 'In Valid file type. Valid are PDF');
        redirect('admin/appointment/patient_pdf_file/'.$id);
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
        $addPatientPdfFile = $this->Appointment_model->add_patient_pdf_file($params);
        $this->session->set_flashdata('success', 'Patient PDF File Added Successfully.');
        redirect('admin/appointment/patient_pdf_file/'.$id);
      } else {
        $this->session->set_flashdata('error', 'File is too Large');
        redirect('admin/appointment/patient_pdf_file/'.$id);
      }
    }
  }

}


function edit_patient_pdf_file($id=-1) {
  $data['id'] = $id;
  if(isset($id) && $id>0){
      $data['patient_pdf_file'] = $this->Appointment_model->edit_patient_pdf_file($id);
      $data['_view'] = 'admin/appointment/edit_patient_pdf_file';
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
    $patient_pdf_file = $this->Appointment_model->edit_patient_pdf_file($id);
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
            $this->session->set_flashdata('error', 'In Valid file type. Valid are PDF');
            redirect('admin/appointment/edit_patient_pdf_file/'.$id);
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
            redirect('admin/appointment/edit_patient_pdf_file/'.$id);
          }
        }
        $addPatientPdfFile = $this->Appointment_model->update_patient_pdf_file($id,$params);
        $oldFile = 'public/'.$patient_pdf_file['pdf_file'];
        unlink($oldFile);
        $this->session->set_flashdata('success', 'Patient PDF File Updated Successfully.');
        redirect('admin/appointment/edit_patient_pdf_file/'.$id);
      }
    }
  }

   /**
	 * List Page for appointment according to filter.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function dashboard_opd($param){
		//$data['appointment'] = $this->Appointment_model->get_filter_appointment($param);
		$branch_id = (int) $this->uri->segment(5);
		$data['branchId'] = $branch_id;
		$data['param'] = $param;
		$data['_view'] = 'admin/appointment/dashboard_opd_index';
        $this->load->view('layouts/admin/body',$data);
    }

	function all_opd_patient_datatable($type){
		$branch_id = $this->uri->segment(5);
       // $branch_id  =   $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		if($branch_id == 0){
			$columns    =   [
							0=>"id",
							1=>"branch_name",
							2=>"uhid",
							3=>"patient",
							4=>"token",
							5=>"doctor_name",
							6=>"date_app",
							7=>"time_slot",
							8=>"gender",
							9=>"age",
							10=>"contact_number",
							11=>"patient_type",
							12=>"city",
							13=>"state",
							14=>"created_at",
						];
		}else{
			$columns    = [
							0=>"id",
							1=>"uhid",
							2=>"patient",
							3=>"token",
							4=>"doctor_name",
							5=>"date_app",
							6=>"time_slot",
							7=>"gender",
							8=>"age",
							9=>"contact_number",
							10=>"patient_type",
							11=>"city",
							12=>"state",
							13=>"created_at"
						  ];
			}
    
     $all_opd_patient 	=  $this->Appointment_model->get_all_opd_patient_datatable($branch_id, $type,$_REQUEST, $columns);
	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_opd_patient['result'] ){

            foreach ($all_opd_patient['result'] as $key => $value) {
				$i++;
               
                $nestedData['id']               =   $i;
				if($branch_id == 0){
                	$nestedData['branch_name']       =   $value['branch_name'] ? $value['branch_name']:'';
				}
				$contact_number                  =   "XXXXX".substr($value['contact_number'], 5, 12);
				$date_app                        =   date("d-m-Y", strtotime($value['date_app']));
				$nestedData['uhid']              =   $value['uhid']?$value['uhid']:'';
                $nestedData['patient']           =   $value['patient']?$value['patient']:'';
				$nestedData['token']             =   $value['token']?$value['token']:'';
                $nestedData['doctor_name']       =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['date_app']          =   $date_app?$date_app:'';
                $nestedData['time_slot']     	 =   $value['time_slot']?$value['time_slot']:'';
				$nestedData['gender']            =   $value['gender']?$value['gender']:'';
                $nestedData['age']               =   $value['age']?$value['age']:'';
                $nestedData['contact_number']    =   $contact_number?$contact_number:'';
				$nestedData['patient_type']      =   $value['patient_type']?$value['patient_type']:'';
				$nestedData['city']              =   $value['city']?$value['city']:'';
				$nestedData['state']             =   $value['state']?$value['state']:'';
				$nestedData['created_at']        =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $data[]                          =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_opd_patient['totalRecord'],
            "recordsFiltered" => $all_opd_patient['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }

}
//End of Appointment controller
