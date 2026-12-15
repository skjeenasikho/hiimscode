<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Diet</button>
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
		<th>#</th>
		<th>Diet</th>
		<th>Doctor</th>
		<th>remark</th>
		<th>Date</th>
    </tr>
		 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('clinic/patient/diet/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	   <td></td>
	    <td>
		   <?php 
             $this->CI->load->model('Diet_model'); 
             $dietArr = $this->CI->Diet_model->get_branch_diet($patient['branch_id']); 
	      ?> 
          <select name="diet_id"  id="diet_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dietArr);$i++) 
             {  
            ?> 
            <option value="<?=$dietArr[$i]['id']?>"><?=ucfirst($dietArr[$i]['diet'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
	
        </td>
		<td>
		   <?php 
             $this->CI->load->model('Doctor_model'); 
             $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']); 
	      ?> 
          <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
            <option value="">--Select--</option> 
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
		
		
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  $srno=1;
	  $this->CI->load->model('Diet_model');
	  $dataDiet = $this->CI->Diet_model->get_patient_diet($patient['id']);
	  //print_r(dataDiet); die;
	  foreach($dataDiet as $c){ ?>
    <tr>
	    <td><?php echo $srno; ?></td>
		<td><?php
		   $this->CI->load->model('Diet_model');
		   $dietArr = $this->CI->Diet_model->get_diet($c['diet_id']);
		   echo $dietArr['diet'];?>
		</td>
		<td><?php
		   $this->CI->load->model('Doctor_model');
		   $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'];?>
		</td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
    </tr>
	<?php $srno++; } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataDiet)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
			