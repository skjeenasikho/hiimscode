<a  href="<?php echo site_url('admin/branch/network'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Branch'); ?></h5>
<!--Data display of branch with id--> 
<?php
	$c = $branch;
?> 
<table class="table table-striped table-bordered">         
<tr><td>Branch Name</td><td><?php echo $branchip['branch_name']; ?></td></tr>

<tr><td>Network IPs</td><td><?php echo $branchip['networkips']; ?></td></tr>

<tr><td>Status</td><td><?php echo ucfirst($branchip['status']); ?></td></tr>

</table>
<!--End of Data display of branch with id//--> 