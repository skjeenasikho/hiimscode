<a  href="<?php echo site_url('admin/diagnosis/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Diagnosis'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/diagnosis/save/'.$diagnosis['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <label for="Name" class="col-md-4 control-label">Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $diagnosis['name']); ?>" class="form-control" id="name" /> 
          </div> 
        </div>
        
        <div class="form-group"> 
          <label for="Status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
           <select name="status" id="status" class="form-select form-control" required>
               <option value="active" <?php if($diagnosis['status'] == 'active'){ echo 'selected';} ?>>Active</option>
               <option value="inactive" <?php if($diagnosis['status'] == 'inactive'){ echo 'selected';} ?>>Inactive</option>
           </select>
          </div> 
        </div>
        
         <div class="form-group"> 
          <label for="type" class="col-md-4 control-label">Diagnosis</label> 
          <div class="col-md-8"> 
           <select name="type" id="type" class="form-select form-control" required>
               <option value="doctor" <?php if($diagnosis['type'] == 'doctor'){ echo 'selected';} ?>>Doctor</option>
               <option value="agent" <?php if($diagnosis['type'] == 'agent'){ echo 'selected';} ?>>Agent</option>
           </select>
          </div> 
        </div>
        
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($department['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
		