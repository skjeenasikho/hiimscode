<a  href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of Order Details--> 
<?php 

	$c = $order;
	$branchId=$this->session->userdata('login_branch');

	$this->CI->load->model('Order_model'); 
	$productArr = $this->CI->Order_model->get_order_product_detail($c['id']);
	
?>
  <div class="row mt-15 mb-1">
    <div class="col-md-12"> 
	<h5>Customer Details</h5>
	<div class="row w-100 mt-3 mb-3">	
	  <div class="col-md-2"><b>Order ID:</b> <?php echo $c['id']; ?></div>
	  <div class="col-md-2"><b>Customer Name:</b> <?php echo $c['customer_name']; ?></div>
	  <div class="col-md-2"><b>Contact:</b> <?php echo $c['contact_no']; ?></div>
	  <div class="col-md-3"></div>
    </div>
    <div class="row w-100 mt-3 mb-3">	
	  <div class="col-md-2"><b>State:</b> <?php echo $c['state']; ?></div>
	  <div class="col-md-2"><b>District:</b> <?php echo $c['district']; ?></div>
	  <div class="col-md-2"><b>Tehsil:</b> <?php echo $c['tehsil']; ?></div>
	  <div class="col-md-2"><b>Area:</b> <?php echo $c['area']; ?></div>
	  <div class="col-md-4"><b>Address:</b> <?php echo $c['address']; ?></div>
    </div>	
	     
	</div>
	</div>
	<div class="row mb-10"> 
	<div class="col-md-12"> 
	<h5>Order Detail</h5>
   <form method="post" id="createForm" enctype="multipart/form-data">
   <input type="hidden" name="<?php echo $this->security->get_csrf_token_name();?>" value="<?php echo $this->security->get_csrf_hash();?>">
	<table class="table table-striped table-bordered" id="exampleTable">         
	  <tr><th>#</th><th>Order ID</th><th>Name</th><th>Product ID</th><th>Price</th><th>Quantity</th><th>Discount</th><th>Final Price</th><th>Status</th></tr>
	  	<?php 
		$i=1;
		
		foreach($productArr as $product){
			$showstatus = $this->CI->Order_model->refund_product_exist($product['id']);
			if ($product['status'] !="returned") {
				# code...
			
			
		?>
		   	<tr>
				<td>
				<?php 
					if ($showstatus['order_product_id'] > 0) {
				?>
						<input type="checkbox" id="prod_id_<?=$i?>" style="display:none" name="prod_id[]" data-price="<?php echo round($product['final_price'],2); ?>" value="<?php echo $product['id'];  ?>">
				<?php
					} else {
				?>
						<input type="checkbox" id="prod_id_<?=$i?>"  name="prod_id[]" data-price="<?php echo round($product['final_price'],2); ?>" value="<?php echo $product['id'];  ?>">
				<?php } ?>
				</td>
				<td><?php echo $product['order_id']; ?></td>
				<td><?php echo $product['medicine_name']; ?></td>
				<td><?php echo $product['product_id']; ?></td>
				<td><?php echo $product['price']; ?></td>
				<td>1</td>
				<td><?php echo round($product['discount'],2); ?></td>
				<td><?php echo round($product['final_price'],2); ?></td>
				<td>
				<?php 
					if ($showstatus['order_product_id'] > 0) {
						echo "<div class='btn btn-success'> Refunded </div>";
					}
				?>
				</td>
		   	</tr>
		<?php 
		 	$i++; } }
		?>
		
	</table>
	<div class="container-fluid mb-3 bg-light" id="order_medicine"></div>
	<table class="table table-striped table-bordered">
		<tr>
			<th>Remarks</th>
		</tr>
	 <tr class="hidden_form">
		<td width="30%">
		<?php 
			$showRefundOrder = $this->CI->Order_model->refund_order_exist($c['id']);
		?>
			<input type="hidden" id ="refund_qty" name="refund_qty" class="form-control" value="<?php echo $showRefundOrder['qty']; ?>">
		    <input type="text" name="remarks" id="" value="<?php echo $showRefundOrder['remarks']; ?>" class="form-control select_search">
			<?php foreach($productArr as $product){ ?>
			<input type="hidden" value="<?php echo $product['order_id']; ?>" name="order_id">
			<?php } ?>
        </td>
		 	
    </tr>
</table>
<div class="row w-100 mt-3 mb-3">	
	<div class="col-md-3"><b>Refund Amount: </b></div>
	
	<div class="col-md-2"><input type="text" id ="refund_pricess" name="refund_price" class="form-control" value="<?php echo $showRefundOrder['refund_price']; ?>"></div>
	</div>
	
<input type="submit" name="submit" class="btn btn-info" value="Submit" id="" >	 
</form>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
 <script>
	
	$(document).ready(function(){
		var addprice =0;
		<?php $i = 1; 
			foreach($productArr as $product){ 
		?>
			$('#prod_id_'+'<?= $i; ?> ').click(function(){
				var username<?= $i; ?> = $('#prod_id_'+'<?= $i; ?>').attr('data-price');
				var refund_pricess = $('#refund_pricess').val();
				$('#refund_pricess').val('');
				if ($(this).is(":checked") == true) {
			    	addprice +=  parseInt(username<?= $i; ?>) ;
					
				} 
				
				if(refund_pricess){
					addprice = +refund_pricess +parseInt(username<?= $i; ?>);
				}
				if ($(this).is(":checked") == false) {
			    	addprice -=  parseInt(username<?= $i; ?>) ;
					addprice = refund_pricess -parseInt(username<?= $i; ?>);
				}
					$('#refund_pricess').val(addprice);
			});
		<?php $i++; } ?>
	});	
	
 </script>
</div>
