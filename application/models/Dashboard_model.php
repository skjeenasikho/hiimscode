<?php

/**
 * Author: Sandeep Kumar
 * Desc:Dashboard Model
 */
class Dashboard_model extends CI_Model
{

    function __construct(){
        parent::__construct();
		$this->db = $this->load->database('slave', TRUE);
    }
	
    /** Get Today  appointment function
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_today_appointment($branchId){ 
	    if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
	    $this->db->where('date_app',date('Y-m-d'));		
		$this->db->where('status','active');
	    $result = $this->db->from('appointment')->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** Get Yeasterday  appointment function
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_yesterday_appointment($branchId){ 
	    /*if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
	    $this->db->where('date_app',date("Y-m-d", strtotime("yesterday")));		
		//$this->db->where('status','active');
	    $result = $this->db->from('appointment')->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;*/
		if ($branchId > 0) {
			$this->db->where('branch_id', $branchId);
		}

		$this->db->where('date_app', date("Y-m-d", strtotime("yesterday")));

		$this->db->select('COUNT(DISTINCT uhid) AS total');
		$result = $this->db->get('appointment')->row()->total;

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;

		
    }
	
		 /** count all active  appointment function
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_all_appointment($branchId){ 
	    if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
	  $this->db->where('status','active');
	    $result = $this->db->from('appointment')->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	    /** Get all appointment
	 *
		
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_all_appointment($limit, $start){
	    $branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}	
		$this->db->where('status','active');
		$this->db->order_by('date_app', 'desc');
        $this->db->limit($limit, $start);
        $result = $this->db->get('appointment')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** Get Today  daycare patient function
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_today_daycare($branchId){ 
	    if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
	    $this->db->where('type','day_care');		
		$this->db->where('status','active');
	    $result = $this->db->from('patient')->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** count all active  daycare patient function
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_all_daycare($branchId){ 
	    if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('type','day_care');
	    $this->db->where('status','active');
	    $result = $this->db->from('patient')->count_all_results();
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
	function count_today_ipd_patient($branchId){
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('created_at >', date('Y-m-d').' 00:00:00');
		$this->db->where('created_at <', date('Y-m-d').' 23:59:59');
		$this->db->where('status','active');
		$this->db->where('type','ipd');	
       $result = $this->db->from("patient")->count_all_results();
	   //echo $this->db->last_query();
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
	function count_yeasterday_ipd_patient($branchId){
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('created_at >', date("Y-m-d", strtotime("yesterday")).' 00:00:00');
		$this->db->where('created_at <', date("Y-m-d", strtotime("yesterday")).' 23:59:59');
		$this->db->where('status','active');
		$this->db->where('type','ipd');	
       $result = $this->db->from("patient")->count_all_results();
	   //echo $this->db->last_query();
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
	function count_ipd_patient($branchId){
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('status','active');
		$this->db->where('type','ipd');	
       $result = $this->db->from("patient")->count_all_results();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	    /** Count doctor rows
	 *
     */
	function count_total_doctor($branchId){
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->where('status', 'active');
        $result = $this->db->from("doctor")->count_all_results();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	    /** Count nurse rows
	 *
     */
	function count_total_nurse($branchId){
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->where('status', 'active');
        $result = $this->db->from("nurse")->count_all_results();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	    /** Count total therapist rows
	 *
     */
	function count_total_therapist($branchId){
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);	
		}
		$this->db->where('group_id',9);
	    $this->db->where('status', 'active');
        $result = $this->db->from("users")->count_all_results();
		//echo $this->db->last_query(); 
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
	function count_patient_type($branchId,$patienType){
			$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		if($branchId>0){
		 	$this->db->where('patient.branch_id',$branchId);	
		}
		$this->db->join('patient_package', "patient_package.patient_id = patient.id AND patient_package.status = 'active'", 'LEFT');	
		if($patienType=='GOVT'){
			$this->db->group_start();	
			$this->db->where('registration.patient_type','Punjab Govt Employees');
			$this->db->or_where('registration.patient_type','Himachal Govt Employees');
			$this->db->group_end();		
		} elseif ($patienType == 'revisit') {
			
			$this->db->join("(
				SELECT uhid
				FROM patient
				WHERE type = 'ipd'
				GROUP BY uhid
				HAVING COUNT(DISTINCT DATE(created_at)) > 1
				) revisit", "revisit.uhid = patient.uhid", "inner");
		 
		} elseif ($patienType == 'prebooking') {
			$this->db->where('patient.pre_booking', 'yes');
		}elseif($patienType == 'TPA'){
			$this->db->where_in('registration.patient_type', ['TPA (Private Insurance)', 'TPA']);
		} else{	
			$this->db->where('registration.patient_type',$patienType);	
		}
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');
       $result = $this->db->from("patient")->count_all_results();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Count rows of bed according to status 
	*
    */
	function count_bed_status($branchId,$avb_status){
		if($branchId>0){
		 $this->db->where('beds.branch_id',$branchId);	
		}
		if($avb_status == 'no'){
			$this->db->join('room', 'room.id=beds.room_id', 'left');
		 	$this->db->join('patient_room', 'patient_room.bed_number=beds.id', 'left');
		 	$this->db->join('patient', 'patient.id=patient_room.patient_id', 'left');
		 	//$this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'left');
		 	//$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 	//$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');	
		 	$this->db->where('patient.status','active');
         	$this->db->where('patient_room.status','active');

		 	$this->db->where('beds.status','active');
		 	$this->db->where('beds.available',$avb_status);	
		 	$this->db->order_by('beds.floor_id', 'ASC');
		 	$this->db->order_by('room.room_number', 'ASC');
         	$result = $this->db->from("beds")->count_all_results();
		}elseif($avb_status == 'reserved'){
			$this->db->where('status','active');			
			$this->db->where('reserved','yes');			
       		$result = $this->db->from("beds")->count_all_results();
		}else{
			$this->db->where('status','active');			
			$this->db->where('available',$avb_status);			
       		$result = $this->db->from("beds")->count_all_results();
	   		//echo $this->db->last_query();
		}
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Count today discharge patient  
	*
    */
	function count_today_discharge($branchId){
		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'left');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);	
		}
		$this->db->where('patient_package.end_date',date('Y-m-d'));
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');			
	    $result = $this->db->from("patient")->count_all_results();
	    //echo $this->db->last_query();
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
	function count_vip_patient($branchId,$day){
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		if($day=='today'){
		 $this->db->where('created_at >', date("Y-m-d").' 00:00:00');
		 $this->db->where('created_at <', date("Y-m-d").' 23:59:59');	
		}
		if($day=='yesterday'){
		 $this->db->where('created_at >', date("Y-m-d", strtotime("yesterday")).' 00:00:00');
		 $this->db->where('created_at <', date("Y-m-d", strtotime("yesterday")).' 23:59:59');
		}
		$this->db->where('vip','yes');
		$this->db->where('status','active');
		$this->db->where('type','ipd');	
       $result = $this->db->from("patient")->count_all_results();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** For Doctor Dashboard -> Count Today doctor appointment
	 *
     */
	function get_count_doctor_appointment(){
		$branchId=$this->session->userdata('login_branch');
        $doctorId=$this->session->userdata('id');
        $login_type=$this->session->userdata('login_type');			
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		if($doctorId>0 && $login_type=='doctor'){
		$this->db->where('doctor_id',$doctorId);
		}		
	   $this->db->where('date_app',date('Y-m-d'));
	   $this->db->where('status','active');
       $result = $this->db->from("appointment")->count_all_results();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
	 /** For Doctor Dashboard -> Count doctor patient IPD Patient
	 *
     */
	function get_count_doctor_patient(){
		$branchId=$this->session->userdata('login_branch');
        $doctorId=$this->session->userdata('id');
        $login_type=$this->session->userdata('login_type');		
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		//if($doctorId>0 && $login_type=='doctor'){
		//$this->db->where('doctor_id',$doctorId);
		//}	
        $this->db->where('status','active');
		$this->db->where('type','ipd');	
       $result = $this->db->from("patient")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		 /** For Doctor Dashboard -> Count doctor patient Daycare Patient
	 *
     */
	function get_count_doctor_daycare_patient(){
		$branchId=$this->session->userdata('login_branch');
        $doctorId=$this->session->userdata('id');
        $login_type=$this->session->userdata('login_type');		
		if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		if($doctorId>0 && $login_type=='doctor'){
		$this->db->where('doctor_id',$doctorId);
		}	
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


	/*  ==============revenue Details================== */
	function total_revenue($branchId){

    	$this->db->select('SUM(order_price) as total' );
    	if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('delivery_status !=', 'cancelled');
		$this->db->from('orders');		
       	$result = $this->db->get()->row_array();
	   // echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function today_revenue($branchId){
    	$date = new DateTime("now");
		$curr_date = $date->format('Y-m-d ');
    	$this->db->select('SUM(order_price) as total' );
    	if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
    	$this->db->where('DATE(created_at)',$curr_date);
		$this->db->where('delivery_status !=', 'cancelled');
		$this->db->from('orders');		
       	$result = $this->db->get()->row_array();
       	// echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function yesterday_revenue($branchId){
		$this->db->select('SUM(order_price) as total' );
		if($branchId>0){
		   $this->db->where('branch_id',$branchId);	
		}
		$this->db->where('created_at >', date("Y-m-d", strtotime("yesterday")).' 00:00:00');
		$this->db->where('created_at <', date("Y-m-d", strtotime("yesterday")).' 23:59:59');
		$this->db->where('delivery_status !=', 'cancelled');
		$this->db->from('orders');		
		   $result = $this->db->get()->row_array();
		// echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/* ===============END revenue Details================== */
	/* =============get total medicine details================== */
	public function totalMedicineSales(){
		$this->db->select('SUM(op.quantity) as total,op.medicine_id');
		$this->db->from('orders');
		$this->db->join('order_product as op','op.order_id = orders.id','LEFT');
		$this->db->where('orders.sell_type','product');
		$this->db->where('orders.delivery_status !=', 'cancelled');
		$result = $this->db->get()->row_array();
	    //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	public function totalMedicineRevenue($branchId){
		$this->db->select('op.medicine_id,op.medicine_name,SUM(op.quantity) as total,orders.created_at');
		$this->db->from('orders');
		$this->db->join('order_product as op','op.order_id = orders.id','LEFT');
		if($branchId > 0){
		   $this->db->where('orders.branch_id',$branchId);	
		}
		$this->db->where('orders.sell_type','product');
		$this->db->where('orders.delivery_status !=', 'cancelled');
		$this->db->where("op.quantity >",'0');
		$this->db->group_by("op.medicine_id");
		$this->db->order_by('total', 'DESC');
		$this->db->limit(10);	
	   	$result = $this->db->get()->result_array();
	    // echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}


	/* =============get Total medicine details================== */
public function totaltodayRevenue(){
	$date = new DateTime("now");
	$curr_date = $date->format('Y-m-d ');
	$this->db->select('SUM(op.quantity) as total');
	$this->db->from('orders');
	$this->db->join('order_product as op','op.order_id = orders.id','LEFT');
	$this->db->where('orders.sell_type','product');
	$this->db->where('orders.delivery_status !=', 'cancelled');
	$this->db->where('DATE(op.created_at)',$curr_date);
	$result = $this->db->get()->row_array();
	//echo $this->db->last_query();
    $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}
public function todayMedicineRevenue($branchId){
	$date = new DateTime("now");
	$curr_date = $date->format('Y-m-d ');
	$this->db->select('op.medicine_id,op.medicine_name,SUM(op.quantity) as total,orders.created_at');
	$this->db->from('orders');
	$this->db->join('order_product as op','op.order_id = orders.id','LEFT');
	if($branchId > 0){
	   $this->db->where('orders.branch_id',$branchId);	
	}
	$this->db->where('DATE(op.created_at)',$curr_date);
	$this->db->where('orders.sell_type','product');
	$this->db->where('orders.delivery_status !=', 'cancelled');
	$this->db->where("op.quantity >",0);
	$this->db->group_by("op.medicine_id");
	$this->db->order_by('total', 'DESC');
	$this->db->limit(10);
	$result = $this->db->get()->result_array();
	//echo $this->db->last_query();
    $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}

public function yesterdayTotalRevenue(){
	$this->db->select('SUM(op.quantity) as total,op.medicine_id');
	$this->db->from('orders');
	$this->db->join('order_product as op','op.order_id = orders.id','LEFT');
	$this->db->where('orders.sell_type','product');
	$this->db->where('orders.delivery_status !=', 'cancelled');
	$this->db->where('op.created_at >', date("Y-m-d", strtotime("yesterday")).' 00:00:00');
	$this->db->where('op.created_at <', date("Y-m-d", strtotime("yesterday")).' 23:59:59');
	$result = $this->db->get()->row_array();
	//echo $this->db->last_query();
   $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
}
public function yesterdayMedicineRevenue($branchId){
	
	$this->db->select('count(*)as qt,op.medicine_id,op.medicine_name,SUM(op.quantity) as total,orders.created_at');
	$this->db->from('orders');
	$this->db->join('order_product as op','op.order_id = orders.id','LEFT');
	if($branchId > 0){
	   $this->db->where('orders.branch_id',$branchId);	
	}
	$this->db->where('orders.sell_type','product');
	$this->db->where('orders.delivery_status !=', 'cancelled');
	$this->db->where("op.quantity >",0);
	$this->db->where('op.created_at >', date("Y-m-d", strtotime("yesterday")).' 00:00:00');
	$this->db->where('op.created_at <', date("Y-m-d", strtotime("yesterday")).' 23:59:59');
	$this->db->group_by("op.medicine_id");
	$this->db->order_by('total', 'DESC');
	$this->db->limit(10);	
	$result = $this->db->get()->result_array();
	//echo $this->db->last_query();
   $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
   }
	function getAllUserIdForGraph($userId){

		$this->db->where('id',$userId);
		$result = $this->db->get('users')->row_array();
		return $result;
	}

	public function get_token_wise_patient($branch_id){
        $date = new DateTime("now");
		$curr_date = $date->format('Y-m-d ');
		#12-05-2026 (Added opd_room & app_id) 
        $this->db->select('appointment.branch_id,appointment.token,registration.patient,doctor.id as doctor_id,doctor.name,appointment.doctor_checked, appointment.opd_room, appointment.id as app_id');
        $this->db->join('doctor','doctor.id =  appointment.doctor_id',"LEFT");
        $this->db->join('registration','registration.uhid = appointment.uhid');
        if($branch_id){
    		$this->db->where('appointment.branch_id',$branch_id);	
        }
        $this->db->where('DATE_FORMAT(appointment.date_app,"%Y-%m-%d")',$curr_date);
        $this->db->where('appointment.status','active');
		$this->db->where('appointment.doctor_checked','no');
        $this->db->order_by('appointment.token', 'ASC');
        $getdata = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();
        return $getdata;
    }

    public function get_doctor_selected_opd($branch_id,$doctor_id){
       $date = new DateTime("now");
		$curr_date = $date->format('Y-m-d ');
        $this->db->select('doctor_opd.branch_id,opd_room.room_no as opd_room_no');
        $this->db->join('opd_room','opd_room.id = doctor_opd.opd_room_id',"LEFT");
        if($branch_id){
    		$this->db->where('doctor_opd.branch_id',$branch_id);	
        }
         if($doctor_id){
    		$this->db->where('doctor_opd.doctor_id',$doctor_id);	
        }
        $this->db->where('DATE_FORMAT(doctor_opd.opd_date,"%Y-%m-%d")',$curr_date);
        $this->db->order_by('doctor_opd.id', 'DESC');
        $getopd = $this->db->get('doctor_opd')->row_array();
	    return $getopd;  
        
    }
	public function getdutyRoster($branch_id){
        $current_month = date('m-Y');
        $this->db->where('duty_chart.shift_month',$current_month);
        $this->db->group_by('duty_chart.user_id');
        $data = $this->db->get('duty_chart')->result_array();
        //echo $this->db->last_query();
        return $data;
    }
    
    public function get_doctor_info_by_id($user_id){
        $this->db->where('doctor.id',$user_id);
        $data = $this->db->get('doctor')->row_array();
        //echo $this->db->last_query();
        return $data;
    }
    public function get_nurse_info_by_id($user_id){
        $this->db->where('nurse.id',$user_id);
        $data = $this->db->get('nurse')->row_array();
        //echo $this->db->last_query();
        return $data;
    }
    public function get_user_info_by_id($user_id){
        $this->db->where('users.id',$user_id);
        $data = $this->db->get('users')->row_array();
        //echo $this->db->last_query();
        return $data;
    }
    
    
    public function get_all_rooms_details($branch_id){
		$this->db->select('room.id as room_id, room.room_number,floor.floor as floor_name');
        $this->db->join('floor','floor.id = room.floor_id ','LEFT');
        if($branch_id){
    		$this->db->where('room.branch_id',$branch_id);	
		}
		$this->db->order_by('room.floor_id ASC, room.sort ASC');
        $getdata = $this->db->get('room')->result_array();
		//echo $this->db->last_query();
        return $getdata;
    }
    
    public function get_beds_by_room_id($roomID){
      	$this->db->select('id, bed_number');
      	$this->db->where('room_id',$roomID);	
    	$this->db->order_by("CAST(SUBSTRING(`bed_number`, 1, 2) AS UNSIGNED) ASC");
        $result = $this->db->get('beds')->result_array();
		//echo $this->db->last_query();
        return $result;  
    }
    
    public function get_patient_by_id($params){
        $this->db->select('registration.patient,patient.id as pat_id');
        $this->db->join('patient','patient.id =  patient_room.patient_id','LEFT');
        $this->db->join('registration','registration.id = patient.patient_id ','LEFT');
		$this->db->where('patient_room.status','active');
        $this->db->where('patient_room.room_id',$params['room_no']);
		$this->db->where('patient_room.bed_number',$params['bed_no']);
        $getdata = $this->db->get('patient_room')->row_array();
		//echo $this->db->last_query();
        return $getdata;
    }
	function get_all_therapy_by_therapist($params){
        $date = new DateTime("now");
        $for_date = $date->format('Y/m/d');
        $this->db->select("therapist_id,count(id) as total_therapy,time_slot");
        $this->db->where('therapist_id',$params['id']);
        $this->db->where('status','pending');
        $this->db->where('DATE_FORMAT(time_slot, "%H") >=',$params['time']);
        $this->db->where('DATE_FORMAT(time_slot, "%H") <',$params['time']+1);
        if($params['datess']){
            $this->db->where('DATE_FORMAT(time_slot,"%Y-%m-%d")',$params['datess']);
        }elseif($for_date){
           $this->db->where('DATE_FORMAT(time_slot,"%Y/%m/%d")',$for_date); 
        }
        $query=$this->db->get('patient_services')->row_array();
         //echo $this->db->last_query();
        //die;
        return $query;
	}
	
	
	function get_all_therapy($branch_id,$datess){
	    $date = new DateTime("now");
        $for_date = $date->format('Y/m/d ');
        $this->db->select("users.id,users.name,patient_services.time_slot");
        $this->db->join('users','users.id = patient_services.therapist_id');
        if($branch_id){
    		$this->db->where('users.branch_id',$branch_id);	
        }
    	$this->db->where('patient_services.status','pending');
        if($datess){
            $this->db->where('DATE_FORMAT(patient_services.time_slot,"%Y-%m-%d")',$datess);
        }elseif($for_date){
           $this->db->where('DATE_FORMAT(patient_services.time_slot,"%Y/%m/%d")',$for_date); 
        }
        $this->db->group_by('patient_services.therapist_id');
        $query=$this->db->get('patient_services')->result_array();
       // echo $this->db->last_query();
        return $query;
	}

	function get_all_therapy_by_therapist_listing($params){
        $this->db->select("*");
        $this->db->where('therapist_id',$params[0]);
        $this->db->where('status','pending');
        $this->db->where('DATE_FORMAT(time_slot, "%H") >=',$params[1]);
        $this->db->where('DATE_FORMAT(time_slot, "%H") <',$params[1]+1);
        $this->db->where('DATE_FORMAT(time_slot,"%Y/%m/%d")',$params[3].'/'.$params[4].'/'.$params[5]);
        $query=$this->db->get('patient_services')->result_array();
        //echo $this->db->last_query();
        //die;
        return $query;
	}
	
    public function getPatieintData($uhid){
        $this->db->select("patient");
        $this->db->where('uhid',$uhid);
        $query=$this->db->get('registration')->row_array();
        return $query;
    }
    
    	public function get_all_daycare_patient($branchId){
		$this->db->select("patient.uhid,registration.patient as patient_name");
		$this->db->join('registration','registration.uhid = patient.uhid');
	    if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);	
		}
		$this->db->where('patient.type','day_care');
	    $this->db->where('patient.status','active');
	    $result = $this->db->get('patient')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	public function get_daignosies($id){
		$this->db->where('id',$id);	
	    $result = $this->db->get('diagnosis')->row_array();
		return $result;
	}
	
	public function today_product_sales($branch_id){
		$this->db->select('SUM(order_price) as total');
		$this->db->where('sell_type','product');
		$this->db->where('delivery_status !=', 'cancelled');
		if($branch_id>0){
		 $this->db->where('branch_id',$branch_id);   
		}
		$this->db->where('orders.created_at >', date("Y-m-d").' 00:00:00');
		$this->db->where('orders.created_at <', date("Y-m-d").' 23:59:59');
		$result = $this->db->get('orders')->row_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	public function today_service_sales($branch_id){
		$this->db->select('SUM(order_price) as total');
		$this->db->where('sell_type','service');
		$this->db->where('delivery_status !=', 'cancelled');
		if($branch_id>0){
		 $this->db->where('branch_id',$branch_id);   
		}
		$this->db->where('orders.created_at >', date("Y-m-d").' 00:00:00');
		$this->db->where('orders.created_at <', date("Y-m-d").' 23:59:59');
		$result = $this->db->get('orders')->row_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function today_consultancy_sales_new($branch_id){
	    $this->db->select('orders.order_price')
         ->from('order_product')
         ->join(
             'orders', 
             "orders.id = order_product.order_id AND orders.sell_type = 'service' AND orders.delivery_status != 'cancelled'", 
             'inner'
         )
         ->join(
             'services', 
             "services.product_id = order_product.product_id AND (services.category = 'CONSULTANCY' OR services.sub_category = 'CONSULTANCY-1')", 
             'inner'
         );

		if ($branch_id > 0) {
			$this->db->where('orders.branch_id', $branch_id);   
		}
        $this->db->group_start();
		$this->db->where('orders.order_price',300);
		$this->db->or_where('orders.order_price',500);
		$this->db->group_end();
		$this->db->where('orders.created_at >=', date("Y-m-d") . ' 00:00:00');
		$this->db->where('orders.created_at <=', date("Y-m-d") . ' 23:59:59');
		$this->db->group_by('order_product.order_id');

		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	}
	
	function today_consultancy_sales($branch_id){
	    $this->db->select('SUM(order_price) as total');
	    $this->db->where('sell_type','service');
	    $this->db->where('delivery_status !=', 'cancelled');
	    $this->db->group_start();
		$this->db->where('order_price',300);
		$this->db->or_where('order_price',500);
		$this->db->group_end();
		if($branch_id>0){
		 $this->db->where('branch_id',$branch_id);   
		}
   	    $this->db->where('created_at >', date("Y-m-d").' 00:00:00');
		$this->db->where('created_at <', date("Y-m-d").' 23:59:59');
		$result = $this->db->get('orders')->row_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/** Count rows of bed according to status 
	*
    */
	function count_bed_category_status_old($branchId,$room_type,$avb_status){
		
		if($avb_status == 'no'){
			$this->db->select('COUNT(*) as total');
			$this->db->join('room', 'room.id=beds.room_id', 'left');
		 	$this->db->join('patient_room', 'patient_room.bed_number=beds.id', 'left');
		 	$this->db->join('patient', 'patient.id=patient_room.patient_id', 'left');
		 	$this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'left');
		 	$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 	$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');	
		
			if ($branchId > 0) {
				$this->db->where('beds.branch_id', $branchId);
			}
		 	$this->db->where('patient.status','active');
         	$this->db->where('patient_room.status','active');

		 	$this->db->where('beds.status','active');
		 	$this->db->where('beds.available',$avb_status);	
		 	$query = $this->db->get('beds');
			$count = $query->row()->total;
		}else{
			$this->db->select('COUNT(*) as total');
			$this->db->join('room', 'room.id = beds.room_id', 'left');
			$this->db->join('branch', 'branch.id = beds.branch_id', 'left');

			if ($branchId > 0) {
				$this->db->where('beds.branch_id', $branchId);
			}

			$this->db->where('room.room_type', $room_type);
			$this->db->where('beds.available', $avb_status);
			$this->db->where('beds.status', 'active');

			$query = $this->db->get('beds');
			$count = $query->row()->total;
		}
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $count;
    }
	function count_bed_category_status($branchId, $room_type, $avb_status){
		
		if($avb_status == 'no'){
			$this->db->select('COUNT(*) as total');
			$this->db->join('room', 'room.id=beds.room_id', 'left');
		 	$this->db->join('patient_room', 'patient_room.bed_number=beds.id', 'left');
		 	$this->db->join('patient', 'patient.id=patient_room.patient_id', 'left');
		 	//$this->db->join('diagnosis', 'diagnosis.id=patient.diagnosis', 'left');
		 	//$this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 	//$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');	
		
			if ($branchId > 0) {
				$this->db->where('beds.branch_id', $branchId);
			}
		 	$this->db->where('patient.status','active');
         	$this->db->where('patient_room.status','active');
			$this->db->where('room.room_type', $room_type);
		 	$this->db->where('beds.status','active');
		 	$this->db->where('beds.available',$avb_status);	
		 	$query = $this->db->get('beds');
			$count = $query->row()->total;
		}else{

			$this->db->select('COUNT(*) as total');
			$this->db->from('beds'); // ✅ only once
			$this->db->join('room', 'room.id = beds.room_id', 'inner'); // inner = faster

			if ($branchId > 0) {
				$this->db->where('beds.branch_id', $branchId);
			}

			$this->db->where('room.room_type', $room_type);
			$this->db->where('beds.available', $avb_status);
			$this->db->where('beds.status', 'active');

			$query = $this->db->get();
			$count = $query->row()->total;
		}	

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $count;
	}

	function count_today_category_discharge($branchId,$room_type){
		$this->db->select('COUNT(*) as total');
		$this->db->from('patient');

		// Only join what you need
		$this->db->join('patient_room', 'patient_room.patient_id = patient.id', 'inner');
		$this->db->join('room', 'room.id = patient_room.room_id', 'inner');
		$this->db->join('patient_package', 'patient_package.patient_id = patient.id', 'inner');

		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}

		$this->db->where('patient_package.end_date', date('Y-m-d'));
		$this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');
		$this->db->where('room.room_type', $room_type);

		$query = $this->db->get();
		$count = $query->row()->total;
		
		/*$this->db->select('COUNT(*) as total');
		$this->db->join('patient_room', 'patient_room.patient_id=patient.id', 'LEFT');
        $this->db->join('room', 'room.id=patient_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id=patient_room.bed_number', 'LEFT');
		$this->db->join('branch', 'branch.id=patient.branch_id', 'LEFT');

		$this->db->join('patient_package', 'patient_package.patient_id=patient.id', 'left');
		if($branchId>0){
		 $this->db->where('patient.branch_id',$branchId);	
		}
		$this->db->where('patient_package.end_date',date('Y-m-d'));
		$this->db->where('patient.status','active');
		$this->db->where('patient.type','ipd');	
		$this->db->where('room.room_type', $room_type);
		//$this->db->where('beds.available', $avb_status);
		$query = $this->db->get('patient');
		$count = $query->row()->total;*/		
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $count;
    }

	/** Count patient rows
	*
    */
	function count_opd_patient_type_old($branchId,$patienType){
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		if($branchId>0){
		 $this->db->where('appointment.branch_id',$branchId);	
		}
		$this->db->where('appointment.status','active');
		//$this->db->where('appointment.date_app',date('Y-m-d'));
		if($patienType=='GOVT'){
		$this->db->group_start();	
		$this->db->where('registration.patient_type','Punjab Govt Employees');
        $this->db->or_where('registration.patient_type','Himachal Govt Employees');
        $this->db->group_end();		
		}elseif($patienType=='revisit'){
			$this->db->where("appointment.uhid IN (
				SELECT a.uhid 
				FROM appointment a 
				WHERE a.date_app < '".date('Y-m-d')."' 
				AND a.uhid IS NOT NULL 
				AND a.uhid != '' 
				GROUP BY a.uhid
			)", NULL, FALSE);
		}elseif($patienType=='prebooking'){
		$this->db->where('appointment.pre_booking','yes');	
		}else{	
		$this->db->where('registration.patient_type',$patienType);	
		}
	   $this->db->where('appointment.date_app',date('Y-m-d'));	
       $result = $this->db->from("appointment")->count_all_results();
	   //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/**
	 * count the opd patient with type
	 */
	function count_opd_patient_type($branchId, $patienType)
	{
		/*$this->db->from("appointment");
		$this->db->join('registration', 'registration.id = appointment.patient_id', 'left');
		if ($branchId > 0) {
			$this->db->where('appointment.branch_id', $branchId);
		}
		$this->db->where('appointment.status', 'active');
		if ($patienType == 'GOVT') {
			$this->db->group_start();
			$this->db->where('registration.patient_type', 'Punjab Govt Employees');
			$this->db->or_where('registration.patient_type', 'Himachal Govt Employees');
			$this->db->group_end();
		} elseif ($patienType == 'revisit') {
			 $this->db->join("(
            SELECT uhid
            FROM appointment
            WHERE uhid IS NOT NULL AND uhid <> ''
            GROUP BY uhid
            HAVING COUNT(DISTINCT DATE(date_app)) > 1
        ) revisit", "revisit.uhid = appointment.uhid", "inner");
		} elseif ($patienType == 'prebooking') {
			$this->db->where('appointment.pre_booking', 'yes');
		} else {
			$this->db->where('registration.patient_type', $patienType);
		}
		$result = $this->db->count_all_results();*/
		$this->db->from("appointment");
		$this->db->join('registration', 'registration.id = appointment.patient_id', 'left');

		if ($branchId > 0) {
			$this->db->where('appointment.branch_id', $branchId);
		}
		$this->db->where('appointment.date_app',date('Y-m-d'));
		$this->db->where('appointment.status', 'active');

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
		
		$result = $this->db->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	/**
	 * count the no of hospital room
	 */
	function get_count_room_hospital($branchId = null){
		$branchId = (!empty($branchId) && $branchId > 0) 
            ? $branchId 
            : $this->session->userdata('login_branch');	
        $this->db->select('COUNT(DISTINCT room.id) as total');
		$this->db->from('room');
		if ($branchId > 0) {
			$this->db->where('room.branch_id', $branchId);
		}
		$this->db->where('room.status', 'active');
		$query = $this->db->get();
		$count = $query->row()->total;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $count;
    }
	function get_bed_category_counts($branchId, $avb_status = 'no') {
		$this->db->select('room.room_type, COUNT(*) as total');
		$this->db->from('beds');
		$this->db->join('room', 'room.id = beds.room_id', 'inner');

		if ($avb_status == 'no') {
			$this->db->join('patient_room', 'patient_room.bed_number = beds.id', 'left');
			$this->db->join('patient', 'patient.id = patient_room.patient_id', 'left');
			$this->db->where('patient.status', 'active');
			$this->db->where('patient_room.status', 'active');
		}

		if ($branchId > 0) {
			$this->db->where('beds.branch_id', $branchId);
		}

		$this->db->where('beds.status', 'active');
		$this->db->where('beds.available', $avb_status);

		$this->db->group_by('room.room_type'); // ✅ one row per category
		$query = $this->db->get();

		$results = $query->result_array();

		// Turn into [room_type => count]
		$counts = [];
		foreach ($results as $row) {
			$counts[$row['room_type']] = $row['total'];
		}

		return $counts;
	}
	function get_today_discharge_counts($branchId) {
		$this->db->select('room.room_type, COUNT(*) as total');
		$this->db->from('patient');
		$this->db->join('patient_room', 'patient_room.patient_id = patient.id', 'inner');
		$this->db->join('room', 'room.id = patient_room.room_id', 'inner');
		$this->db->join('patient_package', 'patient_package.patient_id = patient.id', 'inner');

		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}

		$this->db->where('patient_package.end_date', date('Y-m-d'));
		$this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');

		$this->db->group_by('room.room_type'); // ✅ one row per category
		$query = $this->db->get();

		$results = $query->result_array();

		// Convert to array: [room_type => count]
		$counts = [];
		foreach ($results as $row) {
			$counts[$row['room_type']] = $row['total'];
		}

		return $counts;
	}
	function get_opd_patient_type_counts($branchId) {
		$this->db->select('registration.patient_type, COUNT(*) as total');
		$this->db->from('appointment');
		$this->db->join('registration', 'registration.id = appointment.patient_id', 'left');

		if ($branchId > 0) {
			$this->db->where('appointment.branch_id', $branchId);
		}
		$this->db->where('appointment.date_app',date('Y-m-d'));
		$this->db->where('appointment.status', 'active');

		// Only group by the values we care about
		$this->db->group_by('registration.patient_type');

		$query = $this->db->get();
		$results = $query->result_array();

		// Convert result → [patient_type => total]
		$counts = [];
		foreach ($results as $row) {
			$counts[$row['patient_type']] = $row['total'];
		}

		return $counts;
	}
	function get_patient_type_counts($branchId) {
		$this->db->select('registration.patient_type, COUNT(*) as total');
		$this->db->from('patient');
		$this->db->join('registration', 'registration.id = patient.patient_id', 'left');

		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}

		$this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');

		$this->db->group_by('registration.patient_type');
		$query = $this->db->get();

		$results = $query->result_array();

		// Convert to [patient_type => total]
		$counts = [];
		foreach ($results as $row) {
			$counts[$row['patient_type']] = $row['total'];
		}

		return $counts;
	}
	public function get_all_bed_room_type_status($branchId)
	{
		//$branchId = $this->session->userdata('login_branch');
		//branch.name AS branch_name,
		$this->db->select("
			-- Bed counts by room type
			SUM(CASE WHEN room.room_type = 'private' THEN 1 ELSE 0 END) AS private,
			SUM(CASE WHEN room.room_type = 'private-share' THEN 1 ELSE 0 END) AS private_share,
			SUM(CASE WHEN room.room_type = 'semi-private' THEN 1 ELSE 0 END) AS semi_private,
			SUM(CASE WHEN room.room_type = 'general-ward' THEN 1 ELSE 0 END) AS general_ward,
			SUM(CASE WHEN room.room_type = 'general-ward2' THEN 1 ELSE 0 END) AS general_ward2,
			SUM(CASE WHEN room.room_type = 'vip' THEN 1 ELSE 0 END) AS vip,
			SUM(CASE WHEN room.room_type = 'emergency' THEN 1 ELSE 0 END) AS emergency,
			SUM(CASE WHEN room.room_type = 'staff' THEN 1 ELSE 0 END) AS staff,
			SUM(CASE WHEN room.room_type = 'medical' THEN 1 ELSE 0 END) AS medical,
			SUM(CASE WHEN room.room_type = 'cottage' THEN 1 ELSE 0 END) AS cottage,
			SUM(CASE WHEN room.room_type = 'panchakarma' THEN 1 ELSE 0 END) AS panchakarma,
			SUM(CASE WHEN room.room_type = 'hall' THEN 1 ELSE 0 END) AS hall,
		", false);
		$this->db->from('room');
		//$this->db->join('room', 'room.id = beds.room_id', 'left');
		$this->db->join('floor', 'floor.id = room.floor_id', 'left');
		$this->db->join('building', 'building.id = room.building_id', 'left');
		$this->db->join('branch', 'branch.id = room.branch_id', 'left');

		// Only active beds
		$this->db->where('room.status', 'active');

		if ($branchId > 0) {
			$this->db->where('room.branch_id', $branchId);
		}

		//$this->db->group_by('room.room_type');

		$query = $this->db->get();
		$result = $query->result_array();

		//echo $this->db->last_query();
		return $result;
		
	}

	/** Get Today  appointment function
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function count_today_registration($branchId){ 
	    if($branchId>0){
		 $this->db->where('branch_id',$branchId);	
		}
	    //$this->db->where('created_at',date('Y-m-d'));
		//$this->db->where('DATE(created_at)', date('Y-m-d'));		
		$start = date('Y-m-d 00:00:00');
		$end = date('Y-m-d 23:59:59');
		$this->db->where('created_at >=', $start);
		$this->db->where('created_at <=', $end);
		$this->db->where('status','active');
	    $result = $this->db->from('registration')->count_all_results();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	function today_tpa_patient_sales($branch_id){
		$this->db->select('SUM(pi.amount_with_tax) as total');
		$this->db->from('patient_invoices pi');
		$this->db->join('patient p', 'p.id = pi.patient_id', 'inner');
		$this->db->join('patient_attendant_services pas', 'pas.invoice_id = pi.id', 'left');
		$this->db->where('pi.payment_type','service');
		if ($branch_id > 0) {
			$this->db->where('pi.branch_id', $branch_id);
		}
		// date range - today's 00:00:00 to 23:59:59
		$this->db->where('pi.id !=', 'pas.invoice_id');
		$this->db->where('pi.created >=', date("Y-m-d").' 00:00:00');
		$this->db->where('pi.created <=', date("Y-m-d").' 23:59:59');
		// patient-specific filters:
		$this->db->where('p.type', 'ipd');
		$this->db->where_in('p.patient_panel', ['TPA (Private Insurance)', 'TPA']);
		$this->db->where('pas.id IS NULL', null, false);
		$result = $this->db->get()->row_array();
		// echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function month_tpa_patient_sales($branch_id){
		$this->db->select('SUM(pi.amount_with_tax) as total');
		$this->db->from('patient_invoices pi');
		$this->db->join('patient p', 'p.id = pi.patient_id', 'inner');
		$this->db->join('patient_attendant_services pas', 'pas.invoice_id = pi.id', 'left');
		$this->db->where('pi.payment_type', 'service');
		// branch filter if provided
		if ($branch_id > 0) {
			$this->db->where('pi.branch_id', $branch_id);
		}
		// date range - first day of month to today
		$this->db->where('pi.created >=', date("Y-m-01 00:00:00"));
		$this->db->where('pi.created <=', date("Y-m-d 23:59:59"));
		// patient-specific filters
		$this->db->where('p.type', 'ipd');
		$this->db->where_in('p.patient_panel', ['TPA (Private Insurance)', 'TPA']);
		$this->db->where('pas.id IS NULL', null, false);
		$result = $this->db->get()->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	function get_request_per_day_patient_count(){
		$this->db->select('COUNT(patient.id) as total'); // only total count
		$this->db->from('patient');
		// joins
		$this->db->join('registration', 'registration.id = patient.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id = patient.doctor_id', 'LEFT');
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id = patient.id', 'LEFT');
		$this->db->join('branch', 'branch.id = patient.branch_id', 'LEFT');
		$this->db->join('patient_room', 'patient_room.patient_id = patient.id AND patient_room.status="active"', 'LEFT');
		$this->db->join('room', 'room.id = patient_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id = patient_room.bed_number', 'LEFT');
		$this->db->join('patient_package', 'patient_package.patient_id = patient.id AND patient_package.status="active"', 'LEFT');
		// branch filter
		$branchId = $this->session->userdata('login_branch');
		if ($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}
		// current date filter
		$this->db->where('DATE(patient.created_at) =', date('Y-m-d'));
		// other conditions
		$this->db->where('patient_room.status', 'active');
		$this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');
		$this->db->where_in('patient.patient_panel', ['TPA (Private Insurance)', 'TPA']);
		$this->db->where_in('registration.patient_type', ['TPA (Private Insurance)', 'TPA']);
		$result = $this->db->get()->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		// return total count
		return isset($result['total']) ? (int)$result['total'] : 0;
	}
	function get_discharge_pending_case_count($branchId){
		$this->db->select('COUNT(patient.id) as total')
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
						  ->where_in('patient.type', ['ipd']);
		if ($branchId > 0) {
					$this->db->where('patient.branch_id', $branchId);
		}						  
		$this->db->where_in('patient.patient_panel', ['TPA (Private Insurance)', 'TPA']);
		$this->db->where_in('register.patient_type', ['TPA (Private Insurance)', 'TPA']);						  
		$result = $this->db->get()->row_array();
		// error checking
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		// return total count
		return isset($result['total']) ? (int)$result['total'] : 0;
	}
	function get_billing_pending_case_count($branchId){
		$this->db->select('COUNT(patient.id) as total'); // total count
		$this->db->from('patient');
		// joins
		$this->db->join('registration', 'registration.id = patient.patient_id', 'LEFT');
		$this->db->join('doctor', 'doctor.id = patient.doctor_id', 'LEFT');
		$this->db->join('panel_patient_payment', 'panel_patient_payment.patient_id = patient.id', 'LEFT');
		$this->db->join('branch', 'branch.id = patient.branch_id', 'LEFT');
		$this->db->join('patient_room', 'patient_room.patient_id = patient.id AND patient_room.status="active"', 'LEFT');
		$this->db->join('room', 'room.id = patient_room.room_id', 'LEFT');
		$this->db->join('beds', 'beds.id = patient_room.bed_number', 'LEFT');
		$this->db->join('patient_package', 'patient_package.patient_id = patient.id AND patient_package.status="active"', 'LEFT');
		// LEFT JOIN with patient_invoices to exclude patients who already have invoices
		$this->db->join('patient_invoices pi', 'pi.patient_id = patient.id', 'LEFT');
		// branch filter
		if($branchId > 0) {
			$this->db->where('patient.branch_id', $branchId);
		}
		// conditions
		$this->db->where('patient_room.status', 'active');
		$this->db->where('patient.status', 'active');
		$this->db->where('patient.type', 'ipd');
		$this->db->where('pi.id IS NULL');
		$this->db->where_in('patient.patient_panel', ['TPA (Private Insurance)', 'TPA']);
		$this->db->where_in('registration.patient_type', ['TPA (Private Insurance)', 'TPA']);
		$result = $this->db->get()->row_array();
		// error checking
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		// return total count
		return isset($result['total']) ? (int)$result['total'] : 0;
	}

	function categroyWiseSale(){
        $start = date('Y-m-d 00:00:00');   
        $end   = date('Y-m-d 23:59:59');

        $this->db->select("
                    SUM(CASE WHEN spm.amount IN('300', '500') AND orders.sell_type = 'service' AND spm.payment_method = 'Cash' THEN spm.amount END) as Cash_Consultancy,
                    SUM(CASE WHEN spm.amount NOT IN('300', '500') AND orders.sell_type = 'product' AND spm.payment_method = 'Cash' THEN spm.amount END) as Cash_Product,
                    SUM(CASE WHEN spm.amount NOT IN('300', '500') AND orders.sell_type = 'service' AND spm.payment_method = 'Cash' THEN spm.amount END) as Cash_Service,

					SUM(CASE WHEN spm.amount IN ('300', '500')
						AND orders.sell_type = 'service'
						AND spm.payment_method IN ('razarpay_pos_mancine', 'icici_pos_machine', 'Debit Card', 'Bank Transfer', 'Credit Card', 'PayU', 'Netbanking', 'Save In', 'CarePay')
						THEN spm.amount ELSE 0 END) AS Online_Consultancy,

					SUM(CASE WHEN spm.amount NOT IN ('300', '500')
						AND orders.sell_type = 'product'
						AND spm.payment_method IN ('razarpay_pos_mancine', 'icici_pos_machine', 'Debit Card', 'Bank Transfer', 'Credit Card', 'PayU', 'Netbanking', 'Save In', 'CarePay')
						THEN spm.amount ELSE 0 END) AS Online_Product,

					SUM(CASE WHEN spm.amount NOT IN ('300', '500')
						AND orders.sell_type = 'service'
						AND spm.payment_method IN ('razarpay_pos_mancine', 'icici_pos_machine', 'Debit Card', 'Bank Transfer', 'Credit Card', 'PayU', 'Netbanking', 'Save In', 'CarePay')
						THEN spm.amount ELSE 0 END) AS Online_Service,

					SUM(CASE WHEN spm.amount IN ('300', '500')
						AND orders.sell_type = 'service'
						AND spm.payment_method IN ('UPI')
						THEN spm.amount ELSE 0 END) AS System_UPI_Consultancy,

					SUM(CASE WHEN spm.amount NOT IN ('300', '500')
						AND orders.sell_type = 'product'
						AND spm.payment_method IN ('UPI')
						THEN spm.amount ELSE 0 END) AS System_UPI_Product,

					SUM(CASE WHEN spm.amount NOT IN ('300', '500')
						AND orders.sell_type = 'service'
						AND spm.payment_method IN ('UPI')
						THEN spm.amount ELSE 0 END) AS System_UPI_Service,
                ")
                ->join('split_payment_methods as spm', 'spm.ref_id = orders.id AND spm.slug = "order"', 'left')
                ->where('orders.created_at >=', $start)
                ->where('orders.created_at <=', $end)
                ->where_in('orders.delivery_status', ['delivered', 'pending', 'new']);

        if(getBranch() > 0){
            $this->db->where('branch_id', getBranch());
        }
        $orders = $this->db->get('orders')->row_array();
		$return['orders'] = $orders;

		$this->db->select("
						SUM(CASE WHEN pwinst.payment_method = 'Cash' THEN deposit END) as Cash_wallet,
						SUM(CASE WHEN pwinst.payment_method IN('razarpay_pos_mancine', 'icici_pos_machine', 'Debit Card', 'Bank Transfer', 'Credit Card', 'PayU', 'Netbanking', 'Save In', 'CarePay') THEN deposit END) as Online_wallet,
						SUM(CASE WHEN pwinst.payment_method IN('UPI') THEN deposit END) as System_UPI_wallet,
				")
				->from('patient_wallet_installment as pwinst')
				->where('pwinst.created_at >=', $start)
				->where('pwinst.created_at <=', $end);

		if(getBranch() > 0){
			$this->db->where('pwinst.branch_id', getBranch());
		}
		$return['wallet'] = $this->db->get()->row_array();
		
		return $return;
        
    }

	/* function getHistoryLogsQuery($session, $GET){

		$branchId = getBranch();
		$start = date('Y-m-d 00:00:00');	
		$end   = date('Y-m-d 23:59:59');	
		if( !empty($GET['columns'][7]['search']['value'] ) ){
            $explodeDate = explode('__',$GET['columns'][7]['search']['value']);
            $start   = date('Y-m-d 00:00:00', strtotime($explodeDate[0]));
            $end     = date('Y-m-d 23:59:59', strtotime($explodeDate[1]));
        }

		$query = "SELECT orders.id as order_id, branch.name as branchName, orders.patient_uhid as uhid, orders.created_at as orderDate, orders.order_price as amount,
					CASE 
						WHEN payment_mode = 'offline' OR payment_method = 'other' THEN 'CASH'
						WHEN payment_method IN ('Paytm', 'Google Pay', 'Phone Pay') THEN 'UPI'
						ELSE 'ONLINE'
					END AS payment_type, payment_method, transactionid, remark, 'Order Create' as historyType
					FROM orders LEFT JOIN branch ON branch.id = orders.branch_id WHERE orders.created_at >= '{$start}' AND orders.created_at <= '{$end}' AND orders.order_price > 0";
		if($branchId > 0){
			$query .= " AND orders.branch_id = {$branchId}";
		}
		$query .=	" UNION ALL ";
		$query .=	" SELECT pwi.wallet_id as order_id, branch.name as branchName, pwi.uhid, pwi.created_at as orderDate, pwi.deposit as amount,
					CASE 
						WHEN payment_method = 'Cash' THEN 'CASH'
						WHEN payment_method IN ('Paytm', 'Google Pay', 'Phone Pay', 'Savein') 
						THEN 'UPI'
						ELSE 'ONLINE'
					END AS payment_type, payment_method, transaction as transactionid, remark, 'Wallet Deposit' as historyType
					FROM patient_wallet_installment as pwi LEFT JOIN branch ON branch.id = pwi.branch_id WHERE pwi.created_at >= '{$start}' AND pwi.created_at <= '{$end}' AND pwi.deposit > 0";
		if($branchId > 0){
			$query .= " AND pwi.branch_id = {$branchId}";
		}
		return $query;
    } */

	function getHistoryLogsQuery($session, $GET)
	{
		$branchId = getBranch();

		$start = date('Y-m-d 00:00:00');
		$end   = date('Y-m-d 23:59:59');

		// UHID - columns[4]
		$uhid = trim($GET['columns'][4]['search']['value'] ?? '');

		// Payment Type - columns[6]
		$paymentType = trim($GET['columns'][6]['search']['value'] ?? '');

		// Date - columns[7]
		if (!empty($GET['columns'][7]['search']['value'])) {
			$explodeDate = explode('__', $GET['columns'][7]['search']['value']);

			$start = date('Y-m-d 00:00:00', strtotime($explodeDate[0]));
			$end   = date('Y-m-d 23:59:59', strtotime($explodeDate[1]));
		}

		/*
		* ============================================================
		* ORDER PAYMENTS
		* ============================================================
		*/
		$query = "SELECT orders.id AS order_id, branch.name AS branchName, orders.patient_uhid AS uhid,
					orders.created_at AS orderDate, spm.amount AS amount,
					CASE
						/* CASH */
						WHEN spm.payment_method = 'Cash'
							AND orders.sell_type = 'service'
							AND spm.amount IN (300, 500)
							-- THEN 'Cash_Consultancy'
							THEN 'CASH'

						WHEN spm.payment_method = 'Cash'
							AND orders.sell_type = 'product'
							AND spm.amount NOT IN (300, 500)
							-- THEN 'Cash_Product'
							THEN 'CASH'

						WHEN spm.payment_method = 'Cash'
							AND orders.sell_type = 'service'
							AND spm.amount NOT IN (300, 500)
							-- THEN 'Cash_Service'
							THEN 'CASH'

						/* ONLINE */
						WHEN spm.payment_method IN (
								'razarpay_pos_mancine',
								'icici_pos_machine',
								'Debit Card',
								'Bank Transfer',
								'Credit Card',
								'PayU',
								'Netbanking',
								'Save In',
								'CarePay'
							)
							AND orders.sell_type = 'service'
							AND spm.amount IN (300, 500)
							-- THEN 'Online_Consultancy'
							THEN 'ONLINE'

						WHEN spm.payment_method IN (
								'razarpay_pos_mancine',
								'icici_pos_machine',
								'Debit Card',
								'Bank Transfer',
								'Credit Card',
								'PayU',
								'Netbanking',
								'Save In',
								'CarePay'
							)
							AND orders.sell_type = 'product'
							AND spm.amount NOT IN (300, 500)
							-- THEN 'Online_Product'
							THEN 'ONLINE'

						WHEN spm.payment_method IN (
								'razarpay_pos_mancine',
								'icici_pos_machine',
								'Debit Card',
								'Bank Transfer',
								'Credit Card',
								'PayU',
								'Netbanking',
								'Save In',
								'CarePay'
							)
							AND orders.sell_type = 'service'
							AND spm.amount NOT IN (300, 500)
							-- THEN 'Online_Service'
							THEN 'ONLINE'


						/* SYSTEM UPI */
						WHEN spm.payment_method = 'UPI'
							AND orders.sell_type = 'service'
							AND spm.amount IN (300, 500)
							-- THEN 'System_UPI_Consultancy'
							THEN 'UPI'

						WHEN spm.payment_method = 'UPI'
							AND orders.sell_type = 'product'
							AND spm.amount NOT IN (300, 500)
							-- THEN 'System_UPI_Product'
							THEN 'UPI'

						WHEN spm.payment_method = 'UPI'
							AND orders.sell_type = 'service'
							AND spm.amount NOT IN (300, 500)
							-- THEN 'System_UPI_Service'
							THEN 'UPI'

						ELSE 'ONLINE'

					END AS payment_type,

					spm.payment_method AS payment_method,

					spm.transactionid AS transactionid,
					orders.remark AS remark,

					'Order Create' AS historyType

				FROM orders

				LEFT JOIN branch ON branch.id = orders.branch_id
				INNER JOIN split_payment_methods spm ON spm.ref_id = orders.id AND spm.slug = 'order'

				WHERE orders.created_at >= '{$start}'
				AND orders.created_at <= '{$end}'
				AND spm.amount > 0
			";

		if ($branchId > 0) {
			$query .= " AND orders.branch_id = {$branchId}";
		}


		/*
		* ============================================================
		* WALLET PAYMENTS
		* ============================================================
		*/
		$query .= " UNION ALL ";

		$query .= "SELECT pwi.wallet_id AS order_id, branch.name AS branchName,
						pwi.uhid, pwi.created_at AS orderDate, spm.amount AS amount,
					CASE
						/* CASH */
						WHEN spm.payment_method = 'Cash'
							THEN 'CASH'
						/* UPI */
						WHEN spm.payment_method = 'UPI'
							THEN 'UPI'
						/* ONLINE */
						WHEN spm.payment_method IN (
								'Paytm',
								'Google Pay',
								'Phone Pay',
								'Savein',
								'Save In',
								'razarpay_pos_mancine',
								'icici_pos_machine',
								'Debit Card',
								'Bank Transfer',
								'Credit Card',
								'PayU',
								'Netbanking',
								'CarePay'
							)
							THEN 'ONLINE'

						ELSE 'ONLINE'

					END AS payment_type,

					spm.payment_method AS payment_method,

					spm.transactionid AS transactionid,
					pwi.remark AS remark,

					'Wallet Deposit' AS historyType

				FROM patient_wallet_installment AS pwi

				LEFT JOIN branch ON branch.id = pwi.branch_id
				INNER JOIN split_payment_methods spm ON spm.ref_id = pwi.id AND spm.slug = 'wallet'

				WHERE pwi.created_at >= '{$start}'
				AND pwi.created_at <= '{$end}'
				AND spm.amount > 0
			";

		if ($branchId > 0) {
			$query .= " AND pwi.branch_id = {$branchId}";
		}

		/*
		* ============================================================
		* WRAP UNION
		* ============================================================
		*/

		$query = "
			SELECT *
			FROM (
				{$query}
			) AS history
			WHERE 1 = 1
		";

		/*
		* ============================================================
		* UHID FILTER - columns[4]
		* ============================================================
		*/

		if ($uhid != '') {

			$uhid = $this->db->escape_like_str($uhid);

			$query .= "
				AND history.uhid LIKE '%{$uhid}%'
			";
		}


		/*
		* ============================================================
		* PAYMENT TYPE FILTER - columns[6]
		* ============================================================
		*/

		if ($paymentType != '') {

			$paymentType = $this->db->escape($paymentType);

			$query .= "
				AND history.payment_type = {$paymentType}
			";
		}

		return $query;
	}

	function getHistoryLogs($session, $GET, $count = 0){
		$sql = 	$this->getHistoryLogsQuery($session, $GET);
		 $this->db->from("({$sql}) as payment_logs");
		if(isset($GET['columns'][6]['search']['value']) && $GET['columns'][6]['search']['value']){
            $this->db->where("payment_type", $GET['columns'][6]['search']['value']);
        }elseif($GET['mode'] && !$GET['columns'][6]['search']['value']){
			$this->db->where("payment_type", $GET['mode']);
		}
	}

    function getTotalHistoryLogs($session, $GET){
        $this->getHistoryLogs($session, $GET, 1);
        return $this->db->count_all_results();
    }

    function listOfHistoryLogs($session, $GET){
        $this->getHistoryLogs($session, $GET);
        $return = $this->db->order_by('orderDate', 'DESC')->limit($GET['length'], $GET['start'])->get()->result();
        return $return;
    }

	function patientSummary(){
		$date = "2026-01-01";
		$start = date('Y-m-d 00:00:00', strtotime($date));
		$end   = date('Y-m-d 23:59:59', strtotime($date));
	}

	#12-05-2026 (Start - Reception Token Status Check) 
	public function check_appointment_status($appointment_ids){
        $this->db->select('appointment.id as app_id');
        $this->db->join('doctor','doctor.id =  appointment.doctor_id',"LEFT");
        $this->db->join('registration','registration.uhid = appointment.uhid');
        $this->db->where_in('appointment.id', $appointment_ids);
		$this->db->group_start();
        $this->db->where('appointment.status','inactive');
		$this->db->or_where('appointment.doctor_checked','yes');
		$this->db->group_end();
        $getdata = $this->db->get('appointment')->result_array();

		if(!empty($getdata)){
			return true;
		}else{
			return false;
		}
    }
	#12-05-2026 (End - Reception Token Status Check) 

		function monthly_consultancy_sales($branch_id){
	    $this->db->select('orders.order_price')
         ->from('order_product')
         ->join(
             'orders', 
             "orders.id = order_product.order_id AND orders.sell_type = 'service' AND orders.delivery_status != 'cancelled'", 
             'inner'
         )
         ->join(
             'services', 
             "services.product_id = order_product.product_id AND (services.category = 'CONSULTANCY' OR services.sub_category = 'CONSULTANCY-1')", 
             'inner'
         );
        if($branchId > 0) {
			$this->db->where('orders.branch_id', $branchId);
		}
		$this->db->where('orders.order_type','retail');
        $this->db->group_start();
		$this->db->where('orders.order_price',300);
		$this->db->or_where('orders.order_price',500);
		$this->db->group_end();
		$this->db->where('orders.created_at >=', date("Y-m-1") . ' 00:00:00');
		$this->db->where('orders.created_at <=', date("Y-m-d") . ' 23:59:59');
		$this->db->group_by('order_product.order_id');
		$result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	  }
	  
	  	public function monthly_service_sales($branch_id){
		$this->db->select('SUM(order_price) as total');
		$this->db->where('sell_type','service');
		$this->db->where('order_type','retail');
		$this->db->where('delivery_status !=', 'cancelled');
		if($branch_id>0){
		 $this->db->where('branch_id',$branch_id);   
		}
		$this->db->where('orders.created_at >', date("Y-m-1").' 00:00:00');
		$this->db->where('orders.created_at <', date("Y-m-d").' 23:59:59');
		$result = $this->db->get('orders')->row_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
		public function monthly_product_sales($branch_id){
		$this->db->select('SUM(order_price) as total');
		$this->db->where('sell_type','product');
		$this->db->where('order_type','retail');
		$this->db->where('delivery_status !=', 'cancelled');
		if($branch_id>0){
		 $this->db->where('branch_id',$branch_id);   
		}
		$this->db->where('orders.created_at >', date("Y-m-1").' 00:00:00');
		$this->db->where('orders.created_at <', date("Y-m-d").' 23:59:59');
		$result = $this->db->get('orders')->row_array();
	    //echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
		function monthly_total_sales($branch_id){
    	$this->db->select('SUM(order_price) as total' );
    	if($branch_id>0){
		 $this->db->where('branch_id',$branch_id);	
		}
		$this->db->where('order_type','retail');
		$this->db->where('delivery_status !=', 'cancelled');
		$this->db->where('created_at >', date("Y-m-1").' 00:00:00');
		$this->db->where('created_at <', date("Y-m-d").' 23:59:59');
		$this->db->from('orders');		
       	$result = $this->db->get()->row_array();
	    //echo $this->db->last_query();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
}
