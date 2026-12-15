<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Sandeep Kumar
 * Desc:Landing Page
 */
class Crone extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url');
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->library('Shorturl');
			 $this->load->library('sendsmslib');
			 $this->load->library('S3buckets');
			 $this->load->library('Wp_CampaginMessage');
			 $this->load->helper(array('cookie', 'url'));
			 $this->load->database();
			 $this->load->model('Kansoft_api_model');
			 $this->load->model('Branch_model');
			 $this->load->model('Order_model');
			 $this->load->model('Wallet_model');
			 $this->load->model('Import_model');
			 $this->load->model('Services_model');
			 $this->load->model('Warehouse_model');
			 $this->load->model('Appointment_model');
			 $this->load->model('Warehouse_api_model');

		}
	/**
	 * Index Page for this controller.
	 *
	 */

  public function getallhospiatlproduct(){
	//$this->Kansoft_api_model->cron_logs("Get All Hospital Product");
    $allBranch=$this->Warehouse_api_model->get_active_hospital_branch();
  	$data = ['Product'=>'product'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';

    /* Init cURL resource */
     foreach($allBranch as $brnach){
	  $branch_id=$brnach['id'];
	  $branch_user=trim($brnach['branch_user']);
      $user_password=trim($brnach['user_password']);
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	  //echo "<pre>";
	  //print_r($products->data); die;
	  foreach($products->data as $product){
	    $medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
	    if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			//'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $medicine = $this->Kansoft_api_model->add_branch_medicine($params);
		 }else{
			$params=array();
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			// if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			//  $params['barcode_applicable']=$product->barcode_Applicable;
			// }
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($service['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($service['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){
		    $medicine = $this->Warehouse_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	 }

	}
  public function getallclinicproduct(){
	//$this->Kansoft_api_model->cron_logs("Get All Clinic Product");
    $allBranch=$this->Warehouse_api_model->get_active_clinic_branch();
  	$data = ['Product'=>'product'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';
    /* Init cURL resource */
     foreach($allBranch as $brnach){
      $branch_id=$brnach['id'];
	  $branch_user=trim($brnach['branch_user']);
      $user_password=trim($brnach['user_password']);
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	  //echo "<pre>";
	  //print_r($products->data); die;
	  foreach($products->data as $product){
	    $medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
	    if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			//'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $medicine = $this->Kansoft_api_model->add_branch_medicine($params);
		 }else{
			$params=array();
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			// if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			//  $params['barcode_applicable']=$product->barcode_Applicable;
			// }
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($medicine['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($medicine['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){
		    $medicine = $this->Kansoft_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	 }

	}
 public function gethospitalcurrentstock(){
	//$this->Kansoft_api_model->cron_logs("Get Hospital Current Stock");
    $allBranch=$this->Kansoft_api_model->get_active_hospital_branch();
    $data = ['productId'=>0];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetCurrentStock';
    /* Init cURL resource */
    foreach($allBranch as $brnach){
	 $branch_id=$brnach['id'];
	 $branch_user=trim($brnach['branch_user']);
     $user_password=trim($brnach['user_password']);
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_request($url,$method,$data,$branchUser);
	 $products=json_decode($result);
	 //$this->Kansoft_api_model->cron_logs("Get Hospital Current Stock $branch_id");
	 $branchMedicine = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	 //echo "<pre>";
	 //print_r($products->data); die;
	   foreach($products->data as $product){
	    //$medicineArr = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
	    $key = array_search($product->productId, array_column($branchMedicine, 'product_id'));
			if(is_numeric($key)){
			 $medicine=$branchMedicine[$key];
			}else{
			 $medicine='';
			}
			if(!empty($medicine)){
		    $params=array();
	    	if($medicine['price']!=$product->productPrice){
			 $params['price']=$product->productPrice;
			}
			if($medicine['remaining_quantity']!=$product->stockQuantity){
			 $params['quantity']=$product->stockQuantity;
			 $params['remaining_quantity']=$product->stockQuantity;
			}
			if(!empty($params)){
		      $this->Kansoft_api_model->update_branch_medicine($product->productId,$branch_id,$params);
			}
			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
			    $ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
			     $getBarcodeDetails = $this->Kansoft_api_model->get_medicine_barcode_list($product->productId,$branch_id);
				 if(!empty($getBarcodeDetails)){
				 foreach($getBarcodeDetails as $barcodeDetial){
				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                   if(!is_numeric($key)){
				     $barcode=$barcodeDetial['barcode'];	
					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
				     $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                    }					 
				   }
				 }
				 if(!empty($product->barcodeDetails)){
			     foreach($product->barcodeDetails as $barcodeDetial){
				   $getBarcode = $this->Kansoft_api_model->get_medicine_barcode($product->productId,$branch_id,trim($barcodeDetial->barcode));
				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode;
				    if($getBarcode['barcode']==''){
					 $barparams=array();
					 $barparams['branch_id']=$branch_id;
					 $barparams['product_id']=$product->productId;
					 $barparams['barcode']=trim($barcodeDetial->barcode);
					 $barcode = $this->Kansoft_api_model->add_medicine_barcode($barparams);
				    }else{
					  if($getBarcode['status']=='inactive'){
					     $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0'); 
                        $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,trim($barcodeDetial->barcode),$params);
					  }
					}
			      }
				 }
			  }
			}
	     }
	  }

	}
 public function getcliniccurrentstock(){
	//$this->Kansoft_api_model->cron_logs("Get Clinic Current Stock");
    $allBranch=$this->Kansoft_api_model->get_active_clinic_branch();
    $data = ['productId'=>0];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetCurrentStock';
    /* Init cURL resource */
    foreach($allBranch as $brnach){
	 $branch_id=$brnach['id'];
	 $branch_user=trim($brnach['branch_user']);
     $user_password=trim($brnach['user_password']);
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_request($url,$method,$data,$branchUser);
	 $products=json_decode($result);
	 //$this->Kansoft_api_model->cron_logs("Get Clinic Current Stock $branch_id");
	 $branchMedicine = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	 //echo "<pre>";
	 //print_r($products->data); die;
	   foreach($products->data as $product){
	     //$medicineArr = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
	        $key = array_search($product->productId, array_column($branchMedicine, 'product_id'));
			if(is_numeric($key)){
			 $medicine=$branchMedicine[$key];
			}else{
			 $medicine='';
			}
			if(!empty($medicine)){
		    $params=array();
	    	if($medicine['price']!=$product->productPrice){
			 $params['price']=$product->productPrice;
			}
			if($medicine['remaining_quantity']!=$product->stockQuantity){
			 $params['quantity']=$product->stockQuantity;
			 $params['remaining_quantity']=$product->stockQuantity;
			}
			if(!empty($params)){
		     $this->Kansoft_api_model->update_branch_medicine($product->productId,$branch_id,$params);
			}
			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
			    $ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
			     $getBarcodeDetails = $this->Kansoft_api_model->get_medicine_barcode_list($product->productId,$branch_id);
				 if(!empty($getBarcodeDetails)){
				 foreach($getBarcodeDetails as $barcodeDetial){
				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                   if(!is_numeric($key)){
				     $barcode=$barcodeDetial['barcode'];	
					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
				     $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                    }					 
				   }
				 }
				 if(!empty($product->barcodeDetails)){
			     foreach($product->barcodeDetails as $barcodeDetial){
				   $getBarcode = $this->Kansoft_api_model->get_medicine_barcode($product->productId,$branch_id,trim($barcodeDetial->barcode));
				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode;
				    if($getBarcode['barcode']==''){
					 $barparams=array();
					 $barparams['branch_id']=$branch_id;
					 $barparams['product_id']=$product->productId;
					 $barparams['barcode']=trim($barcodeDetial->barcode);
					 $barcode = $this->Kansoft_api_model->add_medicine_barcode($barparams);
				    }else{
					  if($getBarcode['status']=='inactive'){
					    $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0'); 
                        $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,trim($barcodeDetial->barcode),$params);
					  }
					}
			      }
				}
			  }
			}
	     }
	  }

	}
public function pushfailedorder(){
		$this->Kansoft_api_model->cron_logs("Push Failed Order");
		$allBranch=$this->Kansoft_api_model->get_active_branch();
		$data = "";
		$method= "POST";
		$url = WAREHOUSE_API_URL.'/orders/PushRetailOrder';
		/* Init cURL resource */
		foreach($allBranch as $brnach){
		  $branch_id=$brnach['id'];
		  if($branch_id!=270){
		  $branch_user=trim($brnach['branch_user']);
		  $user_password=trim($brnach['user_password']);
		  $branchUser="$branch_user:$user_password";
           $getFailedOrder = $this->Order_model->get_all_failed_order($branch_id);
		   if(!empty($getFailedOrder)){
             foreach($getFailedOrder as $failedOrder){
				$pushOrder=json_decode($failedOrder['payload_data']);
			    $getRetail=$this->kansoft_request($url,$method,$pushOrder,$branchUser);
				$retailStatus=json_decode($getRetail);
	        	if($retailStatus->status==1){
				 $retailOrderStatus=array('reponse_message'=>$retailStatus->message,'response_id'=>$retailStatus->data->id,'status'=>$retailStatus->status,'delivery_status'=>'delivered');
				 $this->Order_model->update_retail_order_status($failedOrder['id'],$retailOrderStatus);
				}

			 }

		   }
		}
	}
}

public function pushpendingcroneorder(){ 
		$allPening=$this->Order_model->get_all_crone_pending_order();
		$data = "";
		$method= "POST";
		$url = WAREHOUSE_API_URL.'/orders/PushRetailOrder';
		/* Init cURL resource */
		if(!empty($allPening)){
		foreach($allPening as $pending){
		  $branch_user=trim($pending['branch_user']);
		  $user_password=trim($pending['user_password']);
		  $branchUser="$branch_user:$user_password";
          	$pushOrder=json_decode($pending['payload_data']);
		    $getRetail=$this->kansoft_request($url,$method,$pushOrder,$branchUser);
			$retailStatus=json_decode($getRetail);
	       	if($retailStatus->status==1){
	       	 //$this->Kansoft_api_model->cron_logs("Push success Order ".$pending['id']);   
			 $retailOrderStatus=array('reponse_message'=>$retailStatus->message,'response_id'=>$retailStatus->data->id,'status'=>$retailStatus->status,'delivery_status'=>'delivered','crone'=>'yes');
			 $this->Order_model->update_retail_order_status($pending['id'],$retailOrderStatus);
			}

		  }
	  }
	
}

 public function getallserviecs(){
	//$this->Kansoft_api_model->cron_logs("Get All Services");
    $allBranch=$this->Kansoft_api_model->get_active_branch();
  	$data = ['Product'=>'Service'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';
	/* Init cURL resource */
     foreach($allBranch as $brnach){
	  $branch_id=$brnach['id'];
	  $branch_user=trim($brnach['branch_user']);
      $user_password=trim($brnach['user_password']);
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	  //echo "<pre>";
	  //print_r($products->data); die;
	  foreach($products->data as $product){
	    $service = $this->Kansoft_api_model->get_services_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($service);
	    if(empty($service)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $service = $this->Kansoft_api_model->add_branch_services($params);
		 }else{
			$params=array();
			if($service['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($service['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($service['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($service['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($service['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($service['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($service['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($service['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($service['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($service['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($service['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
			if($service['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($service['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
			//print_r($params); die;
            if(!empty($params)){
		    $service = $this->Kansoft_api_model->update_branch_services($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	 }

	}

//get branch product by branch id
  public function getbranchproduct(){
	//$this->Kansoft_api_model->cron_logs("Get All Hospital Product");
    //$allBranch=$this->Kansoft_api_model->get_active_hospital_branch();
  	$data = ['Product'=>'product'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';

    /* Init cURL resource */
      $branch_id=1;
	  $branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	//   exit();
	   echo "<pre>";
	   print_r($products); 
	  if(!empty($products->data)){
	   foreach($products->data as $product){
	    $medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
	    if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			//'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $medicine = $this->Kansoft_api_model->add_branch_medicine($params);
		 }else{
			$params=array();
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			// if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			//  $params['barcode_applicable']=$product->barcode_Applicable;
			// }
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($medicine['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($medicine['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){
		    $medicine = $this->Kansoft_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	  }else{
        echo "No Product get by Crone";
	  }
	}
	//get branch current stock bi branch id
 public function getbranchcurrentstock($branchID){
    $data = ['Product'=>0];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetCurrentStock';
    /* Init cURL resource */
    $brnach=$this->Branch_model->get_branch($branchID);
	$branch_id=$brnach['id'];
	$branch_user=trim($brnach['branch_user']);
    $user_password=trim($brnach['user_password']);
    $branchUser="$branch_user:$user_password";

	 //$branch_id=225;
	 //$branchUser="JEENA.VADODARA:123456";
	 $result=$this->kansoft_request($url,$method,$data,$branchUser);
	 $products=json_decode($result);
	 echo "<pre>";
	 print_r($products->data); die;
	 if(!empty($products->data)){
	      $medicineArray = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	    foreach($products->data as $product){
	     //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
	       $medkey=array_search($product->productId, array_column($medicineArray, 'product_id'));
	       if($product->productId==$medicineArray[$medkey]['product_id']){
		    $params=array();
	    	if($medicineArray[$medkey]['price']!=$product->productPrice){
			 $params['price']=$product->productPrice;
			}
			if($medicineArray[$medkey]['quantity']!=$product->stockQuantity){
			 $params['quantity']=$product->stockQuantity;
			 $params['remaining_quantity']=$product->stockQuantity;
			}
		
			if(!empty($params)){
		     $medicine = $this->Kansoft_api_model->update_branch_medicine($product->productId,$branch_id,$params);
			}
			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
			    
			    $ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
			     $getBarcodeDetails = $this->Kansoft_api_model->get_medicine_barcode_list($product->productId,$branch_id);
				 if(!empty($getBarcodeDetails)){
				 foreach($getBarcodeDetails as $barcodeDetial){
				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                   if(!is_numeric($key)){
				     $barcode=$barcodeDetial['barcode'];	
					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
				     $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                    }					 
				   }
				 }
				 if(!empty($product->barcodeDetails)){
				     
			     foreach($product->barcodeDetails as $barcodeDetial){
				   $getBarcode = $this->Kansoft_api_model->get_medicine_barcode($product->productId,$branch_id,$barcodeDetial->barcode);
				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode;
				    if($getBarcode['barcode']==''){
					 $barparams=array();
					 $barparams['branch_id']=$branch_id;
					 $barparams['product_id']=$product->productId;
					 $barparams['barcode']=$barcodeDetial->barcode;
					 $barcode = $this->Kansoft_api_model->add_medicine_barcode($barparams);
				    }else{
					  if($getBarcode['status']=='inactive'){
					    $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0'); 
                        $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcodeDetial->barcode,$params);
					  }
					}
			     }

			}
	     }
	  }
	 }
	 }else{
		 echo "No Stock get by Crone";
	 }

	}

		//update non retail order delivery status
 public function updatenondeliveredorderstatus(){
	 $getOrder = $this->Order_model->get_non_delivered_cod_order();
	 if(!empty($getOrder)){
	 foreach($getOrder as $order){
	  $hiimsOrderId=$order['id'];
	  //$order_id=$order['response_id'];
	  $branch_id=$order['branch_id'];
	  $data = "";
	  $method= "POST";
	  $url = WAREHOUSE_API_URL.'/orders/GetOrderStatus?OrderNumber='.$hiimsOrderId;
	  $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
      $branch_user=$branchArr['branch_user'];
      $user_password=$branchArr['user_password'];
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  /* request to kansoft API */
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $order=json_decode($result);
	  if(!empty($order->data && $order->data->orderStatus!='new order')){
	   if($order->data->orderStatus=='Order Cancelled'){
		 $updateStatus=array('delivery_status'=>'cancelled');
	    }else{
		 $status=strtolower($order->data->orderStatus);
		 $updateStatus=array('delivery_status'=>$status);
	    }
	   $this->Order_model->update_order($hiimsOrderId,$updateStatus);
	  }
	 }
	}
  }

 public function kansoft_request($url=null,$method=null,$data=null,$branchUser=null){
		$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type:application/json'
			));
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		curl_setopt($ch, CURLOPT_USERPWD, $branchUser);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		$result=curl_exec($ch);
		curl_close($ch);
		return $result;
    }


    public function send_report_required_sms(){
      $getDate = date("Y-m-d"); //"2023-05-05";
      // $configArr = $this->Configuration_model->get_configuration();
      //echo $getDate;
      // $this->db->where('patient_required_expiry_date ==', date("Y-m-d",strtotime("-3 Months")).' 23:59:59');
      $this->db->where('patient_required_expiry_date =', $getDate);
      $result = $this->db->get('video')->result_array();
      // echo $this->db->last_query(); echo "<br>"; die;
      $db_error = $this->db->error();
      if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }

      if($result) {
          foreach($result as $key => $val) {
            $this->db->where('id', $val['patient_id']);
        		$getPatientData = $this->db->get('pre_registration')->row_array();

            $this->db->where('pre_booking', 'yes');
            $this->db->where('patient_report_required', 'required');
            $this->db->where('patient_required_expiry_date =', $getDate);
        		$getPatientUrl = $this->db->get('pre_registration')->row_array();

            $getId = $val['id'];
            $getExpiryDate = $val['patient_required_expiry_date'];
            $updateExpityDate = date("Y-m-d", strtotime($getExpiryDate. ' + 7 days'));
            $expiryDateExtended = $val['expiry_date_extended'];
            // echo $getId." exp date: ".$getExpiryDate." update exp date: ".$updateExpityDate." exp extended: ".$expiryDateExtended."<br>"; die;

            if($getExpiryDate == $getDate && $expiryDateExtended == 0) {
              $params = [
                'patient_report_required'     => 'required',
                'patient_required_expiry_date' => $updateExpityDate,
                'video_status' => 'inprogress',
                'expiry_date_extended' => 1,
              ];
              $this->db->where('id', $getId);
              $updateExpiryDateStatus = $this->db->update('video', $params);
              // echo $this->db->last_query(); //die;
              $db_error = $this->db->error();
              if (!empty($db_error['code'])) {
                echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
                exit;
              }
              //echo $updateExpiryDateStatus;
              if($updateExpiryDateStatus) {
                  $configArr = $this->Configuration_model->get_configuration();
                  // print_r($configArr); echo "config";
                  if($configArr['sms'] == 'on') {
                    // $shorturl = 'https://stagging.hiims.in';
                    // $date = '28-4-2023';
                    // $message ='Hi Harjinder Singh, You can start your online video consultation by clicking this link '.$shorturl.' at '.$date.'  . Team Shuddhi';
                    //
                    // $mobile = 7888604798; //$consultation->phone_no;
                    // $tempId=1007454622353904192;
                    // $sender = 'SHUDHI';
                    // $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);

                    $getPatientUrl = $getPatientUrl['patient_url'];
                    $getContactNumber = $getPatientData['contact_number'];
                    //$message="We haven't received your reports yet. Kindly upload them at the link $getPatientUrl provided by our team asked by the doctor. Kindly ignore if already uploaded. Thanks Team Hiims";
                    $message=" We haven’t received your reports yet. Kindly upload them here: $getPatientUrl as requested by doctor. Help: 9583995834 - Jeena Sikho HiiMS";
					$mobile = $getContactNumber;
                    $tempId=1777178653399484143;
                    $sender = 'HIIMSH';
                    $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
                    // $this->session->set_flashdata('success', "Success! Video link sent to $mobile successfully");
                  }

              }
            } else if($getExpiryDate == $getDate && $expiryDateExtended == 1) {
              $updateExpityDate = date("Y-m-d", strtotime($getExpiryDate. ' + 3 days'));
              $params = [
                'patient_report_required'     => 'required',
                'patient_required_expiry_date' => $updateExpityDate,
                'video_status' => 'inprogress',
                'expiry_date_extended' => 2,
                //'video_status' => 'close',
              ];
              $this->db->where('id', $getId);
              $updateExpiryDateStatus = $this->db->update('video', $params);
              // echo $this->db->last_query();
              $db_error = $this->db->error();
              if (!empty($db_error['code'])) {
                echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
                exit;
              }
              //echo $updateExpiryDateStatus;
              if($updateExpiryDateStatus) {
                  $configArr = $this->Configuration_model->get_configuration();
                  // print_r($configArr); echo "config";
                  if($configArr['sms'] == 'on') {
                    // $shorturl1 = 'https://stagging.hiims.in';
                    // $date1 = '28-4-2023';
                    // $message ='Hi Harjinder Singh, You can start your online video consultation by clicking this link '.$shorturl1.' at '.$date1.'  . Team Shuddhi';
                    //
                    // $mobile = 7888604798; //$consultation->phone_no;
                    // $tempId=1007454622353904192;
                    // $sender = 'SHUDHI';
                    // $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);

                    $getPatientUrl = $getPatientUrl['patient_url'];
                    $getContactNumber = $getPatientData['contact_number'];
                    $message="We haven't received your reports yet. Kindly upload them at the link $getPatientUrl provided by our team asked by the doctor otherwise your VOPD request will be closed soon. Thanks Team Hiims";
                    $mobile = $getContactNumber;
                    $tempId=1007096964658875781;
                    $sender = 'HIIMSH';
                    $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
                    // $this->session->set_flashdata('success', "Success! Video link sent to $mobile successfully");
                  }

              }
            } else if($getExpiryDate == $getDate && $expiryDateExtended == 2) {
              $params = [
                'patient_report_required'     => 'required',
                'video_status' => 'close',
              ];
              $this->db->where('id', $getId);
              $updateExpiryDateStatus = $this->db->update('video', $params);
              // echo $this->db->last_query();
              $db_error = $this->db->error();
              if (!empty($db_error['code'])) {
                echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
                exit;
              }
              //echo $updateExpiryDateStatus;
              if($updateExpiryDateStatus) {
                  $configArr = $this->Configuration_model->get_configuration();
                  // print_r($configArr); echo "config";
                  if($configArr['sms'] == 'on') {
                    // $shorturl1 = 'https://stagging.hiims.in';
                    // $date1 = '28-4-2023';
                    // $message ='Hi Harjinder Singh, You can start your online video consultation by clicking this link '.$shorturl1.' at '.$date1.'  . Team Shuddhi';
                    //
                    // $mobile = 7888604798; //$consultation->phone_no;
                    // $tempId=1007454622353904192;
                    // $sender = 'SHUDHI';
                    // $this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
                    $enquiryNo=7528975281;
                    $getContactNumber = $getPatientData['contact_number'];
                    $message="As we haven't received your reports on time your VOPD request has been closed. Please dial $enquiryNo to book your VOPD again. Thanks Team Hiims";
                    $mobile = $getContactNumber;
                    $tempId=1007939749846081310;
                    $sender = 'HIIMSH';
                    $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
                    // $this->session->set_flashdata('success', "Success! Video link sent to $mobile successfully");
                  }

              }
            }

          }
      }

    }
    
function shuddhiSankalpRemainder(){
        $this->load->library('sendsmslib');
	    $data = $this->Wallet_model->getPatientPackageRemind();
	    if( $data ){
	        foreach($data as $value){
				$expire = date('d-m-Y', strtotime($value->expire));
				if(strtotime($value->created_at) > strtotime('2025-07-01')){
					$remaning = $value->depositAmount - (($value->totalInvoice)?$value->totalInvoice:0) - (($value->refund_amount)?$value->refund_amount:0);
				}else{
					$remaning = $value->remaning_amount;
				}
	            $amount = (int)$remaning;
	            $this->sendRemainder(['amount' => $amount , 'expire' => $expire , 'sanklp_type' => $value->sanklp_type, 'to' => $value->contact_number ]);
            }   
	    }
	    
}

function sendRemainder($data){
    $contact = '9115509090';
    if( in_array($data['sanklp_type'], ['ipd', 'advance'])){
        $contact = '9583995834';
    }
    $curl = curl_init();
    $url = "https://api.smartping.ai/fe/api/v1/send";
    $queryParams = http_build_query([
        'username' => 'jenamtrpg.trans',
        'password' => '6t23r',
        'dltPrincipalEntityId' => '1001523970180458628'
    ]);
    curl_setopt_array($curl, [
        CURLOPT_URL => $url . '?' . $queryParams,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/x-www-form-urlencoded',
        ],
        CURLOPT_POSTFIELDS => http_build_query([
            'unicode' => 'true',
            'dltContentId' => '1707173502756342329',
            'from' => 'SHUDHI',
            'to' => $data['to'],
            'text' => "Namaskar Ji, your Shuddhi HIIMS wallet balance is Rs.{$data['amount']}. Valid until {$data['expire']}. For any assistance, please contact {$contact}. Om Aarogyam Astu! Team Shuddhi"
        ]),
    ]);
    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
}
	
	
 public function getbranchserviecs(){
	 //$this->Kansoft_api_model->cron_logs("Get All Services");
      //$allBranch=$this->Kansoft_api_model->get_active_branch();
  	  $data = ['Product'=>'Service'];
	  $method= "POST";
	  $url = WAREHOUSE_API_URL.'/product/GetAllProduct';
	  /* Init cURL resource */
    
	  $branch_id=156;
	  //$branch_user=trim($brnach['branch_user']);
      //$user_password=trim($brnach['user_password']);
      //$branchUser="$branch_user:$user_password";
	  $branchUser="Jeena.kota:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	  //echo "<pre>";
	  //print_r($products->data); die;
	  foreach($products->data as $product){
	    $service = $this->Kansoft_api_model->get_services_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($service);
	    if(empty($service)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $service = $this->Kansoft_api_model->add_branch_services($params);
		 }else{
			$params=array();
			if($service['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($service['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($service['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($service['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($service['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($service['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($service['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($service['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($service['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($service['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($service['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
			if($service['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($service['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
			//print_r($params); die;
            if(!empty($params)){
		    $service = $this->Kansoft_api_model->update_branch_services($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	 

	}
	
	// New crone added
  public function updateapibranchcurrentstock(){ 
    $allBranch=$this->Kansoft_api_model->get_crone_pending_branch(4);
    $data = ['productId'=>0];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetCurrentStock';
    /* Init cURL resource */
 foreach($allBranch as $brnach){
	 $branch_id=$brnach['id'];
	 $branch_user=trim($brnach['branch_user']);
     $user_password=trim($brnach['user_password']);
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_request($url,$method,$data,$branchUser);
	 $products=json_decode($result);
	  $branchMedicine = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	   foreach($products->data as $product){
	    //$medicineArr = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
	    $key = array_search($product->productId, array_column($branchMedicine, 'product_id'));
			if(is_numeric($key)){
			 $medicine=$branchMedicine[$key];
			}else{
			 $medicine='';
			}
			if(!empty($medicine)){
		    $params=array();
	    	if($medicine['price']!=$product->productPrice){
			 $params['price']=$product->productPrice;
			}
			if($medicine['remaining_quantity']!=$product->stockQuantity){
			 $params['quantity']=$product->stockQuantity;
			 $params['remaining_quantity']=$product->stockQuantity;
			}
		
			if(!empty($params)){
		      $this->Kansoft_api_model->update_branch_medicine($product->productId,$branch_id,$params);
			}
			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
			    $ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
			     $getBarcodeDetails = $this->Kansoft_api_model->get_medicine_barcode_list($product->productId,$branch_id);
				 if(!empty($getBarcodeDetails)){
				 foreach($getBarcodeDetails as $barcodeDetial){
				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                   if(!is_numeric($key)){
				     $barcode=$barcodeDetial['barcode'];	
					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
				     $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                    }					 
				   }
				 }
				 if(!empty($product->barcodeDetails)){
			     foreach($product->barcodeDetails as $barcodeDetial){
				   $getBarcode = $this->Kansoft_api_model->get_medicine_barcode($product->productId,$branch_id,$barcodeDetial->barcode);
				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode;
				    if($getBarcode['barcode']==''){
					 $barparams=array();
					 $barparams['branch_id']=$branch_id;
					 $barparams['product_id']=$product->productId;
					 $barparams['barcode']=$barcodeDetial->barcode;
					 $barcode = $this->Kansoft_api_model->add_medicine_barcode($barparams);
				    }else{
					  if($getBarcode['status']=='inactive'){
					     $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0'); 
                        $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcodeDetial->barcode,$params);
					  }
					}
			      }
				 }
			  }
			}
	     }
	     $this->Kansoft_api_model->update_branch_crone_status($branch_id);
	     //$this->Kansoft_api_model->cron_logs("Update Current Stock of branch $branch_id");
	  }

	}
	
  public function updateapibranchproduct(){ 
    $allBranch=$this->Kansoft_api_model->get_crone_pending_branch(10);
  	$data = ['Product'=>'product'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';
    /* Init cURL resource */
     foreach($allBranch as $brnach){
      $branch_id=$brnach['id'];
      $branch_user=trim($brnach['branch_user']);
      $user_password=trim($brnach['user_password']);
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	  $branchMedicine = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	  foreach($products->data as $product){
	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
	    $key = array_search($product->producT_ID, array_column($branchMedicine, 'product_id'));
		if(is_numeric($key)){
		   $medicine=$branchMedicine[$key];
		}else{
		   $medicine='';
		}
	    if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			//'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $result = $this->Kansoft_api_model->add_branch_medicine($params);
		 }else{
			$params=array();
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			// if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			//  $params['barcode_applicable']=$product->barcode_Applicable;
			// }
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($medicine['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($medicine['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
		    if(!empty($params)){
		     $result = $this->Kansoft_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	   $this->Kansoft_api_model->update_branch_crone_status($branch_id);
	   $this->Kansoft_api_model->cron_logs("Update Product of branch $branch_id");
	 }

	}
	
 public function updateapibranchserviecs(){ 
    $allBranch=$this->Kansoft_api_model->get_crone_pending_branch(15);
  	$data = ['Product'=>'Service'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';
	/* Init cURL resource */
     foreach($allBranch as $brnach){
	  $branch_id=$brnach['id'];
	  $branch_user=trim($brnach['branch_user']);
      $user_password=trim($brnach['user_password']);
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
	  $products=json_decode($result);
	  //echo "<pre>";
	  //print_r($products->data); die;
	  $branchServices = $this->Kansoft_api_model->get_services_by_branch_id($branch_id);
	  foreach($products->data as $product){
	    //$service = $this->Kansoft_api_model->get_services_by_branch_productid($product->producT_ID,$branch_id);
		$key = array_search($product->producT_ID, array_column($branchServices, 'product_id'));
		if(is_numeric($key)){
		   $service=$branchServices[$key];
		}else{
		   $service='';
		}
	    if(empty($service)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );
		   $result = $this->Kansoft_api_model->add_branch_services($params);
		 }else{
			$params=array();
			if($service['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($service['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}
			if($service['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($service['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($service['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($service['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($service['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($service['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($service['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($service['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($service['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
			if($service['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}
			if($service['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
			//print_r($params); die;
            if(!empty($params)){
		     $result = $this->Kansoft_api_model->update_branch_services($product->producT_ID,$branch_id,$params);
			}
		 }

	   }
	   $this->Kansoft_api_model->update_branch_crone_status($branch_id);
       //$this->Kansoft_api_model->cron_logs("Update Service of branch $branch_id");
	 }
	 
	}
	
	public function updateapiallbranchstatus(){
	    $updateArray=array('crone'=>'no');
	    $this->db->where('id!=',229);
	    $this->db->update('branch',$updateArray); 
	    $this->Kansoft_api_model->cron_logs("branch Crone reset");
	}
	
	function manualsalepunch(){ 
    //$this->Kansoft_api_model->cron_logs("Manual Sale Punch");
  	$getOrder=$this->Import_model->get_manual_orders();
	//echo "<pre>";
	//print_r($getOrder); die;
	foreach($getOrder as $order){
		$getOrderProducts=$this->Import_model->get_manual_order_products($order['id']);
		//echo "<pre>";
		//print_r($getOrderProducts); die;
		  $orderId=$order['id'];
		  $resaleId=$order['id'];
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
			"SALE_ID" => $resaleId,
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
			$orderType=$order['order_type'];
			$orderScheme=array("schemE_ID" => 598, "quantity" => $quantity, "price" => $finalPrice);
			$getRetail = $this->Import_model->pushcustomerorder_manual($branchId,$orderType,$pushOrder);
			//print_r($getRetail); die;
			$pushOrderData=json_encode($pushOrder);
			$pushorderScheme=json_encode($orderScheme);
			if($getRetail->status==1){
			  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
			 $retailOrderStatus=array('quantity'=>$quantity,'discount'=>$discount,'order_price'=>$finalPrice,'order_scheme'=>$pushorderScheme,'payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status,'crone'=>'yes');
			 $this->Import_model->update_manual_retail_order_status($orderId,$retailOrderStatus);
			}else{
			 $retailOrderStatus=array('quantity'=>$quantity,'discount'=>$discount,'order_price'=>$finalPrice,'order_scheme'=>$pushorderScheme,'payload_data'=>$pushOrderData,'reponse_message'=>'Failed','status'=>0,'delivery_status'=>'pending','crone'=>'yes');
			 $this->Import_model->update_manual_retail_order_status($orderId,$retailOrderStatus);
			}
			print_r($retailOrderStatus);

		}
	}
	
	
		function getCrmMasterProduct(){ 
		 $this->Kansoft_api_model->cron_logs("crm master product");
	     $data = '';
	     $method= "GET";
	      $url = WAREHOUSE_API_URL.'/Product/GetCRMProductMaster';
        /* Init cURL resource */
    	  $branchUser="API.AUTHENTICATION:123456";
    	  $result=$this->kansoft_request($url,$method,$data,$branchUser);
    	  $crmProducts=json_decode($result);
    	  //echo "<pre>";
    	  //print_r($crmProducts);
    	  //die;
        foreach($crmProducts as $crmproduct){ 
	  	$products = $this->Warehouse_model->get_crm_master_product(trim($crmproduct->product_Id));
		$product = $products[0];
	    if(empty($product)){
		    $params = array(
			'name' => trim($crmproduct->modelName),
			'product_id' => trim($crmproduct->product_Id),
			'brand' => trim($crmproduct->brand),
			'category' => trim($crmproduct->category),
			'accounting_sku' => $crmproduct->accountingSKU,
			'cost' => trim($crmproduct->cost),
			'model_number' => $crmproduct->modelNumber,
			'product_tax_code' => $crmproduct->productTaxCode,
			'sku' => trim($crmproduct->sku),
			'tax_rule_name' => (int)trim($crmproduct->taxRuleName),
			'weight' => $crmproduct->weight ?? 0,
			'item_type' => $crmproduct->itemType ?? 0,
			'description' => $crmproduct->description,
			'material_type' => $crmproduct->materialType,
			'is_active' => trim($crmproduct->iS_ACTIVE),
		   );
		   //print_r($params); die;
		   $result = $this->Warehouse_model->add_crm_product($params);
		 }else{ 
			$params=array();
			if($product['name']!=$crmproduct->modelName){
			 $params['name']=$crmproduct->modelName;
			}
            if($product['brand']!=$crmproduct->brand){
			 $params['brand']=$crmproduct->brand;
			}
			if($product['category']!=$crmproduct->category){
			 $params['category']=$crmproduct->category;
			}
			if($product['accounting_sku']!=$crmproduct->accountingSKU){
			 $params['accounting_sku']=$crmproduct->accountingSKU;
			}
			if($product['cost']!=$crmproduct->cost){
			 $params['cost']=$crmproduct->cost;
			}
			if($product['model_number']!=$crmproduct->modelNumber){
			 $params['model_number']=$crmproduct->modelNumber;
			}
			if($product['product_tax_code']!=$crmproduct->productTaxCode){
			 $params['product_tax_code']=$crmproduct->productTaxCode;
			}
			if($product['tax_rule_name']!=$crmproduct->taxRuleName){
			 $params['tax_rule_name']=$crmproduct->taxRuleName;
			}
			if($product['weight']!=$crmproduct->weight){
			 $params['weight']=$crmproduct->weight;
			}
			if($product['item_type']!=$crmproduct->itemType){
			 $params['item_type']=$crmproduct->itemType;
			}
			if($product['item_type']!=$crmproduct->itemType){
			 $params['item_type']=$crmproduct->itemType;
			}
			if($product['description']!=$crmproduct->description){
			 $params['description']=$crmproduct->description;
			}
			if($product['is_active']!=$crmproduct->iS_ACTIVE){
			 $params['is_active']=$crmproduct->iS_ACTIVE;
			}
			//print_r($params); die('update');
              if(!empty($params)){
		       $result = $this->Warehouse_model->update_crm_product($crmproduct->sku,$params);
			  }
		   }
		 
	     } 
     }
     
     function crmProductInventory(){ 
	     $data = '';
	     $method= "GET";
		   $url = WAREHOUSE_API_URL.'/product/GetCRMInventory';
		  /*Init cURL resource */
    	  $apiUser=base64_encode("API.AUTHENTICATION:123456");
		  
		  //$apiUser="wh.zrk:123456";
    	  $result=$this->Warehouse_api_model->warehosue_push_request($url,$method,$data,$apiUser);
		  $productInventory=json_decode($result);
		  $hiimsInventory = $this->Warehouse_model->get_crm_product_inventory();
    	 //print_r($hiimsInventory); die;
         foreach($productInventory as $inventory){
          $criteria = ['sku' => trim($inventory->sku), 'warehouse_id' => $inventory->warehouse_ID];     
          $resultsExist = array_filter($hiimsInventory, function ($srInventory) use ($criteria) {
            return count(array_intersect_assoc($criteria, $srInventory)) == count($criteria);
          });
         if(empty($resultsExist)){
             $params = array(
			'sku' => trim($inventory->sku),
			'quantity' => $inventory->quantity,
			'warehouse_id ' => $inventory->warehouse_ID
		   );
		    $result = $this->Warehouse_model->add_crm_product_inventory($params);
	     }else{
	         $resultsArray=array_values($resultsExist);
	         if($inventory->quantity!=$resultsArray[0]['quantity']){
	       	  $updParams=array('quantity'=>$inventory->quantity);
	       	  $result = $this->Warehouse_model->update_crm_product_inventory(trim($inventory->sku),$inventory->warehouse_ID,$updParams);
	       	  }
			  //if(!empty($updParams)){
		      //$result = $this->Warehouse_model->update_crm_product_inventory(trim($inventory->sku),$inventory->warehouse_ID,$updParams);
		      //}
			}
	    }
	   
     }
     
     function createEasyEcomMasterProduct(){
         $this->Kansoft_api_model->cron_logs("Create EasyEcom Master Product");
          $method= "POST";
          $tokenUrl=EASYECOM_BASE_URL.'/access/token';
          $prodUrl=EASYECOM_BASE_URL.'/Products/CreateMasterProduct';
          $data=array("email"=>"mayank.naithani@jeenasikho.com","password"=>"Mayank@2024","location_key"=>"ht32410080784");
          $tokenResult = $this->Warehouse_model->easyecom_get_token($tokenUrl,$method,$data);
          $tokenData=json_decode($tokenResult);
          $token=$tokenData->data->token->jwt_token;
          if(!empty($token)){
          $masterProducts=$this->Warehouse_model->get_all_crm_master_products();
          foreach($masterProducts as $product){
              if(empty($product['easyecom_product_id'])){
              $params=array(
                "AccountingSKU"=>$product['accounting_sku'],
                "AccountingUnit"=> "",
                "Brand"=> $product['brand'],
                "Category"=> $product['category'],
                "Color" => "", 
                "Cost" => $product['cost'],
                "shelf_life" => '',
                "Description" => "",
                "EANUPC" => "", 
                "Height" => "0",
                "Length" => "0",
                "ModelName" => $product['name'],
                "ModelNumber" => $product['model_number'], 
                "Mrp" => $product['cost'],
                "ProductTaxCode" => $product['product_tax_code'],
                "Size" => "",
                "Sku" => $product['sku'], 
                "TaxRate" => $product['tax_rule_name'],
                "ImageURL" => "",
                "Weight" => $product['weight'],
                "Width" => "",
                "itemType" => "",
                "materialType" => $product['material_type'],
                "customFields" => [
                                 "ProductId" => $product['product_id'], 
                              ] 
                 );
                 //print_r($params);
                 //die;
               $apiResponse=$this->Warehouse_model->easyecom_api_request($prodUrl,$method,$params,$token);
               $result=json_decode($apiResponse); 
               //print_r($result);
                if($result->code==200){
                  $easyecomProductID=$result->data->product_id;
                  $apiResponse=$this->Warehouse_model->update_crm_master_products($product['id'],$easyecomProductID); 
                }
              }else{
                 $updUrl=EASYECOM_BASE_URL."/Products/UpdateMasterProduct"; 
                 $updParams=array(
                          "productId"=> $product['easyecom_product_id'],
                          "Color" => "",
                          "Cost" => $product['cost'],
                          "ModelName" => $product['name'],
                          "TaxRate" =>$product['tax_rule_name'],
                          "shelf_life" => "",
                          "Mrp" => $product['cost']
                          );
               $updResponse=$this->Warehouse_model->easyecom_api_request($updUrl,$method,$updParams,$token);
               $updResult=json_decode($updResponse); 
               //print_r($updResult);
              }
               
              
           }
         
        }else{ echo "No Toaken Found"; }
         
     }
     
    // public function phototoaws(){
    //    $this->db->where('is_aws','no');
	//    $this->db->limit(50);
    //    $getPhoto = $this->db->get('patient_photo')->result_array();
    //    //print_r($getPhoto);
    //    //die;
    //    if($getPhoto){
    //      $awsFolder='hiims/patient_photo/'; 
    //      foreach($getPhoto as $photo){
    //       $file = './public/patientPhoto/' . $photo['photo'];    
    //       $uploadedFilePath='https://admin.hiims.in/public/patientPhoto/'.$photo['photo'];
    //       $response=$this->s3buckets->uploadUrlS3Buckets($uploadedFilePath,$awsFolder);
    //        if($response->success==1){
    //          $params = array('is_aws'=>'yes');
    //     	 $this->db->where('id',$photo['id']);
    //          $status = $this->db->update('patient_photo',$params);
    //     	 unlink($file);
    //     	 echo "Success";
    //         }
    //       }
    //     }
    //  }

	public function phototoaws()
	{
		// Configure each table separately
		$config = [

			'patient_photo' => [
				'table'       => 'patient_photo',
				'primary_key' => 'id',
				'file_column' => 'photo',
				'local_path'  => FCPATH . 'public/patientPhoto/',
				'aws_folder'  => 'hiims/patient_photo/',
			],

			'expense_documents' => [
				'table'       => 'expense_documents',
				'primary_key' => 'id',
				'file_column' => 'file_name',
				'local_path'  => FCPATH . 'public/uploads/expense/',
				'aws_folder'  => 'hiims/expense/',
			],

			'daily_cash_deposit' => [
				'table'       => 'daily_cash_deposit',
				'primary_key' => 'id',
				'file_column' => 'deposit_slip',
				'local_path'  => FCPATH . 'public/uploads/images/daily_cash/',
				'aws_folder'  => 'hiims/images/daily_cash/',
			],

		];

		$summary = [];

		foreach ($config as $key => $settings) {

			$table       = $settings['table'];
			$primaryKey  = $settings['primary_key'];
			$fileColumn  = $settings['file_column'];
			$localPath   = $settings['local_path'];
			$awsFolder   = $settings['aws_folder'];

			$summary[$key] = [
				'success' => 0,
				'failed'  => 0,
				'missing' => 0,
			];

			// Fetch pending records
			$records = $this->db
				->where('is_aws', 'no')
				->where($fileColumn . ' IS NOT NULL', null, false)
				->where($fileColumn . ' !=', '')
				->order_by($primaryKey, 'ASC')
				->limit(20)
				->get($table)
				->result_array();

			if (empty($records)) {
				continue;
			}

			foreach ($records as $record) {

				$fileName = basename($record[$fileColumn]);

				$filePath = $localPath . $fileName;

				// Check local file exists
				if (!is_file($filePath)) {
					$summary[$key]['missing']++;
					continue;
				}

				try {

					// Generate public URL from local path
					$relativePath = ltrim(str_replace(FCPATH, '', $filePath), '/\\');

					$uploadedFilePath = base_url(str_replace('\\', '/', $relativePath));

					// Upload using existing function
					$response = $this->s3buckets->uploadUrlS3Buckets(
						$uploadedFilePath,
						$awsFolder
					);

					if (is_object($response) && isset($response->success) && (int) $response->success === 1) {

						$this->db
							->where($primaryKey, $record[$primaryKey])
							->where('is_aws', 'no')
							->update($table, ['is_aws' => 'yes']);

						if ($this->db->affected_rows() === 1) {

							// Delete local file after successful DB update
							if (is_file($filePath)) {
								unlink($filePath);
							}

							$summary[$key]['success']++;

						} else {
							$summary[$key]['failed']++;
						}

					} else {
						$summary[$key]['failed']++;
					}

				} catch (Exception $e) {

					$summary[$key]['failed']++;

					log_message(
						'error',
						'AWS migration exception: ' . $table .
						' ID: ' . $record[$primaryKey] .
						' Error: ' . $e->getMessage()
					);
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($summary);
	}
     
      public function pushqueueorder(){ 
        return true;  
        $queueOrder=$this->Order_model->get_all_queue_order();
		$data = "";
		$method= "POST";
		$url = WAREHOUSE_API_URL.'/orders/PushRetailOrder';
		/* Init cURL resource */
		foreach($queueOrder as $order){
		   $orderId=$order['id'];
		   $branchData=$this->Branch_model->get_branch($order['branch_id']);
		   $branch_user=trim($branchData['branch_user']);
		   $user_password=trim($branchData['user_password']);
		   $branchUser="$branch_user:$user_password";
       		 $pushOrder=json_decode($order['payload_data']);
       		 $getRetail=$this->kansoft_request($url,$method,$pushOrder,$branchUser);
			 $retailStatus=json_decode($getRetail);
	         if($retailStatus->status==1){
				$retailOrderStatus=array('reponse_message'=>$retailStatus->message,'response_id'=>$retailStatus->data->id,'status'=>$retailStatus->status,'delivery_status'=>'delivered');
				$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
			  }else{
				$retailOrderStatus=array('reponse_message'=>$retailStatus->message,'status'=>0,'delivery_status'=>'pending');
				$this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
			 }
		
		 }
	    sleep(5);

     }

	 public function deactivate_old_patient_entries() {
        $six_months_ago = date('Y-m-d H:i:s', strtotime('-6 months'));
        $limit = 500;
        $offset = 0;
        $totalUpdated = 0;
		
        do {
            // Fetch chunk
            $query = $this->db
                ->select('id, profile_pic')
                ->from('patient_entry')
                ->where('created_at <=', $six_months_ago)
                ->where('status', 'active')
                ->limit($limit, $offset)
                ->get();

            $entries = $query->result();
           
			if (empty($entries)) {
                break;
            }

            $ids = [];

            foreach ($entries as $entry) {
                $ids[] = $entry->id;

                // Unlink image if exists
                if (!empty($entry->profile_pic)) {
                    $imagePath = FCPATH . 'public/entry/' . $entry->profile_pic;
                    if (file_exists($imagePath)) {
                        @unlink($imagePath); // suppress error if not needed
                    }
                }
            }

            // Update status
            if (!empty($ids)) {
                $this->db->where_in('id', $ids);
                $this->db->update('patient_entry', ['status' => 'inactive']);
            }

            $totalUpdated += count($ids);
            $offset += $limit;

        } while (count($entries) === $limit);

        echo "Deactivated $totalUpdated entries and deleted profile pictures.";
    }
    
   function ncrTherapyAutoComplete(){
		$this->Kansoft_api_model->cron_logs("NCR therapy auto complete.");
		try{
			$rows = $this->db->where_in('user_id', [64])->get('user_branch_access')->result();
			$branchIds = [];
			if(!$rows){
				log_message('info', "ncrTherapyAutoComplete Services or therapy not exist on ". date('Y-m-d'). ".");
				exit();
			}
			foreach($rows as $key => $value){
				$explode = explode(',', $value->branch_ids);
				$branchIds = array_merge($branchIds, $explode);
			}
			$branchIds = array_unique($branchIds);
			$therapy = $this->db->where_in('branch_id', $branchIds)
					->where(['created_at >=' => date('Y-m-d 00:00:00'),
								'created_at <=' => date('Y-m-d 23:59:59') ])
					->where(['status' => 'pending'])
					->update('patient_therapy', [
						'status' => 'completed',
						'therapy_date' => date('Y-m-d'),
						'therapist_remark' => 'Auto Complete'
					]);
			$services = $this->db->where_in('branch_id', $branchIds)
					->where(['created_at >=' => date('Y-m-d 00:00:00'),
							'created_at <=' => date('Y-m-d 23:59:59') ])
					->where(['status' => 'pending'])
					->update('patient_services', [
						'status' => 'completed',
						'service_date' => date('Y-m-d'),
						'therapist_remark' => 'Auto Complete'
					]);
			log_message('info', "ncrTherapyAutoComplete executed successfully on ". date('Y-m-d'). ".");
		}catch(Exception $e){
			log_message('info', "ncrTherapyAutoComplete Error ". $e->getMessage(). "on ". date('Y-m-d'). ".");
		}
		
	}

	function therapy_feedback(){
		$getPatient=$this->Services_model->getTodayTherapyPatientId();
		//$getPatient[] = ['patient_id' => 108489, 'contact_number' => 6230278595 ,'branch_name' => 'Banglore'];
		if(!empty($getPatient)){
			$sender = 'SHUDHI';
			$tempId=1777179267186679219;
			$srNo = array_key_last($getPatient);
			$metaDetails = [];
			foreach($getPatient as $patient){
				$PTID=base64_encode($patient['patient_id']);
				$today=base64_encode(date("Y-m-d"));
				$feedbackLink=FRONT_WEB_URL.'/feedback/therapy_feedback/'.$PTID.'?date='.$today;
				$branchName=$patient['branch_name'];
				$mobile = $patient['contact_number'];
                //sms code start
				$shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
				$message="Hi, hope you're feeling better after therapy. Kindly share your feedback: $shortLink. Help: 9583995834 - Jeena Sikho HiiMS";
				$mobile = $patient['contact_number'];
				//$mobile =8528130680;
				//$tempId=1777179267186679219;
				$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
                //whatsapp code start
				$feedbackLinkSms   = $feedbackLink."&channel=1";
				$shortLinkWhatsapp = $this->shorturl->generateShortUrl($feedbackLinkSms,$sender);
				$response = Wp_CampaginMessage::sendMessage([ 
					'campaignType' => 'feedback',   
					'campaignName' => 'post_therapy_feedback', 
					'destination' => trim($mobile), 
					'templateParams' =>  [$shortLinkWhatsapp, 9583995834]  
				]);
				$metaDetails[] = [
					'mobile_number'=>$mobile,
					'wp_response'=> $response,
				];

			 $feedbackParams=array('uhid'=>$patient['uhid'],'phone'=>$mobile,'template_id'=>$tempId,'sms_type'=>'therapy_feedback');
			 $this->Kansoft_api_model->feedback_sms_logs($feedbackParams);

			}
			// if($metaDetails){
			// 	$metaInsert = [
			// 		'post_id' => 111111,
			// 		'meta_key' => 'therapy_feedback',
			// 		'meta_value' => json_encode($metaDetails)
			// 	];
			// 	$this->db->insert('meta',$metaInsert);
			// }
	    }
	}

	function opd_feedback(){
	    $getPatient=$this->Appointment_model->get_today_appointment_list();
		if(!empty($getPatient)){
		 $this->Kansoft_api_model->cron_logs("Get opd feedback");
		 $sender = 'SHUDHI';
		 //$tempId=1777178653438879385;
		 $tempId=1777179267178300273;
		 //$tempIdHIN=1707175731850129237;
         foreach($getPatient as $patient){
		    $PTID=base64_encode($patient['id']);
		    $today=base64_encode(date("Y-m-d"));
		    $feedbackLink = FRONT_WEB_URL.'/feedback/opd_feedback/'.$PTID;
			$shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
			$branchName=$patient['branch_name'];
		    $message="Hi, thank you for consulting with us. Kindly share your feedback: $shortLink For help: 9583995834 Jeena Sikho HiiMS";
			//$message="Hope your OPD visit at $branchName was helpful. Please share your valuable feedback : $shortLink For help: 9583995834 - Jeena Sikho HiiMS";
			$mobile = $patient['contact_number'];
			//$mobile =8427619381;
			$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
			//Hindi SMS
            //$messageHIN="नमस्ते! उम्मीद है कि आपकी $branchName में OPD विज़िट अच्छी रही। कृपया अपना फीडबैक दें: $shortLink धन्यवाद, Kirti HiiMS (Jeena Sikho)";
            //$this->sendsmslib->sendSmsHiims($mobile, $messageHIN, $tempIdHIN, $sender);
			//whats app message
	
			$feedbackLinkSms = $feedbackLink."?channel=1";
			$shortLinkWhatsapp =$this->shorturl->generateShortUrl($feedbackLinkSms,$sender);
			$response = Wp_CampaginMessage::sendMessage([   
				'campaignType' => 'feedback', 
				'campaignName' => 'post_opd_feedback1', 
				'destination' => trim($mobile), 
				'templateParams' =>  [$shortLinkWhatsapp,9583995834]  
			]);
			//$orderParams=array('post_id'=>$mobile,'meta_key'=>'opd_feedback','meta_value'=>$shortLinkWhatsapp); 
			// $this->db->insert('meta',$orderParams);
			$feedbackParams=array('uhid'=>$patient['uhid'],'phone'=>$mobile,'template_id'=>$tempId,'sms_type'=>'opd_feedback');
			$this->Kansoft_api_model->feedback_sms_logs($feedbackParams);
			//sleep(1);
		 }
	   }
	}
    
	function ipd_feedback(){
    $getPatient=$this->Services_model->getIPDPatientFeedbackList();
        if(!empty($getPatient)){
            $sender = 'SHUDHI';
            $tempId=1777179267203812607;
            foreach($getPatient as $patient){
                $PTID=base64_encode($patient['id']);
                $feedbackLink = FRONT_WEB_URL.'/feedback/ipd_feedback/'.$PTID;
                $shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
                echo $message="Hi, your and your attendant's comfort matters to us. Share feedback: $shortLink. Help: 9583995834 - Jeena Sikho HiiMS";
                $mobile = $patient['contact_number'];
                //$mobile =8528130680;
                $response=$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
			//whatsapp message
			  $feedbackLinkSms = $feedbackLink."?channel=1";
			  $shortLinkWhatsapp =$this->shorturl->generateShortUrl($feedbackLinkSms,$sender);
			  $response = Wp_CampaginMessage::sendMessage([   
				'campaignType' => 'feedback', 
				'campaignName' => 'during_stay_feedback', 
				'destination' => trim($mobile), 
				'templateParams' =>  [$shortLinkWhatsapp,9583995834]  
			  ]);

			 $feedbackParams=array('uhid'=>$patient['uhid'],'phone'=>$mobile,'template_id'=>$tempId,'sms_type'=>'ipd_feedback');
			 $this->Kansoft_api_model->feedback_sms_logs($feedbackParams);
          
            }
            
    
        }
    }

	function draftBilling(){
		$this->Kansoft_api_model->cron_logs("draftBilling ");
		try{

			$startDate = date('Y-m-01 00:00:00');
			$endDate   = date('Y-m-t 23:59:59');
			$services =  $this->db->select('patient_services.*,  
												patient_wallet.id AS wallet_id,
												patient_wallet.remaning_amount AS remaning_amount,
												patient_wallet.package_id AS package_id,
												patient_wallet_package.type AS package_name,
												patient_discount.discount_fixed,
												patient_discount.discount_percentage
											'
							)
							->join('patient_wallet', 'patient_wallet.patient_id = patient_services.uhid AND patient_wallet.status = 1 AND patient_wallet.package_id = 20')
							->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'left')
							->join('patient_discount', 'patient_discount.patient_id = patient_services.patient_id AND patient_discount.status = "approved" AND patient_discount.discount_type = "service" AND patient_discount.invoice_id IS NULL ', 'left')
							->group_start()
								->where('patient_services.created_at >=', $startDate)
								->where('patient_services.created_at <=', $endDate)
							->group_end()
							->where('patient_services.invoice_id IS NULL', NULL, false)
							->where('patient_services.patient_type !=', 'opd')
							->where('patient_services.status', 'completed')
							->group_by('patient_services.id')
							->get('patient_services')->result();
	
			$orderDetails = [];
			if ($services) {
				foreach ($services as  $value) {
					$key = $value->patient_id;
					if (!isset($orderDetails[$key])) {
						$orderDetails[$key] = [
							'branch_id'            => $value->branch_id,
							'patient_id'           => $value->patient_id,
							'patient_uhid'         => $value->uhid,
							'doctor_id'            => $value->doctor_id,
							'patient_type'         => $value->patient_type,
							'added_by'             => $value->added_by,
							'group_id'             => $value->group_id,
							'qty'                  => 0,
							'order_price'          => 0,
							'advance_amount'       => 0,
							'recieved_amount'      => 0,
							'discount'             => 0,
							'walletOpeningBalance' => $value->remaning_amount,
							'walletClosingBalance' => 0,
							'outstanding'          => 0,
							'order_details'        => null
						];
					}
					
					$orderDetails[$key]['qty']++;
					$orderPrice[$key] += $value->service_price;
	
					$discount = $value->discount_fixed ?: ($orderPrice[$key] * $value->discount_percentage / 100);
	
					$orderDetails[$key]['discount'] = $discount;
					$orderDetails[$key]['order_price'] = $orderDetails[$key]['advance_amount'] = $orderDetails[$key]['recieved_amount'] = $orderPrice[$key] - $discount;
					$orderDetails[$key]['walletClosingBalance'] = ($orderPrice[$key] > $value->remaning_amount)? 0
						: $value->remaning_amount - ($orderPrice[$key] - $orderDetails[$key]['discount']);
					$orderDetails[$key]['outstanding'] = ($orderPrice[$key] > $value->remaning_amount)
						? $orderPrice[$key] - $value->remaning_amount
						: 0;
					$jsonDetails[$key][] = [
						'id' 		    => $value->id,
						'service_id'   => $value->service_id,
						'product_id'   => $value->product_id,
						'service_name'  => $value->service_name,
						'service_price' => $value->service_price,
						'prodcode'      => $value->prodcode,
						'hsn_code'      => $value->hsn_code,
						'service_category'    => $value->service_category,
						'service_subcategory' => $value->service_subcategory
					];	
					$orderDetails[$key]['order_details'] = json_encode($jsonDetails[$key]);
				}
				$this->db->insert_batch('draft_billing', $orderDetails);
			}
		}catch(Exception $e){
			customLogFile($e->getMessage());
		}
	}

	function autoPServiceDbBackup(){
	  $date = date('Y-m-d', strtotime('-6 months'));
      //$date = '2025-03-31';
      $sql = "INSERT INTO patient_services_bk
        SELECT s.*
        FROM patient_services s
        WHERE s.created_at < " . $this->db->escape($date) . "
          AND NOT EXISTS (
                SELECT 1
                FROM patient_services_bk b
                WHERE b.id = s.id
          )";
     $result=$this->db->query($sql);
     if($result){
        $sqlDelete = "DELETE FROM patient_services
              WHERE created_at < " . $this->db->escape($date) . "
                AND id IN (SELECT id FROM patient_services_bk)";
        $this->db->query($sqlDelete);
      }
   }
  
  function autoPMedicineDbBackup(){
     $date = date('Y-m-d', strtotime('-6 months'));
     $medsql = "INSERT INTO patient_medicine_bk
        SELECT s.*
        FROM patient_medicine s
        WHERE s.created_at < " . $this->db->escape($date) . "
          AND NOT EXISTS (
                SELECT 1
                FROM patient_medicine_bk b
                WHERE b.id = s.id
          )";
     $medresult=$this->db->query($medsql);
     if($medresult){
        $sqlDelete = "DELETE FROM patient_medicine
              WHERE created_at < " . $this->db->escape($date) . "
                AND id IN (SELECT id FROM patient_medicine_bk)";
        $this->db->query($sqlDelete);
     }
  }

  function therapy_feedback2(){
		$getPatient=$this->Services_model->getTodayTherapyPatientId();
		//pre($getPatient);
		//die;
		if(!empty($getPatient)){
		 $sender = 'SHUDHI';
		 $tempId=1707175575046571808;
		 $tempIdHIN=1707175731862478428;
		 $srNo = array_key_last($getPatient);
		 foreach($getPatient as $patient){
			$PTID=base64_encode($patient['id']);
		    $today=base64_encode(date("Y-m-d"));
		    $feedbackLink = FRONT_WEB_URL.'/feedback/opd_feedback/'.$PTID;
		    $feedbackLinkSms = $feedbackLink."?channel=1";
		   //$patient['shorturl']='https://j1i.in/SHUDHI/9W9p';	
		   $patient['shorturl'] = $this->shorturl->generateShortUrl($feedbackLinkSms,$sender);
			pre($patient);
		 }
	   }
	}


	public function warehosue_push_request($url=null,$method=null,$data=null,$branchUser=null){
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
		curl_setopt($ch, CURLOPT_TIMEOUT, 300);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type:application/json'
			));
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		curl_setopt($ch, CURLOPT_USERPWD, $branchUser);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json',
			'Authorization: Basic '.$branchUser
		));

		$result=curl_exec ($ch);

		curl_close($ch);
		return $result;
	}
      
    public function getallhospiatlproduct_warehouse(){
    	//$this->Kansoft_api_model->cron_logs("Get All Hospital Product");
        $allBranch=$this->Warehouse_api_model->get_active_hospital_branch();
      	$data = ['Product'=>'product'];
    	$method= "POST";
    	$url = WAREHOUSE_URL.'/api/product/GetAllProduct';
    
        /* Init cURL resource */
         foreach($allBranch as $brnach){
    	  $branch_id=$brnach['id'];
    	  $branch_user=trim($brnach['branch_user']);
          $user_password=trim($brnach['user_password']);
          $branchUser = base64_encode("$branch_user:$user_password");
    	  //$branchUser="BRANCH.DERABASSI:123456";
    	  $result=$this->warehosue_push_request($url,$method,$data,$branchUser);
    	  $products=json_decode($result);
    	  //echo "<pre>";
    	  //print_r($products->data); die;
    	  foreach($products->data as $product){
    	    $medicine = $this->Warehouse_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
    		//print_r($medicine); die;
    	    if(empty($medicine)){
    		    $params = array(
    			'branch_id' => $branch_id,
    			'product_id' => $product->producT_ID,
    			'name' => $product->producT_NAME,
    			'prodcode' => $product->shorT_NAME,
    			'price' => $product->producT_PRICE,
    			'barcode_applicable' => $product->barcode_Applicable,
    			'hsn_code' => $product->hsnCode,
    			'category' => $product->category,
    			'sub_category' => $product->subCategory,
    			'gst_rate' => $product->i_TAX,
    			's_tax' => $product->s_TAX,
    			'c_tax' => $product->c_TAX,
    			'cess_tax' => $product->cesS_TAX,
    			'is_active' => $product->iS_ACTIVE,
    			'is_product_mapped' => $product->isProductMapped
    		   );
    		   $medicine = $this->Warehouse_api_model->add_branch_medicine($params);
    		 }else{
    			$params=array();
    			if($medicine['name']!=$product->producT_NAME){
    			 $params['name']=$product->producT_NAME;
    			}
                if($medicine['prodcode']!=$product->shorT_NAME){
    			 $params['prodcode']=$product->shorT_NAME;
    			}
    			if($medicine['price']!=$product->producT_PRICE){
    			 $params['price']=$product->producT_PRICE;
    			}
    			if($medicine['barcode_applicable']!=$product->barcode_Applicable){
    			 $params['barcode_applicable']=$product->barcode_Applicable;
    			}
    			if($medicine['hsn_code']!=$product->hsnCode){
    			 $params['hsn_code']=$product->hsnCode;
    			}
    			if($medicine['category']!=$product->category){
    			 $params['category']=$product->category;
    			}
    			if($medicine['sub_category']!=$product->subCategory){
    			 $params['sub_category']=$product->subCategory;
    			}
    			if($medicine['gst_rate']!=$product->i_TAX){
    			 $params['gst_rate']=$product->i_TAX;
    			}
    			if($medicine['s_tax']!=$product->s_TAX){
    			 $params['s_tax']=$product->s_TAX;
    			}
    			if($medicine['c_tax']!=$product->c_TAX){
    			 $params['c_tax']=$product->c_TAX;
    			}
    			if($medicine['cess_tax']!=$product->cesS_TAX){
    			 $params['cess_tax']=$product->cesS_TAX;
    			}
    	        if($service['is_active']!=$product->iS_ACTIVE){
    			 $params['is_active']=$product->iS_ACTIVE;
    			}
    			if($service['is_product_mapped']!=$product->isProductMapped){
    			 $params['is_product_mapped']=$product->isProductMapped;
    			}
                if(!empty($params)){
    		    $medicine = $this->Warehouse_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);
    			}
    		 }
    
    	   }
    	 }
    
    	}


		public function getallclinicproduct_warehouse(){
    	//$this->Kansoft_api_model->cron_logs("Get All Clinic Product");
        $allBranch=$this->Warehouse_api_model->get_active_clinic_branch();
      	$data = ['Product'=>'product'];
    	$method= "POST";
    	$url = WAREHOUSE_URL.'/api/product/GetAllProduct';
    
        /* Init cURL resource */
         foreach($allBranch as $brnach){
          $branch_id=$brnach['id'];
    	  $branch_user=trim($brnach['branch_user']);
          $user_password=trim($brnach['user_password']);
          $branchUser = base64_encode("$branch_user:$user_password");
    	  //$branchUser="BRANCH.DERABASSI:123456";
    	  $result=$this->warehosue_push_request($url,$method,$data,$branchUser);
    	  $products=json_decode($result);
    	  //echo "<pre>";
    	  //print_r($products->data); die;
    	  foreach($products->data as $product){
    	    $medicine = $this->Warehouse_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
    		//print_r($medicine); die;
    	    if(empty($medicine)){
    		    $params = array(
    			'branch_id' => $branch_id,
    			'product_id' => $product->producT_ID,
    			'name' => $product->producT_NAME,
    			'prodcode' => $product->shorT_NAME,
    			'price' => $product->producT_PRICE,
    			'barcode_applicable' => $product->barcode_Applicable,
    			'hsn_code' => $product->hsnCode,
    			'category' => $product->category,
    			'sub_category' => $product->subCategory,
    			'gst_rate' => $product->i_TAX,
    			's_tax' => $product->s_TAX,
    			'c_tax' => $product->c_TAX,
    			'cess_tax' => $product->cesS_TAX,
    			'is_active' => $product->iS_ACTIVE,
    			'is_product_mapped' => $product->isProductMapped
    		   );
    		   $medicine = $this->Warehouse_api_model->add_branch_medicine($params);
    		 }else{
    			$params=array();
    			if($medicine['name']!=$product->producT_NAME){
    			 $params['name']=$product->producT_NAME;
    			}
                if($medicine['prodcode']!=$product->shorT_NAME){
    			 $params['prodcode']=$product->shorT_NAME;
    			}
    			if($medicine['price']!=$product->producT_PRICE){
    			 $params['price']=$product->producT_PRICE;
    			}
    			if($medicine['barcode_applicable']!=$product->barcode_Applicable){
    			 $params['barcode_applicable']=$product->barcode_Applicable;
    			}
    			if($medicine['hsn_code']!=$product->hsnCode){
    			 $params['hsn_code']=$product->hsnCode;
    			}
    			if($medicine['category']!=$product->category){
    			 $params['category']=$product->category;
    			}
    			if($medicine['sub_category']!=$product->subCategory){
    			 $params['sub_category']=$product->subCategory;
    			}
    			if($medicine['gst_rate']!=$product->i_TAX){
    			 $params['gst_rate']=$product->i_TAX;
    			}
    			if($medicine['s_tax']!=$product->s_TAX){
    			 $params['s_tax']=$product->s_TAX;
    			}
    			if($medicine['c_tax']!=$product->c_TAX){
    			 $params['c_tax']=$product->c_TAX;
    			}
    			if($medicine['cess_tax']!=$product->cesS_TAX){
    			 $params['cess_tax']=$product->cesS_TAX;
    			}
    	        if($medicine['is_active']!=$product->iS_ACTIVE){
    			 $params['is_active']=$product->iS_ACTIVE;
    			}
    			if($medicine['is_product_mapped']!=$product->isProductMapped){
    			 $params['is_product_mapped']=$product->isProductMapped;
    			}
                if(!empty($params)){
    		    $medicine = $this->Warehouse_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);
    			}
    		 }
    
    	   }
    	 }
    
    	}

		public function gethospitalcurrentstock_warehouse(){
        	//$this->Kansoft_api_model->cron_logs("Get Hospital Current Stock");
            $allBranch=$this->Warehouse_api_model->get_active_hospital_branch();
            $data = ['productId'=>0];
        	$method= "POST";
        	$url = WAREHOUSE_URL.'/api/product/GetCurrentStock';
            /* Init cURL resource */
            foreach($allBranch as $brnach){
    	 $branch_id=$brnach['id'];
    	 $branch_user=trim($brnach['branch_user']);
         $user_password=trim($brnach['user_password']);
          $branchUser = base64_encode("$branch_user:$user_password");
    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser);
    	 $products=json_decode($result);
    	 //$this->Kansoft_api_model->cron_logs("Get Hospital Current Stock $branch_id");
    	 $branchMedicine = $this->Warehouse_api_model->get_medicine_by_branch_id($branch_id);
    	 //echo "<pre>";
    	 //print_r($products->data); die;
    	   foreach($products->data as $product){
    	    //$medicineArr = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
    	    $key = array_search($product->productId, array_column($branchMedicine, 'product_id'));
    			if(is_numeric($key)){
    			 $medicine=$branchMedicine[$key];
    			}else{
    			 $medicine='';
    			}
    			if(!empty($medicine)){
    		    $params=array();
    	    	if($medicine['price']!=$product->productPrice){
    			 $params['price']=$product->productPrice;
    			}
    			if($medicine['remaining_quantity']!=$product->stockQuantity){
    			 $params['quantity']=$product->stockQuantity;
    			 $params['remaining_quantity']=$product->stockQuantity;
    			}
    			if(!empty($params)){
    		      $this->Warehouse_api_model->update_branch_medicine($product->productId,$branch_id,$params);
    			}
    			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
    			    $ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
    			     $getBarcodeDetails = $this->Warehouse_api_model->get_medicine_barcode_list($product->productId,$branch_id);
    				 if(!empty($getBarcodeDetails)){
    				 foreach($getBarcodeDetails as $barcodeDetial){
    				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                       if(!is_numeric($key)){
    				     $barcode=$barcodeDetial['barcode'];	
    					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
    				     $this->Warehouse_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                        }					 
    				   }
    				 }
    				 if(!empty($product->barcodeDetails)){
    			     foreach($product->barcodeDetails as $barcodeDetial){
    				   $getBarcode = $this->Warehouse_api_model->get_medicine_barcode($product->productId,$branch_id,trim($barcodeDetial->barcode));
    				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode;
    				    if($getBarcode['barcode']==''){
    					 $barparams=array();
    					 $barparams['branch_id']=$branch_id;
    					 $barparams['product_id']=$product->productId;
    					 $barparams['barcode']=trim($barcodeDetial->barcode);
    					 $barcode = $this->Warehouse_api_model->add_medicine_barcode($barparams);
    				    }else{
    					  if($getBarcode['status']=='inactive'){
    					     $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0'); 
                            $this->Warehouse_api_model->update_medicine_status_by_barcode($product->productId,$barcodeDetial->barcode,$params);
    					  }
    					}
    			      }
    				 }
    			  }
    			}
    	     }
    	  }
    
    	}



 public function updatecurrentstock($branchID){
	//$this->Kansoft_api_model->cron_logs("Get Hospital Current Stock");
    //$allBranch=$brnach=$this->Branch_model->get_branch($branchID);
	$brnach = $this->db->get_where('branch',array('id'=>$branchID))->row_array();
	$data = ['productId'=>0];
	$method= "POST";
	echo $url = WAREHOUSE_API_URL.'/product/GetCurrentStock';
    /* Init cURL resource */
    //foreach($allBranch as $brnach){ 
	//pre($brnach);
	 $branch_id=$brnach['id'];
	 $branch_user=trim($brnach['branch_user']);
     $user_password=trim($brnach['user_password']);
     $branchUser="$branch_user:$user_password";
   
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_request($url,$method,$data,$branchUser);
	 $products=json_decode($result);
	 pre($products); die;
	 //$this->Kansoft_api_model->cron_logs("Get Hospital Current Stock $branch_id");
	 $branchMedicine = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	 //echo "<pre>";
	 //print_r($products->data); die;
	   foreach($products->data as $product){
	    //$medicineArr = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
	    $key = array_search($product->productId, array_column($branchMedicine, 'product_id'));
			if(is_numeric($key)){
			 $medicine=$branchMedicine[$key];
			}else{
			 $medicine='';
			}
			if(!empty($medicine)){
		    $params=array();
	    	if($medicine['price']!=$product->productPrice){
			 $params['price']=$product->productPrice;
			}
			if($medicine['remaining_quantity']!=$product->stockQuantity){
			 $params['quantity']=$product->stockQuantity;
			 $params['remaining_quantity']=$product->stockQuantity;
			}
			if(!empty($params)){
		      $this->Kansoft_api_model->update_branch_medicine($product->productId,$branch_id,$params);
			}
			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
			    $ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
			     $getBarcodeDetails = $this->Kansoft_api_model->get_medicine_barcode_list($product->productId,$branch_id);
				 if(!empty($getBarcodeDetails)){
				 foreach($getBarcodeDetails as $barcodeDetial){
				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                   if(!is_numeric($key)){
				     $barcode=$barcodeDetial['barcode'];	
					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
				     $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                    }					 
				   }
				 }
				 if(!empty($product->barcodeDetails)){
			     foreach($product->barcodeDetails as $barcodeDetial){
				   $getBarcode = $this->Kansoft_api_model->get_medicine_barcode($product->productId,$branch_id,trim($barcodeDetial->barcode));
				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode;
				    if($getBarcode['barcode']==''){
					 $barparams=array();
					 $barparams['branch_id']=$branch_id;
					 $barparams['product_id']=$product->productId;
					 $barparams['barcode']=trim($barcodeDetial->barcode);
					 $barcode = $this->Kansoft_api_model->add_medicine_barcode($barparams);
				    }else{
					  if($getBarcode['status']=='inactive'){
					     $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0'); 
                        $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,trim($barcodeDetial->barcode),$params);
					  }
					}
			      }
				 }
			  }
			}
	     }
	  //}

	}


		 public function pushretilapendingbarcode(){
		    $this->db->select('orders.id,orders.branch_id, order_product.product_id, order_product.medicine_name, order_product.quantity, order_product.barcode');
            $this->db->join('order_product', 'order_product.order_id = orders.id', 'left');
            $this->db->where('orders.order_type', 'retail');
            $this->db->where('orders.delivery_status', 'pending');
			$this->db->where_in('order_product.product_id', array(1695, 1696));
            $this->db->where('orders.created_at >=', '2026-01-15 00:00:00');
            $result = $this->db->get('orders')->result_array();
			$method= "POST";
			$url='https://warehouse.hiims.in/api/insert/product/barcode';
			foreach($result as $res){
			    $data = array('branch_id'=>$res['branch_id'],'product_id'=>$res['product_id'],'barcode'=>$res['barcode']);
				$getresult=$this->barcode_request($url,$method,$data);
				if($getresult->success=='false'){
					continue;
				}
				//die;
			}
			//echo $this->db->last_query();
	       // pre($result);
	    
		   //$orders = $this->db->where('order_type', 'retail','delivery_status','pending')->get('orders')->result_array();
	
		}

	 public function barcode_request($url=null,$method=null,$data=null){
		$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type:application/json'
			));
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		$result=curl_exec($ch);
		curl_close($ch);
		return $result;
    }

	 public function getorderpayload($orderId)
	{
		// Set JSON header
		$this->output->set_content_type('application/json');

		if ($orderId > 0) {

			$this->db->select('orders.id,
							orders.branch_id,
							orders.payload_data,
							orders.response_id as warehouse_id,
							orders.delivery_status');

			$this->db->where('orders.id', $orderId);

			$result = $this->db->get('orders')->row_array();

			if (!empty($result)) {

				return $this->output
							->set_status_header(200)
							->set_output(json_encode([
								'status' => true,
								'data'   => $result
							]));
			} else {

				return $this->output
							->set_status_header(404)
							->set_output(json_encode([
								'status'  => false,
								'message' => 'No order found'
							]));
			}

		} else {

			return $this->output
						->set_status_header(400)
						->set_output(json_encode([
							'status'  => false,
							'message' => 'Invalid Order Id'
						]));
		}
	}

		 function addhealthcard(){
             $cardNumber = array(513630332187, 513730332188);
			 //pre($cardNumber);
			 foreach($cardNumber as $number){
                $this->db->select('card_number');
				$this->db->from('arogya_health_card_number');
				$this->db->where('card_number', $number);
				$this->db->limit(1);
				$query = $this->db->get();
				if ($query->num_rows() > 0) {
					// card_number EXISTS
					echo $number.' Exist <br>';

				} else {
					$data = array('card_number' => $number);
					$this->db->insert('arogya_health_card_number', $data);
					 echo $number.' added <br>';
				}

			 }

	}

	    function gatephoto(){
          $this->db->where('is_photo_aws', 'no');
          $this->db->order_by('id', 'ASC');
          $this->db->limit(10);
          $result = $this->db->get('patient_entry')->result_array();
          //pre($result);
          if($result){
              foreach($result as $res){
               if($res['profile_pic']){      
               $fileName=$res['profile_pic'];          
               $awsFolder='hiims/gate/'; 
               $uploadedFilePath='https://admin.hiims.in/public/entry/'.$fileName;
               $deleteFilePath = $_SERVER['DOCUMENT_ROOT'].'/public/entry/'.$fileName;
               $response=$this->s3buckets->uploadUrlS3Buckets($uploadedFilePath,$awsFolder);
                 if($response->success==1){
                   $imageName = $response->data->fileName;
                      $this->db->where('id', $res['id']);
                      $this->db->update('patient_entry', [
                            'profile_pic' => $imageName,
                            'is_photo_aws' => 'yes' 
                        ]);
            		 unlink($deleteFilePath);
                  }else{
                    $this->db->where('id', $res['id']);
                    $this->db->update('patient_entry', [
                            'is_photo_aws' => 'failed' 
                        ]);
                 }
                // echo $res['created_at']."<br>"; 
                // echo $uploadedFilePath."<br>";
               }else{
                    $this->db->where('id', $res['id']);
                    $this->db->update('patient_entry', [
                            'is_photo_aws' => 'failed' 
                        ]);
               }
            }
          }
    }

	function retailCartEmpty(){
		$this->db->select('id');
		$this->db->where('order_id IS NULL', null, false);
		$this->db->where('barcode_applicable', 'N');
		$this->db->where('created_at < DATE_SUB(NOW(), INTERVAL 45 MINUTE)', null, false);
		$result = $this->db->get('patient_medicine')->result_array();
		if(!empty($result)){
		$ids = array_column($result, 'id');
		if(!empty($ids)){
		$this->db->where_in('id', $ids);
		$this->db->delete('patient_medicine');
		}
		}
      }
	public function test(){
	 $this->Kansoft_api_model->cron_logs("Cron Testing");
	}
	/**
	 * Discount Approval
	 */

	public function escalateDiscountRequests()
	{
		// Recommended for production: cron should be CLI-only.
		// if (!is_cli_request()) {
		// 	show_error('CLI access only.', 403);
		// 	return;
		// }

		$this->load->model('Discount_approval_model');

		$requests = $this->Discount_approval_model
			->getDiscountRequestsForEscalation(10);

		$processed = 0;
		$failed = 0;
		$skipped = 0;

		foreach ($requests as $request) {

			try {

				$id = (int) $request['id'];
				$level = (int) $request['required_level'];

				$isFranchise = is_franchise_or_clinic(
					(int) $request['branch_id']
				);

				/*
				|--------------------------------------------------------------------------
				| Ensure HO assignment exists.
				|--------------------------------------------------------------------------
				*/

				$this->Discount_approval_model
					->discountEnsureHeadOfficeMembers($id);

				/*
				|--------------------------------------------------------------------------
				| Reload approval data after HO assignment.
				|--------------------------------------------------------------------------
				*/

				$approval = $this->db
					->get_where('patient_discount_approval', [
						'patient_discount_id' => $id
					])
					->row_array();

				if (!$approval) {
					$failed++;
					continue;
				}

				$availableStages = $this->Discount_approval_model
					->discountAvailableStages(
						$approval,
						$isFranchise,
						$request['created_at']
					);

				$stage = null;

				/*
				|--------------------------------------------------------------------------
				| Level 1/2: HO escalation after 10 minutes.
				|--------------------------------------------------------------------------
				*/

				if ($level === 1 || $level === 2) {

					if (
						in_array(
							'head_office',
							$availableStages,
							true
						)
					) {
						$stage = 'head_office';
					}

				/*
				|--------------------------------------------------------------------------
				| Level 3: sequential escalation.
				|--------------------------------------------------------------------------
				*/

				} elseif ($level === 3) {

					if (
						in_array(
							'head_office',
							$availableStages,
							true
						)
					) {
						$stage = 'head_office';

					} elseif (
						!$isFranchise &&
						in_array(
							'doctor',
							$availableStages,
							true
						)
					) {
						$stage = 'doctor';
					}
				}

				if ($stage === null) {
					$skipped++;
					continue;
				}

				$sent = $this->Discount_approval_model
					->discountNotifyNextStage(
						$id,
						$stage
					);

				if ($sent) {
					$processed++;
				} else {
					// Includes already-claimed notification stages.
					$skipped++;
				}

			} catch (Throwable $e) {

				$failed++;

				log_message(
					'error',
					'Discount escalation failed for ID ' .
					($request['id'] ?? 0) .
					': ' . $e->getMessage()
				);
			}
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode([
				'success' => $failed === 0,
				'processed' => $processed,
				'failed' => $failed,
				'skipped' => $skipped,
				'total' => count($requests)
			]));
	}

	private function generateHeadOfficeDiscountLinks($request, $discountTeam)
	{
		$thirdLinks = [];

		/*
		|--------------------------------------------------------------------------
		| Patient details
		|--------------------------------------------------------------------------
		*/

		$patientDetailSelected = [
			'id'            => $request['patient_id'],
			'uhid'          => $request['uhid'],
			'branch_id'     => $request['branch_id'],
			'patient_id'    => $request['patient_id'],
			'created_at'    => $request['created_at'],
			'patient_panel' => $request['patient_name'],
			'patient'       => ucfirst($request['patient_name']),
		];

		/*
		|--------------------------------------------------------------------------
		| Token
		|--------------------------------------------------------------------------
		*/

		$token = [
			'patientDetails' => $patientDetailSelected,

			'request_by' => [
				'id'   => $request['added_by'],
				'name' => $request['pharma_name'],
			],

			'discount_details' => [
				'patient_id'          => $request['patient_id'],
				'discountId'          => $request['id'],
				'branch_id'           => $request['branch_id'],

				'total_amount'        => $request['total_amount'],
				'discount_percentage' => $request['discount_percentage'],
				'discount_fixed'      => $request['discount_fixed'],
				'discount_type'       => $request['discount_type'],
			]
		];

		$token = base64_encode(json_encode($token));

		/*
		|--------------------------------------------------------------------------
		| Generate individual link for each Head Office approver
		|--------------------------------------------------------------------------
		*/

		foreach ($discountTeam as $teamMember) {

			if (empty($teamMember->id) || empty($teamMember->email)) {
				continue;
			}

			/*
			|--------------------------------------------------------------------------
			| request_to
			|--------------------------------------------------------------------------
			*/

			$requestToData = [
				'patient_discount_id' => (int) $request['id'],
				'branch_id'            => (int) $request['branch_id'],
				'added_by'             => (int) $request['added_by'],

				/*
				| This identifies the person the link was sent to.
				*/
				'permission_to'       => (int) $teamMember->id,
				'group_to'        	  => (int) $teamMember->group_id,
				'email_to'            => $teamMember->email,

				'level'               => 3,
			];

			$requestTo = base64_encode(
				json_encode($requestToData)
			);

			/*
			|--------------------------------------------------------------------------
			| Short URL
			|--------------------------------------------------------------------------
			*/

			$thirdLevelLink = $this->shorturl->generateShortUrl(
				base_url() .
				"/Discount_approval/discountApprovalRequest" .
				"?request_to={$requestTo}" .
				"&token={$token}" .
				"&thirdattemped=true"
			);

			/*
			|--------------------------------------------------------------------------
			| Store link
			|--------------------------------------------------------------------------
			*/

			$thirdLinks[] = [
				'user_id' => (int) $teamMember->id,
				'email'   => trim($teamMember->email),
				'link'    => $thirdLevelLink,
			];

			/*
			|--------------------------------------------------------------------------
			| Email
			|--------------------------------------------------------------------------
			*/

			$mailData = [
				'approver_name'  => !empty($teamMember->name)
					? $teamMember->name
					: 'Head Office Discount Team',

				'approval_level' => 'Head Office Discount Team Approval',

				'patient_name'   => ucfirst($request['patient_name']),
				'uhid'           => $request['uhid'],

				'discount_type'  => $request['discount_type'],

				'discount_percentage' => $request['discount_percentage'] ?? 0,

				'discount_fixed' => $request['discount_fixed'] ?? 0,

				'total_amount' => $request['total_amount'] ?? 0,

				'branch_name' => $request['branch_name'] ?? '',

				'pharma_name' => $request['pharma_name'] ?? '',

				'approval_link' => $thirdLevelLink,

				'support_phone' => '1800-123-4567',
				'support_email' => 'support@jeenasikho.com',
			];

			sendMail([
				'fromMail' => 'custcare@jeenasikho.co.in',
				'fromName' => 'Jeena Sikho',

				'toMail' => trim($teamMember->email),

				'toName' => !empty($teamMember->name)
					? $teamMember->name
					: 'Head Office Discount Team',

				'subject' =>
					'Head Office Discount Approval Required - UHID ' .
					$request['uhid'],

				'body' => 'email_templates/discount_approval.php',

				'data' => [
					'details' => $mailData
				]
			]);

			createNotification(
				(int) $teamMember->id,
				'discount_approval',
				'Discount Approval Required',
				'Discount approval required for UHID ' . $request['uhid'],
				(int) $request['id'],
				'patient_discount'
			);
		}

		return $thirdLinks;
	}

	public function send_daily_discount_report()
	{
		$this->Kansoft_api_model->cron_logs("Dicount Approval cron");

		$this->load->model('Report_master_model');
		$this->load->library('Shorturl');

		// Ensure the helper containing sendMail() is loaded.

		$reportDate = date('Y-m-d', strtotime('yesterday'));
		$displayDate = date('d-m-Y', strtotime($reportDate));

		try {
			$directory = FCPATH . 'public/uploads/report_queue/';

			if (
				!is_dir($directory) &&
				!mkdir($directory, 0755, true) &&
				!is_dir($directory)
			) {
				throw new RuntimeException('Unable to create report directory.');
			}

			if (!is_writable($directory)) {
				throw new RuntimeException('Report directory is not writable.');
			}

			$result = $this->Report_master_model->generate_discount_approval_report([
				'branch_id'   => 0, // All branches
				'report_date' => 'yesterday',
				'from_date'   => $reportDate,
				'to_date'     => $reportDate,
			]);

			if (empty($result['status']) || empty($result['filename'])) {
				throw new RuntimeException('Discount report generation failed.');
			}

			$filename = $result['filename'];

			if (!is_file($directory . $filename)) {
				throw new RuntimeException('Generated report file was not found.');
			}

			$downloadLink = base_url(
				'public/uploads/report_queue/' . $filename
			);

			$shortLink = $this->shorturl->generateShortUrl($downloadLink);

			if (!is_string($shortLink) || trim($shortLink) === '') {
				throw new RuntimeException('Unable to generate report short link.');
			}

			$sent = sendMail([
				'fromMail' => 'custcare@jeenasikho.co.in',
				'fromName' => 'Jeena Sikho',
				'toMail'   => 'monika.goel@jeenasikho.com',
				'toName'   => 'Monika Goel',
				'ccMail'       => 'sandeep.kumar@jeenasikho.com',
				'ccName' => 'Sandeep KUmar',
				'subject'  => 'Discount Approval Report - ' . $displayDate,
				'body'    => 'email_templates/daily_discount_report.php',
				'data'    => [
					'reportDate' => $displayDate,
					'shortLink'  => $shortLink,
				],
			]);

			if (!$sent) {
				throw new RuntimeException('Discount report email failed.');
			}

			log_message(
				'info',
				'Discount report email sent for ' . $reportDate
			);

			echo 'Discount report email sent for ' . $displayDate . PHP_EOL;

		} catch (Exception $e) {
			log_message(
				'error',
				'Daily discount report: ' . $e->getMessage()
			);

			echo 'Daily discount report failed: '
				. $e->getMessage() . PHP_EOL;
		}
	}

	/**
	 * Discount Approval End
	 */
	
}
