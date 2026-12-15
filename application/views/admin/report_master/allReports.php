<style>
.report-col{
	display: inherit;
	margin-bottom: 17px;
	align-items: baseline;
}
.report-col label{
	width:125px;
}
.report-right{
	text-align:end;
}
.card-min-height{
	min-height:215px;
}
.report-label ,.report-select-l{
	margin-left:10px;
}
.report-select-r{
	margin-right:10px;
}
</style>
<div class="row">
	<div class="col-md-12 report" id="report_1" style="display: none;">
		<div class="card px-3" id="card-box">
			<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/patient_export_report_queue/',array("class"=>"form-horizontal")); ?>
			   <input type="hidden" name="branch_id" id="report_1_branch">
				<h4 class="mb-4 font-weight-bold text-center">Patient Round Sheet</h4>
					<div class="mb-3">
						<div class="row mt-2">
							<div class="col-md-8">
								<label for="patient_type" class="control-label font-16 report-label">Type</label>
								<select name="patient_type" class="form-control report-select-l">
									<option value="alldata">--Select--</option>
									<option value="IPD">IPD</option>
									<option value="daycare">Day Care</option>
								</select>
							</div>
							
							
							<div class="col-md-12 report-col report-right">
									<div id="report_date_range1" style="display:none">
									<input type="text" name="start_date"  id="report_start_date1"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date1"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
									</div>
							</div>
						</div>
					
						<div class="col-md-12">
							<button type="submit" class="btn btn-success cst-button">Submit</button>
						</div>
						
					</div>
				<?php echo form_close(); ?>
			</div>

	    </div>
	</div>
<!--patient report export end-->
<!--patient diagnosis filter report export start-->
<div class="col-md-4" id="report_2" style="display: none;">
	<div class="card px-3" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/report/patient_diagnosis_filter/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_2_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Diagnosis Report</h4>
				<div class="row mb-3">
					<div class="card-min-height">
						<div class="row ">
							<div class="col-md-12 report-col">
								<label for="diagnosis" class="control-label font-16">Diagnosis</label>
								<?php
									$this->CI->load->model('Diagnosis_model');
									$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
									?>
									<select name="diagnosis"  id="diagnosis"  class="form-control" required>
										<option value="">--Select--</option>
										<?php
											for($i=0;$i<count($diagnosisArr);$i++)
											{
										?>
												<option value="<?=$diagnosisArr[$i]['id']?>"><?=$diagnosisArr[$i]['name']?></option>
										<?php
											}
										?>
									</select>
							</div>
							<div class="col-md-12 report-col">
								<label for="patient_type" class="control-label font-16">Type</label>
									<select name="patient_type" class="form-control">
										<option value="OPD">OPD</option>
										<option value="IPD">IPD</option>
										<option value="daycare">Day Care</option>
									</select>
							</div>
							<div class="col-md-12 report-col">
								<label for="export_type" class="control-label font-16">Export File</label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL">EXCEL</option>
										<option value="PDF">PDF</option>
									</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date3" onchange="patientReportExportDateChange('report_date3',3)" class="form-control w-100" required>
										<option value="today">Today</option>
										<option value="yesterday">Yesterday</option>
										<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range3" style="display:none">
									<input type="text" name="start_date"  id="report_start_date3"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date3"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--patient diagnosis filter report export end-->
<!--Naturopathy Staff Sheet start-->
<div class="col-md-4" id="report_3" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/naturopathy_staff_sheet_export_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_3_branch">
			<h4 class="mb-4 font-weight-bold text-center">Naturopathy Staff Sheet</h4>
				<div class="row mb-3">
					<div class="card-min-height">
						<div class="row ">
							<div class="col-md-12 report-col">
								<label for="export_type" class="control-label font-16">Export File </label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL" selected>EXCEL</option>
										<!-- <option value="PDF">PDF</option> -->
									</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date2" onchange="patientReportExportDateChange('report_date2',2)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
							<div id="report_date_range2" style="display:none">
								<input type="text" name="start_date"  id="report_start_date2"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date2"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Naturopathy Staff Sheet start-->
<!--Bed Status report start-->
<div class="col-md-4" id="report_4" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/bed_status_sheet_export_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_4_branch">
			<h4 class="mb-4 font-weight-bold text-center">Bed Status Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
						<div class="col-md-12 report-col">
							<label for="bedStatus" class="control-label font-16">Select</label>
							  <select name="bedStatus" class="form-control">
								<option value="all">All</option>
								<option value="occupied">Occupied</option>
								<option value="readyToMove">Ready to move</option>
								<option value="cleaning">Cleaning</option>
							  </select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">Export File </label>
							 <select name="export_type" class="form-control">
							 	<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL" selected>EXCEL</option>
								<!-- <option value="PDF">PDF</option> -->
							</select>
						</div>
						<div class="col-md-12 report-col mt-3">
						<label for="report_date" class="control-label font-16">Report Date </label>
						 <?php echo date('F j, Y'); ?>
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
<!--Bed Status report end-->
<!--Room Availability report start-->
<div class="col-md-4" id="report_5" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/room_availability_sheet_export_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_5_branch">
			<h4 class="mb-4 font-weight-bold text-center">Room Availability Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
						<div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<option value="PDF">PDF</option>
							</select>
						</div>
						<div class="col-md-12 report-col mt-3">
						<label for="report_date" class="control-label font-16">Report Date </label>
						 <?php echo date('F j, Y'); ?>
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
<!--Room Availability report end-->
<!--Financial report start-->
<div class="col-md-4" id="report_6" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/financial_report_export_report_queue/',array("class"=>"form-horizontal")); ?>
		 <input type="hidden" name="branch_id" id="report_6_branch">
			<h4 class="mb-4 font-weight-bold text-center">Financial Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					   <div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="report_uhid" autocomplete="off">
							<div id="uhid_result"></div>
						</div>
						 <div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">Contact Wise</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no" autocomplete="off">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="type" class="control-label font-16">Type</label>
							<select name="type" class="form-control">
								<option value="OPD">OPD</option>
								<option value="IPD">IPD/DAY CARE</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="diagnosis" class="control-label font-16">Diagnosis</label>
						        <?php
							$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
							?>
							<select name="diagnosis"  id="diagnosis"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($diagnosisArr);$i++)
								{
								?>
								<option value="<?=$diagnosisArr[$i]['name']?>"><?=$diagnosisArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="patient_type" class="control-label font-16">Patient Type</label>
							  <select name="patient_type" id="patient_type" class="form-control">
                                <option value="">--Select--</option>
								<option value="NORMAL">NORMAL</option>
								<option value="CGHS">CGHS</option>
								<option value="DGHS">DGHS</option>
								<option value="CAPF">CAPF</option>
								<option value="RGHS">RGHS</option>
								<option value="Punjab Govt Employees">Punjab Govt Employees</option>
								<option value="Himachal Govt Employees">Himachal Govt Employees</option>
								<option value="TPA">TPA</option>
							  </select>

						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="doctor" class="control-label font-16">Doctor Wise</label>
							<?php
							   $this->CI->load->model('Doctor_model');
							   $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
							?>
							<select name="doctor"  id="doctor"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($doctorArr);$i++)
								{
								?>
								<option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<option value="PDF">PDF</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date4" onchange="patientReportExportDateChange('report_date4',4)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range4" style="display:none">
								<input type="text" name="start_date"  id="report_start_date4"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date4"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Financial report end-->
<!--Discount & Approval Financial report start-->
<div class="col-md-4" id="report_7" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/discount_approval_financial_report_export_report_queue/',array("class"=>"form-horizontal")); ?>
		   <input type="hidden" name="branch_id" id="report_7_branch">
			<h4 class="mb-4 font-weight-bold text-center">Discount & Approval Financial Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-0">
							<label for="discount_requester" class="control-label font-16">Discount Requerster</label>
							<?php
							   $this->CI->load->model('Users_model');
							   $UeserArr = $this->CI->Users_model->get_discount_requester();
							?>
							<select name="discount_requester"  id="discount_requester"  class="form-control">
								<option value="">--Select--</option>
								<?php
									for($i=0;$i<count($UeserArr);$i++)
									{
								?>
										<option value="<?=$UeserArr[$i]['id']?>"><?=$UeserArr[$i]['name']?></option>
								<?php
									}
								?>
							</select>
						</div>
						 <div class="col-md-12 report-col mb-0">
							<label for="discount_approval" class="control-label font-16">Discount Approval</label>
							<?php
							   $this->CI->load->model('Users_model');
							   $UeserArr = $this->CI->Users_model->get_discount_approval_user();
							?>
							<select name="discount_approval"  id="discount_approval"  class="form-control">
								<option value="">--Select--</option>
								<?php
									for($i=0;$i<count($UeserArr);$i++)
									{
										if(!empty($UeserArr[$i]['id'])){
											?>
												<option value="<?=$UeserArr[$i]['id']?>"><?=$UeserArr[$i]['name']?></option>
											<?php
										}
									}
								?>
							</select>
						</div>
					   <div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="report_uhid" autocomplete="off">
							<div id="uhid_result"></div>
						</div>
						 <div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">Contact Wise</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no" autocomplete="off">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="type" class="control-label font-16">Type</label>
							<select name="type" class="form-control">
								<option value="OPD">OPD</option>
								<option value="IPD/DAYCARE">IPD/DAY CARE</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="diagnosis" class="control-label font-16">Diagnosis</label>
						        <?php
							$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
							?>
							<select name="diagnosis"  id="diagnosis"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($diagnosisArr);$i++)
								{
								?>
								<option value="<?=$diagnosisArr[$i]['name']?>"><?=$diagnosisArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="patient_type" class="control-label font-16">Patient Type</label>
							  <select name="patient_type" id="patient_type" class="form-control">
                                <option value="">--Select--</option>
								<option value="NORMAL">NORMAL</option>
								<option value="CGHS">CGHS</option>
								<option value="DGHS">DGHS</option>
								<option value="CAPF">CAPF</option>
								<option value="RGHS">RGHS</option>
								<option value="Punjab Govt Employees">Punjab Govt Employees</option>
								<option value="Himachal Govt Employees">Himachal Govt Employees</option>
								<option value="TPA">TPA</option>
							  </select>

						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="doctor" class="control-label font-16">Doctor Wise</label>
							<?php
							   $this->CI->load->model('Doctor_model');
							   $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
							?>
							<select name="doctor"  id="doctor"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($doctorArr);$i++)
								{
								?>
								<option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<option value="PDF">PDF</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date5" onchange="patientReportExportDateChange('report_date5',5)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range5" style="display:none">
								<input type="text" name="start_date"  id="report_start_date5"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date5"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Discount & Approval Financial report end-->
<!--Patient Diagnosis report start-->
<div class="col-md-4" id="report_8" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/patient_diagnosis_report_export_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_8_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Diagnosis Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							<label for="report_type" class="control-label font-16">Report Type</label>
							<select name="report_type" class="form-control">
								<option value="details">Details</option>
								<option value="count">Count</option>
							</select>
						</div>
					   <div class="col-md-12 report-col mb-0">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="report_uhid" autocomplete="off">
							<div id="uhid_result"></div>
						</div>
						 <div class="col-md-12 report-col mb-0">
							<label for="contact_no" class="control-label font-16">Contact Wise</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no" autocomplete="off">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="type" class="control-label font-16">Type</label>
							<select name="type" class="form-control">
								<option value="OPD">OPD</option>
								<option value="IPD">IPD/DAY CARE</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="diagnosis" class="control-label font-16">Diagnosis</label>
						        <?php
							$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
							?>
							<select name="diagnosis"  id="diagnosis"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($diagnosisArr);$i++)
								{
								?>
								<option value="<?=$diagnosisArr[$i]['name']?>"><?=$diagnosisArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
							<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();

							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_8"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="patient_type" class="control-label font-16">Patient Type</label>
							  <select name="patient_type" id="patient_type" class="form-control">
	                            <option value="">--Select--</option>
								<option value="NORMAL">NORMAL</option>
								<option value="CGHS">CGHS</option>
								<option value="DGHS">DGHS</option>
								<option value="CAPF">CAPF</option>
								<option value="RGHS">RGHS</option>
								<option value="Punjab Govt Employees">Punjab Govt Employees</option>
								<option value="Himachal Govt Employees">Himachal Govt Employees</option>
								<option value="TPA">TPA</option>
							  </select>

						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="doctor" class="control-label font-16">Doctor Wise</label>
							<?php
							   $this->CI->load->model('Doctor_model');
							   $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
							?>
							<select name="doctor"  id="doctor"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($doctorArr);$i++)
								{
								?>
								<option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<option value="PDF">PDF</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date6" onchange="patientReportExportDateChange('report_date6',6)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range6" style="display:none">
								<input type="text" name="start_date"  id="report_start_date6"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date6"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Patient Diagnosis report end-->
<!--Patient Referral report start-->
<div class="col-md-4" id="report_9" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/patient_referral_report_export_report_queue/',array("class"=>"form-horizontal")); ?>
		 <input type="hidden" name="branch_id" id="report_9_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Referral Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							<label for="referral_doctor" class="control-label font-16">Referral By</label>
							  <?php
								 $this->CI->load->model('Doctor_model');
								 $drDataArr = $this->CI->Doctor_model->get_all_doctor_list();
							  ?>
							  <select name="referral_doctor_id"  id="referral_doctor"  class="form-control">
								<option value="">--Select Referral Doctor--</option>
								<?php
								 for($i=0;$i<count($drDataArr);$i++)
								 {
								?>
								<option value="<?=$drDataArr[$i]['id']?>"><?=$drDataArr[$i]['name']?></option>
								<?php
								 }
								?>
								<option value="other">Other</option>
							  </select>
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="type" class="control-label font-16">Type</label>
							<select name="type" class="form-control">
								<option value="OPD">OPD</option>
								<option value="IPD">IPD/DAY CARE</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="diagnosis" class="control-label font-16">Diagnosis</label>
						        <?php
							$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
							?>
							<select name="diagnosis"  id="diagnosis"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($diagnosisArr);$i++)
								{
								?>
								<option value="<?=$diagnosisArr[$i]['name']?>"><?=$diagnosisArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="patient_type" class="control-label font-16">Patient Type</label>
							  <select name="patient_type" id="patient_type" class="form-control">
                                <option value="">--Select--</option>
								<option value="NORMAL">NORMAL</option>
								<option value="CGHS">CGHS</option>
								<option value="DGHS">DGHS</option>
								<option value="CAPF">CAPF</option>
								<option value="RGHS">RGHS</option>
								<option value="Punjab Govt Employees">Punjab Govt Employees</option>
								<option value="Himachal Govt Employees">Himachal Govt Employees</option>
								<option value="TPA">TPA</option>
							  </select>

						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="doctor" class="control-label font-16">Doctor Wise</label>
							<?php
							   $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
							?>
							<select name="doctor"  id="doctor"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($doctorArr);$i++)
								{
								?>
								<option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<!-- <option value="PDF">PDF</option> -->
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date7" onchange="patientReportExportDateChange('report_date7',7)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range7" style="display:none">
								<input type="text" name="start_date"  id="report_start_date7"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date7"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Patient Referral report end-->
<!--Branch Expense report start-->
<div class="col-md-4" id="report_10" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/branch_expense_report_export_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_10_branch">
			<h4 class="mb-4 font-weight-bold text-center">Branch Expense Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_10"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 {
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
						<?php /*
					 	<div class="col-md-12 report-col mb-3">
							<label for="expense_category" class="control-label font-16">Category</label>
							<?php
							$this->CI->load->model('Expense_category_model');
							$categoryArr = $this->CI->Expense_category_model->get_parent_category_list();
							?>
							<select name="expense_category"  id="expense_category"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($categoryArr);$i++)
								{
								?>
								<option value="<?=$categoryArr[$i]['id']?>"><?=$categoryArr[$i]['category']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="expense_sub_category" class="control-label font-16">Sub Category</label>
							<select name="expense_sub_category"  id="expense_sub_category"  class="form-control">
							</select>
						</div> */ ?>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<!-- <option value="PDF">PDF</option> -->
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date8" onchange="patientReportExportDateChange('report_date8',8)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range8" style="display:none">
								<input type="text" name="start_date"  id="report_start_date8"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date8"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Branch Expense report end-->
<!--Retail Sales order report start-->
<div class="col-md-4" id="report_11" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/retail_sales_order_report_export_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_11_branch">
			<h4 class="mb-4 font-weight-bold text-center">Retail Sales Order Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();

							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_11"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="contact_no" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<!-- <option value="PDF">PDF</option> -->
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="report_date" id="report_date11" onchange="patientReportExportDateChange('report_date11',11)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range11" style="display:none">
									<input type="text" name="start_date"  id="report_start_date11"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date11"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Retail Sales order report end-->
<!--Retail Sales  report start-->
<div class="col-md-4" id="report_12" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/retail_sales_report_export_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_12_branch">
			<h4 class="mb-4 font-weight-bold text-center">Retail Sales Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_12"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 	for($i=0;$i<count($branchArr);$i++)
								 	{
										if($branchArr[$i]['status'] == "active"){
								?>
										<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 	} }
								?>
							  </select>
                            <?php
								}else{
										echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="contact_no" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<option value="PDF">PDF</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date12" onchange="patientReportExportDateChange('report_date12',12)" class="form-control w-100" required>
										<option value="today">Today</option>
										<option value="yesterday">Yesterday</option>
										<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range12" style="display:none">
									<input type="text" name="start_date"  id="report_start_date12"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date12"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Retail Sales report end-->
<!--Refund products Sales report start-->
<div class="col-md-4" id="report_13" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/refund_product_report_export_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_13_branch">
			<h4 class="mb-4 font-weight-bold text-center">Refund Products Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
							<div class="col-md-12 report-col mb-3">
								<?php
								 $branchId=$this->session->userdata('login_branch');
									if($branchId==0 || $branchId==7){
									$this->CI->load->model('Branch_model');
									$branchArr = $this->CI->Branch_model->get_all_branch();

								?>
								<label for="branch_id" class="control-label font-16">Branch</label>
								<select name="branch_id"  id="branch_id_13"  class="form-control selBranch">
									<option value="">--Select Branch--</option>
									<?php
										for($i=0;$i<count($branchArr);$i++)
										{  if($branchArr[$i]['status'] == "active"){
									?>
											<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
									<?php
										} }
									?>
								</select>
								<?php
									}else{
										echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
									}
								?>
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="order_no" class="control-label font-16">Order Number</label>
								<input type="text" class="form-control mb-3" name="order_no" id="order_no">
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="export_type" class="control-label font-16">Export File </label>
								<select name="export_type" class="form-control">
									<!-- <option value="CSV">CSV</option> -->
									<option value="EXCEL">EXCEL</option>
									<option value="PDF">PDF</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<select name="report_date" id="report_date13" onchange="patientReportExportDateChange('report_date13',13)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
								</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range13" style="display:none">
									<input type="text" name="start_date"  id="report_start_date13"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date13"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
</div>

<!--Refund products Sales report start-->
<div class="col-md-4" id="report_14" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/refund_order_report_export_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_14_branch">
			<h4 class="mb-4 font-weight-bold text-center">Refund Orders Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
							<div class="col-md-12 report-col mb-3">
								<?php
								 $branchId=$this->session->userdata('login_branch');
									if($branchId==0 || $branchId==7){
									$this->CI->load->model('Branch_model');
									$branchArr = $this->CI->Branch_model->get_all_branch();

								?>
								<label for="branch_id" class="control-label font-16">Branch</label>
								<select name="branch_id"  id="branch_id_14"  class="form-control selBranch">
									<option value="">--Select Branch--</option>
									<?php
										for($i=0;$i<count($branchArr);$i++)
										{
									?>
											<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
									<?php
										}
									?>
								</select>
								<?php
									}else{
									echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
									}
								?>
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="order_no" class="control-label font-16">Order Number</label>
								<input type="text" class="form-control mb-3" name="order_no" id="order_no">
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="export_type" class="control-label font-16">Export File </label>
								<select name="export_type" class="form-control">
									<!-- <option value="CSV">CSV</option> -->
									<option value="EXCEL">EXCEL</option>
									<option value="PDF">PDF</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<select name="report_date" id="report_date14" onchange="patientReportExportDateChange('report_date14',14)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range14" style="display:none">
										<input type="text" name="start_date"  id="report_start_date14"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date14"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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

 <!--Open Free Medicine report start-->
<div class="col-md-4" id="report_15" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/patient_open_free_medicine_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_15_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Free Medicine Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
							<div class="col-md-12 report-col mb-3">
								<?php
								 	$branchId=$this->session->userdata('login_branch');
									if($branchId==0 || $branchId==7){
										$this->CI->load->model('Branch_model');
										$branchArr = $this->CI->Branch_model->get_all_branch();
								?>
										<label for="branch_id" class="control-label font-16">Branch</label>
										<select name="branch_id"  id="branch_id_15"  class="form-control selBranch">
											<option value="">--Select Branch--</option>
											<?php
												for($i=0;$i<count($branchArr);$i++)
												{
											?>
													<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
											<?php
												}
											?>
										</select>
								<?php
									}else{
									echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
									}
								?>
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="patient_id" class="control-label font-16">Patient ID</label>
								<input type="text" class="form-control mb-3" name="patient_id" id="patient_id">
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="export_type" class="control-label font-16">Export File </label>
								<select name="export_type" class="form-control">
									<!-- <option value="CSV">CSV</option> -->
									<option value="EXCEL">EXCEL</option>
									<option value="PDF">PDF</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<select name="report_date" id="report_date15" onchange="patientReportExportDateChange('report_date15',15)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range15" style="display:none">
										<input type="text" name="start_date"  id="report_start_date15"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date15"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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



  <!--Open patient therapy report-->
<div class="col-md-4" id="report_16" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/retailsales_service_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_16_branch">
			<h4 class="mb-4 font-weight-bold text-center">Retails sales Service Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
							<div class="col-md-12 report-col mb-3">
								<?php
								 	$branchId=$this->session->userdata('login_branch');
									if($branchId==0 || $branchId==7){
										$this->CI->load->model('Branch_model');
										$branchArr = $this->CI->Branch_model->get_all_branch();
								?>
										<label for="branch_id" class="control-label font-16">Branch</label>
										<select name="branch_id"  id="branch_id_16"  class="form-control selBranch">
											<option value="">--Select Branch--</option>
											<?php
												for($i=0;$i<count($branchArr);$i++)
												{
											?>
													<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
											<?php
												}
											?>
										</select>
								<?php
									}else{
									echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
									}
								?>
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="patient_id" class="control-label font-16">Invoice Id</label>
								<input type="text" class="form-control mb-3" name="patient_id" id="patient_id">
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="export_type" class="control-label font-16">Export File </label>
								<select name="export_type" class="form-control">
									<!-- <option value="CSV">CSV</option> -->
									<option value="EXCEL">EXCEL</option>
									<option value="PDF">PDF</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<select name="report_date" id="report_date16" onchange="patientReportExportDateChange('report_date16',16)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range16" style="display:none">
										<input type="text" name="start_date"  id="report_start_date16"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date16"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!-- Patient sale summmaries -->
 <div class="col-md-4" id="report_17" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/retail_patient_wise_sale_summary_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_17_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Wise Sales Summaries Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
							<div class="col-md-12 report-col mb-3">
								<?php
								 	$branchId=$this->session->userdata('login_branch');
									if($branchId==0 || $branchId==7){
										$this->CI->load->model('Branch_model');
										$branchArr = $this->CI->Branch_model->get_all_branch();
								?>
										<label for="branch_id" class="control-label font-16">Branch</label>
										<select name="branch_id"  id="branch_id_17"  class="form-control selBranch">
											<option value="">--Select Branch--</option>
											<?php
												for($i=0;$i<count($branchArr);$i++)
												{
											?>
													<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
											<?php
												}
											?>
										</select>
								<?php
									}else{
									echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
									}
								?>
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="patient_id" class="control-label font-16">Invoice Id</label>
								<input type="text" class="form-control mb-3" name="patient_id" id="patient_id">
							</div>
							<div class="col-md-12 report-col mb-3">
								<label for="export_type" class="control-label font-16">Export File </label>
								<select name="export_type" class="form-control">
									<!-- <option value="CSV">CSV</option> -->
									<option value="EXCEL">EXCEL</option>
									<option value="PDF">PDF</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<select name="report_date" id="report_date17" onchange="patientReportExportDateChange('report_date17',17)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range17" style="display:none">
										<input type="text" name="start_date"  id="report_start_date17"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date17"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!-- Patient registeratin wise summmaries -->
<div class="col-md-4" id="report_18" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/patient_register_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_18_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Registers Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
							<div class="col-md-12 report-col mb-3">
								<?php
								 	$branchId=$this->session->userdata('login_branch');
									if($branchId==0 || $branchId==7){
										$this->CI->load->model('Branch_model');
										$branchArr = $this->CI->Branch_model->get_all_branch();
								?>
										<label for="branch_id" class="control-label font-16">Branch</label>
										<select name="branch_id"  id="branch_id_18"  class="form-control selBranch">
											<option value="">--Select Branch--</option>
											<?php
												for($i=0;$i<count($branchArr);$i++)
												{  if($branchArr[$i]['status'] == 'active'){
											?>
													<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
											<?php
												} }
											?>
										</select>
								<?php
									}else{
									echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
									}
								?>
							</div>
							<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">PATIENT TYPE</label>
								<select name="patient_type" id="patient_type" class="form-control">
									<option value="">---- Select Report ----</option>
									<option value="NORMAL">NORMAL</option>
									<option value="CGHS">CGHS</option>
									<option value="DGHS">DGHS</option>
									<option value="CAPF">CAPF</option>
									<option value="RGHS">RGHS</option>
									<option value="NDMC">NDMC</option>
									<option value="DDA">DDA</option>
									<option value="CBSE">CBSE</option>
									<option value="ECHS">ECHS</option>
									<option value="DJB">DJB</option>
									<option value="Punjab Govt Employees">Punjab Govt Employees</option>
									<option value="Himachal Govt Employees">Himachal Govt Employees</option>
									<option value="TPA">TPA</option>
								</select>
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
								<select name="report_date" id="report_date18" onchange="patientReportExportDateChange('report_date18',18)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range18" style="display:none">
										<input type="text" name="start_date"  id="report_start_date18"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date18"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
 <!--COD Sales order report start-->
<div class="col-md-4" id="report_19" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/cod_sales_order_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_19_branch">
			<h4 class="mb-4 font-weight-bold text-center">COD/Prepaid/Advance/Orders Sales</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();

							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_19"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="contact_no" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<!-- <option value="PDF">PDF</option> -->
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="report_date" id="report_date19" onchange="patientReportExportDateChange('report_date19',19)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range19" style="display:none">
									<input type="text" name="start_date"  id="report_start_date19"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date19"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
  <!--OLD-NEW Patient Register report start-->
<div class="col-md-4" id="report_20" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/old_new_register_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_20_branch">
			<h4 class="mb-4 font-weight-bold text-center">Old/New Patient Register report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();

							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_20"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
					 	<!-- <div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="contact_no" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no">
						</div>								 -->
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<!-- <option value="PDF">PDF</option> -->
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="report_date" id="report_date20" onchange="patientReportExportDateChange('report_date20',20)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range20" style="display:none">
									<input type="text" name="start_date"  id="report_start_date20"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date20"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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

 <!--patient Rgistration report report start-->
<div class="col-md-4" id="report_22" style="display: none;">
		<div class="card px-3" id="card-box">
			<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/patient_registration_report_queue/',array("class"=>"form-horizontal")); ?>
			   <input type="hidden" name="branch_id" id="report_22_branch">
				<h4 class="mb-4 font-weight-bold text-center">Patient Registration Report</h4>
					<div class="row mb-3">
						<div class="card-min-height">
							<div class="row ">
								<div class="col-md-12 report-col">
									<label for="patient_type" class="control-label font-16">Type</label>
										<select name="patient_type" class="form-control">
											<option value="alldata">--Select--</option>
											<option value="OPD">OPD</option>
											<option value="IPD">IPD</option>
											<option value="daycare">Day Care</option>
										</select>
								</div>
								<div class="col-md-12 report-col">
									<label for="export_type" class="control-label font-16">Export File</label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL">EXCEL</option>
										<!-- <option value="PDF">PDF</option> -->
									</select>
								</div>
								<div class="col-md-12 report-col mb-0">
									<label for="report_date" class="control-label font-16">Date</label>
										<select name="report_date" id="report_date22" onchange="patientReportExportDateChange('report_date22',22)" class="form-control w-100" required>
										<option value="today">Today</option>
										<option value="yesterday">Yesterday</option>
										<option value="date_range">Date Range</option>
										</select>
								</div>
								<div class="col-md-12 report-col report-right">
										<div id="report_date_range22" style="display:none">
										<input type="text" name="start_date"  id="report_start_date22"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date22"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
	<!--Patient Rgistration Report end-->
<!--patient Detail Rgistration report report start-->
<div class="col-md-4" id="detail_registration" style="display: none;">
		<div class="card px-3" id="card-box">
			<div class="card-body">
			<?php echo form_open_multipart('admin/masterReport/patient_detail_registration_report_queue/',array("class"=>"form-horizontal")); ?>
			<input type="hidden" name="branch_id" id="detail_registration_branch" value="<?php echo $this->session->userdata('login_branch'); ?>">
				<h4 class="mb-4 font-weight-bold text-center">Patient Detail Registration Report</h4>
					<div class="row mb-3">
						<div class="card-min-height">
							<div class="row ">
								<div class="col-md-12 report-col">
									<label for="patient_type" class="control-label font-16">Type</label>
										<select name="patient_type" class="form-control">
											<option value="alldata">--Select--</option>
											<option value="OPD">OPD</option>
											<option value="IPD">IPD</option>
											<option value="daycare">Day Care</option>
										</select>
								</div>
								<div class="col-md-12 report-col">
									<label for="export_type" class="control-label font-16">Export File</label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL">EXCEL</option>
										<!-- <option value="PDF">PDF</option> -->
									</select>
								</div>
								<div class="col-md-12 report-col mb-0">
									<label for="report_date" class="control-label font-16">Date</label>
										<select name="report_date" id="report_date80" onchange="patientReportExportDateChange('report_date80',80)" class="form-control w-100" required>
										<option value="today">Today</option>
										<option value="yesterday">Yesterday</option>
										<option value="date_range">Date Range</option>
										</select>
								</div>
								<div class="col-md-12 report-col report-right">
										<div id="report_date_range80" style="display:none">
										<input type="text" name="start_date"  id="report_start_date80"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date80"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
	<!--Patient Detail Rgistration Report end-->								
	
	<!--Patient Entry Report start-->
<div class="col-md-4" id="report_24" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/patient_entry_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_24_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Entry Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row">
						<div class="col-md-12 report-col mb-0">
							<label for="export_type" class="control-label font-16">Export File </label>
							 <select name="export_type" class="form-control">
							 	<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
								<option value="PDF">PDF</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
									<label for="report_date" class="control-label font-16">Date</label>
										<select name="report_date" id="report_date24" onchange="patientReportExportDateChange('report_date24',24)" class="form-control w-100" required>
										<option value="today">Today</option>
										<option value="yesterday">Yesterday</option>
										<option value="date_range">Date Range</option>
										</select>
								</div>
						<div class="col-md-12 report-col report-right">
								<div id="report_date_range24" style="display:none">
								<input type="text" name="start_date"  id="report_start_date24"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date24" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Patient Entry Report end-->
<!--PATIENT DIET REPORT start-->
<div class="col-md-4" id="report_23" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
    <div class="card-body"> <?php echo form_open_multipart('admin/masterReport/patient_diet_report_queue',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_23_branch">
      <h4 class="mb-4 font-weight-bold text-center">PATIENT DIET REPORT</h4>
      <div class="row mb-3">
        <div class="card-min-height">
          <div class="row ">
            <div class="col-md-12 report-col mb-3">
              <label for="export_type" class="control-label font-16">Export File </label>
              <select name="export_type" class="form-control">
                <!-- <option value="CSV">CSV</option> -->
                <option value="EXCEL">EXCEL</option>
                <!-- <option value="PDF">PDF</option> -->
              </select>
            </div>
            <div class="col-md-12 report-col mb-0">
              <label for="report_date" class="control-label font-16">Date</label>
              <select name="report_date" id="report_date23" onchange="patientReportExportDateChange('report_date23',23)" class="form-control w-100" required>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="date_range">Date Range</option>
              </select>
            </div>
            <div class="col-md-12 report-col report-right">
              <div id="report_date_range23" style="display:none">
                <input type="text" name="start_date" id="report_start_date23" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                <input type="text" name="end_date" id="report_end_date23" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
      </div>
    </div> <?php echo form_close(); ?>
  </div>
</div>
<!--PATIENT WISE SALE report end-->
<!--Patient SLA report start-->
<div class="col-md-4" id="report_25" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/patient_opd_sla_report_queue/',array("class"=>"form-horizontal")); ?>
		 <input type="hidden" name="branch_id" id="report_25_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Referral Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
						<div class="col-md-12 report-col mb-3">
							<label for="doctor" class="control-label font-16">Doctor Wise</label>
							<?php
							   $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
							?>
							<select name="doctor"  id="doctor"  class="form-control">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($doctorArr);$i++)
								{
								?>
								<option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date25" onchange="patientReportExportDateChange('report_date25',25)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range25" style="display:none">
								<input type="text" name="start_date"  id="report_start_date25"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date25"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Patient SLA report end-->
<!-- Patient Order Sale report start-->
<div class="col-md-4" id="report_26" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/patient_order_sale_report_queue/',array("class"=>"form-horizontal")); ?>
			<h4 class="mb-4 font-weight-bold text-center">Patient Order Sale Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					 	<div class="col-md-12 report-col mb-3">
							  <?php
							    $groupId=$this->session->userdata('group_id');
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_26"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
						<div class="col-md-12 report-col mb-3">
							<?php if($groupId==1){ ?>
							<label for="contact_number" class="control-label font-16">Contact Number</label>
							<select name="contact_number" class="form-control">
								<option value="no">No</option>
								<option value="yes">Yes</option>
							</select>
							<?php }else{ ?>
							<input type="hidden" name="contact_number" value"no">
							<?php } ?>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date26" onchange="patientReportExportDateChange('report_date26',26)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range26" style="display:none">
								<input type="text" name="start_date"  id="report_start_date26"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date26"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--Patient Order Sale report end-->

<!--PATIENT DIET REPORT start-->
<div class="col-md-4" id="report_27" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
    <div class="card-body"> <?php echo form_open_multipart('admin/masterReport/branch_consultancy_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_23_branch">
      <h4 class="mb-4 font-weight-bold text-center">BRANCH CONSULTANCY REPORT</h4>
      <div class="row mb-3">
        <div class="card-min-height">
          <div class="row ">
          	<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();

							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_27"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['branch_user']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
                        <div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date27" onchange="patientReportExportDateChange('report_date27',27)" class="form-control w-100" required>
									<option value="today">Today</option>
									<option value="yesterday">Yesterday</option>
									<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range27" style="display:none">
								<input type="text" name="start_date"  id="report_start_date27"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
								<input type="text" name="end_date"  id="report_end_date27"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
								</div>
					    		</div>
                           </div>
                       </div>
                </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
      </div>
    </div> <?php echo form_close(); ?>
  </div>
</div>
<!--PATIENT WISE SALE report end-->
<!--clinic summary start-->
<div class="col-md-4" id="report_28" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
    <div class="card-body"> <?php echo form_open_multipart('admin/report/patient_order_summary_export/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_23_branch">
      <h4 class="mb-4 font-weight-bold text-center">ORDER SUMMARY REPORT</h4>
      <div class="row mb-3">
        <div class="card-min-height">
          <div class="row ">
            <div class="col-md-12 report-col mb-3">
              <label for="export_type" class="control-label font-16">Export File </label>
              <select name="export_type" class="form-control">
                <!-- <option value="CSV">CSV</option> -->
                <option value="EXCEL">EXCEL</option>
                <!-- <option value="PDF">PDF</option> -->
              </select>
            </div>
            <div class="col-md-12 report-col mb-0">
              <label for="report_date" class="control-label font-16">Date</label>
              <select name="report_date" id="report_date28" onchange="patientReportExportDateChange('report_date28',28)" class="form-control w-100" required>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="date_range">Date Range</option>
              </select>
            </div>
            <div class="col-md-12 report-col report-right">
              <div id="report_date_range28" style="display:none">
                <input type="text" name="start_date" id="report_start_date28" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                <input type="text" name="end_date" id="report_end_date28" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
      </div>
    </div> <?php echo form_close(); ?>
  </div>
</div>


<!-- Patient Advance Amount Start Here -->
<div class="col-md-4" id="report_29" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/advanced_amount_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_12_branch">
			<h4 class="mb-4 font-weight-bold text-center">Advanced Amount Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_29"  class="form-control selBranch">
								<option value="">--Select Branch--</option>
								<?php
								 	for($i=0;$i<count($branchArr);$i++)
								 	{
										if($branchArr[$i]['status'] == "active"){
								?>
										<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 	} }
								?>
							  </select>
                            <?php
								}else{
										echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<!-- <div class="col-md-12 report-col mb-3">
							<label for="contact_no" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no">
						</div> -->
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
									<select name="report_date" id="report_date29" onchange="patientReportExportDateChange('report_date29',29)" class="form-control w-100" required>
										<option value="today">Today</option>
										<option value="yesterday">Yesterday</option>
										<option value="date_range">Date Range</option>
									</select>
							</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range29" style="display:none">
									<input type="text" name="start_date"  id="report_start_date29"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date29"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!-- Patient Advance Amount Ends Here -->
</div>


 <!-- IPD Shuddhi Sankalp report  -->
<div class="col-md-4" id="report_30" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/ipd_package_patient_wallet_report_queue/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
			<h4 class="mb-4 font-weight-bold text-center">IPD Shuddhi Sankalp Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_30"  class="form-control selBranch">
								<option value="0">All</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">Patient</label>
							<select class="form-control mb-3" name="patient_wallet_type" id="ipd_patient_wallet_type" >
								<option value="all">All</option>
								<option value="uhid">UHID</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3 d-none" id="ipd_patient_wallet_uhid">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="date_range" id="report_date30" onchange="patientReportExportDateChange('report_date30',30)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range30" style="display:none">
									<input type="text" name="start_date"  id="report_start_date30"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date30"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
 <div class="col-md-4" id="report_31" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/doctor_visit_report_queue/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
			<h4 class="mb-4 font-weight-bold text-center">Doctor Visit Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
                                if($branchId==0 || $branchId==7){
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();

							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id_31"  class="form-control doctorVisitBranch selBranch">
								<option value="0">All</option>
									<?php
								 for($i=0;$i<count($branchArr);$i++)
								 { if($branchArr[$i]['status'] == "active"){
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php
								 } }
								?>
							  </select>
                            <?php
								}else{
								echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>

							  </select>
                            
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="doctor" class="control-label font-16">Doctor Wise</label>
							<?php
							   $this->CI->load->model('Doctor_model');
							   $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
							?>
							<select name="doctor"  id="doctoyVisitdoctor"  class="form-control select_search">
								<option value="">--Select--</option>
								<?php
								for($i=0;$i<count($doctorArr);$i++)
								{
								?>
								<option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<!-- <option value="CSV">CSV</option> -->
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="report_date" id="report_date31" onchange="patientReportExportDateChange('report_date31',31)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range31" style="display:none">
									<input type="text" name="start_date"  id="report_start_date31"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date31"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!--End of Action//-->


<!--Clinic patient Detail report-->
<div class="col-md-4" id="report_33" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
    <div class="card-body"> <?php echo form_open_multipart('admin/masterReport/clinic_patient_detail_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_33_branch">
      <h4 class="mb-4 font-weight-bold text-center">PATIENT VISIT DETAIL REPORT</h4>
      <div class="row mb-3">
        <div class="card-min-height">
          <div class="row ">
          	<div class="col-md-12 report-col mb-3">
				  <?php
				    $groupId=$this->session->userdata('group_id');
				    $branchId=$this->session->userdata('login_branch');
                    if($branchId==0 || $this->session->userdata('id') == 10  ){
					 $this->CI->load->model('Branch_model');
					 $branchArr = $this->CI->Branch_model->get_all_branch();
				  ?>
				  <label for="branch_id" class="control-label font-16">Branch</label>
				  <select name="branch_id"  id="branch_id_33"  class="form-control selBranch">
					<option value="">--Select Branch--</option>
					<?php
					 for($i=0;$i<count($branchArr);$i++)
					 { if($branchArr[$i]['status'] == "active"){
					?>
					<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
					<?php
					 } }
					?>
				  </select>
                <?php
					}else{
					echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
					}
                ?>
			</div>
             <div class="col-md-12 report-col mb-3">
              <label for="oeder_type" class="control-label font-16">Order Type </label>
              <select name="order_type" class="form-control">
                <option value="">All</option> 
                <option value="medicine">Medicine Taken</option>
                <option value="service">Services</option>
              </select>
            </div>
            <div class="col-md-12 report-col mb-0">
              <label for="report_date" class="control-label font-16">Date</label>
              <select name="report_date" id="report_date33" onchange="patientReportExportDateChange('report_date33',33)" class="form-control w-100" required>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="date_range">Date Range</option>
              </select>
            </div>
            <div class="col-md-12 report-col report-right">
              <div id="report_date_range33" style="display:none">
                <input type="text" name="start_date" id="report_start_date33" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                <input type="text" name="end_date" id="report_end_date33" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
      </div>
    </div> <?php echo form_close(); ?>
  </div>
</div>
<!--Clinic patient Advanced Amount report-->
<div class="col-md-4" id="report_34" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
    <div class="card-body"> <?php echo form_open_multipart('admin/masterReport/patient_advance_amount_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_33_branch">
      <h4 class="mb-4 font-weight-bold text-center">PATIENT ADVANCE AMOUNT REPORT</h4>
      <div class="row mb-3">
        <div class="card-min-height">
          <div class="row ">
          	<div class="col-md-12 report-col mb-3">
				  <?php
				    $groupId=$this->session->userdata('group_id');
				    $branchId=$this->session->userdata('login_branch');
                    if($branchId==0 || $this->session->userdata('id') == 10  ){
					 $this->CI->load->model('Branch_model');
					 $branchArr = $this->CI->Branch_model->get_all_branch();
				  ?>
				  <label for="branch_id" class="control-label font-16">Branch</label>
				  <select name="branch_id"  id="branch_id_34"  class="form-control selBranch">
					<option value="">--Select Branch--</option>
					<?php
					 for($i=0;$i<count($branchArr);$i++)
					 { if($branchArr[$i]['status'] == "active"){
					?>
					<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
					<?php
					 } }
					?>
				  </select>
                <?php
					}else{
					echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
					}
                ?>
			</div>
             <div class="col-md-12 report-col mb-3">
              <label for="patient_uhid" class="control-label font-16">Patient UHID </label>
             <input type="text" name="patient_uhid" id="patient_uhid" value="" class="form-control mb-3">
            </div>
          </div>
         </div>
        </div>
       <div class="col-md-12">
        <button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
      </div>
    </div> <?php echo form_close(); ?>
  </div>
</div>
<!--All in one patient report-->
<div class="col-md-4" id="report_35" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
    <div class="card-body"> <?php echo form_open_multipart('admin/masterReport/all_in_one_patient_detail_report_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_35_branch">
      <h4 class="mb-4 font-weight-bold text-center">All in One Patient Report</h4>
      <div class="row mb-3">
        <div class="card-min-height">
          <div class="row ">
          	<div class="col-md-12 report-col mb-3">
				  <?php
				    $groupId=$this->session->userdata('group_id');
				    $branchId=$this->session->userdata('login_branch');
                    if($branchId==0 || $this->session->userdata('id') == 10  ){
					 $this->CI->load->model('Branch_model');
					 $branchArr = $this->CI->Branch_model->get_all_branch();
				  ?>
				  <label for="branch_id" class="control-label font-16">Branch</label>
				  <select name="branch_id"  id="branch_id_35"  class="form-control selBranch">
					<option value="">--Select Branch--</option>
					<?php
					 for($i=0;$i<count($branchArr);$i++)
					 { if($branchArr[$i]['status'] == "active"){
					?>
					<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
					<?php
					 } }
					?>
				  </select>
                <?php
					}else{
					echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
					}
                ?>
			</div>
			  <div class="col-md-12 report-col mb-3">
              <label for="patient_uhid" class="control-label font-16">Patient UHID </label>
             <input type="text" name="uhid" id="patient_uhid" value="" class="form-control mb-3"> 
            </div>
			 <div class="col-md-12 report-col mb-0">
              <label for="report_date" class="control-label font-16">Date</label>
              <select name="report_date" id="report_date35" onchange="patientReportExportDateChange('report_date35',35)" class="form-control w-100" required>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="date_range">Date Range</option>
              </select>
            </div>
            <div class="col-md-12 report-col report-right">
              <div id="report_date_range35" style="display:none">
                <input type="text" name="start_date" id="report_start_date35" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                <input type="text" name="end_date" id="report_end_date35" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
              </div>
            </div>
           
          </div>
         </div>
        </div>
       <div class="col-md-12">
        <button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
      </div>
    </div> <?php echo form_close(); ?>
  </div>
</div>

<!--Bed Status report start-->
<div class="col-md-4" id="report_36" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/bed_occupied_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_4_branch">
			<h4 class="mb-4 font-weight-bold text-center">Occupied Bed Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
				   		<div class="col-md-12 report-col mb-3">
        				  <?php
        				    $groupId=$this->session->userdata('group_id');
        				    $branchId=$this->session->userdata('login_branch');
                            if($branchId==0 || $this->session->userdata('id') == 10  ){
        					 $this->CI->load->model('Branch_model');
        					 $branchArr = $this->CI->Branch_model->get_all_branch();
        				  ?>
        				  <label for="branch_id" class="control-label font-16">Branch</label>
        				  <select name="branch_id"  id="branch_id_36"  class="form-control selBranch">
        					<option value="">--Select Branch--</option>
        					<?php
        					 for($i=0;$i<count($branchArr);$i++)
        					 { if($branchArr[$i]['status'] == "active"){
        					?>
        					<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
        					<?php
        					 } }
        					?>
        				  </select>
                        <?php
        					}else{
        					echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
        					}
                            ?>
            			</div>
				      <div class="col-md-12 report-col report-right">
                      <div id="report_date_range36">
                        <input type="text" name="start_date" id="report_start_date36" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date" required>
                        <input type="text" name="end_date" id="report_end_date36" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date" required>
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
<!--Bed Status report end-->

<!--Past Bed Status report start-->
<div class="col-md-4" id="report_37" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/past_bed_occupied_report_queue/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_4_branch">
			<h4 class="mb-4 font-weight-bold text-center">Occupied Past Bed Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
				   		<div class="col-md-12 report-col mb-3">
        				  <?php
        				    $groupId=$this->session->userdata('group_id');
        				    $branchId=$this->session->userdata('login_branch');
                            if($branchId==0 || $this->session->userdata('id') == 10  ){
        					 $this->CI->load->model('Branch_model');
        					 $branchArr = $this->CI->Branch_model->get_all_branch();
        				  ?>
        				  <label for="branch_id" class="control-label font-16">Branch</label>
        				  <select name="branch_id"  id="branch_id_37"  class="form-control selBranch">
        					<option value="">--Select Branch--</option>
        					<?php
        					 for($i=0;$i<count($branchArr);$i++)
        					 { if($branchArr[$i]['status'] == "active"){
        					?>
        					<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
        					<?php
        					 } }
        					?>
        				  </select>
                        <?php
        					}else{
        					echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
        					}
                            ?>
            			</div>
				      <div class="col-md-12 report-col report-right">
                      <div id="report_date_range37">
                        <input type="text" name="start_date" id="report_start_date37" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date" required>
                        <input type="text" name="end_date" id="report_end_date37" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date" required>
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
<!--Past Bed Status report end-->