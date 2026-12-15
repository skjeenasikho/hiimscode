<a  href="<?php echo site_url('admin/branch/add_member'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Add Member'); ?></h5>
<!--Data display of branch with id--> 
<?php
	$c = $branch;
?> 
<table class="table table-striped table-bordered">         
<tr><td>Branch Name</td><td><?php echo $permissionid['branch_name']; ?></td></tr>

<tr><td>Phone no</td><td><?php echo $permissionid['contact_no']; ?></td></tr>
<tr><td>Permission By</td><td><?php echo $permissionid['permission_by_name']; ?></td></tr>
<tr><td>Added By</td><td><?php echo $permissionid['added_by_name']; ?></td></tr>

</table>
<!--End of Data display of branch with id//--> 