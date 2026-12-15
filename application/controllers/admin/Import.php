<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Import extends CI_Controller {
// construct
public function __construct() {
parent::__construct();

 $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		//$this->load->library('curl');
		$this->load->helper(array('cookie', 'url', 'comman_helper')); 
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

public function importProductSale(){ 
if ($this->input->post('submit')) { 
$path = "./public/import/";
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
$contact = array();
foreach($allDataInSheet as $allData){
	if($flag){
     $flag =false;
     continue;
    }
   if(!in_array($allData['A'],$contact)){
      $cont = $allData['A'];
	  $age=rand(25,60);
	  $areaDetail=$this->Import_model->get_area_detail($allData['E']);
	  $order=array('branch_id'=>$allData['B'],'contact_no'=>$allData['A'],'patient_admit_type'=>$allData['K'],'customer_name'=>$allData['C'],'address'=>$allData['D'],'state'=>$areaDetail['state_name'],'district'=>$areaDetail['district_name'],'tehsil'=>$areaDetail['tehsil_name'],'area'=>$areaDetail['name'],'area_id'=>$allData['E'],'pin_code'=>$areaDetail['pincode'],'gender'=>$allData['F'],'age'=>$age,'quantity'=>0,'discount'=>0,'delivery_charges'=>0,'order_price'=>0,'payment_mode'=>'offline','payment_method'=>'cash','payment_date'=>$allData['I'],'warehouse_id'=>$allData['J'],'sell_type'=>$allData['L'],'order_type'=>'retail','patient_type'=>'NORMAL','payload_data'=>'','added_by'=>509,'group_id'=>1,'created_at'=>$allData['I'].' '.date('H:i:s'),'updated'=>$allData['I'].' '.date('H:i:s'));
	  $order_id = $this->Import_model->add_manual_order($order); 
	  $medicine=$this->Import_model->get_medicine_detail($allData['Q'],$allData['B']);
	 
	  $discount=round($allData['G'], 2);
	  $finalPrice=$medicine['price']-$discount;
	  $totalGST= $finalPrice * ($medicine['gst_rate'] / 100);
	  $gst_price=round($totalGST, 2);
				 
	  $product=array('order_id'=>$order_id,'medicine_id'=>$medicine['id'],'product_id'=>$allData['Q'],'medicine_name'=>$medicine['name'],'unit_price'=>$medicine['price'],'price'=>$medicine['price'],'quantity'=>1,'discount'=>$discount,'final_price'=>round($finalPrice, 2),'prodcode'=>$medicine['prodcode'],'hsn_code'=>$medicine['hsn_code'],'gst_rate'=>$medicine['gst_rate'],'s_tax'=>$medicine['s_tax'],'c_tax'=>$medicine['c_tax'],'gst_price'=>$gst_price,'created_at'=>$allData['I'].' '.date('H:i:s'));
	  $this->Import_model->add_manual_order_product($product);
      array_push($contact, $cont);	  
    }else{
     $medicine=$this->Import_model->get_medicine_detail($allData['Q'],$allData['B']);
	 
	  $discount=round($allData['G'], 2);
	  $finalPrice=$medicine['price']-$discount;
	  $totalGST= $finalPrice * ($medicine['gst_rate'] / 100);
	  $gst_price=round($totalGST, 2);
	  $product=array('order_id'=>$order_id,'medicine_id'=>$medicine['id'],'product_id'=>$allData['Q'],'medicine_name'=>$medicine['name'],'unit_price'=>$medicine['price'],'price'=>$medicine['price'],'quantity'=>1,'discount'=>$discount,'final_price'=>round($finalPrice, 2),'prodcode'=>$medicine['prodcode'],'hsn_code'=>$medicine['hsn_code'],'gst_rate'=>$medicine['gst_rate'],'s_tax'=>$medicine['s_tax'],'c_tax'=>$medicine['c_tax'],'gst_price'=>$gst_price,'created_at'=>$allData['I'].' '.date('H:i:s'));
	  $this->Import_model->add_manual_order_product($product);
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

public function importServiceSale(){ 
	
	if ($this->input->post('submit')) { 
	    
// 	error_reporting(E_ALL);
// 	ini_set('display_errors', 1);	

		$path = "./public/import/";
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
		

		if( empty($error) ){
			$import_xls_file = 0;
			if (!empty($data['upload_data']['file_name'])) {
				$import_xls_file = $data['upload_data']['file_name'];
			}
			$inputFileName = $path . $import_xls_file;
			try {
				$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
				$objReader = PHPExcel_IOFactory::createReader($inputFileType);
				$objPHPExcel = $objReader->load($inputFileName);
				$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
				array_shift($allDataInSheet);

				$areaColumn = array_unique(array_column($allDataInSheet, 'E'));
				$areaDetail = $this->Import_model->getAreaDetailsIn($areaColumn);
				$areaList = array_combine(array_column($areaDetail, 'id'), $areaDetail);

				$manualOrder = [];
				foreach($allDataInSheet as $allData){
					$age = rand(25,60);
					$allData['O'] = (int) str_replace(',', '', trim($allData['O']));
					$discount = number_format((($allData['O'] * $allData['G'])/100), 2);
					if( isset($manualOrder[$allData['A']][date('Y-m-d', strtotime($allData['I']))]) ){
						$manualOrder[$allData['A']][date('Y-m-d', strtotime($allData['I']))]['quantity'] += $allData['N'];
						$manualOrder[$allData['A']][date('Y-m-d', strtotime($allData['I']))]['discount'] += $discount;
						$manualOrder[$allData['A']][date('Y-m-d', strtotime($allData['I']))]['order_price'] += $allData['O'] - $discount;
					}else{
						$manualOrder[$allData['A']][date('Y-m-d', strtotime($allData['I']))] = [
							'branch_id'=>$allData['B'],
							'contact_no'=>$allData['A'],
							'patient_admit_type'=>$allData['K'],
							'customer_name'=>$allData['C'],
							'address'=> $areaList[$allData['E']]['name'],
							'state'=>   $areaList[$allData['E']]['state_name'],
							'district'=> $areaList[$allData['E']]['district_name'],
							'tehsil'=> $areaList[$allData['E']]['tehsil_name'],
							'area'=> $areaList[$allData['E']]['name'],
							'area_id'=>$allData['E'],
							'pin_code'=> $areaList[$allData['E']]['pincode'],
							'gender'=>$allData['F'],
							'age'=> $age,
							'quantity'=> $allData['N'],
							'discount'=>  $discount,
							'delivery_charges'=>0,
							'order_price'=> ($allData['O']) - $discount,
							'payment_mode'=>'offline',
							'payment_method'=>'cash',
							'payment_date'=> date('Y-m-d', strtotime($allData['I'])),
							'warehouse_id'=>$allData['J'],
							'sell_type'=>$allData['L'],
							'order_type'=>'retail',
							'patient_type'=>'NORMAL',
							'payload_data'=>'',
							'added_by'=>509,
							'group_id'=>1,
							'created_at'=> date('Y-m-d', strtotime($allData['I'])) .' '.date('H:i:s'),
							'updated'=> date('Y-m-d', strtotime($allData['I'])).' '.date('H:i:s')
						];
					}

					$serviceProduct[$allData['B']."-".$allData['Q']] = [ 'branch_id' => $allData['B'], 'product_id' => $allData['Q'] ];

					$manualOrderProduct[$allData['A'].'_'.date('Y-m-d', strtotime($allData['I']))][] = [
						'branch_id'=>$allData['B'],
						'contact_no'=>$allData['A'],
						'discount' => $discount,
						'order_price'=> ($allData['O']) - $discount,
						'product_id' => $allData['Q'],

						"Contact_No" => $allData['A'],
						"Customer_FName" => $allData['C'],
						"Address" => $areaList[$allData['E']]['name'],
						"Gender" => $allData['F'],
						"Age" => $age,
						"AREA_ID" => $allData['E'],
						"Landmark" => "",
						"Disposition_Remark" => "",
						"DELIVERY_CHARGES" => 0,
						"ORDER_DATE" => date("Y-m-d", strtotime($allData['I'])),
						"Warehouse_id" => $allData['J'],
						"patientType"=> "O",
						'created_at'=> date('Y-m-d', strtotime($allData['I'])).' '.date('H:i:s'),

					]; 
				}
				
				$output = array_values(array_map(function($orders){
							return array_values($orders);
				}, $manualOrder));

				$manualChunk = array_chunk(array_merge(...$output), 100);
				$afterInsertId = [];
				foreach($manualChunk as $key => $value){
					$this->db->insert_batch('manual_orders', $value);
					$first_insert_id = $this->db->insert_id();
					foreach ($value as $index => $row) {
						$afterInsertId[$row['contact_no'].'_'.date('Y-m-d', strtotime($row['created_at']))] = ['order_id' => ($first_insert_id + $index) ];
					}
				}
				
				$this->db->select('*')->from('services');
				array_walk($serviceProduct, function($clause){
					$this->db->or_group_start();
					$this->db->where('branch_id', $clause['branch_id'] );
					$this->db->where('product_id', $clause['product_id'] );
					$this->db->group_end();
				});
				$services = $this->db->get()->result_array();

				$productCount = $insertOrderProduct = [];
				// pre($manualOrderProduct);
				// echo '-----manul -end --------';
				foreach($manualOrderProduct as $key => $value){
					foreach($value as $childKey => $childValue){
						foreach($services as $serviceKey => $servieValue){
							if($servieValue['branch_id'] == $childValue['branch_id'] && $servieValue['product_id'] == $childValue['product_id'] ){
								$childValue['order_price'] = round($childValue['order_price'], 2);
								$childValue['discount'] = round($childValue['discount'], 2);
								$orderId = $afterInsertId[$childValue['contact_no'].'_'.$childValue['ORDER_DATE']]['order_id'];
								if( isset($payload[$orderId]) ){
									$productCount[$orderId][$childValue['product_id']] = ++$productCount[$orderId][$childValue['product_id']];
									$payload[$orderId]['ORDER_PRICE'] = round(($payload[$orderId]['ORDER_PRICE']) + ($childValue['order_price']), 2); 
									$payload[$orderId]['DISCOUNT'] = round(($payload[$orderId]['DISCOUNT']) + ($childValue['discount']), 2); 
									$payload[$orderId]['orderScheme'] = [[ "schemE_ID" => 598, "quantity" => ++$quntaty, "price" => round($payload[$orderId]['ORDER_PRICE'], 2 ) ]];

								}else{
									$quntaty = 1;
									$productCount[$orderId][$childValue['product_id']] = 1;
									$payload[$orderId] = [
										"SALE_ID" => $orderId,
										"H_AGENT_ID" => "0",
										"Contact_No" => $childValue['Contact_No'],
										"Customer_FName" => $childValue['Customer_FName'],
										"Address" => $childValue['Address'],
										"Gender" => $childValue['Gender'],
										"Age" => "{$childValue['Age']}",
										"AREA_ID" => $childValue['AREA_ID'],
										"Landmark" => "",
										"Disposition_Remark" => "",
										"ORDER_PRICE" => round($childValue['order_price'], 2),
										"DISCOUNT" => round($childValue['discount'], 2),
										"DELIVERY_CHARGES" => 0,
										"ORDER_DATE" => $childValue['created_at'],
										"Warehouse_id" => $childValue['Warehouse_id'],
										"patientType"=> $childValue['patientType'],
										"orderScheme" => [[ "schemE_ID" => 598, "quantity" => 1, "price" => round($childValue['order_price'], 2) ]],
									];
								}


								$insertOrderProduct[] = [
										'order_id'=> $orderId??'',
										'medicine_id'=> $servieValue['id'],
										'product_id'=> $servieValue['product_id'],
										'medicine_name'=>$servieValue['name'],
										'unit_price'=>$servieValue['price'],
										'price'=>$servieValue['price'],
										'quantity'=>1,
										'discount'=> $childValue['discount'],
										'final_price'=> $childValue['order_price'],
										'prodcode'=>$servieValue['prodcode'],
										'hsn_code'=>$servieValue['hsn_code'],
										'gst_rate'=>$servieValue['gst_rate'],
										's_tax'=>$servieValue['s_tax'],
										'c_tax'=>$servieValue['c_tax'],
										'gst_price'=> $servieValue['gst_rate'],
										'created_at'=>$childValue['created_at']
									];
								break;
							}
						}
					}
				}

				
				$this->db->insert_batch('manual_order_product', $insertOrderProduct);
				$updatePayLoad = [];
				foreach($payload as $key => $value){
					$output = [];
					array_walk_recursive($productCount[$key], function($qty, $productId) use (&$output) {
						$output[] = ['producT_Id' => $productId, 'qty' => $qty, "barcode" => ""];
					});
					$update = array_merge($value, ['orderProduct' => $output]);
					$update['ORDER_PRICE'] = (string) $update['ORDER_PRICE'];
					$update['DISCOUNT'] = (string) $update['DISCOUNT'];
					$update['orderScheme'][0]['price'] = (string) $update['orderScheme'][0]['price'];


					$this->db->where('id', $key )->update('manual_orders', ['payload_data' => json_encode($update) ] );

				}

				echo 'insert successfully';die;
				
			} catch (Exception $e) {
				die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME). '": ' .$e->getMessage());
			}
		}else{
			echo $error['error'];
		}
	}

	$data=array();
	$data['_view'] = 'admin/import/service';
	$this->load->view('layouts/admin/body',$data);
}

function manualSalePunch(){

	$orders = $this->db->select('id, order_type, branch_id, payload_data')->where('response_id', null)->get('manual_orders')->result_array();
	foreach($orders as $key => $value){
		$payload = json_decode($value['payload_data']);
		$getRetail = $this->Import_model->pushcustomerorder_manual($value['branch_id'],$value['order_type'],$payload);
		pre($getRetail);
		if($getRetail->status==1){
			if($value['order_type']=='retail'){ 
				$delivery_status='delivered'; 
			}else{ 
				$delivery_status='new'; 
			}
			$updated = ['reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status,'crone'=>'yes'];
			echo "Order Inserted".$getRetail->data->id."<br>";
		}else{
			$updated = ['reponse_message'=>'Failed','status'=>0,'delivery_status'=>'pending','crone'=>'yes'];
		}
		$this->Import_model->update_manual_retail_order_status($value['id'],$updated);
		
		
	}

}


// public function importServiceSale(){ 
// 	echo "yes";die;
// 	if ($this->input->post('submit')) { 
// 		$path = "./public/import/";
// 		require_once APPPATH . "/third_party/PHPExcel.php";
// 		$config['upload_path'] = $path;
// 		$config['allowed_types'] = 'xlsx|xls|csv';
// 		$config['remove_spaces'] = TRUE;
// 		$this->load->library('upload', $config);
// 		$this->upload->initialize($config);            
// 		if (!$this->upload->do_upload('uploadFile')) {
// 			$error = array('error' => $this->upload->display_errors());
// 		} else {
// 		$data = array('upload_data' => $this->upload->data());
// 		}
// 		if(empty($error)){
// 			$import_xls_file = 0;
// 			if (!empty($data['upload_data']['file_name'])) {
// 				$import_xls_file = $data['upload_data']['file_name'];
// 			}
// 			$inputFileName = $path . $import_xls_file;
// 			try {
// 				$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
// 				$objReader = PHPExcel_IOFactory::createReader($inputFileType);
// 				$objPHPExcel = $objReader->load($inputFileName);
// 				$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
// 				$flag = true;
// 				$contact = '';

// 				pre($allDataInSheet);die;

// 				foreach($allDataInSheet as $allData){
// 					if($flag){
// 						$flag =false;
// 						continue;
// 					}
// 					if($allData['A']!=$contact){
// 						$cont = $allData['A'];
// 						$age=rand(25,60);
// 						$areaDetail=$this->Import_model->get_area_detail($allData['E']);
// 						$order=array(
// 							'branch_id'=>$allData['B'],
// 							'contact_no'=>$allData['A'],
// 							'patient_admit_type'=>$allData['K'],
// 							'customer_name'=>$allData['C'],
// 							'address'=>$areaDetail['name'],
// 							'state'=>$areaDetail['state_name'],
// 							'district'=>$areaDetail['district_name'],
// 							'tehsil'=>$areaDetail['tehsil_name'],
// 							'area'=>$areaDetail['name'],
// 							'area_id'=>$allData['E'],
// 							'pin_code'=>$areaDetail['pincode'],
// 							'gender'=>$allData['F'],
// 							'age'=>$age,
// 							'quantity'=>0,
// 							'discount'=>0,
// 							'delivery_charges'=>0,
// 							'order_price'=>0,
// 							'payment_mode'=>'offline',
// 							'payment_method'=>'cash',
// 							'payment_date'=>$allData['I'],
// 							'warehouse_id'=>$allData['J'],
// 							'sell_type'=>$allData['L'],
// 							'order_type'=>'retail',
// 							'patient_type'=>'NORMAL',
// 							'payload_data'=>'',
// 							'added_by'=>509,
// 							'group_id'=>1,
// 							'created_at'=>$allData['I'].' '.date('H:i:s'),
// 							'updated'=>$allData['I'].' '.date('H:i:s')
// 						);
// 						$order_id = $this->Import_model->add_manual_order($order); 
// 						$medicine=$this->Import_model->get_service_detail($allData['Q'],$allData['B']);
// 						$discount=round($allData['G'], 2);
// 						$finalPrice=$medicine['price']-$discount;
// 						$totalGST= $finalPrice * ($medicine['gst_rate'] / 100);
// 						$gst_price=round($totalGST, 2);
// 						$product=array(
// 								'order_id'=>$order_id,
// 								'medicine_id'=>$medicine['id'],
// 								'product_id'=>$allData['Q'],
// 								'medicine_name'=>$medicine['name'],
// 								'unit_price'=>$medicine['price'],
// 								'price'=>$medicine['price'],
// 								'quantity'=>1,
// 								'discount'=>$discount,
// 								'final_price'=>round($finalPrice,2),
// 								'prodcode'=>$medicine['prodcode'],
// 								'hsn_code'=>$medicine['hsn_code'],
// 								'gst_rate'=>$medicine['gst_rate'],
// 								's_tax'=>$medicine['s_tax'],
// 								'c_tax'=>$medicine['c_tax'],
// 								'gst_price'=>$gst_price,
// 								'created_at'=>$allData['I'].' '.date('H:i:s')
// 						);
// 						$this->Import_model->add_manual_order_product($product);
// 						$contact=$allData['A'];	  
// 					}else{
// 						$medicine=$this->Import_model->get_service_detail($allData['Q'],$allData['B']);
// 						$discount=round($allData['G'], 2);
// 						$finalPrice=$medicine['price']-$discount;
// 						$totalGST= $finalPrice * ($medicine['gst_rate'] / 100);
// 						$gst_price=round($totalGST, 2);
// 						$product=array('order_id'=>$order_id,
// 										'medicine_id'=>$medicine['id'],
// 										'product_id'=>$allData['Q'],
// 										'medicine_name'=>$medicine['name'],
// 										'unit_price'=>$medicine['price'],
// 										'price'=>$medicine['price'],
// 										'quantity'=>1,
// 										'discount'=>$discount,
// 										'final_price'=>round($finalPrice,2),
// 										'prodcode'=>$medicine['prodcode'],
// 										'hsn_code'=>$medicine['hsn_code'],
// 										'gst_rate'=>$medicine['gst_rate'],
// 										's_tax'=>$medicine['s_tax'],
// 										'c_tax'=>$medicine['c_tax'],
// 										'gst_price'=>$gst_price,
// 										'created_at'=>$allData['I'].' '.date('H:i:s')
// 						);
// 						$this->Import_model->add_manual_order_product($product);
// 					}
// 				}	
// 			} catch (Exception $e) {
// 				die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME). '": ' .$e->getMessage());
// 			}
// 		}else{
// 			echo $error['error'];
// 		}
// 	}
// 	$data=array();
// 	$data['_view'] = 'admin/import/service';
// 	$this->load->view('layouts/admin/body',$data);
// }


// function manualSalePunch(){
// 	$getOrder=$this->Import_model->get_manual_orders();
// 	echo "<pre>";
// 	print_r($getOrder); die;
// 	foreach($getOrder as $order){
// 		$getOrderProducts=$this->Import_model->get_manual_order_products($order['id']);
// 		//print_r($getOrderProducts); die;
// 		  $orderId=$order['id'];
// 		  $branchId=$order['branch_id'];
// 		  $quantity=0;
// 		  $discount=0;
// 		  $finalPrice=0;
// 		  $gstPrice=0;
// 		  $orderArr1=array();
// 		    foreach($getOrderProducts as $key=>$orderProduct){
// 			  $quantity+=$orderProduct['quantity'];
// 			  $discount+=$orderProduct['discount'];
// 			  $finalPrice+=$orderProduct['final_price'];
// 			  $gstPrice+=$orderProduct['gst_price'];
// 			  $orderArr2=array('producT_ID'=>$orderProduct['product_id'],'quantity'=>$orderProduct['quantity'],'barcode'=>'');
//               $orderArray[]=array_merge($orderArr1, $orderArr2);
//  			  }
// 			$pushOrder = array(
// 			"SALE_ID" => $orderId,
// 			"H_AGENT_ID" => "0",
// 			"Contact_No" => $order['contact_no'],
// 			"Customer_FName" => $order['customer_name'],
// 			"Address" => $order['address'],
// 			"Gender" => $order['gender'],
// 			"Age" => $order['age'],
// 			"AREA_ID" => $order['area_id'],
// 			"Landmark" => "",
// 			"Disposition_Remark" => "",
// 			"ORDER_PRICE" => $finalPrice,
// 			"DISCOUNT" => $discount,
// 			"DELIVERY_CHARGES" => $order['delivery_charges'],
// 			"ORDER_DATE" => date("Y-m-d", strtotime($order['created_at'])),
// 			"Warehouse_id" => $order['warehouse_id'],
// 			"patientType"=>$order['patient_admit_type'],
// 			"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $quantity, "price" => $finalPrice)),
// 			"orderProducts" => $orderArray,
// 			);
// 			$orderType=$order['order_type'];
// 			$orderScheme=array("schemE_ID" => 598, "quantity" => $quantity, "price" => $finalPrice);
// 			$getRetail = $this->Import_model->pushcustomerorder_manual($branchId,$orderType,$pushOrder);
// 			//print_r($getRetail); die;
// 			$pushOrderData=json_encode($pushOrder);
// 			$pushorderScheme=json_encode($orderScheme);
// 			if($getRetail->status==1){
// 			  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
// 			 $retailOrderStatus=array('quantity'=>$quantity,'discount'=>$discount,'order_price'=>$finalPrice,'order_scheme'=>$pushorderScheme,'payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status,'crone'=>'yes');
// 			 $this->Import_model->update_manual_retail_order_status($orderId,$retailOrderStatus);
// 			}else{
// 			 $retailOrderStatus=array('quantity'=>$quantity,'discount'=>$discount,'order_price'=>$finalPrice,'order_scheme'=>$pushorderScheme,'payload_data'=>$pushOrderData,'reponse_message'=>'Failed','status'=>0,'delivery_status'=>'pending','crone'=>'yes');
// 			 $this->Import_model->update_manual_retail_order_status($orderId,$retailOrderStatus);
// 			}

// 		}
// 	}

}
?>