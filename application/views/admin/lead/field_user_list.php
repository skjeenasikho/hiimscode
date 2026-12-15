<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','FIELD USER'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
    <a href="<?php echo site_url('admin/users/field_user_save'); ?>"class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
     <div style="clear:both;"></div> 
     <!--Data display of field-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Phone Number</th>
        <th>User Name</th>
        <th>Manager</th>
        <th>Group</th>
        <th>Status</th>
        <th>Created At</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
        $this->CI->load->model('Userlead_model');
	     foreach($field as $c){ 
            if($c['manager_id']>0){
            $managData=$this->CI->Userlead_model->get_field_user_detail($c['manager_id']);
            }else{
                $managData='';
            }
            ?>
    <tr>
		<td><?php echo $sr; ?> </td>
		<td><?php echo ucfirst($c['name']); ?></td>
        <td><?php echo ucfirst($c['gender']); ?></td>
        <td><?php echo $c['email']; ?></td>
        <td><?php echo $c['phone_number']; ?></td>
        <td><?php echo $c['username']; ?></td>
        <td><?php echo $managData['name'] ? $managData['name'] : "N\A"; ?></td>
        <td><?php echo $c['group_name']; ?></td>
        <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?><span></td>
			<td><?php echo date("d-m-Y A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/users/field_user_detail/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/users/field_user_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of field//--> 