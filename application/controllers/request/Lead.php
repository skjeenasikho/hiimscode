<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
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
		if(!$this->session->userdata('validated')){
				redirect('request/login/index');
		}

    }

	 /**
	 * pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
	function index(){
	     $loginUserID=$this->session->userdata('id');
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
			'address' => html_escape($this->input->post('address')),
			'appointment_state' => html_escape($this->input->post('appointment_state')),
			'patient_type' => html_escape($this->input->post('health_card_type')),
			'patient_sub_type' => html_escape($this->input->post('health_card_subtype')),
			'benificiary_id' => html_escape($this->input->post('health_card_number')),
			'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
			'appointment_date' => date("Y-m-d", strtotime($appointment_date)),
			'remark' => html_escape($this->input->post('remark')),
			'added_by' =>$loginUserID,
            );
			$contactNumber=html_escape($this->input->post('contact_number'));
			if($contactNumber){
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
                   redirect('request/lead');
          }
        }

			}
			$healthCardNumber=html_escape($this->input->post('health_card_number'));
			if($healthCardNumber){
			  $healthCardData = $this->Userlead_model->check_exist_user_by_health_card_number($healthCardNumber);
			  if(!empty($healthCardData)){
				 $reqID=$healthCardData['id'];
				 $contactNumber=$healthCardData['contact_number'];
				 $this->session->set_flashdata('warning', "Patient already Added with request ID $reqID and Contact number $contactNumber");
                 redirect('request/lead');
			  }
			}
			$areaName=$this->Registration_model->get_area_name_by_id($params['area_id']);
			 if($areaName){
			  $params['area']=$areaName;
			 }
			 $userData=$this->Users_model->get_field_user($loginUserID);
			 if($userData){
				if($userData['manager_id']>0){
                $params['manager_id']=$userData['manager_id'];
				}else{
				$params['manager_id']=$userData['id'];
				}
			 }
			 $registration_id = $this->Userlead_model->add_user_leads($params);
             if($registration_id){
		         $this->session->set_flashdata('success', 'Patient Request Added Successfully');
                 redirect('request/lead');
			    }
		 }else{
		   $data['_view'] = 'request/lead/index';
		   $this->load->view('layouts/request/body',$data);
         }
	 }

  /**
     * current day/today lead listing function
	 * @param $start - Starting of appointment table's index to get query
     */
 function today_request(){
	$data['leads'] = $this->Userlead_model->get_today_leads();
	$data['_view'] = 'request/lead/today_request';
	$this->load->view('layouts/request/body',$data);

 }

   /**
     * monthly lead listing function
	 * @param $start - Starting of appointment table's index to get query
     */
  function monthly_request(){
	$data['leads'] = $this->Userlead_model->get_monthly_leads();
    $data['_view'] = 'request/lead/monthly_request';
	$this->load->view('layouts/request/body',$data);

 }

    /**
     * all lead listing function
	 * @param $start - Starting of appointment table's index to get query
     */
  function all_request(){
	$data['leads'] = $this->Userlead_model->get_all_leads();
    $data['_view'] = 'request/lead/all_request';
	$this->load->view('layouts/request/body',$data);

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
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
		if($this->session->userdata('group_id')==1){
		$this->db->where('user_leads.manager_id',$loginUserID);
		}else{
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
		$data['_view'] = 'request/lead/all_request';
	    $this->load->view('layouts/request/body',$data);
	}


  /**
     * confirm lead listing function
	 * @param $start - Starting of appointment table's index to get query
     */
  function confirmed_request($start=0){
	    $limit = 10;
	    $data['leads'] = $this->Userlead_model->get_confirmed_leads($limit,$start);
        //pagination
		$config['base_url'] = site_url('request/lead/confirmed_request');
		$config['total_rows'] = $this->Userlead_model->get_count_confirmed_leads();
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
	    $data['_view'] = 'request/lead/confirmed_request';
	    $this->load->view('layouts/request/body',$data);

 }

    /**
     * confirm lead Search function
	 * @param $start - Starting of appointment table's index to get query
     */
	function confirm_search($start=0){
		if($this->input->post()){
			$this->session->unset_userdata('name');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
			$this->session->unset_userdata('lead_date');
			$name =$this->input->post('name');
			$_SESSION['name'] = $name;
			 $uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
			$lead_date =$this->input->post('lead_date');
			$_SESSION['contact_number'] = $lead_date;
		}else{
			$name = $_SESSION['key'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
			$lead_date = $_SESSION['lead_date'];
		}

		$limit = 10;
		$loginUserID=$this->session->userdata('id');
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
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
		if(!empty($lead_date)){
		 $this->db->where('user_leads.confirm_date', $lead_date);
		}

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
		$config['base_url'] = site_url('request/lead/confirmed_request');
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
		$data['lead_date'] = $lead_date;
		$data['_view'] = 'request/lead/confirmed_request';
	    $this->load->view('layouts/request/body',$data);
	}

	/**
     * treatment start lead listing function
	 * @param $start - Starting of appointment table's index to get query
     */
	 function treatment_start($start=0){
	    $limit = 10;
	    $data['leads'] = $this->Userlead_model->get_treatment_start_lead($limit,$start);
        //pagination
		$config['base_url'] = site_url('request/lead/treatment_start_request');
		$config['total_rows'] = $this->Userlead_model->get_count_treatment_start_lead();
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
	    $data['_view'] = 'request/lead/treatment_start_request';
	    $this->load->view('layouts/request/body',$data);

 }

    /**
     * treatment start lead Search function
	 * @param $start - Starting of appointment table's index to get query
     */
	function treatment_search($start=0){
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
		$this->db->select('user_leads.*,branch.name as branch_name,field_users.name as field_user_name,field_user_group.name as group_name');
		$this->db->join('user_leads', 'user_leads.uhid=patient_invoices.uhid', 'LEFT');
		$this->db->join('branch', 'branch.id=user_leads.branch_id', 'left');
		$this->db->join('field_users', 'field_users.id=user_leads.added_by', 'left');
		$this->db->join('field_user_group', 'field_user_group.id=field_users.group_id', 'left');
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
	    $this->db->where('user_leads.status','confirmed');
		$this->db->where('user_leads.treatment_start','1');
		$this->db->order_by('user_leads.id', 'desc');

        $this->db->limit($limit,$start);
        $data['leads'] = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		//pagination
		$config['base_url'] = site_url('request/lead/treatment_start_request');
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
	    $this->db->where('status','confirmed');
		$this->db->where('treatment_start','1');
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
		$data['_view'] = 'request/lead/treatment_start_request';
	    $this->load->view('layouts/request/body',$data);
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
                 redirect('request/lead/edit/'.$leadID);
			    }
		 }else{
			$data['previous_url']=$this->agent->referrer();
			$data['lead'] = $this->Userlead_model->get_leads($leadID);
			$data['_view'] = 'request/lead/edit';
			$this->load->view('layouts/request/body',$data);
		 }
    }

  /**
     * get lead details function
	 * @param $start - Starting of appointment table's index to get query
     */
   function detail($leadID){
	 $data['previous_url']=$this->agent->referrer();
	 $data['leads'] = $this->Userlead_model->get_leads($leadID);
     $data['_view'] = 'request/lead/details';
	 $this->load->view('layouts/request/body',$data);
    }

}
//End of history controller
