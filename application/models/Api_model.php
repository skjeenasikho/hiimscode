<?php
defined('BASEPATH') OR exit('No direct script access allowed');   
Class Api_model extends CI_Model {
    
	  /**
     * Get All Data from this method.
     *
     * @return Response
    */
    public function __construct() {
       parent::__construct();
       //$this->load->database();
    }
       
    /**
     * Get All Data from this method.
     *
     * @return Response
    */
	public function get_doctor()
	{
		 $result = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
       
	}
		function get_all_branch(){
		$this->db->select('id, name, pin_code'); 
		$this->db->where('branch_status','active');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('branch')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function get_country(){
		$this->db->select('id, country'); 
		$result = $this->db->get('country')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_state($country_id){
		$this->db->select('id, name'); 
		$this->db->where('country_id',$country_id);
		$result = $this->db->get('states')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_city($state_id){
		$this->db->select('id, name'); 
		$this->db->where('state_id',$state_id);
		$result = $this->db->get('districts')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_tehsil($district_id){
		$this->db->select('id, name'); 
		$this->db->where('district_id',$district_id);
		$result = $this->db->get('tehsil')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_area($tehsil_id){
		$this->db->select('id, name'); 
		$this->db->where('tehsil_id',$tehsil_id);
		$result = $this->db->get('area')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	public function get_detail_by_pincode($pincode){
	    $this->db->select('area.*, tehsil.name as tehsil_name,districts.id as district_id,districts.name as districts_name,states.id as state_id,states.name as state_name');
	    $this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->where('area.pincode', $pincode);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('area')->result_array();
		
		if(!empty($pinCodeArr)){
		   $finalArray				=	array();
		   $finalArray['area']		=	$pinCodeArr;
		   $districtsArry			=	$this->get_districts_by_state_id($pinCodeArr[0]['state_id']);
		   $tehsilArry				=	$this->get_tehsil_by_district_id($pinCodeArr[0]['district_id']);
		   $finalArray['districts']	=	$districtsArry;
		   $finalArray['tehsil']	=	$tehsilArry;
		   return $finalArray;
		}
    }

	

	public function get_districts_by_state_id($state_id){
	    $this->db->select('districts.*');
	 	$this->db->where('state_id', $state_id);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('districts')->result_array();
		return $pinCodeArr;
    }

	public function get_tehsil_by_district_id($district_id){
	    $this->db->select('tehsil.*');
	 	$this->db->where('district_id', $district_id);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('tehsil')->result_array();
		return $pinCodeArr;
    }

	public function get_area_by_pincode($pinCode){
	  	$this->db->where('pincode', $pinCode);
		$this->db->order_by('id', 'asc');
   	    $result = $this->db->get('area')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	public function get_diagnosis_subcategory($diagnosisCategory){
		 $this->db->where('parent_id',$diagnosisCategory);
		 $this->db->order_by('id', 'ASC');
		 $result = $this->db->get('diagnosis')->result_array();
		 return $result;
	}
    
    function exist_prebooking($source_uuid){
		$this->db->where('source_uuid', $source_uuid);
		$query = $this->db->get('pre_booking');
		$row_count = $query->num_rows();
	
		return $row_count;
	}
	
    function exist_registration($source_uuid){
		$this->db->where('source_uuid', $source_uuid);
		$query = $this->db->get('registration');
		$row_count = $query->num_rows();
	
		return $row_count;
	}

	function get_exist_registration($sfid) {
		$this->db->where('saleforce_registrationid', $sfid);
		$query = $this->db->get('registration', 1); 

		return $query->row(); 
	}
	
	
	function update_prebooking($source_uuid,$params){
        $this->db->where('source_uuid',$source_uuid);
        $status = $this->db->update('pre_booking',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
  
    public function expireAppVoucher($data){ 
      $url = 'https://app.bodyshudhi.com/api/v1/expireVoucher';
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
      curl_setopt($ch, CURLOPT_TIMEOUT, 30);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
      curl_setopt($ch, CURLOPT_URL, $url);
	  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
	  curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      'Content-Type: application/json',
      'Content-Length: ' . strlen(json_encode($data))
      ));
      $chResult=curl_exec ($ch);
      curl_close($ch);
      $result = json_decode($chResult);
      return $result->success;
    
  }
  
  function CreateEasyEcomOrder($data){
     $this->db->insert('crm_order_list',$data);
       //echo $this->db->last_query();
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    } 
    
     function UpdateEasyEcomOrder($easyOrderID,$data){
       $this->db->where('easyecom_order_id',$easyOrderID);   
       $result=$this->db->update('crm_order_list',$data);
      	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
     }  
    
    function getEasyEcomOrderExist($EasyOrderID){
         $this->db->where('easyecom_order_id',$EasyOrderID);
		 $result = $this->db->get('crm_order_list')->row_array();
		 return $result;
    }
    
    function get_last_order_contact_bybranch($branchID){
         $this->db->select('contact_no');
         $this->db->where('branch_id',$branchID);
		 $this->db->order_by('id', 'desc');
		 $this->db->limit(1);
		 $result = $this->db->get('orders')->row_array();
		 return $result['contact_no'];
    }

	/*--- Helpdesk Api ---*/
	
	function get_all_branchs(){
		$this->db->where('branch_status','active');
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function get_all_beds(){
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('beds')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function get_all_buildings(){
	    $this->db->order_by('id', 'asc');
        $result = $this->db->get('building')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function get_rooms_detail(){
		
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	function getAllHiimsPatients(){
		
		$this->db->where('type','ipd');
		$this->db->where('type !=', '');
		$this->db->where('status','active');
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		
    }
	
	function getAllHiimsPatientRooms(){
	
		$this->db->order_by('id', 'asc');
        $result = $this->db->get('patient_room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function update_order_delivery_status($payload){ 
		$this->db->where('id',$payload['sales_id']);
		$this->db->where('response_id',$payload['order_number']);
	    $checkResult = $this->db->get('orders')->row_array();
		if(!empty($checkResult)){ 
			  if($checkResult['delivery_status']=='cancelled' || $checkResult['delivery_status']=='RTO'){
			   $delStatus=$checkResult['delivery_status'];	
			   $status['message']="Order is already $delStatus";
               $status['order']['number']=$checkResult['response_id'];
               $status['status']=false;			   
			   }else{
			   $this->db->where('id',$payload['sales_id']);
			   $this->db->where('response_id',$payload['order_number']);
			   $orderDetail=array('delivery_status'=>$payload['status'],'delivery_remark'=>$payload['remark']);
			   $this->db->update('orders',$orderDetail);
			   $delStatus=$payload['status'];
			   $status['message'] = "Order $delStatus Successfully";
			   $status['order']['number']=$payload['order_number'];
			   $status['status']=true;
			  }
		}else{
		    $status['message']="No Order Found";
			$status['order']['number']=$payload['order_number'];
			$status['status']=false;
		}		
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
		
	}

	  function update_parking_order($payload){ 
		$this->db->where('id',$payload['sale_id']);
	    $checkResult = $this->db->get('orders')->row_array();
	  
		if(!empty($checkResult)){ 
		
			   $this->db->where('id',$payload['sale_id']);
			   $orderDetail=array('response_id'=>$payload['order_id'],'remark'=>$payload['remark'],'reponse_message'=>$payload['remark'],'delivery_status'=>'New Order','status'=>1);
			   $this->db->update('orders',$orderDetail);
			   $status['message'] = "Parking Order update Successfully";
			   $status['order']['response_id']=$payload['order_id'];
			   $status['order']['number']=$payload['order_id'];
			   $status['status']=true;
			  
		}else{
		    $status['message']="No Order Found";
			$status['order']['number']=$payload['order_number'];
			$status['status']=false;
		}		
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
		
	}
  
  
}