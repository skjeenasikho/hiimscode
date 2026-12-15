<a  href="<?php echo site_url('clinic/doctor/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Change Password</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/doctor/password/'.$doctor['id'],array("class"=>"form-horizontal","id"=>"passwordForm")); ?>
<div class="card">
   <div class="card-body">    
        
<div class="form-group"> 
          <div class="col-md-8"> 
           <b>Email/Username:</b> <?php echo $doctor['email']; ?>
          </div> 
           </div>
<div class="form-group"> 
          <label for="password" class="col-md-4 control-label">Enter Password</label> 
          <div class="col-md-8"> 
           <input type="password" name="password" class="form-control" id="password" autocomplete="off" required> 
		    <div style="margin-top: 7px;" id="CheckPasswordlength"></div>
          </div> 
           </div>
<div class="form-group"> 
          <label for="confirm_password" class="col-md-4 control-label">Confirm Password</label> 
          <div class="col-md-8"> 
           <input type="password" name="confirm_password" class="form-control" id="confirm_password" autocomplete="off" required> 
		     <div style="margin-top: 7px;" id="CheckPasswordMatch"></div>
          </div> 
           </div>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
			