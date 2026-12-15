<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Appointment Controller
 *
 */
class Appointment extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
        $this->load->model('Logs_model');
        $this->load->model('Branch_model');

        $this->load->model('Followup_model');
        $this->load->model('Patient_model');
        $this->load->model('Appointment_model');
        $this->load->model('Patient_followup_logs_model');

		if(!$this->session->userdata('validated')){
			redirect('team/login/index');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function index(){
       // $data['appointment'] = $this->Followup_model->get_opd_follow_up();
       	$data['branchs'] 	 = $this->Branch_model->get_all_branch();

        $data['_view'] = 'team/appointment/index';
        $this->load->view('layouts/team/body',$data);
    }
    
    function opd_follow_up_datatable(){
		$columns = [
						0 => "empty_cell",
						1 => "check_id",
						2 => "id",
						3 => "uhid",
						4 => "patient",
						5 => "doctor",
						6 => "branch",
						7 => "app_date",
						8 => "gender",
						9 => "age",
						10 => "contact",
						11 => "city",
						12 => "state",
						13 => "created_at"
					];
		$appointments 	=  $this->Followup_model->get_opd_follow_datatable($_REQUEST, $columns);
		$requestData 	=  $_REQUEST;
		$data			=  array();
		$i 				=  $requestData['start'];
		
		if( $appointments['result'] ){

            foreach ($appointments['result'] as $key => $value) {
				$i++;
				$app_date 						=  date("d-m-Y", strtotime($value['date_app']));
				$nestedData['empty_cell']       =   '';
                $nestedData['check_id']         =  '<input type="checkbox" name="patient_status_change" value="'.$value['uhid'].'" />';
                $nestedData['id']               =   $i;
                $nestedData['uhid']             =   $value['uhid']?$value['uhid']:'';
                $nestedData['patient']    		=   $value['patient_name']?$value['patient_name']:'';
                $nestedData['doctor']           =   $value['doctor_name']?$value['doctor_name']:'';
                $nestedData['branch']        	=   $value['branch_name']?$value['branch_name']:'';
                $nestedData['app_date']     	=   $app_date?$app_date:'';
                $nestedData['gender']      		=   $value['gender']?$value['gender']:'';
                $nestedData['age']         		=   $value['age']?$value['age']:'';
                $nestedData['contact']      	=   $value['contact_number']?"XXXXX".substr($value['contact_number'], 5, 12):'';
                $nestedData['city']      		=   $value['city']?$value['city']:'';
                $nestedData['state']      		=   $value['state']?$value['state']:'';
                $nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $appointments['totalRecord'],
            "recordsFiltered" => $appointments['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
		
	}

	/**
     * Details appointment
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['appointment'] = $this->Folowup_model->get_appointment($id);
		$data['id'] = $id;
        $data['_view'] = 'taem/appointment/details';
        $this->load->view('layouts/taem/body',$data);
	}



	/**
     * Search appointment follow up
	 * @param $start - Starting of appointment table's index to get query
     */
	function search(){
		if($this->input->post()){
		  $from_date =$this->input->post('from_date');
		  $to_date =$this->input->post('to_date');

		$this->db->select('appointment.*,register.patient,register.gender,register.age,register.contact_number,register.city,register.state');
        $this->db->join('registration register', 'register.id=appointment.patient_id', 'left');
        $this->db->where('appointment.date_app <',date('Y-m-d'));
		if(!empty($branch_id))
        $this->db->where('appointment.branch_id', $this->input->post('branch_id'));
	    if(!empty($from_date)){
		 $this->db->where('appointment.date_app >=', $from_date);
		}
		if(!empty($to_date)){
		 $this->db->where('appointment.date_app <=', $to_date);
		}
	    $this->db->order_by('appointment.date_app', 'desc');


        $data['appointment'] = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();  die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['_view'] = 'team/appointment/index';
        $this->load->view('layouts/team/body',$data);
		}
	}

	function lead_assign_to_agent(){
		if($this->input->post()){
		  $next_followup_date =$this->input->post('next_followup_date');
		  $patient_type =$this->input->post('patient_type');
		  $agent_id =$this->input->post('agent_id');
		  $patient_uhid =$this->input->post('sel_patient_uhid');
		  $reason =$this->input->post('reason');

          $patientUhidArr=explode(',',$patient_uhid);
		  foreach($patientUhidArr as $uhidArr){
				$param=array(
				'uhid'=>$uhidArr,
				'assign_user_id'=>$agent_id,
				'patient_type' =>$patient_type,
				'status' =>'assigned',
				);
				$followupID=$this->Followup_model->assign_follow_up_leads($param);
			if($followupID){
				$leadParam=array(
				'followup_id'=>$followupID,
				'uhid'=>$uhidArr,
				'followup_date'=>$next_followup_date,
				'status' =>'open',
				);
				
				if(!empty($reason)){
			        $reason = $reason;
			        $status = 'reassigned';
			    }else{
			        $reason = '';
			        $status = 'assigned';

			    }
				$leadparam = [
				        'patient_followup_id'=>$followupID,
				        'uhid'=>$uhidArr,
				        'assign_date'=>$next_followup_date,
				        'remark'=>$reason,
				        'added_by'=> $this->session->userdata('id'),
				        'assign_to'=>$agent_id,
				        'status'=>$status,
				    ];
					$this->Followup_model->add_agent_lead($leadParam);
				    $this->Patient_followup_logs_model->add_followup_log($leadparam);

			}
		  }
		 $this->session->set_flashdata('success', 'Lead Assign to Agent successfully');
          redirect('team/appointment/index');

		}

	}

  /**
   * Details appointment
 * @param $id - primary key to get record
 *
   */
function search_details($id){
      $data['appointment'] = $this->Appointment_model->get_appointment($id);
      // print_r($data); die;
      $data['id'] = $id;
      $data['_view'] = 'team/appointment/details';
      $this->load->view('layouts/team/body',$data);
}

}
//End of Appointment Follo Up controller
