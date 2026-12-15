<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Revisit</button>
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
<table class="table table-striped table-bordered">
    <tr>
		<th>Doctor</th>
		<th>Date</th>
		<th>Time</th>
		<th>remark</th>
		<th>Date</th>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('clinic/patient/revisit/'.$patient['id'],array("class"=>"form-horizontal")); ?>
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
				 <option value="<?=$doctorArr[$i]['id']?>"><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
        </td>
		<td><input type="text" name="revisit_date"  id="revisit_date"  value="" class="form-control-static datepicker" required> </td>
		<td><input type="text" name="revisit_time" value="" class="form-control" id="revisit_time" required> </td>
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Patient_model');
	 $dataVisit = $this->CI->Patient_model->get_patient_revisit($patient['id']);
	foreach($dataVisit as $c){ ?>
    <tr>
	   <td><?php 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
		  ?>
	 </td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['revisit_date']));  ?> </td>
		<td><?php echo $c['revisit_time']; ?> </td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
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
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		minDate:0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
</script>  			
			