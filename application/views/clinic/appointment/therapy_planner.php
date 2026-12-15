<a href="<?php echo site_url('clinic/appointment/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php 
$userGroupID=$this->session->userdata('group_id');  
?>
<div class="clearfix"></div>
<div class="padding_10">
<?php 
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="card">
 <div class="card-body">
<?php
   $this->CI->load->model('Appointment_model');
   $prescribedArr = $this->CI->Therapy_model->get_therapy_prescribed($patient['id'],$patient['uhid']);
   if(empty($prescribedArr)){
   ?>
			 <?php echo form_open_multipart('clinic/appointment/therapy_planner/'.$patient['id'],array("class"=>"form-horizontal")); ?>
			<input type="hidden" name="therapy_subscribe"  id="therapy_subscribe"  class="form-control" value="first">
			 <div class="row">		
				   <div class="col-md-4">
							<label for="therapy_start_date" class="control-label">Start Date<span class="text-danger">*</span></label><br>
							<input type="text" name="therapy_start_date"  id="therapy_start_date"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" required> 
						 </div>
				  <div class="col-md-4">
							<label for="registration_date" class="control-label">No of Days Prescribed<span class="text-danger">*</span></label><br>
							<input type="number" name="prescribed_day"  id="prescribed_day"  value="" min="1" max="99" class="form-control" required> 
						 </div>
				</div>
			   <div class="form-group">
				<div class="col-sm-offset-4 col-sm-8 mt-3">
					<button type="submit" class="btn btn-success">Save</button>
				</div>
			  </div>
			<?php echo form_close(); ?>
			<!--End of Form to save data//-->
			
   <?php }else{ ?>
			<div class="row">
          	<div class="col-md-4">
				<label for="therapy_start_date" class="control-label font-weight-bold">Start Date: </label> <?php echo $prescribedArr['start_date']; ?></div>
				<div class="col-md-4">
				<label for="registration_date" class="control-label font-weight-bold">No of Days Prescribed: </label> <?php echo $prescribedArr['prescribed_days']; ?> <br>
				</div>
				 <div class="col-md-1 table">
				  <a href="#" class="action-icon" data-toggle="modal" data-target="#clickPrescribedEditModal" title="Edit Prescribed"> <i class="zmdi zmdi-edit"></i></a> 
				</div>
			</div>	
   <?php 
   $plannerArr = $this->CI->Therapy_model->get_therapy_prescription_detail($patient['id'],$patient['uhid']);
   ?>
     <h5 class="font-20 mt-15 mb-1">PRESCRIBED DETAIL	</h5> 									
       <div class="clearfix"></div>
   <!--Data display of branch-->       
		<table class="table table-striped table-bordered" id="therapyPlanner">
			<tr>
				<th>#</th>
				<th>Therapy</th>
				<th>Days</th>
				<th>Per/Therapy</th>
				<th>Total</th>
				<th>Action</th>
			</tr>
			<?php  $srno=1;
			       $totalPrice=0;
			  foreach($plannerArr as $c){ ?>
			<tr>
				<td><?php echo $srno; ?></td>
				<td><?php echo $c['therapy_name'];?> </td>
				<td><?php echo ucfirst($c['qty']); ?></td>
				<td><?php echo $c['therapy_price']; ?></td>
				<td><?php $totalPrice+=$c['therapy_price']*$c['qty']; echo $c['therapy_price']*$c['qty']; ?></td>
				<td><a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('clinic/appointment/therapy_prescribed_delete/'.$c['id']); ?>" onClick="prescribed_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a> </td>
			</tr>
			<?php $srno++; } ?>
		<tr><td colspan="4" class="text-right">Total</td><td><?php echo $totalPrice; ?></td></tr>
		</table>
		<!--End of Data display of branch//--> 
       <a href="#" class="text-danger" data-toggle="modal" data-target="#clickPrescribedModal" title="Add Prescribed">+ Add Prescribed</a>
	   
	   <?php if(!empty($plannerArr)){ ?>
	   <h5 class="font-20 mt-15 mb-1">THERAPY PLAN	</h5> <small class="text-danger text-right">* once therapy save can not edit</small>
	   <div class="text-success text-center" id="msgPlannerAdded"></div>
	   <div class="clearfix"></div>
	 	   <!--Data display of branch-->       
		<table class="table table-striped table-bordered" id="therapyPlanner">
			<tr>
				<th>Day</th>
				<?php for($i=1; $i<=count($plannerArr); $i++){ ?>
				<th>Therapy <?=$i?></th>
				<?php } ?>
				<th>Therapist</th>
				<th>Doctor</th>
				<th>Date</th>
				<th>Save</th>
				<th>Action</th>
			</tr>
			<?php  
			  $this->CI->load->model('Therapy_model');
			  $therapyArr = $this->CI->Therapy_model->get_all_branch_therapy($patient['branch_id']);
			  $this->CI->load->model('Users_model'); 
			  $therapistArr = $this->CI->Users_model->get_users_therapist(); 
			  $this->CI->load->model('Doctor_model');
			  $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']);
			  $prescribedDays=$prescribedArr['prescribed_days'];
			  $startDate=$prescribedArr['start_date'];
			  for($i=1; $i<=$prescribedDays; $i++){ 
			  $plannerDeailArr = $this->CI->Therapy_model->get_therapy_planner_detail($patient['id'],$patient['uhid'],$i);
			  if(!empty($plannerDeailArr)){
			   $therapistId=$plannerDeailArr[0]['therapist_id'];
			   $therapyDate=$plannerDeailArr[0]['therapy_date'];
			   if($therapyDate=='0000-00-00'){
				$therapyDate='';   
			   }
			  }else{ $therapistId=0; $therapyDate=''; }
			  ?>
			  <?php echo form_open_multipart('clinic/appointment/therapy_planner/'.$patient['id'],array("class"=>"form-horizontal")); ?>
			  <input type="hidden" name="therapy_subscribe"  id="therapy_subscribe"  class="form-control" value="third">
			  <input type="hidden" name="subscribed_day"  id="subscribed_day<?=$i?>"  class="form-control" value="<?=$i?>"> 
			  <input type="hidden" name="patient_id"  id="patient_id"  class="form-control" value="<?=$patient['id']?>"> 
			  <input type="hidden" name="patient_uhid"  id="patient_uhid"  class="form-control" value="<?=$patient['uhid']?>"> 
			  <input type="hidden" name="perDayTherapy"  id="perDayTherapy_<?=$i?>"  class="form-control" value="<?=count($plannerArr)?>"> 
			  <tr>
				<td><?php echo $i; ?></td>
				<?php $zx=1; foreach($plannerArr as $c){ 
				   $thrpDetail=@$plannerDeailArr[$zx-1];
				?>
				<td style="max-width:120px;">
				<input type="hidden" name="therapy_number[]"  id="therapy_number"  class="form-control" value="<?=$zx?>">
				<div id="therapyIds_<?=$i?>">
				<select name="therapy_id[]"  id="therapy_id_<?=$i?>_<?=$zx?>"  class="form-control"> 
				  <option value="">--Select--</option> 
					<?php for($ei=0;$ei<count($therapyArr);$ei++){ ?> 
					 <option value="<?=$therapyArr[$ei]['id']?>" <?php if($therapyArr[$ei]['id']==$thrpDetail['therapy_id']) echo 'selected'; ?>><?=$therapyArr[$ei]['medicine_name']?></option> 
					<?php } ?> 
					</select>
					</div>
				 </td>
				<?php $zx++; } ?>
				<td> 
				  <select name="therapist_id"  id="therapist_id_<?=$i?>"  class="form-control" required> 
					<option value="">--Select--</option> 
					<?php for($ai=0;$ai<count($therapistArr);$ai++){ ?> 
					  <option value="<?=$therapistArr[$ai]['id']?>" <?php if($therapistArr[$ai]['id']==$therapistId) echo 'selected'; ?> ><?=ucfirst($therapistArr[$ai]['name'])?></option> 
					  <?php } ?> 
				     </select> 
				   </td>
				    <td>
					  <select name="doctor_id"  id="doctor_id_<?=$i?>"  class="form-control" required> 
						<option value="">--Select--</option> 
						<?php for($di=0;$di<count($doctorArr);$di++){ ?> 
						 <option value="<?=$doctorArr[$di]['id']?>" <?php if($doctorArr[$di]['id']==$patient['doctor_id']) echo 'selected'; ?> ><?=$doctorArr[$di]['name']?></option> 
						<?php 
						 } 
						?> 
					  </select>
				   </td>
				<td><?php 
				    $day=$i-1; 
					$scribDate=date('Y-m-d', strtotime($startDate. " + $day days"));  
				    $therapyDate=$plannerDeailArr[0]['therapy_date']; 
					$processDate= $therapyDate ? $therapyDate : $scribDate;
					$therapyStatus=$plannerDeailArr[0]['status']; 
					?>
				<input type="text" name="subscribed_date"  id="subscribed_date_<?=$i?>"  class="form-control-static datepicker input-d" value="<?=$therapyDate?>" required readonly>
				</td>
				<?php if(empty($plannerDeailArr)){ ?>
                <td>
                   	<div class="custom-control custom-checkbox text-center">
						<input type="checkbox" class="custom-control-input" id="<?=$i?>" value="check" onclick="therapyPlannerSave(this)">
						<label class="custom-control-label" for="<?=$i?>"></label>
						</div>
				 </td>
				 <td>
				 <button type="submit" id="<?=$i?>" class="mr-0 btn btn-sm btn-success float_left ml-3" onclick="return enableTherapy(this)">Proceed</button>
				</td>
				<?php }else{ ?>
				<td>
                   	<div class="custom-control custom-checkbox text-center">
						<input type="checkbox" class="custom-control-input" id="<?=$i?>" value="check"" checked disabled>
						<label class="custom-control-label" for="<?=$i?>"></label>
					</div>
				</td>
				 <td>
				 <?php if($therapyStatus=='pending'){ ?>
				 <button type="submit" id="<?=$i?>" class="mr-0 btn btn-sm btn-success float_left ml-3" onclick="return enableTherapy(this)">Proceed</button>
					<?php }else{ ?>
				 <button type="button" id="<?=$i?>" class="mr-0 btn btn-sm btn-warning float_left ml-3">Proceed</button>
					 <?php  } ?>
				</td>
				<?php } ?>
		     </tr>
			<?php echo form_close(); ?>
			<?php  } ?>
		</table>
		<!--End of Data display of branch//-->  
		   
		   
		   
	  <?php } ?>
	  <?php } ?>
  	</div>
	</div>

</head>
<body>
<?php include('therapy_prescribed_modal.php'); ?>
<?php include('therapy_prescribed_edit_modal.php'); ?>
<?php include('confirm_delete_modal.php'); ?>
<script>
function therapyPlannerSave(item){ 
var day = $(item).attr("id");
var patientId=$("#patient_id").val();
var patientUhid=$("#patient_uhid").val();
var therapistId=$("#therapist_id_"+day).val();
var doctorId=$("#doctor_id_"+day).val();
var subscribedDate=$("#subscribed_date_"+day).val();
var perDayTherapy=$("#perDayTherapy_"+day).val();
var subscribed_day=$("#subscribed_day"+day).val();
var therapy=[];
for(var i=1; i<=perDayTherapy; i++) { 
  var DayTherapy=$("#therapy_id_"+day+'_'+i).val();
  if(DayTherapy)
  therapy[i]=DayTherapy;
}
if(therapistId>0){
if(therapy.length>0){
 $.ajax({
		url: "<?php echo base_url('clinic/ajaxdata/add_therapy_to_planner') ?>",
		type: "post",
		dataType: "json",
		data: {day:day,patient_id:patientId,patient_uhid:patientUhid,therapist_id:therapistId,doctor_id:doctorId,therapy_ids:therapy,subscribed_date:subscribedDate, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
		success: function (response){ 
			 $('#msgPlannerAdded').html('therapy added to therapy planner');
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
}else{ alert('please select atleast one therapy'); 
     $("#"+subscribed_day).removeAttr('checked');
    }
}else{
 alert('please select therapist');
  $("#"+subscribed_day).removeAttr('checked');
  return false;
}

setTimeout(function(){
$("#msgPlannerAdded").html('');
},3000);	
	  
}

$(".datepicker" ).datepicker({
 dateFormat: "yy-mm-dd", 
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});

function enableTherapy(item) {
	var id = $(item).attr("id");
	var therapyDate=$("#subscribed_date_"+id).val();
	var perDayTherapy=$("#perDayTherapy_"+id).val();
	therapy=[];
	for(var i=1; i<=perDayTherapy; i++) { 
     var DayTherapy=$("#therapy_id_"+id+'_'+i).val();
      if(DayTherapy)
        therapy[i]=DayTherapy;
       }
	   //alert(therapy.length);
    if(therapy.length==0){	
	   alert('please select atleast one therapy');
	   return false;
    }
	if(therapyDate=='' || therapyDate=='0000-00-00'){
	   alert('please select therapy date to proceed');
	   return false;
	}
   if(therapy.length>0 && therapyDate!=''){
      if(confirm("Are you sure to proceed it")) {
		return true;
      }else{
	   return false;
	  }
    }	 
}

function prescribed_delete(id){
	 var href = $('#'+id).attr('href');
	  $('#dataConfirmOK').attr('href', href);
	  $('#dataConfirmModal').modal({show:true});
	 return true;
	}
	
//$('.select_search').select2();		
</script>