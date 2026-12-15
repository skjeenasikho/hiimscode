<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','OPD Room'); ?></h5>
<!--Action-->
<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/room/opd_save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<?php } ?>
<!--End of Action//--> 
   <div style="clear:both;"></div>  
<!--Data display of room-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Room No</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php  	 $sr=1;
	array_multisort(array_column($room, 'branch_id'), SORT_DESC, $room);	
	foreach($room as $c){ 
	?>
    <tr> 
	 <td><?php echo $sr; ?> </td>
	 <td>
	     <?php
 		    $this->CI->load->model('Branch_model');
			$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			echo $branchArr['name'];
		 ?>
		</td>
		<td><?php echo ucfirst($c['room_no']); ?></td>		
		<td><?php if($c['status']=='active'){ echo '<span class="text-success">'.ucfirst($c['status'])."</span>"; }else{ echo '<span class="text-danger">'.ucfirst($c['status']).'</span>'; } ?></td>
		<td>
			<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
            <a href="<?php echo site_url('admin/room/opd_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php  $sr++; } ?>
</thead>		
</table>	
