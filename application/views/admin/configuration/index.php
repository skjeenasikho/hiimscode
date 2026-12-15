<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Hiims Configuration'); ?></h5>  
<div class="col align-self-end">
	 	<a href="https://admin.hiims.in/admin/configuration/report" class="btn btn-success float_right ml-5">Report</a>	
</div>
<!--Data display of configuration-->       
<div class="form-group"> 
<div class="row">
 <div class="col-md-10"> 
<table class="table table-striped table-bordered">
 <tr><th width='300'>Invoice/Order Locked After Days</th><td><?php echo $configuration['invoice_locked_days']; ?></td></tr>
  <tr><th width='300'>SMS/Whatsapp</th><td><?php echo ucfirst($configuration['sms']); ?></td></tr>
  <tr><th width='300'>old Sale Cron Count</th><td><?php echo ucfirst($configuration['reg_crone']); ?></td></tr>
  <tr><th width='300'>New Sale Cron Count</th><td><?php echo ucfirst($configuration['sale_cron']); ?></td></tr>
 </table>
 <a href="<?php echo site_url('admin/configuration/save/'.$configuration['id']); ?>">
 <button type="button" class="btn btn-success">Edit</button>
 </a>
</div>
</div>	
</div>	


