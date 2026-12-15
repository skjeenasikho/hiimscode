<div class="padding_10">
  <a href="<?php echo site_url('doctor/lead/confirmed_doctor_request'); ?>" class="btn btn-success float_right">Refresh</a>
  <a href="<?php echo site_url('doctor'); ?>" class="btn btn-success float_right mr-3">Back</a>
</div>
<h5 class="font-20 mt-15 mb-1">Clinic Visited</h5>
<div style="clear:both;"></div>
 <!--Action-->
<div class="mb-15">
	<?php echo form_open_multipart('doctor/lead/confirm_doctor_search/',array("class"=>"form-horizontal")); ?>
	  <div  class="float_left">
		 <ul class="left-side-navbar d-flex align-items-center">
			<li>
			   <label class="label-3">UHID</label> <input name="uhid" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static textbox-d " >
			</li>
			<li>
			   <label class="label-3">Name</label> <input name="name" type="text" value="<?php echo $this->input->post('name'); ?>" autocomplete="off" class="form-control-static textbox-d " >
			</li>
			<li>
			  <label class="label-4" > Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static textbox-d ">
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
	<?php $sr=1;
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
		<td><?php echo $c['uhid']; ?></td>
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
