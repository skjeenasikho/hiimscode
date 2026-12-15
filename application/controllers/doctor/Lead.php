<?php

 /**
 * Author: Harjinder Singh
 * Desc: Lead Controller
 *
 */
class Lead extends CI_Controller{
  function __construct(){
      parent::__construct();
    $this->load->helper('url');
  $this->load->helper('form');
  $this->load->library('session');
  $this->load->library('pagination');
  $this->load->library('Customlib');
  $this->load->library('sendsmslib');
  $this->load->library('user_agent');
  $this->load->helper(array('cookie', 'url'));
  $this->load->database();
  $this->load->model('Registration_model');
    $this->load->model('Userlead_model');
  $this->load->model('Users_model');
  $this->load->model('Configuration_model');
  $this->load->model('Doctor_model');
  if(!$this->session->userdata('validated')){
      redirect('doctor/login/index');
  }

  }


  /**
  * pre booking Page for this controller.
  *@param $start - Starting of Prebooking table's index to get query
  *
  */
    function index() {
        $loginUserID = $this->session->userdata('id');
        if(isset($_POST) && count($_POST) > 0) {

            // file upload
            $is_aws = '';
            $payment_image = '';
            if($_FILES['payment_image']['name']) {
                $this->load->library('S3buckets');

                $awsFolder = 'hiims/referral_payment/';
                $uploadedFilePath = $_FILES['payment_image']['tmp_name']; 
                $fileName = $_FILES['payment_image']['name'];

                $response = $this->s3buckets->uploadS3Buckets($uploadedFilePath, $fileName, $awsFolder);
                // $response = (object) ["success" => 0];
                if($response->success == 1) {
                    $payment_image = $response->data->fileName;
                    $is_aws = 'yes';
                } else {
                    $uploadPath = FCPATH . 'public/uploads/referral_payment/';

                    // Create directory if it doesn't exist
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }

                    $config['upload_path']   = $uploadPath;
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size']      = 2048; // 2MB
                    $config['file_name']     = time() . '_' . uniqid();

                    $this->load->library('upload', $config);
                    if (!$this->upload->do_upload('payment_image')) {
                        $error = $this->upload->display_errors();
                        echo $error; // or return JSON
                        exit;
                    }
                    $uploadData = $this->upload->data();
                    $fileName   = $uploadData['file_name'];

                    $payment_image = $fileName;
                    $is_aws = 'no';
                }
            }

            $appointment_date=html_escape($this->input->post('appointment_date'));
            $params = array(
                'branch_id' => html_escape($this->input->post('branch_id')),
                'patient_name' => html_escape($this->input->post('full_name')),
                'parent_prefix' => html_escape($this->input->post('parent_prefix')),
                'parent_name' => html_escape($this->input->post('parent_name')),
                'gender' => html_escape($this->input->post('gender')),
                'age' => html_escape($this->input->post('patient_age')),
                'contact_number' => html_escape($this->input->post('contact_number')),
                'alternate_number' => html_escape($this->input->post('alternate_number')),
                'address' => html_escape($this->input->post('address')),
                'appointment_state' => html_escape($this->input->post('appointment_state')),
                'patient_type' => html_escape($this->input->post('health_card_type')),
                'patient_sub_type' => html_escape($this->input->post('health_card_subtype')),
                'benificiary_id' => html_escape($this->input->post('health_card_number')),
                'appointment_date' => date("Y-m-d", strtotime($appointment_date)),
                'source_of_reference' => html_escape($this->input->post('source_of_reference')),
                'remark' => html_escape($this->input->post('remark')),
                'added_by' =>$loginUserID,
                'added_by_doctor_or_champ' => 'doctor',

                'no_of_days' => $this->input->post('no_of_days'),
                'payment_amount' => $this->input->post('payment_amount'),
                'is_aws' => $is_aws,
                'payment_image' => $payment_image,
            );

            $contactNumber = html_escape($this->input->post('contact_number'));
            if($contactNumber) {
                $contactNumberData = $this->Userlead_model->check_exist_user_by_contact_number($contactNumber);
                $currentDate = date('Y-m-d');
                $date1 = strtotime($contactNumberData['created_at']);
                $date2 = strtotime($currentDate);
                $diff = $date2 - $date1;
                $days = floor($diff / (60 * 60 * 24));
                if($days < 90) {
                    if(!empty($contactNumberData)){
                        $reqID=$contactNumberData['id'];
                        $ContactNumber=$contactNumberData['contact_number'];
                        $this->session->set_flashdata('warning', "Patient already Added with request ID $reqID and Contact number $ContactNumber");
                        redirect('doctor/lead');
                    }
                }
            }
                
            $healthCardNumber = html_escape($this->input->post('health_card_number'));
            if($healthCardNumber) {
                $healthCardData = $this->Userlead_model->check_exist_user_by_health_card_number($healthCardNumber);
                if(!empty($healthCardData)) {
                    $reqID = $healthCardData['id'];
                    $contactNumber = $healthCardData['contact_number'];
                    $this->session->set_flashdata('warning', "Patient already Added with request ID $reqID and Contact number $contactNumber");
                        redirect('doctor/lead');
                }
            }

            $areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
            if($areaName) {
                $params['area'] = $areaName;
            }

            $userData = $this->Doctor_model->get_doctor($loginUserID);
            if($userData) {
                if($userData['manager_id'] > 0) {
                    $params['manager_id'] = $userData['manager_id'];
                } else {
                    $params['manager_id'] = $userData['id'];
                }
            }

            $registration_id = $this->Userlead_model->add_user_leads($params);
            if($registration_id) {
                $this->session->set_flashdata('success', 'Patient Request Added Successfully');
                redirect('doctor/lead');
            }
        } else {
            $data['_view'] = 'doctor/lead/index';
            $this->load->view('layouts/doctor/body',$data);
        }
    }

  /**
    * today doctor lead listing function
  * @param $start - Starting of appointment table's index to get query
    */
  function today_doctor_request(){
   $data['leads'] = $this->Userlead_model->get_today_doctor_leads();
   $data['_view'] = 'doctor/lead/today_doctor_request';
   $this->load->view('layouts/doctor/body',$data);

  }


  /**
    * doctor monthly lead listing function
  * @param $start - Starting of appointment table's index to get query
    */
 function monthly_doctor_request(){
    $data['leads'] = $this->Userlead_model->get_doctor_monthly_leads();
    $data['_view'] = 'doctor/lead/monthly_doctor_request';
    $this->load->view('layouts/doctor/body',$data);
  }


  /**
     * confirm Doctor lead listing function
   * @param $start - Starting of appointment table's index to get query
     */
  function confirmed_doctor_request($start=0){
      $limit = 10;
      $data['leads'] = $this->Userlead_model->get_confirmed_doctor_leads($limit,$start);
          //pagination
      $config['base_url'] = site_url('doctor/lead/confirmed_doctor_request');
      $config['total_rows'] = $this->Userlead_model->get_count_confirmed_doctor_leads();
      $config['per_page'] = 10;
      //Bootstrap 4 Pagination fix
      $config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination">';
      $config['full_tag_close']   = '</ul></nav></div>';
      $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
      $config['num_tag_close']    = '</span></li>';
      $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
      $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
      $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
      $config['next_tag_close']   = '<span aria-hidden="true"></span></span></li>';
      $config['next_tag_close']   = '<span aria-hidden="true">&raquo;</span></span></li>';
      $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
      $config['prev_tag_close']   = '</span></li>';
      $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
      $config['first_tag_close']  = '</span></li>';
      $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
      $config['last_tag_close']   = '</span></li>';
      $this->pagination->initialize($config);
      $data['link'] =$this->pagination->create_links();
      $data['_view'] = 'doctor/lead/confirmed_doctor_request';
      $this->load->view('layouts/doctor/body',$data);

 }


     /**
      * confirm lead Search function
    * @param $start - Starting of appointment table's index to get query
      */
    function confirm_doctor_search($start=0){
        if($this->input->post()){
          $this->session->unset_userdata('name');
          $this->session->unset_userdata('uhid');
          $this->session->unset_userdata('contact_number');
          $name =$this->input->post('name');
          $_SESSION['name'] = $name;
           $uhid =$this->input->post('uhid');
          $_SESSION['uhid'] = $uhid;
          $contact_number =$this->input->post('contact_number');
          $_SESSION['contact_number'] = $contact_number;
        }else{
          $name = $_SESSION['key'];
          $uhid = $_SESSION['uhid'];
          $contact_number = $_SESSION['contact_number'];
        }

        $limit = 10;
        $loginUserID=$this->session->userdata('id');
        $this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
        $this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
        $this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
        // $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
        if($this->session->userdata('group_id')==1){
        $this->db->where('user_leads.manager_id',$loginUserID);
        }else{
        $this->db->where('user_leads.added_by',$loginUserID);
        }
         if(!empty($name)){
              $this->db->like('user_leads.patient_name', $this->input->post('name'));
          }
        if(!empty($uhid)){
              $this->db->where('user_leads.uhid', $this->input->post('uhid'));
        }
        if(!empty($contact_number)){
              $this->db->where('user_leads.contact_number', $this->input->post('contact_number'));
        }
        $this->db->where('user_leads.added_by_doctor_or_champ','doctor');
        $this->db->where('user_leads.status','confirmed');
        $this->db->order_by('user_leads.id', 'desc');

             $this->db->limit($limit,$start);
             $data['leads'] = $this->db->get('user_leads')->result_array();
        //echo $this->db->last_query();  die;
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
          echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
          exit;
        }

        //pagination
        $config['base_url'] = site_url('doctor/lead/confirmed_doctor_request');
        $this->db->reset_query();
             if($this->session->userdata('group_id')==1){
        $this->db->like('manager_id',$loginUserID);
        }else{
         $this->db->where('added_by',$loginUserID);
        }
          if(!empty($name)){
              $this->db->where('patient_name', $this->input->post('name'));
          }
        if(!empty($uhid)){
              $this->db->where('uhid', $this->input->post('uhid'));
        }
        if(!empty($contact_number)){
              $this->db->where('contact_number', $this->input->post('contact_number'));
        }
          $this->db->where('user_leads.added_by_doctor_or_champ','doctor');
          $this->db->where('status','confirmed');
          $config['total_rows'] = $this->db->from("user_leads")->count_all_results();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
          echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
          exit;
        }
        $config['per_page'] = 10;
        // Bootstrap 4 Pagination fix
        $config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close']   = '<span aria-hidden="true"></span></span></li>';
        $config['next_tag_close']   = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close']   = '</span></li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close']  = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close']   = '</span></li>';
        $this->pagination->initialize($config);
             $data['link'] =$this->pagination->create_links();

        $data['name'] = $name;
        $data['uhid'] = $uhid;
        $data['contact_number'] = $contact_number;
        $data['_view'] = 'doctor/lead/confirmed_doctor_request';
      $this->load->view('layouts/doctor/body',$data);
    }


    /**
       * lead edit function
     * @param $start - Starting of appointment table's index to get query
       */
  function edit($leadID){
      if(isset($_POST) && count($_POST) > 0){
        $appointment_date=html_escape($this->input->post('appointment_date'));
          $params = array(
        'branch_id' => html_escape($this->input->post('branch_id')),
        'patient_name' => html_escape($this->input->post('full_name')),
        'parent_prefix' => html_escape($this->input->post('parent_prefix')),
        'parent_name' => html_escape($this->input->post('parent_name')),
        'gender' => html_escape($this->input->post('gender')),
        'age' => html_escape($this->input->post('patient_age')),
        'contact_number' => html_escape($this->input->post('contact_number')),
        'alternate_number' => html_escape($this->input->post('alternate_number')),
        'pin_code' => html_escape($this->input->post('pin_code')),
        'address' => html_escape($this->input->post('address')),
        'area_id' => html_escape($this->input->post('area')),
        'tehsil' => html_escape($this->input->post('tehsil')),
        'city' => html_escape($this->input->post('city')),
        'state' => html_escape($this->input->post('state')),
        'country' => html_escape($this->input->post('country')),
        'appointment_state' => html_escape($this->input->post('appointment_state')),
        'patient_type' => html_escape($this->input->post('health_card_type')),
        'patient_sub_type' => html_escape($this->input->post('health_card_subtype')),
        'benificiary_id' => html_escape($this->input->post('health_card_number')),
        'appointment_date' => date("Y-m-d", strtotime($appointment_date)),
        'remark' => html_escape($this->input->post('remark')),
          );

        $areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
         if($areaName){
          $params['area']=$areaName;
         }
          //echo "<pre>";
          //print_r($params); die;
         $registration_id = $this->Userlead_model->update_user_leads($leadID,$params);
               if($registration_id){
               $this->session->set_flashdata('success', 'Patient Request updated Successfully');
                   redirect('doctor/lead/edit/'.$leadID);
            }
       }else{
        $data['previous_url']=$this->agent->referrer();
        $data['lead'] = $this->Userlead_model->get_leads($leadID);
        $data['_view'] = 'doctor/lead/edit';
        $this->load->view('layouts/doctor/body',$data);
       }
      }


    /**
       * get Doctor lead details function
  	 * @param $start - Starting of appointment table's index to get query
       */
    function detail($leadID) {
        $data['previous_url'] = $this->agent->referrer();
        $data['leads'] = $this->Userlead_model->get_leads($leadID);
        $data['_view'] = 'doctor/lead/details';
        $this->load->view('layouts/doctor/body',$data);
    }


      /**
         * treatment start lead listing function
    	 * @param $start - Starting of appointment table's index to get query
         */
    	 function treatment_start($start=0){
    	    $limit = 10;
    	    $data['leads'] = $this->Userlead_model->get_doctor_treatment_start_lead($limit,$start);
            //pagination
    		$config['base_url'] = site_url('doctor/lead/treatment_start_request');
    		$config['total_rows'] = $this->Userlead_model->get_count_doctor_treatment_start_lead();
    		$config['per_page'] = 10;
    		//Bootstrap 4 Pagination fix
    		$config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination">';
    		$config['full_tag_close']   = '</ul></nav></div>';
    		$config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
    		$config['num_tag_close']    = '</span></li>';
    		$config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
    		$config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
    		$config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
    		$config['next_tag_close']   = '<span aria-hidden="true"></span></span></li>';
    		$config['next_tag_close']   = '<span aria-hidden="true">&raquo;</span></span></li>';
    		$config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
    		$config['prev_tag_close']   = '</span></li>';
    		$config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
    		$config['first_tag_close']  = '</span></li>';
    		$config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
    		$config['last_tag_close']   = '</span></li>';
    		$this->pagination->initialize($config);
            $data['link'] =$this->pagination->create_links();
    	    $data['_view'] = 'doctor/lead/treatment_start_request';
    	    $this->load->view('layouts/doctor/body',$data);

     }


     /**
      * all lead listing function
   * @param $start - Starting of appointment table's index to get query
      */
   function all_request(){
     $data['leads'] = $this->Userlead_model->get_doctor_all_leads();
     $data['_view'] = 'doctor/lead/all_request';
     $this->load->view('layouts/doctor/body',$data);
  }


  /**
   * lead Search function
 * @param $start - Starting of appointment table's index to get query
   */
  function request_search($start=0){
    if($this->input->post()){
      $this->session->unset_userdata('contact_number');
      $contact_number =$this->input->post('contact_number');
      $_SESSION['contact_number'] = $contact_number;
        $from_date =$this->input->post('from_date');
      $to_date =$this->input->post('to_date');

    }else{
      $contact_number = $_SESSION['contact_number'];
    }

    $limit = 10;
    $loginUserID=$this->session->userdata('id');
    $this->db->select('doctor.*');
		$this->db->where('id',$loginUserID);
		$this->db->where('manager_id',0);
		$getManager = $this->db->get('doctor')->row_array();

    $this->db->select('user_leads.*,branch.name as branch_name,doctor.name as doctor_name');
    $this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
    $this->db->join('doctor', 'doctor.id=user_leads.added_by', 'left');
    // $this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
    if($this->session->userdata('group_id')==1){
    $this->db->where('user_leads.manager_id',$loginUserID);
    } else if($loginUserID == $getManager['id']) {
				$this->db->where('user_leads.manager_id',$loginUserID);
		} else {
    $this->db->where('user_leads.added_by',$loginUserID);
    }
      if(!empty($from_date)){
     $this->db->where('user_leads.created_at >=', $from_date);
    }
    if(!empty($to_date)){
     $this->db->where('user_leads.created_at <=', $to_date);
    }
    if(!empty($contact_number)){
         $this->db->where('user_leads.contact_number', $this->input->post('contact_number'));
    }
      $this->db->where('user_leads.added_by_doctor_or_champ','doctor');
      $this->db->order_by('user_leads.id', 'desc');
      $this->db->limit($limit,$start);
        $data['leads'] = $this->db->get('user_leads')->result_array();
    //echo $this->db->last_query();  die;
    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
      echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      exit;
    }

    $data['contact_number'] = $contact_number;
    $data['_view'] = 'doctor/lead/all_request';
      $this->load->view('layouts/doctor/body',$data);
  }
  function branch_visiting(){
      $loginUserID=$this->session->userdata('id');
      $branchUserID=$this->session->userdata('login_branch');
      $data['branchUserID'] = $branchUserID;
      if(isset($_POST) && count($_POST) > 0){
          $visit_date = html_escape($this->input->post('visit_date'));
          $params = array(
                        'doctor_id' => $loginUserID,           
                        'branch_id' => $branchUserID,
                        'visit_branch_id' => html_escape($this->input->post('visit_branch_id')),
                        'visit_date' => date("Y-m-d", strtotime($visit_date)),
                        'remarks' => html_escape($this->input->post('remarks')),
                        'added_by' =>  $loginUserID,
                    );
          $visit_id = $this->Doctor_model->add_doctor_visit_branch($params);
          if($visit_id){
              $this->session->set_flashdata('success', 'Branch Visit Added Successfully');
              redirect('doctor/lead/branch_doctor_visit_list');
          }
      }else{
        $data['_view'] = 'doctor/lead/branch_visiting';
        $this->load->view('layouts/doctor/body',$data);
      }
  }

  /**
	 * Branch doctor visit  date listing
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function branch_doctor_visit_list(){
        $this->load->model('Branch_model');
        $data['branchs'] = $this->Branch_model->get_all_branch();
        //$data['pending'] = json_decode($this->checkDoctorDraft(_allSession('id')));
        $data['_view'] = 'doctor/lead/branch_doctor_visit_list';
        $this->load->view('layouts/doctor/body',$data);
    }

	function all_branch_doctor_visit_datatable(){
		$this->load->model('Doctor_model');
        $branch_id  =   $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
        $loginUserID=$this->session->userdata('id');
		$columns    =   [
				0=>"id",
				1=>"doctor_name",
        2=>"doctor_branch_name",
        3=>"visit_branch_name",
				4=>"visit_date",
				5=>"created_at",
				6=>"action",
			];
		 $all_branch_doctor_visit 	=  $this->Doctor_model->get_all_branch_doctor_visit_datatable($loginUserID, $_REQUEST, $columns);

	 $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 
       if( $all_branch_doctor_visit['result'] ){
		    foreach ($all_branch_doctor_visit['result'] as $key => $value) {
				$i++;
				$nestedData['id']               =   $i;
				
                	
				
				$visitDate = $value['visit_date']; // Assuming this is in 'Y-m-d' format
        $today = date('Y-m-d');

        $isPastOrToday = strtotime($visitDate) < strtotime($today);

        if ($isPastOrToday) {
            $editBtn = '<button class="btn btn-secondary btn-sm" disabled title="Cannot edit today or past visits">Edit</button>';
        } else {
            $editBtn = '<a href="' . site_url('doctor/lead/edit_branch_visiting/' . $value['id']) . '" class="btn btn-primary btn-sm" title="Edit">Edit</a>';
        }
        // Combine both
				$actionButtons = $editBtn;
        
        $nestedData['doctor_name']       =   $value['doctor_name']?$value['doctor_name']:'';
        $nestedData['doctor_branch_name']       =   $value['doctor_branch_name'] ? $value['doctor_branch_name']:'';
        $nestedData['visit_branch_name']       =   $value['visit_branch_name'] ? $value['visit_branch_name']:'';
				$nestedData['visit_date']       =   date("d-m-Y", strtotime($value['visit_date']))?date("d-m-Y", strtotime($value['visit_date'])):'';
				$nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $nestedData['action']           =   $actionButtons;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_branch_doctor_visit['totalRecord'],
            "recordsFiltered" => $all_branch_doctor_visit['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }

    function edit_branch_visiting($id) {
        $loginUserID = $this->session->userdata('id');

        // Load existing visit record
        $data['visit'] = $this->Doctor_model->get_doctor_visit_branch($id);

        // Check if the record exists
        if (!$data['visit']) {
            show_404();
        }

        // Handle form submission
        if ($_POST && count($_POST) > 0) {
            $visit_date = html_escape($this->input->post('visit_date'));
            $params = array(
                'visit_branch_id' => html_escape($this->input->post('branch_id')),
                'doctor_id' => $loginUserID,
                'visit_date' => date("Y-m-d", strtotime($visit_date)),
                'remarks' => html_escape($this->input->post('remarks')),
            );

            $this->Doctor_model->update_doctor_visit_branch($id, $params);
            $this->session->set_flashdata('success', 'Branch Visit Updated Successfully');
            redirect('doctor/lead/branch_doctor_visit_list');
        } else {
            // Load form view for editing
            $data['_view'] = 'doctor/lead/edit_branch_visiting'; // Create this view file
            $this->load->view('layouts/doctor/body', $data);
        }
    }


}
