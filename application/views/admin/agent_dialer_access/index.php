<style media="screen">
  .custom-pending {
    background: #ff00001f;
   }

  .custom-success {
    background: #0080001c;
   }
</style>
<div class="padding_10">
  <a href="<?php echo site_url('admin/agent_dialer_access/index'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Users'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/users/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
		   onChange="window.open('<?php echo site_url('admin/users/export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
</div>
<!--End of Action//-->
    <div style="clear:both;"></div>
<!--Data display of users-->
<?php
// print('<pre>');
// print_r($users);
// print('</pre>');
 ?>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Name</th>
		<th>Username/Email</th>
		<th>Phone</th>
		<th>Group/Role</th>
		<th>IP Address</th>
		<th>Last Login</th>
		<th>Created At</th>
		<th>Last Update</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
  foreach($users as $c){
    if(empty($c['server_ip_address'])) {
      $setBgColorClass = 'custom-pending';
    } else {
      $setBgColorClass = 'custom-success';
    }
  ?>
    <tr class="<?php echo $setBgColorClass; ?>">
      <td><?php echo $sr; ?></td>
      <td>
          <?php
          $this->CI->load->model('Branch_model');
          $branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
          echo $branchArr['name'] ? : 'Super';
          ?>
      </td>
      <td><?php echo ucfirst($c['name']); ?></td>
      <td><?php echo $c['email']; ?></td>
      <td><?php echo $c['phone']; ?></td>
      <td><?php
          $this->CI->load->model('Groups_model');
          $groupArr = $this->CI->Groups_model->get_groups($c['group_id']);
          echo $groupArr['name']; ?>
      </td>
      <td><?php echo $c['ip_address']; ?></td>
      <td><?php echo $c['last_login'] ? date("d-m-Y h:i A", strtotime($c['last_login'])) : ''; ?></td>
      <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
      <td><?php echo date("d-m-Y h:i A", strtotime($c['updated_at'])); ?></td>
      <td>
          <span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span>
      </td>
      <td>
          <a href="<?php echo site_url('admin/agent_dialer_access/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
          <a href="<?php echo site_url('admin/agent_dialer_access/edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
      </td>
    </tr>
	<?php $sr++; } ?>
</thead>
</table>
<!--End of Data display of users//-->
