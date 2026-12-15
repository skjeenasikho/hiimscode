<?php

 /**
 * Desc:AjaxData Controller
 *
 */
class Ajaxdata extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->model('Patient_model');
		$this->load->model('Room_model');
		$this->load->model('Kansoft_api_model');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
    }

    /**
	 * get Himms Hospital Branches
	 */

	public function get_himms_hospital(){
		$leadBy =$this->input->get('lead_by');
    $himmsType =$this->input->get('himms_type');
		$this->db->where('type',$himmsType);
    $this->db->where('branch_status','active');
		$this->db->order_by('id', 'asc');
		$result = $this->db->get('branch')->result_array();
		echo json_encode($result);
	}


  /**
 * get Himms Hospital Branches Show to AGents
 */

public function get_himms_hospital_show_to_agents(){
  $leadBy =$this->input->get('lead_by');
  $himmsType =$this->input->get('himms_type');
  if($himmsType != "both") {
    $this->db->where('type',$himmsType);
  }
  $this->db->where('branch_status','active');
  $this->db->where('show_to_agent','yes');
  $this->db->order_by('id', 'asc');
  $result = $this->db->get('branch')->result_array();
  // echo $this->db->last_query();
  echo json_encode($result);
}


function get_hiims_home_package_details(){
      $packageid =$this->input->get('package_id');
  $this->db->where('id',$packageid);
  $this->db->order_by('id', 'desc');
  $result = $this->db->get('hiims_home_package')->row_array();
      //echo $this->db->last_query();
  echo json_encode($result);
}

    /**
    * get Himms home Package
    */
    public function reffer_to_himms_home() {
      $this->db->where('package_type',1);
      $this->db->order_by('id', 'asc');
      $result = $this->db->get('package')->result_array();
      echo json_encode($result);
    }


    /**
       * Details Hiims package
     * @param $id - primary key to get record
     *
       */
    function get_hiims_package_details(){
          $packageid =$this->input->get('package_id');
      $this->db->where('id',$packageid);
      $this->db->order_by('id', 'desc');
      $result = $this->db->get('hiims_home_package')->row_array();
          //echo $this->db->last_query();
      echo json_encode($result);
    }


    /**
    * get Himms home Package
    */
    public function reffer_to_himms_home_package() {
      // $this->db->where('package_type',1);
      $this->db->order_by('id', 'desc');
      $result = $this->db->get('hiims_home_package')->result_array();
      echo json_encode($result);
    }


    /**
     * check pre register patient already exist or not
     */

    public function get_sms_history_by_id(){
       $branchId=$this->session->userdata('login_branch');
      $sms_history_id =$this->input->get('sms_history_id');
      $this->db->select('sms_history.*');
      // $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
      $this->db->where('id',$sms_history_id);
      $result = $this->db->get('sms_history')->row_array();
      // echo $this->db->last_query();
      echo json_encode($result);
    }


    public function check_patient_name_already_exists() {
      // echo $patientName; die;
      $patientName =$this->input->get('pataent_name');
      $contactNo =$this->input->get('contact_number');
      $this->db->select('pre_registration.*');
      $this->db->where('pre_registration.patient =', $patientName);
      $this->db->where('pre_registration.contact_number =', $contactNo);
      $result = $this->db->get('pre_registration')->row_array();

      $db_error = $this->db->error();
      if (!empty($db_error['code'])) {
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      // echo $this->db->last_query();
      echo json_encode($result);
    }


    /**
     * check pre register patient already exist or not
     */

    public function get_medicines_by_order_id(){
       $branchId=$this->session->userdata('login_branch');
      $orderID =$this->input->get('order_id');
      $this->db->select('orders.*');
      // $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
      // $this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
      $this->db->where('orders.id',$orderID);
      // //$this->db->where('branch_id',$branchId);
      $result = $this->db->get('orders')->row_array();
      // echo $this->db->last_query();
      // echo $result['order_detail'];
      $getData = unserialize($result['order_detail']);
      $i=0;
      $arrData = array();
      $cteatedAt = $result['created_at'];
      foreach($getData as $key => $value) {
        $getId = $value['producT_ID'];
        $qty = $value['quantity'];
        // $result['get_p_qty'] = $qty;
        //echo $getId;
        $this->db->select('medicine.*');
        $this->db->where('medicine.branch_id',1);
        $this->db->where('medicine.product_id',$getId);
        $result = $this->db->get('medicine')->row_array();
        // echo $this->db->last_query();
        $result['get_p_qty'] = $qty;
        $result['set_created_at'] = $cteatedAt;
        $orderArray[] = array_merge($arrData, $result);
      }
      echo json_encode($orderArray);
      // echo json_encode($result);
    }



    /**
     * check pre register patient alternate number already exist or not
     */

    public function check_alternate_number_already_exist(){
      $branchId=$this->session->userdata('login_branch');
      $contact_number =$this->input->get('contact_number');
      $alternate_no =$this->input->get('alternate_no');
      $this->db->select('pre_registration.id as pid, pre_registration.alternate_number, pre_registration.patient, pre_registration.contact_number, pre_registration.booking_type, pre_registration.lead_type, DATE_FORMAT(pre_registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
      // $this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
      $this->db->join('branch', 'branch.id=pre_registration.branch_id OR branch.id=pre_registration.clinic_branch_id', 'LEFT');
      $this->db->where('pre_registration.alternate_number',$alternate_no);
      $this->db->or_where('pre_registration.contact_number',$alternate_no);
        // $this->db->where('pre_registration.himms_booking_followup_checked =', null);
      //$this->db->where('branch_id',$branchId);
      $result = $this->db->get('pre_registration')->row_array();
      // echo $this->db->last_query();
      if(empty($result)){
         $this->db->select('id');
         $this->db->where('alternate_number',$alternate_no);
         $this->db->where('status','active');
         $result = $this->db->get('user_leads')->row_array();
      }
      // echo $this->db->last_query();
      echo json_encode($result);
    }


    public function book_clinic_appointment_to_bodyshudhi() {
      $clinicAppointmentParams = array(
        "clinic" => html_escape($this->input->get('clinic')),
        "cname" => html_escape($this->input->get('cname')),
        "phoneno" => html_escape($this->input->get('phoneno')), //7888604798
        "comments" => html_escape($this->input->get('comments')),
        "date" => html_escape($this->input->get('date')),
        "time" => html_escape($this->input->get('time')),
        "district" => html_escape($this->input->get('district')),
        "state" => html_escape($this->input->get('state'))
      );
      ob_end_clean();
      header("Connection: close");
      ignore_user_abort();
      ob_start();
      // echo ('Closing Curl Request');
      $size = ob_get_length();
      header("Content-Length: $size");
      ob_end_flush();
      flush();
      // echo "clinic: ".html_escape($this->input->get('clinic'))." cname: ".html_escape($this->input->get('cname'))." phoneno: ".html_escape($this->input->get('phoneno'))." comments: ".html_escape($this->input->get('comments'))." date: ".html_escape($this->input->get('date'))
      // ." time ".html_escape($this->input->get('time'))." district: ".html_escape($this->input->get('district'))." state: ".html_escape($this->input->get('state'));
      // die;
      $clinicAppointmentUrl = "https://bodyshudhi.com/admin/API/Clinics/addClinicAppointmentByClinicPage";
      $method = "POST";
      $ch = curl_init($clinicAppointmentUrl);
      curl_setopt($ch, CURLOPT_ENCODING, '');
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
      curl_setopt($ch, CURLOPT_TIMEOUT, 10);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
              'Content-Type:application/json'
          ));
      // curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
      // curl_setopt($ch, CURLOPT_USERPWD, $branchUser);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($clinicAppointmentParams));
      $result=curl_exec($ch);
      curl_close($ch);

      // ob_end_clean();
      // header("Connection: close");
      // ignore_user_abort();
      // ob_start();
      // echo ('Closing Curl Request');
      // $size = ob_get_length();
      // header("Content-Length: $size");
      // ob_end_flush();
      // flush();
      // return json_decode($result);
      // $data = json_encode($result);
      // $data = json_decode($data);
      // $apiMessage = $data->message;
    }
    
    public function check_kansoft_order_history_byphone(){
    	$mobile =$this->input->get('contact_number');
    	$result=$this->Kansoft_api_model->getorderstatusbymobile($mobile);
        echo json_encode($result->data);
    }

  }



//End of Branch controller
