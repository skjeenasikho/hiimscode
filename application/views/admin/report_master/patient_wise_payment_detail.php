<!-- Patient registeratin wise summmaries -->
<div class="col-md-4" id="Patient_Wise_Payment_Detail_Report" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/patient_wise_payment_detail_report_queue/', array("class" => "form-horizontal", "name" => "report_download")); ?>
			<input type="hidden" name="branch_id" id="patient_wise_payment_detail_report_queue">
			<h4 class="mb-4 font-weight-bold text-center">Patient Wise Payment Detail</h4>
			<div class="row mb-3">
				<div class="card-min-height">
					<div class="row ">
						<div class="col-md-12 report-col mb-3">
							<?php
							$branchId = $this->session->userdata('login_branch');
							if ($branchId == 0 || $branchId == 7) {
								$this->CI->load->model('Branch_model');
								$branchArr = $this->CI->Branch_model->get_all_branch();
							?>
								<label for="branch_id" class="control-label font-16">Branch</label>
								<select name="branch_id" id="branch_id_18" class="form-control selBranch">
									<option value="">--Select Branch--</option>
									<?php
									for ($i = 0; $i < count($branchArr); $i++) {
										if ($branchArr[$i]['status'] == 'active') {
									?>
											<option value="<?= $branchArr[$i]['id'] ?>"><?= $branchArr[$i]['name'] ?></option>
									<?php
										}
									}
									?>
								</select>
							<?php
							} else {
								echo '<input name="branch_id" id="branch_id" type="hidden" value="' . $branchId . '">';
							}
							?>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="contact_number" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_number" id="contact_number">
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="report_date" id="report_date38" onchange="patientReportExportDateChange('report_date38',38)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
						<div class="col-md-12 report-col report-right">
							<div id="report_date_range38" style="display:none">
								<input type="text" name="start_date" id="report_start_date38" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date" id="report_end_date38" value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-12">
					<button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
				</div>
			</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</div>