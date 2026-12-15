
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
        <th>#</th>
        <th>Order No</th>	
        <th>Customer Name</th>	
        <th>Gender</th>
        <th>Refund Price</th>
        <th>Qty</th>
        <th>Order Branch</th>
        <th>Return Branch</th>
        <th>Remarks</th>
        <th>Address</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
        
        </tr>
    </thead>
<tbody>		
	<?php $sr= 1;
	  foreach($refund as $c){  	 
	?>
        <tr>
            <td><?php echo $sr; ?>
            <td><?php echo $c->order_id; ?></td>
            <td><?php echo $c->customer_name; ?></td>
            <td><?php echo $c->gender ?></td>
            <td><?php echo $c->refund_price; ?></td>
            <td><?php echo $c->qty; ?></td>
            <td><?php echo $c->order_branch; ?></td>
            <td><?php echo $c->return_branch; ?></td>
            <td><?php echo $c->remarks; ?></td>
            <td><?php echo $c->address; ?></td>
            <td><?php if($c->response_message=='success'){echo "<div class='btn btn-success'>Refunded</div>" ;} else { echo "<div class='btn btn-danger'>Pending</div>";}  ?></td>
            <td><?php echo date("d-m-Y", strtotime($c->created_at));  ?></td>
            <td>
                <a href="<?php echo site_url('clinic/orders/refundProducts/'.$c->order_id); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
                <a href="<?php echo site_url('clinic/orders/refundInvoice/'.$c->id); ?>" target="blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
            </td>
        </tr>
    
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of order//--> 

