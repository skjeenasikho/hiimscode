<div class="padding_10">
	<a href="<?php echo site_url('team/patient/list'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient List'); ?></h5>
<!--Action-->
<div>
<p class="search-error text-center text-danger" id="searchError" style="display:none; margin:0px;">please select/enter atleast one value</p>
<div id="msgSearchList" class="text-danger text-center font-weight-bold"></div>
	<?php echo form_open_multipart('team/patient/search_list/',array("class"=>"form-horizontal","id"=>"searchPatient")); ?>
			 <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" id="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" class="form-control-static datepicker" readonly autocomplete="off">
				</li>
				<li>
				   to <input name="to_date" id="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" class="form-control-static to_datepicker" readonly autocomplete="off">
				</li>
					<li class="ml-2">
				   UHID <input name="uhid" id="uhid" type="text" value="<?php echo $this->input->post('uhid');?>" class="form-control-static">
				</li>
				<li class="ml-2">
				   Phone <input name="phone" id="phone" type="number" value="<?php echo $this->input->post('phone');?>" class="form-control-static">
				</li>

			</ul>
	    </div>

	    <div  class="float_left padding_10">
	    <button type="submit" id="searchPatientSubmit" class="mr-0 btn btn-success btn-sm float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//-->
   <div style="clear:both;"></div>
<!--Data display of patient-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
 <thead>
    <tr>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Doctor</th>
		<th>Branch</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Gender</th>
		<th>Age</th>
		<th data-orderable="false">Created Date</th>
		<th data-orderable="false">Action</th>
    </tr>
   </thead>
    <tbody>
	<?php  $sr=1;
	foreach($patient as $c){ ?>
    <tr>
	     <td><?php echo $sr; ?>
		 <td><?php echo $c['uhid']; ?></td>
	   	 <td><?php echo $c['patient'];?> </td>
			 <td><?php echo $c['doctor_name']; ?></td>
		     <td><?php echo $c['branch_name']; ?></td>
			<td><?php echo $c['address']; ?></td>
			<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
			<td><?php echo $c['gender']; ?></td>
			<td><?php echo $c['age']; ?></td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
            <td> <a href="<?php echo site_url('team/patient/view/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a> </td>
      </tr>
	<?php $sr++; } ?>
	 </tbody>
</table>
<!--End of Data display of patient//-->
<!--End of No data//-->

<?php include('confirm_lead_assign_modal.php'); ?>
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

$('#searchPatientSubmit').click(function() {
	var els = $('#searchPatient :input').filter(function() {
	    return this.value !== "" && this.value !== "0";
	});
	if(els.length <= 0) {
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide('');
		return true;
	}
});
</script>
