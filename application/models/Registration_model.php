<?php

/**
 * Author: Sandeep Kumar
 * Desc:Registration Model
 */
class Registration_model extends CI_Model
{
	protected $registration = 'registration';
    function __construct(){
        parent::__construct();		
    }
	
    /** Get registration by id
	 *@param $id - primary key to get record
	 *
     */
	function getPatientPrescriptionPad($id){
		$result = $this->db->select('registration.*, appointment.branch_id as opdBranchId,appointment.blood_pressure as bp,appointment.sugar_level as sl,appointment.id as opdId')
						->from('registration')
						->join('appointment', 'appointment.patient_id = registration.id', 'left')
						->where('registration.id', $id)
						->order_by('appointment.id', 'desc')
						->get()
						->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_patient_registration($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('registration',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	
    /** function to add new registration
	 *@param $params - data set to add record
	 *
     */
    function add_registration($params){
        $this->db->insert('registration',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update appointment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_registration($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('registration',$params);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	 /** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
     */
    function get_exist_registration($contactNumber){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('registration.*, patient.id as patient_id, patient.status as patient_status, patient.type as patient_admit_type');
		$this->db->join('patient', 'patient.uhid=registration.uhid', 'left');
		$this->db->where('registration.contact_number',$contactNumber);
		$this->db->where('registration.branch_id',$branchId);
		$this->db->order_by('registration.id', 'desc');
		$result = $this->db->get('registration')->row_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
	 /** function to add patient referral
	 *@param $params - data set to add record
	 *
     */
    function add_patient_referral($params){
        $this->db->insert('patient_referral',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	/** function to get patient referral
	 *@param $params - data set to add record
	 *
     */
    function get_patient_referral($uhid){
		 $this->db->select('patient_referral.*,doctor.id ,doctor.name as doctor_name');
		 $this->db->join('doctor', 'doctor.id=patient_referral.doctor_id', 'left');
         $result = $this->db->get_where('patient_referral',array('uhid'=>$uhid))->row_array();
		 $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
 function get_branch_last_uhid($branchId){

	

	    // $this->db->select('SUBSTRING(uhid,5) as hid','uhid');
		// $this->db->where('branch_id',$branchId);	
	    // $this->db->order_by('id', 'desc');
		// $this->db->limit(1);
        // $result = $this->db->get('registration')->row_array();

		$this->db->where('branch_id', $branchId);
        $this->db->like('created_at', '0000-00-00 00:00:00');
        $query = $this->db->get('registration');
        
        $rows = $query->result();
        
        if(!empty($rows)){
            foreach($rows as $row){
                $this->db->where('id', $row->id);
                $this->db->update('registration', [
                    'created_at' => $row->updated_at
                ]);
            }
        }
        
		$crYear = date('Y');
		$this->db->select("MAX(CAST(SUBSTRING(registration.uhid, 5) AS UNSIGNED)) AS uhid, branch.branch_code");
			$this->db->from('registration');
			$this->db->join('branch', 'branch.id = registration.branch_id', 'left');
			$this->db->where('registration.branch_id', $branchId);
			$this->db->like('registration.uhid', $crYear, 'before');
            $this->db->order_by("CAST(SUBSTRING(registration.uhid, 5, LENGTH(registration.uhid) - 8) AS UNSIGNED)","DESC",false);
			$this->db->limit(1);
			$result = $this->db->get()->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['branch_code'].$result['uhid'];	
		
	}
	
	    /** Get all country
	 *
     */
    function get_all_country(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('country')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** Get all india country states
	 *
     */
    function get_all_india_states(){
		//$this->db->where('country_id',6);
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('states')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** Get all area name by area id
	 *
     */
	 function get_area_name_by_id($areaId){
	    $this->db->select('name');
		$this->db->where('id',$areaId);	
	    $result = $this->db->get('area')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['name'];			
	}
	
	 /** Get registration by uhid
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_registration_by_uhid($uhid){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('registration',array('uhid'=>$uhid))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
		 /** Get all area list by pincode 
	 *
     */
	 function get_area_by_pincode($pincode){
	    $this->db->where('pincode',$pincode);	
	    $result = $this->db->get('area')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;			
	}
	
		 /** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
     */
    function check_patient_exist_by_contact($contactNumber){
		$branchId=$this->session->userdata('login_branch');
		$this->db->where('contact_number',$contactNumber);
		$this->db->where('branch_id',$branchId);
		$result = $this->db->count_all_results('registration'); 
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
				 /** function to get opd patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function get_opd_patient_service($id){
        $this->db->select('patient_services.*,services.gst_rate,services.s_tax,services.c_tax,services.cess_tax');
		$this->db->select("(SELECT COUNT(*) FROM appointment WHERE appointment.uhid = patient_services.uhid GROUP BY appointment.uhid ) as visitCount");
		$this->db->join('services', 'services.id=patient_services.service_id', 'left');
		$this->db->where('patient_services.patient_id', $id);	
	    $this->db->where('patient_services.status', 'completed');
		$this->db->where('patient_services.patient_type', 'opd');
		$this->db->where('patient_services.invoice_id', NULL);
		$this->db->group_by('patient_services.service_id'); 
        $result = $this->db->get('patient_services')->row_array();
		//echo $this->db->last_query();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		  /** function to add new order
	 *@param $params - data set to add record
	 *
     */
    function add_opd_order_product($params){
	    $this->db->insert('order_product',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }
	
	/* add patient _payment panel  */
	function add_registration_payment_status($params){
        $this->db->insert('panel_patient_payment',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	function do_inactive_old_opd_patient($params){
		$this->db->where('uhid',$params['uhid']);
		$this->db->where('id !=',$params['id']);
        $updParam=array('status'=>'inactive');
		$status = $this->db->update('appointment',$updParam);	
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	    /** Get clinic list
	 *
     */
    function get_all_clinic_list(){
		$this->db->where('type','clinic');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		 /** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
     */
    function get_exist_patient_by_contact($contactNumber){
		$branchId=$this->session->userdata('login_branch');
		$this->db->where('contact_number',$contactNumber);
		$this->db->where('branch_id',$branchId);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('registration')->result_array();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
     */
    function get_exist_patient_by_id($pid){
		$this->db->select('registration.*, patient.id as patient_id, patient.branch_id as pt_branch_id, patient.status as patient_status, patient.type as patient_admit_type, branch.name as branch_name');
		$this->db->join('patient', 'patient.uhid=registration.uhid', 'left');
		$this->db->join('branch', 'branch.id=patient.branch_id', 'left');
		$this->db->where('registration.id',$pid);
		//$this->db->where('patient.status','active');
		$this->db->order_by('patient.id', 'desc');
		$result = $this->db->get('registration')->row_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
    
     /** Get already exist registration by uhid
	 *@param $id - primary key to get record
	 *
     */
    function get_appointment_by_uhid($uhid){
		$this->db->select('id,uhid, branch_id as app_branch_id, status as patient_opd_status');
		$this->db->where('uhid',$uhid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('appointment')->row_array();
     	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
       /** Get today active list
	 *
     */
    function get_today_patient_list(){
		$this->db->select('registration.*,branch.name as branch_name,doctor.name as doctor_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'left');
		$this->db->join('doctor', 'doctor.id=registration.doctor_id', 'left');
		$this->db->where('registration.branch_id !=',270);
		$this->db->where('registration.created_at >=', date('Y-m-d')." 00:00:00");
		$this->db->where('registration.created_at <=', date('Y-m-d')." 23:59:59");
        $this->db->order_by('registration.id', 'desc');
        $result = $this->db->get('registration')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	//get patient detail by uhid  
	function get_active_patient_byuhid($uhid){
		$result['type']=='opd';
	    $this->db->select('patient.*,registration.patient as patient,registration.contact_number as contact_number');
        $this->db->join('registration','registration.uhid=patient.uhid','LEFT');
	    $this->db->where('patient.status','active');
		$this->db->where('patient.uhid',$uhid);
	    $result = $this->db->get('patient')->row_array(); 
	    if(empty($result)){
		 $this->db->select('appointment.*,registration.patient as patient,registration.contact_number as contact_number');
         $this->db->join('registration','registration.uhid=appointment.uhid','LEFT');
		 $this->db->where('appointment.status','active');
	     $this->db->where('appointment.uhid',$uhid);
	     $result = $this->db->get('appointment')->row_array(); 	
		 $result['type']='opd';
		}
	   $db_error = $this->db->error();
      if(!empty($db_error['code'])){
	   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	   exit;
       }
      return $result;	

	}


	function check_patient_exist_by_contact_api($contactNumber){
		$this->db->select('uhid');
		$this->db->where('contact_number',$contactNumber);
		$result = $this->db->get('registration')->row_array(); 	
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 

	function get_salesforcebranch_last_uhid($branchId){

	    $this->db->select('s_uhid');
		// $this->db->where('branch_id',$branchId);
		$this->db->where('s_uhid IS NOT NULL', null, false);	
	    $this->db->order_by('id', 'desc');
		$this->db->limit(1);
        $result = $this->db->get('registration')->row_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['s_uhid'];	
		
	}

		 /** Get already exist registration by contact number
	 *@param $id - primary key to get record
	 *
     */
    function check_patient_by_nameAndContact($contactNumber,$name){
		$branchId=$this->session->userdata('login_branch');
		$this->db->where('contact_number',$contactNumber);
		$this->db->where('patient',$name);
		$this->db->where('branch_id',$branchId);
		$result = $this->db->count_all_results('registration'); 
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
}
