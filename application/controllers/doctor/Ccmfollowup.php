<?php

/**
 * Author: Harjinder Singh
 * Desc:CCM Followup Controller
 *
 */
class Ccmfollowup extends CI_Controller
{
  public $validExtension;
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('videosdklib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Patient_model');
		$this->load->model('Registration_model');
		$this->load->model('Appointment_model');
		$this->load->model('Video_model');
		$this->load->model('Package_model');
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');
		$this->load->model('Consultancy_fees_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Medicine_model');
		$this->load->model('Order_model');
		$this->load->model('Kansoft_api_model');
    $this->load->model('Ccm_followup_model');


    if (!$this->session->userdata('validated')) {
    redirect('doctor/login/index');
  }

  $userGroupID = $this->session->userdata('group_id');
  $group       = [3];

  if (!in_array($userGroupID, $group)) {
    $this->session->set_flashdata('warning', 'No Permission to access this page');
    redirect('doctor');
  }
  $this->validExtension = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpeg'];
	}

  function index() {
    $request            = $_GET;
    $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_list($request);
    $data['_view']      = 'doctor/uploaded_referral/uploaded_referral_list';
    $this->load->view('layouts/doctor/body', $data);
  }


  function pending_followup() {
    $request            = $_GET;
    $data['pending_ccm_followup'] = $this->Ccm_followup_model->get_pending_ccm_followup_list($request);
    // print_r($data); die;
    $data['_view']      = 'doctor/uploaded_referral/pending_referral_list';
    $this->load->view('layouts/doctor/body', $data);
  }


  function view($id) {
    $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_by_id($id);
    $data['_view']      = 'doctor/uploaded_referral/detail';
    $this->load->view('layouts/doctor/body', $data);
  }


  function pending_detail($id) {
    $data['pending_ccm_followup'] = $this->Ccm_followup_model->get_pending_ccm_followup_by_id($id);
    $data['_view']      = 'doctor/uploaded_referral/pending_detail';
    $this->load->view('layouts/doctor/body', $data);
  }


  function edit($id) {
    // echo $id; die;
    $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_by_id($id);
    $data['_view']      = 'doctor/uploaded_referral/edit_form';
    $this->load->view('layouts/doctor/body', $data);
  }

  function update($id) {
    if(isset($id) && $id>0) {
      $getCCMFollowupId = $id;
      $checkFollowup = $this->Ccm_followup_model->get_ccm_followup_by_id($id);
      if(!empty($checkFollowup['id'])) {
          $params = [
                      'doctor_remarks' => $this->input->post('doctor_remarks'),
                   ];

          $result = $this->Ccm_followup_model->update_ccm_followup_by_id($getCCMFollowupId, $params);

          if($result) {
            $this->session->set_flashdata('success', 'CCM Followup Data Updated Successfully!');
            redirect('doctor/ccmfollowup/index');
          } else {

          }
      } else {
        $this->session->set_flashdata('error', 'Sorry Invalid Emp id!');
        redirect('doctor/ccmfollowup/index');
      }
    }
  }


  function ccm_followup_report(){
    $data['report']='';
    $data['_view'] = 'doctor/uploaded_referral/ccm_followup_report';
    $this->load->view('layouts/doctor/body',$data);
  }

}
