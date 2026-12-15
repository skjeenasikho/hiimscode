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
			include(APPPATH.'views/admin/invoices/order_invoice.php');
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
     * Invoice edit
	 * @param $export_type - CSV or PDF type 
     */
	function edit($id=null){				
		$disParams = array(
			 'approver_name' => html_escape($this->input->post('approver_name')),
			 'approver_mobile' => html_escape($this->input->post('approver_mobile')),
			 'approver_role' => html_escape($this->input->post('approver_role')),
			 'remark' => html_escape($this->input->post('remark')),
		);
		$data['id'] = $id;
		if(isset($id) && $id>0){
			$data['invoice'] = $this->Patient_invoices_model->get_invoice($id);
			
			$invoiceDate=date('Y-m-d', strtotime($data['invoice']['created']. ' + 3 days')); 
		   if($invoiceDate>=date('Y-m-d')){ 
		   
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
			  if($data['invoice']['patient_type']=='opd'){
				redirect('admin/appointment/bill/'.$data['invoice']['patient_id']); 
			  }else{
			    redirect('admin/patient/bill/'.$data['invoice']['patient_id']);
			  }			
		   }else{
		     $data['_view'] = 'admin/invoices/form';
             $this->load->view('layouts/admin/body',$data);
            }
		   }else{
			 $this->session->set_flashdata('warning', 'Invoice Locked after created 3 days');
			  if($data['invoice']['patient_type']=='opd'){
				redirect('admin/appointment/bill/'.$data['invoice']['patient_id']); 
			  }else{
			    redirect('admin/patient/bill/'.$data['invoice']['patient_id']);
			  }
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
				redirect('admin/patient/discharge_bill/'.$data['invoice']['patient_id']); 		 
		   }else{
		     $data['_view'] = 'admin/invoices/discharge_invoice_edit_form';
             $this->load->view('layouts/admin/body',$data);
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
	    $data['_view'] = 'admin/invoices/invoice_detail';
        $this->load->view('layouts/admin/body',$data);
	}
}
	
    /**
     * Export appointment
	 * @param $export_type - CSV or PDF type 
     */
	function therapy_export($id=null){
		    $invoiceDetail=$this->Patient_invoices_model->get_opd_order_invoice_detail_byincid($id); 
			//echo "<pre>"; print_r($invoiceDetail); die;
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
			//echo "<pre>";
			//print_r($invoiceDetail); die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/invoices/opd_therapy_order_invoice.php');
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
		    $invoiceDetail=$this->Patient_invoices_model->get_invoice($id); 
		 	$getPatientPackage = $this->Package_model->get_patient_package_by_invoice_id($id);
			$patientDiscount= $this->Discount_approval_model->get_patient_invoice_service_discount($id);
			$PatientTherapy = $this->Therapy_model->get_patient_therapy_by_invoice_id($id);
			$branchDetail=$this->Branch_model->get_branch($invoiceDetail['branch_id']);
			$patientDetails=$this->Registration_model->get_patient_registration_by_uhid($invoiceDetail['uhid']);
			$PatientPackage['invoiceDetail']=$invoiceDetail;
			$PatientPackage['PatientPackage']=$getPatientPackage;
			$PatientPackage['PatientTherapy']=$PatientTherapy;
			$PatientPackage['patientDetails']=$patientDetails;
			$PatientPackage['patientDiscount']=$patientDiscount;
			$PatientPackage['branchDetail']=$branchDetail;
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
			//echo "<pre>";
			//print_r($PatientPackage['PatientPackage']); die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/invoices/patient_service_invoice.php');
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
	
}
//End of Appointment controller