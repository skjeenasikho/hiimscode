<?php 
$this->CI->load->model('Patient_model');
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
if(empty($dischargeArr)){
?>
<a href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php 
}else{ ?>
<a  href="<?php echo site_url('admin/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php }
$userGroupID=$this->session->userdata('group_id');
$this->CI->load->model('Branch_model');
$branchArr = $this->CI->Branch_model->get_branch($patient['branch_id']);
if($branchArr['is_panel']=='no'){
echo  '<div align="center"><h4>No panel added in this branch</h4></div>';	
}else{	
?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Therapy</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('admin/patient/panel_therapy/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="patient_branch_id" id="patient_branch_id" value="<?php echo $patient['branch_id']; ?>">
<input type="hidden" name="therapy_type"  id="therapy_type"  class="form-control" value="paid"> 
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-15 mb-1">Add Therapy</h5>  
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
           <label for="therapy_category" class="col-md-8 control-label">Therapy Category</label> 
          <div class="col-md-10"> 
          <select name="therapy_category"  id="panel_therapy_category"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="panchkarma">Panchkarma</option> 
            <option value="naturopathy" disabled>Naturopathy</option> 
          </select> 
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="therapy_id" class="col-md-8 control-label">Therapy</label> 
          <div class="col-md-10"> 
          <select name="therapy_id"  id="therapy_id"  class="form-control select2-selection__rendered select_search" required> 
            <option value="">--Select--</option> 
	      </select> 
         </div> 
           </div>
		 <div class="form-group"> 
           <label for="total_therapy" class="col-md-8 control-label">No of Therapy/Naturopathy</label> 
          <div class="col-md-10"> 
          <select name="total_therapy"  id="total_therapy"  class="form-control" required> 
            <option value="">--Select--</option>
            <?php
			for($i=1;$i<=10;$i++){
             echo '<option value="'.$i.'">'.$i.'</option>';
			}
           ?>						
          </select> 
         </div> 
           </div>
		<div class="form-group">
           <div class="row mt-5">				
		  <div class="col-md-3"><label for="reistration_date" class="control-label">Created Date<span class="text-danger">*</span></label></div>
          <div class="col-md-6"><input type="text" name="registration_date"  id="registration_date"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" required>  </div>
		</div>
       </div>  
  </div>
       <div class="col-md-6 mt-5"> 
        <?php 
		     $loginUserID=$this->session->userdata('id');
             $this->CI->load->model('Users_model'); 
             $therapistManagerArr = $this->CI->Users_model->get_users_therapist_manager();
             if(count($therapistManagerArr)==0){
			  $therapistArr = $this->CI->Users_model->get_users_therapist();
			 }elseif(count($therapistManagerArr)==1){
			  $managerArr=$therapistManagerArr;	
			 }else{
              $therapistArr=$therapistManagerArr; 
			 }
            if(!empty($therapistArr)){  
	      ?> 
	     <div class="form-group mt-18"> 
          <label for="therapist_id" class="col-md-8 control-label">Therapist</label> 
          <div class="col-md-10"> 
		   <select name="therapist_id"  id="therapist_id"  class="form-control" required> 
            <option value="">--Select--</option> 
	        <?php 
             for($i=0;$i<count($therapistArr);$i++) 
             {  
            ?> 
            <option value="<?=$therapistArr[$i]['id']?>" <?php if($therapistArr[$i]['id']==$loginUserID) echo "selected";?>><?=ucfirst($therapistArr[$i]['name'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
          </div> 
        </div>
        <?php }else{ if(!empty($managerArr)){ ?> 
           <input type="hidden" name="therapist_id" class="form-control" id="therapist_id" value="<?php echo $managerArr[0]['id']; ?>" > 
         <?php } } ?>
	   <div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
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
		<th>Therapy</th>
		<th>Category</th>
		<th>Doctor</th>
		<th>Doctor Remark</th>
		<th>Therapist</th>		
		<th>Therapist Remark</th>
		<th>Status</th>
		<th>Therapy Date</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  $this->CI->load->model('Patient_model');
	  $dataTherapy = $this->CI->Patient_model->get_patient_therapy($patient['id'],'ipd');
	  //print_r(dataDiet); die;
	  foreach($dataTherapy as $c){ ?>
    <tr>
	    <td><?php echo $srno; ?></td>
		<td><?php echo $c['therapy_name'];?> </td>
		<td><?php echo ucfirst($c['therapy_category']); ?></td>
		<td><?php
		   $this->CI->load->model('Doctor_model');
		   $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'];?>
		</td>
		<td><?php echo $c['doctor_remark']; ?></td>
		<td><?php
		   $this->CI->load->model('Users_model');
		   $therapistArr = $this->CI->Users_model->get_users($c['therapist_id']);
		   echo $therapistArr['name'];?>
		 </td>				
		<td><?php echo $c['therapist_remark']; ?></td>
		<td><span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo $c['therapy_date'] ? date("d-m-Y", strtotime($c['therapy_date'])) : ''; ?> </td>	
		<td><?php echo date("d-m-Y", strtotime($c['created_at']));  ?> </td>
        <td>
		<?php  
		if($c['status']=='pending') { ?>
		   <?php if($userGroupID==7 || $userGroupID==9){ ?>
           <a href="#" class="action-icon" id="<?=$c['id']?>" data-toggle="modal" onClick="patientTherapyClick(this.id)" data-target="#clickTherapyModal" title="Complete"> <i class="zmdi zmdi-caret-right-circle"></i></a>
		   <a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('admin/patient/panel_therapy_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
		   <a href="<?php echo site_url('admin/patient/panel_therapy_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
	  <?php } } ?>
		
	    </td>		
    </tr>
	<?php $srno++; } ?>
</table>
<!--End of Data display of branch//--> 
<?php } ?>

<?php include('panel_therapy_completed_modal.php'); ?>
<?php include('confirm_delete_modal.php'); ?>

<script>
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
	
$('.select_search').select2();		
</script>