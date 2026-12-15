<style>
    .cst-dd {  width: 100px; border-radius: 23px; color: white!important; font-family: math; }
	.initialFormProgress .card{
		width: 50%;
	}
	.initialFormProgress .card-title {
  		display: flex;
	}
	.count{
		border-radius: 100%;
		font-size: 18px;
		font-weight: 800;
		color: #fff;
		width: 50px;
		height: 50px;
		display: flex;
		align-items: center;
		justify-content: center;
		margin: 0;
	}
	.count-description {
		text-align: center;
		padding-left: 22px;
		font-size: 17px;
		display: flex;
		align-items: center;
	}
	.timeIcon{
		top: 10px;
		right: 5px;
		cursor: pointer;
	}
	.timeIcon i{
		font-size: 15px;
	}
	.bgDanger{
		color: #721c24;
		background-color: #f8d7da;
		border-color: #f5c6cb;
	}
	.bgWaring{
		color: #856404;
		background-color: #fff3cd;
		border-color: #ffeeba;
	}
	.bgSuccess{
		color: #155724;
		background-color: #d4edda;
		border-color: #c3e6cb;
	}
	.bgDangerProcess{
		background-color: #721c24;
	}
	.bgWaringProcess{
		background-color: #856404;
	}
	.bgSuccessProcess{
		background-color: #155724;
	}
	.processbar{
		height: 5px;
		max-width: 100%;
	}
	.processBarContainer{
		background-color: #e3e3e3;
		height: 5px;
  		width: 100%;
	}
</style>
<style>
#all-branch-doctor-visit-datatable_filter {
    display: none !important;
}	
</style>
<div class="padding_10">
<a href="<?php echo site_url('admin/doctor/branch_visiting'); ?>" class="btn btn-success float_left">Add</a>
</div>
<div class="padding_10">
	
		   <a href="<?php echo site_url('admin/doctor/branch_doctor_visit_list'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<div class="row">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Doctor Visit'); ?></h5>
		
		<p class="search-error" id="searchError">Please Select at least one input field.</p>
	</div>
	<?php if($this->router->fetch_method()=='branch_doctor_visit_list'){ ?>
	<small>Last 15 days Visit</small>
	<?php } ?>
<!--Action-->
<!--End of Action//-->
<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-branch-doctor-visit-toggle-form">Filter</a>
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
		<div class="col-md-6">
            <div class="form-group">
               <select name="branch" id="filter_branch" class="form-control">
						<option value="">Select visit Branch</option>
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
      </div>
   </div>
</div>
<!--- Filter---->
<div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="all-branch-doctor-visit-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
	    <th>Doctor</th>
		<th>Branch</th>
		<th>Visit Branch</th>
		<th>Visit Date</th>
		<th>Created At</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
</table>
<!--End of Data display of appointment//-->

<!--JQuery-->
<script>
var base_url = '<?php echo base_url();?>';
$('#appHistoryForm').click(function() {
	// $this = $(this);
	var els = $('input[type=text]').filter(function() {
			// alert("fffff");
	    return this.value !== "" && this.value !== "0";
			// return false;
	});
	// alert(els.length);
	if(els.length <= 0) {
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
	  var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}
	 }
});
$("#all-branch-doctor-visit-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
});	
</script>
