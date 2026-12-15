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
        $this->load->database();
    		$this->load->model('Doctor_model');
        $this->load->model('Patient_model');
        $this->load->model('Room_model');
        $this->load->helper(array('cookie', 'url'));
        $this->load->database();
    }

    /**
   * check register patient already exist or not
   */

    public function check_patient_contact_no_exist(){
        $addeBy=$this->session->userdata('id');
        $contact_number =$this->input->get('contact_number');
        $this->db->order_by('id', 'desc');
        $this->db->where('contact_number',$contact_number);
        $result = $this->db->get('user_leads')->row_array();
		    // $result = $this->db->from('user_leads')->count_all_results();
    		if(empty($result)){
            $this->db->order_by('id', 'desc');
            $this->db->where('contact_number',$contact_number);
            // $this->db->where('status','active');
            $result = $this->db->get('registration')->row_array();
            // $result = $this->db->from('registration')->count_all_results();
    		}
        //echo $this->db->last_query();
    		echo json_encode($result);
    }


    /**
     * check register patient already exist or not
     */

    public function check_register_patient_exist(){
        $branchId=$this->session->userdata('login_branch');
      $contact_number =$this->input->get('contact_number');
      $this->db->where('contact_number',$contact_number);
      $this->db->where('branch_id',$branchId);
      $this->db->order_by('id', 'desc');
      $result = $this->db->from('registration')->count_all_results();
          //echo $this->db->last_query();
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
	 * get branch doctor
	 */

	public function get_state_clinic_branch(){
		$state_name =$this->input->get('state_name');
        //$this->db->where('type', 'clinic');
		$this->db->where('state',$state_name);
    $this->db->where('status','active');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('branch')->result_array();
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
}
