<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Feedback extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url', 'comman_helper', 'template_helper'));
		$this->load->database();
		$this->load->model('Feedback_model');
		$this->load->model('Branch_model');
		if (! $this->session->userdata('validated')) {
			redirect('admin/login/index');
		}
	}

	// therapy Feedback
	function therapy()
	{
		$GET = $_GET;
		$data['feedback'] = $this->Feedback_model->get_therapy_feedback_list($GET);
		$data['branch'] = [];
		if (!getBranch()) {
			$data['branch'] = $this->Branch_model->get_all_branch();
		}
		$data['_view'] = 'admin/feedback/therapy';
		$this->load->view('layouts/admin/body', $data);
	}

	function therapyFeedbackExport()
	{
		$GET = htmlEscape($_GET);
		$data = $this->Feedback_model->get_therapy_feedback_list($GET);
		$name = $GET['date'];
		if (!$name) {
			$name = date('Y-m-d', strtotime('-3 days')) . "_" . date('Y-m-d', strtotime('now'));
		}
		$filename = "therapyFeedback_{$name}.csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");
		$output = fopen("php://output", "w");
		$header = [
			'Branch',
			"Rating",
			"Patient Name",
			"UHID",
			'Dr. Name',
			'Dr. JS ID',
			"Therapy",
			"Therapist",
			"Therapist ID",
			"Therapy Date",
			"Question",
			"Answer",
			"Channel",
			"Comment",
			"Created Date"
		];
		fputcsv($output, $header);
		foreach ($data as $row) {
			$answer = json_decode($row['answer'], true);
			$answerList = implode(", ", array_map(
				function ($k, $v) {
					return str_replace(['_', 'slash'], [' ', '/'], $k) . ":" . ucfirst($v);
				},
				array_keys($answer),
				$answer
			));
			fputcsv($output, [
				$row['branchName'],
				$row['rating'],
				$row['patientName'],
				$row['uhid'],
				$row['doctorName'],
				$row['doctorJsId'],
				$row['therapy'],
				$row['therapistName'],
				$row['therapist_emp_id'],
				$row['therapy_date'],
				$row['question'],
				$answerList,
				($row['channel']) ? 'Whatsapp' : 'SMS',
				$row['comment'],
				date('Y-m-d', strtotime($row['created_at']))
			]);
		}
		fclose($output);
		exit;
	}

	function therapiestRatingReport()
	{
		$GET = htmlEscape($_GET);
		$data = $this->Feedback_model->get_therapy_feedback_list($GET, 'therapiest');
		$name = $GET['date'];
		if (!$name) {
			$name = date('Y-m-d', strtotime('-3 days')) . "_" . date('Y-m-d', strtotime('now'));
		}
		$filename = "therapiestRating_{$name}.csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");
		$output = fopen("php://output", "w");
		$header = [
			'Therapiest',
			"Barnch",
			"Rating",
			"Total Therapy"
		];
		fputcsv($output, $header);
		foreach ($data as $row) {
			fputcsv($output, [
				$row['therapistName'],
				$row['branchName'],
				round($row['ratingAvg']),
				$row['total_therapy']
			]);
		}
		fclose($output);
		exit;
	}

	// get Detail
	function therapy_details($id)
	{
		$data['therapy'] = $this->Feedback_model->get_therapy_details($id);
		$data['id'] = $id;
		$data['_view'] = 'admin/feedback/therapy_details';
		$this->load->view('layouts/admin/body', $data);
	}

	//  save
	function save($id = -1)
	{
		$params = array(
			'status' => html_escape($this->input->post('status')),
		);

		//update		
		if (isset($id) && $id > 0) {
			$data['therapy'] = $this->Feedback_model->get_therapy_details($id);
			if (isset($_POST) && count($_POST) > 0) {
				$this->Feedback_model->update_therapy_feedback($id, $params);
				$this->session->set_flashdata('success', ' updated successfully');
				redirect('admin/feedback/therapy');
			}
		}
	}

	// Discharge Feedback
	function discharge()
	{
		$GET = htmlEscape($_GET);
		$data['feedback'] = $this->Feedback_model->get_discharge_feedback_list($GET);
		$data['branch'] = [];
		if (!getBranch()) {
			$data['branch'] = $this->Branch_model->get_all_branch();
		}
		$data['_view'] = 'admin/feedback/discharge';
		$this->load->view('layouts/admin/body', $data);
	}

	function dischargeFeedbackExport()
	{
		$GET = htmlEscape($_GET);
		$data = $this->Feedback_model->get_discharge_feedback_list($GET);
		$name = $GET['date'];
		if (!$name) {
			$name = date('Y-m-d', strtotime('-3 days')) . "_" . date('Y-m-d', strtotime('now'));
		}
		$filename = "dischargeFeedback_{$name}.csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");
		$output = fopen("php://output", "w");
		$header = [
			'Branch',
			"Rating",
			"Patient Name",
			"UHID",
			"Question",
			"Answer",
			"Overall Rating",
			"Channel",
			"Comment",
			"Created Date"
		];
		fputcsv($output, $header);
		foreach ($data as $row) {
			$answer = json_decode($row['answer'], true);
			$answerList = implode(", ", array_map(
				function ($k, $v) {
					return $k . ":" . $v;
				},
				array_keys($answer),
				$answer
			));
			fputcsv($output, [
				$row['branchName'],
				$row['rating'],
				$row['patientName'],
				$row['uhid'],
				$row['question'],
				$answerList,
				$row['overallRating'],
				($row['channel']) ? 'Whatsapp' : 'SMS',
				$row['comment'],
				date('Y-m-d', strtotime($row['created_at']))
			]);
		}
		fclose($output);
		exit;
	}

	// get Detail
	function discharge_details($id)
	{
		$data['discharge'] = $this->Feedback_model->get_discharge_details($id);
		// print_r($data['discharge']);
		// die;
		$data['id'] = $id;
		$data['_view'] = 'admin/feedback/discharge_details';
		$this->load->view('layouts/admin/body', $data);
	}

	//  Discharge save
	function discharge_save($id = -1)
	{
		$params = array(
			'status' => html_escape($this->input->post('status')),
		);

		//update		
		if (isset($id) && $id > 0) {
			$data['discharge'] = $this->Feedback_model->get_discharge_details($id);
			if (isset($_POST) && count($_POST) > 0) {
				$this->Feedback_model->update_discharge_feedback($id, $params);
				$this->session->set_flashdata('success', ' updated successfully');
				redirect('admin/feedback/discharge');
			}
		}
	}

	/** 
	 * Export discharge
	 * @param $export_type - EXCEL  type 
	 */
	function export()
	{
		$this->load->library('excel');
		$dischargeData = $this->Feedback_model->get_csv_export_discharge();
		if (!empty($dischargeData)) {
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			$objPHPExcel->getActiveSheet()->setTitle("Discharge Feedback");
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Patient Uhid');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Patient Id');
			$objPHPExcel->getActiveSheet()->SetCellValue('c1', 'Patient Name');
			$objPHPExcel->getActiveSheet()->SetCellValue('d1', 'Address');
			$objPHPExcel->getActiveSheet()->SetCellValue('e1', 'Date');
			$objPHPExcel->getActiveSheet()->SetCellValue('f1', 'Medical System of HiiMS');
			$objPHPExcel->getActiveSheet()->SetCellValue('g1', 'Staff Behavior at HIIMS');
			$objPHPExcel->getActiveSheet()->SetCellValue('h1', 'HIIMS FOR Kidney patients');
			$objPHPExcel->getActiveSheet()->SetCellValue('i1', 'Hiims DIP Diet');
			$objPHPExcel->getActiveSheet()->SetCellValue('j1', 'Daily morning yoga and meditation at HiiMS');
			$objPHPExcel->getActiveSheet()->SetCellValue('k1', 'Tub(HWI) therapy for Kidney Patients');
			$objPHPExcel->getActiveSheet()->SetCellValue('l1', 'Hospital Envirnment');
			$objPHPExcel->getActiveSheet()->SetCellValue('m1', 'Hospitality & Stays');
			$objPHPExcel->getActiveSheet()->SetCellValue('n1', 'Patient Treatment Procedures');
			$objPHPExcel->getActiveSheet()->SetCellValue('o1', 'Establishment of HiiMS Scross India');
			// set Row
			$rowCount = 2;
			foreach ($dischargeData as $element) {
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['p_uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('b' . $rowCount, $element['patient_id']);
				$objPHPExcel->getActiveSheet()->SetCellValue('c' . $rowCount, $element['patient_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('d' . $rowCount, $element['address']);
				$objPHPExcel->getActiveSheet()->SetCellValue('e' . $rowCount, $element['created_at']);
				$objPHPExcel->getActiveSheet()->SetCellValue('f' . $rowCount, $element['medical_system']);
				$objPHPExcel->getActiveSheet()->SetCellValue('g' . $rowCount, $element['staff_behavior']);
				$objPHPExcel->getActiveSheet()->SetCellValue('h' . $rowCount, $element['kidney_patient']);
				$objPHPExcel->getActiveSheet()->SetCellValue('i' . $rowCount, $element['DIP_diet']);
				$objPHPExcel->getActiveSheet()->SetCellValue('j' . $rowCount, $element['morning_yoga']);
				$objPHPExcel->getActiveSheet()->SetCellValue('k' . $rowCount, $element['tub_therapy_kp']);
				$objPHPExcel->getActiveSheet()->SetCellValue('l' . $rowCount, $element['hospital_environment']);
				$objPHPExcel->getActiveSheet()->SetCellValue('m' . $rowCount, $element['hospitality_stays']);
				$objPHPExcel->getActiveSheet()->SetCellValue('n' . $rowCount, $element['patient_treatment']);
				$objPHPExcel->getActiveSheet()->SetCellValue('o' . $rowCount, $element['across_india']);
				$rowCount++;
			}
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			header("Content-Type: application/vnd.ms-excel");
			header('Content-Disposition: attachment; filename="discharge.xlsx"');
			$objWriter->save('php://output');
		}
	}
	function therapy_export()
	{
		$this->load->library('excel');
		$therapyData = $this->Feedback_model->get_csv_export_therapy();
		if (!empty($therapyData)) {
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			$objPHPExcel->getActiveSheet()->setTitle("Therapy Feedback");
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Patient Uhid');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Therapy Id');
			$objPHPExcel->getActiveSheet()->SetCellValue('c1', 'Therapy Name');
			$objPHPExcel->getActiveSheet()->SetCellValue('d1', 'Experience');
			$objPHPExcel->getActiveSheet()->SetCellValue('e1', 'Rating');
			$objPHPExcel->getActiveSheet()->SetCellValue('f1', 'Comment');
			// set Row
			$rowCount = 2;
			foreach ($therapyData as $element) {
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['p_uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('b' . $rowCount, $element['therapy_id']);
				$objPHPExcel->getActiveSheet()->SetCellValue('c' . $rowCount, $element['therapy_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('d' . $rowCount, $element['experience']);
				$objPHPExcel->getActiveSheet()->SetCellValue('e' . $rowCount, $element['rating']);
				$objPHPExcel->getActiveSheet()->SetCellValue('f' . $rowCount, $element['comment']);
				$rowCount++;
			}
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			header("Content-Type: application/vnd.ms-excel");
			header('Content-Disposition: attachment; filename="therapy.xlsx"');
			$objWriter->save('php://output');
		}
	}

	function opdFeedback()
	{
		$GET = htmlEscape($_GET);
		$data['feedback'] = $this->Feedback_model->get_opd_feedback_list($GET);
		$data['branch'] = [];
		if (!getBranch()) {
			$data['branch'] = $this->Branch_model->get_all_branch();
		}
		$data['_view'] = 'admin/feedback/opd';
		$this->load->view('layouts/admin/body', $data);
	}

	function opdFeedbackExport()
	{
		$GET = htmlEscape($_GET);
		$data = $this->Feedback_model->get_opd_feedback_list($GET);
		$name = $GET['date'];
		if (!$name) {
			$name = date('Y-m-d', strtotime('-3 days')) . "_" . date('Y-m-d', strtotime('now'));
		}
		$filename = "opdFeedback_{$name}.csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");
		$output = fopen("php://output", "w");
		$header = [
			'Branch',
			"Rating",
			"Patient Name",
			"UHID",
			"Question",
			"Answer",
			"Overall Rating",
			"Channel",
			"Comment",
			"Created Date"
		];
		fputcsv($output, $header);
		foreach ($data as $row) {
			$answer = json_decode($row['answer'], true);
			$answerList = implode(", ", array_map(
				function ($k, $v) {
					return $k . ":" . $v;
				},
				array_keys($answer),
				$answer
			));
			fputcsv($output, [
				$row['branchName'],
				$row['rating'],
				$row['patientName'],
				$row['uhid'],
				$row['question'],
				$answerList,
				$row['overallRating'],
				($row['channel']) ? 'Whatsapp' : 'SMS',
				$row['comment'],
				date('Y-m-d', strtotime($row['created_at']))
			]);
		}
		fclose($output);
		exit;
	}

	public function patient($slug)
	{
		if (!in_array($slug, ['ipd', 'therapy', 'discharge', 'opd'])) {
			show_404();
		}

		$data['slug'] = $slug;
		$data['_view'] = 'admin/feedback/patient_feedback';
		$this->load->view('layouts/admin/body', $data);
	}

	public function patient_feedback()
	{
		$startTime = microtime(true);
		$branchId = (int) getBranch();

		$draw = max(0, (int) $this->input->get('draw'));

		$filters = [
			'start' => max(0, (int) $this->input->get('start')),
			'length' => max(
				1,
				min(100, (int) ($this->input->get('length') ?? 10))
			),
			'search_text' => trim(
				(string) $this->input->get('search_text')
			),
			'date' => trim((string) $this->input->get('date')),
			'type' => trim((string) $this->input->get('slug')),
		];

		try {
			$list = $this->Feedback_model->patient_feedback($filters);

			// Total within branch/type scope, before search and date filters.
			$totalRecord = $this->Feedback_model->patient_feedback(
				$filters,
				true
			);

			$filteredRecord = $this->Feedback_model->patient_feedback(
				$filters,
				true
			);

			$escape = static function ($value) {
				return html_escape((string) $value);
			};

			$display = static function ($value) use ($escape) {
				return $value === null || trim((string) $value) === ''
					? 'N/A'
					: $escape($value);
			};

			$data = [];

			foreach ($list as $key => $value) {
				$answerHtml = 'N/A';

				$answers = json_decode(
					(string) ($value['answer'] ?? ''),
					true
				);

				if (is_array($answers) && !empty($answers)) {
					$answerHtml = '<ul class="mb-0 pl-3">';

					foreach ($answers as $answerKey => $answerValue) {
						$label = str_replace(
							['_', 'and', 'slash'],
							[' ', '&', '/'],
							(string) $answerKey
						);

						$text = is_scalar($answerValue)
							? ucfirst((string) $answerValue)
							: json_encode(
								$answerValue,
								JSON_UNESCAPED_UNICODE
							);

						$answerHtml .= '<li>'
							. $escape(ucwords($label))
							. ' : '
							. $escape($text)
							. '</li>';
					}

					$answerHtml .= '</ul>';
				} else {
					$answerHtml = $display($value['answer'] ?? null);
				}

				$overallRating = max(
					0,
					min(5, (float) ($value['overallRating'] ?? 0))
				);

				$stars = '';

				for ($star = 1; $star <= 5; $star++) {
					$stars .= '<i class="fa fa-star'
						. ($overallRating >= $star ? ' starColor' : '')
						. '" aria-hidden="true"></i>';
				}

				$createdTimestamp = !empty($value['created_at'])
					? strtotime($value['created_at'])
					: false;

				$columns = [
					$filters['start'] + $key + 1,
				];

				if ($branchId === 0) {
					$columns[] = $display($value['branch_name'] ?? null);
				}

				$columns[] = $stars;
				$columns[] = $display($value['patient_name'] ?? null);
				$columns[] = $display($value['uhid'] ?? null);
				$columns[] = $display($value['question'] ?? null);
				$columns[] = $answerHtml;
				$columns[] = (int) ($value['channel'] ?? 0) === 1
					? 'Whatsapp'
					: 'SMS';
				$columns[] = $display($value['comment'] ?? null);
				$columns[] = $createdTimestamp !== false
					? date('d-m-Y h:i A', $createdTimestamp)
					: 'N/A';

				$data[] = $columns;
			}

			$response = [
				'draw' => $draw,
				'recordsTotal' => $totalRecord,
				'recordsFiltered' => $filteredRecord,
				'data' => $data,
				'timeTaken' => microtime(true) - $startTime,
			];
		} catch (InvalidArgumentException $e) {
			$response = [
				'draw' => $draw,
				'recordsTotal' => 0,
				'recordsFiltered' => 0,
				'data' => [],
				'error' => $e->getMessage(),
				'timeTaken' => microtime(true) - $startTime,
			];
		}

		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function export_patient_feedback()
	{
		$branchId = (int) getBranch();
		$showBranch = ($branchId === 0);

		$filters = [
			'type' => trim((string) $this->input->get('slug')),
			'search_text' => trim(
				(string) $this->input->get('search_text')
			),
			'date' => trim((string) $this->input->get('date')),
		];

		try {
			// No pagination: export every matching record.
			$records = $this->Feedback_model->patient_feedback($filters);
		} catch (InvalidArgumentException $e) {
			show_error(html_escape($e->getMessage()), 400);
			return;
		}

		$headers = ['#'];

		if ($showBranch) {
			$headers[] = 'Branch';
		}

		$headers = array_merge($headers, [
			'Overall Rating',
			'Patient Name',
			'Patient UHID',
			'Question',
			'Answer',
			'Channel',
			'Comment',
			'Created Date',
		]);

		$display = static function ($value) {
			return $value === null || trim((string) $value) === ''
				? 'N/A'
				: (string) $value;
		};

		// Prevent user-entered text from becoming an Excel formula.
		$safeCell = static function ($value) {
			$value = (string) $value;

			if (preg_match('/^[\s\x{FEFF}]*[=+\-@]/u', $value)) {
				$value = "'" . $value;
			}

			return $value;
		};

		$file = fopen('php://temp', 'w+');

		if ($file === false) {
			show_error('Unable to generate CSV.', 500);
			return;
		}

		// UTF-8 BOM for Excel.
		fwrite($file, "\xEF\xBB\xBF");
		fputcsv($file, $headers);

		foreach ($records as $key => $value) {
			$answerText = $display($value['answer'] ?? null);

			$answers = json_decode(
				(string) ($value['answer'] ?? ''),
				true
			);

			if (is_array($answers) && !empty($answers)) {
				$answerLines = [];

				foreach ($answers as $answerKey => $answerValue) {
					$label = str_replace(
						['_', 'and', 'slash'],
						[' ', '&', '/'],
						(string) $answerKey
					);

					$text = is_scalar($answerValue)
						? ucfirst((string) $answerValue)
						: json_encode(
							$answerValue,
							JSON_UNESCAPED_UNICODE
						);

					$answerLines[] = ucwords($label) . ' : ' . $text;
				}

				$answerText = implode("\n", $answerLines);
			}

			$createdTimestamp = !empty($value['created_at'])
				? strtotime($value['created_at'])
				: false;

			$row = [$key + 1];

			if ($showBranch) {
				$row[] = $display($value['branch_name'] ?? null);
			}

			// Export the numeric rating instead of HTML stars.
			$row[] = max(
				0,
				min(5, (float) ($value['overallRating'] ?? 0))
			);

			$row[] = $display($value['patient_name'] ?? null);
			$row[] = $display($value['uhid'] ?? null);
			$row[] = $display($value['question'] ?? null);
			$row[] = $answerText;

			$row[] = (int) ($value['channel'] ?? 0) === 1
				? 'Whatsapp'
				: 'SMS';

			$row[] = $display($value['comment'] ?? null);

			$row[] = $createdTimestamp !== false
				? date('d-m-Y h:i A', $createdTimestamp)
				: 'N/A';

			fputcsv($file, array_map($safeCell, $row));
		}

		rewind($file);
		$csv = stream_get_contents($file);
		fclose($file);

		$filename = 'patient_feedback_' . date('Ymd_His') . '.csv';

		$this->output->enable_profiler(false);

		return $this->output
			->set_content_type('text/csv', 'UTF-8')
			->set_header(
				'Content-Disposition: attachment; filename="' . $filename . '"'
			)
			->set_header('Cache-Control: no-store')
			->set_output($csv);
	}

	public function feedback_consolidate_report()
	{
		$params = [
			'branch_id' => 0,
			'date' => trim((string) $this->input->get('date')),
			'type' => trim((string) $this->input->get('slug'))
		];

		try {
			$this->load->model('Report_master_model');
			$result = $this->Report_master_model
				->feedback_consolidate_report(
					$params['branch_id'],
					$params
				);
		} catch (Exception $e) {
			return $this->output
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode([
					'status' => false,
					'message' => $e->getMessage()
				]));
		}

		if (empty($result['locations'])) {
			return $this->output
				->set_content_type('application/json', 'utf-8')
				->set_output(json_encode([
					'status' => false,
					'message' => 'No feedback available for export.'
				]));
		}

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$questions = $result['questions'];
		$locations = $result['locations'];

		// Existing Excel library
		$this->load->library('excel');

		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);

		$sheet = $objPHPExcel->getActiveSheet();
		$sheet->setTitle(ucfirst($params['type']) . ' Feedback Consolidated');

		$sheet->setShowGridlines(false);

		// First three headers (merge vertically)
		$sheet->mergeCells('A1:A2');
		$sheet->mergeCells('B1:B2');
		$sheet->mergeCells('C1:C2');

		$sheet->setCellValue('A1', 'Location count');
		$sheet->setCellValue('B1', 'Pt. count');
		$sheet->setCellValue('C1', 'Rating avg');

		// Dynamic question and answer headings
		$columnIndex = 3; // Zero-based: D column

		foreach ($questions as $question => $options) {

			$startColumn = $columnIndex;

			foreach (array_keys($options) as $option) {

				$sheet->setCellValueByColumnAndRow(
					$columnIndex,
					2,
					$option
				);

				$columnIndex++;
			}

			$endColumn = $columnIndex - 1;

			if ($endColumn < $startColumn) {
				continue;
			}

			$startLetter = PHPExcel_Cell::stringFromColumnIndex(
				$startColumn
			);

			$endLetter = PHPExcel_Cell::stringFromColumnIndex(
				$endColumn
			);

			// Merge question heading across answer columns
			if ($startColumn < $endColumn) {
				$sheet->mergeCells(
					$startLetter . '1:' . $endLetter . '1'
				);
			}

			$sheet->setCellValue(
				$startLetter . '1',
				$question
			);

			// Question heading: bold, centered, dark blue
			$sheet->getStyle(
				$startLetter . '1:' . $endLetter . '1'
			)->applyFromArray([
				'font' => [
					'bold' => true,
					'size' => 12,
					'color' => ['rgb' => 'FFFFFF']
				],
				'fill' => [
					'type' => PHPExcel_Style_Fill::FILL_SOLID,
					'color' => ['rgb' => '17365D']
				],
				'alignment' => [
					'horizontal' =>
						PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					'vertical' =>
						PHPExcel_Style_Alignment::VERTICAL_CENTER,
					'wrap' => true
				]
			]);
		}

		$lastColumnIndex = max(2, $columnIndex - 1);

		$lastColumn = PHPExcel_Cell::stringFromColumnIndex(
			$lastColumnIndex
		);

		// First 3 header styles
		$sheet->getStyle('A1:C2')->applyFromArray([
			'font' => [
				'bold' => true,
				'size' => 11,
				'color' => ['rgb' => 'FFFFFF']
			],
			'fill' => [
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => ['rgb' => '17365D']
			],
			'alignment' => [
				'horizontal' =>
					PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				'vertical' =>
					PHPExcel_Style_Alignment::VERTICAL_CENTER,
				'wrap' => true
			]
		]);

		// Answer headers style
		if ($lastColumnIndex >= 3) {
			$sheet->getStyle('D2:' . $lastColumn . '2')
				->applyFromArray([
					'font' => [
						'bold' => true,
						'size' => 10,
						'color' => ['rgb' => '222222']
					],
					'fill' => [
						'type' => PHPExcel_Style_Fill::FILL_SOLID,
						'color' => ['rgb' => 'DCEAF7']
					],
					'alignment' => [
						'horizontal' =>
							PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						'vertical' =>
							PHPExcel_Style_Alignment::VERTICAL_CENTER,
						'wrap' => true
					]
				]);
		}

		// Header heights
		$sheet->getRowDimension(1)->setRowHeight(50);
		$sheet->getRowDimension(2)->setRowHeight(55);

		// Location-wise data
		$rowCount = 3;

		foreach ($locations as $location) {

			$sheet->setCellValue(
				'A' . $rowCount,
				$location['location']
			);

			$sheet->setCellValue(
				'B' . $rowCount,
				(int) $location['pt_count']
			);

			$sheet->setCellValue(
				'C' . $rowCount,
				(float) $location['rating_avg']
			);

			$columnIndex = 3;

			foreach ($questions as $question => $options) {

				foreach (array_keys($options) as $option) {

					$count = $location['answers'][$question][$option] ?? 0;

					$sheet->setCellValueByColumnAndRow(
						$columnIndex,
						$rowCount,
						(int) $count
					);

					$columnIndex++;
				}
			}

			// Alternate row background
			if ($rowCount % 2 == 0) {
				$sheet->getStyle(
					'A' . $rowCount . ':' .
					$lastColumn . $rowCount
				)->applyFromArray([
					'fill' => [
						'type' => PHPExcel_Style_Fill::FILL_SOLID,
						'color' => ['rgb' => 'F3F7FB']
					]
				]);
			}

			$sheet->getRowDimension($rowCount)->setRowHeight(25);

			$rowCount++;
		}

		$lastRow = $rowCount - 1;

		// Center numeric columns
		$sheet->getStyle('B3:' . $lastColumn . $lastRow)
			->getAlignment()
			->setHorizontal(
				PHPExcel_Style_Alignment::HORIZONTAL_CENTER
			);

		// Rating decimal format
		$sheet->getStyle('C3:C' . $lastRow)
			->getNumberFormat()
			->setFormatCode('0.00');

		// Column widths
		$sheet->getColumnDimension('A')->setWidth(28);
		$sheet->getColumnDimension('B')->setWidth(15);
		$sheet->getColumnDimension('C')->setWidth(15);

		for ($i = 3; $i <= $lastColumnIndex; $i++) {

			$letter = PHPExcel_Cell::stringFromColumnIndex($i);

			$sheet->getColumnDimension($letter)->setWidth(24);
		}

		// Thin borders around headers
		$sheet->getStyle('A1:' . $lastColumn . '2')
			->applyFromArray([
				'borders' => [
					'allborders' => [
						'style' => PHPExcel_Style_Border::BORDER_THIN,
						'color' => ['rgb' => 'B8C9DA']
					]
				]
			]);

		// Freeze first 2 rows and 3 columns
		$sheet->freezePane('D3');

		// Save Excel file
		$reportDir = FCPATH . 'public/uploads/report_queue/';

		if (!is_dir($reportDir)) {
			if (!mkdir($reportDir, 0777, true) && !is_dir($reportDir)) {
				return $this->output
					->set_content_type('application/json', 'utf-8')
					->set_output(json_encode([
						'status' => false,
						'message' => 'Unable to create report directory.'
					]));
			}
		}

		$filename = $params['type'] . '_feedback_consolidate_report_' .
			date('Y-m-d_H-i-s') . '.xlsx';

		$filepath = $reportDir . $filename;

		try {
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			$objWriter->save($filepath);

			$response = [
				'status' => true,
				'message' => 'Report generated successfully.',
				'filename' => $filename,
				'filepath' => $filepath,
				'total_records' => count($locations)
			];

		} catch (Exception $e) {

			$response = [
				'status' => false,
				'message' => 'Error: ' . $e->getMessage()
			];
		}

		$objPHPExcel->disconnectWorksheets();
		unset($objPHPExcel);

		if (!empty($response['status'])) {
			$response['download_url'] = site_url(
				'admin/Feedback/download_feedback_report'
			) . '?file=' . rawurlencode($response['filename']);
		}

		return $this->output
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($response));
	}

	public function download_feedback_report()
	{
		// Keep your existing login / report permission check here.

		$filename = basename((string) $this->input->get('file'));

		if (
			$filename === '' ||
			!preg_match(
				'/^(opd|ipd|therapy|discharge)_feedback_consolidate_report_[0-9_-]+\.xlsx$/',
				$filename
			)
		) {
			show_error('Invalid report filename.', 400);
			return;
		}

		$reportDir = FCPATH . 'public/uploads/report_queue/';
		$filepath = $reportDir . $filename;

		if (!is_file($filepath) || !is_readable($filepath)) {
			show_error('Report file not found or not readable.', 404);
			return;
		}

		// Prevent previous output from corrupting Excel
		while (ob_get_level() > 0) {
			ob_end_clean();
		}

		header(
			'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
		);

		header(
			'Content-Disposition: attachment; filename="' . $filename . '"'
		);

		header('Content-Length: ' . filesize($filepath));
		header('Cache-Control: private, no-store, no-cache, must-revalidate');
		header('Pragma: no-cache');

		readfile($filepath);
		exit;
	}
}
