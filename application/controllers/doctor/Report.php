<?php

 /**
 * Author: Harjinder Singh
 * Desc:Report Controller
 *
 */
class Report extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('Customlib');
        $this->load->library('sendsmslib');
        $this->load->library('user_agent');
        $this->load->helper(array('cookie', 'url'));
        $this->load->database();
        $this->load->model('Registration_model');
        $this->load->model('Userlead_model');
        $this->load->model('Users_model');
        $this->load->model('Report_model');
        $this->load->model('Configuration_model');
        if (!$this->session->userdata('validated')) {
            redirect('doctor/login/index');
        }
        $userID=$this->session->userdata('id');
        $checkIsManager = $this->Users_model->check_doctor_as_manager($userID);
        $countIsManager = count($checkIsManager);
        $userGroupID=$this->session->userdata('group_id');
        if($userGroupID!=3){
          if($countIsManager==0) {
            $this->session->set_flashdata('warning', 'No Permission to access this page');
            //redirect('doctor/');
          }
        }

    }


    function index()
    {
        $data['manager'] = $this->Report_model->get_doctor_manager();
        $data['report'] = '';
        $data['_view'] = 'doctor/report/index';
        $this->load->view('layouts/doctor/body', $data);
    }

    function show_champion_report_sheet(){
        $export_type=html_escape($this->input->post('export_type'));
        $params = array(
            'added_by' => html_escape($this->input->post('added_by')),
            'report_date' => html_escape($this->input->post('report_date')),
            'start_date' => html_escape($this->input->post('start_date')),
            'end_date' => html_escape($this->input->post('end_date'))
        );
        // echo $params['added_by'];
        if ($export_type == "EXCEL") {
            $this->load->library('excel');
            $report = $this->Report_model->get_doctor_request_data($params);
            $getDataByOrder = $this->Report_model->get_doctor_request_by_order_data($params);
            // echo "<pre>";
            // print_r($report);
            // die;
            $allChampData = array_merge($report,$getDataByOrder);
            // print('<pre>');
            // print_r($allChampData);
            // print('</pre>'); die;
            if (!empty($allChampData)) {
                $objPHPExcel = new PHPExcel();
                $objPHPExcel->setActiveSheetIndex(0);
                $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
                //$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('00FFFF');
                $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'REQUESTER');
                $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'DOCTOR ID');
                $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'MOBILE');
                $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'ADDRESS');
                $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'NAME');
                $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'GENDER');
                $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'CLINIC NAME');
                $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'IS CLINIC VISIT');
                $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'IS TREATMENT START');
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'TOTAL ORDER AMOUNT');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'COMMISSION IN 5%');

                /* style apply for background color in heading */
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
                $borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'), ), ), );
                /* style apply for bold heading and center */
                $objPHPExcel->getActiveSheet()->getStyle('A1:L1')->applyFromArray($styleArray);
                $rowCount = 2;
                foreach ($allChampData as $element) {

                    if ($element['status'] == 'confirmed') {
                        $is_clinic_visit = 1;
                    }else{
                        $is_clinic_visit = 0;
                    }
                    $commission = ($element['total_price']/100) *5;

                    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
                    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['name']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['emp_id']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, '------');
                    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['address']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['patient_name']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['gender']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['clinicName']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $is_clinic_visit);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['treatment_start']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['total_price']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(19);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $commission);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(18);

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
                redirect('doctor/report/index');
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
				redirect('doctor/report/index');
			  }
	    }


    }

  function doctor_report()
    {
        $data['report'] = '';
        $data['_view'] = 'doctor/report/doctor_report';
        $this->load->view('layouts/doctor/body', $data);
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
         if($export_type=='EXCEL') {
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
            include(APPPATH.'views/doctor/report/print_opd_template.php');
           }elseif($patient_type=='IPD'){
            $reportData = $this->Report_model->get_ipd_diagnosis_patient_filter_report($params);
            include(APPPATH.'views/doctor/report/print_ipd_template.php');
           }else{
            $reportData = $this->Report_model->get_daycare_diagnosis_patient_filter_report($params);
            include(APPPATH.'views/doctor/report/print_daycare_template.php');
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
            $mpdf->baseScript = 1;  // Use values in classes/ucdn.php  1 = LATIN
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
            redirect('doctor/report/index');
           }
      }

    }

 public function patient_discharge_report(){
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
        $empInfo = $this->Report_model->patient_discharge_report($params);
        // echo "<pre>";
        // print_r($empInfo);
        // die;
        if (!empty($empInfo)) {
                $objPHPExcel = new PHPExcel();
                $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'UHID');
                $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'BRANCH');
                $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'NAME');
                $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GENDER');
                $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'ADDRESS');
                $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'STATE');
                $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CITY');
                $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DISCHARGE DATE');
                $rowCount = 2;
                foreach ($empInfo as $element) {
                      if($element['branch_id']){
							$branch = $this->Report_model->branch_name_details($element['branch_id']);
							$branch_name = $branch['name'];
						     }
                    // echo "<pre>";
                    // print_r($branch_name);
                    // echo $status;
                    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['uhid']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $branch_name);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, htmlspecialchars_decode($element['address']));
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, htmlspecialchars_decode($element['state']));
                    $objPHPExcel->getActiveSheet()->getColumnDimension('f')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, htmlspecialchars_decode($element['city']));
                    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['created_at']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);

                    $rowCount++;
                }
                 $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
                 header("Content-Type: application/vnd.ms-excel");
                 header('Content-Disposition: attachment; filename="patient_discharge_report.xlsx"');
                 $objWriter->save('php://output');
        }else{
            $this->session->set_userdata('branch_id', $params['branch_id']);
            $this->session->set_userdata('report', "report_3");
            $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
            redirect('doctor/report/doctor_report');
        }

    }else if($export_type=='PDF'){
        ob_start();

        $empInfo = $this->Report_model->patient_register($params);
        include(APPPATH.'views/doctor/report/patient_discharge_report.php');

        if(!empty($empInfo)){
            $html = ob_get_clean();
            include(APPPATH."third_party/mpdf60/mpdf.php");
            $mpdf=new mPDF('','A4');
            //$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
            //$mpdf->mirrorMargins = true;
            $mpdf->SetDisplayMode('fullpage');
            //==============================================================
            $mpdf->autoScriptToLang = true;
            $mpdf->baseScript = 1;  // Use values in classes/ucdn.php  1 = LATIN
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
            redirect('doctor/report/doctor_report');
          }
       }
   }
}
