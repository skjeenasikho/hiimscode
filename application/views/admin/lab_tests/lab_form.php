<a href="<?php echo site_url('admin/lab_tests'); ?>" class="btn btn-info">
    <i class="arrow_left"></i> List
</a>

<h5 class="font-20 mt-15 mb-1">
    <?php if (empty($test['id'])) { echo "Save"; } else { echo "Update"; } ?>
    <?php echo str_replace('_',' ','Lab Test'); ?>
</h5>

<!-- Form to save Lab Test -->
<?php echo form_open_multipart('admin/lab_tests/save'.( !empty($test['id']) ? '/'.$test['id'] : '' ), array("class"=>"form-horizontal")); ?>

<div class="card">
   <div class="card-body">    

        <!-- Test Name -->
        <div class="form-group"> 
           <label for="test_name" class="col-md-4 control-label">Test Name</label> 
           <div class="col-md-8"> 
              <input name="test_name" id="test_name" class="form-control" 
                     value="<?php echo set_value('test_name', $test['test_name'] ?? ''); ?>" 
                     required> 
           </div> 
        </div>

        <!-- Test Description -->
        <div class="form-group"> 
           <label for="test_description" class="col-md-4 control-label">Description</label> 
           <div class="col-md-8"> 
              <textarea name="test_description" id="test_description" 
                        class="form-control" rows="3"><?php 
                  echo set_value('test_description', $test['test_description'] ?? ''); 
              ?></textarea>
           </div> 
        </div>

        <!-- Test Fee -->
        <div class="form-group"> 
           <label for="test_fee" class="col-md-4 control-label">Fee</label> 
           <div class="col-md-8"> 
              <input type="number" step="0.01" name="test_fee" id="test_fee"
                     value="<?php echo set_value('test_fee', $test['test_fee'] ?? ''); ?>" 
                     class="form-control" required> 
           </div> 
        </div>

        <!-- Status -->
        <div class="form-group"> 
           <label for="status" class="col-md-4 control-label">Status</label> 
           <div class="col-md-8"> 
              <select name="status" id="status" class="form-control" required> 
                <option value="active" <?php if (($test['status'] ?? '') == 'active') echo "selected"; ?>>Active</option> 
                <option value="inactive" <?php if (($test['status'] ?? '') == 'inactive') echo "selected"; ?>>Inactive</option> 
              </select> 
           </div> 
        </div>

   </div>
</div>

<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">
            <?php echo empty($test['id']) ? 'Save' : 'Update'; ?>
        </button>
    </div>
</div>

<?php echo form_close(); ?>
<!-- End of Form -->
