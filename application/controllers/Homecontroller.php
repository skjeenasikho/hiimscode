<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Amirul Momenin
 * Desc:Landing Page
 */
class homecontroller extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url'); 
			 $this->load->helper('form');
			 $this->load->library('session');
			 $this->load->helper(array('cookie', 'url')); 	
			 $this->load->model('Users_model');
			 $this->load->model('Patient_model');
			 $this->load->model('Notifications_model');
			 $this->load->model('Dashboard_model');
			 $this->load->model('Module_model');			 
			 $this->load->database(); 
 
			 if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
			}  
		} 
	/**
	 * Index Page for this controller.
	 *
	 */
	public function index(){ 
		
	   	$UserGroupID=$this->session->userdata('group_id');
	   	$UserloginID=$this->session->userdata('id');
	   	//$user = $this->Users_model->get_user_by_id($UserloginID);
	   	$branchId = $this->session->userdata('login_branch');
	
		if ($UserloginID && !($this->session->userdata('notification_shown'))) {
			$notification = $this->Notifications_model->get_today_notifications_by_role($UserGroupID);
			if ($notification) {
				$this->session->set_userdata('notification_shown', true);
				$showNotification = true;
				$this->session->set_flashdata('notification_message', html_entity_decode($notification['message'], ENT_QUOTES, 'UTF-8'));
				$this->session->set_flashdata('notification_title', $notification['title']);
			}
		}
		
		if (in_array($UserGroupID, [1, 8, 7])) {
			$session = $this->session->userdata();
			$PendingDischargeCount = $this->Patient_model->getPatientPendingDischargeCount($session);
			$this->session->set_userdata('pendingDischargeCount', $PendingDischargeCount);
		}	
		$data['_view'] = 'admin_homepage';
		$_body = 'body';
		
		if($UserGroupID==23){
			$get_branches_ids = $this->Module_model->get_module_branches($UserGroupID);
			$get_branches_ids = unserialize($get_branches_ids['module_branch']);
			if(in_array($branchId, $get_branches_ids)){
				$data['_view'] = 'gate_homepage';
				$_body = 'gate_body';
			}
		}
		if($data['_view'] == 'admin_homepage' ){
			$data['categoryPayment'] = $this->payTypeInfo();
		}
		$this->load->view("layouts/admin/{$_body}", $data);
	}

	function forReception(){
		$data['patients'] = [];
		if(in_array(_allSession('group_id'), [8, 13])){
			
		}

	}

	function payTypeInfo(){
		$data = [];
		if(in_array(_allSession('group_id'), [1, 2, 7, 17, 25, 18])){
			$categroyWiseSale = $this->Dashboard_model->categroyWiseSale();
			$order  = $categroyWiseSale['orders'];
			$wallet = $categroyWiseSale['wallet'];

			$paymentModes = ['Cash', 'Online', 'System_UPI'];
			$categories   = ['Consultancy', 'Product', 'Service'];

			foreach ($paymentModes as $mode) {
				foreach ($categories as $category) {
					$data["{$mode}_Amount"]['subCat'][$category] = $order["{$mode}_{$category}"] ?? 0;
					$data["{$mode}_Amount"]['total'] += $data["{$mode}_Amount"]['subCat'][$category];
				}

				$data["{$mode}_Amount"]['subCat']['Wallet'] = $wallet["{$mode}_wallet"] ?? 0;
				$data["{$mode}_Amount"]['total'] += $data["{$mode}_Amount"]['subCat']['Wallet'];
			}
		}
		return $data;
	}

	function paymentList(){
		$this->load->helper('datatable_helper');
		$data['payType'] =  [ 
							  ['name' => "UPI", 'id' => "UPI" , "selected" => ($_GET['mode'] == 'System_UPI_Amount' )?true: false ] ,
							  ['name' => "CASH", 'id' => "CASH", "selected" => ($_GET['mode'] == 'Cash_Amount' )?true: false ],
							  ['name' => "ONLINE", 'id' => "ONLINE", "selected" => ($_GET['mode'] == 'Online_Amount' )?true: false ]
							];
		$data['_view'] = 'admin/dashboard/paymentList';
		$this->load->view("layouts/admin/body", $data);
	}

	function paymentListDatatable(){
		$GET = $_GET;
        $result = $this->Dashboard_model->listOfHistoryLogs(_allSession(), $GET);
        $data = [];
        if($result){
            foreach($result as $key => $value){
                $baseUrl = base_url('/');
                $action = "";
                $data[] = [
                    ($_GET['start'] + 1 + $key),
					$value->branchName,
					$value->order_id,
					($value->historyType == 'Order Create')?"<span class='badge badge-danger'>{$value->historyType}</span>": "<span class='badge badge-success'>{$value->historyType}</span>",
					$value->uhid,
					date('Y-m-d h:i A', strtotime($value->orderDate)),
					$value->payment_type,
					$value->amount,
					$value->payment_method??'N/A',
					$value->transactionid??'N/A',
					$value->remark??'N/A',
                ];
            }
        }
        $totalRecord = $this->Dashboard_model->getTotalHistoryLogs(_allSession(), $_GET);

        $json_data = [
			"draw"            => intval( $GET['draw'] ),
			"recordsTotal"    => $totalRecord??0,
			"recordsFiltered" => $totalRecord??0,
			"data"            => $data
		];
		echo json_encode($json_data);
	}


	
	/**
	 * dashboard Page by branch this controller.
	 *
	 */
	public function search(){ 
	  $branch_id =html_escape($this->input->post('branch_id'));
	  //if($branch_id>0){
		//if (!empty($branch_id)) {
		 //   $this->session->set_userdata('login_branch', $branch_id);
	   //}

		$data['productweek'] = $this->Users_model->week_product_wise($branch_id);
		$data['serviceweek'] = $this->Users_model->week_service_wise($branch_id);
		$data['productmonth'] = $this->Users_model->dataGetByMonthProductWise($branch_id);
		$data['servicemonth'] = $this->Users_model->dataGetByMonthServiceWise($branch_id);
		$data['productyear'] = $this->Users_model->dataGetByYearProductWise($branch_id);
		$data['serviceyear'] = $this->Users_model->dataGetByYearserviceWise($branch_id);
	    $data['branch_id']=$branch_id;
	   $data['_view'] = 'admin_dashboard';	
	   $this->load->view('layouts/admin/body',$data);
	 // }
	}

	public function revenueApproveList(){
		$this->db->select('id,name,email,status,revenue_status');
		$data['result'] = $this->db->get('users')->result_array();
		$data['_view'] = 'revenue_status';	
		$this->load->view('layouts/admin/body',$data);
	 }
	 
	function getAllUserIdForGraph($userId){
		$this->db->where('id',$userId);
		$result = $this->db->get('users')->row_array();
		$data['_view'] = 'admin_homepage';	
		$this->load->view('layouts/admin/body',$data);
	}

/* Update User aprroval */
	public function user_status_changed()
	{
	    //get hidden values in variables
		$id = $this->input->post('id');
		$status = $this->input->post('status');

	    //check condition
		if($status == 'pending'){
			$user_status = 'approved';
		}
		else{
			$user_status = 'pending';
		}

		$data = array('revenue_status' => $user_status );

		$this->db->where('id',$id);
		$this->db->update('users', $data); //Update status here

	    //Create success measage
		$this->session->set_flashdata('msg',"User status has been changed successfully.");
	    $this->session->set_flashdata('msg_class','alert-success');

	    return redirect('homecontroller/revenueApproveList');
	}
/* END Update User aprroval */
	public function dataGetByAjax(){
		if($this->session->userdata('login_branch') > 0){
			$branch_id =$this->session->userdata('login_branch');
		} else{
			$branch_id = $this->input->post('branch_id');
		}
		
		
		if ($this->input->post('curdata') == 'week') {
	
			$productweek = $this->Users_model->week_product_wise($branch_id);
			$serviceweek = $this->Users_model->week_service_wise($branch_id);
			$finalArray =[];
			$mergeweekData = array_merge($productweek,$serviceweek);
			// $key_values = array_column($mergeweekData, 'created_at'); 
			// array_multisort($key_values, SORT_ASC, $mergeweekData);
			// echo "<pre>";
		 //    print_r($mergeweekData);
			$servicee=array();
			foreach ($mergeweekData as $row) {
				if ($row['ServiceSale']) { $servicesale = $row['ServiceSale']; }else{ $servicesale = 0; }
				if ($row['awt_total']) { $productsale = $row['awt_total']; }else{ $productsale = 0; }
				$week = $row['week'];
				$monthss=  substr($week,0,3);
				/*Search value in months*/
				if(in_array($monthss, $servicee)){
					$monthno=array_search($monthss, array_column($finalArray, '0'));
					$finalArray[$monthno][2] = $servicesale;
				}else{
					$finalArray[]=array($monthss,$productsale,$servicesale);
				}
				array_push($servicee,$monthss);
			}
				echo json_encode($finalArray);
		}elseif ($this->input->post('curdata') == 'month') {
				$productmonth = $this->Users_model->dataGetByMonthProductWise($branch_id);
				  $servicemonth = $this->Users_model->dataGetByMonthServiceWise($branch_id);
				  $finalArray =[];
				$mergemonthData = array_merge($productmonth,$servicemonth);
		  //      	$key_values = array_column($mergemonthData, 'created_at'); 
				// array_multisort($key_values, SORT_ASC, $mergemonthData);
				
			  $servicee=array();
			  foreach ($mergemonthData as $row) {
				if ($row['ServiceSale']) { $servicesale = $row['ServiceSale']; }else{ $servicesale = 0; }
				if ($row['awt_total']) { $productsale = $row['awt_total']; }else{ $productsale = 0; }
				$month = "week";
				$week_of_month = $row['week_of_month'];
				$monthss= $month .'-'.$week_of_month;
				/*Search value in months*/
				if(in_array($monthss, $servicee)){
				  $monthno=array_search($monthss, array_column($finalArray, '0'));
				  $finalArray[$monthno][2] = $servicesale;
				}else{
				  $finalArray[]=array($monthss,$productsale,$servicesale);
				}
				array_push($servicee,$monthss);
			  }
				echo json_encode($finalArray);
		}elseif ($this->input->post('curdata') == 'year') {
			  $productyear = $this->Users_model->dataGetByYearProductWise($branch_id);
			  $serviceyear = $this->Users_model->dataGetByYearserviceWise($branch_id);
			  $finalArray =[];
			  $mergeyearData = array_merge($productyear,$serviceyear);
			 
			  $servicee=array();
			  foreach ($mergeyearData as $row) {
			   
				if ($row['ServiceSale']) { $servicesale = $row['ServiceSale']; }else{ $servicesale = 0; }
				if ($row['awt_total']) { $productsale = $row['awt_total']; }else{ $productsale = 0; }
				$month = substr($row['month'],0,3);
				$year = substr($row['year'],-2);
				$monthss=$month.'-'.$year;
				/*Search value in months*/
				if(in_array($monthss, $servicee)){
				  $monthno=array_search($monthss, array_column($finalArray, '0'));
				  $finalArray[$monthno][2] = $servicesale;
				}else{
				  $finalArray[]=array($monthss,$productsale,$servicesale);
				}
				array_push($servicee,$monthss);
			  }
				echo json_encode($finalArray);
		} else{
			$productweek = $this->Users_model->week_product_wise($branch_id);
			$serviceweek = $this->Users_model->week_service_wise($branch_id);
			$finalArray =[];
			$week_data = array_merge($productweek,$serviceweek);
			$servicee=array();
			foreach ($week_data as $row) {
				if ($row['ServiceSale']) { $servicesale = $row['ServiceSale']; }else{ $servicesale = 0; }
				if ($row['awt_total']) { $productsale = $row['awt_total']; }else{ $productsale = 0; }
				$week = $row['week'];
				$monthss=  substr($week,0,3);
				/*Search value in months*/
				if(in_array($monthss, $servicee)){
					$monthno=array_search($monthss, array_column($finalArray, '0'));
					$finalArray[$monthno][2] = $servicesale;
				}else{
					$finalArray[]=array($monthss,$productsale,$servicesale);
				}
				array_push($servicee,$monthss);
			}
				echo json_encode($finalArray);
		}
		
	}
	public function getTotalMedicine(){
	$branch_id = $this->input->post('branch_id');
	$getToday = $this->Dashboard_model->totalMedicineRevenue($branch_id);
	$total_sold = $this->Dashboard_model->totalMedicineSales();
	$dataPoints = array();
	foreach ($getToday as $row) {
		 $total_sold_today = $row['total'];
		 $percentage =  ($total_sold_today /$total_sold['total']) * 100 ;
		 $sale_per = number_format($percentage, 2);

		 $pro_name = trim($row['medicine_name'],'-default') ;
		 $crop_med_name = substr($pro_name,0,15);
		 $dataPoints[] = array($pro_name,$sale_per,$crop_med_name);
	}
	echo json_encode($dataPoints);
}
public function getTodayMedicine(){
	$branch_id = $this->input->post('branch_id');
	$getToday = $this->Dashboard_model->todayMedicineRevenue($branch_id);
	
	$total_sold = $this->Dashboard_model->totaltodayRevenue();
	// echo "<pre>";
	// print_r($total_sold);
	$dataPoints = array();
	foreach ($getToday as $row) {
		 $total_sold_today = $row['total'];
		 $percentage =  ($total_sold_today /$total_sold['total']) * 100 ;
		 $sale_per = number_format($percentage, 2);
		 $pro_name = trim($row['medicine_name'],'-default') ;
		 $crop_med_name = substr($pro_name,0,15);
		 $dataPoints[] = array($pro_name,$sale_per,$crop_med_name);
	}
	echo json_encode($dataPoints);
}
public function getYesterdayMedicine(){
	$branch_id = $this->input->post('branch_id');
	$getYesterday = $this->Dashboard_model->yesterdayMedicineRevenue($branch_id);
	$total_sold = $this->Dashboard_model->yesterdayTotalRevenue();
	$dataPoints = array();
	foreach ($getYesterday as $row) {
		$total_sold_yesterday = $row['total'];
		 $percentage =  ($total_sold_yesterday / $total_sold['total']) * 100 ;
		 $sale_per = number_format($percentage, 2);
		 $pro_name = trim($row['medicine_name'],'-default') ;
		 $crop_med_name = substr($pro_name,0,15);
		 $dataPoints[] = array($pro_name,$sale_per,$crop_med_name);
	}
	echo json_encode($dataPoints);
}

public function branch_search(){ 
	// $date = new DateTime("now");
	// $curr_date = $date->format('Y/m/d ');
	$branch_id =html_escape($this->input->post('branch_id'));
  if($branch_id>0){
	 // Get the list of doctor==============
	$this->db->select('count(patient.doctor_id) as nmber_of_patient_count ,doctor.id,doctor.name,doctor.branch_id,patient.id as pat_id,patient.doctor_id as pat_doctor,DATE_FORMAT(patient.created_at,"%Y/%m/%d") as days');
	$this->db->join('patient','patient.doctor_id = doctor.id','RIGHT');
	
	if($branch_id){
		 $this->db->where('doctor.branch_id',$branch_id);	
	}
	// $this->db->where('DATE_FORMAT(patient.created_at,"%Y/%m/%d")',$curr_date);
	$this->db->where('patient.doctor_id !=','');
	$this->db->where('patient.status','active');
	$this->db->where('doctor.status','active');
	$this->db->group_start(); //this will start grouping
	$this->db->where('patient.type', 'ipd');
	$this->db->or_where('patient.type', "day_care");
	$this->db->group_end();
	$this->db->group_by('patient.doctor_id');
	$classes = $this->db->get('doctor')->result();
	// Get the list of patient================
	//echo $this->db->last_query();
	// $date = new DateTime("now");
	// $for_date = $date->format('Y/m/d ');
	$this->db->select('patient.id,patient.created_at,patient.type,registration.patient,patient.doctor_id,patient.branch_id,beds.bed_number,room.room_number,DATE_FORMAT(patient.created_at,"%Y/%m/%d") as days');
	if($branch_id){
		 $this->db->where('patient.branch_id',$branch_id);	
	}
	// $this->db->where('DATE_FORMAT(patient.created_at,"%Y/%m/%d")',$for_date);
	$this->db->join('registration','registration.uhid = patient.uhid ','LEFT');
	$this->db->join('patient_room','patient_room.patient_id = patient.id ','LEFT');
	$this->db->join('room','room.id = patient_room.room_id ','LEFT');  
	$this->db->join('beds','beds.id = patient_room.bed_number ','LEFT');
	$this->db->where('patient.status','active');
	$this->db->group_start(); //this will start grouping
	$this->db->where('patient.type', 'ipd');
	$this->db->or_where('patient.type', "day_care");	
	$this->db->group_end();
	$this->db->group_by('patient.id');
	$this->db->order_by('patient.id', 'ASC');
	$patientss = $this->db->get('patient')->result();
	// Create an empty array to hold the doctor-wise patient data
	$doctor_wise_patients = array();

	// Loop through the list of doctor and create an array of patient for each class
	foreach ($classes as $class) {
		$doctor_wise_patients[$class->name] = array();
		foreach ($patientss as $pat) {
			if($pat->type == 'ipd'){
				
				    $type = $pat->room_number.'/'.$pat->bed_number;
			   
			}elseif($pat->type == 'day_care'){
				$type = "Day Care";
			}
			$arrayForm = [
				'name' => $pat->patient,
				'bed_number' =>  $type
			];
			
			if ($pat->doctor_id == $class->id) {
				$doctor_wise_patients[$class->name][] = $arrayForm;
			}
		}
	}

// Pass the doctor_wise_patients array to the view

$data['branch_id']=$branch_id;
// Pass the doctor_wise_patients array to the view
$data['count_doctor'] = $classes;
$data['doctor_wise_patients'] = $doctor_wise_patients;
$data['_view'] = 'show_patients_schedule';	
$this->load->view('layouts/admin/show_patient_schedule',$data);
}
}


public function display_patient_doctorwise() {
$this->db = $this->load->database('slave', TRUE);
$branch_id = $this->session->userdata('login_branch');
// Get the list of doctor==============
	$this->db->select('count(patient.doctor_id) as nmber_of_patient_count ,doctor.id,doctor.name,doctor.branch_id,patient.id as pat_id,patient.doctor_id as pat_doctor,DATE_FORMAT(patient.created_at,"%Y/%m/%d") as days');
	$this->db->join('patient','patient.doctor_id = doctor.id','RIGHT');
	
	if($branch_id){
		 $this->db->where('doctor.branch_id',$branch_id);	
	}
	// $this->db->where('DATE_FORMAT(patient.created_at,"%Y/%m/%d")',$curr_date);
	$this->db->where('patient.doctor_id !=','');
	$this->db->where('patient.status','active');
	$this->db->where('doctor.status','active');
	$this->db->group_start(); //this will start grouping
	$this->db->where('patient.type', 'ipd');
	$this->db->or_where('patient.type', "day_care");
	$this->db->group_end();
	$this->db->group_by('patient.doctor_id');
	$classes = $this->db->get('doctor')->result();

	// Get the list of patient================
	$this->db->select('patient.id,patient.created_at,patient.type,registration.patient,patient.doctor_id,patient.branch_id,beds.bed_number,room.room_number,DATE_FORMAT(patient.created_at,"%Y/%m/%d") as days');
	if($branch_id){
		 $this->db->where('patient.branch_id',$branch_id);	
	}
	// $this->db->where('DATE_FORMAT(patient.created_at,"%Y/%m/%d")',$for_date);
	$this->db->join('registration','registration.uhid = patient.uhid ','LEFT');
	$this->db->join('patient_room','patient_room.patient_id = patient.id ','LEFT');
	$this->db->join('room','room.id = patient_room.room_id ','LEFT');  
	$this->db->join('beds','beds.id = patient_room.bed_number ','LEFT');
	$this->db->where('patient.status','active');
	$this->db->group_start(); //this will start grouping
	$this->db->where('patient.type', 'ipd');
	$this->db->or_where('patient.type', "day_care");	
	$this->db->group_end();
	$this->db->group_by('patient.id');
	$this->db->order_by('patient.id', 'ASC');
	$patientss = $this->db->get('patient')->result();
	// Create an empty array to hold the doctor-wise patient data
	$doctor_wise_patients = array();

	// Loop through the list of doctor and create an array of patient for each class
	foreach ($classes as $class) {
		$doctor_wise_patients[$class->name] = array();
		foreach ($patientss as $pat) {
			if($pat->type == 'ipd'){
				
				    $type = $pat->room_number.'/'.$pat->bed_number;
			   
			}elseif($pat->type == 'day_care'){
				$type = "Day Care";
			}
			$arrayForm = [
				'name' => $pat->patient,
				'bed_number' =>  $type
			];
			
			if ($pat->doctor_id == $class->id) {
				$doctor_wise_patients[$class->name][] = $arrayForm;
			}
		}
	}

// Pass the doctor_wise_patients array to the view
$data['count_doctor'] = $classes;
$data['doctor_wise_patients'] = $doctor_wise_patients;
$data['_view'] = 'show_patients_schedule';	
$this->load->view('layouts/admin/show_patient_schedule',$data);
}

public function show_token_wise_opd_patient(){
	$branch_id = $this->session->userdata('login_branch');
	if(empty($branch_id)){
		$branch_id =html_escape($this->input->post('branch_id'));
	}
	$get_token = $this->Dashboard_model->get_token_wise_patient($branch_id);
	sort($get_token);
	$token = array_column($get_token, 'token');
	array_multisort($token, SORT_ASC, $get_token);	
	$data['get_token'] = $get_token;
	if($branch_id > 0){
		$data['branch_id']=$branch_id;
	}
	$data['_view'] = "token_wise_patient";
	$this->load->view('layouts/admin/show_patient_schedule',$data);
}
public function ajax_token_wise_opd_patient(){
	$branch_id = $this->session->userdata('login_branch');
	$get_token = $this->Dashboard_model->get_token_wise_patient($branch_id);
	$token = array_column($get_token, 'token');
	array_multisort($token, SORT_ASC, $get_token);	
	echo json_encode($get_token);
}

public function display_all_doctorwise(){
	$branch_id = $this->session->userdata('login_branch');
	$get_rosters = $this->Dashboard_model->getdutyRoster($branch_id);
	$data['get_rosters'] = $get_rosters;
	$data['_view'] = 'all_patient_by_doctor';
	$this->load->view('layouts/admin/show_patient_schedule',$data);
}

public function display_therapy_schedule(){
	$branch_id = $this->session->userdata('login_branch');
	$date = $this->input->post('date');
	$alltherapist = $this->Dashboard_model->get_all_therapy($branch_id,$date);
	$time_slots = Array(
			'0' => '08',
			'1' => '09',
			'2' => '10',
			'3' => '11',
			'4' => '12',
			'5' => '13',
			'6' => '14',
			'7' => '15',
			'8' => '16',
			'9' => '17',
			'10' =>'18',
			'11' =>'19'
	);
	
	foreach($alltherapist as $therapydetails){
		foreach($time_slots as $times){
				$params = array(
				  'id' =>  $therapydetails['id'],
				  'time'=> $times,
				  'datess' => $date
				);
		$getTherapistbyId = $this->Dashboard_model->get_all_therapy_by_therapist($params);
	   
		}
	}
	
	$data['time_slots'] = $time_slots;
	$data['selected_data'] = $date;
	$data['alltherapist'] = $alltherapist;
	$data['_view'] = 'therapy_schedule';
	$this->load->view('layouts/admin/show_patient_schedule',$data);
}

public function therapist_list($id){
   $data = explode('-',$id);
   $getTherapistbyIdd = $this->Dashboard_model->get_all_therapy_by_therapist_listing($data);
   $data['getTherapistbyIdd'] = $getTherapistbyIdd;
   $data['_view'] = 'show_therapy_list';
   $this->load->view('layouts/admin/body',$data);
}
#12-05-2026 (Start - Reception Token Status Check) 
public function check_appointment_status() {
	$appointment_ids = $this->input->post('serving_ids');
	
	$status = $this->Dashboard_model->check_appointment_status($appointment_ids);
	echo json_encode($status);
}
#12-05-2026 (End - Reception Token Status Check) 
}
