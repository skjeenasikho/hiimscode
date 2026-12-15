<a  href="<?php echo site_url('request/team/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Team'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('request/team/save/'.$users['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body"> 	  
<div class="form-group"> 
          <label for="name" class="col-md-4 control-label">Full Name <span class="text-danger">*</span></label></label> 
          <div class="col-md-8"> 
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $users['name']); ?>" class="form-control" id="name" required> 
          </div> 
           </div>        
<div class="form-group"> 
          <label for="username" class="col-md-4 control-label">Username <span class="text-danger">*</span> <small>(Min 6 Character)</small></label> 
          <div class="col-md-8"> 
           <input type="text" name="username" value="<?php echo ($this->input->post('username') ? $this->input->post('username') : $users['username']); ?>" class="form-control" id="username" autocomplete="off" required <?php if(!empty($users['username'])) echo "readonly"; ?>> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Password" class="col-md-4 control-label">Password <span class="text-danger">*</span> <small>(Min 6 Character)</small></label> 
          <div class="col-md-8"> 
		  <?php if(empty($users['password'])) { ?>
           <input type="password" name="password" value="" class="form-control" id="password" minlength="6" required> 
          <?php }else{ ?>
		   <input type="password" name="password" value="" class="form-control" id="password" autocomplete="off" minlength="6" placeholder="Change password"> 
		  <?php } ?>		  
		  </div> 
           </div>
<div class="form-group"> 
          <label for="phone_number" class="col-md-4 control-label">Phone <span class="text-danger">*</span></label> 
          <div class="col-md-8"> 
           <input type="number" name="phone_number" value="<?php echo ($this->input->post('phone_number') ? $this->input->post('phone_number') : $users['phone_number']); ?>" class="form-control" id="phone_number" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="email" class="col-md-4 control-label">Email</label> 
          <div class="col-md-8"> 
           <input type="email" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $users['email']); ?>" class="form-control" id="email" /> 
          </div> 
           </div>
 <div class="form-group"> 
        <label for="gender" class="col-md-4 control-label">Gender  <span class="text-danger">*</span></label> 
         <div class="col-md-8"> 
		    <select name="gender" id="gender" class="form-control" required>
	         <option value="">---- Select ----</option>
			 <option value="male" <?php if($users['gender']=='male'){ echo "selected"; } ?>>Male</option> 
			 <option value="female" <?php if($users['gender']=='female'){ echo "selected"; } ?>>Female</option> 
			</select>
          </div> 
           </div>
		   
 <div class="form-group"> 
        <label for="group_id" class="col-md-4 control-label">Group</label> 
         <div class="col-md-8"> 
		  <?php 
             $this->CI->load->model('Groups_model'); 
             $groupArr = $this->CI->Groups_model->get_field_user_groups(); 
	      ?>
	        <select name="group_id" id="user_group_id" class="form-control" required>
	           <option value=''>---- Select ----</option> 
			    <?php  
				 for($i=0;$i<count($groupArr);$i++) 
				 {  
				?> 
				<option value="<?=$groupArr[$i]['id']?>" <?php if($groupArr[$i]['id']==$users['group_id']){ echo "selected"; } ?>><?=ucfirst($groupArr[$i]['name'])?></option> 
				<?php 
				 } 
				?> 			   
			   </select>
          </div> 
           </div>
    
       <div class="form-group"> 
          <label for="Status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
            <select name="status" id="status" class="form-control">
	           <option value="active" <?php if($users['status']=='active') echo "selected"; ?>>Active</option> 
			   <option value="inactive" <?php if($users['status']=='inactive') echo "selected"; ?>>Inactive</option> 
			</select>   
          </div> 
           </div>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($users['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
</script>  			