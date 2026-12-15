<?php

/**
 * Author: Amirul Momenin
 * Desc:Package Model
 */
class Package_model extends CI_Model
{
	protected $package = 'package';
	protected $patient_package = 'patient_package';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get package by id
	 *@param $id - primary key to get record
	 *
     */
    function get_package($id){
        $result = $this->db->get_where('package',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all package
	 *
     */
    function get_all_package(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit package
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_package(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}	
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count package rows
	 *
     */
	function get_count_package(){
       $result = $this->db->from("package")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** function to add new package
	 *@param $params - data set to add record
	 *
     */
    function add_package($params){
        $this->db->insert('package',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update package
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_package($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('package',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
    /** function to delete package
	 *@param $id - primary key to delete record
	 *
     */
    function delete_package($id){
        $status = $this->db->delete('package',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	
	   /** Get branch package
	 *
     */
    function get_branch_package($branch_id){
		$this->db->where('branch_id', $branch_id);
		$this->db->where('status', 'active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	   /** Get branch package
	 *
     */
    function get_branch_package_new($branch_id){
		$this->db->select('p.id, p.package, p.price, pd.room_rent, pd.doc_consultancy, pd.therapy');
		$this->db->join('package_details pd', 'pd.package_id = p.id');
		$this->db->where('branch_id', $branch_id);
		$this->db->where('package_type', 1);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('package p')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	   /** Get branch package
	 *
     */
    function get_patient_package($patient_id){ 
		 $this->db->where('patient_id', $patient_id);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
	    /** function to add patient package
	 *@param $params - data set to add record
	 *
     */
    function add_patient_package($params){
        $this->db->insert('patient_package',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	    /** function to add patient package details ( days summary )
	 *@param $params - data set to add record
	 *
     */
    function add_patient_package_details(int $id, array $days)
	{
		foreach ($days as $day => $services) {

			$data = [
				'patient_package_id'    => $id,
				'day'                   => $day,
				'room_rent'             => $services['room_rent'] ?? 0,
				'room_rent_price'       => $services['room_rent_price'] ?? 0,
				'doc_consultancy'       => $services['doc_consultancy'] ?? 0,
				'doc_consultancy_price' => $services['doc_consultancy_price'] ?? 0,
				'therapy'               => $services['therapy'] ?? 0,
				'therapy_price'         => $services['therapy_price'] ?? 0,
			];

			$this->db->insert('patient_package_details', $data);

			$db_error = $this->db->error();

			if (!empty($db_error['code'])) {
				return false;
			}
		}

		return true;
	}

	function add_to_patient_services($id, $patient_id, $uhid, $branch_id, $doctor_id, $user_id, $group_id)
	{
		$days = $this->db->select('p.service_id, s.product_id, s.name AS service_name, s.prodcode,
			s.hsn_code, s.category, s.sub_category, ppd.day,
			IF(ppd.room_rent = 1, ppd.room_rent_price, 0) AS room_rent_price,
			IF(ppd.doc_consultancy = 1, ppd.doc_consultancy_price, 0) AS doc_consultancy_price,
			IF(ppd.therapy = 1, ppd.therapy_price, 0) AS therapy_price')
			->join('patient_package_details ppd', 'ppd.patient_package_id = pp.id')
			->join('package p', 'p.id = pp.package_id')
			->join('services s', 's.id = p.service_id')
			->where('pp.id', $id)
			->order_by('ppd.day', 'ASC')
			->get('patient_package pp')->result_array();

		foreach ($days as $services) {
			$service_price =
				(float) $services['room_rent_price'] +
				(float) $services['doc_consultancy_price'] +
				(float) $services['therapy_price'];
				
			$data = [
				'patient_id'    	  => $patient_id,
				'uhid'		    	  => $uhid,
				'branch_id'	    	  => $branch_id,
				'doctor_id'	    	  => $doctor_id,
				'service_id'    	  => $services['service_id'],
				'product_id'    	  => $services['product_id'],
				'service_name'  	  => $services['service_name'] . " (Day {$services['day']})",
				'service_price' 	  => $service_price,
				'time_slot'			  => date('Y-m-d H:i:s'),
				'prodcode' 			  => $services['prodcode'],
				'hsn_code' 			  => $services['hsn_code'],
				'service_category' 	  => $services['category'],
				'service_subcategory' => $services['sub_category'],
				'patient_type' 		  => 'ipd',
				'status'	 		  => 'completed',
				'track' 	 		  => '0',
				'added_by' 	 		  => $user_id,
				'group_id' 	 		  => $group_id,
			];

			$this->db->insert('patient_services', $data);
		}

		return true;
	}
	
	/** Get patient package with details
	 *
     */
    function get_patient_package_with_detail($patient_id){ 
	    //$this->db->select('patient_package.*, package.package as package_name,package.price,package.day');
		//$this->db->join('package', 'package.id=patient_package.package_id', 'left');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id', NULL);
	    $this->db->order_by('id', 'desc');
	    $result = $this->db->get('patient_package')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
	 /** Get branch package
	 *
     */
    function get_patient_package_byid($id){ 
		$this->db->where('id', $id);
        $result = $this->db->get('patient_package')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	 /** function to update package
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_package($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_package',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	/** function to update package
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function disable_patient_package($patient_id,$params){
	    $this->db->where('patient_id',$patient_id);
		$this->db->where('status','active');
        $status = $this->db->update('patient_package',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
		 /** Get branch package
	 *
     */
    function get_patient_package_by_invoice_id($id){ 
		$this->db->where('invoice_id', $id);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get patient active package
	 *
     */
    function get_patient_active_package($patient_id){ 
		 $this->db->where('patient_id', $patient_id);
		 $this->db->where('status', 'active');
		 $this->db->where('invoice_id', NULL);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	   /** Get branch package
	 *
     */
    function get_patient_detail_package($patient_id){
		$this->db->select('patient_package.*, doctor.name as doctor_name');
		$this->db->join('doctor', 'doctor.id=patient_package.doctor_id', 'left'); 
		$this->db->where('patient_id', $patient_id);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_package')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
}
