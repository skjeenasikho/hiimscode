<a href="<?php echo site_url('clinic/appointment/bill/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back to Bill</a>
<?php 
$userGroupID=$this->session->userdata('group_id');
if($userGroupID==13 || $userGroupID==14 || $userGroupID==16){
?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Service</button>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
<?php 
   $groupId=$this->session->userdata('group_id');
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('clinic/appointment/service_list/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="patient_branch_id" id="patient_branch_id" value="<?php echo $patient['branch_id']; ?>">
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-15 mb-1">Add Service</h5>  
        <div class="form-group"> 
           <label for="service_therapy_category" class="col-md-8 control-label">Service Category</label> 
          <div class="col-md-10"> 
		   <?php 
			   $this->CI->load->model('Therapy_model');
			    $serviceDataArr = $this->CI->Therapy_model->get_service_category_list($patient['branch_id']);
			  ?>
			  <select name="service_subcategory"  id="service_therapy_category"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($serviceDataArr);$i++){ 
				 if($serviceDataArr[$i]['category']=='CONSULTANCY'){  
				?> 
				 <option value="<?=$serviceDataArr[$i]['category']?>"><?=$serviceDataArr[$i]['category']?></option> 
				<?php 
				 } }
				?> 
			  </select>
	     </div> 
           </div>
		    <div class="form-group"> 
           <label for="therapy_id" class="col-md-8 control-label">Services</label> 
          <div class="col-md-10"> 
          <select name="service_id"  id="therapy_id"  class="form-control select_search select2-selection__rendered" required> 
            <option value="">--Select--</option> 
	      </select> 
         </div> 
           </div>
		 <div class="form-group"> 
           <label for="total_therapy" class="col-md-8 control-label">No of Service</label> 
          <div class="col-md-10"> 
          <select name="total_service"  id="total_therapy"  class="form-control" required> 
            <option value="">--Select--</option>
            <?php
			for($i=1;$i<=10;$i++){
             echo '<option value="'.$i.'">'.$i.'</option>';
			}
           ?>						
          </select> 
         </div> 
           </div>
		  
  </div>
       <div class="col-md-6 mt-5"> 
	      <div class="form-group"> 
          <label for="doctor_id" class="col-md-8 control-label">Doctor</label> 
          <div class="col-md-10"> 
		  <?php 
			   $this->CI->load->model('Doctor_model');
			    $dataArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']);
			  ?>
			  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($patient['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
           </div> 
          </div> 
	   
		
	   <div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="3"></textarea> 
          </div> 
           </div>	
	   </div>
    </div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
  </div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>#</th>
		<th>Service</th>
		<th>Category</th>
		<th>Doctor</th>
		<th>Price</th>
		<th>Status</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  $this->CI->load->model('Therapy_model');
	  $dataTherapy = $this->CI->Therapy_model->get_opd_patient_service_single_list($patient['id']);
	  //print_r(dataDiet); die;
	  foreach($dataTherapy as $c){ ?>
    <tr>
	    <td><?php echo $srno; ?></td>
		<td><?php echo $c['service_name'];?> </td>
		<td><?php echo ucfirst($c['service_subcategory']); ?></td>
		<td><?php
		   $this->CI->load->model('Doctor_model');
		   $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'];?>
		</td>
		<td><?php echo ucfirst($c['service_price']); ?></td>
		<td><span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td>
		<a href="<?php echo site_url('clinic/appointment/service_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
		<a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('clinic/appointment/service_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
	    </td>		
    </tr>
	<?php $srno++; } ?>
</table>
<!--End of Data display of branch//--> 

<?php include('therapy_completed_modal.php'); ?>
<?php include('confirm_delete_modal.php'); ?>

<script>
$('.select_search').select2();

$(".datepicker" ).datepicker({
dateFormat: "yy-mm-dd", 
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});
	
function therapy_delete(id){
		 var href = $('#'+id).attr('href');
		 $('#dataConfirmOK').attr('href', href);
		 $('#dataConfirmModal').modal({show:true});
		return true;
	}
</script>