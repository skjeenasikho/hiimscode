<div class="padding_10">
	<a href="<?php echo site_url('doctor'); ?>" class="btn btn-success float_right">Back</a>
</div>
<h5 class="font-20 mt-15 mb-1">All Request <small class="font-8">(by default showing record for one month)</small> </h5>
 <!--Action-->
<div class="mb-15">
	<?php echo form_open_multipart('doctor/lead/request_search/',array("class"=>"form-horizontal")); ?>
	  <div  class="float_left">
		 <ul class="left-side-navbar d-flex align-items-center">
			<li>
				<label class="label-5" > Date From </label><input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker input-d" >
			  </li>
			  <li>
				<label  class="label-6">To</label> <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker input-d">
			  </li>
			  <li>
			  <label class="label-4" > Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static input-d">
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
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Req. ID</th>
		<th>Patient</th>
		<th>Added By</th>
		<th>Contact</th>
		<th>Branch</th>
		<th>Gender</th>
		<th>City</th>
		<th>State</th>
		 <?php if($this->session->userdata('group_id')==1){ ?>
		<th>Added By</th>
		<?php } ?>
		<th>Created At</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>
	<?php
// 	print('<pre>');
// print_r($leads);
// print('</pre>');
			$sr=1;
	   foreach($leads as $c){
			 $getAddedBy = $c['added_by'];
			 // $getAddedByUser = $this->CI->Userlead_model->get_lead_added_by($getAddedBy);
			 $this->db->select('doctor.id, doctor.name');
			 $this->db->where('id',$getAddedBy);
			 $getAddedByUser = $this->db->get('doctor')->row_array();
		?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><a href="<?php echo site_url('doctor/lead/detail/'.$c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo $getAddedByUser['name']; ?></td>
		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<?php if($this->session->userdata('group_id')==1){ ?>
		<td><?php echo ucfirst($c['doctor_name']); ?><br><small>(<?php echo 'Doctor'; ?>)</small></td>
		<?php } ?>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
		    <a href="<?php echo site_url('doctor/lead/detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
			<?php if($c['status']=='active'){ ?>
			<a href="<?php echo site_url('doctor/lead/edit/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-edit"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of appointment//-->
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
</script>
