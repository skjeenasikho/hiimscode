<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Add Member Permission List'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/branch/add_member_save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>    
<!--Data display of branch-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch Name</th>
		<th data-orderable="false">Phone no</th>
		<th data-orderable="false">Permission By</th>
		<th data-orderable="false">Date</th>
		<!-- <th data-orderable="false">Actions</th> -->
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	    foreach($permissions as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['contact_no']; ?></td>
		<td><?php echo $c['permission_by_name']; ?></td>
		<td><?php echo date('d-m-Y',strtotime($c['created_at'])); ?></td>
		<!-- <td>
            <a href="<?php //echo site_url('admin/branch/add_member_detail/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php //echo site_url('admin/branch/add_member_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td> -->
    </tr>
	<?php $sr++; } ?>
</tbody>		
</table>
<!--End of Data display of branch//--> 


