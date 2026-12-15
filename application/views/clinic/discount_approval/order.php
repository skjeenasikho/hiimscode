<div class="padding_10">
<a href="<?php echo site_url('clinic/discount_approval/order'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Order discount Approval'); ?></h5>
</div>
<!--Data display of company-->
   <div style="clear:both;"></div>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>Order ID</th>
		<th>Name</th>
		<th>Phone</th>
		<th>Type</th>
		<th>Total Amount</th>
		<th>Discount</th>
		<th>Payable Amount</th>
		<th>Status</th>
		<th>Requiest Date</th>
		<th>Aaction</th>

    </tr>
</thead>
<tbody>
	<?php $sr=1;
	  $this->CI->load->model('Discount_approval_model');
	   $this->CI->load->model('Doctor_model');
	    $this->CI->load->model('Users_model');
	 foreach($discount_data as $c){	 ?>
    <tr>
	     <td><?php echo $sr; ?></td>
		 <td><?php echo $c['id']; ?></td>
	     <td><?php echo $c['customer_name'];?> </td>
		 <td><?php echo $c['contact_no']; ?></td>
		 <td><?php echo strtoupper($c['order_type']); ?></td>
		 <td><?php echo $c['order_price']+$c['discount']; ?></td>
		 <td><?php echo ucfirst($c['discount']); ?></td>
		 <td><?php echo ucfirst($c['order_price']); ?></td>
		 <td><span class="text-danger">Pending</span>
		 </td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?>
		 <td>
		 <?php if($c['status']==0){ ?>
           <button type="button" class="btn btn-outline-info btn-sm approvalOrderDiscount" data-fixed="<?= $c['discount'];?>" id="<?= $c['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal"><i class="zmdi zmdi-eye"></i></button>
		   <?php }else{ echo '<span class="text-danger">Order Created</span>'; }  ?>
	     </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of discount_data//-->

<?php include('confirm_order_discount_modal.php'); ?>
<script>
  $(document).on("click", ".approvalOrderDiscount", function() {
	  var discount_id=$(this).attr("id");
	   var disFixed=$(this).attr("data-fixed");
	   $('#app_discount_fixed').val(disFixed);
	   $('#app_discount_id').val(discount_id);
	});
</script>	
