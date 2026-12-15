<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Notifications'); ?></h5>
<!--Action-->
<div>
	<!-- <div class="float_left padding_10">
		<a href="<?php //echo site_url('admin/notifications/save'); ?>"
			class="btn btn-success">Add</a>
	</div> -->
</div>
<!--End of Action//--> 
<div style="clear:both;"></div>     
<!--Data display of SMS--> 
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
        <th>Title</th>
		<th>Role</th> 
        <th>Message</th>
        <th>Start Date</th>
	    <th>End Date</th>
        <th>Status</th>
        <th>Created Date</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>		
	<?php 
	     foreach($notifications as $c){ ?>
    <tr>
		<td><?php echo $c['title']; ?></td>
        <td><?php
                  $this->CI->load->model('Groups_model'); // load model
                    echo $this->CI->Groups_model->get_group_names_by_ids($c['role_id']);
        ?></td>
        <td><?php echo $c['message']; ?></td>
        <td><?php echo $c['start_date']; ?></td>
        <td><?php echo $c['end_date']; ?></td>
        <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>	
        <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/notifications/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/notifications/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php  } ?>
</thead>		
</table>