<?php

/**
 * Author: Sandeep Kumar
 * Desc:Patient Invoice Model
 */
class Patient_invoices_model extends CI_Model
{
	protected $patient_invoices = 'patient_invoices';
	
    function __construct(){
        parent::__construct();
    }
	
	 /** Get invoice by id
	 *@param $id - primary key to get record
	 *
     */
	 
	function get_invoice($id){
	    $this->db->select('patient_invoices.*,ptp.start_date as admission_date, patient.patient_panel');
		$this->db->join('patient_therapy_prescription as ptp', 'ptp.patient_id=patient_invoices.patient_id', 'left');
		$this->db->join('patient', 'patient.id=patient_invoices.patient_id', 'left');
		$this->db->where('patient_invoices.id', $id);	
	    $result = $this->db->get('patient_invoices')->row_array();
    	//echo $this->db->last_query(); die;
    	$db_error = $this->db->error();
    	if (!empty($db_error['code'])){
    		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
    		exit;
    	}
    	return $result;
    } 
	
	/** function to update invoice
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_invoice($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_invoices',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	/** function to update bill patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
		 */
	function update_bill_patient_therapy($id,$params){
				$this->db->where('id',$id);
				$status = $this->db->update('patient_invoices',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
		}
			
	//function for add patient invoice discount
	function add_invoice_discount_detail($params){
        $this->db->insert('patient_invoice_discount',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    		
	}
	
	
    /** Get patient_invoices by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_services_invoices($id){
        $this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount.	approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role,  orders.order_price as finalPrice, orders.discount as orderDiscount, orders.transactionid, orders.payment_method, orders.payment');
        $this->db->join('patient_invoice_discount as invoiceDiscount', 'invoiceDiscount.invoice_id=patient_invoices.id', 'left'); 	
		$this->db->join('orders', 'orders.id=patient_invoices.order_id', 'left'); 
        $this->db->where('patient_invoices.patient_id',$id);	
		$this->db->where('patient_invoices.payment_type','service');	
		$this->db->where('patient_invoices.patient_type','non_opd');
	    $this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	    /** Get patient_invoices by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_product_invoices($id){
		//$this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount.approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role, orders.order_price as finalPrice, orders.discount as orderDiscount');
        $this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount.approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role, orders.order_price as finalPrice, orders.discount as orderDiscount, orders.transactionid, orders.payment_method, orders.arogya_points, orders.payment');
		$this->db->join('patient_invoice_discount as invoiceDiscount', 'invoiceDiscount.invoice_id=patient_invoices.id', 'left'); 	
		$this->db->join('orders', 'orders.id=patient_invoices.order_id', 'left'); 	
        $this->db->where('patient_invoices.patient_id',$id);	
		$this->db->where('patient_invoices.payment_type','product');
        //$this->db->where('patient_invoices.patient_type','non_opd');		
	    $this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	
       /** function to add new invoice
	 *@param $params - data set to add record
	 *
     */
    function add_invoice($params){
        $this->db->insert('patient_invoices',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	  /** function to get last inserted invoice
	 *@param $params - data set to add record
	 *
     */
	 function get_last_payment_invoice(){
	    $this->db->select('patient_id,serial_no, payment_type, patient_type');
	    $this->db->order_by('id', 'desc');
		$this->db->limit(1);
        $result = $this->db->get('patient_invoices')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
		
	}
	
	 /** function to get invoice details and its product details
	 *@param $params - data set to add record
	 *
     */
	function get_invoice_with_product($invoiceID){
	    $this->db->select('patient_invoices.*, medicine.medicine_id, medicine.medicine_name,medicine.price_with_gst,medicine.price_without_gst,medicine.qty,medicine.total_with_gst,medicine.total_without_gst,medicine.gst_rate,medicine.gst_price,medicine.hsn_code, medicine.medicine_type,medicine.invoice_id ,discount.discount_percentage,discount.discount_fixed,discount.status');
        $this->db->join('patient_discount as discount', 'discount.invoice_id=patient_invoices.id', 'left'); 	
        $this->db->join('patient_medicine as medicine', 'medicine.invoice_id=patient_invoices.id', 'left'); 
		$this->db->where('patient_invoices.id',$invoiceID);	
		$this->db->where('patient_invoices.payment_type','product');	
	    $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();
		//echo "<pre>";
		//print_r($result);
		//die('zxzx');
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	 	
	}

	
	 /** Get product invoice by patient id
	 *@param $id - primary key to get record
	 *
     */
	 
	function get_invoice_by_patient_id($patient_id,$type){
	    $this->db->where('patient_id',$patient_id);	
		$this->db->where('payment_type',$type);
         $this->db->where('patient_type','non_opd');		
	    $this->db->order_by('id', 'desc');	
		$result = $this->db->get('patient_invoices')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	function get_order_invoice_byincid($invoiceid){
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount, orders.advance_amount, orders.recieved_amount,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode,branch.gst_number,branch.state_code,discount.discount_percentage,discount.discount_fixed,discount.status as discount_status');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->join('patient_discount as discount', 'discount.invoice_id=patient_invoices.id', 'left'); 
		$this->db->where('patient_invoices.id', $invoiceid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();
		$productDetail=$this->get_invoice_with_product($invoiceid);
        $InvoiceArr['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();		
		 if(!empty($InvoiceArr)){
		   return $InvoiceArr;	
		 }else{
		  return false;
		 }		
	}
	
	
	 /** Get invoice by order id
	 *@param $id - primary key to get record
	 *
     */
	 
	function get_invoice_by_orderid($orderid){
	  $result = $this->db->get_where('patient_invoices',array('order_id'=>$orderid))->row_array();
	  $db_error = $this->db->error();
	  if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	  }
	  return $result;
    } 
	
	/** function to update invoice by order id 
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_invoice_by_orderid($orderid,$params){
        $this->db->where('order_id',$orderid);
        $status = $this->db->update('patient_invoices',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
		   /** Get opd patient all invoices by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_all_invoices($id,$uhid){
        $this->db->where('patient_id',$id);
        $this->db->where('uhid',$uhid);		
	    $this->db->where('patient_type','opd');
        $this->db->where('status','active');		
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();	

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	   /** Get opd patient_invoices by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_services_invoices($id){
        $this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount. approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role,order.transactionid,order.payment_method, order.payment');
        $this->db->join('patient_invoice_discount as invoiceDiscount', 'invoiceDiscount.invoice_id=patient_invoices.id', 'left'); 	
        $this->db->join('orders as order', 'order.id=patient_invoices.order_id', 'left');
		$this->db->where('patient_invoices.patient_id',$id);	
		$this->db->where('patient_invoices.payment_type','service');
        $this->db->where('patient_invoices.patient_type','opd');
        $this->db->where('patient_invoices.status','active');
	    $this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();	

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	function get_opd_order_invoice_detail_byincid($invoiceid){
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount, orders.advance_amount,orders.recieved_amount,branch.acc_no,branch.ifsc_code,branch.name as branch_name,branch.bank_name, branch.address as branch_address, branch.area as branch_area, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode,branch.gst_number,branch.state_code,branch.name as branch_name,branch.state_code,discount.discount_percentage,discount.discount_fixed,discount.status as discount_status,registration.parent_name,registration.contact_number,registration.gender,registration.age,registration.benificiary_id,registration.address,registration.area,registration.tehsil,registration.city,registration.state,registration.pin_code');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->join('patient_discount as discount', 'discount.invoice_id=patient_invoices.id', 'left'); 
		$this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'left'); 
		$this->db->where('patient_invoices.id', $invoiceid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();
		$therapyDetail=$this->get_invoice_with_therapy($invoiceid);
        $InvoiceArr['invoiceProduct']=$therapyDetail;
	  if(!empty($InvoiceArr)){
		   return $InvoiceArr;	
		 }else{
		  return false;
		 }		
	}
	
	
	 /** function to get invoice details and its product details
	 *@param $params - data set to add record
	 *
     */
	function get_invoice_with_therapy($invoiceID){
		$this->db->select('count(*) as total,patient_therapy.*');
	    $this->db->where('invoice_id',$invoiceID);	
		$this->db->where('patient_type','opd');	
		$this->db->group_by('therapy_id'); 
	    $result = $this->db->get('patient_therapy')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	 	
	}
	
	
		    /** Get patient_invoices by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_product_invoices($id){
		$this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount.approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role, orders.order_price as finalPrice, orders.discount as orderDiscount,orders.payment_method,orders.transactionid, orders.payment');
		$this->db->join('patient_invoice_discount as invoiceDiscount', 'invoiceDiscount.invoice_id=patient_invoices.id', 'left'); 
		$this->db->join('orders', 'orders.id=patient_invoices.order_id', 'left'); 		
        $this->db->where('patient_invoices.patient_id',$id);	
		$this->db->where('patient_invoices.payment_type','product');
        $this->db->where('patient_invoices.patient_type','opd');
        $this->db->where('patient_invoices.status','active');
	    $this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	
	/** Get patient invoice list by patient id
	 *@param $id - primary key to get record
	 *
     */
	 
	function get_invoice_list_by_patient_id($patient_id,$uhid){
	    $this->db->where('patient_id',$patient_id);
	    $this->db->where('uhid',$uhid);	
	    $this->db->where('amount_without_tax >',0);
		$this->db->where('patient_type','non_opd');
		$this->db->where('status','active');
	    $this->db->where('payment_type','service');
	    $this->db->order_by('created', 'desc');	
		$result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	 /** function to get invoice details and its product details
	 *@param $params - data set to add record
	 *
     */
	function get_invoice_therapy_list($invoiceID){
		$this->db->select('patient_therapy.*');
	    $this->db->where('status','completed');	
	     $this->db->where('invoice_id',$invoiceID);
		$result = $this->db->get('patient_therapy')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	 	
	}
	
		    /** function to delete invoice Therapy
	 *@param $id - primary key to delete record
	 *
     */
    function delete_invoice_therapy($id){
        $status = $this->db->delete('patient_therapy',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function convert_number_to_word($number){
        $giga = floor($number / 1000000);
        // Millions (giga)
        $number -= $giga * 1000000;
        $kilo = floor($number / 1000);
        // Thousands (kilo)
        $number -= $kilo * 1000;
        $hecto = floor($number / 100);
        // Hundreds (hecto)
        $number -= $hecto * 100;
        $deca = floor($number / 10);
        // Tens (deca)
        $n = $number % 10;
        // Ones
        $result = "";
        if ($giga) 
        {
            $result .= $this->convert_number_to_word($giga) .  "Million";
        }
        if ($kilo) 
        {
            $result .= (empty($result) ? "" : " ") .$this->convert_number_to_word($kilo) . " Thousand";
        }
        if ($hecto) 
        {
            $result .= (empty($result) ? "" : " ") .$this->convert_number_to_word($hecto) . " Hundred";
        }
        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", "Nineteen");
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", "Seventy", "Eigthy", "Ninety");
        if ($deca || $n) {
            if (!empty($result)) 
            {
                $result .= " and ";
            }
            if ($deca < 2) 
            {
                $result .= $ones[$deca * 10 + $n];
            } else {
                $result .= $tens[$deca];
                if ($n) 
                {
                    $result .= "-" . $ones[$n];
                }
            }
        }
        if (empty($result)) 
        {
            $result = "zero";
        }
        return $result;
    }
	
		 /** function to get invoice details and its product details
	 *@param $params - data set to add record
	 *
     */
	function get_patient_bill_product_list($patient_id,$type){
	    $this->db->select('count(*) as total, sum(total_with_gst) as total_price, patient_medicine.*');
	    $this->db->where('patient_id',$patient_id);	
	    $this->db->where('patient_type',$type);	
        $this->db->where('invoice_id >',0);	
        $this->db->where('status', 'completed');
        $this->db->group_by('medicine_id'); 		
	    $result = $this->db->get('patient_medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	 	
	}
	
function get_patient_therapy_bill_summary_list($patient_id,$type){
	    $this->db->select('count(*) as total, sum(patient_therapy.therapy_price) as total_price, patient_therapy.*, therapy.hsn_code as hsnCode');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_therapy.invoice_id', 'left'); 

		$this->db->join('therapy', 'therapy.id=patient_therapy.therapy_id', 'left'); 


		$this->db->where('patient_therapy.patient_id', $patient_id);	
        $this->db->where('patient_therapy.patient_type', $type);
		$this->db->where('patient_therapy.status', 'completed');
		$this->db->where('patient_therapy.invoice_id >',0);
		$this->db->where('patient_invoices.status', 'active');
		$this->db->where('patient_invoices.payment_type', 'service');
		$this->db->group_by('patient_therapy.therapy_id'); 
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();  die;
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
			/** function to get patient service list by invoice id
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_patient_service_bill_summary_list($patient_id,$type){
		$this->db->select('count(*) as total, sum(patient_services.service_price) as total_price, patient_services.service_id as therapy_id, patient_services.service_name as therapy_name, patient_services.service_date as therapy_date');
        $this->db->join('patient_invoices', 'patient_invoices.id=patient_services.invoice_id', 'left');
		$this->db->where('patient_services.patient_id', $patient_id);	
        $this->db->where('patient_services.patient_type', $type);
		$this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.invoice_id >',0);
		$this->db->where('patient_invoices.status', 'active');
		$this->db->where('patient_invoices.payment_type', 'service');
		$this->db->group_by('patient_services.service_id'); 
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get locked invoice table by id
	 *@param $id - primary key to get record
	 *
     */
	 
	function get_locked_invoice($id){
	$result = $this->db->get_where('patient_invoices_locked',array('invoice_id'=>$id))->row_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
    } 
	
	/** function to get locked invoice details and its product details
	 *@param $params - data set to add record
	 *
     */
	function get_locked_invoice_therapy_list($invoiceID){
		$this->db->select('patient_therapy_locked.*');
	    $this->db->where('status','completed');	
	     $this->db->where('invoice_id',$invoiceID);
		$result = $this->db->get('patient_therapy_locked')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	 	
	}
	
     /** function to edit new locked invoice by super admin
	 *@param $params - data set to add record
	 *
     */
    function add_locked_invoice($params){
        $this->db->insert('patient_invoices_locked',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	 /** function to add new locked invoice item by super admin
	 *@param $params - data set to add record
	 *
     */
    function add_locked_invoice_items($params){
        $this->db->insert('patient_therapy_locked',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
		 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_locked_therapy_byid($id){
	    $result = $this->db->get_where('patient_therapy_locked',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** function to delete invoice locked invoice Therapy
	 *@param $id - primary key to delete record
	 *
     */
    function delete_locked_invoice_therapy($id){
        $status = $this->db->delete('patient_therapy_locked',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	/** function to update locked invoice
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_locked_invoice($id,$params){
        $this->db->where('invoice_id',$id);
        $status = $this->db->update('patient_invoices_locked',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	
		    /** function to update patient locked therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_locked_therapy($id,$params){
        $this->db->where('id',$id);
		$status = $this->db->update('patient_therapy_locked',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
			//function for add patient therapy
	function add_patient_locked_therapy($params){
        $this->db->insert('patient_therapy_locked',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    		
	}

	function get_patient_service_bill_summary_list_for_product($patient_id,$type){
		$this->db->select('count(*) as total, sum(patient_services.service_price) as total_price, patient_services.service_id as therapy_id, patient_services.service_name as therapy_name, patient_services.service_date as therapy_date');
        $this->db->join('patient_invoices', 'patient_invoices.id=patient_services.invoice_id', 'left');
		$this->db->where('patient_services.patient_id', $patient_id);	
        $this->db->where('patient_services.patient_type', $type);
		$this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.invoice_id >',0);
		$this->db->where('patient_invoices.status', 'active');
		$this->db->where('patient_invoices.payment_type', 'product');
		$this->db->group_by('patient_services.service_id'); 
	    $result = $this->db->get('patient_services')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_patient_therapy_bill_summary_list_for_product($patient_id,$type){
	    $this->db->select('count(*) as total, sum(patient_therapy.therapy_price) as total_price, patient_therapy.*');
		$this->db->join('patient_invoices', 'patient_invoices.id=patient_therapy.invoice_id', 'left'); 
		$this->db->where('patient_therapy.patient_id', $patient_id);	
        $this->db->where('patient_therapy.patient_type', $type);
		$this->db->where('patient_therapy.status', 'completed');
		$this->db->where('patient_therapy.invoice_id >',0);
		$this->db->where('patient_invoices.status', 'active');
		$this->db->where('patient_invoices.payment_type', 'product');
		$this->db->group_by('patient_therapy.therapy_id'); 
	    $result = $this->db->get('patient_therapy')->result_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_invoice_list_by_patient_id_for_product($patient_id,$uhid){
	    $this->db->where('patient_id',$patient_id);
	    $this->db->where('uhid',$uhid);	
	    $this->db->where('amount_without_tax >',0);
		$this->db->where('patient_type','non_opd');
		$this->db->where('status','active');
	    $this->db->where('payment_type','product');
	    $this->db->order_by('id', 'desc');	
		$result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_patient_all_invoice_list($uhid){
	    $this->db->where('uhid',$uhid);	
	  	$this->db->where('status','active');
	    $this->db->order_by('id', 'desc');	
		$result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_patient_tpa_services_invoices($id){
        $this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount.	approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role');
        $this->db->join('patient_invoice_discount as invoiceDiscount', 'invoiceDiscount.invoice_id=patient_invoices.id', 'left');
		$this->db->join('tpa_invoice_medicine as tpainvoiceMedicine', 'tpainvoiceMedicine.invoice_id=patient_invoices.id', 'left'); 	
		$this->db->where('patient_invoices.patient_id',$id);	
		$this->db->where('patient_invoices.payment_type','service');	
		$this->db->where('patient_invoices.patient_type','non_opd');
		$this->db->group_by('patient_invoices.id');
	    $this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_patient_attendant_tpa_services_invoices($id){
        $this->db->select('patient_invoices.*,invoiceDiscount.amount as discount_amount,invoiceDiscount.remark,invoiceDiscount.	approver_name,invoiceDiscount.approver_mobile,invoiceDiscount.approver_role');
        $this->db->join('patient_invoice_discount as invoiceDiscount', 'invoiceDiscount.invoice_id=patient_invoices.id', 'left');
		$this->db->join('tpa_invoice_medicine as tpainvoiceMedicine', 'tpainvoiceMedicine.invoice_id=patient_invoices.id', 'left'); 	
		$this->db->where('patient_invoices.patient_id',$id);	
		$this->db->where('patient_invoices.payment_type','service');	
		$this->db->where('patient_invoices.patient_type','tpa');
		$this->db->group_by('patient_invoices.id'); 
	    $this->db->order_by('patient_invoices.id', 'desc');
        $result = $this->db->get('patient_invoices')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_invoice_discharge($id){
		$this->db->select('patient_discharge.created_at as dischargeDate');
		$this->db->join('patient_discharge', 'patient_discharge.patient_id=patient_invoices.patient_id', 'left');	
		$result = $this->db->get_where('patient_invoices',array('patient_invoices.id'=>$id))->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

}
