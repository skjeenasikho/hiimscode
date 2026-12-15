<?php

/**
 * Author: Harjinder Singh
 * Desc:CCM Followup Controller
 *
 */
class Ccmfollowup extends CI_Controller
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
    $this->load->model('Report_model');
    $this->load->model('Doctor_model');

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
    $data['_view']      = 'team/uploaded_referral/uploaded_referral_list';
    $this->load->view('layouts/team/body', $data);
  }
 function index_new() {
    
    $request            = $_GET;
   // $data['ccm_followup'] = $this->Ccm_followup_model->get_ccm_followup_list($request);
    $data['_view']      = 'team/uploaded_referral/uploaded_referral_list_new';
    $this->load->view('layouts/team/body', $data);
  }    
 function ccm_followup_datatable(){
		$branch_id 	=	$this->session->userdata('login_branch');
		$columns 	= 	[
				0=>"id",
				1=>"patient_name",
				2=>"contact_number",
				3=>"delivered_date",
				4=>"expert_name",
				5=>"emp_id",
				6=>"scheme_name",
				7=>"order_status",
				8=>"cod_amount",
				9=>"created_at",
				10=>"action"
			];
		
		
		
    $ccm_followup =  $this->Ccm_followup_model->get_ccm_followup_datatable($_REQUEST, $columns);	
	 $requestData = $_REQUEST;
	 $data        = array();
	 $i 		  = $requestData['start'];

     if( $ccm_followup['result'] ){

			foreach ($ccm_followup['result'] as $key => $value) {
				$i++; 


        $getDoctorName = '';
        $rowBgClass = '';

        // Fetch doctor name safely
        if (!empty($value['doctor_id']) && $value['doctor_id'] != 0) {
            $doctor = $this->Doctor_model->get_doctor($value['doctor_id']);
            if (!empty($doctor) && !empty($doctor['name'])) {
                $getDoctorName = $doctor['name'];
            }
        }

        // Set background class if remarks exist
        if (!empty($value['doctor_remarks'])) {
            $rowBgClass = "custom-bg-class"; // Add this class to your <tr class="...">
        }

				$site_url = site_url('team/ccmfollowup/view/'.$value['id']);
        $action = '<a href="'.$site_url.'" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>';
				
				
				$nestedData['id'] 				=	$i;
				$nestedData['patient_name'] 			=	$value['patient_name']?$value['patient_name']:'';
				//$nestedData['customer_name'] 	=	$value['patient_name']?$value['patient_name']:'';
				//$nestedData['contact_number'] 	=	$value['contact_no']?$value['contact_no']:'';
        $nestedData['contact_number'] = !empty($value['contact_no']) ? 'XXXXX' . substr($value['contact_no'], 5, 12) : '';
				$nestedData['delivered_date'] 		=	$value['delivered_date']?$value['delivered_date']:'';
				$nestedData['expert_name'] 		=	$getDoctorName;
				$nestedData['emp_id'] 	=	$value['emp_id']?$value['emp_id']:'';
				$nestedData['scheme_name'] 	=	$value['scheme_name']?$value['scheme_name']:'';
				//$nestedData['order_status'] 			=	$value['order_status']?$value['order_status']:'';
        $bgColor = ($value['order_status'] == 'Delivered') ? 'background-color: #49be25;' : 'background-color: #2596be;';
        $nestedData['order_status'] = !empty($value['order_status']) 
    ? '<span class="label label-default text-white" style="' . $bgColor . '">' . $value['order_status'] . '</span>' 
    : '';
				$nestedData['cod_amount'] 		=	$value['cod_amount']?$value['cod_amount']:'';
				$nestedData['created_at'] 		=	date("d, M Y",  strtotime($value['created_at']))?date("d, M Y",  strtotime($value['created_at'])):''; 
				$nestedData['action'] 			=	$action; 
				$data[]           				=   $nestedData;
				
			}
		}


		$json_data = array(
			"draw"            => intval( $requestData['draw'] ),
			"recordsTotal"    => $ccm_followup['totalRecord'],
			"recordsFiltered" => $ccm_followup['totalRecord'],
			"data"            => $data
		);

  		echo json_encode($json_data);
	}
  function pending_followup() {
    $request            = $_GET;
    $data['pending_ccm_followup'] = $this->Ccm_followup_model->get_pending_ccm_followup_list($request);
    // print_r($data); die;
    $data['_view']      = 'team/uploaded_referral/pending_referral_list';
    $this->load->view('layouts/team/body', $data);
  }

 function pending_followup_new() {
    $request            = $_GET;
    //$data['pending_ccm_followup'] = $this->Ccm_followup_model->get_pending_ccm_followup_list($request);
    $data['_view']      = 'team/uploaded_referral/pending_referral_list_new';
    $this->load->view('layouts/team/body', $data);
  }
  
 function ccm_followup_pending_datatable(){
		$branch_id 	=	$this->session->userdata('login_branch');
		$columns 	= 	[
				0=>"id",
				1=>"patient_name",
				2=>"contact_number",
				3=>"delivered_date",
				4=>"expert_name",
				5=>"emp_id",
				6=>"scheme_name",
				7=>"order_status",
				8=>"cod_amount",
				9=>"created_at",
				10=>"action"
			];
		
		
		
    $ccm_pending_followup =  $this->Ccm_followup_model->get_pending_ccm_followup_datatable($_REQUEST, $columns);	
   
	 $requestData = $_REQUEST;
	 $data        = array();
	 $i 		  = $requestData['start'];
   
     if( $ccm_pending_followup['result'] ){
			foreach ($ccm_pending_followup['result'] as $key => $value) {
				$i++; 


        $getDoctorName = '';
        $rowBgClass = '';

        // Fetch doctor name safely
        if (!empty($value['doctor_id']) && $value['doctor_id'] != 0) {
            $doctor = $this->Doctor_model->get_doctor($value['doctor_id']);
            if (!empty($doctor) && !empty($doctor['name'])) {
                $getDoctorName = $doctor['name'];
            }
        }

        // Set background class if remarks exist
        if (!empty($value['doctor_remarks'])) {
            $rowBgClass = "custom-bg-class"; // Add this class to your <tr class="...">
        }

				$site_url = site_url('team/ccmfollowup/pending_detail/'.$value['id']);
        $action = '<a href="'.$site_url.'" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>';
				
				
				$nestedData['id'] 				=	$i;
				$nestedData['patient_name'] 			=	$value['patient_name']?$value['patient_name']:'';
				//$nestedData['contact_number'] 	=	$value['contact_no']?$value['contact_no']:'';
        $nestedData['contact_number'] = !empty($value['contact_no']) ? 'XXXXX' . substr($value['contact_no'], 5, 12) : '';
				$nestedData['delivered_date'] 		=	$value['delivered_date']?$value['delivered_date']:'';
				$nestedData['expert_name'] 		=	$getDoctorName;
				$nestedData['emp_id'] 	=	$value['emp_id']?$value['emp_id']:'';
				$nestedData['scheme_name'] 	=	$value['scheme_name']?$value['scheme_name']:'';
				//$nestedData['order_status'] 			=	$value['order_status']?$value['order_status']:'';
        $bgColor = ($value['order_status'] == 'Delivered') ? 'background-color: #49be25;' : 'background-color: #2596be;';
        $nestedData['order_status'] = !empty($value['order_status']) 
    ? '<span class="label label-default text-white" style="' . $bgColor . '">' . $value['order_status'] . '</span>' 
    : '';
				$nestedData['cod_amount'] 		=	$value['cod_amount']?$value['cod_amount']:'';
				$nestedData['created_at'] 		=	date("d, M Y",  strtotime($value['created_at']))?date("d, M Y",  strtotime($value['created_at'])):''; 
				$nestedData['action'] 			=	$action; 
				$data[]           				=   $nestedData;
				
			}
		}


		$json_data = array(
			"draw"            => intval( $requestData['draw'] ),
			"recordsTotal"    => $ccm_pending_followup['totalRecord'],
			"recordsFiltered" => $ccm_pending_followup['totalRecord'],
			"data"            => $data
		);

  		echo json_encode($json_data);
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
            redirect('team/ccmfollowup/index');
          } else {

          }
      } else {
        $this->session->set_flashdata('error', 'Sorry Invalid Emp id!');
        redirect('team/ccmfollowup/index');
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
      if (!$this->upload->do_upload('ccm_followup_excell')) {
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
       redirect('team/ccmfollowup/index');

      } catch (Exception $e) {
      die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
      . '": ' .$e->getMessage());
      }
      }else{
      echo $error['error'];
      }
      }else{
       $this->session->set_flashdata('error', 'No Data Found');
       redirect('team/ccmfollowup/index');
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
          ob_get_clean();
           header("Content-Type: application/vnd.ms-excel");
           header('Content-Disposition: attachment; filename="ccm_followup_report.xlsx"');
           $objWriter->save('php://output');
      }else{
        $this->session->set_userdata('report', "report_1");
        $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
        redirect('team/ccmfollowup/ccm_followup_report');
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
        ob_get_clean();
         header("Content-Type: application/vnd.ms-excel");
         header('Content-Disposition: attachment; filename="pending_ccm_followup_report.xlsx"');
         $objWriter->save('php://output');
    }else{
      $this->session->set_userdata('report', "report_1");
      $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
      redirect('team/ccmfollowup/ccm_followup_report');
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


function branch_consultancy_report_export(){
      $export_type=html_escape($this->input->post('export_type'));

      $params = array(
        'report_date' => html_escape($this->input->post('report_date')),
        'start_date' => html_escape($this->input->post('start_date')),
        'end_date' => html_escape($this->input->post('end_date'))
      );

        if ($export_type=='EXCEL') {
          // load excel library
          $this->load->library('excel');
          $empInfo = $this->Report_model->get_consultancy_order_report_export($params);
          // echo "<pre>";
          // print_r($empInfo);
          // die;
          if (!empty($empInfo)) {
            $objPHPExcel = new PHPExcel();
              $objPHPExcel->setActiveSheetIndex(0);
                // set Header
            $objPHPExcel->getActiveSheet()->setTitle(" RETAIL CONSULTANCY REPORT ");
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'KANSOFT ORDER NUMBER');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'ORDER NUMBER');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PATIENT UHID');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'BRANCH');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PATIENT NAME');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PRODUCT CODE');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'FINAL PRICE');
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DATE');
        $objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('81a8e3');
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
        $objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);
        // set Row
         $rowCount = 2;
         foreach ($empInfo as $element) {
           $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['response_id']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['id']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['patient_uhid']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['branch_user']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['customer_name']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['prodcode']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['price']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
           $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['order_date']);
           $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
           $rowCount++;
            }
             $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
             ob_get_clean();
             header("Content-Type: application/vnd.ms-excel");
             header('Content-Disposition: attachment; filename="branch_consultancy_report_export.xlsx"');
             $objWriter->save('php://output');
          }else{
            $this->session->set_userdata('branch_id', $params['branch_id']);
            $this->session->set_userdata('report', "report_24");
            $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
            redirect('team/ccmfollowup/ccm_followup_report');
          }

        }elseif($export_type=='PDF'){
          // get the HTML
            ob_start();
            $reportData = $this->Report_model->get_retail_sales_order_report_export($params);
              include(APPPATH.'views/admin/report/print_branch_consultancy_report_export.php');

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
              $this->session->set_userdata('report', "report_26");
              $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
              redirect('team/ccmfollowup/ccm_followup_report');
             }
        }

}

   function retail_sales_report_export(){
          ini_set('max_execution_time', 0);
          ini_set('memory_limit','2048M');
          $export_type=html_escape($this->input->post('export_type'));
		  $params = array(
		 'branch_id' => html_escape($this->input->post('branch_id')),
		 'report_date' => html_escape($this->input->post('report_date')),
		 'start_date' => html_escape($this->input->post('start_date')),
		 'end_date' => html_escape($this->input->post('end_date'))
    	 );
	if ($export_type=='EXCEL') {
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
			        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'RECIEVE AMOUNT');
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'DOCTOR NAME');
			        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'BRANCH USERNAME');
			        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'ORDER TYPE');
			        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'DELIVERUY STATUS');
			        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'REMARKS');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'GOODS/SERVICE');
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'PATIENT TYPE');
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'KS ORDER ID');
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
					$objPHPExcel->getActiveSheet()->getStyle('A1:U1')->applyFromArray($styleArray);
			         // set Row
			        $rowCount = 2;
			        foreach ($empInfo as $element) {
						if ($element['curnt_doctor']) {
						 $doctorname = $element['curnt_doctor'];
						}else{
						 $doctorname = $element['doctor_name'];
						}
						//$doctorname="";
						$sellType = ($element['sell_type'] == 'product') ? 'P' : (($element['sell_type'] == 'service') ? 'S' : '');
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
			            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['recieved_amount']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $doctorname);
						$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
			            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['branch_user']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
			            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['order_type']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
			            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['delivery_status']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
			            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['remark']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $sellType);
						$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element['patient_type']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
						$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element['response_id']);
						$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
				        $rowCount++;
				    }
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
					redirect('team/ccmfollowup/ccm_followup_report');
				}

			}

  }
  
   function patient_order_sale_report_export(){
        $export_type=html_escape($this->input->post('export_type'));
        $patient_type=html_escape($this->input->post('patient_type'));
        $params = array(
        'report_date' => html_escape($this->input->post('report_date')),
        'start_date' => html_escape($this->input->post('start_date')),
        'end_date' => html_escape($this->input->post('end_date')),
        'branch_id' => html_escape($this->input->post('branch_id')),
        'patient_type' => $patient_type,
          );
        if($export_type=='EXCEL') {
          //$fileName = 'data-' . time() . '.xlsx';
          // load excel library
          $this->load->library('excel');
          $empAllData= $this->Report_model->get_patient_order_sale_report($params);
          $objPHPExcel = new PHPExcel();
          $objPHPExcel->setActiveSheetIndex(0);
          // set Header
          if (!empty($empAllData)) {
            $objPHPExcel->getActiveSheet()->setTitle("OPD PATIENT REPORT");
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PATIENT NAME');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'UHID');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'AGE');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GEN');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CONSULTANT NAME');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'DOA');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DOD');
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'CONTACT NUMBER');
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'PATIENT TYPE');
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'SERVICE ORDER PRICE');
            $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PRODUCT ORDER PRICE');
            $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'BRANCH');
            $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'PATIENT TYPE');
            $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'LAST BRANCH');
          
              // set Row
            $rowCount = 2;
            foreach ($empAllData as $element){
    
              // $orderPrice = $this->Report_model->get_patient_total_order_price($element['uhid'],$patient_type);
              if(!empty($element['end_date'])) {
                $dischargeDate = date("d-m-Y", strtotime($element['end_date']));
              } else {
                $dischargeDate = "";
              }
              $branchId = $element['lastbranchId'];
              $this->db->select('branch.*');
              $this->db->where_in('branch.id',$branchId);
              $result = $this->db->get('branch')->row_array();
              if($element['pt_type']=="ipd"){ $ptType='ipd'; }elseif($element['pt_type']=="day_care"){ $ptType='day care'; }else{ $ptType='opd'; }

              $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['patient_name']);
              $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['uhid']);
              $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['age']);
              $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['gender']);
              $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['doctor_name']);
              $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, date("d-m-Y", strtotime($element['created_at'])));
              $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $dischargeDate);
              $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element['contact_number']);
              $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $ptType);
              $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element['TotalServiceOrder']);
              $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['TotalProductOrder']);
              $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['branch_name']);
              $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, ($element['branch_name'] == $result['name'])?'Repeat':'Fresh');
              $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $result['name']);
              $rowCount++;
            }
            $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
            ob_end_clean();
            header("Content-Type: application/vnd.ms-excel");
            header('Content-Disposition: attachment; filename="patient_order_sale_report.xlsx"');
            $objWriter->save('php://output');
          }else{
            $this->session->set_userdata('branch_id', $params['branch_id']);
            $this->session->set_userdata('report', "report_26");
            $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
            redirect('team/ccmfollowup/ccm_followup_report');
          }
        }
      }
      
      function patient_registration_export(){
        // error_reporting(E_ALL);
        // ini_set('display_errors', 1);
        ini_set('max_execution_time', 0);
  		  ini_set('memory_limit','2048M');
        $data = $this->Report_model->patientRegisterReport($_POST);
        if( !$data ){
            $this->session->set_userdata('branch_id', $_POST['branch_id']);
            $this->session->set_userdata('report', "report_22");
            $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $excelColumnName = [  'PATIENT NAME', 'UHID', 'AGE', 'GEN', 'CONTACT NUMBER', 
                              'DIAGNOSIS', 'CONSULTANT NAME', 'Type','Patient Type', 'Previews Branch', 
                              'Current Branch', 'DATE', 'REMARKS' ];
        $dataKeyName = [
          'patient_name', 'uhid', 'age', 'gender', 'contact_number', 'diagnosis',
          'doctorName', 'type', 'appointment_type', 'previewBranchName', 'currentBranchName',
          'created_at', 'remark'
        ];

        
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);

        if( $_POST['patient_type'] == 'IPD' || $_POST['patient_type'] == 'alldata' ){
          if( $dateColumnKey = array_search('DATE', $excelColumnName) ){
              $excelColumnName[$dateColumnKey] = 'DOA';
          }                     

          array_splice($excelColumnName, array_search('AGE', $excelColumnName), 0, 'BED NUMBER');
          array_splice($excelColumnName, array_search('DOA', $excelColumnName), 0, 'DOD');

          array_splice($dataKeyName, array_search('age', $dataKeyName), 0, 'bed_number');
          array_splice($dataKeyName, array_search('remark', $dataKeyName), 0, 'end_date');

        }

        $objPHPExcel->getActiveSheet()->setTitle("Patient Report");

        $alpha = range('A', 'Z');
        $excelColumn = [];
        foreach($excelColumnName as $key => $value){
              $key = $alpha[$key % count($alpha)] . (int)($key / count($alpha) + 1);
              $excelColumn[$key] = $value;
              $objPHPExcel->getActiveSheet()->SetCellValue($key, $value);
        }
          
        $excelByColumnRow = array_combine($dataKeyName, array_keys($excelColumn));
        $columnArray = [];
        $i = 2;
        foreach($data as $key => $value){
            foreach($excelByColumnRow as $childKey => $childValue){
              $columnKey   = substr($childValue,0,-1).$i; 
              $columnValue = isset($value[$childKey]) && !empty($value[$childKey]) ? str_replace('\n','',$value[$childKey]) : 'N/A';
              $columnArray[$key][$columnKey] = $columnValue;
              $objPHPExcel->getActiveSheet()->SetCellValue($columnKey, $columnValue); 
            }
            $i++;
        }

        $fileName = ($_POST['patient_type'] == 'alldata')?'all':strtolower($_POST['patient_type']);
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        ob_end_clean();
        header("Content-Type: application/vnd.ms-excel");
        header('Content-Disposition: attachment; filename="'.$fileName.'_patient_report.xlsx"');
        $objWriter->save('php://output'); 
      }
      
      function patient_disease_report_export(){

        //  error_reporting(E_ALL);
        //  ini_set('display_errors', 1);

        $POST     = $this->input->post();
        $result   = $this->Report_model->get_patient_other_diagnosis($POST);
        if(!$result){
          $this->session->set_userdata('branch_id', $params['branch_id']);
          $this->session->set_userdata('report', "report_27");
          $this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
          redirect('team/ccmfollowup/ccm_followup_report');
        }

        ini_set('max_execution_time', 0);
        ini_set('memory_limit','2048M');

        $excelColumnName = [ 'Date', 'Patient Name', 'Uhid', 'Doctor Name','Diagnosis', 'Invoice Id', 'Visit Type', 'Medicine Pick', 'Current Branch', 'Preview Branch' ];

        $excelData = [];

        foreach($result as $value){
          $excelData[] = [ 'date_app' => $value['date_app'], 'patient_name' => $value['patient_name'], 'uhid' => $value['uhid'],
                          'doctor_name' => $value['doctor_name'], 'diagnosisName' => ($value['diagnosisName'])?str_replace(["\r\n", "\r", "\n"], '', $value['diagnosisName']):'N/A' ,
                          'invoiceId' => $value['invoiceId'], 'visit_type' => ($value['lastSecondBranch'])?'Repeat':'Fresh',
                            'medicine_pick' => ($value['invoiceId'])?'Yes': 'No', 'currentBranch' => $value['branch_name'], 
                            'lastSecondBranch' => ($value['lastSecondBranch'])?$value['lastSecondBranch']: 'N/A'
                        ];
        }

        $dataKeyName = array_keys(reset($excelData));

        $fileName = 'patient_disease_report';
        if( $POST['patient_disease'] == 'ckd' ){
          $fileName = 'patient_ckd_disease_report';
        }elseif( $POST['patient_disease'] == 'cancer' ){
          $fileName = 'patient_cancer_disease_report';
        }

        downloadExcel([
            'name' => 'Patient Disease Report',
            'excelColumnName' => $excelColumnName,
            'dataKeyName' => $dataKeyName,
            'fileName' => $fileName,
            'excelData' => $excelData
        ]);

      }
      
 function show_champion_report_sheet(){
    $export_type=html_escape($this->input->post('export_type'));
    $confirmed_type=html_escape($this->input->post('confirmed_type'));
    $UserID=$this->session->userdata('id');
    $params = array(
		'branch_id'=>0,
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
            // $objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'OLD ADVANCE AMOUNT');

				/* style apply for background color in heading */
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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'), ), ), );
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
				$rowCount = 2;
				foreach ($report as $element) {

				if ($element['status'] == 'confirmed') {  $is_clinic_visit = 1;  }else{ $is_clinic_visit = 0;  }
				if ($element['uhid'] ) {
					$treatment_start = 1;
					$s = $this->Report_model->get_service_price_by_uhid($element['uhid']);
					if($s['pat_price']){
						$service = $s['pat_price'];
					}else{
						$service = 0;
					}

					$p = $this->Report_model->get_product_price_by_uhid($element['uhid']);
					if($p['pat_price']){
						$product = $p['pat_price'];
					}else{
						$product =0;
					}

					$c = $this->Report_model->get_consultant_price_by_uhid($element['uhid']);
					if($c['pat_price']){
						$consultant = $c['pat_price'];
					}else{
						$consultant =0;
					}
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
					if($UserID==275 || $UserID == 395 ){
					  $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element['contact_number']);
					}else{
					  $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, '---------');
					}
					$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element['gender']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element['address']);
					$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
					$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element['clinicName']);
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


					$rowCount++;

				}

				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_get_clean();
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="referral_report.xlsx"');
				$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('report', "report_28");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('admin/report/doctor_refferal_report');
			}
		}
	}else{
		if ($export_type == "EXCEL"){
			$this->load->library('excel');
			$report = $this->Report_model->get_doctor_request_data($params);
			//echo "<pre>";
			//print_r($report);
			//echo $this->db->last_query(); 
			//die;
			if (!empty($report)) {
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);
				$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'DATE');
				$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'CONFIRM DATE');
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

				/* style apply for background color in heading */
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
				$borderStyleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => '010a03'), ), ), );
				/* style apply for bold heading and center */
				$objPHPExcel->getActiveSheet()->getStyle('A1:Z1')->applyFromArray($styleArray);
				$rowCount = 2;
				foreach ($report as $element) {

					if ($element['status'] == 'confirmed') {  $is_clinic_visit = 1;  }else{ $is_clinic_visit = 0;  }
					if ($element['uhid']) {
						$treatment_start = 1;
						$s = $this->Report_model->get_service_price_by_uhid($element['uhid']);
						if($s['pat_price']){
							$service = $s['pat_price'];
						}else{
							$service = "-";
						}

						$p = $this->Report_model->get_product_price_by_uhid($element['uhid']);
						if($p['pat_price']){
							$product = $p['pat_price'];
						}else{
							$product ="-";
						}

						$c = $this->Report_model->get_consultant_price_by_uhid($element['uhid']);
						if($c['pat_price']){
							$consultant = $c['pat_price'];
						}else{
							$consultant ="-";
						}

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
						$branch_name = $element['confirm_branch_name'];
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
					 if($UserID==275 || $UserID== 395 ){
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
					$rowCount++;

				}

				$objPHPExcel->getActiveSheet()->getStyle(
					'A1:' .
					$objPHPExcel->getActiveSheet()->getHighestColumn() .
					$objPHPExcel->getActiveSheet()->getHighestRow()
				)->applyFromArray($borderStyleArray);
				$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_get_clean();
				header("Content-Type: application/vnd.ms-excel");
				header('Content-Disposition: attachment; filename="referral_report.xlsx"');
				$objWriter->save('php://output');
			}else{
				$this->session->set_userdata('report', "report_28");
				$this->session->set_flashdata('error', 'Error! No Record Found! Try with diffrent date');
				redirect('team/ccmfollowup/ccm_followup_report');
			}
		}
	}

}


}
