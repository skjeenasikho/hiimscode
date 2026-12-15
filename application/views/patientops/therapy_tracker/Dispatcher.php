<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dispatcher
{
    private $CI;
	private $clinicGroup;


    public function __construct($CI)
    {
        $this->CI = $CI;
        $this->CI->load->model(['Services_model', 'users_model', 'Patient_model', 'Therapy_model', 'Branch_model']);
        $this->CI->load->library(['form_validation']);
        require_once APPPATH . 'views/patientops/therapy_tracker/Model.php';
        $this->model = new Model($this->CI);
		$this->clinicGroup = [13, 14, 16, 34];
    }

	public function run($action)
	{

		if (!is_string($action) || in_array($action, ['run', '__construct'], true) || !is_callable([$this, $action])){
			show_404();
			return;
		}
		return $this->{$action}();
	}

    public function list()
    {   
		if( getBranch() == 0 ){
			$data['allBranch'] = $this->CI->Branch_model->get_all_branch();
		}
		$layout = 'admin';
		if(in_array(_allSession('group_id'), $this->clinicGroup)){
			$layout = 'clinic';
		}
        $data['_view'] = 'patientops/therapy_tracker/index';
        $this->CI->load->view("layouts/{$layout}/body", $data);
    }

    public function datatableList()
    {
        $session = _allSession();
		
		switch ($_GET['status'] ?? '') {
			case 'complete':
				$patient = $this->model->assign($session, $_GET);
				$totalRecord = $this->model->countAssign($session, $_GET);
				$statusBadge = "<span class='badge badge-success'>Complete</span>";
				break;
			case 'assign':
				$patient = $this->model->assign($session, $_GET);
				$totalRecord = $this->model->countAssign($session, $_GET);
				$statusBadge = "<span class='badge badge-info'>Assign</span>";
				break;
			default:
				$patient = $this->model->pending($session, $_GET);
				$totalRecord = $this->model->countPending($session, $_GET);
				$statusBadge = "<span class='badge badge-primary' style='color: #004085;
						background-color: #cce5ff;
						border-color: #b8daff;'>Pending</span>";
				break;
		}

		$result = $data = [];
		if( $patient ){
			foreach($patient as $key => $value){
				$result[$value['id']][] = $value;
			}
			foreach ($result as $key => $parentValue) {
				foreach($parentValue as $value){
					
					$baseUrl = base_url('/');
					$patid   = $value['patId']??'';

					$discharge = ($value['discharge_date'])? "<i data-patient_id='{$value['id']}' data-uhid='{$value['uhid']}' data-doctor_id='{$value['doctor_id']}' data-patient_name='{$value['patientName']}' data-patid='{$patid}' data-gender='{$value['gender']}' data-status='{$_GET['status']}' data-therapy_date='{$value['therapy_date']}' class='btn fa fa-check-square js-discharge-confirm cursor-pointer' aria-hidden='true' style='font-size: 14px;'></i>": '';
					if($_GET['status'] == 'complete' && in_array(_allSession('id'), ['509', '111']) ){
						$discharge .= "<i data-patient_id='{$value['id']}' data-uhid='{$value['uhid']}' data-patid='{$patid}' data-therapy_date='{$value['therapy_date']}' class='btn fa fa-undo therapyRollBack cursor-pointer' aria-hidden='true' style='font-size: 14px;'></i>";
					}

					$data[]  = [
						($value['id']),
						$value['branch_name'], 
						$value['uhid'], 
						$value['patientName'], 
						$value['gender'], 
						$value['type'], 
						"<a href='#' class='addTherapyPopUp' data-patient_id='{$value['id']}' data-uhid='{$value['uhid']}' data-doctor_id='{$value['doctor_id']}' data-patient_name='{$value['patientName']}' data-patid='{$patid}' data-gender='{$value['gender']}' data-status='{$_GET['status']}' data-therapy_date='{$value['therapy_date']}' >{$statusBadge}</a>",
						$value['therapy_date'],
						$discharge
					];
				}
			}
		}
		
		
		$json_data = [
			"draw"            => intval( $_GET['draw'] ),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data,
			"message"         => empty($data) ? $this->checkingTherapyPatient($session, $_GET) : ""
		];
		echo json_encode($json_data);
    }

	function checkingTherapyPatient($session, $GET){
		$baseUrl = base_url('/');
		$message = "";

		$checkStatusByPatient = [
			'assign'   => 'assign', 
			'complete' => 'assign',
			'pending'  => 'pending'
		];

		if(isset($GET['columns'][2]['search']['value']) && !empty($GET['columns'][2]['search']['value'])){
			foreach($checkStatusByPatient as $status => $method){
				$GET['status'] = $status;		
				$patient = $this->model->$method($session, $GET);
				if($patient){
					$baseUrl = base_url("patientops/tracker/list?status={$status}");
					$title = ucfirst($status);
					return "This patient is currently active in an {$status}. Please go to the <a href='{$baseUrl}'>{$title}</a> to view details.";	
				}
			}

			$patient = $this->model->ipdPatientPanel($session, $GET);
			if(isset($patient->patient_panel)){
				if(!$patient->patient_panel){
					return "This patient's panel could not be found. Please contact support for assistance.";
				}elseif($patient->patient_panel != 'NORMAL'){
					return "This patient is in the {$patient->patient_panel} panel, so therapy cannot be added. Please contact support for more information.";
				}
			}
		}

		
	}

    public function addTherapyTraker()
    {	
		$a = microtime(true);
        $data = [];
        $data['details'] = $_GET??'';

		if(!empty($_GET['patid'])){
        	$data['assignTherapies'] = $this->model->assignServicesList(
        		$_GET['patid'],
        		$_GET['patient_id'] ?? 0,
				$data['details']['status'] ?? ''
        	);
        }

		if(getBranch() > 0 ){
			$data['room'] = $this->model->patientTherapyRoom($data);
			$data['therapy'] = $this->model->getServiceTracker();
			$data['therapist'] = $this->model->getUsersTherapist();
		}
		$layout = ($_GET['status'] == 'complete' || !getBranch() )? 'completeTherapyTracker': 'addTherapyTracker';
		$this->CI->load->view("patientops/therapy_tracker/{$layout}", $data);
    }

	public function saveTherapyTraker()
	{
		if ($this->CI->input->method(TRUE) === 'POST') {

			$rules = [
				['field' => 'uhid', 'label' => 'Patient UHID', 'rules' => 'required'],
				['field' => 'room', 'label' => 'Therapy Room', 'rules' => 'required'],
			];

			$this->CI->form_validation->set_rules($rules);
			$errors = [];
			$therapyIds   = $this->CI->input->post('therapy_id')   ?: [];
			$therapistIds = $this->CI->input->post('therapist_id') ?: [];
			$startTimes   = $this->CI->input->post('start_time')   ?: [];
			$endTimes     = $this->CI->input->post('end_time')     ?: [];
			$patientServiceIds = $this->CI->input->post('patient_service_id') ?: [];
			$assignmentId = trim((string) ($this->CI->input->post('patid') ?? ''));

			$therapyIds   = (array) $therapyIds;
			$therapistIds = (array) $therapistIds;
			$startTimes   = (array) $startTimes;
			$endTimes     = (array) $endTimes;
			$patientServiceIds = (array) $patientServiceIds;

			$countArray = count($therapyIds);

			if ($countArray === 0) {
				$errors['therapy_rows'] = "At least one therapy row is required.";
			}
			for ($i = 0; $i < $countArray; $i++) {
				if (!isset($therapyIds[$i]) || trim($therapyIds[$i]) === '') {
					$errors["therapy_id_$i"] = "Therapy is required";
				}
				if (!isset($therapistIds[$i]) || trim($therapistIds[$i]) === '') {
					$errors["therapist_id_$i"] = "Therapist is required";
				}
				if (!isset($startTimes[$i]) || trim($startTimes[$i]) === '') {
					$errors["start_time_$i"] = "Start Time is required";
				}
				if (!isset($endTimes[$i]) || trim($endTimes[$i]) === '') {
					$errors["end_time_$i"] = "End Time is required";
				}
			}

			$formValid = $this->CI->form_validation->run();
			if (!$formValid || !empty($errors)) {
				echo json_encode([
					'status'  => false,
					'heading' => 'Error',
					'icon'    => 'error',
					'errors'  => array_merge($this->CI->form_validation->error_array(), $errors),
				]);
				return false;
			}



			if (isset($_POST['patid']) && $_POST['patid']) {
				$assignList = $this->model->assignServicesList($_POST['patid'], $_POST['patient_id']);
				$this->model->removeAssignTherapy($assignList, $_POST);
			}

			$param = htmlEscape($_POST);
			$patient_data = $this->CI->Patient_model->get_patient_details($param['patient_id']);
			if (empty($patient_data)) {
				echo json_encode([
					'status' => false,
					'heading' => 'Error',
					'icon' => 'error',
					'errors' => ['patient_id' => 'Patient record was not found.']
				]);
				return false;
			}


			$therapy = $this->model->services($param['therapy_id']);
			$therapy = array_column($therapy, null, 'id');
			$serviceRows = [];
			for ($i = 0; $i < $countArray; $i++) {
				if($param['patient_service_id'][$i]){
					continue;
				}
				$serviceId = (int) $param['therapy_id'][$i];
				if (!isset($therapy[$serviceId])) {
					echo json_encode([
						'status' => false,
						'heading' => 'Error',
						'icon' => 'error',
						'errors' => ["therapy_id_$i" => 'Selected therapy was not found.']
					]);
					return false;
				}

				$batchData = [
					'doctor_id' => $param['doctor_id'],
					'time_slot' => date('Y-m-d H:i:s', strtotime($param['start_time'][$i])),
					'service_category' => 'SERVICE',
					'service_id'       => $serviceId,
					'therapist_id'     => $param['therapist_id'][$i],
					'doctor_remark'    => $param['remark'],
					'added_by'         => _allSession('id'),
					'group_id'         => _allSession('group_id'),
					'patient_id'       => $patient_data['id'],
					'uhid'             => $patient_data['uhid'],
					'branch_id'        => $patient_data['branch_id'],
					'status'           => 'pending',
					'patient_type'     => $patient_data['type'],
					'room'             => $param['room'],
					'track'            => 1, 
					'end_time'         => date('Y-m-d H:i:s', strtotime($param['start_time'][$i] . " +{$param['end_time'][$i]} minutes")),
					'product_id'         => $therapy[$serviceId]['product_id'],
					'service_subcategory'=> $therapy[$serviceId]['sub_category'],
					'service_name'       => $therapy[$serviceId]['name'],
					'service_price'      => $therapy[$serviceId]['price'],
					'prodcode'           => $therapy[$serviceId]['prodcode'],
					'hsn_code'           => $therapy[$serviceId]['hsn_code'],
				];
				$serviceRows[] = [
					'patient_service_id' => $patientServiceIds[$i] ?? '',
					'service_id' => $serviceId,
					'data' => $batchData
				];
			}

			$serviceWithId = [];
			foreach ($serviceRows as $serviceRow) {
				$patientServiceId = $this->model->addPatientServices($serviceRow['data']);
				$serviceWithId[$patientServiceId] = $serviceRow['service_id'];
			}

			$assignData = [
				'patient_id'    => $patient_data['id'],
				'uhid'          => $patient_data['uhid'],
				'assign_date'   => $param['therapy_date']
			];

            $this->model->assignTherapyToPatient($assignData, $serviceWithId, $_POST['patid']??0);
            $message = (isset($_POST['patid']) && $_POST['patid'] )? 'Therapy successfully updated.': 'Therapy successfully save.';

			if(isset($_POST['patid']) && $_POST['patid'] ){
				$assignList = $this->model->assignServicesList($_POST['patid'], $_POST['patient_id']);
				$assignmentPatientServiceIds = array_column($assignList, 'patient_service_id');
				
				if($assignList){
					foreach($assignList as $value){
						$update = [ 'room' => $param['room'], 'doctor_remark' => $param['remark'] ];
						if( in_array($value->service_id, $_POST['complete']??[] ) ){
							$update['status'] = 'completed';
							$this->CI->db
							->where('id', $value->id)
							->update('patient_assign_therapies_list', ['complete_date' => date('Y-m-d') ]);	
						}
						$this->CI->db
							->where('patient_id', $_POST['patient_id'])
							->where('id', $value->patient_service_id)
							->update('patient_services', $update);
					}

					if(count($assignList) == count($_POST['complete'])){
						$this->CI->db->where('id', $_POST['patid'])
							->update('patient_assign_therapies', ['complete_date' => date('Y-m-d') ]);	
					}

				}
			}

            echo json_encode(['status' => true, 'heading' => 'Success', 'icon' => 'success', 'message' => $message]);
            exit;
		}
        
    }

	function completePendingTherapy(){
		$GET = htmlEscape($_GET);
		$this->model->completePendingTherapy($GET);
	}

	function exportTrackerReport(){

		if ($this->CI->input->method(TRUE) === 'POST') {
			$POST = htmlEscape($_POST);
			$dates = trim((string) $this->CI->input->post('dates', TRUE));
			$dateRange  = explode(' - ', $dates, 2);
			$startDate  = date('Y-m-d', strtotime($dateRange[0]));
			$endDate    = date('Y-m-d', strtotime($dateRange[1]));
			if($POST['report_type'] == 'Month_wise_Report' ){
				$this->monthWiseReport($POST + [
					'startDate' => $startDate,
					'endDate'   => $endDate
				]);
			}else{
				$this->dayWiseReport($POST + [
					'startDate' => $startDate,
					'endDate'   => $endDate
				]);
			}
			
		}
		if( getBranch() == 0 ){
			$data['allBranch'] = $this->CI->Branch_model->get_all_branch();
		}
		$data['limitDate'] =  $this->model->getLimitDate();
		$this->CI->load->view('patientops/therapy_tracker/exportTrackerReport', $data);
	}

	function monthWiseReport($POST){
		$data = $this->model->exportTrackerReport([
						'branch_id' => $POST['branch_id'],
						'startDate' => $POST['startDate'],
						'endDate' => $POST['endDate']
					]);
		$branchWiseData = [];
		if(!$data){
			_setAlert('No records found matching your selected filters.', 1);
		}

		foreach ($data as $value) {
			$key = $value->branch_id;
			$branchWiseData[$key]['month']  = date('M', strtotime($POST['startDate']));
			$branchWiseData[$key]['branch'] = $value->branch_name;
			$branchWiseData[$key][$value->status] = $value->therapy_count ?? 0;
			$branchWiseData[$key]['total'] =
				($branchWiseData[$key]['pending'] ?? 0) +
				($branchWiseData[$key]['assign'] ?? 0) +
				($branchWiseData[$key]['complete'] ?? 0);
		}

		$filename = 'therapy_tracker_branch_wise_' . date('Ymd_His') . '.csv';
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		$output = fopen('php://output', 'w');

		fputcsv($output, [
			'Month',
			'Branch',
			'Pending',
			'Assign',
			'Complete',
			'Total'
		]);
			
		foreach ($branchWiseData as $row) {
			fputcsv($output, [
				$row['month'],
				$row['branch'],
				$row['pending'] ?? 0,
				$row['assign'] ?? 0,
				$row['complete'] ?? 0,
				$row['total'] ?? 0,
			]);
		}
		fclose($output);
		exit;
	}

	function dayWiseReport($GET){
		
		if($GET['branch_id']){
			$GET['columns'][1]['search']['value'] = $GET['branch_id'];
		}
		if($GET['dates']){
			$GET['columns'][7]['search']['value'] = $GET['startDate']."__".$GET['endDate'];
		}
		$GET['length'] = false;

		$pending = $this->model->pending(_allSession(), $GET);
		$assignDate = $this->model->assignTherapyDayExport($GET);
		$mergeData = array_merge($pending, $assignDate);

		$filename = "therapy_exports.csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");
		$output = fopen("php://output", "w");

		$header = [ 'Branch', "Patient Name", "Patient UHID", "Gender", 'Dr. Name', "Dr. JS ID", "Therapy",
					"Therapy Price", "Therapist", "Therapist ID", "Therapy Room", "Start Time", "End Time",
					"Status", "Assign Date", "Complete Date", "Added By", "Role", "Created Date"
				];
		fputcsv($output, $header);

		$data = [];
		if($mergeData){
			foreach($mergeData as $key => $value){
				$data[$value['uhid']][] = $value;
			}
			//pre($data);die;

			foreach($data as $key => $value){
				foreach($value as $row){
					fputcsv($output, [
						$row['branch_name'],
						$row['patientName'],
						$row['uhid'],
						$row['gender'],
						$row['doctorName']??'',
						$row['doctorJsId']??'',
						$row['service_name']??'',
						$row['service_price']??'',
						$row['therapist_name']??'',
						$row['therapist_emp_id']??'',
						$row['room_number']??'',
						isset($row['time_slot']) ?date('H:i', strtotime($row['time_slot'])): '',
						isset($row['end_time'])
							? (!empty($row['end_time'])
								? date('H:i', strtotime($row['end_time']))
								: date('H:i', strtotime($row['time_slot'] . " +" . $row['duration'] . " minutes"))
							)
							: '',
						(isset($row['assign_date'])) ? (($row['assign_date'] && !$row['complete_date'] )? 'Assign': 'Complete') : 'Pending',
						isset($row['assign_date'])? $row['assign_date'] : '',
						$row['complete_date']??'',
						$row['addedByName']??'',
						$row['groupName']??'',
						date('Y-m-d', strtotime($row['therapy_date']))
					]);

				}
			}

		}
		fclose($output);
		exit;

	}

	function therapyRollBack(){
		$GET = htmlEscape($_GET);
		$this->model->therapyRollBack($GET);
	}

}