<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Order Search'); ?></h5>
<div style="clear:both;"></div>   
<!--Data display of doctor--> 
<?php if(!empty($order)){ ?>      
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th>
	<th>Branch</th>
	<th>Order No</th>	
	<th>Patient UHID</th>	
	<th>Customer Name</th>
	<th>Type</th>
	<th>Sell Type</th>
	<th>Order Price</th>
	<th>Discount</th>
	<th>JS Points</th>
	<th>KS Order ID</th>
	<th>Delivery Status</th>
	<th>Created At</th>
	<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr= 1;
	  foreach($order as $c){ ?>
    <tr>
    <td><?php echo $sr; ?>
	<td><?php echo $c['branch_name']; ?></td>
    <td><?php echo $c['id']; ?></td>
	<td><?php echo $c['patient_uhid']; ?></td>
	<td><?php echo $c['customer_name']; ?></td>
	<td><?php echo ucfirst($c['order_type']); ?></td>
	<td><?php echo ucfirst($c['sell_type']); ?></td>
	<td><?php echo ucfirst($c['order_price']); ?></td>
	<td><?php echo ($c['arogya_points'] > 0)? 0: $c['discount']; ?></td>
	<td><?php echo ($c['arogya_points'] > 0)? $c['arogya_points']: 0; ?></td>
	<td><?php echo $c['response_id']; ?></td>
    <td><span class="<?php if($c['delivery_status']=='RTO' || $c['delivery_status']=='cancelled') echo 'text-danger'; ?>"><?php echo ucwords($c['delivery_status']); ?></span></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
	<td><a href="<?php echo site_url('admin/orders/details/'.$c['id']); ?>"  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a></td>
    </tr>
	<?php $sr++; } ?>	
</table>
<?php }else{ echo '<div align="center"><h5>Data is not exists</h5></div>'; } ?>
<!--End of Data display of order//--> 
