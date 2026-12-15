<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Dashboard Controller
 *
 */
class Dashboard extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database(); 
		$this->load->model('Branch_model');	
        $this->load->model('Logs_model');		
		$this->load->model('Appointment_model');
		$this->load->model('Medicine_model');
		$this->load->model('Services_model');
		$this->load->model('Doctor_model');
		$this->load->model('Registration_model');
        $this->load->model('Patient_model');
		$this->load->model('Dashboard_model');
	   if(!$this->session->userdata('validated')){
			redirect('admin/login/index');
		}  
		
    } 
	
   		 /**
	 * Index Page for this controller.
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
    function all_appointment($start=0){ 
	    $branchId=$this->session->userdata('login_branch');
	    $limit = 15;
        $data['appointment'] = $this->Dashboard_model->get_all_appointment($limit,$start);
		//pagination
		$config['base_url'] = site_url('admin/dashboard/all_appointment');
		$config['total_rows'] = $this->Dashboard_model->count_all_appointment($branchId);
		$config['per_page'] = 15;
		//Bootstrap 4 Pagination fix
		$config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination">';
		$config['full_tag_close']   = '</ul></nav></div>';
		$config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']    = '</span></li>';
		$config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
		$config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['next_tag_close']   = '<span aria-hidden="true"></span></span></li>';
		$config['next_tag_close']   = '<span aria-hidden="true">&raquo;</span></span></li>';
		$config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['prev_tag_close']   = '</span></li>';
		$config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['first_tag_close']  = '</span></li>';
		$config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['last_tag_close']   = '</span></li>';		
		$this->pagination->initialize($config);
        $data['link'] =$this->pagination->create_links();
		
	    $data['_view'] = 'admin/dashboard/all_appointment';
        $this->load->view('layouts/admin/body',$data);
    }
	
	/**
     * Search appointment
	 * @param $start - Starting of appointment table's index to get query
     */
	function appointment_search(){		
		if($this->input->post()){
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('doctor_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
			
			$branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			$doctor_id =$this->input->post('doctor_id');
			$_SESSION['doctor_id'] = $doctor_id;
			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
			$contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
		}else{
			$branch_id = $_SESSION['branch_id'];
			$doctor_id = $_SESSION['doctor_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
		}		 
				
		$this->db->select('appointment.*');
        $this->db->join('registration', 'registration.id=appointment.patient_id', 'LEFT'); 	
     	$this->db->where('appointment.status', 'active');
		if(!empty($branch_id)){
         $this->db->where('appointment.branch_id', $branch_id);		
	    } 
		if(!empty($doctor_id)){
         $this->db->where('appointment.doctor_id', $doctor_id);
		}
		if(!empty($uhid)){
         $this->db->where('appointment.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('registration.contact_number', $contact_number);
		}
	    $this->db->order_by('appointment.date_app', 'desc');    		 
	    $data['appointment'] = $this->db->get('appointment')->result_array();
		//print_r($data['appointment']); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['doctor_id'] = $doctor_id;
		$data['_view'] = 'admin/dashboard/all_appointment';
        $this->load->view('layouts/admin/body',$data);
	}

	public function import_stock_data()
	{
		// Correct path
		$filePath = FCPATH . 'public/uploads/Stock_units_group_names.xlsx';

		if (!file_exists($filePath)) {
			echo "File not found: " . $filePath;
			die;
			return;
		}

		// Load PHPExcel
		$this->load->library('excel');
		$objPHPExcel = PHPExcel_IOFactory::load($filePath);

		// Read first sheet
		$sheet = $objPHPExcel->getActiveSheet();
		$highestRow = $sheet->getHighestRow();

		for ($row = 2; $row <= $highestRow; $row++) {
			$prodcode    = trim($sheet->getCell('B' . $row)->getValue());
			$stock_group = trim($sheet->getCell('C' . $row)->getValue());
			$stock_unit  = trim($sheet->getCell('D' . $row)->getValue());

			if (!empty($prodcode)) {
				// Update medicine
				$this->db->where('prodcode', $prodcode);
				$this->db->update('medicine', [
					'stock_group' => $stock_group,
					'stock_unit'  => $stock_unit
				]);

				// Update services
				$this->db->where('prodcode', $prodcode);
				$this->db->update('services', [
					'stock_group' => $stock_group,
					'stock_unit'  => $stock_unit
				]);
			}
		}

		echo "Stock group & unit updated successfully from Excel!";
		die;

	}
	public function import_lab_tests()
    {
               // Path to the Excel file
               $filePath = FCPATH . 'public/uploads/HIIMS Rate List 09-04-2025.xlsx';

               if (!file_exists($filePath)) {
                       echo "File not found: " . $filePath;
                       die;
               }

               // Load PHPExcel library
               $this->load->library('excel');
               $objPHPExcel = PHPExcel_IOFactory::load($filePath);

             // Read the first sheet
               $sheet = $objPHPExcel->getActiveSheet();
                $highestRow = $sheet->getHighestRow();

               for ($row = 2; $row <= $highestRow; $row++) {
                       $test_name = trim($sheet->getCell('B' . $row)->getValue()); // Column B → Test Name
                       $test_fee  = trim($sheet->getCell('C' . $row)->getValue()); // Column C → DELHI fee

                       if (!empty($test_name)) {
                               $data = [
                                       'test_name' => $test_name,
                                       'test_description' => $test_name, // same as test name
                                       'test_fee' => is_numeric($test_fee) ? floatval($test_fee) : 0,
                                       'created_at' => date('Y-m-d H:i:s')
                               ];

                               // Insert into lab_tests table
                               $this->db->insert('lab_tests', $data);
                       }
               }

               echo "Lab tests imported successfully from Excel!";
               die;
    }

	
}
//End of Appointment controller