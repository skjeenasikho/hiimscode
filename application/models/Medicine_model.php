<?php

/**
 * Author: Sandeep Kumar
 * Desc:Medicine Model
 */
class Medicine_model extends CI_Model
{
	protected $medicine = 'medicine';

    function __construct(){
        parent::__construct();
    }

    /** Get medicine by id
	 *@param $id - primary key to get record
	 *
     */
    function get_medicine($id){
        $result = $this->db->get_where('medicine',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all medicine
	 *
     */
    function get_all_medicine(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get all active medicine
*
 */
		function get_all_active_medicine(){
			$branchId=$this->session->userdata('login_branch');
			$this->db->where('is_active', 'Y');
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('medicine')->result_array();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


		/** Get all active medicines For Agents
		*
		 */
		function get_all_active_medicine_for_agents(){
			$branchId=$this->session->userdata('login_branch');
			$this->db->where('branch_id', 1);
			$this->db->where('is_active', 'Y');
			$this->db->where('is_product_mapped', 'Y');
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('medicine')->result_array();
				// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		}

	/** Get limit medicine
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_medicine(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get branch medicine list by branch id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_all_medicine($branch_id){
		$this->db->where('branch_id', $branch_id);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    /** Count medicine rows
	 *
     */
	function get_count_medicine(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
       $result = $this->db->from("medicine")->count_all_results();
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
    function add_medicine($params){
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
    function update_medicine($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('medicine',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete medicine
	 *@param $id - primary key to delete record
	 *
     */
    function delete_medicine($id){
        $status = $this->db->delete('medicine',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		/** Get patient medicine by branch id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_medicine($branch_id){
		$this->db->where('branch_id ', $branch_id);
		$this->db->where('quantity >', 0);
        $this->db->where('remaining_quantity >', 0);
        $this->db->where('is_active', 'Y');
        $this->db->where('is_product_mapped', 'Y');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('medicine')->result_array();
		// echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get patient medicine by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_medicine($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_medicine',array('patient_id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 /** Get patient room list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_medicine_list($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_medicine',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		 // function to add patient medicine
	    function add_patient_medicine($params){
        $this->db->insert('patient_medicine',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	// medicine availablity update
    function update_medicine_stock($data){
		if(!empty($data['medicine_id'])){
		  $medicine_id=$data['medicine_id'];
          $qty=$data['qty'];
		  $details=$this->get_medicine($medicine_id);
		  if($data['type']=='booked'){
		    $available=$details['remaining_quantity']-$qty;
		  }elseif($data['type']=='cancel'){
		    $available=$details['remaining_quantity']+$qty;
		 }
         $params=array('remaining_quantity'=>$available);
		 $this->db->where('id',$medicine_id);
         $status = $this->db->update('medicine',$params);
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		  return $status;
	   }else{
		 echo 'Error! Error Code please check perameter';
			exit;
	   }
    }

	 /** Get OPD patient room list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_medicine_list($id){
		$this->db->where('patient_type', 'opd');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_medicine',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

  /** function to add new medicine Stock
	 *
     */
    function add_medicine_stock($params){
        $this->db->insert('medicine_stock_details',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

  /** function to add get medicine Stock list by med id
	 *
     */
    function get_medicine_stock($medicine_id){
     	$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('medicine_stock_details',array('medicine_id'=>$medicine_id))->result_array();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get patient medicine list for billing
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_billing_medicine_list($id){
		$this->db->order_by('id', 'desc');
		$this->db->where('medicine_type!=', 'outside');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', NULL);
		$this->db->where('order_id', NULL);
	    $result = $this->db->get_where('patient_medicine',array('patient_id'=>$id))->result_array();
		//echo $this->db->last_query(); //die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get patient medicine list for billing
	 *@param $id - primary key to get record
	 *
     */
//     function get_patient_detail_with_medicine_list($patient_id){
// 		$this->db->select('patient_medicine.*, medicine.product_id,medicine.name,medicine.prodcode,medicine.price,medicine.hsn_code,medicine.gst_rate,medicine.barcode_applicable');
// 		$this->db->join('medicine', 'medicine.id=patient_medicine.medicine_id', 'left');
// 		$this->db->where('patient_medicine.medicine_type!=', 'outside');
// 		$this->db->where('patient_medicine.status', 'completed');
// 		$this->db->where('patient_medicine.invoice_id', NULL);
// 		$this->db->where('patient_medicine.order_id', NULL);
// 		$this->db->where('patient_medicine.patient_id', $patient_id);
// 		$this->db->order_by('patient_medicine.id', 'desc');
// 	    $result = $this->db->get('patient_medicine')->result_array();
// 		//echo $this->db->last_query();
// 		$db_error = $this->db->error();
// 		if (!empty($db_error['code'])){
// 			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
// 			exit;
// 		}
// 		return $result;
//     }
    
    function get_patient_detail_with_medicine_list($patient_id, $isNonMedicine = 0){
		$this->db->select('patient_medicine.*, medicine.product_id,medicine.name,medicine.prodcode,medicine.price,medicine.hsn_code,medicine.gst_rate,medicine.barcode_applicable');
		$this->db->join('medicine', 'medicine.id=patient_medicine.medicine_id', 'left');
		$this->db->where('patient_medicine.medicine_type!=', 'outside');
		$this->db->where('patient_medicine.status', 'completed');
		$this->db->where('patient_medicine.invoice_id', NULL);
		$this->db->where('patient_medicine.order_id', NULL);
		$this->db->where('patient_medicine.patient_id', $patient_id);
		$this->db->where('medicine.isNonWallet', $isNonMedicine);
		$this->db->order_by('patient_medicine.id', 'desc');
	    $result = $this->db->get('patient_medicine')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function getPatientSelectedMedicine($id){
		$this->db->select('*, medicine.name as medicine_name, medicine.isNonWallet, patient_medicine.created_at as patient_medicine_date');
		$this->db->where('medicine_type!=', 'outside');
		$this->db->where('status', 'completed');
		$this->db->where('invoice_id', NULL);
		$this->db->where('patient_medicine.order_id', NULL);
		$this->db->join('medicine', 'medicine.id = patient_medicine.medicine_id', 'inner');
		$this->db->order_by('patient_medicine.id', 'desc');
	    $result = $this->db->get_where('patient_medicine',array('patient_id'=>$id))->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function getPatientSelectedMedicineByInvoice($id){
		$this->db->select('*, medicine.name as medicine_name, medicine.isNonWallet, patient_medicine.created_at as patient_medicine_date');
		$this->db->where('medicine_type!=', 'outside');
		$this->db->where('status', 'completed');
		$this->db->where('patient_medicine.invoice_id', $id);
		$this->db->join('medicine', 'medicine.id = patient_medicine.medicine_id', 'inner');
		$this->db->order_by('patient_medicine.id', 'desc');
	    $result = $this->db->get('patient_medicine')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/** Get opd patient medicine list for billing
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_detail_with_medicine_list($patient_id){
		$this->db->where('medicine_type!=', 'outside');
		$this->db->where('invoice_id', NULL);
		$this->db->where('order_id', NULL);
		$this->db->where('patient_type', 'opd');
		$this->db->where('status', 'completed');
		$this->db->order_by('id', 'desc');
	    $result = $this->db->get_where('patient_medicine',array('patient_id'=>$patient_id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get patient medicine by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_medicine_byid($id){
        $result = $this->db->get_where('patient_medicine',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	   /** function to update medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_medicine($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_medicine',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }


		   /** function to delete patient medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function remove_patient_medicine($id){
        //$this->db->where('id',$id);
        $status = $this->db->delete('patient_medicine',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }




		/** Get limit medicine
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_dashboard_patient_medicine(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('patient_open_free_medicine.*, appointment.patient_id as apt_id,appointment.branch_id as apt_branch,patient.patient_id as pt_id,patient.branch_id as pt_branch');
		$this->db->join('appointment', 'appointment.id=patient_open_free_medicine.patient_id', 'left');
		$this->db->join('patient', 'patient.id=patient_open_free_medicine.patient_id', 'left');
		$this->db->where('patient_open_free_medicine.status', 'pending');
		$this->db->group_start();
        $this->db->where('appointment.status', 'active');
		$this->db->or_where('patient.status', 'active');
		$this->db->group_end();
		if($branchId>0){
		  $this->db->group_start();
		  $this->db->where('appointment.branch_id', $branchId);
          $this->db->or_where('patient.branch_id', $branchId);
          $this->db->group_end();
		}
		$this->db->order_by('patient_open_free_medicine.created_at', 'DESC');
        $this->db->group_by('patient_open_free_medicine.patient_id');
		$result1 = $this->db->get('patient_open_free_medicine')->result_array();


		$branchId=$this->session->userdata('login_branch');
		$this->db->select('patient_medicine.*, appointment.patient_id as apt_id,appointment.branch_id as apt_branch,patient.patient_id as pt_id,patient.branch_id as pt_branch');
		$this->db->join('appointment', 'appointment.id=patient_medicine.patient_id', 'left');
		$this->db->join('patient', 'patient.id=patient_medicine.patient_id', 'left');
		$this->db->where('patient_medicine.status', 'pending');
		$this->db->where('patient_medicine.medicine_type!=', 'outside');
		$this->db->group_start();
        $this->db->where('appointment.status', 'active');
		$this->db->or_where('patient.status', 'active');
		$this->db->group_end();
		if($branchId>0){
		  $this->db->group_start();
		  $this->db->where('appointment.branch_id', $branchId);
          $this->db->or_where('patient.branch_id', $branchId);
          $this->db->group_end();
		}
		$this->db->order_by('patient_medicine.created_at', 'DESC');
        $this->db->group_by('patient_medicine.patient_id');
		$result2 = $this->db->get('patient_medicine')->result_array();

		$array_merged = array_merge($result1, $result2);

		$array_unique = array_unique(array_column($array_merged, 'patient_id'));
		$result = array_intersect_key($array_merged, $array_unique);

		//echo $this->db->last_query();
		//echo "<pre>";
		//print_r($result);
		//die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		   /** function to update medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_pateitn_medicine_order($params){
        $this->db->where('patient_id',$params['patient_id']);
		$this->db->where('product_id',$params['product_id']);
		$this->db->where('status','completed');
		$this->db->where('invoice_id', NULL);
		$this->db->where('order_id', NULL);
		$updParams=array("invoice_id" => $params['invoice_id'],"order_id" => $params['order_id']);
        $status = $this->db->update('patient_medicine',$updParams);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }



	/** Get medicine unique category list from medicine table
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_medicine_category($branchId){
		$this->db->where('branch_id',$branchId);
		$this->db->select('category');
        $this->db->distinct();
		$this->db->group_by('category');
        $result = $this->db->get('medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	/** Add open free medicine for hiims patient
	 *@param $id - primary key to get record
	 *
     */
	function add_open_free_medicine($params){
		if(!empty($params)){
		foreach($params as $medData){
		$this->db->where('branch_id ', $medData['branch_id']);
		$this->db->where('medicine_id ', $medData['medicine_id']);
		$this->db->where('product_id ', $medData['product_id']);
		$this->db->order_by('id', 'desc');
		$getOpenMed = $this->db->get("open_free_medicine")->row_array();
		 if(!empty($getOpenMed)){
		  $this->db->where('branch_id ', $medData['branch_id']);
		  $this->db->where('medicine_id ', $medData['medicine_id']);
		  $this->db->where('product_id ', $medData['product_id']);
		  $totalQty=$getOpenMed['remaining_quantity']+$medData['quantity'];
		  $updParams=array('quantity'=>$totalQty,'remaining_quantity'=> $totalQty);
		  $this->db->update('open_free_medicine',$updParams);
		  $result='updated';
		 }else{
          $instParams=array("branch_id" =>$medData['branch_id'], "medicine_id" =>$medData['medicine_id'], "product_id" =>$medData['product_id'], "name" =>$medData['name'], "prodcode" =>$medData['prodcode'], "quantity" =>$medData['quantity'], "remaining_quantity" =>$medData['remaining_quantity']);
		  $this->db->insert('open_free_medicine',$instParams);
          $result=$this->db->insert_id();
		 }
		}
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
		}

	}

	/** Get patient free medicine list by branch id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_free_medicine($branch_id){
		$this->db->where('branch_id ', $branch_id);
		$this->db->where('quantity >', 0);
        $this->db->where('remaining_quantity >', 0);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('open_free_medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get open free medicine by id
	 *@param $id - primary key to get record
	 *
     */
    function get_open_medicine($id){
        $result = $this->db->get_where('open_free_medicine',array('medicine_id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Add open free medicine to patient account
	 *@param $id - primary key to get record
	 *
     */
	function add_open_patient_medicine($params){
	  $this->db->insert('patient_open_free_medicine',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

		/** Get patient open free medicine by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_open_medicine($id){
        $result = $this->db->get_where('patient_open_free_medicine',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

			 /** Get patient open medicine list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_open_medicine_list($id){
		$this->db->select('patient_open_free_medicine.*,doctor.name as doctor_name');
		$this->db->join('doctor', 'doctor.id=patient_open_free_medicine.doctor_id', 'left');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_open_free_medicine',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	//open free medicine availablity update
    function update_opent_medicine_stock($data){
		if(!empty($data['open_medicine_id'])){
		  $medicine_id=$data['open_medicine_id'];
          $qty=$data['qty'];
		  $medDetails=$this->get_open_medicine_byid($medicine_id);
		  $available=$medDetails['remaining_quantity']-$qty;
          $params=array('remaining_quantity'=>$available);
		  $this->db->where('id',$medicine_id);
          $status = $this->db->update('open_free_medicine',$params);
		  //echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		  return $status;
	   }else{
		 echo 'Error! Error Code please check perameter';
			exit;
	   }
    }

		//open free medicine revert stock
    function revert_update_opent_medicine_stock($data){
		if(!empty($data['open_medicine_id'])){
		  $medicine_id=$data['open_medicine_id'];
          $qty=$data['qty'];
		  $medDetails=$this->get_open_medicine($medicine_id);
		  $available=$medDetails['remaining_quantity']+$qty;
          $params=array('remaining_quantity'=>$available);
		  $this->db->where('medicine_id',$medicine_id);
          $status = $this->db->update('open_free_medicine',$params);
		  $db_error = $this->db->error();
		   if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		   }
		   return $status;
	   }else{
		 echo 'Error! Error Code please check perameter';
			exit;
	   }
    }


	/** Get  medicine by product id
	 *@param $id - primary key to get record
	 *
     */
    function get_medicine_by_product_id($product_id){
        $result = $this->db->get_where('medicine',array('product_id'=>$product_id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	   /** function to update open medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_open_medicine($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_open_free_medicine',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function get_open_free_medicine($medicine_id,$product_id){
	    $this->db->where('medicine_id',$medicine_id);
		$this->db->where('product_id',$product_id);
        $result = $this->db->get('open_free_medicine')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

		function update_open_free_medicine($id,$params){
	    $this->db->where('id',$id);
	    $status = $this->db->update('open_free_medicine',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	    /** function to delete medicine
	 *@param $id - primary key to delete record
	 *
     */
    function patient_opent_medicine_delete($id){
        $status = $this->db->delete('patient_open_free_medicine',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	  function get_open_medicine_byid($id){
        $result = $this->db->get_where('open_free_medicine',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get branch active medicine list
	 *@param $id - primary key to get record
	 *
     */
    function get_branch_active_medicine($branch_id){
		$this->db->where('branch_id', $branch_id);
	    $this->db->where('is_active', 'Y');
	    $this->db->where('is_product_mapped', 'Y');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('medicine')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		/** Get limit medicine for Notification
 *@param $limit - limit of query , $start - start of db table index to get query
 *
	 */
	function get_dashboard_patient_medicine_notification(){
	$branchId=$this->session->userdata('login_branch');
	$this->db->select('patient_open_free_medicine.*, appointment.patient_id as apt_id,appointment.branch_id as apt_branch,patient.patient_id as pt_id,patient.branch_id as pt_branch');
	$this->db->join('appointment', 'appointment.id=patient_open_free_medicine.patient_id', 'left');
	$this->db->join('patient', 'patient.id=patient_open_free_medicine.patient_id', 'left');
	$this->db->where('patient_open_free_medicine.status', 'pending');
	$this->db->group_start();
			$this->db->where('appointment.status', 'active');
	$this->db->or_where('patient.status', 'active');
	$this->db->group_end();
	if($branchId>0){
		$this->db->group_start();
		$this->db->where('appointment.branch_id', $branchId);
				$this->db->or_where('patient.branch_id', $branchId);
				$this->db->group_end();
	}
	$this->db->where('patient_open_free_medicine.created_at >=', date('Y-m-d')." 00:00:00");
	$this->db->where('patient_open_free_medicine.created_at <=', date('Y-m-d')." 23:59:59");
	$this->db->order_by('patient_open_free_medicine.created_at', 'DESC');
			$this->db->group_by('patient_open_free_medicine.patient_id');
	$result1 = $this->db->get('patient_open_free_medicine')->result_array();
	// echo $this->db->last_query();

	$branchId=$this->session->userdata('login_branch');
	$this->db->select('patient_medicine.*, appointment.patient_id as apt_id,appointment.branch_id as apt_branch,patient.patient_id as pt_id,patient.branch_id as pt_branch');
	$this->db->join('appointment', 'appointment.id=patient_medicine.patient_id', 'left');
	$this->db->join('patient', 'patient.id=patient_medicine.patient_id', 'left');
	$this->db->where('patient_medicine.status', 'pending');
	$this->db->where('patient_medicine.medicine_type!=', 'outside');
	$this->db->group_start();
			$this->db->where('appointment.status', 'active');
	$this->db->or_where('patient.status', 'active');
	$this->db->group_end();
	if($branchId>0){
		$this->db->group_start();
		$this->db->where('appointment.branch_id', $branchId);
				$this->db->or_where('patient.branch_id', $branchId);
				$this->db->group_end();
	}
	$this->db->where('patient_medicine.created_at >=', date('Y-m-d')." 00:00:00");
	$this->db->where('patient_medicine.created_at <=', date('Y-m-d')." 23:59:59");
	$this->db->order_by('patient_medicine.created_at', 'DESC');
			$this->db->group_by('patient_medicine.patient_id');
	$result2 = $this->db->get('patient_medicine')->result_array();

	$array_merged = array_merge($result1, $result2);
	$array_unique = array_unique(array_column($array_merged, 'patient_id'));
	$result = array_intersect_key($array_merged, $array_unique);
	// echo $this->db->last_query();
	//echo "<pre>";
	//print_r($result);
	//die;
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
	}


	/** Get count remaining Quantity of medicine for Notification
 *@param $limit - limit of query , $start - start of db table index to get query
 *
	 */
	 function countRemainingQuantityOfMedicineForNotification(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
			$this->db->where('branch_id', $branchId);
		}
		$this->db->where('remaining_quantity <', 10);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('medicine')->result_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	 }


	 function get_opd__medicine_list_patient_detail($id){
			 $this->db->select('count(*) as total, patient_medicine.*,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code,branch.phone_number,registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.state as patient_state,registration.contact_number,registration.pin_code as patient_pin_code,registration.patient,appointment.patient_id,registration.gender,registration.contact_number,registration.email_address,registration.address,patient_medicine.remark,doctor.name,doctor.address as doctor_address,doctor.email,doctor.phone,registration.age,appointment.uhid');
			 $this->db->join('appointment', 'appointment.id=patient_medicine.patient_id', 'LEFT');
			 $this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
			 $this->db->join('registration', 'registration.uhid=appointment.uhid', 'LEFT');
			 $this->db->join('doctor', 'doctor.id=patient_medicine.doctor_id', 'LEFT');
			 $this->db->where('patient_medicine.patient_id', $id);
			 $this->db->where('patient_medicine.status', 'completed');
		 	 $this->db->where('patient_medicine.patient_type', 'opd');
		 	 $this->db->group_by('patient_medicine.medicine_id');
			 $result = $this->db->get('patient_medicine')->row_array();
		 // echo $this->db->last_query();
			 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
		 }
	 	 return $result;
	 }
	 
   function refund_order_stock_update($branch_id,$product_id){
        $medicine = $this->db->get_where('medicine',array('branch_id'=>$branch_id,'product_id'=>$product_id))->row_array();
        if($medicine){
        $qty=$medicine['quantity']+1;
		$quantity=$medicine['remaining_quantity']+1;
        $this->db->where('product_id',$product_id);
        $this->db->where('branch_id',$branch_id);
        $params=array('remaining_quantity'=>$quantity,'quantity'=>$qty);
        $result = $this->db->update('medicine',$params);
      	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
        }else{
          $result=false;
        }
		return $result;    
	 }

	function getPatientMedicine($uhid){
		$result = $this->db->select('order_product.*, SUM(order_product.quantity) as total_quantity')->join('order_product', 'order_product.order_id = orders.id', 'left')
			->where(['orders.patient_uhid' => $uhid, 'delivery_status' => 'delivered' ])
			->group_by(['order_product.medicine_id', 'orders.id'])
			->get('orders')->result();
			$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_branch_medicine_whqty($branch_id){
	    $this->db->select('medicine.*, crm_product_inventory.quantity as crm_quantity');
	    $this->db->join('crm_product_inventory', 'crm_product_inventory.sku = medicine.prodcode', 'left');     
		$this->db->where('medicine.branch_id ', $branch_id);
	    $this->db->where('medicine.is_active', 'Y');
        $this->db->where('crm_product_inventory.quantity >', 4);
        $this->db->where('crm_product_inventory.warehouse_id', 'ZIRAKPUR.BASEMENT');
		$this->db->order_by('medicine.id', 'desc');
		$result = $this->db->get('medicine')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** Get patient room list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_detail_medicine_list($id){
		$this->db->select('patient_medicine.*, doctor.name as doctor_name, nurse.name as nurse_name');
	    $this->db->join('doctor', 'doctor.id = patient_medicine.doctor_id', 'left');     
		$this->db->join('nurse', 'nurse.id = patient_medicine.room_attendant_id', 'left');     
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_medicine',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

			 /** Get patient open medicine list by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_detail_open_medicine_list($id){
		$this->db->select('patient_open_free_medicine.*,doctor.name as doctor_name');
		$this->db->join('doctor', 'doctor.id=patient_open_free_medicine.doctor_id', 'left');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_open_free_medicine',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function getPatientInvoiceSelectedMedicine($id){
		$this->db->select('*, patient_medicine.id as patient_medicine_id,medicine.name as medicine_name, medicine.isNonWallet, patient_medicine.created_at as patient_medicine_date');
		$this->db->where('medicine_type!=', 'outside');
		$this->db->where('status', 'completed');
		//$this->db->where('invoice_id', $id);
		$this->db->where('patient_medicine.order_id', NULL);
		$this->db->join('medicine', 'medicine.id = patient_medicine.medicine_id', 'inner');
		$this->db->order_by('patient_medicine.id', 'desc');
	    $result = $this->db->get_where('patient_medicine',array('invoice_id'=>$id))->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** 
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_invoice_medicine_list($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_medicine',array('invoice_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_patient_detail_with_tpa_medicine_list($invoice_id, $isNonMedicine = 0){
		$this->db->select('patient_medicine.*, medicine.product_id,medicine.name,medicine.prodcode,medicine.price,medicine.hsn_code,medicine.gst_rate,medicine.barcode_applicable');
		$this->db->join('medicine', 'medicine.id=patient_medicine.medicine_id', 'left');
		$this->db->where('patient_medicine.medicine_type!=', 'outside');
		$this->db->where('patient_medicine.status', 'completed');
		$this->db->where('patient_medicine.order_id', NULL);
		$this->db->where('patient_medicine.invoice_id', $invoice_id);
		$this->db->where('medicine.isNonWallet', $isNonMedicine);
		$this->db->order_by('patient_medicine.id', 'desc');
	    $result = $this->db->get('patient_medicine')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function delete_softdeleted_medicine($invoice_id)
	{
		if (!$invoice_id) {
			return false;
		}
		$this->db->where('invoice_id', $invoice_id);
		$this->db->where('status', 'softdelete');
		$result = $this->db->delete('patient_medicine');
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
    

}
