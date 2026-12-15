<a  href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Package</button>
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
		<th>Package</th>
		<th>Doctor</th>
		<th width="160px">Start Date</th>
		<th width="160px">End Date</th>
		<th>remark</th>
		<th>Created Date</th>
		<th>Status</th>
		<th>Action</th>
    </tr>
		 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('doctor/patient/package/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	     <td></td>
	    <td>
		   <?php 
             $this->CI->load->model('Package_model'); 
             $pkgArr = $this->CI->Package_model->get_branch_package($patient['branch_id']); 
	      ?> 
          <select name="package_id"  id="package_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($pkgArr);$i++) 
             {  
            ?> 
            <option value="<?=$pkgArr[$i]['id']?>"><?=ucfirst($pkgArr[$i]['package'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
	
        </td>
		<td>
		   <?php  $userData=$this->session->userdata; 
		     $this->CI->load->model('Doctor_model'); 
             $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']); 
	      ?> 
          <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($doctorArr);$i++) 
             {  
            ?> 
            <option value="<?=$doctorArr[$i]['id']?>" <?php if($userData['group_id']==3 && $userData['id']==$doctorArr[$i]['id']) echo "selected='selected'"; ?>><?=$doctorArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select> 
	
        </td>
		<td><input type="text" name="start_date"  id="start_date"  value="" class="form-control-static datepicker" required></td>
		<td><input type="text" name="end_date"  id="end_date"  value="" class="form-control-static end_datepicker" required></td>	
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	  $srno=1;
	  $this->CI->load->model('Package_model');
	  $dataPackage = $this->CI->Package_model->get_patient_package($patient['id']);
	  foreach($dataPackage as $c){ ?>
    <tr>
	  <td><?php echo $srno; ?> </td>
	  <td><?php echo $c['package_name'].' (Rs.'.$c['package_price'].')'; ?></td>
		<td><?php
		   $this->CI->load->model('Doctor_model');
		   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $dataArr['name'];?>
		</td>
		<td><?php  echo date("d-m-Y", strtotime($c['start_date'])); ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['end_date']));  ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
		<td><?php echo ucfirst($c['status']); ?></td>
        <td><a href="<?php echo site_url('doctor/patient/package_save/'.$c['id']); ?>" class="action-icon" title="Edit"><i class="zmdi zmdi-edit"></i></a>		
    </tr>
	<?php  $srno++; } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataPackage)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
<style>
.datepicker, .end_datepicker {width:120px; }
</style>
<script>
$( ".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',    	
});
      
   
$( ".end_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) <= new Date(startDate))
		{ 
	     alert("End Date nust be greater then start date"); 
		 $(".end_datepicker").val('');
		}
	 }	
}); 
</script>						


