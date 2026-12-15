<?php
$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>
<style>
	table#all-registration-datatable tr th, table#all-registration-datatable tr td {
		font-size: 11px;
	}

	#all-registration-datatable_filter{display:none}

</style>
<div class="row" style="padding-bottom:20px;">
		 <div class="col align-self-end">
		 	<a href="<?php echo site_url('admin/SalesForceApi/index'); ?>" class="btn btn-success float_right ml-5">Refresh</a>
		 </div>
</div>

 
<div class="row" style="padding-bottom:2px;">
	<div class="col align-self-end">
	   <div class = "float_right ml-5">
	    <p>Duplicate records whose Salesforce IDs have been updated (<?php echo $count; ?>)</p>
	    </div>
	    
		<!--<a   href="<?php echo site_url('admin/SalesForceApi/delete'); ?>" -->
		<!--   class="btn btn-success float_right ml-5"-->
		<!--   onclick="return confirm('Are you sure you want to delete duplicate records?');">-->
		<!--   Delete Duplicate Record (<?php echo $count; ?>)-->
		<!--</a>-->
	</div>
</div>
<div class="row">
	<div class="col-12">
		<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','- Registration Logs'); ?></h5>
	</div>
</div>

<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-registration-toggle-form">Filter</a>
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

	  <div class="row">
         <div class="col-md-6">
            <div class="form-group">
				<input name="contact_no" id ="filter_contact_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
				<select name="api_source" id="filter_api_source" class="form-control">
					<option value="">--Api Source--</option>
					<option value="S2H">S2H</option>
					<option value="H2S">H2S</option>
				</select>
             </div>
         </div>
      </div>

      <div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input name="saleforce_id" id ="filter_saleforce_id" type="text" value="" autocomplete="off" class="form-control" placeholder="Saleforce ID."  />
				</div>
			</div>
		
			<div class="col-md-6">
				<div class="form-group">
					<select name="status" id="filter_status" class="form-control">
						<option value="">--Status--</option>
						<option value="success">Success</option>
						<option value="failed">Failed</option>
					</select>				
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input name="registration_id" id ="filter_registration_id" type="text" value="" autocomplete="off" class="form-control" placeholder="Registration ID."  />
				</div>
			</div>
	  </div>

   </div>
</div>

<!--- Filter---->

    <div style="clear:both;"></div>
<!--Data display of doctor-->
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<table id="all-registration-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>Branch</th>
		<th>Registration ID</th>
		<th>Patient UHID</th>
		<th>Customer Name</th>
		<th>Customer Phone</th>
		<th>Saleforce ID</th>
		<th>Api Source</th>
		<th>Status</th>
		<th>Created At</th>
		<th>Actions</th>
    </tr>
</thead>

</table>
<!--End of Data display of order//-->
<!--JQuery-->
<script>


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
		  $(".to_datepicker").prop("required", true); 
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
			$('.to_datepicker').val('');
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
	$("#all-registration-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
	});
</script>
