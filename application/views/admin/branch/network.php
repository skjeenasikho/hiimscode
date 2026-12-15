<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Network List'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/branch/network_save'); ?>"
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
		<th data-orderable="false">IP Network</th>
		<th data-orderable="false">Status</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	    foreach($branch as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['branch_name']; ?></td>
		<td width="400"><?php echo $c['networkips']; ?></td>
		<td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td>
            <a href="<?php echo site_url('admin/branch/network_detail/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/branch/network_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>		
</table>
<!--End of Data display of branch//--> 


