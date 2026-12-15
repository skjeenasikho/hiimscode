<h5 class="font-20 mt-15 mb-1">Profile</h5>
<table class="table table-striped table-bordered">
		<tr><td>Email</td><td><?php echo $users['email'] ?></td></tr>
        <tr><td>Name</td><td><?php echo $users['name'] ?></td></tr>
        <tr><td>Phone No</td><td><?php echo $users['phone'] ?></td></tr>
        <tr><td>Created At</td><td><?php echo $users['created_at'] ?></td></tr>
        <tr><td>Updated At</td><td><?php echo $users['updated_at'] ?></td></tr>
        <tr><td>User Group</td><td><?php echo $users['group_id'] ?></td></tr>
        <tr><td>Status</td><td><?php echo $users['status'] ?></td></tr>
		<tr><td>Action</td>
            <td>
                <!--a href="<?php echo site_url('clinic/profile/save/'.$users['id']); ?>" class="btn btn-info btn-xs">Edit</a--> 
            </td>
        </tr>
</table>