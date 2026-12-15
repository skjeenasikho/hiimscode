<?php

/**
 * Author: Sandeep Kumar
 * Desc:Appointment Model
 */
class Prebooking_model extends CI_Model
{
	protected $appointment = 'prebooking';
    function __construct(){
        parent::__construct();
    }

	    /** function to add new pre_booking
	 *@param $params - data set to add record
	 *
     */
    function add_prebooking($params){
        $this->db->insert('pre_booking',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }


	 /** Get agent pre booking pre_booking
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_agent_active_prebooking(){
		$loginUserID=$this->session->userdata('id');
        $UserGroupID=$this->session->userdata('group_id');
        if($UserGroupID==11){ 
        $agentid = array($loginUserID);
		$agentIds=$this->get_agent_by_manager_id($loginUserID);
		if(!empty($agentIds)){
	     foreach($agentIds as $agentId){
	      $agentid[]=$agentId['agent_id'];
	     }
		}
	    }

		$this->db = $this->load->database('slave', TRUE);

	    $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$this->db->where('pre_booking.booking_type','opd');
		$this->db->where('pre_booking.status','active');
	    if($UserGroupID==10){
		$this->db->where('pre_booking.added_by',$loginUserID);
	    }
	    if($UserGroupID==11){
		 $this->db->where_in('pre_booking.added_by',$agentid);
	    }
		$this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    

	 /** Get pre booking pre_booking by id
	 *@param $id - primary key to get record
	 *
     */
    function get_prebooking_detail($id){
		$branchId=$this->session->userdata('login_branch');
        $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.transaction_id,patient_payment.response_data,patient_payment.transaction_date,patient_payment.status as payment_status,patient_payment.payment_url, patient_payment.receipt_url, patient_payment.expire_date, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		//if($branchId>0 && $branchId!=27){
		// $this->db->where('pre_booking.branch_id',$branchId);
		//}
		$this->db->where('pre_booking.id', $id);
        $result = $this->db->get('pre_booking')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


    /** function to update pre_booking
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_prebooking($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('pre_booking',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }



	function check_existing_patient($contactNumber){
		$this->db->select('registration.*, patient.id as patient_id, patient.status as patient_status, patient.type as patient_admit_type');
		$this->db->join('patient', 'patient.uhid=registration.uhid', 'left');
		$this->db->where('registration.contact_number',$contactNumber);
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



	/** Get agent pre booking patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_agent_confirm_prebooking(){
	    $loginUserID=$this->session->userdata('id');
        $UserGroupID=$this->session->userdata('group_id');
        if($UserGroupID==11){ 
        $agentid = array($loginUserID);
		$agentIds=$this->get_agent_by_manager_id($loginUserID);
		if(!empty($agentIds)){
	     foreach($agentIds as $agentId){
	      $agentid[]=$agentId['agent_id'];
	     }
		}
	    }

		$this->db = $this->load->database('slave', TRUE);

	    $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$this->db->where('pre_booking.status','confirmed');
	    if($UserGroupID==10){
		$this->db->where('pre_booking.added_by',$loginUserID);
	    }
	    if($UserGroupID==11){
		 $this->db->where_in('pre_booking.added_by',$agentid);
	    }
		$this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get branch pre booking OPD patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_branch_prebooking_list(){
		$branchID=$this->session->userdata('login_branch');
        $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		if($branchID>0){
		 $this->db->where('pre_booking.branch_id',$branchID);
		}
		$this->db->where('pre_booking.booking_type','opd');
		$this->db->where('pre_booking.status','active');
	    $this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    function get_all_opd_prebooking_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
		$this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_customer_name  	    = $request['columns'][2]['search']['value'];  
		$filter_mobile_number  	    = $request['columns'][3]['search']['value'];
		$filter_branch_id   		= $request['columns'][4]['search']['value'];
		
		

		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_customer_name) || !empty($filter_mobile_number)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('pre_booking.created_at >=', $startDate)->where('pre_booking.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('pre_booking.branch_id', $filter_branch_id);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('pre_booking.contact_number', $filter_mobile_number);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('pre_booking.patient', $filter_customer_name);
			}
			if($branch_id>0){
			    $this->db->where('pre_booking.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('pre_booking.branch_id', $branch_id);
				$this->db->group_end();
				$this->db->where('pre_booking.created_at <',$listLimit.' 23:59:59');
		   }
		   /*else{
				$adminLimite = date('Y-m-d',strtotime('-1 days'));
				$this->db->where('pre_booking.created_at >',$adminLimite.' 23:59:59');
			}*/
		}
	   
       $this->db->where('pre_booking.booking_type','opd');
	   $this->db->where('pre_booking.status','active');
	   $this->db->order_by('pre_booking.id', 'desc');
	   		
			
		

		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('pre_booking')->num_rows();

		$pre_booking = $this->db->order_by($columns[$request['pre_booking'][0]['column']], $request['pre_booking'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('pre_booking')
			->result_array();

		//echo $this->db->last_query();die;

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $pre_booking,
			'totalRecord' => $totalRecord
		];
	}
    
    /** Get branch pre booking IPD patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_branch_ipd_prebooking_list(){
		$branchID=$this->session->userdata('login_branch');
        $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		if($branchID>0){
		$this->db->where('pre_booking.branch_id',$branchID);
		}
		$this->db->where('pre_booking.status','active');
		$this->db->where('pre_booking.booking_type !=','opd');
	    $this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
       }
	function get_all_ipd_prebooking_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
		$this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_customer_name  	    = $request['columns'][2]['search']['value'];  
		$filter_mobile_number  	    = $request['columns'][3]['search']['value'];
		$filter_branch_id   		= $request['columns'][4]['search']['value'];
		
		

		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_customer_name) || !empty($filter_mobile_number)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('pre_booking.created_at >=', $startDate)->where('pre_booking.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('pre_booking.branch_id', $filter_branch_id);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('pre_booking.contact_number', $filter_mobile_number);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('pre_booking.patient', $filter_customer_name);
			}
			if($branch_id>0){
			    $this->db->where('pre_booking.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('pre_booking.branch_id', $branch_id);
				$this->db->group_end();
				$this->db->where('pre_booking.created_at <',$listLimit.' 23:59:59');
		   }
		   /*else{
				$adminLimite = date('Y-m-d',strtotime('-1 days'));
				$this->db->where('pre_booking.created_at >',$adminLimite.' 23:59:59');
			}*/
		}
	   
       $this->db->where('pre_booking.booking_type !=','opd');
	   $this->db->where('pre_booking.status','active');
	   $this->db->order_by('pre_booking.id', 'desc');
	   		
			
		

		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('pre_booking')->num_rows();

		$pre_booking = $this->db->order_by($columns[$request['pre_booking'][0]['column']], $request['pre_booking'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('pre_booking')
			->result_array();

		//echo $this->db->last_query();die;

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $pre_booking,
			'totalRecord' => $totalRecord
		];
	}    
	 /** Get branch pre booking confirm patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_branch_confirmed_prebooking_list(){
		$branchID=$this->session->userdata('login_branch');
        $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$this->db->where('pre_booking.branch_id',$branchID);
		$this->db->where('pre_booking.status','confirmed');
	    $this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get branch pre booking patient list for notification
		 *@param $limit - limit of query , $start - start of db table index to get query
		 *
	     */
    function get_branch_prebooking_list_notification(){
		$branchID=$this->session->userdata('login_branch');
        $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$this->db->where('pre_booking.branch_id',$branchID);
		$this->db->where('pre_booking.status','active');
		$this->db->where('pre_booking.created_at >=', date('Y-m-d')." 00:00:00");
		$this->db->where('pre_booking.created_at <=', date('Y-m-d')." 23:59:59");
	    $this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		 $db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
		return $result;
    }
	    
	    	    	 /** Get IPD agent pre booking pre_booking
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
  function get_agent_ipd_active_prebooking(){
		$loginUserID=$this->session->userdata('id');
        $UserGroupID=$this->session->userdata('group_id');
        if($UserGroupID==11){ 
        $agentid = array($loginUserID);
		$agentIds=$this->get_agent_by_manager_id($loginUserID);
		if(!empty($agentIds)){
	     foreach($agentIds as $agentId){
	      $agentid[]=$agentId['agent_id'];
	     }
		}
	    }
		$this->db = $this->load->database('slave', TRUE);

	    $this->db->select('pre_booking.*, patient_payment.price, patient_payment.mode, patient_payment.payment_method,patient_payment.	transaction_id,patient_payment.transaction_date,patient_payment.status as payment_status, doctor.name as doctor_name, branch.name as branch_name');
        $this->db->join('patient_payment', 'patient_payment.pre_booking_id=pre_booking.id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=pre_booking.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_booking.branch_id', 'LEFT');
		$this->db->where('pre_booking.booking_type !=','opd');
		$this->db->where('pre_booking.status','active');
	    if($UserGroupID==10){
		$this->db->where('pre_booking.added_by',$loginUserID);
	    }
	    if($UserGroupID==11){
		 $this->db->where_in('pre_booking.added_by',$agentid);
	    }
		$this->db->order_by('pre_booking.id', 'desc');
        $result = $this->db->get('pre_booking')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
	  //get agent list by manager id  
	  function get_agent_by_manager_id($id){
		$this->db = $this->load->database('slave', TRUE);
		$this->db->select('agent_id');
		$this->db->where('manager_id',$id);
		$result = $this->db->get('manager_agents')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
      }
      
      public function send_sms_prebooking_branch_address($params){
	      $url = 'https://bodyshudhi.com/admin/API/Clinics/sendaddress';
	      $curl = curl_init();
              curl_setopt_array($curl, array(
              CURLOPT_URL => $url,
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 400,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS => http_build_query($params),
              CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded'
              ),
             ));
             $response = curl_exec($curl);
             return $response;
             curl_close($curl);
	    }
	    
	function preBookGetListing($session, $request) {
		$loginUserID = $session['id'];
		$UserGroupID = $session['group_id'];
	
		// Prepare agent IDs if needed
		if ($UserGroupID == 11) {
			$agentid = array($loginUserID);
			$agentIds = $this->get_agent_by_manager_id($loginUserID);
			if (!empty($agentIds)) {
				foreach ($agentIds as $agentId) {
					$agentid[] = $agentId['agent_id'];
				}
			}
		}
	
		// Start building the query
		$this->db = $this->load->database('slave', TRUE);

		$this->db->select('pre_booking.*, doctor.name as doctor_name, branch.name as branch_name')
			->from('pre_booking')
			->join('doctor', 'doctor.id = pre_booking.doctor_id', 'LEFT')
			->join('branch', 'branch.id = pre_booking.branch_id', 'LEFT')
			->where('pre_booking.status', 'active');
	
		// Apply filtering based on user group
		if ($UserGroupID == 10) {
			$this->db->where('pre_booking.added_by', $loginUserID);
		} elseif ($UserGroupID == 11) {
			$this->db->where_in('pre_booking.added_by', $agentid);
		}
	
		// Apply additional filtering if needed
		if (!empty($request['search']['value'])) {
			$this->db->group_start()
				->like('pre_booking.uhid', $request['search']['value'], 'after')
				->or_like('pre_booking.patient_name', $request['search']['value'], 'both')
				->group_end();
		}
	
		if (!empty($request['columns'][6]['search']['value'])) {
			$explodeDate = explode('__', $request['columns'][6]['search']['value']);
			$startDate = $explodeDate[0];
			$endDate = $explodeDate[1];
			$this->db->where('pre_booking.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
					 ->where('pre_booking.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
		} else {
			$this->db->where('pre_booking.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
					 ->where('pre_booking.created_at <=', date('Y-m-d 23:59:59'));
		}

		if(!empty($request['columns'][1]['search']['value'])){
			$this->db->where('pre_booking.patient LIKE', "%{$request['columns'][1]['search']['value']}%");
		}

		if(!empty($request['columns'][2]['search']['value'])){
			$this->db->where('pre_booking.contact_number LIKE', "{$request['columns'][2]['search']['value']}%");
		}

		if(!empty($request['columns'][4]['search']['value'])){
			$this->db->where('doctor.id', "{$request['columns'][4]['search']['value']}");
		}
	}
	

	function preBookCountRecord($session, $request) {
		$request['length'] = $request['rows'];
		$request['start'] = $request['first'];
		$this->preBookGetListing($session, $request);
		return $this->db->count_all_results();
	}
	

	function preBookListing($session, $request) {
		$request['length'] = $request['rows'];
		$request['start'] = $request['first'];
		$this->preBookGetListing($session, $request);
		return $this->db->order_by('pre_booking.created_at', 'desc')
			->limit($request['length'], $request['start'])
			->get()
			->result();
	}
	
		function get_patient_opd($id){
		$this->db = $this->load->database('slave', TRUE);
		$this->db->select('id');
		$this->db->where('uhid', $id);
		$this->db->order_by('id', 'desc');  
		$this->db->limit(1); 
		$result = $this->db->get('appointment')->row_array(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	
		return $result;
	}
	function get_patient_ipd($id){
		$this->db = $this->load->database('slave', TRUE);
		$this->db->select('id');
		$this->db->where('uhid', $id);
		$this->db->order_by('id', 'desc');  
		$this->db->limit(1); 
		$result = $this->db->get('patient')->row_array(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	
		return $result;
	}

}
