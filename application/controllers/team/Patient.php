<?php

 /**
 * Author: Amirul Momenin
 * Desc:Patient Controller
 *
 */
class Patient extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Logs_model');
		$this->load->model('Patient_model');
		$this->load->model('Branch_model');

		$this->load->model('Followup_model');
		$this->load->model('Registration_model');	
        $this->load->model('Diagnosis_model');	
        		$this->load->model('Patient_followup_logs_model');		

        if(!$this->session->userdata('validated')){
			redirect('team/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){		
        //$data['patient'] = $this->Followup_model->get_ipd_followup();
		$data['branchs'] 	 = $this->Branch_model->get_all_branch();

        $data['_view'] = 'team/patient/index';
        $this->load->view('layouts/team/body',$data);
    }
	
	function ipd_follow_up_datatable(){
		$columns = [
						0 => "empty_cell",
						1 => "check_id",
						2 => "id",
						3 => "uhid",
						4 => "patient",
						5 => "doctor",
						6 => "branch",
						7 => "address",
						8 => "phone",
						9 => "gender",
						10 => "age",
						11 => "bloodgroup",
						12 => "created_at"
					];
		$patients 		=  $this->Followup_model->get_ipd_follow_up_datatable($_REQUEST, $columns);
		$requestData 	=  $_REQUEST;
		$data			=  array();
		$i 				=  $requestData['start'];
		
		if( $patients['result'] ){

            foreach ($patients['result'] as $key => $value) {
				$i++;
				$nestedData['empty_cell']       =   '';
                $nestedData['check_id']         =  '<input type="checkbox" name="patient_status_change" value="'.$value['uhid'].'" />';
                $nestedData['id']               =   $i;
                $nestedData['uhid']             =   $value['uhid']?$value['uhid']:'';
                $nestedData['patient']    		=   $value['patient_name']?$value['patient_name']:'';
                $nestedData['doctor']           =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['branch']        	=   $value['branch_name']?$value['branch_name']:'';
                $nestedData['address']     		=   $value['address']?$value['address']:'';
				$nestedData['phone']      		=   $value['contact_number']?"XXXXX".substr($value['contact_number'], 5, 12):'';
                $nestedData['gender']      		=   $value['gender']?$value['gender']:'';
                $nestedData['age']         		=   $value['age']?$value['age']:'';
                $nestedData['bloodgroup']       =   $value['blood_group']?$value['blood_group']:'';
                $nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $data[]                         =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $patients['totalRecord'],
            "recordsFiltered" => $patients['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
		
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
        $data['_view'] = 'team/patient/details';
		}else{
		$data['_view'] = 'team/patient/daycare_details';	
		}
        $this->load->view('layouts/team/body',$data);
	}
	
	
	/**
     * Search patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search($start=0){
		if($this->input->post()){
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
		}	
		$this->db->select('patient.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state');
        $this->db->join('registration register', 'register.id=patient.patient_id', 'left'); 	 
	 	$this->db->where('patient.type', 'ipd');
		if(!empty($from_date)){
		 $this->db->where('patient.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('patient.created_at <=', $to_date." 23:59:59");	
		} 	
		$this->db->order_by('id', 'desc');
        $data['patient'] = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		
		$data['_view'] = 'team/patient/index';
        $this->load->view('layouts/team/body',$data);
	}
	
 

    /**
	 * List Page for Day care patirnt.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function daycare(){
        //$data['patient'] = $this->Followup_model->get_daycare_followup();
        $data['branchs'] 	 = $this->Branch_model->get_all_branch();
        $data['_view'] = 'team/patient/daycare';
        $this->load->view('layouts/team/body',$data);
    }
    
    function daycare_follow_up_datatable(){
		$columns = [
						0 => "empty_cell",
						1 => "check_id",
						2 => "id",
						3 => "uhid",
						4 => "patient",
						5 => "doctor",
						6 => "branch",
						7 => "address",
						8 => "phone",
						9 => "gender",
						10 => "age",
						11 => "bloodgroup",
						12 => "created_at"
					];
		$patients 		=  $this->Followup_model->get_daycare_follow_up_datatable($_REQUEST, $columns);
		$requestData 	=  $_REQUEST;
		$data			=  array();
		$i 				=  $requestData['start'];
		
		if( $patients['result'] ){

            foreach ($patients['result'] as $key => $value) {
				$i++;
				$nestedData['empty_cell']       =   '';
                $nestedData['check_id']         =  '<input type="checkbox" name="patient_status_change" value="'.$value['uhid'].'" />';
                $nestedData['id']               =   $i;
                $nestedData['uhid']             =   $value['uhid']?$value['uhid']:'';
                $nestedData['patient']    		=   $value['patient_name']?$value['patient_name']:'';
                $nestedData['doctor']           =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['branch']        	=   $value['branch_name']?$value['branch_name']:'';
                $nestedData['address']     		=   $value['address']?$value['address']:'';
				$nestedData['phone']      		=   $value['contact_number']?"XXXXX".substr($value['contact_number'], 5, 12):'';
                $nestedData['gender']      		=   $value['gender']?$value['gender']:'';
                $nestedData['age']         		=   $value['age']?$value['age']:'';
                $nestedData['bloodgroup']       =   $value['blood_group']?$value['blood_group']:'';
                $nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $data[]                         =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $patients['totalRecord'],
            "recordsFiltered" => $patients['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
		
	}
	
	/**
     * Search daycare patient
	 * @param $start - Starting of patient table's index to get query
     */
	function search_daycare(){
		if($this->input->post()){	
		$from_date =$this->input->post('from_date');
		$to_date =$this->input->post('to_date');
		
        $this->db->select('patient.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state');
        $this->db->join('registration register', 'register.id=patient.patient_id', 'left'); 			
	    $this->db->where('patient.type','day_care');
		if(!empty($from_date)){
		 $this->db->where('patient.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('patient.created_at <=', $to_date." 23:59:59");	
		}   
		$this->db->order_by('patient.id', 'desc');  
        $data['patient'] = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	
		$data['_view'] = 'team/patient/daycare';
        $this->load->view('layouts/team/body',$data);
		}
	}
	
	
		function lead_assign_to_agent(){
		if($this->input->post()){
		  $next_followup_date =$this->input->post('next_followup_date');
		  $patient_type =$this->input->post('patient_type');
		  $agent_id =$this->input->post('agent_id');
		  $patient_uhid =$this->input->post('sel_patient_uhid'); 
		  		  $reason =$this->input->post('reason');

          $patientUhidArr=explode(',',$patient_uhid);		
		  foreach($patientUhidArr as $uhidArr){
		    $param=array(
		    'uhid'=>$uhidArr,
		    'assign_user_id'=>$agent_id,
		    'patient_type' =>$patient_type,
			'status' =>'assigned',
		    );						
		    $followupID=$this->Followup_model->assign_follow_up_leads($param);
			if($followupID){
				$leadParam=array(
				'followup_id'=>$followupID,
				'uhid'=>$uhidArr,
				'followup_date'=>$next_followup_date,
				'status' =>'open',
				);			
				
				if(!empty($reason)){
			        $reason = $reason;
			        $status = 'reassigned';
			    }else{
			        $reason = '';
			        $status = 'assigned';

			    }
				$leadparam = [
				        'patient_followup_id'=>$followupID,
				        'uhid'=>$uhidArr,
				        'assign_date'=>$next_followup_date,
				        'remark'=>$reason,
				        'added_by'=>$UserloginID,
				        'assign_to'=>$agent_id,
				        'status'=>$status,
				    ];
				    
				$this->Followup_model->add_agent_lead($leadParam);
								    $this->Patient_followup_logs_model->add_followup_log($leadparam);

			}
		  }		 
		 $this->session->set_flashdata('success', 'Lead Assign to Agent successfully');
		 if($patient_type=='ipd')
          redirect('team/patient/index');
         else
   		 redirect('team/patient/daycare');	 
		
		}
		
	}
	
		   /**
	 * function list of all patient for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function list(){		
        $data['patient'] = $this->Registration_model->get_today_patient_list();
	    $data['_view'] = 'team/patient/list';
        $this->load->view('layouts/team/body',$data);
    }
	
		/**
     * Search patient list
	 * @param $start - Starting of patient table's index to get query
     */
	function search_list(){
		if($this->input->post()){	
		$from_date =$this->input->post('from_date');
		$to_date =$this->input->post('to_date');
	    $uhid =$this->input->post('uhid');
		$phone =$this->input->post('phone');	
       $this->db->select('registration.*,branch.name as branch_name,doctor.name as doctor_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'left');
		$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'left');
		if(!empty($from_date)){
		 $this->db->where('registration.created_at >=', $from_date." 00:00:00");	
		}
		if(!empty($to_date)){
		 $this->db->where('registration.created_at <=', $to_date." 23:59:59");	
		}   
		if(!empty($uhid)){
		 $this->db->where('registration.uhid', $uhid);	
		}
		if(!empty($phone)){
		 $this->db->where('registration.contact_number', $phone);	
		}
		$this->db->order_by('registration.id', 'desc');  
        $data['patient'] = $this->db->get('registration')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	
		$data['_view'] = 'team/patient/list';
        $this->load->view('layouts/team/body',$data);
		}
	}
	
		/**
     * Details patient
	 * @param $id - primary key to get record
	 *
     */
	function view($id){
        $data['patient'] = $this->Registration_model->get_patient_registration($id);
		$data['id'] = $id;
	    $data['_view'] = 'team/patient/reg_details';
	    $this->load->view('layouts/team/body',$data);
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
						if(!$this->upload->do_upload('report_image'))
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
        if(isset($id) && $id!=''){ 
			$data['patient'] = $this->Registration_model->get_active_patient_byuhid($id); 
			if(isset($_POST) && count($_POST) > 0){  
			   $reportDetail=$this->Diagnosis_model->get_medical_report_category_byid($params['report_category_id']);
			    $loginUserID=$this->session->userdata('id');
		        $UserGroupID=$this->session->userdata('group_id');	
				$params ['report_name'] = $reportDetail['category'];
				$params ['added_by'] = $loginUserID;
				$params ['group_id'] = $UserGroupID;
			    $params['patient_id'] = $data['patient']['id'];
				 $params['patient_uhid'] = $data['patient']['uhid'];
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
                redirect('team/patient/report/'.$id);
            }else{
			    $data['_view'] = 'team/patient/report';
                $this->load->view('layouts/team/body',$data);
            }
        } 
        
    }
    
    			/**
     *  patient form upload function by patient uhid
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
							redirect('team/patient/form/'.$id);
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
			$data['patient'] = $this->Registration_model->get_patient_registration_by_uhid($id); 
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
				 $patientName=$data['patient']['patient'];
				 $branchId=$data['patient']['branch_id'];
				 $uhid=$data['patient']['uhid'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been added Patient Form:- Patinet Name:-<b>{$patientName}</b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$uhid,'log_title'=>'Patient Report Added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				}
				$this->session->set_flashdata('success', 'patient Report Added successfully');
                redirect('team/patient/form/'.$id);
			   }else{
				$this->session->set_flashdata('success', 'No record found');
                redirect('team/patient/form/'.$id);   
			   }
            }else{
			    $data['_view'] = 'team/patient/patient_form';
                $this->load->view('layouts/team/body',$data);
            }
        } 
        
    }
	
}
//End of Follow up Patient controller