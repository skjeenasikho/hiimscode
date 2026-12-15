<?php

/**
 * Author: Sandeep Kumar
 * Desc:medicine Model
 */
class Warehouse_api_model extends CI_Model
{
	protected $medicine = 'medicine';

    function __construct(){
        parent::__construct();
    }

	public function pushsaleforceOrderApi($orderType,$orderData,$branch_id){
	
		$method= "POST";
		 if($orderType=='retail'){
			unset($orderData['AdvanceAmount']);
			$url = WAREHOUSE_URL.'/api/orders/PushRetailOrder';
		}elseif($orderType=='advance_amount'){
			$url = WAREHOUSE_URL.'/api/orders/CreateAdvanceAmountOrder';
			unset($orderData['orderScheme']);
		}elseif($orderType=='prepaid'){
			$url = WAREHOUSE_URL.'/api/orders/CreatePrepaidOrder';
			//unset($orderData['AdvanceAmount']);
			unset($orderData['orderScheme']);
		}else{
			$url = WAREHOUSE_URL.'/api/orders/CreateCODOrder';
			unset($orderData['AdvanceAmount']);
			unset($orderData['orderScheme']);
		}

		/* Init cURL resource */
		$branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
		$branch_user=$branchArr['branch_user'];
		$user_password=$branchArr['user_password'];
		//$branchUser="$branch_user:$user_password";
		$branch_user   = "BRANCH.SALEFORCE";
		$user_password = "123456";
		$branchUser    ="$branch_user:$user_password";
        $branchUser = base64_encode("$branch_user:$user_password");
		$result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
		return $products=json_decode($result);
		//return $products=json_decode($result);	
   
	   }

	public function pushcustomerorder($orderType,$orderData){
	   
	 $branch_id=$this->session->userdata('login_branch');
	 $method= "POST";
	 if($orderType=='retail'){
	  unset($orderData['AdvanceAmount']);
	  $url = WAREHOUSE_URL.'/api/orders/PushRetailOrder';
	 }elseif($orderType=='advance_amount'){
	  $url = WAREHOUSE_URL.'/api/orders/CreateAdvanceAmountOrder';
      unset($orderData['orderScheme']);
	 }elseif($orderType=='prepaid'){
	  $url = WAREHOUSE_URL.'/api/orders/CreatePrepaidOrder';
	   //unset($orderData['AdvanceAmount']);
	  unset($orderData['orderScheme']);
	 }else{
	  $url = WAREHOUSE_URL.'/api/orders/CreateCODOrder';
      unset($orderData['AdvanceAmount']);
	  unset($orderData['orderScheme']);
	 }
	 /* Init cURL resource */
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
     $branchUser = base64_encode("$branch_user:$user_password");

	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
// 	 echo "<pre>";
// 	 print_r(json_decode($result)); die;

	}
	
	function pushOnlyPrepaid( $orderData ){
	    
	    $branch_id=$this->session->userdata('login_branch');
	    $method= "POST";
	    
	    $url = WAREHOUSE_URL.'/api/orders/CreatePrepaidOrder';
	    unset($orderData['orderScheme']);
	    
	    $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	    
	    $branch_user=$branchArr['branch_user'];
        $user_password=$branchArr['user_password'];
		$branchUser = base64_encode("$branch_user:$user_password");
	    $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
	    
	    return $products=json_decode($result);
	    
	}
	
	public function pushExistOrderAgain($orderDetail){
	 $orderType=$orderDetail['order_type'];
	 $branch_id=$orderDetail['branch_id'];
     $orderData=json_decode($orderDetail['payload_data']);
	 $method= "POST";
	 if($orderType=='retail'){
	  $url = WAREHOUSE_URL.'/api/orders/PushRetailOrder';
	 }elseif($orderType=='advance_amount'){
	  $url = WAREHOUSE_URL.'/api/orders/CreateAdvanceAmountOrder';
     }elseif($orderType=='prepaid'){
	  $url = WAREHOUSE_URL.'/api/orders/CreatePrepaidOrder';
	 }else{
	  $url = WAREHOUSE_URL.'/api/orders/CreateCODOrder';
     }
    
	 /* Init cURL resource */
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
     $branchUser = base64_encode("$branch_user:$user_password");

	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
	 //echo "<pre>";
	 //print_r($products); die;

	}
	
	public function pushretailorder($orderData){
	 $branch_id=$this->session->userdata('login_branch');
	 $method= "POST";
	 $url = WAREHOUSE_URL.'/api/orders/PushRetailOrder';
     /* Init cURL resource */
     //$branchArr=$this->Branch_model->get_branch($branch_id);
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
     $branchUser = base64_encode("$branch_user:$user_password");

	 //$branchUser="BRANCH.DERABASSI:123456";

	 $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
	 //echo "<pre>";
	 //print_r($products); die;

	}
	
	public function cancelOrder($order_id){
	 $branchId=$this->session->userdata('login_branch');
     $branch_id=$branchId ? $branchId : 1;
	 $data = "";
	 $method= "GET";
	 $url = WAREHOUSE_URL.'/api/orders/CancelOrder?SaleId='.$order_id;
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
     $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
     $branchUser = base64_encode("$branch_user:$user_password");

	 //$branchUser="BRANCH.DERABASSI:123456";
	 /* request to kansoft API */
	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser);
	 return $status=json_decode($result);
	}
	
	public function pushfranchiseconsultationorder( $orderData,$branch_id){
      	 $method= "POST";
    	 $url = WAREHOUSE_URL.'/api/orders/PushRetailOrder';
         /* Init cURL resource */
      	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
    	 $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser="$branch_user:$user_password";
         $branchUser = base64_encode("$branch_user:$user_password");

    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
    	 return $products=json_decode($result); 
    }
    
    public function updatecustomerorder($branchID,$pushUpdateOrderData){
	  $orderData=json_decode($pushUpdateOrderData);
	  $method= "POST";
	  $url = WAREHOUSE_URL.'/api/orders/UpdateOrder';
	  $branchArr = $this->db->get_where('branch',array('id'=>$branchID))->row_array();
	  $branch_user=$branchArr['branch_user'];
      $user_password=$branchArr['user_password'];
      $branchUser="$branch_user:$user_password";
      $branchUser = base64_encode("$branch_user:$user_password");

	  $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
	  return $products=json_decode($result);
	}
	
	public function resaleCancelOrder($branch_id,$order_id){
    	 $data = "";
    	 $method= "GET";
    	 $url = WAREHOUSE_URL.'/api/orders/CancelOrder?SaleId='.$order_id;
    	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
         $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser="$branch_user:$user_password";
         $branchUser = base64_encode("$branch_user:$user_password");

    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 /* request to kansoft API */
    	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser);
    	 return $status=json_decode($result);
	}
	
		public function resalePushretailorder($branch_id,$orderData){
    	 $method= "POST";
    	 $url = WAREHOUSE_URL.'/api/orders/PushRetailOrder';
         /* Init cURL resource */
    	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
    	 $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser="$branch_user:$user_password";
         $branchUser = base64_encode("$branch_user:$user_password");

    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 $result=$this->warehosue_push_request($url,$method,$orderData,$branchUser);
    	 return $products=json_decode($result);
    	 //echo "<pre>";
    	 //print_r($products); die;
    
    	}
	 public function getrefundorderdetail($ks_order_id,$branchID){

    	 $data = "";

    	 $method= "POST";

    	 $branchArr = $this->db->get_where('branch',array('id'=>$branchID))->row_array();

         $branch_user=$branchArr['branch_user'];

         $user_password=$branchArr['user_password'];

        // $branchUser="$branch_user:$user_password";

         $branchUser = base64_encode("$branch_user:$user_password");



    	 $DistributorId=$branchArr['branch_id'];

         $url = WAREHOUSE_URL."/api/orders/GetDeliveredReturnOrderDetails?orderNo=$ks_order_id&DistributorId=$DistributorId";	

    	//$branchUser="BRANCH.DERABASSI:123456";

    	 /* request to kansoft API */

    	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser);

    	 return $status=json_decode($result);

    	}

    	

      public function pushdeliveredreturn($returnOrder,$branch_id){
    	 $method= "POST";
    	 $url = WAREHOUSE_URL.'/api/orders/UpdateDeliveredReturn';
         /* Init cURL resource */
         //$branchArr=$this->Branch_model->get_branch($branch_id);
    	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
    	 $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser = base64_encode("$branch_user:$user_password");
    	 //$branchUser="BRANCH.DERABASSI:123456";
   	     $result=$this->warehosue_push_request($url,$method,$returnOrder,$branchUser);
   	     return $products=json_decode($result);
    	}

	 public function pushdeliveredreturnold($returnOrder,$branch_id){
    	 $method= "POST";
    	 $url = WAREHOUSE_URL.'/api/orders/UpdateOldDeliveredReturn';
         /* Init cURL resource */
         //$branchArr=$this->Branch_model->get_branch($branch_id);
    	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
    	 $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser = base64_encode("$branch_user:$user_password");
    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 
    	 $result=$this->warehosue_push_request($url,$method,$returnOrder,$branchUser);
    	 return $products=json_decode($result);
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

	function update_branch_services($product_id,$branch_id,$params){
        $this->db->where('product_id',$product_id);
		$this->db->where('branch_id',$branch_id);
        $status = $this->db->update('services',$params);
		$db_error = $this->db->error();
		if(!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    function get_medicine_by_branch_id($branch_id){
    	$this->db->where('branch_id',$branch_id);
    	$result = $this->db->get('medicine')->result_array();
    	//echo $this->db->last_query();
    	$db_error = $this->db->error();
    	if (!empty($db_error['code'])){
    		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
    		exit;
    	}
    	return $result;
    }
    
    function update_branch_medicine($product_id,$branch_id,$params){
        $this->db->where('product_id',$product_id);
		$this->db->where('branch_id',$branch_id);
        $status = $this->db->update('medicine',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    function get_medicine_barcode_list($product_id,$branch_id){
		$this->db->select('barcode');
		$this->db->where('product_id',$product_id);
		$this->db->where('branch_id',$branch_id);
		$this->db->where('status','active');
        $result = $this->db->get('medicine_barcode_detail')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	function update_medicine_barcode($product_id,$branch_id,$params){
        $this->db->where('product_id',$product_id);
		$this->db->where('branch_id',$branch_id);
        $status = $this->db->update('medicine_barcode_detail',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    function update_medicine_status_by_barcode($product_id,$barcode,$params){
	    $this->db->where('product_id',$product_id);
		$this->db->where('barcode',$barcode);
        $status = $this->db->update('medicine_barcode_detail',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    function get_medicine_barcode($product_id,$branch_id,$barcode){
		$this->db->where('product_id',$product_id);
		$this->db->where('branch_id',$branch_id);
		$this->db->where('barcode',$barcode);
        $result = $this->db->get('medicine_barcode_detail')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	public function getorderstatus($order_id){
    	 $branchId=$this->session->userdata('login_branch');
         $branch_id=$branchId ? $branchId : 1;
    	 $data = "";
    	 $method= "POST";
    	 $url = WAREHOUSE_URL.'/api/orders/GetOrderStatus?OrderNumber='.$order_id;
    	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
         $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser="$branch_user:$user_password";
    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 /* request to kansoft API */
    	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser);
    	 return $status=json_decode($result);
	 //echo "<pre>";
	 //print_r($status); die;
	}
	
	function get_services_by_branch_productid($product_id,$branch_id){
        $result = $this->db->get_where('services',array('product_id'=>$product_id,'branch_id'=>$branch_id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_services_by_branch_id($branch_id){
        $result = $this->db->get_where('services',array('branch_id'=>$branch_id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function add_branch_services($params){
        $this->db->insert('services',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	function add_branch_medicine($params){
        $this->db->insert('medicine',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	function get_active_clinic_branch(){
		$this->db->where('type','clinic');
		$this->db->where('status','active');
        $this->db->order_by('id', 'ASC');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_medicine_by_branch_productid($product_id,$branch_id){
        $result = $this->db->get_where('medicine',array('product_id'=>$product_id,'branch_id'=>$branch_id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_active_hospital_branch(){
		$this->db->where('type','hospital');
		$this->db->where('status','active');
	    $this->db->order_by('id', 'ASC');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	public function getOrderInventorylog($order_id, $branch_id, $type)
	{
		$branch_id = $branch_id ? $branch_id : 1;
		$data = ["orderNo" => $order_id, "type" => $type];
		$method= "POST";
		$url = WAREHOUSE_URL . '/api/getOrderInventorylog';

		$branchArr = $this->db->select('branch_user, user_password')->get_where('branch' , array('id' => $branch_id))->row_array();
		$branch_user = $branchArr['branch_user'];
		$user_password = $branchArr['user_password'];

		$branchUser = base64_encode("$branch_user:$user_password");
		
		$result = $this->warehosue_push_request($url, $method, $data, $branchUser);
		return json_decode($result, true);
	}
	
}