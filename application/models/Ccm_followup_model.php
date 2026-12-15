<?php
/**
 * Author: Harjinder SIngh
 * Desc:CCM Followup Model
 */
class Ccm_followup_model extends CI_Model
{
	protected $ccm_followup = 'ccm_followup';

    function __construct(){
        parent::__construct();
    }


    function get_ccm_followup_list($request)
    {
      // echo "<PRE>"; print_r($request);die;
      $loginUserID = $this->session->userdata('id');
      $UserGroupID = $this->session->userdata('group_id');
		$limit = 50;
		$start = 0;
		$start_date    = $_POST['start_date'] ?? null;
		$end_date 	   = $_POST['end_date'] ?? null;
			// echo "start: ".$start_date." End: ".$end_date; die;

        $this->db->select('ccm_followup.*,doctor.name as get_doctor_name');
        $this->db->join('doctor', 'doctor.emp_id=ccm_followup.doctor_id', 'LEFT');
			if($UserGroupID == 3) {
				$this->db->where('ccm_followup.doctor_id =', $loginUserID);
			}
			if($start_date && $end_date) {
				$this->db->where('ccm_followup.created_at >=', $start_date);
				$this->db->where('ccm_followup.created_at <=', $end_date);
			} else {
				$this->db->limit($limit, $start);
			}
      $this->db->where('ccm_followup.status','active');
      $this->db->order_by('id', 'desc');
      $result = $this->db->get('ccm_followup')->result_array();
      // echo $this->db->last_query();
      $db_error = $this->db->error();
      if (!empty($db_error['code'])) {
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      return $result;
    }

    function get_ccm_followup_datatable( $request, $columns){
			$requestData = $request;
     
      $loginUserID = $this->session->userdata('id');
      $UserGroupID = $this->session->userdata('group_id');
			$this->db->select('ccm_followup.*, doctor.name as get_doctor_name');
		  $this->db->join('doctor', 'doctor.emp_id=ccm_followup.doctor_id', 'LEFT');	
			//$listLimit=date('Y-m-d', strtotime('-1 month'));
		 	if($UserGroupID == 3) {
				$this->db->where('ccm_followup.doctor_id =', $loginUserID);
			}
			$this->db->where('ccm_followup.status','active');		
			

			$date_range         		= $request['columns'][1]['search']['value'];
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$ccm_followup_results = $this->db->where('ccm_followup.created_at >=', $startDate)->where('ccm_followup.created_at <=', $endDate);
                }
      }
      $search_value = $request['search']['value'];
      if (!empty($search_value)) {
          $this->db->group_start(); // Start group of OR conditions
              $this->db->like('ccm_followup.emp_id', $search_value);
              $this->db->or_like('ccm_followup.patient_name', $search_value);
              $this->db->or_like('ccm_followup.contact_no', $search_value);
              $this->db->or_like('ccm_followup.delivered_date', $search_value);
              $this->db->or_like('ccm_followup.scheme_name', $search_value);
              $this->db->or_like('ccm_followup.order_status', $search_value);
              $this->db->or_like('ccm_followup.cod_amount', $search_value);
          $this->db->group_end(); // End group of OR conditions
      }
			$totalRecordQuery 	= clone $this->db;

			$totalRecord 		= $totalRecordQuery->get('ccm_followup')->num_rows();

			$ccm_followup_results = $this->db->order_by($columns[$request['order'][0]['column']], $request['order'][0]['dir'])
				->limit($request['length'], $request['start'])
				->get('ccm_followup')
				->result_array();

			$db_error = $this->db->error();
			
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}

			return [
				'result' => $ccm_followup_results,
				'totalRecord' => $totalRecord
			];


			

	}
    function get_pending_ccm_followup_list() {
      $this->db->select('pending_ccm_followup.*');
      $this->db->where('status','active');
      $this->db->limit(10);
      $this->db->order_by('id', 'desc');
      $result = $this->db->get('pending_ccm_followup')->result_array();
      // echo $this->db->last_query();
      $db_error = $this->db->error();
      if (!empty($db_error['code'])) {
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      return $result;
    }
    
    function get_pending_ccm_followup_datatable( $request, $columns){
			$requestData = $request;
     
      $loginUserID = $this->session->userdata('id');
      $UserGroupID = $this->session->userdata('group_id');
			$this->db->select('pending_ccm_followup.*');
			//$listLimit=date('Y-m-d', strtotime('-1 month'));
		 	$this->db->where('status','active');
      
      
      $search_value = $request['search']['value'];
      if (!empty($search_value)) {
          $this->db->group_start(); // Start group of OR conditions
              $this->db->like('emp_id', $search_value);
              $this->db->or_like('patient_name', $search_value);
              $this->db->or_like('contact_no', $search_value);
              $this->db->or_like('delivered_date', $search_value);
              $this->db->or_like('scheme_name', $search_value);
              $this->db->or_like('order_status', $search_value);
              $this->db->or_like('cod_amount', $search_value);
          $this->db->group_end(); // End group of OR conditions
      }
      $totalRecordQuery 	= clone $this->db;
      $totalRecord 		= $totalRecordQuery->get('pending_ccm_followup')->num_rows();
      $ccm_pending_followup_results = $this->db->order_by($columns[$request['order'][0]['column']], $request['order'][0]['dir'])
				->limit($request['length'], $request['start'])
				->get('pending_ccm_followup')
				->result_array();
        
      $db_error = $this->db->error();
			
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}

			return [
				'result' => $ccm_pending_followup_results,
				'totalRecord' => $totalRecord
			];
      
	}


    function get_ccm_followup_by_id($id) {
      $result = $this->db->get_where('ccm_followup',array('id'=>$id))->row_array();
      $db_error = $this->db->error();
      if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      return $result;
    }


		function get_pending_ccm_followup_by_id($id) {
			$result = $this->db->get_where('pending_ccm_followup',array('id'=>$id))->row_array();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}


    /** function to update CCM Followup
     *@param $id - primary key to update record,$params - data set to add record
     *
     */
    function update_ccm_followup_by_id($id, $params)
    {
      $this->db->where('id', $id);
      $status = $this->db->update('ccm_followup', $params);
      $db_error = $this->db->error();
      if (!empty($db_error['code'])) {
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
      }
      return $status;
    }


    function import_ccm_followup($inserdata) {
      if(!empty($inserdata)){
       $branchId=$this->session->userdata('login_branch');

       $this->db->where('emp_id',$inserdata['emp_id']);
       $this->db->where('status', 'active');

       $getResult = $this->db->get('doctor')->row_array();
       // echo $this->db->last_query()."<br>";
        if($getResult){
           $inserdata['doctor_id']=$getResult['id'];
           // $inserdata['shift_month']=date('m-Y');
           $this->db->insert('ccm_followup',$inserdata);
           $ccm_followup_id = $this->db->insert_id();
           // echo $this->db->last_query();
           $db_error = $this->db->error();
            if(!empty($db_error['code'])){
              echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
              exit;
             }
           return $ccm_followup_id;

        } else {
          $inserdata['doctor_id']=null;
          // $inserdata['emp_id']=null;
          // $inserdata['shift_month']=date('m-Y');
          $this->db->insert('pending_ccm_followup',$inserdata);
          $ccm_followup_id = $this->db->insert_id();
          // echo $this->db->last_query();
          $db_error = $this->db->error();
           if(!empty($db_error['code'])){
             echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
             exit;
            }
        }
      }
    }


    function get_ccm_followup_report($request) {
      $loginUserID = $this->session->userdata('id');
  		$UserGroupID = $this->session->userdata('group_id');
  		$this->db->select('ccm_followup.*,doctor.name as get_doctor_name');
  		$this->db->join('doctor', 'doctor.id=ccm_followup.doctor_id', 'LEFT');

      $start_date    = $request['start_date'] ?? null;
      $end_date 	   = $request['end_date'] ?? null;
      $today         = $request['report_date'] ?? null;
      // $report_status 	   = $request['report_status'] ?? null;

      if($today=='today'){
  			 $this->db->where('ccm_followup.created_at >=', date('Y-m-d')." 00:00:00");
  			 $this->db->where('ccm_followup.created_at <=', date('Y-m-d')." 23:59:59");
  		}elseif($today=='yesterday'){
  			 $this->db->where('ccm_followup.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
  			 $this->db->where('ccm_followup.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
  		}

  		if ($start_date && $end_date) {
  			$this->db->where('ccm_followup.created_at >=', $start_date);
  			$this->db->where('ccm_followup.created_at <=', $end_date);
  		} else {
  			$this->db->where('ccm_followup.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
  		}
      $this->db->where('ccm_followup.status','active');
      $this->db->order_by('id', 'desc');
  		$result = $this->db->get('ccm_followup')->result_array();
  		// echo $this->db->last_query();
  		$db_error = $this->db->error();
  		if (!empty($db_error['code'])) {
  			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
  			exit;
  		}
  		return $result;
    }


		function get_pending_ccm_followup_report($request) {
			$loginUserID = $this->session->userdata('id');
			$UserGroupID = $this->session->userdata('group_id');
			$this->db->select('pending_ccm_followup.*');

			$start_date    = $request['start_date'] ?? null;
			$end_date 	   = $request['end_date'] ?? null;
			$today         = $request['report_date'] ?? null;
			// $report_status 	   = $request['report_status'] ?? null;

			if($today=='today'){
				 $this->db->where('pending_ccm_followup.created_at >=', date('Y-m-d')." 00:00:00");
				 $this->db->where('pending_ccm_followup.created_at <=', date('Y-m-d')." 23:59:59");
			}elseif($today=='yesterday'){
				 $this->db->where('pending_ccm_followup.created_at >=', date('Y-m-d', strtotime("yesterday"))." 00:00:00");
				 $this->db->where('pending_ccm_followup.created_at <=', date('Y-m-d', strtotime("yesterday"))." 23:59:59");
			}

			if ($start_date && $end_date) {
				$this->db->where('pending_ccm_followup.created_at >=', $start_date);
				$this->db->where('pending_ccm_followup.created_at <=', $end_date);
			} else {
				$this->db->where('pending_ccm_followup.created_at BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()');
			}
            $this->db->where('pending_ccm_followup.status','active');
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('pending_ccm_followup')->result_array();
			// echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}

}
