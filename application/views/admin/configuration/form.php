<a  href="<?php echo site_url('admin/configuration/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1"> Configuration Update</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/configuration/save/'.$configuration['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">        
        <div class="form-group"> 
          <label for="invoice_lock_days" class="col-md-4 control-label">invoice locked After days</label> 
          <div class="col-md-8"> 
           <input type="text" name="invoice_lock_days" value="<?php echo ($this->input->post('invoice_lock_days') ? $this->input->post('invoice_lock_days') : $configuration['invoice_locked_days']); ?>" class="form-control" id="invoice_lock_days" required> 
          </div> 
        </div>
		<div class="form-group"> 
          <label for="invoice_lock_days" class="col-md-4 control-label">SMS/Whatsapp</label> 
          <div class="col-md-8"> 
		   <select name="sms" id="sms" class="form-control">
		   <option value="on" <?php if($configuration['sms']=='on') echo "selected"; ?>>On</option>
		   <option value="off" <?php if($configuration['sms']=='off') echo "selected"; ?>>Off</option>
		   </select>
          </div> 
        </div>
		<div class="form-group"> 
          <label for="reg_crone" class="col-md-4 control-label">Old Sale Cron Count</label> 
          <div class="col-md-8"> 
           <input type="number" name="reg_crone" value="<?php echo ($this->input->post('reg_crone') ? $this->input->post('reg_crone') : $configuration['reg_crone']); ?>" class="form-control" id="reg_crone" required> 
          </div> 
        </div> 
        <div class="form-group"> 
          <label for="sale_cron" class="col-md-4 control-label">New Sale Cron Count</label> 
          <div class="col-md-8"> 
           <input type="number" name="sale_cron" value="<?php echo ($this->input->post('sale_cron') ? $this->input->post('sale_cron') : $configuration['sale_cron']); ?>" class="form-control" id="sale_cron" required> 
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
