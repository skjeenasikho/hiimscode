<div class="padding_10">
<a href="<?php echo site_url('team/patient/daycare'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Day Care Patient'); ?></h5>
<!--Action-->
<div>
	<?php echo form_open_multipart('team/patient/search_daycare/',array("class"=>"form-horizontal")); ?>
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
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>
<!--Data display of patient-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
 <thead>
    <tr>
	    <td data-orderable="false"></td>
	    <th data-orderable="false" align="left"><input type="checkbox" id="chkAll" /></th>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Doctor</th>
		<th>Branch</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Bloodgroup</th>
		<th data-orderable="false">created Date</th>
    </tr>
  </thead>
   <tbody>
	<?php  $sr=1; 
	 $keys = array_column($patient, 'assign_date');
	 array_multisort($keys, SORT_ASC, $patient);
	 foreach($patient as $c){ ?>
    <tr>
	    <td></td>
	    <td>
		<?php if(empty($c['assign_user_id'])){ ?>
	     <input type="checkbox" name="patient_status_change" value="<?php echo $c['uhid']; ?>" />
		<?php } ?>
	    </td>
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
			<td><?php echo $patientArr['address']; ?></td>
			<td><?php echo  "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
			<td><?php echo $patientArr['gender']; ?></td>
			<td><?php echo $patientArr['age']; ?></td>
			<td><?php echo $patientArr['blood_group']; ?></td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
    </tr>
	<?php $sr++; } ?>
	 </tbody>
	 <tr>
	<td>
	<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-type="day_care" onClick="bulkLeadAssignConfirm(this)"><i class="fa fa-arrow-circle-right"></i></i></button>
	</td>
	</tr>
</table>
<!--End of Data display of patient//--> 

<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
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
</script>  