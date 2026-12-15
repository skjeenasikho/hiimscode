<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Search Patient'); ?></h5>
<div style="clear:both;"></div> 
<!--Data display of branch--> 
<?php if(!empty($patientDetail)){ ?>      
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
	 $loginUserID=$this->session->userdata('id');
	 $userGroup=$this->session->userdata['group_id'];
     $this->CI->load->model('Search_model');
     foreach($patientDetail as $regPatient){ 
	  if(!empty($regPatient['uhid'])){
	   $uhid=$regPatient['uhid'];		 
	   $dataAppointment = $this->CI->Search_model->get_patient_appointment_by_uhid($uhid);
	  //pre($dataAppointment); die;
	  if(!empty($dataAppointment)){
	  foreach($dataAppointment as $appointment){
		$phoneNumber = $regPatient['contact_number'];
		$uhid = $appointment['uhid'];
	  ?>
    <tr>
		<td><?php echo $appointment['uhid']; ?> </td>
		<td><?php echo $appointment['id']; ?> </td>
		<td><?php echo ucfirst($regPatient['patient']); ?></td>
		<td><?php echo ucfirst($appointment['branch_name']); ?></td>
		<td><?php echo ucfirst($appointment['doctor_name']); ?></td>
		<td><?php echo  $loginUserID==509 ? $regPatient['contact_number'] : "XXXXX".substr($regPatient['contact_number'], 5, 12); ?></td>
		<td>OPD</td>
		<td><?php echo $appointment['status']; ?></td>
		<td><?php echo $appointment['date_app']; ?></td>
		<td><?php if($userGroup!=33){ 
			  if($appointment['status']=='active'){  ?>
		     <a href="<?php echo site_url('admin/appointment/details/'.$appointment['id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
		      <?php if (in_array($loginUserID, [509, 111, 1094, 2017, 2021])){ ?>
		      <a href="<?php echo site_url('admin/search/patient_panel/'.$appointment['id']); ?>?type=app" target="blank" class="action-icon"><i class="zmdi zmdi-pinterest"></i></a>
		      <a href="<?php echo site_url('admin/search/patient_app_change/'.$appointment['id']); ?>?type=app" target="blank" class="action-icon"><i class="zmdi zmdi-alarm-plus"></i></a>
		     <?php } 
			 	include APPPATH . "views/arogya/phoneChangeAccess.php";
			 ?>
		     <?php }else{ ?>
		     <a href="<?php echo site_url('admin/appointment/inactive_opd_details/'.$appointment['id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
		     <?php } } ?>
			 </td>
    </tr>
	  <?php }  } }
	  $dataPatient = $this->CI->Search_model->get_patient_by_uhid($uhid);
	  if(!empty($dataPatient)){
	  foreach($dataPatient as $patient){
		 $phoneNumber = $regPatient['contact_number'];
		 $uhid = $patient['uhid'];
	  ?>
    <tr>
		<td><?php echo $patient['uhid']; ?></td>
		<td><?php echo $patient['id']; ?></td>
		<td><?php echo ucfirst($regPatient['patient']); ?></td>
		<td><?php echo ucfirst($patient['branch_name']); ?></td>
		<td><?php echo ucfirst($patient['doctor_name']); ?></td>
		<td><?php echo  "XXXXX".substr($regPatient['contact_number'], 5, 12); ?></td>
		<td><?php echo strtoupper($patient['type']); ?></td>
		<td><?php echo $patient['status']; ?></td>
		<td><?php echo date("Y-m-d", strtotime($patient['created_at'])); ?></td>
		<td> <?php  if($userGroup!=33){
			 if($patient['status']=='active'){ ?>
		     <a href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
		      <?php if($loginUserID==509 || $loginUserID==1092 || $loginUserID==111 || $loginUserID==2017 || $loginUserID==2021){ ?>
		      <a href="<?php echo site_url('admin/search/patient_panel/'.$patient['id']); ?>?type=pat" target="blank" class="action-icon"><i class="zmdi zmdi-pinterest"></i></a>
		     <?php } 
			 	include APPPATH . "views/arogya/phoneChangeAccess.php";
			 ?>
		     <?php }else{ ?>
		     <a href="<?php echo site_url('admin/patient/inactive_details/'.$patient['id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
		     <?php } } ?>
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
			<td><?php echo  "XXXXX".substr($regPatient['contact_number'], 5, 12); ?></td>
			<td><?php echo strtoupper($patient['type']); ?></td>
			<td>DISCHARGE</td>
			<td><?php echo (!empty($disPatient['discharge_date']))? date("Y-m-d", strtotime($disPatient['discharge_date'])) :  date("Y-m-d", strtotime($disPatient['created_at'])); ?></td>
			<td>
				<?php  if($userGroup!=33){ ?>
					<a href="<?php echo site_url('admin/patient/discharge_details/'.$disPatient['patient_id']); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
				<?php } ?>
			</td>
         </tr>
		<?php }
		 }
	   }
	  }
	  } ?>
</table>
<?php }else{ echo '<div align="center"><h5>Data does not exists</h5></div>'; } ?>
<!--End of Data display of branch//-->  			
