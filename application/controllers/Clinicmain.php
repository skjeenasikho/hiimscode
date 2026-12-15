<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Sandeep Kumar
 * Desc:Landing Page
 */
class Clinicmain extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url');
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->helper(array('cookie', 'url'));
			 $this->load->database();
			 $this->load->model('Userlead_model');
			 $this->load->model('Therapy_model');
             $this->load->model('Registration_model');
             $this->load->model('Patient_model');
             $this->load->model('Discount_approval_model');
			 $this->load->model('Payment_model');
			 $this->load->model('Branch_model');
			 $this->load->model('Order_model');
			 $this->load->model('Patient_invoices_model');
			 $this->load->model('Discount_approval_model');
			 if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
			}
		} 

	/**
	 * dashboard Page by branch this controller.
	 *
	 */
	public function index(){

	    $groupId = $this->session->userdata('group_id');       
	    $branchId = intval($this->session->userdata('login_branch'));
        if($groupId == TPAGROUPID){
            // additional condition
            if ($branchId > 0) {
    		    redirect('Clinicmain/dashboard'); // same controller
                return;
            }
            $data['_view'] = 'tpa_dashboard';
        }else{
            $data['_view'] = 'clinic_homepage';
        }
	    $this->load->view('layouts/clinic/body',$data);
	}

    /**
	 * Index Page for this controller.
	 *
	 */
	public function dashboard(){
	    $groupId=$this->session->userdata('group_id');
		$branchId=intval($this->session->userdata('login_branch'));
		$loginBranch=$this->session->userdata('login_branch');
	    $branch_id =html_escape($this->input->post('branch_id'));
		// If branch_id not posted, use session branch_id
	    if($groupId == TPAGROUPID){
			if (empty($branch_id) && !empty($branchId) && $branchId > 0) {
			$branch_id = $branchId;
			}
	    }
		if($groupId==13){
	     $UserGroupID=$this->session->userdata('group_id');
		 $data['_view'] = 'clinic/dashboard';
		 $this->load->view('layouts/clinic/body',$data);
		}elseif($groupId==TPAGROUPID){
	     $UserGroupID=$this->session->userdata('group_id');
		 $data['_view'] = 'tpa_dashboard';
		 $data['branch_id'] = $branch_id;
		 $this->load->view('layouts/clinic/body',$data);
		}elseif($branch_id>0){
	     $this->session->set_userdata('login_branch', $branch_id);
	     $UserGroupID=$this->session->userdata('group_id');
		 $data['_view'] = 'clinic/dashboard';
		 $this->load->view('layouts/clinic/body',$data);
		}elseif($loginBranch>0){
		 $UserGroupID=$this->session->userdata('group_id');
		 $data['_view'] = 'clinic/dashboard';
		 $this->load->view('layouts/clinic/body',$data);
		}else{
		 $this->session->set_flashdata('warning', 'Please select Branch First');
		 redirect('clinicmain');
		}
	}

    /**....................................
     *  field user champion/call center list
	 *
     */
		function field_user_list(){
	     $data['field'] = $this->Userlead_model->get_field_user_list();
		 $data['_view'] = 'clinic/lead/field_user_list';
		 $this->load->view('layouts/clinic/body',$data);
		}

	/**
     * Save user field user
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){
		$params = array(
				'name' => html_escape($this->input->post('name')),
				'gender' => html_escape($this->input->post('gender')),
				'email' => html_escape($this->input->post('email')),
				'phone_number' => html_escape($this->input->post('phone_number')),
				'username' => html_escape($this->input->post('username')),
				'manager_id' => html_escape($this->input->post('manager_id')),
				'group_id' => html_escape($this->input->post('group_id')),
				'status' => html_escape($this->input->post('status')),
			);

			$data['id'] = $id;
			$password = html_escape($this->input->post('password'));
			//update
			if(isset($id) && $id>0){
			$data['field'] = $this->Userlead_model->get_field_user_detail($id);
              if(isset($_POST) && count($_POST) > 0){
                $params['status'] = html_escape($this->input->post('status'));
			    if(!empty($password)){
                 $params['password'] = md5($password);
				}
		        $this->Userlead_model->update_field_user($id,$params);
                redirect('clinicmain/field_user_list');
              }else{
                $data['_view'] = 'clinic/lead/field_user_form';
                $this->load->view('layouts/clinic/body',$data);
               }
            }  //save
		  else{
			if(isset($_POST) && count($_POST) > 0){
			  $result = $this->db->get_where('field_users',array('username'=>$params['username']))->num_rows();
			  if($result==0){
				  if(!empty($password)){
				   $params['password'] = md5($password);
				  }
				  $id = $this->Userlead_model->add_field_user($params);
				  redirect('clinicmain/field_user_list');
			  }else{
			$this->session->set_flashdata('error', 'Username already exist');
			redirect('clinicmain/field_user_list');
		   }
			}else{
			  $data['field'] = $this->Userlead_model->get_field_user_list(0);
			  $data['_view'] = 'clinic/lead/field_user_form';
			  $this->load->view('layouts/clinic/body',$data);
		   }
		  }
	}
	/**
     * Details field user
	 * @param $id - primary key to get record
	 *
     */
	function field_user_detail($id){
        $data['field'] = $this->Userlead_model->get_field_user_detail($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/lead/field_user_detail';
        $this->load->view('layouts/clinic/body',$data);
	}

	/**
     * all branch today therapy list
	 * @param $id - primary key to get record
	 *
     */
	function therapy_list(){
        $getSelectedDate = html_escape($this->input->post('selected_date'));
        $getBranchId = html_escape($this->input->post('branch_id'));
        if(!empty($getBranchId)) {
          $getBranch = $getBranchId;
        } else {
          $getBranch = "";
        }

        $data['therapy1'] = $this->Therapy_model->get_today_therapy_list($getSelectedDate,$getBranch);
		$data['therapy2'] = $this->Therapy_model->get_today_service_therapy_list($getSelectedDate,$getBranch);
		$therapy=array_merge($data['therapy1'],$data['therapy2']);
		$keys = array_column($therapy, 'created_at');
        array_multisort($keys, SORT_DESC, $therapy);
	    $data['therapy']=$therapy;
        $data['_view'] = 'clinic/therapy/today_clinic_therapy_list';
        $this->load->view('layouts/clinic/body',$data);
	}
	
	function ipd_therapy_list(){
        $getSelectedDate = html_escape($this->input->post('selected_date'));
        $getBranchId = html_escape($this->input->post('branch_id'));
        if(!empty($getBranchId)) {
          $getBranch = $getBranchId;
        } else {
          $getBranch = "";
        }

        $data['therapy1'] = $this->Therapy_model->get_today_ipd_therapy_list($getSelectedDate,$getBranch);
		$data['therapy2'] = $this->Therapy_model->get_today_ipd_service_therapy_list($getSelectedDate,$getBranch);
		$therapy=array_merge($data['therapy1'],$data['therapy2']);
		$keys = array_column($therapy, 'created_at');
        array_multisort($keys, SORT_DESC, $therapy);
	    $data['therapy']=$therapy;
        $data['_view'] = 'clinic/therapy/today_clinic_ipd_therapy_list';
        $this->load->view('layouts/clinic/body',$data);
	}

	function today_therapy_list(){
		
		// error_reporting(E_ALL);
		// ini_set('display_errors', 1);
		$getSelectedDate = $getBranch = '';
		$data['branch'] = $this->Branch_model->get_clinic_access_branch_list();
		$data['panel'] = $this->Patient_model->get_branch_panel_by_id(getBranch());

		if(isset($_GET['date']) && !empty($_GET['date']) ){
			$getSelectedDate = date('Y-m-d', strtotime($_GET['date']));
		}
		if(isset($_GET['branch']) && !empty($_GET['branch']) ){
			$getBranch = $_GET['branch'];
		}


        $therapy1 = $this->Therapy_model->get_today_therapy_list_merge($getSelectedDate,$getBranch);
		$therapy2 = $this->Therapy_model->get_today_service_therapy_list_merge($getSelectedDate,$getBranch);
		$therapy=array_merge($therapy1, $therapy2);
		$keys = array_column($therapy, 'created_at');
        array_multisort($keys, SORT_DESC, $therapy);
		$dataTherapy = [];
		if($therapy){
			foreach($therapy as $key => $value){
				$date = date('Y-m-d', strtotime(!empty($value['therapy_date']) ? $value['therapy_date'] : $value['created_at']));
				$dataTherapy[$value['patient_id']]['photo'] = !empty($value['photo']) ? ($value['is_aws'] === 'yes' ? awsBucketUrl . 'patient_photo/' . $value['photo'] : site_url('public/patientPhoto/' . $value['photo'])) : site_url('public/patientPhoto/no_image.png');
				$dataTherapy[$value['patient_id']]['branch'] = $value['branch_name'];
				$dataTherapy[$value['patient_id']]['uhid'] = $value['uhid'];
				$dataTherapy[$value['patient_id']]['uhid'] = $value['uhid'];
				$dataTherapy[$value['patient_id']]['patientName'] = $value['patient'];
				$dataTherapy[$value['patient_id']]['date'] = $date;
				$dataTherapy[$value['patient_id']]['type'] = $value['patient_services_patient_type'];
				$dataTherapy[$value['patient_id']]['service_details'][$value['id']] = ['therapy_id' =>  $value['id'], 'status' => $value['status'], 'therapy_name' => $value['therapy_name']];
				$dataTherapy[$value['patient_id']]['invoice_id'][$value['id']] = $value['invoice_id'];
				$dataTherapy[$value['patient_id']]['status'][$value['id']] = $value['status'];
			}
		}
		$data['therapy'] = $dataTherapy;
		$data['_view']   = 'clinic/therapy/today_therapy_list';
        $this->load->view('layouts/clinic/body',$data);
	}

		function exportTherapyList(){
		$getSelectedDate = $getBranch = '';
		$data['branch'] = $this->Branch_model->get_clinic_access_branch_list();
		$data['panel'] = $this->Patient_model->get_branch_panel_by_id(getBranch());

		if(isset($_GET['date']) && !empty($_GET['date']) ){
			$getSelectedDate = date('Y-m-d', strtotime($_GET['date']));
		}
		if(isset($_GET['branch']) && !empty($_GET['branch']) ){
			$getBranch = $_GET['branch'];
		}


        $therapy1 = $this->Therapy_model->get_today_therapy_list_merge($getSelectedDate,$getBranch);
		$therapy2 = $this->Therapy_model->get_today_service_therapy_list_merge($getSelectedDate,$getBranch);
		$therapy=array_merge($therapy1, $therapy2);
		$keys = array_column($therapy, 'created_at');
        array_multisort($keys, SORT_DESC, $therapy);
		$excel = $dataTherapy = [];
		$excelColumnName = [ 'Patient Name', 'UHID', 'Branch', 'Type', 'Date', 'Proceed to Bill', 'Bill Cofirmed' ];
		if($therapy){
			foreach($therapy as $key => $value){
				$date = date('Y-m-d', strtotime($value['created_at']));
				$dataTherapy[$value['patient_id']]['photo'] = !empty($value['photo']) ? ($value['is_aws'] === 'yes' ? awsBucketUrl . 'patient_photo/' . $value['photo'] : site_url('public/patientPhoto/' . $value['photo'])) : site_url('public/patientPhoto/no_image.png');
				$dataTherapy[$value['patient_id']]['branch'] = $value['branch_name'];
				$dataTherapy[$value['patient_id']]['uhid'] = $value['uhid'];
				$dataTherapy[$value['patient_id']]['uhid'] = $value['uhid'];
				$dataTherapy[$value['patient_id']]['patientName'] = $value['patient'];
				$dataTherapy[$value['patient_id']]['date'] = $date;
				$dataTherapy[$value['patient_id']]['type'] = $value['patient_services_patient_type'];
				$dataTherapy[$value['patient_id']]['invoice_id'][$value['id']] = $value['invoice_id'];
				$dataTherapy[$value['patient_id']]['status'][$value['id']] = $value['status'];
			}

			
			$i = 0;
			foreach($dataTherapy as $key => $value){
				$isInvoiceEmpty = in_array('', $value['invoice_id']);
				$isPending = in_array('pending', $value['status']); 
				$excel[$i]['Patient_Name'] = $value['patientName'];
				$excel[$i]['UHID'] = $value['uhid'];
				$excel[$i]['Branch'] = $value['branch'];
				$excel[$i]['Type'] = $value['type'];
				$excel[$i]['Date'] = date('d-m-Y', strtotime($value['date']));
				$status = 'Complete';
				if($isInvoiceEmpty){ 
					if($isPending){ 
						$status = 'Pending';
					}
				}
				$excel[$i]['Proceed_to_Bill'] = $status;
				$excel[$i]['Bill_Cofirmed'] = (!$isInvoiceEmpty)?'Completed': 'Pending';
				$i++;
			}
		}

		downloadExcel([
			'name' => 'today_therapy_list',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => array_keys(reset($excel)),
			'fileName' => date('d-m-y').'-today_therapy_list',
			'excelData' => $excel
		]);
	}

	  /**
     * all branch today therapy list
   * @param $id - primary key to get record
   *
     */
  function therapy_list_for_reception(){
    $getSelectedDate = html_escape($this->input->post('selected_date'));
        $data['therapy1'] = $this->Therapy_model->get_today_therapy_list_for_reception($getSelectedDate);
    $data['therapy2'] = $this->Therapy_model->get_today_service_therapy_list_for_reception($getSelectedDate);
    $therapy=array_merge($data['therapy1'],$data['therapy2']);
    $keys = array_column($therapy, 'created_at');
        array_multisort($keys, SORT_DESC, $therapy);
      $data['therapy']=$therapy;
        $data['_view'] = 'clinic/therapy/today_clinic_therapy_list_for_reception';
        $this->load->view('layouts/clinic/body',$data);
  }

		/**
     * all branch today therapy list
	 * @param $id - primary key to get record
	 *
     */
	function therapy_detail($UHID,$therapyID){
		$patientData=$this->Registration_model->get_patient_registration_by_uhid($UHID);
		//$this->session->set_userdata('login_branch', $patientData['branch_id']);
		if($patientData['patient_type']=='NORMAL' || $patientData['patient_type']=='TPA (Private Insurance)'){
		$therapyData = $this->Therapy_model->get_patient_service_byid($therapyID);
		if($therapyData['patient_type']=='opd'){
		 redirect('clinic/appointment/service_therapy/'.$therapyData['patient_id']);
		}else{
		 redirect('clinic/patient/service_therapy/'.$therapyData['patient_id']);
		}
		}else{
	    $therapyData = $this->Therapy_model->get_patient_therapy_byid($therapyID);
		if($therapyData['patient_type']=='opd'){
		 redirect('clinic/appointment/therapy/'.$therapyData['patient_id']);
		}else{
		 redirect('clinic/patient/therapy/'.$therapyData['patient_id']);
		}
		}
	}
	
			/**
     * all branch today therapy list
	 * @param $id - primary key to get record
	 *
     */
	function therapy_bulk_bill(){
	    $getSelectedDate = date('Y-m-d');
        //$getSelectedDate = date('2024-03-13');
        $data['therapy1'] = $this->Therapy_model->get_today_bill_pending_therapy_list($getSelectedDate);
		$data['therapy2'] = $this->Therapy_model->get_today_service_bill_pending_therapy_list($getSelectedDate);
		$therapy=array_merge($data['therapy1'],$data['therapy2']);
		$keys = array_column($therapy, 'created_at');
        array_multisort($keys, SORT_DESC, $therapy);
	    //echo "<pre>";
	    //print_r($therapy);
	    //die;
	    $data['therapy']=$therapy;
        $data['_view'] = 'clinic/therapy/today_clinic_therapy_bulk_bill';
        $this->load->view('layouts/clinic/body',$data);
	}
	
	/**
     * panel patient bulk service bill
	 * @param $id - primary key to get record
	 *
     */
	function therapy_bulk_bill_proceed(){
	    if(isset($_POST) && count($_POST) > 0){
	    $todayDate = date('Y-m-d');     
	    $patientIds =$this->input->post('patientIds');
	    $params = array('status' => 'completed','therapy_date' => $todayDate,'therapist_remark' => '');
	    foreach($patientIds as $patientId){
	     $therapyIds =$this->input->post('therapyIds_'.$patientId);
	     $patientType =$this->input->post('patient_type_'.$patientId);
	     if($patientType!='NORMAL' || $patientType=='TPA (Private Insurance)'){
	        $therapyIDArr = explode(',',$therapyIds);     
	        foreach($therapyIDArr as $therapyId){
	         $updStatus = $this->Patient_model->update_all_patient_therapy($therapyId,$params);
	        }
	        
	        $patient_id=$patientId; 
	       	$loginUserID=$this->session->userdata('id');
			$invoice_date = date('Y-m-d');
			$patientData = $this->Patient_model->get_patient($patient_id);
			$patientBranchID=$patientData['branch_id'];
		 	$PatientServices = $this->Therapy_model->get_patient_extra_therapy($patient_id);
			if(!empty($PatientServices)){
			$patientDiscount=$this->Discount_approval_model->get_patient_service_discount($patient_id);
			$patientDetails=$this->Payment_model->get_patient_payment_details($patient_id);
			$branchDetail=$this->Branch_model->get_branch($patientBranchID);
			
			$totalServicesPrice=0; 
			$totalQty=0;
			$orderArr1=array();
			foreach($PatientServices as $Service){ 
	         $serviceTotal=$Service['total']*$Service['therapy_price']; 
			 $totalServicesPrice = $totalServicesPrice + $serviceTotal;
			 $totalQty+=$Service['total'];
			} 
			if(!empty($patientDiscount)){ 	 
			  if($patientDiscount['discount_percentage']){
			   $disPercentage = $patientDiscount['discount_percentage'];	  
			   $totalDiscountPrice= $totalServicesPrice * ($patientDiscount['discount_percentage'] / 100);
			  }else{
			   $disPercentage = ($patientDiscount['discount_fixed'] * 100) / $totalServicesPrice;	  
			   $totalDiscountPrice=$patientDiscount['discount_fixed']; 
			  }
			}else{ 
			 $disPercentage=0;
			 $totalDiscountPrice=0; 
			}
		
			$totalPayable=$totalServicesPrice-$totalDiscountPrice;
			$totalPayable = $this->Order_model->number_decimal_format($totalPayable);
			$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
		    $newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
			$invoice['patient_id']=$patientDetails['id'];
			$invoice['branch_id']=$branchDetail['id'];
			$invoice['uhid']=$patientDetails['uhid'];
			$invoice['patient_name']=$patientDetails['patient'];
			$invoice['patient_location']=$patientDetails['state'];
			$invoice['patient_address']=$patientDetails['address'];
			$invoice['billing_location']=$patientDetails['address'];
			$invoice['company_initials']='JS';
			$invoice['year']=date('Y');
			$invoice['month']=date('m');
			$invoice['serial_no']=$newSerialNo;
			$invoice['payment_type']='service';
			$invoice['payment_status']='paid';
			$invoice['amount_with_tax']=$totalPayable;
			$invoice['amount_without_tax']=$totalPayable;
			$invoice['patient_type']='non_opd';
			$invoice['added_by'] = $loginUserID;
			$invoice['created']=$invoice_date.' '.date('h:i:s');
			$invoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			if($invoiceID){
			 if(!empty($patientDiscount)){
			  $updInvoice=array('invoice_id'=>$invoiceID);
			  $this->Discount_approval_model->update_discount_approval($patientDiscount['id'],$updInvoice);
			  }
			  $PatientServiceList = $this->Therapy_model->get_patient_extra_therapy_list($patient_id);
			  $thrInvoice=array('invoice_id'=>$invoiceID);
		      foreach($PatientServiceList as $Service){ 
		       $this->Therapy_model->update_patient_therapy($Service['id'],$thrInvoice);
		      }
			 }
			}	
	     }
      }
       $this->session->set_flashdata('success', 'Patient service order created successfully');
       redirect('clinicmain/therapy_bulk_bill');
     }
  }
 	   
}
