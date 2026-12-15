<?php

 /**
 * Desc:AjaxData Controller
 *
 */
class Ajaxdata extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->model('Patient_model');
		$this->load->model('Room_model');
		$this->load->model('Therapy_model');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();    
    } 
	
    /**
	 * get branch doctor
	 */
 
	public function get_branch_doctors(){ 
		$branchid =$this->input->get('branch_id');    	
		$this->db->where('branch_id',$branchid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('doctor')->result_array();		
		echo json_encode($result);	
	}
	
	 /**
	 * get payment type price by category id
	 */
 
	public function get_payment_category_price(){ 
		$catid =$this->input->get('payment_category_id');    	
		$this->db->where('id',$catid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('payment_category')->row_array();		
		echo json_encode($result);	
	}
	
	/**
	 * get payment sub category by parent category id
	 */
 
	public function get_payment_sub_category_by_parent(){ 
		$catid =$this->input->get('payment_cat_id');    	
		$this->db->where('parent_id',$catid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('payment_category')->result_array();		
		echo json_encode($result);	
	}	 

	/**
	 * get room by branch and floor
	 */
 
	public function get_room_by_brancfloor(){ 
		$branch_id =$this->input->get('branch_id'); 
        $floor_id =$this->input->get('floor_id');		
		$this->db->where('branch_id',$branch_id);
		$this->db->where('floor_id',$floor_id);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('room')->result_array();		
		echo json_encode($result);	
	}
	
	/**
	 * get bed list by room id
	 */
 
	public function get_available_beds_by_room(){ 
		$room_id =$this->input->get('room_id'); 
        $this->db->where('room_id',$room_id);
		$this->db->where('available','yes');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('beds')->result_array();		
		echo json_encode($result);	
	}
	
/**
	 * check register patient already exist or not
	 */
 
	public function check_register_patient_exist(){ 
	    $branchId=$this->session->userdata('login_branch');
		$contact_number =$this->input->get('contact_number'); 
		$this->db->select('registration.id as pid, registration.uhid, registration.patient, registration.contact_number, DATE_FORMAT(registration.created_at, "%d-%m-%Y") as created_at, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=registration.branch_id', 'LEFT'); 
	    $this->db->where('contact_number',$contact_number);
		//$this->db->where('branch_id',$branchId);
		$result = $this->db->get('registration')->result_array();
		if(empty($result)){
		 $this->db->select('id');	
	     $this->db->where('contact_number',$contact_number);
		 $this->db->where('status','active');
	     $result = $this->db->get('user_leads')->row_array();
		}
		if ($result && isset($result[0]['uhid'])) {
			foreach ($result as $key => $value) {
				$appointment = $this->db->select('date_app, created_at, id')
					->where(['uhid' => $value['uhid'], 'branch_id' => $branchId, 'status' => 'active'])
					->order_by('created_at', 'desc')
					->get('appointment')
					->row();

				if ($appointment) {
					$result[$key]['date_app'] = ($appointment->date_app && $appointment->date_app != '0000-00-00')
						? $appointment->date_app
						: $appointment->created_at;

					$result[$key]['appointment_id'] = $appointment->id;
					$result[$key]['todayAlreadyRevisit'] = ($result[$key]['date_app'] == date('Y-m-d')) ? 1 : 0;
				}
			}
		}
		echo json_encode($result);	
	}
	
		/**
	 * check register patient already exist or not
	 */
 
	public function check_register_patient_exist_by_adhar(){ 
	    $branchId=$this->session->userdata('login_branch');
		$adhar_number=$this->input->get('adhar_number'); 
		$this->db->order_by('id', 'desc');
        $this->db->where('aadhar_card_no',$adhar_number);
		$this->db->where('branch_id',$branchId);
		$result = $this->db->get('registration')->row_array();
        //echo $this->db->last_query();		
		echo json_encode($result);	
	}
	
	/**
	 * get doctor fee by id
	 */
 
	public function get_doctor_opd_fee(){ 
		$doctor_id =$this->input->get('doctor_id'); 
		$this->db->select('opd_fee');
		$this->db->order_by('id', 'desc');
        $this->db->where('id',$doctor_id);
		$result = $this->db->get('doctor')->row_array();
		echo json_encode($result);	
	}
	
		/**
	 * get therapy fee by category
	 */
 
	public function get_therapy_by_category(){ 
		$category =$this->input->get('category'); 
        $branch_id=$this->input->get('branch_id');		
		$this->db->where('category', $category);
		$this->db->where('branch_id', $branch_id);
		$this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
   	    $result = $this->db->get('therapy')->result_array();
		echo json_encode($result);	
	}
	
	public function get_detail_by_pincode(){
	    $pinCode =$this->input->get('pinCode');
	    $this->db->select('area.*, tehsil.name as tehsil_name,districts.id as district_id,districts.name as districts_name,states.id as state_id,states.name as state_name');
	    $this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->where('area.pincode', $pinCode);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('area')->result_array();		  
		//$pinCodeArr = file_get_contents("http://postalpincode.in/api/pincode/$pinCode");
		//$State=$decoded_json->PostOffice[0]->State;
		//$circle=$decoded_json->PostOffice[0]->Circle;
		 if(!empty($pinCodeArr)){
		   $finalArray=array();
		   $finalArray['area']=$pinCodeArr;
		   $districtsArry=$this->get_districts_by_state_id($pinCodeArr[0]['state_id']);
		   $tehsilArry=$this->get_tehsil_by_district_id($pinCodeArr[0]['district_id']);
		   $finalArray['districts']=$districtsArry;
		   $finalArray['tehsil']=$tehsilArry;
		   echo json_encode($finalArray);	
		 }else{
		  return false;
		 }
    }
	
	public function get_districts_by_state_id($state_id){
	    $this->db->select('districts.*');
	 	$this->db->where('state_id', $state_id);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('districts')->result_array();		
		return $pinCodeArr;			 
    }
	
	public function get_tehsil_by_district_id($district_id){
	    $this->db->select('tehsil.*');
	 	$this->db->where('district_id', $district_id);
		$this->db->order_by('id', 'asc');
   	    $pinCodeArr = $this->db->get('tehsil')->result_array();			
		return $pinCodeArr;			 
    }
	
	
	public function get_state_by_country(){
	    $country_id =$this->input->get('country_id'); 
	    $this->db->select('states.*');
	 	$this->db->where('country_id', $country_id);
		$this->db->order_by('id', 'asc');
   	    $stateArr = $this->db->get('states')->result_array();	
        //echo $this->db->last_query();		
		echo json_encode($stateArr);			 
    }
	public function get_districts_by_state(){
		$state_id =$this->input->get('state_id'); 
	    $this->db->select('districts.*');
	 	$this->db->where('state_id', $state_id);
		$this->db->order_by('id', 'asc');
   	    $distArr = $this->db->get('districts')->result_array();		
		//echo $this->db->last_query();
		echo json_encode($distArr);			 
    }
	
	public function get_tehsil_by_district(){
		$city_id =$this->input->get('city_id'); 
	    $this->db->select('tehsil.*');
	 	$this->db->where('district_id', $city_id);
		$this->db->order_by('id', 'asc');
   	    $tehsilArr = $this->db->get('tehsil')->result_array();		
		//echo $this->db->last_query();
		echo json_encode($tehsilArr);			 
    }

	public function get_area_by_tehsil(){
		$tehsil_id =$this->input->get('tehsil_id'); 
	    $this->db->select('area.*');
	 	$this->db->where('tehsil_id', $tehsil_id);
		$this->db->order_by('id', 'asc');
   	    $areaArr = $this->db->get('area')->result_array();		
		//echo $this->db->last_query();
		echo json_encode($areaArr);			 
    }
	
	public function delete_room_image(){
	  $room_id =$this->input->get('room_id'); 
	  $image_path =$this->input->get('image_path'); 
	  $roomData=$this->Room_model->get_room($room_id);
	  $roomImages=unserialize($roomData['room_images']);
	  if (($key = array_search($image_path, $roomImages)) !== false) {
        unset($roomImages[$key]);
      }
	  $params=array('room_images'=> serialize($roomImages));
	  $result=$this->Room_model->update_room($room_id,$params);
	  if($result){
		echo true;
	   }else{
	    return false;
	   }		  
	}
	
	public function get_expense_subcategory(){
	 $expenseCategory =$this->input->get('expense_category');    	
		$this->db->where('parent_category',$expenseCategory);
		$this->db->order_by('id', 'ASC');
		$result = $this->db->get('expense_category')->result_array();		
		echo json_encode($result);		
		
	}
	
	    /**
	 * get branch doctor
	 */
 
	public function search_patient_uhid(){ 
		$uhid =$this->input->get('uhid');    	
		$this->db->where('uhid',$uhid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('registration')->result_array();	
        //echo $this->db->last_query();		
		echo json_encode($result);	
	}
	
		    /**
	 * check barcode by available or not
	 */
 
	public function get_medicine_barcode(){ 
		$branch_id =$this->input->get('branch_id');
        $product_id =$this->input->get('product_id');
        $barcode =$this->input->get('barcode');    	
		$this->db->where('branch_id',$branch_id);
		$this->db->where('product_id',$product_id);
		$this->db->where('barcode',$barcode);
		$this->db->where('status','active');		
		$result = $this->db->from('medicine_barcode_detail')->count_all_results();	
        //echo $this->db->last_query();		
		echo json_encode($result);	
	}
	
	    /**
	 * get branch doctor
	 */
 
	public function get_medicine_byid(){ 
		$medicine_id =$this->input->get('medicine_id');    	
		$this->db->where('id',$medicine_id);
		$result = $this->db->get('medicine')->row_array();		
		echo json_encode($result);	
	}
	
	    /**
	 * get branch category medicine
	 */
 
	public function get_category_medicine(){ 
		$branchid =$this->input->get('branch_id');
        $medicineCategory =$this->input->get('medicine_category');    	
		$this->db->where('branch_id',$branchid);
		$this->db->where('category',$medicineCategory);
		$this->db->where('quantity >', 0);
        $this->db->where('remaining_quantity >', 0);	
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('medicine')->result_array();	
		echo json_encode($result);	
	}
	
	function check_customer_order_exist(){
	    $branchId=$this->session->userdata('login_branch');
		$contact_number =$this->input->get('contact_number'); 
		$this->db->order_by('id', 'desc');
        $this->db->where('contact_no',$contact_number);
		$this->db->where('branch_id',$branchId);
		$result = $this->db->from('orders')->count_all_results();
        //echo $this->db->last_query();		
		echo json_encode($result);		
		
	}
	
	    /**
	 * get branch doctor
	 */
 
	public function get_branch_package(){ 
		$branchid =$this->input->get('branch_id');    	
		$this->db->where('branch_id',$branchid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('package')->result_array();	
        //echo $this->db->last_query();			
		echo json_encode($result);	
	}
	
	/**
     * Details package
	 * @param $id - primary key to get record
	 *
     */
	function get_package_details(){
        $packageid =$this->input->get('package_id');    	
		$this->db->where('id',$packageid);
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('package')->row_array();	
        //echo $this->db->last_query();			
		echo json_encode($result);
	}
	
		public function get_medicine_quantity_byid(){ 
		$medicine_id =$this->input->get('medicine_id');    	
		$this->db->select('remaining_quantity');
		$this->db->where('id',$medicine_id);
		$result = $this->db->get('medicine')->row_array();		
		echo json_encode($result);	
	}
	
		/**
	 * get service therapy  by category
	 */
 
	public function get_service_by_category(){ 
		$category =$this->input->get('category'); 
        $branch_id=$this->input->get('branch_id');		
		$this->db->where('category', $category);
		$this->db->where('branch_id', $branch_id);
		$this->db->where('is_active', 'Y');
		$this->db->where('is_product_mapped', 'Y');
		$this->db->order_by('id', 'desc');
   	    $result = $this->db->get('services')->result_array();
		//echo $this->db->last_query();
		echo json_encode($result);	
	}
	
	public function get_patient_member_name(){ 
		$contactNumber =$this->input->get('contact_number'); 
        $patientName=$this->input->get('patient_name');	
		 $this->db->select('id');
        $this->db->where('contact_number', $contactNumber);
		$this->db->where('patient', $patientName);
		$this->db->order_by('id', 'desc');
   	    $result = $this->db->get('registration')->row_array();
		//echo $this->db->last_query();
		echo json_encode($result);	
		
	}
	public function add_therapy_to_planner(){ 
		$day =$this->input->post('day'); 
		$patient_id=$this->input->post('patient_id');
		$uhid=$this->input->post('patient_uhid');
        $therapist_id=$this->input->post('therapist_id');
		$doctor_id=$this->input->post('doctor_id');
		$subscribed_date=$this->input->post('subscribed_date');
	    $therapy_ids=$this->input->post('therapy_ids');
	    if($subscribed_date==''){
	       $subscribed_date=NULL; 
	    }
		foreach($therapy_ids as $key=>$therapyId){
		 if($therapyId>0){
		   $result = $this->db->get_where('patient_therapy_planner',array('patient_id'=>$patient_id,'uhid'=>$uhid,'therapy_id'=>$therapyId,'status'=>'pending','therapy_date'=>$subscribed_date))->row_array();
		   if(empty($result)){
			$tharapyData = $this->Therapy_model->get_therapy($therapyId);   
			$plannerParams=array(
							 'patient_id'=>$patient_id,
							 'uhid'=>$uhid,
							 'therapist_id'=> $therapist_id,
							 'doctor_id' => $doctor_id,
							 'day_number'=> $day,
							 'therapy_date' => $subscribed_date,
							 'therapy_id' => $therapyId,
							 'therapy_name' => $tharapyData['medicine_name'],
							 'therapy_number' => $key,
							);  
					 echo $plavverStatus=$this->Therapy_model->add_therapy_to_planner($plannerParams);
		   }
		  }
		}
		
	}
	
	public function add_clinic_pharmacist_medicine(){
		$medicine_id =$this->input->get('medicine_id');
		$doctor_id =$this->input->get('doctor_id');
		$this->db->select('id,product_id,name,price');
		$this->db->where('id',$medicine_id);
		$result = $this->db->get('medicine')->row_array();
		if($result){
		$data['medicine']=$result;	
		$result2 = $this->db->select('id,name')->from('doctor')->where('id', $doctor_id)->get()->row_array();
		$data['doctor']=$result2;
        echo json_encode($data);
		}
	}
	
	public function get_panel_patient_payment_details(){
	    $patient_id =$this->input->get('patient_id');
		$uhid =$this->input->get('uhid');
	    $result = $this->Patient_model->get_panel_patient_paymeny_details($patient_id,$uhid);
	    echo json_encode($result);
	}
	
	public function get_therapy_by_planner(){ 
        $patient_id=$this->input->get('patient_id');		
		$this->db->where('patient_id', $patient_id);
		$this->db->order_by('id', 'desc');
   	    $result = $this->db->get('therapy_prescription_detail')->result_array();
		

		$patientTherapy = $this->db->select('COUNT(therapy_id) as totalTherapy, therapy_name, therapy_id')
			->where(['patient_id'=> $patient_id,'patient_type' => $result[0]['patient_type']??'ipd'])
			->group_by('therapy_id')->get('patient_therapy')->result_array();  

		$patientTherapyTemp = [];
		if($patientTherapy){
			foreach($patientTherapy as $value ){
				$patientTherapyTemp[$value['therapy_id']] = $value;
			}
		}

		if($result){
			foreach($result as $key => $value){
				if( isset($patientTherapyTemp[$value['therapy_id']]['therapy_id']) && 
					$value['therapy_id'] == $patientTherapyTemp[$value['therapy_id']]['therapy_id'] ){
					$result[$key]['qty'] = $result[$key]['qty'] - $patientTherapyTemp[$value['therapy_id']]['totalTherapy'];
				}
			}
		}
   	 	echo json_encode($result);	
	}
	/**
	 * get tpa therapy by category
	 */

	public function get_tpa_therapy_by_category() {
		$category = $this->input->get('category');

		$this->db->select('tpa_therapy.*, therapy.medicine_name'); // Include therapy name
		$this->db->from('tpa_therapy');
		$this->db->join('therapy', 'therapy.id = tpa_therapy.therapy_id', 'left');
		$this->db->where('tpa_therapy.category', $category);
		$this->db->where('tpa_therapy.status', 'active');
		$this->db->order_by('tpa_therapy.id', 'desc');

		$result = $this->db->get()->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo json_encode(['error' => 'Database error! Code [' . $db_error['code'] . ']: ' . $db_error['message']]);
			exit;
		}

		echo json_encode($result);
	}
	public function get_tpa_panel_patient_payment_details()
    {

                $patient_id =$this->input->post('patient_id');
               $uhid =$this->input->post('uhid');
               // Validate inputs
               if (empty($patient_id) || empty($uhid)) {
                       echo json_encode([
                               'status' => 'error',
                               'message' => 'Missing patient_id or uhid'
                       ]);
                       return;
               }

               // Query model
               $result = $this->Patient_model->get_tpa_panel_patient_paymeny_details($patient_id, $uhid);

               if (!$result) {
                       // No discharge/payment record found
                       echo json_encode([
                               'status' => 'not_discharged',
                               'message' => 'Patient is not discharged yet'
                       ]);
                       return;
               }

               // Record found
               echo json_encode([
                       'status' => 'ok',
                       'data'   => $result
               ]);
    }
	public function delete_attendant_tpa_extra_therapy() {
		$id = $this->input->post('id');
		if (!empty($id)) {
			$this->db->where('id', $id)->update('patient_attendant_services', ['status' => 'softdelete']);
			echo json_encode(['status' => 'success', 'message' => 'Service marked as deleted.']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid Service ID']);
		}
	}
	
}



//End of Branch controller