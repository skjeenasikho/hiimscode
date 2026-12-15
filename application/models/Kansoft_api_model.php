<?php

/**
 * Author: Sandeep Kumar
 * Desc:medicine Model
 */
class Kansoft_api_model extends CI_Model
{
	protected $medicine = 'medicine';

    function __construct(){
        parent::__construct();
    }

	  /** Get all active branch
	 *
     */
    function get_active_branch(){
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
	  /** Get all active branch
	 *
     */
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

		  /** Get all active branch
	 *
     */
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

	 /** Get medicine by id
	 *@param $id - primary key to get record
	 *
     */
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

	 /** function to add new medicine
	 *@param $params - data set to add record
	 *
     */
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

    /** function to update medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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

	 /** function to get medicine barcode
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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

		 /** function to add new medicine barcode
	 *@param $params - data set to add record
	 *
     */
    function add_medicine_barcode($params){
        $this->db->insert('medicine_barcode_detail',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	 /** function to update medicine barcode
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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


	 /** function to update medicine barcode where barcode is inactive
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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


		 /** function to get medicine barcode
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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

public function pushretailorder($orderData){
	 $branch_id=$this->session->userdata('login_branch');
	 $method= "POST";
	 $url = KANSOFT_API_URL.'/api/orders/PushRetailOrder';
     /* Init cURL resource */
     //$branchArr=$this->Branch_model->get_branch($branch_id);
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
	 //echo "<pre>";
	 //print_r($products); die;

	}
	
	 public function pushfranchiseconsultationorder( $orderData,$branch_id){
      	 $method= "POST";
    	 $url = KANSOFT_API_URL.'/api/orders/PushRetailOrder';
         /* Init cURL resource */
      	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
    	 $branch_user=$branchArr['branch_user'];
         $user_password=$branchArr['user_password'];
         $branchUser="$branch_user:$user_password";
    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
    	 return $products=json_decode($result); 
    }


	public function pushsaleforceOrderApi($orderType,$orderData,$branch_id){
	
		$method= "POST";
		if($orderType=='advance_amount'){
		 $url = KANSOFT_API_URL.'/api/orders/CreateAdvanceAmountOrder';
		 unset($orderData['orderScheme']);
		}elseif($orderType=='prepaid'){
		 $url = KANSOFT_API_URL.'/api/orders/CreatePrepaidOrder';
		  //unset($orderData['AdvanceAmount']);
		 unset($orderData['orderScheme']);
		}else{
		 $url = KANSOFT_API_URL.'/api/orders/CreateCODOrder';
		 unset($orderData['AdvanceAmount']);
		 unset($orderData['orderScheme']);
		}

		/* Init cURL resource */
		$branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
		$branch_user=$branchArr['branch_user'];
		$user_password=$branchArr['user_password'];
		//$branchUser="$branch_user:$user_password";
		$branchUser="BRANCH.DERABASSI:123456";
		$result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
		return $products=json_decode($result);
		//return $products=json_decode($result);
		
   
	   }

	public function pushcustomerorder($orderType,$orderData){
	 $branch_id=$this->session->userdata('login_branch');
	 $method= "POST";
	 if($orderType=='retail'){
	  unset($orderData['AdvanceAmount']);
	  $url = KANSOFT_API_URL.'/api/orders/PushRetailOrder';
	 }elseif($orderType=='advance_amount'){
	  $url = KANSOFT_API_URL.'/api/orders/CreateAdvanceAmountOrder';
      unset($orderData['orderScheme']);
	 }elseif($orderType=='prepaid'){
	  $url = KANSOFT_API_URL.'/api/orders/CreatePrepaidOrder';
	   //unset($orderData['AdvanceAmount']);
	  unset($orderData['orderScheme']);
	 }else{
	  $url = KANSOFT_API_URL.'/api/orders/CreateCODOrder';
      unset($orderData['AdvanceAmount']);
	  unset($orderData['orderScheme']);
	 }
	 /* Init cURL resource */
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
	 //echo "<pre>";
	 //print_r($products); die;

	}
	
	function pushOnlyPrepaid( $orderData ){
	    
	    $branch_id=$this->session->userdata('login_branch');
	    $method= "POST";
	    
	    $url = KANSOFT_API_URL.'/api/orders/CreatePrepaidOrder';
	    unset($orderData['orderScheme']);
	    
	    $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	    
	    $branch_user=$branchArr['branch_user'];
        $user_password=$branchArr['user_password'];
        
        $branchUser="$branch_user:$user_password";
	    $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
	    
	    return $products=json_decode($result);
	    
	}

	public function getorderstatus($order_id){
	 $branchId=$this->session->userdata('login_branch');
     $branch_id=$branchId ? $branchId : 1;
	 $data = "";
	 $method= "POST";
	 $url = KANSOFT_API_URL.'/api/orders/GetOrderStatus?OrderNumber='.$order_id;
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
     $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 /* request to kansoft API */
	 $result=$this->kansoft_push_request($url,$method,$data,$branchUser);
	 return $status=json_decode($result);
	 //echo "<pre>";
	 //print_r($status); die;
	}

  public function cancelOrder($order_id){
	 $branchId=$this->session->userdata('login_branch');
     $branch_id=$branchId ? $branchId : 1;
	 $data = "";
	 $method= "GET";
	 $url = KANSOFT_API_URL.'/api/orders/CancelOrder?SaleId='.$order_id;
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
     $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 /* request to kansoft API */
	 $result=$this->kansoft_push_request($url,$method,$data,$branchUser);
	 return $status=json_decode($result);
	}

	public function pushExistOrderAgain($orderDetail){
	 $orderType=$orderDetail['order_type'];
	 $branch_id=$orderDetail['branch_id'];
     $orderData=json_decode($orderDetail['payload_data']);
	 $method= "POST";
	 if($orderType=='retail'){
	  $url = KANSOFT_API_URL.'/api/orders/PushRetailOrder';
	 }elseif($orderType=='advance_amount'){
	  $url = KANSOFT_API_URL.'/api/orders/CreateAdvanceAmountOrder';
     }elseif($orderType=='prepaid'){
	  $url = KANSOFT_API_URL.'/api/orders/CreatePrepaidOrder';
	 }else{
	  $url = KANSOFT_API_URL.'/api/orders/CreateCODOrder';
     }
    
	 /* Init cURL resource */
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
	 //echo "<pre>";
	 //print_r($products); die;

	}

	public function updatecustomerorder($branchID,$pushUpdateOrderData){
	  $orderData=json_decode($pushUpdateOrderData);
	  $method= "POST";
	  $url = KANSOFT_API_URL.'/api/orders/UpdateOrder';
	  $branchArr = $this->db->get_where('branch',array('id'=>$branchID))->row_array();
	  $branch_user=$branchArr['branch_user'];
      $user_password=$branchArr['user_password'];
      $branchUser="$branch_user:$user_password";
	  $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
	  return $products=json_decode($result);
	}

	/** Get Services by id and branch id */
    function get_services_by_branch_productid($product_id,$branch_id){
        $result = $this->db->get_where('services',array('product_id'=>$product_id,'branch_id'=>$branch_id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    /** function to get branch services
	 *@param $params - data set to add record
	 *
     */
     function get_services_by_branch_id($branch_id){
        $result = $this->db->get_where('services',array('branch_id'=>$branch_id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** function to add new services
	 *@param $params - data set to add record
	 *
     */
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

	    /** function to update services
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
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


		public function push_hiims_booking($himmsBookingData){
			 $branch_id=$this->session->userdata('login_branch');
			 $method= "POST";
			 $url = KANSOFT_API_URL.'/api/orders/CreateEnquiry';
			 // $url = KANSOFT_API_URL_STAGGING.'/api/orders/CreateEnquiry';
				 /* Init cURL resource */
				 //$branchArr=$this->Branch_model->get_branch($branch_id);
			 // $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
			 // $branch_user=$branchArr['branch_user'];
			 //   $user_password=$branchArr['user_password'];
			 //   $branchUser="$branch_user:$user_password";
			 $branchUser="branch.derabassi:123456";
			 //$branchUser="BRANCH.DERABASSI:123456";
			 $result=$this->kansoft_push_request($url,$method,$himmsBookingData,$branchUser);
			 return $products=json_decode($result);
			 //echo "<pre>";
			 //print_r($products); die;

	}


	public function getorderstatus22($order_id){
			// echo "wwww: ".$order_id; die;
			$branchId=$this->session->userdata('login_branch');
			// $branch_id=$branchId ? $branchId : 1;
			$branch_id= 1;
			$data = "";
			$method= "POST";
			$url = KANSOFT_API_URL.'/api/orders/GetOrderStatus?OrderNumber='.$order_id;
			$branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
			$branch_user=$branchArr['branch_user'];
			$user_password=$branchArr['user_password'];
			$branchUser="$branch_user:$user_password";
			// echo $branchUser; die;
			//$branchUser="BRANCH.DERABASSI:123456";
			/* request to kansoft API */
			$result=$this->kansoft_push_request($url,$method,$data,$branchUser);
			return $status=json_decode($result);
			//echo "<pre>";
			//print_r($status); die;
	}


	public function getorderstatusbymobile($mobile){
		 $branchId=$this->session->userdata('login_branch');
		 // $branch_id=$branchId ? $branchId : 1;
		 $branch_id= 1;
		 // echo "branch: ".$branch_id; die;
		 $data = "";
		 $method= "POST";
		 $url = KANSOFT_API_URL.'/api/orders/GetOrderStatusByNumber?MobileNumber='.$mobile;
		 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
		 // echo $this->db->last_query();
		 $branch_user=$branchArr['branch_user'];
		 $user_password=$branchArr['user_password'];
		 $branchUser="$branch_user:$user_password";
		 //$branchUser="BRANCH.DERABASSI:123456";
		 /* request to kansoft API */
		 $result=$this->kansoft_push_request($url,$method,$data,$branchUser);
		 return $status=json_decode($result);
		 //echo "<pre>";
		 //print_r($status); die;
	}
	
	public function resaleCancelOrder($branch_id,$order_id){
	 $data = "";
	 $method= "GET";
	 $url = KANSOFT_API_URL.'/api/orders/CancelOrder?SaleId='.$order_id;
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
     $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 /* request to kansoft API */
	 $result=$this->kansoft_push_request($url,$method,$data,$branchUser);
	 return $status=json_decode($result);
	}
	
	public function resalePushretailorder($branch_id,$orderData){
	 $method= "POST";
	 $url = KANSOFT_API_URL.'/api/orders/PushRetailOrder';
     /* Init cURL resource */
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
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
     $branchUser="$branch_user:$user_password";
	 $DistributorId=$branchArr['branch_id'];
     $url = KANSOFT_API_URL."/api/orders/GetDeliveredReturnOrderDetails?orderNo=$ks_order_id&DistributorId=$DistributorId";	
	//$branchUser="BRANCH.DERABASSI:123456";
	 /* request to kansoft API */
	 $result=$this->kansoft_push_request($url,$method,$data,$branchUser);
	 return $status=json_decode($result);
	}
	
  public function pushdeliveredreturn($returnOrder,$branch_id){
	 $method= "POST";
	 $url = KANSOFT_API_URL.'/api/orders/UpdateDeliveredReturn';
     /* Init cURL resource */
     //$branchArr=$this->Branch_model->get_branch($branch_id);
	 $branchArr = $this->db->get_where('branch',array('id'=>$branch_id))->row_array();
	 $branch_user=$branchArr['branch_user'];
     $user_password=$branchArr['user_password'];
     $branchUser="$branch_user:$user_password";
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->kansoft_push_request($url,$method,$returnOrder,$branchUser);
	 return $products=json_decode($result);
	}
	
 public function kansoft_push_request($url=null,$method=null,$data=null,$branchUser=null){
	


    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type:application/json'
        ));
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_USERPWD, $branchUser);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $result=curl_exec ($ch);

    curl_close($ch);
    return $result;
    }

	function cron_logs($title){
		$params=array();
		$params['cron_title']=$title;
	    $this->db->insert('cronlogs',$params);
	}

		  /** Get all API active branch
	 *
     */
    function get_crone_pending_branch($limit){
		$this->db->where('branch_status','active');
		$this->db->where('status','active');
		$this->db->where('crone','no');
	    $this->db->order_by('id', 'ASC');
	    $this->db->limit($limit);  
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function update_branch_crone_status($branch_id){
       	$this->db->where('id',$branch_id);
       	$params=array('crone'=>'yes');
        $status = $this->db->update('branch',$params);
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if(!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    
    public function pushEasyecomrOrder($orderType,$orderData){ 
	 $method= "POST";
	 if($orderType=='prepaid'){
	  $url = KANSOFT_API_URL.'/api/orders/CreatePrepaidOrder';
	 }else{
	  $url = KANSOFT_API_URL.'/api/orders/CreateCODOrder';
      unset($orderData['AdvanceAmount']);
	 }
	 /* Init cURL resource */
	 $branchUser="AMAZON.Dealer:123456";
	 $result=$this->kansoft_push_request($url,$method,$orderData,$branchUser);
	 return $products=json_decode($result);
	}

	function feedback_sms_logs($params){
        $this->db->insert('feedback_sms_logs',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
}
