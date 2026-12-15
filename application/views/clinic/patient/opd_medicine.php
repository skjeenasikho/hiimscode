<a  href="<?php echo site_url('clinic/patient/opd_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="card">
 <div class="card-body">  
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th>By Doctor</th>
		<th>Dosage</th>
		<th>Frequency</th>
		<th>Days</th>
		<th>Remark</th>
		<th>Status</th>
		<th>Date</th>
    </tr>
	<?php 
	 $this->CI->load->model('Medicine_model');
	 $dataMedicine = $this->CI->Medicine_model->get_opd_patient_medicine_list($patient['id']);
	foreach($dataMedicine as $c){ ?>
    <tr>
	    <td><?php 
		  $this->CI->load->model('Medicine_model');
		  $medicineArr = $this->CI->Medicine_model->get_medicine($c['medicine_id']);
		  echo $medicineArr['name'];
			?>
	 </td>
		<td><?php 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
		  ?>
	 </td>		
	 <td><?php echo $c['dosage']; ?></td>
	 <td><?php echo $c['frequency']; ?></td>
	 <td><?php echo $c['days']; ?></td>
	<td><?php echo $c['remark']; ?></td>
	<td><?php echo ucfirst($c['status']); ?></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
    </tr>
	<?php } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataMedicine)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
</div>
</div>



<!--End of No data//-->
			