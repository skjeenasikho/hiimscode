<?php

/**
 * Developer: Sandeep Kumar
 * Desc:Patient Model
 */
class Patient_model extends CI_Model
{
	protected $patient = 'patient';

    function __construct(){
        parent::__construct();
    }

    /** Get patient by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient($id){
      $this->db->select('patient.*, registration.diagnosis, diagnosis.name as diagnosis,registration.sub_diagnosis,registration.patient_type,registration.patient');
      $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
      $this->db->join('diagnosis', 'diagnosis.id=registration.diagnosis', 'LEFT');
 		  $this->db->where('patient.id',$id);
      $result = $this->db->get('patient')->row_array();

        // $result = $this->db->get_where('patient',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Get all patient
	 *
     */
    function get_all_patient(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('status','active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function dischargeGetListing($session, $request){
		//pre($request['columns'][6]['search']['value']);
		$this->db->select('patient_discharge.patient_id, patient_discharge.patient_id as patient_ipd_id, patient_discharge.discharged_by, 
							patient_discharge.remark, patient_discharge.created_at, 
							patient_discharge.patient_id as patient_ipd_id, patient.branch_id, patient.doctor_id,patient.uhid,
							patient.patient_id,register.patient, register.parent_name, register.gender,register.age,register.contact_number, 
							register.city,register.state')
						->select('IF(patient_discharge.group_id = 3, doctor.name, users.name) AS dischargedOwner')
						->from('patient_discharge')
						->join('patient', 'patient.id=patient_discharge.patient_id', 'left')
						->join('registration as register', 'register.id=patient.patient_id', 'left')
						->join('doctor', 'doctor.id=patient_discharge.discharged_by', 'left')
						->join('users', 'users.id = patient_discharge.discharged_by', 'left');

		if( $session['login_branch']  >  0){
			$this->db->where('patient.branch_id', $session['login_branch']);
		}
	
		if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('patient.uhid LIKE', "{$request['columns'][1]['search']['value']}%");
		}elseif(!empty($request['columns'][3]['search']['value'] )){
			$this->db->where('register.patient LIKE', "%{$request['columns'][3]['search']['value']}%");
		}elseif(!empty($request['columns'][5]['search']['value'] )){
			$this->db->where('register.contact_number LIKE', "{$request['columns'][5]['search']['value']}%");
		}else{
			
			if( !empty($request['columns'][8]['search']['value'] ) ){
				$explodeDate = explode('__',$request['columns'][8]['search']['value']);
				$startDate = $explodeDate[0];
				$endDate = $explodeDate[1];
				$this->db->where('patient_discharge.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
								->where('patient_discharge.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
			}else{
				$this->db->where('patient_discharge.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
								->where('patient_discharge.created_at <=', date('Y-m-d 23:59:59'));
			}
		}

	}
	function pendingDischargeGetListing($session, $request){
		$this->db = $this->load->database('slave', TRUE);
		//pre($request['columns'][6]['search']['value']);
		$listLimit = date('Y-m-d', strtotime('-1 day')) . ' 23:59:59';
		$this->db->select('patient_package.start_date, patient_package.end_date, patient.branch_id, patient.doctor_id, patient.uhid,patient.id as patientId,
							patient.patient_id, patient.type,patient.status as patient_status, register.patient, register.parent_name, register.gender,register.age, register.contact_number, 
							register.city, register.state,branch.name as branch_name
')							
						  ->from('patient_package')
						  ->join('(SELECT MAX(pp.id) AS max_id
							 		FROM patient_package pp
							 		INNER JOIN patient p ON p.id = pp.patient_id
							 		GROUP BY p.uhid
							 	) AS latest_pp', 'latest_pp.max_id = patient_package.id', 'INNER')
						  ->join('patient', 'patient.id = patient_package.patient_id', 'inner')
						  ->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left')
    					  ->join('registration as register', 'register.id=patient.patient_id', 'left')
						  ->join('branch', 'branch.id=patient.branch_id', 'LEFT')
						  ->where('patient_discharge.id IS NULL')
						  ->where('patient_package.id IS NOT NULL')
						  ->where('patient.status','active')
						  ->where_in('patient.type', ['day_care', 'ipd']);		
		if( $session['login_branch']  >  0){
			$this->db->where('patient.branch_id', $session['login_branch']);
		}
	
		if( !empty($request['columns'][2]['search']['value'] ) ){
			$this->db->where('patient.uhid LIKE', "{$request['columns'][2]['search']['value']}%");
		}elseif(!empty($request['columns'][3]['search']['value'] )){
			$this->db->where('register.patient LIKE', "%{$request['columns'][3]['search']['value']}%");
		}
		/*elseif(!empty($request['columns'][4]['search']['value'] )){
			$this->db->where('register.contact_number LIKE', "{$request['columns'][4]['search']['value']}%");
		}*/else{
			
			if( !empty($request['columns'][7]['search']['value'] ) ){
				$explodeDate = explode('__',$request['columns'][7]['search']['value']);
				$startDate = $explodeDate[0];
				$endDate = $explodeDate[1];
				$this->db->where('patient_package.start_date >=', date('Y-m-d 00:00:00', strtotime($startDate)))
								->where('patient_package.end_date <=', date('Y-m-d 23:59:59', strtotime($endDate)));
				//$this->db->where('patient_package.end_date <=', $listLimit);					
			}else{
				//$this->db->where('patient_package.start_date >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
								//->where('patient_package.end_date <=', date('Y-m-d 23:59:59'))
				$this->db->where('patient_package.end_date <=', $listLimit);				
			}
		}
		if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('patient.branch_id', $request['columns'][1]['search']['value']);
		}

	}
	function dischargeCountRecord($session, $request){
		$this->dischargeGetListing($session, $request);
		return $this->db->count_all_results();
	}

	function dischargeListing($session, $request){
		$this->dischargeGetListing($session, $request);
		return $this->db->order_by('patient_discharge.created_at', 'desc')
		->limit($request['length'], $request['start'])->get()->result();

	}
	function pendingDischargeCountRecord($session, $request){
		$this->db = $this->load->database('slave', TRUE);
		$this->pendingDischargeGetListing($session, $request);
		return $this->db->count_all_results();
	}
	
	function pendingDischargeListing($session, $request){
		$this->db = $this->load->database('slave', TRUE);
		$this->pendingDischargeGetListing($session, $request);
		return $this->db->order_by('patient_package.end_date', 'desc')
		->limit($request['length'], $request['start'])->get()->result();
		// dd($this->db->last_query());die;
	  //echo "<pre>";
	  //print_r($result); die;

	}
	/** Get limit patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_patient($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');	
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number,panel_patient_payment.file_status,panel_patient_payment.payment_status, branch.name as branch_name,patient_package.end_date as package_end_date');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id AND patient_room.status="active"', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id  AND panel_patient_payment.patient_type="ipd"', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		 $this->db->join('patient_package', "patient_package.patient_id = patient.id AND patient_package.status = 'active'", 'LEFT');
		
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('patient.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.uhid');
        $result = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


    /** function to add new patient
	 *@param $params - data set to add record
	 *
     */
    function add_patient($params){
	    //$params = $params + ['status' => 'inactive'];
        $this->db->insert('patient',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    /** function to update patient
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

    /** function to delete patient
	 *@param $id - primary key to delete record
	 *
     */
    function delete_patient($id){
        $status = $this->db->delete('patient',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		/** Get limit patient by Doctor
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function doctor_limit_patient($limit, $start){
		$doctor_id=$this->session->userdata('id');
		$this->db->where('doctor_id',$doctor_id);
		$this->db->where('status','active');
		$this->db->order_by('id', 'desc');
        $this->db->limit($limit, $start);
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Count patient rows
	 *
     */
	function doctor_count_patient(){
	   $doctor_id=$this->session->userdata('id');
	   $this->db->where('doctor_id',$doctor_id);
	   $this->db->where('status','active');
       $result = $this->db->from("patient")->count_all_results();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	 //get patient all details

	 function get_patient_details($id){
		 //$this->db->select('patient.*, registration.patient, ptr.room_id, ptr.bed_number, ptr.room_attendant_id, ptr.remark as room_remark, medicine.medicine_id, medicine.doctor_id as medicine_doctor, medicine.room_attendant_id as medicine_attendant_id, medicine.remark as medicine_remark, report.report_name, report.report_image, report.remark as report_remart');
		$this->db->select('patient.*, registration.patient, registration.parent_name, registration.contact_number, registration.address,registration.age,registration.gender, ptr.room_id, ptr.bed_number, ptr.room_attendant_id, ptr.remark as room_remark, medicine.medicine_id, medicine.doctor_id as medicine_doctor, medicine.room_attendant_id as medicine_attendant_id, medicine.remark as medicine_remark, report.report_name, report.report_image, report.remark as report_remart,registration.patient_type');	
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->join('patient_room ptr', 'ptr.patient_id=patient.patient_id', 'left');
		 $this->db->join('patient_medicine medicine', 'medicine.patient_id=patient.patient_id', 'left');
		 $this->db->join('patient_report report', 'report.patient_id=patient.patient_id', 'left');
		 $this->db->where('patient.id',$id);
		 //$this->db->where('patient.status','active');
         $this->db->order_by('patient.id', 'desc');
		 $this->db->order_by('ptr.id', 'desc');
		 $this->db->order_by('medicine.id', 'desc');
		 $this->db->order_by('report.id', 'desc');
        $result = $this->db->get('patient')->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	//function for add patient report
	function add_patient_report($params){
        $this->db->insert('patient_report',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

		 /** Get patient report by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_report($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_report',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		/** Get limit day care patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_daycare_patient($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,panel_patient_payment.file_status,panel_patient_payment.payment_status,branch.name as branch_name');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient.created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('patient.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','day_care');
		$this->db->order_by('patient.id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    /** Count day care patient rows
	 *
     */
	function get_count_daycare_patient(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
	    $this->db->where('status','active');
	    $this->db->where('type','day_care');
        $result = $this->db->from("patient")->count_all_results();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		//function for add patient revisit
	function add_patient_revisit($params){
        $this->db->insert('patient_revisit',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

		 /** Get patient revisit by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_revisit($id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_revisit',array('patient_id'=>$id))->result_array();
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
    function get_patient_visit_detail($patient_id){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient',array('patient_id'=>$patient_id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


			 /** Get patient report by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_report($id){
		$this->db->where('patient_type', 'opd');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_report',array('patient_id'=>$id))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	/** Get limit Doctor patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_doctor_patient(){
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id AND patient_room.status="active"', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');

		 $branchId=$this->session->userdata('login_branch');
         $doctorId=$this->session->userdata('id');
         $login_type=$this->session->userdata('login_type');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		//if($doctorId>0 && $login_type=='doctor'){
		//$this->db->where('patient.doctor_id',$doctorId);
		//}
        //$this->db->where('created_at', date('Y-m-d'));
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->order_by('patient.id', 'desc');

        $result = $this->db->get('patient')->result_array();
		//echo "<pre>";
		//print_r($result); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		/** Get DAycare Doctor patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_doctor_daycare_patient(){
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $branchId=$this->session->userdata('login_branch');
         $doctorId=$this->session->userdata('id');
         $login_type=$this->session->userdata('login_type');
         $listLimit=date('Y-m-d', strtotime('-1 month'));
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		if($doctorId>0 && $login_type=='doctor'){
		$this->db->where('patient.doctor_id',$doctorId);
		}
		$this->db->where('patient.created_at >',$listLimit);
        $this->db->where('patient.status','active');
		$this->db->where('patient.type','day_care');
		$this->db->order_by('patient.id', 'desc');

        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


		/** Get limit Doctor patient notification
 *@param $limit - limit of query , $start - start of db table index to get query
 *
	 */
	function get_limit_doctor_patient_notification(){
	   $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number');
			 $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
			 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
	   $this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
			 $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
	   $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
	   $branchId=$this->session->userdata('login_branch');
			 $doctorId=$this->session->userdata('id');
			 $login_type=$this->session->userdata('login_type');
	  if($branchId>0){
	    $this->db->where('patient.branch_id',$branchId);
	   }
	  //if($doctorId>0 && $login_type=='doctor'){
	  //$this->db->where('patient.doctor_id',$doctorId);
  	  //}

	  $this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
	  $this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
	  $this->db->where('patient.status','active');
	  $this->db->where('patient.type','ipd');
	  $this->db->order_by('patient.id', 'desc');

			$result = $this->db->get('patient')->result_array();
			// print_r($this->db->last_query());
	  //echo "<pre>";
	  //print_r($result); die;
	  $db_error = $this->db->error();
	  if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	  }
	  return $result;
	}


	/** Get DAycare Doctor patient Notification
 *@param $limit - limit of query , $start - start of db table index to get query
 *
	 */
	function get_doctor_daycare_patient_notification(){
	 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name');
			 $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
			 $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
	 $branchId=$this->session->userdata('login_branch');
			 $doctorId=$this->session->userdata('id');
			 $login_type=$this->session->userdata('login_type');
			 //$listLimit=date('Y-m-d', strtotime('-1 month'));
	if($branchId>0){
	 $this->db->where('patient.branch_id',$branchId);
	}
	if($doctorId>0 && $login_type=='doctor'){
	$this->db->where('patient.doctor_id',$doctorId);
	}
	// $this->db->where('patient.created_at >',$listLimit);
	$this->db->where('patient.created_at >=', date('Y-m-d')." 00:00:00");
	$this->db->where('patient.created_at <=', date('Y-m-d')." 23:59:59");
			$this->db->where('patient.status','active');
	$this->db->where('patient.type','day_care');
	$this->db->order_by('patient.id', 'desc');

			$result = $this->db->get('patient')->result_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
	}


	//function for add patient discharge
	function add_patient_discharge($params){
        $this->db->insert('patient_discharge',$params);
	    $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}
	
	function checkPatientDischargeExist($patientId){
		$exist = $this->db->where('patient_id', $patientId)
			->get('patient_discharge')->num_rows();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $exist;
	}
	
	function get_ipd_discharge_patient_details($id){
		$this->db->select('patient_discharge.*, patient.patient_id as registration_id, patient.branch_id, patient.created_at as registration_date, registration.patient,patient.id as patient_id ');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->join('patient_discharge', 'patient.id=patient.patient_id', 'left');
		$this->db->where('patient.id',$id);
		$this->db->order_by('patient.id', 'desc');
	   $result = $this->db->get('patient')->row_array();
	   $db_error = $this->db->error();
	   if (!empty($db_error['code'])){
		   echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		   exit;
	   }
	   return $result;
   }

	/** function to update patient discharge summary
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_discharge($id,$params){
        $this->db->where('patient_id',$id);
        $status = $this->db->update('patient_discharge',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }


		//function for add patient discharge
	function get_branch_doctor_discharge_patient(){
		$doctorId=$this->session->userdata('id');
        $branchId=$this->session->userdata('login_branch');
        $listLimit=date('Y-m-d', strtotime('-1 month'));
		$this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, patient.branch_id, patient.doctor_id,patient.patient_id');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->where('patient.branch_id',$branchId);
		$this->db->where('patient.doctor_id',$doctorId);
		$this->db->where('patient_discharge.created_at >',$listLimit.' 23:23:59');
		$this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}

	//get patient all details

	 function get_discharge_patient_details($id){
		 $this->db->select('patient_discharge.*, patient.patient_id as registration_id, patient.branch_id, patient.created_at as registration_date, registration.patient');
		 $this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->where('patient_discharge.patient_id',$id);
	     $this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		//function for add patient discharge
	function get_discharge_patient_list(){
		$branchId=$this->session->userdata('login_branch');
		  $listLimit=date('Y-m-d', strtotime('-1 month'));
        $this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, patient.branch_id, patient.doctor_id,patient.patient_id,panel_patient_payment.file_status,panel_patient_payment.payment_status');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment', 'panel_patient_payment.uhid= patient_discharge.uhid', 'LEFT');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient_discharge.created_at >',$listLimit.' 23:23:59');
		$this->db->group_by('patient_discharge.id', 'desc');
		$this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}

	function get_pending_discharge_patient_list() {
	$this->db = $this->load->database('slave', TRUE);	
    $branchId = $this->session->userdata('login_branch');
    $listLimit = date('Y-m-d', strtotime('-1 day')) . ' 23:59:59';

    $this->db->select('
        patient_package.*,
        patient.branch_id,
        patient.doctor_id,
        patient.patient_id
    ');
    
    $this->db->from('patient_package');
    $this->db->join('patient', 'patient.id = patient_package.patient_id', 'inner');

    // Exclude patients who are already discharged
    $this->db->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left');
    $this->db->where('patient_discharge.id IS NULL');

    if ($branchId > 0) {
        $this->db->where('patient.branch_id', $branchId);
    }

    // Add filter for patient type
    $this->db->where_in('patient.type', ['day_care', 'ipd']);

    // Date filter
    $this->db->where('patient_package.end_date <=', $listLimit);

    // Group and order
    $this->db->group_by('patient_package.id');
    $this->db->order_by('patient_package.id', 'desc');

    $result = $this->db->get()->result_array();

    $db_error = $this->db->error();
    if (!empty($db_error['code'])) {
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
    }
	return $result;
}

	 /** Get patient therapy by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_therapy($id,$type){
        $this->db->order_by('id', 'desc');
        if($type=='opd'){
        $result = $this->db->get_where('patient_therapy',array('patient_id'=>$id,'patient_type' => 'opd'))->result_array();    
        }else{    
        $result = $this->db->get_where('patient_therapy',array('patient_id'=>$id,'patient_type !=' => 'opd'))->result_array();
        }
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		//function for add patient therapy
	function add_patient_therapy($params){
        $this->db->insert('patient_therapy',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

	   /** function to update patient
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_therapy($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_therapy',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	 /** function to update patient medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function pharmacist_medicine_update($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_medicine',$params);
        //echo $this->db->last_query(); die;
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

	/** get patient discount detail by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_discount($params){
		$patient_id=$params['patient_id'];
		$discount_type=$params['discount_type'];
		$patient_type=$params['patient_type'];
	    $result = $this->db->get_where('patient_discount',array('patient_id'=>$patient_id,'discount_type'=>$discount_type,'patient_type'=>$patient_type,'invoice_id'=>NULL))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	//function for add patient discount
	function add_patient_discount($params)
	{
        $this->db->insert('patient_discount', $params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if(!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
	}

	 //get patient all details

	 function get_after_discharge_patient_detail($id){
		 $this->db->select('patient.*, registration.patient, medicine.medicine_id, medicine.doctor_id as medicine_doctor, medicine.room_attendant_id as medicine_attendant_id, medicine.remark as medicine_remark, meta.meta_value');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->join('patient_medicine medicine', 'medicine.patient_id=patient.patient_id', 'left');
		 $this->db->join('meta', 'meta.post_id=patient.id', 'left');
		 $this->db->where('patient.id',$id);
		 $this->db->where('patient.status','inactive');
         $this->db->order_by('patient.id', 'desc');
		 $this->db->order_by('medicine.id', 'desc');
	    $result = $this->db->get('patient')->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


	 /** function to add new patient
	 *@param $params - data set to add record
	 *
     */
    function add_patient_shifted($params){
        $this->db->insert('patient_shifted',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

	/** function to get daily doctor visit
	 *@param $params - data set to add record
	 *
     */
	function get_daily_doctor_visit(){
	    $doctorId=$this->session->userdata('id');
        $branchId=$this->session->userdata('login_branch');
		$this->db->select('patient.*, patient_package.package_id, patient_package.package_name, patient_package.start_date,patient_package.end_date,registration.patient as patient_name');
		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'left');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->where('patient.branch_id',$branchId);
		$this->db->where('patient.doctor_id',$doctorId);
		$this->db->where('patient_package.status','active');
		$this->db->order_by('patient.id', 'desc');
	    $result = $this->db->get('patient')->result_array();
		//echo "<pre>"; print_r($result);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}

	/** Get all day care patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_all_daycare_patient($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');	
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);
		}
		$this->db->where('status','active');
		$this->db->where('type','day_care');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get patient as per filter
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_filter_patient($param, $branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');	
		$this->db->select('patient.*,registration.patient_type,patient_package.end_date as package_end_date');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->join('patient_package', "patient_package.patient_id = patient.id AND patient_package.status = 'active'", 'LEFT');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		if($param=='yesterday'){
		$this->db->where('patient.created_at >', date("Y-m-d", strtotime("yesterday")).' 00:00:00');
        $this->db->where('patient.created_at <', date("Y-m-d", strtotime("yesterday")).' 23:59:59');
		}elseif($param=='normal'){
		 $this->db->where('registration.patient_type','NORMAL');
		}elseif($param=='cghs'){
		 $this->db->where('registration.patient_type','CGHS');
		}elseif($param=='dghs'){
		 $this->db->where('registration.patient_type','DGHS');
		}elseif($param=='capf'){
		 $this->db->where('registration.patient_type','CAPF');
		}elseif($param=='rghs'){
		 $this->db->where('registration.patient_type','RGHS');
		}elseif($param=='govt'){
		$this->db->group_start();
		$this->db->where('registration.patient_type','Punjab Govt Employees');
        $this->db->or_where('registration.patient_type','Himachal Govt Employees');
        $this->db->group_end();
		}elseif ($param == 'revisit') {
			 $this->db->join("(
				SELECT uhid
				FROM patient
				WHERE type = 'ipd'
				GROUP BY uhid
				HAVING COUNT(DISTINCT DATE(created_at)) > 1
			) revisit", "revisit.uhid = patient.uhid", "inner");
		}elseif($param == 'tpa'){
			$this->db->where_in('registration.patient_type', ['TPA (Private Insurance)', 'TPA']);
		}elseif ($param == 'prebooking'){
			$this->db->where('patient.pre_booking', 'yes');
		}
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->order_by('patient.id', 'desc');
        $result = $this->db->get('patient')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** today discharge patient
	*
    */
	function today_discharge_patient(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('patient.*,patient_package.package_id,patient_package.end_date');
		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'left');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient_package.end_date',date('Y-m-d'));
		$this->db->where('patient_package.status','active');
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
	    $result = $this->db->get("patient")->result_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

 /** function to add patient LAMA
	 *@param $params - data set to add record
	 *
     */
    function add_patient_lama($params){
        $this->db->insert('patient_lama',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

 /** check exist patient by OPD id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_by_opdid($id){
		$this->db->where('status','active');
	    $this->db->where('patient_opd_id',$id);
        $result = $this->db->from("patient")->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

   /** function to get medicine barcode detail by product id
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
	function get_barcode_detail_by_patient_med_id($patient_medicine_id){
		$this->db->where('patient_medicine_id',$patient_medicine_id);
		$this->db->where('branch_id', getBranch());
	    $result = $this->db->get('medicine_barcode_detail')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	  function get_patient_product_orders($patient_id){
       $this->db->order_by('id', 'desc');
	   $this->db->where('medicine_type!=', 'outside');
	   $this->db->where('status', 'completed');
	   $this->db->where('order_id !=', NULL);
	   $result = $this->db->get_where('patient_medicine',array('patient_id'=>$patient_id))->result_array();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

		 /** function to update patient open free medicine
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function pharmacist_open_medicine_update($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_open_free_medicine',$params);
        //echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	//function for add patient service
	function add_patient_service($params){
        $this->db->insert('patient_services',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

	   	 /** Get patient Service by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_therapy_services($id){
		$this->db->where_in('service_subcategory', ['Panchakarma', 'Panchkarma1', 'Naturopathy', 'SERVICE']);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_services',array('patient_id'=>$id))->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

		   /** function to update service
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_patient_service($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_services',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

			/** Get cghs
	 *
     */

     function get_cghs_patient_details($id){
        $this->db->select('patient.*,patient.uhid,branch.address,branch.state,branch.district,branch.pin_code,branch.phone_number,branch.branch_logo,registration.patient,registration.pin_code as patient_pincode,registration.address as patient_address,registration.state as patient_state,registration.city as patient_city,registration.email_address,registration.parent_name,registration.gender,registration.age,patient.created_at,registration.contact_number,patient.diagnosis,doctor.name,registration.surgeries,patient.entry_fee');
        $this->db->join('branch','branch.id=patient.branch_id','LEFT');
		$this->db->join('doctor','doctor.id=patient.doctor_id','LEFT');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
        $this->db->where('patient.id',$id);
        $result = $this->db->get('patient')->row_array();
        // echo $this->db->last_query();
        if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
        return $result;
     }
	 	public function count_patient_therapy($id) {
		$this->db->select('count(*) as total,patient_therapy.*');
		$this->db->where('patient_id',$id);
		$this->db->where('status','completed');
		$this->db->group_by('therapy_id');
	    $result= $this->db->get('patient_therapy')->result_array();
		//  $this->db->last_query();
        return $result;
   }

   	 /** function to update all patient service
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	 function update_all_patient_service($id,$params){
	  $this->db->where('id',$id);
	  $this->db->where('status','pending');
	  $this->db->group_start()->where('therapy_date <=', $params['therapy_date'])->or_where('therapy_date IS NULL', null, false)->group_end();
	  $status = $this->db->update('patient_services',$params);
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
	 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	 exit;
	 }
	 return $status;
	 }

	 /** function to update all patient therapy
	 *@param $id - primary key to update record,$params - data set to add record
	 *
	 */
	 function update_all_patient_therapy($id,$params){
	    $this->db->where('id',$id);
	    $this->db->where('status','pending');
	    $this->db->group_start()->where('therapy_date <=', $params['therapy_date'])->or_where('therapy_date IS NULL', null, false)->group_end();
	    if($params['therapy_completed_date']){
		    $params['therapy_date']=$params['therapy_completed_date'];
		    unset($params['therapy_completed_date']); 	
		}
		$status = $this->db->update('patient_therapy',$params);
	 $db_error = $this->db->error();
	 if (!empty($db_error['code'])){
	  echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	  exit;
	 }
	 return $status;
	 } 

	/** function to recall/delete discharge patient
	 *@param $id - primary key to delete record
	 *
     */
    function delete_recall_discharge_patient($pid){
        $status = $this->db->delete('patient_discharge',array('patient_id'=>$pid));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	function show_attendent_patient($id){
        $this->db->where('id',$id);
        $status = $this->db->get('beds')->row_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	public function get_available_beds_by_roomss($room_id){
        $this->db->where('room_id',$room_id);
		$this->db->where('available','yes');
		$result = $this->db->get('beds')->result_array();
		//echo json_encode($result);
		return $result;
	}
	 /** Get panel by branch
	 *
     */

	 function get_branch_panel_by_id($branchId){
        if($branchId>0){
			$this->db->where('id',$branchId);
		}
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->row_array();
        // echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
	       echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

    		//function for add patient form
	function add_patient_form($params){
        $this->db->insert('patient_form',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}

		   	 /** Get patient form
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_form($uhid){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get_where('patient_form',array('uhid'=>$uhid,'status'=>'active'))->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function get_discount_app($patient_id){
        $this->db->where('patient_id',$patient_id);
        $this->db->where('discount_type','service');
        $this->db->where('status','approved');
        $this->db->where('invoice_id',null);
        $data = $this->db->get('patient_discount')->row_array();
        return $data;
    }

    public function get_discount_medicine_app($patient_id){
        $this->db->where('patient_id',$patient_id);
        $this->db->where('discount_type','product');
        $this->db->where('status','approved');
        $this->db->where('invoice_id',null);
        $data = $this->db->get('patient_discount')->row_array();
        return $data;
    }


		/** Get investigation required by id
	 *@param $id - primary key to get record
	 *
	 */
	function get_investigation_required_detail($id)
	{
		$branchId = $this->session->userdata('login_branch');
$this->db->select('pre_registration.id,pre_registration.branch_id,pre_registration.patient,pre_registration.gender,pre_registration.age,pre_registration.contact_number,pre_registration.uhid,video.patient_id,branch.address,branch.state,branch.district,branch.pin_code,branch.phone_number,patient_investigation_required.remarks,patient_investigation_required.LFT,patient_investigation_required.LP,patient_investigation_required.RT,patient_investigation_required.UE,patient_investigation_required.DIABETES,patient_investigation_required.CARDIOLOGY,patient_investigation_required.RAD,patient_investigation_required.SE,patient_investigation_required.GDI,patient_investigation_required.HP,patient_investigation_required.ENDOCRINOLOGY,patient_investigation_required.SA,patient_investigation_required.NEUROLOGY,patient_investigation_required.HEMATOCRIT,patient_investigation_required.DEFICIENCIES,patient_investigation_required.TUBERCULOSIS,patient_investigation_required.ALLERGY,patient_investigation_required.TM,patient_investigation_required.RADIOLOGY,patient_investigation_required.created_at');
		$this->db->join('video', 'video.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('branch', 'branch.id=pre_registration.branch_id', 'LEFT');
		$this->db->join('patient_investigation_required', 'patient_investigation_required.patient_id=pre_registration.id', 'LEFT');
		$this->db->join('doctor', 'doctor.branch_id=pre_registration.branch_id', 'LEFT');
		$this->db->where('pre_registration.id', $id);
		$result = $this->db->get('pre_registration')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** function to add investigation
	 *@param $params - data set to add record
	 *
     */
    function add_investigation_required($params){
        $this->db->insert('patient_investigation_required',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

  /** count investigation by id
	 *@param $id - primary key to get record
	 *
     */
	function count_investigation_required($id){
	   $this->db->where('patient_id',$id);
       $result = $this->db->from("patient_investigation_required")->count_all_results();
	   // echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


 /** function to update investigation
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_investigation_required($id,$params){
        $this->db->where('patient_id',$id);
        $status = $this->db->update('patient_investigation_required',$params);
        // echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }


		function get_patientcghs_details($id){
			$this->db->select('patient.*,appointment.uhid,branch.address,branch.state,branch.district,branch.pin_code,branch.phone_number,registration.patient,registration.pin_code as patient_pincode,registration.address as patient_address,registration.state as patient_state,registration.city as patient_city,registration.email_address,registration.parent_name,registration.gender,registration.age,appointment.date_app,registration.contact_number,appointment.diagnosis,doctor.name,registration.surgeries,appointment.doctor_fee,registration.occupation,registration.religion,registration.blood_group,registration.marital_status,registration.addiction,registration.surgeries,registration.guardian_name,registration.guardian_mobile,registration.spouse_name,registration.spouse_mobile,registration.guardian_name2,registration.guardian_mobile2,appointment.blood_pressure,appointment.updated_at,appointment.sugar_level,registration.weight,registration.remark,initial_assessment.Tongue,initial_assessment.Eyes,initial_assessment.Nail,initial_assessment.vata,initial_assessment.pitta,initial_assessment.kapha,initial_assessment.chief_complaint,initial_assessment.history_of_illness,initial_assessment.Investigation,initial_assessment.ragiology_finding,initial_assessment.poorav_karma,initial_assessment.pradhan_karma,initial_assessment.paschat_karma,initial_assessment.fever,initial_assessment.cough,initial_assessment.throat,initial_assessment.diarrhea,initial_assessment.breathlessness,initial_assessment.astha,initial_assessment.other,initial_assessment.travel,initial_assessment.contact_history,initial_assessment.visit_perpose,initial_assessment.positive_patient,initial_assessment.crowded_market,initial_assessment.immunity,initial_assessment.aarogya_setu,initial_assessment.diet_history,initial_assessment.time_period,initial_assessment.diagnosis_treatment,initial_assessment.experience,initial_assessment.problem,initial_assessment.respect,feel_during,initial_assessment.confidence,initial_assessment.change_dep,initial_assessment.treatment,initial_assessment.dharn,initial_assessment.gastroenterology,initial_assessment.pulmonary_system,initial_assessment.dermatological,initial_assessment.nervous_system,registration.religion,appointment.uhid,registration.diet_type,initial_assessment.referring_clinician,initial_assessment.reason,initial_assessment.1diabetes,initial_assessment.htn,initial_assessment.cad,initial_assessment.thyroid,initial_assessment.allergictext,initial_assessment.vitaminstext,initial_assessment.injuriestext,initial_assessment.chronic_illnessestext,initial_assessment.medicationstext,initial_assessment.anxietytext,initial_assessment.binge_eatingtext,initial_assessment.depressiontext,initial_assessment.anxietytext,initial_assessment.appetite,initial_assessment.food_habits,initial_assessment.daily_working_hours,initial_assessment.exercise,initial_assessment.job_profile,initial_assessment.height,initial_assessment.allergic,initial_assessment.vitamins,initial_assessment.injuries,initial_assessment.chronic_illnesses,initial_assessment.medications,initial_assessment.anxiety,initial_assessment.depression,initial_assessment.binge_eating,initial_assessment.diabetes1text,initial_assessment.htntext,initial_assessment.cadtext,initial_assessment.thyroidtext,initial_assessment.mentrualtext');
			$this->db->join('appointment','appointment.id=patient.patient_opd_id', 'left');
			$this->db->join('branch','branch.id=appointment.branch_id','LEFT');
		 $this->db->join('doctor','doctor.id=appointment.doctor_id','LEFT');
		 $this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		 $this->db->join('initial_assessment','initial_assessment.patient_id=appointment.id', 'left');
			$this->db->where('patient.id',$id);
			$result = $this->db->get('patient')->row_array();
			// echo $this->db->last_query();
			if (!empty($db_error['code'])){
				 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				 exit;
			 }
			return $result;
	 }

	 function get_patientDayCare($id){
		$this->db->select('patient.*,registration.uhid,branch.address,branch.state,branch.district,branch.pin_code,branch.phone_number,registration.patient,registration.pin_code as patient_pincode,registration.address as patient_address,registration.state as patient_state,registration.city as patient_city,registration.email_address,registration.parent_name,registration.gender,registration.age,appointment.date_app,registration.contact_number,appointment.diagnosis,doctor.name,registration.surgeries,appointment.doctor_fee,registration.occupation,registration.religion,registration.blood_group,registration.marital_status,registration.addiction,registration.surgeries,registration.guardian_name,registration.guardian_mobile,registration.spouse_name,registration.spouse_mobile,registration.guardian_name2,registration.guardian_mobile2,appointment.blood_pressure,appointment.updated_at,appointment.sugar_level,registration.weight,registration.remark,initial_assessment.Tongue,initial_assessment.Eyes,initial_assessment.Nail,initial_assessment.vata,initial_assessment.pitta,initial_assessment.kapha,initial_assessment.chief_complaint,initial_assessment.history_of_illness,initial_assessment.Investigation,initial_assessment.ragiology_finding,initial_assessment.poorav_karma,initial_assessment.pradhan_karma,initial_assessment.paschat_karma,initial_assessment.fever,initial_assessment.cough,initial_assessment.throat,initial_assessment.diarrhea,initial_assessment.breathlessness,initial_assessment.astha,initial_assessment.other,initial_assessment.travel,initial_assessment.contact_history,initial_assessment.visit_perpose,initial_assessment.positive_patient,initial_assessment.crowded_market,initial_assessment.immunity,initial_assessment.aarogya_setu,initial_assessment.diet_history,initial_assessment.time_period,initial_assessment.diagnosis_treatment,initial_assessment.experience,initial_assessment.problem,initial_assessment.respect,feel_during,initial_assessment.confidence,initial_assessment.change_dep,initial_assessment.treatment,initial_assessment.dharn,initial_assessment.gastroenterology,initial_assessment.pulmonary_system,initial_assessment.dermatological,initial_assessment.nervous_system,registration.religion,registration.diet_type,initial_assessment.referring_clinician,initial_assessment.reason,initial_assessment.1diabetes,initial_assessment.htn,initial_assessment.cad,initial_assessment.thyroid,initial_assessment.allergictext,initial_assessment.vitaminstext,initial_assessment.injuriestext,initial_assessment.chronic_illnessestext,initial_assessment.medicationstext,initial_assessment.anxietytext,initial_assessment.binge_eatingtext,initial_assessment.depressiontext,initial_assessment.anxietytext,initial_assessment.appetite,initial_assessment.food_habits,initial_assessment.daily_working_hours,initial_assessment.exercise,initial_assessment.job_profile,initial_assessment.height,initial_assessment.allergic,initial_assessment.vitamins,initial_assessment.injuries,initial_assessment.chronic_illnesses,initial_assessment.medications,initial_assessment.anxiety,initial_assessment.depression,initial_assessment.binge_eating,initial_assessment.diabetes1text,initial_assessment.htntext,initial_assessment.cadtext,initial_assessment.thyroidtext,initial_assessment.mentrualtext');
		$this->db->join('appointment','appointment.id=patient.patient_opd_id', 'left');
		$this->db->join('branch','branch.id=patient.branch_id','LEFT');
		$this->db->join('doctor','doctor.id=patient.doctor_id','LEFT');
		$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		$this->db->join('initial_assessment','initial_assessment.patient_id=appointment.id', 'left');
		$this->db->where('patient.patient_id',$id);
		$result = $this->db->get('patient')->row_array();
		// echo $this->db->last_query();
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


		function list_patient_pdf_files_by_uhid($uhid,$patientType) {
			$branchId=$this->session->userdata('login_branch');

			$this->db->select('patient_pdf_file.*,branch.id as branch_id,branch.name as branch_name');
			$this->db->join('branch', 'branch.id=patient_pdf_file.branch_id', 'left');
			$this->db->where('patient_pdf_file.uhid',$uhid);
			// $this->db->where('patient_pdf_file.patient_type',$patientType);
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
			$this->db->select('patient.*');
			$this->db->where('patient.uhid',$uhid);
			$this->db->order_by('patient.id', 'desc');
			$result = $this->db->get('patient')->row_array();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
			 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			 exit;
			}
			return $result;
		 }

	function getPatientVisit($request, $columns, $selectedOption){

		$where = [
			'p.branch_id' => $this->session->userdata('login_branch')
		];
		$endDate = date('Y-m-d 00:00:00',strtotime("-1 months"));
		$startDate   = date('Y-m-d 00:00:00',strtotime("{$endDate} -45 days"));

		$query = $this->db->select('p.patient_id, p.uhid,registration.patient as parent_name,registration.gender,registration.city,registration.state, p.created_at,p.doctor_id as pDoctorId, orders.created_at as ocreated, orders.doctor_id as oDoctorId')
						->join('orders','orders.patient_uhid = p.uhid','left')
						->join('registration','registration.uhid = p.uhid','left')
						->where($where);
		if( $selectedOption == 'self' ){
			$query = $query->group_start()
						->where('p.doctor_id', $this->session->userdata('id'))
						->or_where('orders.doctor_id', $this->session->userdata('id'))
						->group_end();
		}

		$query	=	$query->group_start()
							->where("p.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
							->where("orders.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
						->group_end();
				if( !empty($request['search']['value']) ){
					$query = $query->group_start()
								->where('registration.patient LIKE',"{$request['search']['value']}%")
								->or_where('registration.gender LIKE',"{$request['search']['value']}%")
								->or_where('registration.city LIKE',"{$request['search']['value']}%")
								->or_where('registration.state LIKE',"{$request['search']['value']}%")
								->group_end();
				}

		$query	= $query->order_by('p.id desc')
						->group_by('p.id');
		$cloneQuery = clone $query;
		$totalRecord = $cloneQuery->get('patient p')->num_rows();
		$query	= $query->limit($request['length'], $request['start'])
						->get('patient p')->result_array();
		$data = [];
		if( $query ){
			foreach($query as $value){
				if( $value['created_at'] > $value['ocreated'] ){
					$checkDate = $value['created_at'];
				}else{
					$checkDate = $value['ocreated'];
				}
				$data[] = $value + ['visit_date' => $checkDate];
			}
		}

		$result = [
			'result'        => $data,
			'total_record'  => $totalRecord
		];

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function getPatientDetails($whereClause){
		$where = [
			'p.branch_id' => $this->session->userdata('login_branch')
		];
		$result = $this->db->select('p.patient_id, p.uhid,registration.patient as parent_name, registration.gender,registration.city,registration.state, registration.contact_number, registration.address, p.created_at,p.doctor_id as pDoctorId, orders.created_at as ocreated, orders.doctor_id as oDoctorId')
						->join('orders','orders.patient_uhid = p.uhid','left')
						->join('registration','registration.uhid = p.uhid','left')
						->where($where)
						->where($whereClause)->order_by('p.id desc')
						->get('patient p')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	
	/** Progress Note **/
	
	 // Insert data into database
    function saveprogressNote($data) {
        return $this->db->insert('progress_notes', $data);
    }

    // Update data in database
    function updateProgressNote($id, $data) {
        // Check if invoice ID exists
        $existing_record = $this->db->get_where('progress_notes', array('invoice_id' => $id))->row();
    
        if ($existing_record) {
            // If invoice ID exists, update the record
            $this->db->where('invoice_id', $id);
            $this->db->update('progress_notes', $data);
            return $this->db->affected_rows() > 0;
        } else {
            // If invoice ID doesn't exist, insert a new record
            $data['invoice_id'] = $id; // Set invoice_id in $data
            $this->db->insert('progress_notes', $data);
            return $this->db->affected_rows() > 0;
        }
    }


 function getProgressNote($id) {
    $this->db->select('patient_invoices.*, progress_notes.bp, progress_notes.pulse, progress_notes.temprature');    
    if ($this->db->field_exists('invoice_id', 'progress_notes')) {
        $this->db->join('progress_notes', 'progress_notes.invoice_id = patient_invoices.id', 'left');
    } 
   // $this->db->join('progress_notes', 'progress_notes.patient_id = patient_invoices.patient_id');
    $this->db->where('patient_invoices.patient_id', $id);       
    $this->db->where('patient_invoices.patient_type', 'non_opd');
    $this->db->group_by('patient_invoices.id'); // Group by the primary key of patient_invoices table
    $this->db->order_by('patient_invoices.id', 'ASC');
    $result = $this->db->get('patient_invoices')->result_array();

   return $result; 
}

function getProgressFirstNoteCount($id){
    
     $this->db->where('patient_id',$id);
    $result = $this->db->get('progress_notes')->num_rows();
     if ($result > 0) {
        return $result;
    } else {
         return 0;
    }

}

function get_first_invoice($id){
    $this->db->where('patient_id', $id);       
    $this->db->limit(1);

    $query = $this->db->get('patient_invoices');
    if ($query->num_rows() > 0) {
     return $query->row();
    } else {
      return false;
    }

}


function get_invoice_detail($id){
    $this->db->where('id', $id);       

    $query = $this->db->get('patient_invoices');
    if ($query->num_rows() > 0) {
     return $query->row();
    } else {
      return false;
    }

}
	
	 function getProgressNoteById($patientID,$id) {
         $this->db->where('invoice_id', $id);       
         $query = $this->db->get('progress_notes');
        if ($query->num_rows() > 0) {
         return $query->row();
        } else {
            $invoice =  $this->get_first_invoice($patientID);
            $this->db->where('invoice_id', $invoice->id);       
            $query = $this->db->get('progress_notes');
            return $query->row();
        }
    }
    
    function PatientAuthorized($id,$branch_id){
        $this->db->where('id', $id); 
         $this->db->where('branch_id', $branch_id);
         $query = $this->db->get('patient');
         return $query->num_rows();
    }
    
    	/** Get limit patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_panel_patient_list(){
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,room.room_type,room.room_number,beds.bed_number,panel_patient_payment.file_status,panel_patient_payment.payment_status, branch.name as branch_name');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('patient_room', 'patient_room.patient_id=patient.id AND patient_room.status="active"', 'LEFT');
         $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id  AND panel_patient_payment.patient_type="ipd"', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		if(in_array($branchId,PanelPatientFilter)){
		 $this->db->where('patient.patient_panel !=','NORMAL');
		}
		$this->db->where('patient.created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('patient.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->order_by('patient.id', 'desc');
		$this->db->group_by('patient.uhid');
        $result = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    		/** Get limit day care patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_panel_daycare_patient_list(){
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,panel_patient_payment.file_status,panel_patient_payment.payment_status,branch.name as branch_name');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		if(in_array($branchId,PanelPatientFilter)){
		 $this->db->where('patient.patient_panel !=','NORMAL');
		}
		$this->db->where('patient.created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('patient.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','day_care');
		$this->db->order_by('patient.id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function getPatientDischargedetails($patientId,$uhid){
		$this->db->where('patient_id', $patientId);
		$this->db->where('uhid', $uhid);
		$result = $this->db->get('patient_discharge')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

     /** Get clinic day care patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function active_daycare_clinic_patient_export(){
         $UserID=$this->session->userdata('id');
		 $this->db->where('user_id',$UserID);
	     $getUserBranch = $this->db->get('user_branch_access')->row_array();
	     $branchIds=explode(",",$getUserBranch['branch_ids']);
	    
		 $this->db->select('patient.*, registration.patient as patient_name ,registration.scheme_type,registration.gender,branch.name as branch_name');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		 $this->db->where_in('patient.branch_id',$branchIds);
		 $this->db->where('patient.status','active');
		 $this->db->where('patient.type','day_care');
		 $this->db->where('patient.patient_panel !=','NORMAL');
		 $this->db->order_by('patient.id', 'desc');
         $result = $this->db->get('patient')->result_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		return $result;
    }
    
         /** Get clinic day care patient list
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function active_ipd_clinic_patient_export(){
         $UserID=$this->session->userdata('id');
		 $this->db->where('user_id',$UserID);
	     $getUserBranch = $this->db->get('user_branch_access')->row_array();
	     $branchIds=explode(",",$getUserBranch['branch_ids']);
	    
		 $this->db->select('patient.*, registration.patient as patient_name ,registration.scheme_type,registration.gender,branch.name as branch_name');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		 $this->db->where_in('patient.branch_id',$branchIds);
		 $this->db->where('patient.status','active');
		 $this->db->where('patient.type','ipd');
		 $this->db->where('patient.patient_panel !=','NORMAL');
		 $this->db->order_by('patient.id', 'desc');
         $result = $this->db->get('patient')->result_array();
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }
		return $result;
    }
    
         /** function to add new patient
	 *@param $params - data set to add record
	 *
     */
    function add_patient_photo($params){
        $this->db->insert('patient_photo',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
    
     /** Get panel patient photo by id
	 *
     */
    function get_patient_photos($pid){
		$this->db->where('patient_id',$pid);
        $this->db->order_by('created_at', 'desc');
        $result = $this->db->get('patient_photo')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
   /** Get panel patient photo by date and patient id
	 *
     */
    function get_patient_photo_bydate($pid,$date){
        $this->db->where('DATE(created_at)', $date);
		$this->db->where('patient_id',$pid);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_photo')->row_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
        
    function registrationGetListing($session, $request) {
		$this->db->select('pre_registration.*')
				 ->from('pre_registration');
	
		if (_allSession()['group_id'] ==  10) {
			$this->db->where('pre_registration.added_by', _allSession()['id']);
		}

		$this->db->where('pre_registration.lead_type', 'followup');
		$this->db->or_where('pre_registration.himms_booking_followup_checked =', 'followup');

		if (!empty($request['columns'][5]['search']['value'])) {
			$explodeDate = explode('__', $request['columns'][5]['search']['value']);
			$startDate = $explodeDate[0];
			$endDate = $explodeDate[1];
			$this->db->where('pre_registration.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
					 ->where('pre_registration.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
		} else {
			$this->db->where('pre_registration.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
					 ->where('pre_registration.created_at <=', date('Y-m-d 23:59:59'));
		}

		if (!empty($request['columns'][1]['search']['value'])) { 
			$this->db->where('pre_registration.patient LIKE', "%{$request['columns'][1]['search']['value']}%");
		}

		if (!empty($request['columns'][2]['search']['value'])) { 
			$this->db->where('pre_registration.contact_number LIKE', "{$request['columns'][2]['search']['value']}%");
		}


	}
	
	function registrationCountRecord($session, $request) {
		$this->registrationGetListing($session, $request);
		return $this->db->count_all_results();
	}
	
	function registrationListing($session, $request) {
		$this->registrationGetListing($session, $request);
		return $this->db->order_by('pre_registration.created_at', 'desc')
						->limit($request['length'], $request['start'])
						->get()
						->result();
	}

	function followStatusGetListing($session, $request) {
		$this->db->select('followup_status.*')
				 ->from('followup_status');
	
		if (_allSession()['group_id'] ==  10) {
			$this->db->where('followup_status.added_by', _allSession()['id']);
		}


		if (!empty($request['columns'][5]['search']['value'])) {
			$explodeDate = explode('__', $request['columns'][5]['search']['value']);
			$startDate = $explodeDate[0];
			$endDate = $explodeDate[1];
			$this->db->where('followup_status.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
					 ->where('followup_status.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
		} else {
			$this->db->where('followup_status.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
					 ->where('followup_status.created_at <=', date('Y-m-d 23:59:59'));
		}

		if (!empty($request['columns'][1]['search']['value'])) { 
			$this->db->where('followup_status.patient LIKE', "%{$request['columns'][1]['search']['value']}%");
		}

		if (!empty($request['columns'][4]['search']['value'])) { 
			$this->db->where('followup_status.disposition LIKE', "%{$request['columns'][4]['search']['value']}%");
		}

		if (!empty($request['columns'][2]['search']['value'])) { 
			$this->db->where('followup_status.contact_number LIKE', "{$request['columns'][2]['search']['value']}%");
		}


	}
	
	function followStatusCountRecord($session, $request) {
		$request['length'] = $request['rows'];
		$request['start']  = $request['first'];
		
		$this->followStatusGetListing($session, $request);
		return $this->db->count_all_results();
	}
	
	function followStatusListing($session, $request) {
		$request['length'] = $request['rows'];
		$request['start'] = $request['first'];
		
		$this->followStatusGetListing($session, $request);
		return $this->db->order_by('followup_status.created_at', 'desc')
						->limit($request['length'], $request['start'])
						->get()
						->result();
	}
	
			//function for add patient discharge
	function get_panel_patient_paymeny_list($params){
		$branchId=$this->session->userdata('login_branch');
		$listLimit=date('Y-m-d', strtotime('-1 month'));
        $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date, patient_payment.upload_date, patient_payment.upload_amount, patient_payment.recieve_date, patient_payment.recieve_amount, patient_payment.tds_amount, patient_payment.utr_number, patient_payment.remark');
		$this->db->select("SUM(patient_invoices.amount_with_tax) as bill_amount, registration.patient as patient_name,patient.patient_panel");
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment_detail as patient_payment', 'patient_payment.uhid= patient_discharge.uhid AND patient_payment.patient_id=patient_discharge.patient_id', 'LEFT');
		$this->db->join('patient_invoices as patient_invoices', 'patient_invoices.uhid= patient_discharge.uhid AND patient_invoices.patient_id=patient_discharge.patient_id AND patient_invoices.payment_type="service" AND patient_invoices.patient_type="non_opd"', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_discharge.uhid', 'left');
		$this->db->where_not_in('patient.patient_panel',['NORMAL','TPA']);
		if($branchId>0){
		 $this->db->where('patient_discharge.branch_id',$branchId);
		}
		if(!empty($params['uhid'])){
		 $this->db->where('patient_discharge.uhid',$params['uhid']);  
		}
		if(!empty($params['from_date']) && !empty($params['to_date'])){
		 $this->db->where('patient_discharge.discharge_date >=', $params['from_date']);
		 $this->db->where('patient_discharge.discharge_date <=', $params['to_date']);   
		}
		if(empty($params['uhid']) && empty($params['from_date']) && empty($params['to_date'])){
		$this->db->where('patient_discharge.discharge_date >=',$listLimit);
		}
		$this->db->group_by('patient_discharge.id', 'desc');
		$this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->result_array();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}
	
	    		//function for add patient discharge
	function get_panel_patient_paymeny_details($patient_id,$uhid){
		$branchId=$this->session->userdata('login_branch');
	    $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date, patient_payment.upload_date, patient_payment.upload_amount, patient_payment.recieve_date, patient_payment.recieve_amount, patient_payment.tds_amount, patient_payment.utr_number, patient_payment.remark, patient.patient_panel');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment_detail as patient_payment', 'patient_payment.uhid= patient_discharge.uhid AND patient_payment.patient_id=patient_discharge.patient_id', 'LEFT');
		if($branchId>0){
		 $this->db->where('patient_discharge.branch_id',$branchId);
		}
		$this->db->where('patient_discharge.patient_id',$patient_id);
		$this->db->where('patient_discharge.uhid',$uhid);
	    $result = $this->db->get('patient_discharge')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}
	
	function update_panel_patient_payment($params){
	    $userID=$this->session->userdata("id");
	    $patient_id=$params['patient_id'];
	    $patient_uhid=$params['patient_uhid'];
	    $resultExist = $this->db->get_where('panel_patient_payment_detail',array('patient_id'=>$patient_id,'uhid'=>$patient_uhid))->row_array();
        if($resultExist){
        $this->db->where('patient_id',$params['patient_id']);
	    $this->db->where('uhid',$params['patient_uhid']);
        $newParams=array('upload_date'=>$params['upload_date'],'upload_amount'=>$params['upload_amount'],'recieve_date'=>$params['recieve_date'],'recieve_amount'=>$params['recieve_amount'],'tds_amount'=>$params['tds_amount'],'utr_number'=>$params['utr_number'],'remark'=>$params['remark'],'updated_by'=>$userID);
        $result = $this->db->update('panel_patient_payment_detail',$newParams);
        }else{
        $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date');
		$this->db->select("SUM(patient_invoices.amount_with_tax) as bill_amount,patient.patient_panel");
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('patient_invoices as patient_invoices', 'patient_invoices.uhid= patient_discharge.uhid AND patient_invoices.patient_id=patient_discharge.patient_id AND patient_invoices.payment_type="service" AND patient_invoices.patient_type="non_opd"', 'LEFT');
		$this->db->where('patient_discharge.patient_id',$patient_id);
		$this->db->where('patient_discharge.uhid',$patient_uhid);
		$this->db->group_by('patient_discharge.id', 'desc');
	    $getDiacharge = $this->db->get('patient_discharge')->row_array();
        //$newParams=array('patient_id'=>$patient_id,'uhid'=>$patient_uhid,'branch_id'=>$getDiacharge['branch_id'],'panel'=>$getDiacharge['patient_panel'],'discharge_date'=>$getDiacharge['discharge_date'],'bill_amount'=>$getDiacharge['bill_amount'],'upload_date'=>$params['upload_date'],'upload_amount'=>$params['upload_amount'],'recieve_date'=>$params['recieve_date'],'recieve_amount'=>$params['recieve_amount'],'tds_amount'=>$params['tds_amount'],'utr_number'=>$params['utr_number'],'remark'=>$params['remark'],'added_by'=>$userID);
		$newParams=array('patient_id'=>$patient_id,'uhid'=>$patient_uhid,'branch_id'=>$getDiacharge['branch_id'],'panel'=>$getDiacharge['patient_panel'],'discharge_date'=>$getDiacharge['discharge_date'],'bill_amount'=>$getDiacharge['bill_amount'],'upload_date'=>$params['upload_date'],'upload_amount'=>$params['upload_amount'],'recieve_date'=>$params['recieve_date'],'recieve_amount'=>$params['recieve_amount'],'tds_amount'=>$params['tds_amount'],'discount'=>$params['discount'],'utr_number'=>$params['utr_number'],'remark'=>$params['remark'],'added_by'=>$userID);
        $result = $this->db->insert('panel_patient_payment_detail',$newParams);
        }
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	
	//function for get panel patient discharge list with amount
	function get_panel_patient_payment_detail($params){
	    $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date');
		$this->db->select("SUM(patient_invoices.amount_with_tax) as bill_amount,patient.patient_panel");
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('patient_invoices as patient_invoices', 'patient_invoices.uhid= patient_discharge.uhid AND patient_invoices.patient_id=patient_discharge.patient_id AND patient_invoices.payment_type="service" AND patient_invoices.patient_type="non_opd"', 'LEFT');
		$this->db->where('patient_discharge.uhid',$params['uhid']);  
		$this->db->where('patient_discharge.patient_id',$params['patient_id']);  
	    $result = $this->db->get('patient_discharge')->row_array();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;
	}
	function shift_patient_with_type($id, $shifted_to) {
		// Get the existing record
		$this->db->where('id', $id);
		$query = $this->db->get('patient');
		$patient = $query->row_array();

		if (empty($patient)) {
			echo "No patient found with ID: $id";
			return false;
		}

		// Remove 'id' so new record gets new auto-increment id
		unset($patient['id']);

		// Set new type
		$patient['type'] = $shifted_to;
		$patient['status'] = "active";
		$patient['created_at'] = date('Y-m-d H:i:s');

		// Insert new record
		$this->db->insert('patient', $patient);

		// Check for DB error
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		// Return new inserted ID
		return $this->db->insert_id();
	}
	public function getPatientPendingDischargeCount($session)
	{
		$this->db = $this->load->database('slave', TRUE);
		$listLimit = date('Y-m-d', strtotime('-1 day')) . ' 23:59:59';

		$this->db->from('patient_package')
			->join('(SELECT MAX(pp.id) AS max_id
							 		FROM patient_package pp
							 		INNER JOIN patient p ON p.id = pp.patient_id
							 		GROUP BY p.uhid
							 	) AS latest_pp', 'latest_pp.max_id = patient_package.id', 'INNER')
						  ->join('patient', 'patient.id = patient_package.patient_id', 'inner')
						  ->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left')
    					  ->join('registration as register', 'register.id=patient.patient_id', 'left')
						  ->join('branch', 'branch.id=patient.branch_id', 'LEFT')
						  ->where('patient_discharge.id IS NULL')
						  ->where('patient_package.id IS NOT NULL')
						  ->where('patient.status','active')
						  ->where_in('patient.type', ['day_care', 'ipd'])
						  ->where('patient_package.end_date <=', $listLimit);

		// Optional branch filter
		if (!empty($session['login_branch']) && $session['login_branch'] > 0) {
			$this->db->where('patient.branch_id', $session['login_branch']);
		}
		// Return the count
		return $this->db->count_all_results();
	}
	function get_csv_export_pending_discharge_old() {
		$branchId = $this->session->userdata('login_branch');
		
		// Load slave database connection
		$this->db = $this->load->database('slave', TRUE);
		
		// Set the date limit
		$listLimit = date('Y-m-d', strtotime('-1 day')) . ' 23:59:59';
		
		// Build the query
		//$this->db->select('patient_package.end_date, patient.uhid, patient.type, patient.status as patient_status, register.patient, register.parent_name, register.contact_number, branch.name as branch_name')
		$this->db->select('branch.name as branch_name, patient.uhid, register.patient, register.parent_name, patient.type, patient.status as patient_status, patient_package.end_date')
			 ->from('patient_package')
						  ->join('(SELECT MAX(pp.id) AS max_id
							 		FROM patient_package pp
							 		INNER JOIN patient p ON p.id = pp.patient_id
							 		GROUP BY p.uhid
							 	) AS latest_pp', 'latest_pp.max_id = patient_package.id', 'INNER')
						  ->join('patient', 'patient.id = patient_package.patient_id', 'inner')
						  ->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left')
    					  ->join('registration as register', 'register.id=patient.patient_id', 'left')
						  ->join('branch', 'branch.id=patient.branch_id', 'LEFT')
						  ->where('patient_discharge.id IS NULL')
						  ->where('patient_package.id IS NOT NULL')
						  ->where_in('patient.type', ['day_care', 'ipd']);
		
		// Filter by branch if applicable
		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}
		
		// Apply date filter
		$this->db->where('patient_package.end_date <=', $listLimit);
		 $this->db->order_by('patient_package.end_date', 'desc');
		// Execute the query
		$query = $this->db->get();
		
		// Check for database errors
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		
		// Return the result as an array
		return $query->result_array();
	}

	function get_csv_export_pending_discharge() {
		$branchId = $this->session->userdata('login_branch');
		
		// Load slave database connection
		$this->db = $this->load->database('slave', TRUE);
		
		// Set the date limit
		$listLimit = date('Y-m-d', strtotime('-1 day')) . ' 23:59:59';
		
		// Build the query
		//$this->db->select('patient_package.end_date, patient.uhid, patient.type, patient.status as patient_status, register.patient, register.parent_name, register.contact_number, branch.name as branch_name')
		$this->db->select('branch.name as branch_name, patient.uhid, register.patient, register.parent_name, patient.type, patient.status as patient_status, patient_package.end_date')
			 ->from('patient_package')
						  ->join('(SELECT MAX(pp.id) AS max_id
							 		FROM patient_package pp
							 		INNER JOIN patient p ON p.id = pp.patient_id
							 		GROUP BY p.uhid
							 	) AS latest_pp', 'latest_pp.max_id = patient_package.id', 'INNER')
						  ->join('patient', 'patient.id = patient_package.patient_id', 'inner')
						  ->join('patient_discharge', 'patient_discharge.patient_id = patient.id', 'left')
    					  ->join('registration as register', 'register.id=patient.patient_id', 'left')
						  ->join('branch', 'branch.id=patient.branch_id', 'LEFT')
						  ->where('patient_discharge.id IS NULL')
						  ->where('patient_package.id IS NOT NULL')
						  ->where_in('patient.type', ['day_care', 'ipd']);
		
		// Filter by branch if applicable
		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}
		
		// Apply date filter
		$this->db->where('patient_package.end_date <=', $listLimit);
		 $this->db->order_by('patient_package.end_date', 'desc');
		// Execute the query
		$query = $this->db->get();
		
		// Check for database errors
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		
		// Return the result as an array
		return $query->result_array();
	}

					//function for add patient discharge
	function get_panel_patient_payment($patientid){
		$branchId=$this->session->userdata('login_branch');
		$listLimit=date('Y-m-d', strtotime('-1 month'));
        $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date, patient_payment.upload_date, patient_payment.upload_amount, patient_payment.recieve_date, patient_payment.recieve_amount, patient_payment.tds_amount, patient_payment.utr_number, patient_payment.remark');
		$this->db->select("SUM(patient_invoices.amount_with_tax) as bill_amount, registration.patient as patient_name,patient.patient_panel");
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment_detail as patient_payment', 'patient_payment.uhid= patient_discharge.uhid AND patient_payment.patient_id=patient_discharge.patient_id', 'LEFT');
		$this->db->join('patient_invoices as patient_invoices', 'patient_invoices.uhid= patient_discharge.uhid AND patient_invoices.patient_id=patient_discharge.patient_id AND patient_invoices.payment_type="service" AND patient_invoices.patient_type="non_opd"', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_discharge.uhid', 'left');
		$this->db->where_not_in('patient.patient_panel',['NORMAL','TPA']);
		if($branchId>0){
		 $this->db->where('patient_discharge.branch_id',$branchId);
		}
		 $this->db->where('patient_discharge.patient_id',$patientid);  
		$this->db->group_by('patient_discharge.id', 'desc');
		$this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->row_array();
	    //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}

	// ipd patient for wifi access
	function get_wifi_patient($id){
	  $this->db->select('patient.*, registration.patient_type,registration.patient,registration.contact_number,registration.email_address as email,registration.email_address as email,registration.email_address as email,registration.pin_code,registration.address,registration.country,registration.state,registration.city,branch.wifi_status');
      $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
	  $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
 	  $this->db->where('patient.id',$id);
      $result = $this->db->get('patient')->row_array();

        // $result = $this->db->get_where('patient',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	/** Get limit TPA  patient
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_tpa_patient(){
		 $this->db->select('patient.*, registration.patient as patient_name , registration.address,registration.contact_number,registration.patient_type,registration.gender,registration.age,registration.blood_group,doctor.name as doctor_name,panel_patient_payment.file_status,panel_patient_payment.payment_status,branch.name as branch_name,patient_room.status as room_status,beds.available as beds_status');
         $this->db->join('registration', 'registration.id=patient.patient_id', 'LEFT');
         $this->db->join('doctor', 'doctor.id=patient.doctor_id', 'LEFT');
		 $this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id=patient.id', 'LEFT');
		 $this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');
		$branchId=$this->session->userdata('login_branch');
		$this->db->join('patient_room', 'patient_room.patient_id=patient.id AND patient_room.status="active"', 'LEFT');
		 $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		 $this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		 $this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'left');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		//$this->db->where('patient.created_at >', date('Y-m-d').' 00:00:00');
		//$this->db->where('patient.created_at <', date('Y-m-d').' 23:59:59');
		$this->db->where('patient_room.status','active');
		$this->db->where('patient.status','active');
		$this->db->where('patient_package.status','active');
		$this->db->where('patient.type','ipd');
		$this->db->where_in('patient.patient_panel',['TPA (Private Insurance)', 'TPA']);
		$this->db->where_in('registration.patient_type',['TPA (Private Insurance)', 'TPA']);
		$this->db->order_by('patient.id', 'desc');
        $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	//function for add patient therapy
	function add_attendant_patient_service($params){
        $this->db->insert('patient_attendant_services',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;

	}
		//function for add patient discharge
	function get_discharge_tpa_patient_list(){
		$listLimit=date('Y-m-d', strtotime('-1 month'));
        $this->db->select('patient_discharge.*, patient_discharge.patient_id as patient_ipd_id, patient.branch_id, patient.doctor_id,patient.patient_id,panel_patient_payment.file_status,panel_patient_payment.payment_status');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment', 'panel_patient_payment.uhid= patient_discharge.uhid', 'LEFT');
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);
		}
		$this->db->where('patient_discharge.created_at >',$listLimit.' 23:23:59');
		$this->db->where_in('patient.patient_panel', ['TPA (Private Insurance)', 'TPA']);      
		$this->db->group_by('patient_discharge.id', 'desc');
		$this->db->order_by('patient_discharge.id', 'desc');
	    $result = $this->db->get('patient_discharge')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}
	/** get patient invoice discount detail by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_invoice_service_discount($id){
		$result = $this->db->get_where('patient_discount',array('discount_type'=>'service','invoice_id'=>$id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** get patient invoice discount detail by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_invoice_product_discount($id){
		$result = $this->db->get_where('patient_discount',array('discount_type'=>'product','invoice_id'=>$id))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	//function for add patient discount
	function edit_patient_discount($id, $params){
		$this->db->where('id', $id);
		$this->db->update('patient_discount', $params);

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $this->db->affected_rows(); // return number of updated rows
	}
	function get_invoice_medicine_patient_discount($params){
		// ensure $params is an array; try decoding if it's JSON
		if (!is_array($params)) {
			if (is_string($params) && ($decoded = json_decode($params, true)) && is_array($decoded)) {
				$params = $decoded;
			} else {
				// invalid input – handle as you prefer: return null/false/empty array
				return [];
			}
		}

		$invoice_id    = $params['invoice_id']    ?? null;
		$discount_type = $params['discount_type'] ?? null;
		$patient_type  = $params['patient_type']  ?? null;

		if ($invoice_id === null) {
			// invoice_id is required — return empty or false so caller can handle it
			return [];
		}

		$result = $this->db->get_where(
			'patient_discount',
			['invoice_id' => $invoice_id, 'discount_type' => $discount_type, 'patient_type' => $patient_type]
		)->row_array();

		// debug DB errors like before
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_patient_tpa_discount($params){
		$invoice_id=$params['invoice_id'];
		$discount_type=$params['discount_type'];
		$patient_type=$params['patient_type'];
	    $result = $this->db->get_where('patient_discount',array('invoice_id'=>$invoice_id,'discount_type'=>$discount_type,'patient_type'=>$patient_type))->row_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function is_tpa_invoice_softdeleted($invoice_id)
	{
		if (empty($invoice_id)) {
			return false;
		}

		$tables = [
			'patient_therapy',
			'patient_medicine',
			'patient_lab_tests'
		];

		$found = false;

		foreach ($tables as $table) {
			// Count rows with invoice_id and status = 'softdelete'
			$this->db->where('invoice_id', $invoice_id);
			$this->db->where('status', 'softdelete');
			$count = $this->db->count_all_results($table);

			if ($count > 0) {
				$found = true;
				break; // stop early if any table has softdeleted rows
			}
		}

		return $found;
	}
	public function delete_tpa_invoice_data($invoice_id) {
		if (empty($invoice_id)) {
			return false;
		}

		$deleted = false;

		// Delete from patient_therapy
		$this->db->where('invoice_id', $invoice_id)->delete('patient_therapy');
		if ($this->db->affected_rows() > 0) {
			$deleted = true;
		}

		// Delete from patient_medicine
		$this->db->where('invoice_id', $invoice_id)->delete('patient_medicine');
		if ($this->db->affected_rows() > 0) {
			$deleted = true;
		}

		// Delete from patient_lab_tests
		$this->db->where('invoice_id', $invoice_id)->delete('patient_lab_tests');
		if ($this->db->affected_rows() > 0) {
			$deleted = true;
		}

		// Finally delete invoice itself
		$this->db->where('id', $invoice_id)->delete('patient_invoices');
		if ($this->db->affected_rows() > 0) {
			$deleted = true;
		}

		return $deleted; // true if at least one delete happened
	}
	function get_patient_invoice_detail($id){
        $this->db->where('id', $id);
	    $result = $this->db->get('patient_invoices')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** function to update patient medicine with invoice id
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function tpa_edit_pharmacist_medicine_update($id,$params,$invoice_id){
        $this->db->where('id',$id);
		$this->db->where('invoice_id',$invoice_id);
        $status = $this->db->update('patient_medicine',$params);
        $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	public function delete_attendant_tpa_invoice_data($invoice_id) {
		if (empty($invoice_id)) {
			return false;
		}
		$deleted = false;
		// Delete from patient_therapy
		$this->db->where('invoice_id', $invoice_id)->delete('patient_attendant_services');
		if ($this->db->affected_rows() > 0) {
			$deleted = true;
		}
		// Finally delete invoice itself
		$this->db->where('id', $invoice_id)->delete('patient_invoices');
		if ($this->db->affected_rows() > 0) {
			$deleted = true;
		}
		return $deleted; // true if at least one delete happened
	}
	function get_tpa_panel_patient_paymeny_details($patient_id,$uhid){
		//$branchId=$this->session->userdata('login_branch');
	    $this->db->select('patient_discharge.patient_id,patient_discharge.branch_id, patient_discharge.uhid,patient_discharge.discharge_date, patient_payment.upload_date, patient_payment.upload_amount, patient_payment.recieve_date, patient_payment.recieve_amount, patient_payment.tds_amount, patient_payment.utr_number, patient_payment.remark, patient.patient_panel');
		$this->db->join('patient', 'patient.id=patient_discharge.patient_id', 'left');
		$this->db->join('panel_patient_payment_detail as patient_payment', 'patient_payment.uhid= patient_discharge.uhid AND patient_payment.patient_id=patient_discharge.patient_id', 'LEFT');
		
		$this->db->where('patient_discharge.id',$patient_id);
		//$this->db->where('patient_discharge.uhid',$uhid);
	    $result = $this->db->get('patient_discharge')->row_array();
		
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return  $result;

	}
    
	    public function discharge_patient($POST)
	{
		$this->load->model(['Registration_model','Room_model','Beds_model','Payment_model','Logs_model']); 
		$this->load->library('wifi_user_api');
		if (empty($POST)) {
			return false;
		}

		$userId = $this->session->userdata('id');
		$group_id = $this->session->userdata('group_id');
		// Support both discharge forms clinic & hospital
		$patient_id = !empty($POST['patient_shift_id']) ? html_escape($POST['patient_shift_id']) : html_escape($POST['patient_id'] ?? '');
		$discharge_remark = !empty($POST['shifted_remark']) ? html_escape($POST['shifted_remark']) : html_escape($POST['remark'] ?? '');
		$discharge_date = !empty($POST['discharge_date']) ? html_escape($POST['discharge_date']) : date('Y-m-d');
		if (empty($patient_id)) {
			return false;
		}
		$patient = $this->get_patient($patient_id);
		if (empty($patient)) {
			return false;
		}
		$registerPatient = $this->Registration_model->get_patient_registration($patient['patient_id']);
		$params = array(
			'patient_id'      => $patient_id,
			'branch_id'       => $patient['branch_id'],
			'uhid'            => $patient['uhid'],
			'remark'          => $discharge_remark,
			'discharge_date'  => $discharge_date,
			'discharged_by'   => $userId,
			'group_id'        => $group_id,
		);
		// Prevent duplicate discharge entries
		$checkPatientDischargeExist = $this->checkPatientDischargeExist($patient_id);
		if ($checkPatientDischargeExist == 0) {
			$this->add_patient_discharge($params);
		}
		// Update patient status
		$disParams = array('status' => 'inactive');
		$this->update_patient($patient_id, $disParams);
		$this->Room_model->update_patient_room($patient_id, $disParams);
		$patientRoom = $this->Room_model->get_patient_room($patient['id']);
		// Attendant bed release
		if (!empty($patientRoom['bed_number_attend'])) {
			$bedParams = array('available' => 'cleaning');
			$this->Beds_model->update_bed(
				$patientRoom['bed_number_attend'],
				$bedParams
			);
			// Bed logs for IPD
			if ($patient['type'] == 'ipd') {
				$logParams = array(
					'available'  => 'cleaning',
					'bed_number' => $patientRoom['bed_number_attend'],
					'patient_id' => $patient_id,
					'branch_id'  => $patient['branch_id']
				);
				$bedData = array(
					'log_title'   => 'discharge patient attendant',
					'description' => json_encode($logParams),
					'added_by'    => $userId
				);
				$this->Beds_model->add_bed_logs($bedData);
			}
		}
		// Patient bed release
		if (!empty($patientRoom['bed_number'])) {
			$bedParams = array('available' => 'cleaning');
			$this->Beds_model->update_bed(
				$patientRoom['bed_number'],
				$bedParams
			);
			// Bed logs for IPD
			if ($patient['type'] == 'ipd') {
				$logParams = array(
					'available'  => 'cleaning',
					'bed_number' => $patientRoom['bed_number'],
					'patient_id' => $patient_id,
					'branch_id'  => $patient['branch_id']
				);
				$bedData = array(
					'log_title'   => 'discharge patient',
					'description' => json_encode($logParams),
					'added_by'    => $userId
				);
				$this->Beds_model->add_bed_logs($bedData);
			}
		}
		// Update payment status
		$this->Payment_model->update_discharge_patient_payment($patient['uhid']);
		// WiFi deactivate
		$patient_wifi_data = $this->get_wifi_patient($patient_id);
		if (!empty($patient_wifi_data) && $patient_wifi_data['wifi_status'] == 'active') {
			$user_data = array(
				'username' => $patient_wifi_data['uhid'],
				'status'   => 'DeActive'
			);
			$this->wifi_user_api->change_status($patient_id, $user_data);
		}

		// Admin logs
		$todayDate = date('Y-m-d H:i:s');
		$patientName = $registerPatient['patient'] ?? '';
		$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> Login id:$userId and Group Id:$group_id has been Discharged patient with id:-$patient_id and Patient name:-{$patientName} on Date:- {$todayDate}";
		$logData = array(
			'branch_id' => $patient['branch_id'],
			'uhid'      => $patient['uhid'],
			'log_title' => 'Patient discharged',
			'notes'     => $notes
		);
		$this->Logs_model->write_logs($logData);
		return true;
	}

	public function ipd_process_preview($walletId) {

		$this->db->select('reg.patient, reg.uhid, pp.start_date, p.consent_datetime,
			pp.package_price, pp.total_days, pp.end_date, pr.attendant_name,
			pr.attendant_contact, pw.remaning_amount remaining_amount,
			pw.status, wp.type, wp.amount');
		$this->db->join('patient p', 'p.uhid = pw.patient_id');
		$this->db->join('patient_package pp', 'pp.patient_id = p.id');
		$this->db->join('patient_room pr', 'pr.patient_id = p.id');
		$this->db->join('registration reg', 'reg.id = p.patient_id');
		$this->db->join('patient_wallet_package wp', 'wp.id = pw.package_id');
		$this->db->where('p.status', 'active');
		$this->db->where('pw.id', $walletId);

		return $this->db->get('patient_wallet pw')->row_array();
	}

public function checkMedicineStock($appointmentId, $stockData)
	{
		/*
		* Convert realtime stock into:
		*
		* [
		*     product_id => quantity
		* ]
		*/
		$realtimeStock = [];

		foreach ($stockData as $stock) {

			if (!isset($stock['product_id'])) {
				continue;
			}

			$productId = (int) $stock['product_id'];
			$quantity  = isset($stock['quantity']) ? (int) $stock['quantity'] : 0;
			$realtimeStock[$productId] = $quantity;
		}


		/*
		* Get medicines currently added for this appointment
		*/
		$this->db->select('pm.id, pm.product_id, pm.qty, p.name as product_name')
			->from('patient_medicine pm')
			->join('medicine p', 'p.product_id = pm.product_id', 'left')
			->where('pm.patient_id', $appointmentId)
			->where('pm.order_id IS NULL', null, false)
			->where('pm.status', 'completed')
			->group_by('pm.id');

		$medicines = $this->db->get()->result();

		$items = [];

		foreach ($medicines as $medicine) {

			$productId = (int) $medicine->product_id;
			$addedQty  = (int) $medicine->qty;

			/*
			* If product doesn't exist in realtime response,
			* treat it as unavailable.
			*/
			$availableQty = isset($realtimeStock[$productId]) ? $realtimeStock[$productId] : 0;

			/*
			* Stock is sufficient
			*/
			if ($availableQty >= $addedQty) {
				continue;
			}

			/*
			* Stock problem
			*/
			if ($availableQty <= 0) {

				$message = 'Out of stock';
			} else {

				$message = 'Only ' . $availableQty . ' available, but ' . $addedQty . ' added';
			}


			$items[] = [
				'id'             => $medicine->id,
				'product_id'     => $productId,
				'product_name'   => $medicine->product_name,
				'added_qty'      => $addedQty,
				'available_qty'  => $availableQty,
				'message'        => $message
			];
		}

		return [
			'status' => !empty($items),
			'items'  => $items
		];
	}

 function getPatientSoftDischarge($id,$type){
       return $this->db->select('*')->where(['post_id' => $id, 'meta_key' => $type ])
										->get('meta')->row_array();
  }
	
}
