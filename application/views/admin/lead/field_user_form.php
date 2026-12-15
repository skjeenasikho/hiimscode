<a  href="<?php echo site_url('admin/users/field_user_list'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Field User'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/users/field_user_save/'.$field['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <label for="Name" class="col-md-4 control-label">Name<span class="text-danger">*</span></label> 
          <div class="col-md-8"> 
          <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $field['name']); ?>" class="form-control" id="name" required> 
         </div> 
           </div>
           <div class="form-group"> 
           <label for="gender" class="col-md-4 control-label">Gender <span class="text-danger">*</span></label> 	
           <div class="col-md-8">	
           <select name="gender"  id="gender"  class="form-control" required> 
			<option value="">--Select--</option>
            <option value="male" <?php if($field['gender']=='male') echo "selected"; ?>>Male</option> 
            <option value="female" <?php if($field['gender']=='female') echo "selected"; ?>>Female</option> 
		  </select>
         </div>
           </div>
           <div class="form-group"> 
          <label for="email" class="col-md-4 control-label">Email</label> 
          <div class="col-md-8"> 
           <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $field['email']); ?>" class="form-control" id="email" /> 
          </div> 
           </div>
           <div class="form-group"> 
          <label for="phone number" class="col-md-4 control-label">Phone Number<span class="text-danger">*</span></label> 
          <div class="col-md-8"> 
           <input type="text" name="phone number" value="<?php echo ($this->input->post('phone_number') ? $this->input->post('phone_number') : $field['phone_number']); ?>" class="form-control" id="phone_number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required> 
          </div> 
           </div>
           <div class="form-group"> 
          <label for="username" class="col-md-4 control-label">User Name<span class="text-danger">*</span> (<small>Username length should be min 6 letter</small>)</label> 
          <div class="col-md-8"> 
           <input type="text" name="username" value="<?php echo ($this->input->post('username') ? $this->input->post('username') : $field['username']); ?>" class="form-control" id="username" autocomplete="off" required minlength="6"> 
          </div> 
           </div>
           <div class="form-group"> 
          <label for="password" class="col-md-4 control-label">Enter Password <span class="text-danger">*</span> (<small>Password length should be min 6 letter</small>)</label> 
          <div class="col-md-8"> 
		  <?php if($id<0){ ?>
           <input type="password" name="password" class="form-control" id="user_password" autocomplete="off"  minlength="6" required> 
		  <?php }else{ ?>
			<input type="password" name="password" class="form-control" id="user_password" autocomplete="off" minlength="6">   
		  <?php } ?>  
		  <div style="margin-top: 7px;" id="CheckPasswordlength"></div>
          </div> 
           </div>
           <div class="form-group"> 
           <label for="field" class="col-md-4 control-label">Select Group<span class="text-danger">*</span></label> 
           <div class="col-md-8"> 
             <?php 
               $this->load->model('Userlead_model'); 
               $userGroupArr = $this->Userlead_model->get_all_field_user_group();
			  ?>	
               <select name="group_id"  id="field_user"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($userGroupArr);$i++) 
				 {  
				?> 
                 <option value="<?=$userGroupArr[$i]['id']?>" <?php if($field['group_id']==$userGroupArr[$i]['id']){ echo "selected";} ?>><?=$userGroupArr[$i]['name']?></option> 
           
				<?php 
				 } 
				?> 
			  </select> 
		   </div>	  
		   </div> 
           <div class="form-group" id="section_manager_id" <?php if($field['manager_id']!='1') echo 'style="display:none;"'; ?>> 
			   <?php 
                $fieldManagerArr = $this->Userlead_model->get_manager_field_user_list();
			    ?>
				 <label for="manager_id" class="col-md-4 control-label">Manager</label>
                 <div class="col-md-8"> 				 
				 <select name="manager_id"  id="manager_id"  class="form-control"> 
					<option value="">--Select--</option>
				<?php 
				 for($i=0;$i<count($fieldManagerArr);$i++) 
				 {  
				?> 
				 <option value="<?=$fieldManagerArr[$i]['id']?>" <?php if($field['manager_id']==$fieldManagerArr[$i]['id']){ echo "selected";} ?>><?=$fieldManagerArr[$i]['name']?></option> 
           	<?php 
				 } 
				?> 
				  </select>
			  </div> 
              </div>
              
           <div class="form-group"> 
           <label for="status" class="col-md-4 control-label">Status</label> 	
           <div class="col-md-8">		
            <select name="status"  id="status"  class="form-control"> 
            <option value="active">Active</option> 
            <option value="inactive">Inactive</option> 
		  </select>
         </div>
           </div>
           
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($field['id'])){?>Save<?php }else{?>Update<?php } ?></button>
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