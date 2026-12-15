<a  href="<?php echo site_url('admin/diet/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Diet'); ?></h5>
<!--Data display of company with id--> 
<?php
	$c = $diet;
?> 
<table class="table table-striped table-bordered">         

<tr><td>Diet</td><td><?php echo $c['diet']; ?></td></tr>

<tr><td>Category</td><td>
<?php
	   $this->CI->load->model('Diet_model');
	   $dataArr = $this->CI->Diet_model->get_diet($c['branch_id']);
	   if($dataArr){ echo $dataArr['diet']; }else{ echo "N\A"; }?>
</td></tr>

<tr><td>Remark</td><td><?php echo $c['remark']; ?></td></tr>

<tr><td>Status</td><td><?php echo ucfirst($c['status']); ?></td></tr>

<tr><td>Create At</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td></tr>

</table>
<!--End of Data display of package with id//--> 