<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Department'); ?></h5>
<!--Action-->
<?php if( !in_array(_allSession('group_id'), [VIEWGROUP])){ ?>
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/department/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<?php } ?>
<!--End of Action//--> 
     <div style="clear:both;"></div>   
<!--Data display of department-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>
        <th>Description</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	     foreach($department as $c){ ?>
    <tr>
		<td><?php echo $sr; ?> </td>
		<td><?php echo $c['name']; ?></td>
        <td><?php echo $c['description']; ?></td>
		<td>
            <a href="<?php echo site_url('admin/department/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
			<?php if( !in_array(_allSession('group_id'), [VIEWGROUP])){ ?>
            <a href="<?php echo site_url('admin/department/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of department//--> 
