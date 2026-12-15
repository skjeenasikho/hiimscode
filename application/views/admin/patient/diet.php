<a  href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php  $getPatietnDiet = $this->CI->Diet_model->get_patient_diet($patient['id']); 
if(empty($getPatietnDiet)){ ?>
<div class="padding_10 float_right">
<?php echo form_open_multipart('admin/patient/diet/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="diagnosis" class="form-control" id="diagnosis" value="536">
<button type="submit" class="btn btn-success" onclick="return confirm('Do you really want to Update DIP diet?');">Add Dip Diet</button>
<?php echo form_close(); ?> 
</div>
<?php } ?>
<div class="padding_10 float_right">
<?php echo form_open_multipart('admin/patient/diet/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="diagnosis" class="form-control" id="diagnosis" value="<?=$patient['diagnosis'];?>">
<?php if(empty($getPatietnDiet)){ ?>
<button type="submit" class="btn btn-success" onclick="return confirm('Do you really want to Update patient diet?');">Add Diagnosis Diet</button>
<?php }else{ ?>
<button type="button" class="btn btn-success" id="add_diet" data-toggle="modal" data-target="#clickAddDietModal" title="Add Extra Day Diet"> Add Extra Diet</button>
<?php } ?>
<?php if($patient['room_service']=='yes'){ ?>
<div class="d-flex align-items-center mt-2">
	<div class="avatar"><span class="avatar-initial rounded-circle bg-green"><i class="icon_check"></i></span></div>
	<div><p class="font-14 mb-0 text-dark">Room Service</p></div>
</div>
<?php }else{ ?>
<div class="d-flex align-items-center mt-2">
	<div><p class="font-14 mb-0 text-dark">
	<input type="hidden" name="room_service" class="form-control" id="room_service" value="yes">
	<button type="submit" name="btnRoomService" class="btn btn-success" value="room_service" onclick="return confirm('Do you really want to add room service?');">Add Room Service</button></p></div>
</div>
<?php } ?>	
<?php echo form_close(); ?> 
</div>
<div class="clearfix"></div>
<div class="padding_10" style="line-height:26px;">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
    $this->CI->load->model('Diagnosis_model');
	if($patient['diagnosis']>0){
    $diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis($patient['diagnosis']);
    echo '<span class="mb-2"><b>Diagnosis: </b>'.$diagnosisArr['name'].'</b></span><br>';
	}
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<?php
 $this->CI->load->model('Diet_model');
 $dataDiet = $this->CI->Diet_model->get_patient_diet($patient['id']);
 $UserGroupID=$this->session->userdata('group_id');
 if(empty($dataDiet) && $UserGroupID==22){
?>
<button type="button" class="btn btn-success" id="update_diagnosis" data-toggle="modal" data-target="#clickUpdateDiagnosisModal" onclick="return confirm('Do you really want to Update patient Diagnosis?');">Change Diagnosis</button>
<?php } ?>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>#</th>
		<th>Diet Schedule</th>
		<th>Diet Details</th>
		<th>Instruction</th>
		<th>Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  foreach($dataDiet as $c){ ?>
    <tr>
	    <td><?php echo $srno; ?></td>
		<td><?php echo $c['diet_schedule']; ?></td>
		<td>
		<?php if(!empty($c['diet_detail'])){
		  $diet_detail=explode(',',$c['diet_detail']);
		    $this->CI->load->model('Diet_model'); 
             $categoryArr = $this->CI->Diet_model->get_diet_category_list();
             for($i=0;$i<count($categoryArr);$i++) 
             {  
		     $dietArr = $this->CI->Diet_model->get_diet_by_parent_id($categoryArr[$i]['id']); 
		    
			 if(!empty($dietArr)){
			      if(in_array($dietArr[0]["id"], $diet_detail)){  
			         echo "<b>".$categoryArr[$i]['diet']."</b>: ";
			      foreach($dietArr as $diet){
				   if(in_array($diet["id"], $diet_detail)){ 
			         echo $diet['diet'].', ';	
				     }
                  }
			   }
			 }	
	      } 
		}
        ?>
		</td>
		<td><?php echo $c['instruction']; ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['diet_date']));  ?> </td>	
        <td> <a href="<?php echo site_url('admin/patient/diet_save/'.$patient['id'].'-'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a></td>		
    </tr>
	<?php $srno++; } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php if(count($dataDiet)==0){ ?> 
	<div align="center"><h3>Data is not exists</h3></div>
<?php } ?>
<?php include('patient_add_diet_modal.php'); ?>
<?php include('patient_update_diagnosis_modal.php'); ?>
<!--JQuery-->
<?php 
$lastElement=end(array_values($dataDiet));
if($lastElement){
$getLastDate=$lastElement['diet_date'];
$lastDate = date('Y-m-d', strtotime($getLastDate . ' +1 day'));
}
?>
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		minDate: "<?=$lastDate?>",
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
</script>
<!--End of No data//-->
			