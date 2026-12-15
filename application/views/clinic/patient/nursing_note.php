<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th width="150">Patient</th>
		<th width="130">ON Examination</th>
		<th>Vitals</th>
		<th>Therapy</th>
		<th>Meal</th>
		<th>Medication</th>
		<th>Doctor Round</th>
		<th>Current Status</th>
		<th>New Order</th>
		<th>Handover to</th>
		<th>Created At</th>
		 <th>Action</th> 
    </tr>
</thead>
<tbody>		
	<?php  
	 $this->CI->load->model('Nurse_model');
	 $dataNote = $this->CI->Nurse_model->get_nursing_note($patient['id']);
	 $sr=1;
	foreach($dataNote as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['patient_from']; ?></td>
		<td><?php echo $c['on_examination']; ?></td>
		<td><?php echo $c['vitals']; ?></td>
		<td><?php echo $c['therapy']; ?></td>
		<td><?php echo $c['meals']; ?></td>
		<td><?php echo $c['medication']; ?></td>
		<td><?php echo $c['doctor_round']; ?></td>
		<td><?php echo $c['current_status']; ?></td>
		<td><?php echo $c['new_order']; ?></td>
		<td><?php echo $c['handover_to']; ?></td>		 
		<td>
		  <?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?>
		</td>	
        <td><a href="<?php echo site_url('clinic/patient/nursing_note_edit/'.$c['id']); ?>" class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-edit"></i></a></td>		 
    </tr>
	<?php $sr++; } ?>
</tbody>	
</table>
<!--End of Data display of branch//--> 
			