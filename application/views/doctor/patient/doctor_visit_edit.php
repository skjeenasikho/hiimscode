<a  href="<?php echo site_url('doctor/patient/doctor_visit/'.$doctor_visit['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10">
<h5>Update doctor visit</h5>
</div>
<div class="clearfix"></div>
<div class="card">
 <div class="card-body">  
 <?php echo form_open_multipart('doctor/patient/doctor_visit_edit/'.$doctor_visit['id'],array("class"=>"form-horizontal")); ?>
 <div class="row">		
  <div class="col-md-6"> 
        <div class="form-group"> 
           <label for="qty" class="col-md-8 control-label">Nurse</label> 
          <div class="col-md-10"> 
		    <?php 
			    $branchID=$this->session->userdata('login_branch');
			    $this->CI->load->model('Nurse_model');
			    $dataArr = $this->CI->Nurse_model->get_branch_nurse($branchID);
			  ?>
         <select name="room_attendant_id"  id="room_attendant_id"  class="form-control"> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($dataArr[$i]['id']==$doctor_visit['room_attendant_id']) echo "selected";?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
         </div> 
           </div>

         <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">BP</label> 
          <div class="col-md-10"> 
		    <input type="text" name="bp" class="form-control" id="bp" value="<?php echo $doctor_visit['bp']; ?>">
		   </div> 
           </div>
		   
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Sugar</label> 
          <div class="col-md-10"> 
		    <input type="text" name="sugar" class="form-control" id="sugar" value="<?php echo $doctor_visit['sugar']; ?>">
		   </div> 
           </div>
		   
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Pulse</label> 
          <div class="col-md-10"> 
		    <input type="text" name="pulse" class="form-control" id="pulse" value="<?php echo $doctor_visit['pulse']; ?>">
		   </div> 
           </div>
		   
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Spo2</label> 
          <div class="col-md-10"> 
		    <input type="text" name="spo2" class="form-control" id="spo2" value="<?php echo $doctor_visit['spo2']; ?>">
		   </div> 
           </div>
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Temperature</label> 
          <div class="col-md-10"> 
		    <input type="text" name="temperature" class="form-control" id="temperature" value="<?php echo $doctor_visit['temperature']; ?>">
		   </div> 
           </div>
		  <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">R-R</label> 
          <div class="col-md-10"> 
		    <input type="text" name="r_r" class="form-control" id="r_r" value="<?php echo $doctor_visit['r_r']; ?>">
		   </div> 
           </div> 
		</div>
        <div class="col-md-6"> 				    
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Abdominal Girth</label> 
          <div class="col-md-10"> 
		    <input type="text" name="abdominal_girth" class="form-control" id="abdominal_girth" value="<?php echo $doctor_visit['abdominal_girth']; ?>">
		   </div> 
           </div>
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Pain Scoring</label> 
          <div class="col-md-10"> 
		    <input type="text" name="pain_scoring" class="form-control" id="pain_scoring" value="<?php echo $doctor_visit['pain_scoring']; ?>">
		   </div> 
           </div>
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Motion History</label> 
          <div class="col-md-10"> 
		    <input type="text" name="motion_history" class="form-control" id="motion_history" value="<?php echo $doctor_visit['motion_history']; ?>">
		   </div> 
           </div>
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Intake</label> 
          <div class="col-md-10"> 
		   <input type="text" name="intake" class="form-control" id="intake" value="<?php echo $doctor_visit['intake']; ?>">
		   </div> 
           </div>
		    <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Output</label> 
          <div class="col-md-10"> 
		   <input type="text" name="output" class="form-control" id="output" value="<?php echo $doctor_visit['output']; ?>">
		   </div> 
           </div>
		   <div class="form-group"> 
          <label for="qty" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10"> 
		   <textarea name="remark" class="form-control" id="remark"><?php echo $doctor_visit['remark']; ?></textarea>
		   </div> 
           </div>
		</div>
       </div>			   
		<button type="submit" class="btn btn-success">Save</button>
		<?php echo form_close(); ?>
    </div>
</div>			