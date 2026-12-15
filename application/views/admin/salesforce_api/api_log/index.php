<?php
$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>
<style>
	table#all-apilog-datatable tr th, table#all-apilog-datatable tr td {
		font-size: 11px;
	}

	#all-apilog-datatable_filter{display:none}
</style>
<div class="row" style="padding-bottom:20px;">
		 <div class="col align-self-end">
		 	<a href="<?php echo site_url('admin/SalesForceApi/apilog'); ?>" class="btn btn-success float_right ml-5">Refresh</a>
		 </div>
</div>
<div class="row">
	<div class="col-12">
		<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','- Api Log list'); ?></h5>
	</div>
</div>

<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-apilog-toggle-form">Filter</a>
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
      
	  <div class="col-md-12">
		 <div class="form-group">
			 <select name="end_point" id="filter_end_point" class="form-control">
				 <option value="">--Select End Point--</option>
				 <?php if (!empty($end_point)) : ?>
					<?php foreach ($end_point as $row) : ?>
						<option value="<?= htmlspecialchars($row['end_point']) ?>">
							<?= htmlspecialchars($row['end_point']) ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			 </select>
		  </div>
	  </div>
	  
   </div>
	  <div class="row">
      
         <div class="col-md-6">
            <div class="form-group">
				<select name="api_source" id="filter_api_source" class="form-control">
					<option value="">--Api Source--</option>
					<option value="S2H">S2H</option>
					<option value="H2S">H2S</option>
				</select>
             </div>
         </div>
		 <div class="col-md-6">
            <div class="form-group">
			<select name="api_status_code" id="filter_api_status_code" class="form-control">
					<option value="">--Api Status Code--</option>
					
					<!-- 2xx Success -->
					<option value="200">200 OK</option>
					<option value="201">201 Created</option>
					<option value="202">202 Accepted</option>
					<option value="204">204 No Content</option>

					<!-- 3xx Redirection -->
					<option value="301">301 Moved Permanently</option>
					<option value="302">302 Found</option>
					<option value="304">304 Not Modified</option>

					<!-- 4xx Client Errors -->
					<option value="400">400 Bad Request</option>
					<option value="401">401 Unauthorized</option>
					<option value="403">403 Forbidden</option>
					<option value="404">404 Not Found</option>
					<option value="405">405 Method Not Allowed</option>
					<option value="408">408 Request Timeout</option>
					<option value="429">429 Too Many Requests</option>

					<!-- 5xx Server Errors -->
					<option value="500">500 Internal Server Error</option>
					<option value="501">501 Not Implemented</option>
					<option value="502">502 Bad Gateway</option>
					<option value="503">503 Service Unavailable</option>
					<option value="504">504 Gateway Timeout</option>
				</select>

             </div>
         </div>
      </div>

      <div class="row">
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
   </div>
</div>

<!--- Filter---->

    <div style="clear:both;"></div>
<!--Data display of doctor-->
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<table id="all-apilog-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>End Point</th>
		<th>Api Source</th>
		<th>Api Status Code</th>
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
	$("#all-apilog-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
	});
</script>
