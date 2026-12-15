<a  href="<?php echo site_url('admin/notifications/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Notifications'); ?></h5>
<!--Data display of sms with id--> 
<?php
	$c = $notifications;
?> 
<table class="table table-striped table-bordered">         
		<tr><td> Title</td><td><?php echo $c['title']; ?></td></tr>
        <tr><td>Message</td><td><?php echo $c['message']; ?></td></tr>
        <tr><td>Start Date</td><td><?php echo $c['start_date']; ?></td></tr>
        <tr><td>End Date</td><td><?php echo $c['end_date']; ?></td></tr>
        <tr><td>Status</td><td><?php echo $c['status']; ?></td></tr>
        <tr><td>Created Date</td><td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td></tr>
        </table>
<!--End of Data display of department with id//--> 