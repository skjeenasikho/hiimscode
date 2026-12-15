<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Appointment extends CI_Controller{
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
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
		$this->load->model(['Branch_model', 'Razarpay_pos_machine_model','ICICI_pos_model']);	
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
		$this->load->model('Userlead_model');
        $this->load->model('Configuration_model');	
		$this->load->model('Diagnosis_model');
		$this->load->model("Wallet_model");
		$this->load->model("My_Model");
		if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
	
    function index(){  
	    $data['appointment'] = $this->Appointment_model->get_panel_appointment_list();
	    $data['_view'] = 'clinic/appointment/index';
        $this->load->view('layouts/clinic/body',$data);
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
			 'remark' => html_escape($this->input->post('remark')),
			 'status' => html_escape($this->input->post('status')),			 
		);
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['appointment'] = $this->Appointment_model->get_appointment($id);
            if(isset($_POST) && count($_POST) > 0){ 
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
                redirect('clinic/appointment/save/'.$id);
            }else{
                $data['_view'] = 'clinic/appointment/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                //$appointment_id = $this->Appointment_model->add_appointment($params);
                redirect('clinic/appointment/index');
            }else{  
			    $data['appointment'] = $this->Appointment_model->get_appointment(0);
                $data['_view'] = 'clinic/appointment/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	 /**
     * Save patient details
	 *@param $id - primary key to update
	 *
     */
    function patient_save($id=-1){   	
		$params = array(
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
				$patient_type = html_escape($this->input->post('patient_type'));
				if(!empty($patient_type)){
				 $params['patient_type']=$patient_type;	
				}
				//upload patient document end
                $this->Registration_model->update_registration($appointment['patient_id'],$params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
                redirect('clinic/appointment/save/'.$id);
            }else{
                $data['_view'] = 'clinic/appointment/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                //$appointment_id = $this->Appointment_model->add_appointment($params);
                redirect('clinic/appointment/index');
            }else{  
			    $data['appointment'] = $this->Appointment_model->get_appointment(0);
                $data['_view'] = 'clinic/appointment/form';
                $this->load->view('layouts/clinic/body',$data);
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
        $data['_view'] = 'clinic/appointment/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
/**
     * Details appointment page 2
	 * @param $id - primary key to get record
	 *
     */
	function detail2($id){
        $data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/appointment/detail2';
        $this->load->view('layouts/clinic/body',$data);
	}
	/**
     * Search appointment
	 * @param $start - Starting of appointment table's index to get query
     */
	function search(){		
		if($this->input->post()){
		   	$branchId=$this->session->userdata('login_branch');	
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
			$patient_type =$this->input->post('panel_id');
		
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
			
		$this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status');
        $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT'); 	
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT'); 
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT'); 	
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=appointment.id', 'LEFT');	
		$this->db->where('appointment.status', 'active');
		if(!empty($branchId)){
         $this->db->where('appointment.branch_id', $this->input->post('branch_id'));		
	    }
	    if(in_array($branchId,PanelPatientFilter)){
		 $this->db->where('appointment.patient_panel !=','NORMAL');
		}
		if(!empty($doctor_id)){
         $this->db->where('appointment.doctor_id', $this->input->post('doctor_id'));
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
		if(!empty($patient_type)){
			$this->db->where('registration.patient_type', $patient_type);	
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
		$data['_view'] = 'clinic/appointment/index';
        $this->load->view('layouts/clinic/body',$data);
	}

	function initial_assessment_form($id=-1){

		if( !isset($_GET['iaf']) || empty($_GET['iaf']) ){
			redirect('/');
    	}
    	if(!$uhid = decrypt($_GET['iaf']) ){
    		redirect('/');
    	}
    
    	$loginUserID=$this->session->userdata('id');
    	$data['id'] = $id;
    	$data['panchKarma'] = My_Model::findWhere('services', ['branch_id' => $this->session->userdata('login_branch'),
    												'sub_category =' => 'Panchakarma'	], true,'', ['name', 'asc']);
    
    	$medicine = My_Model::findWhere('medicine', ['branch_id' => $this->session->userdata('login_branch'),
    											'is_active' => 'Y',
    											'remaining_quantity >' => 0 
    										], true,'', ['name', 'asc']);
    
    	$data['medicine'] = [];
    	if( $medicine){
    		foreach($medicine as $key => $value){
    			$data['medicine'][str_replace(' ','_',ucfirst($value->category))][] = $value;
    		}
    	}
    
    	$data['diagnosis'] = My_Model::findWhere('diagnosis', ['parent_id' => 0]);
    
    	$data['details'] = $this->Appointment_model->get_patientcghs_details($id);
    	
    
    	$therapists = $this->db->select('id, group_id, name')
    								->where('branch_id', $this->session->userdata('login_branch'))
    								->group_start()
    								->where('group_id',20)->or_where('group_id',9)
    								->group_end()
    								->get('users')->result();
    
    	$data['threapistId'] = "";
    	// if( $therapists ){
    	// 	foreach($therapists as $key => $value){
    	// 		if($value->group_id == 20 ){
    	// 			$data['threapistId'] = $value->id."__".$value->name;
    	// 			goto end;
    	// 		}
    	// 	}
    	// }
    	// end:
    
    	$data['initialAllRecords'] = My_Model::findWhere('patient_initial_assessment',['uhid' => $uhid]);
    	$data['initialPatientRecord'] = My_Model::findWhere('patient_initial_assessment',['patient_id' => $id],false);
		$data['_view'] = 'clinic/appointment/initial_assessment_form';
		$this->load->view('layouts/clinic/body',$data);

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
			include(APPPATH.'views/clinic/appointment/print_template.php');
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
	function medicine($id = -1) {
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
						$params['price_without_gst'] = $medicine['price'] - $medAmountGST;
						$params['total_with_gst'] = $medAmount;
						$params['total_without_gst'] = $medAmount - $GSTTotalPrice;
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
							$dataStock = array("medicine_id"=>$medicineID,"qty"=>$medicineQty[$medicineID],'type'=>'booked');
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
					redirect('clinic/appointment/medicine/' . $id);  
				}

				$this->session->set_flashdata('success', 'Medicine Added to OPD Patient successfully');
                redirect('clinic/appointment/medicine/' . $id);
            }else{
				$data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["appointment"]['uhid']); 
				
				$UserGroupID				= $this->session->userdata('group_id');
				$branch_id					= $this->session->userdata('login_branch');
				$user_id        		    = $this->session->userdata('id');
				$last_payment  				= $this->Razarpay_pos_machine_model->get_last_payment($id, $branch_id);
				$payment_type 				= $last_payment->payment_type ? $last_payment->payment_type : 'medicine_order_fee';
				$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
				$data['type']				= 'opd';
				$data['machine_history']   = $this->Razarpay_pos_machine_model->getpayment_logs($id, $branch_id, $payment_type);
				
				if( $data['machine_history'] ){
					$p2pRequestId    				= $data['machine_history']->p2pRequestId;
					$data['payment_receipt']		= $this->Appointment_model->getPaymentReceipt($branch_id, $p2pRequestId);
				}
			    $data['_view'] = 'clinic/appointment/medicine';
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
					 $data['patient'] = $this->Appointment_model->get_appointment($data['medicine']['patient_id']);
					 $todayDate=date('Y-m-d h:i:s');
					 $patientId=$data['patient']['id'];
					 $branchId=$data['patient']['branch_id'];
					 $oldMedicineID=$data['medicine']['medicine_id'];
					 $oldMedicineType=$data['medicine']['medicine_type'];
					 $newMedicineID=$params['medicine_id'];
					 $newMedicineType=$params['medicine_type'];
					 $uhid=$data['patient']['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Medicine with Medicine id:-<b>{$oldMedicineID}</b> new Medicine id:-<b>{$newMedicineID}</b>, Medicine Type:-<b>{$oldMedicineType}</b> new Medicine Type:-<b>{$newMedicineType}</b> for patient id:-{$patientId} on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Medicine Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end
					 
					}
				}
			 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
			 redirect('clinic/appointment/medicine/'.$data['medicine']['patient_id']);
		   }else{
             $data['_view'] = 'clinic/appointment/medicine_form';
             $this->load->view('layouts/clinic/body',$data);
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
		$last_url = base_url('clinic/appointment/medicine/' . $medicine['patient_id']);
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
			$data['appointment'] = $this->Appointment_model->get_opd_patient_details($id);	
		    //$this->session->set_userdata('previous_url', current_url());			
		    if(isset($_POST) && count($_POST) > 0){ 
			   $reportDetail=$this->Diagnosis_model->get_medical_report_category_byid($params['report_category_id']);
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['report_name'] = $reportDetail['category'];
				$params ['patient_uhid'] = $data['appointment']['uhid'];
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
                redirect('clinic/appointment/report/'.$id);
            }else{
			    $data['_view'] = 'clinic/appointment/report';
                $this->load->view('layouts/clinic/body',$data);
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
			$data["walletPackage"] = $this->Wallet_model->getOnlyPackage($data["appointment"]['uhid']);
		/*	var_dump($data["walletPackage"]);*/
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
                redirect('clinic/appointment/bill/'.$id);
            }else{
				//$data["addedPackage"]  = $this->Wallet_model->patientAddedPackage($data["appointment"]['uhid']);
				//$selectedPack = (count($data["addedPackage"]) == 1)? $data["addedPackage"][0]: $_GET['selectedPack'];
				$data["walletPackage"] = $this->Wallet_model->getOnlyPackages($data["appointment"]['uhid']); 
				$UserGroupID				= $this->session->userdata('group_id');
				$branch_id					= $this->session->userdata('login_branch');
				$user_id        		    = $this->session->userdata('id');
				$data['machine_count'] 		= $this->Razarpay_pos_machine_model->get_mechine_count_by_branch($branch_id,$UserGroupID,$user_id);
				
				$data['type']				= 'opd';
				$data['payment_type']		= "service_order_fee";
				// ICICI 
				$data['ic_machine_count']   = $this->ICICI_pos_model->get_machine_count_by_branch($branch_id,$UserGroupID,$user_id);

			    $data['_view'] = 'clinic/appointment/bill';
                $this->load->view('layouts/clinic/body',$data);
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
                redirect('clinic/appointment/history/'.$id);
            }else{ 
			    $data['_view'] = 'clinic/appointment/history';
                $this->load->view('layouts/clinic/body',$data);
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
	  $dataStock=array("medicine_id"=>$patientMedicineDetail['medicine_id'],'type'=>'booked');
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
	 redirect('clinic/appointment/medicine/'.$patientMedicineDetail['patient_id']);		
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
	        redirect('clinic/patient/medicine/'.$patient_id); 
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
	    redirect('clinic/appointment/medicine/'.$patient_id);		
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
	 redirect('clinic/appointment/medicine/'.$patient_id);		
	}
	
	function add_patient_discount(){  
	  $patient_id = html_escape($this->input->post('patient_discount_id'));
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
		redirect('clinic/appointment/bill/'.$patient_id);
	  }else{
		$this->session->set_flashdata('error', 'Discount already added to patient');
		redirect('clinic/appointment/bill/'.$patient_id);	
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
			include(APPPATH.'views/clinic/appointment/print_patient_payment.php');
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
	function print_patient_product_bill($patient_id=-1){ 

		try {

			$this->db->trans_begin();

			/* check Wallet remaning from server */
			__checkWalletExist($_POST);
			__checkArogyaExist($_POST);

			$payment_mode    = $_POST['payment']['payment_mode'][0]??'';
			$payment_method  = get_payment_method($_POST['payment']); 
			$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
			$transation_date = $_POST['payment']['transaction_date'][0]??'';
			$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
			$order_date      = $_POST['payment']['order_date'][0]??'';
			$expiry_date     = $_POST['expiry_date'];
			$batch_no        = $_POST['batch_no'];
			
			$_POST['isNonMedicine'] = $_POST['isNonMedicine']??0;

			$order_date 	 = empty($order_date)?date('Y-m-d'):date('Y-m-d', strtotime($order_date)). " " . date('H:i:s');
			$transation_date = !empty($transation_date)?date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s'):date('Y-m-d H:i:s');

			$branchId		 = $this->session->userdata('login_branch');
			$loginUserID	 = $this->session->userdata('id');
			$UserGroupID	 = $this->session->userdata('group_id');
			//$PatientMedicine = $this->Medicine_model->get_opd_patient_detail_with_medicine_list($patient_id);
			$PatientMedicine = $this->Medicine_model->get_patient_detail_with_medicine_list($patient_id, $_POST['isNonMedicine']);

			if(empty($PatientMedicine)) {
				$this->db->trans_rollback();
				_setAlert('error', 'No record found for invoice create.', 1);
				// die('invoice already added');
			}

			$appointmentData = $this->Appointment_model->get_appointment($patient_id);
			$patientBranchID = $appointmentData['branch_id'];
			$patientDiscount = $this->Discount_approval_model->get_opd_patient_product_discount($patient_id); 
			$patientDetails  = $this->Payment_model->get_opd_patient_payment_details($patient_id);			
			$branchDetail    = $this->Branch_model->get_branch($patientBranchID);
		
			if($branchDetail['status']=='inactive' || empty($branchDetail['branch_id']) || empty($branchDetail['branch_user']) || empty($branchDetail['user_password'])){
				_setAlert('error', 'User Branch API Details not added properly', 1);
			}

			$PatientProduct['PatientMedicine'] = $PatientMedicine;
			$PatientProduct['patientDetails']  = $patientDetails;
			$PatientProduct['patientDiscount'] = $patientDiscount;

			$totalQty = $totalTax = $totalWithoutGST = $totalWithGST = 0;
			$orderArr1 = array();
			foreach($PatientMedicine as $PtMedicine) {
				if($PtMedicine['barcode_applicable'] == 'Y') {
					$barcodeDetail=$this->Patient_model->get_barcode_detail_by_patient_med_id($PtMedicine['id']);
					foreach($barcodeDetail as $barcode) {
						$orderArr2=array('producT_ID' => $PtMedicine['product_id'], 'quantity' => 1, 'barcode' => $barcode['barcode']);
						$orderArray[]=array_merge($orderArr1, $orderArr2);
					}				
				}else{
					$orderArr2 = array('producT_ID' => $PtMedicine['product_id'], 'quantity' => $PtMedicine['qty'], 'barcode' => ''); 
					$orderArray[] = array_merge($orderArr1, $orderArr2);
				}
			
				if($PtMedicine['medicine_type'] == 'free') {
					$withGSTotal=0;
				} else {
					$withGSTotal=$PtMedicine['total_with_gst']- $disAmount;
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

			customLogFile(['branch_id' => getBranch(), 'patient_id' => $patient_id, 'patientDiscount' => $patientDiscount ], 'logs/discountCheck');
			
			if($patientDiscount['discount_percentage'] > 0) {
				$disPercentage = $patientDiscount['discount_percentage'];
				$disAmount = $totalWithGST * ($patientDiscount['discount_percentage'] / 100);
			}elseif($patientDiscount['discount_fixed'] > 0) {
				$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalWithGST;
				$disAmount = $patientDiscount['discount_fixed'];
			}else{
				$disAmount = 0;
			} 

			customLogFile(['branch_id' => getBranch(), 'patient_id' => $patient_id, 'discount' => $disAmount ], 'logs/discountCheck');

			$voucherMedicine = medicineVoucher($_POST['voucherDetails'], $totalWithGST, $disAmount, $PatientMedicine);
			if($voucherMedicine){
				extract($voucherMedicine);
			}
			
			$walletDiscount = discountCalculation($_POST['walletHistory'], $totalWithGST, $disAmount);
			if( $walletDiscount ){
				extract($walletDiscount);
			}

			if($jsPoint = jsPointDiscount($_POST, $totalWithGST, $patientDetails )){
				extract($jsPoint);
			}
			
			$totalWithGST = $this->Order_model->number_decimal_format($totalWithGST);
			$totalTax = $this->Order_model->number_decimal_format($totalTax);			
			$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
			$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id'] = $patientDetails['id'];
			$invoice['branch_id'] = $patientBranchID;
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
			//$invoiceData = array('invoice_id'=>$newSerialNo);
			//$this->session->set_userdata($invoiceData);  
			//echo "<pre>";
			//print_r($PatientProduct);
			//die;
			//$PatientExtraTherapy = $this->Therapy_model->get_patient_extra_therapy($patient_id); 
			// get the HTML
			$invoiceID = $newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($newInvoiceID > 0) {
				$pmParams=array('invoice_id' => $newInvoiceID);
				$this->Discount_approval_model->product_discount_update($patient_id, $pmParams);	
				
				$patientData = $this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
				$branchDetail = $this->Branch_model->get_branch($patientBranchID);
				$orderPrice = $totalWithGST - $disAmount;
				
				$kansoftBranchId = $branchDetail['branch_id'];			
				$order = array();
				$order['branch_id'] = $branchDetail['id'];
				$order['patient_uhid'] = $patientData['uhid'];
				$order['contact_no'] = $patientData['contact_number'];
				$order['customer_name'] = $patientData['patient'];
				$order['email_address'] = $patientData['email_address'];
				$order['address'] = $patientData['address'];
				$order['dob'] = $patientData['dob'];
				$order['state'] = $patientData['state'];
				$order['district'] = $patientData['city'];
				$order['tehsil'] = $patientData['tehsil'];
				$order['area'] = $patientData['area'];
				$order['pin_code'] = $patientData['pin_code'];	
				$order['area_id'] = $patientData['area_id'];
				$order['gender'] = $patientData['gender'];
				$order['age'] = $patientData['age'];		
				$order['discount'] = $disAmount;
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
				$order['patient_type'] = $patientData['patient_type'];
				$order['doctor_id'] = $appointmentData['doctor_id'];
				$order['added_by'] = $loginUserID;
				$order['group_id'] = $UserGroupID;	
				$order['created_at'] = $order_date.' '.date('H:i:s');
				$order['patient_admit_type'] = 'opd';	
				$order['doctorPitch'] = $_POST['doctorPitch'];
				$order['remark'] = $payment_remark;
				$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;
				if(isset($_POST['payment'])) {
					$order['payment'] = json_encode($_POST['payment']);
				}

				$payment_payload = $this->input->post('payment_payload');
				if(!empty($payment_payload)) {
					$order['razarpay_payment_payload'] = $payment_payload;
				}

				$icici_payment_payload = $this->input->post('icici_payment_payload');
				if(!empty($icici_payment_payload)) {
					$order['icici_payment_payload'] = $icici_payment_payload;
				}

				//print_r($order); die;
				$orderParams = $order;
				customLogFile(['branch_id' => getBranch(), 'patient_id' => $patient_id, 'discount' => $disAmount, 'orderParams' => $orderParams ], 'logs/discountCheck');
				$orderId = $this->Order_model->add_retail_order($order);
				if($orderId > 0) {
					//$PatientPayment=array('uhid'=>$patientData['uhid'],'patient_id'=>$patient_id,'title'=>'Product Bill Payment','price'=>$orderPrice,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>$patientDetails['type'],'remark'=>$payment_remark);
					//$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
					if (in_array('PayU', $_POST['payment']['payment_method'])) { // split
						$this->load->model('Invoice_payu_payment_logs_model');
						$this->Invoice_payu_payment_logs_model->attach_order_id(
							$patientDetails['uhid'],
							$patientDetails['id'],
							$_POST['reference_type'],
							$orderId
						);
					}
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
			
					$invParams = array('order_id' => $orderId);
					$this->Patient_invoices_model->update_invoice($newInvoiceID, $invParams);

					$orderProductArr = array();
					foreach($PatientMedicine as $order){
						$ordParam = array('patient_id' => $patient_id, 'product_id' => $order['product_id'], 'invoice_id' => $newInvoiceID, 'order_id' => $orderId);
						$this->Medicine_model->update_pateitn_medicine_order($ordParam);	
					
						if($order['barcode_applicable'] == 'Y') {
							$barcodeDetail = $this->Patient_model->get_barcode_detail_by_patient_med_id($order['id']);
							foreach($barcodeDetail as $barcode) {
								$discount = ($order['price_with_gst'] * $disPercentage) / 100;
								$totalPrice = $order['price_with_gst'] - $discount;
								if($order['medicine_type'] == 'free') {
									$productDiscount = $order['price_with_gst'];
									$ProductPrice = 0;
								}else{
									$productDiscount = $discount;
									$ProductPrice = $totalPrice;
								}
								$totalGST=  number_format($order['price_with_gst'] - ($order['price_with_gst'] * (100 / (100 + $order['gst_rate']))), 2); 
								$medicineId = $order['medicine_id'];

								// Default values if not provided
								$expiry = isset($expiry_date[$medicineId][0]) ? $expiry_date[$medicineId][0] : '';
								$batch = isset($batch_no[$medicineId][0]) ? $batch_no[$medicineId][0] : '';
			
								if (empty($expiry) || $expiry == '30-11--0001') {
									$expiry = null; // Save as NULL
								} 
								$orderProductArr2 = array('order_id' => $orderId, 'product_id' => $order['product_id'], 'medicine_id' => $order['medicine_id'], 'medicine_name' => $order['medicine_name'], 'quantity' => 1, 'barcode' => $barcode['barcode'], 'unit_price' => $order['price_with_gst'], 'price' => $order['price_with_gst'], 'discount' => $productDiscount, 'final_price' => $ProductPrice, 'prodcode' => $order['prodcode'], 'hsn_code' => $order['hsn_code'], 'gst_rate' => $order['gst_rate'], 's_tax' => $order['gst_rate'] / 2, 'c_tax' => $order['gst_rate'] / 2, 'gst_price' => $totalGST, 'expiry_date' => $expiry, 'batch_no' => $batch);
								$productArray[] = array_merge($orderProductArr, $orderProductArr2);
							}				
						}else{
							for($i=1; $i<=$order['qty']; $i++){
								$discount = ($order['price_with_gst'] * $disPercentage) / 100;
								$totalPrice = $order['price_with_gst'] - $discount;
								if($order['medicine_type'] == 'free') {
									$productDiscount = $order['price_with_gst'];
									$ProductPrice = 0;
								}else{
									$productDiscount = $discount;
									$ProductPrice = $totalPrice;
								}
								$totalGST= number_format($order['price_with_gst'] - ($order['price_with_gst'] * (100 / (100 + $order['gst_rate']))), 2); 
								$medicineId = $order['medicine_id'];

								// Default values if not provided
								$expiry = isset($expiry_date[$medicineId][0]) ? $expiry_date[$medicineId][0] : '';
								$batch = isset($batch_no[$medicineId][0]) ? $batch_no[$medicineId][0] : '';
								if (empty($expiry) || $expiry == '30-11--0001') {
									$expiry = null; // Save as NULL
								}
								$orderProductArr2 = array('order_id' => $orderId, 'product_id' => $order['product_id'], 'medicine_id' => $order['medicine_id'], 'medicine_name' => $order['medicine_name'], 'quantity' => 1, 'barcode' => '', 'unit_price' => $order['price_with_gst'], 'price' => $order['price_with_gst'], 'discount' => $productDiscount, 'final_price' => $ProductPrice, 'prodcode' => $order['prodcode'], 'hsn_code' => $order['hsn_code'], 'gst_rate' => $order['gst_rate'], 's_tax' => $order['gst_rate'] / 2, 'c_tax' => $order['gst_rate'] / 2, 'gst_price' => $totalGST, 'expiry_date' => $expiry, 'batch_no' => $batch); 
								$productArray[] = array_merge($orderProductArr, $orderProductArr2);
							}
						}
					
					}

					if(count($productArray) > 0) {
						$this->Order_model->add_order_product($productArray);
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
						"Contact_No" => $patientData['contact_number'],		
						"PatientId" => $patientData['uhid'],
						"Customer_FName" => $patientData['patient'],
						"Address" => $patientData['address'],
						"AREA_ID" => $patientData['area_id'],
						"Gender" => $patientData['gender'] == "Male" ? 'M' : 'F',			
						"DISCOUNT" => (!empty($disAmount))?number_format($disAmount, 2, '.', ''):0, 
						"DELIVERY_CHARGES" => 0.0,			
						"ORDER_PRICE" => number_format($orderPrice, 2, '.', ''),
						"ORDER_DATE" => $order_date,
						"Warehouse_id" => $kansoftBranchId,
						"patientType"=>'O',
						"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $orderPrice)),
						"orderProducts" => $orderArray,			   
					);

					if(WAREHOUSE == 1) {		
						$getRetail = $this->Kansoft_api_model->pushretailorder($pushOrder);	
					}else{
						$getRetail = $this->Warehouse_api_model->pushretailorder($pushOrder);
					}

					//print_r($getRetail);
					$pushOrderData = json_encode($pushOrder);			
					if($getRetail->status == 1) {
						$retailOrderStatus = array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>'delivered');

						$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);

						$this->netsuiteservice->invoiceCreation(['order' => array_merge($orderParams, ['order_id' => $orderId ]), 
												'PatientService' => $productArray, 'invoice' => $invoice, 'slug' => 'products', 'sync' => 1, 'netsuiteLogId' => $netSuiteLogId ] );
					}else{
						$retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
						$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus); 
					}
					
					__payByWallet(array_merge($_POST, [
						"order_id" => $orderId,
						"invoice_id" => $newInvoiceID,
						"patient_uhid" => $patientDetails["uhid"]
					]));
					

					if($_POST['arogyaToken']) {
						__arogyaCoinsTxn(array_merge($_POST, [
							"order_id" => $orderId,
							"patient_uhid" => $patientDetails["uhid"],
							'slug_type'    => 'product',
							'totalAmount'  => $orderPrice
						]));
					}

					__voucherUsage(array_merge($_POST, [
							"order_id" => $orderId,
							"invoice_id" => $newInvoiceID,
							"patient_uhid" => $patientDetails["uhid"]
					]));

					if($patientDetails['branch_sms'] != 'off') {
						//Patient invoice msm with pdf link Start	 
						$orderid=base64_encode($orderId);
						$invoiceLink=APIBASEPATH.'order/invoice/'.$orderid;
						$sender = 'SHUDHI';
						$shortLink=$this->shorturl->generateShortUrl($invoiceLink,$sender);
						$ORDERPRICE = number_format($orderPrice, 2, '.', '');
						//$message="Your invoice for treatment at Shuddhi HIIMS hospital is ready & the amount is $ORDERPRICE. You can view it here $shortLink Thanks Team Shuddhi HIIMS";
						$message="Your treatment invoice has been generated. Amount payable: $ORDERPRICE Access your invoice: $shortLink Jeena Sikho HiiMS";
					    $mobile = $patientData['contact_number'];
						//$tempId=1007155792736449505;
						$tempId=1777178652279759094;
						@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
						// Patient invoice sms end
					}
					redirect('clinic/orders/invoice/'.$orderId); 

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
	

    function payByWallet($POST)
    {   

        $remaningAmount = $this->Wallet_model->patientWalletDetails(
            $POST["patient_wallet_id"],
            ["remaning_amount"]
        );

        $insertWalletHistory = [
            "user_id" => $this->session->userdata("id"),
            "patient_wallet_id" => $POST["patient_wallet_id"],
            "patient_id" => $POST["patient_uhid"],
            "order_id" => $POST["order_id"],
            "invoice_id" => $POST["invoice_id"],
            "before_discount_ammount" => $POST["recieved_amount"],
            "after_discount_amount" => $POST["wallet_dis_amount"],
        ];

        $deducteAmount = 0;
        $status = 0;
        if ($remaningAmount->remaning_amount < $POST["wallet_dis_amount"]) {
            $insertWalletHistory = $insertWalletHistory + [
                "full_deduction" => 0,
                "outstandingMethod" => $POST['payment_method']??'',
                "outstandingAmount" => $POST['wallet_outstanding']??'',

            ];
        } else {
            $deducteAmount = $remaningAmount->remaning_amount - $POST["wallet_dis_amount"];
            $status = 1;
        }

        $this->Wallet_model->insertPatientWalletInvoice($insertWalletHistory);
        $this->Wallet_model->updateWalletAmount(
            $POST["patient_wallet_id"],
            $deducteAmount, $status
        );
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
	     	$appointment = $this->Appointment_model->get_appointment($patient_id);
			$patientBranchID=$appointment['branch_id'];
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
			$order['doctor_id']=$appointment['doctor_id'];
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
				"patientType"=>'O',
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
                 redirect('clinic/appointment/medicine/'.$patient_id); 				
				//print_r($retailOrderStatus);
				//echo json_encode($pushOrder);
				//die;
			    	
			}
		}	
					   
	}
	
	
	function patient_shifted(){
        $appyID=html_escape($this->input->post('patient_shift_id'));
		$doctorID=html_escape($this->input->post('shift_doctor_id'));
		$patientShiftedTo=html_escape($this->input->post('patient_shifted_to'));
		$shiftedRemark=html_escape($this->input->post('shifted_remark'));
		$appointment = $this->Appointment_model->get_appointment($appyID);
		$loginUserID=$this->session->userdata('id');
		$UserGroupID=$this->session->userdata('group_id');
		$params = array(
			 'branch_id' => $appointment['branch_id'],
			 'patient_id' => $appointment['patient_id'],
			 'doctor_id' => $doctorID,
			 'diagnosis' => $appointment['diagnosis'],
			 'type' => $patientShiftedTo,
			 'patient_opd_id' => $appointment['id'],
			 'added_by' => $loginUserID, 
			 'group_id' => $UserGroupID,
			 'uhid' => $appointment['uhid'],
			 'remark' => $shiftedRemark,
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
					     //whats app messages to admit patient
					   if(!empty($registerPatient['whatsapp_no'])){
					    $whatsapp_no=$registerPatient['whatsapp_no'];
					    $whtParamss=array("type" =>"template", "to"=>array($whatsapp_no), "content"=>array("template_name"=>"shuddhi_hiims", "language"=>"hi", "tt1" =>"PID"));
	                    @$this->whatsappmessages->SendWhatsAppMessageWithImage($whtParamss);
					   }   
					 //Admin logs start
					 $todayDate=date('Y-m-d h:i:s');
					 $opdId=$appointment['id'];
					 $patientName=$registerPatient['patient'];
					 $branchId=$appointment['branch_id'];
					 $uhid = $appointment['uhid'];
					 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Shifted OPD Patient id:-{$opdId} and patient name:-<b>{$patientName}</b> to {$patientShiftedTo} with ID:-{$patientID} on Date:- {$todayDate}";
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>"OPD Patient Shifted to {$patientShiftedTo}",'notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					 //admin logs end
						 if($patientShiftedTo=='ipd'){ 
						    //sms Start ere 
						     $configArr = $this->Configuration_model->get_configuration();
                             if($configArr['sms']=='on'){	
							    $patient_ID=base64_encode($patientID); 	
								$consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patient_ID;
								$sender = 'HIIMSH';
								$shortLink=$this->shorturl->generateShortUrl($consentLink,$sender);	
								$patientName=$registerPatient['patient'];
								$patientUHID=$registerPatient['udih'];
								//$message="Dear $patientName your registration has been done, unique UHID number is $patientUHID. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
								$message="Welcome! Your registration completed and patient UHID is $patientUHID Confirm your consent: $shortLink Jeena Sikho HiiMS";
								$mobile = $registerPatient['contact_number'];
								$tempId=1777178652355315190;
								$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender); 	
							 }		
                            //sms End 							 
						  $this->session->set_flashdata('success', "OPD Patient shifted! please fill IPD Details");
						  redirect('clinic/patient/ipd_Shift_process/'.$patientID);
						 }else{
						  $this->session->set_flashdata('success', "OPD Patient shifted successfully!");
						  redirect('clinic/patient/daycare');	 
						 }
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
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function dashboard($param){   
	    $data['appointment'] = $this->Appointment_model->get_filter_appointment($param);
	    $data['_view'] = 'clinic/appointment/dashboard_index';
        $this->load->view('layouts/clinic/body',$data);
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
                redirect('clinic/appointment/therapy/'.$id);
            }else{
                $data['_view'] = 'clinic/appointment/therapy';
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
			redirect('clinic/appointment/therapy/'.$patient_id);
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
			 redirect('clinic/appointment/therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'clinic/appointment/therapy_form';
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
          redirect('clinic/appointment/therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }
	
  /**
     *  patient All Therapy update by clinic admin
   * @param $id - primary key to get record
   *
     */
  function all_therapy_update_by_clinic_admin(){
    $patient_id=html_escape($this->input->post('patient_id'));
    $id=html_escape($this->input->post('cpmpleted_therapy_id'));
    $patientType = html_escape($this->input->post('patient_type'));
    $getBillPageUrl = html_escape($this->input->post('bill_page_url'));
    if($patientType == "NORMAL") {
        $params = array(
           'status' => html_escape($this->input->post('status')),
           'therapist_remark' => html_escape($this->input->post('therapist_remark')),
           'service_date' => html_escape($this->input->post('therapy_date')),
        );
    } else {
        $params = array(
           'status' => html_escape($this->input->post('status')),
           'therapist_remark' => html_escape($this->input->post('therapist_remark')),
           'therapy_date' => html_escape($this->input->post('therapy_date')),
        );
    }
    if(isset($_POST) && count($_POST) > 0){
        $therapyID = explode(',',$id);
        foreach($therapyID as $key => $value) {
          $getID = $value;
          if($patientType == "NORMAL") {
            $updStatus = $this->Patient_model->update_all_patient_service($value,$params);
          } else {
			$geTherapy=$this->Therapy_model->get_patient_therapy_byid($value);
			if(empty($geTherapy['therapy_date']) || $geTherapy['therapy_date'] == '1970-01-01 00:00:00') {
				$params['therapy_completed_date'] = html_escape($this->input->post('therapy_date'));
				}
            $updStatus = $this->Patient_model->update_all_patient_therapy($value,$params);
          }
        }

      $this->session->set_flashdata('success', 'Patient therapy updated successfully');
	  _setAlert('success_flash', 'Patient therapy updated successfully', 1);
      // redirect('clinic/appointment/therapy/'.$patient_id);
    }

  }	
		 /**
     * print patient care bill
	 * @param $export_type - PDF type 
     */
function print_opd_patient_care_bill($patient_id=-1){ 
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
			
			$walletDiscount = walletCalculation(['totalWithGST' => $totalServicesPrice,'disAmount' => $totalDiscountPrice, 'disPercentage' => $disPercentage,'uhid' => $patientDetails["uhid"] ]);

			if( $walletDiscount ){
				extract($walletDiscount);
				$totalDiscountPrice = $disAmount;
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
			  $pmParams=array('invoice_id'=>$invoiceID);
			  $this->Discount_approval_model->opd_service_discount_update($patient_id,$pmParams);	
				$PatientTotalTherapy = $this->Therapy_model->get_opd_patient_total_therapy($patient_id);
				foreach($PatientTotalTherapy as $PTherapy){
				 $therapyUpdate=array('pt_id'=>$PTherapy['id'],'patient_id'=>$PTherapy['patient_id'],'invoice_id'=>$invoiceID);	
				 $this->Therapy_model->update_opd_patient_threrapy_invoice($therapyUpdate);	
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
			}else{
            echo "No record found for invoice create";
			}					   
	}
	
		    /**
	 * Download Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function download($patientID){		
        $data['patient_id'] = $patientID;	
        $data['_view'] = 'clinic/appointment/download';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	function patient_bill_summary($patient_id){
			 $appointment = $this->Appointment_model->get_appointment($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 $invoiceArray=$this->Patient_invoices_model->get_invoice_list_by_patient_id($patient_id,$appointment['uhid']);
			
			 if(!empty($invoiceArray)){
			     $billArry['patient_id']=$appointment['id'];
				 $billArry['invoiceDetail']=$invoiceArray;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $invoiceSum = array_column($invoiceArray, 'amount_with_tax');
                 $invoiceTotalAmount=array_sum($invoiceSum);
				 $TotalAmountInWord=$this->Order_model->convert_number_to_word($invoiceTotalAmount);
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/appointment/print_patient_bill_summary.php');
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
			 $appointment = $this->Appointment_model->get_appointment($patient_id);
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
				include(APPPATH.'views/clinic/appointment/print_patient_invoice_report.php');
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
			 $appointment = $this->Appointment_model->get_appointment($patient_id);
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
				include(APPPATH.'views/clinic/appointment/daily_basis_summary_report.php');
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
			 $appointment = $this->Appointment_model->get_appointment($patient_id);
			 $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($appointment['uhid']);
			 $branchDetail=$this->Branch_model->get_branch($appointment['branch_id']);
			 //$invoiceArray=$this->Patient_invoices_model->get_opd_patient_all_invoices($patient_id,$appointment['uhid']);
			 if($appointment){
			  $billArry=array();
			  $finalServiceDiscount=0;
			  $finalProductDiscount=0;
			  if($patientDetail['patient_type']=='NORMAL'){
				 $therapyFinalArry=$this->Patient_invoices_model->get_patient_service_bill_summary_list($patient_id,'opd');
				  }else{						 
				 $therapyFinalArry=$this->Patient_invoices_model->get_patient_therapy_bill_summary_list($patient_id,'opd');
				  }
				if(!empty($therapyFinalArry)){  
				 $getServiceDiscount=$this->Discount_approval_model->get_patient_service_approved_all_discount($patient_id,'opd');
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
				
				   $productFinalArry=$this->Patient_invoices_model->get_patient_bill_product_list($patient_id,'opd');
				   if(!empty($productFinalArry)){
					$getProductDiscount=$this->Discount_approval_model->get_patient_product_approved_all_discount($patient_id,'opd');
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
                 $billArry['total_inovice']=count($invoiceArray);				
                 $billArry['patient_id']=$appointment['id'];
				 $billArry['therapyDetail']=$therapyFinalArry;
				 $billArry['productDetail']=$productFinalArry;
				 $billArry['patientDetail']=$patientDetail;
				 $billArry['branchDetail']=$branchDetail;
				 $billArry['serviceDiscount']=$finalServiceDiscount;
				 $billArry['productDiscount']=$finalProductDiscount;
				 
				 
				 //echo "<pre>";
			     //print_r($billArry); die;
				ob_start();
				include(APPPATH.'views/clinic/appointment/print_patient_item-summary_report.php');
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
     * CGHS form 1 Details
	 *
     */
	function patientcghs($id){	
	    ini_set('max_execution_time', 0); 
        ini_set('memory_limit','2048M');  
        $branchId=$this->session->userdata('login_branch'); 
        $getCurrentBranch=$this->Branch_model->get_branch($branchId);
		$patientcghs=$this->Appointment_model->get_patientcghs_details($id);
		$counttherapy = $this->Appointment_model->counttherapy($id);
		$d = $this->Diagnosis_model->get_diagnosis($patientcghs['diagnosis']);
	// print_r($counttherapy);
	// die;
		// get the HTML
		ob_start();
		include(APPPATH.'views/clinic/appointment/patientcghs1.php');	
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
		$patientcghs=$this->Appointment_model->get_patientcghs_details($id);
		$counttherapy = $this->Appointment_model->counttherapy($id);
	// print_r($counttherapy);
	// die;
		// get the HTML
		ob_start();
		include(APPPATH.'views/clinic/appointment/patientcghs2.php');	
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
     *  patient Therapy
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
				for($thrpy=1;$thrpy<=$totalTherapy;$thrpy++){  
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
						  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender); 
						}
				    }
				}
				if($serviceID){			 
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $serviceName=$therapy['name'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added total therapy:-<b>{$totalTherapy}</b> and therapy name:-<b>{$serviceName}</b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'therapy added to patient successfully');
                redirect('clinic/appointment/service_therapy/'.$id);
            }else{
                $data['_view'] = 'clinic/appointment/service_therapy';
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
				  $therapyID=base64_encode($id); 	
				  $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$therapyID;
				  $sender = 'HIIMSH';
				  $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);	
				  $patient_name=$getDetails['patient_name'];
				  $therapy_name=$getDetails['service_name'];
				  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  $message="Your $therapy_name therapy is completed. We value your feedback. Share: $shortLink Help: 9583995834 - Jeena Sikho HiiMS";
				  $mobile = $getDetails['contact_number'];
				  $tempId=1777178652905326620;
				  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				 }
		    }	 
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('clinic/appointment/service_therapy/'.$patient_id);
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
			 redirect('clinic/appointment/service_therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'clinic/appointment/service_therapy_form';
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
		    $patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$therapy['patient_id'];
			 $patientName=$patient['patient'];
			 $branchId=$patient['branch_id'];
			 $therapyId=$therapy['service_id'];
			 $therapyName=$therapy['service_name'];
			 $uhid=$patient['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the therapy id:-<b>{$therapyId}</b> and therapy name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy deleted','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
	     //Admin logs end
          $this->session->set_flashdata('success', 'Patient therapy deleted successfully');
          redirect('clinic/appointment/service_therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }
	
		 /**
     * print patient care bill
	 * @param $export_type - PDF type 
     */
	function print_opd_normal_patient_care_bill($patient_id=-1) {
		
		try {
			$this->db->trans_begin();

			/* check Wallet remaning from server */
			__checkWalletExist($_POST);
			__checkArogyaExist($_POST);

			$payment_mode    = $_POST['payment']['payment_mode'][0]??'';
			$payment_method  = get_payment_method($_POST['payment']);
			$transaction_id  = $_POST['payment']['transaction_id'][0]??''; 
			$transation_date = $_POST['payment']['transaction_date'][0]??'';
			$payment_remark  = $_POST['payment']['payment_remark'][0]??''; 
			$order_date      = $_POST['payment']['order_date'][0]??'';

			$order_date 	 = empty($order_date) ? date('Y-m-d') : date('Y-m-d', strtotime($order_date)) . " " . date('H:i:s');
			$transation_date = !empty($transation_date) ? date('Y-m-d', strtotime($transation_date)) . " " . date('H:i:s') : date('Y-m-d H:i:s');

			$branchId		 = getBranch();
			$loginUserID	 = _allSession('id');
			$UserGroupID	 = _allSession('group_id');
			
         	$patientDiscount = $this->Discount_approval_model->get_opd_patient_product_service_discount($patient_id);
			$patientDetails  = $this->Payment_model->get_opd_patient_payment_details($patient_id);

			$PatientServices = $this->Therapy_model->get_opd_patient_service_list($patient_id);
			if(!empty($PatientServices)) {

				$appointmentData = $this->Appointment_model->get_appointment($patient_id);
				$patientBranchID = $appointmentData['branch_id'];   
				$branchData		 = $this->Branch_model->get_branch($patientBranchID);
			
				$totalServicesPrice = 0;
				$totalQty = 0;
				$orderArr1 = array();
				foreach($PatientServices as $Service) {
					$serviceTotal = $Service['total'] * $Service['service_price']; 
					$totalServicesPrice = $totalServicesPrice + $serviceTotal;
					$totalQty += $Service['total'];
					$orderArr2 = array('producT_ID' => $Service['product_id'], 'quantity' => $Service['total'], 'barcode' => '');
					$orderArray[] = array_merge($orderArr1, $orderArr2);
				} 

				if(!empty($patientDiscount)) {
					if($patientDiscount['discount_percentage']) {
						$disPercentage = $patientDiscount['discount_percentage'];
						$totalDiscountPrice = $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
					} else {
						$disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;	  
						$totalDiscountPrice = $patientDiscount['discount_fixed']; 
					}
				} else { 
					$disPercentage = 0;
					$totalDiscountPrice = 0; 
				}

				if($patientDetails['patient_panel'] == 'NORMAL') {
					$walletDiscount = discountCalculation($_POST['walletHistory'], $totalServicesPrice, $totalDiscountPrice);
					if( $walletDiscount ) {
						extract($walletDiscount);
						$totalDiscountPrice = $disAmount ?? 0;
					}
					if($jsPoint = jsPointDiscount($_POST, $totalServicesPrice, $patientDetails)){
						extract($jsPoint);
						$totalDiscountPrice = $disAmount ?? 0;
					}
				}

				$totalPayable = $totalServicesPrice - $totalDiscountPrice;
				$_POST['recieved_amount'] = (!empty($_POST['recieved_amount'])) ? $_POST['recieved_amount'] : $totalPayable;
				$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
				$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo  = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['patient_id'] = $patientDetails['id'];
				$invoice['branch_id'] = $branchData['id'];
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
				$invoice['created'] = $order_date .' '. date('H:i:s');
				$invoiceID = $this->Patient_invoices_model->add_invoice($invoice);
			
				if($invoiceID) {
					if($totalDiscountPrice > 0) {	
						$pmParams = array('invoice_id' => $invoiceID);
						$this->Discount_approval_model->opd_service_discount_update($patient_id, $pmParams);	
					}
					$patientData = $this->Registration_model->get_patient_registration_by_uhid($patientDetails['uhid']);
				
					$kansoftBranchId = $branchData['branch_id'];			
					$order = array();
					$order['branch_id'] = $branchData['id'];
					$order['patient_uhid'] = $patientData['uhid'];
					$order['contact_no'] = $patientData['contact_number'];
					$order['customer_name'] = $patientData['patient'];
					$order['email_address'] = $patientData['email_address'];
					$order['address'] = $patientData['address'];
					$order['dob'] = $patientData['dob'];
					$order['state'] = $patientData['state'];
					$order['district'] = $patientData['city'];
					$order['tehsil'] = $patientData['tehsil'];
					$order['area'] = $patientData['area'];
					$order['pin_code'] = $patientData['pin_code'];	
					$order['area_id'] = $patientData['area_id'];
					$order['gender'] = $patientData['gender'];
					$order['age'] = $patientData['age'];		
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
					$order['patient_type'] = $patientData['patient_type'];
					$order['doctor_id'] = $appointmentData['doctor_id'];
					$order['added_by'] = $loginUserID;
					$order['group_id'] = $UserGroupID;	
					$order['created_at'] = $order_date.' '.date('H:i:s');
					$order['patient_admit_type'] = 'opd';
					$order['sell_type'] = 'service';
					$order['arogya_points'] = $_POST['arogyaToken']['applyCoinDeduction']??0;
					if(isset($_POST['payment'])) {
						$order['payment'] = json_encode($_POST['payment']);
					}

					if($this->input->post('payment_payload')) {
						$order['razarpay_payment_payload'] = $this->input->post('payment_payload');
					} 

					$icici_payment_payload = $this->input->post('icici_payment_payload');
					if(!empty($icici_payment_payload)) {
						$order['icici_payment_payload'] = $icici_payment_payload;
					}
				
					$orderParams = $order;
					$orderId = $this->Order_model->add_retail_order($order);
					if($orderId > 0) {

						if (in_array('PayU', $_POST['payment']['payment_method'])) { // split
							$this->load->model('Invoice_payu_payment_logs_model');
							$this->Invoice_payu_payment_logs_model->attach_order_id(
								$patientDetails['uhid'],
								$patientDetails['id'],
								$_POST['reference_type'],
								$orderId
							);
						}
						/**multiple */
						$payment_payload = $this->input->post('payment_payload');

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

						//$PatientPayment=array('uhid'=>$patientData['uhid'],'patient_id'=>$patient_id,'title'=>'Service Bill Payment','price'=>$totalPayable,'mode'=>$payment_mode,'payment_method'=>$payment_method,'transaction_id'=>$transaction_id,'transaction_date'=>$transation_date,'status'=>'paid','patient_type'=>'opd','invoice_id'=>$invoiceID,'order_id'=>$orderId,'remark'=>$payment_remark);
						//$addPayment=$this->Payment_model->add_patient_payment($PatientPayment);
						$invParams = array('order_id' => $orderId);
						$this->Patient_invoices_model->update_invoice($invoiceID, $invParams);
						$orderProductArr = array();	
						//print_r($PatientServices);
						foreach($PatientServices as $Service) {
							$ordParam = array('patient_id' => $patient_id, 'product_id' => $Service['product_id'], 'invoice_id' => $invoiceID, 'order_id' => $orderId);
							$this->Therapy_model->update_patietn_service_order($ordParam);	

							for($i=1; $i<=$Service['total']; $i++) {
								$discount = ($Service['service_price'] * $disPercentage) / 100;
								$totalPrice = $Service['service_price'] - $discount;
								$productDiscount = round($discount, 2);
								$ProductPrice = round($totalPrice, 2);
								if($Service['gst_rate']) {
									$totalGST = number_format($Service['service_price'] - ($Service['service_price'] * (100 / (100 + $Service['gst_rate']))), 2);
								} else {
									$totalGST = 0;
								}
								
								$orderProductArr2 = array('order_id' => $orderId, 'product_id' => $Service['product_id'], 'medicine_id' => $Service['id'], 'medicine_name' => $Service['service_name'], 'quantity' => 1, 'barcode' => '', 'unit_price' => $Service['service_price'], 'price' => $Service['service_price'], 'discount' => $productDiscount, 'final_price' => $ProductPrice, 'prodcode' => $Service['prodcode'], 'hsn_code' => $Service['hsn_code'], 'gst_rate' => $Service['gst_rate'], 's_tax' => $Service['s_tax'], 'c_tax' => $Service['c_tax'], 'gst_price' => $totalGST); 
								$productArray[] = array_merge($orderProductArr, $orderProductArr2);
							}
						}
				
						if(count($productArray) > 0) {
							$this->Order_model->add_order_product($productArray);

							$pushOrder = array(
								"SALE_ID" => $orderId,
								"H_AGENT_ID" => "0",
								"Contact_No" => $patientData['contact_number'],		
								"PatientId" => $patientData['uhid'],
								"Customer_FName" => $patientData['patient'],
								"Address" => $patientData['address'],
								"AREA_ID" => $patientData['area_id'],
								"Gender" => $patientData['gender'] == "Male" ? 'M' : 'F',			
								"DISCOUNT" => $totalDiscountPrice,
								"DELIVERY_CHARGES" => 0.0,			
								"ORDER_PRICE" => $totalPayable,
								"ORDER_DATE" => $order_date,
								"Warehouse_id" => $kansoftBranchId,
								"patientType"=>'O',
								"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPayable)),
								"orderProducts" => $orderArray,			   
							);

							$pushOrderData = json_encode($pushOrder);

							$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => 'Successfully saved', 'response_id' => 0, 'status' => 1, 'delivery_status' => 'delivered');
							$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);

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

						if($patientDetails['patient_panel'] == 'NORMAL' ) {
							__payByWallet(array_merge($_POST, [
								"order_id"     => $orderId,
								"invoice_id"   => $invoiceID,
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

						}
						
						if($patientDetails['branch_sms'] != 'off') {
							//Patient invoice msm with pdf link Start
							$orderid = base64_encode($orderId);
							$invoiceLink = APIBASEPATH . 'order/invoice/' . $orderid;
							$sender = 'SHUDHI';
							$shortLink = $this->shorturl->generateShortUrl($invoiceLink, $sender);
							//$message = "Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS";
							$message="Your treatment invoice is ready. View it here: $shortLink. Wishing you good health and a healthy life ahead - Jeena Sikho HiiMS";
							$mobile = $patientData['contact_number'];
							$tempId = 1777178653374912453;
							@$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							// Patient invoice sms end
						}
						redirect('clinic/orders/invoice/'.$orderId); 
					}
				}

				$this->db->trans_rollback();
				_setAlert('error', 'Server Error! Failed to create order.', 1);

			} else {
				$this->db->trans_rollback();
				_setAlert('error', 'No record found for invoice create.', 1);
			}

		} catch (\Throwable $th) {
			$this->db->trans_rollback();

			customLogFile([
				'function' => 'print_opd_normal_patient_care_bill()',
				'error_' => $th->getMessage(),
				'payload' => $this->input->post()
			], 'logs/logs-split-payment');

			_setAlert('error', 'Server Error! Failed to create order.', 1);
		}
	   
	}
		
	function service_list($patient_id = -1) {
		$totalService = html_escape($this->input->post('total_service'));
		$params = array(
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'service_category' => 'SERVICE',
			'service_subcategory' => html_escape($this->input->post('service_subcategory')),
			'service_id' => html_escape($this->input->post('service_id')),
			'doctor_remark' => html_escape($this->input->post('remark')),
		);
		if(isset($patient_id) && $patient_id > 0) {
			$data['patient'] = $this->Appointment_model->get_opd_patient_details($patient_id);
			$data['services'] = $this->Therapy_model->get_opd_patient_service_list($patient_id);
			if(isset($_POST) && count($_POST) > 0) {
				$loginUserID = $this->session->userdata('id');
		        $UserGroupID = $this->session->userdata('group_id');
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
				$params['patient_id'] = $data['patient']['id'];
				$params['uhid'] = $data['patient']['uhid'];
				$params['branch_id'] = $data['patient']['branch_id'];
				$params['status'] = 'completed';
				$params['patient_type'] = 'opd';
				$serviceData=$this->Therapy_model->get_service($params['service_id']);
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
				$this->Discount_approval_model->remove_discount($patient_id, 'opd', 'service');
				
				$this->session->set_flashdata('success', 'Service added to patient successfully');
                redirect('clinic/appointment/service_list/' . $patient_id);
			} else {
				$data['_view'] = 'clinic/appointment/service_list';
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
				$this->Discount_approval_model->remove_discount($therapy['patient_id'], 'opd', 'service');

				//Admin logs start
				$patient = $this->Appointment_model->get_opd_patient_details($therapy['patient_id']);
				$todayDate = date('Y-m-d h:i:s');
				$patientId = $therapy['patient_id'];
				$patientName = $patient['patient'];
				$branchId = $patient['branch_id'];
				$therapyId = $therapy['service_id'];
				$therapyName = $therapy['service_name'];
				$uhid = $patient['uhid'];
				$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted the Service id:-<b>{$therapyId}</b> and Service name:-<b>{$therapyName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Service deleted', 'notes' => $notes);
				$this->Logs_model->write_logs($logData);
				//Admin logs end
				$this->session->set_flashdata('success', 'Patient Service deleted successfully');
				redirect('clinic/appointment/service_list/'.$therapy['patient_id']);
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
				$therapyStatus = $this->Patient_model->update_patient_service($id,$params);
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
					$notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Updated the Service with Service id:-<b>{$oldTherapyID}</b> new Service id:-<b>{$newTherapyID}</b>, Doctor id:-<b>{$oldDocID}</b> new doctor id:-<b>{$newDocID}</b>, Service Category id:-<b>{$oldCatID}</b> new Service Category id:-<b>{$newCatID}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
					$logData = array('branch_id' => $branchId, 'uhid' => $uhid, 'log_title' => 'Patient Therapy Updated', 'notes' => $notes);
					$this->Logs_model->write_logs($logData);
					//Admin logs end
				}
				$this->session->set_flashdata('success', 'Patient Service updated successfully');
				redirect('clinic/appointment/service_list/'.$data['therapy']['patient_id']);
		   	} else {
				$data['_view'] = 'clinic/appointment/service_edit_form';
				$this->load->view('layouts/clinic/body',$data);
            }
		}
	}

		/* For Payment Status */
	public function user_status_changed()
		{
			//get hidden values in variables
			$id = $this->input->post('id');
			$status = $this->input->post('status');
	
			//check condition
			if($status == 'pending'){
				$user_status = 'received';
			}
			else{
				$user_status = 'pending';
			}
	
			$data = array('payment_status' => $user_status );
	
			$this->db->where('id',$id);
			$this->db->update('panel_patient_payment', $data); //Update status here
	
			//Create success measage
			$this->session->set_flashdata('msg',"User status has been changed successfully.");
			$this->session->set_flashdata('msg_class','alert-success');
	
			redirect('clinic/appointment/get_file_status');
		}
		/* Get File Movement Status */

	function file_stat_search(){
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
		//$this->db->select('reg.uhid,patient.uhid as patient_uhid,patient.type as patient_type,ap.uhid as appoint_uhid, reg.patient as patient_name , reg.address,reg.city,reg.state,reg.country,reg.contact_number,reg.patient_type,reg.gender,reg.age,reg.blood_group,doctor.name as doctor_name,branch.name as branch_name,');
		 $this->db->select('registration.uhid,pat.uhid as patient_uhid,appon.uhid as appoint_uhid, registration.patient as patient_name , registration.city,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,dc.name as doctor_name,b.name as branch_name,panel.payment_status,panel.group_id,panel.file_status,panel.uhid as panel_uhid,panel.patient_id as panel_patient_id');
         $this->db->join('patient as pat', 'pat.uhid = registration.uhid' ,'LEFT'); 	
         $this->db->join('doctor as dc', 'dc.id=registration.doctor_id', 'LEFT'); 
		 $this->db->join('appointment as appon', 'appon.uhid=registration.uhid', 'LEFT');
         $this->db->join('patient_discharge as pt_dis','pt_dis.patient_id = pat.id','LEFT');		 
		 $this->db->join('panel_patient_payment as panel','panel.uhid = registration.uhid','LEFT');	
		 $this->db->join('branch as b','b.id = registration.branch_id','LEFT');
        if(!empty($branch_id)){
         $this->db->where('registration.branch_id', $branch_id);
		}
	    if(!empty($doctor_id)){
         $this->db->where('registration.doctor_id', $doctor_id);
		}
	    if(!empty($uhid)){
         $this->db->where('registration.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('registration.contact_number', $contact_number);
		}
	   if(!empty($from_date)){
		 $this->db->where('registration.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('registration.created_at <=', $to_date." 23:59:59");	
		} 
		
		$this->db->order_by('registration.id', 'desc');
        $data['get_status'] = $this->db->get('registration')->result_array();
	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['group_id']=$this->session->userdata('group_id');
        $data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;		
		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'clinic/movement/file_status_movement';
        $this->load->view('layouts/clinic/body',$data);
	}
	function get_file_status(){
		$patientDetails['branchId']=$this->session->userdata('login_branch');
		$patientDetails['group_id']=$this->session->userdata('group_id');
		$patientDetails['get_status']=$this->Appointment_model->get_patient_stutus_movement();
		$patientDetails['_view'] = 'clinic/movement/file_status_movement';
        $this->load->view('layouts/clinic/body',$patientDetails);
	}
	/* update File Movement Status */
	public function patient_file_status_changed()
	{
		$gru_id = $this->session->userdata('group_id');
		//get hidden values in variables
		$id = $this->input->post('id');
		$status = $this->input->post('file_status');

		//check condition
		if ($gru_id == 13) {
			if($status == 'pending' || $status == ''){
				$user_status = 'send';
			}
		}
		if ($gru_id == 14) {
			if($status == 'send'){
				$user_status = 'received';

			}

			if($status == 'received' ){

				$user_status = 'submitted';
			}
			
		}
			
		$data = array('file_status' => $user_status );

		
			$this->db->where('id',$id);
			$this->db->update('panel_patient_payment', $data);//Update status here
			
				$this->session->set_flashdata('msg',"FIle status has been changed successfully.");
				$this->session->set_flashdata('msg_class','alert-success');
		
		redirect('clinic/appointment/get_file_status');
	}
	
	 // *** diet_plan  ***
  function diet_plan($id=-1) {
	 $data['appointment_id'] = $id;
     $data['_view'] = 'clinic/appointment/diet_plan';
     $this->load->view('layouts/clinic/body',$data);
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
			 $shortLink=$this->shorturl->generateShortUrl($diet_link);			  
			 $params['diet_plan_url']=$shortLink;
			}
			$this->Appointment_model->update_diet_plan($dietPlanId,$params);
			redirect('clinic/appointment/diet_plan/'.$id);
		}else{
		    $data['_view'] = 'clinic/appointment/diet_plan/'.$id;
      $this->load->view('layouts/clinic/body',$data);
		}
	} //save
	else{
		if(isset($_POST) && count($_POST) > 0){
			$dietID=$this->Appointment_model->add_diet_plan($params);
			$diet_link=FRONT_WEB_URL."/diet/print_patient_diet/$id/$dietPlanId";
			$shortLink=$this->shorturl->generateShortUrl($diet_link);	
            $updParam=array('diet_plan_url'=>$shortLink);
			$this->Appointment_model->update_diet_plan($dietID,$updParam);
			redirect('clinic/appointment/diet_plan/'.$id);
		}else{
			$data['appointment'] = $this->Appointment_model->get_diet_plan_by_id(0);
			$data['_view'] = 'clinic/appointment/diet_plan/'.$id;
			$this->load->view('layouts/clinic/body',$data);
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
		include(APPPATH.'views/clinic/appointment/print_patient_diet.php');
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
			$data['patient'] = $this->Appointment_model->get_opd_patient_details($id);
			if(isset($_POST) && count($_POST) > 0){ 
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$therapySubscribe=html_escape($this->input->post('therapy_subscribe'));
				if($therapySubscribe=='first'){
				$prescParams=array(
				 'patient_id'=>$id,
				 'uhid'=>$data['patient']['uhid'],
				 'branch_id'=>$data['patient']['branch_id'],
				 'start_date'=>html_escape($this->input->post('therapy_start_date')),
		         'prescribed_days'=>html_escape($this->input->post('prescribed_day')),
				 'added_by' => $loginUserID,
				 'group_id' => $UserGroupID
				);
				$data['patient'] = $this->Therapy_model->add_therapy_prescribed($prescParams);
		   		$this->session->set_flashdata('success', 'Planner added to patient successfully');
                redirect('clinic/appointment/therapy_planner/'.$id);
      		  }elseif($therapySubscribe=='second'){
				$therapyID=html_escape($this->input->post('therapy_id'));
				$tharapyData = $this->Therapy_model->get_therapy($therapyID);  
				$detailParams=array(
				 'patient_id'=>$id,
				 'uhid'=>$data['patient']['uhid'],
				 'therapy_id'=>$therapyID,
				 'therapy_name'=>$tharapyData['medicine_name'],
				 'therapy_price'=>$tharapyData['price'],
				 'qty'=>html_escape($this->input->post('prescribed_day')),
		         'patient_type'=>'opd',
				 'added_by' => $loginUserID,
				 'group_id' => $UserGroupID
				);
				$data['patient'] = $this->Therapy_model->add_therapy_prescribed_details($detailParams);
		   		$this->session->set_flashdata('success', 'Planner added to patient successfully');
                redirect('clinic/appointment/therapy_planner/'.$id);	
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
					//print_r($tharapyPalnnerData); 
					foreach($therapyIds as $key => $thrId){
						if($thrId!=''){	
						$tharapyData = $this->Therapy_model->get_therapy($thrId);
                     	if($tharapyPalnnerData[$key]['therapy_id']!=$thrId){
					 	 $plannerParams['therapy_id']=$thrId;
						 $plannerParams['therapy_name']=$tharapyData['medicine_name'];
						 $plannerParams['therapy_number']=$therapyNumber[$key];
						 $plannerParams['status']='completed';
						 $plavverStatus=$this->Therapy_model->add_therapy_to_planner($plannerParams);
						}else{
						if($tharapyPalnnerData[$key]['therapy_id']!=$thrId){
						  $plannerUpdParams=array(	
							'therapist_id'=> html_escape($this->input->post('therapist_id')),
							'doctor_id' => html_escape($this->input->post('doctor_id')),
                            'therapy_id'=>$thrId,
						    'therapy_name'=>$tharapyData['medicine_name'],
						    'status'=>'completed',
                            'therapy_date' => html_escape($this->input->post('subscribed_date'))
                          );						 
						  $plavverStatus=$this->Therapy_model->update_therapy_to_planner($tharapyPalnnerData[$key]['id'],$plannerUpdParams);
						}else{
						 $plannerUpdParams=array('status'=>'completed','therapy_date' => html_escape($this->input->post('subscribed_date')));						 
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
							'patient_type' => 'opd',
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
                    redirect('clinic/appointment/therapy_planner/'.$id);
					
				}
		 
		   }else{
                $data['_view'] = 'clinic/appointment/therapy_planner';
                $this->load->view('layouts/clinic/body',$data);
            }
        } 
        
    }  
	
	function therapy_prescribed_delete($priscID){
		$prescribData = $this->Therapy_model->get_therapy_prescription_detail_byid($priscID);
		if(!empty($prescribData)){
		$patientID=$prescribData['patient_id'];
	    $prescribDelete = $this->Therapy_model->delete_therapy_prescription_detail_byid($priscID);	
		if($prescribDelete){
			$this->session->set_flashdata('success', 'prescribed details deleted successfully');
			redirect('clinic/appointment/therapy_planner/'.$patientID);
		}else{
			$this->session->set_flashdata('error', 'prescribed delete error');
			redirect('clinic/appointment/therapy_planner/'.$patientID);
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
			redirect('clinic/appointment/therapy_planner/'.$patientID);
		}else{
			$this->session->set_flashdata('error', 'prescribed update error');
			redirect('clinic/appointment/therapy_planner/'.$patientID);
		}
		}else{
			$this->session->set_flashdata('error', 'prescribed not found');
			redirect($_SERVER['HTTP_REFERER']);
		}
		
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
							redirect('clinic/appointment/form/'.$id);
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
				$this->session->set_flashdata('success', 'patient scan form added successfully');
                redirect('clinic/appointment/form/'.$id);
			   }else{
				$this->session->set_flashdata('success', 'No record found');
                redirect('clinic/appointment/form/'.$id);   
			   }
            }else{
			    $data['_view'] = 'clinic/appointment/scan_patient_form';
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
        redirect('clinic/appointment/form/'.$expID[0]);
       }else{
         $this->session->set_flashdata('error', 'Document not found');
         redirect('clinic/appointment/form/'.$expID[0]);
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
        redirect('clinic/appointment/form/'.$patientId);
        }else{
         $this->session->set_flashdata('error', 'Document not found');
        redirect('clinic/appointment/form/'.$patientId);
       }    
        
    }
    
        /**
     * CGHS form 1 Details
	 *
     */
	function opd_form($id){	
	    ini_set('max_execution_time', 0); 
        ini_set('memory_limit','2048M');
        $branchId=$this->session->userdata('login_branch'); 
        $getCurrentBranch=$this->Branch_model->get_branch($branchId);
        $patientcghs=$this->Appointment_model->get_patientcghs_details($id);

		

	// print_r($OpdForm);
	// die;
		// get the HTML
		ob_start();
		include(APPPATH.'views/clinic/appointment/opd_form.php');	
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

public function print_all_opd_service_bill($patientID){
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
	/**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
	
    function tpa_opd(){  
	    $data['appointment'] = $this->Appointment_model->get_tpa_panel_appointment_list();
	    $data['_view'] = 'clinic/appointment/tpa_opd';
        $this->load->view('layouts/clinic/body',$data);
    }
	/**
     * Search appointment
	 * @param $start - Starting of appointment table's index to get query
     */
	function search_tpa_opd(){		
		if($this->input->post()){
		   	$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
					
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
			
		$this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status,patient.id as patientIpd,patient_discharge.id as discharged');
        $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT'); 	
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT'); 
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT'); 	
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=appointment.id', 'LEFT');
		$this->db->join('patient', 'patient.patient_id=appointment.patient_id', 'LEFT');
		$this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id', 'left');
		//$this->db->where('appointment.status', 'active');
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('appointment.branch_id',$branchId);
		}
		$this->db->where_in('appointment.patient_panel',['TPA','TPA (Private Insurance)']);
		$this->db->where_in('registration.patient_type',['TPA','TPA (Private Insurance)']);
		if(!empty($branchId)){
         $this->db->where('appointment.branch_id', $this->input->post('branch_id'));		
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
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['_view'] = 'clinic/appointment/tpa_opd';
        $this->load->view('layouts/clinic/body',$data);
	}
	/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function tpa_details($id){
        $data['appointment'] = $this->Appointment_model->get_appointment($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/appointment/tpa_details';
        $this->load->view('layouts/clinic/body',$data);
	}	
	
}
//End of Appointment controller