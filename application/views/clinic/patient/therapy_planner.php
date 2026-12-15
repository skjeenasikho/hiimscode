<style>
    .form-control-static {
  width: 85%;
}
</style>
<a href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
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
   $this->CI->load->model('Therapy_model');
   $prescribedArr = $this->CI->Therapy_model->get_therapy_prescribed($patient['id'],$patient['uhid']);
   if(empty($prescribedArr)){
   ?>
			 <?php echo form_open_multipart('clinic/patient/therapy_planner/'.$patient['id'],array("class"=>"form-horizontal")); ?>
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
				<td><a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('clinic/patient/therapy_prescribed_delete/'.$c['id']); ?>" onClick="prescribed_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a> 
				<a href="#" qty="<?= $c['qty'] ?>" name="<?=$c['therapy_name'];?>" thId="<?= $c['id']; ?>" class="action-icon edit-therapy" data-toggle="modal" data-target="#clickPrescribedDayEditModal" title="Edit Prescribed"> <i class="zmdi zmdi-edit"></i></a>
			 </td>
			</tr>
			<?php $srno++; } ?>
		<tr><td colspan="4" class="text-right">Total</td><td><?php echo $totalPrice; ?></td></tr>
		</table>
		<!--End of Data display of branch//--> 
       <a href="#" class="text-danger" data-toggle="modal" data-target="#clickPrescribedModal" title="Add Prescribed">+ Add Prescribed</a>
	  
	   <?php if(!empty($plannerArr)){ ?>
	   <br><br><a href="#" class="text-danger" data-toggle="modal" data-target="#clickTherapyAttachmentModal" title="Add Attachment">+ Add Attachment</a><br>
	   	<?php if(!empty($prescribedArr)){
				 $attachmentArray=unserialize($prescribedArr['attachment']);
				 foreach($attachmentArray as $attachment){
				     $extension = pathinfo($attachment, PATHINFO_EXTENSION);
					 if($extension=='pdf'){
						 echo '<a href="'.base_url().'public/'.$attachment.'" target="_blank" class="picture_50x50 m-1"><i class="fa fa-file-pdf-o" style="font-size:34px; color:red"></i></a>';
					 }else{	
				        echo '<a href="'.base_url().'public/'.$attachment.'" target="_blank"><img src="'.base_url().'public/'.$attachment.'" class="m-1 img_patient_document" style="width:120px; border:1px solid; padding:5px;"></a>';
					 }
					  echo form_open_multipart('clinic/patient/therapy_attachment_delete/'.$prescribedArr['id'],array("class"=>"form-horizontal","onsubmit"=>"return confirm('Do you really want to delete this attachment?');") ); 
					  echo '<input type="hidden" name="therapy_attachment" value="'.$attachment.'">';
					  echo '<input type="submit" class="p-1" title="delete" value="delete">';
					  echo form_close();
					 
					 
				 }
			 }
	  } ?>
	  <?php } ?>
  	</div>
	</div>

<?php include('therapy_prescribed_modal.php'); ?>	
<?php include('therapy_prescribed_edit_modal.php'); ?>
<?php include('therapy_prescribed_day_edit_modal.php'); ?>
<?php include('confirm_delete_modal.php'); ?>
<?php include('therapy_attachment_modal.php'); ?>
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

	$(document).on('click', '.edit-therapy', function(){
		let qty = $(this).attr('qty');
		let name = $(this).attr('name');
		let thId = $(this).attr('thId');
		$('#clickPrescribedDayEditModal').find('.name').html(name);
		$('#clickPrescribedDayEditModal').find('#qty').val(qty);
		$('#clickPrescribedDayEditModal').find('input[name=id]').val(thId);
	})
	
$('.select_search').select2();		
</script>