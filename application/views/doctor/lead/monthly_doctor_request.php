<div class="padding_10">
	<a href="<?php echo site_url('doctor'); ?>" class="btn btn-success float_right">Back</a>
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo date('F').' Request'; ?></h5>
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
