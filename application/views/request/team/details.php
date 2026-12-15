<a  href="<?php echo site_url('request/team/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> Team List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Team'); ?></h5>
<!--Data display of users with id--> 
<?php
	$c = $users;
?> 
<table class="table table-striped table-bordered">         
		
<tr><th>Name</th><td><?php echo $c['name']; ?></td></tr>

<tr><th>Username</th><td><?php echo $c['username']; ?></td></tr>

<tr><th>Phone</th><td><?php echo $c['phone_number']; ?></td></tr>

<tr><th>Gender</th><td><?php echo $c['gender']; ?></td></tr>

<tr><th>Group</th><td><?php echo $c['group_name']; ?></td></tr>

<tr><th>Status</th><td><?php echo $c['status']; ?></td></tr>

<tr><th>Created At</th><td><?php echo $c['created_at']; ?></td></tr>

<tr><th>Last Update</th><td><?php echo $c['updated_at']; ?></td></tr>

</table>
<!--End of Data display of users with id//--> 