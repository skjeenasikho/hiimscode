<a href="<?php echo site_url('admin/configuration/approval_save/'); ?>" class="btn btn-info">Add</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Discount Approval Configuration'); ?></h5>  
<!--Data display of configuration-->       

<div class="form-group"> 
<div class="row">
 <div class="col-md-12"> 
<table id="state-saving-datatable" class="table activate-select dt-responsive">
 <thead><tr><th>Branch</th><th>Username</th><th  data-orderable="false">Status</th><th  data-orderable="false">Action</th></tr></thead>
 <tbody>
 <?php foreach($configuration as $c){ ?>
<tr>
<td><?php
   $this->CI->load->model('Branch_model');
   $branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
   echo $branchArr['name'];
   ?>
</td>
<td><?php echo $c['discount_approval_username']; ?></td>
<td><?php echo $c['status']; ?></td>
<td><a href="<?php echo site_url('admin/configuration/approval_save/'.$c['id']); ?>" class="btn btn-info">Edit</a>	</td>
</tr> 
 <?php } ?>
</tbody>
</table>

</div>
</div>	
</div>	


