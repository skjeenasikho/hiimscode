<a  href="<?php echo site_url('admin/orders/details/'.$orderDetail['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1">Sale Repunch</h5>
<!--Form to save data-->
<div class="card">
    <div class="card-body">
	<?php 
	$today=date('Y-m-d');
	$cancalTillDate= date('Y-m-d', strtotime($today.' - 29 days'));
	$orderDate=date("Y-m-d", strtotime($orderDetail['created_at']));
	if(strtotime($cancalTillDate) < strtotime($orderDate)){
	?>
     <div class="row">
     <div class="col-md-6"> 
	  <?php echo form_open_multipart('admin/orders/sale_repunch/'.$orderDetail['id'],array("class"=>"form-horizontal")); ?>
	  <input type="hidden" name="order_id" value="<?php echo $orderDetail['id']; ?>" class="form-control" id="order_id" required> 
	   <div class="form-group">
	       <div class="row pt-3"> 
          <div class="col-md-4"><label for="order_id" class="control-label">Current Sale Contact Number</label></div>  
          <div class="col-md-4"><?php echo $orderDetail['contact_no']; ?><input type="hidden" id="current_contact_number" value="<?php echo $orderDetail['contact_no']; ?>"></div>
       </div> 
       </div>
       <div class="form-group">
          <div class="row pt-2"> 
          <div class="col-md-4"><label for="order_id" class="control-label">Enter New Contact Number</label></div> 
          <div class="col-md-4"> 
           <input type="number" name="contact_number" value="<?php echo $this->input->post('contact_number'); ?>" class="form-control" id="contact_number" required> 
         </div> 
         </div>
      </div>  
      <div class="form-group"> 
	     <div class="row pt-3">
	       <div class="col-md-4"><label for="order_id" class="control-label">Patient Name: </label></div>
		   <div class="col-md-6"><?php echo $orderDetail['customer_name']; ?></div>
		  </div>
      </div>
	   <div class="form-group"> 
	      <div class="row pt-2">
		   <div class="col-md-4"><label for="order_id" class="control-label">Address : </label></div> 
		   <div class="col-md-6"><?php echo $orderDetail['address']; ?></div>
	      </div>
	   </div>
	    <div class="form-group">
		<div class="row pt-2">
		   <div class="col-md-4"><label for="order_id" class="control-label">State : </label></div> 
		   <div class="col-md-6"><?php echo $orderDetail['state']; ?></div>
        </div>
	    </div>
		<div class="form-group">
          <div class="row pt-2">
		  <div class="col-md-4"><label for="order_id" class="control-label">District: </label></div>
		  <div class="col-md-6"><?php echo $orderDetail['district']; ?></div>
      </div>
	  </div>
	    <div class="form-group"> 
		  <div class="row pt-2">
		  <div class="col-md-4"><label for="order_id" class="control-label">Tehsil: </label></div>
 		  <div class="col-md-6"><?php echo $orderDetail['tehsil']; ?></div>
      </div>
	  </div>
	    <div class="form-group"> 
		  <div class="row pt-2">
		  <div class="col-md-4"><label for="order_id" class="control-label">Area: </label></div>
		  <div class="col-md-6"><?php echo $orderDetail['area']; ?></div>
      </div>
	  </div>
	    <div class="form-group"> 
		  <div class="row pt-2">
		  <div class="col-md-4"><label for="order_id" class="control-label">Pin Code: </label></div>
		  <div class="col-md-6"><?php echo $orderDetail['pin_code']; ?></div>
		</div>  
      </div>
	   <div class="form-group"> 
		  <div class="row pt-2">
		  <div class="col-md-4"><label for="order_id" class="control-label">Remark: </label></div>
		  <div class="col-md-6"><textarea name="cancel_remark" class="form-control" required><?php echo $this->input->post('cancel_remark'); ?></textarea></div>
		</div>  
      </div>
	 <div class="form-group">
       <div class="col-md-6 col-sm-6">
        <button type="submit" class="btn btn-success" id="resaleSubmit" onclick="return confirm('Are you sure?')">Submit</button>
       </div>
     </div>
	 <?php echo form_close(); ?>
  </div>
  <div class="col-md-6"> 
 <h5>Order Product Detail</h5>
	<table class="table table-striped table-bordered">
	  <tr><th>Order ID</th><th>Name</th><th>Product ID</th><th>Price</th><th>Quantity</th><th>Discount</th><th>Final Price</th></tr>
	  <?php
	    foreach($orderProduct as $product){
	   ?>
	   <tr>
	   <td><?php echo $product['order_id']; ?></td>
	   <td><?php echo $product['medicine_name']; ?></td>
	   <td><?php echo $product['product_id']; ?></td>
	   <td><?php echo $product['price']; ?></td>
	   <td><?php echo $product['quantity']; ?></td>
	   <td><?php echo round($product['discount'],2); ?></td>
	   <td><?php echo round($product['final_price'],2); ?></td>
	   </tr>
	   <?php } ?>
	</table>
  </div>
  </div>
	<?php }else{ echo "Phone Number Can be update on sales till 30 days"; } ?>
</div>
 </div>
<!--End of Order status data//-->
<script>
$('#contact_number').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
});

    $('#resaleSubmit').click(function() {
      var current_contact_number=$('#current_contact_number').val();    
      var contact_number=$('#contact_number').val();
       if(current_contact_number!=contact_number){
	     if(contact_number.length!=10){
		   alert('Please enter 10 digit mobile number');
		   $('#contact_number').focus();
		   return false;
	     }
       }else{
        alert('Resale Contact Number should be different');
		   $('#contact_number').focus();
		   return false;   
       }
	});
</script>
			