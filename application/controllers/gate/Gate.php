<?php 
class Gate extends CI_Controller{

    protected $views = [
        'patient'           => 'gate/patient_form',
        'oldpatient'        => 'gate/old_patient_form',
        'patientvisitor'    => 'gate/patient_visitor',
        'ipdpatient'        => 'gate/patient_ipd',
        'otherpatient'      => 'gate/patient_other',
    ];

    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
        $this->load->library('sendsmslib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Room_model');
		$this->load->model('Beds_model');
        $this->load->model('Patient_model');
		$this->load->model('Room_model');
    	$this->load->model('Branch_model');
        $this->load->model('Visitor_model');
        $this->load->model('Registration_model');
        $this->load->model('Token_counter_model');
        $this->load->model('Patient_entry_model');
        $this->load->model('Configuration_model');
        $this->load->library('S3buckets');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}       	
    } 
	
    /*== patient page ===*/
    function index(){
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('patient', 'Patient', 'required');

        if ($this->form_validation->run() == FALSE) {
            $datas['_view'] = 'gate_homepage';
			$this->load->view('layouts/admin/gate_body',$datas);
        } else {
            $patientData = $this->input->post('patient');
            $vehiclePhoto = $_FILES['vehiclePhoto'];
            $aadharPhoto = $_FILES['aadharPhoto'];        

            if (isset($this->views[$patientData])) {
                $data['_view'] = $this->views[$patientData];
            }
            $this->load->view('layouts/admin/gate_body',$data);
        }    
    }

    public function check_register_patient_exists(){
	    $branchId=$this->session->userdata('login_branch');
		$contact_number =$this->input->get('contact_number');
		$this->db->select('registration.id as pid, registration.uhid, registration.patient, registration.contact_number,registration.age,registration.pin_code,registration.address,registration.area_id,registration.area,registration.tehsil,registration.city,registration.state,registration.country,registration.marital_status,registration.aadhar_card_no,registration.occupation,registration.patient_type,registration.email_address, DATE_FORMAT(registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
	    $this->db->where('contact_number',$contact_number);
		$result = $this->db->get('registration')->result_array();
         
        if(empty($result)){
		    $this->db->select('user_leads.id as user_lead_id, user_leads.uhid, user_leads.patient_name as patient, user_leads.contact_number, user_leads.age, user_leads.pin_code, user_leads.address, user_leads.area_id, user_leads.area, user_leads.tehsil, user_leads.city, user_leads.state, user_leads.country, user_leads.patient_type, branch.name as branch_name');
	        $this->db->join('branch', 'branch.id=user_leads.branch_id', 'LEFT');
            $this->db->where('contact_number',$contact_number);
		    $this->db->where('user_leads.status','active');
	        $result = $this->db->get('user_leads')->row_array();
            if(!empty($result)){
                if (
                    empty($result['country']) || 
                    empty($result['state']) || 
                    empty($result['city']) || 
                    empty($result['tehsil']) || 
                    empty($result['area'])
                ){
                    $rst = $this->get_detail_by_pincode_prebooking($result['pin_code']);
                    
                    $result['state'] =  $rst['state_name'];
                    $result['city'] =   $rst['districts_name'];
                    $result['tehsil'] = $rst['tehsil_name'];
                    $result['area'] =   $rst['name'];
                }
            }
            if(empty($result)){
                $this->db->select('pre_booking.id as pre_booking_id, pre_booking.uhid, pre_booking.patient, pre_booking.contact_number, pre_booking.age, pre_booking.pin_code, pre_booking.address, pre_booking.area_id, pre_booking.area, pre_booking.tehsil, pre_booking.city, pre_booking.state, pre_booking.country, pre_booking.marital_status, pre_booking.email_address, pre_booking.patient_type, branch.name as branch_name');
                $this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
                $this->db->where('pre_booking.contact_number',$contact_number);
			    $this->db->where('pre_booking.branch_id',$branchId);
                $this->db->where('pre_booking.status','active');
                $result = $this->db->get('pre_booking')->row_array();
                if(!empty($result)){
                    if (
                        empty($result['country']) || 
                        empty($result['state']) || 
                        empty($result['city']) || 
                        empty($result['tehsil']) || 
                        empty($result['area'])
                    ){
                        $rst = $this->get_detail_by_pincode_prebooking($result['pin_code']);
                        
                        $result['state'] =  $rst['state_name'];
                        $result['city'] =   $rst['districts_name'];
                        $result['tehsil'] = $rst['tehsil_name'];
                        $result['area'] =   $rst['name'];
                    }
                }

	        }
		}
		echo json_encode($result);
	}

    public function check_register_patient_exists_aadhar(){
	    $branchId=$this->session->userdata('login_branch');
		$aadhar_card_no =$this->input->get('aadhar_card_no');
		$this->db->select('registration.id as pid, registration.uhid, registration.patient, registration.contact_number,registration.age,registration.pin_code,registration.address,registration.area_id,registration.area,registration.tehsil,registration.city,registration.state,registration.country,registration.marital_status,registration.aadhar_card_no,registration.occupation,registration.patient_type,registration.email_address, DATE_FORMAT(registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
	    $this->db->where('aadhar_card_no',$aadhar_card_no);
		$result = $this->db->get('registration')->result_array();
		echo json_encode($result);
	}
    
    public function check_register_patient_exists_uhid(){
	    $branchId=$this->session->userdata('login_branch');
		$uhid =$this->input->get('uhid');
		$this->db->select('registration.id as pid, registration.uhid, registration.patient, registration.contact_number,registration.age,registration.pin_code,registration.address,registration.area_id,registration.area,registration.tehsil,registration.city,registration.state,registration.country,registration.marital_status,registration.aadhar_card_no,registration.occupation,registration.patient_type,registration.email_address, DATE_FORMAT(registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT');
	    $this->db->where('uhid',$uhid);
		$result = $this->db->get('registration')->result_array();
        if(empty($result)){
		    $this->db->select('id');
	        $this->db->where('uhid',$uhid);
		    $this->db->where('status','active');
	        $result = $this->db->get('user_leads')->row_array();
            if(empty($result)){
                $this->db->select('id as pre_booking_id');
                $this->db->where('uhid',$uhid);
			    $this->db->where('branch_id',$branchId);
                $this->db->where('status','active');
                $result = $this->db->get('pre_booking')->row_array();
	        }
        }    
		echo json_encode($result);
	}

    public function check_register_patient_exists_bookingID(){
	    $branchId=$this->session->userdata('login_branch');
		$booking_id =$this->input->get('booking_id');
		$this->db->select('pre_booking.id as pre_booking_id, pre_booking.uhid, pre_booking.patient, pre_booking.contact_number,pre_booking.age,pre_booking.pin_code,pre_booking.address,pre_booking.area_id,pre_booking.area,pre_booking.tehsil,pre_booking.city,pre_booking.state,pre_booking.country,pre_booking.marital_status,pre_booking.patient_type,pre_booking.email_address, DATE_FORMAT(pre_booking.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
	    $this->db->where('pre_booking.id',$booking_id);
		$result = $this->db->get('pre_booking')->row_array();
        
        if (
            empty($result['country']) || 
            empty($result['state']) || 
            empty($result['city']) || 
            empty($result['tehsil']) || 
            empty($result['area'])
        ){
            $rst = $this->get_detail_by_pincode_prebooking($result['pin_code']);
            
            $result['state'] =  $rst['state_name'];
            $result['city'] =   $rst['districts_name'];
            $result['tehsil'] = $rst['tehsil_name'];
            $result['area'] =   $rst['name'];
        }

		echo json_encode([$result]);
	}

    /*public function check_register_patient_exists_referralID(){
	    $branchId=$this->session->userdata('login_branch');
		$referral_id =$this->input->get('referral_id');
		$this->db->select('user_leads.id as user_lead_id, user_leads.patient_name as patient, user_leads.contact_number, user_leads.age, user_leads.pin_code, user_leads.address, user_leads.area_id, user_leads.area, user_leads.tehsil, user_leads.city, user_leads.state, user_leads.country, user_leads.patient_type, DATE_FORMAT(user_leads.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'LEFT');
	    $this->db->where('user_leads.id',$referral_id);
		$result = $this->db->get('user_leads')->row_array();

		echo json_encode([$result]);
	}*/

    public function get_detail_by_pincode_prebooking($pinCode){
	    
	    $this->db->select('area.*, tehsil.name as tehsil_name,districts.id as district_id,districts.name as districts_name,states.id as state_id,states.name as state_name');
	    $this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->where('area.pincode', $pinCode);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('area')->result_array();
		 if(!empty($pinCodeArr)){
		   $finalArray=array();
		   $finalArray['area']=$pinCodeArr;
		   $districtsArry=$this->get_districts_by_state_id_pre($pinCodeArr[0]['state_id']);
		   $tehsilArry=$this->get_tehsil_by_district_id_pre($pinCodeArr[0]['district_id']);
		   $finalArray['districts']=$districtsArry;
		   $finalArray['tehsil']=$tehsilArry;
		   return $finalArray['area'][0];
		 }else{
		  return false;
		 }
    }

    public function get_districts_by_state_id_pre($state_id){
	    $this->db->select('districts.*');
	 	$this->db->where('state_id', $state_id);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('districts')->result_array();
		return $pinCodeArr;
    }

	public function get_tehsil_by_district_id_pre($district_id){
	    $this->db->select('tehsil.*');
	 	$this->db->where('district_id', $district_id);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('tehsil')->result_array();
		return $pinCodeArr;
    }

    /*== Adding Data for New patient and revisit ===*/    
    function addRegistrationDataFromGate(){

        $passportNo = $this->input->post('passport_number');
        $nationalId = $this->input->post('national_id');

        $this->load->library('form_validation');
        $this->form_validation->set_rules('patient_name', 'Patient Name', 'required');
        $this->form_validation->set_rules('contact_number', 'Contact Number', 'required');
        $this->form_validation->set_rules('patient_age', 'Patient age', 'required');
        $this->form_validation->set_rules('address', 'Address', 'required');
        if(!isset($passportNo) || !isset($nationalId)){
            $this->form_validation->set_rules('aadhar_card_no', 'Aadhar Card No', 'required');
            $this->form_validation->set_rules('pin_code', 'Pincode', 'required');
            $this->form_validation->set_rules('city', 'City', 'required');
            $this->form_validation->set_rules('tehsil', 'Tehsil', 'required');
            $this->form_validation->set_rules('state', 'State', 'required');
            $this->form_validation->set_rules('country', 'Country', 'required');
        }

        if ($this->form_validation->run() == FALSE) {
            $datas['_view'] = $this->views['patient'];
			$this->load->view('layouts/admin/gate_body',$datas);
        } else {

            $vehicleUrl = '';
            if($_FILES['vehicle_photo']['name']){
                $awsFolder='hiims/gate/';
                $uploadedFilePath = $_FILES['vehicle_photo']['tmp_name']; 
                $fileName = $_FILES['vehicle_photo']['name'];
                $response = $this->s3buckets->uploadS3Buckets($uploadedFilePath,$fileName,$awsFolder);
                if($response->success==1){
                    $vehicleUrl = $response->data->s3Url;
                }
            }

            $aadharUrl = '';
            if($_FILES['aadhar_photo']['name']){
                $awsFolder='hiims/gate/';
                $uploadedFilePath = $_FILES['aadhar_photo']['tmp_name']; 
                $fileName = $_FILES['aadhar_photo']['name'];
                $response = $this->s3buckets->uploadS3Buckets($uploadedFilePath,$fileName,$awsFolder);
                if($response->success==1){
                    $aadharUrl = $response->data->s3Url;
                }
            }

            $formType = $this->input->post('formType');
            $branchId = $this->session->userdata('login_branch');
            
            $patient_token = '';
            $digital_pass = '';
            $registration_number = '';
            $visitor_type = '';

             /*== Get last number for revisit ==*/
            /*$this->db->select('last_number');
            $this->db->where('type_code', 'REG');
            $result_tokenCounter_reg = $this->db->get('token_counters')->row_array();*/
            $regtoken = $this->token_create_code_type('REG');
            $registration_number = 'REG' . ($regtoken);

            if($formType == 'revisit'){

                /*== Get last number for revisit ==*/
                /*$this->db->select('last_number');
                $this->db->where('type_code', 'RP');
                $result_tokenCounter = $this->db->get('token_counters')->row_array();*/
                $rptoken = $this->token_create_code_type('RP');
                
                $patient_token = 'RP' . ($rptoken);
                $visitor_type = 'Revisit Patient';

                $data_revisit = 
                    [
                        'branch_id' => $branchId,
                        'name' => trim($this->input->post('patient_name')),
                        'age' => trim($this->input->post('patient_age')),
                        'contact_no' => trim($this->input->post('contact_number')),
                        'email_address' => trim($this->input->post('email_address')),
                        'pin_code' => trim($this->input->post('pin_code')),
                        'patient_address' => trim($this->input->post('address')),
                        'area' => trim($this->input->post('area')),
                        'tehsil' => trim($this->input->post('tehsil')),
                        'city' => trim($this->input->post('city')),
                        'patient_state' => trim($this->input->post('state')),
                        'country' => trim($this->input->post('country')),
                        'marital_status' => trim($this->input->post('marital_status')),
                        'aadhar_card_no' => trim($this->input->post('aadhar_card_no')),
                        'occupation' => trim($this->input->post('occupation')),
                        'patient_type' => trim($this->input->post('patient_type')),
                        'aadhar_photo' => $aadharUrl,
                        'vehicle_photo' => $vehicleUrl,
                        'token' => $patient_token,
                        'register_token' => $registration_number,
                        'entry_type' => 'new',
                        'nationality' => trim($this->input->post('nationality')),
                        'passport_number' => trim($this->input->post('passport_number')),
                        'national_id' => trim($this->input->post('national_id')),
                        'visit_type' => $visitor_type
                    ];

                $this->Patient_entry_model->insert_patientEntry($data_revisit);
                
                $patient_id = $this->db->insert_id();

                /*== SMS ==*/
                $patient_token;
                $patient_id;

                $configArr = $this->Configuration_model->get_configuration();
                if($configArr['sms']=='on'){
				    $tokenNumber = $patient_token;
					$patientName = $data_revisit['name'];
                    $udih = '';
					//$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					$message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					$mobile = $data_revisit['contact_no'];
					$tempId = 1777178713667400790;
					$sender = 'HIIMSH';
					@$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
				}

                /*=== Updating Token Counter ==*/
                /*$this->db->set('last_number', $result_tokenCounter['last_number'] + 1);
                $this->db->where('type_code', 'RP');
                $this->db->update('token_counters');*/

            }else if($formType == 'prebooking'){

                /*== Get last number for revisit ==*/
                /*$this->db->select('last_number');
                $this->db->where('type_code', 'PB');
                $result_tokenCounter = $this->db->get('token_counters')->row_array();*/
                $pbtoken = $this->token_create_code_type('PB');
                
                $patient_token = 'PB' . ($pbtoken);
                $visitor_type = 'Prebooking Patient';

                $data_prebooking = 
                    [
                        'branch_id' => $branchId,
                        'name' => trim($this->input->post('patient_name')),
                        'age' => trim($this->input->post('patient_age')),
                        'contact_no' => trim($this->input->post('contact_number')),
                        'email_address' => trim($this->input->post('email_address')),
                        'pin_code' => trim($this->input->post('pin_code')),
                        'patient_address' => trim($this->input->post('address')),
                        'area' => trim($this->input->post('area')),
                        'tehsil' => trim($this->input->post('tehsil')),
                        'city' => trim($this->input->post('city')),
                        'patient_state' => trim($this->input->post('state')),
                        'country' => trim($this->input->post('country')),
                        'marital_status' => trim($this->input->post('marital_status')),
                        'aadhar_card_no' => trim($this->input->post('aadhar_card_no')),
                        'occupation' => trim($this->input->post('occupation')),
                        'patient_type' => trim($this->input->post('patient_type')),
                        'aadhar_photo' => $aadharUrl,
                        'vehicle_photo' => $vehicleUrl,
                        'token' => $patient_token,
                        'register_token' => $registration_number,
                        'entry_type' => 'new',
                        'nationality' => trim($this->input->post('nationality')),
                        'passport_number' => trim($this->input->post('passport_number')),
                        'national_id' => trim($this->input->post('national_id')),
                        'visit_type' => $visitor_type
                    ];
                
                $this->Patient_entry_model->insert_patientEntry($data_prebooking);
                
                $patient_id = $this->db->insert_id();               

                /*== SMS ==*/
                $patient_token;
                $patient_id;
                $configArr = $this->Configuration_model->get_configuration();
                if($configArr['sms']=='on'){
				    $tokenNumber = $patient_token;
					$patientName = $data_prebooking['name'];
                    $udih = '';
					//$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					$message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					$mobile = $data_prebooking['contact_no'];
					$tempId = 1777178713667400790;
					$sender = 'HIIMSH';
					@$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
				}

                /*=== Updating Token Counter ==*/
                /*$this->db->set('last_number', $result_tokenCounter['last_number'] + 1);
                $this->db->where('type_code', 'PB');
                $this->db->update('token_counters');*/

            }else if($formType == 'referral'){

                /*== Get last number for revisit ==*/
                /*$this->db->select('last_number');
                $this->db->where('type_code', 'RLP');
                $result_tokenCounter = $this->db->get('token_counters')->row_array();*/
                $rlptoken = $this->token_create_code_type('RLP');
                
                $patient_token = 'RLP' . ($rlptoken);
                $visitor_type = 'Referral Patient';

                $data_referral = 
                    [
                        'branch_id' => $branchId,
                        'name' => trim($this->input->post('patient_name')),
                        'age' => trim($this->input->post('patient_age')),
                        'contact_no' => trim($this->input->post('contact_number')),
                        'email_address' => trim($this->input->post('email_address')),
                        'pin_code' => trim($this->input->post('pin_code')),
                        'patient_address' => trim($this->input->post('address')),
                        'area' => trim($this->input->post('area')),
                        'tehsil' => trim($this->input->post('tehsil')),
                        'city' => trim($this->input->post('city')),
                        'patient_state' => trim($this->input->post('state')),
                        'country' => trim($this->input->post('country')),
                        'marital_status' => trim($this->input->post('marital_status')),
                        'aadhar_card_no' => trim($this->input->post('aadhar_card_no')),
                        'occupation' => trim($this->input->post('occupation')),
                        'patient_type' => trim($this->input->post('patient_type')),
                        'aadhar_photo' => $aadharUrl,
                        'vehicle_photo' => $vehicleUrl,
                        'token' => $patient_token,
                        'register_token' => $registration_number,
                        'entry_type' => 'new',
                        'nationality' => trim($this->input->post('nationality')),
                        'passport_number' => trim($this->input->post('passport_number')),
                        'national_id' => trim($this->input->post('national_id')),
                        'visit_type' => $visitor_type
                    ];
                
                $this->Patient_entry_model->insert_patientEntry($data_referral);
                
                $patient_id = $this->db->insert_id();               

                /*== SMS ==*/
                $patient_token;
                $patient_id;
                $configArr = $this->Configuration_model->get_configuration();
                if($configArr['sms']=='on'){
				    $tokenNumber = $patient_token;
					$patientName = $data_referral['name'];
                    $udih = '';
					//$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					$message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					$mobile = $data_referral['contact_no'];
					$tempId = 1777178713667400790;
					$sender = 'HIIMSH';
					@$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
				}

                /*=== Updating Token Counter ==*/
                /*$this->db->set('last_number', $result_tokenCounter['last_number'] + 1);
                $this->db->where('type_code', 'RLP');
                $this->db->update('token_counters');*/

            }else{
                $panelArr = $this->Branch_model->get_specific_panel(['Normal', 'TPA (Private Insurance)']);
                $panelArr = array_column($panelArr, 'name');

                /*$exitsPatientType = ['CGHS','DGHS','CAPF','RGHS','NDMC','DJB','DDA','Punjab Govt Employees','Himachal Govt Employees','BIS','CWC','CBSE','Air India','MMTC','ECHS'];*/
                
                $exitsPatientType = $panelArr;
                $exitsPatientTypeTPA = ['TPA (Private Insurance)'];
                if(in_array($this->input->post('patient_type'), $exitsPatientType)){
                    $formType = 'GEP';
                    $vname = 'Govt Empanelment Patient';
                }else if(in_array($this->input->post('patient_type'), $exitsPatientTypeTPA)){
                    $formType = 'TPA';
                    $vname = 'TPA Patient';
                }else{
                    $formType = 'NP';
                    $vname = 'New Patient';
                }

                /*== Get last number for revisit ==*/
                /*$this->db->select('last_number');
                $this->db->where('type_code', $formType);
                $result_tokenCounter = $this->db->get('token_counters')->row_array();*/
                $geptpanptoken = $this->token_create_code_type($formType);
                
                $patient_token = $formType . ($geptpanptoken);
                $visitor_type = $vname;

                $data_new = 
                    [
                        'branch_id' => $branchId,
                        'name' => trim($this->input->post('patient_name')),
                        'age' => trim($this->input->post('patient_age')),
                        'contact_no' => trim($this->input->post('contact_number')),
                        'email_address' => trim($this->input->post('email_address')),
                        'pin_code' => trim($this->input->post('pin_code')),
                        'patient_address' => trim($this->input->post('address')),
                        'area' => trim($this->input->post('area')),
                        'tehsil' => trim($this->input->post('tehsil')),
                        'city' => trim($this->input->post('city')),
                        'patient_state' => trim($this->input->post('state')),
                        'country' => trim($this->input->post('country')),
                        'marital_status' => trim($this->input->post('marital_status')),
                        'aadhar_card_no' => trim($this->input->post('aadhar_card_no')),
                        'occupation' => trim($this->input->post('occupation')),
                        'patient_type' => trim($this->input->post('patient_type')),
                        'aadhar_photo' => $aadharUrl,
                        'vehicle_photo' => $vehicleUrl,
                        'token' => $patient_token,
                        'register_token' => $registration_number,
                        'entry_type' => 'new',
                        'nationality' => trim($this->input->post('nationality')),
                        'passport_number' => trim($this->input->post('passport_number')),
                        'national_id' => trim($this->input->post('national_id')),
                        'visit_type' => $visitor_type
                    ];
                
                $this->Patient_entry_model->insert_patientEntry($data_new);
                
                $patient_id = $this->db->insert_id();                

                /*== SMS ==*/
                $patient_token;
                $patient_id;
                $configArr = $this->Configuration_model->get_configuration();
                if($configArr['sms']=='on'){
				    $tokenNumber = $patient_token;
					$patientName = $data_new['name'];
                    $udih = '';
					//$message="Dear $patientName your registration has been done, unique UHID number is $udih. Your token number is $tokenNumber please wait for your number thanks. Hiims.";
					$message="Your registration has been done. UHID No. $udih and Token No. $tokenNumber. Please wait for your number - Jeena Sikho HiiMS";
					$mobile = $data_new['contact_no'];
					$tempId = 1777178713667400790;
					$sender = 'HIIMSH';
					@$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
				}

                /*=== Updating Token Counter ==*/
                /*$this->db->set('last_number', $result_tokenCounter['last_number'] + 1);
                $this->db->where('type_code', $formType);
                $this->db->update('token_counters');*/

            }

            $visitors = $this->input->post('visitors');

            /*=== Updating Reg Token Counter ==*/
            /*$this->db->set('last_number', $result_tokenCounter_reg['last_number'] + 1);
            $this->db->where('type_code', 'REG');
            $this->db->update('token_counters');*/

            if($visitors){
                $visitor_names = $this->input->post('visitor_name');
                $visitor_aadharcard_nos = $this->input->post('visitor_aadharcard_no');
                $visitor_passport_numbers = $this->input->post('visitor_passport_no');
                $visitor_national_ids = $this->input->post('visitor_national_id');

                if (!empty($visitor_names) && is_array($visitor_names)) {
                    for ($i = 0; $i < $visitors; $i++) {
                        $visitor_name = $visitor_names[$i];
                        $visitor_aadharcard_no = $visitor_aadharcard_nos[$i];
                        $visitor_passport_number = $visitor_passport_numbers[$i];
                        $visitor_national_id = $visitor_national_ids[$i];

                        $data_visitor = [
                            'patient_name' => trim($this->input->post('patient_name')),
                            'patient_phone_number' => trim($this->input->post('contact_number')),
                            'patient_token' => $patient_token,
                            'patient_id' => $patient_id,
                            'visitor_name' => $visitor_name,
                            'visitor_aadhar_card_no' => $visitor_aadharcard_no,
                            'visitor_passport_number' => $visitor_passport_number,
                            'visitor_national_id' => $visitor_national_id,
                            'visitor_type' => $visitor_type
                        ];

                        $this->Visitor_model->insert_visitor($data_visitor);
                    }
                }
            }

            if ($patient_id) {
                $this->session->set_flashdata('success', 'Patient added successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to add Patient.');
            }
            
            redirect('homecontroller/index');
        }
        
    }

    public function check_any_field(){
        $contact_number = $this->input->post('contact_number');
        $aadhar_card_no = $this->input->post('aadhar_card_no');
        $uhid = $this->input->post('uhid');
        $booking_id = $this->input->post('booking_id');
        /*$referral_id = $this->input->post('referral_id');*/

        /*if ($contact_number || $aadhar_card_no || $uhid || $booking_id || $referral_id) {*/
        if ($contact_number || $aadhar_card_no || $uhid || $booking_id) {
            return TRUE;
        }

        $this->form_validation->set_message('check_any_field', 'At least one of the following fields is required: Contact Number, Aadhar Card No, UHID, or booking ID.');
        return FALSE;
    }
   
    /*== revisit page ===*/
    function revisitPatient(){

        $this->load->library('form_validation');
        $this->form_validation->set_rules('contact_number', '', 'callback_check_any_field');

        if ($this->form_validation->run() == FALSE) {
            $datas['_view'] = $this->views['oldpatient'];
			$this->load->view('layouts/admin/gate_body',$datas);
        } else {
            $contact_number = $this->input->post('contact_number');
            $aadhar_card_no = $this->input->post('aadhar_card_no');
            $uhid = $this->input->post('uhid');
            $booking_id = $this->input->post('booking_id');
            /*$referral_id = $this->input->post('referral_id');*/

            if($contact_number != ''){

                $datas['contact_number'] = $contact_number;
                $datas['_view'] = $this->views['patient'];
			    $this->load->view('layouts/admin/gate_body',$datas);

            }
            if($aadhar_card_no != ''){
                
                $datas['aadhar_card_no'] = $aadhar_card_no;
                $datas['_view'] = $this->views['patient'];
			    $this->load->view('layouts/admin/gate_body',$datas);

            }
            if($uhid != ''){

                $datas['uhid'] = $uhid;
                $datas['_view'] = $this->views['patient'];
			    $this->load->view('layouts/admin/gate_body',$datas);

            }
            if($booking_id != ''){
                
                $datas['booking_id'] = $booking_id;
                $datas['_view'] = $this->views['patient'];
			    $this->load->view('layouts/admin/gate_body',$datas);

            }
            /*if($referral_id != ''){
                
                $datas['referral_id'] = $referral_id;
                $datas['_view'] = $this->views['patient'];
			    $this->load->view('layouts/admin/gate_body',$datas);
                
            }*/

        }

    }

    
    private function get_total_rows($datefilter= '', $search = '') {
        if (!empty($search)) {
            $this->db->like('visitor_name', $search);
            $this->db->or_like('visitor_contact_number', $search);
        }
        if (!empty($datefilter)) {
            $exp = explode(' - ', $datefilter);
            $from_date = $exp[0].' 00:00:00';
            $to_date = $exp[1].' 23:59:59';

            $this->db->where('created_at >=', $from_date);
            $this->db->where('created_at <=', $to_date);
        }
        return $this->db->count_all_results('visitors');
    }

    /*== Add Patient Visitor page ===*/
    function addPatientVisitor(){

        $this->load->library('form_validation');
        $this->form_validation->set_rules('visitor_name', 'Visitor Name', 'required');
        $this->form_validation->set_rules('patient_name', 'Patient Name', 'required');
        $this->form_validation->set_rules('visitor_purpose', 'Visitor Purpose', 'required');
        $this->form_validation->set_rules('visitor_contact_number', 'Contact Number', 'required');
        $this->form_validation->set_rules('visitor_pin_code', 'Pincode', 'required');
        $this->form_validation->set_rules('visitor_address', 'Address', 'required');
        $this->form_validation->set_rules('visitor_city', 'City', 'required');
        $this->form_validation->set_rules('visitor_tehsil', 'Tehsil', 'required');
        $this->form_validation->set_rules('visitor_state', 'State', 'required');
        $this->form_validation->set_rules('visitor_country', 'Country', 'required');

        if ($this->form_validation->run() == FALSE) {
            $datas['_view'] = $this->views['patientvisitor'];
			$this->load->view('layouts/admin/gate_body',$datas);
        } else {
            
            $aadharUrl = '';
            if($_FILES['aadhar_photo']['name']){
                $awsFolder='hiims/gate/';
                $uploadedFilePath = $_FILES['aadhar_photo']['tmp_name']; 
                $fileName = $_FILES['aadhar_photo']['name'];
                $response = $this->s3buckets->uploadS3Buckets($uploadedFilePath,$fileName,$awsFolder);
                if($response->success==1){
                    $aadharUrl = $response->data->s3Url;
                }
            }

            $data = [
                'visitor_name' => trim($this->input->post('visitor_name')),
                'patient_name' => trim($this->input->post('patient_name')),
                'visitor_purpose' => trim($this->input->post('visitor_purpose')),
                'visitor_contact_number' => trim($this->input->post('visitor_contact_number')),
                'visitor_pin_code' => trim($this->input->post('visitor_pin_code')),
                'visitor_address' => trim($this->input->post('visitor_address')),
                'visitor_city' => trim($this->input->post('visitor_city')),
                'visitor_tehsil' => trim($this->input->post('visitor_tehsil')),
                'visitor_state' => trim($this->input->post('visitor_state')),
                'visitor_country' => trim($this->input->post('visitor_country')),
                'visitor_aadhar_card_no' => trim($this->input->post('visitor_aadhar_card_no')),
                'visitor_type' => trim($this->input->post('visitor_type')),
                'aadhar_photo' => $aadharUrl
            ];

            if ($this->Visitor_model->insert_visitor($data)) {
                $this->session->set_flashdata('success', 'Visitor added successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to add visitor.');
            }
            
            redirect('homecontroller');
        }

    }

    function get_building_details_by_uhid(){
        $branchId=$this->session->userdata('login_branch');
		$uhid =$this->input->get('uhid');
		
       $this->db->select('
            patient.id,
            patient.uhid,
            patient_room.building_id,
            patient_room.room_id,
            patient_room.bed_number,
            building.name,
            room.room_number,
        ');
        $this->db->from('patient');
        $this->db->join('patient_room', 'patient_room.patient_id = patient.id', 'left');
        $this->db->join('building', 'building.id = patient_room.building_id');
        $this->db->join('room', 'room.id = patient_room.room_id');
        $this->db->where('patient.uhid', $uhid);

        $result = $this->db->get()->row_array();
        
		echo json_encode($result);
    }

    function get_building_details_by_phone(){
        $branchId=$this->session->userdata('login_branch');
		$searchphone =$this->input->get('searhphone');
		
       $this->db->select('
            registration.id AS registration_id,
            registration.uhid,
            registration.contact_number,
            patient.id AS patient_id,
            patient_room.building_id,
            patient_room.room_id,
            patient_room.bed_number,
            building.name,
            room.room_number
        ');
        $this->db->from('registration');
        $this->db->join('patient', 'patient.patient_id = registration.id', 'left');
        $this->db->join('patient_room', 'patient_room.patient_id = patient.id', 'left');
        $this->db->join('building', 'building.id = patient_room.building_id', 'left');
        $this->db->join('room', 'room.id = patient_room.room_id', 'left');
        $this->db->where('registration.contact_number', $searchphone);

        $result = $this->db->get()->row_array();
        
		echo json_encode($result);
    }

    /*== IPD Patient Visitor page ===*/
    function addIPDVisitor(){

        $this->load->library('form_validation');
        $this->form_validation->set_rules('visitor_name', 'Visitor Name', 'required');
        $this->form_validation->set_rules('patient_name', 'Patient Name', 'required');
        $this->form_validation->set_rules('visitor_purpose', 'Visitor Purpose', 'required');
        $this->form_validation->set_rules('visitor_contact_number', 'Contact Number', 'required');
        $this->form_validation->set_rules('visitor_pin_code', 'Pincode', 'required');
        $this->form_validation->set_rules('visitor_address', 'Address', 'required');
        $this->form_validation->set_rules('visitor_city', 'City', 'required');
        $this->form_validation->set_rules('visitor_tehsil', 'Tehsil', 'required');
        $this->form_validation->set_rules('visitor_state', 'State', 'required');
        $this->form_validation->set_rules('visitor_country', 'Country', 'required');
        $this->form_validation->set_rules('uhid', 'Uhid', 'required');

        if ($this->form_validation->run() == FALSE) {
            $datas['_view'] = $this->views['ipdpatient'];
			$this->load->view('layouts/admin/gate_body',$datas);
        } else {
            
            $data = [
                'visitor_name' => trim($this->input->post('visitor_name')),
                'patient_name' => trim($this->input->post('patient_name')),
                'visitor_purpose' => trim($this->input->post('visitor_purpose')),
                'visitor_contact_number' => trim($this->input->post('visitor_contact_number')),
                'visitor_pin_code' => trim($this->input->post('visitor_pin_code')),
                'visitor_address' => trim($this->input->post('visitor_address')),
                'visitor_city' => trim($this->input->post('visitor_city')),
                'visitor_tehsil' => trim($this->input->post('visitor_tehsil')),
                'visitor_state' => trim($this->input->post('visitor_state')),
                'visitor_country' => trim($this->input->post('visitor_country')),
                'visitor_aadhar_card_no' => trim($this->input->post('visitor_aadhar_card_no')),
                'patient_uhid' => trim($this->input->post('uhid')),
                'patient_building' => trim($this->input->post('building')),
                'patient_room_no' => trim($this->input->post('room')),
                'patient_bed_no' => trim($this->input->post('BedNo')),
                'visitor_type' => trim($this->input->post('visitor_type'))
            ];

            if ($this->Visitor_model->insert_visitor($data)) {
                $this->session->set_flashdata('success', 'Visitor added successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to add visitor.');
            }
            
            redirect('homecontroller');
        }

    }

    /*== IPD Patient Visitor page ===*/
    function addOtherVisitor(){

        $this->load->library('form_validation');
        $this->form_validation->set_rules('visitor_name', 'Visitor Name', 'required');
        $this->form_validation->set_rules('visitor_contact_number', 'Contact Number', 'required');
        $this->form_validation->set_rules('visitor_pin_code', 'Pincode', 'required');
        $this->form_validation->set_rules('visitor_address', 'Address', 'required');
        $this->form_validation->set_rules('visitor_city', 'City', 'required');
        $this->form_validation->set_rules('visitor_tehsil', 'Tehsil', 'required');
        $this->form_validation->set_rules('visitor_state', 'State', 'required');
        $this->form_validation->set_rules('visitor_country', 'Country', 'required');

        if ($this->form_validation->run() == FALSE) {
            $datas['_view'] = $this->views['otherpatient'];
			$this->load->view('layouts/admin/gate_body',$datas);
        } else {
            
            $aadharUrl = '';
            if($_FILES['aadhar_photo']['name']){
                $awsFolder='hiims/gate/';
                $uploadedFilePath = $_FILES['aadhar_photo']['tmp_name']; 
                $fileName = $_FILES['aadhar_photo']['name'];
                $response = $this->s3buckets->uploadS3Buckets($uploadedFilePath,$fileName,$awsFolder);
                if($response->success==1){
                    $aadharUrl = $response->data->s3Url;
                }
            }

            $data = [
                'visitor_name' => trim($this->input->post('visitor_name')),
                'visitor_contact_number' => trim($this->input->post('visitor_contact_number')),
                'visitor_pin_code' => trim($this->input->post('visitor_pin_code')),
                'visitor_address' => trim($this->input->post('visitor_address')),
                'visitor_city' => trim($this->input->post('visitor_city')),
                'visitor_tehsil' => trim($this->input->post('visitor_tehsil')),
                'visitor_state' => trim($this->input->post('visitor_state')),
                'visitor_country' => trim($this->input->post('visitor_country')),
                'visitor_aadhar_card_no' => trim($this->input->post('visitor_aadhar_card_no')),
                'visitor_type' => trim($this->input->post('visitor_type')),
                'aadhar_photo' => $aadharUrl,
            ];

            if ($this->Visitor_model->insert_visitor($data)) {
                $this->session->set_flashdata('success', 'Visitor added successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to add visitor.');
            }
            
            redirect('homecontroller');
        }

    }

    public function lvisitorDetails($id) {
        
        $this->db->select('name, contact_no, aadhar_card_no, age, pin_code, patient_address, occupation, nationality, city, patient_state as state, country, tehsil, area, email_address, marital_status, patient_type, aadhar_photo, vehicle_photo');
        $this->db->from('patient_entry');
        $this->db->where('id', $id);
        $patient = $this->db->get()->row_array();

        $this->db->select('visitor_name, visitor_aadhar_card_no, visitor_passport_number, visitor_national_id, visitor_type');
        $this->db->from('visitors');
        $this->db->where('patient_id', $id);
        $visitors = $this->db->get()->result_array();
        
        $datas['patient'] = $patient;
        $datas['visitors'] = $visitors;

        $datas['_view'] = 'gate/detailPage';
        $this->load->view('layouts/admin/gate_body',$datas);
    }

    public function uvisitorDetails($id) {
                
        $datas['visitor'] = $this->Visitor_model->get_visitor($id);

        $datas['_view'] = 'gate/detailPageu';
        $this->load->view('layouts/admin/gate_body',$datas);
    }


    function gateLisiting(){
        $search = $this->input->post('search');
        $searchtab = $this->input->post('searchtab');
        $datefilter = $this->input->post('datefilter');        

        if($datefilter != ''){
            $exp = explode(' - ', $datefilter);
            $from_date = $exp[0].' 00:00:00';
            $to_date = $exp[1].' 23:59:59';

            if($_GET['tab'] == 'linked'){
                
                $this->db->select('
                    MAX(visitors.id) as visitor_id,
                    MAX(visitors.visitor_name) as visitor_name,
                    MAX(visitors.visitor_contact_number) as visitor_contact_number,
                    MAX(visitors.visitor_address) as visitor_address,
                    DATE_FORMAT(MAX(patient_entry.created_at), "%d-%m-%Y %H:%m:%i") as created_at,
                    patient_entry.name as patient_name,
                    patient_entry.visit_type as visitor_type,
                    patient_entry.id as pid,
                    patient_entry.token as patient_token,
                    patient_entry.register_token
                ');
                $this->db->from('patient_entry');
                $this->db->join('visitors', 'visitors.patient_id = patient_entry.id', 'left');
                $this->db->where('patient_entry.entry_type', 'new');
                $this->db->where('DATE(patient_entry.created_at) >=', $from_date);
                $this->db->where('DATE(patient_entry.created_at) <=', $to_date);
                $this->db->order_by('patient_entry.id', 'DESC');
                $this->db->group_by('patient_entry.id');
                $linked_visitors = $this->db->get()->result_array();
                

            }else{
                
                $this->db->select('
                    visitors.id,
                    visitors.visitor_name,
                    visitors.visitor_type,
                    visitors.patient_token,
                    visitors.visitor_contact_number,
                    visitors.visitor_address,
                    DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at,
                    visitors.patient_name
                ');
                $this->db->from('visitors');
                $this->db->group_start();
                $this->db->where('visitors.patient_id', 0);
                $this->db->or_where('visitors.patient_id IS NULL', null); 
                $this->db->group_end();
                $this->db->where("visitors.created_at BETWEEN '{$from_date}' AND '{$to_date}'", null, false);
                $unlinked_visitors = $this->db->get()->result_array();

            }
            
        }else
        if($search != ''){
            
            if($searchtab == 'linked'){

                $this->db->select('
                    MAX(visitors.id) as visitor_id,
                    MAX(visitors.visitor_name) as visitor_name,
                    MAX(visitors.visitor_contact_number) as visitor_contact_number,
                    MAX(visitors.visitor_address) as visitor_address,
                    DATE_FORMAT(MAX(patient_entry.created_at), "%d-%m-%Y %H:%m:%i") as created_at,
                    patient_entry.name as patient_name,
                    patient_entry.visit_type as visitor_type,
                    patient_entry.id as pid,
                    patient_entry.token as patient_token,
                    patient_entry.register_token
                ');
                $this->db->from('patient_entry');
                $this->db->join('visitors', 'visitors.patient_id = patient_entry.id', 'left');
                $this->db->group_start();
                $this->db->like('patient_entry.name', $search);
                $this->db->or_like('patient_entry.contact_no', $search);
                $this->db->group_end();
                $this->db->group_start();
                $this->db->where('patient_entry.entry_type', 'new');
                $this->db->or_where('visitors.patient_id !=', 0);
                $this->db->group_end();
                $this->db->order_by('patient_entry.id', 'DESC');                
                $this->db->group_by('patient_entry.id');
                $linked_visitors = $this->db->get()->result_array();
                //echo $this->db->last_query();die;

            }else{
                
                $this->db->select('
                    visitors.id,
                    visitors.visitor_name,
                    visitors.visitor_type,
                    visitors.patient_token,
                    visitors.visitor_contact_number,
                    visitors.visitor_address,
                    DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at,
                    visitors.patient_name
                ');
                $this->db->from('visitors');
                $this->db->where('visitors.patient_id', 0);
                $this->db->or_where('visitors.patient_id IS NULL', null); 
                $this->db->group_start();
                $this->db->like('visitors.visitor_name', $search);
                $this->db->or_like('visitors.visitor_contact_number', $search);
                $this->db->group_end();
                $unlinked_visitors = $this->db->get()->result_array();

            }

            
        }else{

            $config1['base_url'] = base_url('gate/gate/gateLisiting?tab=linked');
            $config1['per_page'] = 10;
            $config1['uri_segment'] = 4;
            $config1['page_query_string'] = TRUE;
            $config1['query_string_segment'] = 'linked_page';

            $this->db->select('visitors.patient_id');
            $this->db->from('visitors');
            $this->db->join('patient_entry', 'patient_entry.id = visitors.patient_id', 'left');
            $this->db->where('visitors.patient_id !=', 0);
            $this->db->group_by('visitors.patient_id');

            $query = $this->db->get();
            $config1['total_rows'] = $query->num_rows();
                        
            $config1['full_tag_open'] = '<ul class="pagination justify-content-center">';
            $config1['full_tag_close'] = '</ul>';
            $config1['first_link'] = 'First';
            $config1['last_link'] = 'Last';
            $config1['first_tag_open'] = '<li class="page-item">';
            $config1['first_tag_close'] = '</li>';
            $config1['prev_tag_open'] = '<li class="page-item">';
            $config1['prev_tag_close'] = '</li>';
            $config1['next_tag_open'] = '<li class="page-item">';
            $config1['next_tag_close'] = '</li>';
            $config1['last_tag_open'] = '<li class="page-item">';
            $config1['last_tag_close'] = '</li>';
            $config1['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
            $config1['cur_tag_close'] = '</a></li>';
            $config1['num_tag_open'] = '<li class="page-item">';
            $config1['num_tag_close'] = '</li>';
            $config1['attributes'] = array('class' => 'page-link');

            $this->pagination->initialize($config1);
            $linked_pagination = $this->pagination->create_links();

            //$offset1 = $this->uri->segment(4, 0);
            $linked_offset = $this->input->get('linked_page') ?: 0;

            $this->db->select('
                MAX(visitors.id) as visitor_id,
                MAX(visitors.visitor_name) as visitor_name,
                MAX(visitors.visitor_contact_number) as visitor_contact_number,
                MAX(visitors.visitor_address) as visitor_address,
                DATE_FORMAT(MAX(patient_entry.created_at), "%d-%m-%Y %H:%m:%i") as created_at,
                patient_entry.name as patient_name,
                patient_entry.visit_type as visitor_type,
                patient_entry.id as pid,
                patient_entry.token as patient_token,
                patient_entry.register_token
            ');
            $this->db->from('patient_entry');
            $this->db->join('visitors', 'visitors.patient_id = patient_entry.id', 'left');
            $this->db->where('patient_entry.entry_type', 'new');
            $this->db->or_where('visitors.patient_id !=', 0);
            $this->db->order_by('patient_entry.id', 'DESC');
            $this->db->group_by('patient_entry.id');
            $this->db->limit($config1['per_page'], $linked_offset);
            $linked_visitors = $this->db->get()->result_array();

            //echo $this->db->last_query();die;

            /*======== UnLinked =============*/            

            $config['base_url'] = base_url('gate/gate/gateLisiting?tab=unlinked');
            $config['per_page'] = 10;
            $config['uri_segment'] = 4;
            $config['page_query_string'] = TRUE;
            $config['query_string_segment'] = 'unlinked_page';
            
            $this->db->from('visitors');
            $this->db->where('visitors.patient_id', 0);
            $this->db->or_where('visitors.patient_id IS NULL', null);
            $config['total_rows'] = $this->db->count_all_results();

            $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
            $config['full_tag_close'] = '</ul>';
            $config['first_link'] = 'First';
            $config['last_link'] = 'Last';
            $config['first_tag_open'] = '<li class="page-item">';
            $config['first_tag_close'] = '</li>';
            $config['prev_tag_open'] = '<li class="page-item">';
            $config['prev_tag_close'] = '</li>';
            $config['next_tag_open'] = '<li class="page-item">';
            $config['next_tag_close'] = '</li>';
            $config['last_tag_open'] = '<li class="page-item">';
            $config['last_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['num_tag_open'] = '<li class="page-item">';
            $config['num_tag_close'] = '</li>';
            $config['attributes'] = array('class' => 'page-link');

            $this->pagination->initialize($config);
            $unlinked_pagination = $this->pagination->create_links();

            //$offset = $this->uri->segment(4, 0);
            $unlinked_offset = $this->input->get('unlinked_page') ?: 0;

            $this->db->select('
                visitors.id,
                visitors.visitor_name,
                visitors.visitor_type,
                visitors.patient_token,
                visitors.visitor_contact_number,
                visitors.visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at,
                visitors.patient_name
            ');
            $this->db->from('visitors');
            $this->db->where('visitors.patient_id', 0);
            $this->db->or_where('visitors.patient_id IS NULL', null); 
            $this->db->limit($config['per_page'], $unlinked_offset);
            $unlinked_visitors = $this->db->get()->result_array();

        }

        $datas['unlinked_visitors'] = $unlinked_visitors;
        $datas['linked_visitors'] = $linked_visitors;
        $datas['unlinked_pagination'] = $unlinked_pagination;
        $datas['linked_pagination'] = $linked_pagination;
        $datas['_view'] = 'gate/gate_listing';
		$this->load->view('layouts/admin/gate_body',$datas);
    }


    function patientLisiting(){
        $search = $this->input->post('search');
        $datefilter = $this->input->post('datefilter');

        if($datefilter != ''){            
            $exp = explode(' - ', $datefilter);
            $from_date = $exp[0].' 00:00:00';
            $to_date = $exp[1].' 23:59:59';

            $this->db->select('
                MAX(visitors.id) as visitor_id,
                MAX(visitors.visitor_name) as visitor_name,
                MAX(visitors.visitor_contact_number) as visitor_contact_number,
                MAX(visitors.visitor_address) as visitor_address,
                DATE_FORMAT(MAX(patient_entry.created_at), "%d-%m-%Y %H:%m:%i") as created_at,
                patient_entry.name as patient_name,
                patient_entry.visit_type as visitor_type,
                patient_entry.id as pid,
                patient_entry.token as patient_token,
                patient_entry.register_token
            ');
            $this->db->from('patient_entry');
            $this->db->join('visitors', 'visitors.patient_id = patient_entry.id', 'left');
            $this->db->where('patient_entry.entry_type', 'new');
            $this->db->where('DATE(patient_entry.created_at) >=', $from_date);
            $this->db->where('DATE(patient_entry.created_at) <=', $to_date);
            $this->db->order_by('patient_entry.id', 'DESC');
            $this->db->group_by('patient_entry.id');
            $linked_visitors = $this->db->get()->result_array();
            
        }else if($search != ''){

            $this->db->select('
                    MAX(visitors.id) as visitor_id,
                    MAX(visitors.visitor_name) as visitor_name,
                    MAX(visitors.visitor_contact_number) as visitor_contact_number,
                    MAX(visitors.visitor_address) as visitor_address,
                    DATE_FORMAT(MAX(patient_entry.created_at), "%d-%m-%Y %H:%m:%i") as created_at,
                    patient_entry.name as patient_name,
                    patient_entry.visit_type as visitor_type,
                    patient_entry.id as pid,
                    patient_entry.token as patient_token,
                    patient_entry.register_token
                ');
                $this->db->from('patient_entry');
                $this->db->join('visitors', 'visitors.patient_id = patient_entry.id', 'left');
                $this->db->group_start();
                $this->db->like('patient_entry.name', $search);
                $this->db->or_like('patient_entry.contact_no', $search);
                $this->db->group_end();
                $this->db->group_start();
                $this->db->where('patient_entry.entry_type', 'new');
                $this->db->or_where('visitors.patient_id !=', 0);
                $this->db->group_end();
                $this->db->order_by('patient_entry.id', 'DESC');                
                $this->db->group_by('patient_entry.id');
                $linked_visitors = $this->db->get()->result_array();
            
        }else{

            $config['base_url'] = base_url('gate/gate/patientLisiting');
            $config['per_page'] = 10;
            $config['uri_segment'] = 4;

            $this->db->select('visitors.patient_id');
            $this->db->from('visitors');
            $this->db->join('patient_entry', 'patient_entry.id = visitors.patient_id', 'left');
            $this->db->where('visitors.patient_id !=', 0);
            $this->db->group_by('visitors.patient_id');

            $query = $this->db->get();
            $config['total_rows'] = $query->num_rows();
                        
            $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
            $config['full_tag_close'] = '</ul>';
            $config['first_link'] = 'First';
            $config['last_link'] = 'Last';
            $config['first_tag_open'] = '<li class="page-item">';
            $config['first_tag_close'] = '</li>';
            $config['prev_tag_open'] = '<li class="page-item">';
            $config['prev_tag_close'] = '</li>';
            $config['next_tag_open'] = '<li class="page-item">';
            $config['next_tag_close'] = '</li>';
            $config['last_tag_open'] = '<li class="page-item">';
            $config['last_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['num_tag_open'] = '<li class="page-item">';
            $config['num_tag_close'] = '</li>';
            $config['attributes'] = array('class' => 'page-link');

            $this->pagination->initialize($config);
            $linked_pagination = $this->pagination->create_links();

            $offset = $this->uri->segment(4, 0);

            
            $this->db->select('
                MAX(visitors.id) as visitor_id,
                MAX(visitors.visitor_name) as visitor_name,
                MAX(visitors.visitor_contact_number) as visitor_contact_number,
                MAX(visitors.visitor_address) as visitor_address,
                DATE_FORMAT(MAX(patient_entry.created_at), "%d-%m-%Y %H:%m:%i") as created_at,
                patient_entry.name as patient_name,
                patient_entry.visit_type as visitor_type,
                patient_entry.id as pid,
                patient_entry.token as patient_token,
                patient_entry.register_token
            ');
            $this->db->from('patient_entry');
            $this->db->join('visitors', 'visitors.patient_id = patient_entry.id', 'left');
            $this->db->where('patient_entry.entry_type', 'new');
            $this->db->order_by('patient_entry.id', 'DESC');
            $this->db->group_by('patient_entry.id');
            $this->db->limit($config['per_page'], $offset);
            $linked_visitors = $this->db->get()->result_array();

        }

        $datas['linked_visitors'] = $linked_visitors;
        $datas['linked_pagination'] = $linked_pagination;
        $datas['_view'] = 'gate/patient_listing';
		$this->load->view('layouts/admin/gate_body',$datas);

    }

    function oldpatientLisiting(){
        $search = $this->input->post('search');
        $datefilter = $this->input->post('datefilter');   
        
        if($datefilter != ''){            
            $exp = explode(' - ', $datefilter);
            $from_date = $exp[0].' 00:00:00';
            $to_date = $exp[1].' 23:59:59';

            $this->db->select('
                id as id,
                name as visitor_name,
                visit_type as visitor_type,
                token as patient_token,
                register_token,
                contact_no as visitor_contact_number,
                DATE_FORMAT(created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('patient_entry');
            $this->db->group_start();
            $this->db->where('created_at >=', $from_date);
            $this->db->where('created_at <=', $to_date);
            $this->db->group_end();
            $this->db->group_start();
            $this->db->where('visit_type', 'Revisit Patient');
            $this->db->or_where('visit_type', 'Prebooking Patient');
            $this->db->order_by('id', 'DESC');
            $this->db->group_end();
            $revisit_visitors = $this->db->get()->result_array();
            
        }else if($search != ''){

            $this->db->select('
                id as id,
                name as visitor_name,
                visit_type as visitor_type,
                token as patient_token,
                register_token,
                contact_no as visitor_contact_number,
                DATE_FORMAT(created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('patient_entry');
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('contact_no', $search);
            $this->db->group_end();
            $this->db->group_start();
            $this->db->where('visit_type', 'Revisit Patient');
            $this->db->or_where('visit_type', 'Prebooking Patient');
            $this->db->group_end();
            $revisit_visitors = $this->db->get()->result_array();
            
        }else{

            $config['base_url'] = base_url('gate/gate/oldpatientLisiting');
            $config['per_page'] = 10;
            $config1['uri_segment'] = 4;

            $this->db->from('patient_entry');
            $this->db->where('visit_type', 'Revisit Patient');
            $this->db->or_where('visit_type', 'Prebooking Patient');
            

            $config['total_rows'] = $this->db->count_all_results();
                        
            $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
            $config['full_tag_close'] = '</ul>';
            $config['first_link'] = 'First';
            $config['last_link'] = 'Last';
            $config['first_tag_open'] = '<li class="page-item">';
            $config['first_tag_close'] = '</li>';
            $config['prev_tag_open'] = '<li class="page-item">';
            $config['prev_tag_close'] = '</li>';
            $config['next_tag_open'] = '<li class="page-item">';
            $config['next_tag_close'] = '</li>';
            $config['last_tag_open'] = '<li class="page-item">';
            $config['last_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['num_tag_open'] = '<li class="page-item">';
            $config['num_tag_close'] = '</li>';
            $config['attributes'] = array('class' => 'page-link');

            $this->pagination->initialize($config);
            $revist_pagination = $this->pagination->create_links();

            $offset = $this->uri->segment(4, 0);

            $this->db->select('
                id as id,
                name as visitor_name,
                visit_type as visitor_type,
                token as patient_token,
                register_token,
                contact_no as visitor_contact_number,
                DATE_FORMAT(created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('patient_entry');
            $this->db->where('visit_type', 'Revisit Patient');
            $this->db->or_where('visit_type', 'Prebooking Patient');
            $this->db->limit($config['per_page'], $offset);
            $revisit_visitors = $this->db->get()->result_array();

        }

        $datas['revisit_visitors'] = $revisit_visitors;
        $datas['revist_pagination'] = $revist_pagination;
        $datas['_view'] = 'gate/old_patient_listing';
		$this->load->view('layouts/admin/gate_body',$datas);
        
    }

    function patientvisitorLisiting(){
        $search = $this->input->post('search');
        $datefilter = $this->input->post('datefilter');

        if($datefilter != ''){            
            $exp = explode(' - ', $datefilter);
            $from_date = $exp[0].' 00:00:00';
            $to_date = $exp[1].' 23:59:59';

            $this->db->select('
                visitors.id as id,
                visitors.visitor_name as visitor_name,
                visitors.visitor_type as visitor_type,
                visitors.patient_name as patient_name,
                visitors.visitor_contact_number as visitor_contact_number,
                visitors.visitor_address as visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('visitors');
            $this->db->group_start();
            $this->db->where('visitors.created_at >=', $from_date);
            $this->db->where('visitors.created_at <=', $to_date);
            $this->db->group_end();
            $this->db->group_start();
            $this->db->where('visitors.visitor_type', 'Opd patient');
            $this->db->or_where('visitors.visitor_type', 'Ipd patient');
            $this->db->group_end();
            $opd_visitors = $this->db->get()->result_array();
            
        }else if($search != ''){

            $this->db->select('
                visitors.id as id,
                visitors.visitor_name as visitor_name,
                visitors.visitor_type as visitor_type,
                visitors.patient_name as patient_name,
                visitors.visitor_contact_number as visitor_contact_number,
                visitors.visitor_address as visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('visitors');
            $this->db->group_start();
            $this->db->like('visitors.visitor_name', $search);
            $this->db->or_like('visitors.visitor_contact_number', $search);
            $this->db->group_end();
            $this->db->group_start();
            $this->db->where('visitors.visitor_type', 'Opd patient');
            $this->db->or_where('visitors.visitor_type', 'Ipd patient');
            $this->db->group_end();
            $opd_visitors = $this->db->get()->result_array();
            
        }else{

            $config['base_url'] = base_url('gate/gate/patientvisitorLisiting');
            $config['per_page'] = 10;
            $config1['uri_segment'] = 4;

            $this->db->from('visitors');
            $this->db->where('visitors.visitor_type', 'Opd patient');
            $this->db->or_where('visitors.visitor_type', 'Ipd patient');
            $config['total_rows'] = $this->db->count_all_results();
                        
            $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
            $config['full_tag_close'] = '</ul>';
            $config['first_link'] = 'First';
            $config['last_link'] = 'Last';
            $config['first_tag_open'] = '<li class="page-item">';
            $config['first_tag_close'] = '</li>';
            $config['prev_tag_open'] = '<li class="page-item">';
            $config['prev_tag_close'] = '</li>';
            $config['next_tag_open'] = '<li class="page-item">';
            $config['next_tag_close'] = '</li>';
            $config['last_tag_open'] = '<li class="page-item">';
            $config['last_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['num_tag_open'] = '<li class="page-item">';
            $config['num_tag_close'] = '</li>';
            $config['attributes'] = array('class' => 'page-link');

            $this->pagination->initialize($config);
            $opdVisitor_pagination = $this->pagination->create_links();

            $offset = $this->uri->segment(4, 0);

            $this->db->select('
                visitors.id as id,
                visitors.visitor_name as visitor_name,
                visitors.visitor_type as visitor_type,
                visitors.patient_name as patient_name,
                visitors.visitor_contact_number as visitor_contact_number,
                visitors.visitor_address as visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('visitors');
            $this->db->where('visitors.visitor_type', 'Opd patient');
            $this->db->or_where('visitors.visitor_type', 'Ipd patient');
            $this->db->limit($config['per_page'], $offset);
            $opd_visitors = $this->db->get()->result_array();

        }

        $datas['opd_visitors'] = $opd_visitors;
        $datas['opdVisitor_pagination'] = $opdVisitor_pagination;
        $datas['_view'] = 'gate/patient_visitor_listing';
		$this->load->view('layouts/admin/gate_body',$datas);
        
    }

    function othervisitorLisiting(){
        $search = $this->input->post('search');
        $datefilter = $this->input->post('datefilter');   

        if($datefilter != ''){            
            $exp = explode(' - ', $datefilter);
            $from_date = $exp[0].' 00:00:00';
            $to_date = $exp[1].' 23:59:59';

            $this->db->select('
                visitors.id as id,
                visitors.visitor_name as visitor_name,
                visitors.visitor_type as visitor_type,
                visitors.visitor_contact_number as visitor_contact_number,
                visitors.visitor_address as visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('visitors');
            $this->db->group_start();
            $this->db->where('created_at >=', $from_date);
            $this->db->where('created_at <=', $to_date);
            $this->db->group_end();
            $this->db->where('visitors.visitor_type', 'Other patient');
            $other_visitors = $this->db->get()->result_array();
            
        }else if($search != ''){

            $this->db->select('
                visitors.id as id,
                visitors.visitor_name as visitor_name,
                visitors.visitor_type as visitor_type,
                visitors.visitor_contact_number as visitor_contact_number,
                visitors.visitor_address as visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('visitors');
            $this->db->group_start();
            $this->db->like('visitor_name', $search);
            $this->db->or_like('visitor_contact_number', $search);
            $this->db->group_end();
            $this->db->where('visitors.visitor_type', 'Other patient');
            $other_visitors = $this->db->get()->result_array();
            
        }else{

            $config['base_url'] = base_url('gate/gate/othervisitorLisiting');
            $config['per_page'] = 10;
            $config1['uri_segment'] = 4;

            $this->db->from('visitors');
            $this->db->where('visitors.visitor_type', 'Other patient');
            $config['total_rows'] = $this->db->count_all_results();
                        
            $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
            $config['full_tag_close'] = '</ul>';
            $config['first_link'] = 'First';
            $config['last_link'] = 'Last';
            $config['first_tag_open'] = '<li class="page-item">';
            $config['first_tag_close'] = '</li>';
            $config['prev_tag_open'] = '<li class="page-item">';
            $config['prev_tag_close'] = '</li>';
            $config['next_tag_open'] = '<li class="page-item">';
            $config['next_tag_close'] = '</li>';
            $config['last_tag_open'] = '<li class="page-item">';
            $config['last_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['num_tag_open'] = '<li class="page-item">';
            $config['num_tag_close'] = '</li>';
            $config['attributes'] = array('class' => 'page-link');

            $this->pagination->initialize($config);
            $otherVisitor_pagination = $this->pagination->create_links();

            $offset = $this->uri->segment(4, 0);

            $this->db->select('
                visitors.id as id,
                visitors.visitor_name as visitor_name,
                visitors.visitor_type as visitor_type,
                visitors.visitor_contact_number as visitor_contact_number,
                visitors.visitor_address as visitor_address,
                DATE_FORMAT(visitors.created_at, "%d-%m-%Y %H:%m:%i") as created_at
            ');
            $this->db->from('visitors');
            $this->db->where('visitors.visitor_type', 'Other patient');
            $this->db->limit($config['per_page'], $offset);
            $other_visitors = $this->db->get()->result_array();
        
        }

        $datas['other_visitors'] = $other_visitors;
        $datas['otherVisitor_pagination'] = $otherVisitor_pagination;
        $datas['_view'] = 'gate/other_visitor_listing';
		$this->load->view('layouts/admin/gate_body',$datas);
        
    }

    public function print_patient_entry(){
        ini_set('max_execution_time', 0); 
        ini_set('memory_limit','2048M');
        $id = $this->uri->segment(4);
		
		ob_start();
		$alldetails= $this->Patient_entry_model->get_patient_entries_by_id($id);
		include(APPPATH.'views/gate/print_patient_entries.php');	
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");					
		//$mpdf=new mPDF('','A3'); 
		$mpdf=new mPDF('c','A6',''); 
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

    public function token_create_code_type( $codetype ) {
        
        $branchId = $this->session->userdata('login_branch');
        $this->db->select('id');
        $this->db->where('type_code', $codetype);
        $result_tokenCounter_reg = $this->db->get('token_counters')->row_array();
        if($result_tokenCounter_reg) {
            $token_counter_id = $result_tokenCounter_reg['id'];
            $this->db->select('id, last_number');
            $this->db->where('token_counter_id', $token_counter_id);
            $this->db->where('branch_id', $branchId);
            $this->db->where('DATE(created_at)', date('Y-m-d'));
            $btc = $this->db->get('branch_token_counter')->row_array();
                
            $new_last_number = $btc['last_number'] + 1;
            $data = [
                'token_counter_id' => $token_counter_id,
                'branch_id'        => $branchId,
                'last_number'      => $new_last_number,
                'created_at'       => date('Y-m-d H:i:s')
            ];
            $rst = $this->db->insert('branch_token_counter', $data);
            return $new_last_number;
        }

    }

}