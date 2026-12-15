<?php

/**
 * Author: Amirul Momenin
 * Desc:Discount Approval Model
 */
class Discount_approval_model extends CI_Model
{
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_discount_approval($id){
        $result = $this->db->get_where('patient_discount',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all patient discount
	 *
     */
    function get_all_discount_approval(){
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_discount')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit patient discount
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_discount_approval(){
		 $branch_id=$this->session->userdata('login_branch');
		 $listLimit=date('Y-m-d', strtotime('-1 month'));
		 $this->db->select('patient_discount.*,registration.uhid ,registration.patient, registration.address,registration.state,registration.contact_number');
		 $this->db->join('patient', 'patient.id=patient_discount.patient_id', 'left');
		 $this->db->join('registration', 'registration.id=patient.patient_id', 'left');
		 $this->db->where('patient_discount.branch_id',$branch_id);
		 $this->db->where('patient_discount.created_at >',$listLimit.' 23:23:59');
		$this->db->order_by('patient_discount.id', 'desc');
        $result = $this->db->get('patient_discount')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count patient discount rows
	 *
     */
	function get_count_discount_approval(){
       $result = $this->db->from("patient_discount")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
    /** function to update patient discount
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_discount_approval($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('patient_discount',$params);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_service_discount($patient_id){
		$this->db->select('id,discount_type,discount_percentage,discount_fixed,discount_remark,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id',NULL);
		$this->db->where('discount_type','service');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
		//$this->db->get_where('patient_discount',array('patient_id'=>$patient_id))->row_array();
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_product_discount($patient_id){
		$this->db->select('discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id',NULL);
		$this->db->where('discount_type','product');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_product_discount($patient_id){
		$this->db->select('discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id',NULL);
		$this->db->where('discount_type','product');
		$this->db->where('patient_type','opd');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
		//$this->db->get_where('patient_discount',array('patient_id'=>$patient_id))->row_array();
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_opd_patient_product_service_discount($patient_id){
		$this->db->select('discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id',NULL);
		$this->db->where('discount_type','service');
		$this->db->where('patient_type','opd');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
		//$this->db->get_where('patient_discount',array('patient_id'=>$patient_id))->row_array();
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }	

	
	    /** function to update patient discount
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function product_discount_update($patient_id,$params){
        $this->db->where('patient_id',$patient_id);
		$this->db->where('discount_type', 'product');
		$this->db->where('invoice_id', NULL);
        $status = $this->db->update('patient_discount',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
		    /** function to update patient discount
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function service_discount_update($patient_id,$params){
        $this->db->where('patient_id',$patient_id);
		$this->db->where('discount_type', 'service');
		$this->db->where('status', 'approved');
		$this->db->where('invoice_id', NULL);
        $status = $this->db->update('patient_discount',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
			    /** function to update patient discount
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function opd_service_discount_update($patient_id,$params){
        $this->db->where('patient_id',$patient_id);
		$this->db->where('discount_type', 'service');
		$this->db->where('patient_type', 'opd');
		$this->db->where('status', 'approved');
		$this->db->where('invoice_id', NULL);
        $status = $this->db->update('patient_discount',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
	function get_opd_discount_approval_patient($patient_id){
		$this->db->select('registration.uhid ,registration.patient, registration.address,registration.state,registration.contact_number');
		$this->db->join('appointment', 'appointment.id=patient_discount.patient_id', 'left');
		$this->db->join('registration', 'registration.id=appointment.patient_id', 'left');
		$this->db->where('patient_discount.patient_id',$patient_id);
	    $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
		/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_invoice_service_discount($invoice_id){
		$this->db->select('total_amount,discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('invoice_id',$invoice_id);
		$this->db->where('discount_type','service');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
		//$this->db->get_where('patient_discount',array('patient_id'=>$patient_id))->row_array();
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
			/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_invoice_product_discount($invoice_id){
		$this->db->select('total_amount,discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('invoice_id',$invoice_id);
		$this->db->where('discount_type','product');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
		//$this->db->get_where('patient_discount',array('patient_id'=>$patient_id))->row_array();
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		/** Get patient unapproved discount by patient id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_pending_discount($patient_id,$discountType,$patientType){
		$this->db->select('discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('discount_type',$discountType);
		$this->db->where('patient_type',$patientType);
		$this->db->where('invoice_id', NULL);
		$this->db->where('status','pending');
		$this->db->order_by('id', 'desc');
	    $result = $this->db->get('patient_discount')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
				    /** function to update patient discount
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function patient_pending_discount_update($patient_id,$discountType,$patientType,$params){
        $this->db->where('patient_id',$patient_id);
	    $this->db->where('discount_type',$discountType);
		$this->db->where('patient_type',$patientType);
		$this->db->where('invoice_id', NULL);
		$status = $this->db->update('patient_discount',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
		/** Get patient approved discount by patient id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_service_approved_all_discount($patient_id,$type){
		$this->db->select('id,discount_type,total_amount,discount_percentage,discount_fixed,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id >',0);
		$this->db->where('discount_type','service');
		$this->db->where('patient_type',$type);
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
	    $result = $this->db->get('patient_discount')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
			/** Get patient approved discount by patient id
	 *@param $id - primary key to get record
	 *
     */
    function get_patient_product_approved_all_discount($patient_id,$type){
		$this->db->select('id,discount_type,total_amount,discount_percentage,discount_fixed,status');
		$this->db->where('patient_id',$patient_id);
		$this->db->where('invoice_id >',0);
		$this->db->where('discount_type','product');
		$this->db->where('patient_type',$type);
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
	    $result = $this->db->get('patient_discount')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    		/** Get limit order discount approval
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_discount_approval_order(){
		$branch_id=$this->session->userdata('login_branch');
		$this->db->select('*');
		$this->db->where('branch_id',$branch_id);
		$this->db->where('order_type !=','retail');
		$this->db->where('discount >',0);
		$this->db->where('status',0);
		$this->db->where('delivery_status','pending');
		$this->db->where('discount_approved_by',NULL);
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('orders')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 /** function to update order discount
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_order_discount_approval($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('orders',$params);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function discountApprovalListing($session, $request) {

		$this->db->select("
			discount_approval.*,
			branch.name as branchName,
			pharma.name as pharmacist,
			permission.name as permission_to,
			final_permission.name as final_permission_to,
			mobile_no,
			discount_approval.created_at
		")
		->from('discount_approval')
		->join('branch', 'branch.id = discount_approval.branch_id', 'LEFT')
		->join('users as pharma', 'pharma.id = discount_approval.pharma_id', 'LEFT')
		->join('users as permission', 'permission.id = discount_approval.permission_to', 'LEFT')
		->join('doctor as final_permission', 'final_permission.id = discount_approval.final_permission_to', 'LEFT');

		// if(getBranch() > 0) {
		// 	$this->db->where('discount_approval.branch_id', getBranch());
		// }
		
		$search_text = trim($_GET['search_text']);
		if(!empty($search_text)) {
			$this->db->group_start();
			$this->db->like('pharma.name', $search_text);
			$this->db->or_like('permission.name', $search_text);
			$this->db->or_like('branch.name', $search_text);
			$this->db->or_like('discount_approval.email_to', $search_text);
			$this->db->group_end();
		}
	}

	function discountApprovalCountRecord($session, $request){
		$this->discountApprovalListing($session, $request);
		return $this->db->count_all_results();
	}

	function dAListing($session, $request){
		$this->discountApprovalListing($session, $request);
		$result = $this->db->group_by('discount_approval.pharma_id')->order_by('discount_approval.created_at', 'desc')
		->limit($request['length'], $request['start'])->get()->result();
		return $result;


	}

	public function checkPharmaAdded($param, $updatedId = '')
	{
		$query = $this->db->where('branch_id', $param['branch_id'])
			->where('pharma_id', $param['pharma_id']);

		// Edit: exclude the current record
		if (!empty($updatedId)) {
			$query->where('id !=', $updatedId);
		}

		return $query->count_all_results('discount_approval') === 0;
	}

	public function getMoreDiscountPermission()
	{
		$result = $this->db->select('
				discount_approval.*,
				pharma.name,
				manager.group_id AS group_to
			')
			->join('users pharma', 'pharma.id = discount_approval.pharma_id', 'left')
			->join('users manager', 'manager.id = discount_approval.permission_to', 'left')
			->where('discount_approval.pharma_id', _allSession('id'))
			->get('discount_approval')
			->result();

		dbError();

		return $result;
	}

	/* function getExpireDiscoutRequest(){
		$this->db->select('pd.*, u.name as pharmaName, branch.name as branchName, appointmentReg.patient as aName, appointmentReg.uhid as aUhid, PatientReg.patient as pName, PatientReg.uhid as pUhid');
		$this->db->from('patient_discount pd');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');
		$this->db->join('branch', 'branch.id = pd.branch_id', 'left');
		$this->db->join('appointment', 'appointment.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient', 'patient.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('registration as appointmentReg', 'appointmentReg.uhid = appointment.uhid', 'left');
		$this->db->join('registration as PatientReg', 'PatientReg.uhid = patient.uhid', 'left');
		$this->db->where('pd.expired_permisson <', date('Y-m-d H:i:s'));
		$this->db->where([
			'pd.invoice_id'        => null,
			'pd.approved_by'       => null,
			'pd.approved_group_id' => null
		]);
		$this->db->where('pd.expired_permisson IS NOT NULL', null, false);
		$result = $this->db->get()->result_array();
		dbError();
		return $result;
	} 
		
	function getExpireDiscoutRequestById($id){
		$this->db->select('pd.*, u.name as pharmaName, branch.name as branchName, appointmentReg.patient as aName, appointmentReg.uhid as aUhid, PatientReg.patient as pName, PatientReg.uhid as pUhid');
		$this->db->from('patient_discount pd');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');
		$this->db->join('appointment', 'appointment.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient', 'patient.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('registration as appointmentReg', 'appointmentReg.uhid = appointment.uhid', 'left');
		$this->db->join('registration as PatientReg', 'PatientReg.uhid = patient.uhid', 'left');
		$this->db->join('branch', 'branch.id = pd.branch_id', 'left');
		$this->db->where('pd.expired_permisson <', date('Y-m-d H:i:s'));
		$this->db->where([
			'pd.invoice_id'        => null,
			'pd.approved_by'       => null,
			'pd.approved_group_id' => null
		]);
		$this->db->where('pd.expired_permisson IS NOT NULL', null, false);
		$this->db->where('pd.id', $id);

		$result = $this->db->get()->row_array();
		dbError();
		return $result;
	}*/

	/* public function getDiscountRequest($id, $head_office = false, $start = 0, $length = 10, $search_text = '', $date = '') {
		$this->db->select('
			pd.id,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
				WHEN pd.patient_type = "ipd" THEN patientReg.uhid
			END AS uhid,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.patient
				WHEN pd.patient_type = "ipd" THEN patientReg.patient
			END AS patient_name,

			u.name AS pharma_name,

			pd.total_amount,
			pd.discount_percentage,
			pd.discount_fixed,
			pd.discount_type,
			pd.created_at,
			pd.status,

			pda.required_level,
			pda.first_status,
			pda.second_status,

			b.name as branch_name
		', false);
		$this->db->join('appointment opd', 'opd.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient ipd', 'ipd.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('patient_discount_approval pda', 'pda.patient_discount_id = pd.id');
		$this->db->join('registration appointmentReg', 'appointmentReg.uhid = opd.uhid', 'left');
		$this->db->join('registration patientReg', 'patientReg.uhid = ipd.uhid', 'left');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');
		$this->db->join('branch b', 'b.id = pd.branch_id', 'left');
		
		if($id != 509) {
			if($head_office) {
				$this->db->group_start();

					// Already sent to Head Office
					$this->db->where('pda.required_level', 3);

					// $this->db->or_group_start();
					// $this->db->where('pd.status', 'pending');
					$this->db->or_where('(pda.third_approved_by IS NOT NULL AND pda.third_approved_by != 0)', null, false);
					// $this->db->group_end();

					// OR Level 1/2 request pending for more than 5 minutes
					$this->db->or_group_start();

						$this->db->where_in('pda.required_level', [1, 2]);

						$this->db->where('pd.status', 'pending');

						$this->db->where('pd.created_at <= DATE_SUB(NOW(), INTERVAL 10 MINUTE)', null, false);

					$this->db->group_end();

				$this->db->group_end();
			} else {
				$this->db->where_in('pda.required_level', [1, 2]);
				$this->db->where('FIND_IN_SET(' . (int)$id . ', show_to) > 0', null, false);
			}
		}

		$this->db->group_start();

		$this->db->like(
			'CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
				WHEN pd.patient_type = "ipd" THEN patientReg.uhid
			END',
			$search_text,
			'both',
			false
		);

		$this->db->or_like(
			'CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.patient
				WHEN pd.patient_type = "ipd" THEN patientReg.patient
			END',
			$search_text,
			'both',
			false
		);

		$this->db->or_like('u.name', $search_text);

		$this->db->group_end();

		if (!empty($date)) { // date

            $dates = explode(' - ', $date);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));

                $this->db->where('DATE(pd.created_at) >=', $fromDate);
                $this->db->where('DATE(pd.created_at) <=', $toDate);
            }
        }

		// $this->db->where([
		// 	'pd.invoice_id'        => null,
		// 	'pd.approved_by'       => null,
		// 	'pd.approved_group_id' => null
		// ]);

		$this->db->order_by('pd.id', 'DESC');

		if ($length > 0) {
			$this->db->limit($length, $start);
		}

		return $this->db->get('patient_discount pd')->result_array();
	}

	public function getDiscountRequestCount($id, $head_office = false, $search_text = '', $date = '')
	{
		$this->db->select('COUNT(DISTINCT pd.id) AS total', false);

		$this->db->join('appointment opd', 'opd.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient ipd', 'ipd.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('patient_discount_approval pda', 'pda.patient_discount_id = pd.id');
		$this->db->join('registration as appointmentReg', 'appointmentReg.uhid = opd.uhid', 'left');
		$this->db->join('registration as patientReg', 'patientReg.uhid = ipd.uhid', 'left');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');

		if($id != 509) {
			if($head_office) {
				$this->db->group_start();

					// Already sent to Head Office
					$this->db->where('pda.required_level', 3);

					// $this->db->or_group_start();
					// $this->db->where('pd.status', 'pending');
					$this->db->or_where('(pda.third_approved_by IS NOT NULL AND pda.third_approved_by != 0)', null, false);
					// $this->db->group_end();

					// OR Level 1/2 request pending for more than 5 minutes
					$this->db->or_group_start();

						$this->db->where_in('pda.required_level', [1, 2]);

						$this->db->where('pd.status', 'pending');

						$this->db->where('pd.created_at <= DATE_SUB(NOW(), INTERVAL 10 MINUTE)', null, false);

					$this->db->group_end();

				$this->db->group_end();
			} else {
				$this->db->where_in('pda.required_level', [1, 2]);
				$this->db->where('FIND_IN_SET(' . (int)$id . ', show_to) > 0', null, false);
			}
		}

		$this->db->group_start();

		$this->db->like(
			'CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
				WHEN pd.patient_type = "ipd" THEN patientReg.uhid
			END',
			$search_text,
			'both',
			false
		);

		$this->db->or_like(
			'CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.patient
				WHEN pd.patient_type = "ipd" THEN patientReg.patient
			END',
			$search_text,
			'both',
			false
		);

		$this->db->or_like('u.name', $search_text);

		$this->db->group_end();

		if (!empty($date)) { // date

            $dates = explode(' - ', $date);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));

                $this->db->where('DATE(pd.created_at) >=', $fromDate);
                $this->db->where('DATE(pd.created_at) <=', $toDate);
            }
        }

		$row = $this->db->get('patient_discount pd')->row();

		return (int) ($row->total ?? 0);
	} */

	public function getDiscountRequest($id, $head_office = false, $start = 0, $length = 10, $search_text = '', $date = '') {
		$id = (int) $id;

		$this->db->select('
			pd.id,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
				WHEN pd.patient_type = "ipd" THEN patientReg.uhid
			END AS uhid,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.patient
				WHEN pd.patient_type = "ipd" THEN patientReg.patient
			END AS patient_name,

			u.name AS pharma_name,

			pd.total_amount,
			pd.discount_percentage,
			pd.discount_fixed,
			pd.discount_type,
			pd.created_at,
			pd.status,

			pda.required_level,
			pda.first_status,
			pda.second_status,
			pda.first_approver,
			pda.second_approver,
			pda.third_approved_by,
			pda.third_approved_on,

			b.name AS branch_name
		', false);

		$this->db->from('patient_discount pd');

		$this->db->join('appointment opd', 'opd.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient ipd', 'ipd.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('patient_discount_approval pda', 'pda.patient_discount_id = pd.id', 'left');
		$this->db->join('registration appointmentReg', 'appointmentReg.uhid = opd.uhid', 'left');
		$this->db->join('registration patientReg', 'patientReg.uhid = ipd.uhid', 'left');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');
		$this->db->join('branch b', 'b.id = pd.branch_id', 'left');

		/*
		|--------------------------------------------------------------------------
		| Visibility rules
		|--------------------------------------------------------------------------
		|
		| 509         : All requests
		| Head Office : Level 1, 2, 3 immediately
		| Manager     : Assigned requests, including Level 3
		| Doctor      : Assigned requests, including Level 3
		|
		| Visibility does not grant approval permission.
		*/

		// if ($id !== 509) {

		// 	if ($head_office) {

		// 		// $this->db->where_in('pda.required_level', [1, 2, 3]);
		// 	} else {

		// 		$this->db->group_start();

		// 			// Existing show_to mapping
		// 			$this->db->where('FIND_IN_SET(' . $id . ', pd.show_to) > 0', null, false);

		// 			// Explicitly assigned Manager
		// 			$this->db->or_where('pda.first_approver', $id);

		// 			// Explicitly assigned Doctor
		// 			// Note: doctor and users IDs can overlap.
		// 			$this->db->or_where('pda.second_approver', $id);

		// 		$this->db->group_end();

		// 		// $this->db->where_in('pda.required_level', [1, 2, 3]);
		// 	}
		// }

		if ($id !== 509 && !$head_office) {

			$this->db->group_start();

			if ($this->session->userdata('login_type') == 'doctor') {

				// Doctor: Check second position in show_to
				$this->db->where(
					"pd.show_to LIKE '%,%' AND
					TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(pd.show_to, ',', 2), ',', -1)) = " . (int) $id,
					null,
					false
				);

				// Explicitly assigned Doctor
				$this->db->or_where('pda.second_approver', $id);

			} else {

				// User: Check first position in show_to
				$this->db->where(
					"TRIM(SUBSTRING_INDEX(pd.show_to, ',', 1)) = " . $id,
					null,
					false
				);

				// Explicitly assigned Manager
				$this->db->or_where('pda.first_approver', $id);
			}

			$this->db->group_end();
		}

		/*
		|--------------------------------------------------------------------------
		| Search
		|--------------------------------------------------------------------------
		*/

		$search_text = trim((string) $search_text);

		if ($search_text !== '') {

			$this->db->group_start();

			$this->db->like(
				'CASE
					WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
					WHEN pd.patient_type = "ipd" THEN patientReg.uhid
				END',
				$search_text,
				'both',
				false
			);

			$this->db->or_like(
				'CASE
					WHEN pd.patient_type = "opd" THEN appointmentReg.patient
					WHEN pd.patient_type = "ipd" THEN patientReg.patient
				END',
				$search_text,
				'both',
				false
			);

			$this->db->or_like('u.name', $search_text);

			$this->db->group_end();
		}

		/*
		|--------------------------------------------------------------------------
		| Date filter
		|--------------------------------------------------------------------------
		*/

		if (!empty($date)) {

			$dates = explode(' - ', $date);

			if (count($dates) === 2) {

				$fromTime = strtotime(trim($dates[0]));
				$toTime = strtotime(trim($dates[1]));

				if ($fromTime !== false && $toTime !== false && $fromTime <= $toTime) {
					$fromDate = date('Y-m-d', $fromTime);
					$toDate = date('Y-m-d', $toTime);

					$this->db->where('pd.created_at >=', $fromDate . ' 00:00:00');

					$this->db->where('pd.created_at <', date('Y-m-d', strtotime($toDate . ' +1 day')) . ' 00:00:00');
				}
			}
		}

		$this->db->order_by("
			CASE
				WHEN pd.status = 'pending' THEN 0
				WHEN pd.status = 'approved' THEN 1
				ELSE 2
			END
		", 'ASC', false);

		$this->db->order_by('pd.id', 'DESC');

		if ($length > 0) {
			$this->db->limit((int) $length, (int) $start);
		}

		return $this->db->get()->result_array();
	}

	public function getDiscountRequestCount($id, $head_office = false, $search_text = '', $date = '') {
		$id = (int) $id;

		$this->db->select('COUNT(DISTINCT pd.id) AS total', false);
		$this->db->from('patient_discount pd');
		$this->db->join('appointment opd', 'opd.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient ipd', 'ipd.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('patient_discount_approval pda', 'pda.patient_discount_id = pd.id', 'left');
		$this->db->join('registration appointmentReg', 'appointmentReg.uhid = opd.uhid', 'left');
		$this->db->join('registration patientReg', 'patientReg.uhid = ipd.uhid', 'left');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');

		/*
		|--------------------------------------------------------------------------
		| Same visibility rules as listing
		|--------------------------------------------------------------------------
		*/

		if ($id !== 509) {

			if ($head_office) {

				// $this->db->where_in('pda.required_level', [1, 2, 3]);
			} else {

				$this->db->group_start();

					$this->db->where('FIND_IN_SET(' . $id . ', pd.show_to) > 0', null, false);
					$this->db->or_where('pda.first_approver', $id);
					$this->db->or_where('pda.second_approver', $id);

				$this->db->group_end();

				// $this->db->where_in('pda.required_level', [1, 2, 3]);
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Search
		|--------------------------------------------------------------------------
		*/

		$search_text = trim((string) $search_text);

		if ($search_text !== '') {

			$this->db->group_start();

			$this->db->like(
				'CASE
					WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
					WHEN pd.patient_type = "ipd" THEN patientReg.uhid
				END',
				$search_text,
				'both',
				false
			);

			$this->db->or_like(
				'CASE
					WHEN pd.patient_type = "opd" THEN appointmentReg.patient
					WHEN pd.patient_type = "ipd" THEN patientReg.patient
				END',
				$search_text,
				'both',
				false
			);

			$this->db->or_like('u.name', $search_text);

			$this->db->group_end();
		}

		/*
		|--------------------------------------------------------------------------
		| Date filter
		|--------------------------------------------------------------------------
		*/

		if (!empty($date)) {

			$dates = explode(' - ', $date);

			if (count($dates) === 2) {

				$fromTime = strtotime(trim($dates[0]));
				$toTime = strtotime(trim($dates[1]));

				if ($fromTime !== false && $toTime !== false && $fromTime <= $toTime) {
					$fromDate = date('Y-m-d', $fromTime);
					$toDate = date('Y-m-d', $toTime);

					$this->db->where('pd.created_at >=', $fromDate . ' 00:00:00');

					$this->db->where('pd.created_at <', date('Y-m-d', strtotime($toDate . ' +1 day')) . ' 00:00:00');
				}
			}
		}

		$row = $this->db->get()->row();

		return (int) ($row->total ?? 0);
	}

	public function getDiscountRequestById($id, $login_id) {
		$this->db->select('
			pd.id,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
				WHEN pd.patient_type = "ipd" THEN patientReg.uhid
			END AS uhid,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.patient
				WHEN pd.patient_type = "ipd" THEN patientReg.patient
			END AS patient_name,

			u.name AS pharma_name,

			pd.total_amount,
			pd.discount_percentage,
			pd.discount_fixed,
			pd.discount_type,
			pd.created_at,
			pd.status,
			pd.remark,
			pd.discount_remark,

			pda.required_level,
			pda.first_status,
			pda.second_status,
			IF(pda.first_approver = ' . (int)$login_id . ', 1, 0) AS is_first_approver,
			IF(pda.second_approver = ' . (int)$login_id . ', 1, 0) AS is_second_approver,

			b.name as branch_name
		', false);
		$this->db->join('appointment opd', 'opd.id = pd.patient_id AND pd.patient_type = "opd"', 'left');
		$this->db->join('patient ipd', 'ipd.id = pd.patient_id AND pd.patient_type = "ipd"', 'left');
		$this->db->join('patient_discount_approval pda', 'pda.patient_discount_id = pd.id', 'left');
		$this->db->join('registration as appointmentReg', 'appointmentReg.uhid = opd.uhid', 'left');
		$this->db->join('registration as patientReg', 'patientReg.uhid = ipd.uhid', 'left');
		$this->db->join('users u', 'u.id = pd.added_by', 'left');
		$this->db->join('branch b', 'b.id = pd.branch_id', 'left');

		// $this->db->where([
		// 	'pd.invoice_id'        => null,
		// 	'pd.approved_by'       => null,
		// 	'pd.approved_group_id' => null
		// ]);

		$this->db->where('pd.id', $id);

		$result = $this->db->get('patient_discount pd')->row_array();
		return $result;
	}

	public function get_discount_team_ids()
	{
		return $this->db
			->select('id, name, email, group_id, phone')
			->group_start()
			->where('group_id', 35)
			->or_where('id', 2455)
			->group_end()
			->where('status', 'active')
			->get('users')
			->result();
	}

	public function getDiscountRequestsForEscalation($minutes = 10)
	{
		$minutes = max(1, (int) $minutes);

		$this->db->select('
			pd.id,
			pd.patient_id,
			pd.patient_type,
			pd.branch_id,
			pd.added_by,
			pd.total_amount,
			pd.discount_percentage,
			pd.discount_fixed,
			pd.discount_type,
			pd.created_at,
			pd.status,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.uhid
				WHEN pd.patient_type = "ipd" THEN patientReg.uhid
			END AS uhid,

			CASE
				WHEN pd.patient_type = "opd" THEN appointmentReg.patient
				WHEN pd.patient_type = "ipd" THEN patientReg.patient
			END AS patient_name,

			u.name AS pharma_name,

			pda.id AS approval_id,
			pda.required_level,
			pda.first_approver,
			pda.second_approver,
			pda.first_status,
			pda.second_status,
			pda.third_status,
			pda.first_approved_on,
			pda.second_approved_on,
			pda.third_link,

			b.name AS branch_name
		', false);

		$this->db->from('patient_discount pd');

		$this->db->join(
			'patient_discount_approval pda',
			'pda.patient_discount_id = pd.id',
			'inner'
		);

		$this->db->join(
			'appointment opd',
			'opd.id = pd.patient_id AND pd.patient_type = "opd"',
			'left'
		);

		$this->db->join(
			'patient ipd',
			'ipd.id = pd.patient_id AND pd.patient_type = "ipd"',
			'left'
		);

		$this->db->join(
			'registration appointmentReg',
			'appointmentReg.uhid = opd.uhid',
			'left'
		);

		$this->db->join(
			'registration patientReg',
			'patientReg.uhid = ipd.uhid',
			'left'
		);

		$this->db->join(
			'users u',
			'u.id = pd.added_by',
			'left'
		);

		$this->db->join(
			'branch b',
			'b.id = pd.branch_id',
			'left'
		);

		$this->db->where('pd.status', 'pending');

		$this->db->where_in(
			'pda.required_level',
			[1, 2, 3]
		);

		$this->db->where('pda.first_status !=', 2);
		$this->db->where('pda.second_status !=', 2);
		$this->db->where('pda.third_status', 0);

		/*
		|--------------------------------------------------------------------------
		| Level 1/2: only after the escalation deadline.
		| Level 3: include all pending requests; stage timing is checked in PHP.
		|--------------------------------------------------------------------------
		*/

		$cutoff = date(
			'Y-m-d H:i:s',
			time() - ($minutes * 60)
		);

		$this->db->group_start();

			$this->db->group_start();
				$this->db->where_in('pda.required_level', [1, 2]);
				$this->db->where('pd.created_at <=', $cutoff);
			$this->db->group_end();

			$this->db->or_where('pda.required_level', 3);

		$this->db->group_end();

		return $this->db
			->order_by('pd.created_at', 'ASC')
			->get()
			->result_array();
	}

	/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_invoice_patient_product_discount($invoice_id){
		$this->db->select('discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('invoice_id',$invoice_id);
		$this->db->where('discount_type','product');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_discount')->row_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	/** Get patient discount by id
	 *@param $id - primary key to get record
	 *
     */
    function get_edit_patient_invoice_service_discount($invoice_id){
		$this->db->select('id,discount_type,discount_percentage,discount_fixed,status');
		$this->db->where('invoice_id',$invoice_id);
		$this->db->where('discount_type','service');
		$this->db->where('status','approved');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('patient_discount')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	public function get_tier($where = [], $row = false) {
		$query = $this->db->select('id, level, percentage, amount')
				->where($where)
				->get('discount_tier');

		if($row) {
			$result = $query->row_array();

		} else {
			$result = $query->result_array();
		}

		return $result;
	}
	
	// remove discount if any product/service updated from cart
	public function remove_discount($id, $patientType, $discountType) {

		$this->db->where([
			'patient_id' => $id,
			'invoice_id' => null,
			'patient_type' => $patientType,
			'discount_type' => $discountType
		]);
		$this->db->select('id');
		$data = $this->db->get('patient_discount')->row_array();
		if(!empty($data)) {

			$this->db->where('id', $data['id'])->delete('patient_discount');
			$this->db->where('patient_discount_id', $data['id'])->delete('patient_discount_approval');
		}

		return;
	}
	
	private function discountSigningKey()
	{
		return "HDIMSCOUADMIN@#$@$@!#";
		$key = (string)$this->config->item('encryption_key');
		if (strlen($key) < 32) {
			show_error('Set a strong CodeIgniter encryption_key (32+ characters) before enabling signed approval links.', 500);
			exit;
		}
		return $key;
	}

	public function discountSignature($id, $stage, $approver, $group, $expires)
	{
		return hash_hmac('sha256', implode('|', [(int)$id, $stage, (int)$approver, (int)$group, (int)$expires]), $this->discountSigningKey());
	}

	public function discountBuildSignedLink($id, $stage, $approver, $group, array $requestData, $token)
	{
		$expires = time() + 86400;
		$requestTo = base64_encode(json_encode($requestData));
		$query = [
			'request_to' => $requestTo,
			'token' => $token,
			'approval_stage' => $stage,
			'approval_expires' => $expires,
			'approval_auth' => $this->discountSignature($id, $stage, $approver, $group, $expires)
		];
		if ($stage === 'doctor') $query['secondattemped'] = 'true';
		if ($stage === 'head_office') $query['thirdattemped'] = 'true';
		$url = base_url('Discount_approval/discountApprovalRequest') . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
		$this->load->library('Shorturl');
		return $this->shorturl->generateShortUrl($url);
	}

	public function discountAvailableStages($approval, $isFranchise, $createdAt = null)
	{
		if (empty($approval) || !is_array($approval)) {
			return [];
		}

		$level = (int) ($approval['required_level'] ?? 0);

		$first  = (int) ($approval['first_status'] ?? 0);
		$second = (int) ($approval['second_status'] ?? 0);
		$third  = (int) ($approval['third_status'] ?? 0);

		// Any rejection terminates the approval workflow.
		if ($first === 2 || $second === 2 || $third !== 0) {
			return [];
		}

		$created = strtotime((string) $createdAt);

		if (!$created) {
			return [];
		}

		$now = time();

		$managerDeadline = $created + 600;

		$hasManager = (int) ($approval['first_approver'] ?? 0) > 0;
		$hasDoctor  = (int) ($approval['second_approver'] ?? 0) > 0;

		$hasHO = !empty($this->discountHeadOfficeMembers($approval));

		// Franchise approval flow.
		if ($isFranchise) {

			if ($level === 2) {

				// Doctor approval finalizes Level 2.
				if ($second === 1) {
					return [];
				}

				$stages = [];

				if ($hasDoctor && $second === 0) {
					$stages[] = 'doctor';
				}

				if ($hasHO && $now >= $managerDeadline) {
					$stages[] = 'head_office';
				}

				return $stages;
			}

			if ($level === 3) {
				return $hasHO ? ['head_office'] : [];
			}

			return [];
		}

		// Level 1: Manager OR HO after 10 minutes.
		if ($level === 1) {

			if ($first === 1) {
				return [];
			}

			$stages = [];

			if ($hasManager && $first === 0) {
				$stages[] = 'manager';
			}

			if ($hasHO && $now >= $managerDeadline) {
				$stages[] = 'head_office';
			}

			return $stages;
		}

		/*
		|--------------------------------------------------------------------------
		| Level 2: Manager AND Doctor
		|--------------------------------------------------------------------------
		| Both can approve independently and in any order.
		| HO becomes eligible after 10 minutes.
		|--------------------------------------------------------------------------
		*/

		if ($level === 2) {

			// Both required approvals completed.
			if (($first === 1 && $second === 1) || $third === 1) {
				return [];
			}

			$stages = [];

			// Manager can act if not already approved.
			if ($hasManager && $first === 0) {
				$stages[] = 'manager';
			}

			// Doctor can act if not already approved.
			if ($hasDoctor && $second === 0) {
				$stages[] = 'doctor';
			}

			// HO escalation after 10 minutes.
			if ($hasHO && $now >= $managerDeadline) {
				$stages[] = 'head_office';
			}

			return $stages;
		}

		/*
		|--------------------------------------------------------------------------
		| Level 3 - Non Franchise
		|--------------------------------------------------------------------------
		| Manager: immediately
		| Doctor: Manager approved OR Manager TAT expired
		| HO: Doctor approved OR Doctor TAT expired
		|
		| TAT unlocks the next approver.
		| Previous approvers remain active until finalization.
		|--------------------------------------------------------------------------
		*/

		if ($level === 3) {

			// HO has already finalized.
			if ($third !== 0) {
				return [];
			}

			// Any rejection cancels the approval process.
			if ($first === 2 || $second === 2) {
				return [];
			}

			$stages = [];

			$createdTimestamp = strtotime((string) $createdAt);

			// If $createdAt is already a Unix timestamp, support that too.
			if (is_numeric($createdAt)) {
				$createdTimestamp = (int) $createdAt;
			}

			// Fail closed if creation time is unavailable.
			if (!$createdTimestamp) {
				return [];
			}

			$nowTimestamp = time();

			$managerDeadline = $createdTimestamp + 600;

			$managerApprovedAt = !empty($approval['first_approved_on'])
				? strtotime($approval['first_approved_on'])
				: false;

			$doctorStart = (
				$first === 1 &&
				$managerApprovedAt !== false &&
				$managerApprovedAt > 0
			)
				? min($managerApprovedAt, $managerDeadline)
				: $managerDeadline;

			$doctorDeadline = $doctorStart + 600;

			// Manager starts immediately and remains eligible after TAT.
			if ($hasManager && $first === 0) {
				$stages[] = 'manager';
			}

			// Doctor starts only after Manager approval or Manager TAT.
			if (
				$hasDoctor &&
				$second === 0 &&
				$nowTimestamp >= $doctorStart
			) {
				$stages[] = 'doctor';
			}

			// HO starts only after Doctor approval or Doctor TAT.
			if (
				$hasHO &&
				$third === 0 &&
				(
					$second === 1 ||
					$nowTimestamp >= $doctorDeadline
				)
			) {
				$stages[] = 'head_office';
			}

			return $stages;
		}

		return [];
	}

	public function discountNotifyNextStage($id, $stage)
	{
		$id = (int) $id;

		if (
			$id <= 0 ||
			!in_array($stage, ['manager', 'doctor', 'head_office'], true)
		) {
			return false;
		}

		$discount = $this->db
			->get_where('patient_discount', ['id' => $id])
			->row_array();

		$approval = $this->db
			->get_where('patient_discount_approval', [
				'patient_discount_id' => $id
			])
			->row_array();

		if (
			!$discount ||
			!$approval ||
			$discount['status'] !== 'pending'
		) {
			return false;
		}

		$isFranchise = is_franchise_or_clinic(
			(int) $discount['branch_id']
		);

		$availableStages = $this->discountAvailableStages(
			$approval,
			$isFranchise,
			$discount['created_at']
		);

		if (!in_array($stage, $availableStages, true)) {
			return false;
		}

		/*
		|--------------------------------------------------------------------------
		| Collect recipients
		|--------------------------------------------------------------------------
		*/

		$recipients = [];

		if ($stage === 'manager') {

			$userId = (int) ($approval['first_approver'] ?? 0);

			if ($userId > 0) {
				$user = $this->db
					->select('id, email, group_id, name')
					->get_where('users', ['id' => $userId])
					->row_array();

				if ($user) {
					$recipients[] = $user;
				}
			}

		} elseif ($stage === 'doctor') {

			$userId = (int) ($approval['second_approver'] ?? 0);

			if ($userId > 0) {
				$user = $this->db
					->select('id, email, group_id, name')
					->get_where('doctor', ['id' => $userId])
					->row_array();

				if ($user) {
					$recipients[] = $user;
				}
			}

		} else {

			foreach ($this->discountHeadOfficeMembers($approval) as $member) {

				$userId = (int) ($member['user_id'] ?? 0);

				if ($userId <= 0) {
					continue;
				}

				$user = $this->db
					->select('id, email, group_id, name')
					->get_where('users', ['id' => $userId])
					->row_array();

				if ($user) {
					$recipients[$userId] = $user;
				}
			}

			$recipients = array_values($recipients);
		}

		if (empty($recipients)) {
			log_message(
				'error',
				'No discount recipients for ID ' . $id .
				', stage ' . $stage
			);
			return false;
		}

		/*
		|--------------------------------------------------------------------------
		| Claim once across cron and immediate notifications
		|--------------------------------------------------------------------------
		*/

		if (!$this->discountClaimNotification($id, $stage)) {
			return false;
		}

		$success = true;
		$sentCount = 0;

		try {

			/*
			|--------------------------------------------------------------------------
			| Patient details
			|--------------------------------------------------------------------------
			*/

			if ($discount['patient_type'] === 'opd') {

				$this->load->model('Appointment_model');

				$patient = $this->Appointment_model
					->get_appointment($discount['patient_id']);

			} else {

				$this->load->model('Patient_model');

				$patient = $this->Patient_model
					->get_patient($discount['patient_id']);
			}

			if (!$patient) {
				throw new RuntimeException(
					'Patient missing for discount ' . $id
				);
			}

			$patientName = ucfirst(
				(string) ($patient['patient'] ?? '')
			);

			$uhid = (string) ($patient['uhid'] ?? '');

			$token = base64_encode(json_encode([
				'discount_details' => [
					'discountId'   => $id,
					'patient_id'   => $discount['patient_id'],
					'patient_type' => $discount['patient_type'],
					'discount_type'=> $discount['discount_type']
				]
			]));

			$thirdLinks = $this->discountHeadOfficeMembers($approval);

			foreach ($recipients as $recipient) {

				$recipientId = (int) $recipient['id'];
				$groupId = (int) $recipient['group_id'];
				$email = trim((string) ($recipient['email'] ?? ''));

				if ($email === '') {
					$success = false;
					continue;
				}

				$requestData = [
					'patient_discount_id' => $id,
					'branch_id' => $discount['branch_id'],
					'added_by' => $discount['added_by'],
					'permission_to' => $recipientId,
					'group_to' => $groupId,
					'email_to' => $email
				];

				$link = $this->discountBuildSignedLink(
					$id,
					$stage,
					$recipientId,
					$groupId,
					$requestData,
					$token
				);

				if (empty($link)) {
					$success = false;
					continue;
				}

				/*
				|--------------------------------------------------------------------------
				| Store signed links before sending
				|--------------------------------------------------------------------------
				*/

				if ($stage === 'manager') {

					$saved = $this->db
						->where('patient_discount_id', $id)
						->update('patient_discount_approval', [
							'first_link' => $link
						]);

				} elseif ($stage === 'doctor') {

					$saved = $this->db
						->where('patient_discount_id', $id)
						->update('patient_discount_approval', [
							'second_link' => $link
						]);

				} else {

					foreach ($thirdLinks as &$member) {
						if (
							(int) ($member['user_id'] ?? 0) ===
							$recipientId
						) {
							$member['link'] = $link;
						}
					}
					unset($member);

					$saved = $this->db
						->where('patient_discount_id', $id)
						->update('patient_discount_approval', [
							'third_link' => json_encode(
								$thirdLinks,
								JSON_UNESCAPED_SLASHES
							)
						]);
				}

				if (!$saved) {
					$success = false;
					continue;
				}

				/*
				|--------------------------------------------------------------------------
				| Recheck request status before external notification
				|--------------------------------------------------------------------------
				*/

				$latestDiscount = $this->db
					->select('status')
					->get_where('patient_discount', ['id' => $id])
					->row_array();

				$latestApproval = $this->db
					->get_where('patient_discount_approval', [
						'patient_discount_id' => $id
					])
					->row_array();

				if (
					!$latestDiscount ||
					$latestDiscount['status'] !== 'pending' ||
					!$latestApproval ||
					!in_array(
						$stage,
						$this->discountAvailableStages(
							$latestApproval,
							$isFranchise,
							$discount['created_at']
						),
						true
					)
				) {
					break;
				}

				$mailData = [
					'approver_name' => $recipient['name'] ?? ucfirst($stage),
					'approval_level' => ucfirst(
						str_replace('_', ' ', $stage)
					) . ' Approval',
					'patient_name' => $patientName,
					'uhid' => $uhid,
					'discount_type' => $discount['discount_type'],
					'discount_percentage' =>
						$discount['discount_percentage'] ?: 0,
					'discount_fixed' =>
						$discount['discount_fixed'] ?: 0,
					'total_amount' => $discount['total_amount'],
					'approval_link' => $link,
					'support_phone' => '1800-123-4567',
					'support_email' => 'support@jeenasikho.com'
				];

				$mailResult = sendMail([
					'fromMail' => 'custcare@jeenasikho.co.in',
					'fromName' => 'Jeena Sikho',
					'toMail' => $email,
					'toName' => $recipient['name'] ?? '',
					'subject' =>
						'Discount Approval Required - UHID ' . $uhid,
					'body' => 'email_templates/discount_approval.php',
					'data' => ['details' => $mailData]
				]);

				if ($mailResult === false) {
					$success = false;
					continue;
				}

				$sentCount++;

				createNotification(
					$recipientId,
					'discount_approval',
					'Discount Approval Required',
					'Discount approval required for UHID ' . $uhid,
					$id,
					'patient_discount'
				);
			}

		} catch (Throwable $e) {

			$success = false;

			log_message(
				'error',
				'Discount notification failed: ' .
				$id . ' / ' . $stage . ' / ' . $e->getMessage()
			);
		}

		$success = $success && $sentCount > 0;

		$this->discountCompleteNotification(
			$id,
			$stage,
			$success
		);

		return $success;
	}

	public function discountAssigned(array $approval, $stage, $actor)
	{
		if ($stage === 'manager') return (int)$approval['first_approver'] === (int)$actor;
		if ($stage === 'doctor') return (int)$approval['second_approver'] === (int)$actor;
		if ($stage === 'head_office') {
			foreach ($this->discountHeadOfficeMembers($approval) as $member) {
				if ((int)($member['user_id'] ?? 0) === (int)$actor) return true;
			}
		}
		return false;
	}

	private function discountHeadOfficeMembers(array $approval)
	{
		$members = json_decode((string)($approval['third_link'] ?? '[]'), true);
		return is_array($members) ? $members : [];
	}

	public function discountEnsureHeadOfficeMembers($discountId)
	{
		$discountId = (int) $discountId;

		$approval = $this->db
			->get_where('patient_discount_approval', [
				'patient_discount_id' => $discountId
			])
			->row_array();

		if (!$approval) {
			return false;
		}

		$existing = $this->discountHeadOfficeMembers($approval);

		if (!empty($existing)) {
			return true;
		}

		$team = $this->get_discount_team_ids();

		if (empty($team)) {
			log_message(
				'error',
				'HO discount team missing for discount ' . $discountId
			);
			return false;
		}

		$members = [];

		foreach ($team as $member) {

			$member = (array) $member;

			$userId = (int) ($member['id'] ?? 0);
			$email = trim((string) ($member['email'] ?? ''));

			if ($userId <= 0 || $email === '') {
				continue;
			}

			$members[$userId] = [
				'user_id' => $userId,
				'email'   => $email,
				'link'    => ''
			];
		}

		if (empty($members)) {
			return false;
		}

		// Do not overwrite assignments created by another request.
		$this->db->where('patient_discount_id', $discountId);
		$this->db->group_start();
		$this->db->where('third_link IS NULL', null, false);
		$this->db->or_where('third_link', '');
		$this->db->or_where('third_link', '[]');
		$this->db->group_end();

		return $this->db->update(
			'patient_discount_approval',
			[
				'third_link' => json_encode(
					array_values($members),
					JSON_UNESCAPED_SLASHES
				)
			]
		);
	}

	public function discountClaimNotification($discountId, $stage)
	{
		$discountId = (int) $discountId;

		if (
			$discountId <= 0 ||
			!in_array($stage, ['manager', 'doctor', 'head_office'], true)
		) {
			return false;
		}

		$this->db->query(
			'INSERT IGNORE INTO patient_discount_escalation_log
			(patient_discount_id, stage, status, created_at)
			VALUES (?, ?, ?, ?)',
			[
				$discountId,
				$stage,
				'processing',
				date('Y-m-d H:i:s')
			]
		);

		return $this->db->affected_rows() === 1;
	}

	public function discountCompleteNotification($discountId, $stage, $success)
	{
		return $this->db
			->where('patient_discount_id', (int) $discountId)
			->where('stage', $stage)
			->where('status', 'processing')
			->update('patient_discount_escalation_log', [
				'status' => $success ? 'sent' : 'failed',
				'completed_at' => date('Y-m-d H:i:s')
			]);
	}

	public function getDiscountContacts($id)
	{
		$id = (int) $id;

		if ($id <= 0) {
			return null;
		}

		$this->db->select("
			pd.id,
			pd.branch_id,
			pd.status AS discount_status,
			pd.created_at,

			pda.required_level,

			pda.first_approver,
			pda.first_status,
			pda.first_approved_on,

			pda.second_approver,
			pda.second_status,
			pda.second_approved_on,

			pda.third_status,
			pda.third_approved_by,
			pda.third_approved_on,
			pda.third_link,

			u.name AS manager_name,
			u.phone AS manager_phone,

			d.name AS doctor_name,
			d.phone AS doctor_phone,

			ho.name AS ho_approved_name
		", false);

		$this->db->from('patient_discount pd');

		$this->db->join(
			'patient_discount_approval pda',
			'pda.patient_discount_id = pd.id',
			'inner'
		);

		$this->db->join(
			'users u',
			'u.id = pda.first_approver',
			'left'
		);

		$this->db->join(
			'doctor d',
			'd.id = pda.second_approver',
			'left'
		);

		$this->db->join(
			'users ho',
			'ho.id = pda.third_approved_by',
			'left'
		);

		$this->db->where('pd.id', $id);

		return $this->db->get()->row_array();
	}
}
