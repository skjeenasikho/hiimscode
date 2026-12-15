<a  href="<?php echo site_url('admin/diagnosis/report_category'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medical Report Category'); ?></h5>
<!--Data display of Report category with id--> 
<?php
	$c = $medical_report;
?> 
<table class="table table-striped table-bordered">         
		<tr><td>Category</td><td><?php echo $c['category']; ?></td></tr>
		<tr><td>Description</td><td><?php echo $c['description']; ?></td></tr>
		<tr><td>Status</td><td><?php echo $c['status']; ?></td></tr>
		<tr><td>Created Date</td><td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td></tr>

</table>
<!--End of Data display of Report category with id//--> 


