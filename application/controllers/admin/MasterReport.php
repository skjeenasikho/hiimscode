<?php

/**
 * Author: Sandeep Kumar
 * Desc:Department Controller
 *
 */
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);

class MasterReport extends CI_Controller
{	
	public $debbug = 509555;
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url', 'custom_helper'));
		$this->load->database();
		$this->load->model('Report_master_model');
		$this->load->model('Doctor_model');
		$this->load->model('Diet_model');
		$this->load->model('Wallet_model');
		$this->load->model(['My_Model', 'Arogya_model']);
	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of department table's index to get query
	 *
	 */
	function index()
	{
		//echo phpinfo();
		if (! $this->session->userdata('validated') ) {
			redirect('admin/login/index');
		}
		//show_error('Reports are in maintenance');exit;
		$data['report']		= '';
		$data['_view'] 		= 'admin/report_master/index';
		$branch_id 			= getBranch();
		$role_id 			= $this->session->userdata('group_id');

		$data['reports'] 	= $this->Report_master_model->get_all_report_queue($branch_id, $role_id);
		$data['reportNumber'] = $this->Report_master_model->reportNumber();
		$this->load->view('layouts/admin/body', $data);
	}

	function deleteFailedReport(){
		if(!isset($_GET['report']) || !$_GET['report'] ){
			_setAlert('error_flash', 'Report #ID not found.', 1);
		}
		$data = $this->Report_master_model->getReportDetails(['id' => $_GET['report']]);
		if(!$data){
			_setAlert('error_flash', 'Report not found.', 1);
		}

		$this->db->where('id', $data['id'])->delete('report_queue');
		_setAlert('success_flash', 'Report delete successfully. Now download your report.', 1);

		
	}

	function patient_export_report_queue()
	{
		$patient_type 	= 	html_escape($this->input->post('patient_type'));
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params 		= [
			'report_date'  => 'today',
			'start_date'   => html_escape($this->input->post('start_date')),
			'end_date'     => html_escape($this->input->post('end_date')),
			'branch_id'    => html_escape($this->input->post('branch_id')),
			'patient_type' => $patient_type,
		];

		$totalPatient = $this->Report_master_model->count_total_patient($params);


		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_round_sheet',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'patient_type' => $params['patient_type'],
				'to_date'     => !$params['report_date'] ?  $params['end_date'] : null,
				'from_date'   => !$params['report_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'],
			];

			$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}

			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_export($data)
	{
		$patient_type	=	$data['patient_type'];
		$params = array(
			'report_date' => $data['report_date'] ? $data['report_date'] : '',
			'start_date' => $data['from_date'] ? $data['from_date'] : '',
			'end_date' => $data['to_date'] ? $data['to_date'] : '',
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : '',
			'patient_type' => $patient_type,
		);

		$totalPatient 	= $this->Report_master_model->count_total_patient($params);
		$empAllData		= $this->Report_master_model->get_all_patient_report($params);
		$empInfoIpd 	= $this->Report_master_model->get_ipd_patient_report($params);
		$empInfoDayCare = $this->Report_master_model->get_daycare_patient_report($params);
		if ($export_type == '') {
			$this->load->library('excel');
			$getCount = 0;
			foreach ($empAllData as $element) {
				$getCount++;
			}
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);

			// set Header
			if ($patient_type == 'alldata') {
				if (!empty($empAllData)) {
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:C1');
					$objPHPExcel->getActiveSheet()->getStyle('A1:O1')->getAlignment()->applyFromArray(array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,));
					$objPHPExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(70);
					$objPHPExcel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
					$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE ' . PHP_EOL . date('F j, Y'));
					$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setWrapText(true);

					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('D1:K1');
					$objPHPExcel->getActiveSheet()->getStyle("D1")->getFont()->setSize(35);
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT ROUND SHEET');


					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('L1:N1');
					$objPHPExcel->getActiveSheet()->getStyle("L1")->getFont()->setSize(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TOTAL' . PHP_EOL . ' PATIENT :- ' . $getCount);
					$objPHPExcel->getActiveSheet()->getStyle('L1')->getAlignment()->setWrapText(true);

					$objPHPExcel->getActiveSheet()->getStyle("A2:O2")->getFont()->setSize(10);
					$objPHPExcel->getActiveSheet()->getStyle("A2:O2")->getFont()->getColor()->setARGB('ffffff');
					$objPHPExcel->getActiveSheet()->getStyle('A2:O2')->getAlignment()->applyFromArray(array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,));
					$objPHPExcel->getActiveSheet()->getStyle('A2:O2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('#000000');
					$objPHPExcel->getActiveSheet()->getRowDimension(2)->setRowHeight(30);
					$objPHPExcel->getActiveSheet()->getStyle(2)->getFont()->setBold(true);
					$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'DOA');
					$objPHPExcel->getActiveSheet()->getStyle('A2:O2')->getAlignment()->setWrapText(true);
					$objPHPExcel->getActiveSheet()->getStyle('A2:O2')->getFont()->setBold(true);

					$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'BED NO.');
					$objPHPExcel->getActiveSheet()->SetCellValue('G2', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('H2', 'DIET');
					$objPHPExcel->getActiveSheet()->SetCellValue('I2', 'CONSULTANT' . PHP_EOL . 'NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('J2', 'DOD');
					$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'CONTACT' . PHP_EOL . 'NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('L2', 'TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('M2', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('N2', 'NURSE' . PHP_EOL . 'SIGNATURE');
					$objPHPExcel->getActiveSheet()->SetCellValue('O2', 'DIETITICIAN' . PHP_EOL . 'SIGNATURE');
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);

					$rowCount = 3;
					foreach ($empAllData as $element) {

						$createdAt = date('Y-m-d', strtotime($element['created_at']));
						$dietId = $element['diagnosis_id'];
						$this->db->select('diagnosis_diet.*');
						$this->db->where_in('diagnosis_diet.diagnosis_id', $dietId);
						$result = $this->db->get('diagnosis_diet')->row_array();

						$diagnisisId = $element['diagnosis_diet'];
						$this->db->select('diagnosis.*');
						$this->db->where_in('diagnosis.id', $diagnisisId);
						$result1 = $this->db->get('diagnosis')->row_array();

						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $createdAt);
								$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['room_type'] . '-' . $element['bed_number']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result1['name']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result['diagnosis_name']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '---------');
								$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['type']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(12);
								$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $createdAt);
							$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['room_type'] . '-' . $element['bed_number']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result1['name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result['diagnosis_name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '----------');
							$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['type']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
							$rowCount++;
						}
					}
					$objPHPExcel->getActiveSheet()->getStyle('A2:' . $objPHPExcel->getActiveSheet()->getHighestColumn() . $objPHPExcel->getActiveSheet()->getHighestRow())->applyFromArray($borderStyleArray);
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

					$savePath = FCPATH . 'public/uploads/report_queue/';
					$filename = 'round_sheet_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} elseif ($patient_type == 'IPD') {
				if (!empty($empInfoIpd)) {
					$objPHPExcel->getActiveSheet()->setTitle("IPD PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DOA');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BED NO.');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DIET');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOD');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'CONTACT NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'NURSE SIGNATURE');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'DIETITICIAN SIGNATURE');
					$rowCount = 2;
					foreach ($empInfoIpd as $element) {
						$dietId = $element['diagnosis_diet'];
						$this->db->select('diagnosis_diet.*');
						$this->db->where_in('diagnosis_diet.diagnosis_id', $dietId);
						$result = $this->db->get('diagnosis_diet')->row_array();
						$diagnisisId = $element['diagnosis'];
						$this->db->select('diagnosis.*');
						$this->db->where_in('diagnosis.id', $diagnisisId);
						$result1 = $this->db->get('diagnosis')->row_array();
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['room_type'] . '-' . $element['bed_number']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result1['name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result['diagnosis_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '----------');
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['room_type'] . '-' . $element['bed_number']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result1['name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result['diagnosis_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '----------');
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

					$savePath = FCPATH . 'public/uploads/report_queue/';

					$filename = 'ipd_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} else {
				if (!empty($empInfoDayCare)) {
					$objPHPExcel->getActiveSheet()->setTitle("DAYCARE PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DOA');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BED NO.');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DIET');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOD');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'CONTACT NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'NURSE SIGNATURE');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'DIETITICIAN SIGNATURE');

					$rowCount = 2;
					foreach ($empInfoDayCare as $element) {
						$dietId = $element['diagnosis_diet'];
						$this->db->select('diagnosis_diet.*');
						$this->db->where_in('diagnosis_diet.diagnosis_id', $dietId);
						$result = $this->db->get('diagnosis_diet')->row_array();

						$diagnisisId = $element['diagnosis'];
						$this->db->select('diagnosis.*');
						$this->db->where_in('diagnosis.id', $diagnisisId);
						$result1 = $this->db->get('diagnosis')->row_array();
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['room_type'] . '-' . $element['bed_number']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result1['name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result['diagnosis_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '----------');
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['']);
								$rowCount++;
							}
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['room_type'] . '-' . $element['bed_number']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result1['name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result['diagnosis_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '----------');
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

					$savePath = FCPATH . 'public/uploads/report_queue/';

					$filename = 'daycare_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			}
		}
	}


	function patient_diagnosis_filter()
	{
		$export_type = html_escape($this->input->post('export_type'));
		$patient_type = html_escape($this->input->post('patient_type'));
		$params = array(
			'diagnosis' => html_escape($this->input->post('diagnosis')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);
		if ($export_type == 'CSV') {
			if ($patient_type == 'OPD') {
				$reportData = $this->Report_master_model->get_opd_diagnosis_patient_filter_report($params);
				$header = array("Patient Name", "UHID", "Age", "Sex", "Contact No", "Diagnosis", "Consultant Name", "Date", "Remarks");
			} elseif ($patient_type == 'IPD') {
				$reportData = $this->Report_master_model->get_ipd_diagnosis_patient_filter_report($params);
				$header = array("Patient Name", "UHID", "Bed Number", "Age", "Sex", "Contact No", "Diagnosis", "Consultant Name", "DOA", "DOD", "Remarks");
			} else {
				$reportData = $this->Report_master_model->get_daycare_diagnosis_patient_filter_report($params);
				$header = array("Patient Name", "UHID", "Age", "Sex", "Contact No", "Diagnosis", "Consultant Name", "DOA", "DOD", "Remarks");
			}

			if (!empty($reportData)) {
				// file name
				$filename = 'diagnosis_patient_filter_report_' . date('Ymd') . '.csv';
				header("Content-Description: File Transfer");
				header("Content-Disposition: attachment; filename=$filename");
				header("Content-Type: application/csv; ");
				// get data
				// file creation
				$file = fopen('php://output', 'w');

				fputcsv($file, $header);
				foreach ($reportData as $key => $line) {
					fputcsv($file, $line);
				}
				fclose($file);
				exit;
			} else {
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_2");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		} elseif ($export_type == 'EXCEL') {
			//$fileName = 'data-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');
			$empInfoOpd = $this->Report_master_model->get_opd_diagnosis_patient_filter_report($params);
			$empInfoIpd = $this->Report_master_model->get_ipd_diagnosis_patient_filter_report($params);
			$empInfoDayCare = $this->Report_master_model->get_daycare_diagnosis_patient_filter_report($params);

			// echo "<pre>";
			// print_r($empInfoOpd);
			// die;
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			if ($patient_type == 'OPD') {
				// $objPHPExcel->getActiveSheet()->setTitle("OPD DIAGNOSIS PATIENT STAFF REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SEX');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DIAGNOSIS');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CONSULTANT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'REMARKS');

				// set Row
				$rowCount = 2;
				foreach ($empInfoOpd as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, '----------');
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['diagnosis']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['date_app']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="opd_diagnosis_patient_staff_report.xlsx"');
				$objWriter->save('php://output');
			} elseif ($patient_type == 'IPD') {
				$objPHPExcel->getActiveSheet()->setTitle("IPD DIAGNOSIS PATIENT STAFF REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'BED NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SEX');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DIAGNOSIS');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CONSULTANT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DOA');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DOD');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'REMARKS');

				// set Row
				$rowCount = 2;
				foreach ($empInfoIpd as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, '----------');
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['diagnosis']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['end_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['remark']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="ipd_diagnosis_patient_staff_report.xlsx"');
				$objWriter->save('php://output');
			} else {
				$objPHPExcel->getActiveSheet()->setTitle("DAYCARE DIAGNOSIS PATIENT STAFF REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SEX');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DIAGNOSIS');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CONSULTANT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'REMARKS');

				// set Row
				$rowCount = 2;
				foreach ($empInfoDayCare as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, '----------');
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['diagnosis']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['end_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['remark']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="daycare_diagnosis_patient_staff_report.xlsx"');
				$objWriter->save('php://output');
			}
		} else if ($export_type == 'PDF') {
			// get the HTML
			ob_start();
			if ($patient_type == 'OPD') {
				$reportData = $this->Report_master_model->get_opd_diagnosis_patient_filter_report($params);
				include(APPPATH . 'views/admin/report/print_opd_template.php');
			} elseif ($patient_type == 'IPD') {
				$reportData = $this->Report_master_model->get_ipd_diagnosis_patient_filter_report($params);
				include(APPPATH . 'views/admin/report/print_ipd_template.php');
			} else {
				$reportData = $this->Report_master_model->get_daycare_diagnosis_patient_filter_report($params);
				include(APPPATH . 'views/admin/report/print_daycare_template.php');
			}

			if (!empty($reportData)) {
				$html = ob_get_clean();
				include(APPPATH . "third_party/mpdf60/mpdf.php");
				$mpdf = new mPDF('', 'A4');
				//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
				//$mpdf->mirrorMargins = true;
				$mpdf->SetDisplayMode('fullpage');
				//==============================================================
				$mpdf->autoScriptToLang = true;
				$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
				$mpdf->autoVietnamese = true;
				$mpdf->autoArabic = true;
				$mpdf->autoLangToFont = true;
				$mpdf->setAutoBottomMargin = 'stretch';
				$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet, 1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			} else {
				$this->session->set_userdata('report', "report_2");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		}
	}

	function naturopathy_staff_sheet_export_report_queue()
	{
		$patient_type 	= 	html_escape($this->input->post('patient_type'));
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$empInfo = $this->Report_master_model->get_naturopathy_staff_sheet_report($params);
		$totalPatient = count($empInfo);


		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'naturopathy_staff_sheet',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'],
			];

			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function naturopathy_staff_sheet_export($data)
	{


		// $export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0
		);
		if ($export_type == 'EXCEL') {
			//$fileName = 'data-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_naturopathy_staff_sheet_report($params);
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" NATUROPATHY STAFF REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'THERAPY');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BED NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SWELLING');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'WEIGHT BEFORE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'WEIGHT AFTER');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'BP BEFORE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'BP AFTER');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'PULSE BEFORE');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PULSE AFTER');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'WATER INTAKE');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'URINE OUTPUT');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'THERAPY TIMING');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'TOTAL HOUR MINUTE');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'REMARK');
				$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'DATE');


				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['therapy_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bed_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['weight_before']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['bp_before']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['pulse_before']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['weight_after']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['bp_after']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['pulse_after']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['swelling']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['water_intake']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['urine_output']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['therapy_timing']);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['total_hour_minute']);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['remark']);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['created_at']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

				$savePath = FCPATH . 'public/uploads/report_queue/';
				$filename = 'naturopathy_staff_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function bed_status_sheet_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$login_branch   =	$this->session->userdata('login_branch');

		$params 		= [
			'report_date'  => 'today',
			'bedStatus' => html_escape($this->input->post('bedStatus')),
			'branch_id' => html_escape($this->input->post('branch_id')) ? html_escape($this->input->post('branch_id')) : $login_branch,
		];

		$reportData 	= $this->Report_master_model->bed_status_sheet_export($params);
		$totalPatient 	= count($reportData);

		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'bed_status_sheet_export',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'report_date'  => 'today',
				'report_value'  => $params['bedStatus'] ?  $params['bedStatus'] : 0,
			];

			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function bed_status_sheet_export($data)
	{
		// $export_type=html_escape($this->input->post('export_type'));
		$export_type 	= 'EXCEL';
		$params 		= 	array(
			'bedStatus' => $data['report_value'] ? $data['report_value'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		if ($export_type == 'EXCEL') {
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->bed_status_sheet_export($params);
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" BED STATUS1 REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'FLOOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ROOM NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BED NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PATIENT');


				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['floor']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['room_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['bed_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['patient_name']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'bed_status_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	/**
	 * room availability sheet export of current date.
	 *@param $start - Starting of department table's index to get query
	 *
	 */

	function room_availability_sheet_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params 		= [
			'branch_id'    => html_escape($this->input->post('branch_id')),
		];

		$empInfo 		= $this->Report_master_model->room_availability_sheet_export($params);
		$totalPatient 	= count($empInfo);

		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  	=> 'room_availability_report',
				'user_id'  		=> $userID,
				'role_id'  		=> $userGroupID,
				'branch_id'    	=> $params['branch_id'] ?  $params['branch_id'] : 0,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function room_availability_sheet_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params 	 = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		if ($export_type == 'EXCEL') {
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->room_availability_sheet_export($params);
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" ROOM AVAILABILITY REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'FLOOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ROOM NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'ROOM TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BED CAPACITY');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'OCCUPIED');


				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['floor']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['room_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['room_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bed_capacity']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['occupied']);

					$rowCount++;
				}


				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'room_availability_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function financial_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params 		= array(
			'uhid' 			=> html_escape($this->input->post('uhid')),
			'contact_no' 	=> html_escape($this->input->post('contact_no')),
			'type' 			=> html_escape($this->input->post('type')),
			'diagnosis' 	=> html_escape($this->input->post('diagnosis')),
			'patient_type' 	=> html_escape($this->input->post('patient_type')),
			'doctor' 		=> html_escape($this->input->post('doctor')),
			'report_date' 	=> html_escape($this->input->post('report_date')),
			'start_date' 	=> html_escape($this->input->post('start_date')),
			'end_date' 		=> html_escape($this->input->post('end_date')),
			'branch_id' 	=> html_escape($this->input->post('branch_id')),
		);


		$reportData = $this->Report_master_model->get_financial_report_count($params);
		$totalPatient = count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'financial_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'uhid'  => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'  => $params['contact_no'] ?  $params['contact_no'] : null,
				'patient_panel'  => $params['patient_type'] ?  $params['patient_type'] : null,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'doctor_id' => $params['doctor'] ?  $params['doctor'] : null,
				'diagnosis' => $params['diagnosis'] ?  $params['diagnosis'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'],
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function financial_report_export($data)
	{
		// $export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'uhid' => isset($data['uhid']) ? $data['uhid'] : '',
			'contact_no' => isset($data['phone_number']) ? $data['phone_number'] : '',
			'type' => isset($data['patient_type']) ? $data['patient_type'] : '',
			'diagnosis' => isset($data['diagnosis']) ? $data['diagnosis'] : '',
			'patient_panel' => isset($data['patient_panel']) ? $data['patient_panel'] : '', // Renamed to avoid duplicate key
			'doctor' => isset($data['doctor_id']) ? $data['doctor_id'] : 0,
			'report_date' => isset($data['report_date']) ? $data['report_date'] : '',
			'start_date' => isset($data['from_date']) ? $data['from_date'] : '',
			'end_date' => isset($data['to_date']) ? $data['to_date'] : '',
			'branch_id' => isset($data['branch_id']) ? $data['branch_id'] : 0,
		);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		if ($export_type == 'EXCEL') {
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_financial_report($params);
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" FINANCIAL STAFF REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'INVOICE ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'DISCOUNT %');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'DISCOUNT FIXED');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'SERVICE TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'GENDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'PATIENT LOCATION');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'PATIENT ADDRESS');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'DOCTOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'DIAGNOSIS');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'INVOICE DATE');

				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['id']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['invoice_id']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['amount_with_tax']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['discount_percentage']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['discount_fixed']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['payment_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '----------');
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['patient_location']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['patient_address']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['diagnosis']);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['patient_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['created']);
					$rowCount++;
				}


				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'financial_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function discount_approval_financial_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'discount_requester' => html_escape($this->input->post('discount_requester')),
			'discount_approval' => html_escape($this->input->post('discount_approval')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'type' => html_escape($this->input->post('type')),
			'diagnosis' => html_escape($this->input->post('diagnosis')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'doctor' => html_escape($this->input->post('doctor')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'role_id' => $userGroupID
		);

		$totalPatient 	= $this->Report_master_model->get_discount_approval_financial_report($params, true);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'discount_approval_financial_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'diagnosis'    => $params['diagnosis'] ?  $params['diagnosis'] : null,
				'doctor_id' => $params['doctor'] ?  $params['doctor'] : null,
				'patient_panel' => $params['patient_type'] ?  $params['patient_type'] : null,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
				'discount_requester'  => $params['discount_requester'] ? $params['discount_requester'] : null,
				'discount_approval'  => $params['discount_approval'] ? $params['discount_approval'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function discount_approval_financial_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'discount_requester' => $data['discount_requester'] ? $data['discount_requester'] : '',
			'discount_approval' => $data['discount_approval'] ? $data['discount_approval'] : '',
			'uhid' => $data['uhid'] ? $data['uhid'] : '',
			'contact_no' => $data['phone_number'] ? $data['phone_number'] : '',
			'type' => $data['patient_type'] ? $data['patient_type'] : '',
			'diagnosis' => $data['diagnosis'] ? $data['diagnosis'] : '',
			'patient_type' => $data['patient_panel'] ? $data['patient_panel'] : '',
			'doctor' => $data['doctor_id'] ? $data['doctor_id'] : '',
			'report_date' => $data['report_date'] ? $data['report_date'] : '',
			'start_date' => $data['from_date'] ? $data['from_date'] : '',
			'end_date' => $data['to_date'] ? $data['to_date'] : '',
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'role_id'   => $data['role_id'] ? $data['role_id'] : 1,
		);

		$empInfo = $this->Report_master_model->get_discount_approval_financial_report($params);

		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0755, true);
		}
		$filename = 'discount_approval_financial_' . time() . '.csv';
		$fullPath = $savePath . $filename;
		$output = fopen($fullPath, 'w');
		if ($output === false) {
			return [
				'status' => false,
				'message' => 'Unable to open file for writing.'
			];
		}

		$headings = ['Discount Type', 'Total Amount', 'Discount %', 'Discount Fixed', 'Payable Amount', 'invoice #', 'Branch', 'UHID', 'Patient Name', 'Gender', 'Patient Type', 'Type', 'Order Status', 'Added By', 'Approved By', 'Date', 'New Branch Name', 'Branch Code', 'Branch State'];
		fputcsv($output, $headings);

		foreach ($empInfo as $key => $value) {
			$paybaleAmount = ($value['total_amount'] - $value['discount_fixed']);
			if (!empty($value['discount_percentage'])) {
				$discount = (($value['discount_percentage'] / 100) * $value['total_amount']);
				$paybaleAmount = $value['total_amount'] - $discount;
				$value['discount_fixed'] = $discount;
			}
			fputcsv(
				$output,
				[
					$value['discount_type'],
					$value['total_amount'],
					$value['discount_percentage'],
					$value['discount_fixed'],
					$paybaleAmount,
					$value['invoice_id'],
					$value['branchName'],
					$value['uhid'],
					$value['name'],
					$value['gender'],
					$value['patientCat'],
					$value['type'],
					$value['orderStatus'],
					$value['addedBy'],
					($value['approvedUserName'] != null) ? $value['approvedUserName'] : $value['approvedDocName'],
					date('d-m-Y', strtotime($value['created_at'])),
					$value['new_branch_name'],
					$value['branch_code'],
					$value['branch_state'],
				]
			);
		}

		fclose($output);
		return [
			'status' => true,
			'message' => 'Discount Approval Financial Report generated successfully.',
			'filename' => $filename,
			'filepath' => $fullPath
		];
	}


	function patient_diagnosis_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'report_type' => html_escape($this->input->post('report_type')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'type' => html_escape($this->input->post('type')),
			'diagnosis' => html_escape($this->input->post('diagnosis')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'doctor' => html_escape($this->input->post('doctor')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Report_master_model->get_discount_approval_financial_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_diagnosis_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'diagnosis'    => $params['diagnosis'] ?  $params['diagnosis'] : null,
				'doctor_id' => $params['doctor'] ?  $params['doctor'] : null,
				'patient_panel' => $params['patient_type'] ?  $params['patient_type'] : null,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_diagnosis_report_export($data)
	{
		$export_type = 'EXCEL';

		//$export_type=html_escape($this->input->post('export_type'));
		$report_type = $data['report_type'] ? $data['report_type'] : 'patient_diagnosis_report';
		$params = array(
			'report_type' => $data['report_type'] ? $data['report_type'] : 'patient_diagnosis_report',
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'contact_no' => $data['phone_number'] ? $data['phone_number'] : null,
			'type' => $data['patient_type'] ? $data['patient_type'] : null,
			'diagnosis' => $data['diagnosis'] ? $data['diagnosis'] : null,
			'patient_type' => $data['patient_panel'] ? $data['patient_panel'] : null,
			'doctor' => $data['doctor_id'] ? $data['doctor_id'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$reportData  = $this->Report_master_model->get_patient_diagnosis_filter_report($params);
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			if ($report_type == 'details') {
				if (!empty($reportData)) {
					// set Header
					$objPHPExcel->getActiveSheet()->setTitle("DETAIL PATIENT DIAGNOSIS REPORT");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GENDER');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DOCTOR');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DATE');

					// set Row
					$rowCount = 2;
					foreach ($reportData as $element) {

						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['patient_type']);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['diagnosis'] == 'OTHER' ? $element['diagnosis'] : $element['diagnosis_name']);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);


						$rowCount++;
					}

					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'detail_patient_diagnosis_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} else {

				if (!empty($params['doctor'])) {
					$doctorData = $this->Doctor_model->get_doctor($params['doctor']);
					$doctor = $doctorData['name'];
				} else {
					$doctor = '';
				}

				$diagnosisArray = array('diagnosis' => array_count_values(array_column($reportData, 'diagnosis')));
				$report = array();

				foreach ($diagnosisArray['diagnosis'] as $key => $diagnosis) {
					$diagnosis = array('type' => $params['type'], 'diagnosis' => $key, 'total' => $diagnosis, 'patient_type' => $params['patient_type'], 'doctor' => $doctor);
					array_push($report, $diagnosis);
				}
				$reportData = $report;

				if (!empty($report)) {
					// set Header
					$objPHPExcel->getActiveSheet()->setTitle("COUNT PATIENT DIAGNOSIS REPORT");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'TOTAL');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'DOCTOR');

					// set Row
					$rowCount = 2;
					foreach ($report as $element) {
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['type']);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['diagnosis']);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['total']);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_type']);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor']);
						$rowCount++;
					}

					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'count_patient_diagnosis_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			}
		}
	}


	function patient_referral_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'report_type' => html_escape($this->input->post('report_type')),
			'referral_doctor_id' => html_escape($this->input->post('referral_doctor_id')),
			'type' => html_escape($this->input->post('type')),
			'diagnosis' => html_escape($this->input->post('diagnosis')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'doctor' => html_escape($this->input->post('doctor')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Report_master_model->get_patient_referral_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_referral_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'referral_doctor_id'    => $params['referral_doctor_id'] ?  $params['referral_doctor_id'] : null,
				'doctor_id' => $params['doctor'] ?  $params['doctor'] : null,
				'diagnosis' => $params['diagnosis'] ?  $params['diagnosis'] : null,
				'patient_panel' => $params['patient_type'] ?  $params['patient_type'] : null,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_referral_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'referral_doctor_id' => $data['referral_doctor_id'] ? $data['referral_doctor_id'] : null,
			'type' => $data['patient_type'] ? $data['patient_type'] : null,
			'diagnosis' => $data['diagnosis'] ? $data['diagnosis'] : null,
			'patient_type' => $data['patient_panel'] ? $data['patient_panel'] : null,
			'doctor' => $data['doctor_id'] ? $data['doctor_id'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);

		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_patient_referral_report($params);
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" PATIENT REFERRAL REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GENDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'CITY');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'STATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DIAGNOSIS');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOCTOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'REFERRAL BY DR.');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'REFERRAL BY OTHER');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'MOBILE');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'DATE');


				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['contact_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['city']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['state']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['patient_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['diagnosis']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['ref_doctor']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['referral_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['referral_mobile']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['created_at']);

					$rowCount++;
				}

				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_referral_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}


	function branch_expense_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$loginBranch = (int) $this->session->userdata('login_branch');

		$params = [
			'branch_id' => $loginBranch > 0
				? $loginBranch
				: (int) $this->input->post('branch_id'),

			'show_branch' => ($loginBranch === 0),

			'report_date' => $this->input->post('report_date'),
			'start_date'  => $this->input->post('start_date'),
			'end_date'    => $this->input->post('end_date'),
		];

		$totalPatient = $this->Report_master_model->get_branch_expense_report_export_count($params);

		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  	=> 'branch_expense_report',
				'user_id'  		=> $userID,
				'role_id'  		=> $userGroupID,
				'branch_id'     => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'     	=> $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   	=> $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  		  => $params['report_date'] ? $params['report_date'] : null,
				// 'discount_requester'  => $params['expense_category'] ? $params['expense_category'] : null,
				// 'discount_approval'   => $params['expense_sub_category'] ? $params['expense_sub_category'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	public function branch_expense_report_export($data)
	{
		try {
			$params = [
				'branch_id' => (int) ($data['branch_id'] ?? 0),

				'report_date' => $data['report_date'] ?? null,

				'start_date' => $data['from_date']
					?? $data['start_date']
					?? null,

				'end_date' => $data['to_date']
					?? $data['end_date']
					?? null,
			];

			$showBranch = isset($data['show_branch'])
				? (bool) $data['show_branch']
				: ($params['branch_id'] === 0);

			$records = $this->Report_master_model->get_branch_expense_report_export($params);

			if (empty($records)) {
				return [
					'status'  => false,
					'message' => 'No expenses found for the selected filters.',
				];
			}

			$this->load->library('excel');

			$excel = new PHPExcel();
			$sheet = $excel->setActiveSheetIndex(0);
			$sheet->setTitle('Branch Expense Report');

			$headers = ['#'];

			if ($showBranch) {
				$headers[] = 'Branch';
			}

			$headers = array_merge($headers, [
				'Expense Type',
				'Category',
				'Amount',
				'Bill Date',
				'Remark',
			]);

			// Headers.
			foreach ($headers as $index => $header) {
				$sheet->setCellValueExplicitByColumnAndRow(
					$index,
					1,
					$header,
					PHPExcel_Cell_DataType::TYPE_STRING
				);

				$column = PHPExcel_Cell::stringFromColumnIndex($index);
				$sheet->getColumnDimension($column)->setAutoSize(true);
			}

			$lastColumn = PHPExcel_Cell::stringFromColumnIndex(
				count($headers) - 1
			);

			$sheet->getStyle('A1:' . $lastColumn . '1')
				->getFont()
				->setBold(true);

			$sheet->freezePane('A2');

			$amountColumnIndex = array_search('Amount', $headers, true);

			foreach ($records as $index => $record) {
				$values = [$index + 1];

				if ($showBranch) {
					$values[] = $record['branch_name'] ?? 'N/A';
				}

				$values = array_merge($values, [
					$record['expense_type'] ?? '',
					$record['category'] ?? 'N/A',
					(float) ($record['amount'] ?? 0),
					$record['bill_date'] ?? '',
					$record['remark'] ?? '',
				]);

				$rowNumber = $index + 2;

				foreach ($values as $columnIndex => $value) {
					$isNumeric = $columnIndex === 0
						|| $columnIndex === $amountColumnIndex;

					$sheet->setCellValueExplicitByColumnAndRow(
						$columnIndex,
						$rowNumber,
						$value,
						$isNumeric
							? PHPExcel_Cell_DataType::TYPE_NUMERIC
							: PHPExcel_Cell_DataType::TYPE_STRING
					);
				}
			}

			$lastRow = count($records) + 1;

			$amountColumn = PHPExcel_Cell::stringFromColumnIndex(
				$amountColumnIndex
			);

			$sheet->getStyle(
				$amountColumn . '2:' . $amountColumn . $lastRow
			)->getNumberFormat()->setFormatCode('#,##0.00');

			// Keep remarks readable without making the column too wide.
			$sheet->getColumnDimension($lastColumn)->setAutoSize(false);
			$sheet->getColumnDimension($lastColumn)->setWidth(45);
			$sheet->getStyle(
				$lastColumn . '2:' . $lastColumn . $lastRow
			)->getAlignment()->setWrapText(true);

			$savePath = FCPATH . 'public/uploads/report_queue/';

			if (
				!is_dir($savePath) &&
				!mkdir($savePath, 0755, true) &&
				!is_dir($savePath)
			) {
				throw new RuntimeException('Unable to create report directory.');
			}

			$filename = 'branch_expense_report_'
				. date('Ymd_His') . '_'
				. bin2hex(random_bytes(4))
				. '.xlsx';

			$writer = new PHPExcel_Writer_Excel2007($excel);
			$writer->save($savePath . $filename);

			$excel->disconnectWorksheets();

			return [
				'status'   => true,
				'message'  => 'Report generated successfully.',
				'filename' => $filename,
			];

		} catch (Exception $e) {
			log_message('error', 'Branch expense report: ' . $e->getMessage());

			return [
				'status'  => false,
				'message' => 'Error: ' . $e->getMessage(),
			];
		}
	}



	function retail_sales_order_report_export()
	{
		$export_type = html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
		);
		if ($export_type == 'CSV') {
			$reportData = $this->Report_master_model->get_retail_sales_order_report_export($params);

			$header = array("Order Number", "Order Date", "Customer ID", "Paitent Name", "Product Name", "Product Code", "HSN Code", "Quantity", "Address", "State", "District", "Tehsil", "Area", "Pin Code", "Product Price", "Discount", "Final Amount", "Clinic Name", "GST Rate", "Payment Method", "Goods/Service", "Franchise", "Payment remark");
			if (!empty($reportData)) {
				// file name
				$filename = 'retail_sales_order_report_' . date('Ymd') . '.csv';
				header("Content-Description: File Transfer");
				header("Content-Disposition: attachment; filename=$filename");
				header("Content-Type: application/csv; ");
				// get data
				// file creation
				$file = fopen('php://output', 'w');

				fputcsv($file, $header);
				foreach ($reportData as $key => $line) {
					if ($line['status'] != 'returned') {
						fputcsv($file, $line);
					}
				}
				fclose($file);
				exit;
			} else {
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_11");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		} elseif ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '5120M');
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_retail_sales_order_report_export($params);
			//    echo "<pre>";
			//    print_r($empInfo);
			//    die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" RETAIL SALES ORDER REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ORDER DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PRODUCT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PRODUCT CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'HSN CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'QUANTITY');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'ADDRESS');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'STATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'DISTRICT');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TEHSIL');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'AREA');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'PIN CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'DISCOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'GST RATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'FINAL PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'CLINIC NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'PAYMENT METHOD');
				$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'GOODS/SERVICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'WALLET ORDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'KS ORDER ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'ORDER TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'OPD DOCTOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'FRANCHISE');
				$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'PAYMENT REMARK');
				$objPHPExcel->getActiveSheet()->getStyle('A1:AB1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$styleArray = array(
					'font' => array(
						'bold' => true,
						'color' => array('rgb' => '000000')
					),
					'alignment' => array(
						'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					)

				);
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:Y1')->applyFromArray($styleArray);
				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {
					if ($element['status'] != 'returned') {
						if ($element['payment_method']) {
							$payment_method = $element['payment_method'];
						} else {
							$payment_method =  "N/A";
						}
						if ($element['doctor_name']) {
							$doctorname = $element['doctor_name'];
						} else {
							$doctorname = $element['doctorName'];
						}

						if (!empty($element['resale_id'])) {
							$orderNumber = $element['id'] . " (999)";
						} else {
							$orderNumber = $element['id'];
						}

						if ($element['sell_type'] == 'product') {
							$sellTyep = 'P';
						} elseif ($element['sell_type'] == 'service') {
							if ($element['service_category'] == 'CONSULTANCY' || $element['service_category'] == '' || $element['service_sub_category'] == 'Consultancy') {
								$sellTyep = 'C';
							} else {
								$sellTyep = 'S';
							}
						} else {
							$sellTyep = '';
						}
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $orderNumber);
						$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['order_date']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_uhid']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['customer_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['medicine_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['prodcode']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['hsn_code']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['quantity']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['address']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['state']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['district']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['tehsil']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['area']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['pin_code']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['price']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['discount']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['gst_rate']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['final_price']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['branch_user']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $doctorname);
						$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['payment_method']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $sellTyep);
						$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['order_wallet_invoice_id'] ? 'yes' : '');
						$objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['response_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['order_type']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
						if ($element['patient_type_invoice'] == 'non-opd') {
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['opd_doctor']);
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $doctorname);
						}
						$objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['franchise_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['payment_remark']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(15);
						$rowCount++;
					}
				}
				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
						$objPHPExcel->getActiveSheet()->getHighestColumn() .
						$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="retail_sales_order_report.xlsx"');
				$objWriter->save('php://output');
			} else {
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_11");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		} else if ($export_type == 'PDF') {
			// get the HTML
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '2048M');
			ob_start();
			$reportData = $this->Report_master_model->get_retail_sales_order_report_export($params);
			include(APPPATH . 'views/admin/report/print_retail_sales_order_report_template.php');

			if (!empty($reportData)) {
				$html = ob_get_clean();
				include(APPPATH . "third_party/mpdf60/mpdf.php");
				$mpdf = new mPDF('', 'A4');
				// $mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
				// $mpdf->mirrorMargins = true;
				$mpdf->SetDisplayMode('fullpage');
				//==============================================================
				$mpdf->autoScriptToLang = true;
				$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
				$mpdf->autoVietnamese = true;
				$mpdf->autoArabic = true;
				$mpdf->autoLangToFont = true;
				$mpdf->setAutoBottomMargin = 'stretch';
				$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");

				$mpdf->WriteHTML($stylesheet, 1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			} else {
				$this->session->set_userdata('report', "report_11");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		}
	}

	function retail_sales_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$totalPatient = $this->Report_master_model->get_retail_sales_report_export_count($params);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'retail_sales_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function retail_sales_report_export($data)
	{
		$params = [
			'branch_id'   => $data['branch_id'] ?? 0,
			'uhid'        => $data['uhid'] ?? null,
			'contact_no'  => $data['phone_number'] ?? null,
			'report_date' => $data['report_date'] ?? null,
			'start_date'  => $data['from_date'] ?? null,
			'end_date'    => $data['to_date'] ?? null
		];
		$empInfo = $this->Report_master_model->get_retail_sales_report_export($params);
		if (empty($empInfo)) {
			return [
				'status'  => false,
				'message' => 'No data available for export.'
			];
		}
        $filename = 'retail_sales_report_' . time() . '.csv';
        $filepath = FCPATH . 'public/uploads/report_queue/' . $filename;
        $file = fopen($filepath, 'w');
        $header = [
            'ORDER NUMBER', 'ORDER DATE', 'PATIENT UHID',
			'PATIENT NAME', 'QUANTITY', 'PRICE',
			'DISCOUNT', 'Swadeshi Health Points', 'ADVANCE AMOUNT',
			'ORDER PRICE', 'RECIEVE AMOUNT', 'DUE AMOUNT',
            'PAYMENT MODE', 'PAYMENT METHOD_1', 'PAYMENT METHOD_2',
			'PAYMENT METHOD_3', 'TRANSACTION',
			'RAZORPAY RR_NUMBER','RAZORPAY PAYMENT_MODE','SPLIT AMOUNT',
			'RAZORPAY', 'PAYU', 'CASH', 'OTHER',
			'PAYMENT DATE', 'DOCTOR NAME', 'DOCTOR JS ID',
			'BRANCH NAME','ORDER TYPE', 'DELIVERY STATUS',
			'REMARKS', 'GOODS/SERVICE', 'WALLET ORDER',
            'OUTSTANDING WALLET', 'PAYMENT REMARK',
			'PATIENT TYPE', 'WH ORDER ID' , 'INVOICE NUMBER'
        ];

		if (isset($data['role_id']) && $data['role_id'] == 1) {
			$header[] = 'CONTACT NUMBER';
		}
		$header[] = 'OPD DOCTOR';
		$header[] = 'OPD DOCTOR JS ID';
		$header[] = 'FRANCHISE';
		$header[] = 'DISCOUNT TYPE';
		$header[] = 'SF ORDER ID';
		$header[] = 'NEW BRANCH NAME';
		$header[] = 'BRANCH CODE';
		$header[] = 'BRANCH STATE';
		fputcsv($file, $header);
		foreach ($empInfo as $element) {

			// payment parse
			$parsePayment = parsePayment($element['payment'], $element['payment_mode'], $element['payment_method'], $element['transactionid'], ($element['recieved_amount'] ?? ''));
			// payment parse
			$payment_methods = explode(',', $parsePayment['method']);

			$doctorname = $element['curnt_doctor'] ?: $element['doctor_name'];
			$orderNumber = !empty($element['resale_id']) ? $element['id'] . " (999)" : $element['id'];
			$discount_type = '';
			if (isset($element['discount']) && !empty($element['discount'])) {
				$valuediscount = $element['order_price'] - $element['discount'];
				$discount_type = ($valuediscount > 0) ? 'Cash' : 'Trade';
			}
			// $sellType = ($element['sell_type'] == 'product') ? 'P' : (($element['sell_type'] == 'service') ? 'S' : '');
			if ($element['sell_type'] == 'product') {
				$sellType = 'P';
			} elseif ($element['sell_type'] == 'service') {
				if (in_array($element['order_price'], [300, 500]) && ($element['service_category'] == 'CONSULTANCY')) {
					$sellType = 'C';
				} else {
					$sellType = 'S';
				}
			} else {
				$sellType = '';
			}
			// $payment = json_decode($element['payment'], true);

			$discount = $arogyaPoints = 0;
			if ($element['arogya_points'] > 0) {
				$arogyaPoints = $element['discount'];
			} else {
				$discount = $element['discount'];
			}

			$row = [
				$orderNumber,
				$element['order_date'],
				$element['patient_uhid'],
				$element['customer_name'],
				$element['quantity'],
				$element['order_price'] + $element['discount'],
				$discount,
				$arogyaPoints,
				$element['advance_amount'],
				$element['order_price'],
				$element['recieved_amount'],
				$element['due_amount'],
				$parsePayment['mode'],
				$payment_methods[0], // method 1
				$payment_methods[1], // method 2
				$payment_methods[2], // method 3
				$parsePayment['txn'],
				$parsePayment['rrn'],
				$parsePayment['rzp_mode'],
				$parsePayment['amount'],
				$parsePayment['rzp_amount'],
				$parsePayment['payu_amount'],
				$parsePayment['offline_cash'],
				$parsePayment['other_cash'],
				$element['payment_date'],
				// (isset($payment['payment_mode'][1]) && $payment['payment_mode'][1] && $payment['payment_mode'][1] != 'a' )? $payment['payment_mode'][1]:'',
				// (isset($payment['amount'][1]) && $payment['amount'][1])? $payment['amount'][1]:'',
				$doctorname,
				$element['doctorJSId'] ?? '',
				$element['branch_name'],
				$element['order_type'],
				$element['delivery_status'],
				$element['remark'],
				$sellType,
				$element['wallet_invoice_id'] ? 'yes' : '',
				$element['outstandingAmount'],
				$element['payment_remark'],
				$element['patient_type'],
				$element['response_id'],
				$element['company_initials'] . '/' . $element['year'] . '/' . $element['month'] . '/' . $element['serial_no']
			];
			if (isset($data['role_id']) && $data['role_id'] == 1) {
				$row[] = $element['contact_no'];
			}
			$row[] = ($element['patient_type_invoice'] == 'non-opd') ? $element['opd_doctor'] : $doctorname;
			$row[] = ($element['patient_type_invoice'] == 'non-opd') ? $element['opdDoctorJsId'] : $element['doctorJsId'];
			$row[] = $element['franchise_name'];
			$row[] = $discount_type;
			$row[] = $element['sf_order_id'];
			$row[] = $element['new_branch_name'];
			$row[] = $element['branch_code'];
			$row[] = $element['branch_state'];
			fputcsv($file, $row);
		}
		fclose($file);
		return [
			'status'   => true,
			'message'  => 'CSV generated successfully.',
			'filename' => $filename
		];
	}

	function retail_sales_report_test()
	{
		$branch = $_GET['branch'] ?? 1;
		$from = $_GET['from'] ?? date('Y-m-d');
		$to = $_GET['to'] ?? date('Y-m-d');

		$params = [
			'branch_id'   => $branch,
			'uhid'        => null,
			'contact_no'  => null,
			'report_date' => null,
			'start_date'  => $from,
			'end_date'    => $to
		];

		$empInfo = $this->Report_master_model->get_retail_sales_report_export($params);

		if (empty($empInfo)) {
			return [
				'status'  => false,
				'message' => 'No data available for export.'
			];
		}
		
        $header = [
            'ORDER NUMBER', 'ORDER DATE', 'PATIENT UHID',
			'PATIENT NAME', 
			'Swadeshi Health Points', 
			'ORDER PRICE', 
			'SELL TYPE', 
            'PAYMENT MODE', 'PAYMENT METHOD', 'TRANSACTION',
			'RAZORPAY RR_NUMBER','RAZORPAY PAYMENT_MODE','SPLIT AMOUNT',
			'PAYMENT DATE',
			
			'Voucher Type', 
			'Cash',
			'Rzp Card(MID, TID)',
			'Rzp UPI',
			'PayU UPI',
			'Other UPI',
			'Other Card',
        ];

		$row = [];
		foreach ($empInfo as $element) {

			// payment parse
			$parsePayment = parsePayment($element['payment'], $element['payment_mode'], $element['payment_method'], $element['transactionid'], ($element['recieved_amount'] ?? ''));
			// payment parse

			$doctorname = $element['curnt_doctor'] ?: $element['doctor_name'];
			$orderNumber = !empty($element['resale_id']) ? $element['id'] . " (999)" : $element['id'];
			$discount_type = '';
			if (isset($element['discount']) && !empty($element['discount'])) {
				$valuediscount = $element['order_price'] - $element['discount'];
				$discount_type = ($valuediscount > 0) ? 'Cash' : 'Trade';
			}
			// $sellType = ($element['sell_type'] == 'product') ? 'P' : (($element['sell_type'] == 'service') ? 'S' : '');
			if ($element['sell_type'] == 'product') {
				$sellType = 'P';
			} elseif ($element['sell_type'] == 'service') {
				if (in_array($element['order_price'], [300, 500]) && ($element['service_category'] == 'CONSULTANCY')) {
					$sellType = 'C ' . $element['service_category'];
				} else {
					$sellType = 'S ' . $element['service_category'];
				}
			} else {
				$sellType = '';
			}

			// $payment = json_decode($element['payment'], true);

			$discount = $arogyaPoints = 0;
			if ($element['arogya_points'] > 0) {
				$arogyaPoints = $element['discount'];
			} else {
				$discount = $element['discount'];
			}

			$row[] = [
				$orderNumber,
				$element['order_date'],
				$element['patient_uhid'],
				$element['customer_name'],
				$arogyaPoints,
				$element['recieved_amount'],
				$sellType,
				$parsePayment['mode'],
				$parsePayment['method'],
				$parsePayment['txn'],
				$parsePayment['rrn'],
				$parsePayment['rzp_mode'],
				$parsePayment['amount'],
				$element['payment_date'],
				
				$element['voucher_type'],
				$parsePayment['offline_cash'],
				$parsePayment['rzp_card_amount'],
				$parsePayment['rzp_upi_amount'],
				$parsePayment['payu_amount'],
				$parsePayment['other_upi'],
				$parsePayment['other_card'],
			];
			
		}
		
		echo '<table border="1" cellpadding="5" cellspacing="0">';

		/* Header */
		echo '<tr>';
		foreach ($header as $heading) {
			echo '<th style="background: aliceblue;padding: 1rem;text-wrap: nowrap;">' . htmlspecialchars($heading) . '</th>';
		}
		echo '</tr>';

		/* Data */
		foreach ($row as $r) {
			echo '<tr>';

			foreach ($r as $cell) {
				echo '<td>' . htmlspecialchars((string)$cell) . '</td>';
			}

			echo '</tr>';
		}

		echo '</table>';

		exit;
	}

	function retail_sales_order_test()
	{
		$branch = $_GET['branch'] ?? 1;
		$from = $_GET['from'] ?? date('Y-m-d');
		$to = $_GET['to'] ?? date('Y-m-d');

		$params = array(
			'branch_id'   => $branch,
			'uhid'        => null,
			'contact_no'  => null,
			'report_date' => null,
			'start_date'  => $from,
			'end_date'    => $to
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '5120M');

		$empInfo = $this->Report_master_model->get_retail_sales_report_export($params);

		if (!empty($empInfo)) {

			$headings = [
				'ORDER NUMBER','ORDER DATE','PATIENT UHID',
				'PATIENT NAME',
				'Swadeshi Health Points','ORDER PRICE',
				
				'PAYMENT MODE','PAYMENT METHOD','TRANSACTION ID',
				'RAZORPAY RR_NUMBER','RAZORPAY PAYMENT_MODE','SPLIT AMOUNT',
				'PAYMENT DATE',

				'RAZORPAY', 'PAYU', 'CASH', 'OTHER',
			];

			$rowData = [];
			$chunk = array_chunk($empInfo, 5000);
			foreach ($chunk as $ch) {
				foreach ($ch as $element) {

					// payment parse
					$parsePayment = parsePayment($element['payment'], $element['payment_mode'], $element['payment_method'], $element['transactionid'], ($element['recieved_amount'] ?? ''));
					// payment parse

					$orderNumber = !empty($element['resale_id']) ? $element['id'] . " (999)" : $element['id'];

					if ($element['sell_type'] == 'product') {
						$sellType = 'P';
					} elseif ($element['sell_type'] == 'service' && (($element['service_category'] == 'CONSULTANCY' && $element['price'] <= 500) || $element['service_category'] == '')) {
						$sellType = 'C';
					} else {
						$sellType = 'S';
					}

					$discountBy = 'N/A';
					if ($element['price'] > $element['final_price'] && !$element['discount']) {
						$discountBy = 'Cash Discount';
					} else if ($element['discount'] > 0) {
						$discountBy = 'Product Discount';
					}
					if ($element['doctor_name']) {
						$doctorname = $element['doctor_name'];
					} else {
						$doctorname = $element['doctorName'];
					}
					$invoiceID = $element['company_initials'] . '/' . $element['year'] . '/' . $element['month'] . '/' . $element['serial_no'];

					$arogyaPoints = $discount = 0;
					if ($element['arogya_points'] > 0) {
						$arogyaPoints = $element['discount'];
					} else {
						$arogyaPoints = 0;
						$discount     = $element['discount'];
					}

					$rowData[] = [
						$orderNumber,
						$element['order_date'],
						$element['patient_uhid'],
						$element['customer_name'],
						$arogyaPoints,
						$element['order_price'],
						$parsePayment['mode'],
						$parsePayment['method'],
						$parsePayment['txn'],
						$parsePayment['rrn'],
						$parsePayment['rzp_mode'],
						$parsePayment['amount'],
						$element['payment_date'],
						
						$parsePayment['rzp_amount'],
						$parsePayment['payu_amount'],
						$parsePayment['offline_cash'],
						$parsePayment['other_cash'],

					];

				}
			}

			echo '<table border="1" cellpadding="5" cellspacing="0">';

			/* Header */
			echo '<tr>';
			foreach ($headings as $heading) {
				echo '<th style="background: aliceblue;padding: 1rem;text-wrap: nowrap;">' . htmlspecialchars($heading) . '</th>';
			}
			echo '</tr>';

			/* Data */
			foreach ($rowData as $row) {
				echo '<tr>';

				foreach ($row as $cell) {
					echo '<td>' . htmlspecialchars((string)$cell) . '</td>';
				}

				echo '</tr>';
			}

			echo '</table>';

			exit;

		} else {
			return [
				'status' => false,
				'message' => 'No data found for the given parameters.'
			];
		}
	}

	function refund_product_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'order_id' => html_escape($this->input->post('order_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_refund_product_report_export_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'refund_product_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'order_id'    => $params['order_id'] ?  $params['order_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	// For refund Report
	function refund_product_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params 	 = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'order_id' => $data['order_id'] ? $data['order_id'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_refund_product_report_export($params);
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" REFUND PRODUCT REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PRODUCT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SCHEME NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'REFUND AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'REFUND REMARK');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DELIVERED BY');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DELIVERED DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'EDP DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'ORDER DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'AGENT');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'RECEIVED BY');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'RECEIVED DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'COUNT PRODUCT');
				$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'COUNT RECEIVED');
				$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Refund Type');
				$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Product Code');
				$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'GST RATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'PRODUCT CONDITION');
				// set Row
				$rowCount = 2;
				$orderRepeat = 0;
				foreach ($empInfo as $element) {
					if (!empty($element['resale_id'])) {
						$orderNumber = $element['orders_id'] . " (999)";
					} else {
						$orderNumber = $element['orders_id'];
					}
					if ($orderRepeat != $orderNumber) {
						$refundPrice = $element['refund_price'];
						$orderPrice = $element['order_price'];
						$quantity = $element['quantity'];
						$recievedQty = $element['qty'];
					} else {
						$refundPrice = '';
						$orderPrice = '';
						$quantity = '';
						$recievedQty = '';
					}

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $orderNumber);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['customer_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['medicine_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['order_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $refundPrice);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['remarks']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['branchName']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['order_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['orders_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['op_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['namesh']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['returnBranch']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $orderPrice);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['od_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $quantity);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, '1');
					$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['transaction'] ? 'Wallet' : '');
					$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['productCode']);
					$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['gst_rate']);
					$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['product_condition']);
					$orderRepeat = $orderNumber;
					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'Refund_product_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function refund_order_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'order_id' => html_escape($this->input->post('order_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_refund_order_report_export_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'refund_order_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'order_id'    => $params['order_id'] ?  $params['order_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function refund_order_report_export($data)
	{
		try {
			$params = array(
				'branch_id'   => $data['branch_id'] ? $data['branch_id'] : 0,
				'order_id'    => $data['order_id'] ? $data['order_id'] : null,
				'report_date' => $data['report_date'] ? $data['report_date'] : null,
				'start_date'  => $data['from_date'] ? $data['from_date'] : null,
				'end_date'    => $data['to_date'] ? $data['to_date'] : null
			);

			$empInfo = $this->Report_master_model->get_refund_order_report_export($params);

			if (!empty($empInfo)) {
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'Refund_ORDER_report_' . time() . '.csv';

				// CSV file open
				$fp = fopen($savePath . $filename, 'w');

				if ($fp === false) {
					throw new Exception("Unable to open file for writing.");
				}

				// header row
				$header = [
					'ORDER NUMBER',
					'PATIENT UHID',
					'PATIENT NAME',
					'SCHEME NAME',
					'REFUND AMOUNT',
					'REFUND REMARK',
					'DELIVERED BY',
					'DELIVERED DATE',
					'EDP DATE',
					'ORDER DATE',
					'AGENT',
					'RECEIVED BY',
					'PRICE',
					'RECEIVED DATE',
					'COUNT PRODUCT',
					'COUNT RECEIVED',
					'REFUND TYPE'
				];
				fputcsv($fp, $header);
				foreach ($empInfo as $element) {
					$row = [
						$element['order_id'] ?? '',
						$element['patient_uhid'] ?? '',
						$element['customer_name'] ?? '',
						$element['order_type'] ?? '',
						$element['refund_price'] ?? '',
						$element['remarks'] ?? '',
						$element['branchName'] ?? '',
						$element['order_date'] ?? '',
						$element['orders_date'] ?? '',
						$element['op_date'] ?? '',
						$element['namesh'] ?? '',
						$element['returnBranch'] ?? '',
						$element['order_price'] ?? '',
						$element['od_date'] ?? '',
						$element['quantity'] ?? '',
						$element['qty'] ?? '',
						($element['transaction']) ? 'Wallet' : ''
					];
					fputcsv($fp, $row);
				}

				fclose($fp);

				$response['status']   = true;
				$response['message']  = 'CSV Report generated successfully.';
				$response['filename'] = $filename;
			} else {
				$response['status']  = false;
				$response['message'] = 'No data found.';
			}

			return $response;
		} catch (Exception $e) {
			customLogFile($e->getMessage());
			$response['status']  = false;
			$response['message'] = $e->getMessage();
		}
		//$export_type=html_escape($this->input->post('export_type'));

	}


	function patient_open_free_medicine_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_patient_patient_open_free_medicine_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_open_free_medicine_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_open_free_medicine($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';

		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'patient_id' => $data['uhid'] ? $data['uhid'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_patient_patient_open_free_medicine_export($params);

			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				//$objPHPExcel->getActiveSheet()->setTitle("PATIENT OPEN FREE MEDICINE REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'MEDICINE NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'QUANTITY');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'REMARKS');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'STATUS');

				$rowCount = 2;
				foreach ($empInfo as $element) {
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_id']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['medicine_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['qty']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['created_at']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['remark']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['status']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_open_free_medicine_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}


	function retailsales_service_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_patient_therapy_report_export_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'retailsales_service_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function retailsales_service_report($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';

		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'patient_id' => $data['uhid'] ? $data['uhid'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		if ($export_type == 'EXCEL') {
			// load excel library
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');

			$this->load->library('excel');
			$patientTherapy = $this->Report_master_model->get_patient_therapy_report_export($params);
			$patientPackage = $this->Report_master_model->get_invoice_therapy_report_export($params);
			$patientConsultation = $this->Report_master_model->get_invoice_consultation_report_export($params);

			$allData = array_merge($patientPackage, $patientConsultation, $patientTherapy);
			$keys = array_column($allData, 'invoice');
			array_multisort($keys, SORT_ASC, $allData);
			// echo "<pre>";
			// print_r($allData);
			// die();
			if (!empty($allData)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'INVOICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SERVICE NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PRODUCT CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'ADDRESS');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DISTRICT');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'TEHSIL');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'AREA');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'PIN CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'QUANTITY');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'ORDER DISCOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'FINAL PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'ORDER PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'CLINIC');
				$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'DOCTOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'DOCTOR REMARKS');
				$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'THERAPIST NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'PATIENT TYPE');

				$rowCount = 2;

				foreach ($allData as $element) {
					if ($element['price'] > 0) {
						$final_amount = $element['price'] * $element['quantity'];
					} else {
						$final_amount = 'N/A';
					}

					if ($element['final_amount'] > 0) {
						$order_amount = $element['final_amount'];
					} else {
						$order_amount = 'N/A';
					}
					$invoice = $element['invoice'];
					$uhid = $element['uhid'];
					if ($element['patientName']) {
						$patientName = $element['patientName'];
					} else {
						$patientName = 'N/A';
					}
					if ($element['serviceName']) {
						$serviceName = $element['serviceName'];
					} else {
						$serviceName = 'Consultation(fee)';
					}
					if ($element['prodcode']) {
						$prodcode = $element['prodcode'];
					} else {
						$prodcode = 'N/A';
					}
					if ($element['quantity']) {
						$quantity = $element['quantity'];
					} else {
						$quantity = 1;
					}
					if ($element['address']) {
						$address = $element['address'];
					} else {
						$address = 'N/A';
					}
					if ($element['city']) {
						$city = $element['city'];
					} else {
						$city = 'N/A';
					}
					if ($element['tehsil']) {
						$tehsil = $element['tehsil'];
					} else {
						$tehsil = 'N/A';
					}
					if ($element['pin_code']) {
						$pin_code = $element['pin_code'];
					} else {
						$pin_code = 'N/A';
					}
					if ($element['area']) {
						$area = $element['area'];
					} else {
						$area = 'N/A';
					}
					if ($element['price']) {
						$price = $element['price'];
					} else {
						$price = 'N/A';
					}
					if ($element['discount']) {
						$discount = $element['discount'];
					} else {
						$discount = 'N/A';
					}
					if ($element['clinicName']) {
						$clinicName = $element['clinicName'];
					} else {
						$clinicName = 'N/A';
					}
					if ($element['doctor_name']) {
						$doctor_name = $element['doctor_name'];
					} else {
						$doctor_name = 'N/A';
					}
					if ($element['doctor_remark']) {
						$doctor_remark = $element['doctor_remark'];
					} else {
						$doctor_remark = 'N/A';
					}
					if ($element['the_therapist_name']) {
						$the_therapist_name = $element['the_therapist_name'];
					} else {
						$the_therapist_name = 'N/A';
					}
					if ($element['patient_type']) {
						$patient_type = $element['patient_type'];
					} else {
						$patient_type = 'N/A';
					}
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $invoice);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $uhid);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $patientName);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $serviceName);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $prodcode);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $address);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $city);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $tehsil);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $pin_code);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $area);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $price);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $quantity);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $discount);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $final_amount);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $order_amount);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $clinicName);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $doctor_name);
					$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $doctor_remark);
					$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $the_therapist_name);
					$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $patient_type);
					$rowCount++;
				}

				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);


				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'retail_sales_service_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function retail_patient_wise_sale_summary_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_patient_wise_sale_summary_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'retail_patient_wise_sale_summary_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	public function retail_patient_wise_sale_summary($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';

		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'patient_id' => $data['uhid'] ? $data['uhid'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);
		if ($export_type == 'EXCEL') {
			// load excel library
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_patient_wise_sale_summary_report($params);

			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'CARD NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'CASH');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CREDIT');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'TOTAL');

				$rowCount = 2;
				foreach ($empInfo as $element) {

					if ($element['mode'] == 'online') {
						$onlinePrice = $element['Price'];
					} else {
						$offlinePrice = $element['Price'];
					}
					$total = $onlinePrice + $offlinePrice;

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['benificiary_id']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $offlinePrice);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $onlinePrice);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $total);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_wise_sale_summary_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	public function patient_register_summary()
	{
		$export_type = html_escape($this->input->post('export_type'));

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'contact_number' => html_escape($this->input->post('contact_number')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		if ($export_type == 'EXCEL') {
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->patient_register($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'FATHER NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'ADDRESS');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'CARD NO');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'MOBILE NO');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'THERAPY START DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'THERAPY END DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'NO OF DAYS THERAPY TAKEN');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'TYPE OF PATIENT');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PANEL');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'STATUS');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'MOVEMENT');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'MODE OF PAYMENT');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'PAYMENT STATUS');
				$objPHPExcel->getActiveSheet()->getStyle('A1:P1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$styleArray = array(
					'font' => array(
						'bold' => true,
						'color' => array('rgb' => '000000')
					),
					'alignment' => array(
						'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					)

				);
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:P1')->applyFromArray($styleArray);
				$rowCount = 2;
				foreach ($empInfo as $element) {
					// echo "<pre>";
					$emppanel_status = $this->Report_master_model->patient_panel_register($element['uhid']);
					$filestatus = $emppanel_status['file_status'];
					$payment_status = $emppanel_status['payment_status'];
					if ($element['lama_patient_id']) {
						$status = "Lama ";
					} elseif ($element['discharge_patient_id']) {
						$status = "Discharge";
					} else {
						$status = "Continue";
					}
					if ($element['start_date']) {
						$start_date = date("d-m-Y", strtotime($element['start_date']));
					} else {
						$start_date = "";
					}

					if ($element['end_date']) {
						$end_date = date("d-m-Y", strtotime($element['end_date']));
					} else {
						$end_date = "";
					}
					// print_r($element);
					// echo $status;
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['parent_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['city']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['benificiary_id']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['invoice_uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, '--------');
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $start_date);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $end_date);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['count_no_of_therapy']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['type_of_patient']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['panel']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $status);
					$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $filestatus);
					$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['total_payment']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['mode_of_payment']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $payment_status);
					$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);


					$rowCount++;
				}
				// $objPHPExcel->getActiveSheet()->getColumnDimension('A:D')->setWidth(15);
				//die;
				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
						$objPHPExcel->getActiveSheet()->getHighestColumn() .
						$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="patient_wise_sale_summary_report.xlsx"');
				$objWriter->save('php://output');
			} else {
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_18");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			}
		} else if ($export_type == 'PDF') {
			ob_start();

			$empInfo = $this->Report_master_model->patient_register($params);
			include(APPPATH . 'views/clinic/report/print_patient_register.php');

			if (!empty($empInfo)) {
				$html = ob_get_clean();
				include(APPPATH . "third_party/mpdf60/mpdf.php");
				$mpdf = new mPDF('', 'A4');
				//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
				//$mpdf->mirrorMargins = true;
				$mpdf->SetDisplayMode('fullpage');
				//==============================================================
				$mpdf->autoScriptToLang = true;
				$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
				$mpdf->autoVietnamese = true;
				$mpdf->autoArabic = true;
				$mpdf->autoLangToFont = true;
				$mpdf->setAutoBottomMargin = 'stretch';
				$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet, 1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			} else {
				$this->session->set_userdata('report', "report_18");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			}
		}
	}

	function cod_sales_order_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
		);

		$reportData 	= $this->Report_master_model->get_cod_sales_order_report_export_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'cod_sales_order_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function cod_sales_order_report_export($data)
	{
		$params = array(
			'branch_id'   => !empty($data['branch_id']) ? $data['branch_id'] : 0,
			'uhid'        => !empty($data['uhid']) ? $data['uhid'] : null,
			'contact_no'  => !empty($data['phone_number']) ? $data['phone_number'] : null,
			'report_date' => !empty($data['report_date']) ? $data['report_date'] : null,
			'start_date'  => !empty($data['from_date']) ? $data['from_date'] : null,
			'end_date'    => !empty($data['to_date']) ? $data['to_date'] : null,
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$empInfo = $this->Report_master_model->get_cod_sales_order_report_export($params);

		if (!empty($empInfo)) {
			$savePath  = FCPATH . 'public/uploads/report_queue/';
			$filename  = 'COD_prepaid_advance_sales_order_report_' . time() . '.csv';

			$fp = fopen($savePath . $filename, 'w');
			$header = [
				'ORDER NUMBER',
				'ORDER DATE',
				'PATIENT UHID',
				'PATIENT NAME',
				'PRODUCT NAME',
				'PRODUCT CODE',
				'HSN CODE',
				'QUANTITY',
				'ADDRESS',
				'STATE',
				'DISTRICT',
				'TEHSIL',
				'AREA',
				'PIN CODE',
				'PRICE',
				'DISCOUNT',
				'GST RATE',
				'FINAL PRICE',
				'CLINIC NAME',
				'DOCTOR NAME',
				'PAYMENT METHOD',
				'GOODS/SERVICE',
				'KS ORDER ID',
				'ORDER TYPE',
				'PAYMENT REMARK',
				'ORDER STATUS',
				'SALESFORCE ID'
			];
			fputcsv($fp, $header);
			foreach ($empInfo as $element) {
				if ($element['status'] != 'returned') {
					$payment_method = !empty($element['payment_method']) ? $element['payment_method'] : "N/A";
					$doctorname = !empty($element['doctor_name']) ? $element['doctor_name'] : $element['doctorName'];
					$sellType = ($element['sell_type'] == 'product') ? 'P' : (($element['sell_type'] == 'service') ? 'S' : '');

					$row = array(
						$element['id'],
						$element['order_date'],
						$element['patient_uhid'],
						$element['customer_name'],
						$element['medicine_name'],
						$element['prodcode'],
						$element['hsn_code'],
						$element['quantity'],
						$element['address'],
						$element['state'],
						$element['district'],
						$element['tehsil'],
						$element['area'],
						$element['pin_code'],
						$element['price'],
						$element['discount'],
						$element['gst_rate'],
						$element['final_price'],
						$element['branch_user'],
						$doctorname,
						$payment_method,
						$sellType,
						$element['response_id'],
						$element['order_type'],
						$element['payment_remark'],
						$element['delivery_status'],
						$element['salesforcesId'],
					);
					fputcsv($fp, $row);
				}
			}
			fclose($fp);
			$response['status'] = true;
			$response['message'] = 'Report generated successfully.';
			$response['filename'] = $filename;
			return $response;
		}
	}


	function doctor_refferal_report()
	{
		$data['manager'] = $this->Report_master_model->get_doctor_manager();
		$data['report'] = '';
		$data['_view'] = 'admin/report/doctor_refferal_report';
		$this->load->view('layouts/admin/body', $data);
	}


	function show_champion_report_sheet()
	{
		$export_type = html_escape($this->input->post('export_type'));
		$confirmed_type = html_escape($this->input->post('confirmed_type'));
		$UserID = $this->session->userdata('id');
		$params = array(
			'branch_id' => $this->session->userdata('login_branch'),
			'added_by' => html_escape($this->input->post('added_by')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		// echo $params['added_by'];
		if ($confirmed_type == 'confimed') {
			if ($export_type == "EXCEL") {
				$this->load->library('excel');
				$report = $this->Report_master_model->get_doctor_confirmed_request_data($params);
				// print('<pre>');
				// print_r($report); die;
				// $getDataByOrder = $this->Report_master_model->get_doctor_request_by_order_data($params);
				//$allChampData = array_merge($report,$getDataByOrder);
				if (!empty($report)) {
					$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'CONFIRM DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'SOURCE OF REFERENCE');
					//$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('00FFFF');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'REQUESTER');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'EMP ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'REQ MOBILE');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'BANK NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'BANK A/C NO.');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'IFSC CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'NAME ');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'PATIENT CONTACT');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'GENDER');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'ADDRESS');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'REFER TO HIIMS');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'IS CLINIC VISIT');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'IS TREATMENT START');
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'REFE ADVANCE AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'REFE PAYMENT STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'TOTAL ORDER AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'SERVICE AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'PRODUCT AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'CONSULTANCY AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'COMMISSION IN %');
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'PENDING COMMISSION AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'PENDING PAYMENT STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'ALTERNATE CONTACT');
					// $objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'OLD ADVANCE AMOUNT');

					/* style apply for background color in heading */
					$objPHPExcel->getActiveSheet()->getStyle('A1:AB1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');

					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
					$rowCount = 2;
					foreach ($report as $element) {
						if ($element['status'] == 'confirmed') {
							$is_clinic_visit = 1;
						} else {
							$is_clinic_visit = 0;
						}
						$sourceOfReference = ucwords(trim(str_replace('_', ' ', $element['source_of_reference'])));
						if ($element['uhid']) {
							$treatment_start = 1;

							$getPrice = $this->Report_master_model->get_prices_by_uhid($element['uhid']);
							$service = isset($getPrice['service_price']) ? $getPrice['service_price'] : "-";
							$product = isset($getPrice['product_price']) ? $getPrice['product_price'] : "-";
							$consultant = isset($getPrice['consultant_price']) ? $getPrice['consultant_price'] : "-";

							// $s = $this->Report_master_model->get_service_price_by_uhid($element['uhid']);
							// if($s['pat_price']){
							// 	$service = $s['pat_price'];
							// }else{
							// 	$service = 0;
							// }
							//
							// $p = $this->Report_master_model->get_product_price_by_uhid($element['uhid']);
							// if($p['pat_price']){
							// 	$product = $p['pat_price'];
							// }else{
							// 	$product =0;
							// }
							//
							// $c = $this->Report_master_model->get_consultant_price_by_uhid($element['uhid']);
							// if($c['pat_price']){
							// 	$consultant = $c['pat_price'];
							// }else{
							// 	$consultant =0;
							// }
							if ($element['appointment_patient_id']) {
								$patient_type = "OPD";
							} elseif ($element['pt_patient_type'] == "ipd") {
								$patient_type = "IPD";
							} elseif ($element['pt_patient_type'] == "day_care") {
								$patient_type = "DAY CARE";
							} else {
								$patient_type = "-";
							}
						} else {
							$treatment_start = 0;
							$service = 0;
							$product = 0;
							$consultant = 0;
						}

						if (!empty($element['advance_amount'])) {
							$advanceAmountStatus = $element['advance_amount_status'];
						} else {
							$advanceAmountStatus = "";
						}

						if (!empty($element['pending_amount'])) {
							$pendingAmountStatus = $element['pending_amount_status'];
						} else {
							$pendingAmountStatus = "";
						}


						//$total = $this->Report_master_model->get_patient_payment_wise($element['uhid']);
						$totalAmount = $service + $product + $consultant;
						//$advanceAmount = $this->Report_master_model->getAdvanceAmount($element['uhid']);
						// echo "Total: ".$totalAmount; die;
						$commission = ($service +  $product + $consultant) / 100 * 5;
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
						$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount,  $element['registration_date']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount,  $sourceOfReference);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['emp_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['doctornumber']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['bank_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['account_number']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['ifsc_code']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['patient_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['uhid']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						if ($UserID == 275 || $UserID == 695 || $UserID == 837) {
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['contact_number']);
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, '---------');
						}
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['gender']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['address']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['clinicName']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $patient_type);
						$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $is_clinic_visit);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $treatment_start);
						$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['advance_amount']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $advanceAmountStatus);
						$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $totalAmount);
						$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $service);
						$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $product);
						$objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $consultant);
						$objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(18);
						$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $commission);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(18);
						$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['pending_amount']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(18);
						$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $pendingAmountStatus);
						$objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(18);
						if ($UserID == 275 || $UserID == 695  || $UserID == 837) {
							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['alternate_number']);
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, '---------');
						}
						$objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(15);
						// $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $advanceAmount['total_price']);
						// $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(18);

						$rowCount++;
					}

					$objPHPExcel->getActiveSheet()->getStyle(
						'A1:' .
							$objPHPExcel->getActiveSheet()->getHighestColumn() .
							$objPHPExcel->getActiveSheet()->getHighestRow()
					)->applyFromArray($borderStyleArray);
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					header("Content-Type: application/vnd.ms-excel");
					header('Content-Disposition: attachment; filename="referral_report.xlsx"');
					$objWriter->save('php://output');
				} else {
					// $this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_18");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/doctor_refferal_report');
				}
			} else if ($export_type == 'PDF') {
				ob_start();

				$payInfo = $this->Report_master_model->get_request_data($params);
				include(APPPATH . 'views/doctor/report/print_champ_report.php');

				if (!empty($payInfo)) {
					$html = ob_get_clean();
					include(APPPATH . "third_party/mpdf60/mpdf.php");
					$mpdf = new mPDF('', 'A4');
					//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
					//$mpdf->mirrorMargins = true;
					$mpdf->SetDisplayMode('fullpage');
					//==============================================================
					$mpdf->autoScriptToLang = true;
					$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
					$mpdf->autoVietnamese = true;
					$mpdf->autoArabic = true;
					$mpdf->autoLangToFont = true;
					$mpdf->setAutoBottomMargin = 'stretch';
					$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
					$mpdf->WriteHTML($stylesheet, 1);
					$mpdf->WriteHTML($html);
					//$mpdf->AddPage();
					$mpdf->Output($filePath);
					$mpdf->Output();
					//$mpdf->Output( $filePath,'S');
					exit;
				} else {
					$this->session->set_userdata('report', "report_18");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/doctor_refferal_report');
				}
			}
		} else {
			if ($export_type == "EXCEL") {
				$this->load->library('excel');
				$report = $this->Report_master_model->get_doctor_request_data($params);
				// $getDataByOrder = $this->Report_master_model->get_doctor_request_by_order_data($params);

				//$allChampData = array_merge($report,$getDataByOrder);
				// echo '<pre>';
				// print_r($report);
				// echo '</pre>'; die;
				if (!empty($report)) {
					$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'CONFIRM DATE');
					//$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('00FFFF');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'REQUESTER');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'EMP ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'REQ MOBILE');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BANK NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'BANK A/C NO.');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'IFSC CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'NAME ');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PATIENT CONTACT');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'GENDER');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'ADDRESS');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'REFER TO HIIMS');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'IS CLINIC VISIT');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'IS TREATMENT START');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'REFE ADVANCE AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'REFE PAYMENT STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'TOTAL ORDER AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'SERVICE AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'PRODUCT AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'CONSULTANCY AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'COMMISSION IN %');
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'PENDING COMMISSION AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'PENDING PAYMENT STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'ALTERNATE CONTACT');

					/* style apply for background color in heading */
					$objPHPExcel->getActiveSheet()->getStyle('A1:AA1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');

					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
					$rowCount = 2;
					foreach ($report as $element) {

						if ($element['status'] == 'confirmed') {
							$is_clinic_visit = 1;
						} else {
							$is_clinic_visit = 0;
						}
						if ($element['uhid']) {
							$treatment_start = 1;
							$getPrice = $this->Report_master_model->get_prices_by_uhid($element['uhid']);
							$service = isset($getPrice['service_price']) ? $getPrice['service_price'] : "-";
							$product = isset($getPrice['product_price']) ? $getPrice['product_price'] : "-";
							$consultant = isset($getPrice['consultant_price']) ? $getPrice['consultant_price'] : "-";
							// echo "service: ".$data['service_price']." product: ".$data['product_price']." Cons: ".$data['consultant_price']; die;
							// $s = $this->Report_master_model->get_service_price_by_uhid($element['uhid']);
							// if($s['pat_price']){
							// 	$service = $s['pat_price'];
							// }else{
							// 	$service = "-";
							// }
							//
							// $p = $this->Report_master_model->get_product_price_by_uhid($element['uhid']);
							// if($p['pat_price']){
							// 	$product = $p['pat_price'];
							// }else{
							// 	$product ="-";
							// }
							//
							// $c = $this->Report_master_model->get_consultant_price_by_uhid($element['uhid']);
							// if($c['pat_price']){
							// 	$consultant = $c['pat_price'];
							// }else{
							// 	$consultant ="-";
							// }

							// $total = $this->Report_master_model->get_patient_payment_wise($element['uhid']);

							// if($total['total_amount']){
							// 	$total_price = $total['total_amount'];
							// 	}else{
							// 	$total_price ="-";
							// }
							// $patient_type = $total['patient_type'];
							if ($element['appointment_patient_id']) {
								$patient_type = "OPD";
							} elseif ($element['pt_patient_type'] == "ipd") {
								$patient_type = "IPD";
							} elseif ($element['pt_patient_type'] == "day_care") {
								$patient_type = "DAY CARE";
							} else {
								$patient_type = "-";
							}
						} else {
							$treatment_start = 0;
							$service = 0;
							$product = 0;
							$consultant = 0;
							//$total_price = "-";
							$patient_type = "-";
						}


						if (!empty($element['advance_amount'])) {
							$advanceAmountStatus = $element['advance_amount_status'];
						} else {
							$advanceAmountStatus = "";
						}

						if (!empty($element['pending_amount'])) {
							$pendingAmountStatus = $element['pending_amount_status'];
						} else {
							$pendingAmountStatus = "";
						}

						$totalAmount = $service + $product + $consultant;
						$commission = ($service +  $product + $consultant) / 100 * 5;
						//$advanceAmount = $this->Report_master_model->getAdvanceAmount($element['uhid']);

						if ($element['confirm_branch_name']) {
							//$branch = $this->Report_master_model->branch_name_details($element['confirm_branch_id']);
							$element['confirm_branch_name'];
						} else {
							$branch_name = $element['clinicName'];
						}

						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
						$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount,  $element['registration_date']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['emp_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctornumber']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['bank_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['account_number']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['ifsc_code']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['patient_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['uhid']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						if ($UserID == 275 || $UserID == 695 || $UserID == 837) {
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['contact_number']);
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '---------');
						}
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['gender']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['address']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $branch_name);
						$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $patient_type);
						$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $is_clinic_visit);
						$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $treatment_start);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['advance_amount']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $advanceAmountStatus);
						$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $totalAmount);
						$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $service);
						$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $product);
						$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(19);
						$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $consultant);
						$objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(18);
						$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $commission);
						$objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(18);
						$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['pending_amount']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(18);
						$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $pendingAmountStatus);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(18);
						if ($UserID == 275 || $UserID == 695) {
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['alternate_number']);
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, '---------');
						}
						$objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
						$rowCount++;
					}

					$objPHPExcel->getActiveSheet()->getStyle(
						'A1:' .
							$objPHPExcel->getActiveSheet()->getHighestColumn() .
							$objPHPExcel->getActiveSheet()->getHighestRow()
					)->applyFromArray($borderStyleArray);
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					header("Content-Type: application/vnd.ms-excel");
					header('Content-Disposition: attachment; filename="referral_report.xlsx"');
					$objWriter->save('php://output');
				} else {
					// $this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_18");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/doctor_refferal_report');
				}
			} else if ($export_type == 'PDF') {
				ob_start();

				$payInfo = $this->Report_master_model->get_request_data($params);
				include(APPPATH . 'views/doctor/report/print_champ_report.php');

				if (!empty($payInfo)) {
					$html = ob_get_clean();
					include(APPPATH . "third_party/mpdf60/mpdf.php");
					$mpdf = new mPDF('', 'A4');
					//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
					//$mpdf->mirrorMargins = true;
					$mpdf->SetDisplayMode('fullpage');
					//==============================================================
					$mpdf->autoScriptToLang = true;
					$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
					$mpdf->autoVietnamese = true;
					$mpdf->autoArabic = true;
					$mpdf->autoLangToFont = true;
					$mpdf->setAutoBottomMargin = 'stretch';
					$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
					$mpdf->WriteHTML($stylesheet, 1);
					$mpdf->WriteHTML($html);
					//$mpdf->AddPage();
					$mpdf->Output($filePath);
					$mpdf->Output();
					//$mpdf->Output( $filePath,'S');
					exit;
				} else {
					$this->session->set_userdata('report', "report_18");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/doctor_refferal_report');
				}
			}
		}
	}


	function old_new_register_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
		);

		$reportData 	= $this->Report_master_model->getActivePatientsFromDateCount($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'old_new_register_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}


	public function old_new_register_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
		);
		if ($export_type == "EXCEL") {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empInfoArr = $this->Report_master_model->getActivePatientsFromDate($params);
			//echo "<pre>"; print_r($empInfoArr);
			$opdPatients = $empInfoArr['opd_patients'];
			$ipdPatients = $empInfoArr['ipd_patients'];
			$patientArr = array_merge($opdPatients, $ipdPatients);
			$tempArr = array_unique(array_column($patientArr, 'uhid'));
			$empInfo = array_intersect_key($patientArr, $tempArr);
			// echo "<pre>";
			//print_r($empInfo);

			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'ADDRESS');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT STATUS');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SERVICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'MEDICINE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'SHIFTED TO');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'REGISTRATION DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOCTOR');
				$objPHPExcel->getActiveSheet()->getStyle('A1:J1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$styleArray = array(
					'font' => array(
						'bold' => true,
						'color' => array('rgb' => '000000')
					),
					'alignment' => array(
						'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					)

				);
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($styleArray);
				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {
					$regDate = date("Y-m-d", strtotime($element['reg_date']));
					$apnDate = date("Y-m-d", strtotime($element['apn_date']));
					$patDate = date("Y-m-d", strtotime($element['pat_date']));
					if ($regDate == $apnDate) {
						$patient_type = "New";
						$new_total += count($patient_type);
					} else {
						$patient_type = "Old";
						$old_total += count($patient_type);
					}

					if ($element['service_name']) {
						$service = "S";
						$service_total += count($service);
					} else {
						$service = "-";
					}

					if ($element['medicine_name']) {
						$product = "P";
						$product_total += count($product);
					} else {
						$product = "-";
					}
					if ($patient_type == "New") {
						if ($element['service_name']) {
							$new_service_total += count($service);
						}

						if ($element['medicine_name']) {
							$new_product_total += count($product);
						}
					} elseif ($patient_type == "Old") {
						if ($element['service_name']) {
							$old_service_total += count($service);
						}
						if ($element['medicine_name']) {
							$old_product_total += count($product);
						}
					}

					if ($element['type']) {
						if ($element['type'] == "ipd") {
							$type = "IPD";
						} elseif ($element['type'] == "day_care") {
							$type = "DAY CARE";
						}
					} elseif ($element['opdtype']) {
						$type = "OPD";
					}

					if ($element['apn_date']) {
						$regdate =  date("d-m-Y", strtotime($element['apn_date']));
					} else {
						$regdate =  date("d-m-Y", strtotime($element['pat_date']));
					}

					if ($key = array_search($element['uhid'], array_column($ipdPatients, 'uhid')) !== false) {
						$shiftedTo = strtoupper($ipdPatients[$key]['type']);
					} else {
						$shiftedTo = "N\A";
					}

					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['address']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $patient_type);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $service);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $product);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $type);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $shiftedTo);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $regdate);
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
					$rowCount++;
				}


				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
						$objPHPExcel->getActiveSheet()->getHighestColumn() .
						$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$total_val = $new_total + $old_total;
				$total_new_service_per = $new_service_total + $new_product_total;
				$total_old_service_per = $old_service_total + $old_product_total;
				$old_percentage = number_format(($old_total / $total_val) * 100, 2);
				$new_percentage = number_format(($new_total / $total_val) * 100, 2);
				$new_service_per = number_format(($new_service_total / $new_total) * 100, 2);
				$new_medicine_per = number_format(($new_product_total / $new_total) * 100, 2);
				$old_medicine_per = number_format(($old_product_total / $old_total) * 100, 2);
				$old_service_per = number_format(($old_service_total / $old_total) * 100, 2);
				$objPHPExcel->getActiveSheet()->getStyle('k1:N1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$objPHPExcel->getActiveSheet()->getStyle('K1:N1')->applyFromArray($styleArray);
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PATIENT STATUS');
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'PATIENT %');
				$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Medicine %');
				$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Service %');
				$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
				$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'Old Patient');
				$objPHPExcel->getActiveSheet()->SetCellValue('L2', $old_percentage . '%');
				$objPHPExcel->getActiveSheet()->SetCellValue('M2', $old_medicine_per . '%');
				$objPHPExcel->getActiveSheet()->SetCellValue('N2', $old_service_per . '%');
				$objPHPExcel->getActiveSheet()->SetCellValue('K3', 'New Patient');
				$objPHPExcel->getActiveSheet()->SetCellValue('L3', $new_percentage . '%');
				$objPHPExcel->getActiveSheet()->SetCellValue('M3', $new_medicine_per . ' %');
				$objPHPExcel->getActiveSheet()->SetCellValue('N3', $new_service_per . ' %');
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'old_new_register_report_export_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function patient_registration_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_type' => html_escape($this->input->post('patient_type')),
		);

		$patient_type	=	html_escape($this->input->post('patient_type'));
		if ($patient_type == 'OPD') {
			$reportData = $this->Report_master_model->get_opd_patient_report_count($params);
		} elseif ($patient_type == 'IPD') {
			$reportData = $this->Report_master_model->get_ipd_patient_report_count($params);
		} elseif ($patient_type == 'daycare') {
			$reportData = $this->Report_master_model->get_daycare_patient_report_count($params);
		} else {
			$reportData = $this->Report_master_model->get_all_patient_report_count($params);
		}
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_registration_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id' => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'   => $params['end_date'] ?  $params['end_date'] : null,
				'from_date' => $params['start_date'] ?  $params['start_date'] : null,
				'report_date' => $params['report_date'] ? $params['report_date'] : null,
				'patient_type' => $params['patient_type'] ? $params['patient_type'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function patient_detail_registration_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_type' => html_escape($this->input->post('patient_type')),
		);

		$patient_type	=	html_escape($this->input->post('patient_type'));
		if ($patient_type == 'OPD') {
			$reportData = $this->Report_master_model->get_opd_detail_patient_report_count($params);
		} elseif ($patient_type == 'IPD') {
			$reportData = $this->Report_master_model->get_ipd_detail_patient_report_count($params);
		} elseif ($patient_type == 'daycare') {
			$reportData = $this->Report_master_model->get_daycare_detail_patient_report_count($params);
		} else {
			$reportData = $this->Report_master_model->get_all_detail_patient_report_count($params);
		}
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_detail_registration_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id' => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'   => $params['end_date'] ?  $params['end_date'] : null,
				'from_date' => $params['start_date'] ?  $params['start_date'] : null,
				'report_date' => $params['report_date'] ? $params['report_date'] : null,
				'patient_type' => $params['patient_type'] ? $params['patient_type'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_registration_export($data)
	{
		$UserID = $this->session->userdata('id');
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$patient_type = $data['patient_type'] ? $data['patient_type'] : null;
		$params = array(
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			// load excel library
			$this->load->library('excel');
			$empAllData = $this->Report_master_model->get_all_patient_report($params);
			$empInfoOpd = $this->Report_master_model->get_opd_patient_report($params);
			$empInfoIpd = $this->Report_master_model->get_ipd_patient_report($params);
			$empInfoDayCare = $this->Report_master_model->get_daycare_patient_report($params);
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			if ($patient_type == 'OPD') {
				if (!empty($empInfoOpd)) {
					$objPHPExcel->getActiveSheet()->setTitle("OPD PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GEN');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BRANCH');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH STATE');

					// set Row
					$rowCount = 2;
					foreach ($empInfoOpd as $element) {
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['date_app']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['date_app']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, '');
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'opd_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} elseif ($patient_type == 'IPD') {
				if (!empty($empInfoIpd)) {
					$objPHPExcel->getActiveSheet()->setTitle("IPD PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BED NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'AGE ');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'GEN ');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'CONTACT NUMBER ');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'BRANCH ');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'CONSULTANT NAME ');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DOA ');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOD');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'BRANCH STATE');

					// set Row
					$rowCount = 2;
					foreach ($empInfoIpd as $element) {
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['bed_number']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $contactNumber);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['created_at']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['bed_number']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $contactNumber);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['created_at']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['end_date']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'ipd_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} elseif ($patient_type == 'daycare') {
				if (!empty($empInfoDayCare)) {
					$objPHPExcel->getActiveSheet()->setTitle("DAYCARE PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BRANCH');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH STATE');


					// set Row
					$rowCount = 2;
					foreach ($empInfoDayCare as $element) {
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'daycare_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} else {
				if (!empty($empAllData)) {
					$objPHPExcel->getActiveSheet()->setTitle("ALL PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'BRANCH');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'BRANCH STATE');

					// set Row
					$rowCount = 2;
					foreach ($empAllData as $element) {
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['type']) {
							$setType = $element['type'];
						} else {
							$setType = "OPD";
						}

						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $setType);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['date_app']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $setType);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['date_app']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'all_patient_report_' . time() . '.xlsx';
					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			}
		}
	}
	function patient_detail_registration_export($data)
	{
		$UserID = $this->session->userdata('id');
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$patient_type = $data['patient_type'] ? $data['patient_type'] : null;
		$params = array(
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			// load excel library
			$this->load->library('excel');




			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			if ($patient_type == 'OPD') {
				$empInfoOpd = $this->Report_master_model->get_opd_detail_patient_report($params);
				if (!empty($empInfoOpd)) {
					$objPHPExcel->getActiveSheet()->setTitle("OPD PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PARENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'GEN');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'MARITAL STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'AADHAR CARD NO');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PINCODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'ADDRESS');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'LANDMARK'); // ✅ moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'AREA');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'TEHSIL');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'CITY');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'STATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'COUNTRY');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'OCCUPATION');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'HEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'WEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'BLOOD GROUP');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'ALLERGIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'SURGERIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'DIET TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'ADDICTION');
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'SYMPTOMS'); // ✅ moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'PROBLEMS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'PULSE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'SPO2');
					$objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AD1', 'PATIENT SUB TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AE1', 'BENEFICIARY ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('AF1', 'SCHEME TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AG1', 'INSURANCE COMPANY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AH1', 'AYUSH COVERED');
					$objPHPExcel->getActiveSheet()->SetCellValue('AI1', 'REFERRAL CLINIC');
					$objPHPExcel->getActiveSheet()->SetCellValue('AJ1', 'RELIGION');
					$objPHPExcel->getActiveSheet()->SetCellValue('AK1', 'REGISTRATION DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AL1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('AM1', 'OPD DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AN1', 'ADDED BY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AO1', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AP1', 'SUB DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AQ1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AR1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('AS1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AT1', 'BRANCH STATE');

					// set Row
					$rowCount = 2;
					foreach ($empInfoOpd as $element) {
						$allergies = parseSerializedField($element['allergies']);
						$addiction = parseSerializedField($element['addiction']);
						$formattedHeight = cleanHeight($element['height']);
						$dateOnly = substr($element['registration_at'], 0, 10);
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']); // after uhid
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['parent_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['marital_status']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['aadhar_card_no']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['pincode']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['address']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['landmark']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['area']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['tehsil']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['city']);
								$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['state']);
								$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['country']);
								$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['occupation']);
								$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $formattedHeight);
								$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['weight']);
								$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['blood_group']);
								$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $allergies);
								$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['surgeries']);
								$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['diet_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $addiction);
								$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['symptoms']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['problems']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['pulse']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['spo2']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['patient_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['patient_sub_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['benificiary_id']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['scheme_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['insurance_company']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['ayush_covered']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['referral_clinic']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['religion']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $dateOnly); // REGISTRATION DATE
								$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $element['date_app']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $element['addedName']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['diagnosis_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['sub_diagnosis_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AR' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AS' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AT' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['parent_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['marital_status']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['aadhar_card_no']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['pincode']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['address']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['landmark']); // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['area']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['tehsil']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['city']);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['state']);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['country']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['occupation']);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $formattedHeight);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['weight']);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['blood_group']);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $allergies);
							$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['surgeries']);
							$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['diet_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $addiction);
							$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['symptoms']); // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['problems']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['pulse']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['spo2']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['patient_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['patient_sub_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['benificiary_id']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['scheme_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['insurance_company']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['ayush_covered']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['referral_clinic']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['religion']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $dateOnly); // REGISTRATION DATE
							$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $element['date_app']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $element['addedName']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['diagnosis_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['sub_diagnosis_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AR' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AS' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AT' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'opd_detail_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} elseif ($patient_type == 'IPD') {
				$empInfoIpd = $this->Report_master_model->get_ipd_detail_patient_report($params);
				if (!empty($empInfoIpd)) {
					$objPHPExcel->getActiveSheet()->setTitle("IPD PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH'); // stays after UHID
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BED NUMBER');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'GEN');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'MARITAL STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'AADHAR CARD NO');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOA');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'DOD');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'PINCODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'ADDRESS');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'LANDMARK'); // moved next to ADDRESS
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'AREA');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'TEHSIL');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'CITY');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'STATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'COUNTRY');
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'OCCUPATION');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'HEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'WEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'BLOOD GROUP');
					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'ALLERGIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'SURGERIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'DIET TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'ADDICTION');
					$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'SYMPTOMS'); // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'PROBLEMS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AD1', 'PULSE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AE1', 'SPO2');
					$objPHPExcel->getActiveSheet()->SetCellValue('AF1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AG1', 'PATIENT SUB TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AH1', 'BENEFICIARY ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('AI1', 'SCHEME TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AJ1', 'INSURANCE COMPANY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AK1', 'AYUSH COVERED');
					$objPHPExcel->getActiveSheet()->SetCellValue('AL1', 'REFERRAL CLINIC');
					$objPHPExcel->getActiveSheet()->SetCellValue('AM1', 'RELIGION');
					$objPHPExcel->getActiveSheet()->SetCellValue('AN1', 'REGISTRATION DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AO1', 'ADDED BY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AP1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AQ1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('AR1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AS1', 'BRANCH STATE');
					// set Row
					$rowCount = 2;
					foreach ($empInfoIpd as $element) {
						$allergies = parseSerializedField($element['allergies']);
						$addiction = parseSerializedField($element['addiction']);
						$formattedHeight = cleanHeight($element['height']);
						$dateOnly = substr($element['registration_at'], 0, 10);
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']); // after UHID
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bed_number']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['gender']); // moved after aadhar_card_no
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['marital_status']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['aadhar_card_no']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['created_at']); // DOA
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['end_date']);    // DOD

								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['pincode']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['address']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['landmark']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['area']);
								$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['tehsil']);
								$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['city']);
								$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['state']);
								$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['country']);
								$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['occupation']);
								$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $formattedHeight);
								$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['weight']);
								$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['blood_group']);
								$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $allergies);
								$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['surgeries']);
								$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['diet_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $addiction);
								$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['symptoms']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['problems']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['pulse']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['spo2']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['patient_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['patient_sub_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['benificiary_id']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['scheme_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['insurance_company']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $element['ayush_covered']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $element['referral_clinic']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $element['religion']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $dateOnly);
								$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['addedName']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AR' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AS' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bed_number']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['marital_status']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['aadhar_card_no']);  // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['created_at']); // DOA
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['end_date']);   // DOD

							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['pincode']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['address']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['landmark']); // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['area']);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['tehsil']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['city']);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['state']);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['country']);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['occupation']);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $formattedHeight);
							$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['weight']);
							$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['blood_group']);
							$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $allergies);
							$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['surgeries']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['diet_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $addiction);

							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['symptoms']); // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['problems']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['pulse']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['spo2']);

							$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['patient_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['patient_sub_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['benificiary_id']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['scheme_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['insurance_company']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $element['ayush_covered']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $element['referral_clinic']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $element['religion']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $dateOnly);
							$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['addedName']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AR' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AS' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'ipd_detail_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} elseif ($patient_type == 'daycare') {
				$empInfoDayCare = $this->Report_master_model->get_daycare_detail_patient_report($params);
				if (!empty($empInfoDayCare)) {
					$objPHPExcel->getActiveSheet()->setTitle("DAYCARE PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'MARITAL STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'AADHAR CARD NO');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PINCODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'ADDRESS');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'LANDMARK'); // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'AREA');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'TEHSIL');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'CITY');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'STATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'COUNTRY');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'OCCUPATION');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'HEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'WEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'BLOOD GROUP');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'ALLERGIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'SURGERIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'DIET TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'ADDICTION');

					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'SYMPTOMS'); // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'PROBLEMS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'PULSE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'SPO2');

					$objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AD1', 'PATIENT SUB TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AE1', 'BENEFICIARY ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('AF1', 'SCHEME TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AG1', 'INSURANCE COMPANY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AH1', 'AYUSH COVERED');
					$objPHPExcel->getActiveSheet()->SetCellValue('AI1', 'REFERRAL CLINIC');
					$objPHPExcel->getActiveSheet()->SetCellValue('AJ1', 'RELIGION');
					$objPHPExcel->getActiveSheet()->SetCellValue('AK1', 'REGISTRATION DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AL1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AM1', 'ADDED BY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AN1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AO1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('AP1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AQ1', 'BRANCH STATE');


					// set Row
					$rowCount = 2;
					foreach ($empInfoDayCare as $element) {
						$allergies = parseSerializedField($element['allergies']);
						$addiction = parseSerializedField($element['addiction']);
						$formattedHeight = cleanHeight($element['height']);
						$dateOnly = substr($element['registration_at'], 0, 10);
						$dateCreated = substr($element['created_at'], 0, 10);
						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['marital_status']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['aadhar_card_no']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['pincode']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['address']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['landmark']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['area']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['tehsil']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['city']);
								$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['state']);
								$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['country']);
								$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['occupation']);
								$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $formattedHeight);
								$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['weight']);
								$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['blood_group']);
								$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $allergies);
								$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['surgeries']);
								$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['diet_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $addiction);

								$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['symptoms']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['problems']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['pulse']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['spo2']);

								$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['patient_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['patient_sub_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['benificiary_id']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['scheme_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['insurance_company']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['ayush_covered']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['referral_clinic']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['religion']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $dateOnly); // Registration Date
								$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $dateCreated);
								$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $element['addedName']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['new_branch_namee']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['marital_status']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['aadhar_card_no']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['pincode']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['address']);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['area']);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['tehsil']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['city']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['state']);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['country']);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['occupation']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $formattedHeight);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['weight']);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['blood_group']);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $allergies);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['surgeries']);
							$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['diet_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $addiction);
							$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['patient_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['patient_sub_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['benificiary_id']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['scheme_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['insurance_company']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['ayush_covered']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['referral_clinic']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['religion']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['landmark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['symptoms']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['problems']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['pulse']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['spo2']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $dateOnly); // Fixed here
							$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $dateCreated);
							$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $element['addedName']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'daycare_detail_patient_report_' . time() . '.xlsx';

					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			} else {
				$empAllData = $this->Report_master_model->get_all_detail_patient_report($params);
				if (!empty($empAllData)) {
					$objPHPExcel->getActiveSheet()->setTitle("ALL PATIENT REPORT ");
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'AGE');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SEX');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'MARITAL STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'AADHAR CARD NO');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'PINCODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'ADDRESS');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'LANDMARK'); // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'AREA');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TEHSIL');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'CITY');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'STATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'COUNTRY');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'OCCUPATION');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'HEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'WEIGHT');
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'BLOOD GROUP');
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'ALLERGIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'SURGERIES');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'DIET TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'ADDICTION');

					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'SYMPTOMS');  // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'PROBLEMS');  // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'PULSE');     // moved here
					$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'SPO2');     // moved here

					$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'PATIENT SUB TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AD1', 'BENEFICIARY ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('AE1', 'SCHEME TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AF1', 'INSURANCE COMPANY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AG1', 'AYUSH COVERED');
					$objPHPExcel->getActiveSheet()->SetCellValue('AH1', 'REFERRAL CLINIC');
					$objPHPExcel->getActiveSheet()->SetCellValue('AI1', 'RELIGION');
					$objPHPExcel->getActiveSheet()->SetCellValue('AJ1', 'CONSULTANT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('AK1', 'TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AL1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AM1', 'REGISTRATION DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AN1', 'ADDED BY');
					$objPHPExcel->getActiveSheet()->SetCellValue('AO1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AP1', 'DIAGNOSIS');
					$objPHPExcel->getActiveSheet()->SetCellValue('AQ1', 'NEW BRANCH NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('AR1', 'BRANCH CODE');
					$objPHPExcel->getActiveSheet()->SetCellValue('AS1', 'BRANCH STATE');

					// set Row
					$rowCount = 2;
					foreach ($empAllData as $element) {
						$allergies = parseSerializedField($element['allergies']);
						$addiction = parseSerializedField($element['addiction']);
						$formattedHeight = cleanHeight($element['height']);
						$dateOnly = substr($element['registration_at'], 0, 10);
						$dateApp = substr($element['date_app'], 0, 10);

						if ($UserID == 275 || $UserID == 695) {
							$contactNumber = $element['contact_number'];
						} else {
							$contactNumber = '';
						}
						if ($element['type']) {
							$setType = $element['type'];
						} else {
							$setType = "OPD";
						}

						if ($element['pre_booking'] == 'yes') {
							if ($element['pre_booking_status'] == 'confirm') {
								$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['marital_status']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['aadhar_card_no']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['pincode']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['address']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['landmark']); // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['area']);
								$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['tehsil']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['city']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['state']);
								$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['country']);
								$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['occupation']);
								$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $formattedHeight);
								$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['weight']);
								$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['blood_group']);
								$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $allergies);
								$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['surgeries']);
								$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['diet_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $addiction);

								$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['symptoms']);  // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['problems']);  // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['pulse']);     // moved here
								$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['spo2']);     // moved here

								$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['patient_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['patient_sub_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['benificiary_id']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['scheme_type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['insurance_company']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['ayush_covered']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['referral_clinic']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['religion']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['doctor_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $setType);
								$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $dateApp);
								$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $dateOnly);
								$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $element['addedName']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['remark']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['diagnosis_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['new_branch_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AR' . $rowCount, $element['branch_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('AS' . $rowCount, $element['branch_state']);
								$rowCount++;
							}
						} else {

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['marital_status']);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['aadhar_card_no']);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['pincode']);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['address']);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['landmark']); // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['area']);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['tehsil']);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['city']);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['state']);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['country']);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['occupation']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $formattedHeight);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['weight']);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['blood_group']);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $allergies);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['surgeries']);
							$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['diet_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $addiction);

							$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['symptoms']); // moved here
							$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['problems']);
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['pulse']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['spo2']);

							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['patient_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $element['patient_sub_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $element['benificiary_id']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $element['scheme_type']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $element['insurance_company']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $element['ayush_covered']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $element['referral_clinic']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $element['religion']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $element['doctor_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $setType);
							$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $dateApp);
							$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $dateOnly);
							$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $element['addedName']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AP' . $rowCount, $element['diagnosis_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AQ' . $rowCount, $element['new_branch_name']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AR' . $rowCount, $element['branch_code']);
							$objPHPExcel->getActiveSheet()->SetCellValue('AS' . $rowCount, $element['branch_state']);
							$rowCount++;
						}
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					$savePath  = FCPATH . 'public/uploads/report_queue/';
					$filename  = 'all_detail_patient_report_' . time() . '.xlsx';
					try {
						$objWriter->save($savePath . $filename); // Save Excel file
						$response['status'] = true;
						$response['message'] = 'Report generated successfully.';
						$response['filename'] = $filename;
					} catch (Exception $e) {
						$response['status'] = false;
						$response['message'] = 'Error: ' . $e->getMessage();
					}

					return $response;
				}
			}
		}
	}
	//patient date entry report

	function patient_entry_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_patient_entry_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_entry_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_entry_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';

		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'patient_id' => $data['uhid'] ? $data['uhid'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_patient_entry_report($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT ENTRY REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'ATTENDENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GENDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'VISITOR TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'PURPOSE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'NO OF ATTENDENT');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'IN DATE TIME');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'OUT DATE TIME');
				$rowCount = 2;
				foreach ($empInfo as $element) {
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['gatekeeper_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, '-------');
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['purpose']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['no_of_attendent']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['created_at']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['updated_at']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_entry_export_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}


	function patient_diet_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_patient_diet_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_diet_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function patient_diet_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'patient_id' => $data['uhid'] ? $data['uhid'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		if ($export_type == 'EXCEL') {
			// load excel library
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_patient_diet_report($params);

			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT DIET REPORT");
				$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:L1');
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT DIET REPORT' . PHP_EOL . date('F j, Y'));
				$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setWrapText(true);
				$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(12);
				$style_cell = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,));

				$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'Floor');
				$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'Room Type');
				$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'Room Number');
				$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'Bed No.');
				$objPHPExcel->getActiveSheet()->SetCellValue('G2', 'Diagnosis');
				$objPHPExcel->getActiveSheet()->SetCellValue('H2', 'Room Service');
				$objPHPExcel->getActiveSheet()->SetCellValue('I2', 'Diet Schedule');
				$objPHPExcel->getActiveSheet()->SetCellValue('J2', 'Diet details');
				$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'Special Instruction');
				$objPHPExcel->getActiveSheet()->SetCellValue('L2', 'Diet Date');
				$filtered = array();
				foreach ($empInfo as $index => $columns) {
					foreach ($columns as $key => $value) {
						if ($key == 'uhid') {
							$filtered[$value][] = $columns;
						}
					}
				}
				$i = 0;
				$rowCount = 3;
				foreach ($filtered as $element) {
					// 	echo "<pre>";
					// print_r($dietreprt['diet_schedule']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element[0]['patient']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element[0]['uhid']);
					foreach ($element as $key => $value) {
						// echo "<pre>";
						// print_r($value);
						// die;
						$floorId = $value['floor_id'];
						$this->db->select('floor.floor');
						$this->db->where_in('floor.id', $floorId);
						$result = $this->db->get('floor')->result_array();
						foreach ($result as $r1) {
							$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $r1['floor']);
						}
					}
					foreach ($element as $key => $value) {
						$roomId = $value['room_id'];
						$this->db->select('room.room_type,room.room_number');
						$this->db->where_in('room.id', $roomId);
						$result = $this->db->get('room')->result_array();
						foreach ($result as $r2) {
							$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $r2['room_type']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $r2['room_number']);
						}
					}
					foreach ($element as $key => $value) {
						$bedId = $value['bed_number'];
						$this->db->select('beds.bed_number');
						$this->db->where_in('beds.id', $bedId);
						$result = $this->db->get('beds')->result_array();
						foreach ($result as $r3) {
							$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $r3['bed_number']);
						}
					}
					foreach ($element as $key => $value) {
						$diagnoId = $value['diagnosis_id'];
						$this->db->select('diagnosis.name');
						$this->db->where_in('diagnosis.id', $diagnoId);
						$result = $this->db->get('diagnosis')->result_array();
						foreach ($result as $r4) {
							$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $r4['name']);
						}
					}

					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element[0]['room_service']);
					foreach ($element as $dietreprt) {
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $dietreprt['diet_schedule']);
						$myString = $dietreprt['diet_detail'];
						$myArray = explode(',', $myString);
						$categoryArr = $this->Diet_model->get_diet_category_list();

						//echo count($categoryArr);
						for ($i = 0; $i < count($categoryArr); $i++) {

							$dietArr = $this->Diet_model->get_diet_by_parent_id_name($categoryArr[$i]['id']);
							//print_r($categoryArr[$i]['diet']);

							if (!empty($dietArr)) {
								if (in_array($dietArr[0]["id"], $myArray)) {
									// echo "<b>".$categoryArr[$i]['diet']."</b>: ";
									$category = $categoryArr[$i]['diet'];
									foreach ($dietArr as $diet) {
										// echo $diet['diet'].', ';
										$dietsub = $diet['diet'];
										// echo  $category." - ".$dietsub .'<br>';
										$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
										$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $category . ":-" . $dietsub . ",");
									}
								}
							}
						}
						// die;
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $dietreprt['instruction']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
						$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element[0]['diet_date']);
						$i++;
						$rowCount++;
					}
				}


				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="patient_diet_report_export.xlsx"');
				$objWriter->save('php://output');

				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_diet_report_export_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}


	function patient_opd_sla_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'doctor' => html_escape($this->input->post('doctor')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);


		$reportData 	= $this->Report_master_model->get_patient_opd_sla_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_referral_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'doctor_id' => $params['doctor'] ?  $params['doctor'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_opd_sla_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';

		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'patient_id' => $data['uhid'] ? $data['uhid'] : null,
			'doctor' => $data['doctor_id'] ? $data['doctor_id'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);


		if ($export_type == 'EXCEL') {
			// load excel library
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_patient_opd_sla_report($params);

			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT OPD SLA REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Patient Name');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Gate entry Time');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Registration Time');

				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Doctor Name');

				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'OPD Room');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Doctor Submit Yes/No');

				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'OPD Confirm Time');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Type');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'SLA Time');

				$rowCount = 2;
				foreach ($empInfo as $element) {
					if ($element['apn_id']) {
						$doctorID = $element['apn_id'];
					} elseif ($element['pat_id']) {
						$doctorID = $element['pat_id'];
					} else {
						$doctorID = $element['doctor_id'];
					}

					$this->db->select('doctor.name');
					$this->db->where_in('doctor.id', $doctorID);
					$doct = $this->db->get('doctor')->row_array();

					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['gate_entery_time']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['created_at']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $doct['name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['opd_room']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_checked']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['doctor_confirm_time']);
					$getType = $element['type'];
					if ($getType == "") {
						$setType = "OPD";
					} else {
						$setType = $element['type'];
					}
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $setType);

					$date1 = new DateTime($element['created_at']);
					$date2 = $date1->diff(new DateTime($element['gate_entery_time']));

					// $date1 = new DateTime('2023-07-21 02:12:51');
					// $date2 = $date1->diff(new DateTime('2023-07-12 11:10:00'));
					if ($date2->y != 0) {
						$getYears = $date2->y . 'Years,';
					} else {
						$getYears = "";
					}

					if ($date2->m != 0) {
						$getMonths = $date2->m . ' Months,';
					} else {
						$getMonths = "";
					}

					if ($date2->d != 0) {
						$getDays = $date2->d . ' Days,';
					} else {
						$getDays = "";
					}

					if ($date2->h != 0) {
						$getHours = $date2->h . ' Hours,';
					} else {
						$getHours = "";
					}

					if ($date2->i != 0) {
						$getMinutes = $date2->i . ' Minutes,';
					} else {
						$getMinutes = "";
					}

					$getHoursMinute = $getYears . "" . $getMonths . "" . $getDays . "" . $getHours . "" . $getMinutes . "" . $getSeconds;
					$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $getHoursMinute);


					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_opd_sla_report_export_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function patient_order_sale_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'contact_number' => html_escape($this->input->post('contact_number')),
		);

		$reportData 	= $this->Report_master_model->get_patient_order_sale_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_order_sale_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_order_sale_report_export($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'contact_number' => $data['phone_number'] ? $data['phone_number'] : null,
		);
		if ($export_type == 'EXCEL') {
			// load excel library
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empAllData = $this->Report_master_model->get_patient_order_sale_report($params);

			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			if (!empty($empAllData)) {
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT SALES REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GEN');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'CONSULTANT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DOA');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DOD');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'SERVICE ORDER PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PRODUCT ORDER PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'NEW BRANCH NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'BRANCH CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'BRANCH STATE');

				// set Row
				$rowCount = 2;
				foreach ($empAllData as $element) {
					if (!empty($element['end_date'])) {
						$dischargeDate = date("d-m-Y", strtotime($element['end_date']));
					} else {
						$dischargeDate = "";
					}
					if ($element['patient_type'] == 'opd') {
						$startDate = date("d-m-Y", strtotime($element['app_doa']));
					} else {
						$startDate = date("d-m-Y", strtotime($element['pt_doa']));
					}
					if ($params['contact_number'] == 'yes') {
						$contactNumber = $element['contact_number'];
					} else {
						$contactNumber = '';
					}
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['patient_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $startDate);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $dischargeDate);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['TotalServiceOrder']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['TotalProductOrder']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['new_branch_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['branch_code']);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['branch_state']);
					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_order_sale_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function branch_consultancy_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		$totalPatient 	= $this->Report_master_model->get_consultancy_order_report_count($params);
		//$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'branch_consultancy_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['patient_id'] ?  $params['patient_id'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function branch_consultancy_report_export($data)
	{
		$params = array(
			'branch_id'   => !empty($data['branch_id']) ? (int) $data['branch_id'] : 0,
			'patient_id'  => !empty($data['uhid']) ? $data['uhid'] : null,
			'report_date' => !empty($data['report_date']) ? $data['report_date'] : null,
			'start_date'  => !empty($data['from_date']) ? $data['from_date'] : null,
			'end_date'    => !empty($data['to_date']) ? $data['to_date'] : null
		);

		$empInfo = $this->Report_master_model->get_consultancy_order_report_export($params);

		if (empty($empInfo)) {
			return array(
				'status'  => false,
				'message' => 'No data found.'
			);
		}

		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0777, true);
		}

		$filename = 'branch_consultancy_report_export_' . time() . '.csv';
		$filepath = $savePath . $filename;

		$fp = fopen($filepath, 'w');
		if ($fp === false) {
			return array(
				'status'  => false,
				'message' => 'Unable to create file.'
			);
		}

		// CSV Header
		$header = array(
			'KANSOFT ORDER NUMBER',
			'ORDER NUMBER',
			'PATIENT UHID',
			'BRANCH',
			'PATIENT NAME',
			'PATIENT TYPE',
			'PAYMENT AMOUNT',
			'PAYMENT METHOD',
			'TRANSACTION ID',
			'DATE',
			'NEW BRANCH NAME',
			'BRANCH CODE',
			'BRANCH STATE',
		);
		fputcsv($fp, $header);

		// CSV Rows
		foreach ($empInfo as $element) {
			$row = array(
				isset($element['response_id']) ? $element['response_id'] : '',
				isset($element['id']) ? $element['id'] : '',
				isset($element['patient_uhid']) ? $element['patient_uhid'] : '',
				isset($element['branch_user']) ? $element['branch_user'] : '',
				isset($element['customer_name']) ? $element['customer_name'] : '',
				(!empty($element['app_total']) && (int)$element['app_total'] > 1) ? 'Old' : 'New',
				isset($element['recieved_amount']) ? $element['recieved_amount'] : '',
				isset($element['payment_method']) ? $element['payment_method'] : '',
				isset($element['transactionid']) ? $element['transactionid'] : '',
				isset($element['order_date']) ? $element['order_date'] : '',
				isset($element['new_branch_name']) ? $element['new_branch_name'] : '',
				isset($element['branch_code']) ? $element['branch_code'] : '',
				isset($element['branch_state']) ? $element['branch_state'] : '',
			);

			fputcsv($fp, $row);
		}

		fclose($fp);

		return array(
			'status'   => true,
			'message'  => 'Report generated successfully.',
			'filename' => $filename
		);
	}


	function patient_order_summary_export()
	{
		$export_type = html_escape($this->input->post('export_type'));
		// echo $export_type; die;
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		if ($export_type == 'EXCEL') {
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_order_summary_export($params);

			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT ORDER SUMMARY REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date of Latest Order');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Order Id');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Clinic Name');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Patient Name');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Type');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Total Amount');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Repeat Type');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'No of Days Passed From Due Date');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Advanced Amount');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Amount Paid');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Reg.clinic Name');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Consultaning Dr. Name');
				// $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'F/U Dr Name');
				// $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Refrral Type');
				$rowCount = 2;
				foreach ($empInfo as $element) {

					$countUhid = $this->Report_master_model->countPatientBYUHID($element['uhid']);
					if ($countUhid == 1) {
						$repeatType = "No";
					} else {
						$repeatType = "Yes";
					}

					if (!empty($element['resale_id'])) {
						$orderNumber = $element['id'] . " (999)";
					} else {
						$orderNumber = $element['id'];
					}

					$getMedicineDays = $element['days'];
					$patient_medicine_created_at = $element['patient_medicine_created_at'];
					$medicine_created_at = date("Y-m-d", strtotime($patient_medicine_created_at . " + " . $getMedicineDays . " days"));
					$todatDate = date("Y-m-d");
					$day_diff = strtotime($todatDate) - strtotime($medicine_created_at);
					$countDays = floor($day_diff / (60 * 60 * 24));
					// echo "add days: ".$getMedicineDays." original date: ".$patient_medicine_created_at." days added: ".$medicine_created_at;
					// echo "<br>";
					// echo "Today Date: ".$todatDate." days difference: ".$day_diff." count days: ".$countDays;
					// die;
					// $addDaysInMedicine = date('Y-m-d', strtotime($Date. ' + 10 days'));
					// echo $repeatType; die;
					// if($element['branch_name']){
					//    $branch = $this->Report_master_model->branch_name_details($element['branch_name']);
					//    $branch_name = $branch['name'];
					// }else{
					//    $branch_name = "";
					// }
					$updatedAt = date('d-m-y', strtotime($element['updated']));
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $updatedAt);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $orderNumber);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['customer_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['get_patient_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['order_price']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $repeatType);
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $countDays);
					$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['recieved_amount']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['advance_amount']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['doctor_doctor_name']);
					// $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
					// $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $doctorName);
					// $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
					// $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['recieved_amount']);

					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="patient_order_summary_report.xlsx"');
				$objWriter->save('php://output');
			} else {
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_24");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		} elseif ($export_type == 'PDF') {
			// get the HTML
			ob_start();
			$reportData = $this->Report_master_model->get_patient_entry_report($params);
			include(APPPATH . 'views/admin/report/print_patient_entry.php');

			if (!empty($reportData)) {
				$html = ob_get_clean();
				include(APPPATH . "third_party/mpdf60/mpdf.php");
				$mpdf = new mPDF('UTF-8', 'A4', 9, 'dejavuserif');

				//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
				//$mpdf->mirrorMargins = true;
				$mpdf->SetDisplayMode('fullpage');
				//==============================================================
				$mpdf->autoScriptToLang = true;
				$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
				$mpdf->autoVietnamese = true;
				$mpdf->autoArabic = true;
				$mpdf->autoLangToFont = true;
				$mpdf->setAutoBottomMargin = 'stretch';
				$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet, 1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			} else {
				$this->session->set_userdata('report', "report_24");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		}
	}


	function patient_wallet_report()
	{
		$export_type = html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_wallet_type' => html_escape($this->input->post('patient_wallet_type')),
			'uhid' => html_escape($this->input->post('uhid')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
		);

		$result = $this->Wallet_model->getPatientPackageReport($params);

		if (empty($result)) {
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_21");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		}


		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '2048M');
		if ($export_type == 'PDF') {
			ob_start();
			include(APPPATH . 'views/admin/report/print_patient_wallet_report.php');
			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf = new mPDF('', 'A4');
			$mpdf->SetDisplayMode('fullpage');
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet, 1);
			$mpdf->WriteHTML($html);
			$mpdf->Output($filePath);
			$mpdf->Output();
			exit;
		} elseif ($export_type == 'EXCEL') {
			$this->load->library('excel');
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);

			$objPHPExcel->getActiveSheet()->setTitle(" RETAIL SALES ORDER REPORT ");
			$excelColumn = [
				'A1' => 'Patient Name',
				'B1' => 'Patient UHID',
				'C1' => 'Package Type',
				'D1' => 'Amount',
				'E1' => 'Discount %',
				'F1' => 'Remaning Amount',
				'G1' => 'Order Id',
				'H1' => 'Tracking Id',
				'I1' => 'Payment Method',
				'J1' => 'Expire',
				'K1' => 'Status',
				'L1' => 'Created Date'
			];

			$excelColumnKey = $resultOverRide = [];
			foreach ($excelColumn as $key => $value) {
				$excelColumnKey[] = $key;
				$objPHPExcel->getActiveSheet()->SetCellValue($key, $value);
			}

			$excelColumnCount = 2;
			foreach ($result as $key => $value) {
				$resultOverRide[$key][substr($excelColumnKey[0], 0, -1) . $excelColumnCount]  = $value->patient_name;
				$resultOverRide[$key][substr($excelColumnKey[1], 0, -1) . $excelColumnCount]  = $value->patient_id;
				$resultOverRide[$key][substr($excelColumnKey[2], 0, -1) . $excelColumnCount]  = $value->type . " Months";
				$resultOverRide[$key][substr($excelColumnKey[3], 0, -1) . $excelColumnCount]  = number_format($value->amount, 2);
				$resultOverRide[$key][substr($excelColumnKey[4], 0, -1) . $excelColumnCount]  = $value->discount . "%";
				$resultOverRide[$key][substr($excelColumnKey[5], 0, -1) . $excelColumnCount]  = number_format($value->pwrm, 2);
				$resultOverRide[$key][substr($excelColumnKey[6], 0, -1) . $excelColumnCount]  = ($value->order_id) ? $value->order_id : 'N/A';
				$resultOverRide[$key][substr($excelColumnKey[7], 0, -1) . $excelColumnCount]  = ($value->tracking_id) ? $value->tracking_id : 'N/A';
				$resultOverRide[$key][substr($excelColumnKey[8], 0, -1) . $excelColumnCount]  = $value->payment_method;
				$resultOverRide[$key][substr($excelColumnKey[9], 0, -1) . $excelColumnCount]  = date('d M Y', strtotime($value->expire));
				$resultOverRide[$key][substr($excelColumnKey[10], 0, -1) . $excelColumnCount] = ($value->status) ? 'Success' : 'Failed';
				$resultOverRide[$key][substr($excelColumnKey[11], 0, -1) . $excelColumnCount] = date('d M Y', strtotime($value->pwcreated_at));
				$excelColumnCount++;
			}

			$objPHPExcel->getActiveSheet()->getStyle('A1:L1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
			$styleArray = array(
				'font' => array(
					'bold' => true,
					'color' => array('rgb' => '000000')
				),
				'alignment' => array(
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				)

			);
			$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
			$objPHPExcel->getActiveSheet()->getStyle('A1:L1')->applyFromArray($styleArray);
			foreach ($resultOverRide as $key => $value) {
				foreach ($value as $keyChild => $valueChild) {
					$objPHPExcel->getActiveSheet()->SetCellValue($keyChild, $valueChild);
					$objPHPExcel->getActiveSheet()->getColumnDimension(substr($keyChild, 0, -1))->setWidth(15);
				}
			}
			$objPHPExcel->getActiveSheet()->getStyle(
				'A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
			)->applyFromArray($borderStyleArray);
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			header("Content-Type: application/vnd.ms-excel");
			header('Content-Disposition: attachment; filename="retail_sales_order_report.xlsx"');
			$objWriter->save('php://output');
		}
	}

	function advanced_amount_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_advance_amount_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'advanced_amount_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function advanced_amount_report($data)
	{

		$export_type = html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'contact_no' => $data['phone_number'] ? $data['phone_number'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$result = $this->Report_master_model->get_advance_amount_report($params);

		$excelData = [];



		foreach ($result as $value) {
			$countTotalDays = 0;
			$advance = $value['patient_advance_amount'] - $value['totalPrice'];
			$getPackageStartDate = date('Y-m-d', strtotime($value['start_date']));
			$getPackageEndDate   = date('Y-m-d', strtotime($value['end_date']));
			$currentDate         = date('Y-m-d');
			if (($currentDate >= $getPackageStartDate) && ($currentDate <= $getPackageEndDate)) {
				$countDays = strtotime(date('Y-m-d')) - strtotime($getPackageStartDate);
				$countTotalDays = abs(round($countDays / 86400) + 1);
			} else if (($getPackageStartDate < $currentDate) && ($getPackageEndDate < $currentDate)) {
				$countDays = strtotime($getPackageEndDate) - strtotime($getPackageStartDate);
				$countTotalDays = abs(round($countDays / 86400) + 1);
			}
			$excelData[] = $value + ['advance_amount' => $advance > 0 ? $advance : 0, 'totalAmount' => ($value['patientpackage'] * $countTotalDays)];
		}

		$excelColumnName = ['PATIENT UHID', 'BRANCH', 'PATIENT NAME', 'DEPOSIT AMOUNT', 'ORDER AMOUNT', 'ADVANCE AMOUNT', 'TOTAL PACKAGE AMOUNT', 'PACKAGE START DATE', 'PACKAGE END DATE', 'PAYMENT DATE', 'NEW BRANCH NAME', 'BRANCH CODE', 'BRANCH STATE'];
		$dataKeyName = [
			'uhid',
			'branch_name',
			'patient_name',
			'patient_advance_amount',
			'totalPrice',
			'advance_amount',
			'totalAmount',
			'start_date',
			'end_date',
			'patient_payment_created_at',
			'new_branch_name',
			'branch_code',
			'branch_state',
		];

		$report = downloadReportExcel([
			'name' => 'ADVANCE AMOUNT REPORT',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'ADVANCE_AMOUNT_REPORT',
			'excelData' => $excelData
		]);

		return $report;
	}


	// Advanced Amount Report
	function advanced_amount_report_old()
	{
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '2048M');
		$export_type = html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		if ($export_type == 'EXCEL') {
			$this->load->library('excel');
			$empInfo = $this->Report_master_model->get_advance_amount_report($params);
			// echo "<pre>";
			// print_r($empInfo); die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" ADVANCE AMOUNT REPORT ");
				// $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
				// $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'DEPOSIT AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'ORDER AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'ADVANCE AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PAYMENT DATE');
				$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$styleArray = array(
					'font' => array(
						'bold' => true,
						'color' => array('rgb' => '000000')
					),
					'alignment' => array(
						'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					)

				);
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);
				// set Row
				$rowCount = 2;
				$advanceAmount = 0;
				foreach ($empInfo as $element) {
					if (!empty($element['patient_payment_created_at'])) {
						$orderDate = date('Y-m-d', strtotime($element['patient_payment_created_at']));
					} else {
						$orderDate = "";
					}

					$depositAmount = $element['total_patient_advance_amount'];
					$getAdvanceAmount = $element['total_patient_advance_amount'] - $element['total_recieved_amount'];
					if ($getAdvanceAmount > 0) {
						$setAdvanceAmount = $getAdvanceAmount;
						$getPendingAmount = 0;
					} else {
						$setAdvanceAmount = 0;
						$getPendingAmount = $getAdvanceAmount;
					}
					if ($element['sell_type'] == 'product') {
						$sellTyep = 'P';
					} elseif ($element['sell_type'] == 'service') {
						$sellTyep = 'S';
					} else {
						$sellTyep = '';
					}
					// $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['ordersId']);
					// $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					// $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $orderDate);
					// $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $depositAmount);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					//$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['total_recieved_amount']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['order_price']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $setAdvanceAmount);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
					// $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $getPendingAmount);
					// $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					// $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, '----');
					// $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['patient_wallet_remaning_amount']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $sellTyep);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $orderDate);
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
					$rowCount++;
				}
				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
						$objPHPExcel->getActiveSheet()->getHighestColumn() .
						$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="advance_amount_report.xlsx"');
				$objWriter->save('php://output');
			} else {
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_12");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		}
	}

	function doctor_visit_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params 		= 	array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'doctor' => html_escape($this->input->post('doctor')),
			'uhid' => html_escape($this->input->post('uhid')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
		);

		$reportData 	= $this->Report_master_model->count_doctor_visit_report($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'doctor_visit_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'doctor_id' => $params['doctor'] ?  $params['doctor'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function doctor_visit_report($data)
	{
		//$export_type=html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'doctor' => $data['doctor_id'] ? $data['doctor_id'] : null,
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
		);
		if ($export_type == 'EXCEL') {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$this->load->library('excel');
			$empAllData = $this->Report_master_model->get_doctor_visit_report($params);
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			if (!empty($empAllData)) {
				$objPHPExcel->getActiveSheet()->setTitle("DOCTOR VISIT REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'ROOM NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BED NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PULSE');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'SPO2');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'TEMPERATURE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'R.R');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'ABDOMINAL GIRTH');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'PAIN SCORING');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'MOTION HISTORY');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'INTAKE');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'OUTPUT');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'BP');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'SUGAR');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'REMARK');
				$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'CREATED AT');
				$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'NEW BRANCH NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'BRANCH CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'BRANCH STATE');
				// set Row
				$rowCount = 2;
				foreach ($empAllData as $element) {
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['DotrorName']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['room_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bed_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['pulse']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['spo2']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['temperature']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['r_r']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['abdominal_girth']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['pain_scoring']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['motion_history']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['intake']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['output']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['bp']);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['sugar']);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['remark']);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['BranchName']);
					$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['created_at']);
					$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['new_branch_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['branch_code']);
					$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['branch_state']);
					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'doctor_visit_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}


	function clinic_patient_detail_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$POST 			= 	$this->input->post();

		$params = array(
			'type' => html_escape($this->input->post('order_type')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Report_master_model->count_clinic_patient_data($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'clinic_patient_detail_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function clinic_patient_detail_export($data)
	{
		$POST = $this->input->post();
		$params = [
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'type' => $data['patient_type'] ? $data['patient_type'] : null,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		];
		$empAllData = $this->Report_master_model->get_clinic_patient_data($params);
		$headings = [
				'OPD ID', 'PATIENT NAME', 'FATHER/HUSBAND NAME',
				'UHID', 'BRANCH', 'PATIENT TYPE', 'IPD ID',
				'GENDER', 'AGE', 'MEDICINE', 'SERVICE TAKEN',
				'PANEL', 'DOCTOR', 'Dr. Emp Code', 'DIAGNOSIS', 'Visit Status',
				'AMOUNT', 'DATE', 'ADDRESS', 'CITY', 'STATE',
				'PINCODE', 'CONTACT NUMBER', 'LEAD SOURCE',
				'SUB LEAD SOURCE', 'REFERRAL NAME', 'PRE BOOKING',
				'NEW BRANCH NAME', 'BRANCH CODE', 'BRANCH STATE'
			];
		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0755, true);
		}

		$filename = 'patient_visit_report_' . time() . '.csv'; // csv extension
		$fullPath = $savePath . $filename;

		$output = fopen($fullPath, 'w');
		if ($output === false) {
			return [
				'status' => false,
				'message' => 'Unable to open file for writing.'
			];
		}

		fputcsv($output, $headings);
		foreach ($empAllData as $excelData) {
			$diagnosis = '';
			if (!empty($excelData['diagnosis_name'])) {
				$diagnosis = html_entity_decode(trim($excelData['diagnosis_name']), ENT_QUOTES, 'UTF-8');
				$diagnosis = preg_replace('/\p{C}+/u', '', $diagnosis);
			}
			if (($data['user_id'] == 2172) || ($data['user_id'] == 1225)) {
				$contactNumber = $excelData['contact_number'];
			} else {
				$contactNumber = '----------';
			}
			fputcsv(
				$output,
				[
					$excelData['opdId'],
					$excelData['patient'],
					$excelData['parent_name'],
					$excelData['uhid'],
					$excelData['branch_name'],
					($typeCheck = ($excelData['type']) ? $excelData['type'] : 'opd'),
					$excelData['ipdId'],
					$excelData['gender'],
					$excelData['age'],
					($excelData['order_price'] > 0 ? 'Yes' : 'No'),
					($excelData['servicesOrderPrice'] > 0 ? 'Yes' : 'No'),
					$excelData['reg_patient_panel'],
					($typeCheck == 'opd') ? $excelData['opdDoc'] : $excelData['ipdDoc'],
					($typeCheck == 'opd') ? $excelData['opdDocEmpID'] : $excelData['ipdDocEmpId'],
					$diagnosis,
					$excelData['ipdUhidCount'] > 1 || $excelData['ipdUhidCount'] > 1 ? 'OLD' : 'NEW',
					$excelData['servicesOrderPrice'] + $excelData['order_price'],
					$excelData['created_at'],
					$excelData['address'],
					$excelData['city'],
					$excelData['state'],
					$excelData['pin_code'],
					$contactNumber,
					$excelData['source'],
					$excelData['source_selected'],
					$excelData['referral_name'],
					$excelData['pre_booking'],
					$excelData['new_branch_name'],
					$excelData['branch_code'],
					$excelData['branch_state'],
				]
			);
		}

		fclose($output);
		return [
			'status' => true,
			'message' => 'Report generated successfully.',
			'filename' => $filename,
			'filepath' => $fullPath
		];
	}

	function FranchiseSalesOrderReport_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');


		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Report_master_model->franchiseSalesOrderReportExport_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'franchises_sales_order_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function FranchiseSalesOrderReportExport($data)
	{

		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'contact_no' => $data['phone_number'] ? $data['phone_number'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$this->load->library('excel');
		$empInfo = $this->Report_master_model->franchiseSalesOrderReportExport($params);

		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle(" FRANCHISES SALES ORDER REPORT ");
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
		$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ORDER DATE');
		$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT UHID');
		$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT NAME');
		$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PRODUCT NAME');
		$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PRODUCT CODE');
		$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'HSN CODE');
		$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'QUANTITY');
		$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'ADDRESS');
		$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'STATE');
		$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'DISTRICT');
		$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TEHSIL');
		$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'AREA');
		$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'PIN CODE');
		$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'PRICE');
		$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'DISCOUNT');
		$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'GST RATE');
		$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'FINAL PRICE');
		$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'CLINIC NAME');
		$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'DOCTOR NAME');
		$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'PAYMENT METHOD');
		$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'GOODS/SERVICE');
		$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'WALLET ORDER');
		$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'KS ORDER ID');
		$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'ORDER TYPE');
		$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'OPD DOCTOR');
		$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'FRANCHISE');
		$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'PAYMENT REMARK');
		$objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'PAYMENTS');
		$objPHPExcel->getActiveSheet()->getStyle('A1:AB1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
		$styleArray = array(
			'font' => array('bold' => true, 'color' => array('rgb' => '000000')),
			'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,)
		);
		$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
		$objPHPExcel->getActiveSheet()->getStyle('A1:Y1')->applyFromArray($styleArray);
		$rowCount = 2;
		foreach ($empInfo as $element) {
			if ($element['status'] != 'returned') {
				if ($element['payment_method']) {
					$payment_method = $element['payment_method'];
				} else {
					$payment_method =  "N/A";
				}
				if ($element['doctor_name']) {
					$doctorname = $element['doctor_name'];
				} else {
					$doctorname = $element['doctorName'];
				}
				if (!empty($element['resale_id'])) {
					$orderNumber = $element['id'] . " (999)";
				} else {
					$orderNumber = $element['id'];
				}

				if ($element['sell_type'] == 'product') {
					$sellTyep = 'P';
				} elseif ($element['sell_type'] == 'service') {
					if ($element['service_category'] == 'CONSULTANCY' || $element['service_category'] == '' || $element['service_sub_category'] == 'Consultancy') {
						$sellTyep = 'C';
					} else {
						$sellTyep = 'S';
					}
				} else {
					$sellTyep = '';
				}
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $orderNumber);
				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['order_date']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_uhid']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['customer_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['medicine_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['prodcode']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['hsn_code']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['quantity']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['address']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['state']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['district']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['tehsil']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['area']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['pin_code']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['price']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['discount']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['gst_rate']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['final_price']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['branch_user']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $doctorname);
				$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['payment_method']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $sellTyep);
				$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['order_wallet_invoice_id'] ? 'yes' : '');
				$objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['response_id']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['order_type']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
				if ($element['patient_type_invoice'] == 'non-opd') {
					$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['opd_doctor']);
				} else {
					$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $doctorname);
				}
				$objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['franchise_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['payment_remark']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(15);

				$ul = "";
				if ($element['payment']) {
					$ul  .= "<ul>";
					$jsonDecode = json_decode($element['payment']);
					if ($jsonDecode) {
						foreach ($jsonDecode as $key => $value) {
							foreach ($value as $childKey => $childValue) {
								$ul .= "<li> {$key} : ";
								if ($childValue) {
									$ul .= $childValue;
								} else {
									$ul .= "N/A";
								}
								$ul .= "</li>";
							}
						}
					}
					$ul .= "</ul>";
				}

				$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, strip_tags($ul));
				$objPHPExcel->getActiveSheet()->getStyle('AC' . $rowCount)->getAlignment()->setWrapText(true); // Enable text wrapping
				$objPHPExcel->getActiveSheet()->getColumnDimension('AC')->setAutoSize(true);
				$rowCount++;
			}
		}
		$objPHPExcel->getActiveSheet()->getStyle(
			'A1:' .
				$objPHPExcel->getActiveSheet()->getHighestColumn() .
				$objPHPExcel->getActiveSheet()->getHighestRow()
		)->applyFromArray($borderStyleArray);
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$savePath  = FCPATH . 'public/uploads/report_queue/';
		$filename  = 'franchise_sales_order_report_' . time() . '.xlsx';

		try {
			$objWriter->save($savePath . $filename); // Save Excel file
			$response['status'] = true;
			$response['message'] = 'Report generated successfully.';
			$response['filename'] = $filename;
		} catch (Exception $e) {
			$response['status'] = false;
			$response['message'] = 'Error: ' . $e->getMessage();
		}

		return $response;
	}

	function patient_advance_amount_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'uhid' => html_escape($this->input->post('patient_uhid')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Report_master_model->get_patient_advance_amount_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  	=> 'patient_advance_amount_report',
				'user_id'  		=> $userID,
				'role_id'  		=> $userGroupID,
				'branch_id'    	=> $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    		=> $params['uhid'] ?  $params['uhid'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_advance_amount_report($data)
	{
		$params = [
			'branch_id'		=>	$data['branch_id'] ? $data['branch_id'] : 0,
			'patient_uhid'	=>	$data['uhid'] ? $data['uhid'] : null,
		];
		$empAllData = $this->Report_master_model->get_patient_advance_amount_report($params);

		if ($empAllData) {
			$this->load->library('excel');
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			if (!empty($empAllData)) {
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT ADVANCE AMOUNT REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'GENDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PACKAGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DAYS');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'TOTAL AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DEPOSIT');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DEPOSIT');
				// set Row
				$rowCount = 2;
				$today = date('Y-m-d');
				$patientID = 0;
				foreach ($empAllData as $element) {
					$startDate = $element['start_date'];
					$endDate = $element['end_date'];
					if ($endDate <= $today) {
						$countDays = strtotime($endDate) - strtotime($startDate);
						$countTotalDays = abs(round($countDays / 86400) + 1);
						$totalPrice = $countTotalDays * $element['package_price'];
					} else {
						$countDays = strtotime($today) - strtotime($startDate);
						$countTotalDays = abs(round($countDays / 86400) + 1);
						$totalPrice = $countTotalDays * $element['package_price'];
					}
					if ($patientID != $element['id']) {
						$DepositAmount = $this->Report_master_model->get_patient_deposit_amount($element['id'], $element['uhid']);
					} else {
						$DepositAmount = 0;
					}
					$pendingAmount = $DepositAmount - $totalPrice;
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['package_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['package_price']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $countTotalDays);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $totalPrice);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $DepositAmount);
					if ($pendingAmount > 0) {
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $pendingAmount);
					} else {
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $pendingAmount)->getStyle('I' . $rowCount)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('F28A8C');
					}
					$rowCount++;
					$patientID = $element['id'];
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				$savePath  = FCPATH . 'public/uploads/report_queue/';
				$filename  = 'patient_advance_amount_report_' . time() . '.xlsx';

				try {
					$objWriter->save($savePath . $filename); // Save Excel file
					$response['status'] = true;
					$response['message'] = 'Report generated successfully.';
					$response['filename'] = $filename;
				} catch (Exception $e) {
					$response['status'] = false;
					$response['message'] = 'Error: ' . $e->getMessage();
				}

				return $response;
			}
		}
	}

	function retail_sales_order_report_export_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
		);

		$totalPatient = $this->Report_master_model->get_retail_sales_order_report_export_new_count($params);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'retail_sales_order_report',
				'user_id'  	   => $userID,
				'role_id'  	   => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'phone_number' => $params['contact_no'] ?  $params['contact_no'] : null,
				'uhid' 		   => $params['uhid'],
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'],
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function retail_sales_order_report_export_new($data)
	{
		$params = array(
			'branch_id'   => isset($data['branch_id']) ? $data['branch_id'] : 0,
			'uhid'        => isset($data['uhid']) ? html_escape($data['uhid']) : null,
			'contact_no'  => isset($data['phone_number']) ? html_escape($data['phone_number']) : null,
			'report_date' => isset($data['report_date']) ? html_escape($data['report_date']) : null,
			'start_date'  => isset($data['from_date']) ? html_escape($data['from_date']) : null,
			'end_date'    => isset($data['to_date']) ? html_escape($data['to_date']) : null
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '5120M');

		$empInfo = $this->Report_master_model->get_retail_sales_order_report_export_new($params);

		if (!empty($empInfo)) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = 'retail_sales_order_report_' . time() . '.csv'; // csv extension
			$fullPath = $savePath . $filename;

			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}

			$headings = [
				'ORDER NUMBER','ORDER DATE','PATIENT UHID',
				'PATIENT NAME','PRODUCT NAME','PRODUCT CODE',
				'HSN CODE','QUANTITY','PRICE','DISCOUNT',
				'Swadeshi Health Points','GST RATE','FINAL PRICE',
				'CLINIC NAME','DOCTOR NAME','GOODS / SERVICE',
				'PAYMENT MODE','PAYMENT METHOD_1', 'PAYMENT METHOD_2',
				'PAYMENT METHOD_3', 'TRANSACTION ID',
				'RAZORPAY RR_NUMBER','RAZORPAY PAYMENT_MODE','SPLIT AMOUNT',
				'RAZORPAY', 'PAYU', 'CASH', 'OTHER',
				'PAYMENT DATE','WH ORDER ID','INVOICE ID',
				'DISCOUNT TYPE','DISCOUNT BY',
				'NEW BRANCH NAME', 'BRANCH CODE', 'BRANCH STATE'
			];

			fputcsv($output, $headings);

			$chunk = array_chunk($empInfo, 5000);
			foreach ($chunk as $ch) {
				foreach ($ch as $element) {

					// payment parse
					$parsePayment = parsePayment($element['payment'], $element['payment_mode'], $element['payment_method'], $element['transactionid'], ($element['recieved_amount'] ?? ''));
					// payment parse
					$payment_methods = explode(',', $parsePayment['method']);

					$orderNumber = !empty($element['resale_id']) ? $element['id'] . " (999)" : $element['id'];

					if ($element['sell_type'] == 'product') {
						$sellType = 'P';
					} elseif ($element['sell_type'] == 'service' && (($element['service_category'] == 'CONSULTANCY' && $element['price'] <= 500) || $element['service_category'] == '')) {
						$sellType = 'C';
					} else {
						$sellType = 'S';
					}

					$discountBy = 'N/A';
					if ($element['price'] > $element['final_price'] && !$element['discount']) {
						$discountBy = 'Cash Discount';
					} else if ($element['discount'] > 0) {
						$discountBy = 'Product Discount';
					}
					if ($element['doctor_name']) {
						$doctorname = $element['doctor_name'];
					} else {
						$doctorname = $element['doctorName'];
					}
					$invoiceID = $element['company_initials'] . '/' . $element['year'] . '/' . $element['month'] . '/' . $element['serial_no'];

					$arogyaPoints = $discount = 0;
					if ($element['arogya_points'] > 0) {
						$arogyaPoints = $element['discount'];
					} else {
						$arogyaPoints = 0;
						$discount     = $element['discount'];
					}

					$rowData = [
						$orderNumber,
						$element['order_date'],
						$element['patient_uhid'],
						$element['customer_name'],
						$element['medicine_name'],
						$element['prodcode'],
						$element['hsn_code'],
						$element['quantity'],
						$element['price'],
						$discount,
						$arogyaPoints,
						$element['gst_rate'],
						$element['final_price'],
						$element['branch_user'],
						$doctorname,
						$sellType,
						$parsePayment['mode'],
						$payment_methods[0], // method 1
						$payment_methods[1], // method 2
						$payment_methods[2], // method 3
						$parsePayment['txn'],
						$parsePayment['rrn'],
						$parsePayment['rzp_mode'],
						$parsePayment['amount'],
						$parsePayment['rzp_amount'],
						$parsePayment['payu_amount'],
						$parsePayment['offline_cash'],
						$parsePayment['other_cash'],
						$element['payment_date'],
						$element['response_id'],
						$invoiceID,
						$element['discount_remark'],
						$discountBy,
						$element['new_branch_name'],
						$element['branch_code'],
						$element['branch_state'],
					];

					fputcsv($output, $rowData);
				}
			}

			fclose($output);

			return [
				'status' => true,
				'message' => 'Retail Sales Order Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		} else {
			return [
				'status' => false,
				'message' => 'No data found for the given parameters.'
			];
		}
	}

	function retail_sales_order_report_export_new_030625($data)
	{

		$params = array(
			'branch_id'   => isset($data['branch_id']) ? $data['branch_id'] : 0,
			'uhid'        => isset($data['uhid']) ? html_escape($data['uhid']) : null,
			'contact_no'  => isset($data['phone_number']) ? html_escape($data['phone_number']) : null,
			'report_date' => isset($data['report_date']) ? html_escape($data['report_date']) : null,
			'start_date'  => isset($data['from_date']) ? html_escape($data['from_date']) : null,
			'end_date'    => isset($data['to_date']) ? html_escape($data['to_date']) : null
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$this->load->library('excel');
		$empInfo = $this->Report_master_model->get_retail_sales_order_report_export_new($params);
		if (!empty($empInfo)) {
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			$objPHPExcel->getActiveSheet()->setTitle(" RETAIL SALES ORDER REPORT ");
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ORDER DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT UHID');
			$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PRODUCT NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PRODUCT CODE');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'HSN CODE');
			$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'QUANTITY');
			$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PRICE');
			$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DISCOUNT');
			$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'GST RATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'FINAL PRICE');
			$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'CLINIC NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'GOODS/SERVICE');
			$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'PAYMENT MODE');
			$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'PAYMENT METHOD');
			$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'TRANSACTION ID');
			$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'PAYMENT DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'KS ORDER ID');
			$objPHPExcel->getActiveSheet()->getStyle('A1:S1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
			$styleArray = array(
				'font' => array(
					'bold' => true,
					'color' => array('rgb' => '000000')
				),
				'alignment' => array(
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				)

			);
			$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'),),),);
			/* style apply for bold heading and center */
			$objPHPExcel->getActiveSheet()->getStyle('A1:N1')->applyFromArray($styleArray);
			// set Row
			$rowCount = 2;
			$chunk = array_chunk($empInfo, 5000);
			foreach ($chunk as $ch) {
				foreach ($ch as $element) {
					if (!empty($element['resale_id'])) {
						$orderNumber = $element['id'] . " (999)";
					} else {
						$orderNumber = $element['id'];
					}

					$sellType = ($element['sell_type'] == 'product') ? 'P' : (($element['sell_type'] == 'service' &&
						(($element['service_category'] == 'CONSULTANCY' && $element['price'] <= 500) ||
							$element['service_category'] == '')) ? 'C' : 'S');
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $orderNumber);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['order_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_uhid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['customer_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['medicine_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['prodcode']);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['hsn_code']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['quantity']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['price']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['discount']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['gst_rate']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['final_price']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_user']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $sellType);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['payment_mode']);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['payment_method']);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['transactionid']);
					$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['payment_date']);
					$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['response_id']);
					$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, strip_tags($ul));
					$objPHPExcel->getActiveSheet()->getStyle('AC' . $rowCount)->getAlignment()->setWrapText(true); // Enable text wrapping
					$objPHPExcel->getActiveSheet()->getColumnDimension('AC')->setAutoSize(true);
					$rowCount++;
				}
			}

			$objPHPExcel->getActiveSheet()->getStyle(
				'A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
			)->applyFromArray($borderStyleArray);
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

			$savePath  = FCPATH . 'public/uploads/report_queue/';
			$filename  = 'retail_sales_order_report_' . time() . '.xlsx';

			try {
				$objWriter->save($savePath . $filename); // Save Excel file
				$response['status'] = true;
				$response['message'] = 'Retail Sales Order Report generated successfully.';
				$response['filename'] = $filename;
			} catch (Exception $e) {
				$response['status'] = false;
				$response['message'] = 'Error: ' . $e->getMessage();
			}

			return $response;
		}
	}

	function all_in_one_patient_detail_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->get_patient_allinone_detail_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'all_in_one_patient_detail_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['report_date'] ? $params['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}


	function all_in_one_patient_detail_report($data)
	{
		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'report_date' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'user_id'  => $data['user_id'] ? $data['user_id'] : null,
		);
		$UserID = $params['user_id'];
		// load excel library
		$this->load->library('excel');
		$empAllData = $this->Report_master_model->get_patient_allinone_detail_report($params);

		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		// set Header
		if (!empty($empAllData)) {
			$objPHPExcel->getActiveSheet()->setTitle("PATIENT DETAIL REPORT");
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
			$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH');
			$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GENDER');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'AGE');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'CONTACT NUMBER');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'PATIENT PANEL');
			$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'OPD');
			$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'OPD DOCTOR');
			$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'IPD/Day CARE');
			$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'IPD/DC DOCTOR');
			$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'DIAGNOSIS');
			$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'PATIENT TYPE');
			$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'ORDER PRICE');
			$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'ADDRESS');
			$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'NEW BRANCH NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'BRANCH CODE');
			$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'BRANCH STATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'LEAD SOURCE');
			// set Row
			$rowCount = 2;
			foreach ($empAllData as $element) {
				$countData = $this->Report_master_model->get_oldnew_patient($element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
				if ($UserID == 275 || $UserID == 695) {
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['contact_number']);
				} else {
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, '---------');
				}
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['patient_panel']);
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['opd_id'] > 0 ? 'Yes' : 'No');
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['opd_doctor']);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, ($element['patient_type'] === 'ipd') ? 'IPD' : (($element['patient_type'] === 'day_care') ? 'Day Care' : ''));
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['ipd_doctor']);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['diagnosis_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $countData > 1 ? 'OLD' : 'NEW');
				$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['order_price'] + $element['ipd_order_price']);
				$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
				$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['regAddress']??'' );
				$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['new_branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['branch_code']);
				$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['branch_state']);
				$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['source']);
				$rowCount++;
			}
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			$savePath  = FCPATH . 'public/uploads/report_queue/';
			$filename  = 'patient_allinone_report_' . time() . '.xlsx';

			try {
				$objWriter->save($savePath . $filename); // Save Excel file
				$response['status'] = true;
				$response['message'] = 'Report generated successfully.';
				$response['filename'] = $filename;
			} catch (Exception $e) {
				$response['status'] = false;
				$response['message'] = 'Error: ' . $e->getMessage();
			}

			return $response;
		}
	}

	function patientDischargeReport_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->patientDischargeReport_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_discharge_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'phone_number'    => $params['contact_no'] ?  $params['contact_no'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patientDischargeReport($attr)
	{
		$params = array(
			'uhid' => $attr['uhid'] ? $attr['uhid'] : null,
			'branch_id' => $attr['branch_id'] ? $attr['branch_id'] : 0,
			'contact_no' => $attr['phone_number'] ? $attr['phone_number'] : null,
			'date_range' => $attr['report_date'] ? $attr['report_date'] : null,
			'start_date' => $attr['from_date'] ? $attr['from_date'] : null,
			'end_date' => $attr['to_date'] ? $attr['to_date'] : null
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$data = $this->Report_master_model->patientDischargeReport($params);
		$result = [];
		foreach ($data as $key => $value) {
			$result[$key] = $value;
			$result[$key]['discharge_date'] = !empty($value['discharge_date'])
				? date('Y-m-d', strtotime($value['discharge_date']))
				: (!empty($value['dischargeCreated'])
					? date('Y-m-d', strtotime($value['dischargeCreated']))
					: '-----');
		}



		$excelColumnName = ['Patient Name', 'UHID',  'Admission Date', 'Discharge Date', 'Type', 'Branch', 'Doctor Name', 'Doctor ID', 'REFERRAL OPD DOC', 'OPD DOC ID', 'Patient Type', 'Discharge Remarks', 'New Branch Name', 'Branch Code', 'Branch State'];

		$dataKeyName = ['patientName', 'uhid',  'admissionDate', 'discharge_date', 'type', 'branchName', 'doctorName', 'doctorId', 'opdDocName', 'opdDocId', 'patientType', 'remark', 'new_branch_name', 'branch_code', 'branch_state'];

		if (in_array($attr['user_id'], [509, 695, 1049])) {
			array_splice($excelColumnName, array_search('Discharge Date', $excelColumnName), 0, 'Contact No.');
			array_splice($dataKeyName, array_search('discharge_date', $dataKeyName), 0, 'phoneNumber');
		}

		$report = downloadReportExcel([
			'name' => 'Patient Discharge List',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Patient_Discharge_List',
			'excelData' => $result
		]);
		return $report;
	}
	function patientTodayDischargeReport_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('start_date'))
		);

		$reportData 	= $this->Report_master_model->patientTodayDischargeReport_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'patient_discharge_report_(By_date)',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patientTodayDischargeReport($attr)
	{
		$params = array(
			'branch_id' => $attr['branch_id'] ? $attr['branch_id'] : 0,
			'date_range' => $attr['report_date'] ? $attr['report_date'] : null,
			'start_date' => $attr['from_date'] ? $attr['from_date'] : null,
			'end_date' => $attr['to_date'] ? $attr['to_date'] : null
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$data = $this->Report_master_model->patientTodayDischargeReport($params);


		$excelColumnName = ['UHID', 'Patient Name', 'IPD Admission Date', 'Package Start Date', 'Package End Date', 'Discharge Date', 'Patient Type', 'Branch', 'New Branch Name', 'Branch Code', 'Branch State'];

		$dataKeyName = ['uhid', 'patientName', 'admissionDate', 'packageStart', 'packageEnd', 'discharge_date', 'type', 'branchName', 'new_branch_name', 'branch_code', 'branch_state'];
		$excelData = [];
		foreach ($data as $key => $value) {
			$excelData[$key]['patientName'] = $value['patientName']   ?? '';
			$excelData[$key]['uhid'] = $value['uhid']   ?? '';
			//$excelData[$key]['phoneNumber'] = $value['phoneNumber']   ?? '';
			$excelData[$key]['admissionDate'] = $value['admissionDate']   ?? '';
			$excelData[$key]['packageStart'] = $value['packageStart']   ?? '';
			$excelData[$key]['packageEnd'] = $value['packageEnd']   ?? '';
			$excelData[$key]['discharge_date'] = $value['discharge_date']   ?? '';
			$excelData[$key]['type'] = $value['type']   ?? '';
			$excelData[$key]['branchName'] = $value['branchName']   ?? '';
			$excelData[$key]['new_branch_name'] = $value['new_branch_name']   ?? '';
			$excelData[$key]['branch_code'] = $value['branch_code']   ?? '';
			$excelData[$key]['branch_state'] = $value['branch_state']   ?? '';
		}

		$report = downloadReportExcel([
			'name' => 'Patient Discharge Summary',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Patient_Discharge_Summary',
			'excelData' => $excelData
		]);



		return $report;
	}
	/** Get occupied bed date wise report
	 *@param $id - primary key to get record
	 *
	 */

	function bed_occupied_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->bed_occupied_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'bed_occupied_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}


	function past_bed_occupied_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$reportData 	= $this->Report_master_model->bed_occupied_report_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'past_bed_occupied_report_queue',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function bed_occupied_report_export($data)
	{
		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$empInfo = $this->Report_master_model->bed_occupied_report_export($params);
		if (!empty($empInfo)) {
			$dateRange = $params['start_date'] . " to " . $params['end_date'];
			$fileName = 'bed-report-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');

			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			$objPHPExcel->getActiveSheet()->setTitle(" OCCUPIED BED STATUS REPORT ");
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'BRANCH');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT');
			$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'UHID');
			$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'ROOM');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'BED');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DOCTOR');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'START DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DISCHRGED/END DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'STATUS');
			$objPHPExcel->getActiveSheet()->SetCellValue('J1', "TOTAL DAYS($dateRange)");
			$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'NEW BRANCH NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH CODE');
			$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'BRANCH STATE');


			// set Row
			$rowCount = 2;
			foreach ($empInfo as $element) {
				if (isset($element['discharge_date']) && strtotime($element['discharge_date']) > strtotime($element['created_at'])) {
					$dischargeDate = date("Y-m-d", strtotime($element['discharge_date']));
				} else {
					$dischargeDate = $params['end_date'];
				}
				if (isset($element['discharge']) && !empty($element['discharge'])) {
					$discharge = 'Discharge';
				} else {
					$discharge = $element['patient_status'];
				}

				if (strtotime($element['created_at']) < strtotime($params['start_date'])) {
					$timestamp1 = strtotime($params['start_date']);
				} else {
					$timestamp1 = strtotime(date("Y-m-d", strtotime($element['created_at'])));
				}
				if (strtotime($dischargeDate) > strtotime($params['end_date'])) {
					$timestamp2 = strtotime($params['end_date']);
				} else {
					$timestamp2 = strtotime($dischargeDate);
				}

				//$timestamp1 = strtotime(date("Y-m-d",strtotime($element['created_at'])));
				//$timestamp2 = strtotime($dischargeDate);
				$diff_in_seconds = $timestamp2 - $timestamp1;
				$totalDays = $diff_in_seconds / (60 * 60 * 24) + 1;


				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['room_type']);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['bed_number']);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['ipd_doctor']);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, date("Y-m-d", strtotime($element['created_at'])));
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $dischargeDate);
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $discharge);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $totalDays);
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['new_branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_code']);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_state']);
				$rowCount++;
			}
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			$savePath  = FCPATH . 'public/uploads/report_queue/';
			$filename  = 'bed_status_report_' . time() . '.xlsx';

			try {
				$objWriter->save($savePath . $filename); // Save Excel file
				$response['status'] = true;
				$response['message'] = 'Report generated successfully.';
				$response['filename'] = $filename;
			} catch (Exception $e) {
				$response['status'] = false;
				$response['message'] = 'Error: ' . $e->getMessage();
			}

			return $response;
		}
	}

	/** Get occupied past bed date wise report
	 *@param $id - primary key to get record
	 *
	 */
	function past_bed_occupied_report_export($data)
	{
		$params = array(
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$empInfo = $this->Report_master_model->bed_occupied_report_export($params);
		if (!empty($empInfo)) {
			$dateRange = $params['start_date'] . " to " . $params['end_date'];
			$fileName = 'bed-report-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');

			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			// set Header
			$objPHPExcel->getActiveSheet()->setTitle(" OCCUPIED BED STATUS REPORT ");
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'BRANCH');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT');
			$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'UHID');
			$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'ROOM');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'BED');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DOCTOR');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'START DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DISCHRGED/END DATE');
			$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'STATUS');
			$objPHPExcel->getActiveSheet()->SetCellValue('J1', "TOTAL DAYS($dateRange)");
			$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'NEW BRANCH NAME');
			$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH CODE');
			$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'BRANCH STATE');


			// set Row
			$rowCount = 2;
			foreach ($empInfo as $element) {
				if (isset($element['discharge_date']) && strtotime($element['discharge_date']) > strtotime($element['created_at'])) {
					$dischargeDate = date("Y-m-d", strtotime($element['discharge_date']));
				} else {
					$dischargeDate = $params['end_date'];
				}
				if (isset($element['discharge']) && !empty($element['discharge'])) {
					$discharge = 'Discharge';
				} else {
					$discharge = $element['patient_status'];
				}


				$timestamp1 = strtotime(date("Y-m-d", strtotime($element['created_at'])));
				$timestamp2 = strtotime($dischargeDate);
				$diff_in_seconds = $timestamp2 - $timestamp1;
				$totalDays = $diff_in_seconds / (60 * 60 * 24) + 1;


				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['room_type']);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['bed_number']);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['ipd_doctor']);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, date("Y-m-d", strtotime($element['created_at'])));
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $dischargeDate);
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $discharge);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $totalDays);
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['new_branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_code']);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_state']);
				$rowCount++;
			}
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

			$savePath  = FCPATH . 'public/uploads/report_queue/';
			$filename  = 'past_bed_status_report_' . time() . '.xlsx';

			try {
				$objWriter->save($savePath . $filename); // Save Excel file
				$response['status'] = true;
				$response['message'] = 'Report generated successfully.';
				$response['filename'] = $filename;
			} catch (Exception $e) {
				$response['status'] = false;
				$response['message'] = 'Error: ' . $e->getMessage();
			}

			return $response;
		}
	}

	public function checkreportQueue($params)
	{
		$reportQueue = $this->Report_master_model->checkreportQueue($params);
		if ($reportQueue['is_download'] == 0) {
			return true;
		} else {
			return false;
		}
	}

	function patient_wallet_report_queue()
	{
		$POST = $this->input->post();
		$name = 'Shuddhi_Sankalp_Report';
		if (isset($POST['reportName']) && !empty($POST['reportName'])) {
			if (in_array('advance', $POST['reportName'])) {
				$name = 'Jeena_Sikho_Wallet';
			}
		}


		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');


		$reportData 	= $this->Wallet_model->countPatientPackageReport($POST);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'shuddhi_sankalp_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'uhid'    => $POST['uhid'] ?  $POST['uhid'] : null,
				'patient_type' => $POST['patient_wallet_type'] ?  $POST['patient_wallet_type'] : null,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
				'report_value'  => $POST['reportName'] ? $POST['reportName'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_wallet_report_export($data)
	{
		if (@in_array('advance', $data['report_value'])) {
			$name = 'Jeena_Sikho_Wallet';
		}

		$params = [
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'patient_wallet_type' => $data['patient_type'] ? $data['patient_type'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'user_id'  => $data['user_id'] ? $data['user_id'] : null,
		];
		$result = $this->Wallet_model->getPatientPackageReport($params);
		if (!empty($result)) {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');
			$savePath = FCPATH . 'public/uploads/report_queue/';

			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = 'Shuddhi_Sankalp_Report' . time() . '.csv'; // csv extension
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}

			$headings = [
				'Patient Name',
				'Patient UHID',
				'Patient Type',
				'Branch',
				'Branch User',
				'Doctor',
				'Doctor Id',
				'Package Type',
				'Total Amount',
				'Paid Amount',
				// 'Wallet Amount', 
				'Remaining Amount',
				'Pending',
				'Discount %',
				'Payment Method',
				'Join Date',
				'Expire',
				'Status',
				'Total Revist',
				'Order Date',
				'Order Id',
				'Ks.Id',
				'Is Refund',
				'Refund Status',
				'Refund Reason',
				'Refund Amount',
				'Remarks',
				'Staff Name & Code',
				'New Branch Name',
				'Branch Code',
				'Branch State',
			];

			$contactAccess = [88, 275, 695];
			if (in_array(_allSession()['id'], $contactAccess)) {
				array_splice($headings, array_search('Branch', $headings), 0, 'Contact No.');
			}

			fputcsv($output, $headings);

			$excelData = [];

			foreach ($result as $key => $value) {

				$excelData[$key] = [
					'patient_name' => $value->patient_name,
					'patient_id' => $value->patient_id,
					'patient_type' => $value->pType,
					'branch_name' => $value->bName,
					'branch_user' => $value->branch_user,
					'doctor_name' => $value->dName,
					'doctor_id' => $value->emp_id,
					'package_type' => $value->type,
					'totalamount' => ($value->totalamount > 0) ? number_format($value->totalamount, 2, '.', '') : number_format($value->depositAmount / (1 - $value->discount / 100), 2, '.', ''),
					'paid_amount' => ($value->amount) ? $value->amount : $value->depositAmount,
					// 'wallet_amount' => $actualAmount,  
					'actual_amount' => $value->pwrm,
					'pending' => $value->pending,
					'discount' => $value->discount . "%",
					'payment_method' => $value->payment_method,
					'join_date' => date('d M Y H:i A', strtotime($value->pwcreated_at)),
					'expire' => date('d M Y', strtotime($value->expire)),
					'status' => ($value->status) ? 'Active' : 'Inactive',
					'total_revisit' => $value->isReVisit,
					'orderDate' => ($value->orderDate) ? date('d M Y', strtotime($value->orderDate)) : 'empty',
					'orderId' => $value->orderId,
					'ksId' => $value->ksId,
					'is_refund' => $value->is_refund,
					'refund_status' => $value->refundStatus,
					'refund_reason' => ($value->reason) ? $value->reason : '',
					'refund_amount' => $value->refund_amount,
					'remark' => ($value->pwremark) ? $value->pwremark : 'N/A',
					'staff_name' => "{$value->staff_name} ({$value->staff_code})",
					'new_branch_name' => $value->new_branch_name,
					'branch_code' => $value->branch_code,
					'branch_state' => $value->branch_state,
				];

				$contactAccess = [88, 275, 695];
				if (in_array(_allSession()['id'], $contactAccess)) {
					$contactNumber = ($value->contact_number) ? $value->contact_number : 'N/A';
					$excelData[$key] = array_merge(array_slice($excelData[$key], 0, 2), ['contact_number' => $contactNumber], array_slice($excelData[$key], 2));
				}

				$rowData = array_values($excelData[$key]);
				fputcsv($output, $rowData);
			}

			fclose($output);

			return [
				'status' => true,
				'message' => 'Shudhi Sanklp Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];

			// $dataKeyName = array_keys(reset($excelData));


			// $report = downloadReportExcel([
			// 	'name' => $name,
			// 	'excelColumnName' => $excelColumnName,
			// 	'dataKeyName' => $dataKeyName,
			// 	'fileName' => $name,
			// 	'excelData' => $excelData,
			// 	'colorColumn' => ['status' => ['Active' => 'd4edda', 'Inactive' => 'f8d7da']]
			// ]);

			// return $report;
		}
	}

	function madhumeh_mukt_bharat_report_queue()
	{
		$POST = $this->input->post();

		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');


		$reportData 	= $this->Wallet_model->getPatientMudhumehReportCount($POST);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'madhumeh_mukt_bharat_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'uhid'    => $POST['uhid'] ?  $POST['uhid'] : null,
				'patient_type' => $POST['type'] ?  $POST['type'] : null,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['report_date'] ? $POST['report_date'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function madhumehMuktBharatReport_export($data)
	{
		$params = [
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'type' => $data['patient_type'] ? $data['patient_type'] : null,
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
		];
		$result = $this->Wallet_model->getPatientMudhumehReport($params);
		if (!empty($result)) {



			ini_set('max_execution_time', 0);
			ini_set('memory_limit', '-1');

			$excelColumnName = [
				'Patient Name',
				'Patient UHID',
				'Branch',
				'Branch User',
				'Doctor',
				'Doctor id',
				'Package Type',
				'Total Amount',
				'Amount Paid ',
				'CGM Service',
				// 'Wallet Amount', 
				'Remaining Amount',
				'Pending',
				'Discount %',
				'Payment Method',
				'Join Date',
				'Expire',
				'Status',
				'Total Revist',
				'Order Date',
				'Order Id',
				'Ks.Id',
				'Is Refund',
				'Refund Status',
				'Refund Reason',
				'Refund Amount',
				'New Branch Name',
				'Branch Code',
				'Branch State',
			];

			$contactAccess = [88, 275, 695];
			if (in_array(_allSession()['id'], $contactAccess)) {
				array_splice($excelColumnName, array_search('Branch', $excelColumnName), 0, 'Contact No.');
			}

			$excelData = [];
			foreach ($result as $key => $value) {

				$excelData[] = [
					'patient_name' => $value->patient_name,
					'patient_id' => $value->patient_id,
					'branch_name' => $value->bName,
					'branch_user' => $value->branch_user,
					'doctor_name' => $value->dName,
					'doctor_id' => $value->emp_id,
					'package_type' => $value->type,
					'totalamount' => number_format($value->totalamount, 2),
					'paid_amount' => ($value->amount - $value->pending),
					'cgm_service' => 9000,
					// 'wallet_amount' => $actualAmount,  
					'actual_amount' => $value->pwrm,
					'pending' => $value->pending,
					'discount' => $value->discount . "%",
					'payment_method' => $value->payment_method,
					'join_date' => date('d M Y H:i A', strtotime($value->pwcreated_at)),
					'expire' => date('d M Y', strtotime($value->expire)),
					'status' => ($value->status) ? 'Active' : 'Inactive',
					'total_revisit' => $value->isReVisit,
					'orderDate' => ($value->orderDate) ? date('d M Y', strtotime($value->orderDate)) : 'empty',
					'orderId' => $value->orderId,
					'ksId' => $value->ksId,
					'is_refund' => $value->is_refund,
					'refund_status' => $value->refundStatus,
					'refund_reason' => ($value->reason) ? $value->reason : '',
					'refund_amount' => $value->refund_amount,
					'new_branch_name' => $value->new_branch_name,
					'branch_code' => $value->branch_code,
					'branch_state' => $value->branch_state,
				];

				$contactAccess = [88, 275, 695];
				if (in_array(_allSession()['id'], $contactAccess)) {
					$contactNumber = ($value->contact_number) ? $value->contact_number : 'N/A';
					$excelData[$key] = array_merge(array_slice($excelData[$key], 0, 2), ['contact_number' => $contactNumber], array_slice($excelData[$key], 2));
				}
			}

			$dataKeyName = array_keys(reset($excelData));


			$report = downloadReportExcel([
				'name' => 'Madhumeh Mukt Bharat Report',
				'excelColumnName' => $excelColumnName,
				'dataKeyName' => $dataKeyName,
				'fileName' => 'Madhumeh Mukt Bharat Report',
				'excelData' => $excelData,
				'colorColumn' => ['status' => ['Active' => 'd4edda', 'Inactive' => 'f8d7da']]
			]);

			return $report;
		}
	}

	function doctorsIncentives_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->doctorsIncentives_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  	=> 'doctor_incentives_report',
				'user_id'  		=> $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}


	function doctorsIncentives_export($data)
	{
		//$POST = htmlEscape($_POST);
		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);

		$result = $this->Wallet_model->doctorsIncentives($params);


		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$startDate = date('Y-m-d', strtotime($params['start_date']));
		$endDate = date('Y-m-d', strtotime($params['end_date']));
		if ($params['date_range'] == 'today') {
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		} elseif ($params['date_range'] == 'yesterday') {
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}
		$inlineData = $filter = [];
		foreach ($result as $key => $value) {
			if ($value->pending > 0 || !empty($value->refundId)) {
				continue;
			}

			if (!isset($filter[$value->doctorId][$value->pwpId])) {
				$filter[$value->doctorId][$value->pwpId] = [
					'name' => $value->name,
					'branch' => $value->branchName,
					'employee_id' => $value->emp_id,
					'staff_name' => $value->staff_name,
					'staff_code' => $value->staff_code,
					'package_name' => $value->type,
					'total_package' => 1,
					'complete' => $value->pending > 0 ? 0 : 1,
					'incentives' => $value->pending > 0 ? 0 : $value->incentive,
					'filter' => "{$startDate} To {$endDate}",
					'sanklp_type' => $value->sankalpType,
					'new_branch_name' => $value->new_branch_name,
					'branch_code' => $value->branch_code,
					'branch_state' => $value->branch_state,
				];
			} else {
				$filter[$value->doctorId][$value->pwpId]['total_package']++;
				$filter[$value->doctorId][$value->pwpId]['complete'] += $value->pending <= 0 ? 1 : 0;
				$filter[$value->doctorId][$value->pwpId]['package_name'] = $value->type;
				$filter[$value->doctorId][$value->pwpId]['incentives'] += $value->pending <= 0 ? $value->incentive : 0;
				$filter[$value->doctorId][$value->pwpId]['sanklp_type'] = $value->sankalpType;
			}
		}

		foreach ($filter as &$subArray) {
			ksort($subArray, SORT_NUMERIC);
		}
		unset($subArray);

		$doctorPart = 50;
		$oprationPart = 50;
		foreach ($filter as $key => $value) {
			foreach ($value as $childKey => $childValue) {
				$packageName = str_replace([' '], ['_'], trim($childValue['package_name']));
				if (!isset($inlineData[$key])) {
					$inlineData[$key] = [
						'Branch' => $childValue['branch'],
						'Doctor' => $childValue['name'],
						'Dr_Imp_ID' => $childValue['employee_id'],
						'Dr_Incentives_Payout' => ($childValue['incentives'] * $doctorPart) / 100,
						'Shuddhi_Sankalp_1_(3_Months)' => ($packageName == 'Shuddhi_Sankalp_1_(3_Months)') ? $childValue['total_package'] : 0,
						'Shuddhi_Sankalp_2_(6_Months)' => ($packageName == 'Shuddhi_Sankalp_2_(6_Months)') ? $childValue['total_package'] : 0,
						'Shuddhi_Sankalp_3_(9_Months)' => ($packageName == 'Shuddhi_Sankalp_3_(9_Months)') ? $childValue['total_package'] : 0,
						//'Madhumeh_Mukt_Bharat_Program' => ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['total_package']: 0,
						'Shuddhi_Sankalp_1_(3_Months)_Incentive' => ($packageName == 'Shuddhi_Sankalp_1_(3_Months)') ? $childValue['incentives'] : 0,
						'Shuddhi_Sankalp_2_(6_Months)_Incentive' => ($packageName == 'Shuddhi_Sankalp_2_(6_Months)') ? $childValue['incentives'] : 0,
						'Shuddhi_Sankalp_3_(9_Months)_Incentive' => ($packageName == 'Shuddhi_Sankalp_3_(9_Months)') ? $childValue['incentives'] : 0,
						//'Madhumeh_Mukt_Bharat_Program_Incentive' => ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['incentives']: 0,
						'Total_Incentives_Value' => $childValue['incentives'],
						"Doctors_Part_({$doctorPart}%)" => ($childValue['incentives'] * $doctorPart) / 100,
						"Operations_Part_({$oprationPart}%)" => ($childValue['incentives'] * $oprationPart) / 100,
						'New_Branch_Name' => $childValue['new_branch_name'],
						'Branch_Code' => $childValue['branch_code'],
						'Branch_State' => $childValue['branch_state'],

					];
				} else {

					$inlineData[$key]['Dr_Incentives_Payout'] += ($childValue['incentives'] * $doctorPart) / 100;

					$inlineData[$key]['Shuddhi_Sankalp_1_(3_Months)'] += ($packageName == 'Shuddhi_Sankalp_1_(3_Months)') ? $childValue['total_package'] : 0;
					$inlineData[$key]['Shuddhi_Sankalp_2_(6_Months)'] += ($packageName == 'Shuddhi_Sankalp_2_(6_Months)') ? $childValue['total_package'] : 0;
					$inlineData[$key]['Shuddhi_Sankalp_3_(9_Months)'] += ($packageName == 'Shuddhi_Sankalp_3_(9_Months)') ? $childValue['total_package'] : 0;
					//$inlineData[$key]['Madhumeh_Mukt_Bharat_Program'] += ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['total_package']: 0;

					$inlineData[$key]['Shuddhi_Sankalp_1_(3_Months)_Incentive'] += ($packageName == 'Shuddhi_Sankalp_1_(3_Months)') ? $childValue['incentives'] : 0;
					$inlineData[$key]['Shuddhi_Sankalp_2_(6_Months)_Incentive'] += ($packageName == 'Shuddhi_Sankalp_2_(6_Months)') ? $childValue['incentives'] : 0;
					$inlineData[$key]['Shuddhi_Sankalp_3_(9_Months)_Incentive'] += ($packageName == 'Shuddhi_Sankalp_3_(9_Months)') ? $childValue['incentives'] : 0;
					// $inlineData[$key]['Madhumeh_Mukt_Bharat_Program_Incentive'] += ($packageName == 'Madhumeh_Mukt_Bharat_Program' )? $childValue['incentives']: 0;
					$inlineData[$key]['Total_Incentives_Value'] += $childValue['incentives'];
					$inlineData[$key]["Doctors_Part_({$doctorPart}%)"] += ($childValue['incentives'] * $doctorPart) / 100;
					$inlineData[$key]["Operations_Part_($oprationPart%)"] += ($childValue['incentives'] * $oprationPart) / 100;
				}
			}
		}

		$excelColumnName = array_map(function ($value) {
			return str_replace('_', ' ', $value);
		}, array_keys(end($inlineData)));

		$inlineData = array_values($inlineData);


		$dataKeyName = array_keys(reset($inlineData));
		$report = downloadReportExcel([
			'name' => "Shudhi Sanklp Dr. Incentives",
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Shudhi Sanklp Dr. Incentives',
			'excelData' => $inlineData
		]);

		return $report;
	}

	function package_closing_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->closing_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'package_closing_report',
				'user_id'  	   => $userID,
				'role_id'  	   => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    	   => $params['uhid'] ?  $params['uhid'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function package_closing_report_export($data)
	{
		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);

		$result = $this->Wallet_model->closing($params);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$startDate = date('Y-m-d', strtotime($data['start_date']));
		$endDate = date('Y-m-d', strtotime($data['end_date']));
		if ($data['date_range'] == 'today') {
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		} elseif ($data['date_range'] == 'yesterday') {
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}

		$excelColumnName = ['Patient Name', 'UHID', 'Contact Number', 'Doctor', 'Doctor Id', 'Staff Name', 'Staff Code', 'Package', 'Package Amount', 'Closing Balance', 'Package Start', 'Package End', 'Remark', 'Date'];

		$excelData = [];
		foreach ($result as $key => $value) {
			$excelData[] = [
				'patient_name' => $value->patient,
				'uhid' => $value->patient_id,
				'contact_number' => $value->contact_number,
				'doctor' => $value->dname,
				'doctor_id' => $value->emp_id,
				'staff_name' => $value->staff_name,
				'staff_code' => $value->staff_code,
				'package' => $value->type,
				'amount' => $value->amount,
				'remaning' => $value->remaning_amount,
				'start' => date('Y-m-d', strtotime($value->start_date)),
				'end' => date('Y-m-d', strtotime($value->end_date ? $value->end_date : $value->start_date)),
				'remark' => $value->remark,
				'filter' => "{$startDate} To {$endDate}"

			];
		}

		$dataKeyName = array_keys(reset($excelData));
		$report = downloadReportExcel([
			'name' => "Packages Closed",
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Packages Closed',
			'excelData' => $excelData
		]);
		return $report;
	}




	function ledger_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');

		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'reportName' => html_escape($this->input->post('reportName')),
			'type' => html_escape($this->input->post('type')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->patientLedgerReport_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'shuddhi_sankalp_ledger_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id' => $params['branch_id'] ?  $params['branch_id'] : 0,
				'report_value'    => $params['reportName'] ?  json_encode($params['reportName'], true) : null,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function ledger_report_export($attr){
		$params = array(
			'uhid' => $attr['uhid'] ? $attr['uhid'] : null,
			'type' => $attr['patient_type'] ? $attr['patient_type'] : null,
			'reportName' => $attr['report_value'] ? json_decode($attr['report_value'], true) : null,
			'date_range' => $attr['report_date'] ? $attr['report_date'] : null,
			'start_date' =>  $attr['from_date'] ? $attr['from_date'] : null,
			'end_date' =>  $attr['to_date'] ? $attr['to_date'] : null,
			'branch_id' =>  $attr['branch_id'] ? $attr['branch_id'] : 0,
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$params['reportName'] = ['opd', 'ipd'];
		$data = $this->Wallet_model->patientLedgerReport($params);

		$result = [];
		foreach ($data as $value) {
			$result[$value['patient_id']][$value['pwId']][] = $value;
		}

		$excelData = [];
		foreach ($result as $byWalletId) {
			foreach ($byWalletId as $key => $value) {
				$remainingBalances = array_column($value, 'before_current_order');
				$uniqueRemainingBalances = array_unique($remainingBalances);
				$balance = reset($uniqueRemainingBalances);
				$amounts = array_column($value, 'amount');
				$uniqueAmounts = array_unique($amounts);
				$pendingAmounts = array_column($value, 'pending');
				$uniquePendingAmounts = array_unique($pendingAmounts);
				$amount = reset($uniqueAmounts) - reset($uniquePendingAmounts);
				$balance = ($balance) ? $balance : $amount;

				$sanklpType = array_unique(array_column($value, 'sanklp_type'));

				if (isset($sanklpType[0]) && $sanklpType[0] == 'advance') {
					$uniqueAmounts = array_unique(array_column($value, 'depositAmount'));
					$balance = reset($uniqueAmounts);
				}

				$i = 0;
				foreach ($value as $childValue) {
					// payment parse
					$parsePayment = parsePayment($childValue['payment'], ($childValue['payment_mode'] ?? ''), $childValue['payment_method'], ($childValue['pwTransaction'] ?? ''));
					// payment parse

					$payment_methods = explode(',', $parsePayment['method']);

					$childValue['purchaseBranchName'] = "{$childValue['purchaseBranchName']} ({$childValue['addedBy']})";
					// $childValue = $childValue + ['opening_balance' => (( $balance > 0 )? $balance: 0), 'discount' => number_format($childValue['before_discount_ammount'] - ($childValue['after_discount_amount'] ), 0,'.','' ) ];
					$childValue = $childValue + [

						'opening_balance' => (($balance > 0)
							? $balance
							: 0),

						'discount' =>
						number_format(
							$childValue['before_discount_ammount']
								-
								(
									$childValue['after_discount_amount']
								),
							0,
							'.',
							''
						),

						'payment_mode' => $parsePayment['mode'],

						'payment_method_1' => $payment_methods[0],
						'payment_method_2' => $payment_methods[1],
						'payment_method_3' => $payment_methods[2],

						'pwTransaction' => $parsePayment['txn'],

						'rrNumber' => $parsePayment['rrn'],

						'paymentModeDisplay' => $parsePayment['rzp_mode'],

						'paymentAmount' => $parsePayment['amount'],
						
						'rzp_amount' => $parsePayment['rzp_amount'],
						
						'payu_amount' => $parsePayment['payu_amount'],
						
						'offline_cash' => $parsePayment['offline_cash'],
						
						'other_cash' => $parsePayment['other_cash']
					];

					if ($childValue['transaction'] == 'Debit') {
						if ($childValue['sanklp_type'] == 'advance') {
							$balance -= number_format($childValue['after_discount_amount'], 1, '.', '');
						} else {
							$balance -= number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1, '.', '');
						}
					} else {
						if ($childValue['sanklp_type'] == 'advance') {
							$balance += number_format($childValue['after_discount_amount'], 1, '.', '');
						} else {
							$balance += number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1, '.', '');
						}
					}
					$unsetFieldArray = $childValue;
					if ($i > 0) {
						$unsetFieldArray['amount'] = '';
						$unsetFieldArray['pending'] = '';
						$unsetFieldArray['payment_mode'] = '';
						$unsetFieldArray['payment_method_1'] = '';
						$unsetFieldArray['payment_method_2'] = '';
						$unsetFieldArray['payment_method_3'] = '';
						$unsetFieldArray['pwTransaction'] = '';
						$unsetFieldArray['rrNumber']      = '';
						$unsetFieldArray['paymentModeDisplay'] = '';
						$unsetFieldArray['paymentAmount'] = '';
					}
					$excelData[] = $unsetFieldArray + ['outstandingAmount' => $childValue['outstandingAmount'], 'balance' => (round($balance) > 0 ? number_format($balance, 2, '.', '') : 0)];
					$i++;
				}
			}
		}

		$excelColumnName = [  
			'PATIENT NAME', 'UHID', 'Purchase Package Branch',
			'Purchase Medicine Branch', 'Package Amount',
			'Pending Amount', 'Opening Balance', 'Order Price',
			'Discount','Payable Amount','Transaction Type',
			'Extra Amount', 'Closing Balance', 'Sell Type',
			'Payment Mode', 'Payment Method_1', 'Payment Method_2',
			'Payment Method_3', 'Transaction',
			'Razorpay RR_Number', 'Razorpay Payment_Mode',
			'Split Amount','Razorpay', 'PayU', 'Cash', 'Other',
			'KS id', 'Date'
		];
		$dataKeyName = [
			'patientName', 'patientUhid', 'purchaseBranchName',
			'branchName', 'amount', 'pending', 'opening_balance',
			'before_discount_ammount', 'discount', 
			'after_discount_amount','transaction', 
			'outstandingAmount', 'balance', 'sell_type',
			'payment_mode', 'payment_method_1', 'payment_method_2',
			'payment_method_3', 'pwTransaction',
			'rrNumber','paymentModeDisplay','paymentAmount', 
			'rzp_amount', 'payu_amount', 'offline_cash', 'other_cash',
			'response_id','created_at' 
		];

		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0755, true);
		}

		$filename = "Shudhi_sanklp_ledger_report_{$params['start_date']}_{$params['end_date']}-".time().".csv";
		$fullPath = $savePath . $filename;
		$output = fopen($fullPath, 'w');
		if ($output === false) {
			return [
				'status' => false,
				'message' => 'Unable to open file for writing.'
			];
		}

		fputcsv($output, $excelColumnName);

		foreach ($excelData as $key => $value) {
				fputcsv($output, [
					$value['patientName'],
					$value['patientUhid'],
					$value['purchaseBranchName'],
					$value['branchName'],
					$value['amount'],
					$value['pending'],
					$value['opening_balance'],
					$value['before_discount_ammount'],
					$value['discount'],
					$value['after_discount_amount'],
					$value['transaction'],
					$value['outstandingAmount'],
					$value['balance'],
					$value['sell_type'],
					$value['payment_mode'],
					$value['payment_method_1'],
					$value['payment_method_2'],
					$value['payment_method_3'],
					$value['pwTransaction'],
					$value['rrNumber'],
					$value['paymentModeDisplay'],
					$value['paymentAmount'],
					$value['rzp_amount'],
					$value['payu_amount'],
					$value['offline_cash'],
					$value['other_cash'],
					$value['response_id'],
					$value['created_at'],
				]);
		}

		fclose($output);

		return [
			'status' => true,
			'message' => 'Shudhi sanklp ledger Report generated successfully.',
			'filename' => $filename,
			'filepath' => $fullPath
		];
	}

	function ledger_report_export_old($attr)
	{

		$params = array(
			'uhid' => $attr['uhid'] ? $attr['uhid'] : null,
			'type' => $attr['patient_type'] ? $attr['patient_type'] : null,
			'reportName' => $attr['report_value'] ? json_decode($attr['report_value'], true) : null,
			'date_range' => $attr['report_date'] ? $attr['report_date'] : null,
			'start_date' =>  $attr['from_date'] ? $attr['from_date'] : null,
			'end_date' =>  $attr['to_date'] ? $attr['to_date'] : null,
			'branch_id' =>  $attr['branch_id'] ? $attr['branch_id'] : 0,
		);

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$params['reportName'] = ['opd', 'ipd'];
		$data = $this->Wallet_model->patientLedgerReport($params);

		$result = [];
		foreach ($data as $value) {
			$result[$value['patient_id']][$value['pwId']][] = $value;
		}

		$excelData = [];
		foreach ($result as $byWalletId) {
			foreach ($byWalletId as $key => $value) {
				$remainingBalances = array_column($value, 'before_current_order');
				$uniqueRemainingBalances = array_unique($remainingBalances);
				$balance = reset($uniqueRemainingBalances);
				$amounts = array_column($value, 'amount');
				$uniqueAmounts = array_unique($amounts);
				$pendingAmounts = array_column($value, 'pending');
				$uniquePendingAmounts = array_unique($pendingAmounts);
				$amount = reset($uniqueAmounts) - reset($uniquePendingAmounts);
				$balance = ($balance) ? $balance : $amount;

				$sanklpType = array_unique(array_column($value, 'sanklp_type'));

				if (isset($sanklpType[0]) && $sanklpType[0] == 'advance') {
					$uniqueAmounts = array_unique(array_column($value, 'depositAmount'));
					$balance = reset($uniqueAmounts);
				}

				$i = 0;
				foreach ($value as $childValue) {
					// payment parse
					$parsePayment = parsePayment($childValue['payment'], ($childValue['payment_mode'] ?? ''), $childValue['payment_method'], ($childValue['pwTransaction'] ?? ''));
					// payment parse

					$payment_methods = explode(',', $parsePayment['method']);

					$childValue['purchaseBranchName'] = "{$childValue['purchaseBranchName']} ({$childValue['addedBy']})";
					// $childValue = $childValue + ['opening_balance' => (( $balance > 0 )? $balance: 0), 'discount' => number_format($childValue['before_discount_ammount'] - ($childValue['after_discount_amount'] ), 0,'.','' ) ];
					$childValue = $childValue + [

						'opening_balance' => (($balance > 0)
							? $balance
							: 0),

						'discount' =>
						number_format(
							$childValue['before_discount_ammount']
								-
								(
									$childValue['after_discount_amount']
								),
							0,
							'.',
							''
						),

						'payment_mode' => $parsePayment['mode'],

						'payment_method_1' => $payment_methods[0],
						'payment_method_2' => $payment_methods[1],
						'payment_method_3' => $payment_methods[2],

						'pwTransaction' => $parsePayment['txn'],

						'rrNumber' => $parsePayment['rrn'],

						'paymentModeDisplay' => $parsePayment['rzp_mode'],

						'paymentAmount' => $parsePayment['amount'],
						
						'rzp_amount' => $parsePayment['rzp_amount'],
						
						'payu_amount' => $parsePayment['payu_amount'],
						
						'offline_cash' => $parsePayment['offline_cash'],
						
						'other_cash' => $parsePayment['other_cash']
					];

					if ($childValue['transaction'] == 'Debit') {
						if ($childValue['sanklp_type'] == 'advance') {
							$balance -= number_format($childValue['after_discount_amount'], 1, '.', '');
						} else {
							$balance -= number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1, '.', '');
						}
					} else {
						if ($childValue['sanklp_type'] == 'advance') {
							$balance += number_format($childValue['after_discount_amount'], 1, '.', '');
						} else {
							$balance += number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1, '.', '');
						}
					}
					$unsetFieldArray = $childValue;
					if ($i > 0) {
						$unsetFieldArray['amount'] = 'empty';
						$unsetFieldArray['pending'] = 'empty';
						$unsetFieldArray['payment_mode'] = 'empty';
						$unsetFieldArray['payment_method_1'] = 'empty';
						$unsetFieldArray['payment_method_2'] = 'empty';
						$unsetFieldArray['payment_method_3'] = 'empty';
						$unsetFieldArray['pwTransaction'] = 'empty';
						$unsetFieldArray['rrNumber']      = 'empty';
						$unsetFieldArray['paymentModeDisplay'] = 'empty';
						$unsetFieldArray['paymentAmount'] = 'empty';
					}
					$excelData[] = $unsetFieldArray + ['outstandingAmount' => $childValue['outstandingAmount'], 'balance' => (round($balance) > 0 ? number_format($balance, 2, '.', '') : 0)];
					$i++;
				}
			}
		}

		$excelColumnName = [  
			'PATIENT NAME', 'UHID', 'Purchase Package Branch',
			'Purchase Medicine Branch', 'Package Amount',
			'Pending Amount', 'Opening Balance', 'Order Price',
			'Discount','Payable Amount','Transaction Type',
			'Extra Amount', 'Closing Balance', 'Sell Type',
			'Payment Mode', 'Payment Method_1', 'Payment Method_2',
			'Payment Method_3', 'Transaction',
			'Razorpay RR_Number', 'Razorpay Payment_Mode',
			'Split Amount','Razorpay', 'PayU', 'Cash', 'Other',
			'KS id', 'Date'
		];
		$dataKeyName = [
			'patientName', 'patientUhid', 'purchaseBranchName',
			'branchName', 'amount', 'pending', 'opening_balance',
			'before_discount_ammount', 'discount', 
			'after_discount_amount','transaction', 
			'outstandingAmount', 'balance', 'sell_type',
			'payment_mode', 'payment_method_1', 'payment_method_2',
			'payment_method_3', 'pwTransaction',
			'rrNumber','paymentModeDisplay','paymentAmount', 
			'rzp_amount', 'payu_amount', 'offline_cash', 'other_cash',
			'response_id','created_at' 
		];
		//ggggg
		customLogFile($excelData, 'logs/checkreport-');



		$report = downloadReportExcel([
			'name' => 'Ledger Report',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'ledger_report',
			'excelData' => $excelData
		]);
		return $report;
	}


	function ipd_package_patient_wallet_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');


		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'patient_wallet_type' => html_escape($this->input->post('patient_wallet_type')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->getIPDPatientPackageReport_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'ipd_package_patient_wallet_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'patient_type' => $params['patient_wallet_type'] ?  $params['patient_wallet_type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function ipd_package_patient_wallet_report_export($data)
	{
		//$export_type = html_escape($this->input->post('export_type'));
		$export_type = 'EXCEL';
		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'patient_wallet_type' => $data['patient_type'] ? $data['patient_type'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$result = $this->Wallet_model->getIPDPatientPackageReport($params);





		if ($export_type == 'EXCEL') {
			$this->load->library('excel');
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);

			$excelColumnName = ['Patient Name', 'Patient UHID', 'Package Type', 'Amount', 'Discount %', 'Remaning Amount', 'Pending Amount', 'Order Id', 'Tracking Id', 'Payment Method', 'Expire', 'Contact No', 'Branch', 'Doctor', 'Status', 'Created Date', 'New Branch Name', 'Branch Code', 'Branch State'];

			$excelData = [];
			foreach ($result as $key => $value) {
				$excelData[] =  [
					'patient_name' => $value->patient_name,
					'patient_id'   => $value->patient_id,
					'type' => $value->type . " Months",
					'amount' => number_format($value->amount, 2),
					'discount' => $value->discount . "%",
					'remaning_amount' => number_format($value->pwrm, 2),
					'pending' => $value->pending,
					'order_id' => ($value->order_id) ? $value->order_id : 'N/A',
					'tracking_id' => ($value->tracking_id) ? $value->tracking_id : 'N/A',
					'payment_method' => $value->payment_method,
					'expire' => date('d M Y', strtotime($value->expire)),
					'contact_number' => $value->contact_number,
					'bName' => $value->bName,
					'dName' => $value->dName,
					'status' => ($value->status) ? 'Active' : 'Inactive',
					'created_at' => date('d M Y', strtotime($value->pwcreated_at)),
					'new_branch_name' => $value->new_branch_name,
					'branch_code' => $value->branch_code,
					'branch_state' => $value->branch_state,
				];
			}

			$dataKeyName = array_keys(reset($excelData));


			$report = downloadReportExcel([
				'name' => 'IPD Shudhi Sanklp Report',
				'excelColumnName' => $excelColumnName,
				'dataKeyName' => $dataKeyName,
				'fileName' => 'IPD_Shudhi_Sanklp_Report',
				'excelData' => $excelData,
				'colorColumn' => ['status' => ['Active' => 'd4edda', 'Inactive' => 'f8d7da']]
			]);
			return $report;
		}
	}

	function IPDdoctorsIncentives_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->IPDdoctorsIncentives_count($params);
		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [


				'report_type'  => 'shuddhi_sankalp_ipd_doctors_incentive',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function IPDdoctorsIncentives($data)
	{

		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);


		//$POST = htmlEscape($_POST);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$result = $this->Wallet_model->IPDdoctorsIncentives($params);



		$startDate = date('Y-m-d', strtotime($data['start_date']));
		$endDate = date('Y-m-d', strtotime($data['end_date']));
		if ($data['date_range'] == 'today') {
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		} elseif ($data['date_range'] == 'yesterday') {
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}

		$excelColumnName = ['Name', 'Branch', 'Employee Code', 'Staff Name', 'Staff Code', 'Package', 'Total Package', 'Complete', 'Pending', 'Incentive', 'Date', 'New Branch Name', 'Branch Code', 'Branch State'];
		$excelData = $filter = [];
		foreach ($result as $key => $value) {
			if (!isset($filter[$value->doctorId][$value->pwpId])) {
				$filter[$value->doctorId][$value->pwpId] = [
					'name' => $value->name,
					'branch' => $value->branchName,
					'employee_id' => $value->emp_id,
					'staff_name' => $value->staff_name,
					'staff_code' => $value->staff_code,
					'package_name' => $value->type,
					'total_package' => 1,
					'complete' => $value->pending > 0 ? 0 : 1,
					'pending' => $value->pending > 0 ? 1 : 0,
					'incentives' => $value->pending > 0 ? 0 : $value->incentive,
					'filter' => "{$startDate} To {$endDate}",
					'new_branch_name' => $value->new_branch_name,
					'branch_code' => $value->branch_code,
					'branch_state' => $value->branch_state,
				];
			} else {
				$filter[$value->doctorId][$value->pwpId]['total_package']++;
				$filter[$value->doctorId][$value->pwpId]['complete'] += $value->pending <= 0 ? 1 : 0;
				$filter[$value->doctorId][$value->pwpId]['pending'] += $value->pending > 0 ? 1 : 0;
				$filter[$value->doctorId][$value->pwpId]['package_name'] = $value->type;
				$filter[$value->doctorId][$value->pwpId]['incentives'] += $value->pending <= 0 ? $value->incentive : 0;
			}
		}
		$excelData = [];
		foreach ($filter as $key => $value) {
			foreach ($value as $childKey => $childValue) {
				$excelData[] = $childValue;
			}
		}
		$dataKeyName = array_keys(reset($excelData));
		$report = downloadReportExcel([
			'name' => "SS IPD Dr. Incentives",
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'SS IPD Dr. Incentives',
			'excelData' => $excelData
		]);

		return $report;
	}


	function patient_wallet_report_jeenasikho_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'reportName' => html_escape($this->input->post('reportName')),
			'patient_wallet_type' => html_escape($this->input->post('patient_wallet_type')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->getPatientPackageReport_count($params);

		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'jeena_sikho_wallet_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'report_value'    => $params['reportName'] ?  json_encode($params['reportName'], true) : null,
				'patient_type' => $params['patient_wallet_type'] ?  $params['patient_wallet_type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}
	function patient_wallet_report_jeenasikho($data)
	{

		$params = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'reportName' => $data['report_value'] ? json_decode($data['report_value'], true) : null,
			'patient_wallet_type' => $data['patient_type'] ? $data['patient_type'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
		);



		//$POST = $this->input->post();
		$name = 'Shuddhi_Sankalp_Report';
		if (in_array('advance', $params['reportName'])) {
			$name = 'Jeena_Sikho_Wallet';
		}

		$result = $this->Wallet_model->getPatientPackageReport($params);
		if (empty($result)) {
			return [
				'status'  => false,
				'message' => 'No data available for export.'
			];
		}

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$excelColumnName = [
			'Patient Name',
			'Patient UHID',
			'Branch',
			'Branch User',
			'Doctor',
			'Doctor Id',
			'Package Type',
			'Total Amount',
			'Paid Amount',
			'Remaining Amount',
			'Pending',
			'Discount %',
			'DW Remaining',
			'DW Deposit',
			'Payment Method',
			'Join Date',
			'Expire',
			'Status',
			'Total Revist',
			'Order Date',
			'Order Id',
			'Ks.Id',
			'Is Refund',
			'Refund Status',
			'Refund Reason',
			'Refund Amount',
			'Remarks',
			'AQ',
			'New Branch Name',
			'Branch Code',
			'Branch State',
		];

		$contactAccess = [88, 275, 695];
		$includeContact = in_array(_allSession()['id'], $contactAccess);
		if ($includeContact) {
			array_splice($excelColumnName, array_search('Branch', $excelColumnName), 0, 'Contact No.');
		}

		$excelData = [];
		foreach ($result as $key => $value) {
			$remaningDW = ($value->depositAmountByDate - (($value->orderAmount) ? $value->orderAmount : 0)) - $value->refund_amount ?? 0;
			$row = [
				$value->patient_name,
				$value->patient_id,
				$value->bName,
				$value->branch_user,
				$value->dName,
				$value->emp_id,
				$value->type,
				number_format($value->totalamount, 2),
				isset($value->depositAmount) ? $value->depositAmount : $value->amount,
				$value->pwrm,
				$value->pending,
				$value->discount . '%',
				($remaningDW > 0) ? $remaningDW : 0,
				$value->depositAmountByDate,
				$value->payment_method,
				date('d-m-Y H:i A', strtotime($value->pwcreated_at)),
				date('d-m-Y', strtotime($value->expire)),
				($value->status ? 'Active' : 'Inactive'),
				$value->isReVisit,
				($value->orderDate ? date('d-m-Y', strtotime($value->orderDate)) : 'empty'),
				$value->orderId,
				$value->ksId,
				$value->is_refund,
				$value->refundStatus,
				($value->reason ? $value->reason : ''),
				$value->refund_amount,
				($value->pwremark ? $value->pwremark : 'N/A'),
				($value->depositAmountByDate - (($value->orderAmount) ? $value->orderAmount : 0)) - $value->refund_amount ?? 0,
				$value->new_branch_name,
				$value->branch_code,
				$value->branch_state,
			];

			if ($includeContact) {
				$contactNumber = $value->contact_number ? $value->contact_number : 'N/A';
				array_splice($row, 2, 0, $contactNumber);
			}
			$excelData[] = $row;
		}

		$filename = $name . '_' . time() . '.csv';
		$filepath = FCPATH . 'public/uploads/report_queue/' . $filename;
		$file = fopen($filepath, 'w');
		fputcsv($file, $excelColumnName);

		foreach ($excelData as $row) {
			fputcsv($file, $row);
		}
		fclose($file);
		return [
			'status' => true,
			'message' => 'CSV report generated successfully.',
			'filename' => $filename
		];
	}


	function ledger_wallet_report_queue()
	{
		$userGroupID 	=	$this->session->userdata('group_id');
		$userID			=	$this->session->userdata('id');


		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'reportName' => html_escape($this->input->post('reportName')),
			'type' => html_escape($this->input->post('type')),
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
		);

		$reportData 	= $this->Wallet_model->patientLedgerReport_count($params);

		$totalPatient 	= count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'jeena_sikho_ledger_wallet_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $params['branch_id'] ?  $params['branch_id'] : 0,
				'uhid'    => $params['uhid'] ?  $params['uhid'] : null,
				'report_value'    => $params['reportName'] ?  json_encode($params['reportName'], true) : null,
				'patient_type' => $params['type'] ?  $params['type'] : null,
				'to_date'     => $params['end_date'] ?  $params['end_date'] : null,
				'from_date'   => $params['start_date'] ?  $params['start_date'] : null,
				'report_date'  => $params['date_range'] ? $params['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function ledger_wallet_report_export($attr)
	{
		$params = array(
			'uhid' => $attr['uhid'] ? $attr['uhid'] : null,
			'reportName' => $attr['report_value'] ? json_decode($attr['report_value'], true) : null,
			'type' => $attr['patient_type'] ? $attr['patient_type'] : null,
			'date_range' => $attr['report_date'] ? $attr['report_date'] : null,
			'start_date' => $attr['from_date'] ? $attr['from_date'] : null,
			'end_date' => $attr['to_date'] ? $attr['to_date'] : null,
			'branch_id' => $attr['branch_id'] ? $attr['branch_id'] : 0,
		);
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		$params['reportName'] = ['advance'];
		$data = $this->Wallet_model->patientLedgerReport($params);


		$result = [];
		foreach ($data as $value) {
			$result[$value['patient_id']][$value['pwId']][] = $value;
		}

		$excelData = [];
		foreach ($result as $byWalletId) {
			foreach ($byWalletId as $key => $value) {
				$remainingBalances = array_column($value, 'before_current_order');
				$uniqueRemainingBalances = array_unique($remainingBalances);
				$balance = reset($uniqueRemainingBalances);
				$amounts = array_column($value, 'amount');
				$uniqueAmounts = array_unique($amounts);
				$pendingAmounts = array_column($value, 'pending');
				$uniquePendingAmounts = array_unique($pendingAmounts);
				$amount = reset($uniqueAmounts) - reset($uniquePendingAmounts);
				$balance = ($balance) ? $balance : $amount;

				$sanklpType = array_unique(array_column($value, 'sanklp_type'));

				if (isset($sanklpType[0]) && $sanklpType[0] == 'advance') {
					$uniqueAmounts = array_unique(array_column($value, 'depositAmount'));
					$balance = reset($uniqueAmounts);
				}

				$i = 0;
				foreach ($value as $childValue) {

					// payment parse
					$parsePayment = parsePayment($childValue['payment'], ($childValue['payment_mode'] ?? ''), $childValue['payment_method'], ($childValue['pwTransaction'] ?? ''));
					// payment parse

					$payment_methods = explode(',', $parsePayment['method']);

					$childValue['purchaseBranchName'] = "{$childValue['purchaseBranchName']} ({$childValue['addedBy']})";
					// $childValue = $childValue + ['opening_balance' => (( $balance > 0 )? $balance: 0), 'discount' => number_format($childValue['before_discount_ammount'] - ($childValue['after_discount_amount'] ), 0,'.','' ) ];
					$childValue = $childValue + [
						'opening_balance' => (($balance > 0)
							? $balance
							: 0),

						'discount' =>
						number_format(
							$childValue['before_discount_ammount']
								-
								(
									$childValue['after_discount_amount']
								),
							0,
							'.',
							''
						),

						'payment_mode' => $parsePayment['mode'],

						'payment_method_1' => $payment_methods[0],
						'payment_method_2' => $payment_methods[1],
						'payment_method_3' => $payment_methods[2],

						'pwTransaction' => $parsePayment['txn'],

						'rrNumber' => $parsePayment['rrn'],

						'paymentModeDisplay' => $parsePayment['rzp_mode'],

						'paymentAmount' => $parsePayment['amount'],

						'rzp_amount' => $parsePayment['rzp_amount'],

						'payu_amount' => $parsePayment['payu_amount'],

						'offline_cash' => $parsePayment['offline_cash'],

						'other_cash' => $parsePayment['other_cash']
					];

					if ($childValue['transaction'] == 'Debit') {
						if ($childValue['sanklp_type'] == 'advance') {
							$balance -= number_format($childValue['after_discount_amount'], 1, '.', '');
						} else {
							$balance -= number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1, '.', '');
						}
					} else {
						if ($childValue['sanklp_type'] == 'advance') {
							$balance += number_format($childValue['after_discount_amount'], 1, '.', '');
						} else {
							$balance += number_format($childValue['after_discount_amount'] - $childValue['outstandingAmount'], 1, '.', '');
						}
					}
					$unsetFieldArray = $childValue;
					if ($i > 0) {
						$unsetFieldArray['amount'] = 'empty';
						$unsetFieldArray['pending'] = 'empty';
						$unsetFieldArray['payment_mode'] = 'empty';
						$unsetFieldArray['payment_method_1'] = 'empty';
						$unsetFieldArray['payment_method_2'] = 'empty';
						$unsetFieldArray['payment_method_3'] = 'empty';
						$unsetFieldArray['pwTransaction'] = 'empty';
						$unsetFieldArray['rrNumber']      = 'empty';
						$unsetFieldArray['paymentModeDisplay'] = 'empty';
						$unsetFieldArray['paymentAmount'] = 'empty';
					}
					$excelData[] = $unsetFieldArray + ['outstandingAmount' => $childValue['outstandingAmount'], 'balance' => (round($balance) > 0 ? number_format($balance, 2, '.', '') : 0)];
					$i++;
				}
			}
		}

		$excelColumnName = [  
			'PATIENT NAME', 'UHID', 'Purchase Package Branch',
			'Purchase Medicine Branch', 'Package Amount',
			'Pending Amount', 'Opening Balance', 'Order Price',
			'Discount','Payable Amount','Transaction Type',
			'Extra Amount', 'Closing Balance', 'Sell Type',
			'Payment Mode','Payment Method_1', 'Payment Method_2',
			'Payment Method_3', 'Transaction',
			'Razorpay RR_Number', 'Razorpay Payment_Mode',
			'Split Amount','Razorpay', 'PayU', 'Cash', 'Other',
			'KS id', 'Date'
		];

		$dataKeyName = [
			'patient', 'patient_id', 'purchaseBranchName',
			'branchName', 'amount', 'pending', 'opening_balance',
			'before_discount_ammount', 'discount', 
			'after_discount_amount','transaction', 
			'outstandingAmount', 'balance', 'sell_type',
			'payment_mode', 'payment_method_1', 'payment_method_2',
			'payment_method_3', 'pwTransaction',
			'rrNumber', 'paymentModeDisplay', 'paymentAmount', 
			'rzp_amount', 'payu_amount', 'offline_cash', 'other_cash',
			'response_id', 'created_at'
		];

		

		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0755, true);
		}

		$filename = 'ledger_report_' . time() . '.csv';
		$fullPath = $savePath . $filename;
		$output = fopen($fullPath, 'w');
		if ($output === false) {
			return [
				'status' => false,
				'message' => 'Unable to open file for writing.'
			];
		}

		fputcsv($output, $excelColumnName);
		$csvResult = [];
		foreach ($excelData as $key => $row) {
			$csvRow = [];
			foreach ($dataKeyName as $value) {
				$csvRow[] = $row[$value] ?? '';
			}
			$csvResult[] = $csvRow;
			fputcsv($output, $csvRow);
		}
		fclose($output);
		return [
			'status' => true,
			'message' => 'CSV report generated successfully.',
			'filename' => $filename
		];
	}

	function wallet_payment_report_queue()
	{
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
		$reportData 	= $this->Wallet_model->wallet_payment_deposit($POST, true);
		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'wallet_payment_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'uhid'    => $POST['uhid'] ?  $POST['uhid'] : null,
				'patient_type' => $POST['type'] ?  $POST['type'] : null,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function wallet_payment_report($data)
	{
		$POST = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'patient_wallet_type' => $data['patient_type'] ? $data['patient_type'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'role_id' => $data['role_id'] ? $data['role_id'] : 0,
		);

		$result = $this->Wallet_model->wallet_payment_deposit($POST);

		$excelColumnName = [
			'Patient Name', 'UHID', 'Branch',
			'Package', 'Deposit', 'Payment Mode',
			'Payment Method_1', 'Payment Method_2',
			'Payment Method_3', 'Transaction', 
			'Razorpay RR_Number', 'Razorpay Payment_Mode',
			'Split Amount','Razorpay', 'PayU', 'Cash', 'Other', 'Remark', 'Date',
			'New Branch Name', 'Branch Code', 'Branch State'
		];

		$dataKeyName = [
			'patient_name', 'uhid', 'branch',
			'package', 'amount', 'payment_mode',
			'payment_method_1', 'payment_method_2',
			'payment_method_3', 'transaction', 
			'rrNumber', 'paymentModeDisplay', 
			'paymentAmount','rzp_amount', 'payu_amount',
			'offline_cash', 'other_cash', 'remark', 'date',
			'new_branch_name', 'branch_code', 'branch_state'
		];

		$excelData = [];
		foreach ($result as $i => $value) {
			// payment parse
			$parsePayment = parsePayment($value->payment, ($value->payment_mode ?? ''), $value->payment_method, ($value->transaction ?? ''));
			// payment parse
			$payment_methods = explode(',', $parsePayment['method']);

			$excelData[] = [
				'patient_name' => $value->patientName,
				'uhid' => $value->uhid,
				'branch' => ucfirst($value->branchName),
				'package' => $value->pwpName,
				'amount' => $value->deposit,
				'payment_mode' => $parsePayment['mode'],
				'payment_method_1' => $payment_methods[0], // method 1
				'payment_method_2' => $payment_methods[1], // method 2
				'payment_method_3' => $payment_methods[2], // method 3
				'transaction' => $parsePayment['txn'],
				'rrNumber' => $parsePayment['rrn'],
				'paymentModeDisplay' => $parsePayment['rzp_mode'],
				'paymentAmount' => $parsePayment['amount'],
				'rzp_amount' => $parsePayment['rzp_amount'],
				'payu_amount' => $parsePayment['payu_amount'],
				'offline_cash' => $parsePayment['offline_cash'],
				'other_cash' => $parsePayment['other_cash'],
				'remark' => $value->remark,
				'date' => date('Y-m-d h:i', strtotime($value->created_at)),
				'new_branch_name' => $value->new_branch_name,
				'branch_code' => $value->branch_code,
				'branch_state' => $value->branch_state,
			];
		}
		
		$report = downloadReportExcel([
			'name' => "Wallet Payment Deposit",
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Wallet_Payment_Deposit',
			'excelData' => $excelData
		]);
		return $report;
	}

	function wallet_advance_report_queue()
	{
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
		$reportData 	= $this->Wallet_model->wallet_advance_report($POST, true);
		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'wallet_advance_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'uhid'    => $POST['uhid'] ?  $POST['uhid'] : null,
				'patient_type' => $POST['type'] ?  $POST['type'] : null,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function wallet_advance_report($data)
	{
		$POST = array(
			'uhid' => $data['uhid'] ? $data['uhid'] : null,
			'patient_wallet_type' => $data['patient_type'] ? $data['patient_type'] : null,
			'date_range' => $data['report_date'] ? $data['report_date'] : null,
			'start_date' => $data['from_date'] ? $data['from_date'] : null,
			'end_date' => $data['to_date'] ? $data['to_date'] : null,
			'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
			'role_id' => $data['role_id'] ? $data['role_id'] : 0,
		);

		$data = $this->Wallet_model->wallet_advance_report($POST);

		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0755, true);
		}

		$filename = 'wallet_advance_report_' . time() . '.csv';
		$fullPath = $savePath . $filename;
		$output = fopen($fullPath, 'w');
		if ($output === false) {
			return [
				'status' => false,
				'message' => 'Unable to open file for writing.'
			];
		}

		$headings = [
			'#Wallet Id', 'Patient Name', 'Branch',
			'UHID', 'Package', 'Deposit', 'Remaning Amount',
			'Total Deposit', 'Total Order', 'Deposit Date',
			'Payment Mode', 'Payment Method_1', 'Payment Method_2',
			'Payment Method_3', 'Transaction',
			'Razorpay RR_Number', 'Razorpay Payment_Mode',
			'Split Amount','Razorpay', 'PayU', 'Cash', 'Other',
			'Wallet Created', 'Refund Status',
			'Refund Wallet Amount', 'Refund Date',
			'New Branch Name', 'Branch Code', 'Branch State'
		];

		fputcsv($output, $headings);
		$result = [];
		if ($data) {
			foreach ($data as $key => $value) {
				$result[$value['walletId']][] = $value;
			}
		}
		$excelData = [];
		$key = 0;
		foreach ($result as $parentKey => $parent) {
			$count = count($parent);
			foreach ($parent as $childkey => $value) {
				$excelData[$key] = $value;

				$excelData[$key]['remaning_amount'] = ($childkey == ($count - 1)) ? $value['remaning_amount'] : '';
				$excelData[$key]['totalDeposit'] = $childkey == ($count - 1) ? ($value['totalDeposit'] ? $value['totalDeposit'] : $value['packageAmount']) : '';
				$excelData[$key]['totalOrder'] = $childkey == ($count - 1) ? number_format($value['totalOrder'], 2, '.', '') : '';

				$excelData[$key]['DepositDate'] = date('d-m-Y', strtotime($value['DepositDate']));
				$excelData[$key]['walletCreated'] = date('d-m-Y', strtotime($value['walletCreated']));
				$excelData[$key]['Refund_Status'] =
					($value['refundStatus'] === null || $value['refundStatus'] === '') ? 'N/A' : (($value['refundStatus'] == 0) ? 'Processing' : (($value['refundStatus'] == 1) ? 'Approved' : 'Refund'));
				$excelData[$key]['realAmountRefund'] = $value['Refund_Wallet_Amount'];
				if ($value['Refund_Wallet_Amount'] < 0) {
					$excelData[$key]['Refund_Wallet_Amount'] = 'N/A';
					if ($excelData[$key]['totalDeposit'] > 0) {
						$excelData[$key]['Refund_Wallet_Amount'] = $excelData[$key]['totalDeposit'] - $excelData[$key]['totalOrder'];
					}
				}
				unset($excelData[$key]['realAmountRefund'], $excelData[$key]['packageAmount'], $excelData[$key]['refundStatus']);

				// payment parse
				$parsePayment = parsePayment($value['payment'], ($value['payment_mode'] ?? ''), $value['payment_method'], ($value['transaction'] ?? ''));
				// payment parse
				$payment_methods = explode(',', $parsePayment['method']);

				fputcsv(
					$output,
					[
						$excelData[$key]['walletId'],
						$excelData[$key]['patient'],
						$excelData[$key]['branchName'],
						$excelData[$key]['uhid'],
						$excelData[$key]['packageName'],
						$excelData[$key]['Deposit'],
						$excelData[$key]['remaning_amount'],
						$excelData[$key]['totalDeposit'],
						$excelData[$key]['totalOrder'],
						$excelData[$key]['DepositDate'],
						$parsePayment['mode'],
						$payment_methods[0], // method 1
						$payment_methods[1], // method 2
						$payment_methods[2], // method 3
						$parsePayment['txn'],
						$parsePayment['rrn'],
						$parsePayment['rzp_mode'],
						$parsePayment['amount'],
						$parsePayment['rzp_amount'],
						$parsePayment['payu_amount'],
						$parsePayment['offline_cash'],
						$parsePayment['other_cash'],
						$excelData[$key]['walletCreated'],
						$excelData[$key]['Refund_Status'],
						$excelData[$key]['Refund_Wallet_Amount'],
						$excelData[$key]['Refund_Amount_Date'],
						$excelData[$key]['new_branch_name'],
						$excelData[$key]['branch_code'],
						$excelData[$key]['branch_state'],
					]
				);
				$key++;
			}
		}
		fclose($output);
		return [
			'status' => true,
			'message' => 'Wallet Advance Report generated successfully.',
			'filename' => $filename,
			'filepath' => $fullPath
		];
	}

	/* patient register report */

	function patient_register_queue()
	{
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];

		$reportData 	= $this->Report_master_model->patient_register($POST, true);
		$POST['end_date'] = ($POST['start_date']) ? $POST['end_date'] : '';

		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'patient_register_report',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'uhid'    => $POST['uhid'] ?  $POST['uhid'] : null,
				'patient_type' => $POST['patient_type'] ?  $POST['patient_type'] : null,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['report_date'] ? $POST['report_date'] : null,
				'phone_number'  => $POST['contact_number'] ? $POST['contact_number'] : null,
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function patient_register_report($data)
	{
		try {
			$POST = array(
				'uhid' 			  => $data['uhid'] ? $data['uhid'] : null,
				'patient_type'    => $data['patient_type'] ? $data['patient_type'] : null,
				'report_date'     => $data['report_date'] ? $data['report_date'] : null,
				'start_date'      => $data['from_date'] ? $data['from_date'] : null,
				'end_date'        => $data['to_date'] ? $data['to_date'] : null,
				'branch_id'       => $data['branch_id'] ? $data['branch_id'] : 0,
				'role_id'         => $data['role_id'] ? $data['role_id'] : 0,
				'contact_number'  => $data['contact_number'] ? $data['contact_number'] : null,
				'user_id'         => $data['user_id'] ? $data['user_id'] : null,
			);
			$result = $this->Report_master_model->patient_register($POST);

			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = 'patient_register_report_' . time() . '.csv';
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}

			// $headings = ['NAME','FATHER NAME','ADDRESS','CARD NO','UHID','MOBILE NO','THERAPY START DATE','THERAPY END DATE','NO OF DAYS THERAPY TAKEN','TYPE OF PATIENT','PANEL','STATUS','MOVEMENT','AMOUNT','MODE OF PAYMENT','PAYMENT STATUS'];

			//$headings = ['NAME','Dr. Name', 'Dr. JSId', 'FATHER NAME','CARD NO','UHID','OPD NO.','MOBILE NO','REGISTRATION DATE','DISCHARGE DATE','TYPE OF PATIENT','PANEL','AMOUNT','STATUS','BRANCH'];
			$headings = ['NAME', 'Dr. Name', 'Dr. JSId', 'FATHER NAME', 'CARD NO', 'UHID', 'OPD NO.', 'PATIENT INVOICE.', 'MOBILE NO', 'REGISTRATION DATE', 'DISCHARGE DATE', 'TYPE OF PATIENT', 'PANEL', 'AMOUNT', 'STATUS', 'BRANCH', 'Visit Date', 'Diagnosis', 'NEW BRANCH NAME', 'BRANCH CODE', 'BRANCH STATE'];

			fputcsv($output, $headings);
			foreach ($result as $key => $element) {
				fputcsv(
					$output,
					[
						$element['patient_name'],
						$element['doctor_name'] ?? 'N/A',
						$element['doctorJsId'] ?? 'N/A',
						$element['parent_name'],
						$element['benificiary_id'],
						$element['invoice_uhid'],
						$element['appointment_id'],
						$element['pnid'],
						"------",
						($element['reg_date']) ? date("d-m-Y", strtotime($element['reg_date'])) : 'N/A',
						$element['pat_dis_date'],
						$element['type_of_patient'],
						$element['panel'],
						$element['total_payment'],
						$element['lama_patient_id'] ? 'Lama' : ($element['discharge_patient_id'] ? 'Discharge' : 'Continue'),
						$element['branch_name'],
						$element['lastVisitDate'],
						$element['diaName'],
						$element['new_branch_name'],
						$element['branch_code'],
						$element['branch_state'],
					]
				);
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'Patient Register Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		} catch (Exception $e) {
			customLogFile($e->getMessage());
		}
	}

	function draft_billing_queue()
	{
		try {
			$userGroupID 	=	_allSession('group_id');
			$userID			=	_allSession('id');
			$POST = _htmlSpecial($_POST);
			$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
			$POST['start_date'] =  date('Y') . "-" . str_pad($POST['date_range'], 2, "0", STR_PAD_LEFT) . "-01 00:00:00";
			$POST['end_date'] =    date('Y-m-t 23:59:59', strtotime($POST['start_date']));

			// $POST['start_date'] =  date('Y-m-d h:i:s', strtotime("{$POST['start_date']} -1 years"));
			// $POST['end_date'] =  date('Y-m-d h:i:s', strtotime("{$POST['end_date']} -1 years"));

			$reportData 	= $this->Report_master_model->draft_billing($POST, true);
			if ($reportData) {
				$queryParams = [
					'report_type' => 'draft_billing_report',
					'user_id'     => $userID,
					'role_id'     => $userGroupID,
					'branch_id'   => isset($_POST['branch_id']) ? $_POST['branch_id'] : 0,
					'uhid'        => isset($_POST['uhid']) ? $_POST['uhid'] : null,
					'to_date'     => $POST['end_date'],
					'from_date'   => $POST['start_date'],
					'report_date' => 'date_range'
				];
				$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
				if ($checkQueue == 0) {
					$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
					redirect('admin/masterReport/index');
				}
				$this->Report_master_model->addReportQueue($queryParams);
				$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			} else {
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/masterReport/index');
			}
		} catch (Exception $e) {
			customLogFile($e->getMessage());
		}
	}

	function draft_billing_report($data)
	{
		try {
			$POST = array(
				'uhid' 			  => $data['uhid'] ? $data['uhid'] : null,
				'report_date'     => $data['report_date'] ? $data['report_date'] : null,
				'start_date'      => $data['from_date'] ? $data['from_date'] : null,
				'end_date'        => $data['to_date'] ? $data['to_date'] : null,
				'branch_id'       => $data['branch_id'] ? $data['branch_id'] : 0,
				'role_id'         => $data['role_id'] ? $data['role_id'] : 0,
				'user_id'         => $data['user_id'] ? $data['user_id'] : null,
			);
			$result = $this->Report_master_model->draft_billing($POST);

			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}


			$filename = 'draft_billing_report' . date('Y-m-d', strtotime($POST['start_date'])) . "-" . date('Y-m-d', strtotime($POST['end_date'])) . '.csv';
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}
			$headings = ['Branch', 'Draft Order ID', 'Patient ID', 'Admission Date', 'UHID', 'Patient Name', 'QTY', 'Discount', 'Order Price', 'Wallet Opening', 'Wallet Closing', 'Outstanding', 'Deposit', 'Added By', 'Order Id', 'New Branch Name', 'Branch Code', 'Branch State'];
			fputcsv($output, $headings);
			foreach ($result as $key => $element) {
				fputcsv(
					$output,
					[
						$element['branchName'],
						$element['id'],
						$element['patient_id'],
						$element['admissionDate'],
						$element['patient_uhid'],
						$element['patientName'],
						$element['qty'],
						$element['discount'],
						$element['order_price'],
						$element['walletOpeningBalance'],
						$element['walletClosingBalance'],
						$element['outstanding'],
						$element['depositAmount'],
						$element['addedName'],
						$element['order_id'],
						$element['new_branch_name'],
						$element['branch_code'],
						$element['branch_state'],

					]
				);
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'Patient Register Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		} catch (Exception $e) {
			customLogFile($e->getMessage());
		}
	}

	function draft_billing_unreviewed_queue()
	{
		try {
			$userGroupID 	=	_allSession('group_id');
			$userID			=	_allSession('id');
			$POST = _htmlSpecial($_POST);
			$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
			$reportData 	= $this->Report_master_model->draft_billing_unreviewed($POST, true);
			if ($reportData) {
				$queryParams = [
					'report_type' => 'draft_billing_unreviewed',
					'user_id'     => $userID,
					'role_id'     => $userGroupID,
					'branch_id'   => isset($_POST['branch_id']) ? $_POST['branch_id'] : 0,
					'uhid'        => isset($_POST['uhid']) ? $_POST['uhid'] : null,
					'to_date'     => $POST['end_date'],
					'from_date'   => $POST['start_date'],
					'report_date' => 'date_range'
				];
				$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
				if ($checkQueue == 0) {
					$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
					redirect('admin/masterReport/index');
				}
				$this->Report_master_model->addReportQueue($queryParams);
				$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			} else {
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/masterReport/index');
			}
		} catch (Exception $e) {
			customLogFile($e->getMessage());
		}
	}

	function draft_billing_unreviewed($data)
	{
		try {
			$POST = array(
				'uhid' 			  => $data['uhid'] ? $data['uhid'] : null,
				'report_date'     => $data['report_date'] ? $data['report_date'] : null,
				'start_date'      => $data['from_date'] ? $data['from_date'] : null,
				'end_date'        => $data['to_date'] ? $data['to_date'] : null,
				'branch_id'       => $data['branch_id'] ? $data['branch_id'] : 0,
				'role_id'         => $data['role_id'] ? $data['role_id'] : 0,
				'user_id'         => $data['user_id'] ? $data['user_id'] : null,
			);
			$POST = $POST + ['branchId' => $loginbranch];
			$result 	= $this->Report_master_model->draft_billing_unreviewed($POST);
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}
			$filename = 'draft_billing_unreviewed' . date('Y-m-d', strtotime($POST['start_date'])) . "-" . date('Y-m-d', strtotime($POST['end_date'])) . '.csv';
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}
			$startDate  =   date('M', strtotime($POST['start_date']));
			$endDate 	=   date('M', strtotime($POST['end_date']));
			if ($startDate == $endDate) {
				$endDate  = date('M', strtotime("+1 month", strtotime($POST['start_date'])));
			}
			$headings = ['Patient Name', 'UHID', 'Patient ID', 'Admission Date', 'Discharge Date', 'Type', 'Branch', 'Doctor Name', 'Doctor ID', "{$startDate} Day Count", "{$endDate} Day Count", 'Total days stay', 'Deposit', "Refund Amount", "Actual Wallet", "{$startDate} AVG Sale", "{$endDate} AVG Sale", 'New Branch Name', 'Branch Code', 'Branch State'];
			fputcsv($output, $headings);
			$data = [];
			foreach ($result as $key => $value) {
				$data[$key] = $value;
				$sDate  = date('Y-m-d 00:00:00', strtotime($value['admisationDate']));
				$eDate    = ($value['dischargeDate']) ? $value['dischargeDate'] : $POST['end_date'];
				$eDate    = date('Y-m-d 23:59:59', strtotime($eDate));
				$data[$key]['actualWalletAmount'] = ($value['deposit'] ?? 0) - ($value['refund_amount'] ?? 0);
				$startDayArray = [];

				$start = strtotime($sDate);
				$end   = strtotime($eDate);
				$totalDateArray = $dateArray = [];
				for ($current = $start; $current <= $end; $current += 86400) {
					$monthKey = date('F', $current);
					$dateArray[$monthKey][] = date('Y-m-d', $current);
					$data[$key][$monthKey] = count($dateArray[$monthKey]);
					$totalDateArray[] = date('Y-m-d', $current);
					$data[$key]['totalDays'] = count($totalDateArray);
				}
				$data[$key]['perDayAmt'] = number_format(($data[$key]['actualWalletAmount'] / $data[$key]['totalDays']), 2, '.', '');
			}

			foreach ($data as $key => $element) {
				fputcsv($output, [
					$element['patientName'],
					$element['uhid'],
					$element['id'],
					date('d-m-Y', strtotime($element['admisationDate'])),
					($element['dischargeDate']) ? date('d-m-Y', strtotime($element['dischargeDate'])) : '------',
					$element['type'],
					$element['branchName'],
					$element['doctorName'],
					$element['doctorID'],
					$element[date('F', strtotime($startDate))],
					(isset($element[date('F', strtotime($endDate))])) ? $element[date('F', strtotime($endDate))] : '',
					$element['totalDays'],
					$element['deposit'],
					$element['refund_amount'],
					$element['actualWalletAmount'],
					$element[date('F', strtotime($startDate))] * $element['perDayAmt'],
					($startDate !== $endDate) ? $element[date('F', strtotime($endDate))] * $element['perDayAmt'] : '',
					$element['new_branch_name'],
					$element['branch_code'],
					$element['branch_state'],
				]);
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'CSV file generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		} catch (Exception $e) {
			customLogFile($e->getMessage());
		}
	}

	function doctor_reff_queue()
	{

		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];

		$reportData = $this->Report_master_model->doctor_reff_details($POST, true);

		// if( __superAdmin() ){
		// 	$this->doctor_referral($POST);
		// 	die;
		// }

		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'doctor_referral',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
				'referral_doctor_id' => $POST['added_by'],
				'patient_type' => $POST['confirmed_type']
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}
	}

	function doctor_referral($data)
	{
		$POST = array(
			'patient_type'    => $data['patient_type'] ? $data['patient_type'] : null,
			'date_range'     => $data['report_date'] ? $data['report_date'] : null,
			'start_date'      => $data['from_date'] ? $data['from_date'] : null,
			'end_date'        => $data['to_date'] ? $data['to_date'] : null,
			'branch_id'       => $data['branch_id'] ? $data['branch_id'] : 0,
			'role_id'         => $data['role_id'] ? $data['role_id'] : 0,
			'added_by'  	  => $data['referral_doctor_id'] ? $data['referral_doctor_id'] : null,
			'confirmed_type'  => $data['patient_type'] ? $data['patient_type'] : null,
			'user_id'  	      => $data['user_id'] ? $data['user_id'] : null,

		);
		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
		if ($POST['date_range'] == 'today') {
			$startDate = date('Y-m-d 00:00:00');
			$endDate = date('Y-m-d 23:59:59');
		} elseif ($POST['date_range'] == 'yesterday') {
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}
		$POST['start_date'] = $startDate;
		$POST['end_date']   = $endDate;
		$report = $this->Report_master_model->doctor_reff_details($POST);
		$headers = [
			'Date',
			'Confirmation Date',
			'Source of Reference',
			'Requester Name',
			'Doctor Branch',
			'DR ID',
			'Requester Mobile Number',
			'Bank Name',
			'Bank Account Number',
			'IFSC Code',
			'Patient Name',
			'UHID',
			'Patient Contact Number',
			'Gender',
			'Address',
			'Referred to HIIMS',
			'Patient Type',
			'Clinic Visit',
			'Treatment Started',
			'Referral Advance Amount',
			'Referral Payment Status',
			'Total Order Amount',
			'Service Amount',
			'Product Amount',
			'Consultancy Amount',
			'Commission (%)',
			'Pending Commission Amount',
			'Pending Payment Status',
			'Alternate Contact Number',
			'Approximate Payment Amount',
			'Payment Image',
		];
		$savePath = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($savePath)) {
			mkdir($savePath, 0755, true);
		}

		$filename = 'doctor_referral_' . date('Y-m-d', strtotime($startDate)) . '_' . date('Y-m-d', strtotime($endDate)) . '.csv';
		$fullPath = $savePath . $filename;
		$output = fopen($fullPath, 'w');
		if ($output === false) {
			return [
				'status' => false,
				'message' => 'Unable to open file for writing.'
			];
		}
		fputcsv($output, $headers);

		if ($report) {
			$contactAccess = [275, 695, 837, 509, 1695, 2172];
			foreach ($report as $element) {
				$consultant = $product = $service = $treatment_start = 0;
				$patient_type = "---";
				if ($element['uhid']) {
					$treatment_start = 1;
					if ($element['appointment_patient_id']) {
						$patient_type = "OPD";
					} elseif ($element['pt_patient_type'] == "ipd") {
						$patient_type = "IPD";
					} elseif ($element['pt_patient_type'] == "day_care") {
						$patient_type = "DAY CARE";
					}
				}

				$advanceAmountStatus = $element['advance_amount'] ? $element['advance_amount_status'] : '';
				$pendingAmountStatus = $element['pending_amount'] ? $element['pending_amount_status'] : '';
				$sourceOfReference = ($element['source_of_reference']) ? ucwords(trim(str_replace('_', ' ', $element['source_of_reference']))) : '';
				$totalAmount = $element['service_price'] + $element['product_price'] + $element['consultant_price'];
				$commission = ($totalAmount) / 100 * 5;
				$payment_image = "";
				if (!empty($element['payment_image'])) {
					$payment_image = $element['is_aws'] == 'yes'
						? awsBucketUrl . 'referral_payment/' . $element['payment_image']
						: base_url('public/uploads/referral_payment/') . $element['payment_image'];
				}
				$value = [
					date("d-m-Y", strtotime($element['created_at'])),
					$element['registration_date'],
					$sourceOfReference,
					$element['name'],
					$element['docBranch'],
					$element['emp_id'],
					$element['doctornumber'],
					$element['bank_name'],
					$element['account_number'],
					$element['ifsc_code'],
					$element['patient_name'],
					$element['uhid'],
					(in_array($POST['user_id'], $contactAccess)) ? $element['contact_number'] : '-----------',
					$element['gender'],
					$element['address'],
					($element['confirm_branch_name']) ? $element['confirm_branch_name'] : $element['clinicName'],
					$patient_type,
					($element['status'] == 'confirmed') ? 1 : 0,
					$treatment_start,
					$element['advance_amount'],
					$advanceAmountStatus,
					$totalAmount,
					$element['service_price'],
					$element['product_price'],
					$element['consultant_price'],
					$commission,
					$element['pending_amount'],
					$pendingAmountStatus,
					(in_array($POST['user_id'], $contactAccess)) ? $element['alternate_number'] : '-----------',
					$element['payment_amount'],
					$payment_image
				];
				fputcsv($output, $value);
			}
		}

		fclose($output);
		return [
			'status' => true,
			'message' => 'Patient Register Report generated successfully.',
			'filename' => $filename,
			'filepath' => $fullPath
		];
	}

	function js_health_card_issued($POST = [], $crone = 0)
	{
		//if(true){
		if ($crone) {
			goto runCroneForDownload;
		}
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
		$this->load->model('Arogya_model');
		$reportData = $this->Arogya_model->jsHealthCardIssue($POST, true);
		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'js_health_card_issued',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
				'uhid'         => $POST['uhid'] ? $POST['uhid'] : null
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}

		runCroneForDownload:
		//$POST = $_POST;
		return $this->generateJsCardIssuedCSV($POST);
	}

	function generateJsCardIssuedCSV($POST)
	{	
		
		// $POST['start_date'] = date("Y-m-d 00:00:00", $_POST['start_date']);
		// $POST['end_date']   = date("Y-m-t 23:59:59", $_POST['end_date']);
		// $POST['report_value'] = $POST['type'];

		$POST['start_date'] = $POST['from_date'] ?? null;
		$POST['end_date'] = $POST['to_date'] ?? null;
		$POST['date_range'] = $POST['report_date'] ?? null;

		$cardIssue = $this->Arogya_model->jsHealthCardIssue($POST);
		if ($cardIssue) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = "JS_Health_Card_Assign_{$POST['start_date']}_{$POST['end_date']}.csv";
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}
			$headers = ['Branch', 'Patient Name', 'UHID', 'Card No.', 'Assign Date', 'Patient Type', 'Refer by', 'Refer to', 'Earned Points', 'Redeem Points', 'Remaning Points', 'New Branch Name', 'Branch Code', 'Branch State'];
			fputcsv($output, $headers);
			foreach ($cardIssue as $key => $value) {

				$patientType = "New";
				if($value->refer_to){
					$patientType = 'referral';
				}elseif($value->refer_by){
					$patientType = 'referre';
				}

				fputcsv($output, [
					$value->branchName,
					$value->patientName,
					$value->uhid,
					$value->card,
					date('Y-m-d H:i', strtotime($value->assign_date)),
					$patientType,
					$value->refer_by,
					$value->refer_to,
					$value->redeem ?? 0,
					$value->earned ?? 0,
					$value->coins ?? 0,
					$value->new_branch_name,
					$value->branch_code,
					$value->branch_state,
				]);
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'JS Health Card Issued Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		}
	}

	/* diagnostic Services */

	function diagnosticServiceSummary($POST = [], $crone = 0)
	{
		if ($crone) {
			goto runCroneForDownload;
		}
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
		$this->load->model(['DiagnosticServices_model' => 'dsModel']);
		$reportData = $this->dsModel->diagnosticServiceSummary($POST, true);
		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'diagnostic_service_summary',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
				'uhid'         => $POST['uhid'] ? $POST['uhid'] : null
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}

		runCroneForDownload:
		return $this->generateDSsummaryCSV($POST);
	}

	function generateDSsummaryCSV($POST)
	{
		$POST['start_date'] = $POST['from_date'] ?? null;
		$POST['end_date'] = $POST['to_date'] ?? null;
		$POST['date_range'] = $POST['report_date'] ?? null;
		$this->load->model(['DiagnosticServices_model' => 'dsModel']);
		$diagnostic = $this->dsModel->diagnosticServiceSummary($POST);
		if ($diagnostic) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = "Diagnostic_Service_Summary_{$POST['start_date']}_{$POST['end_date']}.csv";
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}
			$headers = ['Branch', 'Patient Name', 'UHID', 'Patient Admit', 'Qty', 'Amount', 'Payment', 'Added By', 'Create Date', 'New Branch Name', "Branch Code", 'Branch State'];
			fputcsv($output, $headers);
			foreach ($diagnostic as $key => $value) {
				fputcsv($output, [
					$value->branchName,
					$value->patient,
					$value->uhid,
					$value->patient_admit,
					$value->quantity,
					$value->final_amount ?? 0,
					$value->payment ?? 'N/A',
					$value->addedByName ?? 'N/A',
					date('Y-m-d H:i', strtotime($value->created_at)),
					$value->new_branch_name,
					$value->branch_code,
					$value->branch_state,
				]);
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'Diagnostic Services Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		}
	}

	/* js health card */

	function healthPointTxnSummary($POST = [], $crone = 0)
	{
		if(_allSession('id') == $this->debbug ){
			if($crone = true){
				goto runCroneForDownload;
			}
		}else{
			if ($crone) {
				goto runCroneForDownload;
			}
		}
		
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
		if ($POST['month'] < 10) {
			$POST['month'] = "0{$POST['month']}";
		}

		$POST['date_range'] = 'date_range';
		$timestamp = strtotime("{$POST['year']}-{$POST['month']}-01");
		$POST['start_date'] = date("Y-m-d 00:00:00", $timestamp);
		$POST['end_date']   = date("Y-m-t 23:59:59", $timestamp);
		$POST['report_value'] = $POST['type'];
		$this->load->model('Arogya_model');
		$reportData = $this->Arogya_model->healthPointTxn($POST, true);
		if ($reportData > 0) {
			$queryParams = [
				'report_type'  => 'JS_Health_Card_Month',
				'user_id'  => $userID,
				'role_id'  => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'] ? $POST['date_range'] : null,
				'report_value'  => $POST['type'],
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}

		runCroneForDownload:
		if(_allSession('id') == $this->debbug ){
			$POST = $_POST;
			$POST['user_id'] = 509;
		}
		return $this->generateHealthCardCSV($POST);
	}

	function generateHealthCardCSV($POST)
	{

		if(isset($POST['user_id']) && $POST['user_id'] == $this->debbug ){
			$month = $POST['month'];
			$year  = $POST['year'];
			$created = strtotime("{$year}-{$month}-01");
			$POST['start_date'] = date("Y-m-d 00:00:00", $created);
			$POST['end_date']   = date("Y-m-t 23:59:59", $created);
			$POST['report_value'] = $POST['type'];
		}else{
			$POST['start_date'] = $POST['from_date'] ?? null;
			$POST['end_date'] = $POST['to_date'] ?? null;
			$POST['date_range'] = $POST['report_date'] ?? null;
			$POST['start_date'] = date("Y-m-d 00:00:00", strtotime($POST['start_date']));
			$POST['end_date']   = date("Y-m-d 23:59:59", strtotime($POST['end_date']));
		}
		
		$this->load->model('Arogya_model');
		$TXN = $this->Arogya_model->healthPointTxn($POST);
		if ($TXN) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}
			$filename = "{$POST['report_type']}_" . date('F', strtotime($POST['start_date'])) . "_{$POST['report_value']}_" . time() . ".csv";
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}


			$POST['filename'] = $filename;
			$POST['fullPath'] = $fullPath;

			if (in_array($POST['report_value'], ['month', 'day'])) {
				usort($TXN, function ($a, $b) {
					return strtotime($a->orderDate) - strtotime($b->orderDate);
				});
				if ($POST['report_value'] == 'month') {
					return $this->generateJSHealthByMonth($TXN, $POST, $output);
				} else {
					return $this->generateJSHealthByDay($TXN, $POST, $output);
				}
			} else {
				return $this->JSHealthCardSegregation($TXN, $POST, $output);
			}
		}
	}

	function JSHealthCardSegregation($TXN, $POST, $output)
	{
		$POST = $POST;
		$groupingUhid = [];
		if ($TXN) {
			foreach ($TXN as $key => $value) {
				$groupingUhid[$value['uhid']][] = $value;
			}
			$singleRows = [];
			$i =0;

			$headers = [ 'Date', 'Time', 'Month', 'UHID', 'Patient Name', 'Mobile No', 'Health card no.', 'Original Patient Role', 'Transaction Role', 'Referral From', 'Referral To', 
							'Point Flow', 'Activity Reason', 'Order No.', 'Points', 'Expiry Date', 'Balance Points', 'Branch', 'Is Refund', 'New Branch Name', 'Branch Code', 'Branch State'];
			fputcsv($output, $headers);
			foreach($groupingUhid as $key => $value){
				$balance = (int) (($value[0]['balance_points'])? $value[0]['balance_points']: 0);
				foreach($value as $subChild => $subValue){
					
					$sourceExplode = explode('_', $subValue['slug_type']);
					$created = strtotime($subValue['created_at']);
					$expireDate = ($subValue['slug_type'] != 'expired_to')? strtotime("+46 days", strtotime($subValue['created_at'])): $subValue['created_at'];
					$isRefund = ( $subValue['delivery_status'] == 'cancelled' || !empty($subValue['refundId']) )? 'Yes': 'NO';
					$nameConsultant = ($subValue['slug_type'] == 'consultant_to')?' (Welcome Points) ': '';

					

					if($subValue['refferTo'] !== $subValue['orderUHID'] && in_array($subValue['slug_type'], ['product_by', 'service_by']) ){
						$subValue['refferTo'] = $subValue['orderUHID']??'';
					}

					if(($subValue['refferBy'] && $subValue['refferTo']) || ($subValue['refferTo'] && !$subValue['refferBy'] && $subValue['orderUHID']) ){
						$subValue['Transaction_Role'] = 'REFERRAL';
					}

					if($subValue['entry'] == 'credit'){
						$balance += $subValue['coins'];
					}else{
						$balance -= $subValue['coins'];
					}


					$singleRows[$i]['date']           = date('d-m-Y H:i', $created);
					$singleRows[$i]['Time']           = date('H:i:s', $created);
					$singleRows[$i]['Month']          = date('M', $created);
					$singleRows[$i]['uhid']           = $subValue['uhid'];
					$singleRows[$i]['name']           = $subValue['patient'];
					$singleRows[$i]['mobile']         = $subValue['contact_number'];
					$singleRows[$i]['card']           = $subValue['card'];
					$singleRows[$i]['orgPatientRole'] = $subValue['Original_Patient_Role'];
					$singleRows[$i]['patient_type']   = $subValue['Transaction_Role'];
					$singleRows[$i]['referr_by']      = ($subValue['refferBy']) ? $subValue['refferBy'] : '--';
					$singleRows[$i]['referr_to']      = ($subValue['refferTo']) ? $subValue['refferTo'] : '--';
					$singleRows[$i]['entry']          = (!isset($subValue['notValid'])) ? (($subValue['entry'] == 'credit') ? 'Earn' : 'Redeem') : 'Registration';
					$singleRows[$i]['slug_type']      = ucfirst(($sourceExplode[0] ?? '')) . $nameConsultant;
					$singleRows[$i]['order_id']       = $subValue['order_id'];

					$singleRows[$i]['coins']          = $subValue['coins'];
					$singleRows[$i]['expireDate']     = (!isset($subValue['notValid'])) ? date('d-m-Y', $expireDate): '--';
					$singleRows[$i]['balance']        = $balance;      
					$singleRows[$i]['branch']         = (!$subValue['branchName'] && $subValue['slug_type'] == 'radiology_to' )?'Chandan Lab': $subValue['branchName'];
					$singleRows[$i]['isRefund']       = $isRefund;
					$singleRows[$i]['new_branch_name']    = (!$subValue['new_branch_name'] && $subValue['slug_type'] == 'radiology_to' )?'Chandan Lab': $subValue['new_branch_name'];
					$singleRows[$i]['branch_code']    = (!$subValue['branch_code'] && $subValue['slug_type'] == 'radiology_to' )?'Chandan Lab': $subValue['branch_code'];
					$singleRows[$i]['branch_state']    = (!$subValue['branch_state'] && $subValue['slug_type'] == 'radiology_to' )?'Chandan Lab': $subValue['branch_state'];
					$row = $singleRows[$i];
					$i++;
					fputcsv($output, $row);
				}
			}
			if(isset($POST['user_id']) && $POST['user_id'] == $this->debbug  ){
				//pre($singleRows);die;
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'JS Health Card Report generated successfully.',
				'filename' => $POST['filename'],
				'filepath' => $POST['fullPath']
			];
		}
	}

	function generateJSHealthByDay($TXN, $POST, $output)
	{
		$excel = $data = [];

		foreach ($TXN as $key => $value) {
			$dayWise = date('Y-m-d', strtotime($value->orderDate));
			$data[$value->uhid][$dayWise][] = $value;
		}

		foreach ($data as $uhid => $days) {

			$carry_forward = $i = 0;
			foreach ($days as $date => $transactions) {
				$Redeem = $Today_Earned = 0;
				foreach ($transactions as $txn) {
					if ($i == 0) {
						$last_month = $txn->previews_points ?? 0;
						$carry_forward = $last_month;
					} else {
						$last_month = 0;
					}
					if ($txn->entry == 'credit') {
						$Today_Earned += $txn->coins;
					}

					if ($txn->entry == 'debit') {
						$Redeem += $txn->coins;
					}
					$excel[$uhid][$date]['Month'] = date('F', strtotime($date));
					$excel[$uhid][$date]['Date'] = date('d', strtotime($date));
					$excel[$uhid][$date]['Branch'] = $txn->branchName;
					$excel[$uhid][$date]['New_Branch_Name'] = $txn->new_branch_name;
					$excel[$uhid][$date]['Branch_Code'] = $txn->branch_code;
					$excel[$uhid][$date]['Branch_State'] = $txn->branch_state;
					$excel[$uhid][$date]['UHID'] = $txn->uhid;
					$excel[$uhid][$date]['Patient_Name'] = $txn->patientName;

					$excel[$uhid][$date]['JS_Health_Card'] = $txn->card;
					$excel[$uhid][$date]['Patient_Type'] = ($txn->creditPoints > 0) ? 'Old' : 'New';
					$excel[$uhid][$date]['By_Referral'] = $txn->byReferral;
					$excel[$uhid][$date]['Close_Balance_Last_Month'] = $last_month;
				}
				$total = $carry_forward + $Today_Earned;
				$remaining = $total - $Redeem;
				$excel[$uhid][$date]['Carry_Forw_Same_Month'] = (!$i) ? 0 : $carry_forward;
				$excel[$uhid][$date]['Today_Earned'] = $Today_Earned;
				$excel[$uhid][$date]['Today_Points'] = $total;
				$excel[$uhid][$date]['Redeem'] = $Redeem;
				$excel[$uhid][$date]['Remaning_In_Same_Month'] = $remaining;
				$excel[$uhid][$date]['Closer_Remaing_Points_For_Next_Month'] = 0;
				if ($i == count($days) - 1) {
					$excel[$uhid][$date]['Closer_Remaing_Points_For_Next_Month'] = $remaining;
				}
				$carry_forward = $remaining;
				$i++;
			}
		}
		$headers = ['Month', 'Date', 'Branch', 'UHID', 'Patient Name', 'JS Health Card', 'Patient Type', 'By Referral', 'Close Balance Last Month', 'Carry Forw Same Month', 'Today Earned', 'Today Total Points', 'Redeem', 'Remaining In Same Month', 'Closer Remaining Points For Next Month', 'New Branch Name', 'Branch Code', 'Branch State'];
		fputcsv($output, $headers);
		$excelData = [];
		foreach ($excel as $key => $value) {
			foreach ($value as $child => $childValue) {
				$row = [
					$childValue['Month'],
					$childValue['Date'],
					$childValue['Branch'],
					$childValue['UHID'],
					$childValue['Patient Name'],
					$childValue['JS_Health_Card'],
					$childValue['Patient_Type'],
					$childValue['By_Referral'],
					$childValue['Close_Balance_Last_Month'],
					$childValue['Carry_Forw_Same_Month'],
					$childValue['Today_Earned'],
					$childValue['Today_Points'],
					$childValue['Redeem'],
					$childValue['Remaning_In_Same_Month'],
					$childValue['Closer_Remaing_Points_For_Next_Month'],
					$childValue['New_Branch_Name'],
					$childValue['Branch_Code'],
					$childValue['Branch_State'],
				];
				fputcsv($output, $row);
			}
		}
		fclose($output);
		return [
			'status' => true,
			'message' => 'JS Health Card Report generated successfully.',
			'filename' => $POST['filename'],
			'filepath' => $POST['fullPath']
		];
	}

	function generateJSHealthByMonth($TXN, $POST, $output)
	{
		foreach ($TXN as $key => $value) {
			$data[$value->uhid][] = $value;
		}

		$excel = [];
		foreach ($data as $key => $parent) {
			$pointRedeem = $returnPoints = $pointEarn   = 0;
			$orderDate = $parent[0]->orderDate;
			foreach ($parent as $childKey => $value) {
				$excel[$key]['Month']         = date('F', strtotime($POST['start_date']));
				$excel[$key]['Branch']        = $value->branchName;
				$excel[$key]['New_Branch_Name']        = $value->new_branch_name;
				$excel[$key]['Branch_Code']        = $value->branch_code;
				$excel[$key]['Branch_State']        = $value->branch_state;
				$excel[$key]['UHID']          = $value->uhid;
				$excel[$key]['patientName']   = $value->patientName;
				$excel[$key]['contact_number']   = $value->contact_number;
				$excel[$key]['jsHealthCard']  = $value->card;
				$excel[$key]['byReferral']    = $value->byReferral;
				$excel[$key]['PreviewPoints'] = $value->previews_points;
				$excel[$key]['creditPoints'] = ($value->creditPoints > 0) ? 'Old' : 'New';
				if ($value->entry == 'credit') {
					$pointEarn += $value->coins;
				}
				$excel[$key]['pointEran'] = $pointEarn;
				$excel[$key]['totalPoints'] = ($value->previews_points ?? 0) +  $pointEarn;
				if ($value->entry == 'debit') {
					$pointRedeem += $value->coins;
				}
				if ($value->entry == 'debit' && $value->order_status) {
					$returnPoints += $value->coins;
				}
				$excel[$key]['pointsRedeem'] = $pointRedeem;
				$excel[$key]['closing'] = $excel[$key]['totalPoints'] - $excel[$key]['pointsRedeem'];
				$excel[$key]['return']  = ($returnPoints > 0) ? 'Yes' : 'No';
			}
		}

		$headers = ['Month', 'Hospital/Day care/Clinic type', 'UHID', 'Patient Name', 'JS Health card no.', 'Patient type', 'By Referral', 'Previous Month Remaining Points', 'Points Earned in same month', 'Total points', 'Points Redeemed', 'Pending / Closing Points', 'Refund', 'New Branch Name', 'Branch Code', 'Branch State',];

		$includeContact = in_array($POST['user_id'], [2041, 509]);
		if ($includeContact) {
			$cardIndex = array_search('JS Health card no.', $headers);
			if ($cardIndex) {
				array_splice($headers, $cardIndex, 0, ['Contact No.']);
			}
		}
		fputcsv($output, $headers);
		$excelData = array_values($excel);
		foreach ($excelData as $key => $value) {
			$row = [
				$value['Month'],
				$value['Branch'],
				$value['UHID'],
				$value['patientName'],
				$value['jsHealthCard'],
				$value['creditPoints'],
				$value['byReferral'],
				$value['PreviewPoints'] ?? 0,
				$value['pointEran'] ?? 0,
				$value['totalPoints'] ?? 0,
				$value['pointsRedeem'] ?? 0,
				$value['closing'] ?? 0,
				$value['return'],
				$value['New_Branch_Name'],
				$value['Branch_Code'],
				$value['Branch_State'],
			];
			if ($includeContact) {
				array_splice($row, 4, 0, $value['contact_number']);
			}
			fputcsv($output, $row);
		}
		fclose($output);
		return [
			'status' => true,
			'message' => 'JS Health Card Report generated successfully.',
			'filename' => $POST['filename'],
			'filepath' => $POST['fullPath']
		];
	}

	function JSHealthCardSegregationoLD($TXN, $POST, $output)
	{
		$POST = $POST;
		$groupingUhid = [];
		if ($TXN) {
			foreach ($TXN as $key => $value) {
				$groupingUhid[$value['uhid']][] = $value;
			}
			$singleRows = [];
			$i =0;
			$headers = ['Branch', 'UHID', 'JS Health Card', 'Order ID', 'Patient Type', 'Reffer By', 'Reffer To', 'Point Flow', 'Source', 'Points', 'Is Refund', 'Date', 'Time', 'Month', 'Expiry date'];
			fputcsv($output, $headers);
			foreach($groupingUhid as $key => $value){
				foreach($value as $subChild => $subValue){
					
					$referrBY    = ($subValue['refferId'] && $subValue['refferUHID'] )?$subValue['refferUHID']: '';
					
					$sourceExplode = explode('_', $subValue['slug_type']);
					$created = strtotime($subValue['created_at']);
					$expireDate = strtotime("+46 days", strtotime($subValue['created_at']));

					$referral = (strContains($subValue['slug_type'], '_by') && $subValue['uhid'] !== $subValue['orderUHID']) ? $subValue['orderUHID'] : '';

					$isRefund = ( $subValue['delivery_status'] == 'cancelled' || !empty($subValue['refundId']) )? 'Yes': 'NO';


					if (($referral && !$referrBY) || ($referral && $referral)) {
						$patientType = 'Referral';
					} elseif ($referrBY) {
						$patientType = 'Referee';
					} else {
						$patientType = 'New';
					}

					if($patientType == 'New'  ){
						$referrBY = ($subValue['refereeBy'])? $subValue['refereeBy'] : '';
						if($referrBY){
							$patientType = 'Referee';
						}
						if($subArray['created_at'] >= $subArray['referralCreated']){
							$referral = ($subValue['referralTo'])? $subValue['referralTo']: '';
							if($referral){
								$patientType = 'Referral';
							}
							if($referral && $subValue['slug_type'] == 'consultant_to' ){
								$patientType = 'Referee';
							}
						}
					}

					$nameConsultant = ($subValue['slug_type'] == 'consultant_to' && ($patientType == 'Referee' || ($referrBY && $referral)) )?' (Welcome Points) ': '';

					if($patientType == 'Referee'){
						$referral = "";
					}

					$singleRows[$i]['branch']       = (!$subValue['branchName'] && $subValue['slug_type'] == 'radiology_to' )?'Chandan Lab': $subValue['branchName'];
					$singleRows[$i]['uhid']         = $subValue['uhid'];
					$singleRows[$i]['card']         = $subValue['card'];
					$singleRows[$i]['order_id']     = $subValue['order_id'];
					$singleRows[$i]['patient_type'] =  $patientType;
					$singleRows[$i]['referr_by']    = ($referrBY) ? $referrBY : '--';
					$singleRows[$i]['referr_to']    = ($referral) ? $referral : '--';
					$singleRows[$i]['entry']        =  ($subValue['entry'] == 'credit') ? 'Earn' : 'Redeem';
					$singleRows[$i]['slug_type']    =  ucfirst(($sourceExplode[0] ?? '')) . $nameConsultant;
					$singleRows[$i]['coins']        = $subValue['coins'];
					$singleRows[$i]['isRefund']     = $isRefund;
					$singleRows[$i]['date']         = date('d-m-Y', $created);
					$singleRows[$i]['Time']         = date('H:i:s', $created);
					$singleRows[$i]['Month']        = date('M', $created);
					$singleRows[$i]['expireDate']   = date('d-m-Y', $expireDate);

					// if(isset($redeemType[$subValue['uhid']][0]) && $redeemType[$subValue['uhid']][0] !=  $singleRows[$i]['referr_to'] && $redeemType[$subValue['uhid']][0] !== 'New' ){
					// 	$singleRows[$i]['patient_type'] = $redeemType[$subValue['uhid']][0];
					// }

						

					$row = $singleRows[$i];
					$i++;
					fputcsv($output, $row);
				}
			}
			//pre($singleRows);die;
			fclose($output);
			return [
				'status' => true,
				'message' => 'JS Health Card Report generated successfully.',
				'filename' => $POST['filename'],
				'filepath' => $POST['fullPath']
			];
		}
	}

	function draft_billing_master_queue()
	{
		try {
			$userGroupID    = _allSession('group_id');
			$userID         = _allSession('id');
			$POST = _htmlSpecial($_POST);
			$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];

			// Removed the second parameter (true) that was passed
			$reportData = $this->Report_master_model->draft_billing_master($POST,true);

			if ($reportData) {
				$queryParams = [
					'report_type' => 'draft_billing_master_report',
					'user_id'     => $userID,
					'role_id'     => $userGroupID,
					'branch_id'   => isset($_POST['branch_id']) ? $_POST['branch_id'] : 0,
					'uhid'        => isset($_POST['uhid']) ? $_POST['uhid'] : null,
					'to_date'     => $POST['end_date'],
					'from_date'   => $POST['start_date'],
					'report_date' => 'date_range'
				];
				$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
				if ($checkQueue == 0) {
					$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
					redirect('admin/masterReport/index');
				}
				$this->Report_master_model->addReportQueue($queryParams);
				$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			} else {
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/masterReport/index');
			}
		} catch (Exception $e) {
			customLogFile($e->getMessage());
		}
	}
	function draft_billing_master_report($data)
	{
		try {
			$POST = array(
				'uhid'        => isset($data['uhid']) ? $data['uhid'] : null,
				'start_date'  => isset($data['from_date']) ? $data['from_date'] : null,
				'end_date'    => isset($data['to_date']) ? $data['to_date'] : null,
				'branch_id'   => isset($data['branch_id']) ? $data['branch_id'] : 0,
				'role_id'     => isset($data['role_id']) ? $data['role_id'] : 0,
				'user_id'     => isset($data['user_id']) ? $data['user_id'] : null,
			);
			if (empty($POST['start_date']) || empty($POST['end_date'])) {
				return [
					'status' => false,
					'message' => 'Start date and end date are required'
				];
			}
			$result = $this->Report_master_model->draft_billing_master($POST);
			if (empty($result)) {
				return [
					'status' => false,
					'message' => 'No data found'
				];
			}
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				if (!mkdir($savePath, 0777, true)) {
					return [
						'status' => false,
						'message' => 'Directory creation failed'
					];
				}
			}
			$filename = 'draft_billing_master_report_' .
				date('Y-m-d', strtotime($POST['start_date'])) .
				'_to_' .
				date('Y-m-d', strtotime($POST['end_date'])) .
				'.csv';

			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if (!$output) {
				return [
					'status' => false,
					'message' => 'Unable to create CSV file'
				];
			}
			fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
			$headings = [
				'Patient Name',
				'UHID',
				'Branch',
				'Admission Date',
				'Discharge Date',
				'Type',
				'Package Amount',
				'Wallet Amount End Day Of Month',
				'Draft Billing Amount',
				'New Branch Name',
				'Branch Code',
				'Branch State',
			];

			fputcsv($output, $headings);
			foreach ($result as $row) {
				fputcsv($output, [
					$row['patientName'] ?? '',
					$row['patient_uhid'] ?? '',
					$row['branchName'] ?? '',
					!empty($row['admissionDate']) ? date('d-m-Y', strtotime($row['admissionDate'])) : '---',
					!empty($row['dischargeDate']) ? date('d-m-Y', strtotime($row['dischargeDate'])) : '---',
					$row['type'] ?? '---',
					number_format($row['deposit'] ?? 0, 2),
					number_format($row['wallet_amount_end_day'] ?? 0, 2),
					number_format($row['draft_billing_amount'] ?? 0, 2),
					$row['new_branch_name'] ?? '',
					$row['branch_code'] ?? '',
					$row['branch_state'] ?? '',
				]);
			}
			fclose($output);
			if (!file_exists($fullPath)) {
				return [
					'status' => false,
					'message' => 'CSV file not generated'
				];
			}
			return [
				'status' => true,
				'message' => 'CSV generated successfully',
				'filename' => $filename,
				'filepath' => $fullPath,
				'total_records' => count($result)
			];
		} catch (Exception $e) {
			customLogFile($e->getMessage());
			return [
				'status' => false,
				'message' => 'Error: ' . $e->getMessage()
			];
		}
	}

	// Queue function for updated report
	function patient_wallet_report_jeenasikho_updated_queue()
	{
		$userGroupID = $this->session->userdata('group_id');
		$userID = $this->session->userdata('id');

		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'reportName' => $this->input->post('report_name') ? $this->input->post('report_name') : null,
			'date_range' => html_escape($this->input->post('date_range')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'user_id' => $userID
		);

		$totalPatient = $this->Wallet_model->getPatientPackageReport_updated_count($params);

		if ($totalPatient > 0) {
			$queryParams = [
				'report_type' => 'jeena_sikho_wallet_report_updated',
				'user_id' => $userID,
				'role_id' => $userGroupID,
				'branch_id' => $params['branch_id'] ? $params['branch_id'] : 0,
				'uhid' => $params['uhid'] ? $params['uhid'] : null,
				'report_value' => $params['reportName'] ? json_encode($params['reportName'], true) : null,
				'to_date' => $params['end_date'] ? $params['end_date'] : null,
				'from_date' => $params['start_date'] ? $params['start_date'] : null,
				'report_date' => $params['date_range'] ? $params['date_range'] : null,
			];

			$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue. Please wait for download link, it may take 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report is in queue. Please wait for download link, it may take 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with different date');
			redirect('admin/masterReport/index');
		}
	}
	function patient_wallet_report_jeenasikho_updated($data)
	{
		$params = array(
			'uhid' => $data['uhid'] ?? null,
			'reportName' => isset($data['report_value']) ? json_decode($data['report_value'], true) : null,
			'date_range' => $data['report_date'] ?? null,
			'start_date' => $data['from_date'] ?? null,
			'end_date' => $data['to_date'] ?? null,
			'branch_id' => $data['branch_id'] ?? 0,
			'user_id' => $data['user_id'] ?? null
		);

		$result = $this->Wallet_model->getPatientPackageReportUpdated($params);
		if (empty($result)) {
			return [
				'status' => false,
				'message' => 'No data available for export.'
			];
		}

		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');

		// Column headers
		$excelColumnName = [
			'Patient Name',
			'Patient UHID',
			'Branch User',
			'Wallet Refill Branch',
			'Purchase Medicine Branch',
			'Paid Amount',
			'Remaining Amount',
			'Month End Remaining',
			'Order Price',
			'Goods/Services',
			'Join Date',
			'Expire Date',
			'Status',
			'Refund Amount',
			'Refund Status',
			'Refund Reason'
		];

		$excelData = [];
		foreach ($result as $value) {
			$row = [
				$value->patient_name ?? '--',
				$value->patient_uhid ?? '--',
				$value->branch_user ?? '--',
				$value->wallet_refill_branch ?? '--',
				$value->purchase_medicine_branch ?? '--',
				number_format((float)($value->paid_amount ?? 0), 2),
				($value->refund_amount)?0:number_format((float)($value->remaining_amount ?? 0), 2),
				($value->refund_amount)?0:number_format((float)($value->month_end_remaining ?? 0), 2),
				number_format((float)($value->order_price ?? 0), 2),
				$value->goods_services ?? '--',
				date('Y-m-d', strtotime($value->join_date ?? $value->transaction_date ?? 'now')),
				date('Y-m-d', strtotime($value->expire_date ?? 'now')),
				($value->status == 1 ? 'Active' : ($value->status == 0 ? 'Inactive' : 'Expired')),
				number_format((float)($value->refund_amount ?? 0), 2),
				$value->refund_status ?? '--',
				$value->refund_reason ?? '--'
			];
			$excelData[] = $row;
		}

		$reportDir = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($reportDir)) {
			mkdir($reportDir, 0777, true);
		}

		$filename = 'Jeena_Sikho_Updated_Wallet_Report_' . date('Y-m-d') . '_' . date('Y-m-d_H-i-s') . '.csv';
		$filepath = $reportDir . $filename;

		$file = fopen($filepath, 'w');
		if ($file === false) {
			return [
				'status' => false,
				'message' => 'Unable to create report file.'
			];
		}
		fputs($file, "\xEF\xBB\xBF");
		fputcsv($file, $excelColumnName);

		foreach ($excelData as $row) {
			fputcsv($file, $row);
		}
		fclose($file);
		return [
			'status' => true,
			'message' => 'Report generated successfully.',
			'filename' => $filename,
			'filepath' => $filepath,
			'total_records' => count($excelData)
		];
	}
	function patient_wise_payment_detail_report_queue()
	{
		$userGroupID = $this->session->userdata('group_id');
		$userID = $this->session->userdata('id');
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'phone_number' => html_escape($this->input->post('contact_number')),
			'reportName' => $this->input->post('report_name') ? $this->input->post('report_name') : null,
		);
		$reportData = $this->Report_master_model->getPatientWisePaymentDetailCount($params);
		$totalPatient = count($reportData);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type' => 'Patient_Wise_Payment_Detail_Report',
				'user_id' => $userID,
				'role_id' => $userGroupID,
				'branch_id' => $params['branch_id'] ? $params['branch_id'] : 0,
				'uhid' => $params['uhid'] ? $params['uhid'] : null,
				'report_value' => $params['reportName'] ? json_encode($params['reportName'], true) : null,
				'to_date' => $params['end_date'] ? $params['end_date'] : null,
				'from_date' => $params['start_date'] ? $params['start_date'] : null,
				'report_date' => $params['report_date'] ? $params['report_date'] : null,
				'phone_number' => $params['phone_number'] ? $params['phone_number'] : null,
			];
			$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue. Please wait for download link, it may take 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report is in queue. Please wait for download link, it may take 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with different date');
			redirect('admin/masterReport/index');
		}
	}
	function patient_wise_payment_detail_report($data)
	{
		$params = array(
			'uhid' => $data['uhid'] ?? null,
			'reportName' => isset($data['report_value']) ? json_decode($data['report_value'], true) : null,
			'date_range' => $data['report_date'] ?? null,
			'start_date' => $data['from_date'] ?? null,
			'end_date' => $data['to_date'] ?? null,
			'branch_id' => $data['branch_id'] ?? 0,
			'phone_number' => $data['phone_number'] ?? null,
			'user_id' => $data['user_id'] ?? null
		);
		$name = 'patient_wise_payment_detail_report';
		$result = $this->Report_master_model->getPatientWisePaymentDetailReport($params);
		if (empty($result)) {
			return [
				'status'  => false,
				'message' => 'No data available for export.'
			];
		}
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '-1');
		$excelColumnName = [
			'Patient Name',
			'Patient UHID',
			'Branch User',
			'Wallet Refill Branch',
			'Purchase Medicine Branch',
			'Paid Amount',
			'Transaction Type',
			'Deposit Date',
			'Expire',
			'Status',
			'Refund Amount',
			'Refund Status',
			'Refund Reason',
		];

		$excelData = [];
		foreach ($result as $key => $value) {
			$transaction_type = $value->transaction_type;
			if(strtoupper($transaction_type) == 'REFILL') {
				$transaction_type = 'Credit';
			} else if(strtoupper($transaction_type) == 'PURCHASE') {
				$transaction_type = 'Debit';
			} else{
				$transaction_type = 'Refund';
			}

			$row = [
				$value->patient_name ?? '--',
				$value->patient_id ?? '--',
				$value->branch_user ?? '--',
				$value->wallet_refill_branch ?? '--',
				$value->purchase_medicine_branch ?? '--',
				number_format($value->deposit_amount ?? 0, 2),
				$transaction_type,
				date('d-m-Y H:i:s', strtotime($value->deposit_date)),
				!empty($value->expire_date) ? date('d-m-Y', strtotime($value->expire_date)) : '--',
				($value->wallet_status == 1 ? 'Active' : ($value->wallet_status == 0 ? 'Inactive' : 'Expired')),
				number_format($value->refund_amount ?? 0, 2),
				$value->refund_status ?? 'N/A',
				$value->refund_reason ?? '--',
			];

			$excelData[] = $row;
		}
		$reportDir = FCPATH . 'public/uploads/report_queue/';
		if (!is_dir($reportDir)) {
			mkdir($reportDir, 0777, true);
		}
		$filename = $name . '_' . date('Y-m-d_H-i-s') . '.csv';
		$filepath = $reportDir . $filename;
		$file = fopen($filepath, 'w');
		fputs($file, "\xEF\xBB\xBF");
		fputcsv($file, $excelColumnName);
		foreach ($excelData as $row) {
			fputcsv($file, $row);
		}
		fclose($file);
		return [
			'status' => true,
			'message' => 'CSV report generated successfully.',
			'filename' => $filename
		];
	}

	public function daily_cash_deposit_report_export_queue() {
		$branch_id = $this->input->post('branch_id');
		$report_date = $this->input->post('report_date');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$this->load->model('Kra_Model');
		$totalRecord = $this->Kra_Model->get_daily_cash_list($branchId, ['date' => $date_range], true);
		if($totalRecord <= 0) {
			_setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
		}

		$queryParams = [
			'report_type'  => 'daily_cash_deposit_report',
			'user_id'	   => $this->session->userdata('id'),
			'role_id'	   => $this->session->userdata('group_id'),
			'branch_id'	   => $branch_id,
			'report_date'  => $report_date,
			'from_date'    => $start_date,
			'to_date'      => $end_date
		];

		$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
		if ($checkQueue == 0) {
			_setAlert('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes', 1);
		}

		$this->Report_master_model->addReportQueue($queryParams);

		_setAlert('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes', 1);

	}

	public function daily_cash_deposit_report($data) 
	{
		$branchId = $data['branch_id'] ?? 0;
		$report_date = $data['report_date'] ?? null;
		$start_date = $data['from_date'] ?? null;
		$end_date = $data['to_date'] ?? null;

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$this->load->model('Kra_Model');
		$records = $this->Kra_Model->get_daily_cash_list($branchId, ['date' => $date_range]);

		// fixed filename as requested
		$filename = 'daily_cash_deposit_' . time() . '.csv';
		$filepath = FCPATH . 'public/uploads/report_queue/' . $filename;
		$file = fopen($filepath, 'w');

		$header = [
			'#',
			'Added By',
			'Collection',
			'Deposit',
			'Bank',
			'Deposit Date & Time',
			'Delay Reason',
			'Created At'
		];

		if ($branchId <= 0) {
			array_splice($header, 1, 0, 'Branch');
		}

		fputcsv($file, $header);

		foreach ($records as $key => $row) {

			$added_by = $row->added_by;

			if (in_array($row->added_by_id, [509, 111, 1094])) {
				$added_by = 'Super Admin';
			}

			$d = [
				$key + 1,
				$added_by,
				$row->collection,
				$row->deposit,
				$row->bank,
				date('d-m-Y h:i:s', strtotime($row->deposit_datetime)),
				$row->delay_reason,
				date('d-m-Y h:i:s', strtotime($row->created_at))
			];

			if ($branchId <= 0) {
				array_splice($d, 1, 0, ($row->branch_name ?: 'Admin'));
			}

			fputcsv($file, $d);
		}

		fclose($file);

		return [
			'status' => true,
			'message' => 'CSV generated successfully',
			'filename' => $filename
		];
	}

	public function patient_package_report_export_queue() {
		$branch_id = $this->input->post('branch_id');
		$report_date = $this->input->post('report_date');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$totalRecord = $this->Report_master_model->get_patient_package($branchId, ['date' => $date_range], true);
		if($totalRecord <= 0) {
			_setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
		}

		$queryParams = [
			'report_type'  => 'patient_package_report',
			'user_id'	   => $this->session->userdata('id'),
			'role_id'	   => $this->session->userdata('group_id'),
			'branch_id'	   => $branch_id,
			'report_date'  => $report_date,
			'from_date'    => $start_date,
			'to_date'      => $end_date
		];

		$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
		if ($checkQueue == 0) {
			_setAlert('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes', 1);
		}

		$this->Report_master_model->addReportQueue($queryParams);

		_setAlert('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes', 1);

	}

	// public function patient_package_report()
	public function patient_package_report($data)
	{
		$branchId = $data['branch_id'] ?? 0;
		$report_date = $data['report_date'] ?? null;
		$start_date = $data['from_date'] ?? null;
		$end_date = $data['to_date'] ?? null;

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$records = $this->Report_master_model->get_patient_package($branchId, ['date' => $date_range]);

		// pre($records);exit;

		// fixed filename as requested
		$filename = 'patient_package_report_' . time() . '.csv';
		$filepath = FCPATH . 'public/uploads/report_queue/' . $filename;
		$file = fopen($filepath, 'w');

		$header = [
			'#',
			'UHID',
			'Package Name',
			'Branch Name',
			'Patient Name',
			'Patient Type',
			'Patient Panel',
			'Package Updated',
			'Admission Date',
			'No. of Days',
			'Per Day Amount',
			'Package Amount',
			'Received Amount',
			'Wallet Pending Amount',
			'Wallet Current Amount',
			'Tentative Discharge Date',
			'Actual Discharge Date',
			'Bill Date',
			'Bill Amount',
			'New Branch Name',
			'Branch Code',
			'Branch State',
		];

		fputcsv($file, $header);

		foreach ($records as $key => $row) {

			$package_status = $row->package_status;
			
			$is_latest_package = ((int) $row->id === (int) $row->latest_package_id);
			$package_updated = $is_latest_package ? '' : 'Updated';

			$bill_date = $is_latest_package ? $row->bill_date : '';
			$bill_amount = $is_latest_package ? $row->bill_amount : '';
				
			$package_amount = $row->package_amount - ($row->received_amount ?: 0);
			if(!empty($bill_date)) {
				$package_amount = max(0, ($package_amount - $row->bill_amount));
			}

			$d = [
				$key + 1,
				$row->uhid,
				$row->package_name,
				$row->branch_name,
				$row->patient_name,
				$row->patient_type,
				$row->patient_panel,
				$package_updated,
				$row->admission_date,
				$row->total_days,
				$row->per_day_amount,
				$row->package_amount,
				$row->received_amount,
				$package_amount, // remaining amount $row->remaining_amount +
				$row->remaining_amount ?: 0,
				$row->tentative_discharge_date,
				$is_latest_package ? $row->discharge_date : '', // actual discharge date
				$bill_date, // bill date
				$bill_amount, // bill amount
				$row->new_branch_name,
				$row->branch_code,
				$row->branch_state,
			];

			fputcsv($file, $d);
		}

		fclose($file);

		return [
			'status' => true,
			'message' => 'CSV generated successfully',
			'filename' => $filename
		];
	}

	function Doctor_Referral_Generate($POST = [], $crone = 0){
		if ($crone) {
			goto runCroneForDownload;
		}
		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];
		$POST['date_range'] = 'date_range';
		$date = explode(' - ', $POST['date']);
		$POST['from_date'] = date('Y-m-d', strtotime($date[0]));
		$POST['to_date']   = date('Y-m-d', strtotime($date[1]));

		$reportData = $this->Report_master_model->doctorReferralQuery($POST, true);
		if ($reportData > 0) {
			$queryParams = [
				'report_type'   => 'Doctor_Referral',
				'user_id'       => $userID,
				'role_id'       => $userGroupID,
				'branch_id'     => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'to_date'       => $POST['to_date'] ?  $POST['to_date'] : null,
				'from_date'     => $POST['from_date'] ?  $POST['from_date'] : null,
				'report_date'   => $POST['date_range'] ? $POST['date_range'] : null,
				'report_value'  => $POST['type'],
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}

		runCroneForDownload:
		return $this->DoctorReferralCSV($POST);
	}

	function DoctorReferralCSV($POST){
		$reportData = $this->Report_master_model->doctorReferralQuery($POST);
		if ($reportData) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = "Doctor_Referral_{$POST['from_date']}_{$POST['to_date']}-".time().".csv";
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}
			$headers = ['Month', 'Date', 'Patient Name', 'Contact Number', 'Alternate Number', 'Referral from (Branch)', 'Referral to (Branch)', 
						'Doctor Name', 'Emp id', 'Remarks', 'Month', 'Admission date', 'Discharge date', 'Days', 'Treatment type', 'Branch', 'Product sale',
						'Service sale', 'Total sale'];

			fputcsv($output, $headers);

			foreach ($reportData as $key => $value) {
				fputcsv($output, [
					$value['month'],
					$value['date'],
					$value['patient_name'],
					$value['contact_number'],
					$value['alternate_number'],
					$value['Referral_from'],
					$value['Referral_to'],
					$value['Doctor_Name'],
					$value['Emp_id'],
					$value['remark'],
					$value['admissionMonth'],
					$value['admissionDate'],
					$value['dischargeDate'],
					$value['days'],
					$value['TreatmentType'],
					$value['branch'],
					$value['productSale'],
					$value['servicePrice'],
					$value['totalSale']
				]);
			}

			fclose($output);

			return [
				'status' => true,
				'message' => 'Diagnostic Services Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		}
	}

	public function opd_consolidated_report_queue() {
		$branch_id = $this->input->post('branch_id');
		$report_date = $this->input->post('report_date');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$totalRecord = $this->Report_master_model->get_opd_consolidate($branchId, ['date' => $date_range], true);
		if($totalRecord <= 0) {
			_setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
		}

		$queryParams = [
			'report_type'  => 'opd_consolidated_report',
			'user_id'	   => $this->session->userdata('id'),
			'role_id'	   => $this->session->userdata('group_id'),
			'branch_id'	   => $branch_id,
			'report_date'  => $report_date,
			'from_date'    => $start_date,
			'to_date'      => $end_date
		];

		$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
		if ($checkQueue == 0) {
			_setAlert('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes', 1);
		}

		$this->Report_master_model->addReportQueue($queryParams);

		_setAlert('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes', 1);
	}

	public function discount_approval_report_queue()
	{
		$branch_id = $this->input->post('branch_id');
		$report_date = $this->input->post('report_date');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$totalRecord = $this->Report_master_model->get_discount_approval($branch_id, ['date' => $date_range], true);
		if($totalRecord <= 0) {
			_setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
		}

		$queryParams = [
			'report_type'  => 'discount_approval_report',
			'user_id'	   => $this->session->userdata('id'),
			'role_id'	   => $this->session->userdata('group_id'),
			'branch_id'	   => $branch_id,
			'report_date'  => $report_date,
			'from_date'    => $start_date,
			'to_date'      => $end_date
		];

		$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
		if ($checkQueue == 0) {
			_setAlert('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes', 1);
		}

		$this->Report_master_model->addReportQueue($queryParams);

		_setAlert('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes', 1);
	}

	// public function discount_approval_report()
	public function discount_approval_report($data)
	{
		return $this->Report_master_model->generate_discount_approval_report($data);
	}

	public function detailed_services_report_queue() {
		$branch_id = $this->input->post('branch_id');
		$report_date = $this->input->post('report_date');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$totalRecord = $this->Report_master_model->get_detailed_services($branchId, ['date' => $date_range], true);
		if($totalRecord <= 0) {
			_setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
		}

		$queryParams = [
			'report_type'  => 'detailed_services_report',
			'user_id'	   => $this->session->userdata('id'),
			'role_id'	   => $this->session->userdata('group_id'),
			'branch_id'	   => $branch_id,
			'report_date'  => $report_date,
			'from_date'    => $start_date,
			'to_date'      => $end_date
		];

		$checkQueue = $this->Report_master_model->checkreportQueue($queryParams);
		if ($checkQueue == 0) {
			_setAlert('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes', 1);
		}

		$this->Report_master_model->addReportQueue($queryParams);

		_setAlert('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes', 1);
	}

	// public function detailed_services_report()
	public function detailed_services_report($data)
	{
		$branchId = $data['branch_id'] ?? 0;
		$report_date = $data['report_date'] ?? null;
		$start_date = $data['from_date'] ?? null;
		$end_date = $data['to_date'] ?? null;

		if($report_date == 'today')
		{
			$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
		} else if($report_date == 'yesterday') {
			$date_range = date('Y-m-d', strtotime('yesterday')) . ' - ' . date('Y-m-d', strtotime('yesterday'));
		} else {
			$date_range = $start_date . ' - ' . $end_date;
		}

		$records = $this->Report_master_model->get_detailed_services($branchId, ['date' => $date_range]);

		// pre($records);exit;

		// fixed filename as requested
		$filename = 'detailed_services_report_' . time() . '.csv';
		$filepath = FCPATH . 'public/uploads/report_queue/' . $filename;
		$file = fopen($filepath, 'w');

		$header = [
			'Order ID',
			'Branch Name',
			'UHID',
			'Service Name',
			'Service Price',
			'Patient Type',
			'Order Date',
		];

		fputcsv($file, $header);

		foreach ($records as $key => $row) {

			$d = [
				$row->id,
				$row->branchName,
				$row->uhid,
				$row->service_name,
				$row->service_price,
				$row->patient_type,
				$row->created_at,
			];

			fputcsv($file, $d);
		}

		fclose($file);

		return [
			'status' => true,
			'message' => 'CSV generated successfully',
			'filename' => $filename
		];
	}

	/*  TPA Order report */
	function retail_sales_order_tpa($POST = [], $crone = 0){
		
		if(_allSession('id') == $this->debbug ){
			if($crone = true){
				goto runCroneForDownload;
			}
		}else{
			if ($crone) {
				goto runCroneForDownload;
			}
		}

		$userGroupID 	=	_allSession('group_id');
		$userID			=	_allSession('id');
		$POST = _htmlSpecial($_POST);
		$POST = $POST + ['role_id' => $userGroupID, 'user_id' => $userID];

		
		$totalPatient = $this->Report_master_model->retail_sale_order_tpa($POST, true);
		if ($totalPatient > 0) {
			$queryParams = [
				'report_type'  => 'retail_sales_order_tpa',
				'user_id'  	   => $userID,
				'role_id'  	   => $userGroupID,
				'branch_id'    => $POST['branch_id'] ?  $POST['branch_id'] : 0,
				'uhid' 		   => $POST['uhid'],
				'to_date'     => $POST['end_date'] ?  $POST['end_date'] : null,
				'from_date'   => $POST['start_date'] ?  $POST['start_date'] : null,
				'report_date'  => $POST['date_range'],
			];
			$checkQueue 	= 	$this->Report_master_model->checkreportQueue($queryParams);
			if ($checkQueue == 0) {
				$this->session->set_flashdata('error', 'Your report already in queue.please wait for download link , it may be take time 5-10 minutes');
				redirect('admin/masterReport/index');
			}
			$this->Report_master_model->addReportQueue($queryParams);
			$this->session->set_flashdata('success', 'Your report in queue.please wait for download link , it may be take time 5-10 minutes');
			redirect('admin/masterReport/index');
		} else {
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/masterReport/index');
		}

		runCroneForDownload:
		if(_allSession('id') == $this->debbug ){
			$POST = $_POST;
			$POST['user_id'] = 509;
		}
		return $this->retailSalesOrderTpaCSV($POST);

	}

	function retailSalesOrderTpaCSV($POST){

		
		if(isset($POST['user_id']) && $POST['user_id'] == $this->debbug ){
			$POST['branch_id'] = $POST['branch_id'] ?? 0;
			$POST['date_range'] = $POST['date_range'] ?? null;
			$POST['start_date'] = date("Y-m-d 00:00:00", strtotime($POST['start_date']));
			$POST['end_date']   = date("Y-m-d 23:59:59", strtotime($POST['end_date']));
		}else{
			$POST['branch_id'] = $POST['branch_id'] ?? 0;
			$POST['start_date'] = $POST['from_date'] ?? null;
			$POST['end_date'] = $POST['to_date'] ?? null;
			$POST['date_range'] = $POST['report_date'] ?? null;
			$POST['start_date'] = date("Y-m-d 00:00:00", strtotime($POST['start_date']));
			$POST['end_date']   = date("Y-m-d 23:59:59", strtotime($POST['end_date']));
		}



		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '5120M');

		$empInfo = $this->Report_master_model->retail_sale_order_tpa($POST);

		if ($empInfo) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			if (!is_dir($savePath)) {
				mkdir($savePath, 0755, true);
			}

			$filename = "RETAIL_SALE_ORDER_TPA_" . time() .  ".csv";
			$fullPath = $savePath . $filename;
			$output = fopen($fullPath, 'w');
			if ($output === false) {
				return [
					'status' => false,
					'message' => 'Unable to open file for writing.'
				];
			}
			$headings = [
				'BRANCH', 'INVOICE NUMBER','INVOICE DATE','PATIENT UHID',
				'PATIENT NAME','SERVICE NAME','SERVICE CODE',
				'HSN CODE','CATEGORY', 'PRICE','DISCOUNT','FINAL PRICE'
			];
			fputcsv($output, $headings);
			foreach ($empInfo as $key => $value) {
				fputcsv($output, [
					$value['branchName'],
					$value['invoice_id'],
					$value['invoice_date'],
					$value['uhid'],
					$value['patientName'],
					$value['therapy_name'],
					$value['prodcode'],
					$value['hsn_code'],
					$value['therapy_category'],
					$value['therapy_price'],
					$value['discount'],
					$value['final_price'],
				]);
			}
			fclose($output);
			return [
				'status' => true,
				'message' => 'Retail Sale Order TPA Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
			];
		}


	}



}



