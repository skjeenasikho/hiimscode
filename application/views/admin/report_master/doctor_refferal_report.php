<div class="col-md-4" id="doctor_refferal_report" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/doctor_reff_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
			<input type="hidden" name="branch_id" id="report_18_branch">
			<h4 class="mb-4 font-weight-bold text-center">Referral Report</h4>
				<div class="row mb-3">
				  	<div class="card-min-height">
						  <div class="row ">
							  <div class="col-md-12 report-col mb-3">
								  <?php
									$this->CI->load->model('Report_model');
									$managerArr = $this->CI->Report_model->get_doctor_manager();
									?>
									<label for="added_by" class="control-label font-16">Requester</label>
									<select name="added_by"  id="added_by"  class="form-control">
										<option value="">--Select Requester--</option>
										<?php
											for($i=0;$i<count($managerArr);$i++)
												{
													?>
												<option value="<?=$managerArr[$i]['id']?>"><?=$managerArr[$i]['name']?></option>
										<?php
											}
											?>
									</select>
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="confirmed_type" class="control-label font-16">Confirmed Or Referral</label>
								<select name="confirmed_type" class="form-control">
									<option value="">--select--</option>
									<option value="confimed">Confirmed</option>
									<option value="referral">Referral</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<select name="date_range" class="form-control" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
								</select>
							</div>
							<div class="col-md-12 report-col report-right d-none dateRangeContainer">
								<div id="report_date_inputs">
									<input type="text" name="start_date"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date" value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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