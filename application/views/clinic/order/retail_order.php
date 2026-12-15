<div class="padding_10">
		   <a href="<?php echo site_url('clinic/orders/index'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Retail Orders'); ?></h5> 
    <div style="clear:both;"></div>   
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th>
    <?php  if($branchId==0){ ?>	
	<th>Branch</th>
	<?php } ?>
	<th>Patient UHID</th>
	<th>Phone</th>
	<th>Customer Name</th>
	<th>Email</th>
	<th>address</th>	
	<th>Gender</th>
	<th>KS Order ID</th>
	<th>Status</th>
	<th>Created At</th>
	<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr= 1;
	  foreach($order as $c){ ?>
    <tr>
    <td><?php echo $sr; ?>
	<?php  if($branchId==0){ ?>
	<td><?php
	   $this->CI->load->model('Branch_model');
	   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	   echo $dataArr['name'];?>
   </td>
	<?php } ?>
    <td><?php echo $c['patient_uhid']; ?></td>
	<td><?php echo $c['contact_no']; ?></td>
	<td><?php echo $c['customer_name']; ?></td>
	<td><?php echo $c['email_address']; ?></td>
	<td><?php echo $c['address']; ?></td>
	<td><?php echo $c['gender']; ?></td>
	<td><?php echo $c['response_id']; ?></td>
    <td><span class="btn <?php if($c['status']=='1') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo $c['status']==1 ? 'Success' : 'Failed'; ?></span></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('clinic/orders/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
       </td>
    </tr>
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of order//--> 

