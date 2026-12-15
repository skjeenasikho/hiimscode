<?php

 /**
 * Author: Vikas Pandey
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
            redirect('request/login/index');
        }

    }


    function index()
    {
        $data['manager'] = $this->Report_model->get_manager_champ();
        $data['report'] = '';
        $data['_view'] = 'request/report/index';
        $this->load->view('layouts/request/body', $data);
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
            $report = $this->Report_model->get_request_data($params);
            $getDataByOrder = $this->Report_model->get_request_by_order_data($params);
            // echo "<pre>";
            // print_r($getDataByOrder);
            // die;
            $allChampData = array_merge($report,$getDataByOrder);
            if (!empty($allChampData)) {
                $objPHPExcel = new PHPExcel();
                $objPHPExcel->setActiveSheetIndex(0);
                $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
                //$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('00FFFF');
                $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'REQUESTER');
                $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'MOBILE');
                $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'ADDRESS');
                $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'NAME');
                $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'GENDER');
                $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CLINIC NAME');
                $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'IS CLINIC VISIT');
                $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'IS TREATMENT START');
                $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'TOTAL ORDER AMOUNT');
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'COMMISSION IN 5%');
             
                /* style apply for background color in heading */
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
                $borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'), ), ), );
                /* style apply for bold heading and center */
                $objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray($styleArray);
                $rowCount = 2;
                foreach ($allChampData as $element) {

                    if ($element['status'] == 'confirmed') {
                        $is_clinic_visit = 1;
                    }else{
                        $is_clinic_visit = 0;
                    }
                    $commission = ($element['total_price']/100) *5;

                    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("d-m-Y", strtotime($element['start_date'])));
                    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['name']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, '------');
                    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['address']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['patient_name']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['gender']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['clinicName']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $is_clinic_visit);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['treatment_start']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
                    $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['total_price']);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(19);
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $commission);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(18);
                    
                    $rowCount++;

                }
                $objPHPExcel->getActiveSheet()->getStyle(
                    'A1:' .
                    $objPHPExcel->getActiveSheet()->getHighestColumn() .
                    $objPHPExcel->getActiveSheet()->getHighestRow()
                )->applyFromArray($borderStyleArray);
                $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
                header("Content-Type: application/vnd.ms-excel");
                header('Content-Disposition: attachment; filename="invoice_wise_report.xlsx"');
                $objWriter->save('php://output');
            }else{
                // $this->session->set_userdata('branch_id', $params['branch_id']); 
                $this->session->set_userdata('report', "report_18"); 			
                $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');	
                redirect('request/report/index');
            }
        }else if($export_type=='PDF'){
			ob_start();

			$payInfo = $this->Report_model->get_request_data($params);
			include(APPPATH.'views/request/report/print_champ_report.php');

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
				redirect('request/report/index');   
			  }
	    }
	 
        
    }
}