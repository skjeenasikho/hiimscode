<a  href="<?php echo site_url('clinic/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of Order Details--> 
<?php 
$c = $order;
$branchId=$this->session->userdata('login_branch');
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
   <?php echo form_open_multipart('clinic/orders/edit_order/'.$c['id'] ,array("class"=>"form-horizontal")); ?>
	<table class="table table-striped table-bordered">         
	  <tr><th>Order ID</th><th>Name</th><th>Product ID</th><th>Price</th><th>Quantity</th><th>Discount</th><th>Final Price</th><th>Barcode</th><th>Action</th></tr>
	  <?php 
	    $this->CI->load->model('Order_model'); 
        $productArr = $this->CI->Order_model->get_order_product_detail($c['id']); 
	    foreach($productArr as $product){
			if($product['status']=='returned' || $product['status']=='refunded'){ 
		     $returnColor='color:#bbb';
		     }else{
			 $returnColor='';   
		     }
		   ?>
		   <tr style="<?=$returnColor?>">
		   <td><?php echo $product['order_id']; ?></td>
		   <td><?php echo $product['medicine_name']; ?></td>
		   <td><?php echo $product['product_id']; ?></td>
		   <td><?php echo $product['price']; ?></td>
		   <td>1</td>
		   <td><?php echo $itemDiscount=round($product['discount'],2); ?></td>
		   <td><?php echo $itemPrice=round($product['final_price'],2); ?></td>
		   <td><?php echo $product['barcode']; ?></td>
		   <td>
		   <?php if($product['status']=='returned' || $product['status']=='refunded'){ 
		    echo "<span class='text-danger'>".ucfirst($product['status'])."</span>";
		   }else{ ?>
		   <a href="#" id="<?=$product['id']?>" class="delete_item"><div id="delete_item_<?=$product['id']?>"><i class="zmdi zmdi-delete action-icon"></i></div></a>
		   <input type="hidden" name="remove_medicine[]" id="remove_medicine_<?=$product['id']?>" value="">
		   <?php } ?>
		   </td>
		   </tr>
		<?php 
		  if($product['status']!='returned'){ 
		   $totalDiscount+=$itemDiscount;
		   $totalFinalPrice+=$itemPrice;
		  }
		 } 
		?>
		<tr>
		<td colspan="5" class="texr-right">Total</td>
		<td>₹ <?php echo $totalDiscount; ?></td>
		<td>₹ <?php echo $totalFinalPrice; ?></td>
		</tr>
	</table>
	 <div class="container-fluid mb-3 bg-light" id="order_medicine"></div>
	<table class="table table-striped table-bordered">
    <tr>
		<th>Add Medicine</th>
		<th>QTY</th>
		<th></th>
	  </tr>
	 <tr class="hidden_form">
		<td width="30%">
		    <?php 
             $this->CI->load->model('Medicine_model'); 
             $dataArr = $this->CI->Medicine_model->get_branch_medicine($branchId); 
	       ?>
	        <select name="medicine_id" id="order_medicine_id" class="form-control select_search">
	           <option value="">---- Select ----</option> 
			    <?php  
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				<option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option> 
				<?php 
				 } 
				?> 			   
			</select>	
        </td>
		<td>
		    <select name="qty" id="order_qty" class="form-control" style="width:60px;">
	            <?php  
				 for($i=1;$i<6;$i++) 
				 {  
				?> 
				<option value="<?=$i?>"><?=$i?></option> 
				<?php } ?> 			   
			   </select>
	
        </td> 
		<td><a href="#" class="btn btn-success" id="add_order_mdicine">Add</a></td>		
    </tr>
</table>
	
<input type="submit" name="updateOrder" class="btn btn-info" value="Review Update Order" id="updateOrder" onclick="return confirm('Are you sure?')">	 
<?php echo form_close(); ?>
	</div>
	</div>
<!--End of Data display of Order edtails//--> 
<?php include('confirm_cancel_modal.php'); ?>
<script>
$('#order_medicine').on('click', '#cust_order_remove', function () { 
  var removeID=$(this).prop('class'); 
  $("#open_free_inner-"+removeID).remove();  
});

$('.delete_item').click(function () { 
   var remove_id = $(this).attr('id');
   $("#delete_item_"+remove_id).html('');
   $("#delete_item_"+remove_id).html("Removed");
   $("#remove_medicine_"+remove_id).val(remove_id);
});



</script>