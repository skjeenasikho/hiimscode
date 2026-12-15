<?php

 /**
 * Author: Amirul Momenin
 * Desc:Appointment Controller
 *
 */
class Invoice extends CI_Controller{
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
		$this->load->model('Appointment_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Order_model');
		$this->load->model('Package_model');
		$this->load->model('Discount_approval_model');
		$this->load->model('Therapy_model');
		$this->load->model('Branch_model');
		$this->load->model('Registration_model');
		$this->load->model('Lab_test_model');
		if(!$this->session->userdata('validated')){
				redirect('admin/login/index');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */


    /**
     * Export appointment
	 * @param $export_type - CSV or PDF type
     */
	function export($id=null){
		    $invoiceDetail=$this->Patient_invoices_model->get_order_invoice_byincid($id);
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
			//echo "<pre>";
			//print_r($invoiceDetail); die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/invoices/order_invoice.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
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

	/**
     * Invoice view and edit
	 * @param $export_type - CSV or PDF type
     */
	 function view($id=null){		
		$data['id'] = $id;
		if(isset($id) && $id>0){
		   $loginUserID=$this->session->userdata('group_id');	
		   $data['invoice'] = $this->Patient_invoices_model->get_invoice($id);
		   $data['therapy'] = $this->Patient_invoices_model->get_invoice_therapy_list($id);			   
			$createdDate=date('Y-m-d', strtotime($data['invoice']['created'])); 
			$invoiceDate = strtotime($createdDate);
			$editDateBegin = strtotime(date('Y-m-01', strtotime('-1 months')));
			$editDateEnd = strtotime(date('Y-m-t', strtotime('last day of previous month')));
			//$invLockDate = strtotime(date('Y-m-10'));
			$invLockDate = strtotime(date('Y-m-30'));
			
			$currentDate = strtotime(date('Y-m-d'));
			if($invoiceDate >= $editDateBegin){
				if($currentDate <= $invLockDate){
				    $getPatientArr = $this->Registration_model->get_patient_registration_by_uhid($data['invoice']['uhid']);
						if($getPatientArr['patient_type']!='NORMAL'){
						 $data['_view'] = 'clinic/invoices/invoice_therapy_detail';
						 $this->load->view('layouts/clinic/body',$data);
						}else{
						 $this->session->set_flashdata('warning', 'Invoice Locked for Normal Patient');
						  if($data['invoice']['patient_type']=='opd'){
							redirect('clinic/appointment/bill/'.$data['invoice']['patient_id']); 
						  }else{
							redirect('clinic/patient/bill/'.$data['invoice']['patient_id']);
						  }	
						}
				 }else{
				   if(($invoiceDate >= $editDateBegin) && ($invoiceDate <= $editDateEnd)){
					if($loginUserID==18){
						 redirect('clinic/invoice/locked_invoice_view/'.$id);	
			             }else{	
						 $this->session->set_flashdata('warning', 'Edit Locked On 7th of every Month');
						  if($data['invoice']['patient_type']=='opd'){
							redirect('clinic/appointment/bill/'.$data['invoice']['patient_id']); 
						  }else{
							redirect('clinic/patient/bill/'.$data['invoice']['patient_id']);
						  }
						 } 
					}else{
                     $getPatientArr = $this->Registration_model->get_patient_registration_by_uhid($data['invoice']['uhid']);
						if($getPatientArr['patient_type']!='NORMAL'){
						 $data['_view'] = 'clinic/invoices/invoice_therapy_detail';
						 $this->load->view('layouts/clinic/body',$data);
						}else{
						 $this->session->set_flashdata('warning', 'Invoice Locked for Normal Patient');
						  if($data['invoice']['patient_type']=='opd'){
							redirect('clinic/appointment/bill/'.$data['invoice']['patient_id']); 
						  }else{
							redirect('clinic/patient/bill/'.$data['invoice']['patient_id']);
						  }	
						}
					}						
					
				 }
			}else{
				 if($loginUserID==18){
					  redirect('clinic/invoice/locked_invoice_view/'.$id);	
					 }else{	
						$this->session->set_flashdata('warning', 'Invoice Locked');
						  if($data['invoice']['patient_type']=='opd'){
							redirect('clinic/appointment/bill/'.$data['invoice']['patient_id']); 
						  }else{
							redirect('clinic/patient/bill/'.$data['invoice']['patient_id']);
						  }
					}
			}
		 
		 }
	}


	/**
     * cancel invoice function
	 * @param $id - primary key to delete record
	 *
     */
    function cancel_invoice($invoiceID){
	     $invoiceDetail = $this->Patient_invoices_model->get_invoice($invoiceID);
		 $last_url=base_url('clinic/invoice/view/'.$invoiceDetail['id']);
        if(!empty($invoiceDetail)){
			$updParams=array('status'=>'cancelled');
            $this->Patient_invoices_model->update_invoice($invoiceID,$updParams);
			//Admin logs start
			     $branchId=$invoiceDetail['branch_id'];
				 $todayDate=date('Y-m-d h:i:s');
				 $patientUHId=$invoiceDetail['uhid'];
				 $invoiceID=$invoiceDetail['id'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Cancelled invoice id:-<b>{$invoiceID}</b> and branch id:-<b>{$branchId}</b> of patient uhid:-{$patientUHId} </b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHId,'log_title'=>'Patient invoice Cancelled','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				//Admin logs end
			$this->session->set_flashdata('success', 'Patient invoice cancelled successfully');
            redirect($last_url);
        }
         else
        show_error('The medicine you are trying to delete does not exist.');
    }

	 /**
     * Delete appointment
	 * @param $id - primary key to delete record
	 *
     */
   function delete_therapy($therapyID){
	     $therapyDetail = $this->Therapy_model->get_patient_therapy_byid($therapyID);
		 $last_url=base_url('clinic/invoice/view/'.$therapyDetail['invoice_id']);
        if(!empty($therapyID)){
            $this->Patient_invoices_model->delete_invoice_therapy($therapyID);

			$invoiceData=$this->Patient_invoices_model->get_invoice($therapyDetail['invoice_id']);
			$newInvPrice=$invoiceData['amount_with_tax']-$therapyDetail['therapy_price'];
			$invParams=array('amount_with_tax'=>$newInvPrice,'amount_without_tax'=>$newInvPrice);
			$this->Patient_invoices_model->update_invoice($therapyDetail['invoice_id'],$invParams);
			  //Admin logs start
			     $branchId=$invoiceData['branch_id'];
				 $todayDate=date('Y-m-d h:i:s');
				 $patientUHId=$therapyDetail['uhid'];
				 $oldTherapyID=$therapyDetail['therapy_id'];
				 $oldTherapyName=$therapyDetail['therapy_name'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted therapy id:-<b>{$oldTherapyID}</b> and name:-<b>{$oldTherapyName}</b> of patient uhid:-{$patientUHId} </b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHId,'log_title'=>'Patient therapy deleted','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				//Admin logs end
			$this->session->set_flashdata('success', 'Patient therapy removed successfully');
            redirect($last_url);
        }
         else
        show_error('The medicine you are trying to delete does not exist.');
    }

	 /**
     * Delete invoice therapy
	 * @param $id - primary key to delete record
	 *
     */
    function therapy_edit($therapyID){
	 $data['id'] = $therapyID;
	 if(isset($therapyID) && $therapyID>0){
       $data['therapy'] = $this->Therapy_model->get_patient_therapy_byid($therapyID);
	   if(isset($_POST) && count($_POST) > 0){
		$newTherapyID=html_escape($this->input->post('therapy_id'));
		$newTherapy=$this->Therapy_model->get_therapy($newTherapyID);
		  if($newTherapy){
		     $params['therapy_id']=$newTherapy['id'];
			 $params['therapy_name']=$newTherapy['medicine_name'];
			 $params['therapy_price']=$newTherapy['price'];
			 $params['prodcode']=$newTherapy['product_code'];
			 $params['hsn_code']=$newTherapy['hsn_code'];
			 $params['therapy_category']=$newTherapy['category'];
			 if(!empty(html_escape($this->input->post('therapy_date')))){
				$params['created_at']=$this->input->post('therapy_date').' '.date('H:i:s');
				$params['therapy_date']=$this->input->post('therapy_date');
			  } else {
				$params['created_at']=$data['therapy']['created_at'];
				$params['therapy_date']=$data['therapy']['therapy_date'];
			  }
		     $this->Therapy_model->update_patient_therapy($therapyID,$params);
			 $invoiceData=$this->Patient_invoices_model->get_invoice($data['therapy']['invoice_id']);
			 $newInvPrice=$invoiceData['amount_with_tax']-$data['therapy']['therapy_price']+$newTherapy['price'];
			 $invParams=array('amount_with_tax'=>$newInvPrice,'amount_without_tax'=>$newInvPrice);
			 $this->Patient_invoices_model->update_invoice($data['therapy']['invoice_id'],$invParams);
			  //Admin logs start
			     $branchId=$invoiceData['branch_id'];
				 $todayDate=date('Y-m-d h:i:s');
				 $patientUHId=$data['therapy']['uhid'];
				 $oldTherapyID=$data['therapy']['therapy_id'];
				 $oldTherapyName=$data['therapy']['therapy_name'];
				 $newTherapyID=$newTherapy['id'];
				 $newTherapyName=$newTherapy['medicine_name'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been updated therapy id:-<b>{$oldTherapyID}</b> and name:-<b>{$oldTherapyName}</b> to new therapy id:-<b>{$newTherapyID}</b> and name:-<b>{$newTherapyName}</b> of patient uhid:-{$patientUHId} </b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHId,'log_title'=>'Patient therapy updated','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
			 redirect('clinic/invoice/view/'.$data['therapy']['invoice_id']);
		    }
	   }else{

	    $data['_view'] = 'clinic/invoices/therapy_edit_form';
        $this->load->view('layouts/clinic/body',$data);
	   }
   }
 }


	function locked_invoice_view($id=null){
		$data['id'] = $id;
		if(isset($id) && $id>0){
		   $loginUserID=$this->session->userdata('group_id');
		   $data['invoice']=$this->Patient_invoices_model->get_locked_invoice($id);
		   if(empty($data['invoice'])){
		    $getPatientArr = $this->Registration_model->get_patient_registration_by_uhid($data['invoice']['uhid']);     
		    $patientInvoice = $this->Patient_invoices_model->get_invoice($id);
		    $patientInvoice['invoice_id']=$id;
			$patientInvoice['id']='';
		    $lockInvoiceID=$this->Patient_invoices_model->add_locked_invoice($patientInvoice);
		     if($lockInvoiceID){
		      $patientTherapy = $this->Patient_invoices_model->get_invoice_therapy_list($id);
		      foreach($patientTherapy as $therapy){
			   $therapy['patient_therapy_id']=$therapy['id'];
			   $therapy['id']='';
               $this->Patient_invoices_model->add_locked_invoice_items($therapy);			
		      }
			  $data['therapy']=$this->Patient_invoices_model->get_locked_invoice_therapy_list($id);
		     }
		   }else{
			   $data['therapy']=$this->Patient_invoices_model->get_locked_invoice_therapy_list($id);
		   }
		    $data['_view'] = 'clinic/invoices/locked_invoice_therapy_detail';
			$this->load->view('layouts/clinic/body',$data);
	     }
	}
	
	/**
     * cancel locked invoice function
	 * @param $id - primary key to delete record
	 *
     */
    function cancel_locked_invoice($invoiceID){ 
	     $invoiceDetail = $this->Patient_invoices_model->get_locked_invoice($invoiceID);
		 $last_url=base_url('clinic/invoice/locked_invoice_therapy_detail/'.$invoiceDetail['invoice_id']);
        if(!empty($invoiceDetail)){
			$updParams=array('status'=>'cancelled');
            $this->Patient_invoices_model->update_locked_invoice($invoiceID,$updParams);
			//Admin logs start
			     $branchId=$invoiceDetail['branch_id'];
				 $todayDate=date('Y-m-d h:i:s');
				 $patientUHId=$invoiceDetail['uhid'];
				 $invoiceID=$invoiceDetail['id'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Cancelled locked invoice id:-<b>{$invoiceID}</b> and branch id:-<b>{$branchId}</b> of patient uhid:-{$patientUHId} </b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHId,'log_title'=>'Patient locked invoice Cancelled','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				//Admin logs end 
			$this->session->set_flashdata('success', 'Patient invoice cancelled successfully');
            redirect($last_url);
        }
         else
        show_error('The medicine you are trying to delete does not exist.');
    }
	
	 /**
     * Delete appointment
	 * @param $id - primary key to delete record
	 *
     */
    function delete_locked_therapy($therapyID){ 
	     $therapyDetail = $this->Patient_invoices_model->get_patient_locked_therapy_byid($therapyID);
		 $last_url=base_url('clinic/invoice/locked_invoice_view/'.$therapyDetail['invoice_id']);
        if(!empty($therapyID)){
            $this->Patient_invoices_model->delete_locked_invoice_therapy($therapyID);
			
			$invoiceData=$this->Patient_invoices_model->get_locked_invoice($therapyDetail['invoice_id']);
			$newInvPrice=$invoiceData['amount_with_tax']-$therapyDetail['therapy_price'];
			$invParams=array('amount_with_tax'=>$newInvPrice,'amount_without_tax'=>$newInvPrice);
			$this->Patient_invoices_model->update_locked_invoice($therapyDetail['invoice_id'],$invParams);
			  //Admin logs start
			     $branchId=$invoiceData['branch_id'];
				 $todayDate=date('Y-m-d h:i:s');
				 $patientUHId=$therapyDetail['uhid'];
				 $oldTherapyID=$therapyDetail['therapy_id'];
				 $oldTherapyName=$therapyDetail['therapy_name'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been deleted locked therapy id:-<b>{$oldTherapyID}</b> and name:-<b>{$oldTherapyName}</b> of patient uhid:-{$patientUHId} </b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHId,'log_title'=>'Patient lcoked therapy deleted','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				//Admin logs end 
			$this->session->set_flashdata('success', 'Patient therapy removed successfully');
            redirect($last_url);
        }
         else
        show_error('The medicine you are trying to delete does not exist.');
    }
	
	 /**
     * Delete invoice therapy
	 * @param $id - primary key to delete record
	 *
     */
    function locked_therapy_edit($therapyID){
	 $data['id'] = $therapyID;
	 if(isset($therapyID) && $therapyID>0){
       $data['therapy'] = $this->Patient_invoices_model->get_patient_locked_therapy_byid($therapyID);  
	   if(isset($_POST) && count($_POST) > 0){
		$newTherapyID=html_escape($this->input->post('therapy_id'));
		$newTherapy=$this->Therapy_model->get_therapy($newTherapyID);
		  if($newTherapy){ 
		     $params['therapy_id']=$newTherapy['id'];
			 $params['therapy_name']=$newTherapy['medicine_name'];
			 $params['therapy_price']=$newTherapy['price'];
			 $params['prodcode']=$newTherapy['product_code'];
			 $params['hsn_code']=$newTherapy['hsn_code'];
			 $params['therapy_category']=$newTherapy['category'];
			 if(!empty(html_escape($this->input->post('therapy_date')))){
			  $params['created_at']=$this->input->post('therapy_date').' '.date('H:i:s');
				$params['therapy_date']=$this->input->post('therapy_date');
			  } else {
				$params['created_at']=$data['therapy']['created_at'];
				$params['therapy_date']=$data['therapy']['therapy_date'];
			  }
		     $this->Patient_invoices_model->update_patient_locked_therapy($therapyID,$params);
			 $invoiceData=$this->Patient_invoices_model->get_locked_invoice($data['therapy']['invoice_id']);
			 $newInvPrice=$invoiceData['amount_with_tax']-$data['therapy']['therapy_price']+$newTherapy['price'];
			 $invParams=array('amount_with_tax'=>$newInvPrice,'amount_without_tax'=>$newInvPrice);
			 $this->Patient_invoices_model->update_locked_invoice($data['therapy']['invoice_id'],$invParams);
			  //Admin logs start
			     $branchId=$invoiceData['branch_id'];
				 $todayDate=date('Y-m-d h:i:s');
				 $patientUHId=$data['therapy']['uhid'];
				 $oldTherapyID=$data['therapy']['therapy_id'];
				 $oldTherapyName=$data['therapy']['therapy_name'];
				 $newTherapyID=$newTherapy['id'];
				 $newTherapyName=$newTherapy['medicine_name'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been updated therapy id:-<b>{$oldTherapyID}</b> and name:-<b>{$oldTherapyName}</b> to new therapy id:-<b>{$newTherapyID}</b> and name:-<b>{$newTherapyName}</b> of patient uhid:-{$patientUHId} </b> on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$patientUHId,'log_title'=>'Patient therapy updated','notes'=>$notes);
                 $this->Logs_model->write_logs($logData);
				  //Admin logs end
			 
			 redirect('clinic/invoice/locked_invoice_view/'.$data['therapy']['invoice_id']);
		    }	
	   }else{
		
	    $data['_view'] = 'clinic/invoices/locked_therapy_edit_form';
        $this->load->view('layouts/clinic/body',$data);   
	   } 
   }  
 }
			 


		/**
     * Invoice edit
	 * @param $export_type - CSV or PDF type
     */
	function discharge_edit($id=null){
		$disParams = array(
			 'approver_name' => html_escape($this->input->post('approver_name')),
			 'approver_mobile' => html_escape($this->input->post('approver_mobile')),
			 'approver_role' => html_escape($this->input->post('approver_role')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['invoice'] = $this->Patient_invoices_model->get_invoice($id);
		    if(isset($_POST) && count($_POST) > 0){
				$discount=html_escape($this->input->post('discount'));
				$params['amount_with_tax']=$data['invoice']['amount_with_tax']-$discount;
			 $invoiceStatus=$this->Patient_invoices_model->update_invoice($id,$params);
			 if($invoiceStatus){
				 $disParams['invoice_id']=$data['invoice']['id'];
				 $disParams['patient_id']=$data['invoice']['patient_id'];
				 $disParams['amount']=$discount;
              	 $this->Patient_invoices_model->add_invoice_discount_detail($disParams);
			 }
			 $this->session->set_flashdata('success', 'Invoice updated successfully');
				redirect('clinic/patient/discharge_bill/'.$data['invoice']['patient_id']);
		   }else{
		     $data['_view'] = 'clinic/invoices/discharge_invoice_edit_form';
             $this->load->view('layouts/clinic/body',$data);
            }
		 }
	}

		/**
     * Invoice details function
	 * @param $export_type - CSV or PDF type
     */
function view_detail($invoiceID){
	if(isset($invoiceID) && $invoiceID>0){
		$data['invoice'] = $this->Patient_invoices_model->get_invoice_with_product($invoiceID);
	    //echo $invoiceID;
	    $data['_view'] = 'clinic/invoices/invoice_detail';
        $this->load->view('layouts/clinic/body',$data);
	}
}

    /**
     * Export appointment
	 * @param $export_type - CSV or PDF type
     */
	function therapy_export($id=null){
		    $invoiceDetail=$this->Patient_invoices_model->get_opd_order_invoice_detail_byincid($id);
			//echo "<pre>";
			//print_r($invoiceDetail); die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/invoices/opd_therapy_order_invoice.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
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

	    /**
     * Export appointment
	 * @param $export_type - CSV or PDF type
     */
	function service_export($id=null){
	        $branchId=$this->session->userdata('login_branch'); 
            $getCurrentBranch=$this->Branch_model->get_branch($branchId);
		    $branchId=$this->session->userdata('login_branch');
		    $invoiceDetail=$this->Patient_invoices_model->get_invoice($id);
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['id'];
		 	$patientDiscount= $this->Discount_approval_model->get_patient_invoice_service_discount($id);
			$branchDetail=$this->Branch_model->get_branch($invoiceDetail['branch_id']);
			$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($invoiceDetail['uhid']);

			$patientPanel = !isset($invoiceDetail['patient_panel']) ? true : ($invoiceDetail['patient_panel'] == 'NORMAL');

			if($patientDetail['patient_type']=='NORMAL' && $patientPanel ){
				$PatientTherapy = $this->Therapy_model->get_patient_service_by_invoice_id($id);
			}else{
				$PatientTherapy = $this->Therapy_model->get_patient_therapy_by_invoice_id($id);
			}


			$PatientPackage['invoiceDetail']=$invoiceDetail;
			$PatientPackage['PatientTherapy']=$PatientTherapy;
			$PatientPackage['patientDiscount']=$patientDiscount;
			$PatientPackage['branchDetail']=$branchDetail;
			$PatientPackage['patientDetail']=$patientDetail;
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/invoices/patient_service_invoice.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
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
	  /**
     * Export appointment
	 * @param $export_type - CSV or PDF type
     */
	function tpa_service_export($id=null){
	        $branchId=$this->session->userdata('login_branch'); 
            $getCurrentBranch=$this->Branch_model->get_branch($branchId);
		    $branchId=$this->session->userdata('login_branch');
		    $invoiceDetail=$this->Patient_invoices_model->get_invoice($id);
		    $dischargeDetail=$this->Patient_invoices_model->get_invoice_discharge($id);
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['id'];
		 	$patientDiscount= $this->Discount_approval_model->get_patient_invoice_product_discount($id);
			$patientDiscountService= $this->Discount_approval_model->get_patient_invoice_service_discount($id);
			$branchDetail=$this->Branch_model->get_branch($invoiceDetail['branch_id']);
			$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($invoiceDetail['uhid']);
			if($patientDetail['patient_type']=='NORMAL'){
				$PatientTherapy = $this->Therapy_model->get_patient_service_by_invoice_id($id);
			}else{
				$PatientTherapy = $this->Therapy_model->get_patient_therapy_by_invoice_id($id);
			}
			$labTestDetail = $this->Lab_test_model->get_patient_labtest_by_invoice_id($id);
				  
			//$invoiceTotalinWord = $this->Order_model->convert_number_to_word(trim($amountAmount));  
			//$gstTotalinWord = $this->Order_model->convert_number_to_word(trim($totalGST));
			$PatientPackage['invoiceDetail']		  =	$invoiceDetail;
			$PatientPackage['PatientTherapy']		  =	$PatientTherapy;
			$PatientPackage['patientDiscount']		  =	$patientDiscount;
			$PatientPackage['patientDiscountService'] = $patientDiscountService;
			$PatientPackage['branchDetail']			  =	$branchDetail;
			$PatientPackage['patientDetail']		  =	$patientDetail;
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/invoices/patient_tpa_service_invoice.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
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
	/**
     * Export attendant service
        * @param $export_type - CSV or PDF type
     */
       function tpa_attendant_service_export($id=null){
               $branchId=$this->session->userdata('login_branch'); 
            $getCurrentBranch=$this->Branch_model->get_branch($branchId);
                   $branchId=$this->session->userdata('login_branch');
                   $invoiceDetail=$this->Patient_invoices_model->get_invoice($id);
                       $invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['id'];

                       $branchDetail=$this->Branch_model->get_branch($invoiceDetail['branch_id']);

                       $attendantDetail=$this->Patient_attendant_model->get_by_patient($invoiceDetail['patient_id']);

                       $attendantService = $this->Therapy_model->get_attendant_service_by_invoice_id($id);
                       $patientDetail=$this->Registration_model->get_patient_registration_by_uhid($invoiceDetail['uhid']);
                       $totalGST = 0;
                       $amountAmount = 0;

                       $PatientPackage['invoiceDetail']                  =     $invoiceDetail;
                       $PatientPackage['attendantService']               =     $attendantService;
                       $PatientPackage['branchDetail']                   =     $branchDetail;
                       $PatientPackage['attendantDetail']                =     $attendantDetail;
                       $PatientPackage['patientDetail']                  =     $patientDetail;
                       $invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
                  // get the HTML
                       ob_start();
                       include(APPPATH.'views/clinic/invoices/attendant_tpa_service_invoice.php');
                       $html = ob_get_clean();
                       include(APPPATH."third_party/mpdf60/mpdf.php");
                       $mpdf=new mPDF('','A4');
                       //$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
                       //$mpdf->mirrorMargins = true;
                   $mpdf->SetDisplayMode('fullpage');
                       //==============================================================
                       $mpdf->autoScriptToLang = true;
                       $mpdf->baseScript = 1;  // Use values in classes/ucdn.php  1 = LATIN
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

}
//End of Appointment controller
