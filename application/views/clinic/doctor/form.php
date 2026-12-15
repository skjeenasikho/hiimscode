<a  href="<?php echo site_url('clinic/doctor/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Doctor'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/doctor/save/'.$doctor['id'],array("class"=>"form-horizontal")); ?>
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
             $dataArr = $this->CI->Branch_model->get_clinic_access_branch_list(); 
           ?> 
           <select name="branch_id"  id="branch_id"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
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
          <div class="row">           
           <?php
			if(is_file(APPPATH.'../public/'.$doctor['img_url']) && file_exists(APPPATH.'../public/'.$doctor['img_url']))
			 {
			?>
			 <div class="col-md-1 ml-3"> 
			<img src="<?php echo base_url().'public/'.$doctor['img_url']?>" class="picture_50x50">
			</div>
			<?php } ?>		
           <div class="col-md-8 ml-3"> 
		    <label for="Img Url" class="control-label">Profile Photo</label> 
		   <input type="file" name="img_url"  id="img_url" value="<?php echo ($this->input->post('img_url') ? $this->input->post('img_url') : $doctor['img_url']); ?>" class="form-control-file"/> 
          </div> 
            </div>
			</div>
<div class="form-group"> 
          <label for="Name" class="col-md-4 control-label">Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $doctor['name']); ?>" class="form-control" id="name" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Email" class="col-md-4 control-label">Email/Username</label> 
          <div class="col-md-8"> 
           <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $doctor['email']); ?>" class="form-control" id="email" /> 
          </div> 
           </div>
		   <?php if(empty($doctor['id'])){ ?>
<div class="form-group"> 
          <label for="password" class="col-md-4 control-label">Password</label> 
          <div class="col-md-8"> 
           <input type="password" name="password" value="" class="form-control" id="password" /> 
          </div> 
           </div>	
		   <?php } ?>		   
<div class="form-group"> 
          <label for="Address" class="col-md-4 control-label">Address</label> 
          <div class="col-md-8"> 
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $doctor['address']); ?>" class="form-control" id="address" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Phone" class="col-md-4 control-label">Phone</label> 
          <div class="col-md-8"> 
           <input type="text" name="phone" value="<?php echo ($this->input->post('phone') ? $this->input->post('phone') : $doctor['phone']); ?>" class="form-control" id="phone" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Department" class="col-md-4 control-label">Department</label> 
		     <div class="col-md-8"> 
          <?php 
		     $this->CI->load->model('Department_model'); 
             $dataArr = $this->CI->Department_model->get_all_department(); 
          ?> 
          <select name="department"  id="department"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor['department']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select> 
         </div> 
		 
           </div>
		   <div class="form-group"> 
          <label for="opd_fee" class="col-md-4 control-label">OPD Fee</label> 
          <div class="col-md-8"> 
           <input type="text" name="opd_fee" value="<?php echo ($this->input->post('opd_fee') ? $this->input->post('opd_fee') : $doctor['opd_fee']); ?>" class="form-control" id="opd_fee" required> 
          </div> 
           </div>
		     <div class="form-group"> 
          <label for="login_type" class="col-md-4 control-label">Login Type</label> 
          <div class="col-md-8"> 
            <select name="login_type" id="login_type" class="form-control">
	           <option value="ip" <?php if($doctor['login_type']=='ip') echo "selected"; ?>>IP</option> 
			   <option value="otp" <?php if($doctor['login_type']=='otp') echo "selected"; ?>>OTP</option>
			   <option value="ip-otp" <?php if($doctor['login_type']=='ip-otp') echo "selected"; ?>>IP/OTP</option>
               <option value="no-auth" <?php if($doctor['login_type']=='no-auth') echo "selected"; ?>>No Authentication</option>
			</select>   
          </div> 
           </div>
		   <?php if(!empty($doctor['status'])) { ?>
        <div class="form-group"> 
          <label for="Profile" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
            <select name="status"  id="status"  class="form-control"/> 
            <option value="active" <?php if($doctor['status']=='active'){ echo "selected";} ?>>Active</option> 
			<option value="inactive" <?php if($doctor['status']=='inactive'){ echo "selected";} ?>>Inactive</option> 
          </select>
          </div> 
           </div>
           <?php } ?>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($doctor['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
			