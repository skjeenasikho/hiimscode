<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Search Patient'); ?></h5>
<div style="clear:both;"></div>
<!--Data display of branch-->
<?php $branchId=$this->session->userdata('login_branch');
$UserGroupID = $this->session->userdata('group_id');
// echo "Group: ".$UserGroupID; ?>
<?php if(!empty($patientDetail)){
  // print('<pre>');
  // print_r($patientDetail);
  // print('</pre>');
   ?>
<table class="table table-striped table-bordered">
    <tr>
		<th>UHID</th>
		<th>Patient ID</th>
		<th>Name</th>
		<th>Branch</th>
		<th>Doctor</th>
		<th>Contact Number</th>
		<th>Type</th>
		<th>Status</th>
		<th>Date</th>
		<th>Action</th>
    </tr>
	<?php  //print_r($patientDetail);
     $ci =& get_instance();
     $ci->load->database();
     $ci->load->model('Search_model');
     // $this->CI->load->model('Search_model');
     foreach($patientDetail as $regPatient){
      $uhid=$regPatient['uhid'];
	  $dataAppointment = $ci->Search_model->get_patient_appointment_by_uhid_for_team_search($uhid);
	  if(!empty($dataAppointment)){
	  foreach($dataAppointment as $appointment){
	  ?>
    <tr>
		<td><?php echo $appointment['uhid']; ?> </td>
		<td><?php echo $appointment['id']; ?> </td>
		<td><?php echo ucfirst($regPatient['patient']); ?></td>
		<td><?php echo ucfirst($appointment['branch_name']); ?></td>
		<td><?php echo ucfirst($appointment['doctor_name']); ?></td>
		<td><?php echo  "XXXXX".substr($regPatient['contact_number'], 5, 12); ?></td>
		<td>OPD</td>
		<td><?php echo $appointment['status']; ?></td>
		<td><?php echo $appointment['date_app']; ?></td>
		<td><?php if($appointment['status']=='active'){ ?>
		     <a href="<?php echo site_url('team/appointment/search_details/'.$appointment['id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
		     <?php } ?>
			 </td>
    </tr>
	  <?php }  }
	  $dataPatient = $this->CI->Search_model->get_patient_by_uhid_for_team_search($uhid);
	  if(!empty($dataPatient)){
	  foreach($dataPatient as $patient){
	  ?>
    <tr>
		<td><?php echo $patient['uhid']; ?></td>
		<td><?php echo $patient['id']; ?></td>
		<td><?php echo ucfirst($regPatient['patient']); ?></td>
		<td><?php echo ucfirst($patient['branch_name']); ?></td>
		<td><?php echo ucfirst($patient['doctor_name']); ?></td>
		<td><?php echo $regPatient['contact_number']; ?></td>
		<td><?php echo strtoupper($patient['type']); ?></td>
		<td><?php echo $patient['status']; ?></td>
		<td><?php echo date("Y-m-d", strtotime($patient['created_at'])); ?></td>
		<td> <?php if($patient['status']=='active'){ ?>
		     <a href="<?php echo site_url('team/patient/details/'.$patient['id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
		     <?php } ?>
			 </td>
    </tr>
	  <?php
	    $dataDisPatient = $this->CI->Search_model->get_discharge_patient($patient['id']);
        if(!empty($dataDisPatient)){
		foreach($dataDisPatient as $disPatient){ ?>
		  <tr>
			<td><?php echo $patient['uhid']; ?></td>
			<td><?php echo $disPatient['patient_id']; ?></td>
			<td><?php echo ucfirst($regPatient['patient']); ?></td>
			<td><?php echo ucfirst($patient['branch_name']); ?></td>
			<td><?php echo ucfirst($patient['doctor_name']); ?></td>
			<td><?php echo $regPatient['contact_number']; ?></td>
			<td><?php echo strtoupper($patient['type']); ?></td>
			<td>DISCHARGE</td>
			<td><?php echo date("Y-m-d", strtotime($disPatient['created_at'])); ?></td>
			<td><a href="<?php echo site_url('team/patient/discharge_details/'.$disPatient['patient_id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a></td>
         </tr>
		<?php }
		 }
	   }
	  }
	  } ?>
</table>
<?php }else{ echo '<div align="center"><h5>Data is not exists</h5></div>'; } ?>
<!--End of Data display of branch//-->
