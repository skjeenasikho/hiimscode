<a  href="<?php echo site_url('admin/panel/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Panel'); ?></h5>
	<!--Form to save data-->
<?php echo form_open_multipart('admin/panel/save/'.$panel['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <label for="Name" class="col-md-4 control-label">Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $panel['name']); ?>" class="form-control" id="name" required /> 
          </div> 
           </div>
          <div class="form-group"> 
           <label for="Status" class="col-md-4 control-label">Status</label>  
            <div class="col-md-8"> 
             <select name="status" id="status" class="form-control">
	           <option value="active" <?php if($panel['status']=='active') echo "selected"; ?>>Active</option> 
			   <option value="inactive" <?php if($panel['status']=='inactive') echo "selected"; ?>>Inactive</option> 
			</select>   
          </div> 
           </div>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($panel['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>