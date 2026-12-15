<a  href="<?php echo site_url('admin/agent_dialer_access/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Users'); ?></h5>
<!--Data display of users with id-->
<?php
	$c = $users;
?>
<table class="table table-striped table-bordered">

<tr><th>Name</th><td><?php echo $c['name']; ?></td></tr>

<tr><th>Username/Email</th><td><?php echo $c['email']; ?></td></tr>

<tr><th>Phone</th><td><?php echo $c['phone']; ?></td></tr>

<tr><th>Group</th><td><?php echo $c['group_id']; ?></td></tr>

<tr><th>Dialer Local IP Address</th><td><?php if($c['server_local_ip_address']) { echo $c['server_local_ip_address']; } else { echo "N/A"; } ?></td></tr>

<tr><th>Dialer Public IP Address</th><td><?php if($c['server_ip_address']) { echo $c['server_ip_address']; } else { echo "N/A"; } ?></td></tr>

<tr><th>Dialer Username</th><td><?php if($c['server_username']) {  echo $c['server_username']; } else { echo "N/A"; } ?></td></tr>

<tr><th>Status</th><td><?php echo $c['status']; ?></td></tr>

<tr><th>Created At</th><td><?php echo $c['created_at']; ?></td></tr>

<tr><th>Last Update</th><td><?php echo $c['updated_at']; ?></td></tr>

</table>
<!--End of Data display of users with id//-->
