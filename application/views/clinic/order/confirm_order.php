<h5 class="font-20 mt-15 mb-1">Confirm Order</h5>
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
	  </tr>
	   <?php
	      $totalPrice="";
         $this->CI->load->model('Medicine_model');
		 foreach(unserialize($cartOrderDetails['order_detail']) as $orderDetail){
		  $medArr = $this->CI->Medicine_model->get_medicine($orderDetail['medicine_id']);
		  $totalPrice += $orderDetail['quantity']*$medArr['price'];
          echo "<tr>";
          echo "<td>".$medArr['name']."</td>";
          echo "<td>".$orderDetail['quantity']."</td>";
		  echo "<td>Rs. ".$orderDetail['quantity']*$medArr['price']."</td>";
          echo "<td>";
		    if($medArr['barcode_applicable']=='Y'){  
			if(empty($orderDetail['barcode'])){
			$barArr=array('cart_order_id'=>$cart_order_id,'branch_id'=>$cartOrderDetails['branch_id'],'product_id'=>$medArr['product_id'],'qty'=>$orderDetail['quantity'],'medicine_id'=>$medArr['id']); ?>
		    <button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$medArr['id'];?>" data-toggle="modal" data-target="#customerMedicineBarcodeConfirmModal"><i class="ti-shine"></i> Barcode</button>
		   <?php	$brcode='yes'; }else{ $brcode='no'; echo $orderDetail['barcode'].' <button type="button" class="btn btn-outline-success"><i class="ti-check"></i> Applied</button>';  }
		    }				
		  echo "</td>";
		  echo "</tr>";			
		}
	   ?>	   
	   
	   <tr><td colspan="2" class="text-right pr-5">Delivery Charge</td><td>Rs. <?php echo $cartOrderDetails['delivery_charges'] ? $cartOrderDetails['delivery_charges'] : 0; ?></td></tr>	   
	   <tr><td colspan="2" class="text-right pr-5">Total</td><td>Rs. <?php echo $totalPrice=$totalPrice + $cartOrderDetails['delivery_charges'];  ?></td></tr>	   
	   <tr><td colspan="2" class="text-right pr-5">Discount</td><td>Rs. <?php echo $cartOrderDetails['discount'] ? $cartOrderDetails['discount'] : 0; ?></td></tr>
	   <tr><td colspan="2" class="text-right pr-5">Payable Amount</td><td>Rs. <?php echo $totalPrice - $cartOrderDetails['discount']; ?></td></tr>
	   <?php if($cartOrderDetails['advance_amount']>0){ ?>
	   <tr><td colspan="2" class="text-right pr-5">Advance Amount</td><td>Rs. <?php echo $cartOrderDetails['advance_amount']; ?></td></tr>
	   <?php } ?>
</table>
    <div class="row mt-3 bg-light" id="order_medicine"></div>	 
        <div class="form-group mt-5"> 
		<div class="row mt-5"> 
        <div class="col-md-4">Order Type: <strong><?php echo ucfirst($cartOrderDetails['order_type']);?></strong></div>
	    <div class="col-md-4">First Name: <strong><?php echo ucfirst($cartOrderDetails['customer_fname']);?></strong></div> 
         <div class="col-md-4">Last Name: <strong><?php echo ucfirst($cartOrderDetails['customer_lname']);?></strong></div>
        </div>		   
     <div class="row  mt-3">  
         <div class="col-md-4">Email: <strong><?php echo $cartOrderDetails['email_address'];?></strong></div> 
         <div class="col-md-4">Phone: <strong><?php echo $cartOrderDetails['contact_no'];?></strong></div> 
		 <div class="col-md-4">Patient Type: <strong><?php echo ucfirst($cartOrderDetails['patient_admit_type']);?></strong></div> 
		</div>
      <div class="row  mt-3">          
         <div class="col-md-4">Doctor Name: <strong><?php echo $cartOrderDetails['doctor_name'];?></strong></div> 
		 <div class="col-md-4">Alternate Phone: <strong><?php echo $cartOrderDetails['alternate_no'];?></strong></div> 		
		 <div class="col-md-4">Gender: <strong><?php echo $cartOrderDetails['gender'];?></strong></div>
	   </div>
      <div class="row  mt-3">   
	     <div class="col-md-4">DOB: <strong><?php echo $cartOrderDetails['dob'];?></strong></div>
		 <div class="col-md-4">Age: <strong><?php echo $cartOrderDetails['age'];?></strong></div>
         <div class="col-md-4">Pin Code: <strong><?php echo $areaDetails['pincode'];?></strong></div>
		 </div>  
		 <div class="row  mt-3">  
		 <div class="col-md-4">Country: <strong><?php echo $areaDetails['country_name'];?></strong></div>	  
		 <div class="col-md-4">State: <strong><?php echo $areaDetails['state_name'];?></strong></div>	
	     <div class="col-md-4">City: <strong><?php echo $areaDetails['districts_name'];?></strong></div>				  
	</div>	   
      <div class="row mt-3"> 
          <div class="col-md-4">Tehsil: <strong><?php echo $areaDetails['tehsil_name'];?></strong></div>
	     <div class="col-md-4">Area: <strong><?php echo $areaDetails['name'];?></strong></div>	  
	     <div class="col-md-12">Address: <strong><?php echo $cartOrderDetails['address'];?></strong></div>  
        </div>
		 <div class="row mt-3">  
	     <div class="col-md-4">Landmark: <strong><?php echo $cartOrderDetails['landmark'];?></strong></div>
        <div class="col-md-4">Disposition Remark: <strong><?php echo $cartOrderDetails['disposition_remark'];?></strong></div>		   
        </div>
		<div class="row mt-3">  
	     <div class="col-md-4">Symptoms: <strong><?php echo $cartOrderDetails['symptoms'];?></strong></div>
        <div class="col-md-4">Problems: <strong><?php echo $cartOrderDetails['problem'];?></strong></div>		   
        </div>
		<div class="row mt-3">  
	     <div class="col-md-4">Discount: <strong><?php echo $cartOrderDetails['discount'];?></strong></div>
		  <div class="col-md-4">Discount Approved By: <strong><?php echo $cartOrderDetails['discount_approved_by'];?></strong></div>
        <div class="col-md-4">Delivery Charge: <strong><?php echo $cartOrderDetails['delivery_charges'];?></strong></div>		   
        </div>
		<div class="row mt-3">  
	     <div class="col-md-4">Transaction ID: <strong><?php echo $cartOrderDetails['transactionid'];?></strong></div>
        <div class="col-md-4">Payment Mode: <strong><?php echo $cartOrderDetails['payment_mode'];?></strong></div>		   
        </div>
		<div class="row mt-3">  
	     <div class="col-md-4">Payment Method: <strong><?php echo $cartOrderDetails['payment_method'];?></strong></div>
        <div class="col-md-4">Payment Date: <strong><?php echo $cartOrderDetails['payment_date'];?></strong></div>		   
        </div>
</div>
<div class="form-group">
    <div class="col-md-4">
        <?php echo form_open_multipart("clinic/orders/confirm_order/$cart_order_id",array("class"=>"form-horizontal")); ?>
	    <input type="hidden" name="confirm" value="yes">
       <?php if($brcode!='yes'){ ?>		
        <button type="submit" id="confirm_order" class="btn btn-success">Confoirm Order</button>
	   <?php }else{ echo "Please add barcode to confirm order"; } ?>
		</a>
	<?php echo form_close(); ?>	
    </div>
</div>
<!--End of Form to save data//-->	
<?php include('confirm_customer_medicine_barcode_modal.php'); ?>
			