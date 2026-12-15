<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Disease'); ?></h5>
<!--Action-->
<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/disease/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<?php } ?>
<!--End of Action//--> 
   <div style="clear:both;"></div>     
<!--Data display of disease-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>
		<th>Description</th>
		<th>X</th>
		<th>Y</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php  
	      $sr=1;
	    foreach($disease as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['name']; ?></td>
		<td><?php echo $c['description']; ?></td>
		<td><?php echo $c['x']; ?></td>
		<td><?php echo $c['y']; ?></td>

		<td>
            <a href="<?php echo site_url('admin/disease/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
			<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
            <a href="<?php echo site_url('admin/disease/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of disease//--> 
