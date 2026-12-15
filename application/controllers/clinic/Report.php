<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Department Controller
 *
 */
class Report extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Report_model');
		$this->load->model('Doctor_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of department table's index to get query
	 *
	 */
    function index(){
		$data['report']='';
	    $data['_view'] = 'clinic/report/index';
        $this->load->view('layouts/clinic/body',$data);
    }

	// invoice wise report...
	function invoice_wise_report(){
		$export_type=html_escape($this->input->post('export_type'));

	$params = array(
		'uhid' => html_escape($this->input->post('uhid')),
		'contact_no' => html_escape($this->input->post('contact_no')),
		'patient_type' => html_escape($this->input->post('patient_type')),
		'branch_id' => html_escape($this->input->post('branch_id')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date')),
		'payment_type' => html_escape($this->input->post('payment_type'))
	);

	

	if ($export_type=='EXCEL') {
		// load excel library
		$this->load->library('excel');

		if( empty($_POST['branch_id']) ){
			$params = $params + ['allbranch' => $_POST['allbranch'] ];
		}
		$empInfo = $this->Report_model->get_invoice_wise_report($params);
		// echo "<pre>";
		// print_r($empInfo);
		// die;
		if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);
			    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
		        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'INVOICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'UHID');
		        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'SCHEME TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'INVOICE TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'AMOUNT');	
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PATIENT OPD ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'PATIENT PANEL');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'SCHEME TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH NAME');

				// Solid color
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
				 /* style apply for border in excel table */
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
                /* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);
		        $rowCount = 2;
		        foreach ($empInfo as $element) {
		            if($element['pn_invoice_type']=='product' || $element['pn_invoice_type']=='service' && $element['pn_order_id']==''){
					$nvoice_id = $element['js'] .'/'. $element['mnth'] .'/'. $element['yr'].'/'. $element['serialNo'];
		        	$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("d-m-Y", strtotime($element['created'])));
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
		            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $nvoice_id);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
		            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['scheme_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['payment_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['amount_with_tax']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['patient_id']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['patient_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['scheme_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
					$totalAmount+=$element['amount_with_tax'];
		            $rowCount++;
		          }
		        }
				$objPHPExcel->getActiveSheet()->getStyle('K' . $rowCount, $totalAmount)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$objPHPExcel->getActiveSheet()->getStyle('A'. $rowCount,'Total')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount,'Total');
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $totalAmount);
		        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		        ob_get_clean();
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="invoice_wise_report.xlsx"');
				 $objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_1");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		}

	 }else if($export_type=='PDF'){
		$reportData = $this->Report_model->get_invoice_wise_report($params);
		 if(!empty($reportData)){
	   // get the HTML
		ob_start();
		include(APPPATH.'views/clinic/report/invoice_wise_report.php');
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
		//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
		//$mpdf->mirrorMargins = true;
		$mpdf->SetDisplayMode('fullpage');
		//==============================================================
		$mpdf->autoScriptToLang = true;
		$mpdf->baseScript = 1; // Use values in classes/ucdn.php  1 = LATIN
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
		redirect('clinic/report/index');
	   }
  }
	}


  // invoice wise report...
	function getUniqueHotels($hotels) {

		$uniqueHotels = array();

		foreach($hotels as $hotel) {
		  $niddle = $hotel['month_wise'];
		  if(array_key_exists($niddle, $uniqueHotels)) continue;
		  $uniqueHotels[$niddle] = $hotel;
		}

		return $uniqueHotels;
	  }


	function patient_wise_sale_report(){
		$export_type=html_escape($this->input->post('export_type'));

	$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'uhid' => html_escape($this->input->post('uhid')),
		'patient_type' => html_escape($this->input->post('patient_type')),
		//'contact_number' => html_escape($this->input->post('contact_number')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date'))
	);
	if ($export_type=='EXCEL') {
		// load excel library
		$this->load->library('excel');

		if( empty($_POST['branch_id']) ){
			$params = $params + ['allbranch' => $_POST['allbranch'] ];
		 }
		$payInfo = $this->Report_model->get_patient_wise_sale_report($params);
		//pre($payInfo); die;
		$unique_hotels = $this->getUniqueHotels($payInfo);
		$patient_total = array("Total Value" => array("month_wise" => "TOTAL AMOUNT"));
		$header_val =	array_merge($unique_hotels, $patient_total);

		if (!empty($payInfo)) {

				$objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);
				$first_letter = PHPExcel_Cell::stringFromColumnIndex(0);
				$last_letter = PHPExcel_Cell::stringFromColumnIndex(count($header_val) +2);
				$header_range = "{$first_letter}1:{$last_letter}1";
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,1, 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1,1, 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2,1, 'UHID');
        		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3,1, 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4,1, 'SCHEME TYPE');
        		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5,1, 'PATIENT OPD ID');
        		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6,1, 'BRANCH');
				$col = 6;
				foreach ($header_val as $row) {
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col,1, $row['month_wise']);
					$col++;
				}
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				$objPHPExcel->getActiveSheet() ->getStyle($header_range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$filtered = array();
				foreach($payInfo as $index => $columns) {
					foreach($columns as $key => $value) {
						if ($key == 'uhid') {
							$filtered[$value][] = $columns;
						}
					}
				}
				$rowCount = 2;

				foreach ($filtered as  $data => $filtereds) {

					$colm = G;
					$i = 0;
					$total = 0;
					$objPHPExcel->getActiveSheet()->SetCellValue('A'. $rowCount, $filtereds[0]['patient_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('B'. $rowCount, $filtereds[0]['doc_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('C'. $rowCount, $filtereds[0]['uhid']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('D'. $rowCount, $filtereds[0]['patient_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('  D')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('E'. $rowCount, $filtereds[0]['scheme_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('  E')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('F'. $rowCount, $filtereds[0]['opd_id']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
					$objPHPExcel->getActiveSheet()->SetCellValue('G'. $rowCount, $filtereds[0]['branch_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
					$totalEle=count($unique_hotels);
					foreach ($unique_hotels as $keyss => $rowData) {
						if ($filtereds[$i]['month_wise'] == $keyss ) {
							$prices = $filtereds[$i]['awt_total'];
							$objPHPExcel->getActiveSheet()->SetCellValue($colm. $rowCount , $prices);
							$objPHPExcel->getActiveSheet()->getColumnDimension($colm)->setWidth(15);
							$total += $prices;
							$i++;
						    $colm++;

						}else{
							$colm++;
						}
					}
					$objPHPExcel->getActiveSheet()->SetCellValue($colm. $rowCount, $total);
					$objPHPExcel->getActiveSheet()->getColumnDimension($colm)->setWidth(15);
					$rowCount++;

				}
				$objPHPExcel->getActiveSheet()->getStyle('A1:' . $objPHPExcel->getActiveSheet()->getHighestColumn() . $objPHPExcel->getActiveSheet()->getHighestRow())->applyFromArray($borderStyleArray);
		        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		        ob_get_clean();
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="patient_wise_sale_report.xlsx"');
				$objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_18");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		}
	 }else if($export_type=='PDF'){
			ob_start();

			$payInfo = $this->Report_model->get_patient_wise_sale_report($params);
			$unique_hotels = $this->getUniqueHotels($payInfo);
			$patient_total = array("Total Value" => array("month_wise" => "TOTAL AMOUNT"));
			$header_val =	array_merge($unique_hotels, $patient_total);
			include(APPPATH.'views/clinic/report/print_patient_wise_sales_template.php');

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
				redirect('clinic/report/index');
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
			'end_date' => html_escape($this->input->post('end_date')),
			'payment_type' => html_escape($this->input->post('payment_type')),
			'discharge_status' => html_escape($this->input->post('discharge_status'))
		);
		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');
			if( empty($_POST['branch_id']) ){
				$params = $params + ['allbranch' => $_POST['allbranch'] ];
			}
			$empInfo = $this->Report_model->patient_register($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'DOCTOR NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'FATHER NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'CARD NO');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'OPD NO.');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'MOBILE NO');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'REGISTRATION DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DISCHARGE DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'TYPE OF PATIENT');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PANEL');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'STATUS');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'BRANCH');

					
					$objPHPExcel->getActiveSheet()->getStyle('A1:N1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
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
					$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray($styleArray);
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
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['doctor_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['parent_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['benificiary_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['invoice_uhid']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['patient_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						if($userId==64){
						 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount,'------');   
						}else{
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount,'------------');
						}
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $start_date);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['pat_dis_date']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['type_of_patient']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['panel']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						
						$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['total_payment'] );
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
						
						$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $status );
						$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['branch_name'] );
						$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);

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
					ob_get_clean();
					 header("Content-Type: application/vnd.ms-excel");
					 header('Content-Disposition: attachment; filename="patient_register_summary_report.xlsx"');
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

	 function retail_sales_order_report_export(){
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'uhid' => html_escape($this->input->post('uhid')),
		'contact_no' => html_escape($this->input->post('contact_no')),
		'report_date' => html_escape($this->input->post('report_date')),
		'start_date' => html_escape($this->input->post('start_date')),
		'end_date' => html_escape($this->input->post('end_date')),
		'patient_type' => html_escape($this->input->post('patient_type')),
		);
	    if($export_type== 'EXCEL'){
				ini_set('max_execution_time', 0);
				ini_set('memory_limit','2048M');
				$this->load->library('excel');
				if( empty($_POST['branch_id']) ){
					$params = $params + ['allbranch' => $_POST['allbranch'] ];
				}
			   $empInfo = $this->Report_model->get_retail_sales_order_report_export($params);
				$header = [
							'ORDER NUMBER', 'ORDER DATE', 'PATIENT UHID', 'PATIENT NAME',
							'PRODUCT NAME', 'PRODUCT CODE', 'HSN CODE', 'QUANTITY',
							'ADDRESS', 'STATE', 'DISTRICT', 'TEHSIL', 'AREA', 'PIN CODE',
							'PRICE', 'DISCOUNT', 'GST RATE', 'FINAL PRICE',
							'CLINIC NAME', 'DOCTOR NAME', 'PAYMENT METHOD',
							'GOODS/SERVICE', 'KS ORDER ID', 'ORDER TYPE',
							'PAYMENT REMARK', 'PATIENT OPD ID', 'PATIENT PANEL',
							'BRANCH', 'INVOICE NUMBER'
						];
			  $filename = 'retail_sales_order_report'.date('Ymd').'.csv';
							header("Content-Description: File Transfer");
							header("Content-Disposition: attachment; filename=$filename");
							header("Content-Type: application/csv; ");
							header('Expires: 0');
							header('Pragma: no-cache');
							// get data
							// file creation
							$file = fopen('php://output', 'w');
							fputcsv($file, $header);
							 foreach ($empInfo as $value){
								if ($value['status'] != 'returned') {
							if ($value['payment_method']) {
							   $payment_method = $value['payment_method'];
							}else{
							   $payment_method =  "N/A";
							}
							if ($value['doctor_name']) {
								$doctorname = $value['doctor_name'];
								}else{
								$doctorname = $value['doctorName'];
								}
  							if($value['sell_type']=='product')
								{ $sellTyep='P'; }elseif($value['sell_type']=='service'){ if($value['service_category']=='CONSULTANCY' && $value['price']<=500 || $value['service_category']==''){ $sellTyep='C'; }else{ $sellTyep='S'; } }else{ $sellTyep=''; }
						 
							
							fputcsv($file, [
								$value['id'], 
								$value['order_date'], 
								$value['patient_uhid'], 
								$value['customer_name'],
								$value['medicine_name'], 
								$value['prodcode'], 
								$value['hsn_code'], 
								$value['quantity'], 
								$value['address'], 
								$value['state'], 
								$value['district'], 
								$value['tehsil'],
								$value['area'],
								$value['pin_code'],
								$value['price'],
								$value['discount'],
								$value['gst_rate'],
								$value['final_price'],
								$value['branch_user'],
								$doctorname,
								$payment_method,
								$sellTyep,
								$value['response_id'],
								$value['order_type'],
								$value['payment_remark'],
								$value['patient_id'],
								$value['patient_type'],
								$value['branch_name'],
                               'JS/'.$element['year'] .'/'.$value['month'].'/'.$value['serial_no']
							]
					);
								fputcsv($file,$element);
							}
							}
							fclose($file);
								exit;

		   }

	}

	function retail_sales_report_export() {
		ini_set('max_execution_time', 0);
		ini_set('memory_limit','2048M');
		$export_type = html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'contact_no' => html_escape($this->input->post('contact_no')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'payment_type' => html_escape($this->input->post('payment_type')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		if ($export_type == 'EXCEL') {
			//$fileName = 'data-' . time() . '.xlsx';
			// load excel library
			// $this->load->library('excel');
			if( empty($_POST['branch_id']) ){
				$params = $params + ['allbranch' => $_POST['allbranch'] ];
			}
			$empInfo = $this->Report_model->get_retail_sales_report_export($params);
			
			if (!empty($empInfo)) {
				$header = [
					'ORDER NUMBER', 'ORDER DATE', 'PATIENT UHID', 'PATIENT NAME',
					'QUANTITY', 'ORDER PRICE', 'DISCOUNT', 'ADVANCE AMOUNT',
					'RECIEVE AMOUNT', 'DUE AMOUNT', 'PAYMENT MODE', 'PAYMENT METHOD',
					'PAYMENT DATE', 'DOCTOR NAME', 'BRANCH NAME', 'ORDER TYPE',
					'DELIVERUY STATUS', 'REMARKS', 'GOODS/SERVICE', 'PAYMENT REMARK',
					'PATIENT TYPE', 'PATIENT OPD ID', 'BRANCH', 'TYPE', 'REPORT TYPE',
				];

				$fileName = 'retail_sales_report' . date('Ymd') . '.csv';

				header("Content-Description: File Transfer");
				header("Content-Disposition: attachment; filename={$fileName}");
				header("Content-Type: application/csv; ");
				header('Expires: 0');
				header('Pragma: no-cache');
				// get data
				// file creation
				$file = fopen('php://output', 'w');
				fputcsv($file, $header);

				foreach ($empInfo as $element) {
					
					if ($element['doctor_name']) {
						$doctorname = $element['doctor_name'];
					} else {
						$doctorname = $element['curnt_doctor'];
					}

					if($element['sell_type'] == 'product') {
						$sellTyep = 'P';
					} elseif ($element['sell_type'] == 'service') {
						$sellTyep = 'S';
					} else {
						$sellTyep = '';
					}

					fputcsv($file, [
						$element['id'],
						$element['order_date'],
						$element['patient_uhid'],
						$element['customer_name'],
						$element['quantity'],
						$element['order_price'],
						$element['discount'],
						$element['advance_amount'],
						$element['recieved_amount'],
						$element['due_amount'],
						$element['payment_mode'],
						$element['payment_method'],
						$element['payment_date'],
						$doctorname,
						$element['branch_name'],
						$element['order_type'],
						$element['delivery_status'],
						$element['remark'],
						$sellTyep,
						$element['payment_remark'],
						$element['patient_admit_type'],
						$element['patient_id'],
						$element['branch_name'],
						$element['patient_type'],
						$element['sell_type']
					]);
				}

				fclose($file);
				exit;
				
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
				$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'PAYMENT REMARK');
				$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('V1', 'PATIENT OPD ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('W1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('X1', 'TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'REPORT TYPE');
				$objPHPExcel->getActiveSheet()->getStyle('A1:Y1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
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
				// pre($empInfo,1);
				foreach ($empInfo as $element) {
					
					if ($element['doctor_name']) {
						$doctorname = $element['doctor_name'];
					}else{
						$doctorname = $element['curnt_doctor'];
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
					$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element['payment_remark']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element['patient_admit_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element['patient_id']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $element['patient_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $element['sell_type']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
					$rowCount++;
				}
				// die;
				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_get_clean();
					header("Content-Type: application/vnd.ms-excel");
					header('Content-Disposition: attachment; filename="retail_sales_report.xlsx"');
					$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_12");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			}

		} else if($export_type == 'PDF') {
			// get the HTML
			ob_start();
			$reportData = $this->Report_model->get_retail_sales_report_export($params);
			include(APPPATH.'views/clinic/report/print_retail_sales_report_template.php');

			if(!empty($reportData)) {
				$html = ob_get_clean();
				include(APPPATH."third_party/mpdf60/mpdf.php");
				$mpdf = new mPDF('','A4');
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
			} else {
				$this->session->set_userdata('report', "report_11");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			}
		}
	}


    function patient_wise_product_report(){
    $export_type=html_escape($this->input->post('export_type'));
	$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			//'contact_number' => html_escape($this->input->post('contact_number')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
	);
	if ($export_type=='EXCEL') {
		// load excel library
		$this->load->library('excel');
		if( empty($_POST['branch_id']) ){
			$params = $params + ['allbranch' => $_POST['allbranch'] ];
		}
		$payInfo = $this->Report_model->get_patient_wise_product_report($params);
		// print_r($payInfo);
		// die;
		$unique_hotels = $this->getUniqueHotels($payInfo);
		$patient_total = array("Total Value" => array("month_wise" => "TOTAL AMOUNT"));
		$header_val =	array_merge($unique_hotels, $patient_total);

		if (!empty($payInfo)) {

				$objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);
				$first_letter = PHPExcel_Cell::stringFromColumnIndex(0);
				$last_letter = PHPExcel_Cell::stringFromColumnIndex(count($header_val) +2);
				$header_range = "{$first_letter}1:{$last_letter}1";
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,1, 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1,1, 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2,1, 'UHID');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3,1, 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4,1, 'PATIENT OPD ID');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5,1, 'BRANCH');
				$col = 6;
				foreach ($header_val as $row) {
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col,1, $row['month_wise']);
					$col++;
				}
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				$objPHPExcel->getActiveSheet() ->getStyle($header_range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$filtered = array();
				foreach($payInfo as $index => $columns) {
					foreach($columns as $key => $value) {
						if ($key == 'patient_uhid') {
							$filtered[$value][] = $columns;
						}
					}
				}
				$rowCount = 2;
				foreach ($filtered as  $data => $filtereds) {
				$colm = G;
				$i = 0;
				$total = 0;
				$objPHPExcel->getActiveSheet()->SetCellValue('A'. $rowCount, $filtereds[0]['customer_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('B'. $rowCount, $filtereds[0]['doctorName']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('C'. $rowCount, $filtereds[0]['patient_uhid']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('D'. $rowCount, $filtereds[0]['patient_type']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('E'. $rowCount, $filtereds[0]['patient_id']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('F'. $rowCount, $filtereds[0]['branch_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
				$totalEle=count($unique_hotels);
				foreach ($unique_hotels as $keyss => $rowData) {
						if ($filtereds[$i]['month_wise'] == $keyss ) {
							$prices = $filtereds[$i]['awt_total'];
							$objPHPExcel->getActiveSheet()->SetCellValue($colm. $rowCount , $prices);
							$objPHPExcel->getActiveSheet()->getColumnDimension($colm)->setWidth(15);
							$total += $prices;
							$i++;
						    $colm++;

						}else{
							$colm++;
						}
					}
					$objPHPExcel->getActiveSheet()->SetCellValue($colm. $rowCount, $total);
					$objPHPExcel->getActiveSheet()->getColumnDimension($colm)->setWidth(15);
					$rowCount++;

				}
				$objPHPExcel->getActiveSheet()->getStyle('A1:' . $objPHPExcel->getActiveSheet()->getHighestColumn() . $objPHPExcel->getActiveSheet()->getHighestRow())->applyFromArray($borderStyleArray);
		        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		        ob_get_clean();
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="patient_wise_product_report.xlsx"');
				$objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_19");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		}
	 }else if($export_type=='PDF'){
			ob_start();

			$payInfo = $this->Report_model->get_patient_wise_sale_report($params);
			$unique_hotels = $this->getUniqueHotels($payInfo);
			$patient_total = array("Total Value" => array("month_wise" => "TOTAL AMOUNT"));
			$header_val =	array_merge($unique_hotels, $patient_total);
			include(APPPATH.'views/clinic/report/print_patient_wise_sales_template.php');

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
				$this->session->set_userdata('report', "report_19");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			  }
	 }

}

function patient_wise_service_report(){
$export_type=html_escape($this->input->post('export_type'));
	$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			//'contact_number' => html_escape($this->input->post('contact_number')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
	);
	if ($export_type=='EXCEL') {
		// load excel library
		$this->load->library('excel');
		if( empty($_POST['branch_id']) ){
			$params = $params + ['allbranch' => $_POST['allbranch'] ];
		}
		$payInfo = $this->Report_model->get_patient_wise_service_report($params);
		// print_r($payInfo);
		// die;
		$unique_hotels = $this->getUniqueHotels($payInfo);
		$patient_total = array("Total Value" => array("month_wise" => "TOTAL AMOUNT"));
		$header_val =	array_merge($unique_hotels, $patient_total);

		if (!empty($payInfo)) {

				$objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);
				$first_letter = PHPExcel_Cell::stringFromColumnIndex(0);
				$last_letter = PHPExcel_Cell::stringFromColumnIndex(count($header_val) +2);
				$header_range = "{$first_letter}1:{$last_letter}1";
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,1, 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1,1, 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2,1, 'UHID');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3,1, 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4,1, 'PATIENT OPD ID');
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5,1, 'BRANCH');
				$col = 6;
				foreach ($header_val as $row) {
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col,1, $row['month_wise']);
					$col++;
				}
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
				$objPHPExcel->getActiveSheet() ->getStyle($header_range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$filtered = array();
				foreach($payInfo as $index => $columns) {
					foreach($columns as $key => $value) {
						if ($key == 'patient_uhid') {
							$filtered[$value][] = $columns;
						}
					}
				}
				$rowCount = 2;
				foreach ($filtered as  $data => $filtereds) {
				$colm = G;
				$i = 0;
				$total = 0;
				$objPHPExcel->getActiveSheet()->SetCellValue('A'. $rowCount, $filtereds[0]['customer_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('B'. $rowCount, $filtereds[0]['doctorName']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('C'. $rowCount, $filtereds[0]['patient_uhid']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('D'. $rowCount, $filtereds[0]['patient_type']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('E'. $rowCount, $filtereds[0]['patient_id']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
				$objPHPExcel->getActiveSheet()->SetCellValue('F'. $rowCount, $filtereds[0]['branch_name']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
				$totalEle=count($unique_hotels);
				foreach ($unique_hotels as $keyss => $rowData) {
						if ($filtereds[$i]['month_wise'] == $keyss ) {
							$prices = $filtereds[$i]['awt_total'];
							$objPHPExcel->getActiveSheet()->SetCellValue($colm. $rowCount , $prices);
							$objPHPExcel->getActiveSheet()->getColumnDimension($colm)->setWidth(15);
							$total += $prices;
							$i++;
						    $colm++;

						}else{
							$colm++;
						}
					}
					$objPHPExcel->getActiveSheet()->SetCellValue($colm. $rowCount, $total);
					$objPHPExcel->getActiveSheet()->getColumnDimension($colm)->setWidth(15);
					$rowCount++;

				}
				$objPHPExcel->getActiveSheet()->getStyle('A1:' . $objPHPExcel->getActiveSheet()->getHighestColumn() . $objPHPExcel->getActiveSheet()->getHighestRow())->applyFromArray($borderStyleArray);
		        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		        ob_get_clean();
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="patient_wise_service_report.xlsx"');
				$objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_20");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		}
	 }else if($export_type=='PDF'){
			ob_start();

			$payInfo = $this->Report_model->get_patient_wise_service_report($params);
			$unique_hotels = $this->getUniqueHotels($payInfo);
			$patient_total = array("Total Value" => array("month_wise" => "TOTAL AMOUNT"));
			$header_val =	array_merge($unique_hotels, $patient_total);
			include(APPPATH.'views/clinic/report/print_patient_wise_service_template.php');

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
				$this->session->set_userdata('report', "report_20");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			  }
	 }

}

 function patient_service_report(){
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'therapy_id' => html_escape($this->input->post('therapy_id'))
		);

		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');
			if( empty($_POST['branch_id']) ){
				$params = $params + ['allbranch' => $_POST['allbranch'] ];
			}
			$empInfo = $this->Report_model->get_service_report($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->setTitle("PATIENT SERVICE REPORT");
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Bill Number');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Date');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Type');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'NAME Description');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'RATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Quantity');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Value');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'PATIENT OPD ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->mergeCells('A2:I2');
				//$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'ITEM NAME '.'SHIRO ABHYANGA 25 MIN HIIMS HOSPITAL');
				foreach($empInfo as $index => $columns) {
				foreach($columns as $key => $value) {
				 if ($key == 'therapy_name') {
				 $filtered[$value][] = $columns;
			     }
			   }
    		 }
    		foreach ($filtered as $elements) {
		     $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'SERVICE NAME: '.  $elements[0]['therapy_name'])->getStyle('A2')->getAlignment()->setHorizontal('center');
			  $rowCount = 3;
		    foreach ($elements as $element) {
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['invoice_id']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount,  date("d-m-Y", strtotime($element['created_at'])));
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount,'Services');
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_name'].' '.$element['patient_type'].' CARD NO. '.$element['benificiary_id']);
    	     $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['therapy_price']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, 1);$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['therapy_price']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['opd_id']);
    		 $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['branch_name']);
    		 $rowCount++;
    		}
    		}
    		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    		ob_get_clean();
    		 header("Content-Type: application/vnd.ms-excel");
    		 header('Content-Disposition: attachment; filename="patient_service_report.xlsx"');
    		 $objWriter->save('php://output');
    	  }else{
    		$this->session->set_userdata('branch_id', $params['branch_id']);
    		$this->session->set_userdata('report', "report_21");
    		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		redirect('clinic/report/index');
    	  }
        }elseif($export_type=='PDF'){
	   // get the HTML
		ob_start();
		$reportData = $this->Report_model->get_service_report($params);
		include(APPPATH.'views/clinic/report/print_patient_service_report.php');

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
			$this->session->set_userdata('report', "report_21");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
	   }
	  }
    }
 //ipd panel patient therapy complition report 
  public function ipd_panel_patient_therapy_report(){
    	$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_uhid' => html_escape($this->input->post('uhid')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
			
		);
		$empInfo = $this->Report_model->get_ipd_patient_completed_therapy_list($params);
         //echo "<pre>";
		 //print_r($empInfo);
		 //die;
		if (!empty($empInfo)) {
		    	$this->load->library('excel');
				$objPHPExcel = new PHPExcel();
			    $objPHPExcel->setActiveSheetIndex(0);
			  	$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'IPD NUMBER');
			  	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
		        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'DOCTOR NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'THERAPY');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'AMOUNT');	
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'PRODUCT CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'HSN CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'CATEGORY');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'THERAPIEST');
				$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'INVOICE ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'THERAPY DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'CREATED DATE');
				// Solid color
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
				 /* style apply for border in excel table */
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
                /* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);
		        $rowCount = 2;
		        foreach ($empInfo as $element) {
		            if($element['invoice_status']!='cancelled'){
				 	$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_id']);
				 	$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
				    $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient']);
				    $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['branch_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['therapy_name']);
				    $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['therapy_price']);
					$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['prodcode']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['hsn_code']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['therapy_category']);
					$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['patient_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['therapist_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['invoice_id']);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['patient_services_patient_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, date("d-m-Y", strtotime($element['therapy_date'])));
					$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
				    $rowCount++;
		            } 
		        }
			
		        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		        ob_get_clean();
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="ipd_daycare_patient_completed_therapy_report.xlsx"');
				 $objWriter->save('php://output');
		}else{
			$this->session->set_userdata('branch_id', $params['branch_id']);
			$this->session->set_userdata('report', "report_23");
			$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
			redirect('clinic/report/index');
		}

    }
    
     function panel_patient_service_retail_sale_report(){
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_id' => html_escape($this->input->post('patient_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
	
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_model->get_panel_patient_service_report($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SERVICE NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PRODUCT CODE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'PRICE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'INVICE ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PATIENT PANEL');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'CONTACT NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'THERAPY DATE');
				// Solid color
				$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');

				$styleArray = array(
					'font' => array(
						'bold' => true,
						'color' => array('rgb' => '000000')
					),
					'alignment' => array(
						'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
					)

				);
			   $rowCount = 2;	
			$userId = $this->session->userdata('id');
    	    foreach ($empInfo as $element) {
    		 $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_type']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['therapy_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['prodcode']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['therapy_price']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['invoice_id']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['patient_panel']);
			 if($userId==2273){
    		 $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['contact_number']);
    		 }else{
    		  $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, '----------------');   
    		 }
			 $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount,  date("d-m-Y", strtotime($element['invoice_date'])));
    		 $rowCount++;
    	    }
    		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    		ob_get_clean();
    		 header("Content-Type: application/vnd.ms-excel");
    		 header('Content-Disposition: attachment; filename="patient_service_sale_report.xlsx"');
    		 $objWriter->save('php://output');
    	  }else{
    		$this->session->set_userdata('branch_id', $params['branch_id']);
    		$this->session->set_userdata('report', "report_24");
    		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		redirect('clinic/report/index');
    	  }
       
    }   
    
    public function opd_patient_report_export(){
        $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			'allbranch' => html_escape($this->input->post('allbranch'))
		);

	
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_model->get_opd_panel_patient_list_report($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'DOCTOR');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'GENDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'PHONE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'APP DATE');
				// Solid color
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
			   $rowCount = 2;	
			   $userId = $this->session->userdata('id');
    	    foreach ($empInfo as $element) {
    		 $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['branch_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['doctor_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['gender']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['age']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['patient_panel']);
    		 if($userId==64){
    		 $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['contact_number']);
    		 }else{
    		  $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, '---------------------');   
    		 }
    		 $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount,  date("d-m-Y", strtotime($element['date_app'])));
    		 $rowCount++;
    	    }
    		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    		ob_get_clean();
    		 header("Content-Type: application/vnd.ms-excel");
    		 header('Content-Disposition: attachment; filename="opd_patient_list_report.xlsx"');
    		 $objWriter->save('php://output');
    	  }else{
    		$this->session->set_userdata('branch_id', $params['branch_id']);
    		$this->session->set_userdata('report', "report_25");
    		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		redirect('clinic/report/index');
    	  }
    }

    function get_champion_data_report(){
        	$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
		    'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
			$this->load->library('excel');
			$empInfo = $this->Report_model->get_champion_data_report($params);
			if(!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'GENDER');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PHONE');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'APP BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'AAP STATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'PATIENT TYPE');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'APP DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'CONFIRM BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'UHID');
		        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'CONFIRM DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'CREATED DATE');
				
				// Solid color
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
			   $rowCount = 2;	
			   $userId = $this->session->userdata('id');
    	     foreach ($empInfo as $element) {
    		 $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['gender']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
    		 if($userId==64){
    		 $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['contact_number']);
    		 }else{
    		  $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, '---------------------');   
    		 }
    		 $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['branch_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['appointment_state']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['patient_type']);
    		 $appointmentDate=date("d-m-Y", strtotime($element['appointment_date']));
    		 if($appointmentDate!='01-01-1970'){
    		 $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount,  date("d-m-Y", strtotime($element['appointment_date'])));
    		 }else{
    		 $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount,  '');    
    		 }
    		 $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['confirm_branch_name']);
    		 $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['uhid']);
    		 if(!empty($element['confirm_date'])){
    		 $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount,  date("d-m-Y", strtotime($element['confirm_date'])));
    		 }else{
    		  $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount,  ' ');   
    		 }
    		 $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount,  date("d-m-Y", strtotime($element['created_at'])));
    		 $rowCount++;
    	    }
    		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    		ob_get_clean();
    		 header("Content-Type: application/vnd.ms-excel");
    		 header('Content-Disposition: attachment; filename="champion_data_entry_list_report.xlsx"');
    		 $objWriter->save('php://output');
    	  }else{
    		$this->session->set_userdata('branch_id', $params['branch_id']);
    		$this->session->set_userdata('report', "report_26");
    		$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		redirect('clinic/report/index');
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
    		$advance = $value['patient_advance_amount'] - $value['orderPrice'];
    		$excelData[] = $value + ['advance_amount' => $advance > 0 ? $advance : 0];
    	}		
    	
    	$excelColumnName = [  'PATIENT UHID', 'BRANCH', 'PATIENT NAME', 'DEPOSIT AMOUNT', 'ORDER AMOUNT', 'ADVANCE AMOUNT', 'PAYMENT DATE'];
    	$dataKeyName = [
    		'uhid', 'branch_name', 'patient_name', 'patient_advance_amount', 'orderPrice', 'advance_amount', 'patient_payment_created_at'];
    
    	downloadExcel([
    		'name' => 'ADVANCE AMOUNT REPORT',
    		'excelColumnName' => $excelColumnName,
    		'dataKeyName' => $dataKeyName,
    		'fileName' => 'ADVANCE_AMOUNT_REPORT',
    		'excelData' => $excelData
    	]);

    }
    
        public function panel_patient_payment_recieved_report(){
        ini_set('max_execution_time', 0);
    	ini_set('memory_limit','2048M');
    	$params = array(
    		'branch_id' => html_escape($this->input->post('branch_id')),
    		'patient_id' => html_escape($this->input->post('patient_id')),
    		'uhid' => html_escape($this->input->post('uhid')),
    		'report_date' => html_escape($this->input->post('report_date')),
    		'start_date' => html_escape($this->input->post('start_date')),
    		'end_date' => html_escape($this->input->post('end_date'))
    	);
    		$this->load->library('excel');
			$empInfo = $this->Report_model->get_panel_patient_payment_recieved_report($params);
		if(!empty($empInfo)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				// set Header
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT ID');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
				$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT NAME');
				$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BRANCH');
				$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PANEL');
				$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DISCHARGE DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'BILL AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'RECIEVED DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'RECIEVED AMOUNT');
				$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'TDS AMOUNT');
		        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'UTR NUMBER');
				$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'SCHEME TYPE');
				//scheme type adding for report
				
				// Solid color
				$objPHPExcel->getActiveSheet()->getStyle('A1:M1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
				$styleArray = array(
					'font' => array('bold' => true,	'color' => array('rgb' => '000000')),
					'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
			 	    );
			   $rowCount = 2;	
			 foreach ($empInfo as $element) {
    	      $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_id']);
    	      $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_name']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['branch_name']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['patient_panel']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['discharge_date']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['bill_amount']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['recieve_date']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['recieve_amount']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['tds_amount']);
    		  $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['utr_number']);
			  $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['scheme_type']);
    		  $rowCount++;
    	    }
    		 $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    		 header("Content-Type: application/vnd.ms-excel");
    		 header('Content-Disposition: attachment; filename="panel_patient_payment_revieved_report.xlsx"');
    		 $objWriter->save('php://output');
    	  }else{
    		 //$this->session->set_userdata('branch_id', $params['branch_id']);
    		 $this->session->set_userdata('report', "report_30");
    		 $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
    		 redirect('clinic/report/index');
    	  }
    }
	// invoice based report...
	function invoice_based_report(){
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			
		);
		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');

			if( empty($_POST['branch_id']) ){
				$params = $params + ['allbranch' => $_POST['allbranch'] ];
			}
			$empInfo = $this->Report_model->get_tpa_invoice_based_report($params);
			if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'INVOICE');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'PATIENT NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'DOCTOR NAME');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'SCHEME TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'INVOICE TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'AMOUNT');	
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PATIENT IPD ID');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'PATIENT PANEL');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'BRANCH NAME');

					// Solid color
					$objPHPExcel->getActiveSheet()->getStyle('A1:k1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');

					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					/* style apply for border in excel table */
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);
					$rowCount = 2;
					foreach ($empInfo as $element) {
						if($element['pn_invoice_type']=='product' || $element['pn_invoice_type']=='service' && $element['pn_order_id']==''){
						$nvoice_id = $element['js'] .'/'. $element['mnth'] .'/'. $element['yr'].'/'. $element['serialNo'];
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("d-m-Y", strtotime($element['created'])));
						$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $nvoice_id);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['uhid']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['scheme_type']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['payment_type']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['amount_with_tax']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['patient_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['patient_type']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['branch_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						//$totalAmount+=$element['amount_with_tax'];
						$rowCount++;
					}
					}
					//$objPHPExcel->getActiveSheet()->getStyle('K' . $rowCount, $totalAmount)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					//$objPHPExcel->getActiveSheet()->getStyle('A'. $rowCount,'Total')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					//$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount,'Total');
					//$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $totalAmount);
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					ob_get_clean();
					header("Content-Type: application/vnd.ms-excel");
					header('Content-Disposition: attachment; filename="invoice_based_report.xlsx"');
					$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_41");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			}

		}
		}
			// TPA OPA Patient based report...
	function opd_patient_tpa_report(){
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
			'uhid' => html_escape($this->input->post('uhid')),
			'branch_id' => html_escape($this->input->post('branch_id')),
			'report_date' => html_escape($this->input->post('report_date')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date')),
			
		);
		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');

			if( empty($_POST['branch_id']) ){
				$params = $params + ['allbranch' => $_POST['allbranch'] ];
			}
			$empInfo = $this->Report_model->get_tpa_opd_patient_report($params);
			if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Branch');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'OPD No');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Patient');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Doctor');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'App Date');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'App Time');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Age');	
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Contact Number');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'IPD Status');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Created At');

					// Solid color
					$objPHPExcel->getActiveSheet()->getStyle('A1:k1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');

					$styleArray = array(
						'font' => array(
							'bold' => true,
							'color' => array('rgb' => '000000')
						),
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						)

					);
					/* style apply for border in excel table */
					$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
					/* style apply for bold heading and center */
					$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);
					$rowCount = 2;
					foreach ($empInfo as $element) {
						//if($element['pn_invoice_type']=='product' || $element['pn_invoice_type']=='service' && $element['pn_order_id']==''){
						$shifted = "Not-shifted";
						// Determine status based on patient data
						if (!empty($c['discharged'])) {
							$shifted = "Discharged";
						}else if (!empty($c['patientIpd'])) {
							$shifted = "IPD-shifted";
						}
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['branch_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, date("d-m-Y", strtotime($element['date_app'])));
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['time_slot']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['age']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['contact_number']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, htmlspecialchars($shifted));
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						//$totalAmount+=$element['amount_with_tax'];
						$rowCount++;
					//}
					}
					//$objPHPExcel->getActiveSheet()->getStyle('K' . $rowCount, $totalAmount)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					//$objPHPExcel->getActiveSheet()->getStyle('A'. $rowCount,'Total')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
					//$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount,'Total');
					//$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $totalAmount);
					$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
					ob_get_clean();
					header("Content-Type: application/vnd.ms-excel");
					header('Content-Disposition: attachment; filename="tpa_opd_patient_report.xlsx"');
					$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('branch_id', $params['branch_id']);
				$this->session->set_userdata('report', "report_43");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('clinic/report/index');
			}

		}
	}
}
//End of Department controller
