<a  href="<?php echo site_url('admin/nurse/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Nurse'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/nurse/save/'.$nurse['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
		<?php
		  $branchId=$this->session->userdata('login_branch'); 
		  if($branchId==0){
		?>
          <label for="Branch" class="col-md-4 control-label">Branch</label> 
         <div class="col-md-8"> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_all_branch(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($nurse['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select> 
         </div>
          <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>		 
           </div>
<div class="form-group"> 
            <label for="Img Url" class="col-md-4 control-label">Img Url</label> 
          <div class="col-md-8"> 
           <input type="file" name="img_url"  id="img_url" value="<?php echo ($this->input->post('img_url') ? $this->input->post('img_url') : $nurse['img_url']); ?>" class="form-control-file"/> 
          </div> 
            </div>
<div class="form-group"> 
          <label for="Name" class="col-md-4 control-label">Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $nurse['name']); ?>" class="form-control" id="name" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Email" class="col-md-4 control-label">Email</label> 
          <div class="col-md-8"> 
           <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $nurse['email']); ?>" class="form-control" id="email" required> 
          </div> 
           </div>
		   <?php if(empty($nurse['id'])){ ?>
<div class="form-group"> 
          <label for="password" class="col-md-4 control-label">Password</label> 
          <div class="col-md-8"> 
           <input type="password" name="password" value="" class="form-control" id="password" required> 
          </div> 
           </div>
		   <?php } ?>
<div class="form-group"> 
          <label for="Address" class="col-md-4 control-label">Address</label> 
          <div class="col-md-8"> 
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $nurse['address']); ?>" class="form-control" id="address" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Phone" class="col-md-4 control-label">Phone</label> 
          <div class="col-md-8"> 
           <input type="text" name="phone" value="<?php echo ($this->input->post('phone') ? $this->input->post('phone') : $nurse['phone']); ?>" class="form-control" id="phone" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="login_type" class="col-md-4 control-label">Login Type</label> 
          <div class="col-md-8"> 
            <select name="login_type" id="login_type" class="form-control">
	           <option value="ip" <?php if($nurse['login_type']=='ip') echo "selected"; ?>>IP</option> 
			   <option value="otp" <?php if($nurse['login_type']=='otp') echo "selected"; ?>>OTP</option>
			   <option value="ip-otp" <?php if($nurse['login_type']=='ip-otp') echo "selected"; ?>>IP/OTP</option>
               <option value="no-auth" <?php if($nurse['login_type']=='no-auth') echo "selected"; ?>>No Authentication</option>
			</select>   
          </div> 
           </div>
           <div class="form-group"> 
              <label for="emp_id" class="col-md-4 control-label">Employee Id</label> 
              <div class="col-md-8"> 
                <input type="text" name="emp_id" value="<?php echo ($this->input->post('emp_id') ? $this->input->post('emp_id') : $nurse['emp_id']); ?>" class="form-control" id="emp_id" required/> 
              </div> 
           </div>
<div class="form-group"> 
          <label for="X" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
           <select name="status"  id="status"  class="form-control"/> 
            <option value="active" <?php if($nurse['status']=='active'){ echo "selected";} ?>>Active</option> 
			<option value="inactive" <?php if($nurse['status']=='inactive'){ echo "selected";} ?>>Inactive</option> 
          </select>
          </div> 
           </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($nurse['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			