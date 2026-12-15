<?php

/**
 * Author: Sandeep Kumar
 * Desc:Appointment Model
 */
class Appointment_model extends CI_Model
{
	protected $appointment = 'appointment';
	protected $slave;
    function __construct(){
        parent::__construct();
    }

    /** Get appointment by id
	 *@param $id - primary key to get record
	 *
     */
    function get_appointment($id) {
		$this->db->select('appointment.*, registration.patient, registration.sub_diagnosis, registration.contact_number');
      	$this->db->join('registration', 'registration.id = appointment.patient_id', 'LEFT');
		$this->db->where('appointment.id', $id);
      	$result = $this->db->get('appointment')->row_array();
        // $result = $this->db->get_where('appointment',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if(!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all appointment
	 *
     */
    function get_all_appointment(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('status','active');
	    $this->db->order_by('id', 'desc');
        $result = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit appointment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_appointment(){
	    $branchId=$this->session->userdata('login_branch');
		 $this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status');
         $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		 $this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=appointment.id', 'LEFT');
		if($branchId>0){
		 $this->db->where('appointment.branch_id',$branchId);
		}
		$this->db->where('appointment.status','active');
		$this->db->where('appointment.date_app', date('Y-m-d'));
		$this->db->order_by('appointment.id', 'desc');
        $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
   function opdGetListing($session, $request){
	   //$this->db = $this->load->database('slave', TRUE);

		//pre($request['columns'][6]['search']['value']);
		$this->db->select('appointment.id, appointment.uhid, appointment.token, appointment.date_app, appointment.time_slot,
										appointment.doctor_checked, appointment.created_at, registration.patient as patient_name , registration.contact_number, registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group, doctor.id as doctor_id, doctor.name as doctor_name,branch.name as branch_name')
									//panel_patient_payment.file_status,panel_patient_payment.payment_status
						->from('appointment')
						->join('registration', 'registration.id=appointment.patient_id', 'LEFT')
						->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT')
						->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
						//->join('panel_patient_payment', 'panel_patient_payment.patient_id = appointment.id', 'LEFT');

		if( $session['login_branch']  >  0){
			$this->db->where('appointment.branch_id', $session['login_branch']);
		}
		
		$this->db->where('appointment.status','active');


		if( !empty($request['columns'][2]['search']['value'] ) ){
			$this->db->where('appointment.uhid LIKE', "{$request['columns'][2]['search']['value']}%");
		}elseif(!empty($request['columns'][5]['search']['value'] )){
			$this->db->where('registration.patient LIKE', "%{$request['columns'][5]['search']['value']}%");
		}else{
			
			if( !empty($request['columns'][7]['search']['value'] ) ){
				$explodeDate = explode('__',$request['columns'][7]['search']['value']);
				$startDate = $explodeDate[0];
				$endDate = $explodeDate[1];
				$this->db->where('appointment.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
								->where('appointment.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
			}else{
				$this->db->where('appointment.created_at >=', date('Y-m-d 00:00:00', strtotime('-2 days')))
								->where('appointment.created_at <=', date('Y-m-d 23:59:59'));
			}
		}

		
		if( !empty($request['columns'][6]['search']['value'] ) ){
			$this->db->where('doctor.id', $request['columns'][6]['search']['value']);
		}

		if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('appointment.branch_id', $request['columns'][1]['search']['value']);
		}

		if( !empty($request['search']['value']) ){
			$this->db->group_start()
						->where('appointment.uhid LIKE', "{$request['search']['value']}%")
						->where('registration.patient LIKE', "%{$request['search']['value']}%")
						->or_where('registration.contact_number LIKE', "{$request['search']['value']}%")
						->group_end();
		}

	}

	function opdCountRecord($session, $request){
		$this->opdGetListing($session, $request);
		return $this->db->count_all_results();
	}

	function opdListing($session, $request){
		$this->opdGetListing($session, $request);
		$return = $this->db->order_by('appointment.created_at', 'desc')
		->limit($request['length'], $request['start'])->get()->result();
		return $return;

	}

    /** Count appointment rows
	 *
     */
	function get_count_appointment(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
	   $this->db->where('date_app', date('Y-m-d'));
	   $this->db->where('status','active');
       $result = $this->db->from("appointment")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to add new appointment
	 *@param $params - data set to add record
	 *
     */
    function add_appointment($params){
        $this->db->insert('appointment',$params);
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
    function update_appointment($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('appointment',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete appointment
	 *@param $id - primary key to delete record
	 *
     */
    function delete_appointment($id){
        $status = $this->db->delete('appointment',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		 //get opd patient all details

	 function get_opd_patient_details($id){
		 $this->db->select('appointment.*,registration.patient, registration.gender, registration.patient_type, medicine.medicine_id, medicine.doctor_id as medicine_doctor, medicine.dosage, medicine.frequency, medicine.days, medicine.remark as medicine_remark, report.report_name, report.report_image, report.remark as report_remart');
		 $this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		 $this->db->join('patient_medicine medicine', 'medicine.patient_id=appointment.patient_id', 'left');
		 $this->db->join('patient_report report', 'report.patient_id=appointment.patient_id', 'left');
		 $this->db->where('appointment.id',$id);
		 //$this->db->where('appointment.status','active');
         $this->db->order_by('appointment.id', 'desc');
		 $this->db->order_by('medicine.id', 'desc');
		 $this->db->order_by('report.id', 'desc');
        $result = $this->db->get('appointment')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	//function for add OPD patient report
	function add_opd_patient_report($params){
        $this->db->insert('patient_report',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

	//get opd patient report details
	 function get_opd_patient_report($id){
		 $this->db->where('patient_id',$id);
         $result = $this->db->get('patient_report')->row_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	//get opd patient report list
	 function get_opd_patient_report_list($id){
		 $this->db->where('patient_id',$id);
		 $this->db->where('patient_type','opd');
         $result = $this->db->get('patient_report')->result_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 /** function to delete patient report
	 *@param $id - primary key to delete record
	 *
     */
    function delete_patient_report($id){
        $status = $this->db->delete('patient_report',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	 /** Get already exist appointment by contact number
	 *@param $id - primary key to get record
	 *
     */
    function get_exist_appointment($contactNumber){
        $result = $this->db->get_where('appointment',array('contact_number'=>$contactNumber))->row_array();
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
    function get_patient_appointment($patient_id){
        $result = $this->db->get_where('appointment',array('id'=>$patient_id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }



	/** Get Today doctor appointment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
     function get_today_doctor_appointment(){
	    //$OpdRoomArr = $this->get_doctor_opd_room();
		$branchId=getBranch();
        $doctorId = $this->session->userdata('id');
        $login_type=$this->session->userdata('login_type');

		$this->db->select('appointment.*,doctor.name as doctor_name, totalFill, meta_value');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
		$this->db->join("(SELECT appointment_id, count(fillup) as totalFill FROM initial_assessment_form where fillup = 1 GROUP BY appointment_id ) as initial_assessment_form", 'initial_assessment_form.appointment_id=appointment.id', 'left');
		$this->db->join('(SELECT * FROM meta ORDER BY id DESC LIMIT 1) as meta', 'meta.post_id = appointment.id', 'left');

		if($login_type == 'doctor'){
			$this->db->where('appointment.doctor_id',$doctorId);
		}else if($login_type == 'nurse'){
			$this->db->where('appointment.branch_id',$branchId);
		}
	    $this->db->where('appointment.date_app',date('Y-m-d'));
		$this->db->where('appointment.status','active');
		$this->db->order_by('appointment.date_app', 'desc');
        $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		/** Get limit appointment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_history_doctor_appointment(){
		$this->db = $this->load->database('slave', TRUE);
	    $branchId=$this->session->userdata('login_branch');
		$doctorId=$this->session->userdata('id');
		$login_type=$this->session->userdata('login_type');
		$listLimit=date('Y-m-d', strtotime('-15 days'));
		$this->db->select('appointment.*,doctor.name as doctor_name,registration.patient,registration.gender,registration.age,registration.contact_number,registration.city,registration.state');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		//if($branchId>0){
		 //$this->db->where('appointment.branch_id',$branchId);
		//}
        if($doctorId>0 && $login_type=='doctor'){
		 $this->db->where('appointment.doctor_id',$doctorId);
		}
		$this->db->where('appointment.date_app >',$listLimit);
		$this->db->order_by('appointment.date_app', 'desc');
        $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function get_all_appointment_history_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$this->db = $this->load->database('slave', TRUE);
		$doctorId=$this->session->userdata('id');
		$login_type=$this->session->userdata('login_type');
		$listLimit=date('Y-m-d', strtotime('-45 days'));
		$this->db->select('appointment.*,doctor.name as doctor_name,registration.patient,registration.gender,registration.age,registration.contact_number,registration.city,registration.state, totalFill, meta_value');
		// new IAF form
		$this->db->select("
			EXISTS (
				SELECT 1
				FROM clinical_assessment ca
				WHERE ca.visit_id = appointment.id
				AND ca.patient_type = 'opd'
				AND ca.branch_id = appointment.branch_id
				AND ca.registration_id = appointment.patient_id
			) AS clinical_iaf_exists
		", FALSE);

		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		$this->db->join("(SELECT appointment_id, count(fillup) as totalFill FROM initial_assessment_form where fillup = 1 GROUP BY appointment_id ) as initial_assessment_form", 'initial_assessment_form.appointment_id=appointment.id', 'left');
		$this->db->join('(SELECT * FROM meta ORDER BY id DESC LIMIT 1) as meta', 'meta.post_id = appointment.id', 'left');
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_patient_uhid  	    = $request['columns'][2]['search']['value'];  
		//$filter_mobile_number  	    = $request['columns'][3]['search']['value'];
		//$filter_branch_id   		= $request['columns'][4]['search']['value'];
		$filter_customer_name  	    = $request['columns'][3]['search']['value'];
		$filter_mobile_number  	    = $request['columns'][4]['search']['value'];  

		

		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_patient_uhid) || !empty($filter_customer_name)|| !empty($filter_mobile_number)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('appointment.created_at >=', $startDate)->where('appointment.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('appointment.branch_id', $filter_branch_id);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('registration.contact_number', $filter_mobile_number);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
			if(!empty($filter_patient_uhid)){
				$this->db->like('appointment.uhid', $filter_patient_uhid);
			}
			if($branch_id>0){
			    $this->db->where('appointment.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->where('appointment.branch_id',$branch_id);
				$this->db->where('appointment.date_app >',$listLimit);
		   }
		   
		}
	   if($doctorId>0 && $login_type=='doctor'){
		 $this->db->where('appointment.doctor_id',$doctorId);
		}
		
		$this->db->order_by('appointment.date_app', 'desc');
        $totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('appointment')->num_rows();

		$appointment = $this->db->order_by($columns[$request['appointment'][0]['column']], $request['appointment'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('appointment')
			->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return [
			'result' => $appointment,
			'totalRecord' => $totalRecord
		];
	}
    /** Count appointment rows
	 *
     */
	function get_count_history_doctor_appointment(){
		$branchId=$this->session->userdata('login_branch');
		$doctorId=$this->session->userdata('id');
		$login_type=$this->session->userdata('login_type');
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		if($doctorId>0 && $login_type=='doctor'){
		$this->db->where('doctor_id',$doctorId);
		}
	    $this->db->where('date_app <',date('Y-m-d'));
	    $result = $this->db->from("appointment")->count_all_results();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	 /** Get Last appointment by id
	 *@param $id - primary key to get record
	 *
     */
    function get_last_appointment($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('appointment',array('patient_id'=>$id))->result_array();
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
    function get_patient_history($uhid){
		 if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_history',array('uhid'=>$uhid))->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		//function for add OPD patient history
	function add_patient_history($params){
        $this->db->insert('patient_history',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}


	 /** function to update patient medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function pharmacist_medicine_update($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_medicine',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	/** function to update patient medicine barcode status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
	function pharmacist_medicine_barcode_update($branch_id,$product_id,$barcode,$patient_medicine_id){
		$checkBarcode = $this->db->get_where('medicine_barcode_detail',array('branch_id'=>$branch_id, 'product_id' =>$product_id, 'barcode'=>$barcode, 'status'=>'active'))->row_array();  
	    if(!empty($checkBarcode)){
		$this->db->where('branch_id',$branch_id);
		$this->db->where('product_id',$product_id);
		$this->db->where('barcode',$barcode);
		$this->db->where('status','active');
		$params=array('status'=>'inactive','patient_medicine_id'=>$patient_medicine_id);
        $result = $this->db->update('medicine_barcode_detail',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		if($this->db->affected_rows() > 0){
		   $status='success';
		}else{
		   $status='failed';
		}
		return $status;
		}else{
	        return 'wrong';
	    }

	}

	/** get patient medicine detail by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_medicine_detail($pmed_id){
	    $result = $this->db->get_where('patient_medicine',array('id'=>$pmed_id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** get branch last appoinment
	 *@param $id - primary key to get record
	 *
     */
	 function get_branch_last_appoinment($branchId){
	    $this->db->where('branch_id',$branchId);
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

	/** Get filter by yeasterday or all appointment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
   function get_filter_appointment($param, $branchId = null){
	    //$branchId=$this->session->userdata('login_branch');
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');

	    $this->db->select('appointment.*,branch.name as branch_name,doctor.name as doctor_name,registration.patient,registration.gender,registration.age,registration.contact_number,registration.patient_type,registration.city,registration.state,registration.country');
        $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
		$this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
		 $this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		if($branchId>0){
		 $this->db->where('appointment.branch_id',$branchId);
		}
        if($param=='yesterday'){
        $this->db->where('appointment.date_app', date("Y-m-d", strtotime("yesterday")));
		}
		if($param=='today'){
        $this->db->where('appointment.date_app', date("Y-m-d"));
		}
		//$this->db->where('appointment.status','active');
		$this->db->order_by('appointment.id', 'desc');
        $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    function get_opd_patient_product_orders($appointment_id){
       $this->db->order_by('id', 'desc');
	   $this->db->where('medicine_type!=', 'outside');
	   $this->db->where('status', 'completed');
	   $this->db->where('order_id !=', NULL);
	   $result = $this->db->get_where('patient_medicine',array('patient_id'=>$appointment_id))->result_array();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

		/** Get cghs
	 *
     */

		 function get_patientcghs_details($id){
			$this->db = $this->slave = $this->load->database('slave', true);
			$this->db->select('appointment.*,initial_assessment.*,branch.address,branch.state,branch.district,branch.pin_code,branch.phone_number,registration.patient,registration.pin_code as patient_pincode,registration.address as patient_address,registration.state as patient_state,registration.city as patient_city,registration.email_address,registration.parent_name,registration.gender,registration.age,registration.contact_number,doctor.name,registration.surgeries,registration.occupation,registration.religion,registration.blood_group,registration.marital_status,registration.addiction,registration.surgeries,registration.guardian_name,registration.guardian_mobile,registration.spouse_name,registration.spouse_mobile,registration.guardian_name2,registration.guardian_mobile2,
			 registration.pulse,registration.weight,registration.spo2,registration.remark,appointment.id as opd_id,appointment.uhid as opd_uhid ,registration.diagnosis as rdiagnosis, registration.sub_diagnosis as rsub_diagnosis');
	         $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
	 		$this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
	 		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
	 		$this->db->join('initial_assessment','initial_assessment.patient_id=appointment.id', 'left');
	         $this->db->where('appointment.id',$id);
	         $result = $this->db->get('appointment')->row_array();
	         if (!empty($db_error['code'])){
	 			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	 			exit;
	 		}
	         return $result;
	      }


	 	public function counttherapy($id) {
		$this->db->select('count(*) as total,patient_therapy.*');
		$this->db->where('patient_id',$id);
		$this->db->where('status','completed');
		$this->db->group_by('therapy_id');
	    $result= $this->db->get('patient_therapy')->result_array();
		//  $this->db->last_query();
        return $result;
   }


   //    get_movement_table status

function get_patient_stutus_movement(){
	$branchId=$this->session->userdata('login_branch');
	$listLimit=date('Y-m-d', strtotime('-3 month'));
	$this->db->select('reg.uhid,patient.uhid as patient_uhid,patient.type as patient_type,ap.uhid as appoint_uhid, reg.patient as patient_name , reg.address,reg.city,reg.state,reg.country,reg.contact_number,reg.patient_type,reg.gender,reg.age,reg.blood_group,doctor.name as doctor_name,branch.name as branch_name,pt_status.payment_status,pt_status.group_id,pt_status.file_status,pt_status.uhid as panel_uhid,pt_status.patient_id as panel_patient_id,pt_status.id as panel_id');
	$this->db->from('registration as reg');
	$this->db->join('doctor', 'doctor.id=reg.doctor_id', 'LEFT');
	$this->db->join('panel_patient_payment as pt_status', 'pt_status.uhid=reg.uhid', 'LEFT');
	$this->db->join('branch', 'branch.id=reg.branch_id', 'LEFT');
	$this->db->join('appointment as ap', 'ap.uhid=reg.uhid', 'LEFT');
	$this->db->join('patient', 'patient.uhid= reg.uhid', 'LEFT');
	$this->db->join('patient_discharge as pt_dis','pt_dis.patient_id = patient.id','LEFT');
	$this->db->where('reg.created_at >',$listLimit.' 23:23:59');
	$this->db->where('reg.patient_type !=','NORMAL');
	if($branchId>0){
		$this->db->where('reg.branch_id',$branchId);
	   }
	$this->db->order_by('reg.id', 'desc');
	$this->db->group_by('pt_status.id');
	$result = $this->db->get()->result_array();
   $db_error = $this->db->error();
   if (!empty($db_error['code'])){
	   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	   exit;
   }
   return $result;
}

 /** function to add new diet plan
	 *@param $params - data set to add record
	 *
     */
  function add_diet_plan($params){
        $this->db->insert('diet_plan',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

  function get_diet_plan($id){
        $this->db->select('registration.*,registration.patient,registration.age,registration.weight,registration.height,appointment.diagnosis,doctor.name,branch.name as branch_name,diet_plan.id as diet_plan_id, diet_plan.decoction,diet_plan.dinner_time,diet_plan.sleeping_time,diet_plan.wakeup_time,diet_plan.little_millet,diet_plan.barnyard_millet,diet_plan.kodo_millet,diet_plan.foxtail_millet,diet_plan.browntop_millets');
		 $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
		 $this->db->join('diet_plan', 'diet_plan.patient_id=appointment.id', 'LEFT');
		 $this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
		 $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
        $this->db->where('appointment.id',$id);
        $result = $this->db->get('appointment')->result_array();
        // echo $this->db->last_query();
        if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
        return $result;
     }

	   /** Get diet plan by id
	 *@param $id - primary key to get record
	 *
     */
    function get_diet_plan_by_id($id){
 		$result = $this->db->get_where('diet_plan',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to update diet plan
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_diet_plan($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('diet_plan',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
 /** Get diet plan by id
	*@param $id - primary key to get record
	**/
   function get_diet_plan_by_id_for_print($id,$diatPlanId){
		$this->db->select('registration.*,registration.patient,registration.age,registration.weight,registration.height,appointment.diagnosis,doctor.name,branch.name as branch_name,diet_plan.id as diet_plan_id, diet_plan.decoction,diet_plan.dinner_time,diet_plan.sleeping_time,diet_plan.wakeup_time,diet_plan.little_millet,diet_plan.barnyard_millet,diet_plan.kodo_millet,diet_plan.foxtail_millet,diet_plan.browntop_millets');
		 $this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		 $this->db->join('diet_plan', 'diet_plan.patient_id=appointment.id', 'left');
		 $this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
		 $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
		 $this->db->where('appointment.id',$id);
		 $this->db->where('diet_plan.id',$diatPlanId);
		 $result = $this->db->get('appointment')->row_array();
		 // $result = $this->db->get_where('diet_plan',array('id'=>$id))->row_array();
		 // echo $this->db->last_query();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
		 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		 exit;
		 }
		 return $result;
		}

		/** function to add new add patient initial assessment detail
		*@param $params - data set to add record
		*
		*/
		function add_patient_initial_assessment_detail($params){
			 $this->db->insert('initial_assessment',$params);
			 $id = $this->db->insert_id();
			 // echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
		 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		 exit;
		}
		return $id;
		}


		/** Get appointment by id
	 *@param $id - primary key to get record
	 *
     */
    function get_initial_assessment($id){
        $result = $this->db->get_where('initial_assessment',array('patient_id'=>$id))->row_array();
    	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	/** function to update appointment
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	function update_patient_initial_assessment($id,$params){
		$this->db->where('patient_id',$id);
		$status = $this->db->update('initial_assessment',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	 }

	/** function to add new opd room to doctor
	 *@param $params - data set to add record
	 *
     */
    function add_doctor_opd_room($params){
        $this->db->insert('doctor_opd',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	  /** Get appointment room by doctor id
	 *@param $id - primary key to get record
	 *
     */
    function get_doctor_opd_room(){
		$today=date('Y-m-d');
		$this->db->select('opd_room_id');
		$this->db->where('opd_date', $today);
		$doctor_id= $this->session->userdata('id');
		if($doctor_id>0){
		  $this->db->where('doctor_id', $doctor_id);
		}
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('doctor_opd')->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** function to update appointment opd room
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_doctor_opd_room($params){
		if(!empty($params)){
		$today=date('Y-m-d');
		$this->db->where('opd_date', $today);
        $this->db->where('doctor_id',$params['doctor_id']);
		$this->db->where('branch_id',$params['branch_id']);
		$paramArry=array('opd_room_id'=>$params['opd_room_id']);
        $status = $this->db->update('doctor_opd',$paramArry);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
		}
    }

      function get_branch_opd_rooms(){
        $branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('status','active');
		$result = $this->db->get('opd_room')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		function add_patient_pdf_file($params) {
			$this->db->insert('patient_pdf_file',$params);
			$id = $this->db->insert_id();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $id;
		}


		function list_patient_pdf_files_by_uhid($uhid) {
			$branchId=$this->session->userdata('login_branch');

			$this->db->select('patient_pdf_file.*,branch.id as branch_id,branch.name as branch_name');
 		  $this->db->join('branch', 'branch.id=patient_pdf_file.branch_id', 'left');
 		  $this->db->where('patient_pdf_file.uhid',$uhid);
 		  // $this->db->where('patient_pdf_file.patient_type','opd');
      $this->db->order_by('patient_pdf_file.id', 'desc');
      $result = $this->db->get('patient_pdf_file')->result_array();
	 		$db_error = $this->db->error();
	 		if (!empty($db_error['code'])){
	 			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	 			exit;
	 		}
	 		return $result;
		}


		public function getAddedByUser($addedBy) {
			$this->db->select('users.name as users_name');
			$this->db->where('id',$addedBy);
		  $this->db->order_by('id', 'desc');
	    $result = $this->db->get('users')->row_array();
			//echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


		public function getAddedByDoctor($addedBy) {
			$this->db->select('doctor.name as doctor_name');
			$this->db->where('id',$addedBy);
		  $this->db->order_by('id', 'desc');
	    $result = $this->db->get('doctor')->row_array();
			//echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


		function edit_patient_pdf_file($id) {
			$this->db->select('patient_pdf_file.*,branch.id as branch_id,branch.name as branch_name');
 		  $this->db->join('branch', 'branch.id=patient_pdf_file.branch_id', 'left');
 		  $this->db->where('patient_pdf_file.id',$id);
 		  //$this->db->where('appointment.status','active');
      $this->db->order_by('patient_pdf_file.id', 'desc');
      $result = $this->db->get('patient_pdf_file')->row_array();
	 		$db_error = $this->db->error();
	 		if (!empty($db_error['code'])){
	 			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	 			exit;
	 		}
	 		return $result;
		}


		function update_patient_pdf_file($id, $params) {
			$this->db->where('id',$id);
			$status = $this->db->update('patient_pdf_file',$params);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $status;
		}


		function get_appointment_detail_for_patient_pdf_files($uhid){
			$this->db->select('appointment.*');
			$this->db->where('appointment.uhid',$uhid);
			$this->db->order_by('appointment.id', 'desc');
			$result = $this->db->get('appointment')->row_array();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
			}
			return $result;
		 }
		 
	function get_panel_appointment_list(){
	     $branchId=$this->session->userdata('login_branch');
		 $this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status');
         $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		 $this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=appointment.id', 'LEFT');
		if($branchId>0){
		 $this->db->where('appointment.branch_id',$branchId);
		}
		if(in_array($branchId,PanelPatientFilter)){
		 $this->db->where('appointment.patient_panel !=','NORMAL');
		}
		$this->db->where('appointment.status','active');
		$this->db->where('appointment.date_app', date('Y-m-d'));
		$this->db->order_by('appointment.id', 'desc');
        $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

   function get_opd_patient_prescription($id){
       	$this->db->select('appointment.id,appointment.uhid,appointment.branch_id,registration.patient as patient_name, registration.parent_name, registration.address, registration.city, registration.state, registration.country, registration.contact_number, registration.gender, registration.age, doctor.id as doctor_id, doctor.name as doctor_name, branch.id as branch_id, branch.name as branch_name, branch.firm_name as branch_firm_name, branch.phone_number as branch_phone, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as branch_area, branch.area_id as branch_area_id, branch.pin_code as branch_pin_code');
       	$this->db->join('registration', 'registration.uhid=appointment.uhid', 'LEFT');
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
    	$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		$this->db->where('appointment.id',$id);
		$result = $this->db->get('appointment')->row_array();
		if(!empty($result)){
		  $this->db->where('patient_id',$id);
		  $result2['caredata'] = $this->db->get('patient_prescription')->row_array();
		}
		if(!empty($result2))
		$finalResult = array_merge($result, $result2);
		else
		$finalResult = $result;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
		 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		 exit;
		}
		//echo "<pre>";
	   return $finalResult;
   }
   
    /** function to add patient prescription by doctor 
	 *@param $params - data set to add record
	 *
     */
    function add_patient_prescription($params){
        $this->db->insert('patient_prescription',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
    function update_patient_prescription($params){
            $this->db->where('patient_id',$params['patient_id']);
            $this->db->where('patient_uhid',$params['patient_uhid']);
            $newParam=array('outcome'=>$params['outcome'],'pathya'=>$params['pathya'],'apathya'=>$params['apathya'],'preventive_measures'=>$params['preventive_measures'],'medicine_care_plan'=>$params['medicine_care_plan']);
			$status = $this->db->update('patient_prescription',$newParam);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $status; 
    }

	function getPaymentReceipt($branch_id, $origP2pRequestId){
		if(!empty($branch_id) && !empty($origP2pRequestId)){
			$this->db->select('id, branch_id, group_id, razarpayTid, deviceId,status');
			$this->db->where('branch_id', $branch_id);
			$this->db->where('status', 'active');
			$query 		= $this->db->get('razarpay_pos_machine');
			$result 	= $query->result_array();
			$count 		= $query->num_rows(); 

			// Return the data as a JSON response
			if($count > 0){
				try {
					$razarpayTid = $this->Razarpay_pos_machine_model->stringDecrypt($result[0]['razarpayTid'], 'hiims_tid_2025@');
					$payload = [
						"appKey"              		=> RAZARPAY_POS_MACHINE_API_KEY,
						"username"              	=> $razarpayTid,
						"origP2pRequestId"			=> $origP2pRequestId
					];
					

					$url = RAZARPAY_POS_MACHINE_STATUS_API;
					
					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_POST, 1);
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
					curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
					curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 
					
					// curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_0);
					
					$response = curl_exec($ch);
					if ($response === false) {
						throw new Exception('CURL Error: ' . curl_error($ch));
					}
					$jsonResponse 			= json_decode($response, true);

					
					if (isset($jsonResponse['success'])) {

						

						$this->db->where('p2pRequestId', $jsonResponse['p2pRequestId']);
						$query 	= $this->db->get('razarpay_pos_payment_logs');
						$result =  $query->row();
						if($jsonResponse['txnId']){
							$this->db->where('transactionid', $jsonResponse['txnId']);
							$query = $this->db->get('orders');
							$count = $query->num_rows();
								
							if ($count > 0) {
								return json_encode(['success' => true, 'data' => $query->row(),'payment_status'=>'complete','payment_type'=>$result->payment_type]);
							} else {
								return json_encode(['success' => false, 'data' => '','payment_status'=>'failed','payment_type'=>$result->payment_type,'payload'=>$jsonResponse]);
							}
						}else{
							return json_encode(['success' => false, 'data' => '','payment_type'=>$result->payment_type,'payment_status'=>'failed','payload'=>$jsonResponse]);
						}
					
					} else {
						throw new Exception('Unexpected response format');
					}
														
				}catch (Exception $e) {
					echo json_encode(['error' => $e->getMessage()]);
				}

			} else {
				echo json_encode(['error' => 'No active Paytm POS machine found for the given transactionId']);
			}
		}else{
			echo json_encode(['error' => 'Invalid request parameters']);
		}
	}

	function get_branch_last_appoinment_maxtoken($branchId) {
		$today = date('Y-m-d');
	
		// Build query
		$this->db
			// select the max(token) as integer
			->select_max('CAST(token AS UNSIGNED)', 'token', false)
			->select('date_app')
			->from('appointment')
			->where('branch_id', $branchId)
			->where('DATE(date_app)', $today);
	
		// Execute
		$result = $this->db->get()->row_array();
	
		// Error check
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	
		return $result;
	}


	public function get_all_tokens_by_contact_today($branchId, $contactNumber)
	{
		$today = date('Y-m-d');

		$this->db->select('a.token')
			->from('appointment as a')
			->join('doctor as d', 'd.id = a.doctor_id', 'left')
			->join('registration as r', 'r.uhid = a.uhid')
			->where('r.contact_number', $contactNumber)
			->where('a.branch_id', $branchId)
			->where('DATE(a.date_app)', $today)
			->order_by('a.token', 'DESC');

		$result = $this->db->get()->result_array();

		// Extract token values into a flat array
		return array_column($result, 'token');
	}


	/** Get Today doctor appointment
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
     function get_today_appointment_list(){
	  	$this->db->select('appointment.id,appointment.uhid,branch.name as branch_name,registration.contact_number');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'left');
		$this->db->join('registration', 'registration.uhid=appointment.uhid', 'left');
	    $this->db->where('appointment.date_app',date('Y-m-d'));
	    $result = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    
	
	function get_all_opd_patient_datatable($branch_id, $type, $request, $columns){
		$requestData = $request;

		$this->db->select('appointment.*,branch.name as branch_name,doctor.name as doctor_name,registration.patient,registration.gender,registration.age,registration.contact_number,registration.patient_type,registration.city,registration.state,registration.country');
        $this->db->join('branch','branch.id=appointment.branch_id','LEFT');
		$this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		
        
		
		/*
		if ($patienType == 'GOVT') {
			$this->db->group_start();
			$this->db->where_in('registration.patient_type', [
				'Punjab Govt Employees',
				'Himachal Govt Employees'
			]);
			$this->db->group_end();
		} elseif ($patienType == 'revisit') {
			// Faster EXISTS instead of JOIN subquery
			$this->db->where("EXISTS (
				SELECT 1 
				FROM appointment a2
				WHERE a2.uhid = appointment.uhid
				AND DATE(a2.date_app) <> DATE(appointment.date_app)
			)", NULL, FALSE);
		} elseif ($patienType == 'prebooking') {
			$this->db->where('appointment.pre_booking', 'yes');
		} elseif($patienType == 'TPA'){
			$this->db->where_in('registration.patient_type', ['TPA (Private Insurance)', 'TPA']);
		}else {
			$this->db->where('registration.patient_type', $patienType);
		}
		*/
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_customer_name  	    = $request['columns'][2]['search']['value'];  
		$filter_uhid  	    		= $request['columns'][3]['search']['value'];
		$filter_branch_id   		= $request['columns'][4]['search']['value'];
		
		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_customer_name) || !empty($filter_uhid)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('appointment.created_at >=', $startDate)->where('appointment.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('appointment.branch_id', $filter_branch_id);
			}
			if(!empty($filter_uhid)){
				$this->db->like('appointment.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
			if($branch_id>0){
			    $this->db->where('appointment.branch_id', $branch_id);
			}
		}else{
			if($branch_id>0){
					$this->db->group_start();
					$this->db->where('appointment.branch_id',$branch_id);
					$this->db->group_end();
		   }
		}
		$this->db->where('appointment.date_app',date('Y-m-d'));
	    $this->db->where('appointment.status','active');
		if ($type == 'govt') {
			$this->db->group_start();
			$this->db->where_in('registration.patient_type', [
				'Punjab Govt Employees',
				'Himachal Govt Employees'
			]);
			$this->db->group_end();
		}elseif ($type == 'revisit') {
			// Faster EXISTS instead of JOIN subquery
			$this->db->where("EXISTS (
				SELECT 1 
				FROM appointment a2
				WHERE a2.uhid = appointment.uhid
				AND DATE(a2.date_app) <> DATE(appointment.date_app)
			)", NULL, FALSE);
		}elseif ($type == 'prebooking') {
			$this->db->where('appointment.pre_booking', 'yes');
		} elseif($type == 'tpa'){
			$this->db->where_in('registration.patient_type', ['TPA (Private Insurance)', 'TPA']);
		}else{
			$this->db->where('registration.patient_type', $type);
		} 
	    	
	    $this->db->order_by('appointment.id', 'desc');
       
		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('appointment')->num_rows();

		$appointment = $this->db->order_by($columns[$request['appointment'][0]['column']], $request['appointment'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('appointment')
			->result_array();

		
		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $appointment,
			'totalRecord' => $totalRecord
		];
	}
	function get_tpa_panel_appointment_list(){
	    $this->db->select('appointment.*, registration.patient as patient_name , registration.address,registration.city,registration.state,registration.country,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,branch.name as branch_name,panel_patient_payment.file_status,panel_patient_payment.payment_status,patient.id as patientIpd,patient_discharge.id as discharged');
        $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'LEFT');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'LEFT');
		$this->db->join('patient', 'patient.patient_id=appointment.patient_id', 'LEFT');
		$this->db->join('patient_discharge', 'patient_discharge.patient_id=patient.id', 'left');
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=appointment.id', 'LEFT');
		$this->db->where_in('appointment.patient_panel',['TPA','TPA (Private Insurance)']);
		$this->db->where_in('registration.patient_type',['TPA','TPA (Private Insurance)']);				
		//$this->db->where('appointment.status','active');
		$this->db->where('appointment.date_app', date('Y-m-d'));
		$this->db->order_by('appointment.id', 'desc');
		$result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    
}
