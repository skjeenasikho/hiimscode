<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Panel'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/panel/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
     <div style="clear:both;"></div>   
<!--Data display of Panel--> 
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>
		<th>status</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	     foreach($panel as $c){ ?>
    <tr>
		<td><?php echo $sr; ?> </td>
		<td><?php echo $c['name']; ?></td>
		<td><?php echo $c['status']; ?></td>
		<td>
            <a href="<?php echo site_url('admin/panel/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/panel/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of panel//--> 
