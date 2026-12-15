<a  href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add doctor visit</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered patient_vitals">
    <tr>
		<th width="150">Doctor</th>
		<th width="130">Nurse</th>
		<th>BP</th>
		<th>Sugar</th>
		<th>Pulse</th>
		<th>spo2</th>
		<th>Temp</th>
		<th>R/R</th>
		<th>Abdominal Girth</th>
		<th>Pain Scoring</th>
		<th>Motion History</th>
		<th>Intake</th>
		<th>Output</th>
		<th>remark</th>
		<th>Date</th>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('doctor/patient/doctor_visit/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	   <input type="hidden" name="branch_id" class="form-control" id="beds_branch_id" value="<?=$patient['branch_id'];?>">   
	    <td>
		   <?php
		     $this->CI->load->model('Doctor_model');
			 $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']); 
				?>
          <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select doctor--</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				 <option value="<?=$doctorArr[$i]['id']?>" <?php if($doctorArr[$i]['id']==$patient['doctor_id']){ echo "selected"; } ?>><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
        </td>
		<td>
		  <?php 
			    $this->CI->load->model('Nurse_model');
			    $dataArr = $this->CI->Nurse_model->get_branch_nurse($patient['branch_id']);
			  ?>
			  <select name="room_attendant_id"  id="room_attendant_id"  class="form-control"> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>"><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
        </td>
		
		<td><input type="text" name="bp" class="form-control" id="bp"></td>
		<td><input type="text" name="sugar" class="form-control" id="sugar"></td>
		<td><input type="text" name="pulse" class="form-control" id="pulse"></td>
		<td><input type="text" name="spo2" class="form-control" id="spo2"></td>
		<td><input type="text" name="temperature" class="form-control" id="temperature"></td>
		<td><input type="text" name="r_r" class="form-control" id="r_r"></td>
		<td><input type="text" name="abdominal_girth" class="form-control" id="abdominal_girth"></td>
		<td><input type="text" name="pain_scoring" class="form-control" id="pain_scoring"></td>
		<td><input type="text" name="motion_history" class="form-control" id="motion_history"></td>
		<td><input type="text" name="intake" class="form-control" id="intake"></td>
		<td><input type="text" name="output" class="form-control" id="output"></td>		
		<td><textarea name="remark" class="form-control" id="remark"></textarea></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Doctor_model');
	 $dataVisit = $this->CI->Doctor_model->get_patient_doctor_visit($patient['id']);
	foreach($dataVisit as $c){ ?>
    <tr>
	   <td><?php 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
		  ?>
	 </td>
		<td>
		<?php 
		 $nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
		 echo $nurseArr['name'] ? $nurseArr['name'] : 'N/A'; 
		 ?>
		 </td>
		 
		 <td><?php echo $c['bp']; ?></td>
		 <td><?php echo $c['sugar']; ?></td>
		 <td><?php echo $c['pulse']; ?></td>
		 <td><?php echo $c['spo2']; ?></td>
		 <td><?php echo $c['temperature']; ?></td>
		 <td><?php echo $c['r_r']; ?></td>
		 <td><?php echo $c['abdominal_girth']; ?></td>
		 <td><?php echo $c['pain_scoring']; ?></td>
		 <td><?php echo $c['motion_history']; ?></td>
		 <td><?php echo $c['intake']; ?></td>
		 <td><?php echo $c['output']; ?></td>
		 
		<td><?php echo $c['remark']; ?></td>
		<td style="position:relative;">
		  <a href="<?php echo site_url('doctor/patient/doctor_visit_edit/'.$c['id']); ?>" class="action-icon" title="edit" style="position:absolute;top:5px;left:5px;"> <i class="zmdi zmdi-edit"></i></a>
		  <span style="display:block; margin-top:32px;"><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></span> 
		 </td>		
    </tr>
	<?php } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataVisit)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
			