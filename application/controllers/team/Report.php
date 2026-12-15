<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Report Controller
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
        $this->load->model('Logs_model');
		$this->load->model('Followup_model');
		$this->load->model('Patient_model');
        $this->load->model('Report_model');
		if(!$this->session->userdata('validated')){
			redirect('team/login/index');
		}

    }

   	    /**
	 * List Page for Day care patirnt.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function index(){
        $data['patient'] = $this->Followup_model->get_medical_report_followup();
        $data['_view'] = 'team/report/index';
        $this->load->view('layouts/team/body',$data);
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

		if(!empty($from_date)){
		 $this->db->where('follow_up_date >=', $from_date." 00:00:00");
		}
		if(!empty($to_date)){
		 $this->db->where('follow_up_date <=', $to_date." 23:59:59");
		}
		$this->db->order_by('id', 'desc');
        $data['patient'] = $this->db->get('patient_report')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['_view'] = 'team/report/index';
        $this->load->view('layouts/team/body',$data);
		}
	}

	function lead_assign_to_agent(){
		if($this->input->post()){
		  $next_followup_date =$this->input->post('next_followup_date');
		  $patient_type =$this->input->post('patient_type');
		  $agent_id =$this->input->post('agent_id');
		  $patient_uhid =$this->input->post('sel_patient_uhid');
          $patientUhidArr=explode(',',$patient_uhid);
		  foreach($patientUhidArr as $uhidArr){
			   $patientUhidType=explode('_',$uhidArr);
		  	   $param=array(
				'uhid'=>$patientUhidType[0],
				'assign_user_id'=>$agent_id,
				'patient_type' =>$patientUhidType[1],
				'status' =>'assigned',
				'followup_type' =>'report',
				'report_id' =>$patientUhidType[2],
				);
				$followupID=$this->Followup_model->assign_follow_up_leads($param);
			if($followupID){
				$leadParam=array(
				'followup_id'=>$followupID,
				'uhid'=>$patientUhidType[0],
				'followup_date'=>$next_followup_date,
				'status' =>'open',
				);
				$this->Followup_model->add_agent_lead($leadParam);
			}
		  }
		 $this->session->set_flashdata('success', 'Lead Assign to Agent successfully');
          redirect('team/report/index');

		}

	}


	  /**
	 * Index Page for this controller.
	 *@param $start - Starting of patient table's index to get query
	 *
	 */
    function vopd_report(){
		$data['report']='';
	    $data['_view'] = 'team/report/vopd_report';
        $this->load->view('layouts/team/body',$data);
    }

   	public function vopd_export(){
		$export_type=html_escape($this->input->post('export_type'));

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'contact_number'=>html_escape($this->input->post('contact_number')),
			'report_date' => html_escape($this->input->post('report_date')),
      'report_status' => html_escape($this->input->post('report_status')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_model->vopd_status_report($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Patient Name');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Phone Number');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'DOB');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Gender');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Doctor');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'User Agent');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Currency');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Amount');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Payment Status');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Transaction id');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Payment Date');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Mode of Amount');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'District');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'State');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Address');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Closer Status');
          $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Closer Sub Status');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Date');
					$objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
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

						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['contact_number']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['parent_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor_name']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['added_by_user']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, 'INR');
						$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['Price']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['payment_status']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount,$element['transaction_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['payment_date']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['payment_method']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['tehsil']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['state']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $filestatus);
						$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['address']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['video_status']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element['video_sub_status']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element['created_at']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);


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
					 header('Content-Disposition: attachment; filename="Video Consultation Status Report.xlsx"');
					 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('report', "report_1");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/report/vopd_report');
			}

		}else if($export_type=='PDF'){
			ob_start();

			$empInfo = $this->Report_model->vopd_status_report($params);
			include(APPPATH.'views/team/report/print_vopd_status.php');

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
				$this->session->set_userdata('report', "report_1");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/report/vopd_report');
			  }
	 }
	}

	public function vopd_telly_export(){
		$export_type=html_escape($this->input->post('export_type'));
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'uhid' => html_escape($this->input->post('uhid')),
			'patient_type' => html_escape($this->input->post('patient_type')),
			'contact_number'=>html_escape($this->input->post('contact_number')),
			'report_date' => html_escape($this->input->post('report_date')),
      'report_status' => html_escape($this->input->post('report_status')),
			'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
		if ($export_type=='EXCEL') {
			// load excel library
			$this->load->library('excel');
			$empInfo = $this->Report_model->vopd_status_report($params);
			// echo "<pre>";
			// print_r($empInfo);
			// die;
			if (!empty($empInfo)) {
					$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Voucher Type');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Voucher No');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Voucher Date');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Ref No');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Patient Name');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Address_1');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Address_2');
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'State');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Sales Ledger Name');
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Amount');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Discount');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Net Amount');
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Narration');
					$objPHPExcel->getActiveSheet()->getStyle('A1:M1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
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

				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, 'Consultancy sales');
				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['created_at']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['patient']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['address']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['state'] );
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $payment_status);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount,  $element['Price']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['Price']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['payment_method']);
				$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);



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
					 header('Content-Disposition: attachment; filename="Video Consultation Tally Report.xlsx"');
					 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('report', "report_2");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/report/index');
			}

		}else if($export_type=='PDF'){
			ob_start();

			$empInfo = $this->Report_model->vopd_status_report($params);
			include(APPPATH.'views/team/report/print_vopd_telly.php');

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
				$this->session->set_userdata('report', "report_2");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/report/index');
			  }
	   }
	}
	
	function agent_report(){
		$data['report']='';
		$data['_view'] = 'team/report/agent_report';
		$this->load->view('layouts/team/body',$data);
    }
    
    public function agent_sankalp_report_export(){
        $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'patient_wallet_type' => html_escape($this->input->post('patient_wallet_type')),
			'uhid' => html_escape($this->input->post('uhid')),
			'report_date' => html_escape($this->input->post('report_date')),
    		'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
	    $walletInfo = $this->Report_model->agent_sankalp_sale_report($params);
	    //print_r($walletInfo);
	    //die;
		if(!empty($walletInfo)){
		    // load excel library
			$this->load->library('excel');
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Patient UHID');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Patient Name');
			$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Package Name');
			$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Branch');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Wallet Amount');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Pending Amount');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Added By');
			$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Created At');
			$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Expire At');
			$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
			$styleArray = array(
			  'font' => array('bold' => true,'color' => array('rgb' => '000000')),
			  'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
			);
			$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
			/* style apply for bold heading and center */
			$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);
			$rowCount = 2;
			foreach ($walletInfo as $element) {
			 if($element['created_at']){
				$createdAt = date("d-m-Y", strtotime($element['created_at']));
				$expireAt = date("d-m-Y", strtotime($element['expire']));
			  }else{
				$createdAt = "";
				$expireAt = "";
			  }
			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_id']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['pkg_name']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['bName']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['remaning_amount']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['pending']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, ucfirst($element['created_by']));
			$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $createdAt);
			$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $expireAt);
			$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
			$rowCount++;
			}
			$objPHPExcel->getActiveSheet()->getStyle('A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_get_clean();
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="Agent_Sankalp_Report_Export.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('report', "report_1");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/report/agent_report');
			}
			
      }
      
          function ipd_daycare_count_report(){
          $params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'report_date' => html_escape($this->input->post('report_date')),
    		'start_date' => html_escape($this->input->post('start_date')),
			'end_date' => html_escape($this->input->post('end_date'))
		);
	    $patientData = $this->Report_model->get_ipd_daycare_count_report($params); 
	    	if(!empty($patientData)){
		    // load excel library
			$this->load->library('excel');
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->setActiveSheetIndex(0);
			$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
			$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name');
			$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Gender');
			$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Branch');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Patient Type');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Admit Date');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Discharged Date');
			$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Days');
			$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
			$styleArray = array(
			  'font' => array('bold' => true,'color' => array('rgb' => '000000')),
			  'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
			);
			$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '010a03'),),),);
			/* style apply for bold heading and center */
			$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);
			$rowCount = 2;
			foreach ($patientData as $element) {
			if($element['created_at'] < $element['discharge_date']){ 
		    $start = strtotime($element['created_at']);
            $end = strtotime($element['discharge_date']);
            $daysBetween = ceil(abs($end - $start) / 86400);
			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['patient_name']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['gender']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['branch_name']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['type']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['created_at']);
			$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, ucfirst($element['discharge_date']));
			$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
			$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $daysBetween);
			$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
			$rowCount++;
			}
			}
			$objPHPExcel->getActiveSheet()->getStyle('A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_get_clean();
				 header("Content-Type: application/vnd.ms-excel");
				 header('Content-Disposition: attachment; filename="ipd_daycare_day_count_Report.xlsx"');
				 $objWriter->save('php://output');
			}else{
				$this->session->set_userdata('report', "report_1");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/report/agent_report');
			}
      }  

}
//End of Appointment Follo Up controller
