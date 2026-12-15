<a  href="<?php echo site_url('admin/HimmsPackage/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Hiims Package'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/HimmsPackage/save/'.$package['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">

<div class="form-group">
           <label for="package" class="col-md-4 control-label">Package</label>
          <div class="col-md-8">
           <input  name="package"  id="package"  class="form-control" value="<?php echo ($this->input->post('package') ? $this->input->post('package') : $package['package']); ?>" required >
          </div>
           </div>
<div class="form-group">
          <label for="price" class="col-md-4 control-label">Price</label>
          <div class="col-md-8">
           <input type="text" name="price" value="<?php echo ($this->input->post('price') ? $this->input->post('price') : $package['price']); ?>" class="form-control" id="price" required />
          </div>
           </div>
<div class="form-group">
          <label for="day" class="col-md-4 control-label">Days</label>
          <div class="col-md-8">
           <input type="text" name="day" value="<?php echo ($this->input->post('day') ? $this->input->post('day') : $package['day']); ?>" class="form-control" id="day" required />
          </div>
           </div>
           <!-- <div class="form-group">
             <label for="package_type" class="col-md-4 control-label">Package Type</label>
             <div class="col-md-8">
              <select class="form-control" name="package_type" id="package_type" required>
                <option value="">-- Select Type --</option>
                <option value="0" <?php //if($package['package_type'] == 0) { echo "selected"; } ?>>All</option>
                <option value="1" <?php //if($package['package_type'] == 1) { echo "selected"; } ?>>Hiims@Home</option>
              </select>
             </div>
          </div> -->
<div class="form-group">
          <label for="remark" class="col-md-4 control-label">Remark</label>
          <div class="col-md-8">
           <input type="text" name="remark" value="<?php echo ($this->input->post('remark') ? $this->input->post('remark') : $package['remark']); ?>" class="form-control" id="remark" />
          </div>
           </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($package['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
