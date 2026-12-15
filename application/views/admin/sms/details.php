<a  href="<?php echo site_url('admin/sms/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','SMS'); ?></h5>
<!--Data display of sms with id--> 
<?php
	$c = $sms;
?> 
<table class="table table-striped table-bordered">         
		<tr><td>SMS Title</td><td><?php echo $c['sms_title']; ?></td></tr>
        <tr><td>SMS Header</td><td><?php echo $c['header']; ?></td></tr>
        <tr><td>Template Name</td><td><?php echo $c['template_name']; ?></td></tr>
        <tr><td>Template ID</td><td><?php echo $c['template_id']; ?></td></tr>
        <tr><td>Content</td><td><?php echo $c['content']; ?></td></tr>
        <tr><td>SMS Type</td><td><?php echo $c['sms_type']; ?></td></tr>
        <tr><td>Status</td><td><?php echo $c['status']; ?></td></tr>
        <tr><td>Created Date</td><td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td></tr>
        </table>
<!--End of Data display of department with id//--> 