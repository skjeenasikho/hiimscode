<h5 class="font-20 mt-15 mb-1">Confirm Update Order</h5>
<!--Form to save data-->
<?php
$branchId=$this->session->userdata('login_branch');
$this->CI->load->model('Order_model');
$areaDetails=$this->Order_model->get_address_detail_by_areaid($cartOrderDetails['area_id']);
?>
<div class="card">
   <div class="card-body"> 
<table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th>QTY</th>
		<th>Price</th>
		<th>Action</th>
	  </tr>
	   <?php 
	      $totalAddPrice="";
		  $totalRemovePrice="";
		  $totalRealRemovePrice="";
         $this->CI->load->model('Medicine_model');		
		 foreach(unserialize($cartOrderDetails['order_detail']) as $orderDetail){
		  if($orderDetail['operation']=='A'){	
			  $medArr = $this->CI->Medicine_model->get_medicine($orderDetail['medicine_id']); 
			  $totalAddPrice += $medArr['price'];
			  echo "<tr>";
			  echo "<td>".$medArr['name']."</td>";
			  echo "<td>1</td>";
			  echo "<td>Rs. ".$medArr['price']."</td>";
			  echo "<td>".$orderDetail['operation']."</td>";
			  echo "<td>";
			 	if($medArr['barcode_applicable']=='Y'){  
				if(empty($orderDetail['barcode'])){
				$barArr=array('cart_order_id'=>$cart_order_id,'branch_id'=>$cartOrderDetails['branch_id'],'sales_id'=>$cartOrderDetails['sales_id'],'product_id'=>$medArr['product_id'],'medicine_id'=>$medArr['id'],'loopid'=>$orderDetail['id']); ?>
				<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$medArr['id'];?>" data-toggle="modal" data-target="#customerMedicineBarcodeConfirmModal"><i class="ti-shine"></i> Barcode</button>
			   <?php	$brcode='yes'; }else{ $brcode='no'; echo $orderDetail['barcode'].' <button type="button" class="btn btn-outline-success"><i class="ti-check"></i> Applied</button>';  }
				}				
			  echo "</td>";
			  echo "</tr>";
		  }else{
			  $medArr = $this->CI->Order_model->get_order_product_byid($orderDetail['remove_id']);
			  $totalRemovePrice += $medArr['final_price'];
			  $totalRealRemovePrice += $medArr['price'];
			  echo "<tr>";
			  echo "<td>".$medArr['medicine_name']."</td>";
			  echo "<td>1</td>";
			  echo "<td>Rs. ".$medArr['final_price']."</td>";
			  echo "<td>".$orderDetail['operation']."</td>";
			  echo "<td>".$medArr['barcode'] ? $medArr['barcode'] : ''."</td>";
			  echo "</tr>";  
		  }			  
		}
	   ?>	   
		   
	   <tr><td colspan="2" class="text-right pr-5">Add Medicine Amount</td><td>Rs. <?php echo $totalAddPrice ? $totalAddPrice : 0;  ?></td></tr>	   
	   <tr><td colspan="2" class="text-right pr-5">Remove Medicine Amount</td><td>Rs. <?php echo $totalRemovePrice ? $totalRemovePrice : 0; ?></td></tr>
	   <tr><td colspan="2" class="text-right pr-5">Payable/Refund Amount</td><td>Rs. <?php echo $totalAddPrice-$totalRemovePrice; ?></td></tr>
    </table>
	 <?php $payAblePrice=$totalAddPrice-$totalRealRemovePrice; ?>
    <div class="row mt-3 bg-light" id="order_medicine"></div>	 
        <div class="form-group mt-5"> 
		<div class="row mt-5"> 
        <div class="col-md-4">Order Type: <strong><?php echo ucfirst($cartOrderDetails['order_type']);?></strong></div>
	    <div class="col-md-4">First Name: <strong><?php echo ucfirst($cartOrderDetails['customer_fname']);?></strong></div> 
        </div>		   
    	
		<div class="row mt-3">  
		 <div class="col-md-4">Phone: <strong><?php echo $cartOrderDetails['contact_no'];?></strong></div> 
	     <div class="col-md-2">Last Discount: <strong><?php echo $orderDetails['discount']; ?></strong></div>
		 </strong></div>
        </div>	
</div>
<div class="form-group m-3">	
  <?php echo form_open_multipart("clinic/orders/confirm_edit_order/$cart_order_id",array("class"=>"form-horizontal")); ?>
   <input type="hidden" name="payablePrice" id="updatePayablePrice" value="<?php echo $payAblePrice; ?>"> 
    <div class="row w-100 mt-3 mb-3">	
	<div class="col-md-3"><b>You can Add/Update total discount: </b></div>
	<div class="col-md-2"><input type="text" name="discount" id="updateNewDiscount" class="form-control" value="<?php echo $orderDetails['discount']; ?>"></div>
	</div>
  <?php if($payAblePrice>0){ ?>
  <div id="extraPaymentDetail">
  <h5>Add Extra Payment Detail</h5>
  <div class="row w-100 mt-2 mb-5">	
	<div class="col-md-3">
	  <label for="payment_mode" class="control-label">Payment Mode</label><br>       
	  <select name="payment_mode"  id="order_payment_mode"  class="form-control" required> 
		<option value="">--Select--</option> 
		 <option value="online">Online</option> 
		 <option value="offline">Offline(Cash)</option> 			
	  </select>
	</div>
	<div class="col-md-3">
	  <label for="payment_method" class="control-label">Payment Method</label><br>       
	  <select name="payment_method"  id="payment_method"  class="form-control" required> 
		<option value="">--Select--</option> 
		<option value="Paytm">Paytm</option> 
		<option value="Google Pay">Google Pay</option>
		<option value="Phone Pay">Phone Pay</option>
		<option value="Netbanking">Netbanking </option>
		<option value="Bank Transfer">Bank Transfer</option>
		<option value="Debit cards">Debit cards</option>
		<option value="Credit Cards">Credit Cards</option>
		<option value="Other">Other</option>				
	  </select>
	  </div>
	  <div class="col-md-3">
	     <label for="transaction_id" class="control-label">Transation ID</label><br>                
             <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control" required>
	  </div>
	  <div class="col-md-3">
	    <label for="transation_date" class="control-label">Transation Date<span class="text-danger">*</span></label> <br>      
             <input type="text" name="transation_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date"> 
	  </div>
	</div>
	</div>
  <?php } ?>
    <div class="col-md-4">
        
	    <input type="hidden" name="confirm" value="yes">
       <?php if($brcode!='yes'){ ?>		
        <input type="submit" id="confirm_update_order" class="btn btn-success" onclick="return confirm('Are you sure?')" value="Confoirm Order">
	   <?php }else{ echo "<p>Please add barcode to confirm order</p>"; } ?>
		</a>	
    </div>
	<?php echo form_close(); ?>	
</div>
<!--End of Form to save data//-->	
<?php include('confirm_update_medicine_barcode_modal.php'); ?>
			