<a  href="<?php echo site_url('admin/panel/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','panel'); ?></h5>
<!--Data display of panel with id--> 
<?php
	$c = $panel;
?>
<table class="table table-striped table-bordered">         
		<tr><th>Name</th><td><?php echo $c['name']; ?></td></tr>
		<tr><th>Status</th><td><?php echo $c['status']; ?></td></tr>
</table>
<!--End of Data display of panel with id//-->  