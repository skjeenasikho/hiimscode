<a href="<?php echo base_url('/homecontroller/display_therapy_schedule') ?>" class="btn btn-info">Back</a>

<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
	
		<th>UHID</th>
		<th>Patient</th>
		<th>Thearapy</th>
		<th>Service Price</th>
		<th>Timeslot</th>
	    <th>Status</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	  $this->CI->load->model('Payment_model');
	  foreach($getTherapistbyIdd as $c){
	    $name = $this->CI->Dashboard_model->getPatieintData($c['uhid']);
	  ?>
	    
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $name['patient']; ?></td>
		<td><?php echo $c['service_name'];; ?></td>
		<td><?php echo $c['service_price']; ?></td>
		<td><?php echo $c['time_slot']; ?></td>
		<td><?php echo $c['status']; ?></td>
	
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>