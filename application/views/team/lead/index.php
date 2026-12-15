<div class="padding_10">
		   <a href="<?php echo site_url('team/lead/index'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Assign Lead'); ?></h5>
<!--Action-->
<div>

	<?php echo form_open_multipart('team/lead/search/',array("class"=>"form-horizontal")); ?>
	 <?php  
	    $branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
			   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">               
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" class="form-control-static datepicker">
				</li>
				<li>               
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" class="form-control-static to_datepicker">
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
<!--Data display of appointment-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
 <thead>
    <tr>
	    <td data-orderable="false"></td>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Doctor</th>
		<th>Branch</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>City</th>
		<th>State</th>
		<th>Assign to</th>
		<th data-orderable="false">Assign Date</th>
		<th data-orderable="false">Actions</th>
    </tr>
	 </thead>
	 <tbody>
	<?php  $sr=1; 	
      foreach($lead as $c){
    ?>
    <tr> 	
	    <td>
	      <input type="checkbox" name="patient_status_change" value="<?php echo $c['uhid']; ?>" />
	    </td>	
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['patient'];?></td>
		<td><?php echo $c['doctor_name']; ?></td>
		<td><?php echo $c['branch_name']; ?></td>
   	    <td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['age']; ?></td>
		<td><?php echo $c['contact_number']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td><?php echo $c['assignUserName'] ? ucfirst($c['assignUserName']) : 'N\A'; ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['created_at']));  ?></td>
		<td>
		    <a href="<?php echo site_url('team/lead/detail/'.$c['id']); ?>"  class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
        </td>
    </tr>
	<?php $sr++;  } ?>
	
	  </tbody>
	  <tr>
	<td>
	<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-type="opd" onClick="bulkLeadAssignConfirm(this)"><i class="fa fa-arrow-circle-right"></i></i></button>
	</td>
	</tr>
</table>
<!--End of Data display of appointment//--> 

<!--No data-->
<?php
	if(count($lead)==0){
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
