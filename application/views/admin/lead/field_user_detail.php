<a  href="<?php echo site_url('admin/users/field_user_list'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Field User Details'); ?></h5>
<!--Data display of department with id--> 
<?php
	$c = $field;
?> 
<table class="table table-striped table-bordered">         
		<tr><td>Name</td><td><?php echo ucfirst($c['name']); ?></td></tr>
        <tr><td>Gender</td><td><?php echo ucfirst($c['gender']); ?></td></tr>
        <tr><td>Email</td><td><?php echo $c['email']; ?></td></tr>
        <tr><td>Phone Number</td><td><?php echo $c['phone_number']; ?></td></tr>
        <tr><td>User Name</td><td><?php echo $c['username']; ?></td></tr>
        <tr><td>Manager</td><td>
		<?php 
		if($c['manager_id']>0){
		 $this->CI->load->model('Userlead_model');
	     $managData=$this->CI->Userlead_model->get_field_user_detail($c['manager_id']);
         echo $managData['name'] ? $managData['name'] : "N\A";
		}else{
			echo "N\A";
		}
		?>		
		</td></tr>
        <tr><td>Group</td><td><?php echo $c['group_name']; ?></td></tr>
        <tr><td>Status</td><td><?php echo ucfirst($c['status']); ?></td></tr>
        <tr><td>Created At</td><td><?php echo $c['created_at']; ?></td></tr>

</table>
<!--End of Data display of department with id//--> 