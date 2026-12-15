<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment'); ?></h5>
 <div style="clear:both;"></div>    
<!--Data display of appointment-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Token</th>
		<th>Doctor</th>
		<th>App Date</th>
		<th>App Time</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>Type</th>
		<th>City</th>
		<th>State</th>
		<th>Created At</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>	
	<?php $sr=1;
	  foreach($appointment as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><a href="<?php echo site_url('admin/appointment/details/'.$c['id']); ?>"  target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>
		<td><?php echo $c['patient']; ?></td>
		<td><?php echo $c['token']; ?></td>
		<td><?php echo $c['doctor_name'];?></td>
		<td><?php echo date("d-m-Y", strtotime($c['date_app'])); ?></td>
		<td><?php echo $c['time_slot']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['age']; ?></td>
		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['patient_type']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>  <a href="<?php echo site_url('clinic/appointment/details/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
              <a href="<?php echo site_url('clinic/appointment/save/'.$c['id']); ?>" target="_blank" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a>
			  <?php  if($c['date_app']==date('Y-m-d')){ ?>
			  <a href="<?php echo site_url('clinic/registration/appointment/'.$c['id']); ?>" target="_blank" class="action-icon" title="Print Invoice & Prescription Pad"> <i class="zmdi zmdi-file"></i></a>
			  <?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of appointment//--> 
 			
