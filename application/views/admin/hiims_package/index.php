<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Hiims Package'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/HimmsPackage/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//-->
  <div style="clear:both;"></div>
<!--Data display of package-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>package Name</th>
		<th>Price</th>
		<th>Day</th>
		<th>Remark</th>
		<th>Status</th>
		<th>Created At</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php foreach($package as $c){
					if($c['status'] == 1) {
							$status = "Active";
					} else {
							$status = "Inactive";
					}
		 ?>
    <tr>
		<td><?php echo $c['package']; ?></td>
		<td>₹ <?php echo $c['price']; ?></td>
		<td><?php echo $c['day']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo $status; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/HimmsPackage/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/HimmsPackage/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php } ?>
</thead>
</table>
<!--End of Data display of package//-->
