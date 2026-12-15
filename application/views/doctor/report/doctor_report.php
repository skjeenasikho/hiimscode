<!--Report selection option -->

<div class="row  mb-5">
<div class="col-md-2"><h5 class="font-20">Report</h5></div>

<div class="col-md-3">
       <select name="select_report" id="select_report" class="form-control">
		    <option value="">---- Select Report ----</option>
			<?php if($this->session->userdata('group_id')==5) { ?>
			<?php }else{ ?>
			<option value="report_2" <?php if($report=='report_2') echo "selected";?>>Patient Diagnosis Report</option>
			<option value="report_3" <?php if($report=='report_3') echo "selected";?>>Patient Discharge Report</option>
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

<!-- Patient registeratin wise summmaries -->
<!--patient diagnosis filter report export start-->
<div class="col-md-4" id="report_2" style="display: none;">
	<div class="card px-3" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('doctor/report/patient_diagnosis_filter/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_2_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Diagnosis Report</h4>
				<div class="row mb-3">
					<div class="card-min-height">
						<div class="row ">
						    <div class="col-md-12 report-col mb-3">
							  <?php
							   
								 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id"  class="form-control">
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
                            
						</div>   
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
	<div class="card px-3" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('doctor/report/patient_discharge_report/',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="branch_id" id="report_3_branch">
			<h4 class="mb-4 font-weight-bold text-center">Patient Discharge Report</h4>
				<div class="row mb-3">
					<div class="card-min-height">
						<div class="row ">
						    <div class="col-md-12 report-col mb-3">
							  <?php
							 	 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							  ?>
							  <label for="branch_id" class="control-label font-16">Branch</label>
							  <select name="branch_id"  id="branch_id"  class="form-control">
							  <option value="">--Select Branch--</option>
								<?php
								 for($i=0;$i<count($branchArr);$i++) {
								?>
								<option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
								<?php } ?>
							  </select>
                		</div>  
							<div class="col-md-12 report-col">
								<label for="export_type" class="control-label font-16">Export File</label>
									<select name="export_type" class="form-control">
										<!-- <option value="CSV">CSV</option> -->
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


</div>


<!--End of Action//-->
<script>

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
	 dtrange.setMonth(dtrange.getMonth() + 2);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 2 month date range");
		 $('#report_end_date2').val('');
		}
	 }
});
/* ========================= start report 3 ================================ */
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
	 dtrange.setMonth(dtrange.getMonth() + 2);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 2 month date range");
		 $('#report_end_date3').val('');
		}
	 }
});


/* ========================= END  report 2================================ */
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
</script>
