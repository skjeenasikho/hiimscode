<?php /*<div class="padding_10">
		   <a href="<?php echo site_url('team/appointment/index'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','OPD Follow up'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
<div>

	<?php echo form_open_multipart('team/appointment/search/',array("class"=>"form-horizontal","id"=>"opdForm")); ?>
	 <?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId>0){ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
			   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" class="form-control-static datepicker" autocomplete="off">
				</li>
				<li>
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" class="form-control-static to_datepicker" autocomplete="off">
				</li>
			</ul>
	    </div>

	    <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-success btn-sm float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div> */ ?>

<div class="row">
	<div class="col-12">
		<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','OPD Follow Up'); ?></h5>
	</div>
</div>
<!--End of Action//-->


<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="opd-follow-toggle-form">Filter</a>
</div>
<div id="form-container">
   <div class="filter">
      <div class="row">
         <div class="col-md-12 date_range" id="date_range_sec">
            <div class="form-group">
               <label for="date_range">Date Range</label>
               <input name="date_range" id="date_range" type="text" value="" autocomplete="off" class="form-control" placeholder="Date Range" />
            </div>
         </div>
         <div class="col-md-5 d-none clear-filter" id="clear_filter">
            <div class="form-group">
               <a class="btn btn-danger clear-filter-btn" href="javascript:;"> Clear Filter</a>
            </div>
         </div>
      </div>
		<div class="row">
			<div class="col-12">
				<select name="branch" id="filter_branch" class="form-control">
					<option value="">Select Branch</option>
					<?php 
						if($branchs){ 
							foreach($branchs as $branch){
								?>
									<option value="<?php echo $branch['id']; ?>"><?php echo $branch['name']; ?></option>
								<?php
							}
						} 
					?>
				</select>
			</div>
		</div>

	  <div class="row">
         <div class="col-md-6">
            <div class="form-group">
               <input name="uhid" id="filter_uhid"  type="text" value="" autocomplete="off" class="form-control" placeholder="Patient Uhid" />
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
               <input name="customer_name" id ="filter_customer_name" type="text" value="" autocomplete="off" class="form-control" placeholder="Customer Name" />
            </div>
         </div>
      </div>
   </div>
</div>

<!--- Filter---->
<!--End of Action//-->
   <div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="opd_follow_up" class="table activate-select dt-responsive nowrap">
 <thead>
    <tr>
	    <th data-orderable="false"></th>
		<th data-orderable="false" class="no-sort" align="left"><input type="checkbox" id="chkAll" /></th>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Doctor</th>
		<th>Branch</th>
		<th>App Date</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>City</th>
		<th>State</th>
		<th data-orderable="false">Created At</th>
    </tr>
	 </thead>
	 <?php /*
	 <tbody>
	<?php  $sr=1;
      $keys = array_column($appointment, 'assign_date');
	  array_multisort($keys, SORT_ASC, $appointment);
	  foreach($appointment as $c){
    ?>
    <tr>
	     <td></td>
	    <td><input type="checkbox" name="patient_status_change" value="<?php echo $c['uhid']; ?>" /></td>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td>
		<?php
		   $this->CI->load->model('Registration_model');
		   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
		   echo $patientArr['patient'];?>
		</td>
		<td><?php echo $c['doctor_name']; ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['date_app'])); ?></td>
		<td><?php echo $patientArr['gender']; ?></td>
		<td><?php echo $patientArr['age']; ?></td>
		<td><?php echo  "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
		<td><?php echo $patientArr['city']; ?></td>
		<td><?php echo $patientArr['state']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
    </tr>
	<?php $sr++;  } ?>

	  </tbody>
	  <tr>
	<td>
	<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-type="opd" onClick="bulkLeadAssignConfirm(this)"><i class="fa fa-arrow-circle-right"></i></i></button>
	</td>
	</tr> */ ?>
</table>
<table id="bulkassign" class="d-none">
	<tr>
		<td>
			<button type="button" class="btn btn-outline-warning mb-2 mr-2"  data-toggle="modal" data-type="opd" onClick="bulkLeadAssignConfirm(this)"><i class="fa fa-arrow-circle-right"></i></i></button>
		</td>
	</tr>
</table>
<!--End of Data display of appointment//-->
<?php include('confirm_lead_assign_modal.php'); ?>
<!--JQuery-->
<script>
$('#opdForm').click(function() {
	// $this = $(this);
	var els = $('input[type=text]').filter(function() {
			// alert("fffff");
	    return this.value !== "" && this.value !== "0";
			// return false;
	});
	// alert(els.length);
	if(els.length <= 1 || els.length <= 0) {
		// alert("please select one");
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide();
		return true;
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

	$( ".to_datepicker" ).datepicker({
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

	$( ".followup_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
	    minDate: 0,
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});

$('.select_search').select2();

$("#chkAll").click(function () {
	$("input[name='patient_status_change']").prop("checked", this.checked);
});

$("#opd-follow-toggle-form").click(function () {
	$("#form-container").toggleClass("form-visible");
	$("#form-container").css({'top': '33%'});
});
</script>
