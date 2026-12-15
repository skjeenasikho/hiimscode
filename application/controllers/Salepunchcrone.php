<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Salepunchcrone extends CI_Controller {
// construct
public function __construct() {
parent::__construct();

 $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		//$this->load->library('curl');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Import_model');
		$this->load->model('Appointment_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('Order_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  

//$this->load->helper(array('url','html','form'));
} 



   
public function index() {
	  
  $data=array();
  $data['_view'] = 'admin/import/index';
  $this->load->view('layouts/admin/body',$data);	
}
public function importFile(){
if ($this->input->post('submit')) { 
$path = "./public/uploads/images/";
require_once APPPATH . "/third_party/PHPExcel.php";
$config['upload_path'] = $path;
$config['allowed_types'] = 'xlsx|xls|csv';
$config['remove_spaces'] = TRUE;
$this->load->library('upload', $config);
$this->upload->initialize($config);            
if (!$this->upload->do_upload('uploadFile')) {
$error = array('error' => $this->upload->display_errors());
} else {
$data = array('upload_data' => $this->upload->data());
}
if(empty($error)){
if (!empty($data['upload_data']['file_name'])) {
$import_xls_file = $data['upload_data']['file_name'];
} else {
$import_xls_file = 0;
}
$inputFileName = $path . $import_xls_file;
try {
$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
$objReader = PHPExcel_IOFactory::createReader($inputFileType);
$objPHPExcel = $objReader->load($inputFileName);
$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
//echo "<pre>";
//print_r($allDataInSheet); die;
$flag = true;

foreach ($allDataInSheet as $value) {
if($flag){
$flag =false;
continue;
}
 if(!empty($value['C'])){
	$uhid=trim($value['C']);
	$inserdata['UHID'] = $uhid;
	$inserdata['branch_id'] = 3;
	$inserdata['doctor_id'] = trim($value['P']);
	$inserdata['patient'] = ucwords(strtolower($value['F']));
	$inserdata['parent_name'] = trim($value['I']);
	$inserdata['gender'] = trim($value['H']);
	$inserdata['age'] = trim($value['G']);
	$inserdata['address'] = trim($value['J']);
	$inserdata['pin_code'] = trim($value['K']);
	$inserdata['state'] = ucfirst(strtolower($value['L']));
	$inserdata['country'] = 'India';
	$inserdata['contact_number'] = trim($value['M']);
	$inserdata['added_by'] = 11;
	$inserdata['created_at'] = date("Y-m-d h:i A", strtotime($value['B']));	
	$date_app=date("Y-m-d", strtotime($value['B']));	
	$date_time = date("h:i A");
 
	//echo "<pre>";	
    //print_r($inserdata); die;
   $result = $this->Import_model->insert($inserdata); 
   if($result){
	$created= $date_app." ".$date_time; 
    $opddata=array('opd_id'=>$value['D'],'UHID'=>$uhid,'branch_id'=>3,'patient_id'=>$result,'doctor_id'=>$value['P'],'date_app'=>$date_app,'time_slot'=>$date_time,'added_by'=>11,'created_at'=>$created);
	$resultOPD = $this->Import_model->insert_opd($opddata);
	if($resultOPD){
	 if($value['E']!=''){	
	 $ipddata=array('ipd_id'=>$value['E'],'UHID'=>$uhid,'branch_id'=>3,'patient_id'=>$result,'doctor_id'=>$value['P'],'added_by'=>11,'created_at'=>$created);
     $resultIPD = $this->Import_model->insert_ipd($ipddata);	
	 }
	}	
	
	unset($inserdata); 
	unset($opddata);
	unset($ipddata);
   }
  

  
 }
}

          
             
} catch (Exception $e) {
die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
. '": ' .$e->getMessage());
}
}else{
echo $error['error'];
}
}
$data=array();
$data['_view'] = 'admin/import/index';
$this->load->view('layouts/admin/body',$data);
}

public function importExcelFile(){
if ($this->input->post('submit')) { 
$path = "./public/uploads/files/";
require_once APPPATH . "/third_party/PHPExcel.php";
$config['upload_path'] = $path;
$config['allowed_types'] = 'xlsx|xls|csv';
$config['remove_spaces'] = TRUE;
$this->load->library('upload', $config);
$this->upload->initialize($config);            
if (!$this->upload->do_upload('uploadFile')) {
$error = array('error' => $this->upload->display_errors());
} else {
$data = array('upload_data' => $this->upload->data());
}
if(empty($error)){
if (!empty($data['upload_data']['file_name'])) {
$import_xls_file = $data['upload_data']['file_name'];
} else {
$import_xls_file = 0;
}
$inputFileName = $path . $import_xls_file;
try {
$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
$objReader = PHPExcel_IOFactory::createReader($inputFileType);
$objPHPExcel = $objReader->load($inputFileName);
$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
//echo "<pre>";
//print_r($allDataInSheet); die;
$flag = true;
foreach ($allDataInSheet as $value) {
if($flag){
$flag =false;
continue;
}
 if(!empty($value['B'])){
	$inserdata['id'] = trim($value['A']);
	$inserdata['name'] = trim($value['B']);
	$inserdata['country_id'] = trim($value['C']);
	//$inserdata['tehsil_id	'] =trim($value['D']);
	//echo "<pre>";	
    //print_r($inserdata); die;
   $result = $this->Import_model->insert_area($inserdata); 
   if($result){
	   unset($inserdata); 
     }
  
  
 }
}
     
             
} catch (Exception $e) {
die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
. '": ' .$e->getMessage());
}
}else{
echo $error['error'];
}
}
$data=array();
$data['_view'] = 'admin/import/index';
$this->load->view('layouts/admin/body',$data);
}


function manualsalepunch(){ 
    $this->Kansoft_api_model->cron_logs("Manual Sale Punch");
  	$getOrder=$this->Import_model->get_manual_orders();
	//echo "<pre>";
	//print_r($getOrder); die;
	foreach($getOrder as $order){
		$getOrderProducts=$this->Import_model->get_manual_order_products($order['id']);
		//print_r($getOrderProducts); die;
		  $orderId=$order['id'];
		  $branchId=$order['branch_id'];
		  $quantity=0;
		  $discount=0;
		  $finalPrice=0;
		  $gstPrice=0;
		  $orderArr1=array();
		  $orderArray=array();
		    foreach($getOrderProducts as $key=>$orderProduct){
			  $quantity+=$orderProduct['quantity'];
			  $discount+=$orderProduct['discount'];
			  $finalPrice+=$orderProduct['final_price'];
			  $gstPrice+=$orderProduct['gst_price'];
			  $orderArr2=array('producT_ID'=>$orderProduct['product_id'],'quantity'=>$orderProduct['quantity'],'barcode'=>'');
              $orderArray[]=array_merge($orderArr1, $orderArr2);
 			  }
			$pushOrder = array(
			"SALE_ID" => $orderId,
			"H_AGENT_ID" => "0",
			"Contact_No" => $order['contact_no'],
			"Customer_FName" => $order['customer_name'],
			"Address" => $order['address'],
			"Gender" => $order['gender'],
			"Age" => $order['age'],
			"AREA_ID" => $order['area_id'],
			"Landmark" => "",
			"Disposition_Remark" => "",
			"ORDER_PRICE" => $finalPrice,
			"DISCOUNT" => $discount,
			"DELIVERY_CHARGES" => $order['delivery_charges'],
			"ORDER_DATE" => date("Y-m-d", strtotime($order['created_at'])),
			"Warehouse_id" => $order['warehouse_id'],
			"patientType"=>$order['patient_admit_type'],
			"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $quantity, "price" => $finalPrice)),
			"orderProducts" => $orderArray,
			);
			echo "<pre>";
			print_r($orderArray);
			$orderType=$order['order_type'];
			$orderScheme=array("schemE_ID" => 598, "quantity" => $quantity, "price" => $finalPrice);
			//$getRetail = $this->Import_model->pushcustomerorder_manual($branchId,$orderType,$pushOrder);
			//print_r($getRetail); die;
			$getRetail=0;
			$pushOrderData=json_encode($pushOrder);
			$pushorderScheme=json_encode($orderScheme);
			if($getRetail->status==1){
			  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
			 $retailOrderStatus=array('quantity'=>$quantity,'discount'=>$discount,'order_price'=>$finalPrice,'order_scheme'=>$pushorderScheme,'payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status,'crone'=>'yes');
			// $this->Import_model->update_manual_retail_order_status($orderId,$retailOrderStatus);
			}else{
			 $retailOrderStatus=array('quantity'=>$quantity,'discount'=>$discount,'order_price'=>$finalPrice,'order_scheme'=>$pushorderScheme,'payload_data'=>$pushOrderData,'reponse_message'=>'Failed','status'=>0,'delivery_status'=>'pending','crone'=>'yes');
			 //$this->Import_model->update_manual_retail_order_status($orderId,$retailOrderStatus);
			}

		}
	}
	
	
	function manualsaleupdate(){ 
  	$getOrder=$this->Import_model->get_manual_update_orders();
	//echo "<pre>";
	//print_r($getOrder); die;
	$sr=1;
	$resaleId=2005008511;
	foreach($getOrder as $order){
		$getOrderProducts=$this->Import_model->get_manual_order_products($order['id']);
		//print_r($getOrderProducts); die;
		  $orderId=$order['id'];
		  $responseId=$order['response_id'];
		   $updateData=array('resale_id'=>$resaleId,'old_kansoft_id'=>$responseId,'crone'=>'yes');
		   //print_r($updateData);
		    $this->Import_model->update_cancel_by_orderid($orderId,$updateData);
 		    echo $sr.' '.$orderId."<br>";
 		    $sr++;
 		    $resaleId++;
 	
		}
	}
	

}
?>