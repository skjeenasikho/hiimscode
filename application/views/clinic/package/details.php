<a  href="<?php echo site_url('clinic/package/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Package'); ?></h5>
<!--Data display of company with id--> 
<?php
	$c = $package;
?> 
<table class="table table-striped table-bordered">         
<tr><td>Branch</td><td>
<?php
	   $this->CI->load->model('Branch_model');
	   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	   echo $dataArr['name'];?>
</td></tr>

<tr><td>Package</td><td><?php echo $c['package']; ?></td></tr>

<tr><td>Price</td><td><?php echo $c['price']; ?></td></tr>

<tr><td>Days</td><td><?php echo $c['day']; ?></td></tr>

<tr><td>Remark</td><td><?php echo $c['remark']; ?></td></tr>

<tr><td>Create At</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td></tr>

</table>
<!--End of Data display of package with id//--> 