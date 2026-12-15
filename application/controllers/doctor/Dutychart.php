<?php
 /**
 * Author: Sandeep Kumar
 * Desc:Dutychart Controller
 *
 */
class Dutychart extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Dutychart_model');
		$this->load->model('Registration_model');
		if(! $this->session->userdata('validated')){
				redirect('doctor/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
// 		if ($userGroupID==1) {
// 			$this->session->set_flashdata('warning', 'No Permission to access this page');
// 		    redirect('homecontroller/');	
// 		}		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of branch table's index to get query
	 *
	 */
    function index(){
	    $data['doctor'] = $this->Dutychart_model->get_admin_group_doctor_list();
	   	$data['nurse'] = $this->Dutychart_model->get_admin_group_nurse_list();
		$data['users'] = $this->Dutychart_model->get_admin_group_user_list();
	    $data['_view'] = 'doctor/dutychart/index';
        $this->load->view('layouts/doctor/body',$data);
    }
	
	    /**
	 * Index Page for this controller.
	 *@param $start - Starting of branch table's index to get query
	 *
	 */
    function save($id){
		 $params = array(
		  "shift" => json_encode($this->input->post('shift')),
          "shift_hour" => json_encode($this->input->post('hour')),
          "room_no" => $this->input->post('duty_room')
	     );	
		$userId=explode("_",$id);
		$dutyMonth=date('m-Y');
		if($userId[0]=='doc'){
		   $docId=$userId[1];
		    $data['dutyuser'] = $this->Dutychart_model->get_doctor($docId);
			$uderDuty = $this->Dutychart_model->get_user_monthly_duty_chart($docId,$dutyMonth,'DOCTOR');
		    $data['ugerDuty']=$uderDuty;
		   if(isset($_POST) && count($_POST) > 0){ 
		   $dutyID=$data['ugerDuty']['id'];
		   $shiftMonth= $data['ugerDuty']['shift_month'];
		    if($dutyID>0 && $dutyMonth==$shiftMonth){
			  $this->Dutychart_model->update_duty_chart($dutyID,$params);
            //echo $this->db->last_query();  die;			  
		    }else{
			   $params['user_id']=$data['dutyuser']['id'];
			   $params['emp_id']=$data['dutyuser']['emp_id'];
			   $params['shift_month']=date('m-Y');
			   $params['type']='DOCTOR';
			   $this->Dutychart_model->add_duty_chart($params);
		    }
			redirect('doctor/dutychart/save/'.$id);
		   }		   
		}elseif($userId[0]=='nur'){
           $nurId=$userId[1];
		   $data['dutyuser'] = $this->Dutychart_model->get_nurse($nurId);
		   $uderDuty = $this->Dutychart_model->get_user_monthly_duty_chart($nurId,$dutyMonth,'NURSE');
		    $data['ugerDuty']=$uderDuty;
		   if(isset($_POST) && count($_POST) > 0){ 
		   $dutyID=$data['ugerDuty']['id'];
		   $shiftMonth= $data['ugerDuty']['shift_month'];
		    if($dutyID>0 && $dutyMonth==$shiftMonth){
			  $this->Dutychart_model->update_duty_chart($dutyID,$params);		  
		    }else{
			   $params['user_id']=$data['dutyuser']['id'];
			   $params['emp_id']=$data['dutyuser']['emp_id'];
			   $params['shift_month']=date('m-Y');
			   $params['type']='NURSE';
			   $this->Dutychart_model->add_duty_chart($params);
		    }
			redirect('doctor/dutychart/save/'.$id);
		   }
		}else{ 
           $userId=$userId[1];
		   $data['dutyuser'] = $this->Dutychart_model->get_user($userId);
		    $uderDuty = $this->Dutychart_model->get_user_monthly_duty_chart($userId,$dutyMonth,'USER');
		    $data['ugerDuty']=$uderDuty;
		   if(isset($_POST) && count($_POST) > 0){ 
		   $dutyID=$data['ugerDuty']['id'];
		   $shiftMonth= $data['ugerDuty']['shift_month'];
		    if($dutyID>0 && $dutyMonth==$shiftMonth){
			  $this->Dutychart_model->update_duty_chart($dutyID,$params);			   
		    }else{
			   $params['user_id']=$data['dutyuser']['id'];
			   $params['emp_id']=$data['dutyuser']['emp_id'];
			   $params['shift_month']=date('m-Y');
			   $params['type']='USER';
			   $this->Dutychart_model->add_duty_chart($params);
		    }
			redirect('doctor/dutychart/save/'.$id);
		   }
		}	
        $data['user_id']=$id;		
	    $data['_view'] = 'doctor/dutychart/form';
        $this->load->view('layouts/doctor/body',$data);
    }
	
   /**
	 * Index Page for this controller.
	 *@param $start - Starting of branch table's index to get query
	 *
	 */
    function search(){
		if($this->input->post()){
			$this->session->unset_userdata('duty_month');
			$this->session->unset_userdata('emp_id');
			$duty_month =$this->input->post('duty_month');
			$_SESSION['duty_month'] = $duty_month;
			$emp_id =$this->input->post('emp_id');
			$_SESSION['emp_id'] = $emp_id;
		}else{
			$duty_month = $_SESSION['duty_month'];
			$emp_id = $_SESSION['emp_id'];
		}
        $data['shiftMonth']=$duty_month;		
		//Dcotor search code
		$this->db->select('doctor.*, duty_chart.shift_month');
        $this->db->join('duty_chart', 'duty_chart.user_id=doctor.id', 'LEFT'); 
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('doctor.branch_id', $branchId);	
		}
		if(!empty($duty_month)){
		$this->db->where('duty_chart.shift_month', $duty_month);		
		}
		if(!empty($emp_id)){
		$this->db->where('duty_chart.emp_id', $emp_id);		
		}
		$this->db->where('duty_chart.type', 'DOCTOR');
		$this->db->where('doctor.status', 'active');
        $this->db->order_by('doctor.id', 'desc');
        $data['doctor'] = $this->db->get('doctor')->result_array();
		
		//Nurse search code 
		$this->db->select('nurse.*, duty_chart.shift_month');
        $this->db->join('duty_chart', 'duty_chart.user_id=nurse.id', 'LEFT'); 
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('nurse.branch_id', $branchId);	
		}
		if(!empty($duty_month)){
		$this->db->where('duty_chart.shift_month', $duty_month);		
		}
		if(!empty($emp_id)){
		$this->db->where('duty_chart.emp_id', $emp_id);		
		}
		$this->db->where('duty_chart.type', 'NURSE');
		$this->db->where('nurse.status', 'active');
        $this->db->order_by('nurse.id', 'desc');
        $data['nurse'] = $this->db->get('nurse')->result_array();
		
		//User Search Code
		$this->db->select('users.*, duty_chart.shift_month');
        $this->db->join('duty_chart', 'duty_chart.user_id=users.id', 'LEFT'); 
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('users.branch_id', $branchId);	
		}
		if(!empty($duty_month)){
		$this->db->where('duty_chart.shift_month', $duty_month);		
		}
		if(!empty($emp_id)){
		$this->db->where('duty_chart.emp_id', $emp_id);		
		}
		$this->db->where('duty_chart.type', 'USER');
		$this->db->where('users.status', 'active');
        $this->db->order_by('users.id', 'desc');
        $data['users'] = $this->db->get('users')->result_array();
	
	    $data['_view'] = 'doctor/dutychart/index';
        $this->load->view('layouts/doctor/body',$data);
    }
	
	
	public function upload_duty(){ 
	if(isset($_POST) && count($_POST) > 0){  
		$path = "./public/uploads/images/";
		require_once APPPATH . "/third_party/PHPExcel.php";
		$config['upload_path'] = $path;
		$config['allowed_types'] = 'xlsx|xls|csv';
		$config['remove_spaces'] = TRUE;
		$this->load->library('upload', $config);
		$this->upload->initialize($config);            
		if (!$this->upload->do_upload('duty_excell')) {
		$error = array('error' => $this->upload->display_errors());
		}else{
		$data = array('upload_data' => $this->upload->data());
		}
		if(empty($error)){
		if (!empty($data['upload_data']['file_name'])) {
		$import_xls_file = $data['upload_data']['file_name'];
		} else {
		$import_xls_file = 0;
		}
		echo $inputFileName = $path . $import_xls_file;
		try {
		$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
		$objReader = PHPExcel_IOFactory::createReader($inputFileType);
		$objPHPExcel = $objReader->load($inputFileName);
		$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
		//print_r($allDataInSheet[3]);
		$flag = true;
        foreach ($allDataInSheet as $key=>$value){
		 if($flag){
		  $headArray=$value;
	      $dutyFirstDate = trim($value['F']);		
		  $dutyLastDate = end($value);
		  $flag =false;
		  continue;
		 }
		 if(!empty($value['D']) && !empty($value['E'])){
			$inserdata['emp_id'] = trim($value['D']);
			$inserdata['type'] = trim($value['E']);
			$inserdata['room_no'] = trim($value['C']);
			for($i=$dutyFirstDate; $i<=$dutyLastDate; $i++){
			$dtkey = array_search ($i, $headArray);
			$shift[$i] = trim($value[$dtkey]);
			$shift_hour[$i] = trim($allDataInSheet[$key+1][$dtkey]);
			}
		   $inserdata['shift']=json_encode($shift);
		   $inserdata['shift_hour']=json_encode($shift_hour);
		   $result = $this->Dutychart_model->import_duty_sheet($inserdata); 
		    if($result){
			  unset($inserdata); 
		    }
		  
		 }
		}
		 $this->session->set_flashdata('success', 'Duty Chart added successfuly');
		 redirect('doctor/dutychart/index');	  
				 
		} catch (Exception $e) {
		die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
		. '": ' .$e->getMessage());
		}
		}else{
		echo $error['error'];
		}
		}else{
		 $this->session->set_flashdata('error', 'No Data Found');
		 redirect('doctor/dutychart/index');		
		}
   }

   public function group(){
	    $data['doctor'] = $this->Dutychart_model->get_active_doctor_list();
		$data['nurse'] = $this->Dutychart_model->get_active_nurse_list();
		$data['users'] = $this->Dutychart_model->get_active_user_list();
	    $data['_view'] = 'doctor/dutychart/emp_group';
        $this->load->view('layouts/doctor/body',$data);
	   
   }

	
}
//End of Dutychart controller