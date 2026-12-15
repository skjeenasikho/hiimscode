<style>
    .description-column {
    width: 600px !important;
    max-width: 600px;
     vertical-align: top;
    white-space: normal !important;
    word-break: break-word;
    overflow-wrap: break-word;
}
table.dataTable tbody td {
    vertical-align: top;
    white-space: normal !important;
    word-break: break-word;
    overflow-wrap: break-word;
}
</style>
<div class="padding_10">
  <a href="<?php echo site_url('admin/logs/user'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','User Logs'); ?></h5>
<!--End of Action//--> 
    <div style="clear:both;"></div>   
<!--Data display of users-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Log Title</th>
		<th>Description</th>
		<th>Created By</th>
		<th>Created Date</th>
    </tr>
</thead>
<tbody>		
	<?php 
	 $userGroupID=$this->session->userdata('group_id');
	  $sr=1; 
	  foreach($userlogs as $c){ ?>
        <tr><td><?php echo $sr; ?></td>
		<td><?php echo $c['log_title']; ?></td>
		<td class="description-column"><?php echo $c['description']; ?></td>
		<td><?php echo $c['added_by']; ?></td>	
		<td><?php echo $c['created_at']; ?></td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of users//--> 