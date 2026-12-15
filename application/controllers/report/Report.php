<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Author: Amirul Momenin
 * Desc:Landing Page
 */

 require_once APPPATH . 'controllers/admin/MasterReport.php'; // Correct path


class Report extends CI_Controller {
    function __construct(){
			parent::__construct();
			 $this->load->helper('url'); 
			 $this->load->helper('form');
			 $this->load->helper(array('cookie', 'url')); 	
			 $this->load->database(); 
			 $this->load->model('Kansoft_api_model');
		} 
	/**
	 * Index Page for this controller.
	 *
	 */


	 public function index() {
		//$this->Kansoft_api_model->cron_logs("SalesForce Report Master");
	   	// Fetch data from database
		$this->db->select('*');
		$this->db->where('is_download', '0');
		$this->db->where('DATE(create_at)', date('Y-m-d'));
		$this->db->limit(1);
		$this->db->order_by('sort', 'DESC');
		$this->db->order_by('id', 'ASC');
		$this->db->from('report_queue');
		$query = $this->db->get();
		$result = $query->result_array();
		if (!empty($result)) {
		$reportController = new MasterReport(); // Create instance
			foreach ($result as $row) { // Loop through each record
				if(!empty($row['queue_start_time'])){
					$startTime = strtotime($row['queue_start_time']);
					$currentTime = time();
					$diffInMinutes = ($currentTime - $startTime) / 60;
					if($diffInMinutes > 15 && !empty($row['queue_start_time'])) {
					  $this->db->where('id', $row['id'])->update('report_queue', ['is_download' => 3]);
					  continue;
					}
				}
			    
            	$this->db->where('id', $row['id']);
				$this->db->update('report_queue', ['queue_start_time' => date('Y-m-d H:i:s'),'is_download'=>1]);

				if ($row['report_type'] == 'patient_round_sheet') {
					$this->db->where('id', $row['id']);
					$this->db->update('report_queue', ['queue_start_time' => date('Y-m-d H:i:s')]);
	
					// Process the report
					$report = $reportController->patient_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'naturopathy_staff_sheet') {
					$this->db->where('id', $row['id']);
					$this->db->update('report_queue', ['queue_start_time' => date('Y-m-d H:i:s')]);
	
					// Process the report
					$report = $reportController->naturopathy_staff_sheet_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'bed_status_sheet_export') {
					$this->db->where('id', $row['id']);
					$this->db->update('report_queue', ['queue_start_time' => date('Y-m-d H:i:s')]);
	
					// Process the report
					$report = $reportController->bed_status_sheet_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'retail_sales_order_report') {
					
				
					// Process the report
					$report = $reportController->retail_sales_order_report_export_new($row);
					
					
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'room_availability_report') {
					// Process the report
					$report = $reportController->room_availability_sheet_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'financial_report') {
					// Process the report
					$report = $reportController->financial_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'discount_approval_financial_report') {
					// Process the report
					$report = $reportController->discount_approval_financial_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_diagnosis_report') {
					// Process the report
					$report = $reportController->patient_diagnosis_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_referral_report') {
					// Process the report
					$report = $reportController->patient_referral_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'branch_expense_report') {
					// Process the report
					$report = $reportController->branch_expense_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'retail_sales_report') {
					// Process the report
					$report = $reportController->retail_sales_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'refund_product_report') {
					// Process the report
					$report = $reportController->refund_product_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'refund_order_report') {
					// Process the report
					$report = $reportController->refund_order_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_open_free_medicine_report') {
					// Process the report
					$report = $reportController->patient_open_free_medicine($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'retailsales_service_report') {
					// Process the report
					$report = $reportController->retailsales_service_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'retail_patient_wise_sale_summary_report') {
					// Process the report
					$report = $reportController->retail_patient_wise_sale_summary($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'cod_sales_order_report') {
					// Process the report
					$report = $reportController->cod_sales_order_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'old_new_register_report') {
					// Process the report
					$report = $reportController->old_new_register_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_registration_report') {
					// Process the report
					$report = $reportController->patient_registration_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_detail_registration_report') {
					// Process the report
					$report = $reportController->patient_detail_registration_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_diet_report') {
					// Process the report
					$report = $reportController->patient_diet_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_entry_report') {
					// Process the report
					$report = $reportController->patient_entry_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_referral_report') {
					// Process the report
					$report = $reportController->patient_opd_sla_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'bed_occupied_report') {
					// Process the report
					$report = $reportController->bed_occupied_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'past_bed_occupied_report_queue') {
					// Process the report
					$report = $reportController->past_bed_occupied_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'shuddhi_sankalp_report') {
					// Process the report
					$report = $reportController->patient_wallet_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'madhumeh_mukt_bharat_report') {
					// Process the report
					$report = $reportController->madhumehMuktBharatReport_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'doctor_visit_report') {
					// Process the report
					$report = $reportController->doctor_visit_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'clinic_patient_detail_report') {
					// Process the report
					$report = $reportController->clinic_patient_detail_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_advance_amount_report') {
					// Process the report
					$report = $reportController->patient_advance_amount_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_order_sale_report') {
					// Process the report
					$report = $reportController->patient_order_sale_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'branch_consultancy_report') {
					// Process the report
					$report = $reportController->branch_consultancy_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'doctor_incentives_report') {
					// Process the report
					$report = $reportController->doctorsIncentives_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'package_closing_report') {
					// Process the report
					$report = $reportController->package_closing_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'shuddhi_sankalp_ledger_report') {
					// Process the report
					$report = $reportController->ledger_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'ipd_package_patient_wallet_report') {
					// Process the report
					$report = $reportController->ipd_package_patient_wallet_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'advanced_amount_report') {
					// Process the report
					$report = $reportController->advanced_amount_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'all_in_one_patient_detail_report') {
					// Process the report
					$report = $reportController->all_in_one_patient_detail_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'franchises_sales_order_report') {
					// Process the report
					$report = $reportController->FranchiseSalesOrderReportExport($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_discharge_report') {
					// Process the report
					$report = $reportController->patientDischargeReport($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_discharge_report_(By_date)') {
					// Process the report
					$report = $reportController->patientTodayDischargeReport($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'shuddhi_sankalp_ipd_doctors_incentive') {
					// Process the report
					$report = $reportController->IPDdoctorsIncentives($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'jeena_sikho_wallet_report') {
					// Process the report
					$report = $reportController->patient_wallet_report_jeenasikho($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'jeena_sikho_wallet_report_updated') {
					// Process the report
					$report = $reportController->patient_wallet_report_jeenasikho_updated($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'jeena_sikho_ledger_wallet_report') {
					// Process the report
					$report = $reportController->ledger_wallet_report_export($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'wallet_payment_report') {
					// Process the report
					$report = $reportController->wallet_payment_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'wallet_advance_report') {
					$report = $reportController->wallet_advance_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'patient_register_report') {
					$report = $reportController->patient_register_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'draft_billing_report') {
					$report = $reportController->draft_billing_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'draft_billing_unreviewed') {
					$report = $reportController->draft_billing_unreviewed($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'doctor_referral') {
					$report = $reportController->doctor_referral($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'js_health_card_issued') {
					$report = $reportController->js_health_card_issued($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'diagnostic_service_summary') {
					$report = $reportController->diagnosticServiceSummary($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'JS_Health_Card_Month') {
					$report = $reportController->healthPointTxnSummary($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'draft_billing_master_report') {
					
					$report = $reportController->draft_billing_master_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'Patient_Wise_Payment_Detail_Report') {
					$report = $reportController->patient_wise_payment_detail_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'daily_cash_deposit_report') {
					$report = $reportController->daily_cash_deposit_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'patient_package_report') {
					$report = $reportController->patient_package_report($row);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'Doctor_Referral') {
					$report = $reportController->Doctor_Referral_Generate($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'discount_approval_report') {
					$report = $reportController->discount_approval_report($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}
				if ($row['report_type'] == 'detailed_services_report') {
					$report = $reportController->detailed_services_report($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

				if ($row['report_type'] == 'retail_sales_order_tpa') {
					$report = $reportController->retail_sales_order_tpa($row, 1);
					if($report['status'] == 1){
						$filename = $report['filename'];
						$this->db->where('id', $row['id']);
						$this->db->update('report_queue', ['is_download' => 2, 'file_url' => $filename,'queue_end_time' => date('Y-m-d H:i:s')]);
						sleep(1);
					}
				}

			}
		}
	}

	public function clean_past_queue_report() {
		$this->db->select('*');
		$this->db->from('report_queue');
		//$this->db->where('is_download', '2');
	    $this->db->where('DATE(create_at) <', date('Y-m-d'));
		$this->db->order_by('id', 'ASC');
		$query 	= $this->db->get();
		$result = $query->result_array();
		if (!empty($result)) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			foreach ($result as $row) {
				$filePath = $savePath . $row['file_url'];
				// Check if file exists
				if (!empty($row['file_url']) && file_exists($filePath)) {
					unlink($filePath);
				}
				$this->db->where('id', $row['id']);
				$this->db->delete('report_queue');
				
			}		
		}
	}

	public function clean_past_queue_consolidated_report() {
		$this->db->select('*');
		$this->db->from('consolidated_report');
		//$this->db->where('is_download', '2');
	    $this->db->where('DATE(created_at) <', date('Y-m-d'));
		$this->db->order_by('id', 'ASC');
		$query 	= $this->db->get();
		$result = $query->result_array();
		if (!empty($result)) {
			$savePath = FCPATH . 'public/uploads/report_queue/';
			foreach ($result as $row) {
				$filePath = $savePath . $row['file_url'];
				// Check if file exists
				if (!empty($row['file_url']) && file_exists($filePath)) {
					unlink($filePath);
				}
				$this->db->where('id', $row['id']);
				$this->db->delete('consolidated_report');
				
			}		
		}
	}
	
}