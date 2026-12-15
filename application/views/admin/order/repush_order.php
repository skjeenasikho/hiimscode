<a  href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php if($OrderDetails['status']!='1' && $OrderDetails['delivery_status']=='pending'){ ?>
<a  href="<?php echo site_url('admin/orders/delete_order/'.$order_id); ?>" class="btn btn-info float-right ml-2" onclick="return confirm('Are you sure! want to delete order and order items?');"><i class="arrow_up"></i> Delete Order</a>
  <?php if($OrderDetails['order_type']=='retail'){ ?>
    <a  href="<?php echo site_url('admin/orders/order_push_again/'.$order_id); ?>" class="btn btn-info float-right" onclick="return confirm('Are you sure?');"><i class="arrow_up"></i> Push Now</a>
  <?php }elseif($OrderDetails['discount']>0 && empty($OrderDetails['discount_approved_by'])){ 
        echo "<span class='float-right'>approval Pending</span>";
      }else{ ?>
      <?php if(!empty($OrderDetails['sf_order_id'])){
        echo "<a class='float-right btn btn-info text-white' role='button' onclick=\"return confirm('Salesforce Order can repush from Salesforce Admin');\">Salesforce order</a>";
      }else{
      ?>
          <a  href="<?php echo site_url('admin/orders/order_push_again/'.$order_id); ?>" class="btn btn-info float-right" onclick="return confirm('Are you sure?');"><i class="arrow_up"></i> Push Now</a>
       <?php } ?>
	 <?php  } } ?>
<?php $UserGroupID=$this->session->userdata('group_id');
if($OrderDetails['status']!='1' && $OrderDetails['delivery_status']=='' && $UserGroupID==1){ ?>
<a  href="<?php echo site_url('admin/orders/delete_failed_order/'.$order_id); ?>" class="btn btn-info float-right ml-2" onclick="return confirm('Are you sure! want to delete order and order items?');"><i class="arrow_up"></i> Delete Order</a>
<?php } ?>

<!--Data display of Order Details--> 

<div class="row mt-15 mb-1">
<div class="col-md-12"> 		
<div class="card">
   <div class="card-body">    
 <div class="form-group"> 
          <div class="row mt-15 mb-1">
            <span class="col-md-4"><b>Sales ID:</b>  <?php echo $OrderDetails['id']; ?></span>
		    <span class="col-md-8"><b>API Reponse Message:</b>  <?php echo $OrderDetails['reponse_message']; ?></span>
          </div>		  
        </div>   

<div class="form-group"> 
         <div class="row mt-30 mb-1">
          <span class="col-md-4"><b>Contact No:</b> <?php echo  $OrderDetails['contact_no']; ?></span> 
          <span class="col-md-8"><b>Customer Name:</b>  <?php echo $OrderDetails['customer_name']; ?></span>
           </div>
		</div>  
<div class="form-group"> 
         <div class="row mt-30 mb-1">
          <span class="col-md-4"><b>Address:</b> <?php echo  $OrderDetails['address']; ?></span> 
          <span class="col-md-8"><b>AREA ID:</b>  <?php echo $OrderDetails['area_id']; ?></span>
           </div>
		</div>  

<div class="form-group"> 
         <div class="row mt-30 mb-1">
          <span class="col-md-4"><b>Order Price:</b> <?php echo  $OrderDetails['order_price']; ?></span> 
          <span class="col-md-8"><b>Discount:</b>  <?php echo $OrderDetails['discount']; ?></span>
           </div>
		</div> 
<div class="form-group"> 
         <div class="row mt-30 mb-1">
          <span class="col-md-4"><b>Delivery Charges:</b> <?php echo  $OrderDetails['delivery_charges']; ?></span> 
          <span class="col-md-8"><b>Gender:</b>  <?php echo $OrderDetails['gender']; ?></span>
           </div>
		</div> 		
<div class="form-group"> 
         <div class="row mt-30 mb-1">
          <span class="col-md-4"><b>Warehouse ID:</b> <?php echo  $OrderDetails['warehouse_id']; ?></span>
          <span class="col-md-4"><b>Pin Code:</b> <?php echo  $OrderDetails['pin_code']; ?></span>
           </div>
		</div> 			   
<div class="form-group"> 
         <div class="row mt-30 mb-1">
          <span class="col-md-4"><b>Tehsil:</b> <?php echo  $OrderDetails['tehsil']; ?></span>
          <span class="col-md-4"><b>Area:</b> <?php echo  $OrderDetails['area']; ?></span>
           </div>
		</div> 	
   </div>
</div>

	</div>
	</div>
	<div class="row mb-10"> 
	<div class="col-md-12"> 
	<h5>Order Detail</h5>
	<table class="table table-striped table-bordered">         
	  <tr><th>Order ID</th><th>Name</th><th>Product ID</th><th>Price</th><th>Quantity</th><th>Discount</th><th>Final Price</th><th>Barcode</th></tr>
	  <?php 
	    $this->CI->load->model('Order_model'); 
        $productArr = $this->CI->Order_model->get_order_product_detail($OrderDetails['id']); 
        $qty = 0;
		 foreach($productArr as $product){
	     ?>
	     <tr>
	     <td><?php echo $product['order_id']; ?></td>
	     <td><?php echo $product['medicine_name']; ?></td>
	     <td><?php echo $product['product_id']; ?></td>
	     <td><?php echo $product['price']; ?></td>
	     <td><?php $qty +=  $product['quantity']; echo  $product['quantity']; ?></td>
	     <td><?php echo round($product['discount'],2); ?></td>
	     <td><?php echo round($product['final_price'],2); ?></td>
	     <td><?php echo $product['barcode']; ?></td>
	     </tr>
	   <?php } ?>
     <tr>
       <td></td>
       <td></td>
       <td></td>
       <td></td>
      <td><?= $qty ?></td>
      <td></td>
      <td></td>
      <td></td>
     </tr>
	</table>
	</div>
	</div>
<!--End of Data display of Order details//--> 
<script>
$(document).ready(function() {
  $(this).bind("contextmenu", function(e) {
       return false;
    }); 
}); 
$(document).keydown(function (event) {
    if (event.keyCode == 123) { // Prevent F12
        return false;
    } else if (event.ctrlKey && event.shiftKey && event.keyCode == 73) { // Prevent Ctrl+Shift+I        
        return false;
    }
});
</script>
