<?php

/**
 * Author: Harjinder Singh
 * Desc:CCM Followup Controller
 *
 */
class uploadReferralData extends CI_Controller
{
  public $validExtension;
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('videosdklib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Patient_model');
		$this->load->model('Registration_model');
		$this->load->model('Appointment_model');
		$this->load->model('Video_model');
		$this->load->model('Package_model');
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');
		$this->load->model('Consultancy_fees_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Medicine_model');
		$this->load->model('Order_model');
		$this->load->model('Kansoft_api_model');
    $this->load->model('Ccm_followup_model');


		if (!$this->session->userdata('validated')) {
			redirect('team/login/index');
		}

		$userGroupID = $this->session->userdata('group_id');
		$group       = [10, 11, 12, 14, 19];

		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
			redirect('team');
		}
		$this->validExtension = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpeg'];
	}


  function index() {
    $request            = $_GET;
    $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_list($request);
    print_r($data); die;
    $data['_view']      = 'team/uploaded_referral/uploaded_referral_list';
    $this->load->view('layouts/team/body', $data);
  }


  function pending_followup() {
    $request            = $_GET;
    $data['pending_ccm_followup'] = $this->Ccm_followup_model->get_pending_ccm_followup_list($request);
    // print_r($data); die;
    $data['_view']      = 'team/uploaded_referral/pending_referral_list';
    $this->load->view('layouts/team/body', $data);
  }


  function view($id) {
    $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_by_id($id);
    $data['_view']      = 'team/uploaded_referral/detail';
    $this->load->view('layouts/team/body', $data);
  }


  function pending_detail($id) {
    $data['pending_ccm_followup'] = $this->Ccm_followup_model->get_pending_ccm_followup_by_id($id);
    $data['_view']      = 'team/uploaded_referral/pending_detail';
    $this->load->view('layouts/team/body', $data);
  }


  function edit($id) {
    // echo $id; die;
    $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_by_id($id);
    $data['_view']      = 'team/uploaded_referral/edit_form';
    $this->load->view('layouts/team/body', $data);
  }

  function update($id) {
    if(isset($id) && $id>0) {
      $getCCMFollowupId = $id;
      $checkFollowup = $this->Ccm_followup_model->get_ccm_followup_by_id($id);
      if(!empty($checkFollowup['id'])) {
          $params = [
                      'doctor_remarks' => $this->input->post('doctor_remarks'),
                   ];

          $result = $this->Ccm_followup_model->update_ccm_followup_by_id($getCCMFollowupId, $params);

          if($result) {
            $this->session->set_flashdata('success', 'CCM Followup Data Updated Successfully!');
            redirect('team/uploadReferralData/index');
          } else {

          }
      } else {
        $this->session->set_flashdata('error', 'Sorry Invalid Emp id!');
        redirect('team/uploadReferralData/index');
      }
    }
  }


    public function upload_referral_data(){
    if(isset($_POST) && count($_POST) > 0){
      $path = "./public/uploads/images/";
      require_once APPPATH . "/third_party/PHPExcel.php";
      $config['upload_path'] = $path;
      $config['allowed_types'] = 'xlsx|xls|csv';
      $config['remove_spaces'] = TRUE;
      $this->load->library('upload', $config);
      $this->upload->initialize($config);
      if (!$this->upload->do_upload('duty_excell')) {
      $error = array('error' => $this->upload->display_errors());
      }else{
      $data = array('upload_data' => $this->upload->data());
      }
      if(empty($error)){
      if (!empty($data['upload_data']['file_name'])) {
      $import_xls_file = $data['upload_data']['file_name'];
      } else {
      $import_xls_file = 0;
      }
      echo $inputFileName = $path . $import_xls_file;
      try {
      $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
      $objReader = PHPExcel_IOFactory::createReader($inputFileType);
      $objPHPExcel = $objReader->load($inputFileName);
      $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
      // print('<pre>');
      // print_r($allDataInSheet);
      // print('</pre>'); //die;
      $allDataInSheet = array_slice($allDataInSheet, 1);
      foreach($allDataInSheet as $key => $value) {
        // echo $value['A']."<br>";
        $inserdata['clinic_name'] = trim($value['B']);
        $inserdata['doctor_name'] = trim($value['C']);
        $inserdata['emp_id'] = trim($value['D']);
        $inserdata['patient_name'] = trim($value['E']);
        $inserdata['contact_no'] = trim($value['F']);
        $inserdata['delivered_date'] = trim($value['G']);
        $inserdata['order_status'] = trim($value['H']);
        $inserdata['scheme_name'] = trim($value['I']);
        $inserdata['cod_amount'] = trim($value['J']);


        $result = $this->Ccm_followup_model->import_ccm_followup($inserdata);
        if($result){
        unset($inserdata);
        }
      }

       $this->session->set_flashdata('success', 'CCM Followup added successfuly');
       redirect('team/uploadReferralData/index');

      } catch (Exception $e) {
      die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
      . '": ' .$e->getMessage());
      }
      }else{
      echo $error['error'];
      }
      }else{
       $this->session->set_flashdata('error', 'No Data Found');
       redirect('team/uploadReferralData/index');
      }

  }


  function ccm_followup_report(){
    $data['report']='';
    $data['_view'] = 'team/uploaded_referral/ccm_followup_report';
    $this->load->view('layouts/team/body',$data);
  }


    public function ccm_followup_export(){
    $export_type=html_escape($this->input->post('export_type'));

    $params = array(
      'emp_id' => html_escape($this->input->post('branch_id')),
      'contact_number'=>html_escape($this->input->post('contact_number')),
      'report_date' => html_escape($this->input->post('report_date')),
      'start_date' => html_escape($this->input->post('start_date')),
      'end_date' => html_escape($this->input->post('end_date'))
    );
    if ($export_type=='EXCEL') {
      // load excel library
      $this->load->library('excel');
      $empInfo = $this->Ccm_followup_model->get_ccm_followup_report($params);
      // echo "<pre>";
      // print_r($empInfo);
      // die;
      if (!empty($empInfo)) {
          $objPHPExcel = new PHPExcel();
          $objPHPExcel->setActiveSheetIndex(0);
          $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Clinic Name');
          $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Doctor Emp ID');
          $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Doctor Name');
          $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Patient Name');
          $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Contact Number');
          $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Delivered Date');
          $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Order Status');
          $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Scheme Name');
          $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'COD Amount');
          $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Doctor Remarks');
          $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Created At');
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
            // print_r($element); die;
            // echo $status;

            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['clinic_name']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['emp_id']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['doctor_name']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_name']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['contact_no']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['delivered_date']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['order_status']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['scheme_name']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['cod_amount']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount,$element['doctor_remarks']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['created_at']);
            $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);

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
           header('Content-Disposition: attachment; filename="ccm_followup_report.xlsx"');
           $objWriter->save('php://output');
      }else{
        $this->session->set_userdata('report', "report_1");
        $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
        redirect('team/uploadReferralData/ccm_followup_report');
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



  public function pending_ccm_followup_export(){
  $export_type=html_escape($this->input->post('export_type'));

  $params = array(
    'emp_id' => html_escape($this->input->post('branch_id')),
    'contact_number'=>html_escape($this->input->post('contact_number')),
    'report_date' => html_escape($this->input->post('report_date')),
    'start_date' => html_escape($this->input->post('start_date')),
    'end_date' => html_escape($this->input->post('end_date'))
  );
  if ($export_type=='EXCEL') {
    // load excel library
    $this->load->library('excel');
    $empInfo = $this->Ccm_followup_model->get_pending_ccm_followup_report($params);
    // echo "<pre>";
    // print_r($empInfo);
    // die;
    if (!empty($empInfo)) {
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Clinic Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Doctor Emp ID');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Doctor Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Patient Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Contact Number');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Delivered Date');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Order Status');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Scheme Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'COD Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Doctor Remarks');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Created At');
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
          // print_r($element); die;
          // echo $status;

          $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['clinic_name']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['emp_id']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['doctor_name']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['patient_name']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['contact_no']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['delivered_date']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['order_status']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['scheme_name']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element['cod_amount']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount,$element['doctor_remarks']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
          $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['created_at']);
          $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);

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
         header('Content-Disposition: attachment; filename="pending_ccm_followup_report.xlsx"');
         $objWriter->save('php://output');
    }else{
      $this->session->set_userdata('report', "report_1");
      $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
      redirect('team/uploadReferralData/ccm_followup_report');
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


}
