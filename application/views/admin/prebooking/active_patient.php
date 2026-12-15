<style>
#all-opd-prebooking-datatable_filter {
    display: none !important;
}	
</style>
<?php
$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
?>
<div class="padding_10">
		   <a href="<?php echo site_url('admin/prebooking/active'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<div class="row">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Pre Booking'); ?></h5>
		<p class="search-error" id="searchError" style="margin-bottom:0px;">Please Select at least one input field.</p>
	</div>
<!--Action-->
<?php /*<div>
 	<?php echo form_open_multipart('admin/prebooking/active_search/',array("class"=>"form-horizontal","id"=>"preebookingForm")); ?>
	  <?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
	   ?>
	<div class="float_left padding_10">
	   <?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control">
				<option value="">--Select Branch--</option>
				<?php
				 for($i=0;$i<count($dataArrBracnh);$i++)
				 {
				?>
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
	  </div>
	   <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
	   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker">
				</li>
				<li class="mr-15">
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker">
				</li>
				<li>
				  Mobile <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static">
				</li>
			</ul>
	    </div>
	<div  class="float_left padding_10">
	<button type="submit" class="mr-0 btn btn-sm btn-success float_left">Search</button>
    </div>
	<?php echo form_close(); ?>
</div>
*/ ?>
<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-opd-prebooking-toggle-form">Filter</a>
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
               <input name="contact_no" id ="filter_contact_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<table id="all-opd-prebooking-datatable"  class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Booking ID</th>
		<th>Patient</th>
		<th>Contact</th>
		<?php  if($branchId==0){ ?>
		<th>Branch</th>
		<?php } ?>
		<th>Doctor</th>
		<th>Booking Type</th>
		<th>Booking Price</th>
		<th>Payment Status</th>
		<th>Gender</th>
		<th>City</th>
		<th>State</th>
		<th>Created At</th>
		<th>Actions</th>
    </tr>
</thead>
<?php /*<tbody>
	<?php $sr=1;
	  foreach($prebooking as $c){
    	?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><a href="<?php echo site_url('admin/prebooking/active_detail/'.$c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>
		<td><?php echo $c['patient']; ?></td>
		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['doctor_name'];?></td>
		<td><?php echo ucfirst($c['booking_type']); ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo ucfirst($c['payment_status']); ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
		    <a href="<?php echo site_url('admin/prebooking/active_detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
*/ ?>
</table>
<!--End of Data display of appointment//-->

<!--JQuery-->
<script>
$('#preebookingForm').click(function() {
	// $this = $(this);
	var els = $('#preebookingForm :input').filter(function() {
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
$("#all-opd-prebooking-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
});
</script>
