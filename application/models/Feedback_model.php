<?php

class Feedback_model extends CI_Model
{
	protected $therapy_feedback = 'therapy_feedback';

	function __construct()
	{
		parent::__construct();
	}

	// get all Therapy data 
	function get_therapy_feedback_list($GET, $therapiest = '')
	{
		$this->db->select('therapy_feedback.*, registration.patient as patientName, branch.name as branchName, therapist.name as therapistName, therapist.emp_id as therapist_emp_id,  doctor.name as doctorName, doctor.emp_id as doctorJsId');
		if ($therapiest) {
			$this->db->select("AVG(rating) as ratingAvg");
			$this->db->select("COUNT(therapy_id) as total_therapy");
		}
		$this->db->join('registration', 'registration.uhid = therapy_feedback.uhid');
		$this->db->join('patient', 'patient.id = therapy_feedback.patient_id', 'left');
		$this->db->join('doctor', 'doctor.id = patient.doctor_id', 'left');
		$this->db->join('branch', 'branch.id = therapy_feedback.branch_id');
		$this->db->join('users as therapist', 'therapist.id = therapy_feedback.therapist_id', 'left');
		$startDate = date('Y-m-d 00:00:00', strtotime('-3 days'));
		$endDate = date('Y-m-d 23:59:59', strtotime('now'));
		if (isset($GET['date'])) {
			$dateSerach = explode('__', $GET['date']);
			$startDate = date('Y-m-d 00:00:00', strtotime($dateSerach[0]));
			$endDate = date('Y-m-d 23:59:59', strtotime($dateSerach[1]));
		}
		$this->db->group_start();
		$this->db->where('therapy_feedback.created_at >=', $startDate);
		$this->db->where('therapy_feedback.created_at <=', $endDate);
		$this->db->group_end();
		if (isset($GET['branch_id']) && $GET['branch_id']) {
			$this->db->where('therapy_feedback.branch_id', $GET['branch_id']);
		}

		if ($therapiest) {
			$this->db->where('therapy_feedback.therapist_id >', 0);
			$this->db->group_by('therapy_feedback.therapist_id');
		}

		$this->db->order_by('therapy_feedback.id', 'desc');
		$result = $this->db->get('therapy_feedback')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	// Details
	function get_therapy_details($id)
	{
		$result = $this->db->get_where('therapy_feedback', array('id' => $id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	// update
	function update_therapy_feedback($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('therapy_feedback', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}


	// get all Discharge data 
	function get_discharge_feedback_list($GET)
	{

		$this->db->select('discharge_feedbacks.*, registration.patient as patientName, branch.name as branchName');
		$this->db->join('patient', 'patient.id = discharge_feedbacks.patient_id');
		$this->db->join('registration', 'registration.uhid = discharge_feedbacks.uhid');
		$this->db->join('branch', 'branch.id = patient.branch_id');
		$startDate = date('Y-m-d 00:00:00', strtotime('-3 days'));
		$endDate = date('Y-m-d 23:59:59', strtotime('now'));
		if (isset($GET['date'])) {
			$dateSerach = explode('__', $GET['date']);
			$startDate = date('Y-m-d 00:00:00', strtotime($dateSerach[0]));
			$endDate = date('Y-m-d 23:59:59', strtotime($dateSerach[1]));
		}
		$this->db->group_start();
		$this->db->where('discharge_feedbacks.created_at >=', $startDate);
		$this->db->where('discharge_feedbacks.created_at <=', $endDate);
		$this->db->group_end();
		if (isset($GET['branch_id']) && $GET['branch_id']) {
			$this->db->where('patient.branch_id', $GET['branch_id']);
		}
		//$this->db->order_by('discharge_feedbacks.id', 'desc');
		$result = $this->db->get('discharge_feedbacks')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/* OPD feedback */

	function get_opd_feedback_list($GET)
	{

		$this->db->select('opd_feedback.*, registration.patient as patientName, branch.name as branchName');
		$this->db->join('appointment', 'appointment.id = opd_feedback.patient_id');
		$this->db->join('registration', 'registration.uhid = opd_feedback.uhid');
		$this->db->join('branch', 'branch.id = appointment.branch_id');
		$startDate = date('Y-m-d 00:00:00', strtotime('-3 days'));
		$endDate = date('Y-m-d 23:59:59', strtotime('now'));
		if (isset($GET['date'])) {
			$dateSerach = explode('__', $GET['date']);
			$startDate = date('Y-m-d 00:00:00', strtotime($dateSerach[0]));
			$endDate = date('Y-m-d 23:59:59', strtotime($dateSerach[1]));
		}
		$this->db->group_start();
		$this->db->where('opd_feedback.created_at >=', $startDate);
		$this->db->where('opd_feedback.created_at <=', $endDate);
		$this->db->group_end();
		if (isset($GET['branch_id']) && $GET['branch_id']) {
			$this->db->where('appointment.branch_id', $GET['branch_id']);
		}
		$this->db->order_by('opd_feedback.id', 'desc');
		$result = $this->db->get('opd_feedback')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	// Discharge Details
	function get_discharge_details($id)
	{
		$result = $this->db->get_where('discharge_feedback', array('id' => $id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	//Discharge update
	function update_discharge_feedback($id, $params)
	{
		$this->db->where('id', $id);
		$status = $this->db->update('discharge_feedback', $params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	/** Get all discharge
	 *
	 */
	function get_csv_export_discharge()
	{
		$this->db->select('discharge_feedback.p_uhid,discharge_feedback.patient_id,discharge_feedback.patient_name,discharge_feedback.address,discharge_feedback.created_at,discharge_feedback.medical_system,discharge_feedback.staff_behavior,discharge_feedback.kidney_patient,discharge_feedback.DIP_diet,discharge_feedback.morning_yoga,discharge_feedback.tub_therapy_kp,discharge_feedback.hospital_environment,discharge_feedback.hospitality_stays,discharge_feedback.patient_treatment,discharge_feedback.across_india');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('discharge_feedback')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/** Get all therapy
	 *
	 */
	function get_csv_export_therapy()
	{
		$this->db->select('therapy_feedback.p_uhid,therapy_feedback.therapy_id,therapy_feedback.therapy_name,therapy_feedback.experience,therapy_feedback.rating,therapy_feedback.comment');
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('therapy_feedback')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	/**
	 * Get data from patient_feedback acc. to type
	 */

	public function patient_feedback(array $filters = [], $count = false)
	{
		$type = trim((string) ($filters['type'] ?? ''));

		if ($type === '') {
			throw new InvalidArgumentException('Feedback type is required.');
		}

		$branchId = (int) getBranch();

		// Select one visit per UHID to prevent duplicate feedback rows.
		$visitTable = $type === 'opd' ? 'appointment' : 'patient';

		$this->db
			->select('pf.*, reg.patient AS patient_name, b.name AS branch_name')
			->from('patient_feedback pf')
			->join('registration reg', 'reg.uhid = pf.uhid', 'left')
			->join(
				$visitTable . ' visit',
				'visit.id = pf.patient_id',
				'left'
			)
			->join('branch b', 'b.id = visit.branch_id', 'left')
			->where('pf.feedback_type', $type);

		// Always enforce the logged-in branch.
		if ($branchId > 0) {
			$this->db->where('visit.branch_id', $branchId);
		} elseif (!empty($filters['branch_id'])) {
			$this->db->where('visit.branch_id', (int) $filters['branch_id']);
		}

		$dateRange = trim((string) ($filters['date'] ?? ''));

		if ($dateRange !== '') {
			$dates = explode(' - ', $dateRange);

			if (count($dates) !== 2) {
				throw new InvalidArgumentException('Invalid date range.');
			}

			$parseDate = static function ($value) {
				$value = trim($value);

				// Supports both machine dates and your datepicker display.
				foreach (['Y-m-d', 'F j, Y'] as $format) {
					$date = DateTimeImmutable::createFromFormat(
						'!' . $format,
						$value
					);

					if ($date && $date->format($format) === $value) {
						return $date;
					}
				}

				throw new InvalidArgumentException('Invalid date.');
			};

			$from = $parseDate($dates[0]);
			$to = $parseDate($dates[1]);

			if ($from > $to) {
				throw new InvalidArgumentException(
					'From date cannot be after to date.'
				);
			}

			$this->db->where(
				'pf.created_at >=',
				$from->format('Y-m-d') . ' 00:00:00'
			);

			$this->db->where(
				'pf.created_at <',
				$to->modify('+1 day')->format('Y-m-d') . ' 00:00:00'
			);
		}

		$search = trim((string) ($filters['search_text'] ?? ''));

		if ($search !== '') {
			$this->db
				->group_start()
					->like('reg.patient', $search)
					->or_like('pf.uhid', $search)
					->or_like('b.name', $search)
				->group_end();
		}

		if ($count) {
			return (int) $this->db->count_all_results();
		}

		$this->db->order_by('pf.created_at', 'DESC');

		if (isset($filters['length'])) {
			$length = max(1, min(100, (int) $filters['length']));
			$start = max(0, (int) ($filters['start'] ?? 0));

			$this->db->limit($length, $start);
		}

		return $this->db->get()->result_array();
	}
}
