<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Patient Controller
 *
 */
class Patient extends CI_Controller{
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
        $this->load->model('Nurse_model');
        $this->load->model('Diagnosis_model');
        $this->load->model('Userlead_model');
        $this->load->model('Configuration_model');
    if(!$this->session->userdata('validated')){
			redirect('doctor/login/index');
		}
    $this->validExtension = ['application/pdf'];
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){
        $data['patient'] = $this->Patient_model->get_limit_doctor_patient();

        $data['_view'] = 'doctor/patient/index';
        $this->load->view('layouts/doctor/body',$data);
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
			 'spouse_name' => html_escape($this->input->post('spouse_name')),
			 'spouse_mobile' => html_escape($this->input->post('spouse_mobile')),
			 'spouse_age' => html_escape($this->input->post('spouse_age')),
			 'spouse_occupation' => html_escape($this->input->post('spouse_occupation')),
			 'family_address' => html_escape($this->input->post('family_address')),
			 'family_city' => html_escape($this->input->post('family_city')),
			 'family_state' => html_escape($this->input->post('family_state')),
			 'addiction' => serialize($this->input->post('addiction')),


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
		        $this->Patient_model->update_patient($id,$paramsIpdDaycare);
				$this->Registration_model->update_registration($data['patient']['patient_id'],$params);
				$this->session->set_flashdata('success', 'Patient Detail updated successfully');
                redirect('doctor/patient/save/'.$id);
            }else{
				if($data['patient']['type']=='ipd'){
                 $data['_view'] = 'doctor/patient/form';
				}else{
				 $data['_view'] = 'doctor/patient/daycare_form';
				}
                $this->load->view('layouts/doctor/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){
                $patient_id = $this->Patient_model->add_patient($params);
                redirect('doctor/patient/index');
            }else{
			    $data['patient'] = $this->Patient_model->get_patient(0);
                $data['_view'] = 'doctor/patient/form';
                $this->load->view('layouts/doctor/body',$data);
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
		$data['id'] = $id;
		if($data['patient']['type']=='ipd'){
        $data['_view'] = 'doctor/patient/details';
		}else{
		$data['_view'] = 'doctor/patient/daycare_details';
		}
        $this->load->view('layouts/doctor/body',$data);
	}


	/**
     * Search patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search(){
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
			$uhid =$this->input->post('uhid');
		}else{
			$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
		}


		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
        if(!empty($branch_id))
        $this->db->where('patient.branch_id', $branch_id);
	    if(!empty($doctor_id))
        $this->db->where('patient.doctor_id', $doctor_id);
	    $this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');
		if(!empty($from_date)){
		 $this->db->where('patient.created_at >=', $from_date." 00:00:00");
		}
		if(!empty($to_date)){
		 $this->db->where('patient.created_at <=', $to_date." 23:59:59");
		}
        if(!empty($uhid)){
		 $this->db->where('patient.uhid',$uhid);
		}
		$this->db->order_by('id', 'desc');

        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'doctor/patient/index';
        $this->load->view('layouts/doctor/body',$data);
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
			include(APPPATH.'views/doctor/patient/print_template.php');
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

				$this->session->set_flashdata('success', 'Appointment shifted! please check in IPD ');
                redirect('doctor/appointment/index');
				}else{
				$this->session->set_flashdata('error', 'Error! Please try again');
				 redirect('doctor/appointment/index');
				}
            }else{
				$this->session->set_flashdata('error', 'Error! Please try again');
                 redirect('doctor/appointment/index');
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
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Shifted OPD Patient id:-{$opdId} and patient name:-<b>{$patientName}</b> to Day care with ID:-{$patientID} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'OPD Patient Shifted to Day care','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				$this->session->set_flashdata('success', 'Appointment shifted! please check in Day Care ');
                redirect('doctor/appointment/index');
				}else{
				$this->session->set_flashdata('error', 'Error! Please try again');
				 redirect('doctor/appointment/index');
				}
            }else{
				$this->session->set_flashdata('error', 'Error! Please try again');
                 redirect('doctor/appointment/index');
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
				//echo $patientRoom['bed_number'].'!='.$params['bed_number']; die;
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
			     $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added the room:-<b>{$roomName}</b> on <b>{$floorName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Room and Bed Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Room & Bed allotted to patient successfully');
                redirect('doctor/patient/room/'.$id);
            }else{
                $data['_view'] = 'doctor/patient/room';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

    }

	/**
     *  patient Medicine
	 * @param $id - primary key to get record
	 *
     */
	 function medicine($id=-1){
      $params = array(
			 'medicine_id' => html_escape($this->input->post('medicine_id')),
			 'outside_medicine_name' => html_escape($this->input->post('medicine_name')),
			 'qty' => html_escape($this->input->post('qty')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'room_attendant_id' => html_escape($this->input->post('room_attendant_id')),
			 'dosage' => html_escape($this->input->post('dosage')),
			 'frequency' => html_escape($this->input->post('frequency')),
			 'days' => html_escape($this->input->post('days')),
			 'medicine_type' => html_escape($this->input->post('medicine_type')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
			$patientMedicine=$this->Medicine_model->get_patient_medicine($id);
		    if(isset($_POST) && count($_POST) > 0){
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				 if($params['medicine_id']>0){
				$medicine=$this->Medicine_model->get_medicine($params['medicine_id']);
				$medAmount=$medicine['price']*$params['qty'];
				$medAmountGST=$medicine['price']*($medicine['gst_rate'] / 100);
				$GSTTotalPrice=$medAmount * ($medicine['gst_rate'] / 100);
				$params ['medicine_name'] = $medicine['name'];
				$params ['price_with_gst'] = $medicine['price'];
				$params ['price_without_gst'] = $medicine['price']-$medAmountGST;
				$params ['total_with_gst'] = $medAmount;
				$params ['total_without_gst'] = $medAmount-$GSTTotalPrice;
				$params ['gst_rate'] = $medicine['gst_rate'];
				$params ['gst_price'] = $GSTTotalPrice;
				$params ['prodcode'] = $medicine['prodcode'];
				$params ['hsn_code'] = $medicine['hsn_code'];
				$params ['product_id'] = $medicine['product_id'];
				$params ['barcode_applicable'] = $medicine['barcode_applicable'];
				}
				$params ['patient_id'] = $data['patient']['id'];
				$params ['patient_type'] = $data['patient']['type'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    $medicineID=$this->Medicine_model->add_patient_medicine($params);
				if($medicineID){
				 $stockData=array("medicine_id"=>$params['medicine_id'],'type'=>'booked');
				 $this->Medicine_model->update_medicine_stock($stockData);
				 $MedicineDetails=$this->Medicine_model->get_medicine($params['medicine_id']);
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $MedicineName=$MedicineDetails['name'];
				 $patientId=$data['patient']['id'];
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
			     $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added medicine:-<b>{$MedicineName}</b> for patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Medicine Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				 $this->session->set_flashdata('success', 'Medicine Added to patient successfully');
                redirect('doctor/patient/medicine/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/medicine';
                $this->load->view('layouts/doctor/body',$data);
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
			 'medicine_name' => html_escape($this->input->post('medicine_name')),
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
			 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
			 redirect('doctor/patient/medicine/'.$data['medicine']['patient_id']);
		   }else{
             $data['_view'] = 'doctor/patient/medicine_form';
             $this->load->view('layouts/doctor/body',$data);
            }
		 }

	}


	/**
     *  doctor visit to patient and save visit report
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
                redirect('doctor/patient/doctor_visit/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/doctor_visit';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

    }

	/**
     *  doctor visit edit to patient and save visit report
	 * @param $id - primary key to get record
	 *
     */
	function doctor_visit_edit($id){
	  $params = array(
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
			$data['doctor_visit'] = $this->Doctor_model->get_doctor_visit($id);
		    if(isset($_POST) && count($_POST) > 0){
			    $this->Doctor_model->update_doctor_visit($id,$params);
				$this->session->set_flashdata('success', 'Doctor visit Updated to patient successfully');
                redirect('doctor/patient/doctor_visit_edit/'.$id);
	        }else{
			    $data['_view'] = 'doctor/patient/doctor_visit_edit';
                $this->load->view('layouts/doctor/body',$data);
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
			 'report_name' => html_escape($this->input->post('report_name')),
			 'report_image' => $report_image,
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
						$config['max_width']      = 2000;
						$config['max_height']     = 2000;
						$config['file_name'] = $image;
						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('report_image'))
						{
							$error = array('error' => $this->upload->display_errors());
							$this->session->set_flashdata('error', $error['error']);
							redirect('doctor/patient/report/'.$id);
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
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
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


				 $this->session->set_flashdata('success', 'Patient Report Added successfully');
                redirect('doctor/patient/report/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/report';
                $this->load->view('layouts/doctor/body',$data);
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
			 'payment_category_id' => html_escape($this->input->post('payment_category_id')),
			 'price' => html_escape($this->input->post('price')),
			 'status' => html_escape($this->input->post('status')),
			 'mode' => html_escape($this->input->post('payment_mode')),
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
				$params['patient_id'] = $data['patient']['id'];
				$params ['patient_type'] = $data['patient']['type'];
				 if($this->session->userdata('id')){
				  $useID=$this->session->userdata('id');
				  $params['added_by']=$useID;
				 }
				 if($this->input->post('payment_sub_category_id')){
				  $params['payment_category_id']=html_escape($this->input->post('payment_sub_category_id'));
				 }
				 //print_r($params); die;
			     $this->Payment_model->add_patient_payment($params);
				 $this->session->set_flashdata('success', 'Payment Added to patient successfully');
                redirect('doctor/patient/bill/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/bill';
                $this->load->view('layouts/doctor/body',$data);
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
				$totalDays=abs(round($diff / 86400));
				$params['total_days'] = $totalDays;
				$loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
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
			     $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Added the package with packahe id:-{$package} and package:-{$pkgName} to patient id:-{$patientId} and Patient Name:-{$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Added','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
				}
				$this->session->set_flashdata('success', 'Package added to patient successfully');
                redirect('doctor/patient/package/'.$id);
            }else{
                $data['_view'] = 'doctor/patient/package';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

    }

	/**
     *  patient Package update
	 * @param $id - primary key to get record
	 *
     */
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
                  redirect('doctor/patient/package/'.$data['package']['patient_id']);
				}
			$data['_view'] = 'doctor/patient/package_form';
            $this->load->view('layouts/doctor/body',$data);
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
                    redirect('doctor/patient/diet/'.$id);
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
                 redirect('doctor/patient/diet/'.$id);
				 }else{
				  $this->session->set_flashdata('warning', 'Diet not added to this diagnosis');
                  redirect('doctor/patient/diet/'.$id);
				 }
				 }else{
				$this->session->set_flashdata('success', 'Patient Diet already Updated');
                redirect('doctor/patient/diet/'.$id);
				}
				}else{
				$this->session->set_flashdata('success', 'Please add Package before proceed Diet');
                redirect('doctor/patient/diet/'.$id);
				}
            }else{
			    $data['_view'] = 'doctor/patient/diet';
                $this->load->view('layouts/doctor/body',$data);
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
                 redirect('doctor/patient/diet/'.$patientID);


			 }else{
			  $this->Diet_model->update_patient_diet_byid($dietSave[1],$params);
			  $this->session->set_flashdata('success', 'Patient Diet updated successfully');
              redirect('doctor/patient/diet/'.$dietSave[0]);
			 }
            }else{
			    $data['_view'] = 'doctor/patient/diet_edit_form';
                $this->load->view('layouts/doctor/body',$data);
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
	    $loginUserID=$this->session->userdata('id');
		$totalTherapy = html_escape($this->input->post('total_therapy'));
		 $params_data = array(
				'doctor_id' => $this->input->post('doctor_id'),
				'total_therapy' => $this->input->post('total_therapy'),
				'service_category' => 'SERVICE',
				'service_id' => html_escape($this->input->post('therapy_id')),
				'therapist_id' => html_escape($this->input->post('therapist_id')),
				'doctor_remark' => html_escape($this->input->post('remark')),
				'time_slot' => $this->input->post('time_slot'),
		   );
		   $data['id'] = $id;
		   if(isset($id) && $id>0){
			   $patient_data = $this->Patient_model->get_patient_details($id);
			   if(isset($_POST) && count($_POST) > 0){
					$loginUserID=$this->session->userdata('id');
					$UserGroupID=$this->session->userdata('group_id');
				   for($i=0;$i<count($params_data['service_id']);$i++){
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
							 if($therapyID && $params['status']=='completed'){
								 $configArr = $this->Configuration_model->get_configuration();
								 if($configArr['sms']=='on'){
									 $getDetails=$this->Therapy_model->get_pateint_service_for_feedback($id,$therapyID);
									 $thpID=base64_encode($therapyID);
									 $feedbackLink=FRONT_WEB_URL.'/feedback/therapy/'.$thpID;
									 $shortLink=$this->shorturl->generateShortUrl($feedbackLink);
									 $patient_name=$getDetails['patient_name'];
									 $therapy_name=$getDetails['service_name'];
									 $message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
									 $mobile = $getDetails['contact_number'];
									 $tempId=1007493030384117193;
									 $sender = 'HIIMSH';
									 $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
								  }
							   }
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
				   redirect('doctor/patient/therapy/'.$id);
			   }else{
				   $data['patient'] = $patient_data;
				   $data['_view'] = 'doctor/patient/therapy';
				   $this->load->view('layouts/doctor/body',$data);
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
			 'therapy_date' => date('Y-m-d h:i:s'),
		);
		$patient_id=html_escape($this->input->post('patient_id'));
		$id=html_escape($this->input->post('cpmpleted_therapy_id'));

		if(isset($_POST) && count($_POST) > 0){
			$updStatus=$this->Patient_model->update_patient_service($id,$params);
			if($updStatus){
			//Admin logs start
			 $todayDate=date('Y-m-d h:i:s');
			 $patientId=$data['patient']['id'];
			 $patientName=$data['patient']['patient'];
			 $branchId=$data['patient']['branch_id'];
			 $uhid=$data['patient']['uhid'];
			 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been updated the therapy with packahe id:- and therapy name:-<b></b> to patient id:-{$patientId} and Patient Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
			 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient therapy updated','notes'=>$notes);
			 $this->Logs_model->write_logs($logData);
			  //Admin logs end
			}
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('doctor/patient/therapy/'.$patient_id);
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
			 'service_id' => html_escape($this->input->post('therapy_id')),
			 'therapist_id' => html_escape($this->input->post('therapist_id')),
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['therapy']=$this->Therapy_model->get_patient_service_byid($id);
		    if(isset($_POST) && count($_POST) > 0){
			$therapy=$this->Therapy_model->get_service($params['service_id']);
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
					 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient package Updated','notes'=>$notes);
					 $this->Logs_model->write_logs($logData);
					  //Admin logs end

					}
			 $this->session->set_flashdata('success', 'Patient therapy updated successfully');
			 redirect('doctor/patient/therapy/'.$data['therapy']['patient_id']);
		   }else{
		     $data['_view'] = 'doctor/patient/therapy_form';
             $this->load->view('layouts/doctor/body',$data);
            }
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
             $data['_view'] = 'doctor/patient/opd_details';
             $this->load->view('layouts/doctor/body',$data);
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
			$data['_view'] = 'doctor/patient/opd_medicine';
            $this->load->view('layouts/doctor/body',$data);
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
			$data['_view'] = 'doctor/patient/opd_report';
            $this->load->view('layouts/doctor/body',$data);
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
		 print_r($data['patient']);
     	 $data['id'] = $id;
		//update
         if(isset($id) && $id>0){
			$data['_view'] = 'doctor/patient/opd_bill';
            $this->load->view('layouts/doctor/body',$data);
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
        $data['patient'] = $this->Patient_model->get_doctor_daycare_patient();
        $data['_view'] = 'doctor/patient/daycare';
        $this->load->view('layouts/doctor/body',$data);
    }

	/**
     * Search daycare patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_daycare(){
		if($this->input->post()){

		 $this->session->unset_userdata('branch_id');
		 $this->session->unset_userdata('doctor_id');

		 $branch_id =$this->input->post('branch_id');
		 $_SESSION['branch_id'] = $branch_id;
		 $doctor_id =$this->input->post('doctor_id');
		 $_SESSION['doctor_id'] = $doctor_id;

		 $from_date =$this->input->post('from_date');
		 $to_date =$this->input->post('to_date');
		  $uhid =$this->input->post('uhid');
		}else{

		 $branch_id = $_SESSION['branch_id'];
		 $doctor_id = $_SESSION['doctor_id'];
		}

		$this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name');
        $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		if(!empty($branch_id))
        $this->db->where('patient.branch_id', $branch_id);
	    if(!empty($doctor_id))
        $this->db->where('patient.doctor_id', $doctor_id);
	    $this->db->where('patient.type','day_care');
		$this->db->where('patient.status','active');
		if(!empty($from_date)){
		 $this->db->where('patient.created_at >=', $from_date." 00:00:00");
		}
		if(!empty($to_date)){
		 $this->db->where('patient.created_at <=', $to_date." 23:59:59");
		}
		if(!empty($uhid)){
		 $this->db->where('patient.uhid', $uhid);
		}

		$this->db->order_by('patient.id', 'desc');

        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'doctor/patient/daycare';
        $this->load->view('layouts/doctor/body',$data);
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
			include(APPPATH.'views/doctor/patient/print_template.php');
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
                redirect('doctor/patient/revisit/'.$id);
            }else{
                $data['_view'] = 'doctor/patient/revisit';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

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
		redirect('doctor/patient/index');
    }


	 /**
     *  patient  List
     */
	 function discharge(){
	   if(isset($_POST) && count($_POST) > 0){
       $userId=$this->session->userdata('id');
       $group_id=$this->session->userdata('group_id');
       $patient_id=html_escape($this->input->post('patient_id'));

       $params = array(
			 'patient_id' => $patient_id,
			 'remark' => html_escape($this->input->post('discharge_remark')),
			 'discharged_by' => $userId,
			 'group_id' => $group_id,
		);
		$this->session->set_flashdata('success', 'Discharged patient updated successfully');
		redirect('doctor/patient/discharge');
		 }else{
			$data['patient']=$this->Patient_model->get_branch_doctor_discharge_patient();
			//print_r($data['patient']); die;
			$data['_view'] = 'doctor/patient/discharge';
			$this->load->view('layouts/doctor/body',$data);
		}

	 }

	 /**
     * Search discharge patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_discharge(){
		if($this->input->post()){
			$this->session->unset_userdata('key');
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');
			$key =$this->input->post('key');
			$_SESSION['key'] = $key;
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;

			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
			$uhid =$this->input->post('uhid');
		}else{
			$key = $_SESSION['key'];
			$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
		}


		$this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, patient.branch_id, patient.doctor_id,patient.patient_id,register.patient,register.gender,register.age,register.contact_number,register.city,register.state');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('registration register', 'register.id=patient.patient_id', 'left');
		if(!empty($branch_id))
        $this->db->where('patient.branch_id', $branch_id);
	    if(!empty($doctor_id))
        $this->db->where('patient.doctor_id', $doctor_id);

		if(!empty($from_date)){
		 $this->db->where('patient_discharge.created_at >=', $from_date." 00:00:00");
		}
		if(!empty($to_date)){
		 $this->db->where('patient_discharge.created_at <=', $to_date." 23:59:59");
		}
		if(!empty($uhid)){
		 $this->db->where('patient.uhid', $uhid);
		}

		$this->db->order_by('patient_discharge.id', 'desc');

        $data['patient'] = $this->db->get('patient_discharge')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}


		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'doctor/patient/discharge';
        $this->load->view('layouts/doctor/body',$data);
	}


	 /**
     *  discharge patient summary
     */
	function discharge_summary($id=-1){

        if(isset($id) && $id>0){

			$meta['isMeta'] = false;
			
			$data['patient'] = $this->Patient_model->get_discharge_patient_details($id);
			if( !$data['patient'] ){
				$data['patient'] = $this->Patient_model->get_ipd_discharge_patient_details($id);

				$patient = $this->db->select('*')->where(['post_id' => $id, 'meta_key' => 'doctor_discharge' ])
										->get('meta')->row_array();
				if($patient){
					$meta = json_decode($patient['meta_value'], true);
					$meta['isMeta'] = true;
					$data['patient'] = array_merge($data['patient'], $meta);
				}
			}

        	if(isset($_POST) && count($_POST) > 0){
				$params = $_POST;
				$params['discharge_time_pain']   = serialize($this->input->post('discharge_time_pain'));
				$params['dash_vidha_pariksha']   = serialize($this->input->post('dash_vidha_pariksha'));
				$params['condition_at_the_time'] = serialize($this->input->post('condition_at_the_time'));
				$params['status']                = 'completed';
				$params['discharge_date']        = date('Y-m-d', strtotime($_POST['discharge_date']));
				$data['id']                      = $id;
          		$params['vitals_parameters'] = serialize($this->input->post('vitals_parameters'));
				
				if( !$this->Patient_model->checkPatientDischargeExist($id) && !$meta['isMeta']  ){
					$session = $this->session->userdata();
					$params['patient_id'] = $id;
					$params['branch_id'] = $session['login_branch'];
					$params['uhid'] =  $this->input->post('uhid');
					$params['discharged_by'] = $session['id'];
					$params['group_id'] = $session['group_id'];
					$name = $params['name'];
					unset($params['name']);
					$this->db->insert('meta', [ 'post_id' => $id, 'meta_key' => 'doctor_discharge', 'meta_value' => json_encode($params) ] );
					//$patientRevID=$this->Patient_model->add_patient_discharge($params);
				}else{
					$this->db->where(['post_id' => $id, 'meta_key' => 'doctor_discharge' ])->update('meta', [ 'meta_value' => json_encode($params) ]);
					//$patientRevID=$this->Patient_model->update_patient_discharge($id,$params);
				}
				if($patientRevID){
					//Admin logs start
					$todayDate   =  date('Y-m-d h:i:s');
					$patientId   =  $id;
					$patientName =  $name;
					$branchId    =  getBranch();
					$uhid        =  $params['uhid'];
					$notes       = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Added discharge summary report for patient id:-$patientId and Patinet name:-<b>{$patientName}</b> created on Date:- {$todayDate}";
					$logData= [ 'branch_id' => $branchId, 'uhid' => $uhid, 
								'log_title' => 'Patient Discharge Summary', 'notes' => $notes ];
					$this->Logs_model->write_logs($logData);
					//Admin logs end
				}
        		$this->session->set_flashdata('success', 'Discharge Summary added to patient successfully');
            	/*redirect('doctor/patient/discharge_summary/'.$id);*/
            	redirect($_SERVER['HTTP_REFERER']);
            }else{
          		$data['_view'] = 'doctor/patient/discharge_form';
                $this->load->view('layouts/doctor/body',$data);
            }
		}
	}

	 function export_summary($id=-1){
		  $this->db->select('patient_discharge.*, patient.patient_id as registration_id,patient.doctor_id,patient.created_at as registration_date, registration.patient, registration.parent_name, registration.uhid, registration.gender, registration.age, registration.state, registration.city, registration.address,registration.pin_code, patient_room.floor_id, patient_room.room_id, patient_room.bed_number, registration.guardian_name, registration.guardian_medical_history ,registration.guardian_name2, registration.guardian_medical_history2, registration.spouse_name, registration.spouse_medical_history, patient_history.medicine_history,branch.name as branch_name,branch.phone_number as branch_phone,branch.address as branch_address,branch.state as branch_state,branch.district as branch_district,branch.tehsil as branch_tehsil,branch.area as branch_area,branch.pin_code as branch_pincode,doctor.name as opd_doctor_name');
		  $this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		  $this->db->join('appointment', 'appointment.id=patient.patient_opd_id', 'left');
		  $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
		  $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		  $this->db->join('patient_room', 'patient_room.patient_id=patient_discharge.patient_id', 'left');
		  $this->db->join('patient_history', 'patient_history.uhid=registration.uhid', 'left');
		  $this->db->join('branch', 'branch.id=patient.branch_id', 'left');
		  $this->db->where('patient_discharge.patient_id',$id);
	      $this->db->order_by('patient_discharge.id', 'desc');
	      $patient = $this->db->get('patient_discharge')->row_array();
		  //echo "<pre>";
		  //print_r($patient);
		  //die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/doctor/patient/print_summary.php');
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

	 /**
     *  doctor visit to patient and save visit report
	 * @param $id - primary key to get record
	 *
     */
	function nursing_note($id=-1){
	  $params = array(
			 'patient_from' => html_escape($this->input->post('patient_from')),
			 'on_examination' => html_escape($this->input->post('on_examination')),
			 'vitals' => html_escape($this->input->post('vitals')),
			 'therapy' => html_escape($this->input->post('therapy')),
			 'meals' => html_escape($this->input->post('meals')),
			 'medication' => html_escape($this->input->post('medication')),
			 'doctor_round' => html_escape($this->input->post('doctor_round')),
			 'current_status' => html_escape($this->input->post('current_status')),
			 'handover_to' => html_escape($this->input->post('handover_to')),
			 'new_order' => html_escape($this->input->post('new_order')),
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['patient'] = $this->Patient_model->get_patient_details($id);
		    if(isset($_POST) && count($_POST) > 0){
               if($params['vitals']=="PENDING"){
			   $params['vitals']=html_escape($this->input->post('vitals_specify'));
			   }
               if($params['therapy']=="PENDING"){
			   $params['therapy']=html_escape($this->input->post('therapy_specify'));
			   }
               if($params['medication']=="PENDING"){
			   $params['medication']=html_escape($this->input->post('medication_specify'));
			   }
               if($params['doctor_round']=="PENDING"){
			   $params['doctor_round']=html_escape($this->input->post('doctor_round_specify'));
			   }
			   $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    $params ['patient_id'] = $data['patient']['id'];
			    $NursingNoteID=$this->Nurse_model->add_nursing_note($params);
				 $this->session->set_flashdata('success', 'Nursing Note Added to patient successfully');
                redirect('doctor/patient/nursing_note/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/nursing_note';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

    }

	 /**
     *  doctor visit to patient and save visit report
	 * @param $id - primary key to get record
	 *
     */
	function nursing_note_edit($id=-1){
	  $params = array(
			 'patient_from' => html_escape($this->input->post('patient_from')),
			 'on_examination' => html_escape($this->input->post('on_examination')),
			 'vitals' => html_escape($this->input->post('vitals')),
			 'therapy' => html_escape($this->input->post('therapy')),
			 'meals' => html_escape($this->input->post('meals')),
			 'medication' => html_escape($this->input->post('medication')),
			 'doctor_round' => html_escape($this->input->post('doctor_round')),
			 'current_status' => html_escape($this->input->post('current_status')),
			 'handover_to' => html_escape($this->input->post('handover_to')),
			 'new_order' => html_escape($this->input->post('new_order')),
		);
		$data['id'] = $id;
		//update
        if(isset($id) && $id>0){
			$data['nursing_note'] = $this->Nurse_model->get_nursing_note_byid($id);
			//print_r($data['nursing_note']); die;
            $data['patient'] = $this->Patient_model->get_patient_details($data['nursing_note']['patient_id']);
		    if(isset($_POST) && count($_POST) > 0){
               if($params['vitals']=="PENDING"){
			   $params['vitals']=html_escape($this->input->post('vitals_specify'));
			   }
               if($params['therapy']=="PENDING"){
			   $params['therapy']=html_escape($this->input->post('therapy_specify'));
			   }
               if($params['medication']=="PENDING"){
			   $params['medication']=html_escape($this->input->post('medication_specify'));
			   }
               if($params['doctor_round']=="PENDING"){
			   $params['doctor_round']=html_escape($this->input->post('doctor_round_specify'));
			   }
			    $NursingNoteID=$this->Nurse_model->update_nursing_note($id,$params);
				 $this->session->set_flashdata('success', 'Nursing Note Updated Successfully');
                redirect('doctor/patient/nursing_note_edit/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/nursing_note_edit';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

    }

	/**
     *  per day doctor visit function
     */
	 function daily_visit(){
		$data['patient'] = $this->Patient_model->get_daily_doctor_visit();
		//echo "<pre>"; print_r($data['patient']); die;
		$data['_view'] = 'doctor/patient/daily_doctor_visit';
		$this->load->view('layouts/doctor/body',$data);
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
			  redirect('doctor/patient/index');
		  }

	    $data['patient']=$this->Patient_model->get_patient($pid);
        $data['_view'] = 'doctor/patient/ipd_Shift_process';
        $this->load->view('layouts/doctor/body',$data);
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

			  redirect('doctor/patient/daycare');
		  }
	    $data['patient']=$this->Patient_model->get_patient($pid);
        $data['_view'] = 'doctor/patient/daycare_Shift_process';
        $this->load->view('layouts/doctor/body',$data);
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
				$params['medicine_id'] = $medicine['medicine_id'];
				$params['medicine_name'] = $medicine['name'];
				$params['product_id'] = $medicine['product_id'];
				$params['patient_id'] = $id;
				$params['patient_type'] = $patient['type'];
				$params['added_by'] = $loginUserID;
				$params['group_id'] = $UserGroupID;
			    }
				$medicineID=$this->Medicine_model->add_open_patient_medicine($params);
				if($medicineID){
				  $dataStock=array("open_medicine_id"=>$medicine['id'],"qty"=>$params['qty']);
				  $this->Medicine_model->update_opent_medicine_stock($dataStock);
				  $this->session->set_flashdata('success', 'Open Medicine Added to patient successfully');
                  redirect('doctor/patient/medicine/'.$id);
                  }else{
				  $this->session->set_flashdata('error', 'Open Medicine Failed Add to patient');
                  redirect('doctor/patient/medicine/'.$id);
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
	  redirect('doctor/patient/medicine/'.$patientMedicineDetail['patient_id']);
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
			$data['medicine']=$this->Medicine_model->get_patient_open_medicine($id);
		    if(isset($_POST) && count($_POST) > 0){
			 $therapyStatus=$this->Medicine_model->update_patient_open_medicine($id,$params);
			 if($therapyStatus){
				 $this->session->set_flashdata('success', 'Patient Medicine updated successfully');
			     redirect('doctor/patient/medicine/'.$data['medicine']['patient_id']);
				}

		   }else{
             $data['_view'] = 'doctor/patient/open_medicine_form';
             $this->load->view('layouts/doctor/body',$data);
            }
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
				 $uhid=$data['patient']['uhid'];
				 $chiefComplaintName=$params['chief_complaint'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Added Patient history to patient uhid:-{$patientId} and patient name:- {$patientName} and added with chief complainet name:-{$chiefComplaintName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient History added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				 $this->session->set_flashdata('success', 'Patient History Added successfully');
                redirect('doctor/patient/history/'.$id);
            }else{
			    $data['_view'] = 'doctor/patient/history';
                $this->load->view('layouts/doctor/body',$data);
            }
        }

    }


    /**
	 * investigation required Page for this controller.
	 *@param $start - Starting of appointment table's  investigation required to get query
	 *
	 */
	function investigation_required($id)
	{
		// echo $id;
		// die;
		$data['patient']     = $this->Patient_model->get_investigation_required_detail($id);
		$data['_view']      = 'doctor/vopd/investigation_required';
		$this->load->view('layouts/doctor/body', $data);
	}

	/**
     * Save investigation required
	 *@param $id - primary key to update
	 *
     */
     function investigation_save($id=-1){
        	$patientId = html_escape($this->input->post('patient_id'));
        	$patient_name = html_escape($this->input->post('patient_name'));
          $patient_contact_number = html_escape($this->input->post('patient_contact_number'));
    	$params = array(
    		'patient_id' => html_escape($this->input->post('patient_id')),
    	    'uhid' => html_escape($this->input->post('uhid')),
    		'LFT' => serialize($this->input->post('LFT')),
    		'LP' => serialize($this->input->post('LP')),
    		'RT' => serialize($this->input->post('RT')),
    		'UE' => serialize($this->input->post('UE')),
    		'DIABETES' => serialize($this->input->post('DIABETES')),
    		'CARDIOLOGY' => serialize($this->input->post('CARDIOLOGY')),
    		'RAD' => serialize($this->input->post('RAD')),
    		'SE' => serialize($this->input->post('SE')),
            'GDI' => serialize($this->input->post('GDI')),
    		'HP' => serialize($this->input->post('HP')),
    		'ENDOCRINOLOGY' => serialize($this->input->post('ENDOCRINOLOGY')),
    		'SA' => serialize($this->input->post('SA')),
    		'NEUROLOGY' => serialize($this->input->post('NEUROLOGY')),
    		'HEMATOCRIT' => serialize($this->input->post('HEMATOCRIT')),
    		'DEFICIENCIES' => serialize($this->input->post('DEFICIENCIES')),
    		'TUBERCULOSIS' => serialize($this->input->post('TUBERCULOSIS')),
    		'ALLERGY' => serialize($this->input->post('ALLERGY')),
    		'TM' => serialize($this->input->post('TM')),
    		'RADIOLOGY' => serialize($this->input->post('RADIOLOGY')),
    		'remarks' => html_escape($this->input->post('remarks')),
    	);
    	$data['id'] = $id;
    	$check =$this->Patient_model->count_investigation_required($patientId);
    	// echo "count: ".$check;
    	// die;
    	if($check>0) {
    		$updateParams = array(
    		'LFT' => serialize($this->input->post('LFT')),
    		'LP' => serialize($this->input->post('LP')),
    		'RT' => serialize($this->input->post('RT')),
    		'UE' => serialize($this->input->post('UE')),
    		'DIABETES' => serialize($this->input->post('DIABETES')),
    		'CARDIOLOGY' => serialize($this->input->post('CARDIOLOGY')),
    		'RAD' => serialize($this->input->post('RAD')),
    		'SE' => serialize($this->input->post('SE')),
            'GDI' => serialize($this->input->post('GDI')),
    		'HP' => serialize($this->input->post('HP')),
    		'ENDOCRINOLOGY' => serialize($this->input->post('ENDOCRINOLOGY')),
    		'SA' => serialize($this->input->post('SA')),
    		'NEUROLOGY' => serialize($this->input->post('NEUROLOGY')),
    		'HEMATOCRIT' => serialize($this->input->post('HEMATOCRIT')),
    		'DEFICIENCIES' => serialize($this->input->post('DEFICIENCIES')),
    		'TUBERCULOSIS' => serialize($this->input->post('TUBERCULOSIS')),
    		'ALLERGY' => serialize($this->input->post('ALLERGY')),
    		'TM' => serialize($this->input->post('TM')),
    		'RADIOLOGY' => serialize($this->input->post('RADIOLOGY')),
    		'remarks' => html_escape($this->input->post('remarks')),
    	);
             if(isset($_POST) && count($_POST) > 0){
    		       $patient_id = $this->Patient_model->update_investigation_required($patientId,$updateParams);
    		       $configArr = $this->Configuration_model->get_configuration();
    				if ($configArr['sms'] == 'on') {
					$sender = 'HIIMSH';
                  	$investigationLink = FRONT_WEB_URL . '/Investigation/print_investigation_required/'.$patientId;
    				$shortLink = $this->shorturl->generateShortUrl($investigationLink,$sender);
    				$shortLink = $shortLink ? $shortLink : '';
    				//$message="Dear $patient_name Kindly get the details of Investigation to be done by Hiims doctor clicking on the Link $shortLink. Team Jeena Sikho lifecare Limited";
    				$message="Please view the investigation details advised by our doctor here: $shortLink - Jeena Sikho HiiMS";
					$mobile = $patient_contact_number;
    				$tempId=1777178653467265874;
    				
    				$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
    			}
    				$this->session->set_flashdata('success', 'Investigation Required Detail updated successfully');
                    redirect('doctor/vopd/video_detail/'.$patientId);
                }
    	} else {
    		if(isset($_POST) && count($_POST) > 0){
                  $patient_id = $this->Patient_model->add_investigation_required($params);
                  if($patient_id) {
                  	$configArr = $this->Configuration_model->get_configuration();
    				if ($configArr['sms'] == 'on') {
                  	$investigationLink = FRONT_WEB_URL . '/Investigation/print_investigation_required/'.$patientId;
    				$shortLink = $this->shorturl->generateShortUrl($investigationLink);
    				$shortLink = $shortLink ? $shortLink : '';
    				$message="Dear $patient_name Kindly get the details of Investigation to be done by Hiims doctor clicking on the Link $shortLink. Team Jeena Sikho lifecare Limited";
    				$mobile = $patient_contact_number;
    				$tempId=1007962491368348447;
    				$sender = 'HIIMSH';
    				$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
                  	$this->session->set_flashdata('success', 'investigation Required Added successfully');
                    redirect('doctor/vopd/video_detail/'.$patientId);
                  }
    	        }
             }
    	  }
        }


	    /**
     * print_investigation_required
	 * @param $export_type - PDF type
     */
	    function print_investigation_required($id){
	    ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');
		$patient=$this->Patient_model->get_investigation_required_detail($id);

		// get the HTML
		ob_start();
		include(APPPATH.'views/doctor/vopd/print_investigation_required.php');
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
				redirect('doctor/patient/panel_therapy/'.$id);
			}else{
				$data['_view'] = 'doctor/patient/panel_therapy';
				$this->load->view('layouts/doctor/body',$data);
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
				  $shortLink=$this->shorturl->generateShortUrl($feedbackLink);
				  $patient_name=$getDetails['patient_name'];
				  $therapy_name=$getDetails['therapy_name'];
				  $message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
				  $mobile = $getDetails['contact_number'];
				  $tempId=1007493030384117193;
				  $sender = 'HIIMSH';
				  //$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				}
		    }
			$this->session->set_flashdata('success', 'Patient therapy updated successfully');
			redirect('doctor/patient/panel_therapy/'.$patient_id);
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
			 redirect('doctor/patient/panel_therapy/'.$data['therapy']['patient_id']);
		   }else{
             $data['_view'] = 'doctor/patient/panel_therapy_form';
             $this->load->view('layouts/doctor/body',$data);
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
          redirect('doctor/patient/panel_therapy/'.$therapy['patient_id']);
         }
         else
         show_error('The therapy you are trying to delete does not exist.');
		}
    }

    function patient_visit(){
		$data['_view']      = 'doctor/patient/patient_visit';
		$this->load->view('layouts/doctor/body', $data);
	}

    function getPatientVisit(){
		$requestData = $_REQUEST;

		$selectedOption = $requestData['columns'][0]['search']['value'];

		$columns = [
			2 => 'registration.parent_name',
			3 => 'p.uhid',
			5 => 'registration.city',
			6 => 'registration.state',
		];

		$result = $this->Patient_model->getPatientVisit($requestData, $columns, $selectedOption);

		$data = [];
		if( $result['result'] ){
			foreach($result['result'] as $key => $value){
				$action = "<a href='javascript:;' patientuhid = '{$value['uhid']}' class='action-icon viewPatientVisit'><i class='zmdi zmdi-eye'></i></a>";
				$data[] = [
					($requestData['start'] + $key + 1 ),
					$value['parent_name'],
					$value['uhid'],
					$value['gender'],
					$value['city'],
					$value['state'],
					date('d M Y h:i A', strtotime($value['visit_date'])),
					$action

				];
			}
		}

		echo json_encode([
			"draw"            => intval( $requestData['draw'] ),
			"recordsTotal"    => intval( $result['total_record'] ),
			"recordsFiltered" => intval( $result['total_record'] ),
			"data"            => $data
		]);
	}

	function viewPatientVisit(){
		$data['details'] = $this->Patient_model->getPatientDetails(['p.uhid' => $_GET['uhid']]);
		$this->load->view('doctor/patient/patient_visit_detail', $data);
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
            $data['_view'] = 'doctor/patient/patient_pdf_file';
            $this->load->view('layouts/doctor/body',$data);
        } else {
          $this->session->set_flashdata('error', 'Invalid ID');
          $data['_view'] = 'doctor/patient/patient_pdf_file';
          $this->load->view('layouts/doctor/body',$data);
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
              $this->session->set_flashdata('error', 'In Valid file type. Valid are PDF');
              redirect('doctor/patient/patient_pdf_file/'.$id);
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
              redirect('doctor/patient/patient_pdf_file/'.$id);
            } else {
              $this->session->set_flashdata('error', 'File is too Large');
              redirect('doctor/patient/patient_pdf_file/'.$id);
            }
          }
        }

      }


      function discharge_patient_pdf_file($id=-1){
         $data['id'] = $id;
         if(isset($id) && $id>0){
             $data['patient'] = $this->Patient_model->get_patient_details($id);
             $data['_view'] = 'doctor/patient/discharge_patient_pdf_files';
             $this->load->view('layouts/doctor/body',$data);
         } else {
           $this->session->set_flashdata('error', 'Invalid ID');
           $data['_view'] = 'doctor/patient/discharge_patient_pdf_files';
           $this->load->view('layouts/doctor/body',$data);
         }
       }


      function edit_patient_pdf_file($id=-1) {
        $data['id'] = $id;
        if(isset($id) && $id>0){
            $data['patient_pdf_file'] = $this->Patient_model->edit_patient_pdf_file($id);
            $data['_view'] = 'doctor/patient/edit_patient_pdf_file';
            $this->load->view('layouts/doctor/body',$data);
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
                  $this->session->set_flashdata('error', 'In Valid file type. Valid are PDF');
                  redirect('doctor/patient/edit_patient_pdf_file/'.$id);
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
                  redirect('doctor/patient/edit_patient_pdf_file/'.$id);
                }
              }
              $addPatientPdfFile = $this->Patient_model->update_patient_pdf_file($id,$params);
              $oldFile = 'public/'.$patient_pdf_file['pdf_file'];
              unlink($oldFile);
              $this->session->set_flashdata('success', 'Patient PDF File Updated Successfully.');
              redirect('doctor/patient/edit_patient_pdf_file/'.$id);
          }
        }
      }
      
      
        
        
      
}
//End of Patient controller
