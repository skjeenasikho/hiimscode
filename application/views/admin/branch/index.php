<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Branch'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/branch/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.open('<?php echo site_url('admin/branch/export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>    
<!--Data display of branch-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>
		<th data-orderable="false">Address</th>
		<th>State</th>
		<th data-orderable="false">Show to agent</th>
		<th data-orderable="false">Type</th>
		<th data-orderable="false">Branch Code</th>
		<th data-orderable="false">API Status</th>
		<th data-orderable="false">Branch Status</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	    foreach($branch as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['name']; ?></td>
		<td width="400"><?php echo $c['address']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td width="300"><?php echo ucfirst($c['show_to_agent']); ?></td>
		<td><?php echo ucfirst($c['type']); ?></td>
		<td><?php echo $c['branch_code']; ?></td>
		<td><?php echo ucfirst($c['status']); ?></td>
		<td><?php echo ucfirst($c['branch_status']); ?></td>
		<td>
            <a href="<?php echo site_url('admin/branch/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/branch/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
            <a href="javascript:;" class="action-icon customPopup" data-id='<?= $c['id'] ?>' data-url='diagnosticServices/labActivation'><i class="fa fa-flask" aria-hidden="true"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>		
</table>
<!--End of Data display of branch//--> 

<!--No data-->
<?php
	if(count($branch)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->


