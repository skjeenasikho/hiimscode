<style>
#all-bed-cleaning-status-datatable_filter {
    display: none !important;
}	
</style>
<?php
//$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
?>
<div class="padding_10">
		   <a href="<?php echo site_url('admin/beds/status/cleaning'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<div class="row">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Under Cleaning Beds'); ?></h5>
		<p class="search-error" id="searchError" style="margin-bottom:0px;">Please Select at least one input field.</p>
	</div>
<!--Action-->
<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-bed-cleaning-status-toggle-form">Filter</a>
</div>
<div id="form-container">
   <div class="filter">
      <div class="row">
         <div class="col-md-12 date_range" id="date_range_sec">
            <!-- <div class="form-group">
               <label for="date_range">Date Range</label>
               <input name="date_range" id="date_range" type="text" value="" autocomplete="off" class="form-control" placeholder="Date Range" />
            </div> -->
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
			<div class="col-12">
					<select name="building" id="filter_building" class="form-control">
						<option value="">Select Building</option>
						<?php 
							if($building){ 
								foreach($building as $built){
							?>
								<option value="<?php echo $built['id']; ?>"><?php echo $built['name']; ?></option>
							<?php
								}
							} 
					?>
					</select>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
					<select name="floor" id="filter_floor" class="form-control">
						<option value="">Select Floor</option>
						<?php 
							if($floor){ 
								foreach($floor as $flr){
							?>
								<option value="<?php echo $flr['id']; ?>"><?php echo $flr['floor']; ?></option>
							<?php
								}
							} 
					?>
					</select>
			</div>
		</div>
        <div class="row">
			<div class="col-12">
					<select name="room_type"  id="filter_room_type"  class="form-control"> 
                    <option value="">Select Room Type</option>
                    <option value="private">Private</option> 
                        <option value="semi-private" >Semi Private</option>
                        <option value="general-ward" >General Ward</option> 
                        <option value="vip">VIP</option>
                        <option value="emergency">Emergency</option> 
                        <option value="staff">Staff</option> 
                        <option value="medical">Medical</option>  
                        <option value="cottage">Cottage</option>
                        <option value="panchakarma">Panchakarma</option>
                        <option value="hall">Hall</option>
                    </select>
			</div>
		</div>
      	<div class="row">
         <div class="col-md-6">
            <div class="form-group">
                <input name="room_no" id ="filter_room_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Room No" />
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
               <input name="bed_no" id ="filter_bed_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Bed No" />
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
<table id="all-bed-cleaning-status-datatable"  class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<?php  if($branchId==0){ ?>
		<th>Branch</th>
		<?php } ?>
		<th>Building</th>
		<th>Floor No</th>
		<th>Room Type</th>
		<th>Room No</th>
		<th>Bed No</th>
        <!-- <th>Actions</th> -->
    </tr>
</thead>

</table>
<!--JQuery-->
<script>
$('#bedCleaningForm').click(function() {
	// $this = $(this);
	var els = $('#bedCleaningForm :input').filter(function() {
		return this.value !== "" && this.value !== "0";
	});
	if(els.length <= 1 || els.length <= 0) {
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
$("#all-bed-cleaning-status-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
});
</script>
