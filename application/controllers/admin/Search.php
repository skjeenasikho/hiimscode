<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Patient Controller
 *
 */
class Search extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
		$this->load->model('Search_model');
		$this->load->model('Patient_model');
		$this->load->model('Appointment_model');
	    $this->load->model('Configuration_model');	
	    $this->load->model('Registration_model');
        if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){	
          if(isset($_POST) && count($_POST) > 0){ 
		    $select_option = html_escape($this->input->post('select_option'));
			if($select_option=='order_number'){
			 $search = html_escape($this->input->post('search'));	
			 $branchId=$this->session->userdata('login_branch');
             $this->db->select('orders.*,branch.name as branch_name');
			 $this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
			 if($branchId>0){
		        $this->db->where('orders.branch_id', $branchId);
	         }
			 $this->db->where('orders.id', $search);
			 $this->db->order_by('orders.id', 'desc');
			 $data['order'] = $this->db->get('orders')->result_array();
			 $data['_view'] = 'admin/search/order';
			 $this->load->view('layouts/admin/body',$data);
			 
			}else{	
		    $search = html_escape($this->input->post('search'));
			$branchId=$this->session->userdata('login_branch');
			$this->db->select('registration.id,registration.s_uhid,registration.uhid,registration.patient,registration.gender,registration.age,registration.contact_number,registration.pin_code,registration.address,registration.tehsil,registration.city,registration.state');
			$this->db->join('appointment', 'appointment.patient_id=registration.id', 'LEFT');
			$this->db->join('patient', 'patient.patient_id=registration.id', 'LEFT');
			if($branchId>0){
			$this->db->group_start();	
			$this->db->where('appointment.branch_id', $branchId);
			$this->db->or_where('patient.branch_id', $branchId);
			$this->db->group_end();
		    }
			if($select_option=='uhid'){
          $where = "CONVERT(registration.uhid USING utf8mb4) = " . $this->db->escape($search);  
          $this->db->where($where, NULL, FALSE);  
			 //$this->db->where('registration.uhid', $search);
			}
			if($select_option=='phone'){
			 $this->db->where('registration.contact_number', $search);
			}
		   if($select_option=='patient_name'){
          $where = "CONVERT(registration.patient USING utf8mb4) = " . $this->db->escape($search);  
          $this->db->where($where, NULL, FALSE);   
			 //$this->db->where('registration.patient', $search);	
			}
			$this->db->group_by('registration.uhid'); 
			$this->db->limit(100);
			$data['patientDetail'] = $this->db->get('registration')->result_array();
			//pre($data['patientDetail']);
			//echo $this->db->last_query();die;
			$data['_view'] = 'admin/search/index';
			$this->load->view('layouts/admin/body',$data);
			}
			}else{		  
			$data['_view'] = 'admin/search/index';
			$this->load->view('layouts/admin/body',$data);
			}
		
	}
	
	  function patient_panel($id=-1) {
      $data['id'] = $id;
      if(isset($id) && $id>0){
          $type = $_GET['type'];
          $data['patientType']=$type;
          if($type=='app'){
           $data['patient'] = $this->Appointment_model->get_appointment($id);
           $data['productBill'] = $this->Search_model->get_patient_product_bill_count($id,'opd');
          }else{
           $data['patient'] = $this->Patient_model->get_patient($id);   
           $data['productBill'] = $this->Search_model->get_patient_product_bill_count($id,'non_opd');
          }
          $data['_view'] = 'admin/search/patient_panel_update';
          $this->load->view('layouts/admin/body',$data);
      }
   }
   
   public function patient_panel_update($id=-1){
        echo $uhid = html_escape($this->input->post('uhid'));	
        echo $patientType = html_escape($this->input->post('patientType'));
        $patientPanel= html_escape($this->input->post('patient_panel'));
        if($patientType=='app'){
          $patient=$this->Appointment_model->get_appointment($id); 
          if($patient){
             $this->Search_model->patient_panel_update($id,$uhid,$patientType,$patientPanel); 
             $this->session->set_flashdata('success', 'Patient Panel updated successfully');
             redirect("admin/search/patient_panel/$id?type=$patientType");   
          }else{
             $this->session->set_flashdata('error', 'app Patient not found! please try again');
             redirect("admin/search/patient_panel/$id?type=$patientType");   
          }
        }else{
          $patient = $this->Patient_model->get_patient($id); 
            if($patient){
             $this->Search_model->patient_panel_update($id,$uhid,$patientType,$patientPanel); 
             $this->session->set_flashdata('success', 'Patient Panel updated successfully');
             redirect("admin/search/patient_panel/$id?type=$patientType");   
          }else{
             $this->session->set_flashdata('error', 'pp Patient not found! please try again');
             redirect("admin/search/patient_panel/$id?type=$patientType");   
          }
        }
       
   }
   
      public function patient_app_change($id=-1){
       $data['id'] = $id;
      if(isset($id) && $id>0){
          $type = $_GET['type'];
          $data['patientType']=$type;
          if($type=='app'){
           $data['patient'] = $this->Appointment_model->get_appointment($id);
           $data['productBill'] = $this->Search_model->get_patient_product_bill_count($id,'opd');
          }
          $data['_view'] = 'admin/search/patient_appointment_update';
          $this->load->view('layouts/admin/body',$data);
      }
       
   }
   
   public function patient_appointment_update($id=-1){
        $uhid = html_escape($this->input->post('uhid'));	
        $patientType = html_escape($this->input->post('patientType'));
        $dateApp = html_escape($this->input->post('date_app'));
        if($patientType=='app'){
           $regData=$this->Registration_model->get_patient_registration_by_uhid($uhid);
           echo $regOnlyDate = date('Y-m-d',strtotime($regData['created_at']));
           if($regOnlyDate > $dateApp) {
              $this->db->set('date_app', $dateApp)->set('created_at',$dateApp.' '.date('H:i:s'))->where('id', $id)->where('uhid', $uhid)->update('appointment');
              $result=$this->db->set('created_at', $dateApp.' '.date('H:i:s'))->where('uhid', $uhid)->update('registration');
              }else{
               $this->db->set('date_app', $dateApp)->set('created_at',$dateApp.' '.date('H:i:s'))->where('id', $id)->where('uhid', $uhid)->update('appointment');
            }
           $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	    $this->session->set_flashdata('success', 'Patient appointment Date updated successfully');
        redirect("admin/search/patient_app_change/$id?type=$patientType"); 
	    }
       
   }
	
	
}
//End of Patient controller
