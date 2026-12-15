<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Groups'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/groups/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.location='<?php echo site_url('admin/groups/export'); ?>/'+this.value">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>  
<!--Data display of groups-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>Name</th>
		<th>Description</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php foreach($groups as $c){ ?>
    <tr>
		<td><?php echo $c['name']; ?></td>
		<td><?php echo $c['description']; ?></td>
		<td>
            <a href="<?php echo site_url('admin/groups/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/groups/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>        
	    </td>
    </tr>
	<?php } ?>
</thead>		
</table>
<!--End of Data display of groups//--> 
