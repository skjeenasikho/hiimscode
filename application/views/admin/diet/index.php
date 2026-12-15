<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Diet'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/diet/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<div class="float_right padding_10">
		<a href="<?php echo site_url('admin/diet/diagnosis'); ?>"
			class="btn btn-success">Diagnosis Diet</a>
	</div>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>    
<!--Data display of diet-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Diet Name</th>
		<th>Category</th>
		<th data-orderable="false">Remark</th>
		<th>Status</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	$this->CI->load->model('Diet_model');
	foreach($diet as $c){ ?>
    <tr>
	    <td><?=$sr?></td>
		<td><?php echo $c['diet']; ?></td>
		<td>
		<?php
		   $dataArr = $this->CI->Diet_model->get_diet($c['parent_id']);
		   if($dataArr){ echo $dataArr['diet']; }else{ echo 'N\A'; } ?>
		 </td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php if($c['status']=='active'){ echo '<span class="btn-outline-success">'.ucfirst($c['status']); }else{ echo '<span class="btn-outline-danger">'.ucfirst($c['status']); } ?></span></td>
		<td>
            <!--a href="<?php echo site_url('admin/diet/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a-->
            <a href="<?php echo site_url('admin/diet/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of diet//--> 
