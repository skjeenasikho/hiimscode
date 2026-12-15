<?php

class Patiententry extends CI_Controller{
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
        $this->load->model('Order_model');
        $this->load->model('Patient_entry_model');
        $this->load->model('Configuration_model');
        if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}
    }
    
    function index(){
        //$data['patient'] = $this->Patient_model->get_limit_patient();
        $data['_view'] = 'admin/gatekeeper/pateint_entry_form';
		$this->load->view('layouts/admin/body',$data);
    }
    
    function store(){
        
        $params = [
            'name' => html_escape($this->input->post('name')),
			'age' => html_escape($this->input->post('age')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'gender' => html_escape($this->input->post('gender')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'gatekeeper_name' => html_escape($this->input->post('gatekeeper_name')),
			'purpose' => html_escape($this->input->post('purpose')),
			'no_of_attendent'=> html_escape($this->input->post('no_of_attendent')),
			'type' => html_escape($this->input->post('type')),
			'reason' => html_escape($this->input->post('queries')),
			'attendent_name' => html_escape($this->input->post('attendent_name')),
			'company'=> html_escape($this->input->post('company')),
			'patient_state' => html_escape($this->input->post('patient_state')),
			'patient_address' => html_escape($this->input->post('patient_address')),
			'vehicle_number'=> html_escape($this->input->post('vehicle_number'))
	    ];
	    $data['id'] = $id;
	    
        if($_POST['images']){
    	    $imageData = $_POST['images'];
    	    
            $image_parts = explode(";base64,", $imageData);
            $image_type_aux = explode("images/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $fileName = uniqid().'.png';
            $file = 'public/entry/' . $fileName;
            file_put_contents($file, $image_base64);
            
	    }else{
	        $fileCount = count($_FILES['images']['name']);
            $_FILES['file']['name']     = $_FILES['images']['name']; 	
            $_FILES['file']['type']     = $_FILES['images']['type']; 
            $_FILES['file']['tmp_name'] = $_FILES['images']['tmp_name']; 
            $_FILES['file']['error']     = $_FILES['images']['error']; 
            $_FILES['file']['size']     = $_FILES['images']['size']; 
           
            $config['upload_path']          = "./public/entry/";
            $config['allowed_types']        = "jpg|jpeg|png|pdf";
            $config['max_size']             = 2048;
            $this->load->library('upload', $config);				 
            //$upload_data = $this->upload->data('images');
            if ($this->upload->do_upload('file'))
    		{  
    			$upload_data = $this->upload->data();
    			$fileName = $upload_data['orig_name'];
    		}
    		
	    }
	    if($params['branch_id']){
		    $appDate = $this->Patient_entry_model->get_pat_entry_token_exist($params['branch_id']);
			if($appDate['date_app'] == date('d')){
    	        $newToken= $appDate['token'] + 1;
    		  	$params['token']=$newToken;
    		}else{
    	  	    $params['token'] = 1;
    		}

			/*if (isset($params['type']) && $params['type'] === 'opd_patient') {
				$appDateOpd = $this->Patient_entry_model->get_pat_entry_opd_token_exist($params['branch_id'],$params['type']);
				$regAppData = $this->Appointment_model->get_branch_last_appoinment($params['branch_id']);
				 $regAppDate=$regAppData['date_app'];
				 $expAppDate=explode('-',$regAppDate);
				 if($expAppDate['2'] == date('d')){
					$regNewToken = $regAppData['token']+1;
					$params['opd_token']=$regNewToken;
				 }
				if (!empty($appDateOpd) && $appDateOpd['date_app'] == date('d')) {
					// If today's token exists, increment it
					$params['opd_token'] = $appDateOpd['opd_token'] + 1;
				} else {
					$params['opd_token'] = 1;
				}
			}*/
			if (isset($params['type']) && $params['type'] === 'opd_patient') {
				// today’s day-of-month (e.g. "22")
				$todayDay = date('d');
			
				// fetch tokens
				$appDateOpd = $this->Patient_entry_model
								   ->get_pat_entry_opd_token_exist($params['branch_id'], $params['type']);
				$regAppData = $this->Appointment_model
								   ->get_branch_last_appoinment_maxtoken($params['branch_id']);
			
				// 1) OPD‐entry count for today (or zero)
				$opdCount = (!empty($appDateOpd) && $appDateOpd['date_app'] == $todayDay)
							? (int)$appDateOpd['opd_token']
							: 0;
			
				// 2) last‐appointment count for today (or zero)
				$regCount = 0;
				if (!empty($regAppData) && !empty($regAppData['date_app'])) {
					// "YYYY-mm-dd" → [YYYY, mm, dd]
					$parts = explode('-', $regAppData['date_app']);
					if (isset($parts[2]) && $parts[2] == $todayDay) {
						$regCount = (int)$regAppData['token'];
					}
				}
			
				// 3) pick the higher one (or 0) and +1 → your new opd_token
				$params['opd_token'] = max($opdCount, $regCount) + 1;
			}
			
		}

        $params['profile_pic']=$fileName; 
        $this->db->insert('patient_entry',$params);
        $patient_id =  $this->db->insert_id();
		if($patient_id){
            $configArr = $this->Configuration_model->get_configuration();
               if($configArr['sms']=='on'){	
			     //Start SMS for Consent Confirmation of patient 
				 $patientID=base64_encode($patient_id); 	
				 $consentLink=FRONT_WEB_URL.'/patient/entry_pass/'.$patientID;
				 $shortLink=$this->shorturl->generateShortUrl($consentLink,'SHUDHI');
				 //$message="Dear $patientName your registration has been done, unique UHID number is $patientId. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
				 //$message ="Wellcome to ShuddhiHiims, click on the link $shortLink to download your gate Entry Pass. Thanks team Shuddhi Hiims";
				 $message="Welcome! Your gate entry pass is ready. Download it here: $shortLink - Jeena Sikho HiiMS";
				 $mobile = $params['contact_no'];
				 $tempId=1777178712159984175;
				 $sender = 'HIIMSH';
				 @$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender); 
				 //End SMS for Consent Confirmation of patient 
			
               }
            redirect('admin/patiententry/patient_details');
        }
        
    }
    
    function patient_details(){
		$date = $this->input->post('date');
        $branchId=$this->session->userdata('login_branch');
        $data['patient_detail'] = $this->Patient_entry_model->get_patient_entries($branchId,$date);
		$data['selected_data'] = $date;
        $data['_view'] = 'admin/gatekeeper/patient_enteries_list';
        $this->load->view('layouts/admin/body',$data);
    }
    
    function edit_patient_details(){
        $id = $this->uri->segment(4);
        $data['alldetails']= $this->Patient_entry_model->get_patient_entries_by_id($id);
        
        
        $data['_view']='admin/gatekeeper/edit_patient_entry';
        $this->load->view('layouts/admin/body',$data);
    }
    
    function update_patient_details(){
        $id = $this->uri->segment(4);
        
        $params = [
            
            'name' => html_escape($this->input->post('name')),
			'age' => html_escape($this->input->post('age')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'gender' => html_escape($this->input->post('gender')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'gatekeeper_name' => html_escape($this->input->post('gatekeeper_name')),
			'patient_problem' => html_escape($this->input->post('problems'))
	    ];
	    
	    $fileCount = count($_FILES['images']['name']);
	    
	    if($fileCount > 0 ){
        $_FILES['file']['name']     = $_FILES['images']['name']; 	
        $_FILES['file']['type']     = $_FILES['images']['type']; 
        $_FILES['file']['tmp_name'] = $_FILES['images']['tmp_name']; 
        $_FILES['file']['error']     = $_FILES['images']['error']; 
        $_FILES['file']['size']     = $_FILES['images']['size']; 
       
        $config['upload_path']          = "./public/uploads/images/patient";
        $config['allowed_types']        = "jpg|jpeg|png|pdf";
        $config['max_size']             = 2048;
        $this->load->library('upload', $config);
       
        //$upload_data = $this->upload->data('images');
            if (!$this->upload->do_upload())
    		{  
    			$error = array('error' => $this->upload->display_errors());
    			$this->session->set_flashdata('error', $error['error']);
    		}
    		else
    		{   
    		    $upload_data = $this->upload->data();
    			$report_image = "uploads/images/patient/".$upload_data['file_name'];
    		}
    		$params['profile_pic']=$report_image; 
	    }
		if($params['branch_id']){
		    $appDate = $this->Patient_entry_model->get_pat_entry_token_exist($params['branch_id']);
		  
    	    if($appDate['date_app'] == date('d')){
    	        $newToken= $appDate['token'] + 1;
    		  	$params['token']=$newToken;
    		}else{
    	  	    $params['token'] = 1;
    		}
		}
        $this->db->where('id',$id);
        $update = $this->db->update('patient_entry',$params);
       if($update){
           return redirect('admin/patiententry/patient_details');
       }else{
           $data['_view']='admin/gatekeeper/edit_patient_entry';
           $this->load->view('layouts/admin/body',$data);
       }
        
        
    }
    
    public function delete_pat(){
        $id = $this->uri->segment(4);
        $appDate = $this->Patient_entry_model->did_delete_row($id);
        if($appDate){
          redirect('admin/patiententry/patient_details');
        }
    }
    
    public function print_patient_entry(){
        ini_set('max_execution_time', 0); 
        ini_set('memory_limit','2048M');
        $id = $this->uri->segment(4);
		
		ob_start();
		$alldetails= $this->Patient_entry_model->get_patient_entries_by_id($id);
		include(APPPATH.'views/admin/gatekeeper/print_patient_entries.php');	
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
    
	function search(){	 	
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('contact_number');
			$branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;		
		}else{
			$branch_id = $_SESSION['branch_id'];
			$contact_number = $_SESSION['contact_number'];
		}
		if(!empty($branch_id)){
         $this->db->where('patient_entry.branch_id', $branch_id);		
	    } 
		
		if(!empty($contact_number)){
         $this->db->where('patient_entry.contact_no', $contact_number);
		}else{
		  $from_date=date("Y-m-d", strtotime("-3 months"));
		  $this->db->where('patient_entry.created_at >=', $from_date.' 23:59:59');  
		}
		
	    $this->db->order_by('patient_entry.created_at', 'desc');    		 
			
        $data['patient_detail'] = $this->db->get('patient_entry')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/gatekeeper/patient_enteries_list';
        $this->load->view('layouts/admin/body',$data);
	}

	
	public function update_time_out_status(){
        $id = $this->input->post('id');
        $timeouts = $this->input->post('timeouts');
        $data = array('timeouts' => $timeouts);
        $this->db->where('id', $id);
        $result=$this->db->update('patient_entry',$data);
        if($result){
            redirect('admin/patiententry/patient_details');
        }
    }
}