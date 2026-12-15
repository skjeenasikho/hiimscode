<a  href="<?php echo site_url('clinic/patient/therapy/'.$therapy['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1">Naturopathy Staff Sheet</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/patient/naturopathy_staff_sheet/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6">    
        <div class="form-group"> 
           <label for="patient_name" class="col-md-8 control-label">Patient</label> 
           <div class="col-md-10"> 
            <input type="text" name="patient_name" class="form-control" id="patient_name" value="<?php echo $therapy['patient_name']; ?>" disabled>
            </div> 
          </div>
	  </div>
      <div class="col-md-6"> 	
		  <div class="form-group"> 
           <label for="therapy_name" class="col-md-8 control-label">Therapy</label> 
          <div class="col-md-10"> 
          <input type="text" name="therapy_name" class="form-control" id="therapy_name" value="<?php echo $therapy['therapy_name']; ?>" disabled>
         </div> 
           </div>
	 </div>
     <div class="col-md-6"> 
		    <div class="form-group"> 
          <label for="bed_number" class="col-md-8 control-label">Bed Number</label> 
          <div class="col-md-10"> 
		  <input type="text" name="bed_number" class="form-control" id="bed_number" value="<?php echo $therapy['bed_number'] ? $therapy['bed_number'] : "N/A"; ?>" disabled>
           </div> 
          </div> 
		</div>
		 <div class="col-md-6"> 
	     <div class="form-group mt-18"> 
           <label for="swelling" class="col-md-8 control-label">Swelling</label> 
          <div class="col-md-10"> 
          <select name="swelling" id="swelling" class="form-control" required>
				<option value="">Select</option>
				<option value="yes" <?php if($therapy['swelling']==yes) echo 'selected'; ?>>Yes</option>
				<option value="no" <?php if($therapy['swelling']==no) echo 'selected'; ?>>No</option>
			</select>
         </div> 
           </div>
		</div>   
       <div class="col-md-6"> 		
		    <div class="form-group"> 
           <label for="weight_before" class="col-md-8 control-label">Weight Before</label> 
          <div class="col-md-10"> 
          <input type="text" name="weight_before" class="form-control" id="weight_before" value="<?php echo $therapy['weight_before'] ? $therapy['weight_before'] : $this->input->post('weight_before'); ?>" required>
         </div> 
           </div>
		</div>
		<div class="col-md-6"> 	 
		   <div class="form-group"> 
           <label for="weight_after" class="col-md-8 control-label">Weight After</label> 
          <div class="col-md-10"> 
          <input type="text" name="weight_after" class="form-control" id="weight_after" value="<?php echo $therapy['weight_after'] ? $therapy['weight_after'] : $this->input->post('weight_after'); ?>" required>
         </div> 
           </div>
		</div>		
	      <div class="col-md-6"> 	 
		    <div class="form-group"> 
           <label for="bp_before" class="col-md-8 control-label">BP Before</label> 
          <div class="col-md-10"> 
          <input type="text" name="bp_before" class="form-control" id="bp_before" value="<?php echo $therapy['bp_before'] ? $therapy['bp_before'] : $this->input->post('bp_before'); ?>" required>
         </div> 
           </div>
		</div>
		<div class="col-md-6"> 		
		    <div class="form-group"> 
           <label for="bp_after" class="col-md-8 control-label">BP After</label> 
          <div class="col-md-10"> 
          <input type="text" name="bp_after" class="form-control" id="bp_after" value="<?php echo $therapy['bp_after'] ? $therapy['bp_after'] : $this->input->post('bp_after'); ?>" required>
         </div> 
           </div>
		 </div>
	    <div class="col-md-6"> 			
		    <div class="form-group"> 
           <label for="pulse_before" class="col-md-8 control-label">Pulse Before</label> 
          <div class="col-md-10"> 
          <input type="text" name="pulse_before" class="form-control" id="pulse_before" value="<?php echo $therapy['pulse_before'] ? $therapy['pulse_before'] : $this->input->post('pulse_before'); ?>" required>
         </div> 
           </div>
		</div>  
	    <div class="col-md-6">	   
		    <div class="form-group"> 
           <label for="pulse_after" class="col-md-8 control-label">Pulse After</label> 
          <div class="col-md-10"> 
          <input type="text" name="pulse_after" class="form-control" id="pulse_after" value="<?php echo $therapy['pulse_after'] ? $therapy['pulse_after'] : $this->input->post('pulse_after'); ?>" required>
         </div> 
           </div>
       </div>
	   <div class="col-md-6">	   
		  <div class="form-group"> 
           <label for="water_intake" class="col-md-8 control-label">Water Intake</label> 
          <div class="col-md-10"> 
          <input type="text" name="water_intake" class="form-control" id="water_intake" value="<?php echo $therapy['water_intake'] ? $therapy['water_intake'] : $this->input->post('water_intake'); ?>" required>
         </div> 
           </div>
          </div>
       	<div class="col-md-6">	  
          <div class="form-group"> 
           <label for="urine_output" class="col-md-8 control-label">Urine Output</label> 
          <div class="col-md-10"> 
          <input type="text" name="urine_output" class="form-control" id="urine_output" value="<?php echo $therapy['urine_output'] ? $therapy['urine_output'] : $this->input->post('urine_output'); ?>" required>
         </div> 
           </div> 
		</div>
	  <div class="col-md-6">	   
       <div class="form-group"> 
           <label for="therapy_timing" class="col-md-8 control-label">Therapy Timing</label> 
          <div class="col-md-10"> 
          <input type="text" name="therapy_timing" class="form-control" id="therapy_timing" value="<?php echo $therapy['therapy_timing'] ? $therapy['therapy_timing'] : $this->input->post('therapy_timing'); ?>" required>
         </div> 
           </div>
		</div>
        <div class="col-md-6">		
         <div class="form-group"> 
           <label for="total_hour_minute" class="col-md-8 control-label">Total Hour Minute</label> 
          <div class="col-md-10"> 
          <input type="text" name="total_hour_minute" class="form-control" id="total_hour_minute" value="<?php echo $therapy['total_hour_minute'] ? $therapy['total_hour_minute'] : $this->input->post('total_hour_minute'); ?>" required>
         </div> 
           </div> 
	  </div>
    </div>
     <div class="row">
	  <div class="col-md-12">	
  <div class="form-group"> 
           <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-11"> 
          <textarea name="remark" class="form-control" id="remark"><?php echo $therapy['remark'] ? $therapy['remark'] : $this->input->post('remark'); ?></textarea>
         </div> 
           </div> 		     
	   </div>
    </div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Submit</button>
    </div>
  </div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			