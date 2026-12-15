<h5 class="font-20 mt-15 mb-1">Confirm Service Order</h5>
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
		  $medArr = $this->CI->Therapy_model->get_service($orderDetail['medicine_id']);
		  $totalPrice += $orderDetail['quantity']*$medArr['price'];
          echo "<tr>";
          echo "<td>".$medArr['name']."</td>";
          echo "<td>".$orderDetail['quantity']."</td>";
		  echo "<td>Rs. ".$orderDetail['quantity']*$medArr['price']."</td>";
         echo "</tr>";			
		}
	   ?>	   
	   <tr><td colspan="2" class="text-right pr-5">Total</td><td>Rs. <?php echo $totalPrice;  ?></td></tr>	   
	   <tr><td colspan="2" class="text-right pr-5">Discount</td><td>Rs. <?php echo $cartOrderDetails['discount'] ? $cartOrderDetails['discount'] : 0; ?></td></tr>
	   <tr><td colspan="2" class="text-right pr-5">Payable Amount</td><td>Rs. <?php echo $totalPrice - $cartOrderDetails['discount']; ?></td></tr>	  
</table>
    <div class="row mt-3 bg-light" id="order_medicine"></div>	 
        <div class="form-group mt-5"> 
		<div class="row mt-5"> 
        <div class="col-md-4"><strong>Order Type: </strong> <?php echo ucfirst($cartOrderDetails['order_type']);?></div>
	    <div class="col-md-4"> <strong> First Name: </strong> <?php echo ucfirst($cartOrderDetails['customer_fname']);?></div> 
         <div class="col-md-4"><strong> Last Name: </strong> <?php echo ucfirst($cartOrderDetails['customer_lname']);?></div>
        </div>		   
     <div class="row  mt-3">  
         <div class="col-md-4"> <strong>Email: </strong> <?php echo $cartOrderDetails['email_address'];?></div> 
         <div class="col-md-4"> <strong> Phone: </strong> <?php echo $cartOrderDetails['contact_no'];?></div> 
		 <div class="col-md-4"> <strong> Patient Type: </strong> <?php echo ucfirst($cartOrderDetails['patient_admit_type']);?></div> 
		</div>
      <div class="row  mt-3">          
         <div class="col-md-4"> <strong> Doctor Name: </strong> <?php echo $cartOrderDetails['doctor_name'];?></div> 
		 <div class="col-md-4"> <strong> Alternate Phone: </strong> <?php echo $cartOrderDetails['alternate_no'];?></div> 		
		 <div class="col-md-4"> <strong> Gender: </strong> <?php echo $cartOrderDetails['gender'];?></div>
	   </div>
      <div class="row  mt-3">   
	     <div class="col-md-4"><strong>DOB: </strong> <?php echo $cartOrderDetails['dob'];?></div>
		 <div class="col-md-4"><strong>Age:</strong> <?php echo $cartOrderDetails['age'];?></div>
         <div class="col-md-4"><strong>Pin Code:</strong> <?php echo $areaDetails['pincode'];?></div>
		 </div>  
		 <div class="row  mt-3">  
		 <div class="col-md-4"><strong>Country:</strong> <?php echo $areaDetails['country_name'];?></div>	  
		 <div class="col-md-4"><strong>State:</strong> <?php echo $areaDetails['state_name'];?></div>	
	     <div class="col-md-4"><strong>City:</strong> <?php echo $areaDetails['districts_name'];?></div>				  
	</div>	   
      <div class="row mt-3"> 
          <div class="col-md-4"><strong>Tehsil:</strong> <?php echo $areaDetails['tehsil_name'];?></div>
	     <div class="col-md-4"><strong>Area:</strong> <?php echo $areaDetails['name'];?></div>	  
	   </div>

        <div class="row mt-3"> 
         <div class="col-md-12"><strong>Address:</strong> <?php echo $cartOrderDetails['address'];?></div>  
        </div>
		 <div class="row mt-3">  
	     <div class="col-md-4"><strong>Landmark:</strong> <?php echo $cartOrderDetails['landmark'];?></div>
        <div class="col-md-4"><strong>Disposition Remark:</strong> <?php echo $cartOrderDetails['disposition_remark'];?></div>	 
          <div class="col-md-4"><strong>Symptoms:</strong> <?php echo $cartOrderDetails['symptoms'];?></div>
       	</div>
		<div class="row mt-3">  
	    <div class="col-md-4"><strong>Problems:</strong><?php echo $cartOrderDetails['problem'];?></div>
	    <div class="col-md-4"><strong>Discount:</strong> <?php echo $cartOrderDetails['discount'];?></div>
		  <div class="col-md-4"><strong>Discount Approved By:</strong> <?php echo $cartOrderDetails['discount_approved_by'];?></div>		   
        </div>
		<div class="row mt-3">  
	     <div class="col-md-4"><strong>Transaction ID:</strong> <?php echo $cartOrderDetails['transactionid'];?></div>
        <div class="col-md-4"><strong>Payment Mode:</strong> <?php echo $cartOrderDetails['payment_mode'];?></div>
        <div class="col-md-4"><strong>Payment Method:</strong> <?php echo $cartOrderDetails['payment_method'];?></div>		   
        </div>
		<div class="row mt-3">  
	    <div class="col-md-4"><strong>Payment Date:</strong> <?php echo $cartOrderDetails['payment_date'];?></div>		   
        </div>
</div>
<div class="form-group mt-4">
    <div class="col-md-4 p-0">
        <?php echo form_open_multipart("admin/orders/confirm_service_order/$cart_order_id",array("class"=>"form-horizontal")); ?>
	    <input type="hidden" name="confirm" value="yes">
       <?php if($brcode!='yes'){ ?>		
        <button type="submit" id="confirm_order" class="btn btn-success text-white">Confirm Order</button>
	   <?php }else{ echo "Please add barcode to confirm order"; } ?>
		</a>
	<?php echo form_close(); ?>	
    </div>
</div>
<!--End of Form to save data//-->	
<?php include('confirm_customer_medicine_barcode_modal.php'); ?>
			