<?php
 /**
 * Author: Sandeep Kumar
 * Desc:Department Controller
 *
 */
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Report extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url','custom_helper'));
		$this->load->database();
		$this->load->model('Report_model');
		$this->load->model('Report_master_model');
		$this->load->model('Doctor_model');
		$this->load->model('Diet_model');
		$this->load->model('Wallet_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}
		// if(_allSession('id') != 509 ){
		// 	redirect('homecontroller/');
		// }
		$userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,5,7,8,17,22,24, 27);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
		}
		
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of department table's index to get query
	 *
	 */
    function index(){
		$data['report']='';
	    $data['_view'] = 'admin/report/index';
        $this->load->view('layouts/admin/body',$data);
    }

	function patient_export(){
		$export_type=html_escape($this->input->post('export_type'));
		$patient_type=html_escape($this->input->post('patient_type'));
		$params = array(
		//'report_date' => html_escape($this->input->post('report_date')),
		'report_date' => 'today',
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date')),
		'branch_id' => html_escape($this->input->post('branch_id')),
		);
			if ($export_type=='EXCEL') {
			   //$fileName = 'data-' . time() . '.xlsx';
			   // load excel library
			   $this->load->library('excel');
			   $empAllData= $this->Report_model->get_all_patient_report($params);
			   $empInfoIpd = $this->Report_model->get_ipd_patient_report($params);
			   $empInfoDayCare = $this->Report_model->get_daycare_patient_report($params);
         $totalPatient = $this->Report_model->count_total_patient($params);
         $getCount = 0;
         foreach ($empAllData as $element) {
            $getCount++;
         }
         //echo 'count is: '.$getCount; die;
				   $objPHPExcel = new PHPExcel();
				   $objPHPExcel->setActiveSheetIndex(0);

			   // set Header
				   if($patient_type=='alldata'){
					   if (!empty($empAllData)) {
               $objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:C1');
			        	    $objPHPExcel->getActiveSheet()->getStyle('A1:O1')->getAlignment()->applyFromArray(array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,));
			        	     $objPHPExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(70);
                            $objPHPExcel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
			        	    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(20);
					        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE '.PHP_EOL. date('F j, Y'));
                            $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setWrapText(true);

					        $objPHPExcel->setActiveSheetIndex(0)->mergeCells('D1:K1');
					        $objPHPExcel->getActiveSheet()->getStyle("D1")->getFont()->setSize(35);
					        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT ROUND SHEET');


					        $objPHPExcel->setActiveSheetIndex(0)->mergeCells('L1:N1');
					        $objPHPExcel->getActiveSheet()->getStyle("L1")->getFont()->setSize(20);
					        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TOTAL' .PHP_EOL.' PATIENT :- '. $getCount);
							$objPHPExcel->getActiveSheet()->getStyle('L1')->getAlignment()->setWrapText(true);

                            $objPHPExcel->getActiveSheet()->getStyle("A2:O2")->getFont()->setSize(10);
                             $objPHPExcel->getActiveSheet()->getStyle("A2:O2")->getFont()->getColor()->setARGB('ffffff');
                            $objPHPExcel->getActiveSheet()->getStyle('A2:O2')->getAlignment()->applyFromArray(array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,));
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
					        $objPHPExcel->getActiveSheet()->SetCellValue('I2', 'CONSULTANT' .PHP_EOL.'NAME');
					        $objPHPExcel->getActiveSheet()->SetCellValue('J2', 'DOD');
					        $objPHPExcel->getActiveSheet()->SetCellValue('K2', 'CONTACT' .PHP_EOL.'NUMBER');
					        $objPHPExcel->getActiveSheet()->SetCellValue('L2', 'TYPE');
					        $objPHPExcel->getActiveSheet()->SetCellValue('M2', 'REMARKS');
					        $objPHPExcel->getActiveSheet()->SetCellValue('N2', 'NURSE' .PHP_EOL.'SIGNATURE');
					        $objPHPExcel->getActiveSheet()->SetCellValue('O2', 'DIETITICIAN' .PHP_EOL.'SIGNATURE');
                           $borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);

							 // set Row
						   $rowCount = 3;
						   foreach ($empAllData as $element) {
                 // print('<pre>');
                 // print_r($element);
                 // print('</pre>');


                 // echo count($element); die;
                 $createdAt = date('Y-m-d', strtotime($element['created_at']));
							   $dietId = $element['diagnosis_id'];
							   $this->db->select('diagnosis_diet.*');
							   $this->db->where_in('diagnosis_diet.diagnosis_id',$dietId);
							   $result = $this->db->get('diagnosis_diet')->row_array();

							   $diagnisisId = $element['diagnosis_diet'];
							   $this->db->select('diagnosis.*');
							   $this->db->where_in('diagnosis.id',$diagnisisId);
							   $result1 = $this->db->get('diagnosis')->row_array();
							   // echo '<pre>';
							   // print_r($result1);
                 // echo '</pre>';
							   // die;
							   if($element['pre_booking']=='yes'){
								   if($element['pre_booking_status']=='confirm'){
                     $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
 				        		 	$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $createdAt);
 				        		 	 $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$element['gender']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$element['room_type'].'-'.$element['bed_number']);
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
							   }else{

                   $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
 				        		 	$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $createdAt);
 				        		 	 $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$element['gender']);
 						             $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
 						            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$element['room_type'].'-'.$element['bed_number']);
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
               // die;
               $objPHPExcel->getActiveSheet()->getStyle('A2:' . $objPHPExcel->getActiveSheet()->getHighestColumn() . $objPHPExcel->getActiveSheet()->getHighestRow())->applyFromArray($borderStyleArray);
						   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="round_sheet_report.xlsx"');
							$objWriter->save('php://output');
					   }else{
						   $this->session->set_userdata('branch_id', $params['branch_id']);
						   $this->session->set_userdata('report', "report_1");
						   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						   redirect('admin/report/index');
					   }


				   }elseif($patient_type=='IPD'){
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

							 // set Row
						   $rowCount = 2;
						   foreach ($empInfoIpd as $element) {
									$dietId = $element['diagnosis_diet'];
							   $this->db->select('diagnosis_diet.*');
							   $this->db->where_in('diagnosis_diet.diagnosis_id',$dietId);
							   $result = $this->db->get('diagnosis_diet')->row_array();
							   // echo'<pre>';
							   // print_r($result);
							   // diet;
							   $diagnisisId = $element['diagnosis'];
							   $this->db->select('diagnosis.*');
							   $this->db->where_in('diagnosis.id',$diagnisisId);
							   $result1 = $this->db->get('diagnosis')->row_array();
							   if($element['pre_booking']=='yes'){
								   if($element['pre_booking_status']=='confirm'){
									  $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$element['gender']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$element['room_type'].'-'.$element['bed_number']);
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
							   }else{

									$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$element['gender']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$element['room_type'].'-'.$element['bed_number']);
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
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="ipd_patient_report.xlsx"');
							$objWriter->save('php://output');
					   }else{
						   $this->session->set_userdata('branch_id', $params['branch_id']);
						   $this->session->set_userdata('report', "report_1");
						   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						   redirect('admin/report/index');
					   }

				   }else{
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


							 // set Row
						   $rowCount = 2;
						   foreach ($empInfoDayCare as $element) {
							   $dietId = $element['diagnosis_diet'];
							   $this->db->select('diagnosis_diet.*');
							   $this->db->where_in('diagnosis_diet.diagnosis_id',$dietId);
							   $result = $this->db->get('diagnosis_diet')->row_array();
							   // echo'<pre>';
							   // print_r($result);
							   // diet;
							   $diagnisisId = $element['diagnosis'];
							   $this->db->select('diagnosis.*');
							   $this->db->where_in('diagnosis.id',$diagnisisId);
							   $result1 = $this->db->get('diagnosis')->row_array();
							   if($element['pre_booking']=='yes'){
								   if($element['pre_booking_status']=='confirm'){
								   $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$element['gender']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$element['room_type'].'-'.$element['bed_number']);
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
							   }else{
								   $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['created_at']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['age']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$element['gender']);
								   $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$element['room_type'].'-'.$element['bed_number']);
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
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="daycare_patient_report.xlsx"');
							$objWriter->save('php://output');
					   }else{
						   $this->session->set_userdata('branch_id', $params['branch_id']);
						   $this->session->set_userdata('report', "report_1");
						   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						   redirect('admin/report/index');
					   }

				   }




		   }else if($export_type=='PDF'){
		  // get the HTML
		   ob_start();
		   if($patient_type=='IPD'){
		   $reportData = $this->Report_model->get_ipd_patient_report($params);
		   include(APPPATH.'views/admin/report/print_ipd_template.php');
		  }elseif($patient_type=='day_care'){
		   $reportData = $this->Report_model->get_daycare_patient_report($params);
		   include(APPPATH.'views/admin/report/print_daycare_template.php');
		  }else{
			$reportData = $this->Report_model->get_all_patient_report($params);
		   include(APPPATH.'views/admin/report/print_all_patient_template.php');
		  }

		   if(!empty($reportData)){
		   $html = ob_get_clean();
		   include(APPPATH."third_party/mpdf60/mpdf.php");
		   $mpdf=new mPDF('','A4');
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
		   $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		   $mpdf->WriteHTML($stylesheet,1);
		   $mpdf->WriteHTML($html);
		   //$mpdf->AddPage();
		   $mpdf->Output($filePath);
		   $mpdf->Output();
		   //$mpdf->Output( $filePath,'S');
		   exit;
		 }else{
		   $this->session->set_userdata('report', "report_1");
		   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		   redirect('admin/report/index');
		  }
	 }

   }


	function patient_diagnosis_filter(){
		$export_type=html_escape($this->input->post('export_type'));
		$patient_type=html_escape($this->input->post('patient_type'));
		 $params = array(
		 'diagnosis' => html_escape($this->input->post('diagnosis')),
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
		 'branch_id' => html_escape($this->input->post('branch_id')),
    	 );
	  if($export_type=='CSV'){
         if($patient_type=='OPD'){
		   $reportData = $this->Report_model->get_opd_diagnosis_patient_filter_report($params);
		   $header = array("Patient Name","UHID","Age","Sex","Contact No","Diagnosis","Consultant Name","Date","Remarks");
		 }elseif($patient_type=='IPD'){
		   $reportData = $this->Report_model->get_ipd_diagnosis_patient_filter_report($params);
		   $header = array("Patient Name","UHID","Bed Number","Age","Sex","Contact No","Diagnosis","Consultant Name","DOA","DOD","Remarks");
		 }else{
         	$reportData = $this->Report_model->get_daycare_diagnosis_patient_filter_report($params);
		    $header = array("Patient Name","UHID","Age","Sex","Contact No","Diagnosis","Consultant Name","DOA","DOD","Remarks");
		 }

		   if(!empty($reportData)){
		   // file name
		   $filename = 'diagnosis_patient_filter_report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_2");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfoOpd = $this->Report_model->get_opd_diagnosis_patient_filter_report($params);
				$empInfoIpd = $this->Report_model->get_ipd_diagnosis_patient_filter_report($params);
				$empInfoDayCare = $this->Report_model->get_daycare_diagnosis_patient_filter_report($params);

				// echo "<pre>";
				// print_r($empInfoOpd);
				// die;
				$objPHPExcel = new PHPExcel();
		        $objPHPExcel->setActiveSheetIndex(0);
		        // set Header
		        if($patient_type=='OPD'){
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

		        }elseif($patient_type=='IPD'){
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

		        }else{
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




			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();
			if($patient_type=='OPD'){
		    $reportData = $this->Report_model->get_opd_diagnosis_patient_filter_report($params);
			include(APPPATH.'views/admin/report/print_opd_template.php');
		   }elseif($patient_type=='IPD'){
		    $reportData = $this->Report_model->get_ipd_diagnosis_patient_filter_report($params);
		    include(APPPATH.'views/admin/report/print_ipd_template.php');
		   }else{
         	$reportData = $this->Report_model->get_daycare_diagnosis_patient_filter_report($params);
			include(APPPATH.'views/admin/report/print_daycare_template.php');
		   }

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_2");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}


	function naturopathy_staff_sheet_export(){
		$export_type=html_escape($this->input->post('export_type'));
		 $params = array(
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
		 'branch_id' => html_escape($this->input->post('branch_id')),
    	 );
	  if($export_type=='CSV'){
		   $reportData = $this->Report_model->get_naturopathy_staff_sheet_report($params);
		   if(!empty($reportData)){
		   // file name
		   $filename = 'Naturopathy_Staff_Sheet_Report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');
		   $header = array("UHID","Patient","Therapy","Bed Number","Swelling","Weight Before","Weight After","BP Before","BP After","Pulse Before","Pulse After","Water Intake","Urine Output","Therapy Timing","Total Hour Minute","Remark","Date");
		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_3");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_naturopathy_staff_sheet_report($params);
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
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="naturopathy_staff_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_3");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}



			}else if($export_type=='PDF'){
		    $reportData = $this->Report_model->get_naturopathy_staff_sheet_report($params);
			 if(!empty($reportData)){
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/report/print_naturopathy_template.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			 $this->session->set_userdata('report', "report_3");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}


 function bed_status_sheet_export(){
	$export_type=html_escape($this->input->post('export_type'));
	 $params = array(
	 'bedStatus' => html_escape($this->input->post('bedStatus')),
	 'branch_id' => html_escape($this->input->post('branch_id')),
	 );
    if($export_type=='CSV'){
	   $reportData = $this->Report_model->bed_status_sheet_export($params);
	   if(!empty($reportData)){
	   // file name
	   $filename = 'Bed_Status_Sheet_Report_'.$params['bedStatus'].'_'.date('Ymd').'.csv';
	   header("Content-Description: File Transfer");
	   header("Content-Disposition: attachment; filename=$filename");
	   header("Content-Type: application/csv; ");
	   // get data
	   // file creation
	   $file = fopen('php://output', 'w');
	   $header = array("Floor", "Room Number","Bed Number","UHID","Patient");
	   fputcsv($file, $header);
	   foreach ($reportData as $key=>$line){
		 fputcsv($file,$line);
	   }
	   fclose($file);
	   exit;
	   }else{
		$this->session->set_userdata('branch_id', $params['branch_id']);
		$this->session->set_userdata('report', "report_4");
		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		redirect('admin/report/index');
	   }
    }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->bed_status_sheet_export($params);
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
			        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BRANCH');


			         // set Row
			        $rowCount = 2;
			        foreach ($empInfo as $element) {

			            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['floor']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['room_number']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['bed_number']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['uhid']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['patient_name']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);

			           	 $rowCount++;
			        }
			        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="bed_statusl_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_4");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}



			}else if($export_type=='PDF'){
				$reportData = $this->Report_model->bed_status_sheet_export($params);
				 if(!empty($reportData)){
			   // get the HTML
				ob_start();
				include(APPPATH.'views/admin/report/print_bed_status_template.php');
				$html = ob_get_clean();
				include(APPPATH."third_party/mpdf60/mpdf.php");
				$mpdf=new mPDF('','A4');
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
				$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			  }else{
				$this->session->set_userdata('report', "report_4");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			   }
   			 }
  }

   /**
	 * room availability sheet export of current date.
	 *@param $start - Starting of department table's index to get query
	 *
	 */
  function room_availability_sheet_export(){
	$export_type=html_escape($this->input->post('export_type'));
	$params = array(
	 'branch_id' => html_escape($this->input->post('branch_id'))
	 );
    if($export_type=='CSV'){
	   $reportData = $this->Report_model->room_availability_sheet_export($params );
	   //echo "<pre>";
	   //print_r($reportData); die;
	   if(!empty($reportData)){
	   // file name
	   $filename = 'Room_Availability_Sheet_Report_'.date('Ymd').'.csv';

	   header("Content-Description: File Transfer");
	   header("Content-Disposition: attachment; filename=$filename");
	   header("Content-Type: application/csv; ");
	   // get data
	   // file creation
	   $file = fopen('php://output', 'w');
	   $header = array("Floor", "Room Number","Room Type","Bed Capacity","Occupied");
       //$title=array("Room_Availability_Sheet_Report");
	   //fputcsv($file, $title);
	   fputcsv($file, $header);

	   foreach ($reportData as $key=>$line){
		 fputcsv($file,$line);
	   }
	   fclose($file);
	   exit;
	   }else{
		$this->session->set_userdata('branch_id', $params['branch_id']);
		$this->session->set_userdata('report', "report_5");
		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		redirect('admin/report/index');
	   }
    }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->room_availability_sheet_export($params);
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
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="room_availability_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_5");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}



			}else if($export_type=='PDF'){
				$reportData = $this->Report_model->room_availability_sheet_export();
				 if(!empty($reportData)){
			   // get the HTML
				ob_start();
				include(APPPATH.'views/admin/report/print_room_availability_template.php');
				$html = ob_get_clean();
				include(APPPATH."third_party/mpdf60/mpdf.php");
				$mpdf=new mPDF('','A4');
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
				$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			  }else{
				$this->session->set_userdata('report', "report_5");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			   }
    		}
  }

  function financial_report_export(){
		 $export_type=html_escape($this->input->post('export_type'));
		 $params = array(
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
	  if($export_type=='CSV'){
		   $reportData = $this->Report_model->get_financial_report($params);
		   //print_r($reportData); die;
		   $header = array("id","Invoice ID","Amount","Discount %","Discount Fixed","Service Type","UHID","Name","Age","Gender","Contact No","Patient Location","Patient Address","Doctor","Diagnosis","Patient Type","Invoice Date");

		   if(!empty($reportData)){
		   // file name
		   $filename = 'Financial_Report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   header('Expires: 0');
           header('Pragma: no-cache');
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		    exit;
		   }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_6");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_financial_report($params);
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
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="financial_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
			   		$this->session->set_userdata('report', "report_6");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}



			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();

		    $reportData = $this->Report_model->get_financial_report($params);
			include(APPPATH.'views/admin/report/print_financial_report_template.php');

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_6");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}

  function discount_approval_financial_report_export(){
		 $export_type=html_escape($this->input->post('export_type'));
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
    	 );
	  if($export_type=='CSV'){
		   $reportData = $this->Report_model->get_discount_approval_financial_report($params);

		   $header = array("Discount Type","Total Amount","Discount %","Discount Fixed","Payable Amount","Invoice id","UHID","Name","Age","Gender","Contact No","Patient Location","Patient Address","Doctor","Diagnosis","Patient Type","Added By","Approved By","Date");

		   if(!empty($reportData)){
		   // file name
		   $filename = 'discount_and_approval_Financial_Report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   header('Expires: 0');
           header('Pragma: no-cache');
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
		   if(!empty($line['discount_fixed'])){
		     $Payable=$line['total_amount']-$line['discount_fixed'];
		   }
		   if(!empty($line['discount_percentage'])){
		     $Payable=$line['total_amount']-($line['discount_percentage'] / 100) * $line['total_amount'];
		   }
		   $line = array_merge(
					array_slice( $line, 0, 4, true ),     // The first 3 items from the old array
					array( 'payable' => $Payable),   // New value to add after the 3rd item
					array_slice( $line, 4, null, true )   // Other items after the 3rd
				);
			 fputcsv($file,$line);
		   }
		   fclose($file);
		    exit;
		    //$this->session->set_flashdata('success', 'CSV downloaded successfully');
			//redirect('admin/report/index');
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_7");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }else if ($export_type=='EXCEL') {
				$empInfo = $this->Report_model->get_discount_approval_financial_report($params);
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

				$headings = [ 'Discount Type', 'Total Amount', 'Discount %', 'Discount Fixed', 'Payable Amount', 'invoice #', 'Branch', 'UHID', 'Patient Name', 'Gender', 'Patient Type', 'Type', 'Added By', 'Approved By', 'Date' ];
				fputcsv($output, $headings);

				foreach($empInfo as $key => $value){
					$paybaleAmount = ($value['total_amount'] - $value['discount_fixed']);
					if(!empty($value['discount_percentage'])){
						$discount = (($value['discount_percentage']/100)*$value['total_amount']);
						$paybaleAmount = $value['total_amount'] - $discount;
						$value['discount_fixed'] = $discount;

					} 
					fputcsv($output, [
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
								$value['addedBy'] ,
								($value['approvedUserName'] != null)? $value['approvedUserName']: $value['approvedDocName'], 
								date('d-m-Y', strtotime($value['created_at']))
							]
					);
				}

				fclose($output);
				pre( [
						'status' => true,
						'message' => 'Discount Approval Financial Report generated successfully.',
						'filename' => $filename,
						'filepath' => $fullPath
				]);

			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();

		    $reportData = $this->Report_model->get_discount_approval_financial_report($params);
			include(APPPATH.'views/admin/report/print_discount_approval_financial_report_template.php');

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_7");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}

  function patient_diagnosis_report_export(){
		$export_type=html_escape($this->input->post('export_type'));
		$report_type=html_escape($this->input->post('report_type'));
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
	  if($export_type=='CSV'){
           $reportData = $this->Report_model->get_patient_diagnosis_filter_report($params);
		   if($report_type=='details'){
		   $header = array("UHID","Patient Name","Age","Gender","Contact No","Patient Type","Diagnosis","Doctor","Date");
		  }else{
			if(!empty($params['doctor'])){
			  $doctorData=$this->Doctor_model->get_doctor($params['doctor']);
              $doctor=$doctorData['name'];
			}else{
			  $doctor='';
			}

			 $diagnosisArray = array('diagnosis' => array_count_values(array_column($reportData, 'diagnosis')));
		     $report=array();

             foreach($diagnosisArray['diagnosis'] as $key=>$diagnosis){
			   $diagnosis=array('type'=>$params['type'],'diagnosis'=>$key,'total'=>$diagnosis,'patient_type'=>$params['patient_type'],'doctor'=>$doctor);
               array_push($report, $diagnosis);
		     }
		    $reportData=$report;
			//print_R($report); die;
		    $header = array("Type","Diagnosis","Total","Patient Type","Doctor",);
		  }
		   if(!empty($reportData)){
		   // file name
		   $filename = 'diagnosis_patient_filter_report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
		   }else{
			  $this->session->set_userdata('branch_id', $params['branch_id']);
			  $this->session->set_userdata('report', "report_8");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$reportData = $this->Report_model->get_patient_diagnosis_filter_report($params);


				$objPHPExcel = new PHPExcel();
		        $objPHPExcel->setActiveSheetIndex(0);


		        if($report_type=='details'){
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
					            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['diagnosis']=='OTHER' ? $element['diagnosis'] : $element['diagnosis_name']);
					            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
					            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);


					            $rowCount++;
					        }
					        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="detail_patient_diagnosis_report.xlsx"');
							 $objWriter->save('php://output');
						}else{
							$this->session->set_userdata('branch_id', $params['branch_id']);
							$this->session->set_userdata('report', "report_8");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
						}

				}else{

					     if(!empty($params['doctor'])){
						  $doctorData=$this->Doctor_model->get_doctor($params['doctor']);
			              $doctor=$doctorData['name'];
						}else{
						  $doctor='';
						}

						 $diagnosisArray = array('diagnosis' => array_count_values(array_column($reportData, 'diagnosis')));
					     $report=array();

			             foreach($diagnosisArray['diagnosis'] as $key=>$diagnosis){
						   $diagnosis=array('type'=>$params['type'],'diagnosis'=>$key,'total'=>$diagnosis,'patient_type'=>$params['patient_type'],'doctor'=>$doctor);
			               array_push($report, $diagnosis);
					     }
					    $reportData=$report;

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
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="count_patient_diagnosis_report.xlsx"');
							 $objWriter->save('php://output');
					   }else{
					   		$this->session->set_userdata('branch_id', $params['branch_id']);
							$this->session->set_userdata('report', "report_8");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
					   }

				}

			}else if($export_type=='PDF'){
		     // get the HTML
			 ob_start();
			 $reportData = $this->Report_model->get_patient_diagnosis_filter_report($params);
			 if($report_type=='details'){
		       include(APPPATH.'views/admin/report/print_patient_diagnosis_details_template.php');
			 }else{
				  if(!empty($params['doctor'])){
			       $doctorData=$this->Doctor_model->get_doctor($params['doctor']);
				   $doctor=$doctorData['name'];
				  }else{
				   $doctor='';
				  }
			    $diagnosisArray = array('diagnosis' => array_count_values(array_column($reportData, 'diagnosis')));
		        $report=array();
              foreach($diagnosisArray['diagnosis'] as $key=>$diagnosis){
			   $diagnosis=array('type'=>$params['type'],'diagnosis'=>$key,'total'=>$diagnosis,'patient_type'=>$params['patient_type'],'doctor'=>$doctor);
               array_push($report, $diagnosis);
		      }
		      $reportData=$report;
			 include(APPPATH.'views/admin/report/print_patient_diagnosis_count_template.php');
			 }

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_8");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}

  function patient_referral_report_export(){
		$export_type=html_escape($this->input->post('export_type'));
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
	  if($export_type=='CSV'){
           $reportData = $this->Report_model->get_patient_referral_report($params);
		   $header = array("UHID","Patient Name","Age","Gender","Contact No","City","State","Patient Type","Diagnosis","Doctor","Referral By Dr.","Referral By Other","Mobile","Date");
		   if(!empty($reportData)){
		   // file name
		   $filename = 'patient_referral_filter_report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_9");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_patient_referral_report($params);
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
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="patient_referral_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_9");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}



			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();
			$reportData = $this->Report_model->get_patient_referral_report($params);
		    include(APPPATH.'views/admin/report/print_patient_referral_report_template.php');

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_9");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}

function branch_expense_report_export(){
         $export_type=html_escape($this->input->post('export_type'));
		 $params = array(
		 'branch_id' => html_escape($this->input->post('branch_id')),
		 'expense_category' => html_escape($this->input->post('expense_category')),
		 'expense_sub_category' => html_escape($this->input->post('expense_sub_category')),
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
		 'branch_id' => html_escape($this->input->post('branch_id')),
    	 );
	  if($export_type=='CSV'){
           $reportData = $this->Report_model->get_branch_expense_report_export($params);
		   $header = array("Category","Sub Category","Items","Amount","Bill Number","Branch","Remark","Bill Date","Added Date");
		   if(!empty($reportData)){
		   // file name
		   $filename = 'branch_expense_report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		   exit;
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_10");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {

				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_branch_expense_report_export($params);
				if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
			        $objPHPExcel->setActiveSheetIndex(0);
			        // set Header
			        $objPHPExcel->getActiveSheet()->setTitle(" BRANCH EXPENSE REPORT ");
			        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'CATEGORY');
			        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'SUB CATEGORY');
			        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'ITEMS');
			        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'AMOUNT');
			        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'BILL NUMBER');
			        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'BRANCH');
			        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'REMARKS');
			        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'BILL DATE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'ADDED DATE');

			         // set Row
			        $rowCount = 2;
			        foreach ($empInfo as $element) {

			            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['category']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['sub_category']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['title']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['amount']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['bill_number']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['remark']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['bill_date']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['added_date']);
			            $rowCount++;
			        }
			        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="branch_expense_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_10");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}



			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();
			$reportData = $this->Report_model->get_branch_expense_report_export($params);
		    include(APPPATH.'views/admin/report/print_branch_expense_report_template.php');

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_10");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

   }

//    function retail_sales_order_report_export(){	 
// 		$POST = $this->input->post();
// 		$details = $this->Report_model->getRetailSalesOrderReportExport($POST);
// 		pre($details);die;
//    }

   function retail_sales_order_report_export(){
	$export_type=html_escape($this->input->post('export_type'));
	$params = array(
	'branch_id' => html_escape($this->input->post('branch_id')),
	'uhid' => html_escape($this->input->post('uhid')),
	'contact_no' => html_escape($this->input->post('contact_no')),
	'report_date' => html_escape($this->input->post('report_date')),
	'start_date' => html_escape($this->input->post('start_date')),
	'end_date' => html_escape($this->input->post('end_date')),
	);
   if($export_type=='CSV'){
		  $reportData = $this->Report_model->get_retail_sales_order_report_export($params);

		  $header = array("Order Number", "Order Date", "Customer ID", "Paitent Name", "Product Name","Product Code","HSN Code", "Quantity", "Address","State","District","Tehsil","Area","Pin Code","Product Price","Discount","Final Amount", "Clinic Name","GST Rate","Payment Method","Goods/Service","Franchise","Payment remark");
		  if(!empty($reportData)){
				  // file name
			  $filename = 'retail_sales_order_report_'.date('Ymd').'.csv';
			  header("Content-Description: File Transfer");
			  header("Content-Disposition: attachment; filename=$filename");
			  header("Content-Type: application/csv; ");
			  // get data
			  // file creation
			  $file = fopen('php://output', 'w');

			  fputcsv($file, $header);
			   foreach ($reportData as $key=>$line){
				   if ($line['status'] != 'returned') {
					   fputcsv($file,$line);
				   }
			   }
			   fclose($file);
			   exit;
		  }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_11");
			   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			   redirect('admin/report/index');
		  }
   }elseif($export_type== 'EXCEL'){
            ini_set('max_execution_time', 0);
            ini_set('memory_limit','5120M');
		    $this->load->library('excel');
		   $empInfo = $this->Report_model->get_retail_sales_order_report_export($params);
		    echo "<pre>";
		    print_r($empInfo);
		    die;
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
					$objPHPExcel->getActiveSheet()->getStyle('A1:AC1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:Y1')->applyFromArray($styleArray);
				// set Row
			   $rowCount = 2;
			   foreach ($empInfo as $element) {
					   if ($element['status'] != 'returned') {
						  if($element['payment_method']) {
						   $payment_method = $element['payment_method'];
						  }else{
						   $payment_method =  "N/A";
						  }
						  if($element['doctor_name']) {
							$doctorname = $element['doctor_name'];
						  }else{
							$doctorname = $element['doctorName'];
						  }

                          if(!empty($element['resale_id'])) {
                            $orderNumber = $element['id']." (999)";
                          } else {
                            $orderNumber = $element['id'];
                          }
						 


					   if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ if($element['service_category']=='CONSULTANCY' || $element['service_category']=='' || $element['service_sub_category']=='Consultancy'){ $sellTyep='C'; }else{ $sellTyep='S'; } }else{ $sellTyep=''; }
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
						 if($element['patient_type_invoice']=='non-opd'){
					    $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['opd_doctor']);
					   }else{
					    $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $doctorname);
					   }
					   $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
					   $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['franchise_name']);
					   $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
					   $objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['payment_remark']);
					   $objPHPExcel->getActiveSheet()->getColumnDimension('AC')->setWidth(15);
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
		   }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_11");
			   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			   redirect('admin/report/index');
		   }

	   }else if($export_type=='PDF'){
		  // get the HTML
		  ini_set('max_execution_time', 0);
            ini_set('memory_limit','2048M');
		   ob_start();
		   $reportData = $this->Report_model->get_retail_sales_order_report_export($params);
		   include(APPPATH.'views/admin/report/print_retail_sales_order_report_template.php');

		   if(!empty($reportData)){
		   $html = ob_get_clean();
		   include(APPPATH."third_party/mpdf60/mpdf.php");
		   $mpdf=new mPDF('','A4');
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
		   $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");

		   $mpdf->WriteHTML($stylesheet,1);
		   $mpdf->WriteHTML($html);
		   //$mpdf->AddPage();
		   $mpdf->Output($filePath);
		   $mpdf->Output();
		   //$mpdf->Output( $filePath,'S');
		   exit;
	   }else{
		   $this->session->set_userdata('report', "report_11");
		   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		   redirect('admin/report/index');
	   }
 }

}
   function medicine_not_taken_report_export(){
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','2048M');
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'uhid' => html_escape($this->input->post('uhid')),
		'contact_no' => html_escape($this->input->post('contact_no')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date'))
		);
	if($export_type=='CSV'){
		$reportData = $this->Report_model->get_medicine_not_taken_report_export($params);
		$header = array("Visit date","Paitent Name", "Patient Uhid", "Doctor Name","Status");
		if(!empty($reportData)){
			// file name
			$filename = 'medicine_not_taken_report_'.date('Ymd').'.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			// file creation
			$file = fopen('php://output', 'w');
			fputcsv($file, $header);
			foreach ($reportData as $key=>$line){
			fputcsv($file,$line);
			}

			fclose($file);
			exit;
		}else{
		$this->session->set_userdata('branch_id', $params['branch_id']);
		$this->session->set_userdata('report', "report_12");
		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		redirect('admin/report/index');
		}
	}elseif ($export_type=='EXCEL') {
			//$fileName = 'data-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_model->get_medicine_not_taken_report_export($params);
				//echo "<pre>";
				//print_r($empInfo); die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle(" MEDICINE NOT TAKEN REPORT ");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'VISIT DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'STATUS');
				$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$styleArray = array(
					'font' => array(
						'bold' => true,
						'color' => array('rgb' => '000000')
					),
					'alignment' => array(
						'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					)

				);
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->applyFromArray($styleArray);
				// set Row
				$rowCount = 2;
				foreach ($empInfo as $element) {
					if ($element['curnt_doctor']) {
					$doctorname = $element['curnt_doctor'];
					}else{
					$doctorname = $element['doctor_name'];
					}

		if(!empty($element['resale_id'])) {
			$orderNumber = $element['id']." (999)";
		} else {
			$orderNumber = $element['id'];
		}
		
			
					//$doctorname="";
					if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ $sellTyep='S'; }else{ $sellTyep=''; }
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $orderNumber);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['order_date']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['customer_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['quantity']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$rowCount++;
				}
				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="medicine_not_taken_report.xlsx"');
				$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_38");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}



		}else if($export_type=='PDF'){
		// get the HTML
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','2048M');
		ob_start();
		$reportData = $this->Report_model->get_retail_sales_report_export($params);
		include(APPPATH.'views/admin/report/print_retail_sales_report_template.php');

		if(!empty($reportData)){
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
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
		$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($html);
		//$mpdf->AddPage();
		$mpdf->Output($filePath);
		$mpdf->Output();
		//$mpdf->Output( $filePath,'S');
		exit;
		}else{
		$this->session->set_userdata('report', "report_11");
		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		redirect('admin/report/index');
		}
	}
	}	
	function retail_sales_report_export(){
			ini_set('max_execution_time', 0);
			ini_set('memory_limit','2048M');
			$export_type=html_escape($this->input->post('export_type'));
			$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
			);
		if($export_type=='CSV'){
			$reportData = $this->Report_model->get_retail_sales_report_export($params);
			$header = array("Order Number","Order Date","Customer ID","Paitent Name", "Quantity", "Order Price","Discount","Advance Amount","Received Amount","Due Amount","Payment Mode","Payment Method","Payment Date","Clinic Name","Order Type","Delivery Status","Remark");
			if(!empty($reportData)){
				// file name
				$filename = 'retail_sales_report_'.date('Ymd').'.csv';
				header("Content-Description: File Transfer");
				header("Content-Disposition: attachment; filename=$filename");
				header("Content-Type: application/csv; ");
				// get data
				// file creation
				$file = fopen('php://output', 'w');
				fputcsv($file, $header);
				foreach ($reportData as $key=>$line){
					fputcsv($file,$line);
				}

				fclose($file);
				exit;
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_12");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		}elseif ($export_type=='EXCEL') {
					//$fileName = 'data-' . time() . '.xlsx';
					// load excel library
					$this->load->library('excel');
					$empInfo = $this->Report_model->get_retail_sales_report_export($params);
						//echo "<pre>";
						//print_r($empInfo); die;
					if (!empty($empInfo)) {
						$objPHPExcel = new PHPExcel();
						$objPHPExcel->setActiveSheetIndex(0);
						// set Header
						$objPHPExcel->getActiveSheet()->setTitle(" RETAIL SALES REPORT ");
						$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
						$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ORDER DATE');
						$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT UHID');
						$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT NAME');
						$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'QUANTITY');
						$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'ORDER PRICE');
						$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DISCOUNT');
						$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'ADVANCE AMOUNT');
						$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'RECIEVE AMOUNT');
						$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DUE AMOUNT');
						$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PAYMENT MODE');
						$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'PAYMENT METHOD');
						$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'PAYMENT DATE');
						$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'DOCTOR NAME');
						$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'BRANCH NAME');
						$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'ORDER TYPE');
						$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'DELIVERUY STATUS');
						$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'REMARKS');
						$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'GOODS/SERVICE');
						$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'WALLET ORDER');
						$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'OUTSTANDING WALLET');
						$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'PAYMENT REMARK');
						$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'PATIENT TYPE');
						$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'KS ORDER ID');
						if($this->session->userdata('group_id') == 1){
							$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'CONTACT NUMBER');
						}
						$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'OPD DOCTOR');
						$objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'FRANCHISE');
						$objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'DISCOUNT TYPE');
						$objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'DISCOUNT BY');
						$objPHPExcel->getActiveSheet()->getStyle('A1:AC1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
						$styleArray = array(
							'font' => array(
								'bold' => true,
								'color' => array('rgb' => '000000')
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
							)

						);
						$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
						/* style apply for bold heading and center */
						$objPHPExcel->getActiveSheet()->getStyle('A1:Y1')->applyFromArray($styleArray);
						// set Row
						$rowCount = 2;
						foreach ($empInfo as $element) {
							if ($element['curnt_doctor']) {
							$doctorname = $element['curnt_doctor'];
							}else{
							$doctorname = $element['doctor_name'];
							}

				if(!empty($element['resale_id'])) {
				$orderNumber = $element['id']." (999)";
				} else {
				$orderNumber = $element['id'];
				}
				

				$discount_type = '';
				if(isset($element['discount']) && !empty($element['discount'])){
					$valuediscount = $element['order_price'] - $element['discount'];
									
					// Step 4: Determine the discount type based on the calculated difference
					// If valuediscount is greater than 0, we classify it as 'Cash', otherwise 'Trade'
					$discount_type = ($valuediscount > 0) ? 'Cash' : 'Trade';
				}
				$discount_by = '';
				if(isset($element['package_name']) && !empty($element['package_name'])){
					$discount_by = $element['package_name'];
				}elseif(isset($element['patient_discount_remark']) && !empty($element['patient_discount_remark'])){
					$discount_by = $element['patient_discount_remark'];
					if($discount_by == 'Discount via Normal Day'){
						$discount_by = 'Normal';
					}
					if($discount_by == 'Discount via Camp'){
						$discount_by = 'Camp';
					}
				}
				
				
				
							//$doctorname="";
							if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ $sellTyep='S'; }else{ $sellTyep=''; }
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $orderNumber);
							$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['order_date']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_uhid']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['customer_name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['quantity']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['order_price']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['discount']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['advance_amount']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['recieved_amount']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['due_amount']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['payment_mode']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['payment_method']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['payment_date']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $doctorname);
							$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['branch_name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['order_type']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['delivery_status']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['remark']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $sellTyep);
							$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['wallet_invoice_id'] ? 'yes' : '');
							$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['outstandingAmount']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['payment_remark']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['patient_type']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['response_id']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(15);
							if($this->session->userdata('group_id') == 1){
								$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['contact_no']);
								$objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
							}
							if($element['patient_type_invoice']=='non-opd'){
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['opd_doctor']);
							}else{
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $doctorname);
							}
							$objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);

							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['franchise_name']);
							$objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $discount_type);
							$objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(15);
							$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $discount_by);
							$objPHPExcel->getActiveSheet()->getColumnDimension('AC')->setWidth(15);
							$rowCount++;
						}
						$objPHPExcel->getActiveSheet()->getStyle(
							'A1:' .
							$objPHPExcel->getActiveSheet()->getHighestColumn() .
							$objPHPExcel->getActiveSheet()->getHighestRow()
						)->applyFromArray($borderStyleArray);
						$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
						header("Content-Type: application/vnd.ms-excel");
						header('Content-Disposition: attachment; filename="retail_sales_report.xlsx"');
						$objWriter->save('php://output');
					}else{
						$this->session->set_userdata('branch_id', $params['branch_id']);
						$this->session->set_userdata('report', "report_12");
						$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						redirect('admin/report/index');
					}



				}else if($export_type=='PDF'){
			// get the HTML
			ini_set('max_execution_time', 0);
				ini_set('memory_limit','2048M');
				ob_start();
				$reportData = $this->Report_model->get_retail_sales_report_export($params);
				include(APPPATH.'views/admin/report/print_retail_sales_report_template.php');

				if(!empty($reportData)){
				$html = ob_get_clean();
				include(APPPATH."third_party/mpdf60/mpdf.php");
				$mpdf=new mPDF('','A4');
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
				$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
			}else{
				$this->session->set_userdata('report', "report_11");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		}

  }
// For refund Report
  function refund_product_report_export(){
			$export_type=html_escape($this->input->post('export_type'));

			$params = array(
				'branch_id' => html_escape($this->input->post('branch_id')),
				'order_id' => html_escape($this->input->post('order_no')),
				'report_date' => html_escape($this->input->post('report_date')),
				'start_date' => html_escape($this->input->post('start_date')),
				'end_date' => html_escape($this->input->post('end_date'))
			);

			if($export_type=='CSV'){
				$reportData = $this->Report_model->get_refund_product_report_export($params);
				// echo "<pre>";
				// print_r($reportData);
				// die;
				$header = array("ORDER NO","Patient UHID","CUSTOMER_NAME","MEDICINE NAME","SCHEME_NAME","REFUND_AMOUNT", "REFUND_REMARK","DELIVERED_BY","DELIVERED_DATE","EDP_DATE","ORDER_DATE","AGENT","RECEIVED_BY","PRICE","RECEIVED_DATE","COUNT_PRODUCT","COUNT_RECEIVED");
				if(!empty($reportData)){
				// file name
				$filename = 'refund_product_report_'.date('Ymd').'.csv';
				header("Content-Description: File Transfer");
				header("Content-Disposition: attachment; filename=$filename");
				header("Content-Type: application/csv; ");
				// get data
				// file creation
				$file = fopen('php://output', 'w');

				fputcsv($file, $header);
				foreach ($reportData as $key=>$line){
				  $xsvData = fputcsv($file,$line);

				}

				fclose($file);
				exit;
				}else{
				 $this->session->set_userdata('branch_id', $params['branch_id']);
				 $this->session->set_userdata('report', "report_13");
				 $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				 redirect('admin/report/index');
				}
			} elseif ($export_type=='EXCEL') {
				ini_set('max_execution_time', 0);
            	ini_set('memory_limit','2048M');
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_refund_product_report_export($params);
				//pre($empInfo); die;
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
			         // set Row
			        $rowCount = 2;
			        $orderRepeat=0;
			        foreach ($empInfo as $element) {
                     if(!empty($element['resale_id'])) {
                       $orderNumber = $element['orders_id']." (999)";
                       } else {
                       $orderNumber = $element['orders_id'];
                      }
                      if($orderRepeat!=$orderNumber){
                          $refundPrice=$element['refund_price'];
                          $orderPrice=$element['order_price'];
                          $quantity=$element['quantity'];
                          $recievedQty=$element['qty'];
                        }else{
                          $refundPrice='';
                          $orderPrice='';
                          $quantity='';
                          $recievedQty='';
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
			            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['branch_user']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $orderPrice);
			            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['od_date']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $quantity);
			            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, 1);
						$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['transaction']?'Wallet':'');
			            $orderRepeat=$orderNumber;
			            $rowCount++;
					}
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="Refund_product_report.xlsx"');
					 $objWriter->save('php://output');
		        }else{
		        	 $this->session->set_userdata('branch_id', $params['branch_id']);
					 $this->session->set_userdata('report', "report_13");
					 $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					 redirect('admin/report/index');
		        }



			} elseif ($export_type=='PDF') {
				ini_set('max_execution_time', 0);
           		 ini_set('memory_limit','2048M');
				// get the HTML
				ob_start();
				$reportData = $this->Report_model->get_refund_product_report_export($params);
			    include(APPPATH.'views/admin/report/print_refund_product.php');

			    if(!empty($reportData)){
				$html = ob_get_clean();
				include(APPPATH."third_party/mpdf60/mpdf.php");
				$mpdf=new mPDF('','A4');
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
				$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
	          }else{
				$this->session->set_userdata('report', "report_13");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			   }
			}


	}

function refund_order_report_export(){
			$export_type=html_escape($this->input->post('export_type'));

			$params = array(
				'branch_id' => html_escape($this->input->post('branch_id')),
				'order_id' => html_escape($this->input->post('order_no')),
				'report_date' => html_escape($this->input->post('report_date')),
				'start_date' => html_escape($this->input->post('start_date')),
				'end_date' => html_escape($this->input->post('end_date'))
			);

			if($export_type=='CSV'){
				$reportData = $this->Report_model->get_refund_order_report_export($params);
				// echo "<pre>";
				// print_r($reportData);
				// die;
				$header = array("ORDER NO","Patient UHID","CUSTOMER_NAME","SCHEME_NAME","REFUND_AMOUNT", "REFUND_REMARK", "IS WALLET", "DELIVERED_BY","DELIVERED_DATE","EDP_DATE","ORDER_DATE","AGENT","RECEIVED_BY","PRICE","RECEIVED_DATE","COUNT_PRODUCT","COUNT_RECEIVED");
				if(!empty($reportData)){
				// file name
				$filename = 'refund_product_report_'.date('Ymd').'.csv';
				header("Content-Description: File Transfer");
				header("Content-Disposition: attachment; filename=$filename");
				header("Content-Type: application/csv; ");
				// get data
				// file creation
				$file = fopen('php://output', 'w');

				fputcsv($file, $header);
				foreach ($reportData as $key=>$line){
				  $xsvData = fputcsv($file,$line);

				}

				fclose($file);
				exit;
				}else{
				 $this->session->set_userdata('branch_id', $params['branch_id']);
				 $this->session->set_userdata('report', "report_13");
				 $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				 redirect('admin/report/index');
				}
			} elseif ($export_type=='EXCEL') {
				ini_set('max_execution_time', 0);
            	ini_set('memory_limit','2048M');
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_refund_order_report_export($params);
				if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
			        $objPHPExcel->setActiveSheetIndex(0);
			        // set Header
			        $objPHPExcel->getActiveSheet()->setTitle(" REFUND ORDER REPORT ");
			        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ORDER NUMBER');
			        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT UHID');
			        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
			        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SCHEME NAME');
			        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'REFUND AMOUNT');
			        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'REFUND REMARK');
			        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DELIVERED BY');
			        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DELIVERED DATE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'EDP DATE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'ORDER DATE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'AGENT');
			        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'RECEIVED BY');
			        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'PRICE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'RECEIVED DATE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'COUNT PRODUCT');
			        $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'COUNT RECEIVED');
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Refund Type');
					
			         // set Row
			        $rowCount = 2;
			        foreach ($empInfo as $element) {

			            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['order_id']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_uhid']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['customer_name']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['order_type ']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['refund_price']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['remarks']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['branchName']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['order_date']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['orders_date']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['op_date']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['namesh']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_user']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['order_price']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['od_date']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['quantity']);
			            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['qty']);
						$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, ($element['transaction'])?'Wallet': '' );
			            $rowCount++;
			        }
			        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="Refund_ORDER_report.xlsx"');
					 $objWriter->save('php://output');
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					 $this->session->set_userdata('report', "report_13");
					 $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					 redirect('admin/report/index');
				}



			} elseif ($export_type=='PDF') {
				// get the HTML
				ini_set('max_execution_time', 0);
            	ini_set('memory_limit','2048M');
				ob_start();
				$reportData = $this->Report_model->get_refund_order_report_export($params);
			    include(APPPATH.'views/admin/report/print_refund_order.php');

			    if(!empty($reportData)){
				$html = ob_get_clean();
				include(APPPATH."third_party/mpdf60/mpdf.php");
				$mpdf=new mPDF('UTF-8', 'A4',9, 'dejavuserif');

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
				$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->WriteHTML($html);
				//$mpdf->AddPage();
				$mpdf->Output($filePath);
				$mpdf->Output();
				//$mpdf->Output( $filePath,'S');
				exit;
	          }else{
				$this->session->set_userdata('report', "report_14");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			   }
			}


	}


	function patient_open_free_medicine(){
	$export_type=html_escape($this->input->post('export_type'));

	$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'patient_id' => html_escape($this->input->post('patient_id')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date'))
	);

		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_model->get_patient_patient_open_free_medicine_export($params);
		
			// echo "<pre>";
			// print_r($empInfo);
			// die;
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
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="patient_open_free_medicine_report.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_15");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}



		}elseif($export_type=='PDF'){
			// get the HTML
				ob_start();
				$reportData = $this->Report_model->get_patient_patient_open_free_medicine_export($params);
			    include(APPPATH.'views/admin/report/print_patient_open_free_medicine.php');

			    if(!empty($reportData)){
					$html = ob_get_clean();
					include(APPPATH."third_party/mpdf60/mpdf.php");
					$mpdf=new mPDF('UTF-8', 'A4',9, 'dejavuserif');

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
					$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
					$mpdf->WriteHTML($stylesheet,1);
					$mpdf->WriteHTML($html);
					//$mpdf->AddPage();
					$mpdf->Output($filePath);
					$mpdf->Output();
					//$mpdf->Output( $filePath,'S');
					exit;
	          	}else{
					$this->session->set_userdata('report', "report_15");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
			   }
		}

	}



function retailsales_service_report(){
	$export_type=html_escape($this->input->post('export_type'));

	$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'patient_id' => html_escape($this->input->post('patient_id')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date'))
	);

		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');
			$patientTherapy = $this->Report_model->get_patient_therapy_report_export($params);
			$patientPackage = $this->Report_model->get_invoice_therapy_report_export($params);
			$patientConsultation = $this->Report_model->get_invoice_consultation_report_export($params);

			 $allData = array_merge($patientPackage,$patientConsultation,$patientTherapy);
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
		        	}else{
		        		$final_amount = 'N/A';
		        	}

		        	if ($element['final_amount'] > 0) {
		        		$order_amount = $element['final_amount'];
		        	}else{
		        		$order_amount = 'N/A';
		        	}
		        	$invoice = $element['invoice'];
	        		$uhid = $element['uhid'];
	        		if ($element['patientName']) {
	        			$patientName = $element['patientName'];
	        		}else{
	        			$patientName ='N/A';
	        		}
	        		if ($element['serviceName']) {
	        			$serviceName = $element['serviceName'];
	        		}else{
	        			$serviceName ='Consultation(fee)';
	        		}
	        		if ($element['prodcode']) {
	        			$prodcode = $element['prodcode'];
	        		}else{
	        			$prodcode ='N/A';
	        		}
	        		if ($element['quantity']) {
	        			$quantity = $element['quantity'];
	        		}else{
	        			$quantity =1;
	        		}
	        		if ($element['address']) {
	        			$address = $element['address'];
	        		}else{
	        			$address ='N/A';
	        		}
	        		if ($element['city']) {
	        			$city = $element['city'];
	        		}else{
	        			$city ='N/A';
	        		}
	        		if ($element['tehsil']) {
	        			$tehsil = $element['tehsil'];
	        		}else{
	        			$tehsil ='N/A';
	        		}
	        		if ($element['pin_code']) {
	        			$pin_code = $element['pin_code'];
	        		}else{
	        			$pin_code ='N/A';
	        		}
	        		if ($element['area']) {
	        			$area = $element['area'];
	        		}else{
	        			$area ='N/A';
	        		}
	        		if ($element['price']) {
	        			$price = $element['price'];
	        		}else{
	        			$price ='N/A';
	        		}
	        		if ($element['discount']) {
	        			$discount = $element['discount'];
	        		}else{
	        			$discount ='N/A';
	        		}
	        		if ($element['clinicName']) {
	        			$clinicName = $element['clinicName'];
	        		}else{
	        			$clinicName ='N/A';
	        		}
	        		if ($element['doctor_name']) {
	        			$doctor_name = $element['doctor_name'];
	        		}else{
	        			$doctor_name ='N/A';
	        		}
	        		if ($element['doctor_remark']) {
	        			$doctor_remark = $element['doctor_remark'];
	        		}else{
	        			$doctor_remark ='N/A';
	        		}
	        		if ($element['the_therapist_name']) {
	        			$the_therapist_name = $element['the_therapist_name'];
	        		}else{
	        			$the_therapist_name ='N/A';
	        		}
	        		if ($element['patient_type']) {
	        			$patient_type = $element['patient_type'];
	        		}else{
	        			$patient_type ='N/A';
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
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="retail_sales_service_report.xlsx"');
				$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_16");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}



		}elseif($export_type=='PDF'){
			// get the HTML
				ob_start();
				$patientTherapy = $this->Report_model->get_patient_therapy_report_export($params);
				$patientPackage = $this->Report_model->get_invoice_therapy_report_export($params);
				 $allData = array_merge($patientPackage,$patientTherapy);
			 //    $data = array_sort_by_column($allData, 'invoice');
				 $keys = array_column($allData, 'invoice');
				 array_multisort($keys, SORT_ASC, $allData);
			    include(APPPATH.'views/admin/report/print_retails_service_report.php');

			    if(!empty($allData)){
					$html = ob_get_clean();
					include(APPPATH."third_party/mpdf60/mpdf.php");
					$mpdf=new mPDF('UTF-8', 'A4',9, 'dejavuserif');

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
					$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
					$mpdf->WriteHTML($stylesheet,1);
					$mpdf->WriteHTML($html);
					//$mpdf->AddPage();
					$mpdf->Output($filePath);
					$mpdf->Output();
					//$mpdf->Output( $filePath,'S');
					exit;
	          	}else{
					$this->session->set_userdata('report', "report_15");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
			   }
		}

	}

public function retail_patient_wise_sale_summary(){
	$export_type=html_escape($this->input->post('export_type'));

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
		$empInfo = $this->Report_model->get_patient_wise_sale_summary_report($params);
		// echo "<pre>";
		// print_r($empInfo);
		// die;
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
		           	$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $total );

		            $rowCount++;
		        }
		        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="patient_wise_sale_summary_report.xlsx"');
				 $objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_17");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		}

	}
}

public function patient_register_summary(){
	$export_type=html_escape($this->input->post('export_type'));

	$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'uhid' => html_escape($this->input->post('uhid')),
		'patient_type' => html_escape($this->input->post('patient_type')),
		'contact_number'=>html_escape($this->input->post('contact_number')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date'))
	);
	if ($export_type=='EXCEL') {
		// load excel library
		$this->load->library('excel');
		$empInfo = $this->Report_model->patient_register($params);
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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:P1')->applyFromArray($styleArray);
				$rowCount = 2;
				foreach ($empInfo as $element) {
					// echo "<pre>";
				$emppanel_status = $this->Report_model->patient_panel_register($element['uhid']);
				$filestatus=$emppanel_status['file_status'];
				$payment_status = $emppanel_status['payment_status'];
					if ( $element['lama_patient_id']) {
						$status = "Lama ";
					}elseif($element['discharge_patient_id']){
						$status = "Discharge";
					}else{
						$status = "Continue";
					}
					if($element['start_date']){
						$start_date = date("d-m-Y", strtotime($element['start_date']));
					}else{
						$start_date = "";
					}

					if($element['end_date']){
						 $end_date = date("d-m-Y", strtotime($element['end_date']));
					}else{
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
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $status );
					$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $filestatus);
					$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['total_payment']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['mode_of_payment']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $payment_status );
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
		}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_18");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		}

	}else if($export_type=='PDF'){
		ob_start();

		$empInfo = $this->Report_model->patient_register($params);
		include(APPPATH.'views/clinic/report/print_patient_register.php');

		if(!empty($empInfo)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		  }else{
			$this->session->set_userdata('report', "report_18");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		  }
 }
}

function cod_sales_order_report_export(){
	$export_type=html_escape($this->input->post('export_type'));
	$params = array(
	'branch_id' => html_escape($this->input->post('branch_id')),
	'uhid' => html_escape($this->input->post('uhid')),
	'contact_no' => html_escape($this->input->post('contact_no')),
	'report_date' => html_escape($this->input->post('report_date')),
	'start_date' => html_escape($this->input->post('start_date')),
	'end_date' => html_escape($this->input->post('end_date')),
	);
   if($export_type=='CSV'){
		  $reportData = $this->Report_model->get_cod_sales_order_report_export($params);

		  $header = array("Order Number", "Order Date", "Customer ID", "Paitent Name", "Product Name","Product Code","HSN Code", "Quantity", "Address","State","District","Tehsil","Area","Pin Code","Product Price","Discount","Final Amount", "Clinic Name","GST Rate","Payment Method","Goods/Service","Payment remark");
		  if(!empty($reportData)){
			  $filename = 'retail_sales_order_report_'.date('Ymd').'.csv';
			  header("Content-Description: File Transfer");
			  header("Content-Disposition: attachment; filename=$filename");
			  header("Content-Type: application/csv; ");
			  // get data
			  // file creation
			  $file = fopen('php://output', 'w');

			  fputcsv($file, $header);
			   foreach ($reportData as $key=>$line){
				   if ($line['status'] != 'returned') {
					   fputcsv($file,$line);
				   }
			   }
			   fclose($file);
			   exit;
		  }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_11");
			   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			   redirect('admin/report/index');
		  }
   }elseif($export_type== 'EXCEL'){
            ini_set('max_execution_time', 0);
            ini_set('memory_limit','2048M');
		    $this->load->library('excel');
		   $empInfo = $this->Report_model->get_cod_sales_order_report_export($params);
		//    echo "<pre>";
		//    print_r($empInfo);
		//    die;
		   if (!empty($empInfo)) {
			   $objPHPExcel = new PHPExcel();
			   $objPHPExcel->setActiveSheetIndex(0);
			   // set Header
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
					$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'KS ORDER ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'ORDER TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'PAYMENT REMARK');
					$objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'ORDER STATUS');
					$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
				// set Row
			   $rowCount = 2;
			   foreach ($empInfo as $element) {
					   if ($element['status'] != 'returned') {
						if ($element['payment_method']) {
						   $payment_method = $element['payment_method'];
						}else{
						   $payment_method =  "N/A";
						}
						if ($element['doctor_name']) {
							$doctorname = $element['doctor_name'];
							}else{
								$doctorname = $element['doctorName'];
							}
					   if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ $sellTyep='S'; }else{ $sellTyep=''; }
					   $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['id']);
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
					   $objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['response_id']);
					   $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);
					   $objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['order_type']);
					   $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(15);
					   $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['payment_remark']);
					   $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
					   $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['delivery_status']);
					   $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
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
				header('Content-Disposition: attachment; filename="COD_prepaid_advance_sales_order_report.xlsx"');
				$objWriter->save('php://output');
		   }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_19");
			   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			   redirect('admin/report/index');
		   }


 }

}


function doctor_refferal_report()
{
    $data['manager'] = $this->Report_model->get_doctor_manager();
    $data['report'] = '';
    $data['_view'] = 'admin/report/doctor_refferal_report';
    $this->load->view('layouts/admin/body', $data);
}


function show_champion_report_sheet(){ 
    $export_type=html_escape($this->input->post('export_type'));
    $confirmed_type=html_escape($this->input->post('confirmed_type'));
    $UserID=$this->session->userdata('id');
    $params = array(
		'branch_id'=>$this->session->userdata('login_branch'),
        'added_by' => html_escape($this->input->post('added_by')),
        'report_date' => html_escape($this->input->post('report_date')),
        'start_date' => html_escape($this->input->post('start_date')),
        'end_date' => html_escape($this->input->post('end_date'))
    );
    // echo $params['added_by'];
	if( $confirmed_type == 'confimed'){
		if ($export_type == "EXCEL") {
			$this->load->library('excel');
			$report = $this->Report_model->get_doctor_confirmed_request_data($params);
       //print('<pre>');
       //print_r($report); die;
		    // $getDataByOrder = $this->Report_model->get_doctor_request_by_order_data($params);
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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'), ), ), );
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
				$rowCount = 2;
				foreach ($report as $element) {
					if ($element['status'] == 'confirmed') {  $is_clinic_visit = 1;  }else{ $is_clinic_visit = 0;  }
                        $sourceOfReference = ucwords(trim(str_replace('_', ' ', $element['source_of_reference'])));
					if ($element['uhid'] ) {
						$treatment_start = 1;

            $getPrice = $this->Report_model->get_prices_by_uhid($element['uhid']);
            $service = isset($getPrice['service_price']) ? $getPrice['service_price'] : "-";
            $product = isset($getPrice['product_price']) ? $getPrice['product_price'] : "-";
            $consultant = isset($getPrice['consultant_price']) ? $getPrice['consultant_price'] : "-";

						 if($element['appointment_patient_id']){
					  	   $patient_type = "OPD";
    					  }elseif($element['pt_patient_type'] == "ipd"){
    						$patient_type = "IPD";
    					  }elseif($element['pt_patient_type'] == "day_care"){
    						$patient_type = "DAY CARE";
    					  }else{
    						$patient_type = "-";
    					  }
					}else{
						 $treatment_start = 0;
						 $service = 0;
						 $product =0;
						 $consultant =0;
					}

              if(!empty($element['advance_amount'])) {
                $advanceAmountStatus = $element['advance_amount_status'];
              } else {
                $advanceAmountStatus = "";
              }

              if(!empty($element['pending_amount'])) {
                $pendingAmountStatus = $element['pending_amount_status'];
              } else {
                $pendingAmountStatus = "";
              }


    		 //$total = $this->Report_model->get_patient_payment_wise($element['uhid']);
             $totalAmount = $service+$product+$consultant;
             //$advanceAmount = $this->Report_model->getAdvanceAmount($element['uhid']);
             // echo "Total: ".$totalAmount; die;
    			$commission = ($service +  $product+ $consultant)/100 *5;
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
    			if($UserID==275 || $UserID==695 || $UserID==837 ){
    			  $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['contact_number']);
    			}else{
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
                if($UserID==275 || $UserID==695  || $UserID==837){
    			  $objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['alternate_number']);
    			}else{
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
			}else{
				// $this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_18");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/doctor_refferal_report');
			}
		}else if($export_type=='PDF'){
	  ob_start();

	  $payInfo = $this->Report_model->get_request_data($params);
	  include(APPPATH.'views/doctor/report/print_champ_report.php');

	  if(!empty($payInfo)){
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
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
		$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($html);
		//$mpdf->AddPage();
		$mpdf->Output($filePath);
		$mpdf->Output();
		//$mpdf->Output( $filePath,'S');
		exit;
		}else{
		$this->session->set_userdata('report', "report_18");
		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		redirect('admin/report/doctor_refferal_report');
		}
	  }
	}else{
		if ($export_type == "EXCEL") {
			$this->load->library('excel');
			$report = $this->Report_model->get_doctor_request_data($params);
		   // $getDataByOrder = $this->Report_model->get_doctor_request_by_order_data($params);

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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'), ), ), );
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
				$rowCount = 2;
				foreach ($report as $element) {

					if ($element['status'] == 'confirmed') {  $is_clinic_visit = 1;  }else{ $is_clinic_visit = 0;  }
					if ($element['uhid'] ) {
						$treatment_start = 1;
            $getPrice = $this->Report_model->get_prices_by_uhid($element['uhid']);
            $service = isset($getPrice['service_price']) ? $getPrice['service_price'] : "-";
            $product = isset($getPrice['product_price']) ? $getPrice['product_price'] : "-";
            $consultant = isset($getPrice['consultant_price']) ? $getPrice['consultant_price'] : "-";
           
	                   if($element['appointment_patient_id']){
							$patient_type = "OPD";
						}elseif($element['pt_patient_type'] == "ipd"){
							$patient_type = "IPD";
						}elseif($element['pt_patient_type'] == "day_care"){
							$patient_type = "DAY CARE";
						}else{
							$patient_type = "-";
						}
					}else{
						 $treatment_start = 0;
						 $service = 0;
						 $product = 0;
						 $consultant = 0;
						 //$total_price = "-";
						 $patient_type ="-";
					}


          if(!empty($element['advance_amount'])) {
            $advanceAmountStatus = $element['advance_amount_status'];
          } else {
            $advanceAmountStatus = "";
          }

          if(!empty($element['pending_amount'])) {
            $pendingAmountStatus = $element['pending_amount_status'];
          } else {
            $pendingAmountStatus = "";
          }

          $totalAmount = $service+$product+$consultant;
		  $commission = ($service +  $product+ $consultant)/100 *5;
          //$advanceAmount = $this->Report_model->getAdvanceAmount($element['uhid']);

				if($element['confirm_branch_name']){
				 //$branch = $this->Report_model->branch_name_details($element['confirm_branch_id']);
					$element['confirm_branch_name'];
				}else{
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
					if($UserID==275 || $UserID==695 || $UserID==837){
					  $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['contact_number']);
					}else{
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
					if($UserID==275 || $UserID==695 || $UserID==837){
					  $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['alternate_number']);
					}else{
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
			}else{
				// $this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_18");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/doctor_refferal_report');
			}
		}else if($export_type=='PDF'){
	  ob_start();

	  $payInfo = $this->Report_model->get_request_data($params);
	  include(APPPATH.'views/doctor/report/print_champ_report.php');

	  if(!empty($payInfo)){
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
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
		$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($html);
		//$mpdf->AddPage();
		$mpdf->Output($filePath);
		$mpdf->Output();
		//$mpdf->Output( $filePath,'S');
		exit;
		}else{
		$this->session->set_userdata('report', "report_18");
		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		redirect('admin/report/doctor_refferal_report');
		}
	  }
	}



}


public function old_new_register_report_export(){
	$export_type=html_escape($this->input->post('export_type'));
	$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date')),
	);
	if($export_type=="EXCEL"){
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','2048M');
		$this->load->library('excel');
		$empInfoArr = $this->Report_model->getActivePatientsFromDate($params);
	    //echo "<pre>"; print_r($empInfoArr);
	    $opdPatients=$empInfoArr['opd_patients'];
	    $ipdPatients=$empInfoArr['ipd_patients'];
	    $patientArr = array_merge($opdPatients, $ipdPatients);
	    $tempArr = array_unique(array_column($patientArr, 'uhid'));
        $empInfo=array_intersect_key($patientArr, $tempArr);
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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($styleArray);
			// set Row
		   $rowCount = 2;
		   foreach ($empInfo as $element) {
				   $regDate=date("Y-m-d", strtotime($element['reg_date']));
				   $apnDate=date("Y-m-d", strtotime($element['apn_date']));
				   $patDate=date("Y-m-d", strtotime($element['pat_date']));
				   if($regDate == $apnDate){
					   $patient_type = "New";
						$new_total += count($patient_type);
				   }else{
					   $patient_type = "Old";
					   $old_total += count($patient_type);
				   }

					if($element['service_name']){
					   $service = "S";
						$service_total += count($service);
					}else{
						$service = "-";
					}

					if($element['medicine_name']){
						$product = "P";
						$product_total += count($product);
					}else{
						$product = "-";
					}
				   if($patient_type == "New"){
					   if($element['service_name']){
						   $new_service_total += count($service);
					   }

					   if($element['medicine_name']){
						   $new_product_total += count($product);
					   }
				   }elseif($patient_type == "Old"){
					   if($element['service_name']){
						   $old_service_total += count($service);
					   }
					   if($element['medicine_name']){
						  $old_product_total += count($product);
					   }

				   }

				    if($element['type']){
						if($element['type']== "ipd"){
							$type = "IPD";
						}elseif($element['type']== "day_care"){
							$type = "DAY CARE";
						}
					}elseif($element['opdtype']){
						$type = "OPD";
					}

					if($element['apn_date']){
						$regdate =  date("d-m-Y", strtotime($element['apn_date']));
					}else{
						$regdate =  date("d-m-Y", strtotime($element['pat_date']));
					}

					 if($key=array_search($element['uhid'], array_column($ipdPatients, 'uhid')) !== false)
				     {
                      $shiftedTo=strtoupper($ipdPatients[$key]['type']);
                     }else{
                      $shiftedTo="N\A";
                     }

				   $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
				   $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
				   $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['address']);
				   $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $patient_type);
				   $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $service );
				   $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $product );
				   $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $type );
				   $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $shiftedTo );
				   $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
				   $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount,$regdate );
				   $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
				   $rowCount++;


		   }


		   $objPHPExcel->getActiveSheet()->getStyle(
			'A1:'.
			$objPHPExcel->getActiveSheet()->getHighestColumn() .
			$objPHPExcel->getActiveSheet()->getHighestRow()
		)->applyFromArray($borderStyleArray);
			$total_val = $new_total + $old_total;
			$total_new_service_per = $new_service_total + $new_product_total;
			$total_old_service_per = $old_service_total + $old_product_total;
			$old_percentage = number_format(($old_total / $total_val) * 100,2);
			$new_percentage = number_format(($new_total / $total_val) * 100,2);
			$new_service_per = number_format(($new_service_total / $new_total) * 100,2);
			$new_medicine_per = number_format(($new_product_total / $new_total) * 100,2);
			$old_medicine_per = number_format(($old_product_total / $old_total) * 100,2);
			$old_service_per = number_format(($old_service_total / $old_total) * 100,2);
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
			$objPHPExcel->getActiveSheet()->SetCellValue('L2', $old_percentage.'%');
			$objPHPExcel->getActiveSheet()->SetCellValue('M2', $old_medicine_per.'%');
			$objPHPExcel->getActiveSheet()->SetCellValue('N2', $old_service_per.'%');
			$objPHPExcel->getActiveSheet()->SetCellValue('K3', 'New Patient');
			$objPHPExcel->getActiveSheet()->SetCellValue('L3', $new_percentage.'%');
			$objPHPExcel->getActiveSheet()->SetCellValue('M3', $new_medicine_per.' %');
			$objPHPExcel->getActiveSheet()->SetCellValue('N3', $new_service_per.' %');
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			header("Content-Type: application/vnd.ms-excel");
			header('Content-Disposition: attachment; filename="old_new_register_report_export.xlsx"');
			$objWriter->save('php://output');
	   }else{
		   $this->session->set_userdata('branch_id', $params['branch_id']);
		   $this->session->set_userdata('report', "report_20");
		   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
		   redirect('admin/report/index');
	   }
	}
}


function patient_registration_export(){
         $UserID=$this->session->userdata('id');
		 $export_type=html_escape($this->input->post('export_type'));
		 $patient_type=html_escape($this->input->post('patient_type'));
		 $params = array(
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
		 'branch_id' => html_escape($this->input->post('branch_id')),
    	 );
	  if($export_type=='CSV'){
         if($patient_type=='OPD'){
		   $reportData = $this->Report_model->get_opd_patient_report($params);
		   $header = array("Patient Name","UHID","Age","GEN","Contact No","Diagnosis","Consultant Name","Date","Remarks");
		 }elseif($patient_type=='IPD'){
		   $reportData = $this->Report_model->get_ipd_patient_report($params);
		   $header = array("Patient Name","UHID","Bed Number","Age","GEN","Contact No","Diagnosis","Consultant Name","DOA","DOD","Remarks");
		 }else{
         	$reportData = $this->Report_model->get_daycare_patient_report($params);
		    $header = array("Patient Name","UHID","Age","GEN","Contact No","Diagnosis","Consultant Name","DOA","DOD","Remarks");
		 }

		   if(!empty($reportData)){
		   // file name
		   $filename = $patient_type.'_Patient_Report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   header('Expires: 0');
           header('Pragma: no-cache');
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		    exit;
		    //$this->session->set_flashdata('success', 'CSV downloaded successfully');
			//redirect('admin/report/index');
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
            $this->session->set_userdata('report', "report_22");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				$this->load->library('excel');
				$empAllData= $this->Report_model->get_all_patient_report($params);
				$empInfoOpd = $this->Report_model->get_opd_patient_report($params);
				$empInfoIpd = $this->Report_model->get_ipd_patient_report($params);
				$empInfoDayCare = $this->Report_model->get_daycare_patient_report($params);
		// 	echo '<pre>';
		// 	print_r($empAllData);
		 // echo '</pre>';
			// die;
					$objPHPExcel = new PHPExcel();
			        $objPHPExcel->setActiveSheetIndex(0);

		        // set Header


                      if($patient_type=='OPD'){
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

					          // set Row
					        $rowCount = 2;
					        foreach ($empInfoOpd as $element) {
					            if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
					        	if($element['pre_booking']=='yes'){
					        	   	if($element['pre_booking_status']=='confirm'){
		                           	$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
						            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['date_app']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);
						            $rowCount++;
						           }
					        	}else{

				        		 	$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
						            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
						            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['date_app']);
						        $rowCount++;
						       }

					        }
					        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="opd_patient_report.xlsx"');
							 $objWriter->save('php://output');
			        	}else{
			        		$this->session->set_userdata('branch_id', $params['branch_id']);
				            $this->session->set_userdata('report', "report_22");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
			        	}


			        }elseif($patient_type=='IPD'){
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

					          // set Row
					        $rowCount = 2;
					        foreach ($empInfoIpd as $element) {
					            if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
					        	if($element['pre_booking']=='yes'){
					        		if($element['pre_booking_status']=='confirm'){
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
							            $rowCount++;
							     	}
					        	}else{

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
							            $rowCount++;
						       }
					        }
					        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="ipd_patient_report.xlsx"');
							 $objWriter->save('php://output');
			        	}else{
			        		$this->session->set_userdata('branch_id', $params['branch_id']);
				            $this->session->set_userdata('report', "report_22");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
			        	}

			        }elseif($patient_type=='daycare'){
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


					          // set Row
					        $rowCount = 2;
					        foreach ($empInfoDayCare as $element) {
					            if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
					        	if($element['pre_booking']=='yes'){
					        		if($element['pre_booking_status']=='confirm'){
							            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
							            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);
							            $rowCount++;
							        }
							    }else{
							    		$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $contactNumber);
							            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['branch_name']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['doctor_name']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
							            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['remark']);
							            $rowCount++;
							    }
					        }
					        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="daycare_patient_report.xlsx"');
							 $objWriter->save('php://output');
			        	}else{
			        		$this->session->set_userdata('branch_id', $params['branch_id']);
				            $this->session->set_userdata('report', "report_22");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
			        	}

			        }else{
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

					          // set Row
					        $rowCount = 2;
					        foreach ($empAllData as $element) {
					            if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
					        	if($element['type']) {
					        	    $setType=$element['type'];
					        	} else {
					        		$setType = "OPD";
					        	}

					        	if($element['pre_booking']=='yes'){
					        		if($element['pre_booking_status']=='confirm'){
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
						            $rowCount++;
						           }
					        	}else{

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
							        $rowCount++;
							       }
					           }
					        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="all_patient_report.xlsx"');
							 $objWriter->save('php://output');
			        	}else{
			        		$this->session->set_userdata('branch_id', $params['branch_id']);
				            $this->session->set_userdata('report', "report_22");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
			        	}
		          }
			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();
			if($patient_type=='OPD'){
		    $reportData = $this->Report_model->get_opd_patient_report($params);
			include(APPPATH.'views/admin/report/print_opd_template.php');
		   }elseif($patient_type=='IPD'){
		    $reportData = $this->Report_model->get_ipd_patient_report($params);
		    include(APPPATH.'views/admin/report/print_ipd_template.php');
		   }else{
         	$reportData = $this->Report_model->get_daycare_patient_report($params);
			include(APPPATH.'views/admin/report/print_daycare_template.php');
		   }

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_22");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}
function patient_detail_registration_export(){
         $UserID=$this->session->userdata('id');
		 $export_type=html_escape($this->input->post('export_type'));
		 $patient_type=html_escape($this->input->post('patient_type'));
		 $params = array(
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
		 'branch_id' => html_escape($this->input->post('branch_id')),
    	 );
	  if($export_type=='CSV'){
         if($patient_type=='OPD'){
		   $reportData = $this->Report_model->get_opd_detail_patient_report($params);
		   $header = array("Patient Name","UHID","Age","GEN","Contact No","Diagnosis","Consultant Name","Date","Remarks");
		 }elseif($patient_type=='IPD'){
		   $reportData = $this->Report_model->get_ipd_patient_report($params);
		   $header = array("Patient Name","UHID","Bed Number","Age","GEN","Contact No","Diagnosis","Consultant Name","DOA","DOD","Remarks");
		 }else{
         	$reportData = $this->Report_model->get_daycare_patient_report($params);
		    $header = array("Patient Name","UHID","Age","GEN","Contact No","Diagnosis","Consultant Name","DOA","DOD","Remarks");
		 }

		   if(!empty($reportData)){
		   // file name
		   $filename = $patient_type.'_Patient_Report_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   header('Expires: 0');
           header('Pragma: no-cache');
		   // get data
		   // file creation
		   $file = fopen('php://output', 'w');

		   fputcsv($file, $header);
		   foreach ($reportData as $key=>$line){
			 fputcsv($file,$line);
		   }
		   fclose($file);
		    exit;
		    //$this->session->set_flashdata('success', 'CSV downloaded successfully');
			//redirect('admin/report/index');
		   }else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
            $this->session->set_userdata('report', "detail_registration");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	   }elseif ($export_type=='EXCEL') {
				//$fileName = 'data-' . time() . '.xlsx';
				// load excel library
				ini_set('memory_limit', '1024M');
				$this->load->library('excel');
				$objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);


				if($patient_type=='OPD'){
					$empInfoOpd = $this->Report_model->get_opd_detail_patient_report($params);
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
						

						// set Row
						$rowCount = 2;
						foreach ($empInfoOpd as $element) {

							$allergies = parseSerializedField($element['allergies']);
							$addiction = parseSerializedField($element['addiction']);
							$formattedHeight = cleanHeight($element['height']);
							$dateOnly = substr($element['created_at'], 0, 10); 
							if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
							if($element['pre_booking']=='yes'){
								if($element['pre_booking_status']=='confirm'){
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
									$rowCount++;
								}
							}else{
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
								$rowCount++;
							}

						}
						$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="opd_detail_patient_report.xlsx"');
							$objWriter->save('php://output');
					}else{
						$this->session->set_userdata('branch_id', $params['branch_id']);
						$this->session->set_userdata('report', "detail_registration");
						$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						redirect('admin/report/index');
					}


				}elseif($patient_type=='IPD'){
					$empInfoIpd = $this->Report_model->get_ipd_detail_patient_report($params);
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
							// set Row
						
							// set Row
						$rowCount = 2;
						foreach ($empInfoIpd as $element) {

							$allergies = parseSerializedField($element['allergies']);
							$addiction = parseSerializedField($element['addiction']);
							$formattedHeight = cleanHeight($element['height']);
							$dateOnly = substr($element['registration_at'], 0, 10); 
							if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
							if($element['pre_booking']=='yes'){
								if($element['pre_booking_status']=='confirm'){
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
									$rowCount++;
								}
							}else{

									$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
									$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
									$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
									$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bed_number']);
									$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
									$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['marital_status']);
									$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['aadhar_card_no']);
									$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['gender']); // moved here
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
									$rowCount++;
							}
						}
						$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="ipd_patient_report.xlsx"');
							$objWriter->save('php://output');
					}else{
						$this->session->set_userdata('branch_id', $params['branch_id']);
						$this->session->set_userdata('report', "report_22");
						$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						redirect('admin/report/index');
					}

				}elseif($patient_type=='daycare'){
					$empInfoDayCare = $this->Report_model->get_daycare_detail_patient_report($params);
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


							// set Row
						$rowCount = 2;
						foreach ($empInfoDayCare as $element) {
							$allergies = parseSerializedField($element['allergies']);
							$addiction = parseSerializedField($element['addiction']);
							$formattedHeight = cleanHeight($element['height']);
							$dateOnly = substr($element['registration_at'], 0, 10); 
							$dateCreated = substr($element['created_at'], 0, 10);
							if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
							if($element['pre_booking']=='yes'){
								if($element['pre_booking_status']=='confirm'){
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
									$rowCount++;
								}
							}else{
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
									$rowCount++;
							}
						}
						$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="daycare_patient_report.xlsx"');
							$objWriter->save('php://output');
					}else{
						$this->session->set_userdata('branch_id', $params['branch_id']);
						$this->session->set_userdata('report', "report_22");
						$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						redirect('admin/report/index');
					}

				}else{
					$empAllData= $this->Report_model->get_all_detail_patient_report($params);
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

							// set Row
						$rowCount = 2;
						foreach ($empAllData as $element) {

							$allergies = parseSerializedField($element['allergies']);
							$addiction = parseSerializedField($element['addiction']);
							$formattedHeight = cleanHeight($element['height']);
							$dateOnly = substr($element['registration_at'], 0, 10); 
							$dateApp = substr($element['date_app'], 0, 10); 
							if($UserID==275 || $UserID==695){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
							if($element['type']) {
								$setType=$element['type'];
							} else {
								$setType = "OPD";
							}

							if($element['pre_booking']=='yes'){
								if($element['pre_booking_status']=='confirm'){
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
								$rowCount++;
								}
							}else{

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
								$rowCount++;
								}
							}
						$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
							header("Content-Type: application/vnd.ms-excel");
							header('Content-Disposition: attachment; filename="all_patient_report.xlsx"');
							$objWriter->save('php://output');
					}else{
						$this->session->set_userdata('branch_id', $params['branch_id']);
						$this->session->set_userdata('report', "report_22");
						$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						redirect('admin/report/index');
					}
				}
			}else if($export_type=='PDF'){
		   // get the HTML
			ob_start();
			if($patient_type=='OPD'){
		    $reportData = $this->Report_model->get_opd_patient_report($params);
			include(APPPATH.'views/admin/report/print_opd_template.php');
		   }elseif($patient_type=='IPD'){
		    $reportData = $this->Report_model->get_ipd_patient_report($params);
		    include(APPPATH.'views/admin/report/print_ipd_template.php');
		   }else{
         	$reportData = $this->Report_model->get_daycare_patient_report($params);
			include(APPPATH.'views/admin/report/print_daycare_template.php');
		   }

			if(!empty($reportData)){
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
          }else{
			$this->session->set_userdata('report', "report_22");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		   }
	  }

	}
	//patient date entry report
		 function patient_entry_export(){
				$export_type=html_escape($this->input->post('export_type'));

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'patient_id' => html_escape($this->input->post('patient_id')),
					'report_date' => html_escape($this->input->post('report_date')),
					'start_date' => html_escape($this->input->post('start_date')),
					'end_date' => html_escape($this->input->post('end_date'))
				);

					if ($export_type=='EXCEL') {
						// load excel library
						$this->load->library('excel');
						$empInfo = $this->Report_model->get_patient_entry_report($params);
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
							 header("Content-Type: application/vnd.ms-excel");
							 header('Content-Disposition: attachment; filename="patient_entry_export.xlsx"');
							 $objWriter->save('php://output');
						}else{
							$this->session->set_userdata('branch_id', $params['branch_id']);
							$this->session->set_userdata('report', "report_24");
							$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
							redirect('admin/report/index');
						}

					}elseif($export_type=='PDF'){
						// get the HTML
							ob_start();
							$reportData = $this->Report_model->get_patient_entry_report($params);
						    include(APPPATH.'views/admin/report/print_patient_entry.php');

						    if(!empty($reportData)){
								$html = ob_get_clean();
								include(APPPATH."third_party/mpdf60/mpdf.php");
								$mpdf=new mPDF('UTF-8', 'A4',9, 'dejavuserif');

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
								$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
								$mpdf->WriteHTML($stylesheet,1);
								$mpdf->WriteHTML($html);
								//$mpdf->AddPage();
								$mpdf->Output($filePath);
								$mpdf->Output();
								//$mpdf->Output( $filePath,'S');
								exit;
				          	}else{
								$this->session->set_userdata('report', "report_24");
								$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
								redirect('admin/report/index');
						   }
					}

	}

  function patient_diet_report_export(){
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

			if ($export_type=='EXCEL') {
				// load excel library
				$this->load->library('excel');
				$empInfo = $this->Report_model->get_patient_diet_report($params);
				// echo "<pre>";
				// print_r($empInfo);
        // echo "</pre>";
				// die;
				if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
				  $objPHPExcel->setActiveSheetIndex(0);
					// set Header
				  $objPHPExcel->getActiveSheet()->setTitle("PATIENT DIET REPORT");
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:L1');
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT DIET REPORT'.PHP_EOL. date('F j, Y'));
					$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setWrapText(true);
					$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(12);
				   $style_cell = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,));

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
						foreach($empInfo as $index => $columns) {
						foreach($columns as $key => $value) {
						if ($key == 'uhid') {
						$filtered[$value][] = $columns;
						  }
						   }
							}
						$i=0;
					$rowCount = 3;
				foreach ($filtered as $element) {
						// 	echo "<pre>";
						// print_r($dietreprt['diet_schedule']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element[0]['patient']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element[0]['uhid']);
					 foreach($element as $key => $value) {
						// echo "<pre>";
						// print_r($value);
						// die;
						$floorId = $value['floor_id'];
						$this->db->select('floor.floor');
						$this->db->where_in('floor.id',$floorId);
						$result = $this->db->get('floor')->result_array();
						foreach($result as $r1) {
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $r1['floor']);
				 }}
				   foreach($element as $key => $value) {
						$roomId = $value['room_id'];
						$this->db->select('room.room_type,room.room_number');
						$this->db->where_in('room.id',$roomId);
						$result = $this->db->get('room')->result_array();
						foreach($result as $r2) {
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $r2['room_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $r2['room_number']);
					}}
					 foreach($element as $key => $value) {
						$bedId = $value['bed_number'];
						$this->db->select('beds.bed_number');
						$this->db->where_in('beds.id',$bedId);
						$result = $this->db->get('beds')->result_array();
						foreach($result as $r3) {
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $r3['bed_number']);
					}}
					foreach($element as $key => $value) {
						$diagnoId = $value['diagnosis_id'];
						$this->db->select('diagnosis.name');
						$this->db->where_in('diagnosis.id',$diagnoId);
						$result = $this->db->get('diagnosis')->result_array();
						foreach($result as $r4) {
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $r4['name']);
					 }}

					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element[0]['room_service']);
					foreach ($element as $dietreprt) {
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $dietreprt['diet_schedule']);
					$myString = $dietreprt['diet_detail'];
					$myArray = explode(',', $myString);
					   $categoryArr = $this->Diet_model->get_diet_category_list();

					//echo count($categoryArr);
				for($i=0;$i<count($categoryArr);$i++)
				 {

					$dietArr = $this->Diet_model->get_diet_by_parent_id_name($categoryArr[$i]['id']);
					 //print_r($categoryArr[$i]['diet']);

					if(!empty($dietArr)){
						if(in_array($dietArr[0]["id"], $myArray)){
						   // echo "<b>".$categoryArr[$i]['diet']."</b>: ";
							  $category= $categoryArr[$i]['diet'];
							foreach($dietArr as $diet){
								// echo $diet['diet'].', ';
								$dietsub=$diet['diet'];
								// echo  $category." - ".$dietsub .'<br>';
								$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
								$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $category.":-" .$dietsub.",");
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
				}else{
					$this->session->set_userdata('branch_id', $params['branch_id']);
					$this->session->set_userdata('report', "report_23");
					$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
					redirect('admin/report/index');
				}
			}elseif($export_type=='PDF'){
				// get the HTML
					ob_start();
					$reportData = $this->Report_model->get_patient_diet_report($params);
					include(APPPATH.'views/admin/report/print_patient_diet.php');

					if(!empty($reportData)){
						$html = ob_get_clean();
						include(APPPATH."third_party/mpdf60/mpdf.php");
						$mpdf=new mPDF('UTF-8', 'A4',9, 'dejavuserif');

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
						$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
						$mpdf->WriteHTML($stylesheet,1);
						$mpdf->WriteHTML($html);
						//$mpdf->AddPage();
						$mpdf->Output($filePath);
						$mpdf->Output();
						//$mpdf->Output( $filePath,'S');
						exit;
					  }else{
						$this->session->set_userdata('report', "report_23");
						$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
						redirect('admin/report/index');
				   }
			   }
		}


    function patient_opd_sla_report_export(){
      $export_type=html_escape($this->input->post('export_type'));

      $params = array(
        'branch_id' => html_escape($this->input->post('branch_id')),
        'patient_id' => html_escape($this->input->post('patient_id')),
         'doctor' => html_escape($this->input->post('doctor')),
        'report_date' => html_escape($this->input->post('report_date')),
        'start_date' => html_escape($this->input->post('start_date')),
        'end_date' => html_escape($this->input->post('end_date'))
      );


        if ($export_type=='EXCEL') {
          // load excel library
          $this->load->library('excel');
          $empInfo = $this->Report_model->get_patient_opd_sla_report($params);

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
			  if($element['apn_id']){
				$doctorID = $element['apn_id'];
			  }elseif($element['pat_id']){
				$doctorID = $element['pat_id'];
			  }else{
				$doctorID = $element['doctor_id'];
			  }

              $this->db->select('doctor.name');
              $this->db->where_in('doctor.id',$doctorID);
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
                if($getType == "") {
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
            if($date2->y != 0) {
              $getYears = $date2->y.'Years,';
            } else {
              $getYears = "";
            }

            if ($date2->m != 0) {
              $getMonths = $date2->m.' Months,';
            } else {
              $getMonths = "";
            }

            if($date2->d != 0) {
              $getDays = $date2->d.' Days,';
            } else {
              $getDays = "";
            }

            if($date2->h != 0) {
              $getHours = $date2->h.' Hours,';
            } else {
              $getHours = "";
            }

            if($date2->i != 0) {
              $getMinutes = $date2->i.' Minutes,';
            } else {
              $getMinutes = "";
            }

             $getHoursMinute = $getYears."".$getMonths."".$getDays."".$getHours."".$getMinutes."".$getSeconds;
            $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $getHoursMinute);


            $rowCount++;
            }
            $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
             header("Content-Type: application/vnd.ms-excel");
             header('Content-Disposition: attachment; filename="patient_opd_sla_report_export.xlsx"');
             $objWriter->save('php://output');
          }else{
            $this->session->set_userdata('branch_id', $params['branch_id']);
            $this->session->set_userdata('report', "report_24");
            $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
            redirect('admin/report/index');
          }
        }
      }


function patient_order_sale_report_export(){
		 $export_type=html_escape($this->input->post('export_type'));
		 $params = array(
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
		 'branch_id' => html_escape($this->input->post('branch_id')),
		 'contact_number' => html_escape($this->input->post('contact_number')),
    	 );
	  if($export_type=='EXCEL') {
		 	//$fileName = 'data-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');
			$empAllData= $this->Report_model->get_patient_order_sale_report($params);
         // $empAllData = array_unique($empAllData, SORT_REGULAR);
		 	// echo '<pre>';
		 	// print_r($empAllData);
		    // echo '</pre>';
			// die;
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

				  // set Row
				$rowCount = 2;
				foreach ($empAllData as $element){
			      if(!empty($element['end_date'])) {
                    $dischargeDate = date("d-m-Y", strtotime($element['end_date']));
                  } else {
                    $dischargeDate = "";
                  }
                  if($element['patient_type']=='opd'){
                     $startDate= date("d-m-Y", strtotime($element['app_doa']));
                  }else{
                     $startDate= date("d-m-Y", strtotime($element['pt_doa']));
                  }
					if($params['contact_number']=='yes'){ $contactNumber=$element['contact_number']; }else{ $contactNumber=''; }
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
					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="patient_order_sale_report.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_26");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}



		}

	}


  function branch_consultancy_report_export(){
	error_reporting(E_ALL);
ini_set('display_errors', 1);
		$export_type=html_escape($this->input->post('export_type'));

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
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
			'PAYMENT METHOD',
			'DATE'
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
				isset($element['payment_method']) ? $element['payment_method'] : '',
				isset($element['order_date']) ? $element['order_date'] : ''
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


  function patient_order_summary_export(){
$export_type=html_escape($this->input->post('export_type'));
// echo $export_type; die;
$params = array(
 'branch_id' => html_escape($this->input->post('branch_id')),
 'patient_id' => html_escape($this->input->post('patient_id')),
 'report_date' => html_escape($this->input->post('report_date')),
 'start_date' => html_escape($this->input->post('start_date')),
 'end_date' => html_escape($this->input->post('end_date'))
);

 if ($export_type=='EXCEL') {
   // load excel library
   $this->load->library('excel');
   $empInfo = $this->Report_model->get_order_summary_export($params);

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

          $countUhid = $this->Report_model->countPatientBYUHID($element['uhid']);
          if($countUhid == 1) {
            $repeatType = "No";
          } else {
            $repeatType = "Yes";
          }

          if(!empty($element['resale_id'])) {
            $orderNumber = $element['id']." (999)";
          } else {
            $orderNumber = $element['id'];
          }

          $getMedicineDays = $element['days'];
          $patient_medicine_created_at = $element['patient_medicine_created_at'];
          $medicine_created_at = date("Y-m-d", strtotime($patient_medicine_created_at." + ".$getMedicineDays." days"));
          $todatDate = date("Y-m-d");
          $day_diff = strtotime($todatDate) - strtotime($medicine_created_at);
          $countDays = floor($day_diff/(60*60*24));
          // echo "add days: ".$getMedicineDays." original date: ".$patient_medicine_created_at." days added: ".$medicine_created_at;
          // echo "<br>";
          // echo "Today Date: ".$todatDate." days difference: ".$day_diff." count days: ".$countDays;
          // die;
          // $addDaysInMedicine = date('Y-m-d', strtotime($Date. ' + 10 days'));
          // echo $repeatType; die;
        // if($element['branch_name']){
        //    $branch = $this->Report_model->branch_name_details($element['branch_name']);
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
   }else{
     $this->session->set_userdata('branch_id', $params['branch_id']);
     $this->session->set_userdata('report', "report_24");
     $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
     redirect('admin/report/index');
   }

 }elseif($export_type=='PDF'){
   // get the HTML
     ob_start();
     $reportData = $this->Report_model->get_patient_entry_report($params);
       include(APPPATH.'views/admin/report/print_patient_entry.php');

       if(!empty($reportData)){
       $html = ob_get_clean();
       include(APPPATH."third_party/mpdf60/mpdf.php");
       $mpdf=new mPDF('UTF-8', 'A4',9, 'dejavuserif');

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
       $stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
       $mpdf->WriteHTML($stylesheet,1);
       $mpdf->WriteHTML($html);
       //$mpdf->AddPage();
       $mpdf->Output($filePath);
       $mpdf->Output();
       //$mpdf->Output( $filePath,'S');
       exit;
           }else{
       $this->session->set_userdata('report', "report_24");
       $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
       redirect('admin/report/index');
      }
 }

}


function patient_wallet_report(){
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

		if( empty($result) ){
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_21");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		}


		ini_set('max_execution_time', 0);
		ini_set('memory_limit','2048M');
		if( $export_type == 'PDF' ){
			ob_start();
			include(APPPATH.'views/admin/report/print_patient_wallet_report.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			$mpdf->SetDisplayMode('fullpage');
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			$mpdf->Output($filePath);
			$mpdf->Output();
			exit;
		}elseif($export_type== 'EXCEL'){
			    $this->load->library('excel');
			    $objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);

			    $objPHPExcel->getActiveSheet()->setTitle(" RETAIL SALES ORDER REPORT ");
				$excelColumn = [
					'A1' => 'Patient Name', 'B1' => 'Patient UHID',
					'C1' => 'Package Type', 'D1' => 'Amount',
					'E1' => 'Discount %', 'F1' => 'Remaning Amount',
					'G1' => 'Order Id', 'H1' => 'Tracking Id',
					'I1' => 'Payment Method', 'J1' => 'Expire',
					'K1' => 'Status', 'L1' => 'Created Date'
				];

				$excelColumnKey = $resultOverRide = [];
				foreach($excelColumn as $key => $value){
					$excelColumnKey[] = $key;
					$objPHPExcel->getActiveSheet()->SetCellValue($key, $value);
				}

				$excelColumnCount = 2;
				foreach( $result as $key => $value ){
					$resultOverRide[$key][ substr($excelColumnKey[0],0,-1) . $excelColumnCount ]  = $value->patient_name;
					$resultOverRide[$key][substr($excelColumnKey[1],0,-1) . $excelColumnCount]  = $value->patient_id;
					$resultOverRide[$key][substr($excelColumnKey[2],0,-1) . $excelColumnCount]  = $value->type." Months";
					$resultOverRide[$key][substr($excelColumnKey[3],0,-1) . $excelColumnCount]  = number_format($value->amount,2);
					$resultOverRide[$key][substr($excelColumnKey[4],0,-1) . $excelColumnCount]  = $value->discount."%";
					$resultOverRide[$key][substr($excelColumnKey[5],0,-1) . $excelColumnCount]  = number_format($value->pwrm,2);
					$resultOverRide[$key][substr($excelColumnKey[6],0,-1) . $excelColumnCount]  = ($value->order_id)?$value->order_id:'N/A';
					$resultOverRide[$key][substr($excelColumnKey[7],0,-1) . $excelColumnCount ]  = ($value->tracking_id)?$value->tracking_id:'N/A';
					$resultOverRide[$key][substr($excelColumnKey[8],0,-1) . $excelColumnCount ]  = $value->payment_method;
					$resultOverRide[$key][substr($excelColumnKey[9],0,-1) . $excelColumnCount ]  = date('d M Y', strtotime($value->expire));
					$resultOverRide[$key][substr($excelColumnKey[10],0,-1) . $excelColumnCount ] = ($value->status)?'Success':'Failed';
					$resultOverRide[$key][substr($excelColumnKey[11],0,-1) . $excelColumnCount ] = date('d M Y', strtotime($value->pwcreated_at));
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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				$objPHPExcel->getActiveSheet()->getStyle('A1:L1')->applyFromArray($styleArray);
			    foreach ($resultOverRide as $key => $value) {
					foreach($value as $keyChild => $valueChild){
						$objPHPExcel->getActiveSheet()->SetCellValue($keyChild, $valueChild);
						$objPHPExcel->getActiveSheet()->getColumnDimension(substr($keyChild, 0, -1))->setWidth(15);
					}
				}
			    $objPHPExcel->getActiveSheet()->getStyle('A1:' .
				$objPHPExcel->getActiveSheet()->getHighestColumn() .
				$objPHPExcel->getActiveSheet()->getHighestRow()
			 )->applyFromArray($borderStyleArray);
			   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="retail_sales_order_report.xlsx"');
				$objWriter->save('php://output');
		}
	}

	function advanced_amount_report(){
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','2048M');
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);

		$result = $this->Report_model->get_advance_amount_report($params);

		$excelData = [];

		if( !$result ){
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_29");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			_goBack();
		}

		foreach($result as $value){
					$countTotalDays = 0;
					$advance = $value['patient_advance_amount'] - $value['totalPrice'];
					$getPackageStartDate = date('Y-m-d', strtotime($value['start_date']));
					$getPackageEndDate   = date('Y-m-d', strtotime($value['end_date']));
					$currentDate         = date('Y-m-d');
					if (($currentDate >= $getPackageStartDate) && ($currentDate <= $getPackageEndDate)){
					    $countDays = strtotime(date('Y-m-d')) - strtotime($getPackageStartDate);
						$countTotalDays=abs(round($countDays / 86400)+1);
					} else if(($getPackageStartDate < $currentDate) && ($getPackageEndDate < $currentDate)) {
						$countDays = strtotime($getPackageEndDate) - strtotime($getPackageStartDate);
						$countTotalDays=abs(round($countDays / 86400)+1);
					}
			$excelData[] = $value + ['advance_amount' => $advance > 0 ? $advance : 0 , 'totalAmount' => ($value['patientpackage'] * $countTotalDays) ];
		}		
		
		$excelColumnName = [  'PATIENT UHID', 'BRANCH', 'PATIENT NAME', 'DEPOSIT AMOUNT', 'ORDER AMOUNT', 'ADVANCE AMOUNT', 'TOTAL PACKAGE AMOUNT', 'PACKAGE START DATE', 'PACKAGE END DATE', 'PAYMENT DATE'];
		$dataKeyName = [
			'uhid', 'branch_name', 'patient_name', 'patient_advance_amount', 'totalPrice', 'advance_amount', 'totalAmount', 'start_date', 'end_date', 'patient_payment_created_at'];

		downloadExcel([
			'name' => 'ADVANCE AMOUNT REPORT',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'ADVANCE_AMOUNT_REPORT',
			'excelData' => $excelData
		]);

	}


  // Advanced Amount Report
  function advanced_amount_report_old(){
    ini_set('max_execution_time', 0);
    ini_set('memory_limit','2048M');
    $export_type=html_escape($this->input->post('export_type'));
    $params = array(
    'branch_id' => html_escape($this->input->post('branch_id')),
    'uhid' => html_escape($this->input->post('uhid')),
    'contact_no' => html_escape($this->input->post('contact_no')),
    'report_date' => html_escape($this->input->post('report_date')),
    'start_date' => html_escape($this->input->post('start_date')),
    'end_date' => html_escape($this->input->post('end_date'))
    );
   if($export_type=='EXCEL') {
       $this->load->library('excel');
       $empInfo = $this->Report_model->get_advance_amount_report($params);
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
         $borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
         /* style apply for bold heading and center */
         $objPHPExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);
              // set Row
             $rowCount = 2;
             $advanceAmount = 0;
             foreach ($empInfo as $element) {
               if(!empty($element['patient_payment_created_at'])) {
                 $orderDate = date('Y-m-d', strtotime($element['patient_payment_created_at']));
               } else {
                 $orderDate = "";
               }

               $depositAmount = $element['total_patient_advance_amount'];
               $getAdvanceAmount = $element['total_patient_advance_amount']-$element['total_recieved_amount'];
               if($getAdvanceAmount>0) {
                 $setAdvanceAmount = $getAdvanceAmount;
                 $getPendingAmount = 0;
               } else {
                 $setAdvanceAmount = 0;
                 $getPendingAmount = $getAdvanceAmount;
               }
           if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ $sellTyep='S'; }else{ $sellTyep=''; }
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
       }else{
         $this->session->set_userdata('branch_id', $params['branch_id']);
         $this->session->set_userdata('report', "report_12");
         $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
         redirect('admin/report/index');
       }
     }
  }

   function doctor_visit_report(){
		 $export_type=html_escape($this->input->post('export_type'));
		 $params = array(
		 'branch_id' => html_escape($this->input->post('branch_id')),
		 'doctor' => html_escape($this->input->post('doctor')),
		 'uhid' => html_escape($this->input->post('uhid')),
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date')),
    	 );
	  if($export_type=='EXCEL') {
		 	//$fileName = 'data-' . time() . '.xlsx';
			// load excel library
			$this->load->library('excel');
			$empAllData= $this->Report_model->get_doctor_visit_report($params);
         // $empAllData = array_unique($empAllData, SORT_REGULAR);
		 // 	echo '<pre>';
		 // 	print_r($empAllData);
		 //    echo '</pre>';
			// die;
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
				  // set Row
				$rowCount = 2;
				foreach ($empAllData as $element){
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
					$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="doctor_visit_report.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_31");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}



		}

	}
	
	
function clinic_patient_detail_export(){
		error_reporting(E_ALL);
		ini_set('display_errors', 1);
		$data = $POST = $this->input->post();
		// $params = [
        //     'branch_id' => $data['branch_id'] ? $data['branch_id'] : 0,
        //     'type' => $data['patient_type'] ? $data['patient_type'] : null,
        //     'report_date' => $data['report_date'] ? $data['report_date'] : null,
        //     'start_date' => $data['from_date'] ? $data['from_date'] : null,
        //     'end_date' => $data['to_date'] ? $data['to_date'] : null
		// ];
		$empAllData = $this->Report_model->get_clinic_patient_data($POST);
		pre($empAllData);die;
		$headings = ['#', 'PATIENT NAME', 'UHID', 'BRANCH', 'PATIENT TYPE', 'GENDER', 'AGE', 'MEDICINE', 'SERVICE TAKEN', 'PANEL', 'DOCTOR', 'DIAGNOSIS', 'Visit Status', 'AMOUNT', 'DATE' ];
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
		foreach($empAllData as $excelData){
			fputcsv($output, [
						$excelData['opdId'], 
						$excelData['patient'], 
						$excelData['uhid'], 
						$excelData['branch_name'], 
						($typeCheck = ($excelData['type'])? $excelData['type']: 'opd'), 
						$excelData['gender'], 
						$excelData['age'], 
						($excelData['order_price'] > 0? 'Yes': 'No'), 
						($excelData['servicesOrderPrice'] > 0? 'Yes': 'No'), 
						$excelData['reg_patient_panel'],
						($typeCheck == 'opd')? $excelData['opdDoc']: $excelData['ipdDoc'],
						$excelData['diagnosis_name'],
						$excelData['ipdUhidCount'] > 1 || $excelData['ipdUhidCount'] > 1?'OLD': 'NEW',
						($excelData['servicesOrderPrice'] + $excelData['order_price']),
						$excelData['created_at']
                    ]
            );
		}

		fclose($output);
        pre([
				'status' => true,
				'message' => 'Report generated successfully.',
				'filename' => $filename,
				'filepath' => $fullPath
		]);
		
	 }
	 
	 	function FranchiseSalesOrderReportExport(){
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','5120M');
		$this->load->library('excel');
		$empInfo = $this->Report_model->franchiseSalesOrderReportExport($_POST);
		if (empty($empInfo)) { 
			$this->session->set_userdata('report', "Franchise_Sales_Order_Report");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		}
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
		$styleArray = array( 'font' => array('bold' => true, 'color' => array('rgb' => '000000') ),
				'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,)
		);
		$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
		$objPHPExcel->getActiveSheet()->getStyle('A1:Y1')->applyFromArray($styleArray);
		$rowCount = 2;
		foreach ($empInfo as $element) {
			if ($element['status'] != 'returned') {
				if($element['payment_method']) {
					$payment_method = $element['payment_method'];
				}else{
					$payment_method =  "N/A";
				}
				if($element['doctor_name']) {
					$doctorname = $element['doctor_name'];
				}else{
					$doctorname = $element['doctorName'];
				}
				if(!empty($element['resale_id'])) {
					$orderNumber = $element['id']." (999)";
				} else {
					$orderNumber = $element['id'];
				}
	
				if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ if($element['service_category']=='CONSULTANCY' || $element['service_category']=='' || $element['service_sub_category']=='Consultancy'){ $sellTyep='C'; }else{ $sellTyep='S'; } }else{ $sellTyep=''; }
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
					if($element['patient_type_invoice']=='non-opd'){
				$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $element['opd_doctor']);
				}else{
				$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $doctorname);
				}
				$objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $element['franchise_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $element['payment_remark']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(15);
	
				$ul = "";
				if($element['payment']){
					$ul  .= "<ul>";
					$jsonDecode = json_decode($element['payment']);
					if( $jsonDecode ){
						foreach($jsonDecode as $key => $value){
							foreach($value as $childKey => $childValue){
								$ul .= "<li> {$key} : ";
								if( $childValue ){
									$ul .= $childValue;
								}else{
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
			header("Content-Type: application/vnd.ms-excel");
			header('Content-Disposition: attachment; filename="franchise_sales_order_report.xlsx"');
			$objWriter->save('php://output');
	
	}
	
		function patient_advance_amount_report(){
	    $POST = $this->input->post();
		$empAllData = $this->Report_model->get_patient_advance_amount_report($POST);
		//echo "<pre>";
		//print_r($empAllData); die;
		if($empAllData){
		  $this->load->library('excel');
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
				$patientID=0;
				foreach ($empAllData as $element){
				$startDate=$element['start_date'];
		       	$endDate=$element['end_date'];
			    if($endDate <= $today) {
			     $countDays = strtotime($endDate) - strtotime($startDate);
				 $countTotalDays=abs(round($countDays / 86400)+1);
                 $totalPrice=$countTotalDays*$element['package_price']; 
                 }else{
                 $countDays = strtotime($today) - strtotime($startDate);
				 $countTotalDays=abs(round($countDays / 86400)+1);
				 $totalPrice=$countTotalDays*$element['package_price'];
                 }
                 if($patientID!=$element['id']){    
				  $DepositAmount = $this->Report_model->get_patient_deposit_amount($element['id'],$element['uhid']);
				  }else{
				  $DepositAmount=0;
				 }
                $pendingAmount= $DepositAmount-$totalPrice;  
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient']);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['gender']);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['package_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['package_price']);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $countTotalDays);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $totalPrice);
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $DepositAmount);
				if($pendingAmount>0){
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $pendingAmount);    
				}else{
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $pendingAmount)->getStyle('I' . $rowCount)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('F28A8C');
				}
				$rowCount++;
				$patientID=$element['id'];
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="patient_advance_amount_report.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_34");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
		  
		  
		}
	    
	}

function retail_sales_order_report_export_new(){
        	$params = array(
        	'branch_id' => html_escape($this->input->post('branch_id')),
        	'uhid' => html_escape($this->input->post('uhid')),
        	'contact_no' => html_escape($this->input->post('contact_no')),
        	'report_date' => html_escape($this->input->post('report_date')),
        	'start_date' => html_escape($this->input->post('start_date')),
        	'end_date' => html_escape($this->input->post('end_date')),
        	);
  
            ini_set('max_execution_time', 0);
            ini_set('memory_limit','5120M');
		    $this->load->library('excel');
		    $empInfo = $this->Report_model->get_retail_sales_order_report_export_new($params);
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
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:N1')->applyFromArray($styleArray);
				// set Row
			    $rowCount = 2;
			    $chunk = array_chunk($empInfo,5000);
                foreach($chunk as $ch){
                 foreach($ch as $element){
                   if(!empty($element['resale_id'])) {
                            $orderNumber = $element['id']." (999)";
                         } else {
                            $orderNumber = $element['id'];
                         }
		
					   	if ($element['sell_type'] == 'product') {
                            $sellType = 'P';
                        } elseif($element['sell_type'] == 'service' && (($element['service_category'] == 'CONSULTANCY' && $element['price'] <= 500) || $element['service_category'] == '')){
                            $sellType = 'C';
                        } else {
                            $sellType = 'S';
                        }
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
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="retail_sales_order_report.xlsx"');
				$objWriter->save('php://output');
		   }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_11");
			   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			   redirect('admin/report/index');
		   }

      }
      
     
	 function retail_sales_order_report_export_new190425(){
        	$params = array(
        	'branch_id' => html_escape($this->input->post('branch_id')),
        	'uhid' => html_escape($this->input->post('uhid')),
        	'contact_no' => html_escape($this->input->post('contact_no')),
        	'report_date' => html_escape($this->input->post('report_date')),
        	'start_date' => html_escape($this->input->post('start_date')),
        	'end_date' => html_escape($this->input->post('end_date')),
        	);
  
            ini_set('max_execution_time', 0);
            ini_set('memory_limit','5120M');
		    $this->load->library('excel');
		    $empInfo = $this->Report_model->get_retail_sales_order_report_export_new($params);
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
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Payment Remark');
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Discount Type');
					$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'Discount BY');
					$objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:V1')->applyFromArray($styleArray);
				// set Row
			    $rowCount = 2;
			    $chunk = array_chunk($empInfo,1500);
                foreach($chunk as $ch){
                 foreach($ch as $element){
                   if(!empty($element['resale_id'])) {
                            $orderNumber = $element['id']." (999)";
                         } else {
                            $orderNumber = $element['id'];
                         }
						 $discount_type = '';
						 if(isset($element['discount']) && !empty($element['discount'])){
							$valuediscount = $element['order_price'] - $element['discount'];
											
							// Step 4: Determine the discount type based on the calculated difference
							// If valuediscount is greater than 0, we classify it as 'Cash', otherwise 'Trade'
							$discount_type = ($valuediscount > 0) ? 'Cash' : 'Trade';
						}
						$discount_by = '';
						if(isset($element['package_name']) && !empty($element['package_name'])){
							$discount_by = $element['package_name'];
						}elseif(isset($element['patient_discount_remark']) && !empty($element['patient_discount_remark'])){
							$discount_by = $element['patient_discount_remark'];
							if($discount_by == 'Discount via Normal Day'){
								$discount_by = 'Normal';
							}
							if($discount_by == 'Discount via Camp'){
								$discount_by = 'Camp';
							}
						}	 
					   if($element['sell_type']=='product'){ $sellTyep='P'; }elseif($element['sell_type']=='service'){ if($element['service_category']=='CONSULTANCY' || $element['service_category']=='' || $element['service_sub_category']=='Consultancy'){ $sellTyep='C'; }else{ $sellTyep='S'; } }else{ $sellTyep=''; }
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
					   $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $sellTyep);
					   $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['payment_mode']);
					   $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['payment_method']);
					   $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['transactionid']);
					   $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['payment_date']);
					   $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element['response_id']);
					   $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['remark']);
					   $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $discount_type);
					   $objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $discount_by);
					   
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
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="retail_sales_order_report.xlsx"');
				$objWriter->save('php://output');
		   }else{
			   $this->session->set_userdata('branch_id', $params['branch_id']);
			   $this->session->set_userdata('report', "report_11");
			   $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			   redirect('admin/report/index');
		   }

      }
      
     function patient_detail_report(){
		$params = array(
		'uhid' => html_escape($this->input->post('uhid')),
		'branch_id' => html_escape($this->input->post('branch_id')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date'))
		);
		$UserID=$this->session->userdata('id');
		  // load excel library
		 $this->load->library('excel');
		 $empAllData= $this->Report_model->get_patient_allinone_detail_report($params);
		 //echo "<pre>";
		 //print_r($empAllData); 
		 //die; 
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
				  // set Row
				$rowCount = 2;
				foreach ($empAllData as $element){
				$countData= $this->Report_model->get_oldnew_patient($element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['age']);
				if($UserID==695 || $UserID==509){
    			  $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['contact_number']);
    			}else{
    			  $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, '---------');
    			}
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['patient_panel']);
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['opd_id']>0 ? 'Yes' : 'No');
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['opd_doctor']);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, ($element['patient_type'] === 'ipd') ? 'IPD' : (($element['patient_type'] === 'day_care') ? 'Day Care' : ''));
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['ipd_doctor']);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['diagnosis_name']);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $countData>1 ? 'OLD' : 'NEW');
				$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['order_price']+$element['ipd_order_price']);
				$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
				$rowCount++;
				}
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="patient_allinone_report.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_35");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/index');
			}
			   
	}

	function patientDischargeReport(){

		error_reporting(E_ALL);
		ini_set('display_errors', 1);
		try{
			ini_set('max_execution_time', 0);
			ini_set('memory_limit','2048M');
			$POST = $this->input->post();
			$data = $this->Report_model->patientDischargeReport($POST);

			if( !$data ){
                $this->session->set_userdata('branch_id', $_POST['branch_id']);
                $this->session->set_userdata('report', "Patient_Discharge");
                _setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
            }

			$excelColumnName = [ 'Patient Name', 'UHID', 'Phone Number', 'Admission Date', 'Discharge Date', 'Type', 'Branch'];

			$dataKeyName = ['patientName', 'uhid', 'phoneNumber', 'admissionDate', 'discharge_date', 'type', 'branchName'];

			downloadExcel([
			'name' => 'Patient Discharge List',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Patient_Discharge_List',
			'excelData' => $data
			]);

		}catch(Exception $e){


		}

	}
	function patientTodayDischargeReport(){
			ini_set('max_execution_time', 0);
			ini_set('memory_limit','2048M');
			$POST = $this->input->post();
			$excelData = [];
			//$this->load->library('excel');
			$data = $this->Report_model->patientTodayDischargeReport($POST);
			if( !$data ){
                $this->session->set_userdata('branch_id', $_POST['branch_id']);
                $this->session->set_userdata('report', "Today_Patient_Discharge");
                _setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
            }
			$excelColumnName = ['UHID','Patient Name', 'IPD Admission Date', 'Package Start Date', 'Package End Date', 'Discharge Date', 'Patient Type', 'Branch'];
			foreach($data as $key => $value){
				$excelData[$key]['patientName'] = $value['patientName']   ?? '';
				$excelData[$key]['uhid'] = $value['uhid']   ?? '';
				//$excelData[$key]['phoneNumber'] = $value['phoneNumber']   ?? '';
				$excelData[$key]['admissionDate'] = $value['admissionDate']   ?? '';
				$excelData[$key]['packageStart'] = $value['packageStart']   ?? '';
				$excelData[$key]['packageEnd'] = $value['packageEnd']   ?? '';
				$excelData[$key]['discharge_date'] = $value['discharge_date']   ?? '';
				$excelData[$key]['type'] = $value['type']   ?? '';
				$excelData[$key]['branchName'] = $value['branchName']   ?? '';
			}
			//dd($excelData);
			$dataKeyName = [ 'uhid','patientName', 'admissionDate', 'packageStart', 'packageEnd', 'discharge_date', 'type', 'branchName'];
			downloadExcel([
			'name' => 'Patient Discharge Summary',
			'excelColumnName' => $excelColumnName,
			'dataKeyName' => $dataKeyName,
			'fileName' => 'Patient_Discharge_Summary',
			'excelData' => $excelData
			]);
	}
   /** Get occupied bed date wise report
	 *@param $id - primary key to get record
	 *
     */
 function bed_occupied_report_export(){
	 $params = array(
	  'branch_id' => html_escape($this->input->post('branch_id')),
	  'start_date' => html_escape($this->input->post('start_date')),
	  'end_date' => html_escape($this->input->post('end_date'))
	 );
		
		$empInfo = $this->Report_model->bed_occupied_report_export($params);
		if (!empty($empInfo)) {
		    $dateRange=$params['start_date']." to ".$params['end_date'];
		    $fileName = 'bed-report-'.time().'.xlsx';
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
	        

	         // set Row
	        $rowCount = 2;
	        foreach ($empInfo as $element) {
	          if (isset($element['discharge_date']) && strtotime($element['discharge_date']) > strtotime($element['created_at'])) {
                 $dischargeDate = date("Y-m-d", strtotime($element['discharge_date']));
                }else {
                 $dischargeDate = $params['end_date'];
                }
               if (isset($element['discharge']) && !empty($element['discharge'])) {
                 $discharge = 'Discharge';
                }else {
                 $discharge = $element['patient_status'];
                }
               if(strtotime($element['created_at']) < strtotime($params['start_date'])) {
                 $timestamp1 = strtotime($params['start_date']);
                }else{
                 $timestamp1 = strtotime(date("Y-m-d",strtotime($element['created_at'])));
                }
               if(strtotime($dischargeDate) > strtotime($params['end_date'])) {
                 $timestamp2 = strtotime($params['end_date']);
                }else{
                 $timestamp2 = strtotime($dischargeDate);
                }
                
                //$timestamp1 = strtotime(date("Y-m-d",strtotime($element['created_at'])));
                //$timestamp2 = strtotime($dischargeDate);
                $diff_in_seconds = $timestamp2 - $timestamp1;
                $totalDays = $diff_in_seconds / (60 * 60 * 24)+1;

	          
	          $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['branch_name']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['room_type']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['bed_number']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['ipd_doctor']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, date("Y-m-d",strtotime($element['created_at'])));
	          $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $dischargeDate);
			  $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $discharge);
	          $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $totalDays);
	          $rowCount++;
	        }
	        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			 header("Content-Type: application/vnd.ms-excel");
			 header('Content-Disposition: attachment; filename="bed_status_report.xlsx"');
			 $objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_4");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		}
			
     }
     
    /** Get occupied past bed date wise report
	 *@param $id - primary key to get record
	 *
     */
 function past_bed_occupied_report_export(){
	 $params = array(
	  'branch_id' => html_escape($this->input->post('branch_id')),
	  'start_date' => html_escape($this->input->post('start_date')),
	  'end_date' => html_escape($this->input->post('end_date'))
	 );
		
		$empInfo = $this->Report_model->bed_occupied_report_export($params);
		if (!empty($empInfo)) {
		    $dateRange=$params['start_date']." to ".$params['end_date'];
		    $fileName = 'bed-report-'.time().'.xlsx';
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
	        

	         // set Row
	        $rowCount = 2;
	        foreach ($empInfo as $element) {
	          if (isset($element['discharge_date']) && strtotime($element['discharge_date']) > strtotime($element['created_at'])) {
                 $dischargeDate = date("Y-m-d", strtotime($element['discharge_date']));
                }else {
                 $dischargeDate = $params['end_date'];
                }
               
            //   if(strtotime($element['created_at']) < strtotime($params['start_date'])) {
            //      $timestamp1 = strtotime($params['start_date']);
            //     }else{
            //      $timestamp1 = strtotime(date("Y-m-d",strtotime($element['created_at'])));
            //     }
            //   if(strtotime($dischargeDate) > strtotime($params['end_date'])) {
            //      $timestamp2 = strtotime($params['end_date']);
            //     }else{
            //      $timestamp2 = strtotime($dischargeDate);
            //     }
                
                $timestamp1 = strtotime(date("Y-m-d",strtotime($element['created_at'])));
                $timestamp2 = strtotime($dischargeDate);
                $diff_in_seconds = $timestamp2 - $timestamp1;
                $totalDays = $diff_in_seconds / (60 * 60 * 24)+1;

	          
	          $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['branch_name']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['room_type']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['bed_number']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['ipd_doctor']);
	          $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, date("Y-m-d",strtotime($element['created_at'])));
	          $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $dischargeDate);
			  $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $discharge);
	          $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $totalDays);
	          $rowCount++;
	        }
	        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
			 header("Content-Type: application/vnd.ms-excel");
			 header('Content-Disposition: attachment; filename="bed_status_report.xlsx"');
			 $objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_4");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('admin/report/index');
		}
			
     }

}
//End of Department controller
