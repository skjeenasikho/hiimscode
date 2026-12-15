<div class="padding_10">
  <a href="<?php echo site_url('admin/module_settings/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Modules List'); ?></h5>
<!--Action-->
<div class="mb-3">
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/module_settings/create'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>   

<!--Data display of users-->       
<table id="machine-saving-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>Module Name</th>
            <th>Module Branch</th>
            <th>Module Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
<tbody>		
<?php if($count > 0) { 
    $i=1; 
    foreach($modules as $module){

        $moduleBranch = unserialize($module['module_branch']);		
		$this->db->select('id, name');
		$this->db->from('branch');
		$this->db->where_in('id', $moduleBranch);
		$branches = $this->db->get()->result();
    ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $module['name']; ?></td>
            <td>
				<?php 
					foreach ($branches as $branch) {
						echo $branch->name . '<br>';
					}
			 	?>
			</td>
            <td><?php if($module['status'] == '0'){ echo '<span class="badge badge-success">Active</span>';}else{ echo '<span class="badge badge-danger">In Active</span>'; } ?></td>
            <td><?php echo $module['created_at']; ?></td>
            <td><a href="<?php echo site_url().'admin/module_settings/edit/'.$module['id'];?>">Edit</a></td>
        </tr>
    <?php 
    $i++;
    } } else{ ?>
        <tr><td colspan="10" align="center">No record found!</td></tr>
    <?php
}
?>
</tbody>		
</table>
