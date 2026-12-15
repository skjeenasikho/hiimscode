<a  href="<?php echo site_url('admin/configuration/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1"> Report Update</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/configuration/report_update/'.$configuration['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">        
       <div class="form-group"> 
          <label for="report" class="col-md-4 control-label">Report Download Permission</label> 
          <div class="col-md-8"> 
		   <select name="report" id="report" class="form-control">
		   <option value="on" <?php if($configuration['report']=='on') echo "selected"; ?>>On</option>
		   <option value="off" <?php if($configuration['report']=='off') echo "selected"; ?>>Off</option>
		   </select>
          </div> 
        </div>
		 
   </div>
   <div class="clearfix"></div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->	
