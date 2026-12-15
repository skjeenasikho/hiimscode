<?php

 /**
 * Author: Harjinder Singh
 * Desc:Trackorder Controller
 *
 */
class Trackorder extends CI_Controller{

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
      $this->load->model('Followup_model');
      $this->load->model('Registration_model');
      $this->load->model('Diagnosis_model');
      $this->load->model('Kansoft_api_model');
      if(!$this->session->userdata('validated')){
        redirect('team/login/index');
      }
  }


  /**
     * get order status
   * @param $id - primary key to get record
   *
     */
  function index(){
      $searchType=html_escape($this->input->post('searchOrderType'));
      $search_number=html_escape($this->input->post('order_search_number'));
      //echo "type: ".$searchType." number: ".$search_number; die;
      if($searchType=='mobile_number'){
          if($search_number)
            $data['order_detail'] = $this->Kansoft_api_model->getorderstatusbymobile($search_number);
            $data['_view'] = 'team/track_orders/index';
         } else {
           // echo $search_number; die;
           if($search_number)
           // echo $search_number; die;
            // $data['order_detail'] = $this->Kansoft_api_model->getorderstatus($search_number);
            $data['order_detail'] = $this->Kansoft_api_model->getorderstatus22($search_number);
            $data['_view'] = 'team/track_orders/track_by_order_id';
            // print_r($data); die;
         }
      //print_r($data['order_detail']);
      $this->load->view('layouts/team/body',$data);
  }

}
