<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model
{
    protected $CI;
    protected $db;
	protected $slave;
	protected $limitDate;
    public function __construct($CI)
    {
        $this->CI = $CI;
		$this->db = $this->CI->load->database('', TRUE);
		$this->slave = $this->CI->load->database('', TRUE);
		$this->limitDate = date('Y-m-d', strtotime('-3 month'));
    }

	public function getLimitDate()
	{
		return $this->limitDate;
	}

	function pendingConduction($session, $request){
		$where = "";
		if( $session['login_branch']  >  0){
			$where .= " AND patient.branch_id = {$session['login_branch']}";
		}
		if( !empty($request['columns'][2]['search']['value'] ) ){
			$where .= " AND patient.uhid LIKE '{$request['columns'][2]['search']['value']}%'";
		}
	
		if( !empty($request['columns'][1]['search']['value'] ) ){
			$where .= " AND patient.branch_id = {$request['columns'][1]['search']['value']}";
		}
		return $where;
	}

	function dateRangeFilter($request){
		
		if( !empty($request['columns'][7]['search']['value'] ) ){
				$explodeDate = explode('__',$request['columns'][7]['search']['value']);
				$startDate = $explodeDate[0];
				$endDate = $explodeDate[1];
				$startDate = date('Y-m-d 00:00:00', strtotime($startDate));
				$endDate = date('Y-m-d 23:59:59', strtotime($endDate));

				return [
					'start_date' => $startDate,
					'end_date'   => $endDate
				];
		}else{
			return [
					'start_date' => date('Y-m-d 00:00:00'),
					'end_date'   => date('Y-m-d 23:59:59')
				];
		}
	}

	function pending($session, $request){
		$where = $this->pendingConduction($session, $request);
		$dateRange = $this->dateRangeFilter($request);
		$startDate = date('Y-m-d', strtotime($dateRange['start_date']));
		$endDate = date('Y-m-d', strtotime($dateRange['end_date']));
		$length = max(1, (int) $request['length']);
		$start  = max(0, (int) $request['start']);
		if($request['length']){
			$limitSql = " LIMIT {$length} OFFSET {$start}";
		}
		$sql = "WITH RECURSIVE initial_patients AS (
					SELECT 
						patient.id, 
						patient.doctor_id, 
						patient.uhid, 
						patient.status, 
						DATE(patient.created_at) AS therapy_date, 
						DATE(patient_discharge.discharge_date) AS discharge_date, 
						REPLACE(CONCAT(UPPER(LEFT(patient.type, 1)), SUBSTRING(patient.type, 2)), '_', ' ') AS type, 
						CONCAT(UPPER(LEFT(registration.patient, 1)), SUBSTRING(registration.patient, 2)) AS patientName, 
						CONCAT(UPPER(LEFT(registration.gender, 1)), SUBSTRING(registration.gender, 2)) AS gender ,
						branch.name as branch_name
					FROM patient 
					JOIN registration 
						ON registration.uhid = patient.uhid 
					JOIN branch 
						ON branch.id = patient.branch_id 
					LEFT JOIN patient_discharge 
						ON patient_discharge.patient_id = patient.id 
					WHERE (patient_discharge.discharge_date IS NULL
						OR patient_discharge.discharge_date >= '{$startDate}')
						AND  patient.created_at > '{$this->limitDate}'
						AND  registration.patient_type = 'NORMAL' 
						{$where}

				), patient_list AS (
					SELECT *
					FROM initial_patients

					UNION ALL 

					SELECT 
						id, 
						doctor_id, 
						uhid, 
						status, 
						therapy_date + INTERVAL 1 DAY, 
						discharge_date, 
						type, 
						patientName, 
						gender,
						branch_name
					FROM patient_list 
					WHERE therapy_date + INTERVAL 1 DAY <= CURRENT_DATE()
						AND (discharge_date IS NULL
							OR therapy_date + INTERVAL 1 DAY <= discharge_date)
				) 
				SELECT patient_list.*
				FROM patient_list
				WHERE NOT EXISTS (
					SELECT 1
					FROM patient_assign_therapies
					WHERE patient_assign_therapies.patient_id = patient_list.id
					AND patient_assign_therapies.assign_date = patient_list.therapy_date
				)
				AND patient_list.therapy_date >= '{$startDate}'
				AND patient_list.therapy_date <= '{$endDate}'
				ORDER BY patient_list.id, patient_list.therapy_date ASC
				{$limitSql}
		";
		$data = $this->slave->query($sql)->result_array();
		return $data;
	}

	function exportTrackerReport($filter){
		if($filter['branch_id']){
			$where = " AND patient.branch_id = '{$filter['branch_id']}'";
		}
		$sql = "WITH RECURSIVE initial_patient AS(
					SELECT 
						patient.id,
						patient.uhid,
						DATE(patient.created_at) AS therapy_date, 
						branch.name as branch_name,
						patient.branch_id,
						patient_discharge.discharge_date,
						'pending' as status
					FROM patient 
					JOIN branch ON branch.id = patient.branch_id 
					JOIN registration 
						ON registration.uhid = patient.uhid 
					LEFT JOIN patient_discharge ON patient_discharge.patient_id = patient.id 
					WHERE 	(patient_discharge.discharge_date IS NULL
								OR patient_discharge.discharge_date >= '{$startDate}'
							)
							AND  patient.created_at > '{$this->limitDate}'
							AND  registration.patient_type = 'NORMAL' 
							{$where}
							GROUP BY patient.id
		), patient_list AS(
			SELECT * FROM initial_patient 
			UNION ALL
			SELECT 
				id,
				uhid,
				therapy_date + INTERVAL 1 DAY, 
				branch_name,
				branch_id,
				discharge_date,
				status
			FROM patient_list 
			WHERE therapy_date + INTERVAL 1 DAY <= CURRENT_DATE()
					AND (discharge_date IS NULL
					OR therapy_date + INTERVAL 1 DAY <= discharge_date) 

		)
		SELECT *, COUNT(*) as therapy_count
		FROM patient_list
		WHERE NOT EXISTS (
			SELECT 1
			FROM patient_assign_therapies
			WHERE patient_assign_therapies.patient_id = patient_list.id
			AND patient_assign_therapies.assign_date = patient_list.therapy_date
		)
		AND patient_list.therapy_date >= '{$filter['startDate']}'
		AND patient_list.therapy_date <= '{$filter['endDate']}'
		GROUP BY branch_id
		
		UNION ALL

		SELECT  
			patient.id,
			patient.uhid,
			patient.created_at, 
			branch.name as branch_name,
			patient.branch_id,
			'-' as discharge_date,
			'assign' as status,
			COUNT(*) as therapy_count
			FROM patient_assign_therapies as pat
			LEFT JOIN patient ON patient.id = pat.patient_id
			LEFT JOIN branch 
				ON branch.id = patient.branch_id 
			WHERE pat.complete_date IS NULL 
				{$where}
			AND pat.assign_date >= '{$filter['startDate']}' AND pat.assign_date <= '{$filter['endDate']}'
			GROUP BY branch_id

		UNION ALL

		SELECT  
			patient.id,
			patient.uhid,
			patient.created_at, 
			branch.name as branch_name,
			patient.branch_id,
			'-' as discharge_date,
			'complete' as status,
			COUNT(*) as therapy_count
			FROM patient_assign_therapies as pat
			LEFT JOIN patient ON patient.id = pat.patient_id
			LEFT JOIN branch 
				ON branch.id = patient.branch_id 
			WHERE pat.complete_date IS NOT NULL 
				{$where}
			AND pat.assign_date >= '{$filter['startDate']}' AND pat.assign_date <= '{$filter['endDate']}'
			GROUP BY branch_id

		";
		$data = $this->slave->query($sql)->result();
		return $data;
	}

	function countPending($session, $request){
		$where = $this->pendingConduction($session, $request);
		$dateRange = $this->dateRangeFilter($request);
		$startDate = date('Y-m-d', strtotime($dateRange['start_date']));
		$endDate = date('Y-m-d', strtotime($dateRange['end_date']));

		$sql = "WITH RECURSIVE initial_patients AS (
				SELECT
					patient.id,
					patient.doctor_id,
					patient.uhid,
					patient.status,
					DATE(patient.created_at) AS therapy_date,
					DATE(patient_discharge.discharge_date) AS discharge_date,
					REPLACE(CONCAT(UPPER(LEFT(patient.type, 1)), SUBSTRING(patient.type, 2)), '_', ' ') AS type,
					CONCAT(UPPER(LEFT(registration.patient, 1)), SUBSTRING(registration.patient, 2)) AS patientName,
					CONCAT(UPPER(LEFT(registration.gender, 1)), SUBSTRING(registration.gender, 2)) AS gender,
					branch.name AS branch_name
				FROM patient
				JOIN registration
					ON registration.uhid = patient.uhid
				JOIN branch
					ON branch.id = patient.branch_id
				LEFT JOIN patient_discharge
					ON patient_discharge.patient_id = patient.id
				WHERE (patient_discharge.discharge_date IS NULL
					OR patient_discharge.discharge_date >= '{$startDate}')
					AND patient.created_at > '{$this->limitDate}'
					AND  registration.patient_type = 'NORMAL'
					{$where}
			), patient_list AS (
					SELECT *
				FROM initial_patients

				UNION ALL

				SELECT
					id,
					doctor_id,
					uhid,
					status,
					therapy_date + INTERVAL 1 DAY,
					discharge_date,
					type,
					patientName,
					gender,
					branch_name
				FROM patient_list
				WHERE therapy_date + INTERVAL 1 DAY <= CURRENT_DATE()
					AND (discharge_date IS NULL
						OR therapy_date + INTERVAL 1 DAY <= discharge_date)
			)
			SELECT COUNT(*) AS total
			FROM (
				SELECT patient_list.id, patient_list.therapy_date
				FROM patient_list
				WHERE NOT EXISTS (
					SELECT 1
					FROM patient_assign_therapies
					WHERE patient_assign_therapies.patient_id = patient_list.id
					AND patient_assign_therapies.assign_date = patient_list.therapy_date
				) 
				AND patient_list.therapy_date >= '{$startDate}'
				AND patient_list.therapy_date <= '{$endDate}'
				GROUP BY patient_list.id, patient_list.therapy_date
			) AS pending_rows";
		$data = $this->slave->query($sql)->row()->total;
		return $data;
	}

	function services($array){
		$result =  $this->slave->where_in('id', $array)
					->get('services')
					->result_array();
		$db_error = $this->slave->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function addPatientServices($array){
		$this->db->insert('patient_services',$array);
		$result = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function assignTherapyToPatient($array, $patientSericeId, $patId = 0){

		if(!$patId){
			$this->db->insert('patient_assign_therapies',$array);
			$insertId = $this->db->insert_id();
		}else{
			$insertId = $patId;
		}

		if($patientSericeId){
			$lists = [];
			foreach($patientSericeId as $patientServiceId => $serviceId){
				$lists[] = [
					'patient_assign_therapy_id' => $insertId,
					'service_id' => $serviceId,
					'patient_service_id' => $patientServiceId
				];
			}
			$this->db->insert_batch('patient_assign_therapies_list', $lists);
			
		}

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	}

	function assign($session, $request){
		$where = $this->pendingConduction($session, $request);
		$currentDate = date('Y-m-d');
		$dateRange = $this->dateRangeFilter($request);
		$length = max(1, (int) $request['length']);
		$start  = max(0, (int) $request['start']);

		$completeDate = '';
		if($request['status'] == 'complete' ){
			$completeDate = 'NOT';
		}

		$sql = "SELECT  patient.id, 
						patient.doctor_id, 
						patient.uhid, 
						patient.status, 
						REPLACE(CONCAT(UPPER(LEFT(patient.type, 1)), SUBSTRING(patient.type, 2)), '_', ' ') AS type, 
						CONCAT(UPPER(LEFT(registration.patient, 1)), SUBSTRING(registration.patient, 2)) AS patientName, 
						CONCAT(UPPER(LEFT(registration.gender, 1)), SUBSTRING(registration.gender, 2)) AS gender ,
						branch.name as branch_name,
						pat.id as patId,
						pat.assign_date as therapy_date
					FROM patient_assign_therapies as pat
					LEFT JOIN patient ON patient.id = pat.patient_id
					LEFT JOIN registration 
						ON registration.uhid = patient.uhid 
					LEFT JOIN branch 
						ON branch.id = patient.branch_id 
					WHERE pat.complete_date IS {$completeDate} NULL 
						{$where}
					AND pat.assign_date >= '{$dateRange['start_date']}'	AND pat.assign_date <= '{$dateRange['end_date']}'
					ORDER BY patient.uhid DESC, patient.created_at DESC 
					LIMIT {$length} OFFSET {$start}";
		$data = $this->slave->query($sql)->result_array();
		return $data;
	}

	function countAssign($session, $request){
		$where = $this->pendingConduction($session, $request);
		$currentDate = date('Y-m-d');
		$dateRange = $this->dateRangeFilter($request);
		$length = max(1, (int) $request['length']);
		$start  = max(0, (int) $request['start']);

		$completeDate = '';
		if($request['status'] == 'complete' ){
			$completeDate = 'NOT';
		}

		$sql = "SELECT  COUNT(*) as total
					FROM patient_assign_therapies as pat
					LEFT JOIN patient ON patient.id = pat.patient_id
					WHERE pat.complete_date IS {$completeDate} NULL 
						{$where}
					AND pat.assign_date >= '{$dateRange['start_date']}'	AND pat.assign_date <= '{$dateRange['end_date']}'
		";
		$data = $this->slave->query($sql)->row()->total;
		return $data;
	}

	function assignServicesList($id, $patientId, $status = ''){
		$this->db->select('
						patl.*,
						patient_services.therapist_id,
						patient_services.time_slot as start_date,
						TIMESTAMPDIFF(MINUTE, patient_services.time_slot, patient_services.end_time) as duration,
						patient_services.room,
						patient_services.doctor_remark,
						patient_services.service_name
						
					')
					->from('patient_assign_therapies')
					->join('patient_assign_therapies_list as patl', 'patl.patient_assign_therapy_id = patient_assign_therapies.id', 'left')
					->join('patient_services', 'patient_services.id = patl.patient_service_id', 'left')
					->where('patient_assign_therapies.id', $id);

					if(getBranch() > 0 ){
						if($status == 'complete' ){
							$this->db->where('patient_assign_therapies.complete_date IS NOT NULL', null, false);
						}else{
							$this->db->where('patient_assign_therapies.complete_date IS NULL', null, false);
						}
					}else{
						$this->db->select('room.room_number, users.name as therapiestName')
						->join('users', 'users.id = patient_services.therapist_id', 'left')
						->join('room', 'patient_services.room = room.id', 'left');
					}
		$data =	$this->db->where('patient_assign_therapies.patient_id', $patientId)
					->get()->result();

		// if(__superAdmin()){
		// 	pre($this->db->last_query());
		// }

		return $data;
	}

	function removeAssignTherapy($old, $new){
		if (empty($old)) {
			return true;
		}

		$newPatientServiceIds = (array) ($new['patient_service_id'] ?? []);
		$deleteOldTherapy = array_filter($old, function($value) use($newPatientServiceIds){
			return !in_array($value->patient_service_id, $newPatientServiceIds);
		});

		foreach($deleteOldTherapy as $value){
			$this->db->where('patient_service_id', $value->patient_service_id)->delete('patient_assign_therapies_list');
			$this->db->where('id', $value->patient_service_id)->delete('patient_services');
		}
	}

	function completePendingTherapy($GET){
		$this->db->insert('patient_assign_therapies',[
			'patient_id'   => $GET['patient_id'],
			'uhid' 		   => $GET['uhid'],
			'assign_date'  => date('Y-m-d', strtotime($GET['therapy_date'])),
			'complete_date'=> date('Y-m-d')
		]);
	}

	function assignTherapyDayExport($GET){
		$startDate = date('Y-m-d 00:00:00');
		$endDate = date('Y-m-d 23:59:59');
		if (!empty($GET['startDate'])) {
			$startDate = date('Y-m-d 00:00:00', strtotime($GET['startDate']));
		}
		if (!empty($GET['endDate'])) {
			$endDate = date('Y-m-d 23:59:59', strtotime($GET['endDate']));
		}

		$this->slave->select('ps.*, registration.patient as patientName, registration.gender, users.id as therapist_id, users.name as therapist_name, users.emp_id as therapist_emp_id, branch.name as branch_name, services.duration, therapy_room.room_number, groups.name as groupName, addedBy.name as addedByName, doctor.name as doctorName, doctor.emp_id as doctorJsId, pat.assign_date, patl.complete_date, pat.assign_date as therapy_date')
			->where('pat.assign_date >=', $startDate)
			->where('pat.assign_date <=', $endDate)
			->join('patient_assign_therapies_list as patl', 'patl.patient_assign_therapy_id = pat.id', 'left')
			->join('patient_services as ps', 'ps.id = patl.patient_service_id', 'left')
			->join('users', 'users.id = ps.therapist_id', 'left')
			->join('users as addedBy', 'addedBy.id = ps.added_by', 'left')
			->join('branch', 'branch.id = ps.branch_id', 'left')
			->join('services', 'services.id = ps.service_id', 'left')
			->join('doctor', 'doctor.id = ps.doctor_id', 'left')
			->join('registration', 'registration.uhid = ps.uhid', 'left')
			->join('therapy_room', 'therapy_room.id = ps.room', 'left')
			->join('groups', 'groups.id = ps.group_id', 'left');

		$result = $this->slave->get('patient_assign_therapies as pat')->result_array();
		$db_error = $this->slave->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function getServiceTracker(){
        $branchId= getBranch();
		if($branchId > 0){
			$this->slave->where('branch_id', $branchId);
		}
        $this->slave->where('services.main_category', 'Panchakarma');
        $this->slave->where('is_active', 'Y');
        $this->slave->where('is_product_mapped', 'Y');
        $this->slave->order_by('id', 'desc');
        $result = $this->slave->get('services')->result_array();
        $db_error = $this->slave->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

	function getUsersTherapist(){
		$branchId = getBranch();
		 if($branchId>0){
		 $this->slave->where('branch_id',$branchId);
		}
		$this->slave->where('group_id', 9);
        $this->slave->where('status', 'active');
		$this->slave->order_by('id', 'desc');
        $result = $this->slave->get('users')->result_array();
		$db_error = $this->slave->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function patientTherapyRoom($data){
		$result = $this->slave->where_in('gender_category', ['both', strtolower($data['details']['gender'])])
			->where(['branch_id' => getBranch() ])->get('therapy_room')->result();
		$db_error = $this->slave->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	function therapyRollBack($GET){

		if($GET['patid']){
			$therapies = $this->CI->db->where(['patient_assign_therapy_id' => $GET['patid']])->get('patient_assign_therapies_list')->result();
			foreach($therapies as $key => $value){
				$this->CI->db->where('invoice_id IS NULL', null, false)
				->where(['id' => $value->patient_service_id])->update('patient_services', [
					'status' => 'pending'
				]);	
			}
		}

		$this->CI->db->where(['id' => $GET['patid']])->update('patient_assign_therapies', [
			'complete_date' => null
		]);
		$this->CI->db->where(['patient_assign_therapy_id' => $GET['patid'] ])->update('patient_assign_therapies_list', [
			'complete_date' => 0
		]);
		$db_error = $this->CI->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	}

	function ipdPatientPanel($session, $GET){
		$result = $this->slave->select('patient_panel')->where('uhid', $GET['columns'][2]['search']['value'])
			->where('status', 'active')
			->get('patient')->row();
		$db_error = $this->slave->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

}