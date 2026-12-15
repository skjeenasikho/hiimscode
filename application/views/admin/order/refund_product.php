<div class="padding_10 float_left">
<a href="<?php echo site_url('admin/orders/refundListing'); ?>" id="refund_Listing" class="btn btn-info" title="Refund Listing"><i class="arrow_left"></i> List</a>
</div>
<div class="clearfix"></div>
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
        <th>#</th>
        <th>Order No</th>	
        <th>Medicine Name</th>	
        <th>Product ID</th>
        <th>Order price</th>
        <th>Discount</th>
        <th>Product Condition</th>
        
        </tr>
    </thead>
<tbody>		
	<?php $sr= 1;
  	  foreach($productArr as $c){  	        
	?>
   <tr>
        <td><?php echo $sr; ?>
        <td><?php echo $c->order_id; ?></td>
        <td><?php echo $c->medicine_name; ?></td>
        <td><?php echo $c->product_id; ?></td>
        <td><?php echo $c->final_price;?></td>
        <td><?php echo $c->discount; ?></td>
        <td><?php echo $c->product_condition; ?></td>
    </tr>   
	<?php $sr++;          
    }
    ?>
</thead>	
</table>
<!--End of Data display of order//--> 