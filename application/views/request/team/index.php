<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Team'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('request/team/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>   
<!--Data display of users-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Username</th>
		<th>Gender</th>
		<th>Phone</th>	
		<th>Group/Role</th>
		<th>Created At</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1; foreach($users as $c){ ?>
        <tr><td><?php echo $sr; ?></td>
		<td><?php echo ucfirst($c['name']); ?></td>
		<td><?php echo $c['username']; ?></td>
		<td><?php echo ucfirst($c['gender']); ?></td>
		<td><?php echo $c['phone_number']; ?></td>	
		<td><?php echo $c['group_name']; ?></td>
	    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td> 
        <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>		
		<td>
            <a href="<?php echo site_url('request/team/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('request/team/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of users//--> 
