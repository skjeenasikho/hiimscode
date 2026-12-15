<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Amirul Momenin
 * Desc:Landing Page
 */
class Order extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url'); 
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->library('shorturl');
			 $this->load->model('Order_model');
			 $this->load->helper(array('cookie', 'url')); 	
			 $this->load->database();  
			 
		} 
	/**
	 * order invoice pdg for download for this controller.
	 *
	 */
	function invoice($orderid=-1){
	       $orderID=base64_decode($orderid);  
		   if($orderID>0){
		    $invoiceDetail = $this->Order_model->get_order_invoice($orderID);
			$patientTPA = false;
			if($invoiceDetail['patientTPA'] == "TPA (Private Insurance)"){ 
				$patientTPA = true;	
			}
		    if(!empty($invoiceDetail['invoiceProduct'])){
		     if($invoiceDetail['order_status']!='cancelled'){
    		 	$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
				$totalGST = 0;
			$amountAmount = 0;
			$combinedMedicines = [];
			foreach ($invoiceDetail['invoiceProduct'] as $medicine) {
					if ($medicine['status'] !== 'returned') {
						$medicineId = $medicine['medicine_id'];

						if ((!empty($medicine['expiry_date']) && $medicine['expiry_date'] != '0000-00-00') || !empty($medicine['batch_no'])) {
							$patientTPA = true; // Set if any medicine has both values
						}

						if (!isset($combinedMedicines[$medicineId])) {
							$combinedMedicines[$medicineId] = [
								'quantity' => 0,
								'unit_price' => $medicine['unit_price'],
								'discount' => 0,
								'gst_rate' => $medicine['gst_rate'],
								'status'   => $medicine['status'],
								'hsn_code' => $medicine['hsn_code'],
								'batch_no' => $medicine['batch_no'],
								'expiry_date' => $medicine['expiry_date'],
								'medicine_name' => $medicine['medicine_name'],
							];
						}
						$combinedMedicines[$medicineId]['quantity'] += $medicine['quantity'];
						$combinedMedicines[$medicineId]['discount'] += $medicine['discount'];
					}
				}

			foreach ($combinedMedicines as $medicine) {
					$totalAmount = $medicine['quantity'] * $medicine['unit_price'];
					$amountAfterDisc = $totalAmount - $medicine['discount'];

					// Calculate GST portion from GST-inclusive amount
					$gstPart = $amountAfterDisc - ($amountAfterDisc * (100 / (100 + $medicine['gst_rate'])));

					$totalGST += round($gstPart, 2);
					$amountAmount += $amountAfterDisc;
				}
    		//   foreach($invoiceDetail['invoiceProduct'] as $Medicine){  
			//     if($Medicine['status']!='returned'){
			//        $totalAmount=$Medicine['quantity']*$Medicine['unit_price'];
			//        $amountAtferDisc=$totalAmount-$Medicine['discount'];
			//        $totalGST+= number_format($amountAtferDisc-($amountAtferDisc*(100/(100+$Medicine['gst_rate']))),2);
			//        $amountAmount+=$amountAtferDisc;
        	//     } 
			//    }
			  $invoiceTotalinWord = $this->Order_model->convert_number_to_word($amountAmount);  
			  //$gstTotalinWord = $this->Order_model->convert_number_to_word($amountAmount-$totalGST);
			  $gstTotalinWord = $this->Order_model->convert_number_to_word(trim($totalGST));
    		   // get the HTML
    			ob_start();
    			//include(APPPATH.'views/admin/order/order_invoice.php');
    			if($invoiceDetail['payment_type']=='product'){
    			 include(APPPATH.'views/admin/order/product_invoice.php');
    			}else{
    			 include(APPPATH.'views/admin/order/service_invoice.php');   
    			}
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
		      }else{
		        echo "Order cancelled";
		      }
		   }else{
		       echo "Order Not Found";
		   }
	   }
	}
	function tpa_invoice($invoice_id=null){
			$id=base64_decode($invoice_id); 
			$this->load->model('Patient_invoices_model');
	        $invoiceDetail=$this->Patient_invoices_model->get_invoice($id);
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['id'];
		 	$this->load->model('Discount_approval_model');
			$patientDiscount= $this->Discount_approval_model->get_patient_invoice_product_discount($id);
			$patientDiscountService= $this->Discount_approval_model->get_patient_invoice_service_discount($id);
			$this->load->model('Branch_model');
			$branchDetail=$this->Branch_model->get_branch($invoiceDetail['branch_id']);
			$this->load->model('Registration_model');
			$patientDetail=$this->Registration_model->get_patient_registration_by_uhid($invoiceDetail['uhid']);
			$this->load->model('Therapy_model');
			if($patientDetail['patient_type']=='NORMAL'){
				$PatientTherapy = $this->Therapy_model->get_patient_service_by_invoice_id($id);
			}else{
				$PatientTherapy = $this->Therapy_model->get_patient_therapy_by_invoice_id($id);
			}
			$this->load->model('Lab_test_model');
			$labTestDetail = $this->Lab_test_model->get_patient_labtest_by_invoice_id($id);
			$medicineDetail = $this->Order_model->get_tpa_invoice($id);
			$totalGST = 0;
			$amountAmount = 0;
			$combinedMedicines = [];
			foreach ($medicineDetail['invoiceProduct'] as $medicine) {
					if ($medicine['status'] !== 'returned') {
						$medicineId = $medicine['medicine_id'];

						if (!isset($combinedMedicines[$medicineId])) {
							$combinedMedicines[$medicineId] = [
								'quantity' => 0,
								'unit_price' => $medicine['unit_price'],
								'discount' => 0,
								'gst_rate' => $medicine['gst_rate'],
								'status'   => $medicine['status'],
								'hsn_code' => $medicine['hsn_code'],
								'batch_no' => $medicine['batch_no'],
								'expiry_date' => $medicine['expiry_date'],
								'medicine_name' => $medicine['medicine_name'],
							];
						}
						$combinedMedicines[$medicineId]['quantity'] += $medicine['quantity'];
						$combinedMedicines[$medicineId]['discount'] += $medicine['discount'];
					}
				}

			foreach ($combinedMedicines as $medicine) {
					$totalAmount = $medicine['quantity'] * $medicine['unit_price'];
					$amountAfterDisc = $totalAmount - $medicine['discount'];
					// Calculate GST portion from GST-inclusive amount
					$gstPart = $amountAfterDisc - ($amountAfterDisc * (100 / (100 + $medicine['gst_rate'])));
					$totalGST += round($gstPart, 2);
					$amountAmount += $amountAfterDisc;
				}		  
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
	
}
