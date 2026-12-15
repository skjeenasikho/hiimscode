<a  href="<?php echo site_url('clinic/branch/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Branch'); ?></h5>
<!--Data display of branch with id--> 
<?php
	$c = $branch;
?> 
<table class="table table-striped table-bordered">         
		<tr><td>Name</td><td><?php echo $c['name']; ?></td></tr>

<tr><td>Address</td><td><?php echo $c['address']; ?></td></tr>

<tr><td>Description</td><td><?php echo $c['description']; ?></td></tr>

</table>
<!--End of Data display of branch with id//--> 