<a  href="<?php echo site_url('doctor/patient/nursing_note/'.$nursing_note['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<!--Form to save data-->
<div class="hidden_form">
<?php echo form_open_multipart('doctor/patient/nursing_note_edit/'.$nursing_note['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-1 mb-15">Update Note</h5>  
         <div class="form-group"> 
          <label for="patient_from" class="col-md-8 control-label">PATIENT</label> 
          <div class="col-md-10"> 
		  <select name="patient_from"  id="patient_from"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="NEWLY ADMITTED TO THE HOSPITAL" <?php if($nursing_note['patient_from']=='NEWLY ADMITTED TO THE HOSPITAL') echo 'selected'; ?>>NEWLY ADMITTED TO THE HOSPITAL</option> 
            <option value="RECEIVED FROM PREVIOUS STAFF"<?php if($nursing_note['patient_from']=='RECEIVED FROM PREVIOUS STAFF') echo 'selected'; ?>>RECEIVED FROM PREVIOUS STAFF</option>
			<option value="READMITTED TO THE HOSPITAL"<?php if($nursing_note['patient_from']=='READMITTED TO THE HOSPITAL') echo 'selected'; ?>>READMITTED TO THE HOSPITAL</option>
			<option value="COME BACK TO THE HOSPITAL"<?php if($nursing_note['patient_from']=='COME BACK TO THE HOSPITAL') echo 'selected'; ?>>COME BACK TO THE HOSPITAL</option>			
          </select> 
           </div> 
          </div>   
        <div class="form-group"> 
           <label for="on_examination" class="col-md-8 control-label">ON EXAMINATION</label> 
          <div class="col-md-10"> 
          <select name="on_examination"  id="on_examination"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="CONSCIOUS AND ORIENTED" <?php if($nursing_note['on_examination']=='CONSCIOUS AND ORIENTED') echo 'selected'; ?>>CONSCIOUS AND ORIENTED</option> 
            <option value="DISORIENTED AND UNCONSCIOUS" <?php if($nursing_note['on_examination']=='DISORIENTED AND UNCONSCIOUS') echo 'selected'; ?>>DISORIENTED AND UNCONSCIOUS</option>
            <option value="SEMI-CONSCIOUS AND SEMI-ORIENTED" <?php if($nursing_note['on_examination']=='SEMI-CONSCIOUS AND SEMI-ORIENTED') echo 'selected'; ?>>SEMI-CONSCIOUS AND SEMI-ORIENTED</option> 			
          </select> 
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="vitals" class="col-md-8 control-label">VITALS</label>
          <div class="col-md-10"> 
          <select name="vitals"  id="nursing_note_vitals"  class="form-control" required> 
            <option value="">--Select--</option>
            <option value="WNL AND DOCUMENTED" <?php if($nursing_note['vitals']=='WNL AND DOCUMENTED') echo 'selected'; ?>>WNL AND DOCUMENTED</option>
            <option value="PENDING" <?php if($nursing_note['vitals']!='WNL AND DOCUMENTED') echo 'selected'; ?>>PENDING</option>			
	      </select>
          <input type="text" name="vitals_specify"  id="vitals_specify" class="form-control mt-2" value="<?php echo $nursing_note['vitals'] ? $nursing_note['vitals'] : ''; ?>" placeholder="add specify" style="<?php if($nursing_note['vitals']=='WNL AND DOCUMENTED') echo 'display:none'; ?>">		  
         </div> 
           </div>
		 <div class="form-group"> 
           <label for="therapy" class="col-md-8 control-label">THERAPIES</label> 
          <div class="col-md-10"> 
          <select name="therapy"  id="nursing_note_therapy"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="DONE" <?php if($nursing_note['therapy']=='DONE') echo 'selected'; ?>>DONE</option>
            <option value="PENDING" <?php if($nursing_note['therapy']!='DONE') echo 'selected'; ?>>PENDING</option>			
          </select> 
		  <input type="text" name="therapy_specify"  id="therapy_specify" class="form-control mt-2" value="<?php echo $nursing_note['therapy']; ?>" placeholder="add specify"  style="<?php if($nursing_note['therapy']=='DONE') echo 'display:none'; ?>">
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="meals" class="col-md-8 control-label">MEALS</label> 
          <div class="col-md-10"> 
          <select name="meals"  id="meals"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="TAKEN PROPER MEALS" <?php if($nursing_note['meals']=='TAKEN PROPER MEALS') echo 'selected'; ?>>TAKEN PROPER MEALS</option>
            <option value="LOSS OF APPETITE" <?php if($nursing_note['meals']=='LOSS OF APPETITE') echo 'selected'; ?>>LOSS OF APPETITE</option>			
          </select> 
         </div> 
           </div>     
       </div>
       <div class="col-md-6 mt-5"> 
           <div class="form-group  mt-18"> 
           <label for="medication" class="col-md-8 control-label">MEDICATION</label> 
          <div class="col-md-10"> 
          <select name="medication"  id="nursing_note_medication"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="DONE AND DOCUMENTED" <?php if($nursing_note['medication']=='DONE AND DOCUMENTED') echo 'selected'; ?>>DONE AND DOCUMENTED</option>
            <option value="PENDING" <?php if($nursing_note['medication']!='DONE AND DOCUMENTED') echo 'selected'; ?>>PENDING</option>		
          </select> 
		  <input type="text" name="medication_specify"  id="medication_specify" class="form-control mt-2" value="<?php echo $nursing_note['medication']; ?>" placeholder="add specify"  style="<?php if($nursing_note['medication']=='DONE AND DOCUMENTED') echo 'display:none;'; ?>">
         </div> 
           </div>
		 <div class="form-group"> 
          <label for="doctor_round" class="col-md-8 control-label">DOCTOR ROUND</label> 
          <div class="col-md-10"> 
          <select name="doctor_round"  id="nursing_doctor_round"  class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="DONE" <?php if($nursing_note['doctor_round']=='DONE') echo 'selected'; ?>>DONE</option>
            <option value="PENDING" <?php if($nursing_note['doctor_round']!='DONE') echo 'selected'; ?>>PENDING</option>			
          </select> 
		  <input type="text" name="doctor_round_specify"  id="doctor_round_specify" class="form-control mt-2" value="<?php echo $nursing_note['doctor_round']; ?>" placeholder="add specify"  style=" <?php if($nursing_note['doctor_round']=='DONE') echo 'display:none;'; ?>">
          </div> 
         </div>
	    <div class="form-group"> 
          <label for="current_status" class="col-md-8 control-label">CURRENT STATUS</label> 
          <div class="col-md-10"> 
          <select name="current_status"  id="current_status" class="form-control" required> 
            <option value="">--Select--</option>
           	<option value="IPD PATIENT" <?php if($nursing_note['current_status']=='IPD PATIENT') echo 'selected'; ?>>IPD PATIENT</option>
            <option value="LAMA" <?php if($nursing_note['current_status']=='LAMA') echo 'selected'; ?>>LAMA</option>
			<option value="DISCHARGE" <?php if($nursing_note['current_status']=='DISCHARGE') echo 'selected'; ?>>DISCHARGE</option>
			<option value="REFFERED" <?php if($nursing_note['current_status']=='REFFERED') echo 'selected'; ?>>REFFERED</option>
			<option value="DEATH" <?php if($nursing_note['current_status']=='DEATH') echo 'selected'; ?>>DEATH</option>			
          </select> 
	      </div> 
         </div>
		  <div class="form-group"> 
          <label for="handover_to" class="col-md-8 control-label">HANDOVER GIVEN TO NEXT</label> 
          <div class="col-md-10"> 
           <?php 
			    $this->CI->load->model('Nurse_model');
			    $dataArr = $this->CI->Nurse_model->get_branch_nurse($patient['branch_id']);
			  ?>
			  <select name="handover_to"  id="handover_to"  class="form-control"> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 { if($dataArr[$i]['name']!='Self'){ 
          	     ?> 
				 <option value="<?=$dataArr[$i]['name']?>" <?php if($dataArr[$i]['name']==$nursing_note['handover_to']) echo 'selected'; ?>><?=$dataArr[$i]['name']?></option> 
				 <?php }
				 } 
				?> 
			  </select>
          </div> 
         </div>
          <div class="form-group"> 
           <label for="new_order" class="col-md-8 control-label">NEW ORDERS</label> 
           <div class="col-md-10"> 
           <textarea name="new_order"  id="new_order" rows="4" class="form-control" required><?php echo $nursing_note['new_order']; ?></textarea>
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

			