<h5 class="font-20 mt-15 mb-1">Profile</h5>
<a  href="<?php echo site_url('clinic/profile/index'); ?>" class="btn btn-info">List</a>
<?php echo form_open_multipart('clinic/profile/save/'.$users['id'],array("class"=>"form-horizontal")); ?>
    
      <div class="form-group">
        <label for="Email" class="col-md-4 control-label">Email</label>
        <div class="col-md-8">
            <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $users['email']); ?>" class="form-control" id="email" />
        </div>
      </div>
      <div class="form-group">
        <label for="Password" class="col-md-4 control-label">Password</label>
        <div class="col-md-8">
            <input type="text" name="password" value="<?php echo ($this->input->post('password') ? $this->input->post('password') : $users['password']); ?>" class="form-control" id="password" />
        </div>
      </div>
     
       <div class="form-group">
        <label for="Name" class="col-md-4 control-label">Name</label>
        <div class="col-md-8">
            <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $users['name']); ?>" class="form-control" id="name" />
        </div>
      </div>
       <div class="form-group">
        <label for="Phone No" class="col-md-4 control-label">Phone No</label>
        <div class="col-md-8">
            <input type="text" name="phone" value="<?php echo ($this->input->post('phone') ? $this->input->post('phone') : $users['phone']); ?>" class="form-control" id="phone" />
        </div>
       </div>
            <div class="form-group">
                <div class="col-sm-offset-4 col-sm-8">
                    <button type="submit" class="btn btn-success"><?php if(empty($users['id'])){?>Save<?php }else{?>Update<?php } ?></button>
                </div>
            </div>
	
<?php echo form_close(); ?> 			