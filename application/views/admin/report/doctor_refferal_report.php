<!--Report selection option -->
<?php
  $branchId=$this->session->userdata('login_branch');
  $report=$this->session->userdata('report');
  $branch_id=$this->session->userdata('branch_id');
  $this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
if($configArr['report']=='on'){
?>

<div class="row  mb-5">
<div class="col-md-2"><h5 class="font-20">Report</h5></div>
<div class="col-md-3">
       <select name="select_report" id="select_report" class="form-control">
		    <option value="">---- Select Report ----</option>
			<?php if($this->session->userdata('group_id')==5) { ?>
				<option value="report_18" <?php if($report=='report_18') echo "selected";?>>Doctor Referral Report</option>
			<?php }elseif($this->session->userdata('group_id') == 2 || $this->session->userdata('group_id')==1){ ?>
			<!-- <option value="report_2" <?php if($report=='report_2') echo "selected";?>>Patient Diagnosis Report</option> -->
            <option value="report_18" <?php if($report=='report_18') echo "selected";?>>Doctor Referral Report</option>
			<?php } ?>
		</select>
</div>
</div>
	<?php
        }else{
		 echo '<div class="col-md-9"><h5 class="font-20">Currently Report off from Admin</h5></div>';
         }
         ?>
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
<div class="col-md-4" id="report_18" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
			<?php echo form_open_multipart('admin/report/show_champion_report_sheet/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		  <input type="hidden" name="branch_id" id="report_18_branch">
			<h4 class="mb-4 font-weight-bold text-center">Referral Report</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">

							<div class="col-md-12 report-col mb-3">
								<?php
								 	// $managerId=$this->session->userdata('id');
									$this->CI->load->model('Report_model');
									$managerArr = $this->CI->Report_model->get_doctor_manager();
								// 	echo "<pre>";
								// 	print_r($managerArr);
								// // die;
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
</div>


<!--End of Action//-->
<script>

/* ========================= start report 2 ================================ */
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
	     alert("You can select maximun 1 month date range");
		 $('#report_end_date18').val('');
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
