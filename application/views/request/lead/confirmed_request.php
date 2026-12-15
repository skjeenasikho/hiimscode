<div class="padding_10">
  <a href="<?php echo site_url('request/lead/confirmed_request'); ?>" class="btn btn-success float_right">Refresh</a>	
  <a href="<?php echo site_url('request'); ?>" class="btn btn-success float_right mr-3">Back</a> 
</div>
<h5 class="font-20 mt-15 mb-1">Clinic Visited</h5>
<div style="clear:both;"></div>  
 <!--Action-->
<div class="mb-15">  
	<?php echo form_open_multipart('request/lead/confirm_search/',array("class"=>"form-horizontal")); ?>
	  <div  class="float_left" style="width:80%;">
		 <ul class="left-side-navbar d-flex align-items-center">
			<li>               
			   <input name="uhid" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static textbox-d" placeholder="UHID">
			</li>
			<li>               
			   <input name="name" type="text" value="<?php echo $this->input->post('name'); ?>" autocomplete="off" class="form-control-static textbox-d" placeholder="Name">
			</li>
			<li>               
			   <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static textbox-d" placeholder="Contact No">
			</li>
			<li class="mr-1">               
			  <input name="lead_date" type="text" value="<?php echo $this->input->post('lead_date'); ?>" autocomplete="off" class="form-control-static datepicker input-d" placeholder="confirm date">
			</li>
		 </ul>
	    </div>
	<div class="float_left">
	<button type="submit" class="mr-0 btn btn-sm btn-success float_left ml-3">Search</button>  
</div>	 
	 <?php echo form_close(); ?>
</div>
<!--End of Action//--> 
<div style="clear:both;"></div>   
<!--Data display of appointment-->     
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap" data-paging="false" data-searching="false">
<thead>
    <tr>
	    <th>#</th>
		<th>Req. ID</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Contact</th>
		<th>Branch</th>
		<th>Gender</th>
		<th>City</th>
		<th>State</th>	
		 <?php if($this->session->userdata('group_id')==1){ ?>		
		<th>Added By</th>	
		<?php } ?>
		<th>Confirm Date</th>
		<th>Created At</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>	
	<?php $sr=1; 
	   foreach($leads as $c){
		?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><a href="<?php echo site_url('request/lead/detail/'.$c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>	
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<?php if($this->session->userdata('group_id')==1){ ?>
		<td><?php echo ucfirst($c['field_user_name']); ?><br><small>(<?php echo $c['group_name']; ?>)</small></td>
		<?php } ?>
		<td><?php echo date("d-m-Y", strtotime($c['confirm_date']));  ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
		    <a href="<?php echo site_url('request/lead/detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
	    </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of appointment//--> 
<!--Pagination-->
<?php
	echo $link;
?>
<!--End of Pagination//-->
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		maxDate: 'now',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
</script>
 