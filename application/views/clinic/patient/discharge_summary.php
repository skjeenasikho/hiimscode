<a  href="<?php echo site_url('clinic/patient/discharge_list'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<?php if($patient['status']=='completed'){ ?>
<div class="padding_10 float_right">
<a  href="<?php echo site_url('clinic/patient/export_summary/'.$patient['patient_id']); ?>" class="btn btn-info" target="_blank"><i class="align-right"></i> Print Summary</a>
</div>
<?php } ?>
<h5 class="font-20 mt-15 mb-1">Dischage Summary</h5>
<div class="clearfix"></div>
<div class="padding_10">
<?php  
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['registration_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['registration_date'])); ?></span>
</div>
<div class="card">
   <div class="card-body">  
       <div class="form-group"> 
          <label for="investigation" class="col-md-8 control-label font-weight-bold">Remark</label>
         <div class="col-md-8"> 		  
         <?php echo  $patient['remark']; ?>
        </div> 
       </div>
	    <div class="form-group"> 
          <label for="investigation" class="col-md-8 control-label font-weight-bold">Investigation</label>
         <div class="col-md-8"> 		  
          <?php echo  $patient['investigation']; ?>
          </div> 
           </div>
    <div class="form-group"> 
          <label for="panchkarma_procedure" class="col-md-8 control-label font-weight-bold">Panchkarma Procedure</label> 
          <div class="col-md-8"> 
          <?php echo $patient['panchkarma_procedure']; ?>
          </div> 
           </div>
    <div class="form-group"> 
          <label for="diagnose_treatment" class="col-md-8 control-label font-weight-bold">Diagnose Treatment</label> 
          <div class="col-md-8"> 
          <?php echo $patient['diagnose_treatment']; ?>
          </div> 
           </div>
    <div class="form-group"> 
          <label for="diet_advise" class="col-md-8 control-label font-weight-bold">Diet Advise</label> 
          <div class="col-md-8"> 
           <?php echo $patient['diet_advise']; ?>
          </div> 
           </div>
	<div class="form-group"> 
          <label for="follow_up" class="col-md-8 control-label font-weight-bold">Follow up</label> 
          <div class="col-md-8"> 
           <?php echo $patient['follow_up']; ?>
          </div> 
           </div>
    <div class="form-group"> 
          <label for="discharge_remark" class="col-md-8 control-label font-weight-bold">Doctor Remark DAMA/LAMA/DOPR <span class="small">(Condition at time of discharge)</span></label> 
          <div class="col-md-8"> 
           <?php echo $patient['discharge_remark']; ?>
          </div> 
           </div> 
 <div class="form-group"> 
          <label for="discharge_remark" class="col-md-8 control-label font-weight-bold">Dischage Date</label> 
          <div class="col-md-8"> 
           <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?>
          </div> 
           </div> 		   
     </div>
</div>

			