<?php 
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
if($configArr['report']=='on'){
?>
<div class="row  mb-5">
    <div class="col-md-2"><h5 class="font-20">Report</h5></div>
    <div class="col-md-3">
           <select name="select_report" id="select_report" class="form-control">
            <option value="">---- Select Report ----</option>
            <option value="report_1">CCM Followup Report.</option>
            <option value="report_2">Pending CCM Followup Report</option>
            <option value="report_3">Branch Consultancy Report</option>
            <option value="report_4">Retail Sales Report</option>
            <option value="report_21">Shuddhi Sankalp Report</option>
            <option value="report_22">Patient Registration Report</option>
            <option value="report_26">Patient Order Sale Report</option>
            <option value="report_27">Patient Disease Report</option>
            <option value="report_28">Doctor Referral Report</option>
            <option value="IPD_Daycare_Complete_Therapy">IPD/Daycare Complete Therapy</option>
          </select>
    </div>
</div>
	<?php
        }else{
		 echo '<div class="col-md-9"><h5 class="font-20">Currently Report off from Admin</h5></div>';
         }
         ?>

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
</style>

<div class="row">
  <div class="col-md-4" id="report_1" style="display: none;">
    <div class="card px-3" id="card-box">
      <div class="card-body">
      <?php echo form_open_multipart('team/ccmfollowup/ccm_followup_export/',array("class"=>"form-horizontal")); ?>
        <input type="hidden" name="branch_id" id="report_1_branch">
        <h4 class="mb-4 font-weight-bold text-center">CCM Followup Report</h4>
        <div class="row mb-3">
            <div class="card-min-height">
                <div class="row ">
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
                        <select name="report_date" id="report_date1" onchange="patientReportExportDateChange('report_date1',1)" class="form-control w-100" required>
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="date_range">Date Range</option>
                        </select>
                    </div>
                    <div class="col-md-12 report-col report-right">
                        <div id="report_date_range1" style="display:none">
                            <input type="text" name="start_date"  id="report_start_date1"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                            <input type="text" name="end_date"  id="report_end_date1"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
                        </div>
                    </div>

                  <!-- <div class="col-md-12 report-col mb-0">
                    <label for="status" class="control-label font-16">Status</label>
                      <select name="report_status" id="report_status" class="form-control w-100">
                      <option value="">-- Select Status --</option>
                      <option value="closed">closed</option>
                      <option value="assigned">assigned</option>
                      <option value="open">open</option>
                      <option value="inprogress">inprogress</option>
                      </select>
                  </div> -->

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
  <div class="col-md-4" id="report_2" style="display: none;">
    <div class="card px-3" id="card-box">
      <div class="card-body">
      <?php echo form_open_multipart('team/ccmfollowup/pending_ccm_followup_export/',array("class"=>"form-horizontal")); ?>
         <input type="hidden" name="branch_id" id="report_1_branch">
        <h4 class="mb-4 font-weight-bold text-center">Pending CCM Followup Report</h4>
          <div class="row mb-3">
            <div class="card-min-height">
              <div class="row ">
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
  <div class="col-md-4" id="report_3" style="display: none;">
    <div class="card px-3 card-min-height" id="card-box">
      <div class="card-body"> <?php echo form_open_multipart('team/ccmfollowup/branch_consultancy_report_export/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_23_branch">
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
  							  <select name="branch_id"  id="branch_id"  class="form-control">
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
  									<select name="report_date" id="report_date3" onchange="patientReportExportDateChange('report_date3',3)" class="form-control w-100" required>
  									<option value="today">Today</option>
  									<option value="yesterday">Yesterday</option>
  									<option value="date_range">Date Range</option>
  									</select>
  							</div>
  							<div class="col-md-12 report-col report-right">
  								<div id="report_date_range3" style="display:none">
  								<input type="text" name="start_date"  id="report_start_date3"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
  								<input type="text" name="end_date"  id="report_end_date3"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
  <div class="col-md-4" id="report_4" style="display: none;">
    <div class="card px-3 card-min-height" id="card-box">
      <div class="card-body"> <?php echo form_open_multipart('team/ccmfollowup/retail_sales_report_export/',array("class"=>"form-horizontal","name"=>"report_download")); ?> <input type="hidden" name="branch_id" id="report_23_branch">
        <h4 class="mb-4 font-weight-bold text-center">RETAIL SALES REPORT</h4>
        <div class="row mb-3">
          <div class="card-min-height">
            <div class="row ">
            	<div class="col-md-12 report-col mb-3">
  							  <?php
  							     $branchId=$this->session->userdata('login_branch');
                                  if($branchId==0 || $branchId==7 || $branchId==27){
  								 $this->CI->load->model('Branch_model');
  								 $branchArr = $this->CI->Branch_model->get_all_branch();

  							  ?>
  							  <label for="branch_id" class="control-label font-16">Branch</label>
  							  <select name="branch_id"  id="branch_id"  class="form-control">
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
  									<select name="report_date" id="report_date4" onchange="patientReportExportDateChange('report_date4',4)" class="form-control w-100" required>
  									<option value="today">Today</option>
  									<option value="yesterday">Yesterday</option>
  									<option value="date_range">Date Range</option>
  									</select>
  							</div>
  							<div class="col-md-12 report-col report-right">
  								<div id="report_date_range4" style="display:none">
  								<input type="text" name="start_date"  id="report_start_date4"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
  								<input type="text" name="end_date"  id="report_end_date4"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
  
  <div class="col-md-4" id="report_21" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('walletReport/patient_wallet_report/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
			<h4 class="mb-4 font-weight-bold text-center">Shuddhi Sankalp Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
							  <?php
  							     $branchId=$this->session->userdata('login_branch');
                                  if($branchId==0 || $branchId==7 || $branchId==27){
  								 $this->CI->load->model('Branch_model');
  								 $branchArr = $this->CI->Branch_model->get_all_branch();

  							  ?>
  							  <label for="branch_id" class="control-label font-16">Branch</label>
  							  <select name="branch_id"  id="branch_id"  class="form-control">
  								<option value="0">All Branch</option>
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
							<label for="uhid" class="control-label font-16">Patient</label>
							<select class="form-control mb-3" name="patient_wallet_type" id="patient_wallet_type" >
								<option value="all">All</option>
								<option value="uhid">UHID</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3 d-none" id="patient_wallet_uhid">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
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
							<select name="report_date" id="report_date21" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
							<div class="col-md-12 report-col report-right">
								<div id="report_date_range21" style="display:none">
									<input type="text" name="start_date"  id="report_start_date21"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
									<input type="text" name="end_date"  id="report_end_date21"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
 <!-- Patient Order Sale report start-->
<div class="col-md-4" id="report_26" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('team/ccmfollowup/patient_order_sale_report_export/',array("class"=>"form-horizontal")); ?>
			<h4 class="mb-4 font-weight-bold text-center">Patient Order Sale Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					   <div class="col-md-12 report-col">
						 <label for="patient_type" class="control-label font-16">Type</label>
						  <select name="patient_type" class="form-control">
							<option value="all">--Select--</option>
							<option value="opd">OPD</option>
							<option value="ipd">IPD</option>
							<option value="day_care">Day Care</option>
						  </select>
						</div>
						<div class="col-md-12 report-col mb-3">
							  <?php
							    $groupId=$this->session->userdata('group_id');
							  	 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id"  class="form-control select_search">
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
 
    
 <div class="col-md-4" id="report_22" style="display: none;">
		<div class="card px-3" id="card-box">
			<div class="card-body">
			<?php echo form_open_multipart('team/ccmfollowup/patient_registration_export/',array("class"=>"form-horizontal")); ?>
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
                      <input type="text" name="end_date"  id="report_end_date22"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
<!-- Patient disease report start-->
 <div class="col-md-4" id="report_27" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('team/ccmfollowup/patient_disease_report_export/',array("class"=>"form-horizontal")); ?>
			<h4 class="mb-4 font-weight-bold text-center">Patient Disease Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
						<div class="col-md-12 report-col mb-3">
							  <?php
							    $groupId=$this->session->userdata('group_id');
							  	$this->CI->load->model('Branch_model');
								  $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id"  class="form-control select_search">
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
                		</div>

                    <div class="col-md-12 report-col">
					  	<label for="patient_disease" class="control-label font-16"> Disease Wise</label>
						  <select name="patient_disease" class="form-control">
							<option value="all">ALL</option>
							<option value="ckd">CKD</option>
							<option value="cancer">CANCER</option>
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
					<div class="col-md-12">
						<button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
					</div>
				</div>
			<?php echo form_close(); ?>
		</div>
    </div>
 </div>
<!--Patient disease report end--> 
<!--Dcotor referral report Start-->
<div class="col-md-4" id="report_28" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('team/ccmfollowup/show_champion_report_sheet/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_28_branch">
			<h4 class="mb-4 font-weight-bold text-center">Doctor Referral Report</h4>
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
								<label for="export_type" class="control-label font-16">Export File </label>
								<select name="export_type" class="form-control">
									<option value="EXCEL">EXCEL</option>
									<!-- <option value="PDF">PDF</option> -->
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
								<select name="report_date" id="report_date28" onchange="patientReportExportDateChange('report_date28',28)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range28" style="display:none">
										<input type="text" name="start_date"  id="report_start_date28"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date28"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
 <!--Dcotor referral report End-->  
  <script>
/* ==============================start Report 1===========================*/
$('#report_date1').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range1').show();

      } else {
         $('#report_date_range1').hide();
      }
    });
 $( "#report_start_date1" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date1").val('');
     var endDate=$("#report_end_date1").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date1" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date1").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date1').val('');
   }
  var dtrange=new Date(startDate);
   dtrange.setMonth(dtrange.getMonth() + 1);
   //dtrange.setDate(dtrange.getDate() + 15);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 1 month date range");
    $('#report_end_date1').val('');
   }
  }
});        
/* ==============================start Report 2===========================*/
$('#report_date2').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range2').show();

      } else {
         $('#report_date_range2').hide();
      }
    });
 $( "#report_start_date2" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date2").val('');
     var endDate=$("#report_end_date2").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date2" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date2").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date2').val('');
   }
  var dtrange=new Date(startDate);
   dtrange.setMonth(dtrange.getMonth() + 1);
   //dtrange.setDate(dtrange.getDate() + 15);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 1 month date range");
    $('#report_end_date2').val('');
   }
  }
});         
/* ==============================start Report 3===========================*/
$('#report_date3').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range3').show();

      } else {
         $('#report_date_range3').hide();
      }
    });
 $( "#report_start_date3" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date3").val('');
     var endDate=$("#report_end_date3").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date3" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date3").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date3').val('');
   }
  var dtrange=new Date(startDate);
   dtrange.setMonth(dtrange.getMonth() + 1);
   //dtrange.setDate(dtrange.getDate() + 15);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 1 month date range");
    $('#report_end_date3').val('');
   }
  }
});      
/* ==============================start Report 4===========================*/
$('#report_date4').change(function() {
      getDate = $(this).val();
      if(getDate == 'date_range') {
        $('#report_date_range4').show();

      } else {
         $('#report_date_range4').hide();
      }
    });
 $( "#report_start_date4" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date4").val('');
     var endDate=$("#report_end_date4").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date4" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date4").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date4').val('');
   }
  var dtrange=new Date(startDate);
   dtrange.setMonth(dtrange.getMonth() + 1);
   //dtrange.setDate(dtrange.getDate() + 15);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 1 month date range");
    $('#report_end_date4').val('');
   }
  }
});  
/* ==============================start Report 22===========================*/
 $('#report_date22').change(function() {
       getVal = $(this).val();
       if(getVal == "date_range") {
         $("#report_date_range22").show();
       } else {
        $("#report_date_range22").hide();
       }
  });
  $( "#report_start_date22" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date22").val('');
     var endDate=$("#report_end_date22").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date22" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date22").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date22').val('');
   }
  var dtrange=new Date(startDate);
   dtrange.setMonth(dtrange.getMonth() + 1);
   //dtrange.setDate(dtrange.getDate() + 15);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 1 month date range");
    $('#report_end_date22').val('');
   }
  }
});  
/* ========================= end report 22 ================================ */

/* ========================= start report 26 ================================ */
  $('#report_date26').change(function() {
       getVal = $(this).val();
       if(getVal == "date_range") {
         $("#report_date_range26").show();
       } else {
        $("#report_date_range26").hide();
       }
  });
  $( "#report_start_date26" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date26").val('');
     var endDate=$("#report_end_date26").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date26" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date26").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date26').val('');
   }
  var dtrange=new Date(startDate);
   dtrange.setMonth(dtrange.getMonth() + 1);
   //dtrange.setDate(dtrange.getDate() + 15);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 1 month date range");
    $('#report_end_date26').val('');
   }
  }
});
/* ========================= End report 26 ================================ */

/* ========================= start report 27 ================================ */


  $('#report_date27').change(function() {
 getVal = $(this).val();
 if(getVal == "date_range") {
   $("#report_date_range27").show();
 } else {
  $("#report_date_range27").hide();
 }
});

$( "#report_start_date27" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date27").val('');
     var endDate=$("#report_end_date27").val();

     if(new Date(startDate) >= new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date27" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
    var startDate=$("#report_start_date27").val();
    if(new Date(endDate) < new Date(startDate))
    {
        alert("End Date must be greater then start date");
        $('#report_end_date27').val('');
    }
     var start = new Date(startDate);
     var end = new Date(endDate);
     var maxEndDate = new Date(start);
     maxEndDate.setMonth(maxEndDate.getMonth() + 1);
     if(end > maxEndDate){
        alert("You can select a maximum 1 month date range");
        $('#report_end_date27').val('');
     }
  }
});
/* ========================= End report 27 ================================ */
  
  /* ========================= start report 21 ================================ */
$( "#datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date13").val('');
		  var endDate=$("#report_end_date13").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$("#report_end_date21").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date21").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date21').val('');
		}
	 var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $('#report_end_date21').val('');
		}
	 }
});

 /* ========================= start report 28 ================================ */
$('#report_date28').change(function() {
 getVal = $(this).val();
 if(getVal == "date_range") {
   $("#report_date_range28").show();
 } else {
  $("#report_date_range28").hide();
 }
});

$( "#report_start_date28" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date28").val('');
     var endDate=$("#report_end_date28").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
      
     }
 });

 $("#report_end_date28").datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date28").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date28').val('');
   }
  var dtrange=new Date(startDate);
  // dtrange.setMonth(dtrange.getMonth() + 2);
   dtrange.setDate(dtrange.getMonth() + 1);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum  1 month date range");
    $('#report_end_date28').val('');
   }
   
  }
});
/* ========================= End report 28 ================================ */  

let patientTypeSelector = document.getElementById('patient_wallet_type');

if( patientTypeSelector ){
    patientTypeSelector.addEventListener('change', function() {
    	let patientWalletUhid = document.getElementById('patient_wallet_uhid');
        if( this.value == 'uhid' ){
    		patientWalletUhid.classList.remove('d-none');
    	}else{
    		patientWalletUhid.classList.add('d-none');
    	}
    });    
}
 
    $('#report_date21').change(function() {
       getVal = $(this).val();
       if(getVal == "date_range") {
         $("#report_date_range21").show();
       } else {
        $("#report_date_range21").hide();
       }
  });
  
 
  
   

/* ========================= end report 12 ================================ */
    
  
    $('#select_report').change(function(){
       getValue = $(this).val();
        if(getValue == "report_1") {
            $('#report_1').show();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
        } else if (getValue == "report_2"){
            $('#report_1').hide();
            $('#report_2').show();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
        } else if (getValue == "report_3"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').show();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
        } else if (getValue == "report_4"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').show();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
        }else if (getValue == "report_21"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').show();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
        }else if (getValue == "report_22"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').show();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
          }else if (getValue == "report_26"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').show();
            $('#report_27').hide();
            $('#report_28').hide();
          }else if (getValue == "report_27"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').show();
            $('#report_28').hide();
          }else if (getValue == "report_28"){
            $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').show();
        } else{
             $('#report_1').hide();
            $('#report_2').hide();
            $('#report_3').hide();
            $('#report_4').hide();
            $('#report_21').hide();
            $('#report_22').hide();
            $('#report_26').hide();
            $('#report_27').hide();
            $('#report_28').hide();
        }
    });


    

    $( ".datepicker" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  });
  $(".to_datepicker" ).datepicker({
    dateFormat: "yy-mm-dd",
    changeYear: true,
    changeMonth: true,
    showOn: 'button',
    buttonText: 'Show Date',
    buttonImageOnly: true,
    buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
     {
      var startDate=$(".datepicker").val();
      if(new Date(endDate) <= new Date(startDate))
      {
         alert("End Date must be greater then start date");
       $(".to_datepicker").val('');
      }
     }
  });
  </script>
