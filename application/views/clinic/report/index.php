<!--Report selection option -->
<?php
  $branchId=$this->session->userdata('login_branch');
  $report=$this->session->userdata('report');
  $branch_id=$this->session->userdata('branch_id');
  $userGroupId = $this->session->userdata('group_id');
?>
<div class="row  mb-5">
<div class="col-md-2"><h5 class="font-20">Report</h5></div>
<?php if($branchId==0 && $userGroupId != TPAGROUPID){ ?>
<div class="col-md-3">
   <?php
	$this->CI->load->model('Branch_model');
	$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
	?>
	 <select name="branch_id"  id="report_branch_id"  class="form-control">
		<option value="">--Select Branch--</option>
		<?php
		 for($i=0;$i<count($dataArrBracnh);$i++)
		 {
		?>
		<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($dataArrBracnh[$i]['id']==$branch_id) echo "selected";?>><?=$dataArrBracnh[$i]['name']?></option>
		<?php }	?>
	 </select>
</div>
<?php } ?>
<div class="col-md-3">
    <select name="select_report" id="select_report" class="form-control selecttool">
	  <option value="">---- Select Report ----</option>
	   <?php if($userGroupId != TPAGROUPID){?>
	  <option value="report_1" <?php if($report=='report_1') echo "selected";?>>Invoice Wise Report</option>
	  <option value="report_2" <?php if($report=='report_2') echo "selected";?>>Patient Wise Sale Report </option>
	  <option value="report_18" <?php if($report=='report_18') echo "selected";?>>Patient Register Report</option>
	  <option value="report_11" <?php if($report=='report_11') echo "selected";?>>Retail Sales Order Report</option>
	  <option value="report_12" <?php if($report=='report_12') echo "selected";?>>Retail Sales Report</option>
      <option value="report_19" <?php if($report=='report_19') echo "selected";?>>Patient Wise Product Report</option>
	  <option value="report_20" <?php if($report=='report_20') echo "selected";?>>Patient Wise Service Report</option>
	  <option value="report_21" <?php if($report=='report_21') echo "selected";?>>Patient Service Report</option>
	  <option value="report_24" <?php if($report=='report_24') echo "selected";?>>Panel Patient Service Retail Sale Report</option>
	  <option value="report_22" <?php if($report=='report_22') echo "selected";?>>Shuddhi Sankalp Report</option>
	  <option value="report_23" <?php if($report=='report_23') echo "selected";?>>IPD/Day Care Patient Therapy Completed Report</option>
	  <option value="report_25" <?php if($report=='report_25') echo "selected";?>>OPD Patient Report</option>
	  <option value="report_26" <?php if($report=='report_26') echo "selected";?>>Champions data Report list</option>
	  <option value="report_29" <?php if($report=='report_29') echo "selected";?>>Advanced Amount Report</option>
	  <option value="report_30" <?php if($report=='report_30') echo "selected";?>>Panel Patient Payment Recieved Report</option>
	  <?php 
	  		$accessReport = [0, 1, 17, 5, 7, 24, 14];
			if( in_array(_allSession('group_id'), $accessReport) ){
				$selected = ($report=='Jeena_Sikho_Wallet')?'selected':'';
				$selectedLedger = ($report=='Jeena_Sikho_Ledger_Wallet')?'selected':'';
				echo "<option value='Jeena_Sikho_Wallet' {$selected} >Jeena Sikho Wallet</option>";
				echo "<option value='Jeena_Sikho_Ledger_Wallet' {$selectedLedger} >Jeena Sikho Ledger Wallet</option>";
			}
	    ?>
		 <?php } ?>
		 	<?php if($userGroupId == TPAGROUPID){?>
			<option value="report_41" <?php if($report=='report_41') echo "selected";?>>Invoice-Based Report</option>
	  		<option value="report_42" <?php if($report=='report_42') echo "selected";?>>Product-wise Invoice Report</option>
	  		<option value="report_43" <?php if($report=='report_43') echo "selected";?>>OPD-Patient Report</option>
		<?php } ?>
	</select>
</div>
</div>



<!--Action-->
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
<!--INVOICE WISE REPORT start-->
		<div class="col-md-4" id="report_1" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/invoice_wise_report/',array("class"=>"form-horizontal")); ?>
				  <input type="hidden" name="branch_id" id="report_1_branch">
					<h4 class="mb-4 font-weight-bold text-center">INVOICE WISE REPORT</h4>
						<div class="row mb-3">
							<div class="card-min-height">
								<div class="row ">
								     <?php
									    $branchId=$this->session->userdata('login_branch');
	                                    echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								     ?>
								   <div class="col-md-12 report-col mb-3">
								   <?php if($this->session->userdata('group_id')==14){ ?>
								 	<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
								   }
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>

									<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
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
								<option value="TPA">TPA</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3">
							<label for="contact_no" class="control-label font-16">Contact Number</label>
							<input type="text" class="form-control mb-3" name="contact_no" id="contact_no">
						</div>
						<div class="col-md-12 report-col mb-3">
						<label for="payment_type" class="control-label font-16">Choose Report Type</label>
							<select name="payment_type" id="payment_type" class="form-control">
								<option value="">---- Select Report ----</option>
								<option value="service">service</option>
								<option value="product">product</option>
								<option value="consultation">consultation</option>
							</select>
						</div>
						<div class="col-md-12 report-col">
										<label for="export_type" class="control-label font-16">Export File </label>
											<select name="export_type" class="form-control">
												<!-- <option value="CSV">CSV</option> -->
												<option value="EXCEL">EXCEL</option>
												<option value="PDF">PDF</option>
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
								</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
	     </div>
<!--INVOICE WISE REPORT start-->

<!--PATIENT WISE SALE report start-->
<div class="col-md-4" id="report_2" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/patient_wise_sale_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
				  <input type="hidden" name="branch_id" id="report_2_branch">
					<h4 class="mb-4 font-weight-bold text-center">PATIENT WISE SALE</h4>
						<div class="row mb-3">
						  <div class="card-min-height">
							<div class="row ">
							<div class="col-md-12 report-col mb-3">
							 <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						      ?>    
							<?php if($this->session->userdata('group_id')==14){ ?>
							<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
							}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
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
										<option value="TPA">TPA</option>
									</select>
								</div>
							 	<div class="col-md-12 report-col mb-3">
									<label for="uhid" class="control-label font-16">UHID</label>
									<input type="text" class="form-control mb-3" name="uhid" id="uhid">
								</div>
								<!-- <div class="col-md-12 report-col mb-3">
									<label for="contact_no" class="control-label font-16">Contact Number</label>
									<input type="text" class="form-control mb-3" name="contact_number" id="contact_number">
								</div>								 -->
								<div class="col-md-12 report-col mb-3">
									<label for="export_type" class="control-label font-16">Export File </label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL">EXCEL</option>
										<option value="PDF">PDF</option>
									</select>
								</div>
								<div class="col-md-12 report-col mb-0">
										<label for="report_date" class="control-label">Date Range</label>
										<input type="text" name="start_date"  id="report_start_date2"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">

									</div>
									<div class="col-md-12 report-col mb-3 d-flex  justify-content-end">
										<input style="width:63%;!important" type="text" name="end_date"  id="report_end_date2"  value="" class="form-control-static to_datepicker  p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
							</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
	     </div>
<!--PATIENT WISE SALE report end-->
<!-- Patient registeratin wise summmaries -->
<div class="col-md-4" id="report_18" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('clinic/report/patient_register_summary/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_18_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Registers Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
					  <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>   
					<?php if($this->session->userdata('group_id')==14){ ?>
					<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
					}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										  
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
							<div class="col-md-12 report-col mb-3">
							<label for="payment_type" class="control-label font-16">Choose Report Type</label>
								<select name="payment_type" id="payment_type" class="form-control">
									<option value="">---- Select Report ----</option>
									<option value="service">service</option>
									<option value="product">product</option>
									<option value="consultation">consultation</option>
								</select>
							</div>
							<div class="col-md-12 report-col mb-3">
							<label for="discharge_status" class="control-label font-16">Status</label>
								<select name="discharge_status" id="discharge_status" class="form-control">
									<option value="">---- Select Report ----</option>
									<option value="continue">Continue</option>
									<option value="discharge">Discharge</option>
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
								<select name="report_date" id="report_date18" onchange="patientReportExportDateChange('report_date18',18)" class="form-control w-100" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
								</select>
							</div>
								<div class="col-md-12 report-col report-right">
									<div id="report_date_range18" style="display:none">
										<input type="text" name="start_date"  id="report_start_date18"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date18"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
 <!--Retail Sales order report start-->

<div class="col-md-4" id="report_11" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('clinic/report/retail_sales_order_report_export/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_11_branch">
			<h4 class="mb-4 font-weight-bold text-center">Retail Sales Order Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
					     <?php
							 $branchId=$this->session->userdata('login_branch');
	                           echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
					<?php if (in_array($this->session->userdata('group_id'), [14, 25])) { ?>
					<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
					                }
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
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
								<option value="TPA">TPA</option>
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
		<?php echo form_open_multipart('clinic/report/retail_sales_report_export/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_12_branch">
			<h4 class="mb-4 font-weight-bold text-center">Retail Sales Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
					     <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
					<?php if (in_array($this->session->userdata('group_id'), [14, 25])) { ?>
					<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
					}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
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
								<option value="TPA">TPA</option>
							</select>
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
						<label for="payment_type" class="control-label font-16">Choose Report Type</label>
							<select name="payment_type" id="payment_type" class="form-control">
								<option value="">---- Select Report ----</option>
								<option value="service">service</option>
								<option value="product">product</option>
								<option value="consultation">consultation</option>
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
<!--PATIENT WISE PRODUCT report start-->
<div class="col-md-4" id="report_19" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/patient_wise_product_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
				  <input type="hidden" name="branch_id" id="report_19_branch">
					<h4 class="mb-4 font-weight-bold text-center">PATIENT WISE PRODUCT</h4>
						<div class="row mb-3">
						  <div class="card-min-height">
							<div class="row ">
							<div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						      ?>   
							<?php if($this->session->userdata('group_id')==14){ ?>
							<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
							}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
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
										<label for="report_date" class="control-label">Date Range</label>
										<input type="text" name="start_date"  id="report_start_date19"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">

									</div>
									<div class="col-md-12 report-col mb-3 d-flex  justify-content-end">
										<input style="width:63%;!important" type="text" name="end_date"  id="report_end_date19"  value="" class="form-control-static to_datepicker  p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
							</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>

        <!--PATIENT WISE PRODUCT report end-->
<!--PATIENT WISE SERVICE report start-->
<div class="col-md-4" id="report_20" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/patient_wise_service_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
				  <input type="hidden" name="branch_id" id="report_20_branch">
					<h4 class="mb-4 font-weight-bold text-center">PATIENT WISE SERVICE</h4>
						<div class="row mb-3">
						  <div class="card-min-height">
							<div class="row ">
							<div class="col-md-12 report-col mb-3">
							     <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
							<?php if($this->session->userdata('group_id')==14){ ?>
							<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
							}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>
							 	<div class="col-md-12 report-col mb-3">
									<label for="uhid" class="control-label font-16">UHID</label>
									<input type="text" class="form-control mb-3" name="uhid" id="uhid">
								</div>
								<!-- <div class="col-md-12 report-col mb-3">
									<label for="contact_no" class="control-label font-16">Contact Number</label>
									<input type="text" class="form-control mb-3" name="contact_number" id="contact_number">
								</div>								 -->
								<div class="col-md-12 report-col mb-3">
									<label for="export_type" class="control-label font-16">Export File </label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL">EXCEL</option>
									</select>
								</div>
								<div class="col-md-12 report-col mb-0">
										<label for="report_date" class="control-label">Date Range</label>
										<input type="text" name="start_date"  id="report_start_date20"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">

									</div>
									<div class="col-md-12 report-col mb-3 d-flex  justify-content-end">
										<input style="width:63%;!important" type="text" name="end_date"  id="report_end_date20"  value="" class="form-control-static to_datepicker  p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
							</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
<!--PATIENT SERVICE report start-->
<div class="col-md-4" id="report_21" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/patient_service_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
				  <input type="hidden" name="branch_id" id="report_21_branch">
					<h4 class="mb-4 font-weight-bold text-center">PATIENT SERVICE REPORT</h4>
						<div class="row mb-3">
						  <div class="card-min-height">
							<div class="row ">
							<div class="col-md-12 report-col mb-3">
							     <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
							<?php if($this->session->userdata('group_id')==14){ ?>
							<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
							}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>
								
									<div class="col-md-12 report-col mb-3">
									  <?php
									  	 $this->CI->load->model('Therapy_model');
										 $serviceArr = $this->CI->Therapy_model->get_all_therapy();
									  ?>
									  <label for="therapy_id" class="control-label font-16"> Service *</label>
									  <select name="therapy_id"  id="therapy_id"  class="form-control" required>
										<option value="">--Select Service--</option>
										<?php
										 for($i=0;$i<count($serviceArr);$i++)
										 {
										?>
										<option value="<?=$serviceArr[$i]['id']?>"><?=$serviceArr[$i]['medicine_name']?></option>
										<?php
										 }
										?>
									  </select>
                        		</div>
								
							 	<!-- <div class="col-md-12 report-col mb-3">
							 		<label for="export_type" class="control-label font-16">SERVICE</label>
									<select name="export_type" class="form-control">
										<option value="EXCEL">EXCEL</option>
									</select>
								</div> -->							
								<div class="col-md-12 report-col mb-3">
									<label for="export_type" class="control-label font-16">Export File </label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
										<option value="EXCEL">EXCEL</option>
									</select>
								</div>
								<div class="col-md-12 report-col mb-0">
										<label for="report_date" class="control-label">Date Range</label>
										<input type="text" name="start_date"  id="report_start_date21"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">

									</div>
									<div class="col-md-12 report-col mb-3 d-flex  justify-content-end">
										<input style="width:63%;!important" type="text" name="end_date"  id="report_end_date21"  value="" class="form-control-static to_datepicker  p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
							</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>		    


			<!-- patient report  -->
			<div class="col-md-4" id="report_22" style="display: none;">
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
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
								<?php if($this->session->userdata('group_id')==14){ ?>
								<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
								    }  
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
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
										<select name="report_date" id="report_date21" onchange="patientReportExportDateChange('report_date22',22)" class="form-control w-100" required>
											<option value="today">Today</option>
											<option value="yesterday">Yesterday</option>
											<option value="date_range">Date Range</option>
										</select>
									</div>
									<div class="col-md-12 report-col report-right">
									<div id="report_date_range22">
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
			
						<!-- patient report  -->
			<div class="col-md-4" id="report_23" style="display: none;">
				<div class="card px-3 card-min-height" id="card-box">
					<div class="card-body">
					<?php echo form_open_multipart('clinic/report/ipd_panel_patient_therapy_report/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
						<h5 class="mb-4 font-weight-bold text-center">IPD/Day Care Patient Therapy Completed Report</h5>
							<div class="row mb-3">
							<div class="card-min-height">
								<div class="row ">
								<div class="col-md-12 report-col mb-3">
								     <?php
							       $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						          ?>
								<?php if($this->session->userdata('group_id')==14){ ?>
								<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
								    }  
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>
									<div class="col-md-12 report-col mb-3">
										<label for="uhid" class="control-label font-16">Patient</label>
										<select class="form-control mb-3" name="patient_sel_type" id="patient_sel_type" >
											<option value="all">All</option>
											<option value="uhid">UHID</option>
										</select>
									</div>
									<div class="col-md-12 report-col mb-3" id="patient_uhid" style="display:none;">
										<label for="uhid" class="control-label font-16">UHID</label>
										<input type="text" class="form-control mb-3" name="uhid" id="uhid">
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
										<input type="text" name="start_date"  id="report_start_date23"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date23"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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
			
			<!--PATIENT SERVICE report start-->
<div class="col-md-4" id="report_24" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/panel_patient_service_retail_sale_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
				  <input type="hidden" name="branch_id" id="report_24_branch">
					<h4 class="mb-4 font-weight-bold text-center">PATIENT SERVICE RETAIL SALE REPORT</h4>
						<div class="row mb-3">
						  <div class="card-min-height">
							<div class="row ">
							<div class="col-md-12 report-col mb-3">
							     <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
							<?php if($this->session->userdata('group_id')==14){ ?>
							<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

									<?php 
							}
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>
								  <div class="col-md-12 report-col mb-0">
										<label for="patient_id" class="control-label">Patient uhid</label>
										<input type="text" name="patient_id"  id="patient_id"  value="" class="form-control mb-3" autocomplete="off">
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
										<input type="text" name="end_date"  id="report_end_date24"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
								</div>
							</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
		    
 <!--OPD patient list report start-->

<div class="col-md-4" id="report_25" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('clinic/report/opd_patient_report_export/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_25_branch">
			<h4 class="mb-4 font-weight-bold text-center">OPD Patient Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
					     <?php
							 $branchId=$this->session->userdata('login_branch');
	                               echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						  ?>
					     <?php if($this->session->userdata('group_id')==14){ ?>
					       <label for="branch" class="control-label font-16">Select Branch</label>
							<?php
								$this->CI->load->model('Branch_model');
								$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
								?>
								<select name="branch_id"  id="search_branch_id"  class="form-control"> 
								<option value="">--Select Branch--</option> 
								<?php 
									$allBranch = [];
									for($i=0;$i<count($dataArrBracnh);$i++) 
									{ ?> 
									<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
								<?php }?> 
								</select>

								<?php 
				                }
								for($i=0;$i<count($dataArrBracnh);$i++) 
									{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
								<?php }?> 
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
<!--OPD patient list report end-->		    
	<!-- Chanpion patient entry data  report  -->
<div class="col-md-4" id="report_26" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('clinic/report/get_champion_data_report/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
			<h4 class="mb-4 font-weight-bold text-center">Champions Data Report</h4>
				<div class="row mb-3">
				<div class="card-min-height">
					<div class="row ">
					<div class="col-md-12 report-col mb-3">
					     <?php
				       $branchId=$this->session->userdata('login_branch');
                       echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
			          ?>
					<?php if($this->session->userdata('group_id')==14){ ?>
					<label for="branch" class="control-label font-16">Select Branch</label>
					<?php
						$this->CI->load->model('Branch_model');
						$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
						?>
						<select name="branch_id"  id="search_branch_id"  class="form-control"> 
						<option value="">--Select Branch--</option> 
						<?php 
							$allBranch = [];
							for($i=0;$i<count($dataArrBracnh);$i++) 
							{ ?> 
							<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
						<?php }?> 
						</select>

						<?php 
					    }  
							for($i=0;$i<count($dataArrBracnh);$i++) 
							{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
						<?php }?> 
							 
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
</div>

<div class="col-md-4" id="report_29" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('clinic/report/advanced_amount_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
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
							  <select name="branch_id"  id="branch_id"  class="form-control">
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

<!--panel patient payment recieved report start-->
<div class="col-md-4" id="report_30" style="display: none;">
  <div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('clinic/report/panel_patient_payment_recieved_report/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		 	<h4 class="mb-4 font-weight-bold text-center">Panel Patient Payment Recieved Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					       <div class="col-md-12 report-col mb-3">
						   <?php if($this->session->userdata('group_id')==14){ ?>
						 	<label for="branch" class="control-label font-16">Select Branch</label>
						    <?php
							$this->CI->load->model('Branch_model');
							$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
							?>
							<select name="branch_id"  id="search_branch_id"  class="form-control"> 
							<option value="">--Select Branch--</option> 
							<?php 
								for($i=0;$i<count($dataArrBracnh);$i++) { ?> 
								<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
							    <?php } ?> 
							</select>
							<?php }else{
						       	echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
						     } ?>
							</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						 <div class="col-md-12 report-col mb-3">
							<label for="patient_id" class="control-label font-16">Patient ID</label>
							<input type="text" class="form-control mb-3" name="patient_id" id="patient_id">
						</div> 
						<div class="col-md-12 report-col mb-0">
								<label for="report_date" class="control-label font-16">Discharge Date</label>
									<select name="report_date" id="report_date30" onchange="patientReportExportDateChange('report_date30',30)" class="form-control w-100" required>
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
<?php 
	include(APPPATH.'/views/wallet/report/JeenaSikhoLedger.php');
	include(APPPATH.'/views/wallet/report/jeenaSikhoWallet.php');
?>
<!--INVOICE WISE REPORT start-->
		<div class="col-md-4" id="report_41" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/invoice_based_report/',array("class"=>"form-horizontal")); ?>
				  <input type="hidden" name="branch_id" id="report_41_branch">
					<h4 class="mb-4 font-weight-bold text-center">Invoice-Based Report</h4>
						<div class="row mb-3">
							<div class="card-min-height">
								<div class="row ">
								     <?php
									    $branchId=intval($this->session->userdata('login_branch'));
	                                    echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								     ?>
								   <div class="col-md-12 report-col mb-3">
								   <?php if($this->session->userdata('group_id')==TPAGROUPID  && $branchId == 0){ ?>
								 	<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_all_branch();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

								<?php 
								   }
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>

									<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col">
										<label for="export_type" class="control-label font-16">Export File </label>
											<select name="export_type" class="form-control">
												<!-- <option value="CSV">CSV</option> -->
												<option value="EXCEL">EXCEL</option>
												<!-- <option value="PDF">PDF</option> -->
											</select>
									</div>
									<div class="col-md-12 report-col mb-0">
										<label for="report_date" class="control-label font-16">Date</label>
											<select name="report_date" id="report_date41" onchange="patientReportExportDateChange('report_date41',41)" class="form-control w-100" required>
											<option value="today">Today</option>
											<option value="yesterday">Yesterday</option>
											<option value="date_range">Date Range</option>
											</select>
									</div>
									<div class="col-md-12 report-col report-right">
									<div id="report_date_range41" style="display:none">
										<input type="text" name="start_date"  id="report_start_date41"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date41"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
	     </div>
<!--INVOICE BASED REPORT start-->
<!--PRODUCT WISE INVOICE REPORT start-->
		<div class="col-md-4" id="report_42" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/product_wise_invoice_report/',array("class"=>"form-horizontal")); ?>
				  <input type="hidden" name="branch_id" id="report_42_branch">
					<h4 class="mb-4 font-weight-bold text-center">Product Wise Invoice Report</h4>
						<div class="row mb-3">
							<div class="card-min-height">
								<div class="row ">
								     <?php
									    $branchId=intval($this->session->userdata('login_branch'));
	                                    echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								     ?>
								   <div class="col-md-12 report-col mb-3">
								   <?php if($this->session->userdata('group_id')==TPAGROUPID && $branchId == 0){ ?>
								 	<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_all_branch();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

								<?php 
								   }
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>

									<div class="col-md-12 report-col mb-3">
										<label for="uhid" class="control-label font-16">UHID</label>
										<input type="text" class="form-control mb-3" name="uhid" id="uhid">
									</div>
									<div class="col-md-12 report-col">
										<label for="export_type" class="control-label font-16">Export File </label>
											<select name="export_type" class="form-control">
												<!-- <option value="CSV">CSV</option> -->
												<option value="EXCEL">EXCEL</option>
												<!-- <option value="PDF">PDF</option> -->
											</select>
									</div>
									<div class="col-md-12 report-col mb-0">
										<label for="report_date" class="control-label font-16">Date</label>
											<select name="report_date" id="report_date42" onchange="patientReportExportDateChange('report_date42',42)" class="form-control w-100" required>
											<option value="today">Today</option>
											<option value="yesterday">Yesterday</option>
											<option value="date_range">Date Range</option>
											</select>
									</div>
									<div class="col-md-12 report-col report-right">
									<div id="report_date_range42" style="display:none">
										<input type="text" name="start_date"  id="report_start_date42"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date42"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
	     </div>
<!--PRODUCT WISE INVOICE REPORT start-->
<!--OPD PATIENT REPORT start-->
		<div class="col-md-4" id="report_43" style="display: none;">
			<div class="card px-3 card-min-height" id="card-box">
				<div class="card-body">
				<?php echo form_open_multipart('clinic/report/opd_patient_tpa_report/',array("class"=>"form-horizontal")); ?>
				  <input type="hidden" name="branch_id" id="report_43_branch">
					<h4 class="mb-4 font-weight-bold text-center">OPD Patient Report</h4>
						<div class="row mb-3">
							<div class="card-min-height">
								<div class="row ">
								     <?php
									    $branchId=intval($this->session->userdata('login_branch'));
	                                    echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								     ?>
								   <div class="col-md-12 report-col mb-3">
								   <?php if($this->session->userdata('group_id')==TPAGROUPID  && $branchId == 0){ ?>
								 	<label for="branch" class="control-label font-16">Select Branch</label>
								<?php
									$this->CI->load->model('Branch_model');
									$dataArrBracnh = $this->CI->Branch_model->get_all_branch();
									?>
									<select name="branch_id"  id="search_branch_id"  class="form-control"> 
									<option value="">--Select Branch--</option> 
									<?php 
										$allBranch = [];
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ ?> 
										<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']) ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php }?> 
									</select>

								<?php 
								   }
										for($i=0;$i<count($dataArrBracnh);$i++) 
										{ echo "<input name='allbranch[]' type='hidden' value='{$dataArrBracnh[$i]['id']}'>"; ?> 
									<?php }?> 
										 
										</div>

									<div class="col-md-12 report-col mb-3">
										<label for="uhid" class="control-label font-16">UHID</label>
										<input type="text" class="form-control mb-3" name="uhid" id="uhid">
									</div>
									<div class="col-md-12 report-col">
										<label for="export_type" class="control-label font-16">Export File </label>
											<select name="export_type" class="form-control">
												<!-- <option value="CSV">CSV</option> -->
												<option value="EXCEL">EXCEL</option>
												<!-- <option value="PDF">PDF</option> -->
											</select>
									</div>
									<div class="col-md-12 report-col mb-0">
										<label for="report_date" class="control-label font-16">Date</label>
											<select name="report_date" id="report_date43" onchange="patientReportExportDateChange('report_date43',43)" class="form-control w-100" required>
											<option value="today">Today</option>
											<option value="yesterday">Yesterday</option>
											<option value="date_range">Date Range</option>
											</select>
									</div>
									<div class="col-md-12 report-col report-right">
									<div id="report_date_range43" style="display:none">
										<input type="text" name="start_date"  id="report_start_date43"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
										<input type="text" name="end_date"  id="report_end_date43"  value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
									</div>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn btn-success mx-auto text-center d-block">Download</button>
							</div>
						</div>
					<?php echo form_close(); ?>
				</div>
		    </div>
	     </div>
<!--OPD PATIENT REPORT start-->
<!--panel patient payment recieved report end-->
<!--End of Action//-->
 <script>

// $( ".datepicker" ).datepicker({
// 		dateFormat: "yy-mm-dd",
// 		changeYear: true,
// 		changeMonth: true,
// 		showOn: 'button',
// 		buttonText: 'Show Date',
// 		buttonImageOnly: true,
// 		buttonImage: '<?php //echo base_url(); ?>public/datepicker/images/calendar.gif',
// 	});

// 	$(".to_datepicker" ).datepicker({
// 		dateFormat: "yy-mm-dd",
// 		changeYear: true,
// 		changeMonth: true,
// 		showOn: 'button',
// 		buttonText: 'Show Date',
// 		buttonImageOnly: true,
// 		buttonImage: '<?php //echo base_url(); ?>public/datepicker/images/calendar.gif',
// 	    onSelect: function(endDate, inst)
// 		 {
// 		  var startDate=$(".datepicker").val();
// 		  if(new Date(endDate) <= new Date(startDate))
// 			{
// 		     alert("End Date must be greater then start date");
// 			 $(".to_datepicker").val('');
// 			}
// 		 }
// 	});

	$('.selecttool').select2();

	$(document).on('change', '#select_report', function(){
		$('.col-md-4').hide()
		let selectedValue = $(this).val()
		$(`#${selectedValue}`).show();
	});

	$(document).on('change', '.selectPatient', function(){
		$('.patientUhid').addClass('d-none');
		if( $(this).children('option:selected').val() == 'uhid' ){
			$(this).parent().siblings('.patientUhid').removeClass('d-none');
		}
	});

	$(document).on('change', 'select[name=date_range]', function(){
		let selectedVal = $(this).children('option:selected').val()
		$('.dateRangeContainer').addClass('d-none');
		let dateRangeContainer = $(this).parent().siblings('.dateRangeContainer');
		if( selectedVal == 'date_range'){
			dateRangeContainer.removeClass('d-none');
			dateRangeContainer.find('input').prop('required', true);
		}else{
			dateRangeContainer.find('input').prop('required', false);
		}
	});
    
    $( "#report_start_date29" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date29").val('');
		  var endDate=$("#report_end_date29").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date29').val('');
			}
	    }
	});

	$( "#report_end_date29").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date29").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date29').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date29').val('');
		}
	 }
});
$( "#report_start_date299" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date299").val('');
		  var endDate=$("#report_end_date299").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date299').val('');
			}
	    }
	});

	$( "#report_end_date299").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date299").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date299').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date299').val('');
		}
	 }
});
$( "#report_start_date399" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date399").val('');
		  var endDate=$("#report_end_date399").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date399').val('');
			}
	    }
	});

	$( "#report_end_date399").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
		var startDate=$("#report_start_date399").val();
	   if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date399').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date399').val('');
		}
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
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date26').val('');
			}
	    }
	});

	$( "#report_end_date26").datepicker({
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
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date26').val('');
		}
	 }
}); 
$( "#report_start_date25" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date25").val('');
		  var endDate=$("#report_end_date25").val();
		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date25').val('');
			}
	    }
	});

$("#report_end_date25").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date25").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date25').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date25').val('');
		}
	 }
});

$( "#report_start_date24" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date24").val('');
		  var endDate=$("#report_end_date24").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date24').val('');
			}
	    }
	});

	$( "#report_end_date24").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date24").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date24').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date24').val('');
		}
	 }
});
 
$("#report_start_date23" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date23").val('');
		  var endDate=$("#report_end_date23").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date23').val('');
			}
	    }
	});

	$("#report_end_date23").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date23").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date23').val('');
		}
	  var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 15 day date range");
		 $('#report_end_date23').val('');
		}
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
		  var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date22').val('');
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
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date22').val('');
		}
	 }
});
$("#report_start_date41").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date41").val('');
		  var endDate=$("#report_end_date41").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date41').val('');
			}
	    }
	});

	$("#report_end_date41").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date41").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date41').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date41').val('');
		}
	 }
});

$("#report_start_date42").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date42").val('');
		  var endDate=$("#report_end_date42").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date42').val('');
			}
	    }
	});

	$("#report_end_date42").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date42").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date42').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date42').val('');
		}
	 }
});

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

/* ========================= start report 1================================ */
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
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date1').val('');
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
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	      alert("You can select maximum 1 month date range");
		  $('#report_end_date1').val('');
		}
	 }
});

/* ========================= END  report 1================================ */
/* ========================= start report 2 ================================ */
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
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date2').val('');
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
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date2').val('');
		}
	 }
});

/* ========================= END  report 2================================ */
/* ========================= start report 18================================ */
$( "#report_start_date18" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date18").val('');
		  var endDate=$("#report_end_date18").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date18').val('');
			}
	    }
	});

	$( "#report_end_date18" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date18").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date18').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date18').val('');
		}
		
	 }
});

/* ========================= END  report 2================================ */
		/* ========================= start report 12 ================================ */
		$( "#report_start_date12" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date12").val('');
		  var endDate=$("#report_end_date12").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date12').val('');
			}
	    }
	});

	$( "#report_end_date12" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date12").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date12').val('');
		}
	 var dtrange=new Date(startDate);
	  //dtrange.setMonth(dtrange.getMonth() + 1);
	  dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 15 days date range");
		 $('#report_end_date12').val('');
		}
	 }
});

/* ========================= END  report 12================================ */
	/* ========================= start report 11 ================================ */
$( "#report_start_date11" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date11").val('');
		  var endDate=$("#report_end_date11").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date11').val('');
			}
	    }
	});

	$( "#report_end_date11" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date11").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date11').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date11').val('');
		}
	 }
});

/* ========================= END  report 11================================ */
/* ========================= start report 19================================ */
$("#report_start_date19").datepicker({
  dateFormat: "yy-mm-dd",
  changeYear: true,
  changeMonth: true,
  showOn: 'button',
  buttonText: 'Show Date',
  buttonImageOnly: true,
  buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  onSelect: function(startDate, inst)
   {
    $("#report_end_date19").val('');
    var endDate=$("#report_end_date19").val();

    if(new Date(startDate) > new Date(endDate))
    {
        alert("Start Date must be less then end date");
      $(this).val('');
     }
	 var dtrange=new Date(endDate);
	dtrange.setMonth(dtrange.getMonth() + 1);
	if(new Date(dtrange) > new Date(startDate))
	{
		alert("You can select maximum 1 month date range");
		$('#report_start_date19').val('');
	}
    }
});

$("#report_end_date19").datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  onSelect: function(endDate, inst)
 {
 var startDate=$("#report_start_date19").val();
  if(new Date(endDate) < new Date(startDate))
  {
     alert("End Date must be greater then start date");
   $('#report_end_date19').val('');
  }
 var dtrange=new Date(startDate);
  dtrange.setMonth(dtrange.getMonth() + 1);
  //dtrange.setDate(dtrange.getDate() + 9);
  if(new Date(dtrange) < new Date(endDate))
  {
     alert("You can select maximum 1 month date range");
   $('#report_end_date19').val('');
  }
 }
});

/* ========================= END  report 19================================ */
/* ========================= start report 20================================ */
$("#report_start_date20").datepicker({
  dateFormat: "yy-mm-dd",
  changeYear: true,
  changeMonth: true,
  showOn: 'button',
  buttonText: 'Show Date',
  buttonImageOnly: true,
  buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  onSelect: function(startDate, inst)
   {
		$("#report_end_date20").val('');
		var endDate=$("#report_end_date20").val();

		if(new Date(startDate) > new Date(endDate))
		{
			alert("Start Date must be less then end date");
			$(this).val('');
		}
		var dtrange=new Date(endDate);
		dtrange.setMonth(dtrange.getMonth() + 1);
		if(new Date(dtrange) > new Date(startDate))
		{
			alert("You can select maximum 1 month date range");
			$('#report_start_date20').val('');
		} 
    }
});

$("#report_end_date20").datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  onSelect: function(endDate, inst)
 {
 var startDate=$("#report_start_date20").val();
  if(new Date(endDate) < new Date(startDate))
  {
     alert("End Date must be greater then start date");
     $('#report_end_date20').val('');
  }
 var dtrange=new Date(startDate);
  dtrange.setMonth(dtrange.getMonth() + 1);
  //dtrange.setDate(dtrange.getDate() + 9);
  if(new Date(dtrange) < new Date(endDate))
  {
     alert("You can select maximum 1 month date range");
    $('#report_end_date20').val('');
  }
 }
});

/* ========================= END  report 20================================ */
/* ========================= start report 21================================ */
$("#report_start_date21").datepicker({
  dateFormat: "yy-mm-dd",
  changeYear: true,
  changeMonth: true,
  showOn: 'button',
  buttonText: 'Show Date',
  buttonImageOnly: true,
  buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  onSelect: function(startDate, inst)
   {
		$("#report_end_date21").val('');
		var endDate=$("#report_end_date21").val();

		if(new Date(startDate) > new Date(endDate))
		{
			alert("Start Date must be less then end date");
			$(this).val('');
		}
		var dtrange=new Date(endDate);
		dtrange.setMonth(dtrange.getMonth() + 1);
		if(new Date(dtrange) > new Date(startDate))
		{
			alert("You can select maximum 1 month date range");
			$('#report_start_date21').val('');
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
  //dtrange.setDate(dtrange.getDate() + 9);
  if(new Date(dtrange) < new Date(endDate))
  {
     alert("You can select maximum 1 month date range");
   $('#report_end_date21').val('');
  }
 }
});

/* ========================= END  report 21================================ */
/* ========================= start report 30================================ */
 $( "#report_start_date30" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date30").val('');
		  var endDate=$("#report_end_date30").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		  var dtrange=new Date(endDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) > new Date(startDate))
			{
				alert("You can select maximum 1 month date range");
				$('#report_start_date30').val('');
			} 
	    }
	});

	$( "#report_end_date30").datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date30").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date30').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 14);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date30').val('');
		}
	 }
}); 
/* ========================= End report 30================================ */
/* ========================= start report 41================================ */
$( "#report_start_date41" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date41").val('');
		  var endDate=$("#report_end_date41").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date41').val('');
			}
	 
	  	 }
	});

	$( "#report_end_date41" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date41").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	      alert("End Date must be greater then start date");
		  $('#report_end_date41').val('');
		}
	  var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	      alert("You can select maximum 1 month date range");
		  $('#report_end_date41').val('');
		}
	 }
});

/* ========================= END  report 41================================ */
/* ========================= start report 42================================ */
$( "#report_start_date42" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date42").val('');
		  var endDate=$("#report_end_date42").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 1);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 1 month date range");
				$('#report_start_date42').val('');
			}
	 
	  	 }
	});

	$( "#report_end_date42" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(endDate, inst)
		{
		var startDate=$("#report_start_date42").val();
		if(new Date(endDate) < new Date(startDate))
			{
			alert("End Date must be greater then start date");
			$('#report_end_date42').val('');
			}
		var dtrange=new Date(startDate);
		dtrange.setMonth(dtrange.getMonth() + 1);
		//dtrange.setDate(dtrange.getDate() + 9);
		if(new Date(dtrange) < new Date(endDate))
			{
			alert("You can select maximum 1 month date range");
			$('#report_end_date42').val('');
			}
		}
	});

/* ========================= END  report 42================================ */
/* ========================= start report 43================================ */
$( "#report_start_date43" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date43").val('');
		  var endDate=$("#report_end_date43").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   var dtrange=new Date(endDate);
	  	   dtrange.setMonth(dtrange.getMonth() + 3);
		   if(new Date(dtrange) > new Date(startDate))
		    {
				alert("You can select maximum 3 month date range");
				$('#report_start_date43').val('');
			}
	 
	  	 }
	});

	$( "#report_end_date43" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(endDate, inst)
		{
		var startDate=$("#report_start_date43").val();
		if(new Date(endDate) < new Date(startDate))
			{
			alert("End Date must be greater then start date");
			$('#report_end_date43').val('');
			}
		var dtrange=new Date(startDate);
		dtrange.setMonth(dtrange.getMonth() + 3);
		//dtrange.setDate(dtrange.getDate() + 9);
		if(new Date(dtrange) < new Date(endDate))
			{
			alert("You can select maximum 3 month date range");
			$('#report_end_date43').val('');
			}
		}
	});

/* ========================= END  report 43================================ */

$("form").submit(function(){
 	var branch_id=$("#report_branch_id option:selected").val();
	var select_report=$("#select_report option:selected").val();
	if(branch_id=='' || select_report=='')
	{
	 alert('Branch and Report type must be selected');
	  return false;
	}else{
	 return true;
	}
});

$('#patient_sel_type').on('change', function() {
  var selType= this.value;
  if(selType=='uhid'){
      $('#patient_uhid').show();
  }else{
      $('#patient_uhid').hide();
  }
});
</script>
