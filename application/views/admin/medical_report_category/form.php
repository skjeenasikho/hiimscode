<a  href="<?php echo site_url('admin/diagnosis/report_category'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Medical Report Category'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/diagnosis/report_category_save/'.$medical_report['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <label for="category" class="col-md-4 control-label">Category</label> 
          <div class="col-md-8"> 
           <input type="text" name="category" value="<?php echo ($this->input->post('category') ? $this->input->post('category') : $medical_report['category']); ?>" class="form-control" id="category" required /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Description" class="col-md-4 control-label">Description</label> 
          <div class="col-md-8"> 
           <input type="text" name="description" value="<?php echo ($this->input->post('description') ? $this->input->post('description') : $medical_report['description']); ?>" class="form-control" id="description" required/> 
          </div> 
           </div>
            <label for="Status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
            <select name="status" id="status" class="form-control">
               <option value="active" <?php if($medical_report['status']=='active') echo "selected"; ?>>Active</option> 
               <option value="inactive" <?php if($medical_report['status']=='inactive') echo "selected"; ?>>Inactive</option> 
            </select>   
          </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($medical_report['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>