<?php

 /**
 * Author:
 * Desc:Services Controller
 *
 */
class Services extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library(['Customlib', 'form_validation']);
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model(['Services_model', 'Branch_model' ]);
		if(! $this->session->userdata('validated')){
		   redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		//1 Admin 2 Branch Admin 5 Pharmacist
		$group=array(1,2,5,17);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
		}
    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of services table's index to get query
	 *
	 */
     function index(){
		 $branchID=$this->session->userdata('login_branch');
		 if(isset($_POST) && count($_POST) > 0){
         $branchId = html_escape($this->input->post('branch_id'));
	     $data['services'] = $this->Services_model->get_branch_all_services($branchId);
		 $data['branch_id'] = $branchId;
		 }else{
		  if($branchID>0){
          $data['services'] = $this->Services_model->get_limit_services($branchId);
		  }

		 }
	    $data['_view'] = 'admin/services/index';
        $this->load->view('layouts/admin/body',$data);
    }

    /**
     * Details services
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['services'] = $this->Services_model->get_service($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/services/details';
        $this->load->view('layouts/admin/body',$data);
	}


	/**
     * Export services
	 * @param $export_type - CSV or PDF type
     */
	
  function search() {
      if($this->input->post()){
         $branchId=$this->input->post('branch_id');
         $export_expence_data =$this->input->post('export_expence_data');
         if(!empty($export_expence_data)){
           if($export_expence_data=='CSV'){
              // file name
              $filename = 'services_'.date('Ymd').'.csv';
              header("Content-Description: File Transfer");
              header("Content-Disposition: attachment; filename=$filename");
              header("Content-Type: application/csv; ");
              // get data
              // $this->db->order_by('id', 'desc');
              // $doctorData = $this->Doctor_model->get_csv_export_doctor();
              if($branchId>0){
                $this->db->where('branch_id', $branchId);
              }
              $this->db->order_by('id', 'desc');
              $exportServices = $this->db->get('services')->result_array();
              // echo $this->db->last_query(); die;
              // file creation
              $file = fopen('php://output', 'w');
              $header = array("Id","Branch Id","Product ID","Name","Prodcode","Category","Sub Category","Price","Hsn Code","Gst Rate","S Tax","C Tax","Cess Tax","Barcode Applicable","Is Active","Is Mapped","Created Date","Updated Date");
              fputcsv($file, $header);
              $i=1;
              foreach ($exportServices as $key=>$line){
                $line['id'] = $i;
                fputcsv($file,$line);
                $i++;
              }
              fclose($file);
              exit;
           }
           else if($export_expence_data=='Pdf'){
           	if($branchId>0){
                $this->db->where('branch_id', $branchId);
              }
		    $this->db->order_by('id', 'desc');
		    $services = $this->db->get('services')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/services/print_template.php');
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
	  }
         }

         if($branchId>0){
           $this->db->where('branch_id', $branchId);
         }
         $this->db->order_by('id', 'desc');

          $data['services'] = $this->db->get('services')->result_array();
      		// echo $this->db->last_query();  //die;
      		$db_error = $this->db->error();
      		if (!empty($db_error['code'])){
      			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
      			exit;
      		}
  	      $data['_view'] = 'admin/services/index';
          $this->load->view('layouts/admin/body',$data);
      }
    }
    
    function export(){
              // file name
              $filename = 'services_'.date('Ymd').'.csv';
              header("Content-Description: File Transfer");
              header("Content-Disposition: attachment; filename=$filename");
              header("Content-Type: application/csv; ");
              $this->db->select('services.*, branch.name as branch_name');
              $this->db->join('branch', 'branch.id=services.branch_id', 'LEFT');
              //$this->db->order_by('id', 'desc');
              $exportServices = $this->db->get('services')->result_array();
              // echo $this->db->last_query(); die;
              // file creation
              $file = fopen('php://output', 'w');
              $header = array("Id","Branch Id","Product ID","Name","Prodcode","Category","Sub Category","Price","Hsn Code","Gst Rate","S Tax","C Tax","Cess Tax","Barcode Applicable","Is Active","Is Mapped","Created Date","Updated Date");
              fputcsv($file, $header);
              $i=1;
              foreach ($exportServices as $key=>$line){
                $line['id'] = $i;
                fputcsv($file,$line);
                $i++;
              }
              fclose($file);
              exit;
           }

           function room(){
        $sesBranchId=$this->session->userdata('login_branch');
        if($sesBranchId>0){
          $branchId=$sesBranchId; 
        }else{
            $postBranchId=$this->input->post('branch_id');
            if($postBranchId>0){
                $branchId=$postBranchId;
            }else{
                $branchId=0;
            } 
        } 
        $data['services'] = $this->Services_model->get_all_therapy_room($branchId);
      $data['_view'] = 'admin/services/room';
        $this->load->view('layouts/admin/body',$data);
  }

    function addRoom(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
          $POST = htmlEscape($_POST);    
            $config = [
                  [
                    'field' => 'branch_id', 'label' => 'Branch', 'rules' => 'required'
                  ],
                  [
                    'field' => 'building', 'label' => 'Building', 'rules' => 'required'
                  ],
                  [
                    'field' => 'room_number', 'label' => 'Room Number', 'rules' => 'required'
                  ],
                  [
                    'field' => 'gender_category', 'label' => 'Gender Cat.', 'rules' => 'required'
                  ],
              ];
            $this->form_validation->set_rules($config);
            if(!$this->form_validation->run()){
              _setAlert('error_flash', validation_errors(), 1);
            }
            if(isset($POST['id'])){
              $edit = $POST;
              unset($edit['id']);
              $this->db->where('id', $POST['id'])->update('therapy_room', $edit);
              $message = 'Room successfully updated.';
            }else{
              $this->db->insert('therapy_room', $POST);
              $message = 'Room successfully added.';
            }
            _setAlert('success_flash', $message, 1);
        }
        $data['branches'] = [];
        if($_GET['id']){
          $data['edit'] = $this->Services_model->get_all_therapy_room($branchId, $_GET['id']);
        }
        if(!getBranch()){
          $data['branches'] = $this->Branch_model->get_all_branch();
        }
        $this->load->view('admin/services/addRoom', $data);
    }
}
