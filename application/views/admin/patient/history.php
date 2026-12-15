<?php
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
if(empty($dischargeArr)){
?>
<a  href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php 
}else{ ?>
<a  href="<?php echo site_url('admin/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php } ?>

<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
  <div class="padding_10 float_right">
    <button type="button" class="btn btn-info" id="show_hidden_form">Add Patient History</button>
  </div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
<?php  
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('admin/patient/history/'.$patient['id'],array("class"=>"form-horizontal")); ?>
 <div class="card">
  <div class="card-body"> 
 <h5 class="font-20 mt-15 mb-1">Add Patient History</h5>  
   <div class="row">		
    <div class="col-md-6">   
        <div class="form-group"> 
           <label for="chief_complaint" class="col-md-8 control-label">Chief Complaint</label> 
          <div class="col-md-10"> 
         <textarea name="chief_complaint" class="form-control" id="chief_complaint" required></textarea>
         </div> 
        </div>
		 <div class="form-group"> 
          <label for="associated_complaint" class="col-md-8 control-label">Associated Complaint</label> 
          <div class="col-md-10"> 
         <textarea name="associated_complaint" class="form-control" id="associated_complaint" required></textarea>
         </div> 
        </div>   
        <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">General H/O</label> 
          <div class="col-md-10"> 
         <textarea name="general_ho" class="form-control" id="general_ho" required></textarea>
         </div> 
        </div> 
		 <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">Stress</label> 
          <div class="col-md-10"> 
         <input type="text" name="stress" class="form-control" id="stress">
         </div> 
        </div> 
		 <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">Bowel</label> 
          <div class="col-md-10"> 
         <input type="text" name="bowel" class="form-control" id="bowel">
         </div> 
        </div>
        <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">Appetite</label> 
          <div class="col-md-10"> 
         <input type="text" name="appetate" class="form-control" id="appetate"> 
         </div> 
        </div>		
		</div>
		<div class="col-md-6"> 		
		 <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">Micturition</label> 
          <div class="col-md-10"> 
         <input type="text" name="micturition" class="form-control" id="micturition">
         </div> 
        </div>
		 <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">Sleep</label> 
          <div class="col-md-10"> 
         <input type="text" name="sleep" class="form-control" id="sleep">
         </div> 
        </div>
		 <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">Medicine History</label> 
          <div class="col-md-10"> 
         <textarea name="medicine_history" class="form-control" id="medicine_history"></textarea>
         </div> 
        </div>
		<?php if($patient['gender']=='Female') { ?>
		 <div class="form-group"> 
          <label for="general_ho" class="col-md-8 control-label">M/C</label> 
          <div class="col-md-10"> 
         <input type="text" name="female_mc" class="form-control" id="female_mc">
         </div> 
        </div>
		<?php } ?>			
		 <div class="form-group"> 
          <label for="diagnose" class="col-md-8 control-label">Diagnose</label> 
          <div class="col-md-10"> 
         <input type="text" name="diagnose" class="form-control" id="diagnose">
         </div> 
        </div>
		 <div class="form-group"> 
          <label for="k_c_o" class="col-md-8 control-label">K/C/O</label> 
          <div class="col-md-10"> 
         <input type="text" name="k_c_o" class="form-control" id="k_c_o">
         </div> 
        </div>
		 <div class="form-group"> 
          <label for="gyne_obs" class="col-md-8 control-label">Gyne/obs</label> 
          <div class="col-md-10"> 
         <input type="text" name="gyne_obs" class="form-control" id="gyne_obs">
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
</div>	
		<?php echo form_close(); ?>
    </div>
	
	
<!--Data display of branch-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>Chief Complaint</th>
		<th>Associated Complaint</th>
		<th>General H/O</th>
		<th>Stress</th>
		<th>Bowel</th>
		<th>Appetate</th>
		<th>Micturition</th>
		<th>Sleep</th>
		<th>Medicine History</th>
		<th>Diagnose</th>
		<th>K/C/O</th>
		<th>Gyne/obs</th>
		<?php if($patient['gender']=='Female') { echo '<th>M/C</th>'; } ?>		
		<th>Date</th>	
    </tr>
</thead>
<tbody>	
	<?php 
	 $this->CI->load->model('Appointment_model');
	 $dataHistory = $this->CI->Appointment_model->get_patient_history($patient['uhid']);
	foreach($dataHistory as $c){ ?>
    <tr>
	 <td><?php echo $c['chief_complaint']; ?></td>
	 <td><?php echo $c['associated_complaint']; ?></td>
	 <td><?php echo $c['general_ho']; ?></td>
	 <td><?php echo $c['stress']; ?></td>
	 <td><?php echo $c['bowel']; ?></td>
	 <td><?php echo $c['appetate']; ?></td>
	 <td><?php echo $c['micturition']; ?></td>
	 <td><?php echo $c['sleep']; ?></td>
	 <td><?php echo $c['medicine_history']; ?></td>
	 <td><?php echo $c['diagnose']; ?></td>
	 <td><?php echo $c['k_c_o']; ?></td>
	 <td><?php echo $c['gyne_obs']; ?></td>
	 <?php if($patient['gender']=='Female') { ?>
	 <td><?php echo $c['female_mc']; ?></td>
	 <?php } ?>	
	 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
    </tr>
	<?php } ?>
</tbody>	
</table>
<!--End of Data display of history//--> 
<!--End of No data//-->
<script>
$('.select_search').select2();
</script>			