<div class="padding_10">
  <a href="<?php echo site_url('admin/razarpayposmachine/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Razarpay Pos Machine List'); ?></h5>
<!--Action-->
<div class="mb-3">
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/razarpayposmachine/create'); ?>"
			class="btn btn-success">Add</a>
	</div>
    <div class="float_right padding_10">
		<a href="<?php echo site_url('admin/razarpayposmachine/history_logs'); ?>"
			class="btn btn-success">Payment Log History</a>
	</div>
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>   
<?php
$userID=$this->session->userdata('id');
?>
<!--Data display of users-->       
<table id="machine-saving-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>ID</th>
            <th>Branch</th>
            <th>Role Name</th>
            <th>Username</th>	
            <th>Password</th>
            <th>Razarpay Tid</th>
            <th>Razarpay DeviceId</th>
            <th>Assign User</th>
            <th>Status</th>
            <th>Created At</th>
              <?php if($userID==509 || $userID == 111){ ?>
            <th>Actions</th>
            <?php } ?>
        </tr>
    </thead>
<tbody>		
<?php if($count > 0) { 
    $i=1; 
    foreach($machines as $machine){

        $machine_users  = $this->Razarpay_pos_machine_model->get_machine_users_with_details($machine['id']);
        
        $user_names     = array_column($machine_users, 'name'); 
        $user_names     = implode(', ', $user_names);
    ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $machine['id']; ?></td>
            <td><?php echo $machine['branch_name']; ?></td>
            <td><?php echo $machine['group_name']; ?></td>
            <td>
                <?php 
                    $this->CI->load->model('Razarpay_pos_machine_model'); 
                    $username = $this->CI->Razarpay_pos_machine_model ->stringDecrypt($machine['username'],'hiims_username_2024#'); 
                    echo $username;
                ?>
            </td>
            <td>
                <?php 
                    $this->CI->load->model('Razarpay_pos_machine_model'); 
                    $password = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['password'],'hiims_password_2025#'); 
                    echo $password;
                ?>
            </td>

            <td>
                <?php 
                    $this->CI->load->model('Razarpay_pos_machine_model'); 
                    $razarpayTid = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['razarpayTid'],'hiims_tid_2025@'); 
                    echo $razarpayTid;
                ?>
            </td>
            <td>
                <?php 
                    $this->CI->load->model('Razarpay_pos_machine_model'); 
                    $deviceId = $this->CI->Razarpay_pos_machine_model->stringDecrypt($machine['deviceId'],'hiims_deviceId_2025#'); 
                    echo $deviceId;
                ?>
            </td>
            <td><?php echo $user_names; ?></td>
            <td><?php echo $machine['status']; ?></td>
            <td><?php echo date("d-m-Y h:i A", strtotime($machine['created_at'])); ?></td> 

             <?php if($userID==509 || $userID == 111){ ?>
              <td>            
               <a href="<?php echo site_url('admin/razarpayposmachine/edit/'.$machine['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> 
            </td><?php } ?>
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
<!--End of Data display of users//--> 
<script>
    $(document).ready(function() {
    });
</script>
