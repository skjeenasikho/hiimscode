<a  href="<?php echo site_url('doctor/patient/diet/'.$diagnosis['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save ";}else { echo "Update";} echo " "; echo str_replace('_',' ','Patient Diet'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('doctor/patient/diet_save/'.$diagnosis['patient_id'].'-'.$diagnosis['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body"> 
    <div class="form-group"> 
          <label for="diet" class="col-md-4 control-label">Diet Schedule</label> 
          <div class="col-md-8">
		  <select name="diet_schedule"  id="diet_schedule"  class="form-control" disabled> 
            <option value="">--Select--</option>
			<option value="Early Morning" <?php if($diagnosis['diet_schedule']=='Early Morning') echo 'selected';  ?>>Early Morning(5:45-7:15 Am)</option> 
			<option value="Breakfast" <?php if($diagnosis['diet_schedule']=='Breakfast') echo 'selected'; ?>>Breakfast(8:00-9:30 Am)</option> 
			<option value="Morning Snacks" <?php if($diagnosis['diet_schedule']=='Morning Snacks') echo 'selected'; ?>>Morning Snacks(11:00-11:20 AM)</option> 
			<option value="Lunch" <?php if($diagnosis['diet_schedule']=='Lunch') echo 'selected'; ?>>Lunch(01:00 - 2 :00 Pm)</option> 
			<option value="Evening Snacks" <?php if($diagnosis['diet_schedule']=='Evening Snacks') echo 'selected'; ?>>Evening Snacks(4:00-4:20 Pm)</option> 
			<option value="Dinner" <?php if($diagnosis['diet_schedule']=='Dinner') echo 'selected'; ?>>Dinner(06:15-7:30 Pm)</option> 
	      </select> 
		  </div> 
       </div>
     <div class="form-group"> 
          <label for="dietDetail" class="col-md-4 control-label font-weight-bold">Diet Details</label> 
          <div class="col-md-8" style="font-size:12px;">
          <?php
             $dietDetailArr = explode(',',$diagnosis['diet_detail']);		  
             $this->CI->load->model('Diet_model'); 
             $categoryArr = $this->CI->Diet_model->get_diet_category_list();
             for($i=0;$i<count($categoryArr);$i++) 
             {  
		     $dietArr = $this->CI->Diet_model->get_diet_by_parent_id($categoryArr[$i]['id']);
			 if(!empty($dietArr)){
             echo "<b>".$categoryArr[$i]['diet']."</b><br>";          
			 foreach($dietArr as $diet){
				if(!in_array($diet["id"], $dietDetailArr)){ 
			     echo '&nbsp &nbsp &nbsp <input type="checkbox"name="dietDetail[]" value="'.$diet["id"].'"> '.$diet['diet'];
				 }else{
				  echo '&nbsp &nbsp &nbsp <input type="checkbox"name="dietDetail[]" value="'.$diet["id"].'" checked> '.$diet['diet'];	
				 }
                }
				echo "<br><br>";
			 }	
				
             } 
            ?> 
          </div> 
       </div> 	   
    <div class="form-group"> 
          <label for="instructions" class="col-md-4 control-label">Special Instruction</label> 
          <div class="col-md-8"> 
           <textarea name="instruction" class="form-control" id="instruction"><?php echo $diagnosis['instruction']; ?></textarea> 
          </div> 
        </div>

    </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($diagnosis['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			