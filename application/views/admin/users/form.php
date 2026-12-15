<a  href="<?php echo site_url('admin/users/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Users'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/users/save/'.$users['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body"> 
		  
<div class="form-group"> 
          <label for="First Name" class="col-md-4 control-label">Branch</label> 
		   <div class="col-md-8"> 
            <?php 
             $this->CI->load->model('Branch_model'); 
             $branchArr = $this->CI->Branch_model->get_all_branch(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control select_search" required> 
            <option value="">--Select--</option> 
		    <?php 
             for($i=0;$i<count($branchArr);$i++) 
             {  
            ?> 
            <option value="<?=$branchArr[$i]['id']?>" <?php if($users['branch_id']==$branchArr[$i]['id']){ echo "selected";} ?>><?=$branchArr[$i]['name']?></option> 
            <?php 
             } 
            ?>
            <option value="0"> Super Admin </option> 			
          </select> 
        </div> 
      </div> 	  
<div class="form-group"> 
          <label for="First Name" class="col-md-4 control-label">Full Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="full_name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $users['name']); ?>" class="form-control" id="full_name" required> 
          </div> 
           </div>        
<div class="form-group"> 
          <label for="Username" class="col-md-4 control-label">Username/Email</label> 
          <div class="col-md-8"> 
           <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $users['email']); ?>" class="form-control" id="email" minlength="6" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Password" class="col-md-4 control-label">Password</label> 
          <div class="col-md-8"> 
		 <?php if(empty($users['password'])) { ?>
           <input type="password" name="password" value="<?php echo ($this->input->post('password') ? $this->input->post('password') : $users['password']); ?>" class="form-control" id="password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}$" placeholder="Password must be at least 8 characters long, include uppercase, lowercase, and a special character" required> 
          <?php }else{ ?>
		   <input type="password" name="password" value="<?php echo ($this->input->post('password') ? $this->input->post('password') : ''); ?>" class="form-control" id="password" placeholder="Change password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}$"> 
		  <?php } ?>
		  </div> 
           </div>
<div class="form-group"> 
          <label for="Phone" class="col-md-4 control-label">Phone</label> 
          <div class="col-md-8"> 
           <input type="number" name="phone" value="<?php echo ($this->input->post('phone') ? $this->input->post('phone') : $users['phone']); ?>" class="form-control" id="phone" /> 
          </div> 
           </div>

 <div class="form-group"> 
          <label for="group_id" class="col-md-4 control-label">Group</label> 
          <div class="col-md-8"> 
		  <?php 
             $this->CI->load->model('Groups_model'); 
             $groupArr = $this->CI->Groups_model->get_group_noDocNur($users['group_id']); 
	      ?>
	        <select name="group_id" id="user_group_id" class="form-control" required <?= !in_array($userId, [509, 111]) ? 'style="pointer-events:none;"' : ''; ?>>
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
     <div class="form-group" id="agent_manager_sec" style="<?php if($users['manager_id']=='') echo 'display:none'; ?>"> 
          <label for="manager_id" class="col-md-4 control-label">Agent Manager</label> 
          <div class="col-md-8"> 
		  <?php 
             $this->CI->load->model('Users_model'); 
             $userArr = $this->CI->Users_model->get_user_by_groupid(11); 
	      ?>
	        <select name="manager_id" id="agent_manager_id" class="form-control" >
	           <option value=''>---- Select ----</option> 
			    <?php  
				 for($i=0;$i<count($userArr);$i++) 
				 {  
			    ?> 
				<option value="<?=$userArr[$i]['id']?>" <?php if($userArr[$i]['id']==$users['manager_id']){ echo "selected"; } ?>><?=ucfirst($userArr[$i]['name'])?></option> 
				<?php 
				 } 
				?> 			   
			   </select>
          </div> 
           </div>
		   <div class="form-group"> 
          <label for="login_type" class="col-md-4 control-label">Login Type</label> 
          <div class="col-md-8"> 
            <select name="login_type" id="login_type" class="form-control">
	           <option value="ip" <?php if($users['login_type']=='ip') echo "selected"; ?>>IP</option> 
			   <option value="otp" <?php if($users['login_type']=='otp') echo "selected"; ?>>OTP</option>
			   <option value="ip-otp" <?php if($users['login_type']=='ip-otp') echo "selected"; ?>>IP/OTP</option>
               <option value="no-auth" <?php if($users['login_type']=='no-auth') echo "selected"; ?>>No Authentication</option>
			</select>   
          </div> 
           </div>
           <div class="form-group"> 
          <label for="emp_id" class="col-md-4 control-label">Employee Id</label> 
          <div class="col-md-8"> 
            <input type="text" name="emp_id" value="<?php echo ($this->input->post('emp_id') ? $this->input->post('emp_id') : $users['emp_id']); ?>" class="form-control" id="emp_id" required /> 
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
	

$('.select_search').select2();

</script>  			