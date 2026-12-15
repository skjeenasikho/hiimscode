
<style>
#all-opd-patient-datatable_filter {
    display: none !important;
}	
</style>
<?php
//$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
?>
<div class="padding_10">
	<a href="<?php echo site_url('admin/appointment/dashboard_opd/'.$param); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','OPD Patient'); ?></h5>
	<p class="search-error" id="searchError" style="margin-bottom:0px;">Please Select at least one input field.</p>
</div>
<!--Action-->
<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-opd-patient-toggle-form">Filter</a>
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
	  <?php if($branchId == 0){ ?>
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

	  <?php } ?>
	  <div class="row">
         <div class="col-md-6">
            <div class="form-group">
               <input name="uhid" id ="filter_uhid" type="text" value="" autocomplete="off" class="form-control" placeholder="UHID"  />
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
 
<!--Data display of appointment-->
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<input type="hidden" name="type" id="type" value="<?php echo $param; ?>" />
<div style="clear:both;"></div>    
<!--Data display of patient-->       
<table id="all-opd-patient-datatable"  class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<?php if($branchId == 0){ ?>	
		<th>Branch</th>
		<?php } ?>
		<th>UHID</th>
		<th>Patient</th>
		<th>Token</th>
		<th>Doctor</th>
		<th>App Date</th>
		<th>App Time</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>Type</th>
		<th>City</th>
		<th>State</th>
		<th>Created At</th>
    </tr>
</thead>
<tbody>		
</tbody>		
</table>
<!--End of Data display of patient//--> 

<script>
$('#opdpatientForm').click(function() {
	// $this = $(this);
	var els = $('#opdpatientForm :input').filter(function() {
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
		onSelect: function(startDate, inst)
		 {
		  var endDate=$(".to_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(".datepicker").val('');
		   }
	    }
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
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".to_datepicker").val('');
		}

	var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}

	 }
});
$('.datepicker').change(function() {
	var startDate=$('.datepicker').val();
	if(startDate.length == 0){
	  $(".to_datepicker").prop("required", false);
	}
});
$('.select_search').select2();
$("#all-opd-patient-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
});
</script>


