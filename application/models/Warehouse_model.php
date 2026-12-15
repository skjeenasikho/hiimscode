<?php

/**
 * Author: Amirul Momenin
 * Desc:Room Model
 */
class Warehouse_model extends CI_Model
{
    function __construct(){
        parent::__construct();
    }
	
	/** Get crm warhouse 
	 *@param $id - primary key to get record
	 *
     */
    function get_warehouse(){ 
     $result = $this->db->get('crm_warehouse')->result_array();
     //echo $this->db->last_query();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	 return $result;
    } 
    
    	/** Get crm warhouse 
	 *@param $id - primary key to get record
	 *
     */
    function get_warehouse_stock($id){
     $warehouse = $this->db->get_where('crm_warehouse',array('id'=>$id))->row_array();  
     if($warehouse){
     $this->db->select('crm_product_inventory.*,product.name,product.product_id,product.brand,product.category,product.cost,product.model_number,product.product_tax_code,product.name,product.is_active');
     $this->db->join('crm_master_products as product', 'product.sku=crm_product_inventory.sku', 'LEFT');
      $this->db->where('crm_product_inventory.warehouse_id',$warehouse['warehouse_id']);
     $result = $this->db->get('crm_product_inventory')->result_array();
     //echo $this->db->last_query();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	  return $result;
     }else{
      return false;
     }
    }
 
    /** Get crm master products
	 *@param $id - primary key to get record
	 *
     */
  function get_all_crm_master_products(){
        $this->db->select('mp.*, SUM(inv.quantity) as total');
        $this->db->from('crm_master_products as mp');
        $this->db->join('crm_product_inventory as inv', 'inv.sku = mp.sku', 'left');
        $this->db->where('mp.is_active', 'Y');
        $this->db->group_by('mp.sku');
        //$this->db->limit(5);
        $result = $this->db->get()->result_array();
        //echo $this->db->last_query();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
       }  
    
    function update_crm_master_products($product_id,$easyecomProductID){
        $params=array('easyecom_product_id'=>$easyecomProductID);
        $this->db->where('id',$product_id);
        $status = $this->db->update('crm_master_products',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;  
    }
    
    /** Get crm master products
	 *@param $id - primary key to get record
	 *
     */
    function get_warehouse_product_inventry($whid){
     $this->db->select('crm_product_inventory.*');
     $this->db->join('crm_master_products as product', 'product.sku=crm_product_inventory.sku', 'LEFT');
     $this->db->where('product.is_active','Y');
     $this->db->where('crm_product_inventory.warehouse_id',$whid);
     $this->db->limit(2);  
     $result = $this->db->get('crm_product_inventory')->result_array();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	 return $result;
    } 
    /** Get crm master products
	 *@param $id - primary key to get record
	 *
     */
     
     /** Get crm warhouse 
	 *@param $id - primary key to get record
	 *
     */
    function get_active_warehouse(){ 
     $this->db->where('active','yes');
     $this->db->where('api_status','yes');
     $result = $this->db->get('crm_warehouse')->result_array();
     //echo $this->db->last_query();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	 return $result;
    } 
    
    function get_crm_master_product($producID){
     $this->db->where('product_id',$producID);
     $result = $this->db->get('crm_master_products')->result_array();
	 //echo $this->db->last_query();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	 return $result;
    }
    
    function get_crm_product_id_by_sku($sku){
     $this->db->select('product_id');    
     $this->db->where('sku',$sku);
     $this->db->where('is_active','Y');
     $result = $this->db->get('crm_master_products')->row_array();
	 //echo $this->db->last_query();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	 return $result;
    }
	
	 /** function to add new crm product
	 *@param $params - data set to add record
	 *
     */
    function add_crm_product($params){
        $this->db->insert('crm_master_products',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
    /** function to update crm product
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_crm_product($sku,$params){
        $this->db->where('sku',$sku);
	    $status = $this->db->update('crm_master_products',$params);
		$db_error = $this->db->error();
		if(!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    // function to update pranch product
    function update_branch_product($product_id,$params){
        $this->db->where('product_id',$product_id);
	    $status = $this->db->update('medicine',$params);
		$db_error = $this->db->error();
		if(!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    /** function to get crm product inventory
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_crm_product_inventory(){
     $result = $this->db->get('crm_product_inventory')->result_array();
	 //echo $this->db->last_query();
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	 }
	 return $result;   
    }
	
	 /** function to add new crm product inventory
	 *@param $params - data set to add record
	 *
     */
    function add_crm_product_inventory($params){
        $this->db->insert('crm_product_inventory',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
        /** function to update crm product
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_crm_product_inventory($sku,$warehouse_id,$params){
        $this->db->where('sku',$sku);
        $this->db->where('warehouse_id',$warehouse_id);
	    $status = $this->db->update('crm_product_inventory',$params);
	  	$db_error = $this->db->error();
		if(!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
     public function easyecom_get_token($url=null,$method=null,$data=null){
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type:application/json'
            ));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $result=curl_exec ($ch);
        curl_close($ch);
        return $result;
    }
    
    public function easyecom_api_request($url=null,$method=null,$data=null,$token=null){
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type:application/json',
                'Authorization: Bearer ' . $token
            ));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $result=curl_exec ($ch);
        curl_close($ch);
        return $result;
    }
}
