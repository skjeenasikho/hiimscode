<?php

 /**
 * Author: Amirul Momenin
 * Desc:Appointment Controller
 *
 */
class Registration extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Appointment_model');
		$this->load->model('Patient_model');
		$this->load->model('Registration_model');
		$this->load->model('Logs_model');	
		if(!$this->session->userdata('validated')){
				redirect('doctor/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function index(){ 
            $loginUserID=$this->session->userdata('id');	
	        @$regType=$_POST['type']; 		   		
		     $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient' => html_escape($this->input->post('prefix')).' '.html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('patient_age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'email_address' => html_escape($this->input->post('email_address')),
			'address' => html_escape($this->input->post('address')),
			'city' => html_escape($this->input->post('city')),
			'state' => html_escape($this->input->post('state')),
			'marital_status' => html_escape($this->input->post('marital_status')),
			'aadhar_card_no' => html_escape($this->input->post('aadhar_card_no')),
			'occupation' => html_escape($this->input->post('occupation')),
			'height' => html_escape($this->input->post('height')),
			'weight' => html_escape($this->input->post('weight')),
			'blood_group' => html_escape($this->input->post('bloodgroup')),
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
            'added_by'	=>$loginUserID,		
		    ); 			  	
		  if(isset($_POST) && count($_POST) > 0){ 
                $registration_id = $this->Registration_model->add_registration($params);
				 //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $patientId=$registration_id;
				 $patientName=$params['patient'];
				 $branchId=$params['branch_id'];
				 $uhid=$params['uhid'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been added Appointment with id:-{$patientId} and patient name:- {$patientName} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Appointment Patient Added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end		  
		     if($regType=='opd'){
                 $appointment = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => $registration_id,
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'doctor_fee' => html_escape($this->input->post('doctor_fee')),
					'entry_fee' => html_escape($this->input->post('intry_fee')),
					'date_app' => html_escape($this->input->post('date_app')),
					'time_slot' => html_escape($this->input->post('time_slot')),
					'blood_pressure' => html_escape($this->input->post('blood_pressure')),
					'sugar_level' => html_escape($this->input->post('sugar_level')),
					'temperature' => html_escape($this->input->post('temperature')),
					'remark' => html_escape($this->input->post('remarks')),
					'added_by'	=>$loginUserID,	
					); 					 
			    $appointment_id = $this->Appointment_model->add_appointment($appointment);
              }else{
			    $patient = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => $registration_id,
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'entry_fee' => html_escape($this->input->post('intry_fee')),
					'remark' => html_escape($this->input->post('remarks')),
					'type' => html_escape($this->input->post('type')),
					'added_by'	=>$loginUserID,	
					); 	
               $patient_id = $this->Patient_model->add_patient($patient);
              }
			 if($registration_id){
			  $this->session->set_flashdata('success', 'Your registration has been successfully created');
			  redirect('doctor/registration/index');
			 }else{
			  $this->session->set_flashdata('error', 'Error! Please try again');
			  redirect('doctor/registration/index');
			 }
		}else{  
			$data['_view'] = 'doctor/registration/index';
			$this->load->view('layouts/doctor/body',$data);
		}
		
        
    } 
	
	
	function patient(){ 
	     $contactNumber=$this->uri->segment('4'); 
	     $data['patient'] = $this->Registration_model->get_exist_registration($contactNumber);
		 $data['_view'] = 'doctor/registration/revisit';
		 $this->load->view('layouts/doctor/body',$data);
	}
	

function add_revisit_appointment($id=-1){
	 $loginUserID=$this->session->userdata('id');
	 $params = array(
			 'patient_id' => $id,
			 'branch_id' => html_escape($this->input->post('branch_id')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'doctor_fee' => html_escape($this->input->post('doctor_fee')),			 
			 'entry_fee' => html_escape($this->input->post('entry_fee')),
			 'date_app' => html_escape($this->input->post('date_app')),			 
			 'date_app' => html_escape($this->input->post('date_app')),
			 'time_slot' => html_escape($this->input->post('time_slot')),
			 'blood_pressure' => html_escape($this->input->post('blood_pressure')),
			 'sugar_level' => html_escape($this->input->post('sugar_level')),
			 'temperature' => html_escape($this->input->post('temperature')),
			 'remark' => html_escape($this->input->post('remark')),
			 'added_by'	=>$loginUserID,	
		);
		 $data['id'] = $id;
	    if(isset($id) && $id>0){
		   if(isset($_POST) && count($_POST) > 0){
			    $this->Appointment_model->add_appointment($params);
				 $this->session->set_flashdata('success', 'Appointment Added to Patient successfully');
                 redirect('doctor/registration/index');
            }else{
				$this->session->set_flashdata('error', 'Error! please try again');
			    redirect('doctor/registration/index');
                $this->load->view('layouts/doctor/body',$data);
            }
        } 
	
}

function add_revisit_patient($id=-1){
	    $loginUserID=$this->session->userdata('id');
	    $params = array(
			 'patient_id' => $id,
			 'branch_id' => html_escape($this->input->post('branch_id')),
			 'doctor_id' => html_escape($this->input->post('doctor_id')),
			 'entry_fee' => html_escape($this->input->post('entry_fee')),
			 'type' => html_escape($this->input->post('patient_type')),			 
			 'remark' => html_escape($this->input->post('remark')),
			 'added_by'	=>$loginUserID,	
		);
		 $data['id'] = $id;
	    if(isset($id) && $id>0){
		   if(isset($_POST) && count($_POST) > 0){
			    $this->Patient_model->add_patient($params);
				 $this->session->set_flashdata('success', 'Patient Added successfully');
                 redirect('doctor/registration/index');
            }else{
				$this->session->set_flashdata('error', 'Error! please try again');
			    redirect('doctor/registration/index');
                $this->load->view('layouts/doctor/body',$data);
            }
        } 	
     }

     function revisit_update($id=-1){
       $params = array(
			'patient' => html_escape($this->input->post('patient')),
			'doctor_id' => html_escape($this->input->post('doctor_id')),
			'parent_name' => html_escape($this->input->post('parent_name')),
			'gender' => html_escape($this->input->post('gender')),
			'age' => html_escape($this->input->post('patient_age')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'email_address' => html_escape($this->input->post('email_address')),
			'address' => html_escape($this->input->post('address')),
			'city' => html_escape($this->input->post('city')),
			'state' => html_escape($this->input->post('state')),
			'marital_status' => html_escape($this->input->post('marital_status')),
			'aadhar_card_no' => html_escape($this->input->post('aadhar_card_no')),
			'occupation' => html_escape($this->input->post('occupation')),
			'height' => html_escape($this->input->post('height')),
			'weight' => html_escape($this->input->post('weight')),
			'blood_group' => html_escape($this->input->post('bloodgroup')),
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
			$data['id'] = $id;
           if(isset($id) && $id>0){
		     if(isset($_POST) && count($_POST) > 0){
			    $this->Registration_model->update_registration($id,$params);
				 $this->session->set_flashdata('success', 'Patient  Detail updated successfully');
                 redirect('doctor/registration/index');
            }else{
				$this->session->set_flashdata('error', 'Error! please try again');
			    redirect('doctor/registration/index');
                $this->load->view('layouts/doctor/body',$data);
            }
        } 			
	 }		 
}
//End of Registration controller