<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Import_model extends CI_Model {
public function __construct()
{
$this->load->database();
}
public function insert($data) {
$res = $this->db->insert('registration',$data);
return $this->db->insert_id();
}

public function insert_ipd($data) {
$res = $this->db->insert('patient',$data);
return $this->db->insert_id();
}

public function insert_opd($data) {
$res = $this->db->insert('appointment',$data);
if($res){
 return TRUE;
}else{
 return FALSE;
}
}

public function insert_area($data) {
$res = $this->db->insert('state2',$data);
return $this->db->insert_id();
}


 function add_manual_order($params){
        $this->db->insert('manual_orders',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }
	
function get_medicine_detail($product_ID,$branch_ID){
	     $this->db->where('product_id', $product_ID);
		 $this->db->where('branch_id', $branch_ID);
        $result = $this->db->get('medicine')->row_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
 }
 
  function add_manual_order_product($params){
	    $this->db->insert('manual_order_product',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }
	
	function get_area_detail($areaID){
		$this->db->select('area.*,tehsil.name as tehsil_name,districts.name as district_name,states.name as state_name');
		$this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->where('area.id',$areaID);	
	    $result = $this->db->get('area')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;		
	}
	
	
	function get_service_detail($product_ID,$branch_ID){
	     $this->db->where('product_id', $product_ID);
		 $this->db->where('branch_id', $branch_ID);
        $result = $this->db->get('services')->row_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
 }
	
function get_manual_orders(){
	    $this->db->where('crone','no');
	    $this->db->where('sell_type','service');
	    $this->db->limit(10);
		$result = $this->db->get('manual_orders')->result_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
 }
 
 function get_manual_order_products($orderID){
	    $this->db->where('order_id', $orderID);
	    $result = $this->db->get('manual_order_product')->result_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
 }
 
  function update_manual_retail_order_status($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('manual_orders',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    public function pushcustomerorder_manual($branchId,$orderType,$orderData){
	 $method= "POST";
	 if($orderType=='retail'){
	  $url = KANSOFT_API_URL.'/api/orders/PushRetailOrder';
	  /* Init cURL resource */
	  $branchArr = $this->db->get_where('branch',array('id'=>$branchId))->row_array();
	  $branch_user=$branchArr['branch_user'];
      $user_password=$branchArr['user_password'];
      $branchUser="$branch_user:$user_password";
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->kansoft_push_request_manual($url,$method,$orderData,$branchUser);
	  return $products=json_decode($result);
	  //echo "<pre>";
	  //print_r($products); die;
	 }

	}
	
	public function kansoft_push_request_manual($url=null,$method=null,$data=null,$branchUser=null){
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
    
    function get_manual_update_orders(){
        //$this->db->where('delivery_status','delivered');
	    $this->db->where('sell_type','service');
	    $this->db->where('crone','no');
	    $this->db->limit(30);
		$result = $this->db->get('manual_orders')->result_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;  
    
    }
    
     function update_cancel_by_orderid($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('manual_orders',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    function getAreaDetailsIn($ids){
		$this->db->select('area.*,tehsil.name as tehsil_name,districts.name as district_name,states.name as state_name');
		$this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->where_in('area.id',$ids);	
	    $result = $this->db->get('area')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;		
	}
    
 
}
?>