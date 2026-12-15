<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medical Report Category'); ?></h5>
<!--Action-->
<div class="float_left padding_10">
	<a href="<?php echo site_url('admin/diagnosis/report_category_save'); ?>" class="btn btn-success">Add</a>
</div>
<!--End of Action//--> 
 <div style="clear:both;"></div>     
<!--Data display of Report category--> 
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Category</th>
        <th>Description</th>
		<th>status</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	     foreach($medical_report as $c){ ?>
    <tr>
		<td><?php echo $sr; ?> </td>
		<td><?php echo $c['category']; ?></td>
        <td><?php echo $c['description']; ?></td>
         <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?><span></td>
        <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/diagnosis/detail/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/diagnosis/report_category_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>
</table>    